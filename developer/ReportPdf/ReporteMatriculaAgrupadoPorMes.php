<?php
date_default_timezone_set("America/Bogota");
include '../Config/config.php';
include '../../class/fpdf/fpdf.php';
$db = new PDO(connstring, user, pass);
if(isset($_POST['periodoia'])){     $periodoi=$_POST['periodoia'];}
if(isset($_POST['periodofa'])){     $periodof=$_POST['periodofa'];}

$archivo= basename($_SERVER['PHP_SELF'],'.php');

$query=$db->prepare("SELECT id_reporte,
                    codigo_reporte,
                    nombre_reporte,
                    nombre_archivo,
                    id_version_reportefk,
                    nombre_version_reporte,
                    fecha_version_reporte,
                    id_plantelfk,
                    nombre_plantel
                    FROM reporte r
                    INNER JOIN version_reporte vr ON r.id_version_reportefk=vr.id_version_reporte
                    INNER JOIN plantel  p ON r.id_plantelfk=p.id_plantel
                    WHERE nombre_archivo =:nombre_archivo");
                    $query->bindValue(':nombre_archivo', $archivo, PDO::PARAM_STR);
 $query->execute();
 $fila = $query->fetch();
 $titulo=$fila['nombre_plantel'];
 $tituloReporte=$fila['nombre_reporte'];
 $CodigoReporte=$fila['codigo_reporte'];
 $FechaVigencia=$fila['fecha_version_reporte'];
 $VersionReporte=$fila['nombre_version_reporte'];

 $query = $db->prepare(
            "SELECT id_matricula,
            id_matricula_inscripcionfk,
            folio,
            id_periodo_inscripcionfk,
            periodo,
            id_sede_inscripcionfk,
            nombre_sede,
            COUNT(*) AS cantidad        
            FROM matricula m
                 INNER JOIN inscripcion i 	       ON m.id_matricula_inscripcionfk=i.id_inscripcion
                 INNER JOIN periodo p 	       ON i.id_periodo_inscripcionfk=p.id_periodo
                 INNER JOIN sede    s 	       ON i.id_sede_inscripcionfk=s.id_sede
                 WHERE id_periodo_inscripcionfk>=:periodoi AND  id_periodo_inscripcionfk<=:periodof    
                 GROUP BY id_periodo_inscripcionfk
                 ORDER BY id_periodo_inscripcionfk ASC");
                    $query->bindValue(':periodoi', $periodoi, PDO::PARAM_INT);
                    $query->bindValue(':periodof', $periodof, PDO::PARAM_INT);
                    $query->execute();
      
    
    
    class PDF extends FPDF
    {
    // Cabecera de página
    function Header()
    {
      $this->Cell(40,24, $this->Image('../../assets/img/logo-system.png',20,11,21),1,0,'C');
       $this->SetFont('Arial','B',10);
       $this->Cell(160,7, $GLOBALS['titulo'], 1,0,'C');
       $this->SetFont('Arial','B',10);
       $this->Ln(7);
       $this->Cell(40);
       $this->Cell(150,7, utf8_decode($GLOBALS['tituloReporte']) ,1,0,'C');
       $this->Ln(7);
       $this->Cell(40);
       $this->Cell(40,7,utf8_decode('Código:'.$GLOBALS['CodigoReporte']),1,0,'C');
       $this->Cell(40,7,utf8_decode('Fecha Vigencia:'.$GLOBALS['FechaVigencia']),1,0,'L');
       $this->Cell(30,7,'PAG '.$this->PageNo().'/{nb}',1,0,'C');
       $this->Ln(15);
    
    }
    
 

    // Pie de página
    function Footer()
    {
          // Posición: a 1,5 cm del final
        $this->SetY(-15);
        // Arial italic 8
        $this->SetFont('Arial','I',10);
        $this->Cell(30,12,  date('m-d-Y h:i:s a', time()),'T',0,'C');
        $this->Cell(150,12, utf8_decode('SIIGA Sistema Integral Gestión Académica'),'T',0,'C');
        $this->Cell(0,12,'Page '.$this->PageNo().'/{nb}','T',0,'C');
      
    }
    }
    
    // Creación del objeto de la clase heredada
    $pdf = new PDF();
    $pdf->AliasNbPages();
    $pdf->AddPage();
    $pdf->SetFont('Arial','',8);
    $pdf->SetFillColor(192,192,192); 
    $pdf->Ln(5);
    $pdf->Cell(20,5, 'No', 1,0, 'L', 'true');
    $pdf->Cell(70,5, 'SEDE', 1,0,'L', 'true');
    $pdf->Cell(50,5, utf8_decode('PÉRIODO'), 1,0,'L', 'true');
    $pdf->Cell(50,5, utf8_decode('CANTIDAD'), 1,0,'C', 'true');
      
    
    $pdf->Ln(5);
    
    $j=1;
    $total=0;
    if (!$query->rowCount() == 0){
        while ($fila = $query->fetch()){
               $pdf->Cell(20, 5,($j), 1,0);
               $pdf->Cell(70, 5,utf8_decode((trim($fila['nombre_sede']))), 1);
               $pdf->Cell(50, 5,utf8_decode((trim($fila['periodo']))), 1);
               $pdf->Cell(50, 5,utf8_decode((trim($fila['cantidad']))), 1,0,'C');
               $pdf->Ln(5);
              $total+=$fila['cantidad'];
          $j++;
        }
        $pdf->Cell(90);
        $pdf->Cell(50,5, utf8_decode('TOTALES'), 1,0,'L', 'true');
        $pdf->Cell(50, 5,$total, 1,0,'C');
    
    }
    $pdf->Output('ReporteMatriculaPorMes'.'_'. date('m-d-Y h:i:s a', time()).'.pdf','D');
      
?>