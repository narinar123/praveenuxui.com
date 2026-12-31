(function () {
  const inp = document.getElementById('prompt'), mode = document.getElementById('mode'), bar = document.querySelector('.inp');
  if (!inp || !bar || document.getElementById('qa-chips')) return;
  const presets = [
    ['+ Blog Post', 'Create', 'Create a blog post about human-centered AI agentic design systems.'],
    ['+ Project', 'Create', 'Create a portfolio project titled Enterprise FinTech Dashboard for client GlobalBank, year 2026.'],
    ['Edit Status', 'Edit', 'Update site availability to Open for Q1 2027 Advisory.'],
    ['Edit Title', 'Edit', 'Update site title to Senior UX/UI Architect & AI Agentic Design Strategist.'],
    ['3 Headlines', 'Ask', 'Give me 3 headline ideas for a Senior UX/UI Architect portfolio.'],
    ['Site Audit', 'Ask', 'Summarize what pages and tables are on my site right now.']
  ];
  const wrap = document.createElement('div');
  wrap.id = 'qa-chips';
  wrap.style.cssText = 'display:flex;flex-wrap:wrap;gap:6px;margin-bottom:4px';
  presets.forEach(([label, m, text]) => {
    const b = document.createElement('button');
    b.type = 'button'; b.textContent = label;
    b.style.cssText = 'height:24px;padding:0 10px;border-radius:999px;border:1px solid #232328;background:#18181B;color:#A1A1AA;font-size:11px;cursor:pointer';
    b.onmouseenter = () => { b.style.borderColor = '#FF5722'; b.style.color = '#F4F4F5'; };
    b.onmouseleave = () => { b.style.borderColor = '#232328'; b.style.color = '#A1A1AA'; };
    b.onclick = () => { if (mode) mode.value = m; inp.value = text; inp.focus(); };
    wrap.appendChild(b);
  });
  bar.insertBefore(wrap, bar.firstChild);
})();
