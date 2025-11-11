<?php
include '../Config/config.php';
$identificador_activo = $_POST['identificador_activo'];
$fechadeActualizacion='Aun no hay registros';

$database = new PDO(connstring, user, pass);
$fecha_guardado_final = $database->prepare("SELECT fecha_guardado FROM hoja_activo WHERE id_activofk = :valor ORDER BY fecha_guardado DESC LIMIT 1");
$fecha_guardado_final->bindValue(':valor', $identificador_activo, PDO::PARAM_STR);
$fecha_guardado_final->execute();
if (!$fecha_guardado_final->rowCount() == 0) {
    while ($fecha = $fecha_guardado_final->fetch()) {
        $fechadeActualizacion=$fecha['fecha_guardado'];
    }
}


$db = new PDO(connstring, user, pass);

$query = $db->prepare(
    "SELECT 
    id, 
    id_activofk, 
    codigo_activo, 
    fecha_expedicion, 
    hora_expedicion, 
    fecha_guardado, 
    fecha_mantenimiento, 
    tipo_mantenimiento, 
    cambio_repuesto, 
    descripcion_repuesto, 
    descripcion_falla, 
    descripcion_trabajo 
    FROM hoja_activo 
    WHERE id_activofk = :valor 
    ORDER BY fecha_mantenimiento DESC"
);
$query->bindValue(':valor', $identificador_activo, PDO::PARAM_STR);
$query->execute();

$db2 = new PDO(connstring, user, pass);
$query2 = $db2->prepare(
    "SELECT 
    v.infra_id_inventario, 
    v.infra_codigo, 
    v.infra_cantidad, 
    v.infra_id_ambientefk, 
    v.infra_id_sedefk, 
    v.infra_elemento_inventario, 
    v.infra_tipo_recurso, 
    v.infra_fecha_compra, 
    v.infra_id_marcafk, 
    v.infra_serie, 
    v.infra_cfuncional, 
    v.infra_cfisica, 
    v.infra_fecha_entrada, 
    am.nombre_ambiente, 
    am.cod_ambiente, 
    se.nombre_sede, 
    am.id_tipofk, 
    ma.infra_nombre_marca, 
    ele.nombre_elemento, 
    v.infra_observaciones, 
    v.infra_garantia, 
    v.infra_modelo, 
    v.infra_capacidad, 
    v.infra_frecuencia_manto, 
    v.infra_fecha_instacion, 
    v.infra_responsable, 
    v.infra_cargo_responsable, 
    v.especificaciones_activo 
    FROM infra_inventario v 
    INNER JOIN infra_elementos  ele  ON v.infra_elemento_inventario=ele.id_elemento 
    INNER JOIN ambiente am   ON v.infra_id_ambientefk=am.id_ambiente 
    INNER JOIN sede se ON v.infra_id_sedefk=se.id_sede 
    INNER JOIN infra_marca ma ON v.infra_id_marcafk=ma.infra_id_marca 
    WHERE v.infra_id_inventario = :valor"
);
$query2->bindValue(':valor', $identificador_activo, PDO::PARAM_STR);
$query2->execute();
$nombre_elemento = 'No definido';
$marca = 'No definido';
$modelo = 'No definido';
$serial = 'No definido';
$la_capacidad = 'No definido';
$el_codigo = 'No definido';
$garantia = 'No definido';
$sede = 'No definido';
$ubicacion = 'No definido';
$frecuencia_manto = 'No definido';
$fecha_actualizacion_registro = 'No definido';
$fecha_compra = 'No definido';
$fecha_instalacion = 'No definido';
$responsable_area = 'No definido';
$cargo_responsable = 'No definido';
$especificaciones_activo = 'No definido';
if (!$query2->rowCount() == 0) {
    while ($row2 = $query2->fetch()) {
        if (!$row2['especificaciones_activo'] == '') {
            $especificaciones_activo = $row2['especificaciones_activo'];
        }
        if (!$row2['nombre_elemento'] == '') {
            $nombre_elemento = $row2['nombre_elemento'];
        }
        if (!$row2['infra_nombre_marca'] == '') {
            $marca = $row2['infra_nombre_marca'];
        }
        if (!$row2['infra_modelo'] == '') {
            $modelo = $row2['infra_modelo'];
        }
        if (!$row2['infra_serie'] == '') {
            $serial = $row2['infra_serie'];
        }
        if (!$row2['infra_capacidad'] == '') {
            $la_capacidad = $row2['infra_capacidad'];
        }
        if (!$row2['infra_codigo'] == '') {
            $el_codigo = $row2['infra_codigo'];
        }
        if (!$row2['infra_garantia'] == '') {
            $garantia = $row2['infra_garantia'];
        }
        if (!$row2['nombre_sede'] == '') {
            $sede = $row2['nombre_sede'];
        }
        if (!$row2['nombre_ambiente'] == '') {
            $ubicacion = $row2['nombre_ambiente'];
        }
        if (!$row2['infra_frecuencia_manto'] == '') {
            $frecuencia_manto = $row2['infra_frecuencia_manto'];
        }
        if (!$row2['infra_fecha_compra'] == '') {
            $fecha_compra = $row2['infra_fecha_compra'];
        }
        if (!$row2['infra_fecha_instacion'] == '') {
            $fecha_instalacion = $row2['infra_fecha_instacion'];
        }
        if (!$row2['infra_responsable'] == '') {
            $responsable_area = $row2['infra_responsable'];
        }
        if (!$row2['infra_cargo_responsable'] == '') {
            $cargo_responsable = $row2['infra_cargo_responsable'];
        }

        //$fecha_actualizacion_registro = $row2['nombre_ambiente'];
    }
}

