<?php include 'header.php'; ?>
<script src="/assets/js/app-data.js"></script>
<main>
  <section class="content-box-area mt-4">
    <div class="container">
      <div class="card content-box-card">
        <div class="card-body">
          <a href="/blog" style="color:#FF5722;font-size:14px;display:inline-block;margin-bottom:16px;text-decoration:none;">← Back to Articles</a>
          <div id="art-body" style="color:#A1A1AA;">Loading article...</div>
        </div>
      </div>
    </div>
  </section>
</main>
<script>
const esc = s => String(s ?? '').replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]));
(async () => {
  const el = document.getElementById('art-body');
  const slug = new URLSearchParams(location.search).get('slug') || '';
  try {
    const posts = await AppData.list('posts');
    const post = posts.find(p => p.slug === slug || String(p.id) === slug) || posts[0];
    if (!post) { el.textContent = 'Article not found.'; return; }
    el.innerHTML = `
      <div style="font-size:13px;color:#A1A1AA;margin-bottom:8px;">${esc(post.category)} · ${esc(post.date)}</div>
      <h1 class="main-title" style="margin-bottom:14px;">${esc(post.title)}</h1>
      <p style="font-size:16px;color:#E4E4E7;margin-bottom:20px;">${esc(post.excerpt)}</p>
      <div style="line-height:1.75;font-size:15px;color:#D4D4D8;white-space:pre-line;">${esc(post.content)}</div>`;
  } catch (e) { el.innerHTML = `<span style="color:#F87171;">${esc(e.message)}</span>`; AppData.toast(e.message, 'error'); }
})();
</script>
<?php include 'footer.php'; ?>
