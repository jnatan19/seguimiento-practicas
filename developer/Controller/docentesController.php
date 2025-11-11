<?php
session_start();
date_default_timezone_set("America/Bogota");
header('content-type: application/json; charset=utf-8');
require('../Models/Docentes.php');
$d = new Docentes();
if (isset($_GET['case'])) {
  $case = $_GET['case'];
}

if (isset($_POST['codUsuario'])) {
  $codigo = $_POST['codUsuario'];
}

if (isset($_POST['estado'])) {
  $estado = $_POST['estado'];
}

if (isset($_POST['txtIdDocente'])) {
  $txtIdDocente = $_POST['txtIdDocente'];
}

if (isset($_POST['txtIdentificacion'])) {
  $txtIdentificacion = $_POST['txtIdentificacion'];
}

if (isset($_POST['txtGenero'])) {
  $txtGenero = $_POST['txtGenero'];
}

if (isset($_POST['txtnombreDocente'])) {
  $txtnombreDocente = strtoupper($_POST['txtnombreDocente']);
}

if (isset($_POST['txtApellidoDocente'])) {
  $txtApellidoDocente = strtoupper($_POST['txtApellidoDocente']);
}

if (isset($_POST['txtEmailDocente'])) {
  $txtEmailDocente = $_POST['txtEmailDocente'];
}

if (isset($_POST['txtEmailDocente_personal'])) {
  $txtEmailDocente_personal = $_POST['txtEmailDocente_personal'];
}

if (isset($_POST['txtTelefonoDocente'])) {
  $txtTelefonoDocente = $_POST['txtTelefonoDocente'];
}

if (isset($_POST['txtTelefono2Docente'])) {
  $txtTelefono2Docente = $_POST['txtTelefono2Docente'];
}

if (isset($_POST['txtEstadoDocente'])) {
  $txtEstadoDocente = $_POST['txtEstadoDocente'];
}

if (isset($_POST['RIdentificacion'])) {
  $RIdentificacion = $_POST['RIdentificacion'];
}

if (isset($_POST['RGenero'])) {
  $RGenero = $_POST['RGenero'];
}

if (isset($_POST['Rid_perfil'])) {
  $Rid_perfil = $_POST['Rid_perfil'];
}

if (isset($_POST['RnombreDocente'])) {
  $RnombreDocente = strtoupper($_POST['RnombreDocente']);
}

if (isset($_POST['RApellidoDocente'])) {
  $RApellidoDocente = strtoupper($_POST['RApellidoDocente']);
}

if (isset($_POST['REmailDocente'])) {
  $REmailDocente = $_POST['REmailDocente'];
}

if (isset($_POST['RTelefonoDocente'])) {
  $RTelefonoDocente = $_POST['RTelefonoDocente'];
}

if (isset($_POST['REstadoDocente'])) {
  $REstadoDocente = $_POST['REstadoDocente'];
}

if (isset($_POST['id_docente'])) {
  $id_docente = $_POST['id_docente'];
}

if (isset($_POST['img_docente'])) {
  $img_docente = $_POST['img_docente'];
}

if (isset($_POST['txtFecha_nacimiento_docente'])) {
  $txtFecha_nacimiento_docente = $_POST['txtFecha_nacimiento_docente'];
}

if (isset($_POST['txttipo_contrato'])) {
  $txttipo_contrato = $_POST['txttipo_contrato'];
}

//formacion academica

if (isset($_POST['txtid_facademica'])) {
  $txtid_facademica = $_POST['txtid_facademica'];
}

if (isset($_POST['txtnivel_facademica'])) {
  $txtnivel_facademica = $_POST['txtnivel_facademica'];
}

if (isset($_POST['txttitulo_facademica'])) {
  $txttitulo_facademica = $_POST['txttitulo_facademica'];
}

if (isset($_POST['txtentidad_facademica'])) {
  $txtentidad_facademica = $_POST['txtentidad_facademica'];
}

if (isset($_POST['txtdepartamento_facademica'])) {
  $txtdepartamento_facademica = $_POST['txtdepartamento_facademica'];
}

if (isset($_POST['txtciudad_facademica'])) {
  $txtciudad_facademica = $_POST['txtciudad_facademica'];
}

if (isset($_POST['txtdireccion_facademica'])) {
  $txtdireccion_facademica = $_POST['txtdireccion_facademica'];
}

