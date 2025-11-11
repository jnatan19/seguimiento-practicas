<?php  require_once('../Config/PDOconn.php');

class ReporteEstudiante extends db {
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
}
?>