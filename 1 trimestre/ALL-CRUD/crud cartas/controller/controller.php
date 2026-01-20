<?php
/**
 * Controller
 * ----------
 * Recibe las peticiones (POST/GET), decide qué hacer,
 * llama a los métodos del Model, y pide a la View que pinte las cosas.
 */

require_once __DIR__ . "/../model/carta.php";
require_once __DIR__ . "/../model/model.php";
require_once __DIR__ . "/../view/view.php";

class Controller {

    /**
     * Punto de entrada del controlador.
     * Aquí se decide todo:
     * - Se instancia el Model y la View.
     * - Se comprueba si hay una acción enviada por formulario.
     * - Se ejecuta la lógica correspondiente.
     * - Finalmente se muestran los formularios y el listado.
     */
    public function main() {
        // Creamos el modelo (acceso a datos) y la vista (HTML)
        $model = new Model();
        $view  = new View();

        // Si el usuario ha enviado un formulario, vendrá un campo oculto "accion"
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

                // ===================== MODIFICAR CARTA =====================
                case "cambiar":
                    $id         = $_POST['id']          ?? null;
                    $nuevoNombre= $_POST['nombre']      ?? '';
                    $nuevoDesc  = $_POST['descripcion'] ?? '';
                    $nuevoValor = $_POST['valor']       ?? '';
                    $nuevoColor = $_POST['color']       ?? '';

                    if ($id) {
                        // Intentamos actualizar la carta
                        $ok = $model->cambiarCarta($id, $nuevoNombre, $nuevoColor, $nuevoDesc, $nuevoValor);

                        if ($ok) {
                            $view->mostrarMensaje("Carta modificada correctamente.");
                        } else {
                            $view->mostrarMensaje("No se encontró la carta con el ID $id.");
                        }
                    } else {
                        $view->mostrarMensaje("Debes indicar un ID para modificar.");
                    }
                    break;

                // ===================== ELIMINAR CARTA =====================
                case "eliminar":
                    $id = $_POST['id'] ?? null;

                    if ($id) {
                        // eliminarCarta devuelve cuántas filas ha borrado
                        $eliminadas = $model->eliminarCarta($id);

                        if ($eliminadas > 0) {
                            $view->mostrarMensaje("Carta eliminada correctamente.");
                        } else {
                            $view->mostrarMensaje("No existe ninguna carta con el ID $id.");
                        }
                    } else {
                        $view->mostrarMensaje("Debes indicar un ID para eliminar.");
                    }
                    break;

                // ===================== CONSULTAR CARTA =====================
                case "consultar":
                    $id = $_POST['id'] ?? null;

                    if ($id) {
                        $carta = $model->mostrarCarta($id);
                        $view->mostrarCartaDetalle($carta);
                    } else {
                        $view->mostrarMensaje("Debes indicar un ID para consultar.");
                    }
                    break;
            }
        }

        // ===================== SIEMPRE MOSTRAMOS ESTO =====================
        // Independientemente de que haya habido acción o no,
        // al final mostramos los formularios y el listado actualizado.
        $view->formularioCrearCarta();
        $view->formularioCambiarCarta();
        $view->formularioEliminarCarta();
        $view->formularioConsultarCarta();
        $view->listadoCartas($model->listadoCartas());
    }
}
