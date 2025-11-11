<?php
session_start();
date_default_timezone_set("America/Bogota");
header('content-type: application/json; charset=utf-8');
require('../Models/Pagos.php');
$paga = new Pago();


if (isset($_GET['case'])) {
    $case = $_GET['case'];
}

if (isset($_POST['codUsuario'])) {
    $codigo = $_POST['codUsuario'];
}
if (isset($_POST['campo_busqueda'])) {
    $campo_busqueda = $_POST['campo_busqueda'];
}

if (isset($_POST['entidad_financiera'])) {
    $entidad_financiera = $_POST['entidad_financiera'];
}
if (isset($_POST['modo_pago'])) {
    $modo_pago = $_POST['modo_pago'];
}
if (isset($_POST['id'])) {
    $id = $_POST['id'];
}
if (isset($_POST['nombre'])) {
    $nombre = $_POST['nombre'];
}
if (isset($_POST['descripcion'])) {
    $descripcion = $_POST['descripcion'];
}
if (isset($_POST['estado'])) {
    $estado = $_POST['estado'];
}
if (isset($_POST['tipo_transaccion'])) {
    $tipo_transaccion = $_POST['tipo_transaccion'];
}

if (isset($_POST['tipo_concepto'])) {
    $tipo_concepto = $_POST['tipo_concepto'];
}
if (isset($_POST['estado_concepto'])) {
    $estado_concepto = $_POST['estado_concepto'];
}
if (isset($_POST['descripcion_concepto'])) {
    $descripcion_concepto = $_POST['descripcion_concepto'];
}
if (isset($_POST['nombre_concepto'])) {
    $nombre_concepto = $_POST['nombre_concepto'];
}
if (isset($_POST['id_concepto'])) {
    $id_concepto = $_POST['id_concepto'];
}

if (isset($_GET['direccion_concepto'])) {
    $direccion_concepto = $_GET['direccion_concepto'];
}
if (isset($_POST['direccion_concepto'])) {
    $direccion_concepto = $_POST['direccion_concepto'];
}
if (isset($_POST['tipo_pago'])) {
    $tipo_pago = $_POST['tipo_pago'];
}
if (isset($_POST['periodo_pago'])) {
    $periodo_pago = $_POST['periodo_pago'];
}
if (isset($_POST['valor_pago'])) {
    $valor_pago = $_POST['valor_pago'];
}
if (isset($_POST['referencia_transaccion'])) {
    $referencia_transaccion = $_POST['referencia_transaccion'];
}
if (isset($_POST['imagen'])) {
    $imagen = $_POST['imagen'];
}
if (isset($_POST['fecha'])) {
    $fecha = $_POST['fecha'];
}
if (isset($_POST['quien'])) {
    $quien = $_POST['quien'];
}

if (isset($_POST['id_periodo'])) {
    $id_periodo = $_POST['id_periodo'];
}

if (isset($_POST['valor_concepto'])) {
    $valor_concepto = $_POST['valor_concepto'];
}

$tablaHtmlDataTable = array('data' => array());

