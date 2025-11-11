<?php
require_once('../Config/PDOconn.php');
class Consultacalificaciones extends db{

// funcion para listar las notas del estudiantes
public function InfoInscripcion($Sidinscripcion){
  $select="SELECT id_inscripcion, 
                   identificacion,
                   nombre_estudiante,
                   apellido_estudiante,
                   email_estudiante,
                   id_programa_inscripcionfk,
                   nombre_programa,
                   id_convenio_inscripcionfk,
                   id_sede_inscripcionfk,
                   descripcion_convenio,
                   foto_estudiante,
                   estado_registro,
                   fecha_inscripcion
                   FROM inscripcion i
                   INNER JOIN convenio c ON i.id_convenio_inscripcionfk=c.id_convenio
                   INNER JOIN programa p ON i.id_programa_inscripcionfk=p.id_programa
                   WHERE estado_registro=2 AND i.id_inscripcion=:estudiante";
                   $parametros= array(':estudiante'=>$Sidinscripcion );
    
$resultado=$this->row($select, $parametros);
return $resultado;
}




// funcion para listar las notas del estudiantes
public function InfoEstudiante($Sidinscripcion){
      $select="SELECT id_inscripcion, 
                       identificacion,
                       nombre_estudiante,
                       apellido_estudiante,
                       email_estudiante,
                       id_programa_inscripcionfk,
                       nombre_programa,
                       id_convenio_inscripcionfk,
                       descripcion_convenio,
                       foto_estudiante,
                       estado_registro,
                       fecha_inscripcion
                       FROM inscripcion i
                       INNER JOIN convenio c ON i.id_convenio_inscripcionfk=c.id_convenio
                       INNER JOIN programa p ON i.id_programa_inscripcionfk=p.id_programa
                       WHERE estado_registro=2 AND i.id_inscripcion=:estudiante";
                       $parametros= array(':estudiante'=>$Sidinscripcion );        
$resultado=$this->row($select, $parametros);
return $resultado;
}

//funcion para obtener la información de la matricula
public function InfoMatricula($SesionIdentidad, $programa){
  $select="SELECT  id_matricula_curso,
                    id_estudiante_matricula_detallefk,
                    id_sede_inscripcionfk,
                    id_cursofk,
                    id_inscripcion,
                    identificacion,
                    id_programa_inscripcionfk,
                    codigo_curso,
                    nombre_sede,
                    nombre_horario,
                    dia_horario,
                    periodo,
                    fecha_creacion
             FROM matricula_curso m 
             INNER JOIN curso     c ON m.id_cursofk=c.id_curso  
             INNER JOIN sede      s ON c.id_sede_cursofk=s.id_sede
             INNER JOIN horario   h ON c.id_horario_cursofk=h.id_horario
             INNER JOIN periodo   p ON c.id_periodo_cursofk=p.id_periodo
             INNER JOIN inscripcion i ON m.id_estudiante_matricula_detallefk=i.id_inscripcion
             WHERE i.identificacion=:identificacion AND id_programa_inscripcionfk=:programa ";
            $parametros= array(':identificacion'=>$SesionIdentidad,
                              ':programa'=>$programa);
        $resultado=$this->row($select, $parametros);  
       return $resultado;
}


//función para obtener la información de las calificaciones

public function InfoCalificaciones($Sidinscripcion, $programa){
  $select="SELECT id_nota,
                  id_nota_cursofk,
                  codigo_curso,
                  id_nota_matriculacursofk,
                  id_nota_periodofk,
                  periodo,
                  id_nota_modulofk,
                  id_nota_docentefk,
                  id_inscripcion,
                  id_programa_inscripcionfk,
                  nombre_estudiante,
                  apellido_estudiante,
                  nombre_docente,
                  apellido_docente,
                  nombre_modulo,
                  desempeno,
                  conocimiento,
                  producto,
                  definitiva
                  FROM notas n 
                  INNER JOIN curso   c ON n.id_nota_cursofk=c.id_curso
                  INNER JOIN inscripcion   i  ON n.id_nota_matriculacursofk=i.id_inscripcion
                  INNER JOIN programa      pp ON i. id_programa_inscripcionfk=pp.id_programa
                  INNER JOIN periodo       p  ON n.id_nota_periodofk=p.id_periodo
                  INNER JOIN modulo        m  ON n.id_nota_modulofk=m.id_modulo
                  INNER JOIN docente       d  ON n.id_nota_docentefk=d.id_docente
                   WHERE id_inscripcion=:estudiante AND id_programa_inscripcionfk=:programa
                     ORDER BY nombre_modulo ASC";
   $parametros= array(':estudiante'=>$Sidinscripcion, 
                      ':programa'=>$programa);
   $resultado=$this->table($select, $parametros);  
   return $resultado;         
}

//funcion para el cargar el programa de inscripcion
public function SelectProgramaInscripcion($SesionIdentidad){
                                    $select="SELECT id_inscripcion,
                                                    identificacion,
                                                    id_programa_inscripcionfk as cod,
                                    nombre_programa as nombre
                                    FROM inscripcion i 
                                    INNER JOIN programa p ON i.id_programa_inscripcionfk=p.id_programa
                                    WHERE identificacion=:identidad";
  $parametros= array(':identidad'=>$SesionIdentidad);
  $resultado=$this->table($select, $parametros);  
  return $resultado;     
}

//funcion para la consulta del plan de estudio
public function Myplanestudio($programa, $sede){
  $select="SELECT id_pensum,
                  id_pensum_modulofk,
                  nombre_modulo,
                  id_pensum_sedefk,
                  id_pensum_programafk,
                  int_horas_pensum,
                  tipo_modulo,
                  estado_pensum
                  FROM pensum p 
                  INNER JOIN modulo   m ON p.id_pensum_modulofk=m.id_modulo
                  WHERE id_pensum_sedefk=:sede AND id_pensum_programafk=:programa AND estado_pensum='on'
                  ORDER BY nombre_modulo";
          $parametros= array(':sede'=>$sede,
                             ':programa'=>$programa);
          $resultado=$this->table($select, $parametros);  
           return $resultado; 
}
//funcion para hallar la informacion del programa academico

public function InfoPrograma($programa, $sede){
  $select="SELECT id_programa,
                  id_sedefk,
                  numero_meses,
                  cantidad_practica,
                  cantidad_seminario,
                  realiza_practica,
                  realiza_diplomado,
                  cantidad_diplomado
                  FROM programa
                  WHERE id_sedefk=:sede AND id_programa=:programa";
   $parametros= array(':sede'=>$sede,
                      ':programa'=>$programa);
   $resultado=$this->row($select, $parametros); 
   return $resultado; 
}

}
?>