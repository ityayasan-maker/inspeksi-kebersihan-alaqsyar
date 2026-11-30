<?php
/**
 * SuratController — Agenda Surat, Penomoran Otomatis, 3 Template Surat Terformat, PDF & Email
 */
class SuratController extends Controller
{
    private SuratModel    $model;
    private UserModel     $userModel;
    private SettingsModel $settingsModel;

    public function __construct()
    {
        parent::__construct();
        AuthMiddleware::supervisorUp();
        $this->model         = new SuratModel();
        $this->userModel     = new UserModel();
        $this->settingsModel = new SettingsModel();
    }

    public function index(): void
    {
        $filters = [
            'jenis_surat'    => $this->get('jenis_surat', ''),
            'unit'           => $this->get('unit', ''),
            'status'         => $this->get('status', ''),
            'tanggal_dari'   => $this->get('tanggal_dari', ''),
            'tanggal_sampai' => $this->get('tanggal_sampai', ''),
            'q'              => trim($this->get('q', '')),
        ];

        $rows      = $this->model->getFiltered($filters);
        $stats     = $this->model->getStats();
        $pageTitle = 'Agenda & Surat HR/GA';

        $this->layout('surat.index', compact('rows', 'stats', 'filters', 'pageTitle'));
    }

    public function create(): void
    {
        $jenis   = $this->get('jenis', 'rfp_perjalanan');
        if (!array_key_exists($jenis, SuratModel::JENIS_LIST)) {
            $jenis = 'rfp_perjalanan';
        }

        $cfg       = $this->settingsModel->getAllAsArray();
        $kodeKlas  = $cfg['surat_kode_klasifikasi'] ?? '102.5';
        $kodeInst  = $cfg['surat_kode_instansi'] ?? 'YAM';
        $tarifKm   = (int)($cfg['surat_tarif_km'] ?? 2000);
        $capTrans  = (int)($cfg['surat_cap_transport'] ?? 50000);

        $today     = date('Y-m-d');
        $nextNomor = $this->model->generateNextNumber($today, $kodeKlas, $kodeInst);
        $users     = $this->userModel->allActive();
        $pageTitle = 'Buat Surat Terformat';

        $this->layout('surat.form', compact(
            'jenis', 'nextNomor', 'kodeKlas', 'kodeInst', 'tarifKm', 'capTrans', 'users', 'pageTitle'
        ));
    }

    public function store(): void
    {
        $this->verifyCsrf();
        $payload = $this->collectPayload();
        if (!$payload['perihal']) {
            Session::flash('error', 'Perihal / Jenis Transaksi wajib diisi.');
            $this->redirect('surat/create?jenis=' . urlencode($payload['jenis_surat']));
        }

        $suratId = $this->model->insert([
            'jenis_surat'      => $payload['jenis_surat'],
            'nomor_surat'      => $payload['nomor_surat'],
            'kode_klasifikasi' => $payload['kode_klasifikasi'],
            'kode_instansi'    => $payload['kode_instansi'],
            'tanggal_surat'    => $payload['tanggal_surat'],
            'unit'             => $payload['unit'],
            'perihal'          => $payload['perihal'],
            'total_nominal'    => $payload['total_nominal'],
            'data_json'        => json_encode($payload['data'], JSON_UNESCAPED_UNICODE),
            'status'           => $payload['status'],
            'created_by'       => Session::get('user_id'),
        ]);

        $this->saveItemsWithUploads($suratId, $payload['items']);
        $this->model->replaceApprovals($suratId, $payload['approvals']);
        $this->saveLampiranUploads($suratId);

        $this->logActivity('create', 'surat', $suratId, "Buat {$payload['jenis_surat']}: {$payload['perihal']}");
        Session::flash('success', 'Surat berhasil disimpan.');
        $this->redirect("surat/detail/{$suratId}");
    }

