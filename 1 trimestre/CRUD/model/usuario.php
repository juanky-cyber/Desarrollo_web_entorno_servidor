<?php
require_once __DIR__ . "/conexion.php";

class Usuario {
    private $id;
    private $nombre;
    private $email;
    private $password;

    public function __construct($nombre = null, $email = null, $password = null) {
        $this->id = null;
        $this->nombre = $nombre;
        $this->email = $email;
        $this->password = $password;
    }

    public function getId() { return $this->id; }
    public function getNombre() { return $this->nombre; }
    public function getEmail() { return $this->email; }
    public function getPassword() { return $this->password; }

    public function setNombre($nombre) { $this->nombre = $nombre; }
    public function setEmail($email) { $this->email = $email; }
    public function setPassword($password) { $this->password = $password; }

    public function agregar() {
        $pdo = Conexion::conectar();
        $stmt = $pdo->prepare(
            "INSERT INTO usuarios (nombre, email, password) VALUES (:nombre, :email, :password)"
        );
        $stmt->execute([
            ':nombre' => $this->nombre,
            ':email' => $this->email,
            ':password' => $this->password
        ]);
    }

    public static function listar() {
        $pdo = Conexion::conectar();
        $stmt = $pdo->query("SELECT * FROM usuarios");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function eliminar($id) {
        $pdo = Conexion::conectar();
        $stmt = $pdo->prepare("DELETE FROM usuarios WHERE id = :id");
        $stmt->execute([':id' => $id]);
    }
}
