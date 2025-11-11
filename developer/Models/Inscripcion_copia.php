<?php
require_once('../Config/PDOconn.php');
class Inscripcion extends db {


//función para insertar estudiantes en programa academico
 public function GuardarInscripcion($txtRegistroIdentificacion,
                                      $txtRegistroTipoIdentificacion,
                                      $txtRegistroNombreEstudiante,
                                      $txtRegistroApellidoEstudiante,
                                      $txtRegistroEmail,
                                      $txtRegistroCelular,
                                      $txtRegistroTelefono,
                                      $txtRegistroFechaNacimiento,
                                      $txtRegistroBarrio,
                                      $txtRegistroDireccion,
                                      $txtRegistroCiudad,
                                      $txtRegistroColegio,
                                      $txtRegistroNivel,
                                      $txtRegistroGraduado,
                                      $txtRegistroUltimoA,
                                      $txtRegistroUltimoNivel,
                                      $txtRegistroEstadoCivil,
                                      $txtRegistroDiscapacidad,
                                      $txtRegistroMulticultura,
                                      $txtRegistroTipoSangre,
                                      $txtRegistroHijos,
                                      $txtRegistroEstrato,
                                      $txtRegistroTransporte,
                                      $txtRegistroZona,
                                      $txtRegistroOcupacion,
                                      $txtRegistroEps,
                                      $txtRegistroSede,
                                      $txtRegistroPeriodo,
                                      $txtRegistroPrograma,
                                      $txtRegistroHorario,
                                      $txtRegistroMedio,
                                      $txtRegistroConvenio,
                                      $txtRegistroOrigen,                                    
                                      $txtRegistroAcudiente,
                                      $txtRegistroTipoDocumento,
                                      $txtRegistroDocumentoAcudiente,
                                      $txtRegistroNacimientoAcudiente,
                                      $txtRegistroGeneroAcudiente,
                                      $txtRegistroCelularAcudiente,
                                      $txtRegistroParentescoAcudiente,
                                      $txtpassword_estudiante,                                           
                                      $txtRegistroPerfil
                                     ){
  
    $insert = "INSERT INTO inscripcion (identificacion,
                                          tipo_identificacionfk,
                                          nombre_estudiante,
                                          apellido_estudiante,
                                          email_estudiante,
                                          celular_estudiante,
                                          telefono_estudiante,
                                          fecha_nacimiento,
                                          barrio_estudiante,
                                          direccion_estudiante,
                                          ciudad_estudiante,
                                          estado_civil,
                                          discapacidad,
                                          multicultura,
                                          tipo_sangre,
                                          numero_hijo,
                                          estrato,
                                          medio_transporte,
                                          zona,
                                          ocupacion,
                                          id_epsfk,
                                          id_sede_inscripcionfk,
                                          id_periodo_inscripcionfk,
                                          id_programa_inscripcionfk,
                                          id_horario_inscripcionfk,
                                          id_medio_inscripcionfk,
                                          id_convenio_inscripcionfk,
                                          registro_origen,
                                          nombre_acudiente,
                                          tipo_identidad_acudiente,
                                          numero_documento_acudiente,
                                          fecha_nacimiento_acudiente,
                                          genero_acudiente,
                                          celular_acudiente,
                                          parentesco,
                                          estado_registro,
                                          estado_inscripcion,
                                          fecha_inscripcion,
                                          usuario_registra_inscripcion,
                                          tipo_inscripcion,
                                          password_estudiante,
                                          id_inscripcion_perfilfk)
          VALUES(:identificacion,
                        :tipo_identificacionfk,
                        :nombre_estudiante,
                        :apellido_estudiante,
                        :email_estudiante,
                        :celular_estudiante,
                        :telefono_estudiante,
                        :fecha_nacimiento,
                        :barrio_estudiante,
                        :direccion_estudiante,
                        :id_colegiofk,
                        :nivel_academico,
                        :graduado,
                        :ultimo_anio,
                        :ultimo_nivel_aprobado,
                        :ciudad_estudiante,
                        :estado_civil,
                        :discapacidad,
                        :multicultura,
                        :tipo_sangre,
                        :numero_hijo,
                        :estrato,
                        :medio_transporte,
                        :zona,
                        :ocupacion,
                        :id_epsfk,
                        :id_sede_inscripcionfk,
                        :id_periodo_inscripcionfk,
                        :id_programa_inscripcionfk,
                        :id_horario_inscripcionfk,
                        :id_medio_inscripcionfk,
                        :id_convenio_inscripcionfk,
                        :registro_origen,
                        :nombre_acudiente,
                        :tipo_identidad_acudiente,
                        :numero_documento_acudiente,
                        :fecha_nacimiento_acudiente,
                        :genero_acudiente,
                        :celular_acudiente,
                        :parentesco,
                        :estado_registro,
                        :estado_inscripcion,
                        :fecha_inscripcion,
                        :usuario_registra_inscripcion,
                        :tipo_inscripcion,
                        :password_estudiante,
                        :id_inscripcion_perfilfk)";

             $params=array(':identificacion'=>$txtRegistroIdentificacion,
                           ':tipo_identificacionfk'=>$txtRegistroTipoIdentificacion,
                           ':nombre_estudiante'=>$txtRegistroNombreEstudiante,
                           ':apellido_estudiante'=>$txtRegistroApellidoEstudiante,
                           ':email_estudiante'=>$txtRegistroEmail,
                           ':celular_estudiante'=>$txtRegistroCelular,
                           ':telefono_estudiante'=>$txtRegistroTelefono,
                           ':fecha_nacimiento'=>$txtRegistroFechaNacimiento,
                           ':barrio_estudiante'=>$txtRegistroBarrio,
                           ':direccion_estudiante'=>$txtRegistroDireccion,
                           ':ciudad_estudiante'=>$txtRegistroCiudad,
                           ':id_colegiofk'=>$txtRegistroColegio,
                           ':nivel_academico'=>$txtRegistroNivel,
                           ':graduado'=>$txtRegistroGraduado,
                           ':ultimo_anio'=>$txtRegistroUltimoA,
                           ':ultimo_nivel_aprobado'=>$txtRegistroUltimoNivel,
                           ':estado_civil'=>$txtRegistroEstadoCivil,
                           ':discapacidad'=>$txtRegistroDiscapacidad,
                           ':multicultura'=>$txtRegistroMulticultura,
                           ':tipo_sangre'=>$txtRegistroTipoSangre,
                           ':numero_hijo'=>$txtRegistroHijos,
                           ':estrato'=>$txtRegistroEstrato,
                           ':medio_transporte'=>$txtRegistroTransporte,
                           ':zona'=>$txtRegistroZona,
                           ':ocupacion'=>$txtRegistroOcupacion,
                           ':id_epsfk'=>$txtRegistroEps,
                           ':id_sede_inscripcionfk'=>$txtRegistroSede,
                           ':id_periodo_inscripcionfk'=>$txtRegistroPeriodo,
                           ':id_programa_inscripcionfk'=>$txtRegistroPrograma,
                           ':id_horario_inscripcionfk'=>$txtRegistroHorario,
                           ':id_medio_inscripcionfk'=>$txtRegistroMedio,
                           ':id_convenio_inscripcionfk'=>$txtRegistroConvenio,
                           ':registro_origen'=>$txtRegistroOrigen,                           
                           ':nombre_acudiente'=>$txtRegistroAcudiente,
                           ':tipo_identidad_acudiente'=>$txtRegistroTipoDocumento,
                           ':numero_documento_acudiente'=>$txtRegistroDocumentoAcudiente,
                           ':fecha_nacimiento_acudiente'=>$txtRegistroNacimientoAcudiente,
                           ':genero_acudiente'=>$txtRegistroGeneroAcudiente,
                           ':celular_acudiente'=>$txtRegistroCelularAcudiente,
                           ':parentesco'=>$txtRegistroParentescoAcudiente,
                           ':estado_registro'=>'1',
                           ':estado_inscripcion'=>'on',
                           ':fecha_inscripcion'=> $this->datetimeNow(),
                           ':usuario_registra_inscripcion'=>'REGISTRO EN LINEA',
                           ':tipo_inscripcion'=>'INSCRIPCION EN LINEA',
                           ':password_estudiante'=>$txtpassword_estudiante,
                           ':id_inscripcion_perfilfk'=>$txtRegistroPerfil);
               $respuesta = $this->query($insert, $params);
                return $respuesta;
    }
//fin función para insertar estudiantes

//funcion para cargar los colegios en la carga acdemica
public function CargarColegio(){
  $sql="SELECT id_colegio as cod,  UPPER(nombre_colegio) as nombre FROM colegio ORDER BY nombre_colegio ASC";
  $respuesta =$this->table($sql);
  return $respuesta; 
}

//funcion actulizar matricula curso

/*public function UpdateMatriculaCurso($id_programa,$id_estudiante){
  $sql="UPDATE matricula_curso SET id_programa_cambiofk = :programa WHERE id_estudiante_matricula_detallefk = :id_estudiante";
    $parametros = array(':programa' => $id_programa,
                        ':id_estudiante'=>$id_estudiante);
    $resultado = $this->query($sql, $parametros);
    return $resultado;
}*/

