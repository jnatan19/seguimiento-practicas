<?php
	include('../conexion/conexion.php');
	$sel=$con->query("SELECT id, nombre_jornada FROM jornadas");
	//guardamos en un array multidimensional todos los datos de la consulta
	$i=0;
	$tabla = "";

	while($f=$sel->fetch_assoc()){  $dat[]=$f; 
	      $editar='<a href=\"editjornada.php?id='.$f['id'].'\" data-toggle=\"modal\" data-target=\"#ModalEditarJornada\" class=\"btn-sm btn-primary btn-flat\">Editar</a>';

	$tabla.='{"id":"'.$f['id'].'",
		      "nombre_jornada":"'.$f['nombre_jornada'].'",
	          "acciones":"'.$editar.'"},';
	$i++;
	}
	$tabla = substr($tabla,0, strlen($tabla) - 1);
	echo '{"data":['.$tabla.']}';		
    ?>