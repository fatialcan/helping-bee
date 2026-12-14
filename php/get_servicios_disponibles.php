<?php
include 'conexion.php';

 header("Content-Type: application/json; charset=UTF-8");

date_default_timezone_set("America/Mexico_City");
$horaActual = date("H:i:s");
$config = $conexion->query("SELECT valor FROM configuracion WHERE clave = 'dia_libre'")->fetch_assoc();

if ($config['valor'] == 1) {
    echo json_encode([]);
    exit;
}

$sql = "SELECT 
            su.ID_Servicio,
            su.Nombre_Servicio,
            su.Nivel_Ubicacion,
            su.Hora_Inicio,
            su.Hora_Fin,
            su.Horario,
            CONCAT(r.Nombre) AS Responsable
        FROM Servicio_universitario su
        LEFT JOIN Responsable r 
            ON su.ID_Responsable_Actual = r.ID_Responsable
        WHERE su.Hora_Inicio <= ?
        AND su.Hora_Fin >= ?
        AND DAYOFWEEK(NOW()) <> 1
        ORDER BY su.Nivel_Ubicacion ASC";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("ss", $horaActual, $horaActual);
$stmt->execute();

$result = $stmt->get_result();
$servicios = [];

while ($row = $result->fetch_assoc()) {
    $servicios[] = $row;
}

echo json_encode($servicios, JSON_UNESCAPED_UNICODE);

$stmt->close();
$conexion->close();
?>
