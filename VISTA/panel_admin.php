<?php
require_once __DIR__ . '/../php/MIDDLEWARE/verificar_auth.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/panel_admin.css">
    <title>Panel de administradores</title>
</head>

<body>
    <header>
       <img src="../img/escudoug.png" width="60">
        <div class="header-text">
            <h1>Universidad de Guanajuato</h1>
            <h2>División de Ingenierías</h2>
        </div>
    </header>

    <div class="panel-container">
        <h2>Bienvenido al Panel de Administración</h2>
        <p>Gestiona la información del sistema Helping Bee</p>
        
        <div class="botones-panel">
            <button class="btn-panel" onclick="location.href='ListadoDocentesCRUD.php'">
                Gestión de Docentes
            </button>
            <button class="btn-panel" onclick="location.href='servicioscrud.php'">
                Gestión de Servicios
            </button>
            <button class="btn-panel" onclick="location.href='imagen.php'">
                Gestión de imagenes de servicios
            </button>
            <button class= "btn-panel" onclick="location.href='ListadoCoordinadoresCRUD.php'">
                Gestión de Coordinadores
            </button>
            
            <a href="../php/logout.php" class="btn-panel btn-logout">
                Cerrar Sesión
            </a>
        </div>
    </div>

    <footer>
        <p>Helping Bee &copy; 2025 - Sistema de Gestión Universitaria</p>
    </footer>
</body>
</html>