<?php
require_once('../Config/PDOconn.php');
class Cargadocente extends db
{

    //funcion cargar los periodos academicos con carga academica para el docente en sesion
    function CargarPeriodoCarga($docente)
    {
        $select = "SELECT id_periodo_cursofk AS cod, pe.periodo AS nombre FROM curso cu
        INNER JOIN periodo pe ON pe.id_periodo=cu.id_periodo_cursofk
        INNER JOIN docente doc ON doc.id_docente=cu.id_docentefk
        WHERE doc.id_docente=:docente AND pe.estado_periodo='on'
        GROUP BY id_periodo
        ORDER BY nombre ASC";
        $parametros = array(
            ':docente' => $docente
        );
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }


    //funcion para la carga de los cursos en la sesion de docentes
    function CargarCursosNotas($docentes, $periodos)
    {
        $select = "SELECT cu.id_curso AS cod, CONCAT(cu.codigo_curso,p.codigo_programa) AS nombre FROM curso cu
        INNER JOIN periodo pe ON pe.id_periodo=cu.id_periodo_cursofk
        INNER JOIN docente doc ON doc.id_docente=cu.id_docentefk
        INNER JOIN programa p ON p.id_programa=cu.id_programa_cursofk
        INNER JOIN detalle_carga d ON d.id_detalle_cursofk=cu.id_curso
        WHERE doc.id_docente=:docente AND pe.id_periodo=:periodo
        GROUP BY cu.id_curso";
        $parametros = array(
            ':docente' => $docentes,
            ':periodo' => $periodos
        );
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }

    //funcion para la carga de los modulos en la sesion de los docentes
    function CargarModulosNotas($cursos)
    {
        $select = "SELECT m.id_modulo AS cod, UPPER(m.nombre_modulo) AS nombre FROM detalle_carga dc
        INNER JOIN curso c ON c.id_curso=dc.id_detalle_cursofk
        INNER JOIN modulo m ON m.id_modulo=c.id_modulofk
        WHERE c.id_curso=:curso
        GROUP BY m.id_modulo";
        $parametros = array(
            ':curso' => $cursos,
        );
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }

    //funcion para la carga del encabezado de la informacion de los curso
    function CargarEncabezado($docentes, $periodos, $cursos)
    {
        $select = "SELECT 
                    cu.codigo_curso AS codigo_curso,
                    per.periodo AS periodo,
                    sed.nombre_sede AS nombre_sede,
                    pro.nombre_programa AS nombre_programa,
                    ho.nombre_horario AS nombre_horario,
                    ho.dia_horario AS dia_horario,
                    doc.nombre_docente AS nombre_docente,
                    doc.apellido_docente AS apellido_docente,
                    per.fechainicio AS fechainicio,
                    per.fechafin AS fechafin,
                    m.nombre_modulo AS nombre_modulo
                    FROM curso cu
                    INNER JOIN periodo per ON per.id_periodo=cu.id_periodo_cursofk
                    INNER JOIN programa pro ON pro.id_programa=cu.id_programa_cursofk
                    INNER JOIN docente doc ON doc.id_docente=cu.id_docentefk
                    INNER JOIN sede sed ON sed.id_sede=cu.id_sede_cursofk
                    INNER JOIN horario ho ON ho.id_horario=cu.id_horario_cursofk
                    INNER JOIN modulo m ON m.id_modulo=cu.id_modulofk
                    WHERE doc.id_docente=:docente AND per.id_periodo=:periodo AND cu.id_curso=:curso";
        $parametros = array(
            ':docente' => $docentes,
            ':periodo' => $periodos,
            ':curso' => $cursos
        );
        $resultado = $this->row($select, $parametros);
        return $resultado;
    }




    //funcion para listar la carga academica del docente en session
    function listarCarga($docente, $periodo)
    {
        $select = "SELECT 
        id_curso_cargafk,   codigo_curso,   nombre_sede,   nombre_programa, 
        nombre_horario,   dia_horario,   id_modulo_cargafk,   nombre_modulo, 
        id_docente_cargafk,   id_periodo_cargafk,   id_ambiente_cargafk, 
        nombre_ambiente,   estado_carga
        FROM carga_academica ca
        INNER JOIN curso     c  ON  ca.id_curso_cargafk=c.id_curso
        INNER JOIN sede      s  ON  c.id_sede_cursofk=s.id_sede
        INNER JOIN programa  p  ON  c.id_programa_cursofk=p.id_programa
        INNER JOIN horario   h  ON  c.id_horario_cursofk=h.id_horario
        INNER JOIN modulo    m  ON  ca.id_modulo_cargafk=m.id_modulo
        INNER JOIN ambiente  a  ON  ca.id_ambiente_cargafk=a.id_ambiente
        WHERE id_docente_cargafk=:docente AND id_periodo_cargafk=:periodo AND estado_carga='on' ORDER BY codigo_curso ASC";

        $parametros = array(
            ':docente' => $docente,
            ':periodo' => $periodo
        );

        $resultado = $this->table($select, $parametros);
        return $resultado;
    }

    //cargar lista de estudiantes para el registro de notas

    function listarEstudiantes($periodo, $curso, $docente)
    {
        $select = "SELECT * FROM inscripcion i
        INNER JOIN programa p ON p.id_programa=i.programa_matriculado
        INNER JOIN curso c ON c.id_programa_cursofk=p.id_programa
        INNER JOIN detalle_carga d ON d.id_detalle_carga_estfk=i.id_inscripcion
        LEFT JOIN notas n ON d.id_detalle_carga_estfk=n.id_nota_matriculacursofk
        WHERE n.id_nota_periodofk=:periodo AND n.id_nota_cursofk=:curso AND n.id_nota_docentefk=:docente AND (i.id_inscripcion NOT IN (SELECT id_nota_matriculacursofk FROM notas n))
       ORDER BY apellido_estudiante ASC";

        $parametros = array(
            ':periodo' => $periodo,
            ':curso' => $curso,
            ':docente' => $docente
        );
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }



