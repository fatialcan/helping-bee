<?php
ob_start();

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Access-Control-Allow-Methods: GET, POST, DELETE, OPTIONS");
header("Content-Type: application/json; charset=utf-8");

require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/CONTROLADOR/imagenController.php';

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

$response = null;

try {
    if (!isset($conexion) || $conexion === null) {
        throw new Exception("No hay conexión a la base de datos.");
    }

    $controller = new ImagenController($conexion);
    $method     = $_SERVER['REQUEST_METHOD'];

    switch ($method) {
        case 'GET':
            if (isset($_GET['titulo'])) {
                $data = $controller->getByTitle($_GET['titulo']);
                if ($data) {
                    http_response_code(200);
                    $response = $data;
                } else {
                    http_response_code(404);
                    $response = ['error' => 'Imagen no encontrada'];
                }
            
            } else {
                $data = $controller->getAll();
                http_response_code(200);
                $response = $data;
            }
            break;

        case 'POST':
            // Si tenemos un id es porque es una actualizacion 
            if (isset($_POST['id']) && !empty($_POST['id'])) {
                
                $result = $controller->update($_POST, $_FILES);
                
                if (isset($result['error'])) {
                    http_response_code(400);
                } else {
                    http_response_code(200);
                }
                $response = $result;

            } else {
                // Si no tenemos id es un nuevo registro
                $result = $controller->create($_POST, $_FILES);
                
                if (isset($result['error'])) {
                    http_response_code(400);
                } else {
                    http_response_code(201);
                }
                $response = $result;
            }
            break;

        case 'DELETE':
            $id = isset($_GET['id']) ? (int)$_GET['id'] : null;
            if ($id === null) {
                throw new Exception("Se requiere el ID para eliminar.");
            }

            $result = $controller->delete($id);
            if (isset($result['error'])) {
                http_response_code(400);
            } else {
                http_response_code(200);
            }
            $response = $result;
            break;

        default:
            http_response_code(405);
            $response = ['error' => 'Método no permitido'];
            break;
    }

} catch (Throwable $e) {
    error_log("ERROR API IMAGENES: " . $e->getMessage());
    http_response_code(500);
    $response = ['error' => $e->getMessage()];
}

ob_clean();
echo json_encode($response);
exit;
