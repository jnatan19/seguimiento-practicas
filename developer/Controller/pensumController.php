<?php
session_start();
date_default_timezone_set("America/Bogota");
header('content-type: application/json; charset=utf-8');
require('../Models/Pensum.php');
$m= new Pensum ();
if(isset($_GET['case'])){ $case = $_GET['case'];}
if(isset($_GET['RSedeProgramaModulo'])){ $RSedeProgramaModulo = $_GET['RSedeProgramaModulo'];}
if(isset($_GET['sedes'])){ $sedes = $_GET['sedes'];
}

//variables editar estado de los módulos
    if(isset($_POST['codUsuario'])){ $codigo = $_POST['codUsuario'];}
    if(isset($_POST['estado']))    { $estado = $_POST['estado'];}
//fin variables editar estado de los módulos
 
//variables para registrar modulos
    if(isset($_POST['RidModulo'])){     $RidModulo     = $_POST['RidModulo'];}
    if(isset($_POST['RintenModulo'])){  $RintenModulo  = $_POST['RintenModulo'];}
    if(isset($_POST['Rversion'])){      $Rversion      = $_POST['Rversion'];}
    if(isset($_POST['Rsede'])){         $Rsede         = $_POST['Rsede']; }
    if(isset($_POST['Rprograma'])){     $Rprograma     = $_POST['Rprograma']; }
    if(isset($_POST['RestadoModulo'])){ $RestadoModulo = $_POST['RestadoModulo'];}
    if(isset($_POST['Robservacion'])){  $Robservacion  = $_POST['Robservacion'];}
  
//fin variables 


//variables para clonar modulo
   if (isset($_POST['CnombreModulo'])){       $CnombreModulo=$_POST['CnombreModulo'];}
   if (isset($_POST['Cversion'])){            $Cversion=$_POST['Cversion'];}
   if (isset($_POST['CintenHoras'])){         $CintenHoras=$_POST['CintenHoras'];}
   if (isset($_POST['CSedeProgramaModulo'])){ $CSedeProgramaModulo=$_POST['CSedeProgramaModulo'];}
   if (isset($_POST['CProgramaModulo'])){     $CProgramaModulo=$_POST['CProgramaModulo'];}
   if (isset($_POST['CestadoModulo'])){       $CestadoModulo=$_POST['CestadoModulo'];}
   if (isset($_POST['CtipoModulo'])){         $CtipoModulo=$_POST['CtipoModulo'];}
   //fin variables

