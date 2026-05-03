<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>CivicFix – City Problem Reporting System</title>
  <link
    href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Fraunces:ital,wght@0,700;0,900;1,700&display=swap"
    rel="stylesheet" />
  <link rel="stylesheet" href="assets/css/style.css" />
</head>

<body>

  <!-- ── NAV ── -->
  <nav class="nav" id="main-nav">
    <a class="logo" href="#home">
      <div class="logo-mark">🏛</div>
      <div class="logo-text">Civic<span>Fix</span></div>
    </a>
    <div class="nav-mid">
      <a class="nl active" href="#home" onclick="scrollTo('home')">Home</a>
      <a class="nl" href="#about" onclick="scrollTo('about')">About</a>
      <a class="nl" href="#contact" onclick="scrollTo('contact')">Contact</a>
    </div>
    <div class="nav-end" id="nav-auth">
      <a href="login.php" class="btn btn-login btn-sm">Login</a>
      <a href="register.php" class="btn btn-fill btn-sm">Register Free</a>
    </div>
    <button class="hamburger" id="hamburger" onclick="toggleMenu()">☰</button>
  </nav>
  <div class="mobile-menu" id="mobile-menu">
    <a href="#home" onclick="scrollTo('home');toggleMenu()">🏠 Home</a>
    <a href="#about" onclick="scrollTo('about');toggleMenu()">ℹ️ About</a>
    <a href="#contact" onclick="scrollTo('contact');toggleMenu()">📞 Contact</a>
    <a href="login.php">🔐 Login</a>
    <a href="register.php">📝 Register</a>
  </div>

  <!-- ── SECTION: HOME ── -->
  <section id="home">

    <!-- ── HERO SLIDER ── -->
    <div class="hero-slider" id="hero-slider">
      <!-- Slides -->
      <div class="slide slide-1 active">
        <div class="slide-overlay"></div>
        <div class="slide-content">
          <div class="hero-eyebrow"><span></span>Official City Complaint Portal – Surat</div>
          <h1>Dirty streets?<br><em>Report it.</em><br>Get it cleaned.</h1>
          <p class="hero-sub">Garbage overflow, illegal dumping, overflowing bins — report any sanitation issue to your
            municipal authority in seconds. Watch your street get cleaned.</p>
          <div class="hero-actions">
            <a href="register.php" class="hero-pill hp-primary">Report an Issue →</a>
            <a href="login.php" class="hero-pill hp-ghost">Track My Complaint</a>
          </div>
        </div>
      </div>
      <div class="slide slide-2">
        <div class="slide-overlay"></div>
        <div class="slide-content">
          <div class="hero-eyebrow"><span></span>Clean City Initiative – Surat</div>
          <h1>Cleaner roads.<br><em>Healthier city.</em><br>Powered by you.</h1>
          <p class="hero-sub">From overflowing bins to illegal dumping grounds — snap a photo and file a complaint in 60
            seconds. Our sanitation teams are dispatched instantly.</p>
          <div class="hero-actions">
            <a href="register.php" class="hero-pill hp-primary">Report an Issue →</a>
            <a href="login.php" class="hero-pill hp-ghost">Track My Complaint</a>
          </div>
        </div>
      </div>
      <div class="slide slide-3">
        <div class="slide-overlay"></div>
        <div class="slide-content">
          <div class="hero-eyebrow"><span></span>Transparent & Accountable</div>
          <h1>Every cleanup<br><em>tracked.</em><br>Nothing missed.</h1>
          <p class="hero-sub">Full transparency from complaint submission to on-ground resolution. Get real-time updates
            when sanitation crews address your reported issue.</p>
          <div class="hero-actions">
            <a href="register.php" class="hero-pill hp-primary">Report an Issue →</a>
            <a href="login.php" class="hero-pill hp-ghost">Track My Complaint</a>
          </div>
        </div>
      </div>
      <div class="slide slide-4">
        <div class="slide-overlay"></div>
        <div class="slide-content">
          <div class="hero-eyebrow"><span></span>Community Driven</div>
          <h1>Garbage free.<br><em>Clean streets.</em><br>Our Surat.</h1>
          <p class="hero-sub">Join thousands of Surat citizens already making a difference. Every garbage complaint you
            file brings professional cleaning crews to your neighborhood.</p>
          <div class="hero-actions">
            <a href="register.php" class="hero-pill hp-primary">Report an Issue →</a>
            <a href="login.php" class="hero-pill hp-ghost">Track My Complaint</a>
          </div>
        </div>
      </div>

      <!-- Slider Controls -->
      <button class="slider-btn slider-prev" onclick="prevSlide()">&#8249;</button>
      <button class="slider-btn slider-next" onclick="nextSlide()">&#8250;</button>
      <div class="slider-dots" id="slider-dots">
        <span class="dot active" onclick="goSlide(0)"></span>
        <span class="dot" onclick="goSlide(1)"></span>
        <span class="dot" onclick="goSlide(2)"></span>
        <span class="dot" onclick="goSlide(3)"></span>
      </div>
    </div>

    <!-- ── LIVE STATS TICKER ── -->
    <div class="stats-bar" id="stats">
      <div class="stats-bar-inner">
        <div class="sb-stat">
          <div class="sb-num" id="stat-total">—</div>
          <div class="sb-lbl">Complaints Filed</div>
        </div>
        <div class="sb-divider"></div>
        <div class="sb-stat">
          <div class="sb-num green" id="stat-resolved">—</div>
          <div class="sb-lbl">Issues Resolved</div>
        </div>
        <div class="sb-divider"></div>
        <div class="sb-stat">
          <div class="sb-num amber" id="stat-pending">—</div>
          <div class="sb-lbl">Pending</div>
        </div>
        <div class="sb-divider"></div>
        <div class="sb-stat">
          <div class="sb-num brand">12</div>
          <div class="sb-lbl">Wards Covered</div>
        </div>
        <div class="sb-divider"></div>
      </div>
    </div>

    <!-- ── CATEGORIES ── -->
    <div class="cats-section">
      <div class="cats-inner">
        <div class="sec-eyebrow" style="text-align:center">Issue Categories</div>
        <div class="sec-title" style="text-align:center;margin-bottom:36px">What can you report?</div>
        <div class="cats">
          <a href="register.php" class="cat">
            <div class="cat-ic">🛣</div>
            <div class="cat-nm">Road Damage</div>
            <div class="cat-ct">Potholes, cracks, waterlogging</div>
          </a>
          <a href="register.php" class="cat">
            <div class="cat-ic">🗑</div>
            <div class="cat-nm">Garbage</div>
            <div class="cat-ct">Overflow, illegal dumping</div>
          </a>
          <a href="register.php" class="cat">
            <div class="cat-ic">💧</div>
            <div class="cat-nm">Water Supply</div>
            <div class="cat-ct">No supply, leakage, pressure</div>
          </a>
          <a href="register.php" class="cat">
            <div class="cat-ic">⚡</div>
            <div class="cat-nm">Electricity</div>
            <div class="cat-ct">Faults, sparking, no power</div>
          </a>
          <a href="register.php" class="cat">
            <div class="cat-ic">🌳</div>
            <div class="cat-nm">Parks</div>
            <div class="cat-ct">Damaged equipment, overgrown</div>
          </a>
          <a href="register.php" class="cat">
            <div class="cat-ic">🚦</div>
            <div class="cat-nm">Traffic</div>
            <div class="cat-ct">Signal faults, signage issues</div>
          </a>
          <a href="register.php" class="cat">
            <div class="cat-ic">🏚</div>
            <div class="cat-nm">Building Safety</div>
            <div class="cat-ct">Unsafe structures, violations</div>
          </a>
          <a href="register.php" class="cat">
            <div class="cat-ic">📋</div>
            <div class="cat-nm">Other Issues</div>
            <div class="cat-ct">Any civic problem</div>
          </a>
        </div>
      </div>
    </div>

    <!-- ── RECENT COMPLAINTS LIVE FEED ── -->
    <div class="live-feed-section">
      <div class="live-feed-inner">
        <div class="live-feed-header">
          <div>
            <div class="sec-eyebrow">Live Activity</div>
            <div class="sec-title" style="margin-bottom:0">Recent complaints in your city</div>
          </div>
          <div class="live-dot-wrap">
            <div class="live-dot"></div><span>Live</span>
          </div>
        </div>
        <div id="home-recent-feed" class="live-feed-grid">
          <div class="lf-card">
            <div class="lf-ic" style="background:#e0f5f1">🛣</div>
            <div class="lf-info">
              <div class="lf-title">Loading latest complaints…</div>
              <div class="lf-meta">Please wait</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section><!-- end #home -->

  <!-- ══════════════════════════════════════════
     SECTION: ABOUT (same page, smooth scroll)
