<?php
	include('../conexion/conexion.php');
	$sel=$con->query("SELECT id, anio,registra FROM anioproceso");
	//guardamos en un array multidimensional todos los datos de la consulta
	$i=0;
	$tabla = "";

	while($f=$sel->fetch_assoc()){  $dat[]=$f; 
	      $editar='<a href=\"editproceso.php?id='.$f['id'].'\" data-toggle=\"modal\" data-target=\"#ModalEditarAnio\" class=\"btn-sm btn-primary btn-flat\">Editar</a>';

	$tabla.='{"id":"'.$f['id'].'",
		      "anio":"'.$f['anio'].'",
		      "registra":"'.$f['registra'].'",
	          "acciones":"'.$editar.'"},';
	$i++;
	}
	$tabla = substr($tabla,0, strlen($tabla) - 1);
	echo '{"data":['.$tabla.']}';		
    ?>