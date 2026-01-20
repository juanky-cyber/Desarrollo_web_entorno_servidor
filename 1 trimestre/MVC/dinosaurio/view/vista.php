<?php

class Vista {

    public function listado_dinosaurio($consulta) {
        ?>
        <br>
        <br>
        <table>
                <tr>
                    <th>Nombre</th>
                    <th>Patas</th>
                    <th>Tipo</th>
                </tr>
                <?php
                if (empty($consulta)) {

                    echo "No hay dinosaurios";
                    
                }else {
                    foreach($consulta as $dinos)  {
                        echo "<tr>";
                        echo "<td>" . $dinos->getNombre() . "</td>";
                        echo "<td>" . $dinos->getPatas() . "</td>";
                        echo "<td>" . $dinos->getTipo() . "</td>";
                        echo "</tr>";
                        ?>
                        <?php
                    }
                }
                ?>
            </table>
            <?php
    }

}