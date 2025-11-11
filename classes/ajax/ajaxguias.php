<?php
	include('../conexion/conexion.php');
	$iddocente=$_SESSION['iddocente'];
		

    $sel=$con->query("SELECT guia_aprendizaje.id,
                                 guia_aprendizaje.idprograma,
                                 programa.nombre_programa,
                                 guia_aprendizaje.idunidad,
                                 guia_aprendizaje.iddocente,
                                 unidades.nombre_unidad,
                                 unidades.intensidad
                                 FROM  guia_aprendizaje 
                                 INNER JOIN  programa  ON guia_aprendizaje.idprograma=programa.id
                                 INNER JOIN  unidades  ON guia_aprendizaje.idunidad=unidades.id 
                                 WHERE  guia_aprendizaje.iddocente=$iddocente");
   	//guardamos en un array multidimensional todos los datos de la consulta
	$i=0;
	$tabla = "";

	while($f=$sel->fetch_assoc()){  $dat[]=$f; 
	     $paso1='<a href=\"editintroguia.php?id='.$f['id'].'\" data-toggle=\"modal\" data-target=\"#ModalEditarIntroGuia\" class=\"btn-sm btn-primary btn-flat\" title=\"Introduccion\">1</a>';
         $paso2='<a href=\"editsaberguia.php?id='.$f['id'].'\" data-toggle=\"modal\" data-target=\"#ModalEditarSaberGuia\" class=\"btn-sm btn-default btn-flat\" title=\"Saberes y Actividades\">2</a>';
         $paso3='<a href=\"editcriterioguia.php?id='.$f['id'].'\" data-toggle=\"modal\" data-target=\"#ModalEditarCriterioGuia\" class=\"btn-sm btn-success btn-flat\" title=\"Criterio de Evaluación\">3</a>';
         $paso4='<a href=\"editevidenciaguia.php?id='.$f['id'].'\" data-toggle=\"modal\" data-target=\"#ModalEditarEvidenciaGuia\" class=\"btn-sm btn-danger btn-flat\" title=\"Evidencia de Aprendizaje\">4</a>';
         $paso5='<a href=\"editambienteguia.php?id='.$f['id'].'\" data-toggle=\"modal\" data-target=\"#ModalEditarAmbienteGuia\" class=\"btn-sm btn-warning btn-flat\" title=\"Ambiente de Aprendizaje\">5</a>';
         $paso6='<a href=\"editcitasguia.php?id='.$f['id'].'\" data-toggle=\"modal\" data-target=\"#ModalEditarCitasGuia\" class=\"btn-sm btn-info btn-flat\" title=\"Citas Bibliográficas\">6</a>';
         $descargar='<a href=\"../php/reporte_guia.php?id='.$f['id'].'\" class=\"btn-sm btn-success btn-flat\" title=\"Descargar Guia Aprendizaje\">Descargar</a>';

	$tabla.='{"id":"'.$f['id'].'",
		      "nombre_unidad":"'.$f['nombre_unidad'].'",
		      "nombre_programa":"'.$f['nombre_programa'].'",
		      "intensidad":"'.$f['intensidad'].'",
		      "edicion":"'.$paso1.' '.$paso2.' '.$paso3.' '.$paso4.' '.$paso5.' '.$paso6.'",
		      "descargar":"'.$descargar.'"},';
	$i++;
	}
	$tabla = substr($tabla,0, strlen($tabla) - 1);
	echo '{"data":['.$tabla.']}';		
    ?>



 
