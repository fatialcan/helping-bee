const API_URL = '../php/Endimagen.php'; 

let editando = false;

document.addEventListener('DOMContentLoaded', () => {
    cargarImagenes();

    const formulario = document.getElementById('form-subida');
    const btn = document.getElementById('btn-subir');
    const mensaje = document.getElementById('mensaje-form');

    // id de input oculto
    let inputId = document.getElementById('id_imagen_hidden');
    if (!inputId) {
        inputId = document.createElement('input');
        inputId.type = 'hidden';
        inputId.name = 'id'; 
        inputId.id = 'id_imagen_hidden';
        formulario.appendChild(inputId);
    }

    // Manejo del envío del formulario
    formulario.addEventListener('submit', async (e) => {
        e.preventDefault();
        
        btn.disabled = true;
        btn.innerText = editando ? "Actualizando..." : "Subiendo...";
        mensaje.innerText = "";

        // Preparar datos 
        const formData = new FormData(formulario);
        
        try {
            const response = await fetch(API_URL, {
                method: 'POST', 
                body: formData 
            });

            const result = await response.json();

            if (response.ok) {
                mensaje.innerHTML = `<span class="success" style="color:green; font-weight:bold;">✅ ${result.message}</span>`;
                
                resetFormulario(); 
                
                cargarImagenes(); 
            } else {
                mensaje.innerHTML = `<span class="error" style="color:red; font-weight:bold;">❌ ${result.error || 'Error desconocido'}</span>`;
            }
        } catch (error) {
            console.error('Error:', error);
            mensaje.innerHTML = `<span class="error" style="color:red;">Error de conexión con el servidor.</span>`;
        } finally {
            btn.disabled = false;
            if(!editando) btn.innerText = "Subir Imagen";
        }
    });
});

// Auxiliares
// Limpiar el formulario y salir del modo edición
function resetFormulario() {
    const formulario = document.getElementById('form-subida');
    const btn = document.getElementById('btn-subir');
    const inputId = document.getElementById('id_imagen_hidden');
    const labelInfo = document.getElementById('info-editando');
    
    const inputImagen = document.getElementById('imagen');
    if(inputImagen) inputImagen.required = true;

    formulario.reset(); 
    inputId.value = ''; 
    
    // Restaurar estado
    editando = false;
    btn.innerText = "Subir Imagen";
    btn.style.backgroundColor = ""; 

    if (labelInfo) labelInfo.remove();
}

// Preparar el formulario para edición
window.prepararEdicion = (id, tituloActual) => {
    window.scrollTo({ top: 0, behavior: 'smooth' });

    document.getElementById('titulo').value = tituloActual;
    document.getElementById('id_imagen_hidden').value = id;

    // Quitar obligatoriedad de la imagen para permitir actualizar solo titulo
    const inputImagen = document.getElementById('imagen');
    if(inputImagen) inputImagen.required = false;

    editando = true;
    const btn = document.getElementById('btn-subir');
    btn.innerText = "Actualizar Imagen";

    const formulario = document.getElementById('form-subida');
    let labelInfo = document.getElementById('info-editando');
    
    if(!labelInfo) {
        labelInfo = document.createElement('div');
        labelInfo.id = 'info-editando';
        labelInfo.style.marginBottom = '10px';
        labelInfo.style.fontWeight = 'bold';
        labelInfo.style.color = '#e67e22'; 
        formulario.insertBefore(labelInfo, formulario.firstChild);
    }
    labelInfo.innerHTML = `✏️ Editando: "${tituloActual}" <br><small style="color:#666; font-weight:normal;">(Sube un archivo solo si quieres reemplazar la imagen actual)</small>`;
};

// Listar las imagenes
async function cargarImagenes() {
    const galeria = document.getElementById('galeria');
    
    try {
        const response = await fetch(API_URL);
        const imagenes = await response.json();

        galeria.innerHTML = '';

        if (!Array.isArray(imagenes) || imagenes.length === 0) {
            galeria.innerHTML = '<p style="text-align:center; width:100%;">No hay imágenes cargadas aún.</p>';
            return;
        }

        imagenes.forEach(img => {
            const div = document.createElement('div');
            div.classList.add('img-card');
            
            // Botones
            div.innerHTML = `
                <img src="${img.Imagen_URL}" alt="${img.Titulo}">
                <p><strong>${img.Titulo}</strong></p>
                
                <div style="display: flex; gap: 10px; justify-content: center; margin-top: 10px;">
                    <button type="button" 
                            style="background-color: #f0ad4e; color: white; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer;"
                            onclick="prepararEdicion(${img.ID_Imagen}, '${img.Titulo}')">
                        ✏️ Editar
                    </button>

                    <button type="button" class="btn-delete" 
                            style="background-color: #d9534f; color: white; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer;"
                            onclick="borrarImagen(${img.ID_Imagen})">
                        🗑 Eliminar
                    </button>
                </div>
            `;
            galeria.appendChild(div);
        });

    } catch (error) {
        console.error("Error cargando galería:", error);
        galeria.innerHTML = '<p style="color:red; text-align:center;">Error al cargar imágenes.</p>';
    }
}

// Borrar imagen
window.borrarImagen = async (id) => {
    if(!confirm("¿Seguro que quieres eliminar esta imagen permanentemente?")) return;

    const inputId = document.getElementById('id_imagen_hidden');
    if (inputId && inputId.value == id) {
        resetFormulario();
    }

    try {
        const response = await fetch(`${API_URL}?id=${id}`, {
            method: 'DELETE'
        });
        const result = await response.json();

        if (response.ok) {
            alert("Imagen eliminada");
            cargarImagenes();
        } else {
            alert("Error: " + (result.error || "No se pudo eliminar"));
        }
    } catch (error) {
        console.error(error);
        alert("Error de red al intentar borrar.");
    }
};
