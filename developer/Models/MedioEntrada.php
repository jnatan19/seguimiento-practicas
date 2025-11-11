<?php
require_once('../Config/PDOconn.php');

class MedioEntrada extends db {
//funcion para la consulta de listar las medio de entrada de entrada internos
public function ListarMedioEntradaInterno(){
 $sql ="SELECT id_entrada_interna,
               id_interna_actividadfk,
               nombre_actividad,
               id_procesofk,
               nombre_proceso,
               origen_medio,
               estado_medio,
               fecha_registro,
               id_medio
            FROM entrada_interna ei 
            INNER JOIN actividad       a  ON ei.id_interna_actividadfk=a.id_actividad
            INNER JOIN medio_entrada  me  ON ei.id_interna_mediofk=me.id_medio
            INNER JOIN proceso       p    ON me.id_procesofk=p.id_proceso ORDER BY id_entrada_interna ASC";
            $res =$this->table($sql);
        return $res;
    }
//fin funcion


//funcion para la consulta de medios de entrada asesor
public function ListarMedioEntradaAsesor(){
 $sql ="SELECT id_entrada_asesor,
               id_asesor_asesorfk,
               id_asesor_mediofk,
               upper(nombres_usuario) as nombres_usuario,
               id_procesofk,
               nombre_proceso,
               origen_medio,
               estado_medio,
               fecha_registro,
               id_medio,
               link,
               pre_link
            FROM entrada_asesor ea 
            INNER JOIN usuario        u  ON ea.id_asesor_asesorfk=u.codigo_usu
            INNER JOIN medio_entrada  me ON ea.id_asesor_mediofk=me.id_medio
            INNER JOIN proceso        p  ON me.id_procesofk=p.id_proceso ORDER BY id_entrada_asesor ASC";
            $res =$this->table($sql);
        return $res;
    }
//fin funcion


//funcion para la sentencia sql de editar medios de entrada de estudiante
public function EditarMedio($idmedio, $eorigenmedio, $enombremedio, $eestadomedio){
        $sql="UPDATE medio_entrada SET origen_medio = :origen_medio,
                                       nombre_medio = :nombre_medio,
                                       estado_medio =:estado_medio WHERE id_medio = :id_medio";
        $parametros =array(':id_medio'=>$idmedio,
                           ':origen_medio'=>$eorigenmedio,
                           ':nombre_medio'=>$enombremedio,
                           ':estado_medio'=>$eestadomedio);
        $respuesta =$this->query($sql, $parametros);
        return $respuesta;
    }
//fin funcion para la sentencia sql de editar medios de entrada de estudiantes



//función para insertar nuevos medio de entrada de estudiantes
/*public function RegistrarMedio($origen, $proceso, $asesor, $actividad, $estado){
        $insert="INSERT INTO medio_entrada(origen_medio,
                                           id_procesofk,
                                           id_asesorfk,
                                           id_actividadfk,
                                           estado_medio,
                                           fecha_registro)
                                VALUES(:origen_medio,
                                       :id_procesofk,
                                       :id_asesorfk,
                                       :id_actividadfk,
                                       :estado_medio,
                                       :fecha_registro)";
        $params=array(':origen_medio'=>$origen,
                      ':id_procesofk'=>$proceso,
                      ':id_asesorfk'=>$asesor,
                      ':id_actividadfk'=>$actividad,
                      ':estado_medio'=>$estado,
                      ':fecha_registro'=> $this->datetimeNow());
        $respuesta =$this->query($insert, $params);
        return $respuesta;
    }*/
//fin función

//funcion para registrar los medios de eentrad tipo asesor
public function RegistrarMedioA($origen, $proceso, $estado){
        $insert="INSERT INTO medio_entrada(origen_medio,
                                           id_procesofk,
                                           estado_medio,
                                           fecha_registro)
                                VALUES(:origen_medio,
                                       :id_procesofk,
                                       :estado_medio,
                                       :fecha_registro)";
        $params=array(':origen_medio'=>$origen,
                      ':id_procesofk'=>$proceso,
                      ':estado_medio'=>$estado,
                      ':fecha_registro'=> $this->datetimeNow());
        $respuesta =$this->query($insert, $params);
        return $respuesta;
    }
