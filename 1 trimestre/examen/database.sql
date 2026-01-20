DROP DATABASE IF EXISTS monopoly;
CREATE DATABASE monopoly;
USE monopoly;

CREATE TABLE jugadores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    dinero INT NOT NULL
);

INSERT INTO jugadores (nombre, dinero) VALUES
('Ana',   600),
('Luis',  800),
('Marta', 900);

CREATE TABLE propiedades (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    precio INT NOT NULL,
    jugador_id INT NULL,
    FOREIGN KEY (jugador_id) REFERENCES jugadores(id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
);

INSERT INTO propiedades (nombre, precio, jugador_id) VALUES

-- Propiedades de Ana (id jugador = 1)
('Casa Centro',          100, 1),
('Solar Norte',          150, 1),
('Local Urbano',         180, 1),
('Apartamento Azul',     130, 1),
('Garaje Plaza',          90, 1),
('Piso Pequeño',         110, 1),
('Casa Jardín',          160, 1),

-- Propiedades de Luis (id jugador = 2)
('Terreno Sur',          120, 2),
('Local Este',           200, 2),
('Garaje 14',             95, 2),
('Nave Industrial',      250, 2),
('Parcela Río',          140, 2),
('Piso Moderno',         190, 2),
('Chalet Montaña',       220, 2),

-- Propiedades de Marta (id jugador = 3)
('Parcela Oeste',        300, 3),
('Edificio Azul',        260, 3),
('Ático Central',        280, 3),
('Villa del Sol',        320, 3),

-- Sin dueño
('Parcela Libre',         90, NULL),
('Terreno Abandonado',   110, NULL);
