<?php
    require_once(__DIR__."/conexion.php");

class Jugador {

    private $id;
    private $nombre;
    private $dinero;

    public function __construct($id = null, $nombre = null, $dinero = null) {
        $this->id = $id;
        $this->nombre = $nombre;      
        $this->dinero = $dinero;   
    }

    public function getId(){return $this -> id;}
    public function getNombre(){return $this -> nombre;}
    public function getDinero(){return $this -> dinero;}

    public function setId($id){$this -> id = $id;}
    public function setNombre($nombre){$this -> nombre = $nombre;}
    public function setDinero($dinero){$this -> dinero = $dinero;}

    public static function buscarJugador($nombre){
        $pdo = Conexion::conectar();

        $stmt = $pdo -> prepare("SELECT nombre from jugadores where nombre=:nombre");

        $stmt -> execute([":nombre" => $nombre]);

        $usuario = $stmt -> fetchAll(PDO::FETCH_ASSOC);

        if(count($usuario) == 1){
            return true;
        } else{
            return false;
        }
    }

    public static function listaJugadores(){
        $pdo = Conexion::conectar();

        $stmt = $pdo -> prepare("SELECT id, nombre from jugadores");

        $stmt -> execute();

        return $stmt -> fetchAll(PDO::FETCH_ASSOC);
    }

    public static function dineroPatrimonio($id){
        $pdo = Conexion::conectar();

        $stmt = $pdo -> prepare("SELECT dinero from jugadores where id =:id");

        $stmt -> execute([
            ":id" => $id
        ]);

        $precio = $stmt -> fetch(PDO::FETCH_ASSOC);

        return $precio["dinero"];
    }

    public static function restarDinero($precio,$id){
        $pdo = Conexion::conectar();

        $stmt = $pdo -> prepare("UPDATE jugadores set dinero = :dinero where id = :id");
        
        if($stmt -> execute([
            ":dinero" => (Jugador::dineroPatrimonio($id) - $precio),
            ":id" => $id
        ])){
            return true;
        } else {
            return false;
        }
    }

    public static function sumarDinero($precio,$id){
        $pdo = Conexion::conectar();

        $stmt = $pdo -> prepare("UPDATE jugadores set dinero = :dinero where id = :id");

        if($stmt -> execute([
            ":dinero" => (Jugador::dineroPatrimonio($id) + $precio),
            ":id" => $id
        ])){
            return true;
        } else {
            return false;
        }
    }
}
?>