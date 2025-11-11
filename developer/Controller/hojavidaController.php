<?php
session_start();
date_default_timezone_set("America/Bogota");
header('content-type: application/json; charset=utf-8');
require('../Models/Hojavida.php');

$hoja = new Hojavida();
if(isset($_GET['case'])){  $case = $_GET['case'];  }

//variables de uso para la carga academica de docente

//case    
switch($case){


case'InfoHojavida':
  if(isset($_POST['SesionEstudiante'])){     $SesionEstudiante         =$_POST['SesionEstudiante'];}
  $res=$hoja->InfoHojavida($SesionEstudiante);

 if($res!=''){
     $identidad         = $res['identificacion'];
     $nombres           = $res['nombre_estudiante'];
     $apellido          = $res['apellido_estudiante'];
     $programa          = $res['nombre_programa'];
     $convenio          = $res['descripcion_convenio'];
     $fecha_inscripcion = $res['fecha_inscripcion'];
     $foto              = $res['foto_estudiante'];
     $email             = $res['email_estudiante'];
     $barrio            = $res['barrio_estudiante'];
     $ciudad            = $res['ciudad_estudiante'];
     $telefono          = $res['telefono_estudiante'];
     $celular           = $res['celular_estudiante'];
     $fecha_nacimiento  = $res['fecha_nacimiento'];
     $direccion         = $res['direccion_estudiante'];
     $perfil            = $res['perfil_ocupacional'];
     $estado_civil      = $res['estado_civil'];
     $lugar_nacimiento  = $res['lugar_nacimiento'];
                          
                          
    $json = json_encode(array("success"=>true,
                      "identidad" =>"$identidad",
                      "nombres" =>"$nombres",
                      "apellido"=>"$apellido",
                      "programa"=>"$programa",
                      "convenio"=>"$convenio",
                      "barrio"=>"$barrio",
                      "ciudad"=>"$ciudad",
                      "fecha_nacimiento"=>"$fecha_nacimiento",
                      "estado_civil"=>"$estado_civil",
                      "email"=>"$email",
                      "direccion"=>"$direccion",
                      "telefono"=>"$telefono",
                      "celular"=>"$celular",
                      "perfil"=>"$perfil",
                      "fecha_inscripcion"=>"$fecha_inscripcion",
                      "lugar_nacimiento"=>"$lugar_nacimiento",
                      "foto"=>"$foto"));

}
break;

case'CargarHerramienta':

    $resultado=$hoja->CargarHerramienta();
    $json=json_encode($resultado);

break;

//hallar id de la hoja de vida
case 'HallarHoja':

    $resultado=$hoja->HallarHoja($SesionEstudiante);

    if($resultado!=''){
        
        
        $idhoja=$resultado['id_hojavida'];

        $json = json_encode(array("success"=>true,"idhoja"=>$idhoja));

    }else{

        $json = json_encode(array("success"=>false,"idhoja"=>''));  }
break;    




case 'GuardarInfoAcademica':
    if(isset($_POST['SesionEstudiante'])){   $SesionEstudiante=$_POST['SesionEstudiante'];}
    if(isset($_POST['Hnivel'])){             $hvnivel=$_POST['Hnivel'];}
    if(isset($_POST['Hinstitucion'])){       $hvinstitucion=$_POST['Hinstitucion'];}
    if(isset($_POST['Htitulo'])){            $hvtitulo=$_POST['Htitulo'];}
    if(isset($_POST['Hciudad'])){            $hvciudad=$_POST['Hciudad'];}
    if(isset($_POST['Hanio'])){              $hvanio=$_POST['Hanio'];}

    $buscar = $hoja->HallarHoja($SesionEstudiante);

     if ($buscar!=''){
     
        $idhoja=$buscar['id_hojavida'];

        $resultado=$hoja->GuardarInfoAcademica($hvnivel, $hvinstitucion, $hvtitulo, $hvciudad,$hvanio,$idhoja);

        if($resultado){
    
            $json = json_encode(array("success"=>true,"mensaje"=>"Informaiòn acadèmica almacenada"));
    
        }else{
    
            $json = json_encode(array("success" => false,"mensaje" => "No se ha podido actualizar la información. Por favor intentelo de nuevo"));
        }

     }else{
        $json = json_encode(array("success" => false,"mensaje" => "Ocurrió un error, debe actualizar sus datos en la ficha de información personal"));
    
     }

   
break;


case 'GuardarInfoIdioma':
    if(isset($_POST['SesionEstudiante'])){  $SesionEstudiante=$_POST['SesionEstudiante'];}
    if(isset($_POST['Hidioma'])){           $hvidioma=$_POST['Hidioma'];}
    if(isset($_POST['Hlee'])){              $hvlee=$_POST['Hlee'];}
    if(isset($_POST['Hhabla'])){            $hvhabla=$_POST['Hhabla'];}
    if(isset($_POST['Hescribe'])){          $hvescribe=$_POST['Hescribe'];}
  
    $buscar = $hoja->HallarHoja($SesionEstudiante);

    if ($buscar!=''){
     
      $idhoja=$buscar['id_hojavida'];
      $resultado=$hoja->GuardarInfoIdioma($hvidioma, $hvlee, $hvhabla, $hvescribe,$idhoja);

    if($resultado){

        $json = json_encode(array("success"=>true,"mensaje"=>"Informaiòn acadèmica almacenada"));

    }else{

        $json = json_encode(array("success" => false,"mensaje" => "No se ha podido actualizar la información. Por favor intentelo de nuevo"));
    }

}else{
    $json = json_encode(array("success" => false,"mensaje" => "Ocurrió un error, debe actualizar sus datos en la ficha de información personal"));

 }
break;

case 'ActualizarDatos':
if(isset($_POST['SesionEstudiante'])){  $SesionEstudiante=$_POST['SesionEstudiante'];}  
if(isset($_POST['Hnombre'])){           $nombre=$_POST['Hnombre'];} 
if(isset($_POST['Hapellido'])){         $apellido=$_POST['Hapellido'];}  
if(isset($_POST['Hfecha'])){            $fecha_nacimiento=$_POST['Hfecha'];} 
if(isset($_POST['Hlugarnacimiento'])){  $lugar_nacimiento=$_POST['Hlugarnacimiento'];}   
if(isset($_POST['Hidentidad'])){        $identidad=$_POST['Hidentidad'];}   
if(isset($_POST['Hciudad'])){           $ciudad=$_POST['Hciudad'];}   
if(isset($_POST['Hdireccion'])){        $direccion=$_POST['Hdireccion'];}   
if(isset($_POST['Hbarrio'])){           $barrio=$_POST['Hbarrio'];} 
if(isset($_POST['Hestadocivil'])){      $estado=$_POST['Hestadocivil'];} 
if(isset($_POST['Hcorreo'])){           $correo=$_POST['Hcorreo'];} 
if(isset($_POST['Htelefono'])){         $telefono=$_POST['Htelefono'];} 
if(isset($_POST['Hcelular'])){          $celular=$_POST['Hcelular'];} 

$query = $hoja->ActualizarDatos($identidad,$nombre, $apellido, $lugar_nacimiento, $fecha_nacimiento, $ciudad, $direccion, $barrio, $estado, $correo, $telefono, $celular, $SesionEstudiante);

  if ($query!=''){
       $json = json_encode(array("success"=>true,"mensaje"=>"Datos actualizados"));

    }else{
        $json = json_encode(array("success"=>false,"mensaje"=>"Datos no se actualizaron"));

    }

break;


case 'GuardarHojaVida':
   if(isset($_POST['SesionEstudiante'])){  $SesionEstudiante=$_POST['SesionEstudiante'];}  
   
   $validar=$hoja->ValidarHojaVida($SesionEstudiante);
    
    if ($validar==''){
            
              $query = $hoja->GuardarHojaVida($SesionEstudiante);
               
               if ($query!=''){
               
                $json = json_encode(array("success"=>true,"mensaje"=>""));
            }else{
                $json = json_encode(array("success"=>false,"mensaje"=>"Datos no se actualizaron"));
            }
   }else {
        
        $json = json_encode(array("success"=>false,"mensaje"=>"Datos actualizados"));
    }


break;


case 'CargarInfoAcademica':
    if(isset($_POST['SesionEstudiante'])){  $SesionEstudiante=$_POST['SesionEstudiante'];}  
       $resultado=$hoja->CargarInfoAcademica($SesionEstudiante);     
        $lista = array();
        foreach($resultado as $data){
            array_push($lista,
                  array('hvid_academica'=>$data['hvid_academica'],
                        'hv_nivel_academico'=>$data['hv_nivel_academico'],
                        'hv_institucion'=>$data['hv_institucion'],
                        'hv_titulo'=>$data['hv_titulo'],
                        'hv_ciudad'=>$data['hv_ciudad'],
                        'hv_anio'=>$data['hv_anio'],
                        'hv_idhojavidafk'=>$data['hv_idhojavidafk']));
            }
           if(count($lista) != 0){
              $json = json_encode(array("success"=>true, "lista"=>$lista));
          
            }else{
               $json = json_encode(array("success"=>false, 'mensaje'=>"No se encontró información académica"));
            }
break;



//case para la carga de informacion de idiomas

case 'CargarInfoIdioma':
    if(isset($_POST['SesionEstudiante'])){  $SesionEstudiante=$_POST['SesionEstudiante'];}  
       $resultado=$hoja->CargarInfoIdioma($SesionEstudiante);     
        $lista = array();
        foreach($resultado as $data){
            array_push($lista,
                  array('id_hvidioma'=>$data['id_hvidioma'],
                        'hv_nombre_idioma'=>$data['hv_nombre_idioma'],
                        'hv_lee'=>$data['hv_lee'],
                        'hv_habla'=>$data['hv_habla'],
                        'hv_escribe'=>$data['hv_escribe'],
                        'hv_idhojafk'=>$data['hv_idhojafk']));
            }
           if(count($lista) != 0){
              $json = json_encode(array("success"=>true, "lista"=>$lista));
          
            }else{
               $json = json_encode(array("success"=>false, 'mensaje'=>"No se encontró información"));
            }
break;
 
//case para guardar la informacion de las herramientas
case 'GuardarInfoHerramienta':
    if(isset($_POST['SesionEstudiante'])){  $SesionEstudiante=$_POST['SesionEstudiante'];}  
    if(isset($_POST['Hherramienta'])){      $herramienta=$_POST['Hherramienta'];}  
    if(isset($_POST['Hvaloracion'])){       $valoracion=$_POST['Hvaloracion'];}  
   
    $buscar = $hoja->HallarHoja($SesionEstudiante);   
    
    if ($buscar!=''){

        $idhoja=$buscar['id_hojavida'];
        $query=$hoja->GuardarInfoHerramienta($herramienta, $valoracion,$idhoja);

        if($query){

            $json = json_encode(array("success"=>true,"mensaje"=>"Informaiòn almacenada"));
    
        }else{
    
            $json = json_encode(array("success" => false,"mensaje" => "No se ha podido actualizar la información. Por favor intentelo de nuevo"));
        }


  
     }else{
        $json = json_encode(array("success" => false,"mensaje" => "Ocurrió un error, debe actualizar sus datos en la ficha de información personal"));

     }


break;


//case para carga la informacion de las herramientas
case 'CargarinfoHerramienta':
    if(isset($_POST['SesionEstudiante'])){  $SesionEstudiante=$_POST['SesionEstudiante'];}  
       $resultado=$hoja->CargarinfoHerramienta($SesionEstudiante);     
        $lista = array();
        foreach($resultado as $data){
            array_push($lista,
                  array('hv_informatica'=>$data['hv_informatica'],
                        'nombre_herramienta'=>$data['nombre_herramienta'],
                        'hv_infocalifica'=>$data['hv_infocalifica'],
                         'hv_idhojafk'=>$data['hv_idhojafk']));
            }
           if(count($lista) != 0){
              $json = json_encode(array("success"=>true, "lista"=>$lista));
          
            }else{
               $json = json_encode(array("success"=>false, 'mensaje'=>"No se encontró información"));
            }
break;



//case para guardar la informacion dcomplementaria
case 'GuardarInfoComplementaria':
    if(isset($_POST['SesionEstudiante'])){      $SesionEstudiante=$_POST['SesionEstudiante'];}  
    if(isset($_POST['Hcurso'])){                $Hcurso=$_POST['Hcurso'];}  
    if(isset($_POST['Hentidad'])){              $Hentidad=$_POST['Hentidad'];}  
    if(isset($_POST['Hhoras'])){                $Hhoras=$_POST['Hhoras'];}  
    if(isset($_POST['Hfechaterminado'])){       $Hfechaterminado=$_POST['Hfechaterminado'];}  
   
    $buscar = $hoja->HallarHoja($SesionEstudiante);   
    
    if ($buscar!=''){

        $idhoja=$buscar['id_hojavida'];

        $query=$hoja->GuardarInfoComplementaria($Hcurso, $Hentidad, $Hhoras, $Hfechaterminado, $idhoja);

        if($query){

            $json = json_encode(array("success"=>true,"mensaje"=>"Informaiòn almacenada"));
    
        }else{
    
            $json = json_encode(array("success" => false,"mensaje" => "No se ha podido actualizar la información. Por favor intentelo de nuevo"));
        }
 
     }else{
        $json = json_encode(array("success" => false,"mensaje" => "Ocurrió un error, debe actualizar sus datos en la ficha de información personal"));

     }
break;


//case para carga la informacion complementarias cursos realizados
case 'CargarInfoComplementaria':
    if(isset($_POST['SesionEstudiante'])){  $SesionEstudiante=$_POST['SesionEstudiante'];}  
       $resultado=$hoja->CargarInfoComplementaria($SesionEstudiante);     
        $lista = array();
        foreach($resultado as $data){
            array_push($lista,
                  array('id_hvcurso'=>$data['id_hvcurso'],
                        'hv_nombre_curso'=>$data['hv_nombre_curso'],
                        'hv_duracion_curso'=>$data['hv_duracion_curso'],
                        'hv_entidad'=>$data['hv_entidad'],
                        'hv_fecha_terminado'=>$data['hv_fecha_terminado'],
                        'hv_idhojafk'=>$data['hv_idhojafk']));
            }
           if(count($lista) != 0){
              $json = json_encode(array("success"=>true, "lista"=>$lista));
          
            }else{
               $json = json_encode(array("success"=>false, 'mensaje'=>"No se encontró información"));
            }
break;


//case para guardar la informacion de experiencias laborales
case 'GuardarInfoLaboral':
    if(isset($_POST['SesionEstudiante'])){      $SesionEstudiante=$_POST['SesionEstudiante'];}  
    if(isset($_POST['Hempresa'])){              $Hempresa=$_POST['Hempresa'];}  
    if(isset($_POST['Hcargo'])){                $Hcargo=$_POST['Hcargo'];}  
    if(isset($_POST['Htiempo'])){               $Htiempo=$_POST['Htiempo'];}  
    if(isset($_POST['Hfechafinal'])){           $Hfechafinal=$_POST['Hfechafinal'];}  
   
    $buscar = $hoja->HallarHoja($SesionEstudiante);   
    
    if ($buscar!=''){

        $idhoja=$buscar['id_hojavida'];

        $query=$hoja->GuardarInfoLaboral($Hempresa, $Hcargo, $Htiempo,  $Hfechafinal,$idhoja);

        if($query){

            $json = json_encode(array("success"=>true,"mensaje"=>"Informaiòn almacenada"));
    
        }else{
    
            $json = json_encode(array("success" => false,"mensaje" => "No se ha podido actualizar la información. Por favor intentelo de nuevo"));
        }
 
     }else{
        $json = json_encode(array("success" => false,"mensaje" => "Ocurrió un error, debe actualizar sus datos en la ficha de información personal"));

     }
break;

//case para carga la informacion experiencia laboral del estudiante
case 'CargarInfoLaboral':
    if(isset($_POST['SesionEstudiante'])){  $SesionEstudiante=$_POST['SesionEstudiante'];}  
       $resultado=$hoja->CargarInfoLaboral($SesionEstudiante);     
        $lista = array();
        foreach($resultado as $data){
            array_push($lista,
                  array('id_hvlaboral'=>$data['id_hvlaboral'],
                        'hv_laboral_empresa'=>$data['hv_laboral_empresa'],
                        'hv_laboral_cargo'=>$data['hv_laboral_cargo'],
                        'hv_laboral_duracion'=>$data['hv_laboral_duracion'],
                        'hv_laboral_fecha'=>$data['hv_laboral_fecha'],
                        'hv_idhojafk'=>$data['hv_idhojafk']));
            }
           if(count($lista) != 0){
              $json = json_encode(array("success"=>true, "lista"=>$lista));
          
            }else{
               $json = json_encode(array("success"=>false, 'mensaje'=>"No se encontró información"));
            }
break;

//case para guardar la informacion de experiencias laborales
case 'GuardarInfoReferencia':
    if(isset($_POST['SesionEstudiante'])){              $SesionEstudiante=$_POST['SesionEstudiante'];}  
    if(isset($_POST['Hnombreapellidoreferencia'])){     $Hnombreapellidoreferencia=$_POST['Hnombreapellidoreferencia'];}  
    if(isset($_POST['Hcargoreferencia'])){              $Hcargoreferencia=$_POST['Hcargoreferencia'];}  
    if(isset($_POST['Hempresalaborareferencia'])){      $Hempresalaborareferencia=$_POST['Hempresalaborareferencia'];}  
    if(isset($_POST['Hparentescoreferencia'])){         $Hparentescoreferencia=$_POST['Hparentescoreferencia'];}  
    if(isset($_POST['Htelefonoreferecia'])){            $Htelefonoreferecia=$_POST['Htelefonoreferecia'];}  
   
    $buscar = $hoja->HallarHoja($SesionEstudiante);   
    
    if ($buscar!=''){

        $idhoja=$buscar['id_hojavida'];

        $query=$hoja->GuardarInfoReferencia($Hnombreapellidoreferencia, $Hempresalaborareferencia, $Hcargoreferencia,$Hparentescoreferencia, $Htelefonoreferecia, $idhoja);

        if($query){

            $json = json_encode(array("success"=>true,"mensaje"=>"Informaiòn almacenada"));
    
        }else{
    
            $json = json_encode(array("success" => false,"mensaje" => "No se ha podido actualizar la información. Por favor intentelo de nuevo"));
        }
 
     }else{
        $json = json_encode(array("success" => false,"mensaje" => "Ocurrió un error, debe actualizar sus datos en la ficha de información personal"));

     }
break;


//case para carga la informacion referencias personales o familaires para la hoja de vida
case 'CargarInfoReferencia':
    if(isset($_POST['SesionEstudiante'])){  $SesionEstudiante=$_POST['SesionEstudiante'];}  
       $resultado=$hoja->CargarInfoReferencia($SesionEstudiante);     
        $lista = array();
        foreach($resultado as $data){
            array_push($lista,
                  array('hv_idreferencia'=>$data['hv_idreferencia'],
                        'hv_nombre_referencia'=>$data['hv_nombre_referencia'],
                        'hv_empresa_referencia'=>$data['hv_empresa_referencia'],
                        'hv_cargo_referencia'=>$data['hv_cargo_referencia'],
                        'hv_parentesco_referencia'=>$data['hv_parentesco_referencia'],
                        'hv_telefono_referencia'=>$data['hv_telefono_referencia'],
                        'hv_idhojafk'=>$data['hv_idhojafk']));
            }
           if(count($lista) != 0){
              $json = json_encode(array("success"=>true, "lista"=>$lista));
          
            }else{
               $json = json_encode(array("success"=>false, 'mensaje'=>"No se encontró información"));
            }
break;

//case para guardar la observacion de la hoja de vida del estudiante
case 'GuardarInfoObservacion':
    if(isset($_POST['SesionEstudiante'])){      $SesionEstudiante=$_POST['SesionEstudiante'];}  
    if(isset($_POST['Hobservacion'])){          $Hobservacion=$_POST['Hobservacion'];}  
   
    $buscar = $hoja->HallarHoja($SesionEstudiante);   
    
    if ($buscar!=''){

        $idhoja=$buscar['id_hojavida'];


        $validar = $hoja->CargarObservacion($SesionEstudiante);

        if ($validar==''){
            $query=$hoja->GuardarInfoObservacion($Hobservacion,$idhoja);

            if($query){
    
                $json = json_encode(array("success"=>true,"mensaje"=>"Informaiòn almacenada"));
        
            }else{
        
                $json = json_encode(array("success" => false,"mensaje" => "No se ha podido actualizar la información. Por favor intentelo de nuevo"));
            }

        }else{
            if(isset($_POST['SesionEstudiante'])){      $SesionEstudiante=$_POST['SesionEstudiante'];}  
            if(isset($_POST['Hobservacion'])){          $Hobservacion=$_POST['Hobservacion'];}  

            $query =$hoja->UpdateInfoObservacion($Hobservacion,$idhoja);
            if($query){
    
                $json = json_encode(array("success"=>true,"mensaje"=>"Informaiòn actualizada"));
        
            }else{
        
                $json = json_encode(array("success" => false,"mensaje" => "No se ha podido actualizar la información. Por favor intentelo de nuevo"));
            }
        }

       
 
     }else{
        $json = json_encode(array("success" => false,"mensaje" => "Ocurrió un error, debe actualizar sus datos en la ficha de información personal"));

     }
break;

//case para cargar la observacion de la hoja de vdia del estudiante
case 'CargarObservacion':
    if(isset($_POST['SesionEstudiante'])){  $SesionEstudiante=$_POST['SesionEstudiante'];}  
   
    $buscar = $hoja->CargarObservacion($SesionEstudiante);   
    if($buscar!=''){
        $observacion=$buscar['hv_observacion'];
        $json = json_encode(array("success"=>true,"observacion"=>$observacion));
    }else{
        $json = json_encode(array("success"=>true,"observacion"=>""));   }
break;

//case para eliminar la informacion academica
case 'EliminarInfoAcademica':
 if(isset($_POST['Idacademica'])){  $id =$_POST['Idacademica'];}  
 $eliminar = $hoja->EliminarInfoAcademica($id);  

 if($eliminar!=''){
    $json = json_encode(array("success"=>true,"mensaje"=>"Item eliminado"));
}else{
    $json = json_encode(array("success"=>true,"mensaje"=>"No eliminado"));   }

break;


//case para eliminar la informacion academica
case 'EliminarInfoIdioma':
    if(isset($_POST['Ididioma'])){  $id =$_POST['Ididioma'];}  
    $eliminar = $hoja->EliminarInfoIdioma($id);  
   
    if($eliminar!=''){
       $json = json_encode(array("success"=>true,"mensaje"=>"Item eliminado"));
   }else{
       $json = json_encode(array("success"=>true,"mensaje"=>"No eliminado"));   }
   
   break;

//case para eliminar la informacion herramienta informaticas
case 'EliminarInfoHerramienta':
    if(isset($_POST['Idherramienta'])){  $id =$_POST['Idherramienta'];}  
    $eliminar = $hoja->EliminarInfoHerramienta($id);  
   
    if($eliminar!=''){
       $json = json_encode(array("success"=>true,"mensaje"=>"Item eliminado"));
   }else{
       $json = json_encode(array("success"=>true,"mensaje"=>"No eliminado"));   }
   
   break;


   //case para eliminar la informacion herramienta informaticas
case 'EliminarInfoCurso':
    if(isset($_POST['Idcurso'])){  $id =$_POST['Idcurso'];}  
    $eliminar = $hoja->EliminarInfoCurso($id);  
   
    if($eliminar!=''){
       $json = json_encode(array("success"=>true,"mensaje"=>"Item eliminado"));
   }else{
       $json = json_encode(array("success"=>true,"mensaje"=>"No eliminado"));   }
   
   break;

  //case para eliminar la informacion laboral del estudeiante
  case 'EliminarInfoLaboral':
    if(isset($_POST['Idlaboral'])){  $id =$_POST['Idlaboral'];}  
    $eliminar = $hoja->EliminarInfoLaboral($id);  
   
    if($eliminar!=''){
       $json = json_encode(array("success"=>true,"mensaje"=>"Item eliminado"));
   }else{
       $json = json_encode(array("success"=>true,"mensaje"=>"No eliminado"));   }
   
   break;

     //case para eliminar la informacion referencia
  case 'EliminarInfoReferencia':
    if(isset($_POST['Idreferencia'])){  $id =$_POST['Idreferencia'];}  
    $eliminar = $hoja->EliminarInfoReferencia($id);  
   
    if($eliminar!=''){
       $json = json_encode(array("success"=>true,"mensaje"=>"Item eliminado"));
   }else{
       $json = json_encode(array("success"=>true,"mensaje"=>"No eliminado"));   }
   
   break;
   


}
echo $json;

?>
