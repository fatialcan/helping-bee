<?php
include 'conexion.php';

// Define que la respuesta será enviada en formato JSON
header('Content-Type: application/json');

// Consulta SQL para obtener información de un servicio universitario específico
$sql = "SELECT 
    s.Nombre_Servicio,
    s.Correo_Servicio,
    s.Horario,
    s.Nivel_Ubicacion,
    r.Nombre AS Responsable_Actual
FROM Servicio_universitario s
LEFT JOIN Responsable r ON s.ID_Responsable_Actual = r.ID_Responsable
WHERE s.ID_Servicio = 5";

// Ejecuta la consulta SQL
$resultado = $conexion->query($sql);


// arreglo sonde se guardarán los datos del servicio
$servicio = array();

if ($resultado->num_rows > 0) {

    // recorre los resultados y los almacena en el arreglo como elementos asociativos
    while($fila = $resultado->fetch_assoc()) {
        $servicio[] = $fila;
    }
}

// Convierte el arreglo a JSON y lo envía como respuesta
echo json_encode($servicio);
// Cierra la conexión a la base de datos
$conexion->close();
?>