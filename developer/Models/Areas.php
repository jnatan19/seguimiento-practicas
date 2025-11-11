<?php
require_once('../Config/PDOconn.php');

class Areas extends db {

//funcion para la consulta de listar las areas
    public function ListarAreas(){
        
        $sql ="SELECT id_area, nombre_area, estado_area FROM area ORDER BY id_area ASC";
        $res =$this->table($sql);
        return $res;
    }
//fin funcion para la consulta de listar las areas

//funcion para la sentencia sql de editar areas
    public function EditarAreas($id_area, $nombre_area, $estado_area){
     
        $sql="UPDATE area SET nombre_area = :nombre_area, estado_area=:estado_area WHERE id_area = :id_area";
        $parametros =array(':id_area'=>$id_area,
                           ':nombre_area'=>$nombre_area,
                           ':estado_area'=>$estado_area);
        $respuesta =$this->query($sql, $parametros);
        return $respuesta;
    }
//fin funcion para la sentencia sql de editar sedes

//fucion para validar que la sede exista o no
    public function ValidarAreas($nombre_area){
        $sql="SELECT id_area, trim(nombre_area) as nombre_area FROM area WHERE nombre_area = :nombre_area";
        $params = array(':nombre_area'=>$nombre_area);
        $res=$this->row($sql, $params);
        return $res;
    }
//fin fucion para validar que la sede exista o no 

//función para insertar nueva sede
    public function RegistrarAreas($nombre_area,$estado_area){
        $insert="INSERT INTO area(nombre_area, estado_area)VALUES(:nombre_area, :estado_area)";
        $params=array(':nombre_area'=>$nombre_area, ':estado_area'=>$estado_area);
        $respuesta =$this->query($insert, $params);
        return $respuesta;

    }
//fin función para insertar nueva area

//función  para la sentencia sql de editar el estado de las area
    public function EditarEstadoAreas($codigo, $estado){
        $sql="UPDATE area SET estado_area = :estado WHERE id_area = :id_area";
        $parametros = array(':id_area' => $codigo, ':estado'=>$estado);
        $resultado = $this->query($sql, $parametros);
        return $resultado;

    }
//fin función  para la sentencia sql de editar el estado de las sedes


}


?>
