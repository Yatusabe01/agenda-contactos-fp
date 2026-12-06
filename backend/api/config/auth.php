<?php
require_once __DIR__ . '/database.php';

function json_response($data, $status = 200)
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data);
}

function get_authorization_header()
{
    $header = '';

    if (function_exists('getallheaders')) {
        $headers = getallheaders();
        if (is_array($headers)) {
            foreach ($headers as $name => $value) {
                if (strcasecmp($name, 'Authorization') === 0) {
                    $header = $value;
                    break;
                }
            }
        }
    }

    if ($header === '') {
        if (isset($_SERVER['HTTP_AUTHORIZATION'])) {
            $header = $_SERVER['HTTP_AUTHORIZATION'];
        } elseif (isset($_SERVER['REDIRECT_HTTP_AUTHORIZATION'])) {
            $header = $_SERVER['REDIRECT_HTTP_AUTHORIZATION'];
        } elseif (function_exists('apache_request_headers')) {
            $headers = apache_request_headers();
            if (is_array($headers)) {
                foreach ($headers as $name => $value) {
                    if (strcasecmp($name, 'Authorization') === 0) {
                        $header = $value;
                        break;
                    }
                }
            }
        }
    }

    return trim($header);
}

function get_bearer_token()
{
    $header = get_authorization_header();

    if ($header === '') {
        return null;
    }

    if (preg_match('/^\s*Bearer\s+(.+)\s*$/i', $header, $matches)) {
        $token = trim($matches[1]);
        return $token !== '' ? $token : null;
    }

    return null;
}

function require_auth($pdo)
{
    $token = get_bearer_token();

    if ($token === null) {
        json_response(['success' => false, 'message' => 'No autorizado.'], 401);
        exit;
    }

    $stmt = $pdo->prepare(
        'SELECT id, nombre_de_usuario, foto, token, token_expiracion
         FROM usuarios
         WHERE token = :token
         LIMIT 1'
    );
    $stmt->execute([':token' => $token]);
    $usuario = $stmt->fetch();

    if (!$usuario || empty($usuario['token_expiracion'])) {
        json_response(['success' => false, 'message' => 'Token inválido o expirado.'], 401);
        exit;
    }

    $expiracion = strtotime($usuario['token_expiracion']);
    if ($expiracion === false || $expiracion <= time()) {
        json_response(['success' => false, 'message' => 'Token inválido o expirado.'], 401);
        exit;
    }

    return $usuario;
}
