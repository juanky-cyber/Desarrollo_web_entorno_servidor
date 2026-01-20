<?php
$controllerName = $_GET['controller'] ?? 'animal';
$action         = $_GET['action'] ?? 'index';

switch ($controllerName) {
    case 'animal':
        require_once __DIR__ . '/controllers/AnimalController.php';
        $controller = new AnimalController();
        break;

    default:
        die('Controlador no válido');
}

if (!method_exists($controller, $action)) {
    die('Acción no válida');
}

$controller->$action();
