<?php
	include('../conexion/conexion.php');
	$sel=$con->query("SELECT programa.id, 
		                     programa.nombre_programa,
		                     programa.resolucion,
		                     programa.nom_corto,
                            if (programa.estado=1,'ACTIVO','INACTIVO') as estado,
                            programa.idarea,
                            areaprograma.nombre_area
                             FROM programa
                             INNER JOIN areaprograma ON programa.idarea=areaprograma.id");
	//guardamos en un array multidimensional todos los datos de la consulta
	$i=0;
	$tabla = "";

	while($f=$sel->fetch_assoc()){  $dat[]=$f; 
	

	$editar='<a href=\"editprograma.php?id='.$f['id'].'\"  data-toggle=\"modal\" data-target=\"#ModalEditarPrograma\" class=\"btn-sm btn-primary btn-flat\">Editar</a>';


	$tabla.='{"id":"'.$f['id'].'",
			  "nombre_programa":"'.$f['nombre_programa'].'",
			  "resolucion":"'.$f['resolucion'].'",
			  "nom_corto":"'.$f['nom_corto'].'",
			  "nombre_area":"'.$f['nombre_area'].'",
			  "estado":"'.$f['estado'].'",	
	          "acciones":"'.$editar.'"},';
	$i++;
	}
	$tabla = substr($tabla,0, strlen($tabla) - 1);
	echo '{"data":['.$tabla.']}';		
    ?>