switch ($case) {
    case 'montar_historial_pagos_estudiante':
        $consulta_periodos_global = $paga->consulta_periodos_global($codigo);
        $consulta_otros_global = $paga->consulta_otros_global($codigo);
        $consulta_periodos_detalle = $paga->consulta_periodos_detalle($codigo);
        $consulta_otros_detalle = $paga->consulta_otros_detalle($codigo);
        if (count($consulta_periodos_global) > 0 || 
        count($consulta_otros_global) > 0 || 
        count($consulta_periodos_detalle) > 0 || 
        count($consulta_otros_detalle) > 0) {
            $json = json_encode(array("success" => true, 
            "consulta_otros_global" => $consulta_otros_global, 
            "consulta_periodos_global" => $consulta_periodos_global, 
            "consulta_periodos_detalle" => $consulta_periodos_detalle, 
            "consulta_otros_detalle" => $consulta_otros_detalle));
        } else {
            $json = json_encode(array("success" => false, "mensaje" => "coincidencia no encontrada"));
        }
        break;
    case 'verificarReferenciaPago':
        $consulta = $paga->verificarReferenciaPago($entidad_financiera, $referencia_transaccion);
        if (count($consulta) > 0) {
            $json = json_encode(array("success" => true, "mensaje" => "coincidencia encontrada"));
        } else {
            $json = json_encode(array("success" => false, "mensaje" => "coincidencia no encontrada"));
        }
        break;
    case 'traerValorOtros':
        $consulta = $paga->traerValorOtros($id_concepto, $codigo);
        $ver_detalles_otros = $paga->consultarDetallesOtrosPagos($id_concepto);
        /* $json = json_encode(array("success" => true, "mensaje" => "Correcto", "dato" => $ver_detalles_otros)); */
        if (($consulta) != "") {
            $json = json_encode(array("success" => true, "mensaje" => "Correcto", "dato" => $consulta));
        } else {
            $json = json_encode(array("success" => false, "mensaje" => "Incorrecto", "dato" => array("id_concepto" => $ver_detalles_otros['id'], "nombre_concepto" => $ver_detalles_otros['nombre'], "total_pagado" => "0","valor_tope" => $ver_detalles_otros['valor'])));
        }
        break;
    case 'proximos_periodos':
        $consulta = $paga->proximos_periodos($id_periodo);
        if (count($consulta) > 0) {
            $json = json_encode(array("success" => true, "mensaje" => "Correcto hay uno o mas periodos", "datos" => $consulta));
        } else {
            $json = json_encode(array("success" => false, "mensaje" => "No hay mas periodos, por favor avise para hacer creacion de los periodos"));
        }
        break;
    case 'hayCopiaMatricula':
        $consulta = $paga->hayCopiaMatricula($id, $periodo_pago);
        if (count($consulta) > 0) {
            $json = json_encode(array("success" => true, "mensaje" => "No se copia"));
        } else {
            $copiarMatricula = $paga->hacerCopiaMatricula($id, $periodo_pago, $entidad_financiera, $valor_pago, $descripcion, $direccion_concepto, $id_concepto, $tipo_concepto, $estado, $fecha, $quien, $referencia_transaccion);
            if ($copiarMatricula) {
                $json = json_encode(array("success" => true, "mensaje" => "Copiada"));
            } else {
                $json = json_encode(array("success" => false, "mensaje" => "No copiada, error"));
            }
        }
        break;
    case 'getAllPeriodos':
        $tabla = $paga->getAllPeriodos($codigo);
        if (count($tabla) > 0) {
            $json = json_encode(array("success" => true, "mensaje" => "hay pagos", "datos" => $tabla));
        } else {
            $json = json_encode(array("success" => false, "mensaje" => "no hay pagos", "datos" => $tabla));
        }
        break;
    case 'ListarConceptosSelect':
        $tabla = $paga->ListarConceptosSelect($direccion_concepto);
        $json = json_encode($tabla);
        break;
        /* en edicion */
    case 'confirmarAgregarPago':
        // RmodoPago, RentidadFinanciacion, direccion_concepto, concepto_transaccion, tipo_transaccion, monto_transaccion, referencia_transaccion
        $quien_registra = $_SESSION['nombres'];
        $estado = 0;
        $agregar_pago = $paga->confirmarAgregarPago($id,  $entidad_financiera, $direccion_concepto, $id_concepto, $tipo_pago, $periodo_pago, $valor_pago, $referencia_transaccion, $quien_registra, $descripcion, $imagen);
        if ($agregar_pago) {
            $json = json_encode(array("success" => true, "mensaje" => "Pago agregado"));
        } else {
            $json = json_encode(array("success" => false, "mensaje" => "No se agregó un pago al periodo $periodo_pago al parecer tuviste problemas de conexión, si no es el caso contacta para hacer soporte"));
        }
        break;
    case 'eliminarConcepto':
        //consultar si hay el concepto esta enlazado con alguna transaccion, si es asi evitar realizar la accion
        break;
        /* en edicion */
    case 'editarConcepto': //falta un detalle
        //buscar si tiene algun duplicado
        $buscar = $paga->BuscarDuplicadoEtiquetaConceptoIdIncluido($nombre_concepto, $id_concepto);
        if (count($buscar) > 0) {
            $json = json_encode(array("success" => false, "mensaje" => 'Ya existe un concepto con ese nombre'));
        } else {
            //consultar si hay el concepto esta enlazado con alguna transaccion, si es asi evitar realizar la accion
            $update = $paga->EditarConceptoDePago($id_concepto, $nombre_concepto, $descripcion_concepto, $valor_concepto, $estado_concepto, $tipo_concepto);
            if ($update) {
                $json = json_encode(array("success" => true, "mensaje" => 'Ha editado con exito el concepto'));
            } else {
                $json = json_encode(array("success" => false, "mensaje" => 'Ocurrió un error intentelode nuevo, si el problema persiste por favor comunicarlo'));
            }
        }
        break;
    case 'agregarConcepto': //hecho
        //consultar si hay algun concepto con el mismo nombre
        $buscar = $paga->BuscarDuplicadoEtiquetaConcepto($nombre_concepto);
        if (count($buscar) > 0) {
            $json = json_encode(array("success" => false, "mensaje" => 'Ya existe un concepto con ese nombre'));
        } else {
            $update = $paga->AgregarConceptoDePago($nombre_concepto, $descripcion_concepto, $valor_concepto, $estado_concepto, $tipo_concepto);
            if ($update) {
                $json = json_encode(array("success" => true, "mensaje" => 'Ha guardado con exito el concepto'));
            } else {
                $json = json_encode(array("success" => false, "mensaje" => 'Ocurrió un error intentelode nuevo, si el problema persiste por favor comunicarlo'));
            }
        }
        break;
    case 'verSaldoPendiente': //edicion
        $consulta = $paga->verPagoMatricula($codigo);
        // valor_pago_matricula
        if ($consulta != "") {
            //$json = json_encode(array("success" => true, "valor_pagado_matricula" => $consulta['valor_pago_matricula']));
            $consulta_demas_pagos = $paga->sumatoriaDemasPagos($codigo);
            if ($consulta_demas_pagos != "") {
                $json = json_encode(array("success" => true, "mensaje" => "Sigue adelante", 'dato' => $consulta_demas_pagos['total_pagado']));
            } else {
                $json = json_encode(array("success" => true, "mensaje" => "Error", 'dato' => "-1"));
            }
        } else {
            $json = json_encode(array("success" => false, "mensaje" => "Error inesperado, si es persistente por favor recarga la pagina", 'dato' => "-1"));
        }
        break;
    case 'verDescripcionTipotransaccion':
        $consulta = $paga->verDescripcionTipotransaccion($tipo_transaccion);
        if ($consulta != "") {
            $json = json_encode(array("success" => true, "dato" => $consulta));
        } else {
            $json = json_encode(array("success" => false, "mensaje" => "Error inesperado, si es persistente por favor recarga la pagina"));
        }
        break;
    case 'ListarInscritos':
        $inscritos = $paga->ListarInscritos();
        $estudiantes = array();
        foreach ($inscritos as $data) {
            array_push($estudiantes, array('identificacion' => $data['identificacion']));
        }
        if (count($estudiantes) != 0) {
            $json = json_encode(array("success" => true, 'estudiantes' => $estudiantes));
        } else {
            $json = json_encode(array("success" => false, 'mensaje' => $campo_busqueda));
        }
        break;
    case 'AgregarNivelDePago':
        $consulta = $paga->BuscarDuplicadoEtiquetaNivel($nombre);
        if ($consulta == "") {
            $editar = $paga->AgregarNivelDePago($nombre, $descripcion, $estado);
            if ($editar != "") {
                $json = json_encode(array("success" => true, "mensaje" => "Ha guardado con exito la etiqueta"));
            } else {
                $json = json_encode(array("success" => false, "mensaje" => "Error interno por favor intenta de nuevo en otro momento"));
            }
        } else {
            $json = json_encode(array("success" => false, "mensaje" => "La nomenclatura de la etiqueta esta en uso, intenta con otro nombre"));
        }
        break;
    case 'EditarNivelDePago':
        $consulta = $paga->BuscarDuplicadoEtiquetaNivelIdIncluido($nombre, $id);
        if ($consulta == "") {
            $editar = $paga->EditarNivelDePago($id, $nombre, $descripcion, $estado);
            if ($editar != "") {
                $json = json_encode(array("success" => true, "mensaje" => "Ha editado con exito la etiqueta"));
            } else {
                $json = json_encode(array("success" => false, "mensaje" => "Error interno por favor intenta de nuevo en otro momento"));
            }
        } else {
            $json = json_encode(array("success" => false, "mensaje" => "La nomenclatura de la etiqueta esta en uso, puedes dejar la antigua o probar con otro nombre"));
        }
        break;
    case 'ListarNiveles':
        $table = $paga->ListarNiveles();
        $i = 1;
        foreach ($table as $datarow => $data) {
            if ($data["estado"] == 1) {
                $estado = 'Habilitado';
            } else if ($data["estado"] == 0) {
                $estado = 'Inhabilitado';
            } else {
                $estado = 'Error';
            }
            $edit = '<div class="btn btn-sm btn-warning fa fa-pencil-square-o" onclick="agregarEditar(' . $data["id"] . ', \'' . $data["nombre"] . '\',  \'' . $data["descripcion"] . '\', ' . $data["estado"] . ');setInputTipo(\'N\');"></div>';
            $options = $edit;
            array_push($tablaHtmlDataTable['data'], array($i, $data["nombre"], "<span>" . $data["descripcion"] . "</span>", $estado, $options));
            $i++;
        }
        $json = json_encode($tablaHtmlDataTable);
        break;

    case 'ListarConceptos':
        $table = $paga->ListarConceptos();
        $i = 1;
        foreach ($table as $datarow => $data) {
            if ($data["estado"] == 1) {
                $estado = 'Habilitado';
            } else if ($data["estado"] == 0) {
                $estado = 'Inhabilitado';
            } else {
                $estado = 'Error';
            }
            $el_valor = $data["valor"];
            $valorString = '$' . strval(number_format(intval($el_valor, 10)));
            $el_name = $data["nombre"];
            $la_descripción =  $data["descripcion"];
            $delete = '<div title="Eliminar" class="btn btn-sm btn-danger fa fa-trash" onclick="CRUDconcepto(' . $data["id"] . ', \'\',  \'\', \'\', \'\', \'\', \'delete\');"></div>';
            $edit = '<div title="Editar" class="btn btn-sm btn-warning fa fa-pencil-square-o" onclick="CRUDconcepto(' . $data["id"] . ', \'' . $el_name . '\',  \'' . $la_descripción . '\', \'' . $el_valor . '\', ' . $data["estado"] . ', ' . $data['inclusion'] . ', \'update\');"></div>';
            if ($data["id"] == 1 || $data["id"] == 2) {
                $options = '<div class="fa fa-ban" style="color: #d9534f;" title="No tienes permitido editar o eliminar este concepto"></div>';
                $valorString = 'VARIANTE';
            } else {
                $options = $edit . " " . $delete;
            }

            array_push($tablaHtmlDataTable['data'], array($i, $el_name, $la_descripción, $valorString, $estado, $options));
            $i++;
        }
        $json = json_encode($tablaHtmlDataTable);
        break;
    case 'ListarPagos':
        $json = json_encode(array("success" => false, 'mensaje' => $campo_busqueda));
        break;
    case 'ListarEstudiantesMatriculados':
        //hacer sumatoria de los pagos internos
        $tabla = array();
        $estudiantes = $paga->verCoincidencias($campo_busqueda);
        if (count($estudiantes) > 0) {
            /* foreach ($estudiantes as $datarow => $data) {
                $saldo_pagado = $paga->sumatoriaDemasPagos($data['id_inscripcion']);
                array_push($tabla, array(
                    "apellidos_estudiante" => $data['apellidos_estudiante'],
                    "area_programa" => $data['area_programa'], 
                    "documento" => $data['documento'],
                    "id_inscripcion" => $data['id_inscripcion'], 
                    "id_programa" => $data['id_programa'], 
                    "nombre_programa" => $data['nombre_programa'], 
                    "nombres_estudiante" => $data['nombres_estudiante'], 
                    "valor_descuento_pension" => $data['valor_descuento_pension'], 
                    "valor_descuento_programa" => $data['valor_descuento_programa'], 
                    "valor_pago_matricula" => $data['valor_pago_matricula'], 
                    "valor_pension" => $data['valor_pension'], 
                    "valor_programa" => $data['valor_programa'], 
                    "valor_seguro" => $data['valor_seguro'], 
                    "saldo_pagado" => $saldo_pagado['saldo_pagado']
                ));
            } */
            $json = json_encode(array("success" => true, 'mensaje' => 'Mostrando resultados de busqueda', 'estudiantes' => $estudiantes));
        } else {
            $json = json_encode(array("success" => false, 'mensaje' => 'No hay resultados de busqueda'));
        }
        break;
    case 'listarTipoTransaccion':
        $tabla = $paga->listarTipoTransaccion();
        $json = json_encode($tabla);
        break;
    default:
        $json = json_encode(array("success" => false, 'mensaje' => "No hay metodo definido"));
        break;
}
echo $json;
