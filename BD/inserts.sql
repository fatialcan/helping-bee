USE universidad;

INSERT INTO Docente (Nombre, Correo_institucional, Extension_, Nombramiento, ID_Cubiculo) 
VALUES 
('Docente Ejemplo 1', 'docente1@ejemplo.com', 1718, 'PTC', 1),
('Docente Ejemplo 2', 'docente2@ejemplo.com', NULL, 'PTP', 17),
('Docente Ejemplo 3', 'docente3@ejemplo.com', 1702, 'PTP', 18),
('Docente Ejemplo 4', 'docente4@ejemplo.com', 1736, 'PTC', 21),
('Docente Ejemplo 5', 'docente5@ejemplo.com', 1729, 'PTC', 16),
('Docente Ejemplo 6', 'docente6@ejemplo.com', 1716, 'PTC', 2),
('Docente Ejemplo 7', 'docente7@ejemplo.com', 1727, 'PTC', 11),
('Docente Ejemplo 8', 'docente8@ejemplo.com', 1724, 'PTC', 7),
('Docente Ejemplo 9', 'docente9@ejemplo.com', 1746, 'PTC', 13),
('Docente Ejemplo 10', 'docente10@ejemplo.com', 1756, 'PTC', 8),
('Docente Ejemplo 11', 'docente11@ejemplo.com', 1723, 'PTC', 3),
('Docente Ejemplo 12', 'docente12@ejemplo.com', 1721, 'PTC', 5),
('Docente Ejemplo 13', 'docente13@ejemplo.com', 1728, 'PTC', 9),
('Docente Ejemplo 14', 'docente14@ejemplo.com', 1737, 'PTC', 6),
('Docente Ejemplo 15', 'docente15@ejemplo.com', 1750, 'PTC', 14),
('Docente Ejemplo 16', 'docente16@ejemplo.com', NULL, 'PTC', 17);


INSERT INTO Docente (Nombre, Correo_institucional, Extension_, Nombramiento, ID_Cubiculo) 
VALUES 
('Docente Ejemplo 17', 'docente17@ejemplo.com', NULL, 'PTP', 17),
('Docente Ejemplo 18', 'docente18@ejemplo.com', NULL, 'PTP', 17),
('Docente Ejemplo 19', 'docente19@ejemplo.com', NULL, 'PTP', 19),
('Docente Ejemplo 20', 'docente20@ejemplo.com', NULL, 'PTP', 17),
('Docente Ejemplo 21', 'docente21@ejemplo.com', NULL, 'PTP', 17),
('Docente Ejemplo 22', 'docente22@ejemplo.com', NULL, 'PTP', 17),
('Docente Ejemplo 23', 'docente23@ejemplo.com', NULL, 'PTP', 17),
('Docente Ejemplo 24', 'docente24@ejemplo.com', NULL, 'PTP', 17),
('Docente Ejemplo 25', 'docente25@ejemplo.com', NULL, 'PTP', 14);

-- AUTO

INSERT INTO Docente (Nombre, Correo_institucional, Extension_, Nombramiento, ID_Cubiculo ) 
VALUES 
('Docente Ejemplo 26', 'docente26@ejemplo.com', NULL, 'PTP', 19);
-- inserts para servicios

INSERT INTO Docente (Nombre, Correo_institucional, Extension_, Nombramiento, ID_Cubiculo ) 
VALUES 
('Docente Ejemplo 27', 'docente27@ejemplo.com', NULL, '---', 22),
('Docente Ejemplo 28', 'docente28@ejemplo.com', NULL, '---', 18),
('Docente Ejemplo 29', 'docente29@ejemplo.com', NULL, '---', 17),
('Docente Ejemplo 30', 'docente30@ejemplo.com', NULL, '---', 17),
('Docente Ejemplo 31', 'docente31@ejemplo.com', NULL, '---', 17),
('Docente Ejemplo 32', 'docente32@ejemplo.com', NULL, '---', 17),
('Docente Ejemplo 33', 'docente33@ejemplo.com', NULL, '---', 17),
('Docente Ejemplo 34', 'docente34@ejemplo.com', NULL, '---', 23),
('Docente Ejemplo 35', 'docente35@ejemplo.com', NULL, '---', 17),
('Docente Ejemplo 36', 'docente36@ejemplo.com', NULL, '---', 17),
('Docente Ejemplo 37', 'docente37@ejemplo.com', NULL, '---', 18),
('Docente Ejemplo 38', 'docente38@ejemplo.com', NULL, '---', 17);

