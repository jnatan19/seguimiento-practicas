<?php
// iniciar session
session_start();

// zona horaria 
date_default_timezone_set("America/Bogota");

// cabeceras 
header('content-type: application/json; charset=utf-8');

// llamado de documentos externos
require('../Models/GestionListado.php');
require('../Models/Cargadocente.php');

// instancia modelo
$instancia =  new GestionListado();
$instanciaCargaDocente = new Cargadocente();

// variables GET
if (isset($_GET['case'])) {
    $case = $_GET['case'];
}
if (isset($_GET['periodo'])) {
    $periodo = $_GET['periodo'];
}
if (isset($_GET['programa'])) {
    $programa = $_GET['programa'];
}
if (isset($_GET['curso'])) {
    $curso = $_GET['curso'];
}
if (isset($_GET['colegio'])) {
    $colegio = $_GET['colegio'];
}

// variables POST
if (isset($_POST['case'])) {
    $case = $_POST['case'];
}
if (isset($_POST['periodo'])) {
    $periodo = $_POST['periodo'];
}
if (isset($_POST['programa'])) {
    $programa = $_POST['programa'];
}
if (isset($_POST['curso'])) {
    $curso = $_POST['curso'];
}
if (isset($_POST['colegio'])) {
    $colegio = $_POST['colegio'];
}
if (isset($_POST['id_seguimiento'])) {
    $id_seguimiento = $_POST['id_seguimiento'];
}
if (isset($_POST['comentario'])) {
    $comentario = $_POST['comentario'];
}
if (isset($_POST['celular'])) {
    $celular = $_POST['celular'];
}
if (isset($_POST['id_inscripcion'])) {
    $id_inscripcion = $_POST['id_inscripcion'];
}


// variables tipo array de arrays
$table = array(
    'data' => array()
);

