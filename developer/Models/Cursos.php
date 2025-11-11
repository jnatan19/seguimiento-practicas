<?php
require_once('../Config/PDOconn.php');
class Cursos extends db
{
    function buscarModulo($modulo)
    {
        $select = "SELECT id_modulo, nombre_modulo FROM modulo WHERE id_modulo=:modulo";
        $parametros = array(":modulo" => $modulo);
        $respuesta = $this->row($select, $parametros);
        return $respuesta;
    }
    function cargarCamposCurso($id_curso)
    {
        $select = "SELECT id_curso,
        codigo_curso,
        id_sede_cursofk,
        nombre_sede,
        id_periodo_cursofk,
        periodo,
        link_whatsaap_curso,
        id_programa_cursofk,
        nombre_programa,
        codigo_programa,
        id_docentefk,
        UPPER(CONCAT(apellido_docente,' ',nombre_docente)) AS docente,
        id_horario_cursofk,
        nombre_horario,
        dia_horario,
        estado_horario,
        estado_curso,
        m.id_modulo AS id_modulo,
        m.nombre_modulo AS nombre_modulo,
        fecha_creacion
        FROM curso c 
        INNER JOIN sede s ON c.id_sede_cursofk=s.id_sede
        INNER JOIN periodo p ON c.id_periodo_cursofk=p.id_periodo
        INNER JOIN programa pro ON c.id_programa_cursofk=pro.id_programa
        INNER JOIN horario h ON c.id_horario_cursofk=h.id_horario 
        INNER JOIN docente doc ON doc.id_docente=c.id_docentefk
        INNER JOIN modulo m ON m.id_modulo=c.id_modulofk
        WHERE id_curso=:id_curso
        ORDER BY id_curso DESC";
        $panfij = array(
            ":id_curso" => $id_curso
        );
        $respuesta = $this->row($select, $panfij);
        return $respuesta;
    }
    function listarModulos()
    {
        $select = "SELECT id_modulo AS cod, UPPER(nombre_modulo) AS nombre FROM modulo WHERE estado_modulo='on' AND id_modulo <> 1 ORDER BY nombre_modulo";
        $resultado = $this->table($select);
        return $resultado;
    }
    function ListarCursos()
    {
        $select = "SELECT id_curso,
        codigo_curso,
        id_sede_cursofk,
        nombre_sede,
        id_periodo_cursofk,
        periodo,
        link_whatsaap_curso,
        id_programa_cursofk,
        nombre_programa,
        codigo_programa,
        id_docentefk,
        UPPER(CONCAT(apellido_docente,' ',nombre_docente)) AS docente,
        id_horario_cursofk,
        nombre_horario,
        dia_horario,
        estado_horario,
        estado_curso,
        id_modulofk AS id_modulo,
        m.nombre_modulo AS nombre_modulo,
        fecha_creacion
        FROM curso c 
        INNER JOIN sede s ON c.id_sede_cursofk=s.id_sede
        INNER JOIN periodo p ON c.id_periodo_cursofk=p.id_periodo
        INNER JOIN programa pro ON c.id_programa_cursofk=pro.id_programa
        INNER JOIN horario h ON c.id_horario_cursofk=h.id_horario 
        INNER JOIN docente doc ON doc.id_docente=c.id_docentefk
        INNER JOIN modulo m ON m.id_modulo=c.id_modulofk
        
        ORDER BY id_curso DESC";
        $respuesta = $this->table($select);
        return $respuesta;
    }


    function ListarCursosDes()
    {
        $select = "SELECT id_curso,
        codigo_curso,
        id_sede_cursofk,
        nombre_sede,
        id_periodo_cursofk,
        periodo,
        id_programa_cursofk,
        nombre_programa,
        codigo_programa
        id_horario_cursofk,
        nombre_horario,
        dia_horario,
        estado_curso,
        fecha_creacion
        FROM curso c 
        INNER JOIN sede s ON c.id_sede_cursofk=s.id_sede
        INNER JOIN periodo p ON c.id_periodo_cursofk=p.id_periodo
        INNER JOIN programa pro ON c.id_programa_cursofk=pro.id_programa
        INNER JOIN horario h ON c.id_horario_cursofk=h.id_horario WHERE estado_curso='off' ORDER BY id_curso DESC";
        $respuesta = $this->table($select);
        return $respuesta;
    }


    //función guardar cursos
    function GuardarCurso($Rcodigo, $Rperiodo, $Rsede, $Rprograma, $Rhorario, $Rlink, $docente, $modulo)
    {
        $insert = "INSERT INTO curso (
            codigo_curso,
            id_periodo_cursofk,
            id_sede_cursofk,
            id_programa_cursofk,
            id_horario_cursofk,
            link_whatsaap_curso,
            estado_curso,
            id_modulofk,
            fecha_creacion,
            id_docentefk
        ) VALUES (
            :codigo_curso,
            :id_periodo_cursofk,
            :id_sede_cursofk,
            :id_programa_cursofk,
            :id_horario_cursofk,
            :link_whatsaap_curso,
            :estado_curso,
            :modulo,
            :fecha_creacion,
            :docente
        )";

