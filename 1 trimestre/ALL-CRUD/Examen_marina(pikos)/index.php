<?php
    session_start();
    require(__DIR__."/controlador/controlador.php");

    $accion = $_GET['a'] ?? "login";

    $instancia = new Controlador();

    $instancia -> $accion();
?>