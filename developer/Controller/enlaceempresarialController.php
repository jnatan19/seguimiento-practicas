<?php
session_start();
date_default_timezone_set("America/Bogota");
header('content-type: application/json; charset=utf-8');
require('../Models/EnlaceEmp.php');
require("../phpmailer/class.phpmailer.php"); 
require("../phpmailer/class.smtp.php");

$em = new EnlaceEmp();
    if(isset($_GET['case'])){  $case = $_GET['case']; }


//variables para edición de informacion
if(isset($_POST['id_solicitud'])){  $id_solicitud = $_POST['id_solicitud'];}
if(isset($_POST['estado'])){        $estado = $_POST['estado'];}
if(isset($_POST['id_empresa'])){    $id_empresa = $_POST['id_empresa'];}
if(isset($_POST['nit_empresa'])){   $nit_empresa = $_POST['nit_empresa'];}
if(isset($_POST['empresa'])){       $empresa = $_POST['empresa'];}
//fin variables

//variables para la opciones de edicion de solicitudes
if(isset($_POST['txtmotivo'])) {           $txtmotivo           = $_POST['txtmotivo'];}
if(isset($_POST['txtCidsolicitud'])) {     $txtCidsolicitud    = $_POST['txtCidsolicitud'];}

//variables para el proceso de las solicitudes
if(isset($_POST['txtPobservacion'])) {     $txtPobservacion           = $_POST['txtPobservacion'];}
if(isset($_POST['txtPidsolicitud'])) {     $txtPidsolicitud           = $_POST['txtPidsolicitud'];}

//variables para la asignacion de las solicitudes
if(isset($_POST['txtAobservacion'])) {     $txtAobservacion           = $_POST['txtAobservacion'];}
if(isset($_POST['txtAidsolicitud'])) {     $txtAidsolicitud           = $_POST['txtAidsolicitud'];}

//fin funcion

//variables envio de email
$mail = new PHPMailer();
$mail->IsSMTP();
$mail->SMTPAuth = true;
$mail->SMTPKeepAlive = true; 
$mail->SMTPSecure = "tls";
$mail->SMTPDebug  = 0;
$mail->Host = 'smtp.gmail.com';
$mail->Port = 587;
$mail->Username = "info@scv.edu.co";
$mail->Password = "info2021*";
$mail->Charset='utf-8';


$table = array(
    'data' => array()
    );
