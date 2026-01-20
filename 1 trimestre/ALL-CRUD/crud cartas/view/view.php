<?php
/**
 * Clase View
 * ----------
 * Se encarga SOLO de mostrar cosas por pantalla (HTML).
 * No realiza consultas a la base de datos ni manipula la lógica.
 */
class View {

    /**
     * Muestra un mensaje envuelto en un <p>.
     */
    public function mostrarMensaje($mensaje) {
        echo "<p><strong>$mensaje</strong></p>";
    }

    /**
     * Muestra el listado de cartas en una tabla HTML.
     * Recibe un array de objetos Carta.
     */
    public function listadoCartas($cartas) {
        echo "<h3>Listado de Cartas</h3>";

        // Si el array viene vacío, mostramos un mensaje y salimos.
        if (empty($cartas)) {
            echo "<p>No hay cartas aún.</p><hr>";
            return;
        }

        // Construimos una tabla básica con los campos de la carta
        echo "<table border='1' cellpadding='5' cellspacing='0'>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Valor</th>
                    <th>Color</th>
                </tr>";

        // Recorremos cada objeto Carta y mostramos sus datos en filas
        foreach ($cartas as $carta) {
            echo "<tr>
                    <td>".$carta->getId()."</td>
                    <td>".$carta->getNombre()."</td>
                    <td>".$carta->getDescripcion()."</td>
                    <td>".$carta->getValor()."</td>
                    <td>".$carta->getColor()."</td>
                  </tr>";
        }

        echo "</table><hr>";
    }

    /**
     * Formulario para crear una nueva carta.
     * Envía los datos por POST y usa un campo oculto 'accion' = 'crear',
     * que el controlador usará para saber qué hacer.
     */
    public function formularioCrearCarta() {
        echo '
        <h3>Crear Carta</h3>
        <form method="post">
            <input type="hidden" name="accion" value="crear">

            Nombre: <input type="text" name="nombre" required><br><br>

            Descripción: <input type="text" name="descripcion"><br><br>

            Valor: <input type="number" name="valor"><br><br>

            Color: <input type="text" name="color"><br><br>

            <button type="submit">Crear</button>
        </form>
        <hr>';
    }

    /**
     * Formulario para modificar una carta existente.
     * Necesita el ID de la carta a modificar.
     * Los demás campos son opcionales (si se dejan vacíos, se mantienen los actuales).
     */
    public function formularioCambiarCarta() {
        echo '
        <h3>Modificar Carta</h3>
        <form method="post">
            <input type="hidden" name="accion" value="cambiar">

            ID de la carta a modificar:
            <input type="number" name="id" required><br><br>

            Nuevo nombre (opcional):
            <input type="text" name="nombre"><br><br>

            Nueva descripción (opcional):
            <input type="text" name="descripcion"><br><br>

            Nuevo valor (opcional):
            <input type="number" name="valor"><br><br>

            Nuevo color (opcional):
            <input type="text" name="color"><br><br>

            <button type="submit">Modificar</button>
        </form>
        <hr>';
    }

    /**
     * Formulario para eliminar una carta por ID.
     */
    public function formularioEliminarCarta() {
        echo '
        <h3>Eliminar Carta</h3>
        <form method="post">
            <input type="hidden" name="accion" value="eliminar">

            ID de la carta a eliminar:
            <input type="number" name="id" required><br><br>

            <button type="submit">Eliminar</button>
        </form>
        <hr>';
    }

    /**
     * Formulario para consultar una carta por ID (ver detalle).
     */
    public function formularioConsultarCarta() {
        echo '
        <h3>Consultar Carta</h3>
        <form method="post">
            <input type="hidden" name="accion" value="consultar">

            ID de la carta a consultar:
            <input type="number" name="id" required><br><br>

            <button type="submit">Consultar</button>
        </form>
        <hr>';
    }

    /**
     * Muestra en detalle una carta (o un mensaje si no existe).
     */
    public function mostrarCartaDetalle($carta) {
        // Si la carta es null, es que no se encontró en la base de datos
        if (!$carta) {
            echo "<p>No se encontró la carta.</p><hr>";
            return;
        }

        // Mostramos todos los datos de la carta
        echo "<h3>Detalle de Carta</h3>";
        echo "<p><strong>ID:</strong> ". $carta->getId()."</p>";
        echo "<p><strong>Nombre:</strong> ". $carta->getNombre()."</p>";
        echo "<p><strong>Descripción:</strong> ". $carta->getDescripcion() ."</p>";
        echo "<p><strong>Valor:</strong> ". $carta->getValor()."</p>";
        echo "<p><strong>Color:</strong> ". $carta->getColor()."</p>";
        echo "<hr>";
    }
}
