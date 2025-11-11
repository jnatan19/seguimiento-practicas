<?php
require_once('../Config/PDOconn.php');
class Paginacion extends db {



//funcion para listar los estudiantes inscritos
public function paginacionIncritos(){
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
       WHERE estado_registro='1' AND estado_inscripcion='on' ORDER BY nombre_estudiante";
       $respuesta =$this->table($sql);
       return $respuesta; 

}

//fin funcion


}