<?php
require_once('../Config/PDOconn.php');

class Lider extends db {

//funcion para la consulta de lideres
public function ListarLider(){        
    $sql ="SELECT id_lider, id_procesofk, nombre_proceso, id_usuariofk, nombres_usuario, estado_lider 
           FROM lideres l
           INNER JOIN proceso p ON l.id_procesofk=p.id_proceso
           INNER JOIN usuario u ON l.id_usuariofk=u.codigo_usu
           ORDER BY nombre_proceso";
           $respuesta =$this->table($sql);
           return $respuesta;
    }
//fin funcion 


//función para cargar los procesos de la compañia
    public function CargarProceso(){
      $sql="SELECT id_proceso AS cod, nombre_proceso AS nombre FROM proceso ORDER BY id_proceso ASC";
      $respuesta =$this->table($sql);
      return $respuesta;
   }


//funcion cargar usuarios diferentes asesores
 public function CargarUsuario(){
  $sql="SELECT codigo_usu AS cod, CONCAT(UPPER(nombres_usuario)) AS nombre, codperfil_fk, nombre_perfil
        FROM usuario u INNER JOIN usuperfil p ON u.codperfil_fk=p.codigo_perfil
        WHERE estado='on' AND nombre_perfil<>'ASESOR' AND nombre_perfil<>'EMPRESA' ORDER BY nombres_usuario ASC";
        $respuesta =$this->table($sql);
       return $respuesta;
 }
//   


//funcion para la sentencia sql de editar lider
    public function EditarLider($Eidlider, $Eproceso){     
        $sql="UPDATE lideres SET id_procesofk=:id_procesofk WHERE id_lider = :id_lider";
        $parametros =array(':id_lider'=>$Eidlider,
                           ':id_procesofk'=>$Eproceso);
        $respuesta =$this->query($sql, $parametros);
        return $respuesta;
    }


//fucion para validar lider evistar duplicidad de nombres
    public function ValidarLider($Rusuario){
        $sql="SELECT id_usuariofk FROM lideres WHERE id_usuariofk = :id_usuariofk";
        $params = array(':id_usuariofk'=>$Rusuario);
        $res=$this->row($sql, $params);
        return $res;
    }
//fin fucion  


//función para insertar nuevo lider de proceso
    public function RegistrarLider($Rusuario, $Rproceso, $Restado){
        $insert="INSERT INTO lideres(id_usuariofk,
                                     id_procesofk,   
                                     estado_lider,
                                     fecha_registro)VALUES(:id_usuariofk,
                                                           :id_procesofk,
                                                           :estado_lider,
                                                           :fecha_registro)";
        $params=array(':id_usuariofk'=>$Rusuario,
                      ':id_procesofk'=>$Rproceso,
                      ':estado_lider'=>$Restado,
                      ':fecha_registro'=>$this->datetimeNow(),);
        $respuesta =$this->query($insert, $params);
        return $respuesta;
    }
//fin función 


//función  para la sentencia sql de editar el estado de lideres
    public function EditarEstadoLider($codigo, $estado){
        $sql="UPDATE lideres SET estado_lider = :estado_lider WHERE id_lider = :id_lider";
        $parametros = array(':id_lider' => $codigo, ':estado_lider'=>$estado);
        $resultado = $this->query($sql, $parametros);
        return $resultado;
    }
//fin función  
}

?>
