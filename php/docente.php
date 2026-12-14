<?php
// php/docente.php
ob_start();

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Content-Type: application/json; charset=utf-8");


require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/CONTROLADOR/docenteController.php';

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

$response = null;

try {
    if (!isset($conexion) || $conexion === null) {
        throw new Exception("No hay conexión a la base de datos.");
    }

    $controller = new DocenteController($conexion);
    $method     = $_SERVER['REQUEST_METHOD'];
    $id         = isset($_GET['id']) ? (int)$_GET['id'] : null;

    switch ($method) {
        case 'GET':
            if ($id) {
                $data = $controller->getById(['id' => $id]);
                if (!$data) {
                    http_response_code(404);
                    $response = ['error' => 'Docente no encontrado'];
                } else {
                    http_response_code(200);
                    $response = $data;
                }
            } else {
                $data = $controller->getAllDocentes();
                http_response_code(200);
                $response = $data;
            }
            break;

        case 'POST':
            $raw = file_get_contents("php://input");
            $data = json_decode($raw, true);

            if (!is_array($data)) {
                throw new Exception("Formato de datos inválido (se esperaba JSON).");
            }

            $result = $controller->create($data);
            if (isset($result['error'])) {
                http_response_code(400);
            } else {
                http_response_code(201);
            }
            $response = $result;
            break;

        case 'PUT':
            if ($id === null) {
                throw new Exception("ID de docente no proporcionado para actualización.");
            }

            $raw = file_get_contents("php://input");
            $data = json_decode($raw, true);

            if (!is_array($data)) {
                throw new Exception("Formato de datos inválido (se esperaba JSON).");
            }

            $result = $controller->update($id, $data);
            if (isset($result['error'])) {
                http_response_code(400);
            } else {
                http_response_code(200);
            }
            $response = $result;
            break;

        case 'DELETE':
            if ($id === null) {
                throw new Exception("ID de docente no proporcionado para eliminación.");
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
    error_log("ERROR en docente.php: " . $e->getMessage());
    if (!http_response_code() || http_response_code() < 400) {
        http_response_code(500);
    }
    $response = ['error' => $e->getMessage()];
}

ob_clean();
echo json_encode($response);
exit;

