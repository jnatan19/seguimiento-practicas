<?php
  session_start();
  date_default_timezone_set("America/Bogota");
  header('content-type: application/json; charset=utf-8');
  require('../Models/Inscripcion.php');

  //envio de email
  require("../Config/confiemail.php");

//  require_once '../../html2pdf_v4.03/html2pdf.class.php';

 $i = new Inscripcion();

 if(isset($_GET['case'])){        $case = $_GET['case']; }
 if(isset($_GET['sedes'])){       $sedes = $_GET['sedes'];}
 if(isset($_GET['periodos'])){    $periodos = $_GET['periodos'];}
 if(isset($_GET['programas'])){   $programas = $_GET['programas'];}
 if(isset($_GET['horarios'])){    $horarios = $_GET['horarios'];}
 if(isset($_GET['origen'])){      $origen = $_GET['origen'];}

 if(isset($_POST['codUsuario'])){ $codigo = $_POST['codUsuario'];}
 if(isset($_POST['estado'])){ $estado = $_POST['estado'];}
 
 //if(isset($_POST['estado_inscripcion'])){ $estado_inscripcion = $_POST['estado_inscripcion'];}


//variables para registrar estudiantes
if(isset($_POST['txtRegistroIdentificacion'])){ $txtRegistroIdentificacion =$_POST['txtRegistroIdentificacion'];  }
if(isset($_POST['txtRegistroTipoIdentificacion'])){ $txtRegistroTipoIdentificacion =$_POST['txtRegistroTipoIdentificacion'];}
if(isset($_POST['txtRegistroNombreEstudiante'])){ $txtRegistroNombreEstudiante =strtoupper ($_POST['txtRegistroNombreEstudiante']); }
if(isset($_POST['txtRegistroApellidoEstudiante'])){ $txtRegistroApellidoEstudiante =strtoupper($_POST['txtRegistroApellidoEstudiante']); }
 
  if(isset($_POST['txtRegistroEmail'])){               $txtRegistroEmail=$_POST['txtRegistroEmail']; }
  if(isset($_POST['txtRegistroPeriodo'])){             $txtRegistroPeriodo=$_POST['txtRegistroPeriodo']; }
  if(isset($_POST['txtRegistroCelular'])){             $txtRegistroCelular =$_POST['txtRegistroCelular']; }
  if(isset($_POST['txtRegistroTelefono'])){            $txtRegistroTelefono =$_POST['txtRegistroTelefono']; }
  if(isset($_POST['txtRegistroSede'])){                $txtRegistroSede =$_POST['txtRegistroSede']; }
  if(isset($_POST['txtRegistroHorario'])){             $txtRegistroHorario =$_POST['txtRegistroHorario']; }
  if(isset($_POST['txtRegistroPrograma'])){            $txtRegistroPrograma =$_POST['txtRegistroPrograma']; }
  if(isset($_POST['txtRegistroOrigen'])){              $txtRegistroOrigen =$_POST['txtRegistroOrigen']; }
  if(isset($_POST['txtRegistroMedio'])){               $txtRegistroMedio =$_POST['txtRegistroMedio']; }
  if(isset($_POST['txtRegistroConvenio'])){            $txtRegistroConvenio =$_POST['txtRegistroConvenio']; }
  if(isset($_POST['txtRegistroFechaNacimiento'])){     $txtRegistroFechaNacimiento =$_POST['txtRegistroFechaNacimiento']; }
  if(isset($_POST['txtRegistroBarrio'])){              $txtRegistroBarrio =$_POST['txtRegistroBarrio']; }
  if(isset($_POST['txtRegistroDireccion'])){           $txtRegistroDireccion =$_POST['txtRegistroDireccion']; }
  if(isset($_POST['txtRegistroCiudad'])){              $txtRegistroCiudad =$_POST['txtRegistroCiudad']; }
  if(isset($_POST['txtRegistroColegio'])){             $txtRegistroColegio =$_POST['txtRegistroColegio']; }
  if(isset($_POST['txtRegistroNivel'])){               $txtRegistroNivel =$_POST['txtRegistroNivel']; }
  if(isset($_POST['txtRegistroGraduado'])){            $txtRegistroGraduado =$_POST['txtRegistroGraduado']; }
  if(isset($_POST['txtRegistroUltimoA'])){             $txtRegistroUltimoA =$_POST['txtRegistroUltimoA']; }
  if(isset($_POST['txtRegistroUltimoNivel'])){         $txtRegistroUltimoNivel =$_POST['txtRegistroUltimoNivel']; }
  if(isset($_POST['txtRegistroEstadoCivil'])){         $txtRegistroEstadoCivil =$_POST['txtRegistroEstadoCivil']; }
  if(isset($_POST['txtRegistroDiscapacidad'])){        $txtRegistroDiscapacidad =$_POST['txtRegistroDiscapacidad']; }
  if(isset($_POST['txtRegistroMulticultura'])){        $txtRegistroMulticultura =$_POST['txtRegistroMulticultura']; }
  if(isset($_POST['txtRegistroHijos'])){               $txtRegistroHijos =$_POST['txtRegistroHijos']; }
  if(isset($_POST['txtRegistroTipoSangre'])){          $txtRegistroTipoSangre =$_POST['txtRegistroTipoSangre']; }
  if(isset($_POST['txtRegistroEstrato'])){             $txtRegistroEstrato =$_POST['txtRegistroEstrato']; }
  if(isset($_POST['txtRegistroTransporte'])){          $txtRegistroTransporte =$_POST['txtRegistroTransporte']; }
  if(isset($_POST['txtRegistroZona'])){                $txtRegistroZona =$_POST['txtRegistroZona']; }
  if(isset($_POST['txtRegistroOcupacion'])){           $txtRegistroOcupacion =$_POST['txtRegistroOcupacion']; }
  if(isset($_POST['txtRegistroEps'])){                 $txtRegistroEps =$_POST['txtRegistroEps']; }
  if(isset($_POST['txtRegistroHijos'])){               $txtRegistroHijos =$_POST['txtRegistroHijos']; }
  if(isset($_POST['txtRegistroAcudiente'])){           $txtRegistroAcudiente =$_POST['txtRegistroAcudiente']; }
  if(isset($_POST['txtRegistroTipoDocumento'])){       $txtRegistroTipoDocumento =$_POST['txtRegistroTipoDocumento']; }
  if(isset($_POST['txtRegistroDocumentoAcudiente'])){  $txtRegistroDocumentoAcudiente =$_POST['txtRegistroDocumentoAcudiente']; }
  if(isset($_POST['txtRegistroNacimientoAcudiente'])){ $txtRegistroNacimientoAcudiente =$_POST['txtRegistroNacimientoAcudiente']; }
  if(isset($_POST['txtRegistroGeneroAcudiente'])){     $txtRegistroGeneroAcudiente =$_POST['txtRegistroGeneroAcudiente']; }
  if(isset($_POST['txtRegistroParentescoAcudiente'])){ $txtRegistroParentescoAcudiente =$_POST['txtRegistroParentescoAcudiente']; }
  if(isset($_POST['txtRegistroCelularAcudiente'])){    $txtRegistroCelularAcudiente =$_POST['txtRegistroCelularAcudiente']; }
  if(isset($_POST['txtbuscar'])){                      $txtbuscar=$_POST['txtbuscar']; }
  if(isset($_POST['txtRegistroPerfil'])){              $txtRegistroPerfil = $_POST['txtRegistroPerfil']; }

//fin variables para registrar estudiantes

//variables para editar informacion de inscripcion
 if(isset($_POST['Eid_inscripcion'])){         $Eid_inscripcion =$_POST['Eid_inscripcion']; }
 if(isset($_POST['txtEidentificacion'])){      $txtEidentificacion =$_POST['txtEidentificacion']; }
 if(isset($_POST['txtEtipoidentificacion'])){  $txtEtipoidentificacion =$_POST['txtEtipoidentificacion']; }
 if(isset($_POST['txtEnombre'])){              $txtEnombre =$_POST['txtEnombre']; }
 if(isset($_POST['txtEapellido'])){            $txtEapellido =$_POST['txtEapellido']; }
 if(isset($_POST['txtEemail'])){               $txtEemail =$_POST['txtEemail']; }
 if(isset($_POST['txtEcelular'])){             $txtEcelular =$_POST['txtEcelular']; }
 if(isset($_POST['txtEtelefono'])){            $txtEtelefono =$_POST['txtEtelefono']; }
 if(isset($_POST['txtEfechanacimiento'])){     $txtEfechanacimiento =$_POST['txtEfechanacimiento']; }
 if(isset($_POST['txtEbarrio'])){              $txtEbarrio =$_POST['txtEbarrio']; }
 if(isset($_POST['txtEdireccion'])){           $txtEdireccion =$_POST['txtEdireccion']; }
 if(isset($_POST['txtEcolegio'])){             $txtEcolegio =$_POST['txtEcolegio']; }
 if(isset($_POST['txtEnivel'])){               $txtEnivel =$_POST['txtEnivel']; }
 if(isset($_POST['txtEgraduado'])){            $txtEgraduado =$_POST['txtEgraduado']; }
 if(isset($_POST['txtEultimoA'])){             $txtEultimoA =$_POST['txtEultimoA']; }
 if(isset($_POST['txtEultimoNivel'])){         $txtEultimoNivel =$_POST['txtEultimoNivel']; }

 if(isset($_POST['txtEciudad'])){              $txtEciudad =$_POST['txtEciudad']; }
 if(isset($_POST['txtEestadocivil'])){         $txtEestadocivil =$_POST['txtEestadocivil']; }  
 if(isset($_POST['txtEdiscapacidad'])){        $txtEdiscapacidad =$_POST['txtEdiscapacidad']; }  
 if(isset($_POST['txtEmulticultura'])){        $txtEmulticultura =$_POST['txtEmulticultura']; }  
 if(isset($_POST['txtEtiposangre'])){          $txtEtiposangre =$_POST['txtEtiposangre']; }  
 if(isset($_POST['txtEhijos'])){               $txtEhijos =$_POST['txtEhijos']; }  

 if(isset($_POST['txtEestrato'])){             $txtEestrato =$_POST['txtEestrato']; }  
 if(isset($_POST['txtEtransporte'])){          $txtEtransporte =$_POST['txtEtransporte']; }  
 if(isset($_POST['txtEzona'])){                $txtEzona =$_POST['txtEzona']; }  
  if(isset($_POST['txtEocupacion'])){          $txtEocupacion =$_POST['txtEocupacion']; }  

 if(isset($_POST['txtEeps'])){                 $txtEeps =$_POST['txtEeps']; }  
 if(isset($_POST['txtEnombreacudiente'])){     $txtEnombreacudiente =$_POST['txtEnombreacudiente']; }  
 if(isset($_POST['txtEtipodocumento'])){       $txtEtipodocumento =$_POST['txtEtipodocumento']; }  
 if(isset($_POST['txtEdocumentoacudiente'])){  $txtEdocumentoacudiente =$_POST['txtEdocumentoacudiente']; }  
 if(isset($_POST['txtEnacimientoacudiente'])){ $txtEnacimientoacudiente =$_POST['txtEnacimientoacudiente']; }  
 if(isset($_POST['txtEgeneroacudiente'])){     $txtEgeneroacudiente =$_POST['txtEgeneroacudiente']; }  
 if(isset($_POST['txtEcelularacudiente'])){    $txtEcelularacudiente =$_POST['txtEcelularacudiente']; }
 if(isset($_POST['txtEparentesco'])){          $txtEparentesco =$_POST['txtEparentesco']; }
