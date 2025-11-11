<?php
session_start();
date_default_timezone_set("America/Bogota");
header('content-type: application/json; charset=utf-8');
require('../Models/SolicitudPrac.php');
require('../Config/confiemail.php');

/*$mail = new PHPMailer();
$mail->IsSMTP();
$mail->SMTPAuth = true;
$mail->SMTPKeepAlive = true; 
$mail->SMTPSecure = "tls";
$mail->SMTPDebug  = 0;
$mail->Host = 'smtp.gmail.com';
$mail->Port = 587;
$mail->Username = "info@scv.edu.co";
$mail->Password = "info2021*";
$mail->Charset='utf-8';*/

$sp = new SolicitudPrac();
    if(isset($_GET['case'])){  $case = $_GET['case']; }


//variables para solicitar practicantes

if(isset($_POST['programa_practicante'])){ $programa_practicante = $_POST['programa_practicante'];}
if(isset($_POST['npracticantes'])){        $npracticantes =  $_POST['npracticantes'];}
if(isset($_POST['fechalt'])) {             $fechalt = $_POST['fechalt'];}
if(isset($_POST['municipio_oferta'])){     $municipio_oferta =  $_POST['municipio_oferta'];}
if(isset($_POST['descripcion'])){          $descripcion =  $_POST['descripcion'];}
if(isset($_POST['requisitos'])){           $requisitos =  $_POST['requisitos'];}
if(isset($_POST['empresa_institu'])) {     $empresa_institu =  $_POST['empresa_institu'];}
if(isset($_POST['nitempr'])){              $empresa_institu =  $_POST['nitempr'];}
if(isset($_POST['codempresa'])){           $codempresa =  $_POST['codempresa'];}

//variables para edicion de las solicitudes

if(isset($_POST['txtfecha'])) {             $txtfecha           = $_POST['txtfecha'];}
if(isset($_POST['txtprograma'])) {          $txtprograma        = $_POST['txtprograma'];}
if(isset($_POST['txtvacante'])) {           $txtpracticante     = $_POST['txtvacante'];}
if(isset($_POST['txtmunicipio'])) {         $txtmunicipio       = $_POST['txtmunicipio'];}
if(isset($_POST['txtdescripcion'])) {       $txtdescripcion     = $_POST['txtdescripcion'];}
if(isset($_POST['txtrequisitos'])) {        $txtrequisitos      = $_POST['txtrequisitos'];}
if(isset($_POST['txtempresa_institu'])) {   $txtarl             = $_POST['txtempresa_institu'];}
if(isset($_POST['txtid_solicitud'])) {      $txtid_solicitud    = $_POST['txtid_solicitud'];}
if(isset($_POST['txtempresa'])) {           $txtempresa         = $_POST['txtempresa'];}

if(isset($_POST['txtmotivo'])) {           $txtmotivo           = $_POST['txtmotivo'];}
if(isset($_POST['txtCidsolicitud'])) {     $txtCidsolicitud    = $_POST['txtCidsolicitud'];}



if(isset($_POST['Cid_individuo'])) {     $Cid_individuo    = $_POST['Cid_individuo'];}
if(isset($_POST['txtCmotivo'])) {     $txtCmotivo    = $_POST['txtCmotivo'];}


//fin variables para solicitar practicantes  


