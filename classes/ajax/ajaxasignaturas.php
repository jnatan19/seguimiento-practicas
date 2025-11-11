<?php
	include('../conexion/conexion.php');
	$sel=$con->query("SELECT asignaturas.id,
       						 asignaturas.nombre_asignatura,
       						 asignaturas.idarea,areas.nombre_area
    FROM asignaturas 
    INNER JOIN areas ON asignaturas.idarea=areas.id");
	//guardamos en un array multidimensional todos los datos de la consulta
	$i=0;
	$tabla = "";

	while($f=$sel->fetch_assoc()){  
	      $editar='<a href=\"editarsignatura.php?id='.$f['id'].'\" data-toggle=\"modal\" data-target=\"#ModalEditarAsignatura\" class=\"btn-sm btn-primary btn-flat\">Editar</a>';

	$tabla.='{"id":"'.$f['id'].'",
		      "nombre_asignatura":"'.$f['nombre_asignatura'].'",
		      "nombre_area":"'.$f['nombre_area'].'",
	          "acciones":"'.$editar.'"},';
	$i++;
	}
	$tabla = substr($tabla,0, strlen($tabla) - 1);
	echo '{"data":['.$tabla.']}';		
    ?>