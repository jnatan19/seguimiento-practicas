<?php
	include('../conexion/conexion.php');
	    
		$sel=$con->query("SELECT	solicitud.id,
						       		solicitud.idestudiante,
						       		inscripcion.nombres,
						       		inscripcion.apellidos,
						       		solicitud.idconcepto,
						       		conceptos.nombre_concepto,
						       		conceptos.solicitud,
						       		solicitud.fechahora,
                               		solicitud.codliberacion,
                               		solicitud.idmotivo,
                               		solicitud.valida,
                               		solicitud.fechavalidacion,
                               		motivocertificado.motivo,
                                 CASE
	                                 WHEN solicitud.estado=2 THEN 'APROBADO'
	                                 WHEN solicitud.estado=3 THEN 'RECHAZADA'
	                             END AS estado
								 FROM solicitud
								 INNER JOIN inscripcion 			ON solicitud.idestudiante=inscripcion.idinscripcion
								 INNER JOIN conceptos   			ON solicitud.idconcepto=conceptos.id
								 INNER JOIN motivocertificado 		ON solicitud.idmotivo=motivocertificado.id 
								 WHERE solicitud.estado=2 OR solicitud.estado=3" );

	//guardamos en un array multidimensional todos los datos de la consulta
	$i=0;
	$tabla = "";
    
 	while($f=$sel->fetch_assoc()){ 
 
        $opcion='<a href=\"cancelar_validacion.php?id='.$f['id'].'\" data-toggle=\"modal\" data-target=\"#ModalCancelarValidacion\" class=\"btn-sm btn-danger btn-flat\" title=\"Cancelar Validación \">Cancelar</a>';
  

	$tabla.='{"id":"'.$f['id'].'",
			  "nombres":"'.ucwords(strtolower($f['nombres'])).'",
			  "apellidos":"'.ucwords(strtolower($f['apellidos'])).'",
			  "nombre_concepto":"'.ucwords(strtolower($f['nombre_concepto'])).'",
			  "estado":"'.ucwords(strtolower($f['estado'])).'",
		      "fechahora":"'.$f['fechahora'].'",
		      "codliberacion":"'.$f['codliberacion'].'",		      
		      "valida":"'.$f['valida'].'",
		      "fechavalidacion":"'.$f['fechavalidacion'].'",			      
		      "opcion":"'.$opcion.'"},';

			  $i++;
	         }
			$tabla = substr($tabla,0, strlen($tabla) - 1);
		echo '{"data":['.$tabla.']}';		
    ?>



 
