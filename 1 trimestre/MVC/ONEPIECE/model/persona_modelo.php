<?

class personaje {
    private $id;
    private $nombre;
    private $recompensa;
    private $fruta;
    private $tripulacion;
    private $rango;
    private $conexion;

    public function __construct($id = null,$nombre = null, $recompensa= null,$fruta = null,$rango = null,$tripulacion = null){
        $this->id = null;
        $this->nombre= $nombre;
        $this->recompensa=$recompensa;
        $this->fruta=$fruta;
        $this->tripulacion=$tripulacion;
        $this->rango=$rango;
        $this->conexion= conexion:: conectar();
    }

    public function getId() {return $this->id;}
    public function getNombre() {return $this->nombre;}
    public function getRecompensa() {return $this->recompensa;}
    public function getFruta() {return $this->fruta;}
    public function getTripulacion() {return $this->tripulacion;}
    public function getRango() {return $this->rango;}
    
    public function setId($id) {return $this->id = $id;}
    public function setNombre($nombre) {return $this->nombre = $nombre;}
    public function setRecompensa($recompensa) {return $this->recompensa = $recompensa;}
    public function setFruta($fruta) {return $this->fruta = $fruta;}
    public function setTripulacion($tripulacion) {return $this->tripulacion = $tripulacion;}
    public function setRango($rango) {return $this->rango = $rango;}
    


    public function registrar_personaje(personaje $personaje){
        $stmt = $this->conexion->prepare(
            "INSERT INTO onepiece (nombre,recompensa,fruta,tripulacion,rango) 
            VALUES (:nombre, :recompensa, :fruta, :tripulacion, :rango)"
        );
        $stmt->execute([
            ":nombre"=>$this->nombre,
            ":recompensa"=>$this->recompensa,
            ":fruta"=>$this->fruta,
            ":tripulacion"=>$this->tripulacion,
            ":rango"=>$this->rango
        ]);
    }

    public function listar_personaje(){
        $stmt = $this ->conexion->query("SELECT * FROM personas");
        $filas = $stmt->fetchAll(PDO ::FETCH_ASSOC);

        $one = [];
        foreach($filas as $fila){
            $one[] = new personaje(
                $fila["nombre"],
                $fila["recompensa"],
                $fila["fruta"],
                $fila["tripulacion"],
                $fila["rango"]
            );
        }
    }

    public function eliminar_personaje($id){
        $stmt = $this->conexion->prepare(
            "DELETE from personas WHERE id = :id"
        );
        $stmt->execute([
            ":id" => $id
        ]);
    }

    public function editar_personaje($id,$recompensa){
        $stmt = $this->conexion->prepare(
            "UPDATE personas set recompensa = :recompensa WHERE id = :id"
        );
        $stmt->execute([
            ":id" => $id,
            ":recompensa" => $recompensa
        ]);
    }

    public function obtener($id) {
        $stmt = $this -> conexion ->prepare("SELECT * FROM personajes WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $datos = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($datos) {
            $one = new Personaje();
            $one->setId($datos['id']);
            $one->setNombre($datos['nombre']);
            $one->setRecompensa($datos['recompensa']);
            $one->setFruta($datos['fruta']);
            $one->setTripulacion($datos['tripulacion']);
            $one->setRango($datos['rango']);
            return $one;
        }
        return null;
    }
}