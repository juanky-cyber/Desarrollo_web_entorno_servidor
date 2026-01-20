<?php
require_once __DIR__ . "/Conexion.php"; // TRAEMOS PARA TRABAJAR CON EL
                                        // Y COMUNICARNOS.

// ESTA CLASE ES PARA VERIFICAR EL USUARIO ESTA CON EL METODO 
// validarUsuario($usuario, $password) EN LA BASE DE DATOS
// PARA EL LOGIN.
class Usuario {

    private $conexion;

    public function __construct() {
        $this->conexion = Conexion::conectar();
    }

    public function validarUsuario($usuario, $password) {

        // Convertir la contraseña escrita a MD5
        $passwordMD5 = md5($password);
        $stmt = $this->conexion->prepare("SELECT * FROM usuarios WHERE usuario=? AND password=?");
        $stmt->execute([$usuario, $passwordMD5]);


        // Comprueba si la consulta a la base de datos encontró al menos una fila (un resultado).
        // Si encuentra una fila, devuelve true.
        // Si no encuentra filas, devuelve false.
        return $stmt->fetch() ? true : false;
    }

}
// root123 -> ff9830c42660c1dd1942844f8069b74a  (MD5)
