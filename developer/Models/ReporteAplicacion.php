<?php require_once('../Config/PDOconn.php');

class ReporteAplicacion extends db {

    public
    function CargarEntidadFinanciacion() {
        $select = "SELECT id_financia as cod, nombre_financia as nombre FROM entidad_financia WHERE estado_financia = 'on' ORDER BY nombre_financia";
        $resultado = $this -> table($select);
        return $resultado;
    }
    //funcion cargar programa academicos
    public
    function CargarPrograma() {
        $select = "SELECT id_programa as cod, nombre_programa as nombre FROM programa WHERE estado_programa = 'on' ORDER BY nombre_programa";
        $resultado = $this -> table($select);
        return $resultado;
    }

    //funcion para cargar asesor 
public function ListarAsesor($periodo) {
        $select = "SELECT id_matricula,
        id_matricula_inscripcionfk,
        id_periodo_inscripcionfk,
        registro_origen,
        id_asesor_mediofk,
        id_asesor_asesorfk AS cod,
        UPPER(nombres_usuario) AS nombre
                         FROM matricula m
                         INNER JOIN inscripcion i 	  ON m.id_matricula_inscripcionfk=i.id_inscripcion
                         INNER JOIN periodo p 		  ON i.id_periodo_inscripcionfk=p.id_periodo
                         INNER JOIN medio_entrada     me   ON i.id_medio_inscripcionfk=me.id_medio
                         INNER JOIN entrada_asesor    ea   ON me.id_medio=ea.id_asesor_mediofk
                         INNER JOIN usuario           us   ON ea.id_asesor_asesorfk=us.codigo_usu
                         WHERE id_periodo_inscripcionfk=:periodo
        GROUP BY id_asesor_asesorfk
        ORDER BY nombres_usuario";
        $parametros = array(':periodo' => $periodo);
        $resultado = $this -> table($select, $parametros);
        return $resultado;
    }
    //funcion para cargar sedes
    public
    function CargarSedes() {
        $select = "SELECT id_sede as cod, nombre_sede as nombre FROM sede WHERE estado_sede= 'on' ";
        $resultado = $this -> table($select);
        return $resultado;
    }



    // funcion cargar medio de entrada
    public  function CargarMedio() {
        $select = "SELECT id_medio as cod, nombre_medio as nombre FROM medio_entrada WHERE estado_medio = 'on' ORDER BY nombre_medio";
        $resultado = $this -> table($select);
        return $resultado;
    }
    // funcion cargar medio de entrada
    public    function ConsultaMatriculadosMedioFinanciacion($entidadF, $periodo) {
        $select = "SELECT * FROM inscripcion_programa WHERE id_financiafk=:id_financia";
        $parametros = array(':id_financia' => $entidadF);
        $resultado = $this -> table($select, $parametros);
        return $resultado;
    }
    public
    function ConsultaMatriculadosConPrograma($programa, $fechaM) {
        $select = "SELECT * FROM inscripcion_programa WHERE id_programafk=:id_programa";
        $parametros = array(':id_programa' => $programa);
        $resultado = $this -> table($select, $parametros);
        return $resultado;
    }
    public
    function ConsultaMatriculadoPorMedioC($medio, $fechaC) {
        $select = "SELECT id_inscripcion, 
        id_mediofk,
        nombre_medio
        FROM inscripcion i
        INNER JOIN medio_entrada me ON i.id_mediofk = me.id_medio
        ORDER BY id_inscripcion ASC ";
        $params = array(':id_mediofk' => $medio, 'fecha_inscripcion' => $fechaC);
        $resultado = $this -> table($select);
        return $resultado;
    }
    public
    function ConsultaMatriculadoPorMes($fechai, $fechaf) {
        $select = "SELECT fecha_registro FROM inscripcion_programa WHERE (fecha_registro BETWEEN :fechai AND :fechaf)";

        $parametros = array(':fechai' => $fechai, ":fechaf" => $fechaf);
        $resultado = $this -> table($select, $parametros);
        return $resultado;
    }