    //cargar lista de estudiantes para el registro de toma de asistencia
    function listarEstudiantesAsistencia($periodo, $curso, $docente, $modulo)
    {
        $select = "SELECT 
        id_matricula_curso,   id_estudiante_matricula_detallefk,   nombre_estudiante,
        apellido_estudiante,   identificacion,   codigo_convenio,   descripcion_convenio,
        id_carga,id_cursofk,   id_periodo_cargafk,   id_curso_cargafk,   id_docente_cargafk,
        id_modulo_cargafk,   nombre_modulo,   id_inscripcion,   descripcion_convenio,
        estado_inscripcion,   estado_registro
        FROM matricula_curso ma
        INNER JOIN inscripcion          i   ON ma.id_estudiante_matricula_detallefk=i.id_inscripcion 
        INNER JOIN convenio             c   ON i.id_convenio_inscripcionfk=c.id_convenio
        INNER JOIN curso                cu  ON ma.id_cursofk=cu.id_curso
        INNER JOIN carga_academica      ca  ON cu.id_curso=ca.id_curso_cargafk
        INNER JOIN modulo               mo  ON ca.id_modulo_cargafk=mo.id_modulo 
        WHERE 
        id_periodo_cargafk=:periodo AND 
        id_curso_cargafk=:curso AND 
        id_docente_cargafk=:docente AND 
        id_modulo_cargafk=:modulo  
        ORDER BY id_estudiante_matricula_detallefk ASC";
        $parametros = array(
            ':periodo' => $periodo,
            ':curso' => $curso,
            ':docente' => $docente,
            ':modulo' => $modulo
        );

        $resultado = $this->table($select, $parametros);
        return $resultado;
    }

    //Buscar estudiantes en la tabla nota por el curso, id matricula, periodo y modulo
    function ValidarEstudiante($curso, $estudiante, $periodo)
    {
        $select = "SELECT 
        id_nota_cursofk,  id_nota_matriculacursofk,   id_nota_periodofk,  id_nota_modulofk,   id_nota_docentefk
        FROM notas
        WHERE 
        id_nota_cursofk=:curso AND 
        id_nota_matriculacursofk=:estudiante AND 
        id_nota_periodofk=:periodo";
        $parametros = array(
            ':curso' => $curso,
            ':estudiante' => $estudiante,
            ':periodo' => $periodo
        );
        $resultado = $this->row($select, $parametros);
        return $resultado;
    }




    //registrar estudiantes cargados en la tabla nota

    function GuardarEstudiantes($curso, $estudiante, $periodo, $docente)
    {

        $sql = "INSERT INTO notas
        (id_nota_cursofk, id_nota_matriculacursofk, id_nota_periodofk, id_nota_docentefk, registro_nota ) 
        VALUES 
        (:curso, :id_matricula, :periodo, :docente, :registro_nota)";
        $parametros = array(
            ':curso' => $curso,
            ':id_matricula' => $estudiante,
            ':periodo' => $periodo,
            ':docente' => $docente,
            ':registro_nota' => '1'
        );
        $resultado = $this->query($sql, $parametros);
        return $resultado;
    }

    //funcion guardar estudiante en la tabla de asistencia
    function GuardarEstudiantesAsistencia($curso, $estudiante, $periodo, $modulo, $docente, $fecha)
    {
        $sql = "INSERT INTO toma_asistencia
        (id_asistencia_cursofk, id_asistencia_matriculacursofk, id_asistencia_periodofk, id_asistencia_modulofk, id_asistencia_docentefk, id_fecha_asistenciafk) 
        VALUES 
        (:curso, :id_matricula, :periodo, :modulo, :docente, :fecha)";

        $parametros = array(
            ':curso' => $curso,
            ':id_matricula' => $estudiante,
            ':periodo' => $periodo,
            ':modulo' => $modulo,
            ':docente' => $docente,
            ':fecha' => $fecha
        );
        $resultado = $this->query($sql, $parametros);
        return $resultado;
    }


    //funcion para validar los estudiantes registrados en la tabla de asistencia
    function ValidarEstudianteAsistencia($curso, $estudiante, $periodo, $modulo, $fecha)
    {
        $select = "SELECT id_asistencia_cursofk,
                  id_asistencia_matriculacursofk,
                  id_asistencia_periodofk,
                  id_asistencia_modulofk,
                  id_asistencia_docentefk,
                  id_fecha_asistenciafk
                  FROM toma_asistencia
                  WHERE id_asistencia_cursofk=:curso AND id_asistencia_matriculacursofk=:estudiante AND id_asistencia_periodofk=:periodo AND id_asistencia_modulofk=:modulo AND id_fecha_asistenciafk=:fecha";
        $parametros = array(
            ':curso' => $curso,
            ':estudiante' => $estudiante,
            ':periodo' => $periodo,
            ':modulo' => $modulo,
            ':fecha' => $fecha
        );

        $resultado = $this->row($select, $parametros);
        return $resultado;
    }



