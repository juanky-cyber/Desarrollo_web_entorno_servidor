<?php
require_once __DIR__ . "/../model/Model.php";  //   |
require_once __DIR__ . "/../model/Coche.php";  //   | ---------------- TRAERME LOS MODELOS Y LA VISTA
require_once __DIR__ . "/../view/View.php";    //   |                  PARA PODER TRABAJAR CON ELLOS

// CONTROLLER ES EL QUE ORQUESTA --> MANDA LOS DATOS RECIBIDOS A LA VISTA O A LOS MODELOS.
class Controller {

    public function main() {  // --> METODO PARA PRINCIPAL
                        
        $model = new Model(); // INSTANCAMOS LOS OBJETOS
        $view  = new View(); //  PARA PODER USUARLOS Y COMUNICARNOS CON ELLOS.
        


        // ---- ARRAYS --------------------
        $errores = []; //   | ------ ARRAY PARA ALMACENAR LOS ERRORES DE LAS VALIDACIONES
        $datos = [];   //   | ------ ARRAY PARA GUARDAR LOS DATOS CUANDO HAYAN PASADO LAS VALIDAVIONES SIN PROBLEMAS

        // --- PROCESAR ACCIONES ----------------------------
        if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["accion"])) { // --> SI EXITE EL MANE DEL FORMULARIO ENTRADA

            // +++++ CREAR ++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
            if ($_POST["accion"] === "crear") {  // --> Y EL VALUE DEL FORMULARIO ES CREAR ENTRAR
            
            // ---- VALIDACIONES MATRICULA -------------------- 
                $matricula = trim($_POST["matricula"] ?? ''); // -------> trim() ---> QUITA LOS ESPACIOS 
                
                if (empty($matricula)) { // empty($variable) comprueba si la variable está vacía.
                    $errores["crear_matricula"] = "La matricula no puede estar vacia"; // GUARDA EL TEXTO EN UN ESPACIO DEL
                                                                                       // ARRAY.

                } elseif (!is_string($matricula) || mb_strlen($matricula) < 7) {
                // is_string($variable) --> COMPRUEBA SI EL CAMPO ES TEXTO   ! --> SI ES DISTINTO
                // mb_strlen($variable)  --> TE DA LA LONGITUD DE LA VARIABLE
                    $errores["crear_matricula"] = "La matricula tiene que tener al menos 7 caracteres";
                } else {
                    $datos["crear_matricula"] = htmlspecialchars($matricula, ENT_QUOTES, 'UTF-8');
                    // htmlspecialchars() convierte caracteres especiales en entidades HTML para evitar
                    // que se interpreten como código. Esto previene problemas de seguridad (XSS).
                    // ENT_QUOTES hace que también se conviertan las comillas simples y dobles.
                    // 'UTF-8' indica la codificación del texto. 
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
                            /*
                            $_FILES['imagen'] --> se crea el array con su descripcion.
                            $_FILES['imagen'] = [
                                'name'     => 'NombreOriginalDelUsuario.jpg',  // Nombre que tenía el archivo en tu PC
                                'type'     => 'image/jpeg',                    // Tipo MIME (lo envía el navegador)
                                'tmp_name' => '/tmp/phpABC123',                // Ruta temporal en el servidor
                                'error'    => 0,                               // Código de error (0 = OK)
                                'size'     => 123456                           // Tamaño en bytes
                            ];
                            Para hacer validaciones de un arhivo se usan los parametros que te 
                            mete por defecto (name,type,tmp_name,error,size).
                            */

                        // $imagen['error'] contiene el código de error de la subida.
                        // UPLOAD_ERR_OK significa que la imagen se subió sin problemas.
                        // Si el error es distinto, entonces ocurrió algún problema en la subida.
                        if ($foto['error'] !== UPLOAD_ERR_OK) {
                            $errores['foto'] = 'Error al subir la imagen. Código: ' . $foto['error'];
                        } else {
                            // Extensiones permitidas
                            $extensiones_permitidas = ['jpg', 'jpeg', 'png'];

                            // strtolower() convierte esa variable a minúsculas.
                            // pathinfo($imagen['name'], PATHINFO_EXTENSION) obtiene la extensión del archivo (por ejemplo: "jpg", "png").
                            $extension = strtolower(pathinfo($foto['name'], PATHINFO_EXTENSION));

                            // Validar extensión
                            if (!in_array($extension, $extensiones_permitidas)) {
                                $errores['foto'] = 'Solo se permiten JPG, JPEG o PNG';
                            }

                            // Validar tamaño (2MB = 2097152 bytes) las validaciones de tamaño se hacen en bytes.
                                // 1MB = 1048576 bytes
                                // 3MB = 3145728 bytes
                            else if ($foto['size'] > 2097152) {
                                $errores['foto'] = 'La imagen no debe superar 2MB';
                            }
                            // Opcional: verificar que sea imagen real
                            else {
                                // Aquí puedes mover el archivo
                                //$nuevo_nombre = 'img_' . uniqid() . '.' . $extension; --> || uniqid() --> te pone un nombre unico.
                                $nuevo_nombre = $foto['name'];
                                $ruta = 'imagenes/' . $nuevo_nombre;

                                // move_uploaded_file() mueve el archivo desde la carpeta temporal del servidor
                                // $imagen['tmp_name'] es el nombre temporal del archivo subido.
                                // (donde se guarda al subirlo) hacia la ruta definitiva indicada en $ruta.
                                if (move_uploaded_file($foto['tmp_name'], $ruta)) {
                                    echo "¡Imagen subida";
                                    $datos['foto'] = $ruta;
                                } else {
                                    $errores['foto'] = 'Error al guardar la imagen';
                                }
                            }
                        }
                
                
                
                // ---- SI NO HAY ERRORES ---------------------
                if (empty($errores)) {
                    $coche = new Coche($datos["crear_matricula"], $datos["crear_modelo"], 0,$ruta);
                    // CREAMOS LA ISNTANCIA DEL COCHE CON LOS PARAMETROS YA FILTRADOS CON LAS VALIDACIONES
                    $crear = $model->crearCoche($coche); // MANDA EL OBJETO AL METODO crearCoche($coche) QUE ESTA
                                                        // EN EL MODELO
                    $view->mostrarMensaje($crear ? "Coche creado" : "No hay plazas libres");
                }
            }
        
            
            // +++++ CAMBIAR VELOCIDAD +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
            if ($_POST["accion"] === "velocidad") {

                // ---- VALIDACIONES MATRICULA -----------------
                $matricula = trim($_POST["matricula"] ?? '');

                if (empty($matricula)) {
                    $errores["crear_matricula"] = "La matricula no puede estar vacia";
                } elseif (!is_string($matricula) || mb_strlen($matricula) < 7) {
                    $errores["cambiar_matricula"] = "La matricula tiene que tener al menos 7 caracteres";
                } else {
                    $datos["cambiar_matricula"] = htmlspecialchars($matricula, ENT_QUOTES, 'UTF-8');
                }

                // ---- VALIDACIONES VELOCIDAD-------------------
                $velocidad = trim($_POST["velocidad"] ?? '');

                if (empty($velocidad)) {
                    $errores["crear_matricula"] = "La velocidad no puede estar vacia";
                } elseif (!is_numeric($velocidad) || $velocidad < 0) {
                    $errores["cambiar_velocidad"] = "La velocidad tiene que ser mayor a 0";
                } else {
                    // (tipo)$variable --> convierte la variable en el tipo que queramos
                    $datos["cambiar_velocidad"] = (int)$velocidad;
                }
                
                // ---- SI NO HAY ERRORES -----------------------
                if (empty($errores)) { // --> SI ERRPRES ESTA VACIO
                    $model->cambiarVelocidad($matricula, $velocidad); // --> MANDA LOS PARAETROS 
                                                                      //    AL METODO cambiarVelocidad($matricula, $velocidad)
                                                                      //    QUE ESTA EN  EL MODELO 

                    $view->mostrarMensaje("Velocidad cambiada"); // --> LLAMA AL  METODO QUE ESTA EN  VIEW PARA MOSTRAR
                                                                //      EL MENSAJE EN PANTALLA
                }
            }

            // +++++ ELIMINAR COCHE +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
            if ($_POST["accion"] === "eliminar") {

                $matricula = trim($_POST["matricula"] ?? ''); 

                if ($model->mostrarCoche($matricula) != null) {  // --> VERIFICA SI EL COCHE EXISTE 
                    $model->eliminarCoche($matricula); // --> VA A METODO ELIMINAR COCHE QUE ESTA EN EL MODELO
                    $view->mostrarMensaje("Coche eliminado"); // --> LLAMA AL  METODO QUE ESTA EN  VIEW PARA MOSTRAR
                                                              //      EL MENSAJE EN PANTALLA 
                } else {
                    $errores["eliminar"] = "El coche no existe";
                }
                
            }

            // +++++ CONSULTAR VELOCIDAD ++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
            if ($_POST["accion"] === "consultar") {

                $matricula = $_POST["matricula"] ?? '';

                if (!empty($matricula)) {
                    $coche = $model->mostrarCoche($matricula); // --> MANDAMOS LA VARIABLE MATRICULA AL METODO
                                                               //     QUE ESTA EN MODELO 
                    if ($coche) {
                        $view->mostrarDatosCoche($coche); // --> MANDA LA VARIBLE COCHE AL METODO QUE ETSA EN VIEW
                                                          //     PARA MOSTRARLO EN PANTALLA
                    } else {
                        $view->mostrarMensaje("Ese coche no existe");  //  LLAMA AL  METODO QUE ESTA EN  VIEW PARA MOSTRAR
                                                                       //  EL MENSAJE EN PANTALLA
                    }
                } else {
                    $errores["error"] = "Ingrese una matricula para consultar";
                }
            }
        }

        // --- MOSTRAR TODOS LOS FORMULARIOS SIEMPRE EN LA VIEW---------------------------
        $view->header();
        $view->formularioCrearCoche($errores, $datos); 
        $view->formularioCambiarVelocidad($errores, $datos);
        $view->formularioEliminarCoche($errores);
        $view->formularioConsultarCoche($errores);
        $view->mostrarPlazasLibres($model->PlazasLibres(), $model->PlazasTotales());
        $view->listarCoches($model->listadoCoches());
    }
}