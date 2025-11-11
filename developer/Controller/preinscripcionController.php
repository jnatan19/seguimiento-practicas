<?php
/*
controlador de las preinscripciones
*/






session_start();
date_default_timezone_set("America/Bogota");
header('content-type: application/json; charset=utf-8');
require('../Models/Preinscripcion.php');
//envio de email
require("../Config/confiemail.php");
$pre  = new Preinscripcion();
if (isset($_GET['case'])) {
    $case = $_GET['case'];
}
//variables
if (isset($_POST['txtRegistroAsesor'])) {
    $txtRegistroAsesor = $_POST['txtRegistroAsesor'];
}
if (isset($_POST['txtRegistroIdentificacion'])) {
    $txtRegistroIdentificacion = $_POST['txtRegistroIdentificacion'];
}
if (isset($_POST['txtRegistroNombreEstudiante'])) {
    $txtRegistroNombre = strtoupper($_POST['txtRegistroNombreEstudiante']);
}
if (isset($_POST['txtRegistroCelular'])) {
    $txtRegistroCelular = $_POST['txtRegistroCelular'];
}
if (isset($_POST['txtRegistroTelefono'])) {
    $txtRegistroTelefono = $_POST['txtRegistroTelefono'];
}
if (isset($_POST['txtRegistroArea'])) {
    $txtRegistroArea = $_POST['txtRegistroArea'];
}
if (isset($_POST['txtRegistroMedio'])) {
    $txtRegistroMedio = $_POST['txtRegistroMedio'];
}
if (isset($_POST['txtRegistroEmail'])) {
    $txtRegistroEmail = $_POST['txtRegistroEmail'];
}
if (isset($_POST['txtNombreAsesor'])) {
    $txtNombreAsesor = $_POST['txtNombreAsesor'];
}
if (isset($_POST['txtEstado'])) {
    $txtEstado = $_POST['txtEstado'];
}
if (isset($_POST['txtEmailAsesor'])) {
    $txtEmailAsesor = $_POST['txtEmailAsesor'];
}
if (isset($_POST['txtidpreinscripcion'])) {
    $txtidpreinscripcion   = $_POST['txtidpreinscripcion'];
}
if (isset($_POST['id_preinscripcion'])) {
    $id_preinscripcion   = $_POST['id_preinscripcion'];
}

