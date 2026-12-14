<?php
include 'conexion.php';
header('Content-Type: application/json; charset=utf-8');


$sql = "SELECT 
    co.ID_Coordinador,
    co.Carrera,
    co.Nombre,
    co.Correo_institucional,
    co.Extension_,
    co.Nombramiento,
    c.no_Cubiculo AS Cubiculo
FROM coordinador co
LEFT JOIN Cubiculo c ON co.ID_Cubiculo = c.ID_Cubiculo";

$resultado = $conexion->query($sql);

$coordinador = array();
if ($resultado->num_rows > 0) {
    while($fila = $resultado->fetch_assoc()) {
        $coordinador[] = $fila;
    }
}

echo json_encode($coordinador);
$conexion->close();

?>