//fin


//parametros de envio de email


$createtable = array( 'data'=>array());
$table = array( 'data'=>array());
 switch($case){

 case 'ListarInscritos':
   $tabla = $i->ListarInscritos();   

    $j=1;
        foreach($tabla as $datos => $data){

        if ($data['estado_inscripcion']=='on'){
                $estado='off';
        }else{
                $estado='on';
        }
            
        $matricular = '<div class="btn-success btn-xs  fa fa-legal" data-toggle="modal" title="Matricular"
            onclick="CargarIncripcionPrograma('.$data['id_inscripcion'].',
                                             '.$data['identificacion'].',
                                            \''.$data['valor_programa'].'\',
                                            \''.$data['valor_pension'].'\',
                                            \''.$data['valor_seguro'].'\',
                                            \''.$data['des_convenio'].'\',
                                            \''.$data['valor_descuento_convenio'].'\',
                                            \''.$data['valor_pension_convenio'].'\',
                                            \''.$data['descripcion_convenio'].'\',
                                            \''.$data['periodo'].'\',
                                            \''.$data['nombre_sede'].'\',
                                            \''.$data['nombre_programa'].'\',
                                            \''.$data['nombre_horario'].'\',
                                            \''.$data['id_periodo_inscripcionfk'].'\',
                                            \''.$data['id_sede_inscripcionfk'].'\',
                                            \''.$data['id_programa_inscripcionfk'].'\',
                                            \''.$data['id_horario_inscripcionfk'].'\',
                                            \''.$data['nombre_estudiante'].'\',
                                            \''.$data['apellido_estudiante'].'\',
                                            \''.$data['email_estudiante'].'\',
                                            \''.$data['celular_estudiante'].'\')"> </div>';

            $eliminar = '<div class="btn btn-danger btn-xs  fa fa-trash" title="Eliminar" data-toggle="modal" 
            onclick="FeEditEstado('.$data['id_inscripcion'].',
                      \''.$estado.'\')"> </div>';


           $editar = '<div class="btn btn-primary btn-xs  fa fa-bank" data-toggle="modal" title="Editar programa, sede, horario"
                      onclick="CargarCambiarConvenio('.$data['id_inscripcion'].',
                                                      \''.$data['identificacion'].'\',
                                                      \''.$data['nombre_estudiante'].'\',
                                                      \''.$data['apellido_estudiante'].'\',
                                                      \''.$data['periodo'].'\',
                                                      \''.$data['nombre_sede'].'\',
                                                      \''.$data['nombre_horario'].'\',
                                                      \''.$data['nombre_programa'].'\',
                                                      \''.$data['id_programa_inscripcionfk'].'\',
                                                      \''.$data['id_sede_inscripcionfk'].'\',
                                                      \''.$data['id_periodo_inscripcionfk'].'\',
                                                      \''.$data['descripcion_convenio'].'\',
                                                      \''.$data['des_convenio'].'\')"></div>';          
             

                        $info = '<button class="btn btn-warning btn-xs  fa fa-file-text-o" data-toggle="modal"  title="Editar información personal"
                      onclick="CargarEditarInformacionPersanal('.$data['id_inscripcion'].',
                                                         '.$data['tipo_identificacionfk'].',
                                                       \''.$data['identificacion'].'\',
                                                      \''.$data['nombre_estudiante'].'\',
                                                      \''.$data['apellido_estudiante'].'\',
                                                      \''.$data['email_estudiante'].'\',
                                                      \''.$data['celular_estudiante'].'\',
                                                      \''.$data['telefono_estudiante'].'\',
                                                      \''.$data['fecha_nacimiento'].'\',
                                                      \''.$data['barrio_estudiante'].'\',
                                                      \''.$data['direccion_estudiante'].'\',
                                                      \''.$data['ciudad_estudiante'].'\',
                                                      \''.$data['id_colegiofk'].'\',
                                                      \''.$data['ultimo_nivel_aprobado'].'\',
                                                      \''.$data['graduado'].'\',    
                                                      \''.$data['ultimo_anio'].'\',
                                                      \''.$data['ultimo_nivel_aprobado'].'\',
                                                      \''.$data['estado_civil'].'\',  
                                                      \''.$data['discapacidad'].'\',   
                                                      \''.$data['multicultura'].'\',   
                                                      \''.$data['tipo_sangre'].'\',   
                                                      \''.$data['numero_hijo'].'\',    
                                                      \''.$data['estrato'].'\', 
                                                      \''.$data['medio_transporte'].'\', 
                                                      \''.$data['zona'].'\', 
                                                      \''.$data['ocupacion'].'\',  
                                                      \''.$data['id_epsfk'].'\',
                                                      \''.$data['tipo_identificacionfk'].'\',
                                                      \''.$data['nombre_acudiente'].'\',  
                                                      \''.$data['tipo_identidad_acudiente'].'\',  
                                                      \''.$data['numero_documento_acudiente'].'\',  
                                                      \''.$data['fecha_nacimiento_acudiente'].'\',  
                                                      \''.$data['genero_acudiente'].'\', 
                                                      \''.$data['celular_acudiente'].'\', 
                                                      \''.$data['parentesco'].'\')"></button>';  
          
                 $opcion = $matricular.' '.$eliminar.' '.$editar.' '.$info;
                 
                  array_push($table['data'], array($j,
                                                   $data['identificacion'],
                                                   $data['apellido_estudiante'],
                                                   $data['nombre_estudiante'],
                                                   $data['periodo'],
                                                   $data['nombre_sede'].''.$data['nombre_horario'].'/'.$data['nombre_horario'],
                                                   $data['nombre_programa'],
                                                   $data['descripcion_convenio'],
                                                                            
                                                   $opcion));
            $j++;
        }
        $json = json_encode($table);

break;

//caso para listar los estudiantes eliminados
case 'ListarEliminados':
   $tabla = $i->ListarEliminados();   

    $j=1;
        foreach($tabla as $datos => $data){

        if ($data['estado_inscripcion']=='on'){
                $estado='off';
        }else{
                $estado='on';
        }
            
      $resturar= '<div class="btn btn-danger btn-xs fa fa-undo" title="Resturar" data-toggle="modal" 
            onclick="FeEditEstado('.$data['id_inscripcion'].',
                      \''.$estado.'\')"> </div>';


                 
                  array_push($table['data'], array($j,
                                                   $data['identificacion'],
                                                   $data['apellido_estudiante'],
                                                   $data['nombre_estudiante'],
                                                   $data['periodo'],
                                                   $data['nombre_sede'].''.$data['nombre_horario'].'/'.$data['nombre_horario'],
                                                   $data['nombre_programa'],
                                                   $data['descripcion_convenio'],
                                                   $data['estado_registro'],                                 
                                                   $resturar));
            $j++;
        }
        $json = json_encode($table);

break;






 //case para cargar los tipos de identificacion en el combobox para insertar
 case'CargarTipoIdentificacion':
        $CargarTipoIdentificacion=$i->CargarTipoIdentificacion();
        $json = json_encode($CargarTipoIdentificacion);
 break;


case'CargarIdentidad':
       $CargarIdentidad=$i->CargarIdentidad();
      $json = json_encode($CargarIdentidad);
break;
 //fin case  para cargar los tipos de identificacion en el combobox

//case cargar colegio
case 'CargarColegio':
       $CargarColegio=$i->CargarColegio();
      $json = json_encode($CargarColegio);
break;
//fin case

//case cargar convenios
case 'CargarConvenios':
 if(isset($_GET['sedesConvenio'])){       $sedes = $_GET['sedesConvenio'];}
 if(isset($_GET['programasConvenio'])){   $programas = $_GET['programasConvenio'];}

       $CargarConvenios=$i->CargarConvenios($sedes,$programas);
       $json = json_encode($CargarConvenios);
 break;

 //case para cargar todas las ciudades en el combobox
case 'CargarMedioEntradaInterno':
// if(isset($_GET['origen'])){$origen = $_GET['origen'];}
     $entrada =$i->CargarMedioEntradaInterno();
     $json = json_encode($entrada);
   break;
 //fin case para cargar todas las ciudades en el combobox


case 'CargarMedioEntradaAsesor':
// if(isset($_GET['origen'])){$origen = $_GET['origen'];}
     $entrada =$i->CargarMedioEntradaAsesor();
     $json = json_encode($entrada);
   break;

 //case para cargar todas las eps
case 'CargarEps':
     $eps =$i->CargarEps();
     $json = json_encode($eps);
   break;
 //fin case para cargar todas eps



 //case para cambiar el estado de las inscripciones activas o inactivas borrado logico
  case'CambiarEstadoInscripcion':
        $query = $i->CambiarEstadoInscripcion($codigo,$estado);
            if($query){
                $json = json_encode(array("success"=>true));
            }else{
                $json = json_encode(array("success" => false,"mensaje" => "No se ha podido actualizar la información. Por favor intentelo de nuevo"));
            }
    break;
 //fin case 


 
//cargar cursos incripciones en programas academicos
case 'CargarCursosInscripcion':
        $cursos=$i->CargarCursosInscripcion($periodos,$sedes,$programas,$horarios);
        $json=json_encode($cursos);
break;
//fin caso

case 'ValidarInscripcionPrograma':
$idprograma      =$_POST['txtRegistroPrograma'];
$identificacion=trim($txtRegistroIdentificacion);

$info=$i->ValidarInscripcionPrograma($identificacion,$idprograma);
$nombre=$info['nombre_estudiante'];
$apellido=$info['apellido_estudiante'];
 if ($info !='' ){
           $json = json_encode(array("success"=>true,"mensaje"=>"Estudiante"." ".$nombre." ".$apellido." "."se encuentra inscrito en el programa seleccionado, debe seleccionar un programa diferente si desea inscribirse en dos programas")); 

       }else{
            $json = json_encode(array("success"=>false,"mensaje"=>"¡Programa es valido!")); 
      
 }
break;



//case para inscribir estudiantes
case'InscribirEstudiantes':
      $idprograma =$_POST['txtRegistroPrograma'];
      $identificacion=trim($txtRegistroIdentificacion);
      $validar=$i->ValidarInscripcionPrograma($identificacion,$idprograma);
      $txtpassword_estudiante=sha1($txtRegistroIdentificacion);

      if ($validar==''){
                   $query=$i->InscribirEstudiantes( $txtRegistroIdentificacion,
                                                    $txtRegistroTipoIdentificacion,
                                                    $txtRegistroNombreEstudiante,
                                                    $txtRegistroApellidoEstudiante,
                                                    $txtRegistroEmail,
                                                    $txtRegistroCelular,
                                                    $txtRegistroTelefono,
                                                    $txtRegistroFechaNacimiento,
                                                    $txtRegistroBarrio,
                                                    $txtRegistroDireccion,
                                                    $txtRegistroCiudad,
                                                    $txtRegistroColegio,
                                                    $txtRegistroNivel,
                                                    $txtRegistroGraduado,
                                                    $txtRegistroUltimoA,
                                                    $txtRegistroUltimoNivel,
                                                    $txtRegistroEstadoCivil,
                                                    $txtRegistroDiscapacidad,
                                                    $txtRegistroMulticultura,
                                                    $txtRegistroTipoSangre,
                                                    $txtRegistroHijos,
                                                    $txtRegistroEstrato,
                                                    $txtRegistroTransporte,
                                                    $txtRegistroZona,
                                                    $txtRegistroOcupacion,
                                                    $txtRegistroEps,
                                                    $txtRegistroSede,
                                                    $txtRegistroPeriodo,
                                                    $txtRegistroPrograma,
                                                    $txtRegistroHorario,
                                                    $txtRegistroMedio,
                                                    $txtRegistroConvenio,
                                                    $txtRegistroOrigen,                                               
                                                    $txtRegistroAcudiente,
                                                    $txtRegistroTipoDocumento,
                                                    $txtRegistroDocumentoAcudiente,
                                                    $txtRegistroNacimientoAcudiente,
                                                    $txtRegistroGeneroAcudiente,
                                                    $txtRegistroCelularAcudiente,
                                                    $txtRegistroParentescoAcudiente,
                                                    $txtpassword_estudiante,                                           
                                                    $txtRegistroPerfil);
                            //$i->InsertarCiudades($txtCiudadResidencia);

                    if($query){
                        $json = json_encode(array("success"=>true));    

                        $buscar=$i->BuscarInfoEstudiantes($txtRegistroIdentificacion); 

                        ///informacio de envio de email//
                        $html = "<!DOCTYPE html>";
                        $html .= "<html>";
                        $html .= "<head>";
                        $html .= "<meta charset='UTF-8'>";
                        $html .="</head>";
                        $html .="<body>";
                        $html .= '<img src="https://scv.edu.co/portal/wp-content/uploads/2020/11/logo-hotizontal.png"/>';
                        $html .="<div di='contenedor'>";
                        $html .= '<b><h2>Bienvenido <br> ¡Tú inscripción ha sido existosa!</b></h2><br>';
                        $html .= '<hr>';
                        $html .= '<ul>';
                        $html .= '<li> No Identidad:'.''.$buscar['identificacion'];
                        $html .= '<li> Nombre:'.' '.$buscar['nombre_estudiante'];
                        $html .= '<li> Apellido:'.' '.$buscar['apellido_estudiante'];
                        $html .= '<li> Fecha de nacimiento:'.' '.$buscar['fecha_nacimiento'];
                        $html .= '<li> No Teléfono:'.' '.$buscar['telefono_estudiante'];
                        $html .= '<li> No Celular:'.' '.$buscar['celular_estudiante'];
                        $html .= '<li> Ciudad:'.' '.$buscar['ciudad_estudiante'];
                        $html .= '<li> Direccíon:'.' '.$buscar['direccion_estudiante'];
                        $html .= '<li> Barrio:'.' '.$buscar['barrio_estudiante'];
                        $html .= '</ul>';
                        $html .= '<hr>';
                        $html .= '<ul>';
                        $html .= '<li> Sede:'.' '.$buscar['nombre_sede'];
                        $html .= '<li> Périodo inicio:'.' '.$buscar['periodo'];
                        $html .= '<li> Programa académico:'.' '.$buscar['nombre_programa'];
                        $html .= '<li> Horario:'.' '.$buscar['nombre_horario'];
                        $html .= '<li> Medio conocimiento de la oferta académica:'.' '.$buscar['origen_medio'];
                        $html .= '<li> Usuario:'.' '.$buscar['usuario_registra_inscripcion'];
                        $html .= '<li> Fecha de registro:'.' '.$buscar['fecha_inscripcion'];
                        $html .= '<li> Estado registro:'.' '.$buscar['estado_registro'];
                        $html .= '</ul>';
                        $html .= '<hr>';
                        $html .= 'A continuación detallaremos los conceptos que se incluyen en el pago de las mensualidades';
                        $html .= '<ul>';
                        $html .= '<li> Inscripción';
                        $html .= '<li> Seguro estudiantil';
                        $html .= '<li> Carnetización durante un año';
                        $html .= '</ul>';
                        $html .= 'https://www.scv.edu.co';
                        $html .= '<b><h3>Usa los siguientes medios de pagos para cancelar el valor de tu matricula </h3><br>';
                        $html .= '<img src="http://drive.google.com/uc?export=view&id=1cUA6Fhy9VtwoBlCcLsAEvSg6jo32MWF9"/>';
                        $html .= '</div>';
                        $html .= '</body>';
                        $html .= '</html>';
                        $mail->MsgHTML($html);
                        $mail->SetFrom('info@siiga.com.co', utf8_decode('Nueva Inscripción'));
                        $mail->Subject = utf8_decode("Bienvenido Nueva Inscripción");
                        $mail->AddAddress($buscar['email_estudiante']);  
                        $mail->addCC('admisiones1@scv.edu.co');  
                        $mail->IsHTML(true);
                        $mail->smtpConnect( array("ssl" => array("verify_peer" => false,
                                        "verify_peer_name" => false,
                                        "allow_self_signed" => true)));

                        if ($mail->Send()) {
                            $json = json_encode(array("success" => true, "Correo enviado satisfactoriamente"));     
                            }else{
                              $json=json_encode(array("success"=>false,"mensaje"=>$correo->ErrorInfo));
                            }

                    }else{

                        $json = json_encode(array("success"=>false, "mensaje"=>"Hubo un error al registrar al estudiante $txtRegistroNombreEstudiante"));
                    }
              
        
        }else{
        $json = json_encode(array("success"=>false, "mensaje"=>"Sr(a)".' '.$_SESSION['nombres'].' '." el estudiante que intenta inscribir se encuentra registrado en nuestra base de datos en el programa seleccionado, verifique por favor el programa que ha seleccionado!"));
        }
   
   break;
 //fin case para inscribir estudiantes

  case 'EditarInscripcion':
  
   $query=$i->EditarInscripcion($Eid_inscripcion,
                                $txtEidentificacion,
                                $txtEtipoidentificacion,
                                $txtEnombre,
                                $txtEapellido,
                                $txtEtelefono,
                                $txtEfechanacimiento,
                                $txtEbarrio,
                                $txtEdireccion,
                                $txtEciudad,
                                $txtEcolegio,
                                $txtEnivel,
                                $txtEgraduado,
                                $txtEultimoA,
                                $txtEultimoNivel,
                                $txtEestadocivil,
                                $txtEdiscapacidad,
                                $txtEmulticultura,
                                $txtEtiposangre,
                                $txtEhijos,
                                $txtEestrato,
                                $txtEtransporte,
                                $txtEzona,
                                $txtEocupacion,
                                $txtEeps,
                                $txtEemail,
                                $txtEcelular,                                 
                                $txtEnombreacudiente,
                                $txtEtipodocumento,
                                $txtEdocumentoacudiente,
                                $txtEnacimientoacudiente,
                                $txtEgeneroacudiente,
                                $txtEcelularacudiente,
                                $txtEparentesco);

                     if($query){
                        
                        $json = json_encode(array("success"=>true));                    
                    }else{

                        $json = json_encode(array("success"=>false, "mensaje"=>"Hubo un error al editar informacion del estudiante"));
                    }



   break;
   //case para generar la impresion de la ficha de inscripcion
   case 'GenerarInformacionEstudiante':
    if(isset($_POST['id_pdf'])){ $id_pdf =$_POST['id_pdf']; }

             $ficha = $i->GenerarInformacionEstudiante($id_pdf);
            
             $html =' <div style="padding:30px;">
                        <style>
                        td {
                             height: 30px;
                             border-bottom: 1px solid #ddd;
                             text-align: left;

                           }
                        table{
                              width:100%;
                            }
                        #firma{
                             border=0;
                          }
                        img{
                             width:100px;
                             height:70px;
                            }
                        </style>
                        <table>
                        <tr>
                        <td rowspan=4 style="border-bottom: 1px solid #ddd;">
                        <center><img src="\assets\images\logo-system-07.png"></center>
                        </td>
                        <td class="text-center" colspan=4><strong>Instituto Centro de Sistemas S.A.S</strong></td>
                        <tr>
                        <tr>
                        <td class="text-center" colspan=4><strong>INFORMACION ESTUDIANTE</strong></td>
                        </tr>
                        <td>Código:01</td>
                        <td>Versión:01</td>
                        <td>Fecha versión:05/06/2014</td>
                        <td>Pag:</td>
                        </table>
                        <br><br>
                        <table>
                        <td colspan="4">
                        <strong>INFORMACION PERSONAL</strong>
                        </td>
                        <tr>
                        <td>Nombres:</td>
                        <td>'. ucwords(strtolower($ficha['nombre_estudiante'])).'</td>
                        <td>Apellidos:</td>
                        <td>'.ucwords(strtolower($ficha['apellido_estudiante'])).'</td>
                        </tr>
                        <tr>
                        <td>identificacion:</td>
                        <td>'. $ficha['identificacion_estudiante'].'</td>
                        <td>Tipo identificacion:</td>
                        <td>'.ucwords(strtolower($ficha['nombre_tipo'])).'</td>
                        </tr>
                        <tr>
                        <td>Genero:</td>
                        <td>'. $ficha['genero'].'</td>
                        <td>Teléfono:</td>
                        <td>'.$ficha['telefono_estudiante'].'</td>
                        </tr>
                        <tr>
                        <td>Celular:</td>
                        <td>'. $ficha['celular_estudiante'].'</td>
                        <td>Correo electrónico:</td>
                        <td>'.$ficha['email_estudiante'].'</td>
                        </tr>
                        <tr>
                        <td>Dirección:</td>
                        <td>'.ucwords(strtolower($ficha['dir_estudiante'])).'</td>
                        <td>Lugar de Residencia:</td>
                        <td>'.ucwords(strtolower($ficha['lugar_residencia'])).'</td>
                        </tr>
                        <tr>
                        <td>Barrio:</td>
                        <td>'. ucwords(strtolower($ficha['barrio'])).'</td>
                        <td>Fecha de Nacimiento:</td>
                        <td>'.$ficha['fechanacimiento'].'</td>
                        </tr>
                         <tr>
                        <td>Lugar de Nacimiento:</td>
                        <td>'.ucwords(strtolower($ficha['lugarnacimiento'])).'</td>
                        <td>Tipo de sangre:</td>
                        <td>'.$ficha['tipo_sangre'].'</td>
                        </tr>
                        <tr>
                        <td>Fecha Incripción:</td>
                        <td>'.$ficha['fecha_registro'].'</td>
                        <td>Oferta educativa:</td>
                        <td>'.ucwords(strtolower($ficha['nombre_medio'])).'</td>
                        </tr>
                        <td>Sede - Horario:</td>
                        <td>'.ucwords(strtolower($ficha['nombre_sede'])).'-'.ucwords(strtolower($ficha['nombre_horario'])).'</td>
                        <td>Programa:</td>
                        <td>'.ucwords(strtolower($ficha['nombre_programa'])).'</td>
                        </table>
                        <table>
                        <tr>
                        <td colspan="4"><strong>INFORMACION ADICIONAL</strong></td><tr>
                        <tr>
                        <td>Expedición Doc:</td>
                        <td>'.ucwords(strtolower($ficha['lugar_expedicion'])).'</td>
                        <td>Eps:</td>
                        <td>'.ucwords(strtolower($ficha['eps'])).'</td>
                        </tr>
                        <tr>
                        <td> Estrato social:</td>
                        <td>'.$ficha['estrato'].'</td>
                        <td>Ars:</td>
                        <td>'.ucwords(strtolower($ficha['ars'])).'</td>
                        </tr>
                         <tr>
                        <td> Zona:</td>
                        <td>'.$ficha['zona'].'</td>
                        <td>Aseguradora:</td>
                        <td>'.ucwords(strtolower($ficha['aseguradora'])).'</td>
                        </tr>
                         <tr>
                        <td> Medio Transporte:</td>
                        <td>'.$ficha['medio_transporte'].'</td>
                        <td>Estado Civil:</td>
                        <td>'.ucwords(strtolower($ficha['estado_civil'])).'</td>
                        </tr>
                         <tr>
                        <td> Ocupación:</td>
                        <td>'.ucwords(strtolower($ficha['ocupacion'])).'</td>
                        <td> Nivel Formación:</td>
                        <td>'.ucwords(strtolower($ficha['nivel_formacion'])).'</td>
                        </tr>
                        </table>
                        <table>
                        <tr>
                        <td colspan=3>
                        <strong>INFORMACION ACADEMICA</strong></td></tr>
                        <tr>
                        <td>Institución</td>
                        <td>Título alcanzado</td>
                        <td>Año de Graduación</td>
                        </tr>
                        <tr>
                        <td>'.ucwords(strtolower($ficha['colegio'])).'</td>
                        <td>'.ucwords(strtolower($ficha['titulo'])).'</td>
                        <td>'.$ficha['anio'].'</td>
                        </tr>
                        </table>
                        <table>
                        <tr>
                        <td colspan=3>
                        <strong>INFORMACION FAMILIAR</strong></td></tr>
                        <tr>
                        <td>Nombre completo:</td>
                        <td>Teléfono</td>
                        <td>Parentesco</td>
                        </tr>
                        <tr>
                        <td>'.ucwords(strtolower($ficha['nombre_acudiente'].' '. $ficha['apellido_acudiente'])).'</td>
                        <td>'.$ficha['telefono_acudiente'].'</td>
                        <td>'.ucwords(strtolower($ficha['parentesco'])).'</td>
                        </tr>
                      </table>
                       <br><br><br><br><br>
                      <div style="text-align:center">
                      ___________________________________
                      <br>
                      '.$ficha['nombre_estudiante'].' '.$ficha['apellido_estudiante'].'
                      <br>
                      '.ucwords(strtolower($ficha['nombre_tipo'])).'<br>
                      '.$ficha['identificacion_estudiante'].'  <br>
                       <hr>
                       <table>
                       <tr>
                       <td style="text-align:left;">SystemSoft </td>
                       <td style="text-align:right;">Fecha Impresión:'.date('m-d-Y').'</td>
                       </tr>
                       </table>
                                            
                      </div>
                      </div>';
                       $_SESSION["html"] = $html;

    $json = json_encode($html);

  break;

