<?php
session_start();
date_default_timezone_set("America/Bogota");
header('content-type: application/json; charset=utf-8');
require('../Models/Financiacion.php');
$e = new Entidad();
    if(isset($_GET['case'])){
      $case = $_GET['case'];
    }
//variables para editar entidad
  if(isset($_POST['id_financia'])){
    $id_financia =$_POST['id_financia'];
  }
  if(isset($_POST['enombre_financia'])){
      $enombre_financia =strtoupper($_POST['enombre_financia']);
  }
    if(isset($_POST['emodo_pago'])){
      $emodo_pago =$_POST['emodo_pago'];
  }
//fin variables para editar entidad
//variables para registra entidad
  if(isset($_POST['nombre_financia'])){
      $nombre_financia = strtoupper($_POST['nombre_financia']);
  }
  if(isset($_POST['modo_pago'])){
      $modo_pago = $_POST['modo_pago'];
  }
  if(isset($_POST['estado_financia'])){
      $estado_financia = $_POST['estado_financia'];
   }
  //fin variables para registra entidad
//variables editar estado de la financiacion
  if(isset($_POST['codUsuario'])){
      $codigo = $_POST['codUsuario'];
  }
  if(isset($_POST['estado'])){
      $estado = $_POST['estado'];
  }
//fin variables editar estado de las entidad
$table = array(
'data' =>array()
);
switch($case){
// case para el listado de las entidad
case'ListarEntidad':
    $tabla = $e->ListarEntidad();
    $j=1;
        foreach($tabla as $datos => $data){
            if($data['estado_financia']=='on'){
                $estado ='Habilitado';
            }else if($data['estado_financia']=='off'){
                $estado ='Deshabilitado';
            }else{
                $estado = 'Error';
            }
            $editar = '<div class="btn btn-sm btn-warning fa fa-pencil-square-o data-toggle="modal" data-target="#editar-entidad" onclick="ModalEditarEntidad
            ('.$data['id_financia'].',\''.$data['nombre_financia'].'\', \''.$data['modo_pago'].'\')"></div>';

            $delete = '<div class="btn btn-sm btn-danger fa fa-trash-o" data-toggle="modal" data-target="modalconfirmar" onClick="FeEditEstado('.$data["id_financia"].',\'off\')"></div>';

            $restore = '<div class="btn btn-sm btn-success glyphicon glyphicon-check" data-toggle="modal" data-target="modalconfirmar" onClick="FeEditEstado('.$data["id_financia"].', \'on\')"></div>';
            
            if($data["estado_financia"] == 'on'){
                 $opcion = $editar.' '.$delete;
              }else{
                 $opcion = $restore;
              }
            array_push($table['data'], array($j, strtoupper($data['nombre_financia']),
                                                 strtoupper($data['modo_pago']),
                                                 $estado, 
                                                 $opcion));
            $j++;
        }
        $json = json_encode($table);
    break;
// fin case para el listado de las entidad
//case para editar entidad
  case'EditarEntidad':
      $editarentidad=$e->EditarEntidad($id_financia,$enombre_financia,$emodo_pago);
         if($editarentidad){
          $json = json_encode(array("success"=>true));
         }else{
          $json = json_encode(array("success"=>false, "mensaje" => "No se pudo actualizar la información. Intentelo de nuevo."));
         }
  break;
//fin case para editar entidad
//case para registrar entidad
 case'RegistrarEntidad':
   $modo_pago=trim(strtoupper($modo_pago));
   $nombre_financia=trim(strtoupper($nombre_financia));
   
    $validar=$e->ValidarEntidad($nombre_financia,$modo_pago);
    
    if ($validar==''){
          $query=$e->RegistrarEntidad($nombre_financia,$modo_pago,$estado_financia);
           if($query){
                 $json = json_encode(array("success"=>true));
                }else{
                $json = json_encode(array("success"=>false, "mensaje"=>"No se pudo realizar el regisro"));
              }
        }else{
               $json = json_encode(array("success"=>false, "mensaje"=>"Nombre de entidad se encuentra registrada, verifique por favor!")); 
        }
 break;
//fin case para registrar entidad
//case para editar estado de la entidad
 case'EditarEstadoEntidad':
      $query = $e->EditarEstadoEntidad($codigo, $estado);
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