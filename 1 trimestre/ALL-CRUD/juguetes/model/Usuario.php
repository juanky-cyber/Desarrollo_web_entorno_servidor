<?php
require_once __DIR__ . "/Conexion.php";

class Usuario {

    private $conexion;

    public function __construct() {
        $this->conexion = Conexion::conectar();
    }

    public function validarUsuario($usuario, $password) {

        $passwordMD5 = md5($password);
        $stmt = $this->conexion->prepare("SELECT * FROM usuarios WHERE usuario=? AND password=?");
        $stmt->execute([
            $usuario, 
            $passwordMD5
        ]);
        
        return $stmt->fetch() ? true : false;
    }

}