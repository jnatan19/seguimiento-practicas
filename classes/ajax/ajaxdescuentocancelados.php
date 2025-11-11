
<?php
	include('../conexion/conexion.php');
    
    ////consulta para data table cartera descuentos cancelados//

	$sel=$con->query("SELECT   autorizacion.id,
		                       autorizacion.idestudiante,
						       inscripcion.nombres,
						       inscripcion.apellidos,
						       matricurso.idinscripcion,
						       matricurso.idcurso,
						       cursos.idhorario,
						       horario.horario,
						       horario.horas,
						       horario.idjornada,
						       jornada.nombre_jornada,
						       autorizacion.valorconcepto,
						       autorizacion.valordescuento,
						       autorizacion.nuevovalor,
						       autorizacion.observacion,
						       autorizacion.fechahora,
						       autorizacion.idconcepto,
						       conceptos.nombre_concepto,
                               autorizacion.registra,
                               autorizacion.ordena,
                               autorizacion.registracancela,
                               autorizacion.fechahoracancela,
                               autorizacion.observacioncancela,
						        CASE 
	                                               WHEN autorizacion.estado=1 THEN 'SOLICITADO' 
	                                               WHEN autorizacion.estado=2 THEN 'APROBADO'
	                                               WHEN autorizacion.estado=3 THEN 'CANCELADO'
	                                               WHEN autorizacion.estado=4 THEN 'GENERADO'
	                                               END AS estado	 
							   FROM
							    autorizacion
								INNER JOIN matricurso  ON autorizacion.idestudiante=matricurso.idinscripcion
								INNER JOIN inscripcion ON matricurso.idinscripcion=inscripcion.idinscripcion 
								INNER JOIN cursos      ON matricurso.idcurso=cursos.id
								INNER JOIN horario     ON cursos.idhorario=horario.id
								INNER JOIN jornada     ON horario.idjornada=jornada.id
	                            INNER JOIN conceptos   ON autorizacion.idconcepto=conceptos.id WHERE autorizacion.estado=3");

	//guardamos en un array multidimensional todos los datos de la consulta
	$i=0;
	$tabla = "";
	while($f=$sel->fetch_assoc()){ 	
	$tabla.='{"id":"'.$f['id'].'",
	          "nombres":"'.ucwords(strtolower($f['nombres'].' '.$f['apellidos'])).'",
			  "nombre_concepto":"'.ucwords(strtolower($f['nombre_concepto'])).'",
			  "valorconcepto":"'.number_format($f['valorconcepto']).'",
			  "valordescuento":"'.number_format($f['valordescuento']).'",
			  "nuevovalor":"'.number_format($f['nuevovalor']).'",
              "observacion":"'.ucfirst($f['observacion']).'",
              "estado":"'.ucwords(strtolower($f['estado'])).'",
              "registracancela":"'.ucwords(strtolower($f['registracancela'])).'",
              "fechahoracancela":"'.$f['fechahoracancela'].'",
              "observacioncancela":"'.ucwords(strtolower($f['observacioncancela'])).'"},';
	$i++;
	}
	$tabla = substr($tabla,0, strlen($tabla) - 1);
	echo '{"data":['.$tabla.']}';		
    ?>