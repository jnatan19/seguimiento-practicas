<?php
session_start();
date_default_timezone_set("America/Bogota");
header('content-type: application/json; charset=utf-8');
require('../Models/Amdcurso.php');
$amd =  new Amdcurso();
if (isset($_GET['case'])) {
    $case = $_GET['case'];
}
if (isset($_GET['id_inscripcion'])) {
    $id_inscripcion = $_GET['id_inscripcion'];
}

//configuración y llamado de la libreria phpmailer, para el envio de correos
require("../phpmailer/class.phpmailer.php");
require("../phpmailer/class.smtp.php");

//variables para el registro de programacion de horarios
if (isset($_POST['sede'])) {
    $Rsede = $_POST['sede'];
}
if (isset($_POST['programa'])) {
    $Rprograma = $_POST['programa'];
}
if (isset($_POST['horario'])) {
    $Rhorario = $_POST['horario'];
}
if (isset($_POST['curso'])) {
    $Rcurso = $_POST['curso'];
}
if (isset($_POST['periodoinicio'])) {
    $Rperiodoinicio = $_POST['periodoinicio'];
}
if (isset($_POST['docente'])) {
    $Rdocente = $_POST['docente'];
}
if (isset($_POST['periodo'])) {
    $Rperiodo = $_POST['periodo'];
}
if (isset($_POST['ambiente'])) {
    $Rambiente = $_POST['ambiente'];
}
if (isset($_POST['id_programa'])) {
    $id_programa = $_POST['id_programa'];
}
if (isset($_POST['id_curso'])) {
    $id_curso = $_POST['id_curso'];
}
if (isset($_POST['id_inscripcion'])) {
    $id_inscripcion = $_POST['id_inscripcion'];
}
if (isset($_POST['id_curso_destino'])) {
    $id_curso_destino = $_POST['id_curso_destino'];
}
if (isset($_POST['id_curso_origen'])) {
    $id_curso_origen = $_POST['id_curso_origen'];
}
if (isset($_POST['codigo_curso'])) {
    $codigo_curso = $_POST['codigo_curso'];
}

//configuracion del email
$mail = new PHPMailer();
$mail->IsSMTP();
$mail->SMTPAuth = true;
$mail->SMTPKeepAlive = true;
$mail->SMTPSecure = "tls";
$mail->SMTPDebug  = 0;
$mail->Host = 'smtp.gmail.com';
$mail->Port = 587;
$mail->Username = "info@scv.edu.co";
$mail->Password = "info2021*";
//$mail->Charset='utf-8';
$mail->AltBody = "";

