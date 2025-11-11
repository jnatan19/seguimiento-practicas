<?php
session_start();
date_default_timezone_set("America/Bogota");
header('content-type: application/json; charset=utf-8');
require('../Models/Estadisticas.php');

$est = new Estadisticas();
if(isset($_GET['case'])){  $case = $_GET['case'];  }
if(isset($_POST['txtperiodo'])){                $periodo = $_POST['txtperiodo'];}
if(isset($_POST['txtprograma'])){               $programa = $_POST['txtprograma'];}
if(isset($_POST['txtsede'])){                   $sede = $_POST['txtsede'];}
if(isset($_POST['txthorario'])){                $horario = $_POST['txthorario'];}
if(isset($_POST['txthorariomatricula'])){       $horariomatricula = $_POST['txthorariomatricula'];}

$createtable = array( 'data'=>array());
$tablematricula = array( 'data'=>array());
switch($case){

 case 'ListaMatriculaAgrupada':
  $matricula = $est->ListaMatriculaAgrupada();   
        $agrupado = array();
             foreach($matricula as $data){
             array_push($agrupado,
                   array('periodo'=>$data['periodo'],
                        'nombre_programa'=>$data['nombre_programa'],
                        'nombre_sede'=>$data['nombre_sede'],
                        'nombre_horario'=>$data['nombre_horario'],
                        'dia_horario'=>$data['dia_horario'],
                        'totalhorario'=>$data['totalhorario']));
            }
            if(count($agrupado) != 0){
               $json = json_encode(array("success"=>true, 'agrupado'=>$agrupado));
         
             }else{
                $json = json_encode(array("success"=>false, 'mensaje'=>"No se encontraron registros"));
             }
   break;

 /*  case'ListaMatriculaAgrupada':
   
   $table = $est->ListaMatriculaAgrupada(); 
   $j=1;
   foreach($table as $datarow => $data){
      array_push($createtable['data'], array($j,
                                     $data['periodo'],
                                     $data['nombre_programa'],
                                     $data['nombre_sede'].'/'.$data['nombre_horario'].'/'.$data['dia_horario'],
                                     $data['total_horario'],
                                    ));
          $j++;
     }
      $json = json_encode($createtable);
   break; */


case 'ListaInscripcionAgrupada':
       $inscripcion =$est->ListaInscripcionAgrupada();
       $agrupado = array();
            foreach($inscripcion as $data){
            array_push($agrupado,
                  array('periodo'=>$data['periodo'],
                        'nombre_programa'=>$data['nombre_programa'],
                        'nombre_sede'=>$data['nombre_sede'],
                        'nombre_horario'=>$data['nombre_horario'],
                        'dia_horario'=>$data['dia_horario'],
                        'totalhorario'=>$data['totalhorario']));
            }
           if(count($agrupado) != 0){
              $json = json_encode(array("success"=>true, 'agrupado'=>$agrupado));
          
            }else{
               $json = json_encode(array("success"=>false, 'mensaje'=>"No se encontraron registros"));
            }
    break;

//fin funcion


//listar las inscripciones agrupadas por periosdo
case 'ListaInscripcionAgrupadaPeriodo':
 //  if(isset($_POST['txtperiodoinscripcionagrupada'])){  $periodo = $_POST['txtperiodoinscripcionagrupada'];}
   $inscripcion =$est->ListaInscripcionAgrupada($periodo);
   $agrupado = array();
        foreach($inscripcion as $data){
        array_push($agrupado,
              array('periodo'=>$data['periodo'],
                    'nombre_programa'=>$data['nombre_programa'],
                    'nombre_sede'=>$data['nombre_sede'],
                    'nombre_horario'=>$data['nombre_horario'],
                    'dia_horario'=>$data['dia_horario'],
                    'totalhorario'=>$data['totalhorario']));
        }
       if(count($agrupado) != 0){
          $json = json_encode(array("success"=>true, 'agrupado'=>$agrupado));
      
        }else{
           $json = json_encode(array("success"=>false, 'mensaje'=>"No se encontraron registros"));
        }
 
/* if(isset($_POST['txtperiodoinscripcionagrupada'])){  $periodo = $_POST['txtperiodoinscripcionagrupada'];}
$table =$est->ListaInscripcionAgrupadaPeriodo($periodo);
    $j=1;
        foreach($table as $datarow => $data){
     
     
           array_push($tablematricula['data'], array($j,
                                          $data['periodo'],
                                          $data['nombre_programa'],
                                          $data['nombre_horario'],
                                          $data['total_horario'],
                                         ));
               $j++;
          }
           $json = json_encode($tablematricula);
        break; */

break;

//fin funcion


case 'ConsultaMatriculas':
       $inscripcion=$est->ConsultaMatriculas($periodo,$sede,$horariomatricula);     
       $matricula = array();
        foreach($inscripcion as $data){
            array_push($matricula,
                  array('identificacion'=>$data['identificacion'],
                       'nombre_estudiante'=>$data['nombre_estudiante'],
                       'apellido_estudiante'=>$data['apellido_estudiante'],
                       'nombre_programa'=>$data['nombre_programa'],
                       'nombre_sede'=>$data['nombre_sede'],
                       'nombre_horario'=>$data['nombre_horario'],
                       'dia_horario'=>$data['dia_horario'],
                       'periodo'=>$data['periodo']));
            }
           if(count($matricula) != 0){
              $json = json_encode(array("success"=>true, 'matricula'=>$matricula));
          
            }else{
               $json = json_encode(array("success"=>false, 'mensaje'=>"No se encontraron estudiantes registrados"));
            }

break;



//case listado de estudiantes por otros medios de entrada
case 'ListarInscritosPorOtrosMedios':

if(isset($_POST['txtperiodom'])){          $periodo = $_POST['txtperiodom'];}
if(isset($_POST['txtotromedio'])){         $medio = $_POST['txtotromedio'];}
if(isset($_POST['txtsedem'])){             $sede = $_POST['txtsedem'];}

       $inscripcion=$est->ListarInscritosPorOtrosMedios($sede,$periodo,$medio);     
       $matricula = array();
        foreach($inscripcion as $data){
            array_push($matricula,
                  array('identificacion'=>$data['identificacion'],
                       'nombre_estudiante'=>$data['nombre_estudiante'],
                       'apellido_estudiante'=>$data['apellido_estudiante'],
                       'nombre_programa'=>$data['nombre_programa'],
                       'nombre_sede'=>$data['nombre_sede'],
                       'nombre_horario'=>$data['nombre_horario'],
                       'dia_horario'=>$data['dia_horario'],
                       'periodo'=>$data['periodo'],
                       'nombre_actividad'=>$data['nombre_actividad'],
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




///case listado de estudiantes por asesor

case 'ListarInscritosPorAsesor':

if(isset($_POST['txtperiodoA'])){          $periodo = $_POST['txtperiodoA'];}
if(isset($_POST['txtsedeA'])){             $sede = $_POST['txtsedeA'];}
if(isset($_POST['txtasesor'])){            $medio = $_POST['txtasesor'];}

       $inscripcion=$est->ListarInscritosPorAsesor($sede,$periodo, $medio);     
       $matricula = array();
        foreach($inscripcion as $data){
            array_push($matricula,
                  array('identificacion'=>$data['identificacion'],
                       'nombre_estudiante'=>$data['nombre_estudiante'],
                       'apellido_estudiante'=>$data['apellido_estudiante'],
                       'nombre_programa'=>$data['nombre_programa'],
                       'nombre_sede'=>$data['nombre_sede'],
                       'nombre_horario'=>$data['nombre_horario'],
                       'dia_horario'=>$data['dia_horario'],
                       'periodo'=>$data['periodo'],
                       'nombres_usuario'=>strtoupper($data['nombres_usuario']),
                       'estado_registro'=>$data['estado_registro']  ,
                       'valor_registro'=>$data['valor_registro']                 
                   ));
            }
           if(count($matricula) != 0){
              $json = json_encode(array("success"=>true, 'matricula'=>$matricula));
          
            }else{
               $json = json_encode(array("success"=>false, 'mensaje'=>"No se encontraron estudiantes registrados"));
            }

break;




//case de carga de asesores
case 'CargarAsesoresEstadistica':
    $periodos=$_GET['periodos'];
    $sedes=$_GET['sedes'];
    $asesores=$est->CargarAsesoresEstadistica($sedes, $periodos);
    $json=json_encode($asesores);
break;


//case de carga de asesores
case 'CargarTodoslosPeriodosEstadistica':
      $periodos=$est->CargarTodoslosPeriodosEstadistica();
      $json=json_encode($periodos);
break;




//caso cargar los programas de inscripciones de estudiantes
case'CargarProgramasEstadisticas':
         $sedes=$_GET['sedes'];
         $periodos=$_GET['periodos'];         
        $programa = $est->CargarProgramasEstadisticas($sedes,$periodos);
        $json= json_encode($programa);
        break;

//funcion para la carga de horarios de matriculas
case'CargarHorariosMatriculas':
   $sedes=$_GET['sedes'];
   $periodos=$_GET['periodos'];         
  $programa = $est->CargarHorariosMatriculas($sedes,$periodos);
  $json= json_encode($programa);
  break;      

// caso cargar los periodos de inscripciones de estudiantes
case 'CargarPeriodosEstadisticas':
        $sedes=$_GET['sedes'];
        $periodos = $est->CargarPeriodosEstadisticas($sedes);
        $json= json_encode($periodos);
         break;

// caso cargar los horarios de inscripciones de estudiantes
case 'CargarHorarioEstadisticas':
        $sedes    = $_GET['sedes'];
        $periodos = $_GET['periodos']; 
        $programas = $_GET['programas']; 

        $horarios = $est->CargarHorarioEstadisticas($sedes, $periodos, $programas);
        $json= json_encode($horarios);
         break;

//caso cargar los medios de entradas de inscripciones o matriculas

case 'CargarOtrosMediosEntrada':
        $sedes    = $_GET['sedes'];
        $periodos = $_GET['periodos']; 
       
        $medios = $est->CargarOtrosMediosEntrada($sedes, $periodos);
        $json= json_encode($medios);
         break;

}

echo $json;
