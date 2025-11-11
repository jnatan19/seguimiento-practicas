<?php
session_start();
require('../Models/AsignarModuloDocentes.php');
$amd = new AsignarModuloDocentes();
if (isset($_GET['case'])) {
  $case = $_GET['case'];
}
if (isset($_GET['codigo'])) {
  $codigo = $_GET['codigo'];
}
//variables editar estado de los módulos asignados a los docentes
if (isset($_POST['codusuario'])) {
  $codusuario = $_POST['codusuario'];
}
if (isset($_POST['estado'])) {
  $estado = $_POST['estado'];
}
//fin variables editar estado los módulos asignados a los docentes
// vairiables para actualizar inf de modulos asignados a docentes
if (isset($_POST['EcodigoModuloDocente'])) {
  $EcodigoModuloDocente = $_POST['EcodigoModuloDocente'];
}
if (isset($_POST['EidDocente'])) {
  $EidDocente = $_POST['EidDocente'];
}
if (isset($_POST['Esedes'])) {
  $Esedes = $_POST['Esedes'];
}
if (isset($_POST['Eprogramas'])) {
  $Eprogramas = $_POST['Eprogramas'];
}
if (isset($_POST['EidModulo'])) {
  $EidModulo = $_POST['EidModulo'];
}
if (isset($_POST['EestadoModuloDocentes'])) {
  $EestadoModuloDocentes = $_POST['EestadoModuloDocentes'];
}
//fin  vairiables para actualizar inf de modulos asignados a docentes
//variable para cargar programas
if (isset($_GET['ESedeProgramaModulo'])) {
  $ESedeProgramaModulo = $_GET['ESedeProgramaModulo'];
}
//fin variable para cargar programas
//variable para cargar modulos pertenecientes a dicho programa  en el combobox
if (isset($_GET['EPrograma'])) {
  $EPrograma = $_GET['EPrograma'];
}
//FIN variable para cargar modulos ertenecientes a dicho programa en el combobox
//variable para cargar modulos en la tabla de modulos habilitados
if (isset($_POST['Rprograma'])) {
  $Rprograma   = $_POST['Rprograma'];
}
if (isset($_POST['Rdocente'])) {
  $Rdocente    = $_POST['Rdocente'];
}
if (isset($_POST['Rsede'])) {
  $Rprograma   = $_POST['Rsede'];
}
//fin variable para cargar modlos en la tabla

