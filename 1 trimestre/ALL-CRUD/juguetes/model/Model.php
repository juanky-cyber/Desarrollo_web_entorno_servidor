<?php
require_once __DIR__ . "/Juguete.php";
require_once __DIR__ . "/Conexion.php"; 

class Model {

    private $conexion;

    public function __construct() {
        $this->conexion = Conexion::conectar();
    }

    public function crearJuguete($juguete) {
        
        try {
            $stmt = $this->conexion->prepare(
                "INSERT INTO juguete (nombre, categoria, cantidad, descripcion) VALUES (:nombre, :categoria, :cantidad, :descripcion)"
            );
            $stmt->execute([
                ":nombre" => $juguete->getNombre(),
                ":categoria" => $juguete->getCategoria(),
                ":cantidad" => $juguete->getCantidad(),
                ":descripcion" => $juguete->getDescripcion()
            ]);

        } catch (PDOException $e) { // ESTE TRY CATCH ES PARA QUE NO SE DUPLIQUEN LOS DATOS
                                    // AL RECARGAR LA PAGINA.
            if ($e->getCode() == 23000) {
                return "DUPLICATE";
            }
            return "ERROR";
        }
    }

    public function listarJuguetes() {
        $stmt = $this->conexion->query("SELECT * FROM juguete");

        $juguetes = [];
        while ($fila = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $juguetes[] = new Juguete(
                $fila["id"],
                $fila["nombre"],
                $fila["categoria"],
                $fila["cantidad"],
                $fila["descripcion"]
            );
        }
        return $juguetes;

    }
    public function consultarJuguete($nombre) {
        $stmt = $this->conexion->prepare("SELECT * FROM juguete WHERE nombre = :nombre");
        $stmt->execute([
            ":nombre" => $nombre
        ]);
        while ($fila = $stmt->fetch(PDO::FETCH_ASSOC)) {
            return new Juguete (
                $fila["nombre"],
                $fila["categoria"],
                $fila["cantidad"],
                $fila["descripcion"]
            );
        }
        return null;
    }
    public function editarJuguete($juguete) {
        $stmt = $this->conexion->prepare(
            "UPDATE juguete SET nombre = :nombre, categoria = :categoria, cantidad = :cantidad, descripcion = :descripcion WHERE nombre = :nombre"
        );
        $stmt->execute([
            ":nombre" => $juguete->getNombre(),
            ":categoria" => $juguete->getCategoria(),
            ":cantidad" => $juguete->getCantidad(),
            ":descripcion" => $juguete->getDescripcion()
        ]);

        return $stmt-> rowCount() > 0;

    }
    public function eliminarJuguete($id) {
        $stmt = $this->conexion->prepare("DELETE FROM juguete WHERE id = :id");
        $stmt->execute([
            ":id" => $id
        ]);
        return $stmt-> rowCount() > 0;
    }

}