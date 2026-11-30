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

// Default approvals jika form baru
if (empty($approvals)) {
    if ($jenis === 'rfp_perjalanan') {
        $approvals = [
            ['peran_label'=>'Diverifikasi oleh', 'posisi_section'=>'utama', 'user_id'=>'', 'nama_pejabat'=>'Mas Agung Prawira Utama', 'jabatan_pejabat'=>'Koordinator HR-GA'],
            ['peran_label'=>'Dibuat oleh', 'posisi_section'=>'utama', 'user_id'=>Session::get('user_id'), 'nama_pejabat'=>Session::user()['name'] ?? 'Admin HR-GA', 'jabatan_pejabat'=>'Admin HR-GA'],
            ['peran_label'=>'Mengetahui', 'posisi_section'=>'lampiran', 'user_id'=>'', 'nama_pejabat'=>'', 'jabatan_pejabat'=>'Kepala SMP Al-AqSyar'],
            ['peran_label'=>'Ketua Pelaksana', 'posisi_section'=>'lampiran', 'user_id'=>'', 'nama_pejabat'=>'', 'jabatan_pejabat'=>'Ketua Pelaksana'],
        ];
    } elseif ($jenis === 'tugas_lembur') {
        $approvals = [
            ['peran_label'=>'Pemberi Tugas', 'posisi_section'=>'utama', 'user_id'=>Session::get('user_id'), 'nama_pejabat'=>Session::user()['name'] ?? '', 'jabatan_pejabat'=>'Koordinator'],
        ];
    } else {
        $approvals = [
            ['peran_label'=>'Diverifikasi oleh', 'posisi_section'=>'utama', 'user_id'=>'', 'nama_pejabat'=>'', 'jabatan_pejabat'=>'Koordinator IT'],
            ['peran_label'=>'Diverifikasi oleh', 'posisi_section'=>'utama', 'user_id'=>'', 'nama_pejabat'=>'Mas Agung Prawira Utama', 'jabatan_pejabat'=>'Koordinator HR-GA'],
            ['peran_label'=>'Dibuat oleh', 'posisi_section'=>'utama', 'user_id'=>Session::get('user_id'), 'nama_pejabat'=>Session::user()['name'] ?? 'Admin HR-GA', 'jabatan_pejabat'=>'Admin HR-GA'],
            ['peran_label'=>'Disetujui oleh', 'posisi_section'=>'utama', 'user_id'=>'', 'nama_pejabat'=>'Nadia Ambadar, S.H., M.H.', 'jabatan_pejabat'=>'Plt. Ketua Harian Yayasan'],
        ];
    }
}
?>

