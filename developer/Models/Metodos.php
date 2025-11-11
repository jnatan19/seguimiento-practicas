<?php
require_once('../Config/PDOconn.php');

class Metodos extends db{
    public function ListarInfoMetodoPagos(){
        $select="SELECT id_metodo, nombre_metodo, estado_metodo
         FROM metodo_pago   ORDER BY id_metodo ASC";
        $resultado =$this->table($select);
        return $resultado;
    }

//función  para la sentencia sql de editar el estado de las programas
    public function EditarEstadoMetodos($codigo, $estado){
        
        $sql="UPDATE metodo_pago SET estado_metodo = :estado WHERE id_metodo = :id_metodo";
        $parametros = array(':id_metodo' => $codigo, ':estado'=>$estado);
        $resultado = $this->query($sql, $parametros);
        return $resultado;
  
     }
//fin función  para la sentencia sql de editar el estado de las programas



//función para ´la sentencia sql para actualizar la info de los programas 
 public function ActualizarInfoMetodos($txtIdMetodo,$txtnombreMetodo){

    $update = "UPDATE metodo_pago SET nombre_metodo = :nom WHERE id_metodo = :id";
    $params = array(':id'=>$txtIdMetodo,
                    ':nom'=>$txtnombreMetodo);
     $resultado =$this->query($update, $params);
    return $resultado;

   }
//fin función para ´la sentencia sql para actualizar la info de los programas 


//función para ´la sentencia sql, para registrar la info de los programas
 public function RegistrarInfoMetodos($nombreMetodo, $estadoMetodo){
    $insert = "INSERT INTO metodo_pago(nombre_metodo,estado_metodo)
                                    VALUES( :nom, :estado )";        
                                                                             
     $parametros = array(':nom'=>$nombreMetodo,
                         ':estado'=>$estadoMetodo);

    $resultado = $this->query($insert, $parametros);
    return $resultado;
    
    
 }
//fin función para ´la sentencia sql, para registrar la info de los programas 
}

?>