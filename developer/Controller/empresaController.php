<?php
session_start();
date_default_timezone_set("America/Bogota");
header('content-type: application/json; charset=utf-8');
require('../Models/Empresa.php');


$s = new Empresa();
if (isset($_GET['case'])) {  $case = $_GET['case'];}
if (isset($_GET['departamento'])) {  $departamento = $_GET['departamento'];}

//variables para crear empresa
if (isset($_POST['regnombre_empresa'])) {   $regnombre_empresa=$_POST['regnombre_empresa'];}
if (isset($_POST['regnit_empresa'])) {      $regnit_empresa=$_POST['regnit_empresa'];}
if (isset($_POST['regcorreo_empresa'])) {   $regcorreo_empresa=$_POST['regcorreo_empresa'];}
if (isset($_POST['regtelefono_empresa'])) { $regtelefono_empresa=$_POST['regtelefono_empresa'];}
if (isset($_POST['regdireccion'])) {        $regdireccion=$_POST['regdireccion'];}
if (isset($_POST['txtfecha'])) {            $fecha_creacion=$_POST['txtfecha'];}

//fin variables para crear empresa

//variables para actualizar la info de empresa
if (isset($_POST['idEmpresa'])) {              $id_empresa=$_POST['idEmpresa'];}
if (isset($_POST['nit_empresabd'])) {          $nit_empresabd=$_POST['nit_empresabd'];}
if (isset($_POST['nombre_empresa'])) {         $nombre_empresa=$_POST['nombre_empresa'];}
if (isset($_POST['nit_empresa'])) {            $nit_empresa=$_POST['nit_empresa'];}
if (isset($_POST['correo_empresa'])) {         $correo_empresa=$_POST['correo_empresa'];}
if (isset($_POST['representante_empresa'])) {  $representante_empresa=$_POST['representante_empresa'];}
if (isset($_POST['telefono_empresa'])) {       $telefono_empresa=$_POST['telefono_empresa'];}
if (isset($_POST['ciudad_empresa'])) {         $ciudad_empresa=$_POST['ciudad_empresa'];}
if (isset($_POST['direccion'])) {              $direccion=$_POST['direccion'];}
if (isset($_POST['id_documentofk'])) {         $id_documentofk=$_POST['id_documentofk'];}
if (isset($_POST['id_sectorfk'])) {            $id_sectorfk=$_POST['id_sectorfk'];}
if (isset($_POST['personacontacto'])) {        $personacontacto=$_POST['personacontacto'];}
if (isset($_POST['telefono_persona'])) {       $telefono_persona=$_POST['telefono_persona'];}
if (isset($_POST['regdireccion_final'])) {     $regdireccion_final=$_POST['regdireccion_final'];}

//fin variables para actualizar la info de empresa

//variables para ingresar archivo
if (isset($_POST['documento'])) {               $documento=$_POST['documento'];}
if (isset($_FILES['doc'])) {                    $NomArchivo=$_FILES['doc']['name'];}
if (isset($_FILES['doc'])) {                    $Nombrealter=$_FILES['doc']['tmp_name'];}
if (isset($_FILES['doc'])) {                    $ArchivoTipo=$_FILES['doc']['type'];}
if (isset($_FILES['doc'])) {                    $file=$_FILES['doc']['name'];}
if (isset($_POST['nit_empresabd'])) {           $nit_empresabd=$_POST['nit_empresabd'];}
//fin variables para ingresar archivos
//variables para eliminar archivos
if (isset($_POST['codi'])) {  $codi = $_POST['codi'];}
//fin variables para eliminar archivos
$createtable = array('data' => array());

//fin variables para ingresar documentos 