//funcion para listar los estudiantes inscritos
public function ListarInscritos(){
 $sql="SELECT id_inscripcion, 
       identificacion,
       tipo_identificacionfk,
       nombre_identidad,
       nombre_estudiante,
       apellido_estudiante,
       telefono_estudiante,
       email_estudiante,
       celular_estudiante,
       fecha_nacimiento,
       barrio_estudiante,
       direccion_estudiante,
       ciudad_estudiante,
       id_colegiofk,
       nombre_colegio,
       id_sede_inscripcionfk,
       nombre_sede,
       id_periodo_inscripcionfk,
       periodo,
       id_programa_inscripcionfk,
       nombre_programa,
       valor_programa,
       valor_pension,
       valor_seguro,
       id_horario_inscripcionfk,
       nombre_horario,
       dia_horario,
       id_convenio_inscripcionfk,
       descripcion_convenio,
       des_convenio,
       valor_descuento_convenio,
       valor_pension_convenio,
       id_medio_inscripcionfk,
       origen_medio,
       fecha_inscripcion,
       usuario_registra_inscripcion,
       estado_inscripcion,
       nivel_academico,
       graduado,
       ultimo_anio,
       ultimo_nivel_aprobado,
       estado_civil,
       discapacidad,
       multicultura,
       tipo_sangre,
       numero_hijo,
       estrato,
       medio_transporte,
       zona, 
       ocupacion,
       id_epsfk,
       nombre_eps,
       nombre_acudiente,
       tipo_identidad_acudiente,
       numero_documento_acudiente,
       fecha_nacimiento_acudiente,
       genero_acudiente,
       celular_acudiente,
       parentesco,       
       estado_registro AS valor_registro,
        CASE  
            WHEN estado_registro='1' THEN 'INSCRITO' 
            WHEN estado_registro='2' THEN 'MATRICULADO'                                    
            END AS estado_registro      
       FROM inscripcion i
       INNER JOIN tipo_identidad          ti    ON i.tipo_identificacionfk=ti.id_tipo
       INNER JOIN sede                    s     ON i.id_sede_inscripcionfk=s.id_sede
       INNER JOIN periodo                 p     ON i.id_periodo_inscripcionfk=p.id_periodo
       INNER JOIN programa                pt    ON i.id_programa_inscripcionfk=pt.id_programa
       INNER JOIN horario                 h     ON i.id_horario_inscripcionfk=h.id_horario
       INNER JOIN convenio                c     ON i.id_convenio_inscripcionfk=c.id_convenio
       INNER JOIN medio_entrada           m     ON i.id_medio_inscripcionfk=m.id_medio
       INNER JOIN colegio                col    ON i.id_colegiofk=col.id_colegio
       INNER JOIN eps                    e      ON i.id_epsfk=e.id_eps
       WHERE estado_registro='1' AND estado_inscripcion='on' ORDER BY nombre_estudiante";
       $respuesta =$this->table($sql);
       return $respuesta; 

}
//fin funcion

//funcion para cargas las inscripciones que fueron eliminadas

//funcion para listar los estudiantes inscritos
public function ListarEliminados(){
 $sql="SELECT id_inscripcion, 
       identificacion,
       tipo_identificacionfk,
       nombre_identidad,
       nombre_estudiante,
       apellido_estudiante,
       telefono_estudiante,
       email_estudiante,
       celular_estudiante,
       id_sede_inscripcionfk,
       nombre_sede,
       id_periodo_inscripcionfk,
       periodo,
       id_programa_inscripcionfk,
       nombre_programa,
       nombre_programa,
       valor_programa,
       valor_pension,
       valor_seguro,
       id_horario_inscripcionfk,
       nombre_horario,
       id_convenio_inscripcionfk,
       descripcion_convenio,
       des_convenio,
       id_medio_inscripcionfk,
       origen_medio,
       fecha_inscripcion,
       usuario_registra_inscripcion,
       estado_inscripcion,
       estado_registro AS valor_registro,
        CASE  
            WHEN estado_registro='1' THEN 'INSCRITO' 
            WHEN estado_registro='2' THEN 'MATRICULADO'                                    
            END AS estado_registro      
       FROM inscripcion i
       INNER JOIN tipo_identidad          ti    ON i.tipo_identificacionfk=ti.id_tipo
       INNER JOIN sede                    s     ON i.id_sede_inscripcionfk=s.id_sede
       INNER JOIN periodo                 p     ON i.id_periodo_inscripcionfk=p.id_periodo
       INNER JOIN programa                pt    ON i.id_programa_inscripcionfk=pt.id_programa
       INNER JOIN horario                 h     ON i.id_horario_inscripcionfk=h.id_horario
       INNER JOIN convenio                c     ON i.id_convenio_inscripcionfk=c.id_convenio
       INNER JOIN medio_entrada           m     ON i.id_medio_inscripcionfk=m.id_medio
       WHERE estado_registro='1' AND estado_inscripcion='off' ORDER BY nombre_estudiante ASC LIMIT 10";
       $respuesta =$this->table($sql);
       return $respuesta; 

}


//función para cargar en  los tipos de identificación
    public function CargarIdentidad(){
      $sql="SELECT id_tipo as cod, nombre_identidad as nombre FROM tipo_identidad";
      $respuesta =$this->table($sql);
      return $respuesta;
    }


//public function busqueda de carga ademica para envio de email
public function BusquedaCargaAcademica($idcurso, $idperiodo){
  $sql="SELECT id_carga,
                         id_curso_cargafk,
                         codigo_curso,
                         nombre_sede,
                         nombre_programa,
                         nombre_horario,
                         dia_horario,
                         nombre_modulo,
                         nombre_docente,
                         apellido_docente,
                         id_periodo_cargafk,
                         periodo,
                         fechainicio,
                         fechafin,
                         nombre_ambiente,
                         infra_nombre_tipo_area,
                         fecha_carga,
                         creado_por,
                         link_whatsaap_curso
               FROM carga_academica ca 
               INNER JOIN curso                 c   ON ca.id_curso_cargafk=c.id_curso
               INNER JOIN sede                  s   ON c.id_sede_cursofk=s.id_sede
               INNER JOIN programa              pr  ON c.id_programa_cursofk=pr.id_programa
               INNER JOIN modulo                m   ON ca.id_modulo_cargafk=m.id_modulo
               INNER JOIN horario               h   ON c.id_horario_cursofk=h.id_horario
               INNER JOIN docente               d   ON ca.id_docente_cargafk=d.id_docente
               INNER JOIN periodo               p   ON ca.id_periodo_cargafk=p.id_periodo
               INNER JOIN ambiente              a   ON ca.id_ambiente_cargafk=a.id_ambiente
               INNER JOIN infra_tipo_area       ta  ON a.id_tipofk=ta.infra_id_tipo_area 
               WHERE id_curso_cargafk=:id_curso_cargafk AND id_periodo_cargafk=:id_periodo_cargafk";
     $parametros = array(':id_curso_cargafk' => $idcurso,
                         ':id_periodo_cargafk'=>$idperiodo);
     $resultado = $this->row($sql, $parametros);
     return $resultado;
   }
//fin funcion    

//funcion para cargar los tipos de identificacion
  public function CargarTipoIdentificacion(){
      $sql="SELECT id_tipo as cod, nombre_identidad as nombre FROM tipo_identidad";
      $respuesta =$this->table($sql);
      return $respuesta;
  }

//función para cargar los horario de clases
  public function CargarHorario (){
      $sql="SELECT id_horario AS  cod, CONCAT(nombre_horario,' ','(',dia_horario,')')AS nombre   FROM horario WHERE estado_horario='on' ORDER BY nombre_horario ASC";
      $respuesta =$this->table($sql);
      return $respuesta;      
  }

//funcion

public function CargarConvenios($sedesConvenio,$programasConvenio){
     $sql="SELECT id_convenio AS cod, CONCAT(descripcion_convenio,' ', '[',des_convenio,']','%') AS nombre, id_sede_conveniofk,
                 id_programa_conveniofk FROM convenio
                WHERE id_sede_conveniofk=:id_sede_conveniofk AND id_programa_conveniofk=:id_programa_conveniofk AND estado_convenio='on' ORDER BY descripcion_convenio ASC";
      $parametros = array(':id_sede_conveniofk' => $sedesConvenio,
                          ':id_programa_conveniofk'=>$programasConvenio);
      $resultado = $this->table($sql, $parametros);
    return $resultado;   
}
  
//función  para la sentencia sql de editar el estado de las Inscripciones de activas a inactivas
    public function CambiarEstadoInscripcion($codigo, $estado){
      $sql="UPDATE inscripcion SET estado_inscripcion = :estado_inscripcion WHERE id_inscripcion = :codigo";
      $parametros = array(':estado_inscripcion' => $estado, ':codigo'=>$codigo);
      $resultado = $this->query($sql, $parametros);
      return $resultado;
    }
//fin función 

//funcion cambiar estado estudiante de inscrito a matriculado
public function CambiarEstadoEstudiante($id){
          $valor="2";
          $sql="UPDATE inscripcion SET estado_registro = :estado_registro WHERE id_inscripcion=:codigo";
          $parametros =array(':estado_registro'=>$valor,':codigo'=>$id);
          $respuesta =$this->query($sql, $parametros);
        return $respuesta;
}
 
