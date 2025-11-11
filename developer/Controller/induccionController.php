<?php
  session_start();
  date_default_timezone_set("America/Bogota");
  header('content-type: application/json; charset=utf-8');
  require('../Models/Induccion.php');
  $in= new Induccion ();
  
  if(isset($_GET['case'])){  $case = $_GET['case']; }
  //variables editar estado de la induccion
  if(isset($_POST['codUsuario'])){ $codigo = $_POST['codUsuario']; }
  if(isset($_POST['estado'])){     $estado = $_POST['estado'];}
  //fin variables 

//variables para atualizar informacion de induccion
  if(isset($_POST['txtIdinduccion'])){  $EidInduccion = $_POST['txtIdinduccion']; }
  if(isset($_POST['Efecha'])){          $Efecha       = $_POST['Efecha']; }
  if(isset($_POST['Ehora'])){           $Ehora        = $_POST['Ehora']; }
  if(isset($_POST['Eperiodo'])){        $Eperiodo     = $_POST['Eperiodo']; }
  if(isset($_POST['Elink'])){           $Elink        = $_POST['Elink'];}
//fin variables

//variables para registrar la info de los induccion
  if(isset($_POST['Rcodigo'])){         $Rcodigo      = $_POST['Rcodigo']; }  
  if(isset($_POST['Rperiodo'])){        $Rperiodo     = $_POST['Rperiodo']; } 
  if(isset($_POST['Rhora'])){           $Rhora        = $_POST['Rhora']; }
  if(isset($_POST['Rfecha'])){          $Rfecha       = $_POST['Rfecha']; }    
  if(isset($_POST['Rcupo'])){           $Rcupo        = $_POST['Rcupo'];   }
  if(isset($_POST['Rlink'])){           $Rlink        = $_POST['Rlink'];   }
  if(isset($_POST['Restado'])){         $Restado      = $_POST['Restado'];   }
