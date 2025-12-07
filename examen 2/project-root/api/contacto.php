<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/helpers.php';

// Solo POST
require_method('POST');

// CORS simple (ajusta según tu servidor)
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

try {
  $input = read_json_body();

  // Campos esperados
  $nombre  = sanitize_string($input['nombre'] ?? '', 100);
  $correo  = sanitize_string($input['correo'] ?? '', 150);
  $asunto  = sanitize_string($input['asunto'] ?? '', 150);
  $mensaje = sanitize_string($input['mensaje'] ?? '', 2000);
  $tipo    = sanitize_string($input['tipo_consulta'] ?? 'General', 20);

  // Validaciones
  $errors = [];

  if ($nombre === '') { $errors[] = 'El nombre es requerido.'; }
  if (!validate_email($correo)) { $errors[] = 'El correo es inválido.'; }
  if ($asunto === '') { $errors[] = 'El asunto es requerido.'; }
  if ($mensaje === '') { $errors[] = 'El mensaje es requerido.'; }

  // Lista permitida para el select (evita valores arbitrarios)
  $permitidos = ['General','Soporte','Ventas','Otro'];
  if (!in_array($tipo, $permitidos, true)) {
    $errors[] = 'Tipo de consulta inválido.';
  }

  if (!empty($errors)) {
    json_response(['success' => false, 'message' => 'Validación fallida', 'errors' => $errors], 400);
  }

  // Inserción
  $pdo = db();
  $stmt = $pdo->prepare("
    INSERT INTO contactos (nombre, correo, asunto, mensaje, tipo_consulta, leido)
    VALUES (:nombre, :correo, :asunto, :mensaje, :tipo, 0)
  ");
  $stmt->execute([
    ':nombre' => $nombre,
    ':correo' => $correo,
    ':asunto' => $asunto,
    ':mensaje' => $mensaje,
    ':tipo' => $tipo,
  ]);

  json_response(['success' => true, 'message' => 'Contacto registrado correctamente']);

} catch (Throwable $e) {
  // No expone detalles del servidor
  json_response(['success' => false, 'message' => 'Error del servidor'], 500);
}
