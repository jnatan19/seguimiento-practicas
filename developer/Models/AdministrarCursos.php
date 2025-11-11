<?php
  require($_SERVER['DOCUMENT_ROOT'].'/SiigaCenter/'. 'developer/Config/PDOConn.php');
  class  AdministrarCursos extends db {
    
  //funcion guardar la nueva carga academica ///  
  function newHorario($estado_carga,
                        $id_docentefk,
                        $id_cursodetallefk,
                        $id_periodofk,
                        $id_modulofk) {
       try {
        $insert = "INSERT INTO carga_academica (estado_carga,
                                               id_docentefk, 
                                               id_cursodetallefk,
                                               id_periodofk,
                                               id_modulofk,
                                               fecha_carga_academica)
                                               VALUES (:estado_carga,
                                                       :id_docentefk,
                                                       :id_cursodetallefk,
                                                       :id_periodofk,
                                                       :id_modulofk,
                                                       :fecha_carga_academica)";
        $parametros = array(
          ":estado_carga" => $estado_carga, 
          ":id_docentefk"=> (int)$id_docentefk, 
          ":id_cursodetallefk" => (int)$id_cursodetallefk,
          ":id_periodofk" => (int)$id_periodofk,
          ":id_modulofk" => (int)$id_modulofk,
          ':fecha_carga_academica'=> $this->datetimeNow(),
        );
        $resultado = $this->query($insert, $parametros);
        return $resultado;
    }  catch (Exception $ex) {
      echo $ex;
    }
  }

//fin funcion

//funcion guardar un nuevo curso  
function GuardarCurso( $Rid_sedefk,
                           $Rid_programafk,
                           $Rid_horariofk,
                           $Rid_salonfk,
                           $Restado,
                           $Rcodigocurso){
      try {
        $sql= "INSERT INTO curso(id_sedefk,
                           id_programafk, 
                           id_horariofk,
                           id_salonfk,
                           estado_curso,
                           codigocurso)
             VALUES (:id_sedefk,
                     :id_programafk,
                     :id_horariofk,
                     :id_salonfk,
                     :estado_curso, 
                     :codigocurso)";
        $params = array(
          ":id_sedefk" => (int)$Rid_sedefk,
          ":id_programafk" => (int)$Rid_programafk,
          ":id_horariofk" => (int)$Rid_horariofk,
          ":id_salonfk" => (int)$Rid_salonfk,
          ":estado_curso" => $Restado,
          ":codigocurso"=> $Rcodigocurso
        );
        
        $resultado = $this->query($sql, $params);
        return $resultado;
      } catch (Exception $ex) {
        echo $ex;
      }
      
    }

//funcion guardar cursos


//funcion cargar horarios
function CargarHorarios() {
        $sql = "SELECT  id_horario AS cod, nombre_horario AS nombre FROM horario WHERE estado = 'on'";
        $resultado = $this->table($sql);
        return $resultado;
    }

//fin funcion

//funcion cargar modulos segun la version del pensum y el programa academico
public function CargarModulosCurso($id_sedefk,$id_programafk){
      $select = "SELECT  id_modulo AS cod,
                         id_modulo_programafk,
                         id_modulo_sedefk,
                         nombre_modulo AS nombre,
                         estado_modulo
          FROM modulo m
          INNER JOIN programa p       ON m.id_modulo_programafk=p.id_programa
          INNER JOIN sede s           ON m.id_modulo_sedefk=s.id_sede
          WHERE id_modulo_sedefk = :id_modulo_sedefk AND id_modulo_programafk=:id_modulo_programafk AND estado_modulo='on'";
                         $parametros = array(":id_modulo_sedefk" => $id_sedefk,
                                             ":id_modulo_programafk"=>$id_programafk);
                         $resultado=$this->table($select, $parametros);
      return $resultado;
}
//fin funcion


