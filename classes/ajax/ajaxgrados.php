<?php
	include('../conexion/conexion.php');
	$sel=$con->query("SELECT grados.id, 
		                     grados.nombre_grado,
		                     grados.nivel
		                     FROM grados");
	//guardamos en un array multidimensional todos los datos de la consulta
	$i=0;
	$tabla = "";

	while($f=$sel->fetch_assoc()){  $dat[]=$f; 
	$editar = '<a class=\"btn-sm btn-primary btn-flat\" href=\"../grados/editar.php?id='.$f['id'].'\" title=\"Editar\"><span>Editar</span></a>';
	$tabla.='{"id":"'.$f['id'].'",
	          "nombre_grado":"'.$f['nombre_grado'].'",
			  "nivel":"'.$f['nivel'].'",
	          "acciones":"'.$editar.'"},';
	$i++;
	}
	$tabla = substr($tabla,0, strlen($tabla) - 1);
	echo '{"data":['.$tabla.']}';		
    ?>


    