//fin funcion 


//cargar cursos inscrpciones en programas 
 public function CargarCursosInscripcion($periodos,$sedes, $programas, $horarios){
  $select="SELECT periodo_ofertafk,
                  sede_ofertafk,
                  programa_ofertafk,
                  horario_ofertafk,
                  curso_ofertafk AS cod,
                  codigo_curso AS nombre,        
                  estado_oferta
                  FROM ofertaprograma o INNER JOIN curso c ON c.id_curso=o.curso_ofertafk
                  WHERE periodo_ofertafk=:periodo_ofertafk AND sede_ofertafk=:sede_ofertafk AND programa_ofertafk=:programa_ofertafk AND horario_ofertafk=:horario_ofertafk AND estado_oferta='on' ORDER BY codigo_curso ASC" ;
$parametros= array(':periodo_ofertafk'=>$periodos,
                   ':sede_ofertafk'=>$sedes,
                   ':programa_ofertafk'=>$programas,
                   ':horario_ofertafk'=>$horarios);
$resultado=$this->table($select, $parametros);
return $resultado;
 }

 // función para actualizar la información del estudiante
  public function EditarInscripcion(  $Eid_inscripcion,
                                      $txtEidentificacion,
                                      $txtEtipoidentificacion,
                                      $txtEnombre,
                                      $txtEapellido,
                                      $txtEtelefono,
                                      $txtEfechanacimiento,
                                      $txtEbarrio,
                                      $txtEdireccion,
                                      $txtEciudad,
                                      $txtEcolegio,
                                      $txtEnivel,
                                      $txtEgraduado,
                                      $txtEultimoA,
                                      $txtEultimoNivel,
                                      $txtEestadocivil,
                                      $txtEdiscapacidad,
                                      $txtEmulticultura,
                                      $txtEtiposangre,
                                      $txtEhijos,
                                      $txtEestrato,
                                      $txtEtransporte,
                                      $txtEzona,
                                      $txtEocupacion,
                                      $txtEeps,
                                      $txtEemail,
                                      $txtEcelular,                                 
                                      $txtEnombreacudiente,
                                      $txtEtipodocumento,
                                      $txtEdocumentoacudiente,
                                      $txtEnacimientoacudiente,
                                      $txtEgeneroacudiente,
                                      $txtEcelularacudiente,
                                      $txtEparentesco){
      
  $update="UPDATE inscripcion SET      id_inscripcion=:id_inscripcion,
                                       identificacion = :identificacion,
                                       tipo_identificacionfk = :tipo_identificacionfk,
                                       nombre_estudiante = :nombre_estudiante,
                                       apellido_estudiante = :apellido_estudiante,
                                       telefono_estudiante=:telefono_estudiante,
                                       fecha_nacimiento = :fecha_nacimiento,
                                       barrio_estudiante = :barrio_estudiante,
                                       direccion_estudiante = :direccion_estudiante,
                                       ciudad_estudiante = :ciudad_estudiante,
                                       id_colegiofk=:id_colegiofk,
                                       nivel_academico=:nivel_academico,
                                       graduado=:graduado,
                                       ultimo_anio=:ultimo_anio,
                                       ultimo_nivel_aprobado=:ultimo_nivel_aprobado,
                                       estado_civil = :estado_civil, 
                                       discapacidad=:discapacidad,
                                       multicultura=:multicultura,
                                       tipo_sangre = :tipo_sangre,
                                       numero_hijo=:numero_hijo,
                                       estrato=:estrato,
                                       medio_transporte=:medio_transporte,
                                       zona=:zona,
                                       ocupacion=:ocupacion,
                                       id_epsfk=:id_epsfk,
                                       email_estudiante=:email_estudiante,
                                       celular_estudiante=:celular_estudiante,
                                       nombre_acudiente=:nombre_acudiente,
                                       tipo_identidad_acudiente=:tipo_identidad_acudiente,
                                       numero_documento_acudiente=:numero_documento_acudiente,
                                       fecha_nacimiento_acudiente=:fecha_nacimiento_acudiente,
                                       genero_acudiente=:genero_acudiente,
                                       celular_acudiente=:celular_acudiente,
                                       parentesco=:parentesco
                                       WHERE id_inscripcion= :id_inscripcion";

      $parametros = array(':id_inscripcion'=>$Eid_inscripcion, 
                           ':identificacion'=>$txtEidentificacion,
                           ':tipo_identificacionfk'=>$txtEtipoidentificacion,
                           ':nombre_estudiante'=>$txtEnombre,
                           ':apellido_estudiante'=>$txtEapellido,
                           ':telefono_estudiante'=>$txtEtelefono,
                           ':fecha_nacimiento'=> $txtEfechanacimiento,
                           ':barrio_estudiante'=>$txtEbarrio,
                           ':direccion_estudiante'=>$txtEdireccion,
                           ':id_colegiofk'=>$txtEcolegio,
                           ':nivel_academico'=>$txtEnivel,
                           ':graduado'=>$txtEgraduado,
                           ':ultimo_anio'=>$txtEultimoA,
                           ':ultimo_nivel_aprobado'=>$txtEultimoNivel,
                           ':ciudad_estudiante'=>$txtEciudad,
                           ':estado_civil'=>$txtEestadocivil,
                           ':discapacidad'=>$txtEdiscapacidad,
                           ':multicultura'=>$txtEmulticultura,
                           ':tipo_sangre'=>$txtEtiposangre,
                           ':numero_hijo'=>$txtEhijos,
                           ':estrato'=>$txtEestrato,
                           ':medio_transporte'=>$txtEtransporte,
                           ':zona'=>$txtEzona,
                           ':ocupacion'=>$txtEocupacion,                           
                           ':id_epsfk'=>$txtEeps,
                           ':email_estudiante'=>$txtEemail,
                           ':celular_estudiante'=>$txtEcelular,
                           ':nombre_acudiente'=>$txtEnombreacudiente,
                           ':tipo_identidad_acudiente'=>$txtEtipodocumento,
                           ':numero_documento_acudiente'=>$txtEdocumentoacudiente,
                           ':fecha_nacimiento_acudiente'=>$txtEnacimientoacudiente,
                           ':genero_acudiente'=>$txtEgeneroacudiente,
                           ':celular_acudiente'=>$txtEcelularacudiente,                          
                           ':parentesco'=>$txtEparentesco);
      $respuesta =$this->query($update, $parametros);
      return $respuesta;

        }
 //fin  función para actualizar la información del estudiante

 