    public function edit(string $id): void
    {
        $surat = $this->model->findFull((int)$id);
        if (!$surat) {
            Session::flash('error', 'Surat tidak ditemukan.');
            $this->redirect('surat');
        }

        $cfg       = $this->settingsModel->getAllAsArray();
        $kodeKlas  = $surat['kode_klasifikasi'] ?: ($cfg['surat_kode_klasifikasi'] ?? '102.5');
        $kodeInst  = $surat['kode_instansi'] ?: ($cfg['surat_kode_instansi'] ?? 'YAM');
        $tarifKm   = (int)($cfg['surat_tarif_km'] ?? 2000);
        $capTrans  = (int)($cfg['surat_cap_transport'] ?? 50000);
        $jenis     = $surat['jenis_surat'];
        $nextNomor = $surat['nomor_surat'];
        $users     = $this->userModel->allActive();
        $pageTitle = 'Edit Surat';

        $this->layout('surat.form', compact(
            'surat', 'jenis', 'nextNomor', 'kodeKlas', 'kodeInst', 'tarifKm', 'capTrans', 'users', 'pageTitle'
        ));
    }

    public function update(string $id): void
    {
        $this->verifyCsrf();
        $suratId = (int)$id;
        $existing = $this->model->find($suratId);
        if (!$existing) {
            Session::flash('error', 'Surat tidak ditemukan.');
            $this->redirect('surat');
        }

        $payload = $this->collectPayload();
        $this->model->update($suratId, [
            'jenis_surat'      => $payload['jenis_surat'],
            'nomor_surat'      => $payload['nomor_surat'],
            'kode_klasifikasi' => $payload['kode_klasifikasi'],
            'kode_instansi'    => $payload['kode_instansi'],
            'tanggal_surat'    => $payload['tanggal_surat'],
            'unit'             => $payload['unit'],
            'perihal'          => $payload['perihal'],
            'total_nominal'    => $payload['total_nominal'],
            'data_json'        => json_encode($payload['data'], JSON_UNESCAPED_UNICODE),
            'status'           => $payload['status'],
        ]);

        $this->saveItemsWithUploads($suratId, $payload['items']);
        $this->model->replaceApprovals($suratId, $payload['approvals']);
        $this->saveLampiranUploads($suratId);

        $this->logActivity('update', 'surat', $suratId, "Update {$payload['jenis_surat']}: {$payload['perihal']}");
        Session::flash('success', 'Perubahan surat berhasil disimpan.');
        $this->redirect("surat/detail/{$suratId}");
    }

    public function detail(string $id): void
    {
        $surat = $this->model->findFull((int)$id);
        if (!$surat) {
            Session::flash('error', 'Surat tidak ditemukan.');
            $this->redirect('surat');
        }
        $users     = $this->userModel->allActive();
        $pageTitle = 'Detail Surat';
        $this->layout('surat.detail', compact('surat', 'users', 'pageTitle'));
    }

    public function delete(): void
    {
        $this->verifyCsrf();
        $id = (int)$this->post('id');
        if ($id) {
            $this->model->delete($id);
            $this->logActivity('delete', 'surat', $id);
            Session::flash('success', 'Surat berhasil dihapus.');
        }
        $this->redirect('surat');
    }

    public function deleteLampiran(): void
    {
        $this->verifyCsrf();
        $lampiranId = (int)$this->post('lampiran_id');
        $suratId    = (int)$this->post('surat_id');
        $filePath   = $this->model->deleteLampiran($lampiranId, $suratId);
        if ($filePath) {
            (new Uploader())->delete("surat/{$suratId}/{$filePath}");
            $this->jsonSuccess(null, 'Lampiran dihapus.');
        }
        $this->jsonError('Lampiran tidak ditemukan.', 404);
    }

    public function nextNumberAjax(): void
    {
        $tgl  = $this->get('tanggal', date('Y-m-d'));
        $klas = $this->get('klasifikasi', '102.5');
        $inst = $this->get('instansi', 'YAM');
        $this->jsonSuccess(['nomor' => $this->model->generateNextNumber($tgl, $klas, $inst)]);
    }

    public function printPreview(string $id): void
    {
        $surat = $this->model->findFull((int)$id);
        if (!$surat) {
            Session::flash('error', 'Surat tidak ditemukan.');
            $this->redirect('surat');
        }
        $isPdfMode = false;
        $this->view('surat.pdf_template', compact('surat', 'isPdfMode'));
    }

    public function downloadPdf(string $id): void
    {
        $surat = $this->model->findFull((int)$id);
        if (!$surat) {
            Session::flash('error', 'Surat tidak ditemukan.');
            $this->redirect('surat');
        }

        $pdfBinary = $this->buildPdfBinary($surat);
        $filename  = $this->buildPdfFilename($surat);

        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Content-Length: ' . strlen($pdfBinary));
        echo $pdfBinary;
        exit;
    }

