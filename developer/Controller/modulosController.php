<?php
session_start();
date_default_timezone_set("America/Bogota");
header('content-type: application/json; charset=utf-8');
require('../Models/Modulos.php');
$m= new Modulos ();
if(isset($_GET['case'])){ $case = $_GET['case'];}
if(isset($_GET['RSedeProgramaModulo'])){ $RSedeProgramaModulo = $_GET['RSedeProgramaModulo'];}
if(isset($_GET['sedes'])){ $sedes = $_GET['sedes'];
}

//variables editar estado de los módulos
    if(isset($_POST['codUsuario'])){ $codigo = $_POST['codUsuario'];}
    if(isset($_POST['estado']))    { $estado = $_POST['estado'];}
//fin variables editar estado de los módulos

//Fin variables para clonar todos lo modulos de un programa    
//variables para registrar modulos
    if(isset($_POST['RcodigoModulo'])){$RcodigoModulo =strtoupper($_POST['RcodigoModulo']);}
    if(isset($_POST['RnombreModulo'])){$RnombreModulo = strtoupper($_POST['RnombreModulo']);}
    if(isset($_POST['RestadoModulo'])){ $RestadoModulo = $_POST['RestadoModulo'];}
    if(isset($_POST['RtipoModulo'])){ $RtipoModulo = $_POST['RtipoModulo'];}
//fin variables 

//variables para editar modulos
    if(isset($_POST['EIdModulo'])){$EIdModulo =$_POST['EIdModulo'];}
    if(isset($_POST['EcodigoModulo'])){ $EcodigoModulo =strtoupper($_POST['EcodigoModulo']); }
    if(isset($_POST['EnombreModulo'])){$EnombreModulo = strtoupper($_POST['EnombreModulo']);}
    if(isset($_POST['EestadoModulo'])){$EestadoModulo = $_POST['EestadoModulo'];}
    if(isset($_POST['EtipoModulo'])){$EtipoModulo = $_POST['EtipoModulo'];}
//fin variables para editar modulos


$createtable = array(
    'data'=>array()
);
switch($case){

// case para editar el estado de los Modulos
    case'EditarEstadoModulos':
    $query = $m->EditarEstadoModulos($codigo, $estado);
    if($query){
        $response = json_encode(array("success"=>true));
    }else{
        $response = json_encode(array("success" => false,"mensaje" => "No se ha podido actualizar la información. Por favor intentelo de nuevo"));
    }
    break;
//fin case para editar el estado de los Modulos

//case para cargar las sedes
    case'CargarSedes':
        $sedes=$m->CargarSedes();
        $response=json_encode($sedes);
    break;
//fin case para cargar sedes

// case cargar version
case'CargarVersion':
  $version=$m->CargarVersion();
  $response=json_encode($version);
break;

//case para cargar todos los programas 
    case'TodosProgramas':
        $TodosProgramas=$m->CargarTodosProgramas();
        $response=json_encode($TodosProgramas);
    break;
//fin case para cargar todos los programas 

//case para cargar los programas en el combobox en el formulario para registrar modulos
    case'CargarProgramas':
         $programas=$m->CargarProgramas($sedes);
         $response=json_encode($programas);
    break;
//fin case para cargar programas en el combobox en el formulario para registrar modulos
    case'CargarSedes2':
        $sedes2=$m->CargarSedes2($sedes);
        $response=json_encode($sedes2);
    break;
//case para recibir el envio ajax para cargar programas de acuerdo a su sede

//case para registrar info módulos
  case'RegistrarInfoModulos':
     $RnombreModulo = trim($RnombreModulo);
     $ValidarModulos = $m->ValidarModulosProgramas($RnombreModulo);
     if($ValidarModulos ==''){
        $query = $m->RegistrarInfoModulos($RnombreModulo, 
                                          $RestadoModulo,
                                          $RtipoModulo);
            if($query){
                $response = json_encode(array("success"=>true));
            }else{
            $response = json_encode(array("success"=>false, "mensaje"=>"No se ha podido, ingresar la información. Intentelo de nuevo."));
            }
     }else{
        $response = json_encode(array("success"=>false, "mensaje"=>"El módulo que intenta ingresar,ya se encuentra encuentra registrado en este programa."));
     }
  break;
//fin case para registrar info módulos



//case para actulizar info de los módulos
case'ActualizarInfoModulos':
      $query = $m->ActualizarInfoModulos($EIdModulo,$EnombreModulo,$EestadoModulo, $EtipoModulo);
         if($query){
           $response = json_encode(array("success"=>true));
         }else{
            $response = json_encode(array("success"=>false, "mensaje"=>"Error, no se ha podido actualizar la información. Intentelo de nuevo."));
         }
   break;


   }

echo  $response;

?>