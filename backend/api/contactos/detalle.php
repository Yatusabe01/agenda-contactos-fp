<?php
require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../config/helpers.php';

require_method('GET');

$usuario = require_auth($pdo);

$id = validar_id_positivo(
    isset($_GET['id']) ? $_GET['id'] : null,
    'El id del contacto es inválido.'
);

try {
    $stmt = $pdo->prepare(
        'SELECT id, nombre, apellido, telefono, email, direccion, notas, foto
         FROM contactos
         WHERE id = :id AND usuario_id = :usuario_id
         LIMIT 1'
    );
    $stmt->execute([
        ':id' => $id,
        ':usuario_id' => (int) $usuario['id'],
    ]);
    $contacto = $stmt->fetch();
} catch (PDOException $e) {
    error_log('Error al obtener contacto: ' . $e->getMessage());
    json_fail('Error interno del servidor.', 500);
}

if (!$contacto) {
    json_fail('Contacto no encontrado.', 404);
}

json_response([
    'success' => true,
    'data' => contacto_publico($contacto),
]);
