<?php
require_once('../Config/PDOconn.php');

class Bienestar extends db {

//funcion para consulta envio del email a bienestar
public function EnviarEmailSolicitud($idsolicitud){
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
                 celular_estudiante,
                 bae_fecha_acepta,
                 bae_obsaceptacion,
                 bae_obscancelacion,
                 bae_fecha_cancelacion,
                 bae_usuario_cancela,
                 bae_usuario_acepta,
                 ba_usuario_cierra
                 FROM bsestudiante bs 
                 INNER JOIN inscripcion i  ON bs.bae_idinscripcionfk=i.id_inscripcion
                 WHERE bae_solicitud=:idsolicitud";
                 $params=array(':idsolicitud'=>$idsolicitud);
        $respuesta =$this->row($select, $params);
        return $respuesta;
}
public function ListarSolicitudesEstudiantes(){
    $select="SELECT bae_solicitud,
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
                    celular_estudiante,
                    id_programa_inscripcionfk,
                    nombre_programa,
                    bae_fecha_acepta
                    FROM bsestudiante bs 
                    INNER JOIN inscripcion i  ON bs.bae_idinscripcionfk=i.id_inscripcion
                    INNER JOIN programa    p  ON i.id_programa_inscripcionfk=id_programa
                    ORDER BY bae_solicitud DESC";
    $resultado =$this->table($select);
    return $resultado;
}

//funcion para el registro de aceptacion de la solicitud
public function RegistrarAceptarSolicitud($idsolicitud, $fecha, $observacion, $usuario){
$select="UPDATE bsestudiante SET bae_fecha_acepta=:fecha,
                                 bae_obsaceptacion=:observacion,
                                 bae_estado=:estado,
                                 bae_usuario_acepta=:usuario
                                 WHERE bae_solicitud=:id";
    $parametros = array(':id' => $idsolicitud,
                        ':observacion'=>$observacion,
                        ':fecha'=>$fecha,
                        ':estado'=>'ACEPTADA',
                        ':usuario'=>$usuario);
    $resultado =$this->query($select, $parametros);
    return $resultado;
}

//funcion para el registro de seguimiento de la solicitud
public function RegistrasSeguimientoSolicitud($idsolicitud, $observacion, $usuario){
    $select="INSERT bsseguimiento(bs_observacion,
                                  bs_fecha_seguimiento,
                                  bs_idsolicitud,
                                  bs_usuario_seguimiento)
                                  VALUES( :observacion,
                                          :fecha,
                                          :id_solicitud,
                                          :usuario)";
        $parametros = array(':observacion' => $observacion,
                            ':fecha'=>$this->datetimenow(),
                            ':id_solicitud'=>$idsolicitud,
                            ':usuario'=>$usuario);
        $resultado =$this->query($select, $parametros);
        return $resultado;
    }

//cambiar estado de solicitud a procesada
public function CambiarEstadoSolicitud($idsolicitud){
    $select="UPDATE bsestudiante SET  bae_estado=:estado    WHERE bae_solicitud=:id";
        $parametros = array(':id' => $idsolicitud,
                            ':estado'=>'PROCESADA');
        $resultado =$this->query($select, $parametros);
        return $resultado;
}
    
//funcion para la carga de historial de seguimiento
public function CargarHistorialSeguimiento($idsolicitud){
    $select="SELECT bs_seguimiento,
                    bs_observacion,
                    bs_fecha_seguimiento,
                    bs_idsolicitud,
                    bs_usuario_seguimiento
                    FROM bsseguimiento
                    WHERE bs_idsolicitud=:idsolicitud
                    ORDER BY bs_fecha_seguimiento DESC";
    $parametros = array(':idsolicitud' =>$idsolicitud);
    $resultado =$this->table($select, $parametros);
    return $resultado;
}

