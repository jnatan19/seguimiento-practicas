<?php
// cabeceras 
header('content-type: application/json; charset=utf-8');
// llamado de documentos externos
require('../Models/EliminacionDefinitiva.php');

// instancia modelo
$instancia =  new EliminacionDefinitiva();

// variables GET
if (isset($_GET['case'])) {
    $case = $_GET['case'];
}

if (isset($_POST['valor'])) {
    $valor = $_POST['valor'];
}

if (isset($_GET['valor'])) {
    $valor = $_GET['valor'];
}


// gestor de enlaces o acciones
switch ($case) {
    case 'eliminarEstudiante':
        $eliminar_asistencia = $instancia->asistencia($valor);//id_matriculacursofk
        $eliminar_notas = $instancia->notas($valor);//id_nota_matriculacursofk
        $eliminar_bsestudiante = $instancia->bsestudiante($valor);//bae_idinscripcionfk
        $eliminar_bsretiro = $instancia->bsretiro($valor);//id_bsinscripcionfk
        $eliminar_detalle_carga = $instancia->detalle_carga($valor);//id_detalle_carga_estfk
        $eliminar_hvestudiante = $instancia->hvestudiante($valor);//id_hvinscripcionfk
        $eliminar_matricula = $instancia->matricula($valor);//id_matricula_inscripcionfk
        $eliminar_inscripcion = $instancia->inscripcion($valor);//id_inscripcion
        $json = json_encode(array('success' => true));
        //$json = json_encode(array('success' => false));
        break;
    case 'buscarEstudiante':
        $buscar = $instancia->buscarEstudiante($valor);
        if (count($buscar) > 0) {
            $resultado = '';
            foreach ($buscar as $key => $row) {
                $resultado .= '<div class="panel panel-primary sombra">';
                $resultado .=     '<div class="panel-body">';
                $resultado .=           '<div class="row">';
                $resultado .=               '<div class="col-md-2"><span><b>' . ($row['identificacion']) . '</b></span></div>';
                $resultado .=               '<div class="col-md-4"><span>' . (strtoupper($row['nombre_estudiante'] . ' ' . $row['nombre_dos_estudiante'] . ' ' . $row['apellido_estudiante'] . ' ' . $row['apellido_dos_estudiante'])) . '</span></div>';
                $resultado .=               '<div class="col-md-3"><span><b>' . (strtoupper($row['abreviatura_colegio'])) . '</b></span></div>';
                $resultado .=               '<div class="col-md-2"><span>' . ($row['celular_estudiante']) . '</span></div>';
                $resultado .=               '<div class="col-md-1"><button title="Eliminar estudiante" class="btn btn-sm btn-danger fa fa-trash" onclick="eliminarEstudiante(' . $row['id_inscripcion'] . ')"></button></div>';
                $resultado .=           '</div>';
                $resultado .=     '</div>';
                $resultado .= '</div>';
            }
            $json = json_encode(array('success' => true, 'mensaje' => "OK", "resultado" => $resultado));
        } else {
            $json = json_encode(array('success' => false, 'mensaje' => "No hay datos"));
        }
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
