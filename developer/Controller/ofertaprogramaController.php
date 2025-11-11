<?php
session_start();
date_default_timezone_set("America/Bogota");
header('content-type: application/json; charset=utf-8');
require('../Models/OfertaPrograma.php');


$oferta = new OfertaPrograma();
if(isset($_GET['case'])){  $case = $_GET['case'];  }

//variables editar estado horario
if(isset($_POST['codUsuario'])){ $codigo = $_POST['codUsuario'];  }
if(isset($_POST['estado'])){$estado = $_POST['estado'];}

//fin variables editar horario

//variables para el registro de programacion de horarios
 if(isset($_POST['desde'])){      $desde       =$_POST['desde'];}
 if(isset($_POST['hasta'])){      $hasta       =$_POST['hasta'];}
 if(isset($_POST['periodo'])){    $periodo     =$_POST['periodo'];}
 if(isset($_POST['sede'])){       $sede        =$_POST['sede'];} 
 if(isset($_POST['programa'])){   $programa    =$_POST['programa'];}
 if(isset($_POST['horario'])){    $horario     =$_POST['horario'];}   
 if(isset($_POST['curso'])){      $curso       =$_POST['curso'];}  

 //variables para clonar la oferta academica
 if(isset($_POST['Cdesde'])){      $Cdesde       =$_POST['Cdesde'];}
 if(isset($_POST['Chasta'])){      $Chasta       =$_POST['Chasta'];}
 if(isset($_POST['Cperiodo'])){    $Cperiodo     =$_POST['Cperiodo'];}
 if(isset($_POST['Csede'])){       $Csede        =$_POST['Csede'];} 
 if(isset($_POST['Cprograma'])){   $Cprograma    =$_POST['Cprograma'];}
 if(isset($_POST['Chorario'])){    $Chorario     =$_POST['Chorario'];}   
 if(isset($_POST['Ccurso'])){      $Ccurso       =$_POST['Ccurso'];}  


 
$createtable = array( 'data'=>array());
  
