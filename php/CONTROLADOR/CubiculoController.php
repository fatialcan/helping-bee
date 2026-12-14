<?php
require_once __DIR__ . '/../MODELO/CubiculoModelo.php';
class CubiculoController {
    private $modelCubiculos;

    public function __construct($conexion)
    {
        $this->modelCubiculos = new Cubiculo($conexion);
    }

    public function getAllCubiculos(){
        $result = $this->modelCubiculos->obtenerTodos();
        $Cubiculos = [];
        while($row = $result->fetch_assoc()){
            $Cubiculos[] = $row;
        }
        return $Cubiculos;
    }

    public function getById($data){
        $id = $data['id'];
        return $this->modelCubiculos->obtenerPorId($id);
    }

public function create($data){
    $no_cubiculo            =$data['no_cubiculo'] ?? null; 
    $Ubicacion            = $data['Nivel_Ubicacion'] ?? null;
    
    $Cubiculo = $data['no_cubiculo'] ?? $data['Nivel_Ubicacion'] ?? null;

    if (!$no_cubiculo || !$Ubicacion) {
        return ['error' => 'Faltan datos obligatorios para crear el cubiculo.'];
    }

    //se usa la funcion del modelo, en este caso modelo de cubiculos
    $ok = $this->modelCubiculos->crearCu($no_cubiculo, $Ubicacion);
    if ($ok) {
        return ['message' => 'Cubiculo creado exitosamente.'];
    } else {
        return ['error' => 'Error al crear el Cubiculo en la base de datos.'];
    }
}
    public function update($id, $data){
        $no_cubiculo  =$data['no_Cubiculo'] ?? null;
        $Ubicacion =  $data['Nivel_Ubicacion'] ?? null;
      

        if (!$no_cubiculo || !$Ubicacion) {
            return ['error' => 'Faltan datos obligatorios para actualizar el cubiculo.'];
        }

        $ok = $this->modelCubiculos->actualizar($id, $no_cubiculo, $Ubicacion);
        if ($ok) {
            return ['message' => 'Cubiculo actualizado exitosamente.'];
        } else {
            return ['error' => 'Error al actualizar el cubiculo en la base de datos.'];
        }
    }

    public function delete($id){
        $ok = $this->modelCubiculos->eliminar($id);
        if ($ok) {
            return ['message' => 'Cubiculo eliminado exitosamente.'];
        } else {
            return ['error' => 'Error al eliminar el cubiculo de la base de datos.'];
        }
    }
}