    //funcion para guardar las notas de estudiantes
    function GuardarNotas($curso, $estudiante, $periodo, $docente,  $desempeno, $conocimiento, $producto, $definitiva, $modulo)
    {
        $sql = "UPDATE notas SET id_nota_cursofk=:curso,
                             id_nota_matriculacursofk=:id_matricula,
                             id_nota_periodofk =:periodo,
                             id_nota_docentefk=:docente,
                             desempeno=:desempeno,
                             conocimiento=:conocimiento,
                             producto=:producto,
                             definitiva=:definitiva,
                             registro_nota=:registro_nota

        WHERE id_nota_cursofk=:curso AND id_nota_matriculacursofk=:id_matricula AND id_nota_periodofk=:periodo AND id_modulonotafk=:modulo";
        $parametros = array(
            ':curso' => $curso,
            ':id_matricula' => $estudiante,
            ':periodo' => $periodo,
            ':docente' => $docente,
            ':desempeno' => $desempeno,
            ':conocimiento' => $conocimiento,
            ':producto' => $producto,
            ':registro_nota' => '2',
            ':definitiva' => $definitiva,
            ':modulo' => $modulo
        );
        $resultado = $this->query($sql, $parametros);
        return $resultado;
    }


    // funcion para listar las notas del estudiantes
    function listarNotas($periodo, $curso, $docente, $modulo)
    {
        $select = "SELECT * FROM notas n 
        INNER JOIN inscripcion i ON i.id_inscripcion=n.id_nota_matriculacursofk
        INNER JOIN convenio con ON con.id_convenio=i.id_convenio_inscripcionfk
        WHERE id_nota_cursofk=:curso AND id_nota_docentefk=:docente AND id_nota_periodofk=:periodo AND id_modulonotafk=:modulo 
        ORDER BY apellido_estudiante, apellido_dos_estudiante, nombre_estudiante, nombre_dos_estudiante";
        $parametros = array(
            ':periodo' => $periodo,
            ':curso' => $curso,
            ':docente' => $docente,
            ':modulo' => $modulo
        );

        $resultado = $this->table($select, $parametros);
        return $resultado;
    }

    function buscarCargaAcademica($curso)
    {
        $select = "SELECT id_curso,
        id_inscripcion,
        id_periodo_cursofk,
        id_docentefk,
        id_modulofk,
        codigo_curso,
        nombre_estudiante,
        nombre_dos_estudiante,
        apellido_estudiante,
        apellido_dos_estudiante,
        periodo,
        nombre_docente,
        apellido_docente,
        nombre_modulo,
        id_programa
         FROM detalle_carga d 
        INNER JOIN inscripcion i ON i.id_inscripcion=d.id_detalle_carga_estfk
        INNER JOIN curso c ON c.id_curso=d.id_detalle_cursofk
        INNER JOIN periodo p ON p.id_periodo=c.id_periodo_cursofk
        INNER JOIN docente doc ON doc.id_docente=c.id_docentefk
        INNER JOIN modulo mo ON mo.id_modulo=c.id_modulofk
        INNER JOIN programa ori ON ori.id_programa=c.id_programa_cursofk
        WHERE d.id_detalle_cursofk=:curso;";
        $parametros = array(
            ':curso' => $curso
        );
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }

    function preguntarExistenciaRegistroNota($id_inscripcion, $curso, $modulo)
    {
        $select = "SELECT
         id_nota, 
         id_nota_cursofk, 
         id_nota_matriculacursofk, 
         id_nota_periodofk, 
         id_nota_docentefk, 
         id_modulonotafk, 
         id_programafk_nota, 
         string_codigo_curso, 
         string_nombre_estudiante, 
         string_periodo, 
         string_nombre_docente, 
         string_modulo, 
         falla, 
         registro_nota, 
         desempeno, 
         conocimiento, 
         producto, 
         definitiva, 
         observacion
          FROM notas 
         WHERE id_nota_matriculacursofk=:id_inscripcion AND id_nota_cursofk=:curso AND id_modulonotafk=:modulo";
        $parametros = array(
            ':id_inscripcion' => $id_inscripcion,
            ':curso' => $curso,
            ':modulo' => $modulo,
        );
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }

