<?php
$jenisLabel = SuratModel::JENIS_LIST[$surat['jenis_surat']] ?? $surat['jenis_surat'];
$statusBadge = [
    'draft'    => '<span class="badge bg-secondary">Draft</span>',
    'pending'  => '<span class="badge bg-warning text-dark">Menunggu</span>',
    'approved' => '<span class="badge bg-success">Disetujui</span>',
    'sent'     => '<span class="badge bg-primary"><i class="bi bi-envelope-check me-1"></i>Terkirim ke Email</span>',
];
?>

<!-- Toolbar Aksi -->
<div class="page-card mb-3">
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div>
      <h5 class="mb-1 fw-bold"><?= Helper::e($surat['perihal']) ?></h5>
      <div class="small text-muted">
        <?= Helper::e($jenisLabel) ?> •
        <strong><?= Helper::e($surat['nomor_surat'] ?: 'Tanpa Nomor') ?></strong> •
        <?= Helper::dateId($surat['tanggal_surat']) ?> •
        <?= $statusBadge[$surat['status']] ?? $surat['status'] ?>
      </div>
    </div>
    <div class="d-flex flex-wrap gap-2">
      <a href="<?= Helper::baseUrl('surat') ?>" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Kembali
      </a>
      <a href="<?= Helper::baseUrl("surat/edit/{$surat['id']}") ?>" class="btn btn-sm btn-outline-warning">
        <i class="bi bi-pencil me-1"></i>Edit
      </a>
      <a href="<?= Helper::baseUrl("surat/print/{$surat['id']}") ?>" target="_blank" class="btn btn-sm btn-outline-dark">
        <i class="bi bi-printer me-1"></i>Cetak Preview
      </a>
      <a href="<?= Helper::baseUrl("surat/pdf/{$surat['id']}") ?>" class="btn btn-sm btn-danger">
        <i class="bi bi-file-earmark-pdf me-1"></i>Download PDF
      </a>
      <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#emailModal">
        <i class="bi bi-send me-1"></i>Kirim ke Email
      </button>
    </div>
  </div>
</div>

<!-- Preview Dokumen Resmi -->
<div class="page-card mb-3 p-0 overflow-hidden">
  <div class="bg-light px-3 py-2 border-bottom small fw-semibold text-muted">
    <i class="bi bi-file-text me-1"></i>Tampilan Dokumen Resmi (Siap Cetak / PDF)
  </div>
  <iframe src="<?= Helper::baseUrl("surat/print/{$surat['id']}") ?>"
          style="width:100%; height:680px; border:0; background:#fff;"
          title="Preview Dokumen"></iframe>
</div>

<!-- Log Pengiriman Email -->
<div class="page-card">
  <div class="page-card-header">
    <h6 class="mb-0 fw-bold"><i class="bi bi-envelope-check me-2 text-primary"></i>Riwayat Pengiriman Email</h6>
  </div>
  <?php if (empty($surat['email_logs'])): ?>
    <p class="text-muted small mb-0">Dokumen ini belum pernah dikirim ke email penerima. Klik tombol <strong>Kirim ke Email</strong> di atas untuk mengirim PDF.</p>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table table-sm align-middle mb-0">
        <thead class="table-light">
          <tr><th>Waktu</th><th>Penerima</th><th>CC</th><th>Subjek</th><th>Status</th><th>Pengirim</th></tr>
        </thead>
        <tbody>
          <?php foreach ($surat['email_logs'] as $lg): ?>
          <tr>
            <td class="small"><?= Helper::formatDatetime($lg['sent_at']) ?></td>
            <td class="small fw-semibold"><?= Helper::e($lg['penerima_email']) ?></td>
            <td class="small text-muted"><?= Helper::e($lg['cc_email'] ?: '-') ?></td>
            <td class="small"><?= Helper::e($lg['subjek']) ?></td>
            <td>
              <?php if ($lg['status'] === 'sent'): ?>
                <span class="badge bg-success">Terkirim</span>
              <?php else: ?>
                <span class="badge bg-danger" title="<?= Helper::e($lg['error_message'] ?? '') ?>">Gagal</span>
              <?php endif; ?>
            </td>
            <td class="small"><?= Helper::e($lg['sent_by_name'] ?? '-') ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>

<!-- Modal Kirim Email -->
<div class="modal fade" id="emailModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" action="<?= Helper::baseUrl("surat/send-email/{$surat['id']}") ?>" class="modal-content">
      <?= Helper::csrfField() ?>
      <div class="modal-header">
        <h5 class="modal-title"><i class="bi bi-send me-2 text-success"></i>Kirim Dokumen PDF ke Email</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="alert alert-info small py-2">
          <i class="bi bi-paperclip me-1"></i>File PDF dokumen ini (beserta halaman lampirannya) akan otomatis terlampir di email.
        </div>
        <div class="mb-3">
          <label class="form-label small fw-semibold">Pilih Cepat dari Pengguna (Opsional)</label>
          <select id="selEmailUser" class="form-select form-select-sm">
            <option value="">-- Ketik manual atau pilih pengguna --</option>
            <?php foreach ($users as $u): ?>
              <option value="<?= Helper::e($u['email']) ?>" data-name="<?= Helper::e($u['name']) ?>">
                <?= Helper::e($u['name']) ?> (<?= Helper::e($u['email']) ?>)
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label small fw-semibold">Email Penerima <span class="text-danger">*</span></label>
          <input type="email" name="penerima_email" id="inpToEmail" class="form-control" required placeholder="nama@alaqsyar.sch.id">
        </div>
        <div class="mb-3">
          <label class="form-label small fw-semibold">Nama Penerima</label>
          <input type="text" name="penerima_nama" id="inpToName" class="form-control" placeholder="Bapak/Ibu ...">
        </div>
        <div class="mb-3">
          <label class="form-label small fw-semibold">CC Email <span class="text-muted">(pisahkan koma jika lebih dari 1)</span></label>
          <input type="text" name="cc_email" class="form-control" placeholder="keuangan@alaqsyar.sch.id, ...">
        </div>
        <div class="mb-3">
          <label class="form-label small fw-semibold">Subjek Email <span class="text-danger">*</span></label>
          <input type="text" name="subjek" class="form-control" required value="<?= Helper::e(($surat['nomor_surat'] ? "[{$surat['nomor_surat']}] " : '') . $surat['perihal']) ?>">
        </div>
        <div class="mb-0">
          <label class="form-label small fw-semibold">Pesan Pengantar</label>
          <textarea name="pesan" class="form-control" rows="3">Assalamualaikum warahmatullahi wabarakatuh,

Berikut kami kirimkan dokumen <?= Helper::e($surat['perihal']) ?> (Unit: <?= Helper::e($surat['unit']) ?>). Detail lengkap terlampir pada file PDF.

Terima kasih.</textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-success"><i class="bi bi-send me-1"></i>Kirim Email + PDF</button>
      </div>
    </form>
  </div>
</div>

<script>
document.getElementById('selEmailUser')?.addEventListener('change', function() {
  const opt = this.selectedOptions[0];
  if (opt && opt.value) {
    document.getElementById('inpToEmail').value = opt.value;
    document.getElementById('inpToName').value = opt.dataset.name || '';
  }
});
</script>