//fin variables para registrar la info de los periodos

 $createtable = array('data' => array());
 
 switch($case){
//case para listar todos los periodos
   case'ListarInduccion':
     $table = $in->ListarInduccion();
     $j=1;
     foreach($table as $datarow => $in){
        if($in['estado_induccion']=='on'){
            $estado = 'Habilitado';
        }else if ($in['estado_induccion']=='off'){
            $estado = 'Deshabilitado';
        }else{
            $estado = 'Error';
        }
        $edit = '<div class="btn btn-sm btn-warning fa fa-pencil-square-o data-toggle="modal" data-target="#editar-induccion"
        onclick="ModalEditarInduccion('.$in['id_induccion'].',
                                     \''.$in['codigo_induccion'].'\',
                                     \''.$in['id_induccion_periodofk'].'\',
                                     \''.$in['fecha_induccion'].'\',
                                     \''.$in['hora_induccion'].'\',
                                     \''.$in['cupo_induccion'].'\',
                                     \''.$in['cupo_matricula'].'\',
                                     \''.$in['link_induccion'].'\',
                                     \''.$in['estado_induccion'].'\',
                                     \''.$in['fecha_creacion_induccion'].'\',
                                     \''.$in['creado_por'].'\')"></div>';

        $delete = '<div class="btn btn-sm btn-danger fa fa-trash-o"  data-toggle="modal" data-target="modalconfirmar"  
        onClick="ModalEditEstadoInduccion('.$in["id_induccion"].',\'off\')"></div>';

        $restore = '<div class="btn btn-sm btn-success glyphicon glyphicon-check" data-toggle="modal" data-target="modalconfirmar"
         onClick="ModalEditEstadoInduccion('.$in["id_induccion"].', \'on\')"></div>';
         
        if($in["estado_induccion"] == 'on'){
             $opcion = $edit.' '.$delete;
        }else{
             $opcion = $restore;
            }
        array_push($createtable['data'], array($j,
                                               $in['codigo_induccion'],
                                               $in['periodo'],
                                               $in['fecha_induccion'],
                                               $in['hora_induccion'],
                                               $in['cupo_induccion'],
                                               $in['cupo_matricula'],
                                               $in['link_induccion'],
                                               $estado,
                                               $opcion));
        $j++;
     }
     $response = json_encode($createtable);
   break;

//fin case

//case para editar el estado 
  case'EditarEstadoInduccion':
        $query = $in->EditarEstadoInduccion($codigo, $estado);
        if($query){
            $response = json_encode(array("success"=>true));
        }else{
            $response = json_encode(array("success" => false,"mensaje" => "No se ha podido actualizar la información. Por favor intentelo de nuevo"));
        }
  break;
//fin case 

//case para editar y actualizar la info de induccion
 case'EditarInduccion':

   if(isset($_POST['txtIdinduccion'])){  $EidInduccion = $_POST['txtIdinduccion']; }
  if(isset($_POST['Efecha'])){          $Efecha       = $_POST['Efecha']; }
  if(isset($_POST['Ehora'])){           $Ehora        = $_POST['Ehora']; }
  if(isset($_POST['Eperiodo'])){        $Eperiodo     = $_POST['Eperiodo']; }
  if(isset($_POST['Elink'])){           $Elink        = $_POST['Elink'];}


              $query = $in->EditarInduccion($EidInduccion, $Efecha, $Ehora, $Eperiodo, $Elink);
                    if($query){
                        $response = json_encode(array("success" => true, "mensaje" => "¡Actualziacón Realizada!"));
                    }else{
                        $response = json_encode(array("success" => false, "mensaje" => "No se ha podido actualizar la informaciñon. Intentelo de nuevo."));
                    }
    
 break;
//fin case 




//case para registrar la información de las induccion
    case'RegistrarInduccion':
        $validar = $in->ValidarInduccion( $Rcodigo);

            if($validar == ''){

                        $query = $i->RegistrarInduccion( $Rcodigo, $Rfecha, $Rhora, $Rperiodo, $Rcupo, $Rlink, $Restado);

                          if($query){

                              $response = json_encode(array("success" => true));
                          
                          }else{
                          
                              $response = json_encode(array("success" => false, "mensaje" => "No se ha podido registrar la información. Intentelo de nuevo."));
                          }
                     
              }else{
                  $response = json_encode(array("success" => false, "mensaje" => "El código que intenta ingresar se encuentra registrado en la base de datos, verifique por favor"));
              }
      break;
//fin case para registrar la información de los periodos


// case validar periodo de induccion comprobvar si hay curso programados en los periodos academicos

  case 'ValidarPeriodo':
     if(isset($_POST['Rperiodo'])){  $Rperiodo = $_POST['Rperiodo']; } 
  
        $validar  = $in->ValidarPeriodo( $Rperiodo);
        $cantidad=$validar['cantidad'];
        if ( $cantidad > 0 ){
              
              $response = json_encode(array("success" => true  , "cantidad" => $cantidad));
               
             }else{
     
                   $response = json_encode(array("success" => false, "mensaje" => "El périodo seleccionado no contiene cursos programados en la oferta académica, seleccione una fecha diferente, verifique por favor"));
               
             }


  break;


  //validar codigo de la induccion

  case 'ValidarInduccion':
     if(isset($_POST['Rcodigo'])){  $Rcodigo = $_POST['Rcodigo']; } 
  
        $validar  = $in->ValidarInduccion( $Rcodigo);
       
        if ( $validar !="" ){
              
              $response = json_encode(array("success" => true, "mensaje" => "¡Código se encuentra registrado en la base de datos, verifique por favor!" ));
               
             }else{
     
                   $response = json_encode(array("success" => false,));
               
             }


  break;

case 'CargarInduccion':
        $Cperiodo=$_GET('periodosmatricula');

        $induccion=$in->CargarInduccion($Cperiodo);
        $response=json_encode($induccion);
      break;

  }
  echo $response;