══════════════════════════════════════════ -->
  <section id="about" class="about-section">
    <div class="about-hero-band">
      <div class="about-hero-content">
        <div class="about-eyebrow">About CivicFix</div>
        <h2 class="about-h1">When citizens speak,<br><em>cities change.</em></h2>
        <p class="about-sub">CivicFix connects ordinary citizens directly with municipal authorities — creating a
          transparent, accountable loop where every complaint is tracked until resolved.</p>
      </div>
    </div>

    <!-- ── FEATURES ── -->
    <div class="features">
      <div class="sec-eyebrow">Why CivicFix</div>
      <div class="sec-title">Everything you need to get issues fixed — fast</div>
      <div class="sec-sub">A transparent, efficient bridge between citizens and municipal authorities.</div>
      <div class="feat-grid">
        <div class="feat-card">
          <div class="feat-ic" style="background:#e0f5f1">📍</div>
          <div class="feat-h">Location-based Reporting</div>
          <div class="feat-p">Pin the exact location of your complaint for faster field response.</div>
        </div>
        <div class="feat-card">
          <div class="feat-ic" style="background:#f0fdf4">🔔</div>
          <div class="feat-h">Real-time Tracking</div>
          <div class="feat-p">Watch your complaint move from Pending → In Progress → Resolved.</div>
        </div>
        <div class="feat-card">
          <div class="feat-ic" style="background:#fff8e1">🧑‍💼</div>
          <div class="feat-h">Department Assignment</div>
          <div class="feat-p">Complaints are routed to the right department automatically.</div>
        </div>
        <div class="feat-card">
          <div class="feat-ic" style="background:#fef2f2">🔍</div>
          <div class="feat-h">Search & Filter</div>
          <div class="feat-p">Search by category, ward, status, or keyword instantly.</div>
        </div>
        <div class="feat-card">
          <div class="feat-ic" style="background:#f0fdf4">🛡</div>
          <div class="feat-h">Secure Authentication</div>
          <div class="feat-p">Role-based login — citizens and admins are always kept separate.</div>
        </div>
        <div class="feat-card">
          <div class="feat-ic" style="background:#ecfdf5">📱</div>
          <div class="feat-h">Mobile Responsive</div>
          <div class="feat-p">Works perfectly on phone, tablet, or desktop.</div>
        </div>
      </div>
    </div>
    <!-- ── TESTIMONIALS ── -->
    <div class="testimonials-section">
      <div class="testi-inner">
        <div class="sec-eyebrow" style="text-align:center">Citizens Speak</div>
        <div class="sec-title" style="text-align:center;margin-bottom:40px">Real stories, real impact</div>
        <div class="testi-grid" id="testi-grid">
          <div class="testi-card testi-featured" style="grid-column:1/-1;text-align:center">
            <div class="testi-stars">⭐</div>
            <p class="testi-text" style="color:var(--ink3)">Loading citizen feedback…</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ══════════════════════════════════════════
     SECTION: CONTACT (same page)
