<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/helpers.php';

require_method('GET');
require_login(); // proteger el endpoint, solo usuarios logueados

try {
  $pdo = db();
  $stmt = $pdo->query("SELECT id, nombre, correo, asunto, mensaje, tipo_consulta, leido, creado_en FROM contactos ORDER BY creado_en DESC");
  $contactos = $stmt->fetchAll();

  // Sanitización contra XSS
  $contactos = array_map(function($c) {
    return [
      'id' => $c['id'],
      'nombre' => htmlspecialchars($c['nombre'], ENT_QUOTES, 'UTF-8'),
      'correo' => htmlspecialchars($c['correo'], ENT_QUOTES, 'UTF-8'),
      'asunto' => htmlspecialchars($c['asunto'], ENT_QUOTES, 'UTF-8'),
      'mensaje' => htmlspecialchars($c['mensaje'], ENT_QUOTES, 'UTF-8'),
      'tipo_consulta' => htmlspecialchars($c['tipo_consulta'], ENT_QUOTES, 'UTF-8'),
      'leido' => $c['leido'],
      'creado_en' => $c['creado_en']
    ];
  }, $contactos);

  json_response(['success' => true, 'data' => $contactos]);
} catch (Throwable $e) {
  json_response(['success' => false, 'message' => 'Error del servidor'], 500);
}
