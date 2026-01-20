<?php
require_once('conexion.php');
require_once('dinosaurio.php');

class Modelo {
    
    private $conexion;

    public function __construct() {
        $this->conexion = Conexion::conectar();
    }
    public function registrar_dinosaurio(Dinosaurio $dino) {
        $stmt = $this->conexion->prepare(
            "INSERT INTO dinosaurio (nombre, patas, tipo) 
            VALUES (:nombre, :patas, :tipo)"
        );
        $stmt->execute([
            ":nombre" => $dino->getNombre(),
            ":patas" => $dino->getPatas(),
            ":tipo" => $dino->getTipo()
        ]);
    }
    
    public function eliminar_dinosaurio($id) {
        $stmt = $this->conexion->prepare(
            "DELETE FROM dinosaurio WHERE id = :id"
        );
        $stmt->execute([
            ":id" => $id
        ]);
    }

    public function mostrar_dinosaurio() {
    $stmt = $this->conexion->query("SELECT * FROM dinosaurio");
    $filas = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $dinosaurios = [];
    foreach($filas as $fila) {
        $dinosaurios[] = new Dinosaurio(
            $fila["nombre"],
            $fila["patas"],
            $fila["tipo"]
        );
    }
    
    return $dinosaurios;
}

    public function editar_dinosaurio(Dinosaurio $dino) {
        $stmt = $this->conexion->prepare(
            "UPDATE dinosaurio SET patas = :patas WHERE id = :id"
        );
        $stmt->execute([
            ":patas" => $dino->getPatas(),
            ":id" => $dino->getId()
        ]);
    }

    public function obtener($id) {
        $stmt = $conexion->prepare("SELECT * FROM dinosaurio WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $datos = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($datos) {
            $dino = new Dinosaurio();
            $dino->setId($datos['id']);
            $dino->setNombre($datos['nombre']);
            $dino->setPatas($datos['patas']);
            $dino->setTipo($datos['tipo']);
            return $dino;
        }
        return null;
    }
}