if (isset($_POST['terminoSIoNO'])) {
  $terminoSIoNO = $_POST['terminoSIoNO'];
}

if (isset($_POST['txtinicio_facamedica'])) {
  $txtinicio_facamedica = $_POST['txtinicio_facamedica'];
}

if (isset($_POST['txtfinalizo_facademica'])) {
  $txtfinalizo_facademica = $_POST['txtfinalizo_facademica'];
}

//formacion academica
//formacion pedagogica

if (isset($_POST['id_fpedagogica'])) {
  $id_fpedagogica = $_POST['id_fpedagogica'];
}

if (isset($_POST['txttitulo_fpedagogica'])) {
  $txttitulo_fpedagogica = $_POST['txttitulo_fpedagogica'];
}

if (isset($_POST['txtentidad_fpedagogica'])) {
  $txtentidad_fpedagogica = $_POST['txtentidad_fpedagogica'];
}

if (isset($_POST['txtfecha_fpedagogica'])) {
  $txtfecha_fpedagogica = $_POST['txtfecha_fpedagogica'];
}

if (isset($_POST['txtdepartamento_fpedagogica'])) {
  $txtdepartamento_fpedagogica = $_POST['txtdepartamento_fpedagogica'];
}

if (isset($_POST['txtciudad_fpedagogica'])) {
  $txtciudad_fpedagogica = $_POST['txtciudad_fpedagogica'];
}

if (isset($_POST['txtdireccion_fpedagogica'])) {
  $txtdireccion_fpedagogica = $_POST['txtdireccion_fpedagogica'];
}

//formacion pedagogica
//cursos de actualizacion

if (isset($_POST['id_actualizacion'])) {
  $id_actualizacion = $_POST['id_actualizacion'];
}

if (isset($_POST['txtnombre_curso_actualizacion'])) {
  $txtnombre_curso_actualizacion = $_POST['txtnombre_curso_actualizacion'];
}

if (isset($_POST['txtintencidad_horaria_actualizacion'])) {
  $txtintencidad_horaria_actualizacion = $_POST['txtintencidad_horaria_actualizacion'];
}

if (isset($_POST['txtentidad_actualizacion'])) {
  $txtentidad_actualizacion = $_POST['txtentidad_actualizacion'];
}

if (isset($_POST['txtfecha_actualizacion'])) {
  $txtfecha_actualizacion = $_POST['txtfecha_actualizacion'];
}

//cursos de actualizacion
//experiencia

if (isset($_POST['id_experiencia'])) {
  $id_experiencia = $_POST['id_experiencia'];
}

if (isset($_POST['txtNombre_puesto'])) {
  $txtNombre_puesto = $_POST['txtNombre_puesto'];
}

if (isset($_POST['txtnombre_empresa'])) {
  $txtnombre_empresa = $_POST['txtnombre_empresa'];
}

if (isset($_POST['txtinicio_labor'])) {
  $txtinicio_labor = $_POST['txtinicio_labor'];
}

if (isset($_POST['txtfin_labor'])) {
  $txtfin_labor = $_POST['txtfin_labor'];
}

if (isset($_POST['txtdescripcion_funciones'])) {
  $txtdescripcion_funciones = $_POST['txtdescripcion_funciones'];
}

//experiencia
//para eliminar

if (isset($_POST['id_modal_eliminar'])) {
  $id_modal_eliminar = $_POST['id_modal_eliminar'];
}

//para eliminar