//fin función para insertar nueva sede

//funcion para registra los medios de entrada tipo interno
public function RegistrarMedioI($origen, $proceso, $estado){
        $insert="INSERT INTO medio_entrada(origen_medio,
                                           id_procesofk,
                                           estado_medio,
                                           fecha_registro)
                                VALUES(:origen_medio,
                                       :id_procesofk,
                                       :estado_medio,
                                       :fecha_registro)";
        $params=array(':origen_medio'=>$origen,
                      ':id_procesofk'=>$proceso,
                      ':estado_medio'=>$estado,
                      ':fecha_registro'=> $this->datetimeNow());
        $respuesta =$this->query($insert, $params);
        return $respuesta;
    }
//fin funcion



//función  para la sentencia sql de editar el estado de las medios entrada
    public function EditarEstadoMedioInterno($codigo, $estado){
        $sql="UPDATE medio_entrada SET estado_medio = :estado WHERE id_medio = :codigo";
         $parametros = array(':codigo' => $codigo, ':estado'=>$estado);
         $resultado = $this->query($sql, $parametros);
         return $resultado;
    }
//fin función  para la sentencia sql de editar el estado de las medios de entrada


//funcion para validar el nombre del la entrada evitar duplicidad
public function ValidarEntradaInterna($actividad){
    $sql="SELECT id_interna_actividadfk FROM entrada_interna WHERE id_interna_actividadfk=:id_interna_actividadfk";
          $parametros=array(':id_interna_actividadfk'=>$actividad);
          $resultado=$this->row($sql,$parametros);
          return $resultado;
      }
//fin

//funcion para validar la entrada de asesores a base de datos, evitar dupplicidad
public function ValidarEntradaAsesor($asesor){
    $sql="SELECT id_asesor_asesorfk, id_asesor_mediofk, estado_medio, id_asesor_encryp  
            FROM entrada_asesor ea
            INNER JOIN medio_entrada me ON ea.id_asesor_mediofk=me.id_medio 
            WHERE id_asesor_asesorfk=:id_asesor_asesorfk";
          $parametros=array(':id_asesor_asesorfk'=>$asesor);
          $resultado=$this->row($sql,$parametros);
          return $resultado;
}



//hallando el id interno de la tabla de registros de medios de entrada
public function BuscarIdMedio(){
        $sql="SELECT MAX(id_medio) AS id_medio FROM medio_entrada";
        $respuesta=$this->row($sql);
        return $respuesta;
}

//funcin para guardar en la tabla auxiliar medios internos
public function RegistrarEntradaInterna($idmediomax,$actividad){
        $insert="INSERT INTO entrada_interna(id_interna_mediofk,id_interna_actividadfk)
                                VALUES(:id_interna_mediofk,:id_interna_actividadfk)";
        $params=array(':id_interna_mediofk'=>$idmediomax,
                      ':id_interna_actividadfk'=>$actividad);
        $respuesta =$this->query($insert, $params);
        return $respuesta;
}


//funcin para guardar en la tabla auxiliar medios internos
public function RegistrarEntradaAsesor($idmediomax, $asesor, $lider, $link, $plink, $encryp){
        $insert="INSERT INTO entrada_asesor(id_asesor_mediofk,
                                            id_asesor_asesorfk,
                                            id_asesor_liderfk,
                                            link,
                                            pre_link,
                                            id_asesor_encryp)
                                VALUES(:id_asesor_mediofk, 
                                       :id_asesor_asesorfk,
                                       :id_asesor_liderfk,
                                       :link,
                                       :pre_link,
                                       :id_asesor_encryp)";
        $params=array(':id_asesor_mediofk'=>$idmediomax,
                      ':id_asesor_asesorfk'=>$asesor,
                      ':id_asesor_liderfk'=>$lider,
                      ':link'=>$link,
                      ':pre_link'=>$plink,
                      ':id_asesor_encryp'=>$encryp);
        $respuesta =$this->query($insert, $params);
        return $respuesta;
    }


