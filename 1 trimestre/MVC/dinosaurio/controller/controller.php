<?php
require_once(__DIR__ . '/../model/modelo.php');
require_once(__DIR__ . '/../view/vista.php');
require_once(__DIR__ . '/../model/dinosaurio.php');

class Controller {
    private $modelo;
    private $vista;

    public function __construct() {
        $this->modelo = new Modelo();
        $this->vista = new Vista();
    }
    public function registrar_Dinosaurio($nombre, $patas, $tipo) {
        $dino = new Dinosaurio($nombre, $patas, $tipo);
        return $this->modelo->registrar_Dinosaurio($dino);
    }

    public function eliminar_dinosaurio($id) {
        $this->modelo->eliminar_dinosaurio($id);
    }

    public function mostrar_dinosaurio() {
        $consulta = $this->modelo->mostrar_dinosaurio();
        $this->vista->listado_dinosaurio($consulta);

    }

    public function editar_dinosaurio($id, $nuevas_patas) {
        $dino = $this->modelo->obtener($id);
        $dino->setPatas($nuevas_patas);
        return $this->modelo->editar_dinosaurio($dino);
    }

}