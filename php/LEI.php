<?php
include 'conexion.php';

header('Content-Type: application/json');

$sql = "SELECT 
    d.ID_Docente,
     UPPER(d.Nombre) AS Nombre,  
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
WHERE d.ID_Docente BETWEEN 17 AND 26
GROUP BY d.ID_Docente
ORDER BY d.Nombre";

$resultado = $conexion->query($sql);

$docentes = array();
if ($resultado->num_rows > 0) {
    while($fila = $resultado->fetch_assoc()) {
        $docentes[] = $fila;
    }
}

echo json_encode($docentes);
$conexion->close();
?>