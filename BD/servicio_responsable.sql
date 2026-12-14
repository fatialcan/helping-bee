CREATE TABLE Servicio_Responsable (
    ID_Servicio INT,
    ID_Responsable INT,
    ID_Periodo INT,
    Es_Responsable BOOLEAN DEFAULT FALSE,
    PRIMARY KEY (ID_Servicio, ID_Responsable, ID_Periodo),
    FOREIGN KEY (ID_Servicio) REFERENCES Servicio_universitario(ID_Servicio)
        ON UPDATE CASCADE ON DELETE CASCADE,
    FOREIGN KEY (ID_Responsable) REFERENCES Responsable(ID_Responsable)
        ON UPDATE CASCADE ON DELETE CASCADE,
    FOREIGN KEY (ID_Periodo) REFERENCES Periodo(ID_Periodo)
        ON UPDATE CASCADE ON DELETE CASCADE
);