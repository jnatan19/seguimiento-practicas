<?php
	include('../conexion/conexion.php');

	

	$sel=$con->query("SELECT   usuario.id,
                               usuario.nombre,
                               usuario.email,
                               usuario.idperfil,
                               usuperfil.nom_perfil,
                               CASE usuario.estado
                                    WHEN 1 THEN 'Activo'
                                    WHEN 2 THEN 'Inactivo'
                               END AS estado,
															 CASE usuario.sesion
                                    WHEN 1 THEN 'Desconectado'
                                    WHEN 2 THEN 'Conectado'
                               END AS sesion
                               
                               FROM usuario
                               INNER JOIN usuperfil ON usuario.idperfil=usuperfil.id");
	//guardamos en un array multidimensional todos los datos de la consulta
	$i=0;
	$x=1;
	$tabla = "";
	
    while($f=$sel->fetch_assoc()){ 
   
    '<input type=\"hidden\" name=\"estado'.$x.'\"     id=\"estado'.$x.'\"    value=\"'.$f['id'].'\" >';
    '<input type=\"hidden\" name=\"sesion'.$x.'\"     id=\"sesion'.$x.'\"    value=\"'.$f['id'].'\" >';
	  '<input type=\"hidden\" name=\"idusuario'.$x.'\"  id=\"idusuario'.$x.'\" value=\"'.$f['id'].'\" >';
   
	 $estado='<button onclick=\"estado_usuario('.$x.')\"  class=\"btn-sm btn-success btn-flat\">'.$f['estado'].'</<button>';

	 $sesion='<a onclick=\"sesion_usuario('.$x.')\" href=\"\"  class=\"btn-sm btn-danger btn-flat\">'.$f['sesion'].'</a>';

   $editar='<a href=\"../inicio/editusuario.php?id='.$f['id'].'\"  data-toggle=\"modal\" data-target=\"#ModalEditarUsuario\" class=\"btn-sm btn-primary btn-flat\">Editar</a>';
   
   $eliminar='<a onclick=\"eliminar_usuario('.$x.')\" href=\"\"  class=\"btn-sm btn-danger btn-flat\">Eliminar</a>';
	
  $tabla.='{"nombre":"'. ucwords(strtolower(utf8_decode($f['nombre']))).'",
              "email":"'.ucwords(strtolower(utf8_decode($f['email']))).'",
              "nom_perfil":"'.ucwords(strtolower(utf8_decode($f['nom_perfil']))).'", 
              "estado":"'.$estado.'",   
              "sesion":"'.$sesion.'",                   
              "acciones":"'.$editar.' '.$eliminar.' "},';
	$i++;
	$x++;
	}
	$tabla = substr($tabla,0, strlen($tabla) - 1);
	echo '{"data":['.$tabla.']}';	
   
    ?>

    