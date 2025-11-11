<?php
require_once('../Config/PDOconn.php');

class  AsignarModuloDocentes extends db{
//función sql para mostrar la relación modulo docentes
public function ListarModuloDocentes($codigo){
  $select = "SELECT id_docentemodulo,
  id_docente_mdfk,
  nombre_docente,
  apellido_docente,
  id_modulo_mdfk,
  nombre_modulo,
  id_sede_mdfk,
  nombre_sede,
  id_programa_mdfk,
  nombre_programa ,
  estado_md
  FROM modulo_docente md 
   INNER JOIN docente 	d ON md.id_docente_mdfk=d.id_docente
   INNER JOIN modulo  	m ON md.id_modulo_mdfk=m.id_modulo
   INNER JOIN sede    	s ON md.id_sede_mdfk=s.id_sede
   INNER JOIN programa 	p ON md.id_programa_mdfk=p.id_programa
   WHERE id_docente_mdfk = :id_docente  ORDER BY nombre_modulo ASC";      
   $parametros = array(':id_docente' => $codigo);
   $resultado = $this->table($select, $parametros);
   return $resultado;
  }
//fin función sql para mostrar la relación modulo docentes

//función sql para cargar los docentes en el combobx
   public function CargarDocentes(){
       $select ="SELECT id_docente as cod,
                  CONCAT(apellido_docente,' ',nombre_docente) as nombre
                  FROM docente WHERE estado_docente = 'on' ORDER BY apellido_docente ASC";
       $resultado = $this->table($select);
       return $resultado;
   }
//fin función sql para cargar los docentes en el combobx

//función sql para cargar las sedes en el combobx
    public function CargarSedes(){
        $select ="SELECT id_sede as cod, nombre_sede as nombre FROM sede WHERE estado_sede = 'on' ORDER BY id_sede ASC";
        $resultado = $this->table($select);
        return $resultado;
      
    }
//fin función sql para cargar las sedes en el combobx

//función sql para cargar los programas en el combobx
    public function CargarProgramasPorSedes($where){
        $select ="SELECT id_programa as cod, nombre_programa as nombre FROM programa ".$where;
        $resultado = $this->table($select);
        return $resultado;
    
    }
//fin función sql para cargar los programas en el combobx

//función sql para cargar los programas en el combobx
   public function CargarProgramas(){
    $select ="SELECT id_programa as cod, nombre_programa as nombre FROM programa WHERE estado_programa='on'";
    $resultado = $this->table($select);
    return $resultado;

}
//fin función sql para cargar los programas en el combobx


//función sql para buscar los modulos pertenecientes a un programa en el combobx
    public function BuscarModulos($EProgramaModulo){
      $select="SELECT id_pensum_modulofk,
                      id_modulo as cod,
                      codmodulo,
                      nombre_modulo as nombre,
                      id_pensum_programafk,
                      estado_pensum
                      FROM pensum p 
                      INNER JOIN modulo m ON p.id_pensum_modulofk=m.id_modulo
                      WHERE id_pensum_programafk=:programa AND estado_pensum = :estado  ORDER BY nombre ASC";
        $parametros = array(':programa' => $EProgramaModulo, ':estado' => 'on');
        $resultado = $this->table($select, $parametros);
        return $resultado;

    }

    public function BuscarModulosAsignados($Rdocente, $Rsede, $Rprograma){
        $select="SELECT id_docente_mdfk,
                        id_modulo_mdfk,
                        id_modulo as cod,
                        codmodulo,
                        id_sede_mdfk,
                        id_programa_mdfk,
                        id_docente_mdfk,
                        nombre_modulo as nombre,
                        estado_md
                        FROM modulo_docente md
                        INNER JOIN modulo m ON md.id_modulo_mdfk=m.id_modulo
                        WHERE  id_docente_mdfk = :docente AND id_sede_mdfk=:sede  AND  id_programa_mdfk = :programa  AND estado_md = 'on' ORDER BY nombre";
        $parametros= array( ':programa' =>$Rprograma,
                            ':docente' =>$Rdocente,
                            ':sede'=>$Rsede );
        $resultado = $this->table($select,$parametros);
        return $resultado;
    
    }
//fin función sql para buscar los modulos pertenecientes a un programa en el combobx



//función sql para el registro de los modulos asignados a docentes
  public function RegistroAsignarModuloDocentes($docentes, $modulo,  $sede, $programa, $timestamp){
    $insert = "INSERT INTO modulo_docente (id_docente_mdfk,
                                           id_modulo_mdfk,
                                           id_sede_mdfk,
                                           id_programa_mdfk,
                                           fecha_registro,
                                          estado_md)
                                    VALUES(:id_docente,
                                           :id_modulo,
                                           :id_sede,
                                           :id_programa,
                                           :fecha,
                                           :estado)";
    $parametros = array(':id_docente' => $docentes,
                         ':id_modulo' => $modulo,
                         ':id_sede' => $sede,
                         ':id_programa'=>$programa,
                         ':fecha' => $timestamp, ':estado'=>'on');
    $resultado = $this->query($insert, $parametros);
    return $resultado;

  }