//caso cargar las sedes academicas
case'CargarSedes':
    $sedes = $i->CargarSedes();
    $json= json_encode($sedes);
    break;

// caso cargar kas entidades de financiacion
case'CargarEntidadFinanciacion':   
    $entidades = $i->CargarEntidadFinanciacion();
    $json= json_encode($entidades);
    break;

//case cargar entidades modos de pago
case'CargarEntidadPorModoPago':
    if(isset($_GET['RmodoPago'])){
       $RmodoPago = $_GET['RmodoPago'];
       $entidades = $i->CargarEntidadPorModoPago($RmodoPago);
       $json= json_encode($entidades);
     }else if (isset($_GET['EmodoPago'])) {
       $EmodoPago = $_GET['EmodoPago'];
       $entidades = $i->CargarEntidadPorModoPago($EmodoPago);
       $json= json_encode($entidades);
    }
   break;

//caso cargar todos los pramas  
case'CargarTodosProgramas':
    $programas = $i->CargarTodosProgramas();
    $json= json_encode($programas);
    break;

//caso cargar programas por parametro de sede
case'CargarProgramas':
        $programas = $i->CargarProgramas($sedes);
        $json= json_encode($programas);
        break;

//caso cargar los programas ofertados en la inscripcion
case'CargarProgramasOferta':
        $CargarProgramasOferta = $i->CargarProgramasOferta($sedes,$periodos);
        $json= json_encode($CargarProgramasOferta);
        break;

