<?php 
//Carga la clase autoload de Composer
require_once __DIR__ . '/../../vendor/autoload.php';
//Carga las configuraciones del archivp conexion.php y el modelo administrador.php
require_once __DIR__ . '/../conexion.php';
//Modelo basado en Modelo-Controlador-Vista (MVC)
require_once __DIR__ . '/../MODELO/administrador.php';

//Uso de la librería Dotenv para manejar clases sin tener que escribir el nombre completo cada 
//vez. Es como un namespace en php.
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
    
//Clase para el control de autenticación 
class AuthController {
    //Declaracion de variables privadas de la clase 
    //Funcion: almacenar la conexion a la base de datos.
    private $conexion;
    //Funcion: Instancua del modelo Administrador para interactuar con la tabla de administradores.
    private $administradorModel;
    //Clave secreta para firmar los tokens JWT.
    private $jwtSecret;
    //Tiempo de expiración de los tokens en segundos
    private $jwtExpires;

    //Funcion del contructor de la clase 
    public function __construct($conexion)
    {
        //Recibe la conxion de la base de datos como parametro 
        //Asigna esa conexion a la propiedad privada &conexion
        //Su prpoposito es mantener la conexion disponible para todos los metodos de la clase.
        $this->conexion = $conexion;
        //Crea una instacia del modelo Administrador.
        //Pasa la instancia al modelo para que pueda trabajar con la base de datos 
        //Su objetivo es tener un objeto para realizar operaciones relacionadas al CRUD
        $this->administradorModel = new Administrador($conexion);
        
// !isset -> Verifica si la variable dentro del parentesis esta definida y no es nula.
        if (!isset($_ENV['JWT_SECRET'])) {

            try {
                //Crea un objeto Dotenv que apunta al directorio padre (donde está el archivo .env)
                //createImmutable significa que las variables cargadas no sobreescriben las ya existentes
                $dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
                //lee el .env del directorio especificado
                //Carga las variables del archivo al array $_ENV de PHP
                //Convierte las variables de texto a variables de entorno disponibles en la aplicación
                //Que busca? -> Cargar configuración sensible (como claves secretas) desde un archivo .env externo al código.
                $dotenv->load();
            
                //Maneja erreres que ocurran al  cargar el archivo .env
                // $e -> contiene la informacion del error
                //No detiene la aplicación - solo registra el error y continúa
            } catch (Exception $e) {
                error_log("Error cargando .env: " . $e->getMessage());
            }
        }
//Toma los valores del .env para insertarlos en las variables privadas
        $this->jwtSecret = $_ENV['JWT_SECRET'];
        $this->jwtExpires = isset($_ENV['JWT_EXPIRES']) ? (int)$_ENV['JWT_EXPIRES'] : 3600;
    }


//Funcion para registrar un nuevo administrador
//Utiliza las variables $username y $password como parametros
public function register($username, $password){
    //Verifica si un nombre de usuario ya está registrado antes de crear uno nuevo.
    if($this->administradorModel->obtenerPorNombre($username)){
        return [
            'status' => 'error', 
            'message' => 'El nombre de usuario ya existe'
        ];
    }//la variable $ok almacena el resultado para la creacion del admin, llenando los parametros de contraseña y usuario
    $ok = $this->administradorModel->crearAdministrador($username, $password);
 //Depende de el error o el exito que tenga la funcion en el modelo de admin    
    if($ok){
        return [
            'status' => 'success', 
            'message' => 'Administrador registrado exitosamente'
        ];
    } else {
        return [
            'status' => 'error', 
            'message' => 'Error al registrar el administrador en la base de datos.'
        ];
    }
}

//Proceso de login/autenticación de administrador
    public function login($username, $password){
//Busca a el usuario en la base por nombre
        $user = $this->administradorModel->obtenerPorNombre($username);
        if(!$user){
            return [
                'status' => 'error',
                'message' => 'Administrador no encontrado'
            ];
        }
//Verifica si la contraseña es correcta
        if(!password_verify($password, $user['contrasena'])){
            return [
                'status' => 'error',
                'message' => 'Contraseña incorrecta'
            ];
        }
//Carga util del Token 
        $payload = [
            //El "dueño" del token
            'sub' => $user['id'],
            //guarda el nombre de usuario --> Para mostrar QUIÉN es sin consultar la BD
            'username' => $user['usuario'],
            //La "fecha de creación" del token en formato timestamp
            'iat' => time(),
            //La "fecha de caducidad" del token
            'exp' => time() + $this->jwtExpires
        ];
//Genera un token con exito usando la firma
        $token = JWT::encode($payload, $this->jwtSecret, 'HS256');

        return [
            'status' => 'success',
            'token' => $token,
            'user' =>
            [
                'id' => $user['id'],
                'username' => $user['usuario'],
                ]
            ];
    }
//Rectifica que la informacion del token sea valida
    public function verifyToken($token){
        try {
            $decoded = JWT::decode($token, new Key($this->jwtSecret, 'HS256'));
            return (array)$decoded;
        } catch (Exception $e) {
            return null;
        }
    }

}