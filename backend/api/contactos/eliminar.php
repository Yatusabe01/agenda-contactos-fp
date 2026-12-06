<?php
require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../config/helpers.php';

require_method('POST');

$usuario = require_auth($pdo);

$body = read_json_body();

$id = validar_id_positivo(
    isset($body['id']) ? $body['id'] : null,
    'El id del contacto es inválido.'
);

try {
    $stmt = $pdo->prepare(
        'SELECT id, foto FROM contactos WHERE id = :id AND usuario_id = :usuario_id LIMIT 1'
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

try {
    $stmt = $pdo->prepare(
        'DELETE FROM contactos WHERE id = :id AND usuario_id = :usuario_id'
    );
    $stmt->execute([
        ':id' => $id,
        ':usuario_id' => (int) $usuario['id'],
    ]);
} catch (PDOException $e) {
    error_log('Error al eliminar contacto: ' . $e->getMessage());
    json_fail('Error interno del servidor.', 500);
}

eliminar_foto_contacto($contacto['foto']);

json_response([
    'success' => true,
    'message' => 'Contacto eliminado correctamente',
]);
