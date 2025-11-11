<?php
require('../Config/PDOconn.php');
class Inventario extends db
{
    public function guardar_mantenimiento($radio_mantenimiento, $radio_repuesto, $fecha_mantenimiento, $descripcion_repuesto, $descripcion_falla, $descripcion_trabajo, $identificador_activo, $codigo_activo, $fecha_expedicion_translado, $hora_expedicion_translado)
    {
        $insert = "INSERT INTO hoja_activo(id_activofk, codigo_activo, fecha_expedicion, hora_expedicion, fecha_guardado, fecha_mantenimiento, tipo_mantenimiento, cambio_repuesto, descripcion_repuesto, descripcion_falla, descripcion_trabajo) VALUES (:id_activofk, :codigo_activo, :fecha_expedicion, :hora_expedicion, :fecha_guardado, :fecha_mantenimiento, :tipo_mantenimiento, :cambio_repuesto, :descripcion_repuesto, :descripcion_falla, :descripcion_trabajo)";
        $parametros = array(":id_activofk" => $identificador_activo, ":codigo_activo" => $codigo_activo, ":tipo_mantenimiento" => $radio_mantenimiento, ":cambio_repuesto" => $radio_repuesto, ":fecha_mantenimiento" => $fecha_mantenimiento, ":descripcion_repuesto" => $descripcion_repuesto, ":descripcion_falla" => $descripcion_falla, ":descripcion_trabajo" => $descripcion_trabajo, ":fecha_expedicion" => $fecha_expedicion_translado, ":hora_expedicion" => $hora_expedicion_translado, ":fecha_guardado" => $this->datetimeNow());
        $respuesta = $this->query($insert, $parametros);
        return $respuesta;
    }
    public function guardarTranslado($radio_translado, $fecha_salida, $fecha_entrada, $hora_salida, $hora_entrada, $responsable_activo_translado, $area_solicitante_activo_translado, $motivo_activo_translado, $descripcion_activo_translado, $observaciones_activo_translado, $identificador_activo, $codigo_activo, $fecha_expedicion_translado, $hora_expedicion_translado)
    {
        $insert = "INSERT INTO translado_activo(id_elementofk, codigo_actual_elemento, tipo_salida, fecha_salida, fecha_entrada, hora_salida, hora_entrada, solicitante, area_solicitante, motivo, descripcion_activo, observaciones, fecha_expedicion, hora_expedicion) VALUES (:id_elementofk, :codigo_actual_elemento, :tipo_salida, :fecha_salida, :fecha_entrada, :hora_salida, :hora_entrada, :solicitante, :area_solicitante, :motivo, :descripcion_activo, :observaciones, :fecha_expedicion, :hora_expedicion)";
        $parametros = array(":id_elementofk" => $identificador_activo, ":codigo_actual_elemento" => $codigo_activo, ":tipo_salida" => $radio_translado, ":fecha_salida" => $fecha_salida, ":fecha_entrada" => $fecha_entrada, ":hora_salida" => $hora_salida, ":hora_entrada" => $hora_entrada, ":solicitante" => $responsable_activo_translado, ":area_solicitante" => $area_solicitante_activo_translado, ":motivo" => $motivo_activo_translado, ":descripcion_activo" => $descripcion_activo_translado, ":observaciones" => $observaciones_activo_translado, ":fecha_expedicion" => $fecha_expedicion_translado, ":hora_expedicion" => $hora_expedicion_translado);
        $respuesta = $this->query($insert, $parametros);
        return $respuesta;
    }

    //funcion para la consulta de listar los tipos de ambientes
    public function ListarTipoAmbiente()
    {
        $sql = "SELECT infra_id_tipo_area as cod, infra_nombre_tipo_area as nombre FROM infra_tipo_area ORDER BY infra_nombre_tipo_area ASC";
        $res = $this->table($sql);
        return $res;
    }
    //fin de la funcion para la consulta de listar los tipos de ambientes

    //funcion para la consulta de listar las categorias de elementos
    public function ListarSede()
    {
        $sql = "SELECT id_sede as cod, nombre_sede as nombre FROM sede ORDER BY nombre_sede ASC";
        $res = $this->table($sql);
        return $res;
    }
    //fin de la funcion para la consulta de listar las catgorias de elementos
    //funcion para la consulta de listar las marcas de elementos
    public function ListarMarca()
    {
        $sql = "SELECT infra_id_marca as cod, infra_nombre_marca as nombre FROM infra_marca ORDER BY infra_nombre_marca ASC";
        $res = $this->table($sql);
        return $res;
    }
    //fin de la funcion para la consulta de listar las marcas de elementos
    public function ListarAmbiente()
    {
        $sql = "SELECT id_ambiente as cod, nombre_ambiente as nombre FROM ambiente ORDER BY nombre_ambiente ASC";
        $res = $this->table($sql);
        return $res;
    }

    public function CargarTodosAmbientes($TpAmbiente, $Sede)
    {
        $select = "SELECT id_ambiente as cod, nombre_ambiente as nombre FROM ambiente WHERE id_tipofk = :id_tipofk AND id_sedefk= :id_sedefk ORDER BY nombre_ambiente ASC";
        $parametros = array(':id_tipofk' => $TpAmbiente, ':id_sedefk' => $Sede);
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }

