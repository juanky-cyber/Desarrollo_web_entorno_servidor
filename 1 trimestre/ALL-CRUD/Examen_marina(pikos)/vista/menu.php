<?php
echo "<h1>USUARIO CONETADO: " . $_SESSION["user"] . "</h1>";
?>
<a href="index.php?a=logout">Logout</a>
<br><br>
<hr>
<?php
for ($i = 0; $i < count($listaJugadores) ; $i++){
    echo "<br><p><b>" . $listaJugadores[$i]["nombre"] ."</b></p>";
    echo "<p>Dinero: " . $dinero[$i] . "</p>";
    echo "<p>Patrimonio: " . $patrimonio[$i] . "</p>";
    echo "<p>Propiedades: ";
    for($a = 0; $a < count($listaPropiedades[$i]) ; $a++){
        echo  $listaPropiedades[$i][$a]["nombre"] . ", ";
    }
    echo "</p><hr>";
}
?>