<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ScrimVault · Esports Finance Manager</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Rajdhani:wght@400;500;600;700&family=Share+Tech+Mono&display=swap');

:root {
  --bg: #060809;
  --bg2: #0c0f12;
  --panel: #111518;
  --border: #1c2128;
  --accent: #00e5ff;
  --accent2: #ff6b00;
  --green: #00ff88;
  --text: #c8d4e0;
  --dim: #3a4a5a;
}

* { margin: 0; padding: 0; box-sizing: border-box; }

html { scroll-behavior: smooth; }

body {
  background: var(--bg);
  color: var(--text);
  font-family: 'Rajdhani', sans-serif;
  overflow-x: hidden;
}

/* ── NOISE TEXTURE ── */
body::before {
  content: '';
  position: fixed;
  inset: 0;
  background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.04'/%3E%3C/svg%3E");
  pointer-events: none;
  z-index: 0;
  opacity: 0.4;
}

/* ── NAV ── */
nav {
  position: fixed;
  top: 0; left: 0; right: 0;
  z-index: 100;
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 16px 24px;
  background: rgba(6,8,9,0.85);
  backdrop-filter: blur(12px);
  border-bottom: 1px solid var(--border);
}

.nav-logo {
  font-family: 'Bebas Neue', cursive;
  font-size: 24px;
  letter-spacing: 3px;
  color: var(--accent);
  text-shadow: 0 0 20px rgba(0,229,255,0.4);
}

.nav-logo span { color: var(--accent2); }

.nav-btn {
  background: var(--accent);
  color: #000;
  border: none;
  padding: 8px 20px;
  font-family: 'Rajdhani', sans-serif;
  font-weight: 700;
  font-size: 14px;
  letter-spacing: 2px;
  cursor: pointer;
  clip-path: polygon(8px 0%, 100% 0%, calc(100% - 8px) 100%, 0% 100%);
  transition: background 0.2s;
  text-decoration: none;
  display: inline-block;
}

