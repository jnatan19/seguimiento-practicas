<?php
require_once('../Config/PDOconn.php');
class Pago extends db
{
    //SELECT * FROM periodo ORDER BY id_periodo DESC LIMIT 1; // para obtener el ultimo periodo
    //SELECT SUM(tran.valor) AS total_periodo, tran.id_periodo_fk AS id_periodofk, per.periodo AS nombre_periodo FROM transaccion tran INNER JOIN periodo per ON per.id_periodo=tran.id_periodo_fk WHERE id_inscripcionfk=1051 GROUP BY periodo; //mirada rapida en general de los movimientos
    public function consulta_otros_detalle($id_sujeto)
    {
        $select = "SELECT ct.nombre AS nombre_concepto, tra.id_periodo_fk AS period_transaccion, tra.id AS id_transaccion, tra.valor AS valor_transaccion, tra.concepto AS id_concepto, tra.fecha AS fecha_transaccion, tra.estado AS estado_transaccion, tra.referencia_pago AS referencia_pago, tra.comentarios AS comentarios, tra.imagen AS imagen_transaccion 
        FROM transaccion tra 
        INNER JOIN conceptos_transacciones ct ON ct.id = tra.concepto
        WHERE id_inscripcionfk=:id_sujeto AND direccion_pago=0 ORDER BY fecha DESC";
        $parametros = array(":id_sujeto" => $id_sujeto);
        $respuesta = $this->table($select, $parametros);
        return $respuesta;
    }

    public function consulta_otros_global($id_sujeto)
    {
        $select = "SELECT ct.nombre AS nombre_concepto, tra.id_periodo_fk AS period_transaccion, tra.id AS id_transaccion, SUM(tra.valor) AS valor_transaccion, tra.concepto AS id_concepto, tra.fecha AS fecha_transaccion, tra.estado AS estado_transaccion
        FROM transaccion tra 
        INNER JOIN conceptos_transacciones ct ON ct.id = tra.concepto
        WHERE id_inscripcionfk=:id_sujeto AND direccion_pago=0 GROUP BY concepto ORDER BY fecha DESC";
        $parametros = array(":id_sujeto" => $id_sujeto);
        $respuesta = $this->table($select, $parametros);
        return $respuesta;
    }
    public function consulta_periodos_global($id_sujeto)
    {
        $select = "SELECT tra.id_periodo_fk AS id_periodo_fk, per.periodo AS periodo, tra.id AS id, SUM(tra.valor) AS valor, tra.concepto AS concepto, tra.fecha AS fecha, tra.estado AS estado, tra.referencia_pago AS referencia_pago, tra.comentarios AS comentarios 
            FROM transaccion tra
            INNER JOIN periodo per ON per.id_periodo = tra.id_periodo_fk
            WHERE id_inscripcionfk=:id_sujeto AND direccion_pago=1 GROUP BY id_periodo_fk ORDER BY id_periodo_fk  DESC";
        $parametros = array(":id_sujeto" => $id_sujeto);
        $respuesta = $this->table($select, $parametros);
        return $respuesta;
    }

    public function consulta_periodos_detalle($id_sujeto)
    {
        $select = "SELECT tra.id_periodo_fk AS id_periodo_fk, per.periodo AS periodo, tra.id AS id, tra.valor AS valor, tra.concepto AS concepto, tra.fecha AS fecha, tra.estado AS estado, tra.referencia_pago AS referencia_pago, tra.comentarios AS comentarios, tra.imagen AS imagen_transaccion
        FROM transaccion tra
        INNER JOIN periodo per ON per.id_periodo = tra.id_periodo_fk
        WHERE id_inscripcionfk=:id_sujeto AND direccion_pago=1 ORDER BY tra.fecha  DESC";
        $parametros = array(":id_sujeto" => $id_sujeto);
        $respuesta = $this->table($select, $parametros);
        return $respuesta;
    }
    
