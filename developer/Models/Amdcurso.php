<?php
require_once('../Config/PDOconn.php');
class Amdcurso extends db
{

    function RealizarCopiaDelEstudiante($id_inscripcion, $id_curso)
    {
        $select = "INSERT INTO detalle_carga(id_detalle_carga_estfk,id_detalle_cursofk) VALUES (:id_estudiante,:id_curso_origen)";
        $parametros = array(
            ':id_estudiante' => $id_inscripcion,
            ':id_curso_origen' => $id_curso
        );
        $resultado = $this->query($select, $parametros);
        return $resultado;
    }
    /// FUNCIONES EN USO ///
    function buscarAsignacionDetalleCarga($id_inscripcion, $id_curso)
    {
        $select = "SELECT * from detalle_carga WHERE id_detalle_carga_estfk=:id_estudiante AND id_detalle_cursofk=:id_curso_origen";
        $parametros = array(
            ':id_estudiante' => $id_inscripcion,
            ':id_curso_origen' => $id_curso
        );
        $resultado = $this->row($select, $parametros);
        return $resultado;
    }
    function listarGruposCarga($id_inscripcion)
    {
        $select = "SELECT 
        c.codigo_curso AS cod,
        UPPER(CONCAT(c.codigo_curso,pr.codigo_programa)) AS nombre, 
        UPPER(CONCAT(c.codigo_curso,pr.codigo_programa)) AS curso, 
        UPPER(pr.nombre_programa) AS nombre_programa, 
        c.codigo_curso AS codigo_curso 
        from detalle_carga dc 
        INNER JOIN curso c ON c.id_curso=dc.id_detalle_cursofk
        INNER JOIN programa pr ON pr.id_programa=c.id_programa_cursofk
        #INNER JOIN asistencia asis ON asis.id_matriculacursofk=dc.id_detalle_carga_estfk
        WHERE dc.id_detalle_carga_estfk=:id_estudiante 
        GROUP BY codigo_curso
        ORDER BY dc.id_detalle DESC";
        $parametros = array(
            ':id_estudiante' => $id_inscripcion
        );
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }
    function verModulos($modulo)
    {
        $select = "SELECT UPPER(nombre_modulo) AS nombre_modulo FROM modulo WHERE id_modulo=:modulo";
        $parametros = array(
            ':modulo' => $modulo
        );
        $resultado = $this->row($select, $parametros);
        return $resultado;
    }
    function verPeriodosAsignados($id_inscripcion, $curso)
    {
        $select = "SELECT 
        p.periodo AS nombre_periodo, 
        c.id_curso AS id_curso, 
        id_modulofk AS modulos,
        UPPER(CONCAT(c.codigo_curso,pr.codigo_programa)) AS curso, 
        UPPER(CONCAT(TRIM(doc.apellido_docente),' ',TRIM(doc.nombre_docente))) AS nombre_docente, 
        UPPER(CONCAT(TRIM(sed.nombre_sede),'/',TRIM(h.nombre_horario),'/',TRIM(h.dia_horario))) AS horario 
        from detalle_carga dc 
        INNER JOIN curso c ON c.id_curso=dc.id_detalle_cursofk
        INNER JOIN periodo p ON p.id_periodo=c.id_periodo_cursofk
        INNER JOIN docente doc ON doc.id_docente=c.id_docentefk
        INNER JOIN horario h ON h.id_horario=c.id_horario_cursofk
        INNER JOIN sede sed ON sed.id_sede=c.id_sede_cursofk
        INNER JOIN programa pr ON pr.id_programa=c.id_programa_cursofk
        WHERE dc.id_detalle_carga_estfk=:id_estudiante AND c.codigo_curso=:curso
        ORDER BY p.periodo";
        $parametros = array(
            ':id_estudiante' => $id_inscripcion,
            ':curso' => $curso
        );
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }

    function listarTodosLosEstudiantesEnCurso()
    {
        $select = "SELECT 
        i.id_inscripcion AS id_inscripcion,
        UPPER(i.apellido_estudiante) AS apellido_uno,
        UPPER(i.apellido_dos_estudiante) AS apellido_dos,
        UPPER(i.nombre_estudiante) AS nombre_uno,
        UPPER(i.nombre_dos_estudiante) AS nombre_dos, 
        i.identificacion AS identificacion,
        UPPER(cole.abreviatura_colegio) AS nombre_institucion,
        p.nombre_programa,
        CONCAT(sed.nombre_sede,'/',h.nombre_horario,'/',h.dia_horario) AS horario_curso,
        CONCAT(doc.nombre_docente,' ',doc.apellido_docente) AS nombre_docente,
        UPPER(CONCAT(c.codigo_curso,p.codigo_programa)) AS nombre_curso,
        per.periodo AS nombre_periodo,
        per.fechafin AS fecha_fin, 
        c.id_curso,
        i.programa_matriculado, 
        per.fechainicio AS fecha_inicio
        FROM detalle_carga d
        INNER JOIN inscripcion i ON i.id_inscripcion=d.id_detalle_carga_estfk
        INNER JOIN curso c ON c.id_curso=d.id_detalle_cursofk
        INNER JOIN docente doc ON doc.id_docente=c.id_docentefk
        INNER JOIN programa p ON p.id_programa=c.id_programa_cursofk
        INNER JOIN colegio cole ON cole.id_colegio=i.id_colegiofk
        INNER JOIN periodo per ON per.id_periodo=c.id_periodo_cursofk
        INNER JOIN sede sed ON sed.id_sede=c.id_sede_cursofk
        INNER JOIN horario h ON h.id_horario=c.id_horario_cursofk
        GROUP BY i.id_inscripcion
        ORDER BY i.apellido_estudiante ASC, i.apellido_dos_estudiante ASC, i.nombre_estudiante ASC, i.nombre_dos_estudiante ASC
        #LIMIT 3";
        $resultado = $this->table($select);
        return $resultado;
    }

    public function cambiarDeGrupo($id_inscripcion, $id_curso_origen, $id_curso_destino)
    {
        $select = "UPDATE detalle_carga SET id_detalle_cursofk=:id_curso_destino WHERE id_detalle_carga_estfk=:id_estudiante AND id_detalle_cursofk=:id_curso_origen";
        $parametros = array(
            ':id_estudiante' => $id_inscripcion,
            ':id_curso_origen' => $id_curso_origen,
            ':id_curso_destino' => $id_curso_destino
        );
        $resultado = $this->query($select, $parametros);
        return $resultado;
    }

    public function sacarDelGrupo($id_estudiante, $id_curso)
    {
        $select = "DELETE FROM detalle_carga WHERE id_detalle_carga_estfk=:id_estudiante AND id_detalle_cursofk=:id_curso";
        $parametros = array(
            ':id_estudiante' => $id_estudiante,
            ':id_curso' => $id_curso
        );
        $resultado = $this->query($select, $parametros);
        return $resultado;
    }
    function ListarEstudiantesGrupo($curso)
    {
        $select = "SELECT 
        i.id_inscripcion,
        p.id_programa,
        UPPER(i.apellido_estudiante) AS apellido_uno,
        UPPER(i.apellido_dos_estudiante) AS apellido_dos,
        UPPER(i.nombre_estudiante) AS nombre_uno,
        UPPER(i.nombre_dos_estudiante) AS nombre_dos, 
        i.identificacion AS identificacion,
        UPPER(cole.abreviatura_colegio) AS nombre_institucion,
        UPPER(cole.abreviatura_colegio) AS abreviatura_colegio,
        p.nombre_programa,
        c.id_curso AS id_curso, 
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
        WHERE c.id_curso=:curso
        ORDER BY i.apellido_estudiante ASC, i.apellido_dos_estudiante ASC, i.nombre_estudiante ASC, i.nombre_dos_estudiante ASC";
        $parametros = array(
            ':curso' => $curso
        );
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }
    public function CargarTodosCursos()
    {
        $select = "SELECT id_curso AS cod, CONCAT(c.codigo_curso,pro.codigo_programa,'        (',COUNT(*),')') AS nombre 
        FROM curso c 
        INNER JOIN periodo p ON c.id_periodo_cursofk=p.id_periodo
        INNER JOIN sede     s ON c.id_sede_cursofk=s.id_sede
        INNER JOIN programa  pro ON pro.id_programa=c.id_programa_cursofk
        INNER JOIN detalle_carga  dc ON dc.id_detalle_cursofk=c.id_curso
        GROUP BY id_curso
        ORDER BY id_programa_cursofk";
        $resultado = $this->table($select);
        return $resultado;
    }

    public function CargarTodosCursosAMD()
    {
        $select = "SELECT id_curso AS cod, CONCAT(c.codigo_curso,pro.codigo_programa,' (',p.periodo,')') AS nombre 
        FROM curso c 
        INNER JOIN periodo p ON c.id_periodo_cursofk=p.id_periodo
        INNER JOIN sede     s ON c.id_sede_cursofk=s.id_sede
        INNER JOIN programa  pro ON pro.id_programa=c.id_programa_cursofk
        #INNER JOIN detalle_carga  dc ON dc.id_detalle_cursofk=c.id_curso
        GROUP BY id_curso
        ORDER BY id_programa_cursofk";
        $resultado = $this->table($select);
        return $resultado;
    }

    public function cambiarPrograma($id_inscripcion, $id_programa)
    {
        $select = "UPDATE inscripcion SET programa_matriculado=:programa WHERE id_inscripcion=:id_inscripcion";
        $parametros = array(
            ':programa' => $id_programa,
            ':id_inscripcion' => $id_inscripcion
        );
        $resultado = $this->query($select, $parametros);
        return $resultado;
    }

    function realizarAsignacionDeCursoAlEstudianteSinCurso($id_inscripcion, $id_curso)
    {
        $update = "INSERT INTO detalle_carga (id_detalle_carga_estfk,id_detalle_cursofk) VALUES (:id_inscripcion,:id_curso)";
        $parametros = array(
            ':id_inscripcion' => $id_inscripcion,
            ':id_curso' => $id_curso
        );
        $resultado = $this->query($update, $parametros);
        return $resultado;
    }

    function listarCursosPorPrograma($programa)
    {
        /* $select = "SELECT c.id_curso AS cod, CONCAT(c.codigo_curso,p.codigo_programa,'(',pe.periodo,')') AS nombre FROM curso c
        INNER JOIN programa p ON p.id_programa=c.id_programa_cursofk
        INNER JOIN periodo pe ON pe.id_periodo=c.id_periodo_cursofk
        WHERE estado_curso='on' AND id_programa_cursofk=:id GROUP BY c.id_curso"; */
        $select = "SELECT TRIM(c.codigo_curso) AS cod, CONCAT(c.codigo_curso,p.codigo_programa) AS nombre FROM curso c
        INNER JOIN programa p ON p.id_programa=c.id_programa_cursofk
        INNER JOIN periodo pe ON pe.id_periodo=c.id_periodo_cursofk
        WHERE estado_curso='on' AND id_programa_cursofk=:id GROUP BY c.codigo_curso";
        $params = array(":id" => $programa);
        $resultado = $this->table($select, $params);
        return $resultado;
    }

    function buscarPeriodosCurso($codigo_curso)
    {
        $select = "SELECT 
        id_curso, 
        pe.periodo AS nombre_periodo, 
        pe.id_periodo AS id_periodo, 
        c.codigo_curso AS codigo_curso,
        se.nombre_sede,
        UPPER(CONCAT(TRIM(doc.nombre_docente),' ',TRIM(doc.apellido_docente))) AS nombre_docente 
        FROM curso c
        INNER JOIN programa p ON p.id_programa=c.id_programa_cursofk
        INNER JOIN periodo pe ON pe.id_periodo=c.id_periodo_cursofk
        INNER JOIN sede se ON se.id_sede=c.id_sede_cursofk
        INNER JOIN docente doc ON doc.id_docente=c.id_docentefk
        WHERE estado_curso='on' AND c.codigo_curso=:id";
        $params = array(":id" => $codigo_curso);
        $resultado = $this->table($select, $params);
        return $resultado;
    }
    /// FUNCIONES EN USO ///













