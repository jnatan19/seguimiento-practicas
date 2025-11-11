<?php
session_start();
date_default_timezone_set("America/Bogota");
header('content-type: application/json; charset=utf-8');
require('../Models/MedioEntrada.php');
require("../Config/confiemail.php");
$m = new MedioEntrada(); 
if(isset($_GET['case'])){  $case = $_GET['case'];    }
//variables para editar medios de estrada de estudiantes
  if(isset($_POST['idmedio'])){       $idmedio      =$_POST['idmedio'];} 
  if(isset($_POST['enombremedio'])){  $enombremedio =strtoupper($_POST['enombremedio']);  }
  if(isset($_POST['eorigenmedio'])){  $eorigenmedio = $_POST['eorigenmedio']; }
  if(isset($_POST['eestadomedio'])){  $eestadomedio = $_POST['eestadomedio']; }
  
//fin variables para editar medio de entrada de estudiantes

//variables para registra medios de entrada de estudiantes

  if(isset($_POST['proceso'])){       $proceso      = $_POST['proceso']; }
  if(isset($_POST['origenmedio'])){   $origen       = $_POST['origenmedio']; }
  if(isset($_POST['asesor'])){        $asesor       = $_POST['asesor']; }
  if(isset($_POST['actividad'])){     $actividad    = $_POST['actividad']; }
  if(isset($_POST['estadomedio'])){   $estado       = $_POST['estadomedio']; }
//fin variables para registra medios de estrada de estudiante


//variables editar estado de los medios de entrada de estudiantes
  if(isset($_POST['codigo'])){ $codigo = $_POST['codigo']; }
  if(isset($_POST['estado'])){     $estado = $_POST['estado']; }
//fin variables editar estado de las medios


