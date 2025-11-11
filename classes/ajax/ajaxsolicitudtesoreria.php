<?php
	include('../conexion/conexion.php');
 
	$sel=$con->query("SELECT   pension.id,
						       pension.valorpension,
						       pension.idconcepto,
						       conceptos.nombre_concepto,
						       pension.fechapago,
						       periodos.nombre_periodo,
						       pension.registra,
						       pension.fechasolicitud,
						       pension.solicitado,
						       pension.motivo_solicitud,
						       CASE 
							            WHEN pension.estado=2 THEN 'POR CANCELAR'
							            WHEN pension.estado=3 THEN 'CANCELADO'
							      END AS estado
						        FROM pension 
						        INNER JOIN  periodos      ON pension.idperiodo=periodos.id 
						        INNER JOIN  conceptos     ON pension.idconcepto=conceptos.id 
						        WHERE pension.estado=2 OR pension.estado=3       
 						ORDER BY pension.id");


	//guardamos en un array multidimensional todos los datos de la consulta
	$i=0;
	$tabla = "";

	while($f=$sel->fetch_assoc()){ 
	      $cancelar='<a href=\"solicitudcancelarpension.php?id='.$f['id'].'\" data-toggle=\"modal\" data-target=\"#ModalSolicitudCancelarPension\" class=\"btn-sm btn-danger btn-flat\">Cancelar</a>';

	$tabla.='{"id":"'.$f['id'].'",
	          "nombre_concepto":"'.ucwords(strtolower($f['nombre_concepto'])).'",	
		      "valorpension":"'.number_format($f['valorpension']).'",
		      "fechapago":"'.$f['fechapago'].'",
		      "nombre_periodo":"'.ucwords(strtolower($f['nombre_periodo'])).'",
		      "registra":"'.ucwords(strtolower($f['registra'])).'",	  
              "fechasolicitud":"'.$f['fechasolicitud'].'",
		      "solicitado":"'.ucwords(strtolower($f['solicitado'])).'",	  
              "motivo_solicitud":"'.ucwords(strtolower($f['motivo_solicitud'])).'",	  
              "estado":"'.ucwords(strtolower($f['estado'])).'",
		      "acciones":"'.$cancelar.'"},';
	$i++;
	}
	$tabla = substr($tabla,0, strlen($tabla) - 1);
	echo '{"data":['.$tabla.']}';		
     ?>
