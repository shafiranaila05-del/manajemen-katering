:root {
  --green: #357230;
  --green-dark: #245526;
  --background: #F3F5F1;
  --white: #FFFFFF;
  --text: #252525;
  --muted: #666666;
  --line: #DCE3DA;
  --green-soft: #EAF1E7;
  --danger: #9B5148;
  --shadow: 0 10px 28px rgba(36, 85, 38, .08);
}

* { box-sizing: border-box; }
html { scroll-behavior: smooth; }
body {
  margin: 0;
  background: var(--background);
  color: var(--text);
  font-family: "Segoe UI", Arial, sans-serif;
  line-height: 1.55;
}
button, input, select, textarea { font: inherit; }
button, a { -webkit-tap-highlight-color: transparent; }

.login-page {
  min-height: 100vh;
  display: grid;
  place-items: center;
  padding: 24px;
  background: var(--background);
}
.login-shell {
  width: min(900px, 100%);
  display: grid;
  grid-template-columns: .95fr 1.05fr;
  overflow: hidden;
  background: var(--white);
  border: 1px solid var(--line);
  border-radius: 22px;
  box-shadow: var(--shadow);
}
.login-panel {
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  padding: 42px;
  background: var(--green);
  color: var(--white);
}
.login-panel .brand-mark { background: var(--white); color: var(--green-dark); }
.login-panel h2 { margin: 0 0 10px; font-size: 31px; line-height: 1.2; }
.login-panel p { margin: 0; color: rgba(255,255,255,.82); }
.login-panel-bottom { margin-top: 60px; padding-top: 22px; border-top: 1px solid rgba(255,255,255,.22); font-size: 13px; }
.login-card { display: flex; flex-direction: column; justify-content: center; padding: 48px; }
.brand-mark {
  width: 52px;
  height: 52px;
  display: grid;
  place-items: center;
  border-radius: 15px;
  background: var(--green);
  color: var(--white);
  font-size: 25px;
  font-weight: 750;
}
.login-card h1 { margin: 22px 0 8px; font-size: 32px; }
.login-card > p { margin: 0 0 26px; color: var(--muted); }

label {
  display: grid;
  gap: 7px;
  margin-bottom: 17px;
  color: var(--text);
  font-size: 14px;
  font-weight: 650;
}
input, select, textarea {
  width: 100%;
  min-height: 46px;
  padding: 11px 14px;
  border: 1px solid #CCD6C9;
  border-radius: 10px;
  outline: none;
  background: var(--white);
  color: var(--text);
  transition: border-color .2s, box-shadow .2s;
}
textarea { min-height: 105px; resize: vertical; }
input:focus, select:focus, textarea:focus {
  border-color: var(--green);
  box-shadow: 0 0 0 3px rgba(53, 114, 48, .13);
}

.btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  min-height: 42px;
  padding: 10px 17px;
  border: 0;
  border-radius: 10px;
  cursor: pointer;
  font-weight: 650;
  text-decoration: none;
  transition: transform .15s, background .15s, box-shadow .15s;
}
.btn:hover { transform: translateY(-1px); }
.btn-primary { background: var(--green); color: var(--white); box-shadow: 0 6px 15px rgba(53,114,48,.16); }
.btn-primary:hover { background: var(--green-dark); }
.btn-secondary { background: var(--green-soft); color: var(--green-dark); }
.btn-secondary:hover { background: #DCE8D8; }
.btn-danger { background: #F4E8E6; color: var(--danger); }

.sidebar {
  position: fixed;
  inset: 0 auto 0 0;
  z-index: 20;
  width: 244px;
  display: flex;
  flex-direction: column;
  padding: 26px 16px 20px;
  background: var(--green);
  color: var(--white);
}
.brand {
  display: flex;
  align-items: center;
  gap: 11px;
  padding: 0 10px 28px;
  color: var(--white);
  font-size: 19px;
}
.brand-mark-small {
  width: 42px;
  height: 42px;
  display: grid;
  place-items: center;
  border: 1px solid rgba(255,255,255,.6);
  border-radius: 12px;
  background: var(--white);
  color: var(--green-dark);
  font-size: 20px;
  font-weight: 750;
}
.brand-text { display: grid; line-height: 1.15; }
.brand-text span { color: rgba(255,255,255,.68); font-size: 10px; letter-spacing: .08em; text-transform: uppercase; }

.sidebar nav { display: grid; gap: 7px; }
.sidebar nav a {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 12px 13px;
  border-radius: 10px;
  color: var(--white);
  text-decoration: none;
  font-weight: 550;
  transition: background .2s, transform .2s;
}
.sidebar nav a:hover { background: rgba(255,255,255,.12); transform: translateX(2px); }
.sidebar nav a.active { background: var(--green-dark); font-weight: 700; }
.nav-icon { width: 20px; height: 20px; display: grid; place-items: center; flex: 0 0 auto; }
.nav-icon svg { width: 20px; height: 20px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
.sidebar-footer {
  margin-top: auto;
  padding: 18px 12px 0;
  border-top: 1px solid rgba(255,255,255,.2);
  color: rgba(255,255,255,.72);
  font-size: 13px;
}
.sidebar-footer strong { display: block; color: var(--white); font-size: 14px; }
.sidebar-footer a { display: inline-flex; margin-top: 9px; color: var(--white); font-weight: 700; text-decoration: none; }

.main-content {
  min-height: 100vh;
  margin-left: 244px;
  padding: 28px 34px 48px;
  background: var(--background);
}
.topbar { display: flex; align-items: center; justify-content: space-between; margin-bottom: 25px; }
.topbar-greeting { display: grid; text-align: right; }
.topbar-greeting small { color: var(--muted); }
.topbar-greeting strong { font-size: 15px; }
.menu-toggle {
  display: none;
  width: 43px;
  height: 43px;
  border: 1px solid var(--line);
  border-radius: 10px;
  background: var(--white);
  color: var(--green-dark);
  font-size: 22px;
  cursor: pointer;
}

.page-section { display: none; }
.page-section.active { display: block; animation: reveal .22s ease; }
@keyframes reveal { from { opacity: 0; transform: translateY(5px); } to { opacity: 1; transform: none; } }

.dashboard-header {
  display: flex;
  align-items: flex-end;
  justify-content: space-between;
  gap: 20px;
  margin-bottom: 22px;
  padding: 28px;
  border-radius: 18px;
  background: var(--green);
  color: var(--white);
  box-shadow: var(--shadow);
}
.dashboard-header h1 { margin: 0 0 8px; font-size: clamp(30px, 4vw, 43px); line-height: 1.12; }
.dashboard-header p { margin: 0; color: rgba(255,255,255,.82); }
.petugas-chip {
  flex: 0 0 auto;
  padding: 10px 14px;
  border: 1px solid rgba(255,255,255,.28);
  border-radius: 11px;
  background: rgba(255,255,255,.1);
  font-size: 13px;
}
.petugas-chip strong { display: block; margin-top: 2px; font-size: 15px; }

.section-heading {
  display: flex;
  align-items: flex-end;
  justify-content: space-between;
  gap: 20px;
  margin-bottom: 20px;
}
.section-heading h1, .page-section > h1 { margin: 0; font-size: clamp(27px, 3vw, 36px); line-height: 1.2; }
.section-heading p, .page-section > p { margin: 7px 0 0; color: var(--muted); }

.stats-grid, .card-grid, .menu-grid, .dashboard-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
  gap: 16px;
  margin-top: 18px;
}
.stat-card, .card, .panel, .menu-card, .summary-card {
  background: var(--white);
  border: 1px solid var(--line);
  border-radius: 15px;
  box-shadow: 0 5px 18px rgba(36,85,38,.04);
}
.stat-card { position: relative; padding: 21px; overflow: hidden; }
.stat-card::before {
  content: "";
  position: absolute;
  top: 0;
  left: 0;
  width: 4px;
  height: 100%;
  background: var(--green);
}
.stat-card span { color: var(--muted); font-size: 14px; }
.stat-card strong { display: block; margin-top: 8px; color: var(--green-dark); font-size: 33px; line-height: 1; }

.dashboard-grid { grid-template-columns: 1.15fr .85fr; margin-top: 24px; }
.summary-card { padding: 22px; }
.summary-card-header { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; margin-bottom: 15px; }
.summary-card h2 { margin: 0; font-size: 20px; }
.summary-card p { margin: 5px 0 0; color: var(--muted); font-size: 13px; }
.activity-list, .favorite-list { display: grid; gap: 10px; }
.activity-item, .favorite-item {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
  padding: 13px;
  border-radius: 11px;
  background: var(--background);
}
.activity-item strong, .favorite-item strong { display: block; font-size: 14px; }
.activity-item small, .favorite-item small { color: var(--muted); font-size: 12px; }
.activity-item .status { flex: 0 0 auto; }
.favorite-item-icon {
  width: 36px;
  height: 36px;
  display: grid;
  place-items: center;
  flex: 0 0 auto;
  border-radius: 10px;
  background: var(--green-soft);
  color: var(--green-dark);
  font-weight: 750;
}
.favorite-item-copy { flex: 1; }
.favorite-item-price { color: var(--green-dark); font-weight: 700; font-size: 13px; white-space: nowrap; }

.panel { margin: 18px 0; padding: 24px; }
.form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 18px; }
.form-grid label { margin-bottom: 0; }
.panel-actions { display: flex; flex-wrap: wrap; gap: 9px; margin-top: 10px; }

.table-wrap { overflow-x: auto; margin-top: 18px; border: 1px solid var(--line); border-radius: 15px; background: var(--white); }
table { width: 100%; min-width: 720px; border-collapse: collapse; }
th, td { padding: 15px 16px; text-align: left; border-bottom: 1px solid #E8ECE7; vertical-align: middle; }
th { background: #F7F9F6; color: var(--muted); font-size: 13px; font-weight: 700; }
td { font-size: 14px; }
tbody tr:last-child td { border-bottom: 0; }
tbody tr:hover { background: #FAFBF9; }
td small { color: var(--muted); }

.menu-grid { grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); }
.menu-card { overflow: hidden; transition: transform .2s, box-shadow .2s; }
.menu-card:hover { transform: translateY(-3px); box-shadow: var(--shadow); }
.menu-card-icon {
  height: 92px;
  display: grid;
  place-items: center;
  background: var(--green-soft);
  color: var(--green-dark);
}
.menu-card-icon svg { width: 44px; height: 44px; fill: none; stroke: currentColor; stroke-width: 1.6; stroke-linecap: round; stroke-linejoin: round; }
.menu-card-body { padding: 17px; }
.menu-card-top { display: flex; justify-content: space-between; gap: 12px; align-items: flex-start; }
.menu-card h3 { margin: 0; font-size: 18px; }
.menu-card .category { margin: 4px 0 12px; color: var(--muted); font-size: 13px; text-transform: capitalize; }
.menu-card .price { color: var(--green-dark); font-weight: 750; white-space: nowrap; }
.menu-card .allergens { min-height: 20px; margin: 0 0 14px; color: var(--muted); font-size: 13px; }
.menu-card-actions { display: flex; flex-wrap: wrap; gap: 8px; }
.menu-card-actions .btn { min-height: 37px; padding: 8px 12px; font-size: 13px; }

.card { padding: 20px; }
.card h3 { margin: 0 0 7px; font-size: 18px; }
.card p { margin: 6px 0; color: var(--muted); }
.card-header { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; }
.card-meta { display: grid; gap: 8px; margin: 14px 0; }
.card-meta span { color: var(--muted); font-size: 13px; }
.card-menu-list { padding: 12px; border-radius: 10px; background: var(--green-soft); color: var(--green-dark); font-size: 14px; }

.status {
  display: inline-flex;
  align-items: center;
  width: fit-content;
  padding: 5px 9px;
  border-radius: 20px;
  background: #E8EEE6;
  color: var(--green-dark);
  font-size: 12px;
  font-weight: 700;
  text-transform: capitalize;
}
.status-baru { background: #E8EDE5; color: var(--green-dark); }
.status-dimasak { background: #DCE9D8; color: var(--green-dark); }
.status-dikirim { background: #E1EEE0; color: var(--green-dark); }
.status-batal { background: #F3E2DF; color: var(--danger); }

.alert { padding: 13px 15px; margin: 12px 0; border: 1px solid #E6C8C3; border-radius: 10px; background: #F9ECEA; color: #7E4039; }
.alert.success { border-color: #C9DBC6; background: #EFF6ED; color: var(--green-dark); }
.hidden { display: none !important; }
.muted { color: var(--muted); }

.search-form { display: flex; gap: 10px; max-width: 620px; margin-top: 18px; }
.search-form input { flex: 1; }
.order-item-row { display: grid; grid-template-columns: 1fr 110px 42px; gap: 10px; margin-bottom: 10px; }
.remove-item { border: 0; border-radius: 10px; background: #F4E8E6; color: var(--danger); cursor: pointer; font-size: 18px; }

.ai-layout { display: grid; grid-template-columns: .72fr 1.28fr; gap: 22px; margin-top: 20px; }
.ai-intro {
  min-height: 345px;
  display: flex;
  flex-direction: column;
  justify-content: flex-end;
  padding: 28px;
  border-radius: 18px;
  background: var(--green);
  color: var(--white);
}
.ai-symbol { width: 68px; height: 68px; display: grid; place-items: center; margin-bottom: auto; border: 1px solid rgba(255,255,255,.3); border-radius: 18px; background: rgba(255,255,255,.1); font-size: 30px; }
.ai-intro h2 { margin: 0 0 8px; font-size: 26px; }
.ai-intro p { margin: 0; color: rgba(255,255,255,.82); }
.ai-form { margin: 0; }
.ai-form label:first-child { margin-bottom: 18px; }
.ai-results { margin-top: 22px; }
.ai-result { border-left: 4px solid var(--green); }
.ai-result .btn { margin-top: 12px; }
.empty-state { grid-column: 1 / -1; padding: 28px; border: 1px dashed #BCC8BA; border-radius: 14px; background: #FAFBF9; color: var(--muted); text-align: center; }

@media (max-width: 900px) {
  .sidebar { width: 238px; transform: translateX(-100%); transition: transform .25s ease; box-shadow: 18px 0 45px rgba(36,85,38,.18); }
  .sidebar.open { transform: none; }
  .main-content { margin-left: 0; padding: 22px; }
  .menu-toggle { display: block; }
  .topbar-greeting { margin-left: auto; }
  .dashboard-grid, .ai-layout { grid-template-columns: 1fr; }
  .ai-intro { min-height: 230px; }
}

@media (max-width: 620px) {
  .login-shell { grid-template-columns: 1fr; }
  .login-panel { min-height: 230px; padding: 28px; }
  .login-panel-bottom { margin-top: 30px; }
  .login-card { padding: 30px 24px; }
  .main-content { padding: 16px; }
  .dashboard-header { align-items: flex-start; flex-direction: column; padding: 24px; }
  .section-heading { align-items: flex-start; flex-direction: column; }
  .section-heading .btn { width: 100%; }
  .stats-grid, .card-grid, .menu-grid { grid-template-columns: 1fr; }
  .panel { padding: 18px; }
  .search-form { flex-direction: column; }
  .order-item-row { grid-template-columns: 1fr 86px 40px; }
  .topbar-greeting small { display: none; }
}