//función para insertar estudiantes en programa academico
 public function InscribirEstudiantes($txtRegistroIdentificacion,
                                      $txtRegistroTipoIdentificacion,
                                      $txtRegistroNombreEstudiante,
                                      $txtRegistroApellidoEstudiante,
                                      $txtRegistroEmail,
                                      $txtRegistroCelular,
                                      $txtRegistroTelefono,
                                      $txtRegistroFechaNacimiento,
                                      $txtRegistroBarrio,
                                      $txtRegistroDireccion,
                                      $txtRegistroCiudad,
                                      $txtRegistroColegio,
                                      $txtRegistroNivel,
                                      $txtRegistroGraduado,
                                      $txtRegistroUltimoA,
                                      $txtRegistroUltimoNivel,
                                      $txtRegistroEstadoCivil,
                                      $txtRegistroDiscapacidad,
                                      $txtRegistroMulticultura,
                                      $txtRegistroTipoSangre,
                                      $txtRegistroHijos,
                                      $txtRegistroEstrato,
                                      $txtRegistroTransporte,
                                      $txtRegistroZona,
                                      $txtRegistroOcupacion,
                                      $txtRegistroEps,
                                      $txtRegistroSede,
                                      $txtRegistroPeriodo,
                                      $txtRegistroPrograma,
                                      $txtRegistroHorario,
                                      $txtRegistroMedio,
                                      $txtRegistroConvenio,
                                      $txtRegistroOrigen,                                    
                                      $txtRegistroAcudiente,
                                      $txtRegistroTipoDocumento,
                                      $txtRegistroDocumentoAcudiente,
                                      $txtRegistroNacimientoAcudiente,
                                      $txtRegistroGeneroAcudiente,
                                      $txtRegistroCelularAcudiente,
                                      $txtRegistroParentescoAcudiente,
                                      $txtpassword_estudiante,                                                                                 
                                      $txtRegistroPerfil
                                     ){

    $creado_por=$_SESSION['nombres'];


  
    $insert = "INSERT INTO inscripcion (identificacion,
                                          tipo_identificacionfk,
                                          nombre_estudiante,
                                          apellido_estudiante,
                                          email_estudiante,
                                          celular_estudiante,
                                          telefono_estudiante,
                                          fecha_nacimiento,
                                          barrio_estudiante,
                                          direccion_estudiante,
                                          ciudad_estudiante,
                                          id_colegiofk,
                                          nivel_academico,
                                          graduado,
                                          ultimo_anio,
                                          ultimo_nivel_aprobado,
                                          estado_civil,
                                          discapacidad,
                                          multicultura,
                                          tipo_sangre,
                                          numero_hijo,
                                          estrato,
                                          medio_transporte,
                                          zona,
                                          ocupacion,
                                          id_epsfk,
                                          id_sede_inscripcionfk,
                                          id_periodo_inscripcionfk,
                                          id_programa_inscripcionfk,
                                          id_horario_inscripcionfk,
                                          id_medio_inscripcionfk,
                                          id_convenio_inscripcionfk,
                                          registro_origen,
                                          nombre_acudiente,
                                          tipo_identidad_acudiente,
                                          numero_documento_acudiente,
                                          fecha_nacimiento_acudiente,
                                          genero_acudiente,
                                          celular_acudiente,
                                          parentesco,
                                          estado_registro,
                                          estado_inscripcion,
                                          fecha_inscripcion,
                                          usuario_registra_inscripcion,
                                          tipo_inscripcion,
                                          password_estudiante,
                                          foto_estudiante,
                                          id_inscripcion_perfilfk)
          VALUES(:identificacion,
                        :tipo_identificacionfk,
                        :nombre_estudiante,
                        :apellido_estudiante,
                        :email_estudiante,
                        :celular_estudiante,
                        :telefono_estudiante,
                        :fecha_nacimiento,
                        :barrio_estudiante,
                        :direccion_estudiante,
                        :ciudad_estudiante,
                        :id_colegiofk,
                        :nivel_academico,
                        :graduado,
                        :ultimo_anio,
                        :ultimo_nivel_aprobado,
                        :estado_civil,
                        :discapacidad,
                        :multicultura,
                        :tipo_sangre,
                        :numero_hijo,
                        :estrato,
                        :medio_transporte,
                        :zona,
                        :ocupacion,
                        :id_epsfk,
                        :id_sede_inscripcionfk,
                        :id_periodo_inscripcionfk,
                        :id_programa_inscripcionfk,
                        :id_horario_inscripcionfk,
                        :id_medio_inscripcionfk,
                        :id_convenio_inscripcionfk,
                        :registro_origen,
                        :nombre_acudiente,
                        :tipo_identidad_acudiente,
                        :numero_documento_acudiente,
                        :fecha_nacimiento_acudiente,
                        :genero_acudiente,
                        :celular_acudiente,
                        :parentesco,
                        :estado_registro,
                        :estado_inscripcion,
                        :fecha_inscripcion,
                        :usuario_registra_inscripcion,
                        :tipo_inscripcion,
                        :password_estudiante,
                        :foto_estudiante,
                        :id_inscripcion_perfilfk)";

             $params=array(':identificacion'=>$txtRegistroIdentificacion,
                           ':tipo_identificacionfk'=>$txtRegistroTipoIdentificacion,
                           ':nombre_estudiante'=>$txtRegistroNombreEstudiante,
                           ':apellido_estudiante'=>$txtRegistroApellidoEstudiante,
                           ':email_estudiante'=>$txtRegistroEmail,
                           ':celular_estudiante'=>$txtRegistroCelular,
                           ':telefono_estudiante'=>$txtRegistroTelefono,
                           ':fecha_nacimiento'=>$txtRegistroFechaNacimiento,
                           ':barrio_estudiante'=>$txtRegistroBarrio,
                           ':direccion_estudiante'=>$txtRegistroDireccion,
                           ':ciudad_estudiante'=>$txtRegistroCiudad,
                           ':id_colegiofk'=>$txtRegistroColegio,
                           ':nivel_academico'=>$txtRegistroNivel,
                           ':graduado'=>$txtRegistroGraduado,
                           ':ultimo_anio'=>$txtRegistroUltimoA,
                           ':ultimo_nivel_aprobado'=>$txtRegistroUltimoNivel,
                           ':estado_civil'=>$txtRegistroEstadoCivil,
                           ':discapacidad'=>$txtRegistroDiscapacidad,
                           ':multicultura'=>$txtRegistroMulticultura,
                           ':tipo_sangre'=>$txtRegistroTipoSangre,
                           ':numero_hijo'=>$txtRegistroHijos,
                           ':estrato'=>$txtRegistroEstrato,
                           ':medio_transporte'=>$txtRegistroTransporte,
                           ':zona'=>$txtRegistroZona,
                           ':ocupacion'=>$txtRegistroOcupacion,
                           ':id_epsfk'=>$txtRegistroEps,
                           ':id_sede_inscripcionfk'=>$txtRegistroSede,
                           ':id_periodo_inscripcionfk'=>$txtRegistroPeriodo,
                           ':id_programa_inscripcionfk'=>$txtRegistroPrograma,
                           ':id_horario_inscripcionfk'=>$txtRegistroHorario,
                           ':id_medio_inscripcionfk'=>$txtRegistroMedio,
                           ':id_convenio_inscripcionfk'=>$txtRegistroConvenio,
                           ':registro_origen'=>$txtRegistroOrigen,                           
                           ':nombre_acudiente'=>$txtRegistroAcudiente,
                           ':tipo_identidad_acudiente'=>$txtRegistroTipoDocumento,
                           ':numero_documento_acudiente'=>$txtRegistroDocumentoAcudiente,
                           ':fecha_nacimiento_acudiente'=>$txtRegistroNacimientoAcudiente,
                           ':genero_acudiente'=>$txtRegistroGeneroAcudiente,
                           ':celular_acudiente'=>$txtRegistroCelularAcudiente,
                           ':parentesco'=>$txtRegistroParentescoAcudiente,
                           ':estado_registro'=>'1',
                           ':estado_inscripcion'=>'on',
                           ':fecha_inscripcion'=> $this->datetimeNow(),
                           ':usuario_registra_inscripcion'=>$creado_por,
                           ':tipo_inscripcion'=>'PROCESO ADMISION',
                           ':password_estudiante'=>$txtpassword_estudiante,
                           ':foto_estudiante'=>'assets/images/fotoperfil/user.png',
                           ':id_inscripcion_perfilfk'=>$txtRegistroPerfil);
               $respuesta = $this->query($insert, $params);
                return $respuesta;
    }
//fin función para insertar estudiantes





//función para cargar los diferentes medios de entrada del estudiantes 
public function CargarMedioEntradaInterno(){
 $select="SELECT id_medio AS cod,
                 id_interna_actividadfk,
                 nombre_actividad AS nombre,
                 origen_medio,
                 estado_medio
            FROM entrada_interna ei 
            INNER JOIN actividad       a  ON ei.id_interna_actividadfk=a.id_actividad
            INNER JOIN medio_entrada  me  ON ei.id_interna_mediofk=me.id_medio
            WHERE origen_medio='INTERNO' AND estado_medio='on' ORDER BY nombre_actividad ASC";
            $respuesta = $this->table($select);
        return $respuesta;
 }
//fin función para cargar los medio de entrada de estudiantes

public function CargarMedioEntradaAsesor(){
 $select="SELECT id_medio AS cod,
                 id_asesor_asesorfk,
                CONCAT(UPPER(nombres_usuario), '-','(ASESOR EDUCATIVO)') AS nombre,
                 origen_medio,
                 estado_medio
            FROM entrada_asesor ea 
            INNER JOIN usuario        u  ON ea.id_asesor_asesorfk=u.codigo_usu
            INNER JOIN medio_entrada  me ON ea.id_asesor_mediofk=me.id_medio
            WHERE origen_medio='ASESOR' ORDER BY nombres_usuario ASC";
        $respuesta=$this->table($select);
        return $respuesta;
}

//función sql para generar la ficha de impresion de inscripcion de estudiante
  public function GenerarInformacionEstudiante($id_pdf){
  $sql ="SELECT id_inscripcion_programa,
                id_inscripcionfk,
                id_programafk,
                id_horariofk,
                nombre_horario,
                nombre_programa,
                id_sedefk,
                nombre_sede,
                identificacion_estudiante,
                nombre_estudiante,
                apellido_estudiante,
                email_estudiante,
                fechanacimiento,
                dir_estudiante,
                genero,
                barrio,
                estrato,
                telefono_estudiante,
                celular_estudiante,
                tipo_identificacionfk,
                nombre_tipo,
                codigo,
                nombre,
                id_mediofk,
                nombre_medio,
                nombre_acudiente,
                apellido_acudiente,
                telefono_acudiente,
                zona,
                discapacidad,
                ars,
                eps,
                aseguradora,
                medio_transporte,
                nivel_formacion,
                ocupacion,
                multicultura,
                tipo_sangre,
                parentesco, 
                colegio,
                titulo,
                anio,
                lugar_expedicion,
                estado_civil,
                lugar_residencia,
                lugarnacimiento,
                fecha_registro,
                foto_perfil       
                FROM inscripcion_programa  ip
INNER JOIN programa             p ON ip.id_programafk=p.id_programa
INNER JOIN sede                 s ON p.id_sedefk=s.id_sede
INNER JOIN inscripcion          i ON ip.id_inscripcionfk=i.id_inscripcion
INNER JOIN tipo_identificacion  t ON i.tipo_identificacionfk=t.id_tipoidentificacion
INNER JOIN con_ciudades         c ON i.ciudadfk=c.codigo
INNER JOIN medio_entrada        m ON i.id_mediofk=m.id_medio
INNER JOIN horario              h ON ip.id_horariofk=h.id_horario
WHERE id_inscripcion = :id_inscripcion";
$parametros = array(':id_inscripcion' => $id_pdf);
$respuesta = $this->row($sql,$parametros);
return $respuesta;        
}
//fin funcion para generar la ficha de impresion de inscripcion de estudiante


