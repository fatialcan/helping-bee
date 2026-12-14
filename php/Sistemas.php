<?php
include 'conexion.php';
header('Content-Type: application/json; charset=utf-8');

// Filtros: nombre y programa
$nombre = isset($_GET['nombre']) ? trim($_GET['nombre']) : '';
$programa = isset($_GET['programa']) ? trim($_GET['programa']) : '';

// Consulta base: Esta consulta sin filtros activos 
// (solo con el WHERE 1=1) garantiza que se carguen todos los docentes.
$sql = "SELECT 
    d.ID_Docente,
    d.Nombre,
    d.Correo_institucional,
    d.Extension_,
    d.Nombramiento,
    c.no_Cubiculo AS Cubiculo
FROM Docente d
LEFT JOIN Cubiculo c ON d.ID_Cubiculo = c.ID_Cubiculo
LEFT JOIN Docente_Programa dp ON d.ID_Docente = dp.ID_Docente
LEFT JOIN Programa_academico p ON dp.ID_Programa = p.ID_Programa
WHERE 1=1";

// verifica si el usuario envió un filtro y, si lo hizo, modifica la consulta SQL
if ($nombre !== '') {
    $nombre = $conexion->real_escape_string($nombre);
    $sql .= " AND d.Nombre LIKE '%$nombre%'";
}

// Filtro por carrera (programa)
if ($programa !== '') {
    $programa = $conexion->real_escape_string($programa);
    $sql .= " AND p.ID_Programa = '$programa'";
}

// Ejecucion y respuesta. finalmente la consulta se completa y el resultado se envia al frontend.
// GROUP BY: Es necesario debido a que la tabla Docente_Programa crea duplicados
//  (un docente puede tener varias filas en esa tabla). Agrupar por ID_Docente asegura que cada docente aparezca solo una vez.
$sql .= " GROUP BY d.ID_Docente ORDER BY d.Nombre ASC";
$resultado = $conexion->query($sql);
$docentes = [];

if ($resultado && $resultado->num_rows > 0) {
    while ($fila = $resultado->fetch_assoc()) {
        $docentes[] = $fila;
    }
}

echo json_encode($docentes, JSON_UNESCAPED_UNICODE);
$conexion->close();
?>