    function GenerarVolanteFinan($id_inscripcion_programa) {
        $select = "SELECT * FROM inscripcion_programa WHERE id_inscripcion_programa =:id_inscripcion_programa";
        $parametros = array(':id_inscripcion_programa' => $id_inscripcion_programa);
        $resultado = $this -> table($select, $parametros);
        return $resultado;
    }

    function GenerarVolanteProg($id_inscripcion_programa) {
        $select = "SELECT * FROM inscripcion_programa WHERE id_inscripcion_programa =:id_inscripcion_programa";
        $parametros = array(':id_inscripcion_programa' => $id_inscripcion_programa);
    }
    public
    function DescargarAlumno($alumno_id) {
        $sql = "SELECT * FROM inscripcion WHERE id_inscripcion = :alumno_id";
        $params = [":alumno_id" => $alumno_id];
        $resultado = $this -> row($sql, $params);
        return $resultado;
    }

    function InfoAlumno($info_prog) {
        $sql = "SELECT * FROM inscripcion_programa WHERE id_inscripcion_programa = :info_prog";
        $params = [":info_prog" => $info_prog];
        $resultado = $this -> row($sql, $params);
        return $resultado;
    }

    function EntidadFinan($enti) {
        $sql = "SELECT * FROM entidad_financia WHERE id_financia = :enti";
        $params = [":enti" => $enti];
        $resultado = $this -> row($sql, $params);
        return $resultado;
    }

    public function Identificarprograma($prog) {
        $select = "SELECT * FROM programa WHERE id_programa=:id_programa";
        $parametros = array(':id_programa' => $prog);
        $resultado = $this -> table($select, $parametros);
        return $resultado;
    }

    function CargarProgramaSede($sede){
        $select="SELECT id_programa as cod,
                        nombre_programa as nombre,
                        id_sedefk
                        FROM programa
                        WHERE id_sedefk=:sede 
                        ORDER BY nombre_programa";
          $parametros = array(':sede' => $sede);
          $resultado = $this -> table($select, $parametros);
          return $resultado;                
        
    }

    
    public   function ReporteFinanciacion($entidadF, $periodo) {
        $select = "SELECT id_matricula,
                        id_matricula_inscripcionfk,
                        folio,
                        identificacion,
                        nombre_identidad,
                        nombre_estudiante,
                        apellido_estudiante,
                        email_estudiante,
                        telefono_estudiante,
                        celular_estudiante,
                        id_matricula_financiafk,
                        nombre_financia,
                        id_periodo_inscripcionfk,
                        periodo,
                        id_programa_inscripcionfk,
                        nombre_programa,
                        id_sede_inscripcionfk,
                        nombre_sede        
         FROM matricula m
         INNER JOIN inscripcion i 	        ON m.id_matricula_inscripcionfk=i.id_inscripcion
         INNER JOIN tipo_identidad     t    ON i.tipo_identificacionfk=t.id_tipo 
         INNER JOIN entidad_financia   e    ON m.id_matricula_financiafk=e.id_financia 
         INNER JOIN periodo p 		        ON i.id_periodo_inscripcionfk=p.id_periodo
         INNER JOIN sede    s 		        ON i.id_sede_inscripcionfk=s.id_sede
         INNER JOIN programa pp             ON i.id_programa_inscripcionfk=pp.id_programa
         WHERE id_matricula_financiafk=:entidadF AND id_periodo_inscripcionfk=:periodo";

        $parametros = array(':entidadF' => $entidadF, ':periodo' => $periodo);
        $resultado = $this -> table($select, $parametros);
        return $resultado;
    }
    public  function ReportePrograma($programa, $periodop) {
        $select = "SELECT id_inscripcion_programa,
        id_programafk,
        id_sedefk,
        nombre_sede,
        nombre_programa,
        id_inscripcionfk,
        id_mediofk,
        nombre_medio,
        identificacion_estudiante,
        nombre_estudiante,
        telefono_estudiante,
        email_estudiante,
        apellido_estudiante,
        id_financiafk,
        nombre_financia,
        id_periodofk,
        periodo
        from inscripcion_programa ip
        inner join programa pr on ip.id_programafk = pr.id_programa
        inner join sede s on pr.id_sedefk = s.id_sede
        inner join matricula m on ip.id_inscripcion_programa = m.id_inscripcion_programa_fk
        inner join inscripcion i on ip.id_inscripcionfk = i.id_inscripcion
        inner join medio_entrada me on i.id_mediofk = me.id_medio
        inner join entidad_financia e on ip.id_financiafk = e.id_financia
        inner join periodo p on m.id_periodofk = p.id_periodo
        WHERE id_programafk =: programa AND id_periodofk =: periodop ";

        $parametros = array(':programa' => $programa, ':periodop' => $periodop);
        $resultado = $this -> table($select, $parametros);
        return $resultado;
    }
    public
    function ReporteMedio($medio, $periodom) {
        $select = "SELECT id_inscripcion_programa,
        id_programafk,
        id_sedefk,
        nombre_sede,
        nombre_programa,
        id_inscripcionfk,
        id_mediofk,
        nombre_medio,
        identificacion_estudiante,
        nombre_estudiante,
        telefono_estudiante,
        email_estudiante,
        apellido_estudiante,
        id_financiafk,
        nombre_financia,
        id_periodofk,
        periodo
        from inscripcion_programa ip
        inner join programa pr on ip.id_programafk = pr.id_programa
        inner join sede s on pr.id_sedefk = s.id_sede
        inner join matricula m on ip.id_inscripcion_programa = m.id_inscripcion_programa_fk
        inner join inscripcion i on ip.id_inscripcionfk = i.id_inscripcion
        inner join medio_entrada me on i.id_mediofk = me.id_medio
        inner join entidad_financia e on ip.id_financiafk = e.id_financia
        inner join periodo p on m.id_periodofk = p.id_periodo
        WHERE id_medio =: medio AND id_periodo =: periodom ";

        $parametros = array(':medio' => $medio, ':periodom' => $periodom);
        $resultado = $this -> table($select, $parametros);
        return $resultado;
    }

