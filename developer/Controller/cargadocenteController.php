<?php
session_start();
date_default_timezone_set("America/Bogota");
header('content-type: application/json; charset=utf-8');
require('../Models/Cargadocente.php');

$car = new Cargadocente();
if (isset($_GET['case'])) {
   $case = $_GET['case'];
}

//variables de uso para la carga academica de docente
if (isset($_POST['Dnperiodo'])) {
   $periodo = $_POST['Dnperiodo'];
}
if (isset($_POST['Dndocente'])) {
   $docente = $_POST['Dndocente'];
}

if (isset($_POST['curso'])) {
   $curso = $_POST['curso'];
}

if (isset($_GET['curso'])) {
   $curso = $_GET['curso'];
}


if (isset($_POST['docente'])) {
   $docente = $_POST['docente'];
}
if (isset($_POST['periodo'])) {
   $periodo = $_POST['periodo'];
}
if (isset($_POST['curso'])) {
   $curso = $_POST['curso'];
}
if (isset($_POST['modulo'])) {
   $modulo = $_POST['modulo'];
}
if (isset($_POST['fecha'])) {
   $fecha = $_POST['fecha'];
}
if (isset($_POST['Fechasel'])) {
   $fechasel = $_POST['Fechasel'];
}


//case    
switch ($case) {

   case 'actualizarLista':
      $resultado = $car->buscarCargaAcademica($curso);
      $json = json_encode(array("success" => $resultado));
      if (count($resultado) != 0) {
         foreach ($resultado as $data) {
            $id = $data["id_inscripcion"];
            $per = $data['periodo'];
            $preguntar = $car->preguntarExistenciaRegistroNota($id, $curso, $modulo);
            if (count($preguntar) < 1) {
               $consultar_modulo = $car->consultarmodulo($modulo);
               $nombre_modulo = $consultar_modulo['nombre_modulo'];
               $insert = $car->insertarRegistro(
                  $data["id_curso"],
                  $data["id_inscripcion"],
                  $data["id_periodo_cursofk"],
                  $data["id_docentefk"],
                  $modulo,
                  $data['codigo_curso'],
                  ($data['nombre_estudiante'] . ' ' . $data['nombre_dos_estudiante'] . ' ' . $data['apellido_estudiante'] . ' ' . $data['apellido_dos_estudiante']),
                  $data['periodo'],
                  ($data['nombre_docente'] . ' ' . $data['apellido_docente']),
                  $nombre_modulo,
                  $data['id_programa']
               );
            }
         }
         $json = json_encode(array("success" => true));
      } else {
         $json = json_encode(array("success" => false));
      }
      break;

   case 'CargarPeriodoCarga':
      $docentes = $_GET['docentes'];
      $resultado = $car->CargarPeriodoCarga($docentes);
      $json = json_encode($resultado);
      break;

   case 'CargarCursosNotas':
      $docentes = $_GET['docentes'];
      $periodos = $_GET['periodos'];
      $resultado = $car->CargarCursosNotas($docentes, $periodos);
      $json = json_encode($resultado);
      break;

   case 'listarModulos':
      if (isset($_POST['curso'])) {
         $curso = $_POST['curso'];
      }
      $verModuloCurso = $car->consultarCampoModulo($curso);
      $modulosasignados = explode(",", $verModuloCurso["id_modulofk"]);
      $nombre_modulo = '<option value="">Seleccione Modulo...</option>';
      foreach ($modulosasignados as $key => $value) {
         $consultar_modulo = $car->consultarmodulo($value);
         $nombre_modulo .= '<option value="' . $consultar_modulo['id_modulo'] . '">' . $consultar_modulo['nombre_modulo'] . '</option>';
      }
      $json = json_encode(array("success" => true, 'datos' => $nombre_modulo));
      break;

   case 'CargarModulosNotas':
      $resultado = $car->CargarModulosNotas($curso);
      $json = json_encode($resultado);
      break;

   case 'CargarEncabezado':

      if (isset($_POST['Dndocente'])) {
         $docentes = $_POST['Dndocente'];
      }
      if (isset($_POST['Dnperiodo'])) {
         $periodos = $_POST['Dnperiodo'];
      }
      if (isset($_POST['Dncurso'])) {
         $cursos = $_POST['Dncurso'];
      }
      $consultar_modulo = $car->consultarmodulo($modulo);
      $nombre_modulo = $consultar_modulo['nombre_modulo'];
      $res = $car->CargarEncabezado($docentes, $periodos, $cursos);

      if ($res != '') {
         $codigo_curso      = $res['codigo_curso'];
         $nombre_sede       = $res['nombre_sede'];
         $nombre_programa   = $res['nombre_programa'];
         $periodo           = $res['periodo'];
         $nombre_horario    = $res['nombre_horario'];
         $dia_horario       = $res['dia_horario'];
         $nombre_docente    = $res['nombre_docente'];
         $apellido_docente  = $res['apellido_docente'];
         //$nombre_modulo  = $res['nombre_modulo'];
         $fechainicio       = $res['fechainicio'];
         $fechafin          = $res['fechafin'];

         $json = json_encode(array(
            "success" => true,
            "codigo_curso" => "$codigo_curso",
            "nombre_sede" => "$nombre_sede",
            "nombre_programa" => "$nombre_programa",
            "periodo" => "$periodo",
            "nombre_horario" => "$nombre_horario",
            "dia_horario" => "$dia_horario",
            "nombre_docente" => "$nombre_docente",
            "fechainicio" => "$fechainicio",
            "fechafin" => "$fechafin",
            "nombre_modulo" => "$nombre_modulo",
            "apellido_docente" => "$apellido_docente"
         ));
      }

      break;


   case 'CargarEncabezadoAsistencia':

      if (isset($_POST['Dadocente'])) {
         $docente = $_POST['Dadocente'];
      }
      if (isset($_POST['Daperiodo'])) {
         $periodo = $_POST['Daperiodo'];
      }
      if (isset($_POST['Dacurso'])) {
         $curso = $_POST['Dacurso'];
      }
      if (isset($_POST['Damodulo'])) {
         $modulo = $_POST['Damodulo'];
      }

      $res = $car->CargarEncabezadoAsistencia($docente, $periodo, $curso);

      if ($res != '') {
         $codigo_curso      = $res['codigo_curso'];
         $nombre_sede       = $res['nombre_sede'];
         $nombre_programa   = $res['nombre_programa'];
         $periodo           = $res['periodo'];
         $nombre_horario    = $res['nombre_horario'];
         $nombre_docente    = $res['nombre_docente'];
         $apellido_docente  = $res['apellido_docente'];
         $dia_horario       = $res['dia_horario'];
         $fechainicio       = $res['fechainicio'];
         $fechafin          = $res['fechafin'];
         $modulosasignados  = explode(",", $res['id_modulofk']);
         $nombre_modulo = '';
         foreach ($modulosasignados as $key => $value) {
            $consultar_modulo = $car->consultarmodulo($value);
            $nombre_modulo .= $consultar_modulo['nombre_modulo'] . '<br>';
         }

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
               $cantidad_dias++;
               array_push(
                  $arrayDiasAgregar,
                  array(
                     'dia' => $dt->format("Y-m-d")
                  )
               );
            }
         }

         $json = json_encode(array(
            "success" => true,
            "codigo_curso" => "$codigo_curso",
            "nombre_sede" => "$nombre_sede",
            "nombre_programa" => "$nombre_programa",
            "periodo" => "$periodo",
            "nombre_horario" => "$nombre_horario",
            "dia_horario" => "$dia_horario",
            "nombre_docente" => "$nombre_docente",
            "apellido_docente" => "$apellido_docente",
            "nombre_modulo" => "$nombre_modulo",
            "cantidad_dias" => "$cantidad_dias",
            "fechainicio" => "$fechainicio",
            "fechafin" => "$fechafin",
            "arrayDiasAgregar" => $arrayDiasAgregar
         ));
      }
      break;

   case 'cargarFechas':
      if (isset($_GET['docente'])) {
         $docente = $_GET['docente'];
      }
      if (isset($_GET['periodo'])) {
         $periodo = $_GET['periodo'];
      }
      if (isset($_GET['curso'])) {
         $curso = $_GET['curso'];
      }
      if (isset($_GET['modulo'])) {
         $modulo = $_GET['modulo'];
      }

      $res = $car->cargarFechas($docente, $periodo, $curso, $modulo);

      if ($res != '') {
         $dia_horario       = $res['dia_horario'];
         $fechainicio       = $res['fechainicio'];
         $fechafin          = $res['fechafin'];
         $nombre_horario    = $res['nombre_horario'];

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
               $cantidad_dias++;
               array_push(
                  $arrayDiasAgregar,
                  array(
                     'cod' => $dt->format("Y-m-d"),
                     'nombre' => $dt->format("Y-m-d") . ' (' . $dia_horario . ')'
                  )
               );
            }
         }

         $json = json_encode($arrayDiasAgregar);
      }
      break;

   case 'ContadorRegistro':

      if (isset($_POST['Dndocente'])) {
         $docente = $_POST['Dndocente'];
      }
      if (isset($_POST['Dnperiodo'])) {
         $periodo = $_POST['Dnperiodo'];
      }
      if (isset($_POST['Dncurso'])) {
         $curso = $_POST['Dncurso'];
      }
      if (isset($_POST['Dnmodulo'])) {
         $modulo = $_POST['Dnmodulo'];
      }
      $resultado = $car->ContadorRegistro($periodo, $curso, $docente);
      $cantidad = $resultado['cantidad'];
      $json = json_encode(array("success" => true, 'cantidad' => $cantidad));

      break;


   case 'ContadorRegistroAsistencia':

      if (isset($_POST['Dadocente'])) {
         $docente = $_POST['Dadocente'];
      }
      if (isset($_POST['Daperiodo'])) {
         $periodo = $_POST['Daperiodo'];
      }
      if (isset($_POST['Dacurso'])) {
         $curso = $_POST['Dacurso'];
      }
      if (isset($_POST['Damodulo'])) {
         $modulo = $_POST['Damodulo'];
      }
      if (isset($_POST['Dafecha'])) {
         $asistencia = $_POST['Dafecha'];
      }



      $resultado = $car->ContadorRegistroAsistencia($periodo, $curso, $docente, $modulo, $asistencia);
      $cantidad = $resultado['cantidad'];
      $json = json_encode(array("success" => true, 'cantidad' => $cantidad));

      break;

   case 'listarCarga':

      if (isset($_POST['docente'])) {
         $docente = $_POST['docente'];
      }
      if (isset($_POST['periodo'])) {
         $periodo = $_POST['periodo'];
      }

      $resultado = $car->listarCarga($docente, $periodo);
      $listado = array();
      foreach ($resultado as $data) {

         array_push(
            $listado,

            array(
               'codigo_curso' => $data['codigo_curso'],
               'nombre_ambiente' => $data['nombre_ambiente'],
               'nombre_sede' => $data['nombre_sede'],
               'nombre_programa' => $data['nombre_programa'],
               'nombre_horario' => $data['nombre_horario'],
               'dia_horario' => $data['dia_horario'],
               'nombre_modulo' => $data['nombre_modulo']
            )
         );
      }

      if (count($listado) != 0) {

         $json = json_encode(array("success" => true, 'listado' => $listado));
      } else {

         $json = json_encode(array("success" => false, 'mensaje' => "No se encontró carga académica"));
      }

      $json = json_encode(array("success" => true, 'listado' => $listado));
      break;

   case 'listarNotas':

      if (isset($_POST['docente'])) {
         $docente = $_POST['docente'];
      }
      if (isset($_POST['periodo'])) {
         $periodo = $_POST['periodo'];
      }
      if (isset($_POST['curso'])) {
         $curso = $_POST['curso'];
      }

      $Nreg = $car->ContadorRegistro($curso, $periodo, $modulo);
      $can = $Nreg['cantidad'];

      if ($can != 0) {
         $resultado = $car->listarNotas($periodo, $curso, $docente, $modulo);
         $listado = array();
         foreach ($resultado as $data) {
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
                  'definitiva' => $data['definitiva']
               )
            );
         }

         if (count($listado) != 0) {
            $json = json_encode(array("success" => true, 'listado' => $listado));
         } else {

            $json = json_encode(array("success" => false, 'mensaje' => "No se encontró carga académica"));
         }
      } else {


         $resultado = $car->listarEstudiantes($periodo, $curso, $docente);
         $listado = array();

         foreach ($resultado as $data) {
            $estudiante = $data['id_inscripcion'];

            $validar = $car->ValidarEstudiante($curso, $estudiante, $periodo);

            if ($validar == '') {
               $query = $car->GuardarEstudiantes($curso, $estudiante, $periodo, $docente);
            }

            array_push(
               $listado,

               array(
                  'idmatricula' => $data['id_inscripcion'],
                  'identificacion' => $data['identificacion'],
                  'apellido_estudiante' => $data['apellido_estudiante'],
                  'nombre_estudiante' => $data['nombre_estudiante'],
                  'descripcion_convenio' => $data['descripcion_convenio'],
                  'codigo_convenio' => $data['codigo_convenio'],
                  'conocimiento' => '',
                  'desempeno' => '',
                  'producto' => '',
                  'definitiva' => ''
               )
            );
         }

         if (count($listado) != 0) {

            $json = json_encode(array("success" => true, 'listado' => $listado));
         } else {

            $json = json_encode(array("success" => false, 'mensaje' => "No se encontró estudiante para asistencia"));
         }
      }
      break;


   case 'verificar_nuevos_para_la_fecha':

      $consulta_curso = $car->informacionPeriodoPorIdCurso($curso);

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
            $fecha_asistir = $dt->format("Y-m-d");
            $resultado = $car->verificarAsistencia($periodo, $curso, $docente, $fecha_asistir);
            if (count($resultado) > 0) {
               foreach ($resultado as $data) {
                  $nombre_completo_estudiante = $data['nombre_estudiante'] . ' ' . $data['nombre_dos_estudiante'] . ' ' . $data['apellido_estudiante'] . ' ' . $data['apellido_dos_estudiante'];
                  $nombre_completo_docente = $data['nombre_docente'] . ' ' . $data['apellido_docente'];
                  $agregar = $car->agregarRegistroAsistencia(
                     $fecha_asistir,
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
                     /// falta agregar id_programa y nombre_programa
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

   case 'listarAsistencias':
      /* $resultado = $car->listarAsistencias($periodo, $curso, $docente, $modulo, $fecha);
      if (count($resultado) > 0) {
         $json = json_encode(array("success" => true, "mensaje" => "Notas registradas", "totalEstudiantes" => count($resultado), "listado" => $resultado));
      } else {
         $json = json_encode(array("success" => false, "mensaje" => "Notas actualizada"));
      } */
      $consulta = $car->listarPorCursoGeneral($curso);
      $cabecera_tabla_vista = '';
      $cuerpo_tabla_vista = '';

      $traer_inicio_fin_periodo = $car->informacionPeriodoPorIdCurso($curso);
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

      $cabecera_tabla_vista .= '<tr><th class="text-center">#</th><th>P. APELLIDO</th><th>S. APELLIDO</th><th>P. NOMBRE</th><th>S. NOMBRE</th><th>COLEGIO</th>';
      foreach ($secuencia as $dt) {
         if ($dias[(date('N', strtotime($dt->format("Y-m-d")))) - 1] == $dia_horario) {
            $cabecera_tabla_vista .= '<th class="text-center">';
            $cabecera_tabla_vista .= $dt->format("d_m_Y");
            $cabecera_tabla_vista .= '</th>';
            $cantidad_dias++;
            array_push(
               $arrayDiasAgregar,
               array(
                  'dia' => $dt->format("Y-m-d"),
                  'diaLegible' => $dt->format("d/m/Y"),
               )
            );
         }
      }

      $cabecera_tabla_vista .= '</tr>';

      $indice = 1;
      if (count($consulta) > 0) {
         $listado = array();
         $indicador = 1;
         foreach ($consulta as $key => $row) {
            $estudiante_id = '';
            $estudiante_id = $row['id_inscripcion'];
            $id_periodo = '';
            $id_periodo = $row['id_periodo'];
            $cuerpo_tabla_vista .= '<tr>';
            $cuerpo_tabla_vista .= '<td class="text-center">';
            $cuerpo_tabla_vista .= $indice;
            $cuerpo_tabla_vista .= '</td>';
            $cuerpo_tabla_vista .= '<td>';
            $cuerpo_tabla_vista .= $row["apellido_uno"];
            $cuerpo_tabla_vista .= '</td>';
            $cuerpo_tabla_vista .= '<td>';
            $cuerpo_tabla_vista .= $row["apellido_dos"];
            $cuerpo_tabla_vista .= '</td>';
            $cuerpo_tabla_vista .= '<td>';
            $cuerpo_tabla_vista .= $row["nombre_uno"];
            $cuerpo_tabla_vista .= '</td>';
            $cuerpo_tabla_vista .= '<td>';
            $cuerpo_tabla_vista .= $row["nombre_dos"];
            $cuerpo_tabla_vista .= '</td>';
            $cuerpo_tabla_vista .= '<td>';
            $cuerpo_tabla_vista .= $row["nombre_institucion"];
            $cuerpo_tabla_vista .= '</td>';
            $indice++;
            foreach ($arrayDiasAgregar as $key => $value) {

               $row_asistencias_estudiante = $car->encontrarAsistenciaEstudiante($estudiante_id, $value['dia']);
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
                  $cuerpo_tabla_vista .= '<td>'; //apertura td
                  $cuerpo_tabla_vista .= '<div class="cuadroasistencia">'; //apertura 1
                  $cuerpo_tabla_vista .= '<div class="cuadroicono" id="">'; //apertura 2
                  $cuerpo_tabla_vista .= '<div>'; //apertura 3
                  $cuerpo_tabla_vista .= '<div class="fa fa-' . $clase_asistencia . ' elementos-check" title="' . $title_asistencia . '" onclick="GuardarAsistencia(' . $id_asistencia . ',' . $concepto_asistencia . ',this,espera_check_' . $indicador . ')"></div>'; //apertura y cierre
                  $cuerpo_tabla_vista .= '<div class="fa fa-spinner fa-pulse" id="espera_check_' . $indicador . '" style="display: none;"></div>'; //apertura y cierre
                  $cuerpo_tabla_vista .= '</div>'; //cierre 3
                  $cuerpo_tabla_vista .= '<div>'; //apertura 4
                  $cuerpo_tabla_vista .= '<div class="fa fa-comment' . $clase_comentario . ' elementos-check" title="AGREGAR COMENTARIO" onclick="ModalObservacion(' . $id_asistencia . ',\'' . $row_asistencias_estudiante['comentarios_asistencia'] . '\',\'' . $row_asistencias_estudiante['string_nombre_estudiante'] . '\',\'' . $value['diaLegible'] . '\')"></div>'; //apertura y cierre
                  $cuerpo_tabla_vista .= '</div>'; //cierre 4
                  $cuerpo_tabla_vista .= '</div>'; //cierre 2
                  $cuerpo_tabla_vista .= '</div>'; //cierre 1
                  $cuerpo_tabla_vista .= '</td>'; //cierre td
               }
               $indicador++;
            }
            $cuerpo_tabla_vista .= '</tr>';
         }
         $json = json_encode(array("success" => true, "cabecera_tabla_vista" => $cabecera_tabla_vista, "cuerpo_tabla_vista" => $cuerpo_tabla_vista, "total_estudiantes" => count($consulta)));
      } else {
         $json = json_encode(array("success" => false, "mensaje" => "No hay datos"));
      }
      break;
   case 'listarAsistenciasTOTAL':
      $resultado = $car->listarAsistenciasTOTAL($periodo, $curso, $docente);
      $tabla = array();
      foreach ($resultado as $value) {

         $id_estudiante = '';
         $identificacion = '';
         $apellido_estudiante = '';
         $apellido_dos_estudiante = '';
         $nombre_estudiante = '';
         $nombre_dos_estudiante = '';
         $asistencia = '';
         $inasistencia = '';
         $abreviatura_colegio = '';
         $identificacion = $value['identificacion'];
         $apellido_estudiante = $value['apellido_estudiante'];
         $id_estudiante = $value['id_inscripcion'];
         $apellido_dos_estudiante = $value['apellido_dos_estudiante'];
         $nombre_estudiante = $value['nombre_estudiante'];
         $nombre_dos_estudiante = $value['nombre_dos_estudiante'];
         $abreviatura_colegio = $value['abreviatura_colegio'];

         $asis = $car->asistencias($id_estudiante, $periodo);
         $inasis = $car->inasistencias($id_estudiante, $periodo);

         $asistencia = $asis['cantidad'];
         $inasistencia = $inasis['cantidad'];
         array_push(
            $tabla,
            array(
               'identificacion' => $identificacion,
               'apellido_estudiante' => $apellido_estudiante,
               'apellido_dos_estudiante' => $apellido_dos_estudiante,
               'nombre_estudiante' => $nombre_estudiante,
               'nombre_dos_estudiante' => $nombre_dos_estudiante,
               'abreviatura_colegio' => $abreviatura_colegio,
               'asistencia' => $asistencia,
               'inasistencia' => $inasistencia
            )
         );
      }
      if (count($tabla) > 0) {
         $json = json_encode(array("success" => true, "mensaje" => "Notas registradas", "totalEstudiantes" => count($tabla), "listado" => $tabla));
      } else {
         $json = json_encode(array("success" => false, "mensaje" => "Notas actualizada"));
      }
      break;
   case 'CargarFechasAsistencia':
      if (isset($_GET['Dadocente'])) {
         $docente                = $_GET['Dadocente'];
      }
      if (isset($_GET['Daperiodo'])) {
         $periodo                = $_GET['Daperiodo'];
      }
      if (isset($_GET['Dacurso'])) {
         $curso                  = $_GET['Dacurso'];
      }
      if (isset($_GET['Damodulo'])) {
         $modulo                 = $_GET['Damodulo'];
      }

      $resultado = $car->CargarFechasAsistencia($curso, $periodo, $docente, $modulo);
      $json = json_encode($resultado);
      break;



   case 'GuardarNotas':

      if (isset($_POST['Dnperiodo'])) {
         $periodo      = $_POST['Dnperiodo'];
      }
      if (isset($_POST['Dncurso'])) {
         $curso        = $_POST['Dncurso'];
      }
      if (isset($_POST['Dnmodulo'])) {
         $modulo       = $_POST['Dnmodulo'];
      }
      if (isset($_POST['Dndocente'])) {
         $docente      = $_POST['Dndocente'];
      }
      if (isset($_POST['idmatricula'])) {
         $estudiante   = $_POST['idmatricula'];
      }
      if (isset($_POST['des'])) {
         $desempeno    = $_POST['des'];
      }
      if (isset($_POST['con'])) {
         $conocimiento = $_POST['con'];
      }
      if (isset($_POST['pro'])) {
         $producto     = $_POST['pro'];
      }
      if (isset($_POST['def'])) {
         $definitiva   = $_POST['def'];
      }

      $query = $car->GuardarNotas($curso, $estudiante, $periodo, $docente, $desempeno, $conocimiento, $producto, $definitiva, $modulo);

      if ($query != '') {
         $json = json_encode(array("success" => true, "mensaje" => "Notas registradas"));
      } else {
         $json = json_encode(array("success" => false, "mensaje" => "Notas actualizada"));
      }

      break;

      //caseo cuando el campo caoncepto asistencia viene con valores 
   case 'UpdateAsistencia':
      if (isset($_GET['Rasistencia'])) {
         $Rasistencia = $_GET['Rasistencia'];
      }
      if (isset($_GET['Rconcepto'])) {
         $Rconcepto   = $_GET['Rconcepto'];
      }

      $query = $car->UpdateAsistencia($Rasistencia, $Rconcepto);

      if ($query != '') {
         $json = json_encode(array("success" => true, "mensaje" => "Asistencia Registrada"));
      } else {
         $json = json_encode(array("success" => false, "mensaje" => "No se pudo Registrar"));
      }
      break;

      //caso cuando el campo conpceto asistencia viene vacio ''
   case 'RegistrarAsistencia':
      if (isset($_GET['Rmatricula'])) {
         $Rmatricula = $_GET['Rmatricula'];
      }
      if (isset($_GET['Rperiodo'])) {
         $Rperiodo = $_GET['Rperiodo'];
      }
      if (isset($_GET['Rcurso'])) {
         $Rcurso = $_GET['Rcurso'];
      }
      if (isset($_GET['Rmodulo'])) {
         $Rmodulo = $_GET['Rmodulo'];
      }
      if (isset($_GET['Rdocente'])) {
         $Rdocente = $_GET['Rdocente'];
      }
      if (isset($_GET['Rconcepto'])) {
         $Rconcepto = $_GET['Rconcepto'];
      }

      $query = $car->RegistrarAsistencia($Rmatricula, $Rperiodo, $Rcurso, $Rdocente, $Rmodulo, $Rconcepto);

      if ($query != '') {
         $json = json_encode(array("success" => true, "mensaje" => "Asistencia Registrada"));
      } else {
         $json = json_encode(array("success" => false, "mensaje" => "No se pudo Registrar"));
      }
      break;


      //case para cuando el campo concepto asistencia viene nullo
   case 'GuardarAsistencia':
      if (isset($_GET['Rasistencia'])) {
         $Rasistencia = $_GET['Rasistencia'];
      }
      if (isset($_GET['Rconcepto'])) {
         $Rconcepto   = $_GET['Rconcepto'];
      }

      $query = $car->GuardarAsistencia($Rasistencia, $Rconcepto);

      if ($query != '') {
         $json = json_encode(array("success" => true, "mensaje" => "Asistencia Registrada"));
      } else {
         $json = json_encode(array("success" => false, "mensaje" => "No se pudo Registrar, verifique su conexion a internet"));
      }
      break;


      //case para la actualizacion de la observacion
   case 'UpdateObservacion':
      if (isset($_POST['id_asistencia'])) {
         $id_asistencia = $_POST['id_asistencia'];
      }
      if (isset($_POST['observacion'])) {
         $observacion = $_POST['observacion'];
      }
      $query = $car->UpdateObservacion($id_asistencia, $observacion);

      if ($query != '') {
         $json = json_encode(array("success" => true, "mensaje" => "Observación registrada "));
      } else {
         $json = json_encode(array("success" => false, "mensaje" => "No se pudo Registrar"));
      }
      break;


   case 'ResumenAsistencia':
      if (isset($_POST['Dacurso'])) {
         $curso = $_POST['Dacurso'];
      }
      if (isset($_POST['Daperiodo'])) {
         $periodo = $_POST['Daperiodo'];
      }
      $resultado = $car->ResumenAsistencia($curso, $periodo);
      $listado = array();
      foreach ($resultado as $data) {
         array_push(
            $listado,
            array(
               'id_asistencia' => $data['id_asistencia'],
               'id_asistencia_cursofk' => $data['id_asistencia_cursofk'],
               'id_fecha_asistenciafk' => $data['id_fecha_asistenciafk'],
               'id_asistencia_periodofk' => $data['id_asistencia_periodofk'],
               'periodo' => $data['periodo'],
               'fecha_asistencia' => $data['fecha_asistencia'],
               'concepto_asistencia' => $data['concepto_asistencia'],
               'total_asistencias' => $data['asistio']
            )
         );
      }
      if (count($listado) != 0) {
         $json = json_encode(array("success" => true, 'listado' => $listado));
      } else {
         $json = json_encode(array("success" => false, 'listado' => $listado));
      }
      break;


   case 'ResumenNotas':
      if (isset($_POST['Dncurso'])) {
         $curso = $_POST['Dncurso'];
      }
      if (isset($_POST['Dnperiodo'])) {
         $periodo = $_POST['Dnperiodo'];
      }
      if (isset($_POST['Dndocente'])) {
         $docente = $_POST['Dndocente'];
      }
      if (isset($_POST['Dnmodulo'])) {
         $modulo = $_POST['Dnmodulo'];
      }
      $resultado = $car->ResumenNotas($docente, $modulo, $periodo, $curso);
      $listado = array();
      foreach ($resultado as $data) {
         array_push(
            $listado,
            array(
               'codigo_curso' => $data['codigo_curso'],
               'nombre_modulo' => $data['nombre_modulo'],
               'definitiva' => $data['definitiva']
            )
         );
      }
      if (count($listado) != 0) {
         $json = json_encode(array("success" => true, 'listado' => $listado));
      } else {
         $json = json_encode(array("success" => false, 'listado' => $listado));
      }
      break;

   case 'Myadenda':
      if (isset($_POST['docente'])) {
         $docente = $_POST['docente'];
      }

      $lista = $car->Myadenda($docente);
      $listacurso = array();
      foreach ($lista as $data) {
         array_push(
            $listacurso,
            array(
               'id_docente_mdfk' => $data['id_docente_mdfk'],
               'nombre_docente' => $data['nombre_docente'],
               'apellido_docente' => $data['apellido_docente'],
               'nombre_programa' => $data['nombre_programa'],
               'nombre_sede' => $data['nombre_sede'],
               'tipo_modulo' => $data['tipo_modulo'],
               'nombre_modulo' => $data['nombre_modulo']
            )
         );
      }
      if (count($listacurso) != 0) {
         $json = json_encode(array("success" => true, 'listacurso' => $listacurso));
      } else {
         $json = json_encode(array("success" => false, 'mensaje' => "No se encontraron curso disponibles"));
      }
      break;
}
echo $json;
