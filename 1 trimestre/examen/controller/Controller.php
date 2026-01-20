<?php
require_once __DIR__ . "/../model/Model.php"; 
require_once __DIR__ . "/../model/Jugador.php"; 
require_once __DIR__ . "/../model/Propiedad.php"; 
require_once __DIR__ . "/../view/View.php"; 

class Controller {

    public function main(){
        $model = new Model();
        $view = new View();

        $errores = [];
        $datos = [];

  if (isset($_POST["accion"])) {
            $accion = $_POST["accion"];

            switch ($accion) {                
                case "comprar":
                    $id      = $_POST['id'];
                    $nombre = $_POST['nombre'];
                    $precio = $_POST['precio'];

                    if ($nombre === true) {
                            $view->mostrarMensaje("Compra correcta.");
                    } else {
                        $view->mostrarMensaje("El nombre es obligatorio para crear una carta.");
                    }
                    break;

                case "vender":
                    $id= $_POST['id'];
                    $nombrePropiedad= $_POST['nombre'];
                    $nuevoDueño = $_POST['nombre'];

                    if ($id) {
                        $ok = $model->venderPropiedad($id, $nombrePropiedad, $nuevoDueño);

                        if ($ok) {
                            $view->mostrarMensaje("Edificio vendido correctamente.");
                        } else {
                            $view->mostrarMensaje("No se encontró el edificio con el id $id.");
                        }
                    } else {
                        $view->mostrarMensaje("Debes indicar un nombre para vender.");
                    }
                    break;

                case "consultar":
                    $nombre = $_POST['nombre'] ?? null;

                    if ($nombre) {
                        $nombre = $model->buscarJugador($nombre);
                        $model->propiedadesJugador($nombre);
                    } else {
                        $view->mostrarMensaje("Debes indicar un nombre para consultar.");
                    }
                    break;
            }
        }

        $view->listarJugadores($model->listarJugadores());
        $view->venderPropiedad();
    }
}
