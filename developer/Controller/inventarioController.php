<?php
session_start();
date_default_timezone_set("America/Bogota");
header('content-type: application/json; charset=utf-8');
require('../Models/Inventario.php');

$inven = new Inventario();
if (isset($_GET['case'])) {
  $case = $_GET['case'];
}

if (isset($_GET['tipo_ambiente'])) {
  $TpAmbiente = $_GET['tipo_ambiente'];
}
if (isset($_GET['sede_ambiente'])) {
  $Sede = $_GET['sede_ambiente'];
}
if (isset($_GET['sede_ambienteR'])) {
  $SedeR = $_GET['sede_ambienteR'];
}
//variables para ingresar inventario
if (isset($_POST['IdInventario'])) {
  $IdInventario = $_POST['IdInventario'];
}

if (isset($_POST['cod_inventario'])) {
  $cod_inventario = $_POST['cod_inventario'];
}
if (empty($_POST['cod_inventario'])) {
  $cod_inventario = "N/A";
}

if (isset($_POST['cant_inventario'])) {
  $cant_inventario =  $_POST['cant_inventario'];
}

if (isset($_POST['ambiente_inventario'])) {
  $ambiente_inventario = $_POST['ambiente_inventario'];
}

if (isset($_POST['tipo_recurso'])) {
  $tipo_recurso =  $_POST['tipo_recurso'];
}

if (isset($_POST['sede_ambiente'])) {
  $sede_ambiente =  $_POST['sede_ambiente'];
}

if (isset($_POST['elemento_inventario'])) {
  $elemento_inventario =  $_POST['elemento_inventario'];
}

if (isset($_POST['marca_inventario'])) {
  $marca_inventario =  $_POST['marca_inventario'];
}

if (isset($_POST['serie_inventario'])) {
  $serie_inventario = $_POST['serie_inventario'];
}

if (empty($_POST['serie_inventario'])) {
  $serie_inventario = "N/A";
}
if (isset($_POST['funcionales'])) {
  $funcionales =  $_POST['funcionales'];
}

if (isset($_POST['fisicas'])) {
  $fisicas =  $_POST['fisicas'];
}
if (isset($_POST['fecha_entrada'])) {
  $fecha_entrada =  $_POST['fecha_entrada'];
}
if (isset($_POST['observaciones'])) {
  $observaciones =  $_POST['observaciones'];
}
//fin variables para ingresar inventario
//variables para ingresar inventario
if (isset($_POST['Rid_inventario'])) {
  $id = $_POST['Rid_inventario'];
}
//fin variables para ingresar inventario
//inicio variables para buscar elementos
if (isset($_POST['busqueda_area'])) {
  $RArea =  $_POST['busqueda_area'];
}
if (isset($_POST['busqueda_sede'])) {
  $Rsede =  $_POST['busqueda_sede'];
}
if (isset($_POST['Relemento'])) {
  $element =  $_POST['Relemento'];
}
if (isset($_POST['marcaelem'])) {
  $marcaelem =  $_POST['marcaelem'];
}
//fin variables para buscar elementos
//$fecha_salida, $fecha_entrada, $hora_salida, $hora_entrada, $responsable_activo_translado, $area_solicitante_activo_translado, $motivo_activo_translado, $descripcion_activo_translado, $observaciones_activo_translado, $identificador_activo, $codigo_activo, $fecha_expedicion_translado, $hora_expedicion_translado