    public function CargarAmbienteSede($Sede)
    {
        $select = "SELECT id_ambiente as cod, nombre_ambiente as nombre FROM ambiente WHERE id_sedefk= :id_sedefk ORDER BY nombre_ambiente ASC";
        $parametros = array(':id_sedefk' => $Sede);
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }

    public function CargarTodosElementos()
    {
        $select = "SELECT id_elemento as cod, nombre_elemento as nombre FROM infra_elementos ORDER BY nombre_elemento ASC";
        $resultado = $this->table($select);
        return $resultado;
    }

    public function RegistrarInventario($cod_inventario, $cant_inventario, $ambiente_inventario, $tipo_recurso, $sede, $elemento_inventario, $marca_inventario, $serie_inventario, $funcionales, $fisicas, $fecha, $observaciones)
    { //infra_garantia,infra_modelo,infra_capacidad,infra_frecuencia_manto,infra_fecha_instacion,infra_responsable,infra_cargo_responsable
        $insert = "INSERT INTO infra_inventario(infra_codigo,infra_cantidad, infra_id_ambientefk, infra_id_sedefk, infra_elemento_inventario, infra_tipo_recurso, infra_fecha_compra, infra_id_marcafk, infra_serie, infra_cfuncional, infra_cfisica, infra_fecha_entrada, infra_observaciones)VALUES(:infra_codigo, :infra_cantidad, :infra_id_ambientefk, :infra_id_sedefk, :infra_elemento_inventario, :infra_tipo_recurso, :infra_fecha_compra, :infra_id_marcafk, :infra_serie, :infra_cfuncional, :infra_cfisica, :infra_fecha_entrada, :infra_observaciones)";
        $params = array(':infra_codigo' => $cod_inventario, ':infra_cantidad' => $cant_inventario, ':infra_id_ambientefk' => $ambiente_inventario, ':infra_id_sedefk' => $sede, ':infra_elemento_inventario' => $elemento_inventario, ':infra_tipo_recurso' => $tipo_recurso, ':infra_fecha_compra' => $fecha, ':infra_id_marcafk' => $marca_inventario, ':infra_serie' => $serie_inventario, ':infra_cfuncional' => $funcionales, ':infra_cfisica' => $fisicas, ':infra_fecha_entrada' => $this->datetimeNow(), ':infra_observaciones' => $observaciones);
        $respuesta = $this->query($insert, $params);
        return $respuesta;
    }

    public function EditarInventario($id, $cod_inventario, $cant_inventario, $ambiente_inventario, $tipo_recurso, $sede, $elemento_inventario, $marca_inventario, $serie_inventario, $funcionales, $fisicas, $fecha, $observaciones, $garantia_edit, $modelo_edit, $capacidad_edit, $frecuencia_mantenimiento_edit, $fecha_instalacion_edit, $responsable_area_edit, $cargo_responsable_area_edit, $especificaciones_activo)
    { //infra_garantia,infra_modelo,infra_capacidad,infra_frecuencia_manto,infra_fecha_instacion,infra_responsable,infra_cargo_responsable
        $sql = "UPDATE infra_inventario SET infra_codigo = :infra_codigo, infra_cantidad = :infra_cantidad, infra_id_ambientefk = :infra_id_ambientefk, infra_id_sedefk = :infra_id_sedefk, infra_elemento_inventario =:infra_elemento_inventario, infra_tipo_recurso= :infra_tipo_recurso, infra_fecha_compra= :infra_fecha_compra, infra_fecha_compra=:infra_fecha_compra, infra_id_marcafk = :infra_id_marcafk, infra_serie = :infra_serie, infra_cfuncional=:infra_cfuncional, infra_cfisica = :infra_cfisica, infra_observaciones = :infra_observaciones, infra_garantia = :infra_garantia, infra_modelo = :infra_modelo, infra_capacidad = :infra_capacidad, infra_frecuencia_manto = :infra_frecuencia_manto, infra_fecha_instacion = :infra_fecha_instacion, infra_responsable = :infra_responsable, infra_cargo_responsable = :infra_cargo_responsable, especificaciones_activo = :especificaciones_activo  WHERE infra_id_inventario = :infra_id_inventario";
        $parametros = array(':infra_codigo' => $cod_inventario, ':infra_cantidad' => $cant_inventario, ':infra_id_ambientefk' => $ambiente_inventario, ':infra_id_sedefk' => $sede, ':infra_elemento_inventario' => $elemento_inventario, ':infra_tipo_recurso' => $tipo_recurso, ':infra_fecha_compra' => $fecha, ':infra_id_marcafk' => $marca_inventario, ':infra_serie' => $serie_inventario, ':infra_cfuncional' => $funcionales, ':infra_cfisica' => $fisicas, ':infra_id_inventario' => $id, ':infra_observaciones' => $observaciones, 'infra_garantia' => $garantia_edit, ':infra_modelo' => $modelo_edit, ':infra_capacidad' => $capacidad_edit, ':infra_frecuencia_manto' => $frecuencia_mantenimiento_edit, ':infra_fecha_instacion' => $fecha_instalacion_edit, ':infra_responsable' => $responsable_area_edit, ':infra_cargo_responsable' => $cargo_responsable_area_edit, ':especificaciones_activo' => $especificaciones_activo);
        $respuesta = $this->query($sql, $parametros);
        return $respuesta;
    }
    public function ValidarCodigo($Codigo)
    {
        $sql = "SELECT infra_id_inventario, infra_codigo, infra_serie FROM infra_inventario WHERE infra_codigo = :infra_codigo";
        $params = array(':infra_codigo' => $Codigo);
        $res = $this->row($sql, $params);
        return $res;
    }

