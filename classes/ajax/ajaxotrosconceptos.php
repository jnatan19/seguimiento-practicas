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
                         otroconcepto.registra,
                         CASE 
	                        WHEN otroconcepto.estado=1 THEN 'FACTURADO' 
	                        WHEN otroconcepto.estado=2 THEN 'CANCELADO'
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

	while($f=$sel->fetch_assoc()){  $dat[]=$f; 
	      $editar='<a href=\"cancelarotroconcepto.php?id='.$f['id'].'\" data-toggle=\"modal\" data-target=\"#ModalCancelarOtroConcepto\" class=\"btn-sm btn-danger btn-flat\">Cancelar</a>';

	$tabla.='{"id":"'.$f['id'].'",
		      "nombres":"'.ucwords(strtolower($f['nombres'])).'",
		      "apellidos":"'.ucwords(strtolower($f['apellidos'])).'",
		      "nombre_concepto":"'.ucwords(strtolower($f['nombre_concepto'])).'",		      
		      "valor":"'.number_format($f['valor']).'",
		      "descuento":"'.number_format($f['descuento']).'",	
		      "valorconcepto":"'.number_format($f['valorconcepto']).'",
		      "fechapago":"'.$f['fechapago'].'",
		      "estado":"'.ucwords(strtolower($f['estado'])).'",
		      "cuadre":"'.ucwords(strtolower($f['cuadre'])).'",
		      "registra":"'.ucwords(strtolower($f['registra'])).'",	     
	          "acciones":"'.$editar.'"},';
	$i++;
	}
	$tabla = substr($tabla,0, strlen($tabla) - 1);
	echo '{"data":['.$tabla.']}';		
     ?>
