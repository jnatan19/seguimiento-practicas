<?php
session_start();
date_default_timezone_set("America/Bogota");
header('content-type: application/json; charset=utf-8');
require('../Models/Metodos.php');
 $metodos = new Metodos();
 if(isset($_GET['case'])){
     $case = $_GET['case'];
 }
 //variables editar estado de los metodos de pago
 if(isset($_POST['codUsuario'])){ $codigo = $_POST['codUsuario'];  }
 if(isset($_POST['estado'])){$estado = $_POST['estado'];}
//fin variables editar estado de los metodos

//variables para actualizar la información de los metodos
    if(isset($_POST['txtIdMetodo'])){  $txtIdMetodo =$_POST['txtIdMetodo']; }
    if(isset($_POST['txtnombreMetodo'])){ $txtnombreMetodo =$_POST['txtnombreMetodo'];  }
    if(isset($_POST['txtEstadoMetodo'])){ $txtEstadoMetodo =$_POST['txtEstadoMetodo']; }  
  //fin variables para actualizar la información de los metodos
 

  //variables para registrar la información de los mmetodos
    if(isset($_POST['RnombreMetodo'])){$RnombreMetodo =strtoupper($_POST['RnombreMetodo']);}
    if(isset($_POST['RestadoMetodo'])){$RestadoMetodo =$_POST['RestadoMetodo'];}  
  //fin variables para registrar la información de los mmetodos
    $createtable = array( 'data'=>array());
 switch($case){
//case para listar los programas
   case'ListarInfoMetodoPagos':
       $table = $metodos->ListarInfoMetodoPagos();
       $j=1;
       foreach($table as $datarow => $info){
         if($info['estado_metodo']=='on'){
              $estado = 'Habilitado';
            }else if($info['estado_metodo']=='off'){
                $estado = 'Deshabilitado';
            }else{
                $estado = 'Error';
            }
            // modal editar metodo ////
      
    $edit = '<div class="btn btn-sm btn-warning fa fa-pencil-square-o data-toggle="modal" data-target="" onclick="ModalEditarMetodos('.$info['id_metodo'].',\''.$info['nombre_metodo'].'\')"></div>';



            // modal eliminar registros/
            $delete = '<div class="btn btn-sm btn-danger fa fa-trash-o"  data-toggle="modal" data-target="" 
            onClick="EditarEstadoMetodos('.$info["id_metodo"].',\'off\')"></div>';


            ///modal recuperar registro///
            $restore = '<div class="btn btn-sm btn-success glyphicon glyphicon-check" data-toggle="modal" data-target=""
             onClick="EditarEstadoMetodos('.$info["id_metodo"].', \'on\')"></div>';
            if($info["estado_metodo"] == 'on'){
                 $opcion = $edit. ' '.$delete;
              }else{
                 $opcion = $restore;
              }
        array_push($createtable['data'], array($j, $info['nombre_metodo'],
                                                   $estado,
                                                   $opcion));
       $j++;
       }
       $response = json_encode($createtable);
    break;
//case para listar los programas
  // case para editar el estado de los Programas
  case'EditarEstadoMetodos':
        $query = $metodos->EditarEstadoMetodos($codigo, $estado);
        if($query){
            $response = json_encode(array("success"=>true));
        }else{
            $response = json_encode(array("success" => false,"mensaje" => "No se ha podido actualizar la información. Por favor intentelo de nuevo"));
        }
  break;
//fin case para editar el estado de los Programas


//case para actualizar la info de los programas
  case'ActualizarInfoMetodos':
   $query=$metodos->ActualizarInfoMetodos($txtIdMetodo,$txtnombreMetodo);
     if($query){
        $response = json_encode(array("success"=>true));
     }else {
        $response = json_encode(array("success"=>false, "mensaje" =>"No se ha podido actualizar la información.Intentelo de nuevo."));
     }
  break;
//fin case para actualizar la info de los programas
//case para registrar información de los programas
  case'RegistrarInfoMetodos':

        $query=$metodos->RegistrarInfoMetodos($RnombreMetodo, $RestadoMetodo);
             if($query){
                $response = json_encode(array("success"=>true));
              }else{
                $response = json_encode(array("success"=>false, "mensaje" => "No se pudo registrar la información. Intentelo de nuevo"));
              }
    
  break;
//case para registrar información de los programas
 }
 echo $response;
?>