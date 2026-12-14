<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Método no permitido']);
    exit;
}

$idServicio = isset($_POST['ID_Servicio']) ? intval($_POST['ID_Servicio']) : null;
$correo = $_POST['Correo_Servicio'] ?? null;
$horario = $_POST['Horario'] ?? null;
$nivel = $_POST['Nivel_Ubicacion'] ?? null;
$horaInicio = $_POST['Hora_Inicio'] ?? null;
$horaFin = $_POST['Hora_Fin'] ?? null;

$nombreResponsable = $_POST['Nombre_Responsable'] ?? null;

if (!$idServicio) {
    http_response_code(400);
    echo json_encode(['error' => 'Falta ID_Servicio']);
    exit;
}

try {

    // === ACTUALIZAR DATOS DEL SERVICIO ===
    $stmtServicio = $conexion->prepare("
        UPDATE servicio_universitario
        SET 
            Correo_Servicio = ?, 
            Horario = ?, 
            Nivel_Ubicacion = ?,
            Hora_Inicio = ?,
            Hora_Fin = ?
        WHERE ID_Servicio = ?
    ");

    $stmtServicio->bind_param(
        "sssssi",
        $correo,
        $horario,
        $nivel,
        $horaInicio,
        $horaFin,
        $idServicio
    );

    $stmtServicio->execute();

    if ($nombreResponsable) {

        $stmtID = $conexion->prepare("
            SELECT ID_Responsable_Actual 
            FROM servicio_universitario 
            WHERE ID_Servicio = ?
        ");
        $stmtID->bind_param("i", $idServicio);
        $stmtID->execute();
        $resID = $stmtID->get_result();
        $fila = $resID->fetch_assoc();
        $idResponsable = $fila['ID_Responsable_Actual'] ?? null;

        if ($idResponsable) {
            $stmtResp = $conexion->prepare("
                UPDATE responsable 
                SET Nombre = ? 
                WHERE ID_Responsable = ?
            ");
            $stmtResp->bind_param("si", $nombreResponsable, $idResponsable);
            $stmtResp->execute();
        }
    }

    echo json_encode([
        'status' => 'ok',
        'mensaje' => 'Datos guardados correctamente'
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>