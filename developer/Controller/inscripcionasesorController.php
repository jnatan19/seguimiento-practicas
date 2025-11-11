<?php
session_start();
date_default_timezone_set("America/Bogota");
header('content-type: application/json; charset=utf-8');
require('../Models/InscripcionesAsesor.php');

$insasesor = new InscripcionesAsesor();
if(isset($_GET['case'])){  $case = $_GET['case'];  }

if(isset($_POST['txtperiodo'])){    $periodo     = $_POST['txtperiodo'];}
if(isset($_POST['txtsede'])){       $sede        = $_POST['txtsede'];}
if(isset($_POST['pre_id'])){        $Rpre_id     = $_POST['pre_id'];}
if(isset($_POST['pre_estado'])){    $Restado     = $_POST['pre_estado'];}
if(isset($_POST['pre_obs'])){       $Rpre_obs    = $_POST['pre_obs'];}
//variables de sesion de usuario asesor en sesior
$asesor=$_SESSION['IN_codigo_usuCA'];
  
switch($case){

case 'ListaMatriculaAgrupada':
  $matricula = $insasesor->ListaMatriculaAgrupada($asesor);   
       $agrupado = array();
            foreach($matricula as $data){
            array_push($agrupado,
                  array('periodo'=>$data['periodo'],
                       'nombre_programa'=>$data['nombre_programa'],
                       'nombre_sede'=>$data['nombre_sede'],
                       'nombre_horario'=>$data['nombre_horario'],
                       'totalhorario'=>$data['totalhorario']));
           }
           if(count($agrupado) != 0){
              $json = json_encode(array("success"=>true, 'agrupado'=>$agrupado));
          
            }else{
               $json = json_encode(array("success"=>false, 'mensaje'=>"No se encontraron registros"));
            }
  break;


case 'ListaInscripcionAgrupada':
       $inscripcion =$insasesor->ListaInscripcionAgrupada($asesor);
       $agrupado = array();
            foreach($inscripcion as $data){
            array_push($agrupado,
                  array('periodo'=>$data['periodo'],
                        'nombre_programa'=>$data['nombre_programa'],
                        'nombre_sede'=>$data['nombre_sede'],
                        'nombre_horario'=>$data['nombre_horario'],
                        'totalhorario'=>$data['totalhorario']));
            }
           if(count($agrupado) != 0){
              $json = json_encode(array("success"=>true, 'agrupado'=>$agrupado));
          
            }else{
               $json = json_encode(array("success"=>false, 'mensaje'=>"No se encontraron registros"));
            }
    break;

//fin funcion

case 'ListarInscritosPorAsesor':

       $inscripcion=$insasesor->ListarInscritosPorAsesor($asesor);     
       $matricula = array();
        foreach($inscripcion as $data){
            array_push($matricula,
                  array('identificacion'=>$data['identificacion'],
                       'nombre_estudiante'=>$data['nombre_estudiante'],
                       'apellido_estudiante'=>$data['apellido_estudiante'],
                       'celular_estudiante'=>$data['celular_estudiante'],
                       'nombre_programa'=>$data['nombre_programa'],
                       'nombre_sede'=>$data['nombre_sede'],
                       'nombre_horario'=>$data['nombre_horario'],
                       'periodo'=>$data['periodo'],
                       'nombres_usuario'=>$data['nombres_usuario'],
                       'estado_registro'=>$data['estado_registro'],
                       'valor_registro'=>$data['valor_registro']                   
                   ));
            }
           if(count($matricula) != 0){
              $json = json_encode(array("success"=>true, 'matricula'=>$matricula));
          
            }else{
               $json = json_encode(array("success"=>false, 'mensaje'=>"No se encontraron estudiantes registrados"));
            }

break;

case 'CargarPreinscripcion':
   
   $pre=$insasesor->CargarPreinscripcion($asesor);     
   $lista = array();
    foreach($pre as $data){
        array_push($lista,
              array('id_preinscripcion'=>$data['id_preinscripcion'],
                    'pre_identidad'=>$data['pre_identidad'],
                    'pre_nombre'=>$data['pre_nombre'],
                    'pre_telefono'=>$data['pre_telefono'],
                    'pre_celular'=>$data['pre_celular'],
                    'pre_area'=>$data['pre_area'],
                    'pre_fecha'=>$data['pre_fecha'],
                    'pre_origen'=>$data['origen_medio'],
                    'pre_asesor'=>$data['nombres_usuario'],
                    'pre_estado'=>$data['pre_estado'],
                    'valor_estado'=>$data['valor_estado']       
                  ));
           }
   if(count($lista) != 0){
       $json = json_encode(array("success"=>true, 'lista'=>$lista));
        }else{
           $json = json_encode(array("success"=>false, 'mensaje'=>"No se encontraron estudiantes registrados"));
        }

break;

case 'CargarPeriodosEstadisticas':
        $sedes=$_GET['sedes'];
        $periodos = $insasesor->CargarPeriodosEstadisticas($sedes);
        $json= json_encode($periodos);
         break;


case 'ActalizarEstado':
         
             $query  = $insasesor->ActalizarEstado($Rpre_id, $Restado);
              $query = $insasesor->GuardarSeguimiento($Rpre_id, $Rpre_obs);
             
             if($query !=''){
             
               $json = json_encode(array("success"=>true,'mensaje'=>""));
             
                }else{
            
               $json = json_encode(array("success"=>false,'mensaje'=>"No se ha podido registrar la información. Intentelo de nuevo."));
            }
             break;
    

case 'ConsultaObservacion':
                if(isset($_POST['id_pre'])){        $Rpre_id     = $_POST['id_pre'];}
               $con=$insasesor->ConsultaObservacion($Rpre_id);     
               $lista = array();
                foreach($con as $data){
                    array_push($lista,
                          array('id_obs'=>$data['id_obs'],
                                'id_preinscripcionfk'=>$data['id_preinscripcionfk'],
                                'observacion'=>$data['observacion'],
                                'fecha_obs'=>$data['fecha_obs'],
                                'nombres_usuario'=>$data['nombres_usuario']     
                              ));
                       }
               if(count($lista) != 0){
                   $json = json_encode(array("success"=>true, 'lista'=>$lista));
                    }else{
                       $json = json_encode(array("success"=>false, 'mensaje'=>"No se encontraron estudiantes registrados"));
                    }
            
            break;             

}

echo $json;