//funcion para eliminar item se seguimiento solicitud estudiante
public function EliminarItemSeguimientoEstudiante($idseguimiento){
    $select="DELETE FROM  bsseguimiento  WHERE bs_seguimiento=:bs_seguimiento";
    $parametros = array(':bs_seguimiento' =>$idseguimiento);
    $resultado =$this->query($select, $parametros);
    return $resultado;
}
//funcion para cancelar la solicitud para l estudiante
public function CancelarSolicitudEstudiante($idsolicitud,$cancelacion, $usuario){
    $select="UPDATE bsestudiante SET  bae_estado=:estado,
                                      bae_obscancelacion=:cancelacion,
                                      bae_fecha_cancelacion=:fecha,
                                      bae_usuario_cancela=:usuario
                                     WHERE bae_solicitud=:id";
        $parametros = array(':id' => $idsolicitud,
                            ':estado'=>'CANCELADA',
                            ':cancelacion'=>$cancelacion,
                            ':fecha'=>$this->datetimenow(),
                            ':usuario'=>$usuario);
        $resultado =$this->query($select, $parametros);
        return $resultado;
    }


//funcion para cerrar la solicitu del estudainte
public function CerrarSolicitudEstudiante($idsolicitud,$usuario){
    $select="UPDATE bsestudiante SET  bae_estado=:estado,
                                      bae_fecha_cierre=:fecha,
                                      bae_usuario_cierra
                                     WHERE bae_solicitud=:id";
        $parametros = array(':id' => $idsolicitud,
                            ':estado'=>'CERRADA',
                            ':fecha'=>$this->datetimenow(),
                            ':usuario'=>$usuario);
        $resultado =$this->query($select, $parametros);
        return $resultado;
    }    

//FUNCIONES PARA SOLICITUDES DE DOCENTES


//funcion para consulta envio del email a bienestar
public function EnviarEmailSolicitudDocente($idsolicitud){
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
                    email_docente,
                    telefono2_docente,
                    bad_fecha_acepta,
                    bad_obsaceptacion,
                    bad_obscancelacion,
                    bad_fecha_cancelacion,
                    bad_usuario_acepta,
                    bad_usuario_cancela,
                    bad_usuario_cierra
                    FROM bsdocente bs 
                    INNER JOIN docente d  ON bs.bad_iddocentefk=d.id_docente";
                     $params=array(':bad_solicitud'=>$idsolicitud);
    $respuesta =$this->row($select, $params);
    return $respuesta;
    }

//funcion para listar las solicitudes de docentes
public function ListarSolicitudDocente(){
    $select="SELECT bad_solicitud,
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
                    email_docente,
                    bad_fecha_acepta
                    FROM bsdocente bd 
                    INNER JOIN docente d  ON bd.bad_iddocentefk=d.id_docente
                    ORDER BY bad_solicitud DESC";
    $resultado =$this->table($select);
    return $resultado;
}

//funcion para el registro de solicitudes de docenes
public function RegistrarAceptarSolicitudDocente($idsolicitud, $fecha, $observacion, $usuario){
    $select="UPDATE bsdocente SET    bad_fecha_acepta=:fecha,
                                     bad_obsaceptacion=:observacion,
                                     bad_estado=:estado,
                                     bad_usuario_acepta=:usuario
                                     WHERE bad_solicitud=:id";
        $parametros = array(':id' => $idsolicitud,
                            ':observacion'=>$observacion,
                            ':fecha'=>$fecha,
                            ':estado'=>'ACEPTADA',
                            ':usuario'=>$usuario);
        $resultado =$this->query($select, $parametros);
        return $resultado;
}

//funcion para el registro de seguimiento de la solicitud
public function RegistrasSeguimientoSolicitudDocente($idsolicitud, $observacion, $usuario){
    $select="INSERT bsegdocente(bsd_observacion,
                                 bsd_fecha_seguimiento,
                                 bsd_idsolicitudfk,
                                 bsd_usuario_seguimiento)
                                  VALUES( :observacion,
                                          :fecha,
                                          :id_solicitud,
                                          :usuario)";
        $parametros = array(':observacion' => $observacion,
                            ':fecha'=>$this->datetimenow(),
                            ':id_solicitud'=>$idsolicitud,
                            ':usuario'=>$usuario);
        $resultado =$this->query($select, $parametros);
        return $resultado;
 }

//cambiar estado de solicitud a procesada
public function CambiarEstadoSolicitudDocente($idsolicitud){
    $select="UPDATE bsdocente SET  bad_estado=:estado    WHERE bad_solicitud=:id";
        $parametros = array(':id' => $idsolicitud,
                            ':estado'=>'PROCESADA');
        $resultado =$this->query($select, $parametros);
        return $resultado;
}