    public
    function ReporteAsesor($asesor, $periodoa) {
        $select = "SELECT id_inscripcion_programa,
        id_programafk,
        id_sedefk,
        nombre_sede,
        nombre_programa,
        id_inscripcionfk,
        id_mediofk,
        nombre_medio,
        identificacion_estudiante,
        nombre_estudiante,
        telefono_estudiante,
        email_estudiante,
        apellido_estudiante,
        id_financiafk,
        nombre_financia,
        id_periodofk,
        periodo
        from inscripcion_programa ip
        inner join programa pr on ip.id_programafk = pr.id_programa
        inner join sede s on pr.id_sedefk = s.id_sede
        inner join matricula m on ip.id_inscripcion_programa = m.id_inscripcion_programa_fk
        inner join inscripcion i on ip.id_inscripcionfk = i.id_inscripcion
        inner join medio_entrada me on i.id_mediofk = me.id_medio
        inner join entidad_financia e on ip.id_financiafk = e.id_financia
        inner join periodo p on m.id_periodofk = p.id_periodo
        WHERE id_medio =: medio AND id_periodo =: periodom ";

        $parametros = array(':asesor' => $asesor, ':periodoa' => $periodoa);
        $resultado = $this -> table($select, $parametros);
        return $resultado;
    }
    public
    function ReporteSede($sede, $periodose) {
        $select = "SELECT id_inscripcion_programa,
        id_programafk,
        id_sedefk,
        nombre_sede,
        nombre_programa,
        id_inscripcionfk,
        id_mediofk,
        nombre_medio,
        identificacion_estudiante,
        nombre_estudiante,
        telefono_estudiante,
        email_estudiante,
        apellido_estudiante,
        id_financiafk,
        nombre_financia,
        id_periodofk,
        periodo
        from inscripcion_programa ip
        inner join programa pr on ip.id_programafk = pr.id_programa
        inner join sede s on pr.id_sedefk = s.id_sede
        inner join matricula m on ip.id_inscripcion_programa = m.id_inscripcion_programa_fk
        inner join inscripcion i on ip.id_inscripcionfk = i.id_inscripcion
        inner join medio_entrada me on i.id_mediofk = me.id_medio
        inner join entidad_financia e on ip.id_financiafk = e.id_financia
        inner join periodo p on m.id_periodofk = p.id_periodo
        WHERE id_sede =: sede AND id_periodofk =: periodose ";

        $parametros = array(':sede' => $sede, ':periodose' => $periodose);
        $resultado = $this -> table($select, $parametros);
        return $resultado;
    }

