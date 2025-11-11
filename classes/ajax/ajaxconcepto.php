<?php
	include('../conexion/conexion.php');
	$sel=$con->query("SELECT id,
	                         nombre_concepto,
	                         registra,
		                    if (estado=1,'ACTIVO','INACTIVO') as estado,
		                    if (solicitud=1,'NO','SI')as solicitud FROM conceptos");
	//guardamos en un array multidimensional todos los datos de la consulta
	$i=0;
	$tabla = "";

	while($f=$sel->fetch_assoc()){  $dat[]=$f; 
	      $editar='<a href=\"editconcepto.php?id='.$f['id'].'\" data-toggle=\"modal\" data-target=\"#ModalEditarConcepto\" class=\"btn-sm btn-primary btn-flat\">Editar</a>';

	$tabla.='{"id":"'.$f['id'].'",
		      "nombre_concepto":"'.ucwords(strtolower($f['nombre_concepto'])).'",
		       "solicitud":"'.ucfirst(strtolower($f['solicitud'])).'",
		        "estado":"'.ucfirst(strtolower($f['estado'])).'",		     
	            "registra":"'.ucfirst(strtolower($f['registra'])).'",
		         "acciones":"'.$editar.'"},';
	$i++;
	}
	$tabla = substr($tabla,0, strlen($tabla) - 1);
	echo '{"data":['.$tabla.']}';		
    ?>