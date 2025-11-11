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
$query = $db->prepare("SELECT id_docente, 
                              cedula_docente,
                              nombre_docente,
                              apellido_docente,
                              email_docente,
                              id_perfilfk,
                              nombre_perfil,
                              password_docente
       FROM docente d
       INNER JOIN usuperfil p ON d.id_perfilfk=p.codigo_perfil 
       WHERE nombre_docente like :valor OR apellido_docente like :valor ORDER by apellido_docente ASC");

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
       <th>Apelliido</th>
       <th>Nombre</th>
       <th>Email</th>
       <th>Perfil</th>
       <th>Acción</th>
   </thead>
    <?php while ($row = $query->fetch()){?> 
   <tbody>
      <td><?=$i?></td> 
      <td><?=$row['cedula_docente']?></td> 
      <td><?=resaltar($row['nombre_docente'],$valor)  ?></td> 
      <td><?=resaltar($row['apellido_docente'],$valor)  ?></td> 
      <td><?=$row['email_docente'] ?></td> 
      <td><?=$row['nombre_perfil']  ?></td>  
      <td> 

      <a href="#"  data-toggle="tooltip" title="Docente Registrados"
                            onclick="CargarinfoDocente(<?=$row['id_docente'].','
                                                            ."'".$row['cedula_docente']."'".','
                                                            ."'".$row['nombre_docente']."'".','
                                                            ."'".$row['apellido_docente']."'".','
                                                            ."'".$row['email_docente']."'".','
                                                            ."'".$row['nombre_perfil']."'".','
                                                            ."'".$row['password_docente']."'"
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

