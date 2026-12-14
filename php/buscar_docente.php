<?php
// incluye el archivo de conexion ubicado en esta misma carpeta
include 'conexion.php';

// Define el encabezado de la respuesta como JSON con codificación UTF-8
header('Content-Type: application/json; charset=utf-8');

// Obtiene el parámetro 'nombre' desde la URL (GET), lo recorta y lo guarda en la variable.
// Si no existe, se asigna una cadena vacía.
$nombre = isset($_GET['nombre']) ? trim($_GET['nombre']) : '';

try {
    // Si el parámetro 'nombre' está vacío, 
    // devuelve un arreglo vacío en formato JSON y termina la ejecución.
    if ($nombre === '') {
        echo json_encode([]);
        exit;
    }

    // Prepara la consulta SQL con parámetros para evitar inyecciones.
    // Selecciona datos del docente y, si existe, el número de cubículo; si no, devuelve cadena vacía.
    $stmt = $conexion->prepare("
        SELECT 
            d.ID_Docente,
            d.Nombre,
            d.Correo_institucional,
            d.Extension_,
            d.Nombramiento,
            COALESCE(c.no_Cubiculo, '') AS Cubiculo
        FROM Docente d
        LEFT JOIN Cubiculo c ON d.ID_Cubiculo = c.ID_Cubiculo
        WHERE d.Nombre LIKE CONCAT('%', ?, '%')
        ORDER BY d.Nombre ASC
        LIMIT 50
    ");
    // Vincula el parámetro $nombre a la consulta preparada (tipo string "s").
    $stmt->bind_param("s", $nombre);
    // Ejecuta la consulta preparada.
    $stmt->execute();
    // Obtiene el resultado de la ejecución en forma de conjunto de resultados.
    $resultado = $stmt->get_result();

    // Inicializa un arreglo vacío para almacenar los docentes encontrados.
    $docentes = [];
    // Recorre cada fila del resultado y la agrega al arreglo $docentes.
    while ($fila = $resultado->fetch_assoc()) {
        $docentes[] = $fila;
    }

    // Convierte el arreglo de docentes en JSON y lo imprime.
    // JSON_UNESCAPED_UNICODE evita que se escapen caracteres como acentos.
    echo json_encode($docentes, JSON_UNESCAPED_UNICODE);
} catch (Exception $e) {
    // Si ocurre un error, devuelve código HTTP 500 y un JSON con el mensaje de error.
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}

$conexion->close();