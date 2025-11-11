<?php
	include('../conexion/conexion.php');
	
    $perfil=$_SESSION['perfil'];
	$idestudiante=$_SESSION['idestudiante'];
    
   if ($perfil==4){
	$sel=$con->query("SELECT   solicitud.id,
						       solicitud.idestudiante,
						       inscripcion.nombres,
						       inscripcion.apellidos,
						       solicitud.idconcepto,
						       conceptos.nombre_concepto,
						       conceptos.solicitud,
						       solicitud.fechahora,
                               solicitud.codliberacion,
                               solicitud.descargable,
                                CASE
	                               WHEN solicitud.estado=1 THEN 'SOLICITADO' 
	                               WHEN solicitud.estado=2 THEN 'APROBADO'
	                               WHEN solicitud.estado=3 THEN 'RECHAZADA'
	                               WHEN solicitud.estado=4 THEN 'FACTURADA'
	                             END AS estado
                            	 FROM solicitud
								 INNER JOIN inscripcion ON solicitud.idestudiante=inscripcion.idinscripcion
								 INNER JOIN conceptos   ON solicitud.idconcepto=conceptos.id
								 WHERE solicitud.idestudiante=$idestudiante");

}else{
		$sel=$con->query("SELECT   solicitud.id,
						       solicitud.idestudiante,
						       inscripcion.nombres,
						       inscripcion.apellidos,
						       solicitud.idconcepto,
						       conceptos.nombre_concepto,
						       conceptos.solicitud,
						       solicitud.fechahora,
                               solicitud.codliberacion,
                               solicitud.idmotivo,
                               motivocertificado.motivo,
                                 CASE
	                                 WHEN solicitud.estado=1 THEN 'SOLICITADO' 
	                                 WHEN solicitud.estado=2 THEN 'APROBADO'
	                                 WHEN solicitud.estado=3 THEN 'RECHAZADA'
	                                 WHEN solicitud.estado=4 THEN 'FACTURADA'
	                                END AS estado
								 FROM solicitud
								 INNER JOIN inscripcion 			oN solicitud.idestudiante=inscripcion.idinscripcion
								 INNER JOIN conceptos   			ON solicitud.idconcepto=conceptos.id
								 INNER JOIN motivocertificado 		ON solicitud.idmotivo=motivocertificado.id 
								 WHERE solicitud.estado=1" );

}
	//guardamos en un array multidimensional todos los datos de la consulta
	$i=0;
	$tabla = "";

    
 	while($f=$sel->fetch_assoc()){ 
    if($perfil==4){
    	if($f['descargable']==2){
             $opcion='<a href=\"../php/reporte_certificado.php?id='.$f['id'].'\" class=\"btn-sm btn-warning btn-flat\" title=\"Descargar Certificado\">Descargar</a>';
            }else{
          $opcion='Descarga Pendiente';
      	     }
    }else{
       $opcion='<a href=\"validar_certificado.php?id='.$f['id'].'\" data-toggle=\"modal\" data-target=\"#ModalValidarSolicitud\" class=\"btn-sm btn-danger btn-flat\">Validar</a>';
    }

	$tabla.='{"id":"'.$f['id'].'",
			  "nombres":"'.ucwords(strtolower($f['nombres'])).'",
			  "apellidos":"'.ucwords(strtolower($f['apellidos'])).'",
			  "nombre_concepto":"'.ucwords(strtolower($f['nombre_concepto'])).'",
			  "estado":"'.ucwords(strtolower($f['estado'])).'",
		      "fechahora":"'.$f['fechahora'].'",
		      "codliberacion":"'.$f['codliberacion'].'",		      
		      "motivo":"'.$f['motivo'].'",	
		      "descarga":"'.$opcion.'"},';
			  $i++;
	         }
			$tabla = substr($tabla,0, strlen($tabla) - 1);
		echo '{"data":['.$tabla.']}';		
    ?>



 