        $params = array(
            ':codigo_curso' => $Rcodigo,
            ':id_periodo_cursofk' => $Rperiodo,
            ':id_sede_cursofk' => $Rsede,
            ':id_programa_cursofk' => $Rprograma,
            ':id_horario_cursofk' => $Rhorario,
            ':link_whatsaap_curso' => $Rlink,
            ':estado_curso' => "on",
            ':fecha_creacion' => $this->datetimenow(),
            ':docente' => $docente,
            ':modulo' => $modulo
        );
        $respuesta = $this->query($insert, $params);
        return $respuesta;
    }

    //funcion editar curso
    function EditarCurso($id_curso, $Rcodigo, $Rlink, $Rprograma, $Rsede, $Rhorario, $Rperiodo, $docente, $modulo)
    {
        $sql = "UPDATE curso SET 
        codigo_curso=:codigo,
        link_whatsaap_curso=:link,
        id_programa_cursofk=:programa,
        id_sede_cursofk=:sede,
        id_horario_cursofk=:horario,
        id_periodo_cursofk=:periodo,
        id_docentefk=:docente,  
        id_modulofk=:modulo   
        WHERE id_curso=:id_curso";
        $parametros = array(
            ":codigo" => $Rcodigo,
            ":link" => $Rlink,
            ":programa" => $Rprograma,
            ":sede" => $Rsede,
            ":horario" => $Rhorario,
            ":periodo" => $Rperiodo,
            ":docente" => $docente,
            ":modulo" => $modulo,
            ":id_curso" => $id_curso
        );
        $resultado = $this->query($sql, $parametros);
        return $resultado;
    }

    //funcion actualizar cambio de horario oferta
    function CambiarHorarioOferta($Eidcurso, $Ehorario)
    {
        $sql = "UPDATE ofertaprograma SET horario_ofertafk=:horario WHERE curso_ofertafk=:curso";
        $parametros = array(
            ":curso" => $Eidcurso,
            ":horario" => $Ehorario
        );
        $resultado = $this->query($sql, $parametros);
        return $resultado;
    }


    //funcion validar el cambio de horario del curso
    function ValidarCambioHorarioCurso($programa, $sede)
    {
        $select = "SELECT id_programa, id_sedefk from programa where id_programa=:id_programa AND id_sedefk=:id_sede";
        $parametros = array(
            ':id_programa' => $programa,
            ':id_sede' => $sede
        );
        $respuesta = $this->row($select, $parametros);
        return $respuesta;
    }

    function validarCode($Eidcurso, $Ecodigo, $Rperiodo, $docente)
    {
        $sql = 'SELECT UPPER(trim(codigo_curso)) as codigo_curso FROM curso WHERE UPPER(codigo_curso)=UPPER(:codigo) AND id_curso <> :id AND id_periodo_cursofk=:periodo AND id_docentefk=:docente';
        $parametros = array(
            ':id' => $Eidcurso,
            ':periodo' => $Rperiodo,
            ':docente' => $docente,
            ':codigo' => $Ecodigo
        );
        $respuesta = $this->row($sql, $parametros);
        return $respuesta;
    }

    //validar codigo del curso
    function ValidarCodigo($Rcodigo, $Rperiodo, $docente)
    {
        $select = "SELECT UPPER(trim(codigo_curso)) as codigo_curso FROM curso WHERE UPPER(codigo_curso)=UPPER(:codigo_curso) AND id_periodo_cursofk=:periodo AND id_docentefk=:docente";
        $parametros = array(
            ':codigo_curso' => $Rcodigo,
            ':periodo' => $Rperiodo,
            ':docente' => $docente,
        );
        $respuesta = $this->row($select, $parametros);
        return $respuesta;
    }

    // validar curso
    function ValidarCurso($Rperiodo, $Rsede, $Rprograma, $Rhorario)
    {
        $select = "SELECT trim(codigo_curso) as codigo_curso, id_periodo_cursofk, id_sede_cursofk, id_programa_cursofk, id_horario_cursofk FROM curso WHERE id_periodo_cursofk = :periodo AND id_sede_cursofk=:sede AND id_programa_cursofk=:programa AND id_horario_cursofk=:horario ORDER BY codigo_curso";
        $parametros = array(
            ':periodo' => $Rperiodo,
            ':sede' => $Rsede,
            ':programa' => $Rprograma,
            ':horario' => $Rhorario
        );
        $respuesta = $this->row($select, $parametros);
        return $respuesta;
    }

    //funcion parda cargar los cursos ofertados 
    function CargarCursosOferta($Rperiodos, $Rsedes, $Rprogramas, $Rhorarios)
    {
        $select = "SELECT id_curso as cod,
        codigo_curso as nombre,
        id_periodo_cursofk,
        id_sede_cursofk,
        id_programa_cursofk,
        id_horario_cursofk,
        estado_curso 
        FROM curso 
        WHERE id_periodo_cursofk=:id_periodo_cursofk AND id_sede_cursofk=:id_sede_cursofk AND id_programa_cursofk=:id_programa_cursofk AND id_horario_cursofk=:id_horario_cursofk ORDER BY codigo_curso ASC";
        $parametros = array(
            ':id_periodo_cursofk' => $Rperiodos,
            ':id_sede_cursofk' => $Rsedes,
            ':id_programa_cursofk' => $Rprogramas,
            ':id_horario_cursofk' => $Rhorarios
        );
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }
    //fin funcion 

    //funcion editar el estado de las ofertas
    function EditarEstadoCurso($codigo, $estado)
    {
        $sql = "UPDATE curso SET estado_curso = :estado WHERE id_curso = :id_curso";
        $parametros = array(':id_curso' => $codigo, ':estado' => $estado);
        $resultado = $this->query($sql, $parametros);
        return $resultado;
    }
    //fin funcion

    //funcion para cargar los curso por programas academicos para la carga academcia
    function CargarCursoCargaAcademica($Rsedes, $Rprogramas, $Rhorarios)
    {
        $select = "SELECT id_curso AS cod,
        IF( COUNT(*) IS NULL OR codigo_curso = '', 'No hay curso', CONCAT(codigo_curso,'(',COUNT(*),')')) AS nombre,
        id_sede_cursofk,
        id_programa_cursofk,
        id_horario_cursofk,
        id_periodo_cursofk,
        id_cursofk,
        estado_curso 
        FROM curso c INNER JOIN matricula_curso mc ON c.id_curso=mc.id_cursofk
        WHERE id_sede_cursofk=:id_sede_cursofk AND id_programa_cursofk=:id_programa_cursofk AND id_horario_cursofk=:id_horario_cursofk AND estado_curso='on' ORDER BY codigo_curso ASC";
        $parametros = array(
            ':id_sede_cursofk' => $Rsedes,
            ':id_programa_cursofk' => $Rprogramas,
            ':id_horario_cursofk' => $Rhorarios
        );
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }
    //fin funcion



    //funcion parda cargar los cursos
    function CargarCursoCargaAcademicas($Rsedes, $Rprogramas, $Rhorarios)
    {
        $select = "SELECT id_curso as cod,
        codigo_curso as nombre,
        id_periodo_cursofk,
        id_sede_cursofk,
        id_programa_cursofk,
        id_horario_cursofk,
        estado_curso 
        FROM curso 
        WHERE id_sede_cursofk=:id_sede_cursofk AND id_programa_cursofk=:id_programa_cursofk AND id_horario_cursofk=:id_horario_cursofk ORDER BY codigo_curso ASC";
        $parametros = array(
            ':id_sede_cursofk' => $Rsedes,
            ':id_programa_cursofk' => $Rprogramas,
            ':id_horario_cursofk' => $Rhorarios
        );
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }
    //fin funcion para cargar los cursos que esta en oferta academica
    function CargarCursoCargaAcademicasOferta($Rsedes, $Rprogramas, $Rhorarios)
    {
        $select = "SELECT curso_ofertafk AS cod,
        codigo_curso AS nombre,
        periodo_ofertafk,
        sede_ofertafk,
        programa_ofertafk,
        horario_ofertafk,
        estado_curso 
        FROM ofertaprograma op 
        INNER JOIN curso c ON op.curso_ofertafk=c.id_curso
        WHERE id_sede_cursofk=:sede AND id_programa_cursofk=:programa AND id_horario_cursofk=:horario 
        GROUP BY id_curso";
        $parametros = array(
            ':sede' => $Rsedes,
            ':programa' => $Rprogramas,
            ':horario' => $Rhorarios
        );
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }

    //funcion para abrir curso ofertado
    function Abrircurso($idcurso)
    {
        $sql = "UPDATE curso SET valor_registro =:valor WHERE id_curso = :id_curso";
        $parametros = array(
            ":id_curso" => $idcurso,
            ":valor" => '2'
        );
        $resultado = $this->query($sql, $parametros);
        return $resultado;
    }

    //funcion para cargar todos los programas
    function CargarSedesProgramas($sede, $programa)
    {
        $select = "SELECT id_programa, nombre_programa, id_sedefk
        FROM programa WHERE id_sedefk=:sede AND id_programa=:programa
        ORDER BY nombre_programa";
        $parametros = array(
            ":sede" => $sede,
            ":programa" => $programa
        );
        $resultado = $this->query($select, $parametros);
        return $resultado;
    }
}
