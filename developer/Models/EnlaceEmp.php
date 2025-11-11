<?php
require_once('../Config/PDOconn.php');
class EnlaceEmp extends db {

//funcion para listas todas las solicitudes  

   public function VerSolicitudes(){
                            $select ="SELECT id_solicitudp,
                            id_empresafk,
                            programafk, 
                            npracticante_solicitudp,
                            fecha_solicitudp,
                            nombre_empresa,
                            nombre_programa,
                            municipiofk_solicitudp,
                            nombre_municipio,
                            descripcion_solicitudp,
                            requisitos_solicitudp,
                            estado_solicitud AS valor_solicitud,
                            CASE  
                            WHEN estado_solicitud='1' THEN 'SOLICITADO' 
                            WHEN estado_solicitud='2' THEN 'EN PROCESO'
                            WHEN estado_solicitud='3' THEN 'ASIGNADO'      
                            WHEN estado_solicitud='4' THEN 'CANCELADO'                                  
                            END AS estado_solicitud                              
                            
                            FROM solicitar_practicantes  sp
                            INNER JOIN empresa   em  ON sp.id_empresafk=em.id_empresa  
                            INNER JOIN programa  pr  ON sp.programafk=pr.id_programa
                            INNER JOIN municipio m   ON sp.municipiofk_solicitudp=m.id_municipio
                    WHERE estado_solicitud='1'   ORDER BY fecha_solicitudp ASC";
            $resultado = $this->table($select);
            return $resultado;
            }

//litas de las solicitudes cancelas
            public function VerSolicitudesCanceladas(){
                $select ="SELECT id_solicitudp,
                                id_empresafk,
                                nit_empresa,
                                programafk, 
                                npracticante_solicitudp,
                                fecha_solicitudp,
                                nombre_empresa,
                                correo_empresa,
                                nombre_programa,
                                municipiofk_solicitudp,
                                nombre_municipio,
                                nombre_departamento,
                                descripcion_solicitudp,
                                requisitos_solicitudp,
                                encargado_arl,
                                fecha_creacion_solicitud,
                                fecha_cancelacion_solicitud,
                                motivo_cancelacion,
                                estado_solicitud AS valor_solicitud,
                                CASE  
                                WHEN estado_solicitud='4' THEN 'CANCELADO'                                  
                                END AS estado_solicitud 
                                FROM solicitar_practicantes  sp
                                INNER JOIN empresa   		em   ON sp.id_empresafk=em.id_empresa  
                                INNER JOIN programa  		pr   ON sp.programafk=pr.id_programa
                                INNER JOIN municipio 		m    ON sp.municipiofk_solicitudp=m.id_municipio
                                INNER JOIN departamentos	d    ON m.id_departamentofk=d.id_departamento
                                WHERE estado_solicitud='4' ORDER BY id_solicitudp DESC";
                    $resultado = $this->table($select);
                    return $resultado;
                    }

//funcion para lista de solicitudes en procesos

public function VerSolicitudesProcesadas(){
    $select ="SELECT id_solicitudp,
                    id_empresafk,
                    nit_empresa,
                    programafk, 
                    npracticante_solicitudp,
                    fecha_solicitudp,
                    nombre_empresa,
                    correo_empresa,
                    nombre_programa,
                    municipiofk_solicitudp,
                    nombre_municipio,
                    nombre_departamento,
                    descripcion_solicitudp,
                    requisitos_solicitudp,
                    encargado_arl,
                    fecha_creacion_solicitud,
                    fecha_proceso_solicitud,
                    observacion_proceso,
                    estado_solicitud AS valor_solicitud,
                    CASE  
                    WHEN estado_solicitud='2' THEN 'PROCESADO'                                  
                    END AS estado_solicitud 
                    FROM solicitar_practicantes  sp
                    INNER JOIN empresa   		em   ON sp.id_empresafk=em.id_empresa  
                    INNER JOIN programa  		pr   ON sp.programafk=pr.id_programa
                    INNER JOIN municipio 		m    ON sp.municipiofk_solicitudp=m.id_municipio
                    INNER JOIN departamentos	d    ON m.id_departamentofk=d.id_departamento
                    WHERE estado_solicitud='2' ORDER BY id_solicitudp DESC";
        $resultado = $this->table($select);
        return $resultado;
        }

//listar las solicitudes que se encuentran asignadas

public function VerSolicitudesAsignadas(){
    $select ="SELECT id_solicitudp,
                    id_empresafk,
                    nit_empresa,
                    programafk, 
                    npracticante_solicitudp,
                    fecha_solicitudp,
                    nombre_empresa,
                    correo_empresa,
                    nombre_programa,
                    municipiofk_solicitudp,
                    nombre_municipio,
                    observacion_cierre,
                    fecha_cierre_solicitud,
                    nombre_departamento,
                    descripcion_solicitudp,
                    requisitos_solicitudp,
                    encargado_arl,
                    fecha_creacion_solicitud,
                    fecha_asignacion_solicitud,
                    observacion_asignacion,
                    estado_solicitud AS valor_solicitud,
                    CASE  
                    WHEN estado_solicitud='3' THEN 'ASIGNADO'                                  
                    END AS estado_solicitud 
                    FROM solicitar_practicantes  sp
                    INNER JOIN empresa   		em   ON sp.id_empresafk=em.id_empresa  
                    INNER JOIN programa  		pr   ON sp.programafk=pr.id_programa
                    INNER JOIN municipio 		m    ON sp.municipiofk_solicitudp=m.id_municipio
                    INNER JOIN departamentos	d    ON m.id_departamentofk=d.id_departamento
                    WHERE estado_solicitud='3' OR estado_solicitud='5' ORDER BY id_solicitudp DESC";
        $resultado = $this->table($select);
        return $resultado;
        }

                
//detalles de solicitid
    public function Detalles($id_solicitud){
        $select ="SELECT id_solicitudp,
                         id_empresafk,
                         programafk,
                         npracticante_solicitudp,
                         fecha_solicitudp,
                         nombre_empresa,
                         nombre_programa,
                         municipiofk_solicitudp,
                         descripcion_solicitudp,
                         requisitos_solicitudp,
                         nombre_municipio       
            FROM solicitar_practicantes  sp
            INNER JOIN empresa  em  ON sp.id_empresafk=em.id_empresa  
            INNER JOIN programa  pr  ON sp.programafk=pr.id_programa
            INNER JOIN municipio mu  ON sp.municipiofk_solicitudp=mu.id_municipio
            WHERE id_solicitudp = $id_solicitud
            ORDER BY fecha_solicitudp ASC";
            $resultado = $this->table($select);
            return $resultado;
    }

//listas empresas
    function ListarEmpresas(){
        $sql="SELECT id_empresa, nombre_empresa, nit_empresa, correo_empresa, representante_empresa,
         telefono_empresa, direccion_empresa, id_sectorfk,nombre_sector  
         FROM empresa emp
         LEFT  JOIN sectores      sec  ON emp.id_sectorfk=sec.id_sector
         ORDER BY nombre_empresa ASC";
        $respuesta= $this->table($sql);
        return $respuesta;
    }

