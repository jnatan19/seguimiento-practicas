<?php
 require_once('../Config/PDOconn.php');
  class  Amdestudiante extends db {

 //funcion para la carda de los horarios por sedes y programas para el cambio de curso
public function CargarSeleccionarHorario($sede, $programa){
  $select="SELECT id_sede_cursofk,
                  id_programa_cursofk,
                  id_horario_cursofk as cod,
                  CONCAT (nombre_horario,'/',dia_horario) AS nombre
                  FROM curso c 
                  INNER JOIN horario h ON c.id_horario_cursofk=h.id_horario
                  WHERE id_programa_cursofk=:programa AND id_sede_cursofk=:sede
                  ORDER BY nombre_horario ASC";
          $params = array(':sede'=>$sede,
                          ':programa'=>$programa,);
          $res=$this->table($select, $params);
          return $res;
          }

//funcion para la carga de periodo de inicio de cambio de curso.
public function CargarPeriodoCambioCurso($periodo){
        $select="SELECT id_periodo_cargafk as cod, periodo as nombre
        FROM
        carga_academica ca 
        INNER JOIN periodo p ON ca.id_periodo_cargafk=p.id_periodo
        WHERE periodo>=:periodo
        GROUP BY  id_periodo_cargafk limit 1";
         $params = array(':periodo'=>$periodo);
$resultado=$this->table($select, $params);
return $resultado;
}

//funcion para la carga de curso validados para el cambio de horario
public function CargaCursosValidados($sede,$programa,$periodo, $curso){
        $select="SELECT id_curso_cargafk,
                        codigo_curso,
                        id_curso_cargafk,
                        id_sede_cursofk,
                        nombre_sede,
                        id_programa_cursofk,
                        id_horario_cursofk,
                        nombre_horario,
                        dia_horario,
                        id_modulo_cargafk,
                        nombre_modulo,
                        id_periodo_cargafk,
                        periodo
                        FROM carga_academica ca 
                        INNER JOIN curso   c ON ca.id_curso_cargafk=c.id_curso
                        INNER JOIN modulo  m ON ca.id_modulo_cargafk=m.id_modulo
                        INNER JOIN periodo p ON ca.id_periodo_cargafk=p.id_periodo
                        INNER JOIN sede    s ON c.id_sede_cursofk=s.id_sede
                        INNER JOIN horario h ON c.id_horario_cursofk=h.id_horario
                        WHERE id_periodo_cargafk=:periodo AND id_programa_cursofk=:programa AND id_sede_cursofk=:sede AND   id_curso_cargafk<>:curso
                        ORDER BY periodo";
$params = array(':periodo'=>$periodo,
                ':programa'=>$programa,
                ':sede'=>$sede,
                ':curso'=>$curso);
$resultado=$this->table($select, $params);
return $resultado;
}

//funcion para la carga de curso validados par
public function CargaCursosValidadosMismoHorario($sede,$programa,$periodo, $horario, $curso){
        $select="SELECT id_curso_cargafk,
                        codigo_curso,
                        id_curso_cargafk,
                        id_sede_cursofk,
                        nombre_sede,
                        id_programa_cursofk,
                        id_horario_cursofk,
                        nombre_horario,
                        dia_horario,
                        id_modulo_cargafk,
                        nombre_modulo,
                        id_periodo_cargafk,
                        periodo
                        FROM carga_academica ca 
                        INNER JOIN curso   c ON ca.id_curso_cargafk=c.id_curso
                        INNER JOIN modulo  m ON ca.id_modulo_cargafk=m.id_modulo
                        INNER JOIN periodo p ON ca.id_periodo_cargafk=p.id_periodo
                        INNER JOIN sede    s ON c.id_sede_cursofk=s.id_sede
                        INNER JOIN horario h ON c.id_horario_cursofk=h.id_horario
                        WHERE id_periodo_cargafk=:periodo AND id_programa_cursofk=:programa AND id_sede_cursofk=:sede AND  id_horario_cursofk=:horario AND id_curso_cargafk<>:curso
                        ORDER BY periodo";
$params = array(':periodo'=>$periodo,
                ':programa'=>$programa,
                ':sede'=>$sede,
                ':horario'=>$horario,
                ':curso'=>$curso );
$resultado=$this->table($select, $params);
return $resultado;
}
//funcion para la carga de los modulos vistos por el estudiante
public function CargarModulosVistos($id_estudiante){
        $select="SELECT id_nota_matriculacursofk,
        nombre_estudiante,
        apellido_estudiante,
        id_nota_periodofk,
        periodo,
        id_nota_modulofk,
        nombre_modulo
        FROM notas n
        INNER JOIN  periodo p ON n.id_nota_periodofk=p.id_periodo
        INNER JOIN  modulo  m ON n.id_nota_modulofk=m.id_modulo
        INNER JOIN  inscripcion i ON n.id_nota_matriculacursofk=i.id_inscripcion
        WHERE id_nota_matriculacursofk=:id_estudiante ORDER BY nombre_modulo";
        $params = array(':id_estudiante'=>$id_estudiante);
        $resultado=$this->table($select, $params);
        return $resultado;
}


//funcion para la carga del plan de estudio del estudiante
public function CargarPlanEstudio($id_programa){
        $select="SELECT id_modulo,
                        id_modulo_programafk,
                        nombre_modulo,
                        intensidad_horas
        FROM modulo m
        WHERE id_modulo_programafk=:programa
        ORDER BY nombre_modulo";
        $params = array(':programa'=>$id_programa);
        $resultado=$this->table($select, $params);
        return $resultado;
}

//funcion para la carga de modulos por ver
public function CargarModulosPorVer($id_programa,$id_estudiante){
        $select="SELECT id_modulo,
                        nombre_modulo,
                        id_modulo_programafk,
                        intensidad_horas
                        FROM modulo m 
                        WHERE  id_modulo_programafk=:programa AND id_modulo  NOT IN (SELECT id_nota_modulofk FROM notas  
                                                WHERE id_nota_matriculacursofk=:estudiante)";
        $params = array(':programa'=>$id_programa,
                        ':estudiante'=>$id_estudiante);
        $resultado=$this->table($select, $params);
        return $resultado;
}

//funcion para la validacion de modulo al cambio de horario
function ValidarCurso($id_curso, $id_estudiante, $id_modulo){
        $select="SELECT id_nota_cursofk,
                        id_nota_matriculacursofk,
                        id_nota_modulofk,
                        nombre_modulo 
                        FROM notas n INNER JOIN modulo m ON n.id_nota_modulofk=m.id_modulo
                         WHERE id_nota_cursofk=:curso AND id_nota_matriculacursofk=:estudiante AND id_nota_modulofk=:modulo";
        $params = array(':curso'=>$id_curso,
                        ':estudiante'=>$id_estudiante,
                        ':modulo'=>$id_modulo);
$resultado=$this->row($select, $params);
return $resultado;
}

//funcion para el cambio de curso
public function CambiarCurso($id_curso, $id_estudiante){
        $update = "UPDATE matricula_curso SET id_cursofk = :curso WHERE id_estudiante_matricula_detallefk = :id_estudiante";
        $params = array(':curso'=>$id_curso,
                        ':id_estudiante'=>$id_estudiante
                    );
        $resultado =$this->query($update, $params);
        return $resultado;
       }

//funcion para la carga de los modulos vistos en la matricula de modulo adicionales
public function CargarModulosVistosMatricula($id_estudiante){
        $select="SELECT id_nota_matriculacursofk,
        nombre_estudiante,
        apellido_estudiante,
        id_nota_periodofk,
        periodo,
        id_nota_modulofk,
        nombre_modulo
        FROM notas n
        INNER JOIN  periodo p ON n.id_nota_periodofk=p.id_periodo
        INNER JOIN  modulo  m ON n.id_nota_modulofk=m.id_modulo
        INNER JOIN  inscripcion i ON n.id_nota_matriculacursofk=i.id_inscripcion
        WHERE id_nota_matriculacursofk=:id_estudiante ORDER BY nombre_modulo";
        $params = array(':id_estudiante'=>$id_estudiante);
        $resultado=$this->table($select, $params);
        return $resultado;
}
//funcion para la carga del plan de estudio en la matricula de modulos adicionales
public function CargarPlanEstudioMatricula($id_programa){
        $select="SELECT id_modulo,
                        id_modulo_programafk,
                        nombre_modulo,
                        intensidad_horas
        FROM modulo m
        WHERE id_modulo_programafk=:programa
        ORDER BY nombre_modulo";
        $params = array(':programa'=>$id_programa);
        $resultado=$this->table($select, $params);
        return $resultado;
}
//funcion para la carga de modulos por ver en la matricula de modulos adicionales
public function CargarModulosPorVerMatricula($id_programa,$id_estudiante){
        $select="SELECT id_modulo,
                        nombre_modulo,
                        id_modulo_programafk,
                        intensidad_horas
                        FROM modulo m 
                        WHERE  id_modulo_programafk=:programa AND id_modulo  NOT IN (SELECT id_nota_modulofk FROM notas  
                                                WHERE id_nota_matriculacursofk=:estudiante)";
        $params = array(':programa'=>$id_programa,
                        ':estudiante'=>$id_estudiante);
        $resultado=$this->table($select, $params);
        return $resultado;
}
}
