<?php
	include('../conexion/conexion.php');
	$sel=$con->query("SELECT id,
	                        nombre_convenio,
                             if (estado=1,'ACTIVO','INACTIVO') as estado
	                         FROM convenio");
	//guardamos en un array multidimensional todos los datos de la consulta
	$i=0;
	$tabla = "";

	while($f=$sel->fetch_assoc()){  $dat[]=$f; 
	      $editar='<a href=\"editconvenio.php?id='.$f['id'].'\" data-toggle=\"modal\" data-target=\"#ModalEditarConvenio\" class=\"btn-sm btn-primary btn-flat\">Editar</a>';

	$tabla.='{"id":"'.$f['id'].'",
		      "nombre_convenio":"'.$f['nombre_convenio'].'",
		      "estado":"'.$f['estado'].'",
	          "acciones":"'.$editar.'"},';
	$i++;
	}
	$tabla = substr($tabla,0, strlen($tabla) - 1);
	echo '{"data":['.$tabla.']}';		
    ?>