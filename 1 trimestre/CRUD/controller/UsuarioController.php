<?php
require_once __DIR__ . "/../model/usuario.php";
require_once __DIR__ . "/../model/alumno.php";
require_once __DIR__ . "/../model/profesor.php";

class UsuarioController {
    public function index() {
        if (isset($_POST['crear_usuario'])) {
            $usuario = new Usuario($_POST['nombre_u'], $_POST['email_u'], $_POST['password_u']);
            $usuario->agregar();
        }

        if (isset($_POST['crear_alumno'])) {
            $alumno = new Alumno(
                $_POST['nombre_a'],
                $_POST['email_a'],
                $_POST['password_a'],
                $_POST['curso_a']
            );
            $alumno->agregar();
        }

        if (isset($_POST['crear_profesor'])) {
            $profesor = new Profesor(
                $_POST['nombre_p'],
                $_POST['email_p'],
                $_POST['password_p'],
                $_POST['departamento_p']
            );
            $profesor->agregar();
        }

        if (isset($_GET['eliminar_usuario'])) {
            Usuario::eliminar($_GET['eliminar_usuario']);
        }

        if (isset($_GET['eliminar_alumno'])) {
            Alumno::eliminar($_GET['eliminar_alumno']);
        }

        if (isset($_GET['eliminar_profesor'])) {
            Profesor::eliminar($_GET['eliminar_profesor']);
        }

        $usuarios = Usuario::listar();
        $alumnos = Alumno::listar();
        $profesores = Profesor::listar();

        require __DIR__ . "/../view/home.php";
    }
}
