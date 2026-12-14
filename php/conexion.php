<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Dotenv\Dotenv;

try {
    $dotenv = Dotenv::createImmutable(__DIR__ . '/..');
    $dotenv->load();
} catch (Exception $e) {  
}

function obtenerVar($key, $default = '') {
    return $_ENV[$key] ?? getenv($key) ?: $default;
}

$servidor  = obtenerVar('DB_HOST');
$usuario   = obtenerVar('DB_USER');
$password  = obtenerVar('DB_PASS'); 
$basedatos = obtenerVar('DB_NAME');
$port      = (int)obtenerVar('DB_PORT', 3306);
$charset   = obtenerVar('DB_CHARSET', 'utf8mb4');


$conexion = @new mysqli($servidor, $usuario, $password, $basedatos, $port);

if ($conexion->connect_error) {
    header('Content-Type: application/json; charset=utf-8');
    http_response_code(500);
   
    echo json_encode([
        "error" => "Error de conexión a BD",
        "detalle" => $conexion->connect_error
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$conexion->set_charset($charset);
?>