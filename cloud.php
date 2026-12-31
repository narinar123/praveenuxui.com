<?php require_once 'auth.php'; require_login(); ?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Cloud Studio — PRAVEEN UXUI</title>
<script src="/assets/js/app-data.js"></script>
<link rel="stylesheet" href="/assets/css/ds.css">
<style>
*{box-sizing:border-box}body{margin:0;background:#09090B;color:#F4F4F5;font-family:Inter,system-ui,sans-serif;height:100vh;display:flex;flex-direction:column;overflow:hidden}
.top{display:flex;justify-content:space-between;align-items:center;padding:10px 16px;background:#111113;border-bottom:1px solid #27272A;gap:8px;flex-wrap:wrap}
.grp{display:flex;align-items:center;gap:8px;flex-wrap:wrap}
.btn{background:#18181B;border:1px solid #27272A;color:#F4F4F5;padding:6px 12px;border-radius:8px;font-size:12px;cursor:pointer;text-decoration:none}
.btn:hover,.btn.on{border-color:#FF5722}.btn-p{background:#FF5722;border-color:#FF5722;color:#fff;font-weight:600}
.wrap{flex:1;display:flex;min-height:0}
.side{width:240px;background:#0D0D0F;border-right:1px solid #27272A;overflow-y:auto;padding:10px}
.main{flex:1;display:flex;flex-direction:column;padding:14px;overflow-y:auto;gap:12px}
.item{padding:6px 8px;border-radius:6px;font-size:12px;cursor:pointer;color:#A1A1AA;word-break:break-all}
.item:hover,.item.on{background:#18181B;color:#fff}
textarea,input,select{background:#111113;border:1px solid #27272A;color:#F4F4F5;border-radius:8px;padding:8px;font-size:12px}
textarea.code{width:100%;flex:1;min-height:300px;font-family:ui-monospace,monospace;line-height:1.45}
table{width:100%;border-collapse:collapse;font-size:12px}th,td{border:1px solid #27272A;padding:6px 8px;text-align:left;vertical-align:top}th{background:#18181B}
.card{background:#111113;border:1px solid #27272A;border-radius:10px;padding:14px}
.muted{color:#A1A1AA;font-size:12px}
</style></head><body>
<div class="top">
  <div class="grp">
    <strong>PRAVEEN UXUI / Cloud</strong>
    <button class="btn on" data-t="coder" onclick="tab('coder')">AI Coder &amp; Files</button>
    <button class="btn" data-t="db" onclick="tab('db')">Database</button>
    <button class="btn" data-t="backups" onclick="tab('backups')">Snapshots &amp; Rollback</button>
    <button class="btn" data-t="models" onclick="tab('models')">Models &amp; Plugins</button>
  </div>
  <div class="grp">
    <a class="btn" href="/studio">Studio</a>
    <a class="btn" href="/workspace">Workspace</a>
    <a class="btn" href="/admin">Admin</a>
  </div>
</div>
<div class="wrap">
  <div id="side" class="side"></div>
  <div id="main" class="main"></div>
</div>
<script>
const esc=s=>String(s??'').replace(/[&<>"']/g,m=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]));
const getCfg=()=>JSON.parse(localStorage.getItem('ai_cfg')||'{"endpoint":"http://ollama-ai:11434/v1/chat/completions","model":"qwen3:8b","api_key":""}');
let curFile='',curTab='coder';

async function api(url,body){
  const r=await fetch(url,body?{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(body)}:{});
  const d=await r.json();if(!r.ok)throw new Error(d.error||d.details||'Request failed');return d;
}

async function tab(t){
  curTab=t;document.querySelectorAll('.top button[data-t]').forEach(b=>b.classList.toggle('on',b.dataset.t===t));
  const side=document.getElementById('side'),main=document.getElementById('main');
  if(t==='coder'){
    const d=await api('/api/coder.php?action=list');
    side.innerHTML='<div class="muted" style="padding:4px 8px">Project Files</div>'+d.files.map(f=>`<div class="item ${f===curFile?'on':''}" onclick="openFile('${esc(f)}')">${esc(f)}</div>`).join('');
    if(!curFile&&d.files.length)return openFile(d.files[0]);
    if(!curFile)main.innerHTML='<div class="card muted">Select a file on the left.</div>';
  }else if(t==='db'){
    const d=await api('/api/tools.php?action=tables');
    side.innerHTML='<div class="muted" style="padding:4px 8px">SQLite Tables</div>'+d.tables.map(tb=>`<div class="item" onclick="openTable('${esc(tb)}')">${esc(tb)}</div>`).join('');
    if(d.tables.length)openTable(d.tables[0]);
  }else if(t==='backups'){
    side.innerHTML='<div class="muted" style="padding:8px">Auto snapshots created before every Apply.</div>';
    const d=await api('/api/coder.php?action=backups');
    main.innerHTML=`<div class="card"><strong>Snapshots (${d.backups.length})</strong>${d.backups.map(b=>`<div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid #27272A"><span class="muted">${esc(b)}</span><button class="btn" onclick="rollback('${esc(b)}')">Rollback</button></div>`).join('')||'<p class="muted">No backups yet.</p>'}</div>`;
  }else if(t==='models'){
    side.innerHTML='<div class="muted" style="padding:8px">Self-hosted AI &amp; Tool Registry</div>';
    const c=getCfg();
    const base=c.endpoint.replace(/\/v1\/.*$/,'');
    const d=await api('/api/tools.php?action=models&endpoint='+encodeURIComponent(base));
    main.innerHTML=`<div class="card"><strong>AI Endpoint (Ollama / LiteLLM)</strong><div style="display:grid;gap:8px;margin-top:10px"><input id="ep" value="${esc(c.endpoint)}"><input id="mo" value="${esc(c.model)}"><button class="btn btn-p" onclick="localStorage.setItem('ai_cfg',JSON.stringify({endpoint:ep.value,model:mo.value,api_key:''}));AppData.toast('Saved')">Save Settings</button></div></div>
    <div class="card"><strong>Detected Ollama Models (${d.models.length})</strong><div class="grp" style="margin-top:10px">${d.models.map(m=>`<button class="btn" onclick="localStorage.setItem('ai_cfg',JSON.stringify({...getCfg(),model:'${esc(m)}'}));AppData.toast('Active: ${esc(m)}');tab('models')">${esc(m)}</button>`).join('')||`<span class="muted">${esc(d.error||'None found')}</span>`}</div></div>`;
  }
}

async function openFile(f){
  curFile=f;
  document.querySelectorAll('#side .item').forEach(i=>i.classList.toggle('on',i.textContent===f));
  const d=await api('/api/coder.php?action=read&file='+encodeURIComponent(f));
  const c=getCfg();
  document.getElementById('main').innerHTML=`
    <div class="grp" style="justify-content:space-between"><strong>${esc(f)}</strong><span class="muted">Model: ${esc(c.model)}</span></div>
    <div class="grp"><input id="aip" style="flex:1" placeholder="Tell AI how to edit this file..."><button class="btn btn-p" id="gbtn" onclick="aiGen()">Generate Edit</button><button class="btn" onclick="saveFile()">Save &amp; Lint</button></div>
    <textarea id="code" class="code">${esc(d.content)}</textarea>`;
}

async function aiGen(){
  const p=document.getElementById('aip').value.trim();if(!p)return;
  const b=document.getElementById('gbtn');b.disabled=true;b.textContent='Generating...';
  try{
    const d=await api('/api/coder.php',{action:'generate',file:curFile,prompt:p,...getCfg()});
    document.getElementById('code').value=d.proposed;
    AppData.toast(`Generated (${d.old_len} → ${d.new_len} bytes). Review & click Save & Lint.`);
  }catch(e){AppData.toast(e.message,'error');}finally{b.disabled=false;b.textContent='Generate Edit';}
}

async function saveFile(){
  try{
    const d=await api('/api/coder.php',{action:'apply',file:curFile,content:document.getElementById('code').value});
    AppData.toast(d.backup?`Saved + Backup: ${d.backup}`:'Saved cleanly');
  }catch(e){AppData.toast(e.message,'error');}
}

async function rollback(b){
  if(!confirm('Restore '+b+'?'))return;
  try{const d=await api('/api/coder.php',{action:'rollback',backup:b});AppData.toast('Restored '+d.restored);}
  catch(e){AppData.toast(e.message,'error');}
}

async function openTable(tb){
  const d=await api('/api/tools.php?action=rows&table='+encodeURIComponent(tb));
  const cols=d.rows.length?Object.keys(d.rows[0]):[];
  document.getElementById('main').innerHTML=`<div class="card"><strong>${esc(tb)} (${d.rows.length} rows)</strong><div style="overflow-x:auto;margin-top:10px"><table><thead><tr>${cols.map(c=>`<th>${esc(c)}</th>`).join('')}</tr></thead><tbody>${d.rows.map(r=>`<tr>${cols.map(c=>`<td>${esc(String(r[c]??'').slice(0,120))}</td>`).join('')}</tr>`).join('')}</tbody></table></div></div>`;
}

tab('coder');
</script></body></html>
