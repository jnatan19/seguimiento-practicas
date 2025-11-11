<?php
 require_once('../Config/PDOconn.php');
class Sedes extends db {

//funcion para la consulta de listar las sedes
    public function ListarSedes(){
        
        $sql ="SELECT id_sede, nombre_sede, ciudad_sede, estado_sede FROM sede ORDER BY id_sede ASC";
        $res =$this->table($sql);
        return $res;
    }
//fin funcion para la consulta de listar las sedes

//funcion para la sentencia sql de editar sedes
    public function EditarSedes($id_sede, $nombre_sede, $ciudad_sede){     
        $sql="UPDATE sede SET nombre_sede = :nombre_sede, ciudad_sede = :ciudad_sede
        WHERE id_sede = :id_sede";
        $parametros =array('id_sede'=>$id_sede,
                           ':nombre_sede'=>$nombre_sede,
                           ':ciudad_sede'=>$ciudad_sede);
        $respuesta =$this->query($sql, $parametros);
        return $respuesta;
    }
//fin funcion para la sentencia sql de editar sedes

//fucion para validar que la sede exista o no
    public function ValidarSede($nombre_sede){
        $sql="SELECT id_sede, trim(nombre_sede) as nombre_sede FROM sede WHERE nombre_sede = :nombre_sede";
        $params = array(':nombre_sede'=>$nombre_sede);
        $res=$this->row($sql, $params);
        return $res;
    }
//fin fucion para validar que la sede exista o no 

//función para insertar nueva sede
    public function RegistrarSedes($NombreSede, $CiudadSede){
        $insert="INSERT INTO sede(nombre_sede, ciudad_sede, fechacreacion_sede)
                                VALUES(:nombre_sede, :ciudad_sede, :fechacreacion_sede)";
        $params=array(':nombre_sede'=>$NombreSede, ':ciudad_sede'=>$CiudadSede,  ':fechacreacion_sede'=>$this->datetimeNow());
        $respuesta =$this->query($insert, $params);
        return $respuesta;

    }
//fin función para insertar nueva sede

//función  para la sentencia sql de editar el estado de las sedes
    public function EditarEstadoSedes($codigo, $estado){
        $sql="UPDATE sede SET estado_sede = :estado WHERE id_sede = :id_sede";
        $parametros = array(':id_sede' => $codigo, ':estado'=>$estado);
        $resultado = $this->query($sql, $parametros);
        return $resultado;

    }
//fin función  para la sentencia sql de editar el estado de las sedes


}


?>
