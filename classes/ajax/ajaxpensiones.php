<?php
	include('../conexion/conexion.php');
 
	$sel=$con->query("SELECT pension.id,
                         pension.idestudiante,
                         inscripcion.nombres,
                         inscripcion.apellidos,
                         pension.idperiodo,
                         pension.valor,
                         pension.descuento,
                         pension.valorpension,
                         pension.fechapago,
                         periodos.nombre_periodo,
                         pension.registra,
                         CASE 
	                        WHEN pension.estado=1 THEN 'FACTURADO' 
	                        WHEN pension.estado=2 THEN 'POR CANCELAR'
	                        WHEN pension.estado=3 THEN 'CANCELADO'
	                      END AS estado,

                          CASE 
	                        WHEN pension.cuadre=1 THEN 'ABIERTO' 
	                        WHEN pension.cuadre=2 THEN 'CERRADO'
	                       END AS cuadre	
                         FROM pension 
                         INNER JOIN  periodos ON pension.idperiodo=periodos.id 
                         INNER JOIN  inscripcion  ON pension.idestudiante=inscripcion.idinscripcion
                         ORDER BY pension.id");


	//guardamos en un array multidimensional todos los datos de la consulta
	$i=0;
	$tabla = "";

	while($f=$sel->fetch_assoc()){  $dat[]=$f; 
	      $editar='<a href=\"cancelarpension.php?id='.$f['id'].'\" data-toggle=\"modal\" data-target=\"#ModalCancelarPension\" class=\"btn-sm btn-danger btn-flat\">Cancelar</a>';

	$tabla.='{"id":"'.$f['id'].'",
		      "nombres":"'.ucwords(strtolower($f['nombres'])).'",
		      "apellidos":"'.ucwords(strtolower($f['apellidos'])).'",
		      "nombre_periodo":"'.ucwords(strtolower($f['nombre_periodo'])).'",
		      "valor":"'.number_format($f['valor']).'",
		      "descuento":"'.number_format($f['descuento']).'",	
		      "valorpension":"'.number_format($f['valorpension']).'",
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
