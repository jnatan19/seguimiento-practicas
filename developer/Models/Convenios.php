<?php
require_once('../Config/PDOconn.php');
class Convenios extends db{

    public function ListarConvenios(){
        $select="SELECT 
        id_convenio, 
        codigo_convenio,
        descripcion_convenio,
        des_convenio,
        estado_convenio,
        fecha_creado 
        FROM convenio con 
        ORDER BY id_convenio ASC";
        $resultado =$this->table($select);
        return $resultado;
    }

//función  para la sentencia sql editar estado de convenios
    public function EditarEstadoConvenios($codigo, $estado){        
        $sql="UPDATE convenio SET estado_convenio = :estado WHERE id_convenio = :id_convenio";
        $parametros = array(':id_convenio' => $codigo, ':estado'=>$estado);
        $resultado = $this->query($sql, $parametros);
        return $resultado;
   }
//fin función  para la sentencia sql de editar el estado de las programas


//función para ´actualizar convenios
 public function ActualizarConvenios($Eid, $Edescripcion, $Eporcentajedescuento, $Evalordescuentoconvenio, $Evalorpensionconvenio,  $Eestado){
    $update = "UPDATE convenio SET descripcion_convenio = :descripcion_convenio,
                                   des_convenio=:des_convenio,
                                   valor_descuento_convenio=:valor_descuento_convenio,
                                   valor_pension_convenio=:valor_pension_convenio,
                                   estado_convenio=:estado_convenio WHERE id_convenio = :id_convenio";
    $params = array(':id_convenio'=>$Eid,
                    ':descripcion_convenio'=>$Edescripcion,
                    ':des_convenio'=>$Eporcentajedescuento,
                    ':valor_descuento_convenio'=>$Evalordescuentoconvenio,
                    ':valor_pension_convenio'=>$Evalorpensionconvenio,
                    ':estado_convenio'=>$Eestado
                );
     $resultado =$this->query($update, $params);
    return $resultado;

   }
//fin función para 

//funcion validar codigo del convenio
public function ValidarConvenio($codigo){
    $sql="SELECT codigo_convenio FROM convenio   WHERE codigo_convenio=:codigo_convenio";
    $params = array(':codigo_convenio'=>$codigo);
    $resultado =$this->row($sql, $params);
    return $resultado;
}
//fin

//funcion para traer la informacion del programa
public function Infoprograma($programa){
    $sql="SELECT id_programa, valor_programa, valor_pension, valor_seguro, estado_programa FROM programa
    WHERE estado_programa='on' AND id_programa=:programa";
    $params = array(':programa'=>$programa);
    $resultado =$this->row($sql, $params);
    return $resultado; 
}

//funcion buscar informacion precio del programa y demas 
public function Buscarprogramas($programa){
    $sql="SELECT  id_programa, valor_programa, valor_pension, valor_seguro 
         FROM programa WHERE id_programa=:programa";
         $params = array(':programa'=>$programa);
         $resultado =$this->row($sql, $params);
         return $resultado; 
}



//función para registrar convenios
  public function RegistrarConvenios($Rcodigo, $Rdesripcion, $Rsede, $Rprograma, $Rpordescuento, $Rvalordescuento, $Rvalorpensiondescuento,  $Restado){
    $insert = "INSERT INTO convenio(codigo_convenio,
                                    descripcion_convenio,
                                    id_sede_conveniofk,
                                    id_programa_conveniofk,
                                    des_convenio,
                                    valor_descuento_convenio,
                                    valor_pension_convenio,
                                    estado_convenio, 
                                    fecha_creado)
                                    VALUES( :codigo_convenio, 
                                            :descripcion_convenio,
                                            :id_sede_conveniofk,
                                            :id_programa_conveniofk,
                                            :des_convenio,
                                            :valor_descuento,
                                            :valor_pension,
                                            :estado_convenio,
                                            :fecha_creado)";        
                                                                             
     $parametros = array(':codigo_convenio'=>$Rcodigo,
                         ':descripcion_convenio'=>$Rdesripcion,
                         ':id_sede_conveniofk'=>$Rsede,
                         ':id_programa_conveniofk'=>$Rprograma,                         
                         ':des_convenio'=>$Rpordescuento,
                         ':valor_descuento'=>$Rvalordescuento,
                         ':valor_pension'=>$Rvalorpensiondescuento,
                         ':estado_convenio'=>$Restado,
                         ':fecha_creado'=> $this->datetimeNow(),                 
                     );

    $resultado = $this->query($insert, $parametros);
    return $resultado;
    
    
 }
//fin función para ´la sentencia sql, para registrar la info de los programas 
}

?>