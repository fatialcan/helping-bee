CREATE TABLE Servicio_universitario (
    ID_Servicio INT AUTO_INCREMENT PRIMARY KEY,
    Nombre_Servicio VARCHAR(100) NOT NULL,
    Correo_Servicio VARCHAR(100),
    Horario VARCHAR(50),
    Nivel_Ubicacion VARCHAR(50),
    ID_Responsable_Actual INT, 
    FOREIGN KEY (ID_Responsable_Actual) REFERENCES Responsable(ID_Responsable)
);


ALTER TABLE Servicio_universitario
ADD COLUMN Hora_Inicio TIME AFTER Horario;

ALTER TABLE Servicio_universitario
ADD COLUMN Hora_Fin TIME AFTER Hora_Inicio;

UPDATE Servicio_universitario
SET Hora_Inicio = '08:00:00',
    Hora_Fin = '18:00:00'
WHERE ID_Servicio = 1;

UPDATE Servicio_universitario
SET Hora_Inicio = '08:00:00',
    Hora_Fin = '16:00:00'
WHERE ID_Servicio = 2;

UPDATE Servicio_universitario
SET Hora_Inicio = '08:00:00',
    Hora_Fin = '15:00:00'
WHERE ID_Servicio = 3;

UPDATE Servicio_universitario
SET Hora_Inicio = '08:00:00',
    Hora_Fin = '15:00:00'
WHERE ID_Servicio = 4;

UPDATE Servicio_universitario
SET Hora_Inicio = '08:00:00',
    Hora_Fin = '16:00:00'
WHERE ID_Servicio = 5;

UPDATE Servicio_universitario
SET Hora_Inicio = '08:00:00',
    Hora_Fin = '16:00:00'
WHERE ID_Servicio = 6;

UPDATE Servicio_universitario
SET Hora_Inicio = '08:00:00',
    Hora_Fin = '16:00:00'
WHERE ID_Servicio = 7;

UPDATE Servicio_universitario
SET Hora_Inicio = '08:00:00',
    Hora_Fin = '16:00:00'
WHERE ID_Servicio = 8;

UPDATE Servicio_universitario
SET Hora_Inicio = '08:00:00',
    Hora_Fin = '16:00:00'
WHERE ID_Servicio = 9;


SELECT 
            su.ID_Servicio,
            su.Nombre_Servicio,
            su.Nivel_Ubicacion,
            su.Hora_Inicio,
            su.Hora_Fin,
            su.Horario,
            CONCAT(r.Nombre) AS Responsable
        FROM Servicio_universitario su
        LEFT JOIN Responsable r 
            ON su.ID_Responsable_Actual = r.ID_Responsable
        WHERE su.Hora_Inicio <= ?
        AND su.Hora_Fin >= ?
        AND DAYOFWEEK(NOW()) <> 1
        ORDER BY su.Nivel_Ubicacion ASC;


        