<div class="page-card">
  <div class="page-card-header">
    <h5 class="mb-0"><i class="bi bi-file-earmark-text me-2 text-success"></i><?= Helper::e($pageTitle) ?></h5>
    <a href="<?= Helper::baseUrl('surat') ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
  </div>

  <form method="POST" action="<?= $actionUrl ?>" enctype="multipart/form-data" id="suratForm">
    <?= Helper::csrfField() ?>

    <!-- Info Dasar Surat -->
    <div class="row g-3 mb-4">
      <div class="col-md-4">
        <label class="form-label">Jenis / Format Surat <span class="text-danger">*</span></label>
        <select name="jenis_surat" id="jenisSurat" class="form-select" required>
          <?php foreach (SuratModel::JENIS_LIST as $k => $v): ?>
            <option value="<?= $k ?>" <?= $jenis === $k ? 'selected' : '' ?>><?= Helper::e($v) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label">Tanggal Surat <span class="text-danger">*</span></label>
        <input type="date" name="tanggal_surat" id="tanggalSurat" class="form-control" value="<?= Helper::e($tanggalVal) ?>" required>
      </div>
      <div class="col-md-3">
        <label class="form-label">Unit / Bagian <span class="text-danger">*</span></label>
        <input type="text" name="unit" class="form-control" list="unitSuggestions" value="<?= Helper::e($unitVal) ?>" required>
        <datalist id="unitSuggestions">
          <?php foreach (SuratModel::UNIT_LIST as $u): ?>
            <option value="<?= Helper::e($u) ?>">
          <?php endforeach; ?>
        </datalist>
      </div>
      <div class="col-md-2">
        <label class="form-label">Status</label>
        <select name="status" class="form-select">
          <?php foreach (['draft'=>'Draft','pending'=>'Menunggu','approved'=>'Disetujui','sent'=>'Terkirim'] as $k=>$v): ?>
            <option value="<?= $k ?>" <?= $statusVal===$k?'selected':'' ?>><?= $v ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-md-4">
        <label class="form-label">Nomor Surat <span class="text-muted small">(Otomatis / Opsional untuk RFP)</span></label>
        <div class="input-group">
          <input type="text" name="nomor_surat" id="nomorSurat" class="form-control" value="<?= Helper::e($nextNomor ?? '') ?>" placeholder="Otomatis...">
          <button type="button" class="btn btn-outline-success" id="btnGenNomor" title="Generate Nomor Berikutnya">
            <i class="bi bi-arrow-clockwise"></i>
          </button>
        </div>
        <input type="hidden" name="kode_klasifikasi" id="kodeKlas" value="<?= Helper::e($kodeKlas) ?>">
        <input type="hidden" name="kode_instansi" id="kodeInst" value="<?= Helper::e($kodeInst) ?>">
      </div>

      <div class="col-md-6">
        <label class="form-label" id="lblPerihal">Perihal / Jenis Transaksi <span class="text-danger">*</span></label>
        <input type="text" name="perihal" class="form-control" value="<?= Helper::e($perihalVal) ?>" placeholder="Contoh: Reimburse Perjalanan Kajian Wali Murid / Penugasan Lembur..." required>
      </div>

      <div class="col-md-2">
        <label class="form-label">Kota Surat</label>
        <input type="text" name="kota_surat" class="form-control" value="<?= Helper::e($d['kota_surat'] ?? 'Bogor') ?>">
      </div>
    </div>

    <!-- ============================================================
         SECTION A: SURAT TUGAS LEMBUR
         ============================================================ -->
    <div id="secLembur" class="border rounded-3 p-3 mb-4 bg-light bg-opacity-50 d-none">
      <h6 class="fw-bold text-primary mb-3"><i class="bi bi-clock-history me-2"></i>Detail Penugasan Lembur</h6>
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Nama Pemberi Tugas</label>
          <input type="text" name="pemberi_nama" class="form-control" value="<?= Helper::e($d['pemberi_nama'] ?? '') ?>" placeholder="Contoh: Muhammad Imam Hanif Hikmat">
        </div>
        <div class="col-md-6">
          <label class="form-label">Jabatan Pemberi Tugas</label>
          <input type="text" name="pemberi_jabatan" class="form-control" value="<?= Helper::e($d['pemberi_jabatan'] ?? '') ?>" placeholder="Contoh: Koordinator IT / Koordinator HR-GA">
        </div>
        <div class="col-md-6">
          <label class="form-label">Nama Penerima Tugas</label>
          <input type="text" name="penerima_nama" class="form-control" value="<?= Helper::e($d['penerima_nama'] ?? '') ?>" placeholder="Contoh: Joko Purnomo">
        </div>
        <div class="col-md-6">
          <label class="form-label">Jabatan Penerima Tugas</label>
          <input type="text" name="penerima_jabatan" class="form-control" value="<?= Helper::e($d['penerima_jabatan'] ?? '') ?>" placeholder="Contoh: IT Support">
        </div>
        <div class="col-md-4">
          <label class="form-label">Hari, Tanggal Pelaksanaan</label>
          <input type="text" name="hari_tanggal_lembur" class="form-control" value="<?= Helper::e($d['hari_tanggal_lembur'] ?? '') ?>" placeholder="Sabtu, 21 November 2026">
        </div>
        <div class="col-md-4">
          <label class="form-label">Durasi</label>
          <input type="text" name="durasi_lembur" class="form-control" value="<?= Helper::e($d['durasi_lembur'] ?? 'sesuai presensi') ?>">
        </div>
        <div class="col-md-4">
          <label class="form-label">Lokasi</label>
          <input type="text" name="lokasi_lembur" class="form-control" value="<?= Helper::e($d['lokasi_lembur'] ?? '') ?>" placeholder="Unit SMK dan SMP Al-AqSyar, Ruang Server">
        </div>
        <div class="col-md-6">
          <label class="form-label">Alasan Penugasan</label>
          <textarea name="alasan_lembur" class="form-control" rows="2" placeholder="monitoring upgrade jaringan..."><?= Helper::e($d['alasan_lembur'] ?? '') ?></textarea>
        </div>
        <div class="col-md-6">
          <label class="form-label">Hasil yang Diharapkan</label>
          <textarea name="hasil_diharapkan" class="form-control" rows="2" placeholder="pekerjaan upgrade jaringan terpantau dan tercatat..."><?= Helper::e($d['hasil_diharapkan'] ?? '') ?></textarea>
        </div>
        <div class="col-12">
          <label class="form-label">Catatan / NB (Fee Lembur)</label>
          <input type="text" name="nb_lembur" class="form-control" value="<?= Helper::e($d['nb_lembur'] ?? '') ?>" placeholder="NB: karena sampai malam, fee lembur menjadi Rp150.000.">
        </div>
      </div>
    </div>

    <!-- ============================================================
         SECTION B: AGENDA UMUM (SURAT KELUAR / MASUK)
         ============================================================ -->
    <div id="secAgenda" class="border rounded-3 p-3 mb-4 bg-light bg-opacity-50 d-none">
      <h6 class="fw-bold text-secondary mb-3"><i class="bi bi-journal-text me-2"></i>Detail Pencatatan Agenda Surat</h6>
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Pengirim / Tujuan Surat</label>
          <input type="text" name="pihak_terkait" class="form-control" value="<?= Helper::e($d['pihak_terkait'] ?? '') ?>" placeholder="Nama instansi / pihak terkait">
        </div>
        <div class="col-md-12">
          <label class="form-label">Ringkasan Isi Surat</label>
          <textarea name="ringkasan_isi" class="form-control" rows="3"><?= Helper::e($d['ringkasan_isi'] ?? '') ?></textarea>
        </div>
      </div>
    </div>

    <!-- ============================================================
         SECTION C: ITEM RFP (PERJALANAN & OPERASIONAL)
         ============================================================ -->
    <div id="secRfp" class="border rounded-3 p-3 mb-4">
      <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <h6 class="fw-bold text-success mb-0"><i class="bi bi-table me-2"></i>Rincian Request For Payment (RFP)</h6>
        <div class="d-flex gap-2 align-items-center" id="tarifConfigBox">
          <span class="small text-muted">Tarif/km:</span>
          <input type="number" name="tarif_per_km" id="tarifPerKm" class="form-control form-control-sm" style="width:90px" value="<?= (int)$tarifVal ?>">
          <span class="small text-muted">Maks (Rp):</span>
          <input type="number" name="cap_transport" id="capTransport" class="form-control form-control-sm" style="width:100px" value="<?= (int)$capVal ?>">
        </div>
      </div>

      <div id="perjalananMetaBox" class="row g-2 mb-3">
        <div class="col-md-6">
          <label class="form-label small">Judul Lampiran Perjalanan</label>
          <input type="text" name="judul_lampiran_perjalanan" class="form-control form-control-sm" value="<?= Helper::e($d['judul_lampiran_perjalanan'] ?? 'LAPORAN BEBAN PERJALANAN DINAS KEGIATAN KAJIAN WALI MURID SMP AL-AQSYAR') ?>">
        </div>
        <div class="col-md-6">
          <label class="form-label small">Keterangan Subjudul Lampiran</label>
          <input type="text" name="subjudul_lampiran" class="form-control form-control-sm" value="<?= Helper::e($d['subjudul_lampiran'] ?? '') ?>" placeholder="Contoh: Guru yang hadir Kegiatan Kajian wali murid tanggal 26 September 2026">
        </div>
      </div>

      <div class="table-responsive">
        <table class="table table-bordered align-middle table-sm" id="tblItems">
          <thead class="table-light">
            <tr>
              <th style="width:36px">#</th>
              <th>Description / Nama Pegawai</th>
              <th class="col-maps">Rute PP &amp; Jarak (km)</th>
              <th style="width:140px">Amount (Rp)</th>
              <th>No Rekening Tujuan</th>
              <th>Dasar Pengajuan (Link/Ket)</th>
              <th class="col-maps">Bukti Jarak (Maps)</th>
              <th style="width:40px"></th>
            </tr>
          </thead>
          <tbody id="itemsBody">
            <?php
              $renderItems = !empty($items) ? $items : [['deskripsi'=>'','nominal'=>0,'rekening_tujuan'=>'','dasar_url'=>'','rute_pergi'=>'Rumah - SMP Al-Aqsyar','rute_pulang'=>'SMP Al-Aqsyar - Rumah','jarak_km'=>0,'foto_bukti'=>'']];
              foreach ($renderItems as $idx => $it):
            ?>
            <tr class="item-row">
              <td class="text-center row-num"><?= $idx + 1 ?></td>
              <td>
                <input type="text" name="item_deskripsi[]" class="form-control form-control-sm" value="<?= Helper::e($it['deskripsi']) ?>" placeholder="Nama / Deskripsi item...">
              </td>
              <td class="col-maps">
                <input type="text" name="item_rute_pergi[]" class="form-control form-control-sm mb-1" value="<?= Helper::e($it['rute_pergi'] ?: 'Rumah - SMP Al-Aqsyar') ?>" placeholder="Rute Pergi">
                <input type="text" name="item_rute_pulang[]" class="form-control form-control-sm mb-1" value="<?= Helper::e($it['rute_pulang'] ?: 'SMP Al-Aqsyar - Rumah') ?>" placeholder="Rute Pulang">
                <div class="input-group input-group-sm">
                  <input type="number" step="0.1" name="item_jarak_km[]" class="form-control inp-jarak" value="<?= (float)$it['jarak_km'] ?>" placeholder="Jarak 1x">
                  <span class="input-group-text">km</span>
                </div>
              </td>
              <td>
                <input type="number" name="item_nominal[]" class="form-control form-control-sm inp-nominal text-end fw-semibold" value="<?= (int)$it['nominal'] ?>">
              </td>
              <td>
                <input type="text" name="item_rekening[]" class="form-control form-control-sm" value="<?= Helper::e($it['rekening_tujuan'] ?? '') ?>" placeholder="Rekening / Gopay...">
              </td>
              <td>
                <input type="text" name="item_dasar[]" class="form-control form-control-sm" value="<?= Helper::e($it['dasar_url'] ?? '') ?>" placeholder="https://drive.google.com/...">
              </td>
              <td class="col-maps">
                <input type="hidden" name="item_foto_existing[]" value="<?= Helper::e($it['foto_bukti'] ?? '') ?>">
                <?php if (!empty($it['foto_bukti']) && isset($surat['id'])): ?>
                  <img src="<?= Helper::uploadUrl("surat/{$surat['id']}/{$it['foto_bukti']}") ?>" class="rounded mb-1 d-block" style="max-height:48px">
                <?php endif; ?>
                <input type="file" name="item_foto_bukti[]" class="form-control form-control-sm" accept="image/*">
              </td>
              <td class="text-center">
                <button type="button" class="btn btn-sm btn-outline-danger btn-del-row" title="Hapus"><i class="bi bi-x"></i></button>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
          <tfoot>
            <tr class="table-success fw-bold">
              <td colspan="3" class="text-end" id="totalLabelCell">Total Request For Payment</td>
              <td class="text-end" id="totalNominalText">Rp 0</td>
              <td colspan="4">
                <button type="button" class="btn btn-sm btn-success" id="btnAddItem"><i class="bi bi-plus-lg me-1"></i>Tambah Baris</button>
              </td>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>

    <!-- ============================================================
         SECTION D: LAMPIRAN FOTO / BUKTI TAGIHAN (Halaman Berikutnya)
         ============================================================ -->
    <div class="border rounded-3 p-3 mb-4">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <h6 class="fw-bold mb-0"><i class="bi bi-images me-2 text-info"></i>Lampiran Foto Kegiatan / Bukti Tagihan (Halaman Berikutnya)</h6>
        <button type="button" class="btn btn-sm btn-outline-primary" id="btnAddLampiran"><i class="bi bi-plus-lg me-1"></i>Tambah Lampiran</button>
      </div>

      <?php if (!empty($lampiran)): ?>
        <div class="row g-2 mb-3">
          <?php foreach ($lampiran as $lp): ?>
            <div class="col-6 col-md-3" id="lp-card-<?= $lp['id'] ?>">
              <div class="border rounded p-2 text-center bg-light">
                <img src="<?= Helper::uploadUrl("surat/{$surat['id']}/{$lp['file_path']}") ?>" class="img-fluid rounded mb-1" style="max-height:90px;object-fit:cover">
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
            <input type="text" name="lampiran_judul[]" class="form-control" placeholder="Judul foto/tagihan (opsional)">
            <input type="file" name="lampiran_file[]" class="form-control" accept="image/*">
          </div>
        </div>
      </div>
    </div>

    <!-- ============================================================
         SECTION E: PENANDATANGAN / APPROVAL
         ============================================================ -->
    <div class="border rounded-3 p-3 mb-4">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <h6 class="fw-bold mb-0"><i class="bi bi-pen me-2 text-success"></i>Penandatangan &amp; Verifikasi Dokumen</h6>
        <button type="button" class="btn btn-sm btn-outline-success" id="btnAddApproval"><i class="bi bi-plus-lg me-1"></i>Tambah Penandatangan</button>
      </div>
      <div class="table-responsive">
        <table class="table table-sm align-middle" id="tblApprovals">
          <thead class="table-light">
            <tr>
              <th>Peran Label</th>
              <th>Posisi</th>
              <th>Pilih User (Auto TTD Digital)</th>
              <th>Nama Pejabat</th>
              <th>Jabatan</th>
              <th style="width:40px"></th>
            </tr>
          </thead>
          <tbody id="approvalsBody">
            <?php foreach ($approvals as $ap): ?>
            <tr class="ap-row">
              <td><input type="text" name="ap_peran[]" class="form-control form-control-sm" value="<?= Helper::e($ap['peran_label']) ?>" placeholder="Diverifikasi oleh"></td>
              <td>
                <select name="ap_posisi[]" class="form-select form-select-sm">
                  <option value="utama" <?= ($ap['posisi_section']??'utama')==='utama'?'selected':'' ?>>Halaman Utama</option>
                  <option value="lampiran" <?= ($ap['posisi_section']??'utama')==='lampiran'?'selected':'' ?>>Halaman Lampiran</option>
                </select>
              </td>
              <td>
                <select name="ap_user_id[]" class="form-select form-select-sm sel-ap-user">
                  <option value="">-- Manual / Non-User --</option>
                  <?php foreach ($users as $u): ?>
                    <option value="<?= $u['id'] ?>"
                            data-name="<?= Helper::e($u['name']) ?>"
                            data-jabatan="<?= Helper::e($u['jabatan'] ?? ucfirst($u['role'])) ?>"
                            <?= ((int)($ap['user_id']??0) === (int)$u['id']) ? 'selected' : '' ?>>
                      <?= Helper::e($u['name']) ?> <?= !empty($u['ttd_image']) ? '✓ TTD' : '' ?>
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
document.addEventListener('DOMContentLoaded', function() {
  const jenisEl = document.getElementById('jenisSurat');
  const secLembur = document.getElementById('secLembur');
  const secAgenda = document.getElementById('secAgenda');
  const secRfp = document.getElementById('secRfp');
  const tarifBox = document.getElementById('tarifConfigBox');
  const perjalananBox = document.getElementById('perjalananMetaBox');
  const lblPerihal = document.getElementById('lblPerihal');

  function toggleSections() {
    const j = jenisEl.value;
    secLembur.classList.toggle('d-none', j !== 'tugas_lembur');
    secAgenda.classList.toggle('d-none', j !== 'surat_keluar' && j !== 'surat_masuk');
    const isRfp = (j === 'rfp_perjalanan' || j === 'rfp_operasional');
    secRfp.classList.toggle('d-none', !isRfp);

    const isPerj = (j === 'rfp_perjalanan');
    tarifBox.classList.toggle('d-none', !isPerj);
    perjalananBox.classList.toggle('d-none', !isPerj);
    document.querySelectorAll('.col-maps').forEach(el => el.classList.toggle('d-none', !isPerj));
    document.getElementById('totalLabelCell').colSpan = isPerj ? 3 : 2;

    lblPerihal.innerHTML = isRfp
      ? 'Jenis Transaksi <span class="text-danger">*</span>'
      : 'Perihal Surat <span class="text-danger">*</span>';
  }
  jenisEl.addEventListener('change', toggleSections);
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
      const km = parseFloat(e.target.value || 0);
      const tarif = parseFloat(document.getElementById('tarifPerKm').value || 2000);
      const cap = parseFloat(document.getElementById('capTransport').value || 50000);
      let biaya = Math.round(km * 2 * tarif);
      if (cap > 0 && biaya > cap) biaya = cap;
      const row = e.target.closest('tr');
      row.querySelector('.inp-nominal').value = biaya;
    }
    recalcTotal();
  });

  document.getElementById('btnAddItem').addEventListener('click', function() {
    const tbody = document.getElementById('itemsBody');
    const first = tbody.querySelector('tr.item-row');
    const clone = first.cloneNode(true);
    clone.querySelectorAll('input').forEach(inp => {
      if (inp.name === 'item_rute_pergi[]') inp.value = 'Rumah - SMP Al-Aqsyar';
      else if (inp.name === 'item_rute_pulang[]') inp.value = 'SMP Al-Aqsyar - Rumah';
      else if (inp.type === 'number') inp.value = 0;
      else inp.value = '';
    });
    clone.querySelectorAll('img').forEach(img => img.remove());
    tbody.appendChild(clone);
    renumberRows();
    toggleSections();
  });

  document.getElementById('itemsBody').addEventListener('click', function(e) {
    const btn = e.target.closest('.btn-del-row');
    if (!btn) return;
    const rows = document.querySelectorAll('#itemsBody tr.item-row');
    if (rows.length > 1) {
      btn.closest('tr').remove();
      renumberRows();
      recalcTotal();
    }
  });

  function renumberRows() {
    document.querySelectorAll('#itemsBody tr.item-row').forEach((r, i) => {
      r.querySelector('.row-num').textContent = i + 1;
    });
  }

  document.getElementById('btnAddLampiran').addEventListener('click', function() {
    const c = document.getElementById('lampiranContainer');
    const div = document.createElement('div');
    div.className = 'col-md-6 lampiran-row';
    div.innerHTML = `<div class="input-group input-group-sm">
      <input type="text" name="lampiran_judul[]" class="form-control" placeholder="Judul foto/tagihan (opsional)">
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
    const first = tbody.querySelector('tr.ap-row');
    const clone = first.cloneNode(true);
    clone.querySelector('.ap-nama').value = '';
    clone.querySelector('.ap-jabatan').value = '';
    clone.querySelector('.sel-ap-user').value = '';
    tbody.appendChild(clone);
  });

  document.getElementById('approvalsBody').addEventListener('click', function(e) {
    const btn = e.target.closest('.btn-del-ap');
    if (!btn) return;
    if (document.querySelectorAll('#approvalsBody tr.ap-row').length > 1) {
      btn.closest('tr').remove();
    }
  });

  document.getElementById('btnGenNomor').addEventListener('click', function() {
    const tgl = document.getElementById('tanggalSurat').value;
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
