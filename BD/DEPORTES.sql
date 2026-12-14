CREATE TABLE Deportes(
    ID_Deporte INT PRIMARY KEY AUTO_INCREMENT,
    Nombre_Deporte VARCHAR(100) NOT NULL,
    Descripcion_Deporte TEXT ,
    Personal_Cargo VARCHAR (100),
    Horario VARCHAR (50),
    Dias_que_ofrece VARCHAR (100),
    NombreTeam VARCHAR (50),
    Olimpico VARCHAR(10)
);


TRUNCATE TABLE Deportes;

INSERT INTO Deportes (Nombre_Deporte, Descripcion_Deporte, Personal_Cargo, Horario, Dias_que_ofrece, NombreTeam, Olimpico) VALUES
('Tiro con Arco', 'Carcaj, Flechas 800 spaining, Tap o protector de dedos, Pechera, Culatines para flechaz', 'Entrenador Ejemplo 1', '17:00 - 20:00', 'Lunes a Sabado', 'Club de arqueros UG','SI'),
('Futbol', 'Camiseta oficial Tacos (Tenis especiales) Rodilleras.', 'Entrenador Ejemplo 2', '12:00 - 13:00','Jueves', 'FuchO UG', 'No');



SELECT 
    Nombre_Deporte,
    NombreTeam,
    Descripcion_Deporte,
    Horario,
    Personal_Cargo,
    Dias_que_ofrece
FROM Deportes;