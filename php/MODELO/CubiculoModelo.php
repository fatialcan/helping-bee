<?php
class Cubiculo 
{
    Private $conexion;
    private $table = 'Cubiculo';

    public function __construct($db)
    {
        $this->conexion = $db;
    }

    public function crearCu($no_cubiculo, $Nivel_Ubicacion)
    {
         $sql = "INSERT INTO {$this -> table}
                (no_cubiculo, Nivel_Ubicacion) 
            VALUES (?, ?)";
            $stmt = $this->conexion->prepare($sql);

             $no_cubiculo        = htmlspecialchars(strip_tags($no_cubiculo));
             $Nivel_Ubicacion    = htmlspecialchars(strip_tags($Nivel_Ubicacion));

    $stmt->bind_param("ss", $no_cubiculo, $Nivel_Ubicacion);
    return $stmt->execute();
    }

        public function obtenerTodos()
        {
            $sql = "SELECT * FROM {$this->table}";
            $stmt = $this->conexion->prepare($sql);
            $stmt->execute();
            $result = $stmt->get_result();
            return $result;  
        }

    public function ObtenerPorId ($id)
    {
        $sql = "SELECT * FROM {$this->table} WHERE ID_Cubiculo = ?";
        $stmt = $this->conexion->prepare($sql);

        $id = htmlspecialchars(strip_tags($id));

        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function Actualizar ($id, $no_cubiculo, $Nivel_Ubicacion)
    {
        $sql = "UPDATE {$this->table} 
                SET no_cubiculo = ?, Nivel_Ubicacion = ?
                WHERE ID_Cubiculo = ?";
        $stmt = $this->conexion->prepare($sql);

        $id                 = htmlspecialchars(strip_tags($id));
        $no_cubiculo       = htmlspecialchars(strip_tags($no_cubiculo));
        $Nivel_Ubicacion   = htmlspecialchars(strip_tags($Nivel_Ubicacion));

        $stmt->bind_param("ssi", $no_cubiculo, $Nivel_Ubicacion, $id);
        return $stmt->execute();
    }

    public function Eliminar($id)
    {
        $sql = "DELETE FROM {$this->table} WHERE ID_Cubiculo = ?";
        $stmt = $this->conexion->prepare($sql);

        $id = htmlspecialchars(strip_tags($id));

        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}