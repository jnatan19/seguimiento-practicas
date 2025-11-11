<?php
// preinscripcion modelo
require_once('../Config/PDOconn.php');
class Preinscripcion extends db
{
    function eliminarPreinscripcion($id_sujeto)
    {
        $delete = "DELETE FROM preinscripcion WHERE id_preinscripcion=:id_preinscripcion";
        $parametros = array(':id_preinscripcion' => $id_sujeto);
        $resultado = $this->query($delete, $parametros);
        return $resultado;
    }
    function listarAreas()
    {
        $sql = "SELECT nombre_programa_preinscripcion AS nombre_area, id_tabla AS id_area FROM programa_preinscripcion WHERE estado_programa_preinscripcion='on' ORDER BY nombre_programa_preinscripcion ASC;";
        $resultado = $this->table($sql);
        return $resultado;
    }
    function listarTiposIdentidad()
    {
        $sql = "SELECT id_tipo as cod,nombre_completo as nombre FROM tipo_identidad ORDER BY nombre_identidad;";
        $resultado = $this->table($sql);
        return $resultado;
    }
    //función para el registro de  la prematricula
    function Enviardatos($txtRegistroIdentificacion, $txtRegistroNombreEstudiante, $txtRegistroCelular, $txtRegistroaArea1, $txtRegistroaArea2, $txtRegistroEmail, $txtRegistroMedio)
    {
        $insert = "INSERT INTO preinscripcion (
            pre_identidad,
            pre_nombre,
            pre_celular,
            pre_opcion1,
            pre_opcion2,
            pre_idmediofk,
            pre_fecha,
            pre_email,
            pre_estado
        )VALUES(
            :pre_identidad,
            :pre_nombre,
            :pre_celular,
            :pre_opcion1,
            :pre_opcion2,
            :pre_idmediofk,
            :pre_fecha,
            :pre_email,
            :pre_estado
        )";
        $params = array(
            ':pre_identidad' => $txtRegistroIdentificacion,
            ':pre_nombre' => $txtRegistroNombreEstudiante,
            ':pre_celular' => $txtRegistroCelular,
            ':pre_opcion1' => $txtRegistroaArea1,
            ':pre_opcion2' => $txtRegistroaArea2,
            ':pre_idmediofk' => $txtRegistroMedio,
            ':pre_fecha' => $this->datetimeNow(),
            ':pre_estado' => '1',
            ':pre_email' => $txtRegistroEmail
        );
        $respuesta = $this->query($insert, $params);
        return $respuesta;
    }
    //fin función para insertar estudiantes
    //funcion para busquedas de estudiantes matriculados por medio de entrada asesor
    function BuscarPreinscripcionMedioAsesor($txtRegistroIdentificacion)
    {
        $select = "SELECT 
            id_preinscripcion,
            CONCAT(nombre_identidad,' ',pre_identidad) AS pre_identidad,
            UPPER(CONCAT(pre_nombre,' ',pre_nombre_dos,' ',pre_apellido_uno,' ',pre_apellido_dos)) AS pre_nombre,
            pre_idmediofk,
            origen_medio,
            estado_medio,
            UPPER(nombres_usuario) AS nombre_actividad
        FROM preinscripcion p
            INNER JOIN medio_entrada  me  ON p.pre_idmediofk=me.id_medio
            INNER JOIN entrada_asesor ea  ON me.id_medio=ea.id_asesor_mediofk
            INNER JOIN usuario        us  ON ea.id_asesor_asesorfk=us.codigo_usu
            INNER JOIN tipo_identidad tipo ON tipo.id_tipo=p.pre_tipo_identidadfk
        WHERE pre_identidad=:identificacion";
        $parametros = array(':identificacion' => $txtRegistroIdentificacion);
        $resultado = $this->row($select, $parametros);
        return $resultado;
    }
    //////funcion para busquedas de estudiantes inscritos por medio de entrada interna
    function BuscarPreinscripcionMedioInterno($txtRegistroIdentificacion)
    {
        $select = "SELECT 
            id_preinscripcion,
            CONCAT(nombre_identidad,' ',pre_identidad) AS pre_identidad,
            UPPER(CONCAT(pre_nombre,' ',pre_nombre_dos,' ',pre_apellido_uno,' ',pre_apellido_dos)) AS pre_nombre,
            pre_idmediofk,
            origen_medio,
            nombre_actividad
        FROM preinscripcion p
            INNER JOIN medio_entrada   me  ON p.pre_idmediofk=me.id_medio
            INNER JOIN entrada_interna ei  ON me.id_medio=ei.id_interna_mediofk
            INNER JOIN actividad       a   ON ei.id_interna_actividadfk=a.id_actividad
            INNER JOIN tipo_identidad tipo ON tipo.id_tipo=p.pre_tipo_identidadfk
        WHERE id_preinscripcion=:identificacion";
        $parametros = array(':identificacion' => $txtRegistroIdentificacion);
        $resultado = $this->row($select, $parametros);
        return $resultado;
    }

    // funcion para la busqueda del asesor 
    function BusquedaAsesorPreinscripcion($txtRegistroAsesor)
    {
        $select = "SELECT 
            id_asesor_mediofk,
            id_asesor_asesorfk,
            email,
            nombres_usuario,
            estado
        FROM entrada_asesor ea 
            INNER JOIN usuario u ON id_asesor_asesorfk=u.codigo_usu
        WHERE id_asesor_asesorfk=:asesor";
        $parametros = array(':asesor' => $txtRegistroAsesor);
        $resultado = $this->row($select, $parametros);
        return $resultado;
    }
    function verArea($data)
    {
        $sql = "SELECT nombre_programa AS nombre_programa FROM programa where id_programa = $data";
        $respuesta = $this->row($sql);
        return $respuesta;
    }
    function ListarPreinscripcionEspecifico($cole)
    {
        $sql = "SELECT 
        id_preinscripcion, 
        nombre_identidad, 
        pre_tipo_identidadfk,
        pre_identidad,
        trim(UPPER(CONCAT(pre_nombre,' ',pre_nombre_dos,' ',pre_apellido_uno,' ',pre_apellido_dos))) AS pre_nombre,
        trim(pre_nombre) AS pre_nombre_uno, 
        trim(pre_nombre_dos) AS pre_nombre_dos, 
        trim(pre_apellido_uno) AS pre_apellido_uno, 
        trim(pre_apellido_dos) AS pre_apellido_dos, 
        pre_celular, 
        pre_email, 
        pre_curso, 
        pre_opcion1, 
        pre_opcion2, 
        cole.id_colegio AS id_colegio, 
        UPPER(cole.nombre_colegio) AS colegio, 
        UPPER(abreviatura_colegio) AS breve_colegio,
        pre_fecha, 
        pre_idmediofk, 
        UPPER(m.nombres_usuario) AS nombres_usuario, 
        pre_estado, 
        pre_estado AS valor_estado, 
        CASE 
            WHEN  pre_estado='0' THEN 'SIN ESTADO'
            WHEN  pre_estado='1' THEN 'INSCRITO'
            WHEN  pre_estado='2' THEN 'NO INTERESADO'   
        END AS pre_estado 
        FROM preinscripcion p 
        INNER JOIN usuario m ON p.pre_idmediofk=m.codigo_usu 
        INNER JOIN colegio cole ON cole.id_colegio=p.pre_colegio 
        INNER JOIN tipo_identidad tipo ON tipo.id_tipo=p.pre_tipo_identidadfk 
        WHERE cole.id_colegio=:cole 
        ORDER BY pre_nombre ASC";
        $parametros = array(':cole' => $cole);
        $respuesta = $this->table($sql, $parametros);
        return $respuesta;
    }
    //funcion para listar todas las preinscripciones de interesesados 
    function ListarPreinscripcion()
    {
        $sql = "SELECT 
        id_preinscripcion, 
        nombre_identidad, 
        pre_tipo_identidadfk, 
        pre_identidad, 
        UPPER(CONCAT(pre_nombre,' ',pre_nombre_dos,' ',pre_apellido_uno,' ',pre_apellido_dos)) AS pre_nombre, 
        trim(pre_nombre) AS pre_nombre_uno, 
        trim(pre_nombre_dos) AS pre_nombre_dos, 
        trim(pre_apellido_uno) AS pre_apellido_uno, 
        trim(pre_apellido_dos) AS pre_apellido_dos, 
        pre_celular, 
        pre_email, 
        pre_curso, 
        pre_opcion1, 
        pre_opcion2,  
        cole.id_colegio AS id_colegio, 
        UPPER(cole.nombre_colegio) AS colegio, 
        UPPER(abreviatura_colegio) AS breve_colegio,
        pre_fecha, 
        pre_idmediofk, 
        UPPER(m.nombres_usuario) AS nombres_usuario, 
        pre_estado, 
        pre_estado AS valor_estado, 
        CASE 
            WHEN  pre_estado='0' THEN 'SIN ESTADO'
            WHEN  pre_estado='1' THEN 'INSCRITO'
            WHEN  pre_estado='2' THEN 'NO INTERESADO'                              
        END AS pre_estado 
        FROM preinscripcion p 
        INNER JOIN usuario m ON p.pre_idmediofk=m.codigo_usu 
        INNER JOIN colegio cole ON cole.id_colegio=p.pre_colegio 
        INNER JOIN tipo_identidad tipo ON tipo.id_tipo=p.pre_tipo_identidadfk 
        ORDER BY pre_nombre ASC";
        $respuesta = $this->table($sql);
        return $respuesta;
    }

    function colegiosPreinscripcion()
    {
        $sql = "SELECT 
        p.pre_colegio AS cod,
        UPPER(cole.nombre_colegio) AS nombre
        FROM preinscripcion p 
        INNER JOIN usuario m ON p.pre_idmediofk=m.codigo_usu
        INNER JOIN colegio cole ON cole.id_colegio=p.pre_colegio
        GROUP BY p.pre_colegio ORDER BY cole.nombre_colegio";
        $respuesta = $this->table($sql);
        return $respuesta;
    }

    function EnviarEmailAsesor($txtidpreinscripcion)
    {
        $sql = "SELECT 
            id_preinscripcion,
            CONCAT(nombre_identidad,' ',pre_identidad) AS pre_identidad,
            UPPER(CONCAT(pre_nombre,' ',pre_nombre_dos,' ',pre_apellido_uno,' ',pre_apellido_dos)) AS pre_nombre,
            pre_celular,
            pre_opcion1,
            pre_opcion2,
            pre_fecha,
            pre_idmediofk,
            pre_email,
            id_asesor_asesorfk,
            origen_medio,
            nombres_usuario,
            email,
            pre_estado,
            pre_estado AS valor_estado,
            CASE  
                WHEN  pre_estado='1' THEN 'INTERESADO' 
                WHEN  pre_estado='2' THEN 'NO INTERESADO'
                WHEN  pre_estado='3' THEN 'CONTACTADO'
                WHEN  pre_estado='4' THEN 'NO CONTACTADO'
                WHEN  pre_estado='5' THEN 'IMPOSIBLE DE CONTACTAR'
            END AS pre_estado     
        FROM preinscripcion p 
            INNER JOIN medio_entrada      m   ON p.pre_idmediofk=m.id_medio
            INNER JOIN entrada_asesor     ea  ON m.id_medio=id_asesor_mediofk
            INNER JOIN usuario            u   ON ea.id_asesor_asesorfk=u.codigo_usu
            INNER JOIN tipo_identidad tipo ON tipo.id_tipo=p.pre_tipo_identidadfk
        WHERE id_preinscripcion=:id ORDER BY pre_nombre ASC";
        $parametros = array(':id' => $txtidpreinscripcion);
        $resultado = $this->row($sql, $parametros);
        return $resultado;
    }
}
