<?php
require_once 'php/config.php';
if(isLoggedIn()){ header('Location: dashboard.php'); exit; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/><meta name="viewport" content="width=device-width,initial-scale=1"/>
<title>Register – CivicFix</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Fraunces:wght@700;900&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="assets/css/style.css"/>
</head>
<body>
<nav class="nav">
  <a class="logo" href="index.php"><div class="logo-mark">🏛</div><div class="logo-text">Civic<span>Fix</span></div></a>
  <div class="nav-mid"><a class="nl" href="index.php">Home</a><a class="nl" href="index.php#about">About</a><a class="nl" href="index.php#contact">Contact</a></div>
  <div class="nav-end"><a href="login.php" class="btn btn-login btn-sm">Login</a><a href="register.php" class="btn btn-fill btn-sm">Register</a></div>
</nav>

<div class="auth-wrap">
  <div class="auth-bg auth-bg-register"></div>
  <div class="auth-bg-overlay"></div>
  <div class="auth-shell" style="max-width:500px">
    <div class="auth-card">
      <div class="auth-hero">
        <h2>Join CivicFix</h2>
        <p>Create your free citizen account</p>
      </div>
      <div class="auth-body">
        <div id="msg-box" style="display:none" class="alert"></div>
        <form id="reg-form">
          <div class="fg-row">
            <div class="fg"><label class="fl">First Name</label><input class="fi" name="firstname" type="text" placeholder="Rahul" required/></div>
            <div class="fg"><label class="fl">Last Name</label><input class="fi" name="lastname" type="text" placeholder="Sharma" required/></div>
          </div>
          <div class="fg"><label class="fl">Email Address</label><input class="fi" name="email" type="email" placeholder="your@email.com" required/></div>
          <div class="fg-row">
            <div class="fg"><label class="fl">Phone (10 digits)</label><input class="fi" name="phone" type="tel" placeholder="9876543210" pattern="[0-9]{10}" required/></div>
            <div class="fg"><label class="fl">Ward / Area</label>
              <select class="fs" name="ward" required>
                <option value="">Select ward</option>
                <option>Ward - Varachha</option>
                <option>Ward - Yogi Chowk</option>
                <option>Ward - Vesu</option>
                <option>Ward - Katargam</option>
                <option>Ward - Adajan</option>
              </select>
            </div>
          </div>
          <div class="fg-row">
            <div class="fg">
              <label class="fl">Password (min 6 chars)</label>
              <div style="position:relative">
                <input class="fi" name="password" id="pw1" type="password" placeholder="Create password" required style="padding-right:44px"/>
                <button type="button" onclick="togglePw('pw1',this)" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;font-size:18px;color:var(--ink3);padding:0;line-height:1">👁</button>
              </div>
            </div>
            <div class="fg">
              <label class="fl">Confirm Password</label>
              <div style="position:relative">
                <input class="fi" name="confirm" id="pw2" type="password" placeholder="Repeat password" required style="padding-right:44px"/>
                <button type="button" onclick="togglePw('pw2',this)" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;font-size:18px;color:var(--ink3);padding:0;line-height:1">👁</button>
              </div>
            </div>
          </div>
          <div style="background:var(--surface);border-radius:9px;padding:10px 14px;font-size:12px;color:var(--ink3);margin-bottom:16px;line-height:1.7">
            ✅ By registering you agree to our Terms. Your data is safe and password is stored encrypted.
          </div>
          <button type="submit" class="btn btn-fill btn-block" id="reg-btn">Create Account →</button>
        </form>
      </div>
      <div class="auth-foot">Already have an account? <a href="login.php" style="color:var(--brand);font-weight:700">Sign in here</a></div>
    </div>
  </div>
</div>

<footer class="site-footer">© <?= date('Y') ?> <strong>CivicFix</strong> — Empowering citizens to build a better city.</footer>

<script src="assets/js/main.js"></script>
<script>
document.getElementById('reg-form').addEventListener('submit', async function(e){
  e.preventDefault();
  const btn = document.getElementById('reg-btn');
  const pw1 = document.getElementById('pw1').value;
  const pw2 = document.getElementById('pw2').value;
  if(pw1 !== pw2){ showMsg('danger','⚠️ Passwords do not match.'); return; }
  btn.textContent='Creating account…'; btn.disabled=true;
  const fd = new FormData(this);
  fd.set('name', fd.get('firstname')+' '+fd.get('lastname'));
  fd.delete('firstname'); fd.delete('lastname');
  try {
    const res  = await fetch('php/register.php', {method:'POST', body:fd});
    const json = await res.json();
    if(json.success){
      showMsg('success','✅ '+json.message);
      setTimeout(()=>window.location.href='login.php', 1500);
    } else {
      showMsg('danger','⚠️ '+json.message);
      btn.textContent='Create Account →'; btn.disabled=false;
    }
  } catch(err){
    showMsg('danger','⚠️ Server error. Is XAMPP running?');
    btn.textContent='Create Account →'; btn.disabled=false;
  }
});
function showMsg(type,txt){ const el=document.getElementById('msg-box'); el.className='alert alert-'+type; el.textContent=txt; el.style.display='flex'; }
function togglePw(id, btn) {
  const inp = document.getElementById(id);
  inp.type = inp.type === 'password' ? 'text' : 'password';
  btn.textContent = inp.type === 'password' ? '👁' : '⦸';
}
</script>
</body>
</html>
