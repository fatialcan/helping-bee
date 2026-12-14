<?php
include 'conexion.php';

// Establecer el encabezado para indicar que la respuesta es JSON
header('Content-Type: application/json');


// Consulta SQL que obtiene información detallada de varios docentes
$sql = "SELECT 
    d.ID_Docente,
    UPPER(d.Nombre) AS Nombre,  -- convierte el nombre a mayúsculas
    d.Correo_institucional,
    d.NUE,
    d.Extension_,
    d.Nombramiento,
    c.no_Cubiculo as Cubiculo,
    GROUP_CONCAT(DISTINCT p.Nombre_Programa SEPARATOR ', ') as Programas
FROM Docente d
LEFT JOIN Cubiculo c ON d.ID_Cubiculo = c.ID_Cubiculo
LEFT JOIN Docente_Programa dp ON d.ID_Docente = dp.ID_Docente
LEFT JOIN Programa_academico p ON dp.ID_Programa = p.ID_Programa
WHERE d.ID_Docente IN (6, 1, 15, 26, 23)  
GROUP BY d.ID_Docente
ORDER BY d.Nombre;";

// Ejecutar la consulta
$resultado = $conexion->query($sql);

// inicializar un array para almacenar los docentes guardados en la base de datos
$docentes = array();
if ($resultado->num_rows > 0) {
    // Recorrer los resultados y agregarlos al array
    while($fila = $resultado->fetch_assoc()) {
        $docentes[] = $fila;
    }
}


// Devolver los datos en formato JSON e imprimirlos como respuesta
echo json_encode($docentes);

// Cerrar la conexión a la base de datos
$conexion->close();
?>