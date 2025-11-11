<?php 
require_once('../Config/PDOconn.php');
$db= new PDO(connstring,user,pass);
$valor=strtoupper($_POST['b']);
///consulta de mopdulos ////

function resaltar($string, $frase, $taga = '<span style="background-color:#ffcc00">', $tagb = '</span>')
{
return ($string !== '' && $frase !== '')
? preg_replace('/('.preg_quote($frase, '/').')/i'.('true' ? 'u' : ''), $taga.'\\1'.$tagb, $string)
: $string;
}

$query = $db->prepare("SELECT id_modulo,
                              nombre_modulo,
                              estado_modulo,
                              fechacreado_modulo,
                              tipo_modulo,
                              if(tipo_modulo = '2', 'TRANSVERSAL' ,'ESPECIFICO' ) as tipo
                         FROM modulo m
                         WHERE nombre_modulo LIKE :valor");
                         $query->bindValue(':valor', '%'.$valor.'%', PDO::PARAM_STR);
                         $query->execute();
                         ?>
<div class="row">
    <div class="col-md-12">
<?php 
$i=1; 
if (!$query->rowCount() == 0){?>

  <table class="table table-hover table-striped table-condesed">
    <thead class="bg-primary">
        <th>No</th>
        <th>Módulo</th>
        <th>Tipo</th>
        <th>Estado</th>
        <th style="width:8%">Acciones</th>
                    
       
   
    </thead>
    <?php while ($row = $query->fetch()){?> 


    <?php

     if($row['estado_modulo']=='on'){
  
             $estado='<span class="label label-success">Habilitado</span>';
    
            }else if($row['estado_modulo']=='off'){
                $estado='<span class="label label-danger">Deshabilitado</span>';
           }else{
            $estado = 'Error';
           }


     $edit = '<div class="btn btn-xs btn-warning fa fa-pencil-square-o data-toggle="modal" title="Editar" data-target="#editar-modulos"
            onclick="ModalEditarModulos('.$row['id_modulo'].',
                                       \''.$row['nombre_modulo'].'\',
                                       \''.$row['tipo_modulo'].'\',
                                       \''.$row['estado_modulo'].'\')"></div>';


            $delete = '<div class="btn btn-xs btn-danger fa fa-trash-o"  data-toggle="modal" title="Desactiva" data-target="modalconfirmar" 
            onClick="ModalEditEstadoModulos('.$row["id_modulo"].',\'off\')"></div>';


            $restore = '<div class="btn btn-xs btn-success glyphicon glyphicon-check" data-toggle="modal" title="Activar" data-target="modalconfirmar"
             onClick="ModalEditEstadoModulos('.$row["id_modulo"].', \'on\')"></div>';

            if($row["estado_modulo"] == 'on'){
                 $opcion = $edit.' '.$delete;
              }else{
                 $opcion = $restore;
              }


     ?>


    <tbody style="font-size: 12px;" class="buscar">
        <tr>
        <td><?=$i?></td>
        <td><?=resaltar($row['nombre_modulo'],$valor); ?></td>
        <td><?=$row['tipo']; ?></td>
        <td><?= $estado ?></td>
        <td><?= $opcion ?></td>
        </tr>

    </tbody>
 <?php 
 $i++;
 } 
}else{
    echo '<div style="top:150px" class="col-md-12 text-center">¡No hay resultados!</div>';
}
?>
        </table>
    </div>
</div>
</div>

