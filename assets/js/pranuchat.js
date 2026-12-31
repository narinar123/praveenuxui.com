(() => {
  const root = document.documentElement;
  const theme = localStorage.getItem('pc_theme') || 'dark';
  root.setAttribute('data-theme', theme);
  const tBtn = document.getElementById('pc-theme-toggle');
  const syncT = () => { if (tBtn) tBtn.textContent = root.getAttribute('data-theme') === 'dark' ? 'Light Mode' : 'Dark Mode'; };
  syncT();
  tBtn?.addEventListener('click', () => {
    const next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
    root.setAttribute('data-theme', next); localStorage.setItem('pc_theme', next); syncT();
  });

  const tabs = [...document.querySelectorAll('.pc-tab')], views = [...document.querySelectorAll('.pc-view')];
  const heading = document.getElementById('pc-heading'), modeSel = document.getElementById('mode'), modelSel = document.getElementById('model');
  const roleSel = document.getElementById('pc-role'), cmdSel = document.getElementById('pc-command');

  const openTab = (k) => {
    tabs.forEach(t => t.classList.toggle('is-active', t.dataset.tab === k));
    views.forEach(v => v.classList.toggle('is-active', v.dataset.view === k));
    const el = tabs.find(t => t.dataset.tab === k);
    if (heading && el) heading.textContent = el.dataset.label || 'PRANUCHAT';
    if (k === 'models') loadModels();
    if (k === 'code') loadFile(document.getElementById('pc-file')?.value || 'home-live.php');
    if (k === 'workers') loadWorkers();
  };
  tabs.forEach(t => t.addEventListener('click', () => openTab(t.dataset.tab)));

  const dot = document.getElementById('pc-ollama-dot'), st = document.getElementById('pc-ollama-status'), mList = document.getElementById('pc-models-list');
  async function loadModels() {
    const r = await fetch('/api/models.php').catch(() => null);
    if (!r || !r.ok) return;
    const d = await r.json();
    if (modelSel && d.models?.length) {
      const cur = modelSel.value;
      modelSel.innerHTML = d.models.map(m => `<option value="${m}">${m}</option>`).join('');
      if (d.models.includes(cur)) modelSel.value = cur;
    }
    if (mList && d.models?.length) {
      mList.innerHTML = d.models.map(m => `<div class="pc-card" style="display:flex;justify-content:space-between;align-items:center;"><code>${m}</code><button class="pc-btn" data-m="${m}">Use</button></div>`).join('');
      mList.querySelectorAll('[data-m]').forEach(b => b.onclick = () => { if (modelSel) modelSel.value = b.dataset.m; openTab('chat'); });
    }
    dot?.classList.toggle('is-on', !!d.online);
    if (st) st.textContent = d.online ? `Ollama online (${d.models.length})` : 'Ollama offline (fallback)';
  }

  const log = document.getElementById('pc-log'), artBox = document.getElementById('pc-artifacts');
  const addMsg = (role, txt) => {
    if (!log) return;
    const d = document.createElement('div'); d.className = `pc-msg ${role}`; d.textContent = txt;
    log.appendChild(d); log.scrollTop = log.scrollHeight;
  };
  const renderArtifacts = (arts) => {
    if (!artBox || !Array.isArray(arts)) return;
    artBox.innerHTML = arts.slice(0, 6).map(a =>
      `<div class="pc-card"><strong>${a.command} · ${a.role}</strong><div style="font-size:12px;color:var(--pc-muted);margin:4px 0 8px;">${a.title}</div><pre style="margin:0;white-space:pre-wrap;font-size:12px;">${a.content_md.slice(0, 600)}</pre></div>`
    ).join('');
  };

  fetch('/api/agent.php').then(r => r.ok ? r.json() : null).then(d => {
    if (!d) return;
    if (log && Array.isArray(d.history)) {
      log.innerHTML = '';
      d.history.slice(-10).forEach(h => {
        if (h.prompt) addMsg('user', `[${h.mode || 'Ask'}] ${h.prompt}`);
        if (h.reply) addMsg('assistant', h.reply);
      });
    }
    renderArtifacts(d.artifacts || []);
  }).catch(() => {});

  document.querySelectorAll('.pc-chip').forEach(c => c.addEventListener('click', () => {
    if (cmdSel && c.dataset.cmd !== undefined) cmdSel.value = c.dataset.cmd;
    if (roleSel && c.dataset.role) roleSel.value = c.dataset.role;
    const p = document.getElementById('prompt'); if (p) { p.value = c.dataset.prompt || ''; p.focus(); }
    openTab('chat');
  }));

  const send = document.getElementById('pc-send'), pInp = document.getElementById('prompt');
  async function runAgent(overrideCmd) {
    const prompt = (pInp?.value || '').trim(); if (!prompt) return;
    const command = overrideCmd ?? (cmdSel?.value || '');
    const role = roleSel?.value || 'pm';
    const mode = modeSel?.value || 'Ask';
    const model = modelSel?.value || 'qwen3:8b';
    addMsg('user', `[${command || role} · ${model}] ${prompt}`);
    pInp.value = ''; if (send) { send.disabled = true; send.textContent = 'Running...'; }
    try {
      const r = await fetch('/api/agent.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ command, role, mode, model, prompt }),
      });
      const d = await r.json().catch(() => ({}));
      addMsg('assistant', d.reply || d.error || 'No response.');
      const refresh = await fetch('/api/agent.php').then(x => x.ok ? x.json() : null).catch(() => null);
      if (refresh?.artifacts) renderArtifacts(refresh.artifacts);
    } catch (e) { addMsg('assistant', `Error: ${e.message}`); }
    finally { if (send) { send.disabled = false; send.textContent = 'Send'; } }
  }
  send?.addEventListener('click', () => runAgent());
  document.getElementById('pc-prd-btn')?.addEventListener('click', () => runAgent('CREATE PRD'));

  const fSel = document.getElementById('pc-file'), ed = document.getElementById('pc-editor'), diff = document.getElementById('pc-diff');
  async function loadFile(f) {
    if (!ed) return; ed.value = 'Loading...';
    const r = await fetch(`/api/coder.php?action=read&file=${encodeURIComponent(f)}`).catch(() => null);
    const d = r ? await r.json().catch(() => ({})) : {};
    ed.value = d.content ?? d.error ?? '';
  }
  fSel?.addEventListener('change', () => loadFile(fSel.value));
  document.getElementById('pc-diff-btn')?.addEventListener('click', async () => {
    const r = await fetch('/api/coder.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ action: 'diff', file: fSel.value, content: ed.value }) });
    diff.textContent = (await r.json().catch(() => ({}))).diff || 'No diff.';
  });
  document.getElementById('pc-save-btn')?.addEventListener('click', async () => {
    const r = await fetch('/api/coder.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ action: 'apply', file: fSel.value, content: ed.value }) });
    diff.textContent = JSON.stringify(await r.json().catch(() => ({})), null, 2);
  });

  async function loadWorkers() {
    const box = document.getElementById('pc-workers-data'); if (!box) return;
    const [posts, projects, agentData] = await Promise.all([
      fetch('/api/index.php?resource=posts').then(r => r.ok ? r.json() : []),
      fetch('/api/index.php?resource=projects').then(r => r.ok ? r.json() : []),
      fetch('/api/agent.php').then(r => r.ok ? r.json() : { history: [], artifacts: [] }),
    ]);
    box.innerHTML =
      `<div class="pc-card"><strong>Posts</strong><div style="font-size:24px;font-weight:700;margin-top:6px;">${posts.length || 0}</div></div>` +
      `<div class="pc-card"><strong>Projects</strong><div style="font-size:24px;font-weight:700;margin-top:6px;">${projects.length || 0}</div></div>` +
      `<div class="pc-card"><strong>Artifacts</strong><div style="font-size:24px;font-weight:700;margin-top:6px;">${(agentData.artifacts || []).length}</div></div>`;
  }

  loadModels();
})();