    //funcion para cargar todos los horarios
    public function CargarHorario($Rsede, $Rprograma)
    {
        $select = "SELECT DISTINCTROW id_sede_cursofk,
                                id_programa_cursofk,
                                id_horario_cursofk as cod,
                                CONCAT(nombre_horario,' ', '(',dia_horario,')') AS nombre,
                                estado_curso
       FROM curso c
       INNER JOIN horario h ON c.id_horario_cursofk=h.id_horario
       WHERE  id_sede_cursofk=:id_sede_cursofk AND id_programa_cursofk=:id_programa_cursofk  AND estado_curso='on'";
        $parametros = array(
            ':id_sede_cursofk' => $Rsede,
            ':id_programa_cursofk' => $Rprograma
        );
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }
    //fin funcion


    //funcion para cargar los horarios de la oferta academica en la admiistracion de cursos
    public function CargarHorarioCurso($Rsede, $Rprograma)
    {
        $select = "SELECT sede_ofertafk,
                  programa_ofertafk, 
                  horario_ofertafk AS cod,
                  CONCAT(nombre_horario,' ',dia_horario) AS nombre,              
                  estado_oferta
      FROM ofertaprograma  op
          INNER JOIN sede     s ON op.sede_ofertafk=s.id_sede
          INNER JOIN programa p ON op.programa_ofertafk=p.id_programa  
          INNER JOIN horario  h ON op.horario_ofertafk=h.id_horario
          WHERE  sede_ofertafk=:sede_ofertafk AND programa_ofertafk=:programa_ofertafk  AND estado_oferta='on' 
          GROUP BY horario_ofertafk  ORDER BY nombre_horario DESC";
        $parametros = array(
            ':sede_ofertafk' => $Rsede,
            ':programa_ofertafk' => $Rprograma
        );
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }
    //fin funcion


    //funcion para cargar los planes de estudios de los cursos seleccionados 
    public function CargarPensum($Rsede, $Rprograma)
    {
        $select = "SELECT id_pensum,
                    id_pensum_modulofk,
                    id_modulo as cod,
                    nombre_modulo,
                    id_pensum_sedefk,
                    nombre_sede,
                    id_pensum_programafk,
                    nombre_programa,
                    id_pensum_versionfk,
                    nombre_version,
                    tipo_modulo,
                    int_horas_pensum
                    FROM pensum p 
                    INNER JOIN modulo   m ON p.id_pensum_modulofk=m.id_modulo
                    INNER JOIN sede     s ON p.id_pensum_sedefk=s.id_sede
                    INNER JOIN programa pr ON p.id_pensum_programafk=pr.id_programa
                    INNER JOIN version_pensum vp ON p.id_pensum_versionfk=vp.id_version    
                    WHERE  id_pensum_programafk=:programa AND  id_pensum_sedefk=:sede 
                    ORDER BY id_modulo";
        $parametros = array(
            ':programa' => $Rprograma,
            ':sede' =>  $Rsede
        );
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }
    //fin funcion

    //funcion cargar los modulos por programar para el curso selecciando y la version del periodo
    public function CargarModulosVistos($Rprograma, $Rsede, $Rcurso, $Rperiodoinicio)
    {
        $select = "SELECT id_pensum,
                id_pensum_modulofk,
                nombre_modulo,
                id_pensum_versionfk,
                nombre_version,
                int_horas_pensum,
                id_pensum_programafk,
                id_pensum_sedefk 
                FROM pensum p 
                INNER JOIN version_pensum v ON p.id_pensum_versionfk=v.id_version 
                INNER JOIN modulo         m ON p.id_pensum_modulofk=m.id_modulo
                WHERE id_pensum_programafk=:programa AND id_pensum_sedefk=:sede AND id_pensum_modulofk
                 IN (SELECT id_modulo_cargafk  FROM carga_academica ca 
                INNER JOIN periodo p ON p.id_periodo=ca.id_periodo_iniciofk
                INNER JOIN curso   c ON ca.id_curso_cargafk=c.id_curso
                WHERE id_periodo_iniciofk=:periodo AND id_curso_cargafk=:curso                 
                ORDER BY m.nombre_modulo ASC)";
        $parametros = array(
            ':programa' => $Rprograma,
            ':sede' => $Rsede,
            ':periodo' => $Rperiodoinicio,
            ':curso' => $Rcurso
        );

        $resultado = $this->table($select, $parametros);
        return $resultado;
    }

    //funcion cargar modulos no vistor por periodos de inicio 

    public function CargarModulosPorProgramar($Rprograma, $Rsede)
    {
        $select = "SELECT id_pensum,
                    id_pensum_modulofk,
                    nombre_modulo,
                    tipo_modulo,
                    id_pensum_versionfk,
                    nombre_version,
                    int_horas_pensum,
                    id_pensum_programafk,
                    id_pensum_sedefk 
                    FROM pensum p 
                    INNER JOIN version_pensum v ON p.id_pensum_versionfk=v.id_version 
                    INNER JOIN modulo         m ON p.id_pensum_modulofk=m.id_modulo
                    WHERE id_pensum_programafk=:programa AND id_pensum_sedefk=:sede                   
                    ORDER BY id_pensum_modulofk ASC";
        $parametros = array(
            ':programa' => $Rprograma,
            ':sede' => $Rsede
        );
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }

    //funcion para la carga de pensum de otros programas

    public function PensumOtrosProgramas($Rprograma)
    {
        $select = "SELECT id_pensum_modulofk,
                    id_pensum_programafk,
                    id_pensum_sedefk,
                    nombre_modulo
                    FROM pensum p 
                    INNER JOIN modulo m ON p.id_pensum_modulofk=m.id_modulo
                    WHERE id_pensum_programafk=:programa
                    ORDER BY id_pensum_modulofk ASC";
        $parametros = array(':programa' => $Rprograma);
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }



    //funcion cargar los modulos programados 
    public function CargarModulosProgramados($Rcurso)
    {
        $select = "SELECT id_carga,
                         id_curso_cargafk,
                         codigo_curso,
                         id_sede_cursofk,
                         nombre_sede,
                         id_programa_cursofk,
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
                         id_periodo_iniciofk,
                         fechainicio,
                         fechafin,
                         id_ambiente_cargafk,
                         nombre_ambiente,
                         infra_nombre_tipo_area,
                         link_whatsaap_curso,
                         fecha_carga,
                         creado_por,
                         estado_carga,
                         borrado_logico                         
                         
               FROM carga_academica ca 
               INNER JOIN curso                 c   ON ca.id_curso_cargafk=c.id_curso
               INNER JOIN sede                  s   ON c.id_sede_cursofk=s.id_sede
               INNER JOIN modulo                m   ON ca.id_modulo_cargafk=m.id_modulo
               INNER JOIN horario               h   ON c.id_horario_cursofk=h.id_horario
               INNER JOIN docente               d   ON ca.id_docente_cargafk=d.id_docente
               INNER JOIN periodo               p   ON ca.id_periodo_cargafk=p.id_periodo
                INNER JOIN ambiente             a   ON ca.id_ambiente_cargafk=a.id_ambiente
               INNER JOIN infra_tipo_area       ta  ON a.id_tipofk=ta.infra_id_tipo_area 
               WHERE id_curso_cargafk=:id_curso_cargafk AND borrado_logico='on' ORDER BY id_modulo_cargafk";
        $parametros = array(':id_curso_cargafk' => $Rcurso);
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }
    //fin funcion    

    //funcion para cargar los estudiantes matriculados relaccionados al curso que se encuentra abierto
    public function CargarEstudiantesRelacionados($Rcurso)
    {
        $select = "SELECT id_matricula_curso,
                                id_estudiante_matricula_detallefk,
                                id_cursofk,
                                fecha_matricula_curso,
                                id_inscripcion,
                                identificacion,
                                nombre_estudiante,
                                apellido_estudiante,
                                email_estudiante,
                                id_convenio_inscripcionfk,
                                descripcion_convenio,
                                id_periodo_inscripcionfk,
                                codigo_curso,
                                periodo,
                                id_sede_inscripcionfk,
                                nombre_sede,
                                id_horario_inscripcionfk,
                                nombre_horario,
                                dia_horario,                
                                nombre_sede,
                                id_programa_inscripcionfk,
                                nombre_programa,
                                modulo_cruzado,
                                organizado_curso,
                                matricula_activa,
                                modulo_adicional
      FROM  matricula_curso mc 
            INNER JOIN inscripcion i     ON mc.id_estudiante_matricula_detallefk=i.id_inscripcion
            INNER JOIN convenio    c     ON i.id_convenio_inscripcionfk=c.id_convenio
            INNER JOIN periodo     p     ON i.id_periodo_inscripcionfk=p.id_periodo  
            INNER JOIN curso       cc    ON mc.id_cursofk=cc.id_curso 
            INNER JOIN sede        s     ON i.id_sede_inscripcionfk=s.id_sede
            INNER JOIN horario     h     ON i.id_horario_inscripcionfk=h.id_horario
            INNER JOIN programa    po    ON i.id_programa_inscripcionfk=po.id_programa            
            WHERE matricula_activa='2' AND organizado_curso='2' AND modulo_cruzado='1' AND id_cursofk=:id_cursofk  ORDER BY id_estudiante_matricula_detallefk ASC";
        $parametros = array(':id_cursofk' => $Rcurso);
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }


    //funcion para la carga de estudiantes por cursos funcion para los cursos ofertados
    public function CargarEstudiantesPorCurso($Rcurso)
    {
        $select = "SELECT id_matricula_curso,
                    id_estudiante_matricula_detallefk,
                    id_cursofk,
                    fecha_matricula_curso,
                    id_inscripcion,
                    identificacion,
                    nombre_estudiante,
                    apellido_estudiante,
                    email_estudiante,
                    id_convenio_inscripcionfk,
                    descripcion_convenio,
                    id_periodo_inscripcionfk,
                    codigo_curso,
                    periodo,
                    id_sede_inscripcionfk,
                    nombre_sede,
                    id_horario_inscripcionfk,
                    nombre_horario,
                    dia_horario,                
                    nombre_sede,
                    id_programa_inscripcionfk,
                    nombre_programa,
                    modulo_cruzado,
                    organizado_curso,
                    matricula_activa
FROM  matricula_curso mc 
INNER JOIN inscripcion i     ON mc.id_estudiante_matricula_detallefk=i.id_inscripcion
INNER JOIN convenio    c     ON i.id_convenio_inscripcionfk=c.id_convenio
INNER JOIN periodo     p     ON i.id_periodo_inscripcionfk=p.id_periodo  
INNER JOIN curso       cc    ON mc.id_cursofk=cc.id_curso 
INNER JOIN sede        s     ON i.id_sede_inscripcionfk=s.id_sede
INNER JOIN horario     h     ON i.id_horario_inscripcionfk=h.id_horario
INNER JOIN programa    po    ON i.id_programa_inscripcionfk=po.id_programa            
WHERE matricula_activa='1' AND organizado_curso='1' AND modulo_cruzado='1' AND id_cursofk=:id_cursofk  
ORDER BY id_estudiante_matricula_detallefk ASC";
        $parametros = array(':id_cursofk' => $Rcurso);
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }

    //funcion para la consulta de estudiantes por cursos
    //funcion para la carga de estudiantes por cursos funcion para los cursos ofertados
    public function ConsultarEstudiantesPorCurso($Rcurso)
    {
        $select = "SELECT id_matricula_curso,
        id_estudiante_matricula_detallefk,
        id_cursofk,
        fecha_matricula_curso,
        id_inscripcion,
        identificacion,
        nombre_estudiante,
        apellido_estudiante,
        email_estudiante,
        id_convenio_inscripcionfk,
        descripcion_convenio,
        id_periodo_inscripcionfk,
        codigo_curso,
        periodo,
        id_sede_inscripcionfk,
        nombre_sede,
        id_horario,
        nombre_horario,
        dia_horario,                
        nombre_sede,
        id_programa_inscripcionfk,
        nombre_programa,
        modulo_cruzado,
        organizado_curso,
        matricula_activa,
        modulo_adicional
        FROM  matricula_curso mc 
        INNER JOIN inscripcion i     ON mc.id_estudiante_matricula_detallefk=i.id_inscripcion
        INNER JOIN convenio    c     ON i.id_convenio_inscripcionfk=c.id_convenio
        INNER JOIN periodo     p     ON i.id_periodo_inscripcionfk=p.id_periodo  
        INNER JOIN curso       cc    ON mc.id_cursofk=cc.id_curso 
        INNER JOIN sede        s     ON i.id_sede_inscripcionfk=s.id_sede
        INNER JOIN horario     h     ON cc.id_horario_cursofk=h.id_horario
        INNER JOIN programa    po    ON i.id_programa_inscripcionfk=po.id_programa            
        WHERE matricula_activa='2' AND organizado_curso='2'  AND id_cursofk=:id_cursofk  
        ORDER BY id_estudiante_matricula_detallefk ASC";
        $parametros = array(':id_cursofk' => $Rcurso);
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }

