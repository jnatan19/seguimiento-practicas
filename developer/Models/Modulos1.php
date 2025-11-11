<?php
require_once('../Config/PDOconn.php');
class Modulos extends db{
//sentencia sql para listar todos los modulos
  public function ListarModulos(){
      $select = "SELECT id_modulo,
                         id_modulo_programafk,
                         id_modulo_sedefk,
                         nombre_programa,
                         intensidad_horas,
                         nombre_modulo,
                         estado_modulo,
                         fechacreado_modulo,
                         id_versionfk,
                         nombre_version,
                         nombre_sede
                         FROM modulo m
                         INNER JOIN programa p ON m.id_modulo_programafk=p.id_programa
                         INNER JOIN version_pensum v ON m.id_versionfk=v.id_version 
                         INNER JOIN sede s           ON m.id_modulo_sedefk=s.id_sede";
                         $resultado=$this->table($select);
      return $resultado;
  }
//fin sentencia sql para listar todos los modulos
//función  para la sentencia sql de editar el estado de las programas
    public function EditarEstadoModulos($codigo, $estado){
        $sql="UPDATE modulo SET estado_modulo = :estado WHERE id_modulo = :id_modulo";
        $parametros = array(':id_modulo' => $codigo, ':estado'=>$estado);
        $resultado = $this->query($sql, $parametros);
        return $resultado;
    }
//fin función  para la sentencia sql de editar el estado de las programas
//función para cargar las sedes
    public function CargarSedes(){
      $sql ="SELECT id_sede as cod, nombre_sede as nombre, estado_sede FROM sede WHERE estado_sede='on' ORDER BY nombre_sede ASC";
      $res =$this->table($sql);
      return $res;
 }
//fin función para cargar las sedes
 public function CargarSedes2($sede){
      $sql ="SELECT id_sede as cod, nombre_sede as nombre, estado_sede FROM sede WHERE estado_sede='on' AND id_sede !=$sede ORDER BY nombre_sede ASC";
      $res =$this->table($sql);
      return $res;
 }
//función para cargar las sedes
    public function CargarVersion(){
    $select="SELECT id_version as cod, nombre_version as nombre FROM version_pensum WHERE estado_version  ='on'";
    $resultado=$this->table($select);
    return $resultado;
 }
//fin función para cargar las sedes
//función para cargar las sedes
    public function CargarTodosProgramas(){
        $select="SELECT id_programa as cod, nombre_programa as nombre, estado_programa FROM programa WHERE estado_programa= 'on' ";
        $resultado=$this->table($select);
        return $resultado;
    }
//fin función para cargar las sedes

//función para la sentencia sql para cargar los programas
  public function CargarProgramas($sedes){
  $select="SELECT id_programa AS cod, CONCAT(nombre_programa,'(', resolucion_programa,')') AS nombre, estado_programa FROM programa WHERE id_sedefk=:id_sedefk AND estado_programa='on' ORDER BY nombre_programa ASC";
  $params = array(':id_sedefk'=>$sedes);
  $resultado=$this->table($select, $params);
  return $resultado;
  }


//fin función para cargar sql para cargar los programas

//función para validar que un modulo no se registre más de una vez en un programa  #INNER JOIN programa ON id_sedefk =  s.id_sede
  public function ValidarModulosProgramas($RnombreModulo,$ProgramaModulo){
    $select="SELECT id_modulo_programafk,
      trim(nombre_modulo) as nombre_modulo FROM modulo WHERE nombre_modulo = :nombre AND id_modulo_programafk = :id_modulo_programafk  ";
    $params = array(':nombre' => $RnombreModulo, ':id_modulo_programafk' => $ProgramaModulo);
    $resultado = $this->row($select, $params);
      return $resultado;
  }
//función para validar que un modulo no se registre más de una vez en un programa

//función sql para registrar moódulos
  public function RegistrarInfoModulos($RnombreModulo, 
                                       $Rversion, 
                                       $RintenModulo,
                                       $RSedeProgramaModulo,
                                       $ProgramaModulo, 
                                       $RestadoModulo){
      $insert = "INSERT INTO modulo (nombre_modulo, 
                                     id_versionfk, 
                                     intensidad_horas, 
                                     id_modulo_sedefk,
                                     id_modulo_programafk,
                                     estado_modulo, 
                                     fechacreado_modulo)
                              VALUES(:nombre_modulo, 
                                     :id_versionfk, 
                                     :intensidad_horas, 
                                     :id_modulo_sedefk,
                                     :id_modulo_programafk,
                                     :estado_modulo, 
                                     :fechacreado_modulo)";
      $params = array( ':nombre_modulo'=>$RnombreModulo, 
                       ':id_versionfk'=>$Rversion, 
                       ':intensidad_horas'=>$RintenModulo,
                       ':id_modulo_sedefk'=>$RSedeProgramaModulo, 
                       ':id_modulo_programafk'=>$ProgramaModulo,
                       ':estado_modulo'=>$RestadoModulo,
                       ':fechacreado_modulo' => $this->datetimeNow());
      $resultado = $this->query($insert, $params);
      return $resultado;
  }
