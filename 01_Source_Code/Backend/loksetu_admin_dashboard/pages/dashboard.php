<?php
declare(strict_types=1);
ini_set('display_errors', '0');
error_reporting(E_ALL);
require_once __DIR__ . '/../includes/auth_guard.php';
$officer = admin_require_login();
$isHead = admin_is_head($officer);
header('Content-Type: text/html; charset=UTF-8');
$name = (string)($officer['name'] ?? 'Officer');
$initials = '';
foreach (array_slice(preg_split('/\s+/', trim($name)) ?: [], 0, 2) as $word) {
    $initials .= function_exists('mb_substr') ? (function_exists('mb_strtoupper') ? mb_strtoupper(mb_substr($word, 0, 1)) : strtoupper(mb_substr($word, 0, 1))) : strtoupper(substr($word, 0, 1));
}
$selectedDept = $isHead ? (int)($_SESSION['selected_dept_id'] ?? 0) : (int)($_SESSION['officer_dept_id'] ?? 0);
$escape = static fn($v) => htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Loksetu · Officer Dashboard</title>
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
button,input,select,textarea{font:inherit}
a{color:inherit;text-decoration:none}
button,a,select{cursor:pointer}

.app{display:flex; min-height:100vh}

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
.brand img{width:200px; height:200px; object-fit:contain; margin:0; display:block}
.brand strong{font-size:22px; letter-spacing:2px; font-weight:800; line-height:1.1; margin-top:-6px}
.brand small{color:var(--muted); font-size:11px; font-weight:600; letter-spacing:1.4px; text-transform:uppercase; margin-top:0; line-height:1.2}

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

.main{flex:1; min-width:0}
.top{
  display:flex; align-items:center; gap:16px;
  min-height:64px; padding:10px 24px;
  background:#fff; border-bottom:1px solid var(--line);
  position:sticky; top:0; z-index:3;
}
.top h1{font-size:18px; font-weight:800; margin:0; white-space:nowrap}
.spacer{flex:1}
.search{
  display:flex; align-items:center; gap:8px;
  border:1px solid var(--line); padding:8px 12px;
  width:min(340px,32vw); background:#fff;
}
.search:focus-within{border-color:var(--blue)}
.search svg{width:16px; height:16px; flex-shrink:0; color:var(--muted)}
.search input{border:0; outline:0; background:transparent; width:100%; min-width:0; color:var(--navy)}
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

