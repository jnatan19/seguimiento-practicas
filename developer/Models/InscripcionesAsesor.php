<?php
require_once('../Config/PDOconn.php');
class InscripcionesAsesor extends db{

//funcion para listar todas las matriculas agrupadas
public function ListaMatriculaAgrupada($asesor){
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
       COUNT(id_horario_inscripcionfk) AS totalhorario              
       FROM inscripcion i
       INNER JOIN sede          s   ON i.id_sede_inscripcionfk=s.id_sede
       INNER JOIN periodo           p   ON i.id_periodo_inscripcionfk=p.id_periodo
       INNER JOIN programa          pr  ON i.id_programa_inscripcionfk=pr.id_programa
       INNER JOIN horario           hr  ON i.id_horario_inscripcionfk=hr.id_horario     
       INNER JOIN medio_entrada     me  ON i.id_medio_inscripcionfk=me.id_medio
       INNER JOIN entrada_asesor    ea  ON me.id_medio=ea.id_asesor_mediofk
       INNER JOIN usuario           u   ON ea.id_asesor_asesorfk=u.codigo_usu
       WHERE i.estado_registro=2 AND ea.id_asesor_asesorfk=:asesor        
       GROUP BY i.id_sede_inscripcionfk,
                s.nombre_sede,
                i.id_programa_inscripcionfk,
                pr.nombre_programa,
                i.id_horario_inscripcionfk,
                hr.nombre_horario,
                i.id_periodo_inscripcionfk,
                p.periodo  
      ORDER BY s.nombre_sede, pr.nombre_programa ASC";
      $parametros = array(':asesor' => $asesor);
      $resultado =$this->table($select,$parametros);
      return $resultado;
}




//fin funcion*/
public function ListaInscripcionAgrupada($asesor){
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
       COUNT(id_horario_inscripcionfk) AS totalhorario              
       FROM inscripcion i
       INNER JOIN sede          s   ON i.id_sede_inscripcionfk=s.id_sede
       INNER JOIN periodo           p   ON i.id_periodo_inscripcionfk=p.id_periodo
       INNER JOIN programa          pr  ON i.id_programa_inscripcionfk=pr.id_programa
       INNER JOIN horario           hr  ON i.id_horario_inscripcionfk=hr.id_horario     
       INNER JOIN medio_entrada     me  ON i.id_medio_inscripcionfk=me.id_medio
       INNER JOIN entrada_asesor    ea  ON me.id_medio=ea.id_asesor_mediofk
       INNER JOIN usuario           u   ON ea.id_asesor_asesorfk=u.codigo_usu
       WHERE i.estado_registro=1 AND ea.id_asesor_asesorfk=:asesor        
       GROUP BY i.id_sede_inscripcionfk,
                s.nombre_sede,
                i.id_programa_inscripcionfk,
                pr.nombre_programa,
                i.id_horario_inscripcionfk,
                hr.nombre_horario,
                i.id_periodo_inscripcionfk,
                p.periodo  
      ORDER BY s.nombre_sede, pr.nombre_programa ASC";
      $parametros = array(':asesor' => $asesor);
      $resultado =$this->table($select,$parametros);
      return $resultado;
}