//funcion para cargar las sedes
public function CargarSedes(){
   $select = "SELECT id_sede as cod, nombre_sede as nombre FROM sede WHERE estado_sede = 'on'";
   $resultado = $this->table($select);
   return $resultado;
   
 }
 //fin funcion


//funcion para cargar ebtidad por modo de pagos
public function CargarEntidadPorModoPago($RmodoPago){
   $select = "SELECT id_financia as cod, nombre_financia as nombre FROM entidad_financia WHERE estado_financia = :estado AND modo_pago =:modo_pago ORDER BY nombre_financia ASC";
   $parametros = array(':modo_pago' =>$RmodoPago, ':estado' =>'on');
   $resultado = $this->table($select, $parametros);
 return $resultado;
   
 }
//fin funcion


//funcion para cargar las eps para el registro de inscripción de los estudaintes
public function CargarEps (){
   $select = "SELECT id_eps as cod, upper(nombre_eps) as nombre FROM eps ORDER BY nombre_eps ASC";
   $resultado = $this->table($select);
   return $resultado;
 }


//funcion para cargar las entidades de financiancion
public function cargarEntidadFinanciacion(){
 $select = "SELECT id_financia as cod, nombre_financia as nombre FROM entidad_financia WHERE estado_financia = 'on' ORDER BY nombre_financia ASC";
 $resultado = $this->table($select);
 return $resultado;
}
//fin funcion

//funcion para cargar los programas por sedes
public function CargarProgramas($sedes){
    $select = "SELECT id_programa as cod, nombre_programa as nombre FROM programa
     WHERE id_sedefk = :id_sedefk AND estado_programa = :estado ORDER BY nombre_programa ASC";
     $parametros = array(':id_sedefk' => $sedes, ':estado' =>'on');
    $resultado = $this->table($select, $parametros);
    return $resultado;
    
  }
//fin funcion


//funcion para cargar todos los programas sin parametros
public function CargarTodosProgramas(){
    $select = "SELECT id_programa as cod, nombre_programa as nombre FROM programa WHERE estado_programa = 'on' ORDER BY nombre_programa  ASC";
    $resultado = $this->table($select);
    return $resultado;
    
}
//fin funcion



//funcion para cargar los periodos academicos por sedes de academicas
/*public function CargarPeriodosOferta($sedes, $periodo){
  $select="SELECT DISTINCTROW periodo_ofertafk as cod, periodo as nombre,  estado_oferta, sede_ofertafk
                  FROM ofertaprograma op INNER JOIN periodo p ON op.periodo_ofertafk=p.id_periodo
                  WHERE estado_oferta='on' AND sede_ofertafk=:sede_ofertafk AND periodo=:periodo ORDER BY periodo ASC";
                  $parametros=array(':sede_ofertafk'=>$sedes,
                                    ':periodo'=>$periodo );
                  $resultado = $this->table($select, $parametros);
                   return $resultado;
  }*/

// fin funcion

//funcion para cargar los programas por sedes y periodos
public function CargarProgramasOferta($sedes, $periodos){
  $select="SELECT  periodo_ofertafk,
                    programa_ofertafk AS cod,
                    sede_ofertafk,
                    nombre_programa AS nombre, estado_oferta 
                    FROM ofertaprograma op INNER JOIN programa p ON op.programa_ofertafk=p.id_programa 
                    WHERE estado_oferta='on' AND sede_ofertafk=:sede AND periodo_ofertafk=:periodo
                    GROUP BY     programa_ofertafk
                    ORDER BY nombre_programa ASC";
                            $parametros=array(':sede'=>$sedes,
                                              ':periodo'=>$periodos);
                            $resultado = $this->table($select, $parametros);
                            return $resultado;
}
//fin funcion  



//funcion para cargar los periodos academicos por sedes de academicas
public function CargarPeriodosOferta($sedes){
  $select="SELECT DISTINCTROW periodo_ofertafk as cod, periodo as nombre,  estado_oferta, sede_ofertafk
                  FROM ofertaprograma op INNER JOIN periodo p ON op.periodo_ofertafk=p.id_periodo
                  WHERE estado_periodo='on' AND estado_oferta='on' AND sede_ofertafk=:sede_ofertafk  ORDER BY periodo ASC";
                  $parametros=array(':sede_ofertafk'=>$sedes );
                  $resultado = $this->table($select, $parametros);
                   return $resultado;
  }

// fin funcion




//funcion para cargar los periodos para la consulta de matriculas
public function CargarPeriodosConsulta($sedes){
  $select="SELECT DISTINCTROW periodo_ofertafk as cod, periodo as nombre,  estado_oferta, sede_ofertafk
                  FROM ofertaprograma op INNER JOIN periodo p ON op.periodo_ofertafk=p.id_periodo
                  WHERE estado_oferta='on' AND estado_periodo='on' AND sede_ofertafk=:sede_ofertafk  ORDER BY periodo ASC";
                  $parametros=array(':sede_ofertafk'=>$sedes);
                  $resultado = $this->table($select, $parametros);
                   return $resultado;
  }

// fin funcion


// funcion cargar horario programadados para la oferta de inscripciones´
  public function CargarHorariosOferta($sedes, $periodos, $programas){
            $select="SELECT DISTINCTROW periodo_ofertafk,
                  sede_ofertafk,
                  programa_ofertafk,
                  horario_ofertafk AS cod,
                  dia_horario,
                  CONCAT(nombre_horario,'(',dia_horario,')') AS nombre, estado_oferta
              FROM ofertaprograma op 
              INNER JOIN periodo        p       ON op.periodo_ofertafk=p.id_periodo
              INNER JOIN programa       pro     ON op.programa_ofertafk=pro.id_programa
              INNER JOIN horario        h       ON op.horario_ofertafk=h.id_horario
              WHERE estado_oferta='on' AND periodo_ofertafk=:periodo_ofertafk AND programa_ofertafk=:programa_ofertafk AND sede_ofertafk=:sede_ofertafk ORDER BY nombre_horario ASC";
    $parametros=array(':sede_ofertafk'=>$sedes,
                      ':periodo_ofertafk'=>$periodos,
                      ':programa_ofertafk'=>$programas );
    $resultado = $this->table($select, $parametros);
    return $resultado;
}  

//funcion para cargar descuentos
public function CargarDescuentos(){
   $select = "SELECT id_descuento as cod, nombre_descuento as nombre FROM descuento 
   WHERE estado_descuento='on' ORDER BY nombre_descuento ASC";
   $resultado = $this->table($select);
   return $resultado;
 }
// fin funcion

//funcion cargar los descuentos
public function BuscarInfoDescuentos($BuscarInfoDescuentos){
     $select = "SELECT * FROM descuento WHERE id_descuento = :id_descuento AND estado_descuento = :estado";
     $parametros = array(':id_descuento' =>$BuscarInfoDescuentos, ':estado' => 'on');
     $resultado = $this->row($select,$parametros);
     return $resultado;
 }
// fin funcion


//funcion buscar estudiantes inscritos para el envio del email
 public function BuscarInfoEstudiantes($txtRegistroIdentificacion){
    $select = "SELECT id_inscripcion, 
                       identificacion,
                       tipo_identificacionfk,
                       nombre_identidad,
                       nombre_estudiante,
                       apellido_estudiante,
                       telefono_estudiante,
                       email_estudiante,
                       celular_estudiante,
                       fecha_nacimiento,
                       barrio_estudiante,
                       direccion_estudiante,
                       ciudad_estudiante,
                       id_colegiofk,
                       nombre_colegio,
                       nivel_academico,
                       graduado,
                       ultimo_anio,
                       ultimo_nivel_aprobado,
                       estado_civil,
                       discapacidad,
                       multicultura,
                       tipo_sangre,
                       numero_hijo,
                       estrato,
                       medio_transporte,
                       zona,
                       ocupacion,
                       id_epsfk,
                       id_sede_inscripcionfk,
                       nombre_sede,
                       id_periodo_inscripcionfk,
                       periodo,
                       id_programa_inscripcionfk,
                       nombre_programa,
                       id_horario_inscripcionfk,
                       nombre_horario,
                       dia_horario,
                       id_convenio_inscripcionfk,
                       descripcion_convenio,
                       id_medio_inscripcionfk,
                       origen_medio,
                       fecha_inscripcion,
                       usuario_registra_inscripcion,
                       estado_registro AS valor_registro,
                       CASE  
                       WHEN estado_registro='1' THEN 'INSCRITO' 
                       WHEN estado_registro='2' THEN 'MATRICULADO'                                    
                       END AS estado_registro    
                       FROM inscripcion i
                       INNER JOIN tipo_identidad          ti    ON i.tipo_identificacionfk=ti.id_tipo
                       INNER JOIN sede                    s     ON i.id_sede_inscripcionfk=s.id_sede
                       INNER JOIN colegio                 col   ON i.id_colegiofk=col.id_colegio
                       INNER JOIN periodo                 p     ON i.id_periodo_inscripcionfk=p.id_periodo
                       INNER JOIN programa                pt    ON i.id_programa_inscripcionfk=pt.id_programa
                       INNER JOIN horario                 h     ON i.id_horario_inscripcionfk=h.id_horario
                       INNER JOIN convenio                c     ON i.id_convenio_inscripcionfk=c.id_convenio
                       INNER JOIN medio_entrada           m     ON i.id_medio_inscripcionfk=m.id_medio
                       WHERE identificacion = :identificacion AND estado_inscripcion='on'";
     $parametros = array(':identificacion' =>$txtRegistroIdentificacion);
     $resultado = $this->row($select,$parametros);
     return $resultado;
 }


