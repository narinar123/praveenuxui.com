<?php
// DESIGN_SYSTEM_WIRED
$GLOBALS['__ds_prompt_suffix'] = (static function (): string {
    $root = dirname(__DIR__);
    $spec = is_file($root . '/DESIGN.md') ? substr((string)file_get_contents($root . '/DESIGN.md'), 0, 4000) : '';
    $skills = glob($root . '/design-system/skills/*.md') ?: [];
    $names = array_slice(array_map('basename', $skills), 0, 12);
    $out = $spec !== '' ? "\n\n## Active Design System (DESIGN.md)\n" . $spec : '';
    if ($names) $out .= "\nWired skills: " . implode(', ', $names);
    return $out;
})();
header('Content-Type: application/json');
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../db.php';
if (!is_logged_in()) { http_response_code(401); echo json_encode(['error' => 'Unauthorized']); exit; }

$pdo = get_db();
$pdo->exec("CREATE TABLE IF NOT EXISTS generation_history (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  mode TEXT,
  model TEXT,
  prompt TEXT,
  reply TEXT DEFAULT '',
  created_at TEXT DEFAULT CURRENT_TIMESTAMP
)");
try { $pdo->exec("ALTER TABLE generation_history ADD COLUMN reply TEXT DEFAULT ''"); } catch (Throwable $e) {}

$pdo->exec("CREATE TABLE IF NOT EXISTS agent_artifacts (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  command TEXT NOT NULL,
  role TEXT NOT NULL,
  title TEXT NOT NULL,
  content_md TEXT NOT NULL,
  challenges_md TEXT DEFAULT '',
  created_at TEXT DEFAULT CURRENT_TIMESTAMP
)");

$roles = [
  'pm' => 'Product Manager: turn rough ideas into problem, ICP, scope, P0/P1/P2, and flag unvalidated assumptions.',
  'prd' => 'PRD Agent: write structured PRDs with scope, FR/NFR, user stories, acceptance criteria, API/data model, risks, DoD.',
  'research' => 'Research Agent: validate stack, competitors, alternatives, and separate verified facts from guesses.',
  'ux' => 'UX/UI Design Agent: design journeys, screens, components, navigation, accessibility, and calm dark/light specs.',
  'architect' => 'Solution Architect: design frontend/backend/SQLite/API architecture, data flows, auth, and security guards.',
  'coder' => 'Coding Agent: propose scoped, maintainable code changes aligned with PRD and schema; never claim unrun tests.',
  'reviewer' => 'Code Review Agent: find bugs, SQLi/XSS/SSRF/traversal risks, perf issues, and exact fixes.',
  'qa' => 'QA Agent: build test plans, edge cases, acceptance checks, and state what is verified vs unverified.',
  'devops' => 'DevOps Agent: plan Docker/Apache/.htaccess rules, 403 locks, backups, php -l gates, and rollback steps.',
  'project_manager' => 'Project Manager: break work into milestones, dependencies, blockers, ADRs, and sync PRD/API/DB/UI.',
];

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
  $hist = $pdo->query("SELECT id, mode, model, prompt, reply, created_at FROM generation_history ORDER BY id DESC LIMIT 30")->fetchAll(PDO::FETCH_ASSOC);
  $arts = $pdo->query("SELECT id, command, role, title, content_md, challenges_md, created_at FROM agent_artifacts ORDER BY id DESC LIMIT 20")->fetchAll(PDO::FETCH_ASSOC);
  echo json_encode(['history' => array_reverse($hist), 'artifacts' => $arts, 'roles' => array_keys($roles)]);
  exit;
}

$in = json_decode(file_get_contents('php://input'), true) ?: [];
$command = strtoupper(trim((string)($in['command'] ?? '')));
$role = strtolower(trim((string)($in['role'] ?? 'pm')));
if (!isset($roles[$role])) $role = 'pm';
$mode = trim((string)($in['mode'] ?? 'Ask'));
$model = trim((string)($in['model'] ?? 'qwen3:8b'));
$prompt = trim((string)($in['prompt'] ?? ''));
if ($prompt === '') { http_response_code(400); echo json_encode(['error' => 'Prompt required']); exit; }

