<?php
	include('../conexion/conexion.php');
	$sel=$con->query("SELECT id,identidad,nombre_docente,
		                     direccion,email_docente,telefono,celular,ciudad,barrio,titulo,
		                     if(estado=1,'ACTIVO','INACTIVO') as estado FROM docente");
	//guardamos en un array multidimensional todos los datos de la consulta
	$i=0;
	$tabla = "";

	while($f=$sel->fetch_assoc()){ 
	$editar='<a href=\"editdocente.php?id='.$f['id'].'\"  data-toggle=\"modal\" data-target=\"#ModalEditarDocente\" class=\"btn-sm btn-primary btn-flat\">Editar</a>';

	$tabla.='{"id":"'.$f['id'].'",
		      "identidad":"'.$f['identidad'].'",
	          "nombre_docente":"'.$f['nombre_docente'].'",
			  "direccion":"'.$f['direccion'].'",
			  "telefono":"'.$f['telefono'].'",
			  "celular":"'.$f['celular'].'",
			  "titulo":"'.$f['titulo'].'",
			  "estado":"'.$f['estado'].'",
			  "acciones":"'.$editar.'"},';
	$i++;
	}
	$tabla = substr($tabla,0, strlen($tabla) - 1);
	echo '{"data":['.$tabla.']}';		
    ?>


    