<?php
require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../config/helpers.php';

require_method('POST');

$nombre = clean_text(isset($_POST['nombre_de_usuario']) ? $_POST['nombre_de_usuario'] : '');
$password = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';

if ($nombre === '') {
    json_fail('El nombre de usuario es obligatorio.', 400);
}

if (mb_strlen($nombre) > 50) {
    json_fail('El nombre de usuario no puede superar los 50 caracteres.', 400);
}

if (mb_strlen($nombre) < 3) {
    json_fail('El nombre de usuario debe tener al menos 3 caracteres.', 400);
}

if (!preg_match('/^[\p{L}\p{N}._\-]+$/u', $nombre)) {
    json_fail('El nombre de usuario solo puede contener letras, números, punto, guion y guion bajo (sin espacios).', 400);
}

if ($password === '') {
    json_fail('La contraseña es obligatoria.', 400);
}

if (mb_strlen($password) < 6) {
    json_fail('La contraseña debe tener al menos 6 caracteres.', 400);
}

$stmt = $pdo->prepare('SELECT id FROM usuarios WHERE nombre_de_usuario = :nombre LIMIT 1');
$stmt->execute([':nombre' => $nombre]);

if ($stmt->fetch()) {
    json_fail('El nombre de usuario ya existe.', 409);
}

$foto = procesar_foto_usuario('foto');
if ($foto === false) {
    json_fail('La foto no es válida. Debe ser JPG, PNG o WEBP y pesar como máximo 2MB.', 400);
}

try {
    $stmt = $pdo->prepare(
        'INSERT INTO usuarios (nombre_de_usuario, password, foto) VALUES (:nombre, :password, :foto)'
    );
    $stmt->execute([
        ':nombre' => $nombre,
        ':password' => password_hash($password, PASSWORD_DEFAULT),
        ':foto' => $foto,
    ]);
} catch (PDOException $e) {
    if ($foto !== null) {
        eliminar_foto_usuario($foto);
    }

    if ($e->getCode() === '23000') {
        json_fail('El nombre de usuario ya existe.', 409);
    }

    error_log('Error al registrar usuario: ' . $e->getMessage());
    json_fail('Error interno del servidor.', 500);
}

json_response([
    'success' => true,
    'message' => 'Usuario registrado correctamente',
]);
