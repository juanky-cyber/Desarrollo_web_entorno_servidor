<?php
$error = $e ?? "";
?>

<h1>Realizar Venta</h1>

<form action="index.php?a=menu" method="post">
    <label for="vendedor">Vendedor</label>
    <select name="vendedor" id="vendedor">
    <?php
        for ($i = 0; $i < count($listaJugadores) ; $i++){
            echo "<option value=". $listaJugadores[$i]["id"] .">". $listaJugadores[$i]["nombre"] ."</option>";
        }
    ?>
    </select>

    <br><br>

    <label for="comprador">Comprador</label>
    <select name="comprador" id="comprador">
    <?php
        for ($i = 0; $i < count($listaJugadores) ; $i++){
            echo "<option value=". $listaJugadores[$i]["id"] .">". $listaJugadores[$i]["nombre"] ."</option>";
        }
    ?>
    </select>

    <br><br>

    <input type="text" name="propiedad" id="propiedad">

    <br><br>
        
    <input type="submit" placeholder="Enviar">
</form>

<?php

echo $error
?>