CREATE TABLE Coordinador (
    ID_Coordinador INT AUTO_INCREMENT PRIMARY KEY,
    Carrera VARCHAR(100),
    Nombre VARCHAR(100),
    Correo_institucional VARCHAR(100),
    Extension_ INT,
    Nombramiento VARCHAR(10),
    ID_Cubiculo INT,
    FOREIGN KEY (ID_Cubiculo) REFERENCES Cubiculo(ID_Cubiculo)
        ON UPDATE CASCADE ON DELETE SET NULL
);

SELECT 
    co.ID_Coordinador,
    co.Carrera,
    co.Nombre,
    co.Correo_institucional,
    co.Extension_,
    co.Nombramiento,
    c.no_Cubiculo AS Cubiculo
FROM Coordinador co
LEFT JOIN Cubiculo c ON co.ID_Cubiculo = c.ID_Cubiculo;