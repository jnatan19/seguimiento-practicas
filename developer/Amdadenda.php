<?php
 require_once('../Config/PDOconn.php');
  class  Amdadenda extends db {

 //funcion para la cargar las adenda de docentes 
public function CargarAdenda($docente){
  $select="SELECT id_docente_mdfk,
                    nombre_docente,
                    apellido_docente,
                    id_modulo_mdfk,
                    id_sede_mdfk,
                    nombre_sede,
                    id_programa_mdfk,       
                    nombre_programa,
                    nombre_modulo,
                    tipo_modulo
                    FROM modulo_docente m
                        INNER JOIN docente  d  ON m.id_docente_mdfk=d.id_docente
                        INNER JOIN modulo   mo ON m.id_modulo_mdfk=mo.id_modulo 
                        INNER JOIN programa p  ON m.id_programa_mdfk=p.id_programa
                        INNER JOIN sede     s  ON m.id_sede_mdfk=s.id_sede
                    WHERE id_docente_mdfk=:docente
                    GROUP BY nombre_modulo
                    ORDER BY nombre_modulo";
          $params = array(':docente'=>$docente);
          $res=$this->table($select, $params);
          return $res;
          }

//funcion para la carga de los docentes
public function CargarDocente(){
$select="SELECT id_docente_cargafk AS cod,
          CONCAT (apellido_docente,' ',apellido_docente ) AS nombre
           FROM carga_academica ca 
           INNER JOIN docente d ON ca.id_docente_cargafk=d.id_docente
           GROUP BY id_docente_cargafk
           ORDER BY apellido_docente";        
        $resultado=$this->table($select);
        return $resultado;
        }

//funcion para la carga ademica de docentes
public function CargaAdemicaDocente($docente,$periodo){
    $select="SELECT id_curso_cargafk,
                    codigo_curso,
                    id_sede_cursofk,
                    nombre_sede,
                    id_horario_cursofk,
                    nombre_horario,
                    dia_horario,
                    id_modulo_cargafk,
                    nombre_modulo,
                    id_docente_cargafk,
                    nombre_docente,
                    apellido_docente,
                    id_periodo_cargafk,
                    periodo,
                    int_horas_pensum,
                    nombre_programa
                   FROM carga_academica ca  
                        INNER JOIN curso   c 	        ON ca.id_curso_cargafk=c.id_curso
                        INNER JOIN modulo  m 	        ON ca.id_modulo_cargafk=m.id_modulo
                        INNER JOIN periodo p 	        ON ca.id_periodo_cargafk=p.id_periodo
                        INNER JOIN sede    s 	        ON c.id_sede_cursofk=s.id_sede
                        INNER JOIN horario h 	        ON c.id_horario_cursofk=h.id_horario
                        INNER JOIN docente d 	        ON ca.id_docente_cargafk=d.id_docente
                        INNER JOIN pensum  pp 	      ON pp.id_pensum_modulofk=m.id_modulo 
                        INNER JOIN programa pr        ON c.id_programa_cursofk=pr.id_programa
                   WHERE id_docente_cargafk=:docente AND id_periodo_cargafk=:periodo
                        GROUP BY id_curso_cargafk
                        ORDER BY periodo";
                    $params = array(':docente'=>$docente,
                                    ':periodo'=>$periodo);
                  $res=$this->table($select, $params);
                  return $res;
}

//funcion para la carga de periodo en la carga academica
public function CargarPeriodoCargaAcademica($docente){
    $select="SELECT id_periodo_cargafk as cod,
                    periodo AS nombre,
                    id_docente_cargafk
                    FROM carga_academica ca 
                    INNER JOIN periodo p ON ca.id_periodo_cargafk=p.id_periodo
                    WHERE id_docente_cargafk=:docente
                    GROUP BY id_periodo_cargafk";
   $params = array(':docente'=>$docente);
   $res=$this->table($select, $params);
return $res;
}

//funcion para lal carga de los periodos
public function CargarPeriodo(){
  $select="SELECT id_periodo_cargafk AS cod,
                  periodo AS nombre
                  FROM carga_academica ca 
                  INNER JOIN periodo p ON ca.id_periodo_cargafk=p.id_periodo
                  GROUP BY id_periodo_cargafk";
$res=$this->table($select);
return $res;
}

}
