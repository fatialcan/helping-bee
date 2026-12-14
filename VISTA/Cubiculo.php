<?php 
require_once __DIR__ . '/../php/MIDDLEWARE/verificar_auth.php';
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Listado de Cubiculos (CRUD)</title>
  <link rel="stylesheet" href="../css/cubiculo.css" />
  
</head>
<body>
  <section id="listado-Cubiculos">
    <h2>Listado de Cubiculos</h2>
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
      <button id="btn-nuevo-Cubiculo" class="btn-mapa">
        Agregar Cubiculo
      </button>
    </div>

    <div
      id="form-Cubiculo-wrapper"
      class="form-Cubiculo-wrapper"
      style="display: none; margin-bottom: 15px;"
    > 
      <h3 id="titulo-form-Cubiculo">Nuevo Cubiculo</h3>

      <form id="form-Cubiculo">
        <input type="hidden" id="Cubiculo-id" />

        <div class="campo-form">
          <label for="nombre-Cubiculo"> Número del cubiculo: </label>
          <input type="text" id="nombre-Cubiculo" required />
        </div>

        <div class="campo-form">
          <label for="Nivel-cubiculo"> Nivel de Ubicación: </label>
          <input type="text" id="Nivel-cubiculo" required />
        </div>

        <div class="acciones-form">
          <button type="submit" class="btn-mapa">Guardar</button>
          <button type="button" id="btn-cancelar" class="btn-volver">
            Cancelar
          </button>
        </div>
      </form>
      <hr/>
    </div>

    <div id="contenedor-tabla">
      <div class="cargando" id="cargando">Cargando listado de cubiculos...</div>
      <table
        id="tabla-Cubiculos"
        class="tabla-Cubiculo"
        style="width: 100%; border-collapse: collapse; display: none;"
      >
        <thead>
          <tr>
            <th>Numero de cubiculo</th>
            <th>Nivel de ubicacion</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody id="tbody-cubiculo">
        </tbody>
      </table>
    </div>
  </section>

  <button class="btn-volver" onclick="window.location.href='panel_admin.php'">
    Volver
  </button>

  <script>
    const API_URL = "../php/EndCubiculo.php";

    const cargandoDiv = document.getElementById("cargando");
    const tablaCubiculo = document.getElementById("tabla-Cubiculos");
    const tbodyCubiculo = document.getElementById("tbody-cubiculo");
    const contenedorTabla = document.getElementById("contenedor-tabla");

    const btnNuevoCubiculo = document.getElementById("btn-nuevo-Cubiculo");
    const formWrapper = document.getElementById("form-Cubiculo-wrapper");
    const formCubiculo = document.getElementById("form-Cubiculo");
    const btnCancelar = document.getElementById("btn-cancelar");
    const tituloFormCubiculo = document.getElementById("titulo-form-Cubiculo");

    const inputId = document.getElementById("Cubiculo-id");
    const inputNumero = document.getElementById("nombre-Cubiculo");
    const inputUbi = document.getElementById("Nivel-cubiculo");

    let cubiculos = []; 

    document.addEventListener("DOMContentLoaded", () => {
      cargarCubiculos();

      btnNuevoCubiculo.addEventListener("click", () => {
        limpiarFormulario();
        tituloFormCubiculo.textContent = "Nuevo Cubiculo";
        formWrapper.style.display = "block";
        window.scrollTo({ top: 0, behavior: "smooth" });
      });

      btnCancelar.addEventListener("click", () => {
        formWrapper.style.display = "none";
        limpiarFormulario();
      });

      formCubiculo.addEventListener("submit", guardarCubiculo);
    });

    async function cargarCubiculos() {
      cargandoDiv.style.display = "block";
      cargandoDiv.textContent = "Cargando listado de Cubículos...";
      tablaCubiculo.style.display = "none";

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
          throw new Error(data.error || "Error al obtener cubículos");
        }

        // CORREGIDO: Procesar datos exitosos
        cubiculos = data;
        renderTabla(cubiculos);

      } catch (error) {
        console.error("Error al cargar cubículos:", error);
        cargandoDiv.textContent = "Error al cargar el listado de cubículos: " + error.message;
      }
    }

    function renderTabla(lista) {
      tbodyCubiculo.innerHTML = "";

      if (lista.length === 0) {
        cargandoDiv.style.display = "block";
        cargandoDiv.textContent = "No se encontraron cubículos.";
        tablaCubiculo.style.display = "none";
        return;
      }

      cargandoDiv.style.display = "none";
      tablaCubiculo.style.display = "table";

      lista.forEach((d) => {
        const tr = document.createElement("tr");

        const tdNumeroCubiculo = document.createElement("td");
        tdNumeroCubiculo.textContent = d.no_Cubiculo || "N/A";
        tr.appendChild(tdNumeroCubiculo);

        const tdUbicacion = document.createElement("td");
        tdUbicacion.textContent = d.Nivel_Ubicacion || "N/A";
        tr.appendChild(tdUbicacion);

        const tdAcciones = document.createElement("td");
        const btnEditar = document.createElement("button");
        btnEditar.textContent = "Editar";
        btnEditar.classList.add("btn-editar");
        btnEditar.style.marginRight = "5px";
        btnEditar.addEventListener("click", () => editarCubiculo(d));
        tdAcciones.appendChild(btnEditar);

        const btnEliminar = document.createElement("button");
        btnEliminar.textContent = "Eliminar";
        btnEliminar.classList.add("btn-eliminar");
        btnEliminar.addEventListener("click", () => eliminarCubiculo(d.ID_Cubiculo));
        tdAcciones.appendChild(btnEliminar);

        tr.appendChild(tdAcciones);
        tbodyCubiculo.appendChild(tr);
      });
    }

    function editarCubiculo(d) {
      inputId.value = d.ID_Cubiculo;
      inputNumero.value = d.no_Cubiculo || "";
      inputUbi.value = d.Nivel_Ubicacion || "";

      tituloFormCubiculo.textContent = "Editar Cubiculo";
      formWrapper.style.display = "block";
      window.scrollTo({ top: 0, behavior: "smooth" });
    }

    function limpiarFormulario() {
      inputId.value = "";
      inputNumero.value = "";
      inputUbi.value = "";
    }

    async function guardarCubiculo(e) {
      e.preventDefault();

      const id = inputId.value;
      const no_cubiculo = inputNumero.value.trim();
      const Nivel_Ubicacion = inputUbi.value.trim();

      if (!no_cubiculo || !Nivel_Ubicacion) {
        alert("Número de cubículo y nivel de ubicación son obligatorios.");
        return;
      }

      const payload = {
        no_Cubiculo: no_Cubiculo,
        Nivel_Ubicacion: Nivel_Ubicacion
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
        cargarCubiculos();
      } catch (error) {
        console.error("Error al guardar cubículo:", error);
        alert("Error al guardar cubículo: " + error.message);
      }
    }

    async function eliminarCubiculo(id) {
      if (!confirm("¿Seguro que deseas eliminar este cubículo?")) return;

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
          throw new Error(data.error || "Error al eliminar cubículo");
        }

        alert(data.message || "Cubículo eliminado correctamente.");
        cargarCubiculos();
      } catch (error) {
        console.error("Error al eliminar cubículo: ", error);
        alert("Error al eliminar cubículo: " + error.message);
      }
    }
  </script>
</body>
</html>