//funcion cargar modulos segun la version del pensum y el programa academico
public function CargarModulosCursoEdicion($id_versionfk,$id_programafk){
      $select = "SELECT id_modulo as cod,
                         id_programafk,
                         id_sedefk,
                         nombre_programa,
                         intensidad_horas,
                         nombre_modulo as nombre,
                         codmodulo,
                         estado_modulo,
                         fechacreado_modulo,
                         id_versionfk,
                         nombre_version,
                         nombre_sede
                         FROM modulo m
                         INNER JOIN programa p ON m.id_programafk=p.id_programa
                         INNER JOIN version_pensum v ON m.id_versionfk=v.id_version 
                         INNER JOIN sede s           ON p.id_sedefk=s.id_sede
                         WHERE id_versionfk = :id_versionfk AND id_programafk=:id_programafk AND estado_modulo='on'";
                         $parametros = array(":id_versionfk" => $id_versionfk, ":id_programafk"=>$id_programafk);
                         $resultado=$this->table($select, $parametros);
      return $resultado;
}
//fin funcion



//funcion cargar periodos
public function CargarPeriodos(){
      $select = "SELECT id_periodo AS cod, periodo AS nombre
                 FROM periodo WHERE estado_periodo = 'on' ORDER by id_periodo ASC";
                 $resultado = $this->query($select);
      return $resultado;
    }
// fin funcion

// funcion cambiar estado de carga de academica
function CambiarEstadoCarga($id_carga_academica,$estado_carga) {
        $sql = "UPDATE carga_academica  SET estado_carga=:estado_carga WHERE id_carga_academica = :id_carga_academica";
        $parametros = array(":id_carga_academica" => $id_carga_academica,":estado_carga"=>$estado_carga);
        $resultado = $this->query($sql, $parametros);
        return $resultado;
    }
// fin funcion

//funcion cambiar estado del curso 
function CambiarEstadoCurso($codigo,$estado) {
        $sql = "UPDATE curso SET estado_curso=:estado_curso WHERE id_cursodetalle = :id_cursodetalle";
        $parametros = array(":id_cursodetalle" => $codigo, ":estado_curso"=>$estado);
        $resultado = $this->query($sql, $parametros);
        return $resultado;
    }
//fin funcion


//funcion listar los docentes para crear la carga academica
 public function ListarDocentes($id_modulo){
      $sqlModuloDocente = "SELECT id_docentefk FROM modulo_docente WHERE id_modulofk = :id_modulo";
      $paramsModuloDocente = array(":id_modulo" => $id_modulo);
      $docentesIds = $this->table($sqlModuloDocente, $paramsModuloDocente);
      $docentes = array();
      foreach ($docentesIds as $idDocente) {
        $sqlDocente = "SELECT nombre_docente, apellido_docente, id_docente FROM docente WHERE id_docente = :id_docente";
        $paramsDocente = array(":id_docente" => $idDocente["id_docentefk"]);
        $docente = $this->row($sqlDocente, $paramsDocente);
        array_push($docentes, $docente);
      }
      return $docentes;
    }
//fin funcion


//funcion listar los docentes para crear la modificacion de la carga academica
 public function ListarDocentesEditar($Eid_modulo){
      $sqlModuloDocente = "SELECT id_docentefk FROM modulo_docente WHERE id_modulofk = :Eid_modulo";
      $paramsModuloDocente = array(":Eid_modulo" => $Eid_modulo);
      $docentesIds = $this->table($sqlModuloDocente, $paramsModuloDocente);
      $docentes = array();
      foreach ($docentesIds as $idDocente) {
        $sqlDocente = "SELECT nombre_docente, apellido_docente, id_docente FROM docente WHERE id_docente = :id_docente";
        $paramsDocente = array(":id_docente" => $idDocente["id_docentefk"]);
        $docente = $this->row($sqlDocente, $paramsDocente);
        array_push($docentes, $docente);
      }
      return $docentes;
    }
//fin funcion




//funcion validar la creacion del curso en la base de dartos
    public function ValidarCurso($Rcodigocurso){
        $sql="SELECT * FROM curso WHERE codigocurso = :codigocurso";
        $params = array(':codigocurso'=>$Rcodigocurso);
        $resultado=$this->row($sql, $params);
        return $resultado;
    }
//fin fucion para validar la creacion del curso en la base de datos



//funcion para validar la carga academica en el docente
public function ValidarModuloCarga($id_modulo, $id_curso){
   $sql="SELECT id_modulofk, id_cursodetallefk from carga_academica 
         WHERE id_modulofk=:id_modulo AND id_cursodetallefk=:id_curso";
         $params = array(':id_modulo'=>$id_modulo,':id_curso'=>$id_curso);
         $resultado=$this->row($sql, $params);
         return $resultado;
}
//finfuncion



