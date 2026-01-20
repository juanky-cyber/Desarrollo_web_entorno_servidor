<?php

//View tan solo nos va a mostrar cosas, listados, formularios, nada mas, esta es su única función.
//Por eso se llama vista, porque es solo lo que ves en la pantalla.

class View {

    public function mostrarMensaje($mensaje) {
        echo "<p style = 'color:red'>$mensaje</p>";
    }

    //Cuando llamemos a este método, automáticamente lista juguetes.
    public function listarJuguetes($juguetes) {
        echo "<h3>Listado Juguetes: </h3>";
        
        //Recorremos el array que recibimos de juguetes como juguete y mostramos sus atributos.
        foreach($juguetes as $juguete) {
            echo "<li>".$juguete->getNombre()." - ".$juguete->getCategoria()." - ".$juguete->getCantidad()." - ".$juguete->getDescripcion()."</li>"; 
        }
    }

    //Cuando llamemos a este método, automáticamente muestra el formulario.
    public function formularioCrearJuguete() {
        echo "
            <h3>Crear Juguete</h3>
            <form method='post'>
                <input type='hidden' name='accion' value='crear'>
                Nombre: <input type='text' name='nombre' required>
                Categoría: <input type='text' name='categoria' required>
                Cantidad: <input type='number' name='cantidad' required>
                Descripción: <input type='text' name='descripcion' required>
                <button>Crear</button>
            </form><hr>";
    }
    
    //Cuando llamemos a este método, automáticamente muestra el formulario.
    public function consultarJuguete() {
        echo "
            <h3>Consultar Juguete</h3>
            <form method='post'>
                <input type='hidden' name='accion' value='consultar'>
                ID de juguete: <input type='number' name='id' required>
                <button>Consultar</button>
            </form><hr>";
    }

    //Cuando llamemos a este método, automáticamente muestra el formulario.
    public function MostrarJuguete($juguete) {
        echo "<h3>Datos del Juguete</h3>";
        echo "<p>Nombre: ".$juguete->getNombre()."</p>";
        echo "<p>Categoría: ".$juguete->getCategoria()."</p>";
        echo "<p>Cantidad: ".$juguete->getCantidad()."</p>";
        echo "<p>Descripción: ".$juguete->getDescripcion()."</p>";
    }

    //Cuando llamemos a este método, automáticamente muestra el formulario.
    public function EditarJuguete() {
        echo "
            <h3>Editar Juguete</h3>
            <form method='post'>
                <input type='hidden' name='accion' value='editar'>
                Nombre: <input type='text' name='nombre' required>
                Categoría: <input type='text' name='categoria' required>
                Cantidad: <input type='number' name='cantidad' required>
                Descripción: <input type='text' name='descripcion' required>
                <button>Editar</button>
            </form><hr>";
    }

    //Cuando llamemos a este método, automáticamente muestra el formulario.
    public function eliminarJuguete() {
        echo "
            <h3>Eliminar Juguete</h3>
            <form method='post'>
                <input type='hidden' name='accion' value='eliminar'>
                id: <input type='number' name='id' required>
                <button>Eiminar</button>
            </form><hr>";
    }

    public function cerrarSesion() {
        echo "<p>Hola, " . "<b>". $_SESSION["usuario"]. "</b>". "</p>";
        echo "<a href='cerrar_sesion.php'>Cerrar sesión</a><hr>";
    }
}

?>