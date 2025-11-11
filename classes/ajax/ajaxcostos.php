<?php
	include('../conexion/conexion.php');
	$sel=$con->query("SELECT costo.id, 
				       costo.idanio,
				       costo.idarea,
				       anioproceso.anio,
				       areaprograma.nombre_area,
				       costo.idconcepto,
				       conceptos.nombre_concepto,
				       costo.valor,
				       costo.registra
				       FROM costo
				       INNER JOIN anioproceso  ON costo.idanio=anioproceso.id 
				       INNER JOIN areaprograma ON costo.idarea=areaprograma.id
				       INNER JOIN conceptos    ON costo.idconcepto=conceptos.id ");
	//guardamos en un array multidimensional todos los datos de la consulta
	$i=0;
	$tabla = "";

	while($f=$sel->fetch_assoc()){  $dat[]=$f; 
	      $editar='<a href=\"editcosto.php?id='.$f['id'].'\" data-toggle=\"modal\" data-target=\"#ModalEditarCosto\" class=\"btn-sm btn-primary btn-flat\">Editar</a>';

	$tabla.='{"id":"'.$f['id'].'",
		      "anio":"'.$f['anio'].'",
		      "nombre_area":"'.$f['nombre_area'].'",
		      "nombre_concepto":"'.$f['nombre_concepto'].'",
		      "valor":"'.$f['valor'].'",
		      "registra":"'.$f['registra'].'",
	          "acciones":"'.$editar.'"},';
	$i++;
	}
	$tabla = substr($tabla,0, strlen($tabla) - 1);
	echo '{"data":['.$tabla.']}';		
    ?>