    public
    function ReportePeriodo($periodoi, $periodof) {
        $select = "SELECT id_inscripcion_programa,
        id_programafk,
        id_sedefk,
        nombre_sede,
        nombre_programa,
        id_inscripcionfk,
        id_mediofk,
        nombre_medio,
        identificacion_estudiante,
        nombre_estudiante,
        telefono_estudiante,
        email_estudiante,
        apellido_estudiante,
        id_financiafk,
        nombre_financia,
        id_periodofk,
        periodo
        from inscripcion_programa ip
        inner join programa pr on ip.id_programafk = pr.id_programa
        inner join sede s on pr.id_sedefk = s.id_sede
        inner join matricula m on ip.id_inscripcion_programa = m.id_inscripcion_programa_fk
        inner join inscripcion i on ip.id_inscripcionfk = i.id_inscripcion
        inner join medio_entrada me on i.id_mediofk = me.id_medio
        inner join entidad_financia e on ip.id_financiafk = e.id_financia
        inner join periodo p on m.id_periodofk = p.id_periodo
        WHERE id_periodofk BETWEEN $periodoi AND $periodof ";

        $parametros = array(':periodoi' => $periodoi, ':periodof' => $periodof);
        $resultado = $this -> table($select, $parametros);
        return $resultado;
    }

public function ValidarReporteEntidadFinanciacion($entidad, $periodo){
  $select="SELECT id_inscripcion, 
                  id_matricula_financiafk,
                  id_periodo_inscripcionfk
        FROM inscripcion i 
        INNER JOIN matricula m  ON  i.id_inscripcion=m.id_matricula_inscripcionfk
        INNER JOIN entidad_financia   e  ON  m.id_matricula_financiafk=e.id_financia
        WHERE id_matricula_financiafk=:entidad AND id_periodo_inscripcionfk=:periodo
        GROUP BY id_matricula_financiafk,id_periodo_inscripcionfk";
        $parametros = array(':periodo' => $periodo,
                            ':entidad' => $entidad);
        $resultado = $this->row($select, $parametros);
        return $resultado;
    }

function CargarPeriodoMatriculaPrograma($programa, $sede){
    $select="SELECT  id_sede_inscripcionfk,
                      id_programa_inscripcionfk,
                      id_periodo_inscripcionfk as cod,
                      periodo as nombre,
                      estado_registro
                    FROM inscripcion i INNER JOIN periodo p ON i.id_periodo_inscripcionfk=p.id_periodo
                    WHERE id_programa_inscripcionfk=:programa AND id_sede_inscripcionfk=:sede AND estado_registro='2'
                    GROUP BY id_periodo_inscripcionfk, id_programa_inscripcionfk,id_sede_inscripcionfk
                    ORDER BY id_periodo_inscripcionfk DESC";
              $parametros = array(':programa' => $programa,
                                  ':sede'=>$sede);
            $resultado = $this->table($select, $parametros);
            return $resultado;

}    

//funcion para cargar actividad
function CargarActividad(){
    $select="SELECT id_actividad as cod,
                    nombre_actividad as nombre
                     FROM actividad 
                    ORDER BY nombre_actividad ASC";
     $resultado = $this->table($select);
     return $resultado;    
}

//funcion para carga de los periodos por actividad
function CargarPeriodoPorActividad($actividad){
    $select="SELECT id_periodo_inscripcionfk as cod,
                    periodo as nombre,
                    id_medio_inscripcionfk,
                    origen_medio,
                    id_procesofk,
                    nombre_actividad,
                    id_interna_actividadfk
                    FROM matricula m
                    INNER JOIN inscripcion i 	    ON m.id_matricula_inscripcionfk=i.id_inscripcion
                    INNER JOIN periodo p 		    ON i.id_periodo_inscripcionfk=p.id_periodo
                    INNER JOIN medio_entrada    me  ON i.id_medio_inscripcionfk=me.id_medio
                    INNER JOIN entrada_interna  ei  ON me.id_medio=ei.id_interna_mediofk
                    INNER JOIN actividad        ac  ON ei.id_interna_actividadfk=ac.id_actividad
                    WHERE id_interna_actividadfk=:actividad
                    GROUP BY id_periodo_inscripcionfk
                    ORDER BY id_periodo_inscripcionfk DESC";
    $parametros = array(':actividad'=>$actividad);
    $resultado = $this->table($select, $parametros);
    return $resultado;
}

//funcion para la carga de los periodos
function CargarPeriodos(){
    $select = "SELECT id_periodo as cod, periodo as nombre FROM periodo  ORDER BY periodo DESC";
    $resultado = $this->table($select);
return $resultado;
}
//funcion para la carga de los convenios
function CargarConvenios($sede){
    $select="SELECT id_convenio as cod,
                    descripcion_convenio as nombre,
                    id_sede_conveniofk 
                    FROM convenio
                    WHERE id_sede_conveniofk=:sede
                    GROUP BY descripcion_convenio, id_sede_conveniofk";
    $parametros = array(':sede'=>$sede);
    $resultado = $this->table($select, $parametros);
    return $resultado;

}

function ConsultarSede(){
    $select = "SELECT id_sede, nombre_sede from sede order by id_sede";
    $resultado = $this->table($select);
    return $resultado;
   
}

function ReporteAsignacionAcademica($sede, $periodo){
    $select="SELECT id_carga,
    id_curso_cargafk,
    COUNT(id_detalle_cargafk) AS cantidad,
                    codigo_curso,
                    id_modulo_cargafk,
                    nombre_modulo,
                    id_docente_cargafk,
                    nombre_docente,
                    apellido_docente,
                    id_periodo_cargafk,
                    periodo,
                    fecha_carga,
                    id_sede_cursofk,
                    nombre_sede,
                    id_horario_cursofk,
                    nombre_horario,
                    dia_horario,
                    id_ambiente_cargafk,
                    nombre_ambiente,
                    fecha_carga,
                    creado_por
                    FROM carga_academica ca 
                        INNER JOIN detalle_carga 	dc 	ON ca.id_carga=dc.id_detalle_cargafk 
                        INNER JOIN curso         	c 	ON ca.id_curso_cargafk=c.id_curso
                        INNER JOIN modulo        	m	ON ca.id_modulo_cargafk=m.id_modulo
                        INNER JOIN docente       	d 	ON ca.id_docente_cargafk=d.id_docente
                        INNER JOIN periodo       	p 	ON ca.id_periodo_cargafk=p.id_periodo
                        INNER JOIN sede          	s 	ON c.id_sede_cursofk=s.id_sede
                        INNER JOIN horario       	h 	ON c.id_horario_cursofk=h.id_horario
                        INNER JOIN ambiente      	a 	ON ca.id_ambiente_cargafk=a.id_ambiente
                        WHERE   id_periodo_cargafk=:periodo AND  id_sede_cursofk=:sede
                        GROUP BY id_detalle_cargafk
                        ORDER BY id_docente_cargafk  ASC";
                         $parametros = array(':sede'=>$sede, 
                                            ':periodo'=>$periodo);                         
                         $resultado = $this->table($select, $parametros);
                         return $resultado;
}

//funcion para hallar el titulo del reporte
function TituloReporte($archivo){
    $select="SELECT id_reporte,
                    codigo_reporte,
                    nombre_reporte,
                    nombre_archivo,
                    id_version_reportefk,
                    nombre_version_reporte,
                    fecha_version_reporte,
                    id_plantelfk,
                    nombre_plantel
                    FROM reporte r
                    INNER JOIN version_reporte vr ON r.id_version_reportefk=vr.id_version_reporte
                    INNER JOIN plantel  p ON r.id_plantelfk=p.id_plantel
                    WHERE nombre_archivo =:nombre_archivo";
    $parametros = array(':nombre_archivo'=>$archivo);                         
    $resultado = $this->row($select, $parametros);
    return $resultado;
}
//validar si existe asignacione en el periodo

function ValidarReporteAsignacionAcademica($periodo){
    $select="SELECT id_carga,
                    id_curso_cargafk,
                    id_periodo_cargafk,
                    id_sede_cursofk
                    FROM carga_academica ca 
                        INNER JOIN detalle_carga 	dc 	ON ca.id_carga=dc.id_detalle_cargafk 
                        INNER JOIN curso         	c 	ON ca.id_curso_cargafk=c.id_curso
                        INNER JOIN periodo       	p 	ON ca.id_periodo_cargafk=p.id_periodo
                        WHERE id_periodo_cargafk=:periodo
                        GROUP BY id_periodo_cargafk
                        ORDER BY id_docente_cargafk  ASC";
                                        $parametros = array(':periodo'=>$periodo);                         
                                        $resultado = $this->row($select, $parametros);
                                        return $resultado;
                }
                //funcion para reporte de planes de estudio
function ReporteConsolidadoPensum($sede, $programa){
 $select="SELECT id_pensum,
                    id_pensum_modulofk,
                    nombre_modulo,
                    id_pensum_sedefk,
                    nombre_sede,
                    id_pensum_programafk,
                    nombre_programa,
                    id_pensum_versionfk,
                    nombre_version,
                    IF (tipo_modulo='1', 'ESPECIFICO','TRANSVERSAL') AS tipo_modulo,
                    int_horas_pensum
                    FROM pensum p 
                    INNER JOIN sede s 		ON p.id_pensum_sedefk=s.id_sede
                    INNER JOIN programa pp 		ON p.id_pensum_programafk=pp.id_programa
                    INNER JOIN version_pensum vp     ON p.id_pensum_versionfk=vp.id_version	 
                    INNER JOIN modulo         m      ON p.id_pensum_modulofk=m.id_modulo
                    WHERE id_pensum_sedefk=:sede AND  id_pensum_programafk=:programa
                    ORDER BY id_pensum_programafk";
        $parametros = array(':sede'=>$sede,
                            ':programa'=>$programa);                         
        $resultado = $this->table($select, $parametros);
        return $resultado;
}

function HallarSedePrograma($sede, $programa){
    $select="SELECT id_programa,
                    nombre_programa,
                    resolucion_programa,
                    id_sedefk,
                    nombre_sede,
                    perfil_ocupacional
                    FROM programa p 
                        INNER JOIN sede    s ON p.id_sedefk=s.id_sede
                        INNER JOIN pensum pp ON p.id_programa=pp.id_pensum_programafk
                        WHERE id_sedefk=:sede  AND id_programa=:programa
                        GROUP BY id_programa
                        ORDER BY id_sedefk";
    $parametros = array(':sede'=>$sede,
                        ':programa'=>$programa);                         
    $resultado = $this->row($select, $parametros);
    return $resultado;
}

//funcion para reporte de cursos por sedes
function ReporteCursosPorSedes($periodo, $sede){
    $select="SELECT id_carga,
                    id_curso_cargafk,
                    COUNT(id_detalle_cargafk) AS cantidad,
                                    codigo_curso,
                                    id_modulo_cargafk,
                                    nombre_modulo,
                                    id_docente_cargafk,
                                    nombre_docente,
                                    apellido_docente,
                                    id_periodo_cargafk,
                                    periodo,
                                    fecha_carga,
                                    id_sede_cursofk,
                                    nombre_sede,
                                    id_horario_cursofk,
                                    nombre_horario,
                                    dia_horario,
                                    id_programa_cursofk,
                                    nombre_programa,
                                    id_ambiente_cargafk,
                                    nombre_ambiente,
                                    fecha_carga,
                                    creado_por
                FROM carga_academica ca 
                                        INNER JOIN detalle_carga 	dc 	ON ca.id_carga=dc.id_detalle_cargafk 
                                        INNER JOIN curso         	c 	ON ca.id_curso_cargafk=c.id_curso
                                        INNER JOIN modulo        	m	ON ca.id_modulo_cargafk=m.id_modulo
                                        INNER JOIN docente       	d 	ON ca.id_docente_cargafk=d.id_docente
                                        INNER JOIN periodo       	p 	ON ca.id_periodo_cargafk=p.id_periodo
                                        INNER JOIN sede          	s 	ON c.id_sede_cursofk=s.id_sede
                                        INNER JOIN horario       	h 	ON c.id_horario_cursofk=h.id_horario
                                        INNER JOIN ambiente      	a 	ON ca.id_ambiente_cargafk=a.id_ambiente
                                        INNER JOIN programa         pp  ON c.id_programa_cursofk=pp.id_programa
                                        WHERE   id_periodo_cargafk=:periodo AND id_sede_cursofk=:sede
                                        GROUP BY id_detalle_cargafk
                                        ORDER BY id_docente_cargafk  ASC";
                                        $parametros = array(':periodo'=>$periodo,
                                                            ':sede'=>$sede);                         
                                        $resultado = $this->table($select, $parametros);
                                        return $resultado;
}

//funcion para listar los docentes por periodos con carga academica
function ListarDocenteCargaAcademica($periodo)
{
    $select="SELECT id_carga,
                    id_periodo_cargafk,
                    id_docente_cargafk as cod,
              CONCAT(apellido_docente,' ', nombre_docente) AS nombre
                    FROM carga_academica ca 
                    INNER JOIN docente d ON ca.id_docente_cargafk=d.id_docente  
                    WHERE id_periodo_cargafk=:periodo
                    GROUP BY id_docente_cargafk
                    ORDER BY apellido_docente";
    $parametros = array(':periodo'=>$periodo);                         
    $resultado = $this->table($select, $parametros);
    return $resultado;
    }

//funcion listar la carga academica de docente por periodo academico y docente
 function  ListarCargaAcademicaDocente($periodo, $docente){
     $select="SELECT id_carga,
                     id_curso_cargafk,
                     COUNT(id_detalle_cargafk) AS cantidad,
                     codigo_curso,
                     id_modulo_cargafk,
                     nombre_modulo,
                     id_docente_cargafk,
                     nombre_docente,
                     apellido_docente,
                     id_periodo_cargafk,
                     periodo,
                     fecha_carga,
                     id_sede_cursofk,
                     nombre_sede,
                     id_horario_cursofk,
                     nombre_horario,
                     dia_horario,
                     id_ambiente_cargafk,
                     nombre_ambiente,
                     fecha_carga,
                     creado_por
                        FROM carga_academica ca 
                            INNER JOIN detalle_carga 	dc 	ON ca.id_carga=dc.id_detalle_cargafk 
                            INNER JOIN curso         	c 	ON ca.id_curso_cargafk=c.id_curso
                            INNER JOIN modulo        	m	ON ca.id_modulo_cargafk=m.id_modulo
                            INNER JOIN docente       	d 	ON ca.id_docente_cargafk=d.id_docente
                            INNER JOIN periodo       	p 	ON ca.id_periodo_cargafk=p.id_periodo
                            INNER JOIN sede          	s 	ON c.id_sede_cursofk=s.id_sede
                            INNER JOIN horario       	h 	ON c.id_horario_cursofk=h.id_horario
                            INNER JOIN ambiente      	a 	ON ca.id_ambiente_cargafk=a.id_ambiente
                            WHERE   id_periodo_cargafk=:periodo AND id_docente_cargafk=:docente
                            GROUP BY id_detalle_cargafk
                            ORDER BY codigo_curso ASC";
        $parametros = array(':periodo'=>$periodo,
                            ':docente'=>$docente);                         
        $resultado = $this->table($select, $parametros);
        return $resultado;
 }

//funcion para reporte de programas por sedes
function ReporteProgramasPorSede($sede){
 $select="SELECT id_programa,
                 nombre_programa,
                 resolucion_programa, 
                 id_sedefk,
                 nombre_sede,
                 id_areafk,
                 nombre_area,
                 numero_meses,
                 cantidad_practica,
                 cantidad_seminario,
                 realiza_practica,
                 realiza_diplomado,
                 cantidad_diplomado
                    FROM programa p 
                    INNER JOIN sede s ON p.id_sedefk=s.id_sede
                    INNER JOIN area a ON p.id_areafk=a.id_area
                    WHERE id_sedefk=:sede
                    ORDER BY nombre_programa  ASC";
      $parametros = array(':sede'=>$sede);                         
      $resultado = $this->table($select, $parametros);
     return $resultado;
}

//funcion para hallar el reporte de plan de estudio
function ReportePlanEstudio($sede, $programa){
    $select="SELECT id_pensum,
                       id_pensum_modulofk,
                       nombre_modulo,
                       id_pensum_sedefk,
                       nombre_sede,
                       id_pensum_programafk,
                       nombre_programa,
                       id_pensum_versionfk,
                       nombre_version,
                       IF (tipo_modulo='1', 'ESPECIFICO','TRANSVERSAL') AS tipo_modulo,
                       int_horas_pensum
                       FROM pensum p 
                       INNER JOIN sede s 		ON p.id_pensum_sedefk=s.id_sede
                       INNER JOIN programa pp 		ON p.id_pensum_programafk=pp.id_programa
                       INNER JOIN version_pensum vp     ON p.id_pensum_versionfk=vp.id_version	 
                       INNER JOIN modulo         m      ON p.id_pensum_modulofk=m.id_modulo
                       WHERE id_pensum_sedefk=:sede AND  id_pensum_programafk=:programa
                       ORDER BY id_pensum_programafk";
           $parametros = array(':sede'=>$sede,
                               ':programa'=>$programa);                         
           $resultado = $this->table($select, $parametros);
           return $resultado;
   }