//funcion para la carga de historial de seguimiento docente
public function CargarHistorialSeguimientoDocente($idsolicitud){
    $select="SELECT bsd_seguimiento,
                    bsd_observacion,
                    bsd_fecha_seguimiento,
                    bsd_idsolicitudfk,
                    bsd_usuario_seguimiento
                    FROM bsegdocente
                    WHERE bsd_idsolicitudfk=:idsolicitud
                    ORDER BY bsd_fecha_seguimiento DESC";
    $parametros = array(':idsolicitud' =>$idsolicitud);
    $resultado =$this->table($select, $parametros);
    return $resultado;
}


//funcion para eliminar item se seguimiento solicitud Docente
public function EliminarItemSeguimientoDocente($idseguimiento){
    $select="DELETE FROM  bsegdocente  WHERE bsd_seguimiento=:bsd_seguimiento";
    $parametros = array(':bsd_seguimiento' =>$idseguimiento);
    $resultado =$this->query($select, $parametros);
    return $resultado;
}


//funcion para cancelar la solicitud para el docente
public function CancelarSolicitudDocente($idsolicitud,$cancelacion, $usuario){
    $select="UPDATE bsdocente SET  bad_estado=:estado,
                                   bad_obscancelacion=:cancelacion,
                                   bad_fecha_cancelacion=:fecha,
                                   bad_usuario_cancela=:usuario
                                   WHERE bad_solicitud=:id";
        $parametros = array(':id' => $idsolicitud,
                            ':estado'=>'CANCELADA',
                            ':cancelacion'=>$cancelacion,
                            ':fecha'=>$this->datetimenow(),
                            ':usuario'=>$usuario);
        $resultado =$this->query($select, $parametros);
        return $resultado;
    }

//funcion para cerrar la solicitud del docente
public function CerrarSolicitudDocente($idsolicitud, $usuario){
    $select="UPDATE bsdocente SET     bad_estado=:estado,
                                      bad_fecha_cierre=:fecha,
                                      bad_usuario_cierra=:usuario
                                     WHERE bad_solicitud=:id";
        $parametros = array(':id' => $idsolicitud,
                            ':estado'=>'CERRADA',
                            ':fecha'=>$this->datetimenow(),
                            ':usuario'=>$usuario);
        $resultado =$this->query($select, $parametros);
        return $resultado;
}    

//funcion para consulta de carga acadamica por periodo
public function ConsultaCargaAcademicaDocente($periodo){
    $select="SELECT id_carga,
                    id_curso_cargafk,
                    COUNT(id_detalle_cargafk) AS cantidad,
                    codigo_curso,
                    id_modulo_cargafk,
                    nombre_modulo,
                    id_docente_cargafk,
                    nombre_docente,
                    apellido_docente,
                    id_periodo_cargafk,
                    periodo,
                    fechainicio,
                    fechafin,
                    fecha_carga,
                    id_sede_cursofk,
                    nombre_sede,
                    id_programa_cursofk,
                    nombre_programa,
                    id_horario_cursofk,
                    nombre_horario,
                    dia_horario,
                    id_ambiente_cargafk,
                    nombre_ambiente,
                    fecha_carga,
                    creado_por
                    FROM carga_academica ca 
                        INNER JOIN detalle_carga 	dc 	ON ca.id_carga=dc.id_detalle_cargafk 
                        INNER JOIN curso         	c 	ON ca.id_curso_cargafk=c.id_curso
                        INNER JOIN modulo        	m	ON ca.id_modulo_cargafk=m.id_modulo
                        INNER JOIN docente       	d 	ON ca.id_docente_cargafk=d.id_docente
                        INNER JOIN periodo       	p 	ON ca.id_periodo_cargafk=p.id_periodo
                        INNER JOIN sede          	s 	ON c.id_sede_cursofk=s.id_sede
                        INNER JOIN horario       	h 	ON c.id_horario_cursofk=h.id_horario
                        INNER JOIN programa         pp  ON c.id_programa_cursofk=pp.id_programa
                        INNER JOIN ambiente      	a 	ON ca.id_ambiente_cargafk=a.id_ambiente
                        WHERE   id_periodo_cargafk=:periodo
                        GROUP BY id_detalle_cargafk
            ORDER BY codigo_curso ASC";
$parametros = array(':periodo'=>$periodo);
$resultado = $this->table($select,$parametros);
return $resultado;
}
//funcion para la carga de la semana desde
public function CargarDesdeAsistencia($curso,$periodo){
$select="SELECT id_asistencia_modulo as cod,
                fecha_asistencia as nombre,
                id_curso_asistenciafk,
                id_periodo_asistenciafk FROM asistencia
                WHERE id_curso_asistenciafk=:curso AND id_periodo_asistenciafk=:periodo";
$parametros = array(':curso'=>$curso,
                    ':periodo'=>$periodo);
$resultado = $this->table($select,$parametros);
return $resultado;
}

