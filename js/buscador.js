
// funcion 1: solo para ver el filtro de carreras, no se encarga del llenado de la tabla docentes! 
function cargarCarreras() {
  // pide la lista de carreras al servidor 
  fetch("../php/obtener_carreras.php")
    .then(res => {
      if (!res.ok) throw new Error("Error al obtener carreras: " + res.status);
      return res.json();
    })
    .then(carreras => {
      const select = document.getElementById("filtro-carrera");
      // Vacía el <select> y coloca la opción por defecto ("Todas las carreras"), 
      // cuyo valor es una cadena vacía ("").
      select.innerHTML = '<option value="">Todas las carreras</option>';
      carreras.forEach(c => {
        const option = document.createElement("option");
        option.value = c.ID_Programa;
        option.textContent = c.Nombre_Programa;
        select.appendChild(option);
      });
    })
    .catch(err => console.error("Error al cargar carreras:", err));
}

// funcion 2. Cargar docentes con buscador y renderizado
// función principal que se ejecuta con cada interacción del usuario 
// y maneja el flujo de filtrado y visualización.
function cargarDocentes() {
  const nombre = document.getElementById("busqueda").value.trim();
  const programa = document.getElementById("filtro-carrera").value;
  
  // dirección base del script PHP que se encargará de consultar la Base de Datos. 
  // El signo de interrogación ? es crucial, ya que marca el inicio de los parámetros que se envían al servidor (los filtros).
  let url = "../php/Sistemas.php?";
  // nombre del parámetro que Sistemas.php PHP leerá con $_GET['nombre'].
  if (nombre) url += `nombre=${encodeURIComponent(nombre)}&`;
  if (programa) url += `programa=${encodeURIComponent(programa)}`;
   
  // envia la url construida con los filtros al backend Sistemas.php
  fetch(url)
    .then(res => {
      if (!res.ok) throw new Error("Error HTTP: " + res.status);
      return res.json();
    })
    // si los datos filtros (docentes) llegaron exitosamente al servidor 
    // docentes se ejecuta dentro de la ultima funcion : .then()
    .then(docentes => {
      const contenedor = document.getElementById("contenedor-tabla");

      if (!docentes || docentes.length === 0) {
        contenedor.innerHTML = "<div class='error'>No hay docentes registrados</div>";
        return;
      }
      // construccion de la tabla encabezados 
      let tablaHTML = `
        <table class="tabla-docentes">
          <thead>
            <tr>
              <th>Nombre</th>
              <th>Correo Institucional</th>
              <th>Extensión</th>
              <th>Nombramiento</th>
              <th>Cubículo</th>
            </tr>
          </thead>
          <tbody>
      `;
      // insercion de filas de datos 
      docentes.forEach(d => {
        tablaHTML += `
    <tr>
           <td>${d.Nombre || "N/A"}</td>
           <td>
                <a href="mailto:${d.Correo_institucional}">
                 ${d.Correo_institucional || 'N/A'}
                </a>
            </td>
            <td>${d.Extension_ || "N/A"}</td>
            <td>${d.Nombramiento || "N/A"}</td>
            <td>${d.Cubiculo || "N/A"}</td>
    </tr>
        `;
      });

      tablaHTML += "</tbody></table>";
      contenedor.innerHTML = tablaHTML;
    })
    .catch(err => {
      document.getElementById("contenedor-tabla").innerHTML =
        `<div class='error'>Error al cargar docentes: ${err.message}</div>`;
    });
}

document.addEventListener("DOMContentLoaded", () => {
  // Llama a la Función 1. Su trabajo es ir al servidor, obtener la lista de carreras 
  // y llenar el menú <select> (id="filtro-carrera").
  cargarCarreras();
  // Llama a la Función 2. Su trabajo es hacer la primera carga de la tabla. Como no hay filtros aplicados todavía, 
  // muestra el listado completo de todos los docentes.
  cargarDocentes();
  
  // Evento: input. Este evento se dispara cada vez que el valor del campo cambia 
  // (es decir, cada vez que el usuario escribe o borra una letra)
  document.getElementById("busqueda").addEventListener("input", cargarDocentes);
  // Evento: change. Este evento se dispara solo cuando el usuario selecciona 
  // una nueva opción del menú (el valor cambia).
  document.getElementById("filtro-carrera").addEventListener("change", cargarDocentes);
});
