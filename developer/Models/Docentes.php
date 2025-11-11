<?php
require_once("../Config/PDOconn.php");
//
class Docentes extends db
{
  public function eliminarFormacionAcademica($id_modal_eliminar)
  {
    $delete = "DELETE FROM formacion_academica_docente WHERE id=:id";
    $parametros = array(":id" => $id_modal_eliminar);
    $result = $this->query($delete, $parametros);
    return $result;
  }
  public function eliminarFormacionPedagogica($id_modal_eliminar)
  {
    $delete = "DELETE FROM formacion_pdagogica_docente WHERE id=:id";
    $parametros = array(":id" => $id_modal_eliminar);
    $result = $this->query($delete, $parametros);
    return $result;
  }
  public function eliminarExperienciaDocente($id_modal_eliminar)
  {
    $delete = "DELETE FROM experiencia_docente WHERE id=:id";
    $parametros = array(":id" => $id_modal_eliminar);
    $result = $this->query($delete, $parametros);
    return $result;
  }
  public function eliminarRegistroActualizacion($id_modal_eliminar)
  {
    $delete = "DELETE FROM formacion_actualizacion_docente WHERE id=:id";
    $parametros = array(":id" => $id_modal_eliminar);
    $result = $this->query($delete, $parametros);
    return $result;
  }
  public function listar_experiencia_como_docente($id_docente) 
  {
    $tipo = "DOCENTE";
    $select = "SELECT id, cargo, empresa, inicio, fin, descripcion_funciones FROM experiencia_docente WHERE id_docentefk=:id_docentefk AND tipo_experiencia=:tipo_experiencia";
    $params = array(":id_docentefk" => $id_docente, ":tipo_experiencia" => $tipo);
    $result = $this->table($select, $params);
    return $result;
  }
  public function listar_experiencia_area($id_docente)
  {
    $tipo = "AREA";
    $select = "SELECT id, cargo, empresa, inicio, fin, descripcion_funciones FROM experiencia_docente WHERE id_docentefk=:id_docentefk AND tipo_experiencia=:tipo_experiencia";
    $params = array(":id_docentefk" => $id_docente, ":tipo_experiencia" => $tipo);
    $result = $this->table($select, $params);
    return $result;
  }
  public function aniadirExperienciaDocente($id_docente, $txtNombre_puesto, $txtnombre_empresa, $txtinicio_labor, $txtfin_labor, $txtdescripcion_funciones)
  {
    $tipo = "DOCENTE";
    $insert = "INSERT INTO experiencia_docente(id_docentefk, cargo, empresa, inicio, fin, descripcion_funciones, tipo_experiencia) VALUES (:id_docentefk, :cargo, :empresa, :inicio, :fin, :descripcion_funciones, :tipo_experiencia)";
    $params = array(":cargo" => $txtNombre_puesto, ":empresa" => $txtnombre_empresa, ":inicio" => $txtinicio_labor, ":fin" => $txtfin_labor, ":descripcion_funciones" => $txtdescripcion_funciones, ":tipo_experiencia" => $tipo, ":id_docentefk" => $id_docente);
    $result = $this->query($insert, $params);
    return $result;
  }
  public function aniadirExperienciaArea($id_docente, $txtNombre_puesto, $txtnombre_empresa, $txtinicio_labor, $txtfin_labor, $txtdescripcion_funciones)
  {
    $tipo = "AREA";
    $insert = "INSERT INTO experiencia_docente(id_docentefk, cargo, empresa, inicio, fin, descripcion_funciones, tipo_experiencia) VALUES (:id_docentefk, :cargo, :empresa, :inicio, :fin, :descripcion_funciones, :tipo_experiencia)";
    $params = array(":cargo" => $txtNombre_puesto, ":empresa" => $txtnombre_empresa, ":inicio" => $txtinicio_labor, ":fin" => $txtfin_labor, ":descripcion_funciones" => $txtdescripcion_funciones, ":tipo_experiencia" => $tipo, ":id_docentefk" => $id_docente);
    $result = $this->query($insert, $params);
    return $result;
  }
  public function editarExperienciaDocente($id_experiencia, $txtNombre_puesto, $txtnombre_empresa, $txtinicio_labor, $txtfin_labor, $txtdescripcion_funciones)
  {
    $edit = "UPDATE experiencia_docente SET cargo=:cargo,empresa=:empresa,inicio=:inicio,fin=:fin,descripcion_funciones=:descripcion_funciones WHERE id=:id";
    $parametros = array(":id" => $id_experiencia, ":cargo" => $txtNombre_puesto, ":empresa" => $txtnombre_empresa, ":inicio" => $txtinicio_labor, ":fin" => $txtfin_labor, ":descripcion_funciones" => $txtdescripcion_funciones);
    $resultado = $this->query($edit, $parametros);
    return $resultado;
  }
  public function editarExperienciaArea($id_experiencia, $txtNombre_puesto, $txtnombre_empresa, $txtinicio_labor, $txtfin_labor, $txtdescripcion_funciones)
  {
    $edit = "UPDATE experiencia_docente SET cargo=:cargo,empresa=:empresa,inicio=:inicio,fin=:fin,descripcion_funciones=:descripcion_funciones WHERE id=:id";
    $parametros = array(":id" => $id_experiencia, ":cargo" => $txtNombre_puesto, ":empresa" => $txtnombre_empresa, ":inicio" => $txtinicio_labor, ":fin" => $txtfin_labor, ":descripcion_funciones" => $txtdescripcion_funciones);
    $resultado = $this->query($edit, $parametros);
    return $resultado;
  }
  public function listar_actualizaciones($id_docente)
  {
    $select = "SELECT id, nombre_curso, entidad_certificadora, intensidad_horaria, fecha FROM formacion_actualizacion_docente WHERE id_docentefk=:id_docentefk";
    $params = array(":id_docentefk" => $id_docente);
    $result = $this->table($select, $params);
    return $result;
  }
  public function editarActualizacion($id_actualizacion, $txtnombre_curso_actualizacion, $txtintencidad_horaria_actualizacion, $txtentidad_actualizacion, $txtfecha_actualizacion)
  {
    $edit = "UPDATE formacion_actualizacion_docente SET nombre_curso=:nombre_curso,entidad_certificadora=:entidad_certificadora,intensidad_horaria=:intensidad_horaria,fecha=:fecha WHERE id=:id";
    $params = array(":nombre_curso" => $txtnombre_curso_actualizacion, ":entidad_certificadora" => $txtentidad_actualizacion, ":intensidad_horaria" => $txtintencidad_horaria_actualizacion, ":fecha" => $txtfecha_actualizacion, ":id" => $id_actualizacion);
    $result = $this->query($edit, $params);
    return $result;
  }
  public function aniadirActualizacion($id_docente, $txtnombre_curso_actualizacion, $txtintencidad_horaria_actualizacion, $txtentidad_actualizacion, $txtfecha_actualizacion)
  {
    $insert = "INSERT INTO formacion_actualizacion_docente (nombre_curso, entidad_certificadora, intensidad_horaria, fecha, id_docentefk) VALUES (:nombre_curso, :entidad_certificadora, :intensidad_horaria, :fecha, :id_docentefk)";
    $params = array(":nombre_curso" => $txtnombre_curso_actualizacion, ":entidad_certificadora" => $txtentidad_actualizacion, ":intensidad_horaria" => $txtintencidad_horaria_actualizacion, ":fecha" => $txtfecha_actualizacion, ":id_docentefk" => $id_docente);
    $result = $this->query($insert, $params);
    return $result;
  }
  public function listarFormacionPedagogica($id_docente)
  {
    $select = "SELECT fpd.id AS id, fpd.titulo_obtenido AS titulo_obtenido, fpd.entidad_certificadora AS entidad_certificadora, fpd.departamentofk AS departamentofk, fpd.ciudadfk AS ciudadfk, fpd.direccion AS direccion, fpd.fecha AS fecha, dep.nombre_departamento AS departamento, mun.nombre_municipio AS municipio FROM formacion_pdagogica_docente fpd INNER JOIN departamentos dep ON dep.id_departamento=fpd.departamentofk INNER JOIN municipio mun ON mun.id_municipio=fpd.ciudadfk WHERE id_docentefk=:id_docentefk";
    $params = array(":id_docentefk" => $id_docente);
    $result = $this->table($select, $params);
    return $result;
  }
  public function editarFormacionPedagogica($id_fpedagogica, $txttitulo_fpedagogica, $txtentidad_fpedagogica, $txtfecha_fpedagogica, $txtdepartamento_fpedagogica, $txtciudad_fpedagogica, $txtdireccion_fpedagogica)
  {
    $edit = "UPDATE formacion_pdagogica_docente SET titulo_obtenido=:titulo_obtenido, entidad_certificadora=:entidad_certificadora, departamentofk=:departamentofk, ciudadfk=:ciudadfk, direccion=:direccion, fecha=:fecha WHERE id=:id";
    $params = array(":id" => $id_fpedagogica, ":titulo_obtenido" => $txttitulo_fpedagogica, ":entidad_certificadora" => $txtentidad_fpedagogica, ":departamentofk" => $txtdepartamento_fpedagogica, ":ciudadfk" => $txtciudad_fpedagogica, ":direccion" => $txtdireccion_fpedagogica, ":fecha" => $txtfecha_fpedagogica);
    $result = $this->query($edit, $params);
    return $result;
  }
  public function aniadirFormacionPedagogica($id_docente, $txttitulo_fpedagogica, $txtentidad_fpedagogica, $txtfecha_fpedagogica, $txtdepartamento_fpedagogica, $txtciudad_fpedagogica, $txtdireccion_fpedagogica)
  {
    $insert = "INSERT INTO formacion_pdagogica_docente(id_docentefk, titulo_obtenido, entidad_certificadora, departamentofk, ciudadfk, direccion, fecha) VALUES (:id_docentefk, :titulo_obtenido, :entidad_certificadora, :departamentofk, :ciudadfk, :direccion, :fecha)";
    $params = array(":id_docentefk" => $id_docente, ":titulo_obtenido" => $txttitulo_fpedagogica, ":entidad_certificadora" => $txtentidad_fpedagogica, ":departamentofk" => $txtdepartamento_fpedagogica, ":ciudadfk" => $txtciudad_fpedagogica, ":direccion" => $txtdireccion_fpedagogica, ":fecha" => $txtfecha_fpedagogica);
    $result = $this->query($insert, $params);
    return $result;
  }
  public function listarFormacionAcademica($id_docente)
  {
    $select = "SELECT fad.id, fad.tipo_formacion, fad.titulo_obtenido, fad.entidad_certificadora, fad.termino_estudios, fad.fecha_inicio, fad.fecha_finaliza, mun.nombre_municipio AS municipio, fad.municipiofk, dep.nombre_departamento AS departamento, fad.departamentofk, fad.direccion FROM formacion_academica_docente fad INNER JOIN departamentos dep ON dep.id_departamento=fad.departamentofk INNER JOIN municipio mun ON mun.id_municipio=fad.municipiofk WHERE id_docentefk=:id_docente";
    $params = array(":id_docente" => $id_docente);
    $resultado = $this->table($select, $params);
    return $resultado;
  }
  public function editarFormacionAcademica($txtnivel_facademica, $txttitulo_facademica, $txtentidad_facademica, $txtdepartamento_facademica, $txtciudad_facademica, $txtdireccion_facademica, $terminoSIoNO, $txtinicio_facamedica, $txtfinalizo_facademica, $txtid_facademica)
  {
    $update = "UPDATE formacion_academica_docente SET tipo_formacion=:tipo_formacion, titulo_obtenido=:titulo_obtenido, entidad_certificadora=:entidad_certificadora, termino_estudios=:termino_estudios, fecha_inicio=:fecha_inicio, fecha_finaliza=:fecha_finaliza, municipiofk=:municipiofk, departamentofk=:departamentofk, direccion=:direccion WHERE id=:id";
    $params = array(":id" => $txtid_facademica, ":tipo_formacion" => $txtnivel_facademica, ":titulo_obtenido" => $txttitulo_facademica, ":entidad_certificadora" => $txtentidad_facademica, ":termino_estudios" => $terminoSIoNO, ":fecha_inicio" => $txtinicio_facamedica, ":fecha_finaliza" => $txtfinalizo_facademica, ":municipiofk" => $txtciudad_facademica, ":departamentofk" => $txtdepartamento_facademica, ":direccion" => $txtdireccion_facademica,);
    $resultado = $this->query($update, $params);
    return $resultado;
  }
  public function aniadirFormacionAcademica($txtnivel_facademica, $txttitulo_facademica, $txtentidad_facademica, $txtdepartamento_facademica, $txtciudad_facademica, $txtdireccion_facademica, $terminoSIoNO, $txtinicio_facamedica, $txtfinalizo_facademica, $id_docente)
  {
    $insert = "INSERT INTO formacion_academica_docente(id_docentefk, tipo_formacion, titulo_obtenido, entidad_certificadora, termino_estudios, fecha_inicio, fecha_finaliza, municipiofk, departamentofk, direccion) VALUES (:id_docentefk, :tipo_formacion, :titulo_obtenido, :entidad_certificadora, :termino_estudios, :fecha_inicio, :fecha_finaliza, :municipiofk, :departamentofk, :direccion)";
    $params = array(":id_docentefk" => $id_docente, ":tipo_formacion" => $txtnivel_facademica, ":titulo_obtenido" => $txttitulo_facademica, ":entidad_certificadora" => $txtentidad_facademica, ":termino_estudios" => $terminoSIoNO, ":fecha_inicio" => $txtinicio_facamedica, ":fecha_finaliza" => $txtfinalizo_facademica, ":municipiofk" => $txtciudad_facademica, ":departamentofk" => $txtdepartamento_facademica, ":direccion" => $txtdireccion_facademica);
    $resultado = $this->query($insert, $params);
    return $resultado;
  }
  public function guardarDatosBasicosDocente($id, $cedula, $nombres, $apellidos, $correo, $correoPersonal, $fechaNacimiento, $telefono1, $telefono2, $genero, $tipoContrato)
  {
    $update = "UPDATE docente SET cedula_docente=:cedula_docente, nombre_docente=:nombre_docente, apellido_docente=:apellido_docente, email_docente=:email_docente, email_personal_docente=:email_personal_docente, fecha_nacimiento_doc=:fecha_nacimiento_doc, telefono_docente=:telefono_docente, telefono2_docente=:telefono2_docente, genero_docente=:genero_docente, tipo_contrato_docente=:tipo_contrato_docente WHERE id_docente=:id";
    $parametros = array(":cedula_docente" => $cedula, ":nombre_docente" => $nombres, ":apellido_docente" => $apellidos, ":email_docente" => $correo, ":email_personal_docente" => $correoPersonal, ":fecha_nacimiento_doc" => $fechaNacimiento, ":telefono_docente" => $telefono1, ":telefono2_docente" => $telefono2, ":genero_docente" => $genero, ":tipo_contrato_docente" => $tipoContrato, ":id" => $id);
    $respuesta = $this->query($update, $parametros);
    return $respuesta;
  }
  public function ListarDocentes()
  {
    $select = "SELECT * FROM docente ORDER BY id_docente ASC";
    $respuesta = $this->table($select);
    return $respuesta;
  }

