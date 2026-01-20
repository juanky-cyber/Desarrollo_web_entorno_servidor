create database onepiece;

use onepiece;


create table personas(
    id int primary key not null auto_increment,
    nombre varchar(50) NOT NULL,
    recompensa int,
    fruta varchar(50),
    tripulacion varchar(50),
    rango varchar(50)
);