 //listas de las infoempreas
    public function InfoEmpresa($id_empresa){
        $select ="SELECT id_empresa,
                         nombre_empresa,
                         nit_empresa,
                         id_sectorfk,
                         representante_empresa,
                         correo_empresa,
                         direccion_empresa,
                         telefono_empresa,
                         ciudad_empresa, 
                         nombre_municipio,
                         id_departamentofk,
                         nombre_departamento, 
                         nombre_sector,
                         persona_contacto,
                         telefono_persona
            FROM empresa emp
            LEFT  JOIN sectores      sec  ON emp.id_sectorfk=sec.id_sector  
            LEFT   JOIN municipio     mu  ON emp.ciudad_empresa=mu.id_municipio
            LEFT   JOIN departamentos dep ON mu.id_departamentofk=dep.id_departamento
            WHERE nombre_empresa = :nombre_empresa OR nit_empresa = :nit_empresa";
            $params=array(':nombre_empresa'=>$id_empresa, ':nit_empresa'=>$id_empresa);
                    $resultado = $this->table($select, $params);
            return $resultado;
    }

    //ver documentos
    public function VerDocumentos($id_empresa){
        $sql ="SELECT id_documento, nombre_documento, url_documento, id_empresafk, nombre_empresa 
        FROM documento_empresa doc 
        INNER JOIN empresa emp ON doc.id_empresafk=emp.id_empresa
        WHERE id_empresafk =$id_empresa ORDER BY id_documento ASC";
        $res =$this->table($sql);
        return $res;
    }

    //generas informacion de estudianteas
    public function GenerarInformacionEstudiante(){
        $sql ="SELECT   id_empresa,
                        nombre_empresa,
                        nit_empresa,
                        id_sectorfk,
                        representante_empresa,
                        correo_empresa,
                        direccion_empresa,
                        telefono_empresa,
                        ciudad_empresa, 
                        nombre_municipio,
                        id_departamentofk,
                        nombre_departamento, 
                        nombre_sector
                    FROM empresa emp
                    LEFT  JOIN sectores      sec  ON emp.id_sectorfk=sec.id_sector  
                    LEFT   JOIN municipio     mu  ON emp.ciudad_empresa=mu.id_municipio
                    LEFT   JOIN departamentos dep ON mu.id_departamentofk=dep.id_departamento
                    WHERE estado ='1'";
                    $respuesta = $this->row($sql);
                    return $respuesta;        
      }

    //funcion eliminar empresa
      public function EliminarEmpresa($id_empresa){
        $sql="DELETE FROM empresa WHERE id_empresa = :id_empresa";
        $params=array(':id_empresa'=>$id_empresa);
        $rep=$this->query($sql, $params);
        return $rep;
    }