switch($case){


// case editar estado de la oferta
  case'EditarEstadoOferta':
      $query = $oferta->EditarEstadoOferta($codigo, $estado);
        if($query){
            $response = json_encode(array("success"=>true));
        }else{
            $response = json_encode(array("success" => false,"mensaje" => "No se ha podido actualizar la información. Por favor intentelo de nuevo"));
        }
  break;
//fin estado de la oferta

//lista todas las ofertas deshabilitadas
/* case'ListarOfertaDes':
       $table = $oferta->ListarOfertaDes();
       $j=1;
       foreach($table as $datarow => $info){
         if($info['estado_oferta']=='on'){
              $estado = 'Habilitado';
            }else if($info['estado_oferta']=='off'){
                $estado = 'Deshabilitado';
            }else{
                $estado = 'Error';
            }
           
           // modal eliminar registros/
            $delete = '<div class="btn btn-sm btn-danger fa fa-trash-o"  data-toggle="modal" data-target="" 
            onClick="ModalEstadoOferta('.$info["id_oferta"].',\'on\')"></div>';


            ///modal recuperar registro///
           $restore = '<div class="btn btn-sm btn-success glyphicon glyphicon-check" data-toggle="modal" data-target=""
             onClick="ModalEstadoOferta('.$info["id_oferta"].', \'on\')"></div>';
           if($info["estado_oferta"] == 'on'){
                 $opcion = $delete;
              }else{
                $opcion = $restore;
            }
            array_push($createtable['data'], array($j, $info['desde'],
                                                   $info['hasta'],
                                                   $info['codigo_curso'].' '.'<span class="label label-default">'.$info['periodo'].'</span>',
                                                   $info['nombre_programa'].' '.'<span class="label label-default">'.$info['codigo_programa'].'</span>',
                                                   $info['nombre_sede'].'/'.$info['nombre_horario'].'/'.$info['dia_horario'],
                                                   $estado,
                                                   $opcion));
       $j++;
       }
       $response = json_encode($createtable);
    break;*/
//fin caso listas oferta

//lista de curso por ofertar
case 'CargarCursosPorOfertar':
        $cursos=$oferta->CargarCursosPorOfertar();     
        $lista = array();
        foreach($cursos as $data){
            array_push($lista,
                  array('id_curso'=>$data['id_curso'],
                        'codigo_curso_cargafk'=>$data['id_curso_cargafk'],
                        'codigo_curso'=> strtoupper($data['codigo_curso']),
                        'periodo'=> $data['periodo'],
                        'nombre_sede'=>$data['nombre_sede'],
                        'nombre_programa'=>$data['nombre_programa'],
                        'codigo_programa'=>$data['codigo_programa'],
                        'nombre_horario'=>$data['nombre_horario'],
                        'dia_horario'=>$data['dia_horario'],
                        'link_whatsaap_curso'=>$data['link_whatsaap_curso']));
            }
           if(count($lista) != 0){
              $response = json_encode(array("success"=>true, 'lista'=>$lista));
          
            }else{
               $response = json_encode(array("success"=>false, 'mensaje'=>"No se encontraron cursos por ofertar"));
            }

break;
//lista de curso ofertados


//case registrar oferta
  case'GuardarOferta': 
     $validar=$oferta->ValidarProgramacion($periodo, $sede, $programa, $horario, $curso);
     if ($validar==''){
           $query=$oferta->GuardarOferta($desde,$hasta,$periodo,$sede,$programa,$horario,$curso);           
            if($query!=''){
               $response = json_encode(array("success"=>true,"mensaje"=>"Programación registrada"));
             }else{
                $response = json_encode(array("success"=>false, "mensaje" => "No se pudo registrar la información. Intentelo de nuevo"));
            }
         }else{
   $response = json_encode(array("success"=>false, "mensaje"=>"Sr(a)".' '.$_SESSION['nombres'].' '."la oferta que intenta crear ya se encuentra registrada en la base de dato con los parámetros seleccionado, verifique por favor los valores de entrada."));
    }
   break;
//fin caso

  case'ClonarOferta': 
     $validar=$oferta->ValidarProgramacion($Cperiodo, $Csede, $Cprograma, $Chorario, $Ccurso);
     if ($validar==''){
           $query=$oferta->GuardarOferta($Cdesde,$Chasta,$Cperiodo,$Csede,$Cprograma,$Chorario,$Ccurso);           
            if($query!=''){
               $response = json_encode(array("success"=>true,"mensaje"=>"Clonación registrada"));
             }else{
                $response = json_encode(array("success"=>false, "mensaje" => "No se pudo registrar la información. Intentelo de nuevo"));
            }
         }else{
   $response = json_encode(array("success"=>false, "mensaje"=>"Sr(a)".' '.$_SESSION['nombres'].' '."la oferta que intenta Clonar ya se encuentra registrada en la base de dato con los parámetros seleccionado, verifique por favor los valores de entrada."));
    }
   break;
//fin caso


case 'CargarPeriodoClonar':
    $periodos=$_GET['periodos'];
    $curso = $oferta->CargarPeriodoClonar($periodos);
    $response= json_encode($curso);
break;


case 'CargarPeriodoClonarMasivo':
  $periodos=$_GET['periodosclonar'];
  $curso = $oferta->CargarPeriodoClonarMasivo($periodos);
  $response= json_encode($curso);
break;



case 'CargarPeriodo':
    $periodos = $_GET['periodos'];
    $curso    = $oferta->CargarPeriodo($periodos);
    $response = json_encode($curso);
break;

case 'CargarFiltroPeriodo':
  $periodo    = $oferta->CargarFiltroPeriodo();
  $response = json_encode($periodo);
break;

//cargar los programas academicos segun las sede para la programcion de la oferta academica
case 'CargarProgramasCurso':
    $periodo=$_GET['periodos'];
    $sede=$_GET['sedes'];    
    
    $programas = $oferta->CargarProgramasCurso($periodo,$sede);
    $response = json_encode($programas);
break;

//cargar los horarios de los periodos, sedes y programas academicos seleccionados par la oferta 
case 'CargarHorariosCurso':
        $periodo    = $_GET['periodos'];
        $sede       = $_GET['sedes'];   
        $programa   = $_GET['programas'];   
     
        $horario = $oferta->CargarHorariosCurso($periodo,$sede,$programa);
        $response = json_encode($horario);
    
    break;

// cargar los cursos segun el periodo, las sedes, programa y horario seleccionado
case 'CargarCursos':
        $periodo    = $_GET['periodos'];
        $sede       = $_GET['sedes'];   
        $programa   = $_GET['programas']; 
        $horario   = $_GET['horarios'];     
     
        $cursos = $oferta->CargarCursos($periodo, $sede, $programa, $horario);
        $response = json_encode($cursos);
    
    break;


    
//listar todas las ofertas deshabilitada
case'ListarOfertaDes':
  $table = $oferta->ListarOfertaDes();
  $lista = array();
     foreach($table as $data){
          array_push($lista,
               array('id_oferta'=>$data['id_oferta'],
                      'desde'=>$data['desde'],
                      'hasta'=>$data['hasta'],
                      'periodo'=>$data['periodo'],
                      'periodo_ofertafk'=>$data['periodo_ofertafk'],
                      'nombre_sede'=>$data['nombre_sede'],
                      'sede_ofertafk'=>$data['sede_ofertafk'],
                      'nombre_programa'=>$data['nombre_programa'],
                      'codigo_programa'=>$data['codigo_programa'],
                      'programa_ofertafk'=>$data['programa_ofertafk'],
                      'codigo_curso'=>$data['codigo_curso'],
                      'curso_ofertafk'=>$data['curso_ofertafk'],
                      'nombre_horario'=>$data['nombre_horario'],
                      'dia_horario'=>$data['dia_horario'],
                      'horario_ofertafk'=>$data['horario_ofertafk'],
                      'estado_oferta'=>$data['estado_oferta'],
                      'fecha_registro'=>$data['fecha_registro'],
                      'creadopor'=>$data['fecha_registro']
                    ));
          }
        if(count($lista) != 0){
           $response = json_encode(array("success"=>true, 'lista'=>$lista));          
            }else{
               $response = json_encode(array("success"=>false, 'mensaje'=>"!Sin registros¡"));
            }
break;



//listar todas las ofertas
case'ListarOferta':
  $table = $oferta->ListarOferta();
  $lista = array();
     foreach($table as $data){
          array_push($lista,
               array('id_oferta'=>$data['id_oferta'],
                      'desde'=>$data['desde'],
                      'hasta'=>$data['hasta'],
                      'periodo'=>$data['periodo'],
                      'periodo_ofertafk'=>$data['periodo_ofertafk'],
                      'nombre_sede'=>$data['nombre_sede'],
                      'sede_ofertafk'=>$data['sede_ofertafk'],
                      'nombre_programa'=>$data['nombre_programa'],
                      'codigo_programa'=>$data['codigo_programa'],
                      'programa_ofertafk'=>$data['programa_ofertafk'],
                      'codigo_curso'=>$data['codigo_curso'],
                      'curso_ofertafk'=>$data['curso_ofertafk'],
                      'nombre_horario'=>$data['nombre_horario'],
                      'dia_horario'=>$data['dia_horario'],
                      'horario_ofertafk'=>$data['horario_ofertafk'],
                      'estado_oferta'=>$data['estado_oferta'],
                      'fecha_registro'=>$data['fecha_registro'],
                      'creadopor'=>$data['fecha_registro']
                    ));
          }
        if(count($lista) != 0){
           $response = json_encode(array("success"=>true, 'lista'=>$lista));          
            }else{
               $response = json_encode(array("success"=>false, 'mensaje'=>"!Sin registros¡"));
            }
break;

//listar ofertas por periodos
case'ListarOfertaPorPeriodos':
  if(isset($_POST['filtroperiodo'])){    $periodo     =$_POST['filtroperiodo'];}

  $table = $oferta->ListarOfertaPorPeriodos($periodo);
  $lista = array();
     foreach($table as $data){
          array_push($lista,
               array('id_oferta'=>$data['id_oferta'],
                      'desde'=>$data['desde'],
                      'hasta'=>$data['hasta'],
                      'periodo'=>$data['periodo'],
                      'periodo_ofertafk'=>$data['periodo_ofertafk'],
                      'nombre_sede'=>$data['nombre_sede'],
                      'sede_ofertafk'=>$data['sede_ofertafk'],
                      'nombre_programa'=>$data['nombre_programa'],
                      'codigo_programa'=>$data['codigo_programa'],
                      'programa_ofertafk'=>$data['programa_ofertafk'],
                      'codigo_curso'=>$data['codigo_curso'],
                      'curso_ofertafk'=>$data['curso_ofertafk'],
                      'nombre_horario'=>$data['nombre_horario'],
                      'dia_horario'=>$data['dia_horario'],
                      'horario_ofertafk'=>$data['horario_ofertafk'],
                      'estado_oferta'=>$data['estado_oferta'],
                      'fecha_registro'=>$data['fecha_registro'],
                      'creadopor'=>$data['fecha_registro']
                    ));
          }
 
        if(count($lista) != 0){
           $response = json_encode(array("success"=>true, 'lista'=>$lista));          
            }else{
               $response = json_encode(array("success"=>false, 'mensaje'=>"!Sin registros¡"));
            }
break;

//listar ofertas por periodos para clonacion masivo
case'ListarOfertaPorPeriodosClonacionMasivo':
  if(isset($_POST['filtroperiodoclonacion'])){    $periodo     =$_POST['filtroperiodoclonacion'];}

  $table = $oferta->ListarOfertaPorPeriodos($periodo);
  $lista = array();
     foreach($table as $data){
          array_push($lista,
               array('id_oferta'=>$data['id_oferta'],
                      'desde'=>$data['desde'],
                      'hasta'=>$data['hasta'],
                      'periodo'=>$data['periodo'],
                      'periodo_ofertafk'=>$data['periodo_ofertafk'],
                      'nombre_sede'=>$data['nombre_sede'],
                      'sede_ofertafk'=>$data['sede_ofertafk'],
                      'nombre_programa'=>$data['nombre_programa'],
                      'codigo_programa'=>$data['codigo_programa'],
                      'programa_ofertafk'=>$data['programa_ofertafk'],
                      'codigo_curso'=>$data['codigo_curso'],
                      'curso_ofertafk'=>$data['curso_ofertafk'],
                      'nombre_horario'=>$data['nombre_horario'],
                      'dia_horario'=>$data['dia_horario'],
                      'horario_ofertafk'=>$data['horario_ofertafk'],
                      'estado_oferta'=>$data['estado_oferta'],
                      'fecha_registro'=>$data['fecha_registro'],
                      'creadopor'=>$data['fecha_registro']
                    ));
          }
 
        if(count($lista) != 0){
           $response = json_encode(array("success"=>true, 'lista'=>$lista));          
            }else{
               $response = json_encode(array("success"=>false, 'mensaje'=>"!Sin registros¡"));
            }
break;


case 'ClonarOfertaMasiva':
  
  $filas = json_decode($_POST['valores'], true);
  $cont1=0; $cont2=0;
  foreach ($filas as $fila) {
      $Cperiodo      = $fila['periodo'];
      $Cdesde        = $fila['desde'];
      $Chasta        = $fila['hasta'];
      $Ccurso        = $fila['curso'];
      $Csede         = $fila['sede'];
      $Cprograma     = $fila['programa'];
      $Chorario      = $fila['horario'];
       
      $validar=$oferta->validarGuardarClonarOferta($Ccurso, $Cperiodo);
      if ($validar!=''){
        $query=$oferta->ClonarOferta($Cdesde,$Chasta,$Cperiodo,$Csede,$Cprograma,$Chorario,$Ccurso);    
        $cont1++;
        if($query!=''){
         $response = json_encode(array("success"=>true, "mensaje"=>"Se clonarón  de manera exitosa ".$cont1."ofertas de programas"));          
        }else{
         $response = json_encode(array("success"=>false, "mensaje"=>"No fue posible realizar la clonación"));
       }
      }else{
        $response = json_encode(array("success"=>false, "mensaje"=>"Se clonarón  de manera exitosa ".$cont1."ofertas de programas no se clonaron ".$cont2."ya estaban creadas"));          
      }
    }
  break;
 // case para validar el periodo de la oferta a clonar

case 'Validarclonaroferta':

  if(isset($_POST['periodoclonacion'])){  $periodo=$_POST['periodoclonacion'];}
  $validar = $oferta->Validarclonaroferta($periodo);

  if ($validar!=''){
    $response = json_encode(array("success"=>true, "mensaje"=>"El périodo seleccionado presenta todas las ofertas creadas")); 

  }

break;

//lista de oferta por cursos
case'ListarOfertaPorCursos':
  if(isset($_POST['Ccurso'])){    $curso     =$_POST['Ccurso'];}

  $table = $oferta->ListarOfertaPorCursos($curso);
  $lista = array();
     foreach($table as $data){
          array_push($lista,
               array('id_oferta'=>$data['id_oferta'],
                      'desde'=>$data['desde'],
                      'hasta'=>$data['hasta'],
                      'periodo'=>$data['periodo'],
                      'periodo_ofertafk'=>$data['periodo_ofertafk'],
                      'nombre_sede'=>$data['nombre_sede'],
                      'sede_ofertafk'=>$data['sede_ofertafk'],
                      'nombre_programa'=>$data['nombre_programa'],
                      'codigo_programa'=>$data['codigo_programa'],
                      'programa_ofertafk'=>$data['programa_ofertafk'],
                      'codigo_curso'=>$data['codigo_curso'],
                      'curso_ofertafk'=>$data['curso_ofertafk'],
                      'nombre_horario'=>$data['nombre_horario'],
                      'dia_horario'=>$data['dia_horario'],
                      'horario_ofertafk'=>$data['horario_ofertafk'],
                      'estado_oferta'=>$data['estado_oferta'],
                      'fecha_registro'=>$data['fecha_registro'],
                      'creadopor'=>$data['fecha_registro']
                    ));
          }
        if(count($lista) != 0){
           $response = json_encode(array("success"=>true, 'lista'=>$lista));          
            }else{
               $response = json_encode(array("success"=>false, 'mensaje'=>"!Sin registros¡"));
            }
break;

//funcion para la lista el comportamiento de las matriculas por periodo academicos
case 'MatriculasAgrupadaSedePeriodo':
  if(isset($_POST['filtroperiodocomportamiento'])){ $periodo =$_POST['filtroperiodocomportamiento']; }
  
  $table =$oferta->MatriculasAgrupadaSedePeriodo($periodo);
  $lista = array();
       foreach($table as $data){
       array_push($lista,
             array('codigo_curso'=>$data['codigo_curso'],
                   'periodo'=>$data['periodo'],
                   'nombre_programa'=>$data['nombre_programa'],
                   'nombre_sede'=>$data['nombre_sede'],
                   'nombre_horario'=>$data['nombre_horario'],
                   'dia_horario'=>$data['dia_horario'], 
                   'valor_registro'=>$data['valor_registro'], 
                   'estado_registro'=>$data['estado_registro'], 
                   'total'=>$data['total']));
       }
      if(count($lista) != 0){
         $response = json_encode(array("success"=>true, 'lista'=>$lista));
     
       }else{
          $response = json_encode(array("success"=>false, 'mensaje'=>"No se encontraron matriculas"));
       }
break;



}
echo $response;
?>