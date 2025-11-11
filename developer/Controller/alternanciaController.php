<?php
session_start();
date_default_timezone_set("America/Bogota");
header('content-type: application/json; charset=utf-8');
require('../Models/Alternancia.php');

$alter = new Alternancia(); 

  if(isset($_GET['case'])){  $case = $_GET['case'];    }

  if(isset($_POST['txtRegistroIdentificacion'])) {    $txtidentidad= trim($_POST['txtRegistroIdentificacion']); }
  if(isset($_POST['txtRegistroNombreEstudiante'])) {  $txtnombre= trim($_POST['txtRegistroNombreEstudiante']); }
  if(isset($_POST['txtRegistroCelular'])) {           $txtcelular= trim($_POST['txtRegistroCelular']); }
  if(isset($_POST['txtRegistroTelefono'])) {          $txtelefono= trim($_POST['txtRegistroTelefono']); }
  if(isset($_POST['txtRegistroEdad'])) {              $txtedad= trim($_POST['txtRegistroEdad']); }
  if(isset($_POST['txtRespuesta'])) {                 $txtrespuesta= trim($_POST['txtRespuesta']); }
  
//fin variables

//variables para registrar 
  if(isset($_POST['txtidentidad'])) {    $txtidentidad  = trim($_POST['txtidentidad']); }
  if(isset($_POST['txtnombre'])) {       $txtnombre     = trim($_POST['txtnombre']); }
  if(isset($_POST['txtcelular'])) {      $txtcelular    = trim($_POST['txtcelular']); }
  if(isset($_POST['txtmodulo'])) {       $txtmodulo     = trim($_POST['txtmodulo']); }
  if(isset($_POST['txtprograma'])) {     $txtprograna   = trim($_POST['txtprograna']); }
  if(isset($_POST['txtcurso'])) {        $txtcurso      = trim($_POST['txtcurso']); }
  if(isset($_POST['txthorario'])) {      $txthorario    = trim($_POST['txthorario']); }

switch($case){

//case buscar estudiantes 
case'BuscarAlternancia':
  if(isset($_POST['txtRegistroIdentificacion'])) {    $txtidentidad= $_POST['txtRegistroIdentificacion']; }
$infoBus = $alter->BuscarAlternancia($txtidentidad);

$nombre_estudiante      = $infoBus['nombre_estudiante']; 
$telefono               = $infoBus['telefono'];
$celular                = $infoBus['celular'];
$edad                   = $infoBus['edad'];
$curso                  = $infoBus['curso'];
$programa_academico     = $infoBus['programa_academico'];
$horario                = $infoBus['horario'];
$modulo                 = $infoBus['modulo'];
$estado                 = $infoBus['estado'];
$fecha                  = $infoBus['fecha_registro'];


if($infoBus!=''){
    
    if ($estado==1){ 
          $json = json_encode(array("success"=>true,
                            "nombre_estudiante" =>"$nombre_estudiante",
                            "telefono" =>"$telefono",
                            "celular"=>"$celular",
                            "edad"=>"$edad",
                            "curso"=>"$curso",
                            "programa_academico"=>"$programa_academico",
                            "horario"=>"$horario",
                            "modulo"=>"$modulo"                    
                
                ));
        }else{

             $json = json_encode(array("success"=>false, "mensaje" =>"¡Apreciado estudiante"." ". $nombre_estudiante ." "." su encuesta fue realizada en la fecha"." ".$fecha."!"));
        }
        }else{
              
               $json = json_encode(array("success"=>false, "mensaje" =>"¡Número de identidad no se encuentra registrada en la base de datos, Verifique por favor!"));

  }

 break;


case 'BuscarIdentidad':
   if(isset($_POST['txtidentidad'])) {    $txtidentidad  = $_POST['txtidentidad']; }
     $infoBus = $alter->BuscarAlternancia($txtidentidad);
     $nombre_estudiante      = $infoBus['nombre_estudiante']; 
  
     if($infoBus!=''){
    
      $json = json_encode(array("success"=>true, "mensaje" =>"¡Número Identidad corresponde al estudiante"." ". $nombre_estudiante ." ".",se encuentra registrado en la base de datos!"));
    
      }else{
           $json = json_encode(array("success"=>false, "mensaje" =>""));
     
       }

  break;


case 'GuardarRegistro':

  if(isset($_POST['txtidentidad'])) {    $txtidentidad  = trim($_POST['txtidentidad']); }
  if(isset($_POST['txtnombre'])) {       $txtnombre     = trim($_POST['txtnombre']); }
  if(isset($_POST['txtcelular'])) {      $txtcelular    = trim($_POST['txtcelular']); }
  if(isset($_POST['txtmodulo'])) {       $txtmodulo     = trim($_POST['txtmodulo']); }
  if(isset($_POST['txtprograma'])) {     $txtprograna   = trim($_POST['txtprograma']); }
  if(isset($_POST['txtcurso'])) {        $txtcurso      = trim($_POST['txtcurso']); }
  if(isset($_POST['txthorario'])) {      $txthorario    = trim($_POST['txthorario']); }


   $sql = $alter->GuardarRegistro($txtidentidad,$txtnombre,$txtcelular,$txtprograma, $txtmodulo, $txthorario, $txtcurso);

       
        if($sql){
          $json = json_encode(array("success"=>true,"mensaje"=>"¡Registro almacenado astisfactoriamente!"));        
      
         }else{
            $json = json_encode(array("success"=>false,"mensaje"=>"No se almaenar el registro"));        
     }  
   break;



case'ActalizarEncuesta':

  if(isset($_POST['txtidentidad'])) {           $txtidentidad= trim($_POST['txtidentidad']); }
  if(isset($_POST['txtnombre'])) {              $txtnombre= trim($_POST['txtnombre']); }
  if(isset($_POST['txtcelular'])) {             $txtcelular= trim($_POST['txtcelular']); }
  if(isset($_POST['txtRegistroTelefono'])) {    $txtelefono= trim($_POST['txtRegistroTelefono']); }
  if(isset($_POST['txtRegistroEdad'])) {        $txtedad= trim($_POST['txtRegistroEdad']); }
  if(isset($_POST['txttelefono'])) {            $txttelefono= trim($_POST['txttelefono']); }
  if(isset($_POST['txtrespuesta'])) {           $txtrespuesta= trim($_POST['txtrespuesta']); }
  if(isset($_POST['txtRegistroEdad'])) {        $txtRegistroEdad= trim($_POST['txtRegistroEdad']); }
  if(isset($_POST['txtRegistroPrograma'])) {    $txtRegistroPrograma= trim($_POST['txtRegistroPrograma']); }

/*$validar=$alter->ValidarEncuesta($txtidentidad);

if ($validar!=''){*/

         $sql = $alter->ActalizarEncuesta($txtidentidad,$txtnombre,$txtcelular,$txttelefono,$txtrespuesta,$txtRegistroEdad,$txtRegistroPrograma);
       
        if($sql){
          $json = json_encode(array("success"=>true,"mensaje"=>"Encuesta realizado con éxito"));        
      
         }else{
            $json = json_encode(array("success"=>false,"mensaje"=>"No se pudo realizar la encuesta"));        
     }  
 /*  }else{
       $json = json_encode(array("success"=>false,"mensaje"=>"El número de identidad corresponde a una encuesta ya realizada"));       
   
}*/

break;
}
echo $json;
?>