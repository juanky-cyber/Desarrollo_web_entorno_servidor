<?php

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

    public function getMatricula(){ return $this->matricula; }
    public function getModelo(){ return $this->modelo; }
    public function getVelocidad(){ return $this->velocidad; }
    public function getUrlFoto(){ return $this->url_foto; }
    public function setVelocidad($velocidad){ $this->velocidad= $velocidad; }
}
