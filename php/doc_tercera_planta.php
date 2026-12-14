<?php
include 'conexion.php';

header('Content-Type: application/json');
 
// Obtener docentes del 3º nivel con sus intereses y cubículo
$sql = "SELECT
    d.Nombre,

    d.Interes_Investigacion,
    c.no_Cubiculo,
    c.Nivel_Ubicacion
FROM Docente d
JOIN Cubiculo c ON d.ID_Cubiculo = c.ID_Cubiculo
WHERE LOWER(TRIM(c.Nivel_Ubicacion)) = '3er nivel';";
 
 
$resultado = $conexion->query($sql);
 
$profesores = array();
if ($resultado->num_rows > 0) {
    while($fila = $resultado->fetch_assoc()) {
        $profesores[] = $fila;
    }
}
 
echo json_encode($profesores);
$conexion->close();
?>
 
 
 