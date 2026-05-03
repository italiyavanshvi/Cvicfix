<?php
require_once 'php/config.php';
requireLogin();
if (isAdmin()) { header('Location: admin.php'); exit; }
if (isCorporator()) { header('Location: corporator.php'); exit; }
$userName = $_SESSION['user_name'] ?? 'Citizen';
$userWard = $_SESSION['user_ward'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>My Dashboard – CivicFix</title>
  <link
    href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Fraunces:wght@700;900&display=swap"
    rel="stylesheet" />
  <link rel="stylesheet" href="assets/css/style.css" />
  <style>
    .app-layout {
      grid-template-columns: 256px 1fr;
    }

    .delete-btn {
      background: var(--red-bg);
      color: var(--red);
      border: 1px solid #fca5a5;
      border-radius: 7px;
      padding: 4px 10px;
      font-size: 15px;
      font-weight: 700;
      cursor: pointer;
      transition: .15s;
      font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .delete-btn:hover {
      background: #fee2e2;
    }

    .notif-pill {
      background: rgba(79, 70, 229, .15);
      color: #6366f1;
      border-radius: 20px;
      padding: 2px 8px;
      font-size: 15px;
      font-weight: 700;
      margin-left: 6px;
    }
  </style>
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
      <span class="chip">👤 <?= $userName ?></span>
      <a href="php/logout.php" class="btn btn-out btn-sm">Logout</a>
    </div>
  </nav>

  <div class="app-layout">
    <!-- ── USER SIDEBAR (Indigo) ── -->
    <aside class="sidebar user-sidebar">
      <!-- User avatar top -->
      <div style="padding:20px 18px 16px;border-bottom:1px solid rgba(255,255,255,.08);margin-bottom:8px">
        <div style="display:flex;align-items:center;gap:12px">
          <div class="sb-avatar" style="width:44px;height:44px;font-size:15px;border-radius:12px">
            <?= strtoupper(substr($userName, 0, 2)) ?></div>
          <div>
            <div class="sb-uname" style="font-size: 16px"><?= $userName ?></div>
            <div class="sb-urole"><?= $userWard ?: 'Citizen' ?></div>
          </div>
        </div>
      </div>

      <div class="sb-section">
        <div class="sb-lbl">Main Menu</div>
        <button class="sb-item on" data-panel="home" onclick="switchPanel('home')"> <span
            class="sb-ic">🏠</span>Dashboard</button>
        <button class="sb-item" data-panel="submit" onclick="switchPanel('submit')"> <span class="sb-ic">📢</span>Report
          Issue</button>
        <button class="sb-item" data-panel="history" onclick="switchPanel('history')"> <span class="sb-ic">📋</span>My
          Complaints</button>
        <button class="sb-item" data-panel="track" onclick="switchPanel('track')"> <span class="sb-ic">🔍</span>Track
          Complaint</button>
        <button class="sb-item" data-panel="feedback" onclick="switchPanel('feedback')"><span class="sb-ic">⭐</span>Give
          Feedback</button>
        <button class="sb-item" data-panel="support" onclick="switchPanel('support')"> <span
            class="sb-ic">📩</span>Support Inbox</button>
        <button class="sb-item" data-panel="notifs" onclick="switchPanel('notifs')"> <span
            class="sb-ic">🔔</span>Notifications<span class="sb-badge" id="sb-notif-count"
            style="display:none">3</span></button>
      </div>

      <div class="sb-section" style="margin-top:8px">
        <div class="sb-lbl">Account</div>
        <a class="sb-item" href="php/logout.php"><span class="sb-ic">🚪</span>Logout</a>
      </div>

    </aside>

    <main class="app-main">
      <!-- ── PANEL: HOME ── -->
      <div class="panel on" id="panel-home">
        <div class="ph">
          <div>
            <div class="ph-title">Good day, <?= explode(' ', $userName)[0] ?> 👋</div>
            <div class="ph-sub">Here's your complaint activity overview</div>
          </div>
          <button class="btn btn-fill btn-sm" onclick="switchPanel('submit')">+ New Complaint</button>
        </div>
        <div class="stat-grid" style="grid-template-columns:repeat(3,1fr)">
          <div class="sc">
            <div class="sc-top">
              <div class="sc-icon" style="background:#ede9fe">📋</div>
            </div>
            <div class="sc-val" id="d-total">—</div>
            <div class="sc-lbl">Total Filed</div>
          </div>
          <div class="sc">
            <div class="sc-top">
              <div class="sc-icon" style="background:#fff8e1">⏳</div>
            </div>
            <div class="sc-val" id="d-pending" style="color:var(--amber)">—</div>
            <div class="sc-lbl">Pending</div>
          </div>
          <div class="sc">
            <div class="sc-top">
              <div class="sc-icon" style="background:#ecfdf5">✅</div>
            </div>
            <div class="sc-val" id="d-resolved" style="color:var(--green)">—</div>
            <div class="sc-lbl">Resolved</div>
          </div>
        </div>
        <div class="g2">
          <div class="card">
            <div class="ch">
              <div class="ct">My Recent Complaints</div><span
                style="font-size: 16px;color:var(--brand);cursor:pointer;font-weight:600"
                onclick="switchPanel('history')">View all →</span>
            </div>
            <div class="cb" id="d-recent-list">
              <div class="empty">
                <div class="empty-ic">📋</div>
                <h3>No complaints yet</h3>
                <p>Click "Report Issue" to file your first complaint</p>
              </div>
            </div>
          </div>
          <div class="card">
            <div class="ch">
              <div class="ct">Quick Tips</div>
            </div>
            <div class="cb">
              <div style="display:flex;flex-direction:column;gap:10px">
                <div
                  style="background:var(--brand-soft);border-radius:9px;padding:11px 14px;font-size:12.5px;color:var(--brand);border-left:3px solid var(--brand)">
                  🔵 Track your complaints live under "Track Complaint"</div>
                <div
                  style="background:var(--green-bg);border-radius:9px;padding:11px 14px;font-size:12.5px;color:var(--green);border-left:3px solid var(--green)">
                  ✅ Rate resolved complaints in the Feedback section</div>
                <div
                  style="background:var(--surface);border-radius:9px;padding:11px 14px;font-size:12.5px;color:var(--ink3);border-left:3px solid var(--border)">
                  📸 Upload photos as evidence when reporting</div>
                <div
                  style="background:#ede9fe;border-radius:9px;padding:11px 14px;font-size:12.5px;color:#7c3aed;border-left:3px solid #7c3aed">
                  🗑 You can delete your own pending complaints</div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- ── PANEL: SUBMIT ── -->
      <div class="panel" id="panel-submit">
        <div class="ph">
          <div>
            <div class="ph-title">Report a Complaint</div>
            <div class="ph-sub">Fill all details carefully for faster resolution</div>
          </div>
        </div>
        <div id="submit-success" style="display:none" class="alert alert-success">✅ Complaint submitted! Your ID:
          <strong id="new-cpl-id"></strong>. Track it under "My Complaints".</div>
        <div id="submit-error" style="display:none" class="alert alert-danger"></div>
        <form id="submit-form" enctype="multipart/form-data">
          <div class="card">
            <div class="ch">
              <div class="ct">Your Information</div>
            </div>
            <div class="cb">
              <div class="fg-row">
                <div class="fg"><label class="fl">Full Name</label><input class="fi" name="name"
                    value="<?= $userName ?>" readonly style="background:var(--surface)" /></div>
                <div class="fg"><label class="fl">Ward</label><input class="fi" name="ward" value="<?= $userWard ?>"
                    readonly style="background:var(--surface)" /></div>
              </div>
            </div>
          </div>
          <div class="card">
            <div class="ch">
              <div class="ct">Complaint Details</div>
            </div>
            <div class="cb">
              <div class="fg-row">
                <div class="fg"><label class="fl">Category *</label>
                  <select class="fs" name="category" required>
                    <option value="">Select category</option>
                    <option value="Road">🛣 Road Damage</option>
                    <option value="Garbage">🗑 Garbage Problem</option>
                    <option value="Water">💧 Water Supply Issue</option>
                    <option value="Electricity">⚡ Electricity Fault</option>
                    <option value="Park">🌳 Park / Public Space</option>
                    <option value="Traffic">🚦 Traffic & Signal</option>
                    <option value="Other">📋 Other</option>
                  </select>
                </div>
                <div class="fg"><label class="fl">Priority *</label>
                  <select class="fs" name="priority" required>
                    <option value="Low">Low</option>
                    <option value="Medium" selected>Medium</option>
                    <option value="High">High</option>
                    <option value="Critical">🔴 Critical</option>
                  </select>
                </div>
              </div>
              <div class="fg"><label class="fl">Complaint Title *</label><input class="fi" name="title" type="text"
                  placeholder="Short, clear title of the issue" required /></div>
              <div class="fg"><label class="fl">Full Description *</label><textarea class="ft" name="description"
                  placeholder="Describe the problem — exact street/location, how long it has been there, how many residents affected..."
                  required style="min-height:120px"></textarea></div>
              <div class="fg">
                <label class="fl">Upload Photo Evidence (optional, max 5MB)</label>
                <div class="upload-zone" onclick="document.getElementById('img-upload').click()">
                  <input type="file" id="img-upload" name="image" accept="image/*" style="display:none"
                    onchange="showFileName(this)" />
                  <div style="font-size:30px;margin-bottom:8px">📷</div>
                  <div class="uz-text">Click to choose image</div>
                  <div class="uz-hint">JPG, PNG, WEBP up to 5 MB</div>
                </div>
                <div id="fname-show" style="font-size: 16px;color:var(--green);margin-top:6px"></div>
              </div>
              <button type="submit" class="btn btn-fill btn-block" id="submit-btn">Submit Complaint →</button>
            </div>
          </div>
        </form>
      </div>

      <!-- ── PANEL: HISTORY (with delete) ── -->
      <div class="panel" id="panel-history">
        <div class="ph">
          <div>
            <div class="ph-title">My Complaints</div>
            <div class="ph-sub">All complaints filed from your account</div>
          </div>
          <div style="display:flex;gap:8px;align-items:center">
            <select class="fs" id="h-filter" onchange="loadHistory()"
              style="width:auto;padding:6px 10px;font-size: 16px">
              <option value="">All Status</option>
              <option>Pending</option>
              <option>In Progress</option>
              <option>Resolved</option>
            </select>
            <button class="btn btn-fill btn-sm" onclick="switchPanel('submit')">+ New</button>
          </div>
        </div>
        <div class="card">
          <div class="ch">
            <div class="ct" id="h-count">All Complaints</div>
          </div>
          <div class="tw">
            <table>
              <thead>
                <tr>
                  <th style="width:130px">ID</th>
                  <th style="width:110px">Category</th>
                  <th>Title</th>
                  <th style="width:80px">Date</th>
                  <th style="width:90px">Priority</th>
                  <th style="width:110px">Status</th>
                  <th style="width:160px">Actions</th>
                </tr>
              </thead>
              <tbody id="history-body">
                <tr>
                  <td colspan="7" style="text-align:center;padding:32px;color:var(--ink3)">Loading…</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- ── PANEL: TRACK ── -->
      <div class="panel" id="panel-track">
        <div class="ph">
          <div>
            <div class="ph-title">Track Complaint</div>
            <div class="ph-sub">See live status and timeline of any complaint</div>
          </div>
        </div>
        <div class="card" style="margin-bottom:20px">
          <div class="cb">
            <div style="display:flex;gap:12px;align-items:flex-end">
              <div style="flex:1"><label class="fl">Select a complaint to track</label>
                <select class="fs" id="track-select">
                  <option value="">— Choose a complaint —</option>
                </select>
              </div>
              <button class="btn btn-fill" style="height:40px;padding:0 22px" onclick="loadTrack()">View Status</button>
            </div>
          </div>
        </div>
        <div id="track-result" style="display:none">
          <div class="g2">
            <div class="card">
              <div class="ch">
                <div class="ct">Complaint Details</div><span class="badge" id="tr-status-badge"></span>
              </div>
              <div class="cb" id="tr-details"></div>
            </div>
            <div class="card">
              <div class="ch">
                <div class="ct">Resolution Timeline</div>
              </div>
              <div class="cb" id="tr-timeline"></div>
            </div>
          </div>
        </div>
      </div>

      <!-- ── PANEL: FEEDBACK ── -->
      <div class="panel" id="panel-feedback">
        <div class="ph">
          <div>
            <div class="ph-title">Give Feedback</div>
            <div class="ph-sub">Rate resolved complaints — your feedback improves services</div>
          </div>
        </div>
        <div id="feedback-list">
          <div class="empty">
            <div class="empty-ic">⭐</div>
            <h3>No resolved complaints yet</h3>
            <p>Feedback is available once your complaints are resolved</p>
          </div>
        </div>
      </div>

      <!-- ── PANEL: SUPPORT INBOX ── -->
      <div class="panel" id="panel-support">
        <div class="ph">
          <div>
            <div class="ph-title">Support Inbox</div>
            <div class="ph-sub">Replies to your general contact queries</div>
          </div>
        </div>
        <div class="card">
          <div class="ch">
            <div class="ct">My Queries</div>
          </div>
          <div class="cb" id="sq-list">
            <div style="color:var(--ink3);font-size:15px;text-align:center;padding:16px 0">Loading queries...</div>
          </div>
        </div>
      </div>

      <!-- ── PANEL: NOTIFICATIONS ── -->
      <div class="panel" id="panel-notifs">
        <div class="ph">
          <div>
            <div class="ph-title">Notifications</div>
            <div class="ph-sub">Updates on your complaints and city announcements</div>
          </div>
          <button class="btn btn-fill btn-sm" onclick="loadNotifications()">🔄 Refresh</button>
        </div>
        <div class="card" style="margin-bottom:18px">
          <div class="ch">
            <div class="ct">📢 City Announcements</div><span class="badge bi" id="ann-badge">—</span>
          </div>
          <div class="cb" id="ann-notif-list">
            <div style="color:var(--ink3);font-size: 15px;padding:16px 0;text-align:center">Loading announcements…</div>
          </div>
        </div>
        <div class="card">
          <div class="ch">
            <div class="ct">🔔 Complaint Updates</div>
          </div>
          <div class="cb" id="complaint-notif-list">
            <div style="color:var(--ink3);font-size: 15px;padding:16px 0;text-align:center">Loading updates…</div>
          </div>
        </div>
      </div>
    </main>
  </div>

  <!-- Delete Confirmation Modal -->
  <div class="modal-overlay" id="del-modal" style="display:none;align-items:center">
    <div class="modal-box">
      <div style="font-size:40px;text-align:center;margin-bottom:12px">🗑️</div>
      <div class="modal-title" style="text-align:center">Delete Complaint?</div>
      <p style="font-size: 15px;color:var(--ink2);text-align:center;margin-bottom:22px">This will permanently delete
        this complaint. You cannot undo this action.</p>
      <div style="display:flex;gap:12px">
        <button class="btn btn-out" style="flex:1" onclick="closeDelModal()">Cancel</button>
        <button class="btn btn-red" style="flex:1;background:var(--red);color:#fff;border:none" id="confirm-del-btn"
          onclick="confirmDelete()">Yes, Delete →</button>
      </div>
    </div>
  </div>

  <div class="toast" id="toast"><span id="toast-msg"></span></div>
  <footer class="site-footer">© <?= date('Y') ?> <strong>CivicFix</strong> — Empowering citizens to build a better city,
    one complaint at a time.</footer>

  <script src="assets/js/main.js"></script>
  <script>
    const catIc = { Road: '🛣', Water: '💧', Garbage: '🗑', Electricity: '⚡', Park: '🌳', Traffic: '🚦', Other: '📋' };
    const catBg = { Road: '#fff3e8', Water: '#eff6ff', Garbage: '#f0fdf4', Electricity: '#fffbeb', Park: '#f0fdf4', Traffic: '#f5f0ff', Other: '#f4f6fa' };
    let allComplaints = [];
    let deleteTargetId = null;

    loadAll();

    async function loadAll() {
      try {
        const res = await fetch('php/get_complaints.php');
        if (!res.ok) throw new Error('Server returned HTTP ' + res.status);
        const json = await res.json();
        if (!json.success) {
          toast('⚠️ Could not load dashboard: ' + (json.message || 'Unknown error'));
          return;
        }
        allComplaints = json.complaints || [];
        const s = json.stats || {};
        document.getElementById('d-total').textContent = s.total || 0;
        document.getElementById('d-pending').textContent = s.pending || 0;
        document.getElementById('d-resolved').textContent = s.resolved || 0;
        renderRecentList(allComplaints.slice(0, 4));
        const sel = document.getElementById('track-select');
        sel.innerHTML = '<option value="">— Choose a complaint —</option>';
        allComplaints.forEach(c => {
          const opt = document.createElement('option');
          opt.value = c.id;
          opt.textContent = '#CPL-' + String(c.id).padStart(4, '0') + ' · ' + c.title.substring(0, 40);
          sel.appendChild(opt);
        });
        renderFeedback(allComplaints.filter(c => c.status === 'Resolved'));

        fetch('php/get_announcements.php').then(r => r.json()).catch(() => null).then(d => {
          const cnt = (d && d.success && d.announcements) ? d.announcements.length : 0;
          const badge = document.getElementById('sb-notif-count');
          if (cnt > 0) { badge.textContent = cnt; badge.style.display = 'inline'; }
        });

        // Load queries independently — a failure here must NOT crash the whole dashboard
        loadMyQueries().catch(e => console.error('loadMyQueries failed:', e));
      } catch (e) {
        console.error('loadAll error:', e);
        toast('⚠️ Dashboard failed to load. Please check your server and database connection.');
      }
    }

    async function loadMyQueries() {
      try {
        const res = await fetch('php/get_my_queries.php');
        const json = await res.json();
        if (json.success) {
          const qs = json.queries || [];
          const box = document.getElementById('sq-list');
          if (!qs.length) {
            box.innerHTML = '<div class="empty"><div class="empty-ic">📩</div><h3>No queries found</h3><p>You have not opened any contact queries.</p></div>';
            return;
          }
          box.innerHTML = qs.map(q => `
        <div style="padding:14px;border:1px solid var(--border);border-radius:8px;margin-bottom:12px;background:var(--paper)">
          <div style="display:flex;justify-content:space-between;margin-bottom:6px">
            <strong style="color:var(--ink);font-size:16px">${esc(q.subject)}</strong>
            <span class="badge ${q.status === 'Replied' ? 'br' : 'bp'}">${q.status || 'Pending'}</span>
          </div>
          <div style="font-size:15px;color:var(--ink2);margin-bottom:8px">${esc(q.message)}</div>
          ${q.reply_message ? `<div style="background:var(--surface);padding:10px;border-radius:6px;border-left:3px solid var(--brand);font-size:15px;color:var(--ink)"><strong style="color:var(--brand)">Reply:</strong> ${esc(q.reply_message)}</div>` : ''}
          <div style="font-size:13px;color:var(--ink3);margin-top:6px;text-align:right">${fmtDate(q.created_at)}</div>
        </div>
      `).join('');
        }
      } catch (e) { console.error(e); }
    }

    function renderRecentList(list) {
      const el = document.getElementById('d-recent-list');
      if (!list.length) { el.innerHTML = '<div class="empty"><div class="empty-ic">📋</div><h3>No complaints yet</h3><p>Click "Report Issue" to get started</p></div>'; return; }
      el.innerHTML = list.map(c => `
    <div class="cr">
      <div class="cr-ic" style="background:${catBg[c.category] || '#f4f6fa'}">${catIc[c.category] || '📋'}</div>
      <div class="cr-info"><div class="cr-t">${esc(c.title)}</div><div class="cr-m">${c.ward || ''} · ${fmtDate(c.created_at)}</div></div>
      <div class="cr-end"><span class="badge ${bCls(c.status)}">${c.status}</span></div>
    </div>`).join('');
    }

    function loadHistory() {
      const filter = document.getElementById('h-filter').value;
      const list = filter ? allComplaints.filter(c => c.status === filter) : allComplaints;
      document.getElementById('h-count').textContent = list.length + ' complaint' + (list.length !== 1 ? 's' : '');
      const tb = document.getElementById('history-body');
      if (!list.length) { tb.innerHTML = '<tr><td colspan="7" style="text-align:center;padding:32px;color:var(--ink3)">No complaints found</td></tr>'; return; }
      tb.innerHTML = list.map(c => `<tr>
    <td style="font-weight:700;color:var(--brand)">#CPL-${String(c.id).padStart(4, '0')}</td>
    <td>${catIc[c.category] || '📋'} ${c.category}</td>
    <td title="${esc(c.description || '')}">${esc(c.title)}</td>
    <td>${fmtDate(c.created_at)}</td>
    <td><span class="badge ${pCls(c.priority)}">${c.priority}</span></td>
    <td><span class="badge ${bCls(c.status)}">${c.status}</span></td>
    <td style="display:flex;gap:6px;align-items:center">
      <button class="btn btn-out btn-sm" onclick="quickTrack(${c.id})">Track</button>
      ${c.status === 'Pending' ? `<button class="delete-btn" onclick="openDelModal(${c.id})">🗑 Del</button>` : ''}
    </td>
  </tr>`).join('');
    }

    function openDelModal(id) {
      deleteTargetId = id;
      document.getElementById('del-modal').style.display = 'flex';
    }
    function closeDelModal() {
      deleteTargetId = null;
      document.getElementById('del-modal').style.display = 'none';
    }
    async function confirmDelete() {
      if (!deleteTargetId) return;
      const btn = document.getElementById('confirm-del-btn');
      btn.textContent = 'Deleting…'; btn.disabled = true;
      const fd = new FormData();
      fd.append('id', deleteTargetId);
      try {
        const res = await fetch('php/delete_complaint.php', { method: 'POST', body: fd });
        const json = await res.json();
        toast(json.success ? '🗑️ ' + json.message : '⚠️ ' + json.message);
        if (json.success) {
          closeDelModal();
          await loadAll();
          loadHistory();
        }
      } catch (e) { toast('⚠️ Server error.'); }
      btn.textContent = 'Yes, Delete →'; btn.disabled = false;
    }

    function quickTrack(id) { document.getElementById('track-select').value = id; switchPanel('track'); loadTrack(); }

    function loadTrack() {
      const id = document.getElementById('track-select').value;
      const c = allComplaints.find(x => x.id == id);
      const el = document.getElementById('track-result');
      if (!c) { el.style.display = 'none'; return; }
      el.style.display = 'block';
      const badge = document.getElementById('tr-status-badge');
      badge.className = 'badge ' + bCls(c.status);
      badge.textContent = c.status;
      document.getElementById('tr-details').innerHTML = `
    <table style="font-size: 15px;width:100%;border-collapse:collapse">
      <tr><td style="color:var(--ink3);padding:5px 0;width:130px;font-weight:600">Complaint ID</td><td style="font-weight:700;color:var(--brand)">#CPL-${String(c.id).padStart(4, '0')}</td></tr>
      <tr><td style="color:var(--ink3);padding:5px 0;font-weight:600">Category</td><td>${catIc[c.category] || '📋'} ${c.category}</td></tr>
      <tr><td style="color:var(--ink3);padding:5px 0;font-weight:600">Title</td><td>${esc(c.title)}</td></tr>
      <tr><td style="color:var(--ink3);padding:5px 0;font-weight:600">Ward</td><td>${c.ward || '—'}</td></tr>
      <tr><td style="color:var(--ink3);padding:5px 0;font-weight:600">Filed On</td><td>${fmtDate(c.created_at)}</td></tr>
      <tr><td style="color:var(--ink3);padding:5px 0;font-weight:600">Priority</td><td><span class="badge ${pCls(c.priority)}">${c.priority}</span></td></tr>
      <tr><td style="color:var(--ink3);padding:5px 0;font-weight:600">Department</td><td>${c.department ? '<span class="chip" style="font-size: 16px">' + esc(c.department) + '</span>' : '—'}</td></tr>
      ${c.admin_note ? `<tr><td style="color:var(--ink3);padding:5px 0;font-weight:600">Admin Note</td><td style="color:var(--ink2)">${esc(c.admin_note)}</td></tr>` : ''}
      ${c.resolved_at ? `<tr><td style="color:var(--ink3);padding:5px 0;font-weight:600">Resolved On</td><td style="color:var(--green);font-weight:600">${fmtDate(c.resolved_at)}</td></tr>` : ''}
    </table>`;
      const stages = [
        { label: 'Complaint Submitted', done: true, date: fmtDate(c.created_at) },
        { label: 'Verified by Admin', done: c.status !== 'Pending', date: c.department ? 'Admin reviewed' : 'Awaiting review…' },
        { label: 'Department Assigned', done: !!c.department, date: c.department ? 'Assigned to ' + c.department : 'Awaiting…' },
        { label: 'Work In Progress', done: c.status === 'In Progress' || c.status === 'Resolved', date: c.status !== 'Pending' ? 'Team on it' : 'Awaiting…' },
        { label: 'Issue Resolved', done: c.status === 'Resolved', date: c.resolved_at ? fmtDate(c.resolved_at) : 'Awaiting…' },
      ];
      document.getElementById('tr-timeline').innerHTML = `<div class="tl">${stages.map(s => `
    <div class="tl-i"><div class="tl-dot ${s.done ? 'done' : 'wait'}"></div>
    <div class="tl-step" style="color:${s.done ? 'var(--ink)' : 'var(--ink3)'}">${s.label}</div>
    <div class="tl-date">${s.date}</div></div>`).join('')}</div>`;
    }

    function renderFeedback(resolved) {
      const el = document.getElementById('feedback-list');
      if (!resolved.length) { el.innerHTML = '<div class="empty"><div class="empty-ic">⭐</div><h3>No resolved complaints yet</h3><p>Feedback available once complaints are resolved</p></div>'; return; }
      el.innerHTML = resolved.map(c => `
    <div class="card" id="fb-card-${c.id}">
      <div class="ch"><div class="ct">#CPL-${String(c.id).padStart(4, '0')} · ${esc(c.title)}</div><span class="badge br">Resolved</span></div>
      <div class="cb">
        <div class="fg"><label class="fl">Your Rating</label>
          <div class="stars" id="stars-${c.id}" data-rating="0">
            ${[1, 2, 3, 4, 5].map(n => `<div class="star" onclick="rateStar(${c.id},${n})">⭐</div>`).join('')}
          </div>
        </div>
        <div class="fg"><label class="fl">Comments (optional)</label><textarea class="ft" id="fb-txt-${c.id}" placeholder="Was the issue resolved properly?" style="min-height:70px"></textarea></div>
        <button class="btn btn-green btn-sm" onclick="submitFb(${c.id})">Submit Feedback →</button>
      </div>
    </div>`).join('');
    }

    function rateStar(id, n) { document.querySelectorAll('#stars-' + id + ' .star').forEach((s, i) => s.classList.toggle('on', i < n)); document.getElementById('stars-' + id).dataset.rating = n; }

    async function submitFb(id) {
      const rating = document.getElementById('stars-' + id).dataset.rating || 0;
      const comment = document.getElementById('fb-txt-' + id).value;
      if (!rating) { toast('⚠️ Please select a star rating first.'); return; }
      const fd = new FormData(); fd.append('complaint_id', id); fd.append('rating', rating); fd.append('comment', comment);
      const res = await fetch('php/feedback.php', { method: 'POST', body: fd }); const json = await res.json();
      toast(json.success ? '⭐ ' + json.message : '⚠️ ' + json.message);
      if (json.success) { document.getElementById('fb-card-' + id).style.opacity = '.5'; }
    }

    document.getElementById('submit-form').addEventListener('submit', async function (e) {
      e.preventDefault();
      const btn = document.getElementById('submit-btn');
      btn.textContent = 'Submitting…'; btn.disabled = true;
      document.getElementById('submit-success').style.display = 'none';
      document.getElementById('submit-error').style.display = 'none';
      const fd = new FormData(this);
      try {
        const res = await fetch('php/submit_complaint.php', { method: 'POST', body: fd });
        const json = await res.json();
        if (json.success) {
          document.getElementById('new-cpl-id').textContent = json.display_id;
          document.getElementById('submit-success').style.display = 'flex';
          this.reset(); document.getElementById('fname-show').textContent = '';
          await loadAll(); window.scrollTo(0, 0);
        } else { const el = document.getElementById('submit-error'); el.textContent = '⚠️ ' + json.message; el.style.display = 'flex'; }
      } catch (err) { const el = document.getElementById('submit-error'); el.textContent = '⚠️ Server error.'; el.style.display = 'flex'; }
      btn.textContent = 'Submit Complaint →'; btn.disabled = false;
    });

    function showFileName(inp) { if (inp.files[0]) document.getElementById('fname-show').textContent = '📷 ' + inp.files[0].name; }

    // ── NOTIFICATIONS: load announcements + complaint activity ──
    async function loadNotifications() {
      // Load city announcements from DB
      try {
        const res = await fetch('php/get_announcements.php');
        const json = await res.json();
        const list = (json.success && json.announcements) ? json.announcements : [];
        document.getElementById('ann-badge').textContent = list.length || '0';
        const el = document.getElementById('ann-notif-list');
        const typeMap = {
          success: { bg: 'var(--green-bg)', border: '#6ee7b7', ic: '✅', color: 'var(--green)' },
          warning: { bg: 'var(--amber-bg)', border: '#fde68a', ic: '⚠️', color: 'var(--amber)' },
          info: { bg: 'var(--brand-soft)', border: 'var(--border2)', ic: 'ℹ️', color: 'var(--brand)' },
          alert: { bg: 'var(--red-bg)', border: '#fca5a5', ic: '🔴', color: 'var(--red)' },
        };
        if (!list.length) {
          el.innerHTML = '<div style="color:var(--ink3);font-size: 15px;padding:12px 0;text-align:center">No active announcements right now.</div>';
        } else {
          el.innerHTML = list.map(a => {
            const t = typeMap[a.type] || typeMap.info;
            return `<div style="display:flex;gap:14px;align-items:flex-start;padding:14px;background:${t.bg};border-radius:12px;border:1px solid ${t.border};margin-bottom:10px">
          <div style="font-size:20px">${t.ic}</div>
          <div>
            <div style="font-size: 15px;font-weight:700;color:${t.color};margin-bottom:3px">${esc(a.title)}</div>
            <div style="font-size: 15px;color:var(--ink2)">${esc(a.content)}</div>
            <div style="font-size: 15px;color:var(--ink3);margin-top:4px">${timeAgo(a.created_at)}</div>
          </div>
        </div>`;
          }).join('');
        }
      } catch (e) {
        document.getElementById('ann-notif-list').innerHTML = '<div style="color:var(--ink3);font-size: 15px;padding:12px 0">Could not load announcements.</div>';
      }

      // Load complaint activity (status changes from user's complaints)
      const cEl = document.getElementById('complaint-notif-list');
      if (!allComplaints || !allComplaints.length) {
        cEl.innerHTML = '<div style="color:var(--ink3);font-size: 15px;padding:12px 0;text-align:center">No complaints filed yet.</div>';
        return;
      }
      const recent = allComplaints.slice(0, 6);
      cEl.innerHTML = recent.map(c => {
        const isResolved = c.status === 'Resolved';
        const isInProgress = c.status === 'In Progress';
        const bg = isResolved ? 'var(--green-bg)' : isInProgress ? 'var(--brand-soft)' : 'var(--amber-bg)';
        const border = isResolved ? '#6ee7b7' : isInProgress ? 'var(--border2)' : '#fde68a';
        const color = isResolved ? 'var(--green)' : isInProgress ? 'var(--brand)' : 'var(--amber)';
        const ic = isResolved ? '✅' : isInProgress ? '🔄' : '⏳';
        const label = isResolved ? 'Complaint Resolved!' : isInProgress ? 'In Progress' : 'Pending Review';
        return `<div style="display:flex;gap:14px;align-items:flex-start;padding:14px;background:${bg};border-radius:12px;border:1px solid ${border};margin-bottom:10px">
      <div style="font-size:20px">${ic}</div>
      <div>
        <div style="font-size: 15px;font-weight:700;color:${color};margin-bottom:3px">${label}</div>
        <div style="font-size: 15px;color:var(--ink2)">#CPL-${String(c.id).padStart(4, '0')} · ${esc(c.title)}</div>
        <div style="font-size: 15px;color:var(--ink3);margin-top:4px">${fmtDate(c.created_at)}${c.department ? ' · ' + esc(c.department) : ''}</div>
      </div>
    </div>`;
      }).join('');
    }

    function timeAgo(dt) {
      const diff = Math.floor((Date.now() - new Date(dt)) / 1000);
      if (diff < 3600) return Math.floor(diff / 60) + ' min ago';
      if (diff < 86400) return Math.floor(diff / 3600) + ' hr ago';
      return Math.floor(diff / 86400) + ' days ago';
    }

    function switchPanel(id) {
      document.querySelectorAll('.panel').forEach(p => p.classList.remove('on'));
      document.querySelectorAll('.sb-item').forEach(b => b.classList.remove('on'));
      document.getElementById('panel-' + id).classList.add('on');
      document.querySelector('[data-panel="' + id + '"]')?.classList.add('on');
      if (id === 'history') loadHistory();
      if (id === 'notifs') loadNotifications();
    }

    function bCls(s) { return s === 'Resolved' ? 'br' : s === 'In Progress' ? 'bi' : 'bp' }
    function pCls(p) { return p === 'Critical' || p === 'High' ? 'bc' : p === 'Medium' ? 'bp' : 'br' }
    function fmtDate(d) { if (!d) return '—'; return new Date(d).toLocaleDateString('en-IN', { day: '2-digit', month: 'short', year: 'numeric' }); }
    function esc(s) { return String(s || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;'); }
    function toast(msg) { const el = document.getElementById('toast'); document.getElementById('toast-msg').textContent = msg; el.classList.add('on'); clearTimeout(window._tt); window._tt = setTimeout(() => el.classList.remove('on'), 3200); }

    // Close modal on overlay click
    document.getElementById('del-modal').addEventListener('click', function (e) { if (e.target === this) closeDelModal(); });
  </script>
</body>

</html>