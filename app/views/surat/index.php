<?php
$jenisList = SuratModel::JENIS_LIST;
$unitList  = array_merge(['' => 'Semua Unit'], SuratModel::UNIT_LIST);
$statusBadge = [
    'draft'    => '<span class="badge bg-secondary">Draft</span>',
    'pending'  => '<span class="badge bg-warning text-dark">Menunggu</span>',
    'approved' => '<span class="badge bg-success">Disetujui</span>',
    'sent'     => '<span class="badge bg-primary"><i class="bi bi-envelope-check me-1"></i>Terkirim</span>',
];
$jenisIcon = [
    'rfp_perjalanan'  => ['icon' => 'bi-file-earmark-spreadsheet-fill', 'color' => '#1d4ed8'],
    'tugas_lembur'    => ['icon' => 'bi-file-earmark-text-fill',        'color' => '#0e1b5c'],
    'rfp_operasional' => ['icon' => 'bi-file-earmark-ruled-fill',       'color' => '#dc2626'],
    'surat_keluar'    => ['icon' => 'bi-file-earmark-arrow-up-fill',    'color' => '#0284c7'],
    'surat_masuk'     => ['icon' => 'bi-file-earmark-arrow-down-fill',  'color' => '#475569'],
];
?>

<style>
.surat-icon-card {
  border: 1.5px solid #e2e8f0;
  border-radius: 14px;
  background: #fff;
  padding: 18px 14px 14px;
  text-align: center;
  cursor: pointer;
  transition: border-color .2s ease, box-shadow .2s ease, transform .2s ease;
  height: 100%;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
}
.surat-icon-card:hover {
  border-color: #1d4ed8;
  box-shadow: 0 10px 24px rgba(14, 27, 92, .12);
  transform: translateY(-2px);
}
.surat-icon-wrap {
  height: 74px;
  display: flex;
  align-items: center;
  justify-content: center;
  margin-bottom: 10px;
}
.surat-icon-glyph {
  font-size: 46px;
  display: inline-block;
  transition: transform .24s cubic-bezier(.34, 1.56, .64, 1), filter .24s ease;
}
.surat-icon-card:hover .surat-icon-glyph {
  transform: scale(1.25);
  filter: drop-shadow(0 6px 10px rgba(29, 78, 216, .22));
}
.view-popup-menu .dropdown-item {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 8px 14px;
  font-size: 13px;
}
.view-popup-menu .view-dot {
  width: 6px;
  height: 6px;
  border-radius: 50%;
  background: #1d4ed8;
  opacity: 0;
}
.view-popup-menu .dropdown-item.active-view .view-dot {
  opacity: 1;
}
.view-popup-menu .dropdown-item.active-view {
  font-weight: 600;
  color: #0e1b5c;
  background: #eff6ff;
}
</style>

<!-- Ringkasan & Quick Create -->
<div class="row g-3 mb-3">
  <div class="col-6 col-md-3">
    <div class="page-card mb-0 text-center py-3">
      <div class="fs-3 fw-bold text-primary"><?= (int)$stats['total'] ?></div>
      <div class="small text-muted">Total Dokumen / Surat</div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="page-card mb-0 text-center py-3">
      <div class="fs-3 fw-bold" style="color:#0e1b5c"><?= (int)$stats['total_rfp'] ?></div>
      <div class="small text-muted">Request For Payment</div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="page-card mb-0 text-center py-3">
      <div class="fs-3 fw-bold text-info"><?= (int)$stats['total_lembur'] ?></div>
      <div class="small text-muted">Surat Tugas Lembur</div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="page-card mb-0 text-center py-3">
      <div class="fs-5 fw-bold text-dark mt-1">Rp <?= number_format((float)$stats['sum_rfp'], 0, ',', '.') ?></div>
      <div class="small text-muted mt-1">Total Nilai RFP</div>
    </div>
  </div>
</div>

<!-- Filter & Aksi Cepat -->
<div class="page-card mb-3">
  <form method="GET" action="<?= Helper::baseUrl('surat') ?>" class="row g-2 align-items-end">
    <div class="col-md-3">
      <label class="form-label small">Jenis Surat</label>
      <select name="jenis_surat" class="form-select form-select-sm">
        <option value="">Semua Jenis</option>
        <?php foreach ($jenisList as $k => $v): ?>
          <option value="<?= $k ?>" <?= $filters['jenis_surat']===$k?'selected':'' ?>><?= Helper::e($v) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-2">
      <label class="form-label small">Unit</label>
      <select name="unit" class="form-select form-select-sm">
        <?php foreach ($unitList as $k => $v): ?>
          <option value="<?= Helper::e($k) ?>" <?= $filters['unit']===$k?'selected':'' ?>><?= Helper::e($v) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-2">
      <label class="form-label small">Dari Tanggal</label>
      <input type="date" name="tanggal_dari" class="form-control form-control-sm" value="<?= Helper::e($filters['tanggal_dari']) ?>">
    </div>
    <div class="col-md-2">
      <label class="form-label small">Sampai Tanggal</label>
      <input type="date" name="tanggal_sampai" class="form-control form-control-sm" value="<?= Helper::e($filters['tanggal_sampai']) ?>">
    </div>
    <div class="col-md-3">
      <label class="form-label small">Cari Nomor / Perihal</label>
      <div class="input-group input-group-sm">
        <input type="text" name="q" class="form-control" value="<?= Helper::e($filters['q']) ?>" placeholder="Nomor atau perihal...">
        <button class="btn btn-success" type="submit"><i class="bi bi-search"></i></button>
        <a href="<?= Helper::baseUrl('surat') ?>" class="btn btn-outline-secondary"><i class="bi bi-x"></i></a>
      </div>
    </div>
  </form>
