<?php
	include('../conexion/conexion.php');
	$sel=$con->query("SELECT   solicitud.id,
						       solicitud.idestudiante,
						       inscripcion.nombres,
						       inscripcion.apellidos,
						       solicitud.idconcepto,
						       conceptos.nombre_concepto,
						       conceptos.solicitud,
						       solicitud.fechahora,
                               solicitud.codliberacion,
                               if(solicitud.estado=1,'SOLICITADO','CREADO') AS estado
								 FROM solicitud
								 INNER JOIN inscripcion ON solicitud.idestudiante=inscripcion.idinscripcion
								 INNER JOIN conceptos   ON solicitud.idconcepto=conceptos.id			 ");
	//guardamos en un array multidimensional todos los datos de la consulta
	$i=0;
	$tabla = "";

	while($f=$sel->fetch_assoc()){ 
    $verificar='<a href=\"../php/verificar_cerfificado.php?id='.$f['idestudiante'].'\" class=\"btn-sm btn-success btn-flat\" title=\"Verificar Estado\">Verificar</a>';


	$tabla.='{"id":"'.$f['id'].'",
			  "nombres":"'.$f['nombres'].'",
			  "apellidos":"'.$f['apellidos'].'",
			  "nombre_concepto":"'.$f['nombre_concepto'].'",
			  "estado":"'.$f['estado'].'",
		      "fechahora":"'.$f['fechahora'].'",
		      "codliberacion":"'.$f['codliberacion'].'",		      
		      "verificar":"'.$verificar.'"},';
			  $i++;
	         }
			$tabla = substr($tabla,0, strlen($tabla) - 1);
		echo '{"data":['.$tabla.']}';		
    ?>



 
