<?php
// php/coordinador.php
// El endpoint recibe las peticiones (fetch) y llama al controlador

ob_start();

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Content-Type: application/json; charset=utf-8");

require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/CONTROLADOR/CoordinadorController.php';

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

$response = null;

try {
    if (!isset($conexion) || $conexion === null) {
        throw new Exception("No hay conexión a la base de datos.");
    }
                     // variable de $controller
    $controller = new CoordinadorController($conexion);
                // Se utiliza la variable $_SERVER['REQUEST_METHOD']
                // para determinar si es GET, POST, PUT o DELETE
    $method     = $_SERVER['REQUEST_METHOD'];
    // El ID se obtiene de los parámetros de la URL ($_GET['id']). Se convierte a entero (int) inmediatamente, 
    // demostrando una buena práctica de saneamiento básico de entrada.
    $id         = isset($_GET['id']) ? (int)$_GET['id'] : null;

    // El switch rutea la petición al bloque de código PHP correcto,
    //  que a su vez llama al método del Controlador.
    switch ($method) {
        case 'GET':
            if ($id) {
                $data = $controller->getById(['id' => $id]);
                if (!$data) {
                    http_response_code(404);
                    $response = ['error' => 'Coordinador no encontrado'];
                } else {
                    http_response_code(200);
                    $response = $data;
                }
            } else {
                $data = $controller->getAllCoordinadores();
                http_response_code(200);
                $response = $data;
            }
            break;

        case 'POST':
            // Como JavaScript envía los datos en formato JSON en el cuerpo de la petición (body), 
            // PHP los lee desde el flujo de entrada (php://input).
            $raw = file_get_contents("php://input");
            // Luego, json_decode los convierte en un array asociativo 
            // (true) que el Controlador puede usar.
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
                throw new Exception("ID de coordinador no proporcionado para actualización.");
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
                throw new Exception("ID de coordinador no proporcionado para eliminación.");
            }
            
            $result = $controller->delete($id);
            
            if (isset($result['error'])) {
                http_response_code(400);
            } else {

                // Se establecen los códigos de estado HTTP estándar
                //  para informar al cliente (JavaScript) si la operación
                //  fue exitosa (200 OK, 201 Creado) o fallida (400 Error del cliente, 
                // 404 No encontrado, 500 Error del servidor).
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
    error_log("ERROR en coordinador.php: " . $e->getMessage());
    if (!http_response_code() || http_response_code() < 400) {
        http_response_code(500);
    }
    $response = ['error' => $e->getMessage()];
}

ob_clean();
echo json_encode($response);
exit;