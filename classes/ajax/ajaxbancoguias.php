<?php
	include('../conexion/conexion.php');
	$sel=$con->query("SELECT guia_aprendizaje.id,
                                 guia_aprendizaje.idprograma,
                                 guia_aprendizaje.iddocente,
                                 docente.nombre_docente,
                                 programa.nombre_programa,
                                 guia_aprendizaje.idunidad,
                                 unidades.nombre_unidad,
                                 unidades.intensidad
                                 FROM  guia_aprendizaje 
                                 INNER JOIN  programa  ON guia_aprendizaje.idprograma=programa.id
                                 INNER JOIN  unidades  ON guia_aprendizaje.idunidad=unidades.id
                                 INNER JOIN  docente  ON guia_aprendizaje.iddocente=docente.id ");
	//guardamos en un array multidimensional todos los datos de la consulta
	$i=0;
	$tabla = "";

	while($f=$sel->fetch_assoc()){  $dat[]=$f; 
	 
         $descargar='<a href=\"../php/reporte_guia.php?id='.$f['id'].'\" class=\"btn-sm btn-success btn-flat\" title=\"Descargar Guia Aprendizaje\">Descargar</a>';

	$tabla.='{"id":"'.$f['id'].'",
		      "nombre_unidad":"'.$f['nombre_unidad'].'",
		      "nombre_programa":"'.$f['nombre_programa'].'",
		      "nombre_docente":"'.$f['nombre_docente'].'",
		      "intensidad":"'.$f['intensidad'].'",
		      "descargar":"'.$descargar.'"},';
	$i++;
	}
	$tabla = substr($tabla,0, strlen($tabla) - 1);
	echo '{"data":['.$tabla.']}';		
    ?>



 
