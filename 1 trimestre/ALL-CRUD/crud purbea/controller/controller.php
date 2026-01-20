<?php
require_once __DIR__ . "/../model/moneda.php";
require_once __DIR__ . "/../model/model.php";
require_once __DIR__ . "/../view/view.php";




class Controller{

    public function main() {

        $model = new Model();
        $view = new View();

        if (isset($_POST["accion"])) {
            if ($_POST["accion"] === "crear"){
                if(!empty($_POST['valor'])){
                    $valor = $_POST['valor'];
                }

                if(!empty($_POST['pais'])){
                    $pais = $_POST['pais'];
                }
                
                if(isset($valor) AND isset($pais)) {
                    $moneda = new Moneda (null, $valor, $pais);
                    $crear = $model->crearMoneda($moneda);
                    $view->mostrarMensaje($crear ? "Moneda creada" : "No ha sido posible crear la moneda");
                }

            }

            if($_POST["accion"] === "valor") {
                if (is_numeric($_POST["valor"])){
                    $id = $_POST["id"] ?? null;
                    $valor = $_POST["valor"] ?? null;
                    $model -> cambiarValor($id, $valor); 

                    $view->mostrarMensaje("Valor cambiado");
                }
            }

            if($_POST["accion"] === "eliminar") {
                $id = $_POST["id"] ?? null;
                if($model->mostrarDatosMoneda($id)!= null) {
                    $model->eliminarMoneda($id);
                    $view->mostrarMensaje("Moneda eliminada");
                }else {
                    $view->mostrarMensaje("No existe la moneda");
                }
            }

            if($_POST["accion"] === "consultar") {
                $id = $_POST["id"] ?? '';
                if (!empty($id)){
                    $moneda = $model->mostrarDatosMoneda($id);
                    if($moneda){
                        $view->mostrarDatosMoneda($moneda);
                    }else {
                        $view->mostrarMensaje("Esa moneda no existe");
                    }
                }
            }
        }

            $view->formularioCrearMoneda();
            $view->formularioCambiarValor();
            $view->formularioEliminarMoneda();
            $view->formularioConsultarMoneda();
            $view->listarMonedas($model->listadoMonedas());
}
    }
    ?>