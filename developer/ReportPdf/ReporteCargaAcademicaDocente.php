<?php
require '../../class/fpdf/fpdf.php';
require($_SERVER['DOCUMENT_ROOT'].'/'.'developer/Models/ReporteAplicacion.php');

$Reporte = new ReporteAplicacion(); 


if (isset($_POST['periodocarga'])) { $periodo = $_POST['periodocarga']; }
if (isset($_POST['docentecarga'])) { $docente = $_POST['docentecarga']; }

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
        $this->SetFont('Arial', 'B', 7);
        $this->Cell(35, 7, utf8_decode($GLOBALS['version_reporte']), 1, 0, 'C');
        $this->SetFillColor(192, 192, 192);
        $this->Ln(10);
        $this->Cell(10, 6, 'No', 1, 0, 'L', 'true');
        $this->Cell(25, 6, 'CURSO', 1, 0, 'L', 'true');
        $this->Cell(110, 6, 'MODULO', 1, 0, 'L', 'true');
        $this->Cell(60, 6, 'HORARIO', 1, 0, 'L', 'true');
        $this->Cell(15, 6, 'PERIODO', 1, 0, 'L', 'true');
        $this->Cell(55, 6, 'DOCENTE', 1, 0, 'L', 'true');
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
$pdf->SetFont('Arial', '', 7);


$j = 1; 

    $query = $Reporte->ListarCargaAcademicaDocente($periodo, $docente);
    if (count($query)>0) {
         foreach ($query as $fila) {
          $pdf->Cell(10, 6, ($j), 1, 0);
          $pdf->Cell(25, 6, utf8_decode((trim($fila['codigo_curso'] . '(' . $fila['cantidad'] . ')'))), 1);
          $pdf->Cell(110, 6, utf8_decode((trim($fila['nombre_modulo']))), 1);
          $pdf->Cell(60, 6, utf8_decode((trim($fila['nombre_horario']) . '/' . $fila['dia_horario'].'/'.$fila['nombre_sede'])), 1);
          $pdf->Cell(15, 6, utf8_decode((trim($fila['periodo']))), 1);
          $pdf->Cell(55, 6, utf8_decode((trim($fila['apellido_docente'].' '.$fila['nombre_docente']))), 1);
          $pdf->Ln();
                         
          $j++;
        }
      
    }

$pdf->Output('ReporteCargaAcademicaDocente' . '_' . date('m-d-Y h:i:s a', time()) . '.pdf', 'D');

?>




