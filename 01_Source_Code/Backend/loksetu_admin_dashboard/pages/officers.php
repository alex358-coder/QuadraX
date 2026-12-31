<?php
declare(strict_types=1);
ini_set('display_errors', '0');
error_reporting(E_ALL);
require_once __DIR__ . '/../includes/auth_guard.php';
$officer = admin_require_login();
if (!admin_is_head($officer)) {
    header('Location: dashboard.php');
    exit;
}
$isHead = true;
header('Content-Type: text/html; charset=UTF-8');
$name = (string)($officer['name'] ?? 'Officer');
$initials = '';
foreach (array_slice(preg_split('/\s+/', trim($name)) ?: [], 0, 2) as $word) {
    $initials .= function_exists('mb_substr') ? (function_exists('mb_strtoupper') ? mb_strtoupper(mb_substr($word, 0, 1)) : strtoupper(mb_substr($word, 0, 1))) : strtoupper(substr($word, 0, 1));
}
$escape = static fn($v) => htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Loksetu · Officers</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Noto+Sans+Devanagari:wght@400;600;700&display=swap" rel="stylesheet">
<style>
:root{
  --navy:#0f2347; --ink:#33476a; --blue:#1560d4; --blue-soft:#eaf2ff;
  --muted:#64748b; --line:#d9e0ea; --bg:#f5f7fa;
  --teal:#08a99e; --green:#16a36a; --red:#e43d59;
}
*{box-sizing:border-box}
body{
  margin:0; background:var(--bg); color:var(--navy);
  font-family:Inter,'Noto Sans Devanagari',Arial,sans-serif;
  font-size:14px; line-height:1.5;
}
button,input,select{font:inherit}
a{color:inherit;text-decoration:none}
button,a,select{cursor:pointer}
.app{display:flex; min-height:100vh}

/* Sidebar */
.sidebar{
  width:240px; flex-shrink:0; background:#fff;
  border-right:1px solid var(--line);
  position:sticky; top:0; height:100vh;
  display:flex; flex-direction:column; overflow:auto;
}
.brand{
  display:flex; align-items:center; flex-direction:column;
  padding:0 0 8px; border-bottom:1px solid var(--line); text-align:center;
}
.brand img{width:200px; height:200px; object-fit:contain; margin:0}
.brand strong{font-size:22px; letter-spacing:2px; font-weight:800; line-height:1.2}
.brand small{color:var(--muted); font-size:11px; font-weight:600; letter-spacing:1.4px; text-transform:uppercase; margin-top:2px}

