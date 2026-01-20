<?php

require_once __DIR__ ."/conexion.php";
require_once __DIR__ ."/Jugador.php";
require_once __DIR__ ."/Propiedad.php";

class Model {

    private $conexion;

        public function __construct() {
            $this->conexion = Conexion::conectar();
        }

        public function buscarJugador($nombre){
            $stmt = $this->conexion->prepare("SELECT * FROM jugadores WHERE nombre = :nombre");
            $stmt->execute([
                ":nombre" => $nombre
            ]);

            while ($fila = $stmt->fetch(PDO::FETCH_ASSOC)) {
                return new Jugador( 
                    $fila["id"],
                    $fila["nombre"],
                    $fila["dinero"]
                );
            }

            return null;
        }
        

        public function listarJugadores(){
            $stmt = $this->conexion->query("SELECT * FROM jugadores");
            $lista = [];
        
            while ($fila = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $lista[] = new Jugador(
                    $fila["id"],
                    $fila["nombre"],
                    $fila["dinero"]
                );
            }
            return $lista;
        }

        public function propiedadesJugador(){
            $stmt = $this->conexion->query("SELECT nombre 
            from propiedades p
            join jugadores j on j.id = p.jugador_id;
            ");

            $lista = [];

            while ($fila = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $lista[] = new Propiedad(
                    $fila["id"],
                    $fila["nombre"],
                    $fila["precio"]
                );
            }
            return $lista;
        }
        
        public function patrimonioJugador(){
            $stmt = $this->conexion->query("SELECT sum(dinero,precio_base) as patrimonio  
            from propiedades p
            join jugadores j on j.id = p.jugador_id;
            ");

            $lista = [];

            while ($fila = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $lista[] = new Propiedad(
                    $fila["id"],
                    $fila["nombre"],
                    $fila["patrimonio"]
                );
            }
            return $lista;
        }
        
        public function buscarPropiedad($nombre){
            $stmt = $this->conexion->prepare("SELECT * FROM propiedades WHERE nombre = :nombre");
            $stmt->execute([
                ":nombre" => $nombre
            ]);

            while ($fila = $stmt->fetch(PDO::FETCH_ASSOC)) {
                return new Propiedad(
                    $fila["id"],
                    $fila["nombre"],
                    $fila["precio"]
                );
            }
            return null;
        }

        public function venderPropiedad($nombre,$nuevoPropietario){
            $stmt = $this->conexion->prepare("UPDATE propiedades SET jugador_id = :id WHERE id = :id");
            $stmt->execute([
                ":nombre" => $nombre,
                ":id" => $nuevoPropietario
            ]);
        }
        
        public function actualizarDinero($nombre,$dinero){
            $stmt = $this->conexion->prepare("UPDATE jugadores SET dinero = :dinero WHERE dinero = :dinero");
            $stmt->execute([
                ":nombre" => $nombre,
                ":dinero" => $dinero
            ]);
        }
        public function transferirPropiedad($nombre,$nuevoPropietario){
            $stmt = $this->conexion->prepare("UPDATE propiedades SET jugador_id = :id WHERE id = :id");
            $stmt->execute([    
            ":nombre" => $nombre,
            ":id" => $nuevoPropietario
        ]);
        
        }

}