 //funcion para listar los estudiantes inscriptos por asesores
 Public function ListarInscritosPorAsesor($asesor){
    $select="SELECT identificacion,
                   tipo_identificacionfk,
                   apellido_estudiante,
                   nombre_identidad,
                   nombre_estudiante,
                   telefono_estudiante,
                   celular_estudiante,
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

       WHERE id_asesor_asesorfk=:asesor  ORDER BY apellido_estudiante ASC";
        $parametros = array(':asesor'=>$asesor);
        $resultado =$this->table($select,$parametros);
        return $resultado;
 }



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

//funcion para la carga de preinscripciones por asesores
public function CargarPreinscripcion($asesor){
         $select="SELECT   id_preinscripcion,
                           pre_identidad,
                           pre_nombre,
                           pre_telefono,
                           pre_celular,
                           pre_area,
                           pre_fecha,
                           pre_idmediofk,
                           id_asesor_asesorfk,
                           origen_medio,
                           nombres_usuario,
                           pre_estado,
                           pre_email,
                           pre_estado AS valor_estado,
                           CASE  
                           WHEN  pre_estado='1' THEN 'INTERESADO' 
                           WHEN  pre_estado='2' THEN 'NO INTERESADO'
                           WHEN  pre_estado='3' THEN 'CONTACTADO'
                           WHEN  pre_estado='4' THEN 'NO CONTACTADO'
                           WHEN  pre_estado='5' THEN 'IMPOSIBLE DE CONTACTAR'                                   
                           END AS pre_estado     
                           FROM 
                           preinscripcion p 
                           INNER JOIN medio_entrada      m   ON p.pre_idmediofk=m.id_medio
                           INNER JOIN entrada_asesor     ea  ON m.id_medio=id_asesor_mediofk
                           INNER JOIN usuario            u   ON ea.id_asesor_asesorfk=u.codigo_usu
                           WHERE id_asesor_asesorfk=:asesor ORDER BY pre_fecha DESC";
                           $parametros=array(':asesor'=>$asesor);
                           $resultado = $this->table($select, $parametros);
                           return $resultado;
      }

//funcion guardar observaciones de seguimiento
public function GuardarSeguimiento($Rpre_id, $Rpre_obs){
  $insert = "INSERT INTO obspreinscripcion (id_preinscripcionfk,observacion )
   VALUES (:id_pre,
           :observacion)";
   $params = array(':id_pre' =>$Rpre_id,                
                   ':observacion' =>$Rpre_obs);
   $resultado = $this -> query($insert, $params);
   return $resultado;
}


//funcion para la actualizacion de los estadodos de seguimiento
public function ActalizarEstado($Rpre_id, $Restado){
   $update = "UPDATE preinscripcion SET pre_estado = :estado  WHERE id_preinscripcion = :id";
   $params = array(':id' => $Rpre_id,                                    
                   ':estado' => $Restado);
   $resultado = $this->query($update, $params);
   return $resultado;
}

//funcion para la consulta de las observaciones por el id de la preinscricion

public function ConsultaObservacion($Rpre_id){
   $select="SELECT id_obs,
                  id_preinscripcionfk, 
                  observacion,
                  fecha_obs,
                  pre_idmediofk
                  id_asesor_asesorfk,
                  nombres_usuario
                  FROM obspreinscripcion ob 
                  INNER  JOIN preinscripcion p  ON ob.id_preinscripcionfk=p.id_preinscripcion
                  INNER  JOIN medio_entrada  me ON p.pre_idmediofk=me.id_medio
                  INNER  JOIN entrada_asesor ea ON me.id_medio=ea.id_asesor_mediofk
                  INNER  JOIN usuario        u  ON ea.id_asesor_asesorfk=codigo_usu
                  WHERE id_preinscripcionfk=:id";
                  $parametros=array(':id'=>$Rpre_id);
                  $resultado = $this->table($select, $parametros);
                  return $resultado;
}
//funcion para la consulta de sonctos

public function ConsultaCosto(){
   $select="SELECT id_convenio,
                   codigo_convenio,
                   descripcion_convenio,
                   des_convenio,
                   valor_descuento_convenio,
                   valor_pension_convenio,
                   valor_pension_convenio,
                   id_sede_conveniofk,
                   nombre_sede,
                   id_programa_conveniofk,
                   nombre_programa,
                   valor_programa,
                   estado_convenio
                     FROM convenio co 
                   INNER JOIN sede s     ON co.id_sede_conveniofk=s.id_sede
                   INNER JOIN programa p ON co.id_programa_conveniofk=p.id_programa
                    ORDER BY descripcion_convenio";
$resultado =$this->table($select);
return $resultado;
}
}
?>