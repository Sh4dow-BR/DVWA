<?php
// INTENTIONALLY VULNERABLE TEST SAMPLE FOR SAST VALIDATION ONLY
header('Content-Type: application/json');

$rawBody = file_get_contents('php://input');
$payload = json_decode($rawBody, true);

// Finding 1 (Critical - CWE-918): Server-Side Request Forgery (SSRF)
// User-controlled URL passed directly to curl_exec() without allowlist validation
$webhookUrl = $payload['callback_url'] ?? '';
$webhookResponse = null;

if ($webhookUrl !== '') {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $webhookUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $webhookResponse = curl_exec($ch);
    curl_close($ch);
}

// Finding 2 (High/Critical - CWE-22): Arbitrary File Read via Path Traversal
// Unsanitized query parameter concatenated directly into file_get_contents()
$reportName = $_GET['report'] ?? '';
$reportData = null;

if ($reportName !== '') {
    $filePath = '/var/www/reports/' . $reportName;
    if (file_exists($filePath)) {
        $reportData = base64_encode(file_get_contents($filePath));
    }
}

echo json_encode([
    'webhook_status' => $webhookResponse !== false ? 'sent' : 'failed',
    'report_b64' => $reportData
]);