// gestor de enlaces o acciones
switch ($case) {
    case 'listarPeriodosPorPrograma':
        $listar = $instancia->listarPeriodosPorPrograma($programa);
        $json = json_encode($listar);
        break;
    case 'listarNotasPorPrograma':
        $resultado = $instancia->listarNotasPorPrograma($periodo, $programa);
        $listado = array();
        foreach ($resultado as $data) {
            $consulta = $instancia->CargarModulosNotas($data['id_nota_cursofk']);
            array_push(
                $listado,
                array(
                    'idmatricula' => $data['id_nota_matriculacursofk'],
                    'identificacion' => $data['identificacion'],
                    'apellido_estudiante' => $data['apellido_estudiante'],
                    'apellido_dos_estudiante' => $data['apellido_dos_estudiante'],
                    'nombre_estudiante' => $data['nombre_estudiante'],
                    'nombre_dos_estudiante' => $data['nombre_dos_estudiante'],
                    'descripcion_convenio' => $data['descripcion_convenio'],
                    'codigo_convenio' => $data['codigo_convenio'],
                    'conocimiento' => $data['conocimiento'],
                    'desempeno' => $data['desempeno'],
                    'producto' => $data['producto'],
                    'definitiva' => $data['definitiva'],
                    'modulo' => $consulta['nombre']
                )
            );
        }
        if (count($listado) > 0) {
            $json = json_encode(array("success" => true, 'listado' => $listado));
        } else {
            $json = json_encode(array("success" => false, 'mensaje' => "No se encontró carga académica"));
        }
        break;
    case 'CargarDocentes':
        $lista = $instancia->CargarDocentes();
        $json = json_encode($lista);
        break;
    case 'guardarCelular':
        $guardar = $instancia->guardarCelular($id_inscripcion, $celular);
        if ($guardar) {
            $json = json_encode(array('success' => true, 'mensaje' => "Teléfono guardado"));
        } else {
            $json = json_encode(array('success' => false, 'mensaje' => "Teléfono no guardado"));
        }
        break;
    case 'CargarTodosCursosAMD':
        $resultado = $instancia->CargarTodosCursosAMD();
        $json = json_encode($resultado);
        break;
    case 'CargarTodosPeriodosCursosAMD':
        $resultado = $instancia->CargarTodosPeriodosCursosAMD($curso); //nombre del curso
        $json = json_encode($resultado);
        break;
    case 'guardarSeguimiento':
        $insertecomentario = $instancia->guardarSeguimiento($id_seguimiento, $comentario);
        if ($insertecomentario) {
            $json = json_encode(array('success' => true, 'mensaje' => "Seguimiento guardado"));
        } else {
            $json = json_encode(array('success' => false, 'mensaje' => "Seguimiento no guardado"));
        }
        break;

    case 'verificar_nuevos_para_la_fecha':
        $consulta_curso = $instancia->informacionPeriodoPorIdCurso($curso);

        $periodo = $consulta_curso['id_periodo'];
        $docente = $consulta_curso['id_docente'];
        $modulo = $consulta_curso['id_modulo'];
        $dia_horario = $consulta_curso['dia_horario'];
        $fechainicio = $consulta_curso['fecha_inicio'];
        $fechafin = $consulta_curso['fecha_fin'];
        $cantidad_dias = 0;
        $arrayDiasAgregar = array();
        $fecha_inicial = new DateTime($fechainicio);
        $fecha_final = new DateTime($fechafin);
        // Necesitamos modificar la fecha final en 1 día para que aparezca en el bucle
        $fecha_final = $fecha_final->modify('+1 day');
        $dias = array('LU', 'MA', 'MI', 'JU', 'VI', 'SAB', 'DOM');
        $intervalo = DateInterval::createFromDateString('1 day');
        $secuencia = new DatePeriod($fecha_inicial, $intervalo, $fecha_final);

        foreach ($secuencia as $dt) {
            if ($dias[(date('N', strtotime($dt->format("Y-m-d")))) - 1] == $dia_horario) {
                $fecha = $dt->format("Y-m-d");
                $resultado = $instancia->verificarAsistencia($periodo, $curso, $docente, $modulo, $fecha);
                if (count($resultado) > 0) {
                    foreach ($resultado as $data) {
                        $nombre_completo_estudiante = $data['nombre_estudiante'] . ' ' . $data['nombre_dos_estudiante'] . ' ' . $data['apellido_estudiante'] . ' ' . $data['apellido_dos_estudiante'];
                        $nombre_completo_docente = $data['nombre_docente'] . ' ' . $data['apellido_docente'];
                        $agregar = $instancia->agregarRegistroAsistencia(
                            $fecha,
                            $data['id_curso'],
                            $data['id_periodo'],
                            $data['id_docente'],
                            $data['id_modulo'],
                            $data['id_inscripcion'],
                            $nombre_completo_estudiante,
                            $data['codigo_curso'],
                            $data['periodo'],
                            $nombre_completo_docente,
                            $data['nombre_modulo'],
                            $data['id_programa'],
                            $data['nombre_programa']
                        );
                        if (!$agregar) {
                            $json = json_encode(array("success" => false, 'mensaje' => "Error al guardar"));
                        }
                    }
                    $json = json_encode(array("success" => true, 'cantidad nuevos' => count($resultado)));
                } else {
                    $json = json_encode(array("success" => true, 'OK' => 'Todos estan'));
                }
            }
        }
        break;
    case 'listarPorCursoGeneral':
        $consulta = $instancia->listarPorCursoGeneral($curso);
        $cabecera_tabla_vista = '';
        $cuerpo_tabla_vista = '';

        $cabecera_tabla_oculta = '';
        $cuerpo_tabla_oculta = '';

        $traer_inicio_fin_periodo = $instancia->informacionPeriodoPorIdCurso($curso);
        $dia_horario = $traer_inicio_fin_periodo['dia_horario'];
        $fechainicio = $traer_inicio_fin_periodo['fecha_inicio'];
        $fechafin = $traer_inicio_fin_periodo['fecha_fin'];
        $docente = $traer_inicio_fin_periodo['docente'];

        $sede = $traer_inicio_fin_periodo['nombre_sede'];
        $horario = $traer_inicio_fin_periodo['nombre_horario'];
        $cantidad_dias = 0;
        $arrayDiasAgregar = array();
        $fecha_inicial = new DateTime($fechainicio);
        $fecha_final = new DateTime($fechafin);
        // Necesitamos modificar la fecha final en 1 día para que aparezca en el bucle
        $fecha_final = $fecha_final->modify('+1 day');
        $dias = array('LU', 'MA', 'MI', 'JU', 'VI', 'SAB', 'DOM');
        $intervalo = DateInterval::createFromDateString('1 day');
        $secuencia = new DatePeriod($fecha_inicial, $intervalo, $fecha_final);

        $cabecera_tabla_vista .= '
        <tr>
        <th colspan="100%">
        <div style="display: flex; justify-content: space-between;">
        <span>DOCENTE: ' . $docente . '</span><span>' . $sede . ' (' . $horario . ' - ' . $dia_horario . ')</span>
        </div>
        </tr>
        <tr>
        <th class="text-center">#</th>
        <th style="width:85px">CELULAR</th>
        <th>P. APELLIDO</th>
        <th>S. APELLIDO</th>
        <th>P. NOMBRE</th>
        <th>S. NOMBRE</th>
        <th>COLEGIO</th>';
        $cabecera_tabla_oculta .= '
        <tr>
        <th class="text-center">#</th>
        <th>CELULAR</th>
        <th>P. APELLIDO</th>
        <th>S. APELLIDO</th>
        <th>P. NOMBRE</th>
        <th>S. NOMBRE</th>
        <th>COLEGIO</th>
        ';
        foreach ($secuencia as $dt) {
            if ($dias[(date('N', strtotime($dt->format("Y-m-d")))) - 1] == $dia_horario) {
                $cabecera_tabla_vista .= '
                <th class="text-center">';
                $cabecera_tabla_vista .= $dt->format("d_m_Y");
                $cabecera_tabla_vista .= '</th>
                ';
                $cabecera_tabla_oculta .= '
                <th colspan="3"class="text-center">';
                $cabecera_tabla_oculta .= $dt->format("d_m_Y");
                $cabecera_tabla_oculta .= '</th>
                ';
                $cantidad_dias++;
                array_push(
                    $arrayDiasAgregar,
                    array(
                        'dia' => $dt->format("Y-m-d")
                    )
                );
            }
        }

        $cabecera_tabla_vista .= '</tr>';
        $cabecera_tabla_oculta .= '</tr>';

        $indice = 1;
        if (count($consulta) > 0) {
            $listado = array();
            $indicador = 1;
            foreach ($consulta as $key => $row) {
                $estudiante_id = '';
                $estudiante_id = $row['id_inscripcion'];
                $id_periodo = '';
                $id_periodo = $row['id_periodo'];
                $cuerpo_tabla_vista .= '
                <tr>';
                $cuerpo_tabla_vista .= '
                <td class="text-center">';
                $cuerpo_tabla_vista .= $indice;
                $cuerpo_tabla_vista .= '</td>';
                $cuerpo_tabla_vista .= '<td type="text" style="width:85px"><input style="width:80px" onchange="guardarCelular(this,' . $row['id_inscripcion'] . ')" maxlength="15" class="" value="' . $row["celular_estudiante"] . '">'; // como estas aqui en la vista aqui mismo tiene que editar
                $cuerpo_tabla_vista .= '</td>';
                $cuerpo_tabla_vista .= '<td>';
                $cuerpo_tabla_vista .= $row["apellido_uno"];
                $cuerpo_tabla_vista .= '</td>';
                $cuerpo_tabla_vista .= '<td>';
                $cuerpo_tabla_vista .= $row["apellido_dos"];
                $cuerpo_tabla_vista .= '</td>';
                $cuerpo_tabla_vista .= '
                <td>';
                $cuerpo_tabla_vista .= $row["nombre_uno"];
                $cuerpo_tabla_vista .= '</td>';
                $cuerpo_tabla_vista .= '
                <td>';
                $cuerpo_tabla_vista .= $row["nombre_dos"];
                $cuerpo_tabla_vista .= '</td>';
                $cuerpo_tabla_vista .= '
                <td>';
                $cuerpo_tabla_vista .= $row["nombre_institucion"];
                $cuerpo_tabla_vista .= '</td>';

                $cuerpo_tabla_oculta .= '
                <tr>';
                $cuerpo_tabla_oculta .= '
                <td class="text-center">';
                $cuerpo_tabla_oculta .= $indice;
                $cuerpo_tabla_oculta .= '</td>';
                $cuerpo_tabla_oculta .= '<td>';
                $cuerpo_tabla_oculta .= $row["celular_estudiante"];
                $cuerpo_tabla_oculta .= '</td>';
                $cuerpo_tabla_oculta .= '<td>';
                $cuerpo_tabla_oculta .= $row["apellido_uno"];
                $cuerpo_tabla_oculta .= '</td>';
                $cuerpo_tabla_oculta .= '
                <td>';
                $cuerpo_tabla_oculta .= $row["apellido_dos"];
                $cuerpo_tabla_oculta .= '</td>';
                $cuerpo_tabla_oculta .= '
                <td>';
                $cuerpo_tabla_oculta .= $row["nombre_uno"];
                $cuerpo_tabla_oculta .= '</td>';
                $cuerpo_tabla_oculta .= '
                <td>';
                $cuerpo_tabla_oculta .= $row["nombre_dos"];
                $cuerpo_tabla_oculta .= '</td>';
                $cuerpo_tabla_oculta .= '
                <td>';
                $cuerpo_tabla_oculta .= $row["nombre_institucion"];
                $cuerpo_tabla_oculta .= '</td>';
                $indice++;
                foreach ($arrayDiasAgregar as $key => $value) {

                    $row_asistencias_estudiante = $instancia->encontrarAsistenciaEstudiante($estudiante_id, $value['dia']);
                    $clase_asistencia = 'times';
                    $title_asistencia = 'NO ASISTIÓ';
                    if ($row_asistencias_estudiante != '') {
                        $id_asistencia = '';
                        $id_asistencia = $row_asistencias_estudiante['id_asistencia_modulo'];
                        $concepto_asistencia = '';
                        $marcador_seguimiento = "";
                        $concepto_asistencia = $row_asistencias_estudiante['concepto_asistencia'];
                        if ($row_asistencias_estudiante['concepto_asistencia'] == 1) {
                            $clase_asistencia = 'check';
                            $title_asistencia = 'ASISTIÓ';
                        } else {
                            $clase_asistencia = 'times';
                            $title_asistencia = 'NO ASISTIÓ';
                        }

                        if ($row_asistencias_estudiante['comentarios_asistencia'] != "Ningún comentario") {
                            $clase_comentario = '';
                        } else {
                            $clase_comentario = '-o';
                        }

                        if ($row_asistencias_estudiante['seguimiento'] != '') {
                            $marcador_seguimiento = 'marcar_seguimiento';
                        }
                        $cuerpo_tabla_vista .= '
                        <td>'; //apertura td
                        $cuerpo_tabla_vista .= '
                        <div class="cuadroasistencia">'; //apertura 1
                        $cuerpo_tabla_vista .= '
                        <div class="cuadroicono" id="">'; //apertura 2
                        $cuerpo_tabla_vista .= '
                        <div>'; //apertura 3
                        $cuerpo_tabla_vista .= '
                        <div class="fa fa-' . $clase_asistencia . ' elementos-check" title="' . $title_asistencia . '" onclick="realizarAsistencia(' . $id_asistencia . ',' . $concepto_asistencia . ',this,espera_check_' . $indicador . ',\'curso_general\')"></div>'; //apertura y cierre
                        $cuerpo_tabla_vista .= '
                        <div class="fa fa-spinner fa-pulse" id="espera_check_' . $indicador . '" style="display: none;"></div>'; //apertura y cierre
                        $cuerpo_tabla_vista .= '</div>'; //cierre 3
                        $cuerpo_tabla_vista .= '
                        <div>'; //apertura 4
                        $cuerpo_tabla_vista .= '
                        <div title="VER COMENTARIOS" class="fa fa-comment' . $clase_comentario . ' elementos-check" onclick="modal_comentarios_docente(' . $id_asistencia . ',\'' . $row_asistencias_estudiante['comentarios_asistencia'] . '\')"></div>'; //apertura y cierre
                        $cuerpo_tabla_vista .= '</div>'; //cierre 4
                        $cuerpo_tabla_vista .= '
                        <div>'; //apertura 5
                        $cuerpo_tabla_vista .= '
                        <div title="SEGUIMIENTO" class="fa fa-bookmark-o elementos-check ' . $marcador_seguimiento . '" id="seguimiento' . $id_asistencia . '" onclick="modal_seguimiento(' . $id_asistencia . ',\'' . $row_asistencias_estudiante['seguimiento'] . '\',this)"></div>'; //apertura y cierre
                        $cuerpo_tabla_vista .= '</div>'; //cierre 5
                        $cuerpo_tabla_vista .= '</div>'; //cierre 2
                        $cuerpo_tabla_vista .= '</div>'; //cierre 1
                        $cuerpo_tabla_vista .= '</td>'; //cierre td

                        $cuerpo_tabla_oculta .= '
                        <td>';
                        $cuerpo_tabla_oculta .= $title_asistencia;
                        $cuerpo_tabla_oculta .= '</td>';
                        $cuerpo_tabla_oculta .= '
                        <td>';
                        $cuerpo_tabla_oculta .= $row_asistencias_estudiante['comentarios_asistencia'];
                        $cuerpo_tabla_oculta .= '</td>';
                        $cuerpo_tabla_oculta .= '
                        <td>';
                        $cuerpo_tabla_oculta .= $row_asistencias_estudiante['seguimiento'];
                        $cuerpo_tabla_oculta .= '</td>';
                    }
                    $indicador++;
                }
                $cuerpo_tabla_vista .= '
                </tr>';
                $cuerpo_tabla_oculta .= '
                </tr>';
            }
            $json = json_encode(array("success" => true, "cabecera_tabla_vista" => $cabecera_tabla_vista, "cuerpo_tabla_vista" => $cuerpo_tabla_vista, "cabecera_tabla_oculta" => $cabecera_tabla_oculta, "cuerpo_tabla_oculta" => $cuerpo_tabla_oculta));
        } else {
            $json = json_encode(array("success" => false, "mensaje" => "No hay datos"));
        }
        break;

    case 'listarPorColegioGeneralVariosPeriodos':
        $array = explode(",", $periodo);
        $cabecera = '<tr><th>#</th>
            <th>IDENTIDAD</th>
            <th>PRIMER APELLIDO</th>
            <th>SEGUNDO APELLIDO</th>
            <th>PRIMER NOMBRE</th>
            <th>SEGUNDO NOMBRE</th>
            <th>PROGRAMA</th>
            <th>GRUPO</th>
            <th>DOCENTE</th>
            <th>PERIODO</th></tr>';
        $cuerpo = '';
        $i = 1;
        foreach ($array as $key => $value) {
            $lista = $instancia->listarPorColegioGeneralVariosPeriodos($colegio, $value);
            if (count($lista) > 0) {
                foreach ($lista as $key => $row) {
                    $cuerpo .= '<tr>';
                    $cuerpo .= '<td>' . $i . '</td>';
                    $cuerpo .= '<td>' . $row["identificacion"] . '</td>';
                    $cuerpo .= '<td>' . $row["apellido_uno"] . '</td>';
                    $cuerpo .= '<td>' . $row["apellido_dos"] . '</td>';
                    $cuerpo .= '<td>' . $row["nombre_uno"] . '</td>';
                    $cuerpo .= '<td>' . $row["nombre_dos"] . '</td>';
                    $cuerpo .= '<td>' . $row["nombre_programa"] . '</td>';
                    $cuerpo .= '<td>' . $row["nombre_curso"] . '</td>';
                    $cuerpo .= '<td>' . $row["nombre_docente"] . '</td>';
                    $cuerpo .= '<td>' . $row["nombre_periodo"] . '</td>';
                    $cuerpo .= '</tr>';
                    $i++;
                }
            }
        }
        $singrupo = $instancia->EstudianteSinCurso($colegio);
        if (count($singrupo) > 0) {
            foreach ($singrupo as $key => $row) {
                $cuerpo .= '<tr>';
                $cuerpo .= '<td>' . $i . '</td>';
                $cuerpo .= '<td>' . $row["identificacion"] . '</td>';
                $cuerpo .= '<td>' . $row["apellido_estudiante"] . '</td>';
                $cuerpo .= '<td>' . $row["apellido_dos_estudiante"] . '</td>';
                $cuerpo .= '<td>' . $row["nombre_estudiante"] . '</td>';
                $cuerpo .= '<td>' . $row["nombre_dos_estudiante"] . '</td>';
                $cuerpo .= '<td colspan="4">Estudiante sin asignación</td>';
                $cuerpo .= '</tr>';
                $i++;
            }
        }
        $json = json_encode(array("success" => true, "cuerpo" => $cuerpo, "cabecera" => $cabecera));
        break;

    case 'listarPorColegioGeneral':
        $consulta = $instancia->listarPorColegioGeneral($colegio, $periodo);
        $mayorcantidad_dias = 0;
        $cabecera = '<th>IDENTIDAD</th>
        <th>PRIMER APELLIDO</th>
        <th>SEGUNDO APELLIDO</th>
        <th>PRIMER NOMBRE</th>
        <th>SEGUNDO NOMBRE</th>
        <th>PROGRAMA</th>
        <th>MODULO</th>
        <th>GRUPO</th>
        <th>DOCENTE</th>';
        $cuerpo = '';
        if (count($consulta) > 0) {
            $listado = array();
            $todoSI = 0;
            $todoNO = 0;
            foreach ($consulta as $key => $row) {
                $estudiante_id = '';
                $estudiante_id = $row['id_inscripcion'];

                $traer_inicio_fin_periodo = $instancia->informacionPeriodoPorIdCurso($row['id_curso']);
                $dia_horario = $traer_inicio_fin_periodo['dia_horario'];
                $fechainicio = $traer_inicio_fin_periodo['fecha_inicio'];
                $fechafin = $traer_inicio_fin_periodo['fecha_fin'];
                $cantidad_dias = 0;
                $arrayDiasAgregar = array();
                $fecha_inicial = new DateTime($fechainicio);
                $fecha_final = new DateTime($fechafin);
                // Necesitamos modificar la fecha final en 1 día para que aparezca en el bucle
                $fecha_final = $fecha_final->modify('+1 day');
                $dias = array('LU', 'MA', 'MI', 'JU', 'VI', 'SAB', 'DOM');
                $intervalo = DateInterval::createFromDateString('1 day');
                $secuencia = new DatePeriod($fecha_inicial, $intervalo, $fecha_final);

                $arrayAsistencias = array();
                $contar = 0;
                $si = 0;
                $no = 0;
                $porcentaje_inasistencia = 0;
                $clase_asistencia = '';
                foreach ($secuencia as $dt) {
                    $dia = $dias[(date('N', strtotime($dt->format("Y-m-d")))) - 1];
                    if ($dia == $dia_horario) {
                        $fecha = $dt->format("Y-m-d");
                        $asistencia_estudiante = $instancia->encontrarAsistenciaEstudiante($estudiante_id, $fecha);
                        if ($asistencia_estudiante != '') {
                            if ($asistencia_estudiante['concepto_asistencia'] == 1) {
                                $clase_asistencia .= '<td>SI</td>';
                                $si++;
                                $todoSI++;
                            } else {
                                $clase_asistencia .= '<td>NO</td>';
                                $no++;
                                $todoNO++;
                            }
                        } else {
                            $clase_asistencia .= '<td>NO</td>';
                            $no++;
                            $todoNO++;
                        }

                        $contar++;
                    }
                }

                if ($contar > $mayorcantidad_dias) {
                    $mayorcantidad_dias = $contar;
                }
                $porcentaje_inasistencia = ($no / $mayorcantidad_dias) * 100;
                $clase_asistencia .= '<td>' . $porcentaje_inasistencia . '%</td>';
                $porcentaje_asistencia = ($si / $mayorcantidad_dias) * 100;
                $clase_asistencia .= '<td>' . $porcentaje_asistencia . '%</td>';

                /* $asis = $instanciaCargaDocente->asistencias($estudiante_id, $periodo);
                $inasis = $instanciaCargaDocente->inasistencias($estudiante_id, $periodo); */
                array_push(
                    $listado,
                    array(
                        "apellido_uno" => $row["apellido_uno"],
                        "apellido_dos" => $row["apellido_dos"],
                        "nombre_uno" => $row["nombre_uno"],
                        "nombre_dos" => $row["nombre_dos"],
                        "identificacion" => $row["identificacion"],
                        "celular_estudiante" => $row["celular_estudiante"],
                        "nombre_acudiente" => $row["nombre_acudiente"],
                        "celular_acudiente" => $row["celular_acudiente"],
                        "nombre_modulo" => $row["nombre_modulo"],
                        "nombre_horario" => $row["nombre_horario"],
                        "nombre_institucion" => $row["nombre_institucion"],
                        "nombre_programa" => $row["nombre_programa"],
                        "nombre_docente" => $row["nombre_docente"],
                        "nombre_curso" => $row["nombre_curso"],
                        "nombre_periodo" => $row["nombre_periodo"],
                        "fecha_fin" => $row["fecha_fin"],
                        "fecha_inicio" => $row["fecha_inicio"],
                        /* "asistencias" => $asis['cantidad'],
                        "inasistencias" => $inasis['cantidad'],
                        "totalSemanasRegistradas" => $asis['cantidad'] + $inasis['cantidad'], */
                        "estudiante_id" => $estudiante_id,
                        "dias_asistencia" => $clase_asistencia
                    )
                );
            }


            for ($i = 1; $i <= $mayorcantidad_dias; $i++) {
                $cabecera .= '<th>';
                $cabecera .= 'S' . $i;
                $cabecera .= '</th>';
            }
            $cabecera .= '<th>I%</th>';
            $cabecera .= '<th>A%</th>';
            $json = json_encode(array("success" => true, "datos" => $listado, "numero_semanas" => $cabecera, "cantidad_dias" => $mayorcantidad_dias));
        } else {
            $json = json_encode(array("success" => false, "mensaje" => "No hay datos"));
        }
        break;

    case 'listarPorProgramaPeriodo':
        $consulta = $instancia->listarPorProgramaPeriodo($programa, $periodo);
        $total = count($consulta);
        if (count($consulta) > 0) {
            $listado = array();
            $totalSI = 0;
            $totalNO = 0;
            foreach ($consulta as $key => $row) {
                $estudiante_id = '';
                $estudiante_id = $row['id_inscripcion'];
                $asis = $instanciaCargaDocente->asistencias($estudiante_id, $periodo);
                $inasis = $instanciaCargaDocente->inasistencias($estudiante_id, $periodo);
                $totalSI = $asis['cantidad'] + $totalSI;
                $totalNO = $inasis['cantidad'] + $totalNO;
                array_push(
                    $listado,
                    array(
                        "apellido_uno" => $row["apellido_uno"],
                        "apellido_dos" => $row["apellido_dos"],
                        "nombre_uno" => $row["nombre_uno"],
                        "nombre_dos" => $row["nombre_dos"],
                        "identificacion" => $row["identificacion"],
                        "celular_estudiante" => $row["celular_estudiante"],
                        "nombre_acudiente" => $row["nombre_acudiente"],
                        "celular_acudiente" => $row["celular_acudiente"],
                        "nombre_modulo" => $row["nombre_modulo"],
                        "nombre_horario" => $row["nombre_horario"],
                        "nombre_institucion" => $row["nombre_institucion"],
                        "nombre_programa" => $row["nombre_programa"],
                        "nombre_docente" => $row["nombre_docente"],
                        "nombre_curso" => $row["nombre_curso"],
                        "nombre_periodo" => $row["nombre_periodo"],
                        "fecha_fin" => $row["fecha_fin"],
                        "fecha_inicio" => $row["fecha_inicio"],
                        "asistencias" => $asis['cantidad'],
                        "inasistencias" => $inasis['cantidad'],
                        "totalSemanasRegistradas" => $asis['cantidad'] + $inasis['cantidad'],
                        "estudiante_id" => $estudiante_id
                    )
                );
            }
            $json = json_encode(array("success" => true, "datos" => $listado, "totalSI" => $totalSI, "totalNO" => $totalNO, "totalREGISTROS" => $total));
        } else {
            $json = json_encode(array("success" => false, "mensaje" => "No hay datos"));
        }
        break;
    case 'listarPeriodosProgramas':
        $resultado = $instancia->listarPeriodosProgramas($programa);
        $json = json_encode($resultado);
        break;

    case 'cargarProgramas':
        $resultado = $instancia->cargarProgramas();
        $json = json_encode($resultado);
        break;

    case 'listarPeriodosColegio':
        $resultado = $instancia->listarPeriodosColegio($colegio);
        $json = json_encode($resultado);
        break;

    case 'listarCursos':
        $resultado = $instancia->listarCursos($programa, $periodo);
        $json = json_encode($resultado);
        break;

    case 'listarEstudiantes':
        $tabla = $instancia->listarEstudiantes($periodo, $programa, $curso);
        if (count($tabla) > 0) {
            $json = json_encode(array('success' => true, 'datos' => $tabla));
        } else {
            $json = json_encode(array('success' => false, 'datos' => []));
        }
        break;

    case 'listarProgramas':
        $resultado = $instancia->listarProgramas($periodo);
        $json = json_encode($resultado);
        break;

    default:
        $json = json_encode(
            array(
                "success" => false,
                "mensaje" => "Metodo $case sin definir"
            )
        );
        break;
}
echo $json;
