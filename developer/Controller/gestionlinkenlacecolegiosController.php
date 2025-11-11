<?php
// iniciar session
session_start();

// zona horaria 
date_default_timezone_set("America/Bogota");

// cabeceras 
header('content-type: application/json; charset=utf-8');

// llamado de documentos externos
require('../Models/LinkColegio.php');

// instancia modelo
$linkcole =  new LinkColegio();

// variables GET
if(isset($_GET['case'])){  $case = $_GET['case'];  }

// variables POST
if(isset($_POST['id_programa'])){  $id_programa = $_POST['id_programa'];  }
if(isset($_POST['nombre_programa'])){  $nombre_programa = $_POST['nombre_programa'];  }
if(isset($_POST['estado_programa'])){  $estado_programa = $_POST['estado_programa'];  }


// variables tipo array de arrays
$table = array(
    'data' => array()
);

// gestor de enlaces o acciones
switch($case){
    case 'editarProgramaPreinscripcion':
        $resultado = $linkcole->editarProgramaPreinscripcion($id_programa, $nombre_programa);
        if($resultado){
            $json = json_encode(array("success" => true, "mensaje" => "Programa editado."));
        } else {
            $json = json_encode(array("success" => false, "mensaje" => "Programa no editado, revisa tu conexión e intenta de nuevo."));
        }
        break;
        
    case 'agregarProgramaPreinscripcion':
        $resultado = $linkcole->agregarProgramaPreinscripcion($nombre_programa);
        if($resultado){
            $json = json_encode(array("success" => true, "mensaje" => "Programa agregado."));
        } else {
            $json = json_encode(array("success" => false, "mensaje" => "Programa no agregado, revisa tu conexión e intenta de nuevo."));
        }
        break;
        
    case 'editarEstadoPrograma':
        $resultado = $linkcole->editarEstadoPrograma($id_programa, $estado_programa);
        if($resultado){
            $json = json_encode(array("success" => true, "mensaje" => "Cambio exitoso."));
        } else {
            $json = json_encode(array("success" => false, "mensaje" => "Error inesperado, revisa tu conexión e intenta de nuevo."));
        }
        break;
        
    case 'listarProgramasPreinscripcion':
        $resultado = $linkcole->listarProgramasPreinscripcion();
        $j=1;
        foreach($resultado as $datarow => $info){
            if($info['estado_programa_preinscripcion']=='on'){
                $estado = '<span title="Ocultar programa" onclick="editarEstadoPrograma('.$info["id_tabla"].',\'off\')" class="bg-green text-white" style="padding: 2px;cursor: pointer;border-radius: 3px;">Visible</span>';
            }else if($info['estado_programa_preinscripcion']=='off'){
                $estado = '<span title="Mostrar programa" onclick="editarEstadoPrograma('.$info["id_tabla"].', \'on\')" class="bg-red text-white" style="padding: 2px;cursor: pointer;border-radius: 3px;">No visible</span>';
            }else{
                $estado = 'Error';
            }
            
            $edit = '<span title="Editar programa" class="bg-orange text-white" onclick="modalEditarPrograma('.$info['id_tabla'].',\''.$info['nombre_programa_preinscripcion'].'\')" style="padding: 2px;cursor: pointer;border-radius: 3px;">Editar</span>';
            $opcion = $edit;
            
            array_push($table['data'], array(
                $j, 
                $info['nombre_programa_preinscripcion'],
                $estado,
                $opcion)
            );
            $j++;
        }
        $json = json_encode($table);
        break;
    case 'cargarColegios':
        $resultado = $linkcole->cargarColegios();
        $json = json_encode($resultado);
        break;
    case 'cargarEncargadosArticulacion':
        $resultado = $linkcole->cargarEncargadosArticulacion();   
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