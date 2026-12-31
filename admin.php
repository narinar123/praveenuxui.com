<?php require_once 'auth.php'; require_login(); ?>
<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin — PRAVEEN UXUI</title>
<script src="/assets/js/app-data.js"></script>
<style>
*{box-sizing:border-box}body{margin:0;font-family:Inter,sans-serif;background:#09090B;color:#F4F4F5}
header{display:flex;justify-content:space-between;align-items:center;padding:14px 20px;background:#111113;border-bottom:1px solid #27272A}
a{color:#A1A1AA;text-decoration:none;margin-left:14px;font-size:14px}a:hover,.ed{color:#FF5722;cursor:pointer}
.w{max-width:960px;margin:24px auto;padding:0 16px}.tabs{display:flex;gap:8px;margin-bottom:16px;flex-wrap:wrap}
.tab{padding:8px 14px;background:#18181B;border:1px solid #27272A;border-radius:8px;color:#A1A1AA;cursor:pointer;font-size:13px}
.tab.on{background:#FF5722;color:#fff;border-color:#FF5722}
.c{background:#111113;border:1px solid #27272A;border-radius:10px;padding:16px;margin-bottom:16px}
label{display:block;font-size:12px;color:#A1A1AA;margin:10px 0 4px}
input,textarea{width:100%;padding:9px;border-radius:8px;border:1px solid #27272A;background:#09090B;color:#F4F4F5;font-size:14px}
textarea{min-height:90px}button{background:#FF5722;color:#fff;border:0;padding:9px 16px;border-radius:8px;cursor:pointer;margin-top:12px;font-weight:600}
button:disabled{opacity:.6}.del{background:#27272A;color:#F87171;padding:5px 10px;margin:0;font-size:12px}
.row{display:flex;justify-content:space-between;align-items:center;padding:10px 0;border-bottom:1px solid #27272A;gap:12px}
.row:last-child{border-bottom:0}
</style></head><body>
<header><strong>PRAVEEN UXUI / Admin</strong><nav><a href="/portfolio" target="_blank">Portfolio</a><a href="/blog" target="_blank">Blog</a><a href="/logout" style="color:#F87171">Logout</a></nav></header>
<div class="w">
  <div class="tabs">
    <button class="tab on" data-t="posts" onclick="go('posts')">Posts</button>
    <button class="tab" data-t="projects" onclick="go('projects')">Projects</button>
    <button class="tab" data-t="site" onclick="go('site')">Site Settings</button>
    <button class="tab" data-t="inquiries" onclick="go('inquiries')">Inquiries</button>
  </div>
  <div id="view"></div>
</div>
<script>
const esc = s => String(s ?? '').replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]));
let tab = new URLSearchParams(location.search).get('tab') || 'posts', rows = [], editId = null;

function go(t) {
  tab = t; editId = null;
  document.querySelectorAll('.tab').forEach(b => b.classList.toggle('on', b.dataset.t === t));
  history.replaceState({}, '', `?tab=${t}`);
  render();
}

async function render() {
  const v = document.getElementById('view');
  v.innerHTML = '<div class="c" style="color:#A1A1AA">Loading...</div>';
  try {
    if (tab === 'site') {
      const s = await AppData.list('site');
      const keys = ['name','brand','title','email','phone','location','availability'];
      v.innerHTML = `<div class="c"><form id="f">${keys.map(k => `<label>${k[0].toUpperCase()+k.slice(1)}</label><input name="${k}" value="${esc(s[k]||'')}">`).join('')}<button type="submit">Save Settings</button></form></div>`;
      document.getElementById('f').onsubmit = async e => {
        e.preventDefault(); const b = e.target.querySelector('button'); b.disabled = true;
        try { await AppData.create('site', Object.fromEntries(new FormData(e.target))); AppData.toast('Site settings saved'); }
        catch (err) { AppData.toast(err.message, 'error'); } finally { b.disabled = false; }
      };
      return;
    }
    rows = await AppData.list(tab);
    if (tab === 'inquiries') {
      v.innerHTML = `<div class="c">${rows.length ? rows.map(r => `<div class="row"><div><strong>${esc(r.name)}</strong> (${esc(r.email)})<div style="font-size:13px;color:#A1A1AA">${esc(r.subject)} — ${esc(r.message)}</div></div><button class="del" onclick="delItem(${r.id})">Del</button></div>`).join('') : '<div style="color:#A1A1AA">No inquiries yet.</div>'}</div>`;
      return;
    }
    const isP = tab === 'posts', cur = rows.find(r => r.id === editId) || {};
    const form = isP
      ? `<label>Title</label><input required name="title" value="${esc(cur.title||'')}"><label>Category</label><input name="category" value="${esc(cur.category||'UX Architecture')}"><label>Date</label><input type="date" name="date" value="${esc(cur.date||new Date().toISOString().slice(0,10))}"><label>Excerpt</label><textarea name="excerpt">${esc(cur.excerpt||'')}</textarea><label>Content</label><textarea name="content">${esc(cur.content||'')}</textarea>`
      : `<label>Title</label><input required name="title" value="${esc(cur.title||'')}"><label>Client</label><input name="client" value="${esc(cur.client||'')}"><label>Role</label><input name="role" value="${esc(cur.role||'')}"><label>Year</label><input name="year" value="${esc(cur.year||'2026')}"><label>Image URL/Path</label><input name="image" value="${esc(cur.image||'assets/img/projects/project-1.png')}"><label>Project URL</label><input name="url" value="${esc(cur.url||'')}"><label>Summary</label><textarea name="summary">${esc(cur.summary||'')}</textarea>`;
    v.innerHTML = `<div class="c"><h3 style="margin-top:0">${editId?'Edit':'Add'} ${isP?'Post':'Project'}</h3><form id="f">${form}<button type="submit">${editId?'Update':'Create'}</button>${editId?' <button type="button" class="del" onclick="editId=null;render()">Cancel</button>':''}</form></div>
      <div class="c">${rows.map(r => `<div class="row"><div><strong>${esc(r.title)}</strong><div style="font-size:12px;color:#A1A1AA">${esc(isP?`${r.category} · ${r.date}`:`${r.client} · ${r.year}`)}</div></div><div><a class="ed" onclick="editId=${r.id};render()">Edit</a> <button class="del" onclick="delItem(${r.id})">Del</button></div></div>`).join('') || '<div style="color:#A1A1AA">No items yet.</div>'}</div>`;
    document.getElementById('f').onsubmit = async e => {
      e.preventDefault(); const b = e.target.querySelector('button'); b.disabled = true;
      const body = Object.fromEntries(new FormData(e.target));
      try { editId ? await AppData.update(tab, editId, body) : await AppData.create(tab, body); AppData.toast('Saved'); editId = null; render(); }
      catch (err) { AppData.toast(err.message, 'error'); b.disabled = false; }
    };
  } catch (e) { v.innerHTML = `<div class="c" style="color:#F87171">${esc(e.message)}</div>`; AppData.toast(e.message, 'error'); }
}

async function delItem(id) {
  if (!confirm('Delete this item?')) return;
  try { await AppData.remove(tab, id); AppData.toast('Deleted'); render(); }
  catch (e) { AppData.toast(e.message, 'error'); }
}
go(tab);
</script></body></html>
