<?php
require_once __DIR__ . "/usuario.php";

class Alumno extends Usuario {
    private $curso;

    public function __construct($nombre = null, $email = null, $password = null, $curso = null) {
        parent::__construct($nombre, $email, $password);
        $this->curso = $curso;
    }

    public function getCurso() { return $this->curso; }
    public function setCurso($curso) { $this->curso = $curso; }

    public function agregar() {
        $pdo = Conexion::conectar();
        $stmt = $pdo->prepare(
            "INSERT INTO alumnos (nombre, email, password, curso)
             VALUES (:nombre, :email, :password, :curso)"
        );
        $stmt->execute([
            ':nombre' => $this->getNombre(),
            ':email' => $this->getEmail(),
            ':password' => $this->getPassword(),
            ':curso' => $this->curso
        ]);
    }

    public static function listar() {
        $pdo = Conexion::conectar();
        $stmt = $pdo->query("SELECT * FROM alumnos");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function eliminar($id) {
        $pdo = Conexion::conectar();
        $stmt = $pdo->prepare("DELETE FROM alumnos WHERE id = :id");
        $stmt->execute([':id' => $id]);
    }
}
