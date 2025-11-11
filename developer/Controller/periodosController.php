<?php
  session_start();
  date_default_timezone_set("America/Bogota");
  header('content-type: application/json; charset=utf-8');
  require('../Models/Periodos.php');
  $p= new Periodos ();
  if(isset($_GET['case'])){
      $case = $_GET['case'];
  }
//variables editar estado de los periodos
    if(isset($_POST['codUsuario'])){ $codigo = $_POST['codUsuario']; }
    if(isset($_POST['estado'])){     $estado = $_POST['estado'];}
//fin variables editar estado de los periodos
//variables para editar y actualizar la info de los periodos
    if(isset($_POST['txtIdPeriodo'])){ $txtIdPeriodo = $_POST['txtIdPeriodo']; }
 
    if(isset($_POST['EnombrePeriodos'])){ $EnombrePeriodos = $_POST['EnombrePeriodos']; }
 
    if(isset($_POST['EestadoPeriodos'])){ $EestadoPeriodos = $_POST['EestadoPeriodos']; }
    if(isset($_POST['EFechaInicio'])){    $EFechaInicio = $_POST['EFechaInicio']; }
    if(isset($_POST['EFechaFin'])){       $EFechaFin = $_POST['EFechaFin'];}
//fin variables para editar y actualizar la info de los periodos
//variables para registrar la info de los periodos
    
    if(isset($_POST['RnombrePeriodos'])){ $RnombrePeriodos = $_POST['RnombrePeriodos']; }  
    if(isset($_POST['RestadoPeriodos'])){ $RestadoPeriodos = $_POST['RestadoPeriodos']; }
    if(isset($_POST['RFechaInicio'])){    $RFechaInicio = $_POST['RFechaInicio'];   }
    if(isset($_POST['RFechaFin'])){       $RFechaFin = $_POST['RFechaFin'];   }
//fin variables para registrar la info de los periodos
  $createtable = array(
      'data' => array()
  );
  switch($case){
//case para listar todos los periodos
   case'ListarPeriodos':
     $table = $p->ListarPeriodos();
     $j=1;
     foreach($table as $datarow => $periodos){
        if($periodos['estado_periodo']=='on'){
            $estado = '<div class="label label-success boton" title="¿Deshabilitar?" onclick="corfirmar('.$periodos["id_periodo"].',\'off\');">Habilitado</div>';
        }else if ($periodos['estado_periodo']=='off'){
            $estado = '<div class="label label-danger boton" title="¿Habilitar?" onclick="corfirmar('.$periodos["id_periodo"].', \'on\');">Deshabilitado</div>';
        }else{
            $estado = 'Error';
        }
        $edit = '<div class="label label-warning boton" onclick="ModalEditarPeriodos('.$periodos['id_periodo'].',\''.$periodos['periodo'].'\',\''.$periodos['fechainicio'].'\', \''.$periodos['fechafin'].'\', \''.$periodos['estado_periodo'].'\');">Editar</div>';

         
        
        $opcion = $edit;
        
        array_push($createtable['data'], array(
            $j,
            $periodos['periodo'],
            $periodos['fechainicio'],
            $periodos['fechafin'],
            $estado,
            $opcion
        ));
        $j++;
     }
     $response = json_encode($createtable);
   break;
//fin case para listar todos los periodos
//case para editar el estado de los periodos
  case'EditarEstadoPeriodos':
        $query = $p->EditarEstadoPeriodos($codigo, $estado);
        if($query){
            $response = json_encode(array("success"=>true));
        }else{
            $response = json_encode(array("success" => false,"mensaje" => "No se ha podido actualizar la información. Por favor intentelo de nuevo"));
        }
  break;
//fin case para editar el estado de los periodos
//case para editar y actualizar la info de los periodos
  case'ActualizarInfoPeriodos':
              $query = $p->ActualizarInfoPeriodos($txtIdPeriodo,$EnombrePeriodos,$EFechaInicio,$EFechaFin);
                    if($query){
                        $response = json_encode(array("success" => true));
                    }else{
                        $response = json_encode(array("success" => false, "mensaje" => "No se ha podido actualizar la informaciñon. Intentelo de nuevo."));
                    }
    
 break;
//fin case para editar y actualizar la info de los periodos
//case para registrar la información de los periodos
    case'RegistrarPeriodos':
        $validarp = $p->ValidarPeriodos($RnombrePeriodos);
      
            if($validarp == ''){
                        $query = $p->RegistrarPeriodos( $RnombrePeriodos,$RFechaInicio,$RFechaFin);

                          if($query){
                              $response = json_encode(array("success" => true));
                          }else{
                              $response = json_encode(array("success" => false, "mensaje" => "No se ha podido registrar la informaciñon. Intentelo de nuevo."));
                          }
                     
              }else{
                  $response = json_encode(array("success" => false, "mensaje" => "El périodo que intenta crear se encuentra registrado en la base de datos, verifique los datos de entrada por favor"));
              }
      break;
//fin case para registrar la información de los periodos
  }
  echo $response;
  //registro
  /*  */