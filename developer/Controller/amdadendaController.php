<?php
session_start();
date_default_timezone_set("America/Bogota");
header('content-type: application/json; charset=utf-8');
require('../Models/Amdadenda.php');

$amd =  new Amdadenda();
if(isset($_GET['case'])){  $case = $_GET['case'];  }

switch($case){

//case para la carga de los curso por horaios, programas y sedes
case 'CargarAdenda':  
    if(isset($_POST['txtselectdocente'])){       $docente      =$_POST['txtselectdocente'];}
  
    $lista=$amd->CargarAdenda($docente);    
    $listacurso = array();
    foreach($lista as $data){
      array_push($listacurso,
            array('id_docente_mdfk'=>$data['id_docente_mdfk'],
                 'nombre_docente'=>$data['nombre_docente'],
                 'apellido_docente'=>$data['apellido_docente'],
                 'nombre_programa'=>$data['nombre_programa'],
                 'nombre_sede'=>$data['nombre_sede'],
                 'tipo_modulo'=>$data['tipo_modulo'],
                 'nombre_modulo'=>$data['nombre_modulo']));
      }
     if(count($listacurso) != 0){
        $json = json_encode(array("success"=>true, 'listacurso'=>$listacurso));
    
      }else{
         $json = json_encode(array("success"=>false, 'mensaje'=>"No se encontraron curso disponibles"));
      }
break;

// case para la carga de docente de la carga academica
case 'CargarDocente':   
   $resultado=$amd->CargarDocente();
   $json=json_encode($resultado);
break;


//funcion para la carga acdemica de docentes
case 'CargaAdemicaDocente':  
   if(isset($_POST['txtselectdocentecarga'])){       $docente      =$_POST['txtselectdocentecarga'];}
   if(isset($_POST['txtselectperiodocarga'])){       $periodo      =$_POST['txtselectperiodocarga'];}
 
   $lista=$amd->CargaAdemicaDocente($docente, $periodo);    
   $listacurso = array();
   foreach($lista as $data){
     array_push($listacurso,
           array('codigo_curso'=>$data['codigo_curso'],
                'nombre_modulo'=>$data['nombre_modulo'],
                'periodo'=>$data['periodo'],
                'nombre_sede'=>$data['nombre_sede'],
                'nombre_horario'=>$data['nombre_horario'],
                'nombre_programa'=>$data['nombre_programa'],
                'dia_horario'=>$data['dia_horario'],
                'int_horas_pensum'=>$data['int_horas_pensum']));
     }
    if(count($listacurso) != 0){
       $json = json_encode(array("success"=>true, 'listacurso'=>$listacurso));
   
     }else{
        $json = json_encode(array("success"=>false, 'mensaje'=>"No se encontraron curso disponibles"));
     }
break;

//caso para la carga de periodos de la carga academica
case 'CargarPeriodoCargaAcademica':   
   if(isset($_GET['docente'])){       $docente=$_GET['docente'];}
   $resultado=$amd->CargarPeriodoCargaAcademica($docente);
   $json=json_encode($resultado);
  break;
 
//funcion para la carga de los periodo

case 'CargarPeriodo':   
   $resultado=$amd->CargarPeriodo();
   $json=json_encode($resultado);
  break;
}

echo $json;
?>