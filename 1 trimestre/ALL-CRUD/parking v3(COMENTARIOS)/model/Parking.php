<?php

// <-- EN ESTE EJEMLO --> 
// LAS CLASES SOLO TIENE LOS PARAMETROS Y METODOS CONSTRUCT, GETTER Y SETTER
// YA QUE LA LOGICA DE LA BASE DE DATOS LA HACE EL Model.php
// PERO TAMBIEN SE PUEDE HACER EN LAS PROPIAS CLASES.

class Parking {
    
    public $total;
    public $ocupadas;

    public function __construct($total, $ocupadas) {
        $this->total = $total;
        $this->ocupadas = $ocupadas;
    }

    public function libres() {
        return $this->total - $this->ocupadas;
    }
}
