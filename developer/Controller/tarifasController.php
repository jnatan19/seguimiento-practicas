<?php
session_start();
date_default_timezone_set("America/Bogota");
header('content-type: application/json; charset=utf-8');
require('../Models/Tarifas.php');
 $tar = new Tarifas();
 if(isset($_GET['case'])){ $case = $_GET['case'];  }
 //variables editar estado de los programas
 if(isset($_POST['codUsuario'])){ $codigo = $_POST['codUsuario']; }
 if(isset($_POST['estado'])){     $estado = $_POST['estado'];  }
//fin variables editar estado de los programas

//variables registrar informacion de tarifas
    if(isset($_POST['Rsede'])){         $Rsede          =$_POST['Rsede']; }
    if(isset($_POST['Rprograma'])){     $Rprograma      =$_POST['Rprograma']; }
    if(isset($_POST['Rconvenio'])){     $Rconvenio      =$_POST['Rconvenio']; }
    if(isset($_POST['Rprovision'])){    $Rprovision     =$_POST['Rprovision']; }
    if(isset($_POST['Rliquidacion'])){  $Rliquidacion   =$_POST['Rliquidacion']; }
    if(isset($_POST['Restado'])){       $Restado        =$_POST['Restado']; }
   //fin variables para actualizar la información de las tarifas
 
  //variables para editar informacion de tarifas
    if(isset($_POST['idtarifa'])){      $Eidtarifa      =$_POST['idtarifa']; }
    if(isset($_POST['Esede'])){         $Esede          =$_POST['Esede']; }
    if(isset($_POST['Eprograma'])){     $Eprograma      =$_POST['Eprograma']; }
    if(isset($_POST['Econvenio'])){     $Econvenio      =$_POST['Econvenio']; }
    if(isset($_POST['Eprovision'])){    $Eprovision     =$_POST['Eprovision']; }
    if(isset($_POST['Eliquidacion'])){  $Eliquidacion   =$_POST['Eliquidacion']; }
    if(isset($_POST['Eestado'])){       $Eestado        =$_POST['Eestado']; }  

//fin variables par
 $createtable = array('data'=>array());
 switch($case){
//case para listar los programas
    case'ListarTarifas':
       $table = $tar->ListarTarifas();
       $j=1;
       foreach($table as $datarow => $info){
          if($info['estado_tarifa']=='on'){
              $estado = 'Habilitado';
            }else if($info['estado_tarifa']=='off'){
                $estado = 'Deshabilitado';
            }else{
                $estado = 'Error';
            }
            // modal editar programas ////
           $edit = '<div class="btn btn-sm btn-warning fa fa-pencil-square-o" data-toggle="modal"  data-target="editar-tarifas"
            onclick="ModalEditarTarifas('.$info['id_tarifa'].',
                                        '.$info['id_tarifa_sedefk'].',
                                        '.$info['id_tarifa_programafk'].',
                                        '.$info['id_tarifa_conveniofk'].',
                                        \''.$info['provision'].'\',
                                        \''.$info['liquidacion'].'\',
                                        \''.$info['estado_tarifa'].'\',
                                        \''.$info['nombre_programa'].'\',
                                        \''.$info['descripcion_convenio'].'\')"></div>';
            // modal eliminar registros/
            $delete = '<div class="btn btn-sm btn-danger fa fa-trash-o"  data-toggle="modal" data-target="" 
            onClick="EditarEstadoTarifas('.$info["id_tarifa"].',\'off\')"></div>';
            ///modal recuperar registro///
            $restore = '<div class="btn btn-sm btn-success glyphicon glyphicon-check" data-toggle="modal" data-target=""
             onClick="EditarEstadoTarifas('.$info["id_tarifa"].', \'on\')"></div>';
            if($info["estado_tarifa"] == 'on'){
                 $opcion = $edit. ' '.$delete;
              }else{
                 $opcion = $restore;
              }
        array_push($createtable['data'], array($j, $info['nombre_sede'],
                                                   $info['nombre_programa'],
                                                   $info['descripcion_convenio'],
                                                   $info['provision'].'%',
                                                   $info['liquidacion'].'%',
                                                   $info['fecha_tarifa'],
                                                   $info['registra_tarifa'],
                                                   $estado,
                                                   $opcion));
       $j++;
       }
       $response = json_encode($createtable);
    break;
//case para listar las tarifas

// case para editar el estado de tarifas
  case'EditarEstadoTarifas':
        $query = $tar->EditarEstadoTarifas($codigo, $estado);
        if($query){
            $response = json_encode(array("success"=>true));
        }else{
            $response = json_encode(array("success" => false,"mensaje" => "No se ha podido actualizar la información. Por favor intentelo de nuevo"));
        }
  break;
//fin case 


//case para actualizar la info de las tarifas
  case'ActualizarTarifas':
  // $validar=$tar->Validartarifas($Esede,$Eprograma,$Econvenio);
    
  // if ($validar==''){
        $query=$tar->ActualizarTarifas($Eidtarifa,
                                        $Esede,
                                        $Eprograma,
                                        $Econvenio,
                                        $Eprovision,
                                        $Eliquidacion,
                                        $Eestado);
     if($query){
        $response = json_encode(array("success"=>true));
     }else {
        $response = json_encode(array("success"=>false, "mensaje" =>"No se ha podido actualizar la información.Intentelo de nuevo."));
     }
  /*   }  else{
        $response = json_encode(array("success"=>true, "mensaje" =>"Tarifa se encuentra registrada, cambie algunos de los parámetros"));
     }*/
   
  break;


//fin 
//case para registrar informacion de las tarifas
case'RegistrarTarifas':
 //$Rsede=trim($Rsede);
 //$Rprograma=trim($Rprograma);
 //$Rconvenio=trim($Rconvenio);
  
 //$validar=$tar->Validartarifas($Rsede,$Rprograma,$Rconvenio);

 //if (count($validar)==0){
         $query=$tar->RegistrarTarifas($Rsede,$Rprograma,$Rconvenio, $Rprovision, $Rliquidacion, $Restado);
        if($query){
          $response = json_encode(array("success"=>true, "mensaje"=>"Registro almacenado"));
         }else{
      $response = json_encode(array("success"=>false, "mensaje"=>"No se pudo registrar la información. Intentelo de nuevo"));
    }
  /* } else{
      $response = json_encode(array("success"=>false, "mensaje"=>"La base de liquidación que intenta crear se encuentra registrada en la base de datos, verifique los valores de entrada por favor"));

    }*/
  
  break;
//case para registrar información de los programas
 }
 echo $response;
?>