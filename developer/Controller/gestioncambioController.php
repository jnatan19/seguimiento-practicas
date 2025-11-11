<?php
session_start();
date_default_timezone_set("America/Bogota");
header('content-type: application/json; charset=utf-8');
require('../Models/GestionCambio.php');

$eliminar =  new Eliminarcarga();
if(isset($_GET['case'])){  $case = $_GET['case'];  }

switch($case){

//case para la carga de los curso por horaios, programas y sedes
case 'CargaAcademicaEliminar':  
   if(isset($_POST['txtselectcurso'])){  $curso          =$_POST['txtselectcurso'];}
    if(isset($_POST['txtperiodo'])){      $periodo        =$_POST['txtperiodo'];}
  
    $lista=$eliminar->CargaAcademicaEliminar($periodo, $curso);    
    $listacurso = array();
    foreach($lista as $data){
      array_push($listacurso,
            array('id_carga'=>$data['id_carga'],
                 'id_curso_cargafk'=>$data['id_curso_cargafk'],
                 'codigo_curso'=>$data['codigo_curso'],
                 'id_sede_cursofk'=>$data['id_sede_cursofk'],
                 'nombre_sede'=>$data['nombre_sede'],
                 'nombre_horario'=>$data['nombre_horario'],
                 'dia_horario'=>$data['dia_horario'],  
                 'id_modulo_cargafk'=>$data['id_modulo_cargafk'],      
                 'nombre_modulo'=>$data['nombre_modulo'],     
                 'nombre_docente'=>$data['nombre_docente'],    
                 'apellido_docente'=>$data['apellido_docente'],  
                 'id_periodo_cargafk'=>$data['id_periodo_cargafk'],
                 'periodo'=>$data['periodo'], 
                 'fecha_carga'=>$data['fecha_carga'],      
                 'periodo'=>$data['periodo']));
      }
     if(count($listacurso) != 0){
        $json = json_encode(array("success"=>true, 'listacurso'=>$listacurso));
    
      }else{
         $json = json_encode(array("success"=>false, 'mensaje'=>"No se encontraron carga académicas"));
      }
break;

case 'SelectCursosPeriodos':
   if(isset($_GET['selectperiodo'])){  $periodo=$_GET['selectperiodo'];}
   $resultado=$eliminar->SelectCursosPeriodos($periodo);   
   $json = json_encode($resultado);
break;

case 'EliminarCargarAcademica':  
   if(isset($_POST['txtidcurso'])){      $txtcurso       =$_POST['txtidcurso'];}
   if(isset($_POST['txtidmodulo'])){     $txtmodulo      =$_POST['txtidmodulo'];}
   if(isset($_POST['txtidcarga'])){      $txtcarga       =$_POST['txtidcarga'];}
   if(isset($_POST['txtidperiodo'])){    $txtperiodo     =$_POST['txtidperiodo'];}

   $resultado=$eliminar->ValidarCarga($txtcurso, $txtmodulo, $txtperiodo);   

   if ($resultado!=''){
      $json = json_encode(array("success"=>true, 'mensaje'=>"No se posible eliminar la carga academica, el móudlo presenta notas registradas"));
   }else{
       
         $query=$eliminar->EliminarCargarAcademica($txtcarga);   
         $eliminar->EliminarAsistencia($txtcarga);
         if ($query!=''){
            $json = json_encode(array("success"=>true, 'mensaje'=>"Carga académica eliminada de manera exitosa"));

            
             $eliminar->ElimininarDetalleCarga($txtcarga); 
 
         }else{
            $json = json_encode(array("success"=>true, 'mensaje'=>""));
         }
     

   }

   break;

 //case para eliminar inscripciones de estudiantes
 case 'EliminarInscripcion':  
   if(isset($_POST['txtidestudiante'])){ $txtidestudiante=$_POST['txtidestudiante'];}
      
        $resultado=$eliminar->ElimininarInscripcion($txtidestudiante);   

    if ($resultado!=''){
       $json = json_encode(array("success"=>true, 'mensaje'=>"Inscripción eliminada satisfactoriamente"));
   
      }else{
          $json = json_encode(array("success"=>true, 'mensaje'=>"No es posible eliminar la inscripción"));
     }
 break;

   case 'ListarMatriculas':
      if(isset($_POST['txtidentidadfolio'])){    $txtidentidad     =$_POST['txtidentidadfolio'];}
      $matriculas = $eliminar->ListarMatriculas($txtidentidad);   
      $lista = array();
        foreach($matriculas as $data){
           array_push($lista,
                 array('identificacion'=>$data['identificacion'],
                       'id_matricula_inscripcionfk'=>$data['id_matricula_inscripcionfk'],
                        'nombre_estudiante'=> $data['nombre_estudiante'],
                        'apellido_estudiante'=>$data['apellido_estudiante'],
                        'email_estudiante'=>$data['email_estudiante'],
                        'celular_estudiante'=>$data['celular_estudiante'],
                        'periodo'=>$data['periodo'],
                        'nombre_sede'=>$data['nombre_sede'],
                        'nombre_programa'=>$data['nombre_programa'],
                        'nombre_horario'=>$data['nombre_horario'],
                        'dia_horario'=>$data['dia_horario'],
                        'estado_registro'=>$data['estado_registro'],
                        'periodo'=>$data['periodo'],
                        'fecha_inscripcion'=>$data['fecha_inscripcion'],
                        'id_inscripcion'=>$data['id_inscripcion']));
                      
           }
          if(count($lista) != 0){
             $json = json_encode(array("success"=>true, 'lista'=>$lista));
         
           }else{
              $json = json_encode(array("success"=>false, 'mensaje'=>"No se encontraron registros"));
           }
   break;

   //case para listar las matriculas
   case 'ListarEstudiantes':
      if(isset($_POST['txtidentidad'])){    $txtidentidad     =$_POST['txtidentidad'];}
      $inscritos = $eliminar->ListarEstudiantes($txtidentidad);   
      $lista = array();
        foreach($inscritos as $data){
           array_push($lista,
                 array('identificacion'=>$data['identificacion'],
                      'nombre_estudiante'=> $data['nombre_estudiante'],
                      'apellido_estudiante'=>$data['apellido_estudiante'],
                      'email_estudiante'=>$data['email_estudiante'],
                      'celular_estudiante'=>$data['celular_estudiante'],
                      'periodo'=>$data['periodo'],
                      'nombre_sede'=>$data['nombre_sede'],
                      'nombre_programa'=>$data['nombre_programa'],
                      'nombre_horario'=>$data['nombre_horario'],
                      'dia_horario'=>$data['dia_horario'],
                      'estado_registro'=>$data['estado_registro'],
                      'periodo'=>$data['periodo'],
                      'fecha_inscripcion'=>$data['fecha_inscripcion'],
                      'id_inscripcion'=>$data['id_inscripcion']));
                      
           }
          if(count($lista) != 0){
             $json = json_encode(array("success"=>true, 'lista'=>$lista));
         
           }else{
              $json = json_encode(array("success"=>false, 'mensaje'=>"No se encontraron registros"));
           }
   break;



 }
echo $json;
?>