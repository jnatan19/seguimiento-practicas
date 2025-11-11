<?php
require_once('../Config/PDOconn.php');
class Inscribete extends db {


//función para insertar estudiantes en programa academico
 public function InscribirEstudiantes($txtRegistroIdentificacion,
                                      $txtRegistroTipoIdentificacion,
                                      $txtRegistroNombreEstudiante,
                                      $txtRegistroApellidoEstudiante,
                                      $txtRegistroEmail,
                                      $txtRegistroCelular,
                                      $txtRegistroTelefono,
                                      $txtRegistroFechaNacimiento,
                                      $txtRegistroBarrio,
                                      $txtRegistroDireccion,
                                      $txtRegistroCiudad,
                                      $txtRegistroColegio,
                                      $txtRegistroNivel,
                                      $txtRegistroGraduado,
                                      $txtRegistroUltimoA,
                                      $txtRegistroUltimoNivel,
                                      $txtRegistroEstadoCivil,
                                      $txtRegistroDiscapacidad,
                                      $txtRegistroMulticultura,
                                      $txtRegistroTipoSangre,
                                      $txtRegistroHijos,
                                      $txtRegistroEstrato,
                                      $txtRegistroTransporte,
                                      $txtRegistroZona,
                                      $txtRegistroOcupacion,
                                      $txtRegistroEps,
                                      $txtRegistroSede,
                                      $txtRegistroPeriodo,
                                      $txtRegistroPrograma,
                                      $txtRegistroHorario,
                                      $txtRegistroMedio,
                                      $txtRegistroConvenio,
                                      $txtRegistroOrigen,                                   
                                      $txtRegistroAcudiente,
                                      $txtRegistroTipoDocumento,
                                      $txtRegistroDocumentoAcudiente,
                                      $txtRegistroNacimientoAcudiente,
                                      $txtRegistroGeneroAcudiente,
                                      $txtRegistroCelularAcudiente,
                                      $txtRegistroParentescoAcudiente,
                                      $txtusuario_registra,
                                      $txtpassword_estudiante,
                                      $txtRegistroPerfil
                                     ){

     $insert = "INSERT INTO inscripcion (identificacion,
                                          tipo_identificacionfk,
                                          nombre_estudiante,
                                          apellido_estudiante,
                                          email_estudiante,
                                          celular_estudiante,
                                          telefono_estudiante,
                                          fecha_nacimiento,
                                          barrio_estudiante,
                                          direccion_estudiante,
                                          ciudad_estudiantefk,
                                          id_colegiofk,
                                          nivel_academico,
                                          graduado,
                                          ultimo_anio,
                                          ultimo_nivel_aprobado,
                                          estado_civil,
                                          discapacidad,
                                          multicultura,
                                          tipo_sangre,
                                          numero_hijo,
                                          estrato,
                                          medio_transporte,
                                          zona,
                                          ocupacion,
                                          id_epsfk,
                                          id_sede_inscripcionfk,
                                          id_periodo_inscripcionfk,
                                          id_programa_inscripcionfk,
                                          id_horario_inscripcionfk,
                                          id_medio_inscripcionfk,
                                          id_convenio_inscripcionfk,
                                          registro_origen,
                                          nombre_acudiente,
                                          tipo_identidad_acudiente,
                                          numero_documento_acudiente,
                                          fecha_nacimiento_acudiente,
                                          genero_acudiente,
                                          celular_acudiente,
                                          parentesco,
                                          estado_registro,
                                          estado_inscripcion,
                                          fecha_inscripcion,
                                          usuario_registra_inscripcion,
                                          tipo_inscripcion,
                                          password_estudiante,
                                          foto_estudiante,
                                          id_inscripcion_perfilfk)
                 VALUES(:identificacion,
                        :tipo_identificacionfk,
                        :nombre_estudiante,
                        :apellido_estudiante,
                        :email_estudiante,
                        :celular_estudiante,
                        :telefono_estudiante,
                        :fecha_nacimiento,
                        :barrio_estudiante,
                        :direccion_estudiante,
                        :ciudad_estudiante,
                        :id_colegiofk,
                        :nivel_academico,
                        :graduado,
                        :ultimo_anio,
                        :ultimo_nivel_aprobado,
                        :estado_civil,
                        :discapacidad,
                        :multicultura,
                        :tipo_sangre,
                        :numero_hijo,
                        :estrato,
                        :medio_transporte,
                        :zona,
                        :ocupacion,
                        :id_epsfk,
                        :id_sede_inscripcionfk,
                        :id_periodo_inscripcionfk,
                        :id_programa_inscripcionfk,
                        :id_horario_inscripcionfk,
                        :id_medio_inscripcionfk,
                        :id_convenio_inscripcionfk,
                        :registro_origen,
                        :nombre_acudiente,
                        :tipo_identidad_acudiente,
                        :numero_documento_acudiente,
                        :fecha_nacimiento_acudiente,
                        :genero_acudiente,
                        :celular_acudiente,
                        :parentesco,
                        :estado_registro,
                        :estado_inscripcion,
                        :fecha_inscripcion,
                        :usuario_registra_inscripcion,
                        :tipo_inscripcion,
                        :password_estudiante,
                        :foto_estudiante,
                        :id_inscripcion_perfilfk)";

