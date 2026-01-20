<?php
$error = $e ?? "";

if(empty($_SESSION["user"])){
?>
<h1>ACCESO AL SISTEMA</h1>
<p>Seleccione un fichero de texto que contenga el nombre del jugador en la primera linea</p>
<form action ="" method = "POST" enctype = "multipart/form-data">
    <input type = "file" name = "texto" />
    <input type = "submit" placeholder="Enviar"/>
    <p><?php echo $error ?></p>
</form>

<?php
} else {
    header("Location:index.php?a=menu");
}
?>