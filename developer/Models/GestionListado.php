<?php
require_once('../Config/PDOconn.php');
class  GestionListado extends db
{
    function listarPeriodosPorPrograma($programa) {
        $select = "SELECT per.id_periodo AS cod, UPPER(per.periodo) AS nombre FROM detalle_carga dc
        INNER JOIN curso c ON c.id_curso=dc.id_detalle_cursofk
        INNER JOIN programa pro ON pro.id_programa=c.id_programa_cursofk 
        INNER JOIN periodo per ON per.id_periodo=c.id_periodo_cursofk 
        WHERE pro.id_programa=:programa
        GROUP BY per.periodo";
        $parametros = array(
            ':programa' => $programa,
        );
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }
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
        $resultado = $this->row($select, $parametros);
        return $resultado;
    }

    function listarNotasPorPrograma($periodo, $programa)
    {
        $select = "SELECT * FROM notas n 
        INNER JOIN inscripcion i ON i.id_inscripcion=n.id_nota_matriculacursofk
        INNER JOIN convenio con ON con.id_convenio=i.id_convenio_inscripcionfk
        WHERE id_nota_periodofk=:periodo AND id_programafk_nota=:programa
        ORDER BY apellido_estudiante, apellido_dos_estudiante, nombre_estudiante, nombre_dos_estudiante";
        $parametros = array(
            ':periodo' => $periodo,
            ':programa' => $programa
        );

        $resultado = $this->table($select, $parametros);
        return $resultado;
    }
    public function CargarDocentes()
    {
        $select = "SELECT doc.id_docente as cod, CONCAT(TRIM(doc.apellido_docente),' ',TRIM(doc.nombre_docente)) as nombre
                   FROM docente doc
                   INNER JOIN curso c ON c.id_docentefk=doc.id_docente
                   INNER JOIN detalle_carga dc ON dc.id_detalle_cursofk=c.id_curso
                   WHERE doc.estado_docente = 'on' GROUP BY doc.id_docente ORDER BY CONCAT(TRIM(doc.apellido_docente),' ',TRIM(doc.nombre_docente)) ASC";
        $resultado = $this->table($select);
        return $resultado;
    }
    function EstudianteSinCurso($colegio)
    {
        $select = "SELECT * FROM inscripcion i
        INNER JOIN tipo_identidad t ON t.id_tipo=i.tipo_identificacionfk
        INNER JOIN ciudad c ON c.id_ciudad=i.ciudad_estudiantefk
        INNER JOIN colegio co ON co.id_colegio=i.id_colegiofk
        INNER JOIN eps e ON e.id_eps=i.id_epsfk
        INNER JOIN sede s ON s.id_sede=i.id_sede_inscripcionfk
        INNER JOIN convenio con ON con.id_convenio=i.id_convenio_inscripcionfk
        INNER JOIN periodo p ON p.id_periodo=i.id_periodo_inscripcionfk
        WHERE co.id_colegio=:colegio AND 
        id_inscripcion NOT IN(SELECT id_detalle_carga_estfk FROM detalle_carga);";
        $ihgfa = array(":colegio" => $colegio);
        $resultado = $this->table($select, $ihgfa);
        return $resultado;
    }
    function CargarTodosCursosAMD()
    {
        $select = "SELECT CONCAT(c.codigo_curso,p.codigo_programa) AS cod, CONCAT(c.codigo_curso,p.codigo_programa) AS nombre FROM curso c
        INNER JOIN programa p ON p.id_programa=c.id_programa_cursofk
        GROUP BY codigo_curso, p.codigo_programa
        ORDER BY codigo_curso;";
        $respuesta = $this->table($select);
        return $respuesta;
    }

    function CargarTodosPeriodosCursosAMD($curso)
    {
        $select = "SELECT id_curso AS cod,UPPER(CONCAT(per.periodo,' (',nombre_docente,' ',apellido_docente,')')) AS nombre FROM curso c 
        INNER JOIN periodo per ON per.id_periodo=c.id_periodo_cursofk
        INNER JOIN programa p ON p.id_programa=c.id_programa_cursofk
        INNER JOIN docente d ON d.id_docente=c.id_docentefk
        WHERE CONCAT(c.codigo_curso,p.codigo_programa)=:codigo_curso";
        $parametros = array(
            ":codigo_curso" => $curso
        );
        $respuesta = $this->table($select, $parametros);
        return $respuesta;
    }

    function guardarSeguimiento($id_seguimiento, $comentario)
    {
        $update = "UPDATE asistencia SET seguimiento=:comentario WHERE id_asistencia_modulo=:id_seguimiento";
        $parametros = array(
            ":id_seguimiento" => $id_seguimiento,
            ":comentario" => $comentario
        );
        $respuesta = $this->query($update, $parametros);
        return $respuesta;
    }
    function verificarAsistencia($periodo, $curso, $docente, $modulo, $fecha)
    { /// falta agregar id_programa y nombre_programa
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
        c.id_docentefk=:docente AND 
        c.id_modulofk=:modulo
        ORDER BY i.apellido_estudiante ASC";

        $jygsad = array(
            ':periodo' => $periodo,
            ':curso' => $curso,
            ':docente' => $docente,
            ':fecha' => $fecha,
            ':modulo' => $modulo
        );

        $resultado = $this->table($select, $jygsad);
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
    function encontrarAsistenciaEstudiante($estudiante_id, $dia)
    {
        $select = "SELECT id_asistencia_modulo, id_matriculacursofk, fecha_asistencia, concepto_asistencia, comentarios_asistencia, seguimiento FROM asistencia WHERE id_matriculacursofk=:id_estudiante AND fecha_asistencia=:dia";
        $parametros = array(
            ':id_estudiante' => $estudiante_id,
            ':dia' => $dia
        );
        $resultado = $this->row($select, $parametros);
        return $resultado;
    }

    function informacionPeriodoPorIdCurso($curso)
    {
        $select = "SELECT
        c.id_curso,
        mo.id_modulo,
        doc.id_docente,
        UPPER(CONCAT(doc.nombre_docente,' ',doc.apellido_docente)) AS docente,
        per.periodo AS nombre_periodo,
        per.id_periodo AS id_periodo,
        per.fechafin AS fecha_fin, 
        per.fechainicio AS fecha_inicio,
        ho.dia_horario,
        ho.nombre_horario,
        se.nombre_sede
        FROM curso c 
        INNER JOIN docente doc ON doc.id_docente=c.id_docentefk
        INNER JOIN programa p ON p.id_programa=c.id_programa_cursofk
        INNER JOIN periodo per ON per.id_periodo=c.id_periodo_cursofk
        INNER JOIN modulo mo ON mo.id_modulo=c.id_modulofk
        INNER JOIN horario ho ON ho.id_horario=c.id_horario_cursofk
        INNER JOIN sede se ON se.id_sede=c.id_sede_cursofk
        WHERE c.id_curso=:curso
        LIMIT 1";
        $parametros = array(
            ':curso' => $curso
        );
        $resultado = $this->row($select, $parametros);
        return $resultado;
    }

    function guardarCelular($id_inscripcion, $celular)
    {
        $update = "UPDATE inscripcion SET celular_estudiante=:celular WHERE id_inscripcion=:id_inscripcion";
        $parametros = array(
            ':id_inscripcion' => $id_inscripcion,
            ':celular' => $celular
        );
        $respuesta = $this->query($update, $parametros);
        return $respuesta;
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
    function listarPorColegioGeneral($colegio, $periodo)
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
        per.fechafin AS fecha_fin, 
        per.fechainicio AS fecha_inicio,
        c.id_curso 
        FROM detalle_carga d
        INNER JOIN inscripcion i ON i.id_inscripcion=d.id_detalle_carga_estfk
        INNER JOIN curso c ON c.id_curso=d.id_detalle_cursofk
        INNER JOIN docente doc ON doc.id_docente=c.id_docentefk
        INNER JOIN programa p ON p.id_programa=c.id_programa_cursofk
        INNER JOIN colegio cole ON cole.id_colegio=i.id_colegiofk
        INNER JOIN periodo per ON per.id_periodo=c.id_periodo_cursofk
        INNER JOIN modulo mo ON mo.id_modulo=c.id_modulofk
        INNER JOIN horario ho ON ho.id_horario=c.id_horario_cursofk
        WHERE c.id_periodo_cursofk=:periodo AND i.id_colegiofk=:colegio
        ORDER BY i.apellido_estudiante ASC, i.apellido_dos_estudiante ASC, i.nombre_estudiante ASC, i.nombre_dos_estudiante ASC";
        $parametros = array(
            ':colegio' => $colegio,
            ':periodo' => $periodo
        );
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }

    function listarPorColegioGeneralVariosPeriodos($colegio, $periodo)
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
        per.fechafin AS fecha_fin, 
        per.fechainicio AS fecha_inicio,
        c.id_curso 
        FROM detalle_carga d
        INNER JOIN inscripcion i ON i.id_inscripcion=d.id_detalle_carga_estfk
        INNER JOIN curso c ON c.id_curso=d.id_detalle_cursofk
        INNER JOIN docente doc ON doc.id_docente=c.id_docentefk
        INNER JOIN programa p ON p.id_programa=c.id_programa_cursofk
        INNER JOIN colegio cole ON cole.id_colegio=i.id_colegiofk
        INNER JOIN periodo per ON per.id_periodo=c.id_periodo_cursofk
        INNER JOIN modulo mo ON mo.id_modulo=c.id_modulofk
        INNER JOIN horario ho ON ho.id_horario=c.id_horario_cursofk
        WHERE i.id_colegiofk=:colegio AND c.id_periodo_cursofk=:periodo  
        ORDER BY i.apellido_estudiante ASC, i.apellido_dos_estudiante ASC, i.nombre_estudiante ASC, i.nombre_dos_estudiante ASC";
        $parametros = array(
            ':colegio' => $colegio,
            ':periodo' => $periodo
        );
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }

    function listarPorProgramaPeriodo($programa, $periodo)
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
        WHERE c.id_periodo_cursofk=:periodo AND p.id_programa=:programa
        ORDER BY i.apellido_estudiante ASC, i.apellido_dos_estudiante ASC, i.nombre_estudiante ASC, i.nombre_dos_estudiante ASC";
        $parametros = array(
            ':programa' => $programa,
            ':periodo' => $periodo
        );
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }

    function listarPeriodosProgramas($programa)
    {
        $select = "SELECT 
        per.id_periodo AS cod,
        per.periodo AS nombre
        FROM periodo per
        INNER JOIN asistencia a  ON a.id_periodo_asistenciafk=per.id_periodo
        INNER JOIN curso c  ON c.id_curso=a.id_curso_asistenciafk
        WHERE c.id_programa_cursofk=:programa
        GROUP BY per.id_periodo";
        $parametros = array(
            ':programa' => $programa
        );
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }

    function listarPeriodosColegio($colegio)
    {
        $select = "SELECT 
        per.id_periodo AS cod,
        per.periodo AS nombre
        FROM periodo per
        INNER JOIN asistencia a  ON a.id_periodo_asistenciafk=per.id_periodo
        INNER JOIN curso c  ON c.id_curso=a.id_curso_asistenciafk
        INNER JOIN inscripcion i  ON i.id_inscripcion=a.id_matriculacursofk
        WHERE i.id_colegiofk=:colegio
        GROUP BY per.id_periodo";
        $parametros = array(
            ':colegio' => $colegio
        );
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }

    function cargarProgramas()
    {
        $select = "SELECT 
        p.id_programa AS cod,
        p.nombre_programa AS nombre
        FROM programa p
        INNER JOIN curso c  ON c.id_programa_cursofk=p.id_programa
        INNER JOIN asistencia a  ON a.id_curso_asistenciafk=c.id_curso
        GROUP BY p.id_programa";

        $resultado = $this->table($select);
        return $resultado;
    }
    //funcion para la carga academica de los docentes
    function listarCursos($programa, $periodo)
    {
        $select = "SELECT c.id_curso AS cod, CONCAT(c.codigo_curso,'', p.codigo_programa) AS nombre FROM curso c
        INNER JOIN detalle_carga de ON de.id_detalle_cursofk=c.id_curso
        INNER JOIN programa p ON p.id_programa=c.id_programa_cursofk
        INNER JOIN periodo per ON per.id_periodo=c.id_periodo_cursofk
        WHERE p.id_programa=:programa AND per.id_periodo=:periodo
        GROUP BY c.id_curso";
        $parametros = array(
            ':programa' => $programa,
            ':periodo' => $periodo
        );
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }

    function listarEstudiantes($periodo, $programa, $curso)
    {
        $select = "SELECT 
        UPPER(i.apellido_estudiante) AS apellido_uno,
        UPPER(i.apellido_dos_estudiante) AS apellido_dos,
        UPPER(i.nombre_estudiante) AS nombre_uno,
        UPPER(i.nombre_dos_estudiante) AS nombre_dos, 
        i.identificacion AS identificacion,
        UPPER(cole.abreviatura_colegio) AS nombre_institucion,
        p.nombre_programa,
        CONCAT(doc.nombre_docente,' ',doc.apellido_docente) AS nombre_docente,
        UPPER(CONCAT(c.codigo_curso,p.codigo_programa)) AS nombre_curso,
        per.periodo AS nombre_periodo,
        per.fechafin AS fecha_fin, 
        per.fechainicio AS fecha_inicio
        FROM detalle_carga d
        INNER JOIN inscripcion i ON i.id_inscripcion=d.id_detalle_carga_estfk
        INNER JOIN curso c ON c.id_curso=d.id_detalle_cursofk
        INNER JOIN docente doc ON doc.id_docente=c.id_docentefk
        INNER JOIN programa p ON p.id_programa=c.id_programa_cursofk
        INNER JOIN colegio cole ON cole.id_colegio=i.id_colegiofk
        INNER JOIN periodo per ON per.id_periodo=c.id_periodo_cursofk
        WHERE c.id_curso=:curso AND c.id_periodo_cursofk=:periodo AND p.id_programa=:programa
        ORDER BY i.apellido_estudiante ASC, i.apellido_dos_estudiante ASC, i.nombre_estudiante ASC, i.nombre_dos_estudiante ASC";
        $parametros = array(
            ':periodo' => $periodo,
            ':programa' => $programa,
            ':curso' => $curso
        );
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }

    function listarProgramas($periodo)
    {
        $select = "SELECT
        p.id_programa AS cod, 
        p.nombre_programa AS nombre 
        FROM detalle_carga d
        INNER JOIN curso c ON c.id_curso=d.id_detalle_cursofk
        INNER JOIN programa p ON p.id_programa=c.id_programa_cursofk
        WHERE c.id_periodo_cursofk=:periodo
        GROUP BY p.id_programa";
        $parametros = array(
            ':periodo' => $periodo
        );
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }
}
