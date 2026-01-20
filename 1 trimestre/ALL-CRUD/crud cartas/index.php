<?php
/**
 * index.php
 * ---------
 * Este archivo es el punto de entrada de la aplicación.
 * Normalmente el navegador siempre carga este archivo.
 * Aquí solamente creamos el controlador y llamamos a su método main().
 */
require_once __DIR__ . "/controller/controller.php";

// Creamos una instancia del controlador
$controller = new Controller();
// Ejecutamos el flujo principal de la aplicación
$controller->main();