.controls{
  display:flex; flex-wrap:wrap; align-items:center; gap:10px;
  background:#fff; border:1px solid var(--line); padding:12px 14px;
}
.controls label{
  font-weight:700; font-size:11px; text-transform:uppercase;
  letter-spacing:.8px; color:var(--muted);
}
.controls select{
  margin-right:12px; min-width:150px; padding:7px 10px;
  border:1px solid var(--line); background:#fff; color:var(--navy); font-weight:600;
}
.controls select:hover{border-color:var(--blue)}
.btn{
  display:inline-flex; align-items:center; gap:8px;
  margin-left:auto; padding:8px 16px;
  background:var(--blue); border:1px solid var(--blue); color:#fff; font-weight:600;
}
.btn:hover{background:#0f4fb4}
.btn svg{width:15px; height:15px}

.stats{display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:14px}
.stat{
  background:#fff; border:1px solid var(--line);
  min-height:96px; padding:16px;
  display:flex; align-items:center; gap:14px;
  border-left:4px solid var(--accent);
}
.stat-icon{
  width:46px; height:46px; display:grid; place-items:center;
  background:var(--wash); flex-shrink:0;
}
.stat-icon img{width:24px; height:24px; object-fit:contain}
.stat-label{font-size:12px; color:var(--muted); font-weight:600; text-transform:uppercase; letter-spacing:.6px}
.stat-value{font-size:28px; font-weight:800; line-height:1.2; font-variant-numeric:tabular-nums}

.analytics{display:grid; grid-template-columns:minmax(0,1.7fr) minmax(280px,1fr); gap:14px}
.panel{background:#fff; border:1px solid var(--line); min-width:0}
.chart-panel{padding:18px}
.panel h2{font-size:15px; margin:0; font-weight:700}
.panel-note{font-size:12px; color:var(--muted); margin:3px 0 14px}
.chart{height:220px; width:100%; display:flex; flex-direction:column; gap:6px}
.chart svg{width:100%; flex:1; min-height:0}
.status-wrap{display:flex; align-items:center; justify-content:center; gap:20px; min-height:220px}
.donut{width:140px; aspect-ratio:1; border-radius:50%; display:grid; place-items:center; flex-shrink:0}
.donut-center{width:72%; height:72%; background:#fff; border-radius:50%; display:flex; align-items:center; justify-content:center; flex-direction:column; line-height:1.2}
.donut-center strong{font-size:26px; font-weight:800}
.donut-center small{color:var(--muted)}
.legend{flex:1; min-width:100px}
.legend div{display:flex; align-items:center; gap:8px; padding:8px 0; font-size:13px; border-bottom:1px dashed var(--line)}
.legend div:last-child{border-bottom:0}
.legend i{width:10px; height:10px; flex-shrink:0}
.legend b{margin-left:auto}

.list-head{
  padding:16px 18px; display:flex; align-items:center; justify-content:space-between;
  gap:12px; flex-wrap:wrap; border-bottom:1px solid var(--line);
}
.chips{display:flex; gap:6px; flex-wrap:wrap}
.chip{
  border:1px solid var(--line); background:#fff;
  padding:6px 12px; color:var(--ink); font-size:12px; font-weight:600;
}
.chip:hover{background:var(--blue-soft); color:var(--blue); border-color:#bcd5fa}
.chip.active{background:var(--blue); border-color:var(--blue); color:#fff}
.table-wrap{overflow-x:auto}
table{border-collapse:collapse; width:100%; text-align:left; min-width:680px}
th{
  background:#f7f9fd; color:var(--muted); font-size:11px;
  font-weight:700; text-transform:uppercase; letter-spacing:.8px;
}
td,th{padding:12px 18px; border-bottom:1px solid #edf1f7}
td{font-size:13px; vertical-align:middle}
td:first-child{font-weight:700; color:var(--ink); white-space:nowrap}
td small{color:var(--muted)}
tbody tr:hover{background:#f7faff}
tbody tr:last-child td{border-bottom:0}
.pill{
  display:inline-flex; align-items:center; gap:6px;
  padding:3px 10px; font-size:11px; font-weight:700; white-space:nowrap;
  border:1px solid currentColor;
}
.blue{color:#175bb9; background:#e6f0ff}
.green{color:#18734d; background:#e1f5eb}
.orange{color:#955c0c; background:#fff1d9}
.red{color:#b52945; background:#fce6eb}
.grey{color:#526175; background:#edf0f4}
.detail{
  display:inline-block; border:1px solid #c8dbf5; color:var(--blue);
  padding:5px 12px; font-size:12px; font-weight:600; white-space:nowrap;
}
.detail:hover{background:var(--blue); border-color:var(--blue); color:#fff}
.resolve-btn{
  display:inline-block; border:1px solid #9bd2b6; color:#18734d;
  background:#e6f6ee; padding:5px 12px; font-size:12px; font-weight:700;
  white-space:nowrap; margin-left:6px; cursor:pointer;
}
.resolve-btn:hover{background:#18734d; border-color:#18734d; color:#fff}
.resolve-btn:disabled{opacity:.55; cursor:not-allowed}
.progress-btn{
  display:inline-block; border:1px solid #bcd5fa; color:#175bb9;
  background:#e8f1ff; padding:5px 12px; font-size:12px; font-weight:700;
  white-space:nowrap; margin-left:6px; cursor:pointer;
}
.progress-btn:hover{background:#175bb9; border-color:#175bb9; color:#fff}
.progress-btn:disabled{opacity:.55; cursor:not-allowed}
td.empty,.empty{text-align:center; padding:32px; color:var(--muted); font-weight:500; white-space:normal}
.error,td.error{color:#a72b42}
.actions-cell{white-space:nowrap}

@media(max-width:1250px){
  .sidebar{width:200px}
  .content{padding:16px}
  .top{padding:10px 16px}
  .brand img{width:150px; height:150px}
  .brand strong{font-size:19px}
  .stats{gap:10px}
  .stat{padding:12px; gap:10px}
  .stat-icon{width:38px; height:38px}
  .stat-icon img{width:20px; height:20px}
  .stat-value{font-size:24px}
  .donut{width:112px}
}
@media(max-width:1000px){
  .analytics{grid-template-columns:1fr}
  .stats{grid-template-columns:repeat(2,minmax(0,1fr))}
  .top h1{font-size:16px}
}
@media(max-width:700px){
  .app{display:block}
  .sidebar{position:static; width:100%; height:auto; border-right:0; border-bottom:1px solid var(--line)}
  .brand{flex-direction:row; justify-content:center; padding:10px; gap:10px; text-align:left}
  .brand img{width:60px; height:60px; margin:0}
  .brand strong{font-size:17px; margin-top:0}
  .nav{flex-direction:row; overflow:auto; padding:6px; gap:2px}
  .nav a{white-space:nowrap; padding:8px 10px; font-size:12px}
  .nav img{width:15px; height:15px}
  .nav .divider,.side-bottom{display:none}
  .top{position:static; flex-wrap:wrap; padding:10px; gap:8px}
  .search{width:100%; order:3}
  .content{padding:12px; gap:12px}
  .controls{display:grid; grid-template-columns:auto minmax(0,1fr); padding:10px}
  .controls select{width:100%; margin-right:0; min-width:0}
  .btn{grid-column:1/-1; margin-left:0; justify-content:center}
  .stat{min-height:76px; padding:10px}
  .stat-value{font-size:22px}
  .chart-panel{padding:12px}
  .list-head{padding:12px}
  td,th{padding:10px 12px}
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
    <a class="active" href="dashboard.php"><img src="../assets/img/dashboard.svg" alt="">Dashboard</a>
    <a href="complaints.php"><img src="../assets/img/complaints.svg" alt="">Complaints</a>
    <a href="escalated.php"><img src="../assets/img/escalations.svg" alt="">Escalations</a>
    <?php if ($isHead): ?>
      <a href="officers.php"><img src="../assets/img/officers.svg" alt="">Officers</a>
    <?php endif; ?>
    <div class="divider"></div>
    <a href="../logout.php"><img src="../assets/img/logout.svg" alt="">Log out</a>
  </nav>
  <div class="side-bottom">
    <div><?= $isHead ? 'Head Officer' : 'Department Officer' ?></div>
    Loksetu v1.0
  </div>
</aside>

<main class="main">
  <header class="top">
    <h1><?= $isHead ? 'Head Officer Dashboard' : 'Officer Dashboard' ?></h1>
    <div class="search">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="10" cy="10" r="7"/><path d="M15 15l6 6"/></svg>
      <input id="search" type="search" placeholder="Search complaints, numbers, titles…" aria-label="Search complaints">
    </div>
    <div class="spacer"></div>
    <div class="user">
      <span class="avatar"><?= $escape($initials ?: 'L') ?></span>
      <span><?= $escape($name) ?></span>
    </div>
  </header>

  <div class="content">

    <section class="controls">
      <?php if ($isHead): ?>
        <label for="dept">Department</label>
        <select id="dept"><option value="0">All Departments</option></select>
      <?php endif; ?>
      <label for="lang">Language</label>
      <select id="lang">
        <option value="en">English</option>
        <option value="hi">हिंदी</option>
        <option value="mr">मराठी</option>
      </select>
      <button class="btn" id="btnAddScheme" type="button" style="margin-left:12px;background:#16a36a;border-color:#16a36a;">
        + Add Scheme
      </button>
      <button class="btn" id="export">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 4v11M7 11l5 5 5-5M5 20h14"/></svg>
        Export CSV
      </button>
    </section>

    <section class="stats">
      <div class="stat" style="--wash:#e0edff;--accent:#1560d4">
        <div class="stat-icon"><img src="../assets/img/open.svg" alt=""></div>
        <div><div class="stat-label">Open complaints</div><div class="stat-value" id="open">—</div></div>
      </div>
      <div class="stat" style="--wash:#d9f5f1;--accent:#08a99e">
        <div class="stat-icon"><img src="../assets/img/progress.svg" alt=""></div>
        <div><div class="stat-label">In progress</div><div class="stat-value" id="progress">—</div></div>
      </div>
      <div class="stat" style="--wash:#dff4e5;--accent:#16a36a">
        <div class="stat-icon"><img src="../assets/img/resolved.svg" alt=""></div>
        <div><div class="stat-label">Resolved</div><div class="stat-value" id="resolved">—</div></div>
      </div>
    </section>

    <section class="analytics">
      <div class="panel chart-panel">
        <h2>Complaint activity</h2>
        <p class="panel-note">Recent 15 complaints by registration date</p>
        <div id="activity" class="chart"></div>
      </div>
      <div class="panel chart-panel">
        <h2>Status distribution</h2>
        <p class="panel-note">Recent 15 complaints by status</p>
        <div class="status-wrap" id="distribution"></div>
      </div>
    </section>

    <section class="panel">
      <div class="list-head">
        <h2>Recent complaints</h2>
        <div class="chips" id="chips">
          <button class="chip active" data-status="all">All</button>
          <button class="chip" data-status="registered">Registered</button>
          <button class="chip" data-status="under_review">Under review</button>
          <button class="chip" data-status="assigned">Assigned</button>
          <button class="chip" data-status="resolved">Resolved</button>
        </div>
      </div>
      <div class="table-wrap">
        <table>
          <thead>
            <tr><th>Complaint ID</th><th>Issue</th><th>Date</th><th>Status</th><th>Action</th></tr>
          </thead>
          <tbody id="rows"><tr><td colspan="5" class="empty">Loading complaints…</td></tr></tbody>
        </table>
      </div>
    </section>

  </div>
</main>
</div>

<div id="schemeModal" style="display:none;position:fixed;inset:0;background:rgba(15,35,71,.55);z-index:99;align-items:center;justify-content:center;padding:16px;">
  <div style="background:#fff;width:100%;max-width:520px;border:1px solid #d9e0ea;max-height:90vh;overflow:auto;">
    <div style="padding:16px 20px;border-bottom:1px solid #d9e0ea;display:flex;justify-content:space-between;align-items:center;">
      <h2 style="margin:0;font-size:16px;">Add Government Scheme</h2>
      <button type="button" id="closeSchemeModal" style="background:none;border:0;font-size:20px;line-height:1;">×</button>
    </div>
    <form id="schemeForm" style="padding:16px 20px;display:flex;flex-direction:column;gap:12px;" enctype="multipart/form-data">
      <div>
        <label style="font-size:12px;font-weight:700;color:#64748b;">Scheme Title (English) *</label>
        <input name="title_en" required style="width:100%;padding:8px;border:1px solid #d9e0ea;" placeholder="e.g. PM Kisan Samman Nidhi">
      </div>
      <div>
        <label style="font-size:12px;font-weight:700;color:#64748b;">Category (English) *</label>
        <input name="category_en" required style="width:100%;padding:8px;border:1px solid #d9e0ea;" placeholder="e.g. Agriculture / Health / Education">
      </div>
      <div>
        <label style="font-size:12px;font-weight:700;color:#64748b;">Who can apply (English) *</label>
        <textarea name="who_can_apply_en" required rows="2" style="width:100%;padding:8px;border:1px solid #d9e0ea;" placeholder="e.g. Farmers with land up to 2 hectares"></textarea>
      </div>
      <div>
        <label style="font-size:12px;font-weight:700;color:#64748b;">Description (English)</label>
        <textarea name="description_en" rows="3" style="width:100%;padding:8px;border:1px solid #d9e0ea;" placeholder="Optional details about the scheme"></textarea>
      </div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
        <div>
          <label style="font-size:12px;font-weight:700;color:#64748b;">Start Date *</label>
          <input type="date" name="start_date" required style="width:100%;padding:8px;border:1px solid #d9e0ea;">
        </div>
        <div>
          <label style="font-size:12px;font-weight:700;color:#64748b;">End Date *</label>
          <input type="date" name="end_date" required style="width:100%;padding:8px;border:1px solid #d9e0ea;">
        </div>
      </div>
      <div>
        <label style="font-size:12px;font-weight:700;color:#64748b;">Scheme Image</label>
        <input type="file" name="image_file" id="schemeImageFile" accept="image/*" style="width:100%;padding:8px;border:1px solid #d9e0ea;background:#fff;">
        <div id="schemeImagePreviewWrap" style="display:none;margin-top:8px;">
          <img id="schemeImagePreview" alt="Preview" style="max-height:100px;border:1px solid #d9e0ea;padding:2px;">
        </div>
      </div>
      <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:6px;">
        <button type="button" id="cancelSchemeBtn" style="padding:8px 14px;border:1px solid #d9e0ea;background:#fff;">Cancel</button>
        <button type="submit" id="saveSchemeBtn" style="padding:8px 16px;border:1px solid #1560d4;background:#1560d4;color:#fff;font-weight:700;">Save & Translate</button>
      </div>
    </form>
  </div>
</div>

<script>
(function(){
const isHead = <?= $isHead ? 'true' : 'false' ?>;
let dept = <?= $selectedDept ?>, lang='en', status='all', query='', serial=0;
const $=id=>document.getElementById(id);
const esc=v=>String(v??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const meta={
  registered:['Registered','blue'], under_review:['Under review','blue'], assigned:['Assigned','blue'],
  resolved:['Resolved','green'], resolved_pending_confirmation:['Awaiting confirmation','orange'],
  strict_action_issued:['Strict action','red'], escalated:['Escalated','red'], closed:['Closed','grey']
};
async function get(path){
  const r=await fetch('../api/'+path,{credentials:'same-origin',headers:{Accept:'application/json'}});
  if(!r.ok)throw Error('HTTP '+r.status);
  const j=await r.json();
  if(!j.success||!j.data)throw Error('Invalid API response');
  return j.data;
}
function params(includeFilters=true){
  const p=new URLSearchParams();
  if(dept>0)p.set('department_id',String(dept));
  if(includeFilters){p.set('status',status);if(query)p.set('q',query);}
  return p;
}
async function initDepartments(){
  if(!isHead)return;
  try{
    const d=await get('departments_list.php');
    for(const x of d.departments||[]){
      const o=document.createElement('option');
      o.value=x.id; o.textContent=x.name_en;
      $('dept').appendChild(o);
    }
    if(!Array.from($('dept').options).some(o=>Number(o.value)===dept))dept=0;
    $('dept').value=String(dept);
  }catch(e){console.error(e);$('dept').disabled=true;}
}
async function stats(token){
  try{
    const d=await get('dashboard_stats.php?'+params(false));
    if(token!==serial)return;
    const num=v=>Number(v||0).toLocaleString();
    $('open').textContent=num(d.open);
    $('progress').textContent=num(Number(d.under_review||0)+Number(d.assigned||0));
    $('resolved').textContent=num(d.resolved);
  }catch(e){
    if(token===serial){
      ['open','progress','resolved'].forEach(x=>{ if($(x)) $(x).textContent='—'; });
      console.error(e);
    }
  }
}
function dateLabel(s){
  if(!s)return '—';
  const m=String(s).match(/^(\d{4})-(\d{2})-(\d{2})/);
  if(!m)return esc(s);
  return new Date(Number(m[1]),Number(m[2])-1,Number(m[3])).toLocaleDateString('en-IN',{day:'2-digit',month:'short',year:'numeric'});
}
function canProgress(status){ return status==='registered'; }
function canResolve(status){ return status==='assigned' || status==='under_review'; }
function render(items){
  $('rows').innerHTML=items.length?items.map(c=>{
    const m=meta[c.status]||[c.status||'Unknown','grey'];
    const cat=c.category||{};
    const category=cat['name_'+lang]||cat.name_en||'';
    const showProgress=canProgress(c.status);
    const showResolve=canResolve(c.status);
    return '<tr>'+
      '<td>'+esc(c.complaint_number||('#'+c.id))+'</td>'+
      '<td><strong>'+esc(c.title||'Complaint')+'</strong><br><small>'+esc(category)+(c.department?' · '+esc(c.department):'')+'</small></td>'+
      '<td>'+dateLabel(c.created_at)+'</td>'+
      '<td><span class="pill '+m[1]+'">'+esc(m[0])+'</span></td>'+
      '<td class="actions-cell">'+
        '<a class="detail" href="complaints.php?complaint_id='+encodeURIComponent(c.id)+'">View details</a>'+
        (showProgress ? ' <button class="progress-btn" data-id="'+c.id+'" type="button">Mark in progress</button>' : '')+
        (showResolve ? ' <button class="resolve-btn" data-id="'+c.id+'" type="button">Mark resolved</button>' : '')+
      '</td>'+
    '</tr>';
  }).join(''):'<tr><td colspan="5" class="empty">No complaints match this filter.</td></tr>';
}
function charts(items){
  const groups=[0,0,0,0], days={};
  items.forEach(c=>{
    const date=String(c.created_at||'').slice(0,10);
    if(/^\d{4}-\d{2}-\d{2}$/.test(date)){
      days[date]??=[0,0]; days[date][0]++;
      if(c.status==='resolved'||c.status==='closed')days[date][1]++;
    }
    const i=c.status==='registered'?0:['under_review','assigned'].includes(c.status)?1:['resolved','closed'].includes(c.status)?2:3;
    groups[i]++;
  });
  const colors=['#1264d9','#08a99e','#f4a522','#e43d59'];
  const labels=['Registered','In progress','Resolved','Other'];
  let off=0;
  const stops=groups.map((v,i)=>{let start=off; off+=items.length?v/items.length*100:0; return colors[i]+' '+start+'% '+off+'%';});
  $('distribution').innerHTML='<div class="donut" style="background:'+(items.length?'conic-gradient('+stops.join(',')+')':'#e4eaf2')+'"><div class="donut-center"><strong>'+items.length+'</strong><small>Recent</small></div></div><div class="legend">'+groups.map((v,i)=>'<div><i style="background:'+colors[i]+'"></i>'+labels[i]+'<b>'+v+'</b></div>').join('')+'</div>';
  const dates=Object.keys(days).sort();
  if(!dates.length){$('activity').innerHTML='<p class="empty">No activity to display.</p>';return;}
  const max=Math.max(1,...dates.map(d=>days[d][0]));
  const x=i=>dates.length===1?300:38+i*540/(dates.length-1), y=v=>170-v/max*140;
  const line=k=>dates.map((d,i)=>x(i)+','+y(days[d][k])).join(' ');
  let svg='<svg viewBox="0 0 600 210" role="img" aria-label="Recent complaints and resolved counts by date">';
  for(let i=0;i<=4;i++){
    let yy=30+i*35;
    svg+='<path d="M38 '+yy+' H578" stroke="#e3eaf3"/><text x="30" y="'+(yy+4)+'" text-anchor="end" font-size="11" fill="#60728b">'+Math.round(max*(4-i)/4)+'</text>';
  }
  svg+='<polyline points="'+line(0)+'" fill="none" stroke="#1264d9" stroke-width="3"/><polyline points="'+line(1)+'" fill="none" stroke="#08a99e" stroke-width="3"/>';
  dates.forEach((d,i)=>{
    for(let k=0;k<2;k++)svg+='<circle cx="'+x(i)+'" cy="'+y(days[d][k])+'" r="4" fill="'+colors[k]+'"/>';
    if(dates.length<9||i%2===0)svg+='<text x="'+x(i)+'" y="190" text-anchor="middle" font-size="10" fill="#60728b">'+d.slice(5)+'</text>';
  });
  $('activity').innerHTML=svg+'</svg><div style="display:flex;justify-content:center;gap:18px;font-size:11px;color:#60728b"><span>🔵 Total</span><span>🟢 Resolved</span></div>';
}
async function complaints(token){
  try{
    const p=params(); p.set('page','1'); p.set('per_page','15');
    const d=await get('complaints_list.php?'+p);
    if(token!==serial)return;
    const items=Array.isArray(d.items)?d.items:[];
    render(items); charts(items);
  }catch(e){
    if(token===serial){
      $('rows').innerHTML='<tr><td colspan="5" class="empty error">Could not load complaints. Check the API response.</td></tr>';
      $('activity').textContent='Unavailable';
      $('distribution').textContent='Unavailable';
      console.error(e);
    }
  }
}
function refresh(){const token=++serial; stats(token); complaints(token);}

async function postAction(id, action, btn, restoreLabel){
  btn.disabled = true;
  const oldText = btn.textContent;
  btn.textContent = 'Please wait…';
  try{
    const body = new URLSearchParams();
    body.set('complaint_id', String(id));
    body.set('action', action);
    const r = await fetch('../api/complaint_action.php', {
      method: 'POST',
      credentials: 'same-origin',
      headers: { 'Accept': 'application/json', 'Content-Type': 'application/x-www-form-urlencoded' },
      body: body.toString()
    });
    const j = await r.json().catch(()=>null);
    if(!r.ok || !j || !j.success){
      throw Error((j && j.message) ? j.message : ('HTTP ' + r.status));
    }
    refresh();
  }catch(err){
    alert('Action failed: ' + (err.message || 'Unknown error'));
    btn.disabled = false;
    btn.textContent = oldText || restoreLabel;
  }
}

$('rows').addEventListener('click', async (e)=>{
  const progBtn = e.target.closest('.progress-btn');
  if(progBtn){
    const id = Number(progBtn.dataset.id);
    if(!id) return;
    if(!confirm('Mark this complaint as under review?')) return;
    await postAction(id, 'under_review', progBtn, 'Mark in progress');
    return;
  }
  const resBtn = e.target.closest('.resolve-btn');
  if(resBtn){
    const id = Number(resBtn.dataset.id);
    if(!id) return;
    if(!confirm('Mark this complaint as resolved?')) return;
    await postAction(id, 'resolved', resBtn, 'Mark resolved');
    return;
  }
});

if($('dept'))$('dept').addEventListener('change',e=>{dept=Number(e.target.value)||0; refresh();});
$('lang').addEventListener('change',e=>{lang=e.target.value; refresh();});
$('chips').addEventListener('click',e=>{
  const b=e.target.closest('[data-status]'); if(!b)return;
  document.querySelectorAll('.chip').forEach(x=>x.classList.remove('active'));
  b.classList.add('active'); status=b.dataset.status; refresh();
});
let timer;
$('search').addEventListener('input',e=>{
  clearTimeout(timer); const v=e.target.value;
  timer=setTimeout(()=>{query=v.trim(); refresh();},300);
});
$('export').addEventListener('click',()=>{window.location.href='../api/export_complaints.php?'+params();});

const modal = $('schemeModal');
$('btnAddScheme').addEventListener('click', ()=>{ modal.style.display = 'flex'; });
$('closeSchemeModal').addEventListener('click', ()=>{ modal.style.display = 'none'; });
$('cancelSchemeBtn').addEventListener('click', ()=>{ modal.style.display = 'none'; });

const imgInput = $('schemeImageFile');
if (imgInput) {
  imgInput.addEventListener('change', ()=>{
    const f = imgInput.files && imgInput.files[0];
    const wrap = $('schemeImagePreviewWrap');
    const img = $('schemeImagePreview');
    if (!f) { wrap.style.display = 'none'; img.src = ''; return; }
    const reader = new FileReader();
    reader.onload = e => { img.src = e.target.result; wrap.style.display = 'block'; };
    reader.readAsDataURL(f);
  });
}

$('schemeForm').addEventListener('submit', async (e)=>{
  e.preventDefault();
  const btn = $('saveSchemeBtn');
  const old = btn.textContent;
  btn.disabled = true;
  btn.textContent = 'Translating & saving…';
  try{
    const fd = new FormData(e.target);
    const r = await fetch('../api/add_scheme.php', {
      method: 'POST',
      credentials: 'same-origin',
      body: fd
    });
    const j = await r.json().catch(()=>null);
    if(!r.ok || !j || !j.success) throw Error((j && j.message) || ('HTTP ' + r.status));
    alert('Scheme added successfully in EN, HI, MR!');
    e.target.reset();
    $('schemeImagePreviewWrap').style.display = 'none';
    modal.style.display = 'none';
  }catch(err){
    alert('Failed: ' + (err.message || 'Unknown error'));
  }finally{
    btn.disabled = false;
    btn.textContent = old;
  }
});

(async()=>{await initDepartments(); refresh();})();

setInterval(()=>{
  if(document.hidden) return;
  refresh();
}, 15000);

})();
</script>
</body>
</html>