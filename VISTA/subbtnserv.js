
document.addEventListener("DOMContentLoaded", () => {
    const btnPrincipal = document.getElementById("btnVerServicios");
    const contenedor = btnPrincipal.parentNode;

    btnPrincipal.addEventListener("click", () => {
        let subMenu = document.getElementById("subMenuServicios");

        if (!subMenu) {
            // Crea el submenu si no existe
            subMenu = document.createElement("div");
            subMenu.id = "subMenuServicios";
            subMenu.style.marginTop = "10px";
            subMenu.style.display = "flex";
            subMenu.style.flexDirection = "column";
            subMenu.style.gap = "10px";

            // Boton para ir a servicios.html 
            const btnPrincipalRuta = document.createElement("button");
            btnPrincipalRuta.className = "btn-servicio";
            btnPrincipalRuta.textContent = "Todos los Servicios Universitarios";
            btnPrincipalRuta.addEventListener("click", () => {
                window.location.href = "servicios.html";
            });

            // Boton para ir a planta baja
            const btnPlantaBaja = document.createElement("button");
            btnPlantaBaja.className = "btn-servicio";
            btnPlantaBaja.textContent = "Servicios Planta Baja";
            btnPlantaBaja.addEventListener("click", () => {
                window.location.href = "servicios_planta_baja.html";
            });

            // Boton para ir a servicios disponibles
            const btnserviciosdisponibles = document.createElement("button");
            btnserviciosdisponibles.className = "btn-servicio";
            btnserviciosdisponibles.textContent = "Servicios abiertos ahora";
            btnserviciosdisponibles.addEventListener("click", () => {
                window.location.href = "servicios_disponibles.html";
            });

            subMenu.appendChild(btnPrincipalRuta);
            subMenu.appendChild(btnPlantaBaja);
            subMenu.appendChild(btnserviciosdisponibles);
            contenedor.appendChild(subMenu);
        } else {
            // Si ya existe, alternar visibilidad
            if (subMenu.style.display === "none") {
                subMenu.style.display = "flex"; // mostrar
            } else {
                subMenu.style.display = "none"; // ocultar
            }
        }
    });
});
