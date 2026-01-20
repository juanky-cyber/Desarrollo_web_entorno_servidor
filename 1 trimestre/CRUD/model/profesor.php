<?php
require_once __DIR__ . "/usuario.php";

class Profesor extends Usuario {
    private $departamento;

    public function __construct($nombre = null, $email = null, $password = null, $departamento = null) {
        parent::__construct($nombre, $email, $password);
        $this->departamento = $departamento;
    }

    public function getDepartamento() { return $this->departamento; }
    public function setDepartamento($departamento) { $this->departamento = $departamento; }

    public function agregar() {
        $pdo = Conexion::conectar();
        $stmt = $pdo->prepare(
            "INSERT INTO profesores (nombre, email, password, departamento)
             VALUES (:nombre, :email, :password, :departamento)"
        );
        $stmt->execute([
            ':nombre' => $this->getNombre(),
            ':email' => $this->getEmail(),
            ':password' => $this->getPassword(),
            ':departamento' => $this->departamento
        ]);
    }

    public static function listar() {
        $pdo = Conexion::conectar();
        $stmt = $pdo->query("SELECT * FROM profesores");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function eliminar($id) {
        $pdo = Conexion::conectar();
        $stmt = $pdo->prepare("DELETE FROM profesores WHERE id = :id");
        $stmt->execute([':id' => $id]);
    }
}
