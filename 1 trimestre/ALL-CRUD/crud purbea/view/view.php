<?php


class View{
    
    public function mostrarMensaje($mensaje){
        echo "<p>$mensaje</p>";
    }
    
    public function listarMonedas($monedas){
        echo "<h3>Listado de Monedas</h3><ul>";
        foreach($monedas as $moneda) {
            echo "<li>".$moneda->getId()." - ".$moneda->getValor()." - ".$moneda->getPais()."</li>";
        }
        echo "</ul>";
    }

    public function formularioCrearMoneda(){
        echo '
        <h3>Crear moneda</h3>
        <form method="post" enctype="multipart/form-data"> 
            <input type="hidden" name="accion" value="crear">
            Valor: <input type="number" name="valor" required>';
        echo '<br><br>
            Pais: <input type="text" name="pais" required>';
        echo '<br><br>
            <button>Crear</button>
        </form><hr>';
    }

    public function formularioCambiarValor() {
         echo '
        <h3>Cambiar valor</h3>
        <form method="post">
            <input type="hidden" name="accion" value="valor">
            ID: <input type="text" name="id" required>';
        echo '<br><br>
            Valor: <input type="number" name="valor" required>';
        echo '<br><br>
            <button>Cambiar valor</button>
        </form><hr>';

    }

    public function formularioEliminarMoneda() {
         echo '
        <h3>Eliminar moneda</h3>
        <form method="post">
            <input type="hidden" name="accion" value="eliminar">
            ID: <input type="text" name="id" required>';
        echo '
            <button>Elimminar</button>
        </form><hr>';
    }

     public function formularioConsultarMoneda() {
        echo '
        <h3>Consultar moneda</h3>
        <form method="post">
            <input type="hidden" name="accion" value="consultar">
            ID: <input type="text" name="id" required>';
        echo '
            <button>Consultar</button>
        </form><hr>';
    }

 
    public function mostrarDatosMoneda($moneda) { 
        echo "<h3>Datos de la moneda</h3>";
        echo "<p>ID: ".$moneda->getId()."</p>";
        echo "<p>Valor: ".$moneda->getValor()."</p>";
        echo "<p>Pais: ".$moneda->getPais()."</p>";
    }
}


?>