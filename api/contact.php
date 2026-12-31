<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Method not allowed']);
    exit;
}

$raw = file_get_contents('php://input');
$data = json_decode($raw, true);
if (!is_array($data)) {
    $data = $_POST;
}

// Honeypot check
if (!empty($data['website'] ?? '')) {
    http_response_code(200);
    $webhook = getenv('CONTACT_WEBHOOK_URL') ?: '';
    $notified = false;
    if ($webhook !== '') {
        $ch = curl_init($webhook);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode(['id'=>$inquiryId,'name'=>$name,'email'=>$safeEmail,'subject'=>$safeSubject,'message'=>$message]),
            CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 5,
        ]);
        curl_exec($ch);
        $notified = (curl_getinfo($ch, CURLINFO_HTTP_CODE) >= 200 && curl_getinfo($ch, CURLINFO_HTTP_CODE) < 300);
        curl_close($ch);
    }
    echo json_encode(['ok' => true, 'mailed' => false]);
    exit;
}

$name    = trim((string)($data['name'] ?? ''));
$email   = trim((string)($data['email'] ?? ''));
$subject = trim((string)($data['subject'] ?? 'Portfolio Inquiry'));
$message = trim((string)($data['message'] ?? ''));

if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $message === '') {
    http_response_code(422);
    echo json_encode(['ok' => false, 'error' => 'Please provide your name, a valid email, and a message.']);
    exit;
}

$safeSubject = preg_replace('/[\r\n]+/', ' ', $subject);
$safeEmail   = preg_replace('/[\r\n]+/', ' ', $email);

try {
    $pdo = get_db();
    $stmt = $pdo->prepare("INSERT INTO inquiries (name, email, subject, message) VALUES (?, ?, ?, ?)");
    $stmt->execute([$name, $email, $safeSubject, $message]);
    $inquiryId = (int)$pdo->lastInsertId();

    $to = 'praveenkumar.kanneganti@gmail.com';
    $mailSubject = '[praveenuxui.com] ' . $safeSubject;
    $body = "New contact inquiry (#{$inquiryId})\n"
          . "Name: {$name}\n"
          . "Email: {$safeEmail}\n"
          . "Subject: {$safeSubject}\n\n"
          . "Message:\n{$message}\n";

    $headers = [
        'From: noreply@praveenuxui.com',
        'Reply-To: ' . $safeEmail,
        'Content-Type: text/plain; charset=UTF-8',
    ];

    $mailed = @mail($to, $mailSubject, $body, implode("\r\n", $headers));

    echo json_encode([
        'ok' => true,
        'id' => $inquiryId,
        'mailed' => (bool)$mailed,
        'warning' => $mailed ? null : 'Saved to dashboard, but mail delivery is not configured on the container yet.',
    ]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Could not save inquiry.']);
}
