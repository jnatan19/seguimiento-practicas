<?php
require_once('../Config/PDOconn.php');
class OfertaPrograma extends db{
//funcion para listar las ofertas
    public function ListarOferta(){
    $select="SELECT id_oferta,
                    desde,
                    hasta,
                    periodo,
                    periodo_ofertafk,
                    nombre_sede,
                    sede_ofertafk,
                    nombre_programa,
                    codigo_programa,
                    programa_ofertafk,
                    codigo_curso,
                    curso_ofertafk,
                    nombre_horario,
                    dia_horario,
                    horario_ofertafk,
                    estado_oferta,
                    fecha_registro,
                    valor_registro,
                    valor_oferta,
                    creadopor
        FROM ofertaprograma o 
            INNER JOIN periodo      p   ON o.periodo_ofertafk=p.id_periodo
            INNER JOIN sede         s   ON o.sede_ofertafk=s.id_sede
            INNER JOIN programa     pr  ON o.programa_ofertafk=pr.id_programa
            INNER JOIN curso        c   ON o.curso_ofertafk=c.id_curso
            INNER JOIN horario      h   ON o.horario_ofertafk=h.id_horario
            WHERE estado_oferta='on' AND  valor_oferta='1'
            ORDER BY id_oferta DESC";
          
          $resultado =$this->table($select);
        return $resultado;
    }

//lkista de ofertas deshabilitadas

