<?php
require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../config/helpers.php';

require_method('GET');

$usuario = require_auth($pdo);

try {
    $stmt = $pdo->prepare(
        'SELECT id, nombre, apellido, telefono, email, direccion, notas, foto
         FROM contactos
         WHERE usuario_id = :usuario_id
         ORDER BY id DESC'
    );
    $stmt->execute([':usuario_id' => (int) $usuario['id']]);
    $contactos = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log('Error al listar contactos: ' . $e->getMessage());
    json_fail('Error interno del servidor.', 500);
}

$data = [];
foreach ($contactos as $contacto) {
    $data[] = contacto_publico($contacto);
}

json_response([
    'success' => true,
    'data' => $data,
]);
