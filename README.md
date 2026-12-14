<div align="center">

# Helping Bee

**Un lugar para encontrar docentes y servicios del DEM.**

![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)

</div>

Sistema de información para estudiantes y personal del Departamento de Estudios Multidisciplinarios (DEM) de la Universidad de Guanajuato, sede Yuriria, desarrollado en la materia de Desarrollo de Software. Centraliza el contacto y la ubicación de docentes y coordinadores, los servicios del DEM con sus horarios, responsables y requisitos, y accesos rápidos a páginas universitarias.

---

## Problema

Muchos estudiantes no sabían cómo comunicarse con sus docentes, dónde encontrarlos o cómo contactarlos, y la información de los servicios universitarios estaba dispersa.

## Qué incluye

- Consulta de docentes con su correo institucional, extensión y cubículo.
- Consulta de coordinadores por programa académico.
- Directorio de servicios del DEM, con descripción, horario, nivel de ubicación, requisitos y responsable.
- Mapa y planos por planta para ubicar docentes y servicios.
- Enlaces rápidos a páginas universitarias.
- Panel de administración con inicio de sesión para gestionar docentes, coordinadores, servicios, cubículos e imágenes.

## Capturas

![Pantalla de inicio de Helping Bee](docs/inicio.png)

## Tecnologías

| Capa | Herramientas |
|---|---|
| Backend | PHP |
| Frontend | HTML, CSS y JavaScript |
| Base de datos | MySQL |
| Dependencias | Composer: `vlucas/phpdotenv`, `firebase/php-jwt` y `cloudinary/cloudinary_php` |
| Imágenes | Cloudinary |
| Despliegue | Railway (el repositorio incluye un `dockerfile` de PHP 8.2) |
| Metodología | Scrum, con sprints de dos semanas |

## Estructura

```
BD/        Scripts SQL: base de datos, tablas y datos de ejemplo
VISTA/     Pantallas del sistema (HTML y PHP)
php/       Endpoints y lógica del servidor (login, CRUD, conexión)
css/       Estilos
js/        Lógica del navegador
img/       Imágenes y planos
```

## Cómo ejecutarlo en local

**Requisitos:** XAMPP (Apache, PHP y MySQL) y Composer.

1. Copiar el proyecto en `C:\xampp\htdocs\helping-bee`.
2. Instalar las dependencias de PHP:

```powershell
composer install
```

3. Crear la base de datos importando los scripts de la carpeta `BD/` en phpMyAdmin. El script `index.sql` crea la base `universidad`, y `inserts.sql` carga datos de ejemplo.
4. Copiar `.env.example` como `.env` y llenar tus propios valores (base de datos, clave JWT y credenciales de Cloudinary).
5. Iniciar Apache y MySQL desde XAMPP y abrir http://localhost/helping-bee/

**Nota:** los docentes, coordinadores y responsables de `BD/inserts.sql` son datos ficticios. Esta copia no incluye datos personales reales ni credenciales.

## Mi contribución

El proyecto se desarrolló en equipo de cuatro integrantes con Scrum, en sprints de dos semanas. Mi participación fue:

- El levantamiento de requisitos, con encuestas y entrevistas.
- El diseño de la base de datos.
- La documentación.
- Algunos CRUD de administración en el backend.
- El diseño de la interfaz (frontend).

## Créditos

Proyecto de equipo desarrollado en la materia de Desarrollo de Software de la Universidad de Guanajuato, DEM Yuriria. Esta es una copia privada de portafolio, sin el historial de commits ni los datos reales del repositorio de la organización.

## Aprendizajes

- Trabajar en equipo con Scrum, repartiendo tareas por sprint.
- Levantar requisitos con encuestas y entrevistas, y llevarlos al diseño de una base de datos relacional.
- Documentar un proyecto de equipo.
