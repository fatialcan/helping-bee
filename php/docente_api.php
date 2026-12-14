<?php
// php/docente_api.php
// Endpoint que devuelve la lista de docentes en JSON (segunda planta o todos).

header('Content-Type: application/json; charset=utf-8');

// Mientras estás desarrollando, deja visibles los errores:
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    // 1. Incluir la conexión a la base de datos
    require_once __DIR__ . '/conexion.php';

    // 2. Incluir el MODELO Docente.php
    // Probamos varias rutas típicas porque tienes carpeta php y carpeta MODELO.
    $rutasPosibles = [
        __DIR__ . '/../MODELO/Docente.php',  // MODELO al lado de php
        __DIR__ . '/../modelo/Docente.php',  // modelo al lado de php (minúsculas)
        __DIR__ . '/MODELO/Docente.php',     // MODELO dentro de php
        __DIR__ . '/modelo/Docente.php',     // modelo dentro de php
    ];

    $modeloEncontrado = false;

    foreach ($rutasPosibles as $ruta) {
        if (file_exists($ruta)) {
            require_once $ruta;
            $modeloEncontrado = true;
            break;
        }
    }

    if (!$modeloEncontrado) {
        throw new Exception(
            'No se encontró Docente.php. Rutas probadas: ' . implode(' | ', $rutasPosibles)
        );
    }

    // 3. Detectar cuál variable de conexión estás usando
    if (isset($conexion) && $conexion instanceof mysqli) {
        $db = $conexion;
    } elseif (isset($conn) && $conn instanceof mysqli) {
        $db = $conn;
    } else {
        throw new Exception('No se encontró conexión válida ($conexion o $conn).');
    }

    if ($db->connect_errno) {
        throw new Exception('Error en la conexión: ' . $db->connect_error);
    }

    // 4. Instanciar el modelo Docente
    $docenteModel = new Docente($db);

    // 5. Ver si pidieron solo segunda planta (?segunda_planta=1)
    $soloSegundaPlanta = isset($_GET['segunda_planta']) && $_GET['segunda_planta'] == '1';

    if ($soloSegundaPlanta) {
        $result = $docenteModel->obtenerDocentesSegundaPlanta();
    } else {
        $result = $docenteModel->obtenerTodos();
    }

    if (!$result) {
        throw new Exception('La consulta no devolvió resultados o falló.');
    }

    // 6. Convertir el mysqli_result a un arreglo PHP
    $docentes = [];
    while ($fila = $result->fetch_assoc()) {
        $docentes[] = $fila;
    }

    // 7. Devolver SOLO el arreglo como JSON (lo que espera tu JS)
    echo json_encode($docentes, JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'error' => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
