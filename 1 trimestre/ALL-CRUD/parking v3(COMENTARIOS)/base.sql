CREATE DATABASE parking_db;

USE parking_db;

CREATE TABLE coches(
    id INT PRIMARY KEY AUTO_INCREMENT,
    matricula VARCHAR(20) NOT NULL UNIQUE,
    modelo VARCHAR(100) NOT NULL,
    velocidad INT NOT NULL DEFAULT 0,
    url_foto VARCHAR(255)
);
CREATE TABLE plazas_parking (
    id INT PRIMARY KEY,
    total_plazas INT NOT NULL,
    plazas_ocupadas INT NOT NULL

);
CREATE TABLE usuarios (
    id INT PRIMARY KEY AUTO_INCREMENT,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL

);

INSERT INTO usuarios (usuario,password) VALUES ("admin",md5("admin123"))