INSERT INTO Responsable (Nombre)
VALUES 
('Responsable Ejemplo 1'),
('Responsable Ejemplo 2'),
('Responsable Ejemplo 3'),
('Responsable Ejemplo 4'),
('Responsable Ejemplo 5'),
('Responsable Ejemplo 6'),
('Responsable Ejemplo 7'),
('Responsable Ejemplo 8'),
('Responsable Ejemplo 9'),
('No disponible'); 	

INSERT INTO Periodo (Descripcion_Periodo)
Values ('Agosto - Diciembre 2025');

INSERT INTO Servicio_universitario (Nombre_Servicio, Correo_Servicio, Horario, Nivel_Ubicacion, ID_Responsable_Actual)
VALUES 
('Biblioteca', 'biblioteca_yuriria@ugto.mx', '8:00a.m - 6:00p.m', '1er Nivel', 8),
('Centro de Cómputo', 'No disponible', '8:00a.m - 4:00p.m', '2do Nivel', 1),
('CAADI', 'No disponible', '8:00a.m - 3:00p.m', '2do Nivel', 9),
('Servicios Escolares', 'cae.cis@ugto.mx', '8:00a.m - 3:00p.m', '1er Nivel', 6),
('Orientación Psicológica', 'psicologiadem@ugto.mx', '8:00a.m - 4:00p.m', '2do Nivel', 5),
('Activación Física', 'No disponible', '8:00a.m - 4:00p.m', '1er Nivel', 7),
('Enfermería', 'enf_dem@ugto.mx', '8:00a.m - 4:00p.m', '1er Nivel', 3),
('Nutrición', 'nutricion.dem@ugto.mx', '8:00a.m - 4:00p.m', '1er Nivel',10 ),
('Lab. Electronica', 'No disponible', '8:00a.m - 4:00p.m', '3er Nivel', 2);

INSERT INTO Programa_academico (Nombre_Programa) VALUES
('Licenciatura en Enseñanza del Inglés'),
('Licenciatura en Gestión Empresarial'),
('Licenciatura en Ingeniería en Automátizacion Industrial'),
('Licenciatura en Ingeniería en Sistemas Computacionales');

INSERT INTO Coordinador (Carrera, Nombre, Correo_institucional, Extension_, Nombramiento, ID_Cubiculo)
VALUES      
('Ingenieria En Sistemas Computacionales','Coordinador Ejemplo 1', 'coordinador1@ejemplo.com', 1746, 'PTC', 13),
('Enseñanza Del Inglés','Coordinador Ejemplo 2', 'coordinador2@ejemplo.com', NULL, 'PTP', 14),
('Automatización Industrial','Coordinador Ejemplo 3', 'coordinador3@ejemplo.com', 1716, 'PTC', 2),
('Gestión Empresarial','Coordinador Ejemplo 4', 'coordinador4@ejemplo.com', 1750, 'PTC', 14);


USE universidad;

INSERT INTO Docente_Programa (ID_Docente, ID_Programa, ID_Periodo) VALUES
('17','1','1'),
('18','1','1'),
('19','1','1'),
('20','1','1'),
('21','1','1'),
('22','1','1'),
('23','1','1'),
('24','1','1'),
('25','1','1'),
('1','3','1'),
('15','3','1'),
('26','3','1'),
('6','3','1'),
('23','3','1'),
('1','4','1'),
('2','4','1'),
('3','4','1'),
('4','4','1'),
('5','4','1'),
('6','4','1'),
('7','4','1'),
('8','4','1'),
('9','4','1'),
('10','4','1'),
('11','4','1'),
('12','4','1'),
('13','4','1'),
('14','4','1'),
('15','4','1'),
('16','4','1'),
('27','2','1'),
('28','2','1'),
('29','2','1'),
('30','2','1'),
('31','2','1'),
('32','2','1'),
('33','2','1'),
('34','2','1'),
('21','2','1'),
('15','2','1'),
('26','2','1'),
('35','2','1'),
('23','2','1'),
('24','2','1'),
('36','2','1'),
('37','2','1'),
('38','2','1');