// caso cargar los periodos de oferta
case 'CargarPeriodosOferta':
        $CargarPeriodosOferta = $i->CargarPeriodosOferta($sedes);
        $json= json_encode($CargarPeriodosOferta);
        break;

case 'CargarPeriodosConsulta':
      if(isset($_GET['sedes'])){       $sedes = $_GET['sedes'];}
       $CargarPeriodosConsulta = $i->CargarPeriodosConsulta($sedes);
       $json= json_encode($CargarPeriodosConsulta);
       break;



//caso cargar todos los horarios
case'CargarHorario':
        $horario = $i->CargarHorario();
        $json= json_encode($horario);
        break;

// caso cargar horarios por sedes, periodos y programas segun la oferta progeramada
case'CargarHorariosOferta':
        $horario = $i->CargarHorariosOferta($sedes, $periodos, $programas);
        $json= json_encode($horario);
        break;

//caso cargar los decuentos 
case'CargarDescuentos':
      $descuentos = $i->CargarDescuentos();
      $json = json_encode($descuentos);
      break;

//caso cargar todos los periodos
case 'CargarPeriodo':
      $periodo=$i->Cargarperiodo();
      $json=json_encode($periodo);
      break;


//caso buscar estudiantes registrados
case 'BuscarInfoEstudiantes':
    if(isset($_POST['txtRegistroIdentificacion'])){$txtRegistroIdentificacion = $_POST['txtRegistroIdentificacion']; }
$infoBus = $i->BuscarInfoEstudiantes($txtRegistroIdentificacion);
if($infoBus!=''){
            $nombre_estudiante      = $infoBus['nombre_estudiante'];
            $apellido_estudiante    = $infoBus['apellido_estudiante'];
            $tipo_identidad         = $infoBus['tipo_identificacionfk'];
            $telefono_estudiante    = $infoBus['telefono_estudiante'];
            $celular_estudiante     = $infoBus['celular_estudiante'];
            $fechanacimiento        = $infoBus['fecha_nacimiento'];
            $barrio_estudiante      = $infoBus['barrio_estudiante'];
            $direccion_estudiante   = $infoBus['direccion_estudiante'];
            $ciudad_estudiante      = $infoBus['ciudad_estudiante'];
            $id_colegiofk           = $infoBus['id_colegiofk'];
            $nombre_colegio         = $infoBus['nombre_colegio'];
            $email_estudiante       = $infoBus['email_estudiante'];
            $nivel_academico        = $infoBus['nivel_academico'];
            $ultimo_anio            = $infoBus['ultimo_anio'];
            $graduado               = $infoBus['graduado'];
            $ultimo_nivel_aprobado  = $infoBus['ultimo_nivel_aprobado'];
            $estado_civil           = $infoBus['estado_civil'];
            $discapacidad           = $infoBus['discapacidad'];
            $multicultura           = $infoBus['multicultura'];
            $tipo_sangre            = $infoBus['tipo_sangre'];                      
            $numero_hijo            = $infoBus['numero_hijo'];                        
            $estrato                = $infoBus['estrato'];                      
            $medio_transporte       = $infoBus['medio_transporte'];     
            $zona                   = $infoBus['zona'];    
            $ocupacion              = $infoBus['ocupacion'];   
            $eps                    = $infoBus['id_epsfk'];   

                       
$json = json_encode(array("success"=>true,
                          "nombre_estudiante" =>"$nombre_estudiante",
                          "apellido_estudiante" =>"$apellido_estudiante",
                          "tipo_identidad"=>"$tipo_identidad",
                          "telefono_estudiante"=>"$telefono_estudiante",
                          "celular_estudiante"=>"$celular_estudiante",
                          "fechanacimiento"=>"$fechanacimiento",
                          "barrio_estudiante"=>"$barrio_estudiante",
                          "direccion_estudiante"=>"$direccion_estudiante",
                          "ciudad_estudiante"=>"$ciudad_estudiante",
                          "id_colegiofk"=>"$id_colegiofk",
                          "email_estudiante"=>"$email_estudiante",
                          "nivel_academico"=>"$nivel_academico",
                          "graduado"=>"$graduado",
                          "ultimo_anio"=>"$ultimo_anio",
                          "ultimo_nivel_aprobado"=>"$ultimo_nivel_aprobado",
                          "estado_civil"=>"$estado_civil",
                          "discapacidad"=>"$discapacidad",
                          "multicultura"=>"$multicultura",
                          "tipo_sangre"=>"$tipo_sangre",
                          "numero_hijo"=>"$numero_hijo",
                          "estrato"=>"$estrato",
                          "medio_transporte"=>"$medio_transporte",
                          "zona"=>"$zona",
                          "eps"=>"$eps"));
                }else{
        $json = json_encode(array("success"=>false, "mensaje" =>"!identidad es valida!"));
  }
break;


//caso validar email estudiante si ya se encuentra registrado en la base de datos de inscripcion
case 'ValidarEmailEstudiante':

     if(isset($_POST['txtRegistroEmail'])){ $txtRegistroEmail = trim($_POST['txtRegistroEmail']); }
     
     $validar = $i->ValidarEmailEstudiante(strtolower($txtRegistroEmail));
     
     if ($validar !=''){

         $json=json_encode(array("success"=>true,"mensaje"=>"¡Email se encuentra registrado en la base de datos, ingrese un email diferente!"));
       
        }else{

       $json=json_encode(array("success"=>false,"mensaje"=>"!Email valido!")); 
     }
break;
//fin case