if (isset($_POST['hora_expedicion_translado'])) {
  $hora_expedicion_translado =  $_POST['hora_expedicion_translado'];
}
if (isset($_POST['fecha_expedicion_translado'])) {
  $fecha_expedicion_translado =  $_POST['fecha_expedicion_translado'];
}
if (isset($_POST['codigo_activo'])) {
  $codigo_activo =  $_POST['codigo_activo'];
}
if (isset($_POST['identificador_activo'])) {
  $identificador_activo =  $_POST['identificador_activo'];
}
if (isset($_POST['observaciones_activo_translado'])) {
  $observaciones_activo_translado =  $_POST['observaciones_activo_translado'];
}
if (isset($_POST['descripcion_activo_translado'])) {
  $descripcion_activo_translado =  $_POST['descripcion_activo_translado'];
}
if (isset($_POST['motivo_activo_translado'])) {
  $motivo_activo_translado =  $_POST['motivo_activo_translado'];
}
if (isset($_POST['area_solicitante_activo_translado'])) {
  $area_solicitante_activo_translado =  $_POST['area_solicitante_activo_translado'];
}
if (isset($_POST['responsable_activo_translado'])) {
  $responsable_activo_translado =  $_POST['responsable_activo_translado'];
}
if (isset($_POST['hora_entrada'])) {
  $hora_entrada =  $_POST['hora_entrada'];
}
if (isset($_POST['hora_salida'])) {
  $hora_salida =  $_POST['hora_salida'];
}
if (isset($_POST['fecha_salida'])) {
  $fecha_salida =  $_POST['fecha_salida'];
}
if (isset($_POST['radio_translado'])) {
  $radio_translado =  $_POST['radio_translado'];
}
if (isset($_POST['radio_mantenimiento'])) {
  $radio_mantenimiento =  $_POST['radio_mantenimiento'];
}
if (isset($_POST['radio_repuesto'])) {
  $radio_repuesto =  $_POST['radio_repuesto'];
}
if (isset($_POST['fecha_mantenimiento'])) {
  $fecha_mantenimiento =  $_POST['fecha_mantenimiento'];
}
if (isset($_POST['descripcion_repuesto'])) {
  $descripcion_repuesto =  $_POST['descripcion_repuesto'];
}
if (isset($_POST['descripcion_falla'])) {
  $descripcion_falla =  $_POST['descripcion_falla'];
}
if (isset($_POST['descripcion_trabajo'])) {
  $descripcion_trabajo =  $_POST['descripcion_trabajo'];
}


if (isset($_POST['cargo_responsable_area_edit'])) {
  $cargo_responsable_area_edit =  $_POST['cargo_responsable_area_edit'];
}
if (isset($_POST['responsable_area_edit'])) {
  $responsable_area_edit =  $_POST['responsable_area_edit'];
}
if (isset($_POST['fecha_instalacion_edit'])) {
  $fecha_instalacion_edit =  $_POST['fecha_instalacion_edit'];
}
if (isset($_POST['frecuencia_mantenimiento_edit'])) {
  $frecuencia_mantenimiento_edit =  $_POST['frecuencia_mantenimiento_edit'];
}
if (isset($_POST['capacidad_edit'])) {
  $capacidad_edit =  $_POST['capacidad_edit'];
}
if (isset($_POST['modelo_edit'])) {
  $modelo_edit =  $_POST['modelo_edit'];
}
if (isset($_POST['garantia_edit'])) {
  $garantia_edit =  $_POST['garantia_edit'];
}
if (isset($_POST['especificaciones_activo'])) {
  $especificaciones_activo =  $_POST['especificaciones_activo'];
}

