<?php
  session_start();
  date_default_timezone_set("America/Bogota");
  header('content-type: application/json; charset=utf-8');
  require('../Models/InscripcionLinea.php');
  //envio de email
 /* require("../phpmailer/class.phpmailer.php"); 
  require("../phpmailer/class.smtp.php");*/
  require('../Config/confiemail.php');

//  require_once '../../html2pdf_v4.03/html2pdf.class.php';

 $in= new InscripcionLinea();

if(isset($_GET['case'])){
    $case=$_GET['case'];
}

//variables para registrar estudiantes
  if(isset($_POST['txtRegistroIdentificacion'])){ $txtRegistroIdentificacion =$_POST['txtRegistroIdentificacion'];  }
  if(isset($_POST['txtRegistroTipoIdentificacion'])){ $txtRegistroTipoIdentificacion =$_POST['txtRegistroTipoIdentificacion'];}
  if(isset($_POST['txtRegistroNombreEstudiante'])){ $txtRegistroNombreEstudiante =strtoupper ($_POST['txtRegistroNombreEstudiante']); }
  if(isset($_POST['txtRegistroApellidoEstudiante'])){ $txtRegistroApellidoEstudiante =strtoupper($_POST['txtRegistroApellidoEstudiante']); } 
  if(isset($_POST['txtRegistroEmail'])){               $txtRegistroEmail=$_POST['txtRegistroEmail']; }
  if(isset($_POST['txtRegistroPeriodo'])){             $txtRegistroPeriodo=$_POST['txtRegistroPeriodo']; }
  if(isset($_POST['txtRegistroCelular'])){             $txtRegistroCelular =$_POST['txtRegistroCelular']; }
  if(isset($_POST['txtRegistroTelefono'])){            $txtRegistroTelefono =$_POST['txtRegistroTelefono']; }
  if(isset($_POST['txtRegistroSede'])){                $txtRegistroSede =$_POST['txtRegistroSede']; }
  if(isset($_POST['txtRegistroHorario'])){             $txtRegistroHorario =$_POST['txtRegistroHorario']; }
  if(isset($_POST['txtRegistroPrograma'])){            $txtRegistroPrograma =$_POST['txtRegistroPrograma']; }
  if(isset($_POST['txtRegistroOrigen'])){              $txtRegistroOrigen =$_POST['txtRegistroOrigen']; }
  if(isset($_POST['txtRegistroMedio'])){               $txtRegistroMedio =$_POST['txtRegistroMedio']; }
  if(isset($_POST['txtRegistroConvenio'])){            $txtRegistroConvenio =$_POST['txtRegistroConvenio']; }
  if(isset($_POST['txtRegistroFechaNacimiento'])){     $txtRegistroFechaNacimiento =$_POST['txtRegistroFechaNacimiento']; }
  if(isset($_POST['txtRegistroBarrio'])){              $txtRegistroBarrio =$_POST['txtRegistroBarrio']; }
  if(isset($_POST['txtRegistroDireccion'])){           $txtRegistroDireccion =$_POST['txtRegistroDireccion']; }
  if(isset($_POST['txtRegistroCiudad'])){              $txtRegistroCiudad =$_POST['txtRegistroCiudad']; }
 
  if(isset($_POST['txtRegistroColegio'])){             $txtRegistroColegio =$_POST['txtRegistroColegio']; }
  if(isset($_POST['txtRegistroNivel'])){               $txtRegistroNivel =$_POST['txtRegistroNivel']; }
  if(isset($_POST['txtRegistroGraduado'])){            $txtRegistroGraduado =$_POST['txtRegistroGraduado']; }
  if(isset($_POST['txtRegistroUltimoNivel'])){         $txtRegistroUltimoNivel =$_POST['txtRegistroUltimoNivel']; }
   if(isset($_POST['txtRegistroUltimoA'])){            $txtRegistroUltimoA =$_POST['txtRegistroUltimoA']; }
  if(isset($_POST['txtRegistroEstadoCivil'])){         $txtRegistroEstadoCivil =$_POST['txtRegistroEstadoCivil']; }
  if(isset($_POST['txtRegistroDiscapacidad'])){        $txtRegistroDiscapacidad =$_POST['txtRegistroDiscapacidad']; }
  if(isset($_POST['txtRegistroMulticultura'])){        $txtRegistroMulticultura =$_POST['txtRegistroMulticultura']; }
  if(isset($_POST['txtRegistroHijos'])){               $txtRegistroHijos =$_POST['txtRegistroHijos']; }
  if(isset($_POST['txtRegistroTipoSangre'])){          $txtRegistroTipoSangre =$_POST['txtRegistroTipoSangre']; }
  if(isset($_POST['txtRegistroEstrato'])){             $txtRegistroEstrato =$_POST['txtRegistroEstrato']; }
  if(isset($_POST['txtRegistroTransporte'])){          $txtRegistroTransporte =$_POST['txtRegistroTransporte']; }
  if(isset($_POST['txtRegistroZona'])){                $txtRegistroZona =$_POST['txtRegistroZona']; }
  if(isset($_POST['txtRegistroOcupacion'])){           $txtRegistroOcupacion =$_POST['txtRegistroOcupacion']; }
  if(isset($_POST['txtRegistroEps'])){                 $txtRegistroEps =$_POST['txtRegistroEps']; }
  if(isset($_POST['txtRegistroHijos'])){               $txtRegistroHijos =$_POST['txtRegistroHijos']; }
  if(isset($_POST['txtRegistroAcudiente'])){           $txtRegistroAcudiente =$_POST['txtRegistroAcudiente']; }
  if(isset($_POST['txtRegistroTipoDocumento'])){       $txtRegistroTipoDocumento =$_POST['txtRegistroTipoDocumento']; }
  if(isset($_POST['txtRegistroDocumentoAcudiente'])){  $txtRegistroDocumentoAcudiente =$_POST['txtRegistroDocumentoAcudiente']; }
  if(isset($_POST['txtRegistroNacimientoAcudiente'])){ $txtRegistroNacimientoAcudiente =$_POST['txtRegistroNacimientoAcudiente']; }
  if(isset($_POST['txtRegistroGeneroAcudiente'])){     $txtRegistroGeneroAcudiente =$_POST['txtRegistroGeneroAcudiente']; }
  if(isset($_POST['txtRegistroParentescoAcudiente'])){ $txtRegistroParentescoAcudiente =$_POST['txtRegistroParentescoAcudiente']; }
  if(isset($_POST['txtRegistroCelularAcudiente'])){    $txtRegistroCelularAcudiente =$_POST['txtRegistroCelularAcudiente']; }
  if(isset($_POST['txtRegistroPerfil'])){              $txtRegistroPerfil =$_POST['txtRegistroPerfil']; }



