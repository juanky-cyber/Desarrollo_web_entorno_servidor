<?php

// LA CLASE VIEW SOLO MUESTRA DATOS ( LO QUE VES EN PANTALLA ) FORMILARIOS, MENSAJES ..ETC.
class View {

    public function mostrarMensaje($mensaje){ // METODO PARA MOSTRAR UN MESAJE
        echo "<p>$mensaje</p>";
    }

    public function mostrarPlazasLibres($libres,$totales){ // METODO PARA MOSTRAR LAS PLAZAS LIBRES
        echo "<p>Plazas libres: $libres / $totales</p>";
    }

    public function listarCoches($coches){ // RECIBE UN ARRAY DE OBJETOS PARA MOSTRAR EN UNA LISTA DE PUNTOS.
        echo "<h3>Listado de coches</h3><ul>";
        foreach ($coches as $coche) { // $coche->getMatricula(). POR CADA OBJETO VA AL GETTER PARA QUE
                                      // LE DEVULEVA EL VALOR PARA MOSTRARLO.
            echo "<li>".$coche->getMatricula()." - ".$coche->getModelo()." (".$coche->getVelocidad()." km/h). - ".$coche->getUrlFoto()."</li>";
        }
        echo "</ul>";
    }

    public function header() {
        // Obtener el tema actual
        $tema = isset($_COOKIE['tema']) ? $_COOKIE['tema'] : 'claro';
        
        // Crear enlace para cambiar el tema
        $enlace_tema = ($tema == 'claro') ? 'oscuro' : 'claro';
        $texto_tema = ($tema == 'claro') ? 'Modo Oscuro' : 'Modo Claro';
        
        echo "<!DOCTYPE html>
        <html lang='es'>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>Parking MVC</title>
            <style>
                body {
                    font-family: Arial, sans-serif;
                    padding: 20px;
                    transition: background-color 0.3s, color 0.3s;
                }
                
                .tema-claro {
                    background-color: #ffffff;
                    color: #333333;
                }
                
                .tema-oscuro {
                    background-color: #1a1a1a;
                    color: #f0f0f0;
                }
                
                .tema-oscuro input, .tema-oscuro button {
                    background-color: #2d2d2d;
                    color: #f0f0f0;
                    border: 1px solid #555;
                }
                
                .tema-oscuro a {
                    color: #4da6ff;
                }
                
                .tema-oscuro .error {
                    color: #ff6b6b;
                }
                
                .tema-claro .error {
                    color: #d32f2f;
                }
                
                .contenedor-tema {
                    float: right;
                }
                
                .boton-tema {
                    background: none;
                    border: 1px solid #ccc;
                    padding: 5px 10px;
                    cursor: pointer;
                    border-radius: 4px;
                }
                
                .tema-oscuro .boton-tema {
                    border-color: #555;
                }
            </style>
        </head>
        <body class='tema-$tema'>";
        
        echo "<div class='contenedor-tema'>
                <a href='?cambiar_tema=1' class='boton-tema'>$texto_tema</a>
            </div>";
        
        echo "<p style='font-size: 30px;'>Hola, " . $_SESSION["usuario"] . "</p>";
        echo "<a href='logout.php'>Cerrar sesión</a><hr>";
    }
    
