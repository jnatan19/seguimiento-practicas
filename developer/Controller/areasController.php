<?php
session_start();
date_default_timezone_set("America/Bogota");
header('content-type: application/json; charset=utf-8');
require('../Models/Areas.php');

$s = new Areas();
    if(isset($_GET['case'])){
    $case = $_GET['case'];
    }
//variables para editar areas

  if(isset($_POST['nombre_area'])){ $nombre_area =strtoupper($_POST['nombre_area']); }
  if(isset($_POST['estado_area'])){ $estado_area =$_POST['estado_area']; }
  if(isset($_POST['id_area'])){     $id_area = $_POST['id_area'];}
//fin variables para editar areas


//variables para registra area
  if(isset($_POST['Rnombre_area'])){ $Rnombre_area =strtoupper($_POST['Rnombre_area']); }
  if(isset($_POST['Restado_area'])){ $Restado_area = $_POST['Restado_area']; }


//fin variables para registra area

//variables editar estado de las areas
  if(isset($_POST['codUsuario'])){  $codigo = $_POST['codUsuario'];  }
  if(isset($_POST['estado'])){  $estado = $_POST['estado'];  }

$table = array(
'data' =>array()
);
switch($case){
// case para el listado de areas
    case'ListarAreas':
    $tabla = $s->ListarAreas();
    $j=1;
        foreach($tabla as $datos => $data){
            if($data['estado_area']=='on'){
                $estado ='Habilitado';
            }else if($data['estado_area']=='off'){
                $estado ='Deshabilitado';
            }else{
                $estado = 'Error';
            }

            $edit = '<div class="btn btn-xs btn-warning fa fa-pencil-square-o data-toggle="modal" 
            onclick="ModalEditarAreas('.$data['id_area'].',\''.$data['nombre_area'].'\',\''.$data['estado_area'].'\')"> </div>';

            $delete = '<div class="btn btn-xs btn-danger fa fa-trash-o" data-toggle="modal" data-target="modalconfirmar" onClick="FeEditEstado('.$data["id_area"].',\'off\')"> </div>';

            $restore = '<div class="btn btn-xs btn-success glyphicon glyphicon-check" data-toggle="modal" data-target="modalconfirmar" onClick="FeEditEstado('.$data["id_area"].', \'on\')"></div>';
            
            if($data["estado_area"] == 'on'){
                 $opcion = $edit.' '.$delete;
              }else{
                 $opcion = $restore;
              }
            array_push($table['data'], array($j, $data['nombre_area'], $estado,$opcion));
            $j++;
        }
        $json = json_encode($table);
    break;
// fin case para el listado de las sedes
//case para editar sedes
  case'EditarAreas':
      $query=$s->EditarAreas($id_area, $nombre_area, $estado_area);
         if($query){
          $json = json_encode(array("success"=>true));
         }else{
             $json = json_encode(array("success"=>false, "mensaje" => "No se pudo actualizar la información. Intentelo de nuevo."));
         }
  break;
//fin case para editar sedes
//case para registrar sedes
 case'RegistrarAreas':
    $Rnombre_area = trim(strtoupper($Rnombre_area));

       $ValidarArea = $s->ValidarAreas($Rnombre_area);
         if($ValidarArea==''){
            $query=$s->Registrarareas($Rnombre_area, $Restado_area, $Restado_area);
              if($query){
                 $json = json_encode(array("success"=>true));
              }else{
                $json = json_encode(array("success"=>false, "mensaje"=>"No se pudo realizar el regisro"));
              }
         }else{
           $json = json_encode(array("success"=>false, "mensaje"=>"Nombre de área se encuentra registarda, verifique por favor!"));
         }
 break;
//fin case para registrar sedes
//case para editar estado de la sede
 case'EditarEstadoAreas':
      $query = $s->EditarEstadoAreas($codigo, $estado);
         if($query){
             $json = json_encode(array("success"=>true));
         }else{
             $json = json_encode(array("success" => false,"mensaje" => "No se ha podido actualizar la información. Por favor intentelo de nuevo"));
         }
 break;
//fin case para editar estado de la sede
}
echo $json;
?>