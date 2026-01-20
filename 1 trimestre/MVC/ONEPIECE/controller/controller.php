<?php
require_once(__DIR__ . '/../model/persona_modelo.php');
require_once(__DIR__ . '/../vista/view.php');

class Controller {
    private $vista;
    private $personaje;

    public function __construct(){
        $this->vista = new View();
        $this->personaje = new Personaje();
    }
    public function registrar_personaje($nombre,$recompensa,$fruta,$tripulacion,$rango){
        $personaje = new Personaje($nombre,$recompensa,$fruta,$tripulacion,$rango);
        return $this->personaje->registrar_personaje($personaje);
    }
    
    public function listar_personaje(){
        $listar = $this ->personaje-> listar_personaje();
        $this->vista->listar_personaje($listar);
    }

    public function eliminar_persona($id){
        $eliminar = $this ->personaje->eliminar_personaje($id);
    }

    public function editar_personaje($id, $nueva_recompensa){
        $this-> personaje -> setRecompensa($nueva_recompensa);
        $this-> personaje ->editar_personaje($id,$nueva_recompensa);
    }
}   