    function insertarRegistro($id_curso, $id_inscripcion, $id_periodo, $id_docente, $modulo, $string_codigo_curso, $string_nombre_estudiante, $string_periodo, $string_nombre_docente, $string_modulo, $programa)
    {
        $select = "INSERT INTO notas (id_nota_cursofk,id_nota_matriculacursofk,id_nota_periodofk,id_nota_docentefk,falla,registro_nota,desempeno,conocimiento,producto,definitiva,observacion,id_modulonotafk,string_codigo_curso,string_nombre_estudiante,string_periodo,string_nombre_docente,string_modulo,id_programafk_nota) 
        VALUES (:id_nota_cursofk,:id_nota_matriculacursofk,:id_nota_periodofk,:id_nota_docentefk,:falla,:registro_nota,:desempeno,:conocimiento,:producto,:definitiva,:observacion,:id_modulofk,:string_codigo_curso,:string_nombre_estudiante,:string_periodo,:string_nombre_docente,:string_modulo,:programa);";
        $parametros = array(
            ':id_nota_cursofk' => $id_curso,
            ':id_nota_matriculacursofk' => $id_inscripcion,
            ':id_nota_periodofk' => $id_periodo,
            ':id_nota_docentefk' => $id_docente,
            ':falla' => NULL,
            ':registro_nota' => '1',
            ':id_modulofk' => $modulo,
            ':desempeno' => '0.00',
            ':conocimiento' => '0.00',
            ':producto' => '0.00',
            ':definitiva' => '0.00',
            ':observacion' => NULL,
            ':string_codigo_curso' => $string_codigo_curso,
            ':string_nombre_estudiante' => $string_nombre_estudiante,
            ':string_periodo' => $string_periodo,
            ':string_nombre_docente' => $string_nombre_docente,
            ':string_modulo' => $string_modulo,
            ':programa' => $programa
        );
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }
    //funcion para la carga del encabezado de la informacion para la toma de asistencia
    function CargarEncabezadoAsistencia($docentes, $periodos, $cursos)
    {
        $select = "SELECT 
        c.codigo_curso,
        c.id_modulofk, 
        s.nombre_sede,
        p.nombre_programa,
        po.periodo,
        po.fechainicio,
        po.fechafin,
        h.nombre_horario,
        h.dia_horario,
        d.nombre_docente,
        d.apellido_docente
        FROM curso c
        INNER JOIN sede     s  ON c.id_sede_cursofk=s.id_sede
        INNER JOIN programa p  ON c.id_programa_cursofk=p.id_programa
        INNER JOIN horario  h  ON c.id_horario_cursofk=h.id_horario  
        INNER JOIN docente  d  ON c.id_docentefk=d.id_docente 
        INNER JOIN periodo  po ON c.id_periodo_cursofk=po.id_periodo
        INNER JOIN modulo   mo ON c.id_modulofk=mo.id_modulo
        WHERE c.id_docentefk=:docente AND c.id_periodo_cursofk=:periodo AND c.id_curso=:curso";
        $parametros = array(
            ':docente' => $docentes,
            ':periodo' => $periodos,
            ':curso' => $cursos
        );
        $resultado = $this->row($select, $parametros);
        return $resultado;
    }

    function consultarCampoModulo($curso) {
        $select = "SELECT id_modulofk FROM curso 
        WHERE id_curso=:id";
        $parametros = array(
            ':id' => $curso
        );
        $resultado = $this->row($select, $parametros);
        return $resultado;
    }

    function consultarmodulo($id) {
        $select = "SELECT 
        nombre_modulo, id_modulo  
        FROM modulo 
        WHERE id_modulo=:id";
        $parametros = array(
            ':id' => $id
        );
        $resultado = $this->row($select, $parametros);
        return $resultado;
    }

    function cargarFechas($docentes, $periodos, $cursos, $modulos)
    {
        $select = "SELECT 
        c.codigo_curso,
        s.nombre_sede,
        p.nombre_programa,
        po.periodo,
        po.fechainicio,
        po.fechafin,
        h.nombre_horario,
        h.dia_horario,
        d.nombre_docente,
        d.apellido_docente,
        mo.nombre_modulo
        FROM curso c
        INNER JOIN sede     s  ON c.id_sede_cursofk=s.id_sede
        INNER JOIN programa p  ON c.id_programa_cursofk=p.id_programa
        INNER JOIN horario  h  ON c.id_horario_cursofk=h.id_horario  
        INNER JOIN docente  d  ON c.id_docentefk=d.id_docente 
        INNER JOIN periodo  po ON c.id_periodo_cursofk=po.id_periodo
        INNER JOIN modulo   mo ON c.id_modulofk=mo.id_modulo
        WHERE c.id_docentefk=:docente AND c.id_periodo_cursofk=:periodo AND c.id_curso=:curso AND c.id_modulofk=:modulo";
        $parametros = array(
            ':docente' => $docentes,
            ':periodo' => $periodos,
            ':curso' => $cursos,
            ':modulo' => $modulos
        );
        $resultado = $this->row($select, $parametros);
        return $resultado;
    }

    //funcion para listas las asistencias registradas
    function verificarAsistencia($periodo, $curso, $docente, $fecha)
    {/// falta agregar id_programa y nombre_programa
        $select = "SELECT 
        i.id_inscripcion AS id_inscripcion,
        i.identificacion AS identificacion,
        i.nombre_estudiante AS nombre_estudiante,
        i.nombre_dos_estudiante AS nombre_dos_estudiante,
        i.apellido_estudiante AS apellido_estudiante,
        i.apellido_dos_estudiante AS apellido_dos_estudiante,
        c.codigo_curso AS codigo_curso,
        c.id_curso AS id_curso,
        s.nombre_sede AS nombre_sede,
        p.id_programa AS id_programa,
        p.nombre_programa AS nombre_programa,
        po.periodo AS periodo,
        po.id_periodo AS id_periodo,
        po.fechainicio AS fechainicio,
        po.fechafin AS fechafin,
        h.nombre_horario AS nombre_horario,
        h.dia_horario AS dia_horario,
        d.id_docente AS id_docente,
        d.nombre_docente AS nombre_docente,
        d.apellido_docente AS apellido_docente,
        mo.id_modulo AS id_modulo,
        mo.nombre_modulo AS nombre_modulo
        FROM curso c
        INNER JOIN sede     s  ON c.id_sede_cursofk=s.id_sede
        INNER JOIN programa p  ON c.id_programa_cursofk=p.id_programa
        INNER JOIN horario  h  ON c.id_horario_cursofk=h.id_horario  
        INNER JOIN docente  d  ON c.id_docentefk=d.id_docente 
        INNER JOIN periodo  po ON c.id_periodo_cursofk=po.id_periodo
        INNER JOIN modulo   mo ON c.id_modulofk=mo.id_modulo
        INNER JOIN detalle_carga dc ON dc.id_detalle_cursofk=c.id_curso
        INNER JOIN inscripcion i ON i.id_inscripcion=dc.id_detalle_carga_estfk
        WHERE 
        i.id_inscripcion NOT IN (SELECT id_matriculacursofk  FROM asistencia WHERE fecha_asistencia=:fecha) AND 
        c.id_periodo_cursofk=:periodo AND 
        c.id_curso=:curso AND 
        c.id_docentefk=:docente 
        ORDER BY i.apellido_estudiante ASC";

        $jygsad = array(
            ':periodo' => $periodo,
            ':curso' => $curso,
            ':docente' => $docente,
            ':fecha' => $fecha
        );

        $resultado = $this->table($select, $jygsad);
        return $resultado;
    }

    

