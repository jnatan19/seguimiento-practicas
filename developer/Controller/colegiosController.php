<?php
session_start();
date_default_timezone_set("America/Bogota");
header('content-type: application/json; charset=utf-8');
require('../Models/Colegios.php');
$p = new Colegios();
if (isset($_GET['case'])) {
    $case = $_GET['case'];
}
//variables editar estado de los colegios
if (isset($_POST['codUsuario'])) {
    $codigo = $_POST['codUsuario'];
}
if (isset($_POST['estado'])) {
    $estado = $_POST['estado'];
}
//fin variables editar estado de los colegios

//variables para editar y actualizar la informacion de colegio
if (isset($_POST['idcolegio'])) {
    $idcolegio = $_POST['idcolegio'];
}
if (isset($_POST['Enombrecolegio'])) {
    $Enombrecolegio = $_POST['Enombrecolegio'];
}


//variables para registrar la info de los colegio    
if (isset($_POST['RnombreColegio'])) {
    $RnombreColegio = $_POST['RnombreColegio'];
}
if (isset($_POST['abreviatura_colegio'])) {
    $abreviatura_colegio = $_POST['abreviatura_colegio'];
}


$createtable = array(
    'data' => array()
);
switch ($case) {
        //case para listar todos los periodos
    case 'ListarColegio':
        $table = $p->ListarColegio();
        $j = 1;
        foreach ($table as $datarow => $data) {
            if ($data['estado_colegio'] == 'on') {
                $estado = '<div class="label label-success boton" onclick="confirmar(' . $data["id_colegio"] . ',\'off\')" title="¿Deshabilitar?">Habilitado</div>';
            } else if ($data['estado_colegio'] == 'off') {
                $estado = '<div class="label label-danger boton" onclick="confirmar(' . $data["id_colegio"] . ',\'on\')" title="¿Habilitar?">Deshabilitado</div>';
            } else {
                $estado = '<div class="label label-danger boton" onclick="confirmar(' . $data["id_colegio"] . ',\'on\')" title="¿Restaurar?">Error</div>';
            }
            $edit = '<div class="label label-warning boton" onclick="ModalEditarColegio(' . $data['id_colegio'] . ',\'' . strtoupper($data['nombre_colegio']) . '\',\'' . strtoupper($data['abreviatura_colegio']) . '\')">Editar</div>';

            

            $opcion = $edit;
            
            array_push($createtable['data'], array(
                $j,
                ucwords(strtolower($data['nombre_colegio'])),
                strtoupper($data['abreviatura_colegio']),
                $estado,
                $opcion
            ));
            $j++;
        }
        $response = json_encode($createtable);
        break;
        //fin case

        //case para editar el estado de los colegios
    case 'EditarEstadoColegio':
        $query = $p->EditarEstadoColegio($codigo, $estado);
        if ($query) {
            $response = json_encode(array("success" => true));
        } else {
            $response = json_encode(array("success" => false, "mensaje" => "No se ha podido actualizar la información. Por favor intentelo de nuevo"));
        }
        break;
        //fin case

        //case para editar y actualizar colegio
    case 'ActualizarColegio':
        $query = $p->ActualizarColegio($idcolegio, $Enombrecolegio, $abreviatura_colegio);
        if ($query) {
            $response = json_encode(array("success" => true));
        } else {
            $response = json_encode(array("success" => false, "mensaje" => "No se ha podido actualizar la informaciñon. Intentelo de nuevo."));
        }

        break;
        //fin case

        //case para registrar la información de colegios
    case 'RegistrarColegio':
        $validarp = $p->ValidarColegio($RnombreColegio);

        if ($validarp == '') {
            $query = $p->RegistrarColegio($RnombreColegio, $abreviatura_colegio);

            if ($query) {
                $response = json_encode(array("success" => true));
            } else {
                $response = json_encode(array("success" => false, "mensaje" => "No se ha podido registrar. Intentelo de nuevo."));
            }
        } else {
            $response = json_encode(array("success" => false, "mensaje" => "El colegio que intenta crear se encuentra registrado en la base de datos, verifique los datos de entrada por favor"));
        }
        break;
        //fin case para registrar la información de los periodos
}
echo $response;
