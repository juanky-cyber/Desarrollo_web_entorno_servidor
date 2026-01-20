<?php
session_start(); // INICIAR SESION
require_once "model/Usuario.php"; // TRAEMOS EL usuario.php PARA TRABAJAR CON EL

// index.php --> 
// Punto de entrada principal - Valida la sesión y redirige al controlador
// Verifica si el usuario está logueado y llama al controller (en este caso al metodo main()).

// controller.php -->
// Coordinador principal - Gestiona el flujo de información
// Recibe las peticiones, procesa datos y decide a donde mandar los datos si a vista o modelo.


// model -->
// Gestor de datos - Maneja toda la comunicación con la base de datos
// Se encarga de insertar, consultar, actualizar y eliminar registros


// view -->
// Interfaz de usuario - Solo presenta información al usuario
// Muestra formularios, mensajes, listados y recibe interacciones

if (!isset($_COOKIE['tema'])) {
    setcookie('tema', 'claro', time() + (86400 * 7), "/"); // 7 días
    $_COOKIE['tema'] = 'claro'; // Establecer para el script actual
}

// Si se envía una petición para cambiar el tema
if (isset($_GET['cambiar_tema'])) {
    $nuevo_tema = ($_COOKIE['tema'] == 'claro') ? 'oscuro' : 'claro';
    setcookie('tema', $nuevo_tema, time() + (86400 * 7), "/"); // 7 días
    $_COOKIE['tema'] = $nuevo_tema;
    header("Location: index.php"); // Recargar para aplicar el tema
    exit;
}

if (!isset($_SESSION["usuario"])) {


    if (!isset($_POST["usuario"])) {

        //Verifica si la cookie "usuario_parking" existe.
        // Si existe, asigna su valor a la variable $gUsuario.
        // Si NO existe, asigna una cadena vacía ('') a $gUsuario para evitar errores.
        $gUsuario = isset($_COOKIE["usuario_parking"]) ? $_COOKIE["usuario_parking"]: '';

        echo '
            <form method="post">
            Usuario: <input type="text" name="usuario" value="' . htmlspecialchars($gUsuario) . '" required><br><br>
            Contraseña: <input type="password" name="password" required><br><br>
            <input type="submit" value="Entrar">
            </form>
            ';
        exit; 
    }

    // Si enviaron formulario → validar login
    $nombre = trim($_POST['usuario'] ?? '');
    $contrasena = trim($_POST['password'] ?? '');

    $usuario = new Usuario(); // INSTANCIAMOS EL OBJETO USUARIO (usuario.php)

    // VAMOS A USUARIO DENTRO AL METODO alidarUsuario($nombre, $contrasena)
    // Y EL RESULTADO LO GUARDAMOS LA VARIABLE $rresultado.
    $resultado = $usuario->validarUsuario($nombre, $contrasena); 


    if ($resultado) { // SI EN LA VARIABLE EXISTEL USUARIO ESTA ENTRA HACE LA COOKIE
                      // (GUARDA EL USUARIO Y A LOS 2 DIAS SE CIERRA SESION)
                      // Y TE REDIRIGE A ESTA MISMA PAGINA Y SE ACTIVA EL main()

        $_SESSION["usuario"] = $nombre;

        // setcookie() crea una cookie en el navegador.
        // "suario_parking" es el nombre de la cookie.
        // $nombre es el valor que guardará al recibirlo por POST.
        // time() + 604800 --> indica la duración: ahora 1 dia (86400 segundos) x 2.
        // "/" --> se aplica a todo el proyecto.
        setcookie("usuario_parking", $nombre, time() + (10), "/");
        header("Location: index.php");
        exit;
    } else { // SI NO SE VALIDA TE VUELVE A MOSTRAR EL FORMULARIO DE INICIO
             // DE SESION.
        echo "<p style='color:red;'>Usuario o contraseña incorrectos</p>";
        echo '
            <form method="post">
                Usuario: <input type="text" name="usuario"><br><br>
                Contraseña: <input type="password" name="password"><br><br>
                <button type="submit">Entrar</button>
            </form>
        ';
        exit;
    }
}

// SI YA ESTÁ LOGUEADO CARGA EL MVC NORMAL 

// TRAGEMOS EL CONTROLLER PARA TRABAJAR CON EL
require_once "controller/Controller.php";

// INSTANCAMOS EL OBJETO CONTROLLER. (controller.php)
$controller = new Controller();

// VAMOS A CONTROLLER -> y dentro al metodo main()
$controller->main();
