document.addEventListener('DOMContentLoaded', () => {
    
    // Carga del Menú
    fetch('Lisimagenes.html')
        .then(response => {
            if (!response.ok) {
                throw new Error('No se pudo cargar el menú.');
            }
            return response.text(); 
        })
        .then(data => {
            // Se obtiene el contenedor para el menú de cualquier componente 
            // que lo requiera y pues se inserta el HTML con el CSS xd 
            // cuidadito con el DRY
            document.getElementById('menu-placeholder').innerHTML = data;
            
            // Activar Menú
            activateMenu();

            // Resaltar la página actual 
            highlightCurrentPage();
        })
        .catch(error => {
            // Muestra un error en la consola si algo falla
            console.error('Error al cargar el menú:', error);
        });

});

// ABRIR / CERRAR MENÚ LATERAL
function activateMenu() {
    const menuToggle = document.getElementById('menu-toggle');
    const sidebarMenu = document.getElementById('sidebar-menu');
    const sidebarOverlay = document.getElementById('sidebar-overlay');

    if (!menuToggle || !sidebarMenu || !sidebarOverlay) {
        return;
    }

    const closeMenu = () => {
        sidebarMenu.classList.remove('is-open');
        menuToggle.classList.remove('is-open');
        sidebarOverlay.classList.remove('is-active');
    };

    const openMenu = () => {
        sidebarMenu.classList.add('is-open');
        menuToggle.classList.add('is-open');
        sidebarOverlay.classList.add('is-active');
    };

    menuToggle.addEventListener('click', () => {
        if (sidebarMenu.classList.contains('is-open')) {
            closeMenu();
        } else {
            openMenu();
        }
    });

    sidebarOverlay.addEventListener('click', () => {
        closeMenu();
    });
}

function highlightCurrentPage() {
    const currentPage = window.location.pathname.split('/').pop();
    const activePage = currentPage === '' ? 'panel_admin.php' : currentPage;
    const menuLinks = document.querySelectorAll('#sidebar-menu a');

    menuLinks.forEach(link => {
        const linkPage = link.getAttribute('href').split('/').pop();

        if (linkPage === activePage) {
            link.classList.add('active'); 
        }
    });
}