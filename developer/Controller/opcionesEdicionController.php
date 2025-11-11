<?php
session_start();
date_default_timezone_set("America/Bogota");
header('content-type: application/json; charset=utf-8');
require('../Models/OpcionesEdicion.php');

$op =  new OpcionesEdicion();
if(isset($_GET['case'])){  $case = $_GET['case'];  }

switch($case){

//case para los estudiantes matriculados para la cambio de programa
case 'ConsultaEstudianteMatriculado':  
   if(isset($_POST['txtidentidad'])){  $identidad=trim($_POST['txtidentidad']);}
  
    $resulado=$op->ConsultaEstudianteMatriculado($identidad);    
    $lista = array();
    foreach($resulado as $data){
      array_push($lista,
            array('id_inscripcion'=>$data['id_inscripcion'],
                 'identificacion'=>$data['identificacion'],
                 'nombre_estudiante'=>$data['nombre_estudiante'],
                 'apellido_estudiante'=>$data['apellido_estudiante'],
                 'email_estudiante'=>$data['email_estudiante'],      
                 'celular_estudiante'=>$data['celular_estudiante'], 
                 'id_periodo_inscripcionfk'=>$data['id_periodo_inscripcionfk'],      
                 'periodo'=>$data['periodo'],
                 'id_sede_inscripcionfk'=>$data['id_sede_inscripcionfk'],
                 'nombre_sede'=>$data['nombre_sede'],
                 'id_programa_inscripcionfk'=>$data['id_programa_inscripcionfk'],
                 'nombre_programa'=>$data['nombre_programa'],
                 'id_horario_inscripcionfk'=>$data['id_horario_inscripcionfk'],
                 'nombre_horario'=>$data['nombre_horario'],
                 'dia_horario'=>$data['dia_horario'],    
                 'valor_registro'=>$data['valor_registro'],     
                 'estado_registro'=>$data['estado_registro'],         
                 'fecha_inscripcion'=>$data['fecha_inscripcion'],
                 'foto_estudiante'=>$data['foto_estudiante'],
                ));
      }
     if(count($lista) != 0){
        $json = json_encode(array("success"=>true, 'lista'=>$lista));
    
      }else{
         $json = json_encode(array("success"=>false, 'mensaje'=>"No se encontraron resultados, verifique el número de identidad si es correcto"));
      }
break;


//case para la carga de estudiantes para el cambio de periodo de inicio
case 'ConsultaEstudianteInscritos':  
   if(isset($_POST['Pidentidad'])){  $identidad=trim($_POST['Pidentidad']);}
  
    $resulado=$op->ConsultaEstudianteInscritos($identidad);    
    $lista = array();
    foreach($resulado as $data){
      array_push($lista,
            array('id_inscripcion'=>$data['id_inscripcion'],
                 'identificacion'=>$data['identificacion'],
                 'nombre_estudiante'=>$data['nombre_estudiante'],
                 'apellido_estudiante'=>$data['apellido_estudiante'],
                 'email_estudiante'=>$data['email_estudiante'],      
                 'celular_estudiante'=>$data['celular_estudiante'], 
                 'id_periodo_inscripcionfk'=>$data['id_periodo_inscripcionfk'],      
                 'periodo'=>$data['periodo'],
                 'id_sede_inscripcionfk'=>$data['id_sede_inscripcionfk'],
                 'nombre_sede'=>$data['nombre_sede'],
                 'id_programa_inscripcionfk'=>$data['id_programa_inscripcionfk'],
                 'nombre_programa'=>$data['nombre_programa'],
                 'id_horario_inscripcionfk'=>$data['id_horario_inscripcionfk'],
                 'nombre_horario'=>$data['nombre_horario'],
                 'dia_horario'=>$data['dia_horario'],    
                 'valor_registro'=>$data['valor_registro'],     
                 'estado_registro'=>$data['estado_registro'],         
                 'fecha_inscripcion'=>$data['fecha_inscripcion'],
                 'foto_estudiante'=>$data['foto_estudiante'],
                ));
      }
     if(count($lista) != 0){
        $json = json_encode(array("success"=>true, 'lista'=>$lista));
    
      }else{
         $json = json_encode(array("success"=>false, 'mensaje'=>"No se encontraron resultados, verifique el número de identidad si es correcto"));
      }
break;




 //case para eliminar inscripciones de estudiantes
 case 'GuardarCambioPrograma':  
   if(isset($_POST['txtPidinscripcion'])){ $txtidinscripcion=$_POST['txtPidinscripcion'];}
   if(isset($_POST['txtcmbsede'])){ $txtcmbsede=$_POST['txtcmbsede'];}
   if(isset($_POST['txtcmbprograma'])){ $txtcmbprograma=$_POST['txtcmbprograma'];}
   if(isset($_POST['txtcmbhorario'])){ $txtcmbhorario=$_POST['txtcmbhorario'];}
   if(isset($_POST['txtcmbcurso'])){ $txtcmbcurso=$_POST['txtcmbcurso'];}

    $resultado=$op->GuardarCambioPrograma($txtidinscripcion, $txtcmbsede, $txtcmbprograma, $txtcmbhorario);   

    if ($resultado!=''){
       $json = json_encode(array("success"=>true, 'mensaje'=>"¡Ok, Programa actualizado!"));

       $res=$op->UpdateMatriculaCurso($txtidinscripcion, $txtcmbcurso);        
     
   
          
      }else{
          $json = json_encode(array("success"=>false, 'mensaje'=>"No fué porsible actualizar"));
     }
 break;


 //funcion para el cambio de programa inscrito
 case 'GuardarCambioProgramaInscrito':  
   if(isset($_POST['idinscripcion'])){ $txtidinscripcion=$_POST['idinscripcion'];}
   if(isset($_POST['txtcmbsedeinscrito'])){ $txtcmbsede=$_POST['txtcmbsedeinscrito'];}
   if(isset($_POST['txtcmbprogramainscrito'])){ $txtcmbprograma=$_POST['txtcmbprogramainscrito'];}
   if(isset($_POST['txtcmbhorarioinscrito'])){ $txtcmbhorario=$_POST['txtcmbhorarioinscrito'];}
   

    $resultado=$op->GuardarCambioPrograma($txtidinscripcion, $txtcmbsede, $txtcmbprograma, $txtcmbhorario);   

    if ($resultado!=''){
       $json = json_encode(array("success"=>true, 'mensaje'=>"¡Ok, Programa actualizado!"));
       }else{
          $json = json_encode(array("success"=>false, 'mensaje'=>"No fué porsible actualizar"));
     }
 break;



 //cargar cursos incripciones en programas academicos
case 'CargarCursosCambioPrograma':
   if(isset($_GET['sedes'])){       $sedes = $_GET['sedes'];}
   if(isset($_GET['periodos'])){    $periodos = $_GET['periodos'];}
   if(isset($_GET['programas'])){   $programas = $_GET['programas'];}
   if(isset($_GET['horarios'])){    $horarios = $_GET['horarios'];}
   $cursos=$op->CargarCursosCambioPrograma($periodos,$sedes,$programas,$horarios);
   $json=json_encode($cursos);
break;
//fin caso


//case para la busqueda del curso matriculado
case 'BuscarCursoMatriculado':
   if(isset($_POST['txtPidinscripcion'])){ $txtidinscripcion=$_POST['txtPidinscripcion'];}
   $cursos=$op->BuscarCursoMatriculado($txtidinscripcion);
   if ($cursos!=''){
      $json = json_encode(array("success"=>true, 'codigo_curso'=>$cursos['codigo_curso']));
     }else{
         $json = json_encode(array("success"=>false, 'codigo_curso'=>"Por asignar"));
    }
break;


// case para la carga de periodos para el camabio de periodo de inicio de inscripcion 
case 'CargarCambioPeriodo':
   if(isset($_GET['sede'])){       $sede = $_GET['sede'];}
   if(isset($_GET['periodo'])){    $periodo = $_GET['periodo'];}
   if(isset($_GET['programa'])){   $programa = $_GET['programa'];}
   if(isset($_GET['horario'])){    $horario = $_GET['horario'];}
   $resulado=$op->CargarCambioPeriodo($sede, $periodo, $programa, $horario);
   $json=json_encode($resulado);
break;


//funcion para actualizar el periodo de inicio en la inscripcion del estudiante

 case 'UpdatePeriodoInicio':  
   if(isset($_POST['Peidinscripcion'])){   $idinscripcion=$_POST['Peidinscripcion'];}
   if(isset($_POST['txtcmbpeperiodo'])){ $periodo=$_POST['txtcmbpeperiodo'];}

    $resultado=$op->UpdatePeriodoInicio($idinscripcion, $periodo);   

    if ($resultado!=''){
       $json = json_encode(array("success"=>true, 'mensaje'=>"¡OK Périodo de inicio actualizado!"));
       }else{
          $json = json_encode(array("success"=>false, 'mensaje'=>"No fué posible actulizar el périodo"));
     }
 break;

 }
echo $json;
?>