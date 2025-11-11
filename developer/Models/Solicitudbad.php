<?php
require_once('../Config/PDOconn.php');

class Solicitudbad extends db {

//funcion para la consulta de listar las solicitudes
 public function ListarSolicitud($SesionDocenteSolicitud){
 $sql ="SELECT  bad_solicitud,
                bad_motivo,
                bad_tipo,
                bad_estado,
                bad_iddocentefk,
                bad_fecha_solicitud
                FROM bsdocente
                WHERE bad_iddocentefk=:docente
                  ORDER BY bad_fecha_solicitud DESC";
  $params = array(':docente'=>$SesionDocenteSolicitud);
  $res=$this->table($sql,$params);
  return $res;
    }


//funcion para editar las solicitud docente
    public function EditarSolicitud($id_solicitud, $tipo, $motivo){     
        $sql="UPDATE bsdocente SET bad_tipo = :tipo,
                                      bad_motivo=:motivo WHERE bad_solicitud = :id";
        $parametros =array(':id'=>$id_solicitud,
                           ':tipo'=>$tipo,
                           ':motivo'=>$motivo);
        $respuesta =$this->query($sql, $parametros);
        return $respuesta;
    }


//función para crear nuevas solicitudes
    public function GuardarSolicitud($tipo, $motivo, $docente){
        $insert="INSERT INTO bsdocente(bad_tipo,
                                          bad_motivo,
                                          bad_estado,
                                          bad_iddocentefk,
                                          bad_fecha_solicitud)VALUES(:tipo,
                                                                     :motivo,
                                                                     :estado,
                                                                     :docente,
                                                                     :fecha_solicitud)";
        $params=array(':tipo'=>$tipo,
                      ':motivo'=>$motivo,
                      ':estado'=>'SOLICITADO',
                      ':docente'=>$docente,
                      ':fecha_solicitud'=>$this->datetimeNow());
        $respuesta =$this->query($insert, $params);
        return $respuesta;

    }

//funcion para consulta envio del email a bienestar
public function EnviarEmail($idsolicitud){
$select="SELECT  bad_solicitud,
                bad_motivo,
                bad_tipo,
                bad_estado,
                bad_iddocentefk,
                bad_fecha_solicitud,
                cedula_docente,
                nombre_docente,
                apellido_docente,
                telefono_docente,
                telefono2_docente,
                email_docente
                FROM bsdocente bs 
                INNER JOIN docente d  ON bs.bad_iddocentefk=d.id_docente
                 WHERE bad_solicitud=:idsolicitud";
                 $params=array(':idsolicitud'=>$idsolicitud);
        $respuesta =$this->row($select, $params);
        return $respuesta;
}
//funcion para halla el Id mayor de las solicitudes
public function HallarMayor(){
    $select="SELECT MAX(bad_solicitud) AS bad_solicitud FROM bsdocente";
    $respuesta =$this->row($select);
    return $respuesta;

}
}
