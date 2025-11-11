<?php
date_default_timezone_set("America/Bogota");
header('content-type: application/json; charset=utf-8');
include '../Config/config.php';
include '../../class/fpdf/fpdf.php';
$db = new PDO(connstring, user, pass);
if(isset($_POST['programasede'])){ $sede=$_POST['programasede'];}
if(isset($_POST['periodop'])){  $periodo=$_POST['periodop'];}
if(isset($_POST['programa'])){  $programa=$_POST['programa'];}
$archivo= basename($_SERVER['PHP_SELF'],'.php');

$check = isset($_POST['ChkPagrupado']) ? "1" : "2";

switch ($check){
    case '1':
        $query = $db->prepare("SELECT id_matricula,
                                id_matricula_inscripcionfk,
                                id_matricula_financiafk,
                                nombre_financia,
                                id_periodo_inscripcionfk,
                                periodo,
                                id_programa_inscripcionfk,
                                nombre_programa,
                                id_sede_inscripcionfk,
                                nombre_sede,
                                 COUNT(*) AS cantidad      
                                        FROM matricula m
                                        INNER JOIN inscripcion i 	       ON m.id_matricula_inscripcionfk=i.id_inscripcion
                                        INNER JOIN tipo_identidad     t    ON i.tipo_identificacionfk=t.id_tipo 
                                        INNER JOIN entidad_financia   e    ON m.id_matricula_financiafk=e.id_financia 
                                        INNER JOIN periodo p 		       ON i.id_periodo_inscripcionfk=p.id_periodo
                                        INNER JOIN sede    s 		       ON i.id_sede_inscripcionfk=s.id_sede
                                        INNER JOIN programa pp             ON i.id_programa_inscripcionfk=pp.id_programa
                                        WHERE id_periodo_inscripcionfk=:periodo                                   
                                        GROUP BY id_periodo_inscripcionfk, id_programa_inscripcionfk
                                        ORDER BY nombre_sede");
                             $query->bindValue(':periodo', $periodo, PDO::PARAM_INT);
                            $query->execute();

                            class PDF extends FPDF
                            {
                            // Cabecera de página
                            function Header()
                            {
                                $this->Cell(40,24, $this->Image('../../assets/img/logo-system.png',20,11,25),1,0,'C');
                                $this->SetFont('Arial','B',10);  
                                $this->Cell(160,7,'INSTITUTO CENTRO DE SISTEMAS S.A.S',1,0,'C');
                                $this->Cell(40,24, $this->Image('../../assets/img/logo-system.png', 218,11,25),1,0,'C');
                                $this->Ln(7);
                                $this->Cell(40);
                                $this->Cell(160,17,utf8_decode('REPORTE MATRICULA AGRUPADOS POR PROGRAMAS ACADÉMICOS'),1,0,'C');
                                $this->Ln(-7);
                                $this->Cell(240);
                                $this->SetFont('Arial','B',8);
                                $this->Cell(35,7,utf8_decode('Código: FO-SE-019'),1,0,'C');
                                $this->Ln(7);
                                $this->Cell(240);
                                $this->SetFont('Arial','B',7);
                                $this->Cell(35,10,utf8_decode('Fecha Vigencia: 16-04-2018'),1,0,'L');
                                $this->Ln(10);
                                $this->Cell(240);
                                $this->SetFont('Arial','B',7);
                                $this->Cell(35,7,utf8_decode('Versión: 1'),1,0,'C'); 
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
                            $pdf->Ln(5);
                            $pdf->Cell(15,5, 'No', 1,0, 'L', 'true');
                            $pdf->Cell(20,5, 'PERIODO', 1,0,'L', 'true');
                            $pdf->Cell(40,5,'SEDE', 1,0,'L', 'true');
                            $pdf->Cell(180,5, 'PROGRAMA', 1,0,'L', 'true');
                            $pdf->Cell(20,5, 'CANTIDAD', 1,0,'L', 'true');
                          
                            
                            $pdf->Ln(5);
                            
                            $j=1; $total=0;
                            if (!$query->rowCount() == 0){
                                while ($fila = $query->fetch()){
                                       $pdf->Cell(15, 5,($j), 1,0);
                                       $pdf->Cell(20, 5,utf8_decode((trim($fila['periodo']))), 1);
                                       $pdf->Cell(40, 5,utf8_decode((trim($fila['nombre_sede']))), 1);
                                       $pdf->Cell(180, 5,utf8_decode((trim($fila['nombre_programa']))), 1);
                                       $pdf->Cell(20, 5,utf8_decode((trim($fila['cantidad']))), 1);                                 
                                       $pdf->Ln(5);
                                       $total=$total+$fila['cantidad'];
                                  $j++;
                                
                            }
                            $pdf->Cell(75);
                            $pdf->Cell(180,5,'TOTAL MATRICULAS', 1,0,'L', 'true');
                            $pdf->Cell(20,5,$total,1,0,'T','true');
                            }

                            $pdf->Output('ReporteMatriculaAgrupadoPrograma'.'_'. date('m-d-Y h:i:s a', time()).'.pdf','D');
        

    break;

    case '2':
        $query = $db->prepare(
            "SELECT id_matricula,
                        id_matricula_inscripcionfk,
                        folio,
                        identificacion,
                        nombre_identidad,
                        nombre_estudiante,
                        apellido_estudiante,
                        email_estudiante,
                        telefono_estudiante,
                        celular_estudiante,
                        id_matricula_financiafk,
                        nombre_financia,
                        id_periodo_inscripcionfk,
                        periodo,
                        id_programa_inscripcionfk,
                        nombre_programa,
                        id_sede_inscripcionfk,
                        nombre_sede        
                        FROM matricula m
                        INNER JOIN inscripcion i 	       ON m.id_matricula_inscripcionfk=i.id_inscripcion
                        INNER JOIN tipo_identidad     t    ON i.tipo_identificacionfk=t.id_tipo 
                        INNER JOIN entidad_financia   e    ON m.id_matricula_financiafk=e.id_financia 
                        INNER JOIN periodo p 		       ON i.id_periodo_inscripcionfk=p.id_periodo
                        INNER JOIN sede    s 		       ON i.id_sede_inscripcionfk=s.id_sede
                        INNER JOIN programa pp             ON i.id_programa_inscripcionfk=pp.id_programa
                        WHERE id_sede_inscripcionfk=:sede AND id_programa_inscripcionfk=:programa AND id_periodo_inscripcionfk=:periodo");
        $query->bindValue(':sede', $sede, PDO::PARAM_INT);
        $query->bindValue(':programa', $programa, PDO::PARAM_INT);
        $query->bindValue(':periodo', $periodo, PDO::PARAM_INT);
        $query->execute();
        $json = json_encode($query);
        
        
        class PDF extends FPDF
        {
        // Cabecera de página
        function Header()
        {
            $this->Cell(40,24, $this->Image('../../assets/img/logo-system.png',20,11,25),1,0,'C');
            $this->SetFont('Arial','B',10);  
            $this->Cell(160,7,'INSTITUTO CENTRO DE SISTEMAS S.A.S',1,0,'C');
            $this->Cell(40,24, $this->Image('../../assets/img/logo-system.png', 218,11,25),1,0,'C');
            $this->Ln(7);
            $this->Cell(40);
            $this->Cell(160,17,utf8_decode('REPORTE MATRICULA POR PROGRAMAS ACADÉMICOS'),1,0,'C');
            $this->Ln(-7);
            $this->Cell(240);
            $this->SetFont('Arial','B',8);
            $this->Cell(35,7,utf8_decode('Código: FO-SE-019'),1,0,'C');
            $this->Ln(7);
            $this->Cell(240);
            $this->SetFont('Arial','B',7);
            $this->Cell(35,10,utf8_decode('Fecha Vigencia: 16-04-2018'),1,0,'L');
            $this->Ln(10);
            $this->Cell(240);
            $this->SetFont('Arial','B',7);
            $this->Cell(35,7,utf8_decode('Versión: 1'),1,0,'C'); 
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
        $pdf->Ln(5);
        $pdf->Cell(10,5, 'No', 1,0, 'L', 'true');
        $pdf->Cell(35,5, 'IDENTIDAD', 1,0,'L', 'true');
        $pdf->Cell(80,5,'NOMBRES Y APELLIDOS', 1,0,'L', 'true');
        $pdf->Cell(100,5, 'PROGRAMA', 1,0,'L', 'true');
        $pdf->Cell(30,5, 'SEDE', 1,0,'L', 'true');
        $pdf->Cell(20,5, utf8_decode('PÉRIODO'), 1,0,'L', 'true');
        
        
        $pdf->Ln(5);
        
        $j=1;
        if (!$query->rowCount() == 0){
            while ($fila = $query->fetch()){
                   $pdf->Cell(10, 5,($j), 1,0);
                   $pdf->Cell(35, 5,utf8_decode((trim($fila['nombre_identidad']).' '.trim($fila['identificacion']))), 1);
                   $pdf->Cell(80,5,utf8_decode((trim($fila['nombre_estudiante']).' '.trim($fila['apellido_estudiante']))), 1);
                   $pdf->Cell(100, 5,utf8_decode((trim($fila['nombre_programa']))), 1);
                   $pdf->Cell(30, 5,utf8_decode((trim($fila['nombre_sede']))), 1);
                   $pdf->Cell(20, 5,utf8_decode((trim($fila['periodo']))), 1);
                   $pdf->Ln(5);
                  
              $j++;
            }
        
        }
        $pdf->Output('ReporteMatriculaPrograma'.'_'. date('m-d-Y h:i:s a', time()).'.pdf','D');
    break;
}


 
?>