$createtable = array(
    'data'=>array()
);
switch($case){
//case para listar todos los modulos
  case'ListarModulos':
    $table = $m->ListarModulos();
    $r = 1;
      foreach($table as $datarow => $data){
         if($data['estado_modulo']=='on'){
             $estado = 'Habilitado';
            }else if($data['estado_modulo']=='off'){
                $estado = 'Deshabilitado';
           }else{
            $estado = 'Error';
           }
           $edit = '<div class="btn btn-sm btn-warning fa fa-pencil-square-o data-toggle="modal" title="Editar" data-target="#editar-modulos"
            onclick="ModalEditarModulos('.$data['id_modulo'].',\''.$data['nombre_modulo'].'\',\''.$data['tipo_modulo'].'\',
                                      \''.$data['id_versionfk'].'\',\''.$data['intensidad_horas'].'\', 
                                      \''.$data['id_modulo_sedefk'].'\', \''.$data['id_modulo_programafk'].'\',
                                       \''.$data['estado_modulo'].'\')"></div>';


              $clonar = '<div class="btn btn-sm btn-primary fa fa-legal data-toggle="modal" title="Clonar modulo" data-target="#clonar-modulos"
            onclick="ModalClonarModulos('.$data['id_modulo'].',\''.$data['nombre_modulo'].'\',\''.$data['tipo_modulo'].'\',
                                        \''.$data['id_versionfk'].'\',\''.$data['intensidad_horas'].'\',
                                         \''.$data['id_modulo_programafk'].'\',
                                          \''.$data['estado_modulo'].'\')
            "></div>';


            $delete = '<div class="btn btn-sm btn-danger fa fa-trash-o"  data-toggle="modal" title="Desactiva" data-target="modalconfirmar" 
            onClick="ModalEditEstadoModulos('.$data["id_modulo"].',\'off\')"></div>';


            $restore = '<div class="btn btn-sm btn-success glyphicon glyphicon-check" data-toggle="modal" title="Activar" data-target="modalconfirmar"
             onClick="ModalEditEstadoModulos('.$data["id_modulo"].', \'on\')"></div>';

            if($data["estado_modulo"] == 'on'){
                 $opcion = $edit.' '.$delete.' '.$clonar;
              }else{
                 $opcion = $restore;
              }
           array_push($createtable['data'], array($r,
                                            ucwords(strtolower($data['nombre_modulo'])),
                                            ucwords(strtolower($data['tipo_modulo'])),
                                            ucwords(strtolower($data['nombre_version'])),
                                            ucwords(strtolower($data['intensidad_horas'])),
                                            ucwords(strtolower($data['nombre_programa'])),
                                            ucwords(strtolower($data['nombre_sede'])),
                                            $estado,$opcion));
        $r++;
      }
      $response = json_encode($createtable);
  break;
//fin case para listar todos los modulos
// case para editar el estado de los Modulos
    case'EditarEstadoModuloPensum':
    $query = $m->EditarEstadoModuloPensum($codigo, $estado);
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
//case para cargar las sedes
    case'CargarVersion':
        $version=$m->CargarVersion();
        $response=json_encode($version);
    break;
//fin case para cargar sedes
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
     $ValidarModulos = $m->ValidarModulosProgramas($RidModulo,$Rprograma,$Rsede);
     if($ValidarModulos ==''){
        $query = $m->RegistrarInfoModulos($RidModulo, 
                                          $Rversion, 
                                          $RintenModulo,
                                          $Rsede,
                                          $Rprograma, 
                                          $Robservacion,
                                          $RestadoModulo);
            if($query){
                $response = json_encode(array("success"=>true));
            }else{
            $response = json_encode(array("success"=>false, "mensaje"=>"No se ha podido, ingresar la información. Intentelo de nuevo."));
            }
     }else{
        $response = json_encode(array("success"=>false, "mensaje"=>"El módulo que intenta ingresar,ya se encuentra encuentra registrado en el plan de estudio."));
                                             
     }
  break;
//fin case para registrar info módulos


//case para registrar info módulos
  case'ClonarModulos':
   //  $ValidarModulos = $m->ValidarModulosProgramas($CnombreModulo,$CProgramaModulo);
     if($ValidarModulos ==''){
        $query = $m->RegistrarInfoModulos($CnombreModulo,$Cversion, $CintenHoras,$CSedeProgramaModulo, $CProgramaModulo,$CestadoModulo, $CtipoModulo);
          if($query){
                $response = json_encode(array("success"=>true));
          }else{
           $response = json_encode(array("success"=>false, "mensaje"=>"No se ha podido, ingresar la información. Intentelo de nuevo."));
          }
     }else{
        $response = json_encode(array("success"=>false, "mensaje"=>"El módulo que intenta ingresar,ya se encuentra encuentra registrado en este programa, verifique los párametros seleccionados"));
     }
  break;
//fin case para registrar info módulos

//case para actulizar info de los módulos
case'ActualizarInfoModulos':
      $query = $m->ActualizarInfoModulos($EIdModulo,$EnombreModulo,$Eversion,$EintenHoras,$ESedeProgramaModulo,$EProgramaModulo,$EestadoModulo, $EtipoModulo);
         if($query){
           $response = json_encode(array("success"=>true));
         }else{
            $response = json_encode(array("success"=>false, "mensaje"=>"Error, no se ha podido actualizar la información. Intentelo de nuevo."));
         }
   break;

   case 'ClonarModulosProgramas':
    $codigo=$m->ObtenerCodigo($programamod);
    $codi=$codigo['codigo_programa'];
    $nom1=$codigo['nombre_programa'];
    $codigo=$m->ObtenerCodigo($programadestmod);
    $codi2=$codigo['codigo_programa'];
    $nom2=$codigo['nombre_programa'];

    
    if ($codi=='' || $codi2 =='') {
    
                 $response = json_encode(array("success"=>true, "mensaje" => "Ocurrio un error uno o ambos programas no tiene asignados códigos, por favor verifique"));
    }else{
    
    if($codi==$codi2){
    $areas=$m->LlamarModulos($programamod);
    $conta=0; $conta2=0;
            foreach($areas as $data){
       //      $ValidarModulos = $m->ValidarModulosProgramas($data['nombre_modulo'],$programadestmod);
              if ($ValidarModulos==''){
                $query=$m->RegistrarInfoModulos($data['nombre_modulo'],$data['id_versionfk'],$data['intensidad_horas'],$sededestmod,$programadestmod,$data['estado_modulo'], $data['tipo_modulo']);
                if($query){
                  $conta=$conta+1;
                  }   
              }else{
                $conta2=$conta2+1;
              }              
            }
            if($conta2==0 &&$conta==0){
              $response = json_encode(array("success"=>false, "mensaje" => "No se pudo realizar la clonación. Intentelo de nuevo"));
            }else{
              if($conta2!=0 &&$conta==0){
                $response = json_encode(array("success"=>false, "mensaje" => "Los Modulos que desea clonar ya existen, por favor verifique"));
              }else{
                if($conta2==0 &&$conta!=0){
                  $response = json_encode(array("success"=>true, "mensaje" => "Modulos clonados con exito"));
                }else{
                  $response = json_encode(array("success"=>true, "mensaje" => "Se clonaron $conta modulos, los otros $conta2 ya estaban registrados"));
                }
              }
            
            }
          }else{ $response = json_encode(array("success"=>false, "mensaje" => "Intenta clonas los módulos del programa"." ".$nom1." con el código"." ".$codi." ".", y el programa"." ".$nom2." "."con el código"." ".$codi2.",  "."No fué posible clonar sus módulos son programas con código diferentes, verique que lo programas coincida en los códigos"));
         }
      }
                 
  break;  
   
  case 'ListarModulosPorPrograma':
    $tabla=$m->ListarModulos();
    $registros=array();
      foreach($tabla as $archivos){
         if($programamod==$archivos['id_modulo_programafk']){
        array_push($registros, array(
          'id_modulo'=>$archivos['id_modulo'],
          'nombre_modulo'=>$archivos['nombre_modulo'],
          'nombre_version'=>$archivos['nombre_version'],
          'intensidad_horas'=>$archivos['intensidad_horas'],
          'nombre_programa'=>$archivos['nombre_programa'],
          'nombre_sede'=>$archivos['nombre_sede']));
        }
      }
      $response = json_encode(array("success"=>true, 'registros'=>$registros));
      break;

//case para la lista de pensum modulos de programas en las sedes
 case 'ListarPensum':
        $est=$m->ListarPensum($Rprograma, $Rsede);     
         $pensum = array();
              foreach($est as $data){
              array_push($pensum,
                    array('id_pensum'=>$data['id_pensum'],
                          'id_pensum_modulofk'=>$data['id_pensum_modulofk'],
                          'nombre_modulo'=>$data['nombre_modulo'],
                          'id_pensum_versionfk'=>$data['id_pensum_versionfk'],
                          'nombre_version'=>$data['nombre_version'],
                          'estado_pensum'=>$data['estado_pensum'],
                          'int_horas_pensum'=> $data['int_horas_pensum']));
              }
             if(count($pensum) != 0){
                $response = json_encode(array("success"=>true, 'pensum'=>$pensum));
            
              }else{
                 $response = json_encode(array("success"=>false, 'mensaje'=>"No se encontraron modulos"));
              }
     break;

  

//funcion para edicion de modulos del plan de estudio
case'EditarModuloPensum':
  if(isset($_POST['Epensum'])){       $idpensum         = $_POST['Epensum'];}
  if(isset($_POST['Eversion'])){      $Eversion         = $_POST['Eversion'];}
  if(isset($_POST['EintenHoras'])){   $Ehoras           = $_POST['EintenHoras'];}
  if(isset($_POST['Eobservacion'])){  $Eobservacion     = $_POST['Eobservacion'];}

  $query = $m->EditarModuloPensum($idpensum,$Eversion,$Ehoras,$Eobservacion);
     if($query){
       $response = json_encode(array("success"=>true));
     }else{
        $response = json_encode(array("success"=>false, "mensaje"=>"Error, no se ha podido actualizar la información. Intentelo de nuevo."));
     }
break;
} 

echo  $response;

?>