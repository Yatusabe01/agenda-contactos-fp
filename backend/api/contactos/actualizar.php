<?php
require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../config/helpers.php';

require_method('POST');

$usuario = require_auth($pdo);

$id = validar_id_positivo(
    isset($_POST['id']) ? $_POST['id'] : null,
    'El id del contacto es inválido.'
);

$nombreRaw = isset($_POST['nombre']) && is_string($_POST['nombre']) ? trim($_POST['nombre']) : '';
$apellidoRaw = isset($_POST['apellido']) && is_string($_POST['apellido']) ? trim($_POST['apellido']) : '';
$nombre = clean_text($nombreRaw);
$apellido = clean_text($apellidoRaw);
$telefono = clean_text(isset($_POST['telefono']) ? $_POST['telefono'] : '');
$emailRaw = isset($_POST['email']) && is_string($_POST['email']) ? trim($_POST['email']) : '';
$email = clean_text($emailRaw);
$direccion = clean_text(isset($_POST['direccion']) ? $_POST['direccion'] : '');
$notas = clean_text(isset($_POST['notas']) ? $_POST['notas'] : '');

if ($nombre === '') {
    json_fail('El nombre es obligatorio.', 400);
}

if (mb_strlen($nombre) > 100) {
    json_fail('El nombre no puede superar los 100 caracteres.', 400);
}

if (!preg_match("/^[\p{L}\p{M} '.\-]+$/u", $nombreRaw)) {
    json_fail('El nombre solo debe contener letras.', 400);
}

if ($apellido !== '' && mb_strlen($apellido) > 100) {
    json_fail('El apellido no puede superar los 100 caracteres.', 400);
}

if ($apellidoRaw !== '' && !preg_match("/^[\p{L}\p{M} '.\-]+$/u", $apellidoRaw)) {
    json_fail('El apellido solo debe contener letras.', 400);
}

if ($telefono === '') {
    json_fail('El teléfono es obligatorio.', 400);
}

if (mb_strlen($telefono) > 20) {
    json_fail('El teléfono no puede superar los 20 caracteres.', 400);
}

if (!preg_match('/^[0-9+\-() ]+$/', $telefono)) {
    json_fail('El teléfono solo debe contener números y puede incluir +, espacios, - o ().', 400);
}

$telefonoDigitos = preg_replace('/\D/', '', $telefono);

if (mb_strlen($telefonoDigitos) < 7 || mb_strlen($telefonoDigitos) > 15) {
    json_fail('El teléfono debe tener entre 7 y 15 dígitos.', 400);
}

if ($emailRaw !== '' && !filter_var($emailRaw, FILTER_VALIDATE_EMAIL)) {
    json_fail('El correo electrónico no es válido.', 400);
}

if ($emailRaw !== '' && mb_strlen($emailRaw) > 120) {
    json_fail('El correo electrónico no puede superar los 120 caracteres.', 400);
}

if ($direccion !== '' && mb_strlen($direccion) > 255) {
    json_fail('La dirección no puede superar los 255 caracteres.', 400);
}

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

$fotoNueva = procesar_foto_contacto('foto');

if ($fotoNueva === false) {
    json_fail('La foto no es válida. Debe ser JPG, PNG o WEBP y pesar como máximo 2MB.', 400);
}

$campos = [
    'nombre = :nombre',
    'apellido = :apellido',
    'telefono = :telefono',
    'email = :email',
    'direccion = :direccion',
    'notas = :notas',
];
$parametros = [
    ':nombre' => $nombre,
    ':apellido' => $apellido !== '' ? $apellido : null,
    ':telefono' => $telefono,
    ':email' => $email !== '' ? $email : null,
    ':direccion' => $direccion !== '' ? $direccion : null,
    ':notas' => $notas !== '' ? $notas : null,
    ':id' => $id,
    ':usuario_id' => (int) $usuario['id'],
];

if ($fotoNueva !== null) {
    $campos[] = 'foto = :foto';
    $parametros[':foto'] = $fotoNueva;
}

try {
    $stmt = $pdo->prepare(
        'UPDATE contactos SET ' . implode(', ', $campos)
        . ' WHERE id = :id AND usuario_id = :usuario_id'
    );
    $stmt->execute($parametros);
} catch (PDOException $e) {
    if ($fotoNueva !== null) {
        eliminar_foto_contacto($fotoNueva);
    }

    error_log('Error al actualizar contacto: ' . $e->getMessage());
    json_fail('Error interno del servidor.', 500);
}

if ($fotoNueva !== null) {
    eliminar_foto_contacto($contacto['foto']);
}

json_response([
    'success' => true,
    'message' => 'Contacto actualizado correctamente',
]);
