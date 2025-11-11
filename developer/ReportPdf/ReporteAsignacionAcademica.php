<?php
//date_default_timezone_set("America/Bogota");
//header('content-type: application/json; charset=utf-8');
require($_SERVER['DOCUMENT_ROOT'].'/'.'developer/Models/ReporteAplicacion.php');
$Reporte = new ReporteAplicacion(); 
require('../../class/fpdf/fpdf.php');
if (isset($_POST['periodoasignacion'])) { $periodo = $_POST['periodoasignacion']; }
$archivo = basename($_SERVER['PHP_SELF'],'.php');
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
        $this->Cell(130, 6, 'MODULO', 1, 0, 'L', 'true');
        $this->Cell(50, 6, 'HORARIO', 1, 0, 'L', 'true');
        $this->Cell(20, 6, 'PERIODO', 1, 0, 'L', 'true');
        $this->Cell(40, 6, 'DOCENTE', 1, 0, 'L', 'true');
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
//funcion para validar si existe cargas en el periodo

$j = 1; $total=0; $grantotal=0;
$conscultasede = $Reporte->ConsultarSede();
foreach ($conscultasede as $valor) {
    $sede = $valor['id_sede'];
    $pdf->SetFillColor(192, 192, 192);
    $query = $Reporte->ReporteAsignacionAcademica($sede, $periodo);
    if (count($query)>0) {
        $pdf->Cell(35, 6, utf8_decode((trim($valor['nombre_sede']))), 1);
        $pdf->Ln();
        foreach ($query as $fila) {
          $pdf->Cell(10, 6, ($j), 1, 0);
          $pdf->Cell(25, 6, utf8_decode((trim($fila['codigo_curso'] . '(' . $fila['cantidad'] . ')'))), 1);
          $pdf->Cell(130, 6, utf8_decode((trim($fila['nombre_modulo']))), 1);
          $pdf->Cell(50, 6, utf8_decode((trim($fila['nombre_horario']) . '/' . $fila['dia_horario'])), 1);
          $pdf->Cell(20, 6, utf8_decode((trim($fila['periodo']))), 1);
          $pdf->Cell(40, 6, utf8_decode((trim($fila['nombre_docente']))), 1);
          $pdf->Ln();
          $total += $fila['cantidad'];
                 
          $j++;
        }
        $pdf->Cell(165);
        $pdf->Cell(70, 6,'Total Estudiantes sede:'.' '.utf8_decode($valor['nombre_sede']), 1);
        $pdf->Cell(40, 6, utf8_decode(($total)), 1);
        $pdf->AddPage();
        $grantotal+=$total;
        $total=0;
            
    }
   

}
$pdf->Cell(165);
$pdf->Cell(70, 6,'Total:', 1);
$pdf->Cell(40, 6, utf8_decode(($grantotal)), 1);
$pdf->Ln();
$pdf->Output('ReporteAsignacionAcademica' . '_' . date('m-d-Y h:i:s a', time()) . '.pdf', 'D');
?>
