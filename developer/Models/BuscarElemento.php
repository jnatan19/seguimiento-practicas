<?php
session_start();
include '../Config/config.php';
$db = new PDO(connstring, user, pass);
$valor = $_POST['b'];
$usuario = ucwords(strtolower($_SESSION['IN_usuario']));
$query = $db->prepare(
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
    INNER JOIN ambiente am ON v.infra_id_ambientefk=am.id_ambiente 
    INNER JOIN sede se ON v.infra_id_sedefk=se.id_sede 
    INNER JOIN infra_marca ma ON v.infra_id_marcafk=ma.infra_id_marca 
    WHERE 
    infra_codigo LIKE :valor  OR 
    nombre_elemento LIKE :valor OR 
    infra_serie LIKE :valor OR 
    infra_observaciones LIKE :valor OR 
    infra_cfuncional LIKE :valor OR 
    infra_cfisica LIKE :valor OR 
    infra_nombre_marca LIKE :valor OR 
    infra_id_inventario LIKE :valor"
);
$query->bindValue(':valor', '%' . $valor . '%', PDO::PARAM_STR);
$query->execute();
$perfil = $db->prepare(
    "SELECT  
    u.codperfil_fk AS codperfil_fk, 
    u.usuario AS usuario, 
    usupe.nombre_perfil AS nombre_perfil 
    FROM usuario u 
    INNER JOIN usuperfil  usupe  ON u.codperfil_fk = usupe.codigo_perfil 
    WHERE usuario = $usuario AND  nombre_perfil= 'INFRAESTRUCTURA'"
);
$perfil->execute();
?>
<div class="col-md-12">
    <?php if (!$query->rowCount() == 0) { ?>
        <table class="table table-hover table-responsive">
            <thead>
                <tr>
                    <th colspan="5"></th>
                </tr>
            </thead>
            <tbody class="buscar">
                <?php while ($row = $query->fetch()) { ?>
                    <tr>
                        <td style="vertical-align: middle;">
                            <span title="codigo" class="img-thumbnail"><b><?= $row['infra_id_inventario'] ?></b></span>
                        </td>
                        <td style="vertical-align: middle;">
                            <span title="codigo"><strong>Codigo: </strong> <?= $row['infra_codigo'] ?></span><br>
                            <span title="elemento"><strong>Elemento: </strong><?= ucwords(strtolower($row['nombre_elemento'])) ?></span><br>
                            <span title="cantidad:"><strong>Cantidad: </strong> <?= ucwords(strtolower($row['infra_cantidad'])) ?></span><br>
                        </td>
                        <td style="vertical-align: middle;">
                            <span title="recurso"><strong>Tipo de recurso:</strong> <?= $row['infra_tipo_recurso'] ?></span><br>
                            <span title="marca"><strong>Marca:</strong> <?= $row['infra_nombre_marca'] ?></span><br>
                            <span title="serie"><strong>Serial:</strong> <?= $row['infra_serie'] ?></span><br>
                        </td>
                        <td style="vertical-align: middle;">
                            <span title="CFuncional"><strong>Caracteristica Funcional:</strong> <?= ucwords(strtolower($row['infra_cfuncional'])) ?></span><br>
                            <span title="CFisica"><strong>Caracteristica Fisica:</strong> <?= ucwords(strtolower($row['infra_cfisica'])) ?></span><br>
                            <span title="ambiente"><strong>Ambiente:</strong> <?= ucwords(strtolower($row['nombre_ambiente'])) ?></span><br>
                        </td>
                        <td style="vertical-align: middle;">
                            <span title="Sede"><strong>Sede:</strong> <?= ucwords(strtolower($row['nombre_sede'])) ?></span><br>
                            <span title="fecha_compra"><strong>Fecha de compra:</strong> <?= ucwords(strtolower($row['infra_fecha_compra'])) ?></span><br>
                            <span title="fecha_entrada"><strong>Fecha de registro:</strong><!-- en el inventario--> <?= ucwords(strtolower($row['infra_fecha_entrada'])) ?></span><br>
                        </td>
                        <td style="vertical-align: middle; text-align: center" class="hidden-print">
                            <div class="grilla-cuatro">
                            <div><a style="margin: 2px;" href="#" class="btn btn-sm btn-warning fa fa-pencil-square-o" data-toggle="tooltip" title="Editar" onclick="EditarElemento(<?= $row['infra_id_inventario'] . ',\'' . $row['infra_codigo'] . '\',\'' . $row['infra_cantidad'] . '\',\'' . $row['infra_elemento_inventario'] . '\',\'' . $row['id_tipofk'] . '\',\'' . $row['infra_id_ambientefk'] . '\',\'' . $row['infra_id_sedefk'] . '\',\'' . $row['infra_tipo_recurso'] . '\',\'' . $row['infra_fecha_compra'] . '\',\'' . $row['infra_id_marcafk'] . '\',\'' . $row['infra_serie'] . '\',\'' . $row['infra_cfuncional'] . '\',\'' . $row['infra_cfisica'] . '\',\'' . $row['infra_observaciones'] . '\',\''.$row['infra_garantia'] . '\',\'' .$row['infra_modelo'] . '\',\'' . $row['infra_capacidad'] . '\',\'' . $row['infra_frecuencia_manto'] . '\',\'' . $row['infra_fecha_instacion'] . '\',\'' . $row['infra_responsable'] . '\',\'' . $row['infra_cargo_responsable'] . '\',\'' . $row['especificaciones_activo'] . '\'' ?>);"></a></div>
                                <?php if (!$perfil->rowCount() == 0) { ?>
                                    <div><a style="margin: 2px;" href="#" class="btn btn-sm btn-danger fa fa-trash-o" data-toggle="tooltip" title="Eliminar" onclick="EliminarElemento(<?= $row['infra_id_inventario'] . ',' . '\'' . $row['infra_codigo'] . '\',\'' . $row['infra_serie'] . '\',\'' . $row['nombre_elemento'] . '\'' ?>);"></a></div>
                                    <div><a style="margin: 2px;" href="#" class="btn btn-sm btn-success fa fa-file-text" data-toggle="tooltip" title="Registrar mantenimiento" onclick="registrar_mantenimiento(<?= $row['infra_id_inventario'] . ',\'' . $row['infra_codigo'] . '\'' ?>);"></a></div>
                                    <div><a style="margin: 2px;" href="#" class="btn btn-sm btn-info fa fa-truck" data-toggle="tooltip" title="Transladar" onclick="hacerTranslado(<?= $row['infra_id_inventario'] . ',\'' . $row['infra_codigo'] . '\'' ?>);"></a></div>
                                <?php } ?>
                            </div>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    <?php } else { ?>
        <div style="top:150px" class="col-md-12 text-center">¡Sin Registros!</div>
    <?php } ?>
</div>