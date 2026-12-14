document.addEventListener("DOMContentLoaded", () => {
    const btnPrincipal = document.getElementById("btnVerDocentes");
    const contenedor = btnPrincipal.parentNode;

    btnPrincipal.addEventListener("click", () => {
        let subMenu = document.getElementById("subMenuDocentes");

        if (!subMenu) {
            // Crea el submenu si no existe
            subMenu = document.createElement("div");
            subMenu.id = "subMenuDocentes";
            subMenu.style.marginTop = "10px";
            subMenu.style.display = "flex";
            subMenu.style.flexDirection = "column";
            subMenu.style.gap = "10px";

            // Botón 1: Todos los docentes
            const btnTodos = document.createElement("button");
            btnTodos.className = "btn-servicio";
            btnTodos.textContent = "Ver todos los docentes";
            btnTodos.addEventListener("click", () => {
                window.location.href = "ListadoDocentes.html";
            });

            // Botón 2: Docentes segunda planta
            const btnSegunda = document.createElement("button");
            btnSegunda.className = "btn-servicio";
            btnSegunda.textContent = "Docentes con área de interés en segunda planta";
            btnSegunda.addEventListener("click", () => {
                window.location.href = "doc_segunda_planta.html";
            });

            // Botón 3: Docentes tercera planta
            const btnTercera = document.createElement("button");
            btnTercera.className = "btn-servicio";
            btnTercera.textContent = "Docentes con área de interés en tercera planta";
            btnTercera.addEventListener("click", () => {
                window.location.href = "doc_tercera_planta.html";
            });

            // Agregar al submenu
            subMenu.appendChild(btnTodos);
            subMenu.appendChild(btnSegunda);
            subMenu.appendChild(btnTercera);

            // Insertarlo bajo el botón
            contenedor.appendChild(subMenu);

        } else {
            // Alternar visibilidad si ya existe
            subMenu.style.display = (subMenu.style.display === "none") ? "flex" : "none";
        }
    });
});