//edistar modo de pago
public function EditarModoPago($Eid_iscripcion,$EentidadFinanciacion){
  $update="UPDATE inscripcion_programa SET id_financiafk=:id_financia WHERE id_inscripcionfk=:id_inscripcion";
  $parametros=array(':id_financia'=>$Eid_iscripcion,
                      ':id_inscripcion'=>$EentidadFinanciacion);
  $resultado = $this->query($update, $parametros);
  return $resultado;
}


//editar programa academico
public function EditarProgramaAcademico($Eid_iscripcion,$Eprograma, $Edescuento){
  $update="UPDATE inscripcion_programa SET id_programafk=:id_programa, id_descuentofk=:id_descuento  WHERE id_inscripcionfk=:id_inscripcion";
  $parametros=array(':id_programa'=>$Eprograma,
                    ':id_inscripcion'=>$Eid_iscripcion,
                    ':id_descuento'=>$Edescuento);
  $resultado = $this->query($update, $parametros);
  return $resultado;
}


//cargar periodos
public function CargarPeriodo(){
    $select = "SELECT id_periodo as cod, periodo as nombre FROM periodo WHERE estado_periodo = 'on' ORDER BY periodo ASC";
    $resultado = $this->table($select);
return $resultado;
}


//funcion validar inscripcion en programa 
 public function ValidarInscripcionPrograma($identificacion, $idprograma){
 $select = "SELECT trim(identificacion) as identificacion,
                        nombre_estudiante,
                        apellido_estudiante,
                        id_programa_inscripcionfk FROM inscripcion WHERE identificacion = :identificacion AND id_programa_inscripcionfk = :id_programa_inscripcionfk";
   $parametros = array(':identificacion'=>$identificacion, ':id_programa_inscripcionfk' =>$idprograma);
   $resultado = $this->row($select,$parametros);
   return $resultado;
 }
//fin funcion  



//funcion para validar el numero del tiket de pago 
public function ValidarTicketPago($Rnticket,$RentidadFinanciacion){
$select = "SELECT ticket_numero, id_matricula_financiafk from matricula WHERE ticket_numero=:ticket_numero AND id_matricula_financiafk=:id_matricula_financiafk";
  $parametros = array(':ticket_numero'=>$Rnticket, ':id_matricula_financiafk' =>$RentidadFinanciacion);
  $resultado = $this->row($select,$parametros);
  return $resultado;
}
//fin funcion

//funcion matricula estudiante curso

public function MatriculaCurso($Rid_inscripcion,$Rcurso){
  $insert ="INSERT INTO matricula_curso(id_estudiante_matricula_detallefk,
                                        id_cursofk,
                                        estado_matricula_curso,
                                        modulo_cruzado,
                                        organizado_curso,
                                        matricula_activa,
                                        periodo_cruce,
                                        modulo_adicional,
                                        fecha_matricula_curso)
               VALUES(:id_estudiante_matricula_detallefk,
                      :id_cursofk,
                      :estado_matricula_curso,
                      :modulo_cruzado,
                      :organizado_curso,
                      :matricula_activa,
                      :periodo_cruce,
                      :modulo_adicional,
                      :fecha_matricula_curso)";
                     $parametros = array(':id_estudiante_matricula_detallefk'=>$Rid_inscripcion,
                                          ':id_cursofk'=>$Rcurso,
                                          ':estado_matricula_curso'=>"on",
                                          ':modulo_cruzado'=>"1",
                                          ':organizado_curso'=>"1",
                                          ':matricula_activa'=>"1",
                                          ':modulo_adicional'=>"1",
                                          ':periodo_cruce'=>"0",
                                          ':fecha_matricula_curso'=>$this->datetimenow());
                    $resultado = $this->query($insert, $parametros);
return $resultado;
}


//funcion para validar la entrada del email del estudiante
public function ValidarEmailEstudiante($Remail){

  $select="SELECT email FROM usuario u, inscripcion i , docente d 
           WHERE u.email=:email_estudiante OR i.email_estudiante=:email_estudiante OR d.email_docente=:email_estudiante
           GROUP BY 1 OR 2 OR 3";
  $parametros = array(':email_estudiante'=>$Remail);
  $resultado = $this->row($select, $parametros);
  return $resultado;
}
//fin funcion



// funcion gabrar inscripcion en programa// guardar matricula
public function InscripcionPrograma($Rid_inscripcion,
                                    $Rfolio,
                                    $RentidadFinanciacion,
                                    $RvalorPrograma,
                                    $RvalorPension,
                                    $RvalorProgramaDes,
                                    $RvalorPensionDes,
                                    $Rnticket,
                                    $Rvalorticket,
                                    $Rdiploma,
                                    $Rcc,
                                    $Racta,
                                    $Rcertificado,
                                    $Robs){

                $timestamp = date("Y-m-d-H-i-s");
               
                $creado_por=$_SESSION['nombres'];
                
                $insert ="INSERT INTO matricula (id_matricula_inscripcionfk,
                folio,
                id_matricula_financiafk,
                valor_programa, 
                valor_pension,
                valor_programades, 
                valor_pensiondes,
                ticket_numero,
                valor_pago,
                doc_diploma,
                doc_cedula,
                doc_acta,
                doc_certificado,
                observacion,
                estado_matricula,
                usuario_registra_matricula,
                fecha_registra_matricula)
                VALUES(:id_matricula_inscripcionfk,
                       :folio,
                       :id_matricula_financiafk,
                       :valor_programa,
                       :valor_pension,
                       :valor_programades,
                       :valor_pensiondes,
                       :ticket_numero,
                       :valor_pago,
                       :doc_diploma,
                       :doc_cedula,
                       :doc_acta,
                       :doc_certificado,
                       :observacion,
                       :estado_matricula,
                       :usuario_registra_matricula,
                       :fecha_registra_matricula)";
                      $parametros = array(':id_matricula_inscripcionfk'=>$Rid_inscripcion,
                                         ':folio'=>$Rfolio,
                                         ':id_matricula_financiafk'=>$RentidadFinanciacion,
                                         ':valor_programa' => $RvalorPrograma,
                                         ':valor_pension' => $RvalorPension,
                                         ':valor_programades' => $RvalorProgramaDes,
                                         ':valor_pensiondes' => $RvalorPensionDes,
                                         ':ticket_numero' => $Rnticket,
                                         ':valor_pago' => $Rvalorticket,
                                         ':doc_diploma'=> $Rdiploma,
                                         ':doc_cedula'=>$Rcc,
                                         ':doc_acta'=> $Racta,
                                         ':doc_certificado'=> $Rcertificado,
                                         ':observacion'=>$Robs,
                                         ':estado_matricula'=>'on',
                                         ':usuario_registra_matricula'=>$creado_por,
                                         ':fecha_registra_matricula'=>$timestamp);
$resultado = $this->query($insert, $parametros);
return $resultado;
}
// fin funcion


///fin funcion imprimir ficha de matricula
public function GenerarVolantePago($id_pdf){
$select = "SELECT id_inscripcion, 
                   nombre_estudiante,
                   apellido_estudiante,
                   id_mediofk,
                   nombre_medio,
                   id_inscripcion_programa,
                   id_inscripcionfk,
                   id_programafk,
                   id_horariofk,
                   nombre_horario,
                   total_pago,
                   nombre_programa,
                   id_sedefk,
                   nombre_sede,
                   ciudad_sede,
                   id_financiafk,
                   nombre_financia,
                   modo_pago
                   FROM inscripcion   i 
                   INNER JOIN medio_entrada           m  ON i.id_mediofk=m.id_medio
                   INNER JOIN inscripcion_programa    ip ON ip.id_inscripcionfk=i.id_inscripcion
                   INNER JOIN horario                 h  ON ip.id_horariofk=h.id_horario
                   INNER JOIN programa                p  ON ip.id_programafk=p.id_programa
                   INNER JOIN sede                    s  ON p.id_sedefk=s.id_sede
                   INNER JOIN entidad_financia        ef ON ip.id_financiafk=ef.id_financia
                   WHERE id_inscripcion = :id_inscripcion";
                   $parametros = array(':id_inscripcion' =>$id_pdf);
                   $resultado = $this->row($select,$parametros);
     return $resultado;         

  }
// fin funcion


