<?php

class Propiedad {

    private $id;
    private $nombre;
    private $precio_base;

    public function __construct($id, $nombre, $precio_base) {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->precio_base = $precio_base;

    }
    public function getId(){return $this->id;}
    public function getNombre(){return $this->nombre;}
    public function getPrecioBase(){return $this->precio_base;}

    public function setId($id){$this->id = $id;}
    public function setNombre($nombre){$this->nombre = $nombre;}
    public function setPrecioBase($precio_base){$this->precio_base = $precio_base;}
}
?>