//realiza la busqueda de estudiantes inscrito para saber a que asesor corresponde
case 'BuscarInscritoMedioAsesor':

    if(isset($_POST['txtRegistroIdentificacion'])){$txtRegistroIdentificacion = $_POST['txtRegistroIdentificacion']; }

    $infoAsesor = $i->BuscarInscritoMedioAsesor($txtRegistroIdentificacion);

        $identificacion         = $infoAsesor['identificacion'];
        $nombre_estudiante      = $infoAsesor['nombre_estudiante'];
        $apellido_estudiante    = $infoAsesor['apellido_estudiante'];
        $origen_medio           = $infoAsesor['origen_medio'];
        $nombre_actividad       = $infoAsesor['nombre_actividad'];
        $fecha_inscripcion      = $infoAsesor['fecha_inscripcion'];

 if($infoAsesor !=''){

    if ($identificacion==$txtRegistroIdentificacion){
       $json = json_encode(array("success"=>true,
                            "identificacion" =>"$identificacion",
                            "nombre_estudiante" =>"$nombre_estudiante",
                            "apellido_estudiante" =>"$apellido_estudiante",
                            "origen_medio"=>"$origen_medio",
                            "nombre_actividad"=>"$nombre_actividad"));
                }else{

                   $json=json_encode(array("success"=>false,"mensaje"=>"¡Bienvenido nuevo estudiante!"));
 
     }
 }else{
     $json=json_encode(array("success"=>false,"mensaje"=>"¡Bienvenido nuevo estudiante!"));
 
 }



break;


//realiza la busqueda de estudiantes inscrito para saber poruqe medio de entrada ingreso
case 'BuscarInscritoMedioInterno':
 if(isset($_POST['txtRegistroIdentificacion'])){$txtRegistroIdentificacion = $_POST['txtRegistroIdentificacion']; }
 
 $infoInterno = $i->BuscarInscritoMedioInterno($txtRegistroIdentificacion);

 
 
                        $identificacion   = $infoInterno['identificacion'];
                        $nombre           = $infoInterno['nombre_estudiante'];
                        $apellido         = $infoInterno['apellido_estudiante'];
                        $origen           = $infoInterno['origen_medio'];
                        $nombre_actividad = $infoInterno['nombre_actividad'];
                        $fecha            = $infoInterno['fecha_inscripcion'];
                        $actividad        = $infoInterno['nombre_actividad'];

       if($identificacion ===$txtRegistroIdentificacion ){
                         $json = json_encode(array("success"=>true,
                                                    "identificacion" =>"$identificacion",
                                                    "nombre_estudiante" =>"$nombre",
                                                    "apellido_estudiante" =>"$apellido",
                                                    "origen_medio"=>"$origen",
                                                    "nombre_actividad"=>"$actividad"));
                 }else{
                $json=json_encode(array("success"=>false,"mensaje"=>"¡Bienvenido nuevo estudiante!"));
 
  }

break;





//realiza la busqueda de estudiantes inscrito
case 'BuscarInscritoTipoEntrada':
 if(isset($_POST['txtRegistroIdentificacion'])){$txtRegistroIdentificacion = $_POST['txtRegistroIdentificacion']; }
 
 $info = $i->BuscarInscritoTipoEntrada($txtRegistroIdentificacion);
 $registro_origen  = $info['registro_origen'];
 
  if($info!=''){
                     $json = json_encode(array("success"=>true,
                                               "registro_origen" =>"$registro_origen"));
                 }else{
                $json=json_encode(array("success"=>false,"registro_origen"=>"registro_origen"));
     }

   break;

//caso cargar los descuentos
/*case'BuscarInfoDescuentos':
 if(isset($_POST['RbuscarInfoDescuentos'])){$RbuscarInfoDescuentos = $_POST['RbuscarInfoDescuentos']; }
 if(isset($_POST['Rcostoprograma'])){$Rcostoprograma = $_POST['Rcostoprograma'];}

       $InfoDescuento = $i->BuscarInfoDescuentos($RbuscarInfoDescuentos);
       $TraerValorPrograma = $i->CostoPrograma($Rcostoprograma);
       $valorprograma = $TraerValorPrograma['costo_programa'];
       $descripcion = $InfoDescuento['concepto_descuento'];
       $porcentaje = $InfoDescuento['porcentaje_descuento'];
       $valornumericoporcentaje = substr("$porcentaje",0, -1);
      
       $totaldescuento =  (($valornumericoporcentaje * $valorprograma)/100);
       $totalpagar = ($valorprograma-$totaldescuento);

       if( $InfoDescuento['estado_descuento'] != 'off'){
                if($InfoDescuento != ''){
                  $json = json_encode(array("success"=>true, "html" =>"$descripcion",
                                             "html1" => " $porcentaje",
                                             "html2" =>"$valorprograma",
                                          "descuento" =>"$totaldescuento",
                                              "total"=>"$totalpagar"));
                }else{
                  $json = json_encode(array("success"=>false, "mensaje" =>"No hay información relaciona a ese descuento."));
            }
        }else{
          $json = json_encode(array("success"=>false, "mensaje" =>"Esté descuento, ya no se encuentra disponible."));
       }
   break;*/

//fin case
  

//case guadar inscripcion a programa academico
case'InscripcionPrograma':
    if(isset($_POST['Rid_inscripcion'])){ $Rid_inscripcion = $_POST['Rid_inscripcion'];}
    if(isset($_POST['Rfolio'])){ $Rfolio = $_POST['Rfolio'];}
    if(isset($_POST['RentidadFinanciacion'])){ $RentidadFinanciacion = $_POST['RentidadFinanciacion'];}
    if(isset($_POST['RvalorPrograma'])){ $RvalorPrograma = $_POST['RvalorPrograma']; }
    if(isset($_POST['RvalorPension'])){$RvalorPension = $_POST['RvalorPension'];}
    if(isset($_POST['RvalorProgramaDes'])){ $RvalorProgramaDes = $_POST['RvalorProgramaDes']; }
    if(isset($_POST['RvalorPensionDes'])){$RvalorPensionDes = $_POST['RvalorPensionDes'];}
    if(isset($_POST['Rnticket'])){ $Rnticket = $_POST['Rnticket'];}
    if(isset($_POST['Rvalorticket'])){ $Rvalorticket = $_POST['Rvalorticket'];}
    if(isset($_POST['Rcc'])){$Rcc = $_POST['Rcc'];}
    if(isset($_POST['Rdiploma'])){$Rdiploma = $_POST['Rdiploma'];}
    if(isset($_POST['Racta'])){ $Racta = $_POST['Racta'];}
    if(isset($_POST['Rcertificado'])){ $Rcertificado = $_POST['Rcertificado'];}
    if(isset($_POST['Robs'])){ $Robs = $_POST['Robs'];}
    if(isset($_POST['Rcurso'])){ $Rcurso = $_POST['Rcurso'];}
     // Registrar estudiante en un programa academico
   
    $validar=$i->ValidarTicketPago($Rnticket,$RentidadFinanciacion);
   
    if ($validar==''){
    $query = $i->InscripcionPrograma($Rid_inscripcion,
                                     $Rfolio,
                                     $RentidadFinanciacion,
                                     $RvalorPrograma,
                                     $RvalorPension,
                                     $RvalorProgramaDes,
                                     $RvalorPensionDes,
                                     $Rnticket,
                                     $Rvalorticket,
                                     $Rdiploma,
                                     $Rcc,
                                     $Racta,
                                     $Rcertificado,
                                     $Robs
                                   );

         //cambiar el estado a matriculado
        $estado=$i->CambiarEstadoEstudiante($Rid_inscripcion);
       // $Rid_inscripcion = $validacion['id_inscripcionfk'];
     if ($query){
         $matricurso = $i->MatriculaCurso($Rid_inscripcion,$Rcurso);  
         
         //enviar emial a estudiante notificacion de matricula
           
         $info=$i->EnviarEmailMatricula($Rid_inscripcion);
        if ($info!=''){
            $html = "<!DOCTYPE html>";
            $html .= "<html>";
            $html .= "<head>";
            $html .="<body>";
            $html .= '<img src="https://scv.edu.co/portal/wp-content/uploads/2020/11/logo-hotizontal.png"/>';
            $html .= 'Hola:'.' '.'<b>'.$info['nombre_estudiante'].' '.$info['apellido_estudiante'].'</b><br>';
            $html .= 'Bienvenido a la familia <b> SYSTEMISTA </b> tu estado es actual es <b> MATRICULADO </b><br>';
            $html .= 'Cada mes recibirás notificación en tu email del módulo programado<br>';
            $html .= '<hr>';
            $html .= '<ul>';
            $html .= '<li>Código curso:'.' '.$info['codigo_curso'];
            $html .= '<li>Périodo Inicio:'.' '.$info['periodo'];
            $html .= '<li>Programa académico:'.' '.$info['nombre_programa'];
            $html .= '<li>Horario:'.' '.$info['nombre_horario'].' / '.$info['dia_horario'];
            $html .= '<li>Sede de atención:'.' '.$info['nombre_sede'];
            $html .= '<li>Fecha Matricula:'.' '.$info['fecha_matricula_curso'];
            $html .= '</ul>';
            $html .= '<hr>';    
            $html .= 'Conocozca más de nuestra institución visitando nuestra págna web https://www.scv.edu.co<br>';
            $html .= '<b><h3>Usa los siguientes canales para el pago de tus pensiones.</h3><br>';
            $html .= '<img src="http://drive.google.com/uc?export=view&id=1cUA6Fhy9VtwoBlCcLsAEvSg6jo32MWF9"/>';
            $html .= '</body>';
            $html .= '</html>';
            $mail->MsgHTML($html);
            $mail->SetFrom('info@scv.edu.co', utf8_decode('Servicio eduativo'));
            $mail->Subject = utf8_decode("Nuevo Matricula SYSTEM CENTER"." - ".$info['identificacion']);
            $mail->AddAddress($info['email_estudiante']);  
            $mail->addCC('coordgeneral1@scv.edu.co');  
            $mail->IsHTML(true);
            $mail->smtpConnect( array("ssl" => array("verify_peer" => false,
                                                     "verify_peer_name" => false,
                                                     "allow_self_signed" => true)));
            if ($mail->Send()) {
               $json = json_encode(array("success" => true, "mensaje"=>"Matricula Realizada exiosamente"));     
               }else{
              $json=json_encode(array("success"=>false,"mensaje"=>$info['email_estudiante']->ErrorInfo));
             }
            }else{
              $json = json_encode(array("success"=>false, "mensaje"=>"No se pudo enviar el email"));   
          }
          }else{
           $json = json_encode(array("success"=>false, "mensaje"=>"Hubo un error al registrar al estudiante"));
        }
     }else{
        $json = json_encode(array("success"=>false, "mensaje"=>"El número del ticket de pago corresponde a un pago registrado anteriormente, verifique por favor !"));

        }




    break;
//fin case


