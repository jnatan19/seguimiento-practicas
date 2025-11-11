<?php
require_once('../Config/PDOconn.php');
class Colegios extends db
{

    //función sql para listar todos los colegios
    public function ListarColegio()
    {
        $select = "SELECT id_colegio, nombre_colegio, abreviatura_colegio, estado_colegio FROM colegio ORDER BY nombre_colegio ASC";
        $resultado = $this->table($select);
        return $resultado;
    }


    //función  para la sentencia sql de editar el estado de los colegios
    public function EditarEstadoColegio($codigo, $estado)
    {

        $sql = "UPDATE colegio SET estado_colegio = :estado WHERE id_colegio = :id_colegio";
        $parametros = array(':id_colegio' => $codigo, ':estado' => $estado);
        $resultado = $this->query($sql, $parametros);
        return $resultado;
    }

    // función sql para actualizar info de colegios

    public function ActualizarColegio($id, $nombre, $abreviatura)
    {
        $update = "UPDATE colegio SET nombre_colegio=:nombre, abreviatura_colegio=:abreviatura   WHERE id_colegio = :id";
        $params = array(
            ':id' => $id,
            ':nombre' => $nombre,
            ':abreviatura' => $abreviatura
        );
        $resultado = $this->query($update, $params);
        return $resultado;
    }


    // función sql para validar nombre del colegio
    public function ValidarColegio($nombre)
    {
        $select = "SELECT nombre_colegio FROM  colegio WHERE  nombre_colegio = :nombre_colegio";
        $params = array(':nombre_colegio' => $nombre);
        $resultado = $this->row($select, $params);
        return $resultado;
    }


    // función sql para registrar colegios
    public function RegistrarColegio($Rnombre, $abreviatura)
    {
        $insert = "INSERT INTO colegio (nombre_colegio,abreviatura_colegio,estado_colegio)
        VALUES  (:nombre_colegio,:abreviatura,:estado_colegio)";
        $params =  array(
            ':nombre_colegio' => $Rnombre,
            ':abreviatura' => $abreviatura,
            ':estado_colegio' => 'on'
        );
        $resultado = $this->query($insert, $params);
        return $resultado;
    }
}