//parametros de envio de email
 /*$mail=new PHPMailer();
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
 $mail->Charset='utf-8';*/

 switch($case){

 case 'EnviarEmail':
 $table=$in->EnviarEmail($txtRegistroIdentificacion,$txtRegistroPrograma);
     $createtable = array( 'data'=>array());
      foreach($table as $datarow => $info){
       array_push($createtable['data'],
            array( $info['identificacion'],
                   $info['nombre_identidad'],
                   $info['nombre_estudiante'],
                   $info['apellido_estudiante'],
                   $info['telefono_estudiante'],
                   $info['email_estudiante'],
                   $info['celular_estudiante'],
                   $info['ciudad_estudiante'],
                   $info['barrio_estudiante'],
                   $info['ciudad_estudiante'],
                   $info['barrio_estudiante'],
                   $info['direccion_estudiante'],
                   $info['nombre_sede'],
                   $info['periodo'],
                   $info['nombre_programa'],
                   $info['nombre_horario'],
                   $info['fecha_inscripcion'] ));
                   $html = "<!DOCTYPE html>";
                   $html .= "<html>";
                   $html .= "<head>";
                   $html .= 'Felicidades:<strong>,'.$info['nombre_estudiante'].' '.$info['apellido_estudiante'].'</strong><br>';
                   $html .= 'Tu inscripción ha sida Existosa, bienvenidos a <strong>SYSTEM CENTER</strong> <br>';
                   $html .= 'INFORMCIÓN DE CONTACTO <br>';
                   $html .= '<hr><br>';
                
                   $html .= 'Nombre:<strong>'.$info['nombre_estudiante'].'</strong> <br>';
                   $html .= 'Apellido:<strong>'.$info['apellido_estudiante'].'</strong> <br>';
                   $html .= 'Número de identificacion:<strong>'.$info['identificacion'].'</strong> <br>';
                   $html .= 'Tipo de identidad:<strong>'.$info['nombre_identidad'].'</strong> <br>';
                   $html .= 'Dirección:<strong>'.$info['direccion_estudiante'].'</strong> <br>';
                   $html .= 'No Celular:<strong>'.$info['celular_estudiante'].'</strong> <br>';
                   $html .= 'No Teléfono:<strong>'.$info['telefono_estudiante'].'</strong> <br>';
                   $html .= 'Barrio:<strong>'.$info['barrio_estudiante'].'</strong> <br>';
                   $html .= 'Ciudad:<strong>'.$info['ciudad_estudiante'].'</strong> <br>';

                   $html .= 'INFORMACION ACADEMICA <br>';
                   $html .= '<hr><br>';
                   $html .= 'Programa seleccionado:<strong>'.$info['nombre_programa'].'</strong><br>';
                   $html .= 'Périodo de inicio:<strong>'.$info['periodo'].'</strong> <br>';
                   $html .= 'Horario seleccionado:<strong>'.$info['nombre_horario'].' '.'Los dias:'.' '.$info['dia_horario']. '</strong><br>';    
                   $html .= 'Fecha de Inscripción:<strong>'.$info['fecha_inscripcion'].'</strong><br>';             
                   $html .= 'Sede atención: <strong>'.$info['nombre_sede'].'</strong><br>';
                   $html .= 'Cómo conoció la oferta educativa: <strong>'.$info['nombre_medio'].'</strong><br>';
                   $html .= '<hr><br>';
                   $html .= 'A continuación detallaremos los conceptos que se incluyen en el pago de las mensualidades';
                   $html .= '<ul>';
                   $html .= '<li> Inscripción';
                   $html .= '<li> Seguro estudiantil';
                   $html .= '<li> Carnetización durante un año';
                   $html .= '</ul>';
                   $html .= 'https://www.scv.edu.co';
                   $html .= '<hr><br>';
                   $html .= 'Serás contactado en la brevedad posible por uno de nuestros funcionarios del departamento de admisión para validar tu inscripción y relizar el proceso de matricula<br>';
                   $html .= '<br>';
                   $html .= '<b><h3>Recuerda puedes usar los siguientes canales para el pago de tu matricula.</h3><br>';
                   $html .= '<img src="http://drive.google.com/uc?export=view&id=1cUA6Fhy9VtwoBlCcLsAEvSg6jo32MWF9"/>';
              
                   $html .= '</html>';
                  $mail->MsgHTML($html);
                  $mail->AddAddress($info['email_estudiante']);                                
                  $mail->IsHTML(true);
                      $mail->smtpConnect( array("ssl" => array("verify_peer" => false,
                                        "verify_peer_name" => false,
                                        "allow_self_signed" => true)));

                        if ($mail->Send()) {
                            $json = json_encode(array("success" => true, "Correo enviado satisfactoriamente"));     
                            }else{
                              $json=json_encode(array("success"=>false,"mensaje"=>$correo->ErrorInfo));
                            }
              }
        if($createtable!=0){
             $response = json_encode(array("success"=>true));
         }else{
             $response = json_encode(array("success" => false,"mensaje" => "No se ha podido actualizar la información. Por favor intentelo de nuevo"));
         }

    break;


//case para inscribir estudiantes
case 'GuardarInscripcion':
     
      $txtpassword_estudiante=sha1($txtRegistroIdentificacion);

      $validar=$in->ValidarInscripcionPrograma($txtRegistroIdentificacion,$txtRegistroPrograma);
      
      if ($validar==''){
                   $query=$in->GuardarInscripcion( $txtRegistroIdentificacion,
                                                    $txtRegistroTipoIdentificacion,
                                                    $txtRegistroNombreEstudiante,
                                                    $txtRegistroApellidoEstudiante,
                                                    $txtRegistroEmail,
                                                    $txtRegistroCelular,
                                                    $txtRegistroTelefono,
                                                    $txtRegistroFechaNacimiento,
                                                    $txtRegistroBarrio,
                                                    $txtRegistroDireccion,
                                                    $txtRegistroCiudad,
                                                    $txtRegistroColegio,
                                                    $txtRegistroNivel,
                                                    $txtRegistroGraduado,
                                                    $txtRegistroUltimoA,
                                                    $txtRegistroUltimoNivel,                                           
                                                    $txtRegistroEstadoCivil,
                                                    $txtRegistroDiscapacidad,
                                                    $txtRegistroMulticultura,
                                                    $txtRegistroTipoSangre,
                                                    $txtRegistroHijos,
                                                    $txtRegistroEstrato,
                                                    $txtRegistroTransporte,
                                                    $txtRegistroZona,
                                                    $txtRegistroOcupacion,
                                                    $txtRegistroEps,
                                                    $txtRegistroSede,
                                                    $txtRegistroPeriodo,
                                                    $txtRegistroPrograma,
                                                    $txtRegistroHorario,
                                                    $txtRegistroMedio,
                                                    $txtRegistroConvenio,
                                                    $txtRegistroOrigen,
                                                    $txtRegistroAcudiente,
                                                    $txtRegistroTipoDocumento,
                                                    $txtRegistroDocumentoAcudiente,
                                                    $txtRegistroNacimientoAcudiente,
                                                    $txtRegistroGeneroAcudiente,
                                                    $txtRegistroCelularAcudiente,
                                                    $txtRegistroParentescoAcudiente,
                                                    $txtpassword_estudiante,                                           
                                                    $txtRegistroPerfil);
                            //$i->InsertarCiudades($txtCiudadResidencia);

                    if($query){
                        
                        $json = json_encode(array("success"=>true,"mensaje"=>"Bienvendo".ucwords(strtolower($txtRegistroNombreEstudiante))." ".ucwords(strtolower($txtRegistroApellidoEstudiante))." "."Tu inscripción ha sido éxitosa hemos enviado un email a tu cuenta de correo eléctronica registrada, en la brevedad posible serás contactado por unos de nuestros funcionarios del departamento de admisión para proceder a realizar la matricula"));                    
                    }else{

                        $json = json_encode(array("success"=>false, "mensaje"=>"Hubo un error al registrar al estudiante $txtRegistroNombreEstudiante"));
                    }
              
        
        }else{
        $json = json_encode(array("success"=>false, "mensaje"=>"El se  encuentra registrado en nuestra base de datos en el programa seleccionado, verifique por favor el programa que ha seleccionado!"));
        }
   
   break;
 //fin case para inscribir estudiantes



}

echo $json;

?>
