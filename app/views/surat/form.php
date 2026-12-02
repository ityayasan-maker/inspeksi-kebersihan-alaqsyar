<?php
$isEdit    = isset($surat);
$actionUrl = Helper::baseUrl($isEdit ? "surat/edit/{$surat['id']}" : 'surat/create');
$d         = $surat['data'] ?? [];
$items     = $surat['items'] ?? [];
$approvals = $surat['approvals'] ?? [];
$lampiran  = $surat['lampiran'] ?? [];

$tanggalVal = $surat['tanggal_surat'] ?? date('Y-m-d');
$unitVal    = $surat['unit'] ?? ($jenis === 'rfp_perjalanan' ? 'SMP Al-AqSyar' : 'Yayasan Am Badar');
$perihalVal = $surat['perihal'] ?? '';
$statusVal  = $surat['status'] ?? 'approved';
$tarifVal   = $d['tarif_per_km'] ?? $tarifKm;
$capVal     = $d['cap_transport'] ?? $capTrans;

if (empty($approvals)) {
    if ($jenis === 'rfp_perjalanan') {
        $approvals = [
            ['peran_label'=>'Diverifikasi oleh', 'posisi_section'=>'utama', 'user_id'=>'', 'nama_pejabat'=>'Mas Agung Prawira Utama', 'jabatan_pejabat'=>'Koordinator HR-GA'],
            ['peran_label'=>'Dibuat oleh', 'posisi_section'=>'utama', 'user_id'=>Session::get('user_id'), 'nama_pejabat'=>Session::user()['name'] ?? 'Mohamad Pandu Agung', 'jabatan_pejabat'=>'Admin HR-GA'],
            ['peran_label'=>'Mengetahui', 'posisi_section'=>'lampiran', 'user_id'=>'', 'nama_pejabat'=>'Yosep Fauzi, S.Pd', 'jabatan_pejabat'=>'Kepala SMP Al-AqSyar'],
            ['peran_label'=>'Ketua Pelaksana', 'posisi_section'=>'lampiran', 'user_id'=>'', 'nama_pejabat'=>'Eki Yuliyanti, M.Pd', 'jabatan_pejabat'=>'Ketua Pelaksana'],
        ];
    } elseif ($jenis === 'tugas_lembur') {
        $approvals = [
            ['peran_label'=>'Pemberi Tugas', 'posisi_section'=>'utama', 'user_id'=>Session::get('user_id'), 'nama_pejabat'=>Session::user()['name'] ?? '', 'jabatan_pejabat'=>'Koordinator'],
        ];
    } else {
        $approvals = [
            ['peran_label'=>'Diverifikasi oleh', 'posisi_section'=>'utama', 'user_id'=>'', 'nama_pejabat'=>'Hanif Hikmat', 'jabatan_pejabat'=>'Koordinator IT'],
            ['peran_label'=>'Diverifikasi oleh', 'posisi_section'=>'utama', 'user_id'=>'', 'nama_pejabat'=>'Mas Agung Prawira Utama', 'jabatan_pejabat'=>'Koordinator HR-GA'],
            ['peran_label'=>'Dibuat oleh', 'posisi_section'=>'utama', 'user_id'=>Session::get('user_id'), 'nama_pejabat'=>Session::user()['name'] ?? 'Mohamad Pandu Agung', 'jabatan_pejabat'=>'Admin HR-GA'],
            ['peran_label'=>'Disetujui oleh', 'posisi_section'=>'utama', 'user_id'=>'', 'nama_pejabat'=>'Nadia Ambadar, S.H., M.H.', 'jabatan_pejabat'=>'Plt. Ketua Harian Yayasan'],
        ];
    }
}

$templateCards = [
    'rfp_perjalanan'  => ['label' => 'RFP Reimburse Perjalanan', 'desc' => 'Reimburse transport guru/staf + Lampiran Maps', 'icon' => 'bi-car-front'],
    'tugas_lembur'    => ['label' => 'Surat Tugas Lembur',       'desc' => 'Penugasan lembur resmi + Lampiran foto',      'icon' => 'bi-clock-history'],
    'rfp_operasional' => ['label' => 'RFP Tagihan / Operasional','desc' => 'Pengajuan pembayaran langganan / invoice',     'icon' => 'bi-receipt'],
    'surat_keluar'    => ['label' => 'Agenda Surat Umum',        'desc' => 'Pencatatan arsip surat masuk / keluar',       'icon' => 'bi-journal-text'],
];
?>

