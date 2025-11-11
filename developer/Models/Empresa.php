<?php
require_once('../Config/PDOconn.php');
class Empresa extends db {

//funcion para la consulta de listar las sedes
    public function ListarSectores(){
        
        $sql ="SELECT id_sector as cod, nombre_sector as nombre FROM sectores ORDER BY id_sector ASC";
        $res =$this->table($sql);
        return $res;
    }
//Función para listar Departamentos
public function ListarDepartamentos(){
    $sql ="SELECT id_departamento as cod, nombre_departamento as nombre FROM departamentos ORDER BY nombre_departamento ASC";
    $res =$this->table($sql);
    return $res;
}
//Fin función para listar Departamentos

//Función para listar Departamentos
public function ListarMunicipios($departamento){
    $sql ="SELECT id_municipio as cod, nombre_municipio as nombre FROM municipio 
    WHERE id_departamentofk = :id_departamentofk ORDER BY nombre_municipio ASC";
    $parametros = array(':id_departamentofk' => $departamento);
    $res =$this->table($sql, $parametros);
    return $res;
}
//Fin función para listar Departamentos

public function ListarTodosMunicipios(){
    $sql ="SELECT id_municipio as cod, nombre_municipio as nombre FROM municipio ORDER BY nombre_municipio ASC";
    $res =$this->table($sql);
    return $res;
}

//función para la actualización de datos de la empresa
public function ModificarEmpresa($NombreEmpresa, $NitEmpresa, $CorreoEmpresa,$RepresentanteEmpresa, $TelefonoEmpresa, $CiudadEmpresa, 
                                $DireccionEmpresa, $SectorEmpresa,$personacontacto,$telefono_persona){
    $sql="UPDATE empresa SET nombre_empresa = :nombre_empresa, nit_empresa = :nit_empresa, correo_empresa = :correo_empresa, 
                            representante_empresa = :representante_empresa, telefono_empresa =:telefono_empresa, ciudad_empresa= :ciudad_empresa, 
                            direccion_empresa= :direccion_empresa, id_sectorfk = :id_sectorfk, persona_contacto= :persona_contacto, telefono_persona=:telefono_persona 
                             WHERE nit_empresa = :nit_empresa";
    $parametros =array(':nit_empresa'=>$NitEmpresa, ':nombre_empresa'=>$NombreEmpresa, ':correo_empresa'=>$CorreoEmpresa, 
                        ':representante_empresa'=>$RepresentanteEmpresa, ':telefono_empresa'=>$TelefonoEmpresa, 
                        ':ciudad_empresa'=>$CiudadEmpresa,':direccion_empresa'=>$DireccionEmpresa,':id_sectorfk'=>$SectorEmpresa, ':persona_contacto'=>$personacontacto, ':telefono_persona'=>$telefono_persona);
   $respuesta =$this->query($sql, $parametros);
    return $respuesta;
   } 
   //fin funcion para la actualización de datos de la empresa


