<?php
declare(strict_types=1);

session_start();

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/helpers.php';

require_method('POST');

try {
  $input = read_json_body();
  $correo = sanitize_string($input['correo'] ?? '', 150);
  $password = $input['password'] ?? '';

  $pdo = db();
  $stmt = $pdo->prepare("SELECT id, password FROM usuarios WHERE correo = :correo");
  $stmt->execute([':correo' => $correo]);
  $user = $stmt->fetch();

  if (!$user || !password_verify($password, $user['password'])) {
    json_response(['success' => false, 'message' => 'Credenciales inválidas'], 401);
  }

  // Guarda sesión
  $_SESSION['user_id'] = $user['id'];
  $_SESSION['correo'] = $correo;

  json_response(['success' => true, 'message' => 'Login exitoso']);
} catch (Throwable $e) {
  json_response(['success' => false, 'message' => 'Error del servidor'], 500);
}