switch($case){
    case 'cerrarLaSolicitud':
        $query=$sp->cerrarLaSolicitud($Cid_individuo,$txtCmotivo);

        if($query){
            $json = json_encode(array("success"=>true, "mensaje"=>"Usted a cerrado la solicitud con exito", 'query' => $query));
        }else{
            $json = json_encode(array("success"=>false, "mensaje"=>"Error intente de nuevo", 'query' => $query));
        }
    break;

    
    case'SolicitarPracticante':
      $fechaactual = date("Y-m-d");
      if($fechaactual >= $fechalt){
        $json = json_encode(array("success" => false, "mensaje" => "La fecha limite debe ser mayor a la actual"));
      }else{
            $IdEmpresa=$sp->ObtenerIdEm($_SESSION['IN_usuario']);
            $ID=$IdEmpresa['id_empresa'];
            $query=$sp->SolicitarPracticante($ID,$programa_practicante,$npracticantes,$fechalt,$municipio_oferta,$descripcion,$requisitos,$empresa_institu);
            if($query){
                $json = json_encode(array("success"=>true,"mensaje"=>"Solicitud exitosa, hemos enviado un correo electrónico de notificación en la brevedad posible serás contactado por un funcionario del departamento de enlace empresarial"));
            }else{
                $json = json_encode(array("success"=>false, "mensaje"=>$IdEmpresa));
            }
    }

           
          break;
  
  
  
    //case actualizar solicitudes
    case'EditarSolicitud':
        $fechaactual = date("Y-m-d");
        
        if($fechaactual >= $txtfecha){

          $json = json_encode(array("success" => false, "mensaje" => "La fecha limite debe ser mayor a la actual"));
        }else{
              
              $query=$sp->EditarSolicitud($txtid_solicitud,$txtprograma,$txtpracticante,$txtfecha,$txtmunicipio,$txtdescripcion,$txtrequisitos,$txtarl);
              if($query){
                  $json = json_encode(array("success"=>true,"mensaje"=>"Solicitud actualizada, hemos enviado un correo electrónico de notificación sobre los cambios realizados a la solicitud"));
              }else{
                  $json = json_encode(array("success"=>false, "mensaje"=>"No se pudo almacenar el registro"));
              }
          }
      break;


    case 'VerSolicitudes':    
      $lista=$sp->VerSolicitudes($codempresa);     
      $registros = array();
              foreach($lista as $data){
                  array_push($registros,
                      array('id_solicitudp'=>$data['id_solicitudp'],
                            'nombre_empresa'=>$data['nombre_empresa'],
                            'id_empresafk'=>$data['id_empresafk'],
                            'programafk'=>$data['programafk'],
                            'nombre_programa'=>$data['nombre_programa'],
                            'npracticante_solicitudp'=>$data['npracticante_solicitudp'],
                            'fecha_solicitudp'=>$data['fecha_solicitudp'],
                            'municipiofk_solicitudp'=>$data['municipiofk_solicitudp'],
                            'descripcion_solicitudp'=>$data['descripcion_solicitudp'],
                            'observacion_cierre'=>$data['observacion_cierre'],
                            'requisitos_solicitudp'=>$data['requisitos_solicitudp'],
                            'estado_solicitud'=>$data['estado_solicitud'],
                            'valor_solicitud'=>$data['valor_solicitud'],
                            'encargado_arl'=>$data['encargado_arl'],
                            'fecha_creacion_solicitud'=>$data['fecha_creacion_solicitud'],
                            'fecha_cancelacion_solicitud'=>$data['fecha_cancelacion_solicitud'],
                            'motivo_cancelacion'=>'\''.$data['motivo_cancelacion'].'\'',
                            'fecha_solicitudp'=>$data['fecha_solicitudp']));
              } 
              if(count($registros) != 0){
                  $json = json_encode(array("success"=>true, 'registros'=>$registros));
              }else{
                  $json = json_encode(array("success"=>false, 'mensaje'=>"No hay solicitudes"));
              }
  break;

  case 'CargarProgramasPractica':
  $resultado=$sp->CargarProgramasPractica();
  $json=json_encode($resultado);
  break;

 //funcion para la carga de los municipios en la edicion de las solicitudes 
  case 'CargarMunicipio':
    $resultado=$sp->CargarMunicipio();
    $json=json_encode($resultado);
    break;


//funcion cargar los departamentos en la ventana de edicion de solicitudes
case 'BuscarIDdepartamento':
        $municipio =  $_POST['txtmunicipio'];
        $resultado=$sp->BuscarIDdepartamento($municipio);
        $departamento=$resultado['id_departamentofk'];
        $json = json_encode(array("success"=>true, 'departamento'=>$departamento));
    break;

//funcion para la cancelacion de la solicitud
case 'CancelarSolicitud':
    $query=$sp->CancelarSolicitud($txtCidsolicitud,$txtmotivo);

    if($query){
        $json = json_encode(array("success"=>true,"mensaje"=>"Solicitud Cancelada, hemos enviado un correo electrónico de notificación sobre la  cancelación de la solicitud"));
    }else{
        $json = json_encode(array("success"=>false,"mensaje"=>"No se pudo almacenar el registro"));
    }
break;

//funcion para ver todos los departamentos
case 'CargarTodosDepartamento':
    $resultado=$sp->CargarTodosDepartamentos();
    $json=json_encode($resultado);
break;
}

echo $json;