$pipelines = [
  'CREATE PRD' => ['pm', 'research', 'prd', 'project_manager'],
  'DESIGN ARCHITECTURE' => ['ux', 'architect', 'devops'],
  'REVIEW CODE' => ['coder', 'reviewer', 'qa'],
  'AUDIT PROJECT' => ['architect', 'reviewer', 'devops', 'qa'],
];
$chain = $pipelines[$command] ?? [$role];

$endpoint = trim((string)($in['endpoint'] ?? 'http://ollama-ai:11434/v1/chat/completions'));
$allowedEndpoints = ['http://ollama-ai:11434/v1/chat/completions', 'http://host.docker.internal:11435/v1/chat/completions', 'http://127.0.0.1:11435/v1/chat/completions'];
if (!in_array($endpoint, $allowedEndpoints, true)) { http_response_code(400); echo json_encode(['error' => 'Disallowed AI endpoint']); exit; }

$context = '';
$outputs = [];

foreach ($chain as $stepRole) {
  $sys = $roles[$stepRole] . ' Always output two sections: ## Deliverable and ## Challenges & Assumptions.';
  $userMsg = $context === ''
    ? ($command ? "Command: {$command}\nIdea/Request: {$prompt}" : $prompt)
    : "Command: {$command}\nOriginal Request: {$prompt}\nPrior Team Output:\n{$context}";

  $payload = json_encode([
    'model' => $model,
    'temperature' => 0.2,
    'messages' => [
      ['role' => 'system', 'content' => $sys],
      ['role' => 'user', 'content' => $userMsg],
    ],
  ]);

  $ch = curl_init($endpoint);
  curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => $payload,
    CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 45,
  ]);
  $raw = curl_exec($ch);
  $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
  $err = curl_error($ch);
  curl_close($ch);

  $reply = '';
  if ($raw && $code >= 200 && $code < 300) {
    $j = json_decode($raw, true);
    $reply = (string)($j['choices'][0]['message']['content'] ?? '');
  }
  if ($reply === '') {
    $reply = "## Deliverable\n[UNVERIFIED] Ollama endpoint did not return a completion ({$err} HTTP {$code}) for {$stepRole}.\n\n## Challenges & Assumptions\n- Confirm ollama-ai is running and model '{$model}' is pulled.";
  }

  $parts = preg_split('/^##\s*Challenges\s*&\s*Assumptions\s*$/mi', $reply, 2);
  $deliv = trim($parts[0] ?? $reply);
  $chall = trim($parts[1] ?? '');

  $outputs[] = ['role' => $stepRole, 'deliverable' => $deliv, 'challenges' => $chall];
  $context .= "\n[{$stepRole}]\n{$deliv}\n";

  $ins = $pdo->prepare("INSERT INTO agent_artifacts (command, role, title, content_md, challenges_md) VALUES (?, ?, ?, ?, ?)");
  $title = ($command ?: strtoupper($stepRole)) . ': ' . mb_substr($prompt, 0, 72);
  $ins->execute([$command ?: 'CHAT', $stepRole, $title, $deliv, $chall]);
}

$combined = implode("\n\n---\n\n", array_map(
  fn($o) => "### " . strtoupper($o['role']) . "\n" . $o['deliverable'] . ($o['challenges'] ? "\n\n**Challenges & Assumptions:**\n" . $o['challenges'] : ''),
  $outputs
));

$stmt = $pdo->prepare("INSERT INTO generation_history (mode, model, prompt, reply) VALUES (?, ?, ?, ?)");
$stmt->execute([$command ?: $mode, $model, $prompt, $combined]);

echo json_encode([
  'ok' => true,
  'command' => $command ?: null,
  'chain' => $chain,
  'steps' => $outputs,
  'reply' => $combined,
]);