//cargar origen entrada
public function CargarOrigenEntrada(){
  $sql="SELECT id_origen as cod, nombre_origen as nombre FROM origen_entrada";
  $resultado=$this->table($sql);
  return $resultado;
}

//cargar procesos 
public function CargarProcesos(){
  $sql="SELECT id_proceso as cod, nombre_proceso as nombre FROM proceso ORDER BY nombre_proceso ASC";
  $resultado=$this->table($sql);
  return $resultado;
}

//cargar asesores 
public function CargarAsesor(){
  $sql="SELECT codigo_usu as cod, CONCAT(upper(nombres_usuario),' - ','ASESOR EDUATIVO') as nombre, codperfil_fk, nombre_perfil, estado
        FROM usuario u INNER JOIN usuperfil p ON u.codperfil_fk=p.codigo_perfil
        WHERE estado='on' AND nombre_perfil='ASESOR' ORDER BY nombres_usuario ASC";
        $resultado=$this->table($sql);
        return $resultado;
}
//cargaractividades

public function CargarActvidades(){
   $sql="SELECT id_actividad as cod, nombre_actividad as nombre
        FROM actividad  ORDER BY nombre_actividad ASC";
        $resultado=$this->table($sql);
    return $resultado;
}

//funcion cargar lideres de procesos 

public function CargarLideres($procesos){
$sql="SELECT id_lider as cod, 
       id_procesofk,
       id_usuariofk,
       UPPER(nombres_usuario) as nombre,
       estado_lider
       FROM lideres l INNER JOIN usuario u ON l.id_usuariofk=u.codigo_usu
       WHERE estado_lider='on' AND id_procesofk=:id_procesofk ORDER BY nombres_usuario ASC";
       $params=array(':id_procesofk'=>$procesos);
       $resultado =$this->table($sql, $params);
       return $resultado;

   }

//funcion buscar asesor para comprobar el codigo asesor en la url

public function BuscarAsesor($idasesor)
{
    $sql="SELECT id_asesor_asesorfk, id_asesor_mediofk, estado_medio, id_asesor_encryp  
            FROM entrada_asesor ea
            INNER JOIN medio_entrada me ON ea.id_asesor_mediofk=me.id_medio
            WHERE id_asesor_asesorfk=:id_asesor_asesorfk";
    $params=array(':id_asesor_asesorfk'=>$idasesor);
    $resultado =$this->row($sql,$params);
    return $resultado;
}


//función  para cambiar el estado de link de asesores
public function EditarEstadoMedioAsesor($codigo, $estado){
    $sql="UPDATE medio_entrada SET estado_medio = :estado WHERE id_medio = :codigo";
     $parametros = array(':codigo' => $codigo, ':estado'=>$estado);
     $resultado = $this->query($sql, $parametros);
     return $resultado;
}
//fin función  para la sentencia sql de editar el estado de las medios de entrada


//funcion buscar asesor para comprobar el codigo asesor en la url
public function EnviarEmailAsesor($asesor)
{
    $sql="SELECT id_entrada_asesor,
                id_asesor_asesorfk,
                id_asesor_mediofk,
                UPPER(nombres_usuario) AS nombres_usuario,
                email,
                id_procesofk,
                nombre_proceso,
                origen_medio,
                estado_medio,
                fecha_registro,
                id_medio,
                link,
                pre_link
            FROM entrada_asesor ea 
            INNER JOIN usuario        u  ON ea.id_asesor_asesorfk=u.codigo_usu
            INNER JOIN medio_entrada  me ON ea.id_asesor_mediofk=me.id_medio
            INNER JOIN proceso        p  ON me.id_procesofk=p.id_proceso
                WHERE id_asesor_asesorfk=:asesor";
                $params=array(':asesor'=>$asesor);
                $resultado =$this->row($sql,$params);
    return $resultado;
}
}
?>
