<?php
session_start();
date_default_timezone_set("America/Bogota");
header('content-type: application/json; charset=utf-8');
require('../Models/Proceso.php');

$p = new Proceso();
    if(isset($_GET['case'])){
    $case = $_GET['case'];
    }
//variables para editar proceso

  if(isset($_POST['nombre_proceso'])){ $nombre_proceso =strtoupper($_POST['nombre_proceso']); }
  if(isset($_POST['estado_proceso'])){ $estado_proceso =$_POST['estado_proceso']; }
  if(isset($_POST['id_proceso'])){     $id_proceso = $_POST['id_proceso'];}
//fin variables para editar proceso


//variables para registra proceso
  if(isset($_POST['Rnombre_proceso'])){ $Rnombre_proceso =strtoupper($_POST['Rnombre_proceso']); }
  if(isset($_POST['Restado_proceso'])){ $Restado_proceso = $_POST['Restado_proceso']; }


//fin variables para registraproceso

//variables editar estado de las proceso
  if(isset($_POST['codUsuario'])){  $codigo = $_POST['codUsuario'];  }
  if(isset($_POST['estado'])){  $estado = $_POST['estado'];  }

$table = array(
'data' =>array()
);
switch($case){
// case para el listado de areas
    case'ListarProceso':
    $tabla = $p->ListarProceso();
    $j=1;
        foreach($tabla as $datos => $data){
            if($data['estado_proceso']=='on'){
                $estado ='Habilitado';
            }else if($data['estado_proceso']=='off'){
                $estado ='Deshabilitado';
            }else{
                $estado = 'Error';
            }

            $edit = '<div class="btn btn-sm btn-warning fa fa-pencil-square-o data-toggle="modal" 
            onclick="ModalEditarProceso('.$data['id_proceso'].',\''.$data['nombre_proceso'].'\',\''.$data['estado_proceso'].'\')"> </div>';

            $delete = '<div class="btn btn-sm btn-danger fa fa-trash-o" data-toggle="modal" data-target="modalconfirmar" onClick="FeEditEstado('.$data["id_proceso"].',\'off\')"> </div>';

            $restore = '<div class="btn btn-sm btn-success glyphicon glyphicon-check" data-toggle="modal" data-target="modalconfirmar" onClick="FeEditEstado('.$data["id_proceso"].', \'on\')"></div>';
            
            if($data["estado_proceso"] == 'on'){
                 $opcion = $edit.' '.$delete;
              }else{
                 $opcion = $restore;
              }
            array_push($table['data'], array($j, $data['nombre_proceso'], $estado,$opcion));
            $j++;
        }
        $json = json_encode($table);
    break;
// fin case para el listado de las proceso
//case para editar proceso
  case'EditarProceso':
      $query=$p->EditarProceso($id_proceso, $nombre_proceso, $estado_proceso);
         if($query){
          $json = json_encode(array("success"=>true));
         }else{
             $json = json_encode(array("success"=>false, "mensaje" => "No se pudo actualizar la información. Intentelo de nuevo."));
         }
  break;
//fin case para editar proceso
//case para registrar proceso
 case'RegistrarProceso':
    $Rnombre_proceso = trim(strtoupper($Rnombre_proceso));

       $ValidarProceso = $p->ValidarProceso($Rnombre_proceso);
         if($ValidarProceso==''){
            $query=$p->RegistrarProceso($Rnombre_proceso, $Restado_proceso);
              if($query){
                 $json = json_encode(array("success"=>true));
              }else{
                $json = json_encode(array("success"=>false, "mensaje"=>"No se pudo realizar el regisro"));
              }
         }else{
           $json = json_encode(array("success"=>false, "mensaje"=>"Nombre de área se encuentra registarda, verifique por favor!"));
         }
 break;
//fin case para registrar proceso
//case para editar estado de la proceso
 case'EditarEstadoProceso':
      $query = $p->EditarEstadoProceso($codigo, $estado);
         if($query){
             $json = json_encode(array("success"=>true));
         }else{
             $json = json_encode(array("success" => false,"mensaje" => "No se ha podido actualizar la información. Por favor intentelo de nuevo"));
         }
 break;
//fin case para editar estado de la proceso
}
echo $json;
?>