<?php
session_start();
date_default_timezone_set("America/Bogota");
header('content-type: application/json; charset=utf-8');
require('../Models/Amdestudiante.php');

$amd =  new Amdestudiante();
if(isset($_GET['case'])){  $case = $_GET['case'];  }

//configuración y llamado de la libreria phpmailer, para el envio de correos
require("../phpmailer/class.phpmailer.php");
require("../phpmailer/class.smtp.php");

//configuracion del email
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
$mail->SetFrom('info@scv.edu.co',utf8_decode('System Center ¡Módulo Programado!'));
$mail->AltBody = "";

switch($case){

// cargar los horarios por sedes y programas
    case 'CargarSeleccionarHorario':
       if(isset($_GET['sedes'])){       $sede      =$_GET['sedes'];}
       if(isset($_GET['programas'])){   $programa  =$_GET['programas'];}

       $curso=$amd->CargarSeleccionarHorario($sede,$programa);
       $json=json_encode($curso);
break;

//carga de cursos validados periodo programa y sede
case 'CargaCursosValidados':  
   if(isset($_POST['txtsedecambio'])){       $sede      =$_POST['txtsedecambio'];}
   if(isset($_POST['txtprogramacambio'])){   $programa  =$_POST['txtprogramacambio'];}
   if(isset($_POST['Selectperiodocambio'])){ $periodo  =$_POST['Selectperiodocambio'];}
   if(isset($_POST['txtcursocambio'])){      $curso      =$_POST['txtcursocambio'];}
 
   $lista=$amd->CargaCursosValidados($sede, $programa, $periodo, $curso);     
   $listacurso = array();
   foreach($lista as $data){
     array_push($listacurso,
           array('id_curso_cargafk'=>$data['id_curso_cargafk'],
                 'codigo_curso'=>$data['codigo_curso'],
                 'id_curso_cargafk'=>$data['id_curso_cargafk'],
                 'id_modulo_cargafk'=>$data['id_modulo_cargafk'],
                 'nombre_modulo'=>$data['nombre_modulo'],
                 'nombre_sede'=>$data['nombre_sede'],
                 'periodo'=>$data['periodo'],
                 'nombre_horario'=>$data['nombre_horario'],
                 'dia_horario'=>$data['dia_horario']));
     }
    if(count($listacurso) != 0){
       $json = json_encode(array("success"=>true, 'listacurso'=>$listacurso));
       }else{
       $json = json_encode(array("success"=>false, 'mensaje'=>"No se encontraron curso disponibles"));
     }
break;

//carga de cursos validados periodo programa, sede, horario
case 'CargaCursosValidadosMismoHorario':  
   if(isset($_POST['txtsedecambio'])){       $sede       =$_POST['txtsedecambio'];}
   if(isset($_POST['txtprogramacambio'])){   $programa   =$_POST['txtprogramacambio'];}
   if(isset($_POST['Selectperiodocambio'])){ $periodo    =$_POST['Selectperiodocambio'];}
   if(isset($_POST['txthorariocambio'])){    $horario    =$_POST['txthorariocambio'];}
   if(isset($_POST['txtcursocambio'])){      $curso      =$_POST['txtcursocambio'];}
 
   $lista=$amd->CargaCursosValidadosMismoHorario( $sede, $programa, $periodo, $horario, $curso);     
   $listacurso = array();
   foreach($lista as $data){
     array_push($listacurso,
           array('id_curso_cargafk'=>$data['id_curso_cargafk'],
                 'codigo_curso'=>$data['codigo_curso'],
                 'id_curso_cargafk'=>$data['id_curso_cargafk'],
                 'id_modulo_cargafk'=>$data['id_modulo_cargafk'],
                 'nombre_modulo'=>$data['nombre_modulo'],
                 'nombre_sede'=>$data['nombre_sede'],
                 'periodo'=>$data['periodo'],
                 'nombre_horario'=>$data['nombre_horario'],
                 'dia_horario'=>$data['dia_horario']));
     }
    if(count($listacurso) != 0){
       $json = json_encode(array("success"=>true, 'listacurso'=>$listacurso));
       }else{
       $json = json_encode(array("success"=>false, 'mensaje'=>"No se encontraron curso disponibles"));
     }
break;


//cargar de modulos vistos del estudianes
case 'CargarModulosVistos':  
   if(isset($_POST['txtidinscripcion'])){       $id_inscripcion       =$_POST['txtidinscripcion'];} 

   $lista=$amd->CargarModulosVistos( $id_inscripcion);     
   $listacurso = array();
   foreach($lista as $data){
     array_push($listacurso,
           array('periodo'=>$data['periodo'],
                 'nombre_modulo'=>$data['nombre_modulo']));
     }
    if(count($listacurso) != 0){
       $json = json_encode(array("success"=>true, 'listacurso'=>$listacurso));
       }else{
       $json = json_encode(array("success"=>false, 'mensaje'=>"No se encontraron módulos vistos"));
     }
break;


//cargar plan de estudio
case 'CargarPlanEstudio':  
   if(isset($_POST['txtprogramacambio'])){$id_programa=$_POST['txtprogramacambio'];} 
  
    
   $lista=$amd->CargarPlanEstudio( $id_programa);     
   $listacurso = array();
   foreach($lista as $data){
     array_push($listacurso,
           array('nombre_modulo'=>$data['nombre_modulo'],
                 'intensidad_horas'=>$data['intensidad_horas']));
     }
    if(count($listacurso) != 0){
       $json = json_encode(array("success"=>true, 'listacurso'=>$listacurso));
       }else{
       $json = json_encode(array("success"=>false, 'mensaje'=>"No se encontraron módulos"));
     }
break;

//cargar modulos por ver
case 'CargarModulosPorVer':  
   if(isset($_POST['txtprogramacambio'])){$id_programa=$_POST['txtprogramacambio'];} 
   if(isset($_POST['txtidinscripcion'])){       $id_inscripcion       =$_POST['txtidinscripcion'];} 
    
   $lista=$amd->CargarModulosPorVer( $id_programa, $id_inscripcion);     
   $listacurso = array();
   foreach($lista as $data){
     array_push($listacurso,
           array('nombre_modulo'=>$data['nombre_modulo'],
                 'intensidad_horas'=>$data['intensidad_horas']));
     }
    if(count($listacurso) != 0){
       $json = json_encode(array("success"=>true, 'listacurso'=>$listacurso));
       }else{
       $json = json_encode(array("success"=>false, 'mensaje'=>"No se encontraron módulos"));
     }
break;


//funcion para el cambio del curso
case 'CargarPeriodoCambioCurso':
   $fechaEntera = time();
   $anio = date("y", $fechaEntera);
   $mes = date("m", $fechaEntera);
   $periodo = $anio.'-'.$mes;
   $resultado=$amd->CargarPeriodoCambioCurso($periodo);   
   $json=json_encode($resultado);
break;
//funcion cambiar de curso

case 'CambiarCurso':

   if(isset($_POST['txtestudiante'])){    $id_estudiante       =$_POST['txtestudiante'];} 
   if(isset($_POST['txtcodigocurso'])){   $id_curso            =$_POST['txtcodigocurso'];} 
  
    
      $query = $amd->CambiarCurso($id_curso, $id_estudiante);      
      if($query!=''){
       $json = json_encode(array("success"=>true,"mensaje"=>"Se ha reliazido el cambio de curso de manera éxitosa, el módulo programado no se encuentró como evaluado"));
      
      }else{
       $json = json_encode(array("success" =>false,"mensaje" => "No se ha podido actualizar la información. Por favor intentelo de nuevo"));
    } 
 

break;

//validar curso
case 'ValidarCurso':
   if(isset($_POST['txtestudiante'])){    $id_estudiante       =$_POST['txtestudiante'];} 
   if(isset($_POST['txtcodigocurso'])){   $id_curso            =$_POST['txtcodigocurso'];} 
   if(isset($_POST['txtmodulo'])){        $id_modulo            =$_POST['txtmodulo'];} 
    
      $info = $amd->ValidarCurso($id_curso, $id_estudiante, $id_modulo);      
      if($info!=''){
       $json = json_encode(array("success"=>true,"mensaje"=>"No es posible cambiar de curso, el módulo programado fué evaluado por el estudainte, debe seleccionar un urso diferente"));
       }else{
       $json = json_encode(array("success" =>false,"mensaje" => ""));
    } 
 
break;

//cargar de modulos vistos del estudiante en la matricula de modulo adicional
case 'CargarModulosVistosMatricula':  
   if(isset($_POST['idinscripcion'])){       $id_inscripcion       =$_POST['idinscripcion'];} 

   $lista=$amd->CargarModulosVistosMatricula( $id_inscripcion);     
   $listacurso = array();
   foreach($lista as $data){
     array_push($listacurso,
           array('periodo'=>$data['periodo'],
                 'nombre_modulo'=>$data['nombre_modulo']));
     }
    if(count($listacurso) != 0){
       $json = json_encode(array("success"=>true, 'listacurso'=>$listacurso));
       }else{
       $json = json_encode(array("success"=>false, 'mensaje'=>"No se encontraron módulos vistos"));
     }
break;

//funcion para la carga de modulos por ver para los estudiantes de matriculas adicionales

case 'CargarModulosPorVerMatricula':  
   if(isset($_POST['idprograma'])){          $id_programa         =$_POST['idprograma'];} 
   if(isset($_POST['idinscripcion'])){       $id_inscripcion       =$_POST['idinscripcion'];} 
    
   $lista=$amd->CargarModulosPorVerMatricula( $id_programa, $id_inscripcion);     
   $listacurso = array();
   foreach($lista as $data){
     array_push($listacurso,
           array('nombre_modulo'=>$data['nombre_modulo'],
                 'intensidad_horas'=>$data['intensidad_horas']));
     }
    if(count($listacurso) != 0){
       $json = json_encode(array("success"=>true, 'listacurso'=>$listacurso));
       }else{
       $json = json_encode(array("success"=>false, 'mensaje'=>"No se encontraron módulos"));
     }
break;


//cargar plan de estudio para los estudaines en la matricula de modulos adicionales
case 'CargarPlanEstudioMatricula':  
   if(isset($_POST['idprograma'])){$id_programa=$_POST['idprograma'];} 
  
    
   $lista=$amd->CargarPlanEstudioMatricula( $id_programa);     
   $listacurso = array();
   foreach($lista as $data){
     array_push($listacurso,
           array('nombre_modulo'=>$data['nombre_modulo'],
                 'intensidad_horas'=>$data['intensidad_horas']));
     }
    if(count($listacurso) != 0){
       $json = json_encode(array("success"=>true, 'listacurso'=>$listacurso));
       }else{
       $json = json_encode(array("success"=>false, 'mensaje'=>"No se encontraron módulos"));
     }
break;
   }

echo $json;
?>