    function listarAsistencias($periodo, $curso, $docente, $modulo, $fecha_asistencia)
    {
        $select = "SELECT 
        i.id_inscripcion AS id_inscripcion,
        i.identificacion AS identificacion,
        i.nombre_estudiante AS nombre_estudiante,
        i.nombre_dos_estudiante AS nombre_dos_estudiante,
        i.apellido_estudiante AS apellido_estudiante,
        i.apellido_dos_estudiante AS apellido_dos_estudiante,
        c.codigo_curso AS codigo_curso,
        c.id_curso AS id_curso,
        s.nombre_sede AS nombre_sede,
        p.nombre_programa AS nombre_programa,
        po.periodo AS periodo,
        po.id_periodo AS id_periodo,
        po.fechainicio AS fechainicio,
        po.fechafin AS fechafin,
        h.nombre_horario AS nombre_horario,
        h.dia_horario AS dia_horario,
        d.id_docente AS id_docente,
        d.nombre_docente AS nombre_docente,
        d.apellido_docente AS apellido_docente,
        mo.id_modulo AS id_modulo,
        mo.nombre_modulo AS nombre_modulo,
        a.fecha_asistencia AS fecha_asistencia,
        a.comentarios_asistencia AS observacion_asistencia,
        a.concepto_asistencia AS concepto_asistencia, 
        a.id_asistencia_modulo AS id_asistencia, 
        co.abreviatura_colegio AS abreviatura_colegio  
        FROM curso c
        INNER JOIN sede     s  ON c.id_sede_cursofk=s.id_sede
        INNER JOIN programa p  ON c.id_programa_cursofk=p.id_programa
        INNER JOIN horario  h  ON c.id_horario_cursofk=h.id_horario  
        INNER JOIN docente  d  ON c.id_docentefk=d.id_docente 
        INNER JOIN periodo  po ON c.id_periodo_cursofk=po.id_periodo
        INNER JOIN modulo   mo ON c.id_modulofk=mo.id_modulo
        INNER JOIN detalle_carga dc ON dc.id_detalle_cursofk=c.id_curso
        INNER JOIN inscripcion i ON i.id_inscripcion=dc.id_detalle_carga_estfk
        INNER JOIN colegio co ON co.id_colegio=i.id_colegiofk
        INNER JOIN asistencia a ON a.id_matriculacursofk=i.id_inscripcion
        WHERE 
        c.id_periodo_cursofk=:periodo AND 
        c.id_curso=:curso AND 
        c.id_docentefk=:docente AND 
        c.id_modulofk=:modulo AND 
        a.fecha_asistencia=:fecha
        ORDER BY i.apellido_estudiante ASC";

        $jygsad = array(
            ':periodo' => $periodo,
            ':curso' => $curso,
            ':docente' => $docente,
            ':modulo' => $modulo,
            ':fecha' => $fecha_asistencia
        );

        $resultado = $this->table($select, $jygsad);
        return $resultado;
    }

    function listarAsistenciasTOTAL($periodo, $curso, $docente)
    {
        $select = "SELECT 
        i.id_inscripcion AS id_inscripcion,
        i.identificacion AS identificacion,
        UPPER(i.nombre_estudiante) AS nombre_estudiante,
        UPPER(i.nombre_dos_estudiante) AS nombre_dos_estudiante,
        UPPER(i.apellido_estudiante) AS apellido_estudiante,
        UPPER(i.apellido_dos_estudiante) AS apellido_dos_estudiante,
        c.codigo_curso AS codigo_curso,
        c.id_curso AS id_curso,
        s.nombre_sede AS nombre_sede,
        p.nombre_programa AS nombre_programa,
        po.periodo AS periodo,
        po.id_periodo AS id_periodo,
        po.fechainicio AS fechainicio,
        po.fechafin AS fechafin,
        h.nombre_horario AS nombre_horario,
        h.dia_horario AS dia_horario,
        d.id_docente AS id_docente,
        d.nombre_docente AS nombre_docente,
        d.apellido_docente AS apellido_docente,
        mo.id_modulo AS id_modulo,
        mo.nombre_modulo AS nombre_modulo,
        a.fecha_asistencia AS fecha_asistencia,
        a.comentarios_asistencia AS observacion_asistencia,
        a.concepto_asistencia AS concepto_asistencia, 
        a.id_asistencia_modulo AS id_asistencia, 
        UPPER(co.abreviatura_colegio) AS abreviatura_colegio 
        FROM curso c
        INNER JOIN sede     s  ON c.id_sede_cursofk=s.id_sede
        INNER JOIN programa p  ON c.id_programa_cursofk=p.id_programa
        INNER JOIN horario  h  ON c.id_horario_cursofk=h.id_horario  
        INNER JOIN docente  d  ON c.id_docentefk=d.id_docente 
        INNER JOIN periodo  po ON c.id_periodo_cursofk=po.id_periodo
        INNER JOIN modulo   mo ON c.id_modulofk=mo.id_modulo
        INNER JOIN detalle_carga dc ON dc.id_detalle_cursofk=c.id_curso
        INNER JOIN inscripcion i ON i.id_inscripcion=dc.id_detalle_carga_estfk
        INNER JOIN colegio co ON co.id_colegio=i.id_colegiofk
        INNER JOIN asistencia a ON a.id_matriculacursofk=i.id_inscripcion
        WHERE 
        c.id_periodo_cursofk=:periodo AND 
        c.id_curso=:curso AND 
        c.id_docentefk=:docente 
        GROUP BY i.id_inscripcion
        ORDER BY i.apellido_estudiante ASC";

        $jygsad = array(
            ':periodo' => $periodo,
            ':curso' => $curso,
            ':docente' => $docente
        );

        $resultado = $this->table($select, $jygsad);
        return $resultado;
    }

