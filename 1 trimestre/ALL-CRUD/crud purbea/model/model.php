<?php
require_once __DIR__ ."/conexion.php";
require_once __DIR__ ."/moneda.php";


class Model {
    private $conexion;

    public function __construct() {
        $this->conexion = Conexion::conectar();
    }
//create
    public function crearMoneda($moneda) {
        try{ 
            $stmt = $this->conexion->prepare("
            INSERT INTO monedas (valor, pais)
            VALUES (:valor, :pais)");                                                         //private $id;private $valor;private $pais;
            $stmt->execute([
                ':valor' => $moneda->getValor(),
                ':pais'=> $moneda->getPais()
            ]);
        }catch (PDOException $e){
            if($e->getCode() == 23000) {
                return "DUPLICATE";
            }
            return $e->getLine();
        }
        return true;
    
    }
//READ
    public function mostrarDatosMoneda($id){
        $stmt = $this->conexion->prepare("SELECT * FROM monedas 
                                         WHERE id = :id");
        $stmt->execute([
            ':id' => $id
        ]);
        while ($fila = $stmt->fetch(PDO::FETCH_ASSOC)) {
            return new Moneda(
                $fila["id"],
                $fila["valor"],
                $fila["pais"]
            );
        }
    }
// DELETE
    public function eliminarMoneda($id) {
        $stmt = $this->conexion->prepare("DELETE FROM monedas WHERE id = :id");
        $stmt->execute([
            ':id'=>$id
        ]);
    }
//UPDATE
    public function cambiarValor($id, $nuevoValor) {
        $stmt = $this->conexion->prepare("
        UPDATE monedas SET valor = :valor WHERE id = :id");
        $stmt->execute([
            ':id' => $id,
            ':valor' => $nuevoValor
        ]);
    }

    public function listadoMonedas() {
        $stmt = $this->conexion->query("SELECT * FROM monedas");
        $lista = [];
        while($fila = $stmt->fetch(PDO::FETCH_ASSOC)){
            $lista[] = new Moneda(
                $fila["id"],
                $fila["valor"],
                $fila["pais"]
            );
        }
        return $lista;
    }
}


?>