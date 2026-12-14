<?php require_once __DIR__ . '/../php/MIDDLEWARE/verificar_auth.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Servicios (CRUD)</title>
  <link rel="stylesheet" href="../css/stylesTipoServ.css" />
</head>
<body>

<section id="Servicios">
    <h2>Servicios</h2>

    <button onclick="cambiarEstado('dia_libre')">Día libre</button>
    <button onclick="cambiarEstado('dia_clases')">Día de clases</button>

    <script>
    function cambiarEstado(accion) {
        fetch('../PHP/CRUD_SERVICIOS/interruptor.php?accion=' + accion)
            .then(r => r.text())
            .then(t => alert(t));
    }
    </script>

    <div id="contenedor-tabla">
        <div class="cargando" id="cargando">Cargando servicios...</div>
        <div id="lista-servicios"></div>
    </div>
</section>

<button class="btn-volver" onclick="window.location.href='panel_admin.php'">Volver</button>

<script>

const SERVICIOS = [
  { id: 1, nombre: 'Biblioteca' },
  { id: 2, nombre: 'Centro de Cómputo' },
  { id: 3, nombre: 'CAADI' },
  { id: 4, nombre: 'Servicios Escolares' },
  { id: 5, nombre: 'Orientación Psicológica' },
  { id: 6, nombre: 'Activación Física' },
  { id: 7, nombre: 'Enfermería' },
  { id: 8, nombre: 'Nutrición' },
  { id: 9, nombre: 'Lab. Electronica' }
];

const API_GET_SERVICIO = '../php/CRUD_SERVICIOS/get_servicio.php';
const API_GET_RESPONSABLES = '../php/CRUD_SERVICIOS/get_responsables.php';
const API_UPDATE = '../php/CRUD_SERVICIOS/update_servicio.php';

let responsables = [];

const contenedor = document.getElementById('lista-servicios');
const cargandoDiv = document.getElementById('cargando');

document.addEventListener('DOMContentLoaded', async () => {
  try {
    const resp = await fetch(API_GET_RESPONSABLES);
    if (!resp.ok) throw new Error('No se pudo cargar la lista de responsables');
    responsables = await resp.json();

    SERVICIOS.forEach(s => {
      contenedor.insertAdjacentHTML('beforeend', tarjetaServicioHTML(s.id, s.nombre));
    });

    await Promise.all(SERVICIOS.map(s => cargarYllenarServicio(s.id)));

    cargandoDiv.style.display = 'none';
  } catch (err) {
    console.error(err);
    cargandoDiv.textContent = 'Error al cargar la página: ' + err.message;
  }
});

function tarjetaServicioHTML(id, nombre) {
  return `
    <div class="servicio-card" data-id="${id}" style="margin-bottom:18px;">
      <h3 style="margin-bottom:12px;">${nombre}</h3>

      <form id="form-servicio-${id}" class="form-servicio">
        <label>Correo</label>
        <input type="email" id="correo-servicio-${id}" placeholder="correo@ejemplo.com" />

        <label>Horario</label>
        <input type="text" id="horario-servicio-${id}" placeholder="Ej. Lun-Vie 8:00 - 16:00" />

        <label>Hora Inicio</label>
        <input type="time" id="hora-inicio-${id}" />

        <label>Hora Fin</label>
        <input type="time" id="hora-fin-${id}" />

        <label>Nivel de Ubicación</label>
        <input type="text" id="nivel-servicio-${id}" placeholder="Ej. Planta baja - Edificio A" />

        <label>Responsable (buscar por nombre)</label>
        <input list="lista-resp-${id}" id="responsable-nombre-${id}" placeholder="Escribe o selecciona nombre" autocomplete="off" />
        <datalist id="lista-resp-${id}"></datalist>
        <input type="hidden" id="responsable-id-${id}" />

        <div style="margin-top:8px;">
          <button type="submit" class="btn-mapa">Guardar cambios</button>
        </div>
      </form>

      <div class="cargando" id="status-${id}" style="display:none; margin-top:10px;"></div>
      <hr style="margin-top:16px;">
    </div>
  `;
}