    function inasistencias($estudiante, $periodo)
    {
        $select = "SELECT COUNT(*) AS cantidad
        FROM  asistencia a 
        WHERE  a.id_matriculacursofk=:estudiante AND a.concepto_asistencia=2 AND a.id_periodo_asistenciafk=:periodo";

        $jygsad = array(
            ':estudiante' => $estudiante,
            ':periodo' => $periodo
        );

        $resultado = $this->row($select, $jygsad);
        return $resultado;
    }

    function asistencias($estudiante, $periodo)
    {
        $select = "SELECT COUNT(*) AS cantidad
        FROM  asistencia a 
        WHERE  a.id_matriculacursofk=:estudiante AND a.concepto_asistencia=1 AND a.id_periodo_asistenciafk=:periodo";

        $jygsad = array(
            ':estudiante' => $estudiante,
            ':periodo' => $periodo
        );

        $resultado = $this->row($select, $jygsad);
        return $resultado;
    }

    function verificarDuplicidadAsistencia($periodo, $curso, $docente, $modulo, $fecha_asistencia, $id_estudiante)
    {
        $select = "SELECT 
        i.identificacion,
        i.nombre_estudiante,
        i.nombre_dos_estudiante,
        i.apellido_estudiante,
        i.apellido_dos_estudiante,
        c.codigo_curso,
        s.nombre_sede,
        p.nombre_programa,
        po.periodo,
        po.fechainicio,
        po.fechafin,
        h.nombre_horario,
        h.dia_horario,
        d.nombre_docente,
        d.apellido_docente,
        mo.nombre_modulo
        FROM curso c
        INNER JOIN sede     s  ON c.id_sede_cursofk=s.id_sede
        INNER JOIN programa p  ON c.id_programa_cursofk=p.id_programa
        INNER JOIN horario  h  ON c.id_horario_cursofk=h.id_horario  
        INNER JOIN docente  d  ON c.id_docentefk=d.id_docente 
        INNER JOIN periodo  po ON c.id_periodo_cursofk=po.id_periodo
        INNER JOIN modulo   mo ON c.id_modulofk=mo.id_modulo
        INNER JOIN detalle_carga dc ON dc.id_detalle_cursofk=c.id_curso
        INNER JOIN inscripcion i ON i.id_inscripcion=dc.id_detalle_carga_estfk
        INNER JOIN asistencia asis ON asis.id_curso_asistenciafk=c.id_curso
       WHERE c.id_periodo_cursofk=:periodo AND c.id_curso=:curso AND c.id_docentefk=:docente AND c.id_modulofk=:modulo AND asis.fecha_asistencia=:asistencia AND i.id_inscripcion=:id_estudiante
       ORDER BY i.apellido_estudiante ASC";

        $parametros = array(
            ':periodo' => $periodo,
            ':curso' => $curso,
            ':docente' => $docente,
            ':modulo' => $modulo,
            ':asistencia' => $fecha_asistencia,
            ':id_estudiante' => $id_estudiante
        );

        $resultado = $this->table($select, $parametros);
        return $resultado;
    }

    function encontrarAsistenciaEstudiante($estudiante_id, $dia)
    {
        $select = "SELECT id_asistencia_modulo, string_nombre_estudiante, id_matriculacursofk, fecha_asistencia, concepto_asistencia, comentarios_asistencia, seguimiento FROM asistencia WHERE id_matriculacursofk=:id_estudiante AND fecha_asistencia=:dia";
        $parametros = array(
            ':id_estudiante' => $estudiante_id,
            ':dia' => $dia
        );
        $resultado = $this->row($select, $parametros);
        return $resultado;
    }

    function listarPorCursoGeneral($curso)
    {
        $select = "SELECT 
        UPPER(i.apellido_estudiante) AS apellido_uno,
        UPPER(i.apellido_dos_estudiante) AS apellido_dos,
        UPPER(i.nombre_estudiante) AS nombre_uno,
        UPPER(i.nombre_dos_estudiante) AS nombre_dos,
        i.identificacion AS identificacion,
        i.id_inscripcion,
        i.celular_estudiante AS celular_estudiante,
        UPPER(i.nombre_acudiente) AS nombre_acudiente,
        i.celular_acudiente AS celular_acudiente,
        mo.nombre_modulo AS nombre_modulo,
        ho.nombre_horario AS nombre_horario,
        UPPER(cole.abreviatura_colegio) AS nombre_institucion,
        p.nombre_programa,
        CONCAT(doc.nombre_docente,' ',doc.apellido_docente) AS nombre_docente,
        UPPER(CONCAT(c.codigo_curso,p.codigo_programa)) AS nombre_curso,
        per.periodo AS nombre_periodo,
        per.id_periodo AS id_periodo,
        per.fechafin AS fecha_fin, 
        per.fechainicio AS fecha_inicio
        FROM detalle_carga d
        INNER JOIN inscripcion i ON i.id_inscripcion=d.id_detalle_carga_estfk
        INNER JOIN curso c ON c.id_curso=d.id_detalle_cursofk
        INNER JOIN docente doc ON doc.id_docente=c.id_docentefk
        INNER JOIN programa p ON p.id_programa=c.id_programa_cursofk
        INNER JOIN colegio cole ON cole.id_colegio=i.id_colegiofk
        INNER JOIN periodo per ON per.id_periodo=c.id_periodo_cursofk
        INNER JOIN modulo mo ON mo.id_modulo=c.id_modulofk
        INNER JOIN horario ho ON ho.id_horario=c.id_horario_cursofk
        WHERE c.id_curso=:curso
        ORDER BY i.apellido_estudiante ASC, i.apellido_dos_estudiante ASC, i.nombre_estudiante ASC, i.nombre_dos_estudiante ASC";
        $parametros = array(
            ':curso' => $curso
        );
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }

