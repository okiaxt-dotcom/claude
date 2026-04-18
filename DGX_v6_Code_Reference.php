<?php
/**
 * DGX TOKEN PLATFORM v6 — SAMPLE REFERENCE FILE
 * This file shows exact code patterns to use throughout the project
 * NOT a working page — reference only for developer
 */

// ════════════════════════════════════════════════════════════
// SECTION A: EVERY PHP PAGE MUST START WITH THIS
// ════════════════════════════════════════════════════════════
/*
<?php
require_once 'api/config.php';    // ALWAYS first
require_once 'api/functions.php'; // ALWAYS second
checkMaintenance();               // ALWAYS third (redirects if site_maintenance=1)
// requireLogin(); // Add this for protected pages
// $user = getCurrentUser();
*/

// ════════════════════════════════════════════════════════════
// SECTION B: HTML HEAD TEMPLATE (use on all pages)
// ════════════════════════════════════════════════════════════
/*
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Page Title — DGX Token</title>
<link rel="icon" href="https://dog-x.xyz/assets/images/logo_icon/favicon.png">
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800;900&family=DM+Sans:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
<style>
// PAGE-SPECIFIC CSS HERE
</style>
</head>
<body>
<?php include 'api/nav.php'; ?>

<main style="padding:100px 0 80px;min-height:100vh">
<div class="container">

  // PAGE CONTENT HERE

</div>
</main>

<?php include 'api/footer.php'; ?>
<script src="assets/js/app.js"></script>
<script>
// PAGE-SPECIFIC JS
</script>
</body>
</html>
*/

// ════════════════════════════════════════════════════════════
// SECTION C: CSS VARIABLES (must be in style.css :root)
// ════════════════════════════════════════════════════════════
/*
:root {
  --bg0:  #020209;
  --bg1:  #07071a;
  --bg2:  #0d0d26;
  --bg3:  #111130;
  --card: #0d0d26;
  --b:    rgba(99,102,241,.15);
  --b2:   rgba(99,102,241,.08);
  --bh:   rgba(99,102,241,.4);
  --t1:   #f8f8ff;
  --t2:   #c0c0e0;
  --t3:   #8080aa;
  --t4:   #4a4a6a;
  --p:    #6366f1;
  --p2:   #818cf8;
  --gp:   linear-gradient(135deg, #6366f1, #8b5cf6);
  --green: #10b981;
  --red:   #ef4444;
  --yellow:#f59e0b;
  --c:    #22d3ee;
  --ffd:  'Syne', sans-serif;
  --mono: 'JetBrains Mono', monospace;
  --r:   10px;
  --rl:  14px;
  --rx:  20px;
}
body {
  background: var(--bg1);
  color: var(--t2);
  font-family: 'DM Sans', sans-serif;
  font-size: 15px;
  line-height: 1.6;
}
*/

// ════════════════════════════════════════════════════════════
// SECTION D: CARD COMPONENT PATTERN
// ════════════════════════════════════════════════════════════
/*
<div class="card">
  <div class="card-hdr">
    <svg width="15" height="15" ...>...</svg>
    Section Title
  </div>
  <div class="card-body">
    content here
  </div>
</div>

CSS:
.card { background:var(--card); border:1px solid var(--b); border-radius:var(--rl); }
.card-hdr { padding:14px 18px; border-bottom:1px solid var(--b2); font-size:13px; font-weight:700; color:var(--t2); display:flex; align-items:center; gap:8px; border-left:3px solid var(--p); }
.card-body { padding:20px 18px; }
*/

// ════════════════════════════════════════════════════════════
// SECTION E: FORM COMPONENT PATTERN
// ════════════════════════════════════════════════════════════
/*
<div class="fg">
  <label class="fl">Email Address <span style="color:var(--red)">*</span></label>
  <input type="email" id="myInput" class="fi" placeholder="you@example.com">
  <div style="font-size:12px;color:var(--t4);margin-top:5px">Helper text</div>
</div>

CSS:
.fg { margin-bottom:18px; }
.fl { display:block; font-size:12px; font-weight:700; color:var(--t2); margin-bottom:7px; text-transform:uppercase; letter-spacing:.4px; }
.fi { width:100%; padding:11px 14px; background:var(--bg2); border:1.5px solid var(--b); border-radius:var(--r); color:var(--t1); font-family:inherit; font-size:14px; outline:none; transition:.2s; }
.fi:focus { border-color:var(--p); background:rgba(99,102,241,.05); }
.fi::placeholder { color:var(--t4); }
*/

