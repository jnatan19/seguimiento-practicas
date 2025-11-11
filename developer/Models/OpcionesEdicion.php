<?php
 require_once('../Config/PDOconn.php');
  class  OpcionesEdicion extends db {

//funcion para la consulta de estudiantes con modulos programados 
public function ConsultaEstudianteMatriculado($identidad){
        $select="SELECT id_inscripcion,
                        identificacion,
                        nombre_estudiante,
                        apellido_estudiante,
                        email_estudiante,
                        celular_estudiante,
                        id_periodo_inscripcionfk,
                        periodo,
                        id_sede_inscripcionfk,
                        nombre_sede,
                        id_programa_inscripcionfk,
                        nombre_programa,
                        id_horario_inscripcionfk,
                        nombre_horario,
                        dia_horario,
                        foto_estudiante,
                        fecha_inscripcion,
                        estado_registro AS valor_registro,
                        CASE  
                            WHEN estado_registro='1' THEN 'INSCRITO' 
                            WHEN estado_registro='2' THEN 'MATRICULADO'                                    
                        END AS estado_registro      
                        FROM inscripcion i 
                        INNER JOIN periodo  p  ON i.id_periodo_inscripcionfk=p.id_periodo
                        INNER JOIN programa pp ON i.id_programa_inscripcionfk=pp.id_programa
                        INNER JOIN horario  h  ON i.id_horario_inscripcionfk=h.id_horario
                        INNER JOIN sede     s  ON i.id_sede_inscripcionfk=s.id_sede
                        WHERE  estado_inscripcion='on' AND identificacion=:identidad";
 $params = array(':identidad'=>$identidad);
 $resultado = $this->table($select,$params);
return $resultado;
}


//funcion para la busqueda de estudiante matriculado en curso

public function  BuscarCursoMatriculado($idestudiante){
  $select="SELECT id_estudiante_matricula_detallefk,
                id_cursofk,
                codigo_curso
                FROM matricula_curso mc 
                INNER JOIN curso c ON mc.id_cursofk=c.id_curso
                WHERE id_estudiante_matricula_detallefk=:id_estudiante";
 $params = array(':id_estudiante'=>$idestudiante);
 $resultado=$this->row($select, $params);
 return $resultado;
}


//funcion para guadar el cambio de programa academico  

public function GuardarCambioPrograma($idinscripcion, $sede, $programa, $horario){
    $sql="UPDATE inscripcion SET id_sede_inscripcionfk = :sede,
                                 id_programa_inscripcionfk=:programa,
                                 id_horario_inscripcionfk=:horario WHERE id_inscripcion = :id_inscripcion";
    $parametros = array(':id_inscripcion' => $idinscripcion,
                        ':sede'=>$sede,
                        ':programa'=>$programa,
                        ':horario'=>$horario
                    );
    $resultado = $this->query($sql, $parametros);
    return $resultado;
}

//funcion para actualizar la matricula en el curso
public function UpdateMatriculaCurso($idinscripcion,$curso){
  $sql="UPDATE matricula_curso SET  id_cursofk=:curso WHERE id_estudiante_matricula_detallefk = :id_inscripcion";
  $parametros = array(':id_inscripcion' => $idinscripcion,
                       ':curso'=>$curso);
  $resultado = $this->query($sql, $parametros);
  return $resultado;
}

//funcion para la carga delos curso para el cambio de programa

//cargar cursos inscrpciones en programas 
public function CargarCursosCambioPrograma($periodos,$sedes, $programas, $horarios){
  $select="SELECT periodo_ofertafk,
                  sede_ofertafk,
                  programa_ofertafk,
                  horario_ofertafk,
                  curso_ofertafk AS cod,
                  codigo_curso AS nombre,        
                  estado_oferta
                  FROM ofertaprograma o INNER JOIN curso c ON c.id_curso=o.curso_ofertafk
                  WHERE periodo_ofertafk<=:periodo_ofertafk AND sede_ofertafk=:sede_ofertafk AND programa_ofertafk=:programa_ofertafk AND horario_ofertafk=:horario_ofertafk AND estado_oferta='on'
                  GROUP BY curso_ofertafk
                  ORDER BY codigo_curso ASC" ;

$parametros= array(':periodo_ofertafk'=>$periodos,
                   ':sede_ofertafk'=>$sedes,
                   ':programa_ofertafk'=>$programas,
                   ':horario_ofertafk'=>$horarios);
$resultado=$this->table($select, $parametros);
return $resultado;
 }


//funcion para la carga de los estudiantes inscritos

public function ConsultaEstudianteInscritos($identidad){
  $select="SELECT id_inscripcion,
                  identificacion,
                  nombre_estudiante,
                  apellido_estudiante,
                  email_estudiante,
                  celular_estudiante,
                  id_periodo_inscripcionfk,
                  periodo,
                  id_sede_inscripcionfk,
                  nombre_sede,
                  id_programa_inscripcionfk,
                  nombre_programa,
                  id_horario_inscripcionfk,
                  nombre_horario,
                  dia_horario,
                  foto_estudiante,
                  fecha_inscripcion,
                  estado_registro AS valor_registro,
                  CASE  
                      WHEN estado_registro='1' THEN 'INSCRITO' 
                      WHEN estado_registro='2' THEN 'MATRICULADO'                                    
                  END AS estado_registro      
                  FROM inscripcion i 
                  INNER JOIN periodo  p  ON i.id_periodo_inscripcionfk=p.id_periodo
                  INNER JOIN programa pp ON i.id_programa_inscripcionfk=pp.id_programa
                  INNER JOIN horario  h  ON i.id_horario_inscripcionfk=h.id_horario
                  INNER JOIN sede     s  ON i.id_sede_inscripcionfk=s.id_sede
                  WHERE  estado_inscripcion='on' AND identificacion=:identidad  AND estado_registro='1'";
$params = array(':identidad'=>$identidad);
$resultado = $this->table($select,$params);
return $resultado;
}

//funcion para la carga de cambios de periodos de incicio
public function CargarCambioPeriodo($sede, $periodo, $programa,$horario){
  $select="SELECT id_oferta,
                  periodo_ofertafk AS cod,
                  periodo AS nombre,
                  sede_ofertafk,
                  programa_ofertafk,
                  horario_ofertafk
                FROM ofertaprograma op 
                INNER JOIN periodo pe ON op.periodo_ofertafk=pe.id_periodo
                  WHERE  sede_ofertafk=:sede AND periodo_ofertafk>=:periodo  AND programa_ofertafk=:programa AND horario_ofertafk=:horario
                  ORDER BY periodo_ofertafk";
$parametros= array(':sede'=>$sede,
                   ':periodo'=>$periodo,
                   ':programa'=>$programa,
                   ':horario'=>$horario);
$resultado=$this->table($select, $parametros);
return $resultado;                  
}

//funcion para actualizar el periodo de inicio en la inscripción
public function UpdatePeriodoInicio($idinscripcion, $periodo){
  $sql="UPDATE inscripcion SET  id_periodo_inscripcionfk=:periodo WHERE id_inscripcion = :id_inscripcion";
  $parametros = array(':id_inscripcion' => $idinscripcion,
                       ':periodo' => $periodo,);
  $resultado = $this->query($sql, $parametros);
  return $resultado;
}

}