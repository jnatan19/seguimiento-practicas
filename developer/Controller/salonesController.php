<?php
 session_start();
 date_default_timezone_set("America/Bogota");
 header('content-type: application/json; charset=utf-8');
 require('../Models/Salones.php');
  $s = new Salones ();
 if(isset($_GET['case'])){
     $case = $_GET['case'];
 }
//variables editar estado de los salones
    if(isset($_POST['codUsuario'])){
        $codigo = $_POST['codUsuario'];
    }
    if(isset($_POST['estado'])){
        $estado = $_POST['estado'];
    }
//fin variables editar estado de los salones
//variables para editar la información de los salones
  if(isset($_POST['txtIdSalon'])){
      $txtIdSalon =$_POST['txtIdSalon'];
  }
  if(isset($_POST['txtEsede'])){
    $txtEsede =$_POST['txtEsede'];
  }
  if(isset($_POST['txtEcodigoSalon'])){
    $txtEcodigoSalon =strtoupper($_POST['txtEcodigoSalon']);
  }
  if(isset($_POST['txtnombreSalon'])){
    $txtnombreSalon = strtoupper($_POST['txtnombreSalon']);
  }  
  if(isset($_POST['txtCapacidadSalon'])){
    $txtCapacidadSalon =$_POST['txtCapacidadSalon'];
 }
 if(isset($_POST['txtEstadoSalon'])){
    $txtEstadoSalon =$_POST['txtEstadoSalon'];
 }
 if(isset($_POST['TipoAreaEdit'])){
   $TipoAreaEdit =$_POST['TipoAreaEdit'];
 }
//fin variables para editar la información de los salones
//variables para registrar la información de los salones
    if(isset($_POST['Rsede'])){
      $Rsede = $_POST['Rsede'];
    }
    if(isset($_POST['RcodigoSalon'])){
      $RcodigoSalon =strtoupper($_POST['RcodigoSalon']);
    }
    if(isset($_POST['RnombreSalon'])){
      $RnombreSalon = strtoupper($_POST['RnombreSalon']);
    }  
    if(isset($_POST['RCapacidadSalon'])){
      $RCapacidadSalon =$_POST['RCapacidadSalon'];
    }
    if(isset($_POST['REstadoSalon'])){
      $REstadoSalon =$_POST['REstadoSalon'];
    }
    if(isset($_POST['TipoArea'])){
      $TipoArea =$_POST['TipoArea'];
    }
//fin variables para registrar la información de los salones
 $createtable = array(
     'data' => array()
 );
 switch($case){
//case para listar todos los salones
    case'ListarSalones':
       $table = $s->ListarSalones();
       $j = 1;
       foreach($table as $datarow => $data){
           if($data['estado_ambiente']=='on'){
               $estado = 'Habilitado';
           }else if($data['estado_ambiente']=='off'){
               $estado = 'Deshabilitado';
           }else{
              $estado = 'Error';
           }
            $edit = '<div class="btn btn-sm btn-warning fa fa-pencil-square-o data-toggle="modal"
            onclick="ModalActualizarSalon('.$data['id_ambiente'].',\''.$data['id_sedefk'].'\',\''.$data['cod_ambiente'].'\',\''.$data['nombre_ambiente'].'\',
            \''.$data['capacidad'].'\', \''.$data['estado_ambiente'].'\',\''.$data['id_tipofk'].'\')"></div>';

            $delete = '<div class="btn btn-sm btn-danger fa fa-trash-o" data-toggle="modal" data-target="modalconfirmar" 
            onClick="ActualizarEstadoSalones('.$data["id_ambiente"].',\'off\')"></div>';

            $restore = '<div class="btn btn-sm btn-success glyphicon glyphicon-check" data-toggle="modal" data-target="modalconfirmar"
             onClick="ActualizarEstadoSalones('.$data["id_ambiente"].', \'on\')"></div>';
             
            if($data["estado_ambiente"] == 'on'){
                 $opcion = $edit.' '.$delete;
              }else{
                 $opcion = $restore;
              }
           array_push($createtable['data'],  array($j, ucwords(strtolower($data['nombre_sede'])),
                                                       $data['cod_ambiente'],
                                                       ucwords(strtolower($data['nombre_ambiente'])),
                                                        $data['capacidad'],$estado,$opcion));
           $j++;
       }
       $response = json_encode($createtable);
    break;
//fin case para listar todos los salones
//case para editar estado de los salones
    case'EditarEstadoSalones':
    $query = $s->EditarEstadoSalones($codigo, $estado);
    if($query){
        $response = json_encode(array("success"=>true));
    }else{
        $response = json_encode(array("success" => false,"mensaje" => "No se ha podido actualizar la información. Por favor intentelo de nuevo"));
    }
    break;
//fin case para editar estado de los salones
//case para actualizar la información de los salones
  case'ActualizarInfoSalones':
     $ValidarSalones = $s-> ValidarSalon($txtEcodigoSalon,$txtEsede);
     $query =$s->ActualizarInfoSalones($txtIdSalon,$txtEcodigoSalon,$txtnombreSalon,$txtCapacidadSalon,$txtEstadoSalon,$txtEsede, $TipoAreaEdit);
     $id_ambiente = $ValidarSalones['id_ambiente'];
      if($id_ambiente == $txtIdSalon){
          if($query){
            $response = json_encode(array("success"=>true));
          }else{
            $response = json_encode(array("success" => false, "mensaje" => "No ha podido actualizar la información. Por favor, intentelo de nuevo."));
        }
      }else{
          if($ValidarSalones == ''){
            if($query){
                $response = json_encode(array("success"=>true));
              }else{
                $response = json_encode(array("success" => false, "mensaje" => "No ha podido actualizar la información. Por favor, intentelo de nuevo."));
            }
          }else{
            $response = json_encode(array("success" => false, "mensaje" => "No se puede realizar el cambio, porque ya existe un salon creado con las mismas caracteristicas."));
          }
      }
  break;
//fin case para actualizar la información de los salones
//case para registrar la información de los salones
  case'RegistrarInfoSalones':
     $ValidarSalon = $s->ValidarSalon($RcodigoSalon,$Rsede);
     $timestamp = date("Y-m-d-H-i-s");
        if($ValidarSalon==''){
            $query = $s->RegistrarInfoSalones($RcodigoSalon,$RnombreSalon, $RCapacidadSalon,$REstadoSalon,$Rsede,$timestamp, $TipoArea);
            if($query){
                $response = json_encode(array("success"=>true));
            }else{
                $response = json_encode(array("success"=>false, "mensaje" => "No se ha podido registrar la información. Intentelo sde nuevo."));
            }
        }else{
            $response = json_encode(array("success"=>false, "mensaje" => "El salon que intenta registrar, ya se encuentra registrado en esta sede."));
        }
  break;
//fin case para registrar la información de los salones
//case para  cargar las sedes disponibles en los combobox de registro y actualizacion de salones
  case'CargarSedes':
    $sedes = $s->CargarSedes();
    $response = json_encode($sedes);
  break;
//fin case para  cargar las sedes disponibles en los combobox de registro y actualizacion de salones

//case para  cargar las sedes disponibles en los combobox de registro y actualizacion de salones
case'CargarTipos':
  $sedes = $s->CargarTipos();
  $response = json_encode($sedes);
break;
//fin case para  cargar las sedes disponibles en los combobox de registro y actualizacion de salones

}

 echo $response;
?>