switch ($case) {
  case 'guardar_mantenimiento':
    //radio_mantenimiento, radio_repuesto, fecha_mantenimiento, descripcion_repuesto, descripcion_falla, descripcion_trabajo,
    //identificador_activo, codigo_activo, fecha_expedicion_translado, hora_expedicion_translado
    $insert = $inven->guardar_mantenimiento($radio_mantenimiento, $radio_repuesto, $fecha_mantenimiento, $descripcion_repuesto, $descripcion_falla, $descripcion_trabajo, $identificador_activo, $codigo_activo, $fecha_expedicion_translado, $hora_expedicion_translado);
    if ($insert) {
      $json = json_encode(array("success" => true, "mensaje" => "Guardado exitosamente"));
    } else {
      $json = json_encode(array("success" => false, "mensaje" => "Ha ocurrido un error intente de nuevo"));
    }
    break;
  case 'guardarTranslado':
    $insert = $inven->guardarTranslado($radio_translado, $fecha_salida, $fecha_entrada, $hora_salida, $hora_entrada, $responsable_activo_translado, $area_solicitante_activo_translado, $motivo_activo_translado, $descripcion_activo_translado, $observaciones_activo_translado, $identificador_activo, $codigo_activo, $fecha_expedicion_translado, $hora_expedicion_translado);
    if ($insert) {
      $json = json_encode(array("success" => true, "mensaje" => "Guardado exitosamente"));
    } else {
      $json = json_encode(array("success" => false, "mensaje" => "Ha ocurrido un error intente de nuevo"));
    }
    break;
  case 'ListarTipoAmbiente':
    $TAmbiente = $inven->ListarTipoAmbiente();
    $json = json_encode($TAmbiente);
    break;
  case 'ListarSede':
    $Sede = $inven->ListarSede();
    $json = json_encode($Sede);
    break;
  case 'ListarMarca':
    $Marca = $inven->ListarMarca();
    $json = json_encode($Marca);
    break;
  case 'ListarAmbiente':
    $LAmbiente = $inven->ListarAmbiente();
    $json = json_encode($LAmbiente);
    break;
  case 'CargarTodosAmbiente':
    $ambiente = $inven->CargarTodosAmbientes($TpAmbiente, $Sede);
    $json = json_encode($ambiente);
    break;
  case 'CargarAmbienteSede':
    $ambiente = $inven->CargarAmbienteSede($SedeR);
    $json = json_encode($ambiente);
    break;
  case 'CargarTodosElementos':
    $elemento = $inven->CargarTodosElementos();
    $json = json_encode($elemento);
    break;
  case 'RegistrarInventario':
    $ValidarCodigo = $inven->ValidarCodigo($cod_inventario);
    $ValidarSerie = $inven->ValidarSerial($serie_inventario);
    $sw = 0;
    if (($ValidarCodigo != '') || ($ValidarSerie != '')) {
      if (($ValidarCodigo['infra_codigo'] == $cod_inventario) && $cod_inventario != "N/A") {
        $sw = 1;
      } else {
        if (($ValidarSerie['infra_serie'] == $serie_inventario) && $serie_inventario != "N/A") {
          $sw = 1;
        }
      }
    }
    if ($sw == 0) {
      $query = $inven->RegistrarInventario($cod_inventario, $cant_inventario, $ambiente_inventario, $tipo_recurso, $sede_ambiente, $elemento_inventario, $marca_inventario, $serie_inventario, $funcionales, $fisicas, $fecha_entrada, $observaciones);
      if ($query) {
        $json = json_encode(array("success" => true));
      } else {
        $json = json_encode(array("success" => false, "mensaje" => "No se pudo realizar el regisro"));
      }
    } else {
      if ($ValidarCodigo != ''  && $cod_inventario != "N/A") {
        $json = json_encode(array("success" => false, "mensaje" => "este Codigo ya esta registrado"));
      } else {
        $json = json_encode(array("success" => false, "mensaje" => "este Serial ya esta registrado"));
      }
    }


    break;
  case 'EditarInventario':
    $ValiCodEdit = $inven->ValidarCodigoEDIT($cod_inventario, $id);
    $ValiSerieEdit = $inven->ValidarSerieEDIT($serie_inventario, $id);
    $sw = 0;
    if (($ValiCodEdit != '') || ($ValiSerieEdit != '')) {
      if (($ValiCodEdit['infra_codigo'] == $cod_inventario) && $cod_inventario != "N/A") {
        $sw = 1;
      } else {
        if (($ValiSerieEdit['infra_serie'] == $serie_inventario) && $serie_inventario != "N/A") {
          $sw = 1;
        }
      }
    }
    //garantia_edit,modelo_edit,capacidad_edit,frecuencia_mantenimiento_edit,fecha_instalacion_edit,responsable_area_edit,cargo_responsable_area_edit
    if ($sw == 0) {
      $query = $inven->EditarInventario($id, $cod_inventario, $cant_inventario, $ambiente_inventario, $tipo_recurso, $sede_ambiente, $elemento_inventario, $marca_inventario, $serie_inventario, $funcionales, $fisicas, $fecha_entrada, $observaciones, $garantia_edit, $modelo_edit, $capacidad_edit, $frecuencia_mantenimiento_edit, $fecha_instalacion_edit, $responsable_area_edit, $cargo_responsable_area_edit, $especificaciones_activo);
      if ($query) {
        $json = json_encode(array("success" => true));
      } else {
        $json = json_encode(array("success" => false, "mensaje" => "No se pudo realizar la actualización"));
      }
    } else {
      if ($ValiSerieEdit['infra_serie'] == $serie_inventario) {
        $json = json_encode(array("success" => false, "mensaje" => "Este serial ya se encuentra registrado, por favor verifique"));
      } else {
        $json = json_encode(array("success" => false, "mensaje" => "Este codigo ya se encuentra registrado, por favor verifique"));
      }
    }
    break;
  case 'CargarElementos':
    $areas = $inven->CargarElementos($Rsede, $RArea);
    $registros = array();
    foreach ($areas as $data) {
      array_push(
        $registros,
        array(
          'infra_id_inventario' => $data['infra_id_inventario'],
          'infra_elemento_inventario' => $data['nombre_elemento'],
          'infra_cantidad' => $data['infra_cantidad'],
          'infra_codigo' => $data['infra_codigo'],
          'infra_observaciones' => $data['infra_observaciones'],
          'infra_serie' => $data['infra_serie']
        )
      );
    }
    if (count($registros) != 0) {
      $json = json_encode(array("success" => true, 'registros' => $registros));
    } else {
      $json = json_encode(array("success" => false, 'mensaje' => "No se encontraron elementos para el area seleccionado"));
    }
    break;
  case 'CargarElementosPorSede':
    $areas = $inven->ConsultaElementoporSede($Rsede);
    $registros = array();
    foreach ($areas as $data) {
      array_push(
        $registros,
        array(
          'nombre_elemento' => $data['nombre_elemento'],
          'cantidad' => $data['cantidad']
        )
      );
    }
    if (count($registros) != 0) {
      $json = json_encode(array("success" => true, 'registros' => $registros));
    } else {
      $json = json_encode(array("success" => false, 'mensaje' => "No se encontraron elementos para el area seleccionado"));
    }
    break;
  case 'RegistrarElemento':
    if ($marcaelem == "marca") {
      $ValidarMarca = $inven->ValidarMarca($element);
      if ($ValidarMarca == '') {
        $query = $inven->RegistrarMarcas($element);
        if ($query) {
          $json = json_encode(array("success" => true));
        } else {
          $json = json_encode(array("success" => false, "mensaje" => "No se pudo realizar el regisro"));
        }
      } else {
        $json = json_encode(array("success" => false, "mensaje" => "esta marca ya se encuentra registrado"));
      }
    } else {
      $ValidarElemento = $inven->ValidarElemento($element);
      if ($ValidarElemento == '') {
        $query = $inven->RegistrarElementos($element);
        if ($query) {
          $json = json_encode(array("success" => true));
        } else {
          $json = json_encode(array("success" => false, "mensaje" => "No se pudo realizar el regisro"));
        }
      } else {
        $json = json_encode(array("success" => false, "mensaje" => "este elemento ya se encuentra registrado"));
      }
    }
    break;
  case 'EliminarElemento':
    $query = $inven->EliminarElemento($IdInventario);
    if ($query) {
      $json = json_encode(array("success" => true));
    } else {
      $json = json_encode(array("success" => false, "mensaje" => "No se ha podido eliminar el registro. Por favor intentelo de nuevo"));
    }
    break;


    //funcion para la lista del resultado del seguimiento de estudiantes con ausesncia
  case 'ConsultaElementoporSede':
    if (isset($_POST['busqueda_sede_agrupado'])) {
      $sede  = $_POST['busqueda_sede_agrupado'];
    }

    $resultado = $inven->ConsultaElementoporSede($sede);
    $lista = array();
    foreach ($resultado as $data) {
      array_push(
        $lista,
        array(
          'infra_elemento_inventario' => $data['infra_elemento_inventario'],
          'cantidad' => $data['cantidad'],
          'nombre_elemento' => $data['nombre_elemento'],
          'nombre_ambiente' => $data['nombre_ambiente'],
          'nombre_sede' => $data['nombre_sede']
        )
      );
    }
    if (count($lista) != 0) {
      $json = json_encode(array("success" => true, 'lista' => $lista));
    } else {
      $json = json_encode(array("success" => false, 'mensaje' => "No se encontraron registros de seguimiento"));
    }
    break;
}
echo $json;
