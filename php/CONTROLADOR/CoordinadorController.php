<?php
// Requerir el modelo de la nueva entidad: Coordinador
require_once __DIR__ . '/../MODELO/Coordinador.php'; 

class CoordinadorController {
    private $modelCoordinador;

    public function __construct($conexion)
    {
        // conexion entre el controlador y el modelo (inyeccion de depencias)
        $this->modelCoordinador = new Coordinador($conexion); 
    }

    public function getAllCoordinadores(){
        $result = $this->modelCoordinador->obtenerTodos(); 
        $coordinadores = [];
        while($row = $result->fetch_assoc()){
            $coordinadores[] = $row;
        }
        return $coordinadores;
    }

    public function getById($data){
        $id = $data['id'];

        return $this->modelCoordinador->obtenerPorId($id); 
    }

    public function create($data){
      
        $nombre              = $data['Nombre'] ?? null;
        $carrera             = $data['Carrera'] ?? null; 
        $correoInstitucional = $data['Correo_institucional'] ?? null;
        $extension           = $data['Extension_'] ?? null;  
        $Nombramiento        = $data['Nombramiento'] ?? null;
        
        $Cubiculo = $data['ID_Cubiculo'] ?? $data['numero_cubiculo'] ?? null;

        // solo es validacion para crearlo, osea campos obligatorios
        if (!$nombre || !$carrera || !$correoInstitucional || !$Nombramiento || !$Cubiculo) {
            return ['error' => 'Faltan datos obligatorios para crear el coordinador (Nombre, Carrera, Correo, Nombramiento, Cubículo).'];
        }

        
        $ok = $this->modelCoordinador->crear($nombre, $carrera, $correoInstitucional, $extension, $Nombramiento, $Cubiculo);
        
        if ($ok) {
            return ['message' => 'Coordinador creado exitosamente.'];
        } else {
            return ['error' => 'Error al crear el coordinador en la base de datos.'];
        }
    }

    public function update($id, $data){
                             // Se utiliza el operador de fusión nula (??) para obtener los datos enviados por el Endpoint 
                             // ($data es el array asociativo del JSON). Si el campo no existe en el JSON, se asigna null para evitar errores.
        $nombre              = $data['Nombre'] ?? null;
        $carrera             = $data['Carrera'] ?? null;
        $correoInstitucional = $data['Correo_institucional'] ?? null;
        $extension           = $data['Extension_'] ?? null;
        $Nombramiento        = $data['Nombramiento'] ?? null;
        $Cubiculo            = $data['ID_Cubiculo'] ?? null;

       
        if (!$nombre || !$carrera || !$correoInstitucional || !$Nombramiento || !$Cubiculo) {
            return ['error' => 'Faltan datos obligatorios para actualizar el coordinador.'];
        }

      
        $ok = $this->modelCoordinador->actualizar($id, $nombre, $carrera, $correoInstitucional, $extension, $Nombramiento, $Cubiculo);
        
        if ($ok) {
            return ['message' => 'Coordinador actualizado exitosamente.'];
        } else {
            return ['error' => 'Error al actualizar el coordinador en la base de datos.'];
        }
    }

    public function delete($id){
      
        $ok = $this->modelCoordinador->eliminar($id);
        if ($ok) {
            return ['message' => 'Coordinador eliminado exitosamente.'];
        } else {
            return ['error' => 'Error al eliminar el coordinador de la base de datos.'];
        }
    }
}