══════════════════════════════════════════ -->
  <section id="contact" class="contact-section">
    <div class="contact-inner">
      <div class="sec-eyebrow">Get in Touch</div>
      <div class="sec-title" style="margin-bottom:8px">Contact &amp; Support</div>
      <p style="color:var(--ink2);margin-bottom:44px;font-size:15px;max-width:540px">Have a question about the portal?
        Reach out to Surat Municipal Corporation directly.</p>

      <div class="contact-grid">
        <div class="contact-info">
          <div class="ci-item">
            <div class="ci-ic">🏛️</div>
            <div>
              <div class="ci-lbl">Municipal Office</div>
              <div class="ci-val">Surat Corporation Office</div>
            </div>
          </div>
          <div class="ci-item">
            <div class="ci-ic">📍</div>
            <div>
              <div class="ci-lbl">Address</div>
              <div class="ci-val">Laldarwaja, Surat – 395003, Gujarat</div>
            </div>
          </div>
          <div class="ci-item">
            <div class="ci-ic">📞</div>
            <div>
              <div class="ci-lbl">Helpline</div>
              <div class="ci-val">1800-233-1800 (Toll Free)</div>
            </div>
          </div>
          <div class="ci-item">
            <div class="ci-ic">📧</div>
            <div>
              <div class="ci-lbl">Email</div>
              <div class="ci-val">help@civicfix.smc.gov.in</div>
            </div>
          </div>
          <div class="ci-item">
            <div class="ci-ic">🕐</div>
            <div>
              <div class="ci-lbl">Office Hours</div>
              <div class="ci-val">Mon – Sat, 10:00 AM – 5:00 PM</div>
            </div>
          </div>
          <div class="ci-map-placeholder">
            <div style="font-size:40px;margin-bottom:10px">🗺️</div>
            <div style="font-weight:700;color:var(--ink)">Surat, Gujarat</div>
            <div style="font-size:12px;color:var(--ink3);margin-top:4px">21.1702° N, 72.8311° E</div>
          </div>
        </div>

        <div class="contact-form-card">
          <div class="cf-header">Send a Message</div>
          <div class="cf-body">
            <div id="contact-msg-box" style="display:none" class="alert"></div>
            <div class="fg"><label class="fl">Your Name</label><input class="fi" id="c-name" placeholder="Full name"
                type="text" /></div>
            <div class="fg"><label class="fl">Email</label><input class="fi" id="c-email" placeholder="your@email.com"
                type="email" /></div>
            <div class="fg"><label class="fl">Subject</label>
              <select class="fs" id="c-subject">
                <option>General Enquiry</option>
                <option>Technical Issue</option>
                <option>Complaint Follow-up</option>
                <option>Feedback</option>
              </select>
            </div>
            <div class="fg"><label class="fl">Message</label><textarea class="ft" id="c-msg"
                placeholder="Describe your query…" style="min-height:100px"></textarea></div>
            <button class="btn btn-fill btn-block" onclick="sendContact()">Send Message →</button>
          </div>
        </div>
      </div>

      <!-- FAQ -->
      <div class="faq-section">
        <div class="sec-eyebrow" style="text-align:center;margin-top:64px">FAQ</div>
        <div class="sec-title" style="text-align:center;margin-bottom:32px">Frequently Asked Questions</div>
        <div class="faq-grid">
          <div class="faq-item">
            <div class="faq-q" onclick="toggleFaq(this)"><span>How long does it take to resolve a complaint?</span><span
                class="faq-arrow">▼</span></div>
            <div class="faq-a">Most complaints are acknowledged within 24 hours. Resolution depends on the category —
              typically 3–7 working days for standard issues and 1–2 days for critical ones.</div>
          </div>
          <div class="faq-item">
            <div class="faq-q" onclick="toggleFaq(this)"><span>Can I file a complaint without registering?</span><span
                class="faq-arrow">▼</span></div>
            <div class="faq-a">Registration is required to file and track complaints. It's free and takes under 2
              minutes. This ensures accountability and allows us to send you updates.</div>
          </div>
          <div class="faq-item">
            <div class="faq-q" onclick="toggleFaq(this)"><span>What happens after I submit a complaint?</span><span
                class="faq-arrow">▼</span></div>
            <div class="faq-a">Your complaint is assigned a unique ID, reviewed by admin, and routed to the relevant
              department. You can track its status in real time from your dashboard.</div>
          </div>
          <div class="faq-item">
            <div class="faq-q" onclick="toggleFaq(this)"><span>Can I upload photos with my complaint?</span><span
                class="faq-arrow">▼</span></div>
            <div class="faq-a">Yes! Photo evidence greatly speeds up resolution. Supported formats: JPG, PNG, WEBP.
              Maximum file size: 5MB.</div>
          </div>
          <div class="faq-item">
            <div class="faq-q" onclick="toggleFaq(this)"><span>Is my personal data secure?</span><span
                class="faq-arrow">▼</span></div>
            <div class="faq-a">Absolutely. Your password is stored encrypted using bcrypt. We never share your personal
              data with third parties outside the municipal authority.</div>
          </div>
          <div class="faq-item">
            <div class="faq-q" onclick="toggleFaq(this)"><span>How do I delete or edit my complaint?</span><span
                class="faq-arrow">▼</span></div>
            <div class="faq-a">You can delete your own complaints from your dashboard as long as they haven't been
              assigned to a department yet. Contact support for special cases.</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ── FOOTER – LONG ── -->
  <footer class="site-footer-full">
    <div class="footer-top">
      <div class="footer-brand">
        <div class="footer-logo">
          <div class="logo-mark">🏛</div>
          <div class="footer-logo-text">Civic<span>Fix</span></div>
        </div>
        <p class="footer-tagline">Empowering Surat citizens to build a better city, one resolved complaint at a time.
        </p>
      </div>

      <div class="footer-col">
        <div class="footer-col-title">Quick Links</div>
        <a href="#home" onclick="scrollTo('home')" class="footer-link">🏠 Home</a>
        <a href="#about" onclick="scrollTo('about')" class="footer-link">ℹ️ About Us</a>
        <a href="#contact" onclick="scrollTo('contact')" class="footer-link">📞 Contact</a>
        <a href="login.php" class="footer-link">🔐 Login</a>
        <a href="register.php" class="footer-link">📝 Register</a>
      </div>

      <div class="footer-col">
        <div class="footer-col-title">Complaint Categories</div>
        <a href="register.php" class="footer-link">🛣 Road Damage</a>
        <a href="register.php" class="footer-link">💧 Water Supply</a>
        <a href="register.php" class="footer-link">🗑 Garbage</a>
        <a href="register.php" class="footer-link">⚡ Electricity</a>
        <a href="register.php" class="footer-link">🌳 Parks</a>
        <a href="register.php" class="footer-link">🚦 Traffic</a>
        <a href="register.php" class="footer-link">📋 Other</a>
      </div>

      <div class="footer-col">
        <div class="footer-col-title">Surat Wards</div>
        <span class="footer-link">Ward - Varachha</span>
        <span class="footer-link">Ward - Yogi Chowk</span>
        <span class="footer-link">Ward - Vesu</span>
        <span class="footer-link">Ward - Katargam</span>
        <span class="footer-link">Ward - Adajan</span>
      </div>

      <div class="footer-col">
        <div class="footer-col-title">Contact Info</div>
        <span class="footer-link">📍 Laldarwaja, Surat 395003</span>
        <span class="footer-link">📞 1800-233-1800</span>
        <span class="footer-link">📧 help@civicfix.smc.gov.in</span>
        <span class="footer-link">🕐 Mon–Sat 10AM–5PM</span>

      </div>
    </div>

    <div class="footer-bottom">
      <div class="footer-bottom-inner">
        <div>© 2025 <strong>CivicFix</strong> · Surat Corporation Office · All rights reserved.</div>
        <div class="footer-bottom-links">
          <a href="#">Privacy Policy</a>
          <a href="#">Terms of Service</a>
          <a href="#">Accessibility</a>
        </div>
      </div>
    </div>
  </footer>

  <div class="toast on" id="toast"><span id="toast-msg"></span></div>

  <script src="assets/js/main.js"></script>
  <script>
    // ── SLIDER ──
    let currentSlide = 0;
    const totalSlides = 4;
    let sliderInterval;

    function goSlide(n) {
      const slides = document.querySelectorAll('.slide');
      const dots = document.querySelectorAll('.dot');
      slides[currentSlide].classList.remove('active');
      dots[currentSlide].classList.remove('active');
      currentSlide = (n + totalSlides) % totalSlides;
      slides[currentSlide].classList.add('active');
      dots[currentSlide].classList.add('active');
    }
    function nextSlide() { goSlide(currentSlide + 1); resetTimer(); }
    function prevSlide() { goSlide(currentSlide - 1); resetTimer(); }
    function resetTimer() { clearInterval(sliderInterval); sliderInterval = setInterval(() => nextSlide(), 5500); }
    sliderInterval = setInterval(() => nextSlide(), 5500);

    // ── SMOOTH SCROLL ──
    function scrollTo(id) {
      document.getElementById(id)?.scrollIntoView({ behavior: 'smooth', block: 'start' });
      // Update nav active
      document.querySelectorAll('.nl').forEach(el => el.classList.remove('active'));
      document.querySelectorAll('.nl').forEach(el => {
        if (el.getAttribute('href') === '#' + id) el.classList.add('active');
      });
      return false;
    }

    // Active nav on scroll
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          const id = entry.target.id;
          document.querySelectorAll('.nl').forEach(el => {
            el.classList.toggle('active', el.getAttribute('href') === '#' + id);
          });
        }
      });
    }, { threshold: 0.3 });
    ['home', 'about', 'contact'].forEach(id => {
      const el = document.getElementById(id);
      if (el) observer.observe(el);
    });

    // ── MOBILE MENU ──
    function toggleMenu() {
      document.getElementById('mobile-menu').classList.toggle('open');
    }

    // ── FAQ ──
    function toggleFaq(el) {
      const item = el.parentElement;
      item.classList.toggle('open');
    }

    // ── CONTACT ──
    async function sendContact() {
      const name = document.getElementById('c-name').value.trim();
      const email = document.getElementById('c-email').value.trim();
      const subject = document.getElementById('c-subject').value;
      const msg = document.getElementById('c-msg').value.trim();
      const box = document.getElementById('contact-msg-box');
      if (!name || !email || !msg) {
        box.className = 'alert alert-danger';
        box.textContent = '⚠️ Please fill in all required fields.';
        box.style.display = 'flex';
        return;
      }

      const fd = new FormData();
      fd.append('name', name);
      fd.append('email', email);
      fd.append('subject', subject);
      fd.append('message', msg);

      try {
        const res = await fetch('php/submit_contact.php', { method: 'POST', body: fd });
        const json = await res.json();
        if (json.success) {
          box.className = 'alert alert-success';
          box.textContent = '✅ ' + json.message;
          box.style.display = 'flex';
          document.getElementById('c-name').value = '';
          document.getElementById('c-email').value = '';
          document.getElementById('c-msg').value = '';
        } else {
          box.className = 'alert alert-danger';
          box.textContent = '⚠️ ' + json.message;
          box.style.display = 'flex';
        }
      } catch (e) {
        box.className = 'alert alert-danger';
        box.textContent = '⚠️ Server connection error.';
        box.style.display = 'flex';
      }
    }

    // ── LOAD LIVE STATS ──
    fetch('php/public_stats.php')
      .then(r => r.json()).catch(() => null)
      .then(d => {
        if (!d || !d.success) return;
        document.getElementById('stat-total').textContent = d.total || '0';
        document.getElementById('stat-resolved').textContent = d.resolved || '0';
        document.getElementById('stat-pending').textContent = d.pending || '0';
        if (d.recent && d.recent.length) {
          const catBg = { Road: '#fff3e8', Water: '#e0f5f1', Garbage: '#f0fdf4', Electricity: '#fffbeb', Park: '#f0fdf4', Traffic: '#f5f0ff' };
          const catIc = { Road: '🛣', Water: '💧', Garbage: '🗑', Electricity: '⚡', Park: '🌳', Traffic: '🚦' };
          const bCls = { Pending: 'bp', 'In Progress': 'bi', Resolved: 'br' };
          document.getElementById('home-recent-feed').innerHTML = d.recent.map(c => `
        <div class="lf-card">
          <div class="lf-ic" style="background:${catBg[c.category] || '#f0faf8'}">${catIc[c.category] || '📋'}</div>
          <div class="lf-info">
            <div class="lf-title">${esc(c.title)}</div>
            <div class="lf-meta">${esc(c.ward)} · ${timeAgo(c.created_at)}</div>
          </div>
          <span class="badge ${bCls[c.status] || 'bp'}">${c.status}</span>
        </div>`).join('');
        }
      });

    // Nav auth update
    fetch('php/session_check.php')
      .then(r => r.json()).catch(() => null)
      .then(d => {
        if (!d || !d.logged_in) return;
        const nav = document.getElementById('nav-auth');
        if (d.role === 'admin') {
          nav.innerHTML = `<span class="chip">🛡 ${d.name}</span><a href="admin.php" class="btn btn-fill btn-sm">Admin Panel</a><a href="php/logout.php" class="btn btn-out btn-sm">Logout</a>`;
        } else {
          nav.innerHTML = `<span class="chip">👤 ${d.name}</span><a href="dashboard.php" class="btn btn-fill btn-sm">My Dashboard</a><a href="php/logout.php" class="btn btn-out btn-sm">Logout</a>`;
        }
      });

    // ── LOAD REAL FEEDBACK (About section) ──
    fetch('php/get_feedback_public.php')
      .then(r => r.json()).catch(() => null)
      .then(d => {
        const grid = document.getElementById('testi-grid');
        if (!grid) return;
        const list = (d && d.success && d.feedback && d.feedback.length) ? d.feedback : [];
        if (!list.length) {
          grid.innerHTML = '<div class="testi-card testi-featured" style="grid-column:1/-1;text-align:center"><p class="testi-text" style="color:var(--ink3)">Be the first to leave feedback on a resolved complaint!</p></div>';
          return;
        }
        const stars = n => '⭐'.repeat(Math.min(5, Math.max(1, parseInt(n))));
        const initials = name => name ? name.split(' ').map(w => w[0]).join('').substring(0, 2).toUpperCase() : '??';
        grid.innerHTML = list.map((f, i) => `
      <div class="testi-card${i === 1 ? ' testi-featured' : ''}">
        <div class="testi-stars">${stars(f.rating)}</div>
        <p class="testi-text">"${esc(f.comment)}"</p>
        <div class="testi-author">
          <div class="testi-av">${initials(f.citizen_name)}</div>
          <div>
            <div class="testi-name">${esc(f.citizen_name)}</div>
            <div class="testi-ward">${esc(f.ward || 'Surat')} · ${esc(f.category || '')} complaint</div>
          </div>
        </div>
      </div>`).join('');
      });

    function esc(s) { return String(s || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;'); }
    function timeAgo(dt) {
      const diff = Math.floor((Date.now() - new Date(dt)) / 1000);
      if (diff < 3600) return Math.floor(diff / 60) + ' min ago';
      if (diff < 86400) return Math.floor(diff / 3600) + ' hr ago';
      return Math.floor(diff / 86400) + ' days ago';
    }
  </script>
</body>

</html>