    public function sendEmail(string $id): void
    {
        $this->verifyCsrf();
        $suratId = (int)$id;
        $surat   = $this->model->findFull($suratId);
        if (!$surat) {
            Session::flash('error', 'Surat tidak ditemukan.');
            $this->redirect('surat');
        }

        $toEmail = trim($this->post('penerima_email', ''));
        $toName  = trim($this->post('penerima_nama', ''));
        $ccEmail = trim($this->post('cc_email', ''));
        $subject = trim($this->post('subjek', '')) ?: ('Dokumen HR/GA: ' . $surat['perihal']);
        $pesan   = trim($this->post('pesan', ''));

        if (!filter_var($toEmail, FILTER_VALIDATE_EMAIL)) {
            Session::flash('error', 'Alamat email penerima tidak valid.');
            $this->redirect("surat/detail/{$suratId}");
        }

        try {
            $pdfBinary = $this->buildPdfBinary($surat);
            $filename  = $this->buildPdfFilename($surat);

            $jenisLabel = SuratModel::JENIS_LIST[$surat['jenis_surat']] ?? $surat['jenis_surat'];
            $bodyHtml = Mailer::template(
                $subject,
                '<h2>' . Helper::e($jenisLabel) . '</h2>'
                . '<p>' . nl2br(Helper::e($pesan ?: 'Terlampir kami kirimkan dokumen resmi dari HR/GA Yayasan Am Badar.')) . '</p>'
                . '<div class="info-box">'
                . '<div class="info-row"><span class="info-label">Nomor / Jenis</span><span class="info-val">' . Helper::e($surat['nomor_surat'] ?: '-') . '</span></div>'
                . '<div class="info-row"><span class="info-label">Tanggal</span><span class="info-val">' . Helper::dateId($surat['tanggal_surat']) . '</span></div>'
                . '<div class="info-row"><span class="info-label">Unit</span><span class="info-val">' . Helper::e($surat['unit']) . '</span></div>'
                . '<div class="info-row"><span class="info-label">Perihal</span><span class="info-val">' . Helper::e($surat['perihal']) . '</span></div>'
                . '</div>'
                . '<p style="font-size:12px;color:#666">Dokumen lengkap beserta lampiran terpasang sebagai file PDF pada email ini.</p>',
                'Email ini dikirim oleh Portal HR/GA Yayasan Am Badar.'
            );

            $mailer = new Mailer();
            $ok = $mailer->send($toEmail, $toName, $subject, $bodyHtml, [[
                'filename' => $filename,
                'content'  => $pdfBinary,
                'mime'     => 'application/pdf',
            ]], $ccEmail);

            if ($ok) {
                $this->model->logEmail($suratId, $toEmail, $ccEmail, $subject, 'sent', null, Session::get('user_id'));
                $this->model->update($suratId, ['status' => 'sent']);
                $this->logActivity('send_email', 'surat', $suratId, "Kirim email ke {$toEmail}");
                Session::flash('success', "Dokumen PDF berhasil dikirim ke {$toEmail}.");
            } else {
                $err = implode('; ', $mailer->getErrors());
                $this->model->logEmail($suratId, $toEmail, $ccEmail, $subject, 'failed', $err, Session::get('user_id'));
                Session::flash('error', 'Gagal mengirim email: ' . $err);
            }
        } catch (\Throwable $e) {
            $this->model->logEmail($suratId, $toEmail, $ccEmail, $subject, 'failed', $e->getMessage(), Session::get('user_id'));
            Session::flash('error', 'Gagal memproses PDF/Email: ' . $e->getMessage());
        }

        $this->redirect("surat/detail/{$suratId}");
    }

    /* ── Helpers internal ──────────────────────────────────── */

    private function buildPdfBinary(array $surat): string
    {
        $autoload = ROOT_PATH . '/vendor/autoload.php';
        if (!file_exists($autoload)) {
            throw new \RuntimeException('Library Dompdf belum terpasang. Jalankan composer install.');
        }
        require_once $autoload;

        $isPdfMode = true;
        $html = $this->capture('surat.pdf_template', compact('surat', 'isPdfMode'));

        $options = new \Dompdf\Options();
        $options->set('isRemoteEnabled', true);
        $options->set('isHtml5ParserEnabled', true);
        $options->set('defaultFont', 'DejaVu Sans');

        $dompdf = new \Dompdf\Dompdf($options);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        return $dompdf->output();
    }