switch($case){

  //lista de todas las solicitudes  
    case 'VerSolicitudes':    
        $areas=$em->VerSolicitudes();     
        $registros = array();
                foreach($areas as $data){
                    array_push($registros,
                        array('id_solicitudp'=>$data['id_solicitudp'],
                              'nombre_empresa'=> strtoupper($data['nombre_empresa']),
                              'nombre_programa'=>$data['nombre_programa'],
                              'nombre_municipio'=>$data['nombre_municipio'],
                              'npracticante_solicitudp'=>$data['npracticante_solicitudp'],
                              'estado_solicitud'=>$data['estado_solicitud'],
                              'valor_solicitud'=>$data['valor_solicitud'],
                              'fecha_solicitudp'=>$data['fecha_solicitudp'],
                              'descripcion_solicitudp'=>$data['descripcion_solicitudp'],
                              'requisitos_solicitudp'=>$data['requisitos_solicitudp'],
                            ));
                } 
                if(count($registros) != 0){
                    $json = json_encode(array("success"=>true, 'registros'=>$registros));
                }else{
                    $json = json_encode(array("success"=>false, 'mensaje'=>"No hay solicitudes"));
                }
    break;

//lista de las solicitudes canceladas
    case 'VerSolicitudesCanceladas':    
        $listas=$em->VerSolicitudesCanceladas();     
        $registros = array();
                foreach($listas as $data){
                    array_push($registros,
                        array('id_solicitudp'=>$data['id_solicitudp'],
                              'nombre_empresa'=> strtoupper($data['nombre_empresa']),
                              'nombre_programa'=>$data['nombre_programa'],
                              'npracticante_solicitudp'=>$data['npracticante_solicitudp'],
                              'fecha_cancelacion_solicitud'=>$data['fecha_cancelacion_solicitud'],
                              'fecha_solicitudp'=>$data['fecha_solicitudp'],
                              'motivo_cancelacion'=>$data['motivo_cancelacion'],
                              'estado_solicitud'=>$data['estado_solicitud'],
                              'valor_solicitud'=>$data['valor_solicitud']
                            ));
                } 
                if(count($registros) != 0){
                    $json = json_encode(array("success"=>true, 'registros'=>$registros));
                }else{
                    $json = json_encode(array("success"=>false, 'mensaje'=>"No hay solicitudes canceladas"));
                }
    break;

//lista de las solicitudes procesadas
case 'VerSolicitudesProcesadas':    
    $listas=$em->VerSolicitudesProcesadas();     
    $registros = array();
            foreach($listas as $data){
                array_push($registros,
                    array('id_solicitudp'=>$data['id_solicitudp'],
                          'nombre_empresa'=> strtoupper($data['nombre_empresa']),
                          'nombre_programa'=>$data['nombre_programa'],
                          'npracticante_solicitudp'=>$data['npracticante_solicitudp'],
                          'fecha_proceso_solicitud'=>$data['fecha_proceso_solicitud'],
                          'fecha_solicitudp'=>$data['fecha_solicitudp'],
                          'observacion_proceso'=>strtoupper($data['observacion_proceso']),
                          'estado_solicitud'=>$data['estado_solicitud'],
                          'valor_solicitud'=>$data['valor_solicitud']
                        ));
            } 
            if(count($registros) != 0){
                $json = json_encode(array("success"=>true, 'registros'=>$registros));
            }else{
                $json = json_encode(array("success"=>false, 'mensaje'=>"No hay solicitudes en proceso"));
            }
break;

//lista de las solicitudes asignadas
case 'VerSolicitudesAsignadas':    
    $listas=$em->VerSolicitudesAsignadas();     
    $registros = array();
            foreach($listas as $data){
                array_push($registros,
                    array('id_solicitudp'=>$data['id_solicitudp'],
                          'nombre_empresa'=> strtoupper($data['nombre_empresa']),
                          'observacion_cierre'=> strtoupper($data['observacion_cierre']),
                          'fecha_cierre_solicitud'=> strtoupper($data['fecha_cierre_solicitud']),
                          'nombre_programa'=>$data['nombre_programa'],
                          'npracticante_solicitudp'=>$data['npracticante_solicitudp'],
                          'fecha_asignacion_solicitud'=>$data['fecha_asignacion_solicitud'],
                          'fecha_solicitudp'=>$data['fecha_solicitudp'],
                          'observacion_asignacion'=>strtoupper($data['observacion_asignacion']),
                          'estado_solicitud'=>$data['estado_solicitud'],
                          'valor_solicitud'=>$data['valor_solicitud']
                        ));
            } 
            if(count($registros) != 0){
                $json = json_encode(array("success"=>true, 'registros'=>$registros));
            }else{
                $json = json_encode(array("success"=>false, 'mensaje'=>"No hay solicitudes en proceso"));
            }
break;

    

    //detalles de las solicitudes 
    case 'Detalles':    
        $areas=$em->Detalles($id_solicitud);     
        $registros = array();
                foreach($areas as $data){
                    array_push($registros,
                        array('id_solicitudp'=>$data['id_solicitudp'],
                              'nombre_empresa'=>$data['nombre_empresa'],
                              'nombre_programa'=>$data['nombre_programa'],
                              'npracticante_solicitudp'=>$data['npracticante_solicitudp'],
                              'fecha_solicitudp'=>$data['fecha_solicitudp'],
                              'nombre_municipio'=>$data['nombre_municipio'],
                              'descripcion_solicitudp'=>$data['descripcion_solicitudp'],
                              'requisitos_solicitudp'=>$data['requisitos_solicitudp']));
                              
                } 
                if(count($registros) != 0){
                    $json = json_encode(array("success"=>true, 'registros'=>$registros));
                }else{
                    $json = json_encode(array("success"=>false, 'mensaje'=>"No hay solicitudes"));
                }
    break;

    //lista de informacion de las empresas
    case 'InfoEmpresa':    
        $areas=$em->InfoEmpresa($id_empresa);     
        $registros = array();
                foreach($areas as $data){
                    array_push($registros,
                        array('id_empresa'=>$data['id_empresa'],
                              'nombre_empresa'=>$data['nombre_empresa'],
                              'nit_empresa'=>$data['nit_empresa'],
                              'correo_empresa'=>$data['correo_empresa'],
                              'direccion_empresa'=>$data['direccion_empresa'],
                              'telefono_empresa'=>$data['telefono_empresa'],
                              'representante_empresa'=>$data['representante_empresa'],
                              'sector_empresa'=>$data['id_sectorfk'],
                              'municipio_empresa'=>$data['ciudad_empresa'],
                              'departamento_empresa'=>$data['id_departamentofk'],
                              'persona_contacto'=>$data['persona_contacto'],
                              'telefono_persona'=>$data['telefono_persona']
                            ));
                } 
                if(count($registros) != 0){
                    $json = json_encode(array("success"=>true, 'registros'=>$registros));
                }else{
                    $json = json_encode(array("success"=>true, 'registros'=>''));
                }
      break;
//  ver los documentos 
      case 'VerDocumentos':
        $tabla=$em->VerDocumentos($empresa);
        $registros=array();
          foreach($tabla as $archivos){
            array_push($registros, array(
              'id_documento'=>$archivos['id_documento'],
              'nombre_documento'=>$archivos['nombre_documento'],
              'url_documento'=>$archivos['url_documento'],
              'nombre_empresa'=>$archivos['nombre_empresa']));
          }$json = json_encode(array("success"=>true, 'registros'=>$registros));
        
          break;

  //elimiar empreas
      case 'EliminarEmpresa':
            $query = $em->EliminarUsuarioEmpresa($nit_empresa);
              if($query){
              $json = json_encode(array("success"=>true));
            }else{
              $json = json_encode(array("success"=>false, "mensaje"=>"No se ha podido eliminar el registro. Por favor intentelo de nuevo"));
            }
          break;
          case'EliminarArchivos'://7
            $tabla=$em->VerDocumentos($id_empresa);
            $registros=array();
              foreach($tabla as $archivos){
                    unlink($archivos['url_documento']);
              }
              $query = $em->EliminarArchivos($id_empresa);
              $em->EliminarEmpresa($id_empresa);
                if($query){
              $json = json_encode(array("success"=>true));
            }else{
              $json = json_encode(array("success"=>false, "mensaje"=>"No se ha podido eliminar el archivo. Por favor intentelo de nuevo"));
            }
        break;

  // cambiar de estado solicitud
        case'EditarEstado':
            $query = $em->EditarEstado($id_solicitud, $estado);
            $json="hola";
               if($query){
                $json = json_encode(array("success"=>true));
               }else{
                   $json = json_encode(array("success"=>false, "mensaje" => "No se pudo actualizar la información. Intentelo de nuevo."));
               }
        break;


   //funcion para la cancelacion de la solicitud
case 'CancelarSolicitud':
    $query=$em->CancelarSolicitud($txtCidsolicitud,$txtmotivo);

    if($query){
        $json = json_encode(array("success"=>true,"mensaje"=>"Solicitud Cancelada, hemos enviado un correo electrónico de notificación sobre la  cancelación de la solicitud"));
  

    }else{
        $json = json_encode(array("success"=>false,"mensaje"=>"No se pudo almacenar el registro"));
    }
break;    

   //funcion para  el proceso de la solicitud
 case 'ProcesarSolicitud':
    $query=$em->ProcesarSolicitud($txtPidsolicitud,$txtPobservacion);

    if($query){
        $json = json_encode(array("success"=>true,"mensaje"=>"Solicitud procesada, hemos enviado un correo electrónico de notificación"));
    }else{
        $json = json_encode(array("success"=>false,"mensaje"=>"No se pudo almacenar el registro"));
    }
break;     

//funcion asignar las solicitudes
case 'AsignarSolicitud':
    $query=$em->AsignarSolicitud($txtAidsolicitud,$txtAobservacion);

    if($query){
        $json = json_encode(array("success"=>true,"mensaje"=>"Solicitud Asignada, hemos enviado un correo electrónico de notificación"));
    }else{
        $json = json_encode(array("success"=>false,"mensaje"=>"No se pudo almacenar el registro"));
    }
break;    


case 'EnviarEmailCancelarSolicitud':
    
    //enviando email
    $info=$em->EmailSolicitud($txtCidsolicitud);

    if ($info!=''){

    $numero             =$info['id_solicitudp'];
    $empresa            = $info['nombre_empresa'];
    $correo             = $info['correo_empresa'];
    $fecha_solicitud    = $info['fecha_solicitudp'];
    $fecha_cancelacion  = $info['fecha_cancelacion_solicitud'];
    $practicantes       = $info['npracticante_solicitudp'];
    $programa           = $info['nombre_programa'];
    $descripcion        = $info['descripcion_solicitudp'];
    $requisitos         = $info['requisitos_solicitudp'];
    $motivo             = $info['motivo_cancelacion'];
    $estado             = $info['estado_solicitud'];
                     
          
        $html = "<!DOCTYPE html>";
                $html .= "<html>";
                $html .= "<head>";
                $html .="<body>";
                $html .= '<img src="https://scv.edu.co/portal/wp-content/uploads/2020/11/logo-hotizontal.png"/>';
                $html .= 'Sres:'.' '.'<b>'.$empresa.'</b><br>';
                $html .= 'El estado de la solicitud No'.' '.'<b>'.$numero.'</b> ha cambiando a '. ' ' .$estado .' <br>';
                $html .= '<hr>';
                $html .= 'Descripción de la solicitud.<br>';
                $html .= '<hr>';
                $html .= '<ul>';
                $html .= '<li>Empresa:'.' '.$empresa;
                $html .= '<li>No practicantes:'.' '.$practicantes;
                $html .= '<li>Programa académico:'.' '.$programa;
                $html .= '<li>Fecha de solicitud:'.' '.$fecha_solicitud;
                $html .= '<li>Descripción:'.' '.$descripcion;
                $html .= '<li>Requisitos:'.' '.$requisitos;
                $html .= '</ul>';
                $html .= '<hr>';    
                $html .= 'Descripción de la cancelación.<br>';
                $html .= '<hr>';
                $html .= '<li>Fecha de cancelación:'.' '.$fecha_cancelacion;
                $html .= '<li>Motivo cancelación:'.' '.$motivo;
                $html .= '</ul>';
                $html .= '</body>';
                $html .= '</html>';
                $mail->MsgHTML($html);

                $mail->SetFrom('info@scv.edu.co', utf8_decode('Enlace empresarial'));
                $mail->Subject = utf8_decode("Cambio de estado solicitud NO".$numero);
                $mail->AddAddress($correo);  
                $mail->addCC('enlace.emprearial@scv.edu.co');  
                $mail->IsHTML(true);
                $mail->smtpConnect( array("ssl" => array("verify_peer" => false,
                                                         "verify_peer_name" => false,
                                                         "allow_self_signed" => true)));
                if ($mail->Send()) {
                   $json = json_encode(array("success" => true, "Correo enviado satisfactoriamente"));     
                   }else{
                  $json=json_encode(array("success"=>false,"mensaje"=>$correo->ErrorInfo));
                 }
                 
   
       }else{
          $json = json_encode(array("success"=>false, "mensaje"=>"No encontrado para envio de email"));   
       }

       break;


case 'EnviarEmailProcesarSolicitud':    
        //enviando email
        $info=$em->EmailSolicitud($txtPidsolicitud);
     
        if ($info!=''){

            $numero             =$info['id_solicitudp'];
            $empresa            = $info['nombre_empresa'];
            $correo             = $info['correo_empresa'];
            $fecha_solicitud    = $info['fecha_solicitudp'];
            $fecha_proceso      = $info['fecha_proceso_solicitud'];
            $practicantes       = $info['npracticante_solicitudp'];
            $programa           = $info['nombre_programa'];
            $descripcion        = $info['descripcion_solicitudp'];
            $requisitos         = $info['requisitos_solicitudp'];
            $motivo             = $info['observacion_proceso'];
            $estado             = $info['estado_solicitud'];
                         
              
            $html = "<!DOCTYPE html>";
                    $html .= "<html>";
                    $html .= "<head>";
                    $html .="<body>";
                    $html .= '<img src="https://scv.edu.co/portal/wp-content/uploads/2020/11/logo-hotizontal.png"/>';
                    $html .= 'Sres:'.' '.'<b>'.$empresa.'</b><br>';
                    $html .= 'El estado de la solicitud No'.' '.'<b>'.$numero.'</b> ha cambiando a '. ' ' .$estado .' <br>';
                    $html .= '<hr>';
                    $html .= 'Descripción de la solicitud.<br>';
                    $html .= '<hr>';
                    $html .= '<ul>';
                    $html .= '<li>Empresa:'.' '.$empresa;
                    $html .= '<li>No practicantes:'.' '.$practicantes;
                    $html .= '<li>Programa académico:'.' '.$programa;
                    $html .= '<li>Fecha de solicitud:'.' '.$fecha_solicitud;
                    $html .= '<li>Descripción:'.' '.$descripcion;
                    $html .= '<li>Requisitos:'.' '.$requisitos;
                    $html .= '</ul>';
                    $html .= '<hr>';    
                    $html .= 'Descripción de inicio de proceso.<br>';
                    $html .= '<hr>';
                    $html .= '<li>Fecha de inicio de proceso:'.' '.$fecha_proceso;
                    $html .= '<li>Motivo cancelación:'.' '.$motivo;
                    $html .= '</ul>';
                    $html .= '</body>';
                    $html .= '</html>';
                    $mail->MsgHTML($html);
    
                    $mail->SetFrom('info@scv.edu.co', utf8_decode('Enlace empresarial'));
                    $mail->Subject = utf8_decode("Cambio de estado solicitud NO".$numero);
                    $mail->AddAddress($correo);  
                    $mail->addCC('enlace.emprearial@scv.edu.co');  
                    $mail->IsHTML(true);
                    $mail->smtpConnect( array("ssl" => array("verify_peer" => false,
                                                             "verify_peer_name" => false,
                                                             "allow_self_signed" => true)));
                    if ($mail->Send()) {
                       $json = json_encode(array("success" => true, "Correo enviado satisfactoriamente"));     
                       }else{
                      $json=json_encode(array("success"=>false,"mensaje"=>$correo->ErrorInfo));
                     }
                     
       
           }else{
              $json = json_encode(array("success"=>false, "mensaje"=>"No encontrado para envio de email"));   
           }
    
           break;


    case 'EnviarEmailAsignarSolicitud':    
            //enviando email
            $info=$em->EmailSolicitud($txtAidsolicitud);

            if ($info!=''){
                $numero             =$info['id_solicitudp'];
                $empresa            = $info['nombre_empresa'];
                $correo             = $info['correo_empresa'];
                $fecha_solicitud    = $info['fecha_solicitudp'];
                $fecha_asignacion   = $info['fecha_asignacion_solicitud'];
                $practicantes       = $info['npracticante_solicitudp'];
                $programa           = $info['nombre_programa'];
                $descripcion        = $info['descripcion_solicitudp'];
                $requisitos         = $info['requisitos_solicitudp'];
                $motivo             = $info['observacion_asignacion'];
                $estado             = $info['estado_solicitud'];
                             
                  
                $html = "<!DOCTYPE html>";
                        $html .= "<html>";
                        $html .= "<head>";
                        $html .="<body>";
                        $html .= '<img src="https://scv.edu.co/portal/wp-content/uploads/2020/11/logo-hotizontal.png"/>';
                        $html .= 'Sres:'.' '.'<b>'.$empresa.'</b><br>';
                        $html .= 'El estado de la solicitud No'.' '.'<b>'.$numero.'</b> ha cambiando a '. ' ' .$estado .' <br>';
                        $html .= '<hr>';
                        $html .= 'Descripción de la solicitud.<br>';
                        $html .= '<hr>';
                        $html .= '<ul>';
                        $html .= '<li>Empresa:'.' '.$empresa;
                        $html .= '<li>No practicantes:'.' '.$practicantes;
                        $html .= '<li>Programa académico:'.' '.$programa;
                        $html .= '<li>Fecha de solicitud:'.' '.$fecha_solicitud;
                        $html .= '<li>Descripción:'.' '.$descripcion;
                        $html .= '<li>Requisitos:'.' '.$requisitos;
                        $html .= '</ul>';
                        $html .= '<hr>';    
                        $html .= 'Descripción de Asignación de practicantes.<br>';
                        $html .= '<hr>';
                        $html .= '<li>Fecha de asignacion:'.' '.$fecha_asignacion;
                        $html .= '<li>Observacion:'.' '.$motivo;
                        $html .= '</ul>';
                        $html .= '</body>';
                        $html .= '</html>';
                        $mail->MsgHTML($html);
        
                        $mail->SetFrom('info@scv.edu.co', utf8_decode('Enlace empresarial'));
                        $mail->Subject = utf8_decode("Cambio de estado solicitud NO".$numero);
                        $mail->AddAddress($correo);  
                        $mail->addCC('enlace.emprearial@scv.edu.co');  
                        $mail->IsHTML(true);
                        $mail->smtpConnect( array("ssl" => array("verify_peer" => false,
                                                                 "verify_peer_name" => false,
                                                                 "allow_self_signed" => true)));
                        if ($mail->Send()) {
                           $json = json_encode(array("success" => true, "Correo enviado satisfactoriamente"));     
                           }else{
                          $json=json_encode(array("success"=>false,"mensaje"=>$correo->ErrorInfo));
                         }
                         
           
               }else{
                  $json = json_encode(array("success"=>false, "mensaje"=>"No encontrado para envio de email"));   
               }
        
               break;


}
echo $json;

?>