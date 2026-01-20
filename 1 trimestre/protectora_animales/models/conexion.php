<?php
class Conexion {
    private static ?PDO $instancia = null;

    public static function conectar(): PDO {
        if (self::$instancia === null) {
            self::$instancia = new PDO(
                "mysql:host=localhost;dbname=protectora;charset=utf8",
                "root",
                "root"
            );
            self::$instancia->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }
        return self::$instancia;
    }
}