//funcion validar inscripcion en programa 
 public function VerInformacionInscrito($IDinscripcion){
 $select = "SELECT id_inscripcion_programa,
                     id_inscripcionfk,
                     nombre_estudiante,
                     apellido_estudiante,
                     id_programafk,
                     nombre_programa,
                     id_descuentofk,
                     nombre_descuento,
                     total_carrera,
                     total_descuento,
                     total_pago,
                     fecha_inscripcion_programa,
                     id_financiafk,
                     modo_pago,
                     nombre_financia,
                     id_horariofk,
                     nombre_horario
       FROM inscripcion_programa ip
       INNER JOIN inscripcion     i  ON ip.id_inscripcionfk=i.id_inscripcion
       INNER JOIN programa        p  ON ip.id_programafk=p.id_programa
       INNER JOIN descuento       d  ON ip.id_descuentofk=d.id_descuento
       INNER JOIN entidad_financia      ef ON ip.id_financiafk=ef.id_financia
       INNER JOIN horario               h  ON ip.id_horariofk=h.id_horario
       WHERE id_inscripcionfk = :id_inscripcion";
       $parametros = array(':id_inscripcion'=>$IDinscripcion);
       $resultado = $this->table($select,$parametros);
       return $resultado;
 }
//fin funcion  


//funcion para guardar los colegios desde la isncripcion 
public function GuardarColegio($txtnomcolegio){

      $select ="INSERT  into colegio(nombre_colegio)values(:nombre_colegio)";

      $parametros = array(':nombre_colegio'=>$txtnomcolegio);
      $resultado = $this->query($select,$parametros);
      return $resultado;
 }


 //funcion para guardar las eps
public function GuardarEps($txtnomeps){
  $select ="INSERT  into eps(nombre_eps)values(:nombre_eps)";

  $parametros = array(':nombre_eps'=>$txtnomeps);
  $resultado = $this->query($select,$parametros);
  return $resultado;
 }


//////funcion para busquedas de estudiantes matriculados por medio de entrada asesor
public function BuscarInscritoMedioAsesor($txtRegistroIdentificacion){
  $select="SELECT id_inscripcion,
                  identificacion,
                  nombre_estudiante,
                  apellido_estudiante,
                  id_medio_inscripcionfk,
                  fecha_inscripcion,
                  origen_medio,
                  estado_medio,
       UPPER(nombres_usuario) AS nombre_actividad, email
       FROM inscripcion i
       INNER JOIN medio_entrada me  ON i.id_medio_inscripcionfk=me.id_medio
       INNER JOIN entrada_asesor ea ON me.id_medio=ea.id_asesor_mediofk
       INNER JOIN usuario        us ON ea.id_asesor_asesorfk=us.codigo_usu
       WHERE identificacion=:identificacion ";
       $parametros = array(':identificacion'=>$txtRegistroIdentificacion);
       $resultado = $this->row($select,$parametros);
       return $resultado;

}
 
//////funcion para busquedas de estudiantes inscritos por medio de entrada interna
public function BuscarInscritoMedioInterno($txtRegistroIdentificacion){
  $select="SELECT id_inscripcion,
                  identificacion,
                  nombre_estudiante,
                  apellido_estudiante,
                  id_medio_inscripcionfk,
                  fecha_inscripcion,
                  origen_medio,
                  nombre_actividad
       FROM inscripcion i
       INNER JOIN medio_entrada   me  ON i.id_medio_inscripcionfk=me.id_medio
       INNER JOIN entrada_interna ei  ON me.id_medio=ei.id_interna_mediofk
       INNER JOIN actividad       a   ON ei.id_interna_actividadfk=a.id_actividad
        WHERE identificacion=:identificacion";
       $parametros = array(':identificacion'=>$txtRegistroIdentificacion);
       $resultado = $this->row($select,$parametros);
       return $resultado;

}

//funcion apra busqueda del tipo de entrada del estudiante

public function BuscarInscritoTipoEntrada($txtRegistroIdentificacion){
  $select="SELECT identificacion, registro_origen  FROM inscripcion";
       $parametros = array(':identificacion'=>$txtRegistroIdentificacion);
       $resultado = $this->row($select,$parametros);
       return $resultado;
  
}


//funcion para la carga de kas inducciones de estudaintes
function CargarInduccion($Cperiodo){

 $select="SELECT id_induccion AS cod, codigo_induccion AS nombre, id_induccion_periodofk, cupo_induccion FROM induccion WHERE id_induccion_periodofk =: id_induccion_periodofk  ORDER BY nombre ASC";
   $parametros = array(':id_induccion_periodofk'=>$Cperiodo);
   $resultado = $this->table($select,$parametros);
   
   return $resultado;
 
}


//funcion para la toma de la foto en la inscripcion
public function GuardarFoto($Fid_inscripcion, $Foto){
   $sql ="UPDATE inscripcion SET foto_estudiante=:foto_estudiante WHERE id_inscripcion=:id_inscripcion";
   $parametros =array(':id_inscripcion'=>$Fid_inscripcion,
                      ':foto_estudiante'=>$Foto);
        $respuesta =$this->query($sql, $parametros);
        return $respuesta;
}

//funcion para contar los estudiantes matriculados
public function ContarMatriculados(){
  $sql="SELECT COUNT(*) AS cantidad FROM inscripcion WHERE estado_registro=2";
  $respuesta =$this->row($sql);
  return $respuesta;
}

//funcion para contar los estudiantes que se encuentra inscritos

public function ContarInscritos(){
  $sql="SELECT COUNT(*) AS cantidad FROM inscripcion WHERE estado_registro=1 AND estado_inscripcion='on'";
  $respuesta =$this->row($sql);
  return $respuesta;
}

//funcion para contar las inscripciones eliminadas

public function ContarEliminados(){
  $sql="SELECT COUNT(*) AS cantidad FROM inscripcion WHERE estado_inscripcion='off'";
  $respuesta =$this->row($sql);
  return $respuesta;
}



//funcion contar matriculados con documentos pendientes

public function ContarDocumentosPendientes(){
  $sql="SELECT COUNT(*) AS cantidad
         FROM matricula 
         WHERE doc_diploma='false' OR doc_cedula='false' OR doc_ti='false' OR doc_acta='false' OR doc_certificado='false'";
  $respuesta =$this->row($sql);
  return $respuesta; 
}


//funcion listar estudiantes matriculados con documentos pendientes
public function listarDocumentosPendientes(){
  $select="SELECT id_matricula,
                  id_matricula_inscripcionfk,
                  id_periodo_inscripcionfk,
                  identificacion,
                  apellido_estudiante,
                  nombre_estudiante,
                  celular_estudiante,
                  telefono_estudiante,
                  email_estudiante,       
                  folio,
                  doc_diploma,
                  doc_cedula,
                  doc_ti,
                  doc_acta,
                  doc_certificado,
                  usuario_registra_matricula
         FROM matricula m
         INNER JOIN inscripcion i
         ON m.id_matricula_inscripcionfk=i.id_inscripcion
         WHERE doc_diploma='false' OR doc_cedula='false' OR doc_ti='false' OR doc_acta='false' OR doc_certificado='false'ORDER BY apellido_estudiante ASC";
         $respuesta =$this->table($select);
         return $respuesta;
}

//funcion actualizar informacion de documentos de matricula de estudiante
public function ActualizarDocumentosMatricula($txtEidmatricula,$Ediploma,$Ecc, $Eacta, $Ecertificado){
          $sql="UPDATE matricula SET doc_diploma = :diploma, doc_cedula=:cedula, doc_acta=:acta, doc_certificado=:certificado WHERE id_matricula=:id_matricula";
          $parametros =array(':diploma'=>$Ediploma,
                             ':cedula'=>$Ecc,
                             ':acta'=>$Eacta,
                             ':certificado'=>$Ecertificado,
                             ':id_matricula'=>$txtEidmatricula);
          $respuesta =$this->query($sql, $parametros);
        return $respuesta;
}

//funcion para el envio de email de documentos pendientes en la matricula
public function EnviarEmailDocumentosFaltantes($txtidmatricula){
$sql="SELECT id_matricula,
         id_matricula_inscripcionfk,
         folio,
         nombre_estudiante,
         apellido_estudiante,
         email_estudiante,
         id_sede_inscripcionfk,
         nombre_sede,
         id_programa_inscripcionfk,
         nombre_programa,    
         id_horario_inscripcionfk,
         nombre_horario,
         dia_horario,   
         doc_diploma,
         doc_cedula,
         doc_ti,
         doc_acta,
         doc_certificado,
         usuario_registra_matricula
         FROM matricula m 
         INNER JOIN inscripcion i ON m.id_matricula_inscripcionfk=i.id_inscripcion
         INNER JOIN sede        s ON i.id_sede_inscripcionfk=s.id_sede
         INNER JOIN programa    p ON i.id_programa_inscripcionfk=p.id_programa
         INNER JOIN horario     h ON i.id_horario_inscripcionfk=h.id_horario
         WHERE (id_matricula=:id_matricula) AND (doc_cedula='false' OR doc_acta='false' OR doc_ti='false' OR doc_certificado='false' OR doc_cedula='false')";
          $parametros =array(':id_matricula'=>$txtidmatricula);
          $respuesta =$this->row($sql, $parametros);
        return $respuesta;
}

