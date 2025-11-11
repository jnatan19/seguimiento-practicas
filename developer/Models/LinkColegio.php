<?php
// LinkEnlaceColegio modelo
require_once('../Config/PDOconn.php');

class LinkColegio extends db {
    function editarProgramaPreinscripcion($id_programa, $nombre_programa){
        $sql ="UPDATE programa_preinscripcion SET nombre_programa_preinscripcion=:nombre WHERE id_tabla=:id";
        $parametros = array(
            ':nombre' => $nombre_programa,
            ':id' => $id_programa
        );
        $respuesta =$this->query($sql, $parametros);
        return $respuesta;
    }
    function agregarProgramaPreinscripcion($nombre_programa){
        $sql ="INSERT INTO programa_preinscripcion(nombre_programa_preinscripcion) VALUES (:nombre)";
        $parametros = array(
            ':nombre' => $nombre_programa
        );
        $respuesta =$this->query($sql, $parametros);
        return $respuesta;
    }
    function editarEstadoPrograma($id_programa, $estado_programa){
        $sql ="UPDATE programa_preinscripcion SET estado_programa_preinscripcion=:estado WHERE id_tabla=:id";
        $parametros = array(
            ':estado' => $estado_programa,
            ':id' => $id_programa
        );
        $respuesta =$this->query($sql, $parametros);
        return $respuesta;
    }
    function listarProgramasPreinscripcion(){
        $sql ="SELECT id_tabla, nombre_programa_preinscripcion, estado_programa_preinscripcion FROM programa_preinscripcion ORDER BY nombre_programa_preinscripcion;";
        $respuesta =$this->table($sql);
        return $respuesta;
    }
    function cargarColegios(){        
        $sql ="SELECT id_colegio AS cod, nombre_colegio AS nombre FROM colegio;";
        $respuesta =$this->table($sql);
        return $respuesta;
    }
    function cargarEncargadosArticulacion(){        
        $sql ="SELECT UPPER(nombres_usuario) AS nombre, codigo_usu AS cod FROM usuario
        WHERE codigo_usu=80 OR codperfil_fk=22 ORDER BY nombres_usuario;";
        $respuesta =$this->table($sql);
        return $respuesta;
    }
}