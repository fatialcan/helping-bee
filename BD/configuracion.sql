CREATE TABLE configuracion (
    ID INT AUTO_INCREMENT PRIMARY KEY,
    clave VARCHAR(100) NOT NULL,
    valor int
);

INSERT INTO configuracion (clave, valor) VALUES 
('dia_libre',0);
