<?php
 session_start();
// Solo establecer cookie si el usuario elige un color

if($_SESSION['color']=="rojo"){
     $_SESSION['color'] = "red";
}

if($_SESSION['color']=="azul"){
     $_SESSION['color'] = "blue";
}


if($_SESSION['color']=="verde"){
     $_SESSION['color'] = "green";
}


?>

<html>
	<head>
		<title> Ejercicio 3 </title>
	</head>
	<body style="background-color: <?php echo($_SESSION['color'])  ?>">
            <p>Hola <?php echo($_SESSION['usuario'])  ?>, eres de <?php echo($_SESSION['ciudad']) ?></p>
	</body>
</html>