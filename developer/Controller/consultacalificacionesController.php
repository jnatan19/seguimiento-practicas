<?php
session_start();
date_default_timezone_set("America/Bogota");
header('content-type: application/json; charset=utf-8');
require('../Models/Consultacalificaciones.php');

$con = new Consultacalificaciones();
if(isset($_GET['case'])){  $case = $_GET['case'];  }



//variables de uso para la carga academica de docente


 
 
//case    
switch($case){


case'InfoEstudiante':
      
  if(isset($_POST['Sidinscripcion'])){     $Sidinscripcion         =$_POST['Sidinscripcion'];}
  if(isset($_POST['Eprograma'])){            $programa                 =$_POST['Eprograma'];}

  $res=$con->InfoEstudiante($Sidinscripcion);
 
     if($res!=''){
         $identidad         = $res['identificacion'];
         $nombres           = $res['nombre_estudiante'];
         $apellido          = $res['apellido_estudiante'];
        $convenio          = $res['descripcion_convenio'];
         $fecha_inscripcion = $res['fecha_inscripcion'];
         $foto              = $res['foto_estudiante'];
         $email             = $res['email_estudiante'];
                             
        $json = json_encode(array("success"=>true,
                          "identidad" =>"$identidad",
                          "nombres" =>"$nombres",
                          "apellido"=>"$apellido",
                          "convenio"=>"$convenio",
                          "email"=>"$email",
                          "fecha_inscripcion"=>"$fecha_inscripcion",
                          "foto"=>"$foto"));
   
  }
break;

case'InfoInscripcion':
  if(isset($_POST['SesionEstudiante'])){     $SesionEstudiante         =$_POST['SesionEstudiante'];}
  $res=$con->InfoInscripcion($SesionEstudiante);

 if($res!=''){
     $identidad         = $res['identificacion'];
     $nombres           = $res['nombre_estudiante'];
     $apellido          = $res['apellido_estudiante'];
     $programa          = $res['nombre_programa'];
     $convenio          = $res['descripcion_convenio'];
     $fecha_inscripcion = $res['fecha_inscripcion'];
     $foto              = $res['foto_estudiante'];
     $email             = $res['email_estudiante'];
                          
    $json = json_encode(array("success"=>true,
                      "identidad" =>"$identidad",
                      "nombres" =>"$nombres",
                      "apellido"=>"$apellido",
                      "programa"=>"$programa",
                      "convenio"=>"$convenio",
                      "email"=>"$email",
                      "fecha_inscripcion"=>"$fecha_inscripcion",
                      "foto"=>"$foto"));

}
break;

case'InfoMatricula':      
  if(isset($_POST['SesionIdentidad'])){     $SesionIdentidad         =$_POST['SesionIdentidad'];}
  if(isset($_POST['Eprograma'])){           $programa         =$_POST['Eprograma'];}
      $res=$con->InfoMatricula($SesionIdentidad, $programa);
 
     if($res!=''){
         $curso             = $res['codigo_curso'];
         $sede              = $res['nombre_sede'];
         $horario           = $res['nombre_horario'];
         $dia               = $res['dia_horario'];
         $periodo           = $res['periodo'];
         $fmatricula        = $res['fecha_creacion'];
         $idsede            = $res['id_sede_inscripcionfk'];
         $id_inscripcion    =$res['id_inscripcion'];
                              
        $json = json_encode(array("success"=>true,
                          "curso" =>"$curso",
                          "sede" =>"$sede",
                          "horario"=>"$horario",
                          "dia"=>"$dia",
                          "periodo"=>"$periodo",
                          "idsede"=>"$idsede",
                          'id_inscripcion'=>$id_inscripcion,
                          "fmatricula"=>"$fmatricula"));
   
  }

break;


case'InfoCalificaciones':      
  if(isset($_POST['Sidinscripcion'])){     $Sidinscripcion         =$_POST['Sidinscripcion'];}
  if(isset($_POST['Eprograma'])){          $programa                 =$_POST['Eprograma'];}
   $resultado=$con->InfoCalificaciones($Sidinscripcion, $programa);
   $listado = array();

     foreach($resultado as $data){          
            
            array_push($listado,
  
                   array('codigo_curso'=>$data['codigo_curso'],
                         'periodo'=>$data['periodo'],
                         'nombre_modulo'=>$data['nombre_modulo'],
                         'nombre_docente'=>$data['nombre_docente'],
                         'apellido_docente'=>$data['apellido_docente'],
                         'desempeno'=>$data['desempeno'],
                         'conocimiento'=>$data['conocimiento'],
                         'producto'=>$data['producto'],
                         'definitiva'=>$data['definitiva'] ));
            }


     if(count($listado) != 0){

              $json = json_encode(array("success"=>true, 'listado'=>$listado));
          
            }else{

               $json = json_encode(array("success"=>false, 'mensaje'=>"No se encontró carga académica"));
            }

       $json = json_encode(array("success"=>true, 'listado'=>$listado));
     break;


//cargar el programa de inscripcion en caso que el estudiante este cursozando dos programas academicos
case 'SelectProgramaInscripcion':
  if(isset($_GET['SesionIdentidad'])){   $SesionIdentidad  =$_GET['SesionIdentidad'];}
  $res=$con->SelectProgramaInscripcion($SesionIdentidad);
  $json = json_encode($res);
break;

//case para cargar el plan de estudio

case 'Myplanestudio':
  if(isset($_POST['Eprograma'])){            $programa                 =$_POST['Eprograma'];}
  if(isset($_POST['Sidsede'])){              $sede                    =$_POST['Sidsede'];}
  
  $est=$con->Myplanestudio($programa, $sede);     
   $lista = array();
        foreach($est as $data){
        array_push($lista,
              array('id_pensum'=>$data['id_pensum'],
                    'id_pensum_modulofk'=>$data['id_pensum_modulofk'],
                    'tipo_modulo'=>$data['tipo_modulo'],
                    'nombre_modulo'=> $data['nombre_modulo'],
                    'int_horas_pensum'=> $data['int_horas_pensum']));
        }
       if(count($lista) != 0){
          $json = json_encode(array("success"=>true, 'lista'=>$lista));
      
        }else{
           $json = json_encode(array("success"=>false, 'mensaje'=>"No se encontró plan de estudio"));
        }
break;


case'InfoPrograma':      
  if(isset($_GET['Infoprograma'])){        $programa=$_GET['Infoprograma'];}
  if(isset($_GET['Infosede'])){            $sede=$_GET['Infosede'];}
  
  $res=$con->InfoPrograma($programa, $sede);

 if($res!=''){
     $cantidad_practica    = $res['cantidad_practica'];
     $cantidad_seminario   = $res['cantidad_seminario'];
     $realiza_practica     = $res['realiza_practica'];
     $realiza_diplomado    = $res['realiza_diplomado'];
     $numero_meses         = $res['numero_meses'];
     $cantidad_diplomado   = $res['cantidad_diplomado'];
        
                          
    $json = json_encode(array("success"=>true,
                      "cantidad_practica" =>"$cantidad_practica",
                      "cantidad_seminario" =>"$cantidad_seminario",
                      "realiza_practica"=>"$realiza_practica",
                      "numero_meses"=>"$numero_meses",
                      "realiza_diplomado"=>"$realiza_diplomado",
                      "cantidad_diplomado"=>"$cantidad_diplomado"));
     }
    break;
}
echo $json;

?>
