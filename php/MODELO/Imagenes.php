<?php 
class Administrador {
    private $imagen;
    private $usuario;
    private $contrasena;
    private $conexion;

    public function __construct($conexion) {
        $this->conexion = $conexion;
    }

    public function crearAdministrador($usuario, $contrasena) {
        $hashedPassword = password_hash($contrasena, PASSWORD_BCRYPT);
        $stmt = $this->conexion->prepare("INSERT INTO administrador (usuario, contrasena) VALUES (?, ?)");
        $stmt->bind_param("ss", $usuario, $hashedPassword);
        return $stmt->execute();
    }

    public function obtenerPorNombre($usuario) {
        $stmt = $this->conexion->prepare("SELECT * FROM administrador WHERE usuario = ?");
        $stmt->bind_param("s", $usuario);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }


}