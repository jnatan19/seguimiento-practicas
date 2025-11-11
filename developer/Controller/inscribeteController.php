<?php
session_start();
  date_default_timezone_set("America/Bogota");
  header('content-type: application/json; charset=utf-8');

  require('../Models/Inscribete.php');
  require('../Models/Inscripcion.php');
  require('../Models/MedioEntrada.php');

  //envio de email
   require("../Config/confiemail.php");
  
   $i  = new Inscribete();
   $in = new Inscripcion();
   $m  = new MedioEntrada();
   
 if(isset($_GET['case'])){        $case = $_GET['case']; }

 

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
  if(isset($_POST['txtRegistroAsesor'])){              $txtRegistroAsesor =$_POST['txtRegistroAsesor']; }
  if(isset($_POST['txtRegistroAsesorEncryp'])){        $txtRegistroAsesorEncryp =$_POST['txtRegistroAsesorEncryp']; }
  if(isset($_POST['txtRegistroConvenio'])){            $txtRegistroConvenio =$_POST['txtRegistroConvenio']; }
  if(isset($_POST['txtRegistroFechaNacimiento'])){     $txtRegistroFechaNacimiento =$_POST['txtRegistroFechaNacimiento']; }
  if(isset($_POST['txtRegistroBarrio'])){              $txtRegistroBarrio =$_POST['txtRegistroBarrio']; }
  if(isset($_POST['txtRegistroDireccion'])){           $txtRegistroDireccion =$_POST['txtRegistroDireccion']; }
  if(isset($_POST['txtRegistroCiudad'])){              $txtRegistroCiudad =$_POST['txtRegistroCiudad']; }
  if(isset($_POST['txtRegistroColegio'])){             $txtRegistroColegio =$_POST['txtRegistroColegio']; }
  if(isset($_POST['txtRegistroNivel'])){               $txtRegistroNivel =$_POST['txtRegistroNivel']; }
  if(isset($_POST['txtRegistroGraduado'])){            $txtRegistroGraduado =$_POST['txtRegistroGraduado']; }
  if(isset($_POST['txtRegistroUltimoA'])){             $txtRegistroUltimoA =$_POST['txtRegistroUltimoA']; }
  if(isset($_POST['txtRegistroUltimoNivel'])){         $txtRegistroUltimoNivel =$_POST['txtRegistroUltimoNivel']; }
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


