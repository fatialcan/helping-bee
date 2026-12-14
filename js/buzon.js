// js/buzon.js

// Selección de elementos
const btnBuzon = document.getElementById('btn-buzon-flotante');
const ventanaBuzon = document.getElementById('buzon-dudas');
const btnCerrarBuzon = document.getElementById('btn-cerrar-buzon');

// Funciones de abrir/cerrar con animación
function abrirBuzon() {
  ventanaBuzon.classList.remove('buzon-cerrado');
  ventanaBuzon.classList.add('buzon-abierto');
}

function cerrarBuzon() {
  ventanaBuzon.classList.remove('buzon-abierto');
  ventanaBuzon.classList.add('buzon-cerrado');
}

// Abrir / cerrar al hacer click
btnBuzon.addEventListener('click', () => {
  if (ventanaBuzon.classList.contains('buzon-abierto')) {
    cerrarBuzon();
  } else {
    abrirBuzon();
  }
});

// Botón X para cerrar
btnCerrarBuzon.addEventListener('click', cerrarBuzon);