//fin función sql para el registro de los modulos asignados a docentes

public function ActualizarInfo($id, $id_modulofk  ){
    $update = "UPDATE modulo_docente SET id_modulo_mdfk = :idmodulo                                       
                                         WHERE id_docentemodulo = :codigo";
    $parametros = array(':codigo' => $id, 
                        ':idmodulo' => $id_modulofk
                         );
    $resultado = $this->query($update,$parametros);
    return $resultado;
}

public function ValidarRegistros($id_modulo, $id_docente, $id_programa, $id_sede){
    $select = "SELECT id_docentemodulo,
                      id_modulo_mdfk,
                      id_docente_mdfk,
                      id_sede_mdfk,
                      id_programa_mdfk 
                     FROM modulo_docente WHERE id_modulo_mdfk = :modulo AND id_docente_mdfk = :docente AND id_sede_mdfk=:sede AND id_programa_mdfk=:programa ";
    $parametros = array(':modulo' => $id_modulo, 
                        ':docente' => $id_docente,
                        ':sede'=>$id_sede,
                        ':programa'=>$id_programa);
    $resultado = $this->row($select, $parametros);
    return $resultado;
}



//función sql para listar todos los docentes que tienen asignados modulos
    public function ListarDocentes(){
        $select ="SELECT * FROM docente d
        INNER JOIN curso c ON c.id_docentefk=d.id_docente
        GROUP BY d.id_docente
        ORDER BY d.apellido_docente";
        $resultado= $this->table($select);
        return $resultado; }
//función sql para listar todos los docentes que tienen asignados modulos

//función sql para cargar modulos en el combobox
    public function CargarModulos(){

        $select = "SELECT id_modulo as cod, nombre_modulo as nombre FROM modulo WHERE estado_modulo = 'on'";
        $resultado= $this->table($select);
        return $resultado;

    }
//función sql para cargar modulos en el combobox

//función sql para actualizar la info de los modulos asignados a los docentes
    public function ActualizarInfoModulosDocentes($EcodigoModuloDocente,$EidDocente,$EidModulo, $Esedes, $Eprogramas, $EestadoModuloDocentes){
        $update = "UPDATE modulo_docente SET  id_modulo_mdfk = :id_modulo,
                                              id_docente_mdfk = :id_docente,
                                              id_sede_mdfk =:id_sede,
                                              id_programa_mdfk=:id_programa,
                                              estado_md = :estado
                        WHERE id_docentemodulo = :id";
        $parametros = array(':id' => $EcodigoModuloDocente,
                            ':id_modulo'=>$EidModulo,
                            ':id_docente' => $EidDocente,
                            ':id_sede' => $Esedes,
                            ':id_programa' => $Eprogramas,                           
                            ':estado' => $EestadoModuloDocentes);

        $resultado = $this->query($update,$parametros);
        return $resultado;

    }
//fin función sql para actualizar la info de los modulos asignados a los docentes

//función sql para actualizar el estado de los modulos asignados a los docentes
 public function EditarEstadoModuloDocentes($codusuario, $estado){
    $sql="UPDATE modulo_docente SET estado_md = :estado WHERE id_docentemodulo = :id_docentemodulo";
    $parametros = array(':id_docentemodulo' => $codusuario, ':estado'=>$estado);
    $resultado = $this->query($sql, $parametros);
    return $resultado;
 }
//fin función sql para actualizar el estado de los modulos asignados a los docentes


 // función sql para validar que al momento de hacer una actualizacion no se repitan los modulos asignados a un mismo docente
  public function ValidarRegistrosActualizar($id_modulo, $id_docente, $id_sede, $id_programa ){
        $select = "SELECT * FROM modulo_docente
                   WHERE id_modulo_mdfk = :modulo AND id_docente_mdfk = :docente AND id_sede_mdfk=:sede AND id_programa_mdfk=:programa ";
                    $parametros = array(':modulo' => $id_modulo, 
                    ':docente' => $id_docente,
                    ':sede'=>$id_sede,
                    ':programa'=>$id_programa);
        $resultado = $this->row($select, $parametros);
    return $resultado;
   }
//fin función sql para validar que al momento de hacer una actualizacion no se repitan los modulos asignados a un mismo docente

//función sql para realizar una consulta externa y actualizar la info la selecciona en la tabla modulos asignados a docentes
 /* public function ConsultaExterna($id_docentemodulo){
      $select="SELECT * FROM modulo_docente WHERE id_docentemodulo=:id_docentemodulo";
      $parametros = array('id_docentemodulo' => $id_docentemodulo);
      $resultado = $this->table($select,$parametros);
      return $resultado;

  }*/
//fin función sql para realizar una consulta externa y actualizar la info la selecciona en la tabla modulos asignados a docentes



 
}

?>