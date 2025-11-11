<?php
session_start();
date_default_timezone_set("America/Bogota");
header('content-type: application/json; charset=utf-8');
require('../Models/Dashadmision.php');

$das = new Dashadmision();
    if(isset($_GET['case'])){
    $case = $_GET['case'];
    }
//variables

  if(isset($_POST['fecha'])){ $fecha =$_POST['fecha']; }



switch($case){
// case para contar los estudiantes inscriptos hoy
    case'ContarInscritosHoy':
   
    $info = $das->ContarInscritosHoy($fecha);
    $total=$info['total'];
    $json = json_encode(array("success"=>true, "total" =>$total));
 
  break;
// fin case 


case'ContarMatriculasHoy':

    $info = $das->ContarMatriculasHoy($fecha);
    $total=$info['total'];
    $json = json_encode(array("success"=>true, "total" =>$total));
 
  break;


 case'Totalinscrito':   

    $info  = $das->Totalinscrito($fecha);
    $total = $info['total'];

    if ($info !=''){
    $json = json_encode(array("success"=>true, "total" =>$total)); 
    }else{
    $json = json_encode(array("success"=>false, "total" =>"0")); 
    }
  break;

  case'Totalmatricula':   

    $res  = $das->Totalmatricula($fecha);
    $total = $res['totales'];

    if ($res !=''){

     $json = json_encode(array("success"=>true, "totales" =>$total)); 
    
    }else{
    
      $json = json_encode(array("success"=>false, "totales" =>"0")); 
    
    }
  break;



 
  case 'MatriculasAgrupadaSede':
    $inscripcion =$das->MatriculasAgrupadaSede();
    $agrupado = array();
         foreach($inscripcion as $data){
         array_push($agrupado,
               array('nombre_sede'=>$data['nombre_sede'],
                     'id_sede_inscripcionfk'=>$data['id_sede_inscripcionfk'],
                     'nombre_programa'=>$data['nombre_programa'],
                     'id_programa_inscripcionfk'=>$data['id_programa_inscripcionfk'],
                     'periodo'=>$data['periodo'],
                     'totalprograma'=>$data['totalprograma'],
                     'codigo_programa'=> $data['codigo_programa']));
         }
        if(count($agrupado) != 0){
           $json = json_encode(array("success"=>true, 'agrupado'=>$agrupado));
       
         }else{
            $json = json_encode(array("success"=>false, 'mensaje'=>"No se encontraron matriculas"));
         }
 break;

 case 'MatriculasAgrupadaSedePeriodo':
  if(isset($_POST['filtroperiodo'])){ $periodo =$_POST['filtroperiodo']; }
  
  $inscripcion =$das->MatriculasAgrupadaSedePeriodo($periodo);
  $agrupado = array();
       foreach($inscripcion as $data){
       array_push($agrupado,
             array('nombre_sede'=>$data['nombre_sede'],
                   'id_sede_inscripcionfk'=>$data['id_sede_inscripcionfk'],
                   'nombre_programa'=>$data['nombre_programa'],
                   'id_programa_inscripcionfk'=>$data['id_programa_inscripcionfk'],
                   'periodo'=>$data['periodo'],
                   'totalprograma'=>$data['totalprograma'],
                    'codigo_programa'=> $data['codigo_programa']));
       }
      if(count($agrupado) != 0){
         $json = json_encode(array("success"=>true, 'agrupado'=>$agrupado));
     
       }else{
          $json = json_encode(array("success"=>false, 'mensaje'=>"No se encontraron matriculas"));
       }
break;

 

 case 'PoblacionSede':
  $inscripcion =$das->PoblacionSede();
  $agrupado = array();
       foreach($inscripcion as $data){
       array_push($agrupado,
             array('id_sede_inscripcionfk'=>$data['id_sede_inscripcionfk'],
                   'nombre_sede'=>$data['nombre_sede'],
                   'totalprograma'=>$data['totalprograma']));
       }
      if(count($agrupado) != 0){
         $json = json_encode(array("success"=>true, 'agrupado'=>$agrupado));
     
       }else{
          $json = json_encode(array("success"=>false, 'mensaje'=>"No se encontraron matriculas"));
       }
break;

//cargar los periodos de matriculas
case'CargarPeriodoMatricula':
$info = $das->CargarPeriodoMatricula();
$json = json_encode($info);
break;

}
echo $json;
?>