$table = array('data' => array());
switch ($case) {
    case 'eliminarPreinscripcion':
        $delete = $pre->eliminarPreinscripcion($id_preinscripcion);
        if ($delete) {
            $json = json_encode(array("success" => true, "mensaje" => "Hecho! eliminaste el registro!"));
        } else {
            $json = json_encode(array("success" => false, "mensaje" => "Hubo un error inesperado, inteta de nuevo luego de revisar tu conexion a internet"));
        }
        break;
    case 'colegiosPreinscripcion':
        $listar = $pre->colegiosPreinscripcion();
        $json = json_encode($listar);
        break;
    case 'listarAreas':
        $listar = $pre->listarAreas();
        $json = json_encode($listar);
        break;
    case 'listarTiposIdentidad':
        $listar = $pre->listarTiposIdentidad();
        $json = json_encode($listar);
        break;
        //realiza la busqueda de estudiantes inscrito para saber a que asesor corresponde
    case 'BuscarPreinscripcionMedioAsesor':
        $infoAsesor = $pre->BuscarPreinscripcionMedioAsesor($txtRegistroIdentificacion);
        $identificacion = $infoAsesor['pre_identidad'];
        $nombre_estudiante      = $infoAsesor['pre_nombre'];
        $origen_medio           = $infoAsesor['origen_medio'];
        $nombre_actividad       = $infoAsesor['nombre_actividad'];
        if ($identificacion == $txtRegistroIdentificacion) {
            $json = json_encode(array(
                "success" => true,
                "identificacion" => "$identificacion",
                "nombre_estudiante" => "$nombre_estudiante",
                "origen_medio" => "$origen_medio",
                "nombre_actividad" => "$nombre_actividad"
            ));
        } else {
            $json = json_encode(array("success" => false, "mensaje" => "¡Bienvenido nuevo estudiante!"));
        }
        break;
        //realiza la busqueda de estudiantes inscrito para saber poruqe medio de entrada ingreso
    case 'BuscarPreinscripcionMedioInterno':
        $infoInterno = $pre->BuscarPreinscripcionMedioInterno($txtRegistroIdentificacion);
        $identificacion   = $infoInterno['pre_identidad'];
        $nombre           = $infoInterno['pre_nombre'];
        $origen           = $infoInterno['origen_medio'];
        $nombre_actividad = $infoInterno['nombre_actividad'];
        if ($identificacion === $txtRegistroIdentificacion) {
            $json = json_encode(array(
                "success" => true,
                "identificacion" => "$identificacion",
                "nombre_estudiante" => "$nombre",
                "origen_medio" => "$origen",
                "nombre_actividad" => "$actividad"
            ));
        } else {
            $json = json_encode(array("success" => false, "mensaje" => "¡Bienvenido nuevo estudiante!"));
        }
        break;
    case 'BusquedaAsesorPreinscripcion':
        $buscar = $pre->BusquedaAsesorPreinscripcion($txtRegistroAsesor); // buscando el asesor
        $estado = $buscar['estado']; //estado del asesor
        $email_asesor = $buscar['email']; //email del asesor          
        $nombreAsesor = $buscar['nombres_usuario']; //nombre del asesor
        if ($buscar != '') {
            $json = json_encode(array(
                "success" => true,
                "email_asesor" => "$email_asesor",
                "nombreAsesor" => "$nombreAsesor",
                "estado" => "$estado"
            ));
        } else {
            $json = json_encode(array("success" => false, "mensaje" => ""));
        }
        break;
        //case para registrar la prematricula
    case 'Enviardatos':
        $query = $pre->Enviardatos(
            $txtRegistroIdentificacion,
            $txtRegistroNombre,
            $txtRegistroCelular,
            $txtRegistroTelefono,
            $txtRegistroArea,
            $txtRegistroEmail,
            $txtRegistroMedio
        );
        if ($query) { //funcion comprobar si se guarda el registro
            $html = "<!DOCTYPE html>";
            $html .= "<html>";
            $html .= "<head>";
            $html .= "<meta charset='UTF-8'>";
            $html .= "</head>";
            $html .= "<body>";
            $html .= '<img src="https://scv.edu.co/portal/wp-content/uploads/2020/11/logo-hotizontal.png"/>';
            $html .= "<div di='contenedor'>";
            $html .= '<b><h2>¡Nueva Preinscripción!</b></h2><br>';
            $html .= '<hr>';
            $html .= 'El señor(a)' . ' ' . '<b>' . strtoupper($txtRegistroNombre) . '</b>' . ' ' . 'Se encuentra insteresado en estudiar un programa del' . ' ' . '<b>' . strtoupper($txtRegistroArea) . '</b><br>';
            $html .= 'INFORMACION DE CONTACTO';
            $html .= '<hr>';
            $html .= '<ul>';
            $html .= '<li> Nombre:' . ' ' . $txtRegistroNombre;
            $html .= '<li> Teléfono:' . ' ' . $txtRegistroTelefono;
            $html .= '<li> Celular:' . ' ' . $txtRegistroCelular;
            $html .= '<li> Fecha de solicitud:' . ' ' . date('m-d-Y h:i:s a', time());
            $html .= '<li> Nombre Asesor:' . ' ' . $txtNombreAsesor;
            $html .= '</ul>';
            $html .= 'https://www.scv.edu.co';
            $html .= '</div>';
            $html .= '</body>';
            $html .= '</html>';
            $mail->MsgHTML($html);
            $mail->SetFrom('info@scv.edu.co', utf8_decode('Nueva Preinscripcion'));
            $mail->Subject = utf8_decode("Nueva Preinscripción" . " " . $txtRegistroNombre . " " . "Asesor educativo" . " " . $txtNombreAsesor);
            $mail->AddAddress('admisiones1@scv.edu.co');
            $mail->addCC($txtEmailAsesor);
            $mail->IsHTML(true);
            $mail->smtpConnect(array("ssl" => array(
                "verify_peer" => false,
                "verify_peer_name" => false,
                "allow_self_signed" => true
            )));
            if ($mail->Send()) {
                $json = json_encode(array("success" => true, "mensaje" => "Correo enviado satisfactoriamente"));
            } else {
                //si hay error en el envio
                $json = json_encode(array("success" => false, "mensaje" => $correo->ErrorInfo));
            }
            //si se guardo el archivo y se ha enviado el email   
            $json = json_encode(array("success" => true, "mensaje" => "¡Felicitaciones tus datos fueron registrados exitosamente, serás contactado por el asesor educativo " . " " . $txtNombreAsesor . " " . "para el suministro de información detallada sobre los programas del área de tu interés," . " " . $txtRegistroArea . " te deseamos muchos éxitos!"));
        } else {
            //si falla el insert 
            $json = json_encode(array("success" => false, "mensaje" => "No se pudo guardar el registro"));
        }
        break;

    case 'ListarPreinscripcionEspecifico':
        if (isset($_GET['cole'])) {
            $colegio = $_GET['cole'];
        }
        $tabla = $pre->ListarPreinscripcionEspecifico($colegio);
        $j = 1;
        foreach ($tabla as $datos => $data) {
            if ($data['valor_estado'] == '1') {
                $estado = "<span class='label label-default'>" . $data['pre_estado'] . "</span>";
            } else if ($data['valor_estado'] == '2') {
                $estado = "<span class='label label-primary'>" . $data['pre_estado'] . "</span>";
            } else if ($data['valor_estado'] == '3') {
                $estado = "<span class='label label-success'>" . $data['pre_estado'] . "</span>";
            } else if ($data['valor_estado'] == '4') {
                $estado = "<span class='label label-info'>" . $data['pre_estado'] . "</span>";
            } else {
                $estado = "<span class='label label-danger'>" . $data['pre_estado'] . "</span>";
            }
            $area_final = '';
            $area = $pre->verArea($data["pre_opcion1"]);
            $area2 = $pre->verArea($data["pre_opcion2"]);
            if ($area == "") {
                $area_final = "INDEFINIDO";
            } else {
                $area_final = $area["nombre_programa"];
            }
            if ($area2 == "") {
                $area_final2 = "INDEFINIDO";
            } else {
                $area_final2 = $area2["nombre_programa"];
            }
            if ($data['breve_colegio'] != '') {
                $colegio = $data['breve_colegio'];
            } else {
                $colegio = $data['colegio'];
            }
            if ($data['pre_identidad'] == '') {
                $identificacion_preinscripcion = "DESCONOCIDO";
            } else {
                $identificacion_preinscripcion = $data['pre_identidad'];
            }
            $observacion = '<button type="button" class="btn btn-primary btn-xs fa fa-book" title="Observaciones de seguimiento"  data-toggle="modal"    data-target="tooltip"   onclick="CargarObservacion(' . $data['id_preinscripcion'] . ');"></button>';
            $email = '<button type="button" class="btn btn-success btn-xs   fa fa-envelope-open-o" title="Enviar Email"  data-toggle="modal"    data-target="tooltip"  onclick="CargarModalEnviarEmail(' . $data['id_preinscripcion'] . ');"></button>';
            $eliminar_registro = '<button type="button" class="btn btn-danger btn-xs   fa fa-trash-o" title="Eliminar registro"  data-toggle="modal"    data-target="tooltip"  onclick="eliminarPreinscripcion(' . $data['id_preinscripcion'] . ');"></button>';
            $inscribir = '<div class="btn btn-success btn-xs fa fa-check" title="Inscribir persona" onclick="abrirModalInscripcion(\''
                . $data['id_preinscripcion'] . '\',\''
                . $data['pre_nombre_uno'] . '\',\''
                . $data['pre_nombre_dos'] . '\',\''
                . $data['pre_apellido_uno'] . '\',\''
                . $data['pre_apellido_dos'] . '\',\''
                . $data['id_colegio'] . '\',\''
                . $data['pre_opcion1'] . '\',\''
                . $data['pre_tipo_identidadfk'] . '\',\''
                . $data['pre_identidad'] . '\',\''
                . $data['pre_celular'] . '\',\''
                . $data['pre_email'] . '\',\''
                . $data['pre_curso'] . '\',\''
                . $area_final . '\''
                . ');"></div>';
            $editar = '<div class="btn btn-warning btn-xs fa fa-pencil" title="Inscribir preinscripción persona" onclick="abrirModalEditarPreinscripcion('
                . $data['id_preinscripcion'] . ',\''
                . $data['pre_nombre_uno'] . '\',\''
                . $data['pre_nombre_dos'] . '\',\''
                . $data['pre_apellido_uno'] . '\',\''
                . $data['pre_apellido_dos'] . '\','
                . $data['id_colegio'] . ','
                . $data['pre_opcion1'] . ''
                . ');"></div>';
            $opcion = $inscribir . ' ' . $editar . ' ' . $eliminar_registro;
            array_push($table['data'], array(
                $j,
                $data['nombre_identidad'],
                $identificacion_preinscripcion,
                $data['pre_nombre_uno'],
                $data['pre_nombre_dos'],
                $data['pre_apellido_uno'],
                $data['pre_apellido_dos'],
                $data['pre_celular'],
                $area_final,
                $area_final2,
                $colegio,
                $estado,
                $opcion
            ));
            $j++;
        }
        $json = json_encode($table);
        break;
    case 'ListarPreinscripcion':
        $tabla = $pre->ListarPreinscripcion();
        $j = 1;
        foreach ($tabla as $datos => $data) {
            if ($data['valor_estado'] == '1') {
                $estado = "<span class='label label-default'>" . $data['pre_estado'] . "</span>";
            } else if ($data['valor_estado'] == '2') {
                $estado = "<span class='label label-primary'>" . $data['pre_estado'] . "</span>";
            } else if ($data['valor_estado'] == '3') {
                $estado = "<span class='label label-success'>" . $data['pre_estado'] . "</span>";
            } else if ($data['valor_estado'] == '4') {
                $estado = "<span class='label label-info'>" . $data['pre_estado'] . "</span>";
            } else {
                $estado = "<span class='label label-danger'>" . $data['pre_estado'] . "</span>";
            }
            $area_final = '';
            $area = $pre->verArea($data["pre_opcion1"]);
            $area2 = $pre->verArea($data["pre_opcion2"]);
            if ($area == "") {
                $area_final = "INDEFINIDO";
            } else {
                $area_final = $area["nombre_programa"];
            }
            if ($area2 == "") {
                $area_final2 = "INDEFINIDO";
            } else {
                $area_final2 = $area2["nombre_programa"];
            }
            if ($data['breve_colegio'] != '') {
                $colegio = $data['breve_colegio'];
            } else {
                $colegio = $data['colegio'];
            }
            if ($data['pre_identidad'] == '') {
                $identificacion_preinscripcion = "DESCONOCIDO";
            } else {
                $identificacion_preinscripcion = $data['pre_identidad'];
            }
            $observacion = '<button type="button" class="btn btn-primary btn-xs fa fa-book" title="Observaciones de seguimiento"  data-toggle="modal"    data-target="tooltip"   onclick="CargarObservacion(' . $data['id_preinscripcion'] . ');"></button>';
            $email = '<button type="button" class="btn btn-success btn-xs   fa fa-envelope-open-o" title="Enviar Email"  data-toggle="modal"    data-target="tooltip"  onclick="CargarModalEnviarEmail(' . $data['id_preinscripcion'] . ');"></button>';
            $eliminar_registro = '<button type="button" class="btn btn-danger btn-xs   fa fa-trash-o" title="Eliminar registro"  data-toggle="modal"    data-target="tooltip"  onclick="eliminarPreinscripcion(' . $data['id_preinscripcion'] . ');"></button>';
            $inscribir = '<div class="btn btn-success btn-xs fa fa-check" title="Inscribir persona" onclick="abrirModalInscripcion(\''
                . $data['id_preinscripcion'] . '\',\''
                . $data['pre_nombre_uno'] . '\',\''
                . $data['pre_nombre_dos'] . '\',\''
                . $data['pre_apellido_uno'] . '\',\''
                . $data['pre_apellido_dos'] . '\',\''
                . $data['id_colegio'] . '\',\''
                . $data['pre_opcion1'] . '\',\''
                . $data['pre_tipo_identidadfk'] . '\',\''
                . $data['pre_identidad'] . '\',\''
                . $data['pre_celular'] . '\',\''
                . $data['pre_email'] . '\',\''
                . $data['pre_curso'] . '\',\''
                . $area_final . '\''
                . ');"></div>';
            $editar = '<div class="btn btn-warning btn-xs fa fa-pencil" title="Editar preinscripción persona" onclick="abrirModalEditarPreinscripcion('
                . $data['id_preinscripcion'] . ',\''
                . $data['pre_nombre_uno'] . '\',\''
                . $data['pre_nombre_dos'] . '\',\''
                . $data['pre_apellido_uno'] . '\',\''
                . $data['pre_apellido_dos'] . '\','
                . $data['id_colegio'] . ','
                . $data['pre_opcion1'] . ''
                . ');"></div>';
            $opcion = $inscribir . ' ' . $editar . ' ' . $eliminar_registro;
            array_push($table['data'], array(
                $j,
                $data['nombre_identidad'],
                $identificacion_preinscripcion,
                $data['pre_nombre_uno'],
                $data['pre_nombre_dos'],
                $data['pre_apellido_uno'],
                $data['pre_apellido_dos'],
                $data['pre_celular'],
                $area_final,
                $area_final2,
                $colegio,
                $estado,
                $opcion
            ));
            $j++;
        }
        $json = json_encode($table);
        break;
    case 'EnviarEmailAsesor':
        //  if(isset($_POST['txtidasesor'])){          $txtidasesor           = $_POST['txtidasesor'];}   
        $info = $pre->EnviarEmailAsesor($txtidpreinscripcion);
        $txtasesor = $info['nombres_usuario'];
        $txtemail = $info['email'];
        $txtidentidad = $info['pre_identidad'];
        $txtcelular = $info['pre_celular'];
        $txtarea = $info['pre_opcion1'];
        $txtfecha = $info['pre_fecha'];
        $txtestado = $info['pre_estado'];
        $txtnombre = $info['pre_nombre'];
        if ($info != '') {
            $html = "<!DOCTYPE html>";
            $html .= "<html>";
            $html .= "<head>";
            $html .= "<body>";
            $html .= '<img src="https://scv.edu.co/portal/wp-content/uploads/2020/11/logo-hotizontal.png"/>';
            $html .= 'Apreciado asesor educativo' . ' ' . '<b>' . $txtasesor . '</b>' . ' ' . 'el siguiente registro de preinscripción a nombre de ' . '<b>' . $txtnombre . '</b><br>';
            $html .= 'Necesita de su atención, presenta interés en recibir información en los programas del area de' . ' ' . '<b>' . $txtarea . '</b><br>';
            $html .= 'Su estado actual es' . ' ' . '<b>' . $txtestado . '</b><br>';
            $html .= 'Para el proceso de ' . '<b>' . 'ADMISIÓN' . '</b>' . ' es de gran importancia realizar seguimiento a los registro de preinscripcíon ' . '<br>';
            $html .= 'Relacionamos a continuación la información de contacto.<br>';
            $html .= '<hr>';
            $html .= '<ul>';
            $html .= '<li>Nombre del interesado:' . ' ' . $txtnombre;
            $html .= '<li>No. celular:' . ' ' . $txtcelular;
            $html .= '<li>No teléfono:' . ' ' . $txttelefono;
            $html .= '<li>Fecha de registro' . ' ' . $txtfecha;
            $html .= '</ul>';
            $html .= '<hr>';
            $html .= 'Agradecemos su atención a esta información';
            $html .= '</body>';
            $html .= '</html>';
            $mail->MsgHTML($html);
            $mail->SetFrom('info@scv.edu.co', utf8_decode('Admisiones'));
            $mail->Subject = utf8_decode("Recordatorio Seguimiento Preinscripción" . " " . $txtnombre . " " . "Asesor educativo" . " " . $txtasesor);
            $mail->AddAddress($txtemail);
            $mail->addCC('admisiones1@scv.edu.co');
            $mail->IsHTML(true);
            $mail->smtpConnect(array("ssl" => array(
                "verify_peer" => false,
                "verify_peer_name" => false,
                "allow_self_signed" => true
            )));
            if ($mail->Send()) {
                $json = json_encode(array("success" => true, "mensaje" => "Correo enviado satisfactoriamente"));
            } else {
                $json = json_encode(array("success" => false, "mensaje" => $txtemail->ErrorInfo));
            }
        } else {
            $json = json_encode(array("success" => false, "mensaje" => "No encontrado para envio de email"));
        }
        break;
    default:
        $json = json_encode(array("success" => false, "mensaje" => "Metodo no definido"));
        break;
}
echo $json;
