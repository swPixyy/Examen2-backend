<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/helpers.php';

require_method('POST');

try {
  $input = read_json_body();
  $correo = sanitize_string($input['correo'] ?? '', 150);
  $password = $input['password'] ?? '';

  $errors = [];
  if (!validate_email($correo)) {
    $errors[] = 'Correo inválido.';
  }
  if (strlen($password) < 6) {
    $errors[] = 'La contraseña debe tener al menos 6 caracteres.';
  }

  if (!empty($errors)) {
    json_response(['success' => false, 'message' => 'Validación fallida', 'errors' => $errors], 400);
  }

  $pdo = db();

  // Verificar si ya existe
  $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE correo = :correo");
  $stmt->execute([':correo' => $correo]);
  if ($stmt->fetch()) {
    json_response(['success' => false, 'message' => 'El correo ya está registrado'], 400);
  }

  // Guardar con contraseña encriptada
  $hash = password_hash($password, PASSWORD_DEFAULT);
  $stmt = $pdo->prepare("INSERT INTO usuarios (correo, password) VALUES (:correo, :password)");
  $stmt->execute([':correo' => $correo, ':password' => $hash]);

  json_response(['success' => true, 'message' => 'Usuario registrado correctamente']);
} catch (Throwable $e) {
  json_response(['success' => false, 'message' => 'Error del servidor'], 500);
}
