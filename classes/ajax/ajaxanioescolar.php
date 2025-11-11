<?php
	include('../conexion/conexion.php');
	$sel=$con->query("SELECT anioescolar.id,
		                     anioescolar.anio,
	                         anioescolar.calendario,
	                        CASE 
	                        WHEN anioescolar.estado=1 THEN 'ACTIVO' 
	                        WHEN anioescolar.estado=2 THEN 'INACTIVO'
	                      END AS estado
	                               FROM anioescolar");
	//guardamos en un array multidimensional todos los datos de la consulta
	$i=0;
	$tabla = "";

	while($f=$sel->fetch_assoc()){ 
	
	$editar='<a href=\"estadoanioescolar.php?id='.$f['id'].'\"  data-toggle=\"modal\" data-target=\"#ModalEstadoEscolar\" class=\"btn-sm btn-primary btn-flat\">Editar</a>';

	$tabla.='{"id":"'.$f['id'].'",
	          "anio":"'.$f['anio'].'",
			  "calendario":"'.$f['calendario'].'",
			  "estado":"'.$f['estado'].'",	  	
			  "acciones":"'.$editar.'"},';
			  $i++;
	        }
			$tabla = substr($tabla,0, strlen($tabla) - 1);
		echo '{"data":['.$tabla.']}';		
    ?>



 