//envio de email a estudiante matriculado en el curso notificando el modulo programado
 case 'BusquedaCargaAcademica':
         if(isset($_POST['Cperiodo'])){  $idperiodo   = $_POST['Cperiodo'];}         
         if(isset($_POST['Rcurso'])){    $idcurso     = $_POST['Rcurso'];}
         if(isset($_POST['Cemail'])){    $txtemail    = $_POST['Cemail'];}
         if(isset($_POST['Cnombre'])){   $txtnombre    = $_POST['Cnombre'];}
         if(isset($_POST['Capellido'])){ $txtapellido  = $_POST['Capellido'];}

        $carga=$i->BusquedaCargaAcademica($idcurso,$idperiodo);
        if ($carga!=''){
         $json = json_encode(array("success"=>true, "mensaje"=>"email encontrado"));   
          $html = "<!DOCTYPE html>";
                 $html .= "<html>";
                 $html .= "<head>";
                 $html .="<body>";
                 $html .= '<img src="https://scv.edu.co/portal/wp-content/uploads/2020/11/logo-hotizontal.png"/>';
                 $html .= 'Hola:'.' '.'<b>'.$txtnombre.' '.$txtapellido.'</b><br>';
                 $html .= 'Bienvenido a la familia <b> SYSTEMISTA </b> tu estado es actual es <b> MATRICULADO </b><br>';
                 $html .= 'La siguiente información corresponde a la carga académica del périodo'.' '.$carga['periodo'].'<br>';
                 $html .= 'Cada mes recibirás notificación en tu email del módulo programado<br>';
                 $html .= '<hr>';
                 $html .= '<ul>';
                 $html .= '<li>Código curso:'.' '.$carga['codigo_curso'];
                 $html .= '<li>Périodo académico:'.' '.$carga['periodo'];
                 $html .= '<li>Módulo programado:'.' '.$carga['nombre_modulo'];
                 $html .= '<li>Programa académico:'.' '.$carga['nombre_programa'];
                 $html .= '<li>Horario:'.' '.$carga['nombre_horario'].'  '.$carga['dia_horario'];
                 $html .= '<li>Sede de atención:'.' '.$carga['nombre_sede'];
                 $html .= '<li>Docente programado:'.' '.$carga['nombre_docente'].' '.$carga['apellido_docente'];
                 $html .= '<li>Ambiente de aprendizaje:'.' '.$carga['nombre_ambiente'];
                 $html .= '<li>Link grupo whatsaap:'.' '.$carga['link_whatsaap_curso'];
                 $html .= '<li>fecha carga:'.' '.$carga['fecha_carga'];
                 $html .= '<li>Creado por:'.' '.$carga['creado_por'];
                 $html .= '</ul>';
                 $html .= 'Use el link del grupo de whatsaap para estar en contacto con el docente programado<br>';
                 $html .= '<hr>';    
                 $html .= 'Conocozca más de nuestra institución visitando nuestra págna web https://www.scv.edu.co<br>';
                 $html .= '<br>';  
                 $html .= '<b><h3>Recuerda puedes usar los siguientes canales para el pago de tus pensiones.</h3><br>';
                 $html .= '<img src="http://drive.google.com/uc?export=view&id=1cUA6Fhy9VtwoBlCcLsAEvSg6jo32MWF9"/>';
                 $html .= '</body>';
                 $html .= '</html>';
                 $mail->MsgHTML($html);
                 $mail->SetFrom('info@scv.edu.co', utf8_decode('Servicio eduativo'));
                 $mail->Subject = utf8_decode("Nuevo módulo programado SYSTEM CENTER");
                 $mail->AddAddress($txtemail);  
                 $mail->addCC('coordgeneral1@scv.edu.co');  
                 $mail->IsHTML(true);
                 $mail->smtpConnect( array("ssl" => array("verify_peer" => false,
                                                          "verify_peer_name" => false,
                                                          "allow_self_signed" => true)));
                 if ($mail->Send()) {
                    $json = json_encode(array("success" => true, "Correo enviado satisfactoriamente".$carga['nombre_ambiente']));     
                    }else{
                   $json=json_encode(array("success"=>false,"mensaje"=>$txtemail->ErrorInfo));
                  }
            }else{
           $json = json_encode(array("success"=>false, "mensaje"=>"No encontrado para envio de email"));   
        }
       
 break;


// generar volante de inscripcion para el pago de matricula
case 'GenerarVolantePago':
   if(isset($_POST['id_pdf'])){$id_pdf =$_POST['id_pdf'];}
           $volante = $i->GenerarVolantePago($id_pdf);
            
             $html =' <div style="padding:30px;">
                        <style>
                        td {
                             height: 30px;
                             border: 1px solid #ddd;
                             text-align: left;
                             padding-left:5px;
                           }
                       
                        table{
                              width:100%;
                              border:1;
                            }
                       
                        #firma{
                             border=0;
                          }
                       
                        img{
                             width:90px;
                             height:70px;
                            }
                        </style>
                        <table id="cabeza">
                        <tr>
                        <td>
                        <center><img src="assets\images\logo-system-07.png"></center>
                        </td>
                        <td class="text-center" rowspan=4><strong>COMPROBANTE DE INSCRIPCION</strong></td>
                        <td style="text-align:center">Codigo: FO-AD-006 <br> Fecha de Vigencia <br> 22-09-2018 <br> Vesión: 4 </td>
                       </table>
                        <br><br>
                       
                        <table>
                        <td>Número Inscripción:</td>
                        <td>'.$volante['id_inscripcion_programa'].'</td>
                        <tr>
                        <td>Fecha:</td><td>'.date('m-d-Y').'</td>
                        <td>Medio:</td><td>'.ucwords(strtolower($volante['nombre_medio'])).'</td>
                        <td>Valor:</td><td>'.number_format($volante['total_pago']).'</td>
                        </tr>
                        <td colspan="2">Nombre Completo:</td><td colspan="4">'.ucwords(strtolower($volante['nombre_estudiante'].' '.$volante['apellido_estudiante'])).'</td>
                        
                        <tr>
                        <td colspan="2">Programa:</td><td colspan="4">'.ucwords(strtolower($volante['nombre_programa'])).'</td>
                        </tr>
                        <td>Tipo Pago:</td><td>'.ucwords(strtolower($volante['modo_pago'])).'</td>
                        <td>Entidad:</td><td colspan="3">'.ucwords(strtolower($volante['nombre_financia'])).'</td>
                         <tr>
                        <td>Mes Perido-Inicio:</td><td></td>
                        <td>Sede:</td><td colspan="3">'.ucwords(strtolower($volante['nombre_sede'])).'</td>
                        </tr>
                        <tr>
                        <td>Fecha Ingreso:</td><td></td>
                        <td>Horario:</td><td colspan="3">'.$volante['nombre_horario'].'</td>
                        </tr>
                        <tr>
                        <td>Dia clases:</td><td colspan="5"></td>
                        </tr>
                        <tr>
                        <td>Secretaria:</td><td colspan="2"></td>
                        <td>Docente:</td><td colspan="2"></td>
                        </tr>
                        </table>
                       </div>';
                    $_SESSION["html"] = $html;

    $json = json_encode($html);
   break;

case 'VerInformacionInscrito':
      $IDinscripcion=$_GET['IDinscripcion'];
      $inscrito=$i->VerInformacionInscrito($IDinscripcion);
      
    /*  $nombre_estudiante=$inscrito['nombre_estudiante'];
      $apellido_estudiante=$inscrito['apellido_estudiante'];
      $nombre_programa=$inscrito['nombre_programa'];
      $nombre_descuento=$inscrito['nombre_descuento'];
      $total_carrera=$inscrito['total_carrera'];
      $total_descuento=$inscrito['total_descuento'];
      $total_pago=$inscrito['total_pago'];
      $nombre_horario=$inscrito['nombre_horario'];
      $modo_pago=$inscrito['modo_pago'];

      $json = json_encode(array("success"=>true, "nombre_estudiante" =>"$nombre_estudiante",
                                                  "apellido_estudiante" => " $apellido_estudiante",
                                                  "nombre_programa" =>"$nombre_programa",
                                                  "nombre_descuento" =>"$nombre_descuento",
                                                  "total_carrera" =>"$total_carrera",
                                                  "total_descuento" =>"$total_descuento",
                                                  "total_pago"=>"$total_pago",
                                                  "nombre_horario"=>"$nombre_horario",
                                                  "modo_pago"=>"$modo_pago",
                                                ));*/

      $json=json_encode($inscrito);                                          
      break;


      case 'GuardarInscripcion':
      $idprograma =$_POST['txtRegistroPrograma'];
      $identificacion=trim($txtRegistroIdentificacion);

      $validar=$i->ValidarInscripcionPrograma($identificacion,$idprograma);
      
      if ($validar==''){
                   $query=$i->GuardarInscripcion( $txtRegistroIdentificacion,
                                                    $txtRegistroTipoIdentificacion,
                                                    $txtRegistroNombreEstudiante,
                                                    $txtRegistroApellidoEstudiante,
                                                    $txtRegistroEmail,
                                                    $txtRegistroCelular,
                                                    $txtRegistroTelefono,
                                                    $txtRegistroFechaNacimiento,
                                                    $txtRegistroBarrio,
                                                    $txtRegistroDireccion,
                                                    $txtRegistroCiudad,
                                                    $txtRegistroColegio,
                                                    $txtRegistroNivel,
                                                    $txtRegistroGraduado,
                                                    $txtRegistroUltimoA,
                                                    $txtRegistroUltimoNivel,
                                                    $txtRegistroEstadoCivil,
                                                    $txtRegistroDiscapacidad,
                                                    $txtRegistroMulticultura,
                                                    $txtRegistroTipoSangre,
                                                    $txtRegistroHijos,
                                                    $txtRegistroEstrato,
                                                    $txtRegistroTransporte,
                                                    $txtRegistroZona,
                                                    $txtRegistroOcupacion,
                                                    $txtRegistroEps,
                                                    $txtRegistroSede,
                                                    $txtRegistroPeriodo,
                                                    $txtRegistroPrograma,
                                                    $txtRegistroHorario,
                                                    $txtRegistroMedio,
                                                    $txtRegistroConvenio,
                                                    $txtRegistroOrigen,
                                                    $txtRegistroAcudiente,
                                                    $txtRegistroTipoDocumento,
                                                    $txtRegistroDocumentoAcudiente,
                                                    $txtRegistroNacimientoAcudiente,
                                                    $txtRegistroGeneroAcudiente,
                                                    $txtRegistroCelularAcudiente,
                                                    $txtRegistroParentescoAcudiente,
                                                    $txtpassword_estudiante,                                           
                                                    $txtRegistroPerfil);
                            //$i->InsertarCiudades($txtCiudadResidencia);

                    if($query){
                        
                        $json = json_encode(array("success"=>true));                    
                    }else{

                        $json = json_encode(array("success"=>false, "mensaje"=>"Hubo un error al registrar al estudiante $txtRegistroNombreEstudiante"));
                    }
              
        
        }else{
        $json = json_encode(array("success"=>false, "mensaje"=>"El se  encuentra registrado en nuestra base de datos en el programa seleccionado, verifique por favor el programa que ha seleccionado!"));
        }
   
   break;

 


   case 'GuardarColegio':

    if(isset($_POST['ncolegio'])){ $txtnomcolegio = $_POST['ncolegio']; } 
    
     $sql=$i->GuardarColegio($txtnomcolegio);
        if ($sql != ''){
                $json = json_encode(array("success"=>true, "mensaje"=>"Registrado OK"));
             }else{
                $json=json_encode(array("success"=>false, "mensaje"=>"No se guardo el registro"));

            }

     break;

   case 'GuardarEps':
   if(isset($_POST['neps'])){ $txtnomeps  =  $_POST['neps']; }
   $sql=$i->GuardarEps($txtnomeps);
   if ($sql != ''){
                $json = json_encode(array("success"=>true, "mensaje"=>"Registrdo OK"));
   }else{
          $json=json_encode(array("success"=>false, "mensaje"=>"No se guardo el registro"));

   }

   break;


   case 'GuardarFoto':

   if(isset($_POST['Fid_inscripcion'])){                $Fid_inscripcion = $_POST['Fid_inscripcion']; }
   if(isset($_POST['Foto'])){                           $Foto = $_POST['Foto']; }

    $sql=$i->GuardarFoto($Fid_inscripcion,$Foto);

   if ($sql != ''){
                $json = json_encode(array("success"=>true, "mensaje"=>"Registrado OK"));
   }else{
          $json=json_encode(array("success"=>false, "mensaje"=>"No se guardo el registro"));

   }

   break;