switch($case){

//case para inscribir estudiantes
case'InscribirEstudiantes':
  if(isset($_POST['txtRegistroMedio'])){               $txtRegistroMedio =$_POST['txtRegistroMedio']; }
  if(isset($_POST['txtRegistroAsesorEncryp'])){        $txtRegistroAsesorEncryp =$_POST['txtRegistroAsesorEncryp']; }  
  if(isset($_POST['txtRegistroAsesor'])){              $txtRegistroAsesor =$_POST['txtRegistroAsesor']; }

  $idprograma = $_POST['txtRegistroPrograma'];
  $identificacion = trim($txtRegistroIdentificacion);
  $txtpassword_estudiante=sha1($txtRegistroIdentificacion);

  $buscar=$m->ValidarEntradaAsesor($txtRegistroAsesor); // buscando el asesor
     
   if ($buscar !=' '){ // comprobando si el asesor se encuentra en la base de datos

       $estado=$buscar['estado_medio'];

      
        $validar=$in->ValidarInscripcionPrograma($identificacion,$idprograma); // validar inscripcion en otro programa 
     
      
     
          if ($validar !=' '){ //validando si no se encuentra matriculado en otro programa academico        

                        $query=$i->InscribirEstudiantes($txtRegistroIdentificacion,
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
                                                    $txtRegistroNombreEstudiante,
                                                    $txtpassword_estudiante,
                                                    $txtRegistroPerfil);

                
                    if($query){ //funcion comprobar si se guarda el registro
                       
                        $busAsesor=$in->BuscarInscritoMedioAsesor($txtRegistroIdentificacion); //funcion buscar el asesor en la base de datos

                        if ($busAsesor!=''){ //si la busqueda del asesor es verdadera
                           
                             //////ENVIAREMOS EL EMAIL AL ESTUDIANTE INSCRITO CON COPIA AL ESTUDIANTE, ASESOR Y ADMISIONES

                                $html = "<!DOCTYPE html>";
                                $html .= "<html>";
                                $html .= "<head>";
                                $html .= "<meta charset='UTF-8'>";
                                $html .="</head>";
                                $html .="<body>";
                                $html .= '<img src="https://scv.edu.co/portal/wp-content/uploads/2020/11/logo-hotizontal.png"/>';
                                $html .="<div di='contenedor'>";
                                $html .= '<b><h2>Bienvenido <br> ¡Tú inscripción ha sido existosa!</b></h2><br>';
                                $html .= '<hr>';
                                $html .= 'Bienvenido'.' '.$txtRegistroNombreEstudiante.' '.$txtRegistroApellidoEstudiante.' '.'Tu inscripción ha sido exitosa ';
                                $html .= 'serás contactado(a) por unos de nuestros funcionario del departamento de admisiones para validar la información registrada ';
                                $html .= 'luego continuar con el proceso de matricula además brindar información adicional que necesites';
                                $html .= '<hr>';
                                $html .= '<ul>';
                                $html .= '<li> Nombre:'.' '.$txtRegistroNombreEstudiante;                                
                                $html .= '<li> Apellidos:'.' '.$txtRegistroApellidoEstudiante;  
                                $html .= '<li> Teléfono:'.' '.$txtRegistroTelefono;                              
                                $html .= '<li> Celular:'.' '.$txtRegistroCelular;                              
                                $html .= '<li> Fecha de inscripcion:'.' '.date('m-d-Y h:i:s a', time());
                                $html .= '<li> Nombre Asesor:'.' '.$busAsesor['nombre_actividad'];
                                $html .= '<li> Medio Inscripción:'.' '.'LINK ASESOR';
                                $html .= '</ul>';
                                $html .= 'https://www.scv.edu.co';
                                $html .= '<b><h3>Usa los siguientes canales para el pago de tu matricula </h3><br>';
                                $html .= '<img src="http://drive.google.com/uc?export=view&id=1cUA6Fhy9VtwoBlCcLsAEvSg6jo32MWF9"/>';
                                $html .= '</div>';
                                $html .= '</body>';
                                $html .= '</html>';
                                $mail->MsgHTML($html);
                                $mail->SetFrom('info@scv.edu.co', utf8_decode('Nueva Inscripción'));
                                $mail->Subject = utf8_decode("Nueva Inscripción Asesor"." ".$busAsesor['nombre_actividad']);
                                $mail->AddAddress($txtRegistroEmail);  
                                $mail->addCC($busAsesor['email']);
                                $mail->addCC('admisiones1@scv.edu.co');
                                $mail->IsHTML(true);
                                $mail->smtpConnect( array("ssl" => array("verify_peer" => false,
                                          "verify_peer_name" => false,
                                          "allow_self_signed" => true)));

                               if ($mail->Send()) {
                                    $json = json_encode(array("success" => true, "Correo enviado satisfactoriamente"));     
                         
                                      }else{
                                    
                                     //si hay error en el envio
                                     $json=json_encode(array("success"=>false,"mensaje"=>$correo->ErrorInfo));
                                }

                              //si se guardo el archivo y se ha enviado el email   
                             $json = json_encode(array("success"=>true,"mensaje"=>"¡Felicitaciones tu inscripción fué creada satisfactoriamente con el  asesor educativo "." ".$busAsesor['nombre_actividad']." "."recibirás notificaciónes al email suministrado, en la brevedad posible serás contactado con un funcionario del departamento de admisiones para validar tu información y realizar el proceso de matricula, te deseamos muchos éxitos!")); 
                                         
                          }else{

                           /// si el link ha sido modificado desde la url 
                         $json = json_encode(array("success"=>false, "mensaje"=>"Hemos detectado una alteración en el link, no fue posible realizar la incripción, consulte con el asesor que le suministre en link de registro nuevamente"));
                       }

                    }else{
                      //si falla el insert 
                      $json = json_encode(array("success"=>false, "mensaje"=>"No se pudo guardar el registro"));
                   }

                      
               }else{
              // si el estudiante se enecuentra matriculado en el programa academico
              $json = json_encode(array("success"=>false, "mensaje"=>"El estudiante"." ".$txtRegistroNombreEstudiante." ".$txtRegistroApellidoEstudiante." "."que intenta inscribir se encuentra registrado en nuestra base de datos como un matriculado en el programa académico que ha seleciondado, debe seleccionar otro programa académico, verifique por favor!"));
             }


             }else{          
                ///si el link del asesor se encuentra en estado OFF
                $json = json_encode(array("success"=>false, "mensaje"=>"El link que se esta utilizando para realizar la inscripción se encuentra deshabilitado por el administrador de la aplicación, contacte al asesor quién le suministro el link".$estado));
        }
    
     break;

 case 'GuardarColegio':
   if(isset($_POST['ncolegio'])){  $txtcolegio=trim($_POST['ncolegio']); }
        $validarp=$i->ValidarEntradaColegio($txtcolegio);
      
            if($validarp == ''){
                        $query = $i->GuardarColegio($txtcolegio);

                          if($query){
                              $json = json_encode(array("success" => true, "mensaje"=>"Colegio registrados satisfactoriamente, realice la busqueda en la lista de colegio de procedencia para continuar con el registro"));
                          }else{
                              $json = json_encode(array("success" => false, "mensaje" => "No se ha podido registrar. Intentelo de nuevo."));
                          }
                     
              }else{
                  $json = json_encode(array("success" => false, "mensaje" => "El colegio que intenta crear se encuentra registrado en la base de datos, verifique los datos de entrada por favor"));
              }
  break;


   case 'GuardarNuevaEps':
   if(isset($_POST['neps'])){  $txteps=trim($_POST['neps']); }
        $validar=$i->ValidarEntradaEps($txteps);
      
            if($validar == ''){
                        $query = $i->GuardarNuevaEps($txteps);

                          if($query){
                              $json = json_encode(array("success" => true, "mensaje"=>"Eps registrados satisfactoriamente, realice la busqueda en la lista de Eps de procedencia para continuar con el registro"));
                          }else{
                              $json = json_encode(array("success" => false, "mensaje" => "No se ha podido registrar. Intentelo de nuevo."));
                          }
                     
              }else{
                  $json = json_encode(array("success" => false, "mensaje" => "La EPS que intenta crear se encuentra registrado en la base de datos, verifique los datos de entrada por favor"));
              }
  break;

}
echo $json;

?>