    //funcion para la consulta agrupada de elementos por sede 
  function ReporteInventarioPorSede($sede){
        $select="SELECT infra_id_inventario,
                        SUM(infra_cantidad) AS cantidad,
                        infra_id_ambientefk,
                        infra_id_sedefk,
                        nombre_sede,
                        infra_elemento_inventario,
                        nombre_elemento,
                        infra_id_ambientefk,
                        nombre_ambiente,
                        infra_codigo,
                        infra_tipo_recurso,
                        infra_cfuncional,
                        infra_cfisica         
                        FROM infra_inventario i 
                        INNER JOIN infra_elementos e ON i.infra_elemento_inventario=e.id_elemento
                        INNER JOIN ambiente a ON i.infra_id_ambientefk=a.id_ambiente
                        INNER JOIN sede     s ON i.infra_id_sedefk=s.id_sede
                        WHERE infra_id_sedefk=:sede
                        GROUP BY infra_elemento_inventario,infra_id_ambientefk
                        ORDER BY infra_id_ambientefk";
    $params = array(':sede' => $sede);
    $resultado = $this->table($select, $params);
    return $resultado;
    }

 //funcion para cargar los ambientes por sedes
function CargarAmbienteSede($sede)
 {
     $select = "SELECT id_ambiente as cod, nombre_ambiente as nombre
                 FROM ambiente
                 WHERE id_sedefk= :sede 
                 ORDER BY nombre_ambiente ASC";
     $parametros = array(':sede' => $sede);
     $resultado = $this->table($select, $parametros);
     return $resultado;
 }

  //funcion para el reporte de einventario por ambientes de aprendizaje

  function ReporteInventarioAmbiente($sede, $ambiente){
    $select="SELECT infra_id_inventario,
                    SUM(infra_cantidad) AS cantidad,
                    infra_id_ambientefk,
                    infra_id_sedefk,
                    nombre_sede,
                    infra_elemento_inventario,
                    nombre_elemento,
                    infra_id_ambientefk,
                    nombre_ambiente,
                    infra_codigo,
                    infra_tipo_recurso,
                    infra_cfuncional,
                    infra_cfisica         
                    FROM infra_inventario i 
                    INNER JOIN infra_elementos e ON i.infra_elemento_inventario=e.id_elemento
                    INNER JOIN ambiente a ON i.infra_id_ambientefk=a.id_ambiente
                    INNER JOIN sede     s ON i.infra_id_sedefk=s.id_sede
                    WHERE infra_id_sedefk=:sede AND infra_id_ambientefk=:ambiente
                    GROUP BY infra_elemento_inventario,infra_id_ambientefk
                    ORDER BY infra_id_ambientefk";
$params = array(':sede' => $sede,
                ':ambiente'=>$ambiente);
$resultado = $this->table($select, $params);
return $resultado;
}
}
?>