  public function BuscarDocente($id_docente)
  {
    $select = "SELECT cedula_docente, nombre_docente, apellido_docente, email_docente, email_personal_docente, fecha_nacimiento_doc, telefono_docente, telefono2_docente, genero_docente, tipo_contrato_docente, foto_docente FROM docente WHERE id_docente=$id_docente";
    $respuesta = $this->row($select);
    return $respuesta;
  }
  public function guardarFotoDocente($id, $foto)
  {
    $update = "UPDATE docente SET foto_docente=:foto WHERE id_docente=:id";
    $parametros = array(":foto" => $foto, ":id" => $id);
    $respuesta = $this->query($update, $parametros);
    return $respuesta;
  }


  public function EditarEstadoDocentes($codigo, $estado)
  {
    $update = "UPDATE docente SET estado_docente=:estado WHERE id_docente=:id_docente";
    $parametros = array(":id_docente" => $codigo, ":estado" => $estado);
    $resultado = $this->query($update, $parametros);
    return $resultado;
  }


  public function ActualizarInfoDocentes($txtIdDocente, $txtIdentificacion, $txtGenero, $txtnombreDocente, $txtApellidoDocente, $txtEmailDocente, $txtTelefonoDocente, $txtEstadoDocente)
  {
    $update = "UPDATE docente SET nombre_docente=:nombre, apellido_docente=:apellido, cedula_docente=:cedula, genero_docente=:genero_docente, email_docente=:email, telefono_docente=:telefono, estado_docente=:estado_docente WHERE id_docente=:id ";
    $parametros = array(":id" => $txtIdDocente, ":nombre" => $txtnombreDocente, ":apellido" => $txtApellidoDocente, ":cedula" => $txtIdentificacion, ":genero_docente" => $txtGenero, ":email" => $txtEmailDocente, ":telefono" => $txtTelefonoDocente, ":estado_docente" => $txtEstadoDocente);
    $respuesta = $this->query($update, $parametros);
    return $respuesta;
  }