switch ($case) {
    case 'listarGruposCarga':
        $buscar = $amd->listarGruposCarga($id_inscripcion);
        $response = json_encode($buscar);
        break;
    case 'verPeriodosAsignados':
        $filas = '';
        $cabecera = '';
        $buscar = $amd->listarGruposCarga($id_inscripcion);
        $j = 1;
        foreach ($buscar as $key => $row) {
            $cursostr = $row['codigo_curso'];
            if ($j == 1) {
                $cabecera .= '<tr class="bg-blue"><th colspan="2"><b>PROGRAMA:</b></th><th colspan="4"><b>' . $row['nombre_programa'] . '</b></th></tr>';
                $cabecera .= '<tr class="bg-blue"><th><b>#</b></th><th><b>PERIODO</b></th><th><b>MODULOS</b></th><th><b>DOCENTE</b></th><th><b>GRUPO</b></th><th><b>HORARIO</b></th></tr>';
            } else {
                $filas .= '<tr class="bg-blue"><td colspan="2"><b>PROGRAMA:</b></td><td colspan="4"><b>' . $row['nombre_programa'] . '</b></td></tr>';
                $filas .= '<tr class="bg-blue"><td><b>#</b></td><td><b>PERIODO</b></td><td><b>MODULOS</b></td><td><b>DOCENTE</b></td><td><b>GRUPO</b></td><td><b>HORARIO</b></td></tr>';
            }

            $listaPeriodos = $amd->verPeriodosAsignados($id_inscripcion, $cursostr);
            if (count($listaPeriodos) > 0) {
                $i = 1;
                foreach ($listaPeriodos as $key => $row2) {
                    $filas .= '<tr>';
                    $filas .= '<td>' . $i . '</td>';
                    $filas .= '<td>' . $row2['nombre_periodo'] . '</td>';
                    $modulo = explode(",", $row2['modulos']);
                    $modulos = '';
                    $k = 1;
                    if (count($modulo) < 2) {
                        $consultaModulo = $amd->verModulos($modulo[0]);
                        $modulos .= $consultaModulo['nombre_modulo'];
                    } else {
                        foreach ($modulo as $key => $valor) {
                            $consultaModulo = $amd->verModulos($valor);
                            if (count($modulo) == $k) {
                                $modulos .= '<b>' . $k . ': </b>' . $consultaModulo['nombre_modulo'];
                            } else {
                                $modulos .= '<b>' . $k . ': </b>' . $consultaModulo['nombre_modulo'] . '<br>';
                            }
                            $k++;
                        }
                    }
                    $filas .= '<td>' . $modulos . '</td>'; /// modulos otro foreach
                    $filas .= '<td>' . $row2['nombre_docente'] . '</td>';
                    $filas .= '<td>' . $row2['curso'] . '</td>';
                    $filas .= '<td>' . $row2['horario'] . '</td>';
                    $filas .= '</tr>';
                    $i++;
                }
            } else {
                $filas .= '<tr><td colspan="100%">Datos eliminados por el auxiliar de articulación</td></tr>';
            }
            $j++;
        }
        if (count($buscar) > 0) {
            $response = json_encode(array("success" => true, "cuerpo" => $filas, "cabecera" => $cabecera));
        } else {
            $response = json_encode(array("success" => false, "mensaje" => "Ocurrió un error inesperado, se sugiere verificar la conexión a internet y recargar la página"));
        }
        break;

    case 'RealizarCopiaDelEstudiante':
        $buscar = $amd->buscarAsignacionDetalleCarga($id_inscripcion, $id_curso);
        if ($buscar != "") {
            $response = json_encode(array("success" => false, "mensaje" => "Ya el estudiante tiene asignado este grupo, verifica si no te equivocaste"));
        } else {
            $realizar = $amd->RealizarCopiaDelEstudiante($id_inscripcion, $id_curso);
            if ($realizar) {
                $response = json_encode(array("success" => true, "mensaje" => "Guardado!"));
            } else {
                $response = json_encode(array("success" => false, "mensaje" => "Error!"));
            }
        }
        break;

    case 'cargarProgramas':
        $respuesta = $amd->cargar_programas();
        $response = json_encode($respuesta);
        break;

    case 'listarTodosLosEstudiantesEnCurso':
        $table = array('data' => array());
        $tabla = $amd->listarTodosLosEstudiantesEnCurso();
        $j = 1;
        if (isset($_GET['_'])) {
            $iuhsfsuh = $_GET['_'];
        }
        foreach ($tabla as $datos => $data) {
            $mover = '<div class="btn btn-warning fa fa-refresh btn-sm" title="CAMBIAR DE GRUPO" onclick="cambiarDeGrupo(' . $data["id_inscripcion"] . ',' . $data["id_curso"] . ',' . $data["programa_matriculado"] . ');"></div>';
            $cambiarPrograma = '<div class="btn btn-danger fa fa-ban btn-sm" title="SACAR DEL GRUPO" onclick="sacarDelGrupo(' . $data["id_inscripcion"] . ',' . $data["id_curso"] . ',\'' . $data["apellido_uno"] . ' ' . $data["apellido_dos"] . ' ' . $data["nombre_uno"] . ' ' . $data["nombre_dos"] . '\');"></div>';
            $agregarPeriodoCurso = '<div class="btn btn-info fa fa-plus btn-sm" title="VER INFO Y/O DUPLICAR ESTUDIANTE EN OTRO PERIODO" onclick="agregarGrupoPeriodo(' . $data["id_inscripcion"] . ',' . $data["id_curso"] . ');"></div>';

            $programa = $amd->buscarProgramaMatriculado($data['programa_matriculado']);

            $opcion = $cambiarPrograma . ' ' . $agregarPeriodoCurso;

            array_push($table['data'], array(
                $j,
                $data['identificacion'],
                $data['apellido_uno'],
                $data['apellido_dos'],
                $data['nombre_uno'],
                $data['nombre_dos'],
                $data['nombre_institucion'],
                $data['nombre_programa'],
                $data['nombre_curso'],
                //'<span class="label label-warning">' . $data['nombre_periodo'] . '</span>',
                //$data['horario_curso'],
                $opcion
            ));
            $j++;
        }
        $response = json_encode($table);
        break;

    case 'cambiarDeGrupo':
        $modulos = $amd->cambiarDeGrupo($id_inscripcion, $id_curso_origen, $id_curso_destino);

        if ($modulos) {
            $response = json_encode(array("success" => true, "mensaje" => "Acción realizada con exito"));
        } else {
            $response = json_encode(array("success" => false, "mensaje" => "Ocurrio un problema intentalo mas tarde"));
        }
        break;

    case 'sacarDelGrupo':
        $buscarCursos = $amd->verPeriodosAsignados($id_inscripcion, $id_curso);
        foreach ($buscarCursos as $key => $row) {
            $modulos = $amd->sacarDelGrupo($id_inscripcion, $row['id_curso']);
        }
        if (count($buscarCursos) > 0) {
            $response = json_encode(array("success" => true, "mensaje" => "Acción realizada con exito"));
        } else {
            $response = json_encode(array("success" => false, "mensaje" => "Ocurrio un problema intentalo mas tarde"));
        }
        break;

    case 'ListarEstudiantesGrupo':
        $modulos = $amd->ListarEstudiantesGrupo($id_curso);

        if (count($modulos) > 0) {
            $response = json_encode(array("success" => true, "mensaje" => "OK", "lista" => $modulos));
        } else {
            $response = json_encode(array("success" => false, "mensaje" => "Ocurrio un problema intentalo mas tarde"));
        }
        break;
    case 'cambiarPrograma':
        $modulos = $amd->cambiarPrograma($id_inscripcion, $id_programa);

        if ($modulos) {
            $response = json_encode(array("success" => true, "mensaje" => "Guardado"));
        } else {
            $response = json_encode(array("success" => false, "mensaje" => "Ocurrio un problema intentalo mas tarde"));
        }
        break;
    case 'realizarAsignacionDeCursoAlEstudianteSinCurso':
        $query = $amd->realizarAsignacionDeCursoAlEstudianteSinCurso($id_inscripcion, $id_curso);
        if ($query) {
            $response = json_encode(array('success' => true, 'mensaje' => 'Operación realizada'));
        } else {
            $response = json_encode(array('success' => false, 'mensaje' => 'Error no se pudo completar la acción'));
        }
        break;
    case 'EstudianteSinCurso':
        $table = array('data' => array());
        $tabla = $amd->EstudianteSinCurso();
        $j = 1;
        foreach ($tabla as $datos => $data) {
            $mover = '<div class="btn btn-primary btn-sm fa fa-link" title="ASIGNAR GRUPO" data-toggle="modal" onclick="ModalMoverEstudianteNuevo(' . $data['id_inscripcion'] . ',' . $data['programa_matriculado'] . ')"> </div>';
            $cambiarPrograma = '<div class="btn btn-success btn-sm fa fa-refresh" title="CAMBIAR PROGRAMA" data-toggle="modal" onclick="ModalCambiarPrograma(' . $data['id_inscripcion'] . ',' . $data['programa_matriculado'] . ')"> </div>';
            $programa = $amd->buscarProgramaMatriculado($data['programa_matriculado']);

            $opcion = $cambiarPrograma . ' ' . $mover;

            $descripcion = '<span style="color:red;font-size:10px;">' . $data['descripcion_convenio'] . '</span>';

            array_push($table['data'], array(
                $j,
                $data['identificacion'],
                $data['apellido_estudiante'] . ' ' . $data['apellido_dos_estudiante'] . ' ' . $data['nombre_estudiante'] . ' ' . $data['nombre_dos_estudiante'] . '<br>' . $descripcion . '</span>',
                $programa['nombre_programa'] . ' <span class="label label-default">' . $programa['codigo_programa'] . '</span>',
                $opcion
            ));
            $j++;
        }
        $response = json_encode($table);

        break;

    case 'verInfoCurso':
        if (isset($_POST['curso_destino'])) {
            $curso_destino = $_POST['curso_destino'];
        }

        $ambiente = $amd->verInfoCurso($curso_destino);
        if ($ambiente != '') {
            $response = json_encode(array("success" => true, 'datos' => $ambiente));
        } else {
            $response = json_encode(array("success" => false, 'mensaje' => "Error"));
        }
        break;

    case 'listarCursosPorPrograma':
        if (isset($_GET['programa'])) {
            $programa = $_GET['programa'];
        }
        $ambiente = $amd->listarCursosPorPrograma($programa);
        $response = json_encode($ambiente);
        break;

    case 'buscarPeriodosCurso':
        $consulta = $amd->buscarPeriodosCurso($codigo_curso);
        if (count($consulta) > 0) {
            $html = "";
            foreach ($consulta as $key => $row) {
                $html .= '<div><label style="cursor: pointer;"><input style="cursor: pointer;" type="checkbox" name="cosa" id="' . $row['id_curso'] . '"> ' . $row['nombre_periodo'] . '</label></div>';
            }
            $response = json_encode(array("success" => true, "mensaje" => "HOLA", "datos" => $html, "hgdsad" => $consulta));
        } else {
            $response = json_encode(array("success" => false, "mensaje" => "Verifique su conexión a internet"));
        }
        break;


























        //case cargar los modulos programados en el curso
    case 'CargarModulosProgramados':
        $modulos = $amd->CargarModulosProgramados($Rcurso);
        $programados = array();
        foreach ($modulos as $data) {
            array_push(
                $programados,
                array(
                    'id_carga' => $data['id_carga'],
                    'id_curso_cargafk' => $data['id_curso_cargafk'],
                    'codigo_curso' => strtoupper($data['codigo_curso']),
                    'id_sede_cursofk' => $data['id_sede_cursofk'],
                    'nombre_sede' => $data['nombre_sede'],
                    'id_programa_cursofk' => $data['id_programa_cursofk'],
                    'id_horario_cursofk' => $data['id_horario_cursofk'],
                    'nombre_horario' => strtoupper($data['nombre_horario']),
                    'dia_horario' => $data['dia_horario'],
                    'id_modulo_cargafk' => $data['id_modulo_cargafk'],
                    'nombre_modulo' => $data['nombre_modulo'],
                    'id_docente_cargafk' => $data['id_docente_cargafk'],
                    'nombre_docente' => $data['nombre_docente'],
                    'apellido_docente' => $data['apellido_docente'],
                    'id_periodo_cargafk' => $data['id_periodo_cargafk'],
                    'periodo' => $data['periodo'],
                    'id_periodo_iniciofk' => $data['id_periodo_iniciofk'],
                    'fechainicio' => $data['fechainicio'],
                    'fechafin' => $data['fechafin'],
                    'link_whatsaap_curso' => $data['link_whatsaap_curso'],
                    'id_ambiente_cargafk' => $data['id_ambiente_cargafk'],
                    'nombre_ambiente' => $data['nombre_ambiente'],
                    'infra_nombre_tipo_area' => $data['infra_nombre_tipo_area'],
                    'fecha_carga' => $data['fecha_carga'],
                    'estado_carga' => $data['estado_carga'],
                    'borrado_logico' => $data['borrado_logico'],
                    'creado_por' => strtoupper(strtolower($data['creado_por']))
                )
            );
        }
        if (count($programados) != 0) {
            $response = json_encode(array("success" => true, "programados" => $programados));
        } else {
            $response = json_encode(array("success" => false, 'mensaje' => "No se encontraron módulos proramados"));
        }
        break;

















































        //contar cantidad del estudiante que han visto el modulo
    case 'CantidadEstudianteModuloVisto':
        $Rmodulo = $_POST['idmodulo'];
        $resultado = $amd->CantidadEstudianteModuloVisto($Rmodulo, $Rcurso);
        $cantidad = $resultado['cantidad'];
        $response = json_encode(array("success" => true, "cantidad" => $cantidad));
        break;


        //validar si hay notas registradas en el modulo
    case 'ValidarNotasRegistradas':

        if (isset($_POST['Mcurso'])) {
            $Rcurso = $_POST['Mcurso'];
        }
        if (isset($_POST['Mmodulo'])) {
            $Rmodulo = $_POST['Mmodulo'];
        }


        $resultado = $amd->ValidarNotasRegistradas($Rmodulo, $Rcurso);
        $cantidad = $resultado['cantidad'];
        $promedio = $resultado['promedio'];
        if ($cantidad > 0 && $promedio > 0) {
            $response = json_encode(array("success" => true, "No es realizar el cambio en la asignación el curso presenta notas registradas en el módulo"));
        } else {
            $response = json_encode(array("success" => false, ""));
        }
        break;


        //funcion para la busqueda de moudulos programados

    case 'BuscarModulosProgramados':

        $resultado = $amd->BuscarModulosProgramados($Rmodulo, $Rcurso);
        $total = $resultado['total'];
        $response = json_encode(array("success" => true, "total" => $total));
        break;



    case 'ConsultarCursosAgrupados':
        $resultado = $amd->ConsultarCursosAgrupados();
        $listacurso = array();
        foreach ($resultado as $data) {
            array_push(
                $listacurso,
                array(
                    'id_cursofk' => $data['id_cursofk'],
                    'codigo_curso' => $data['codigo_curso'],
                    'id_periodo_cursofk' => $data['id_periodo_cursofk'],
                    'periodo' => $data['periodo'],
                    'id_sede_cursofk' => $data['id_sede_cursofk'],
                    'nombre_sede' => $data['nombre_sede'],
                    'codigo_programa' => $data['codigo_programa'],
                    'nombre_programa' => $data['nombre_programa'],
                    'id_programa_cursofk' => $data['id_programa_cursofk'],
                    'nombre_horario' => $data['nombre_horario'],
                    'id_horario_cursofk' => $data['id_horario_cursofk'],
                    'dia_horario' => $data['dia_horario'],
                    'cantidad' => $data['cantidad']
                )
            );
        }
        if (count($listacurso) != 0) {
            $response = json_encode(array("success" => true, 'listacurso' => $listacurso));
        } else {
            $response = json_encode(array("success" => false, 'mensaje' => "!Sin registros¡"));
        }

        break;


        //funcion para la carga acdemica de docentes
    case 'ConsultaCargaAdemicaDocente':
        if (isset($_POST['txtselectperiodocarga'])) {
            $periodo = $_POST['txtselectperiodocarga'];
        }

        $lista = $amd->ConsultaCargaAdemicaDocente($periodo);
        $listacarga = array();
        foreach ($lista as $data) {
            array_push(
                $listacarga,
                array(
                    'codigo_curso' => $data['codigo_curso'],
                    'cantidad' => $data['cantidad'],
                    'nombre_docente' => $data['nombre_docente'],
                    'apellido_docente' => $data['apellido_docente'],
                    'periodo' => $data['periodo'],
                    'nombre_sede' => $data['nombre_sede'],
                    'nombre_horario' => $data['nombre_horario'],
                    'dia_horario' => $data['dia_horario'],
                    'creado_por' => $data['creado_por'],
                    'fecha_carga' => $data['fecha_carga'],
                )
            );
        }
        if (count($listacarga) != 0) {
            $response = json_encode(array("success" => true, 'listacarga' => $listacarga));
        } else {
            $response = json_encode(array("success" => false, 'mensaje' => "No se encontraron cargas académicas"));
        }
        break;

        //funcion para la carga de estudiantes de cursos con mayor estudiantes a
    case 'ListarEstudiantesMoverCurso':
        $Rcurso = $_POST['Fcurso'];
        $est = $amd->ListarEstudiantesMoverCurso($Rcurso);
        $lista = array();
        foreach ($est as $data) {
            array_push(
                $lista,
                array(
                    'id_estudiante_matricula_detallefk' => $data['id_estudiante_matricula_detallefk'],
                    'identificacion' => $data['identificacion'],
                    'apellido_estudiante' => $data['apellido_estudiante'],
                    'nombre_estudiante' => $data['nombre_estudiante'],
                    'email_estudiante' => $data['email_estudiante'],
                    'descripcion_convenio' => $data['descripcion_convenio'],
                    'periodo' => $data['periodo'],
                    'id_periodo_inscripcionfk' => $data['id_periodo_inscripcionfk'],
                    'id_programa_inscripcionfk' => $data['id_programa_inscripcionfk'],
                    'id_cursofk' => $data['id_cursofk'],
                    'codigo_curso' => strtoupper($data['codigo_curso'])
                )
            );
        }
        if (count($lista) != 0) {
            $response = json_encode(array("success" => true, 'lista' => $lista));
        } else {
            $response = json_encode(array("success" => false, 'mensaje' => "No se encontraron estudiantes matriculados en el curso seleccionado"));
        }

        break;



        //funcion para la carga de curso para busquedad de estudiantes a mover 
    case 'CargarCursosMoverEstudiantes':
        if (isset($_GET['Fperiodoinicio'])) {
            $periodo = $_GET['Fperiodoinicio'];
        }

        $est = $amd->CargarCursosMoverEstudiantes($periodo);
        $response = json_encode($est);
        break;

        //funcion para la carga de estudiantes para mover
    case 'ListarBuscarEstudiantesMover':
        $Rcurso = $_POST['Fcursobuscar'];
        $est = $amd->ListarBuscarEstudiantesMover($Rcurso);
        $lista = array();
        foreach ($est as $data) {
            array_push(
                $lista,
                array(
                    'id_estudiante_matricula_detallefk' => $data['id_estudiante_matricula_detallefk'],
                    'identificacion' => $data['identificacion'],
                    'apellido_estudiante' => $data['apellido_estudiante'],
                    'nombre_estudiante' => $data['nombre_estudiante'],
                    'email_estudiante' => $data['email_estudiante'],
                    'descripcion_convenio' => $data['descripcion_convenio'],
                    'nombre_sede' => $data['nombre_sede'],
                    'nombre_horario' => $data['nombre_horario'],
                    'nombre_programa' => $data['nombre_programa'],
                    'dia_horario' => $data['dia_horario'],
                    'periodo' => $data['periodo'],
                    'id_periodo_inscripcionfk' => $data['id_periodo_inscripcionfk'],
                    'id_horario_inscripcionfk' => $data['id_horario_inscripcionfk'],
                    'id_cursofk' => $data['id_cursofk'],
                    'codigo_curso' => strtoupper($data['codigo_curso'])
                )
            );
        }
        if (count($lista) != 0) {
            $response = json_encode(array("success" => true, 'lista' => $lista));
        } else {
            $response = json_encode(array("success" => false, 'mensaje' => "No se encontraron estudiantes matriculados en el curso seleccionado"));
        }
        break;


        //funcion lista los estudiantes nuevos 
    case 'ListarEstudianteCursoNuevos':
        if (isset($_POST['Fncursobuscar'])) {
            $Rcurso = $_POST['Fncursobuscar'];
        }

        $est = $amd->ListarEstudianteCursoNuevos($Rcurso);
        $lista = array();
        foreach ($est as $data) {
            array_push(
                $lista,
                array(
                    'id_estudiante_matricula_detallefk' => $data['id_estudiante_matricula_detallefk'],
                    'identificacion' => $data['identificacion'],
                    'apellido_estudiante' => $data['apellido_estudiante'],
                    'nombre_estudiante' => $data['nombre_estudiante'],
                    'email_estudiante' => $data['email_estudiante'],
                    'descripcion_convenio' => $data['descripcion_convenio'],
                    'nombre_sede' => $data['nombre_sede'],
                    'nombre_horario' => $data['nombre_horario'],
                    'nombre_programa' => $data['nombre_programa'],
                    'dia_horario' => $data['dia_horario'],
                    'periodo' => $data['periodo'],
                    'id_periodo_inscripcionfk' => $data['id_periodo_inscripcionfk'],
                    'id_horario_inscripcionfk' => $data['id_horario_inscripcionfk'],
                    'id_cursofk' => $data['id_cursofk'],
                    'codigo_curso' => strtoupper($data['codigo_curso'])
                )
            );
        }
        if (count($lista) != 0) {
            $response = json_encode(array("success" => true, 'lista' => $lista));
        } else {
            $response = json_encode(array("success" => false, 'mensaje' => "No se encontraron estudiantes matriculados en el curso seleccionado"));
        }
        break;


        //funcion para la carga de estudiantes para mover
    case 'ListarEstudianteCursoMover':
        $Rcurso = $_POST['Fmcursobuscar'];
        $est = $amd->ListarEstudianteCursoMover($Rcurso);
        $lista = array();
        foreach ($est as $data) {
            array_push(
                $lista,
                array(
                    'id_estudiante_matricula_detallefk' => $data['id_estudiante_matricula_detallefk'],
                    'identificacion' => $data['identificacion'],
                    'apellido_estudiante' => $data['apellido_estudiante'],
                    'nombre_estudiante' => $data['nombre_estudiante'],
                    'email_estudiante' => $data['email_estudiante'],
                    'descripcion_convenio' => $data['descripcion_convenio'],
                    'nombre_sede' => $data['nombre_sede'],
                    'nombre_horario' => $data['nombre_horario'],
                    'nombre_programa' => $data['nombre_programa'],
                    'dia_horario' => $data['dia_horario'],
                    'periodo' => $data['periodo'],
                    'id_periodo_inscripcionfk' => $data['id_periodo_inscripcionfk'],
                    'id_horario_inscripcionfk' => $data['id_horario_inscripcionfk'],
                    'id_cursofk' => $data['id_cursofk'],
                    'codigo_curso' => strtoupper($data['codigo_curso'])
                )
            );
        }
        if (count($lista) != 0) {
            $response = json_encode(array("success" => true, 'lista' => $lista));
        } else {
            $response = json_encode(array("success" => false, 'mensaje' => "No se encontraron estudiantes matriculados en el curso seleccionado"));
        }
        break;
        //mover estudiante de curso
    case 'MoverEstudianteCurso':
        if (isset($_POST['Mestudiante'])) {
            $estudiante = $_POST['Mestudiante'];
        }
        if (isset($_POST['Fcursobuscar'])) {
            $curso = $_POST['Fcursobuscar'];
        }
        if (isset($_POST['Fidhorariobuscar'])) {
            $horario = $_POST['Fidhorariobuscar'];
        }
        if (isset($_POST['Fcurso'])) {
            $fcurso = $_POST['Fcurso'];
        }
        if (isset($_POST['Fidhorario'])) {
            $fhorario = $_POST['Fidhorario'];
        }
        if (isset($_POST['Fprogramacurso'])) {
            $fprograma = $_POST['Fprogramacurso'];
        }


        $query = $amd->MoverEstudianteCurso($estudiante, $curso, $fprograma);

        if ($query != '') {

            $response = json_encode(array("success" => true, "mensaje" => "cambio realizado satisfactoriamente!"));
            $res = $amd->OrganizarestudiantesCurso($curso);
            if ($res != '') {
                $response = json_encode(array("success" => true, "mensaje" => "Organizado curso!"));
            } else {
                $response = json_encode(array("success" => false, "mensaje" => "No se pudo oragnizar curso!"));
            }
        } else {
            $response = json_encode(array("success" => false, "mensaje" => "No se pudo realizar el cambio"));
        }

        $sql = $amd->MoverEstudianteHorario($estudiante, $horario);

        if ($sql != '') {

            $response = json_encode(array("success" => true, "mensaje" => "cambio realizado satisfactoriamente!"));
        } else {
            $response = json_encode(array("success" => false, "mensaje" => "No se pudo realizar el cambio"));
        }

        $sql = $amd->CopiaCursoMatricula($estudiante, $fcurso, $fhorario);

        if ($sql != '') {

            $response = json_encode(array("success" => true, "mensaje" => "Copia Realizada satisfactoriamente"));
        } else {
            $response = json_encode(array("success" => false, "mensaje" => "No se pudo realizar el cambio"));
        }



        break;



        //buscar ultimo modulo programado del curso donde se va a mover el estudiante en la organizacion de grupos
    case 'BuscarUltimoModuloProgramado':
        if (isset($_POST['Fcursobuscar'])) {
            $Rcurso = $_POST['Fcursobuscar'];
        }
        $est = $amd->BuscarUltimoModuloProgramado($Rcurso);
        $lista = array();
        foreach ($est as $data) {
            array_push(
                $lista,
                array(
                    'id_curso_cargafk' => $data['id_curso_cargafk'],
                    'id_sede_cursofk' => $data['id_sede_cursofk'],
                    'id_programa_cursofk' => $data['id_programa_cursofk'],
                    'id_modulo' => $data['id_modulo'],
                    'nombre_modulo' => $data['nombre_modulo'],
                    'periodo' => $data['periodo'],
                    'tipo' => $data['tipo']
                )
            );
        }
        if (count($lista) != 0) {
            $response = json_encode(array("success" => true, 'lista' => $lista));
        } else {
            $response = json_encode(array("success" => false, 'mensaje' => "No se encontraron módulos programados"));
        }
        break;


        //buscar ultimo modulo programado del curso donde se mueve los estudiantes cruzados
    case 'BuscarUltimoModuloProgramadoCursoMover':
        if (isset($_POST['Fmcursobuscar'])) {
            $Rcurso = $_POST['Fmcursobuscar'];
        }

        $est = $amd->BuscarUltimoModuloProgramado($Rcurso);
        $lista = array();
        foreach ($est as $data) {
            array_push(
                $lista,
                array(
                    'id_curso_cargafk' => $data['id_curso_cargafk'],
                    'id_sede_cursofk' => $data['id_sede_cursofk'],
                    'id_programa_cursofk' => $data['id_programa_cursofk'],
                    'id_modulo' => $data['id_modulo'],
                    'nombre_modulo' => $data['nombre_modulo'],
                    'periodo' => $data['periodo'],
                    'tipo' => $data['tipo']
                )
            );
        }
        if (count($lista) != 0) {
            $response = json_encode(array("success" => true, 'lista' => $lista));
        } else {
            $response = json_encode(array("success" => false, 'mensaje' => "No se encontró record de módulos"));
        }
        break;



        //buscar ultimo modulo programado del curso donde se mueve los estudiantes cruzados
    case 'BuscarRecordCursoBuscarNuevos':
        if (isset($_POST['Fncursobuscar'])) {
            $Rcurso = $_POST['Fncursobuscar'];
        }

        $est = $amd->BuscarRecordCursoBuscarNuevos($Rcurso);
        $lista = array();
        foreach ($est as $data) {
            array_push(
                $lista,
                array(
                    'id_curso_cargafk' => $data['id_curso_cargafk'],
                    'id_sede_cursofk' => $data['id_sede_cursofk'],
                    'id_programa_cursofk' => $data['id_programa_cursofk'],
                    'id_modulo' => $data['id_modulo'],
                    'nombre_modulo' => $data['nombre_modulo'],
                    'periodo' => $data['periodo'],
                    'tipo' => $data['tipo']
                )
            );
        }
        if (count($lista) != 0) {
            $response = json_encode(array("success" => true, 'lista' => $lista));
        } else {
            $response = json_encode(array("success" => false, 'mensaje' => "No se encontró record de módulos"));
        }
        break;

        ///cargar pensum de los estudiantes a mover
    case 'CargarPensumMover':

        if (isset($_POST['Fprogramacurso'])) {
            $Rprograma = $_POST['Fprogramacurso'];
        }
        if (isset($_POST['Fsedecurso'])) {
            $Rsede = $_POST['Fsedecurso'];
        }

        $modulos = $amd->CargarPensumMover($Rsede, $Rprograma);
        $pensum = array();
        foreach ($modulos as $data) {
            array_push(
                $pensum,
                array(
                    'id_pensum_modulofk' => $data['id_pensum_modulofk'],
                    'nombre_modulo' => $data['nombre_modulo'],
                    'nombre_version' => $data['nombre_version'],
                    'int_horas_pensum' => $data['int_horas_pensum'],
                    'id_modulo' => $data['cod']
                )
            );
        }
        if (count($pensum) != 0) {
            $response = json_encode(array("success" => true, 'pensum' => $pensum));
        } else {
            $response = json_encode(array("success" => false, 'mensaje' => "No se encontraron módulos para el programa seleccionado"));
        }
        break;

        ///cargar pensum de los estudiantes cruzados a mover 
    case 'CargarPensumMoverCruzados':

        if (isset($_POST['Fmidprograma'])) {
            $Rprograma = $_POST['Fmidprograma'];
        }
        if (isset($_POST['Fmidsede'])) {
            $Rsede = $_POST['Fmidsede'];
        }

        $modulos = $amd->CargarPensumMover($Rsede, $Rprograma);
        $pensum = array();
        foreach ($modulos as $data) {
            array_push(
                $pensum,
                array(
                    'id_pensum_modulofk' => $data['id_pensum_modulofk'],
                    'nombre_modulo' => $data['nombre_modulo'],
                    'nombre_version' => $data['nombre_version'],
                    'int_horas_pensum' => $data['int_horas_pensum'],
                    'id_modulo' => $data['cod']
                )
            );
        }
        if (count($pensum) != 0) {
            $response = json_encode(array("success" => true, 'pensum' => $pensum));
        } else {
            $response = json_encode(array("success" => false, 'mensaje' => "¡No se encontraron módulos!"));
        }
        break;


    case 'CargarPensumBuscarCruzados':

        if (isset($_POST['Fmidprograma'])) {
            $Rprograma = $_POST['Fmidprograma'];
        }
        if (isset($_POST['Fmidsede'])) {
            $Rsede = $_POST['Fmidsede'];
        }

        $modulos = $amd->CargarPensumMover($Rsede, $Rprograma);
        $pensum = array();
        foreach ($modulos as $data) {
            array_push(
                $pensum,
                array(
                    'id_pensum_modulofk' => $data['id_pensum_modulofk'],
                    'nombre_modulo' => $data['nombre_modulo'],
                    'nombre_version' => $data['nombre_version'],
                    'int_horas_pensum' => $data['int_horas_pensum'],
                    'id_modulo' => $data['cod']
                )
            );
        }
        if (count($pensum) != 0) {
            $response = json_encode(array("success" => true, 'pensum' => $pensum));
        } else {
            $response = json_encode(array("success" => false, 'mensaje' => "¡No se encontraron módulos!"));
        }
        break;



    case 'CargarPensumNuevosEstudiantesBuscar':

        if (isset($_POST['Fnprogramacurso'])) {
            $Rprograma = $_POST['Fnprogramacurso'];
        }
        if (isset($_POST['Fnsedecurso'])) {
            $Rsede = $_POST['Fnsedecurso'];
        }

        $modulos = $amd->CargarPensumNuevosEstudiantes($Rsede, $Rprograma);
        $pensum = array();
        foreach ($modulos as $data) {
            array_push(
                $pensum,
                array(
                    'id_pensum_modulofk' => $data['id_pensum_modulofk'],
                    'nombre_modulo' => $data['nombre_modulo'],
                    'nombre_version' => $data['nombre_version'],
                    'int_horas_pensum' => $data['int_horas_pensum'],
                    'id_modulo' => $data['cod']
                )
            );
        }
        if (count($pensum) != 0) {
            $response = json_encode(array("success" => true, 'pensum' => $pensum));
        } else {
            $response = json_encode(array("success" => false, 'mensaje' => "¡No se encontraron módulos!"));
        }
        break;


    case 'CargarPensumNuevosEstudiantes':

        if (isset($_POST['Fnidprograma'])) {
            $Rprograma = $_POST['Fnidprograma'];
        }
        if (isset($_POST['Fnidsede'])) {
            $Rsede = $_POST['Fnidsede'];
        }

        $modulos = $amd->CargarPensumNuevosEstudiantes($Rsede, $Rprograma);
        $pensum = array();
        foreach ($modulos as $data) {
            array_push(
                $pensum,
                array(
                    'id_pensum_modulofk' => $data['id_pensum_modulofk'],
                    'nombre_modulo' => $data['nombre_modulo'],
                    'nombre_version' => $data['nombre_version'],
                    'int_horas_pensum' => $data['int_horas_pensum'],
                    'id_modulo' => $data['cod']
                )
            );
        }
        if (count($pensum) != 0) {
            $response = json_encode(array("success" => true, 'pensum' => $pensum));
        } else {
            $response = json_encode(array("success" => false, 'mensaje' => "¡No se encontraron módulos!"));
        }
        break;



        //buscar sede programa
    case 'BuscarSedePrograma':
        if (isset($_POST['Fcursobuscar'])) {
            $Rcurso = $_POST['Fcursobuscar'];
        }

        $resultado = $amd->BuscarSedePrograma($Rcurso);
        $sede = $resultado['id_sede_cursofk'];
        $programa = $resultado['id_programa_cursofk'];
        $response = json_encode(array("success" => true, "sede" => $sede, "programa" => $programa));
        break;



        //buscar sede programa estudiantes cruzados
    case 'BuscarSedeProgramaNuevos':

        if (isset($_POST['Fncursobuscar'])) {
            $Rcurso = $_POST['Fncursobuscar'];
        }

        $resultado = $amd->BuscarSedeProgramaNuevos($Rcurso);
        $sede = $resultado['id_sede_cursofk'];
        $programa = $resultado['id_programa_cursofk'];
        $horario = $resultado['nombre_horario'];
        $dia = $resultado['dia_horario'];
        $nombre_programa = $resultado['nombre_programa'];
        $nombre_sede = $resultado['nombre_sede'];


        $response = json_encode(array("success" => true, "sede" => $sede, "programa" => $programa, "horario" => $horario, "dia" => $dia, "nombre_programa" => $nombre_programa, "nombre_sede" => $nombre_sede));
        break;

    case 'CompararPlanEstudio':
        if (isset($_POST['Fsedecurso'])) {
            $Rsede = $_POST['Fsedecurso'];
        }
        if (isset($_POST['Fprogramacurso'])) {
            $Rprograma = $_POST['Fprogramacurso'];
        }
        if (isset($_POST['Fidsede'])) {
            $sede = $_POST['Fidsede'];
        }
        if (isset($_POST['Fidprograma'])) {
            $programa = $_POST['Fidprograma'];
        }


        $resp = $amd->CargarPensum($sede, $programa); // carga de pensum de estudiantes a buscar
        $resm = $amd->CargarPensumMover($Rsede, $Rprograma); // carga de pensum de estudiantes a mover
        $registros = array();
        foreach ($resp as $datap) {
            foreach ($resm as $datam) {
                if ($datap['id_modulo'] == $datam['id_modulo']) {
                    array_push($registros, array(
                        'id_modulo' => $datap['id_modulo'],
                        'nombre_modulo' => $datap['nombre_modulo']
                    ));
                }
            }
        }
        break;
        //funcion para abrir curso o grupo
    case 'AbrirGrupo':
        if (isset($_POST['Acurso'])) {
            $curso = $_POST['Acurso'];
        }

        $query = $amd->AbrirGrupo($curso);

        if ($query != '') {
            $response = json_encode(array("success" => true, "mensaje" => "cambio realizado satisfactoriamente!"));
        } else {
            $response = json_encode(array("success" => false, "mensaje" => "No se pudo realizar el cambio"));
        }
        break;

        //funcion para la busqueda de la informacion del detalle del modulo programado cuando se activa la matricula
    case 'ValidarActivarMatricula':
        if (isset($_POST['Activarperiodo'])) {
            $periodo = $_POST['Activarperiodo'];
        }
        if (isset($_POST['Activarcurso'])) {
            $curso = $_POST['Activarcurso'];
        }

        $query = $amd->ValidarActivarMatricula($curso, $periodo);


        if ($query != '') {
            $idcarga = $query['id_carga'];
            $iddocente = $query['id_docente_cargafk'];
            $idmodulo = $query['id_modulo_cargafk'];
            $nombre_modulo = $query['nombre_modulo'];
            $encontrado = '1';
            $response = json_encode(array("success" => true, "carga" => $idcarga, "docente" => $iddocente, "modulo" => $idmodulo, "encontrado" => $encontrado, "nombre_modulo" => $nombre_modulo));
        } else {
            $response = json_encode(array("success" => false, "encontrado" => "0", "nombre_modulo" => ""));
        }
        break;





        //funcion para la busqueda de la informacion del detalle del modulo programado cuando se realizar el movimiento del estudiante 
    case 'ValidarMavimientoEstudiante':
        if (isset($_POST['Fnidperiodo'])) {
            $periodo = $_POST['Fnidperiodo'];
        }
        if (isset($_POST['Fncursobuscar'])) {
            $curso = $_POST['Fncursobuscar'];
        }

        $query = $amd->ValidarActivarMatricula($curso, $periodo);

        if ($query != '') {
            $idcarga = $query['id_carga'];
            $iddocente = $query['id_docente_cargafk'];
            $idmodulo = $query['id_modulo_cargafk'];
            $nombre_modulo = $query['nombre_modulo'];
            $encontrado = '1';
            $response = json_encode(array("success" => true, "carga" => $idcarga, "docente" => $iddocente, "modulo" => $idmodulo, "encontrado" => $encontrado, "nombre_modulo" => $nombre_modulo));
        } else {
            $response = json_encode(array("success" => false, "encontrado" => "0", "nombre_modulo" => ""));
        }
        break;

        //funcion para activar matricula en el curso


    case 'CargarTodosCursos':
        $resultado = $amd->CargarTodosCursos();
        $response = json_encode($resultado);
        break;

    case 'CargarTodosCursosAMD':
        $resultado = $amd->CargarTodosCursosAMD();
        $response = json_encode($resultado);
        break;


        //case para cargar los estudiantes matriculados por curso
    case 'CargarEstudiantesPorCurso':
        if (isset($_POST['txtselectcurso'])) {
            $Rcurso = $_POST['txtselectcurso'];
        }
        $est = $amd->CargarEstudiantesPorCurso($Rcurso);
        $lista = array();
        foreach ($est as $data) {
            array_push(
                $lista,
                array(
                    'id_estudiante_matricula_detallefk' => $data['id_estudiante_matricula_detallefk'],
                    'identificacion' => $data['identificacion'],
                    'apellido_estudiante' => $data['apellido_estudiante'],
                    'nombre_estudiante' => $data['nombre_estudiante'],
                    'email_estudiante' => $data['email_estudiante'],
                    'descripcion_convenio' => $data['descripcion_convenio'],
                    'periodo' => $data['periodo'],
                    'nombre_sede' => $data['nombre_sede'],
                    'nombre_horario' => $data['nombre_horario'],
                    'dia_horario' => $data['dia_horario'],
                    'id_cursofk' => $data['id_cursofk'],
                    'codigo_curso' => strtoupper($data['codigo_curso'])
                )
            );
        }
        if (count($lista) != 0) {
            $response = json_encode(array("success" => true, 'lista' => $lista));
        } else {
            $response = json_encode(array("success" => false, 'mensaje' => "No se encontraron estudiantes matriculados en el curso seleccionado"));
        }

        break;

        //case para cargar los estudiantes matriculados por curso
    case 'ConsultarEstudiantesPorCurso':
        if (isset($_POST['txtselectcurso'])) {
            $Rcurso = $_POST['txtselectcurso'];
        }
        $est = $amd->ConsultarEstudiantesPorCurso($Rcurso);
        $lista = array();
        foreach ($est as $data) {
            array_push(
                $lista,
                array(
                    'id_estudiante_matricula_detallefk' => $data['id_estudiante_matricula_detallefk'],
                    'identificacion' => $data['identificacion'],
                    'apellido_estudiante' => $data['apellido_estudiante'],
                    'nombre_estudiante' => $data['nombre_estudiante'],
                    'email_estudiante' => $data['email_estudiante'],
                    'descripcion_convenio' => $data['descripcion_convenio'],
                    'periodo' => $data['periodo'],
                    'nombre_sede' => $data['nombre_sede'],
                    'nombre_horario' => $data['nombre_horario'],
                    'dia_horario' => $data['dia_horario'],
                    'id_cursofk' => $data['id_cursofk'],
                    'modulo_adicional' => $data['modulo_adicional'],
                    'nombre_programa' => $data['nombre_programa'],
                    'codigo_curso' => strtoupper($data['codigo_curso'])
                )
            );
        }
        if (count($lista) != 0) {
            $response = json_encode(array("success" => true, 'lista' => $lista));
        } else {
            $response = json_encode(array("success" => false, 'mensaje' => "No se encontraron estudiantes matriculados en el curso seleccionado"));
        }

        break;

        //funcion para guardar el detalle de la carga academic
    case 'GuardarDetalleCarga':
        $buscar = $amd->BuscarIdCarga();
        $idcarga = $buscar['id_carga'];
        $filas = json_decode($_POST['Nocruzados'], true);
        foreach ($filas as $fila) {
            $idestudiante = $fila['id'];
            $modulo       = $fila['idmodulo'];
            $periodo      = $fila['periodo'];
            $curso        = $fila['idcurso'];
            $docente      = $fila['docente'];

            $query = $amd->GuardarDetalleCarga($idcarga, $idestudiante, $modulo, $periodo, $curso, $docente);
        }
        if ($query != '') {
            $response = json_encode(array("success" => true, "mensaje" => "Detalle carga guardardad"));
        } else {
            $response = json_encode(array("success" => false, "mensaje" => "No se pudo registrar la información. Intentelo de nuevo"));
        }
        break;


        //funcion para guardar el detalle de la carga academic
    case 'GuardarEstudianteCruzado':
        $valor = '2';
        $est = json_decode($_POST['cruzados'], true);
        foreach ($est as $fil) {
            $idestudiante = $fil['id'];
            $query = $amd->GuardarEstudianteCruzado($idestudiante, $valor);
        }
        if ($query != '') {
            $response = json_encode(array("success" => true, "mensaje" => "Cambios actualizados"));
        } else {
            $response = json_encode(array("success" => false, "mensaje" => "No se pudo registrar la información. Intentelo de nuevo"));
        }
        break;




        //funcion para la carga de modulos vistos por el estudiantes para el movimiento del estudiantes
    case 'CargarModulosVistosEstudianteMover':
        if (isset($_POST['Mestudiante'])) {
            $estudiante = $_POST['Mestudiante'];
        }
        $est = $amd->CargarModulosVistosEstudianteMover($estudiante);
        $lista = array();
        foreach ($est as $data) {
            array_push(
                $lista,
                array(
                    'id_modulo_cargafk' => $data['id_modulo_cargafk'],
                    'nombre_modulo' => $data['nombre_modulo'],
                    'periodo' => $data['periodo']
                )
            );
        }
        if (count($lista) != 0) {
            $response = json_encode(array("success" => true, 'lista' => $lista));
        } else {
            $response = json_encode(array("success" => false, 'mensaje' => "No se encontraron módulos vistos"));
        }
        break;

        //funcion para la carga de modulos vistos por estudiantes 
    case 'CargarRecordModulosEstudiante':
        if (isset($_POST['Restudiante'])) {
            $estudiante = $_POST['Restudiante'];
        }
        if (isset($_POST['Rprograma'])) {
            $curso = $_POST['Rprograma'];
        }
        $est = $amd->CargarModulosVistosEstudianteMover($estudiante, $curso);
        $lista = array();
        foreach ($est as $data) {
            array_push(
                $lista,
                array(
                    'id_modulo_cargafk' => $data['id_modulo_cargafk'],
                    'nombre_modulo' => $data['nombre_modulo'],
                    'periodo' => $data['periodo'],
                    'codigo_curso' => $data['codigo_curso'],
                )
            );
        }
        if (count($lista) != 0) {
            $response = json_encode(array("success" => true, 'lista' => $lista));
        } else {

            $response = json_encode(array("success" => false, 'mensaje' => "No se encontró record de módulos"));
        }
        break;

        //funcion para la carga de modulos programados por el estudiante cruzado
    case 'CargarRecordModulosEstudianteCruzados':
        if (isset($_POST['Fmidestudiante'])) {
            $estudiante = $_POST['Fmidestudiante'];
        }
        if (isset($_POST['Fmidprograma'])) {
            $programa = $_POST['Fmidprograma'];
        }
        $est = $amd->CargarModulosVistosEstudianteMover($estudiante);
        $lista = array();
        foreach ($est as $data) {
            array_push(
                $lista,
                array(
                    'id_modulo_cargafk' => $data['id_modulo_cargafk'],
                    'nombre_modulo' => $data['nombre_modulo'],
                    'periodo' => $data['periodo'],
                    'codigo_curso' => $data['codigo_curso'],
                )
            );
        }
        if (count($lista) != 0) {
            $response = json_encode(array("success" => true, 'lista' => $lista));
        } else {

            $response = json_encode(array("success" => false, 'mensaje' => "No se encontró record de módulos"));
        }
        break;


        //funcion para la carga de modulos de estudiantes nuevos
    case 'CargarRecordModulosEstudianteNuevos':
        if (isset($_POST['Fnidestudiante'])) {
            $estudiante = $_POST['Fnidestudiante'];
        }
        if (isset($_POST['Fnidprograma'])) {
            $programa = $_POST['Fnidprograma'];
        }
        $est = $amd->CargarRecordModulosEstudianteNuevos($estudiante, $programa);
        $lista = array();
        foreach ($est as $data) {
            array_push(
                $lista,
                array(
                    'id_modulo_cargafk' => $data['id_modulo_cargafk'],
                    'nombre_modulo' => $data['nombre_modulo'],
                    'periodo' => $data['periodo'],
                    'codigo_curso' => $data['codigo_curso'],
                )
            );
        }
        if (count($lista) != 0) {
            $response = json_encode(array("success" => true, 'lista' => $lista));
        } else {

            $response = json_encode(array("success" => false, 'mensaje' => "No se encontró record de módulos"));
        }
        break;

        //funcion para la carga de estudiantes NO cruzados
    case 'CargarEstudiantesNOcruzados':
        if (isset($_POST['idcurso'])) {
            $Rcurso = $_POST['idcurso'];
        }
        if (isset($_POST['idmodulo'])) {
            $Rmodulo = $_POST['idmodulo'];
        }
        $est = $amd->CargarEstudiantesRelacionados($Rcurso);
        $est2 = $amd->BuscarEstudiantesCruzados($Rmodulo);
        $lista = array();
        $listacruzado = array();
        foreach ($est2 as $data2) {

            foreach ($est as $data) {
                if ($data['id_estudiante_matricula_detallefk'] === $data2['id_detalle_carga_estfk']) {
                    array_push(
                        $listacruzado,
                        array(
                            'id_detalle_carga_estfk' => $data2['id_detalle_carga_estfk'],
                            'nombre_estudiante' => $data['nombre_estudiante'],
                            'apellido_estudiante' => $data['apellido_estudiante'],
                            'id_programa_inscripcionfk' => $data['id_programa_inscripcionfk'],
                            'codigo_curso' => $data['codigo_curso']
                        )
                    );
                } else {
                    array_push(
                        $lista,
                        array(
                            'id_estudiante_matricula_detallefk' => $data['id_estudiante_matricula_detallefk'],
                            'nombre_estudiante' => $data['nombre_estudiante'],
                            'apellido_estudiante' => $data['apellido_estudiante'],
                            'id_programa_inscripcionfk' => $data['id_programa_inscripcionfk'],
                            'codigo_curso' => $data['codigo_curso']
                        )
                    );
                }
            }
        }
        if (count($lista) != 0) {
            $response = json_encode(array("success" => true, 'lista' => $lista));
        } else {
            $response = json_encode(array("success" => false, 'mensaje' => "No se encontraron módulos vistos"));
        }

        if (count($listacruzado) != 0) {
            $response = json_encode(array("success" => true, 'listacruzado' => $listacruzado));
        } else {
            $response = json_encode(array("success" => false, 'mensaje' => "No se encontraron módulos cruzados"));
        }
        break;



        //lista de estudiantes sin carga por perioso
    case 'ListaDocenteSinCarga':
        if (isset($_POST['txtselectperiodocarga'])) {
            $periodo = $_POST['txtselectperiodocarga'];
        }
        $est = $amd->ListaDocenteSinCarga($periodo);
        $lista = array();
        foreach ($est as $data) {
            array_push(
                $lista,
                array(
                    'id_docente' => $data['id_docente'],
                    'cedula_docente' => $data['cedula_docente'],
                    'nombre_docente' => $data['nombre_docente'],
                    'apellido_docente' => $data['apellido_docente'],
                    'email_docente' => $data['email_docente'],
                    'telefono_docente' => $data['telefono_docente'],
                    'estado_docente' => $data['estado_docente']
                )
            );
        }
        if (count($lista) != 0) {
            $response = json_encode(array("success" => true, 'lista' => $lista));
        } else {
            $response = json_encode(array("success" => false, 'mensaje' => "No se encontraron docentes sin carga"));
        }
        break;

        // //funcion para listar los estudiantes cruzados de los cursos
        // case 'ListarEstudiantesCruzados':
        //    $est=$amd->ListarEstudiantesCruzados();     
        //     $lista = array();
        //          foreach($est as $data){
        //          array_push($lista,
        //                array('id_estudiante_matricula_detallefk'=>$data['id_estudiante_matricula_detallefk'],
        //                       'identificacion'=>$data['identificacion'],
        //                      'apellido_estudiante'=> $data['apellido_estudiante'],
        //                       'nombre_estudiante'=>$data['nombre_estudiante'],
        //                       'descripcion_convenio'=>$data['descripcion_convenio'],
        //                       'nombre_sede'=>$data['nombre_sede'],
        //                       'nombre_horario'=>$data['nombre_horario'],
        //                       'dia_horario'=>$data['dia_horario'],
        //                       'nombre_programa'=>$data['nombre_programa'],
        //                       'id_cursofk'=>$data['id_cursofk'],
        //                   //    'id_curso_cambiofk'=>$data['id_curso_cambiofk'],
        //                       'id_sede_inscripcionfk'=>$data['id_sede_inscripcionfk'],
        //                       'id_programa_inscripcionfk'=>$data['id_programa_inscripcionfk'],
        //                       'id_horario_inscripcionfk'=>$data['id_horario_inscripcionfk'],
        //                       'id_periodo_inscripcionfk'=>$data['id_periodo_inscripcionfk'],
        //                       'periodo'=>$data['periodo'],
        //                       'periodo_cruce'=>$data['periodo_cruce'],
        //                       'codigo_curso'=>strtoupper($data['codigo_curso'])));
        //          }
        //         if(count($lista) != 0){
        //            $response = json_encode(array("success"=>true, 'lista'=>$lista));

        //          }else{
        //             $response = json_encode(array("success"=>false, 'mensaje'=>"No se encontraron estudiantes con mòdulos cruzados"));
        //          }
        // break;

    case 'HallarNovedadesCurso':
        if (isset($_POST['curso'])) {
            $curso = $_POST['curso'];
        }
        if (isset($_POST['curso'])) {
            $cursobase = $_POST['curso'];
        }
        $novedades = $amd->HallarNovedadesCurso($curso, $cursobase);
        $info = $novedades['cantidad'];
        if ($info > 0) {
            $response = json_encode(array("success" => true, "mensaje" => "¡Tenga en cuenta que cuando existen estudiantes en el curso de otros programas deberá asignar un módulo en común o cambiarlos a otro grupo de su programa académico para la continuidad del plan de estudio, puede identificar los estudiantes de otros programas en la ficha estudiantes del curso¡"));
        } else {
            $response = json_encode(array("success" => false, "mensaje" => "¡Tenga en cuenta que cuando existen estudiantes en el curso de otros programas deberá asignar un módulo en común o cambiarlos a otro grupo de su programa académico para la continuidad del plan de estudio, puede identificar los estudiantes de otros programas en la ficha estudiantes del curso¡ "));
        }
        break;

        //funcion para hallar los estudiantes de otros programas
    case 'HallarEstudiantesOtrosPrograma':
        if (isset($_POST['curso'])) {
            $curso = $_POST['curso'];
        }

        $est = $amd->HallarEstudiantesOtrosPrograma($curso);
        $lista = array();
        foreach ($est as $data) {
            array_push(
                $lista,
                array(
                    'id_cursofk' => $data['id_cursofk'],
                    'id_programa_inscripcionfk' => $data['id_programa_inscripcionfk'],
                    'nombre_programa' => $data['nombre_programa']
                )
            );
        }
        if (count($lista) != 0) {
            $response = json_encode(array("success" => true, 'lista' => $lista));
        } else {
            $response = json_encode(array("success" => false, 'mensaje' => "!Sin resultado¡"));
        }
        break;

    case 'VerPensumOtroPrograma':
        if (isset($_GET['programa'])) {
            $programa = $_GET['programa'];
        }

        $otrop = $amd->PensumOtrosProgramas($programa);
        $lista = array();

        foreach ($otrop as $data) {
            array_push(
                $lista,
                array(
                    'id_pensum_modulofk' => $data['id_pensum_modulofk'],
                    'nombre_modulo' => $data['nombre_modulo']
                )
            );
        }
        if (count($lista) != 0) {
            $response = json_encode(array("success" => true, 'lista' => $lista));
        } else {
            $response = json_encode(array("success" => false, 'mensaje' => "!Sin resultado¡"));
        }


        break;





    case 'ValidarModuloComun':
        if (isset($_GET['Omodulo'])) {
            $modulo = $_GET['Omodulo'];
        }
        if (isset($_GET['Oprograma'])) {
            $programa = $_GET['Oprograma'];
        }

        $query = $amd->ValidarModuloComun($modulo, $programa);

        if ($query != '') {
            $response = json_encode(array("success" => true, 'mensaje' => $query));
        } else {
            $response = json_encode(array("success" => false, "mensaje" => $query));
        }


        break;


        //funcion para retirar a estudiante del curso y pasarlo a lista de estudiantes cruzados
    case 'RetirarEstudianteCurso':

        if (isset($_POST['idretirar'])) {
            $estudiante = $_POST['idretirar'];
        }
        if (isset($_POST['periodocruce'])) {
            $periodo = $_POST['periodocruce'];
        }
        $query = $amd->RetirarEstudianteCurso($estudiante, $periodo);
        if ($query != '') {
            $response = json_encode(array("success" => true, "mensaje" => "¡Estudiante retirado del curso exitozamente!"));
        } else {
            $response = json_encode(array("success" => false, "mensaje" => "No se pudo realizar el proces, Intentelo de nuevo"));
        }
        break;

        //funcion para retirar a estudiante del curso y pasarlo a lista de estudiantes cruzados
    case 'DesactivarMatriculaEstudiante':
        if (isset($_POST['Deestudiante'])) {
            $estudiante = $_POST['Deestudiante'];
        }
        if (isset($_POST['Descurso'])) {
            $curso = $_POST['Descurso'];
        }
        $query = $amd->DesactivarMatriculaEstudiante($estudiante, $curso);
        if ($query != '') {
            $response = json_encode(array("success" => true, "mensaje" => "¡Matricula desactivada!"));
        } else {
            $response = json_encode(array("success" => false, "mensaje" => "No se pudo realizar el proces, Intentelo de nuevo"));
        }
        break;

        //funcion para hallar el periodo cruzado del estudiante retirado del curso
    case 'HallarPeriodoCruzado':
        if (isset($_GET['cursos'])) {
            $curso = $_GET['cursos'];
        }
        $resultado = $amd->HallarPeriodoCruzado($curso);

        if (!is_null($resultado['periodo'])) {
            $response = json_encode(array("success" => true, "periodo" => $resultado));
        } else {
            $response = json_encode(array("success" => false, "periodo" => '0'));
        }
        break;








        //case para listar el lan de estudio en la carga academica
    case 'CargarPensumCursoMover':
        if (isset($_POST['Fmsedecurso'])) {
            $Rsede = $_POST['Fmsedecurso'];
        }
        if (isset($_POST['Fmprogramacurso'])) {
            $Rprograma = $_POST['Fmprogramacurso'];
        }

        $modulos = $amd->CargarPensum($Rsede, $Rprograma);
        $pensum = array();
        foreach ($modulos as $data) {
            array_push(
                $pensum,
                array(
                    'id_pensum_modulofk' => $data['id_pensum_modulofk'],
                    'nombre_modulo' => $data['nombre_modulo'],
                    'tipo_modulo' => $data['tipo_modulo'],
                    'nombre_version' => $data['nombre_version'],
                    'int_horas_pensum' => $data['int_horas_pensum'],
                    'id_modulo' => $data['cod']
                )
            );
        }
        if (count($pensum) != 0) {
            $response = json_encode(array("success" => true, 'pensum' => $pensum));
        } else {
            $response = json_encode(array("success" => false, 'mensaje' => "No se encontraron módulos para el programa seleccionado"));
        }
        break;
        //fin case

        ///funcion para la busqueda de modulo programado 





        // case para validar el modulo programado al mover el estudiante nuevo
    case 'ValidarModuloValidoMoverEstudiante':
        if (isset($_POST['Fnidsede'])) {
            $idsede = $_POST['Fnidsede'];
        }
        if (isset($_POST['Fnidprograma'])) {
            $idprograma = $_POST['Fnidprograma'];
        }
        if (isset($_POST['Fnidmodulo'])) {
            $idmodulo = $_POST['Fnidmodulo'];
        }

        $validar = $amd->ValidarModuloValidoMoverEstudiante($idmodulo, $idsede, $idprograma);
        if ($validar != '') {
            $response = json_encode(array("success" => true, "mensaje" => "Módulo en común es valido", "sede" => $idsede, "programa" => $idprograma, "Modulo" => $idmodulo));
        } else {
            $response = json_encode(array("success" => false, "mensaje" => "No es posible mover el estudiante de curso, el módulo programado en el curso destino no es común para su plan de destudio, seleccione un curso diferente"));
        }
        break;



        //funcion para guardar el movimiento del estudiante nuevo a otro curso validado
    case 'GuardarMoverEstudianteNuevo':
        if (isset($_POST['Fnestudiantemover'])) {
            $estudiante = $_POST['Fnestudiantemover'];
        }
        if (isset($_POST['Fncursomover'])) {
            $curso = $_POST['Fncursomover'];
        }
        if (isset($_POST['Fnprogramamover'])) {
            $programa = $_POST['Fnprogramamover'];
        }

        if (isset($_POST['Fnidperiodo'])) {
            $idperiodo = $_POST['Fnidperiodo'];
        }
        if (isset($_POST['Fnidcarga'])) {
            $idcarga = $_POST['Fnidcarga'];
        }
        if (isset($_POST['Fnidsede'])) {
            $idsede = $_POST['Fnidsede'];
        }
        if (isset($_POST['Fnidprograma'])) {
            $idprograma = $_POST['Fnidprograma'];
        }

        if (isset($_POST['Fnidmodulo'])) {
            $idmodulo = $_POST['Fnidmodulo'];
        }
        if (isset($_POST['Fniddocente'])) {
            $iddocente = $_POST['Fniddocente'];
        }
        if (isset($_POST['Fnencontrado'])) {
            $Fnencontrado = $_POST['Fnencontrado'];
        }

        if ($Fnencontrado == 0) {
            $query = $amd->GuardarMoverEstudianteNuevo($estudiante, $curso, $programa);
            if ($query != '') {
                $response = json_encode(array("success" => true, "mensaje" => "¡Cambios actualizados exitosamente!"));
                $query = $amd->AbrirGrupo($curso);
            } else {
                $response = json_encode(array("success" => false, "mensaje" => "No se pudo registrar la información. Intentelo de nuevo"));
            }
        } else {
            $query = $amd->GuardarMoverEstudianteNuevo($estudiante, $curso, $programa);
            if ($query != '') {
                $res = $amd->GuardarEstudianteDetalleCarga($idcarga, $estudiante, $idmodulo, $idperiodo, $curso, $iddocente);
                if ($res != '') {
                    $response = json_encode(array("success" => true, "mensaje" => "¡Cambios actualizados exitosamente!"));
                } else {
                    $response = json_encode(array("success" => false, "mensaje" => ""));
                }
                $response = json_encode(array("success" => true, "mensaje" => "¡Cambios actualizados exitosamente!"));
            } else {
                $response = json_encode(array("success" => false, "mensaje" => "No se pudo registrar la información. Intentelo de nuevo"));
            }
        }

        //validar si el modulo programado al mover el estudiante



        break;

        //funcion para la carga de estudiantes para mover
    case 'BuscarPoblacionEstudiantes':

        if (isset($_POST['valor'])) {
            $valor = strtoupper($_POST['valor']);
        }
        $query = $amd->BuscarPoblacionEstudiantes($valor);

        if ($valor != '') {
            $response = json_encode(array('success' => true, 'tabla' => $query, 'mensaje' => 'si hay'));
        } else {
            $response = json_encode(array('success' => false, 'tabla' => $query, 'mensaje' => 'no hay'));
        }
        break;

        //funcion para el envio de email para el modulo programado

    case 'EnviarEmailModuloProgramado':

        if (isset($_GET['periodos'])) {
            $periodo = $_GET['periodos'];
        }
        if (isset($_GET['cursos'])) {
            $curso = $_GET['cursos'];
        }
        if (isset($_GET['estudiantes'])) {
            $estudiante = $_GET['estudiantes'];
        }

        $res = $amd->EnviarEmailModuloProgramado($periodo, $curso, $estudiante);

        if ($res != '') {
            $json = json_encode(array("success" => true, "Correo enviado satisfactoriamente" => $res));

            $nombre = $res['nombre_estudiante'];
            $apellido = $res['apellido_estudiante'];
            $curso = $res['codigo_curso'];
            $nomperiodo = $res['periodo'];
            $email = $res['email_estudiante'];
            $modulo = $res['nombre_modulo'];
            $programa = $res['nombre_programa'];
            $horario = $res['nombre_horario'];
            $dia = $res['dia_horario'];
            $sede = $res['nombre_sede'];
            $nombre_docente = $res['nombre_docente'];
            $apellido_docente = $res['apellido_docente'];
            $link = $res['link_whatsaap_curso'];
            $fecha = $res['fecha_detalle_carga'];


            $html = "<!DOCTYPE html>";
            $html .= "<html>";
            $html .= "<head>";
            $html .= "<body>";
            $html .= '<img src="https://scv.edu.co/portal/wp-content/uploads/2020/11/logo-hotizontal.png"/>';
            $html .= 'Hola:' . ' ' . '<b>' . $nombre . ' ' . $apellido . '</b><br>';
            $html .= 'La siguiente información corresponde a la carga académica del périodo' . ' ' . $nomperiodo . '<br>';
            $html .= 'Cada mes recibirás notificación en tu email del módulo programado<br>';
            $html .= '<hr>';
            $html .= '<ul>';
            $html .= '<li>Código curso:' . ' ' . $curso;
            $html .= '<li>Périodo académico:' . ' ' . $nomperiodo;
            $html .= '<li>Módulo programado:' . ' ' . $modulo;
            $html .= '<li>Programa académico:' . ' ' . $programa;
            $html .= '<li>Horario:' . ' ' . $horario . '  ' . $dia;
            $html .= '<li>Sede de atención:' . ' ' . $sede;
            $html .= '<li>Docente programado:' . ' ' . $nombre_docente . ' ' . $apellido_docente;
            $html .= '<li>Link grupo whatsaap:' . ' ' . $link;
            $html .= '<li>Fecha asignación:' . ' ' . $fecha;
            $html .= '</ul>';
            $html .= 'Use el link del grupo de whatsaap para estar en contacto con el docente programado<br>';
            $html .= '<hr>';
            $html .= 'Conocozca más de nuestra institución visitando nuestra págna web https://www.scv.edu.co<br>';
            $html .= '</body>';
            $html .= '</html>';
            $mail->MsgHTML($html);
            $mail->SetFrom('info@scv.edu.co', utf8_decode('System Center ¡Módulo adicional programado!'));
            $mail->Subject = utf8_decode("Nuevo módulo programado SYSTEM CENTER");
            $mail->AddAddress($email);
            $mail->addCC('coordgeneral1@scv.edu.co');
            $mail->IsHTML(true);
            $mail->smtpConnect(array("ssl" => array(
                "verify_peer" => false,
                "verify_peer_name" => false,
                "allow_self_signed" => true
            )));
            if ($mail->Send()) {
                $json = json_encode(array("success" => true, "Correo enviado satisfactoriamente" . $email));
            } else {
                $json = json_encode(array("success" => false, "mensaje" => $email->ErrorInfo));
            }
        } else {
            $json = json_encode(array("success" => false, "mensaje" => "No encontrado para envio de email"));
        }


        break;

        //caso para los cursos sin carga academica

        //funcion para la carga acdemica de docentes
    case 'CursoSinCargarAcademica':
        if (isset($_POST['txtselectperiodocarga'])) {
            $periodo = $_POST['txtselectperiodocarga'];
        }

        $resultado = $amd->CursoSinCargarAcademica($periodo);
        $lista = array();
        foreach ($resultado as $data) {
            array_push(
                $lista,
                array(
                    'codigo_curso' => $data['codigo_curso'],
                    'cantidad' => $data['cantidad'],
                    'nombre_sede' => $data['nombre_sede'],
                    'nombre_horario' => $data['nombre_horario'],
                    'dia_horario' => $data['dia_horario'],
                    'nombre_programa' => $data['nombre_programa']
                )
            );
        }
        if (count($lista) != 0) {
            $response = json_encode(array("success" => true, 'lista' => $lista));
        } else {
            $response = json_encode(array("success" => false, 'mensaje' => "No se encontraron cursos sin cargas academicas"));
        }
        break;
    default:
        $response = json_encode(array("success" => false, 'mensaje' => "Metodo $case no encontrado"));
        break;
}
echo $response;
