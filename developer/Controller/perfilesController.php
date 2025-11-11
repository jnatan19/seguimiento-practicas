<?php
session_start();
date_default_timezone_set("America/Bogota");
header('content-type: application/json; charset=utf-8');
//Llamados de clases

require('../Models/Perfiles.php');
require('../Models/Roles.php');
require('../Models/Login.php');
$instanciaLogin = new Login();
$instanciaPerfil = new Perfiles();
$instanciaRol = new Roles();


if (isset($_GET['case'])) {
    $case = $_GET['case'];
}

//variables perfiles
if (isset($_POST['codperfil'])) {
    $codperfil = $_POST['codperfil'];
}
if (isset($_POST['nombre_perfil'])) {
    $nombre_perfil = trim($_POST['nombre_perfil']);
}
if (isset($_POST['rol'])) {
    $rol_perfil = $_POST['rol'];
}
if (isset($_POST['estado_perfil'])) {
    $estado_perfil = $_POST['estado_perfil'];
}
if (isset($_POST['perfil'])) {
    $perfil = $_POST['perfil'];
}
if (isset($_POST['filtroCambio'])) {
    $filtroCambio = $_POST['filtroCambio'];
}
// FIN VARIABLE PERFILES

$createtable = array(
    'data' => array()
);
$user_agent = $_SERVER['HTTP_USER_AGENT'];
$ip         = $instanciaLogin->getRealIP();

switch ($case) {
    case 'buscarPerfil':
        $query = $instanciaPerfil->buscarPerfil($perfil);
        if ($query != "") {
            $json = json_encode(array("success" => true, "dato" => $query));
        } else {
            $json = json_encode(array("success" => false, 'mesaje' => "El perfil con codigo $perfil no existe"));
        }
        break;
    case 'elegirPerfil':

        $query = $instanciaPerfil->buscarPerfil($perfil);
        if ($query != "") {
            $_SESSION['IN_codperfil'] = $query['codigo_perfil'];
            $_SESSION['IN_nombre_perfil'] = ($query['nombre_perfil']);
            $_SESSION['IN_nombre_rol'] = $query['nombre_rol'];
            $_SESSION['FILTRO'] = $filtroCambio;
            $query = $instanciaLogin->auditoria($_SESSION['nombres'], $user_agent, $ip, $_SESSION['IN_nombre_perfil']);
            $json = json_encode(array("success" => true, 'mensaje' => "Perfil elegido"));
        } else {
            $json = json_encode(array("success" => false, 'mensaje' => "El perfil con codigo $perfil no existe"));
        }
        break;
        /************************ procesos para gestionarperfiles.php ****************************/
    case 'loadPerfiles':
        $table = $instanciaPerfil->LoadPerfiles();
        $i = 1;
        foreach ($table as $datarow => $data) {
            if ($data["estado_perfil"] == 'on') {
                $estado = '<div class="label label-success boton">HABILITADO</div>';
            } else if ($data["estado_perfil"] == 'off') {
                $estado = '<div class="label label-warning boton">INHABILITADO</div>';
            } else {
                $estado = '<div class="label label-danger boton">Error</div>';
            }

            $edit = '<div class="label label-warning boton" onclick="fmodalEditar(' . $data["codigo_perfil"] . ', \'' . $data["estado_perfil"] . '\')">Editar</div>';
            $options = $edit;
            array_push($createtable['data'], array(
                $i,
                $data["nombre_perfil"],
                $data["nombre_rol"],
                //$data["menus"], 
                $estado,
                $options
            ));
            $i++;
        }
        $json = json_encode($createtable);
        break;

    case 'editItemPerfil':
        $query = $instanciaPerfil->EditarPerfil($estado_perfil, $codperfil);
        if ($query) {
            $json = json_encode(array("success" => true));
        } else {
            $json = json_encode(array("success" => false, "mensaje" => "No se Actualizó la información. Por favor, intentelo de nuevo"));
        }
        break;


    case 'CargarPerfilDocente':
        $perfil = $instanciaPerfil->CargarPerfilDocente();
        $id_perfil = $perfil['codigo_perfil'];
        if ($perfil != '') {
            $json = json_encode(array("success" => true, 'CodigoPerfil' => $id_perfil));
        } else {

            $json = json_encode(array("success" => false, "mensaje" => "No se encontro perfil del docente"));
        }
        break;


    case 'CargarPerfilEstudiante':
        $perfil = $instanciaPerfil->CargarPerfilEstudiante();
        $id_perfil = $perfil['codigo_perfil'];

        if ($perfil != '') {

            $json = json_encode(array("success" => true, 'CodigoPerfil' => $id_perfil));
        } else {

            $json = json_encode(array("success" => false, "mensaje" => "No se encontro el perfil del estudiante"));
        }
        break;

    case 'loadRol':
        $table = $instanciaPerfil->LoadRol();
        $json = json_encode($table);
        break;

    case 'loadPerfilesSelect':
        $sql = "SELECT codigo_perfil as cod, nombre_perfil as nombres_usuario FROM perfiles WHERE estado_perfil = 'on' ORDER BY nombre_perfil ASC";
        // $table = table($sql);
        $json = json_encode($table);
        break;

    case 'insertItemPerfil':

        $row = $instanciaRol->insertRol($nombre_perfil);

        $rol = $instanciaRol->rol($nombre_perfil);
        $r = $rol["codigo_rol"];

        if ($row != '') {
            $validar = $instanciaPerfil->ValidarPerfil($nombre_perfil);
            if ($validar == '') {
                $query = $instanciaPerfil->InsertPerfil($r, $nombre_perfil, $estado_perfil);
                if ($query) {
                    $json = json_encode(array("success" => true));
                } else {
                    $json = json_encode(array("success" => false, "mensaje" => "Error al insertar Item de Perfil"));
                }
            } else {
                $json = json_encode(array("success" => false, "mensaje" => "Perfil ya se encuentra creado"));
            }
        } else {
            $json = json_encode(array("success" => false, "mensaje" => "Error al insertar Item de Rol"));
        }
        break;
    default:
        $json = json_encode(array("success" => false, "mensaje" => "El metodo $case no esta definido"));
        break;
        /************************ FIN procesos para gestionarmenu.php **************************/
}
echo $json;
