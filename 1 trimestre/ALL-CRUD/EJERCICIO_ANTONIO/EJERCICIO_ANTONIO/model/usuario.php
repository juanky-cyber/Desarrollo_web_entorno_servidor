<?php

require_once("conexion.php");

class Usuario  {
    private $conexion;

    public function __construct() {
        $this->conexion = Conexion::conectar();
    }

    public function validarUsuario($usuario, $password) {
        $passwordMD5 = md5($password); //Convierte la contraseña en MD5 para mayor seguridad.
        $stmt = $this->conexion->prepare("SELECT * FROM usuarios WHERE usuario=? AND password=?");
        $stmt->execute([
            $usuario,
            $passwordMD5
        ]); 

        // Comprueba si la consulta a la base de datos encontró al menos una fila (un resultado).
        // Si encuentra una fila, devuelve true.
        // Si no encuentra filas, devuelve false.
        return $stmt->fetch() ? true : false; 
    }
}

?>