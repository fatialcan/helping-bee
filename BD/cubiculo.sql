CREATE TABLE Cubiculo (
    ID_Cubiculo INT AUTO_INCREMENT PRIMARY KEY,
    no_Cubiculo Varchar (20),
    Nivel_Ubicacion VARCHAR(50)
);
use universidad;
-- CUBICULOS
INSERT INTO Cubiculo (no_Cubiculo, Nivel_Ubicacion) VALUES 
('204','2do Nivel'),
('202','2do Nivel'),
('217','2do Nivel'),
('205','2do Nivel'),
('208','2do Nivel'),
('207','2do Nivel'),
('206','2do Nivel'),
('216','2do Nivel'),
('212','2do Nivel'),
('211','2do Nivel'),
('215','2do Nivel'),
('204','2do Nivel'),
('305','3er Nivel'),
('301','3er Nivel'),
('302','3er Nivel'),
('214', '2do piso'),
('No inexistente','-'),
('No disponible', '-'),
('Sala de académicos','3er Nivel'),
('CAADI', '2do Nivel'),
('Dirección', '1er nivel'),
('304', '3er nivel'),
('309', '3er nivel');

