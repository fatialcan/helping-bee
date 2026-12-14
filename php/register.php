<?php
ob_start();

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { 
    http_response_code(204); 
    exit; 
}

require_once __DIR__ . '/conexion.php'; 
require_once __DIR__ . '/CONTROLADOR/authController.php';

$response = []; 
$http_code = 500; 

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        $http_code = 405;
        throw new Exception('Método no permitido');
    }

    if (!isset($conexion) || $conexion === null) {
        $http_code = 500;
        throw new Exception('Error de conexión en el servidor.');
    }

    $data = json_decode(file_get_contents('php://input'), true);
    $username = $data['username'] ?? null;
    $password = $data['password'] ?? null;

    if (!$username || !$password) {
        $http_code = 400;
        throw new Exception('Faltan datos');
    }

    $auth = new AuthController($conexion);
    $res = $auth->register($username, $password);


    if ($res['status'] === 'success') {
        $http_code = 201; // Creado
        $response = $res;
    } else {
        $http_code = 400; // Petición incorrecta (usuario ya existe)
        $response = $res;
    }

} catch (Throwable $e) {
    $response = ['status' => 'error', 'message' => $e->getMessage()];
}


ob_end_clean();

http_response_code($http_code);
header('Content-Type: application/json; charset=utf-8');
echo json_encode($response);
exit;