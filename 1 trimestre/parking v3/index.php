<?php
session_start(); 
require_once "model/Usuario.php"; 
if (!isset($_COOKIE['tema'])) {
    setcookie('tema', 'claro', time() + (86400 * 7), "/"); 
    $_COOKIE['tema'] = 'claro'; 
}

if (isset($_GET['cambiar_tema'])) {
    $nuevo_tema = ($_COOKIE['tema'] == 'claro') ? 'oscuro' : 'claro';
    setcookie('tema', $nuevo_tema, time() + (86400 * 7), "/"); 
    $_COOKIE['tema'] = $nuevo_tema;
    header("Location: index.php"); 
    exit;
}

if (!isset($_SESSION["usuario"])) {


    if (!isset($_POST["usuario"])) {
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

    $nombre = trim($_POST['usuario'] ?? '');
    $contrasena = trim($_POST['password'] ?? '');

    $usuario = new Usuario(); 
    $resultado = $usuario->validarUsuario($nombre, $contrasena); 


    if ($resultado) { 
        $_SESSION["usuario"] = $nombre;

        setcookie("usuario_parking", $nombre, time() + (10), "/");
        header("Location: index.php");
        exit;
    } else {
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
require_once "controller/Controller.php";
$controller = new Controller();
$controller->main();