    function buscarProgramaMatriculado($id)
    {
        $select = "SELECT nombre_programa, codigo_programa FROM programa
        WHERE id_programa=$id";
        $resultado = $this->row($select);
        return $resultado;
    }

    //funcion para cargar los estudiantes matriculados relaccionados al curso
    public function EstudianteSinCurso()
    {
        $select = "SELECT * FROM inscripcion i
        INNER JOIN tipo_identidad t ON t.id_tipo=i.tipo_identificacionfk
        INNER JOIN ciudad c ON c.id_ciudad=i.ciudad_estudiantefk
        INNER JOIN colegio co ON co.id_colegio=i.id_colegiofk
        INNER JOIN eps e ON e.id_eps=i.id_epsfk
        INNER JOIN sede s ON s.id_sede=i.id_sede_inscripcionfk
        INNER JOIN convenio con ON con.id_convenio=i.id_convenio_inscripcionfk
        INNER JOIN periodo p ON p.id_periodo=i.id_periodo_inscripcionfk
        WHERE #p.id_periodo<>17 AND 
        id_inscripcion NOT IN(SELECT id_detalle_carga_estfk FROM detalle_carga);";
        $resultado = $this->table($select);
        return $resultado;
    }

    //funcion para cargar los estudiantes activo para agregar al curso

    public function ListarEstudianteCursoNuevos($Rcurso)
    {
        $select = "SELECT id_matricula_curso,
                    id_estudiante_matricula_detallefk,
                    id_cursofk,
                    fecha_matricula_curso,
                    id_inscripcion,
                    identificacion,
                    nombre_estudiante,
                    apellido_estudiante,
                    email_estudiante,
                    id_convenio_inscripcionfk,
                    descripcion_convenio,
                    id_periodo_inscripcionfk,
                    codigo_curso,
                    periodo,
                    id_sede_inscripcionfk,
                    nombre_sede,
                    id_horario_inscripcionfk,
                    nombre_horario,
                    fecha_registra_matricula,
                    dia_horario,                
                    id_programa_inscripcionfk,
                    nombre_programa,
                    modulo_cruzado,
                    organizado_curso,
                    matricula_activa

FROM  matricula_curso mc 
INNER JOIN matricula   m     ON mc.id_matricula_curso=m.id_matricula
INNER JOIN inscripcion i     ON mc.id_estudiante_matricula_detallefk=i.id_inscripcion
INNER JOIN convenio    c     ON i.id_convenio_inscripcionfk=c.id_convenio
INNER JOIN periodo     p     ON i.id_periodo_inscripcionfk=p.id_periodo  
INNER JOIN curso       cc    ON mc.id_cursofk=cc.id_curso 
INNER JOIN sede        s     ON i.id_sede_inscripcionfk=s.id_sede
INNER JOIN horario     h     ON i.id_horario_inscripcionfk=h.id_horario
INNER JOIN programa    po    ON i.id_programa_inscripcionfk=po.id_programa
WHERE matricula_activa=:valor   AND id_cursofk=:curso 
 ORDER BY id_estudiante_matricula_detallefk ASC";
        $parametros = array(
            ':curso' => $Rcurso,
            'valor' => '2'
        );
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }


    //funcion para cargar los estudiantes matriculados del curso a mover
    public function ListarBuscarEstudiantesMover($Rcurso)
    {
        $select = "SELECT id_matricula_curso,
                    id_estudiante_matricula_detallefk,
                    id_cursofk,
                    fecha_matricula_curso,
                    id_inscripcion,
                    identificacion,
                    nombre_estudiante,
                    apellido_estudiante,
                    email_estudiante,
                    id_convenio_inscripcionfk,
                    descripcion_convenio,
                    id_periodo_inscripcionfk,
                    codigo_curso,
                    periodo,
                    id_sede_inscripcionfk,
                    nombre_sede,
                    id_horario_inscripcionfk,
                    nombre_horario,
                    dia_horario,                
                    nombre_sede,
                    id_programa_inscripcionfk,
                    nombre_programa,
                    modulo_cruzado,
                    organizado_curso
FROM  matricula_curso mc 
INNER JOIN matricula   m     ON mc.id_matricula_curso=m.id_matricula
INNER JOIN inscripcion i     ON mc.id_estudiante_matricula_detallefk=i.id_inscripcion
INNER JOIN convenio    c     ON i.id_convenio_inscripcionfk=c.id_convenio
INNER JOIN periodo     p     ON i.id_periodo_inscripcionfk=p.id_periodo  
INNER JOIN curso       cc    ON mc.id_cursofk=cc.id_curso 
INNER JOIN sede        s     ON i.id_sede_inscripcionfk=s.id_sede
INNER JOIN horario     h     ON i.id_horario_inscripcionfk=h.id_horario
INNER JOIN programa    po    ON i.id_programa_inscripcionfk=po.id_programa
WHERE organizado_curso='2' AND modulo_cruzado='1' AND id_cursofk=:id_cursofk  ORDER BY id_estudiante_matricula_detallefk ASC";
        $parametros = array(':id_cursofk' => $Rcurso);
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }




    //funcion para cargar los estudiantes matriculados del curso a mover
    public function ListarEstudianteCursoMover($Rcurso)
    {
        $select = "SELECT id_matricula_curso,
                    id_estudiante_matricula_detallefk,
                    id_cursofk,
                    fecha_matricula_curso,
                    id_inscripcion,
                    identificacion,
                    nombre_estudiante,
                    apellido_estudiante,
                    email_estudiante,
                    id_convenio_inscripcionfk,
                    descripcion_convenio,
                    id_periodo_inscripcionfk,
                    codigo_curso,
                    periodo,
                    id_sede_inscripcionfk,
                    nombre_sede,
                    id_horario_inscripcionfk,
                    nombre_horario,
                    dia_horario,                
                    nombre_sede,
                    id_programa_inscripcionfk,
                    nombre_programa,
                    modulo_cruzado,
                    organizado_curso
FROM  matricula_curso mc 
INNER JOIN matricula   m     ON mc.id_matricula_curso=m.id_matricula
INNER JOIN inscripcion i     ON mc.id_estudiante_matricula_detallefk=i.id_inscripcion
INNER JOIN convenio    c     ON i.id_convenio_inscripcionfk=c.id_convenio
INNER JOIN periodo     p     ON i.id_periodo_inscripcionfk=p.id_periodo  
INNER JOIN curso       cc    ON mc.id_cursofk=cc.id_curso 
INNER JOIN sede        s     ON i.id_sede_inscripcionfk=s.id_sede
INNER JOIN horario     h     ON i.id_horario_inscripcionfk=h.id_horario
INNER JOIN programa    po    ON i.id_programa_inscripcionfk=po.id_programa

WHERE organizado_curso='2' AND modulo_cruzado='1' AND id_cursofk=:id_cursofk  ORDER BY id_estudiante_matricula_detallefk ASC";
        $parametros = array(':id_cursofk' => $Rcurso);
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }
    //listar estudiantes mover curso////

    //funcion para cargar los estudiantes matriculados del curso a mover
    public function ListarEstudiantesMoverCurso($Rcurso)
    {
        $select = "SELECT id_matricula_curso,
                    id_estudiante_matricula_detallefk,
                    id_cursofk,
                    fecha_matricula_curso,
                    id_inscripcion,
                    identificacion,
                    nombre_estudiante,
                    apellido_estudiante,
                    email_estudiante,
                    id_convenio_inscripcionfk,
                    descripcion_convenio,
                    id_periodo_inscripcionfk,
                    codigo_curso,
                    periodo,
                    id_sede_inscripcionfk,
                    nombre_sede,
                    id_horario_inscripcionfk,
                    nombre_horario,
                    dia_horario,                
                    nombre_sede,
                    id_programa_inscripcionfk,
                    nombre_programa,
                    modulo_cruzado,
                    organizado_curso
FROM  matricula_curso mc 
INNER JOIN matricula   m     ON mc.id_matricula_curso=m.id_matricula
INNER JOIN inscripcion i     ON mc.id_estudiante_matricula_detallefk=i.id_inscripcion
INNER JOIN convenio    c     ON i.id_convenio_inscripcionfk=c.id_convenio
INNER JOIN periodo     p     ON i.id_periodo_inscripcionfk=p.id_periodo  
INNER JOIN curso       cc    ON mc.id_cursofk=cc.id_curso 
INNER JOIN sede        s     ON i.id_sede_inscripcionfk=s.id_sede
INNER JOIN horario     h     ON i.id_horario_inscripcionfk=h.id_horario
INNER JOIN programa    po    ON i.id_programa_inscripcionfk=po.id_programa

WHERE organizado_curso='1' AND modulo_cruzado='1' AND id_cursofk=:id_cursofk  ORDER BY id_estudiante_matricula_detallefk ASC";
        $parametros = array(':id_cursofk' => $Rcurso);
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }




    //funcion para cargar los docentes habilitados para carga academica 
    public function CargarDocenteHabilitado($idprogramas, $idmodulos, $idsedes)
    {
        $select = "SELECT id_docente_mdfk as cod,
                CONCAT(apellido_docente,' ',nombre_docente) as nombre,
                id_modulo_mdfk,
                id_sede_mdfk,
                id_programa_mdfk,
                estado_md
                FROM modulo_docente md INNER JOIN docente d ON md.id_docente_mdfk=d.id_docente
                WHERE id_modulo_mdfk=:modulo AND id_programa_mdfk=:programa  AND id_sede_mdfk=:sede AND estado_md='on'
                ORDER BY apellido_docente";
        $parametros = array(
            ':modulo' => $idmodulos,
            ':sede' => $idsedes,
            ':programa' => $idprogramas
        );
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }


    //funcion para validar los docentes habilitados en la carga academica
    public function ValidarDocenteHabilitado($docente, $modulo)
    {
        $select = "SELECT id_docentemodulo, 
                id_docente_mdfk,
                nombre_docente,
                apellido_docente,
                id_modulo_mdfk,
                nombre_modulo,
                id_programa_mdfk
                FROM modulo_docente md
                INNER JOIN docente d  ON md.id_docente_mdfk=d.id_docente
                INNER JOIN modulo  p ON md.id_modulo_mdfk=p.id_modulo
                WHERE id_docente_mdfk=:docente AND id_modulo_mdfk=:modulo";
        $parametros = array(':docente' => $docente, ':modulo' => $modulo);
        $resultado = $this->row($select, $parametros);
        return $resultado;
    }
    // fin funcion



    //funcion carga el periodo de inicio del curso
    public function CargarPeriodoInicio($Rcodigo)
    {
        $select = "SELECT id_curso, id_periodo_cursofk AS cod, estado_curso, periodo  AS nombre   
         FROM curso c INNER JOIN periodo p ON  c.id_periodo_cursofk=p.id_periodo
         WHERE id_curso=:id_curso AND estado_curso='on'";
        $parametros = array(':id_curso' => $Rcodigo);
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }
    //fin funcion

    //funcion para cargar los modulos por programar en las diferentes versiones del curso
    public function Versionperiodocurso($Rcodigo)
    {
        $select = "SELECT periodo_ofertafk AS cod,
                 curso_ofertafk, periodo AS nombre,
                 estado_oferta 
          FROM ofertaprograma op
          INNER JOIN periodo p ON op.periodo_ofertafk=p.id_periodo
          WHERE curso_ofertafk=:curso AND estado_oferta='on' 
          GROUP BY periodo_ofertafk
          ORDER BY op.periodo_ofertafk";
        $parametros = array(':curso' => $Rcodigo);
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }

    //validadr si hay estudiates matriculados en el curso en la version del periodo
    public function Validarmatriculadoperiodo($Rperiodoinscripcion, $Rcodigo)
    {
        $select = "SELECT COUNT(*) AS cantidad, id_periodo_inscripcionfk, estado_registro, id_cursofk
  FROM matricula_curso mc 
  INNER JOIN matricula m ON mc.id_matricula_curso = m.id_matricula
  INNER JOIN inscripcion i ON m.id_matricula_inscripcionfk=i.id_inscripcion
  WHERE id_periodo_inscripcionfk=:id_periodo_inscripcionfk AND id_cursofk=:id_cursofk AND estado_registro='2'";
        $parametros = array(
            ':id_periodo_inscripcionfk' => $Rperiodoinscripcion,
            ':id_cursofk' => $Rcodigo
        );
        $resultado = $this->row($select, $parametros);
        return $resultado;
    }

