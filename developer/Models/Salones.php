
<?php
  require_once('../Config/PDOconn.php');
 class Salones extends db{
   //7812
//función para la sentencia sql de listar todos los salones existentes
  public function ListarSalones(){

     $select="SELECT nombre_sede,id_sedefk, id_ambiente,cod_ambiente, nombre_ambiente, capacidad, estado_ambiente, id_tipofk FROM ambiente 
     INNER JOIN sede s ON id_sedefk = s.id_sede ORDER BY id_ambiente ASC";
     $resultado =$this->table($select);
     return $resultado;
//804
  }
//fin función para la sentencia sql de listar todos los salones existentes

//función  para la sentencia sql de editar el estado de salones
    public function EditarEstadoSalones($codigo, $estado){
        $sql="UPDATE ambiente SET estado_ambiente = :estado WHERE id_ambiente = :id_ambiente";
        $parametros = array(':id_ambiente' => $codigo, ':estado'=>$estado);
        $resultado = $this->query($sql, $parametros);
        return $resultado;

    }//321
//fin función  para la sentencia sql de editar el estado de salones

//función para la sentencia sql de actualizar la información de los salones
  public function ActualizarInfoSalones($txtIdSalon,$txtEcodigoSalon,$txtnombreSalon,$txtCapacidadSalon,$txtEstadoSalon, $id_sedefk,$id_tipofk){
  
    $update = "UPDATE ambiente SET nombre_ambiente = :nombre, capacidad = :capacidad, id_sedefk = :id_sedefk, id_tipofk = :id_tipofk,
    estado_ambiente = :estado, cod_ambiente = :cod_ambiente WHERE id_ambiente = :id_ambiente";
    $params = array('id_ambiente'=>$txtIdSalon, ':nombre'=>$txtnombreSalon, 
    ':capacidad'=>$txtCapacidadSalon, ':cod_ambiente'=>$txtEcodigoSalon, 
    ':estado'=>$txtEstadoSalon, ':id_sedefk' => $id_sedefk, ':id_tipofk' => $id_tipofk);
    $resultado = $this->query($update, $params);
    return $resultado;
  }
//fin función para la sentencia sql de actualizar la información de los salones

//función para la sentencia sql de validar que registros existentes de salones
  public function ValidarSalon($codigo,$id_sedefk){
     $select = "SELECT * FROM ambiente WHERE cod_ambiente = :codigo AND id_sedefk = :id_sedefk";
     $parametros = array(':codigo' => $codigo, ':id_sedefk' => $id_sedefk);
     $resultado = $this->row($select, $parametros);
     return $resultado; 

  }
//fin función para la sentencia sql de validar que registros existentes de salones

//función para la sentencia sql de registrar salones
  public function RegistrarInfoSalones($RcodigoSalon,$RnombreSalon, $RCapacidadSalon,$REstadoSalon,$Rsede,$timestamp,$id_tipofk){
    $insert = "INSERT INTO ambiente (nombre_ambiente, capacidad, estado_ambiente, cod_ambiente,id_sedefk, fecha_creado, id_tipofk)
                                  VALUES(:nombre, :capacidad, :estado, :cod_ambiente,:id_sedefk, :fecha, :id_tipofk)";
    $params = array(':nombre'=>$RnombreSalon, ':capacidad'=>$RCapacidadSalon, 
                    ':capacidad'=>$RCapacidadSalon,':estado'=>$REstadoSalon,
                     ':cod_ambiente'=>$RcodigoSalon,':id_sedefk'=>$Rsede, ':fecha'=>$timestamp, ':id_tipofk'=>$id_tipofk);
    $resultado = $this->query($insert, $params);
    return $resultado;
                        
  }

//fin función para la sentencia sql de registrar salones

//función sql para cargra todas las sedes habilitadas en el combobox para el registro y la actualización de salones
  public function CargarSedes(){
    $select = "SELECT id_sede as cod, nombre_sede as nombre FROM sede 
                      WHERE estado_sede = 'on' ORDER BY id_sede ASC";
    $resultado = $this->table($select);
    return $resultado;
  }
//fin función sql para cargra todas las sedes habilitadas en el combobox para el registro y la actualización de salones
//función sql para cargra todas las sedes habilitadas en el combobox para el registro y la actualización de salones
public function CargarTipos(){
  $select = "SELECT infra_id_tipo_area as cod,  infra_nombre_tipo_area as nombre FROM  infra_tipo_area 
                    ORDER BY infra_id_tipo_area ASC";
  $resultado = $this->table($select);
  return $resultado;
}
//fin función sql para cargra todas las sedes habilitadas en el combobox para el registro y la actualización de salones


  }
?>