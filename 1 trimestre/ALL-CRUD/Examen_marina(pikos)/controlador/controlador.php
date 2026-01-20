<?php
require_once(__DIR__."/../modelo/jugador.php");
require_once(__DIR__."/../modelo/propiedad.php");
class Controlador{
    public function login(){
        include(__DIR__."/../vista/login.php");
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            if($_FILES["texto"]["type"] == "text/plain"){
                $archivo = fopen($_FILES["texto"]["tmp_name"], "r");
                $nombre = htmlspecialchars(filter_var(trim(fgets($archivo)  ?? ""),FILTER_SANITIZE_FULL_SPECIAL_CHARS ), ENT_QUOTES,"UTF-8" );
                if(Jugador::buscarJugador($nombre)){
                    $_SESSION["user"] = $nombre;
                    header("Location:index.php?a=menu");
                } else {
                    $e = "Jugador no encontrado";
                }
            } else{
                $e = "El archivo no es texto plano";
            }
        }
    }

    public function logout(){
        session_destroy();
        header("Location:index.php");
    }
    
    public function menu(){
        if($_SERVER["REQUEST_METHOD"] == "POST"){
            $vendedor = htmlspecialchars(filter_var(trim($_POST['vendedor']  ?? ""),FILTER_SANITIZE_FULL_SPECIAL_CHARS ), ENT_QUOTES,"UTF-8" );
            $comprador = htmlspecialchars(filter_var(trim($_POST['comprador']  ?? ""),FILTER_SANITIZE_FULL_SPECIAL_CHARS ), ENT_QUOTES,"UTF-8" ); 
            $propiedad = htmlspecialchars(filter_var(trim($_POST['propiedad']  ?? ""),FILTER_SANITIZE_FULL_SPECIAL_CHARS ), ENT_QUOTES,"UTF-8" ); 
            
            if($vendedor != $comprador){
                if(Propiedad::propiedadPropietario($propiedad,$vendedor)){
                    if(Jugador::dineroPatrimonio($comprador) - Propiedad::precioPropiedad($propiedad) >= 0){
                        if(Jugador::sumarDinero(Propiedad::precioPropiedad($propiedad),$vendedor) && Jugador::restarDinero(Propiedad::precioPropiedad($propiedad),$comprador) && Propiedad::cambiarDueño($comprador,$propiedad)){
                            $e="<b>Compra realizada con exito</b>";
                        }
                    } else {
                        $e = "El comprador no tiene suficiente dinero";
                    }
                } else {
                    $e = "El vendedor no tiene esa propiedad";
                }
            } else {
                $e = "Comprador y vendedor son el mismo";
            }
        }
        $listaJugadores = Jugador::listaJugadores();
        $listaPropiedades = [];
        $dinero = [];
        $patrimonio = [];
        for ($i = 1; $i<=count($listaJugadores) ; $i++){
            array_push($listaPropiedades,Propiedad::propiedades($i));
            array_push($patrimonio,(Jugador::dineroPatrimonio($i) + Propiedad::valorPropiedades($i)));
            array_push($dinero, Jugador::dineroPatrimonio($i));
        }
        include(__DIR__."/../vista/menu.php");
        include(__DIR__."/../vista/venta.php");
    }
}
?>