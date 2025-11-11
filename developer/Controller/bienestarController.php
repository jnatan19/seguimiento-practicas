<?php
session_start();
date_default_timezone_set("America/Bogota");
header('content-type: application/json; charset=utf-8');
require('../Models/Bienestar.php');
require("../Config/confiemail.php");

$bien = new Bienestar();
if (isset($_GET['case'])) {
    $case = $_GET['case'];
}

//variables editar estado
if(isset($_POST['codUsuario'])){  $codigo = $_POST['codUsuario'];  }
if(isset($_POST['estado'])){      $estado = $_POST['estado'];  }

$table = array('data' => array());

switch ($case) {
        // case para el listado de areas
    case 'ListarSolicitudesEstudiantes':
        $tabla = $bien->ListarSolicitudesEstudiantes();
        $j = 1;
        foreach ($tabla as $datos => $data) {
            $optaceptar = '';
            $optcancelar = '';
            $optprocesar = '';
            $optcerrar = '';
            if ($data['bae_estado'] == 'SOLICITADO') {
                $optcancelar = 'disabled';
                $optprocesar = 'disabled';
                $optcerrar = 'disabled';
            } else if ($data['bae_estado'] == 'ACEPTADA') {
                $optaceptar = 'disabled';
                $optprocesar = '';
                $optcancelar = '';
                $optcerrar = 'disabled';
            } else if ($data['bae_estado'] == 'CANCELADA') {
                $optaceptar = 'disabled';
                $optcancelar = 'disabled';
                $optprocesar = 'disabled';
                $optcerrar = 'disabled';
            } else if ($data['bae_estado'] == 'PROCESADA') {
                $optaceptar = 'disabled';
                $optcancelar = 'disabled';
                $optprocesar = '';
                $optcerrar = '';
            } else if ($data['bae_estado'] == 'CERRADA') {
                $optaceptar = 'disabled';
                $optcancelar = 'disabled';
                $optprocesar = 'disabled';
                $optcerrar = 'disabled';
            }





            $aceptar = '<button' . ' ' . $optaceptar . ' ' . 'class="btn btn-sm btn-success fa fa-check-circle data-toggle="modal" title="Aceptar Solicitud"
            onclick="ModalAceptarSolicitud(' . $data['bae_solicitud'] . ',
                                                \'' . $data['bae_tipo'] . '\',
                                                \'' . $data['bae_motivo'] . '\')"> </button>';

            $procesar = '<button' . ' ' . $optprocesar . ' ' . 'class="btn btn-sm btn-primary fa fa-cog data-toggle="modal" title="Procesar Solicitud"
            onclick="ModalProcesarSolicitud(' . $data['bae_solicitud'] . ',
                                            \'' . $data['bae_motivo'] . '\',
                                            \'' . $data['bae_tipo'] . '\',
                                            \'' . $data['bae_estado'] . '\',
                                            \'' . $data['bae_fecha_solicitud'] . '\',
                                            \'' . $data['identificacion'] . '\',
                                            \'' . $data['nombre_estudiante'] . '\',
                                            \'' . $data['apellido_estudiante'] . '\',
                                            \'' . $data['telefono_estudiante'] . '\',
                                            \'' . $data['email_estudiante'] . '\',
                                            \'' . $data['celular_estudiante'] . '\',
                                            \'' . $data['nombre_programa'] . '\',
                                            \'' . $data['bae_fecha_acepta'] . '\')"> </button>';


            $cancelar = '<button' . ' ' . $optcancelar . ' ' . 'class="btn btn-sm btn-danger fa fa-close data-toggle="modal" title="Cancelar Solicitud"
            onclick="ModalCancelarSolicitudEstudiante(' . $data['bae_solicitud'] . ')"> </button>';

            $cerrar = '<button' . ' ' . $optcerrar . ' ' . 'class="btn btn-sm btn-warning 	fa fa-folder-open data-toggle="modal" title="Cerrar Solicitud"
            onclick="ModalCerrarSolicitudEstudiante(' . $data['bae_solicitud'] . ')"> </button>';



            $opciones = $aceptar . ' ' . $procesar . ' ' . $cancelar . ' ' . $cerrar;

            array_push($table['data'], array(
                $j,
                $data['apellido_estudiante'] . ' ' . $data['apellido_estudiante'],
                $data['bae_tipo'],
                $data['bae_motivo'],
                $data['bae_estado'],
                $data['bae_fecha_solicitud'],
                $opciones,
            ));
            $j++;
        }
        $json = json_encode($table);
        break;

    case 'RegistrarAceptarSolicitud':
        if (isset($_POST['txtid_solicitud'])) {       $idsoliditud = $_POST['txtid_solicitud']; }
        if (isset($_POST['txtfecha_acepta'])) {       $fecha = $_POST['txtfecha_acepta']; }
        if (isset($_POST['txtobservacion_acepta'])) { $observacion = trim($_POST['txtobservacion_acepta']);}
        if (isset($_POST['usuario_sesion'])) {        $usuariosesion = strtoupper($_POST['usuario_sesion']);}
        

        $query = $bien->RegistrarAceptarSolicitud($idsoliditud, $fecha, $observacion,$usuariosesion);

        if ($query) {


            $sql = $bien->EnviarEmailSolicitud($idsoliditud);

            $html = "<!DOCTYPE html>";
            $html .= "<html>";
            $html .= "<head>";
            $html .= "<meta charset='UTF-8'>";
            $html .= "</head>";
            $html .= "<body>";
            $html .= '<img src="https://scv.edu.co/portal/wp-content/uploads/2020/11/logo-hotizontal.png"/>';
            $html .= "<div di='contenedor'>";
            $html .= '<hr>';
            $html .= '<b>Apreciado Estudiante(a)</b><br>';
            $html .= '<b>Bienestar Institucional:</b><br>';
            $html .= 'Hemos aceptado su solicitud, para el departamento de <b>BIENESTAR INSTITUCIONAL</b> es muy importante el cumplimiento, hamos agendado cita para el inicio del proceso, tenga en cuenta la siguiente información:' . '<b> ' . $sql['bae_tipo'] . '</b> ' . 'con la siguiente información:';
            $html .= '<ul>';
            $html .= '<li> Identidad:' . ' ' . $sql['identificacion'];
            $html .= '<li> Nombres:' . ' ' . $sql['nombre_estudiante'];
            $html .= '<li> Apellidos:' . ' ' . $sql['apellido_estudiante'];
            $html .= '<li> Teléfono:' . ' ' . $sql['telefono_estudiante'];
            $html .= '<li> Celular:' . ' ' . $sql['celular_estudiante'];
            $html .= '<li> Motivo solicitud:' . ' ' . $sql['bae_motivo'];
            $html .= '<li> Estado solicitud:' . ' ' . $sql['bae_estado'];
            $html .= '<li> Fecha de solicitud:' . ' ' . $sql['bae_fecha_solicitud'];
            $html .= '<hr>';
            $html .= '<li> Fecha cita:' . ' ' . $sql['bae_fecha_acepta'];
            $html .= '<li> Observacón:' . ' ' . $sql['bae_obsaceptacion'];
            $html .= '<li> Realizado por:' . ' ' . $sql['bae_usuario_acepta'];
            $html .= '</ul>';
            $html .= '<hr>';
            $html .= 'En la mayor brevedad prosible serás contactado por un funcionario de bienestar institucional<br>';
            $html .= '</div>';
            $html .= '</body>';
            $html .= '</html>';
            $mail->MsgHTML($html);
            $mail->SetFrom('coordbienestar1@scv.edu.co', utf8_decode('Nueva Solicitud'));
            $mail->Subject = utf8_decode("Nueva solicitud No" . " " . $sql['bae_solicitud'] . " " . $sql['bae_tipo']);
            $mail->AddAddress($sql['email_estudiante']);
            $mail->AddAddress('coordbienestar1@scv.edu.co');
            $mail->IsHTML(true);
            $mail->smtpConnect(array("ssl" => array(
                "verify_peer" => false,
                "verify_peer_name" => false,
                "allow_self_signed" => true
            )));

            if ($mail->Send()) {
                $json = json_encode(array("success" => true, "mensaje" => "Aceptación solicitud creada exitosamente, hemos enviado un correo de notificación con copia al departamento de bienestar institucional"));
            } else {

                //si hay error en el envio
                $json = json_encode(array("success" => false, "mensaje" => $sql['email_estudiante']->ErrorInfo));
            }
        } else {

            $json = json_encode(array("success" => false, "mensaje" => "No se ha podido actualizar la información. Por favor intentelo de nuevo"));
        }

        break;

    case 'RegistrasSeguimientoSolicitud':
        if (isset($_POST['idsolicitud'])) {     $idsoliditud = $_POST['idsolicitud'];   }
        if (isset($_POST['Sseguimiento'])) {    $observacion = trim($_POST['Sseguimiento']);}
        if (isset($_POST['usuario_sesion'])) {  $usuariosesion = strtoupper($_POST['usuario_sesion']);}

        $query = $bien->RegistrasSeguimientoSolicitud($idsoliditud, $observacion, $usuariosesion);

        if ($query) {
            $json = json_encode(array("success" => true, "mensaje" => "Seguimiento registrado"));
            //cambiar estado de la solicitud
            $query = $bien->CambiarEstadoSolicitud($idsoliditud);
        } else {
            $json = json_encode(array("success" => false, "mensaje" => "No fue posible registrar el seguimiento"));
        }
        break;

        //case para la carga dekl historial de seguimientos se solicitud
    case 'CargarHistorialSeguimiento':
        if (isset($_POST['idsolicitud'])) {   $idsoliditud = $_POST['idsolicitud'];  }

        $resultado = $bien->CargarHistorialSeguimiento($idsoliditud);
        $lista = array();
        foreach ($resultado as $data) {
            array_push(
                $lista,
                array(
                    'bs_seguimiento' => $data['bs_seguimiento'],
                    'bs_observacion' => $data['bs_observacion'],
                    'bs_fecha_seguimiento' => $data['bs_fecha_seguimiento'],
                    'bs_usuario_seguimiento' => $data['bs_usuario_seguimiento'],
                    'bs_idsolicitud' => $data['bs_idsolicitud']
                )
            );
        }
        if (count($lista) != 0) {
            $json = json_encode(array("success" => true, "lista" => $lista));
        } else {
            $json = json_encode(array("success" => false, 'mensaje' => "No se encontró información"));
        }
        break;

        //Case para eliminar items de seguimiento paa estudiante
    case 'EliminarItemSeguimientoEstudiante':
        if (isset($_POST['bs_seguimiento'])) {
            $bs_seguimiento = trim($_POST['bs_seguimiento']);
        }
        $query = $bien->EliminarItemSeguimientoEstudiante($bs_seguimiento);

        if ($query) {
            $json = json_encode(array("success" => true, "mensaje" => "Item seguimiento eliminado"));
        } else {
            $json = json_encode(array("success" => false, "mensaje" => "No fue posible registrar el seguimiento"));
        }

        break;


        //Case para cancelar solicitud estudiante 
    case 'CancelarSolicitudEstudiante':
        if (isset($_POST['Cid_solicitud'])) {  $idsolicitud = $_POST['Cid_solicitud'];}
        if (isset($_POST['bae_obscancela'])) { $cancelacion = trim($_POST['bae_obscancela']);
        }
        if (isset($_POST['usuario_sesion'])) {  $usuariosesion = strtoupper($_POST['usuario_sesion']);}

        $query = $bien->CancelarSolicitudEstudiante($idsolicitud, $cancelacion, $usuariosesion);

        if ($query) {

            $sql = $bien->EnviarEmailSolicitud($idsolicitud);

            $html = "<!DOCTYPE html>";
            $html .= "<html>";
            $html .= "<head>";
            $html .= "<meta charset='UTF-8'>";
            $html .= "</head>";
            $html .= "<body>";
            $html .= '<img src="https://scv.edu.co/portal/wp-content/uploads/2020/11/logo-hotizontal.png"/>';
            $html .= "<div di='contenedor'>";
            $html .= '<hr>';
            $html .= '<b>Apreciado Estudiante(a)</b><br>';
            $html .= '<b>Bienestar Institucional:</b><br>';
            $html .= 'Hemos cancelado su solicitud, <b>BIENESTAR INSTITUCIONAL</b> por los siguientes motivos :';
            $html .= '<ul>';
            $html .= '<li> Identidad:' . ' ' . $sql['identificacion'];
            $html .= '<li> Nombres:' . ' ' . $sql['nombre_estudiante'];
            $html .= '<li> Apellidos:' . ' ' . $sql['apellido_estudiante'];
            $html .= '<li> Teléfono:' . ' ' . $sql['telefono_estudiante'];
            $html .= '<li> Celular:' . ' ' . $sql['celular_estudiante'];
            $html .= '<li> Motivo solicitud:' . ' ' . $sql['bae_motivo'];
            $html .= '<li> Estado solicitud:' . ' ' . $sql['bae_estado'];
            $html .= '<li> Fecha de solicitud:' . ' ' . $sql['bae_fecha_solicitud'];
            $html .= '<hr>';
            $html .= '<li> Fecha cancelación:' . ' ' . $sql['bae_fecha_cancelacion'];
            $html .= '<li> Motivo cancelación:' . ' ' . $sql['bae_obscancelacion'];
            $html .= '<li> Cancelado por:' . ' ' . $sql['bae_usuario_cancela'];
            $html .= '</ul>';
            $html .= '<hr>';
            $html .= 'Puede realizar una nueva solicitud, para una nueva atención estaremos comununicando con usted en la mayor brevedad prosible<br>';
            $html .= '</div>';
            $html .= '</body>';
            $html .= '</html>';
            $mail->MsgHTML($html);
            $mail->SetFrom('coordbienestar1@scv.edu.co', utf8_decode('Nueva Solicitud'));
            $mail->Subject = utf8_decode("Solicitud cancelada No" . " " . $sql['bae_solicitud'] . " " . $sql['bae_tipo']);
            $mail->AddAddress($sql['email_estudiante']);
            $mail->AddAddress('coordbienestar1@scv.edu.co');
            $mail->IsHTML(true);
            $mail->smtpConnect(array("ssl" => array(
                "verify_peer" => false,
                "verify_peer_name" => false,
                "allow_self_signed" => true
            )));

            if ($mail->Send()) {
                $json = json_encode(array("success" => true, "mensaje" => "Solicitud cancelada, hemos enviado un email de notificación menciónnado el motivo de cancelación de la solicitud"));
            } else {

                //si hay error en el envio
                $json = json_encode(array("success" => false, "mensaje" => $sql['email_estudiante']->ErrorInfo));
            }
        } else {
            $json = json_encode(array("success" => false, "mensaje" => "No fue posible registrar el seguimiento"));
        }

        break;

        //Case para cerrar la solicitud del estudiante
    case 'CerrarSolicitudEstudiante':
        if (isset($_POST['Ceid_solicitud'])) {
            $idsolicitud = $_POST['Ceid_solicitud'];
        }

        if (isset($_POST['usuario_sesion'])) {  $usuariosesion = strtoupper($_POST['usuario_sesion']);}


        $query = $bien->CerrarSolicitudEstudiante($idsolicitud, $usuariosesion );

        if ($query) {
            $json = json_encode(array("success" => true, "mensaje" => "Solicitud cerrada exitosamente"));
        } else {
            $json = json_encode(array("success" => false, "mensaje" => "No fue posible realizar el cierre"));
        }

        break;

        //CASOS PARA LAS FUNCIONES DE DOCENTES

    case 'ListarSolicitudDocente':
        $tabla = $bien->ListarSolicitudDocente();
        $j = 1;
        foreach ($tabla as $datos => $data) {
            $opaceptar = '';
            $opcancelar = '';
            $opprocesar = '';
            $opcerrar = '';
            if ($data['bad_estado'] == 'SOLICITADO') {
                $opcancelar = 'disabled';
                $opprocesar = 'disabled';
                $opcerrar = 'disabled';
            } else if ($data['bad_estado'] == 'ACEPTADA') {
                $opaceptar = 'disabled';
                $opprocesar = '';
                $opcancelar = '';
                $opcerrar = 'disabled';
            } else if ($data['bad_estado'] == 'CANCELADA') {
                $opaceptar = 'disabled';
                $opcancelar = 'disabled';
                $opprocesar = 'disabled';
                $opcerrar = 'disabled';
            } else if ($data['bad_estado'] == 'PROCESADA') {
                $opaceptar = 'disabled';
                $opcancelar = 'disabled';
                $opprocesar = '';
                $opcerrar = '';
            } else if ($data['bad_estado'] == 'CERRADA') {
                $opaceptar = 'disabled';
                $opcancelar = 'disabled';
                $opprocesar = 'disabled';
                $opcerrar = 'disabled';
            }





            $aceptar = '<button' . ' ' . $opaceptar . ' ' . 'class="btn btn-sm btn-success fa fa-check-circle data-toggle="modal" title="Aceptar Solicitud"
        onclick="ModalAceptarSolicitudDocente(' . $data['bad_solicitud'] . ',
                                            \'' . $data['bad_tipo'] . '\',
                                            \'' . $data['bad_motivo'] . '\')"> </button>';

            $procesar = '<button' . ' ' . $opprocesar . ' ' . 'class="btn btn-sm btn-primary fa fa-cog data-toggle="modal" title="Procesar Solicitud"
        onclick="ModalProcesarSolicitudDocente(' . $data['bad_solicitud'] . ',
                                        \'' . $data['bad_motivo'] . '\',
                                        \'' . $data['bad_tipo'] . '\',
                                        \'' . $data['bad_estado'] . '\',
                                        \'' . $data['bad_fecha_solicitud'] . '\',
                                        \'' . $data['cedula_docente'] . '\',
                                        \'' . $data['nombre_docente'] . '\',
                                        \'' . $data['apellido_docente'] . '\',
                                        \'' . $data['telefono_docente'] . '\',
                                        \'' . $data['email_docente'] . '\',
                                        \'' . $data['telefono2_docente'] . '\',
                                        \'' . $data['bad_fecha_acepta'] . '\')"> </button>';


            $cancelar = '<button' . ' ' . $opcancelar . ' ' . 'class="btn btn-sm btn-danger fa fa-close data-toggle="modal" title="Cancelar Solicitud"
        onclick="ModalCancelarSolicitudDocente(' . $data['bad_solicitud'] . ')"> </button>';

            $cerrar = '<button' . ' ' . $opcerrar . ' ' . 'class="btn btn-sm btn-warning 	fa fa-folder-open data-toggle="modal" title="Cerrar Solicitud"
        onclick="ModalCerrarSolicitudDocente(' . $data['bad_solicitud'] . ')"> </button>';



            $opciones = $aceptar . ' ' . $procesar . ' ' . $cancelar . ' ' . $cerrar;

            array_push($table['data'], array(
                $j,
                $data['apellido_docente'] . ' ' . $data['nombre_docente'],
                $data['bad_tipo'],
                $data['bad_estado'],
                $data['bad_fecha_solicitud'],
                $opciones,
            ));
            $j++;
        }
        $json = json_encode($table);
        break;


    case 'RegistrarAceptarSolicitudDocente':
        if (isset($_POST['txtid_solicitud_docente'])) {         $idsoliditud = $_POST['txtid_solicitud_docente'];        }
        if (isset($_POST['txtfecha_acepta_docente'])) {         $fecha = $_POST['txtfecha_acepta_docente']; }
        if (isset($_POST['txtobservacion_acepta_docente'])) {   $observacion = trim($_POST['txtobservacion_acepta_docente']); }
        if (isset($_POST['usuario_sesion'])) {                  $usuariosesion = strtoupper($_POST['usuario_sesion']);}

        $query = $bien->RegistrarAceptarSolicitudDocente($idsoliditud, $fecha, $observacion, $usuariosesion);

        if ($query) {


            $sql = $bien->EnviarEmailSolicitudDocente($idsoliditud);

            $html = "<!DOCTYPE html>";
            $html .= "<html>";
            $html .= "<head>";
            $html .= "<meta charset='UTF-8'>";
            $html .= "</head>";
            $html .= "<body>";
            $html .= '<img src="https://scv.edu.co/portal/wp-content/uploads/2020/11/logo-hotizontal.png"/>';
            $html .= "<div di='contenedor'>";
            $html .= '<hr>';
            $html .= '<b>Apreciado Estudiante(a)</b><br>';
            $html .= '<b>Bienestar Institucional:</b><br>';
            $html .= 'Hemos aceptado su solicitud, para el departamento de <b>BIENESTAR INSTITUCIONAL</b> es muy importante el cumplimiento, hamos agendado cita para el inicio del proceso, tenga en cuenta la siguiente información:' . '<b> ' . $sql['bad_tipo'] . '</b> ' . 'con la siguiente información:';
            $html .= '<ul>';
            $html .= '<li> Identidad:' . ' ' . $sql['cedula_docente'];
            $html .= '<li> Nombres:' . ' ' . $sql['nombre_docente'];
            $html .= '<li> Apellidos:' . ' ' . $sql['apellido_docente'];
            $html .= '<li> Teléfono:' . ' ' . $sql['telefono_docente'];
            $html .= '<li> Celular:' . ' ' . $sql['telefono2_docente'];
            $html .= '<li> Motivo solicitud:' . ' ' . $sql['bad_motivo'];
            $html .= '<li> Estado solicitud:' . ' ' . $sql['bad_estado'];
            $html .= '<li> Fecha de solicitud:' . ' ' . $sql['bad_fecha_solicitud'];
            $html .= '<hr>';
            $html .= '<li> Fecha cita:' . ' ' . $sql['bad_fecha_acepta'];
            $html .= '<li> Observacón:' . ' ' . $sql['bad_obsaceptacion'];
            $html .= '<li> Aceptado por:' . ' ' . $sql['bad_usuario_acepta'];
            $html .= '</ul>';
            $html .= '<hr>';
            $html .= 'En la mayor brevedad prosible serás contactado por un funcionario de bienestar institucional<br>';
            $html .= '</div>';
            $html .= '</body>';
            $html .= '</html>';
            $mail->MsgHTML($html);
            $mail->SetFrom('coordbienestar1@scv.edu.co', utf8_decode('Nueva Solicitud'));
            $mail->Subject = utf8_decode("Nueva solicitud No" . " " . $sql['bad_solicitud'] . " " . $sql['bad_tipo']);
            $mail->AddAddress($sql['email_docente']);
            $mail->AddAddress('coordbienestar1@scv.edu.co');
            $mail->AddAddress('josegaitan123@gmail.com');
            $mail->IsHTML(true);
            $mail->smtpConnect(array("ssl" => array(
                "verify_peer" => false,
                "verify_peer_name" => false,
                "allow_self_signed" => true
            )));

            if ($mail->Send()) {
                $json = json_encode(array("success" => true, "mensaje" => "Aceptación solicitud creada exitosamente, hemos enviado un correo de notificación con copia al departamento de bienestar institucional"));
            } else {

                //si hay error en el envio
                $json = json_encode(array("success" => false, "mensaje" => $sql['email_docente']->ErrorInfo));
            }
        } else {

            $json = json_encode(array("success" => false, "mensaje" => "No se ha podido actualizar la información. Por favor intentelo de nuevo"));
        }

        break;

//case registrar seguimiento de solicitud docente
  case 'RegistrasSeguimientoSolicitudDocente':
        if (isset($_POST['idsolicitud_docente'])) {
            $idsoliditud = $_POST['idsolicitud_docente'];
        }
        if (isset($_POST['Sseguimiento_docente'])) {
            $observacion = trim($_POST['Sseguimiento_docente']);
        }

        if (isset($_POST['usuario_sesion'])) { $usuariosesion = strtoupper($_POST['usuario_sesion']);}

        $query = $bien->RegistrasSeguimientoSolicitudDocente($idsoliditud, $observacion, $usuariosesion);

        if ($query) {
            $json = json_encode(array("success" => true, "mensaje" => "Seguimiento registrado"));
            //cambiar estado de la solicitud
            $query = $bien->CambiarEstadoSolicitudDocente($idsoliditud, $usuariosesion);
        } else {
            $json = json_encode(array("success" => false, "mensaje" => "No fue posible registrar el seguimiento"));
        }

        break;



        case 'CargarHistorialSeguimientoDocente':
            if (isset($_POST['idsolicitud_docente'])) { $idsoliditud = $_POST['idsolicitud_docente'];     }
    
            $resultado = $bien->CargarHistorialSeguimientoDocente($idsoliditud);
            $lista = array();
            foreach ($resultado as $data) {
                array_push(
                    $lista,
                    array(
                        'bsd_seguimiento' => $data['bsd_seguimiento'],
                        'bsd_observacion' => $data['bsd_observacion'],
                        'bsd_fecha_seguimiento' => $data['bsd_fecha_seguimiento'],
                        'bsd_usuario_seguimiento' => $data['bsd_usuario_seguimiento'],
                        'bsd_idsolicitudfk' => $data['bsd_idsolicitudfk']
                    )
                );
            }
            if (count($lista) != 0) {
                $json = json_encode(array("success" => true, "lista" => $lista));
            } else {
                $json = json_encode(array("success" => false, 'mensaje' => "No se encontró información"));
            }
            break;



      //Case para eliminar items de seguimiento paa estudiante
      case 'EliminarItemSeguimientoDocente':
        if (isset($_POST['bs_seguimiento_docente'])) {
            $bs_seguimiento = trim($_POST['bs_seguimiento_docente']);
        }
        $query = $bien->EliminarItemSeguimientoDocente($bs_seguimiento);

        if ($query) {
            $json = json_encode(array("success" => true, "mensaje" => "Item seguimiento eliminado"));
        } else {
            $json = json_encode(array("success" => false, "mensaje" => "No fue posible registrar el seguimiento"));
        }

        break;



//Case para cancelar solicitud del docente 
    case 'CancelarSolicitudDocente':
        if (isset($_POST['Cid_solicitud_docente'])) {
            $idsolicitud = $_POST['Cid_solicitud_docente'];
        }
        if (isset($_POST['bad_obscancela_docente'])) {
            $cancelacion = trim($_POST['bad_obscancela_docente']);
        }

        if (isset($_POST['usuario_sesion'])) { $usuariosesion = strtoupper($_POST['usuario_sesion']);}


        $query = $bien->CancelarSolicitudDocente($idsolicitud, $cancelacion, $usuariosesion);

        if ($query) {

            $sql = $bien->EnviarEmailSolicitudDocente($idsolicitud);

            $html = "<!DOCTYPE html>";
            $html .= "<html>";
            $html .= "<head>";
            $html .= "<meta charset='UTF-8'>";
            $html .= "</head>";
            $html .= "<body>";
            $html .= '<img src="https://scv.edu.co/portal/wp-content/uploads/2020/11/logo-hotizontal.png"/>';
            $html .= "<div di='contenedor'>";
            $html .= '<hr>';
            $html .= '<b>Apreciado Estudiante(a)</b><br>';
            $html .= '<b>Bienestar Institucional:</b><br>';
            $html .= 'Hemos cancelado su solicitud, <b>BIENESTAR INSTITUCIONAL</b> por los siguientes motivos :';
            $html .= '<ul>';
            $html .= '<li> Identidad:' . ' ' . $sql['cedula_docente'];
            $html .= '<li> Nombres:' . ' ' . $sql['nombre_docente'];
            $html .= '<li> Apellidos:' . ' ' . $sql['apellido_docente'];
            $html .= '<li> Teléfono:' . ' ' . $sql['telefono_docente'];
            $html .= '<li> Celular:' . ' ' . $sql['telefono_docente'];
            $html .= '<li> Motivo solicitud:' . ' ' . $sql['bad_motivo'];
            $html .= '<li> Estado solicitud:' . ' ' . $sql['bad_estado'];
            $html .= '<li> Fecha de solicitud:' . ' ' . $sql['bad_fecha_solicitud'];
            $html .= '<hr>';
            $html .= '<li> Fecha cancelación:' . ' ' . $sql['bad_fecha_cancelacion'];
            $html .= '<li> Motivo cancelación:' . ' ' . $sql['bad_obscancelacion'];
            $html .= '<li> Cancelador por:' . ' ' . $sql['bad_usuario_cancela'];
            $html .= '</ul>';
            $html .= '<hr>';
            $html .= 'Puede realizar una nueva solicitud, para una nueva atención estaremos comununicando con usted en la mayor brevedad prosible<br>';
            $html .= '</div>';
            $html .= '</body>';
            $html .= '</html>';
            $mail->MsgHTML($html);
            $mail->SetFrom('coordbienestar1@scv.edu.co', utf8_decode('Nueva Solicitud'));
            $mail->Subject = utf8_decode("Solicitud cancelada No" . " " . $sql['bad_solicitud'] . " " . $sql['bad_tipo']);
            $mail->AddAddress($sql['email_docente']);
            $mail->AddAddress('coordbienestar1@scv.edu.co');
            $mail->IsHTML(true);
            $mail->smtpConnect(array("ssl" => array(
                "verify_peer" => false,
                "verify_peer_name" => false,
                "allow_self_signed" => true
            )));

            if ($mail->Send()) {
                $json = json_encode(array("success" => true, "mensaje" => "Solicitud cancelada, hemos enviado un email de notificación menciónnado el motivo de cancelación de la solicitud"));
            } else {

                //si hay error en el envio
                $json = json_encode(array("success" => false, "mensaje" => $sql['email_estudiante']->ErrorInfo));
            }
        } else {
            $json = json_encode(array("success" => false, "mensaje" => "No fue posible registrar el seguimiento"));
        }

        break;

//funcion para cerrar la solicitud del docente
case 'CerrarSolicitudDocente':
    if (isset($_POST['Ceid_solicitud_docente'])) {
        $idsolicitud = $_POST['Ceid_solicitud_docente'];
    }
    if (isset($_POST['usuario_sesion'])) { $usuariosesion = strtoupper($_POST['usuario_sesion']);}

    $query = $bien->CerrarSolicitudDocente($idsolicitud, $usuariosesion);

    if ($query) {
        $json = json_encode(array("success" => true, "mensaje" => "Solicitud cerrada exitosamente"));
    } else {
        $json = json_encode(array("success" => false, "mensaje" => "No fue posible realizar el cierre"));
    }

    break;

 //funcion para la carga acdemica de docentes
case 'ConsultaCargaAcademicaDocente':  
    if(isset($_GET['periodo'])){$periodo=$_GET['periodo'];}
    $resultado=$bien->ConsultaCargaAcademicaDocente($periodo);    
   $j=1;
        foreach($resultado as $datos => $data){        
            $infogrupo = '<button class="btn btn-sm btn-primary fa fa-legal data-toggle="modal" 
            onclick="InfoGrupo('.$data['id_curso_cargafk'].',
                                         '.$data['id_periodo_cargafk'].',
                                         \''.$data['periodo'].'\',
                                         \''.$data['codigo_curso'].'\',
                                         '.$data['cantidad'].',
                                         \''.$data['nombre_ambiente'].'\',
                                         \''.$data['nombre_modulo'].'\',
                                         \''.$data['nombre_sede'].'\',
                                         \''.$data['nombre_horario'].'\',
                                         \''.$data['dia_horario'].'\',
                                         \''.$data['nombre_docente'].'\',
                                         \''.$data['apellido_docente'].'\',
                                         \''.$data['fechainicio'].'\',
                                         \''.$data['fechafin'].'\')"> </button>';
            array_push($table['data'], array($j, 
                        $data['periodo'],
                        $data['codigo_curso'],
                        $data['cantidad'],
                        $data['nombre_ambiente'],
                        $data['nombre_modulo'].'<br><span style="color:red;width:10px;">'.$data['nombre_sede'].'/'. $data['nombre_horario'].'/'.$data['dia_horario'].'</span>',
                        $data['nombre_docente'].' '.$data['apellido_docente'],                       
                        $infogrupo));
            $j++;
        }
        $json = json_encode($table);



break;
  
//case para la carga de fechas de consulta de asistencia
case 'CargarDesdeAsistencia':
    if(isset($_GET['Fcurso'])){   $Fcurso   = $_GET['Fcurso'];  }
    if(isset($_GET['Fperiodo'])){ $Fperiodo = $_GET['Fperiodo'];  }
  
    $resultado=$bien->CargarDesdeAsistencia($Fcurso, $Fperiodo);
    $json=json_encode($resultado);
break;

case 'CargarHastaAsistencia':
    if(isset($_GET['Didcurso'])){   $Dcurso   = $_GET['Didcurso'];  }
    if(isset($_GET['Didperiodo'])){ $Dperiodo = $_GET['Didperiodo'];  }
    if(isset($_GET['Ddesde'])){     $Ddesde   = $_GET['Ddesde'];  }  
    $resultado=$bien->CargarHastaAsistencia($Dcurso, $Dperiodo, $Ddesde);
    $json=json_encode($resultado);
break;

//fin caso
case 'IndicadorInasistencia':
    if(isset($_POST['Didcurso'])){      $curso   = $_POST['Didcurso'];  }
    if(isset($_POST['Didperiodo'])){    $periodo = $_POST['Didperiodo'];  }
    if(isset($_POST['txtdesdefecha'])){ $desde   = $_POST['txtdesdefecha'];  }
    if(isset($_POST['txthastafecha'])){ $hasta   = $_POST['txthastafecha'];  }

    $resultado = $bien->IndicadorInasistencia($curso, $periodo, $desde, $hasta);
    $lista = array();
    foreach($resultado as $data){
    array_push($lista,
          array('id_asistencia'=>$data['id_asistencia'],
                'id_asistencia_cursofk'=>$data['id_asistencia_cursofk'],
                'id_asistencia_periodofk'=>$data['id_asistencia_periodofk'],
                'total_inasistencias'=>$data['total_inasistencias']));
    }
   if(count($lista) != 0){
      $json = json_encode(array("success"=>true, 'lista'=>$lista));
  
    }else{
       $json = json_encode(array("success"=>false, 'mensaje'=>"No se encoentraron registros de asistencias"));
    }
   break;

//funcion para la lista de las inasistencias de los estudiantes 
case 'ListarInasistencia':
    if(isset($_POST['Didcurso'])){      $curso   = $_POST['Didcurso'];  }
    if(isset($_POST['Didperiodo'])){    $periodo = $_POST['Didperiodo'];  }
    if(isset($_POST['txtdesdefecha'])){ $desde   = $_POST['txtdesdefecha'];  }
    if(isset($_POST['txthastafecha'])){ $hasta   = $_POST['txthastafecha'];  }

    $resultado = $bien->ListarInasistencia($curso, $periodo, $desde, $hasta);
    $lista = array();
    foreach($resultado as $data){
    array_push($lista,
          array('id_asistencia'=>$data['id_asistencia'],
                'id_asistencia_matriculacursofk'=>$data['id_asistencia_matriculacursofk'],
                'id_asistencia_cursofk'=>$data['id_asistencia_cursofk'],
                'id_asistencia_periodofk'=>$data['id_asistencia_periodofk'],
                'nombre_estudiante'=>$data['nombre_estudiante'],
                'apellido_estudiante'=>$data['apellido_estudiante'],
                'email_estudiante'=>$data['email_estudiante'],
                'telefono_estudiante'=>$data['telefono_estudiante'],
                'celular_estudiante'=>$data['celular_estudiante'],
                'fecha_asistencia'=>$data['fecha_asistencia'],
                'estado_seguimiento'=>$data['estado_seguimiento'],
                'concepto_asistencia'=>$data['concepto_asistencia']));
    }
   if(count($lista) != 0){
      $json = json_encode(array("success"=>true, 'lista'=>$lista));
  
    }else{
       $json = json_encode(array("success"=>false, 'mensaje'=>"No se encoentraron registros de asistencias"));
    }
   break;


//case para listar conceptos de las ausencias

case'ListarAusencias':
    $table = array('data' =>array() );
    $tabla = $bien->ListarAusencias();
    $j=1;
        foreach($tabla as $datos => $data){
            if($data['bs_estado_ausencia']=='on'){
                $estado ='Habilitado';
            }else if($data['bs_estado_ausencia']=='off'){
                $estado ='Deshabilitado';
            }else{
                $estado = 'Error';
            }


            $edit = '<div class="btn btn-sm btn-warning fa fa-pencil-square-o data-toggle="modal" 
            onclick="ModalEditarAusencia('.$data['id_ausencia'].',
                                       \''.$data['bs_descripcion_ausencia'].'\',
                                       \''.$data['bs_estado_ausencia'].'\')"> </div>';

            $delete = '<div class="btn btn-sm btn-danger fa fa-trash-o" data-toggle="modal" data-target="modalconfirmar" onClick="FeEditEstado('.$data["id_ausencia"].',\'off\')"> </div>';

            $restore = '<div class="btn btn-sm btn-success glyphicon glyphicon-check" data-toggle="modal" data-target="modalconfirmar" onClick="FeEditEstado('.$data["id_ausencia"].', \'on\')"></div>';
            
            if($data["bs_estado_ausencia"] == 'on'){
                 $opcion = $edit.' '.$delete;
              }else{
                 $opcion = $restore;
              }
            array_push($table['data'], array($j, 
                                    $data['bs_descripcion_ausencia'],
                                    $estado,
                                    $opcion));
            $j++;
        }
        $json = json_encode($table);
    
    break;
//case registros de conceptos de asistencias
case 'RegistrarConcepto':
    if (isset($_POST['Rconcepto'])) {         $Rconcepto = $_POST['Rconcepto'];}
    if (isset($_POST['Restado_concepto'])) {  $Restado = $_POST['Restado_concepto'];}

    $query = $bien->RegistrarConcepto($Rconcepto, $Restado);

    if ($query) {
        $json = json_encode(array("success" => true, "mensaje" => "Concepto registrado"));
        //cambiar estado de la solicitud
     } else {
        $json = json_encode(array("success" => false, "mensaje" => "No fue posible registrar el concepto"));
    }

    break;


//case editar conceptos de asistencias
case 'EditarConcepto':
    if (isset($_POST['id_concepto'])) {                $id = $_POST['id_concepto'];}
    if (isset($_POST['txtnombre_concepto'])) {         $nombre = $_POST['txtnombre_concepto'];}
    if (isset($_POST['txtestado_concepto'])) {         $estado = $_POST['txtestado_concepto'];}

    $query = $bien->EditarConcepto($id, $nombre, $estado);

    if ($query) {
        $json = json_encode(array("success" => true, "mensaje" => "Concepto actualizado"));
        //cambiar estado de la solicitud
     } else {
        $json = json_encode(array("success" => false, "mensaje" => "No fue posible actualizar el concepto"));
    }

    break;

  //funcion para cambiar el estado de los conceptos
    case'EditarEstadoConcepto':
        $query = $bien->EditarEstadoConcepto($codigo, $estado);
           if($query){
               $json = json_encode(array("success"=>true));
           }else{
               $json = json_encode(array("success" => false,"mensaje" => "No se ha podido actualizar la información. Por favor intentelo de nuevo"));
           }
   break;


   case 'CargarAusencias':
    $resultado=$bien->CargarAusencias();
    $json=json_encode($resultado);
    break;

case 'RegistrarSeguimiento':
    if (isset($_POST['txtausencia'])) {                $txtausencia = $_POST['txtausencia'];}
    if (isset($_POST['txtobservacion_ausencia'])) {    $observacion = $_POST['txtobservacion_ausencia']; }
    if (isset($_POST['usuario_sesion'])) {             $usuariosesion = strtoupper($_POST['usuario_sesion']);}
    if (isset($_POST['id_asistencia'])) {              $idasistencia = $_POST['id_asistencia'];}
    

      $query = $bien->RegistrarSeguimiento($txtausencia,$observacion,$usuariosesion,$idasistencia);
        if($query){



            $sql = $bien->EnviarEmailSeguimiento($idasistencia);

            $html = "<!DOCTYPE html>";
            $html .= "<html>";
            $html .= "<head>";
            $html .= "<meta charset='UTF-8'>";
            $html .= "</head>";
            $html .= "<body>";
            $html .= '<img src="https://scv.edu.co/portal/wp-content/uploads/2020/11/logo-hotizontal.png"/>';
            $html .= "<div di='contenedor'>";
            $html .= '<hr>';
            $html .= '<b>Apreciado Estudiante(a)</b><br>';
            $html .= '<b>Bienestar Institucional:</b><br>';
            $html .= 'Hemos enviado esta notificación como resultado al seguimiento por inasistencia o fallas registradas con la siguiente información :';
            $html .= '<ul>';
            $html .= '<li> Identidad:' . ' ' . $sql['identificacion'];
            $html .= '<li> Nombres Estudiante:' . ' ' .$sql['nombre_estudiante'].''.$sql['apellido_estudiante'];
            $html .= '<li> Módulo cursado:' . ' ' . $sql['nombre_modulo'];
            $html .= '<li> Périodo:' . ' ' . $sql['periodo'].''.'('. $sql['fechainicio'].' '.$sql['fechafin'] .')';
            $html .= '<li> Docente:' . ' ' . $sql['nombre_docente'].' '.$sql['apellido_docente'];
            $html .= '<hr>';
            $html .= '<li> Descripción ausencia:' . ' ' . $sql['bs_descripcion_ausencia'];
            $html .= '<li> Observación seguimiento:' . ' ' . $sql['bsseg_observacion'];           
            $html .= '<li> Fecha seguimiento:' . ' ' . $sql['bsseg_fecha_seguimiento'];
            $html .= '<li> Seguimiento realizado por:' . ' ' . $sql['bsseg_usuario'];
            $html .= '</ul>';
            $html .= '<hr>';
            $html .= 'Esto es un sistema de notificación automático, por lo tanto no se debe responder, cualquier duda puede comunicarse al departamento de <strong> BIENESTAR INSTITUCIONAL</strong><br>';
            $html .= '</div>';
            $html .= '</body>';
            $html .= '</html>';
            $mail->MsgHTML($html);
            $mail->SetFrom('coordbienestar1@scv.edu.co', utf8_decode('Nuevo Seguimiento'));
            $mail->Subject = utf8_decode("Seguimiento No" . " " . $sql['id_bsseginasistencia'] . "|" . $sql['bsseg_fecha_seguimiento']);
            $mail->AddAddress($sql['email_estudiante']);
            $mail->AddAddress('coordbienestar1@scv.edu.co');
            $mail->IsHTML(true);
            $mail->smtpConnect(array("ssl" => array(
                "verify_peer" => false,
                "verify_peer_name" => false,
                "allow_self_signed" => true
            )));

            if ($mail->Send()) {
                $json = json_encode(array("success" => true, "mensaje" => "Seguimiento registrado, hemos enviado un email de notificación con las observaciónes resgistradas"));
            } else {

                //si hay error en el envio
                $json = json_encode(array("success" => false, "mensaje" => $sql['email_estudiante']->ErrorInfo));
            }

              $json = json_encode(array("success" => true, "mensaje" => "Seguimiento registrado, hemos enviado un email de notificación con las observaciónes resgistradas"));
         

        }else{
            $json = json_encode(array("success" => false,"mensaje" => "No se ha podido actualizar la información. Por favor intentelo de nuevo"));
        }

        if ($txtausencia<>'1'){
            $bien->CambiarEstadoSeguimiento($idasistencia);
        
        }
    break;



//funcion para la lista del resultado del seguimiento de estudiantes con ausesncia
case 'ResultadoSeguimiento':

   if(isset($_GET['periodoseguimiento'])){$periodo=$_GET['periodoseguimiento'];}
   $resultado=$bien->ResultadoSeguimiento($periodo);    
  $j=1;
       foreach($resultado as $datos => $data){        

           array_push($table['data'], array($j, 
                                            $data['periodo'],
                                            trim('<span style="font-weight: bold">'.$data['identificacion']).'</span>'.'<br>'. trim($data['nombre_estudiante']).' '.trim($data['apellido_estudiante']),
                                            trim('<span style="font-weight: bold">'.$data['bs_descripcion_ausencia']).'</span>'.'<br><span style="font-size:12px;color:#716B6A;">'.trim($data['bsseg_observacion']).'<br>'. trim($data['bsseg_fecha_seguimiento']).'</span>',
                                            trim('<span style="font-weight: bold;color:red;">'.$data['fecha_asistencia']).'</span>',
                                            $data['bsseg_usuario']));
           $j++;
       }
       $json = json_encode($table);
       break;


//funcion para la lista de las inasistencias de los estudiantes 
case 'ComportamientoInasistencia':
    if(isset($_GET['periodocomportamiento'])){    $periodo = $_GET['periodocomportamiento'];  }
   
    $resultado = $bien->ComportamientoInasistencia($periodo);
    $lista = array();
    foreach($resultado as $data){
         $res = $bien->HallarAsistencias($periodo, $data['id_curso_cargafk']);

         if ($res!=''){
            $cantidad=$res['asistencias'];
     

         $inas = $bien->HallarInasistencia($periodo, $data['id_curso_cargafk']);
        
         if ($inas!=''){
              $inasistencias=$inas['cantidad_inasistencia']; //no assitencias
              $totalpontencial=$cantidad * $data['cantidad']; //cantidad de fechas * cantidad de estusdiantes
              $porinasistencia=round(($inasistencias*100)/$totalpontencial,1);
             // $porinasistencia=round(100-$porasistencia,1);        

          array_push($lista,
          array('id_curso_cargafk'=>$data['id_curso_cargafk'],
                'cantidad'=>$data['cantidad'],
                'periodo'=>$data['periodo'],
                'codigo_curso'=>$data['codigo_curso'],
                'nombre_programa'=>$data['nombre_programa'],
                'nombre_sede'=>$data['nombre_sede'],
                'nombre_horario'=>$data['nombre_horario'],
                'dia_horario'=>$data['dia_horario'],
                'asistencias'=>$totalpontencial,
                'inasistencias'=>$inasistencias,
                'porinasistencia'=>$porinasistencia
                
            ));
    }
}
}
   if(count($lista) != 0){
      $json = json_encode(array("success"=>true, 'lista'=>$lista));
  
    }else{
       $json = json_encode(array("success"=>false, 'mensaje'=>"No se encoentraron registros de asistencias"));
    }
   break;
  
  

  //funcion para la lista de las inasistencias de los estudiantes 
case 'GrupoSinAsistencia':
    if(isset($_GET['periodocomportamiento'])){    $periodo = $_GET['periodocomportamiento'];  }
   
    $resultado = $bien->GrupoSinAsistencia($periodo);
    $listado = array();
    foreach($resultado as $data){
            

          array_push($listado,
          array('id_asistencia_modulo'=>$data['id_asistencia_modulo'],
                'codigo_curso'=>$data['codigo_curso'],
                'periodo'=>$data['periodo'],
                'id_periodo_asistenciafk'=>$data['id_periodo_asistenciafk'],
                'codigo_curso'=>$data['codigo_curso'],
                'nombre_docente'=>$data['nombre_docente'],
                'apellido_docente'=>$data['apellido_docente'],
                'email_docente'=>$data['email_docente'],
                'nombre_sede'=>$data['nombre_sede'],
                'nombre_horario'=>$data['nombre_horario'],
                'dia_horario'=>$data['dia_horario']
                
            ));
    }

   if(count($listado) != 0){
      $json = json_encode(array("success"=>true, 'listado'=>$listado));
  
    }else{
       $json = json_encode(array("success"=>false, 'mensaje'=>"No se encoentraron registros de asistencias"));
    }
   break;

   case 'BuscarEstudiantes':
    if(isset($_POST['valor'])){$valor=strtoupper($_POST['valor']);}   
    $query=$bien->BuscarEstudiantes($valor); 
 
     if ($valor != '') {
         $json = json_encode(array('success' => true, 'tabla' => $query, 'mensaje' => 'si hay'));
     } else {
         $json = json_encode(array('success' => false, 'tabla' => $query, 'mensaje' => 'no hay'));
     }
     break;


case 'EnviarEmailRecordatorio':
    if(isset($_GET['asistencia'])){    $asistencia = $_GET['asistencia'];  }
    if(isset($_GET['periodoAsistencia'])){    $periodo = $_GET['periodoAsistencia'];  }
    
        
                $sql = $bien->EnviarEmailRecordatorio($periodo, $asistencia);
          
                                      
                $html = "<!DOCTYPE html>";
                $html .= "<html>";
                $html .= "<head>";
                $html .= "<meta charset='UTF-8'>";
                $html .= "</head>";
                $html .= "<body>";
                $html .= '<img src="https://scv.edu.co/portal/wp-content/uploads/2020/11/logo-hotizontal.png"/>';
                $html .= "<div di='contenedor'>";
                $html .= '<hr>';
                $html .= '<b>Apreciado Docente:</b><br>';
                $html .= '<b>'.$sql['nombre_docente'].''.$sql['apellido_docente'] .'</b><br>';
                $html .= '<b>Bienestar Institucional:</b><br>';
                $html .= 'Hemos enviado esta notificación como recordatorio para el registro de asistencia a los grupos que tiene a cargo en el periodo'.' '.$sql['periodo'] .' :';
                $html .= '<ul>';
                $html .= '<li> Curso:' . ' ' . $sql['codigo_curso'];
                $html .= '<li> Sede/horario:' . ' ' .$sql['nombre_sede'].'/'.$sql['nombre_horario'].'/'.$sql['dia_horario'];
                $html .= '<li> Módulo:' . ' ' . $sql['nombre_modulo'];
                $html .= '<li> Périodo:' . ' ' . $sql['periodo'].''.'('. $sql['fechainicio'].' '.$sql['fechafin'] .')';
                $html .= '<li> Docente:' . ' ' . $sql['nombre_docente'].' '.$sql['apellido_docente'];
                $html .= '</ul>';
                $html .= '<hr>';
                $html .= 'Esto es un sistema de notificación automático, por lo tanto no se debe responder, cualquier duda puede comunicarse al departamento de <strong> BIENESTAR INSTITUCIONAL</strong><br>';
                $html .= '</div>';
                $html .= '</body>';
                $html .= '</html>';
                $mail->MsgHTML($html);
                $mail->SetFrom('coordbienestar1@scv.edu.co', utf8_decode('Recordatorio Registro asistencia'));
                $mail->Subject = utf8_decode("Recordatorio RA" . " " . $sql['periodo'] . "|" . $sql['codigo_curso']);
                $mail->AddAddress($sql['email_docente']);
                $mail->AddAddress('coordbienestar1@scv.edu.co');
                $mail->IsHTML(true);
                $mail->smtpConnect(array("ssl" => array(
                    "verify_peer" => false,
                    "verify_peer_name" => false,
                    "allow_self_signed" => true
                )));
    
                if ($mail->Send()) {
                    $json = json_encode(array("success" => true, "mensaje" => "OK..".$sql['email_docente']));
                } else {
    
                    //si hay error en el envio
                    $json = json_encode(array("success" => false, "mensaje" => $mail->ErrorInfo));
                }
        break;
    
//funcion para registro de retiro de estudiantiante
    case'RegistrarRetiro':
        if (isset($_POST['txtestado'])) {       $estado = $_POST['txtestado'];}
        if (isset($_POST['txtobservacion'])) {  $observacion = $_POST['txtobservacion'];}
        if (isset($_POST['id_estudiante'])) {   $estudiante = $_POST['id_estudiante'];}
        if (isset($_POST['usuario_sesion'])) {  $usuario = $_POST['usuario_sesion'];}

        $query = $bien->RegistrarRetiro($observacion, $estudiante, $usuario);
           if($query){
               //cambia estao del estudiante aplazado o retirado
               $res=$bien->CambiarEstadoEstudiante($estudiante,$estado);
               if($res){
                $json = json_encode(array("success"=>true,"mensaje"=>"Cambios realizados"));
             
                 }else{
               $json = json_encode(array("success" => false,"mensaje" => "No se ha podido actualizar la información. Por favor intentelo de nuevo"));
           }
        }
   break;


  }
echo $json;