//funcion para validar la carga academica en el docente
public function ValidarPeriodoCarga($id_periodo, $id_curso){
   $sql="SELECT id_periodofk, id_cursodetallefk from carga_academica 
         WHERE id_periodofk=:id_periodo AND id_cursodetallefk=:id_curso";
         $params = array(':id_periodo'=>$id_periodo,':id_curso'=>$id_curso);
         $resultado=$this->row($sql, $params);
         return $resultado;
}
//finfuncion



//funcion para validar cruces de horarios en las cargar de los docentes
public function ValidarCruceCarga($id_periodo, $id_docente, $id_horario){
   $sql="SELECT id_carga_academica,
                id_docentefk,
                id_cursodetallefk,
                id_docentefk,
                id_horariofk
                FROM curso c 
                INNER JOIN carga_academica ca ON c.id_cursodetalle=ca.id_cursodetallefk  
                WHERE id_periodofk=:id_periodo AND id_docentefk=:id_docente AND id_horariofk=:id_horario";
                $params = array(':id_periodo'=>$id_periodo,':id_docente'=>$id_docente,':id_horario'=>$id_horario);
         $resultado=$this->row($sql, $params);
         return $resultado;
}

//fin funcion



//funcion listas los modulos de la carga academica de un curso seleccionado 
public function CargaAcademica($id_cursodetalle){ 
      $select = "SELECT * FROM carga_academica
                INNER JOIN docente ON docente.id_docente = carga_academica.id_docentefk
                INNER JOIN periodo ON periodo.id_periodo= carga_academica.id_periodofk
                INNER JOIN modulo  ON modulo.id_modulo = carga_academica.id_modulofk
                INNER JOIN curso   ON curso.id_cursodetalle = carga_academica.id_cursodetallefk
                WHERE id_cursodetalle=:id_cursodetalle";
                $params=array(':id_cursodetalle'=>$id_cursodetalle);
                $resultado = $this->table($select,$params);
                return $resultado;
  }
// fin funcion


public function ListarEstudiantesRelacionados($IdCursoDetalle){
  $select="SELECT id_matricula,
                  id_inscripcion_programa_fk,
                  id_curso_detallefk,
                  codigocurso,
                  fecha_matricula_curso,
                  id_periodofk,
                  estado_matricula,
                  identificacion_estudiante,
                  nombre_estudiante,
                  apellido_estudiante
                  FROM matricula m
         INNER JOIN matricula_curso      mc       ON m.id_matricula=mc.id_estudiante_matricula_cursofk
         INNER JOIN curso                c        ON mc.id_curso_detallefk=c.id_cursodetalle
         INNER JOIN inscripcion_programa ip       ON m.id_inscripcion_programa_fk=ip.id_inscripcion_programa
         INNER JOIN inscripcion          i        ON ip.id_inscripcionfk=i.id_inscripcion
         WHERE id_curso_detallefk=:id_curso_detallefk";
         $params=array(":id_curso_detallefk"=>$IdCursoDetalle);
         $resultado = $this->table($select,$params);
         return $resultado;
     

  }
//funcion consulta el pensum de un curso seleccionado
public function PensumCurso($id_programa){
  $select="SELECT id_modulo, nombre_modulo, id_modulo_programafk, intensidad_horas, estado_modulo 
                 FROM modulo
                 WHERE id_modulo_programafk=:id_modulo_programafk AND estado_modulo='on' ORDER BY nombre_modulo";
                 $params=array(':id_modulo_programafk'=>$id_programa);
                 $resultado=$this->table($select,$params);
                 return $resultado;
}
//fin funcion


//funcion consulta de modulos por programar 
public function ModulosPorProgramar($id_curso, $id_programa){
  $select="SELECT id_modulo,
                  nombre_modulo,
                  estado_modulo,
                  intensidad_horas,
                  id_programafk,
                  nombre_programa
       FROM modulo m
       INNER JOIN programa p ON m.id_programafk=p.id_programa
       WHERE m.id_programafk=:id_programa AND m.id_modulo NOT IN (Select id_modulofk From carga_academica ca WHERE ca.id_cursodetallefk=:id_curso) ORDER BY nombre_modulo";
  $params=array(':id_curso'=>$id_curso, ':id_programa'=>$id_programa);
  $resultado=$this->table($select,$params);
  return $resultado;
}
//fin funcion