    //funcion eliminar usuarios empresa
    public function EliminarUsuarioEmpresa($nit_empresa){
        $sql="DELETE FROM usuario WHERE usuario = :usuario";
        $params=array(':usuario'=>$nit_empresa);
        $rep=$this->query($sql, $params);
        return $rep;
    }

    //funcion para eliminar archivos de la solicitud
    public function EliminarArchivos($id_empresa){
        $sql="DELETE FROM documento_empresa WHERE id_empresafk = :id_empresafk";
        $params=array(':id_empresafk'=>$id_empresa);
        $rep=$this->query($sql, $params);
        return $rep;
    }

//funcion para editar el estado de la solicitud
public function EditarEstado($codigo, $estado){
        $sql="UPDATE solicitar_practicantes SET estado_solicitud = :estado_solicitud WHERE id_solicitudp = :id_solicitudp";
        $parametros = array(':id_solicitudp' => $codigo, ':estado_solicitud'=>$estado);
        $resultado = $this->query($sql, $parametros);
        return $resultado;

    }
  
//funcion para cancelar la solicitud de practicantes
public function CancelarSolicitud($txtsolicitud, $txtmotivo){
    $sql="UPDATE  solicitar_practicantes SET id_solicitudp=:id_solicitud,
                                             estado_solicitud=:estado,
                                             motivo_cancelacion=:motivo,
                                             fecha_cancelacion_solicitud=:fecha
                                             WHERE id_solicitudp=:id_solicitud";
   $params=array(':id_solicitud'=>$txtsolicitud,
                  ':estado'=>'4',
                  ':motivo'=>$txtmotivo,
                  ':fecha'=> $this->datetimeNow());
   $respuesta =$this->query($sql, $params);
   return $respuesta;
  }  
  
  //funcion para el proceso de la asolicitud

public function ProcesarSolicitud($txtsolicitud, $txtobservacion){
    $sql="UPDATE  solicitar_practicantes SET id_solicitudp=:id_solicitud,
                                             estado_solicitud=:estado,
                                             observacion_proceso=:observacion,
                                             fecha_proceso_solicitud=:fecha
                                             WHERE id_solicitudp=:id_solicitud";
   $params=array(':id_solicitud'=>$txtsolicitud,
                  ':estado'=>'2',
                  ':observacion'=>$txtobservacion,
                  ':fecha'=> $this->datetimeNow());
   $respuesta =$this->query($sql, $params);
   return $respuesta;
  }   
  
 // funcion para la asignacion de ka solicitu
  public function AsignarSolicitud($txtsolicitud, $txtobservacion){
    $sql="UPDATE  solicitar_practicantes SET id_solicitudp=:id_solicitud,
                                             estado_solicitud=:estado,
                                             observacion_asignacion=:observacion,
                                             fecha_asignacion_solicitud=:fecha
                                             WHERE id_solicitudp=:id_solicitud";
   $params=array(':id_solicitud'=>$txtsolicitud,
                  ':estado'=>'3',
                  ':observacion'=>$txtobservacion,
                  ':fecha'=> $this->datetimeNow());
   $respuesta =$this->query($sql, $params);
   return $respuesta;
  }   

//obtener informacion de la solicitud para el envio del email en los diferentes estados
  public function EmailSolicitud($id_solicitud){
    $select="SELECT id_solicitudp,
                    id_empresafk,
                    programafk, 
                    npracticante_solicitudp,
                    fecha_solicitudp,
                    nombre_empresa,
                    correo_empresa,
                    nombre_programa,
                    municipiofk_solicitudp,
                    nombre_municipio,
                    descripcion_solicitudp,
                    requisitos_solicitudp,
                    fecha_cancelacion_solicitud,
                    motivo_cancelacion,
                    fecha_proceso_solicitud,
                    observacion_proceso,
                    fecha_asignacion_solicitud,
                    observacion_asignacion,
                    estado_solicitud AS valor_solicitud,
                    CASE  
                            WHEN estado_solicitud='2' THEN 'EN PROCESO'
                            WHEN estado_solicitud='3' THEN 'ASIGNADO'      
                            WHEN estado_solicitud='4' THEN 'CANCELADO'                                  
                    END AS estado_solicitud                              
                    FROM solicitar_practicantes  sp
                    INNER JOIN empresa   em  ON sp.id_empresafk=em.id_empresa  
                    INNER JOIN programa  pr  ON sp.programafk=pr.id_programa
                    INNER JOIN municipio m   ON sp.municipiofk_solicitudp=m.id_municipio
                    WHERE id_solicitudp=:id_solicitud ORDER BY id_solicitudp ASC";
                    $params=array(':id_solicitud'=>$id_solicitud);
                    $respuesta =$this->row($select, $params);
                    return $respuesta;
}


}