<style>
.tpl-tab {
  border: 1.5px solid #e2e8f0;
  border-radius: 10px;
  padding: 10px 12px;
  cursor: pointer;
  background: #fff;
  transition: border-color .15s, background .15s;
  text-align: left;
  width: 100%;
}
.tpl-tab:hover { border-color: #93c5fd; background: #f8fafc; }
.tpl-tab.active {
  border-color: #1d4ed8;
  background: #eff6ff;
}
.tpl-tab .tpl-title { font-weight: 600; font-size: 13px; color: #0e1b5c; }
.tpl-tab .tpl-desc  { font-size: 11px; color: #64748b; }
</style>

<div class="page-card">
  <div class="page-card-header">
    <h5 class="mb-0"><i class="bi bi-file-earmark-text me-2 text-primary"></i><?= Helper::e($pageTitle) ?></h5>
    <a href="<?= Helper::baseUrl('surat') ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
  </div>

  <form method="POST" action="<?= $actionUrl ?>" enctype="multipart/form-data" id="suratForm">
    <?= Helper::csrfField() ?>
    <input type="hidden" name="jenis_surat" id="jenisSurat" value="<?= Helper::e($jenis) ?>">
    <input type="hidden" name="kode_klasifikasi" id="kodeKlas" value="<?= Helper::e($kodeKlas) ?>">
    <input type="hidden" name="kode_instansi" id="kodeInst" value="<?= Helper::e($kodeInst) ?>">

    <!-- LANGKAH 1: PILIH JENIS SURAT -->
    <div class="mb-4">
      <label class="form-label small text-uppercase text-muted mb-2">1. Pilih Format Dokumen</label>
      <div class="row g-2">
        <?php foreach ($templateCards as $k => $tc): ?>
          <div class="col-6 col-md-3">
            <button type="button" class="tpl-tab <?= $jenis === $k ? 'active' : '' ?>" onclick="selectTemplate('<?= $k ?>')">
              <div class="tpl-title"><i class="bi <?= $tc['icon'] ?> me-1 text-primary"></i><?= $tc['label'] ?></div>
              <div class="tpl-desc mt-1"><?= $tc['desc'] ?></div>
            </button>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- LANGKAH 2: INFORMASI UTAMA -->
    <div class="border rounded-3 p-3 mb-4 bg-white">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <span class="fw-bold small text-uppercase text-primary">2. Informasi Utama</span>
        <button class="btn btn-link btn-sm text-decoration-none p-0" type="button" data-bs-toggle="collapse" data-bs-target="#opsiLanjutan">
          <i class="bi bi-sliders me-1"></i>Opsi Lanjutan
        </button>
      </div>

      <div class="row g-3">
        <div class="col-md-3">
          <label class="form-label">Tanggal <span class="text-danger">*</span></label>
          <input type="date" name="tanggal_surat" id="tanggalSurat" class="form-control" value="<?= Helper::e($tanggalVal) ?>" required>
        </div>
        <div class="col-md-3">
          <label class="form-label">Unit <span class="text-danger">*</span></label>
          <input type="text" name="unit" id="inpUnit" class="form-control" list="unitSuggestions" value="<?= Helper::e($unitVal) ?>" required>
          <datalist id="unitSuggestions">
            <?php foreach (SuratModel::UNIT_LIST as $u): ?>
              <option value="<?= Helper::e($u) ?>">
            <?php endforeach; ?>
          </datalist>
        </div>
        <div class="col-md-6">
          <label class="form-label" id="lblPerihal">Perihal / Jenis Transaksi <span class="text-danger">*</span></label>
          <input type="text" name="perihal" class="form-control" value="<?= Helper::e($perihalVal) ?>" placeholder="Contoh: Reimburse Perjalanan Kajian Wali Murid..." required>
        </div>

        <div class="col-md-4" id="nomorWrap">
          <label class="form-label">Nomor Surat <span class="text-muted small">(Otomatis)</span></label>
          <div class="input-group">
            <input type="text" name="nomor_surat" id="nomorSurat" class="form-control" value="<?= Helper::e($nextNomor ?? '') ?>">
            <button type="button" class="btn btn-outline-primary" id="btnGenNomor" title="Generate Nomor Berikutnya">
              <i class="bi bi-arrow-clockwise"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- Opsi Lanjutan (disembunyikan agar form tidak membingungkan) -->
      <div class="collapse mt-3 pt-3 border-top" id="opsiLanjutan">
        <div class="row g-2">
          <div class="col-md-3">
            <label class="form-label small">Status Dokumen</label>
            <select name="status" class="form-select form-select-sm">
              <?php foreach (['approved'=>'Disetujui / Siap Kirim','draft'=>'Draft','pending'=>'Menunggu Verifikasi','sent'=>'Terkirim'] as $k=>$v): ?>
                <option value="<?= $k ?>" <?= $statusVal===$k?'selected':'' ?>><?= $v ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-3">
            <label class="form-label small">Kota Surat</label>
            <input type="text" name="kota_surat" class="form-control form-control-sm" value="<?= Helper::e($d['kota_surat'] ?? 'Bogor') ?>">
          </div>
          <div class="col-md-3 opt-perjalanan">
            <label class="form-label small">Tarif Transport / km (Rp)</label>
            <input type="number" name="tarif_per_km" id="tarifPerKm" class="form-control form-control-sm" value="<?= (int)$tarifVal ?>">
          </div>
          <div class="col-md-3 opt-perjalanan">
            <label class="form-label small">Batas Maks Transport (Rp)</label>
            <input type="number" name="cap_transport" id="capTransport" class="form-control form-control-sm" value="<?= (int)$capVal ?>">
          </div>
          <div class="col-md-6 opt-perjalanan">
            <label class="form-label small">Judul Lampiran Perjalanan</label>
            <input type="text" name="judul_lampiran_perjalanan" class="form-control form-control-sm" value="<?= Helper::e($d['judul_lampiran_perjalanan'] ?? 'LAPORAN BEBAN PERJALANAN DINAS') ?>">
          </div>
          <div class="col-md-6 opt-perjalanan">
            <label class="form-label small">Subjudul Lampiran</label>
            <input type="text" name="subjudul_lampiran" class="form-control form-control-sm" value="<?= Helper::e($d['subjudul_lampiran'] ?? '') ?>" placeholder="Contoh: Guru yang hadir kegiatan tanggal...">
          </div>
        </div>
      </div>
    </div>

    <!-- ============================================================
         SECTION A: SURAT TUGAS LEMBUR
         ============================================================ -->
    <div id="secLembur" class="border rounded-3 p-3 mb-4 bg-white d-none">
      <div class="fw-bold small text-uppercase text-primary mb-3">3. Detail Penugasan Lembur</div>
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Pemberi Tugas (Nama)</label>
          <input type="text" name="pemberi_nama" class="form-control" value="<?= Helper::e($d['pemberi_nama'] ?? '') ?>" placeholder="Nama lengkap pemberi tugas">
        </div>
        <div class="col-md-6">
          <label class="form-label">Jabatan Pemberi Tugas</label>
          <input type="text" name="pemberi_jabatan" class="form-control" value="<?= Helper::e($d['pemberi_jabatan'] ?? '') ?>" placeholder="Contoh: Koordinator IT / HR-GA">
        </div>
        <div class="col-md-6">
          <label class="form-label">Penerima Tugas (Nama)</label>
          <input type="text" name="penerima_nama" class="form-control" value="<?= Helper::e($d['penerima_nama'] ?? '') ?>" placeholder="Nama lengkap pegawai yang lembur">
        </div>
        <div class="col-md-6">
          <label class="form-label">Jabatan Penerima Tugas</label>
          <input type="text" name="penerima_jabatan" class="form-control" value="<?= Helper::e($d['penerima_jabatan'] ?? '') ?>" placeholder="Contoh: IT Support / Staff">
        </div>
        <div class="col-md-4">
          <label class="form-label">Hari, Tanggal Lembur</label>
          <input type="text" name="hari_tanggal_lembur" class="form-control" value="<?= Helper::e($d['hari_tanggal_lembur'] ?? '') ?>" placeholder="Sabtu, 21 November 2026">
        </div>
        <div class="col-md-4">
          <label class="form-label">Durasi</label>
          <input type="text" name="durasi_lembur" class="form-control" value="<?= Helper::e($d['durasi_lembur'] ?? 'sesuai presensi') ?>">
        </div>
        <div class="col-md-4">
          <label class="form-label">Lokasi</label>
          <input type="text" name="lokasi_lembur" class="form-control" value="<?= Helper::e($d['lokasi_lembur'] ?? '') ?>" placeholder="Unit SMK dan SMP Al-AqSyar">
        </div>
        <div class="col-md-6">
          <label class="form-label">Alasan Penugasan</label>
          <textarea name="alasan_lembur" class="form-control" rows="2" placeholder="Jelaskan alasan lembur..."><?= Helper::e($d['alasan_lembur'] ?? '') ?></textarea>
        </div>
        <div class="col-md-6">
          <label class="form-label">Hasil yang Diharapkan</label>
          <textarea name="hasil_diharapkan" class="form-control" rows="2" placeholder="Output pekerjaan yang diharapkan..."><?= Helper::e($d['hasil_diharapkan'] ?? '') ?></textarea>
        </div>
        <div class="col-12">
          <label class="form-label">Catatan Tambahan / Fee Lembur (NB)</label>
          <input type="text" name="nb_lembur" class="form-control" value="<?= Helper::e($d['nb_lembur'] ?? '') ?>" placeholder="Contoh: NB: karena sampai malam, fee lembur menjadi Rp150.000.">
        </div>
      </div>
    </div>

    <!-- ============================================================
         SECTION B: AGENDA UMUM
         ============================================================ -->
    <div id="secAgenda" class="border rounded-3 p-3 mb-4 bg-white d-none">
      <div class="fw-bold small text-uppercase text-primary mb-3">3. Detail Agenda Surat</div>
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Pengirim / Tujuan Surat</label>
          <input type="text" name="pihak_terkait" class="form-control" value="<?= Helper::e($d['pihak_terkait'] ?? '') ?>">
        </div>
        <div class="col-12">
          <label class="form-label">Ringkasan Isi Surat</label>
          <textarea name="ringkasan_isi" class="form-control" rows="3"><?= Helper::e($d['ringkasan_isi'] ?? '') ?></textarea>
        </div>
      </div>
    </div>

    <!-- ============================================================
         SECTION C: ITEM RFP
         ============================================================ -->
    <div id="secRfp" class="border rounded-3 p-3 mb-4 bg-white">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <span class="fw-bold small text-uppercase text-primary">3. Daftar Rincian Pembayaran</span>
        <span class="fw-bold text-primary">Total: <span id="totalNominalText">Rp 0</span></span>
      </div>

      <div class="table-responsive">
        <table class="table table-bordered align-middle table-sm" id="tblItems">
          <thead class="table-light">
            <tr>
              <th style="width:32px">#</th>
              <th id="thDesc">Nama / Deskripsi</th>
              <th class="col-maps" style="width:110px">Jarak (km)</th>
              <th style="width:130px">Nominal (Rp)</th>
              <th style="width:170px">Rekening Tujuan</th>
              <th>Dasar Pengajuan (Link)</th>
              <th class="col-maps" style="width:170px">Bukti Maps</th>
              <th style="width:36px"></th>
            </tr>
          </thead>
          <tbody id="itemsBody">
            <?php
              $renderItems = !empty($items) ? $items : [['deskripsi'=>'','nominal'=>0,'rekening_tujuan'=>($jenis==='rfp_perjalanan'?'Sesuai no rekening guru':''),'dasar_url'=>'','rute_pergi'=>'Rumah - SMP Al-AqSyar','rute_pulang'=>'SMP Al-AqSyar - Rumah','jarak_km'=>0,'foto_bukti'=>'']];
              foreach ($renderItems as $idx => $it):
            ?>
            <tr class="item-row">
              <td class="text-center row-num small text-muted"><?= $idx + 1 ?></td>
              <td>
                <input type="text" name="item_deskripsi[]" class="form-control form-control-sm" value="<?= Helper::e($it['deskripsi']) ?>" placeholder="Nama / Keterangan...">
                <input type="hidden" name="item_rute_pergi[]" value="<?= Helper::e($it['rute_pergi'] ?: 'Rumah - SMP Al-AqSyar') ?>">
                <input type="hidden" name="item_rute_pulang[]" value="<?= Helper::e($it['rute_pulang'] ?: 'SMP Al-AqSyar - Rumah') ?>">
              </td>
              <td class="col-maps">
                <input type="number" step="0.1" name="item_jarak_km[]" class="form-control form-control-sm inp-jarak text-center" value="<?= (float)$it['jarak_km'] ?>">
              </td>
              <td>
                <input type="number" name="item_nominal[]" class="form-control form-control-sm inp-nominal text-end fw-semibold" value="<?= (int)$it['nominal'] ?>">
              </td>
              <td>
                <input type="text" name="item_rekening[]" class="form-control form-control-sm" value="<?= Helper::e($it['rekening_tujuan'] ?? '') ?>" placeholder="Rekening / E-Wallet">
              </td>
              <td>
                <input type="text" name="item_dasar[]" class="form-control form-control-sm" value="<?= Helper::e($it['dasar_url'] ?? '') ?>" placeholder="Link Drive / Catatan">
              </td>
              <td class="col-maps">
                <input type="hidden" name="item_foto_existing[]" value="<?= Helper::e($it['foto_bukti'] ?? '') ?>">
                <?php if (!empty($it['foto_bukti']) && isset($surat['id'])): ?>
                  <img src="<?= Helper::uploadUrl("surat/{$surat['id']}/{$it['foto_bukti']}") ?>" class="rounded mb-1 d-block" style="max-height:42px">
                <?php endif; ?>
                <input type="file" name="item_foto_bukti[]" class="form-control form-control-sm" accept="image/*">
              </td>
              <td class="text-center">
                <button type="button" class="btn btn-sm btn-outline-danger btn-del-row" title="Hapus"><i class="bi bi-x"></i></button>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <button type="button" class="btn btn-sm btn-outline-primary" id="btnAddItem"><i class="bi bi-plus-lg me-1"></i>Tambah Baris</button>
    </div>

    <!-- ============================================================
         SECTION D: LAMPIRAN FOTO / BUKTI
         ============================================================ -->
    <div class="border rounded-3 p-3 mb-4 bg-white">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <span class="fw-bold small text-uppercase text-primary">4. Lampiran Foto / Bukti Tagihan <span class="text-muted fw-normal text-lowercase">(opsional, tampil di halaman berikutnya)</span></span>
        <button type="button" class="btn btn-sm btn-outline-primary" id="btnAddLampiran"><i class="bi bi-plus-lg me-1"></i>Tambah Lampiran</button>
      </div>

      <?php if (!empty($lampiran)): ?>
        <div class="row g-2 mb-3">
          <?php foreach ($lampiran as $lp): ?>
            <div class="col-6 col-md-3" id="lp-card-<?= $lp['id'] ?>">
              <div class="border rounded p-2 text-center bg-light">
                <img src="<?= Helper::uploadUrl("surat/{$surat['id']}/{$lp['file_path']}") ?>" class="img-fluid rounded mb-1" style="max-height:80px;object-fit:cover">
                <div class="small text-truncate"><?= Helper::e($lp['judul'] ?: 'Lampiran') ?></div>
                <button type="button" class="btn btn-xs btn-outline-danger mt-1 py-0 px-2" style="font-size:11px"
                        onclick="removeExistingLampiran(<?= $lp['id'] ?>, <?= $surat['id'] ?>)">Hapus</button>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <div id="lampiranContainer" class="row g-2">
        <div class="col-md-6 lampiran-row">
          <div class="input-group input-group-sm">
            <input type="text" name="lampiran_judul[]" class="form-control" placeholder="Judul lampiran (opsional)">
            <input type="file" name="lampiran_file[]" class="form-control" accept="image/*">
          </div>
        </div>
      </div>
    </div>

    <!-- ============================================================
         SECTION E: PENANDATANGAN
         ============================================================ -->
    <div class="border rounded-3 p-3 mb-4 bg-white">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <span class="fw-bold small text-uppercase text-primary">5. Penandatangan Dokumen</span>
        <button type="button" class="btn btn-sm btn-outline-primary" id="btnAddApproval"><i class="bi bi-plus-lg me-1"></i>Tambah</button>
      </div>
      <div class="table-responsive">
        <table class="table table-sm align-middle mb-0" id="tblApprovals">
          <thead class="table-light">
            <tr>
              <th>Peran</th>
              <th>Posisi</th>
              <th>Pilih User (Auto TTD)</th>
              <th>Nama Pejabat</th>
              <th>Jabatan</th>
              <th style="width:36px"></th>
            </tr>
          </thead>
          <tbody id="approvalsBody">
            <?php foreach ($approvals as $ap): ?>
            <tr class="ap-row">
              <td><input type="text" name="ap_peran[]" class="form-control form-control-sm" value="<?= Helper::e($ap['peran_label']) ?>"></td>
              <td>
                <select name="ap_posisi[]" class="form-select form-select-sm">
                  <option value="utama" <?= ($ap['posisi_section']??'utama')==='utama'?'selected':'' ?>>Utama</option>
                  <option value="lampiran" <?= ($ap['posisi_section']??'utama')==='lampiran'?'selected':'' ?>>Lampiran</option>
                </select>
              </td>
              <td>
                <select name="ap_user_id[]" class="form-select form-select-sm sel-ap-user">
                  <option value="">-- Manual --</option>
                  <?php foreach ($users as $u): ?>
                    <option value="<?= $u['id'] ?>"
                            data-name="<?= Helper::e($u['name']) ?>"
                            data-jabatan="<?= Helper::e($u['jabatan'] ?? ucfirst($u['role'])) ?>"
                            <?= ((int)($ap['user_id']??0) === (int)$u['id']) ? 'selected' : '' ?>>
                      <?= Helper::e($u['name']) ?> <?= !empty($u['ttd_image']) ? '(TTD)' : '' ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </td>
              <td><input type="text" name="ap_nama[]" class="form-control form-control-sm ap-nama" value="<?= Helper::e($ap['nama_pejabat']) ?>"></td>
              <td><input type="text" name="ap_jabatan[]" class="form-control form-control-sm ap-jabatan" value="<?= Helper::e($ap['jabatan_pejabat']) ?>"></td>
              <td><button type="button" class="btn btn-sm btn-outline-danger btn-del-ap"><i class="bi bi-x"></i></button></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

    <div class="d-flex gap-2">
      <button type="submit" class="btn btn-success px-4"><i class="bi bi-check-lg me-1"></i>Simpan &amp; Lihat Preview</button>
      <a href="<?= Helper::baseUrl('surat') ?>" class="btn btn-outline-secondary">Batal</a>
    </div>
  </form>
</div>

<script>
const jenisEl = document.getElementById('jenisSurat');

function selectTemplate(jenis) {
  jenisEl.value = jenis;
  document.querySelectorAll('.tpl-tab').forEach(b => {
    b.classList.toggle('active', b.getAttribute('onclick').includes("'" + jenis + "'"));
  });
  toggleSections();
}

function toggleSections() {
  const j = jenisEl.value;
  document.getElementById('secLembur').classList.toggle('d-none', j !== 'tugas_lembur');
  document.getElementById('secAgenda').classList.toggle('d-none', j !== 'surat_keluar' && j !== 'surat_masuk');

  const isRfp = (j === 'rfp_perjalanan' || j === 'rfp_operasional');
  document.getElementById('secRfp').classList.toggle('d-none', !isRfp);
  document.getElementById('nomorWrap').classList.toggle('d-none', isRfp);

  const isPerj = (j === 'rfp_perjalanan');
  document.querySelectorAll('.opt-perjalanan').forEach(el => el.classList.toggle('d-none', !isPerj));
  document.querySelectorAll('.col-maps').forEach(el => el.classList.toggle('d-none', !isPerj));
  document.getElementById('thDesc').textContent = isPerj ? 'Nama Guru / Pegawai' : 'Description / Item Tagihan';
  document.getElementById('lblPerihal').innerHTML = isRfp
    ? 'Jenis Transaksi <span class="text-danger">*</span>'
    : 'Perihal Surat <span class="text-danger">*</span>';
}

document.addEventListener('DOMContentLoaded', function() {
  toggleSections();

  function recalcTotal() {
    let total = 0;
    document.querySelectorAll('.inp-nominal').forEach(inp => {
      total += parseFloat(inp.value || 0);
    });
    document.getElementById('totalNominalText').textContent = 'Rp ' + total.toLocaleString('id-ID');
  }
  recalcTotal();

  document.getElementById('itemsBody').addEventListener('input', function(e) {
    if (e.target.classList.contains('inp-jarak')) {
      const km    = parseFloat(e.target.value || 0);
      const tarif = parseFloat(document.getElementById('tarifPerKm').value || 2000);
      const cap   = parseFloat(document.getElementById('capTransport').value || 50000);
      let biaya   = Math.round(km * 2 * tarif);
      if (cap > 0 && biaya > cap) biaya = cap;
      e.target.closest('tr').querySelector('.inp-nominal').value = biaya;
    }
    recalcTotal();
  });

  document.getElementById('btnAddItem').addEventListener('click', function() {
    const tbody = document.getElementById('itemsBody');
    const first = tbody.querySelector('tr.item-row');
    const clone = first.cloneNode(true);
    clone.querySelectorAll('input').forEach(inp => {
      if (inp.name === 'item_rute_pergi[]') inp.value = 'Rumah - SMP Al-AqSyar';
      else if (inp.name === 'item_rute_pulang[]') inp.value = 'SMP Al-AqSyar - Rumah';
      else if (inp.name === 'item_rekening[]') inp.value = jenisEl.value === 'rfp_perjalanan' ? 'Sesuai no rekening guru' : '';
      else if (inp.type === 'number') inp.value = 0;
      else inp.value = '';
    });
    clone.querySelectorAll('img').forEach(img => img.remove());
    tbody.appendChild(clone);
    document.querySelectorAll('#itemsBody tr.item-row').forEach((r, i) => r.querySelector('.row-num').textContent = i + 1);
    toggleSections();
  });

  document.getElementById('itemsBody').addEventListener('click', function(e) {
    const btn = e.target.closest('.btn-del-row');
    if (!btn) return;
    if (document.querySelectorAll('#itemsBody tr.item-row').length > 1) {
      btn.closest('tr').remove();
      document.querySelectorAll('#itemsBody tr.item-row').forEach((r, i) => r.querySelector('.row-num').textContent = i + 1);
      recalcTotal();
    }
  });

  document.getElementById('btnAddLampiran').addEventListener('click', function() {
    const c = document.getElementById('lampiranContainer');
    const div = document.createElement('div');
    div.className = 'col-md-6 lampiran-row';
    div.innerHTML = `<div class="input-group input-group-sm">
      <input type="text" name="lampiran_judul[]" class="form-control" placeholder="Judul lampiran (opsional)">
      <input type="file" name="lampiran_file[]" class="form-control" accept="image/*">
    </div>`;
    c.appendChild(div);
  });

  document.getElementById('approvalsBody').addEventListener('change', function(e) {
    if (!e.target.classList.contains('sel-ap-user')) return;
    const opt = e.target.selectedOptions[0];
    const row = e.target.closest('tr');
    if (opt && opt.value) {
      row.querySelector('.ap-nama').value = opt.dataset.name || '';
      row.querySelector('.ap-jabatan').value = opt.dataset.jabatan || '';
    }
  });

  document.getElementById('btnAddApproval').addEventListener('click', function() {
    const tbody = document.getElementById('approvalsBody');
    const clone = tbody.querySelector('tr.ap-row').cloneNode(true);
    clone.querySelector('.ap-nama').value = '';
    clone.querySelector('.ap-jabatan').value = '';
    clone.querySelector('.sel-ap-user').value = '';
    tbody.appendChild(clone);
  });

  document.getElementById('approvalsBody').addEventListener('click', function(e) {
    const btn = e.target.closest('.btn-del-ap');
    if (btn && document.querySelectorAll('#approvalsBody tr.ap-row').length > 1) {
      btn.closest('tr').remove();
    }
  });

  document.getElementById('btnGenNomor').addEventListener('click', function() {
    const tgl  = document.getElementById('tanggalSurat').value;
    const klas = document.getElementById('kodeKlas').value;
    const inst = document.getElementById('kodeInst').value;
    fetch(`${window.BASE_URL}/surat/next-number?tanggal=${encodeURIComponent(tgl)}&klasifikasi=${encodeURIComponent(klas)}&instansi=${encodeURIComponent(inst)}`)
      .then(r => r.json())
      .then(res => { if (res.success) document.getElementById('nomorSurat').value = res.data.nomor; });
  });
});

function removeExistingLampiran(lampiranId, suratId) {
  if (!confirm('Hapus lampiran ini?')) return;
  const fd = new FormData();
  fd.append('_csrf', window.CSRF_TOKEN);
  fd.append('lampiran_id', lampiranId);
  fd.append('surat_id', suratId);
  fetch(`${window.BASE_URL}/surat/delete-lampiran`, { method: 'POST', body: fd })
    .then(r => r.json())
    .then(res => {
      if (res.success) document.getElementById('lp-card-' + lampiranId)?.remove();
    });
}
</script>
