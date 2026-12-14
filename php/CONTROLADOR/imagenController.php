<?php
//llamado de modelos y endpoint
require_once __DIR__ . '/../MODELO/ImagenModelo.php';
require_once __DIR__ . '/../cloudinary.php'; 

//API:
//Una API es un conjunto de reglas y herramientas que permite que diferentes programas se comuniquen entre sí.
//APIS que ofrece Cloudinary
use Cloudinary\Api\Upload\UploadApi;
use Cloudinary\Api\Admin\AdminApi;

//Clase para imagenes
class ImagenController {
    //Variable que contiene el modelo de imagenes
    public $modelImagen;
    //Constructir para cargar la base de datos 
    public function __construct($conexion)
    {
        $this->modelImagen = new Imagen($conexion);
    }

    /**
     * Devolver todas las imagenes en un arreglo
     */
    public function getAll() {
        $result = $this->modelImagen->obtenerTodos();
        $imagenes = [];
        while($row = $result->fetch_assoc()){
            $imagenes[] = $row;
        }
        return $imagenes;
    }

    /**
     * Buscar una imagen específica por título
     */
    public function getByTitle($titulo) {
        // Decodificar, esto es por si viene con espacios u otros caracteres la URL
        $tituloLimpio = urldecode($titulo);
        return $this->modelImagen->obtenerPorTitulo($tituloLimpio);
    }

    /**
     * Sube imagen a Cloudinary y se guarda referencia en BD
     */
    public function create($postData, $files) {
        $titulo = $postData['Titulo'] ?? null;
        $imagen = $files['imagen'] ?? null; 

        if (!$titulo || !$imagen) {
            return ['error' => 'Faltan datos obligatorios: Titulo o Archivo de imagen.'];
        }

        if ($imagen['error'] !== UPLOAD_ERR_OK) {
            return ['error' => 'Error al subir el archivo al servidor temporal.'];
        }

        // Validar si el titulo ya existe en la BD
        if ($this->modelImagen->obtenerPorTitulo($titulo)) {
            return ['error' => 'Ya existe una imagen con el título "' . $titulo . '". Por favor elige otro identificador.'];
        }

        try {
            // 3. Subir a Cloudinary
            $uploadApi = new UploadApi();
            
//Llama un método Api para subir una imagen a cloudinary
            $resultadoCloudinary = $uploadApi->upload($imagen['tmp_name'], [
                //Ayuda a organizar la ubicacion de las imagenes subidas a la carpeta con ese nombre
                'folder' => 'imagenesHelpingBee', 
                'resource_type' => 'image'
            ]);
//Obtiene la URL pública y segura (HTTPS) de la imagen que acaba de ser subida a Cloudinary.
            $url       = $resultadoCloudinary['secure_url'];
            //Obtiene el identificador único que Cloudinary le asigna a la imagen.
            //Ayuda a hacer operaciones como borrar o actualizar la imagen.
            $public_id = $resultadoCloudinary['public_id'];

            // 4. Guardar en Base de Datos
            $guardado = $this->modelImagen->crearImagen($titulo, $url, $public_id);

            if ($guardado) {
                return [
                    'message' => 'Imagen creada exitosamente.',
                    'data' => [
                        'Titulo' => $titulo,
                        'URL'    => $url
                    ]
                ];
            } else {
                $uploadApi->destroy($public_id);
                return ['error' => 'Error al guardar en la base de datos. Operación revertida.'];
            }

        } catch (Exception $e) {
            return ['error' => 'Error en Cloudinary: ' . $e->getMessage()];
        }
    }

    /**
     * Elimina imagen de Cloudinary y de la BD
     */
    public function delete($id) {
        // 1. Obtener datos de la imagen para tener el Public_ID
        $imagenData = $this->modelImagen->obtenerPorId($id);

        if (!$imagenData) {
            return ['error' => 'Imagen no encontrada.'];
        }

        $public_id = $imagenData['Public_ID'];

        try {
            // 2. Borrar de Cloudinary
            $uploadApi = new UploadApi();
            $resultadoNube = $uploadApi->destroy($public_id);

            // 3. Borrar de la BD 
            $borrado = $this->modelImagen->eliminar($id);
            
            if ($borrado) {
                return ['message' => 'Imagen eliminada correctamente.'];
            } else {
                return ['error' => 'Error al eliminar el registro de la base de datos.'];
            }

        } catch (Exception $e) {
            return ['error' => 'Error al intentar eliminar de Cloudinary: ' . $e->getMessage()];
        }
    }

    /**

     * Actualizar imagen
     */
    public function update($postData, $files) {
        $id = $postData['id'] ?? null; 
        $titulo = $postData['Titulo'] ?? null;
        $nuevaImagen = $files['imagen'] ?? null;

        if (!$id || !$titulo) {
            return ['error' => 'Faltan datos (ID o Título).'];
        }

        // Obtenemos los datos actuales
        $imagenActual = $this->modelImagen->obtenerPorId($id);
        if (!$imagenActual) {
            return ['error' => 'La imagen que intentas editar no existe.'];
        }

        $urlFinal = $imagenActual['Imagen_URL'];
        $publicIdFinal = $imagenActual['Public_ID'];

        try {
            // Verificar si hay una nueva imagen 
            if (isset($nuevaImagen) && $nuevaImagen['error'] === UPLOAD_ERR_OK) {
                
                $uploadApi = new UploadApi();

                // Borrar imagen antigua 
                if ($publicIdFinal) {
                    $uploadApi->destroy($publicIdFinal);
                }

                // Subir nueva imagen
                $resultadoCloudinary = $uploadApi->upload($nuevaImagen['tmp_name'], [
                    'folder' => 'helpingBee_imagenes', 
                    'resource_type' => 'image'
                ]);

                // Actualizar variables para la BD
                $urlFinal = $resultadoCloudinary['secure_url'];
                $publicIdFinal = $resultadoCloudinary['public_id'];
            }
            $ok = $this->modelImagen->actualizar($id, $titulo, $urlFinal, $publicIdFinal);

            if ($ok) {
                return ['message' => 'Imagen actualizada correctamente.'];
            } else {
                return ['error' => 'Error al actualizar en la base de datos.'];
            }

        } catch (Exception $e) {
            return ['error' => 'Error en el proceso de actualización: ' . $e->getMessage()];
        }
    }
}