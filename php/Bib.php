<?php

include 'conexion.php'; 

// 2. Configuración de Cabeceras
header('Content-Type: application/json'); // Establece la cabecera HTTP para indicar que la respuesta será en formato JSON.

// Consulta simple
$sql = "SELECT 
    s.Nombre_Servicio,          
    s.Correo_Servicio,          
    s.Horario,                  
    s.Nivel_Ubicacion,          
    r.Nombre AS Responsable_Actual
FROM Servicio_universitario s     
LEFT JOIN Responsable r ON s.ID_Responsable_Actual = r.ID_Responsable 
WHERE s.ID_Servicio = 1";        

//  Ejecución de la Consulta
$resultado = $conexion->query($sql); 


$servicio = array(); // Inicializa un array vacío para almacenar los datos del servicio.

if ($resultado->num_rows > 0) { // Comprueba si la consulta devolvió al menos una fila (el servicio existe).
    while($fila = $resultado->fetch_assoc()) { // Itera sobre cada fila del resultado.
        // fetch_assoc() devuelve una fila como un array asociativo (clave/valor).
        $servicio[] = $fila; // Agrega la fila (que contiene los datos del servicio) al array $servicio.
    }
}
// Nota: Dado que la cláusula WHERE busca un ID específico, este bucle solo se ejecutará una vez si el servicio existe.


echo json_encode($servicio); // Codifica el array $servicio (que contiene los datos) a una cadena JSON y la imprime (la devuelve al cliente).


$conexion->close(); // Cierra la conexión activa a la base de datos para liberar recursos.

?>