<?php
declare(strict_types=1);

function json_response(array $data, int $status = 200): void {
  http_response_code($status);
  header('Content-Type: application/json; charset=utf-8');
  header('Access-Control-Allow-Origin: *');
  echo json_encode($data, JSON_UNESCAPED_UNICODE);
  exit;
}

function sanitize_string(string $value, int $maxLen = 200): string {
  $value = trim($value);
  $value = strip_tags($value); // evita HTML
  if (mb_strlen($value) > $maxLen) {
    $value = mb_substr($value, 0, $maxLen);
  }
  return $value;
}

function validate_email(string $email): bool {
  return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function require_method(string $method): void {
  if ($_SERVER['REQUEST_METHOD'] !== $method) {
    json_response(['success' => false, 'message' => 'Método no permitido'], 405);
  }
}

function read_json_body(): array {
  $raw = file_get_contents('php://input');
  $data = json_decode($raw, true);
  if (!is_array($data)) {
    json_response(['success' => false, 'message' => 'JSON inválido'], 400);
  }
  return $data;
}

function require_login(): void {
  session_start();
  if (!isset($_SESSION['user_id'])) {
    json_response(['success' => false, 'message' => 'No autorizado'], 401);
  }
}
