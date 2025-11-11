<?php
date_default_timezone_set("America/Bogota");
include '../../class/fpdf/fpdf.php';
header('content-type: application/json; charset=utf-8');
require($_SERVER['DOCUMENT_ROOT'].'/'.'developer/Models/ReporteAplicacion.php');
$Reporte = new ReporteAplicacion(); 


if (isset($_POST['sedeambiente'])) { $sede = $_POST['sedeambiente']; }
if (isset($_POST['ambiente'])) { $ambiente = $_POST['ambiente']; }
$archivo = basename($_SERVER['PHP_SELF'], '.php');
$titulo = $Reporte->TituloReporte($archivo);
$codigo_reporte=$titulo['codigo_reporte'];
$nombre_plantel=$titulo['nombre_plantel'];
$nombre_reporte=$titulo['nombre_reporte'];
$version_reporte=$titulo['nombre_version_reporte'];
$fecha_version=$titulo['fecha_version_reporte'];

class PDF extends FPDF
{
    // Cabecera de página
    function Header()
    {
        $this->Cell(40, 24, $this->Image('../../assets/img/logo-system.png', 20, 11, 25), 1, 0, 'C');
        $this->SetFont('Arial', 'B', 10);
        $this->Cell(160, 7, utf8_decode($GLOBALS['nombre_plantel']), 1, 0, 'C');
        $this->Cell(40, 24, $this->Image('../../assets/img/logo-system.png', 218, 11, 25), 1, 0, 'C');
        $this->Ln(7);
        $this->Cell(40);
        $this->Cell(160, 17, utf8_decode($GLOBALS['nombre_reporte']), 1, 0, 'C');
        $this->Ln(-7);
        $this->Cell(240);
        $this->SetFont('Arial', 'B', 8);
        $this->Cell(35, 7, utf8_decode('Código:'.$GLOBALS['codigo_reporte']), 1, 0, 'C');
        $this->Ln(7);
        $this->Cell(240);
        $this->SetFont('Arial', 'B', 7);
        $this->Cell(35, 10, utf8_decode('Vigencia:'.$GLOBALS['fecha_version']), 1, 0, 'C');
        $this->Ln(10);
        $this->Cell(240);
        $this->SetFont('Arial', 'B', 8);
        $this->Cell(35, 7, utf8_decode($GLOBALS['version_reporte']), 1, 0, 'C');
        $this->SetFillColor(192, 192, 192);
        $this->Ln(12);
        $this->Cell(150);
        $this->Cell(40,6, utf8_decode('Características'), 1,0,'C','true' );
        $this->Ln();
        $this->Cell(10,12, 'No', 1,0, 'C', 'true');
        $this->Cell(90,12, 'Elemento', 1,0,'C', 'true');
        $this->Cell(50,12, 'Ambiente', 1,0,'C', 'true');
        $this->Cell(20,6, utf8_decode('Funcional'), 1,0,'C','true' );
        $this->Cell(20,6, utf8_decode('Fisica'), 1,0,'C','true' );
        $this->Ln(6);
        $this->Cell(150);
        $this->Cell(20,6, 'Estado', 1,0,'C','true' );
        $this->Cell(20,6, 'Estado', 1,0,'C','true' );                           
        $this->Cell(30,6, utf8_decode('Tipo Recurso'), 1,0,'C', 'true');
        $this->Cell(35,6, utf8_decode('Sede'), 1,0,'C', 'true');
        $this->Cell(20,6, utf8_decode('Cantidad'), 1,0,'C', 'true');
        $this->Ln(6);
      }

    // Pie de página
    function Footer()
    {
        // Posición: a 1,5 cm del final
        $this->SetY(-15);
        // Arial italic 8
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(30, 12,  date('m-d-Y h:i:s a', time()), 'T', 0, 'C');
        $this->Cell(230, 12, utf8_decode('SIIGA Sistema Integral Gestión Académica'), 'T', 0, 'C');
        $this->Cell(0, 12, 'Page ' . $this->PageNo() . '/{nb}', 'T', 0, 'C');
    }
}

// Creación del objeto de la clase heredada
$pdf = new PDF("L");
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 8);

//funcion para validar si existe cargas en el periodo
$j = 1; $total=0; 

$query = $Reporte->ReporteInventarioAmbiente($sede,$ambiente);
    if (count($query)>0) {
         foreach ($query as $fila) {
          $pdf->Cell(10, 8, ($j), 1, 0);
          $pdf->Cell(90, 8, utf8_decode((trim($fila['nombre_elemento']))), 1);
          $pdf->Cell(50, 8, utf8_decode((trim($fila['nombre_ambiente']))), 1);
          $pdf->Cell(20, 8, utf8_decode((trim(strtoupper($fila['infra_cfuncional'])))), 1,0,'C');   
          $pdf->Cell(20, 8, utf8_decode((trim(strtoupper($fila['infra_cfisica'])))), 1,0,'C'); 
          $pdf->Cell(30, 8, utf8_decode((trim(strtoupper($fila['infra_tipo_recurso'])))), 1,0,'C'); 
          $pdf->Cell(35, 8, utf8_decode((trim($fila['nombre_sede']))), 1,0,'C');   
          $pdf->Cell(20, 8, utf8_decode((trim($fila['cantidad']))), 1,0,'C');    
          $pdf->Ln();  
          $total += $fila['cantidad'];                 
          $j++;
        }
        $pdf->Cell(190);
        $pdf->SetFont('Arial', 'B', 8);
        $pdf->Cell(65, 8,'TOTAL INVENTARIO:', 1);
        $pdf->Cell(20, 8, utf8_decode(($total)), 1,0,'C');
                 
    }
   
$pdf->Output('ReporteInventarioSede' . '_' . date('m-d-Y h:i:s a', time()) . '.pdf', 'D');




