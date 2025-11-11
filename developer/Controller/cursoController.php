<?php
session_start();
date_default_timezone_set("America/Bogota");
header('content-type: application/json; charset=utf-8');
require('../Models/Cursos.php');

$curso = new Cursos();

$case = '';
$codigo = '';
$estado = '';
$Rperiodo = '';
$Rsede = '';
$Rprograma = '';
$Rhorario = '';
$Rlink = '';
$Rcodigo = '';
$id_curso = '';

if (isset($_GET['case'])) {
    $case = $_GET['case'];
}

//variables editar estado horario
if (isset($_POST['codUsuario'])) {
    $codigo = $_POST['codUsuario'];
}
if (isset($_POST['estado'])) {
    $estado = $_POST['estado'];
}

//fin variables editar horario

//variables para el registro de programacion de horarios
if (isset($_POST['periodo'])) {
    $Rperiodo = $_POST['periodo'];
}
if (isset($_POST['sede'])) {
    $Rsede = $_POST['sede'];
}
if (isset($_POST['programa'])) {
    $Rprograma = $_POST['programa'];
}
if (isset($_POST['horario'])) {
    $Rhorario = $_POST['horario'];
}
if (isset($_POST['link'])) {
    $Rlink = $_POST['link'];
}
if (isset($_POST['curso'])) {
    $Rcodigo = strtoupper($_POST['curso']);
}
if (isset($_POST['docente'])) {
    $docente = $_POST['docente'];
}
if (isset($_POST['modulo'])) {
    $modulo = $_POST['modulo'];
}

//varibles para edicion del curso

if (isset($_POST['id_curso'])) {
    $id_curso = $_POST['id_curso'];
}


$createtable = array('data' => array());
$createtableDes = array('datades' => array());