  public function ValidarIdentificacion($identificacion)
  {
    $select = "SELECT cedula_docente FROM docente WHERE cedula_docente=:cedula_docente";
    $parametros = array(":cedula_docente" => $identificacion);
    $respuesta = $this->row($select, $parametros);
    return $respuesta;
  }


  public function ValidarCorreo($email)
  {
    $select = "SELECT email FROM usuario u, inscripcion i , docente d WHERE u.email=:email_docente OR i.email_estudiante=:email_docente OR d.email_docente=:email_docente GROUP BY 1 OR 2 OR 3";
    $parametros = array(":email_docente" => $email);
    $respuesta = $this->row($select, $parametros);
    return $respuesta;
  }


  public function RegistrarInfoDocentes($RIdentificacion, $RnombreDocente, $RApellidoDocente, $REmailDocente, $RTelefonoDocente, $REstadoDocente, $RGenero, $Rid_perfil, $RPassword)
  {
    $insert = "INSERT INTO docente (cedula_docente, nombre_docente, apellido_docente, email_docente, telefono_docente, estado_docente, fecha_registro, genero_docente, id_perfilfk, password_docente) VALUES (:cedula, :nombre, :apellido, :email, :telefono, :estado, :fecharegistro, :genero_docente, :id_perfilfk, :password_docente)";
    $params = array(":cedula" => $RIdentificacion, ":nombre" => $RnombreDocente, ":apellido" => $RApellidoDocente, ":email" => $REmailDocente, ":telefono" => $RTelefonoDocente, ":estado" => $REstadoDocente, ":fecharegistro" => $this->datetimenow(), ":genero_docente" => $RGenero, ":id_perfilfk" => $Rid_perfil, ":password_docente" => $RPassword);
    $resultado = $this->query($insert, $params);
    return $resultado;
  }
}
