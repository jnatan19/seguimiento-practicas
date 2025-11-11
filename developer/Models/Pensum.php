<?php
require_once('../Config/PDOconn.php');
class Pensum extends db{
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

//función para cambiar el estado del modulo en el plan de estudio
    public function EditarEstadoModuloPensum($codigo, $estado){
        $sql="UPDATE pensum SET estado_pensum = :estado WHERE id_pensum = :id_pensum";
        $parametros = array(':id_pensum' => $codigo, ':estado'=>$estado);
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
  $select="SELECT id_programa AS cod, CONCAT(nombre_programa,'(', resolucion_programa,')','(',codigo_programa,')') AS nombre, estado_programa FROM programa WHERE id_sedefk=:id_sedefk AND estado_programa='on' ORDER BY nombre_programa ASC";
  $params = array(':id_sedefk'=>$sedes);
  $resultado=$this->table($select, $params);
  return $resultado;
  }



//función para validar que un modulo no se registre más de una vez en un programa  #INNER JOIN programa ON id_sedefk =  s.id_sede
  public function ValidarModulosProgramas($RidModulo,$Rprograma,$Rsede){
    $select="SELECT id_pensum_modulofk,
                    id_pensum_sedefk,
                    id_pensum_programafk
                    FROM pensum
                    WHERE id_pensum_modulofk=:modulo AND id_pensum_sedefk=:sede AND id_pensum_programafk=:programa";
    $params = array(':modulo' => $RidModulo, 
                    ':programa' => $Rprograma, 
                    ':sede' => $Rsede);
    $resultado = $this->row($select, $params);
      return $resultado;
  }
//función para validar que un modulo no se registre más de una vez en un programa

//función sql para registrar moódulos
  public function RegistrarInfoModulos($RidModulo, 
                                       $Rversion, 
                                       $RintenModulo,
                                       $Rsede,
                                       $Rprograma, 
                                       $Robservacion,
                                       $RestadoModulo){
      $insert = "INSERT INTO pensum (id_pensum_modulofk,
                                     id_pensum_versionfk, 
                                     int_horas_pensum, 
                                     id_pensum_sedefk,
                                     id_pensum_programafk,
                                     pensum_observacion,
                                     estado_pensum,
                                    fecha_registro)
                              VALUES(:id_modulo, 
                                     :id_version, 
                                     :intensidad, 
                                     :id_sede,
                                     :id_programa,
                                     :observacion,
                                     :estado_pensum,
                                     :fecha_registro)";
      $params = array( ':id_modulo'=>$RidModulo, 
                       ':id_version'=>$Rversion, 
                       ':intensidad'=>$RintenModulo,
                       ':id_sede'=>$Rsede, 
                       ':id_programa'=>$Rprograma,
                       ':observacion'=>$Robservacion,
                       ':estado_pensum'=>$RestadoModulo,
                       ':fecha_registro' => $this->datetimeNow());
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
     public function ActualizarInfoModulos($RidModulo, 
                                            $Rversion, 
                                            $RintenModulo,
                                            $Rsede,
                                            $Rprograma, 
                                            $Robservacion,
                                            $RestadoModulo){
        $udpate = "UPDATE pensum SET id_pensum_versionfk = :id_version, 
                                     int_horas_pensum=:horas,
                                     id_pensum_sedefk = :id_sede, 
                                     id_pensum_programafk = :id_programa,
                                     pensum_observacion=:observacion,
                                     estado_pensum=:estado
                                     WHERE id_pensum_modulofk = :id_modulo";
                    $params = array(':id_modulo' =>$RidModulo,
                                    ':horas' => $RintenModulo,
                                    ':id_version' => $Rversion,
                                    ':id_sede'=>$Rsede,
                                    ':id_programa'=>$Rprograma,
                                    ':observacion'=>$Robservacion,
                                     ':estado' => $RestadoModulo);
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

//funcion par llamar los progranas
public function Llamarprogramas($programa,$sede){
  $select="SELECT * FROM programa WHERE id_sedefk =:id_sedefk AND nombre_programa=:nombre_programa";
      $params = array( ':id_sedefk'=>$sede, ':nombre_programa'=>$programa);
      $resultado =$this->row($select, $params);
      return $resultado;
}

//funcion para obetner el codigo del programa
public function ObtenerCodigo($id){
  $sql="SELECT * FROM programa WHERE id_programa = :id_programa";
      $params = array(':id_programa'=>$id);
      $resultado=$this->row($sql, $params);
      return $resultado;
}

//funcion para listar el pensum del programa en la sede
public function ListarPensum($Rprograma, $Rsede){
    $select="SELECT id_pensum,
       id_pensum_modulofk,
       nombre_modulo,
       id_pensum_sedefk,
       id_pensum_programafk,
       id_pensum_versionfk,
       nombre_version,
       int_horas_pensum,
      estado_pensum
       FROM pensum p 
       INNER JOIN modulo 	 m  ON p.id_pensum_modulofk=m.id_modulo
       INNER JOIN sede 		 s  ON p.id_pensum_sedefk=s.id_sede
       INNER JOIN programa 	 pr ON p.id_pensum_programafk=pr.id_programa
       INNER JOIN version_pensum pe ON p.id_pensum_versionfk=pe.id_version
       WHERE id_pensum_sedefk=:sede AND id_pensum_programafk=:programa ORDER BY nombre_modulo";
           $params = array( ':sede'=>$Rsede, 
                             ':programa'=>$Rprograma);
           $resultado =$this->table($select, $params);
           return $resultado; 
}

//funcion para editar modulo del plan del estudio
public function EditarModuloPensum($Epensum,$Eversion,$Eintensidad, $Eobservacion){
$udpate = "UPDATE pensum SET id_pensum_versionfk = :id_version, 
                             int_horas_pensum=:horas,
                             pensum_observacion=:observacion
WHERE id_pensum = :id_pensum";
$params = array(':id_pensum' =>$Epensum,
                ':id_version' =>$Eversion,
                ':horas' => $Eintensidad,
                ':observacion'=>$Eobservacion);
$resultado = $this->query($udpate, $params);
return $resultado;
}

}
?>