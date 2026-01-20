<?php

class Jugador {

    private $id;
    private $nombre;
    private $dinero;

    public function __construct($id, $nombre, $dinero) {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->dinero = $dinero;

    }
    public function getId(){return $this->id;}
    public function getNombre(){return $this->nombre;}
    public function getDinero(){return $this->dinero;}

    public function setId($id){$this->id = $id;}
    public function setNombre($nombre){$this->nombre = $nombre;}
    public function setDinero($dinero){$this->dinero = $dinero;}
}
?>