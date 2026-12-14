<?php
// php/cubiculo.php
// Inicia el buffer de salida para controlar lo que se imprime antes de enviar headers

ob_start();

// Configuración de CORS: permitir peticiones desde cualquier origen
header("Access-Control-Allow-Origin: *");

// Permitir ciertos headers en las peticiones
header("Access-Control-Allow-Headers: Content-Type, Authorization");

// Métodos HTTP permitidos
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");

// Tipo de contenido: la API responde en JSON con UTF-8
header("Content-Type: application/json; charset=utf-8");



// Incluye el archivo de conexión a la base de datos
require_once __DIR__ . '/conexion.php';
// Incluye el controlador que maneja la lógica de los cubículos
require_once __DIR__ . '/CONTROLADOR/CubiculoController.php';



// Manejo de la petición OPTIONS (preflight de CORS)
// Si el navegador pregunta solo "qué métodos/headers permites":
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {

        // No hay contenido, solo confirmamos que todo ok
    http_response_code(204);
    exit;
}


// Variable donde se guardará la respuesta final de la API
$response = null;

try {
        // Validamos que sí exista la conexión a la BD
    if (!isset($conexion) || $conexion === null) {
        throw new Exception("No hay conexión a la base de datos.");
    }

        // Instanciamos el controlador de Cubículo con la conexión
    $controller = new CubiculoController($conexion);
        // Método HTTP de la petición (GET, POST, PUT, DELETE)
    $method     = $_SERVER['REQUEST_METHOD'];
        // Obtenemos el id desde la URL si viene, si no, será null
    $id         = isset($_GET['id']) ? (int)$_GET['id'] : null;

        // Según el método HTTP, hacemos algo diferente
    switch ($method) {



        // =======================
        // MÉTODO GET
        // =======================
        case 'GET':
                // Si viene un id en la URL, se busca un solo cubículo
            if ($id) {
                // Llamamos al controlador para obtener el cubículo por id
                $data = $controller->getById(['id' => $id]);
                // Si no se encontró nada, regresamos 404
                if (!$data) {
                    http_response_code(404);
                    $response = ['error' => 'Cubiculo no encontrado'];
                } else {
                    http_response_code(200);
                    $response = $data;
                }
            } else {
                $data = $controller->getAllCubiculos();
                http_response_code(200);
                $response = $data;
            }
            break;




        // =======================
        // MÉTODO POST (crear)
        // =======================

        case 'POST':
            // Leemos el cuerpo bruto de la petición (JSON)
            $raw = file_get_contents("php://input");
            // Lo convertimos a arreglo asociativo
            $data = json_decode($raw, true);

            // Validamos que sí sea un JSON válido
            if (!is_array($data)) {
                throw new Exception("Formato de datos inválido (se esperaba JSON).");
            }
            

            // Mandamos al controlador a crear el nuevo cubículo
            $result = $controller->create($data);

                // Si el controlador regresó un error, status 400 (Bad Request)
            if (isset($result['error'])) {
                http_response_code(400);
            } else {
                // Si se creó correctamente, status 201 (Created)
                http_response_code(201);
            }

            // Guardamos la respuesta para mandarla en JSON
            $response = $result;
            break;




        // =======================
        // MÉTODO PUT (actualizar)
        // =======================

        case 'PUT':
            // Para actualizar necesitamos forzosamente un id en la URL
            if ($id === null) {
                throw new Exception("ID de cubiculo no proporcionado para actualización.");
            }

            // Leemos el cuerpo de la petición (JSON)
            $raw = file_get_contents("php://input");
            $data = json_decode($raw, true);


            // Validamos que el JSON sea un arreglo asociativo
            if (!is_array($data)) {
                throw new Exception("Formato de datos inválido (se esperaba JSON).");
            }

            // Mandamos al controlador a actualizar el cubículo con ese id
            $result = $controller->update($id, $data);

             // Si hay error, 400; si todo bien, 200
            if (isset($result['error'])) {
                http_response_code(400);
            } else {
                http_response_code(200);
            }
            $response = $result;
            break;


            // =======================
            // MÉTODO DELETE (eliminar)
            // =======================

        case 'DELETE':
                // Para eliminar también es obligatorio el id
            if ($id === null) {
                throw new Exception("ID de cubiculo no proporcionado para eliminación.");
            }
            
            // Mandamos al controlador a eliminar el cubículo con ese id
            $result = $controller->delete($id);

                // Si hay error, 400; si todo bien, 200
            if (isset($result['error'])) {
                http_response_code(400);
            } else {
                http_response_code(200);
            }
            $response = $result;
            break;




             // =======================
            // MÉTODOS NO SOPORTADOS
            // =======================

        default:
            // Si llega un PATCH, HEAD, etc., no lo permitimos
            http_response_code(405);
            $response = ['error' => 'Método no permitido'];
            break;
    }

} catch (Throwable $e) {
        // Cualquier error que se lance en el try cae aquí
        // Lo registramos en el log del servidor
    error_log("ERROR en EndCubiculo.php: " . $e->getMessage());

        // Si no se ha definido un código de respuesta de error, ponemos 500 (error interno)
    if (!http_response_code() || http_response_code() < 400) {
        http_response_code(500);
    }
        // Mandamos el mensaje de error en la respuesta JSON
    $response = ['error' => $e->getMessage()];
}

// Limpiamos el buffer de salida y enviamos la respuesta JSON que se generó antes
ob_clean();

// Enviamos la respuesta en formato JSON
echo json_encode($response);
exit;