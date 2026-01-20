<?php

class Dinosaurio {

    private $id;
    private $nombre;
    private $patas;
    private $tipo;


    public function __construct($nombre = null, $patas = null, $tipo = null) {
        $this->id = null; 
        $this->nombre = $nombre;
        $this->patas = $patas;
        $this->tipo = $tipo;

    }
    public function getId() { return $this->id; }
    public function getNombre() { return $this->nombre;}
    public function getPatas() { return $this->patas;}
    public function getTipo() { return $this->tipo;}


    public function setNombre() { return $this->nombre = $nombre;}
    public function setPatas() { return $this->patas = $patas;}
    public function setTipo() { return $this->tipo = $tipo;}

}