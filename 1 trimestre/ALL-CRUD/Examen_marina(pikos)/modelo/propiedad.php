<?php
class Propiedad{
    private $id;
    private $nombre;
    private $precioBase;

    public function __construct($id = null, $nombre = null, $precioBase = null) {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->precioBase = $precioBase;
    }

    public function getId(){return $this -> id;}
    public function getNombre(){return $this -> nombre;}
    public function getPrecioBase(){return $this -> precioBase;}

    public function setId($id){$this -> id = $id;}
    public function setnombre($nombre){$this -> nombre = $nombre;}
    public function setPrecioBase($precioBase){$this -> precioBase = $precioBase;}

    public static function propiedades($id){
        $pdo = Conexion::conectar();

        $stmt = $pdo -> prepare("SELECT nombre from propiedades where jugador_id =:id");

        $stmt -> execute([
            ":id" => $id
        ]);

        return $stmt -> fetchAll(PDO::FETCH_ASSOC);
    }

    public static function valorPropiedades($id){
        $pdo = Conexion::conectar();

        $stmt = $pdo -> prepare("SELECT SUM(precio) as dinero from propiedades where jugador_id =:id");

        $stmt -> execute([
            ":id" => $id
        ]);
        
        $precio = $stmt -> fetch(PDO::FETCH_ASSOC);

        return $precio["dinero"];
    }

    public static function propiedadPropietario($nombre, $id){
        $pdo = Conexion::conectar();

        $stmt = $pdo -> prepare("SELECT nombre from propiedades where nombre = :nombre and jugador_id = :id");

        $stmt -> execute([
            ":nombre" => $nombre,
            ":id" => $id
        ]);

        $propiedad = $stmt -> fetchAll(PDO::FETCH_ASSOC);

        if(count($propiedad) == 1){
            return true;
        } else {
            return false;
        }
    }

    public static function cambiarDueño($id, $nombre){
        $pdo = Conexion::conectar();

        $stmt = $pdo -> prepare("UPDATE propiedades set jugador_id = :id where nombre = :nombre");
        
        if ($stmt -> execute([
            ":nombre" => $nombre,
            ":id" => $id
        ])){
            return true;
        } else {
            return false;
        }

    }

    public static function precioPropiedad($nombre){
        $pdo = Conexion::conectar();

        $stmt = $pdo -> prepare("SELECT precio from propiedades where nombre like :nombre");

        $stmt -> execute([
            ":nombre" => $nombre
        ]);

        $precio = $stmt -> fetch(PDO::FETCH_ASSOC);

        return $precio["precio"];
    }
}
?>