<?php

// <-- EN ESTE EJEMLO --> 
// LAS CLASES SOLO TIENE LOS PARAMETROS Y METODOS CONSTRUCT, GETTER Y SETTER
// YA QUE LA LOGICA DE LA BASE DE DATOS LA HACE EL Model.php
// PERO TAMBIEN SE PUEDE HACER EN LAS PROPIAS CLASES.
class Coche { 

    private $matricula;
    private $modelo;
    private $velocidad;
    private $url_foto;

    public function __construct($matricula, $modelo, $velocidad, $url_foto){
        $this->matricula = $matricula;
        $this->modelo = $modelo;
        $this->velocidad = $velocidad;
        $this->url_foto = $url_foto;
    }
    //GETTERS y SETTERS
    public function getMatricula(){ return $this->matricula; }
    public function getModelo(){ return $this->modelo; }
    public function getVelocidad(){ return $this->velocidad; }
    public function getUrlFoto(){ return $this->url_foto; }
    public function setVelocidad($velocidad){ $this->velocidad= $velocidad; }
}
