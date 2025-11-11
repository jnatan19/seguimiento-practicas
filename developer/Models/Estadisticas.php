<?php
require_once('../Config/PDOconn.php');
class Estadisticas extends db{
//funcion para listar todas las matriculas agrupadas
public function ListaMatriculaAgrupada(){
    $select="SELECT id_sede_inscripcionfk,
       nombre_sede,
       COUNT(id_sede_inscripcionfk) AS totalsede,
       id_periodo_inscripcionfk,
       periodo,
       COUNT(id_periodo_inscripcionfk) AS totalperiodo,
       id_programa_inscripcionfk,
       nombre_programa,
       COUNT(id_programa_inscripcionfk) AS totalprograma,
       id_horario_inscripcionfk,
       nombre_horario,
       dia_horario,
       COUNT(id_horario_inscripcionfk) AS total_horario              
       FROM inscripcion i
       INNER JOIN sede      s   ON i.id_sede_inscripcionfk=s.id_sede
       INNER JOIN periodo   p   ON i.id_periodo_inscripcionfk=p.id_periodo
       INNER JOIN programa  pr  ON i.id_programa_inscripcionfk=pr.id_programa
       INNER JOIN horario   hr  ON i.id_horario_inscripcionfk=hr.id_horario        
       WHERE i.estado_registro=2         
       GROUP BY i.id_sede_inscripcionfk,
                s.nombre_sede,
                i.id_programa_inscripcionfk,
                pr.nombre_programa,
                i.id_horario_inscripcionfk,
                hr.nombre_horario,
                i.id_periodo_inscripcionfk,
                p.periodo                
       ORDER BY s.nombre_sede, pr.nombre_programa ASC";
       $resultado =$this->table($select);
       return $resultado;
}

//funcion para la lista de matricula agrupadas por periodos

public function ListaMatriculaAgrupadaPeriodo($periodo){
   $select="SELECT id_sede_inscripcionfk,
      nombre_sede,
      COUNT(id_sede_inscripcionfk) AS totalsede,
      id_periodo_inscripcionfk,
      periodo,
      COUNT(id_periodo_inscripcionfk) AS totalperiodo,
      id_programa_inscripcionfk,
      nombre_programa,
      COUNT(id_programa_inscripcionfk) AS totalprograma,
      id_horario_inscripcionfk,
      nombre_horario,
      dia_horario,
      COUNT(id_horario_inscripcionfk) AS total_horario              
      FROM inscripcion i
      INNER JOIN sede      s   ON i.id_sede_inscripcionfk=s.id_sede
      INNER JOIN periodo   p   ON i.id_periodo_inscripcionfk=p.id_periodo
      INNER JOIN programa  pr  ON i.id_programa_inscripcionfk=pr.id_programa
      INNER JOIN horario   hr  ON i.id_horario_inscripcionfk=hr.id_horario        
      WHERE i.estado_registro=2  AND id_periodo_inscripcionfk=:periodo   
      GROUP BY i.id_sede_inscripcionfk,
               s.nombre_sede,
               i.id_programa_inscripcionfk,
               pr.nombre_programa,
               i.id_horario_inscripcionfk,
               hr.nombre_horario,
               i.id_periodo_inscripcionfk,
               p.periodo                
      ORDER BY id_periodo_inscripcionfk, s.nombre_sede, pr.nombre_programa ASC";
       $parametros = array(':periodo' => $periodo);
       $resultado =$this->table($select,$parametros);
      return $resultado;
}


//fin funcion*/
public function ListaInscripcionAgrupada(){
    $select="SELECT id_sede_inscripcionfk,
       nombre_sede,
       COUNT(id_sede_inscripcionfk) AS totalsede,
       id_periodo_inscripcionfk,
       periodo,
       COUNT(id_periodo_inscripcionfk) AS totalperiodo,
       id_programa_inscripcionfk,
       nombre_programa,
       COUNT(id_programa_inscripcionfk) AS totalprograma,
       id_horario_inscripcionfk,
       nombre_horario,
       dia_horario,
       COUNT(id_horario_inscripcionfk) AS totalhorario
       
       
       FROM inscripcion i
       INNER JOIN sede      s   ON i.id_sede_inscripcionfk=s.id_sede
       INNER JOIN periodo   p   ON i.id_periodo_inscripcionfk=p.id_periodo
       INNER JOIN programa  pr  ON i.id_programa_inscripcionfk=pr.id_programa
       INNER JOIN horario   hr  ON i.id_horario_inscripcionfk=hr.id_horario
        
       WHERE i.estado_registro=1
         
       GROUP BY i.id_sede_inscripcionfk,
                s.nombre_sede,
                i.id_programa_inscripcionfk,
                pr.nombre_programa,
                i.id_horario_inscripcionfk,
                hr.nombre_horario,
                i.id_periodo_inscripcionfk,
                p.periodo
                
       ORDER BY s.nombre_sede, pr.nombre_programa ASC";
       $resultado =$this->table($select);
       return $resultado;
}

//funcion para las inscripciones agrupadas por periodo

//fin funcion*/
public function ListaInscripcionAgrupadaPeriodo($periodo){
   $select="SELECT id_sede_inscripcionfk,
      nombre_sede,
      COUNT(id_sede_inscripcionfk) AS totalsede,
      id_periodo_inscripcionfk,
      periodo,
      COUNT(id_periodo_inscripcionfk) AS totalperiodo,
      id_programa_inscripcionfk,
      nombre_programa,
      COUNT(id_programa_inscripcionfk) AS totalprograma,
      id_horario_inscripcionfk,
      nombre_horario,
      dia_horario,
      COUNT(id_horario_inscripcionfk) AS totalhorario      
      
      FROM inscripcion i
      INNER JOIN sede      s   ON i.id_sede_inscripcionfk=s.id_sede
      INNER JOIN periodo   p   ON i.id_periodo_inscripcionfk=p.id_periodo
      INNER JOIN programa  pr  ON i.id_programa_inscripcionfk=pr.id_programa
      INNER JOIN horario   hr  ON i.id_horario_inscripcionfk=hr.id_horario
       
      WHERE i.estado_registro=1 AND i.id_periodo_inscripcionfk=:periodo
        
      GROUP BY i.id_sede_inscripcionfk,
               s.nombre_sede,
               i.id_programa_inscripcionfk,
               pr.nombre_programa,
               i.id_horario_inscripcionfk,
               hr.nombre_horario,
               i.id_periodo_inscripcionfk,
               p.periodo
      ORDER BY s.nombre_sede, pr.nombre_programa ASC";
      $parametros = array(':periodo' => $periodo);
      $resultado =$this->table($select,$parametros);
      return $resultado;
}


//funcion consulta de estudiantes matriculaos