</div>

<!-- Daftar Surat + Popup View Switcher -->
<div class="page-card">
  <div class="page-card-header flex-wrap gap-2">
    <h5 class="mb-0"><i class="bi bi-envelope-paper me-2 text-primary"></i>Daftar Surat &amp; Pengajuan
      <span class="badge bg-secondary ms-2"><?= count($rows) ?></span>
    </h5>

    <div class="d-flex align-items-center gap-2">
      <!-- Buat Surat Dropdown -->
      <div class="dropdown">
        <button class="btn btn-sm btn-success dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
          <i class="bi bi-plus-lg me-1"></i>Buat Surat
        </button>
        <ul class="dropdown-menu dropdown-menu-end shadow border-0" style="min-width:240px; border-radius:10px;">
          <li><a class="dropdown-item py-2 small" href="<?= Helper::baseUrl('surat/create?jenis=rfp_perjalanan') ?>"><i class="bi bi-car-front me-2 text-primary"></i>RFP Reimburse Perjalanan</a></li>
          <li><a class="dropdown-item py-2 small" href="<?= Helper::baseUrl('surat/create?jenis=tugas_lembur') ?>"><i class="bi bi-clock-history me-2 text-primary"></i>Surat Tugas Lembur</a></li>
          <li><a class="dropdown-item py-2 small" href="<?= Helper::baseUrl('surat/create?jenis=rfp_operasional') ?>"><i class="bi bi-receipt me-2 text-danger"></i>RFP Tagihan / Operasional</a></li>
          <li><hr class="dropdown-divider my-1"></li>
          <li><a class="dropdown-item py-2 small" href="<?= Helper::baseUrl('surat/create?jenis=surat_keluar') ?>"><i class="bi bi-journal-text me-2 text-secondary"></i>Catat Agenda Surat Umum</a></li>
        </ul>
      </div>

      <!-- Button Popup View (Detail / Ikon) -->
      <div class="dropdown">
      <button class="btn btn-sm btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" id="btnViewPopup">
        <i class="bi bi-layout-three-columns me-1"></i>View: <span id="lblActiveView">Detail</span>
      </button>
      <ul class="dropdown-menu dropdown-menu-end shadow border-0 view-popup-menu" style="min-width:170px; border-radius:12px;">
        <li>
          <button type="button" class="dropdown-item" data-view-mode="detail" onclick="setSuratView('detail')">
            <span class="view-dot"></span>
            <i class="bi bi-list-ul fs-6"></i>
            <span>Detail</span>
          </button>
        </li>
        <li>
          <button type="button" class="dropdown-item" data-view-mode="ikon" onclick="setSuratView('ikon')">
            <span class="view-dot"></span>
            <i class="bi bi-grid-fill fs-6"></i>
            <span>Ikon</span>
          </button>
        </li>
      </ul>
      </div>
    </div>
  </div>

  <!-- MODE 1: VIEW DETAIL (TABEL) -->
  <div id="viewDetailBox">
    <div class="table-responsive">
      <table class="table table-hover align-middle" id="tblSurat" style="width:100%">
        <thead class="table-light">
          <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Nomor / Jenis</th>
            <th>Unit</th>
            <th>Perihal / Transaksi</th>
            <th class="text-end">Nominal</th>
            <th class="text-center">Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($rows)): ?>
            <tr><td colspan="8" class="text-center text-muted py-4">Belum ada surat tercatat. Klik tombol di atas untuk membuat surat baru.</td></tr>
          <?php endif; ?>
          <?php $no=1; foreach ($rows as $r): ?>
            <tr>
              <td class="small text-muted"><?= $no++ ?></td>
              <td class="small text-nowrap"><?= Helper::dateId($r['tanggal_surat']) ?></td>
              <td>
                <div class="fw-semibold small"><?= Helper::e($r['nomor_surat'] ?: '—') ?></div>
                <div class="text-muted" style="font-size:11px"><?= Helper::e($jenisList[$r['jenis_surat']] ?? $r['jenis_surat']) ?></div>
              </td>
              <td class="small"><?= Helper::e($r['unit']) ?></td>
              <td>
                <div class="fw-semibold small"><?= Helper::e($r['perihal']) ?></div>
                <?php if ((int)$r['jml_lampiran'] > 0): ?>
                  <span class="badge bg-light text-dark border" style="font-size:10px"><i class="bi bi-paperclip me-1"></i><?= (int)$r['jml_lampiran'] ?> lampiran</span>
                <?php endif; ?>
              </td>
              <td class="text-end small fw-semibold text-nowrap">
                <?= (float)$r['total_nominal'] > 0 ? 'Rp ' . number_format((float)$r['total_nominal'], 0, ',', '.') : '—' ?>
              </td>
              <td class="text-center"><?= $statusBadge[$r['status']] ?? $r['status'] ?></td>
              <td class="text-nowrap">
                <a href="<?= Helper::baseUrl("surat/detail/{$r['id']}") ?>" class="btn btn-sm btn-outline-primary" title="Detail &amp; Kirim Email">
                  <i class="bi bi-eye"></i>
                </a>
                <a href="<?= Helper::baseUrl("surat/pdf/{$r['id']}") ?>" class="btn btn-sm btn-outline-danger" title="Download PDF">
                  <i class="bi bi-file-earmark-pdf"></i>
                </a>
                <a href="<?= Helper::baseUrl("surat/edit/{$r['id']}") ?>" class="btn btn-sm btn-outline-warning" title="Edit">
                  <i class="bi bi-pencil"></i>
                </a>
                <form id="del-surat-<?= $r['id'] ?>" method="POST" action="<?= Helper::baseUrl('surat/delete') ?>" class="d-inline">
                  <?= Helper::csrfField() ?>
                  <input type="hidden" name="id" value="<?= $r['id'] ?>">
                  <button type="button" class="btn btn-sm btn-outline-secondary" onclick="confirmDelete('del-surat-<?= $r['id'] ?>')" title="Hapus">
                    <i class="bi bi-trash"></i>
                  </button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- MODE 2: VIEW IKON (KOTAK DOKUMEN FILE MANAGER) -->
  <div id="viewIkonBox" class="d-none">
    <?php if (empty($rows)): ?>
      <div class="text-center text-muted py-5">
        <i class="bi bi-folder2-open fs-1 d-block mb-2"></i>
        Belum ada dokumen surat tercatat.
      </div>
    <?php else: ?>
      <div class="row g-3">
        <?php foreach ($rows as $r):
          $ico = $jenisIcon[$r['jenis_surat']] ?? ['icon' => 'bi-file-earmark-fill', 'color' => '#1d4ed8'];
        ?>
        <div class="col-6 col-sm-4 col-md-3 col-lg-2">
          <div class="surat-icon-card" onclick="window.location='<?= Helper::baseUrl("surat/detail/{$r['id']}") ?>'">
            <div>
              <div class="surat-icon-wrap">
                <i class="bi <?= $ico['icon'] ?> surat-icon-glyph" style="color:<?= $ico['color'] ?>"></i>
              </div>
              <div class="fw-semibold small text-truncate-2 mb-1" title="<?= Helper::e($r['perihal']) ?>">
                <?= Helper::e($r['perihal']) ?>
              </div>
              <div class="text-muted" style="font-size:11px">
                <?= Helper::e($r['nomor_surat'] ?: Helper::dateId($r['tanggal_surat'])) ?>
              </div>
              <?php if ((float)$r['total_nominal'] > 0): ?>
                <div class="fw-bold text-primary mt-1" style="font-size:11.5px">
                  Rp <?= number_format((float)$r['total_nominal'], 0, ',', '.') ?>
                </div>
              <?php endif; ?>
            </div>
            <div class="mt-2 pt-2 border-top d-flex justify-content-between align-items-center" onclick="event.stopPropagation()">
              <?= $statusBadge[$r['status']] ?? $r['status'] ?>
              <div class="d-flex gap-1">
                <a href="<?= Helper::baseUrl("surat/pdf/{$r['id']}") ?>" class="btn btn-xs btn-outline-danger py-0 px-1" title="PDF" style="font-size:11px">
                  <i class="bi bi-file-earmark-pdf"></i>
                </a>
                <a href="<?= Helper::baseUrl("surat/edit/{$r['id']}") ?>" class="btn btn-xs btn-outline-warning py-0 px-1" title="Edit" style="font-size:11px">
                  <i class="bi bi-pencil"></i>
                </a>
              </div>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</div>

<?php
$extraJs = <<<'JS'
<script>
function setSuratView(mode) {
  const detailBox = document.getElementById('viewDetailBox');
  const ikonBox   = document.getElementById('viewIkonBox');
  const lbl       = document.getElementById('lblActiveView');

  if (mode === 'ikon') {
    detailBox.classList.add('d-none');
    ikonBox.classList.remove('d-none');
    lbl.textContent = 'Ikon';
  } else {
    ikonBox.classList.add('d-none');
    detailBox.classList.remove('d-none');
    lbl.textContent = 'Detail';
  }

  document.querySelectorAll('.view-popup-menu [data-view-mode]').forEach(btn => {
    btn.classList.toggle('active-view', btn.dataset.viewMode === mode);
  });

  localStorage.setItem('surat_view_mode', mode);
}

$(function(){
  const savedMode = localStorage.getItem('surat_view_mode') || 'detail';
  setSuratView(savedMode);
  if ($("#tblSurat tbody tr").length > 1 || ($("#tblSurat tbody tr td").length > 1)) {
    $("#tblSurat").DataTable({order:[[1,"desc"]]});
  }
});
</script>
JS;
?>