    function informacionPeriodoPorIdCurso($curso)
    {
        $select = "SELECT
        c.id_curso,
        mo.id_modulo,
        doc.id_docente,
        per.periodo AS nombre_periodo,
        per.id_periodo AS id_periodo,
        per.fechafin AS fecha_fin, 
        per.fechainicio AS fecha_inicio,
        ho.dia_horario
        FROM curso c 
        INNER JOIN docente doc ON doc.id_docente=c.id_docentefk
        INNER JOIN programa p ON p.id_programa=c.id_programa_cursofk
        INNER JOIN periodo per ON per.id_periodo=c.id_periodo_cursofk
        INNER JOIN modulo mo ON mo.id_modulo=c.id_modulofk
        INNER JOIN horario ho ON ho.id_horario=c.id_horario_cursofk
        WHERE c.id_curso=:curso
        LIMIT 1";
        $parametros = array(
            ':curso' => $curso
        );
        $resultado = $this->row($select, $parametros);
        return $resultado;
    }

    function agregarRegistroAsistencia(
        $fecha_asistencia,
        $curso,
        $periodo,
        $docente,
        $modulo,
        $id_estudiante,
        $strig_estudiante,
        $strig_curso,
        $strig_periodo,
        $strig_docente,
        $strig_modulo,
        $id_programa,
        $nombre_programa
    ) {
        $select = "INSERT INTO asistencia(
            fecha_asistencia, 
            id_curso_asistenciafk, 
            id_matriculacursofk, 
            id_periodo_asistenciafk, 
            id_docente_asistenciafk, 
            id_modulo_asistenciafk, 
            string_codigo_curso, 
            string_nombre_estudiante, 
            string_periodo, 
            string_nombre_docente, 
            string_modulo,
            comentarios_asistencia,
            id_programafk_asistencia,
            string_programa,
            seguimiento
        ) VALUES (:asistencia,:curso,:id_estudiante,:periodo,:docente,:modulo,:codigo_curso,:nombre_estudiante,:string_periodo,:nombre_docente,:string_modulo,:comentarios_asistencia,:id_programa,:string_programa,'')";

