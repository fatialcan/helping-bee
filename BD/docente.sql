CREATE TABLE Docente (
    ID_Docente INT AUTO_INCREMENT PRIMARY KEY,
    Nombre VARCHAR(100),
    Correo_institucional VARCHAR(100),
    Extension_ INT,
    Nombramiento VARCHAR(10),
    ID_Cubiculo INT,
    FOREIGN KEY (ID_Cubiculo) REFERENCES Cubiculo(ID_Cubiculo)
        ON UPDATE CASCADE ON DELETE SET NULL
);
 
ALTER TABLE Docente ADD COLUMN Interes_Investigacion VARCHAR(300);
 
UPDATE Docente SET Interes_Investigacion = 'Investigación en Robótica y Automatización' WHERE Nombre = 'Docente Ejemplo 1';
UPDATE Docente SET Interes_Investigacion = 'Sistemas Embebidos y Electrónica' WHERE Nombre = 'Docente Ejemplo 6';
UPDATE Docente SET Interes_Investigacion = 'Inteligencia Artificial y Aprendizaje Automático' WHERE Nombre = 'Docente Ejemplo 7';
UPDATE Docente SET Interes_Investigacion = 'Computación de Alto Rendimiento y Simulación' WHERE Nombre = 'Docente Ejemplo 8';
UPDATE Docente SET Interes_Investigacion = 'Seguridad Informática y Redes' WHERE Nombre = 'Docente Ejemplo 10';
UPDATE Docente SET Interes_Investigacion = 'Ingeniería de Software y Algoritmos' WHERE Nombre = 'Docente Ejemplo 11';
UPDATE Docente SET Interes_Investigacion = 'Ciencias de Datos y Estadística' WHERE Nombre = 'Docente Ejemplo 12';
UPDATE Docente SET Interes_Investigacion = 'Robótica Educativa y Control' WHERE Nombre = 'Docente Ejemplo 13';
UPDATE Docente SET Interes_Investigacion = 'Sistemas Inteligentes y Automatización' WHERE Nombre = 'Docente Ejemplo 14';
 
 
SELECT
    d.Nombre,
    d.Interes_Investigacion,
    c.no_Cubiculo,
    c.Nivel_Ubicacion
FROM Docente d
JOIN Cubiculo c ON d.ID_Cubiculo = c.ID_Cubiculo
WHERE LOWER(TRIM(c.Nivel_Ubicacion)) = '2do nivel';