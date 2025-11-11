<?php
	include('../conexion/conexion.php');
	$sel=$con->query("SELECT horario.id,
		                     horario.horario,
		                     horario.horas,
		                     horario.idjornada,
		                     jornada.nombre_jornada,
		                     horario.idarea,
		                     areaprograma.nombre_area,
		                     horario.iddia,
		                     grupodias.nombre_dia
                          FROM horario 
                          INNER JOIN jornada        ON horario.idjornada=jornada.id 
                          INNER JOIN  areaprograma  ON horario.idarea=areaprograma.id 
                          INNER JOIN  grupodias     ON horario.iddia=grupodias.id 
                          ORDER BY horario.idjornada");
	//guardamos en un array multidimensional todos los datos de la consulta
	$i=0;
	$tabla = "";

	while($f=$sel->fetch_assoc()){  
 	$tabla.='{"id":"'.$f['id'].'",
		      "horario":"'.$f['horario'].'",
			  "horas":"'.$f['horas'].'",
              "nombre_jornada":"'.$f['nombre_jornada'].'",
              "nombre_dia":"'.$f['nombre_dia'].'",
              "nombre_area":"'.$f['nombre_area'].'"},';
	$i++;
	}
	$tabla = substr($tabla,0, strlen($tabla) - 1);
	echo '{"data":['.$tabla.']}';		
   ?>