//funcion listar cursos
    public function ListarCursos(){
      $select = "SELECT * FROM curso
                INNER JOIN salon ON salon.id_salon = curso.id_salonfk
                INNER JOIN sede ON sede.id_sede = curso.id_sedefk
                INNER JOIN programa ON programa.id_programa = curso.id_programafk
                INNER JOIN horario  ON horario.id_horario = curso.id_horariofk";

        $respuesta=$this->table($select);
        return $respuesta;
    }
// fin funcion

//funcion cargar sedes
public function CargarSedes(){
      $select ="SELECT id_sede AS cod, nombre_sede AS nombre FROM sede WHERE estado_sede = 'on'";
      $resultado = $this->table($select);
      return $resultado;
    }
    
// fin funcion

//funcion cargar los programas academicos  
public function CargarProgramas($selectSedes){
      $select = "SELECT id_programa AS cod, nombre_programa AS nombre 
      FROM programa WHERE id_sedefk = :id_sedefk AND estado_programa =:estado";
      $parametros = array(':id_sedefk' => $selectSedes, ':estado' => 'on');
      $resultado = $this->table($select,$parametros);
      return $resultado;
    }

public function CargarSalones($selectSedes){
      $select = "SELECT id_salon AS cod, nombre_salon  AS nombre
      FROM salon WHERE id_sedefk = :id_sedefk AND estado_salon= :estado";
      $parametros = array(':id_sedefk' => $selectSedes, ':estado'=>'on');
      $resultado = $this ->table($select,$parametros);
      return $resultado;
    }


// funcion cambiar estado de carga de academica
function ActualizarCargaAcademica($Eidcarga,$Eidperiodo,$Eidmodulo,$Eiddocente) {
        $sql = "UPDATE carga_academica  SET id_docentefk=:id_docentefk,
                                            id_modulofk=:id_modulofk,
                                            id_periodofk=:id_periodofk WHERE id_carga_academica = :id_carga_academica";
        $parametros = array(":id_carga_academica" => $Eidcarga,":id_docentefk"=>$Eiddocente, ":id_modulofk"=>$Eidmodulo,":id_periodofk"=>$Eidperiodo);
        $resultado = $this->query($sql, $parametros);
        return $resultado;
    }
// fin funcion




//funcion listar los estudiantes matriculados en un programa academico
public function ConsultaEstudiantes($IdprogramaMatricula,$IdHorario,$IdSede){ 
      $select = "SELECT id_matricula,
       id_inscripcion_programa_fk,
       id_programafk,
       nombre_programa,
       id_sedefk,
       nombre_sede,
       id_inscripcionfk,
       identificacion_estudiante,
       nombre_estudiante,
       apellido_estudiante,
       id_horariofk,
       nombre_horario,
       estado_inscripcion,
       estado_estudiante as valor_estado,
         CASE 
                            WHEN estado_estudiante='1' THEN 'Registrado' 
                            WHEN estado_estudiante='2' THEN 'Inscrito'
                            WHEN estado_estudiante='3' THEN 'Matriculado'
                            WHEN estado_estudiante='4' THEN 'Matriculado Curso'
                            WHEN estado_estudiante='5' THEN 'Aplazado'
                            WHEN estado_estudiante='6' THEN 'Retirado'
                            WHEN estado_estudiante='7' THEN 'Egresado'                            
       END AS estado_estudiante,  
       id_periodofk,
       periodo,
       estado_matricula,
       fecha_matricula
       FROM matricula m 
 INNER JOIN inscripcion_programa    ip ON m.id_inscripcion_programa_fk=ip.id_inscripcion_programa
 INNER JOIN programa                p  ON ip.id_programafk=p.id_programa
 INNER JOIN sede                    s  ON p.id_sedefk=s.id_sede
 INNER JOIN periodo                 pe ON m.id_periodofk=pe.id_periodo
 INNER JOIN inscripcion             i  ON ip.id_inscripcionfk=i.id_inscripcion
 INNER JOIN horario                 h  ON ip.id_horariofk=h.id_horario
 WHERE id_programafk=:id_programa AND id_horariofk=:id_horario AND id_sedefk=:id_sede";
$params=array(":id_programa"=>$IdprogramaMatricula,":id_horario"=>$IdHorario, ":id_sede"=>$IdSede);
$resultado = $this->table($select,$params);
return $resultado;
 }