async function cargarYllenarServicio(idServicio) {
  const statusDiv = document.getElementById(`status-${idServicio}`);

  try {
    statusDiv.style.display = 'block';
    statusDiv.textContent = 'Cargando datos...';

    const resp = await fetch(`${API_GET_SERVICIO}?id=${encodeURIComponent(idServicio)}`);
    if (!resp.ok) throw new Error('Error HTTP ' + resp.status);

    const data = await resp.json();

    document.getElementById(`correo-servicio-${idServicio}`).value = data.Correo_Servicio ?? "";
    document.getElementById(`horario-servicio-${idServicio}`).value = data.Horario ?? "";
    document.getElementById(`nivel-servicio-${idServicio}`).value = data.Nivel_Ubicacion ?? "";

    document.getElementById(`hora-inicio-${idServicio}`).value = data.Hora_Inicio ?? "";
    document.getElementById(`hora-fin-${idServicio}`).value = data.Hora_Fin ?? "";

    document.getElementById(`responsable-nombre-${idServicio}`).value = data.Nombre_responsable ?? "";
    document.getElementById(`responsable-id-${idServicio}`).value = data.ID_Responsable_Actual ?? "";

    const datalist = document.getElementById(`lista-resp-${idServicio}`);
    datalist.innerHTML = '';
    responsables.forEach(r => {
      const opt = document.createElement('option');
      opt.value = r.Nombre_responsable;
      datalist.appendChild(opt);
    });

    statusDiv.style.display = 'none';

  } catch (err) {
    console.error('Servicio', idServicio, err);
    statusDiv.textContent = 'Error: ' + err.message;
  }

  document.getElementById(`form-servicio-${idServicio}`).addEventListener('submit', async (e) => {
    e.preventDefault();
    await guardarServicio(idServicio);
  });

  document.getElementById(`responsable-nombre-${idServicio}`).addEventListener('input', () => {
    const name = document.getElementById(`responsable-nombre-${idServicio}`).value.trim();
    const match = responsables.find(r => r.Nombre_responsable.toLowerCase() === name.toLowerCase());
    document.getElementById(`responsable-id-${idServicio}`).value = match ? match.ID_Responsable : '';
  });
}

async function guardarServicio(idServicio) {
  const statusDiv = document.getElementById(`status-${idServicio}`);
  statusDiv.style.display = 'block';
  statusDiv.textContent = 'Guardando cambios...';

  try {
    const formData = new FormData();
    formData.append('ID_Servicio', idServicio);
    formData.append('Correo_Servicio', document.getElementById(`correo-servicio-${idServicio}`).value.trim());
    formData.append('Horario', document.getElementById(`horario-servicio-${idServicio}`).value.trim());
    formData.append('Nivel_Ubicacion', document.getElementById(`nivel-servicio-${idServicio}`).value.trim());

    formData.append('Hora_Inicio', document.getElementById(`hora-inicio-${idServicio}`).value);
    formData.append('Hora_Fin', document.getElementById(`hora-fin-${idServicio}`).value);

    const nombreResp = document.getElementById(`responsable-nombre-${idServicio}`).value.trim();
    if (nombreResp) formData.append('Nombre_Responsable', nombreResp);

    const res = await fetch(API_UPDATE, { method: 'POST', body: formData });

    if (!res.ok) {
      const txt = await res.text();
      throw new Error('Error HTTP ' + res.status + ' — ' + txt);
    }

    const json = await res.json();
    if (json.status === 'ok' || json.status === 'success') {
      statusDiv.textContent = 'Cambios guardados correctamente.';
      setTimeout(() => statusDiv.style.display = 'none', 1500);
    } else {
      throw new Error(json.error || 'Respuesta inesperada del servidor');
    }

  } catch (err) {
    console.error(err);
    statusDiv.textContent = 'Error al guardar: ' + err.message;
  }
}

</script>

</body>
</html>