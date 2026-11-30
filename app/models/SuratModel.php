<?php
/**
 * SuratModel — Pencatatan Agenda, Penomoran Otomatis & 3 Template Surat Terformat HR/GA
 */
class SuratModel extends Model
{
    protected string $table = 'surat';

    public const JENIS_LIST = [
        'rfp_perjalanan'  => 'RFP — Reimburse Perjalanan Dinas',
        'tugas_lembur'    => 'Surat Tugas Lembur',
        'rfp_operasional' => 'RFP — Tagihan / Langganan Operasional',
        'surat_keluar'    => 'Agenda Surat Keluar (Umum)',
        'surat_masuk'     => 'Agenda Surat Masuk',
    ];

    public const UNIT_LIST = [
        'Yayasan Am Badar' => 'Yayasan Am Badar',
        'SMP Al-AqSyar'    => 'SMP Al-AqSyar',
        'SMK Al-AqSyar'    => 'SMK Al-AqSyar',
        'Masjid Al-Haramain' => 'Masjid Al-Haramain',
    ];

    public function getFiltered(array $f = []): array
    {
        $sql = "SELECT s.*, u.name AS created_by_name,
                       (SELECT COUNT(*) FROM surat_lampiran sl WHERE sl.surat_id = s.id) AS jml_lampiran
                FROM surat s
                LEFT JOIN users u ON u.id = s.created_by
                WHERE 1=1";
        $params = [];

        if (!empty($f['jenis_surat'])) {
            $sql .= " AND s.jenis_surat = ?";
            $params[] = $f['jenis_surat'];
        }
        if (!empty($f['unit'])) {
            $sql .= " AND s.unit = ?";
            $params[] = $f['unit'];
        }
        if (!empty($f['status'])) {
            $sql .= " AND s.status = ?";
            $params[] = $f['status'];
        }
        if (!empty($f['tanggal_dari'])) {
            $sql .= " AND s.tanggal_surat >= ?";
            $params[] = $f['tanggal_dari'];
        }
        if (!empty($f['tanggal_sampai'])) {
            $sql .= " AND s.tanggal_surat <= ?";
            $params[] = $f['tanggal_sampai'];
        }
        if (!empty($f['q'])) {
            $q = '%' . $f['q'] . '%';
            $sql .= " AND (s.nomor_surat LIKE ? OR s.perihal LIKE ? OR s.unit LIKE ?)";
            $params[] = $q;
            $params[] = $q;
            $params[] = $q;
        }

        $sql .= " ORDER BY s.tanggal_surat DESC, s.id DESC";
        return $this->query($sql, $params);
    }

    public function getStats(): array
    {
        return $this->queryOne(
            "SELECT
                COUNT(*) AS total,
                SUM(CASE WHEN jenis_surat = 'tugas_lembur' THEN 1 ELSE 0 END) AS total_lembur,
                SUM(CASE WHEN jenis_surat IN ('rfp_perjalanan','rfp_operasional') THEN 1 ELSE 0 END) AS total_rfp,
                SUM(CASE WHEN status = 'sent' THEN 1 ELSE 0 END) AS total_sent,
                COALESCE(SUM(CASE WHEN jenis_surat IN ('rfp_perjalanan','rfp_operasional') THEN total_nominal ELSE 0 END), 0) AS sum_rfp
             FROM surat"
        ) ?: ['total'=>0,'total_lembur'=>0,'total_rfp'=>0,'total_sent'=>0,'sum_rfp'=>0];
    }

