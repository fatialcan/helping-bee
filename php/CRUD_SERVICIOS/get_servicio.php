<?php 

header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../conexion.php';

if (!isset($_GET['id'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Falta id']);
    exit;
}

$id = intval($_GET['id']);

try {
    $stmt = $conexion->prepare("
        SELECT ID_Servicio, Nombre_Servicio, Correo_Servicio, Horario, Hora_Inicio, Hora_Fin, Nivel_Ubicacion
        FROM servicio_universitario
        WHERE ID_Servicio = ?
        LIMIT 1
    ");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();
    $serv = $res->fetch_assoc();

    if (!$serv) {
        echo json_encode([]);
        exit;
    }

    $stmt2 = $conexion->prepare("
        SELECT 
            sr.ID_Responsable, 
            r.Nombre AS Nombre_responsable, 
            sr.ID_Periodo
        FROM servicio_responsable sr
        INNER JOIN responsable r 
            ON r.ID_Responsable = sr.ID_Responsable
        WHERE sr.ID_Servicio = ?
        ORDER BY sr.ID_Periodo DESC
        LIMIT 1
    ");
    $stmt2->bind_param("i", $id);
    $stmt2->execute();
    $res2 = $stmt2->get_result();
    $resp = $res2->fetch_assoc();

    $serv['ID_Responsable_Actual'] = $resp['ID_Responsable'] ?? null;
    $serv['Nombre_responsable'] = $resp['Nombre_responsable'] ?? null;

    echo json_encode($serv);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>