//caso para contar los estudiantes matriculados
case'ContarMatriculados':
        $res = $i->ContarMatriculados();
        $cantidad=$res['cantidad'];
      
        if ($res !=''){
            $json = json_encode(array("success"=>true, "cantidad"=>"$cantidad"));
        }
        break;


//caso para contar los estudiantes matriculados
case'ContarInscritos':
        $res = $i->ContarInscritos();
        $cantidad=$res['cantidad'];
        if ($res !=''){
            $json = json_encode(array("success"=>true, "cantidad"=>"$cantidad"));
        }
        break;


//caso para contar los estudiantes matriculados
case'ContarEliminados':
        $res = $i->ContarEliminados();
        $cantidad=$res['cantidad'];
        if ($res !=''){
            $json = json_encode(array("success"=>true, "cantidad"=>"$cantidad"));
        }
        break;


//caso para contar los con documentos pendientes
case'ContarDocumentosPendientes':
        $res = $i->ContarDocumentosPendientes();
        $cantidad=$res['cantidad'];
        if ($res !=''){
            $json = json_encode(array("success"=>true, "cantidad"=>"$cantidad"));
        }
        break;



case 'listarDocumentosPendientes':
   $tabla = $i->listarDocumentosPendientes();   

    $j=1;
        foreach($tabla as $datos => $data){

                   if ($data['doc_diploma'] == 'false') { 
                            $diploma = "<span title='Diploma de grado' class='label label-danger xs'>NO</span>";
                        } else {
                            $diploma = "<span title='Diploma de grado' class='label label-success xs'>SI</span>";
                        }

                if ($data['doc_cedula'] == 'false') {
                    $cedula = "<span title='Documento identidad' class='label label-danger xs'>NO</span>";
                     }else{
                     $cedula = "<span title='Documento identidad'  class='label label-success xs'>SI</span>";
                    }

                if ($data['doc_ti'] == 'false') {
                    $ti = "<span title='Tarjeta de identidad' class='label label-danger xs'>NO</span>";
                    } else {
                    $ti = "<span title='Tarjeta de identidad' class='label label-success xs'>SI</span>";
                    }

                if ($data['doc_acta'] == 'false') {
                     $acta = "<span title='Acta de grado' class='label label-danger xs'>NO</span>";
                     } else {
                     $acta = "<span title='Acta de grado' class='label label-success xs'>SI</span>";
                  }
                
                if ($data['doc_certificado'] == 'false') {
                    $certificado = "<span title='Certificado de estudio' class='label label-danger xs'>NO</span>";
                    } else {
                     $certificado = "<span title='Certificado de estudio' title='Acta de grado' class='label label-success xs'>SI</span>";
                   }

         
               
            $editar = '<button type="button" class="btn btn-primary btn-xs  fa fa-pencil" title="Enviar Email"  data-toggle="modal"    data-target="tooltip"  onclick="CargarActualizarDocumento('.$data['id_matricula'].',
                           \''.$data['identificacion'].'\',
                           \''.$data['nombre_estudiante'].'\', 
                           \''.$data['apellido_estudiante'].'\', 
                           \''.$data['doc_diploma'].'\', 
                           \''.$data['doc_cedula'].'\', 
                           \''.$data['doc_acta'].'\', 
                           \''.$data['doc_certificado'].'\');"></button>';


             $email= '<button type="button" class="btn btn-success btn-xs fa fa-envelope-open-o" title="Enviar Email" data-toggle="modal" 
            onclick="CargarModalEnviarEmailDocumento('.$data['id_matricula'].')"></button>';

            $opcion = $editar .' '. $email;

                   array_push($table['data'], array($j,
                                                   $data['identificacion'],
                                                   $data['apellido_estudiante'],
                                                   $data['nombre_estudiante'],
                                                   $data['celular_estudiante'],
                                                   $data['email_estudiante'],
                                                   $diploma,
                                                   $cedula,
                                                   $acta,
                                                   $certificado,                                  
                                                   $opcion));
            $j++;
        }
        $json = json_encode($table);
break;



case 'ActualizarDocumentosMatricula':
   $txtEidmatricula =$_POST['txtEidmatricula'];
   $Ecc         =$_POST['Ecc'];
   $Ediploma    =$_POST['Ediploma'];
   $Eacta       =$_POST['Eacta'];
   $Ecertificado =$_POST['Ecertificado'];
  // $Eti          =$_POST['Eti'];

   $query=$i->ActualizarDocumentosMatricula($txtEidmatricula,$Ediploma,$Ecc,$Eacta,$Ecertificado );

                     if($query){
                        
                        $json = json_encode(array("success"=>true,"mensaje"=>"Documentos actualizado"));                    
                    }else{

                        $json = json_encode(array("success"=>false, "mensaje"=>"Error en la actualización"));
                    }
 break;


//funcion para el envio del email de recordatorio de documentos faltantes
case 'EnviarEmailDocumentosFaltantes':
         if(isset($_POST['txtidmatricula'])){  $txtidmatricula   = $_POST['txtidmatricula'];}         
        
         $info=$i->EnviarEmailDocumentosFaltantes($txtidmatricula);
         if ($info['doc_diploma']=='true'){$diploma="Entregado";}else{$diploma='Por Entregar';}
         if ($info['doc_acta']=='true'){$acta="Entregado";}else{$acta='Por Entregar';}
         if ($info['doc_cedula']=='true'){$cedula="Entregado";}else{$cedula='Por Entregar';}
        // if ($info['doc_ti']=='true'){$ti="Entregado";}else{$ti='Por Entregar';}
         if ($info['doc_certificado']=='true'){$certificado="Entregado";}else{$certificado='Por Entregar';}
         $txtemail=$info['email_estudiante'];
          
         if ($info!=''){
                     
          
         $html = "<!DOCTYPE html>";
                 $html .= "<html>";
                 $html .= "<head>";
                 $html .="<body>";
                 $html .= '<img src="https://scv.edu.co/portal/wp-content/uploads/2020/11/logo-hotizontal.png"/>';
                 $html .= 'Hola:'.' '.'<b>'.$info['nombre_estudiante'].' '.$info['apellido_estudiante'].'</b><br>';
                 $html .= 'Estudiante en el programa'.' '.'<b>'.$info['nombre_programa'].'-'.$info['nombre_horario'].'-'.$info['dia_horario'].'</b><br>';
                 $html .= 'Para el proceso de ADMISIÓN es de gran importancia mantener tu documentación al día '.'<br>';
                 $html .= 'Queremos recordarte que hemos encontrado en nuestra base de datos documentos por entregar.<br>';
                 $html .= 'Relacionamos a continuación cúales documentos estan por entregar al proceso de admisión.<br>';
                 $html .= '<hr>';
                 $html .= '<ul>';
                 $html .= '<li>Copia Diploma:'.' '.$diploma;
                 $html .= '<li>Acta de grado:'.' '.$acta;
                 $html .= '<li>Copia documento de Identidad:(CC, CE u otro)'.' '.$cedula;
                 $html .= '<li>Certificado de Estudios:'.' '.$certificado;
                 $html .= '<li>Usuario quíen matricula:'.' '.$info['usuario_registra_matricula'];
                 $html .= '</ul>';
                 $html .= '<br>';  
                 $html .= '<b><h3>Recuerda puedes usar los siguientes canales para el pago de tus pensiones.</h3><br>';
                 $html .= '<img src="http://drive.google.com/uc?export=view&id=1cUA6Fhy9VtwoBlCcLsAEvSg6jo32MWF9"/>';
                 $html .= 'Estaremos atento a la entrega de los documentos faltantes';
                 $html .= '</body>';
                 $html .= '</html>';
                 $mail->MsgHTML($html);

                 $mail->SetFrom('info@siiga.com.co', utf8_decode('Servicio eduativo'));
                 $mail->Subject = utf8_decode("Recordatorio Documentos faltantes SYSTEM CENTER");
                 $mail->AddAddress($txtemail);  
                 $mail->addCC('admisiones1@scv.edu.co');  
                 $mail->IsHTML(true);
                 $mail->smtpConnect( array("ssl" => array("verify_peer" => false,
                                                          "verify_peer_name" => false,
                                                          "allow_self_signed" => true)));
                 if ($mail->Send()) {
                    $json = json_encode(array("success" => true, "Correo enviado satisfactoriamente"));     
                    }else{
                   $json=json_encode(array("success"=>false,"mensaje"=>$txtemail->ErrorInfo));
                  }
                  
    
        }else{
           $json = json_encode(array("success"=>false, "mensaje"=>"No encontrado para envio de email"));   
        }
         
       
 break;

 //funcion para el envio de email matricula del estudiante

 //funcion para el envio del email de recordatorio de documentos faltantes