    public function generateNextNumber(string $tanggal, string $kodeKlasifikasi = '102.5', string $kodeInstansi = 'YAM'): string
    {
        $ts    = strtotime($tanggal) ?: time();
        $year  = (int)date('Y', $ts);
        $month = (int)date('n', $ts);
        $romawi = ['', 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'][$month] ?? 'I';

        $rows = $this->query(
            "SELECT nomor_surat FROM surat WHERE YEAR(tanggal_surat) = ? AND nomor_surat IS NOT NULL AND nomor_surat != ''",
            [$year]
        );
        $maxNum = 0;
        foreach ($rows as $r) {
            if (preg_match('/^(\d+)\//', trim($r['nomor_surat']), $m)) {
                $val = (int)$m[1];
                if ($val > $maxNum) $maxNum = $val;
            }
        }
        $next = $maxNum + 1;
        return sprintf('%04d/%s/%s/%s/%d', $next, $kodeKlasifikasi, $kodeInstansi, $romawi, $year);
    }

    public function findFull(int $id): ?array
    {
        $surat = $this->queryOne(
            "SELECT s.*, u.name AS created_by_name, u.email AS created_by_email
             FROM surat s
             LEFT JOIN users u ON u.id = s.created_by
             WHERE s.id = ? LIMIT 1",
            [$id]
        );
        if (!$surat) return null;

        $surat['data'] = json_decode($surat['data_json'] ?? '{}', true) ?: [];
        $surat['items'] = $this->query(
            "SELECT * FROM surat_items WHERE surat_id = ? ORDER BY urutan ASC, id ASC",
            [$id]
        );
        $surat['lampiran'] = $this->query(
            "SELECT * FROM surat_lampiran WHERE surat_id = ? ORDER BY urutan ASC, id ASC",
            [$id]
        );
        $surat['approvals'] = $this->query(
            "SELECT a.*, u.ttd_image AS user_ttd_image
             FROM surat_approvals a
             LEFT JOIN users u ON u.id = a.user_id
             WHERE a.surat_id = ? ORDER BY a.posisi_section ASC, a.urutan ASC, a.id ASC",
            [$id]
        );
        $surat['email_logs'] = $this->query(
            "SELECT l.*, u.name AS sent_by_name
             FROM surat_email_logs l
             LEFT JOIN users u ON u.id = l.sent_by
             WHERE l.surat_id = ? ORDER BY l.sent_at DESC",
            [$id]
        );
        return $surat;
    }

    public function replaceItems(int $suratId, array $items): void
    {
        $this->db->prepare("DELETE FROM surat_items WHERE surat_id = ?")->execute([$suratId]);
        $stmt = $this->db->prepare(
            "INSERT INTO surat_items (surat_id, urutan, deskripsi, nominal, rekening_tujuan, dasar_url, rute_pergi, rute_pulang, jarak_km, foto_bukti)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );
        foreach ($items as $idx => $it) {
            $stmt->execute([
                $suratId,
                $idx + 1,
                $it['deskripsi'] ?? '',
                (float)($it['nominal'] ?? 0),
                $it['rekening_tujuan'] ?? null,
                $it['dasar_url'] ?? null,
                $it['rute_pergi'] ?? null,
                $it['rute_pulang'] ?? null,
                (float)($it['jarak_km'] ?? 0),
                $it['foto_bukti'] ?? null,
            ]);
        }
    }

    public function replaceApprovals(int $suratId, array $approvals): void
    {
        $this->db->prepare("DELETE FROM surat_approvals WHERE surat_id = ?")->execute([$suratId]);
        $stmt = $this->db->prepare(
            "INSERT INTO surat_approvals (surat_id, urutan, peran_label, posisi_section, user_id, nama_pejabat, jabatan_pejabat, ttd_image, status_ttd, signed_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );
        foreach ($approvals as $idx => $ap) {
            $stmt->execute([
                $suratId,
                $idx + 1,
                $ap['peran_label'] ?? 'Dibuat oleh',
                $ap['posisi_section'] ?? 'utama',
                !empty($ap['user_id']) ? (int)$ap['user_id'] : null,
                $ap['nama_pejabat'] ?? '',
                $ap['jabatan_pejabat'] ?? '',
                $ap['ttd_image'] ?? null,
                $ap['status_ttd'] ?? 'signed',
                $ap['signed_at'] ?? date('Y-m-d H:i:s'),
            ]);
        }
    }

    public function addLampiran(int $suratId, string $judul, string $filePath, int $urutan = 1): int
    {
        $stmt = $this->db->prepare(
            "INSERT INTO surat_lampiran (surat_id, judul, file_path, urutan) VALUES (?, ?, ?, ?)"
        );
        $stmt->execute([$suratId, $judul, $filePath, $urutan]);
        return (int)$this->db->lastInsertId();
    }

    public function deleteLampiran(int $lampiranId, int $suratId): ?string
    {
        $row = $this->queryOne("SELECT file_path FROM surat_lampiran WHERE id = ? AND surat_id = ?", [$lampiranId, $suratId]);
        if (!$row) return null;
        $this->db->prepare("DELETE FROM surat_lampiran WHERE id = ? AND surat_id = ?")->execute([$lampiranId, $suratId]);
        return $row['file_path'];
    }

    public function logEmail(int $suratId, string $penerima, string $cc, string $subjek, string $status, ?string $error, int $sentBy): void
    {
        $stmt = $this->db->prepare(
            "INSERT INTO surat_email_logs (surat_id, penerima_email, cc_email, subjek, status, error_message, sent_by)
             VALUES (?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([$suratId, $penerima, $cc ?: null, $subjek, $status, $error, $sentBy]);
    }
}
