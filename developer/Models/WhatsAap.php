<?php
require_once('../Config/PDOconn.php');
class WhatsAap extends db{
   
//función listar todos los link de whatsaap
  public function listarLink(){
        $select="SELECT id_link, link, descripcion_link, estado_link FROM whatsaap ORDER BY id_link ASC";
        $respuesta=$this->table($select);
        return $respuesta;
  }
//fin función 

//función  cambiar el estado del link
    public function EditarEstadoLink($codigo, $estado){
        $update="UPDATE whatsaap  SET estado_link = :estado_link WHERE id_link = :id_link";
        $parametros = array(':id_link' => $codigo, ':estado_link'=>$estado);
        $resultado = $this->query($update, $parametros);
        return $resultado;

    }
//fin función  

//funcion guardar link
public function actualizarLink($txtEidlink, $txtElink, $txtEdescripcion,$txtEestado){
       $update = "UPDATE whatsaap SET link = :link, descripcion_link = :descripcion_link, estado_link = :estado_link 
       WHERE id_link = :id_link";
       $parametros = array(':id_link'=>$txtEidlink,
                           ':link'=>$txtElink,
                           ':descripcion_link'=>$txtEdescripcion,
                           ':estado_link'=>$txtEestado);
       $respuesta = $this->query($update, $parametros);
       return $respuesta;
 }
//finfuncion 

//función actualizar link
  public function ValidarLink($link){
    $select ="SELECT link FROM whatsaap WHERE link = :link";
    $parametros = array(':link' => $link);
    $respuesta =$this->row($select, $parametros);
    return $respuesta;

  }
//fin función 


//función para la sentencia sql de registrar docentes
  public function RegistrarLink($txtRlink,$txtRdescripcion,$txtRestado){
    $insert="INSERT INTO whatsaap (link,
                                   descripcion_link,
                                   estado_link)
                    VALUES(:link,
                           :descripcion_link,
                           :estado_link)";
                    $params=array( ':link'=>$txtRlink, 
                                   ':descripcion_link'=>$txtRdescripcion,
                                   ':estado_link'=>$txtRestado);
                    $resultado = $this->query($insert, $params);
                    return $resultado;
             
  }
//fin función para la sentencia sql de registrar docentes


}
?>