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
<title>Loksetu · Complaints</title>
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

/* Sidebar — plain, square (matches dashboard) */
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

/* Controls bar */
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

/* Panel + chips */
.panel{background:#fff; border:1px solid var(--line); min-width:0}
.list-head{
  padding:16px 18px; display:flex; align-items:center; justify-content:space-between;
  gap:12px; flex-wrap:wrap; border-bottom:1px solid var(--line);
}
.panel h2{font-size:15px; margin:0; font-weight:700}
.chips{display:flex; gap:6px; flex-wrap:wrap}
.chip{
  border:1px solid var(--line); background:#fff;
  padding:6px 12px; color:var(--ink); font-size:12px; font-weight:600;
}
.chip:hover{background:var(--blue-soft); color:var(--blue); border-color:#bcd5fa}
.chip.active{background:var(--blue); border-color:var(--blue); color:#fff}

/* Table */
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
td.empty,.empty{text-align:center; padding:32px; color:var(--muted); font-weight:500; white-space:normal}
.error,td.error{color:#a72b42}
.actions-cell{white-space:nowrap}

/* Deadline cell */
.deadline-cell{white-space:nowrap}
.deadline-cell .dl-date{display:block; font-weight:600}
.deadline-cell .dl-note{display:block; font-size:11px; margin-top:2px; font-weight:600}
.dl-ok{color:#18734d}
.dl-soon{color:#955c0c}
.dl-over{color:#b52945}
.dl-done{color:#526175}

/* Attachment thumbs */
.attachments{display:flex; flex-wrap:wrap; gap:6px; margin-top:6px}
.att-thumb{
  display:inline-flex; align-items:center; justify-content:center;
  width:44px; height:44px; border:1px solid var(--line); background:#f7f9fd;
  overflow:hidden; position:relative;
}
.att-thumb img{width:100%; height:100%; object-fit:cover; display:block}
.att-thumb.att-video::after{
  content:'▶'; position:absolute; inset:0;
  display:flex; align-items:center; justify-content:center;
  color:#fff; font-size:14px; text-shadow:0 0 4px rgba(0,0,0,.6);
  background:rgba(15,35,71,.25);
}
.att-thumb:hover{border-color:var(--blue)}

/* Pagination */
.pagination{
  display:flex; align-items:center; justify-content:space-between;
  gap:12px; padding:14px 18px; border-top:1px solid var(--line);
  flex-wrap:wrap;
}
#pageInfo{font-size:12px; color:var(--muted)}
.pagination__buttons{display:flex; gap:8px}
.pagination button{
  border:1px solid var(--line); background:#fff;
  padding:7px 14px; font-size:12px; font-weight:600; color:var(--blue);
}
.pagination button:hover:not(:disabled){background:var(--blue-soft)}
.pagination button:disabled{opacity:.45; cursor:not-allowed}

/* Drawer (kept square/plain) */
.drawer{position:fixed; inset:0; display:none; z-index:50}
.drawer.is-open{display:block}
.drawer__backdrop{position:absolute; inset:0; background:rgba(15,35,71,.45)}
.drawer__panel{
  position:absolute; top:0; right:0; height:100%; width:min(520px,92vw);
  background:#fff; border-left:1px solid var(--line);
  display:flex; flex-direction:column;
}
.drawer__head{
  display:flex; align-items:flex-start; justify-content:space-between;
  gap:12px; padding:16px 18px; border-bottom:1px solid var(--line);
}
.drawer__title{margin:0; font-size:16px; font-weight:800}
.drawer__sub{color:var(--muted); font-size:12px; margin-top:2px}
.drawer__close{
  border:1px solid var(--line); background:#fff; color:var(--ink);
  width:32px; height:32px; font-size:18px; line-height:1;
}
.drawer__close:hover{background:#f2f6fd; color:var(--blue)}
.drawer__body{padding:16px 18px; overflow:auto; flex:1}
.drawer__foot{padding:12px 18px; border-top:1px solid var(--line)}

/* Responsive */
@media(max-width:1250px){
  .sidebar{width:200px}
  .content{padding:16px}
  .top{padding:10px 16px}
  .brand img{width:150px; height:150px}
}
@media(max-width:1000px){
  .top h1{font-size:16px}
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
  .search{width:100%; order:3}
  .content{padding:12px; gap:12px}
  .controls{display:grid; grid-template-columns:auto minmax(0,1fr); padding:10px}
  .controls select{width:100%; margin-right:0; min-width:0}
  .btn{grid-column:1/-1; margin-left:0; justify-content:center}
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
    <a href="dashboard.php"><img src="../assets/img/dashboard.svg" alt="">Dashboard</a>
    <a class="active" href="complaints.php"><img src="../assets/img/complaints.svg" alt="">Complaints</a>
    <?php if ($isHead): ?>
      <a href="strict_action.php"><img src="../assets/img/strict.svg" alt="">Strict Action</a>
    <?php endif; ?>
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
    <h1>Complaints</h1>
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
      <button class="btn" id="export">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 4v11M7 11l5 5 5-5M5 20h14"/></svg>
        Export CSV
      </button>
    </section>

    <section class="panel">
      <div class="list-head">
        <h2>All Complaints</h2>
        <div class="chips" id="chips">
          <button class="chip active" data-status="all">All</button>
          <button class="chip" data-status="registered">Registered</button>
          <button class="chip" data-status="under_review">Under review</button>
          <button class="chip" data-status="assigned">Assigned</button>
          <button class="chip" data-status="resolved">Resolved</button>
          <?php if ($isHead): ?>
            <button class="chip" data-status="strict_action_issued">Strict action</button>
          <?php endif; ?>
          <button class="chip" data-status="escalated">Escalated</button>
        </div>
      </div>
      <div class="table-wrap">
        <table>
          <thead>
            <tr><th>Complaint ID</th><th>Issue</th><th>Date</th><th>Deadline</th><th>Status</th><th>Action</th></tr>
          </thead>
          <tbody id="rows"><tr><td colspan="6" class="empty">Loading complaints…</td></tr></tbody>
        </table>
      </div>
      <div class="pagination">
        <div id="pageInfo"></div>
        <div class="pagination__buttons">
          <button id="prevBtn">← Previous</button>
          <button id="nextBtn">Next →</button>
        </div>
      </div>
    </section>

  </div>
</main>
</div>

<!-- Drawer (kept for detail.js) -->
<div class="drawer" id="complaintDrawer">
  <div class="drawer__backdrop" id="drawerBackdrop"></div>
  <div class="drawer__panel">
    <div class="drawer__head">
      <div>
        <h3 class="drawer__title" id="drawerTitle">Complaint</h3>
        <div class="drawer__sub" id="drawerSub"></div>
      </div>
      <button class="drawer__close" id="drawerClose" aria-label="Close">×</button>
    </div>
    <div class="drawer__body" id="drawerBody"></div>
    <div class="drawer__foot" id="drawerFoot"></div>
  </div>
</div>

<script>
window.__LOKSETU_ROLE__ = <?= json_encode($officer['role'] ?? 'department') ?>;
</script>
<script src="../assets/js/api.js"></script>
<script src="../assets/js/detail.js"></script>

<script>
(function(){
const isHead = <?= $isHead ? 'true' : 'false' ?>;
let dept = <?= $selectedDept ?>, lang='en', status='all', query='', serial=0;
let page = 1, perPage = 20, totalPages = 1;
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
  if(includeFilters){
    p.set('status',status);
    if(query)p.set('q',query);
    p.set('page',String(page));
    p.set('per_page',String(perPage));
  }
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
function dateLabel(s){
  if(!s)return '—';
  const m=String(s).match(/^(\d{4})-(\d{2})-(\d{2})/);
  if(!m)return esc(s);
  return new Date(Number(m[1]),Number(m[2])-1,Number(m[3])).toLocaleDateString('en-IN',{day:'2-digit',month:'short',year:'numeric'});
}

/* Deadline helpers: submitted date + 15 days */
function deadlineParts(createdAt, status){
  if(!createdAt) return null;
  const m = String(createdAt).match(/^(\d{4})-(\d{2})-(\d{2})/);
  if(!m) return null;
  const created = new Date(Number(m[1]), Number(m[2])-1, Number(m[3]));
  const deadline = new Date(created);
  deadline.setDate(deadline.getDate() + 15);

  const today = new Date();
  today.setHours(0,0,0,0);
  const dl = new Date(deadline);
  dl.setHours(0,0,0,0);

  const diffDays = Math.round((dl - today) / 86400000);
  const done = status === 'resolved' || status === 'closed';

  return {
    date: deadline,
    label: deadline.toLocaleDateString('en-IN',{day:'2-digit',month:'short',year:'numeric'}),
    diffDays,
    done
  };
}
function deadlineCell(createdAt, status){
  const d = deadlineParts(createdAt, status);
  if(!d) return '<td class="deadline-cell">—</td>';

  let note = '', cls = 'dl-ok';
  if(d.done){
    cls = 'dl-done';
    note = 'Resolved';
  } else if(d.diffDays < 0){
    cls = 'dl-over';
    note = 'Overdue by ' + Math.abs(d.diffDays) + 'd';
  } else if(d.diffDays === 0){
    cls = 'dl-over';
    note = 'Due today';
  } else if(d.diffDays <= 3){
    cls = 'dl-soon';
    note = d.diffDays + 'd left';
  } else {
    cls = 'dl-ok';
    note = d.diffDays + 'd left';
  }

  return '<td class="deadline-cell">'+
    '<span class="dl-date">'+esc(d.label)+'</span>'+
    '<span class="dl-note '+cls+'">'+esc(note)+'</span>'+
  '</td>';
}

function renderAttachments(list){
  if(!Array.isArray(list)||!list.length)return '';
  const thumbs=list.map(a=>{
    const url=String(a.file_path||'');
    if(!url)return '';
    const isVideo=(a.file_type==='video')||String(a.mime_type||'').startsWith('video/');
    const cls=isVideo?'att-thumb att-video':'att-thumb';
    if(isVideo){
      return '<a class="'+cls+'" href="'+esc(url)+'" target="_blank" rel="noopener" title="'+esc(a.original_name||'Video')+'"></a>';
    }
    return '<a class="'+cls+'" href="'+esc(url)+'" target="_blank" rel="noopener" title="'+esc(a.original_name||'Image')+'">'+
      '<img src="'+esc(url)+'" alt="'+esc(a.original_name||'Attachment')+'" loading="lazy">'+
    '</a>';
  }).join('');
  return thumbs?'<div class="attachments">'+thumbs+'</div>':'';
}
function render(items){
  $('rows').innerHTML=items.length?items.map(c=>{
    const m=meta[c.status]||[c.status||'Unknown','grey'];
    const cat=c.category||{};
    const category=cat['name_'+lang]||cat.name_en||'';
    return '<tr data-id="'+esc(c.id)+'">'+
      '<td>'+esc(c.complaint_number||('#'+c.id))+'</td>'+
      '<td><strong>'+esc(c.title||'Complaint')+'</strong><br><small>'+esc(category)+(c.department?' · '+esc(c.department):'')+'</small>'+
        renderAttachments(c.attachments)+
      '</td>'+
      '<td>'+dateLabel(c.created_at)+'</td>'+
      deadlineCell(c.created_at, c.status)+
      '<td><span class="pill '+m[1]+'">'+esc(m[0])+'</span></td>'+
      '<td class="actions-cell"><a class="detail" href="complaints.php?complaint_id='+encodeURIComponent(c.id)+'">View details</a></td>'+
    '</tr>';
  }).join(''):'<tr><td colspan="6" class="empty">No complaints match this filter.</td></tr>';
}
async function load(token){
  try{
    const d=await get('complaints_list.php?'+params());
    if(token!==serial)return;
    const items=Array.isArray(d.items)?d.items:[];
    totalPages=d.total_pages||1;
    const start=d.total?(page-1)*perPage+1:0;
    const end=Math.min(page*perPage,d.total||0);
    $('pageInfo').textContent='Showing '+start+'–'+end+' of '+(d.total||0);
    $('prevBtn').disabled=page<=1;
    $('nextBtn').disabled=page>=totalPages;
    render(items);
  }catch(e){
    if(token===serial){
      $('rows').innerHTML='<tr><td colspan="6" class="empty error">Could not load complaints. Check the API response.</td></tr>';
      console.error(e);
    }
  }
}
function refresh(){const token=++serial; load(token);}

/* Controls */
if($('dept'))$('dept').addEventListener('change',e=>{dept=Number(e.target.value)||0; page=1; refresh();});
$('lang').addEventListener('change',e=>{lang=e.target.value; refresh();});
$('chips').addEventListener('click',e=>{
  const b=e.target.closest('[data-status]'); if(!b)return;
  document.querySelectorAll('.chip').forEach(x=>x.classList.remove('active'));
  b.classList.add('active'); status=b.dataset.status; page=1; refresh();
});
let timer;
$('search').addEventListener('input',e=>{
  clearTimeout(timer); const v=e.target.value;
  timer=setTimeout(()=>{query=v.trim(); page=1; refresh();},300);
});
$('prevBtn').addEventListener('click',()=>{if(page>1){page--;refresh();}});
$('nextBtn').addEventListener('click',()=>{if(page<totalPages){page++;refresh();}});
$('export').addEventListener('click',()=>{window.location.href='../api/export_complaints.php?'+params();});

/* Detail drawer — delegate row clicks to detail.js if it exposes an opener, otherwise use query link */
document.getElementById('rows').addEventListener('click',e=>{
  const row=e.target.closest('tr[data-id]'); if(!row)return;
  const id=row.dataset.id;
  if(window.LoksetuDetail && typeof window.LoksetuDetail.open==='function'){
    window.LoksetuDetail.open(id);
  }
});

/* Initial load */
(async()=>{await initDepartments(); refresh();})();

/* Auto-refresh every 15 seconds — only when tab is visible */
setInterval(()=>{
  if(document.hidden) return;
  refresh();
}, 15000);

})();
</script>
</body>
</html>