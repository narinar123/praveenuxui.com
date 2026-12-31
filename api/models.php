<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../auth.php';
if (!is_logged_in()) { http_response_code(401); echo json_encode(['error' => 'Unauthorized']); exit; }

$endpoints = [
  'http://ollama-ai:11434/api/tags',
  'http://host.docker.internal:11435/api/tags',
  'http://127.0.0.1:11435/api/tags',
];

$models = [];
$source = '';
foreach ($endpoints as $ep) {
  $ch = curl_init($ep);
  curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 4,
  ]);
  $raw = curl_exec($ch);
  $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
  curl_close($ch);
  if ($raw && $code >= 200 && $code < 300) {
    $data = json_decode($raw, true);
    foreach (($data['models'] ?? []) as $m) {
      if (!empty($m['name'])) $models[] = $m['name'];
    }
    $source = $ep;
    break;
  }
}

$online = count($models) > 0;
if (!$online) {
  $models = ['qwen3:8b', 'qwen3.5:9b', 'gemma4:12b', 'mistral:latest', 'ministral-3:8b', 'llama3.1:8b', 'qwen3.8:27b'];
}

echo json_encode([
  'online' => $online,
  'source' => $source,
  'models' => array_values(array_unique($models)),
]);
