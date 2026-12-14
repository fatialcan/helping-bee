<?php 
    require_once __DIR__ . '/../php/MIDDLEWARE/verificar_auth.php';
    ?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Imágenes</title>
    <link rel="stylesheet" href="../css/stylesImagenes.css">
    <link rel="stylesheet" href="../css/menuLateral.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>


    <div id="menu-placeholder"></div>

    <script src="../js/imagenes.js"></script>
    <script src="../js/MenuSer.js"></script>
    
    <section id="Servicios">
        <h2>Gestión de Imágenes</h2>
    </section>

        <div id="contenedor-tabla" style="margin-bottom: 30px;">
            <h3 style="color: #03355e; text-align: center; margin-bottom: 20px;">Subir Nueva Imagen</h3>
            
            <form id="form-subida">
                <div class="form-group">
                    <label for="titulo">Identificador (Título):</label>
                    <input type="text" id="titulo" name="Titulo" placeholder="Ej: psicologia-banner" required autocomplete="off">
                </div>

                <div class="form-group">
                    <label for="imagen">Seleccionar Archivo:</label>
                    <input type="file" id="imagen" name="imagen" accept="image/*" required>
                </div>

                <button type="submit" id="btn-subir" class="btn-ug-gold">Subir Imagen a la Nube</button>
                <div id="mensaje-form" style="margin-top:15px; text-align:center;"></div>
            </form>
        </div>

        <div id="contenedor-tabla">
            <h3 style="color: #03355e; text-align: center; margin-bottom: 20px;">Galería Actual</h3>
            
            <div id="galeria" class="galeria-grid">
                <div class="cargando">Cargando galería...</div>
            </div>
        </div>

    
        <button class="btn-volver" onclick="window.location.href='panel_admin.php'">Volver al incio</button>

        
        
    </body>
    </html>