//funcon para la carga de las fechas hasta 
public function CargarHastaAsistencia($curso,$periodo, $desde){
    $select="SELECT id_asistencia_modulo as cod,
                    fecha_asistencia as nombre,
                    id_curso_asistenciafk,
                    id_periodo_asistenciafk FROM asistencia
                    WHERE id_curso_asistenciafk=:curso AND id_periodo_asistenciafk=:periodo AND id_asistencia_modulo>=:id_asistencia";
    $parametros = array(':curso'=>$curso,
                        ':periodo'=>$periodo,
                        ':id_asistencia'=>$desde);
    $resultado = $this->table($select,$parametros);
    return $resultado;
    }

//funcion para la creacion del indicador de inasistencia
public function IndicadorInasistencia($curso, $periodo, $desde, $hasta){
    $select="SELECT id_asistencia,
                    id_asistencia_cursofk,
                    id_asistencia_periodofk,
                    concepto_asistencia,
                    id_fecha_asistenciafk,
                    COUNT(concepto_asistencia) AS total_inasistencias
                    FROM toma_asistencia                    
                    WHERE concepto_asistencia=:concepto AND id_asistencia_cursofk=:curso AND id_asistencia_periodofk=:periodo AND id_fecha_asistenciafk>=:desde AND id_fecha_asistenciafk<=:hasta";
        $parametros = array(':concepto'=>'2',
                            ':periodo'=>$periodo,
                            ':curso'=>$curso,
                            ':desde'=>$desde,
                            ':hasta'=>$hasta);
$resultado = $this->table($select,$parametros);
return $resultado;
}


//funcion para la creacion del indicador de inasistencia
public function ListarInasistencia($curso, $periodo, $desde, $hasta){
    $select="SELECT id_asistencia,
                        id_asistencia_cursofk,
                        id_asistencia_periodofk,
                        id_asistencia_matriculacursofk,
                        concepto_asistencia,
                        id_fecha_asistenciafk,
                        fecha_asistencia,
                        nombre_estudiante,
                        apellido_estudiante,
                        email_estudiante,
                        estado_seguimiento,
                        telefono_estudiante,
                        celular_estudiante
                        FROM toma_asistencia ta
                        INNER JOIN asistencia a  ON ta.id_fecha_asistenciafk=id_asistencia_modulo
                        INNER JOIN inscripcion i ON ta.id_asistencia_matriculacursofk=i.id_inscripcion
          
                    WHERE concepto_asistencia=:concepto AND id_asistencia_cursofk=:curso AND id_asistencia_periodofk=:periodo AND id_fecha_asistenciafk>=:desde AND id_fecha_asistenciafk<=:hasta
                    ORDER BY id_asistencia_matriculacursofk";
        $parametros = array(':concepto'=>'2',
                            ':periodo'=>$periodo,
                            ':curso'=>$curso,
                            ':desde'=>$desde,
                            ':hasta'=>$hasta);
$resultado = $this->table($select,$parametros);
return $resultado;
}
//funcion para listar los conceptos de usencias de estudiantes
public function ListarAusencias(){
    $select="SELECT id_ausencia,
                    bs_descripcion_ausencia,
                    bs_estado_ausencia
             FROM bsausencia 
             ORDER BY id_ausencia";
    $respuesta =$this->table($select);
    return $respuesta;
      }
 //funcion para el registro de conceptos de ausencias 
public function RegistrarConcepto($Rconcepto, $Restado){
    $select="INSERT bsausencia(bs_descripcion_ausencia,
                                 bs_estado_ausencia)
                                  VALUES( :descripcion,
                                          :estado)";
        $parametros = array(':descripcion' => $Rconcepto,
                            ':estado'=>$Restado);
        $resultado =$this->query($select, $parametros);
        return $resultado;
 }

 //funcion para editar los conceptos
