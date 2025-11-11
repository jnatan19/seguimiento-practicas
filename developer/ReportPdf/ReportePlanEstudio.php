<?php
date_default_timezone_set("America/Bogota");
header('content-type: application/json; charset=utf-8');
include '../../class/fpdf/fpdf.php';
require($_SERVER['DOCUMENT_ROOT'].'/'.'developer/Models/ReporteAplicacion.php');
$Reporte = new ReporteAplicacion(); 

if(isset($_POST['sedepe'])){  $idsede=$_POST['sedepe'];}
if(isset($_POST['programape'])){  $idprograma=$_POST['programape'];}
$archivo= basename($_SERVER['PHP_SELF'],'.php');

$titulo = $Reporte->TituloReporte($archivo);
$nombre_plantel=$titulo['nombre_plantel'];
$codigo_reporte=$titulo['codigo_reporte'];
$nombre_reporte=$titulo['nombre_reporte'];
$version_reporte=$titulo['nombre_version_reporte'];
$fecha_version=$titulo['fecha_version_reporte'];

$resultado=$Reporte->HallarSedePrograma($idsede,$idprograma);
$programa=$resultado['nombre_programa'];
$sede=$resultado['nombre_sede'];
$resolucion=$resultado['resolucion_programa'];
$id_programa=$resultado['id_programa'];

  
 class PDF extends FPDF
     {
                            // Cabecera de página
        function Header()
                      {
                                $this->Cell(40,24, $this->Image('../../assets/img/logo-system.png',20,11,25),1,0,'C');
                                $this->SetFont('Arial','B',10);  
                                $this->Cell(160,7,$GLOBALS['nombre_plantel'],1,0,'C');
                                $this->Cell(40,24, $this->Image('../../assets/img/logo-system.png', 218,11,25),1,0,'C');
                                $this->Ln(7);
                                $this->Cell(40);
                                $this->Cell(160,17,utf8_decode($GLOBALS['nombre_reporte']),1,0,'C');
                                $this->Ln(-7);
                                $this->Cell(240);
                                $this->SetFont('Arial','B',8);
                                $this->Cell(35,7,utf8_decode($GLOBALS['codigo_reporte']),1,0,'C');
                                $this->Ln(7);
                                $this->Cell(240);
                                $this->SetFont('Arial','B',7);
                                $this->Cell(35,10,utf8_decode('Fecha: '.$GLOBALS['fecha_version']),1,0,'C');
                                $this->Ln(10);
                                $this->Cell(240);
                                $this->SetFont('Arial','B',7);
                                $this->Cell(35,7,utf8_decode($GLOBALS['version_reporte']),1,0,'C'); 
                                $this->Ln(10);
                                $this->SetFont('Arial','',10);
                                $this->SetFillColor(192,192,192); 
                                $this->Cell(50,6,  utf8_decode('PROGRAMA ACADÉMICO:'), 1,0, 'L', 'true');
                                $this->Cell(130,6, utf8_decode($GLOBALS['programa']), 1,0, 'L', 'true');
                                $this->Cell(40,6,  utf8_decode('SEDE:'), 1,0, 'L', 'true');
                                $this->Cell(55,6,  utf8_decode($GLOBALS['sede']), 1,0, 'L', 'true');
                                $this->Ln(6);
                                $this->Cell(50,6,  utf8_decode('RESOLUCIÓN:'), 1,0, 'L', 'true');
                                $this->Cell(225,6, utf8_decode($GLOBALS['resolucion']), 1,0, 'L', 'true');
                                $this->Ln(10);
                            
                            
                    }
                            
                            // Pie de página
                            function Footer()
                            {
                                  // Posición: a 1,5 cm del final
                                $this->SetY(-15);
                                // Arial italic 8
                                $this->SetFont('Arial','I',8);
                                $this->Cell(30,12,  date('m-d-Y h:i:s a', time()),'T',0,'C');
                                $this->Cell(230,12, utf8_decode('SIIGA Sistema Integral Gestión Académica'),'T',0,'C');
                                $this->Cell(0,12,'Page '.$this->PageNo().'/{nb}','T',0,'C');
                              
                            }
                            }

                            
                            // Creación del objeto de la clase heredada
                            $pdf = new PDF("L");
                            $pdf->AliasNbPages();
                            $pdf->AddPage();
                            $pdf->SetFillColor(192,192,192); 
                            $pdf->Cell(20,6, 'No', 1,0, 'L', 'true');
                            $pdf->Cell(200,6, 'MODULO', 1,0,'L', 'true');
                            $pdf->Cell(30,6, 'TIPO', 1,0,'L', 'true');
                            $pdf->Cell(25,6, 'INT.HORAS', 1,0,'L', 'true');
                            $pdf->Ln(6);
                            
                            $j=1; $total=0;
                            $pensum=$Reporte->ReportePlanEstudio($idsede,$idprograma);
                            $pdf->SetFont('Arial','',8);
                            if ($pensum!=''){
                              foreach ($pensum as $fila) {
                                       $pdf->Cell(20, 6,($j), 1,0);
                                       $pdf->Cell(200, 6,utf8_decode((trim($fila['nombre_modulo']))), 1);
                                       $pdf->Cell(30, 6,utf8_decode((trim($fila['tipo_modulo']))), 1);
                                       $pdf->Cell(25, 6,utf8_decode((trim($fila['int_horas_pensum']))),1);                                 
                                       $pdf->Ln(6);
                                   $j++;
                                   $total+=$fila['int_horas_pensum'];                                
                            }
                          
                            $pdf->Cell(220);
                            $pdf->Cell(30,6, 'Total Horas', 1,0,'L', 'true');
                            $pdf->Cell(25,6,  $total, 1,0, 'L', 'true');
                            $total=0;
                          }
                      
                           $pdf->Output('ReportePlanEstudio'.'_'. date('m-d-Y h:i:s a', time()).'.pdf','D');
  
?>