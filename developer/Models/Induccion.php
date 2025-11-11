<?php
require_once('../Config/PDOconn.php');
class Induccion extends db {
//función sql para listar las inducciones programadas

public function ListarInduccion(){

 $select = "SELECT id_induccion, 
                   codigo_induccion,
                   link_induccion,
                   id_induccion_periodofk,
                   periodo,
                   cupo_induccion,
                   cupo_matricula,
                   fecha_induccion,
                   hora_induccion,
                   estado_induccion,
                   fecha_creacion_induccion,
       creado_por FROM induccion i INNER JOIN periodo p ON i.id_induccion_periodofk=p.id_periodo
       ORDER BY periodo DESC ";
        $resultado = $this->table($select);
        return $resultado; 
      } 
//función 


//función  para la sentencia sql de editar estado induccion
    public function EditarEstadoInduccion($Rcodigo, $Restado){
        
        $sql="UPDATE induccion SET estado_induccion = :estado WHERE id_induccion = :id_induccion";
        $parametros = array(':id_induccion' => $Rcodigo, ':estado'=>$Restado);
        $resultado = $this->query($sql, $parametros);
        return $resultado;
  
     }
//fin función  


// función sql para actualizar inducciones
  public function EditarInduccion   ($EidInduccion,
                                     $Efecha,
                                     $Ehora,                                         
                                     $Eperiodo,
                                     $Elink){

        $update = "UPDATE induccion SET id_induccion    =:id_induccion,                                     
                                        fecha_induccion =:fecha_induccion,
                                        hora_induccion  =:hora_induccion,
                                        id_induccion_periodofk =:id_induccion_periodofk,
                                        link_induccion  =:link_induccion
                                       
                                        WHERE id_induccion = :id_induccion";

                    $params = array(':id_induccion' => $EidInduccion, 
                                    ':fecha_induccion' =>$Efecha,                                  
                                    ':hora_induccion' =>$Ehora,                                  
                                    ':id_induccion_periodofk' => $Eperiodo,
                                    ':link_induccion' => $Elink);
                $resultado = $this->query($update, $params);
                return $resultado;


  }
//fin función

// función sql para validar el codigo la induccion no se repita mas de una vez
   public function ValidarInduccion($Rcodigo){

    $select = "SELECT codigo_induccion FROM  induccion WHERE  codigo_induccion = :codigo_induccion";
    $params = array(':codigo_induccion' => $Rcodigo);
    $resultado = $this->row($select, $params);
    
    return $resultado;
   }

//fin 


// función sql para registrar induccion
    public function RegistrarInduccion( $Rcodigo, $Rfecha, $Rhora, $Rperiodo, $Rcupo, $Rlink, $Restado){
        $insert = "INSERT INTO induccion (codigo_induccion,
                                        fecha_induccion,
                                        hora_induccion,
                                        id_induccion_periodofk,
                                        cupo_induccion,
                                        cupo_matricula,
                                        link_induccion,
                                        estado_induccion,
                                        fecha_creacion_induccion,
                                        creado_por)
                                VALUES  (:codigo_induccion,
                                         :fecha_induccion,
                                         :hora_induccion,
                                         :id_induccion_periodofk,
                                         :cupo_induccion,
                                         :cupo_matricula,
                                         :link_induccion,
                                         :estado_induccion,
                                         :fecha_creacion_induccion,
                                         :creado_por)";
                       $params =  array(':codigo_induccion' =>$Rcodigo,
                                        ':fecha_induccion' => $Rfecha,
                                        ':hora_induccion' => $Rhora,
                                        ':id_induccion_periodofk' => $Rperiodo,
                                        ':cupo_induccion' => $Rcupo,
                                        ':cupo_matricula' =>'0',
                                        ':link_induccion' =>$Rlink,
                                        ':estado_induccion'=>$Restado,
                                        ':fecha_creacion_induccion' => $this->datetimeNow(), 
                                        ':creado_por' => $_SESSION['nombres']);
                    $resultado = $this -> query($insert, $params);
                    return $resultado;
   }
//fin función sql para registrar periodos

//funcion para validar si hay programcion en la oferta  de programas
 public function ValidarPeriodo($Rperiodo){
 
    $sql="SELECT COUNT(*) as cantidad, periodo_ofertafk, estado_oferta from ofertaprograma WHERE periodo_ofertafk=:periodo_ofertafk AND estado_oferta='on'";
    $parametros = array(':periodo_ofertafk' => $Rperiodo);
    $resultado = $this->row($sql, $parametros);

    return $resultado;
 }


//funcion que carga las inducciones por periodos academicos
 function CargarInduccion($Cperiodo){

 $select="SELECT id_induccion AS cod, id_induccion_periodofk, CONCAT(codigo_induccion,'(',cupo_matricula,'-',cupo_induccion,')') AS nombre, cupo_induccion FROM induccion WHERE id_induccion_periodofk =: id_induccion_periodofk  ORDER BY nombre ASC";
   $parametros = array(':id_induccion_periodofk'=>$Cperiodo);
   $resultado = $this->table($select,$parametros);
   
   return $resultado;
 
}

}