    private function buildPdfFilename(array $surat): string
    {
        $slug = Helper::slug($surat['jenis_surat'] . '-' . ($surat['nomor_surat'] ?: $surat['perihal']));
        return substr($slug, 0, 60) . '-' . $surat['id'] . '.pdf';
    }

    private function collectPayload(): array
    {
        $jenis    = $this->post('jenis_surat', 'rfp_perjalanan');
        $tanggal  = $this->post('tanggal_surat', date('Y-m-d'));
        $klas     = trim($this->post('kode_klasifikasi', '102.5')) ?: '102.5';
        $inst     = trim($this->post('kode_instansi', 'YAM')) ?: 'YAM';
        $nomor    = trim($this->post('nomor_surat', ''));
        $unit     = trim($this->post('unit', 'Yayasan Am Badar'));
        $perihal  = trim($this->post('perihal', ''));
        $status   = $this->post('status', 'approved');
        if (!in_array($status, ['draft', 'pending', 'approved', 'sent'], true)) {
            $status = 'approved';
        }

        if ($jenis === 'tugas_lembur' && !$nomor) {
            $nomor = $this->model->generateNextNumber($tanggal, $klas, $inst);
        }

        // Metadata spesifik template
        $data = [
            'kota_surat'              => trim($this->post('kota_surat', 'Bogor')),
            'judul_lampiran_perjalanan' => trim($this->post('judul_lampiran_perjalanan', '')),
            'subjudul_lampiran'       => trim($this->post('subjudul_lampiran', '')),
            'tarif_per_km'            => (int)$this->post('tarif_per_km', 2000),
            'cap_transport'           => (int)$this->post('cap_transport', 50000),
            // Tugas lembur
            'pemberi_nama'            => trim($this->post('pemberi_nama', '')),
            'pemberi_jabatan'         => trim($this->post('pemberi_jabatan', '')),
            'penerima_nama'           => trim($this->post('penerima_nama', '')),
            'penerima_jabatan'        => trim($this->post('penerima_jabatan', '')),
            'hari_tanggal_lembur'     => trim($this->post('hari_tanggal_lembur', '')),
            'durasi_lembur'           => trim($this->post('durasi_lembur', 'sesuai presensi')),
            'lokasi_lembur'           => trim($this->post('lokasi_lembur', '')),
            'alasan_lembur'           => trim($this->post('alasan_lembur', '')),
            'hasil_diharapkan'        => trim($this->post('hasil_diharapkan', '')),
            'nb_lembur'               => trim($this->post('nb_lembur', '')),
            // Agenda umum
            'pihak_terkait'           => trim($this->post('pihak_terkait', '')),
            'ringkasan_isi'           => trim($this->post('ringkasan_isi', '')),
        ];

        // Items (RFP & Perjalanan Dinas)
        $descs   = $_POST['item_deskripsi'] ?? [];
        $noms    = $_POST['item_nominal'] ?? [];
        $reks    = $_POST['item_rekening'] ?? [];
        $dasars  = $_POST['item_dasar'] ?? [];
        $rPergi  = $_POST['item_rute_pergi'] ?? [];
        $rPulang = $_POST['item_rute_pulang'] ?? [];
        $jaraks  = $_POST['item_jarak_km'] ?? [];
        $oldFoto = $_POST['item_foto_existing'] ?? [];

        $items = [];
        $totalNominal = 0.0;
        if (is_array($descs)) {
            foreach ($descs as $idx => $d) {
                $d = trim((string)$d);
                if ($d === '') continue;
                $nom = (float)preg_replace('/[^0-9.]/', '', (string)($noms[$idx] ?? 0));
                $totalNominal += $nom;
                $items[] = [
                    'idx'             => $idx,
                    'deskripsi'       => $d,
                    'nominal'         => $nom,
                    'rekening_tujuan' => trim((string)($reks[$idx] ?? '')),
                    'dasar_url'       => trim((string)($dasars[$idx] ?? '')),
                    'rute_pergi'      => trim((string)($rPergi[$idx] ?? '')),
                    'rute_pulang'     => trim((string)($rPulang[$idx] ?? '')),
                    'jarak_km'        => (float)str_replace(',', '.', (string)($jaraks[$idx] ?? 0)),
                    'foto_bukti'      => trim((string)($oldFoto[$idx] ?? '')),
                ];
            }
        }

        // Approvals / Tanda Tangan
        $apPeran   = $_POST['ap_peran'] ?? [];
        $apPosisi  = $_POST['ap_posisi'] ?? [];
        $apUserId  = $_POST['ap_user_id'] ?? [];
        $apNama    = $_POST['ap_nama'] ?? [];
        $apJabatan = $_POST['ap_jabatan'] ?? [];

        $userMap = [];
        foreach ($this->userModel->allActive() as $u) {
            $userMap[(int)$u['id']] = $u;
        }

        $approvals = [];
        if (is_array($apNama)) {
            foreach ($apNama as $idx => $nm) {
                $nm = trim((string)$nm);
                $uid = (int)($apUserId[$idx] ?? 0);
                if ($nm === '' && $uid && isset($userMap[$uid])) {
                    $nm = $userMap[$uid]['name'];
                }
                if ($nm === '') continue;
                $jab = trim((string)($apJabatan[$idx] ?? ''));
                if ($jab === '' && $uid && isset($userMap[$uid])) {
                    $jab = $userMap[$uid]['jabatan'] ?? ucfirst($userMap[$uid]['role']);
                }
                $ttd = ($uid && isset($userMap[$uid])) ? ($userMap[$uid]['ttd_image'] ?? null) : null;
                $approvals[] = [
                    'peran_label'     => trim((string)($apPeran[$idx] ?? 'Dibuat oleh')),
                    'posisi_section'  => ($apPosisi[$idx] ?? 'utama') === 'lampiran' ? 'lampiran' : 'utama',
                    'user_id'         => $uid ?: null,
                    'nama_pejabat'    => $nm,
                    'jabatan_pejabat' => $jab,
                    'ttd_image'       => $ttd,
                    'status_ttd'      => 'signed',
                    'signed_at'       => date('Y-m-d H:i:s'),
                ];
            }
        }

        return [
            'jenis_surat'      => $jenis,
            'nomor_surat'      => $nomor ?: null,
            'kode_klasifikasi' => $klas,
            'kode_instansi'    => $inst,
            'tanggal_surat'    => $tanggal,
            'unit'             => $unit,
            'perihal'          => $perihal,
            'total_nominal'    => $totalNominal,
            'data'             => $data,
            'status'           => $status,
            'items'            => $items,
            'approvals'        => $approvals,
        ];
    }