    // ---- FORMULARIO PARA CREAR COCHE ------------------------------------
    public function formularioCrearCoche($errores = [], $datos = []) { // RECIBIMOS LOS ARRAY DESDE EL CONTROLLER
                                                                       // DE ERRORES, PARA MOSTRAR ERRORES EN LAS 
                                                                       // VALIDACIONES Y DE DATOS PARA QUE SI 
                                                                       // NO HAY ERRORES EN ESA VALIDACION DE ESE 
                                                                       // CAMPO PODAMOS MANTENER EL DATO.

        // SI NO QUEREIS QUE EL ERROR SALGA AL LADO DEL CAMPO NO HACE TODO ESTO DE TRAERSE LOS ARRAY PODEIS
        // MANDARLO AL PRIMER METODO DE mostrarMensaje() SALGRA ARRIBA EL ERROR MAS SIMPLE SIN ESTA COMPLICACIÓN



        $matricula = $datos['crear_matricula'] ?? ''; // ---- VARIABLE PARA MANTENER LOS DATOS SI HAY ERROR
        $modelo = $datos['crear_modelo'] ?? ''; // ---------- VARIABLE PARA MANTENER LOS DATOS SI HAY ERROR
        // POR QUE LOS NOMBRE DE DENTRO QUE PONGO 'crear_matricula' Y 'cambiar_matricula' DE MATRICULA
        // SON DISTINTOS SIN SON EL MISMO CAMPO? POR QUE SI PONEMOS EL MISMO CUANDO SALGA 
        // EL ERROR SALDRA EN LOS FORMULARIOS.


        
        // enctype="multipart/form-data" --> ES OBLIGATORIO PARA SUBIR IMAGENES
        // <input type="hidden" name="accion" value="crear"> MANDAMOS EL NAME "accion" DESDE DONDE FUE LLAMADO EL
        // "CONTROLLER" Y DEPENDE DEL VALUE QUE SEA CREAR,VELOCIDAD ..ETC HARA UNAS COSAS O OTTAS.
        //  Matrícula: ES LO MISMO QUE SI PONE UNA ETIQUETA <label>
        echo '
        <h3>Crear coche</h3>
        <form method="post" enctype="multipart/form-data"> 
            <input type="hidden" name="accion" value="crear">
            Matrícula: <input type="text" name="matricula" value="' . htmlspecialchars($matricula) . '" required>';
            if (isset($errores['crear_matricula'])) { // SI HAY ERRORES TE LOS MUESTRA SI NO NO
                echo '<span style="color: red;"> - ' . $errores['crear_matricula'] . '</span>';
            }
        echo '<br><br>
            Modelo: <input type="text" name="modelo" value="' . htmlspecialchars($modelo) . '" required>';
            if (isset($errores['crear_modelo'])) {
                echo '<span style="color: red;"> - ' . $errores['crear_modelo'] . '</span>';
            }
        echo '<br><br>
            Imagen: <input type="file" name="foto" id="foto" required>';
            if (isset($errores['imagen'])) {
                echo '<span style="color: red;"> - ' . $errores['imagen'] . '</span>';
            }
        echo '<br><br>
            <button>Crear</button>
        </form><hr>';
    }
    
    // ---- FORMULARIO PARA CAMBIAR LA VELOCIDAD DEL COCHE ------------------------------------
    public function formularioCambiarVelocidad($errores = [], $datos = []) {
        $matricula = $datos['cambiar_matricula'] ?? '';
        $velocidad = $datos['cambiar_velocidad'] ?? '';
        echo '
        <h3>Cambiar velocidad</h3>
        <form method="post">
            <input type="hidden" name="accion" value="velocidad">
            Matrícula: <input type="text" name="matricula" value="' . htmlspecialchars($matricula) . '" required>';
            if (isset($errores['cambiar_matricula'])) {
                echo '<span style="color: red;"> - ' . $errores['cambiar_matricula'] . '</span>';
            }
            
        echo '<br><br>
            Velocidad: <input type="number" name="velocidad" value="' . htmlspecialchars($velocidad) . '" required>';
            if (isset($errores['cambiar_velocidad'])) {
                echo '<span style="color: red;"> - ' . $errores['cambiar_velocidad'] . '</span>';
            }
        echo '<br><br>
            <button>Cambiar velocidad</button>
        </form><hr>';
    }

    // ---- FORMULARIO PARA ELIMINAR COCHE ------------------------------------
    public function formularioEliminarCoche($errores = []) {
        echo '
        <h3>Eliminar coche</h3>
        <form method="post">
            <input type="hidden" name="accion" value="eliminar">
            Matrícula: <input type="text" name="matricula" required>';
            if (isset($errores['eliminar'])) {
                echo '<span style="color: red;"> - ' . $errores['eliminar'] . '</span>';
            }
        echo '
            <button>Elimminar</button>
        </form><hr>';
    }
    // ---- FORMULARIO CONSULTAR COCHE ------------------------------------
    public function formularioConsultarCoche($errores = []) {
        echo '
        <h3>Consultar coche</h3>
        <form method="post">
            <input type="hidden" name="accion" value="consultar">
            Matrícula: <input type="text" name="matricula" required>';
            if (isset($errores['error'])) {
                echo '<span style="color: red;"> - ' . $errores['error'] . '</span>';
            }
        echo '
            <button>Consultar</button>
        </form><hr>';
    }

    // ---- FORMULARIO DATOS DE UN COCHE ------------------------------------
    public function mostrarDatosCoche($coche) { // RECIBE UN ARRAY DE OBJETOS PARA MOSTRAR EN UNA LISTA DE PUNTOS.
        echo "<h3>Datos del coche</h3>";
        echo "<p>Matrícula: ".$coche->getMatricula()."</p>";
        echo "<p>Modelo: ".$coche->getModelo()."</p>";
        echo "<p>Velocidad: ".$coche->getVelocidad()." km/h</p>";
        echo "<p>Url Foto: ".$coche->getUrlFoto()."</p>";
    }
}
