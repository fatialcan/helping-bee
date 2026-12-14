<?php
class Coordinador {
    private $conexion;
    private $table = 'coordinador'; 

    public function __construct($db){
        $this->conexion = $db;
    }

 

    public function crear($nombre, $carrera, $correoInstitucional, $extension, $nombramiento, $cubiculo){
        $sql = "INSERT INTO {$this->table}                                                    
                (Nombre, Carrera, Correo_institucional, Extension_, Nombramiento, ID_Cubiculo) 
                VALUES (?, ?, ?, ?, ?, ?)"; 
        $stmt = $this->conexion->prepare($sql);

        $nombre             = htmlspecialchars(strip_tags($nombre));
        $carrera            = htmlspecialchars(strip_tags($carrera)); 
        $correoInstitucional= htmlspecialchars(strip_tags($correoInstitucional));
        $extension          = htmlspecialchars(strip_tags($extension));
        $nombramiento       = htmlspecialchars(strip_tags($nombramiento));
        $cubiculo           = htmlspecialchars(strip_tags($cubiculo));

    
        $stmt->bind_param("ssisis", $nombre, $carrera, $correoInstitucional, $extension, $nombramiento, $cubiculo);
        return $stmt->execute();
    }

   
    public function obtenerTodos(){
    $sql = "SELECT c.ID_Coordinador, c.Nombre, c.Carrera, c.Correo_institucional, c.Extension_, c.Nombramiento, 
                   c.ID_Cubiculo, cu.no_Cubiculo AS Cubiculo_Nombre 
            FROM {$this->table} c
            LEFT JOIN Cubiculo cu ON c.ID_Cubiculo = cu.ID_Cubiculo
            ORDER BY c.Nombre ASC";
    $stmt = $this->conexion->prepare($sql);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result;
    }

    public function obtenerPorId($id){
        $sql = "SELECT * FROM {$this->table} WHERE ID_Coordinador = ?"; 
        $stmt = $this->conexion->prepare($sql);

        $id = htmlspecialchars(strip_tags($id));

        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc(); 
    }

   
    public function actualizar($id, $nombre, $carrera, $correoInstitucional, $extension, $nombramiento, $cubiculo){
        $sql = "UPDATE {$this->table}                                                                             
                SET Nombre = ?, Carrera = ?, Correo_institucional = ?, Extension_ = ?, Nombramiento = ?, ID_Cubiculo = ?
                WHERE ID_Coordinador = ?"; 
        $stmt = $this->conexion->prepare($sql);

        $id                  = htmlspecialchars(strip_tags($id));
        $nombre              = htmlspecialchars(strip_tags($nombre));
        $carrera             = htmlspecialchars(strip_tags($carrera)); 
        $correoInstitucional = htmlspecialchars(strip_tags($correoInstitucional));
        $extension           = htmlspecialchars(strip_tags($extension));
        $nombramiento        = htmlspecialchars(strip_tags($nombramiento));
        $cubiculo            = htmlspecialchars(strip_tags($cubiculo));

        $stmt->bind_param("sssisii", 
            $nombre, 
            $carrera, 
            $correoInstitucional, 
            $extension, 
            $nombramiento, 
            $cubiculo, 
            $id);
        
        if ($stmt->execute()) {
           
            if ($stmt->affected_rows > 0) {
                return true; 
            }
            return false; 
        }
        return false;
    }

    
    public function eliminar($id){
        $sql = "DELETE FROM {$this->table} WHERE ID_Coordinador = ?"; 
        $stmt = $this->conexion->prepare($sql);

        $id = htmlspecialchars(strip_tags($id));

        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
?>