    //funcion cargar los periodos de carga academica de los curso despues de la primera carga
    public function CargarPeriodoCarga($Rperiodo)
    {
        $select = "SELECT id_periodo as cod, periodo as nombre, estado_periodo FROM periodo
                WHERE estado_periodo='on'  ORDER BY id_periodo Limit 2";
        //AND id_periodo>:id_periodo
        //$parametros= array(':id_periodo'=>$Rperiodo);
        $resultado = $this->table($select);
        return $resultado;
    }
    //fin funcion



    //funcion cargar el primer periodo de la carga academicad e un curso
    public function CargarPeriodoCargaInicio($Rperiodoinicio)
    {
        $select = "SELECT id_periodo as cod, periodo as nombre, estado_periodo FROM periodo
                WHERE estado_periodo='on' AND id_periodo>=:id_periodo  ORDER BY id_periodo";
        $parametros = array(':id_periodo' => $Rperiodoinicio);
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }
    //fin funcion


    //funcion buscar ultimo periodo asignado en la carga academica
    public function BuscarUltimoPeriodo($Rcurso)
    {
        $select = "SELECT id_curso_cargafk,
                  max(id_periodo_cargafk) as cod,
                  estado_carga
                  FROM carga_academica  
                  WHERE id_curso_cargafk=:id_curso_cargafk";
        $parametros = array(':id_curso_cargafk' => $Rcurso);
        $resultado = $this->row($select, $parametros);
        return $resultado;
    }
    //fin




    // funcion para la busqueda del link de whatssap del grupo para la carga acdemica
    public function BuscarLink($Rcurso)
    {
        $select = "SELECT id_curso, link_whatsaap_curso FROM curso WHERE id_curso=:id_curso";
        $parametros = array(':id_curso' => $Rcurso);
        $resultado = $this->row($select, $parametros);
        return $resultado;
    }


    //funcion cargar los ambientes de amprendizajes por las sedes 
    public function CargarAmbientes($Rsede)
    {
        $select = "SELECT id_ambiente AS cod,
            id_tipofk,
            id_sedefk,
            nombre_sede, 
            CONCAT(nombre_ambiente,'/',nombre_sede) AS nombre,
            estado_ambiente
            FROM ambiente a 
            INNER JOIN sede s ON a.id_sedefk=s.id_sede
            WHERE id_tipofk='2' AND id_sedefk=:sede
            ORDER BY id_ambiente";
        $parametros = array(':sede' => $Rsede);
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }
    //fin funcion



    //funcion para cargar los estudiantes mantriculados en el curso 
    public function ConsultaMatriculados($sede, $programa, $horario, $curso, $periodo)
    {
        $select = "SELECT id_matricula_curso,
                id_estudiante_matricula_detallefk,
                apellido_estudiante,
                nombre_estudiante, 
                email_estudiante,     
                nombre_sede,
                periodo,
                nombre_programa,
                nombre_horario,
                descripcion_convenio,
                id_cursofk,
                codigo_curso
                FROM matricula_curso mc 
                INNER JOIN inscripcion i   ON mc.id_estudiante_matricula_detallefk=i.id_inscripcion 
                INNER JOIN sede        s   ON i.id_sede_inscripcionfk=s.id_sede
                INNER JOIN periodo     p   ON i.id_periodo_inscripcionfk=p.id_periodo
                INNER JOIN programa    pr  ON i.id_programa_inscripcionfk=pr.id_programa
                INNER JOIN horario     h   ON i.id_horario_inscripcionfk=h.id_horario
                INNER JOIN convenio    c   ON i.id_convenio_inscripcionfk=c.id_convenio 
                INNER JOIN curso       cu  ON mc.id_cursofk=cu.id_curso    
                WHERE id_sede_inscripcionfk=:id_sede_inscripcionfk AND id_programa_inscripcionfk=: AND id_horario_inscripcionfk=:id_horario_inscripcionfk AND id_cursofk=:id_cursofk AND id_periodo_inscripcionfk=:id_periodo_inscripcionfk ORDER BY apellido_estudiante ASC";
        $parametros = array(
            ':id_sede_inscripcionfk' => $sede,
            ':id_programa_inscripcionfk' => $programa,
            ':id_horario_inscripcionfk' => $horario,
            ':id_cursofk' => $curso,
            ':id_periodo_inscripcionfk' => $periodo
        );
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }
    //fin funcion