// fin funcion


//validar si el curso creado contiene asignado modulo y carga academica para matricula de estudiante

public function ValidarMatriculaCurso($Mcidcurso){
  $select="SELECT id_cursodetallefk FROM carga_academica WHERE id_cursodetallefk=:id_curso";
  $params=array(":id_curso"=>$Mcidcurso);
  $resultado = $this->table($select,$params);
  return $resultado;
}
//fin funcion

//funcion matrcular estudiante en cursos
public function MatriculaCurso($Mcidcurso,$Mcidmatricula){
    $fecha=date('m-d-Y');
    $sql="INSERT INTO matricula_curso(id_estudiante_matricula_cursofk,
                                      id_curso_detallefk,
                                      fecha_matricula_curso)
                                VALUES(:id_matricula,
                                       :id_curso,
                                       :fecha_matricula_curso)";
        $params=array(':id_matricula'=>$Mcidmatricula,
                      ':id_curso'=>$Mcidcurso,
                      ':fecha_matricula_curso'=>$fecha);
        $resultado =$this->query($sql,$params);
        return $resultado;

    }

//fin funcion

//cambiar estado estudiante de inscrito a matriculado
public function CambiarEstadoEstudiante($Mcidinscripcion){
          $valor="4";
          $sql="UPDATE inscripcion SET estado_estudiante = :estado WHERE id_inscripcion=:codigo";
          $parametros =array(':estado'=>$valor,':codigo'=>$Mcidinscripcion);
          $respuesta =$this->query($sql, $parametros);
        return $respuesta;
}
//fin funcion 

//funcion ver modulos programados a estudiantes matriculados a un curso
public function VerModulosProgramados($id_matricula_curso){
        $sql="SELECT id_carga_academica,
                     id_docentefk,
                     id_cursodetallefk,
                     id_periodofk,
                     id_modulofk,
                     nombre_modulo,
                     nombre_docente,
                     apellido_docente,
                     periodo,
                     fechainicio,
                     fechafin
    from carga_academica ca 
    inner join docente d on ca.id_docentefk=d.id_docente
    inner join curso   c on ca.id_cursodetallefk=c.id_cursodetalle
    inner join modulo  m on ca.id_modulofk=m.id_modulo
    inner join periodo p on ca.id_periodofk=p.id_periodo
    WHERE id_cursodetallefk=:id_cursodetalle";
    $parametros=array(':id_cursodetalle'=>$id_matricula_curso);
    $respuesta=$this->table($sql,$parametros);
    return $respuesta;
   }
//fin funcion

//public función estudiantes por matricular en curso
/*public function ListarEstudiantePorMatricularEnCurso(){
  $sql="SELECT id_matricula,
             id_inscripcion_programa_fk,
             id_programafk,
             nombre_programa,
             id_sedefk,
             nombre_sede,
             id_inscripcionfk,
             identificacion_estudiante,
             nombre_estudiante,
             apellido_estudiante,
             id_horariofk,
             nombre_horario,
             estado_inscripcion,
             estado_estudiante as valor_estado,
             CASE 
                            WHEN estado_estudiante='1' THEN 'Registrado' 
                            WHEN estado_estudiante='2' THEN 'Inscrito'
                            WHEN estado_estudiante='3' THEN 'Matriculado'
                            WHEN estado_estudiante='4' THEN 'Matriculado Curso'
                            WHEN estado_estudiante='5' THEN 'Aplazado'
                            WHEN estado_estudiante='6' THEN 'Retirado'
                            WHEN estado_estudiante='7' THEN 'Egresado'                            
            END AS estado_estudiante,  
             id_periodofk,
             periodo,
             estado_matricula,
             fecha_matricula
             FROM matricula m 
       INNER JOIN inscripcion_programa    ip ON m.id_inscripcion_programa_fk=ip.id_inscripcion_programa
       INNER JOIN programa                p  ON ip.id_programafk=p.id_programa
       INNER JOIN sede                    s  ON p.id_sedefk=s.id_sede
       INNER JOIN periodo                 pe ON m.id_periodofk=pe.id_periodo
       INNER JOIN inscripcion             i  ON ip.id_inscripcionfk=i.id_inscripcion
       INNER JOIN horario                 h  ON ip.id_horariofk=h.id_horario
       WHERE estado_estudiante='3' AND estado_matricula='on' AND estado_estudiante='3'";
       $respuesta=$this->table($sql);
       return $respuesta;
}
//fin funcion*/


