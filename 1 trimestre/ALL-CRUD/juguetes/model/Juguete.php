<?php

class Juguete {

    private $id;
    private $nombre;
    private $categoria;
    private $cantidad;
    private $descripcion;

    public function __construct($nombre, $categoria, $cantidad, $descripcion) {
        $this->id = null;
        $this->nombre = $nombre;
        $this->categoria = $categoria;
        $this->cantidad = $cantidad;
        $this->descripcion = $descripcion;

    }
    
    public function getId(){ return $this->id; }
    public function getNombre(){ return $this->nombre; }
    public function getCategoria(){ return $this->categoria; }
    public function getCantidad(){ return $this->cantidad; }
    public function getDescripcion(){ return $this->descripcion; }

    public function setId($id){ $this->id = $id; }
    public function setNombre($nombre){ $this->nombre = $nombre; }
    public function settCategoria($categoria){ $this->categoria = $categoria; }
    public function setCantidad($cantidad){ $this->cantidad = $cantidad; }
    public function settDescripcion($descripcion){ $this->descripcion = $descripcion; }



}