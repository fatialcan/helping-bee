const API_BASE_URL = '../php/Endimagen.php';

/**
 * Busca una imagen y la asigna a una etiqueta <img>
 * @param {string} tituloImagen - El TITULO
 * @param {string} idElementoHTML - El ID de la etiqueta <img> en el HTML 
 */
async function cargarImagen(tituloImagen, idElementoHTML) {
    const imgElement = document.getElementById(idElementoHTML);

    if (!imgElement) {
        console.error(`Error: No se encontró un elemento con ID "${idElementoHTML}"`);
        return;
    }

    try {
        const response = await fetch(`${API_BASE_URL}?titulo=${tituloImagen}`);
        
        if (response.ok) {
            const data = await response.json();
            
            if (data.Imagen_URL) {
                imgElement.src = data.Imagen_URL;
                console.log(`Imagen "${tituloImagen}" cargada correctamente.`);
            } else {
                console.warn(`La API no devolvió URL para: ${tituloImagen}`);
            }
        } else {
            console.warn(`Imagen "${tituloImagen}" no encontrada en la base de datos.`);
        }
    } catch (error) {
        console.error(`Error de red al intentar cargar imagen: ${tituloImagen}`, error);
    }
}