    //funcion guardar carga academica
    public function GuardarCarga($Rcurso, $Rmodulo, $Rdocente, $Rperiodo, $Rambiente, $Rperiodoinicio)
    {
        $insert = "INSERT INTO carga_academica(id_curso_cargafk,
                                             id_modulo_cargafk,
                                             id_docente_cargafk,
                                             id_periodo_cargafk,
                                             id_ambiente_cargafk,
                                             id_periodo_iniciofk,
                                             fecha_carga,
                                             creado_por,
                                             estado_carga,
                                             borrado_logico
                                             )VALUES(:id_curso_cargafk, 
                                                     :id_modulo_cargafk,
                                                     :id_docente_cargafk,
                                                     :id_periodo_cargafk,
                                                     :id_ambiente_cargafk,
                                                     :id_periodo_iniciofk,
                                                     :fecha_carga,
                                                     :creado_por,
                                                     :estado_carga,
                                                     :borrado_logico)";
        $params = array(
            ':id_curso_cargafk' => $Rcurso,
            ':id_modulo_cargafk' => $Rmodulo,
            ':id_docente_cargafk' => $Rdocente,
            ':id_periodo_cargafk' => $Rperiodo,
            ':id_ambiente_cargafk' => $Rambiente,
            ':id_periodo_iniciofk' => $Rperiodoinicio,
            ':fecha_carga' => $this->datetimeNow(),
            ':creado_por' => $_SESSION['nombres'],
            ':estado_carga' => 'on',
            ':borrado_logico' => 'on'
        );
        $resultado = $this->query($insert, $params);
        return $resultado;
    }
    //fin función 

    //funcion validar modulo programado en el curso
    public function ValidarCruceCargaAsignar($Rcurso, $Rmodulo)
    {
        $select = "SELECT id_carga,
                 id_curso_cargafk,
                 id_modulo_cargafk,
                 nombre_modulo,
                 id_periodo_iniciofk,
                 borrado_logico
          FROM carga_academica ca INNER JOIN modulo m ON ca.id_modulo_cargafk=m.id_modulo
          WHERE id_curso_cargafk=:id_curso_cargafk AND id_modulo_cargafk=:id_modulo_cargafk";
        $parametros = array(
            ':id_curso_cargafk' => $Rcurso,
            ':id_modulo_cargafk' => $Rmodulo
        );
        $resultado = $this->row($select, $parametros);
        return $resultado;
    }
    //fin funcion

    //funcion para validar si el modulo se encuentra programado en el curso
    public function ValidarModuloProgramado($Rcurso, $Rmodulo)
    {
        $select = "SELECT id_carga,
                id_curso_cargafk,
                id_modulo_cargafk              
          FROM carga_academica ca INNER JOIN modulo m ON ca.id_modulo_cargafk=m.id_modulo
          WHERE id_curso_cargafk=:curso AND id_modulo_cargafk=:modulo ";
        $parametros = array(
            ':curso' => $Rcurso,
            ':modulo' => $Rmodulo
        );
        $resultado = $this->row($select, $parametros);
        return $resultado;
    }




    //funcion validar cruce de docente periodo en la carga academica
    public function ValidarCruceDocente($Rdocente, $Rperiodo, $Rcurso, $Rperiodoinicio)
    {
        $select = "SELECT id_carga,
                 id_docente_cargafk,
                 id_periodo_cargafk,
                 id_curso_cargafk,
                 id_periodo_iniciofk,
                 borrado_logico 
          FROM carga_academica
          WHERE id_docente_cargafk=:id_docente_cargafk AND id_periodo_cargafk=:id_periodo_cargafk AND id_curso_cargafk=:id_curso_cargafk AND id_periodo_iniciofk=:id_periodo_iniciofk AND borrado_logico='on'
          ORDER BY id_carga ASC";
        $parametros = array(
            ':id_docente_cargafk' => $Rdocente,
            ':id_periodo_cargafk' => $Rperiodo,
            ':id_curso_cargafk' => $Rcurso,
            ':id_periodo_iniciofk' => $Rperiodoinicio
        );
        $resultado = $this->row($select, $parametros);
        return $resultado;
    }
    //fin funcion

    //funcion validar cruce de ambiente o salon
    public function ValidarCruceAmbiente($Rambiente, $Rperiodo, $Rhorario)
    {
        $select = "SELECT id_carga,
                   id_ambiente_cargafk,
                   nombre_ambiente,       
                   id_periodo_cargafk,
                   periodo,       
                   id_curso_cargafk,
                   codigo_curso,    
                   id_horario_cursofk,
                   nombre_horario,
                   dia_horario
                   FROM carga_academica ca 
                   INNER JOIN ambiente a ON ca.id_ambiente_cargafk=a.id_ambiente
                   INNER JOIN periodo  p ON ca.id_periodo_cargafk=p.id_periodo
                   INNER JOIN curso    c ON ca.id_curso_cargafk=c.id_curso
                   INNER JOIN horario  h ON c.id_horario_cursofk=h.id_horario
                  WHERE id_horario_cursofk=:horario AND id_periodo_cargafk=:periodo AND  id_ambiente_cargafk=:ambiente";
        $parametros = array(
            ':ambiente' => $Rambiente,
            ':periodo' => $Rperiodo,
            ':horario' => $Rhorario
        );
        $resultado = $this->row($select, $parametros);
        return $resultado;
    }
    //fin funcion

    // validar cruce del periodo academico
    public function ValidarCrucePeriodo($Rcurso, $Rperiodo, $Rdocente, $Rmodulo)
    {
        $select = "SELECT id_carga,
                 id_curso_cargafk,
                 id_periodo_cargafk,
                 id_docente_cargafk,
                 id_modulo_cargafk,
                 borrado_logico
          FROM carga_academica
          WHERE id_curso_cargafk=:id_curso_cargafk AND id_periodo_cargafk=:id_periodo_cargafk AND id_docente_cargafk=:id_docente_cargafk AND id_modulo_cargafk=:id_modulo_cargafk AND borrado_logico='on'
          ORDER BY id_carga ASC";
        $parametros = array(
            ':id_curso_cargafk' => $Rcurso,
            ':id_periodo_cargafk' => $Rperiodo,
            ':id_docente_cargafk' => $Rdocente,
            ':id_modulo_cargafk' => $Rmodulo
        );
        $resultado = $this->row($select, $parametros);
        return $resultado;
    }
    //fin funcion




    //funcion para validar el cruce de horario de la carga academica
    public function ValidarCruceHorario($Rperiodo, $Rdocente, $Rhorario)
    {
        $select = "SELECT id_curso,
                 codigo_curso,
                 id_horario_cursofk,
                 nombre_horario,
                 dia_horario,
                 id_periodo_cargafk,
                 periodo,
                 id_docente_cargafk,
                 nombre_docente,
                 apellido_docente
     FROM curso c 
     INNER JOIN carga_academica ca ON c.id_curso=ca.id_curso_cargafk
     INNER JOIN horario h ON c.id_horario_cursofk=h.id_horario
     INNER JOIN periodo p ON ca.id_periodo_cargafk=p.id_periodo 
     INNER JOIN docente d ON ca.id_docente_cargafk=d.id_docente
     WHERE id_periodo_cargafk=:periodo AND id_docente_cargafk=:docente AND id_horario_cursofk=:horario";

        $parametros = array(
            ':periodo' => $Rperiodo,
            ':docente' => $Rdocente,
            ':horario' => $Rhorario
        );
        $resultado = $this->row($select, $parametros);
        return $resultado;
    }
    //fin funcion



    //funcion cambiar de docente
    public function CambiarDocente($Rcarga, $Rcurso, $Rperiodo, $Rdocente)
    {
        $select = "UPDATE carga_academica SET id_docente_cargafk = :id_docente_cargafk,
                                    id_periodo_cargafk = :id_periodo_cargafk,
                                    id_curso_cargafk   = :id_curso_cargafk
                                    WHERE id_carga=:id_carga";
        $params = array(
            ':id_curso_cargafk' => $Rcurso,
            ':id_periodo_cargafk' => $Rperiodo,
            ':id_docente_cargafk' => $Rdocente,
            ':id_carga' => $Rcarga
        );

        $resultado = $this->query($select, $params);
        return $resultado;
    }


    //fncion para actualizar el docente en el detalle la carga academica 
    public function ActualizarDetalleCarga($Rcarga, $Rdocente)
    {
        $select = "UPDATE detalle_carga SET id_detalle_docentefk = :docente
                                      WHERE id_detalle_cargafk=:id_detalle";
        $params = array(
            ':docente' => $Rdocente,
            ':id_detalle' => $Rcarga
        );
        $resultado = $this->query($select, $params);
        return $resultado;
    }


    //funcion cambiar estado del modulo programado abierto/cerrado
    public function EditarEstadoCarga($codigo, $estado)
    {
        $select = "UPDATE carga_academica SET estado_carga=:estado_carga WHERE id_carga=:id_carga";
        $params = array(
            ':id_carga' => $codigo,
            ':estado_carga' => $estado
        );
        $resultado = $this->query($select, $params);
        return $resultado;
    }

    //funcion envio de correo a estudiantes del curso
    public function EnviarEmail($Rsede, $Rprograma, $Rhorario, $Rcurso, $Rperiodo)
    {
        $select = "SELECT id_carga,
       id_curso_cargafk,
       codigo_curso,
       id_docente_cargafk,
       nombre_docente,
       apellido_docente,       
       id_periodo_cargafk,
       periodo,
       id_modulo_cargafk,
       nombre_modulo,
       link_whatsaap_curso,
       id_ambiente_cargafk,
       id_estudiante_matricula_detallefk,
       nombre_estudiante,
       apellido_estudiante,
       email_estudiante,
       nombre_ambiente,
       nombre_sede,
       nombre_programa,
       nombre_horario,
       dia_horario,
       fecha_carga,
       creado_por          
             
       FROM carga_academica ca 
       INNER JOIN matricula_curso mc  ON ca.id_curso_cargafk=mc.id_cursofk
       INNER JOIN inscripcion      i  ON mc.id_estudiante_matricula_detallefk=i.id_inscripcion
       INNER JOIN curso            c  ON ca.id_curso_cargafk=c.id_curso
       INNER JOIN sede             s  ON c.id_sede_cursofk=s.id_sede
       INNER JOIN programa         pr ON c.id_programa_cursofk=pr.id_programa
       INNER JOIN horario          h  ON c.id_horario_cursofk=h.id_horario       
       INNER JOIN docente          d  ON ca.id_docente_cargafk=d.id_docente
       INNER JOIN periodo          p  ON ca.id_periodo_cargafk=p.id_periodo
       INNER JOIN modulo           m  ON ca.id_modulo_cargafk=m.id_modulo
       INNER JOIN ambiente         am ON ca.id_ambiente_cargafk=am.id_ambiente
     
       WHERE id_sede_cursofk=:id_sede AND id_programa_cursofk=:id_programa AND id_horario_cursofk=:id_horario AND id_curso_cargafk=:id_curso AND id_periodo_cargafk=:id_periodo   ORDER BY apellido_estudiante ASC";
        $parametros = array(
            ':id_sede' => $Rsede,
            ':id_programa' => $Rprograma,
            ':id_horario' => $Rhorario,
            ':id_curso' => $Rcurso,
            ':id_periodo' => $Rperiodo
        );
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }
    //fin funcion


    //funcion cambiar modulo en la carga academica
    public function CargarCambiarModulo($Rsede, $Rprograma, $Rmodulo)
    {
        $select = "SELECT id_modulo,
            id_modulo AS cod,
            id_pensum_programafk,
            nombre_modulo AS nombre,
            int_horas_pensum,
            id_pensum_versionfk,
            nombre_version,
            id_pensum_sedefk,
            estado_modulo
            FROM pensum p
            INNER JOIN modulo             m  ON p.id_pensum_modulofk=m.id_modulo
            INNER JOIN programa           pr ON p.id_pensum_programafk=pr.id_programa
            INNER JOIN sede               s  ON p.id_pensum_sedefk=s.id_sede
            INNER JOIN version_pensum     v  ON p.id_pensum_sedefk=v.id_version     
        WHERE estado_modulo='on' AND id_pensum_programafk=:programa AND id_pensum_sedefk=:sede AND id_modulo<>:modulo  ORDER BY nombre ASC";
        $parametros = array(
            ':programa' => $Rprograma,
            ':sede' => $Rsede,
            ':modulo' => $Rmodulo
        );
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }




    //funcion cambiar modulo en la carga ademica
    public function CambiarModulo($Rcarga, $Rmodulo)
    {
        $select = "UPDATE carga_academica SET id_modulo_cargafk = :id_modulo_cargafk WHERE id_carga=:id_carga";
        $params = array(
            ':id_modulo_cargafk' => $Rmodulo,
            ':id_carga' => $Rcarga
        );
        $resultado = $this->query($select, $params);
        return $resultado;
    }

    //funcion para cargar los programas academicos por sedes con curso creados 

    public function CargarProgramasAdmcurso($sede)
    {
        $select = "SELECT id_sede_cursofk,id_programa_cursofk as cod, nombre_programa as nombre
             FROM curso c
             INNER JOIN programa p ON c.id_programa_cursofk=p.id_programa
             WHERE id_sede_cursofk=:sede
             GROUP BY id_programa  ORDER BY nombre_programa ASC";

        $params = array(':sede' => $sede);
        $resultado = $this->table($select, $params);
        return $resultado;
    }

    public function cargar_programas()
    {
        $select = "SELECT id_programa as cod, nombre_programa as nombre FROM programa ORDER BY nombre_programa ASC";
        $resultado = $this->table($select);
        return $resultado;
    }




    //funcion para hallar las fechas limites de los periodos academicos
    public function HallarFechasPeriodo($Rperiodo)
    {
        $select = "SELECT id_periodo,fechainicio, fechafin FROM periodo WHERE id_periodo=:periodo";
        $parametros = array(':periodo' => $Rperiodo);
        $resultado = $this->row($select, $parametros);
        return $resultado;
    }


    public function HallarDiasHorario($Rhorario)
    {
        $select = "SELECT  id_horario, dia_horario FROM horario WHERE id_horario=:horario";
        $parametros = array(':horario' => $Rhorario);
        $resultado = $this->row($select, $parametros);
        return $resultado;
    }


    public function CrearAsistencia($fecha, $periodo, $curso, $modulo, $docente, $carga)
    {
        $insert = "INSERT INTO asistencia(fecha_asistencia,
                                        id_periodo_asistenciafk,
                                        id_curso_asistenciafk,
                                        id_modulo_asistenciafk,
                                        id_docente_asistenciafk,
                                        id_carga_asistenciafk)VALUES(:fecha, :periodo,:curso,:modulo,:docente, :carga)";
        $params = array(
            ':fecha' => $fecha,
            ':periodo' => $periodo,
            ':curso' => $curso,
            ':modulo' => $modulo,
            ':docente' => $docente,
            ':carga' => $carga
        );
        $resultado = $this->query($insert, $params);
        return $resultado;
    }

    //funcion para la actualizacion de la asistencia en el cambio del docente en la carga academica<
    public function UpdateAsistencia($idcarga, $docente)
    {
        $update = "UPDATE asistencia SET id_docente_asistenciafk=:docente
                                 WHERE id_carga_asistenciafk=:id_carga";
        $params = array(
            ':id_carga' => $idcarga,
            ':docente' => $docente
        );
        $resultado = $this->query($update, $params);
        return $resultado;
    }

    // funcion para validar la asistencia
    public function ValidarAsistencia($periodo, $curso, $modulo, $docente)
    {
        $select = "SELECT fecha_asistencia,
                    id_curso_asistenciafk, 
                    id_periodo_asistenciafk,
                    id_docente_asistenciafk,
                    id_modulo_asistenciafk FROM asistencia
                    WHERE id_curso_asistenciafk=:curso AND id_periodo_asistenciafk=:periodo AND id_modulo_asistenciafk=:modulo AND id_docente_asistenciafk=:docente";
        $params = array(
            ':curso' => $curso,
            ':periodo' => $periodo,
            ':modulo' => $modulo,
            ':docente' => $docente
        );
        $resultado = $this->row($select, $params);
        return $resultado;
    }



    //funcion para guardar el detalle de la carga academica
    public function GuardarDetalleCarga($idcarga, $idestudiante, $modulo, $periodo, $curso, $docente)
    {
        $insert = "INSERT INTO detalle_carga(id_detalle_cargafk,
                                    id_detalle_carga_estfk,
                                    id_detalle_modulofk,
                                    id_detalle_periodofk,
                                    id_detalle_cursofk,
                                    id_detalle_docentefk,
                                    fecha_detalle_carga)VALUES(:id_carga, 
                                                               :id_estudiante,
                                                               :id_modulo,
                                                               :id_periodo,
                                                               :id_curso,
                                                               :id_docente,
                                                               :fecha)";
        $params = array(
            ':id_carga' => $idcarga,
            ':id_estudiante' => $idestudiante,
            ':id_modulo' => $modulo,
            ':id_periodo' => $periodo,
            ':id_curso' => $curso,
            ':id_docente' => $docente,
            ':fecha' => $this->datetimeNow()
        );
        $resultado = $this->query($insert, $params);
        return $resultado;
    }


    //funcion para guardar el detalle de la carga academica
    public function GuardarEstudianteCruzado($idestudiante, $valor)
    {

        $update = "UPDATE matricula_curso SET modulo_cruzado=:cruzado WHERE id_estudiante_matricula_detallefk=:id";
        $params = array(
            ':id' => $idestudiante,
            ':cruzado' => $valor
        );
        $resultado = $this->query($update, $params);
        return $resultado;
    }


    //funcion para al busqueda del id del estudiante
    public function BuscarIdCarga()
    {
        $select = "SELECT MAX(id_carga) AS id_carga FROM carga_academica";
        $resultado = $this->row($select);
        return $resultado;
    }


    //funcion para la carga academica del docente en la asignacion del modulo
    public function CargaAdademicaDocenteActual($docente, $periodo)
    {
        $select = "SELECT id_carga,
                    id_curso_cargafk,
                    codigo_curso,
                    id_horario_cursofk,
                    nombre_horario,
                    dia_horario,
                    id_modulo_cargafk,
                    nombre_modulo,
                    id_periodo_cargafk,
                    periodo,
                    id_docente_cargafk
                FROM carga_academica ca
                INNER JOIN curso    c ON ca.id_curso_cargafk=c.id_curso 
                INNER JOIN modulo   m ON ca.id_modulo_cargafk=m.id_modulo
                INNER JOIN horario  h ON c.id_horario_cursofk=h.id_horario
                INNER JOIN periodo  p ON ca.id_periodo_cargafk=p.id_periodo
                WHERE id_docente_cargafk=:docente AND id_periodo_cargafk=:periodo ORDER BY periodo DESC";
        $parametros = array(
            ':docente' => $docente,
            ':periodo' => $periodo
        );
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }


    //funcion para la carga academica de todos los cruces
    public function CargaAdademicaDocenteTodo($docente)
    {
        $select = "SELECT id_carga,
                    id_curso_cargafk,
                    codigo_curso,
                    id_horario_cursofk,
                    nombre_horario,
                    dia_horario,
                    id_modulo_cargafk,
                    nombre_modulo,
                    id_periodo_cargafk,
                    periodo,
                    id_docente_cargafk
                FROM carga_academica ca
                INNER JOIN curso    c ON ca.id_curso_cargafk=c.id_curso 
                INNER JOIN modulo   m ON ca.id_modulo_cargafk=m.id_modulo
                INNER JOIN horario  h ON c.id_horario_cursofk=h.id_horario
                INNER JOIN periodo  p ON ca.id_periodo_cargafk=p.id_periodo
                WHERE id_docente_cargafk=:docente  ORDER BY periodo DESC";
        $parametros = array(':docente' => $docente);
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }

    //funcion para la verificar el cruce de hambientes de aprendizaje
    public function AsigacionAmbientes($Rperiodo, $Rdocente)
    {
        $select = "SELECT id_carga,
                    id_curso_cargafk,
                    codigo_curso, 
                    id_modulo_cargafk,
                    id_docente_cargafk,
                    id_ambiente_cargafk,
                    nombre_ambiente,       
                    id_periodo_cargafk,
                    periodo,
                    id_horario_cursofk,
                    nombre_horario,
                    dia_horario
                    FROM carga_academica ca 
                    INNER JOIN curso    c       ON ca.id_curso_cargafk=c.id_curso
                    INNER JOIN ambiente a       ON ca.id_ambiente_cargafk=a.id_ambiente
                    INNER JOIN periodo  p       ON ca.id_periodo_cargafk=p.id_periodo
                    INNER JOIN horario  h       ON c.id_horario_cursofk=h.id_horario
                    WHERE   id_periodo_cargafk=:periodo AND id_docente_cargafk=:docente
                    ORDER BY periodo DESC";
        $parametros = array(
            ':periodo' => $Rperiodo,
            ':docente' => $Rdocente
        );
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }


    //funcion para halla la cantidad de estudiantes del curso, fecha de creaciobn y periodo de inicio

    public function Infocurso($curso)
    {
        $select = "SELECT COUNT(*) as  cantidad, id_periodo_cursofk, periodo, id_curso, fecha_creacion
                FROM matricula_curso ma 
                INNER JOIN curso   c ON ma.id_cursofk=c.id_curso
                INNER JOIN periodo p ON c.id_periodo_cursofk=p.id_periodo
                WHERE id_curso=:curso";
        $parametros = array(':curso' => $curso);
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }

    public function ModulosProgramados($docente, $curso)
    {
        $select = "SELECT id_carga,
                   id_curso_cargafk,
                   codigo_curso,
                   id_modulo_cargafk,
                   nombre_modulo,
                   id_docente_cargafk,
                   id_periodo_cargafk,
                   periodo
             FROM carga_academica ca
             INNER JOIN curso   c   ON ca.id_curso_cargafk=c.id_curso
             INNER JOIN modulo  m   ON ca.id_modulo_cargafk=m.id_modulo
             INNER JOIN periodo p   ON ca.id_periodo_cargafk=p.id_periodo 
             WHERE  id_curso_cargafk=:curso AND id_docente_cargafk=:docente";
        $parametros = array(
            ':docente' => $docente,
            ':curso' => $curso
        );
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }

    public function ModuloHabilitado($docente, $programa, $sede)
    {
        $select = "SELECT id_docente_mdfk,
                    nombre_docente,
                    apellido_docente,
                    id_modulo_mdfk,
                    nombre_modulo,
                    estado_modulo,
                    id_programa_mdfk,
                    id_sede_mdfk
                    FROM modulo_docente md
                    INNER JOIN modulo  m ON md.id_modulo_mdfk=m.id_modulo
                    INNER JOIN docente d ON md.id_programa_mdfk=d.id_docente
                   WHERE estado_modulo='on' AND id_docente_mdfk=:docente AND id_modulo_mdfk=:programa AND id_sede_mdfk=:sede";
        $parametros = array(
            ':docente' => $docente,
            ':programa' => $programa,
            ':sede' => $sede
        );
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }

    public function DocentesHabilitados($programa, $sede,  $docente)
    {
        $select = "SELECT id_docente_mdfk,
                    nombre_docente,
                    apellido_docente,
                    id_modulo_mdfk,
                    nombre_modulo,
                    estado_modulo,
                    id_programa_mdfk,
                    id_sede_mdfk
                    FROM modulo_docente md
                    INNER JOIN modulo  m ON md.id_modulo_mdfk=m.id_modulo
                    INNER JOIN docente d ON md.id_programa_mdfk=d.id_docente
                   WHERE id_programa_mdfk=:programa AND id_sede_mdfk=:sede AND id_docente_mdfk<>:docente ORDER BY nombre_modulo ASC";
        $parametros = array(
            ':programa' => $programa,
            ':sede' => $sede,
            ':docente' => $docente
        );
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }

    //funcion agrupados estudiantes por periodos

    public function ContarMatriculadosPorPeriodo($curso)
    {
        $select = "SELECT COUNT(*) AS cantidad, periodo, codigo_curso
            FROM inscripcion i 
            INNER JOIN periodo          p   ON i.id_periodo_inscripcionfk=p.id_periodo
            INNER JOIN matricula        m   ON i.id_inscripcion=m.id_matricula_inscripcionfk
            INNER JOIN matricula_curso  mc  ON mc.id_estudiante_matricula_detallefk=i.id_inscripcion
            INNER JOIN curso            c    ON mc.id_cursofk=c.id_curso
            WHERE estado_registro=2 AND id_cursofk=:curso 
            GROUP BY id_periodo_inscripcionfk
            ORDER BY periodo DESC";
        $parametros = array(':curso' => $curso);
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }

    //funcion candidad de estudiantes del curso

    public function ContarEstudianteCurso($curso)
    {
        $select = "SELECT COUNT(*) AS cantidad FROM matricula_curso WHERE id_cursofk=:curso";
        $parametros = array(':curso' => $curso);
        $resultado = $this->row($select, $parametros);
        return $resultado;
    }


    //funcion contar cantidad de estudaintes que han visto un modulo en el curso
    function CantidadEstudianteModuloVisto($modulo, $curso)
    {
        $select = "SELECT COUNT(*) AS cantidad,
    id_estudiante_matricula_detallefk,
    estado_registro,
    id_cursofk,
    id_modulo_cargafk
FROM matricula_curso mc
INNER JOIN inscripcion i ON mc.id_estudiante_matricula_detallefk=i.id_inscripcion
INNER JOIN curso       c ON mc.id_cursofk=c.id_curso
INNER JOIN carga_academica ca ON ca.id_curso_cargafk=c.id_curso
WHERE id_cursofk=:curso AND id_modulo_cargafk=:modulo";
        $parametros = array(
            ':modulo' => $modulo,
            ':curso' => $curso
        );
        $resultado = $this->row($select, $parametros);
        return $resultado;
    }


    public function ValidarNotasRegistradas($modulo, $curso)
    {
        $select = "SELECT COUNT(*) AS cantidad, AVG(definitiva) AS promedio
 FROM notas 
 WHERE id_nota_cursofk=:curso AND id_nota_modulofk=:modulo";
        $parametros = array(
            ':modulo' => $modulo,
            ':curso' => $curso
        );
        $resultado = $this->row($select, $parametros);
        return $resultado;
    }

    public function BuscarModulosProgramados($modulo, $curso)
    {
        $select = "SELECT  COUNT(*) AS total
FROM curso c
INNER JOIN matricula_curso mc ON c.id_curso = mc.id_cursofk
INNER JOIN carga_academica ca ON c.id_curso=ca.id_curso_cargafk
INNER JOIN modulo          m  ON ca.id_modulo_cargafk=m.id_modulo
WHERE id_curso_cargafk=:curso AND id_modulo_cargafk=:modulo";
        $parametros = array(
            ':modulo' => $modulo,
            ':curso' => $curso
        );
        $resultado = $this->row($select, $parametros);
        return $resultado;
    }

    //funcion para la busqueda de estudiantes que se cruzan
    /*function ConsultarEstudiantesCruzados($curso, $modulo){
    $select="SELECT id_nota_matriculacursofk,
    identificacion,
    nombre_estudiante,
    apellido_estudiante,
    id_nota_cursofk,
    codigo_curso,
    id_nota_periodofk,
    periodo,
    id_nota_modulofk,
    estado_registro
    FROM notas n 
    INNER JOIN inscripcion i ON n.id_nota_matriculacursofk=i.id_inscripcion
    INNER JOIN periodo     p ON n.id_nota_periodofk=p.id_periodo
    INNER JOIN curso       c ON n.id_nota_cursofk=c.id_curso
    WHERE estado_registro='2' AND id_nota_cursofk=:curso AND id_nota_modulofk=:modulo ORDER BY apellido_estudiante ASC";
    $parametros = array(':modulo'=>$modulo,
                        ':curso'=>$curso);
    $resultado = $this->table($select,$parametros);
    return $resultado;
}*/

    //funcion para identificar los estudiantes con midulos cruzados en la carga academcia del un modulo
    public function BuscarEstudiantesCruzados($Rmodulo)
    {
        $select = "SELECT id_detalle,
                    id_detalle_cargafk,
                    id_detalle_carga_estfk,
                    id_programa_inscripcionfk,
                    nombre_estudiante,
                    apellido_estudiante,
                    id_detalle_modulofk,
                    estado_registro,
                    codigo_curso
                    FROM detalle_carga dc 
                    INNER JOIN inscripcion i ON dc.id_detalle_carga_estfk=i.id_inscripcion
                    INNER JOIN curso       c ON dc.id_detalle_cursofk=c.id_curso
                    WHERE i.estado_registro='2' AND dc.id_detalle_modulofk=:modulo";
        $parametros = array(':modulo' => $Rmodulo);
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }

    //funcion para la busqueda de estudiantes que se cruzan
    public function ConsultarCursosAgrupados()
    {
        $select = "SELECT id_cursofk,
    codigo_curso,
    id_periodo_cursofk,
    periodo,
    id_sede_cursofk,
    nombre_sede,
    id_programa_cursofk,
    codigo_programa,
    nombre_programa,  
    id_horario_cursofk,
    nombre_horario,
    dia_horario,  
    modulo_cruzado,
    organizado_curso,
    matricula_activa,
    COUNT(id_cursofk) AS cantidad 
        FROM matricula_curso mc
        INNER JOIN curso 	 c  ON mc.id_cursofk=c.id_curso
        INNER JOIN periodo   pe ON c.id_periodo_cursofk=pe.id_periodo
        INNER JOIN sede  	  s ON c.id_sede_cursofk=s.id_sede
        INNER JOIN programa   p ON c.id_programa_cursofk=p.id_programa
        INNER JOIN horario    h ON c.id_horario_cursofk=h.id_horario
        WHERE matricula_activa='1' AND organizado_curso='1'
                GROUP BY id_cursofk";
        $resultado = $this->table($select);
        return $resultado;
    }

    //funcion para la carga academica de los docentes
    public function ConsultaCargaAdemicaDocente($periodo)
    {
        $select = "SELECT id_carga,
        id_curso_cargafk,
        COUNT(id_detalle_cargafk) AS cantidad,
        codigo_curso,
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
        fecha_carga,
        creado_por
         FROM carga_academica ca 
            INNER JOIN detalle_carga 	dc 	ON ca.id_carga=dc.id_detalle_cargafk 
            INNER JOIN curso         	c 	ON ca.id_curso_cargafk=c.id_curso
            INNER JOIN docente         	doc 	ON doc.id_docente=c.id_docentefk
            INNER JOIN periodo       	p 	ON ca.id_periodo_cargafk=p.id_periodo
            INNER JOIN sede          	s 	ON c.id_sede_cursofk=s.id_sede
            INNER JOIN horario       	h 	ON c.id_horario_cursofk=h.id_horario
                            WHERE   id_periodo_cargafk=:periodo
                            GROUP BY id_detalle_cargafk
                            ORDER BY codigo_curso ASC";
        $parametros = array(':periodo' => $periodo);
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }

    function CargarCursosMoverEstudiantes($periodo)
    {
        $select = "SELECT  periodo_ofertafk,
                         sede_ofertafk,
                         programa_ofertafk,
                         curso_ofertafk as cod,
                         codigo_curso as nombre
                         FROM ofertaprograma op 
                         INNER JOIN  curso c ON op.curso_ofertafk=c.id_curso
                         WHERE periodo_ofertafk=:periodo 
                         ORDER BY programa_ofertafk ASC";
        $parametros = array(':periodo' => $periodo);
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }




    //funcion para mover estudiantes de cursos
    public function MoverEstudianteCurso($estudiante, $curso, $programa)
    {
        $sql = "UPDATE matricula_curso SET id_cursofk=:curso,
                                      fecha_cambio_curso=:fecha_cambio,
                                     organizado_curso=:organizado
                                     WHERE id_estudiante_matricula_detallefk=:estudiante";
        $parametros = array(
            ':curso' => $curso,
            ':fecha_cambio' => $this->datetimenow(),
            ':organizado' => '2',
            ':estudiante' => $estudiante
        );
        $respuesta = $this->query($sql, $parametros);
        return $respuesta;
    }

    //funcion para organizar estudiantes del curso
    public function OrganizarestudiantesCurso($curso)
    {
        $sql = "UPDATE matricula_curso SET id_cursofk=:curso,
                                      organizado_curso=:organizado
                                        WHERE id_cursofk=:curso";
        $parametros = array(
            ':curso' => $curso,
            ':organizado' => '2'
        );
        $respuesta = $this->query($sql, $parametros);
        return $respuesta;
    }


    //funcion para copiar la informacion del estudiante del curso original del matricula
    public function CopiaCursoMatricula($estudiante, $curso, $horario)
    {
        $insert = "INSERT INTO curso_matricula(id_curso_matricula_estudiantefk,
                                         id_curso_matricula_cursofk,
                                         id_curso_matricula_horariofk,
                                         fecha_movimiento
                                        )VALUES(:id_estudiante, 
                                                :id_curso_matricula,
                                                :id_horario,
                                                :fecha)";
        $params = array(
            ':id_estudiante' => $estudiante,
            ':id_curso_matricula' => $curso,
            ':id_horario' => $horario,
            ':fecha' => $this->datetimeNow()
        );
        $resultado = $this->query($insert, $params);
        return $resultado;
    }

    //funcion para mover estudiantes de horario de clases al cambiar del curso
    function MoverEstudianteHorario($estudiante, $horario)
    {
        $sql = "UPDATE inscripcion SET id_horario_inscripcionfk=:horario  WHERE id_inscripcion=:estudiante";
        $parametros = array(
            ':horario' => $horario,
            ':estudiante' => $estudiante
        );
        $respuesta = $this->query($sql, $parametros);
        return $respuesta;
    }

    //funcion para la busqueda del ultimo módulo programado
    public function BuscarUltimoModuloProgramado($curso)
    {
        $select = " SELECT id_curso_cargafk,
                id_sede_cursofk,
                id_programa_cursofk,
                id_modulo_cargafk,
                id_modulo,
                nombre_modulo,
                id_periodo_cargafk,
                periodo,
                tipo_modulo,
                IF (tipo_modulo='2', 'TRANSVERSAL', 'ESPECIFICO') AS tipo,
                MAX(id_periodo_cargafk) AS mayor
                FROM carga_academica ca
                INNER  JOIN modulo  m 	ON ca.id_modulo_cargafk=m.id_modulo
                INNER  JOIN periodo p   ON ca.id_periodo_cargafk=p.id_periodo
                INNER  JOIN curso   c   ON ca.id_curso_cargafk=c.id_curso
                            WHERE id_curso_cargafk=:curso 
                            GROUP BY id_periodo_cargafk
                            ORDER BY id_modulo";
        $parametros = array(':curso' => $curso);
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }


    //buscasr los modulos programados en el curso a buscar para cambiar el estudainte del curso
    public function BuscarRecordCursoBuscarNuevos($curso)
    {
        $select = " SELECT id_curso_cargafk,
    id_sede_cursofk,
    id_programa_cursofk,
    id_modulo_cargafk,
    id_modulo,
    nombre_modulo,
    id_periodo_cargafk,
    periodo,
    tipo_modulo,
    IF (tipo_modulo='2', 'TRANSVERSAL', 'ESPECIFICO') AS tipo,
    MAX(id_periodo_cargafk) AS mayor       
    FROM carga_academica ca
    INNER  JOIN modulo  m 	ON ca.id_modulo_cargafk=m.id_modulo
    INNER  JOIN periodo p    ON ca.id_periodo_cargafk=p.id_periodo
    INNER  JOIN curso   c    ON ca.id_curso_cargafk=c.id_curso
                WHERE id_curso_cargafk=:curso 
                GROUP BY id_periodo_cargafk
                ORDER BY id_modulo";
        $parametros = array(':curso' => $curso);
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }



    //funcion para la busqueda de idsede y idprograma
    public function BuscarSedePrograma($curso)
    {
        $select = "SELECT id_curso,
                    id_sede_cursofk,
                    id_programa_cursofk
              FROM curso
                WHERE id_curso=:curso";
        $parametros = array(':curso' => $curso);
        $resultado = $this->row($select, $parametros);
        return $resultado;
    }

    // //funcion para la busquedad de sede programa de estudiantes cruzados
    // public function BuscarSedeProgramaCruzados($curso){
    //     $select="SELECT id_curso,
    //                 id_sede_cursofk,
    //                 nombre_sede,
    //                 id_programa_cursofk,
    //                 nombre_programa,
    //                 id_horario_cursofk,
    //                 nombre_horario,
    //                 dia_horario
    //                 FROM curso c 
    //                 INNER JOIN sede s     ON  c.id_sede_cursofk=s.id_sede
    //                 INNER JOIN programa p ON  c.id_programa_cursofk=p.id_programa
    //                 INNER JOIN horario h    ON  c.id_horario_cursofk=h.id_horario
    //                 WHERE id_curso=:curso";
    // $parametros = array(':curso'=>$curso);
    // $resultado = $this->row($select,$parametros);
    // return $resultado;
    // }



    //funcion para la busquedad de sede programa de estudiantes nuevos
    public function BuscarSedeProgramaNuevos($curso)
    {
        $select = "SELECT id_curso,
                id_sede_cursofk,
                nombre_sede,
                id_programa_cursofk,
                nombre_programa,
                id_horario_cursofk,
                nombre_horario,
                dia_horario
                FROM curso c 
                INNER JOIN sede s     ON  c.id_sede_cursofk=s.id_sede
                INNER JOIN programa p ON  c.id_programa_cursofk=p.id_programa
                INNER JOIN horario h    ON  c.id_horario_cursofk=h.id_horario
                WHERE id_curso=:curso";
        $parametros = array(':curso' => $curso);
        $resultado = $this->row($select, $parametros);
        return $resultado;
    }


    //funcion para cargar los planes de estudios de los cursos seleccionados 
    public function CargarPensumMover($Rsede, $Rprograma)
    {
        $select = "SELECT id_pensum,
                id_pensum_modulofk,
                id_modulo as cod,
                nombre_modulo,
                id_pensum_sedefk,
                nombre_sede,
                id_pensum_programafk,
                nombre_programa,
                id_pensum_versionfk,
                nombre_version,
                int_horas_pensum
                FROM pensum p 
                INNER JOIN modulo   m ON p.id_pensum_modulofk=m.id_modulo
                INNER JOIN sede     s ON p.id_pensum_sedefk=s.id_sede
                INNER JOIN programa pr ON p.id_pensum_programafk=pr.id_programa
                INNER JOIN version_pensum vp ON p.id_pensum_versionfk=vp.id_version    
                WHERE  id_pensum_programafk=:programa AND  id_pensum_sedefk=:sede 
                ORDER BY id_modulo";
        $parametros = array(
            ':programa' => $Rprograma,
            ':sede' =>  $Rsede
        );
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }


    //funcion para cargar los planes de nuevos estudiantes
    public function CargarPensumNuevosEstudiantes($Rsede, $Rprograma)
    {
        $select = "SELECT id_pensum,
                id_pensum_modulofk,
                id_modulo as cod,
                nombre_modulo,
                id_pensum_sedefk,
                nombre_sede,
                id_pensum_programafk,
                nombre_programa,
                id_pensum_versionfk,
                nombre_version,
                int_horas_pensum
                FROM pensum p 
                INNER JOIN modulo   m ON p.id_pensum_modulofk=m.id_modulo
                INNER JOIN sede     s ON p.id_pensum_sedefk=s.id_sede
                INNER JOIN programa pr ON p.id_pensum_programafk=pr.id_programa
                INNER JOIN version_pensum vp ON p.id_pensum_versionfk=vp.id_version    
                WHERE  id_pensum_programafk=:programa AND  id_pensum_sedefk=:sede 
                ORDER BY id_modulo";
        $parametros = array(
            ':programa' => $Rprograma,
            ':sede' =>  $Rsede
        );
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }

    //funcion abrir grupo cambiar de estado ofertado a abierto
    public function AbrirGrupo($curso)
    {
        $sql = "UPDATE curso SET valor_registro='2'  WHERE id_curso=:curso";
        $parametros = array(':curso' => $curso);
        $respuesta = $this->query($sql, $parametros);
        return $respuesta;
    }


    function verInfoCurso($curso)
    {
        $select = "SELECT *
        FROM curso c
        INNER JOIN periodo p ON p.id_periodo=c.id_periodo_cursofk
        INNER JOIN sede s ON s.id_sede=c.id_sede_cursofk
        INNER JOIN horario h ON h.id_horario=c.id_horario_cursofk
        INNER JOIN docente d ON d.id_docente=c.id_docentefk
        WHERE estado_curso ='on' AND id_curso=$curso";
        $resultado = $this->row($select);
        return $resultado;
    }



    //funcion para la carga de los modulo visto por el estudiantes para el movimiento del curso
    public function CargarModulosVistosEstudianteMover($estudiante)
    {
        $select = "SELECT id_detalle_cargafk,
        id_detalle_carga_estfk,
        nombre_estudiante,
        apellido_estudiante,
        id_periodo_cargafk,
        periodo, 
        id_curso_cargafk,
        codigo_curso                  
        FROM detalle_carga dt 
        INNER JOIN inscripcion i       ON dt.id_detalle_carga_estfk=i.id_inscripcion
        INNER JOIN carga_academica ca  ON dt.id_detalle_cargafk=ca.id_carga
        INNER JOIN periodo         p   ON ca.id_periodo_cargafk=p.id_periodo
        INNER JOIN curso           c   ON ca.id_curso_cargafk=c.id_curso
                    WHERE id_detalle_carga_estfk=:estudiante
                    GROUP BY  id_modulo_cargafk
                    ORDER BY id_modulo_cargafk";
        $parametros = array(':estudiante' => $estudiante);
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }


    // lista de docentes sin carga academica
    public function ListaDocenteSinCarga($periodo)
    {
        $select = "SELECT id_docente,
cedula_docente,
nombre_docente,
apellido_docente,
email_docente,
telefono_docente,
estado_docente
FROM docente 
WHERE estado_docente='on' AND id_docente NOT IN( SELECT id_carga FROM carga_academica WHERE id_periodo_cargafk=:periodo)";
        $parametros = array(':periodo' => $periodo);
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }



    //funcion para hallar las novedades de modulos cruzado en los estudiantes
    public function HallarNovedadesCurso($curso, $cursobase)
    {
        $select = "SELECT id_cursofk,
                    id_curso_cambiofk,
                    COUNT(*) AS cantidad
    FROM matricula_curso WHERE id_cursofk=:cursobase AND id_curso_cambiofk!=:curso
   GROUP BY id_curso_cambiofk";
        $parametros = array(
            ':curso' => $curso,
            ':cursobase' => $cursobase
        );
        $resultado = $this->row($select, $parametros);
        return $resultado;
    }

    //funcion para la busqueda si el curso base tiene estudiantes de otros programas
    public function HallarEstudiantesOtrosPrograma($curso)
    {
        $select = "SELECT id_cursofk,
                    id_programa_cursofk,
                    id_programa_inscripcionfk,
                    nombre_programa,
                    modulo_cruzado,
                    estado_matricula_curso       
                    FROM matricula_curso mc 
                    INNER JOIN  curso    	c ON c.id_curso = mc.id_cursofk     
                    INNER JOIN  inscripcion 	i ON mc.id_estudiante_matricula_detallefk=i.id_inscripcion 
                    INNER JOIN  programa     p ON p.id_programa=i.id_programa_inscripcionfk
                    WHERE modulo_cruzado='1' AND id_cursofk=:curso AND i.id_programa_inscripcionfk<>c.id_programa_cursofk
                    GROUP BY id_programa_inscripcionfk";
        $parametros = array(':curso' => $curso);
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }



    //funcion para verificar modulo de otros programa
    public function ValidarModuloComun($modulo, $programa)
    {
        $select = "SELECT id_pensum_modulofk,
                id_pensum_programafk 
                FROM pensum
                WHERE id_pensum_modulofk=:modulo AND id_pensum_programafk=:programa ";
        $parametros = array(
            ':modulo' => $modulo,
            ':programa' => $programa
        );
        $resultado = $this->row($select, $parametros);
        return $resultado;
    }

    //funcion para retirar estudiante del curso y pasarlo a la lista de cruzados
    public function RetirarEstudianteCurso($estudiante, $periodo)
    {
        $select = "UPDATE matricula_curso SET modulo_cruzado=:valor, periodo_cruce=:periodo WHERE id_estudiante_matricula_detallefk=:estudiante";
        $params = array(
            ':estudiante' => $estudiante,
            ':valor' => '2',
            ':periodo' => $periodo,
        );
        $resultado = $this->query($select, $params);
        return $resultado;
    }
    //fin funcion


    //funcion para desmatricular el estudiantes y pasarlo a la lista de estudiante nuevo
    public function DesactivarMatriculaEstudiante($estudiante, $curso)
    {
        $select = "UPDATE matricula_curso SET organizado_curso=:organizado, matricula_activa=:matricula WHERE id_estudiante_matricula_detallefk=:estudiante AND id_cursofk=:curso";
        $params = array(
            ':estudiante' => $estudiante,
            ':organizado' => '1',
            ':matricula' => '1',
            ':curso' => $curso
        );
        $resultado = $this->query($select, $params);
        return $resultado;
    }
    //fin funcion


    //funcion para la busqueda del periodo del cruce cuando se retira el estudainte del curso

    public function HallarPeriodoCruzado($curso)
    {
        $select = "SELECT MAX(id_periodo_cargafk)as periodo, id_curso_cargafk   FROM carga_academica WHERE id_curso_cargafk=:curso";
        $params = array(':curso' => $curso);
        $resultado = $this->row($select, $params);
        return $resultado;
    }









    //funcion para cargar el record de modulos estudiantes cruados
    public function CargarRecordModulosEstudianteCruzados($estudiante, $programa)
    {
        $select = "SELECT id_detalle_cargafk,
                    id_detalle_carga_estfk,
                    nombre_estudiante,
                    apellido_estudiante,
                    id_programa_inscripcionfk,
                    id_modulo_cargafk,
                    nombre_modulo,
                    id_periodo_cargafk,
                    periodo, 
                    id_curso_cargafk,
                    codigo_curso
                    FROM detalle_carga dt 
                    INNER JOIN inscripcion i       ON dt.id_detalle_carga_estfk=i.id_inscripcion
                    INNER JOIN carga_academica ca  ON dt.id_detalle_cargafk=ca.id_carga
                    INNER JOIN modulo          m   ON ca.id_modulo_cargafk=m.id_modulo
                    INNER JOIN periodo         p   ON ca.id_periodo_cargafk=p.id_periodo
                    INNER JOIN curso           c   ON ca.id_curso_cargafk=c.id_curso
                    WHERE id_detalle_carga_estfk=:estudiante AND id_programa_inscripcionfk=:programa
                    GROUP BY  id_modulo_cargafk
                    ORDER BY id_periodo_cargafk DESC";
        $parametros = array(
            ':estudiante' => $estudiante,
            ':programa' => $programa
        );
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }


    //funcion para cargar el record de modulos de estudaintes nuevos
    public function CargarRecordModulosEstudianteNuevos($estudiante, $programa)
    {
        $select = "SELECT id_detalle_cargafk,
                    id_detalle_carga_estfk,
                    nombre_estudiante,
                    apellido_estudiante,
                    id_programa_inscripcionfk,
                    id_modulo_cargafk,
                    nombre_modulo,
                    id_periodo_cargafk,
                    periodo, 
                    id_curso_cargafk,
                    codigo_curso
                    FROM detalle_carga dt 
                    INNER JOIN inscripcion i       ON dt.id_detalle_carga_estfk=i.id_inscripcion
                    INNER JOIN carga_academica ca  ON dt.id_detalle_cargafk=ca.id_carga
                    INNER JOIN modulo          m   ON ca.id_modulo_cargafk=m.id_modulo
                    INNER JOIN periodo         p   ON ca.id_periodo_cargafk=p.id_periodo
                    INNER JOIN curso           c   ON ca.id_curso_cargafk=c.id_curso
                    WHERE id_detalle_carga_estfk=:estudiante AND id_programa_inscripcionfk=:programa
                    GROUP BY  id_modulo_cargafk
                    ORDER BY id_periodo_cargafk DESC";
        $parametros = array(
            ':estudiante' => $estudiante,
            ':programa' => $programa
        );
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }





    //funcion mover estudiante cruzado al curso seleccionado 
    public function GuardarMoverEstudianteNuevo($estudiante, $curso)
    {
        $update = "UPDATE matricula_curso SET organizado_curso=:organizado, matricula_activa=:matricula, id_cursofk=:curso WHERE id_estudiante_matricula_detallefk=:id";
        $params = array(
            ':id' => $estudiante,
            ':organizado' => '2',
            ':matricula' => '2',
            ':curso' => $curso
        );
        $resultado = $this->query($update, $params);
        return $resultado;
    }

    //funcion para la carga de estudiantes matriculados//

    public function BuscarPoblacionEstudiantes($valor)
    {
        $select = "SELECT id_matricula_inscripcionfk,
                        id_matricula,
                        identificacion,
                        nombre_estudiante,
                        apellido_estudiante,
                        email_estudiante,
                        usuario_registra_matricula,
                        fecha_registra_matricula,
                        estado_matricula,
                        id_periodo_inscripcionfk,
                        periodo,
                        id_sede_inscripcionfk,
                        nombre_sede,
                        id_programa_inscripcionfk,
                        nombre_programa,
                        codigo_programa,
                        id_horario,
                        nombre_horario,
                        dia_horario,
                        id_cursofk,
                        codigo_curso,
                        descripcion_convenio,
                        matricula_activa,
    estado_registro AS valor_registro,
    CASE  
            WHEN estado_registro='2'  THEN 'MATRICULADO' 
            WHEN estado_registro='3'  THEN 'APLAZADO'   
            WHEN estado_registro='4'  THEN 'MATRICULA CONGELADA'   
            WHEN  estado_registro='5' THEN 'EGRESADO'     
            WHEN  estado_registro='6' THEN 'RETIRADO'                             
            END AS estado_registro      
                FROM matricula m
                    INNER JOIN inscripcion      i  ON m.id_matricula_inscripcionfk=i.id_inscripcion   
                    INNER JOIN periodo          p  ON i.id_periodo_inscripcionfk=p.id_periodo  
                    INNER JOIN sede             s  ON i.id_sede_inscripcionfk=s.id_sede       
                    INNER JOIN matricula_curso  mc ON i.id_inscripcion=mc.id_estudiante_matricula_detallefk
                    INNER JOIN curso            c  ON mc.id_cursofk=c.id_curso
                    INNER JOIN horario          h  ON c.id_horario_cursofk=h.id_horario
                    INNER JOIN programa         pr ON i.id_programa_inscripcionfk=pr.id_programa  
                    INNER JOIN convenio         co ON i.id_convenio_inscripcionfk=co.id_convenio
                                                    WHERE identificacion LIKE :valor OR nombre_estudiante LIKE :valor OR apellido_estudiante LIKE :valor
                                                    ORDER BY apellido_estudiante";
        $params = array(':valor' => '%' . $valor . '%');
        $resultado = $this->table($select, $params);
        return $resultado;
    }

    //funcin validar activar matricula// busqueda del curso si tiene un modulo asignado en el periodo
    public function ValidarActivarMatricula($curso, $periodo)
    {
        $select = "SELECT id_carga,
                  id_curso_cargafk,
                  id_modulo_cargafk,
                  nombre_modulo,
                  id_periodo_cargafk,
                  id_docente_cargafk
           FROM carga_academica ca INNER JOIN modulo m
                 ON ca.id_modulo_cargafk=m.id_modulo
                 WHERE id_periodo_cargafk=:periodo AND id_curso_cargafk=:curso";
        $params = array(
            ':curso' => $curso,
            ':periodo' => $periodo
        );
        $resultado = $this->row($select, $params);
        return $resultado;
    }

    //funcion para guardar en el detalle de carga el estudiante con la informacion de la carga

    public function GuardarEstudianteDetalleCarga($idcarga, $idestudiante, $idmodulo, $idperiodo, $idcurso, $iddocente)
    {
        $insert = "INSERT INTO detalle_carga(id_detalle_cargafk,
                                    id_detalle_carga_estfk,
                                    id_detalle_modulofk,
                                    id_detalle_periodofk,
                                    id_detalle_cursofk,
                                    id_detalle_docentefk,
                                    fecha_detalle_carga)VALUES(:id_carga, 
                                                               :id_estudiante,
                                                               :id_modulo,
                                                               :id_periodo,
                                                               :id_curso,
                                                               :id_docente,
                                                               :fecha)";
        $params = array(
            ':id_carga' => $idcarga,
            ':id_estudiante' => $idestudiante,
            ':id_modulo' => $idmodulo,
            ':id_periodo' => $idperiodo,
            ':id_curso' => $idcurso,
            ':id_docente' => $iddocente,
            ':fecha' => $this->datetimeNow()
        );
        $resultado = $this->query($insert, $params);
        return $resultado;
    }

    //validar cuando el moviento del estudiante si el modulo programado en el curso es valido para el plan de estudio
    public function ValidarModuloValidoMoverEstudiante($Rmodulo, $Rsede, $Rprograma)
    {
        $select = "SELECT id_pensum_modulofk,
                id_pensum_sedefk,
                id_pensum_programafk
                FROM PENSUM
                WHERE id_pensum_modulofk=:modulo AND id_pensum_sedefk=:sede AND id_pensum_programafk=:programa";
        $parametros = array(
            ':modulo' => $Rmodulo,
            ':sede'   => $Rsede,
            ':programa'  => $Rprograma
        );
        $resultado = $this->row($select, $parametros);
        return $resultado;
    }



    //funcion enviar email modulo programado en el curso 
    public function EnviarEmailModuloProgramado($periodo, $curso, $estudiante)
    {
        $select = "SELECT id_detalle_carga_estfk,
                                nombre_estudiante,
                                apellido_estudiante,
                                email_estudiante,
                                id_programa_inscripcionfk,
                                nombre_programa,
                                id_sede_inscripcionfk,
                                nombre_sede,  
                                id_horario_inscripcionfk,
                                nombre_horario,
                                dia_horario,     
                                id_detalle_modulofk,
                                nombre_modulo,
                                id_detalle_periodofk,
                                periodo,
                                id_detalle_cursofk,
                                codigo_curso,
                                link_whatsaap_curso,
                                id_detalle_docentefk,
                                nombre_docente,
                                apellido_docente,
                                fecha_detalle_carga
                                FROM detalle_carga dc 
                                INNER JOIN inscripcion i  ON dc.id_detalle_carga_estfk=i.id_inscripcion
                                INNER JOIN modulo      m  ON dc.id_detalle_modulofk=m.id_modulo
                                INNER JOIN periodo     p  ON dc.id_detalle_periodofk=p.id_periodo
                                INNER JOIN curso       c  ON dc.id_detalle_cursofk=c.id_curso
                                INNER JOIN docente     d  ON dc.id_detalle_docentefk=d.id_docente
                                INNER JOIN programa    pp ON i.id_programa_inscripcionfk=pp.id_programa	
                                INNER JOIN sede        s  ON i.id_sede_inscripcionfk=s.id_sede
                                INNER JOIN horario     h  ON i.id_horario_inscripcionfk=h.id_horario
                WHERE id_detalle_carga_estfk=:estudiante AND id_detalle_periodofk=:periodo AND id_detalle_cursofk=:curso";
        $parametros = array(
            ':estudiante' => $estudiante,
            ':periodo' => $periodo,
            ':curso' => $curso
        );
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }



    //funcion para la consulta de cursos sin carga acdemica en el periodo actual 
    public function CursoSinCargarAcademica($periodo)
    {
        $select = "SELECT  id_cursofk,
        codigo_curso,
        id_programa_cursofk,
        nombre_programa, 
        id_horario_cursofk,
        nombre_horario,
        dia_horario,  
        id_sede_cursofk,
        nombre_sede,   
        matricula_activa,  
        organizado_curso,
        COUNT(*) AS cantidad
        FROM matricula_curso mc 
        INNER JOIN curso    c 	ON mc.id_cursofk=c.id_curso
        INNER JOIN programa p  ON c.id_programa_cursofk=p.id_programa
        INNER JOIN horario  h  ON c.id_horario_cursofk=h.id_horario
        INNER JOIN sede     s  ON c.id_sede_cursofk=s.id_sede
                    WHERE   ( mc.matricula_activa='2' AND mc.matricula_activa='2' AND organizado_curso='2') AND (mc.id_cursofk NOT IN (SELECT id_carga FROM carga_academica WHERE id_periodo_cargafk=:periodo))
                    GROUP BY id_cursofk 
                    ORDER BY id_programa_cursofk";
        $parametros = array(':periodo' => $periodo);
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }
}
