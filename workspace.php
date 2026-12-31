<?php require_once 'auth.php'; require_login(); ?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Workspace — PRAVEEN UXUI</title>
<script src="/assets/js/app-data.js"></script>
<style>
:root{--bg:#09090B;--rail:#0E0E11;--surface:#18181B;--hover:#1F1F24;--border:#232328;--text:#F4F4F5;--muted:#A1A1AA;--dim:#71717A;--accent:#FF5722}
*{box-sizing:border-box}body{margin:0;height:100vh;display:flex;background:var(--bg);color:var(--text);font-family:Inter,-apple-system,BlinkMacSystemFont,sans-serif;overflow:hidden;-webkit-font-smoothing:antialiased}
aside{width:248px;background:var(--rail);border-right:1px solid var(--border);display:flex;flex-direction:column;padding:12px 10px;transition:width .18s}
aside.col{width:60px}aside.col .lbl,aside.col .sec-t{display:none}
.r-top{display:flex;align-items:center;justify-content:space-between;padding:4px 6px 14px}
.brand{font-size:14px;font-weight:600;letter-spacing:-.01em}
.ibtn{background:none;border:0;color:var(--muted);width:30px;height:30px;border-radius:8px;cursor:pointer;display:grid;place-items:center}
.ibtn:hover{background:var(--hover);color:var(--text)}
.nav{display:flex;align-items:center;gap:10px;width:100%;padding:8px 10px;border:0;background:none;color:var(--muted);font-size:13px;border-radius:8px;cursor:pointer;text-align:left;text-decoration:none}
.nav:hover{background:var(--hover);color:var(--text)}.nav.on{background:var(--surface);color:var(--text);font-weight:500}
.nav svg{width:16px;height:16px;flex-shrink:0;stroke:currentColor;fill:none;stroke-width:1.7}
.sec-t{font-size:11px;color:var(--dim);padding:16px 10px 6px;font-weight:500}
.r-foot{margin-top:auto;padding-top:10px;border-top:1px solid var(--border);display:flex;align-items:center;gap:10px;padding:10px 8px 2px}
.av{width:28px;height:28px;border-radius:50%;background:var(--surface);border:1px solid var(--border);display:grid;place-items:center;font-size:11px;font-weight:600;color:var(--accent);flex-shrink:0}
main{flex:1;display:flex;flex-direction:column;min-width:0;position:relative}
.topbar{height:48px;display:flex;align-items:center;justify-content:space-between;padding:0 18px;border-bottom:1px solid transparent}
.scroll{flex:1;overflow-y:auto;padding:24px 20px 140px}
.col-c{max-width:760px;margin:0 auto;display:flex;flex-direction:column;gap:22px}
.msg-u{align-self:flex-end;background:var(--surface);padding:11px 16px;border-radius:20px;font-size:14px;line-height:1.5;max-width:78%;border:1px solid var(--border)}
.msg-a{font-size:14.5px;line-height:1.65;color:#E4E4E7}
.prev-card{background:var(--rail);border:1px solid var(--border);border-radius:14px;padding:14px 16px;display:flex;flex-direction:column;gap:10px}
.prev-card strong{font-size:13px;color:var(--text)}
.btn{height:32px;padding:0 13px;border-radius:999px;border:1px solid var(--border);background:var(--surface);color:var(--text);font-size:12.5px;font-weight:500;cursor:pointer}
.btn:hover{background:var(--hover)}.btn-p{background:var(--accent);border-color:var(--accent);color:#fff}
.comp-wrap{position:absolute;bottom:0;left:0;right:0;padding:12px 20px 18px;background:linear-gradient(to top,var(--bg) 72%,transparent)}
.comp{max-width:760px;margin:0 auto;background:var(--rail);border:1px solid var(--border);border-radius:26px;padding:8px 10px 8px 14px;display:flex;flex-direction:column;gap:6px;box-shadow:0 8px 32px rgba(0,0,0,.45)}
.comp:focus-within{border-color:#3F3F46}
.comp input[type=text]{width:100%;background:none;border:0;color:var(--text);font-size:14.5px;outline:none;padding:6px 2px}
.comp-b{display:flex;align-items:center;justify-content:space-between;gap:8px}
.grp{display:flex;align-items:center;gap:6px}
select{background:none;border:0;color:var(--muted);font-size:12.5px;padding:4px 6px;border-radius:8px;cursor:pointer;outline:none}
select:hover{background:var(--hover);color:var(--text)}
.send{width:32px;height:32px;border-radius:50%;border:0;background:var(--text);color:var(--bg);cursor:pointer;display:grid;place-items:center}
.send:hover{background:var(--accent);color:#fff}
.note{text-align:center;font-size:11px;color:var(--dim);margin-top:8px}
.tbl-row{display:flex;justify-content:space-between;align-items:center;padding:12px 0;border-bottom:1px solid var(--border);font-size:13.5px}
.tbl-row:last-child{border-bottom:0}.muted{color:var(--muted);font-size:12.5px}
</style></head><body>
<aside id="sb">
  <div class="r-top"><span class="brand lbl">PRAVEEN UXUI</span><button class="ibtn" onclick="sb.classList.toggle('col')" title="Toggle sidebar"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="3" width="18" height="18" rx="3"/><line x1="9" y1="3" x2="9" y2="21"/></svg></button></div>
  <button class="nav on" data-v="chat" onclick="go('chat')"><svg viewBox="0 0 24 24"><path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg><span class="lbl">New command</span></button>
  <button class="nav" data-v="posts" onclick="go('posts')"><svg viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h10"/></svg><span class="lbl">Blog posts</span></button>
  <button class="nav" data-v="projects" onclick="go('projects')"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg><span class="lbl">Portfolio</span></button>
  <button class="nav" data-v="leads" onclick="go('leads')"><svg viewBox="0 0 24 24"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg><span class="lbl">Inquiries</span></button>
  <div class="sec-t">Workspace</div>
  <a class="nav" href="/studio"><svg viewBox="0 0 24 24"><rect x="2" y="3" width="20" height="18" rx="2"/><line x1="12" y1="3" x2="12" y2="21"/></svg><span class="lbl">Split Studio</span></a>
  <a class="nav" href="/cloud"><svg viewBox="0 0 24 24"><path d="m16 18 6-6-6-6M8 6l-6 6 6 6"/></svg><span class="lbl">Code &amp; DB</span></a>
  <a class="nav" href="/portfolio" target="_blank"><svg viewBox="0 0 24 24"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6M15 3h6v6M10 14 21 3"/></svg><span class="lbl">Live site</span></a>
  <div class="r-foot"><div class="av">PK</div><div class="lbl" style="min-width:0"><div style="font-size:12.5px;font-weight:500">Praveen K</div><div style="font-size:11px;color:var(--dim)">Self-hosted</div></div></div>
</aside>
<main>
  <div class="topbar"><span class="muted" id="crumb">Workspace</span><div class="grp"><a class="nav" href="/logout" style="padding:4px 8px;font-size:12px">Logout</a></div></div>
  <div class="scroll"><div class="col-c" id="canvas"></div></div>
  <div class="comp-wrap">
    <div class="comp">
      <input id="inp" type="text" placeholder="Ask agent to create a post, add a project, or edit site...">
      <div class="comp-b">
        <div class="grp">
          <label class="ibtn" title="Attach"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg><input type="file" hidden></label>
          <select id="mode"><option>Create</option><option>Build</option><option>Edit</option><option>Ask</option></select>
        </div>
        <div class="grp">
          <select id="model">
            <option value="qwen3:8b">qwen3:8b</option>
            <option value="qwen3.5:9b">qwen3.5:9b</option>
            <option value="gemma4:12b">gemma4:12b</option>
            <option value="mistral:latest">mistral</option>
            <option value="ministral-3:8b">ministral-3:8b</option>
            <option value="llama3.1:8b">llama3.1:8b</option>
            <option value="qwen3.8:27b">qwen3.8:27b</option>
          </select>
          <button class="send" id="sbtn" onclick="send()" title="Send"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 19V5M5 12l7-7 7 7"/></svg></button>
        </div>
      </div>
    </div>
    <div class="note">Powered by local Ollama (ollama-ai) · Review previews before applying live</div>
  </div>
</main>
<script>
const esc=s=>String(s??'').replace(/[&<>"']/g,m=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]));
const sb=document.getElementById('sb'),cv=document.getElementById('canvas'),inp=document.getElementById('inp');
let pending=null,cur='chat';
async function go(v){
  cur=v;document.querySelectorAll('.nav[data-v]').forEach(b=>b.classList.toggle('on',b.dataset.v===v));
  document.getElementById('crumb').textContent=v==='chat'?'Workspace':v[0].toUpperCase()+v.slice(1);
  if(v==='chat'){if(!cv.dataset.hasChat)cv.innerHTML='<div style="padding:18vh 0 0;text-align:center"><h2 style="font-size:24px;font-weight:500;margin:0 0 8px;letter-spacing:-.02em">What would you like to update?</h2><div class="muted">Create posts, add portfolio projects, or edit your site with local Ollama.</div></div>';return;}
  cv.dataset.hasChat='';cv.innerHTML='<div class="muted">Loading...</div>';
  try{
    const rows=await AppData.list(v==='leads'?'inquiries':v);
    cv.innerHTML=rows.length?rows.map(r=>`<div class="tbl-row"><div><div style="font-weight:500">${esc(r.title||r.name)}</div><div class="muted">${esc(r.category||r.client||r.email||'')} ${esc(r.date||r.year||'')}</div></div><button class="btn" onclick="AppData.remove('${v==='leads'?'inquiries':v}',${r.id}).then(()=>go('${v}'))">Delete</button></div>`).join(''):'<div class="muted">No items yet.</div>';
  }catch(e){cv.innerHTML=`<div style="color:#F87171">${esc(e.message)}</div>`;}
}
async function send(){
  const p=inp.value.trim();if(!p)return;inp.value='';
  if(!cv.dataset.hasChat){cv.innerHTML='';cv.dataset.hasChat='1';}
  cv.insertAdjacentHTML('beforeend',`<div class="msg-u">${esc(p)}</div>`);
  const b=document.getElementById('sbtn');b.disabled=true;
  try{
    const res=await fetch('/api/agent.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({mode:document.getElementById('mode').value,prompt:p,endpoint:'http://ollama-ai:11434/v1/chat/completions',model:document.getElementById('model').value})});
    const d=await res.json();if(!res.ok)throw new Error(d.error||'Agent error');
    pending=d.proposed;
    cv.insertAdjacentHTML('beforeend',`<div class="prev-card"><strong>Preview · ${esc(pending.action)}</strong><div class="muted">${esc(pending.summary)}</div><div class="grp"><button class="btn btn-p" onclick="apply(this)">Apply live</button><button class="btn" onclick="this.closest('.prev-card').remove()">Cancel</button></div></div>`);
  }catch(e){cv.insertAdjacentHTML('beforeend',`<div class="msg-a" style="color:#F87171">${esc(e.message)}</div>`);}
  finally{b.disabled=false;document.querySelector('.scroll').scrollTop=99999;}
}
async function apply(btn){
  if(!pending)return;btn.disabled=true;
  try{
    if(pending.action==='create_post')await AppData.create('posts',pending.data||{});
    else if(pending.action==='create_project')await AppData.create('projects',pending.data||{});
    else if(pending.action==='update_site')await AppData.create('site',pending.data||{});
    AppData.toast('Applied live');btn.closest('.prev-card').querySelectorAll('button').forEach(x=>x.remove());pending=null;
  }catch(e){AppData.toast(e.message,'error');btn.disabled=false;}
}
inp.addEventListener('keydown',e=>{if(e.key==='Enter')send();});
go('chat');
</script></body></html>
