<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../auth.php';

$pdo = get_db();
$method = $_SERVER['REQUEST_METHOD'];
$resource = $_GET['resource'] ?? '';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$body = json_decode(file_get_contents('php://input'), true) ?: $_POST;

$allowed = ['site', 'posts', 'projects', 'services', 'skills', 'inquiries'];
if (!in_array($resource, $allowed, true)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid resource']);
    exit;
}

if (in_array($method, ['POST', 'PUT', 'DELETE'], true) && !($resource === 'inquiries' && $method === 'POST')) {
    $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
    if ($origin !== '' && strcasecmp((string)parse_url($origin, PHP_URL_HOST), explode(':', (string)($_SERVER['HTTP_HOST'] ?? ''))[0]) !== 0) {
        http_response_code(403); echo json_encode(['error' => 'Cross-origin request blocked']); exit;
    }
    $csrfHdr = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ($body['csrf_token'] ?? null);
    if ($csrfHdr !== null && $csrfHdr !== '' && !verify_csrf($csrfHdr)) {
        http_response_code(403); echo json_encode(['error' => 'Invalid CSRF token']); exit;
    }
    if (!is_logged_in()) {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }
}

try {
    if ($resource === 'site') {
        if ($method === 'GET') {
            echo json_encode($pdo->query("SELECT key, value FROM site_settings")->fetchAll(PDO::FETCH_KEY_PAIR));
            exit;
        }
        $stmt = $pdo->prepare("INSERT INTO site_settings (key, value) VALUES (?, ?) ON CONFLICT(key) DO UPDATE SET value=excluded.value");
        foreach ($body as $k => $v) $stmt->execute([$k, trim((string)$v)]);
        echo json_encode(['ok' => true, 'data' => $pdo->query("SELECT key, value FROM site_settings")->fetchAll(PDO::FETCH_KEY_PAIR)]);
        exit;
    }

    if ($method === 'GET') {
        if ($id) {
            $stmt = $pdo->prepare("SELECT * FROM $resource WHERE id = ?");
            $stmt->execute([$id]);
            echo json_encode($stmt->fetch() ?: null);
            exit;
        }
        $q = trim($_GET['q'] ?? '');
        $filter = trim($_GET['filter'] ?? '');
        $where = [];
        $params = [];
        if ($q && in_array($resource, ['posts', 'projects', 'services', 'skills'], true)) {
            $col = $resource === 'skills' ? 'name' : 'title';
            $where[] = "$col LIKE ?";
            $params[] = "%$q%";
        }
        if ($filter && $resource === 'posts') { $where[] = "category = ?"; $params[] = $filter; }
        if ($filter && $resource === 'projects') { $where[] = "year = ?"; $params[] = $filter; }
        $sql = "SELECT * FROM $resource" . ($where ? " WHERE " . implode(' AND ', $where) : "") . " ORDER BY id DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        echo json_encode($stmt->fetchAll());
        exit;
    }

    if ($method === 'DELETE' && $id) {
        $stmt = $pdo->prepare("DELETE FROM $resource WHERE id = ?");
        $stmt->execute([$id]);
        echo json_encode(['ok' => true, 'deleted' => $id]);
        exit;
    }

    $fields = [
        'posts' => ['slug','title','category','date','excerpt','content'],
        'projects' => ['slug','title','client','role','year','category','image','summary','url'],
        'services' => ['title','description','icon','sort_order'],
        'skills' => ['name','category','level'],
        'inquiries' => ['name','email','subject','message'],
    ][$resource];

    if (in_array('slug', $fields, true) && empty($body['slug']) && !empty($body['title'])) {
        $body['slug'] = strtolower(trim(preg_replace('/[^a-z0-9]+/i', '-', $body['title']), '-')) . '-' . substr((string)time(), -4);
    }

    $vals = array_map(fn($f) => trim((string)($body[$f] ?? '')), $fields);

    if ($method === 'PUT' && $id) {
        $set = implode(', ', array_map(fn($f) => "$f = ?", $fields));
        $stmt = $pdo->prepare("UPDATE $resource SET $set WHERE id = ?");
        $stmt->execute([...$vals, $id]);
        echo json_encode(['ok' => true, 'id' => $id]);
        exit;
    }

    $cols = implode(', ', $fields);
    $ph = implode(', ', array_fill(0, count($fields), '?'));
    $stmt = $pdo->prepare("INSERT INTO $resource ($cols) VALUES ($ph)");
    $stmt->execute($vals);
    echo json_encode(['ok' => true, 'id' => (int)$pdo->lastInsertId()]);
} catch (Throwable $e) {
    http_response_code(500);
    error_log('api/index.php: ' . $e->getMessage());
    echo json_encode(['error' => 'Database error']);
}
