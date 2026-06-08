<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ScrimVault · Sign Up</title>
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

body {
  background: var(--bg);
  color: var(--text);
  font-family: 'Rajdhani', sans-serif;
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 24px;
  position: relative;
  overflow: hidden;
}

body::before {
  content: '';
  position: fixed;
  inset: 0;
  background-image:
    linear-gradient(rgba(0,229,255,0.02) 1px, transparent 1px),
    linear-gradient(90deg, rgba(0,229,255,0.02) 1px, transparent 1px);
  background-size: 40px 40px;
  pointer-events: none;
}

.glow-orb {
  position: fixed;
  width: 400px; height: 400px;
  border-radius: 50%;
  background: radial-gradient(circle, rgba(0,229,255,0.06) 0%, transparent 70%);
  top: -100px; left: -100px;
  pointer-events: none;
}

.card {
  background: var(--panel);
  border: 1px solid var(--border);
  width: 100%;
  max-width: 420px;
  position: relative;
  z-index: 1;
  animation: fadeUp 0.5s ease forwards;
}

@keyframes fadeUp {
  from { opacity: 0; transform: translateY(16px); }
  to { opacity: 1; transform: translateY(0); }
}

.card-header {
  padding: 28px 28px 20px;
  border-bottom: 1px solid var(--border);
  text-align: center;
}

.logo {
  font-family: 'Bebas Neue', cursive;
  font-size: 28px;
  letter-spacing: 4px;
  color: var(--accent);
  text-shadow: 0 0 20px rgba(0,229,255,0.3);
  margin-bottom: 4px;
}

.logo span { color: var(--accent2); }

.card-tabs {
  display: flex;
  border-bottom: 1px solid var(--border);
}

.tab {
  flex: 1;
  padding: 14px;
  text-align: center;
  font-size: 14px;
  font-weight: 700;
  letter-spacing: 2px;
  text-transform: uppercase;
  cursor: pointer;
  color: var(--dim);
  border-bottom: 2px solid transparent;
  transition: all 0.2s;
  background: none;
  border-top: none;
  border-left: none;
  border-right: none;
  font-family: 'Rajdhani', sans-serif;
}

.tab.active {
  color: var(--accent);
  border-bottom-color: var(--accent);
  background: rgba(0,229,255,0.04);
}

.card-body { padding: 28px; }

.form-group { margin-bottom: 16px; }

.form-label {
  display: block;
  font-size: 11px;
  letter-spacing: 2px;
  color: var(--dim);
  text-transform: uppercase;
  margin-bottom: 6px;
  font-family: 'Share Tech Mono', monospace;
}

.form-input {
  width: 100%;
  background: rgba(0,0,0,0.3);
  border: 1px solid var(--border);
  color: var(--text);
  padding: 12px 14px;
  font-family: 'Rajdhani', sans-serif;
  font-size: 15px;
  font-weight: 500;
  transition: border-color 0.2s;
  outline: none;
  border-radius: 0;
}

.form-input:focus { border-color: var(--accent); background: rgba(0,229,255,0.03); }
.form-input::placeholder { color: var(--dim); }

.form-input.error { border-color: var(--red); }

.error-msg {
  font-size: 12px;
  color: var(--red);
  margin-top: 4px;
  font-family: 'Share Tech Mono', monospace;
  display: none;
}

.error-msg.show { display: block; }

.submit-btn {
  width: 100%;
  background: var(--accent);
  color: #000;
  border: none;
  padding: 14px;
  font-family: 'Rajdhani', sans-serif;
  font-weight: 700;
  font-size: 16px;
  letter-spacing: 3px;
  text-transform: uppercase;
  cursor: pointer;
  margin-top: 8px;
  transition: all 0.2s;
  clip-path: polygon(8px 0%, 100% 0%, calc(100% - 8px) 100%, 0% 100%);
}

