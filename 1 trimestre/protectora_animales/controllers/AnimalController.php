<?php
require_once __DIR__ . '/../models/Animal.php';
require_once __DIR__ . '/../models/Perro.php';
require_once __DIR__ . '/../models/Gato.php';

class AnimalController {

    public function index() {
        $animales = Animal::listar();
        $perros   = Perro::listar();
        $gatos    = Gato::listar();

        require __DIR__ . '/../views/animal/index.php';
    }

    public function storeGeneric() {
        if (!empty($_POST['nombre']) && isset($_POST['edad']) && !empty($_POST['tipo'])) {
            $nombre = $_POST['nombre'];
            $edad   = (int) $_POST['edad'];
            $tipo   = $_POST['tipo'];

            $a = new Animal($nombre, $edad, $tipo);
            $a->agregar();
        }

        header('Location: index.php?controller=animal&action=index');
        exit;
    }

    public function storePerro() {
        if (!empty($_POST['nombre']) && isset($_POST['edad']) && !empty($_POST['raza'])) {
            $nombre = $_POST['nombre'];
            $edad   = (int) $_POST['edad'];
            $raza   = $_POST['raza'];

            $p = new Perro($nombre, $edad, $raza);
            $p->agregar();
        }

        header('Location: index.php?controller=animal&action=index');
        exit;
    }

    public function storeGato() {
        if (!empty($_POST['nombre']) && isset($_POST['edad']) && !empty($_POST['color'])) {
            $nombre = $_POST['nombre'];
            $edad   = (int) $_POST['edad'];
            $color  = $_POST['color'];

            $g = new Gato($nombre, $edad, $color);
            $g->agregar();
        }

        header('Location: index.php?controller=animal&action=index');
        exit;
    }

    public function delete() {
        if (isset($_GET['id'])) {
            $id = (int) $_GET['id'];
            Animal::eliminar($id);
        }

        header('Location: index.php?controller=animal&action=index');
        exit;
    }
}
