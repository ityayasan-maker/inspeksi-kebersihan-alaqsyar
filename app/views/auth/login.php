<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=yes">
<title>Login — Portal HR & GA Yayasan Am Badar</title>

<!-- PWA Support -->
<link rel="manifest" href="<?= Helper::baseUrl('manifest.json') ?>">
<meta name="theme-color" content="#0e1b5c">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
<meta name="apple-mobile-web-app-title" content="HR GA Am Badar">
<link rel="apple-touch-icon" sizes="180x180" href="<?= Helper::baseUrl('icons/apple-touch-icon-180x180.png') ?>">
<link rel="apple-touch-icon" href="<?= Helper::baseUrl('icons/apple-touch-icon.png') ?>">
<link rel="icon" type="image/png" sizes="192x192" href="<?= Helper::baseUrl('icons/icon-192x192.png') ?>">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<style>
:root {
  --blue-dark:  #091342;
  --blue-navy:  #0e1b5c;
  --blue-main:  #1d4ed8;
  --blue-light: #eff6ff;
  --gold:       #c9a84c;
}
* { box-sizing: border-box; }
body {
  min-height: 100vh;
  margin: 0;
  font-family: 'Segoe UI', sans-serif;
  background: linear-gradient(135deg, #060d2e 0%, #0e1b5c 50%, #1d4ed8 100%);
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 14px;
}

/* Ornament background */
body::before {
  content: '';
  position: fixed;
  inset: 0;
  background-image:
    radial-gradient(circle at 15% 20%, rgba(201,168,76,.12) 0%, transparent 40%),
    radial-gradient(circle at 85% 80%, rgba(59,130,246,.22) 0%, transparent 45%);
  pointer-events: none;
}

.login-wrap {
  width: 100%;
  max-width: 400px;
  position: relative;
  z-index: 1;
}

/* Card */
.login-card {
  background: #fff;
  border-radius: 18px;
  overflow: hidden;
  box-shadow: 0 24px 60px rgba(0,0,0,.4);
}

/* Header */
.login-header {
  background: linear-gradient(135deg, var(--blue-navy) 0%, var(--blue-main) 100%);
  padding: 22px 24px 26px;
  text-align: center;
  position: relative;
}
.login-header::after {
  content: '';
  position: absolute;
  bottom: -1px; left: 0; right: 0;
  height: 20px;
  background: #fff;
  border-radius: 18px 18px 0 0;
}
.logo-box {
  background: #fff;
  border-radius: 12px;
  padding: 8px 16px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  margin: 0 auto 10px;
  box-shadow: 0 6px 18px rgba(0,0,0,.18);
}
.logo-box img {
  height: 44px;
  width: auto;
  object-fit: contain;
}
.login-header h1 {
  font-size: 17px;
  font-weight: 700;
  color: #fff;
  margin: 0 0 2px;
}
.login-header p {
  font-size: 12px;
  color: rgba(255,255,255,.82);
  margin: 0;
}

/* Body */
.login-body {
  padding: 16px 26px 24px;
}

.portal-badge {
  text-align: center;
  font-size: 12.5px;
  color: var(--blue-navy);
  margin-bottom: 16px;
  padding: 9px 12px;
  background: var(--blue-light);
  border-radius: 10px;
  border-left: 3px solid var(--blue-main);
}
.portal-badge strong { display: block; font-size: 13px; }

.form-label {
  font-size: 12.5px;
  font-weight: 600;
  color: #334155;
  margin-bottom: 4px;
}
.form-control {
  border-radius: 10px;
  border: 1.5px solid #cbd5e1;
  padding: 9px 13px;
  font-size: 13.5px;
  transition: border-color .2s, box-shadow .2s;
}
.form-control:focus {
  border-color: var(--blue-main);
  box-shadow: 0 0 0 3px rgba(29,78,216,.15);
  outline: none;
}
.input-group .form-control { border-radius: 10px 0 0 10px; }
.input-group .btn-outline-secondary {
  border-radius: 0 10px 10px 0;
  border: 1.5px solid #cbd5e1;
  border-left: none;
  color: #64748b;
}
.input-group .btn-outline-secondary:hover { background: var(--blue-light); color: var(--blue-navy); }

.btn-login {
  width: 100%;
  padding: 10px;
  border-radius: 10px;
  background: linear-gradient(135deg, var(--blue-navy), var(--blue-main));
  border: none;
  color: #fff;
  font-size: 14px;
  font-weight: 600;
  letter-spacing: .3px;
  transition: opacity .2s, transform .1s;
  margin-top: 6px;
}
.btn-login:hover  { opacity: .93; transform: translateY(-1px); }
.btn-login:active { transform: translateY(0); }
.btn-login:disabled { opacity: .7; }

.alert { border-radius: 10px; font-size: 12.5px; padding: 8px 12px; margin-bottom: 12px; }

.footer-note {
  text-align: center;
  font-size: 11.5px;
  color: rgba(255,255,255,.65);
  margin-top: 12px;
  margin-bottom: 0;
}
</style>
</head>
<body>

<div class="login-wrap">
  <div class="login-card">

    <div class="login-header">
      <div class="logo-box">
        <img src="<?= Helper::asset('icons/logo-ambadar.jpg') ?>" alt="Logo Yayasan Am Badar">
      </div>
      <h1>Portal HR &amp; GA</h1>
      <p>Yayasan Am Badar</p>
    </div>

    <div class="login-body">

      <?php if ($timeout ?? false): ?>
        <div class="alert alert-warning">
          <i class="bi bi-clock me-1"></i> Sesi Anda habis. Silakan login kembali.
        </div>
      <?php endif; ?>

      <?= Helper::flashAlert() ?>

      <div class="portal-badge">
        <strong>Sistem Terpadu HR &amp; General Affairs</strong>
        Persuratan Resmi, Pengajuan RFP &amp; Inspeksi Kebersihan
      </div>

      <form method="POST" action="<?= Helper::baseUrl('login') ?>" id="loginForm" novalidate>
        <?= Helper::csrfField() ?>

        <div class="mb-2">
          <label class="form-label" for="email">
            <i class="bi bi-envelope me-1"></i>Email
          </label>
          <input
            type="email"
            class="form-control"
            id="email"
            name="email"
            placeholder="nama@alaqsyar.sch.id"
            value="<?= Helper::e($_POST['email'] ?? '') ?>"
            autocomplete="email"
            required
          >
        </div>

        <div class="mb-2">
          <label class="form-label" for="password">
            <i class="bi bi-lock me-1"></i>Password
          </label>
          <div class="input-group">
            <input
              type="password"
              class="form-control"
              id="password"
              name="password"
              placeholder="Masukkan password"
              autocomplete="current-password"
              required
            >
            <button type="button" class="btn btn-outline-secondary" id="togglePw" tabindex="-1">
              <i class="bi bi-eye" id="eyeIcon"></i>
            </button>
          </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-3">
          <div class="form-check">
            <input class="form-check-input" type="checkbox" id="rememberMe">
            <label class="form-check-label small text-secondary" for="rememberMe" style="cursor:pointer">
              Ingat saya di perangkat ini
            </label>
          </div>
        </div>

        <button type="submit" class="btn-login" id="btnLogin">
          <i class="bi bi-box-arrow-in-right me-1"></i>Masuk
        </button>
      </form>

    </div><!-- /login-body -->
  </div><!-- /login-card -->

  <p class="footer-note">
    &copy; <?= date('Y') ?> Yayasan Am Badar &mdash; v1.0
  </p>
</div>

<script>
// Muat kredensial tersimpan jika pernah centang Ingat Saya & login berhasil
(function() {
  try {
    const raw = localStorage.getItem('hrga_saved_cred');
    if (raw) {
      const cred = JSON.parse(atob(raw));
      if (cred.email) document.getElementById('email').value = cred.email;
      if (cred.pw)    document.getElementById('password').value = cred.pw;
      document.getElementById('rememberMe').checked = true;
    }
  } catch (e) {}
  sessionStorage.removeItem('hrga_pending_cred');
})();

// Toggle password visibility
document.getElementById('togglePw').addEventListener('click', function () {
  const pw   = document.getElementById('password');
  const icon = document.getElementById('eyeIcon');
  if (pw.type === 'password') {
    pw.type = 'text';
    icon.className = 'bi bi-eye-slash';
  } else {
    pw.type = 'password';
    icon.className = 'bi bi-eye';
  }
});

// Simpan sementara sebelum submit (akan dipromosikan ke localStorage saat login berhasil)
document.getElementById('loginForm').addEventListener('submit', function () {
  const rem   = document.getElementById('rememberMe').checked;
  const email = document.getElementById('email').value.trim();
  const pw    = document.getElementById('password').value;
  if (rem && email && pw) {
    sessionStorage.setItem('hrga_pending_cred', btoa(JSON.stringify({ email, pw })));
  } else {
    localStorage.removeItem('hrga_saved_cred');
    sessionStorage.removeItem('hrga_pending_cred');
  }

  const btn = document.getElementById('btnLogin');
  btn.disabled = true;
  btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Memproses...';
});

if ('serviceWorker' in navigator) {
  window.addEventListener('load', () => {
    navigator.serviceWorker.register('<?= Helper::baseUrl('sw.js') ?>')
      .catch(err => console.warn('[PWA] SW reg failed:', err));
  });
}
</script>
</body>
</html>
