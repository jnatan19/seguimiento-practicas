<?php
require_once('../Config/PDOconn.php');

class Proceso extends db {

//funcion para la consulta de proceso
    public function ListarProceso(){
        
        $sql ="SELECT id_proceso, nombre_proceso, estado_proceso FROM proceso ORDER BY id_proceso ASC";
        $res =$this->table($sql);
        return $res;
    }
//fin funcion para la consulta de listar de proceso



//funcion para la sentencia sql de editar proceso
    public function EditarProceso($id_proceso, $nombre_proceso, $estado_proceso){
     
        $sql="UPDATE proceso SET nombre_proceso = :nombre_proceso, estado_proceso=:estado_proceso WHERE id_proceso = :id_proceso";
        $parametros =array(':id_proceso'=>$id_proceso,
                           ':nombre_proceso'=>$nombre_proceso,
                           ':estado_proceso'=>$estado_proceso);
        $respuesta =$this->query($sql, $parametros);
        return $respuesta;
    }



//fucion para validar proceso
    public function ValidarProceso($nombre_proceso){
        $sql="SELECT id_proceso, trim(nombre_proceso) as nombre_proceso FROM proceso WHERE nombre_proceso = :nombre_proceso";
        $params = array(':nombre_proceso'=>$nombre_proceso);
        $res=$this->row($sql, $params);
        return $res;
    }
//fin fucion  


//función para insertar nuevo proceso
    public function RegistrarProceso($nombre_proceso,$estado_proceso){
        $insert="INSERT INTO proceso(nombre_proceso, estado_proceso)VALUES(:nombre_proceso, :estado_proceso)";
        $params=array(':nombre_proceso'=>$nombre_proceso, ':estado_proceso'=>$estado_proceso);
        $respuesta =$this->query($insert, $params);
        return $respuesta;

    }
//fin función 


//función  para la sentencia sql de editar el estado de las proceso
    public function EditarEstadoProceso($codigo, $estado){
        $sql="UPDATE proceso SET estado_proceso = :estado WHERE id_proceso = :id_proceso";
        $parametros = array(':id_proceso' => $codigo, ':estado'=>$estado);
        $resultado = $this->query($sql, $parametros);
        return $resultado;
    }
//fin función  
}

?>