// ════════════════════════════════════════════════════════════
// SECTION F: BUTTON PATTERNS
// ════════════════════════════════════════════════════════════
/*
// Primary button
<button class="btn btn-primary">
  <svg ...>...</svg> Button Text
</button>

// Ghost button
<button class="btn btn-ghost">Cancel</button>

// Danger button
<button class="btn btn-danger">Delete</button>

// Small button
<button class="btn btn-ghost btn-sm">View</button>

// Full width
<button class="btn btn-primary btn-full">Submit</button>

CSS:
.btn { display:inline-flex; align-items:center; justify-content:center; gap:7px; padding:10px 20px; border-radius:var(--r); font-weight:700; font-size:14px; cursor:pointer; border:1.5px solid transparent; transition:.2s; text-decoration:none; }
.btn-primary { background:var(--gp); color:#fff; border-color:var(--p); }
.btn-primary:hover { opacity:.88; transform:translateY(-1px); }
.btn-ghost { background:transparent; border-color:var(--b); color:var(--t2); }
.btn-ghost:hover { border-color:var(--bh); color:var(--t1); background:rgba(99,102,241,.05); }
.btn-danger { background:rgba(239,68,68,.12); border-color:rgba(239,68,68,.4); color:var(--red); }
.btn-sm { padding:6px 14px; font-size:12px; }
.btn-full { width:100%; }
*/

// ════════════════════════════════════════════════════════════
// SECTION G: ALERT / BOX PATTERNS
// ════════════════════════════════════════════════════════════
/*
// Warning (red)
<div class="box-warn">
  <svg ...>...</svg>
  Warning message text here
</div>

// Info (yellow)
<div class="box-info">Info text</div>

// Success (green)
<div class="box-success">Success text</div>

CSS:
.box-warn    { background:rgba(239,68,68,.07); border:1.5px solid rgba(239,68,68,.28); border-radius:var(--r); padding:13px 16px; font-size:13px; color:#fca5a5; line-height:1.7; margin-bottom:14px; }
.box-info    { background:rgba(245,158,11,.07); border:1px solid rgba(245,158,11,.25); border-radius:var(--r); padding:13px 16px; font-size:13px; color:rgba(245,158,11,.9); line-height:1.7; margin-bottom:14px; }
.box-success { background:rgba(16,185,129,.07); border:1px solid rgba(16,185,129,.25); border-radius:var(--r); padding:13px 16px; font-size:13px; color:rgba(16,185,129,.9); line-height:1.7; margin-bottom:14px; }
*/

// ════════════════════════════════════════════════════════════
// SECTION H: NETWORK CARD WITH REAL LOGO IMAGE
// ════════════════════════════════════════════════════════════
/*
<label class="net-card" data-net="ERC20">
  <input type="radio" name="net" value="ERC20">
  <div class="net-icon">
    <img src="https://cryptologos.cc/logos/ethereum-eth-logo.png"
         alt="ETH" style="width:34px;height:34px;object-fit:contain">
  </div>
  <div class="net-name">ERC20</div>
  <div class="net-chain">Ethereum</div>
</label>

// Network logos:
TRC20: https://cryptologos.cc/logos/tron-trx-logo.png
ERC20: https://cryptologos.cc/logos/ethereum-eth-logo.png
BEP20: https://cryptologos.cc/logos/bnb-bnb-logo.png
SOL:   https://cryptologos.cc/logos/solana-sol-logo.png
TON:   https://cryptologos.cc/logos/toncoin-ton-logo.png

CSS:
.net-grid { display:grid; grid-template-columns:repeat(5,1fr); gap:12px; margin-bottom:20px; }
@media(max-width:580px){ .net-grid { grid-template-columns:repeat(3,1fr); } }
.net-card { border:2px solid var(--b); border-radius:var(--rl); padding:16px 10px 12px; text-align:center; cursor:pointer; transition:.25s; background:rgba(255,255,255,.01); position:relative; }
.net-card:hover { border-color:rgba(99,102,241,.4); transform:translateY(-2px); }
.net-card.sel { border-color:var(--p); background:rgba(99,102,241,.09); }
.net-card input { display:none; }
.net-icon { width:44px; height:44px; border-radius:50%; margin:0 auto 10px; display:flex; align-items:center; justify-content:center; background:rgba(255,255,255,.05); }
.net-name { font-size:12px; font-weight:700; color:var(--t1); }
.net-chain { font-size:10px; color:var(--t4); margin-top:2px; }
.net-card.sel::after { content:'✓'; position:absolute; top:6px; right:8px; font-size:10px; color:var(--green); font-weight:800; }
*/

