<?php
require_once('../Config/PDOconn.php');

class Tarifas extends db {

//funcion listar las tarifas 
    public function ListarTarifas(){
        
      $sql ="SELECT id_tarifa,
                    id_tarifa_sedefk,
                    nombre_sede,
                    id_tarifa_programafk,
                    nombre_programa,
                    id_tarifa_conveniofk,
                    descripcion_convenio,
                    provision,
                    liquidacion,
                    estado_tarifa,
                    fecha_tarifa,
                    registra_tarifa
                FROM tarifa ta
                INNER JOIN sede s          ON ta.id_tarifa_sedefk=s.id_sede
                INNER JOIN programa p      ON ta.id_tarifa_programafk=p.id_programa 
                INNER JOIN convenio c      ON ta.id_tarifa_conveniofk=c.id_convenio ORDER BY id_tarifa ASC";
                $res =$this->table($sql);
        return $res;
    }
//fin funcion

//funcion para actualizar las tarifas
 public function ActualizarTarifas($Eidtarifa, $Esede, $Eprograma, $Econvenio, $Eprovision, $Eliquidacion, $Eestado){
        $sql="UPDATE tarifa SET id_tarifa=:id_tarifa,
                                id_tarifa_sedefk = :id_tarifa_sedefk, 
                                id_tarifa_programafk =:id_tarifa_programafk,
                                id_tarifa_conveniofk=:id_tarifa_conveniofk,
                                provision=:provision,
                                liquidacion=:liquidacion,
                                estado_tarifa=:estado_tarifa  WHERE id_tarifa = :id_tarifa";
        $parametros =array(':id_tarifa'=>$Eidtarifa,
                           ':id_tarifa_sedefk'=>$Esede,
                           ':id_tarifa_programafk'=>$Eprograma,
                           ':id_tarifa_conveniofk'=>$Econvenio,
                           ':provision'=>$Eprovision,
                           ':liquidacion'=>$Eliquidacion,
                           ':estado_tarifa'=>$Eestado);
        $respuesta =$this->query($sql, $parametros);
        return $respuesta;
   }
//fin funcion 

public function Validartarifas($Rsede, $Rprograma, $Rconvenio){
   $sql ="SELECT    id_tarifa,
                    id_tarifa_sedefk,
                    id_tarifa_programafk,
                    id_tarifa_conveniofk
                    FROM tarifa  WHERE id_tarifa_sedefk=:id_tarifa_sedefk AND id_tarifa_programafk=:id_tarifa_programafk AND id_tarifa_conveniofk=:id_tarifa_conveniofk  ORDER BY id_tarifa ASC";
    $params=array(':id_tarifa_sedefk'=>$Rsede,
                  ':id_tarifa_programafk'=>$Rprograma,
                  ':id_tarifa_conveniofk'=>$Rconvenio);
    $respuesta =$this->query($sql, $params);
    return $respuesta;
}

//función paera insertar nuevas tarifas
    public function RegistrarTarifas($Rsede,$Rprograma,$Rconvenio,$Rprovision, $Rliquidacion,$Restado){
        $creado_por=$_SESSION['nombres'];
        $insert="INSERT INTO tarifa(id_tarifa_sedefk,
                                    id_tarifa_programafk,
                                    id_tarifa_conveniofk,
                                    provision,
                                    liquidacion,
                                    estado_tarifa,
                                    fecha_tarifa,
                                    registra_tarifa)
                                    VALUES
                                    (:id_tarifa_sedefk, 
                                     :id_tarifa_programafk,
                                     :id_tarifa_conveniofk,
                                     :provision,
                                     :liquidacion,
                                     :estado_tarifa,
                                     :fecha_tarifa,
                                     :registra_tarifa)";
        $params=array(':id_tarifa_sedefk'=>$Rsede,
                      ':id_tarifa_programafk'=>$Rprograma,
                      ':id_tarifa_conveniofk'=>$Rconvenio,
                      ':provision'=>$Rprovision,
                      ':liquidacion'=>$Rliquidacion,
                      ':estado_tarifa'=>$Restado,
                      ':fecha_tarifa'=>$this->datetimeNow(),
                      ':registra_tarifa'=>$creado_por);
        $respuesta =$this->query($insert, $params);
        return $respuesta;

    }
//fin función

//función  editar estado tarifas
    public function EditarEstadoTarifas($codigo, $estado){
        $sql="UPDATE tarifa SET estado_tarifa = :estado WHERE id_tarifa = :id_tarifa";
        $parametros = array(':id_tarifa' => $codigo, ':estado'=>$estado);
        $resultado = $this->query($sql, $parametros);
        return $resultado;

    }
//fin función


}
?>
