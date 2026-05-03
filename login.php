<?php
require_once 'php/config.php';
if (isLoggedIn()) {
  if (isAdmin()) header('Location: admin.php');
  else if (isCorporator()) header('Location: corporator.php');
  else header('Location: dashboard.php');
  exit;
}
$error = htmlspecialchars($_GET['error'] ?? '');
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Login – CivicFix</title>
  <link
    href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Fraunces:wght@700;900&display=swap"
    rel="stylesheet" />
  <link rel="stylesheet" href="assets/css/style.css" />
</head>

<body>
  <nav class="nav">
    <a class="logo" href="index.php">
      <div class="logo-mark">🏛</div>
      <div class="logo-text">Civic<span>Fix</span></div>
    </a>
    <div class="nav-mid">
      <a class="nl" href="index.php">Home</a>
      <a class="nl" href="index.php#about">About</a>
      <a class="nl" href="index.php#contact">Contact</a>
    </div>
    <div class="nav-end">
      <a href="login.php" class="btn btn-login btn-sm">Login</a>
      <a href="register.php" class="btn btn-fill btn-sm">Register</a>
    </div>
  </nav>

  <div class="auth-wrap">
    <div class="auth-bg auth-bg-login"></div>
    <div class="auth-bg-overlay"></div>
    <div class="auth-shell">
      <div class="auth-card">
        <div class="auth-hero">
          <div class="ah-icon">🔐</div>
          <h2>Welcome to CivicFix</h2>
          <p>Sign in to your citizen account</p>
        </div>
        <div class="auth-body">
          <?php if ($error): ?>
            <div class="alert alert-danger" style="display:flex">⚠️ <?= $error ?></div>
          <?php endif; ?>
          <div id="msg-box" style="display:none" class="alert"></div>

          <div class="fg">
            <label class="fl">Email Address</label>
            <input class="fi" type="email" id="l-email" placeholder="your@email.com" required />
          </div>
          <div class="fg">
            <label class="fl">Password</label>
            <div style="position:relative">
              <input class="fi" type="password" id="l-pass" placeholder="Enter your password" required
                style="padding-right:44px" />
              <button type="button" onclick="togglePw('l-pass',this)"
                style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;font-size:18px;color:var(--ink3);padding:0;line-height:1">👁</button>
            </div>
          </div>
          <div style="margin-bottom:20px; display:flex; justify-content:space-between; align-items:center">
            <label style="display:flex;align-items:center;gap:7px;font-size:13px;color:var(--ink2);cursor:pointer">
              <input type="checkbox" style="accent-color:var(--brand)" /> Remember me
            </label>
            <a href="forgot_password.php" style="font-size:13px;color:var(--brand);font-weight:600">Forgot Password?</a>
          </div>
          <button class="btn btn-fill btn-block" id="login-btn" onclick="doLogin()">Sign In →</button>

        </div>
        <div class="auth-foot">No account? <a href="register.php" style="color:var(--brand);font-weight:700">Create one
            free →</a></div>
      </div>
    </div>
  </div>

  <footer class="site-footer">© <?= date('Y') ?> <strong>CivicFix</strong> — Empowering citizens to build a better city.
  </footer>

  <script src="assets/js/main.js"></script>
  <script>
    async function doLogin() {
      const email = document.getElementById('l-email').value.trim();
      const pass = document.getElementById('l-pass').value;
      const btn = document.getElementById('login-btn');
      if (!email || !pass) { showMsg('danger', '⚠️ Please enter email and password.'); return; }
      btn.textContent = 'Signing in…'; btn.disabled = true;
      const fd = new FormData();
      fd.append('email', email);
      fd.append('password', pass);
      try {
        const res = await fetch('php/login.php', { method: 'POST', body: fd });
        const json = await res.json();
        if (json.success) {
          showMsg('success', '✅ Login successful! Redirecting…');
          setTimeout(() => { 
            if (json.role === 'admin') window.location.href = 'admin.php';
            else if (json.role === 'corporator') window.location.href = 'corporator.php';
            else window.location.href = 'dashboard.php'; 
          }, 700);
        } else {
          showMsg('danger', '⚠️ ' + json.message);
          btn.textContent = 'Sign In →'; btn.disabled = false;
        }
      } catch (err) {
        showMsg('danger', '⚠️ Server error. Make sure XAMPP/PHP is running.');
        btn.textContent = 'Sign In →'; btn.disabled = false;
      }
    }
    document.addEventListener('keydown', e => { if (e.key === 'Enter') doLogin(); });
    function showMsg(type, txt) {
      const el = document.getElementById('msg-box');
      el.className = 'alert alert-' + type;
      el.textContent = txt;
      el.style.display = 'flex';
    }
    function togglePw(id, btn) {
      const inp = document.getElementById(id);
      inp.type = inp.type === 'password' ? 'text' : 'password';
      btn.textContent = inp.type === 'password' ? '👁' : '⦸';
    }
  </script>
</body>

</html>