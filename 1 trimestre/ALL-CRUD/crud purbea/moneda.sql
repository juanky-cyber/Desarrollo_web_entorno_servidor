CREATE DATABASE moneda;

USE moneda;

create table monedas (
    id INT PRIMARY KEY NOT NULL AUTO_INCREMENT,
    valor INT,
    pais VARCHAR(20) UNIQUE
);