<?php
require_once 'php/config.php';
requireCorporator();
$wardName = htmlspecialchars($_SESSION['user_ward']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/><meta name="viewport" content="width=device-width,initial-scale=1"/>
<title>Corporator Panel – CivicFix</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Fraunces:wght@700;900&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="assets/css/style.css"/>
<style>
  .app-layout { grid-template-columns: 256px 1fr; }
</style>
</head>
<body>
<nav class="nav">
  <a class="logo" href="index.php"><div class="logo-mark">🏛</div><div class="logo-text">Civic<span>Fix</span></div></a>
  <div class="nav-end">
    <span class="chip" style="background:#dbeafe;color:#1d4ed8;border-color:#bfdbfe">🏛 <?= $wardName ?></span>
    <a href="php/logout.php" class="btn btn-out btn-sm">Logout</a>
  </div>
</nav>

<div class="app-layout">
  <!-- ── SIDEBAR ── -->
  <aside class="sidebar admin-sidebar" style="background:linear-gradient(180deg,#1e1b4b,#312e81)">
    <div style="padding:20px 18px 16px;border-bottom:1px solid rgba(255,255,255,.08);margin-bottom:8px">
      <div style="display:flex;align-items:center;gap:12px">
        <div class="sb-avatar" style="width:44px;height:44px;font-size:15px;border-radius:12px;background:linear-gradient(135deg,#6366f1,#4338ca)">🏛</div>
        <div>
          <div class="sb-uname" style="font-size: 16px"><?= $wardName ?></div>
          <div class="sb-urole">🏛 Corporator</div>
        </div>
      </div>
    </div>

    <div class="sb-section">
      <div class="sb-lbl">Menu</div>
      <button class="sb-item on" data-panel="dash"       onclick="switchPanel('dash')">       <span class="sb-ic">📊</span>Dashboard</button>
      <button class="sb-item"    data-panel="complaints" onclick="switchPanel('complaints')"> <span class="sb-ic">📋</span>Assigned Tasks<span class="sb-badge" id="sb-total">—</span></button>
      <button class="sb-item"    data-panel="pending"    onclick="switchPanel('pending')">    <span class="sb-ic">⏳</span>Pending<span class="sb-badge warn" id="sb-pending">—</span></button>
      <button class="sb-item"    data-panel="support"    onclick="switchPanel('support')">    <span class="sb-ic">💬</span>Support Queries<span class="sb-badge" id="sb-support">—</span></button>
    </div>

    <div class="sb-section" style="margin-top:8px">
      <div class="sb-lbl">System</div>
      <a class="sb-item" href="php/logout.php"><span class="sb-ic">🚪</span>Logout</a>
    </div>
  </aside>

  <main class="app-main">
    <!-- ── DASHBOARD ── -->
    <div class="panel on" id="panel-dash">
      <div class="ph"><div><div class="ph-title"><?= $wardName ?> Dashboard</div><div class="ph-sub">Live Overview of reported tasks in your ward</div></div>
        <div style="display:flex;gap:8px">
          <button class="btn btn-fill btn-sm" onclick="loadAll()">🔄 Refresh</button>
        </div>
      </div>
      <div class="stat-grid">
        <div class="sc"><div class="sc-top"><div class="sc-icon" style="background:#ede9fe">📋</div></div><div class="sc-val" id="ds-total">—</div><div class="sc-lbl">Total Assigned</div></div>
        <div class="sc"><div class="sc-top"><div class="sc-icon" style="background:#fff8e1">⏳</div></div><div class="sc-val" id="ds-pending" style="color:var(--amber)">—</div><div class="sc-lbl">Pending</div></div>
        <div class="sc"><div class="sc-top"><div class="sc-icon" style="background:#dbeafe">🔄</div></div><div class="sc-val" id="ds-inprogress" style="color:#1d4ed8">—</div><div class="sc-lbl">In Progress</div></div>
        <div class="sc"><div class="sc-top"><div class="sc-icon" style="background:#ecfdf5">✅</div></div><div class="sc-val" id="ds-resolved" style="color:var(--green)">—</div><div class="sc-lbl">Resolved</div></div>
      </div>
    </div>

    <!-- ── ALL COMPLAINTS ── -->
    <div class="panel" id="panel-complaints">
      <div class="ph"><div><div class="ph-title">Ward Tasks</div><div class="ph-sub">All complaints reported in your ward</div></div></div>
      <div class="card" style="margin-bottom:16px"><div class="cb" style="padding:14px 16px">
        <div class="filter-bar">
          <div style="flex:2;position:relative"><span style="position:absolute;left:12px;top:50%;transform:translateY(-50%);font-size: 16px">🔍</span><input class="fi" id="a-search" placeholder="Search title, ward…" oninput="filterComplaints()" style="padding-left:38px"/></div>
          <select class="fs" id="a-st" onchange="filterComplaints()" style="width:auto"><option value="">All Statuses</option><option>Pending</option><option>In Progress</option><option>Resolved</option></select>
          <select class="fs" id="a-pr" onchange="filterComplaints()" style="width:auto"><option value="">All Priorities</option><option>Critical</option><option>High</option><option>Medium</option><option>Low</option></select>
        </div>
      </div></div>
      <div class="card"><div class="ch"><div class="ct" id="a-count">Complaints</div></div>
        <div class="tw"><table>
          <thead><tr><th style="width:110px">ID</th><th style="width:100px">Category</th><th>Title</th><th style="width:80px">Image</th><th style="width:110px">Ward</th><th style="width:90px">Date</th><th style="width:80px">Priority</th><th style="width:105px">Status</th><th style="width:100px">Actions</th></tr></thead>
          <tbody id="a-tbody"></tbody>
        </table></div>
      </div>
    </div>

    <!-- ── PENDING ── -->
    <div class="panel" id="panel-pending">
      <div class="ph"><div><div class="ph-title">Pending Complaints</div><div class="ph-sub">Tasks waiting for your review</div></div></div>
      <div class="card"><div class="ch"><div class="ct">Requires Action</div><span class="badge bc" id="pend-count">—</span></div>
        <div class="tw"><table>
          <thead><tr><th style="width:110px">ID</th><th style="width:100px">Category</th><th>Title</th><th style="width:80px">Image</th><th style="width:110px">Ward</th><th style="width:80px">Priority</th><th style="width:105px">Action</th></tr></thead>
          <tbody id="p-tbody"></tbody>
        </table></div>
      </div>
    </div>

    <!-- ── SUPPORT QUERIES ── -->
    <div class="panel" id="panel-support">
      <div class="ph"><div><div class="ph-title">Support Queries</div><div class="ph-sub">Citizen queries assigned to your ward</div></div></div>
      <div class="card"><div class="ch"><div class="ct" id="sq-count">Queries</div></div>
        <div class="tw"><table>
          <thead><tr><th style="width:130px">Citizen</th><th>Subject & Message</th><th style="width:105px">Status</th><th style="width:100px">Action</th></tr></thead>
          <tbody id="sq-tbody"></tbody>
        </table></div>
      </div>
    </div>

  </main>
</div>

<!-- UPDATE MODAL -->
<div id="modal-overlay" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:500;align-items:center;justify-content:center">
  <div style="background:var(--paper);border-radius:18px;padding:28px 32px;width:100%;max-width:480px;box-shadow:var(--shadow-md)">
    <div style="font-family:'Fraunces',serif;font-size:18px;font-weight:800;margin-bottom:20px;color:var(--ink)">Update Complaint #<span id="m-id"></span></div>
    <form id="update-form">
      <input type="hidden" id="m-cpl-id" name="id"/>
      <div class="fg"><label class="fl">New Status</label>
        <select class="fs" name="status" id="m-status">
          <option>Pending</option><option>In Progress</option><option>Resolved</option>
        </select>
      </div>
      <div id="m-img-wrap" style="display:none;margin-bottom:16px;text-align:center">
        <label class="fl" style="text-align:left">Attached Evidence</label>
        <a id="m-img-link" href="#" target="_blank">
          <img id="m-img" src="" style="max-width:100%;max-height:200px;border-radius:12px;border:1px solid var(--border)" />
        </a>
      </div>
      <div class="fg"><label class="fl">Note (visible to citizen)</label><textarea class="ft" name="admin_note" id="m-note" placeholder="Add a status note…" style="min-height:70px"></textarea></div>
      <div style="display:flex;gap:10px">
        <button type="submit" class="btn btn-fill" style="flex:1">Save Changes</button>
        <button type="button" class="btn btn-out" onclick="closeModal()" style="flex:1">Cancel</button>
      </div>
    </form>
  </div>
</div>

<!-- REPLY MODAL -->
<div id="reply-modal-overlay" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:500;align-items:center;justify-content:center">
  <div style="background:var(--paper);border-radius:18px;padding:28px 32px;width:100%;max-width:480px;box-shadow:var(--shadow-md)">
    <div style="font-family:'Fraunces',serif;font-size:18px;font-weight:800;margin-bottom:10px;color:var(--ink)">Reply to Query</div>
    <div style="font-size: 15px;color:var(--ink2);margin-bottom:16px"><strong id="rq-name"></strong>: <span id="rq-msg"></span></div>
    <form id="reply-form">
      <input type="hidden" id="rq-id" name="id"/>
      <input type="hidden" name="action" value="reply"/>
      <div class="fg"><label class="fl">Your Reply</label><textarea class="ft" name="reply_message" id="rq-reply" placeholder="Type your reply here…" style="min-height:100px" required></textarea></div>
      <div style="display:flex;gap:10px">
        <button type="submit" class="btn btn-fill" style="flex:1">Send Reply</button>
        <button type="button" class="btn btn-out" onclick="closeReplyModal()" style="flex:1">Cancel</button>
      </div>
    </form>
  </div>
</div>

<div class="toast" id="toast"><span id="toast-msg"></span></div>
<script src="assets/js/main.js"></script>
<script>
const catIc={Road:'🛣',Water:'💧',Garbage:'🗑',Electricity:'⚡',Park:'🌳',Traffic:'🚦',Other:'📋'};
let allData={complaints:[],stats:{}};

loadAll();

async function loadAll(){
  try {
    const res  = await fetch('php/get_complaints.php');
    const json = await res.json();
    if(!json.success) return;
    allData = json;
    const s = json.stats;
    document.getElementById('ds-total').textContent      = s.total      || 0;
    document.getElementById('ds-pending').textContent    = s.pending    || 0;
    document.getElementById('ds-inprogress').textContent = s.inprogress || 0;
    document.getElementById('ds-resolved').textContent   = s.resolved   || 0;
    document.getElementById('sb-total').textContent   = s.total   || 0;
    document.getElementById('sb-pending').textContent = s.pending || 0;

    filterComplaints();
    renderPending(json.complaints.filter(c=>c.status==='Pending'));
    loadSupportQueries();
  } catch(e){ console.error(e); }
}

function filterComplaints(){
  const q  = (document.getElementById('a-search')||{value:''}).value.toLowerCase();
  const st = (document.getElementById('a-st')||{value:''}).value;
  const pr = (document.getElementById('a-pr')||{value:''}).value;
  const list = allData.complaints.filter(c=>
    (!q||(c.title||'').toLowerCase().includes(q)||(c.ward||'').toLowerCase().includes(q)) &&
    (!st||c.status===st) && (!pr||c.priority===pr));
  document.getElementById('a-count').textContent = list.length+' complaint'+(list.length!==1?'s':'');
  const tb=document.getElementById('a-tbody');
  if(!list.length){ tb.innerHTML='<tr><td colspan="8" style="text-align:center;padding:32px;color:var(--ink3)">No complaints assigned</td></tr>'; return; }
  tb.innerHTML=list.map(c=>`<tr>
    <td style="font-weight:700;color:var(--brand)">#CPL-${String(c.id).padStart(4,'0')}</td>
    <td>${catIc[c.category]||'📋'} ${c.category}</td>
    <td title="${esc(c.description||'')}">${esc(c.title)}</td>
    <td>${c.image ? `<a href="${c.image.startsWith('uploads/') ? c.image : 'uploads/'+c.image}" target="_blank"><img src="${c.image.startsWith('uploads/') ? c.image : 'uploads/'+c.image}" style="max-height:36px;border-radius:4px;border:1px solid var(--border)" /></a>` : '<span style="color:var(--ink3);font-size: 16px">—</span>'}</td>
    <td>${c.ward||'—'}</td>
    <td>${fmtDate(c.created_at)}</td>
    <td><span class="badge ${pCls(c.priority)}">${c.priority}</span></td>
    <td><span class="badge ${bCls(c.status)}">${c.status}</span></td>
    <td><button class="btn btn-out btn-sm" onclick="openModal(${c.id})">Update</button></td>
  </tr>`).join('');
}

function renderPending(list){
  document.getElementById('pend-count').textContent = list.length+' pending';
  const tb=document.getElementById('p-tbody');
  if(!list.length){ tb.innerHTML='<tr><td colspan="6" style="text-align:center;padding:32px;color:var(--ink3)">No pending complaints 🎉</td></tr>'; return; }
  tb.innerHTML=list.map(c=>`<tr>
    <td style="font-weight:700;color:var(--brand)">#CPL-${String(c.id).padStart(4,'0')}</td>
    <td>${catIc[c.category]||'📋'} ${c.category}</td>
    <td>${esc(c.title)}</td>
    <td>${c.image ? `<a href="${c.image.startsWith('uploads/') ? c.image : 'uploads/'+c.image}" target="_blank"><img src="${c.image.startsWith('uploads/') ? c.image : 'uploads/'+c.image}" style="max-height:36px;border-radius:4px;border:1px solid var(--border)" /></a>` : '<span style="color:var(--ink3);font-size: 16px">—</span>'}</td>
    <td>${c.ward||'—'}</td>
    <td><span class="badge ${pCls(c.priority)}">${c.priority}</span></td>
    <td><button class="btn btn-fill btn-sm" onclick="approveComplaint(${c.id})">Start Work →</button></td>
  </tr>`).join('');
}

let allQueries=[];
async function loadSupportQueries(){
  try {
    const res = await fetch('php/get_contact_queries.php');
    const json = await res.json();
    if(!json.success) return;
    allQueries = json.messages || [];
    const tb = document.getElementById('sq-tbody');
    document.getElementById('sq-count').textContent = allQueries.length + ' Queries';
    document.getElementById('sb-support').textContent = allQueries.filter(q=>q.status!=='Replied').length;
    if(!allQueries.length){ tb.innerHTML='<tr><td colspan="4" style="text-align:center;padding:32px;color:var(--ink3)">No support queries assigned.</td></tr>'; return; }
    tb.innerHTML=allQueries.map(q=>`<tr>
      <td><div>${esc(q.name)}</div><div style="font-size: 15px;color:var(--ink3)">${esc(q.email)}</div></td>
      <td><div><strong>${esc(q.subject)}</strong></div><div style="font-size: 15px;color:var(--ink2)">${esc(q.message)}</div>
          ${q.reply_message ? `<div style="margin-top:8px;padding:8px;background:var(--paper);border:1px solid var(--border);border-radius:6px;font-size: 16px;color:var(--brand)"><strong style="color:var(--ink)">Reply:</strong> ${esc(q.reply_message)}</div>` : ''}
      </td>
      <td><span class="badge ${q.status==='Replied'?'br':'bp'}">${q.status||'Pending'}</span></td>
      <td>${q.status!=='Replied' ? `<button class="btn btn-out btn-sm" onclick="openReplyModal(${q.id})">Reply</button>` : '—'}</td>
    </tr>`).join('');
  } catch(e){console.error(e);}
}

function openModal(id){
  const c=allData.complaints.find(x=>x.id==id);
  if(!c) return;
  document.getElementById('m-id').textContent='CPL-'+String(id).padStart(4,'0');
  document.getElementById('m-cpl-id').value=id;
  document.getElementById('m-status').value=c.status;
  document.getElementById('m-note').value=c.admin_note||'';
  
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
  
  document.getElementById('modal-overlay').style.display='flex';
}
function closeModal(){ document.getElementById('modal-overlay').style.display='none'; }

document.getElementById('update-form').addEventListener('submit', async function(e){
  e.preventDefault();
  const fd=new FormData(this);
  const res=await fetch('php/update_status.php',{method:'POST',body:fd});
  const json=await res.json();
  toast(json.success?'✅ '+json.message:'⚠️ '+json.message);
  if(json.success){ closeModal(); await loadAll(); }
});

async function approveComplaint(id){
  const fd=new FormData(); fd.append('id',id); fd.append('status','In Progress');
  const res=await fetch('php/update_status.php',{method:'POST',body:fd});
  const json=await res.json();
  toast(json.success?'✅ Status updated to In Progress!':'⚠️ '+json.message);
  if(json.success) await loadAll();
}

function openReplyModal(id){
  const q=allQueries.find(x=>x.id==id);
  if(!q) return;
  document.getElementById('rq-name').textContent = esc(q.name);
  document.getElementById('rq-msg').textContent = esc(q.message);
  document.getElementById('rq-id').value = id;
  document.getElementById('rq-reply').value = '';
  document.getElementById('reply-modal-overlay').style.display='flex';
}
function closeReplyModal(){ document.getElementById('reply-modal-overlay').style.display='none'; }

document.getElementById('reply-form').addEventListener('submit', async function(e){
  e.preventDefault();
  const fd=new FormData(this);
  const res=await fetch('php/reply_contact_query.php',{method:'POST',body:fd});
  const json=await res.json();
  toast(json.success?'✅ '+json.message:'⚠️ '+json.message);
  if(json.success){ closeReplyModal(); await loadSupportQueries(); }
});

function switchPanel(id){
  document.querySelectorAll('.panel').forEach(p=>p.classList.remove('on'));
  document.querySelectorAll('.sb-item').forEach(b=>b.classList.remove('on'));
  document.getElementById('panel-'+id).classList.add('on');
  document.querySelector('[data-panel="'+id+'"]')?.classList.add('on');
}
function bCls(s){return s==='Resolved'?'br':s==='In Progress'?'bi':'bp'}
function pCls(p){return p==='Critical'||p==='High'?'bc':p==='Medium'?'bp':'br'}
function fmtDate(d){if(!d)return'—';return new Date(d).toLocaleDateString('en-IN',{day:'2-digit',month:'short',year:'numeric'});}
function esc(s){return String(s||'').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');}
function toast(msg){const el=document.getElementById('toast');document.getElementById('toast-msg').textContent=msg;el.classList.add('on');clearTimeout(window._tt);window._tt=setTimeout(()=>el.classList.remove('on'),3200);}
document.getElementById('modal-overlay').addEventListener('click',function(e){ if(e.target===this) closeModal(); });
document.getElementById('reply-modal-overlay').addEventListener('click',function(e){ if(e.target===this) closeReplyModal(); });
</script>
</body>
</html>

