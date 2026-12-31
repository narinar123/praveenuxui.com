<?php
require_once __DIR__ . '/auth.php';
require_login();
?>
<!doctype html>
<html lang="en" data-theme="dark">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>PRANUCHAT — Local AI & Operations</title>
  <link rel="stylesheet" href="/assets/css/pranuchat.css">
</head>
<body>
  <div class="pc-app">
    <aside class="pc-rail">
      <div class="pc-brand">
        <a class="pc-logo" href="/studio"><span class="pc-mark"></span>PRANUCHAT</a>
      </div>
      <nav class="pc-nav" aria-label="Workspace sections">
        <button class="pc-tab is-active" data-tab="chat" data-label="Chat">Chat <span class="pc-pill">Live</span></button>
        <button class="pc-tab" data-tab="ai-agents" data-label="AI Agents">AI Agents <span class="pc-pill">Run</span></button>
        <button class="pc-tab" data-tab="models" data-label="Models">Models <span class="pc-pill">Ollama</span></button>
        <button class="pc-tab" data-tab="code" data-label="Code Builder">Code Builder <span class="pc-pill">Diff</span></button>
        <button class="pc-tab" data-tab="workers" data-label="Workers & Cloud">Workers &amp; Cloud <span class="pc-pill">SQLite</span></button>
      </nav>
      <div class="pc-rail-foot">
        <div class="pc-status"><span id="pc-ollama-dot" class="pc-dot"></span><span id="pc-ollama-status">Checking Ollama...</span></div>
        <div style="display:flex;gap:12px;">
          <a class="pc-link" href="/">Site</a>
          <a class="pc-link" href="/workspace">Workspace</a>
          <a class="pc-link" href="/cloud">Cloud</a>
          <a class="pc-link" href="/admin">Admin</a>
        </div>
      </div>
    </aside>

    <div class="pc-main">
      <header class="pc-top">
        <strong id="pc-heading" style="font-size:15px;letter-spacing:-0.01em;">Chat</strong>
        <div class="pc-controls">
          <select id="mode" class="pc-select" aria-label="Mode">
            <option value="Ask">Ask</option>
            <option value="Create">Create</option>
            <option value="Build">Build</option>
            <option value="Edit">Edit</option>
          </select>
          <select id="model" class="pc-select" aria-label="Model">
            <option value="qwen3:8b">qwen3:8b</option>
          </select>
          <button id="pc-theme-toggle" type="button" class="pc-btn">Light Mode</button>
        </div>
      </header>

      <main class="pc-body">
        <section class="pc-view is-active" data-view="chat">
          <div class="pc-card"><div id="pc-log" class="pc-log"></div></div>
          <div class="pc-composer">
            <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;">
              <select id="pc-command" class="pc-select" aria-label="Command">
                <option value="">Single Agent</option>
                <option value="CREATE PRD">CREATE PRD (PM→Research→PRD→ProjMgr)</option>
                <option value="DESIGN ARCHITECTURE">DESIGN ARCHITECTURE</option>
                <option value="REVIEW CODE">REVIEW CODE</option>
                <option value="AUDIT PROJECT">AUDIT PROJECT</option>
              </select>
              <select id="pc-role" class="pc-select" aria-label="Agent Role">
                <option value="pm">1. Product Manager</option>
                <option value="prd">2. PRD Agent</option>
                <option value="research">3. Research Agent</option>
                <option value="ux">4. UX/UI Design</option>
                <option value="architect">5. Solution Architect</option>
                <option value="coder">6. Coding Agent</option>
                <option value="reviewer">7. Code Review</option>
                <option value="qa">8. QA / Testing</option>
                <option value="devops">9. DevOps Agent</option>
                <option value="project_manager">10. Project Manager</option>
              </select>
              <button id="pc-prd-btn" type="button" class="pc-btn">Run PRD Pipeline</button>
            </div>
            <div class="pc-chips">
              <button type="button" class="pc-chip" data-mode="Create" data-prompt="Create a blog post about human-centered AI agentic design systems.">+ Blog Post</button>
              <button type="button" class="pc-chip" data-mode="Create" data-prompt="Create a portfolio project titled Enterprise FinTech Dashboard for client GlobalBank, year 2026.">+ Project</button>
              <button type="button" class="pc-chip" data-mode="Edit" data-prompt="Update site availability to Open for Q1 2027 Advisory.">Edit Status</button>
              <button type="button" class="pc-chip" data-mode="Ask" data-prompt="Summarize what pages and tables are on my site right now.">Site Audit</button>
            </div>
            <textarea id="prompt" class="pc-textarea" placeholder="Message PRANUCHAT (SQLite-persisted)..."></textarea>
            <div style="display:flex;justify-content:space-between;align-items:center;">
              <span style="font-size:12px;color:var(--pc-dim);">/api/agent.php → SQLite generation_history</span>
              <button id="pc-send" type="button" class="pc-btn pc-btn-primary">Send</button>
            </div>
          </div>
        <div id="pc-artifacts" class="pc-grid"></div>
        </section>

        <section class="pc-view" data-view="ai-agents">
          <div class="pc-grid">
            <div class="pc-card">
              <strong>Content Architect</strong>
              <p style="color:var(--pc-muted);font-size:13px;margin:6px 0 12px;">Drafts structured SQLite post/project actions.</p>
              <button type="button" class="pc-btn pc-btn-primary" data-agent-mode="Create" data-agent-prompt="Create a blog post on calm dark-mode design systems for local AI tools.">Run Now</button>
            </div>
            <div class="pc-card">
              <strong>Site Auditor</strong>
              <p style="color:var(--pc-muted);font-size:13px;margin:6px 0 12px;">Audits routes, tables, and security posture.</p>
              <button type="button" class="pc-btn" data-agent-mode="Ask" data-agent-prompt="Audit praveenuxui.com routes, SQLite tables, and next hardening steps.">Run Audit</button>
            </div>
          </div>
        </section>

        <section class="pc-view" data-view="models">
          <div id="pc-models-list" class="pc-grid"></div>
        </section>

        <section class="pc-view" data-view="code">
          <div class="pc-card" style="display:flex;flex-direction:column;gap:10px;">
            <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;">
              <select id="pc-file" class="pc-select">
                <option value="home-live.php">home-live.php</option>
                <option value="components.php">components.php</option>
                <option value="login.php">login.php</option>
                <option value="assets/css/pranuchat.css">assets/css/pranuchat.css</option>
              </select>
              <button id="pc-diff-btn" type="button" class="pc-btn">Preview Diff</button>
              <button id="pc-save-btn" type="button" class="pc-btn pc-btn-primary">Save &amp; Lint</button>
            </div>
            <textarea id="pc-editor" class="pc-textarea" style="min-height:280px;font-family:ui-monospace,monospace;font-size:12.5px;background:var(--pc-bg);border:1px solid var(--pc-border);border-radius:8px;padding:12px;"></textarea>
            <pre id="pc-diff" style="margin:0;padding:12px;border-radius:8px;background:var(--pc-bg);border:1px solid var(--pc-border);max-height:220px;overflow:auto;font-size:12px;">Diff output appears here.</pre>
          </div>
        </section>

        <section class="pc-view" data-view="workers">
          <div id="pc-workers-data" class="pc-grid"></div>
          <div class="pc-card" style="display:flex;gap:12px;flex-wrap:wrap;">
            <a class="pc-btn" href="/workspace">Open Full Workspace</a>
            <a class="pc-btn" href="/cloud">Open Cloud Panel</a>
            <a class="pc-btn" href="/admin">Open Admin CRUD</a>
          </div>
        </section>
      </main>
    </div>
  </div>
  <script src="/assets/js/pranuchat.js"></script>
</body>
</html>