public function EditarConcepto($id_concepto, $nombre, $estado){
    $select="UPDATE bsausencia SET   bs_descripcion_ausencia=:descripcion,
                                     bs_estado_ausencia=:estado
                                     WHERE id_ausencia=:id";
        $parametros = array(':id' => $id_concepto,
                            ':estado'=>$estado,
                            ':descripcion'=>$nombre);
        $resultado =$this->query($select, $parametros);
        return $resultado;
} 

//funcion para editar el estado de los conceptos
public function EditarEstadoConcepto($codigo, $estado){
    $sql="UPDATE bsausencia SET bs_estado_ausencia = :estado WHERE id_ausencia = :id_ausencia";
    $parametros = array(':id_ausencia' => $codigo, ':estado'=>$estado);
    $resultado = $this->query($sql, $parametros);
    return $resultado;
}

//funcion para la cargas de los conceptos de inasistencia
public function CargarAusencias(){
    $select="SELECT id_ausencia as cod,
                    bs_descripcion_ausencia as nombre,
                    bs_estado_ausencia
                     FROM bsausencia";
    $resultado =$this->table($select);
return $resultado;
}

public function RegistrarSeguimiento($ausencia,$observacion, $usuario, $idasistencia)
{
$sql="INSERT INTO bsseginasistencia(id_bsausenciafk,
                                    bsseg_observacion,
                                    bsseg_fecha_seguimiento,
                                    bsseg_usuario,
                                    id_bsasistenciafk
                                    ) values( :ausencia,
                                              :observacion,
                                              :fecha,
                                              :usuario,
                                              :asistencia)";
$parametros = array(':ausencia' => $ausencia,
                    ':observacion' => $observacion,
                    ':fecha'=>$this->datetimenow(),
                    ':usuario'=>$usuario,
                    ':asistencia'=>$idasistencia);
$resultado =$this->query($sql, $parametros);
return $resultado;
                                    
} 

//actualizar el estado del seguimiento del estudiante en la tabla toma de asistencia
public function CambiarEstadoSeguimiento($idsistencia){
    $sql="UPDATE toma_asistencia SET estado_seguimiento=:estado 
                 WHERE id_asistencia=:asistencia";
$parametros = array(':estado' =>'2',
                    ':asistencia' => $idsistencia);
$resultado =$this->query($sql, $parametros);
return $resultado;
}

//funcion para envio de email seguimiento de inasistencia
public function EnviarEmailSeguimiento($asistencia){
$select="SELECT id_bsseginasistencia,
                        id_bsausenciafk,
                        id_bsasistenciafk,
                        nombre_estudiante,
                        apellido_estudiante,
                        email_estudiante,
                        identificacion,
                        bs_descripcion_ausencia,
                        bsseg_observacion,
                        bsseg_fecha_seguimiento,       
                        bsseg_usuario,
                        id_asistencia_periodofk,
                        periodo,
                        fechainicio,
                        fechafin,
                        nombre_modulo,
                        fecha_asistencia,
                        nombre_docente,
                        apellido_docente,
                        bsseg_usuario
                        FROM bsseginasistencia bseg 
                        INNER JOIN bsausencia bsa 
                        ON bseg.id_bsausenciafk=bsa.id_ausencia  
                        INNER JOIN toma_asistencia t
                        ON t.id_asistencia= bseg.id_bsasistenciafk
                        INNER JOIN inscripcion i
                        ON t.id_asistencia_matriculacursofk=i.id_inscripcion
                        INNER JOIN periodo p
                        ON t.id_asistencia_periodofk=p.id_periodo
                        INNER JOIN modulo m
                        ON t.id_asistencia_modulofk=m.id_modulo
                        INNER JOIN asistencia a
                        ON t.id_fecha_asistenciafk = a.id_asistencia_modulo
                        INNER JOIN docente d
                        ON t.id_asistencia_docentefk=d.id_docente
                        WHERE id_bsasistenciafk=:asistencia";
    $parametros = array(':asistencia' => $asistencia);
    $resultado =$this->row($select, $parametros);
    return $resultado;
}

