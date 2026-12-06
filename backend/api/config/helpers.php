<?php
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/auth.php';

function json_fail($message, $status = 400)
{
    json_response(['success' => false, 'message' => $message], $status);
    exit;
}

function require_method($method)
{
    $current = isset($_SERVER['REQUEST_METHOD']) ? strtoupper($_SERVER['REQUEST_METHOD']) : 'GET';
    $expected = strtoupper($method);

    if ($current !== $expected) {
        header('Allow: ' . $expected);
        json_fail('Método no permitido.', 405);
    }
}

function read_json_body()
{
    $raw = file_get_contents('php://input');

    if ($raw === false || trim($raw) === '') {
        json_fail('El cuerpo de la solicitud es obligatorio.', 400);
    }

    $data = json_decode($raw, true);

    if (!is_array($data)) {
        json_fail('JSON inválido.', 400);
    }

    return $data;
}

function clean_text($value)
{
    if (!is_string($value)) {
        return '';
    }

    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

function app_base_url()
{
    $scheme = 'http';

    if ((!empty($_SERVER['HTTPS']) && strtolower($_SERVER['HTTPS']) !== 'off')
        || (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443)
        || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && strtolower($_SERVER['HTTP_X_FORWARDED_PROTO']) === 'https')) {
        $scheme = 'https';
    }

    $host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'localhost';

    $script = isset($_SERVER['SCRIPT_NAME']) ? str_replace('\\', '/', $_SERVER['SCRIPT_NAME']) : '';
    $apiPath = dirname(dirname($script));

    if ($apiPath === '.' || $apiPath === '/' || $apiPath === '\\') {
        $apiPath = '';
    }

    $apiPath = rtrim(str_replace('\\', '/', $apiPath), '/');

    return $scheme . '://' . $host . $apiPath;
}

function usuario_foto_url($foto)
{
    if ($foto === null || trim((string) $foto) === '') {
        return '';
    }

    $archivo = basename((string) $foto);

    if ($archivo === '') {
        return '';
    }

    return rtrim(app_base_url(), '/') . '/uploads/usuarios/' . rawurlencode($archivo);
}

function uploads_usuarios_dir()
{
    return __DIR__ . '/../uploads/usuarios';
}

function uploads_contactos_dir()
{
    return __DIR__ . '/../uploads/contactos';
}

function procesar_foto_archivo($field, $directorio)
{
    if (!isset($_FILES[$field]) || !is_array($_FILES[$field])) {
        return null;
    }

    $file = $_FILES[$field];

    if (!isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return false;
    }

    if (empty($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
        return false;
    }

    if (!isset($file['size']) || $file['size'] <= 0 || $file['size'] > 2 * 1024 * 1024) {
        return false;
    }

    $extensionesPermitidas = ['jpg', 'jpeg', 'png', 'webp'];
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if (!in_array($extension, $extensionesPermitidas, true)) {
        return false;
    }

    $mime = '';
    if (function_exists('finfo_open')) {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        if ($finfo !== false) {
            $detectado = finfo_file($finfo, $file['tmp_name']);
            finfo_close($finfo);
            if (is_string($detectado)) {
                $mime = $detectado;
            }
        }
    }

    $mapaMime = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    if (!isset($mapaMime[$mime])) {
        return false;
    }

    if (!is_dir($directorio) && !mkdir($directorio, 0775, true) && !is_dir($directorio)) {
        return false;
    }

    $nombreArchivo = bin2hex(random_bytes(16)) . '.' . $mapaMime[$mime];
    $destino = $directorio . '/' . $nombreArchivo;

    if (!move_uploaded_file($file['tmp_name'], $destino)) {
        return false;
    }

    return $nombreArchivo;
}

function eliminar_foto_archivo($foto, $directorio)
{
    if ($foto === null || trim((string) $foto) === '') {
        return;
    }

    $archivo = basename((string) $foto);
    if ($archivo === '') {
        return;
    }

    $base = realpath($directorio);
    $ruta = realpath($directorio . '/' . $archivo);

    if ($base !== false && $ruta !== false
        && strpos($ruta, $base) === 0
        && is_file($ruta)) {
        @unlink($ruta);
    }
}

function procesar_foto_usuario($field)
{
    return procesar_foto_archivo($field, uploads_usuarios_dir());
}

function eliminar_foto_usuario($foto)
{
    eliminar_foto_archivo($foto, uploads_usuarios_dir());
}

function procesar_foto_contacto($field)
{
    return procesar_foto_archivo($field, uploads_contactos_dir());
}

function eliminar_foto_contacto($foto)
{
    eliminar_foto_archivo($foto, uploads_contactos_dir());
}

function contacto_foto_url($foto)
{
    if ($foto === null || trim((string) $foto) === '') {
        return '';
    }

    $archivo = basename((string) $foto);

    if ($archivo === '') {
        return '';
    }

    return rtrim(app_base_url(), '/') . '/uploads/contactos/' . rawurlencode($archivo);
}

function contacto_publico($contacto)
{
    return [
        'id'        => isset($contacto['id']) ? (int) $contacto['id'] : 0,
        'nombre'    => isset($contacto['nombre']) ? (string) $contacto['nombre'] : '',
        'apellido'  => isset($contacto['apellido']) ? (string) $contacto['apellido'] : '',
        'telefono'  => isset($contacto['telefono']) ? (string) $contacto['telefono'] : '',
        'email'     => isset($contacto['email']) ? (string) $contacto['email'] : '',
        'direccion' => isset($contacto['direccion']) ? (string) $contacto['direccion'] : '',
        'notas'     => isset($contacto['notas']) ? (string) $contacto['notas'] : '',
        'foto'      => contacto_foto_url(isset($contacto['foto']) ? $contacto['foto'] : null),
    ];
}

function validar_id_positivo($value, $mensaje)
{
    if (is_int($value)) {
        $id = $value;
    } elseif (is_string($value)) {
        $id = filter_var(trim($value), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    } else {
        $id = false;
    }

    if ($id === false || $id < 1) {
        json_fail($mensaje, 400);
    }

    return (int) $id;
}

function generar_token_usuario($pdo, $usuarioId)
{
    $token = bin2hex(random_bytes(32));
    $expiracion = date('Y-m-d H:i:s', time() + 24 * 60 * 60);

    $stmt = $pdo->prepare(
        'UPDATE usuarios SET token = :token, token_expiracion = :expiracion WHERE id = :id'
    );
    $stmt->execute([
        ':token' => $token,
        ':expiracion' => $expiracion,
        ':id' => $usuarioId,
    ]);

    return $token;
}
