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




}


?>