 //funcion para listar las ofertas
    public function ListarOfertaDes(){
    $select="SELECT id_oferta,
                    desde,
                    hasta,
                    periodo,
                    periodo_ofertafk,
                    nombre_sede,
                    sede_ofertafk,
                    nombre_programa,
                    codigo_programa,
                    programa_ofertafk,
                    codigo_curso,
                    curso_ofertafk,
                    nombre_horario,
                    dia_horario,
                    horario_ofertafk,
                    estado_oferta,
                    fecha_registro,
                    creadopor
        FROM ofertaprograma o 
            INNER JOIN periodo      p   ON o.periodo_ofertafk=p.id_periodo
            INNER JOIN sede         s   ON o.sede_ofertafk=s.id_sede
            INNER JOIN programa     pr  ON o.programa_ofertafk=pr.id_programa
            INNER JOIN curso        c   ON o.curso_ofertafk=c.id_curso
            INNER JOIN horario      h   ON o.horario_ofertafk=h.id_horario WHERE estado_oferta='off'  ORDER BY id_oferta DESC";
        $resultado =$this->table($select);
        return $resultado;
    }

//función editar estado de las ofertas
    public function EditarEstadoOferta($codigo, $estado){
        $sql="UPDATE ofertaprograma SET estado_oferta = :estado WHERE id_oferta = :id_oferta";
        $parametros = array(':id_oferta' => $codigo, ':estado'=>$estado);
        $resultado = $this->query($sql, $parametros);
        return $resultado;
  
     }
//fin función


//funcion cargar los periodos para la clacion de cursos
public function CargarPeriodoClonar($periodos){
$select = "SELECT id_periodo as cod, periodo as nombre FROM periodo WHERE estado_periodo = 'on' AND periodo=:periodos ORDER By id_periodo ASC";
    $parametros = array(':periodos' =>$periodos);
    $resultado = $this->table($select, $parametros);
return $resultado;
}

//funcion cargar los periodos para la clacion de cursos en masivo
public function CargarPeriodoClonarMasivo($periodos){
    $select = "SELECT id_periodo as cod, periodo as nombre FROM periodo WHERE estado_periodo = 'on' AND periodo=:periodos ORDER By id_periodo ASC";
        $parametros = array(':periodos' =>$periodos);
        $resultado = $this->table($select, $parametros);
    return $resultado;
    }
    
    

//funcion cargar periodos oferta academica
public function CargarPeriodo($periodos){
$select = "SELECT id_periodo as cod, periodo as nombre FROM periodo WHERE estado_periodo = 'on' AND periodo=:periodos ORDER By id_periodo ASC";
    $parametros = array(':periodos' =>$periodos);
    $resultado = $this->table($select, $parametros);
return $resultado;
}


//listado de cursos por ofertar 
public function CargarCursosPorOfertar(){
$select="SELECT id_curso,
                codigo_curso,
                id_periodo_cursofk,
                periodo,
                id_sede_cursofk,
                nombre_sede,
                id_programa_cursofk,
                nombre_programa,
                codigo_programa,
                id_horario_cursofk,
                nombre_horario,
                dia_horario,       
                link_whatsaap_curso
            FROM curso c 
             INNER JOIN periodo p       ON c.id_periodo_cursofk=p.id_periodo
             INNER JOIN sede    s       ON c.id_sede_cursofk=s.id_sede
             INNER JOIN programa pr     ON c.id_programa_cursofk=pr.id_programa
             INNER JOIN horario  h      ON c.id_horario_cursofk=h.id_horario
             WHERE id_curso  NOT IN(SELECT curso_ofertafk  FROM ofertaprograma) ORDER BY id_periodo_cursofk DESC";
             $resultado = $this->table($select);
             return $resultado;
}

//funcion validar oferta de programa
public function ValidarProgramacion($periodo, $sede, $programa, $horario, $curso){
    $select="SELECT periodo_ofertafk,
                    sede_ofertafk,
                    programa_ofertafk,
                    horario_ofertafk,
                    curso_ofertafk FROM ofertaprograma
                    WHERE periodo_ofertafk=:periodo_ofertafk AND sede_ofertafk=:sede_ofertafk AND programa_ofertafk=:programa_ofertafk AND horario_ofertafk=:horario_ofertafk AND curso_ofertafk=:curso_ofertafk";

    $parametros = array(':periodo_ofertafk'=>$periodo,
                        ':sede_ofertafk'=>$sede,
                        ':programa_ofertafk'=>$programa,
                        ':horario_ofertafk'=>$horario,
                        ':curso_ofertafk'=>$curso);
    $resultado = $this->row($select,$parametros);
    return $resultado;
}
//fin funcion


//función para la sentencia sql, para registrar la info de los programas
public function GuardarOferta($desde, $hasta, $periodo, $sede, $programa,$horario,$curso){
    $creadopor=$_SESSION['nombres'];
    $insert = "INSERT INTO ofertaprograma(desde,hasta,periodo_ofertafk,sede_ofertafk,programa_ofertafk,horario_ofertafk,curso_ofertafk,estado_oferta,fecha_registro,creadopor)
                                    VALUES(:desde,
                                           :hasta,
                                           :periodo_ofertafk,
                                           :sede_ofertafk,
                                           :programa_ofertafk,
                                           :horario_ofertafk,
                                           :curso_ofertafk,
                                           :estado_oferta,
                                           :fecha_registro,
                                           :creadopor)";        
                                                                             
     $parametros = array(':desde'=>$desde,
                         ':hasta'=>$hasta,
                         ':periodo_ofertafk'=>$periodo,
                         ':sede_ofertafk'=>$sede,
                         ':programa_ofertafk'=>$programa,
                         ':horario_ofertafk'=>$horario,
                         ':curso_ofertafk'=>$curso,
                         ':estado_oferta'=>"on",
                         ':fecha_registro' => $this->datetimeNow(),
                         ':creadopor'=>$creadopor);
        

    $resultado = $this->query($insert, $parametros);
    return $resultado;
 }
//fin




//funcion para clonar las ofertas de programa
public function ClonarOferta($desde, $hasta, $periodo, $sede, $programa,$horario,$curso){
    $creadopor=$_SESSION['nombres'];
    $insert = "INSERT INTO ofertaprograma(desde,hasta,periodo_ofertafk,sede_ofertafk,programa_ofertafk,horario_ofertafk,curso_ofertafk,estado_oferta,fecha_registro,creadopor)
                                    VALUES(:desde,
                                           :hasta,
                                           :periodo_ofertafk,
                                           :sede_ofertafk,
                                           :programa_ofertafk,
                                           :horario_ofertafk,
                                           :curso_ofertafk,
                                           :estado_oferta,
                                           :fecha_registro,
                                           :creadopor)";        
                                                                             
     $parametros = array(':desde'=>$desde,
                         ':hasta'=>$hasta,
                         ':periodo_ofertafk'=>$periodo,
                         ':sede_ofertafk'=>$sede,
                         ':programa_ofertafk'=>$programa,
                         ':horario_ofertafk'=>$horario,
                         ':curso_ofertafk'=>$curso,
                         ':estado_oferta'=>"on",
                         ':fecha_registro' => $this->datetimeNow(),
                         ':creadopor'=>$creadopor);       
    $resultado = $this->query($insert, $parametros);
    return $resultado;
 }

public function validarGuardarClonarOferta($curso,$periodo){
    $select="SELECT periodo_ofertafk,curso_ofertafk 
                    FROM ofertaprograma WHERE periodo_ofertafk=:periodo AND curso_ofertafk=:curso";
    $parametros = array(':periodo'=>$periodo,
                        ':curso'=>$curso);
$resultado = $this->query($select,$parametros);
return $resultado;           

}



