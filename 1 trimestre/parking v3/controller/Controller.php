<?php
require_once __DIR__ . "/../model/Model.php";  
require_once __DIR__ . "/../model/Coche.php";  
require_once __DIR__ . "/../view/View.php";    

class Controller {

    public function main() {                        
        $model = new Model();
        $view  = new View(); 
        
        $errores = []; 
        $datos = [];   

        if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["accion"])) {

            if ($_POST["accion"] === "crear") {  
            
                $matricula = trim($_POST["matricula"] ?? '');     
                if (empty($matricula)) { 
                    $errores["crear_matricula"] = "La matricula no puede estar vacia"; 

                } elseif (!is_string($matricula) || mb_strlen($matricula) < 7) {
                    $errores["crear_matricula"] = "La matricula tiene que tener al menos 7 caracteres";
                } else {
                    $datos["crear_matricula"] = htmlspecialchars($matricula, ENT_QUOTES, 'UTF-8');
                   
                }
                
                $modelo = trim($_POST["modelo"] ?? '');
                
                if (empty($modelo)) {
                    $errores["crear_matricula"] = "La matricula no puede estar vacia";
                } elseif (!is_string($modelo) || mb_strlen($modelo) < 3) {
                    $errores["crear_modelo"] = "El modelo tiene que tener al menos 3 caracteres";
                } else {
                    $datos["crear_modelo"] = htmlspecialchars($modelo, ENT_QUOTES, 'UTF-8');
                }

                
                $foto = $_FILES['foto'];
                        if ($foto['error'] !== UPLOAD_ERR_OK) {
                            $errores['foto'] = 'Error al subir la imagen. Código: ' . $foto['error'];
                        } else {
                            $extensiones_permitidas = ['jpg', 'jpeg', 'png'];

                            $extension = strtolower(pathinfo($foto['name'], PATHINFO_EXTENSION));

                            if (!in_array($extension, $extensiones_permitidas)) {
                                $errores['foto'] = 'Solo se permiten JPG, JPEG o PNG';
                            }else if ($foto['size'] > 2097152) {
                                $errores['foto'] = 'La imagen no debe superar 2MB';
                            }else {
                                $nuevo_nombre = $foto['name'];
                                $ruta = 'imagenes/' . $nuevo_nombre;
                        
                                if (move_uploaded_file($foto['tmp_name'], $ruta)) {
                                    echo "¡Imagen subida";
                                    $datos['foto'] = $ruta;
                                } else {
                                    $errores['foto'] = 'Error al guardar la imagen';
                                }
                            }
                        }
                
                
                
                if (empty($errores)) {
                    $coche = new Coche($datos["crear_matricula"], $datos["crear_modelo"], 0,$ruta);
                    $crear = $model->crearCoche($coche);
                    $view->mostrarMensaje($crear ? "Coche creado" : "No hay plazas libres");
                }
            }
        
            if ($_POST["accion"] === "velocidad") {

                $matricula = trim($_POST["matricula"] ?? '');

                if (empty($matricula)) {
                    $errores["crear_matricula"] = "La matricula no puede estar vacia";
                } elseif (!is_string($matricula) || mb_strlen($matricula) < 7) {
                    $errores["cambiar_matricula"] = "La matricula tiene que tener al menos 7 caracteres";
                } else {
                    $datos["cambiar_matricula"] = htmlspecialchars($matricula, ENT_QUOTES, 'UTF-8');
                }

                $velocidad = trim($_POST["velocidad"] ?? '');

                if (empty($velocidad)) {
                    $errores["crear_matricula"] = "La velocidad no puede estar vacia";
                } elseif (!is_numeric($velocidad) || $velocidad < 0) {
                    $errores["cambiar_velocidad"] = "La velocidad tiene que ser mayor a 0";
                } else {
                    $datos["cambiar_velocidad"] = (int)$velocidad;
                }
                if (empty($errores)) { 
                    $model->cambiarVelocidad($matricula, $velocidad);
                    $view->mostrarMensaje("Velocidad cambiada"); 
                }
            }

            if ($_POST["accion"] === "eliminar") {

                $matricula = trim($_POST["matricula"] ?? ''); 

                if ($model->mostrarCoche($matricula) != null) { 
                    $model->eliminarCoche($matricula);
                    $view->mostrarMensaje("Coche eliminado"); 
                } else {
                    $errores["eliminar"] = "El coche no existe";
                }
                
            }

            if ($_POST["accion"] === "consultar") {

                $matricula = $_POST["matricula"] ?? '';

                if (!empty($matricula)) {
                    $coche = $model->mostrarCoche($matricula);  
                    if ($coche) {
                        $view->mostrarDatosCoche($coche); 
                    } else {
                        $view->mostrarMensaje("Ese coche no existe");
                    }
                } else {
                    $errores["error"] = "Ingrese una matricula para consultar";
                }
            }
        }

        $view->header();
        $view->formularioCrearCoche($errores, $datos); 
        $view->formularioCambiarVelocidad($errores, $datos);
        $view->formularioEliminarCoche($errores);
        $view->formularioConsultarCoche($errores);
        $view->mostrarPlazasLibres($model->PlazasLibres(), $model->PlazasTotales());
        $view->listarCoches($model->listadoCoches());
    }
}