<?php
$jenisList = SuratModel::JENIS_LIST;
$unitList  = array_merge(['' => 'Semua Unit'], SuratModel::UNIT_LIST);
$statusBadge = [
    'draft'    => '<span class="badge bg-secondary">Draft</span>',
    'pending'  => '<span class="badge bg-warning text-dark">Menunggu</span>',
    'approved' => '<span class="badge bg-success">Disetujui</span>',
    'sent'     => '<span class="badge bg-primary"><i class="bi bi-envelope-check me-1"></i>Terkirim</span>',
];
?>

<!-- Ringkasan & Quick Create -->
<div class="row g-3 mb-3">
  <div class="col-6 col-md-3">
    <div class="page-card mb-0 text-center py-3">
      <div class="fs-3 fw-bold text-success"><?= (int)$stats['total'] ?></div>
      <div class="small text-muted">Total Dokumen / Surat</div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="page-card mb-0 text-center py-3">
      <div class="fs-3 fw-bold text-primary"><?= (int)$stats['total_rfp'] ?></div>
      <div class="small text-muted">Request For Payment</div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="page-card mb-0 text-center py-3">
      <div class="fs-3 fw-bold text-warning"><?= (int)$stats['total_lembur'] ?></div>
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

<!-- Shortcut Template Cepat -->
<div class="page-card mb-3">
  <div class="page-card-header">
    <h5 class="mb-0"><i class="bi bi-file-earmark-plus me-2 text-success"></i>Buat Surat Terformat Baru</h5>
  </div>
  <div class="d-flex flex-wrap gap-2">
    <a href="<?= Helper::baseUrl('surat/create?jenis=rfp_perjalanan') ?>" class="btn btn-success btn-sm">
      <i class="bi bi-car-front me-1"></i>+ RFP Reimburse Perjalanan
    </a>
    <a href="<?= Helper::baseUrl('surat/create?jenis=tugas_lembur') ?>" class="btn btn-primary btn-sm">
      <i class="bi bi-clock-history me-1"></i>+ Surat Tugas Lembur
    </a>
    <a href="<?= Helper::baseUrl('surat/create?jenis=rfp_operasional') ?>" class="btn btn-dark btn-sm">
      <i class="bi bi-receipt me-1"></i>+ RFP Tagihan / Operasional
    </a>
    <a href="<?= Helper::baseUrl('surat/create?jenis=surat_keluar') ?>" class="btn btn-outline-secondary btn-sm">
      <i class="bi bi-journal-arrow-up me-1"></i>+ Catat Agenda Surat
    </a>
  </div>
</div>

<!-- Filter -->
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

<!-- Tabel Agenda Surat -->
<div class="page-card">
  <div class="page-card-header">
    <h5 class="mb-0"><i class="bi bi-envelope-paper me-2 text-success"></i>Daftar Surat &amp; Pengajuan
      <span class="badge bg-secondary ms-2"><?= count($rows) ?> data</span>
    </h5>
  </div>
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

<?php
$extraJs = '<script>$(function(){ if ($("#tblSurat tbody tr").length > 1 || ($("#tblSurat tbody tr td").length > 1)) { $("#tblSurat").DataTable({order:[[1,"desc"]]}); } });</script>';
?>
