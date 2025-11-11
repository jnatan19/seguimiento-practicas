<?php
	include('../conexion/conexion.php');
	$sel=$con->query("SELECT id, nombre_area FROM areas");
	//guardamos en un array multidimensional todos los datos de la consulta
	$i=0;
	$tabla = "";

	while($f=$sel->fetch_assoc()){  $dat[]=$f; 
	      $editar='<a href=\"editarea.php?id='.$f['id'].'\" data-toggle=\"modal\" data-target=\"#ModalEditarArea\" class=\"btn-sm btn-primary btn-flat\">Editar</a>';

	$tabla.='{"id":"'.$f['id'].'",
		      "nombre_area":"'.$f['nombre_area'].'",
	          "acciones":"'.$editar.'"},';
	$i++;
	}
	$tabla = substr($tabla,0, strlen($tabla) - 1);
	echo '{"data":['.$tabla.']}';		
    ?>