<?php 
require_once('../Config/PDOconn.php');
$db= new PDO(connstring,user,pass);
$txtsede      = $_POST['txtsede'];
$txtperiodo   = $_POST['txtperiodo'];
$txtprograma  = $_POST['txtprograma'];
$txthorario   = $_POST['txthorario'];

///consulta de estudiantes inscripiciones ////
$query = $db->prepare("SELECT id_matricula_inscripcionfk,
       id_matricula,
       folio,
       identificacion,
       tipo_identificacionfk,
       nombre_identidad,
       nombre_estudiante,
       apellido_estudiante,
       telefono_estudiante,
       email_estudiante,
       celular_estudiante,
       id_matricula_financiafk,
       nombre_financia,
       modo_pago,
       ticket_numero,
       valor_pago,
       doc_diploma,
       doc_cedula,
       doc_ti,
       doc_acta,
       doc_certificado,
       usuario_registra_matricula,
       fecha_registra_matricula,
       estado_matricula,
       id_periodo_inscripcionfk,
       periodo,
       id_sede_inscripcionfk,
       nombre_sede,
       id_programa_inscripcionfk,
       nombre_programa,
       id_horario_inscripcionfk,
       nombre_horario,
       dia_horario,
       id_medio_inscripcionfk,
       origen_medio,
       nombre_medio     
       FROM matricula m
       INNER JOIN entidad_financia ef ON m.id_matricula_financiafk=ef.id_financia
       INNER JOIN inscripcion      i  ON m.id_matricula_inscripcionfk=i.id_inscripcion   
       INNER JOIN tipo_identidad   ti ON i.tipo_identificacionfk=ti.id_tipo 
       INNER JOIN periodo          p  ON i.id_periodo_inscripcionfk=p.id_periodo  
       INNER JOIN sede             s  ON i.id_sede_inscripcionfk=s.id_sede       
       INNER JOIN programa         pr ON i.id_programa_inscripcionfk=pr.id_programa  
       INNER JOIN horario          h  ON i.id_horario_inscripcionfk=h.id_horario
       INNER JOIN medio_entrada    me ON i.id_medio_inscripcionfk=me.id_medio
       WHERE id_sede_inscripcionfk:sede AND  id_periodo_inscripcionfk:periodo AND id_programa_inscripcionfk:programa AND id_horario_inscripcionfk=programa ORDER BY nombre_estudiante ASC");
$query->bindValue(':sede', $txtsede, PDO::PARAM_INT);
$query->bindValue(':periodo', $txtperiodo, PDO::PARAM_INT);
$query->bindValue(':programa', $txtprograma, PDO::PARAM_INT);
$query->bindValue(':horario', $txthorario, PDO::PARAM_INT);
$query->execute();
////consulta de estudiantes matriculados en un programa ////
?>

<div class="row">
    <div class="col-md-12">
        <?php 
if (!$query->rowCount() == 0){?>
        <table class="table table-hover table-striped table-condesed">
       
            <?php
 ?>
            <?php while ($row = $query->fetch()){?>
                 <tbody class="buscar">
                <tr>
                  <td>$row['identificacion']</td>
 
               </tr>
            </tbody>
            <?php    }       
} 
else 
{
    echo '<div style="top:150px" class="col-md-12 text-center">¡No hay resultados!</div>';
}
?>
        </table>
    </div>
</div>
</div>

