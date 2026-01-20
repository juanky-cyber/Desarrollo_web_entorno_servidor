<?php
session_start();
require_once ("model/usuario.php");

if(!isset($_SESSION['usuario'])) {

    if(!isset($_POST['usuario'])) {
        echo "
            <form method='post'>
                Usuario: <input type='text' name='usuario' required><br><br>
                Contraseña: <input type='password' name='password' required><br><br>
                <input type='submit' value='entrar'>
            </form>";
        exit;
    }

    $nombre = $_POST['usuario'];
    $password = $_POST['password'];
    
    $usuario = new Usuario();
    
    if($usuario->validarUsuario($nombre, $password)) {
        $_SESSION['usuario'] = $nombre;
        header("Location: index.php");
        exit;
    } else {
        echo "<p style='color:red;'>Usuario o contraseña incorrectos</p>";
        echo "
            <form method='post'>
                Usuario: <input type='text' name='usuario'><br><br>
                Contraseña: <input type='password' name='password'><br><br>
                <button type='submit'>Entrar</button>
            </form>
        ";
        exit;
    }
}



require_once ("controller/controller.php");

$controller = new Controller();

$controller->main();

