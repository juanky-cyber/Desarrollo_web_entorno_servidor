CREATE DATABASE jugueteria;

USE jugueteria;

CREATE TABLE juguete (

    id int primary key auto_increment,
    nombre varchar(100) NOT NULL UNIQUE,
    categoria varchar(100) NOT NULL,
    cantidad int,
    descripcion varchar(255)

);
CREATE TABLE usuarios (
    id INT PRIMARY KEY AUTO_INCREMENT,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL

);

