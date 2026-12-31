<?php require_once __DIR__ . '/auth.php'; include 'header.php'; ?>
<script src="/assets/js/app-data.js?v=3"></script>
<style>
  .pg-wrap {
    --pg-bg: #FFFFFF;
    --pg-surface: #F4F4F5;
    --pg-cover: #111113;
    --pg-cover-ink: #F4F4F5;
    --pg-cover-muted: #A1A1AA;
    --pg-border: #E4E4E7;
    --pg-border-hover: #FF5722;
    --pg-ink: #09090B;
    --pg-muted: #52525B;
    --pg-accent: #C2410C;
    --pg-accent-ui: #FF5722;
    --pg-pill-bg: #F4F4F5;
    max-width: 1320px;
    margin: 0 auto;
    padding: 112px 24px 80px;
    color: var(--pg-ink);
  }
  html.dark .pg-wrap,
  body.dark .pg-wrap,
  html[data-theme="dark"] .pg-wrap,
  body[data-theme="dark"] .pg-wrap,
  html[data-bs-theme="dark"] .pg-wrap,
  body[data-bs-theme="dark"] .pg-wrap,
  body.dark-theme .pg-wrap,
  .dark-theme .pg-wrap,
  .dark-mode .pg-wrap {
    --pg-bg: #09090B;
    --pg-surface: #111113;
    --pg-cover: #111113;
    --pg-cover-ink: #F4F4F5;
    --pg-cover-muted: #A1A1AA;
    --pg-border: #27272A;
    --pg-ink: #F4F4F5;
    --pg-muted: #A1A1AA;
    --pg-accent: #FF5722;
    --pg-pill-bg: #18181B;
  }

  .pg-head { margin-bottom: 28px; }
  .pg-h1 { font-size: clamp(28px, 3vw, 38px); font-weight: 600; letter-spacing: -.03em; margin: 0 0 8px; color: var(--pg-ink); line-height: 1.15; }
  .pg-lead { font-size: 15px; color: var(--pg-muted); margin: 0; max-width: 620px; line-height: 1.5; }

  .pg-bar { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 28px; }
  .pg-left { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; }
  .pg-search {
    background: var(--pg-surface);
    border: 1px solid var(--pg-border);
    color: var(--pg-ink);
    padding: 9px 14px;
    border-radius: 8px;
    font-size: 13px;
    width: 240px;
    outline: none;
  }
  .pg-search::placeholder { color: var(--pg-muted); }
  .pg-search:focus { border-color: var(--pg-accent-ui); box-shadow: 0 0 0 2px rgba(255,87,34,.22); }

  .pg-tab {
    padding: 7px 13px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 500;
    cursor: pointer;
    background: transparent;
    color: var(--pg-muted);
    border: 1px solid transparent;
    transition: background .15s, color .15s, border-color .15s;
  }
  .pg-tab:hover, .pg-tab:focus-visible { color: var(--pg-ink); background: var(--pg-pill-bg); outline: none; }
  .pg-tab.active { background: var(--pg-pill-bg); color: var(--pg-ink); border-color: var(--pg-border); }

  .pg-manage { font-size: 13px; color: var(--pg-accent); text-decoration: none; font-weight: 600; }
  .pg-manage:hover { text-decoration: underline; }

  .pg-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 32px 24px; }
  .pg-card { text-decoration: none; color: inherit; display: flex; flex-direction: column; gap: 14px; }

  .pg-thumb {
    position: relative;
    aspect-ratio: 16 / 10;
    background: var(--pg-cover);
    border: 1px solid var(--pg-border);
    border-radius: 12px;
    overflow: hidden;
    transition: border-color .2s, transform .2s;
  }
  a.pg-card:hover .pg-thumb, a.pg-card:focus-visible .pg-thumb {
    border-color: var(--pg-border-hover);
    transform: translateY(-2px);
  }
  .pg-thumb img {
    position: relative;
    z-index: 2;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: top center;
    display: block;
  }
  .pg-cover {
    position: absolute;
    inset: 0;
    z-index: 1;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    padding: 22px;
    background:
      linear-gradient(to right, rgba(255,255,255,.035) 1px, transparent 1px) 0 0 / 32px 32px,
      linear-gradient(to bottom, rgba(255,255,255,.035) 1px, transparent 1px) 0 0 / 32px 32px,
      var(--pg-cover);
  }
  .pg-cover-top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
  .pg-cover-bar { width: 28px; height: 2px; background: var(--pg-accent-ui); display: inline-block; }
  .pg-cover-idx { font-size: 11px; font-weight: 600; letter-spacing: .08em; color: var(--pg-cover-muted); font-variant-numeric: tabular-nums; }
  .pg-cover-cat { font-size: 11px; font-weight: 600; letter-spacing: .08em; text-transform: uppercase; color: var(--pg-accent-ui); margin: 0 0 6px; }
  .pg-cover-title { font-size: 19px; font-weight: 600; line-height: 1.25; letter-spacing: -.02em; color: var(--pg-cover-ink); margin: 0; }

  .pg-body { display: flex; flex-direction: column; gap: 5px; }
  .pg-eyebrow {
    font-size: 12px;
    font-weight: 500;
    color: var(--pg-muted);
    letter-spacing: .01em;
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
  }
  .pg-cat-tag {
    color: var(--pg-accent);
    font-weight: 600;
  }
  .pg-title {
    font-size: 16px;
    font-weight: 600;
    line-height: 1.3;
    letter-spacing: -.015em;
    color: var(--pg-ink);
    margin: 0;
  }
  .pg-desc {
    font-size: 13.5px;
    line-height: 1.5;
    color: var(--pg-muted);
    margin: 0;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
  }

  .pg-more-wrap { display: flex; justify-content: center; margin-top: 36px; }
  .pg-state { grid-column: 1 / -1; color: var(--pg-muted); padding: 36px 0; display: flex; flex-wrap: wrap; align-items: center; gap: 12px; font-size: 14px; }
  .pg-btn {
    background: var(--pg-pill-bg);
    border: 1px solid var(--pg-border);
    color: var(--pg-ink);
    padding: 8px 16px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: border-color .15s, background .15s;
  }
  .pg-btn:hover, .pg-btn:focus-visible { border-color: var(--pg-accent-ui); outline: none; }
