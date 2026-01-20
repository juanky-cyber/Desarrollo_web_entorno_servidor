<?php


class View {

    public function header() {
        echo "<p style=\"font-size: 30px;\">Hola, " . $_SESSION["usuario"] . "</p>";                                                     //     MUESTRA EL USURIO
        echo "<a href='logout.php'>Cerrar sesión</a><hr>";
    }
    

    public function mostrarMensaje($mensaje){
        echo "<p>$mensaje</p>";
    }

    public function listarJuguetes($juguetes) {
        echo "<h3> Listado Juguetes <h3>";
        foreach ($juguetes as $juguete) {
            echo "<li>".$juguete->getId()." - ".$juguete->getNombre()." - ".$juguete->getCategoria()." - ".$juguete->getCantidad()." - ".$juguete->getDescripcion()."</li>";
        }

    }
    public function formularioCrearJuguete() {
        echo '
            <h3>Crear Juguete<h3>
            <form method="post">
                <input type="hidden" name="accion" value="crear">
                Nombre: <input type="text" name="nombre" required>
                Categoria: <input type="text" name="categoria" required>
                Cantidad: <input type="number" name="cantidad" required>
                Descripcion: <input type="text" name="descripcion" required>
                <button>Crear</button>
            </form><hr>';
            
    }
    public function formularioConsultarJuguete() {
        echo '
            <h3>Consultar Juguete</h3>
            <form method="post">
                <input type="hidden" name="accion" value="consultar">
                Id de juguete: <input type="number" name="id" required>
                <button>Consultar</button>
            </form><hr>';
    }
    public function editarJuguete() {
        echo '
            <h3>Editar Juguete<h3>
            <form method="post">
                <input type="hidden" name="accion" value="editar">
                Nombre: <input type="text" name="nombre" required>
                Categoria: <input type="text" name="categoria" required>
                Cantidad: <input type="number" name="cantidad" required>
                Descripcion: <input type="text" name="descripcion" required>
                <button>Editar</button>
            </form><hr>';
    }
    public function eliminarJuguete() {
        echo '
            <h3>Eliminar Juguete</h3>
            <form method="post">
                <input type="hidden" name="accion" value="eliminar">
                Id de juguete: <input type="number" name="id" required>
                <button>Eliminar</button>
            </form><hr>';
    }
    public function mostrarJuguete($juguete) {
        echo "<h3>Datos del juguete</h3>";
        echo "<p>Nombre: ".$juguete->getNombre()."</p>";
        echo "<p>Categoria: ".$juguete->getCategoria()."</p>";
        echo "<p>Cantidad: ".$juguete->getCantidad()."</p>";
        echo "<p>Descripcion: ".$juguete->getDescripcion()."</p>";
    }


}