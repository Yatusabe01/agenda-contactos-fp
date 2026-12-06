<?php
require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../config/helpers.php';

require_method('GET');

$usuario = require_auth($pdo);

json_response([
    'success' => true,
    'data' => [
        'id' => (int) $usuario['id'],
        'nombre_de_usuario' => $usuario['nombre_de_usuario'],
        'foto' => usuario_foto_url($usuario['foto']),
    ],
]);