 public function ConsultaMatriculas($periodo, $sede, $horariomatricula){
  $select="SELECT id_matricula_inscripcionfk,
       id_matricula,
       folio,
       identificacion,
       tipo_identificacionfk,
       nombre_identidad,
       nombre_estudiante,
       apellido_estudiante,
       telefono_estudiante,
       email_estudiante,
       celular_estudiante,
       id_matricula_financiafk,
       nombre_financia,
       modo_pago,
       ticket_numero,
       valor_pago,
       doc_diploma,
       doc_cedula,
       doc_ti,
       doc_acta,
       doc_certificado,
       usuario_registra_matricula,
       fecha_registra_matricula,
       estado_matricula,
       id_periodo_inscripcionfk,
       periodo,
       id_sede_inscripcionfk,
       nombre_sede,
       id_programa_inscripcionfk,
       nombre_programa,
       id_horario_inscripcionfk,
       nombre_horario,
       dia_horario,
       id_medio_inscripcionfk,
       origen_medio
       FROM matricula m
       INNER JOIN entidad_financia ef ON m.id_matricula_financiafk=ef.id_financia
       INNER JOIN inscripcion      i  ON m.id_matricula_inscripcionfk=i.id_inscripcion   
       INNER JOIN tipo_identidad   ti ON i.tipo_identificacionfk=ti.id_tipo 
       INNER JOIN periodo          p  ON i.id_periodo_inscripcionfk=p.id_periodo  
       INNER JOIN sede             s  ON i.id_sede_inscripcionfk=s.id_sede       
       INNER JOIN programa         pr ON i.id_programa_inscripcionfk=pr.id_programa  
       INNER JOIN horario          h  ON i.id_horario_inscripcionfk=h.id_horario
       INNER JOIN medio_entrada    me ON i.id_medio_inscripcionfk=me.id_medio
       WHERE id_periodo_inscripcionfk=:periodo AND id_sede_inscripcionfk=:sede AND id_horario_inscripcionfk=:horario
        ORDER BY nombre_programa ASC";
        $parametros = array(':periodo' => $periodo,
                            ':sede'=>$sede,
                            ':horario'=>$horariomatricula);
        $resultado =$this->table($select,$parametros);
        return $resultado;

 }

 //funcion cargar asesores asosciados al periodo de inscripcion

