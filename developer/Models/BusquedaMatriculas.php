<?php 
require_once('../Config/PDOconn.php');
$db= new PDO(connstring,user,pass);
$valor=strtoupper($_POST['b']);

function resaltar($string, $frase, $taga = '<span style="background-color:#ffcc00;">', $tagb = '</span>')
{
return ($string !== '' && $frase !== '')
? preg_replace('/('.preg_quote($frase, '/').')/i'.('true' ? 'u' : ''), $taga.'\\1'.$tagb, $string)
: $string;
}


///consulta de estudiantes inscripiciones ////
$query = $db->prepare("SELECT id_matricula_inscripcionfk,
                              id_matricula,
                              folio,
                              identificacion,
                              tipo_identificacionfk,
                              nombre_identidad,
                              nombre_estudiante,
                              apellido_estudiante,
                              email_estudiante,
                              celular_estudiante,
                              id_matricula_financiafk,
                              usuario_registra_matricula,
                              fecha_registra_matricula,
                              estado_matricula,
                              id_periodo_inscripcionfk,
                              periodo,
                              id_sede_inscripcionfk,
                              nombre_sede,
                              id_programa_inscripcionfk,
                              nombre_programa,
                              codigo_programa,
                              id_horario_inscripcionfk,
                              nombre_horario,
                              dia_horario,
                              id_medio_inscripcionfk,
                              origen_medio,
                              id_convenio_inscripcionfk,
                              descripcion_convenio,
                              id_cursofk,
                              codigo_curso,
                              estado_registro AS valor_registro,
                             CASE  
                                 WHEN estado_registro='2'  THEN 'MATRICULADO' 
                                 WHEN estado_registro='3'  THEN 'APLAZADO'   
                                 WHEN estado_registro='4'  THEN 'MATRICULA CONGELADA'   
                                 WHEN  estado_registro='5' THEN 'EGRESADO'     
                                 WHEN  estado_registro='6' THEN 'RETIRADO'                             
                            END AS estado_registro      
                                   FROM matricula m
                                   INNER JOIN entidad_financia ef ON m.id_matricula_financiafk=ef.id_financia
                                   INNER JOIN inscripcion      i  ON m.id_matricula_inscripcionfk=i.id_inscripcion   
                                   INNER JOIN tipo_identidad   ti ON i.tipo_identificacionfk=ti.id_tipo 
                                   INNER JOIN periodo          p  ON i.id_periodo_inscripcionfk=p.id_periodo  
                                   INNER JOIN sede             s  ON i.id_sede_inscripcionfk=s.id_sede       
                                   INNER JOIN programa         pr ON i.id_programa_inscripcionfk=pr.id_programa  
                                   INNER JOIN horario          h  ON i.id_horario_inscripcionfk=h.id_horario
                                   INNER JOIN medio_entrada    me ON i.id_medio_inscripcionfk=me.id_medio
                                   INNER JOIN matricula_curso  mc ON i.id_inscripcion=mc.id_estudiante_matricula_detallefk
                                   INNER JOIN curso            c  ON mc.id_cursofk=c.id_curso
                                   INNER JOIN convenio         co ON i.id_convenio_inscripcionfk=co.id_convenio
                                   WHERE nombre_estudiante LIKE :valor  OR apellido_estudiante  LIKE :valor OR identificacion LIKE :valor  ORDER BY apellido_estudiante");
                              $query->bindValue(':valor', '%'.$valor.'%', PDO::PARAM_STR);
                              $query->execute();
                            ////consulta de estudiantes matriculados en un programa ////
?>
<div class="row">
<div class="col-md-12">
 <?php if (!$query->rowCount() == 0){?> 
 
    <table class="table table-hover">
        <thead class="bg-primary">
           <th>Folio/Identidad</th>
           <th>Apellidos</th>
           <th>Nombre</th>
           <th>Curso</th> 
           <th>Sede / Horario / Dias</th>
           <th>Périodo Inicio</th> 
           <th>Fecha matricula</th>   
           <th>Estado</th>   
           <th>Opciones</th>          
        </thead>
        <?php while ($row = $query->fetch()){?>
            
          <?php 
    
          $estado='<button  data-toggle="tooltip" class="btn btn-primary btn-sm" title="Cambio de estado"><i class="fa fa-folder-o"></i></button>';
          $curso='<button  data-toggle="tooltip" class="btn btn-warning btn-sm" title="Cambio de curso"><i class="fa fa-group"></i></button>';
          $programa='<button  data-toggle="tooltip" class="btn btn-danger btn-sm" title="Matricular Módulo adicional"><i class="fa fa-legal"></i></button>';
          $estadoregistro = '<span class="label label-success">'.$row['estado_registro'].'</span>';
                 
      ?>
            <tbody class="buscar">
                <tr>
            
                 <td><?=resaltar($row['folio'],$valor)?></td>
                 <td><?=resaltar(strtoupper($row['apellido_estudiante']),$valor)?></td>
                 <td><?=resaltar(strtoupper($row['nombre_estudiante']),$valor)?></td>
                <td><?=$row['codigo_curso'].' '.'<span class="badge badge-secondary">'.' '.$row['codigo_programa'].'</span>'?></td>
       
                 <td><?= strtoupper($row['nombre_sede'].'/'.$row['nombre_horario'] .'/'.$row['dia_horario'])?></td>
                 <td><?= $row['periodo']?></td>
                 <td><?= $row['fecha_registra_matricula']?></td>
                 <td><?= $estadoregistro ?></td>                 
                 <td> 
                        <button class="btn btn-warning btn-sm" data-toggle="tooltip" Title="Opciones de edición"
                            onclick="CargarCambiarCurso(<?=$row['id_matricula_inscripcionfk'].','
                                                           .$row['id_sede_inscripcionfk'].','
                                                           .$row['id_horario_inscripcionfk'].','
                                                           .$row['id_cursofk'].','
                                                           .$row['id_programa_inscripcionfk'].','
                                                           .$row['id_periodo_inscripcionfk'].','
                                                           ."'".$row['identificacion']."'".','
                                                           ."'".$row['nombre_estudiante']."'".','
                                                           ."'".$row['apellido_estudiante']."'".','
                                                           ."'".$row['nombre_programa']."'".',' 
                                                           ."'".$row['nombre_sede']."'".','
                                                           ."'".$row['nombre_horario']."'".','
                                                           ."'".$row['dia_horario']."'".','  
                                                           ."'".$row['codigo_curso']."'".','     
                                                           ."'".$row['descripcion_convenio']."'".','  
                                                           ."'".$row['periodo']."'".','                                                           
                                                                    ?>)"><i class="fa fa-group"></i>
                        </button>
                        </td>
                 </tr>
            </tbody>
            <?php    }       
} 
else 
{
    echo '<tr><td colspan="7"><center>¡No hay resultados!<center></td></tr>';
}
?>
        </table>
    </div>
</div>
</div>

