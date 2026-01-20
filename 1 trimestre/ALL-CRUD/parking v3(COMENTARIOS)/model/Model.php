<?php
require_once __DIR__ . "/Coche.php"; // --> SIMPRE TRAEMOS PARA PODER  
require_once __DIR__ . "/Conexion.php"; //  COMUNICRANOS CON ELLOS.

// ESTE RECIBE UNA LLAMADA DEL CONTROLLER A ALGUN METODO DE ESTOS CON LOS PARAMETROS.
// PARA QUE SE COMUNIQUE CON LA BASE DE DATOS Y HAGA LAS OPERACIONES.

// ESTE MODEL ES EL QUE HACE LAS OPERACIONES CON LA BASE DE DATOS.
// SI LO HACEIS EN LA CLASE PROPIA HACE LO MISMO.
class Model { 

    private $conexion;
    private $totalPlazas = 10; 

    public function __construct() {
        $this->conexion = Conexion::conectar(); // METEMOS EN LA VARIABLE CONEXION LA CONEXION
                                                // Conexion::conectar() VA A conexion.php ::
                                                // Y EJECUTA EL METODO conectar()
    }

    public function crearCoche($coche) {

        try {
            if ($this->plazasLibres() <= 0) {
                return false;
            }
            // LLAMAMOS A LA CONEXION PARA PREPARAR LA CONSULTA HE INSERTARLA.
            $stmt = $this->conexion->prepare("INSERT INTO coches (matricula, modelo, velocidad, url_foto)
                    VALUES (:matricula, :modelo, :velocidad, :url_foto)");
                    // PARA EVITAR IYECCIONES SQL

            $stmt->execute([ // EJECUTA LA CONSULTA.
                ":matricula"  => $coche->getMatricula(), // COGE EL VALOR DEL OBJETO COCHE DE SU GETTER
                                                         // SI LO HACEIS DETRO DE LA PROPIA CLASE ES 
                                                         // $this->matricula YA QUE ESTAIS DENTRO DE LA MISMA
                                                         // CLASE
                ":modelo" => $coche->getModelo(),        
                ":velocidad" => $coche->getVelocidad(),  
                ":url_foto" => $coche->getUrlFoto()      

            ]);
            return true;

        } catch (PDOException $e) { // ESTE TRY CATCH ES PARA QUE NO SE DUPLIQUEN LOS DATOS
                                    // AL RECARGAR LA PAGINA.
            if ($e->getCode() == 23000) {
                return "DUPLICATE";
            }
            return "ERROR";
        }
    }

    public function mostrarCoche($matricula) {
        $stmt = $this->conexion->prepare("SELECT * FROM coches WHERE matricula = :matricula");
        $stmt->execute([
            ":matricula" => $matricula
        ]);

        // $fila = $stmt->fetch(PDO::FETCH_ASSOC); --> GUARDALOS DE LA CONSULTA EN UN ARRAY ASOCIATIVO
        while ($fila = $stmt->fetch(PDO::FETCH_ASSOC)) {
            return new Coche( // DEVULEVE UN OBJETO CON LOS DATOS DE LA CONSULTA.
                              // ( LO MANDA A DONDE FUE LLAMADO "CONTROLLER").
                $fila["matricula"],
                $fila["modelo"],
                $fila["velocidad"],
                $fila["url_foto"]
            );
        }

        return null;
    }
    public function eliminarCoche($matricula) {
        $stmt = $this->conexion->prepare("DELETE FROM coches WHERE matricula = :matricula");
        $stmt->execute([
            ":matricula" => $matricula
        ]);
    }

    public function cambiarVelocidad($matricula, $nuevaVelocidad) {
        $stmt = $this->conexion->prepare("UPDATE coches SET velocidad = :velocidad WHERE matricula = :matricula");
        $stmt->execute([
            ":velocidad" => $nuevaVelocidad,
            ":matricula" => $matricula
        ]);
    }

    public function consultarVelocidad($matricula) {
        $stmt = $this->conexion->prepare("SELECT velocidad FROM coches WHERE matricula = :matricula");
        $stmt->execute([":matricula" => $matricula]);

        $fila = $stmt->fetch(PDO::FETCH_ASSOC);

        return $fila ? $fila["velocidad"] : null; // EVALÚA SI EXITE UNA FILA VÁLIDA Y RETORNA
                                                  // EL VALOR DE VELOCIDAD.
                                                  // Si $fila existe y es válida: retorna $fila["velocidad"]
                                                  // Si $fila es null, false o vacía: retorna null
    }


    public function listadoCoches() {
        $stmt = $this->conexion->query("SELECT * FROM coches"); // query SIN PREPARARLA YA QUE NO
                                                                // VAMOS METER DATOS

        $lista = [];
        while ($fila = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $lista[] = new Coche(
                $fila["matricula"],
                $fila["modelo"],
                $fila["velocidad"],
                $fila["url_foto"]
            );
        }
        return $lista;
    }

    public function plazasLibres() {
        $stmt = $this->conexion->query("SELECT COUNT(*) AS ocupadas FROM coches"); // COUNT(*) --> cONTAR
        $ocupadas = $stmt->fetch(PDO::FETCH_ASSOC)["ocupadas"]; // DEVUELVE EL ARRAY ASOCIATIVO Y COGEMOS
                                                                // LO DE LA COLUMNA "opupadas" Y LA GUARDAMOS

        return $this->totalPlazas - $ocupadas;
    }

    public function plazasTotales() {
        return $this->totalPlazas;
    }    
}