?>
<button class="btn btn-danger hidden-print" title="Volver" onclick="volver_vista_mantenimiento();">Volver</button>
<button class="btn btn-primary hidden-print" title="Imprimir" onclick="imprSelec('tablaFinal');">Imprimir</button>
<div class="hidden-print" style="height: 40px;"></div>
<div id="tablaFinal">
    <table style="width: 100%;border-collapse: collapse !important;" class="table table-responsive table-bordered">

        <tbody>
            <tr>
                <!--14-->
                <td colspan="5" class="text-center" style="vertical-align: middle;">
                    <img src="assets/images/logo-system-07.png" style="width: 90px; height:90px" alt="">
                </td>
                <td colspan="20" class="text-center" style="vertical-align: middle;">
                    <h4 class="modal-title"><B>HOJA DE VIDA DE ELEMENTOS DE LA INFRAESTRUCTURA</B></h4>
                </td>
                <td colspan="5" class="text-center" style="vertical-align: middle;">
                    Código: FO-IN-003
                    <hr style="margin: 2px !important;padding:0px">
                    Fecha de Vigencia:<br> 07-04-2014
                    <hr style="margin: 2px !important;padding:0px">
                    Versión: 3
                </td>
            </tr>
            <tr style="border-left: solid transparent !important;border-right: solid transparent !important;">
                <td colspan="30" style="height:12px !important"></td>
            </tr>
            <tr>
                <td colspan="30" class="text-center bg-gray">
                    <b>INFORMACIÓN GENERAL</b>
                </td>
            </tr>
            <tr>
                <td colspan="4" style="font-size: 10px !important;vertical-align: middle">
                    <b>NOMBRE DE ELEMENTO:</b>
                </td>
                <td colspan="10" style="font-size: 10px !important;vertical-align: middle">
                    <span><?= $nombre_elemento ?></span>
                </td>
                <td colspan="4" style="font-size: 10px !important;vertical-align: middle">
                    <b>MARCA:</b>
                </td>
                <td colspan="6" style="font-size: 10px !important;vertical-align: middle">
                    <?= $marca ?>
                </td>
                <td colspan="2" style="font-size: 10px !important;vertical-align: middle">
                    <b>MODELO:</b>
                </td>
                <td colspan="4" style="font-size: 10px !important;vertical-align: middle">
                    <?= $modelo ?>
                </td>
            </tr>
            <tr>
                <td colspan="2" style="font-size: 10px !important;vertical-align: middle">
                    <b>SERIAL:</b>
                </td>
                <td colspan="4" style="font-size: 10px !important;vertical-align: middle">
                    <?= $serial ?>
                </td>
                <td colspan="9" style="font-size: 10px !important;vertical-align: middle">
                    <b>CAPACIDAD (Aplica para aires):</b>
                </td>
                <td colspan="9" style="font-size: 10px !important;vertical-align: middle">
                    <?= $la_capacidad ?>
                </td>
                <td colspan="2" style="font-size: 10px !important;vertical-align: middle">
                    <b>CÓDIGO:</b>
                </td>
                <td colspan="4" style="font-size: 10px !important;vertical-align: middle">
                    <?= $el_codigo ?>
                </td>
            </tr>
            <tr>
                <td colspan="3" style="font-size: 10px !important;vertical-align: middle">
                    <b>GARANTÍA:</b>
                </td>
                <td colspan="2" style="font-size: 10px !important;vertical-align: middle">
                    <?= $garantia ?>
                </td>
                <td colspan="2" style="font-size: 10px !important;vertical-align: middle">
                    <b>SEDE:</b>
                </td>
                <td colspan="2" style="font-size: 10px !important;vertical-align: middle">
                    <?= $sede ?>
                </td>
                <td colspan="2" style="font-size: 10px !important;vertical-align: middle">
                    <b>UBICACIÓN:</b>
                </td>
                <td colspan="9" style="font-size: 10px !important;vertical-align: middle">
                    <?= $ubicacion ?>
                </td>
                <td colspan="7" style="font-size: 10px !important;vertical-align: middle">
                    <b>FRECUENCIA MANTO:</b>
                </td>
                <td colspan="3" style="font-size: 10px !important;vertical-align: middle">
                    <?= $frecuencia_manto ?>
                </td>
            </tr>
            <tr>
                <td colspan="6" style="font-size: 10px !important;vertical-align: middle">
                    <b>FECHA ACTUALIZACION REGISTRO:</b>
                </td>
                <td colspan="4" style="font-size: 10px !important;vertical-align: middle">
                    <span id="ultima_fecha_actualizacion"><?= str_replace("-", "/", $fechadeActualizacion) ?></span>
                </td>
                <td colspan="6" style="font-size: 10px !important;vertical-align: middle">
                    <b>FECHA COMPRA:</b>
                </td>
                <td colspan="4" style="font-size: 10px !important;vertical-align: middle">
                    <?= str_replace("-", "/", $fecha_compra) ?>
                </td>
                <td colspan="6" style="font-size: 10px !important;vertical-align: middle">
                    <b>FECHA DE INSTALACION:</b>
                </td>
                <td colspan="4" style="font-size: 10px !important;vertical-align: middle">
                    <?= str_replace("-", "/", $fecha_instalacion) ?>
                </td>
            </tr>
            <tr>
                <td colspan="5" style="font-size: 10px !important;vertical-align: middle">
                    <b>RESPONSABLE DEL AREA:</b>
                </td>
                <td colspan="10" style="font-size: 10px !important;vertical-align: middle">
                    <?= $responsable_area ?>
                </td>
                <td colspan="5" style="font-size: 10px !important;vertical-align: middle">
                    <b>CARGO:</b>
                </td>
                <td colspan="10" style="font-size: 10px !important;vertical-align: middle">
                    <?= $cargo_responsable ?>
                </td>
            </tr>
            <tr>
                <td class="text-center bg-gray" colspan="30">
                    <b>CARACTERISTICAS TECNICAS DEL ELEMENTO</b>
                </td>
            </tr>
            <tr>
                <td colspan="30" style="font-size: 10px !important;vertical-align: middle">
                    <?= $especificaciones_activo ?>
                </td>
            </tr>
            <tr>
                <td class="text-center bg-gray" colspan="30">
                    <b>HISTORIAL</b>
                </td>
            </tr>

            <?php $i = 1;
            if (!$query->rowCount() == 0) {
                $tope = $query->rowCount(); ?>
                <tr>
                    <td colspan="2" class="text-center" style="font-size: 10px !important;vertical-align: middle">
                        <b>FECHA</b>
                    </td>
                    <td colspan="5" style="vertical-align: middle">
                        <div>
                            <div class="text-center" style="font-size: 10px !important;vertical-align: middle">
                                <b>TIPO DE <br>MANTENIMIENTO</b>
                            </div>
                        </div><br>
                        <div class="garden">
                            <div class="text-center plant" style="font-size: 10px !important;vertical-align: middle">
                                <b>P</b>
                            </div>
                            <div class="text-center plant" style="font-size: 10px !important;vertical-align: middle">
                                <b>C</b>
                            </div>
                        </div>
                    </td>
                    <td colspan="5" style="vertical-align: middle">
                        <div>
                            <div class="text-center" style="font-size: 10px !important;vertical-align: middle">
                                <b>¿CAMBIO DE <br>REPUESTO?</b>
                            </div>
                        </div><br>
                        <div class="garden">
                            <div class="text-center plant" style="font-size: 10px !important;vertical-align: middle">
                                <b>SI</b>
                            </div>
                            <div class="text-center plant" style="font-size: 10px !important;vertical-align: middle">
                                <b>NO</b>
                            </div>
                        </div>
                    </td>
                    <td colspan="6" class="text-center" style="font-size: 10px !important;vertical-align: middle">
                        <b>DESCRIPCIÓN DEL REPUESTO</b>
                    </td>
                    <td colspan="6" class="text-center" style="font-size: 10px !important;vertical-align: middle">
                        <b>DESCRIPCION DE LA FALLA PRESENTADA</b>
                    </td>
                    <td colspan="6" class="text-center" style="font-size: 10px !important;vertical-align: middle">
                        <b>OBSERVACIONES - TRABAJO REALIZADO</b>
                    </td>
                </tr>
                <?php while ($row = $query->fetch()) { ?>
                    <tr>
                        <td colspan="2" class="text-center" style="font-size: 10px !important;vertical-align: middle">
                            <?php
                            $fecha = str_replace("-", "/", $row['fecha_mantenimiento']);
                            $fecha2 = str_replace("T", "<br>", $fecha);
                            echo $fecha2;
                            ?>
                        </td>
                        <td colspan="5" style="vertical-align: middle; padding:0px">
                            <div class="garden">
                                <?php if ($row['tipo_mantenimiento'] == 'Preventivo') { ?>
                                    <div class="text-center plant" style="font-size: 10px !important;vertical-align: middle; border-right:solid 1px #000;">
                                        <b>X</b>
                                    </div>
                                    <div class="text-center plant" style="font-size: 10px !important;vertical-align: middle">
                                        <b></b>
                                    </div>
                                <?php }
                                if ($row['tipo_mantenimiento'] == 'Correctivo') { ?>
                                    <div class="text-center plant" style="font-size: 10px !important;vertical-align: middle; border-right:solid 1px #000;">
                                        <b></b>
                                    </div>
                                    <div class="text-center plant" style="font-size: 10px !important;vertical-align: middle">
                                        <b>X</b>
                                    </div>
                                <?php } ?>
                            </div>
                        </td>
                        <td colspan="5" style="vertical-align: middle">
                            <div class="garden">
                                <?php if ($row['cambio_repuesto'] == 'SI') { ?>
                                    <div class="text-center plant" style="font-size: 10px !important;vertical-align: middle; border-right:solid 1px #000;">
                                        <b>X</b>
                                    </div>
                                    <div class="text-center plant" style="font-size: 10px !important;vertical-align: middle">
                                        <b></b>
                                    </div>
                                <?php }
                                if ($row['cambio_repuesto'] == 'NO') { ?>
                                    <div class="text-center plant" style="font-size: 10px !important;vertical-align: middle; border-right:solid 1px #000;">
                                        <b></b>
                                    </div>
                                    <div class="text-center plant" style="font-size: 10px !important;vertical-align: middle">
                                        <b>X</b>
                                    </div>
                                <?php } ?>
                            </div>
                        </td>
                        <td colspan="6" class="text-justify" style="font-size: 10px !important;vertical-align: middle">
                            <?= $row['descripcion_repuesto'] ?>
                        </td>
                        <td colspan="6" class="text-justify" style="font-size: 10px !important;vertical-align: middle">
                            <?= $row['descripcion_falla'] ?>
                        </td>
                        <td colspan="6" class="text-justify" style="font-size: 10px !important;vertical-align: middle">
                            <?= $row['descripcion_trabajo'] ?>
                        </td>
                    </tr>
                    <?php
                    if ($tope == $i) { ?>
                    <script>
                        //document.getElementById('ultima_fecha_actualizacion').innerHTML="<?=$row['fecha_guardado']?>";
                    </script>
                <?php }
                    $i++;
                }
            } else { ?>
                <tr>
                    <td class="text-center" colspan="30">No hay registros guardados</td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
    <style>
        .garden {
            display: grid;
            grid-template-columns: 1fr 1fr;
            grid-template-rows: 1fr;
        }


        .plant {
            display: flex;
            justify-content: center;
        }

        @media print {
            .text-center {
                text-align: center !important;
            }

            td {
                border: 1px solid #000 !important;
            }
        }
    </style>
</div>