$creartable = array(
  'data' => array()
);
switch ($case) {
  case 'eliminarFormacionAcademica':
    $query = $d->eliminarFormacionAcademica($id_modal_eliminar);
    if ($query) {
      $response = json_encode(array("success" => true, "mensaje" => "Registro eliminado exitosamente"));
    } else {
      $response = json_encode(array("success" => false, "mensaje" => "No se ha podido realizar la acción. Por favor intentelo de nuevo"));
    }
  break;
  case 'eliminarFormacionPedagogica':
    $query = $d->eliminarFormacionPedagogica($id_modal_eliminar);
    if ($query) {
      $response = json_encode(array("success" => true, "mensaje" => "Registro eliminado exitosamente"));
    } else {
      $response = json_encode(array("success" => false, "mensaje" => "No se ha podido realizar la acción. Por favor intentelo de nuevo"));
    }
  break;
  case 'eliminarExperienciaDocente':
    $query = $d->eliminarExperienciaDocente($id_modal_eliminar);
    if ($query) {
      $response = json_encode(array("success" => true, "mensaje" => "Registro eliminado exitosamente"));
    } else {
      $response = json_encode(array("success" => false, "mensaje" => "No se ha podido realizar la acción. Por favor intentelo de nuevo"));
    }
  break;
  case 'eliminarRegistroActualizacion':
    $query = $d->eliminarRegistroActualizacion($id_modal_eliminar);
    if ($query) {
      $response = json_encode(array("success" => true, "mensaje" => "Registro eliminado exitosamente"));
    } else {
      $response = json_encode(array("success" => false, "mensaje" => "No se ha podido realizar la acción. Por favor intentelo de nuevo"));
    }
  break;
  case 'listar_experiencia_area':
    $query = $d->listar_experiencia_area($id_docente);
    $response = json_encode(array("registros" => $query));
  break;
  case 'listar_experiencia_como_docente':
    $query = $d->listar_experiencia_como_docente($id_docente);
    $response = json_encode(array("registros" => $query));
  break;
  case 'editarExperienciaDocente':
    $query = $d->editarExperienciaDocente($id_experiencia, $txtNombre_puesto, $txtnombre_empresa, $txtinicio_labor, $txtfin_labor, $txtdescripcion_funciones);
    if ($query) {
      $response = json_encode(array("success" => true, "mensaje" => "Información guardada exitosamente"));
    } else {
      $response = json_encode(array("success" => false, "mensaje" => "No se ha podido registrar la información. Por favor intentelo de nuevo"));
    }
  break;
  case 'editarExperienciaArea':
    $query = $d->editarExperienciaArea($id_experiencia, $txtNombre_puesto, $txtnombre_empresa, $txtinicio_labor, $txtfin_labor, $txtdescripcion_funciones);
    if ($query) {
      $response = json_encode(array("success" => true, "mensaje" => "Información guardada exitosamente"));
    } else {
      $response = json_encode(array("success" => false, "mensaje" => "No se ha podido registrar la información. Por favor intentelo de nuevo"));
    }
  break;
  case 'aniadirExperienciaDocente':
    $query = $d->aniadirExperienciaDocente($id_docente, $txtNombre_puesto, $txtnombre_empresa, $txtinicio_labor, $txtfin_labor, $txtdescripcion_funciones);
    if ($query) {
      $response = json_encode(array("success" => true, "mensaje" => "Información guardada exitosamente"));
    } else {
      $response = json_encode(array("success" => false, "mensaje" => "No se ha podido registrar la información. Por favor intentelo de nuevo"));
    }
  break;
  case 'aniadirExperienciaArea':
    $query = $d->aniadirExperienciaArea($id_docente, $txtNombre_puesto, $txtnombre_empresa, $txtinicio_labor, $txtfin_labor, $txtdescripcion_funciones);
    if ($query) {
      $response = json_encode(array("success" => true, "mensaje" => "Información guardada exitosamente"));
    } else {
      $response = json_encode(array("success" => false, "mensaje" => "No se ha podido registrar la información. Por favor intentelo de nuevo"));
    }
  break;
  case 'listar_actualizaciones':
    $query = $d->listar_actualizaciones($id_docente);
    $response = json_encode(array("registros" => $query));
  break;
  case 'editarActualizacion':
    $query = $d->editarActualizacion($id_actualizacion, $txtnombre_curso_actualizacion, $txtintencidad_horaria_actualizacion, $txtentidad_actualizacion, $txtfecha_actualizacion);
    if ($query) {
      $response = json_encode(array("success" => true, "mensaje" => "Información guardada exitosamente"));
    } else {
      $response = json_encode(array("success" => false, "mensaje" => "No se ha podido registrar la información. Por favor intentelo de nuevo"));
    }
  break;
  case 'anadirActualizacion':
    $query = $d->aniadirActualizacion($id_docente, $txtnombre_curso_actualizacion, $txtintencidad_horaria_actualizacion, $txtentidad_actualizacion, $txtfecha_actualizacion);
    if ($query) {
      $response = json_encode(array("success" => true, "mensaje" => "Información guardada exitosamente"));
    } else {
      $response = json_encode(array("success" => false, "mensaje" => "No se ha podido registrar la información. Por favor intentelo de nuevo"));
    }
  break;
  case 'listarFormacionPedagogica':
    $query = $d->listarFormacionPedagogica($id_docente);
    $response = json_encode(array("registros" => $query));
  break;
  case 'editarFormacionPedagogica':
    $query = $d->editarFormacionPedagogica($id_fpedagogica,$txttitulo_fpedagogica,$txtentidad_fpedagogica,$txtfecha_fpedagogica,$txtdepartamento_fpedagogica,$txtciudad_fpedagogica,$txtdireccion_fpedagogica);
    if ($query) {
      $response = json_encode(array("success" => true, "mensaje" => "Información guardada exitosamente"));
    } else {
      $response = json_encode(array("success" => false, "mensaje" => "No se ha podido registrar la información. Por favor intentelo de nuevo"));
    }
  break;
  case 'aniadirFormacionPedagogica':
    $query = $d->aniadirFormacionPedagogica($id_docente,$txttitulo_fpedagogica,$txtentidad_fpedagogica,$txtfecha_fpedagogica,$txtdepartamento_fpedagogica,$txtciudad_fpedagogica,$txtdireccion_fpedagogica);
    if ($query) {
      $response = json_encode(array("success" => true, "mensaje" => "Información guardada exitosamente"));
    } else {
      $response = json_encode(array("success" => false, "mensaje" => "No se ha podido registrar la información. Por favor intentelo de nuevo"));
    }
  break;
  case 'listarFormacionAcademica':
    $query = $d->listarFormacionAcademica($id_docente);
    $response = json_encode(array("registros" => $query));
  break;
  case 'aniadirFormacionAcademica':
    $query = $d->aniadirFormacionAcademica($txtnivel_facademica,$txttitulo_facademica,$txtentidad_facademica,$txtdepartamento_facademica, $txtciudad_facademica,$txtdireccion_facademica,$terminoSIoNO,$txtinicio_facamedica,$txtfinalizo_facademica,$id_docente);
    if ($query) {
      $response = json_encode(array("success" => true, "mensaje" => "Información guardada exitosamente"));
    } else {
      $response = json_encode(array("success" => false, "mensaje" => "No se ha podido registrar la información. Por favor intentelo de nuevo"));
    }
  break;
  case 'editarFormacionAcademica':
    $query = $d->editarFormacionAcademica($txtnivel_facademica,$txttitulo_facademica,$txtentidad_facademica,$txtdepartamento_facademica, $txtciudad_facademica,$txtdireccion_facademica,$terminoSIoNO,$txtinicio_facamedica,$txtfinalizo_facademica,$txtid_facademica);
    if ($query) {
      $response = json_encode(array("success" => true, "mensaje" => "Información guardada exitosamente"));
    } else {
      $response = json_encode(array("success" => false, "mensaje" => "No se ha podido registrar la información. Por favor intentelo de nuevo"));
    }
  break;
  case 'guardarDatosBasicosDocente':
    $update = $d->guardarDatosBasicosDocente($id_docente, $txtIdentificacion, $txtnombreDocente, $txtApellidoDocente, $txtEmailDocente, $txtEmailDocente_personal, $txtFecha_nacimiento_docente, $txtTelefonoDocente, $txtTelefono2Docente, $txtGenero, $txttipo_contrato);
    if ($update) {
      $response = json_encode(array("success" => true, 'mensaje' => 'Guardado'));
    } else {
      $response = json_encode(array("success" => false, "mensaje" => "No se ha podido actualizar la información. Por favor intentelo de nuevo"));
    }
  break;

  case 'guardarFotoDocente':
    $query = $d->guardarFotoDocente($id_docente, $img_docente);
    if ($query) {
      $response = json_encode(array("success" => true, "mensaje" => 'Usted ha guardado la foto del docente'));
    } else {
      $response = json_encode(array("success" => false, "mensaje" => "No se ha podido actualizar la información. Por favor intentelo de nuevo"));
    }
  break;

  case 'BuscarDocente':
    $query = $d->BuscarDocente($id_docente);
    if ($query) {
      $response = json_encode(array("success" => true, "consulta" => $query));
    } else {
      $response = json_encode(array("success" => false, "mensaje" => "No se ha podido actualizar la información. Por favor intentelo de nuevo"));
    }
  break;

  case 'ListarDocentes':
    $table = $d->ListarDocentes();
    $j = 1;
    foreach ($table as $datarow => $datos) {
      if ($datos['estado_docente'] == 'on') {
        $estado = 'Habilitado';
      } else if ($datos['estado_docente'] == 'off') {
        $estado = 'Deshabiltado';
      } else {
        $estado = 'Error';
      }
      $editar = '<div class="btn btn-sm btn-warning fa fa-pencil-square-o data-toggle="modal" data-target="#editar-docentes" onclick="ModalEditarDocentes(' . $datos['id_docente'] . ',\'' . $datos['cedula_docente'] . '\', \'' . $datos['genero_docente'] . '\',\'' . $datos['nombre_docente'] . '\',\'' . $datos['apellido_docente'] . '\',\'' . $datos['email_docente'] . '\',\'' . $datos['telefono_docente'] . '\', \'' . $datos['estado_docente'] . '\')"></div>';
      $delete = '<div class="btn btn-sm btn-danger fa fa-trash-o  data-toggle="modal" data-target="modalconfirmar-estado-docente" onclick="ModaltEstadoDocente(' . $datos["id_docente"] . ',\'off\')"></div>';
      $editarMas = '<div title="Adicionar datos" class="btn btn-sm btn-success fa fa-plus" onclick="aniadirMasDatos(' . $datos["id_docente"] . ')"></div>';
      $restore = '<div class="btn btn-sm btn-success fa fa-check" data-toggle="modal" data-target="modalconfirmar-estado-docente" onclick="ModaltEstadoDocente(' . $datos["id_docente"] . ', \'on\')"></div>';
      if ($datos["estado_docente"] == 'on') {
        $opcion = $editar . ' ' . $delete . ' ' . $editarMas;
      } else {
        $opcion = $restore;
      }
      array_push($creartable['data'], array(
        $j,
        $datos['cedula_docente'],
        $datos['nombre_docente'] . " " . $datos['apellido_docente'],
        $datos['email_docente'],
        $datos['telefono_docente'],
        $estado,
        $opcion
      ));
      $j++;
    }
    $response = json_encode($creartable);
  break;

  case 'EditarEstadoDocentes':
    $query = $d->EditarEstadoDocentes($codigo, $estado);
    if ($query) {
      $response = json_encode(array("success" => true));
    } else {
      $response = json_encode(array("success" => false, "mensaje" => "No se ha podido actualizar la información. Por favor intentelo de nuevo"));
    }
  break;

  case 'ActualizarDocentes':
    $query = $d->ActualizarInfoDocentes($txtIdDocente, $txtIdentificacion, $txtGenero, $txtnombreDocente, $txtApellidoDocente, $txtEmailDocente, $txtTelefonoDocente, $txtEstadoDocente);
    if ($query) {
      $response = json_encode(array("success" => true));
    } else {
      $response = json_encode(array("success" => false, "mensaje" => "Hubo un error al momento de actualizar la información. Intenetelo de nuevo"));
    }
  break;

  case 'RegistrarInfoDocentes':
    $RPassword = sha1($RIdentificacion);
    $validar = $d->ValidarIdentificacion($RIdentificacion);
    if ($validar == '') {
      $ValidarCorreo = $d->ValidarCorreo($REmailDocente);
      if ($ValidarCorreo == '') {
        $query = $d->RegistrarInfoDocentes($RIdentificacion, $RnombreDocente, $RApellidoDocente, $REmailDocente, $RTelefonoDocente, $REstadoDocente, $RGenero, $Rid_perfil, $RPassword);
        if ($query) {
          $response = json_encode(array("success" => true));
        } else {
          $response = json_encode(array("success" => false, "mensaje" => "No se ha podido registrar la información. Por favor intentelo de nuevo"));
        }
      } else {
        $response = json_encode(array("success" => false, "mensaje" => "Sr(a)" . ' ' . $_SESSION['nombres'] . '' . "El email $REmailDocente ya existe en la base de datos registrado a nombre de otro docente."));
      }
    } else {
      $response = json_encode(array("success" => false, "mensaje" => "Sr(a)" . ' ' . $_SESSION['nombres'] . '' . "El docente $RnombreDocente $RApellidoDocente, ya se encuentra registrado en la base de datos, verifique por favor."));
    }
  break;
}
echo $response;
