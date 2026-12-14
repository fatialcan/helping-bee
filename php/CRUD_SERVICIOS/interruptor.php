<?php
include __DIR__ . '/estado_dia.php';

if (isset($_GET['accion'])) {
    if ($_GET['accion'] === "dia_libre") {
        setDiaLibre(1);
        echo "Día libre activado";
    } 
    elseif ($_GET['accion'] === "dia_clases") {
        setDiaLibre(0);
        echo "Día de clases activado";
    }
}
?>