 public function CargarAsesoresEstadistica($sedes, $periodos){
    $select="SELECT id_medio_inscripcionfk AS cod, upper(nombres_usuario) AS nombre, 
                     id_sede_inscripcionfk, id_periodo_inscripcionfk 
                    FROM inscripcion i
                    INNER JOIN medio_entrada   me ON i.id_medio_inscripcionfk=me.id_medio
                    INNER JOIN entrada_asesor  ea ON me.id_medio=ea.id_asesor_mediofk
                    INNER JOIN usuario         u  ON ea.id_asesor_asesorfk=u.codigo_usu
                    WHERE id_sede_inscripcionfk=:id_sede AND id_periodo_inscripcionfk=:id_periodo
                    GROUP BY id_medio
                    ORDER BY nombres_usuario  ASC";       
                    $parametros = array(':id_periodo' => $periodos,
                                        ':id_sede'=> $sedes);
                    $resultado =$this->table($select,$parametros);
                    return $resultado;
 }


 //funcion para listar los estudiantes inscriptos por asesores
 Public function ListarInscritosPorAsesor($sede, $periodo, $medio){
    $select="SELECT identificacion,
                   tipo_identificacionfk,
                   apellido_estudiante,
                   nombre_identidad,
                   nombre_estudiante,
                   telefono_estudiante,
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
                   id_medio_inscripcionfk,
                   origen_medio,
                   nombres_usuario,
                   estado_registro AS valor_registro,
                              CASE  
                                 WHEN estado_registro='1' THEN 'INSCRITO' 
                                 WHEN estado_registro='2' THEN 'MATRICULADO'                                    
                           END AS estado_registro,
       tipo_inscripcion
       FROM inscripcion i
       INNER JOIN tipo_identidad   ti ON i.tipo_identificacionfk=ti.id_tipo 
       INNER JOIN periodo          p  ON i.id_periodo_inscripcionfk=p.id_periodo  
       INNER JOIN sede             s  ON i.id_sede_inscripcionfk=s.id_sede       
       INNER JOIN programa         pr ON i.id_programa_inscripcionfk=pr.id_programa  
       INNER JOIN horario          h  ON i.id_horario_inscripcionfk=h.id_horario
       INNER JOIN medio_entrada    me ON i.id_medio_inscripcionfk=me.id_medio
       inner join entrada_asesor   ea ON me.id_medio=ea.id_asesor_mediofk
       inner join usuario          u  on ea.id_asesor_asesorfk=u.codigo_usu
       WHERE id_sede_inscripcionfk=:id_sede AND id_periodo_inscripcionfk=:id_periodo AND id_medio_inscripcionfk=:id_medio ORDER BY apellido_estudiante ASC";
        $parametros = array(':id_sede' => $sede,
                            ':id_periodo' => $periodo,
                            'id_medio'=>$medio);
        $resultado =$this->table($select,$parametros);
        return $resultado;
 }



 //funcion para listar los estudiantes inscritos por medio de otro medio de entrada interno


  Public function ListarInscritosPorOtrosMedios($sede, $periodo, $medio){
    $select="SELECT identificacion,
                   tipo_identificacionfk,
                   apellido_estudiante,
                   nombre_identidad,
                   nombre_estudiante,
                   telefono_estudiante,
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
                   id_medio_inscripcionfk,
                   origen_medio,
                   nombre_actividad,
                    estado_registro AS valor_registro,
                              CASE  
                                 WHEN estado_registro='1' THEN 'INSCRITO' 
                                 WHEN estado_registro='2' THEN 'MATRICULADO'                                    
                           END AS estado_registro,
       tipo_inscripcion
       FROM inscripcion i
       INNER JOIN tipo_identidad   ti ON i.tipo_identificacionfk=ti.id_tipo 
       INNER JOIN periodo          p  ON i.id_periodo_inscripcionfk=p.id_periodo  
       INNER JOIN sede             s  ON i.id_sede_inscripcionfk=s.id_sede       
       INNER JOIN programa         pr ON i.id_programa_inscripcionfk=pr.id_programa  
       INNER JOIN horario          h  ON i.id_horario_inscripcionfk=h.id_horario
       INNER JOIN medio_entrada    me ON i.id_medio_inscripcionfk=me.id_medio
       INNER JOIN entrada_interna  ei ON me.id_medio=ei.id_interna_mediofk
       INNER JOIN actividad        a  ON ei.id_interna_actividadfk=a.id_actividad
       WHERE id_sede_inscripcionfk=:id_sede AND id_periodo_inscripcionfk=:id_periodo AND id_medio_inscripcionfk=:id_medio ORDER BY apellido_estudiante ASC";
        $parametros = array(':id_sede' => $sede,
                            ':id_periodo' => $periodo,
                            'id_medio'=>$medio);
        $resultado =$this->table($select,$parametros);
        return $resultado;
 }


