<?php
// Define el encabezado de la respuesta como JSON con codificación UTF-8
header('Content-Type: application/json; charset=utf-8');

// incluye el archivo de conexion ubicado en una carpeta superior
require_once __DIR__ . '/../conexion.php';

try {
    // Consulta SQL: selecciona el ID y el nombre del responsable,
    // renombrando la columna 'Nombre' como 'Nombre_responsable',
    // y ordena los resultados alfabéticamente por nombre.
    $sql = "SELECT 
                ID_Responsable, 
                Nombre AS Nombre_responsable
            FROM Responsable 
            ORDER BY Nombre";
    
    // Ejecuta la consulta en la base de datos
    $res = $conexion->query($sql);

    // Inicializa un arreglo vacío para almacenar los resultados
    $lista = [];
    // Recorre cada fila del resultado y la agrega al arreglo $lista
    while ($row = $res->fetch_assoc()) {
        $lista[] = $row;
    }
    
    // Convierte el arreglo $lista a formato JSON y lo imprime como respuesta
    echo json_encode($lista);

} catch (Exception $e) {
    // Si ocurre un error, devuelve código HTTP 500 y un JSON con el mensaje de error
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}

?>