<?php 
require_once __DIR__ . '/../php/MIDDLEWARE/verificar_auth.php';
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Listado de Docentes (CRUD)</title>
  <link rel="stylesheet" href="../css/stylesListaDoc.css" />
</head>
<body>
  <section id="listado-docentes">
    <h2>Listado de Docentes</h2>
    <div
      style="
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
      "
    >
      <input
        type="text"
        id="busqueda"
        placeholder="Buscar docente por nombre..."
        style="padding: 8px; width: 300px; max-width: 100%;"
      />

      <button class="btn-mapa" onclick="window.location.href='Mapa.html'">
        Ir al mapa
      </button>
          
      <button class="btn-mapa" onclick="location.href='Cubiculo.php'">Gestion Cubiculos</button>

      <select id="filtro-carrera" style="padding: 8px; width: 250px;">
        <option value="">Todas las carreras</option>
        </select>

      <button id="btn-nuevo-docente" class="btn-mapa">
        Agregar docente
      </button>
    </div>

    <div
      id="form-docente-wrapper"
      class="form-docente-wrapper"
      style="display: none; margin-bottom: 15px;"
    >
      <h3 id="titulo-form-docente">Nuevo docente</h3>

      <form id="form-docente">
        <input type="hidden" id="docente-id" />

        <div class="campo-form">
          <label for="nombre-docente">Nombre completo:</label>
          <input type="text" id="nombre-docente" required />
        </div>

        <div class="campo-form">
          <label for="correo-docente">Correo institucional:</label>
          <input type="email" id="correo-docente" required />
        </div>

        <div class="campo-form">
          <label for="extension-docente">Extensión:</label>
          <input type="number" id="extension-docente" min="0" />
        </div>

        <div class="campo-form">
          <label for="nombramiento-docente">Nombramiento:</label>
          <input type="text" id="nombramiento-docente" required />
        </div>
        
        <div class="campo-form">
            <label for="interes-docente">Intereses de Investigación:</label>
            <textarea id="interes-docente" rows="2" style="width: 100%; padding: 8px;"></textarea>
        </div>

        <div class="campo-form">
          <label for="cubiculo-docente">ID Cubículo:</label>
          <input type="number" id="cubiculo-docente" min="1" required />
        </div>

        <div class="acciones-form">
          <button type="submit" class="btn-mapa">Guardar</button>
          <button type="button" id="btn-cancelar" class="btn-volver">
            Cancelar
          </button>
        </div>
      </form>
      <hr />
    </div>

    <div id="contenedor-tabla">
      <div class="cargando" id="cargando">Cargando listado de docentes...</div>
      <table
        id="tabla-docentes"
        class="tabla-docentes"
        style="width: 100%; border-collapse: collapse; display: none;"
      >
        <thead>
          <tr>
            <th>Nombre</th>
            <th>Correo Institucional</th>
            <th>Extensión</th>
            <th>Nombramiento</th>
            <th>ID Cubículo</th>
            <th>Intereses de investigación</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody id="tbody-docentes">
        </tbody>
      </table>
    </div>
  </section>

  <button class="btn-volver" onclick="window.location.href='panel_admin.php'">
    Volver
  </button>

  <script>
    const API_URL = "../php/docente.php";

    const inputBusqueda = document.getElementById("busqueda");
    const filtroCarrera = document.getElementById("filtro-carrera");
    const cargandoDiv = document.getElementById("cargando");
    const tablaDocentes = document.getElementById("tabla-docentes");
    const tbodyDocentes = document.getElementById("tbody-docentes");
    const contenedorTabla = document.getElementById("contenedor-tabla");

    const btnNuevoDocente = document.getElementById("btn-nuevo-docente");
    const formWrapper = document.getElementById("form-docente-wrapper");
    const formDocente = document.getElementById("form-docente");
    const btnCancelar = document.getElementById("btn-cancelar");
    const tituloFormDocente = document.getElementById("titulo-form-docente");

    const inputId = document.getElementById("docente-id");
    const inputNombre = document.getElementById("nombre-docente");
    const inputCorreo = document.getElementById("correo-docente");
    const inputExtension = document.getElementById("extension-docente");
    const inputNombramiento = document.getElementById("nombramiento-docente");
    const inputCubiculo = document.getElementById("cubiculo-docente");
    const inputInteres = document.getElementById("interes-docente");

    let docentes = []; 

    document.addEventListener("DOMContentLoaded", () => {
      cargarDocentes();

      inputBusqueda.addEventListener("input", aplicarFiltros);
      filtroCarrera.addEventListener("change", aplicarFiltros);

      btnNuevoDocente.addEventListener("click", () => {
        limpiarFormulario();
        tituloFormDocente.textContent = "Nuevo docente";
        formWrapper.style.display = "block";
        window.scrollTo({ top: 0, behavior: "smooth" });
      });

      btnCancelar.addEventListener("click", () => {
        formWrapper.style.display = "none";
        limpiarFormulario();
      });

      formDocente.addEventListener("submit", guardarDocente);
    });

    async function cargarDocentes() {
      cargandoDiv.style.display = "block";
      cargandoDiv.textContent = "Cargando listado de docentes...";
      tablaDocentes.style.display = "none";

      try {
        const res = await fetch(API_URL, {
          method: "GET",
          headers: {
            "Content-Type": "application/json",
          },
        });

        const rawText = await res.text();
        let data;

        try {
          data = JSON.parse(rawText);
        } catch (e) {
          console.error("Respuesta NO es JSON, devolvió:\n", rawText);
          throw new Error("La API no devolvió JSON válido");
        }

        if (!res.ok) {
          console.error("Error HTTP:", res.status, data);
          throw new Error(data.error || "Error al obtener docentes");
        }

        docentes = Array.isArray(data) ? data : [];
        aplicarFiltros();
      } catch (error) {
        console.error("Error al cargar docentes:", error);
        cargandoDiv.textContent =
          "Error al cargar el listado de docentes: " + error.message;
      }
    }

    function aplicarFiltros() {
      const texto = inputBusqueda.value.toLowerCase().trim();
      const carrera = filtroCarrera.value; 

      const filtrados = docentes.filter((d) => {
        const nombre = (d.Nombre || "").toLowerCase();
        const coincideNombre = nombre.includes(texto);

        const coincideCarrera =
          carrera === "" || carrera === "Sistemas" ? true : true; 

        return coincideNombre && coincideCarrera;
      });

      renderTabla(filtrados);
    }

    function renderTabla(lista) {
      tbodyDocentes.innerHTML = "";

      if (lista.length === 0) {
        cargandoDiv.style.display = "block";
        cargandoDiv.textContent = "No se encontraron docentes.";
        tablaDocentes.style.display = "none";
        return;
      }

      cargandoDiv.style.display = "none";
      tablaDocentes.style.display = "table";

      lista.forEach((d) => {
        const tr = document.createElement("tr");

        const tdNombre = document.createElement("td");
        tdNombre.textContent = d.Nombre || "N/A";
        tr.appendChild(tdNombre);

        const tdCorreo = document.createElement("td");
        tdCorreo.textContent = d.Correo_institucional || "N/A";
        tr.appendChild(tdCorreo);

        const tdExtension = document.createElement("td");
        tdExtension.textContent =
          d.Extension_ !== null && d.Extension_ !== undefined
            ? d.Extension_
            : "N/A";
        tr.appendChild(tdExtension);

        const tdNombramiento = document.createElement("td");
        tdNombramiento.textContent = d.Nombramiento || "N/A";
        tr.appendChild(tdNombramiento);

        const tdCubiculo = document.createElement("td");
        tdCubiculo.textContent =
          d.ID_Cubiculo !== null && d.ID_Cubiculo !== undefined
            ? d.ID_Cubiculo
            : "N/A";
        tr.appendChild(tdCubiculo);

        const tdInteres = document.createElement("td");
        tdInteres.textContent = d.Interes_Investigacion || "N/A";
        tr.appendChild(tdInteres);

        const tdAcciones = document.createElement("td");

const btnEditar = document.createElement("button");
btnEditar.textContent = "Editar";
btnEditar.classList.add("btn-mapa", "btn-accion");
btnEditar.style.marginRight = "5px";
btnEditar.addEventListener("click", () => editarDocente(d));
tdAcciones.appendChild(btnEditar);

const btnEliminar = document.createElement("button");
btnEliminar.textContent = "Eliminar";
btnEliminar.classList.add("btn-volver", "btn-accion");
btnEliminar.addEventListener("click", () => eliminarDocente(d.ID_Docente));
tdAcciones.appendChild(btnEliminar);

        tr.appendChild(tdAcciones);

        tbodyDocentes.appendChild(tr);
      });
    }

    function editarDocente(d) {
      inputId.value = d.ID_Docente;
      inputNombre.value = d.Nombre || "";
      inputCorreo.value = d.Correo_institucional || "";
      inputExtension.value =
        d.Extension_ !== null && d.Extension_ !== undefined ? d.Extension_ : "";
      inputNombramiento.value = d.Nombramiento || "";
      inputCubiculo.value =
        d.ID_Cubiculo !== null && d.ID_Cubiculo !== undefined
          ? d.ID_Cubiculo
          : "";
      
      // CAMBIO: Llenar el campo de Intereses
      inputInteres.value = d.Interes_Investigacion || "";

      tituloFormDocente.textContent = "Editar docente";
      formWrapper.style.display = "block";
      window.scrollTo({ top: 0, behavior: "smooth" });
    }

    function limpiarFormulario() {
      inputId.value = "";
      inputNombre.value = "";
      inputCorreo.value = "";
      inputExtension.value = "";
      inputNombramiento.value = "";
      inputCubiculo.value = "";
      inputInteres.value = "";
    }

    async function guardarDocente(e) {
      e.preventDefault();

      const id = inputId.value;
      const Nombre = inputNombre.value.trim();
      const Correo = inputCorreo.value.trim();
      const Extension = inputExtension.value.trim();
      const Nombramiento = inputNombramiento.value.trim();
      const Cubiculo = inputCubiculo.value.trim();
      const Interes = inputInteres.value.trim();

      if (!Nombre || !Correo || !Nombramiento || !Cubiculo) {
        alert("Nombre, correo, nombramiento y cubículo son obligatorios.");
        return;
      }

      const payload = {
        Nombre: Nombre,
        Correo_institucional: Correo,
        Extension_: Extension ? parseInt(Extension, 10) : 0,
        Nombramiento: Nombramiento,
        ID_Cubiculo: Cubiculo ? parseInt(Cubiculo, 10) : null,
        Interes_Investigacion: Interes
      };

      let url = API_URL;
      let method = "POST";

      if (id) {
        url = API_URL + "?id=" + encodeURIComponent(id);
        method = "PUT";
      }

      try {
        const res = await fetch(url, {
          method: method,
          headers: {
            "Content-Type": "application/json",
          },
          body: JSON.stringify(payload),
        });

        const rawText = await res.text();
        let data;

        try {
          data = JSON.parse(rawText);
        } catch (e) {
          console.error("Respuesta NO JSON al guardar:\n", rawText);
          throw new Error("La API no devolvió JSON válido al guardar");
        }

        if (!res.ok || data.error) {
          throw new Error(data.error || "Error en la operación de guardado");
        }

        alert(data.message || "Operación realizada correctamente.");
        formWrapper.style.display = "none";
        limpiarFormulario();
        cargarDocentes();
      } catch (error) {
        console.error("Error al guardar docente:", error);
        alert("Error al guardar docente: " + error.message);
      }
    }

    async function eliminarDocente(id) {
      if (!confirm("¿Seguro que deseas eliminar este docente?")) return;

      try {
        const res = await fetch(API_URL + "?id=" + encodeURIComponent(id), {
          method: "DELETE",
          headers: {
            "Content-Type": "application/json",
          },
        });

        const rawText = await res.text();
        let data;

        try {
          data = JSON.parse(rawText);
        } catch (e) {
          console.error("Respuesta NO JSON al eliminar:\n", rawText);
          throw new Error("La API no devolvió JSON válido al eliminar");
        }

        if (!res.ok || data.error) {
          throw new Error(data.error || "Error al eliminar docente");
        }

        alert(data.message || "Docente eliminado correctamente.");
        cargarDocentes();
      } catch (error) {
        console.error("Error al eliminar docente: ", error);
        alert("Error al eliminar docente: " + error.message);
      }
    }
  </script>
</body>
</html>
