<?php
session_start();
date_default_timezone_set("America/Bogota");
header('content-type: application/json; charset=utf-8');
require('../Models/Crearsolicitud.php');

$sol = new Crearsolicitud();

if(isset($_GET['case'])){  $case = $_GET['case'];  }

//variables para la creaciones de solicitudes
if(isset($_POST['txtid'])){ $txtid =  $_POST['txtid']; }
if(isset($_POST['txtsolicitud'])){  $txtsolicitud =$_POST['txtsolicitud']; }
if(isset($_POST['txtmotivo'])){     $txtmotivo = $_POST['txtmotivo'];}


//variables editar estado de las solicitudes
  if(isset($_POST['codUsuario'])){  $codigo = $_POST['codUsuario'];  }
  if(isset($_POST['estado'])){  $estado = $_POST['estado'];  }


switch($case){
// case para el listado de areas

case 'ListarSolicitud':
     $res=$sol->ListarSolicitud($txtid); 
     $lista = array();
          foreach($res as $data){
          array_push($lista,
                array('nombre_estudiante'=>$data['nombre_estudiante'],
                      'apellido_estudiante'=>$data['apellido_estudiante'],
                      'item_nombre'=>$data['item_nombre'], 
                      'fecha_solicitud'=>$data['fecha_solicitud'],    
                      'motivo_solicitud'=>$data['motivo_solicitud'],   
                      'estado_solicitud'=>$data['estado_solicitud'],                         
                   ));
          }
         if(count($lista) != 0){
            $json = json_encode(array("success"=>true, 'lista'=>$lista));
        
          }else{
             $json = json_encode(array("success"=>false, 'mensaje'=>"!No se econtraron solicitudes"));
          }

break;


//case para registrar solicitudes
 case'Registrarsolicitud':
    
       $query=$sol->Registrarsolicitud($txtsolicitud,$txtid,$txtmotivo);
              if($query){
                 $json = json_encode(array("success"=>true, "mensaje"=>"Solicitud creada!"));
              }else{
                $json = json_encode(array("success"=>false, "mensaje"=>"No se pudo realizar el regisro"));
              }
      
 break;

//funcion para la carga de las tipos de solicitudes

case'CargarSolicitudes':
  $resultado=$sol->CargarSolicitudes();
  $json = json_encode($resultado);   
break;

}
echo $json;
?>