CREATE TABLE Docente_Programa (
    ID_Docente INT,
    ID_Programa INT,
    ID_Periodo INT,
    PRIMARY KEY (ID_Docente, ID_Programa, ID_Periodo),
    FOREIGN KEY (ID_Docente) REFERENCES Docente(ID_Docente)
        ON UPDATE CASCADE ON DELETE CASCADE,
    FOREIGN KEY (ID_Programa) REFERENCES Programa_academico(ID_Programa)
        ON UPDATE CASCADE ON DELETE CASCADE,
    FOREIGN KEY (ID_Periodo) REFERENCES Periodo(ID_Periodo)
        ON UPDATE CASCADE ON DELETE CASCADE
);