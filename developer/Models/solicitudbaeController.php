<?php
session_start();
date_default_timezone_set("America/Bogota");
header('content-type: application/json; charset=utf-8');
require($_SERVER['DOCUMENT_ROOT'] . '/' . 'developer/Models/Solicitudbae.php');
require("../Config/confiemail.php");

$sol = new Solicitudbae();
if (isset($_GET['case'])) {
    $case = $_GET['case'];
}



$table = array('data' => array());
if (isset($_POST['SesionEstudiante'])) {
    $SesionEstudiante = $_POST['SesionEstudianteSolicitud'];
}
if (isset($_GET['SesionEstudianteSolicitud'])) {
    $SesionEstudiante = $_GET['SesionEstudianteSolicitud'];
}
switch ($case) {
        // case para el listado de areas
    case 'ListarSolicitud':
        $tabla = $sol->ListarSolicitud($SesionEstudiante);
        $j = 1;
        foreach ($tabla as $datos => $data) {



            $edit = '<div class="btn btn-xs btn-warning fa fa-pencil-square-o data-toggle="modal" 
            onclick="ModalEditarSolicitud(' . $data['bae_solicitud'] . ',
                                      \'' . $data['bae_tipo'] . '\',
                                      \'' . $data['bae_motivo'] . '\')"> </div>';

            array_push($table['data'], array(
                $j,
                $data['bae_tipo'],
                $data['bae_motivo'],
                $data['bae_estado'],
                $data['bae_fecha_solicitud'],
                $edit
            ));
            $j++;
        }
        $json = json_encode($table);
        break;



        //case para editar solicitud
    case 'EditarSolicitud':

        //variables para ediciones de solicitudes
        if (isset($_POST['txttipo_solicitud'])) {
            $txttipo = $_POST['txttipo_solicitud'];
        }
        if (isset($_POST['txtmotivo_solicitud'])) {
            $txtmotivo = $_POST['txtmotivo_solicitud'];
        }
        if (isset($_POST['txtid_solicitud'])) {
            $txtid = $_POST['txtid_solicitud'];
        }

        $query = $sol->EditarSolicitud($txtid, $txttipo, $txtmotivo);
        if ($query) {
            $json = json_encode(array("success" => true, "mensaje" => 'Solicitud Actualizada'));
        } else {
            $json = json_encode(array("success" => false, "mensaje" => "No se pudo actualizar la información. Intentelo de nuevo."));
        }
        break;

        //case para registrar solicitud
    case 'GuardarSolicitud':
        //variables de registros
        if (isset($_POST['tipo_solicitud'])) {
            $tipo = $_POST['tipo_solicitud'];
        }
        if (isset($_POST['motivo_solicitud'])) {
            $motivo = $_POST['motivo_solicitud'];
        }
        if (isset($_POST['SesionEstudianteSolicitud'])) {
            $SesionEstudiante = $_POST['SesionEstudianteSolicitud'];
        }

        $query = $sol->GuardarSolicitud($tipo, $motivo, $SesionEstudiante);

        if ($query) {

            $json = json_encode(array("success" => true, "mensaje" => "Solicitud registrada"));

            //rutina para envio de email para solicitud

            $buscar=$sol->HallarMayor();
            $idsol=$buscar['bae_solicitud'];
            $sql=$sol->EnviarEmail($idsol);   

            $html = "<!DOCTYPE html>";
            $html .= "<html>";
            $html .= "<head>";
            $html .= "<meta charset='UTF-8'>";
            $html .="</head>";
            $html .="<body>";
            $html .= '<img src="https://scv.edu.co/portal/wp-content/uploads/2020/11/logo-hotizontal.png"/>';
            $html .="<div di='contenedor'>";
            $html .= '<hr>';
            $html .= '<b>Apreciado funcionario(a)</b><br>';
            $html .= '<b>Bienestar Institucional:</b><br>';
            $html .= 'Ha recibido una nueva solicitud para el departamento de <b>BIENESTAR INSTITUCIONAL</b> para atención de tipo'.'<b> '.$sql['bae_tipo'].'</b> '.'con la siguiente información:';
            $html .= '<ul>';
            $html .= '<li> Identidad:'.' '.$sql['identificacion'];                                
            $html .= '<li> Nombres:'.' '.$sql['nombre_estudiante']; 
            $html .= '<li> Apellidos:'.' '.$sql['apellido_estudiante'];                               
            $html .= '<li> Teléfono:'.' '.$sql['telefono_estudiante'];       
            $html .= '<li> Celular:'.' '.$sql['celular_estudiante'];    
            $html .= '<li> Motivo solicitud:'.' '.$sql['bae_motivo'];   
            $html .= '<li> Estado solicitud:'.' '.$sql['bae_estado'];                        
            $html .= '<li> Fecha de solicitud:'.' '.date('m-d-Y h:i:s a', time());
            $html .= '</ul>';
            $html .= '<hr>';
            $html .= 'En la mayor brevedad prosible serás contactado por un funcionario de bienestar institucional<br>';
             $html .= '</div>';
            $html .= '</body>';
            $html .= '</html>';
            $mail->MsgHTML($html);
            $mail->SetFrom('coordbienestar1@scv.edu.co', utf8_decode('Nueva Solicitud'));
            $mail->Subject = utf8_decode("Nueva solicitud No"." ".$sql['bae_solicitud'] ." ".$sql['bae_tipo']);
            $mail->AddAddress($sql['email_estudiante']);  
            $mail->AddAddress('coordbienestar1@scv.edu.co');  
            $mail->IsHTML(true);
            $mail->smtpConnect( array("ssl" => array("verify_peer" => false,
                      "verify_peer_name" => false,
                      "allow_self_signed" => true)));

           if ($mail->Send()) {
                $json = json_encode(array("success" => true, "mensaje"=> "La nueva solicitud se ha creado exitosamente, hemos enviado un correo de notificación con copia al departamento de bienestar institucional"));     
     
                  }else{
                
                 //si hay error en el envio
                 $json=json_encode(array("success"=>false,"mensaje"=>$sql['email_estudiante']->ErrorInfo));
            }




        } else {

            $json = json_encode(array("success" => false, "mensaje" => "No se pudo realizar el regisro"));
        }

        break;

}
echo $json;
