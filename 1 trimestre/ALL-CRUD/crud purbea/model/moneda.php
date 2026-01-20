<?php

class Moneda {

    private $id;
    private $valor;
    private $pais;

    public function __construct($id, $valor, $pais) {
        $this->id = $id;
        $this->valor = $valor;
        $this->pais = $pais;
    }

    public function getId(){return $this->id;}
    public function getValor(){return $this->valor;}
    public function getPais(){return $this->pais;}

    public function setId($id){$this->id = $id;}
    public function setValor($valor){$this->valor = $valor;}
    public function setPais($pais){$this->pais = $pais;}
}


?>