<?php
require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../config/helpers.php';

require_method('POST');

$body = read_json_body();

$nombre = clean_text(isset($body['nombre_de_usuario']) ? $body['nombre_de_usuario'] : '');
$password = isset($body['password']) && is_string($body['password']) ? $body['password'] : '';

$usuario = null;

if ($nombre !== '' && $password !== '') {
    $stmt = $pdo->prepare(
        'SELECT id, nombre_de_usuario, password, foto FROM usuarios WHERE nombre_de_usuario = :nombre LIMIT 1'
    );
    $stmt->execute([':nombre' => $nombre]);
    $usuario = $stmt->fetch();
}

if (!$usuario || !password_verify($password, $usuario['password'])) {
    json_fail('Usuario o clave incorrectos.', 401);
}

try {
    $token = generar_token_usuario($pdo, (int) $usuario['id']);
} catch (PDOException $e) {
    error_log('Error al generar token: ' . $e->getMessage());
    json_fail('Error interno del servidor.', 500);
}

json_response([
    'success' => true,
    'message' => 'Inicio de sesión exitoso',
    'token' => $token,
    'usuario' => [
        'id' => (int) $usuario['id'],
        'nombre_de_usuario' => $usuario['nombre_de_usuario'],
        'foto' => usuario_foto_url($usuario['foto']),
    ],
]);