        $parametros = array(
            ':periodo' => $periodo,
            ':curso' => $curso,
            ':docente' => $docente,
            ':modulo' => $modulo,
            ':asistencia' => $fecha_asistencia,
            ':id_estudiante' => $id_estudiante,
            ':codigo_curso' => $strig_curso,
            ':nombre_estudiante' => $strig_estudiante,
            ':string_periodo' => $strig_periodo,
            ':nombre_docente' => $strig_docente,
            ':string_modulo' => $strig_modulo,
            ':id_programa' => $id_programa,
            ':string_programa' => $nombre_programa,
            ':comentarios_asistencia' => 'Ningún comentario',
        );
        $resultado = $this->query($select, $parametros);
        return $resultado;
    }



    //funcion buscar carga academica, periodo, curso, docente,modulo
    function BuscarCarga($periodo, $curso, $docente, $modulo)
    {
        $select = "SELECT id_curso_cargafk,
                  id_modulo_cargafk,
                  id_docente_cargafk, 
                  id_periodo_cargafk
           FROM carga_academica
           WHERE id_periodo_cargafk=:periodo AND id_curso_cargafk=:curso AND id_docente_cargafk=:docente AND id_modulo_cargafk=:modulo";
        $parametros = array(
            ':periodo' => $periodo,
            ':curso' => $curso,
            ':docente' => $docente,
            ':modulo' => $modulo
        );

        $resultado = $this->row($select, $parametros);
        return $resultado;
    }

    //funcion para contar la cantidad de registro de la tabla notas
    function ContadorRegistro($curso, $periodo, $modulo)
    {
        $select = "SELECT COUNT(*) AS cantidad FROM notas 
            WHERE id_nota_periodofk=:periodo AND id_nota_cursofk=:curso AND id_modulonotafk=:modulo";
        $parametros = array(
            ':periodo' => $periodo,
            ':curso' => $curso,
            ':modulo' => $modulo
        );
        $resultado = $this->row($select, $parametros);
        return $resultado;
    }


    //funcion para contar la cantidad de registro de la tabla asistencia
    function ContadorRegistroAsistencia($periodo, $curso, $docente, $modulo, $asistencia)
    {
        $select = "SELECT COUNT(*) AS cantidad
            FROM toma_asistencia 
            WHERE id_asistencia_periodofk=:periodo AND id_asistencia_cursofk=:curso AND id_asistencia_docentefk=:docente AND id_asistencia_modulofk=:modulo AND id_fecha_asistenciafk=:asistencia";
        $parametros = array(
            ':periodo' => $periodo,
            ':curso' => $curso,
            ':docente' => $docente,
            ':modulo' => $modulo,
            ':asistencia' => $asistencia
        );
        $resultado = $this->row($select, $parametros);
        return $resultado;
    }
    //funcion para la carga de fechas de asistencias del curso
    function CargarFechasAsistencia($curso, $periodo, $docente, $modulo)
    {
        $select = "SELECT id_asistencia_modulo as cod,
                  id_carga_asistenciafk,
                  id_curso_asistenciafk,
                  id_periodo_asistenciafk,
                  id_docente_asistenciafk,
                  id_modulo_asistenciafk,
                  fecha_asistencia as nombre
                  FROM asistencia
                  WHERE id_curso_asistenciafk=:curso AND id_periodo_asistenciafk=:periodo AND id_docente_asistenciafk=:docente AND id_modulo_asistenciafk=:modulo
                  ORDER BY fecha_asistencia ";

        $parametros = array(
            ':curso' => $curso,
            ':periodo' => $periodo,
            ':docente' => $docente,
            ':modulo' => $modulo
        );
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }

    //fin funcion para el registro de la asistencia diaria
    function UpdateAsistencia($idasistencia, $concepto)
    {
        $sql = "UPDATE toma_asistencia SET concepto_asistencia=:concepto WHERE id_asistencia=:id_asistencia";
        $parametros = array(
            ':concepto' => $concepto,
            ':id_asistencia' => $idasistencia
        );
        $resultado = $this->query($sql, $parametros);
        return $resultado;
    }


    //fin funcion para el registro de la asistencia diaria
    function RegistrarAsistencia($idinscripcion, $periodo, $curso, $docente, $modulo, $concepto)
    {
        $sql = "UPDATE toma_asistencia SET concepto_asistencia=:concepto WHERE id_asistencia_matriculacursofk=:idinscripcion AND id_asistencia_periodofk=:periodo AND id_asistencia_modulofk=:modulo AND id_asistencia_docentefk=:docente AND id_asistencia_cursofk=:curso";
        $parametros = array(
            ':concepto' => $concepto,
            ':idinscripcion' => $idinscripcion,
            ':periodo' => $periodo,
            ':curso' => $curso,
            ':modulo' => $modulo,
            ':docente' => $docente
        );
        $resultado = $this->query($sql, $parametros);
        return $resultado;
    }


    //fin funcion guardar asistencia cuando el campo concpeto_asistencia viene null
    function GuardarAsistencia($idasistencia, $concepto)
    {
        $sql = "UPDATE asistencia SET concepto_asistencia=:concepto WHERE id_asistencia_modulo=:id_asistencia";
        $parametros = array(
            ':concepto' => $concepto,
            ':id_asistencia' => $idasistencia
        );
        $resultado = $this->query($sql, $parametros);
        return $resultado;
    }


    //funcion para la actualización de la observacion
    function UpdateObservacion($Rasistencia, $Robservacion)
    {
        $sql = "UPDATE asistencia SET comentarios_asistencia=:observacion WHERE id_asistencia_modulo=:asistencia";
        $parametros = array(
            ':asistencia' => $Rasistencia,
            ':observacion' => $Robservacion
        );
        $resultado = $this->query($sql, $parametros);
        return $resultado;
    }
    //funcion para el resumen de asistencias e inasistencias
    function ResumenAsistencia($curso, $periodo)
    {
        $sql = "SELECT id_asistencia,
                  id_asistencia_cursofk,
                  id_fecha_asistenciafk,
                  id_asistencia_periodofk,
                  periodo,
                  fecha_asistencia,
                  concepto_asistencia,
                  COUNT(concepto_asistencia) AS asistio
                  FROM toma_asistencia ta 
                  INNER JOIN asistencia a   ON ta.id_fecha_asistenciafk=a.id_asistencia_modulo
                  INNER JOIN periodo    p   ON ta.id_asistencia_periodofk=p.id_periodo
                  WHERE id_asistencia_cursofk=:curso AND id_asistencia_periodofk=:periodo AND  concepto_asistencia='1' 
                  GROUP BY id_asistencia_periodofk,id_fecha_asistenciafk";
        $parametros = array(
            ':curso' => $curso,
            ':periodo' => $periodo
        );
        $resultado = $this->table($sql, $parametros);
        return $resultado;
    }
    //funcion para el resumen del registro de las notas
    function ResumenNotas($docente, $modulo, $periodo, $curso)
    {
        $sql = "SELECT id_nota_cursofk,
                codigo_curso,
                id_nota_matriculacursofk,
                id_nota_periodofk,
                id_nota_modulofk,
                nombre_modulo,
                id_nota_docentefk,
                definitiva
                FROM notas n 
                INNER JOIN modulo m ON n.id_nota_modulofk=m.id_modulo
                INNER JOIN curso  c ON n.id_nota_cursofk=c.id_curso 
                WHERE id_nota_docentefk=:docente AND id_nota_modulofk=:modulo AND id_nota_periodofk=:periodo AND id_nota_cursofk=:curso";
        $parametros = array(
            ':docente' => $docente,
            ':modulo' => $modulo,
            ':periodo' => $periodo,
            ':curso' => $curso
        );
        $resultado = $this->table($sql, $parametros);
        return $resultado;
    }

    //funcion para crear la consulta de la adenda del docente en sesion
    function Myadenda($docente)
    {
        $select = "SELECT id_docente_mdfk,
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
        $params = array(':docente' => $docente);
        $res = $this->table($select, $params);
        return $res;
    }
}
