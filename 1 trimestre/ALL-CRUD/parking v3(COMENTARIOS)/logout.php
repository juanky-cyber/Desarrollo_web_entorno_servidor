<?php
session_start(); // INICIAR SESION
session_destroy(); // CERRAR SESION
header("Location: index.php");
// TE LLEVA A index.php AL FORMULARIO DE SESION.