$table = array(
'data' =>array()
);
switch($case){

  case 'ListarMedioEntradaInterno':
    $tabla = $m->ListarMedioEntradaInterno();   
 
     $j=1;
         foreach($tabla as $datos => $data){
                    
      
          if ($data['estado_medio']=='on'){
            $valor='Habilitado';
            $icono='btn btn-danger fa fa-trash-o';
            $estado='off';
        }else if ($data['estado_medio']=='off'){
          $valor='Deshabilitado';
          $icono='btn btn-success fa fa-undo';
          $estado='on';
        }
 
            $eliminar = '<div  class="'.$icono.'" data-toggle="modal" title="Cambiar estado"    onclick="FeEditEstado('.$data['id_medio'].',
            \''.$estado.'\')"> </div>';          
                  
                                                      


           
                  $opcion = $eliminar;
                  
                   array_push($table['data'], array($j,
                                                    $data['origen_medio'],
                                                    $data['nombre_actividad'],
                                                    $data['nombre_proceso'],
                                                    $data['fecha_registro'],
                                                    $valor,
                                                    $opcion));
             $j++;
         }
         $json = json_encode($table);
 
 break;


 case 'ListarMedioEntradaAsesor':
    $tabla = $m->ListarMedioEntradaAsesor();   
 
     $j=1;
         foreach($tabla as $datos => $data){
                    
      
          if ($data['estado_medio']=='on'){
            $valor='Habilitado';
            $icono='btn-sm btn btn-danger fa fa-trash-o';
            $estado='off';
        }else if ($data['estado_medio']=='off'){
          $valor='Deshabilitado';
          $icono='btn-sm btn btn-success fa fa-undo';
          $estado='on';
        }
 
            $eliminar = '<div  class="'.$icono.'" data-toggle="modal" title="Cambiar estado"    onclick="FeEditEstadoLink('.$data['id_medio'].',
            \''.$estado.'\')"> </div>'; 
            
            $enviaremail = '<div  class="btn-sm btn btn-warning fa fa-paper-plane" data-toggle="modal" title="Enviar email"  onclick="EnviarEmailAsesor('.$data['id_asesor_asesorfk'].')"> </div>'; 
                  
                                                      
            $linkinscripcion = '<a href='.$data['link'].' target="_blank">'.$data['link'].'</a>';
            $linkpreinscripcion = '<a href='.$data['pre_link'].' target="_blank">'.$data['pre_link'].'</a>';

           
                  $opcion = $eliminar.' '.$enviaremail;
                  
                   array_push($table['data'], array($j,
                                                    $data['nombres_usuario'],
                                                //    $data['nombre_proceso'],
                                                    $linkinscripcion,
                                                    $linkpreinscripcion,
                                                    $valor,
                                                    $opcion));
             $j++;
         }
         $json = json_encode($table);
 
 break;



  case'EditarMedio':
      $editarmedio=$m->EditarMedio($idmedio,$eorigenmedio,$enombremedio,$eestadomedio);
         if($editarmedio){
          $json = json_encode(array("success"=>true));
         }else{
             $json = json_encode(array("success"=>false, "mensaje" => "No se pudo actualizar la información. Intentelo de nuevo."));
         }
  break;


//caso para el registro de entrada tipo asesor
case'RegistrarMedioA':
  if(isset($_POST['proceso'])){       $proceso      = $_POST['proceso']; }
  if(isset($_POST['origenmedio'])){   $origen       = $_POST['origenmedio']; }
  if(isset($_POST['estadomedio'])){   $estado       = $_POST['estadomedio']; }
  
    $query=$m->RegistrarMedioA($origen,$proceso,$estado);
        if($query){
                $json = json_encode(array("success"=>true));
              }else{
                $json = json_encode(array("success"=>false, "mensaje"=>"No se pudo realizar el regisro"));
              }
    break;
 // fin caso

case 'BuscarIdMedio':
      $info=$m->BuscarIdMedio();
      $id_medio=$info["id_medio"];

       if ($info>0){
               $json = json_encode(array("success"=>true,"id_medio"=>$id_medio));
       }else{
           $json = json_encode(array("success"=>false, "mensaje"=>"No se pudo tomar el Id"));
      
       }
break;


case 'RegistrarEntradaInterna':
if(isset($_POST['idmediomax'])){      $idmedio      = $_POST['idmediomax']; } 
if(isset($_POST['actividad'])){      $actividad    = $_POST['actividad']; }  


        $interna=$m->RegistrarEntradaInterna($idmedio,$actividad); 

        if ($interna){
              $json = json_encode(array("success"=>true));
          }else{
              $json = json_encode(array("success"=>false, "mensaje"=>"No se pudo realizar el regisro"));
              }
   
break;


case 'RegistrarEntradaAsesor':
  if(isset($_POST['idmediomax'])){    $idmediomax   = $_POST['idmediomax']; } 
  if(isset($_POST['lider'])){         $lider        = $_POST['lider']; } 
  if(isset($_POST['link'])){          $link         = $_POST['link']; } 
  if(isset($_POST['pre_link'])){      $pre_link     = $_POST['pre_link']; } 
  if(isset($_POST['asesor'])){        $asesor       = $_POST['asesor']; } 

  $nasesor=sha1($asesor);
  $encryp=sha1($asesor);

  $nlink=$link.'?as='.$nasesor.'&idmedio='.$idmediomax.'&id='.$asesor;
  $plink=$pre_link.'?as='.$nasesor.'&idmedio='.$idmediomax.'&id='.$asesor;
  
      $interna=$m->RegistrarEntradaAsesor($idmediomax,$asesor,$lider, $nlink, $plink, $encryp); 
     
        if ($interna){
              $json = json_encode(array("success"=>true));
          }else{
              $json = json_encode(array("success"=>false, "mensaje"=>"No se pudo realizar el regisro"));
              }
break;


//caso para el registro de entrada tipo interno
case'RegistrarMedioI':
  if(isset($_POST['proceso'])){       $proceso      = $_POST['proceso']; }
  if(isset($_POST['origenmedio'])){   $origen       = $_POST['origenmedio']; }
  if(isset($_POST['estadomedio'])){   $estado       = $_POST['estadomedio']; }
  if(isset($_POST['actividad'])){      $actividad    = $_POST['actividad']; }            
 
   $validar=$m->ValidarEntradaInterna($actividad);
  if ($validar==''){ 
     $query=$m->RegistrarMedioI($origen,$proceso,$estado);
       if($query){
              $json = json_encode(array("success"=>true));
 
            }else{
              $json = json_encode(array("success"=>false, "mensaje"=>"No se pudo realizar el regisro"));
              }
       }else{
       $json = json_encode(array("success"=>false, "mensaje"=>"Actividad internar se encuentra registrada en la base de datos"));
     }
   
 break;
 // fin caso

//case para editar estado de medios de entrada de estudiantes
 case'EditarEstadoMedioInterno':
  if(isset($_POST['codigo'])){     $codigo = $_POST['codigo']; }
  if(isset($_POST['estado'])){     $estado = $_POST['estado']; }

      $query = $m->EditarEstadoMedioInterno($codigo, $estado);
         if($query){
             $json = json_encode(array("success"=>true, "mensaje"=>"Cambios realizados"));
         }else{
             $json = json_encode(array("success" => false,"mensaje" => "No se ha podido actualizar la información. Por favor intentelo de nuevo"));
         }
 break;
//fin case para editar estado de medios de entrada de estudiantes



//case para cambiar el estado de los link de asesosores
case'EditarEstadoMedioAsesor':
  if(isset($_POST['codigo'])){     $codigo = $_POST['codigo']; }
  if(isset($_POST['estado'])){     $estado = $_POST['estado']; }

      $query = $m->EditarEstadoMedioAsesor($codigo, $estado);
         if($query){
             $json = json_encode(array("success"=>true, "mensaje"=>"Cambios realizados"));
         }else{
             $json = json_encode(array("success" => false,"mensaje" => "No se ha podido actualizar la información. Por favor intentelo de nuevo"));
         }
 break;



//caso para cargar el origen de entrada
case 'CargarOrigenEntrada':
      $origen=$m->CargarOrigenEntrada();
      $json = json_encode($origen);
      break;



//caso para cargar el origen de entrada
case 'CargarProcesos':
      $proceso=$m->CargarProcesos();
      $json = json_encode($proceso);
      break;


//caso para cargar el origen de entrada
case 'CargarAsesor':
      $asesor=$m->CargarAsesor();
      $json = json_encode($asesor);
      break;



case 'CargarActvidades':
      $actividad=$m->CargarActvidades();
      $json = json_encode($actividad);
      break;


case 'CargarLideres':
 if(isset($_GET['procesos'])){  $procesos = $_GET['procesos']; }
      $lideres=$m->CargarLideres($procesos);
      $json = json_encode($lideres);

      break;



case 'BuscarAsesor':
 if(isset($_POST['txtRegistroAsesor'])){ $idasesor = $_POST['txtRegistroAsesor']; }

 $buscar=$m->BuscarAsesor($idasesor);
 $estado=$buscar['estado_medio'];

 if ($buscar !='' ){

        $json = json_encode(array("success"=>true,"estado_medio"=>$estado));

 }else{

   $json = json_encode(array("success"=>false,"mensaje"));
 }
 break;

 case 'EnviarEmailAsesor':
  if(isset($_GET['Rasesor'])){    $asesor = $_GET['Rasesor'];  }

      
             $sql = $m->EnviarEmailAsesor($asesor);        
                                    
              $html = "<!DOCTYPE html>";
              $html .= "<html>";
              $html .= "<head>";
              $html .= "<meta charset='UTF-8'>";
              $html .= "</head>";
              $html .= "<body>";
              $html .= '<img src="https://scv.edu.co/portal/wp-content/uploads/2020/11/logo-hotizontal.png"/>';
              $html .= "<div di='contenedor'>";
              $html .= '<hr>';
              $html .= '<b>Apreciado Asesor:</b><br>';
              $html .= '<b>'.$sql['nombres_usuario'].'</b><br>';
              $html .= '<b>Admisiones:</b><br>';
              $html .= 'Hemos enviado esta notificación para solicalizar los link de preinscripción e inscripción para los diferentes programas académicos:';
              $html .= '<ul>';
              $html .= '<li> ¿Cuando usar link de preinscripción?: Use este link para capturar los datos básico de personas interesadas';
              $html .= '<li> Link preinscripción:' . ' ' . $sql['link'];
              $html .= '<li> ¿Cuando usar link de Inscripción?: Use este link para realizar la inscripción del estudiante en el programa interesado';
              $html .= '<li> link inscripción:' . ' ' .$sql['pre_link'];
              $html .= '</ul>';
              $html .= '<hr>';
              $html .= '<b>Observación:</b><br>';
              $html .= 'Recuerde que los registros de preinscripción e inscripción deberá hacer seguimiento desde la plataforma <strong>SIIGA</strong>, hasta relizar el cumplimiento de la matricula EFECTIVA<br>';
              $html .= '</div>';
              $html .= '</body>';
              $html .= '</html>';
              $mail->MsgHTML($html);
              $mail->SetFrom('gerenciageneral@scv.edu.co', utf8_decode('LINK ASESOR SIIGA'));
              $mail->Subject = utf8_decode("LINK ASESOR SIIGA" . " " . $sql['nombres_usuario']);
              $mail->AddAddress($sql['email']);
              $mail->IsHTML(true);
              $mail->smtpConnect(array("ssl" => array(
                  "verify_peer" => false,
                  "verify_peer_name" => false,
                  "allow_self_signed" => true
              )));  
              if ($mail->Send()) {
                  $json = json_encode(array("success" => true, "mensaje" => "OK..".$sql['email']));
              } else {
               $json = json_encode(array("success" => false, "mensaje" => $mail->ErrorInfo));
              }
      break;



}

echo $json;
?>