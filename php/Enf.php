<?php
include 'conexion.php';

header('Content-Type: application/json');

$sql = "SELECT 
    s.Nombre_Servicio,
    s.Correo_Servicio,
    s.Horario,
    s.Nivel_Ubicacion,
    r.Nombre AS Responsable_Actual
FROM Servicio_universitario s
LEFT JOIN Responsable r ON s.ID_Responsable_Actual = r.ID_Responsable
WHERE s.ID_Servicio = 7";

$resultado = $conexion->query($sql);

$servicio = array();
if ($resultado->num_rows > 0) {
    while($fila = $resultado->fetch_assoc()) {
        $servicio[] = $fila;
    }
}

echo json_encode($servicio);
$conexion->close();
?>