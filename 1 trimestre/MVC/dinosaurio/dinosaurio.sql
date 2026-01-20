create database dinosaurio;

use dinosaurio;


create table dinosaurio(
    id int primary key not null auto_increment,
    nombre varchar(20) NOT NULL,
    patas int,
    tipo varchar(30) NOT NULL
);