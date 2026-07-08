<!doctype html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Absensi Digital
SMK BOEDI LUHUR</title>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap');

  :root{
    --navy:#1E2A4A;
    --navy-light:#2B3A67;
    --teal:#3E92CC;
    --amber:#F4A259;
    --green:#4C956C;
    --red:#E63946;
    --purple:#9B5DE5;
    --bg:#F5F7FB;
    --panel:#FFFFFF;
    --border:#E3E7F0;
    --ink:#1F2430;
    --ink-soft:#6B7280;
    --radius:14px;
    --font-display:'Plus Jakarta Sans', sans-serif;
    --font-body:'Inter', sans-serif;
  }
  *{box-sizing:border-box;}
  html,body{margin:0;padding:0;}
  body{
    font-family:var(--font-body);
    background:var(--bg);
    color:var(--ink);
    min-height:100vh;
    display:flex;
    -webkit-font-smoothing:antialiased;
  }
  ::-webkit-scrollbar{height:8px;width:8px;}
  ::-webkit-scrollbar-thumb{background:#C7CEDD;border-radius:8px;}

  /* ---------- Sidebar ---------- */
  .sidebar{
    width:236px;
    flex-shrink:0;
    background:linear-gradient(180deg, var(--navy) 0%, var(--navy-light) 100%);
    color:#fff;
    display:flex;
    flex-direction:column;
    padding:22px 14px;
    position:sticky;
    top:0;
    height:100vh;
    overflow-y:auto;
  }
  .brand{
    display:flex;
    align-items:center;
    gap:10px;
    padding:0 8px 20px 8px;
    margin-bottom:10px;
    border-bottom:1px solid rgba(255,255,255,0.12);
  }
  .brand-mark{
    width:34px;height:34px;border-radius:10px;
    background:var(--amber);
    display:flex;align-items:center;justify-content:center;
    font-family:var(--font-display);font-weight:800;color:var(--navy);font-size:16px;
    flex-shrink:0;
  }
  .brand-text{font-family:var(--font-display);font-weight:700;font-size:15px;line-height:1.2;}
  .brand-text small{display:block;font-family:var(--font-body);font-weight:400;font-size:11px;color:#B9C2DC;margin-top:2px;}

  .nav-group-label{font-size:10.5px;letter-spacing:.08em;text-transform:uppercase;color:#8A96BE;margin:16px 10px 6px;font-weight:600;}
  .nav-item{
    display:flex;align-items:center;gap:10px;
    padding:9px 10px;border-radius:10px;
    color:#D6DCEF;font-size:13.5px;font-weight:500;
    cursor:pointer;margin-bottom:2px;
    transition:background .15s ease, color .15s ease;
    white-space:nowrap;
  }
  .nav-item svg{flex-shrink:0;opacity:.85;}
  .nav-item:hover{background:rgba(255,255,255,0.08);color:#fff;}
  .nav-item.active{background:var(--amber);color:var(--navy);font-weight:700;}
  .nav-item.active svg{opacity:1;}
  .nav-scroll{flex:1;overflow-y:auto;}
  .month-list{max-height:none;}

  .sidebar-footer{margin-top:12px;padding:10px;border-top:1px solid rgba(255,255,255,0.12);font-size:11px;color:#8A96BE;}

  /* ---------- Main ---------- */
  .main{flex:1;min-width:0;display:flex;flex-direction:column;}
  .topbar{
    padding:20px 28px;
    display:flex;align-items:center;justify-content:space-between;
    border-bottom:1px solid var(--border);
    background:var(--panel);
    position:sticky;top:0;z-index:5;
  }
  .topbar h1{font-family:var(--font-display);font-size:19px;margin:0;font-weight:700;}
  .topbar p{margin:2px 0 0;color:var(--ink-soft);font-size:12.5px;}
  .save-pill{
    font-size:11.5px;color:var(--green);background:#EAF5EE;padding:6px 12px;border-radius:999px;
    display:flex;align-items:center;gap:6px;font-weight:600;
  }
  .save-dot{width:7px;height:7px;border-radius:50%;background:var(--green);}
  .content{padding:24px 28px 60px;max-width:1400px;width:100%;margin:0 auto;}

  h2.section-title{font-family:var(--font-display);font-size:16px;font-weight:700;margin:0 0 14px;}

  .card{
    background:var(--panel);border:1px solid var(--border);border-radius:var(--radius);
    padding:18px;
  }

  /* Dashboard stat cards */
  .stat-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:20px;}
  .stat-card{background:var(--panel);border:1px solid var(--border);border-radius:var(--radius);padding:16px 18px;position:relative;overflow:hidden;}
  .stat-card .label{font-size:12px;color:var(--ink-soft);font-weight:600;text-transform:uppercase;letter-spacing:.03em;}
  .stat-card .value{font-family:var(--font-display);font-size:26px;font-weight:800;margin-top:6px;}
  .stat-card .sub{font-size:11.5px;color:var(--ink-soft);margin-top:2px;}
  .stat-card .accent-bar{position:absolute;left:0;top:0;bottom:0;width:4px;}

  .chart-grid{display:grid;grid-template-columns:1.4fr 1fr;gap:16px;margin-bottom:20px;}
  .chart-card{background:var(--panel);border:1px solid var(--border);border-radius:var(--radius);padding:18px;}
  .chart-card h3{font-family:var(--font-display);font-size:14px;margin:0 0 12px;font-weight:700;}
  .chart-wrap{position:relative;height:260px;}

  /* legend chips */
  .legend-row{display:flex;gap:10px;flex-wrap:wrap;margin:6px 0 18px;}
  .chip{
    display:flex;align-items:center;gap:6px;padding:5px 11px;border-radius:999px;font-size:12px;font-weight:600;
    border:1px solid var(--border);background:#fff;
  }
  .chip .dot{width:9px;height:9px;border-radius:3px;}

  /* Table generic */
  table{border-collapse:collapse;width:100%;font-size:13px;}
  th,td{border:1px solid var(--border);padding:7px 8px;}
  thead th{background:var(--navy-light);color:#fff;font-weight:600;font-size:12px;position:sticky;top:0;}
  tbody tr:nth-child(even){background:#FAFBFE;}
  tbody tr:hover{background:#F0F4FC;}

  .table-scroll{overflow-x:auto;border-radius:10px;border:1px solid var(--border);}

  input.name-input, select.gender-select{
    width:100%;border:1px solid transparent;background:transparent;font-size:13px;font-family:var(--font-body);
    padding:4px 6px;border-radius:6px;color:var(--ink);
  }
  input.name-input:hover, select.gender-select:hover{border-color:var(--border);}
  input.name-input:focus, select.gender-select:focus{outline:none;border-color:var(--teal);background:#fff;}

  .toolbar{display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;flex-wrap:wrap;gap:10px;}
  .btn{
    border:none;border-radius:9px;padding:9px 16px;font-size:13px;font-weight:600;cursor:pointer;
    font-family:var(--font-body);display:inline-flex;align-items:center;gap:6px;transition:transform .1s ease, box-shadow .15s ease;
  }
  .btn:active{transform:scale(.97);}
  .btn-primary{background:var(--navy);color:#fff;}
  .btn-primary:hover{background:var(--navy-light);}
  .btn-ghost{background:#fff;color:var(--navy);border:1px solid var(--border);}
  .btn-ghost:hover{background:#F0F4FC;}

  select.month-select{
    padding:9px 12px;border-radius:9px;border:1px solid var(--border);font-size:13px;font-family:var(--font-body);
    background:#fff;color:var(--ink);font-weight:600;
  }

  /* Attendance grid cells */
  .att-cell{
    width:30px;height:30px;text-align:center;cursor:pointer;user-select:none;font-weight:700;font-size:12px;
    color:#fff;border-radius:6px;transition:transform .08s ease;
  }
  .att-cell:hover{transform:scale(1.12);}
  .att-cell.blank{background:#EEF1F7;color:#B7BFD1;}
  .att-cell.H{background:var(--green);}
  .att-cell.S{background:var(--amber);}
  .att-cell.I{background:var(--teal);}
  .att-cell.A{background:var(--red);}
  .att-cell.T{background:var(--purple);}
  td.att-td{padding:3px;text-align:center;}
  td.sticky-col, th.sticky-col{position:sticky;left:0;background:#fff;z-index:2;}
  thead th.sticky-col{background:var(--navy-light);z-index:3;}
  tbody tr:nth-child(even) td.sticky-col{background:#FAFBFE;}
  .name-cell{text-align:left;font-weight:600;min-width:150px;}
  .no-cell{width:34px;text-align:center;color:var(--ink-soft);}

  .pct-pill{padding:2px 8px;border-radius:999px;font-size:11.5px;font-weight:700;color:#fff;display:inline-block;min-width:44px;text-align:center;}

  .empty-state{padding:50px 20px;text-align:center;color:var(--ink-soft);}
  .empty-state svg{margin-bottom:10px;opacity:.5;}

  .hint{font-size:12px;color:var(--ink-soft);margin-bottom:14px;line-height:1.5;}

  @media(max-width:900px){
    .sidebar{position:fixed;left:-260px;transition:left .2s ease;z-index:50;}
    .sidebar.open{left:0;}
    .stat-grid{grid-template-columns:repeat(2,1fr);}
    .chart-grid{grid-template-columns:1fr;}
    .content{padding:16px;}
    .topbar{padding:14px 16px;}
  }
  .menu-btn{display:none;background:none;border:none;cursor:pointer;padding:6px;}
  @media(max-width:900px){.menu-btn{display:block;}}
</style>
</head>
<body>

<aside class="sidebar" id="sidebar">
  <div class="brand">
    <div class="brand-mark">A</div>
    <div class="brand-text">Absensi Digital<small>TA 2026/2027</small></div>
  </div>
  <div class="nav-scroll">
    <div class="nav-group-label">Utama</div>
    <div class="nav-item" data-tab="dashboard"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/></svg>Dashboard</div>
    <div class="nav-item" data-tab="siswa"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c0-3.5 3-6 6.5-6s6.5 2.5 6.5 6"/><circle cx="17" cy="7" r="2.7"/><path d="M15.5 13.2c2.8.3 5 2.5 5 5.3"/></svg>Data Siswa</div>

    <div class="nav-group-label">Absensi Bulanan</div>
    <div class="month-list"></div>

    <div class="nav-group-label">Rekap</div>
    <div class="nav-item" data-tab="rekap1"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16v16H4z"/><path d="M4 10h16M9 4v16"/></svg>Semester 1</div>
    <div class="nav-item" data-tab="rekap2"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16v16H4z"/><path d="M4 10h16M9 4v16"/></svg>Semester 2</div>
    <div class="nav-item" data-tab="rekaptahun"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 17l5-5 4 4 8-9"/><path d="M14 7h6v6"/></svg>Rekap Tahunan</div>
  </div>
  <div class="sidebar-footer">Data tersimpan otomatis di akun Anda.</div>
</aside>

<div class="main">
  <div class="topbar">
    <div style="display:flex;align-items:center;gap:10px;">
      <button class="menu-btn" id="menuBtn"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#1F2430" stroke-width="2"><path d="M3 6h18M3 12h18M3 18h18"/></svg></button>
      <div>
        <h1 id="pageTitle">Dashboard</h1>
        <p id="pageSub">Ringkasan kehadiran tahun ajaran 2026/2027</p>
      </div>
    </div>
    <div class="save-pill"><span class="save-dot"></span><span id="saveStatus">Tersimpan</span></div>
  </div>
  <div class="content" id="content"></div>
</div>

<script>
const MONTHS = [
  {key:"2026-07", label:"Juli 2026", days:31},
  {key:"2026-08", label:"Agustus 2026", days:31},
  {key:"2026-09", label:"September 2026", days:30},
  {key:"2026-10", label:"Oktober 2026", days:31},
  {key:"2026-11", label:"November 2026", days:30},
  {key:"2026-12", label:"Desember 2026", days:31},
  {key:"2027-01", label:"Januari 2027", days:31},
  {key:"2027-02", label:"Februari 2027", days:28},
  {key:"2027-03", label:"Maret 2027", days:31},
  {key:"2027-04", label:"April 2027", days:30},
  {key:"2027-05", label:"Mei 2027", days:31},
  {key:"2027-06", label:"Juni 2027", days:30},
];
const SEM1 = MONTHS.slice(0,6);
const SEM2 = MONTHS.slice(6,12);
const CODES = ["H","S","I","A","T"];
const CODE_INFO = {
  H:{label:"Hadir", color:"#4C956C"},
  S:{label:"Sakit", color:"#F4A259"},
  I:{label:"Izin", color:"#3E92CC"},
  A:{label:"Alfa", color:"#E63946"},
  T:{label:"Terlambat", color:"#9B5DE5"},
};
const N_STUDENTS = 52;
const STORAGE_KEY = "absensi-data-v1";

let state = { students: [], attendance: {} };
let currentTab = "dashboard";
let charts = {};
let saveTimer = null;

function defaultStudents(){
  return Array.from({length:N_STUDENTS}, (_,i)=>({id:"s"+(i+1), name:"", gender:""}));
}

async function loadState(){
  try{
    const res = await window.storage.get(STORAGE_KEY, false);
    if(res && res.value){
      state = JSON.parse(res.value);
      if(!state.students || state.students.length===0) state.students = defaultStudents();
      if(!state.attendance) state.attendance = {};
      return;
    }
  }catch(e){ /* not found */ }
  state = { students: defaultStudents(), attendance: {} };
  await saveState(true);
}

async function saveState(silent){
  const status = document.getElementById("saveStatus");
  if(!silent && status){ status.textContent = "Menyimpan..."; }
  try{
    await window.storage.set(STORAGE_KEY, JSON.stringify(state), false);
    if(status) status.textContent = "Tersimpan";
  }catch(e){
    if(status) status.textContent = "Gagal menyimpan";
    console.error(e);
  }
}

function queueSave(){
  const status = document.getElementById("saveStatus");
  if(status) status.textContent = "Menyimpan...";
  clearTimeout(saveTimer);
  saveTimer = setTimeout(()=>saveState(false), 400);
}

function studentName(s, idx){
  return s.name && s.name.trim() ? s.name : `Siswa ${idx+1}`;
}

function getAtt(monthKey, studentId, day){
  return state.attendance?.[monthKey]?.[studentId]?.[day] || "";
}
function setAtt(monthKey, studentId, day, code){
  if(!state.attendance[monthKey]) state.attendance[monthKey] = {};
  if(!state.attendance[monthKey][studentId]) state.attendance[monthKey][studentId] = {};
  if(code === ""){ delete state.attendance[monthKey][studentId][day]; }
  else{ state.attendance[monthKey][studentId][day] = code; }
}

function studentMonthCounts(monthKey, studentId, days){
  const counts = {H:0,S:0,I:0,A:0,T:0};
  for(let d=1; d<=days; d++){
    const c = getAtt(monthKey, studentId, d);
    if(c) counts[c]++;
  }
  const total = counts.H+counts.S+counts.I+counts.A+counts.T;
  const pct = total===0 ? 0 : (counts.H+counts.T)/total;
  return {...counts, total, pct};
}

function studentRangeCounts(months, studentId){
  const agg = {H:0,S:0,I:0,A:0,T:0,total:0};
  months.forEach(m=>{
    const c = studentMonthCounts(m.key, studentId, m.days);
    agg.H+=c.H; agg.S+=c.S; agg.I+=c.I; agg.A+=c.A; agg.T+=c.T; agg.total+=c.total;
  });
  const pct = agg.total===0 ? 0 : (agg.H+agg.T)/agg.total;
  return {...agg, pct};
}

function pctColor(pct){
  if(pct >= 0.9) return "#4C956C";
  if(pct >= 0.75) return "#F4A259";
  return "#E63946";
}

/* ---------------- Navigation ---------------- */
function buildSidebar(){
  const list = document.querySelector(".month-list");
  list.innerHTML = "";
  MONTHS.forEach(m=>{
    const div = document.createElement("div");
    div.className = "nav-item";
    div.dataset.tab = "month:"+m.key;
    div.innerHTML = `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M3 9h18M8 3v3M16 3v3"/></svg>${m.label}`;
    list.appendChild(div);
  });
  document.querySelectorAll(".nav-item").forEach(el=>{
    el.addEventListener("click", ()=>{ setTab(el.dataset.tab); });
  });
}

const TITLES = {
  dashboard: ["Dashboard", "Ringkasan kehadiran tahun ajaran 2026/2027"],
  siswa: ["Data Siswa", "Kelola daftar nama siswa"],
  rekap1: ["Rekap Semester 1", "Juli – Desember 2026"],
  rekap2: ["Rekap Semester 2", "Januari – Juni 2027"],
  rekaptahun: ["Rekap Tahunan", "Gabungan Semester 1 & 2"],
};

function setTab(tab){
  currentTab = tab;
  document.querySelectorAll(".nav-item").forEach(el=>{
    el.classList.toggle("active", el.dataset.tab === tab);
  });
  let title, sub;
  if(tab.startsWith("month:")){
    const m = MONTHS.find(x=>x.key===tab.slice(6));
    title = "Absensi — " + m.label;
    sub = "Klik sel untuk mengubah status kehadiran";
  } else {
    [title, sub] = TITLES[tab];
  }
  document.getElementById("pageTitle").textContent = title;
  document.getElementById("pageSub").textContent = sub;
  render();
  document.getElementById("sidebar").classList.remove("open");
  document.getElementById("content").scrollTop = 0;
}

document.getElementById("menuBtn").addEventListener("click", ()=>{
  document.getElementById("sidebar").classList.toggle("open");
});

/* ---------------- Renderers ---------------- */
function render(){
  const c = document.getElementById("content");
  Object.values(charts).forEach(ch=>ch.destroy());
  charts = {};
  if(currentTab === "dashboard") return renderDashboard(c);
  if(currentTab === "siswa") return renderSiswa(c);
  if(currentTab.startsWith("month:")) return renderMonth(c, currentTab.slice(6));
  if(currentTab === "rekap1") return renderRekap(c, SEM1, "Semester 1");
  if(currentTab === "rekap2") return renderRekap(c, SEM2, "Semester 2");
  if(currentTab === "rekaptahun") return renderRekapTahunan(c);
}

function renderDashboard(c){
  const students = state.students;
  let sumPct = 0, countWithData = 0;
  let totals = {H:0,S:0,I:0,A:0,T:0};
  const monthlyAvg = MONTHS.map(m=>{
    let sum=0, n=0;
    students.forEach(s=>{
      const cc = studentMonthCounts(m.key, s.id, m.days);
      totals.H+=cc.H; totals.S+=cc.S; totals.I+=cc.I; totals.A+=cc.A; totals.T+=cc.T;
      if(cc.total>0){ sum+=cc.pct; n++; }
    });
    return n>0 ? sum/n : 0;
  });
  students.forEach(s=>{
    const r = studentRangeCounts(MONTHS, s.id);
    if(r.total>0){ sumPct += r.pct; countWithData++; }
  });
  const overallPct = countWithData>0 ? sumPct/countWithData : 0;
  const totalAlfa = totals.A;
  const grandTotal = totals.H+totals.S+totals.I+totals.A+totals.T;

  c.innerHTML = `
    <div class="stat-grid">
      <div class="stat-card"><div class="accent-bar" style="background:var(--navy)"></div>
        <div class="label">Total Siswa</div><div class="value">${students.length}</div><div class="sub">terdaftar tahun ini</div></div>
      <div class="stat-card"><div class="accent-bar" style="background:var(--green)"></div>
        <div class="label">Rata-rata Kehadiran</div><div class="value">${(overallPct*100).toFixed(1)}%</div><div class="sub">seluruh tahun ajaran</div></div>
      <div class="stat-card"><div class="accent-bar" style="background:var(--red)"></div>
        <div class="label">Total Alfa</div><div class="value">${totalAlfa}</div><div class="sub">tanpa keterangan</div></div>
      <div class="stat-card"><div class="accent-bar" style="background:var(--amber)"></div>
        <div class="label">Data Terisi</div><div class="value">${grandTotal}</div><div class="sub">entri kehadiran</div></div>
    </div>
    <div class="chart-grid">
      <div class="chart-card">
        <h3>Persentase Kehadiran per Bulan</h3>
        <div class="chart-wrap"><canvas id="barChart"></canvas></div>
      </div>
      <div class="chart-card">
        <h3>Proporsi Kategori (Setahun)</h3>
        <div class="chart-wrap"><canvas id="donutChart"></canvas></div>
      </div>
    </div>
    <div class="card">
      <h3 style="font-family:var(--font-display);font-size:14px;margin:0 0 12px;">5 Siswa dengan Kehadiran Terendah</h3>
      <div id="lowAttendanceList"></div>
    </div>
  `;

  charts.bar = new Chart(document.getElementById("barChart"), {
    type: "bar",
    data: {
      labels: MONTHS.map(m=>m.label.split(" ")[0]),
      datasets: [{
        label: "% Kehadiran",
        data: monthlyAvg.map(v=>+(v*100).toFixed(1)),
        backgroundColor: "#3E92CC",
        borderRadius: 6,
        maxBarThickness: 34,
      }]
    },
    options: {
      responsive:true, maintainAspectRatio:false,
      plugins:{ legend:{display:false} },
      scales:{ y:{ beginAtZero:true, max:100, ticks:{ callback:v=>v+"%" } } }
    }
  });

  const catData = [totals.H, totals.S, totals.I, totals.A, totals.T];
  charts.donut = new Chart(document.getElementById("donutChart"), {
    type: "doughnut",
    data: {
      labels: ["Hadir","Sakit","Izin","Alfa","Terlambat"],
      datasets: [{ data: catData, backgroundColor: CODES.map(k=>CODE_INFO[k].color), borderWidth:2, borderColor:"#fff" }]
    },
    options: { responsive:true, maintainAspectRatio:false, plugins:{ legend:{ position:"bottom", labels:{ boxWidth:10, font:{size:11} } } } }
  });

  const ranked = students.map((s,i)=>({name:studentName(s,i), ...studentRangeCounts(MONTHS, s.id)}))
    .filter(r=>r.total>0).sort((a,b)=>a.pct-b.pct).slice(0,5);
  const listEl = document.getElementById("lowAttendanceList");
  if(ranked.length===0){
    listEl.innerHTML = `<div class="hint">Belum ada data absensi yang diisi.</div>`;
  } else {
    listEl.innerHTML = ranked.map(r=>`
      <div style="display:flex;align-items:center;justify-content:space-between;padding:9px 4px;border-bottom:1px solid var(--border);">
        <span style="font-size:13px;font-weight:500;">${r.name}</span>
        <span class="pct-pill" style="background:${pctColor(r.pct)}">${(r.pct*100).toFixed(0)}%</span>
      </div>`).join("");
  }
}

function renderSiswa(c){
  c.innerHTML = `
    <div class="toolbar">
      <div class="hint" style="margin:0;">Isi nama siswa di sini — otomatis dipakai di semua sheet absensi dan rekap.</div>
      <div style="display:flex;gap:8px;flex-wrap:wrap;">
        <input type="file" id="importFile" accept=".csv,text/csv" style="display:none;">
        <button class="btn btn-ghost" id="importBtn"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3v12M7 10l5 5 5-5"/><path d="M4 19h16"/></svg>Import CSV</button>
        <button class="btn btn-ghost" id="exportBtn"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 15V3M7 8l5-5 5 5"/><path d="M4 19h16"/></svg>Export CSV</button>
        <button class="btn btn-primary" id="addStudentBtn">+ Tambah Siswa</button>
      </div>
    </div>
    <div class="hint" id="importHint" style="margin-top:-8px;">Format CSV: kolom <b>No, Nama, L/P</b> (header boleh ada atau tidak). Import mencocokkan berdasarkan urutan baris — baris ke-1 mengisi Siswa 1, dst. Klik Export dulu untuk mengunduh template berisi data saat ini.</div>
    <div class="table-scroll">
      <table>
        <thead><tr><th style="width:44px;">No</th><th>Nama Siswa</th><th style="width:110px;">L/P</th><th style="width:50px;"></th></tr></thead>
        <tbody id="siswaBody"></tbody>
      </table>
    </div>
  `;
  const body = document.getElementById("siswaBody");
  state.students.forEach((s,idx)=>{
    const tr = document.createElement("tr");
    tr.innerHTML = `
      <td class="no-cell">${idx+1}</td>
      <td><input class="name-input" placeholder="Siswa ${idx+1}" value="${s.name.replace(/"/g,'&quot;')}" data-id="${s.id}"></td>
      <td>
        <select class="gender-select" data-id="${s.id}">
          <option value="" ${s.gender===""?"selected":""}>-</option>
          <option value="L" ${s.gender==="L"?"selected":""}>L</option>
          <option value="P" ${s.gender==="P"?"selected":""}>P</option>
        </select>
      </td>
      <td style="text-align:center;"><span data-id="${s.id}" class="del-btn" style="cursor:pointer;color:var(--red);font-size:16px;" title="Hapus">✕</span></td>
    `;
    body.appendChild(tr);
  });
  body.querySelectorAll(".name-input").forEach(inp=>{
    inp.addEventListener("input", e=>{
      const s = state.students.find(x=>x.id===e.target.dataset.id);
      s.name = e.target.value;
      queueSave();
    });
  });
  body.querySelectorAll(".gender-select").forEach(sel=>{
    sel.addEventListener("change", e=>{
      const s = state.students.find(x=>x.id===e.target.dataset.id);
      s.gender = e.target.value;
      queueSave();
    });
  });
  body.querySelectorAll(".del-btn").forEach(btn=>{
    btn.addEventListener("click", e=>{
      const id = e.target.dataset.id;
      if(!confirm("Hapus siswa ini? Data absensinya juga akan terhapus.")) return;
      state.students = state.students.filter(x=>x.id!==id);
      Object.keys(state.attendance).forEach(mk=>{ delete state.attendance[mk][id]; });
      queueSave();
      renderSiswa(c);
    });
  });
  document.getElementById("addStudentBtn").addEventListener("click", ()=>{
    const n = state.students.length+1;
    state.students.push({id:"s"+Date.now(), name:"", gender:""});
    queueSave();
    renderSiswa(c);
  });

  document.getElementById("exportBtn").addEventListener("click", exportStudentsCSV);
  const fileInput = document.getElementById("importFile");
  document.getElementById("importBtn").addEventListener("click", ()=>fileInput.click());
  fileInput.addEventListener("change", e=>{
    const file = e.target.files[0];
    if(file) importStudentsCSV(file, c);
    fileInput.value = "";
  });
}

function csvEscape(val){
  val = String(val ?? "");
  if(/[",;\n]/.test(val)) return '"' + val.replace(/"/g,'""') + '"';
  return val;
}

function exportStudentsCSV(){
  const rows = [["No","Nama","L/P"]];
  state.students.forEach((s,idx)=>{
    rows.push([idx+1, s.name && s.name.trim() ? s.name : `Siswa ${idx+1}`, s.gender || ""]);
  });
  const csv = "\uFEFF" + rows.map(r=>r.map(csvEscape).join(",")).join("\r\n");
  const blob = new Blob([csv], {type:"text/csv;charset=utf-8;"});
  const url = URL.createObjectURL(blob);
  const a = document.createElement("a");
  a.href = url;
  a.download = "data-siswa.csv";
  document.body.appendChild(a);
  a.click();
  document.body.removeChild(a);
  URL.revokeObjectURL(url);
}

function parseCSVLine(line){
  const out = [];
  let cur = "", inQuotes = false;
  for(let i=0;i<line.length;i++){
    const ch = line[i];
    if(inQuotes){
      if(ch === '"'){
        if(line[i+1] === '"'){ cur += '"'; i++; } else { inQuotes = false; }
      } else { cur += ch; }
    } else {
      if(ch === '"'){ inQuotes = true; }
      else if(ch === "," || ch === ";"){ out.push(cur); cur=""; }
      else { cur += ch; }
    }
  }
  out.push(cur);
  return out.map(v=>v.trim());
}

function importStudentsCSV(file, containerEl){
  const reader = new FileReader();
  reader.onload = e=>{
    const text = e.target.result.replace(/^\uFEFF/, "");
    const lines = text.split(/\r\n|\n|\r/).filter(l=>l.trim().length>0);
    if(lines.length === 0){ alert("File CSV kosong."); return; }

    let rows = lines.map(parseCSVLine);
    let nameCol = 1, genderCol = 2, startIdx = 0;
    const header = rows[0].map(h=>h.toLowerCase());
    const hasHeader = header.some(h=>h.includes("nama"));
    if(hasHeader){
      const nIdx = header.findIndex(h=>h.includes("nama"));
      const gIdx = header.findIndex(h=>h.includes("l/p") || h.includes("gender") || h.includes("jk") || h.includes("kelamin"));
      if(nIdx !== -1) nameCol = nIdx;
      genderCol = gIdx !== -1 ? gIdx : -1;
      startIdx = 1;
    } else if(rows[0].length === 1){
      nameCol = 0; genderCol = -1;
    }

    const dataRows = rows.slice(startIdx).filter(r=>r.some(v=>v.trim().length>0));
    if(dataRows.length === 0){ alert("Tidak ada data siswa yang terbaca dari file ini."); return; }

    const proceed = confirm(`Ditemukan ${dataRows.length} baris data. Baris ke-1 akan mengisi Siswa 1, baris ke-2 mengisi Siswa 2, dst. Siswa yang belum tercakup tidak akan diubah. Lanjutkan?`);
    if(!proceed) return;

    dataRows.forEach((row, i)=>{
      const name = (row[nameCol] || "").trim();
      const genderRaw = genderCol !== -1 ? (row[genderCol] || "").trim().toUpperCase() : "";
      const gender = (genderRaw === "L" || genderRaw === "P") ? genderRaw : "";
      if(state.students[i]){
        state.students[i].name = name;
        if(genderCol !== -1) state.students[i].gender = gender;
      } else {
        state.students.push({id:"s"+Date.now()+i, name, gender});
      }
    });

    queueSave();
    renderSiswa(containerEl);
    alert("Import selesai: " + dataRows.length + " siswa diperbarui.");
  };
  reader.onerror = ()=>alert("Gagal membaca file.");
  reader.readAsText(file, "UTF-8");
}

function renderMonth(c, monthKey){
  const m = MONTHS.find(x=>x.key===monthKey);
  let html = `
    <div class="legend-row">
      ${CODES.map(k=>`<div class="chip"><span class="dot" style="background:${CODE_INFO[k].color}"></span>${k} — ${CODE_INFO[k].label}</div>`).join("")}
    </div>
    <div class="hint">Klik sel harian untuk mengganti status secara berurutan: kosong → H → S → I → A → T → kosong.</div>
    <div class="table-scroll">
    <table><thead><tr>
      <th class="sticky-col no-cell">No</th>
      <th class="sticky-col name-cell">Nama Siswa</th>
      ${Array.from({length:m.days},(_,i)=>`<th style="width:32px;text-align:center;">${i+1}</th>`).join("")}
      <th style="width:56px;">Hadir</th><th style="width:56px;">Sakit</th><th style="width:56px;">Izin</th><th style="width:56px;">Alfa</th><th style="width:56px;">Terlmb</th><th style="width:64px;">%Hadir</th>
    </tr></thead><tbody id="monthBody"></tbody></table>
    </div>
  `;
  c.innerHTML = html;
  const body = document.getElementById("monthBody");
  state.students.forEach((s,idx)=>{
    const tr = document.createElement("tr");
    let cells = `<td class="sticky-col no-cell">${idx+1}</td><td class="sticky-col name-cell">${studentName(s,idx)}</td>`;
    for(let d=1; d<=m.days; d++){
      const code = getAtt(monthKey, s.id, d);
      cells += `<td class="att-td"><div class="att-cell ${code||'blank'}" data-sid="${s.id}" data-day="${d}">${code}</div></td>`;
    }
    const cc = studentMonthCounts(monthKey, s.id, m.days);
    cells += `<td style="text-align:center;">${cc.H}</td><td style="text-align:center;">${cc.S}</td><td style="text-align:center;">${cc.I}</td><td style="text-align:center;">${cc.A}</td><td style="text-align:center;">${cc.T}</td>
      <td style="text-align:center;"><span class="pct-pill" style="background:${pctColor(cc.pct)}">${cc.total? (cc.pct*100).toFixed(0)+"%":"-"}</span></td>`;
    tr.innerHTML = cells;
    body.appendChild(tr);
  });
  body.querySelectorAll(".att-cell").forEach(cell=>{
    cell.addEventListener("click", ()=>{
      const sid = cell.dataset.sid, day = +cell.dataset.day;
      const current = getAtt(monthKey, sid, day);
      const idx = CODES.indexOf(current);
      const next = idx===-1 ? CODES[0] : (idx===CODES.length-1 ? "" : CODES[idx+1]);
      setAtt(monthKey, sid, day, next);
      cell.textContent = next;
      cell.className = "att-cell " + (next || "blank");
      updateRowSummary(cell.closest("tr"), monthKey, sid, m.days);
      queueSave();
    });
  });
}

function updateRowSummary(tr, monthKey, sid, days){
  const cc = studentMonthCounts(monthKey, sid, days);
  const tds = tr.querySelectorAll("td");
  const n = tds.length;
  tds[n-6].textContent = cc.H;
  tds[n-5].textContent = cc.S;
  tds[n-4].textContent = cc.I;
  tds[n-3].textContent = cc.A;
  tds[n-2].textContent = cc.T;
  tds[n-1].innerHTML = `<span class="pct-pill" style="background:${pctColor(cc.pct)}">${cc.total? (cc.pct*100).toFixed(0)+"%":"-"}</span>`;
}

function renderRekap(c, months, label){
  c.innerHTML = `
    <div class="hint">Rekap otomatis dari data absensi ${label}. Siap disalin ke e-Rapor.</div>
    <div class="table-scroll">
    <table><thead><tr>
      <th style="width:44px;">No</th><th>Nama Siswa</th><th>Hadir</th><th>Sakit</th><th>Izin</th><th>Alfa</th><th>Terlmb</th><th>Efektif</th><th>% Kehadiran</th>
    </tr></thead><tbody id="rekapBody"></tbody></table>
    </div>
  `;
  const body = document.getElementById("rekapBody");
  state.students.forEach((s,idx)=>{
    const r = studentRangeCounts(months, s.id);
    const tr = document.createElement("tr");
    tr.innerHTML = `<td class="no-cell">${idx+1}</td><td class="name-cell">${studentName(s,idx)}</td>
      <td style="text-align:center;">${r.H}</td><td style="text-align:center;">${r.S}</td><td style="text-align:center;">${r.I}</td>
      <td style="text-align:center;">${r.A}</td><td style="text-align:center;">${r.T}</td><td style="text-align:center;">${r.total}</td>
      <td style="text-align:center;"><span class="pct-pill" style="background:${pctColor(r.pct)}">${r.total? (r.pct*100).toFixed(1)+"%":"-"}</span></td>`;
    body.appendChild(tr);
  });
}

function renderRekapTahunan(c){
  renderRekap(c, MONTHS, "satu tahun ajaran");
}

/* ---------------- Init ---------------- */
async function init(){
  buildSidebar();
  await loadState();
  setTab("dashboard");
}
init();
</script>
</body>
</html>
