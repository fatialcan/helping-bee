<?php
include 'conexion.php';

header('Content-Type: application/json');

$sql = "SELECT 
    Nombre_Deporte,
    NombreTeam,
    Descripcion_Deporte,
    Personal_Cargo,
    Dias_que_ofrece,
    Horario,
    Olimpico
    FROM Deportes";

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