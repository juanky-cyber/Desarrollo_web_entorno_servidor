<?php

require_once ("juguete.php");
require_once ("conexion.php");

//Modelo mete en la base de datos
class Model {
    private $conexion;

    public function __construct() {
        $this->conexion = Conexion::conectar();
    }

    //Creamos un juguete nuevo.
    public function crearJuguete($juguete) {
        $stmt = $this->conexion->prepare("INSERT INTO juguetes (nombre, categoria, cantidad, descripcion) VALUES (:nombre, :categoria, :cantidad, :descripcion);");
        $stmt->execute([
            ":nombre" => $juguete->getNombre(),
            ":categoria" => $juguete->getCategoria(),
            ":cantidad" => $juguete->getCantidad(),
            ":descripcion" => $juguete->getDescripcion()
        ]);
    }

    //CONSULTAS con QUERY, el resto con PREPARE.
    public function listarJuguetes() {
        $stmt = $this->conexion->query("SELECT * FROM juguetes");
        //Array que le pasamos a listarJuguetes de view.php
        $juguetes = [];

        while($fila = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $juguetes[] = new Juguete(
                $fila['nombre'],
                $fila['categoria'],
                $fila['cantidad'],
                $fila['descripcion']
            );
        }

        return $juguetes;
    }

    public function consultarJuguete($id) {
        $stmt = $this->conexion->prepare("SELECT * FROM juguetes WHERE id=:id");
        $stmt->execute([
            ":id" => $id
        ]);

        while($fila = $stmt->fetch(PDO::FETCH_ASSOC)) {
            return new Juguete(
                $fila['nombre'],
                $fila['categoria'],
                $fila['cantidad'],
                $fila['descripcion']
            );
        }

        return null;
    }

    public function editarJuguete($juguete) {
        $stmt = $this->conexion->prepare("UPDATE juguetes SET nombre=:nombre, categoria=:categoria, cantidad=:cantidad, descripcion=:descripcion WHERE nombre=:nombre");
        $stmt->execute([
            //De la clase juguete cojo sus gets.
            ":nombre" => $juguete->getNombre(),
            ":categoria" => $juguete->getCategoria(),
            ":cantidad" => $juguete->getCantidad(),
            ":descripcion" => $juguete->getDescripcion()
        ]);
    }

    public function eliminarJuguete($id) {
        $stmt = $this->conexion->prepare("DELETE FROM juguetes where id=:id");
        $stmt->execute([
            ":id" => $id //El $id que le paso es el que elimino.
        ]);
    }
}
?>