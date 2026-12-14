<?php 
require_once __DIR__ . '/../php/MIDDLEWARE/verificar_auth.php';

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Listado de Coordinadores (CRUD)</title>
    <link rel="stylesheet" href="../css/stylescoordi.css" /> 
</head>
<body>
    <section id="listado-coordinadores">
        <h2>Listado de Coordinadores del DEM</h2>
    <div class="controls-container">
    <input
        type="text"
        id="busqueda"
        placeholder="Buscar coordinador por nombre..."
    />

    <select id="filtro-carrera">
        <option value="">Todas las carreras</option>
        <option value="Ing. Sistemas Computacionales">Ing. Sistemas Computacionales</option>
        <option value="Enseñanza Del Inglés">Enseñanza del Inglés</option>
        <option value="Automatización Industrial">Automatización Industrial</option>
        <option value="Gestión Empresarial">Gestion Empresarial</option>
    </select>

    <button id="btn-nuevo-coordinador" class="btn-agregar">
        Agregar coordinador
    </button>
</div>

        <div
            id="form-coordinador-wrapper"
            class="form-docente-wrapper"
            style="display: none; margin-bottom: 15px;"
        >
            <h3 id="titulo-form-coordinador">Nuevo Coordinador</h3>

            <form id="form-coordinador">
                <input type="hidden" id="coordinador-id" />

                <div class="campo-form">
                    <label for="nombre-coordinador">Nombre completo:</label>
                    <input type="text" id="nombre-coordinador" required />
                </div>
                
                <div class="campo-form">
                    <label for="carrera-coordinador">Carrera a coordinar:</label>
                    <select id="carrera-coordinador" required>
                        <option value="">Seleccione una carrera</option>
                <option value="Ing. Sistemas Computacionales">Ing. Sistemas Computacionales</option>
                <option value="Enseñanza Del Inglés">Enseñanza del Inglés</option>
                 <option value="Automatización Industrial">Automatización Industrial</option>
                  <option value="Gestión Empresarial">Gestión Empresarial</option>
                        </select>
                </div>
                <div class="campo-form">
                    <label for="correo-coordinador">Correo institucional:</label>
                    <input type="email" id="correo-coordinador" required />
                </div>

                <div class="campo-form">
                    <label for="extension-coordinador">Extensión:</label>
                    <input type="number" id="extension-coordinador" min="0" />
                </div>

                <div class="campo-form">
                    <label for="nombramiento-coordinador">Nombramiento:</label>
                    <input type="text" id="nombramiento-coordinador" />
                </div>

                <div class="campo-form">
                    <label for="cubiculo-coordinador">ID Cubículo:</label>
                    <input type="number" id="cubiculo-coordinador" min="1" />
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
            <div class="cargando" id="cargando">Cargando listado de coordinadores...</div>
            <table
                id="tabla-coordinadores"
                class="tabla-docentes"
                style="width: 100%; border-collapse: collapse; display: none;"
            >
                <thead>
                    <!--<tr> filas -->
                    <tr>
                        <th>Nombre</th>
                        <th>Carrera</th> 
                        <th>Correo Institucional</th>
                        <th>Extensión</th>
                        <th>Nombramiento</th>
                        <th>ID Cubículo</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="tbody-coordinadores">
                </tbody>
            </table>
        </div>
    </section>

    <button class="btn-volver" onclick="window.location.href='panel_admin.php'">
        Volver
    </button>

    <script>
        // 🚨 CAMBIO CRUCIAL: Apuntar al nuevo endpoint
        const API_URL = "../php/EndCoordinador.php"; 

        const inputBusqueda = document.getElementById("busqueda");
        const filtroCarrera = document.getElementById("filtro-carrera");
        const cargandoDiv = document.getElementById("cargando");
        const tablaCoordinadores = document.getElementById("tabla-coordinadores");
        const tbodyCoordinadores = document.getElementById("tbody-coordinadores");
        
        const btnNuevoCoordinador = document.getElementById("btn-nuevo-coordinador");
        const formWrapper = document.getElementById("form-coordinador-wrapper");
        const formCoordinador = document.getElementById("form-coordinador");
        const btnCancelar = document.getElementById("btn-cancelar");
        const tituloFormCoordinador = document.getElementById("titulo-form-coordinador");

        const inputId = document.getElementById("coordinador-id");
        const inputNombre = document.getElementById("nombre-coordinador");
        const inputCarrera = document.getElementById("carrera-coordinador"); 
        const inputCorreo = document.getElementById("correo-coordinador");
        const inputExtension = document.getElementById("extension-coordinador");
        const inputNombramiento = document.getElementById("nombramiento-coordinador");
        const inputCubiculo = document.getElementById("cubiculo-coordinador");

        let coordinadores = []; 

        document.addEventListener("DOMContentLoaded", () => {
            cargarCoordinadores(); 

            inputBusqueda.addEventListener("input", aplicarFiltros);
            filtroCarrera.addEventListener("change", aplicarFiltros);

            btnNuevoCoordinador.addEventListener("click", () => {
                limpiarFormulario();
                tituloFormCoordinador.textContent = "Nuevo coordinador";
                formWrapper.style.display = "block";
                window.scrollTo({ top: 0, behavior: "smooth" });
            });

            btnCancelar.addEventListener("click", () => {
                formWrapper.style.display = "none";
                limpiarFormulario();
            });

            formCoordinador.addEventListener("submit", guardarCoordinador); 
        });

        async function cargarCoordinadores() { 
            cargandoDiv.style.display = "block";
            cargandoDiv.textContent = "Cargando listado de coordinadores...";
            tablaCoordinadores.style.display = "none";

            try {
                const res = await fetch(API_URL, {
                    method: "GET",
                    headers: { "Content-Type": "application/json" },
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
                    throw new Error(data.error || "Error al obtener coordinadores");
                }

                coordinadores = Array.isArray(data) ? data : [];
                aplicarFiltros();
            } catch (error) {
                console.error("Error al cargar coordinadores:", error);
                cargandoDiv.textContent =
                    "Error al cargar el listado de coordinadores: " + error.message;
            }
        }
        
        // funcion de busqueda y filtrado
        function aplicarFiltros() {
            const texto = inputBusqueda.value.toLowerCase().trim();
            const carrera = filtroCarrera.value.toLowerCase(); // Leer filtro carrera
        // La función filter() de JavaScript recorre la lista completa (coordinadores)
            const filtrados = coordinadores.filter((d) => {
                const nombre = (d.Nombre || "").toLowerCase();
                const dCarrera = (d.Carrera || "").toLowerCase(); // Leer carrera del coordinador
        // y solo devuelve los objetos donde el nombre includes(texto) (búsqueda parcial) 
        // Y la carrera tiene una coincidencia exacta (=== carrera).        
                const coincideNombre = nombre.includes(texto);

                const coincideCarrera = carrera === "" || dCarrera === carrera;

                return coincideNombre && coincideCarrera;
            });

            renderTabla(filtrados);
        }
        
        // funcion que toma los datos puros y contruye la interfaz del usuario
        function renderTabla(lista) {
            tbodyCoordinadores.innerHTML = "";

            if (lista.length === 0) {
                cargandoDiv.style.display = "block";
                cargandoDiv.textContent = "No se encontraron coordinadores.";
                tablaCoordinadores.style.display = "none";
                return;
            }

            cargandoDiv.style.display = "none";
            tablaCoordinadores.style.display = "table";

            lista.forEach((d) => {
                const tr = document.createElement("tr");

                const tdNombre = document.createElement("td");
                tdNombre.textContent = d.Nombre || "N/A";
                tr.appendChild(tdNombre);
                
                const tdCarrera = document.createElement("td");
                tdCarrera.textContent = d.Carrera || "N/A";
                tr.appendChild(tdCarrera);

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
                                                     // td -> celdas
                const tdCubiculo = document.createElement("td");
tdCubiculo.textContent =
    d.Cubiculo_Nombre !== null && d.Cubiculo_Nombre !== undefined 
        ? d.Cubiculo_Nombre 
        : d.ID_Cubiculo;    
tr.appendChild(tdCubiculo);

                const tdAcciones = document.createElement("td");

                const btnEditar = document.createElement("button");
                btnEditar.textContent = "Editar";
                btnEditar.classList.add("btn-mapa");
                btnEditar.style.marginRight = "5px";
                btnEditar.addEventListener("click", () => editarCoordinador(d));
                tdAcciones.appendChild(btnEditar);

                const btnEliminar = document.createElement("button");
                btnEliminar.textContent = "Eliminar";
                btnEliminar.classList.add("btn-volver");
                btnEliminar.addEventListener("click", () => eliminarCoordinador(d.ID_Coordinador)); 
                tdAcciones.appendChild(btnEliminar);

                tr.appendChild(tdAcciones);

                tbodyCoordinadores.appendChild(tr);
            });
        }

        // ========== EDITAR (llenar formulario) ==========
        function editarCoordinador(d) { 
            inputId.value = d.ID_Coordinador; 
            inputNombre.value = d.Nombre || "";
            inputCarrera.value = d.Carrera || ""; 
            inputCorreo.value = d.Correo_institucional || "";
            inputExtension.value =
                d.Extension_ !== null && d.Extension_ !== undefined ? d.Extension_ : "";
            inputNombramiento.value = d.Nombramiento || "";
            inputCubiculo.value =
                d.ID_Cubiculo !== null && d.ID_Cubiculo !== undefined
                    ? d.ID_Cubiculo
                    : "";

            tituloFormCoordinador.textContent = "Editar coordinador";
            formWrapper.style.display = "block";
            window.scrollTo({ top: 0, behavior: "smooth" });
        }

        function limpiarFormulario() {
            inputId.value = "";
            inputNombre.value = "";
            inputCarrera.value = ""; 
            inputCorreo.value = "";
            inputExtension.value = "";
            inputNombramiento.value = "";
            inputCubiculo.value = "";
        }
        
        // como sabe esta funcion si debe crear o actualizar?
        async function guardarCoordinador(e) { 
            e.preventDefault();
           
            // el sistema verifica el campo oculto (id)
            const id = inputId.value;
            const Nombre = inputNombre.value.trim();
            const Carrera = inputCarrera.value.trim(); 
            const Correo = inputCorreo.value.trim();
            const Extension = inputExtension.value.trim();
            const Nombramiento = inputNombramiento.value.trim();
            const Cubiculo = inputCubiculo.value.trim();

            if (!Nombre || !Carrera || !Correo) { 
                alert("Nombre, Carrera y correo institucional son obligatorios.");
                return;
            }
            
            // Los datos del formulario se recogen y se empaquetan en el objeto payload
            const payload = {
                Nombre: Nombre,
                Carrera: Carrera, 
                Correo_institucional: Correo,
                Extension_: Extension ? parseInt(Extension, 10) : 0,
                Nombramiento: Nombramiento,
                ID_Cubiculo: Cubiculo ? parseInt(Cubiculo, 10) : null,
            };
            
            // declaracion de variables solamente
            let url = API_URL;
            let method = "POST";
            
            // si tiene un valor, significa que se esta editando un registro existente
            // por lo que el method se establece en PUT(actualizar). Si esta vacio, por defecto es POST(crear)
            if (id) {
                url = API_URL + "?id=" + encodeURIComponent(id);
                method = "PUT";
            }

            try {
                const res = await fetch(url, {
                    method: method,
                    headers: { "Content-Type": "application/json" },
                    // los datos se envian en formato JSON Y se envían de forma asíncrona usando fetch y 
                    // se incluye el body serializado (convertido a JSON) en la petición.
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
                // Después de recibir un código 200 (OK), el formulario se oculta 
                // y la función cargarCoordinadores() se llama de nuevo. 
                // Esto hace que la tabla se re-renderice inmediatamente con los datos actualizados sin recargar la página.
                formWrapper.style.display = "none";
                limpiarFormulario();
                cargarCoordinadores(); 
            } catch (error) {
                console.error("Error al guardar coordinador:", error);
                alert("Error al guardar coordinador: " + error.message);
            }
        }

        async function eliminarCoordinador(id) { 
            if (!confirm("¿Seguro que deseas eliminar este coordinador?")) return;

            try {
                const res = await fetch(API_URL + "?id=" + encodeURIComponent(id), {
                    method: "DELETE",
                    headers: { "Content-Type": "application/json" },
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
                    throw new Error(data.error || "Error al eliminar coordinador");
                }

                alert(data.message || "Coordinador eliminado correctamente.");
                cargarCoordinadores(); 
            } catch (error) {
                console.error("Error al eliminar coordinador: ", error);
                alert("Error al eliminar coordinador: " + error.message);
            }
        }
    </script>
</body>
</html>
