<?php
include __DIR__ . '/../conexion.php';

function setDiaLibre($estado) {
    global $conexion;

    $sql = "UPDATE configuracion SET valor = ? WHERE clave = 'dia_libre'";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("i", $estado);
    $stmt->execute();
    $stmt->close();
}
?>