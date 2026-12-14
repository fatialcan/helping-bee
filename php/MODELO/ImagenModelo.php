<?php
require_once __DIR__ . '/../conexion.php';

class Imagen 
{
    private $conexion;
    private $table = 'Imagen';

    public function __construct($db)
    {
        $this->conexion = $db;
    }

    /**
     * Crear un registro de imagen en la base de datos
     */
    public function crearImagen($titulo, $url, $public_id)
    {
        $sql = "INSERT INTO {$this->table} (Titulo, Imagen_URL, Public_ID) VALUES (?, ?, ?)";
        $stmt = $this->conexion->prepare($sql);

        $titulo    = htmlspecialchars(strip_tags($titulo));
        $url       = htmlspecialchars(strip_tags($url));
        $public_id = htmlspecialchars(strip_tags($public_id));

        $stmt->bind_param("sss", $titulo, $url, $public_id);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    /**
     * Obtener todas las imágenes ordenadas por fecha
     */
    public function obtenerTodos()
    {
        $sql = "SELECT * FROM {$this->table} ORDER BY Fecha_Subida DESC";
        $stmt = $this->conexion->prepare($sql);
        $stmt->execute();
        return $stmt->get_result();  
    }

    /**
     * Buscar una imagen por su ID
     */
    public function obtenerPorId($id)
    {
        $sql = "SELECT * FROM {$this->table} WHERE ID_Imagen = ?";
        $stmt = $this->conexion->prepare($sql);
        
        $stmt->bind_param("i", $id);
        $stmt->execute();
        
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    /**
     * Buscar una imagen por su titulo
     */
    public function obtenerPorTitulo($titulo)
    {
        $sql = "SELECT * FROM {$this->table} WHERE Titulo = ?";
        $stmt = $this->conexion->prepare($sql);

        $titulo = htmlspecialchars(strip_tags($titulo));

        $stmt->bind_param("s", $titulo);
        $stmt->execute();
        
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    /**
     * Eliminar en la base de datos
     */
    public function eliminar($id)
    {
        $sql = "DELETE FROM {$this->table} WHERE ID_Imagen = ?";
        $stmt = $this->conexion->prepare($sql);
        
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    /**
     * Actualizar imagen
     */
    public function actualizar($id, $titulo, $url, $public_id)
    {
        $sql = "UPDATE {$this->table} 
                SET Titulo = ?, Imagen_URL = ?, Public_ID = ? 
                WHERE ID_Imagen = ?";
        
        $stmt = $this->conexion->prepare($sql);

        $titulo    = htmlspecialchars(strip_tags($titulo));
        $url       = htmlspecialchars(strip_tags($url));
        $public_id = htmlspecialchars(strip_tags($public_id));
        $id        = (int)$id;

        $stmt->bind_param("sssi", $titulo, $url, $public_id, $id);
        
        return $stmt->execute();
    }
}