</style>

<main class="pg-wrap">
  <header class="pg-head">
    <h1 class="pg-h1">Selected Works</h1>
    <p class="pg-lead">Case studies spanning Agentic AI workflows, UX architecture, and enterprise design systems.</p>
  </header>

  <div class="pg-bar">
    <div class="pg-left">
      <input id="pg-q" class="pg-search" type="search" placeholder="Search projects..." aria-label="Search projects">
      <div id="pg-tabs" class="pg-left" role="tablist" aria-label="Filter projects"></div>
    </div>
    <?php if (is_logged_in()): ?>
      <a class="pg-manage" href="/admin?tab=projects">+ Manage Projects →</a>
    <?php endif; ?>
  </div>

  <div id="pg-grid" class="pg-grid" aria-live="polite"></div>
  <div id="pg-more" class="pg-more-wrap" hidden>
    <button type="button" class="pg-btn" onclick="showAll()">Show all projects</button>
  </div>
</main>

<script>
const PAGE_SIZE = 12;
const params = new URLSearchParams(location.search);
let pgFilter = params.get('cat') || params.get('year') || '';
let pgLimit = PAGE_SIZE;
let allProjects = null;
const pgQ = document.getElementById('pg-q');
pgQ.value = params.get('q') || '';
const esc = s => String(s ?? '').replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]));
const safeUrl = u => {
  const s = String(u || '').trim();
  if (!s || s === '#') return '';
  return (/^https?:\/\//i.test(s) || (s.startsWith('/') && !s.startsWith('//'))) ? s : '';
};

function renderProjects() {
  const grid = document.getElementById('pg-grid');
  const more = document.getElementById('pg-more');
  const all = allProjects || [];
  const years = [...new Set(all.map(p => p.year).filter(Boolean))];
  const useYear = years.length > 1;
  const values = useYear
    ? years.sort().reverse()
    : [...new Set(all.map(p => p.category).filter(Boolean))].sort();

  document.getElementById('pg-tabs').innerHTML =
    `<button type="button" role="tab" aria-selected="${!pgFilter}" class="pg-tab ${!pgFilter?'active':''}" onclick="setFilter('', ${useYear})">All (${all.length})</button>` +
    values.map(v => `<button type="button" role="tab" aria-selected="${pgFilter===v}" class="pg-tab ${pgFilter===v?'active':''}" onclick="setFilter('${esc(v)}', ${useYear})">${esc(v)}</button>`).join('');

  const q = pgQ.value.trim().toLowerCase();
  const list = all.filter(p => {
    const fVal = useYear ? p.year : p.category;
    const matchFilter = !pgFilter || fVal === pgFilter;
    const matchQ = !q || `${p.title} ${p.client} ${p.role} ${p.category} ${p.summary}`.toLowerCase().includes(q);
    return matchFilter && matchQ;
  });

  if (!all.length) {
    more.hidden = true;
    grid.innerHTML = '<div class="pg-state">No projects published yet.</div>';
    return;
  }
  if (!list.length) {
    more.hidden = true;
    grid.innerHTML = '<div class="pg-state">No matching projects. <button type="button" class="pg-btn" onclick="resetFilters()">Clear filters</button></div>';
    return;
  }

  const visible = list.slice(0, pgLimit);
  more.hidden = list.length <= visible.length;

  grid.innerHTML = visible.map((p, i) => {
    const href = safeUrl(p.url);
    const img = safeUrl(p.image && !p.image.startsWith('http') && !p.image.startsWith('/') ? '/' + p.image : p.image);
    const cat = p.category || 'Case Study';
    const year = p.year || '';
    const desc = (p.summary || p.role || p.client || '').trim();
    const num = String(i + 1).padStart(2, '0');

    const inner = `
      <div class="pg-thumb">
        <div class="pg-cover" aria-hidden="${img ? 'true' : 'false'}">
          <div class="pg-cover-top"><span class="pg-cover-bar"></span><span class="pg-cover-idx">${num}</span></div>
          <div>
            <p class="pg-cover-cat">${esc(cat)}</p>
            <p class="pg-cover-title">${esc(p.title)}</p>
          </div>
        </div>
        ${img ? `<img src="${esc(img)}" alt="${esc(p.title)}" loading="lazy" onerror="this.remove()">` : ''}
      </div>
      <div class="pg-body">
        <div class="pg-eyebrow">
          <span class="pg-cat-tag">${esc(cat)}</span>
          ${year ? `<span aria-hidden="true">·</span><span>${esc(year)}</span>` : ''}
          ${p.client ? `<span aria-hidden="true">·</span><span>${esc(p.client)}</span>` : ''}
        </div>
        <h2 class="pg-title">${esc(p.title)}</h2>
        ${desc ? `<p class="pg-desc">${esc(desc)}</p>` : ''}
      </div>`;

    return href
      ? `<a class="pg-card" href="${esc(href)}" ${href.startsWith('http')?'target="_blank" rel="noopener noreferrer"':''}>${inner}</a>`
      : `<article class="pg-card">${inner}</article>`;
  }).join('');
}

async function loadProjects() {
  const grid = document.getElementById('pg-grid');
  grid.innerHTML = '<div class="pg-state">Loading projects...</div>';
  try {
    allProjects = await AppData.list('projects');
    renderProjects();
  } catch (e) {
    const msg = e?.message || 'Failed to load projects.';
    grid.innerHTML = `<div class="pg-state" style="color:#DC2626;">${esc(msg)} <button type="button" class="pg-btn" onclick="loadProjects()">Retry</button></div>`;
    AppData.toast(msg, 'error');
  }
}

function showAll() { pgLimit = 1000; renderProjects(); }
function setFilter(val, useYear) {
  pgFilter = val; pgLimit = PAGE_SIZE;
  const u = new URL(location);
  const k = useYear ? 'year' : 'cat';
  u.searchParams.delete('year'); u.searchParams.delete('cat');
  if (val) u.searchParams.set(k, val);
  history.replaceState({}, '', u);
  renderProjects();
}
function resetFilters() {
  pgQ.value = ''; pgFilter = ''; pgLimit = PAGE_SIZE;
  const u = new URL(location);
  u.searchParams.delete('q'); u.searchParams.delete('year'); u.searchParams.delete('cat');
  history.replaceState({}, '', u);
  renderProjects();
}

let t;
pgQ.addEventListener('input', () => {
  clearTimeout(t);
  t = setTimeout(() => {
    pgLimit = PAGE_SIZE;
    const u = new URL(location);
    pgQ.value.trim() ? u.searchParams.set('q', pgQ.value.trim()) : u.searchParams.delete('q');
    history.replaceState({}, '', u);
    allProjects ? renderProjects() : loadProjects();
  }, 180);
});
loadProjects();
</script>
<?php include 'footer.php'; ?>