    public function ValidarSerial($Serie)
    {
        $sql = "SELECT infra_id_inventario, infra_codigo, infra_serie FROM infra_inventario WHERE infra_serie=:infra_serie";
        $params = array(':infra_serie' => $Serie);
        $res = $this->row($sql, $params);
        return $res;
    }

    public function ValidarCodigoEDIT($Codigo, $id)
    {
        $sql = "SELECT infra_id_inventario, infra_codigo FROM infra_inventario WHERE infra_id_inventario !=:infra_id_inventario AND infra_codigo = :infra_codigo";
        $params = array(':infra_codigo' => $Codigo, ':infra_id_inventario' => $id);
        $res = $this->row($sql, $params);
        return $res;
    }

    public function ValidarSerieEDIT($Serie, $id)
    {
        $sql = "SELECT infra_id_inventario, infra_codigo, infra_serie FROM infra_inventario WHERE infra_id_inventario !=:infra_id_inventario AND infra_serie = :infra_serie";
        $params = array(':infra_serie' => $Serie, ':infra_id_inventario' => $id);
        $res = $this->row($sql, $params);
        return $res;
    }


    public function CargarElementos($RSede, $RArea)
    {
        $select = "SELECT infra_id_inventario, infra_elemento_inventario, infra_codigo, infra_serie, nombre_elemento, infra_observaciones,infra_cantidad FROM infra_inventario v INNER JOIN infra_elementos ele  ON v.infra_elemento_inventario=ele.id_elemento WHERE infra_id_sedefk=:infra_id_sedefk AND infra_id_ambientefk=:infra_id_ambientefk ORDER BY infra_id_inventario ASC";
        $parametros = array(':infra_id_sedefk' => $RSede, ':infra_id_ambientefk' => $RArea);
        $resultado = $this->table($select, $parametros);
        return $resultado;
    }

    public function RegistrarElementos($element)
    {
        $insert = "INSERT INTO infra_elementos(nombre_elemento) VALUES(:nombre_elemento)";
        $params = array(':nombre_elemento' => $element);
        $respuesta = $this->query($insert, $params);
        return $respuesta;
    }

    public function ValidarElemento($element)
    {
        $select = "SELECT id_elemento, nombre_elemento FROM infra_elementos WHERE nombre_elemento=:nombre_elemento";
        $parametros = array(':nombre_elemento' => $element);
        $resultado = $this->row($select, $parametros);
        return $resultado;
    }

    public function RegistrarMarcas($element)
    {
        $insert = "INSERT INTO infra_marca(infra_nombre_marca) VALUES(:infra_nombre_marca)";
        $params = array(':infra_nombre_marca' => $element);
        $respuesta = $this->query($insert, $params);
        return $respuesta;
    }

    public function ValidarMarca($element)
    {
        $select = "SELECT infra_id_marca, infra_nombre_marca FROM infra_marca WHERE infra_nombre_marca=:infra_nombre_marca";
        $parametros = array(':infra_nombre_marca' => $element);
        $resultado = $this->row($select, $parametros);
        return $resultado;
    }

    public function EliminarElemento($IdInventario)
    {
        $sql = "DELETE FROM infra_inventario WHERE infra_id_inventario = :infra_id_inventario";
        $params = array(':infra_id_inventario' => $IdInventario);
        $rep = $this->query($sql, $params);
        return $rep;
    }

    //funcion para la consulta agrupada de elementos por sede 
    public function ConsultaElementoporSede($sede){
        $select="SELECT infra_id_inventario,
                        SUM(infra_cantidad) AS cantidad,
                        infra_id_ambientefk,
                        infra_id_sedefk,
                        nombre_sede,
                        infra_elemento_inventario,
                        nombre_elemento,
                        infra_id_ambientefk,
                        nombre_ambiente          
                        FROM infra_inventario i 
                        INNER JOIN infra_elementos e ON i.infra_elemento_inventario=e.id_elemento
                        INNER JOIN ambiente a ON i.infra_id_ambientefk=a.id_ambiente
                        INNER JOIN sede     s ON i.infra_id_sedefk=s.id_sede
                        WHERE infra_id_sedefk=:sede
                        GROUP BY infra_elemento_inventario
                        ORDER BY infra_elemento_inventario";
    $params = array(':sede' => $sede);
    $resultado = $this->table($select, $params);
    return $resultado;
    }

}