INSERT INTO Servicio_Responsable (ID_Servicio, ID_Responsable, ID_Periodo) VALUES
('1','8','1'),
('2','1','1'),
('3','9','1'),
('4','6','1'),
('5','5','1'),
('6','7','1'),
('7','3','1'),
('8','10','1'),
('9','2','1');



use universidad;

-- DATOS PARA POBRAR EL CAMPO DESCRIPCION Y REQUISITOS
-- 1.  Biblioteca (1er Nivel)
UPDATE Servicio_universitario
SET
    Descripcion = 'Espacio diseñado para el estudio y la investigación. Ofrece acceso a libros, revistas y salas de estudio individuales y grupales.',
    Requisitos = 'Presentar credencial de estudiante o identificación oficial para el préstamo de materiales. Mantener el silencio y el orden en las salas de lectura.'
WHERE Nombre_Servicio = 'Biblioteca';

-- 2. Centro de Cómputo (2do Nivel)
UPDATE Servicio_universitario
SET
    Descripcion = 'Acceso a equipos de cómputo para realizar tareas académicas, proyectos y prácticas.',
    Requisitos = 'Presentar la credencial. Reservar el equipo con antelación si es necesario. No consumir alimentos ni bebidas en el área.'
WHERE Nombre_Servicio = 'Centro de Cómputo';

-- 3.  CAADI (2do Nivel)
UPDATE Servicio_universitario
SET
    Descripcion = 'Centro de Autoacceso para el Aprendizaje de Idiomas. Ofrece recursos y apoyo para practicar y mejorar habilidades en diversos idiomas (principalmente inglés).',
    Requisitos = 'Estar inscrito en un programa UG. Registrar entrada y salida. Traer audífonos personales para el uso de equipos multimedia.'
WHERE Nombre_Servicio = 'CAADI';

-- 4. Servicios Escolares (1er Nivel)
UPDATE Servicio_universitario
SET
    Descripcion = 'Atención a trámites administrativos relacionados con inscripciones, bajas, historial académico, becas y expedición de documentos oficiales.',
    Requisitos = 'Llenar formato de solicitud. Presentar identificación y documentos necesarios para el trámite (ej. kárdex). Consultar horarios específicos de atención a alumnos.'
WHERE Nombre_Servicio = 'Servicios Escolares';

-- 5. Orientación Psicológica (2do Nivel)
UPDATE Servicio_universitario
SET
    Descripcion = 'Brinda apoyo emocional y psicológico a la comunidad universitaria para manejar el estrés, ansiedad, problemas académicos y personales.',
    Requisitos = 'Agendar cita previa. Ser estudiante activo de la sede. Toda la información es confidencial.'
WHERE Nombre_Servicio = 'Orientación Psicológica';

-- 6. Activación Física (1er Nivel)
UPDATE Servicio_universitario
SET
    Descripcion = 'Promueve la salud y el bienestar a través de rutinas de ejercicio, clases grupales y eventos deportivos dentro de la institución.',
    Requisitos = 'Presentar certificado médico (una vez al año). Usar ropa y calzado deportivo adecuado. Inscribirse en las actividades de interés.'
WHERE Nombre_Servicio = 'Activación Física';

-- 7. Enfermería (1er Nivel)
UPDATE Servicio_universitario
SET
    Descripcion = 'Proporciona primeros auxilios, toma de signos vitales, y orientación médica básica a la comunidad universitaria.',
    Requisitos = 'Presentar credencial. Llenar hoja de registro de atención. En caso de emergencia, reportar de inmediato al personal.'
WHERE Nombre_Servicio = 'Enfermería';

-- 8. Nutrición (1er Nivel)
UPDATE Servicio_universitario
SET
    Descripcion = 'Ofrece consultas de nutrición personalizadas, planes alimenticios y asesoría para mejorar los hábitos dietéticos.',
    Requisitos = 'Agendar cita previa. Llenar el historial clínico-nutricional. Asistir a las citas de seguimiento.'
WHERE Nombre_Servicio = 'Nutrición';

-- 9. Lab. Electrónica (3er Nivel)
UPDATE Servicio_universitario
SET
    Descripcion = 'Laboratorio equipado para realizar prácticas de electrónica, robótica y desarrollo de prototipos electrónicos.',
    Requisitos = 'Estar inscrito en las asignaturas de ingeniería correspondientes. Usar equipo de protección personal. Solicitar materiales e insumos al responsable.'
WHERE Nombre_Servicio = 'Lab. Electronica';