    private function saveItemsWithUploads(int $suratId, array $items): void
    {
        $uploader = new Uploader();
        foreach ($items as &$it) {
            $idx = $it['idx'];
            if (!empty($_FILES['item_foto_bukti']['tmp_name'][$idx])) {
                $file = [
                    'name'     => $_FILES['item_foto_bukti']['name'][$idx],
                    'type'     => $_FILES['item_foto_bukti']['type'][$idx],
                    'tmp_name' => $_FILES['item_foto_bukti']['tmp_name'][$idx],
                    'error'    => $_FILES['item_foto_bukti']['error'][$idx],
                    'size'     => $_FILES['item_foto_bukti']['size'][$idx],
                ];
                $res = $uploader->uploadSuratFile($file, $suratId, 'maps');
                if ($res['success']) {
                    $it['foto_bukti'] = $res['filename'];
                }
            }
        }
        unset($it);
        $this->model->replaceItems($suratId, $items);
    }

    private function saveLampiranUploads(int $suratId): void
    {
        if (empty($_FILES['lampiran_file']['tmp_name']) || !is_array($_FILES['lampiran_file']['tmp_name'])) {
            return;
        }
        $uploader = new Uploader();
        $juduls   = $_POST['lampiran_judul'] ?? [];
        foreach ($_FILES['lampiran_file']['tmp_name'] as $idx => $tmp) {
            if (!$tmp) continue;
            $file = [
                'name'     => $_FILES['lampiran_file']['name'][$idx],
                'type'     => $_FILES['lampiran_file']['type'][$idx],
                'tmp_name' => $tmp,
                'error'    => $_FILES['lampiran_file']['error'][$idx],
                'size'     => $_FILES['lampiran_file']['size'][$idx],
            ];
            $res = $uploader->uploadSuratFile($file, $suratId, 'lampiran');
            if ($res['success']) {
                $judul = trim((string)($juduls[$idx] ?? ''));
                $this->model->addLampiran($suratId, $judul, $res['filename'], $idx + 1);
            }
        }
    }
}
