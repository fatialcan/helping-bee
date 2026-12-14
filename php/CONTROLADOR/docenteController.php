<?php
require_once __DIR__ . '/../MODELO/docente.php';
class DocenteController {
    private $modelDocente;

    public function __construct($conexion)
    {
        $this->modelDocente = new Docente($conexion);
    }

    public function getAllDocentes(){
        $result = $this->modelDocente->obtenerTodos();
        $docentes = [];
        while($row = $result->fetch_assoc()){
            $docentes[] = $row;
        }
        return $docentes;
    }

    public function getById($data){
        $id = $data['id'];
        return $this->modelDocente->obtenerPorId($id);
    }

public function create($data){
    $nombre              = $data['Nombre'] ?? null;
    $correoInstitucional = $data['Correo_institucional'] ?? null;
    $extension           = $data['Extension_'] ?? null;  
    $Nombramiento        = $data['Nombramiento'] ?? null;
    $Cubiculo = $data['ID_Cubiculo'] ?? $data['numero_cubiculo'] ?? null;
    $Interes_Investigacion= $data['Interes_Investigacion'] ?? null; 

    if (!$nombre || !$correoInstitucional || !$Nombramiento || !$Cubiculo) {
        return ['error' => 'Faltan datos obligatorios para crear el docente.'];
    }

    $ok = $this->modelDocente->crear($nombre, $correoInstitucional, $extension, $Nombramiento, $Cubiculo, $Interes_Investigacion);
    if ($ok) {
        return ['message' => 'Docente creado exitosamente.'];
    } else {
        return ['error' => 'Error al crear el docente en la base de datos.'];
    }
}
    public function update($id, $data){
        $nombre              = $data['Nombre'] ?? null;
        $correoInstitucional = $data['Correo_institucional'] ?? null;
        $extension           = $data['Extension_'] ?? null;
        $Nombramiento        = $data['Nombramiento'] ?? null;
        $Cubiculo            = $data['ID_Cubiculo'] ?? null;
        $Interes_Investigacion= $data['Interes_Investigacion'] ?? null;

        if (!$nombre || !$correoInstitucional || !$Nombramiento || !$Cubiculo) {
            return ['error' => 'Faltan datos obligatorios para actualizar el docente.'];
        }

        $ok = $this->modelDocente->actualizar($id, $nombre, $correoInstitucional, $extension, $Nombramiento, $Cubiculo, $Interes_Investigacion);
        if ($ok) {
            return ['message' => 'Docente actualizado exitosamente.'];
        } else {
            return ['error' => 'Error al actualizar el docente en la base de datos.'];
        }
    }

    public function delete($id){
        $ok = $this->modelDocente->eliminar($id);
        if ($ok) {
            return ['message' => 'Docente eliminado exitosamente.'];
        } else {
            return ['error' => 'Error al eliminar el docente de la base de datos.'];
        }
    }
}