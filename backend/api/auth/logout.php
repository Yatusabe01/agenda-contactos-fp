<?php
require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../config/helpers.php';

require_method('POST');

$usuario = require_auth($pdo);

try {
    $stmt = $pdo->prepare(
        'UPDATE usuarios SET token = NULL, token_expiracion = NULL WHERE id = :id'
    );
    $stmt->execute([':id' => (int) $usuario['id']]);
} catch (PDOException $e) {
    error_log('Error al cerrar sesión: ' . $e->getMessage());
    json_fail('Error interno del servidor.', 500);
}

json_response([
    'success' => true,
    'message' => 'Sesión cerrada correctamente',
]);
