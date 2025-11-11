<?php
	include('../conexion/conexion.php');
	$sel=$con->query("SELECT id,
	                         nombre_unidad,
	                         intensidad,
 					 	  case estado
                           WHEN 1 THEN 'Activo'
                           WHEN 2 THEN 'Inactivo'
                          END AS estado
	                       FROM unidades ORDER BY id DESC");
	//guardamos en un array multidimensional todos los datos de la consulta
	$i=0;
	$tabla = "";

	while($f=$sel->fetch_assoc()){ 
	
	$editar='<a href=\"editunidad.php?id='.$f['id'].'\"  data-toggle=\"modal\" data-target=\"#ModalEditarUnidad\" class=\"btn-sm btn-primary btn-flat\">Editar</a>';

	
	$tabla.='{"id":"'.$f['id'].'",
			  "nombre_unidad":"'.$f['nombre_unidad'].'",
			  "intensidad":"'.$f['intensidad'].'",
			  "editar":"'.$editar.'"},';
	$i++;
	}
	$tabla = substr($tabla,0, strlen($tabla) - 1);
	echo '{"data":['.$tabla.']}';		
    ?>

