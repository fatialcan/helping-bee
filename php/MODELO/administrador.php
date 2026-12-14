<?php 
class Administrador {
    // Propiedades privadas para almacenar los atributos del administrador (aunque no se usan directamente aquí,
    // es común tenerlas para representar la instancia de un objeto).
    private $id;
    private $usuario;
    private $contrasena;
    // Propiedad para almacenar el objeto de conexión a la base de datos (inyección de dependencias).
    private $conexion;

    public function __construct($conexion) {
        $this->conexion = $conexion;
    }

    public function crearAdministrador($usuario, $contrasena) {
        // 1. Hashing de la contraseña: Usa la función password_hash con el algoritmo BCRYPT
        //    para almacenar la contraseña de forma segura y no reversible.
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