// ════════════════════════════════════════════════════════════
// SECTION I: WIZARD STEP INDICATOR
// ════════════════════════════════════════════════════════════
/*
<div class="wiz-track" id="wizTrack">
  <div class="wiz-fill-bar" id="wizFill"></div>
  <div class="wiz-step active" data-step="1">
    <div class="wiz-dot">
      <svg width="13" height="13" ...>...</svg>
    </div>
    <span class="wiz-lbl">Tokens</span>
  </div>
  // repeat for each step...
</div>

// Show/hide steps:
<div class="wiz-content on card" data-s="1">Step 1 content</div>
<div class="wiz-content card" data-s="2">Step 2 content</div>

CSS:
.wiz-track { position:relative; display:flex; align-items:flex-start; margin-bottom:28px; }
.wiz-track::before { content:''; position:absolute; top:16px; left:16px; right:16px; height:2px; background:var(--b2); z-index:0; }
.wiz-fill-bar { position:absolute; top:16px; left:16px; height:2px; background:var(--gp); z-index:1; transition:width .4s ease; width:0%; }
.wiz-step { flex:1; display:flex; flex-direction:column; align-items:center; z-index:2; }
.wiz-dot { width:32px; height:32px; border-radius:50%; border:2px solid var(--b2); background:var(--bg0); display:flex; align-items:center; justify-content:center; transition:.35s; }
.wiz-step.done .wiz-dot { background:var(--green); border-color:var(--green); color:#fff; }
.wiz-step.active .wiz-dot { background:var(--gp); border-color:var(--p); color:#fff; box-shadow:0 0 16px rgba(99,102,241,.45); }
.wiz-lbl { font-size:10px; color:var(--t4); margin-top:5px; font-weight:600; text-transform:uppercase; letter-spacing:.3px; }
.wiz-step.done .wiz-lbl { color:var(--green); }
.wiz-step.active .wiz-lbl { color:var(--p2); }
.wiz-content { display:none; }
.wiz-content.on { display:block; }
*/

// ════════════════════════════════════════════════════════════
// SECTION J: FILE UPLOAD ZONE
// ════════════════════════════════════════════════════════════
/*
<div class="upzone" id="myZone">
  <input type="file" id="myFile" accept="image/*" onchange="zoneChosen(this,'myZone','myPreview')">
  <div class="upzone-icon">
    <svg width="28" height="28" ...upload icon...>
  </div>
  <div class="upzone-text">
    Click to upload screenshot<br>
    <small style="color:var(--t4)">JPG, PNG, WebP — max 8MB</small>
  </div>
</div>
<div id="myPreview"></div>

CSS:
.upzone { border:2px dashed var(--b); border-radius:var(--rl); padding:26px; text-align:center; cursor:pointer; transition:.25s; position:relative; overflow:hidden; }
.upzone:hover { border-color:var(--bh); }
.upzone.ready { border-color:var(--green); background:rgba(16,185,129,.04); }
.upzone input[type=file] { position:absolute; inset:0; opacity:0; cursor:pointer; width:100%; height:100%; }
.upzone-icon { margin-bottom:8px; color:var(--t4); }
.upzone-text { font-size:14px; color:var(--t3); }
*/

// ════════════════════════════════════════════════════════════
// SECTION K: COUNTDOWN TIMER (JS)
// ════════════════════════════════════════════════════════════
/*
PHP: var CD_END_TS = <?= P2_END_UTC ?>;  // server timestamp

JS:
function startCountdown(endTs, containerId) {
  var el = document.getElementById(containerId);
  if (!el) return;
  function pad(n) { return String(n).padStart(2,'0'); }
  (function tick() {
    var diff = Math.max(0, Math.floor((endTs * 1000 - Date.now()) / 1000));
    if (!diff) { el.innerHTML='<span style="color:var(--red);font-weight:700">Window Closed</span>'; return; }
    var d=Math.floor(diff/86400), h=Math.floor(diff%86400/3600), m=Math.floor(diff%3600/60), s=diff%60;
    el.innerHTML = [['Days',d],['Hrs',h],['Min',m],['Sec',s]].map(function(u) {
      return '<div style="text-align:center"><span style="font-family:var(--ffd);font-size:28px;font-weight:800;color:var(--t1);background:var(--bg2);border:1px solid var(--b);border-radius:var(--r);padding:7px 12px;display:block">'+pad(u[1])+'</span><div style="font-size:10px;color:var(--t4);margin-top:4px;text-transform:uppercase">'+u[0]+'</div></div>';
    }).join('<span style="font-size:24px;color:var(--t4);align-self:center">:</span>');
    setTimeout(tick, 1000);
  })();
}
*/

