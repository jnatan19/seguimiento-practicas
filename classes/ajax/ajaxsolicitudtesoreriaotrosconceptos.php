<?php
	include('../conexion/conexion.php');
 
	$sel=$con->query("SELECT otroconcepto.id,
                         otroconcepto.idestudiante,
                         inscripcion.nombres,
                         inscripcion.apellidos,
                         otroconcepto.idconcepto,
                         conceptos.nombre_concepto,
                         otroconcepto.valor,
                         otroconcepto.descuento,
                         otroconcepto.valorconcepto,
                         otroconcepto.fechapago,
                         otroconcepto.fechasolicitud,
                         otroconcepto.motivosolicitud,                      
                         otroconcepto.registra,
                         otroconcepto.solicitado,
                         CASE 
	                        WHEN otroconcepto.estado=2 THEN 'POR CANCELAR'
	                        WHEN otroconcepto.estado=3 THEN 'CANCELADO'
	                      END AS estado,

                          CASE 
	                        WHEN otroconcepto.cuadre=1 THEN 'ABIERTO' 
	                        WHEN otroconcepto.cuadre=2 THEN 'CERRADO'
	                       END AS cuadre	
                         FROM otroconcepto 
                         INNER JOIN  conceptos  ON otroconcepto.idconcepto=conceptos.id
                         INNER JOIN  inscripcion  ON otroconcepto.idestudiante=inscripcion.idinscripcion
                         ORDER BY otroconcepto.id");


	//guardamos en un array multidimensional todos los datos de la consulta
	$i=0;
	$tabla = "";

	while($f=$sel->fetch_assoc()){ 
	      $editar='<a href=\"solicitudcancelarotroconcepto.php?id='.$f['id'].'\" data-toggle=\"modal\" data-target=\"#ModalSolicitudCancelarOtroConcepto\" class=\"btn-sm btn-danger btn-flat\">Cancelar</a>';

	$tabla.='{"id":"'.$f['id'].'",
		      "nombre_concepto":"'.ucwords(strtolower($f['nombre_concepto'])).'",		      
		      "valor":"'.number_format($f['valor']).'",
		      "descuento":"'.number_format($f['descuento']).'",	
		      "valorconcepto":"'.number_format($f['valorconcepto']).'",
		      "fechapago":"'.$f['fechapago'].'",
		      "fechasolicitud":"'.$f['fechasolicitud'].'",
		      "estado":"'.ucwords(strtolower($f['estado'])).'",
		      "cuadre":"'.ucwords(strtolower($f['cuadre'])).'",
		      "registra":"'.ucwords(strtolower($f['registra'])).'",	 
		      "solicitado":"'.ucwords(strtolower($f['solicitado'])).'",	 
		      "motivosolicitud":"'.ucwords(strtolower($f['motivosolicitud'])).'",	     
	          "acciones":"'.$editar.'"},';
	$i++;
	}
	$tabla = substr($tabla,0, strlen($tabla) - 1);
	echo '{"data":['.$tabla.']}';		
     ?>