.nav{padding:12px 10px; display:flex; flex-direction:column; gap:2px}
.nav a{
  display:flex; align-items:center; gap:10px;
  padding:10px 12px; font-weight:600; color:var(--ink);
  border-left:3px solid transparent;
}
.nav a:hover{background:#f2f6fd; color:var(--blue)}
.nav a.active{background:var(--blue-soft); color:var(--blue); border-left-color:var(--blue)}
.nav img{width:18px; height:18px; object-fit:contain}
.nav .divider{border-top:1px solid var(--line); margin:8px 4px}

.side-bottom{
  margin-top:auto; padding:12px 14px 16px;
  border-top:1px solid var(--line);
  text-align:center; color:var(--muted); font-size:12px;
}
.side-bottom div{color:var(--navy); font-weight:700; font-size:13px}

/* Top bar */
.main{flex:1; min-width:0}
.top{
  display:flex; align-items:center; gap:16px;
  min-height:64px; padding:10px 24px;
  background:#fff; border-bottom:1px solid var(--line);
  position:sticky; top:0; z-index:3;
}
.top h1{font-size:18px; font-weight:800; margin:0; white-space:nowrap}
.spacer{flex:1}
.user{
  display:flex; align-items:center; gap:10px;
  font-weight:600; padding:5px 12px 5px 5px;
  border:1px solid var(--line); background:#fff; white-space:nowrap;
}
.avatar{
  display:grid; place-items:center; background:#1f5fc4; color:#fff;
  width:34px; height:34px; font-weight:700; font-size:13px;
}

.content{padding:20px 24px 32px; display:flex; flex-direction:column; gap:18px; max-width:1600px; margin:0 auto}

/* Buttons */
.btn{
  display:inline-flex; align-items:center; gap:8px;
  padding:8px 16px;
  background:var(--blue); border:1px solid var(--blue); color:#fff; font-weight:600;
  font-size:13px;
}
.btn:hover{background:#0f4fb4}
.btn--ghost{
  background:#fff; border:1px solid var(--line); color:var(--ink);
}
.btn--ghost:hover{background:#f2f6fd; color:var(--blue); border-color:#bcd5fa}
.btn:disabled{opacity:.55; cursor:not-allowed}

/* Controls bar */
.controls{
  display:flex; flex-wrap:wrap; align-items:center; gap:10px;
  background:#fff; border:1px solid var(--line); padding:12px 14px;
}
.controls .btn{margin-left:auto}

/* Summary cards */
.summary{display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:14px}
.stat{
  background:#fff; border:1px solid var(--line);
  min-height:96px; padding:16px;
  display:flex; align-items:center; gap:14px;
  border-left:4px solid var(--accent);
}
.stat-icon{
  width:46px; height:46px; display:grid; place-items:center;
  background:var(--wash); flex-shrink:0; font-size:20px;
}
.stat-label{font-size:12px; color:var(--muted); font-weight:600; text-transform:uppercase; letter-spacing:.6px}
.stat-value{font-size:28px; font-weight:800; line-height:1.2; font-variant-numeric:tabular-nums}

/* Panel + roster */
.panel{background:#fff; border:1px solid var(--line); min-width:0}
.list-head{
  padding:16px 18px; display:flex; align-items:center; justify-content:space-between;
  gap:12px; flex-wrap:wrap; border-bottom:1px solid var(--line);
}
.panel h2{font-size:15px; margin:0; font-weight:700}
.panel-note{font-size:12px; color:var(--muted); margin:3px 0 0}
.count-badge{
  padding:5px 11px; border:1px solid #c8dbf5; background:var(--blue-soft);
  color:var(--blue); font-size:11px; font-weight:700; white-space:nowrap;
}

.officer-list{display:flex; flex-direction:column}
.officer-item{
  display:grid; grid-template-columns:minmax(0,1fr) auto;
  gap:18px; align-items:center;
  padding:15px 18px; border-bottom:1px solid #edf1f7;
}
.officer-item:last-child{border-bottom:0}
.officer-item:hover{background:#f7faff}

.officer-main{display:flex; align-items:center; gap:14px; min-width:0}
.officer-avatar{
  width:46px; height:46px; flex:0 0 46px;
  display:grid; place-items:center;
  background:#e6f0ff; color:#175bb9;
  font-size:15px; font-weight:800; letter-spacing:.4px;
}
.officer-info{min-width:0}
.officer-name-row{display:flex; align-items:center; flex-wrap:wrap; gap:7px}
.officer-name{font-size:14px; font-weight:700; color:#1c304a; overflow-wrap:anywhere}
.role-badge{
  padding:3px 8px; border:1px solid #f0c58a; background:#fff1d9;
  color:#955c0c; font-size:10px; font-weight:700;
}
.officer-meta{
  margin-top:5px; display:flex; align-items:center; flex-wrap:wrap; gap:6px;
  color:var(--muted); font-size:12px; line-height:1.6;
}
.officer-meta .sep{color:#b5c0ce}

.officer-right{display:flex; align-items:center; gap:18px}
.workload{min-width:62px; text-align:center}
.workload-value{font-size:17px; font-weight:800; color:#1c304a; font-variant-numeric:tabular-nums}
.workload-value--green{color:#18734d}
.workload-value--blue{color:#175bb9}
.workload-label{margin-top:3px; font-size:10px; font-weight:600; color:var(--muted)}

.empty{text-align:center; padding:40px 20px; color:var(--muted)}
.empty-icon{
  width:54px; height:54px; margin:0 auto 12px;
  display:grid; place-items:center;
  background:var(--blue-soft); color:var(--blue); font-size:22px;
  border:1px solid #c8dbf5;
}
.empty-title{font-size:15px; font-weight:700; color:#1c304a}
.empty-hint{margin-top:6px; font-size:12px; color:var(--muted)}

/* Modal */
.modal-backdrop{
  position:fixed; inset:0; z-index:1000;
  background:rgba(15,35,71,.5);
  padding:20px; overflow-y:auto;
  display:none;
}
.modal-backdrop.is-open{display:grid; place-items:center}
.modal{
  width:min(100%,560px); max-height:calc(100vh - 40px);
  overflow-y:auto; background:#fff; border:1px solid var(--line);
}
.modal__head{
  padding:16px 20px; display:flex; justify-content:space-between; align-items:flex-start;
  gap:12px; border-bottom:1px solid var(--line);
}
.modal__title{margin:0; font-size:16px; font-weight:800}
.modal__subtitle{margin:4px 0 0; font-size:12px; color:var(--muted)}
.modal__close{
  width:32px; height:32px; display:grid; place-items:center;
  border:1px solid var(--line); background:#fff; color:var(--ink);
  font-size:18px; line-height:1;
}
.modal__close:hover{background:#f2f6fd; color:var(--blue)}
.modal__body{
  padding:18px 20px;
  display:grid; grid-template-columns:1fr 1fr; gap:14px;
}
.modal__body .field{min-width:0; margin:0}
.modal__body .field__label{
  display:block; margin-bottom:6px;
  font-size:11px; font-weight:700; color:var(--muted);
  text-transform:uppercase; letter-spacing:.6px;
}
.modal__body .input,
.modal__body .select{
  width:100%; min-height:40px;
  border:1px solid var(--line); background:#fff;
  padding:0 11px; color:var(--navy); font-weight:500; font-size:13px; outline:none;
}
.modal__body .input:focus,
.modal__body .select:focus{border-color:var(--blue)}
.modal__foot{
  padding:14px 20px; display:flex; justify-content:flex-end; align-items:center; gap:10px;
  border-top:1px solid var(--line); background:#fbfcfe;
}
#modalSave{min-width:135px}

/* Responsive */
@media(max-width:1250px){
  .sidebar{width:200px}
  .content{padding:16px}
  .top{padding:10px 16px}
  .brand img{width:150px; height:150px}
  .summary{gap:10px}
  .stat{padding:12px; gap:10px}
  .stat-icon{width:38px; height:38px; font-size:17px}
  .stat-value{font-size:24px}
}
@media(max-width:1000px){
  .top h1{font-size:16px}
  .officer-item{grid-template-columns:1fr; gap:14px}
  .officer-right{justify-content:flex-start; gap:24px; padding-left:60px; flex-wrap:wrap}
}
@media(max-width:700px){
  .app{display:block}
  .sidebar{position:static; width:100%; height:auto; border-right:0; border-bottom:1px solid var(--line)}
  .brand{flex-direction:row; justify-content:center; padding:10px; gap:10px; text-align:left}
  .brand img{width:60px; height:60px; margin:0}
  .brand strong{font-size:17px}
  .nav{flex-direction:row; overflow:auto; padding:6px; gap:2px}
  .nav a{white-space:nowrap; padding:8px 10px; font-size:12px}
  .nav img{width:15px; height:15px}
  .nav .divider,.side-bottom{display:none}
  .top{position:static; flex-wrap:wrap; padding:10px; gap:8px}
  .content{padding:12px; gap:12px}
  .controls{padding:10px}
  .controls .btn{width:100%; margin-left:0; justify-content:center}
  .summary{grid-template-columns:1fr; gap:10px}
  .list-head{padding:12px}
  .officer-item{padding:13px}
  .officer-right{padding-left:0; gap:16px; flex-wrap:wrap}
  .workload{min-width:52px}
  .workload-value{font-size:15px}
  .modal-backdrop{padding:12px}
  .modal__head,.modal__body,.modal__foot{padding-left:14px; padding-right:14px}
  .modal__body{grid-template-columns:1fr; gap:12px}
  .user{font-size:12px}
}
</style>
</head>
<body>
<div class="app">

<aside class="sidebar">
  <div class="brand">
    <img src="../assets/img/gov-emblem.png" alt="Government emblem">
    <strong>LOKSETU</strong>
    <small>Admin Panel</small>
  </div>
  <nav class="nav">
    <a href="dashboard.php"><img src="../assets/img/dashboard.svg" alt="">Dashboard</a>
    <a href="complaints.php"><img src="../assets/img/complaints.svg" alt="">Complaints</a>
    <a href="strict_action.php"><img src="../assets/img/strict.svg" alt="">Strict Action</a>
    <a href="escalated.php"><img src="../assets/img/escalations.svg" alt="">Escalations</a>
    <a class="active" href="officers.php"><img src="../assets/img/officers.svg" alt="">Officers</a>
    <div class="divider"></div>
    <a href="../logout.php"><img src="../assets/img/logout.svg" alt="">Log out</a>
  </nav>
  <div class="side-bottom">
    <div>Head Officer</div>
    Loksetu v1.0
  </div>
</aside>

<main class="main">
  <header class="top">
    <h1>Officers</h1>
    <div class="spacer"></div>
    <button class="btn" id="btnNewOfficer" type="button">+ New Officer</button>
    <div class="user">
      <span class="avatar"><?= $escape($initials ?: 'H') ?></span>
      <span><?= $escape($name) ?></span>
    </div>
  </header>

  <div class="content">

    <section class="controls">
      <span style="font-weight:700;font-size:11px;text-transform:uppercase;letter-spacing:.8px;color:var(--muted)">Officer management</span>
      <button class="btn" id="btnNewOfficer2" type="button">+ Add New Officer</button>
    </section>

    <section class="summary">
      <div class="stat" style="--wash:#e0edff;--accent:#1560d4">
        <div class="stat-icon">♙</div>
        <div><div class="stat-label">Total Officers</div><div class="stat-value" id="totalOfficers">—</div></div>
      </div>
      <div class="stat" style="--wash:#dff4e5;--accent:#16a36a">
        <div class="stat-icon">✓</div>
        <div><div class="stat-label">Active Officers</div><div class="stat-value" id="activeOfficers">—</div></div>
      </div>
      <div class="stat" style="--wash:#fff1d9;--accent:#e09a1e">
        <div class="stat-icon">◷</div>
        <div><div class="stat-label">Open Complaints</div><div class="stat-value" id="totalOpen">—</div></div>
      </div>
    </section>

    <!-- Department summary -->
    <section class="panel">
      <div class="list-head">
        <div>
          <h2>Department Complaint Summary</h2>
          <p class="panel-note">Live counts from complaints.status by department</p>
        </div>
      </div>
      <div class="officer-list" id="deptList">
        <div class="empty">
          <div class="empty-title">Loading departments…</div>
        </div>
      </div>
    </section>

    <!-- Officer Roster — no Active/Deactivate/Select column -->
    <section class="panel">
      <div class="list-head">
        <div>
          <h2>Officer Roster</h2>
          <p class="panel-note">Registered officers and department complaint workload</p>
        </div>
        <span class="count-badge" id="rosterCount">Loading…</span>
      </div>
      <div class="officer-list" id="officerList">
        <div class="empty">
          <div class="empty-icon">♙</div>
          <div class="empty-title">Loading officers…</div>
          <div class="empty-hint">Please wait while we retrieve officer records.</div>
        </div>
      </div>
    </section>

  </div>
</main>
</div>

<!-- Modal -->
<div class="modal-backdrop" id="officerModal">
  <div class="modal">
    <div class="modal__head">
      <div>
        <h3 class="modal__title">Create New Officer</h3>
        <p class="modal__subtitle">Add a new officer to the Loksetu administration system.</p>
      </div>
      <button class="modal__close" id="modalClose" type="button">×</button>
    </div>

    <div class="modal__body">
      <div class="field">
        <label class="field__label">Full name</label>
        <input class="input" id="fName" placeholder="e.g. Anil Sharma">
      </div>
      <div class="field">
        <label class="field__label">Mobile number</label>
        <input class="input" id="fMobile" maxlength="10" inputmode="numeric" placeholder="10-digit mobile">
      </div>
      <div class="field">
        <label class="field__label">Password</label>
        <input class="input" id="fPassword" type="password" placeholder="Temporary password">
      </div>
      <div class="field">
        <label class="field__label">Designation</label>
        <input class="input" id="fDesignation" placeholder="e.g. Junior Engineer">
      </div>
      <div class="field">
        <label class="field__label">Department</label>
        <select class="select" id="fDepartment"></select>
      </div>
      <div class="field">
        <label class="field__label">Role</label>
        <select class="select" id="fRole">
          <option value="department">Department Officer</option>
          <option value="head">Head Officer</option>
        </select>
      </div>
      <div class="field">
        <label class="field__label">District</label>
        <input class="input" id="fDistrict" placeholder="e.g. Nanded">
      </div>
      <div class="field">
        <label class="field__label">Taluka</label>
        <input class="input" id="fTaluka" placeholder="e.g. Nanded">
      </div>
    </div>

    <div class="modal__foot">
      <button class="btn btn--ghost" id="modalCancel" type="button">Cancel</button>
      <button class="btn" id="modalSave" type="button">Create Officer</button>
    </div>
  </div>
</div>

<script>window.__LOKSETU_ROLE__ = 'head';</script>
<script src="../assets/js/api.js"></script>

<script>
(function () {
  let departments = [];

  function esc(s) {
    return String(s == null ? '' : s).replace(/[&<>"']/g, ch => ({
      '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'
    }[ch]));
  }

  async function load() {
    const container = document.getElementById('officerList');
    container.innerHTML = '<div class="empty"><div class="empty-title">Loading officers…</div></div>';

    try {
      const res = await api.get('api/officers_list.php');
      if (!res || !res.success) throw new Error('Bad response');

      departments = res.data.departments || [];
      fillDepartmentSelect();

      const officers = res.data.officers || [];
      updateSummary(officers);
      renderDepartments(departments);
      render(officers);
    } catch (e) {
      container.innerHTML =
        '<div class="empty"><div class="empty-title">Could not load officers</div>'+
        '<div class="empty-hint">'+esc(e.message || 'Please try again.')+'</div></div>';
      document.getElementById('rosterCount').textContent = 'Unavailable';
      document.getElementById('totalOfficers').textContent = '—';
      document.getElementById('activeOfficers').textContent = '—';
      document.getElementById('totalOpen').textContent = '—';
    }
  }

  function updateSummary(items) {
    const active = items.filter(o => Number(o.is_active) === 1 || o.is_active === true).length;
    const open = items.reduce((sum, o) => sum + (Number(o.open_count) || 0), 0);
    document.getElementById('totalOfficers').textContent = items.length;
    document.getElementById('activeOfficers').textContent = active;
    document.getElementById('totalOpen').textContent = open;
    document.getElementById('rosterCount').textContent =
      items.length + (items.length === 1 ? ' Officer' : ' Officers');
  }

  function fillDepartmentSelect() {
    const sel = document.getElementById('fDepartment');
    sel.innerHTML = departments.map(d =>
      '<option value="'+d.id+'">'+esc(d.name_en)+'</option>'
    ).join('');
  }

  /* Department-level Open / In progress / Resolved */
  function renderDepartments(depts) {
    const el = document.getElementById('deptList');
    if (!el) return;
    if (!depts.length) {
      el.innerHTML = '<div class="empty"><div class="empty-title">No departments</div></div>';
      return;
    }
    el.innerHTML = depts.map(d =>
      '<div class="officer-item">'+
        '<div class="officer-main">'+
          '<div class="officer-avatar">'+esc((d.name_en||'D').slice(0,2).toUpperCase())+'</div>'+
          '<div class="officer-info">'+
            '<div class="officer-name-row"><span class="officer-name">'+esc(d.name_en)+'</span></div>'+
            '<div class="officer-meta">'+
              '<span>'+(d.officer_count||0)+' active officer'+((d.officer_count||0)===1?'':'s')+'</span>'+
              '<span class="sep">•</span>'+
              '<span>Total: '+(d.total_count||0)+'</span>'+
            '</div>'+
          '</div>'+
        '</div>'+
        '<div class="officer-right">'+
          '<div class="workload"><div class="workload-value">'+(d.open_count||0)+'</div><div class="workload-label">Open</div></div>'+
          '<div class="workload"><div class="workload-value workload-value--blue">'+(d.in_progress_count||0)+'</div><div class="workload-label">In progress</div></div>'+
          '<div class="workload"><div class="workload-value workload-value--green">'+(d.resolved_count||0)+'</div><div class="workload-label">Resolved</div></div>'+
        '</div>'+
      '</div>'
    ).join('');
  }

  /* Officer rows — NO active/deactive badge, NO select dropdown, ONLY counts */
  function render(items) {
    const container = document.getElementById('officerList');

    if (!items.length) {
      container.innerHTML =
        '<div class="empty"><div class="empty-icon">♙</div>'+
        '<div class="empty-title">No officers yet</div>'+
        '<div class="empty-hint">Create your first officer account to get started.</div></div>';
      return;
    }

    container.innerHTML = items.map(o => {
      const initials = esc(
        String(o.full_name || 'O').trim().split(/\s+/).map(w => w[0]).slice(0, 2).join('').toUpperCase()
      );

      return '<div class="officer-item">'+
        '<div class="officer-main">'+
          '<div class="officer-avatar">'+initials+'</div>'+
          '<div class="officer-info">'+
            '<div class="officer-name-row">'+
              '<span class="officer-name">'+esc(o.full_name)+'</span>'+
              (o.role === 'head' ? '<span class="role-badge">Head Officer</span>' : '')+
            '</div>'+
            '<div class="officer-meta">'+
              '<span>'+esc(o.designation || 'Officer')+'</span>'+
              '<span class="sep">•</span>'+
              '<span>'+esc(o.department_name || '—')+'</span>'+
              '<span class="sep">•</span>'+
              '<span>+91 '+esc(o.mobile_number)+'</span>'+
            '</div>'+
          '</div>'+
        '</div>'+
        '<div class="officer-right">'+
          '<div class="workload"><div class="workload-value">'+(Number(o.open_count)||0)+'</div>'+
            '<div class="workload-label">Open</div></div>'+
          '<div class="workload"><div class="workload-value workload-value--blue">'+(Number(o.in_progress_count)||0)+'</div>'+
            '<div class="workload-label">In progress</div></div>'+
          '<div class="workload"><div class="workload-value workload-value--green">'+(Number(o.resolved_count)||0)+'</div>'+
            '<div class="workload-label">Resolved</div></div>'+
        '</div>'+
      '</div>';
    }).join('');
  }

  function openModal() {
    document.getElementById('officerModal').classList.add('is-open');
    document.getElementById('fName').focus();
  }
  function closeModal() {
    document.getElementById('officerModal').classList.remove('is-open');
    ['fName','fMobile','fPassword','fDesignation','fDistrict','fTaluka']
      .forEach(id => document.getElementById(id).value = '');
  }

  document.getElementById('btnNewOfficer').addEventListener('click', openModal);
  document.getElementById('btnNewOfficer2').addEventListener('click', openModal);
  document.getElementById('modalClose').addEventListener('click', closeModal);
  document.getElementById('modalCancel').addEventListener('click', closeModal);
  document.getElementById('officerModal').addEventListener('click', e => {
    if (e.target.id === 'officerModal') closeModal();
  });
  document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });

  document.getElementById('modalSave').addEventListener('click', async () => {
    const payload = {
      action: 'create',
      full_name: document.getElementById('fName').value.trim(),
      mobile_number: document.getElementById('fMobile').value.trim(),
      password: document.getElementById('fPassword').value,
      designation: document.getElementById('fDesignation').value.trim(),
      department_id: parseInt(document.getElementById('fDepartment').value, 10),
      role: document.getElementById('fRole').value,
      district: document.getElementById('fDistrict').value.trim(),
      taluka: document.getElementById('fTaluka').value.trim(),
    };
    if (!payload.full_name || !payload.mobile_number || !payload.password || !payload.department_id) {
      api.toast('Fill all required fields', 'error');
      return;
    }
    const saveButton = document.getElementById('modalSave');
    saveButton.disabled = true;
    try {
      const res = await api.post('api/officers_list.php', payload);
      if (res && res.success) {
        api.toast('Officer created', 'success');
        closeModal();
        load();
      }
    } catch (e) {
      api.toast(e.message || 'Could not create officer', 'error');
    } finally {
      saveButton.disabled = false;
    }
  });

  load();
})();
</script>
</body>
</html>