case 'EnviarEmailMatricula':
  if(isset($_POST['Rid_inscripcion'])){  $txtideinscripcion   = $_POST['Rid_inscripcion'];}         
 
  $info=$i->EnviarEmailMatricula($txtideinscripcion);
  
  if ($info!=''){
    $json = json_encode(array("success"=>true, "mensaje"=>"email envidado"));   
     $html = "<!DOCTYPE html>";
            $html .= "<html>";
            $html .= "<head>";
            $html .="<body>";
            $html .= '<img src="https://scv.edu.co/portal/wp-content/uploads/2020/11/logo-hotizontal.png"/>';
            $html .= 'Hola:'.' '.'<b>'.$info['nombre_estudiante'].' '.$info['apellido_estudiante'].'</b><br>';
            $html .= 'Bienvenido a la familia <b> SYSTEMISTA </b> tu estado es actual es <b> MATRICULADO </b><br>';
            $html .= 'Cada mes recibirás notificación en tu email del módulo programado<br>';
            $html .= '<hr>';
            $html .= '<ul>';
            $html .= '<li>Código curso:'.' '.$info['codigo_curso'];
            $html .= '<li>Périodo Inicio:'.' '.$info['periodo'];
            $html .= '<li>Programa académico:'.' '.$info['nombre_programa'];
            $html .= '<li>Horario:'.' '.$info['nombre_horario'].' / '.$info['dia_horario'];
            $html .= '<li>Sede de atención:'.' '.$info['nombre_sede'];
            $html .= '<li>Fecha Matricula:'.' '.$info['fecha_matricula_curso'];
            $html .= '</ul>';
            $html .= '<hr>';    
            $html .= 'Conocozca más de nuestra institución visitando nuestra págna web https://www.scv.edu.co<br>';
            $html .= '<hr>';  
            $html .= '<br>';  
            $html .= '<b><h3>Recuerda puedes usar los siguientes canales para el pago de tus pensiones.</h3><br>';
            $html .= '<img src="http://drive.google.com/uc?export=view&id=1cUA6Fhy9VtwoBlCcLsAEvSg6jo32MWF9"/>';
            $html .= '</body>';
            $html .= '</html>';
            $mail->MsgHTML($html);
            $mail->SetFrom('info@scv.edu.co', utf8_decode('Servicio eduativo'));
            $mail->Subject = utf8_decode("Nuevo Matricula SYSTEM CENTER"." - ".$info['identificacion']);
            $mail->AddAddress($info['email_estudiante']);  
            $mail->addCC('coordgeneral1@scv.edu.co');  
            $mail->IsHTML(true);
            $mail->smtpConnect( array("ssl" => array("verify_peer" => false,
                                                     "verify_peer_name" => false,
                                                     "allow_self_signed" => true)));
            if ($mail->Send()) {
               $json = json_encode(array("success" => true, "Correo enviado satisfactoriamente".$info['email_estudiante']));     
               }else{
              $json=json_encode(array("success"=>false,"mensaje"=>$info['email_estudiante']->ErrorInfo));
             }
       }else{
      $json = json_encode(array("success"=>false, "mensaje"=>"No se pudo enviar el email"));   
   }

break;



//caso para la actualizar iformacion de la inscripcion, sede, periodo de inicio, programa, hoarario, convenio
case 'ActualizarInscripcion':
   if(isset($_POST['txtEidinscripcion'])){      $txtEidinscripcion=$_POST['txtEidinscripcion'];}   
   if(isset($_POST['txtERegistroPeriodo'])){    $txtERegistroPeriodo=$_POST['txtERegistroPeriodo'];}
   if(isset($_POST['txtERegistroSede'])){       $txtERegistroSede=$_POST['txtERegistroSede'];}   
   if(isset($_POST['txtERegistroPrograma'])){   $txtERegistroPrograma=$_POST['txtERegistroPrograma'];}    
   if(isset($_POST['txtERegistroHorario'])){    $txtERegistroHorario=$_POST['txtERegistroHorario'];}     
   if(isset($_POST['txtERegistroConvenio'])){   $txtERegistroConvenio=$_POST['txtERegistroConvenio'];}  
    
   $query=$i->ActualizarInscripcion($txtEidinscripcion,$txtERegistroPeriodo,$txtERegistroSede,$txtERegistroPrograma,$txtERegistroHorario, $txtERegistroConvenio);

                     if($query){
                        
                        $json = json_encode(array("success"=>true,"mensaje"=>"inscripción actualizada"));                    
                    }else{

                        $json = json_encode(array("success"=>false, "mensaje"=>"Error en la actualización"));
                    }
 break;


 //caso para la actualizar informacion de la inscripcion, nombres, direccion, telefono, etc
case 'ActualizarInformacionInscripcion':
   if(isset($_POST['txtREidinscripcion'])){       $txtREidinscripcion=$_POST['txtREidinscripcion'];}   
   if(isset($_POST['txtREidentificacion'])){      $txtREidentificacion=$_POST['txtREidentificacion'];}
   if(isset($_POST['txtREtipoidentificacion'])){  $txtREtipoidentificacion=$_POST['txtREtipoidentificacion'];}  
   if(isset($_POST['txtREnombre'])){              $txtREnombre=$_POST['txtREnombre'];}
   if(isset($_POST['txtREapellido'])){            $txtREapellido=$_POST['txtREapellido'];}    
   if(isset($_POST['txtREemail'])){               $txtREemail=$_POST['txtREemail'];}     
   if(isset($_POST['txtREcelular'])){             $txtREcelular=$_POST['txtREcelular'];}  
   if(isset($_POST['txtREtelefono'])){            $txtREtelefono=$_POST['txtREtelefono'];}
   if(isset($_POST['txtREfechanacimiento'])){     $txtREfechanacimiento=$_POST['txtREfechanacimiento'];}
   if(isset($_POST['txtREbarrio'])){              $txtREbarrio=$_POST['txtREbarrio'];}
   if(isset($_POST['txtREdireccion'])){           $txtREdireccion=$_POST['txtREdireccion'];}
   if(isset($_POST['txtREciudad'])){              $txtREciudad=$_POST['txtREciudad'];}
   if(isset($_POST['txtREcolegio'])){             $txtREcolegio=$_POST['txtREcolegio'];}
   if(isset($_POST['txtREnivel'])){               $txtREnivel=$_POST['txtREnivel'];}
   if(isset($_POST['txtREgraduado'])){            $txtREgraduado=$_POST['txtREgraduado'];}
   if(isset($_POST['txtREultimoA'])){             $txtREultimoA=$_POST['txtREultimoA'];}
   if(isset($_POST['txtREultimoNivel'])){         $txtREultimoNivel=$_POST['txtREultimoNivel'];}
   if(isset($_POST['txtREestadocivil'])){         $txtREestadocivil=$_POST['txtREestadocivil'];}
   if(isset($_POST['txtREdiscapacidad'])){        $txtREdiscapacidad=$_POST['txtREdiscapacidad'];}
   if(isset($_POST['txtREmulticultura'])){        $txtREmulticultura=$_POST['txtREmulticultura'];}
   if(isset($_POST['txtREtiposangre'])){          $txtREtiposangre=$_POST['txtREtiposangre'];}
   if(isset($_POST['txtREhijos'])){               $txtREhijos=$_POST['txtREhijos'];}
   if(isset($_POST['txtREtransporte'])){          $txtREtransporte=$_POST['txtREtransporte'];}
   if(isset($_POST['txtREzona'])){                $txtREzona=$_POST['txtREzona'];}
   if(isset($_POST['txtREocupacion'])){           $txtREocupacion=$_POST['txtREocupacion'];}
   if(isset($_POST['txtREestrato'])){             $txtREestrato=$_POST['txtREestrato'];}
   if(isset($_POST['txtREeps'])){                 $txtREeps=$_POST['txtREeps'];}
   if(isset($_POST['txtREnombreacudiente'])){     $txtREnombreacudiente=$_POST['txtREnombreacudiente'];}
   if(isset($_POST['txtREtipodocumento'])){       $txtREtipodocumento=$_POST['txtREtipodocumento'];}
   if(isset($_POST['txtREdocumentoacudiente'])){  $txtREdocumentoacudiente=$_POST['txtREdocumentoacudiente'];}
   if(isset($_POST['txtREnacimientoacudiente'])){ $txtREnacimientoacudiente=$_POST['txtREnacimientoacudiente'];}
   if(isset($_POST['txtREgeneroacudiente'])){     $txtREgeneroacudiente=$_POST['txtREgeneroacudiente'];}
   if(isset($_POST['txtREcelularacudiente'])){    $txtREcelularacudiente=$_POST['txtREcelularacudiente'];}
   if(isset($_POST['txtREparentesco'])){          $txtREparentesco=$_POST['txtREparentesco'];}

   $query=$i->ActualizarInformacionInscripcion($txtREidinscripcion,
                                                 $txtREidentificacion,
                                                 $txtREtipoidentificacion,
                                                 $txtREnombre,
                                                 $txtREapellido,
                                                 $txtREemail,
                                                 $txtREcelular,
                                                 $txtREtelefono,
                                                 $txtREfechanacimiento,
                                                 $txtREbarrio,
                                                 $txtREdireccion,
                                                 $txtREciudad,
                                                 $txtREcolegio,
                                                 $txtREnivel,
                                                 $txtREgraduado,
                                                 $txtREultimoA,
                                                 $txtREultimoNivel,
                                                 $txtREestadocivil,
                                                 $txtREdiscapacidad,
                                                 $txtREmulticultura,
                                                 $txtREtiposangre,
                                                 $txtREhijos,
                                                 $txtREtransporte,
                                                 $txtREzona,
                                                 $txtREocupacion,
                                                 $txtREestrato,
                                                 $txtREeps,
                                                 $txtREnombreacudiente,
                                                 $txtREtipodocumento,
                                                 $txtREdocumentoacudiente,
                                                 $txtREnacimientoacudiente,
                                                 $txtREgeneroacudiente,
                                                 $txtREcelularacudiente,
                                                 $txtREparentesco);
                     if($query){
                        
                        $json = json_encode(array("success"=>true,"mensaje"=>"inscripción actualizada"));                    
                    }else{

                        $json = json_encode(array("success"=>false, "mensaje"=>"Error en la actualización"));
                    }
 break;


 case 'CambiarEmail':
  if(isset($_POST['id_email'])){       $id_email=$_POST['id_email'];}   
  if(isset($_POST['txtnemail'])){ $txtnemail=$_POST['txtnemail'];}

  $validar=$i->ValidarEmailEstudiante($txtnemail);
  if ($validar==''){
       $query=$i->CambiarEmail($id_email,$txtnemail);
       if ($query){
        $json = json_encode(array("success"=>true,"mensaje"=>"Email actualizado"));        
       }else{
        $json = json_encode(array("success"=>false,"mensaje"=>"Email no se pudo actulizar"));   
       }
  }else{
    $json = json_encode(array("success"=>false,"mensaje"=>"Error, el email que intenta registrar pertenece a un estudiante almacenado en la base de datos, ingrese un email diferente")); 
  }

 break;


 case 'CambiarIdentidad':
  if(isset($_POST['id_identidad'])){          $id_identidad=$_POST['id_identidad'];}
  if(isset($_POST['txtnuevaidentidad'])){     $identidad=$_POST['txtnuevaidentidad'];}   
  if(isset($_POST['txtnuevotipoidentidad'])){ $tipo=$_POST['txtnuevotipoidentidad'];}    
  $txtpass=sha1($identidad); //nuevo password cambio de identidad 

  $validar=$i->ValidarIdentidad($identidad);
  if ($validar==''){
       $query=$i->CambiarIdentidad($id_identidad,$identidad,$tipo,$txtpass);
       if ($query){
        $json = json_encode(array("success"=>true,"mensaje"=>"Identidad actualizada"));        
       }else{
        $json = json_encode(array("success"=>false,"mensaje"=>"Identidad no se pudo actualizar"));   
       }
  }else{
    $json = json_encode(array("success"=>false,"mensaje"=>"Error, El número de identidad que intenta registrar pertenece a un estudiante almacenado en la base de datos, ingrese un número de identidad diferente")); 
  }

 break;

}
echo $json;

?>
