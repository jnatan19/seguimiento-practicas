<?php
session_start();
date_default_timezone_set("America/Bogota");
header('content-type: application/json; charset=utf-8');
require('../Models/Lider.php');

$lider = new Lider();
    if(isset($_GET['case'])){
    $case = $_GET['case'];
    }
//variables para editar lideres de procesos

  if(isset($_POST['Eidlider'])){         $Eidlider     =$_POST['Eidlider']; }
  if(isset($_POST['Eproceso'])){         $Eproceso     =$_POST['Eproceso']; }
 //fin variables para editar lideres de procesos

//variables para registrar lideres de proceso
  if(isset($_POST['Rusuario'])){      $Rusuario      =$_POST['Rusuario']; }
  if(isset($_POST['Rproceso'])){      $Rproceso      =$_POST['Rproceso']; }
  if(isset($_POST['Restado'])){       $Restado       =$_POST['Restado']; }

//fin variables para lideredes

//variables editar estado de las proceso
  if(isset($_POST['codUsuario'])){  $codigo = $_POST['codUsuario'];  }
  if(isset($_POST['estado'])){      $estado = $_POST['estado'];  }

$createtable = array('data' =>array());
switch($case){
// case para el listado de lideres de procesos
  case'ListarLider':
       $table = $lider->ListarLider();
       $j=1;
       foreach($table as $datarow => $info){
          if($info['estado_lider']=='on'){
              $estado = 'Habilitado';
            }else if($info['estado_lider']=='off'){
                $estado = 'Deshabilitado';
            }else{
                $estado = 'Error';
            }
            // modal editar lideres de proces
           $edit = '<div class="btn btn-sm btn-warning fa fa-pencil-square-o" data-toggle="modal"  data-target="editar-lider"
            onclick="ModalEditarLider('.$info['id_lider'].',
                                      '.$info['id_procesofk'].')"></div>';



           // modal eliminar lideres
            $delete = '<div class="btn btn-sm btn-danger fa fa-trash-o"  data-toggle="modal" data-target="" 
            onClick="FeEditEstado('.$info["id_lider"].',\'off\')"></div>';
           
            ///modal recuperar registro///
            $restore = '<div class="btn btn-sm btn-success glyphicon glyphicon-check" data-toggle="modal" data-target=""
             onClick="FeEditEstado('.$info["id_lider"].', \'on\')"></div>';
            if($info["estado_lider"] == 'on'){
                 $opcion = $edit. ' '.$delete;
              }else{
                 $opcion = $restore;
              }
        array_push($createtable['data'], array($j, strtoupper($info['nombres_usuario']),
                                                   strtoupper($info['nombre_proceso']),
                                                   strtoupper($estado),
                                                   $opcion));
       $j++;
       }
       $json = json_encode($createtable);
    break;
    
//case para editar lideres de proceso
  case 'EditarLider':
      $query=$lider->EditarLider($Eidlider, $Eproceso);
         if($query){
          $json = json_encode(array("success"=>true));
         }else{
             $json = json_encode(array("success"=>false, "mensaje" => "No se pudo actualizar la información. Intentelo de nuevo."));
         }
  break;
//fin case 


//case cargar los procesos de la compañia
case 'CargarProceso':
 $proceso = $lider->CargarProceso();
 $json = json_encode($proceso);
 break;

//cargar los usuarios para crear los lideres de proceso
case 'CargarUsuario':
    $usuario = $lider->CargarUsuario();
    $json = json_encode($usuario);
break;    

//case para registrar lideres de proceso
 case 'RegistrarLider':
  if(isset($_POST['Rusuario'])){      $Rusuario      =$_POST['Rusuario']; }
  if(isset($_POST['Rproceso'])){      $Rproceso      =$_POST['Rproceso']; }
  if(isset($_POST['Restado'])){       $Restado       =$_POST['Restado']; }


     $Validarlider = $lider->ValidarLider($Rusuario);

         if($Validarlider==''){

            $query=$lider->RegistrarLider($Rusuario, $Rproceso, $Restado);
              if($query){
                 $json = json_encode(array("success"=>true));
              }else{
                $json = json_encode(array("success"=>false, "mensaje"=>"No se pudo realizar el regisro"));
              }
         }else{
           $json = json_encode(array("success"=>false, "mensaje"=>"Usuario  se encuentra registrado en la base de datos como un líder de proceso, verifique por favor!"));
         }
 break;
//fin case 
//case para editar estado del lider
 case 'EditarEstadoLider':
      $query = $Lider->EditarEstadoLider($codigo, $estado);
         if($query){
             $json = json_encode(array("success"=>true));
         }else{
             $json = json_encode(array("success" => false,"mensaje" => "No se ha podido actualizar la información. Por favor intentelo de nuevo"));
         }
 break;
//fin case 
}
echo $json;
?>