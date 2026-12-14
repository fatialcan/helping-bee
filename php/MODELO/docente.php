<?php
class Docente {
    private $conexion;
    private $table = 'Docente'; 

    public function __construct($db){
        $this->conexion = $db;
    }


    public function crear($nombre, $correoInstitucional, $Interes_Investigacion, $extension, $Nombramiento, $Cubiculo){

        $sql = "INSERT INTO {$this->table} 
                (Nombre, Correo_institucional, Interes_Investigacion, Extension_, Nombramiento, ID_Cubiculo) 
                VALUES (?, ?, ?, ?, ?, ?)"; 
        
        $stmt = $this->conexion->prepare($sql);

        // Limpieza de datos
        $nombre                = htmlspecialchars(strip_tags($nombre));
        $correoInstitucional   = htmlspecialchars(strip_tags($correoInstitucional));
        $Interes_Investigacion = htmlspecialchars(strip_tags($Interes_Investigacion));
        $extension             = htmlspecialchars(strip_tags($extension));
        $Nombramiento          = htmlspecialchars(strip_tags($Nombramiento));
        $Cubiculo              = htmlspecialchars(strip_tags($Cubiculo));

        $stmt->bind_param("sssisi", $nombre, $correoInstitucional, $Interes_Investigacion, $extension, $Nombramiento, $Cubiculo);
        
        return $stmt->execute();
    }

    // READ 
    public function obtenerTodos(){
        $sql = "SELECT * FROM {$this->table}";
        $stmt = $this->conexion->prepare($sql);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result; 
    }

    // READ BY ID
    public function obtenerPorId($id){
        $sql = "SELECT * FROM {$this->table} WHERE ID_Docente = ?";
        $stmt = $this->conexion->prepare($sql);
        $id = htmlspecialchars(strip_tags($id));
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc(); 
    }

    public function actualizar($id, $nombre, $correoInstitucional, $extension, $Nombramiento, $Cubiculo, $Interes_Investigacion){
        $sql = "UPDATE {$this->table} 
                SET Nombre = ?, Correo_institucional = ?, Interes_Investigacion = ?, Extension_ = ?, Nombramiento = ?, ID_Cubiculo = ?
                WHERE ID_Docente = ?";
        
        $stmt = $this->conexion->prepare($sql);

        $id                    = htmlspecialchars(strip_tags($id));
        $nombre                = htmlspecialchars(strip_tags($nombre));
        $correoInstitucional   = htmlspecialchars(strip_tags($correoInstitucional));
        $Interes_Investigacion = htmlspecialchars(strip_tags($Interes_Investigacion));
        $extension             = htmlspecialchars(strip_tags($extension));
        $Nombramiento          = htmlspecialchars(strip_tags($Nombramiento));
        $Cubiculo              = htmlspecialchars(strip_tags($Cubiculo));


        $stmt->bind_param("sssisii", $nombre, $correoInstitucional, $Interes_Investigacion, $extension, $Nombramiento, $Cubiculo, $id);
        
        return $stmt->execute();
    }

    public function eliminar($id){
        $sql = "DELETE FROM {$this->table} WHERE ID_Docente = ?";
        $stmt = $this->conexion->prepare($sql);
        $id = htmlspecialchars(strip_tags($id));
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
?>