//funcion para cargar el resultado del seguimiento de inasistencia
public function ResultadoSeguimiento($periodo){
    $select="SELECT id_bsseginasistencia,
                    id_bsausenciafk,
                    id_bsasistenciafk,
                    nombre_estudiante,
                    apellido_estudiante,
                    email_estudiante,
                    identificacion,
                    bs_descripcion_ausencia,
                    bsseg_observacion,
                    bsseg_fecha_seguimiento,       
                    bsseg_usuario,
                    id_asistencia_periodofk,
                    periodo,
                    fecha_asistencia,
                    bsseg_usuario
                                    FROM bsseginasistencia bseg 
                                    INNER JOIN bsausencia bsa 
                                    ON bseg.id_bsausenciafk=bsa.id_ausencia  
                                    INNER JOIN toma_asistencia t
                                    ON t.id_asistencia= bseg.id_bsasistenciafk
                                    INNER JOIN inscripcion i
                                    ON t.id_asistencia_matriculacursofk=i.id_inscripcion
                                    INNER JOIN periodo p
                                    ON t.id_asistencia_periodofk=p.id_periodo                                    
                                    INNER JOIN asistencia a
                                    ON t.id_fecha_asistenciafk = a.id_asistencia_modulo
                                    INNER JOIN docente d
                                    ON t.id_asistencia_docentefk=d.id_docente
                                    WHERE id_asistencia_periodofk=:periodo
                                    ORDER BY bsseg_fecha_seguimiento DESC";  
    $parametros = array(':periodo' => $periodo);
    $resultado =$this->table($select, $parametros);
    return $resultado;                                  
}

//funcion para la consulta del comportamiento de asistencia
public function ComportamientoInasistencia($periodo){
    $select="SELECT id_carga,
                    id_curso_cargafk,
                    COUNT(id_detalle_cargafk) AS cantidad,
                    codigo_curso,
                    id_modulo_cargafk,
                    nombre_modulo,
                    id_docente_cargafk,
                    nombre_docente,
                    apellido_docente,
                    id_periodo_cargafk,
                    periodo,
                    fechainicio,
                    fechafin,
                    fecha_carga,
                    id_sede_cursofk,
                    nombre_sede,
                    id_programa_cursofk,
                    nombre_programa,
                    id_horario_cursofk,
                    nombre_horario,
                    dia_horario,
                    id_ambiente_cargafk,
                    nombre_ambiente,
                    fecha_carga,
                    creado_por
                    FROM carga_academica ca 
                        INNER JOIN detalle_carga 	dc 	ON ca.id_carga=dc.id_detalle_cargafk 
                        INNER JOIN curso         	c 	ON ca.id_curso_cargafk=c.id_curso
                        INNER JOIN modulo        	m	ON ca.id_modulo_cargafk=m.id_modulo
                        INNER JOIN docente       	d 	ON ca.id_docente_cargafk=d.id_docente
                        INNER JOIN periodo       	p 	ON ca.id_periodo_cargafk=p.id_periodo
                        INNER JOIN sede          	s 	ON c.id_sede_cursofk=s.id_sede
                        INNER JOIN horario       	h 	ON c.id_horario_cursofk=h.id_horario
                        INNER JOIN programa         pp  ON c.id_programa_cursofk=pp.id_programa
                        INNER JOIN ambiente      	a 	ON ca.id_ambiente_cargafk=a.id_ambiente
                        WHERE   id_periodo_cargafk=:periodo
                        GROUP BY id_detalle_cargafk
                       ORDER BY id_curso_cargafk";
$parametros = array(':periodo'=>$periodo);
$resultado = $this->table($select,$parametros);
return $resultado;
}



//funcion para hallar el comportamiento de asistencia por periodo y horario
public function HallarAsistencias($periodo,$curso){
    $select="SELECT id_asistencia_modulo,
                    fecha_asistencia,
                    id_carga_asistenciafk,
                    id_curso_asistenciafk,
                    id_periodo_asistenciafk,
                    id_modulo_asistenciafk,
                    codigo_curso,
                    periodo,
                    id_programa_cursofk,
                    nombre_programa,      
                    id_sede_cursofk,
                    nombre_sede,
                    id_horario_cursofk,
                    nombre_horario,
                    dia_horario,
                    COUNT(*) AS asistencias
                    FROM asistencia a 
                    INNER JOIN curso 	     c ON a.id_curso_asistenciafk=c.id_curso
                    INNER JOIN programa 	 p  ON c.id_programa_cursofk=p.id_programa
                    INNER JOIN sede          s  ON c.id_sede_cursofk=s.id_sede  
                    INNER JOIN horario       h  ON c.id_horario_cursofk=h.id_horario
                    INNER JOIN periodo       pp ON a.id_periodo_asistenciafk=pp.id_periodo
                    WHERE id_periodo_asistenciafk=:periodo AND id_curso_asistenciafk=:curso
                    GROUP BY id_curso_asistenciafk
                    ORDER BY id_curso_asistenciafk";
$parametros = array(':periodo' => $periodo,
                    ':curso'=>$curso);
$resultado =$this->row($select, $parametros);
return $resultado;   
}

