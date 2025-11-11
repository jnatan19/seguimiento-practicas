<?php
	include('../conexion/conexion.php');
	$sel=$con->query("SELECT desempeno.id,
	                         desempeno.notaminima,
	                         desempeno.notamaxima,
	                         desempeno.nivelbajo,
	                         desempeno.nivelbasico,
	                         desempeno.nivelalto,
	                         desempeno.nivelsuperior,
	                         desempeno.idanio,
	                         anioescolar.anio	                         
                     FROM desempeno
                     INNER JOIN anioescolar ON desempeno.idanio=anioescolar.id");
	//guardamos en un array multidimensional todos los datos de la consulta
	$i=0;
	$tabla = "";

	while($f=$sel->fetch_assoc()){ 
	
	$editar='<a href=\"editdesempeno.php?id='.$f['id'].'\"  data-toggle=\"modal\" data-target=\"#ModalEditarDesempeno\" class=\"btn-sm btn-primary btn-flat\">Editar</a>';

	$tabla.='{"anio":"'.$f['anio'].'",
			  "notaminima":"'.$f['notaminima'].'",
			  "notamaxima":"'.$f['notamaxima'].'",	
			  "nivelbajo":"'.'(>='.$f['notaminima'].')y('.'<='.$f['nivelbajo'].')'.'",
			  "nivelbasico":"'.'(>'.$f['nivelbajo'].')y('.'<='.$f['nivelbasico'].')'.'",
			  "nivelalto":"'.'(>'.$f['nivelbasico'].')y('.'<='.$f['nivelalto'].')'.'",
			  "nivelsuperior":"'.'(>'.$f['nivelalto'].')y('.'<='.$f['nivelsuperior'].')'.'",
			  "acciones":"'.$editar.'"},';
			  $i++;
	        }
			$tabla = substr($tabla,0, strlen($tabla) - 1);
		echo '{"data":['.$tabla.']}';		
    ?>



 
