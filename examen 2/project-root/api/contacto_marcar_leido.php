<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/helpers.php';

require_method('POST');
require_login();

try {
  $input = read_json_body();
  $id = (int)($input['id'] ?? 0);

  if ($id <= 0) {
    json_response(['success' => false, 'message' => 'ID inválido'], 400);
  }

  $pdo = db();
  $stmt = $pdo->prepare("UPDATE contactos SET leido = 1 WHERE id = :id");
  $stmt->execute([':id' => $id]);

  if ($stmt->rowCount() === 0) {
    json_response(['success' => false, 'message' => 'Contacto no encontrado'], 404);
  }

  json_response(['success' => true, 'message' => 'Contacto marcado como leído']);
} catch (Throwable $e) {
  json_response(['success' => false, 'message' => 'Error del servidor'], 500);
}
