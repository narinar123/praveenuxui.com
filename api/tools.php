<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../auth.php';
if (!is_logged_in()) { http_response_code(401); echo json_encode(['error'=>'Unauthorized']); exit; }

$pdo = get_db();
$in = json_decode(file_get_contents('php://input'), true) ?: $_GET;
$act = $in['action'] ?? 'tables';

if ($act === 'tables') {
    $tables = $pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%' ORDER BY name")->fetchAll(PDO::FETCH_COLUMN);
    echo json_encode(['tables'=>$tables]);
    exit;
}

if ($act === 'rows') {
    $tbl = preg_replace('/[^a-zA-Z0-9_]/', '', $in['table'] ?? '');
    $rows = $pdo->query("SELECT * FROM \"$tbl\" ORDER BY rowid DESC LIMIT 100")->fetchAll();
    echo json_encode(['table'=>$tbl, 'rows'=>$rows]);
    exit;
}

if ($act === 'sql') {
    $q = trim($in['query'] ?? '');
    if (!preg_match('/^(SELECT|PRAGMA)\b/i', $q)) {
        http_response_code(400);
        echo json_encode(['error'=>'Only read-only SELECT / PRAGMA queries allowed here']);
        exit;
    }
    try {
        echo json_encode(['rows'=>$pdo->query($q)->fetchAll()]);
    } catch (Throwable $e) {
        http_response_code(400);
        echo json_encode(['error'=>$e->getMessage()]);
    }
    exit;
}

if ($act === 'models') {
    $ep = rtrim(trim($in['endpoint'] ?? 'http://ollama-ai:11434'), '/');
    $ch = curl_init($ep . '/api/tags');
    curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER=>true, CURLOPT_TIMEOUT=>5]);
    $raw = curl_exec($ch);
    $err = curl_error($ch);
    curl_close($ch);
    if ($err || !$raw) { echo json_encode(['models'=>[], 'error'=>$err ?: 'Ollama unreachable']); exit; }
    $j = json_decode($raw, true);
    echo json_encode(['models'=>array_map(fn($m)=>$m['name'], $j['models'] ?? [])]);
    exit;
}

echo json_encode(['error'=>'Unknown action']);
