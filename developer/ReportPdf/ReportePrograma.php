<?php
date_default_timezone_set("America/Bogota");
header('content-type: application/json; charset=utf-8');
include '../../class/fpdf/fpdf.php';
require($_SERVER['DOCUMENT_ROOT'].'/'.'developer/Models/ReporteAplicacion.php');
$Reporte = new ReporteAplicacion(); 

if(isset($_POST['sedep'])){  $sede=$_POST['sedep'];}

$archivo= basename($_SERVER['PHP_SELF'],'.php');

$titulo = $Reporte->TituloReporte($archivo);
$nombre_plantel=$titulo['nombre_plantel'];
$codigo_reporte=$titulo['codigo_reporte'];
$nombre_reporte=$titulo['nombre_reporte'];
$version_reporte=$titulo['nombre_version_reporte'];
$fecha_version=$titulo['fecha_version_reporte'];

  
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
                                $this->SetFont('Arial','',7);
                                $this->Cell(35,7,utf8_decode($GLOBALS['version_reporte']),1,0,'C'); 
                                $this->Ln(10);
                                $this->SetFillColor(192,192,192); 
                                $this->Cell(150);
                                $this->Cell(94,6, utf8_decode('Duración del Programa/Practicas Empresarial/Diplomados/Seminarios'), 1,0,'C','true' );
                                $this->Ln(6);
                                $this->Cell(10,12, 'No', 1,0, 'C', 'true');
                                $this->Cell(100,12, 'PROGRAMA', 1,0,'L', 'true');
                                $this->Cell(40,12, 'AREA', 1,0,'L', 'true');
    
                                $this->Cell(15,6, utf8_decode('Duración'), 1,0,'C','true' );
                                $this->Cell(17,6, utf8_decode('Práctica'), 1,0,'C','true' );
                                $this->Cell(15,6, utf8_decode('Módulos'), 1,0,'C','true' );
                                $this->Cell(17,6, utf8_decode('Realiza'), 1,0,'C','true' );
                                $this->Cell(15,6, utf8_decode('Módulos'), 1,0,'C','true' );
                                $this->Cell(15,6, utf8_decode('Cantidad'), 1,0,'C','true' );
                           
                                $this->Ln(6);
                                $this->Cell(150);
                                $this->Cell(15,6, 'Meses', 1,0,'C','true' );
                                $this->Cell(17,6, 'Empresarial', 1,0,'C','true' );                           
                                $this->Cell(15,6, utf8_decode('Práctica'), 1,0,'C', 'true');
                                $this->Cell(17,6, utf8_decode('Diplomado'), 1,0,'C', 'true');
                                $this->Cell(15,6, 'Diplomado', 1,0,'L', 'true');
                                $this->Cell(15,6, utf8_decode('Seminarios'), 1,0,'C', 'true');
                                $this->Cell(30,6, utf8_decode('Sede'), 1,0,'C', 'true');
                                $this->Ln(6);
                              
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
                           
                           
                            $j=1; $total=0;
                            $programa=$Reporte->ReporteProgramasPorSede($sede);
                            if ($programa!=''){
                              foreach ($programa as $fila) {
                                       $pdf->Cell(10, 6,($j), 1,0);
                                       $pdf->Cell(100, 6,utf8_decode((trim($fila['nombre_programa']))), 1);
                                       $pdf->Cell(40, 6,utf8_decode((trim($fila['nombre_area']))), 1);
                                       $pdf->Cell(15, 6,utf8_decode((trim($fila['numero_meses']))),1,0,'C');                                 
                                       $pdf->Cell(17, 6,utf8_decode(((strtoupper($fila['realiza_practica'])))),1,0,'C');  
                                       $pdf->Cell(15, 6,utf8_decode((trim($fila['cantidad_practica']))), 1,0,'C');
                                       $pdf->Cell(17, 6,utf8_decode((strtoupper($fila['realiza_diplomado']))),1,0,'C');     
                                       $pdf->Cell(15, 6,utf8_decode((strtoupper($fila['cantidad_diplomado']))),1,0,'C');                                
                                       $pdf->Cell(15, 6,utf8_decode((strtoupper($fila['cantidad_seminario']))),1,0,'C');                                
                                       $pdf->Cell(30, 6,utf8_decode((strtoupper($fila['nombre_sede']))),1,0,'C');                  
                                       $pdf->Ln(6);
                                       $j++;
                                                        
                            }
                          

                          }
                      
                           $pdf->Output('ReportePrograma'.'_'. date('m-d-Y h:i:s a', time()).'.pdf','D');
  
?>