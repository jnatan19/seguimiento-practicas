<?php
require_once('../Config/PDOconn.php');
class SolicitudPrac extends db
{
  public function cerrarLaSolicitud($Cid_individuo, $txtCmotivo)
  {
    $estado = '5';
    $update = "UPDATE  solicitar_practicantes SET observacion_cierre = :observacion, estado_solicitud = :estado, fecha_cierre_solicitud = :fecha  WHERE id_solicitudp = :id_solicitud";
    $parametros = array(
      ':id_solicitud' => $Cid_individuo,
      ':estado' => $estado,
      ':observacion' => $txtCmotivo,
      ':fecha' => $this->datetimeNow()
    );
    $respuesta = $this->query($update, $parametros);
    return $respuesta;
  }
  public function SolicitarPracticante($id_empresafk, $programafk, $npracticantes, $fechalt, $municipio_oferta, $descripcion, $requisitos, $empresa_institu)
  {
    $insert = "INSERT INTO solicitar_practicantes(id_empresafk, programafk, npracticante_solicitudp, fecha_solicitudp, municipiofk_solicitudp, descripcion_solicitudp, requisitos_solicitudp, encargado_arl, estado_solicitud, fecha_creacion_solicitud) VALUES (:id_empresafk, :programafk, :npracticante_solicitudp, :fecha_solicitudp, :municipiofk_solicitudp, :descripcion_solicitudp, :requisitos_solicitudp, :encargado_arl, :estado_solicitud, :fecha)";
    $params = array(
      ':id_empresafk' => $id_empresafk,
      ':programafk' => $programafk,
      ':npracticante_solicitudp' => $npracticantes,
      ':fecha_solicitudp' => $fechalt,
      ':municipiofk_solicitudp' => $municipio_oferta,
      ':descripcion_solicitudp' => $descripcion,
      ':requisitos_solicitudp' => $requisitos,
      ':encargado_arl' => $empresa_institu,
      ':estado_solicitud' => '1',
      ':fecha' => $this->datetimeNow()
    );
    $respuesta = $this->query($insert, $params);
    return $respuesta;
  }


  public function EditarSolicitud($txtid_solicitud, $txtprograma, $txtpraticante, $txtfecha, $txtmunicipio, $txtdescripcion, $txtrequisitos, $txtarl)
  {

    $sql = "UPDATE  solicitar_practicantes SET id_solicitudp=:id_solicitud, programafk=:programa, npracticante_solicitudp=:praticante,fecha_solicitudp=:fecha, municipiofk_solicitudp=:municipio, descripcion_solicitudp=:descripcion, requisitos_solicitudp=:requisitos, encargado_arl=:arl WHERE id_solicitudp=:id_solicitud";
    $params = array(
      ':id_solicitud' => $txtid_solicitud,
      ':programa' => $txtprograma,
      ':praticante' => $txtpraticante,
      ':fecha' => $txtfecha,
      ':municipio' => $txtmunicipio,
      ':descripcion' => $txtdescripcion,
      ':requisitos' => $txtrequisitos,
      ':arl' => $txtarl
    );
    $respuesta = $this->query($sql, $params);
    return $respuesta;
  }

  //funcion para la cancelacion de la solicitud
  public function CancelarSolicitud($txtsolicitud, $txtmotivo)
  {
    $sql = "UPDATE  solicitar_practicantes SET id_solicitudp=:id_solicitud, estado_solicitud=:estado, motivo_cancelacion=:motivo, fecha_cancelacion_solicitud=:fecha WHERE id_solicitudp=:id_solicitud";
    $params = array(
      ':id_solicitud' => $txtsolicitud,
      ':estado' => '4',
      ':motivo' => $txtmotivo,
      ':fecha' => $this->datetimeNow()
    );
    $respuesta = $this->query($sql, $params);
    return $respuesta;
  }


  //Función para obtener el id de la empresa
  public function ObtenerIdEm($NIT)
  {
    $sql = "SELECT id_empresa, nit_empresa FROM empresa WHERE nit_empresa = :nit_empresa";
    $params = array(':nit_empresa' => $NIT);
    $res = $this->row($sql, $params);
    return $res;
  }
  //Fin función para obtener el id de la empresa

