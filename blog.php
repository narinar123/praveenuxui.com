<?php include 'header.php'; ?>
<script src="/assets/js/app-data.js"></script>
<main>
  <section class="content-box-area mt-4">
    <div class="container">
      <div class="card content-box-card">
        <div class="card-body">
          <div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:12px;margin-bottom:20px;">
            <div>
              <h1 class="main-title" style="margin:0;">Articles & <span>Insights</span></h1>
            </div>
            <div style="display:flex;gap:8px;align-items:center;">
              <input id="bl-q" type="search" placeholder="Search articles..." style="background:#09090B;border:1px solid #27272A;color:#F4F4F5;padding:8px 14px;border-radius:999px;font-size:13px;">
              <a href="/admin?tab=posts" style="color:#FF5722;font-size:13px;font-weight:600;text-decoration:none;">+ Manage</a>
            </div>
          </div>
          <div id="bl-list" class="row g-4"></div>
        </div>
      </div>
    </div>
  </section>
</main>
<script>
const esc = s => String(s ?? '').replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]));
async function loadPosts() {
  const el = document.getElementById('bl-list');
  el.innerHTML = '<div class="col-12" style="color:#A1A1AA;">Loading articles...</div>';
  try {
    const q = document.getElementById('bl-q').value.trim();
    const posts = await AppData.list('posts', q ? { q } : {});
    if (!posts.length) { el.innerHTML = '<div class="col-12" style="color:#A1A1AA;">No articles found.</div>'; return; }
    el.innerHTML = posts.map(p => `
      <div class="col-md-6">
        <div style="padding:20px;border:1px solid #27272A;border-radius:12px;background:#111113;height:100%;">
          <div style="font-size:12px;color:#A1A1AA;margin-bottom:6px;">${esc(p.category)} · ${esc(p.date)}</div>
          <h4 style="margin-bottom:8px;"><a href="/article?slug=${encodeURIComponent(p.slug)}" style="color:#F4F4F5;text-decoration:none;">${esc(p.title)}</a></h4>
          <p style="font-size:14px;color:#A1A1AA;margin-bottom:12px;">${esc(p.excerpt)}</p>
          <a href="/article?slug=${encodeURIComponent(p.slug)}" style="color:#FF5722;font-size:13px;font-weight:600;text-decoration:none;">Read Article →</a>
        </div>
      </div>`).join('');
  } catch (e) { el.innerHTML = `<div class="col-12" style="color:#F87171;">${esc(e.message)}</div>`; AppData.toast(e.message, 'error'); }
}
let bt; document.getElementById('bl-q').addEventListener('input', () => { clearTimeout(bt); bt = setTimeout(loadPosts, 200); });
loadPosts();
</script>
<?php include 'footer.php'; ?>