    public function getAllPeriodos($id_estudiante)
    {
        $consulta = "SELECT SUM(tran.valor) AS total_periodo, tran.id_periodo_fk AS id_periodofk, per.periodo AS nombre_periodo FROM transaccion tran INNER JOIN periodo per ON per.id_periodo=tran.id_periodo_fk WHERE id_inscripcionfk=:id_estudiante AND direccion_pago = 1 GROUP BY per.id_periodo ORDER BY per.id_periodo DESC";
        $parametros = array(":id_estudiante" => $id_estudiante);
        $respuesta = $this->table($consulta, $parametros);
        return $respuesta;
    }

    public function proximos_periodos($id_periodo)
    {
        $consulta = "SELECT id_periodo, periodo FROM periodo where id_periodo > :periodoArranque";
        $parametros = array(":periodoArranque" => $id_periodo);
        $respuesta = $this->table($consulta, $parametros);
        return $respuesta;
    }
    public function confirmarAgregarPago($id_inscripcionfk, $entidad_financiera, $direccion_pago, $concepto, $tipo_abono, $periodo, $valor, $referencia_pago, $quien_registra,  $comentarios, $imagen)
    {
        $insert = "INSERT INTO transaccion(id_inscripcionfk, entidad_financiera, direccion_pago, concepto, tipo_abono, id_periodo_fk, valor, referencia_pago, quien_registra, fecha, comentarios, imagen, estado) VALUES (:id_inscripcionfk, :entidad_financiera, :direccion_pago, :concepto, :tipo_abono, :periodo, :valor, :referencia_pago, :quien_registra, :fecha, :comentarios, :imagen, :estado_pago)";
        $parametros = array(':id_inscripcionfk' => $id_inscripcionfk, ':entidad_financiera' => $entidad_financiera, ':direccion_pago' => $direccion_pago, ':concepto' => $concepto, ':tipo_abono' => $tipo_abono, ':periodo' => $periodo, ':valor' => $valor, ':referencia_pago' => $referencia_pago, ':quien_registra' => $quien_registra, ':fecha' => $this->datetimeNow(), ':comentarios' => $comentarios, ':imagen' => $imagen, ':estado_pago' => "1");
        $respuesta = $this->query($insert, $parametros);
        return $respuesta;
    }
    public function hayCopiaMatricula($id_estudiante, $periodo_pago)
    {
        $select = "SELECT id_inscripcionfk, entidad_financiera, direccion_pago, concepto, tipo_abono, id_periodo_fk, valor, referencia_pago, quien_registra, fecha, comentarios, imagen, estado FROM transaccion WHERE id_inscripcionfk = :id AND id_periodo_fk = :periodo";
        $parametros = array(':id' => $id_estudiante, ':periodo' => $periodo_pago);
        $respuesta = $this->table($select, $parametros);
        return $respuesta;
    }
    public function hacerCopiaMatricula($id, $periodo_pago, $entidad_financiera, $valor_pago, $descripcion, $direccion_concepto, $id_concepto, $tipo_concepto, $estado, $fecha, $quien, $referencia_transaccion)
    {
        $insert = "INSERT INTO transaccion(
            id_inscripcionfk, 
            entidad_financiera, 
            direccion_pago, 
            concepto, 
            tipo_abono, 
            id_periodo_fk, 
            valor, 
            referencia_pago, 
            quien_registra, 
            fecha, 
            comentarios, 
            estado
        ) VALUES (
            :id_inscripcionfk, 
            :entidad_financiera, 
            :direccion_pago, 
            :concepto, 
            :tipo_abono, 
            :periodo, 
            :valor, 
            :referencia_pago, 
            :quien_registra, 
            :fecha, 
            :comentarios, 
            :estado
        )";
        $parametros = array(
            ':id_inscripcionfk' => $id,
            ':entidad_financiera' => $entidad_financiera,
            ':direccion_pago' => $direccion_concepto,
            ':concepto' => $id_concepto,
            ':tipo_abono' => $tipo_concepto,
            ':periodo' => $periodo_pago,
            ':valor' => $valor_pago,
            ':referencia_pago' => $referencia_transaccion,
            ':quien_registra' => $quien,
            ':fecha' => $fecha,
            ':comentarios' => $descripcion,
            ':estado' => $estado
        );
        $respuesta = $this->query($insert, $parametros);
        return $respuesta;
    }
    public function verDescripcionTipotransaccion($tipo)
    {
        $consulta = "SELECT id, nombre, descripcion, estado FROM tipo_transaccion WHERE id = :id;";
        $parametros = array(':id' => $tipo);
        $respuesta = $this->row($consulta, $parametros);
        return $respuesta;
    }
    public function ListarInscritos()
    {
        $sql = "SELECT id_inscripcion, 
       identificacion,
       tipo_identificacionfk,
       nombre_identidad,
       nombre_estudiante,
       apellido_estudiante,
       telefono_estudiante,
       email_estudiante,
       celular_estudiante,
       id_sede_inscripcionfk,
       nombre_sede,
       id_periodo_inscripcionfk,
       periodo,
       id_programa_inscripcionfk,
       nombre_programa,
       valor_programa,
       valor_pension,
       valor_seguro,
       id_horario_inscripcionfk,
       nombre_horario,
       dia_horario,
       id_convenio_inscripcionfk,
       descripcion_convenio,
       des_convenio,
       valor_descuento_convenio,
       valor_pension_convenio,
       id_medio_inscripcionfk,
       origen_medio,
       fecha_inscripcion,
       usuario_registra_inscripcion,
       estado_inscripcion,
       estado_registro AS valor_registro,
        CASE  
            WHEN estado_registro='1' THEN 'INSCRITO' 
            WHEN estado_registro='2' THEN 'MATRICULADO'                                    
            END AS estado_registro      
       FROM inscripcion i
       INNER JOIN tipo_identidad          ti    ON i.tipo_identificacionfk=ti.id_tipo
       INNER JOIN sede                    s     ON i.id_sede_inscripcionfk=s.id_sede
       INNER JOIN periodo                 p     ON i.id_periodo_inscripcionfk=p.id_periodo
       INNER JOIN programa                pt    ON i.id_programa_inscripcionfk=pt.id_programa
       INNER JOIN horario                 h     ON i.id_horario_inscripcionfk=h.id_horario
       INNER JOIN convenio                c     ON i.id_convenio_inscripcionfk=c.id_convenio
       INNER JOIN medio_entrada           m     ON i.id_medio_inscripcionfk=m.id_medio
       WHERE estado_registro=1 AND estado_inscripcion='on' ORDER BY nombre_estudiante";
        $respuesta = $this->table($sql);
        return $respuesta;
    }





    public function verCoincidencias($valor)
    {
        $consulta = "SELECT 
            ins.id_inscripcion as id_inscripcion, 
            ins.identificacion as documento, 
            ins.nombre_estudiante as nombres_estudiante, 
            ins.apellido_estudiante as apellidos_estudiante, 
            prog.id_programa as id_programa, 
            prog.valor_programa as valor_programa, 
            prog.valor_pension as valor_pension, 
            prog.id_areafk as area_programa, 
            prog.valor_seguro as valor_seguro, 
            CONCAT(prog.nombre_programa,' (',prog.codigo_programa,')') as nombre_programa, 
            mat.valor_programades as valor_descuento_programa, 
            mat.valor_pensiondes as valor_descuento_pension, 
            mat.valor_pago as valor_pago_matricula, 
            peri.id_periodo as id_periodo, 
            peri.periodo as nombre_periodo, 
            enfi.id_financia as entidad_financiera, 
            enfi.modo_pago as modalidad_pago, 
            mat.ticket_numero as ticket_numero, 
            mat.observacion as observacion_matricula, 
            mat.usuario_registra_matricula, 
            mat.fecha_registra_matricula 
        FROM 
            matricula mat 
            INNER JOIN inscripcion ins ON ins.id_inscripcion = mat.id_matricula_inscripcionfk 
            INNER JOIN programa prog ON prog.id_programa = ins.id_programa_inscripcionfk 
            INNER JOIN periodo peri ON peri.id_periodo = ins.id_periodo_inscripcionfk 
            INNER JOIN entidad_financia enfi ON enfi.id_financia = mat.id_matricula_financiafk
        WHERE 
            (ins.identificacion = :valor OR 
            ins.identificacion LIKE :valorLike OR
            ins.nombre_estudiante=:valor OR 
            ins.nombre_estudiante LIKE :valorLike OR
            ins.apellido_estudiante=:valor OR 
            ins.apellido_estudiante LIKE :valorLike) AND
            (ins.estado_registro) = 2 AND 
            (mat.valor_pago > 0);";
        $parametros = array(
            ':valor' => $valor,
            ':valorLike' => '%' . $valor . '%'
        );
        $respuesta = $this->table($consulta, $parametros);
        return $respuesta;
    }
    public function verPagoMatricula($valor)
    {
        $consulta =
            "SELECT 
        ins.id_inscripcion as id_inscripcion,
        ins.identificacion as documento, 
        ins.nombre_estudiante as nombres_estudiante, 
        ins.apellido_estudiante as apellidos_estudiante, 
        prog.id_programa as id_programa,
        prog.valor_programa as valor_programa, 
        prog.valor_pension as valor_pension, 
        prog.valor_seguro as valor_seguro, 
        prog.id_areafk as area_programa, 
        CONCAT(prog.nombre_programa,' (',prog.codigo_programa,')') as nombre_programa,
        mat.valor_programades as valor_descuento_programa, 
        mat.valor_pensiondes as valor_descuento_pension,
        mat.valor_pago as valor_pago_matricula
        FROM 
        matricula mat 
        INNER JOIN inscripcion ins ON ins.id_inscripcion = mat.id_matricula_inscripcionfk
        INNER JOIN programa prog ON prog.id_programa = ins.id_programa_inscripcionfk 
        WHERE 
        (ins.id_inscripcion = :valor);";
        $parametros = array(':valor' => $valor);
        $respuesta = $this->row($consulta, $parametros);
        return $respuesta;
    }
    public function sumatoriaDemasPagos($codigo_usuario)
    {
        $consulta = "SELECT SUM(tran.valor) AS total_pagado FROM transaccion tran INNER JOIN periodo per ON per.id_periodo=tran.id_periodo_fk WHERE id_inscripcionfk=:codigo AND direccion_pago=1; ";
        $parametros = array(":codigo" => $codigo_usuario);
        $respuesta = $this->row($consulta, $parametros);
        return $respuesta;
    }

    public function traerValorOtros($concepto, $id_estudiante)
    {/// id, nombre_concepto, total_pagado, valor_tope
        $select = "SELECT ct.id AS id_concepto, SUM(tran.valor) AS total_pagado, ct.nombre AS nombre_concepto, ct.valor AS valor_tope FROM transaccion tran
        INNER JOIN conceptos_transacciones ct ON ct.id=tran.concepto
        WHERE tran.id_inscripcionfk=:id_estudiante AND ct.id=:concepto
        GROUP BY ct.id";
        $parametros = array(":concepto" => $concepto, ":id_estudiante" => $id_estudiante);
        $respuesta = $this->row($select, $parametros);
        return $respuesta;
    }

    public function consultarDetallesOtrosPagos($id_concepto)
    {
        $select = "SELECT * FROM conceptos_transacciones WHERE id=:id_concepto";
        $parametros = array(":id_concepto" => $id_concepto);
        $respuesta = $this->row($select, $parametros);
        return $respuesta;
    }
    /* Metodos para los Niveles */
    public function listarTipoTransaccion()
    {
        $consulta = "SELECT id, nombre, descripcion, estado FROM tipo_transaccion WHERE estado = 1;";
        $respuesta = $this->table($consulta);
        return $respuesta;
    }
    public function ListarNiveles()
    {
        $consulta = "SELECT id, nombre, descripcion, estado FROM tipo_transaccion";
        $respuesta = $this->table($consulta);
        return $respuesta;
    }
    public function BuscarDuplicadoEtiquetaNivel($valor)
    {
        $consulta = "SELECT id, nombre, descripcion, estado FROM tipo_transaccion WHERE nombre = :valor";
        $parametros = array(':valor' => $valor);
        $respuesta = $this->row($consulta, $parametros);
        return $respuesta;
    }
    public function BuscarDuplicadoEtiquetaNivelIdIncluido($valor, $id)
    {
        $consulta = "SELECT id, nombre, descripcion, estado FROM tipo_transaccion WHERE nombre = :valor AND id <> :id";
        $parametros = array(':valor' => $valor, ':id' => $id);
        $respuesta = $this->row($consulta, $parametros);
        return $respuesta;
    }
    public function EditarNivelDePago($id, $nombre, $descripcion, $estado)
    {
        $consulta = "UPDATE tipo_transaccion SET nombre = :nombre, descripcion = :descripcion, estado = :estado WHERE id = :id";
        $parametros = array(':id' => $id, ':nombre' => $nombre, ':descripcion' => $descripcion, ':estado' => $estado);
        $respuesta = $this->query($consulta, $parametros);
        return $respuesta;
    }
    public function AgregarNivelDePago($nombre, $descripcion, $estado)
    {
        $consulta = "INSERT INTO tipo_transaccion(nombre, descripcion, estado) VALUES (:nombre, :descripcion, :estado)";
        $parametros = array(':nombre' => $nombre, ':descripcion' => $descripcion, ':estado' => $estado);
        $respuesta = $this->query($consulta, $parametros);
        return $respuesta;
    }
    /* Metodos para los Niveles */


    /* Metodos para los conceptos */
    public function ListarConceptosSelect($direccion_concepto)
    {
        $consulta = "SELECT id, nombre, descripcion, estado FROM conceptos_transacciones WHERE estado = 1 AND inclusion=:direccion_concepto;";
        $parametros = array(":direccion_concepto" => $direccion_concepto);
        $respuesta = $this->table($consulta, $parametros);
        return $respuesta;
    }
    public function ListarConceptos()
    {
        $consulta = "SELECT id, nombre, descripcion, valor, estado, inclusion FROM conceptos_transacciones";
        $respuesta = $this->table($consulta);
        return $respuesta;
    }
    public function BuscarDuplicadoEtiquetaConcepto($valor)
    {
        $consulta = "SELECT id, nombre, descripcion, estado, inclusion FROM conceptos_transacciones WHERE nombre = :valor";
        $parametros = array(':valor' => $valor);
        $respuesta = $this->table($consulta, $parametros);
        return $respuesta;
    }
    public function BuscarDuplicadoEtiquetaConceptoIdIncluido($valor, $id)
    {
        $consulta = "SELECT id, nombre, descripcion, estado, inclusion FROM conceptos_transacciones WHERE nombre = :valor AND id <> :id";
        $parametros = array(':valor' => $valor, ':id' => $id);
        $respuesta = $this->table($consulta, $parametros);
        return $respuesta;
    }

    public function EditarConceptoDePago($id, $nombre, $descripcion, $valor_concepto, $estado, $inclusion)
    {
        $consulta = "UPDATE conceptos_transacciones SET nombre = :nombre, descripcion = :descripcion, valor = :valor, estado = :estado, inclusion=:inclusion WHERE id = :id";
        $parametros = array(':id' => $id, ':nombre' => $nombre, ':descripcion' => $descripcion, ':valor' => $valor_concepto, ':estado' => $estado, ":inclusion" => $inclusion);
        $respuesta = $this->query($consulta, $parametros);
        return $respuesta;
    }
    public function AgregarConceptoDePago($nombre, $descripcion, $valor_concepto, $estado, $inclusion)
    {
        $consulta = "INSERT INTO conceptos_transacciones(nombre, descripcion, valor, estado, inclusion) VALUES (:nombre, :descripcion, :valor, :estado, :inclusion)";
        $parametros = array(':nombre' => $nombre, ':descripcion' => $descripcion, ':valor' => $valor_concepto, ':estado' => $estado, ":inclusion" => $inclusion);
        $respuesta = $this->query($consulta, $parametros);
        return $respuesta;
    }
    /* Metodos para los conceptos */
    public function verificarReferenciaPago($entidad, $referencia)
    {
        $select = "SELECT * FROM transaccion WHERE entidad_financiera=:entidad AND referencia_pago=:refe";
        $parametros = array(":entidad"=>$entidad, ":refe"=>$referencia);
        $respuesta =$this->table($select, $parametros);
        return $respuesta;
    }
}