  //funcion para la carga de los programas academicos para la solicitud de practicantes
  function CargarProgramasPractica()
  {
    $sql = "SELECT id_programa AS cod, nombre_programa AS nombre, realiza_practica FROM programa WHERE realiza_practica='si' GROUP BY nombre_programa ORDER BY nombre_programa ASC";
    $res = $this->table($sql);
    return $res;
  }
  //funcion listas las silicitudes realizadas por parte de la empresa

  function CargarMunicipio()
  {
    $sql = "SELECT id_municipio as cod, nombre_municipio as nombre FROM municipio ORDER BY nombre_municipio ASC";
    $res = $this->table($sql);
    return $res;
  }

  function BuscarIDdepartamento($municipio)
  {
    $sql = "SELECT id_municipio, id_departamentofk  FROM municipio WHERE id_municipio=:municipio";
    $params = array(
      ':municipio' => $municipio
    );
    $res = $this->row($sql, $params);
    return $res;
  }

  //funcion para la carga de todos los departamentos
  function CargarTodosDepartamentos()
  {
    $sql = "SELECT id_municipio, id_departamentofk as cod, nombre_departamento as nombre FROM municipio m INNER JOIN departamentos d ON m.id_departamentofk=d.id_departamento GROUP BY id_departamentofk";
    $res = $this->table($sql);
    return $res;
  }

  //funcion para ver las solicitudes de los practuicantes
  function VerSolicitudes($codempresa)
  {
    $sql = "SELECT id_solicitudp, id_empresafk, nit_empresa, programafk, motivo_cancelacion, npracticante_solicitudp, fecha_solicitudp, nombre_empresa, nombre_programa, municipiofk_solicitudp, descripcion_solicitudp,observacion_cierre, requisitos_solicitudp, encargado_arl, fecha_creacion_solicitud, fecha_cancelacion_solicitud, estado_solicitud AS valor_solicitud, CASE WHEN estado_solicitud='1' THEN 'SOLICITADO' WHEN estado_solicitud='2' THEN 'EN PROCESO' WHEN estado_solicitud='3' THEN 'ASIGNADO' WHEN estado_solicitud='4' THEN 'CANCELADO' END AS estado_solicitud FROM solicitar_practicantes  sp INNER JOIN empresa  em  ON sp.id_empresafk=em.id_empresa INNER JOIN programa  pr  ON sp.programafk=pr.id_programa WHERE  nit_empresa=:empresa ORDER BY id_solicitudp DESC";
    $params = array(
      ':empresa' => $codempresa
    );
    $resultado = $this->table($sql, $params);
    return $resultado;
  }

  function HallaidSolicitud()
  {
    $sql = "SELECT MAX(id_solicitudp) AS id FROM solicitar_practicantes";
    $resultado = $this->table($sql);
    return $resultado;
  }

  function InfoSolicitud($idsolicitud)
  {
    $sql = "SELECT id_solicitudp,
                id_empresafk,
                nit_empresa,
                programafk, 
                npracticante_solicitudp,
                fecha_solicitudp,
                nombre_empresa,
                correo_empresa,
                nombre_programa,
                municipiofk_solicitudp,
                nombre_municipio,
                motivo_cancelacion,
                nombre_departamento,
                descripcion_solicitudp,
                requisitos_solicitudp,
                encargado_arl,
                fecha_creacion_solicitud,
                fecha_cancelacion_solicitud,
                estado_solicitud AS valor_solicitud,
                CASE  
                WHEN estado_solicitud='1' THEN 'SOLICITADO' 
                WHEN estado_solicitud='2' THEN 'EN PROCESO'
                WHEN estado_solicitud='3' THEN 'ASIGNADO'      
                WHEN estado_solicitud='4' THEN 'CANCELADO'                                  
                END AS estado_solicitud                              
                
                FROM solicitar_practicantes  sp
                INNER JOIN empresa   		em   ON sp.id_empresafk=em.id_empresa  
                INNER JOIN programa  		pr   ON sp.programafk=pr.id_programa
                INNER JOIN municipio 		m    ON sp.municipiofk_solicitudp=m.id_municipio
                INNER JOIN departamentos	d    ON m.id_departamentofk=d.id_departamento
                WHERE id_solicitudp=:idsolicitud";
    $params = array(':id_solicitudp' => $idsolicitud);
    $resultado = $this->row($sql, $params);
    return $resultado;
  }
}