switch ($case) {
  // case para el listado de los sectores
  case 'ListarSectores':
    $sectores = $s->ListarSectores();
    $json = json_encode($sectores);
  break;
  // fin case para el listado de los sectores

  // case para el listado de los departamentos
  case 'ListarDepartamentos':
    $departamento = $s->ListarDepartamentos();
    $json = json_encode($departamento);
  break;
  // fin case para el listado de los sectores
  //case para el listado de todos los ambientes 
  case 'ListarMunicipios':
    $municipio = $s->ListarMunicipios($departamento);
    $json = json_encode($municipio);
  break;
  case 'ListarTodosMunicipios':
    $municipio = $s->ListarTodosMunicipios();
    $json = json_encode($municipio);
  break;
  //fin case para el listado de todos los ambientes

  //case para actualizar datos de la empresa

  case 'ModificarEmpresa':
    $modificarempresa = $s->ModificarEmpresa(
                                              $nombre_empresa,
                                              $nit_empresa,
                                              $correo_empresa,
                                              $representante_empresa,
                                              $telefono_empresa,
                                              $ciudad_empresa,
                                              $direccion,
                                              $id_sectorfk,
                                              $personacontacto,
                                              $telefono_persona
                                              );
    if ($modificarempresa) {
      $json = json_encode(array("success" => true));
    } else {
      $json = json_encode(array("success" => false, "mensaje" => "No se pudo actualizar la información. Intentelo de nuevo."));
    }
  break;
  //fin case para actualizar datos de la empresa 

  //case para registrar Empresa
  case 'RegistrarEmpresa':
            $ValidarEmpresa = $s->ValidarNit($regnit_empresa);
            if ($ValidarEmpresa == '') {
              $query = $s->RegistrarEmpresa(
                $regnombre_empresa,
                $regnit_empresa,
                $regcorreo_empresa,
                $regtelefono_empresa,
                $regdireccion_final,
                $fecha_creacion
              );
              if ($query) {
                $json = json_encode(array("success" => true, "mensaje"=>"¡Hemos creado su empresa exitosamente, recibirá un correo de notificación indicando las credenciales de acceso a nuestra plataforma!"));
              } else {
                $json = json_encode(array("success" => false, "mensaje" => "No se pudo realizar el regisro"));
              }
            } else {
              $json = json_encode(array("success" => false, "mensaje" => "este Nit ya esta registrado"));
            }
  break;
  //fin case para registrar Empresa

  //case para subir archivos
  case 'SubirArchivo':
    $ext = pathinfo($file, PATHINFO_EXTENSION);
    $IdEmpresa = $s->ObtenerId($_SESSION['IN_usuario']);
    $ID = $IdEmpresa['id_empresa'];
    $permitida = array('pdf');
    if (!in_array($ext, $permitida)) {
      $json = json_encode(array("success" => false, "mensaje" => "extensión no permitida"));
    } else {
      //En esta parte debe haber algo para validar que el mismo documento no se suba mas de una vez
      $nombre_encriptado = md5($Nombrealter) . '.' . $ext;
      $ruta = "../../DocumentosSiiga/$nombre_encriptado";
      move_uploaded_file($Nombrealter, $ruta);

      $query = $s->SubirArchivo($documento, $ArchivoTipo, $ruta, $ID);
      if ($query) {
        $json = json_encode(array("success" => true));
      } else {
        $json = json_encode(array("success" => false, "mensaje" => "No se pudo subir el archivo"));
      }
    }
  break;
  //fin case para subir archivos
  case 'ListarDocumento':
    $tabla = $s->ListarDocumento();
    $registros = array();
    $IdEmpresa = $s->ObtenerId($_SESSION['IN_usuario']);
    $ID = $IdEmpresa['id_empresa'];
    foreach ($tabla as $archivos) {
      $delete = '<div class="btn btn-sm btn-danger fa fa-trash-o"  data-toggle="modal" data-target="modalconfirmar"  
        onClick="ModalEliminarArchivos(' . $archivos["id_documento"] . ')"></div>';
      $opcion = $delete;
      if ($ID == $archivos['id_empresafk']) {
        array_push($registros, array(
          'id_documento' => $archivos['id_documento'],
          'nombre_documento' => $archivos['nombre_documento']
        ));
      }
    }
    $json = json_encode(array("success" => true, 'registros' => $registros));

  break;

  //case para eliminar archivos
  case 'EliminarArchivos':
    $consulta = $s->ObtenerUrl($codi);
    $url = $consulta['url_documento'];
    unlink($url);
    $query = $s->EliminarArchivos($codi);
    if ($query) {
      $json = json_encode(array("success" => true));
    } else {
      $json = json_encode(array("success" => false, "mensaje" => "No se ha podido eliminar el archivo. Por favor intentelo de nuevo"));
    }
  break;
  //fin case para eliminar archivos

  case 'GuardarFirma':
    if (isset($_POST['signaturesubmit'])) {
      $signature = $_POST['signature'];
      $signatureFileName = uniqid() . '.png';
      $signature = str_replace('data:image/png;base64,', '', $signature);
      $signature = str_replace(' ', '+', $signature);
      $data = base64_decode($signature);
      $file = 'Firmas/' . $signatureFileName;
      file_put_contents($file, $data);
      $msg = "<div class='alert alert-success'>FIRMA GUARDADA</div>";
    }
  break;

  case 'VerEmpresasPorRegistrar':
    $areas = $s->VerEmpresasPorRegistrar();
    $registros = array();
    foreach ($areas as $data) {
      array_push(
        $registros,
        array(
          'id_empresa' => $data['id_empresa'],
          'nombre_empresa' => $data['nombre_empresa'],
          'nit_empresa' => $data['nit_empresa'],
          'correo_empresa' => $data['correo_empresa'],
          'fecha_creacion' => $data['fecha_creacion'],
          'direccion_empresa' => $data['direccion_empresa'],
          'telefono_empresa' => $data['telefono_empresa']
        )
      );
    }
    if (count($registros) != 0) {
      $json = json_encode(array("success" => true, 'registros' => $registros));
    } else {
      $json = json_encode(array("success" => false, 'mensaje' => "No hay solicitudes"));
    }
  break;

  case 'EliminarEmp':
    $query = $s->EliminarEmp($id_empresa);
    if ($query) {
      $json = json_encode(array("success" => true));
    } else {
      $json = json_encode(array("success" => false, "mensaje" => "No se ha podido eliminar el registro. Por favor intentelo de nuevo"));
    }
  break;

  case 'Cambiar':
    $query = $s->Cambiar($id_empresa);
    if ($query) {
      $json = json_encode(array("success" => true));
    }
  break;

  case 'EmpresaActual':
    $areas = $s->EmpresaActual($nit_empresabd);
    $registros = array();
    foreach ($areas as $data) {
      array_push(
        $registros,
        array(
          'id_empresa' => $data['id_empresa'],
          'nombre_empresa' => $data['nombre_empresa'],
          'nit_empresa' => $data['nit_empresa'],
          'correo_empresa' => $data['correo_empresa'],
          'direccion_empresa' => $data['direccion_empresa'],
          'telefono_empresa' => $data['telefono_empresa'],
          'representante_empresa' => $data['representante_empresa'],
          'sector_empresa' => $data['id_sectorfk'],
          'municipio_empresa' => $data['ciudad_empresa'],
          'departamento_empresa' => $data['id_departamentofk'],
          'telefono_persona' => $data['telefono_persona'],
          'persona_contacto' => $data['persona_contacto']
        )
      );
    }
    if (count($registros) != 0) {
      $json = json_encode(array("success" => true, 'registros' => $registros));
    } else {
      $json = json_encode(array("success" => false, 'mensaje' => $data['id_empresa']));
    }
  break;
}


echo $json;
