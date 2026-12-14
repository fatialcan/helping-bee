// ==========================================
// CONFIGURACIÓN Y FUNCIÓN PRINCIPAL DE IMAGEN
// ==========================================

// URL base de la API PHP para obtener la imagen. 
// Se asume que este script (Endimagen.php) retorna la URL de una imagen en formato JSON.
const API_BASE_URL = '../php/Endimagen.php';

/**
 * Carga una imagen solicitándola a la API y la inserta en un elemento HTML.
 * @param {string} tituloImagen - El título o nombre de la imagen que se busca en la API.
 * @param {string} idElementoHTML - El ID del elemento <img> donde se mostrará la imagen.
 */
async function cargarImagen(tituloImagen, idElementoHTML) {
    // 1. Obtener la referencia al elemento <img> por su ID
    const imgElement = document.getElementById(idElementoHTML);
    // Si el elemento no existe en el DOM, se sale de la función.
    if (!imgElement) return;

    try {
        // 2. Construir la URL completa y realizar la solicitud (fetch) a la API.
        // Se adjunta el título de la imagen como parámetro de consulta (query parameter).
        const response = await fetch(`${API_BASE_URL}?titulo=${tituloImagen}`);

        // 3. Verificar si la respuesta de la red fue exitosa (código de estado 200-299)
        if (response.ok) {
            // 4. Parsear la respuesta como JSON
            const data = await response.json();
            
            // 5. Verificar si el objeto JSON contiene la propiedad 'Imagen_URL'
            if (data.Imagen_URL) {
                // Asignar la URL de la imagen al atributo 'src' del elemento <img>
                imgElement.src = data.Imagen_URL;
            } else {
                // Advertencia si la respuesta fue exitosa pero no contenía la URL de la imagen
                console.warn(`Sin URL para: ${tituloImagen}`);
            }
        }
    } catch (error) {
        // 6. Manejar errores de red o errores durante la ejecución de la solicitud
        console.error(`Error de red: ${tituloImagen}`, error);
    }
}

// ==========================================
// DATOS DE EJEMPLO/CONFIGURACIÓN
// ==========================================

// Array de objetos que representa los niveles (plantas) del mapa.
// 'nivel' es el texto que se muestra.
const mapa =[{
    nivel: "imagen de la planta uno"
},
{
    nivel: "imagen de la planta dos"
},
{
    nivel: "imagen de la planta tres"
}
];

// ==========================================
// LÓGICA DE INTERACCIÓN: DOCENTES
// ==========================================

// Obtener referencias a los elementos de la lista de docentes y el contenedor de información
const listaDoc = document.getElementById("lista-docentes");
const infoDoc = document.getElementById("infodoc");

// Verificar si la lista de docentes existe antes de intentar manipularla
if (listaDoc) {
    // Iterar sobre cada elemento <li> dentro de la lista
    listaDoc.querySelectorAll("li").forEach((item, index) => {
        // Añadir un listener para el evento 'click' en cada elemento de la lista
        item.addEventListener("click", () => {
            // 1. Quitar la clase 'seleccionado' de todos los elementos <li>
            listaDoc.querySelectorAll("li").forEach(li => li.classList.remove("seleccionado"));
            // 2. Añadir la clase 'seleccionado' al elemento <li> que fue clickeado
            item.classList.add("seleccionado");
            
            // 3. Mostrar la información correspondiente
            // **IMPORTANTE**: Asume que existe un array global o previamente cargado llamado 'docentes'.
            if (typeof docentes !== 'undefined' && docentes[index]) {
                const d = docentes[index]; // Obtener el objeto docente en la posición 'index'
                // Formatear y mostrar la información del docente en el elemento 'infoDoc'
                infoDoc.textContent = `${d.nombre} — ${d.correo} — ${d.cubiculo} — Ext. ${d.extension}`;
            }
        });
    });
}

// ==========================================
// LÓGICA DE INTERACCIÓN: SERVICIOS
// ==========================================

