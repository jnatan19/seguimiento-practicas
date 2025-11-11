<?php
require_once('../Config/PDOconn.php');
class  EliminacionDefinitiva extends db
{
    function asistencia($id) {
        $sql = "DELETE FROM asistencia WHERE id_matriculacursofk=:id";
        $valores = array(
            ":id" => $id
        );
        $resp = $this->query($sql, $valores);
        return $resp;
    }

    function notas($id) {
        $sql = "DELETE FROM notas WHERE id_nota_matriculacursofk=:id";
        $valores = array(
            ":id" => $id
        );
        $resp = $this->query($sql, $valores);
        return $resp;
    }

    function bsestudiante($id) {
        $sql = "DELETE FROM bsestudiante WHERE bae_idinscripcionfk=:id";
        $valores = array(
            ":id" => $id
        );
        $resp = $this->query($sql, $valores);
        return $resp;
    }

    function bsretiro($id) {
        $sql = "DELETE FROM bsretiro WHERE id_bsinscripcionfk=:id";
        $valores = array(
            ":id" => $id
        );
        $resp = $this->query($sql, $valores);
        return $resp;
    }

    function detalle_carga($id) {
        $sql = "DELETE FROM detalle_carga WHERE id_detalle_carga_estfk=:id";
        $valores = array(
            ":id" => $id
        );
        $resp = $this->query($sql, $valores);
        return $resp;
    }

    function hvestudiante($id) {
        $sql = "DELETE FROM hvestudiante WHERE id_hvinscripcionfk=:id";
        $valores = array(
            ":id" => $id
        );
        $resp = $this->query($sql, $valores);
        return $resp;
    }

    function matricula($id) {
        $sql = "DELETE FROM matricula WHERE id_matricula_inscripcionfk=:id";
        $valores = array(
            ":id" => $id
        );
        $resp = $this->query($sql, $valores);
        return $resp;
    }

    function inscripcion($id) {
        $sql = "DELETE FROM inscripcion WHERE id_inscripcion=:id";
        $valores = array(
            ":id" => $id
        );
        $resp = $this->query($sql, $valores);
        return $resp;
    }

    function buscarEstudiante($input)
    {
        $sql = "SELECT * FROM inscripcion i 
        INNER JOIN colegio c ON c.id_colegio=i.id_colegiofk 
        WHERE 
        identificacion LIKE :valor OR 
        nombre_estudiante LIKE :valor OR 
        nombre_dos_estudiante LIKE :valor OR 
        apellido_estudiante LIKE :valor OR 
        apellido_dos_estudiante LIKE :valor OR 
        celular_estudiante LIKE :valor OR 
        nombre_acudiente LIKE :valor OR 
        celular_acudiente LIKE :valor OR 
        email_estudiante LIKE :valor OR 
        nombre_colegio LIKE :valor OR 
        abreviatura_colegio LIKE :valor OR 
        CONCAT(nombre_estudiante,' ',nombre_dos_estudiante) LIKE :valor OR 
        CONCAT(nombre_dos_estudiante,' ',nombre_estudiante) LIKE :valor OR 
        CONCAT(apellido_estudiante,' ',apellido_dos_estudiante) LIKE :valor OR 
        CONCAT(apellido_dos_estudiante,' ',apellido_estudiante) LIKE :valor OR 
        CONCAT(nombre_estudiante,' ',apellido_estudiante) LIKE :valor OR 
        CONCAT(apellido_estudiante,' ',nombre_estudiante) LIKE :valor OR 
        CONCAT(nombre_estudiante,' ',nombre_dos_estudiante,' ',apellido_estudiante,' ',apellido_dos_estudiante) LIKE :valor OR 
        CONCAT(apellido_dos_estudiante,' ',apellido_estudiante,' ',nombre_estudiante,' ',nombre_dos_estudiante) LIKE :valor 
        LIMIT 40";
        $valor = array(
            ":valor" => '%' . $input . '%'
        );
        $resp = $this->table($sql, $valor);
        return $resp;
    }
}
