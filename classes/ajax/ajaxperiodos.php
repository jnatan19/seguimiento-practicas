<?php
	include('../conexion/conexion.php');
	$sel=$con->query("SELECT periodos.id,
       						 periodos.nombre_periodo,
       						 periodos.idanio,
       						 anioescolar.anio,
                           IF (periodos.estado=1,'ACTIVO','INACTIVO') AS estado
                            FROM periodos
                            INNER JOIN anioescolar ON periodos.idanio=anioescolar.id");
	//guardamos en un array multidimensional todos los datos de la consulta
	$i=0;
	$tabla = "";

	while($f=$sel->fetch_assoc()){ 
	
	$editar='<a href=\"editperiodo.php?id='.$f['id'].'\"  data-toggle=\"modal\" data-target=\"#ModalEditarPeriodo\" class=\"btn-sm btn-primary btn-flat\">Editar</a>';

	$tabla.='{"id":"'.$f['id'].'",
			  "nombre_periodo":"'.$f['nombre_periodo'].'",
			  "anio":"'.$f['anio'].'",
			  "estado":"'.$f['estado'].'",
	          "acciones":"'.$editar.'"},';
	$i++;
	}
	$tabla = substr($tabla,0, strlen($tabla) - 1);
	echo '{"data":['.$tabla.']}';		
    ?>



 
