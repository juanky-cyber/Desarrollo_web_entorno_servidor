<?php
    session_start();
    $metodo=$_SERVER['REQUEST_METHOD']??'GET';
    
    

   $_SESSION['usuario'] = $_POST['nombre'];
   $_SESSION['ciudad'] =  $_POST['ciudad'];
   $_SESSION['color'] =  $_POST['color'];