//variables para guardar informacion de los módulos asignados a los docentes
if (isset($_POST['docentes'])) {
  $docentes = $_POST['docentes'];
}
if (isset($_POST['sede'])) {
  $sede     = $_POST['sede'];
}
if (isset($_POST['programa'])) {
  $programa = $_POST['programa'];
}
if (isset($_POST['modulo'])) {
  $modulo = $_POST['modulo'];
}
//fin variables para guardar informacion de los módulos asignados a los docentes
$createtable = array(
  'data' => array()
);
switch ($case) {
    //case para listar los modulos asignados a docentes
  case 'ListarModuloDocentes':
    if (isset($_POST['id_docente'])) {
      $codigo = $_POST['id_docente'];
    }
    $est = $amd->ListarModuloDocentes($codigo);
    $lista = array();
    foreach ($est as $data) {
      array_push(
        $lista,
        array(
          'id_docente_mdfk' => $data['id_docente_mdfk'],
          'nombre_docente' => $data['nombre_docente'],
          'apellido_docente' => $data['apellido_docente'],
          'id_sede_mdfk' => $data['id_sede_mdfk'],
          'nombre_sede' => $data['nombre_sede'],
          'id_programa_mdfk' => $data['id_programa_mdfk'],
          'nombre_modulo' => $data['nombre_modulo'],
          'id_modulo_mdfk' => $data['id_modulo_mdfk'],
          'id_docentemodulo' => $data['id_docentemodulo'],
          'estado_md' => $data['estado_md'],
          'nombre_programa' => $data['nombre_programa']
        )
      );
    }
    if (count($lista) != 0) {
      $response = json_encode(array("success" => true, 'lista' => $lista));
    } else {
      $response = json_encode(array("success" => false, 'mensaje' => "No se encontraron modulos"));
    }

    break;


    //case para listar los modulos asignados a docentes
    //case para cargar los docentes en el combobox
  case 'CargarDocentes':
    $programas = $amd->CargarDocentes();
    $response = json_encode($programas);
    break;
    //fin case para cargar los docentes en el combobox
    //case para cargar las sedes en el combobox
  case 'CargarSedes':
    $sedes = $amd->CargarSedes();
    $response = json_encode($sedes);
    break;
    //fin case para cargar las sedes en el combobox
    //case para cargar las sedes en el combobox
  case 'CargarProgramasPorSedes':
    $where = "";
    if ($ESedeProgramaModulo != "") {
      $where = "WHERE estado_programa ='on' AND id_sedefk =" . " " . $ESedeProgramaModulo . " " . "ORDER BY nombre_programa ASC";
    }
    $programas = $amd->CargarProgramasPorSedes($where);
    $response = json_encode($programas);
    break;
    //fin case para cargar las sedes en el combobox
  case 'RelacionModuloDocentes':
    $sede = '1';
    if (isset($_POST['Rdocente'])) {
      $Rdocente = $_POST['Rdocente'];
    }
    if (isset($_POST['Rprograma'])) {
      $Rprograma = $_POST['Rprograma'];
    }
    if (isset($_POST['Rsede'])) {
      $Rsede = $_POST['Rsede'];
    }

    $tablemodulos = $amd->BuscarModulos($Rprograma);

    $rowmodulosdocentes = $amd->BuscarModulosAsignados($Rdocente, $Rsede, $Rprograma);

    $asignados = array();
    $noasignados = array();
    foreach ($tablemodulos as $datarowmenu => $datamd) {
      array_push(
        $noasignados,
        array(
          'nombre_modulo' => $datamd['nombre'],
          'id_modulo' => $datamd['cod'],
          'codmodulo' => $datamd['codmodulo']
        )
      );
    }
    foreach ($rowmodulosdocentes as $data) {
      array_push(
        $asignados,
        array(
          'id_modulo_mdfk' => $data['id_modulo_mdfk'],
          'nombre_modulo' => $data['nombre'],
          'id_modulo' => $data['cod'],
          'codmodulo' => $data['codmodulo']
        )
      );
    }
    $response = json_encode(array("success" => true, 'asignados' => $asignados, 'noasignados' => $noasignados));
    break;
    //case para asignar modulos a los docentes
  case 'RegistroAsignarModuloDocentes':

    $arrMod = explode(',', $modulo);
    $timestamp = date("Y-m-d-H-i-s");
    if (count($arrMod) > 0) {
      for ($i = 0; $i < count($arrMod); $i++) {

        $validar = $amd->ValidarRegistros($arrMod[$i], $docentes, $programa, $sede);
        //$Informacion = $amd->ConsultaExterna($id);
        if ($validar == '') {

          $query = $amd->RegistroAsignarModuloDocentes($docentes, $arrMod[$i], $sede, $programa, $timestamp);
          //$id_docentemodulo = $query['id_docentemodulo'];
        } else {
          $id = $validar['id_docentemodulo'];
          //foreach($Informacion as $datos){
          $amd->ActualizarInfo($id, $arrMod[$i]);
          $response = json_encode(array("success" => false, "mensaje" => "Esté docente, ya tiene a esté módulo asignado."));
          //}
        }
      }
      $response = json_encode(array("success" => true, "mensaje" => "Módulos cargados correctamente"));
    } else {
      $response = json_encode(array("success" => false, "mensaje" => "Por favor seleccione por lo menos un módulo"));
    }
    break;
    //fin case para asignar modulos a los docentes


    //case para el listado de los docentes habilitados
  case 'ListarDocentes':
    $est = $amd->ListarDocentes();
    $lista = array();
    foreach ($est as $data) {
      array_push(
        $lista,
        array(
          'id_docente_mdfk' => $data['id_docente'],
          'nombre_docente' => $data['nombre_docente'],
          'apellido_docente' => $data['apellido_docente'],
          'email_docente' => $data['email_docente'],
          'telefono_docente' => $data['telefono_docente'],
          'cedula_docente' => $data['cedula_docente']
        )
      );
    }
    if (count($lista) != 0) {
      $response = json_encode(array("success" => true, 'lista' => $lista));
    } else {
      $response = json_encode(array("success" => false, 'mensaje' => "No se encontraron docentes"));
    }

    break;
    //fin case para el listado de los docentes habilitados
    //case para cargar módulos habilitados
  case 'CargarModulos':
    $table = $amd->CargarModulos();
    $response = json_encode($table);
    break;
    //fin case para cargar módulos habilitados
    //case para actualizar info de los módulos asignados a los docentes
  case 'ActualizarInfoModulosDocentes':

    $ValidarModulosAsignados = $amd->ValidarRegistrosActualizar($EidModulo, $EidDocente, $Esedes, $Eprogramas);
    $id_docentemodulo = $ValidarModulosAsignados['id_docentemodulo'];
    if ($id_docentemodulo == $EcodigoModuloDocente) {
      $query = $amd->ActualizarInfoModulosDocentes($EcodigoModuloDocente, $EidDocente, $EidModulo, $Esedes, $Eprogramas, $EestadoModuloDocentes);
      if ($query) {
        $response = json_encode(array("success" => true));
      } else {
        $response = json_encode(array("success" => false, "mensaje" => "No se ha podido actualizar la información."));
      }
    } else {
      if ($ValidarModulosAsignados == '') {
        $query = $amd->ActualizarInfoModulosDocentes($EcodigoModuloDocente, $EidDocente, $EidModulo, $Esedes, $Eprogramas, $EestadoModuloDocentes);
        if ($query) {
          $response = json_encode(array("success" => true));
        } else {
          $response = json_encode(array("success" => false, "mensaje" => "No se ha podido actualizar la información."));
        }
      } else {
        $response = json_encode(array("success" => false, "mensaje" => "El módulo que intenta cambiar, ya está asignado a este docente."));
      }
    }
    break;
    //fin case para actualizar info de los módulos asignados a los docentes
    //case editar estado los modulos asignados a los docentes
  case 'EditarEstadoModuloDocentes':
    $query = $amd->EditarEstadoModuloDocentes($codusuario, $estado);
    if ($query) {
      $response = json_encode(array("success" => true));
    } else {
      $response = json_encode(array("success" => false, "mensaje" => "No se ha podido actualizar la información. Por favor intentelo de nuevo"));
    }
    break;
    //fin case editar estado asignados a los docentes
    //case para cargar progrmas 
  case 'CargarProgramas':
    $programas = $amd->CargarProgramas();
    $response = json_encode($programas);
    break;
    //fin case para cargar progrmas 

    //case para cargar los modulos pertenecientes a un programa
  case 'BuscarModulos':
    $modulos = $amd->BuscarModulos($EPrograma);
    $response = json_encode($modulos);
    break;
    //fin case para cargar los modulos pertenecientes a un programa
}
echo $response;
