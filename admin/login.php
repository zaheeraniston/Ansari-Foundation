<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/auth.php';

if (admin_logged_in()) {
    redirect('admin/index.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    // Simple session rate limiting (5 attempts per 10 min)
    $attempts = (int)($_SESSION['login_attempts'] ?? 0);
    $lockUntil = (int)($_SESSION['login_lock_until'] ?? 0);
    if ($lockUntil > time()) {
        $error = 'Too many failed attempts. Please wait a few minutes before trying again.';
    } else {
        $email = trim((string)($_POST['email'] ?? ''));
        $password = (string)($_POST['password'] ?? '');

        $stmt = db()->prepare("SELECT * FROM admins WHERE email = ? AND status = 'active' LIMIT 1");
        $stmt->execute([$email]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, (string)$admin['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id'] = (int)$admin['id'];
            $_SESSION['admin_name'] = (string)$admin['name'];
            $_SESSION['admin_email'] = (string)$admin['email'];
            $_SESSION['admin_role'] = (string)$admin['role'];
            $_SESSION['admin_last_active'] = time();
            unset($_SESSION['login_attempts'], $_SESSION['login_lock_until']);

            $upd = db()->prepare('UPDATE admins SET last_login = NOW() WHERE id = ?');
            $upd->execute([(int)$admin['id']]);
            log_activity('login', 'Admin signed in: ' . $admin['email']);
            redirect('admin/index.php');
        } else {
            $attempts++;
            $_SESSION['login_attempts'] = $attempts;
            if ($attempts >= 5) {
                $_SESSION['login_lock_until'] = time() + 600;
            }
            $error = 'Invalid email address or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <title>Admin Login — <?= e(setting('org_name', 'Ansari Foundation Assam')) ?></title>
  <meta name="theme-color" content="#0f2744">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-title" content="AFA Admin">
  <link rel="icon" type="image/png" sizes="192x192" href="<?= e(url('assets/icons/icon-192.png')) ?>">
  <link rel="shortcut icon" type="image/png" href="<?= e(url('uploads/branding/logo.png')) ?>">
  <link rel="apple-touch-icon" sizes="180x180" href="<?= e(url('assets/icons/icon-192.png')) ?>">
  <link rel="manifest" href="<?= e(url('admin/manifest.json')) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    *, *::before, *::after { box-sizing: border-box; -webkit-tap-highlight-color: transparent; }
    html, body { height: 100%; margin: 0; }
    body {
      font-family: 'Inter', system-ui, -apple-system, sans-serif;
      background: #f1f4f8;
      color: #162230;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: max(1.25rem, env(safe-area-inset-top)) 1rem max(1.25rem, env(safe-area-inset-bottom));
      -webkit-font-smoothing: antialiased;
    }

    @keyframes loginEnter {
      from { opacity: 0; transform: translateY(12px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .auth-shell {
      width: 100%;
      max-width: 860px;
      background: #ffffff;
      border-radius: 18px;
      border: 1px solid #dde3ec;
      box-shadow: 0 20px 55px rgba(15, 39, 68, 0.12);
      overflow: hidden;
      display: grid;
      grid-template-columns: 0.95fr 1.05fr;
      animation: loginEnter 0.35s cubic-bezier(0.22, 1, 0.36, 1) both;
    }

    /* Left Institutional Brand Column */
    .auth-brand {
      position: relative;
      background: linear-gradient(165deg, #0b1f38 0%, #102b4d 100%);
      color: #fff;
      padding: 2.5rem 2.25rem;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      border-right: 3px solid #9e7426;
      overflow: hidden;
    }
    .auth-brand::before {
      content: ''; position: absolute; inset: 0; pointer-events: none;
      background-image: linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px),
                        linear-gradient(90deg, rgba(255,255,255,0.03) 1px, transparent 1px);
      background-size: 40px 40px;
    }
    .auth-brand > * { position: relative; z-index: 1; }
    .brand-logo-box {
      width: 78px; height: 78px; background: #fff; padding: 6px;
      border-radius: 16px; border: 2px solid rgba(228, 197, 126, 0.65);
      box-shadow: 0 10px 26px rgba(0, 0, 0, 0.25);
      margin-bottom: 1.35rem;
    }
    .brand-logo-box img { width: 100%; height: 100%; object-fit: contain; border-radius: 10px; }
    .brand-kicker {
      font-size: 0.68rem; font-weight: 700; letter-spacing: 0.16em;
      text-transform: uppercase; color: #e4c57e; margin: 0 0 0.5rem;
    }
    .auth-brand h1 {
      font-size: 1.55rem; font-weight: 700; line-height: 1.25;
      color: #fff; margin: 0 0 0.7rem; letter-spacing: -0.02em;
    }
    .auth-brand p {
      font-size: 0.86rem; color: rgba(255,255,255,0.78);
      line-height: 1.62; margin: 0;
    }
    .auth-meta-list {
      margin-top: 2rem; padding-top: 1.25rem;
      border-top: 1px solid rgba(255,255,255,0.14);
      display: flex; flex-direction: column; gap: 0.55rem;
      font-size: 0.78rem; color: rgba(255,255,255,0.8);
    }
    .auth-meta-item { display: flex; align-items: center; gap: 0.5rem; }
    .auth-meta-item svg { width: 14px; height: 14px; color: #e4c57e; flex-shrink: 0; }

    /* Right Sign In Form Column */
    .auth-form-col {
      padding: 2.5rem 2.35rem;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }
    .form-head { margin-bottom: 1.6rem; }
    .form-badge {
      display: inline-flex; align-items: center; gap: 0.4rem;
      font-size: 0.68rem; font-weight: 700; letter-spacing: 0.1em;
      text-transform: uppercase; color: #16533b;
      background: #eaf2ee; border: 1px solid #cbe0d5;
      padding: 0.24rem 0.68rem; border-radius: 99px;
      margin-bottom: 0.7rem;
    }
    .form-head h2 {
      font-size: 1.45rem; font-weight: 700; color: #0f2744;
      margin: 0 0 0.3rem; letter-spacing: -0.02em;
    }
    .form-head p { font-size: 0.86rem; color: #64748b; margin: 0; }

    .err {
      display: flex; align-items: flex-start; gap: 0.5rem;
      background: #fef2f2; border: 1px solid #f0c2c2; color: #991b1b;
      padding: 0.72rem 0.9rem; border-radius: 10px;
      font-size: 0.83rem; font-weight: 500; margin-bottom: 1.15rem;
    }
    .err svg { width: 16px; height: 16px; flex-shrink: 0; margin-top: 1px; }

    .field { margin-bottom: 1.1rem; }
    .field label {
      display: block; font-size: 0.8rem; font-weight: 600;
      color: #334155; margin-bottom: 0.38rem;
    }
    .input-wrap { position: relative; }
    .input-ico {
      position: absolute; left: 0.85rem; top: 50%; transform: translateY(-50%);
      width: 16px; height: 16px; color: #64748b; pointer-events: none;
    }
    .input-wrap input {
      width: 100%; padding: 0.76rem 2.65rem 0.76rem 2.55rem;
      border: 1px solid #cbd5e1; border-radius: 10px;
      background: #f8fafc; color: #0f172a; font-size: 16px; font-family: inherit;
      transition: border-color 0.15s, background 0.15s, box-shadow 0.15s;
    }
    .input-wrap input:focus {
      outline: none; background: #fff; border-color: #0f2744;
      box-shadow: 0 0 0 3px rgba(15, 39, 68, 0.11);
    }
    .pw-toggle {
      position: absolute; right: 0.5rem; top: 50%; transform: translateY(-50%);
      width: 34px; height: 34px; border: 0; background: transparent;
      color: #64748b; cursor: pointer; border-radius: 7px;
      display: inline-flex; align-items: center; justify-content: center;
    }
    .pw-toggle:hover { background: #e2e8f0; color: #0f2744; }

    .submit-btn {
      width: 100%; padding: 0.82rem 1.2rem; margin-top: 0.35rem;
      background: #0f2744; color: #fff; border: 0; border-radius: 10px;
      font-family: inherit; font-size: 0.92rem; font-weight: 600;
      cursor: pointer; min-height: 48px;
      display: inline-flex; align-items: center; justify-content: center; gap: 0.45rem;
      box-shadow: 0 6px 16px rgba(15, 39, 68, 0.2);
      transition: background 0.15s, transform 0.1s;
    }
    .submit-btn:hover { background: #16365e; }
    .submit-btn:active { transform: scale(0.99); }

    .auth-foot {
      margin-top: 1.4rem; padding-top: 1.1rem;
      border-top: 1px solid #eef2f6;
      display: flex; align-items: center; justify-content: space-between;
      gap: 0.75rem; flex-wrap: wrap;
      font-size: 0.8rem;
    }
    .back-link {
      display: inline-flex; align-items: center; gap: 0.35rem;
      color: #475569; text-decoration: none; font-weight: 600;
    }
    .back-link:hover { color: #0f2744; }
    .sec-note { color: #94a3b8; font-size: 0.74rem; font-weight: 500; }
    .powered-by-neurox {
      display: flex; align-items: center; justify-content: center; gap: 6px;
      width: 100%; padding: 8px 12px; margin-top: 1rem;
      background: rgba(15, 39, 68, 0.04); border: 1px solid rgba(15, 39, 68, 0.12);
      border-radius: 8px; text-decoration: none; font-size: 0.72rem; color: #52606d;
      transition: background 0.18s ease, border-color 0.18s ease;
    }
    .powered-by-neurox:hover { background: rgba(15, 39, 68, 0.08); }
    .powered-by-neurox img { width: 15px; height: 15px; object-fit: contain; flex-shrink: 0; }
    .powered-by-neurox strong { color: #0f2744; font-weight: 700; }

    /* Mobile Responsive Layout */
    @media (max-width: 780px) {
      .auth-shell {
        grid-template-columns: 1fr;
        max-width: 420px;
        border-radius: 16px;
      }
      .auth-brand {
        padding: 1.65rem 1.4rem;
        border-right: 0;
        border-bottom: 3px solid #9e7426;
        text-align: center;
        align-items: center;
      }
      .brand-logo-box { width: 66px; height: 66px; margin: 0 auto 0.85rem; border-radius: 14px; }
      .auth-brand h1 { font-size: 1.25rem; margin-bottom: 0.35rem; }
      .auth-brand p { font-size: 0.8rem; max-width: 310px; }
      .auth-meta-list { display: none; }
      .auth-form-col { padding: 1.65rem 1.35rem 1.5rem; }
      .form-head { margin-bottom: 1.25rem; }
      .form-head h2 { font-size: 1.25rem; }
      .auth-foot { justify-content: center; text-align: center; flex-direction: column; gap: 0.45rem; }
    }
  </style>
</head>
<body>
  <div class="auth-shell">
    <section class="auth-brand">
      <div>
        <div class="brand-logo-box">
          <img src="<?= e(url('uploads/branding/logo.png')) ?>" alt="<?= e(setting('org_name', 'Ansari Foundation Assam')) ?>">
        </div>
        <p class="brand-kicker">Management Portal</p>
        <h1><?= e(setting('org_name', 'Ansari Foundation Assam')) ?></h1>
        <p>Central control panel for announcements, campaigns, donations, documents, gallery, and official records.</p>
      </div>

      <div class="auth-meta-list">
        <div class="auth-meta-item">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
          <span>Role-based encrypted administrator access</span>
        </div>
        <div class="auth-meta-item">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="2" width="14" height="20" rx="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>
          <span>Optimized for iPhone, Android &amp; Desktop</span>
        </div>
        <div class="auth-meta-item">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
          <span>Auto session timeout &amp; activity logging</span>
        </div>
      </div>
    </section>

    <section class="auth-form-col">
      <div class="form-head">
        <span class="form-badge">Authorized Personnel</span>
        <h2>Sign in to Admin</h2>
        <p>Enter your registered administrator credentials below.</p>
      </div>

      <?php if ($error !== ''): ?>
        <div class="err" role="alert">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
          <span><?= e($error) ?></span>
        </div>
      <?php endif; ?>

      <form method="post" autocomplete="on" id="loginForm">
        <?= csrf_field() ?>
        <div class="field">
          <label for="email">Email Address</label>
          <div class="input-wrap">
            <svg class="input-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
            <input type="email" id="email" name="email" required autofocus placeholder="admin@ansarifoundation.in" value="<?= e((string)($_POST['email'] ?? '')) ?>">
          </div>
        </div>

        <div class="field">
          <label for="password">Password</label>
          <div class="input-wrap">
            <svg class="input-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
            <input type="password" id="password" name="password" required placeholder="Enter password">
            <button type="button" class="pw-toggle" id="pwToggle" aria-label="Show or hide password">
              <svg id="pwEye" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
            </button>
          </div>
        </div>

        <button type="submit" class="submit-btn" id="submitBtn">
          <span>Sign In</span>
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
        </button>
      </form>

      <div class="auth-foot">
        <a class="back-link" href="<?= e(url('index.php')) ?>">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
          <span>Back to Website</span>
        </a>
        <span class="sec-note">Protected by CSRF &amp; Rate Limit</span>
      </div>

      <a href="https://wa.me/918453031680?text=Hello%20Neurox%20Technology%2C%20I%20visited%20your%20project%20and%20would%20like%20to%20connect%20with%20you!" target="_blank" rel="noopener noreferrer" class="powered-by-neurox">
        <span>Powered by</span>
        <img src="<?= e(url('uploads/branding/neurox-logo.png')) ?>" alt="Neurox Technology">
        <strong>Neurox Technology</strong>
      </a>
    </section>
  </div>

  <script>
  (function(){
    const pw = document.getElementById('password');
    const toggle = document.getElementById('pwToggle');
    if (pw && toggle) {
      toggle.addEventListener('click', () => {
        const isHidden = pw.type === 'password';
        pw.type = isHidden ? 'text' : 'password';
        toggle.style.color = isHidden ? '#0f2744' : '#64748b';
      });
    }
    const form = document.getElementById('loginForm');
    const btn = document.getElementById('submitBtn');
    if (form && btn) {
      form.addEventListener('submit', () => {
        btn.disabled = true;
        btn.style.opacity = '0.85';
        btn.querySelector('span').textContent = 'Signing in…';
      });
    }
  })();
  </script>
</body>
</html>
