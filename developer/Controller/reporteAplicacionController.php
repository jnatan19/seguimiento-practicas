<?php
session_start();
date_default_timezone_set("America/Bogota");
header('content-type: application/json; charset=utf-8');
require('../Models/ReporteAplicacion.php');
//require("../../class/html2pdf_v4.03/html2pdf.class.php");

$Reporte = new ReporteAplicacion();

if (isset($_GET['case'])) {
    $case = $_GET['case'];
}

//variables para generar reporte estudiantes matriculados por entidades de financiacion
if (isset($_POST['entidadF'])) {
    $entidadF = $_POST['entidadF'];
}
if (isset($_POST['programa'])) {
    $programa = $_POST['programa'];
}
if (isset($_POST['periodop'])) {
    $periodop = $_POST['periodop'];
}

if (isset($_POST['periodo'])) {
    $periodo = $_POST['periodo'];
}
if (isset($_POST['medio'])) {
    $medio = $_POST['medio'];
}
if (isset($_POST['periodom'])) {
    $periodom = $_POST['periodom'];
}
if (isset($_POST['periodose'])) {
    $periodose = $_POST['periodose'];
}
if (isset($_POST['periodoa'])) {
    $periodoa = $_POST['periodoa'];
}
if (isset($_POST['asesor'])) {
    $asesor = $_POST['asesor'];
}
if (isset($_POST['periodof'])) {
    $periodof = $_POST['periodof'];
}
if (isset($_POST['periodoi'])) {
    $periodoi = $_POST['periodoi'];
}
if (isset($_POST['sede'])) {
    $sede = $_POST['sede'];
}
//variables para generar reporte estudiantes matriculados por entidades de financiacion
$table = array('data' => array());

switch ($case) {
  case 'CargarEntidadFinanciacion':
        $res = $Reporte->CargarEntidadFinanciacion();
        $json = json_encode($res);
        break;
  
        case 'CargarPrograma':
        $res = $Reporte->CargarPrograma();
        $json = json_encode($res);
        break;
  
        case 'CargarMedio':
        $res = $Reporte->CargarMedio();
        $json = json_encode($res);
        break;
  
        case 'CargarSedes':
        $res = $Reporte->CargarSedes();
        $json = json_encode($res);
        break;

  
        case 'ListarAsesor':
        if (isset($_GET['periodoasesor'])) { $periodo = $_GET['periodoasesor']; }
            $res = $Reporte->ListarAsesor($periodo);
           $json = json_encode($res);
        break;

  
        case 'CargarProgramaSede':
          if (isset($_GET['sede'])) { $sede = $_GET['sede']; }
          $res = $Reporte->CargarProgramaSede($sede);
          $json = json_encode($res);
          break;

       case 'CargarActividad':
            $res = $Reporte->CargarActividad();
            $json = json_encode($res);
            break;


            case 'CargarPeriodos':
                $res = $Reporte->CargarPeriodos();
                $json = json_encode($res);
                break;
 

    


case 'ValidarReporteEntidadFinanciacion':
  if (isset($_POST['entidadF'])) {  $entidadF = $_POST['entidadF'];}
  if (isset($_POST['periodo'])) {   $periodo  = $_POST['periodo'];}

        $res = $Reporte->ValidarReporteEntidadFinanciacion($entidadF, $periodo);
         
          if ($res!=''){
               $json = json_encode(array("success"=>true));
             }else{
              $json = json_encode(array("success"=>false,"mensaje"=>"No se encontro información para el reporte"));
             }         
           
           break;


 case 'CargarPeriodoMatriculaPrograma':
            if (isset($_GET['sedep'])) { $sede = $_GET['sedep']; }
            if (isset($_GET['programap'])) { $programa = $_GET['programap']; }
           
            $res = $Reporte->CargarPeriodoMatriculaPrograma($programa,$sede);
            $json = json_encode($res);    
            break;


case 'CargarPeriodoPorActividad':
              if (isset($_GET['medio'])) { $medio = $_GET['medio']; }              
              $res = $Reporte->CargarPeriodoPorActividad($medio);
              $json = json_encode($res);    
              break;
          
case 'CargarConvenios':
       if (isset($_GET['sede'])) { $sede = $_GET['sede']; }              
                $res = $Reporte->CargarConvenios($sede);
                $json = json_encode($res);    
                break;


case 'ListarDocenteCargaAcademica':
    if (isset($_GET['periodocarga'])) { $periodo = $_GET['periodocarga']; }              
    $res = $Reporte->ListarDocenteCargaAcademica($periodo);
    $json = json_encode($res);    
    break;


case 'ReporteProgramasPorSede':
    if (isset($_POST['sedepe'])) { $sede = $_POST['sedepe']; }              
    $res = $Reporte->ReporteProgramasPorSede($sede);
    $json = json_encode($res);    
    break;


case 'ReporteInventarioPorSede':
    if (isset($_POST['sedeinventario'])) { $sede = $_POST['sedeinventario']; }              
    $res = $Reporte->ReporteInventarioPorSede($sede);
    $json = json_encode($res);    
 

case 'CargarAmbienteSede':
    if (isset($_GET['sede'])) { $sede = $_GET['sede']; }              
    $res = $Reporte->CargarAmbienteSede($sede);
    $json = json_encode($res);    
    break;
    
case 'ReporteInventarioAmbiente':
    if (isset($_POST['sedeambiente'])) { $sede = $_POST['sedeambiente']; }  
    if (isset($_POST['ambiente'])) { $ambiente = $_POST['ambiente']; }      
    $res = $Reporte->ReporteInventarioAmbiente($sede, $ambiente);
    $json = json_encode($res);   
    break;

}


echo $json;
?>
