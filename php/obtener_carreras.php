
<?php

// incluye el archivo de conexion ubicado en esta misma carpeta
include 'conexion.php';

// Establece el encabezado de la respuesta para indicar que el contenido es JSON con UTF-8
header('Content-Type: application/json; charset=utf-8');


// Define la consulta SQL para obtener ID y nombre del programa, ordenados alfabéticamente por nombre
$sql = "SELECT ID_Programa, Nombre_Programa FROM Programa_academico ORDER BY Nombre_Programa";

// Ejecuta la consulta en la base de datos usando el objeto de conexión
$resultado = $conexion->query($sql);

// Inicializa un arreglo vacío para almacenar las carreras
$carreras = [];
// Recorre cada fila del resultado, convirtiéndola a arreglo asociativo y agregándola a $carreras
while ($fila = $resultado->fetch_assoc()) {
    // Recorre cada fila del resultado, convirtiéndola a arreglo asociativo y agregándola a $carreras
    $carreras[] = $fila;
}

// Convierte el arreglo $carreras a JSON sin escapar caracteres Unicode (ej. acentos) y lo imprime como respuesta
echo json_encode($carreras, JSON_UNESCAPED_UNICODE);
?>
