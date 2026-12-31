<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';
if (!is_logged_in()) { header('Location: /login'); exit; }
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>PRAVEEN UXUI — Studio Chat & Agent Builder</title>
  <style>
    :root{--bg:#09090B;--panel:#111114;--card:#18181B;--line:#232328;--txt:#F4F4F5;--mut:#A1A1AA;--acc:#FF5722}
    *{box-sizing:border-box} body{margin:0;background:var(--bg);color:var(--txt);font:14px/1.5 system-ui,-apple-system,sans-serif}
    .wrap{max-width:960px;margin:0 auto;padding:24px;display:grid;gap:16px}
    .top{display:flex;flex-wrap:wrap;gap:10px;align-items:center;justify-content:space-between;background:var(--panel);border:1px solid var(--line);padding:12px 16px;border-radius:12px}
    .modes{display:flex;gap:6px}
    .mode{background:var(--card);color:var(--mut);border:1px solid var(--line);padding:6px 12px;border-radius:8px;cursor:pointer}
    .mode.active{background:var(--acc);color:#fff;border-color:var(--acc);font-weight:600}
    .log{background:var(--panel);border:1px solid var(--line);border-radius:12px;padding:16px;min-height:360px;max-height:60vh;overflow:auto;display:flex;flex-direction:column;gap:12px}
    .msg{background:var(--card);border:1px solid var(--line);border-radius:10px;padding:12px;white-space:pre-wrap}
    .msg.u{border-color:#3f3f46}
    .meta{font-size:11px;color:var(--mut);margin-bottom:4px}
    pre{margin:8px 0 0;background:#09090B;border:1px solid var(--line);padding:10px;border-radius:8px;overflow:auto;font-size:12px}
    .chips{display:flex;flex-wrap:wrap;gap:6px}
    .chip{background:var(--card);color:var(--mut);border:1px solid var(--line);padding:4px 10px;border-radius:999px;font-size:12px;cursor:pointer}
    .chip:hover{border-color:var(--acc);color:var(--txt)}
    .bar{display:grid;grid-template-columns:160px 1fr 110px;gap:8px}
    input,textarea,button{font:inherit}
    input,textarea{background:var(--card);color:var(--txt);border:1px solid var(--line);border-radius:10px;padding:10px 12px}
    textarea{min-height:76px;resize:vertical}
    .send{background:var(--acc);color:#fff;border:0;border-radius:10px;font-weight:600;cursor:pointer}
    @media(max-width:720px){.bar{grid-template-columns:1fr}}
  </style>
</head>
<body>
<div class="wrap">
  <div class="top">
    <strong>Studio Chat &amp; Agent Builder</strong>
    <div class="modes" id="modes">
      <button class="mode active" data-mode="Chat">Chat</button>
      <button class="mode" data-mode="Builder">Builder</button>
      <button class="mode" data-mode="Agents">Agents</button>
    </div>
  </div>
  <div class="chips" id="chips"></div>
  <div class="log" id="log"></div>
  <div class="bar">
    <input id="model" value="qwen3:8b" placeholder="Model">
    <textarea id="prompt" placeholder="Ask a question, draft a blog post, or build a project spec..."></textarea>
    <button class="send" id="send">Send</button>
  </div>
</div>
<script>
let currentMode = 'Chat';
const log = document.getElementById('log');
const promptEl = document.getElementById('prompt');
const modelEl = document.getElementById('model');
const presets = [
  ['Chat: Headlines', 'Chat', 'Give me 3 sharp headlines for a Senior UX/UI Architect portfolio.'],
  ['Builder: +Blog', 'Builder', 'Create a blog post about human-centered AI agentic design systems.'],
  ['Builder: +Project', 'Builder', 'Create a portfolio project titled FinTech Design OS for client NovaBank, year 2026.'],
  ['Agents: Audit', 'Agents', 'List 3 agent workflows to automate portfolio updates and inquiry triage.']
];
const chips = document.getElementById('chips');
presets.forEach(([label, m, txt]) => {
  const b = document.createElement('button');
  b.type = 'button'; b.className = 'chip'; b.textContent = label;
  b.onclick = () => { setMode(m); promptEl.value = txt; promptEl.focus(); };
  chips.appendChild(b);
});
function setMode(m) {
  currentMode = m;
  document.querySelectorAll('.mode').forEach(el => el.classList.toggle('active', el.dataset.mode === m));
}
document.querySelectorAll('.mode').forEach(el => el.onclick = () => setMode(el.dataset.mode));
function addMsg(role, text, action) {
  const d = document.createElement('div');
  d.className = 'msg ' + (role === 'You' ? 'u' : 'a');
  d.innerHTML = `<div class="meta">${role}</div>${escapeHtml(text || '')}` + (action ? `<pre>${escapeHtml(JSON.stringify(action, null, 2))}</pre>` : '');
  log.appendChild(d); log.scrollTop = log.scrollHeight;
}
function escapeHtml(s){return String(s).replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));}
async function loadHistory() {
  const r = await fetch('/api/agent.php');
  if (!r.ok) return;
  const data = await r.json();
  log.innerHTML = '';
  (data.history || []).forEach(row => {
    addMsg('You', `[${row.mode}] ${row.prompt}`);
    let act = null;
    try { act = row.proposed_action ? JSON.parse(row.proposed_action) : null; } catch {}
    addMsg('Agent', row.reply || (act ? act.summary || 'Proposed action ready' : ''), act);
  });
}
async function send() {
  const p = promptEl.value.trim();
  if (!p) return;
  addMsg('You', `[${currentMode}] ${p}`);
  promptEl.value = '';
  const r = await fetch('/api/agent.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/json'},
    body: JSON.stringify({ mode: currentMode, prompt: p, model: modelEl.value.trim() || 'qwen3:8b' })
  });
  const data = await r.json().catch(() => ({ reply: 'Invalid JSON response' }));
  addMsg('Agent', data.reply || data.error || 'Done', data.proposed_action || null);
}
document.getElementById('send').onclick = send;
promptEl.addEventListener('keydown', e => { if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); send(); } });
loadHistory();
</script>
</body>
</html>
