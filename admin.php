<?php
require_once 'php/config.php';
requireAdmin();
$adminName = htmlspecialchars($_SESSION['user_name']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Admin Panel – CivicFix</title>
  <link
    href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Fraunces:wght@700;900&display=swap"
    rel="stylesheet" />
  <link rel="stylesheet" href="assets/css/style.css" />
  <style>
    .app-layout {
      grid-template-columns: 256px 1fr;
    }
  </style>
</head>

<body>
  <nav class="nav">
    <a class="logo" href="index.php">
      <div class="logo-mark">🏛</div>
      <div class="logo-text">Civic<span>Fix</span></div>
    </a>
    <div class="nav-end">
      <span class="chip" style="background:var(--red-bg);color:var(--red);border-color:#fca5a5">🛡 <?= $adminName ?> ·
        Admin</span>
      <a href="php/logout.php" class="btn btn-out btn-sm">Logout</a>
    </div>
  </nav>

  <div class="app-layout">
    <!-- ── ADMIN SIDEBAR (Dark Purple) ── -->
    <aside class="sidebar admin-sidebar">
      <!-- Admin avatar top -->
      <div style="padding:20px 18px 16px;border-bottom:1px solid rgba(255,255,255,.08);margin-bottom:8px">
        <div style="display:flex;align-items:center;gap:12px">
          <div class="sb-avatar"
            style="width:44px;height:44px;font-size:15px;border-radius:12px;background:linear-gradient(135deg,#7c3aed,#4c1d95)">
            <?= strtoupper(substr($adminName, 0, 2)) ?></div>
          <div>
            <div class="sb-uname" style="font-size: 16px"><?= $adminName ?></div>
            <div class="sb-urole">🛡 Administrator</div>
          </div>
        </div>
      </div>

      <div class="sb-section">
        <div class="sb-lbl">Admin Panel</div>
        <button class="sb-item on" data-panel="dash" onclick="switchPanel('dash')"> <span
            class="sb-ic">📊</span>Dashboard</button>
        <button class="sb-item" data-panel="complaints" onclick="switchPanel('complaints')"> <span
            class="sb-ic">📋</span>All Complaints<span class="sb-badge" id="sb-total">—</span></button>
        <button class="sb-item" data-panel="pending" onclick="switchPanel('pending')"> <span
            class="sb-ic">⏳</span>Pending<span class="sb-badge warn" id="sb-pending">—</span></button>
        <button class="sb-item" data-panel="users" onclick="switchPanel('users')"> <span
            class="sb-ic">👥</span>Users<span class="sb-badge" id="sb-users">—</span></button>
        <button class="sb-item" data-panel="reports" onclick="switchPanel('reports')"> <span
            class="sb-ic">📈</span>Reports</button>
        <button class="sb-item" data-panel="feedback" onclick="switchPanel('feedback')"> <span
            class="sb-ic">⭐</span>Feedback<span class="sb-badge" id="sb-feedback">—</span></button>
        <button class="sb-item" data-panel="support" onclick="switchPanel('support')"> <span
            class="sb-ic">💬</span>Queries<span class="sb-badge" id="sb-support">—</span></button>
        <button class="sb-item" data-panel="announce" onclick="switchPanel('announce')"> <span
            class="sb-ic">📢</span>Announcements</button>
      </div>

      <div class="sb-section" style="margin-top:8px">
        <div class="sb-lbl">System</div>
        <a class="sb-item" href="index.php" target="_blank"><span class="sb-ic">🌐</span>View Portal</a>
        <a class="sb-item" href="php/logout.php"><span class="sb-ic">🚪</span>Logout</a>
      </div>

    </aside>

    <main class="app-main">
      <!-- ── DASHBOARD ── -->
      <div class="panel on" id="panel-dash">
        <div class="ph">
          <div>
            <div class="ph-title">Admin Dashboard</div>
            <div class="ph-sub">Surat Municipal Corporation — Live Overview</div>
          </div>
          <div style="display:flex;gap:8px">
            <button class="btn btn-fill btn-sm" onclick="loadAll()">🔄 Refresh</button>
          </div>
        </div>
        <div class="stat-grid">
          <div class="sc">
            <div class="sc-top">
              <div class="sc-icon" style="background:#ede9fe">📋</div>
            </div>
            <div class="sc-val" id="ds-total">—</div>
            <div class="sc-lbl">Total Complaints</div>
          </div>
          <div class="sc">
            <div class="sc-top">
              <div class="sc-icon" style="background:#fff8e1">⏳</div>
            </div>
            <div class="sc-val" id="ds-pending" style="color:var(--amber)">—</div>
            <div class="sc-lbl">Pending</div>
          </div>
          <div class="sc">
            <div class="sc-top">
              <div class="sc-icon" style="background:#dbeafe">🔄</div>
            </div>
            <div class="sc-val" id="ds-inprogress" style="color:#1d4ed8">—</div>
            <div class="sc-lbl">In Progress</div>
          </div>
          <div class="sc">
            <div class="sc-top">
              <div class="sc-icon" style="background:#ecfdf5">✅</div>
            </div>
            <div class="sc-val" id="ds-resolved" style="color:var(--green)">—</div>
            <div class="sc-lbl">Resolved</div>
          </div>
        </div>
        <div class="g2">
          <div class="card">
            <div class="ch">
              <div class="ct">Recent Complaints</div><span
                style="font-size: 16px;color:var(--brand);cursor:pointer;font-weight:600"
                onclick="switchPanel('complaints')">View all →</span>
            </div>
            <div class="cb" id="adash-recent"></div>
          </div>
          <div class="card">
            <div class="ch">
              <div class="ct">Resolution Rate by Category</div>
            </div>
            <div class="cb" id="adash-rates">
              <div style="color:var(--ink3);font-size: 15px">Loading…</div>
            </div>
          </div>
        </div>
      </div>

      <!-- ── ALL COMPLAINTS ── -->
      <div class="panel" id="panel-complaints">
        <div class="ph">
          <div>
            <div class="ph-title">All Complaints</div>
            <div class="ph-sub">Search, filter, assign and update all civic complaints</div>
          </div>
        </div>
        <div class="card" style="margin-bottom:16px">
          <div class="cb" style="padding:14px 16px">
            <div class="filter-bar">
              <div style="flex:2;position:relative"><span
                  style="position:absolute;left:12px;top:50%;transform:translateY(-50%);font-size: 16px">🔍</span><input
                  class="fi" id="a-search" placeholder="Search title, ward, citizen name…" oninput="filterComplaints()"
                  style="padding-left:38px" /></div>
              <select class="fs" id="a-st" onchange="filterComplaints()" style="width:auto">
                <option value="">All Statuses</option>
                <option>Pending</option>
                <option>In Progress</option>
                <option>Resolved</option>
              </select>
              <select class="fs" id="a-ct" onchange="filterComplaints()" style="width:auto">
                <option value="">All Categories</option>
                <option>Road</option>
                <option>Water</option>
                <option>Garbage</option>
                <option>Electricity</option>
                <option>Park</option>
                <option>Traffic</option>
                <option>Other</option>
              </select>
              <select class="fs" id="a-pr" onchange="filterComplaints()" style="width:auto">
                <option value="">All Priorities</option>
                <option>Critical</option>
                <option>High</option>
                <option>Medium</option>
                <option>Low</option>
              </select>
            </div>
          </div>
        </div>
        <div class="card">
          <div class="ch">
            <div class="ct" id="a-count">All Complaints</div>
          </div>
          <div class="tw">
            <table>
              <thead>
                <tr>
                  <th style="width:110px">ID</th>
                  <th style="width:100px">Category</th>
                  <th>Title</th>
                  <th style="width:80px">Image</th>
                  <th style="width:90px">Ward</th>
                  <th style="width:78px">Date</th>
                  <th style="width:80px">Priority</th>

                  <th style="width:105px">Status</th>
                  <th style="width:160px">Actions</th>
                </tr>
              </thead>
              <tbody id="a-tbody"></tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- ── PENDING ── -->
      <div class="panel" id="panel-pending">
        <div class="ph">
          <div>
            <div class="ph-title">Pending Complaints</div>
            <div class="ph-sub">Complaints that need your attention right now</div>
          </div>
        </div>
        <div class="card">
          <div class="ch">
            <div class="ct">Requires Action</div><span class="badge bc" id="pend-count">—</span>
          </div>
          <div class="tw">
            <table>
              <thead>
                <tr>
                  <th style="width:110px">ID</th>
                  <th style="width:100px">Category</th>
                  <th>Title</th>
                  <th style="width:80px">Image</th>
                  <th style="width:80px">Ward</th>
                  <th style="width:78px">Priority</th>
                  <th style="width:110px">Citizen</th>

                  <th style="width:105px">Action</th>
                </tr>
              </thead>
              <tbody id="p-tbody"></tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- ── USERS ── -->
      <div class="panel" id="panel-users">
        <div class="ph">
          <div>
            <div class="ph-title">Registered Users</div>
            <div class="ph-sub">All citizens registered on CivicFix</div>
          </div>
        </div>
        <div class="card">
          <div class="ch">
            <div class="ct">All Citizens</div><span class="badge bi" id="u-count">—</span>
          </div>
          <div class="tw">
            <table>
              <thead>
                <tr>
                  <th style="width:40px">#</th>
                  <th>Name</th>
                  <th style="width:190px">Email</th>
                  <th style="width:120px">Phone</th>
                  <th style="width:130px">Ward</th>
                  <th style="width:80px">Complaints</th>
                  <th style="width:80px">Joined</th>
                </tr>
              </thead>
              <tbody id="u-tbody">
                <tr>
                  <td colspan="7" style="text-align:center;padding:24px;color:var(--ink3)">Loading…</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <div class="panel" id="panel-reports">
        <div class="ph">
          <div>
            <div class="ph-title">Reports & Analytics</div>
            <div class="ph-sub">Category-wise, priority, and status breakdown</div>
          </div>
        </div>
        
        <div class="card" style="margin-bottom:20px;">
          <div class="ch"><div class="ct">Analysis Overview</div></div>
          <div class="cb"><canvas id="adminChart" style="max-height: 250px;"></canvas></div>
        </div>

        <div class="g3" id="reports-grid"></div>
      </div>

      <!-- ── FEEDBACK ── -->
      <div class="panel" id="panel-feedback">
        <div class="ph">
          <div>
            <div class="ph-title">Citizen Feedback</div>
            <div class="ph-sub">Ratings and comments on resolved complaints</div>
          </div>
        </div>
        <div class="stat-grid" style="grid-template-columns:repeat(3,1fr);margin-bottom:20px">
          <div class="sc">
            <div class="sc-top">
              <div class="sc-icon" style="background:#fffbeb">⭐</div>
            </div>
            <div class="sc-val" id="fb-avg">—</div>
            <div class="sc-lbl">Avg Rating</div>
          </div>
          <div class="sc">
            <div class="sc-top">
              <div class="sc-icon" style="background:#ecfdf5">💬</div>
            </div>
            <div class="sc-val" id="fb-total-count">—</div>
            <div class="sc-lbl">Total Reviews</div>
          </div>
          <div class="sc">
            <div class="sc-top">
              <div class="sc-icon" style="background:#ede9fe">🏆</div>
            </div>
            <div class="sc-val" id="fb-5star">—</div>
            <div class="sc-lbl">5-Star Reviews</div>
          </div>
        </div>
        <div class="card">
          <div class="ch">
            <div class="ct" id="fb-count-label">All Feedback</div>
          </div>
          <div class="tw">
            <table>
              <thead>
                <tr>
                  <th style="width:110px">Complaint</th>
                  <th style="width:130px">Citizen</th>
                  <th style="width:100px">Rating</th>
                  <th>Comment</th>
                  <th style="width:90px">Date</th>
                </tr>
              </thead>
              <tbody id="fb-tbody">
                <tr>
                  <td colspan="5" style="text-align:center;padding:32px;color:var(--ink3)">Loading…</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- ── SUPPORT QUERIES ── -->
      <div class="panel" id="panel-support">
        <div class="ph">
          <div>
            <div class="ph-title">Support Queries</div>
            <div class="ph-sub">Citizen queries from contact form</div>
          </div>
        </div>
        <div class="card">
          <div class="ch">
            <div class="ct" id="sq-count">Queries</div>
          </div>
          <div class="tw">
            <table>
              <thead>
                <tr>
                  <th style="width:130px">Citizen</th>
                  <th>Subject & Message</th>
                  <th style="width:120px">Assigned Ward</th>
                  <th style="width:105px">Status</th>
                  <th style="width:100px">Action</th>
                </tr>
              </thead>
              <tbody id="sq-tbody"></tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- ── ANNOUNCEMENTS ── -->
      <div class="panel" id="panel-announce">
        <div class="ph">
          <div>
            <div class="ph-title">Announcements</div>
            <div class="ph-sub">Manage city-wide announcements shown to citizens</div>
          </div>
          <button class="btn btn-fill btn-sm" onclick="loadAnnouncements()">🔄 Refresh</button>
        </div>
        <div class="card">
          <div class="ch">
            <div class="ct">Active Announcements</div><span class="badge bi" id="ann-count">—</span>
          </div>
          <div class="cb">
            <div id="ann-list" style="display:flex;flex-direction:column;gap:14px">
              <div style="color:var(--ink3);font-size: 15px;text-align:center;padding:20px">Loading announcements…</div>
            </div>
            <div style="margin-top:20px;padding-top:20px;border-top:1px solid var(--border)">
              <div style="font-size: 15px;font-weight:700;color:var(--ink);margin-bottom:14px">Post New Announcement
              </div>
              <div id="ann-post-msg" style="display:none" class="alert"></div>
              <div class="fg"><label class="fl">Title</label><input class="fi" id="ann-title"
                  placeholder="Announcement title" /></div>
              <div class="fg"><label class="fl">Message</label><textarea class="ft" id="ann-msg"
                  placeholder="Write announcement…" style="min-height:80px"></textarea></div>
              <div class="fg-row">
                <div class="fg"><label class="fl">Type</label><select class="fs" id="ann-type">
                    <option value="info">ℹ️ Info</option>
                    <option value="warning">⚠️ Warning</option>
                    <option value="success">✅ Success</option>
                    <option value="alert">🔴 Alert</option>
                  </select></div>
              </div>
              <button class="btn btn-fill" onclick="postAnnouncement()">📢 Post Announcement</button>
            </div>
          </div>
        </div>
      </div>
    </main>
  </div>

  <!-- UPDATE MODAL -->
  <div id="modal-overlay"
    style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:500;align-items:center;justify-content:center">
    <div
      style="background:var(--paper);border-radius:18px;padding:28px 32px;width:100%;max-width:480px;box-shadow:var(--shadow-md)">
      <div style="font-family:'Fraunces',serif;font-size:18px;font-weight:800;margin-bottom:20px;color:var(--ink)">
        Update Complaint #<span id="m-id"></span></div>
      <form id="update-form">
        <input type="hidden" id="m-cpl-id" name="id" />
        <div class="fg"><label class="fl">New Status</label>
          <select class="fs" name="status" id="m-status">
            <option>Pending</option>
            <option>In Progress</option>
            <option>Resolved</option>
          </select>
        </div>
        <div id="m-img-wrap" style="display:none;margin-bottom:16px;text-align:center">
          <label class="fl" style="text-align:left">Attached Evidence</label>
          <a id="m-img-link" href="#" target="_blank">
            <img id="m-img" src=""
              style="max-width:100%;max-height:200px;border-radius:12px;border:1px solid var(--border)" />
          </a>
        </div>
        <div class="fg"><label class="fl">Assign/Change Ward</label>
          <select class="fs" name="ward" id="m-ward">
            <option value="">— Select Ward —</option>
            <option value="Ward - Varachha">Ward - Varachha</option>
            <option value="Ward - Yogi Chowk">Ward - Yogi Chowk</option>
            <option value="Ward - Vesu">Ward - Vesu</option>
            <option value="Ward - Katargam">Ward - Katargam</option>
            <option value="Ward - Adajan">Ward - Adajan</option>
          </select>
        </div>
        <div class="fg"><label class="fl">Admin Note (visible to citizen)</label><textarea class="ft" name="admin_note"
            id="m-note" placeholder="Add a note for the citizen…" style="min-height:70px"></textarea></div>
        <div style="display:flex;gap:10px">
          <button type="submit" class="btn btn-fill" style="flex:1">Save Changes</button>
          <button type="button" class="btn btn-out" onclick="closeModal()" style="flex:1">Cancel</button>
        </div>
      </form>
    </div>
  </div>

  <!-- QUERY UPDATE MODAL -->
  <div id="query-modal-overlay"
    style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:500;align-items:center;justify-content:center">
    <div
      style="background:var(--paper);border-radius:18px;padding:28px 32px;width:100%;max-width:480px;box-shadow:var(--shadow-md)">
      <div style="font-family:'Fraunces',serif;font-size:18px;font-weight:800;margin-bottom:10px;color:var(--ink)">
        Manage Query</div>
      <div style="font-size: 15px;color:var(--ink2);margin-bottom:16px"><strong id="qm-name"></strong>: <span
          id="qm-msg"></span></div>

      <form id="assign-query-form" style="margin-bottom:16px;padding-bottom:16px;border-bottom:1px solid var(--border)">
        <input type="hidden" id="qma-id" name="id" />
        <input type="hidden" name="action" value="assign" />
        <div class="fg"><label class="fl">Assign Ward</label>
          <div style="display:flex;gap:8px">
            <select class="fs" name="ward" id="qma-ward" style="flex:1">
              <option value="">— Unassigned —</option>
              <option value="Ward - Varachha">Ward - Varachha</option>
              <option value="Ward - Yogi Chowk">Ward - Yogi Chowk</option>
              <option value="Ward - Vesu">Ward - Vesu</option>
              <option value="Ward - Katargam">Ward - Katargam</option>
              <option value="Ward - Adajan">Ward - Adajan</option>
            </select>
            <button type="submit" class="btn btn-out" style="padding:0 16px">Assign</button>
          </div>
        </div>
      </form>

      <form id="reply-query-form">
        <input type="hidden" id="qmr-id" name="id" />
        <input type="hidden" name="action" value="reply" />
        <div class="fg"><label class="fl">Reply to Citizen</label><textarea class="ft" name="reply_message"
            id="qmr-reply" placeholder="Type your reply here…" style="min-height:80px" required></textarea></div>
        <div style="display:flex;gap:10px">
          <button type="submit" class="btn btn-fill" style="flex:1">Send Reply</button>
          <button type="button" class="btn btn-out" onclick="closeQueryModal()" style="flex:1">Close</button>
        </div>
      </form>
    </div>
  </div>

  <div class="toast" id="toast"><span id="toast-msg"></span></div>
  <footer class="site-footer">© <?= date('Y') ?> <strong>CivicFix</strong> — Admin Panel · Surat Municipal Corporation
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="assets/js/main.js"></script>
  <script>
    const catIc = { Road: '🛣', Water: '💧', Garbage: '🗑', Electricity: '⚡', Park: '🌳', Traffic: '🚦', Other: '📋' };
    let allData = { complaints: [], stats: {}, user_count: 0 };

    loadAll();

    async function loadAll() {
      try {
        const res = await fetch('php/get_complaints.php');
        const json = await res.json();
        if (!json.success) return;
        allData = json;
        const s = json.stats;
        document.getElementById('ds-total').textContent = s.total || 0;
        document.getElementById('ds-pending').textContent = s.pending || 0;
        document.getElementById('ds-inprogress').textContent = s.inprogress || 0;
        document.getElementById('ds-resolved').textContent = s.resolved || 0;
        document.getElementById('sb-total').textContent = s.total || 0;
        document.getElementById('sb-pending').textContent = s.pending || 0;
        document.getElementById('sb-users').textContent = json.user_count || 0;
        // Sidebar quick stats removed
        renderDashRecent(json.complaints.slice(0, 5));
        renderRates(json.complaints);
        filterComplaints();
        renderPending(json.complaints.filter(c => c.status === 'Pending'));
        renderReports(json.complaints);
        loadUsers();
        loadAdminFeedback();
        loadSupportQueries();
      } catch (e) { console.error(e); }
    }

    function renderDashRecent(list) {
      const el = document.getElementById('adash-recent');
      if (!list.length) { el.innerHTML = '<div class="empty"><div class="empty-ic">📋</div><h3>No complaints yet</h3></div>'; return; }
      el.innerHTML = list.map(c => `
    <div class="cr">
      <div class="cr-ic" style="background:${catBg(c.category)}">${catIc[c.category] || '📋'}</div>
      <div class="cr-info"><div class="cr-t">${esc(c.title)}</div><div class="cr-m">${c.ward || ''} · ${c.citizen_name || ''} · ${fmtDate(c.created_at)}</div></div>
      <div class="cr-end"><span class="badge ${pCls(c.priority)}">${c.priority}</span><span class="badge ${bCls(c.status)}">${c.status}</span></div>
    </div>`).join('');
    }

    function renderRates(list) {
      const cats = ['Road', 'Water', 'Garbage', 'Electricity'];
      const colors = { Road: '#f59e0b', Water: '#0ea5e9', Garbage: '#16a34a', Electricity: '#1847d4' };
      const el = document.getElementById('adash-rates');
      el.innerHTML = cats.map(cat => {
        const all = list.filter(c => c.category === cat).length;
        const res = list.filter(c => c.category === cat && c.status === 'Resolved').length;
        const pct = all ? Math.round(res / all * 100) : 0;
        return `<div class="pr-row">
      <div class="pr-hd"><span class="pr-lbl">${catIc[cat] || '📋'} ${cat}</span><span class="pr-val">${pct}%</span></div>
      <div class="pr-track"><div class="pr-fill" style="width:${pct}%;background:${colors[cat]}"></div></div>
    </div>`;
      }).join('');
    }

    function filterComplaints() {
      const q = (document.getElementById('a-search') || { value: '' }).value.toLowerCase();
      const st = (document.getElementById('a-st') || { value: '' }).value;
      const ct = (document.getElementById('a-ct') || { value: '' }).value;
      const pr = (document.getElementById('a-pr') || { value: '' }).value;
      const list = allData.complaints.filter(c =>
        (!q || (c.title || '').toLowerCase().includes(q) || (c.ward || '').toLowerCase().includes(q) || (c.citizen_name || '').toLowerCase().includes(q)) &&
        (!st || c.status === st) && (!ct || c.category === ct) && (!pr || c.priority === pr));
      document.getElementById('a-count').textContent = list.length + ' complaint' + (list.length !== 1 ? 's' : '');
      const tb = document.getElementById('a-tbody');
      if (!list.length) { tb.innerHTML = '<tr><td colspan="9" style="text-align:center;padding:32px;color:var(--ink3)">No complaints match the filter</td></tr>'; return; }
      tb.innerHTML = list.map(c => `<tr>
    <td style="font-weight:700;color:var(--brand)">#CPL-${String(c.id).padStart(4, '0')}</td>
    <td>${catIc[c.category] || '📋'} ${c.category}</td>
    <td title="${esc(c.description || '')}">${esc(c.title)}</td>
    <td>${c.image ? `<a href="${c.image.startsWith('uploads/') ? c.image : 'uploads/'+c.image}" target="_blank"><img src="${c.image.startsWith('uploads/') ? c.image : 'uploads/'+c.image}" style="max-height:36px;border-radius:4px;border:1px solid var(--border)" /></a>` : '<span style="color:var(--ink3);font-size: 16px">—</span>'}</td>
    <td>${c.ward || '—'}</td>
    <td>${fmtDate(c.created_at)}</td>
    <td><span class="badge ${pCls(c.priority)}">${c.priority}</span></td>

    <td><span class="badge ${bCls(c.status)}">${c.status}</span></td>
    <td style="display:flex;gap:4px">
      <button class="btn btn-out btn-sm" onclick="openModal(${c.id})">Edit</button>
      <button class="btn btn-red btn-sm" onclick="delComplaint(${c.id})">🗑</button>
    </td>
  </tr>`).join('');
    }

    function renderPending(list) {
      document.getElementById('pend-count').textContent = list.length + ' pending';
      const tb = document.getElementById('p-tbody');
      if (!list.length) { tb.innerHTML = '<tr><td colspan="8" style="text-align:center;padding:32px;color:var(--ink3)">No pending complaints 🎉</td></tr>'; return; }
      tb.innerHTML = list.map(c => `<tr>
    <td style="font-weight:700;color:var(--brand)">#CPL-${String(c.id).padStart(4, '0')}</td>
    <td>${catIc[c.category] || '📋'} ${c.category}</td>
    <td>${esc(c.title)}</td>
    <td>${c.image ? `<a href="${c.image.startsWith('uploads/') ? c.image : 'uploads/'+c.image}" target="_blank"><img src="${c.image.startsWith('uploads/') ? c.image : 'uploads/'+c.image}" style="max-height:36px;border-radius:4px;border:1px solid var(--border)" /></a>` : '<span style="color:var(--ink3);font-size: 16px">—</span>'}</td>
    <td>${c.ward || '—'}</td>
    <td><span class="badge ${pCls(c.priority)}">${c.priority}</span></td>
    <td style="font-size: 16px">${esc(c.citizen_name || '—')}</td>

    <td><button class="btn btn-fill btn-sm" onclick="approveComplaint(${c.id})">Approve →</button></td>
  </tr>`).join('');
    }

    function renderReports(list) {
      const cats = ['Road', 'Water', 'Garbage', 'Electricity', 'Park', 'Traffic'];
      const pris = ['Critical', 'High', 'Medium', 'Low'];
      const total = list.length || 1;
      const pColors = { Critical: '#dc2626', High: '#b45309', Medium: '#1847d4', Low: '#059669' };
      const catColors = { Road: '#f59e0b', Water: '#0ea5e9', Garbage: '#16a34a', Electricity: '#1847d4', Park: '#10b981', Traffic: '#8b5cf6' };
      document.getElementById('reports-grid').innerHTML = [
        { title: 'By Category', items: cats.map(c => ({ label: catIc[c] + ' ' + c, val: list.filter(x => x.category === c).length, color: catColors[c] || '#888' })) },
        { title: 'By Status', items: [{ label: 'Pending', val: list.filter(x => x.status === 'Pending').length, color: '#b45309' }, { label: 'In Progress', val: list.filter(x => x.status === 'In Progress').length, color: '#1847d4' }, { label: 'Resolved', val: list.filter(x => x.status === 'Resolved').length, color: '#059669' }] },
        { title: 'By Priority', items: pris.map(p => ({ label: p, val: list.filter(x => x.priority === p).length, color: pColors[p] || '#888' })) },
      ].map(sec => `
    <div class="card" style="margin-bottom:0"><div class="ch"><div class="ct">${sec.title}</div></div><div class="cb">
      ${sec.items.map(it => `<div class="pr-row">
        <div class="pr-hd"><span class="pr-lbl">${it.label}</span><span class="pr-val">${it.val}</span></div>
        <div class="pr-track"><div class="pr-fill" style="width:${Math.round(it.val / total * 100)}%;background:${it.color}"></div></div>
      </div>`).join('')}
    </div></div>`).join('');

      renderAdminChart(list);
    }

    let adminChartInst = null;
    function renderAdminChart(list) {
      if(adminChartInst) adminChartInst.destroy();
      const ctx = document.getElementById('adminChart').getContext('2d');
      const cats = ['Road', 'Water', 'Garbage', 'Electricity', 'Park', 'Traffic'];
      const data = cats.map(c => list.filter(x => x.category === c).length);
      adminChartInst = new Chart(ctx, {
        type: 'bar',
        data: {
          labels: cats,
          datasets: [{
            label: 'Complaints by Category',
            data: data,
            backgroundColor: '#0f766e',
            borderRadius: 6
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: { legend: { display: false } },
          scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
        }
      });
    }

    async function loadUsers() {
      try {
        const res = await fetch('php/get_users.php');
        const json = await res.json();
        if (!json.success) return;
        document.getElementById('u-count').textContent = json.users.length + ' users';
        const tb = document.getElementById('u-tbody');
        if (!json.users.length) { tb.innerHTML = '<tr><td colspan="7" style="text-align:center;padding:24px;color:var(--ink3)">No users yet</td></tr>'; return; }
        tb.innerHTML = json.users.map((u, i) => `<tr>
      <td>${i + 1}</td>
      <td style="font-weight:600">${esc(u.name)}</td>
      <td style="font-size: 16px">${esc(u.email)}</td>
      <td style="font-size: 16px">${u.phone || '—'}</td>
      <td style="font-size: 16px">${u.ward || '—'}</td>
      <td style="font-weight:700;color:var(--brand)">${u.complaint_count || 0}</td>
      <td style="font-size: 16px">${fmtDate(u.created_at)}</td>
    </tr>`).join('');
      } catch (e) { console.error(e); }
    }

    async function loadAdminFeedback() {
      try {
        const res = await fetch('php/get_feedback_all.php');
        const json = await res.json();
        if (!json.success) return;
        const list = json.feedback;
        document.getElementById('sb-feedback').textContent = list.length || 0;
        const avg = list.length ? (list.reduce((s, f) => s + parseInt(f.rating), 0) / list.length).toFixed(1) : '—';
        document.getElementById('fb-avg').textContent = list.length ? avg + ' ★' : '—';
        document.getElementById('fb-total-count').textContent = list.length;
        document.getElementById('fb-5star').textContent = list.filter(f => f.rating == 5).length;
        document.getElementById('fb-count-label').textContent = list.length + ' review' + (list.length !== 1 ? 's' : '');
        const tb = document.getElementById('fb-tbody');
        if (!list.length) { tb.innerHTML = '<tr><td colspan="5" style="text-align:center;padding:32px;color:var(--ink3)">No feedback yet</td></tr>'; return; }
        const stars = n => '⭐'.repeat(n) + '☆'.repeat(5 - n);
        tb.innerHTML = list.map(f => `<tr>
      <td style="font-weight:700;color:var(--brand)">#CPL-${String(f.complaint_id).padStart(4, '0')}</td>
      <td style="font-size: 15px">${esc(f.citizen_name || '—')}</td>
      <td><span style="font-size: 15px">${stars(parseInt(f.rating))}</span></td>
      <td style="font-size: 15px;color:var(--ink2)">${f.comment ? esc(f.comment) : '<span style="color:var(--ink3)">—</span>'}</td>
      <td style="font-size: 16px">${fmtDate(f.created_at)}</td>
    </tr>`).join('');
      } catch (e) { console.error(e); }
    }

    let allQueries = [];
    async function loadSupportQueries() {
      try {
        const res = await fetch('php/get_contact_queries.php');
        const json = await res.json();
        if (!json.success) return;
        allQueries = json.messages || [];
        const tb = document.getElementById('sq-tbody');
        document.getElementById('sq-count').textContent = allQueries.length + ' Queries';
        document.getElementById('sb-support').textContent = allQueries.filter(q => q.status !== 'Replied').length;
        if (!allQueries.length) { tb.innerHTML = '<tr><td colspan="5" style="text-align:center;padding:32px;color:var(--ink3)">No queries found.</td></tr>'; return; }
        tb.innerHTML = allQueries.map(q => `<tr>
      <td><div>${esc(q.name)}</div><div style="font-size: 15px;color:var(--ink3)">${esc(q.email)}</div></td>
      <td><div><strong>${esc(q.subject)}</strong></div><div style="font-size: 15px;color:var(--ink2)">${esc(q.message)}</div>
          ${q.reply_message ? `<div style="margin-top:8px;padding:8px;background:var(--paper);border:1px solid var(--border);border-radius:6px;font-size: 16px;color:var(--brand)"><strong style="color:var(--ink)">Reply:</strong> ${esc(q.reply_message)}</div>` : ''}
      </td>
      <td>${q.department ? `<span class="chip" style="font-size: 15px">${esc(q.department)}</span>` : '<span style="color:var(--ink3);font-size: 15px">—</span>'}</td>
      <td><span class="badge ${q.status === 'Replied' ? 'br' : 'bp'}">${q.status || 'Pending'}</span></td>
      <td><button class="btn btn-out btn-sm" onclick="openQueryModal(${q.id})">Manage</button></td>
    </tr>`).join('');
      } catch (e) { }
    }

    function openQueryModal(id) {
      const q = allQueries.find(x => x.id == id);
      if (!q) return;
      document.getElementById('qm-name').textContent = esc(q.name);
      document.getElementById('qm-msg').textContent = esc(q.message);
      document.getElementById('qma-id').value = id;
      document.getElementById('qmr-id').value = id;
      document.getElementById('qma-ward').value = q.department || '';
      document.getElementById('qmr-reply').value = '';
      document.getElementById('query-modal-overlay').style.display = 'flex';
    }
    function closeQueryModal() { document.getElementById('query-modal-overlay').style.display = 'none'; }

    document.getElementById('assign-query-form').addEventListener('submit', async function (e) {
      e.preventDefault();
      const fd = new FormData(this);
      const res = await fetch('php/reply_contact_query.php', { method: 'POST', body: fd });
      const json = await res.json();
      toast(json.success ? '✅ ' + json.message : '⚠️ ' + json.message);
      if (json.success) { closeQueryModal(); await loadSupportQueries(); }
    });

    document.getElementById('reply-query-form').addEventListener('submit', async function (e) {
      e.preventDefault();
      const fd = new FormData(this);
      const res = await fetch('php/reply_contact_query.php', { method: 'POST', body: fd });
      const json = await res.json();
      toast(json.success ? '✅ ' + json.message : '⚠️ ' + json.message);
      if (json.success) { closeQueryModal(); await loadSupportQueries(); }
    });

    function openModal(id) {
      const c = allData.complaints.find(x => x.id == id);
      if (!c) return;
      document.getElementById('m-id').textContent = 'CPL-' + String(id).padStart(4, '0');
      document.getElementById('m-cpl-id').value = id;
      document.getElementById('m-status').value = c.status;
      document.getElementById('m-ward').value = c.ward || '';
      document.getElementById('m-note').value = c.admin_note || '';

      const imgWrap = document.getElementById('m-img-wrap');
      if (c.image) {
        const imgSrc = c.image.startsWith('uploads/') ? c.image : 'uploads/' + c.image;
        document.getElementById('m-img').src = imgSrc;
        document.getElementById('m-img-link').href = imgSrc;
        imgWrap.style.display = 'block';
      } else {
        document.getElementById('m-img').src = '';
        document.getElementById('m-img-link').href = '#';
        imgWrap.style.display = 'none';
      }

      const ov = document.getElementById('modal-overlay');
      ov.style.display = 'flex';
    }
    function closeModal() { document.getElementById('modal-overlay').style.display = 'none'; }

    document.getElementById('update-form').addEventListener('submit', async function (e) {
      e.preventDefault();
      const fd = new FormData(this);
      const res = await fetch('php/update_status.php', { method: 'POST', body: fd });
      const json = await res.json();
      toast(json.success ? '✅ ' + json.message : '⚠️ ' + json.message);
      if (json.success) { closeModal(); await loadAll(); }
    });

    async function delComplaint(id) {
      if (!confirm('Delete complaint #CPL-' + String(id).padStart(4, '0') + '?\nThis cannot be undone.')) return;
      const fd = new FormData(); fd.append('id', id);
      const res = await fetch('php/delete_complaint.php', { method: 'POST', body: fd });
      const json = await res.json();
      toast(json.success ? '🗑 ' + json.message : '⚠️ ' + json.message);
      if (json.success) await loadAll();
    }

    async function quickAssign(id, dept) {
      if (!dept) return;
      const fd = new FormData(); fd.append('id', id); fd.append('status', 'In Progress'); fd.append('department', dept);
      const res = await fetch('php/update_status.php', { method: 'POST', body: fd });
      const json = await res.json();
      toast(json.success ? '✅ Assigned to ' + dept : '⚠️ ' + json.message);
      if (json.success) await loadAll();
    }

    async function approveComplaint(id) {
      const fd = new FormData(); fd.append('id', id); fd.append('status', 'In Progress');
      const res = await fetch('php/update_status.php', { method: 'POST', body: fd });
      const json = await res.json();
      toast(json.success ? '✅ Complaint approved!' : '⚠️ ' + json.message);
      if (json.success) await loadAll();
    }

    // ── ANNOUNCEMENTS (DB-driven) ──
    async function loadAnnouncements() {
      try {
        const res = await fetch('php/get_announcements.php');
        const json = await res.json();
        const list = json.success ? json.announcements : [];
        document.getElementById('ann-count').textContent = list.length + ' active';
        const el = document.getElementById('ann-list');
        if (!list.length) {
          el.innerHTML = '<div style="color:var(--ink3);font-size: 15px;text-align:center;padding:20px">No active announcements.</div>';
          return;
        }
        const typeMap = {
          success: { bg: 'var(--green-bg)', border: '#6ee7b7', ic: '✅', color: 'var(--green)', badge: 'br' },
          warning: { bg: 'var(--amber-bg)', border: '#fde68a', ic: '⚠️', color: 'var(--amber)', badge: 'bp' },
          info: { bg: 'var(--brand-soft)', border: 'var(--border2)', ic: 'ℹ️', color: 'var(--brand)', badge: 'bi' },
          alert: { bg: 'var(--red-bg)', border: '#fca5a5', ic: '🔴', color: 'var(--red)', badge: 'bc' },
        };
        el.innerHTML = list.map(a => {
          const t = typeMap[a.type] || typeMap.info;
          return `<div style="display:flex;gap:14px;align-items:flex-start;padding:16px;background:${t.bg};border-radius:12px;border:1.5px solid ${t.border}">
        <div style="font-size:22px">${t.ic}</div>
        <div style="flex:1">
          <div style="font-size: 15px;font-weight:700;color:${t.color}">${esc(a.title)}</div>
          <div style="font-size: 15px;color:var(--ink2);margin-top:4px">${esc(a.content)}</div>
          <div style="font-size: 15px;color:var(--ink3);margin-top:6px">${fmtDate(a.created_at)}</div>
        </div>
        <div style="display:flex;flex-direction:column;gap:6px;align-items:flex-end">
          <span class="badge ${t.badge}">${a.type}</span>
          <button onclick="deleteAnnouncement(${a.id})" style="background:none;border:none;cursor:pointer;font-size:16px;color:var(--ink3)" title="Remove">🗑</button>
        </div>
      </div>`;
        }).join('');
      } catch (e) { console.error(e); }
    }

    async function postAnnouncement() {
      const title = document.getElementById('ann-title').value.trim();
      const content = document.getElementById('ann-msg').value.trim();
      const type = document.getElementById('ann-type').value;
      const msgBox = document.getElementById('ann-post-msg');
      if (!title || !content) {
        msgBox.className = 'alert alert-danger'; msgBox.textContent = '⚠️ Please enter title and message.'; msgBox.style.display = 'flex'; return;
      }
      const fd = new FormData();
      fd.append('title', title); fd.append('content', content); fd.append('type', type);
      try {
        const res = await fetch('php/post_announcement.php', { method: 'POST', body: fd });
        const json = await res.json();
        if (json.success) {
          msgBox.className = 'alert alert-success'; msgBox.textContent = '✅ ' + json.message; msgBox.style.display = 'flex';
          document.getElementById('ann-title').value = '';
          document.getElementById('ann-msg').value = '';
          await loadAnnouncements();
          toast('📢 Announcement posted!');
        } else {
          msgBox.className = 'alert alert-danger'; msgBox.textContent = '⚠️ ' + json.message; msgBox.style.display = 'flex';
        }
      } catch (e) { toast('⚠️ Server error posting announcement.'); }
    }

    async function deleteAnnouncement(id) {
      if (!confirm('Remove this announcement?')) return;
      const fd = new FormData(); fd.append('id', id);
      const res = await fetch('php/delete_announcement.php', { method: 'POST', body: fd });
      const json = await res.json();
      toast(json.success ? '🗑 Announcement removed.' : '⚠️ ' + json.message);
      if (json.success) loadAnnouncements();
    }

    function switchPanel(id) {
      document.querySelectorAll('.panel').forEach(p => p.classList.remove('on'));
      document.querySelectorAll('.sb-item').forEach(b => b.classList.remove('on'));
      document.getElementById('panel-' + id).classList.add('on');
      document.querySelector('[data-panel="' + id + '"]')?.classList.add('on');
      if (id === 'announce') loadAnnouncements();
    }

    function catBg(cat) { return { Water: '#eff6ff', Road: '#fff3e8', Garbage: '#f0fdf4', Electricity: '#fffbeb', Park: '#f0fdf4', Traffic: '#f5f0ff' }[cat] || '#f4f6fa' }
    function bCls(s) { return s === 'Resolved' ? 'br' : s === 'In Progress' ? 'bi' : 'bp' }
    function pCls(p) { return p === 'Critical' || p === 'High' ? 'bc' : p === 'Medium' ? 'bp' : 'br' }
    function fmtDate(d) { if (!d) return '—'; return new Date(d).toLocaleDateString('en-IN', { day: '2-digit', month: 'short', year: 'numeric' }); }
    function esc(s) { return String(s || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;'); }
    function toast(msg) { const el = document.getElementById('toast'); document.getElementById('toast-msg').textContent = msg; el.classList.add('on'); clearTimeout(window._tt); window._tt = setTimeout(() => el.classList.remove('on'), 3200); }

    document.getElementById('modal-overlay').addEventListener('click', function (e) { if (e.target === this) closeModal(); });
    document.getElementById('query-modal-overlay').addEventListener('click', function (e) { if (e.target === this) closeQueryModal(); });
  </script>
</body>

</html>