// Obtener referencias a los elementos de la lista de servicios y el contenedor de información
const listaServ = document.getElementById("servicios-uni");
const infoServ = document.getElementById("infoserv");

// Verificar si la lista de servicios existe
if (listaServ) {
    // Iterar sobre cada elemento <li> dentro de la lista
    listaServ.querySelectorAll("li").forEach((item, index) => {
        // Añadir un listener para el evento 'click'
        item.addEventListener("click", () => {
            // 1. Quitar la clase 'seleccionado' de todos los elementos <li>
            listaServ.querySelectorAll("li").forEach(li => li.classList.remove("seleccionado"));
            // 2. Añadir la clase 'seleccionado' al elemento <li> que fue clickeado
            item.classList.add("seleccionado");
            
            // 3. Mostrar la información correspondiente
            // **IMPORTANTE**: Asume que existe un array global o previamente cargado llamado 'servicios'.
            if (typeof servicios !== 'undefined' && servicios[index]) {
                const s = servicios[index]; // Obtener el objeto servicio en la posición 'index'
                // Formatear y mostrar la información del servicio en el elemento 'infoServ'
                infoServ.textContent = `${s.nombre} — Encargado: ${s.encargado} — Horario: ${s.horario}`;
            }
        });
    });
}

// ==========================================
// LÓGICA DE INTERACCIÓN: LISTA MAPA (SECCIONES LATERALES)
// ==========================================

// Obtener referencias a los elementos de la lista de plantas (mapa) y el contenedor de información
const Plantas = document.getElementById("mapa");
const infoPlanta = document.getElementById("infomapa");

// Verificar si la lista 'mapa' (Plantas) existe
if (Plantas) {
    // Iterar sobre cada elemento <li> dentro de la lista
    Plantas.querySelectorAll("li").forEach((item, index) => {
        // Añadir un listener para el evento 'click'
        item.addEventListener("click", () => {
            // 1. Quitar la clase 'seleccionado' de todos los elementos <li>
            Plantas.querySelectorAll("li").forEach(li => li.classList.remove("seleccionado"));
            // 2. Añadir la clase 'seleccionado' al elemento <li> que fue clickeado
            item.classList.add("seleccionado");
            
            // 3. Mostrar la información del nivel (planta) correspondiente del array 'mapa'
            const m = mapa[index];
            if(infoPlanta) infoPlanta.textContent = `${m.nivel}`;
            // NOTA: Esta lógica solo actualiza el texto, no la imagen principal del mapa.
        });
    });
}

// ==========================================
// MAPA DEM: INTERACCIONES CON API (BOTONES DE PLANTA)
// ==========================================

// Ejecutar el código una vez que el DOM esté completamente cargado
document.addEventListener('DOMContentLoaded', () => {
    // Referencias
    const btns = document.querySelectorAll('.floor-btn'); // Botones de piso/planta
    const visorCaption = document.getElementById('visorCaption'); // Título/Leyenda de la imagen
    const imgId = 'visorImg'; // ID del elemento <img> principal

    // Carga inicial: Solicitar y mostrar la imagen de la 'Primera planta' al cargar la página.
    cargarImagen('Primera planta', imgId);

    // Iterar sobre todos los botones de piso
    btns.forEach(btn => {
        // Añadir un listener para el evento 'click'
        btn.addEventListener('click', () => {
            // Obtener la etiqueta (label) de la imagen a cargar, usando el atributo 'data-label' o, si no existe, el texto del botón.
            const label = btn.getAttribute('data-label') || btn.textContent.trim();

            // Actualizar el título/leyenda del visor con la etiqueta de la planta
            if (visorCaption) visorCaption.textContent = label;
            
            // Llamar a la función principal para cargar la nueva imagen del mapa.
            cargarImagen(label, imgId);
        });
    });
});

// ==========================================
// FUNCIONALIDAD PANTALLA COMPLETA
// ==========================================

