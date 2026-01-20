<?php

class View {

    public function mostrarMensaje($mensaje){
        echo "<p>$mensaje</p>";
    }

    public function mostrarPlazasLibres($libres,$totales){ 
        echo "<p>Plazas libres: $libres / $totales</p>";
    }

    public function listarCoches($coches){ 
        echo "<h3>Listado de coches</h3><ul>";
        foreach ($coches as $coche) { 
            echo "<li>".$coche->getMatricula()." - ".$coche->getModelo()." (".$coche->getVelocidad()." km/h). - ".$coche->getUrlFoto()."</li>";
        }
        echo "</ul>";
    }

    public function header() {
        $tema = isset($_COOKIE['tema']) ? $_COOKIE['tema'] : 'claro';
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
    
    public function formularioCrearCoche($errores = [], $datos = []) { 
        $matricula = $datos['crear_matricula'] ?? ''; 
        $modelo = $datos['crear_modelo'] ?? ''; 
        echo '
        <h3>Crear coche</h3>
        <form method="post" enctype="multipart/form-data"> 
            <input type="hidden" name="accion" value="crear">
            Matrícula: <input type="text" name="matricula" value="' . htmlspecialchars($matricula) . '" required>';
            if (isset($errores['crear_matricula'])) { 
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

    public function mostrarDatosCoche($coche) { 
        echo "<h3>Datos del coche</h3>";
        echo "<p>Matrícula: ".$coche->getMatricula()."</p>";
        echo "<p>Modelo: ".$coche->getModelo()."</p>";
        echo "<p>Velocidad: ".$coche->getVelocidad()." km/h</p>";
        echo "<p>Url Foto: ".$coche->getUrlFoto()."</p>";
    }
}
