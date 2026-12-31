<?php
require_once __DIR__ . '/auth.php';

$file = basename((string)($_GET['file'] ?? 'praveen-kumar-k-portfolio.pdf'));
$map = [
    'portfolio' => __DIR__ . '/assets/img/images/profile.png',
    'design-spec' => __DIR__ . '/DESIGN.md',
    'llms' => __DIR__ . '/llms.txt',
];
$key = (string)($_GET['asset'] ?? 'design-spec');
$path = $map[$key] ?? __DIR__ . '/DESIGN.md';

if (!is_file($path)) {
    http_response_code(404);
    exit('Asset not found');
}

$ext = pathinfo($path, PATHINFO_EXTENSION) ?: 'txt';
$downloadName = preg_replace('/[^a-zA-Z0-9._-]/', '-', pathinfo($file, PATHINFO_FILENAME)) . '.' . $ext;
$mime = ($ext === 'png') ? 'image/png' : 'text/plain; charset=utf-8';

header('Content-Type: ' . $mime);
header('Content-Disposition: attachment; filename="' . $downloadName . '"');
header('X-Content-Type-Options: nosniff');
header('Content-Length: ' . filesize($path));
readfile($path);
