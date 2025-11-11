<?php
session_start();
date_default_timezone_set("America/Bogota");
header('content-type: application/json; charset=utf-8');
require('../Models/Programas.php');
$p = new Programas();
if (isset($_GET['case'])) {
    $case = $_GET['case'];
}
//variables editar estado de los programas
if (isset($_POST['codUsuario'])) {
    $codigo = $_POST['codUsuario'];
}
if (isset($_POST['estado'])) {
    $estado = $_POST['estado'];
}
if (isset($_POST['programamod'])) {
    $programamod            = $_POST['programamod'];
}
//variables para actualizar la información de los programas
if (isset($_POST['txtIdPrograma'])) {
    $txtIdPrograma          = $_POST['txtIdPrograma'];
}
if (isset($_POST['txtnombrePrograma'])) {
    $txtnombrePrograma = $_POST['txtnombrePrograma'];
}
if (isset($_POST['txtresolucionPrograma'])) {
    $txtresolucionPrograma  = $_POST['txtresolucionPrograma'];
}
if (isset($_POST['txtValorPrograma'])) {
    $txtValorPrograma       = $_POST['txtValorPrograma'];
}
if (isset($_POST['txtValorPension'])) {
    $txtValorPension        = $_POST['txtValorPension'];
}
if (isset($_POST['txtValorSeguro'])) {
    $txtValorSeguro         = $_POST['txtValorSeguro'];
}
if (isset($_POST['txtSelectAreaPrograma'])) {
    $txtSelectAreaPrograma  = $_POST['txtSelectAreaPrograma'];
}
if (isset($_POST['txtcodigoPrograma'])) {
    $txtcodigoPrograma      = $_POST['txtcodigoPrograma'];
}
if (isset($_POST['txtRealizapractica'])) {
    $txtRealizapractica     = $_POST['txtRealizapractica'];
}
if (isset($_POST['txtSeminario'])) {
    $txtSeminario           = $_POST['txtSeminario'];
}
if (isset($_POST['txtPractica'])) {
    $txtPractica            = $_POST['txtPractica'];
}
if (isset($_POST['txtdiplomado'])) {
    $txtRealizadiplomado    = $_POST['txtdiplomado'];
}
if (isset($_POST['txtmodulodiplomado'])) {
    $txtModulodiplomado     = $_POST['txtmodulodiplomado'];
}
if (isset($_POST['txtperfil'])) {
    $txtperfil             = $_POST['txtperfil'];
}


//fin variables para actualizar la información de los programas

//variables para registrar la información de los programas
if (isset($_POST['RnombrePrograma'])) {
    $RnombrePrograma = strtoupper($_POST['RnombrePrograma']);
}
if (isset($_POST['RresolucionPrograma'])) {
    $RresolucionPrograma = strtoupper($_POST['RresolucionPrograma']);
}
if (isset($_POST['RcodigoPrograma'])) {
    $RcodigoPrograma = $_POST['RcodigoPrograma'];
}
if (isset($_POST['RValorPrograma'])) {
    $RValorPrograma = $_POST['RValorPrograma'];
}
if (isset($_POST['RValorPension'])) {
    $RValorPension = $_POST['RValorPension'];
}
if (isset($_POST['RValorSeguro'])) {
    $RValorSeguro = $_POST['RValorSeguro'];
}
if (isset($_POST['Rrealizapractica'])) {
    $Rrealizapractica = $_POST['Rrealizapractica'];
}
if (isset($_POST['Rpractica'])) {
    $Rpractica = $_POST['Rpractica'];
}
if (isset($_POST['Rseminario'])) {
    $Rseminario = $_POST['Rseminario'];
}
if (isset($_POST['Rdiplomado'])) {
    $Rrealizadiplomado = $_POST['Rdiplomado'];
}
if (isset($_POST['Rmodulodiplomado'])) {
    $Rmodulodiplomado = $_POST['Rmodulodiplomado'];
}
if (isset($_POST['Rperfil'])) {
    $Rperfil = $_POST['Rperfil'];
}

