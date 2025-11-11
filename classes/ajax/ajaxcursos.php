<?php
	include('../conexion/conexion.php');
	$sel=$con->query("SELECT cursos.id,
                           cursos.idgrado,
                           grados.nombre_grado,
                           cursos.salon,
                           cursos.idjornada,
                           jornadas.nombre_jornada,
                           cursos.idsede,
                           sedes.nombre_sede
                     FROM cursos
                     INNER JOIN grados       ON cursos.idgrado=grados.id
                     INNER JOIN jornadas     ON cursos.idjornada=jornadas.id
                     INNER JOIN sedes        ON cursos.idsede=sedes.id
                     ORDER BY cursos.idgrado
                     ");
	//guardamos en un array multidimensional todos los datos de la consulta
	$i=0;
	$tabla = "";

	while($f=$sel->fetch_assoc()){  $dat[]=$f; 
	      $editar='<a href=\"editcurso.php?id='.$f['id'].'\" data-toggle=\"modal\" data-target=\"#ModalEditarCurso\" class=\"btn-sm btn-primary btn-flat\">Editar</a>';

	$tabla.='{"id":"'.$f['id'].'",
		      "nombre_grado":"'.ucfirst(strtolower($f['nombre_grado'])).'-'.$f['salon'].'",
		      "nombre_jornada":"'.ucfirst(strtolower($f['nombre_jornada'])).'",
		      "nombre_sede":"'.ucfirst(strtolower($f['nombre_sede'])).'",
	          "acciones":"'.$editar.'"},';
	$i++;
	}
	$tabla = substr($tabla,0, strlen($tabla) - 1);
	echo '{"data":['.$tabla.']}';		
    ?>