<?php

// Cargar el autoloader de Composer para las dependencias
require_once __DIR__ . '/../vendor/autoload.php'; 

// Importar las clases necesarias
use Cloudinary\Configuration\Configuration;
use Dotenv\Dotenv;


// Crear una instancia de Dotenv para cargar variables desde el archivo .env
// La ruta apunta al directorio padre donde se encuentra el archivo .env
$dotenv = Dotenv::createImmutable(__DIR__ . '/../');

// Cargar las variables de entorno de forma segura
// safeLoad() no lanza excepción si el archivo .env no existe
$dotenv->safeLoad();



 
  //Asegura que las credenciales esenciales de Cloudinary estén presentes
  //Si falta alguna, Dotenv lanzará una excepción
 
$dotenv->required([
    'CLOUDINARY_CLOUD_NAME',  // Nombre de la nube en Cloudinary
    'CLOUDINARY_API_KEY',     // Clave API para autenticación
    'CLOUDINARY_API_SECRET'   // Secreto API para autenticación
]);

  
  //Se establece la configuración usando las variables de entorno cargadas
 
Configuration::instance([
    'cloud' => [
        'cloud_name' => $_ENV['CLOUDINARY_CLOUD_NAME'], // Nombre único de la cuenta Cloudinary
        'api_key'    => $_ENV['CLOUDINARY_API_KEY'],    // Clave API para autenticar requests
        'api_secret' => $_ENV['CLOUDINARY_API_SECRET']  // Secreto API para firmar requests
    ],
    'url' => [
        'secure' => true // Fuerza el uso de HTTPS para URLs generadas
    ]
]);
