<?php
/**
 * Model
 * -----
 * Es la capa que realmente habla con la base de datos.
 * Usa la clase Conexion para obtener el PDO
 * y la clase Carta para mapear filas de la base de datos a objetos.
 */

require_once __DIR__ . "/conexion.php";
require_once __DIR__ . "/carta.php";

class Model {

    // Guardamos la conexión en un atributo para reutilizarla
    private $conexion;

    public function __construct() {
        // Al crear el modelo, conectamos a la base de datos
        $this->conexion = Conexion::conectar();
    }

    /**
     * Crear una nueva carta.
     * Recibe un objeto Carta y lo inserta en la tabla.
     *
     * Devuelve:
     *  - true      -> si todo va bien
     *  - "DUPLICATE" -> si salta una violación de índice único (por ejemplo, nombre repetido)
     *  - string    -> mensaje de error en cualquier otro caso
     */
    public function crearCarta(Carta $carta) {
        try {
            // Preparamos el INSERT con parámetros nombrados
            $stmt = $this->conexion->prepare("
                INSERT INTO cartas (nombre, descripcion, valor, color)
                VALUES (:nombre, :descripcion, :valor, :color)
            ");

            // Ejecutamos el INSERT pasando los valores
            $stmt->execute([
                ':nombre'      => $carta->getNombre(),
                ':descripcion' => $carta->getDescripcion(),
                ':valor'       => $carta->getValor(),
                ':color'       => $carta->getColor()
            ]);
        } catch(PDOException $e) {
            // Código 23000 suele indicar violación de clave única (UNIQUE, PRIMARY KEY, etc.)
            if ($e->getCode() == 23000) {
                return "DUPLICATE";
            }
            // En otros casos, devolvemos el mensaje de error para mostrarlo
            return $e->getMessage();
        }

        // Si no ha habido excepciones, devolvemos true
        return true;
    }

    /**
     * Mostrar una carta por ID.
     * Devuelve un objeto Carta o null si no se encuentra.
     */
    public function mostrarCarta($id) {
        $stmt = $this->conexion->prepare("SELECT * FROM cartas WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $fila = $stmt->fetch(PDO::FETCH_ASSOC);

        // Si hay fila, creamos y devolvemos una Carta
        if ($fila) {
            return new Carta(
                $fila["id"],
                $fila["nombre"],
                $fila["descripcion"],
                $fila["valor"],
                $fila["color"]
            );
        }

        // Si no existe esa carta, devolvemos null
        return null;
    }

    /**
     * Eliminar una carta por ID.
     *
     * Devuelve:
     *  - nº de filas afectadas (0 si el id no existe, 1 si se ha borrado una carta)
     */
    public function eliminarCarta($id) {
        $stmt = $this->conexion->prepare("DELETE FROM cartas WHERE id = :id");
        $stmt->execute([':id' => $id]);

        // rowCount() indica cuántas filas ha borrado el DELETE
        return $stmt->rowCount();
    }

    /**
     * Cambiar/editar una carta.
     *
     * Recibe un ID y nuevos valores (pueden venir vacíos).
     * Si un campo viene vacío, mantiene el valor actual.
     *
     * Devuelve:
     *  - true  -> si ha actualizado correctamente
     *  - false -> si no existe la carta con ese ID
     */
    public function cambiarCarta($id, $nuevoNombre, $nuevoColor, $nuevoDescripcion, $nuevoValor) {
        // Primero leemos la carta actual para saber sus valores
        $sentencia = $this->conexion->prepare("SELECT * FROM cartas WHERE id = :id");
        $sentencia->execute([':id' => $id]);
        $cartaActual = $sentencia->fetch(PDO::FETCH_ASSOC);

        // Si no existe la carta, devolvemos false
        if (!$cartaActual) {
            return false;
        }

        // Si el nuevo valor viene vacío, usamos el actual
        // (comprobamos con !== '' para no confundir "0" con vacío)
        $nombre      = $nuevoNombre      !== '' ? $nuevoNombre      : $cartaActual['nombre'];
        $color       = $nuevoColor       !== '' ? $nuevoColor       : $cartaActual['color'];
        $descripcion = $nuevoDescripcion !== '' ? $nuevoDescripcion : $cartaActual['descripcion'];
        $valor       = $nuevoValor       !== '' ? $nuevoValor       : $cartaActual['valor'];

        // Actualizamos la fila con los valores definitivos
        $stmt = $this->conexion->prepare("
            UPDATE cartas
            SET nombre = :nombre,
                color = :color,
                descripcion = :descripcion,
                valor = :valor
            WHERE id = :id
        ");
        $stmt->execute([
            ':id'          => $id,
            ':nombre'      => $nombre,
            ':color'       => $color,
            ':descripcion' => $descripcion,
            ':valor'       => $valor
        ]);

        return true;
    }

    /**
     * Devuelve un array de objetos Carta con todas las cartas de la base de datos.
     */
    public function listadoCartas() {
        // Hacemos un SELECT de todas las filas
        $stmt = $this->conexion->query("SELECT * FROM cartas");
        $lista = [];

        // Recorremos cada fila, creamos un objeto Carta y lo añadimos al array
        while ($fila = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $lista[] = new Carta(
                $fila["id"],
                $fila["nombre"],
                $fila["descripcion"],
                $fila["valor"],
                $fila["color"]
            );
        }

        // Devolvemos el array de cartas
        return $lista;
    }
}
