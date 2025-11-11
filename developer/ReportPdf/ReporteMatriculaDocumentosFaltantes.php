<?php
include '../Config/config.php';
include '../../class/fpdf/fpdf.php';
$db = new PDO(connstring, user, pass);

if(isset($_POST['periodo_documento'])){  $periodo=$_POST['periodo_documento'];}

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

 $query = $db->prepare("SELECT id_matricula,
 id_matricula_inscripcionfk,
 id_periodo_inscripcionfk,
 periodo,
 tipo_identificacionfk,
 nombre_identidad,
 identificacion,
 apellido_estudiante,
 nombre_estudiante,
 celular_estudiante,
 telefono_estudiante,
 email_estudiante,       
 folio,
 fecha_registra_matricula,
 IF (doc_diploma='true', 'E.A','P.E') AS doc_diploma,
 IF (doc_cedula='true', 'E.A','P.E') AS doc_cedula,  
 IF (doc_ti='true', 'E.A','P.E') AS doc_ti,    
 IF (doc_acta='true', 'E.A','P.E') AS doc_acta,      
 IF (doc_certificado='true', 'E.A','P.E') AS doc_certificado
 FROM matricula m
 INNER JOIN inscripcion i
 ON m.id_matricula_inscripcionfk=i.id_inscripcion
 INNER JOIN tipo_identidad ti ON i.tipo_identificacionfk=ti.id_tipo
 INNER JOIN periodo p ON i.id_periodo_inscripcionfk=p.id_periodo
 WHERE (id_periodo_inscripcionfk=:periodo) AND( doc_diploma='false' OR doc_cedula='false' OR doc_ti='false' OR doc_acta='false' OR doc_certificado='false')
 ORDER BY apellido_estudiante ASC
");
    $query->bindValue(':periodo',$periodo, PDO::PARAM_INT);
    $query->execute();



class PDF extends FPDF
{
// Cabecera de página
function Header()
{
      $this->Cell(40,24, $this->Image('../../assets/img/logo-system.png',20,11,25),1,0,'C');
    $this->SetFont('Arial','B',10);  
    $this->Cell(160,7, $GLOBALS['titulo'], 1,0,'C');
    $this->Cell(40,24, $this->Image('../../assets/img/logo-system.png', 218,11,25),1,0,'C');
    $this->Ln(7);
    $this->Cell(40);
    $this->Cell(160,17, utf8_decode($GLOBALS['tituloReporte']) ,1,0,'C');
    $this->Ln(-7);
    $this->Cell(240);
    $this->SetFont('Arial','B',8);
    $this->Cell(35,7,utf8_decode('Código:'.$GLOBALS['CodigoReporte']),1,0,'C');
    $this->Ln(7);
    $this->Cell(240);
    $this->SetFont('Arial','B',7);
    $this->Cell(35,10,utf8_decode('Fecha Vigencia:'.$GLOBALS['FechaVigencia']),1,0,'L');
    $this->Ln(10);
    $this->Cell(240);
    $this->SetFont('Arial','B',7);
    $this->Cell(35,7,utf8_decode('Versión:'.$GLOBALS['VersionReporte']),1,0,'C'); 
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
$pdf->SetFont('Arial','',8);
$pdf->SetFillColor(192,192,192); 
$pdf->Ln(10);
$pdf->Cell(15);
$pdf->Cell(25,5, 'INDICADOR', 1,0, 'L', 'true');
$pdf->Cell(70,5, 'P.E (Por entregar). E.A (Entregado adminsiones)', 1,0, 'L', 'true');
$pdf->Ln(5);
$pdf->Cell(15,5, 'No', 1,0, 'L', 'true');
$pdf->Cell(25,5, 'IDENTIDAD', 1,0,'L', 'true');
$pdf->Cell(70,5,'APELLIDOS Y APELLIDOS', 1,0,'L', 'true');
$pdf->Cell(25,5, 'CELULAR', 1,0,'L', 'true');
$pdf->Cell(30,5, 'DIPLOMA', 1,0,'L', 'true','C');
$pdf->Cell(30,5, 'ACTA', 1,0,'L', 'true','C');
$pdf->Cell(30,5, 'D.IDENTIFICACION', 1,0,'L', 'true','C');
$pdf->Cell(30,5, 'C.ESTUDIO', 1,0,'L','true','C');
$pdf->Cell(20,5, utf8_decode('PÉRIODO'), 1,0,'L', 'true');


$pdf->Ln(5);

$j=1;
if (!$query->rowCount() == 0){
while ($fila = $query->fetch()){
$pdf->Cell(15,5,($j), 1,0);
$pdf->Cell(25,5,utf8_decode((trim($fila['nombre_identidad']).' '.trim($fila['identificacion']))), 1);
$pdf->Cell(70,5,utf8_decode((trim($fila['apellido_estudiante']).' '.trim($fila['nombre_estudiante']))), 1);
$pdf->Cell(25,5,utf8_decode((trim($fila['celular_estudiante']))), 1);
$pdf->Cell(30,5,utf8_decode((trim($fila['doc_diploma']))), 1,0, 'C');
$pdf->Cell(30,5,utf8_decode((trim($fila['doc_acta']))), 1,0,'C');
$pdf->Cell(30,5,utf8_decode((trim($fila['doc_cedula']))), 1,0,'C');
$pdf->Cell(30,5,utf8_decode((trim($fila['doc_certificado']))), 1,0,'C');
$pdf->Cell(20,5,utf8_decode((trim($fila['periodo']))), 1);
$pdf->Ln(5);

$j++;
}

}
$pdf->Output('ReporteMatriculaDocumentosFaltantes'.'_'. date('m-d-Y h:i:s a', time()).'.pdf','D');

    

      
?>