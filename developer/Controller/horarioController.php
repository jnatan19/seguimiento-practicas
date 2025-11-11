<?php
session_start();
date_default_timezone_set("America/Bogota");
header('content-type: application/json; charset=utf-8');
require('../Models/Horarios.php');

$Hor = new Horarios();
if(isset($_GET['case'])){  $case = $_GET['case'];  }

 //variables editar estado horario
 if(isset($_POST['codUsuario'])){ $codigo = $_POST['codUsuario'];  }
 if(isset($_POST['estado'])){$estado = $_POST['estado'];}
//fin variables editar horario

//variables para actualizar la información de los horarios
 if(isset($_POST['txtIdHorario'])){     $txtIdHorario       =$_POST['txtIdHorario'];}
 if(isset($_POST['txtnombreHorario'])){ $txtnombreHorario   =$_POST['txtnombreHorario'];}
 if(isset($_POST['txtDiaHorario'])){    $txtDiaHorario   =$_POST['txtDiaHorario'];} 
 if(isset($_POST['txtEstadoHorario'])){ $txtEstadoHorario   =$_POST['txtEstadoHorario'];}
 if(isset($_POST['txtlunes'])){         $txtlunes           =$_POST['txtlunes'];}
 if(isset($_POST['txtmartes'])){        $txtmartes          =$_POST['txtmartes'];}
 if(isset($_POST['txtmiercoles'])){     $txtmiercoles       =$_POST['txtmiercoles'];}
 if(isset($_POST['txtjueves'])){        $txtjueves          =$_POST['txtjueves'];}
 if(isset($_POST['txtviernes'])){       $txtviernes         =$_POST['txtviernes'];}
 if(isset($_POST['txtsabado'])){        $txtsabado          =$_POST['txtsabado'];}
 if(isset($_POST['txtdomingo'])){       $txtdomingo         =$_POST['txtdomingo'];}
  //fin variables para actualizar la información de los horarios
 

  //variables para registrar la información de los horarios
    if(isset($_POST['RdiaHorario'])){     $RdiaHorario            =$_POST['RdiaHorario'];}
    if(isset($_POST['RestadoHorario'])){  $RestadoHorario         =$_POST['RestadoHorario'];}  
    if(isset($_POST['RnombreHorario'])){  $RnombreHorario         =$_POST['RnombreHorario'];}
    if(isset($_POST['Rlunes'])){          $Rlunes                 =$_POST['Rlunes'];}
    if(isset($_POST['Rmartes'])){         $Rmartes                =$_POST['Rmartes'];}
    if(isset($_POST['Rmiercoles'])){      $Rmiercoles             =$_POST['Rmiercoles'];}
    if(isset($_POST['Rjueves'])){         $Rjueves                =$_POST['Rjueves'];}
    if(isset($_POST['Rviernes'])){        $Rviernes               =$_POST['Rviernes'];}
    if(isset($_POST['Rsabado'])){         $Rsabado                =$_POST['Rsabado'];}
    if(isset($_POST['Rdomingo'])){        $Rdomingo               =$_POST['Rdomingo'];}
    
    
      
  //fin variables para registrar la información de los horarios
   $createtable = array( 'data'=>array());
  
  switch($case){
//case para listar los horarios
   case'ListarHorarios':
       $table = $Hor->ListarHorarios();
       $j=1;
       foreach($table as $datarow => $info){
         if($info['estado_horario']=='on'){
              $estado = 'Habilitado';
            }else if($info['estado_horario']=='off'){
                $estado = 'Deshabilitado';
            }else{
                $estado = 'Error';
            }
            // modal editar horarios ////
      
    $edit = '<div class="btn btn-sm btn-warning fa fa-pencil-square-o data-toggle="modal" data-target="" onclick="ModalEditarHorario('.$info['id_horario'].',
                            \''.$info['nombre_horario'].'\',
                            \''.$info['lun_horario'].'\',
                            \''.$info['mar_horario'].'\',
                            \''.$info['mier_horario'].'\',
                            \''.$info['juev_horario'].'\',
                            \''.$info['vier_horario'].'\',
                            \''.$info['sab_horario'].'\',
                            \''.$info['dom_horario'].'\',
                            \''.$info['estado_horario'].'\')"></div>';

           // modal eliminar registros/
            $delete = '<div class="btn btn-sm btn-danger fa fa-trash-o"  data-toggle="modal" data-target="" 
            onClick="EditarEstadoHorario('.$info["id_horario"].',\'off\')"></div>';
  

            ///modal recuperar registro///
            $restore = '<div class="btn btn-sm btn-success glyphicon glyphicon-check" data-toggle="modal" data-target=""
             onClick="EditarEstadoHorario('.$info["id_horario"].', \'on\')"></div>';
            if($info["estado_horario"] == 'on'){
                 $opcion = $edit. ' '.$delete;
              }else{
                 $opcion = $restore;
              }
        array_push($createtable['data'], array($j, $info['nombre_horario'],
                                                   $info['dia_horario'],
                                                   $estado,
                                                   $opcion));
       $j++;
       }
       $response = json_encode($createtable);
    break;
//case para listar los programas
  // case para editar el estado de los Programas
  case'EditarEstadoHorarios':
        $query = $Hor->EditarEstadoHorarios($codigo, $estado);
        if($query){
            $response = json_encode(array("success"=>true));
        }else{
            $response = json_encode(array("success" => false,"mensaje" => "No se ha podido actualizar la información. Por favor intentelo de nuevo"));
        }
  break;
//fin case para editar el estado de los Programas


//case para actualizar la info de los programas
case'ActualizarHorarios':
 $Rdia=''; $lun=''; $mar=''; $mier=''; $jue=''; $vie=''; $sab=''; $dom='';
 $RnombreHorario=trim(strtoupper($txtnombreHorario));
     if ($txtlunes=='true'){
        $lun="LU";
        $Rdia=$lun;
       }
     
     if ($txtmartes=='true'){
        $mar=",MA";
        $Rdia=$lun.$mar;
       }

     if ($txtmiercoles=='true'){
        $mier=",MI";
        $Rdia=$lun.$mar.$mier;
      }
     
     if ($txtjueves=='true'){
        $jue=",JU";
        $Rdia=$lun.$mar.$mier.$jue;
      }
     
     if ($txtviernes=='true'){
        $vie=",VI";
        $Rdia=$lun.$mar.$mier.$jue.$vie;
      }
     
     if ($txtsabado=='true'){
        $sab=",SAB";
        $Rdia=$lun.$mar.$mier.$jue.$vie.$sab;
        }

     if ($txtdomingo=='true'){
         $dom=",DOM";
         $Rdia=$lun.$mar.$mier.$jue.$vie.$sab.$dom;
        }

        $res = substr($Rdia,1);   
        if ($Rdia[0]==','){
              $txtDiaHorario=$res;
        }else{
          $txtDiaHorario=$Rdia;
        }
       $validar=$Hor->ValidarHorario($txtnombreHorario,$txtDiaHorario);
  if ($validar==''){
     $query=$Hor->ActualizarHorarios($txtIdHorario,
                                     $txtnombreHorario,
                                     $txtDiaHorario,
                                     $txtlunes,
                                     $txtmartes,
                                     $txtmiercoles,
                                     $txtjueves,
                                     $txtviernes,
                                     $txtsabado,
                                     $txtdomingo,
                                     $txtEstadoHorario );
     
     if($query){
     
      $response = json_encode(array("success"=>true));
    
     }else {
    
      $response = json_encode(array("success"=>false, "mensaje" =>"No se ha podido actualizar la información.Intentelo de nuevo."));
    }
  }else{
    $response = json_encode(array("success"=>false, "mensaje" => "Existe un horario registrado con los párametros seleccionado, verifique porfavor"));
  }
break;
//fin case para actualizar la info de los programas
//case para registrar información de los programas
  case'GuardarHorarios':
     $Rdia=''; $lun=''; $mar=''; $mier=''; $jue=''; $vie=''; $sab=''; $dom='';
     $RnombreHorario=trim(strtoupper($RnombreHorario));
     if ($Rlunes=='true'){
        $lun="LU";
        $Rdia=$lun;
       }
     
     if ($Rmartes=='true'){
        $mar=",MA";
        $Rdia=$lun.$mar;
       }

     if ($Rmiercoles=='true'){
        $mier=",MI";
        $Rdia=$lun.$mar.$mier;
      }
     
     if ($Rjueves=='true'){
        $jue=",JU";
        $Rdia=$lun.$mar.$mier.$jue;
      }
     
     if ($Rviernes=='true'){
        $vie=",VI";
        $Rdia=$lun.$mar.$mier.$jue.$vie;
      }
     
     if ($Rsabado=='true'){
        $sab=",SAB";
        $Rdia=$lun.$mar.$mier.$jue.$vie.$sab;
        }

     if ($Rdomingo=='true'){
         $dom=",DOM";
         $Rdia=$lun.$mar.$mier.$jue.$vie.$sab.$dom;
        }

        $res = substr($Rdia,1);   
        if ($Rdia[0]==','){
              $RdiaHorario=$res;
        }else{
          $RdiaHorario=$Rdia;
        }
      
                    
      $validar=$Hor->ValidarHorario($RnombreHorario,$RdiaHorario);

        if ($validar==''){
             $query=$Hor->GuardarHorarios($RnombreHorario,
                                          $RdiaHorario,
                                          $Rlunes,
                                          $Rmartes,
                                          $Rmiercoles,
                                          $Rjueves,
                                          $Rviernes,                                  
                                          $Rsabado,                                 
                                          $Rdomingo,                                 
                                          $RestadoHorario);             
             if($query){
                $response = json_encode(array("success"=>true));
              }else{
                $response = json_encode(array("success"=>false, "mensaje" => "Existe un horario registrado con los párametros seleccionado, verifique porfavor"));
              }
           }else{
            
             $response = json_encode(array("success"=>false, "mensaje" => "Existe un horario registrado con los párametros seleccionado, verifique porfavor"));
           }
        break;
//case para registrar información de los programas
 }
 echo $response;
?>