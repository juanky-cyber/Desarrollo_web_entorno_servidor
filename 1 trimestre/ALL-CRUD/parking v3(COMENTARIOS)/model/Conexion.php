<?php

// --> CLASE PARA CONECTARSE A LA BASE DE DATOS.
// SOLO CAMBIAR dbname=parking_db POR EL NOMBRE
// DE LA BASE DE DATOS QUE SEA Y CONTRASENA "root"
// QUE USAS EN LA BASE DE DATOS. 
class Conexion {

    // Método estático que devuelve una conexión PDO lista para usar
    public static function conectar() {
        try {
            // Creamos un nuevo objeto PDO para conectarnos a MySQL
            $pdo = new PDO(
                "mysql:host=localhost;dbname=parking_db;charset=utf8mb4", // DSN: tipo, servidor, BD y charset
                "root",      // usuario de MySQL
                "root"           // contraseña (vacía en XAMPP por defecto)
            );

            // Configuramos PDO para que lance excepciones si ocurre algún error
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Devolvemos el objeto PDO ya configurado
            return $pdo;

        } catch (PDOException $e) {
            // Si ocurre un error en la conexión, se muestra el mensaje y el script termina
            die("Error al conectar: " . $e->getMessage());
        }
    }
}
?>