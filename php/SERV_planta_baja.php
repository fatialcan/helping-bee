<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=utf-8");


ob_start();

try {

    $rutaConexion = __DIR__ . '/conexion.php'; 

    if (!file_exists($rutaConexion)) {
        throw new Exception("No encuentro el archivo en: " . $rutaConexion);
    }

    require_once $rutaConexion;

 
    if (!isset($conexion) || $conexion->connect_error) {
        throw new Exception("Error de conexión BD: " . ($conexion->connect_error ?? "Variable \$conexion no definida"));
    }

    $conexion->set_charset("utf8");


    $sql = "SELECT Nombre_Servicio, Nivel_Ubicacion, Descripcion, Requisitos
            FROM Servicio_universitario
            WHERE Nivel_Ubicacion = '1er Nivel'";

    $resultado = $conexion->query($sql);

    if (!$resultado) {
        throw new Exception("Error SQL: " . $conexion->error);
    }

    $datos = [];
    while($fila = $resultado->fetch_assoc()) {
        $datos[] = $fila;
    }


    ob_end_clean();
    
    echo json_encode($datos, JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) { 
    ob_end_clean();
    http_response_code(500);
    echo json_encode([
        "error" => true,
        "mensaje" => $e->getMessage(),
        "archivo" => $e->getFile(),
        "linea" => $e->getLine()
    ]);
}
?>
