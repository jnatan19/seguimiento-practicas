<?php
session_start();
date_default_timezone_set("America/Bogota");
header('content-type: application/json; charset=utf-8');

if (isset($_GET['case'])) {
    $case = $_GET['case'];
}

// variables para gestionarroles.php
if (isset($_POST['nombre_rol'])) {
    $nombre_rol = $_POST['nombre_rol'];
}
if (isset($_POST['estado_rol'])) {
    $estado_rol = $_POST['estado_rol'];
}
if (isset($_POST['codrol'])) {
    $codrol = $_POST['codrol'];
}
if (isset($_POST['codusuario'])) {
    $codusuario = $_POST['codusuario'];
}
if (isset($_POST['estado'])) {
    $estado = $_POST['estado'];
}

$createtable = array(
    'data' => array()
);

require('../Models/Roles.php');


//Creación de objetos
$re = new Roles();


switch ($case) {
        /************************  procesos para gestionarrol.php ****************************/
    case 'loadRoles':
        $table = $re->LoadRoles();
        $i = 1;
        foreach ($table as $datarow => $data) {

            if ($data["estado_rol"] == 'on') {
                $estado = '<div class="label label-success boton" title="DESHABILITAR" onclick="feditEstado(' . $data["codigo_rol"] . ',\'off\')">HABILITADO</div>';
            } else {
                $estado = '<div class="label label-warning boton" title="HABILITAR" onClick="feditEstado(' . $data["codigo_rol"] . ', \'on\')">INHABILITADO</div>';
            }
            $edit = '<div class="label label-warning boton" onclick="fmodalEditar(' . $data["codigo_rol"] . ',\'' . $data["nombre_rol"] . '\', \'' . $data["estado_rol"] . '\')">Editar</div>';

            $options = $edit;

            array_push($createtable['data'], array(
                $i,
                $data["nombre_rol"],
                //$data["menus"],
                $estado,
                $options
            ));
            $i++;
        }
        $json = json_encode($createtable);
        break;

    case 'editItemRol':
        $query = $re->editRol($nombre_rol, $estado_rol, $codrol);

        if ($query) {
            $json = json_encode(array("success" => true));
        } else {
            $json = json_encode(array("success" => false, "mensaje" => "No se Actualizó la información. Por favor, intentelo de nuevo"));
        }
        break;

    case 'buscarRol':
        $table = $re->BuscarRol($nombre_menu, $where);
        $i = 1;

        foreach ($table as $datarow => $data) {
            if ($data["estado_rol"] == 'on') {
                $estado = 'Habilitado';
            } else if ($data["estado_rol"] == 'off') {
                $estado = 'Inhabilitado';
            } else {
                $estado = 'Error';
            }

            $edit = '<div class="col mdc-button mdc-ripple-upgraded no-padding" data-mdc-auto-init="MDCRipple" onclick="fmodalEditar(' . $data["codigo_rol"] . ', \'' . $data["nombre_rol"] . '\', \'' . $data["estado_rol"] . '\')"><i class="material-icons">mode_edit</i></div>';
            $options = $edit;

            array_push($createtable['data'], array($i, $data["nombre_rol"], $data["menus"], $estado, $options));
            $i++;
        }
        $json = json_encode($createtable);
        break;

    case 'editEstadoRoles':
        $query = $re->EditarEstadoRoles($codusuario, $estado);
        if ($query) {
            $json = json_encode(array("success" => true));
        } else {
            $json = json_encode(array("success" => false, "mensaje" => "No se Actualizó la información. Por favor, intentelo de nuevo"));
        }
        break;
        /************************  FIN procesos para gestionarroles.php ****************************/
}
echo $json;
