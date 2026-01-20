<?php
/**
 * Clase Carta
 * -----------
 * Representa una carta de tu sistema.
 * NO sabe nada de la base de datos ni de HTML.
 * Solo es un contenedor de datos con getters y setters.
 */
class Carta {

    // Atributos privados de la carta
    private $id;
    private $nombre;
    private $descripcion;
    private $valor;
    private $color;
   
    /* Constructor de la clase Carta */
    public function __construct($id, $nombre, $descripcion, $valor, $color) {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->descripcion = $descripcion;
        $this->valor = $valor;
        $this->color = $color;
    }
    // ===== Getters =====
    public function getId(){return $this->id;}
    public function getNombre(){return $this->nombre;}
    public function getDescripcion(){return $this->descripcion;}
    public function getValor(){return $this->valor;}
    public function getColor(){return $this->color;}
    
    // ===== Setters =====
    public function setId($id){$this->id = $id;}
    public function setNombre($nombre){$this->nombre = $nombre;}
    public function setDescripcion($descripcion){$this->descripcion = $descripcion;}
    public function setValor($valor){$this->valor = $valor;}
    public function setColor($color){$this->color = $color;}

}

?>