<?php

class View {

    public function mostrarMensaje($mensaje) {
        echo "<p><strong>$mensaje</strong></p>";
    }

    public function listarJugadores($jugador) {
        echo "<h3>Listado de Jugadores</h3>";

        if (empty($cartas)) {
            echo "<p>No hay Jugadores aún.</p><hr>";
            return;
        }

        echo "<table border='1' cellpadding='5' cellspacing='0'>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Dinero</th>
                </tr>";

        foreach ($jugador as $jugador) {
            echo "<tr>
                    <td>".$jugador->getId()."</td>
                    <td>".$jugador->getNombre()."</td>
                    <td>".$jugador->getDinero()."</td>
                  </tr>";
        }

        echo "</table><hr>";
    }

    public function buscarJugador($jugador) {
        if (!$jugador) {
            echo "<p>No se encontró al jugador.</p><hr>";
            return;
        }
        echo '
        <h3>Buscar jugador</h3>
        <form method="post">
            <input type="hidden" name="accion" value="consultar">

            Nombre del jugador a consultar:
            <input type="text" name="name" required><br><br>

            <button type="submit">Consultar</button>
        </form>
        <hr>';
    }

    public function venderPropiedad($propiedad){
        if (!$propiedad) {
            echo "<p>No se encontró la propiedad.</p><hr>";
            return;
        }echo'
        <h3>Vender propiedad</h3>
        <form method="post">
            <input type="hidden" name="accion" value="vender">
            Nombre de la propiedad a vender:
            <input type="text" name="name" required><br><br>
            <button type="submit">Vender</button>
        </form>
        <hr>';
    }

    public function comprarPropiedad($jugador,$propiedad){
        if (!$propiedad) {
            echo "<p>No se encontró la propiedad.</p><hr>";
            return;
        }echo'
        <h3>Comprar propiedad</h3>
        <form method="post">
            <input type="hidden" name="accion" value="comprar">
            Nombre de la propiedad a Comprar:
            <input type="text" name="name" required><br><br>
            <button type="submit">Comprar</button>
        </form>
        <hr>';

    }

    public function transferirPropiedad($jugador,$propiedad){
        if (!$propiedad) {
            echo "<p>No se encontró la propiedad.</p><hr>";
            return;
        }echo'
        <h3>Transferir propiedad</h3>
        <form method="post">
            <input type="hidden" name="accion" value="transferir">
            Nombre de la propiedad a transferir:
            <input type="text" name="name" required><br><br>
            <button type="submit">Transferir</button>
        </form>
        <hr>';

    }

}