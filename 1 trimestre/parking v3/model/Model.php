<?php
require_once __DIR__ . "/Coche.php";  
require_once __DIR__ . "/Conexion.php"; 
class Model { 

    private $conexion;
    private $totalPlazas = 10; 

    public function __construct() {
        $this->conexion = Conexion::conectar();
    }

    public function crearCoche($coche) {

        try {
            if ($this->plazasLibres() <= 0) {
                return false;
            }
            $stmt = $this->conexion->prepare("INSERT INTO coches (matricula, modelo, velocidad, url_foto)
                    VALUES (:matricula, :modelo, :velocidad, :url_foto)");
    
            $stmt->execute([ 
                ":matricula"  => $coche->getMatricula(),
                ":modelo" => $coche->getModelo(),        
                ":velocidad" => $coche->getVelocidad(),  
                ":url_foto" => $coche->getUrlFoto()      

            ]);
            return true;

        } catch (PDOException $e) { 
            if ($e->getCode() == 23000) {
                return "DUPLICATE";
            }
            return "ERROR";
        }
    }

    public function mostrarCoche($matricula) {
        $stmt = $this->conexion->prepare("SELECT * FROM coches WHERE matricula = :matricula");
        $stmt->execute([
            ":matricula" => $matricula
        ]);

        while ($fila = $stmt->fetch(PDO::FETCH_ASSOC)) {
            return new Coche(
                $fila["matricula"],
                $fila["modelo"],
                $fila["velocidad"],
                $fila["url_foto"]
            );
        }

        return null;
    }
    public function eliminarCoche($matricula) {
        $stmt = $this->conexion->prepare("DELETE FROM coches WHERE matricula = :matricula");
        $stmt->execute([
            ":matricula" => $matricula
        ]);
    }

    public function cambiarVelocidad($matricula, $nuevaVelocidad) {
        $stmt = $this->conexion->prepare("UPDATE coches SET velocidad = :velocidad WHERE matricula = :matricula");
        $stmt->execute([
            ":velocidad" => $nuevaVelocidad,
            ":matricula" => $matricula
        ]);
    }

    public function consultarVelocidad($matricula) {
        $stmt = $this->conexion->prepare("SELECT velocidad FROM coches WHERE matricula = :matricula");
        $stmt->execute([":matricula" => $matricula]);

        $fila = $stmt->fetch(PDO::FETCH_ASSOC);

        return $fila ? $fila["velocidad"] : null; 
    }


    public function listadoCoches() {
        $stmt = $this->conexion->query("SELECT * FROM coches"); 
        $lista = [];
        while ($fila = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $lista[] = new Coche(
                $fila["matricula"],
                $fila["modelo"],
                $fila["velocidad"],
                $fila["url_foto"]
            );
        }
        return $lista;
    }

    public function plazasLibres() {
        $stmt = $this->conexion->query("SELECT COUNT(*) AS ocupadas FROM coches"); 
        $ocupadas = $stmt->fetch(PDO::FETCH_ASSOC)["ocupadas"];

        return $this->totalPlazas - $ocupadas;
    }

    public function plazasTotales() {
        return $this->totalPlazas;
    }    
}