//funcion para actualizar la información de inscripcion, sede, progra,a. horarios

public function ActualizarInscripcion($txtEidinscripcion,$txtERegistroPeriodo,$txtERegistroSede,$txtERegistroPrograma,$txtERegistroHorario,$txtERegistroConvenio){
          $sql="UPDATE inscripcion SET id_sede_inscripcionfk = :sede,
                                       id_periodo_inscripcionfk=:periodo,
                                       id_programa_inscripcionfk=:programa,
                                       id_horario_inscripcionfk=:horario,
                                       id_convenio_inscripcionfk=:convenio
                                       WHERE id_inscripcion=:id_inscripcion";
          $parametros =array(':id_inscripcion'=>$txtEidinscripcion,
                             ':periodo'=>$txtERegistroPeriodo,
                             ':sede'=>$txtERegistroSede,
                             ':programa'=>$txtERegistroPrograma,
                             ':horario'=>$txtERegistroHorario,
                             ':convenio'=>$txtERegistroConvenio);
          $respuesta =$this->query($sql, $parametros);
        return $respuesta;
}

//funcion para el ennvio del email de estudiante matriculado
public function EnviarEmailMatricula($txtidinscricion){
                $sql="SELECT id_inscripcion,
                            identificacion,
                            nombre_estudiante,
                            apellido_estudiante,
                            id_programa_inscripcionfk,
                            nombre_programa,
                            id_sede_inscripcionfk,
                            nombre_sede,
                            id_horario_inscripcionfk,
                            nombre_horario,
                            dia_horario,
                            id_periodo_inscripcionfk,
                            periodo,
                            id_cursofk,
                            codigo_curso,
                            fecha_matricula_curso,
                            estado_registro,
                            email_estudiante
                            FROM inscripcion i 
                            INNER JOIN matricula_curso mc ON i.id_inscripcion = mc.id_estudiante_matricula_detallefk
                            INNER JOIN curso c            ON mc.id_cursofk=c.id_curso
                            INNER JOIN programa p         ON i.id_programa_inscripcionfk=p.id_programa
                            INNER JOIN sede     s         ON i.id_sede_inscripcionfk=s.id_sede
                            INNER JOIN horario  h         ON i.id_horario_inscripcionfk=h.id_horario
                            INNER JOIN periodo  pp        ON i.id_periodo_inscripcionfk=pp.id_periodo
                            WHERE id_inscripcion=:id_inscripcion";  
             $parametros =array(':id_inscripcion'=>$txtidinscricion);
             $respuesta =$this->row($sql, $parametros);
             return $respuesta;
  }

  //funcion para la actualizacion de la informacion de la inscripcion del estudiante


public function ActualizarInformacionInscripcion($txtREidinscripcion,
                                                 $txtREidentificacion,
                                                 $txtREtipoidentificacion,
                                                 $txtREnombre,
                                                 $txtREapellido,
                                                 $txtREemail,
                                                 $txtREcelular,
                                                 $txtREtelefono,
                                                 $txtREfechanacimiento,
                                                 $txtREbarrio,
                                                 $txtREdireccion,
                                                 $txtREciudad,
                                                 $txtREcolegio,
                                                 $txtREnivel,
                                                 $txtREgraduado,
                                                 $txtREultimoA,
                                                 $txtREultimoNivel,
                                                 $txtREestadocivil,
                                                 $txtREdiscapacidad,
                                                 $txtREmulticultura,
                                                 $txtREtiposangre,
                                                 $txtREhijos,
                                                 $txtREtransporte,
                                                 $txtREzona,
                                                 $txtREocupacion,
                                                 $txtREestrato,
                                                 $txtREeps,
                                                 $txtREnombreacudiente,
                                                 $txtREtipodocumento,
                                                 $txtREdocumentoacudiente,
                                                 $txtREnacimientoacudiente,
                                                 $txtREgeneroacudiente,
                                                 $txtREcelularacudiente,
                                                 $txtREparentesco){

          $sql="UPDATE inscripcion SET id_inscripcion=:id_inscripcion,
                                       identificacion=:identificacion,
                                       tipo_identificacionfk=:tipo_identificacion,
                                       nombre_estudiante=:nombre_estudiante,
                                       apellido_estudiante=:apellido_estudiante,
                                       email_estudiante=:email_estudiante,
                                       celular_estudiante=:celular_estudiante,
                                       telefono_estudiante=:telefono_estudiante,
                                       fecha_nacimiento=:fecha_nacimiento,
                                       barrio_estudiante=:barrio,
                                       direccion_estudiante=:direccion,
                                       ciudad_estudiante=:ciudad,
                                       id_colegiofk=:colegio,
                                       nivel_academico=:nivel,
                                       graduado=:graduado,
                                       ultimo_anio=:ultimo_anio,
                                       ultimo_nivel_aprobado=:ultimo_nivel_aprobado,
                                       estado_civil=:estado_civil,
                                       discapacidad=:discapacidad,
                                       multicultura=:multicultura,
                                       tipo_sangre=:tipo_sangre,
                                       numero_hijo=:numero_hijo,
                                       medio_transporte=:medio_transporte,
                                       zona=:zona,
                                       ocupacion=:ocupacion,
                                       estrato=:estrato,                                     
                                       id_epsfk=:id_eps,
                                       nombre_acudiente=:nombre_acudiente,
                                       tipo_identidad_acudiente=:tipo_identidad_acudiente,
                                       numero_documento_acudiente=:numero_documento_acudiente,
                                       fecha_nacimiento_acudiente=:fecha_nacimiento_acudiente,
                                       genero_acudiente=:genero_acudiente,
                                       celular_acudiente=:celular_acudiente,
                                       parentesco=:parentesco
                                       WHERE id_inscripcion=:id_inscripcion";
          $parametros =array(':id_inscripcion'=>$txtREidinscripcion,
                             ':identificacion'=>$txtREidentificacion,
                             ':tipo_identificacion'=>$txtREtipoidentificacion,
                             ':nombre_estudiante'=>$txtREnombre,
                             ':apellido_estudiante'=>$txtREapellido,
                             ':email_estudiante'=>$txtREemail,
                             ':celular_estudiante'=>$txtREcelular,
                             ':telefono_estudiante'=>$txtREtelefono,
                             ':fecha_nacimiento'=>$txtREfechanacimiento,
                             ':barrio'=>$txtREbarrio,
                             ':direccion'=>$txtREdireccion,
                             ':ciudad'=>$txtREciudad,
                             ':colegio'=>$txtREcolegio,
                             ':nivel'=>$txtREnivel,
                             ':graduado'=>$txtREgraduado,
                             ':ultimo_anio'=>$txtREultimoA,
                             ':ultimo_nivel_aprobado'=>$txtREultimoNivel,
                             ':estado_civil'=>$txtREestadocivil,
                             ':discapacidad'=>$txtREdiscapacidad,
                             ':multicultura'=>$txtREmulticultura,
                             ':tipo_sangre'=>$txtREtiposangre,
                             ':numero_hijo'=>$txtREhijos,
                             ':medio_transporte'=>$txtREtransporte,                             
                             ':zona'=>$txtREzona,                             
                             ':ocupacion'=>$txtREocupacion,
                             ':estrato'=>$txtREestrato,                             
                             ':id_eps'=>$txtREeps,
                             ':nombre_acudiente'=>$txtREnombreacudiente,
                             ':tipo_identidad_acudiente'=>$txtREtipodocumento,
                             ':numero_documento_acudiente'=>$txtREdocumentoacudiente,
                             ':fecha_nacimiento_acudiente'=>$txtREnacimientoacudiente,
                             ':genero_acudiente'=>$txtREgeneroacudiente,
                             ':celular_acudiente'=>$txtREcelularacudiente,
                             ':parentesco'=>$txtREparentesco);
          $respuesta =$this->query($sql, $parametros);
        return $respuesta;
}
//funcion para cambiar el email del estudiante
public function CambiarEmail($txtidinscripcion,$txtemail){
  $sql="UPDATE inscripcion SET id_inscripcion = :id,
                               email_estudiante=:email
                               WHERE id_inscripcion=:id";
  $parametros =array(':id'=>$txtidinscripcion,
                     ':email'=>$txtemail);
  $respuesta =$this->query($sql, $parametros);
return $respuesta;
}


//funcion para el cambio de identidad
public function CambiarIdentidad($txtidinscripcion,$txtidentidad, $txttipo, $txtpass){
  $sql="UPDATE inscripcion SET id_inscripcion = :id,
                               identificacion=:identidad,
                               tipo_identificacionfk=:tipo,
                               password_estudiante=:pass
                               WHERE id_inscripcion=:id";
  $parametros =array(':id'=>$txtidinscripcion,
                     ':identidad'=>$txtidentidad,
                     ':tipo'=>$txttipo,
                     ':pass'=>$txtpass);
  $respuesta =$this->query($sql, $parametros);
return $respuesta;
}

//funcion para validar la identidad
public function ValidarIdentidad($identificacion){
$select="SELECT identificacion from inscripcion WHERE identificacion=:identidad";
$parametros =array(':identidad'=>$identificacion);
$respuesta =$this->row($select, $parametros);
return $respuesta;
}

}