if (isset($_POST['RSelectAreaPrograma'])) {
    $RSelectAreaPrograma = $_POST['RSelectAreaPrograma'];
}
if (isset($_POST['RestadoPrograma'])) {
    $RestadoPrograma = $_POST['RestadoPrograma'];
}

//fin variables para registrar la información de los programas
$createtable = array('data' => array());
switch ($case) {
        //case para listar los programas
    case 'ListarProgramas':
        $table = $p->ListarProgramas();
        $j = 1;
        foreach ($table as $datarow => $info) {
            if ($info['estado_programa'] == 'on') {
                $estado = '<div class="label label-success boton" title="¿Deshabilitar?" onClick="corfirmar(' . $info["id_programa"] . ',\'off\')">Habilitado</div>';
            } else if ($info['estado_programa'] == 'off') {
                $estado = '<div class="label label-danger boton" title="¿Habilitar?" onClick="corfirmar(' . $info["id_programa"] . ', \'on\')">Deshabilitado</div>';
            } else {
                $estado = '<div class="label label-danger boton" title="¿Habilitar?" onClick="corfirmar(' . $info["id_programa"] . ', \'on\')">Error</div>';
            }
            // modal editar programas ////
            $edit = '<div class="label label-warning boton" data-toggle="modal"  data-target="editar-programas"
            onclick="ModalEditarProgramas(' . $info['id_programa'] . ',
                                          \'' . $info['codigo_programa'] . '\',
                                          \'' . $info['nombre_programa'] . '\',
                                          \'' . $info['resolucion_programa'] . '\',
                                          \'' . $info['valor_programa'] . '\',
                                          \'' . $info['valor_pension'] . '\',
                                          \'' . $info['valor_seguro'] . '\',
                                          \'' . $info['id_areafk'] . '\',
                                          \'' . $info['realiza_practica'] . '\',
                                          \'' . $info['realiza_diplomado'] . '\',
                                          \'' . $info['cantidad_practica'] . '\',
                                          \'' . $info['cantidad_seminario'] . '\',
                                          \'' . $info['cantidad_diplomado'] . '\',
                                          \'' . $info['perfil_ocupacional'] . '\',
                                          \'' . $info['estado_programa'] . '\')">Editar</div>';

            $opcion = $edit;

            if ($info["realiza_practica"] == 'si') {
                $practica = "<span class='label label-success'>Si</span>";
            } else {
                $practica = "<span class='label label-danger'>No</span>";
            }


            if ($info["realiza_diplomado"] == 'si') {
                $diplomado = "<span class='label label-success'>Si</span>";
            } else {
                $diplomado = "<span class='label label-danger'>No</span>";
            }

            array_push($createtable['data'], array(
                $j,
                ucwords(strtoupper($info['nombre_programa']) . ' ' . '<span class="badge badge-secondary">' . $info['codigo_programa'] . '</span>'),
                '$' . ' ' . number_format($info['valor_programa']),
                '$' . ' ' . number_format($info['valor_pension']),
                '$' . ' ' . number_format($info['valor_seguro']),
                $practica,
                $diplomado,
                $estado,
                $opcion
            ));
            $j++;
        }
        $response = json_encode($createtable);
        break;
        //case para listar los programas
        // case para editar el estado de los Programas
    case 'EditarEstadoProgramas':
        $query = $p->EditarEstadoProgramas($codigo, $estado);
        if ($query) {
            $response = json_encode(array("success" => true));
        } else {
            $response = json_encode(array("success" => false, "mensaje" => "No se ha podido actualizar la información. Por favor intentelo de nuevo"));
        }
        break;
        //fin case para editar el estado de los Programas
    
    case 'CargarAreas':
        $areas = $p->CargarAreas();
        $response = json_encode($areas);
        break;


        //case para actualizar la info de los programas
    case 'ActualizarInfoProgramas':
        $query = $p->ActualizarInfoProgramas(
            $txtIdPrograma,
            $txtcodigoPrograma,
            $txtnombrePrograma,
            $txtresolucionPrograma,
            $txtValorPrograma,
            $txtValorPension,
            $txtValorSeguro,
            $txtSelectAreaPrograma,
            $txtRealizapractica,
            $txtPractica,
            $txtSeminario,
            $txtRealizadiplomado,
            $txtModulodiplomado,
            $txtperfil
        );
        if ($query) {
            $response = json_encode(array("success" => true));
        } else {
            $response = json_encode(array("success" => false, "mensaje" => "No se ha podido actualizar la información.Intentelo de nuevo."));
        }

        break;


        //fin case para actualizar la info de los programas

    case 'ValidarNombrePrograma':

        $programa = trim($_POST['RnombrePrograma']);

        $programa = $p->ValidarNombrePrograma($programa);

        if ($programa == '') {
            $response = json_encode(array("success" => true, "mensaje" => "¡El programa es valido!"));
        } else {
            $response = json_encode(array("success" => false, "mensaje" => "El programa que intenta agregar se encuentra registrado, verifique porfavor"));
        }

        break;

        //case para registrar información de los programas
    case 'RegistrarInfoProgramas':
        $RcodigoPrograma = trim($RcodigoPrograma);
        $validarPrograma = $p->ValidarPrograma($RcodigoPrograma);
        if ($validarPrograma == '') {

            $query = $p->RegistrarInfoProgramas(
                $RcodigoPrograma,
                $RnombrePrograma,
                $RresolucionPrograma,
                $RValorPrograma,
                $RValorPension,
                $RValorSeguro,
                $RSelectAreaPrograma,
                $Rrealizapractica,
                $Rpractica,
                $Rseminario,
                $Rrealizadiplomado,
                $Rmodulodiplomado,
                $Rperfil
            );
            if ($query) {
                $response = json_encode(array("success" => true));
            } else {
                $response = json_encode(array("success" => false, "mensaje" => "No se pudo registrar la información. Intentelo de nuevo"));
            }
        } else {
            $response = json_encode(array("success" => false, "mensaje" => "Sr(a)" . ' ' . $_SESSION['nombres'] . ' ' . "el programa que intenta crear se encuentra registrado, verifique por favor los valores de entrada."));
        }
        break;


    case 'Clonarprogramas':
        $areas = $p->Llamarprogramas($programamod);
        $conta = 0;
        $conta2 = 0;
        foreach ($areas as $data) {
            $validarPrograma = $p->ValidarPrograma($data['nombre_programa']);
            if ($validarPrograma == '') {
                $query = $p->RegistrarInfoProgramas($data['codigo_programa'], $data['nombre_programa'], $data['resolucion_programa'], $data['valor_programa'], $data['valor_pension'], $data['valor_seguro'], $data['valor_asesor'], $data['id_areafk'], $data['realiza_practica'], $data['cantidad_practica'], $data['cantidad_seminario'], $data['realiza_diplomado'], $data['cantidad_diplomado'], $data['estado_programa'], $data['perfil_ocupacional']);
                if ($query) {
                    $conta = $conta + 1;
                }
            } else {
                $conta2 = $conta2 + 1;;
            }
        }
        if ($conta2 == 0 && $conta == 0) {
            $response = json_encode(array("success" => false, "mensaje" => "No se pudo realizar la clonación. Intentelo de nuevo"));
        } else {
            if ($conta2 != 0 && $conta == 0) {
                $response = json_encode(array("success" => false, "mensaje" => "Los Programas que desea clonar ya existen, por favor verifique"));
            } else {
                if ($conta2 == 0 && $conta != 0) {
                    $response = json_encode(array("success" => true, "mensaje" => "Programas clonados con exito"));
                } else {
                    $response = json_encode(array("success" => true, "mensaje" => "Se clonaron $conta programas, los otros $conta2 ya existian"));
                }
            }
        }

        break;
        //case para registrar información de los programas
}
echo $response;