 //funcion para cargar los programas por sedes y periodos
public function CargarProgramasEstadisticas($sedes, $periodos){
  $select="SELECT id_programa_inscripcionfk AS cod, nombre_programa AS nombre, id_sede_inscripcionfk, id_periodo_inscripcionfk
                  FROM inscripcion i
                  INNER JOIN  programa p ON p.id_programa=i.id_programa_inscripcionfk
                  WHERE id_sede_inscripcionfk=:id_sede_inscripcionfk AND id_periodo_inscripcionfk=:id_periodo_inscripcionfk
                  GROUP BY id_programa  ORDER BY nombre_programa ASC";
                  $parametros=array(':id_sede_inscripcionfk'=>$sedes,
                                    ':id_periodo_inscripcionfk'=>$periodos);
                  $resultado = $this->table($select, $parametros);
           return $resultado;
}
//fin funcion  


//funcion para cargar los periodos academicos por sedes de academicas
public function CargarPeriodosEstadisticas($sedes){
  $select="SELECT id_periodo_inscripcionfk AS cod, periodo AS nombre, id_sede_inscripcionfk
                  FROM inscripcion i
                  INNER JOIN  periodo p ON p.id_periodo=i.id_periodo_inscripcionfk
                  WHERE id_sede_inscripcionfk=:id_sede_inscripcionfk
                  GROUP BY id_periodo  ORDER BY periodo ASC";
                  $parametros=array(':id_sede_inscripcionfk'=>$sedes );
                  $resultado = $this->table($select, $parametros);
                   return $resultado;
  }


 //funcion para caragr los horarios de inscripciones por sedes, programas y periodos
  public function CargarHorarioEstadisticas($sedes, $periodos, $programas){
    $select="SELECT id_horario_inscripcionfk AS cod,  CONCAT(nombre_horario,' - ', dia_horario) AS nombre,
                  id_sede_inscripcionfk, id_periodo_inscripcionfk, id_programa_inscripcionfk
                  FROM inscripcion i
                  INNER JOIN  horario h ON h.id_horario=i.id_horario_inscripcionfk
                  WHERE id_sede_inscripcionfk=:id_sede AND id_periodo_inscripcionfk=:id_periodo AND id_programa_inscripcionfk=:id_programa
                  GROUP BY id_horario  ORDER BY nombre_horario ASC ";

                 $parametros=array(':id_sede'=>$sedes,
                                   ':id_periodo'=>$periodos,
                                   ':id_programa'=>$programas);
                 $resultado = $this->table($select, $parametros);
                 return $resultado;

       }

//funcion para la carga de los horarios de matriculas por sedes

public function CargarHorariosMatriculas($sede, $periodo){
   $select="SELECT id_horario_inscripcionfk AS cod,        
                  id_sede_inscripcionfk, 
                  nombre_sede,     
                  CONCAT(nombre_sede,'/',nombre_horario,'/', dia_horario) AS nombre,
                  id_periodo_inscripcionfk,
                  id_programa_inscripcionfk
                  FROM inscripcion i
                  INNER JOIN  horario h ON h.id_horario=i.id_horario_inscripcionfk
                  INNER JOIN  sede    s ON i.id_sede_inscripcionfk=s.id_sede
                  WHERE id_sede_inscripcionfk=:sede AND id_periodo_inscripcionfk=:periodo
                  GROUP BY id_horario  
                  ORDER BY nombre_horario ASC";
   $parametros=array(':sede'=>$sede,
                  ':periodo'=>$periodo);
  $resultado = $this->table($select, $parametros);
  return $resultado;
}

public function CargarTodoslosPeriodosEstadistica(){
   $select="SELECT id_periodo as cod,
                    periodo as nombre,
                    estado_periodo 
                    FROM periodo
                    WHERE estado_periodo='on'";
                  $resultado = $this->table($select);
  return $resultado;
}
 //funcion para cargar otros medios de entradas relacioandos a las inscripciones y matriculas

public function CargarOtrosMediosEntrada($sedes,$periodos){
    $select="SELECT id_medio_inscripcionfk AS cod, nombre_actividad AS nombre, 
                    id_sede_inscripcionfk, id_periodo_inscripcionfk 
                FROM inscripcion i
                INNER JOIN medio_entrada   me ON i.id_medio_inscripcionfk=me.id_medio
                INNER JOIN entrada_interna ei ON me.id_medio=ei.id_interna_mediofk
                INNER JOIN actividad        a ON ei.id_interna_actividadfk=a.id_actividad
                WHERE id_sede_inscripcionfk=:id_sede AND id_periodo_inscripcionfk=:id_periodo
                GROUP BY id_medio ORDER BY nombre_actividad  ASC";
 
                $parametros=array(':id_sede'=>$sedes,
                                   ':id_periodo'=>$periodos);
                 $resultado = $this->table($select, $parametros);
                 return $resultado;
           }
   
}
?>