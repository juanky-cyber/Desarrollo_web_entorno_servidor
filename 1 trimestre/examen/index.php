<?php

session_start(); 
require_once "model/Jugador.php";
require_once __DIR__ . "/controller/Controller.php";

/* INICIO SESION POR TXT

<form action="subir.php" method="post" enctype="multipart/form -data">
    <p><input type="hidden" name="MAX_FILE_SIZE" value="30000">
        <input type="file" name="archivo"></p>
    <button >Subir </button >
</form >

if (!isset($_SESSION["usuario"])) {
    ?>
    <form method="post" enctype="multipart/form-data">
        <input type="file" name="imagen">
        <input type="submit" value="Subir">
    </form>
    <?php
    echo $_FILES['imagen']['name'];
    if ($_FILES["usuario"]["error"] !== UPLOAD_ERR_OK) {
        echo "Error en la subida.";
    } elseif ($_FILES["usuario"]["size"] > 1000000) {
            echo "Archivo demasiado grande.";
    } elseif ($_FILES["usuario"]["type"] !== "image/jpeg") {
            echo "Solo JPG permitido.";
    } else {
        move_uploaded_file($_FILES["usuario"]["tmp_name"], "uploads/" .
        $_FILES["usuario"]["name"]);
    }

    $archivo = fopen("usuario.txt", "r");
    if $archivo['nombre'] = "Ana" || "Luis" || "Marta"{

    }
<?php
if (!isset($_GET["img"])) {
    header("HTTP /1.0 404 Not Found");
    exit("No se ha indicado imagen.");
}
$ruta = "../ uploads/fotos/" . basename($_GET["img"]);
if (! file_exists($ruta)) {
    header("HTTP /1.0 404 Not Found");
    exit("Imagen no encontrada");
}
header("Content -Type: " . mime_content_type($ruta));
readfile($ruta);
?>

}
*/

$controller = new Controller();

$controller->main();

?>