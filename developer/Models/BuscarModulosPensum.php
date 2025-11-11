<?php 
require_once('../Config/PDOconn.php');
$db= new PDO(connstring,user,pass);
$valor=strtoupper(trim($_POST['b']));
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


       $agregar = '<div class="btn btn-sm btn-primary fa fa-check data-toggle="modal" title="Agregar al plan de estudio" data-target="#Agregar-modulos"
            onclick="ModalAgregarModulos('.$row['id_modulo'].',
                                          \''.$row['nombre_modulo'].'\')"></div>';

     

         


     ?>


    <tbody style="font-size: 12px;" class="buscar">
        <tr>
        <td><?=$i?></td>
        <td><?=resaltar($row['nombre_modulo'],$valor); ?></td>
        <td><?=$row['tipo']; ?></td>
        <td><?= $agregar ?></td>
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



