<?php

require_once __DIR__ . ("/../model/model.php");
require_once __DIR__ . ("/../view/view.php");
require_once __DIR__ . ("/../model/juguete.php");

class Controller {
    
    public function main() {
        //Creamos los objetos de modelo y vista.
        $model = new Model();
        $view = new View();

        //Si recibe el post de accion entra.
        if (isset($_POST['accion'])) {
           
            // Si detecta que es crear (crearJuguete), entra en este.
            if($_POST['accion'] === 'crear') {
                $nombre = $_POST['nombre'];
                $categoria = $_POST['categoria'];
                $cantidad = $_POST['cantidad'];
                $descripcion = $_POST['descripcion'];

                //Creamos el objeto de juguete, con los datos del post.
                $juguete = new Juguete($nombre, $categoria, $cantidad, $descripcion);
                
                //En model tenemos la clase modelo, entonces llamaremos al método CrearJuguete
                //para meterlo en la base de datos y le pasamos juguete.
                $model->crearJuguete($juguete);
            }
            
            // Si detecta que es crear (consultarJuguete), entra en este.
            if($_POST['accion'] === 'consultar') {
                $id = $_POST['id'];

                //En model tenemos la clase modelo, entonces llamaremos al método consultarJuguete.
                //para meterlo en la base de datos y le pasamos juguete.
                $juguete = $model->consultarJuguete($id);
                
                if($juguete) {
                    $view->mostrarJuguete($juguete);
                } else {
                    $view->mostrarMensaje("Este juguete no existe.");
                }
            }

            if($_POST['accion'] === 'editar') {
                $nombre = $_POST['nombre'];
                $categoria = $_POST['categoria'];
                $cantidad = $_POST['cantidad'];
                $descripcion = $_POST['descripcion'];

                //Creamos el objeto de juguete, con los datos del post.
                $juguete = new Juguete($nombre, $categoria, $cantidad, $descripcion);

                //Lo guardo en una variable y muestro error.
                $juge = $model->editarJuguete($juguete);

                if(!$juge) {
                    $view->mostrarMensaje("No existen juguetes.");
                }
            }

            if($_POST['accion'] === 'eliminar') {
                $id = $_POST['id'];

                //En model tenemos la clase modelo, entonces llamaremos al método eliminarJuguete.
                //para meterlo en la base de datos y le pasamos juguete.
                $juguete = $model->eliminarJuguete($id);
                
                if($juguete) {
                    $view->mostrarMensaje("No existe este juguete.");
                }
            }
        }

        //Muestra todos los formularios de la view.ç
        $view->cerrarSesion();
        $view->formularioCrearJuguete();
        $view->consultarJuguete();
        $view->editarJuguete();
        $view->eliminarJuguete();
        $view->listarJuguetes($model->listarJuguetes());
    }
}