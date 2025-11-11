<?php
require_once('../Config/PDOconn.php');
class Periodos extends db {
//función sql para listar todos los periodos
      public function ListarPeriodos(){

        $select = "SELECT id_periodo, periodo, fechainicio, fechafin, estado_periodo FROM periodo
        ORDER BY periodo ASC ";
        $resultado = $this->table($select);
        return $resultado; 
      } 
//función sql para listar todos los periodos

//función  para la sentencia sql de editar el estado de las programas
    public function EditarEstadoPeriodos($codigo, $estado){
        
        $sql="UPDATE periodo SET estado_periodo = :estado WHERE id_periodo = :id_periodo";
        $parametros = array(':id_periodo' => $codigo, ':estado'=>$estado);
        $resultado = $this->query($sql, $parametros);
        return $resultado;
  
     }
//fin función  para la sentencia sql de editar el estado de las programas

//función sql para cargar módulos en el combobox
 /*  public function CargarModulos(){
      $select ="SELECT id_modulo as cod, nombre_modulo as nombre FROM modulo WHERE estado_modulo = 'on' ORDER BY id_modulo ASC";
      $resultado = $this->table($select);
      return $resultado;
  } */
//fin función sql para cargar módulos en el combobox

// función sql para actualizar info de periodos
  public function ActualizarInfoPeriodos($txtIdPeriodo,
                                         $EnombrePeriodos,
                                         $EFechaInicio,
                                         $EFechaFin){

        $update = "UPDATE periodo SET periodo = :periodo,                
                                      fechainicio = :fechainicio,
                                      fechafin = :fechafin
                                      WHERE id_periodo = :id";

                    $params = array(':id' => $txtIdPeriodo,                                    
                                    ':periodo' => $EnombrePeriodos,
                                    ':fechainicio' => $EFechaInicio,
                                    ':fechafin' => $EFechaFin);
                $resultado = $this->query($update, $params);
                return $resultado;


  }
//fin función sql para actualizar info de periodos

// función sql para validar que un numero de periodos no se repita más de una vez
   public function ValidarPeriodos($periodo){
    $select = "SELECT periodo FROM  periodo WHERE  periodo = :periodo";
    $params = array(':periodo' => $periodo);
    $resultado = $this->row($select, $params);
    return $resultado;
   }

//fin  función sql para validar que un numero de periodos no se repita más de una vez

// función sql para registrar periodos
    public function RegistrarPeriodos( $RnombrePeriodos, $RFechaInicio, $RFechaFin){
        $insert = "INSERT INTO periodo (periodo,
                                        estado_periodo,
                                        fechacreado_periodo,
                                        fechainicio,
                                        fechafin)
                                VALUES  (:periodo,
                                        :estado_periodo,
                                        :fechacreado_periodo,
                                        :fechainicio,
                                        :fechafin)";
                       $params =  array(':periodo' =>$RnombrePeriodos,
                                        ':estado_periodo' => 'on',
                                        ':fechacreado_periodo' => $this -> datetimeNow(),
                                        ':fechainicio' => $RFechaInicio,
                                        ':fechafin' => $RFechaFin);
                    $resultado = $this -> query($insert, $params);
                    return $resultado;
   }
//fin función sql para registrar periodos


}
