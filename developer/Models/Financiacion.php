<?php
require_once('../Config/PDOconn.php');

class Entidad extends db {
//funcion para la consulta de listar las entidades de financiacion
    public function ListarEntidad(){
        
        $sql ="SELECT * FROM entidad_financia ORDER BY id_financia ASC";
        $res =$this->table($sql);
        return $res;
    }
//fin funcion para la consulta de listar las entidades de financiacion

//funcion para la sentencia sql de editar entidades de financiacion
    public function EditarEntidad($id_financia,$enombre_financia,$emodo_pago){     
      $sql="UPDATE entidad_financia SET nombre_financia = :nombre_financia, modo_pago=:modo_pago WHERE id_financia = :id_financia";
      $parametros =array(':id_financia'=>$id_financia,':nombre_financia'=>$enombre_financia, ':modo_pago'=>$emodo_pago);
      $respuesta =$this->query($sql, $parametros);
      return $respuesta;
    }

//función para insertar nueva entidades de financiacion
    public function RegistrarEntidad($nombre_financia, $modo_pago,  $estado_financia){
        $insert="INSERT INTO entidad_financia(nombre_financia, modo_pago, estado_financia)
                                VALUES(:nombre_financia, :modo_pago, :estado_financia)";
        $params=array(':nombre_financia'=>$nombre_financia, 
                      ':modo_pago'=>$modo_pago,
                      ':estado_financia'=>$estado_financia);
        $respuesta =$this->query($insert, $params);
        return $respuesta;
  
    }
//fin función para insertar nuevos estado de financiacion

//función  para la sentencia sql de editar el estado de las entidades de financiacion
    public function EditarEstadoEntidad($codigo,  $estado){
        $sql="UPDATE entidad_financia SET estado_financia = :estado WHERE id_financia = :codigo";
        $parametros = array(':codigo' => $codigo, ':estado'=>$estado);
        $resultado = $this->query($sql, $parametros);
        return $resultado;

    }
//fin función  para la sentencia sql de editar el estado de las sedes

//validar entidad de financiacion

public function ValidarEntidad($nombre,$modo){
    $sql="SELECT  TRIM(nombre_financia) AS nombre_financia, TRIM(modo_pago)AS modo_pago 
          FROM entidad_financia WHERE nombre_financia=:nombre_financia AND modo_pago=:modo_pago";
        $parametros = array(':nombre_financia' => $nombre,
                            ':modo_pago'=>$modo);
        $resultado = $this->row($sql, $parametros);     
         return $resultado;

}
//fin



}

?>
