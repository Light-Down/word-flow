<?php
$allowedOrigins = [
  'https://word-flow.store',
  'https://www.word-flow.store',
  'http://localhost:3000',
  'http://127.0.0.1:3000'
];
$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
$allowOrigin = in_array($origin, $allowedOrigins, true)
  ? $origin
  : 'https://word-flow.store';

header('Access-Control-Allow-Origin: ' . $allowOrigin);
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
header('Vary: Origin');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
  http_response_code(204);
  exit;
}

header('Content-Type: application/json; charset=utf-8');

$payload = [
  'version' => '1.0.1',
  'updateURL' => 'https://app.lemonsqueezy.com/my-orders',
  'releaseNotes' => 'Hier ist die aktuellste Version gerade verfuegbar.'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
  $email = '';

  if (stripos($contentType, 'application/json') !== false) {
    $raw = file_get_contents('php://input');
    $input = json_decode($raw ?: '{}', true);
    $rawEmail = is_array($input) ? ($input['email'] ?? '') : '';
    $email = trim((string) $rawEmail);
  } else {
    $email = trim((string) ($_POST['email'] ?? ''));
  }

  if (strlen($email) > 254) {
    http_response_code(400);
    echo json_encode([
      'ok' => false,
      'error' => 'invalid_email'
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
  }

  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode([
      'ok' => false,
      'error' => 'invalid_email'
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
  }

  echo json_encode([
    'ok' => true,
    'downloadURL' => $payload['updateURL']
  ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
  exit;
}

echo json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
