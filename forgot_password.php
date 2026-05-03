<?php
require_once 'php/config.php';
if (isLoggedIn()) {
    header('Location: ' . (isAdmin() ? 'admin.php' : 'dashboard.php'));
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/><meta name="viewport" content="width=device-width,initial-scale=1"/>
<title>Forgot Password – CivicFix</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Fraunces:wght@700;900&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="assets/css/style.css"/>
</head>
<body>
<nav class="nav">
  <a class="logo" href="index.php"><div class="logo-mark">🏛</div><div class="logo-text">Civic<span>Fix</span></div></a>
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
        <div class="ah-icon">🔑</div>
        <h2>Reset Password</h2>
        <p>Verify your identity to create a new password</p>
      </div>
      <div class="auth-body">
        <div id="msg-box" style="display:none" class="alert"></div>

        <div class="fg">
          <label class="fl">Registered Email</label>
          <input class="fi" type="email" id="f-email" placeholder="your@email.com" required/>
        </div>
        <div class="fg">
          <label class="fl">Registered Phone Number</label>
          <input class="fi" type="text" id="f-phone" placeholder="Your phone number" required/>
        </div>
        <div class="fg">
          <label class="fl">New Password</label>
          <div style="position:relative">
            <input class="fi" type="password" id="f-pass" placeholder="Enter new password" required style="padding-right:44px"/>
            <button type="button" onclick="togglePw('f-pass',this)" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;font-size:18px;color:var(--ink3);padding:0;line-height:1">👁</button>
          </div>
        </div>
        
        <button class="btn btn-fill btn-block" id="reset-btn" onclick="doReset()">Reset Password →</button>
        
        <div style="text-align:center;margin-top:20px;font-size:13px">
          <a href="login.php" style="color:var(--ink2);font-weight:600">← Back to Login</a>
        </div>
      </div>
    </div>
  </div>
</div>

<footer class="site-footer">© <?= date('Y') ?> <strong>CivicFix</strong> — Empowering citizens to build a better city.</footer>

<script src="assets/js/main.js"></script>
<script>
async function doReset() {
  const email = document.getElementById('f-email').value.trim();
  const phone = document.getElementById('f-phone').value.trim();
  const pass  = document.getElementById('f-pass').value;
  const btn   = document.getElementById('reset-btn');
  
  if (!email || !phone || !pass) { 
    showMsg('danger', '⚠️ Please fill in all fields.'); 
    return; 
  }
  if (pass.length < 6) {
    showMsg('danger', '⚠️ New password must be at least 6 characters.'); 
    return; 
  }

  btn.textContent = 'Resetting…'; btn.disabled = true;
  const fd = new FormData();
  fd.append('email', email);
  fd.append('phone', phone);
  fd.append('new_password', pass);
  
  try {
    const res  = await fetch('php/reset_password.php', { method: 'POST', body: fd });
    const json = await res.json();
    if (json.success) {
      showMsg('success', '✅ ' + json.message + ' Redirecting...');
      setTimeout(() => { window.location.href = 'login.php'; }, 2000);
    } else {
      showMsg('danger', '⚠️ ' + json.message);
      btn.textContent = 'Reset Password →'; btn.disabled = false;
    }
  } catch (err) {
    showMsg('danger', '⚠️ Server error.');
    btn.textContent = 'Reset Password →'; btn.disabled = false;
  }
}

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
