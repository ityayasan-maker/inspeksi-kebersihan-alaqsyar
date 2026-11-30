<div class="page-card" style="max-width:520px">
  <div class="page-card-header">
    <h5><i class="bi bi-person-circle me-2 text-success"></i>Profil Saya</h5>
  </div>
  <form method="POST" action="<?= Helper::baseUrl('users/profile') ?>" enctype="multipart/form-data">
    <?= Helper::csrfField() ?>
    <div class="mb-3">
      <label class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
      <input type="text" name="name" class="form-control" value="<?= Helper::e($user['name']) ?>" required>
    </div>
    <div class="mb-3">
      <label class="form-label fw-semibold">Jabatan <span class="text-muted fw-normal small">(untuk TTD Surat)</span></label>
      <input type="text" name="jabatan" class="form-control" value="<?= Helper::e($user['jabatan']??'') ?>" placeholder="Mis. Koordinator HR-GA / Admin HR-GA">
    </div>
    <div class="mb-3">
      <label class="form-label fw-semibold">Email</label>
      <input type="email" class="form-control" value="<?= Helper::e($user['email']) ?>" disabled>
    </div>
    <div class="mb-3">
      <label class="form-label fw-semibold">No. HP</label>
      <input type="text" name="phone" class="form-control" value="<?= Helper::e($user['phone']??'') ?>">
    </div>
    <div class="mb-4">
      <label class="form-label fw-semibold">Tanda Tangan Digital <span class="text-muted fw-normal small">(PNG transparan disarankan)</span></label>
      <?php if (!empty($user['ttd_image'])): ?>
        <div class="mb-2 p-2 border rounded bg-light d-inline-block">
          <img src="<?= Helper::uploadUrl('ttd/' . $user['ttd_image']) ?>" alt="TTD" style="max-height:70px;max-width:200px">
        </div>
      <?php endif; ?>
      <input type="file" name="ttd_image" class="form-control" accept="image/png,image/jpeg,image/webp">
      <div class="form-text">Digunakan otomatis saat membuat atau memverifikasi surat HR/GA.</div>
    </div>
    <hr>
    <p class="fw-semibold mb-2">Ganti Password <span class="text-muted fw-normal small">(opsional)</span></p>
    <div class="mb-3">
      <label class="form-label">Password Lama</label>
      <input type="password" name="current_password" class="form-control" autocomplete="current-password">
    </div>
    <div class="mb-4">
      <label class="form-label">Password Baru <span class="text-muted small">(min. 8 karakter)</span></label>
      <input type="password" name="new_password" class="form-control" autocomplete="new-password" minlength="8">
    </div>
    <button type="submit" class="btn btn-success"><i class="bi bi-check-lg me-1"></i>Simpan Perubahan</button>
  </form>
</div>