 //funcion para cargar los programas por sedes relacionados a los cursos creados
 public function CargarProgramasCurso($periodo, $sede){
    $select="SELECT id_programa_cursofk as cod, nombre_programa as nombre, id_periodo_cursofk, id_sede_cursofk
            FROM curso c 
            INNER JOIN programa p ON c.id_programa_cursofk = p.id_programa
            WHERE id_periodo_cursofk=:periodo AND id_sede_cursofk=:sede
            GROUP BY id_programa ORDER BY nombre_programa ASC";
    $parametros = array(':periodo'=>$periodo,
                        ':sede'=>$sede);
    $resultado = $this->table($select,$parametros);
    return $resultado;
 }

 //funcion para cargar los horarios de los curso programadados para la oferta educativa
public function CargarHorariosCurso($periodo, $sede, $programa){
 $select="SELECT id_horario_cursofk AS cod, CONCAT(nombre_horario,'-(',nombre_sede,'-',dia_horario,')') AS nombre, 
         id_periodo_cursofk, id_sede_cursofk, id_programa_cursofk
         FROM curso c 
         INNER JOIN horario h ON c.id_horario_cursofk = h.id_horario
         INNER JOIN sede    s ON c.id_sede_cursofk=s.id_sede
         WHERE id_periodo_cursofk=:periodo AND id_sede_cursofk=:sede AND id_programa_cursofk=:programa
         GROUP BY id_horario ORDER BY nombre_horario ASC";

        $parametros = array(':periodo'=>$periodo,
                            ':sede'=>$sede,
                            ':programa'=>$programa);

        $resultado = $this->table($select,$parametros);
        return $resultado;
}


// funcion para cargar los curso de las sede, periodos, programas y horarios seleccioando en la oferta academica

public function CargarCursos($periodo, $sede, $programa, $horario){
    $select="SELECT  id_curso AS cod,
                     CONCAT(codigo_curso) AS nombre, 
                     id_periodo_cursofk,
                     id_sede_cursofk,
                     id_programa_cursofk,
                     id_horario_cursofk,
                     valor_registro
                     FROM curso c 
                     INNER JOIN horario h ON c.id_horario_cursofk = h.id_horario
                     INNER JOIN sede    s ON c.id_sede_cursofk=s.id_sede
                     WHERE   id_sede_cursofk=:sede AND id_periodo_cursofk=:periodo AND id_programa_cursofk=:programa AND id_horario_cursofk=:horario
                     ORDER BY codigo_curso ASC";

                     $parametros = array(':periodo'=>$periodo,
                                         ':sede'=>$sede,
                                         ':programa'=>$programa,
                                         ':horario'=>$horario);

        $resultado = $this->table($select,$parametros);
        return $resultado;

}
//funcion para la carga de filtros de periodos 

public function CargarFiltroPeriodo(){
    $select="SELECT periodo_ofertafk as cod, periodo as nombre
    FROM ofertaprograma op 
    INNER JOIN periodo p ON op.periodo_ofertafk= p.id_periodo
    GROUP BY periodo_ofertafk ORDER BY periodo_ofertafk ASC";
    $resultado = $this->table($select);
   return $resultado;
}

// public listar ofertas por periodos
public function ListarOfertaPorPeriodos($periodo){
    $select="SELECT id_oferta,
                    desde,
                    hasta,
                    periodo,
                    periodo_ofertafk,
                    nombre_sede,
                    sede_ofertafk,
                    nombre_programa,
                    codigo_programa,
                    programa_ofertafk,
                    codigo_curso,
                    curso_ofertafk,
                    nombre_horario,
                    dia_horario,
                    horario_ofertafk,
                    estado_oferta,
                    fecha_registro,
                    creadopor,
                    valor_registro
        FROM ofertaprograma o 
            INNER JOIN periodo      p   ON o.periodo_ofertafk=p.id_periodo
            INNER JOIN sede         s   ON o.sede_ofertafk=s.id_sede
            INNER JOIN programa     pr  ON o.programa_ofertafk=pr.id_programa
            INNER JOIN curso        c   ON o.curso_ofertafk=c.id_curso
            INNER JOIN horario      h   ON o.horario_ofertafk=h.id_horario 
            WHERE valor_registro='1' AND estado_oferta='on' AND periodo_ofertafk=:periodo  ORDER BY id_oferta DESC";
            $parametros = array(':periodo'=>$periodo);
            $resultado = $this->table($select,$parametros);
            return $resultado;
    }

