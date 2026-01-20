CREATE DATABASE cartas;

USE cartas;

create table cartas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL UNIQUE,
    descripcion VARCHAR(255),
    valor INT,
    color VARCHAR(50)
);

-- Para evitar duplicados por nombre (opcional pero recomendado)