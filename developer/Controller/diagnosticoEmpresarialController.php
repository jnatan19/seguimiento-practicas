<?php
session_start();
date_default_timezone_set("America/Bogota");
header('content-type: application/json; charset=utf-8');
require('../Models/DiagnosticoEmpresa.php');

$DEmpresa = new DiagnosticoEmpresa();
if (isset($_GET['case'])) {
    $case = $_GET['case'];
}

if (isset($_POST['pregunta'])) {
    $pregunta = $_POST['pregunta'];
}

if (isset($_POST['respuesta'])) {
    $respuesta = $_POST['respuesta'];
}

if (isset($_POST['name_elemento'])) {
    $name_elemento = $_POST['name_elemento'];
}

if (isset($_POST['buscador_empresa'])) {
    $buscador_empresa = $_POST['buscador_empresa'];
}

switch ($case) {
    case 'buscarDatos':
        $tabla = $DEmpresa->buscarDatos();
        $tablaSalida = array();
        if (count($tabla) > 0) {
            foreach ($tabla as $datarow => $info) {
                $parametro = $info['pregunta'];
                $respuestaSi_paso1 = $DEmpresa->conteoRespuestaSI($parametro);
                $respuestaSi_paso2 = $respuestaSi_paso1['responde_si'];
                if ($respuestaSi_paso2 == null) {
                    $respuestaSi_paso2 = "0";
                }
                $respuestaNo_paso1 = $DEmpresa->conteoRespuestasNO($parametro);
                $respuestaNo_paso2 = $respuestaNo_paso1['responde_no'];
                if ($respuestaNo_paso2 == null) {
                    $respuestaNo_paso2 = "0";
                }
                $respuestaTramite_paso1 = $DEmpresa->conteoRespuestasTramite($parametro);
                $respuestaTramite_paso2 = $respuestaTramite_paso1['responde_tramite'];
                if ($respuestaTramite_paso2 == null) {
                    $respuestaTramite_paso2 = "0";
                }
                $respuestaImplementarlo_paso1 = $DEmpresa->conteoRespuestasImplementarlo($parametro);
                $respuestaImplementarlo_paso2 = $respuestaImplementarlo_paso1['implementar'];
                if ($respuestaImplementarlo_paso2 == null) {
                    $respuestaImplementarlo_paso2 = "0";
                }
                array_push($tablaSalida, array("PREGUNTA" => $parametro, "SI" => $respuestaSi_paso2, "NO" => $respuestaNo_paso2, "TRAMITE" => $respuestaTramite_paso2, "IMPLEMENTAR" => $respuestaImplementarlo_paso2));
            }
            $json = json_encode(array("success" => true, "datos" => $tablaSalida));
        } else {
            $json = json_encode(array("success" => false, "datos" => []));
        }

        break;
    case 'guardarRespuestas':
        $empresa = $_SESSION['IN_codigo_usuCA'];
        $buscar = $DEmpresa->buscarRespuesta($empresa, $pregunta);
        if ($buscar == "") {
            $meter = $DEmpresa->insertarRespuesta($empresa, $pregunta, $respuesta, $name_elemento);
            if ($meter) {
                $json = json_encode(array("success" => true, "mensaje" => "Pregunta guardada"));
            } else {
                $json = json_encode(array("success" => false, "mensaje" => "Problemas de conexion"));
            }
        } else {
            $Update = $DEmpresa->updateRespuesta($empresa, $pregunta, $respuesta, $name_elemento);
            if ($Update) {
                $json = json_encode(array("success" => true, "mensaje" => "Pregunta actualizada"));
            } else {
                $json = json_encode(array("success" => false, "mensaje" => "Problemas de conexion"));
            }
        }
        break;
    case 'buscarPreguntasHechas':
        $empresa = $_SESSION['IN_codigo_usuCA'];
        if (isset($_POST['selector_empresa'])) {
            $empresa = $_POST['selector_empresa'];
        }
        $tabla = $DEmpresa->buscarPreguntasHechas($empresa);
        if (count($tabla) > 0) {
            $json = json_encode(array("success" => true, "mensaje" => "Hay", "datos" => $tabla));
        } else {
            $json = json_encode(array("success" => false, "mensaje" => "No hay", "datos" => $tabla));
        }
        break;
    case 'listarEmpresas':
        $tabla = $DEmpresa->listarEmpresas();
        $json = json_encode($tabla);
        break;
    case 'buscarPorCoincidencia':
        $resultado = $DEmpresa->buscarPorCoincidencia($buscador_empresa);
        if (count($resultado) > 0) {
            $json = json_encode(array("success" => true, "mensaje" => "Hay", "datos" => $resultado));
        } else {
            $json = json_encode(array("success" => false, "mensaje" => "No hay", "datos" => $resultado));
        }
        break;
    default:
        $json = json_encode(array("success" => false, "mensaje" => "Metodo no existe"));
        break;
}
echo $json;