// Ejecutar el código una vez que el DOM esté completamente cargado
document.addEventListener("DOMContentLoaded", () => {
    // Referencias al botón de pantalla completa y a la imagen del visor
    const btnFullscreen = document.getElementById("btnFullscreen");
    const visorImg = document.getElementById("visorImg");

    // Si ambos existen, añadir el listener
    if (btnFullscreen && visorImg) {
        btnFullscreen.addEventListener("click", () => {
            // Al hacer clic, activar la pantalla completa para la imagen del visor
            activarPantallaCompleta(visorImg);
        });
    }
});

/**
 * Intenta activar el modo de pantalla completa para un elemento dado, 
 * manejando los prefijos de navegadores.
 * @param {HTMLElement} elemento - El elemento que se quiere poner en pantalla completa.
 */
function activarPantallaCompleta(elemento) {
    // Intentar el método estándar
    if (elemento.requestFullscreen) {
        elemento.requestFullscreen();
    // Intentar el método con prefijo webkit (Chrome, Safari, etc.)
    } else if (elemento.webkitRequestFullscreen) {
        elemento.webkitRequestFullscreen();
    // Intentar el método con prefijo ms (Internet Explorer/Edge antiguo)
    } else if (elemento.msRequestFullscreen) {
        elemento.msRequestFullscreen();
    }
}


// ==========================================
// CARRUSEL FLOTANTE (BANNER/HEADER)
// ==========================================

