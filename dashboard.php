<?php

session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: signup.php");
    exit();
}

$team_name = $_SESSION['team_name'] ?? 'TEAM';

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ScrimVault · Dashboard</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Rajdhani:wght@400;500;600;700&family=Share+Tech+Mono&display=swap');

:root {
  --bg: #060809;
  --panel: #0e1215;
  --border: #1c2128;
  --accent: #00e5ff;
  --accent2: #ff6b00;
  --green: #00ff88;
  --red: #ff3355;
  --text: #c8d4e0;
  --dim: #3a4a5a;
}

* { margin: 0; padding: 0; box-sizing: border-box; }
body { background: var(--bg); color: var(--text); font-family: 'Rajdhani', sans-serif; min-height: 100vh; }

/* ── HEADER ── */
header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 14px 20px;
  border-bottom: 1px solid var(--border);
  background: var(--panel);
  position: sticky;
  top: 0;
  z-index: 50;
}

.logo {
  font-family: 'Bebas Neue', cursive;
  font-size: 20px;
  letter-spacing: 3px;
  color: var(--accent);
}

.logo span { color: var(--accent2); }

.header-right {
  display: flex;
  align-items: center;
  gap: 12px;
}

.trial-pill {
  font-family: 'Share Tech Mono', monospace;
  font-size: 11px;
  padding: 4px 10px;
  border-radius: 2px;
  letter-spacing: 1px;
}

.trial-pill.active { background: rgba(0,255,136,0.1); color: var(--green); border: 1px solid rgba(0,255,136,0.2); }
.trial-pill.warning { background: rgba(255,107,0,0.1); color: var(--accent2); border: 1px solid rgba(255,107,0,0.2); }
.trial-pill.expired { background: rgba(255,51,85,0.1); color: var(--red); border: 1px solid rgba(255,51,85,0.2); }

.team-name {
  font-size: 14px;
  font-weight: 600;
  color: var(--text);
  letter-spacing: 1px;
}

.logout-btn {
  background: none;
  border: 1px solid var(--border);
  color: var(--dim);
  padding: 4px 10px;
  font-size: 12px;
  cursor: pointer;
  font-family: 'Rajdhani', sans-serif;
  letter-spacing: 1px;
}

.logout-btn:hover { color: var(--red); border-color: var(--red); }

/* ── MAIN ── */
main { padding: 16px; max-width: 900px; margin: 0 auto; }

.month-bar {
  display: flex;
  gap: 8px;
  margin-bottom: 16px;
  align-items: center;
}

.month-bar input {
  background: var(--panel);
  border: 1px solid var(--border);
  color: var(--text);
  padding: 8px 12px;
  font-family: 'Rajdhani', sans-serif;
  font-size: 14px;
  flex: 1;
}

.month-bar button {
  background: var(--accent);
  color: #000;
  border: none;
  padding: 8px 16px;
  font-family: 'Rajdhani', sans-serif;
  font-weight: 700;
  font-size: 14px;
  cursor: pointer;
  letter-spacing: 1px;
}

.stats-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 8px;
  margin-bottom: 16px;
}

.stat-card {
  background: var(--panel);
  border: 1px solid var(--border);
  padding: 14px;
}

.stat-label { font-size: 10px; letter-spacing: 2px; color: var(--dim); text-transform: uppercase; margin-bottom: 4px; font-family: 'Share Tech Mono', monospace; }
.stat-value { font-family: 'Share Tech Mono', monospace; font-size: 22px; font-weight: 700; }
.stat-card.income .stat-value { color: var(--green); }
.stat-card.expense .stat-value { color: var(--red); }
.stat-card.net .stat-value { color: var(--accent); }
.stat-card.salary .stat-value { color: var(--accent2); }

.section-box {
  background: var(--panel);
  border: 1px solid var(--border);
  margin-bottom: 12px;
  overflow: hidden;
}

.section-head {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 10px 14px;
  background: #0a0d10;
  border-bottom: 1px solid var(--border);
}

.section-head h3 {
  font-size: 12px;
  letter-spacing: 2px;
  text-transform: uppercase;
  color: var(--accent);
  font-family: 'Share Tech Mono', monospace;
}

