<?php
require_once('../Config/PDOconn.php');

class Alternancia extends db {

//funcion para la validacion de la cedula 
   public function BuscarAlternancia($txtidentidad){        
    $select = "SELECT  identidad,
                       nombre_estudiante,
                       telefono,
                       celular,
                       programa_academico,
                       horario,
                       modulo,
                       curso,
                       estado,
                       fecha_registro
                       FROM poblacion  WHERE identidad =:identidad";
                       $parametros = array(':identidad' =>$txtidentidad);
                       $resultado = $this->row($select,$parametros);
    return $resultado;
 }



 public function ValidarEncuesta($txtidentidad){
     $select = "SELECT identidad,
                       estado
                       FROM poblacion  WHERE identidad =:identidad AND estado=2";
                       $parametros = array(':identidad' =>$txtidentidad);
                       $resultado = $this->row($select,$parametros);
      return $resultado;
 }



//función  para la actualizacion de las encuestas
 public function ActalizarEncuesta($txtidentidad, $txtnombre, $txtcelular, $txttelefono, $txtrespuesta,$txtRegistroEdad, $txtRegistroPrograma){
        $estado=2;
        $sql="UPDATE poblacion  SET nombre_estudiante=:nombre_estudiante,
                                    celular=:celular,
                                    telefono=:telefono,
                                    respuesta=:respuesta,
                                    estado=:estado,
                                    edad=:edad,
                                    programa_academico=:programa_academico,
                                    fecha_registro=:fecha_registro WHERE identidad=:identidad";
        $parametros = array(':identidad' => $txtidentidad,
                            ':nombre_estudiante'=>$txtnombre,
                            ':celular'=>$txtcelular,
                            ':telefono'=>$txttelefono,
                            ':respuesta'=>$txtrespuesta,
                            ':edad'=>$txtRegistroEdad,
                            ':programa_academico'=>$txtRegistroPrograma,
                            ':fecha_registro'=>$this->datetimeNow(),
                            ':estado'=>$estado);
        $resultado = $this->query($sql, $parametros);
    return $resultado;
    }
//fin función  para la sentencia sql de editar el estado de las sedes


 public function GuardarRegistro ($txtidentidad,$txtnombre,$txtcelular,$txtprograma, $txtmodulo, $txthorario, $txtcurso){
       
        $sql="INSERT INTO poblacion (identidad,
                                     nombre_estudiante,
                                     celular,
                                     programa_academico,
                                     modulo,
                                     horario,
                                     curso)
                                     values(:identidad,
                                            :nombre_estudiante,
                                            :celular,
                                            :programa_academico,
                                            :modulo,
                                            :horario,
                                            :curso)";

        $parametros = array(':identidad' => $txtidentidad,
                            ':nombre_estudiante'=>$txtnombre,
                            ':celular'=>$txtcelular,
                            ':programa_academico'=>$txtprograma,
                            ':modulo'=>$txtmodulo,
                            ':horario'=>$txthorario,
                            ':curso'=>$txtcurso);
        $resultado = $this->query($sql, $parametros);
        return $resultado;
      }

    
 
   }

?>
