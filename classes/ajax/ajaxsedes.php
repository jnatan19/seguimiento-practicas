<?php
	include('../conexion/conexion.php');
	$sel=$con->query("SELECT sedes.id,
	                         sedes.nombre_sede,
	                         sedes.idciudad,
	                         ciudad.nombre_ciudad,
	                         sedes.calle,
	                         sedes.carrera,
	                         sedes.numero,
	                         sedes.telefono
                     FROM sedes 
                     INNER JOIN ciudad ON sedes.idciudad=ciudad.id");
	//guardamos en un array multidimensional todos los datos de la consulta
	$i=0;
	$tabla = "";

	while($f=$sel->fetch_assoc()){ 
	
	$editar='<a href=\"editsede.php?id='.$f['id'].'\"  data-toggle=\"modal\" data-target=\"#ModalEditarSede\" class=\"btn-sm btn-primary btn-flat\">Editar</a>';

	$tabla.='{"id":"'.$f['id'].'",
			  "nombre_sede":"'.$f['nombre_sede'].'",
			  "nombre_ciudad":"'.$f['nombre_ciudad'].'",	
			  "telefono":"'.$f['telefono'].'",
			  "acciones":"'.$editar.'"},';
			  $i++;
	        }
			$tabla = substr($tabla,0, strlen($tabla) - 1);
		echo '{"data":['.$tabla.']}';		
    ?>



 