//funcion para halla la inasistencia del comprtamientod el curso
public function HallarInasistencia($periodo,$curso ){
    $select="SELECT id_asistencia,
                    id_fecha_asistenciafk,
                    id_asistencia_periodofk,
                    id_asistencia_cursofk,
                    concepto_asistencia,
                    COUNT(*) AS cantidad_inasistencia
                    FROM toma_asistencia ta 
                    INNER JOIN curso c ON ta.id_asistencia_cursofk=c.id_curso      
                    WHERE concepto_asistencia=:concepto AND id_asistencia_periodofk=:periodo AND id_asistencia_cursofk=:curso
                    GROUP BY id_asistencia_cursofk
                    ORDER BY id_asistencia_cursofk";
    $parametros = array(':concepto'=>'2',
                        ':curso'=>$curso,
                        ':periodo'=>$periodo);
    $resultado =$this->row($select, $parametros);
    return $resultado;   
}

//funcion para hallar asistencias
public function HallarAsistencia($periodo,$curso ){
    $select="SELECT id_asistencia,
                    id_fecha_asistenciafk,
                    id_asistencia_periodofk,
                    id_asistencia_cursofk,
                    concepto_asistencia,
                    COUNT(*) AS cantidad_inasistencia
                    FROM toma_asistencia ta 
                    INNER JOIN curso c ON ta.id_asistencia_cursofk=c.id_curso      
                    WHERE concepto_asistencia=:concepto AND id_asistencia_periodofk=:periodo AND id_asistencia_cursofk=:curso
                    GROUP BY id_asistencia_cursofk
                    ORDER BY id_asistencia_cursofk";
    $parametros = array(':concepto'=>'1',
                        ':curso'=>$curso,
                        ':periodo'=>$periodo);
    $resultado =$this->row($select, $parametros);
    return $resultado;   
}

//funcion para hallas los grupos por registras sistencias
public function GrupoSinAsistencia($periodo){
    $select="SELECT id_asistencia_modulo,
    id_curso_asistenciafk,
    codigo_curso,
    id_periodo_asistenciafk,
    periodo,
    fechainicio,
    fechafin,
    id_docente_asistenciafk,
    nombre_docente,
    apellido_docente,
    email_docente,
    id_modulo_asistenciafk,
    nombre_modulo,
    nombre_sede,
    nombre_horario,
    dia_horario
    FROM asistencia a 
    INNER JOIN curso 	c ON a.id_curso_asistenciafk=c.id_curso
    INNER JOIN periodo 	p ON a.id_periodo_asistenciafk=p.id_periodo
    INNER JOIN docente       d ON a.id_docente_asistenciafk=d.id_docente
    INNER JOIN modulo        m ON a.id_modulo_asistenciafk=m.id_modulo
    INNER JOIN sede          s ON c.id_sede_cursofk=s.id_sede
    INNER JOIN horario       h ON c.id_horario_cursofk=h.id_horario
    WHERE id_periodo_asistenciafk=:periodo AND  id_asistencia_modulo
    NOT IN  (SELECT id_fecha_asistenciafk FROM toma_asistencia)  
    GROUP BY a.id_curso_asistenciafk, a.id_periodo_asistenciafk    
    ORDER BY a.id_periodo_asistenciafk, nombre_sede, nombre_horario, nombre_docente ";
    $parametros = array(':periodo'=>$periodo);
    $resultado =$this->table($select, $parametros);
    return $resultado;
 }

 //funcion para busqueda de estudiantes
 public function BuscarEstudiantes($valor){
        $select="SELECT id_matricula_curso,
        id_estudiante_matricula_detallefk,
        id_cursofk,
        codigo_curso,
        identificacion,
        nombre_estudiante,
        apellido_estudiante,
        email_estudiante,
        nombre_identidad,
        descripcion_convenio,
        nombre_programa,
        nombre_horario,
        dia_horario,
        nombre_sede,
          estado_registro AS valor_registro,
          CASE  
                WHEN estado_registro='1'  THEN 'INSCRITO'
                WHEN estado_registro='2'  THEN 'MATRICULADO' 
                WHEN estado_registro='3'  THEN 'APLAZADO'   
                WHEN estado_registro='4'  THEN 'RETIRADO'   
                WHEN estado_registro='5' THEN 'EGRESADO'     
                END AS estado_registro             
        FROM matricula_curso mc 
     INNER JOIN inscripcion 		i 	ON mc.id_estudiante_matricula_detallefk=i.id_inscripcion
     INNER JOIN curso       		c 	ON mc.id_cursofk=c.id_curso
     INNER JOIN tipo_identidad 	ti 	ON i.tipo_identificacionfk=ti.id_tipo
     INNER JOIN convenio             co	ON i.id_convenio_inscripcionfk=co.id_convenio
     INNER JOIN programa             pp      ON i.id_programa_inscripcionfk=pp.id_programa
     INNER JOIN horario              h   	ON i.id_horario_inscripcionfk=h.id_horario
     INNER JOIN sede                 s       ON i.id_sede_inscripcionfk=s.id_sede
     WHERE identificacion LIKE :valor OR nombre_estudiante LIKE :valor OR apellido_estudiante LIKE :valor
     ORDER BY apellido_estudiante";
$params=array(':valor'=>'%'.$valor.'%');   
$resultado =$this->table($select, $params);
return $resultado;
}
//funcion para enviar email de recordatorio

