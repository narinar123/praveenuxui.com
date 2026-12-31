<?php
require_once 'auth.php';

$error = '';
$next = $_GET['next'] ?? '/studio';
$next = preg_replace('/[^a-zA-Z0-9._\-\/?=&]/', '', (string)$next);
if ($next === '' || str_starts_with($next, 'http') || str_starts_with($next, '//')) {
    $next = '/studio';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string)($_POST['username'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    $csrf = $_POST['csrf_token'] ?? '';
    $postNext = $_POST['next'] ?? $next;
    $postNext = preg_replace('/[^a-zA-Z0-9._\-\/?=&]/', '', (string)$postNext);
    if ($postNext === '' || str_starts_with($postNext, 'http') || str_starts_with($postNext, '//')) {
        $postNext = '/studio';
    }

    if (!verify_csrf($csrf)) {
        $error = 'Invalid session token. Refresh and try again.';
    } elseif ($username === auth_admin_user() && auth_verify_password($password)) {
        session_regenerate_id(true);
        $_SESSION['admin_logged_in'] = true;
        header('Location: ' . $postNext);
        exit();
    } else {
        $error = 'Invalid credentials. Please try again.';
    }
}

if (is_logged_in()) {
    header('Location: ' . $next);
    exit();
}

$token = csrf_token();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Sign in — PRAVEEN UXUI</title>
  <style>
    * { box-sizing: border-box; }
    html, body {
      margin: 0;
      width: 100%;
      height: 100%;
      background: #09090B;
      color: #F4F4F5;
      font-family: Inter, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
      -webkit-font-smoothing: antialiased;
    }
    .split {
      display: grid;
      grid-template-columns: 1.15fr 1fr;
      min-height: 100vh;
      width: 100%;
    }
    .brand-pane {
      position: relative;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      padding: 40px 48px;
      background: #0C0C0F;
      border-right: 1px solid #232328;
      overflow: hidden;
    }
    .brand-pane::before {
      content: "";
      position: absolute;
      inset: 0;
      background-image:
        linear-gradient(to right, rgba(255, 255, 255, 0.03) 1px, transparent 1px),
        linear-gradient(to bottom, rgba(255, 255, 255, 0.03) 1px, transparent 1px);
      background-size: 56px 56px;
      pointer-events: none;
    }
    .brand-top, .brand-center, .brand-bottom { position: relative; z-index: 1; }
    .brand-top {
      display: flex;
      align-items: center;
      justify-content: space-between;
    }
    .back {
      color: #A1A1AA;
      text-decoration: none;
      font-size: 13px;
      border: 1px solid #27272A;
      padding: 7px 12px;
      border-radius: 8px;
      background: #111114;
    }
    .back:hover { color: #F4F4F5; border-color: #3F3F46; }
    .logo-lockup {
      display: flex;
      flex-direction: column;
      gap: 20px;
      max-width: 520px;
    }
    .mark {
      width: 68px;
      height: 68px;
      border-radius: 18px;
      background: #141418;
      border: 1px solid #2B2B32;
      display: grid;
      place-items: center;
    }
    .wordmark {
      font-size: clamp(36px, 4.4vw, 58px);
      font-weight: 700;
      line-height: 1.02;
      letter-spacing: -0.04em;
      margin: 0;
    }
    .wordmark span { color: #FF5722; }
    .tagline {
      margin: 0;
      font-size: 16px;
      line-height: 1.6;
      color: #A1A1AA;
      max-width: 44ch;
    }
    .brand-bottom {
      display: flex;
      gap: 24px;
      font-size: 12px;
      color: #71717A;
      letter-spacing: 0.04em;
      text-transform: uppercase;
    }
    .auth-pane {
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 48px;
      background: #09090B;
      min-height: 100vh;
    }
    .auth-box {
      width: 100%;
      max-width: 390px;
    }
    .auth-kicker {
      font-size: 12px;
      font-weight: 600;
      color: #FF5722;
      text-transform: uppercase;
      letter-spacing: 0.08em;
      margin-bottom: 10px;
    }
    h1 {
      margin: 0 0 8px;
      font-size: 28px;
      font-weight: 600;
      letter-spacing: -0.03em;
    }
    .sub {
      margin: 0 0 28px;
      font-size: 14px;
      color: #A1A1AA;
    }
    .err {
      background: rgba(239, 68, 68, 0.12);
      border: 1px solid rgba(239, 68, 68, 0.45);
      color: #FCA5A5;
      padding: 11px 13px;
      border-radius: 9px;
      font-size: 13px;
      margin-bottom: 18px;
    }
    label {
      display: block;
      font-size: 12.5px;
      font-weight: 500;
      color: #D4D4D8;
      margin-bottom: 7px;
    }
    input[type="text"], input[type="password"] {
      width: 100%;
      height: 44px;
      padding: 0 14px;
      border-radius: 9px;
      border: 1px solid #27272A;
      background: #111114;
      color: #F4F4F5;
      font-size: 14px;
      margin-bottom: 16px;
      outline: none;
    }
    input:focus {
      border-color: #FF5722;
      box-shadow: 0 0 0 3px rgba(255, 87, 34, 0.14);
    }
    button {
      width: 100%;
      height: 46px;
      border: 0;
      border-radius: 9px;
      background: #FF5722;
      color: #FFFFFF;
      font-size: 14px;
      font-weight: 600;
      cursor: pointer;
      margin-top: 6px;
    }
    button:hover { background: #E64A19; }
    @media (max-width: 900px) {
      .split { grid-template-columns: 1fr; }
      .brand-pane { min-height: 36vh; padding: 28px; border-right: 0; border-bottom: 1px solid #232328; }
      .auth-pane { min-height: 64vh; padding: 32px 24px; }
    }
  </style>
</head>
<body>
  <div class="split">
    <section class="brand-pane" aria-label="Brand">
      <div class="brand-top">
        <span style="font-size:13px;font-weight:600;letter-spacing:0.06em;color:#E4E4E7;">PRAVEEN UXUI</span>
        <a class="back" href="/">← Live Site</a>
      </div>
      <div class="brand-center logo-lockup">
        <div class="mark" aria-hidden="true">
          <svg width="34" height="34" viewBox="0 0 36 36" fill="none">
            <rect x="4" y="4" width="18" height="18" rx="4" stroke="#F4F4F5" stroke-width="2.4"/>
            <rect x="14" y="14" width="18" height="18" rx="4" fill="#FF5722"/>
          </svg>
        </div>
        <h2 class="wordmark">PRAVEEN<span>.</span>UXUI</h2>
        <p class="tagline">Architecture studio, local agentic workspace, and live content cloud.</p>
      </div>
      <div class="brand-bottom">
        <span>Studio</span>
        <span>Workspace</span>
        <span>Cloud</span>
      </div>
    </section>

    <main class="auth-pane">
      <form class="auth-box" method="POST" action="/login">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($token, ENT_QUOTES) ?>">
        <input type="hidden" name="next" value="<?= htmlspecialchars($next, ENT_QUOTES) ?>">
        <div class="auth-kicker">Authentication</div>
        <h1>Sign in</h1>
        <p class="sub">Enter your operator credentials to continue.</p>
        <?php if ($error !== ''): ?>
          <div class="err"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <label for="u">Username</label>
        <input id="u" name="username" type="text" required autocomplete="username" autofocus placeholder="admin">
        <label for="p">Password</label>
        <input id="p" name="password" type="password" required autocomplete="current-password" placeholder="Enter password">
        <button type="submit">Continue</button>
      </form>
    </main>
  </div>
</body>
</html>
