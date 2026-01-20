<?php
require_once('controller/controller.php');

$datos = [];
$errores = [];

$controller = new Controller();

if ($_SERVER['REQUEST_METHOD'] === "POST") {

    $id = trim($_POST['id'] ?? '');
    $nombre = trim($_POST["nombre"] ?? '');

    if (!is_string($nombre) || mb_strlen($nombre) < 3) {
        $errores["nombre"] = "El nombre tiene que tener al menos 3 caracteres";
    } else {
        $datos["nombre"] = htmlspecialchars($nombre,ENT_QUOTES,'UTF-8');;
    }

    $patas = trim($_POST["patas"] ?? '');

    if (!is_numeric($patas) || $patas < 2) {
        $errores["patas"] = "Tiene que tener al menos 2 patas";
    } else {
        $datos["patas"] = (int)$patas;
    }

    $tipo = trim($_POST["tipo"] ?? '');

    if (!is_string($tipo) || mb_strlen($tipo) < 3) {
        $errores["tipo"] = "El tipo tiene que tener al menos 3 caracteres";
    } else {
        $datos["tipo"] = htmlspecialchars($tipo,ENT_QUOTES,'UTF-8');
    }

    if ($errores) {
        echo 'Errores encontrados';

    } else {
        if (empty($id)) {
            $controller->registrar_Dinosaurio($datos["nombre"], $datos["patas"], $datos["tipo"]);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>TIENDA DINOSAURIO</title>
<link rel="stylesheet" href="estilos/css.css">
</head>
<body>
    <form method="post">
        <label for="nombre" name="nombre" id="nombre">Nombre</label>
        <input type="text" name="nombre" required>
        <?php if (isset($errores['nombre'])): ?>
            <span class="error"><?= $errores['nombre'] ?></span>
        <?php endif; ?>
        <label for="patas" name="patas" id="patas">Patas</label>
        <input type="number" name="patas" required>
        <?php if (isset($errores['patas'])): ?>
            <span class="error"><?= $errores['patas'] ?></span>
        <?php endif; ?>
        <label for="tipo" name="tipo" id="tipo">Tipo</label>
        <input type="text" name="tipo" required>
        <?php if (isset($errores['tipo'])): ?>
            <span class="error"><?= $errores['tipo'] ?></span>
        <?php endif; ?>

        <input type="submit">
    </form>
    <?php $controller->mostrar_dinosaurio(); ?>
</body>
</html>