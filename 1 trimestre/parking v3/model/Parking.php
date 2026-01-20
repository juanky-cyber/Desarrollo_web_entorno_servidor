<?php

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
