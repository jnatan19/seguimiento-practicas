<?php 
require_once('../Config/PDOconn.php');
$db= new PDO(connstring,user,pass);
$valor=strtoupper($_POST['b']);

function resaltar($string, $frase, $taga = '<span style="background-color:#ffcc00">', $tagb = '</span>')
{
return ($string !== '' && $frase !== '')
? preg_replace('/('.preg_quote($frase, '/').')/i'.('true' ? 'u' : ''), $taga.'\\1'.$tagb, $string)
: $string;
}


///consulta de estudiantes inscripiciones ////
$query = $db->prepare("SELECT codigo_usu,
                              usuario,
                              email,
                              nombres_usuario,
                              codperfil_fk,
                              nombre_perfil,
                              password
                              FROM usuario u
   INNER JOIN usuperfil p ON u.codperfil_fk=p.codigo_perfil
   WHERE nombres_usuario LIKE :valor ORDER BY nombres_usuario ASC");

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
       <th>Identidad</th>
       <th>Nombre</th>
       <th>Email</th>
       <th>Perfil</th>
       <th>Acción</th>
   </thead>
    <?php while ($row = $query->fetch()){?> 
   <tbody>
      <td><?=$i?></td> 
      <td><?=$row['usuario']?></td> 
      <td><?=resaltar($row['nombres_usuario'],$valor)  ?></td> 
      <td><?=$row['email'] ?></td> 
      <td><?=$row['nombre_perfil']  ?></td>  
      <td> 

      <a href="#"  data-toggle="tooltip" title="Estudiante Inscrito"
                            onclick="CargarinfoUsuario(<?=$row['codigo_usu'].','
                                                            ."'".$row['usuario']."'".','
                                                            ."'".$row['nombres_usuario']."'".','
                                                            ."'".$row['email']."'".','
                                                            ."'".$row['nombre_perfil']."'".','
                                                            ."'".$row['password']."'"
                                                             ?>)">

      <button class="label label label-success" title="Restaurar Password">Resturar Password</button>
      </a>
      </td>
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

