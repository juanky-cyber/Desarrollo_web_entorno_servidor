<?php
require_once __DIR__ . "/../model/Model.php";
require_once __DIR__ . "/../view/View.php";
require_once __DIR__ . "/../model/Juguete.php";

class Controller {

    public function main() {

        $model = new Model();
        $view  = new View();
        
        if (isset($_POST["accion"])) {

            if ($_POST["accion"] === "crear") {

                $nombre = $_POST["nombre"];
                $categoria = $_POST["categoria"];
                $cantidad = $_POST["cantidad"];
                $descripcion = $_POST["descripcion"];

                $juguete = new Juguete($nombre, $categoria, $cantidad, $descripcion);

                $model->crearJuguete($juguete);

            }
            if ($_POST["accion"] === "consultar") {

                $id = $_POST["id"];

                $juguete = $model->consultarJuguete($id);

                if ($juguete) {
                    $view->mostrarJuguete($juguete);
                } else {
                    $view->mostrarMensaje("Ese juguete no existe");
                }
            }
            if ($_POST["accion"] === "editar") {

                $nombre = $_POST["nombre"];
                $categoria = $_POST["categoria"];
                $cantidad = $_POST["cantidad"];
                $descripcion = $_POST["descripcion"];

                $juguete = new Juguete($nombre, $categoria, $cantidad, $descripcion);

                if ($model->editarJuguete($juguete)) {
                    $view->mostrarMensaje("Juguete editado correctamente");
                } else {
                    $view->mostrarMensaje("Juguete no editado ");
                }
            }
            if ($_POST["accion"] === "eliminar") {
                $id = $_POST["id"];

                $juguete = $model->eliminarJuguete($id);

                if (!$juguete) {
                    $view->mostrarMensaje("Ese juguete no existe");
                }
            }
        }
        // --- MOSTRAR TODOS LOS FORMULARIOS SIEMPRE DE LA VIEW ---
        $view->header();
        $view->formularioCrearJuguete();
        $view->formularioConsultarJuguete();
        $view->editarJuguete();
        $view->eliminarJuguete();
        $view->listarJuguetes($model->listarJuguetes());

    }
}