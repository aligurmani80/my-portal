<?php
header('Content-Type: application/json');

// JSON Input capture karna
$rawInput = file_get_contents('php://input');
$data = json_decode($rawInput, true);

if (!$data || empty($data['name']) || empty($data['email'])) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Please fill in all required fields.'
    ]);
    exit;
}

$name = htmlspecialchars(trim($data['name']));
$email = filter_var(trim($data['email']), FILTER_SANITIZE_EMAIL);
$message = htmlspecialchars(trim($data['message'] ?? ''));

// Temporary Response (real app me yahan database insert code aayega)
echo json_encode([
    'status' => 'success',
    'message' => "Shukriya $name! Aapka message receive ho chuka hai."
]);