.submit-btn:hover { background: #fff; transform: translateY(-1px); }
.submit-btn:disabled { background: var(--dim); cursor: not-allowed; transform: none; }

.card-footer {
  padding: 16px 28px;
  border-top: 1px solid var(--border);
  text-align: center;
  font-size: 12px;
  color: var(--dim);
  letter-spacing: 1px;
}

.trial-badge {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  background: rgba(0,255,136,0.08);
  border: 1px solid rgba(0,255,136,0.2);
  color: var(--green);
  padding: 8px 16px;
  font-size: 12px;
  letter-spacing: 2px;
  font-family: 'Share Tech Mono', monospace;
  margin-bottom: 20px;
  width: 100%;
  justify-content: center;
}

.success-screen {
  display: none;
  text-align: center;
  padding: 40px 28px;
}

.success-icon { font-size: 48px; margin-bottom: 16px; }

.success-title {
  font-family: 'Bebas Neue', cursive;
  font-size: 28px;
  letter-spacing: 2px;
  color: var(--green);
  margin-bottom: 8px;
}

.success-sub {
  font-size: 14px;
  color: var(--dim);
  line-height: 1.6;
  margin-bottom: 24px;
}

.corner { position: absolute; width: 16px; height: 16px; border-color: var(--accent); border-style: solid; opacity: 0.4; }
.corner.tl { top: -1px; left: -1px; border-width: 2px 0 0 2px; }
.corner.tr { top: -1px; right: -1px; border-width: 2px 2px 0 0; }
.corner.bl { bottom: -1px; left: -1px; border-width: 0 0 2px 2px; }
.corner.br { bottom: -1px; right: -1px; border-width: 0 2px 2px 0; }

</style>
</head>
<body>

<div class="glow-orb"></div>

<div class="card">
  <div class="corner tl"></div>
  <div class="corner tr"></div>
  <div class="corner bl"></div>
  <div class="corner br"></div>

  <div class="card-header">
    <div class="logo">SCRIM<span>VAULT</span></div>
    <div style="font-size:12px;color:var(--dim);letter-spacing:2px;">ESPORTS FINANCE MANAGER</div>
  </div>

  <div class="card-tabs">
    <button class="tab active" onclick="switchTab('signup')" id="tab-signup">SIGN UP</button>
    <button class="tab" onclick="switchTab('login')" id="tab-login">LOG IN</button>
  </div>

  <!-- SIGNUP FORM -->
  <div id="signup-form">
    <div class="card-body">
      <div class="trial-badge">✓ 30-DAY FREE TRIAL · NO PAYMENT NEEDED</div>

      <div class="form-group">
        <label class="form-label">Team Name</label>
        <input type="text" class="form-input" id="s-team" placeholder="e.g. Elite Empire">
        <div class="error-msg" id="err-team">Team name is required</div>
      </div>

      <div class="form-group">
        <label class="form-label">Username</label>
        <input type="text" class="form-input" id="s-username" placeholder="e.g. Obito_IGL">
        <div class="error-msg" id="err-username">Username is required</div>
      </div>

      <div class="form-group">
        <label class="form-label">Email Address</label>
        <input type="email" class="form-input" id="s-email" placeholder="your@email.com">
        <div class="error-msg" id="err-email">Valid email is required</div>
      </div>

      <div class="form-group">
        <label class="form-label">Mobile Number</label>
        <input type="tel" class="form-input" id="s-mobile" placeholder="+91 XXXXX XXXXX" maxlength="13">
        <div class="error-msg" id="err-mobile">Mobile number is required</div>
      </div>

      <div class="form-group">
        <label class="form-label">Password</label>
        <input type="password" class="form-input" id="s-password" placeholder="Min. 6 characters">
        <div class="error-msg" id="err-password">Password must be at least 6 characters</div>
      </div>

      <button
class="submit-btn"
onclick="handleSignup()"
>
CREATE ACCOUNT →
</button>

    </div>
    <div class="card-footer">By signing up you agree to our terms · Secured & private</div>
  </div>

  <!-- LOGIN FORM -->
  <div id="login-form" style="display:none;">
    <div class="card-body">
      <div class="form-group">
        <label class="form-label">Email Address</label>
        <input type="email" class="form-input" id="l-email" placeholder="your@email.com">
        <div class="error-msg" id="err-lemail">Valid email is required</div>
      </div>

      <div class="form-group">
        <label class="form-label">Password</label>
        <input type="password" class="form-input" id="l-password" placeholder="Your password">
        <div class="error-msg" id="err-lpassword">Password is required</div>
      </div>

      <div class="error-msg show" id="err-login" style="display:none;margin-bottom:12px;text-align:center;">Invalid email or password</div>

      <button class="submit-btn" onclick="handleLogin()">LOG IN →</button>
    </div>
    <div class="card-footer">Forgot password? Contact support via Discord</div>
  </div>

  <!-- SUCCESS SCREEN -->
  <div class="success-screen" id="success-screen">
    <div class="success-icon">⚡</div>
    <div class="success-title">YOU'RE IN!</div>
    <p class="success-sub">Account created. Your 30-day free trial starts now.<br>Taking you to your dashboard...</p>
  </div>

</div>

<script>
function switchTab(tab) {
  document.getElementById('signup-form').style.display = tab === 'signup' ? 'block' : 'none';
  document.getElementById('login-form').style.display = tab === 'login' ? 'block' : 'none';
  document.getElementById('tab-signup').classList.toggle('active', tab === 'signup');
  document.getElementById('tab-login').classList.toggle('active', tab === 'login');
}

function showError(id, show) {
  const el = document.getElementById(id);
  const input = document.getElementById(id.replace('err-', 's-')) || document.getElementById(id.replace('err-l', 'l-'));
  el.classList.toggle('show', show);
  if (input) input.classList.toggle('error', show);
}

async function submitSignup() {

const team = document.getElementById('s-team').value.trim();
const username = document.getElementById('s-username').value.trim();
const email = document.getElementById('s-email').value.trim();
const mobile = document.getElementById('s-mobile').value.trim();
const password = document.getElementById('s-password').value;

const formData = new FormData();

formData.append("team_name", team);
formData.append("username", username);
formData.append("email", email);
formData.append("mobile", mobile);
formData.append("password", password);

const response = await fetch(
"../Includes/register.php",
{
method:"POST",
body:formData
}
);

const result = await response.text();

if(result === "SUCCESS"){

document.getElementById('signup-form').style.display='none';

document.getElementById('success-screen').style.display='block';

setTimeout(()=>{

window.location.href="dashboard.php";

},2000);

}else{

alert(result);

}

}

async function handleSignup() {

  const team = document.getElementById('s-team').value.trim();
  const username = document.getElementById('s-username').value.trim();
  const email = document.getElementById('s-email').value.trim();
  const mobile = document.getElementById('s-mobile').value.trim();
  const password = document.getElementById('s-password').value;

  let valid = true;

  showError('err-team', !team);
  if (!team) valid = false;

  showError('err-username', !username);
  if (!username) valid = false;

  showError('err-email', !email || !email.includes('@'));
  if (!email || !email.includes('@')) valid = false;

  showError('err-mobile', !mobile);
  if (!mobile) valid = false;

  showError('err-password', password.length < 6);
  if (password.length < 6) valid = false;

  if (!valid) return;

  const formData = new FormData();

  formData.append('team_name', team);
  formData.append('username', username);
  formData.append('email', email);
  formData.append('mobile', mobile);
  formData.append('password', password);

  try {

    const response = await fetch(
      '../Includes/register.php',
      {
        method: 'POST',
        body: formData
      }
    );

    const result = await response.text();

    if (result.trim() === 'SUCCESS') {
      
      localStorage.setItem(
'sv_user',
JSON.stringify({
    teamName: team,
    username: username,
    email: email,
    mobile: mobile,
    trialStart: new Date().toISOString()
})
);

      document.getElementById('signup-form').style.display = 'none';

      document.getElementById('success-screen').style.display = 'block';

      setTimeout(() => {

        window.location.href = '/Team-Finance-Tracker/Vault/dashboard.php';

      }, 2000);

    } else {

      alert(result);

    }

  } catch (error) {

    alert('Server Connection Failed');

    console.log(error);

  }

}

async function handleLogin(){

const email =
document.getElementById("l-email").value.trim();

const password =
document.getElementById("l-password").value;

const formData = new FormData();

formData.append("email",email);
formData.append("password",password);

try{

const response = await fetch(
"../Includes/login.php",
{
method:"POST",
body:formData
}
);

const result = await response.text();

if(result.trim()=="SUCCESS"){

window.location.href="dashboard.php";

}else{

alert(result);

}

}catch(error){

console.log(error);

alert("LOGIN FAILED");

}

}
</script>
<script>

function copyFields(){

document.getElementById("hidden_team").value =
document.getElementById("s-team").value;

document.getElementById("hidden_email").value =
document.getElementById("s-email").value;

document.getElementById("hidden_password").value =
document.getElementById("s-password").value;

}

</script>
</body>
</html>