.add-btn {
  background: transparent;
  border: 1px solid var(--accent);
  color: var(--accent);
  padding: 4px 12px;
  font-family: 'Rajdhani', sans-serif;
  font-size: 12px;
  font-weight: 700;
  cursor: pointer;
  letter-spacing: 1px;
}

.add-btn:hover { background: var(--accent); color: #000; }

.form-row {
  display: none;
  padding: 12px 14px;
  gap: 8px;
  flex-wrap: wrap;
  border-bottom: 1px solid var(--border);
  background: #070a0c;
}

.form-row.open { display: flex; }

.form-row input, .form-row select {
  background: var(--bg);
  border: 1px solid var(--border);
  color: var(--text);
  padding: 8px 10px;
  font-family: 'Rajdhani', sans-serif;
  font-size: 14px;
  flex: 1;
  min-width: 110px;
  outline: none;
}

.form-row input:focus, .form-row select:focus { border-color: var(--accent); }

.form-row button {
  background: var(--green);
  color: #000;
  border: none;
  padding: 8px 16px;
  font-family: 'Rajdhani', sans-serif;
  font-weight: 700;
  font-size: 14px;
  cursor: pointer;
}

.entries { padding: 0; }

.entry-row {
  display: flex;
  align-items: center;
  padding: 10px 14px;
  border-bottom: 1px solid #070a0c;
  font-size: 14px;
}

.entry-row:last-child { border-bottom: none; }
.e-label { flex: 1; color: var(--text); }
.e-date { font-family: 'Share Tech Mono', monospace; font-size: 11px; color: var(--dim); margin: 0 10px; }
.e-amount { font-family: 'Share Tech Mono', monospace; font-weight: 700; min-width: 70px; text-align: right; }
.e-amount.pos { color: var(--green); }
.e-amount.neg { color: var(--red); }
.e-del { background: none; border: none; color: var(--dim); cursor: pointer; margin-left: 8px; font-size: 16px; }
.e-del:hover { color: var(--red); }
.empty { padding: 14px; text-align: center; font-size: 12px; color: var(--dim); letter-spacing: 1px; font-family: 'Share Tech Mono', monospace; }

.salary-grid { display: grid; grid-template-columns: 1fr 1fr; }

.player-row {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 12px 14px;
  border-bottom: 1px solid #070a0c;
  border-right: 1px solid #070a0c;
}

.player-row:nth-child(even) { border-right: none; }
.player-row:nth-last-child(-n+2) { border-bottom: none; }
.p-name { font-size: 14px; font-weight: 700; }
.p-role { font-size: 10px; color: var(--dim); letter-spacing: 1px; }

.toggle-wrap { display: flex; align-items: center; gap: 6px; cursor: pointer; }
.toggle-wrap input { display: none; }
.toggle-pill { width: 36px; height: 18px; background: var(--border); border-radius: 9px; position: relative; transition: background 0.2s; }
.toggle-pill::after { content: ''; position: absolute; width: 14px; height: 14px; background: var(--dim); border-radius: 50%; top: 2px; left: 2px; transition: all 0.2s; }
.toggle-wrap input:checked + .toggle-pill { background: var(--green); }
.toggle-wrap input:checked + .toggle-pill::after { left: 20px; background: #000; }
.toggle-label { font-family: 'Share Tech Mono', monospace; font-size: 11px; color: var(--dim); }
.toggle-wrap input:checked ~ .toggle-label { color: var(--green); }

</style>
</head>
<body>

<!-- HEADER -->
<header>
  <div class="logo">SCRIM<span>VAULT</span></div>
  <div class="header-right">
    <div class="trial-pill active" id="trial-pill">LOADING...</div>
    <div class="team-name" id="team-display">
    <?php echo htmlspecialchars($team_name); ?>
</div>
    <button class="logout-btn"onclick="window.location.href='logout.php'">EXIT</button>
  </div>
</header>

<main>
  <div class="month-bar">
    <input type="month" id="month-picker">
  </div>

  <!-- STATS -->
  <div class="stats-grid">
    <div class="stat-card income"><div class="stat-label">Total Income</div><div class="stat-value" id="s-income">₹0</div></div>
    <div class="stat-card expense"><div class="stat-label">Expenses</div><div class="stat-value" id="s-expense">₹0</div></div>
    <div class="stat-card net"><div class="stat-label">Net Balance</div><div class="stat-value" id="s-net">₹0</div></div>
    <div class="stat-card salary"><div class="stat-label">Salary Due</div><div class="stat-value" id="s-salary">₹0</div></div>
  </div>

  <!-- SCRIMS -->
  <div class="section-box">
    <div class="section-head">
      <h3>🎮 Scrim Income</h3>
      <button class="add-btn" onclick="toggleForm('f-scrim')">+ ADD</button>
    </div>
    <div class="form-row" id="f-scrim">
      <input type="date" id="f-s-date">
      <select id="f-s-type">
        <option value="">Lobby</option>
        <option value="45">₹45 Entry</option>
        <option value="55">₹55 Entry</option>
        <option value="60">₹60 Entry</option>
        <option value="200">₹200 Entry</option>
      </select>
      <select id="f-s-finish">
        <option value="210">1st · ₹210</option>
        <option value="150">2nd · ₹150</option>
        <option value="90">3rd · ₹90</option>
        <option value="0">No Prize</option>
      </select>
      <input type="number" id="f-s-entry" placeholder="Entry ₹" min="0">
      <button onclick="addScrim()">SAVE</button>
    </div>
    <div class="entries" id="l-scrim"><div class="empty">NO ENTRIES</div></div>
  </div>

  <!-- TOURNAMENTS -->
  <div class="section-box">
    <div class="section-head">
      <h3>🏆 Tournament Income</h3>
      <button class="add-btn" onclick="toggleForm('f-tourney')">+ ADD</button>
    </div>
    <div class="form-row" id="f-tourney">
      <input type="date" id="f-t-date">
      <input type="text" id="f-t-name" placeholder="Tournament Name">
      <input type="number" id="f-t-prize" placeholder="Prize ₹" min="0">
      <input type="number" id="f-t-entry" placeholder="Entry ₹" min="0">
      <button onclick="addTourney()">SAVE</button>
    </div>
    <div class="entries" id="l-tourney"><div class="empty">NO ENTRIES</div></div>
  </div>

  <!-- EXPENSES -->
  <div class="section-box">
    <div class="section-head">
      <h3>📤 Expenses</h3>
      <button class="add-btn" onclick="toggleForm('f-expense')">+ ADD</button>
    </div>
    <div class="form-row" id="f-expense">
      <input type="date" id="f-e-date">
      <input type="text" id="f-e-label" placeholder="Description">
      <input type="number" id="f-e-amount" placeholder="Amount ₹" min="0">
      <button onclick="addExpense()">SAVE</button>
    </div>
    <div class="entries" id="l-expense"><div class="empty">NO ENTRIES</div></div>
  </div>

  <!-- SALARIES -->
  <div class="section-box">
    <div class="section-head">
      <h3>💸 Player Salaries</h3>
      <span style="font-family:'Share Tech Mono',monospace;font-size:11px;color:var(--dim);" id="salary-status">0/4 PAID</span>
    </div>
    <div class="salary-grid" id="salary-grid"></div>
  </div>
</main>

<script>
// ── AUTH & TRIAL CHECK ──
const user = {
    email: "<?php echo $_SESSION['email'] ?? ''; ?>",
    teamName: "<?php echo $_SESSION['team_name'] ?? 'TEAM'; ?>"
};

document.getElementById('team-display').textContent = user?.teamName || 'TEAM';

const pill = document.getElementById('trial-pill');

if (pill) {
    pill.textContent = 'ACTIVE';
    pill.className = 'trial-pill active';
}

// ── DATA ──
let currentMonth =
localStorage.getItem('selectedMonth')
||
new Date().toISOString().slice(0,7);

let data = {
    scrims: [],
    tourneys: [],
    expenses: [],
    salaryPaid: {}
};

document.getElementById('month-picker').value =
currentMonth;

const monthPicker = document.getElementById('month-picker');

monthPicker.addEventListener('input', function () {

    currentMonth = this.value;

    localStorage.setItem(
        'selectedMonth',
        currentMonth
    );

    loadDashboard();
});

// Load player names from user data if set
if (user.players) {
  user.players.forEach((p, i) => { if (PLAYERS[i]) PLAYERS[i].name = p; });
}

function toggleForm(id) { document.getElementById(id).classList.toggle('open'); }

function addScrim() {

    const date = document.getElementById('f-s-date').value;
    const type = document.getElementById('f-s-type').value;
    const finish = document.getElementById('f-s-finish').value;
    const entryFee = document.getElementById('f-s-entry').value;

    if (!date || !type) {
        alert("Missing fields");
        return;
    }

    const formData = new FormData();
    formData.append("scrim_date", date);
    formData.append("scrim_type", type);
    formData.append("finish", finish);
    formData.append("entry_fee", entryFee);

    fetch("../API/add_scrim.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.json())
    .then(data => {

        if (data.success) {

    document.getElementById('f-s-date').value = '';
    document.getElementById('f-s-entry').value = '';

    document.getElementById('f-scrim').classList.remove('open');

    currentMonth = date.substring(0,7);

localStorage.setItem(
    'selectedMonth',
    currentMonth
);

document.getElementById('month-picker').value =
currentMonth;

loadDashboard();
} else {
            alert(data.error || "Failed");
        }
    })
    .catch(err => console.error(err));
}

function addTourney() {

    const date =
    document.getElementById('f-t-date').value;

    const name =
    document.getElementById('f-t-name').value;

    const prize =
    document.getElementById('f-t-prize').value;

    const entry =
    document.getElementById('f-t-entry').value;

    const formData = new FormData();

    formData.append("tournament_date", date);
    formData.append("tournament_name", name);
    formData.append("prize", prize);
    formData.append("entry_fee", entry);

    fetch("../API/add_tournament.php", {
        method: "POST",
        body: formData
    })
    .then(res=>res.json())
    .then(data=>{

        if(data.success){

            document.getElementById('f-tourney')
            .classList.remove('open');

            currentMonth = date.substring(0,7);

localStorage.setItem(
    'selectedMonth',
    currentMonth
);

document.getElementById('month-picker').value =
currentMonth;

loadDashboard();

        }else{

            alert(data.error);
        }
    });
}

function addExpense() {

    const date =
    document.getElementById('f-e-date').value;

    const name =
    document.getElementById('f-e-label').value;

    const amount =
    document.getElementById('f-e-amount').value;

    const formData = new FormData();

    formData.append("expense_date", date);
    formData.append("expense_name", name);
    formData.append("amount", amount);

    fetch("../API/add_expense.php", {
        method:"POST",
        body:formData
    })
    .then(res=>res.json())
    .then(data=>{

        if(data.success){

            document.getElementById('f-expense')
            .classList.remove('open');

            currentMonth = date.substring(0,7);

localStorage.setItem(
    'selectedMonth',
    currentMonth
);

document.getElementById('month-picker').value =
currentMonth;

loadDashboard();

        }else{

            alert(data.error);
        }
    });
}

function del(type,id){

    const formData = new FormData();
    formData.append("id",id);

    let url = "";

    if(type==="scrims"){
        url="../API/delete_scrim.php";
    }

    if(type==="tourneys"){
        url="../API/delete_tournament.php";
    }

    if(type==="expenses"){
        url="../API/delete_expense.php";
    }

    fetch(url,{
        method:"POST",
        body:formData
    })
    .then(res=>res.json())
    .then(data=>{

        if(data.success){
            loadDashboard();
        }else{
            alert("Delete failed");
        }

    });
}

function toggleSalary(playerName){

    const paid =
    data.salaryPaid[playerName] ? 0 : 1;

    const formData = new FormData();

    formData.append("player_name", playerName);
    formData.append("paid", paid);
    formData.append("month_key", currentMonth);

    fetch("../API/update_salary.php",{
        method:"POST",
        body:formData
    })
    .then(res=>res.json())
    .then(data=>{

        if(data.success){

            loadDashboard();

        }else{

            alert(data.error);
        }
    });
}

const PLAYERS = [
    {
        name: "Player 1",
        role: "IGL"
    },
    {
        name: "Player 2",
        role: "Assaulter"
    },
    {
        name: "Player 3",
        role: "Support"
    },
    {
        name: "Player 4",
        role: "Sniper"
    }
];

function render() {

console.log(data);
console.log(data.scrims);
console.log(data.tourneys);
console.log(data.expenses);

  // Scrims
  const sl = document.getElementById('l-scrim');

sl.innerHTML = data.scrims.length
? data.scrims.map(s => `
    <div class="entry-row">
        <span class="e-label">${s.scrim_type}</span>
        <span class="e-date">${s.scrim_date}</span>
        <span class="e-amount ${(s.finish - s.entry_fee) >= 0 ? 'pos' : 'neg'}">
        ₹${(s.finish - s.entry_fee)}
        </span>

        <button class="e-del" onclick="del('scrims',${s.id})">×</button>
    </div>
`).join('')
: '<div class="empty">NO ENTRIES</div>';

  // Tourneys
  const tl = document.getElementById('l-tourney');

tl.innerHTML = data.tourneys.length
? data.tourneys.map(t => `
    <div class="entry-row">
        <span class="e-label">${t.tournament_name}</span>
        <span class="e-date">${t.tournament_date}</span>

        <span class="e-amount ${(t.prize - t.entry_fee) >= 0 ? 'pos' : 'neg'}">
            ₹${(t.prize - t.entry_fee) >= 0 ? '+' : ''}${t.prize - t.entry_fee}
        </span>

        <button class="e-del" onclick="del('tourneys',${t.id})">×</button>
    </div>
`).join('')
: '<div class="empty">NO ENTRIES</div>';

// Expenses

const el = document.getElementById('l-expense');

el.innerHTML = data.expenses.length
? data.expenses.map(e => `
<div class="entry-row">
    <span class="e-label">${e.expense_name}</span>
    <span class="e-date">${e.expense_date}</span>
    <span class="e-amount neg">-₹${e.amount}</span>
    <button class="e-del" onclick="del('expenses',${e.id})">×</button>
</div>
`).join('')
: '<div class="empty">NO ENTRIES</div>';

  // Totals
  const income = data.scrims.reduce((s,x)=>s+parseInt(x.finish || 0),0) + data.tourneys.reduce((s,x)=>s+parseInt(x.prize || 0),0);
  const entryTotal = data.scrims.reduce((s,x)=>s+parseInt(x.entry_fee || 0),0) + data.tourneys.reduce((s,x)=>s+parseInt(x.entry_fee || 0),0);
  const expenses = data.expenses.reduce((s,x)=>s+x.amount,0) + entryTotal;
  const net = income - expenses;

  document.getElementById('s-income').textContent = '₹' + income.toLocaleString('en-IN');
  document.getElementById('s-expense').textContent = '₹' + expenses.toLocaleString('en-IN');
  document.getElementById('s-net').textContent = (net>=0?'₹+':'₹') + net.toLocaleString('en-IN');
  document.getElementById('s-net').style.color = net >= 0 ? 'var(--green)' : 'var(--red)';

  // Salary grid
  const paidCount = PLAYERS.filter(p=>data.salaryPaid[p.name]).length;
  document.getElementById('salary-status').textContent = `${paidCount}/4 PAID`;
  document.getElementById('salary-grid').innerHTML = PLAYERS.map(p=>`
    <div class="player-row">
      <div><div class="p-name">${p.name}</div><div class="p-role">${p.role}</div></div>
      <label class="toggle-wrap">
        <input type="checkbox" ${data.salaryPaid[p.name]?'checked':''} onchange="toggleSalary('${p.name}')">
        <div class="toggle-pill"></div>
        <span class="toggle-label">${data.salaryPaid[p.name]?'PAID':'DUE'}</span>
      </label>
    </div>`).join('');
}

function logout() {window.location.href = 'logout.php';}

function loadDashboard() {

    fetch(`/Team-Finance-Tracker/API/get_dashboard.php?month=${currentMonth}`)

    .then(response => response.json())

    .then(result => {

        data.scrims = result.scrims || [];
        data.tourneys = result.tournaments || [];
        data.expenses = result.expenses || [];

        data.salaryPaid = {};

        (result.salaries || []).forEach(row => {
            data.salaryPaid[row.player_name] =
            row.paid == 1;
        });

        render();
    });
}
loadDashboard();

</script>
</body>
</html>