// ════════════════════════════════════════════════════════════
// SECTION L: TOAST NOTIFICATION (JS)
// ════════════════════════════════════════════════════════════
/*
function toast(msg, type) {
  type = type || 'info';
  var wrap = document.getElementById('toastWrap');
  if (!wrap) {
    wrap = document.createElement('div');
    wrap.id = 'toastWrap';
    wrap.style.cssText = 'position:fixed;top:74px;right:16px;z-index:9999;display:flex;flex-direction:column;gap:8px;pointer-events:none;';
    document.body.appendChild(wrap);
  }
  var el = document.createElement('div');
  var bc = {success:'rgba(16,185,129,.35)',danger:'rgba(239,68,68,.35)',warn:'rgba(245,158,11,.35)',info:'rgba(99,102,241,.35)'}[type] || 'rgba(99,102,241,.35)';
  el.style.cssText = 'background:var(--card);border:1px solid '+bc+';border-radius:10px;padding:12px 16px;font-size:13px;color:var(--t1);box-shadow:0 4px 20px rgba(0,0,0,.5);transform:translateX(120%);transition:.3s;max-width:300px;';
  el.textContent = msg;
  wrap.appendChild(el);
  requestAnimationFrame(function(){ el.style.transform = 'translateX(0)'; });
  setTimeout(function(){ el.style.transform = 'translateX(120%)'; setTimeout(function(){ el.remove(); }, 300); }, 3500);
}
// Usage: toast('Order submitted!', 'success')
// Types: success | danger | warn | info
*/

// ════════════════════════════════════════════════════════════
// SECTION M: COPY TO CLIPBOARD (JS)
// ════════════════════════════════════════════════════════════
/*
function copyText(text, btn) {
  navigator.clipboard.writeText(text).then(function() {
    if (btn) { var o=btn.textContent; btn.textContent='✓ Copied!'; setTimeout(function(){ btn.textContent=o; }, 1600); }
    toast('Copied to clipboard', 'success');
  }).catch(function() {
    var ta=document.createElement('textarea'); ta.value=text; document.body.appendChild(ta); ta.select(); document.execCommand('copy'); document.body.removeChild(ta);
    toast('Copied', 'success');
  });
}
*/

// ════════════════════════════════════════════════════════════
// SECTION N: PHP OUTPUT ESCAPING HELPER
// ════════════════════════════════════════════════════════════
/*
// In config.php or functions.php:
function h(string $s): string {
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}
function esc(string $s): string {
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

// Usage in PHP/HTML:
<?= h($user['name']) ?>
<?= esc($order['tracking_id']) ?>
*/

// ════════════════════════════════════════════════════════════
// SECTION O: JSON RESPONSE HELPER
// ════════════════════════════════════════════════════════════
/*
// In config.php:
function jsonResponse(array $data): void {
    ob_clean();
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

// Usage in API files:
jsonResponse(['ok' => true, 'order_id' => $orderId]);
jsonResponse(['ok' => false, 'error' => 'Invalid input']);
*/

// ════════════════════════════════════════════════════════════
// SECTION P: LEGAL PAGE TEMPLATE STRUCTURE
// ════════════════════════════════════════════════════════════
/*
// Each legal page follows this exact structure:
<main>
<div class="container">
<div style="max-width:780px;margin:0 auto">

  // Header
  <div style="margin-bottom:40px">
    <div class="badge-tag">Legal</div>
    <h1 style="font-family:var(--ffd);font-size:42px;font-weight:900;letter-spacing:-1.5px;color:var(--t1)">
      Page Title
    </h1>
    <p style="color:var(--t4);font-size:14px">Last updated: [date]</p>
    <div style="height:1px;background:var(--b);margin-top:24px"></div>
  </div>

  // Each Section
  <div style="margin-bottom:36px">
    <h2 style="font-family:var(--ffd);font-size:18px;font-weight:800;color:var(--t1);margin-bottom:12px;display:flex;align-items:center;gap:10px">
      <span style="width:28px;height:28px;background:rgba(99,102,241,.12);border:1px solid rgba(99,102,241,.2);border-radius:8px;display:inline-flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;color:var(--p2)">1</span>
      Section Title
    </h2>
    <p style="color:var(--t3);font-size:14px;line-height:1.85">
      Section body text (80-100 words per section minimum)
    </p>
  </div>

  // Contact footer
  <div style="background:rgba(99,102,241,.07);border:1px solid rgba(99,102,241,.2);border-radius:14px;padding:20px 24px">
    <p>Contact: <a href="mailto:support@d0g-x.xyz">support@d0g-x.xyz</a></p>
  </div>

</div>
</div>
</main>
*/