.nav-btn:hover { background: #fff; }

/* ── HERO ── */
.hero {
  position: relative;
  min-height: 100vh;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  text-align: center;
  padding: 100px 24px 60px;
  overflow: hidden;
}

/* Grid background */
.hero::after {
  content: '';
  position: absolute;
  inset: 0;
  background-image:
    linear-gradient(rgba(0,229,255,0.03) 1px, transparent 1px),
    linear-gradient(90deg, rgba(0,229,255,0.03) 1px, transparent 1px);
  background-size: 40px 40px;
  pointer-events: none;
}

.hero-badge {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  background: rgba(0,229,255,0.08);
  border: 1px solid rgba(0,229,255,0.2);
  padding: 6px 16px;
  font-size: 12px;
  letter-spacing: 3px;
  color: var(--accent);
  margin-bottom: 24px;
  font-family: 'Share Tech Mono', monospace;
  animation: fadeUp 0.6s ease forwards;
}

.hero-badge::before {
  content: '';
  width: 6px; height: 6px;
  background: var(--accent);
  border-radius: 50%;
  animation: blink 1.5s infinite;
}

@keyframes blink {
  0%, 100% { opacity: 1; }
  50% { opacity: 0.2; }
}

.hero-title {
  font-family: 'Bebas Neue', cursive;
  font-size: clamp(52px, 12vw, 100px);
  line-height: 0.9;
  letter-spacing: 4px;
  margin-bottom: 8px;
  animation: fadeUp 0.7s ease forwards;
}

.hero-title .line1 { color: #fff; display: block; }
.hero-title .line2 {
  color: transparent;
  -webkit-text-stroke: 1.5px var(--accent);
  display: block;
}

.hero-sub {
  font-size: 18px;
  color: var(--dim);
  max-width: 480px;
  line-height: 1.5;
  margin: 20px auto 36px;
  font-weight: 500;
  animation: fadeUp 0.8s ease forwards;
}

.hero-sub strong { color: var(--accent2); }

.hero-cta {
  display: flex;
  gap: 12px;
  justify-content: center;
  flex-wrap: wrap;
  animation: fadeUp 0.9s ease forwards;
}

.btn-primary {
  background: var(--accent);
  color: #000;
  border: none;
  padding: 14px 32px;
  font-family: 'Rajdhani', sans-serif;
  font-weight: 700;
  font-size: 16px;
  letter-spacing: 2px;
  cursor: pointer;
  clip-path: polygon(10px 0%, 100% 0%, calc(100% - 10px) 100%, 0% 100%);
  transition: all 0.2s;
  text-decoration: none;
  display: inline-block;
}

.btn-primary:hover {
  background: #fff;
  transform: translateY(-2px);
  box-shadow: 0 8px 24px rgba(0,229,255,0.3);
}

.btn-secondary {
  background: transparent;
  color: var(--text);
  border: 1px solid var(--border);
  padding: 14px 32px;
  font-family: 'Rajdhani', sans-serif;
  font-weight: 600;
  font-size: 16px;
  letter-spacing: 2px;
  cursor: pointer;
  transition: all 0.2s;
  text-decoration: none;
  display: inline-block;
}

.btn-secondary:hover { border-color: var(--accent); color: var(--accent); }

/* Stats bar */
.stats-bar {
  display: flex;
  gap: 0;
  margin-top: 60px;
  border: 1px solid var(--border);
  overflow: hidden;
  animation: fadeUp 1s ease forwards;
  width: 100%;
  max-width: 600px;
}

.stat-item {
  flex: 1;
  padding: 16px 12px;
  text-align: center;
  border-right: 1px solid var(--border);
  background: var(--panel);
}

.stat-item:last-child { border-right: none; }

.stat-num {
  font-family: 'Share Tech Mono', monospace;
  font-size: 22px;
  color: var(--accent);
  display: block;
}

.stat-label {
  font-size: 11px;
  color: var(--dim);
  letter-spacing: 2px;
  text-transform: uppercase;
  display: block;
  margin-top: 2px;
}

@keyframes fadeUp {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}

/* ── FEATURES ── */
.section {
  padding: 80px 24px;
  max-width: 900px;
  margin: 0 auto;
  position: relative;
  z-index: 1;
}

.section-tag {
  font-family: 'Share Tech Mono', monospace;
  font-size: 11px;
  letter-spacing: 4px;
  color: var(--accent);
  text-transform: uppercase;
  margin-bottom: 12px;
}

.section-title {
  font-family: 'Bebas Neue', cursive;
  font-size: clamp(36px, 6vw, 56px);
  letter-spacing: 3px;
  color: #fff;
  margin-bottom: 8px;
  line-height: 1;
}

.section-title span { color: var(--accent2); }

.section-sub {
  font-size: 16px;
  color: var(--dim);
  margin-bottom: 48px;
  max-width: 500px;
}

.features-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
  gap: 1px;
  background: var(--border);
  border: 1px solid var(--border);
}

.feature-card {
  background: var(--panel);
  padding: 28px 24px;
  position: relative;
  overflow: hidden;
  transition: background 0.2s;
}

.feature-card:hover { background: #151a20; }

.feature-card::before {
  content: '';
  position: absolute;
  top: 0; left: 0;
  width: 3px; height: 0;
  background: var(--accent);
  transition: height 0.3s ease;
}

.feature-card:hover::before { height: 100%; }

.feature-icon {
  font-size: 28px;
  margin-bottom: 12px;
  display: block;
}

.feature-title {
  font-size: 18px;
  font-weight: 700;
  letter-spacing: 1px;
  color: #fff;
  margin-bottom: 8px;
  text-transform: uppercase;
}

.feature-desc {
  font-size: 14px;
  color: var(--dim);
  line-height: 1.6;
}

/* ── HOW IT WORKS ── */
.how-section {
  padding: 80px 24px;
  background: var(--bg2);
  position: relative;
  z-index: 1;
}

.how-inner {
  max-width: 900px;
  margin: 0 auto;
}

.steps {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 24px;
  margin-top: 48px;
}

.step {
  position: relative;
  padding: 24px;
  border: 1px solid var(--border);
  background: var(--panel);
}

.step-num {
  font-family: 'Bebas Neue', cursive;
  font-size: 48px;
  color: rgba(0,229,255,0.1);
  line-height: 1;
  margin-bottom: 8px;
}

.step-title {
  font-size: 16px;
  font-weight: 700;
  letter-spacing: 1px;
  color: #fff;
  margin-bottom: 6px;
  text-transform: uppercase;
}

.step-desc {
  font-size: 13px;
  color: var(--dim);
  line-height: 1.6;
}

/* ── PRICING ── */
.pricing-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
  gap: 16px;
  margin-top: 48px;
}

.price-card {
  border: 1px solid var(--border);
  background: var(--panel);
  padding: 32px 24px;
  position: relative;
  overflow: hidden;
}

.price-card.featured {
  border-color: var(--accent);
  background: #0a1215;
}

.price-card.featured::before {
  content: 'MOST POPULAR';
  position: absolute;
  top: 12px; right: -28px;
  background: var(--accent);
  color: #000;
  font-size: 10px;
  font-weight: 700;
  letter-spacing: 2px;
  padding: 4px 36px;
  transform: rotate(45deg);
}

.price-tier {
  font-family: 'Share Tech Mono', monospace;
  font-size: 11px;
  letter-spacing: 3px;
  color: var(--accent);
  margin-bottom: 8px;
}

.price-name {
  font-family: 'Bebas Neue', cursive;
  font-size: 32px;
  letter-spacing: 2px;
  color: #fff;
  margin-bottom: 16px;
}

.price-amount {
  font-family: 'Share Tech Mono', monospace;
  font-size: 36px;
  color: var(--accent2);
  margin-bottom: 4px;
}

.price-period {
  font-size: 13px;
  color: var(--dim);
  margin-bottom: 24px;
}

.price-features {
  list-style: none;
  margin-bottom: 28px;
}

.price-features li {
  font-size: 14px;
  color: var(--text);
  padding: 6px 0;
  border-bottom: 1px solid var(--border);
  display: flex;
  align-items: center;
  gap: 8px;
}

.price-features li::before {
  content: '✓';
  color: var(--green);
  font-weight: 700;
  flex-shrink: 0;
}

/* ── CTA SECTION ── */
.cta-section {
  padding: 80px 24px;
  text-align: center;
  position: relative;
  z-index: 1;
  background: linear-gradient(180deg, var(--bg) 0%, #0a1215 100%);
}

.cta-section .section-title { margin-bottom: 16px; }

.cta-section .section-sub { margin: 0 auto 36px; }

/* ── FOOTER ── */
footer {
  padding: 24px;
  text-align: center;
  border-top: 1px solid var(--border);
  font-family: 'Share Tech Mono', monospace;
  font-size: 11px;
  color: var(--dim);
  letter-spacing: 2px;
  position: relative;
  z-index: 1;
}

/* Divider line */
.divider {
  width: 60px;
  height: 2px;
  background: var(--accent);
  margin: 16px 0;
}

</style>
</head>
<body>

<!-- NAV -->
<nav>
  <div class="nav-logo">SCRIM<span>VAULT</span></div>
  <a href="signup.html" class="nav-btn">GET STARTED</a>
</nav>

<!-- HERO -->
<section class="hero">
  <div class="hero-badge">⚡ BUILT FOR ESPORTS TEAMS</div>
  <h1 class="hero-title">
    <span class="line1">MANAGE YOUR</span>
    <span class="line2">TEAM MONEY</span>
  </h1>
  <p class="hero-sub">
    Track scrim income, tournament prizes, player salaries — all in one place. Built specifically for <strong>Free Fire & BR esports teams.</strong>
  </p>
  <div class="hero-cta">
    <a href="signup.html" class="btn-primary">START FREE TRIAL</a>
    <a href="#features" class="btn-secondary">SEE FEATURES</a>
  </div>
  <div class="stats-bar">
    <div class="stat-item">
      <span class="stat-num">30</span>
      <span class="stat-label">Day Free Trial</span>
    </div>
    <div class="stat-item">
      <span class="stat-num">60+</span>
      <span class="stat-label">Teams Using It</span>
    </div>
    <div class="stat-item">
      <span class="stat-num">100%</span>
      <span class="stat-label">Mobile Ready</span>
    </div>
  </div>
</section>

<!-- FEATURES -->
<section class="section" id="features">
  <div class="section-tag">// FEATURES</div>
  <h2 class="section-title">EVERYTHING YOUR <span>TEAM NEEDS</span></h2>
  <p class="section-sub">Stop losing track of your money. Know exactly what's coming in, what's going out, and who's been paid.</p>
  <div class="features-grid">
    <div class="feature-card">
      <span class="feature-icon">🎮</span>
      <div class="feature-title">Scrim Tracker</div>
      <p class="feature-desc">Log every paid lobby — entry cost, finish position, net profit. See your daily and monthly scrim performance.</p>
    </div>
    <div class="feature-card">
      <span class="feature-icon">🏆</span>
      <div class="feature-title">Tournament Income</div>
      <p class="feature-desc">Track prize pools from ₹2K to ₹50K tournaments. See your ROI on every event you enter.</p>
    </div>
    <div class="feature-card">
      <span class="feature-icon">💸</span>
      <div class="feature-title">Player Salaries</div>
      <p class="feature-desc">Mark each player as paid or due every month. Never have a salary dispute again.</p>
    </div>
    <div class="feature-card">
      <span class="feature-icon">📊</span>
      <div class="feature-title">Live P&L Dashboard</div>
      <p class="feature-desc">Real-time income, expenses, and net balance. Know if your team is profitable at a glance.</p>
    </div>
    <div class="feature-card">
      <span class="feature-icon">📅</span>
      <div class="feature-title">Monthly History</div>
      <p class="feature-desc">Switch between months to compare performance. Track your org's growth over time.</p>
    </div>
    <div class="feature-card">
      <span class="feature-icon">🔒</span>
      <div class="feature-title">Secure & Private</div>
      <p class="feature-desc">Your financial data is tied to your account only. No other team can see your numbers.</p>
    </div>
  </div>
</section>

<!-- HOW IT WORKS -->
<div class="how-section">
  <div class="how-inner">
    <div class="section-tag">// HOW IT WORKS</div>
    <h2 class="section-title">SIMPLE TO <span>SET UP</span></h2>
    <div class="steps">
      <div class="step">
        <div class="step-num">01</div>
        <div class="step-title">Sign Up Free</div>
        <p class="step-desc">Create your team account with your team name, username, email and mobile. Takes 60 seconds.</p>
      </div>
      <div class="step">
        <div class="step-num">02</div>
        <div class="step-title">Start Logging</div>
        <p class="step-desc">Add your daily scrims, tournament results, and expenses. Everything calculated automatically.</p>
      </div>
      <div class="step">
        <div class="step-num">03</div>
        <div class="step-title">30 Day Trial</div>
        <p class="step-desc">Use every feature completely free for 30 days. No card required, no hidden charges.</p>
      </div>
      <div class="step">
        <div class="step-num">04</div>
        <div class="step-title">Stay Unlocked</div>
        <p class="step-desc">After trial, pay via UPI and receive your monthly passkey. Simple and fast.</p>
      </div>
    </div>
  </div>
</div>

<!-- PRICING -->
<section class="section" id="pricing">
  <div class="section-tag">// PRICING</div>
  <h2 class="section-title">SIMPLE <span>PRICING</span></h2>
  <p class="section-sub">Start free. Pay only when you're ready. No contracts, no hidden fees.</p>
  <div class="pricing-grid">
    <div class="price-card">
      <div class="price-tier">STARTER</div>
      <div class="price-name">FREE TRIAL</div>
      <div class="price-amount">₹0</div>
      <div class="price-period">First 30 days — no payment needed</div>
      <ul class="price-features">
        <li>Full dashboard access</li>
        <li>Scrim & tournament tracking</li>
        <li>Player salary management</li>
        <li>Monthly history</li>
        <li>Mobile friendly</li>
      </ul>
      <a href="signup.html" class="btn-secondary" style="display:block;text-align:center;">START FREE</a>
    </div>
    <div class="price-card featured">
      <div class="price-tier">PRO</div>
      <div class="price-name">MONTHLY</div>
      <div class="price-amount">₹???</div>
      <div class="price-period">Per month · Renewed via UPI</div>
      <ul class="price-features">
        <li>Everything in Free Trial</li>
        <li>Monthly passkey access</li>
        <li>Priority support</li>
        <li>Data never deleted</li>
        <li>Future features included</li>
      </ul>
      <a href="signup.html" class="btn-primary" style="display:block;text-align:center;">GET STARTED</a>
    </div>
  </div>
</section>

<!-- CTA -->
<div class="cta-section">
  <div class="section-tag">// JOIN 60+ TEAMS</div>
  <h2 class="section-title">READY TO TAKE <span>CONTROL?</span></h2>
  <p class="section-sub" style="margin:0 auto 36px;">Stop guessing where your money went. Start your free trial today — no payment required.</p>
  <a href="signup.html" class="btn-primary" style="font-size:18px;padding:16px 48px;">START FREE TRIAL →</a>
</div>

<!-- FOOTER -->
<footer>
  © 2026 SCRIMVAULT · BUILT FOR ESPORTS · ALL RIGHTS RESERVED
</footer>

</body>
</html>