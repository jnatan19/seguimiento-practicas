<?php
require_once("../Config/PDOconn.php");

class  DiagnosticoEmpresa extends db
{
    public function buscarDatos()
    {
        $select = "SELECT de.pregunta FROM usuario usu INNER JOIN diagnostico_empresa de ON de.empresafk=usu.codigo_usu WHERE (de.respuesta='SI' or de.respuesta='NO' or de.respuesta='LE GUSTARIA IMPLEMENTARLO' or de.respuesta='EN TRAMITE') group by de.pregunta;";
        $respuesta = $this->table($select);
        return $respuesta;
    }
    public function conteoRespuestaSI($pregunta)
    {
        $select = "SELECT count(*) as responde_si FROM usuario usu INNER JOIN diagnostico_empresa de ON de.empresafk=usu.codigo_usu WHERE (de.respuesta='SI') and de.pregunta=:pregunta group by de.pregunta;";
        $params = array(":pregunta" => $pregunta);
        $respuesta = $this->row($select, $params);
        return $respuesta;
    }
    public function conteoRespuestasNO($pregunta)
    {
        $select = "SELECT count(*) as responde_no FROM usuario usu INNER JOIN diagnostico_empresa de ON de.empresafk=usu.codigo_usu WHERE (de.respuesta='NO') and de.pregunta=:pregunta group by de.pregunta;";
        $params = array(":pregunta" => $pregunta);
        $respuesta = $this->row($select, $params);
        return $respuesta;
    }

    public function conteoRespuestasTramite($pregunta)
    {
        $select = "SELECT count(*) as responde_tramite FROM usuario usu INNER JOIN diagnostico_empresa de ON de.empresafk=usu.codigo_usu WHERE (de.respuesta='EN TRAMITE') and de.pregunta=:pregunta group by de.pregunta;";
        $params = array(":pregunta" => $pregunta);
        $respuesta = $this->row($select, $params);
        return $respuesta;
    }
    public function conteoRespuestasImplementarlo($pregunta)
    {
        $select = "SELECT count(*) as implementar FROM usuario usu INNER JOIN diagnostico_empresa de ON de.empresafk=usu.codigo_usu WHERE (de.respuesta='LE GUSTARIA IMPLEMENTARLO') and de.pregunta=:pregunta group by de.pregunta;";
        $params = array(":pregunta" => $pregunta);
        $respuesta = $this->row($select, $params);
        return $respuesta;
    }
    public function buscarRespuesta($empresa, $pregunta)
    {
        $select = "SELECT * FROM diagnostico_empresa WHERE empresafk=:empresa AND pregunta=:pregunta";
        $params = array(':empresa' => $empresa, ':pregunta' => $pregunta);
        $res = $this->row($select, $params);
        return $res;
    }

    public function insertarRespuesta($empresa, $pregunta, $respuesta, $name_input)
    {
        $insert = "INSERT INTO diagnostico_empresa(empresafk, pregunta, respuesta, input_name) VALUES (:empresa,:pregunta,:respuesta,:input_name)";
        $params = array(':empresa' => $empresa, ':pregunta' => $pregunta, ':respuesta' => $respuesta, ':input_name' => $name_input);
        $res = $this->query($insert, $params);
        return $res;
    }
    public function updateRespuesta($empresa, $pregunta, $respuesta, $name_input)
    {
        $update = "UPDATE diagnostico_empresa SET empresafk=:empresa,pregunta=:pregunta,respuesta=:respuesta,input_name=:input_name WHERE empresafk=:empresa AND pregunta=:pregunta";
        $params = array(':empresa' => $empresa, ':pregunta' => $pregunta, ':respuesta' => $respuesta, ':input_name' => $name_input);
        $res = $this->query($update, $params);
        return $res;
    }
    public function buscarPreguntasHechas($empresa)
    {
        $select = "SELECT * FROM diagnostico_empresa WHERE empresafk=:empresa";
        $params = array(':empresa' => $empresa);
        $res = $this->table($select, $params);
        return $res;
    }
    public function listarEmpresas()
    {
        $select = "SELECT usu.codigo_usu,usu.nombres_usuario FROM usuario usu INNER JOIN diagnostico_empresa de ON de.empresafk=usu.codigo_usu WHERE codperfil_fk=11 GROUP BY usu.codigo_usu;";
        $res = $this->table($select);
        return $res;
    }
    public function buscarPorCoincidencia($valor)
    {
        $select = "SELECT usu.codigo_usu,usu.nombres_usuario FROM usuario usu INNER JOIN diagnostico_empresa de ON de.empresafk=usu.codigo_usu WHERE (usu.codperfil_fk=11) AND (usu.usuario LIKE :valor OR usu.nombres_usuario LIKE :valor) GROUP BY usu.codigo_usu LIMIT 4;";
        $params = array(":valor" => "%" . $valor . "%");
        $res = $this->table($select, $params);
        return $res;
    }
}
