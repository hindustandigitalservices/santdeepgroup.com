<?php
// Server-side relay for Leads Management. Keeps the endpoint centralized and avoids browser CORS issues.
header('Content-Type: application/json; charset=utf-8');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
    exit;
}

$input = $_POST;
if (empty($input)) {
    $raw = file_get_contents('php://input');
    $decoded = json_decode($raw, true);
    if (is_array($decoded)) $input = $decoded;
}

$name = trim((string)($input['name'] ?? ''));
$phone = trim((string)($input['phone'] ?? ''));
$leadType = trim((string)($input['lead_type'] ?? 'Website Form'));

if ($name === '' || $phone === '') {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Name and contact number are required.']);
    exit;
}

$payload = [
    'name' => $name,
    'phone' => $phone,
    'email' => trim((string)($input['email'] ?? '')),
    'company' => trim((string)($input['company'] ?? '')),
    'product' => trim((string)($input['product'] ?? '')),
    'city' => trim((string)($input['city'] ?? '')),
    'message' => trim((string)($input['message'] ?? '')),
    'lead_type' => $leadType,
    'source' => 'Website'
];

if (isset($input['action'])) $payload['action'] = trim((string)$input['action']);

$ch = curl_init('https://leadsmanagment.hindustandigitalservices.com/api/forms/submit/b9729f4a-9569-47ad-949f-7c16a9d2c65f');
curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => json_encode($payload),
    CURLOPT_HTTPHEADER => ['Content-Type: application/json', 'Accept: application/json'],
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CONNECTTIMEOUT => 10,
    CURLOPT_TIMEOUT => 25
]);
$response = curl_exec($ch);
$curlError = curl_error($ch);
$status = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($response === false || $status < 200 || $status >= 300) {
    http_response_code(502);
    echo json_encode([
        'success' => false,
        'message' => 'We could not submit your enquiry. Please try again.',
        'http_status' => $status ?: null,
        'detail' => $curlError ?: null
    ]);
    exit;
}

$decodedResponse = json_decode($response, true);
// Only a 2xx API response is treated as successful; actual backend field mapping should be confirmed by the owner.
echo json_encode([
    'success' => true,
    'message' => 'Your details were submitted successfully.',
    'api_response' => $decodedResponse ?? $response
]);
