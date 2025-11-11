<?php
require_once('../Config/PDOconn.php');

class Dashadmision extends db {

public function ContarInscritosHoy($fecha){        
        $sql ="SELECT COUNT(*) AS total  FROM inscripcion 
         WHERE  DATE(fecha_inscripcion)=:fecha AND  estado_registro='1'";
        $parametros = array(':fecha' => $fecha);
        $resultado = $this->row($sql, $parametros);    
        return $resultado;
    }

    public function ContarMatriculasHoy($fecha){        
        $sql ="SELECT COUNT(*) AS total  FROM inscripcion 
         WHERE  DATE(fecha_inscripcion)=:fecha AND  estado_registro='2'";
        $parametros = array(':fecha' => $fecha);
        $resultado = $this->row($sql, $parametros);    
        return $resultado;
    }

    public function TotalInscrito($fecha){        
        $sql="SELECT COUNT(*) AS total  FROM inscripcion 
         WHERE  DATE(fecha_inscripcion)<=:fecha AND  estado_registro='1'";
        $parametros = array(':fecha' => $fecha);
        $resultado = $this->row($sql, $parametros);    
        return $resultado;
    }

    public function Totalmatricula($fecha){        
        $sql="SELECT COUNT(*) AS totales  FROM inscripcion 
         WHERE  DATE(fecha_inscripcion)<=:fecha AND  estado_registro='2'";
        $parametros = array(':fecha' => $fecha);
        $resultado = $this->row($sql, $parametros);    
        return $resultado;
    }

    public function MatriculasAgrupadaSede(){
        $sql="SELECT id_sede_inscripcionfk,
        nombre_sede,
        id_programa_inscripcionfk,
        nombre_programa,
        id_periodo_inscripcionfk,
        periodo,
        codigo_programa, 
        COUNT(id_programa_inscripcionfk) AS totalprograma           
        FROM inscripcion i
        INNER JOIN sede      s   ON i.id_sede_inscripcionfk=s.id_sede
        INNER JOIN programa  pr  ON i.id_programa_inscripcionfk=pr.id_programa
        INNER JOIN periodo   p   ON i.id_periodo_inscripcionfk=p.id_periodo
        WHERE i.estado_registro='2'        
        GROUP BY i.id_sede_inscripcionfk,
                 i.id_programa_inscripcionfk                  
        ORDER BY s.nombre_sede, pr.nombre_programa ASC";
        $resultado = $this->table($sql);    
        return $resultado;
    }

    public function PoblacionSede(){
        $sql="SELECT id_sede_inscripcionfk,
        nombre_sede,
        COUNT(id_sede_inscripcionfk) AS totalprograma           
        FROM inscripcion i
        INNER JOIN sede      s   ON i.id_sede_inscripcionfk=s.id_sede
        INNER JOIN programa  pr  ON i.id_programa_inscripcionfk=pr.id_programa
        WHERE i.estado_registro='2'        
        GROUP BY i.id_sede_inscripcionfk                          
        ORDER BY s.nombre_sede ASC";
         $resultado = $this->table($sql);    
         return $resultado;

    }

//funcion cargar los periodos con matriculas 
   public function CargarPeriodoMatricula(){
       $sql="SELECT id_periodo_inscripcionfk as cod, periodo as nombre, estado_registro
       FROM inscripcion i  
       INNER JOIN periodo p ON i.id_periodo_inscripcionfk=p.id_periodo
       WHERE  estado_registro='2'
       GROUP BY  id_periodo_inscripcionfk";
      $resultado = $this->table($sql);    
     return $resultado;

   } 
 //funcion cargar agrupados de matriculas por periodos
 public function MatriculasAgrupadaSedePeriodo($periodo){
    $sql="SELECT id_sede_inscripcionfk,
    nombre_sede,
    id_programa_inscripcionfk,
    nombre_programa,
    id_periodo_inscripcionfk,
    periodo, 
    codigo_programa, 
    COUNT(id_programa_inscripcionfk) AS totalprograma           
    FROM inscripcion i
    INNER JOIN sede      s   ON i.id_sede_inscripcionfk=s.id_sede
    INNER JOIN programa  pr  ON i.id_programa_inscripcionfk=pr.id_programa
    INNER JOIN periodo   p   ON i.id_periodo_inscripcionfk=p.id_periodo
    WHERE i.estado_registro='2'   AND     id_periodo_inscripcionfk=:periodo 
    GROUP BY i.id_sede_inscripcionfk,
             i.id_programa_inscripcionfk                  
    ORDER BY s.nombre_sede, pr.nombre_programa ASC";
    $parametros = array(':periodo' => $periodo);
    $resultado = $this->table($sql, $parametros);    
    return $resultado;
   }
}

?>