   public function RegistrarEmpresa($NombreEmpresa, $NitEmpresa,$CorreoEmpresa,$TelefonoEmpresa, 
                                    $DireccionEmpresa,$FechaCreacion){
            $insert="INSERT INTO empresa(nombre_empresa, nit_empresa, correo_empresa, telefono_empresa, direccion_empresa, fecha_creacion, estado)
            VALUES(:nombre_empresa, :nit_empresa, :correo_empresa, :telefono_empresa, :direccion_empresa, :fecha_creacion, :estado)";
            $params=array(':nombre_empresa'=>$NombreEmpresa, ':nit_empresa'=>$NitEmpresa, ':correo_empresa'=>$CorreoEmpresa, ':telefono_empresa'=>$TelefonoEmpresa, ':direccion_empresa'=>$DireccionEmpresa, ':fecha_creacion'=>$FechaCreacion, ':estado'=>1);
            $respuesta =$this->query($insert, $params);
            return $respuesta;
            }

//fucion para validar que la sede exista o no
    public function ValidarNit($NitEmpresa){
        $sql="SELECT id_empresa, nit_empresa FROM empresa WHERE nit_empresa = :nit_empresa";
        $params = array(':nit_empresa'=>$NitEmpresa);
        $res=$this->row($sql, $params);
        return $res;
    }
//fin fucion para validar que la sede exista o no 

//funcion para ingresar los documentos de la empresa 


//Función para guardar archivos
public function SubirArchivo($NomArchivo, $TipoArchivo, $UrlArchivo,$IdEmpresa){
    $add="INSERT INTO documento_empresa(id_empresafk, nombre_documento,tipo_documento,url_documento) 
            VALUES(:id_empresafk, :nombre_documento, :tipo_documento, :url_documento)";
    $parametros=array(':id_empresafk'=>$IdEmpresa,':nombre_documento'=>$NomArchivo, ':tipo_documento'=>$TipoArchivo, ':url_documento'=>$UrlArchivo);
    $respuesta=$this->query($add, $parametros);
    return $respuesta;
}
//Fin función para guardar archivos

//Función para obtener el id de la empresa
public function ObtenerId($NIT){
    $sql="SELECT id_empresa, nit_empresa FROM empresa WHERE nit_empresa = :nit_empresa";
        $params = array(':nit_empresa'=>$NIT);
        $res=$this->row($sql, $params);
        return $res;
}
//Fin función para obtener el id de la empresa
//Función para listar documentos
public function ListarDocumento(){
    $sql ="SELECT * FROM documento_empresa ORDER BY id_documento ASC";
    $res =$this->table($sql);
    return $res;
}
//Fin función para listar documentos
//Función para eliminar archivos
    public function EliminarArchivos($Id_Doc){
        $sql="DELETE FROM documento_empresa WHERE id_documento = :id_documento";
        $params=array(':id_documento'=>$Id_Doc);
        $rep=$this->query($sql, $params);
        return $rep;
    }
    public function ValidarArchivos($nombre_documento, $id){
        $sql="SELECT id_documento FROM documento_empresa WHERE nombre_documento = :nombre_documento AND id_empresafk = :id_empresafk";
        $params = array(':nombre_documento'=>$nombre_documento, ':id_empresafk'=>$id);
        $res=$this->row($sql, $params);
        return $res;
    }
//Fin función para eliminar archivos
//Función para obtener la url del documento
public function ObtenerUrl($Id_Documento){
    $sql="SELECT  *FROM documento_empresa WHERE id_documento = :id_documento";
        $params = array(':id_documento'=>$Id_Documento);
        $res=$this->row($sql, $params);
        return $res;
}
//Fin función para obtener la url del documento
public function VerEmpresasPorRegistrar(){
    $select ="SELECT id_empresa,
                     nombre_empresa,
                     nit_empresa,
                     correo_empresa,
                     direccion_empresa,
                     fecha_creacion,
                     telefono_empresa 
        FROM empresa WHERE estado = 0 ORDER BY nombre_empresa ASC";
                $resultado = $this->table($select);
        return $resultado;
}
//
public function EliminarEmp($IdEmpresa){
    $sql="DELETE FROM empresa WHERE id_empresa = :id_empresa";
    $params=array(':id_empresa'=>$IdEmpresa);
    $rep=$this->query($sql, $params);
    return $rep;
}
//
public function Cambiar($IdEmpresa){
    $sql="UPDATE empresa SET estado = :estado WHERE id_empresa = :id_empresa";
    $params=array(':estado'=>1,':id_empresa'=>$IdEmpresa);
    $respuesta =$this->query($sql, $params);
    return $respuesta;
}
//
public function EmpresaActual($nit_empresa){
    $select ="SELECT id_empresa,
                     nombre_empresa,
                     nit_empresa,
                     id_sectorfk,
                     representante_empresa,
                     correo_empresa,
                     direccion_empresa,
                     telefono_empresa,
                     ciudad_empresa, 
                     nombre_municipio,
                     id_departamentofk,
                     nombre_departamento, 
                     nombre_sector,
                     persona_contacto,
                     telefono_persona
        FROM empresa emp
        LEFT  JOIN sectores      sec  ON emp.id_sectorfk=sec.id_sector  
        LEFT   JOIN municipio     mu  ON emp.ciudad_empresa=mu.id_municipio
        LEFT   JOIN departamentos dep ON mu.id_departamentofk=dep.id_departamento
        WHERE nit_empresa = $nit_empresa";
                $resultado = $this->table($select);
        return $resultado;
}
//función sql para generar la ficha de impresion de inscripcion de estudiante
}

?>
