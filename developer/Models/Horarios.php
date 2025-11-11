<?php
require_once('../Config/PDOconn.php');
class Horarios extends db{
    public function ListarHorarios(){
        $select="SELECT id_horario, 
                        nombre_horario,
                        dia_horario,
                        lun_horario,
                        mar_horario,
                        mier_horario,
                        juev_horario,
                        vier_horario,
                        sab_horario,
                        dom_horario, 
                        estado_horario FROM horario   ORDER BY id_horario ASC";
    $resultado =$this->table($select);
    return $resultado;
  }
  //función  para la sentencia sql de editar el de los horarios
  public function EditarEstadoHorarios($codigo, $estado){
    $sql="UPDATE horario SET estado_horario = :estado WHERE id_horario = :id_horario";

    $parametros = array(':id_horario' => $codigo, ':estado'=>$estado);

    $resultado = $this->query($sql, $parametros);
    return $resultado;
  }
  //fin función  para la sentencia estados de los programas
  //funcion validad horario
  /**/public function ValidarHorario($nombre, $dia){
    $sql="SELECT trim(nombre_horario)as nombre_horario, trim(dia_horario) as dia_horario FROM horario WHERE nombre_horario=:nombre_horario AND dia_horario=:dia_horario";

    $parametros = array(':nombre_horario' => $nombre,':dia_horario'=>$dia);

    $resultado = $this->row($sql, $parametros);
    return $resultado;
  }
  //fin funcion
  //función para ´la sentencia sql para actualizar la info de los horarios
  public function ActualizarHorarios($txtid_horario,
                                     $txtnombre_horario,
                                     $txtdia_horario,
                                     $txtlunes,
                                     $txtmartes,
                                     $txtmiercoles,
                                     $txtjueves,
                                     $txtviernes,
                                     $txtsabado,
                                     $txtdomingo,
                                     $txtestado_horario){
    $update = "UPDATE horario SET nombre_horario = :nombre_horario,
                                  dia_horario = :dia_horario,
                                  lun_horario =:lunes,
                                  mar_horario=:martes,
                                  mier_horario=:miercoles,
                                  juev_horario=:jueves,
                                  vier_horario=:viernes,
                                  sab_horario=:sabado,
                                  dom_horario=:domingo,
                                  estado_horario =:estado_horario WHERE id_horario = :id_horario";

    $params = array(':id_horario'=>$txtid_horario,
                    ':nombre_horario'=>$txtnombre_horario, 
                    ':dia_horario'=>$txtdia_horario,
                    ':lunes'=>$txtlunes,
                    ':martes'=>$txtmartes,
                    ':miercoles'=>$txtmiercoles,
                    ':jueves'=>$txtjueves,
                    ':viernes'=>$txtviernes,
                    ':sabado'=>$txtsabado,                 
                    ':domingo'=>$txtdomingo,          
                    ':estado_horario'=>$txtestado_horario);

    $resultado =$this->query($update, $params);
    return $resultado;
  }
  //fin función para la sentencia sql para actualizar la info de los programas 

  //función para ´la sentencia sql, para registrar la info de los programas
  public function GuardarHorarios($RnombreHorario,
                                  $RdiaHorario,
                                  $Rlunes,
                                  $Rmartes,
                                  $Rmiercoles,
                                  $Rjueves,
                                  $Rviernes,                                  
                                  $Rsabado,                                 
                                  $Rdomingo,                                 
                                  $RestadoHorario){
    $insert = "INSERT INTO horario(nombre_horario,
                                   dia_horario,
                                   lun_horario,
                                   mar_horario,
                                   mier_horario,
                                   juev_horario,
                                   vier_horario,
                                   sab_horario,
                                   dom_horario,
                                   estado_horario) VALUES (:nombre_horario,
                                                           :dia_horario,
                                                           :lunes,
                                                           :martes,
                                                           :miercoles,
                                                           :jueves,
                                                           :viernes,
                                                           :sabado,
                                                           :domingo,
                                                           :estado_horario)";

    $parametros = array(':nombre_horario'=>$RnombreHorario,
                        ':dia_horario'=>$RdiaHorario,
                        ':lunes'=>$Rlunes,
                        ':martes'=>$Rmartes,
                        ':miercoles'=>$Rmiercoles,
                        ':jueves'=>$Rjueves,
                        ':viernes'=>$Rviernes,
                        ':sabado'=>$Rsabado,
                        ':domingo'=>$Rdomingo,
                        ':estado_horario'=>$RestadoHorario);

    $resultado = $this->query($insert, $parametros);
    return $resultado;
  }
  //fin función para ´la sentencia sql, para registrar la info de los programas
}
?>