switch ($case) {
    case 'buscarModulo':
        $query = $curso->buscarModulo($modulo);
        if ($query != "") {
            $response = json_encode(array("success" => true, "id_modulo" => $query["id_modulo"], "nombre_modulo" => $query["nombre_modulo"]));
        } else {
            $response = json_encode(array("success" => false, "mensje" => "Sin informacion o problemas de conexion"));
        }
        break;
    case 'cargarCamposCurso':
        $query = $curso->cargarCamposCurso($id_curso);
        if ($query != '') {
            $periodo = '<div class="row"><div class="col-md-6"><span>Periodo: </span><br><select id="periodo_' . $id_curso . '" onclick="modoElegidoCargarPeriodos(this)" class="form-control select2" style="width: 100%;">
            <option value="">Seleccionar periodo</option>
            <option value="' . $query['id_periodo_cursofk'] . '" selected>' . $query['periodo'] . '</option>
            </select></div></div>';

            $sede = '<div class="row"><div class="col-md-6"><span>Sede: </span><br><select id="sede_' . $id_curso . '" onclick="modoElegidoCargarSedes(this)" class="form-control select2" style="width: 100%;">
            <option value="">Seleccionar sede</option>
            <option value="' . $query['id_sede_cursofk'] . '" selected>' . $query['nombre_sede'] . '</option>
            </select></div></div>';

            $programa = '<div class="row"><div class="col-md-6"><span>Programa: </span><br><select id="programa_' . $id_curso . '" onclick="modoElegidoCargarProgramas(this)" class="form-control select2" style="width: 100%;">
            <option value="">Seleccionar programa</option>
            <option value="' . $query['id_programa_cursofk'] . '" selected>' . $query['nombre_programa'] . ' (' . $query['codigo_programa'] . ')</option>
            </select></div></div>';

            $linkWhatsapp = '<div class="row"><div class="col-md-6"><span>Link WhatsApp: </span><br><input id="linkW_' . $id_curso . '" class="form-control" value="' . $query['link_whatsaap_curso'] . '"> </div></div>';

            $horario = '<div class="row"><div class="col-md-6"><span>Horario: </span><br><select id="horario_' . $id_curso . '" onclick="modoElegidoCargarHorarios(this)" class="form-control select2" style="width: 100%;">
            <option value="">Seleccionar horario</option>
            <option value="' . $query['id_horario_cursofk'] . '" selected>' . $query['nombre_horario'] . ' - ' . $query['dia_horario'] . '</option>
            </select></div></div>';

            $codigoCurso = '<div class="row"><div class="col-md-6"><span>Código Grupo/Curso: </span><br><input id="curso_' . $id_curso . '" readonly="true" class="form-control" value="' . $query['codigo_curso'] . '"></div></div>';

            $docente = '<div class="row"><div class="col-md-6"><span>Docente: </span><br><select id="docente_' . $id_curso . '" onclick="modoElegidoCargarDocente(this)" class="form-control select2" style="width: 100%;">
            <option value="">Seleccionar docente</option>
            <option value="' . $query['id_docentefk'] . '" selected>' . $query['docente'] . '</option>
            </select></div></div>';

            $modulo = '<div class="row"><div class="col-md-6"><span>Modulo: </span><br><select id="modulo_' . $id_curso . '" onclick="modoElegidoCargarModulos(this)" class="form-control select2" style="width: 100%;">
            <option value="">Seleccionar modulo</option>
            <option value="' . $query['id_modulo'] . '" selected>' . $query['nombre_modulo'] . '</option>
            </select></div></div>';

            $elemento = '<div id="divCurso_' . $id_curso . '" class="box panel-primary carta_curso_copia"><label style="cursor: pointer;"><input type="checkbox"> Marcar</label>'
                . $codigoCurso
                . $linkWhatsapp
                . $docente
                . $programa
                . $modulo
                . $horario
                . $sede
                . $periodo
                . '</div>';

            $response = json_encode(array("success" => true, "dato" => $elemento));
        } else {
            $response = json_encode(array("success" => false, "mensaje" => "No se ha podido actualizar la información. Por favor intentelo de nuevo"));
        }
        break;

    case 'listarCursosParaCopiar':
        $table = $curso->ListarCursos();
        foreach ($table as $datarow => $info) {
            array_push($createtable['data'], array(
                '<label class="caja-seleccion"><input onchange="verificarselecciontodo()" class="input-curso-check" type="checkbox" name="los_cursos" id="los_cursos" value="' . $info['id_curso'] . '"> 
                <span class="label label-default">' . $info['codigo_curso'] . ' ' . $info['codigo_programa'] . '</span> 
                <span class="label label-warning">' . $info['periodo'] . '</span>' .
                    ' <span class="label label-default">' . $info['nombre_programa'] . '</span>' .
                    ' <span class="label label-warning">' . $info['docente'] . '</span>' .
                    ' <span class="label label-default">' . $info['nombre_modulo'] . '</span>' .
                    '</label>'
            ));
        }
        $response = json_encode($createtable);
        break;
    case 'listarModulos':
        $ghas = array(["cod" => "1", "nombre" => "POR DEFINIR"]);
        $table = $curso->listarModulos();
        if (count($table) > 0) {
            foreach ($table as $key => $value) {
                array_push($ghas, $value); //["cod" => $value["cod"], "nombre" => $value["nombre"]]
            }
        } else {
            $ghas = array();
        }

        $response = json_encode($ghas);
        break;
        //case para listar los cursos
    case 'ListarCursos':
        $table = $curso->ListarCursos();
        $j = 1;
        foreach ($table as $datarow => $info) {
            if ($info['estado_curso'] == 'on') {
                $estado = '<span class="label label-success boton" onclick="corfirmar(' . $info["id_curso"] . ',\'off\')" title="¿Deshabilitar?">Habilitado</span>';
            } else if ($info['estado_curso'] == 'off') {
                $estado = '<span class="label label-danger boton" onclick="corfirmar(' . $info["id_curso"] . ',\'on\')" title="¿Habilitar?">Deshabilitado</span>';
            } else {
                $estado = '<span class="label label-danger boton" onclick="corfirmar(' . $info["id_curso"] . ',\'on\')" title="¿Restaurar?">Error</span>';;
            }
            $edit = '<div class="label label-warning boton" title="Editar curso:' . $info['codigo_curso'] . ' "
                onclick="CargarEditarCurso(' . $info["id_curso"] .
                ',' . "'" . $info['codigo_curso'] . "'" .
                ',' . "'" . $info['link_whatsaap_curso'] . "'" .
                ',' . $info['id_sede_cursofk'] .
                ',' . $info["id_programa_cursofk"] .
                ',' . $info["id_periodo_cursofk"] .
                ',' . $info['id_horario_cursofk'] .
                ',\'' . $info['id_modulo'] .
                '\',' . $info['id_docentefk'] . ')">Editar</div>';

            $opcion = $edit;

            if (strlen($info['nombre_programa']) >= 20) {
                $string_programa = '<span title="' . $info['nombre_programa'] . '">' . substr($info['nombre_programa'], 0, 20) . '...</span>';
            } else {
                $string_programa = '<span title="' . $info['nombre_programa'] . '">' . $info['nombre_programa'] . '</span>';
            }

            if (strlen($info['nombre_modulo']) >= 20) {
                $string_modulo = '<span title="' . $info['nombre_modulo'] . '">' . substr($info['nombre_modulo'], 0, 20) . '...</span>';
            } else {
                $string_modulo = '<span title="' . $info['nombre_modulo'] . '">' . $info['nombre_modulo'] . '</span>';
            }

            if (strlen($info['docente']) >= 20) {
                $string_docente = '<span title="' . $info['docente'] . '">' . substr($info['docente'], 0, 20) . '...</span>';
            } else {
                $string_docente = '<span title="' . $info['docente'] . '">' . $info['docente'] . '</span>';
            }

            array_push($createtable['data'], array(
                $j,
                '<span class="label label-default">' . strtoupper($info['codigo_curso']) . ' ' . $info['codigo_programa'] . '</span>',
                '<span class="label label-warning">' . $info['periodo'] . '</span>',
                $string_programa,
                $string_modulo,
                $string_docente,
                $info['nombre_sede'] . '/' . $info['nombre_horario'] . '/' . $info['dia_horario'],
                $estado,
                $opcion
            ));
            $j++;
        }
        $response = json_encode($createtable);
        break;
        //fin caso 


    case 'ListarCursosDes':
        $table = $curso->ListarCursosDes();
        $j = 1;
        foreach ($table as $datarow => $row) {
            if ($row['estado_curso'] == 'on') {
                $estado = 'Habilitado';
            } else if ($row['estado_curso'] == 'off') {
                $estado = 'Deshabilitado';
            } else {
                $estado = 'Error';
            }

            // modal eliminar registros/
            $delete = '<div class="btn btn-sm btn-danger fa fa-trash-o" data-toggle="modal" data-target="" 
 onClick="ModalEstadoCurso(' . $row["id_curso"] . ',\'off\')"></div>';

            ///modal recuperar registro///
            $restore = '<div class="btn btn-sm btn-success glyphicon glyphicon-check" data-toggle="modal" data-target=""
 onClick="ModalEstadoCurso(' . $row["id_curso"] . ', \'on\')"></div>';
            if ($row["estado_curso"] == 'on') {
                $opcion = $delete;
            } else {
                $opcion = $restore;
            }
            array_push($createtableDes['datades'], array(
                $j, strtoupper($row['codigo_curso']),
                $row['periodo'],
                $row['nombre_programa'],
                $row['nombre_sede'],
                $row['nombre_horario'],
                $row['dia_horario'],
                $estado,
                $opcion
            ));
            $j++;
        }
        $response = json_encode($createtableDes);
        break;
        //fin caso listas oferta


        // case editar estado de la oferta
    case 'EditarEstadoCurso':

        $query = $curso->EditarEstadoCurso($codigo, $estado);
        if ($query) {
            $response = json_encode(array("success" => true));
        } else {
            $response = json_encode(array("success" => false, "mensaje" => "No se ha podido actualizar la información. Por favor intentelo de nuevo"));
        }
        break;
        //fin estado de la oferta


        // case editar estado de la oferta
    case 'EditarCurso':
        $validarCode = $curso->validarCode($id_curso, $Rcodigo, $Rperiodo, $docente);
        if ($validarCode == '') {
            $query = $curso->EditarCurso($id_curso, $Rcodigo, $Rlink, $Rprograma, $Rsede, $Rhorario, $Rperiodo, $docente, $modulo);
            if ($query) {
                $response = json_encode(array("success" => true, "mensaje" => "Cambios realizados con exito", "ERROR" => $query));
            } else {
                $response = json_encode(array("success" => false, "mensaje" => "No se ha podido actualizar la información. Por favor intentelo de nuevo"));
            }
        } else {
            $response = json_encode(array("success" => false, "mensaje" => "El código de grupo o curso que intenta guardar ya esta en uso, se le sugiere dejar el codigo a como estaba o hacer uno diferente a todo lo registrado"));
        }
        break;
        //fin estado de la oferta

        //lista todas las ofertas deshabilitadas
    case 'GuardarCurso':

        $Rcodigo = trim($Rcodigo);
        $validar = $curso->ValidarCodigo($Rcodigo, $Rperiodo, $docente);
        if ($validar == '') {
            $query = $curso->GuardarCurso(
                $Rcodigo,
                $Rperiodo,
                $Rsede,
                $Rprograma,
                $Rhorario,
                $Rlink,
                $docente,
                $modulo
            );
            if ($query) {
                $response = json_encode(array("success" => true));
            } else {
                $response = json_encode(array("success" => false, "mensaje" => "No se ha podido registrar la información. Por favor intentelo de nuevo"));
            }
        } else {
            $response = json_encode(array("success" => false, "mensaje" => "Sr(a)" . ' ' . $_SESSION['nombres'] . ' ' . "el código de curso que intenta crear se encuentra registrado en la base de datos, verifique por favor los valores de entrada."));
        }
        break;
        //fin caso

        //funcion cargar los cursos en ofertas
    case 'CargarCursosOferta':
        if (isset($_GET['Rperiodos'])) {
            $Rperiodos = $_GET['Rperiodos'];
        }
        if (isset($_GET['Rsedes'])) {
            $Rsedes = $_GET['Rsedes'];
        }
        if (isset($_GET['Rprogramas'])) {
            $Rprogramas = $_GET['Rprogramas'];
        }
        if (isset($_GET['Rhorarios'])) {
            $Rhorarios = $_GET['Rhorarios'];
        }
        $CargarCursos = $curso->CargarCursosOferta($Rperiodos, $Rsedes, $Rprogramas, $Rhorarios);
        $response = json_encode($CargarCursos);
        break;
        //fin caso

        //funcion cargar los cursos para la creacion de la carga academica
    case 'CargarCursoCargaAcademica':
        if (isset($_GET['Rsedes'])) {
            $Rsedes = $_GET['Rsedes'];
        }
        if (isset($_GET['Rprogramas'])) {
            $Rprogramas = $_GET['Rprogramas'];
        }
        if (isset($_GET['Rhorarios'])) {
            $Rhorarios = $_GET['Rhorarios'];
        }
        $cargacurso = $curso->CargarCursoCargaAcademica($Rsedes, $Rprogramas, $Rhorarios);
        $response = json_encode($cargacurso);
        break;
        //fin funcion


    case 'CargarCursoCargaAcademicas':
        if (isset($_GET['Rsedes'])) {
            $Rsedes = $_GET['Rsedes'];
        }
        if (isset($_GET['Rprogramas'])) {
            $Rprogramas = $_GET['Rprogramas'];
        }
        if (isset($_GET['Rhorarios'])) {
            $Rhorarios = $_GET['Rhorarios'];
        }
        $cargacurso = $curso->CargarCursoCargaAcademicas($Rsedes, $Rprogramas, $Rhorarios);
        $response = json_encode($cargacurso);
        break;



    case 'CargarCursoCargaAcademicasOferta':
        if (isset($_GET['Rsedes'])) {
            $Rsedes = $_GET['Rsedes'];
        }
        if (isset($_GET['Rprogramas'])) {
            $Rprogramas = $_GET['Rprogramas'];
        }
        if (isset($_GET['Rhorarios'])) {
            $Rhorarios = $_GET['Rhorarios'];
        }
        $resultado = $curso->CargarCursoCargaAcademicasOferta($Rsedes, $Rprogramas, $Rhorarios);
        $response = json_encode($resultado);
        break;


        //caso para abrir el curso
    case 'AbrirCurso':
        if (isset($_POST['Aidcurso'])) {
            $idcurso = $_POST['Aidcurso'];
        }
        $query = $curso->AbrirCurso($idcurso);
        if ($query) {
            $response = json_encode(array("success" => true, "mensaje" => "¡Curso abierto satisfactoriamente1"));
        } else {
            $response = json_encode(array("success" => false, "mensaje" => "No se ha podido actualizar la información. Por favor intentelo de nuevo"));
        }
        break;
    default:
        $response = json_encode(array("success" => false, "mensaje" => "$case, no existe este metodo"));
        break;
}
echo $response;