    //listas de oferta clonada por curso
public function ListarOfertaPorCursos($curso){
    $select="SELECT id_oferta,
                    desde,
                    hasta,
                    periodo,
                    periodo_ofertafk,
                    nombre_sede,
                    sede_ofertafk,
                    nombre_programa,
                    codigo_programa,
                    programa_ofertafk,
                    codigo_curso,
                    curso_ofertafk,
                    nombre_horario,
                    dia_horario,
                    horario_ofertafk,
                    estado_oferta,
                    fecha_registro,
                    valor_registro,
                    creadopor
        FROM ofertaprograma o 
            INNER JOIN periodo      p   ON o.periodo_ofertafk=p.id_periodo
            INNER JOIN sede         s   ON o.sede_ofertafk=s.id_sede
            INNER JOIN programa     pr  ON o.programa_ofertafk=pr.id_programa
            INNER JOIN curso        c   ON o.curso_ofertafk=c.id_curso
            INNER JOIN horario      h   ON o.horario_ofertafk=h.id_horario 
            WHERE valor_registro='1' AND estado_oferta='on' AND curso_ofertafk=:curso  ORDER BY id_oferta DESC";
            $parametros = array(':curso'=>$curso);
            $resultado = $this->table($select,$parametros);
            return $resultado;
    }

// funcion para validar la clonación de la oferta de programas
public function Validarclonaroferta($periodo){
    $select="SELECT periodo_ofertafk FROM ofertaprograma
    WHERE periodo_ofertafk=:periodo
    GROUP BY periodo_ofertafk";
     $parametros = array(':periodo'=>$periodo);
     $resultado = $this->row($select,$parametros);
     return $resultado;
}

//funcion para la lista de matriculas agrupadas
public function MatriculasAgrupadaSedePeriodo($periodo){
                $sql="SELECT id_cursofk,
                codigo_curso,
                id_periodo_cursofk,
                periodo,
                id_programa_cursofk,
                nombre_programa,
                id_sede_cursofk,
                nombre_sede,
                id_horario_cursofk,
                nombre_horario,
                dia_horario,
                valor_registro as estado_registro,
                COUNT(id_cursofk) AS total, 
                IF(valor_registro='1', 'OFERTADO', 'ABIERTO') AS valor_registro  
            FROM matricula_curso m
            INNER JOIN curso c   ON m.id_cursofk=c.id_curso
            INNER JOIN periodo p ON c.id_periodo_cursofk=p.id_periodo
            INNER JOIN sede    s ON c.id_sede_cursofk=s.id_sede
            INNER JOIN horario h ON c.id_horario_cursofk=h.id_horario
            INNER JOIN programa po ON c.id_programa_cursofk=po.id_programa
            WHERE  id_periodo_cursofk=:periodo 
            GROUP BY id_cursofk";
            $parametros = array(':periodo' => $periodo);
            $resultado = $this->table($sql, $parametros);    
            return $resultado;
   }


}
?>