public function enviarEmailRecordatorio($periodo,$asistencia){
    $select="SELECT id_asistencia_modulo,
                    id_curso_asistenciafk,
                    codigo_curso,
                    id_periodo_asistenciafk,
                    periodo,
                    fechainicio,
                    fechafin,
                    id_docente_asistenciafk,
                    nombre_docente,
                    apellido_docente,
                    email_docente,
                    id_modulo_asistenciafk,
                    nombre_modulo,
                    nombre_sede,
                    nombre_horario,
                    dia_horario
                    FROM asistencia a 
                    INNER JOIN curso 	c ON a.id_curso_asistenciafk=c.id_curso
                    INNER JOIN periodo 	p ON a.id_periodo_asistenciafk=p.id_periodo
                    INNER JOIN docente       d ON a.id_docente_asistenciafk=d.id_docente
                    INNER JOIN modulo        m ON a.id_modulo_asistenciafk=m.id_modulo
                    INNER JOIN sede          s ON c.id_sede_cursofk=s.id_sede
                    INNER JOIN horario       h ON c.id_horario_cursofk=h.id_horario
                    WHERE id_periodo_asistenciafk=:periodo AND id_asistencia_modulo=:asistencia AND id_asistencia_modulo
                    NOT IN  (SELECT id_fecha_asistenciafk FROM toma_asistencia)  
                    GROUP BY a.id_curso_asistenciafk, a.id_periodo_asistenciafk    
                    ORDER BY a.id_periodo_asistenciafk, nombre_sede, nombre_horario, nombre_docente";
         $parametros = array(':periodo'=>$periodo,
                             ':asistencia'=>$asistencia);
                       $resultado =$this->row($select, $parametros);
                       return $resultado;
}

//funcion para el cambio de estado, aplazado o retirado
public function CambiarEstadoEstudiante($id, $estado){
$sql="UPDATE inscripcion SET estado_registro=:estado WHERE id_inscripcion=:id";
$parametros = array(':id' => $id,
                    ':estado'=>$estado);
$resultado =$this->query($sql, $parametros);
return $resultado;
}

//funcion para registrar historial de retiros o aplazamientos
public function RegistrarRetiro($observacion, $idestudiante, $usuario){
    $select="INSERT obsretiro(observacion_retiro,
    obsfecha_retiro,
    id_obsinscripcionfk,
    obsretiro_usuario)
    VALUES( :observacion,
            :fecha,
            :id_inscripcion,
            :usuario)";
$parametros = array(':observacion' => $observacion,
                    ':fecha'=>$this->datetimenow(),
                    ':id_inscripcion'=>$idestudiante,
                    ':usuario'=>$usuario);
$resultado =$this->query($select, $parametros);
return $resultado;
}
}