//funcion listado de cursos disponible segun el estudiante seleccionado
public function ListadoCursoDisponible($id_programa,$id_horario){
  $sql="SELECT id_cursodetalle,
               id_salonfk,
               estado_curso,
               nombre_sede,
               id_programafk,
               nombre_programa,
               codigocurso,
               id_horario,
               nombre_horario,
               dia
              FROM curso c 
               INNER JOIN sede     s ON s.id_sede=c.id_sedefk
               INNER JOIN programa p ON p.id_programa=c.id_programafk
               INNER JOIN horario  h ON h.id_horario=c.id_horariofk
               WHERE estado_curso='on' AND id_programafk=:id_programa AND id_horario=:id_horario";
    $parametros=array(':id_programa'=>$id_programa, 'id_horario'=>$id_horario);
    $respuesta=$this->table($sql,$parametros);
    return $respuesta;

}

//fin funcion

//funcion matricular estudiantes en curso 
function MatriculaCursoV2($id_curso,$id_matricula) {
    $fecha=date('m-d-Y');
    $sql="INSERT INTO matricula_curso(id_estudiante_matricula_cursofk,
                                      id_curso_detallefk,
                                      fecha_matricula_curso)
                                VALUES(:id_matricula,
                                       :id_curso,
                                       :fecha_matricula_curso)";

        $params=array(':id_matricula'=>$id_matricula,
                      ':id_curso'=>$id_curso,
                      ':fecha_matricula_curso'=>$fecha);
        $resultado =$this->query($sql,$params);
        return $resultado;
    }
//fin funcion

// esta funcion no se esta usando, los estudiante se guardan en la sesion docente
function GuardarEstudiantesTablaNotas($id_nota_matriculafk, $id_nota_periodofk, $id_nota_modulofk, $id_nota_docentefk){
 $insert = "INSERT INTO nota(id_nota_matriculafk,
                             id_nota_periodofk,
                             id_nota_modulofk,
                             id_nota_docentefk)
                             VALUES (:id_nota_matriculafk,
                                     :id_notya_periodofk,
                                     :id_nota_modulofk,
                                     :id_nota_docentefk)";
 $parametros = array(
          ':id_nota_matriculafk' => $id_nota_matriculafk, 
          ':id_nota_periodofk'=>    $id_nota_periodofk, 
          ':id_nota_modulofk' =>    $id_nota_modulofk,
          ':id_nota_docentefk'=>    $id_nota_docentefk);
          $resultado = $this->query($insert, $parametros);
          return $resultado;

}


// esta funcion no se esta usando, los estudiante se guardan en la sesion docente
function ValidarEstudianteTablaNota($id_matricula, $id_modulo, $id_periodo, $id_docente){
$sql="SELECT id_nota,
             id_nota_matricula_cursofk,
             id_nota_periodofk,
             id_nota_docentefk,
             id_nota_modulofk,
             id_estudiante_matricula_cursofk
       FROM nota n
       INNER  JOIN matricula_curso mc ON n.id_nota_matricula_cursofk=mc.id_matricula_curso
       WHERE id_matricula_cursofk=:id_matricula AND  id_nota_periodofk=:id_periodo AND id_nota_docentefk=:id_docente AND id_nota_modulofk=:id_modulo";
        $parametros=array(':id_matricula'   =>$id_matricula,
                          ':id_periodo'     =>$id_modulo,
                          ':id_docente'     =>$id_docente,
                          ':id_id_modulo'   =>$id_modulo);
        $respuesta=$this->table($sql,$parametros);
        return $respuesta;
 } 
}