//fin función sql para registrar moódulos

//funcion clonar modulos
public function ClonarModulos($CnombreModulo,
                              $Cversion,
                              $CintenHoras,
                              $CSedeProgramaModulo,
                              $CProgramaModulo,
                              $CestadoModulo){

$insert = "INSERT INTO modulo ( id_modulo_programafk, 
                                    nombre_modulo, 
                                    id_versionfk,
                                    intensidad_horas,
                                    id_modulo_sedefk, 
                                    estado_modulo, 
                                    fechacreado_modulo)
                            VALUES(:id_programafk, 
                                   :nombre_modulo, 
                                   :id_versionfk, 
                                   :intensidad_horas,
                                   :id_modulo_sedefk, 
                                   :estado_modulo, 
                                   :fechacreado_modulo)";

$params = array(':id_modulo_programafk'=>$CProgramaModulo, 
                ':nombre_modulo'=>$CnombreModulo, 
                ':id_versionfk'=>$Cversion, 
                ':intensidad_horas'=>$CintenHoras,
                ':id_modulo_sedefk'=>$CSedeProgramaModulo,
                ':estado_modulo'=>$CestadoModulo,
                ':fechacreado_modulo' => $this->datetimeNow());
$resultado = $this->query($insert, $params);
return $resultado;
}
//fin funcion 

//función sql para actualizar info moódulos
     public function ActualizarInfoModulos($EIdModulo,
                                           $EnombreModulo,
                                           $Eversion,
                                           $EintenHoras,
                                           $ESedeProgramaModulo,
                                           $EProgramaModulo,
                                           $EestadoModulo){
        $udpate = "UPDATE modulo SET id_modulo_programafk = :id_modulo_programafk, 
                                     nombre_modulo = :nombre, 
                                     id_versionfk = :id_versionfk, 
                                     id_modulo_sedefk=:id_modulo_sedefk,
                                     intensidad_horas = :intensidad, 
                                     estado_modulo = :estado
                                     WHERE id_modulo = :id";
                    $params = array(':id' =>$EIdModulo,
                                    ':id_modulo_programafk' => $EProgramaModulo,
                                    ':nombre' => $EnombreModulo,
                                    ':id_versionfk' => $Eversion,
                                    ':id_modulo_sedefk'=>$ESedeProgramaModulo,
                                    ':intensidad' => $EintenHoras,
                                    ':estado' => $EestadoModulo);
                    $resultado = $this->query($udpate, $params);
                    return $resultado;
    }
//fin función sql para actualizar info moódulos
public function LlamarModulos($programaorigen){
  $select="SELECT nombre_modulo, 
                  id_versionfk, 
                  intensidad_horas, 
                  id_modulo_sedefk,
                  id_modulo_programafk,
                  estado_modulo, 
                  fechacreado_modulo
                  FROM modulo
                  WHERE id_modulo_programafk = $programaorigen
                  ORDER BY id_modulo ASC";
  $resultado =$this->table($select);
  return $resultado;
}

public function Llamarprogramas($programa,$sede){
  $select="SELECT * FROM programa WHERE id_sedefk =:id_sedefk AND nombre_programa=:nombre_programa";
      $params = array( ':id_sedefk'=>$sede, ':nombre_programa'=>$programa);
      $resultado =$this->row($select, $params);
      return $resultado;
}

}
?>