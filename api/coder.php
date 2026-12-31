<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../auth.php';
if (!is_logged_in()) { http_response_code(401); echo json_encode(['error'=>'Unauthorized']); exit; }

$root = realpath(__DIR__ . '/..');
$bakDir = $root . '/backups';
if (!is_dir($bakDir)) mkdir($bakDir, 0775, true);

function safe_path(string $root, string $rel): ?string {
    $rel = ltrim(str_replace(['..', "\0"], '', $rel), '/');
    if (!$rel || preg_match('#^(data|backups)/#', $rel)) return null;
    $full = $root . '/' . $rel;
    if (!preg_match('/\.(php|css|js|html|json|md|txt)$/i', $rel)) return null;
    return $full;
}

$in = json_decode(file_get_contents('php://input'), true) ?: $_GET;
$act = $in['action'] ?? 'list';

if ($act === 'list') {
    $out = [];
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS));
    foreach ($it as $f) {
        if (!$f->isFile()) continue;
        $rel = ltrim(substr($f->getPathname(), strlen($root)), '/');
        if (preg_match('#^(data|backups|vendor|assets/img|\.git)/#', $rel)) continue;
        if (preg_match('/\.(php|css|js|html|json|md|txt)$/i', $rel)) $out[] = $rel;
    }
    sort($out);
    echo json_encode(['files'=>$out]);
    exit;
}

if ($act === 'read') {
    $p = safe_path($root, $in['file'] ?? '');
    if (!$p || !is_file($p)) { http_response_code(404); echo json_encode(['error'=>'File not found']); exit; }
    echo json_encode(['file'=>$in['file'], 'content'=>file_get_contents($p)]);
    exit;
}

if ($act === 'generate') {
    $rel = $in['file'] ?? '';
    $prompt = trim($in['prompt'] ?? '');
    $endpoint = trim($in['endpoint'] ?? 'http://ollama-ai:11434/v1/chat/completions');
$allowedEndpoints = ['http://ollama-ai:11434/v1/chat/completions', 'http://host.docker.internal:11435/v1/chat/completions', 'http://127.0.0.1:11435/v1/chat/completions'];
if (!in_array($endpoint, $allowedEndpoints, true)) { http_response_code(400); echo json_encode(['error' => 'Disallowed AI endpoint']); exit; }

    $model = trim($in['model'] ?? 'qwen3:8b');
    $apiKey = trim($in['api_key'] ?? '');
    $p = safe_path($root, $rel);
    if (!$p || !$prompt) { http_response_code(400); echo json_encode(['error'=>'Invalid file or prompt']); exit; }
    $current = is_file($p) ? file_get_contents($p) : '';
    $sys = "You are a senior full-stack PHP/JS/CSS developer. Return ONLY the complete updated file content with NO markdown fences, NO explanations, NO backticks.";
    $user = "File: $rel\nInstruction: $prompt\n\nCurrent content:\n$current";
    $ch = curl_init($endpoint);
    $hdr = ['Content-Type: application/json'];
    if ($apiKey) $hdr[] = "Authorization: Bearer $apiKey";
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode(['model'=>$model, 'messages'=>[['role'=>'system','content'=>$sys],['role'=>'user','content'=>$user]], 'temperature'=>0.2]),
        CURLOPT_HTTPHEADER => $hdr,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 90,
    ]);
    $raw = curl_exec($ch);
    $err = curl_error($ch);
    curl_close($ch);
    if ($err || !$raw) { http_response_code(502); echo json_encode(['error'=>$err ?: 'Empty response from AI endpoint']); exit; }
    $j = json_decode($raw, true);
    $code = $j['choices'][0]['message']['content'] ?? '';
    $code = preg_replace('/^```[a-zA-Z]*\s*|\s*```$/m', '', trim($code));
    if (!$code) { http_response_code(502); echo json_encode(['error'=>'Model returned empty code']); exit; }
    echo json_encode(['ok'=>true, 'file'=>$rel, 'proposed'=>$code, 'old_len'=>strlen($current), 'new_len'=>strlen($code)]);
    exit;
}

if ($act === 'diff') {
    $rel = $in['file'] ?? '';
    $proposed = (string)($in['content'] ?? '');
    $p = safe_path($root, $rel);
    if (!$p) { http_response_code(400); echo json_encode(['error'=>'Invalid file']); exit; }
    $orig = is_file($p) ? file_get_contents($p) : '';
    $a = explode("\n", $orig); $b = explode("\n", $proposed);
    $max = max(count($a), count($b)); $lines = [];
    for ($i = 0; $i < $max; $i++) {
        $l1 = $a[$i] ?? null; $l2 = $b[$i] ?? null;
        if ($l1 === $l2) continue;
        if ($l1 !== null) $lines[] = '- ' . $l1;
        if ($l2 !== null) $lines[] = '+ ' . $l2;
    }
    echo json_encode(['ok'=>true, 'diff'=>implode("\n", array_slice($lines, 0, 200)), 'changes'=>count($lines)]);
    exit;
}

if ($act === 'apply') {
    $rel = $in['file'] ?? '';
    $code = $in['content'] ?? '';
    $p = safe_path($root, $rel);
    if (!$p || !strlen($code)) { http_response_code(400); echo json_encode(['error'=>'Invalid file or empty content']); exit; }
    if (!is_dir(dirname($p))) mkdir(dirname($p), 0775, true);

    if (preg_match('/\.php$/i', $rel)) {
        $tmp = $bakDir . '/lint_' . time() . '.php';
        file_put_contents($tmp, $code);
        exec('php -l ' . escapeshellarg($tmp) . ' 2>&1', $out, $rc);
        @unlink($tmp);
        if ($rc !== 0) {
            http_response_code(422);
            echo json_encode(['error'=>'PHP syntax check failed', 'details'=>implode("\n", $out)]);
            exit;
        }
    }
    $bak = null;
    if (is_file($p)) {
        $bak = str_replace('/', '__', $rel) . '.' . date('Ymd_His') . '.bak';
        copy($p, $bakDir . '/' . $bak);
    }
    file_put_contents($p, $code);
    echo json_encode(['ok'=>true, 'file'=>$rel, 'backup'=>$bak]);
    exit;
}

if ($act === 'backups') {
    $files = array_map('basename', glob($bakDir . '/*.bak') ?: []);
    rsort($files);
    echo json_encode(['backups'=>array_slice($files, 0, 50)]);
    exit;
}

if ($act === 'rollback') {
    $bak = basename($in['backup'] ?? '');
    $bp = $bakDir . '/' . $bak;
    if (!$bak || !is_file($bp)) { http_response_code(404); echo json_encode(['error'=>'Backup not found']); exit; }
    $orig = preg_replace('/\.\d{8}_\d{6}\.bak$/', '', $bak);
    $rel = str_replace('__', '/', $orig);
    $p = safe_path($root, $rel);
    if (!$p) { http_response_code(400); echo json_encode(['error'=>'Invalid target path']); exit; }
    copy($bp, $p);
    echo json_encode(['ok'=>true, 'restored'=>$rel]);
    exit;
}

http_response_code(400);
echo json_encode(['error'=>'Unknown action']);
