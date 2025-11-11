<?php
require_once('../Config/PDOconn.php');

class Solicitudbae extends db {

//funcion para la consulta de listar las solicitudes
 public function ListarSolicitud($SesionEstudiante){
 $sql ="SELECT    bae_solicitud,
                  bae_motivo,
                  bae_tipo,
                  bae_estado,
                  bae_idinscripcionfk,
                  bae_fecha_solicitud
                  FROM bsestudiante
                  WHERE bae_idinscripcionfk=:inscripcion
                  ORDER BY bae_fecha_solicitud DESC";
  $params = array(':inscripcion'=>$SesionEstudiante);
  $res=$this->table($sql,$params);
  return $res;
    }


//funcion para editar las solicitudes de estuadiantes 
    public function EditarSolicitud($id_solicitud, $tipo, $motivo){     
        $sql="UPDATE bsestudiante SET bae_tipo = :tipo,
                                      bae_motivo=:motivo WHERE bae_solicitud = :id";
        $parametros =array(':id'=>$id_solicitud,
                           ':tipo'=>$tipo,
                           ':motivo'=>$motivo);
        $respuesta =$this->query($sql, $parametros);
        return $respuesta;
    }


//función para crear nuevas solicitudes
    public function GuardarSolicitud($tipo, $motivo, $inscripcion){
        $insert="INSERT INTO bsestudiante(bae_tipo,
                                          bae_motivo,
                                          bae_estado,
                                          bae_idinscripcionfk,
                                          bae_fecha_solicitud)VALUES(:tipo,
                                                                     :motivo,
                                                                     :estado,
                                                                     :inscripcion,
                                                                     :fecha_solicitud)";
        $params=array(':tipo'=>$tipo,
                      ':motivo'=>$motivo,
                      ':estado'=>'SOLICITADO',
                      ':inscripcion'=>$inscripcion,
                      ':fecha_solicitud'=>$this->datetimeNow());
        $respuesta =$this->query($insert, $params);
        return $respuesta;

    }

//funcion para consulta envio del email a bienestar
public function EnviarEmail($idsolicitud){
$select="SELECT  bae_solicitud,
                 bae_motivo,
                 bae_tipo,
                 bae_estado,
                 bae_idinscripcionfk,
                 bae_fecha_solicitud,
                 identificacion,
                 nombre_estudiante,
                 apellido_estudiante,
                 telefono_estudiante,
                 email_estudiante,
                 celular_estudiante
                 FROM bsestudiante bs 
                 INNER JOIN inscripcion i  ON bs.bae_idinscripcionfk=i.id_inscripcion
                 WHERE bae_solicitud=:idsolicitud";
                 $params=array(':idsolicitud'=>$idsolicitud);
        $respuesta =$this->row($select, $params);
        return $respuesta;
}
//funcion para halla el Id mayor de las solicitudes
public function HallarMayor(){
    $select="SELECT MAX(bae_solicitud) AS bae_solicitud FROM bsestudiante";
    $respuesta =$this->row($select);
    return $respuesta;

}
}
