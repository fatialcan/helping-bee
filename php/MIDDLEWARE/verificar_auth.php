<?php 
session_start();

require_once __DIR__ . '/../conexion.php';
require_once __DIR__ . '/../CONTROLADOR/authController.php';

$token = $_SESSION['jwt_token'] ?? null;

if(!$token){
    header('Location: login.html');
    exit;
}

try{
    $auth = new AuthController($conexion);
    $userData = $auth->verifyToken($token);

    if(!$userData){
        session_unset();
        session_destroy();
        header('Location: login.html');
        exit;
    }
} catch(Exception $e){
    session_unset();
    session_destroy();
    header('Location: login.html?error=auth_failed');
    exit;
}