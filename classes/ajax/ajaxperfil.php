<?php
	include('../conexion/conexion.php');
	$x1=$_SESSION['usuario'];
	$x2=$_SESSION['idmodulo'];	
	$x3='editperfil.php';

	$sel=$con->query("SELECT    perfil.id,
		                        perfil.per_id,
                                perfil.per_descripcion,
                                usuario.use_nombre
                                FROM perfil
                                INNER JOIN usuario ON perfil.per_id=usuario.use_id");
	//guardamos en un array multidimensional todos los datos de la consulta
	$i=0;
	$tabla = "";
	
       while($f=$sel->fetch_assoc()){ 
	/*$editar = '<a class=\"btn-sm btn-danger btn-flat\" href=\"../inicio/editperfil.php?x1='.$f['id'].'\" title=\"Editar\"><span>Editar</span></a>';*/

	$editar = "<form method='POST'  name='xxxxxx' action='../inicio/index.php'><input type='hidden' name='x1' value='". $x1 ."'> <input type='hidden' name='x2' value='". $x2 ."'><input type='hidden' name='x3' value='". $x3 ."'><input type='hidden' name='x4' value='". $f['id'] ."'><button type='submit' class='btn btn-sm btn-danger btn-flat'>Editar</button></form>";
	

	$tabla.='{"per_id":"'.$f['per_id'].'",
                 "per_descripcion":"'.utf8_decode($f['per_descripcion']).'",
                 "use_nombre":"'.utf8_decode($f['use_nombre']).'",
                 "acciones":"'.$editar.' "},';
	$i++;
	}
	$tabla = substr($tabla,0, strlen($tabla) - 1);
	echo '{"data":['.$tabla.']}';		
    ?>


    