             $params=array(':identificacion'=>$txtRegistroIdentificacion,
                           ':tipo_identificacionfk'=>$txtRegistroTipoIdentificacion,
                           ':nombre_estudiante'=>$txtRegistroNombreEstudiante,
                           ':apellido_estudiante'=>$txtRegistroApellidoEstudiante,
                           ':email_estudiante'=>$txtRegistroEmail,
                           ':celular_estudiante'=>$txtRegistroCelular,
                           ':telefono_estudiante'=>$txtRegistroTelefono,
                           ':fecha_nacimiento'=>$txtRegistroFechaNacimiento,
                           ':barrio_estudiante'=>$txtRegistroBarrio,
                           ':direccion_estudiante'=>$txtRegistroDireccion,
                           ':ciudad_estudiante'=>$txtRegistroCiudad,
                           ':id_colegiofk'=>$txtRegistroColegio,
                           ':nivel_academico'=>$txtRegistroNivel,
                           ':graduado'=>$txtRegistroGraduado,
                           ':ultimo_anio'=>$txtRegistroUltimoA,
                           ':ultimo_nivel_aprobado'=>$txtRegistroUltimoNivel,
                           ':estado_civil'=>$txtRegistroEstadoCivil,
                           ':discapacidad'=>$txtRegistroDiscapacidad,
                           ':multicultura'=>$txtRegistroMulticultura,
                           ':tipo_sangre'=>$txtRegistroTipoSangre,
                           ':numero_hijo'=>$txtRegistroHijos,
                           ':estrato'=>$txtRegistroEstrato,
                           ':medio_transporte'=>$txtRegistroTransporte,
                           ':zona'=>$txtRegistroZona,
                           ':ocupacion'=>$txtRegistroOcupacion,
                           ':id_epsfk'=>$txtRegistroEps,
                           ':id_sede_inscripcionfk'=>$txtRegistroSede,
                           ':id_periodo_inscripcionfk'=>$txtRegistroPeriodo,
                           ':id_programa_inscripcionfk'=>$txtRegistroPrograma,
                           ':id_horario_inscripcionfk'=>$txtRegistroHorario,
                           ':id_medio_inscripcionfk'=>$txtRegistroMedio,
                           ':id_convenio_inscripcionfk'=>$txtRegistroConvenio,
                           ':registro_origen'=>$txtRegistroOrigen,                        
                           ':nombre_acudiente'=>$txtRegistroAcudiente,
                           ':tipo_identidad_acudiente'=>$txtRegistroTipoDocumento,
                           ':numero_documento_acudiente'=>$txtRegistroDocumentoAcudiente,
                           ':fecha_nacimiento_acudiente'=>$txtRegistroNacimientoAcudiente,
                           ':genero_acudiente'=>$txtRegistroGeneroAcudiente,
                           ':celular_acudiente'=>$txtRegistroCelularAcudiente,
                           ':parentesco'=>$txtRegistroParentescoAcudiente,
                           ':estado_registro'=>'1',
                           ':estado_inscripcion'=>'on',
                           ':fecha_inscripcion'=> $this->datetimeNow(),
                           ':usuario_registra_inscripcion'=>$txtusuario_registra,
                           ':tipo_inscripcion'=>'LINK ASESOR',
                           ':password_estudiante'=>$txtpassword_estudiante,
                           ':foto_estudiante'=>'assets/images/fotoperfil/user.png',
                           ':id_inscripcion_perfilfk'=>$txtRegistroPerfil);
                $respuesta = $this->query($insert, $params);
                return $respuesta;
    }
//fin función para insertar estudiantes

// función sql para validar nombre del colegio
 function ValidarEntradaColegio($nombre){
    $select = "SELECT nombre_colegio FROM  colegio WHERE  nombre_colegio=:nombre_colegio";
    $params = array(':nombre_colegio' => $nombre);
    $resultado = $this->row($select, $params);
    return $resultado;
   }


// función sql para registrar colegios
 function GuardarColegio($nombre){
    $insert = "INSERT INTO colegio (nombre_colegio,
                                    estado_colegio)
                           VALUES  (:nombre_colegio,
                                    :estado_colegio)";
                       $params =  array(':nombre_colegio' =>$nombre,
                                        ':estado_colegio' => 'on');
                       $resultado = $this ->query($insert, $params);
                      return $resultado;
   }

//funcion para gurdar eps
function GuardarNuevaEps($txteps){
  $select ="INSERT  into eps(nombre_eps)values(:nombre_eps)";
  $parametros = array(':nombre_eps'=>$txteps);
  $resultado = $this->query($select,$parametros);
  return $resultado;
 }  

 //funcion para validar la eps
 function ValidarEntradaEps($txteps){
    $select = "SELECT nombre_eps FROM  eps WHERE  nombre_eps=:nombre_eps";
    $params = array(':nombre_eps' => $txteps);
    $resultado = $this->row($select, $params);
    return $resultado;
   }


 
}

