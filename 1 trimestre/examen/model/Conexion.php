<?php

class Conexion {

    public static function conectar() {
        try {
            $pdo = new PDO(
                "mysql:host=localhost;dbname=monopoly;charset=utf8mb4",
                "root", 
                "root"           
            );

            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            return $pdo;

        } catch (PDOException $e) {
            die("Error al conectar: " . $e->getMessage());
        }
    }
}
?>