document.addEventListener('DOMContentLoaded', () => {
    // 1) Configura tus imágenes y ligas
    // Array de slides con la fuente de la imagen (src), el enlace (href) y el texto alternativo (alt).
    const hbSlides = [
        { src: "../img/carrusel1.jpg", href: "https://www.ugto.mx/images/pdf/2026/Semestral-DECU.pdf", alt: "Calendario Semestral UG 2025" },
        { src: "../img/carrusel2.jpg", href: "https://ugto.mx/directorio-universidad-guanajuato/campus-irapuato-salamanca/division-de-ingenierias/departamento-de-estudios-multidisciplinarios-sede-yuriria", alt: "DEM Yuriria" },
        { src: "../img/carrusel3.jpg", href: "mapa.html",        alt: "Mapa Digital DEM" },
    ];

    // 2) Referencias a los elementos del carrusel en el DOM
    const hbRoot = document.getElementById('hb-carrusel'); // Contenedor principal
    const hbLink = document.getElementById('hbCarouselLink'); // Etiqueta <a> (enlace)
    const hbImg  = document.getElementById('hbCarouselImg'); // Etiqueta <img>
    const hbDots = document.querySelector('.hb-carousel .hb-dots'); // Contenedor de los puntos de navegación
    const btnPrev = document.querySelector('.hb-carousel .hb-prev'); // Botón de slide anterior
    const btnNext = document.querySelector('.hb-carousel .hb-next'); // Botón de slide siguiente

    // Si falta algún elemento o no hay slides, se sale de la función
    if (!hbRoot || !hbLink || !hbImg || !hbDots || !hbSlides.length) return;

    // 3) Estado y utilidades
    let i = 0;        // Índice del slide actual (0-basado)
    let timer = null;  // Referencia al temporizador para la transición automática
    const AUTO_MIN = 5000, AUTO_MAX = 7000; // Rangos de tiempo para el cambio automático (en ms)
    // Función que devuelve un retraso aleatorio entre AUTO_MIN y AUTO_MAX
    const randDelay = () => Math.floor(AUTO_MIN + Math.random() * (AUTO_MAX - AUTO_MIN));

    // Crear puntos de navegación (dots)
    hbDots.innerHTML = '';
    hbSlides.forEach((_, idx) => {
        const b = document.createElement('button'); // Crear un botón para cada slide
        b.type = 'button';
        // Al hacer clic, ir a ese slide e indicar que es manual
        b.addEventListener('click', () => go(idx, { manual: true }));
        hbDots.appendChild(b);
    });

    // Precarga de imágenes: crea objetos Image en memoria para cargar las imágenes antes de que se muestren
    hbSlides.forEach(s => { const im = new Image(); im.src = s.src; });

    /**
     * Actualiza la imagen, el enlace y los puntos del carrusel según el índice 'k'.
     * @param {number} k - El índice del slide a mostrar.
     */
    function paint(k){
        const s = hbSlides[k];
        hbLink.href = s.href;
        hbImg.alt   = s.alt || "";
        hbImg.src   = s.src;
        // Esperar el siguiente frame de animación para añadir la clase que activa la transición (fadeIn)
        requestAnimationFrame(() => hbImg.classList.add('hb-show')); 
        // Actualizar la clase 'hb-active' en los puntos para indicar el slide actual
        hbDots.querySelectorAll('button').forEach((d, j) => d.classList.toggle('hb-active', j === k));
    }

    /**
     * Limpia el temporizador actual y programa el próximo cambio de slide con un retraso aleatorio.
     */
    function scheduleNext(){
        clearTimeout(timer); // Cancelar cualquier temporizador existente
        // Programar el cambio al siguiente slide (i + 1)
        timer = setTimeout(() => go(i + 1, { manual: false }), randDelay());
    }

    /**
     * Cambia al slide en la posición 'k'.
     * @param {number} k - El índice del slide de destino.
     * @param {object} options - Opciones. { manual: boolean } indica si el cambio fue por acción del usuario.
     */
    function go(k, { manual } = { manual: false }){
        hbImg.classList.remove('hb-show'); // Quitar la clase para iniciar la transición (fadeOut)
        // Calcular el nuevo índice, asegurando que sea cíclico (maneja desbordamientos)
        i = (k + hbSlides.length) % hbSlides.length;
        // Retrasar la actualización de la imagen (paint) para que se vea la transición de salida
        setTimeout(() => paint(i), 60);
        // Programar el siguiente cambio automático
        scheduleNext();
    }

    // 4) Controles: Añadir listeners a los botones, teclado y gestos táctiles

    // Botón Anterior
    if (btnPrev) btnPrev.addEventListener('click', (e) => {
        e.stopPropagation(); // Prevenir burbujeo
        go(i - 1, { manual: true });  // Ir al slide anterior
    });
    // Botón Siguiente
    if (btnNext) btnNext.addEventListener('click', (e) => {
        e.stopPropagation();
        go(i + 1, { manual: true });  // Ir al slide siguiente
    });

    // Control por Teclado (Flechas izquierda/derecha)
    document.addEventListener('keydown', (e)=>{
        if (e.key === 'ArrowRight') go(i + 1, { manual: true });
        if (e.key === 'ArrowLeft')  go(i - 1, { manual: true });
    });

    // Gestos Táctiles (Swipe)
    let touchX = null; // Almacena la posición inicial X del toque
    
    // Capturar la posición inicial al tocar
    hbRoot.addEventListener('touchstart', e => touchX = e.touches[0].clientX, { passive: true });
    
    // Al soltar, calcular la diferencia y ejecutar el cambio
    hbRoot.addEventListener('touchend',   e => {
        if (touchX == null) return; // Si no hay toque inicial, salir
        const dx = e.changedTouches[0].clientX - touchX; // Diferencia de posición
        touchX = null; // Resetear la posición
        if (Math.abs(dx) < 40) return; // Si el movimiento es muy corto, ignorar
        // Si el swipe fue a la derecha (dx > 0), ir al slide anterior
        if (dx > 0) go(i - 1, { manual: true }); 
        // Si el swipe fue a la izquierda, ir al slide siguiente
        else go(i + 1, { manual: true }); 
    }, { passive: true });

    // 5) Inicio
    paint(0); // Mostrar el primer slide
    scheduleNext(); // Iniciar el temporizador para el cambio automático
});