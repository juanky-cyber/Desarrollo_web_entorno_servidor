<?php
/**
 * Clase Conexion
 * --------------
 * Encapsula la creación de un objeto PDO para conectarse a la base de datos.
 * Usamos un método estático porque no necesitamos instanciar esta clase:
 * simplemente llamamos a Conexion::conectar() desde cualquier sitio.
 */
class Conexion {

    /**
     * Método estático para obtener una conexión PDO.
     * Si la conexión falla, capturamos la excepción y detenemos la ejecución con un mensaje de error.
     */
    public static function conectar() {
        try {
            // Creamos un nuevo objeto PDO con:
            // - host: localhost
            // - base de datos: cartas
            // - charset: utf8mb4 (recomendado)
            // - usuario: root
            // - contraseña: root (ajústalo a tu entorno real)
            $pdo = new PDO(
                "mysql:host=localhost;dbname=cartas;charset=utf8mb4",
                "root",
                "root"
            );

            // Activamos el modo de errores por excepción para detectar problemas fácilmente.
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            return $pdo;

        } catch (PDOException $e) {
            // Si algo falla, detenemos el script y mostramos el mensaje de error.
            // En un proyecto real, se podría loguear en lugar de mostrarlo.
            die("Error al conectar: " . $e->getMessage());
        }
    }
}
