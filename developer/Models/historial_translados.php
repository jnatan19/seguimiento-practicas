<?php
include '../Config/config.php';
$db = new PDO(connstring, user, pass);
$identificador_activo = $_POST['identificador_activo'];
$query = $db->prepare(
    "SELECT 
    id, 
    id_elementofk, 
    codigo_actual_elemento, 
    tipo_salida, 
    fecha_salida, 
    fecha_entrada, 
    hora_salida, 
    hora_entrada, 
    solicitante, 
    area_solicitante, 
    motivo, 
    descripcion_activo, 
    observaciones, 
    fecha_expedicion, 
    hora_expedicion 
    FROM translado_activo 
    WHERE id_elementofk = :valor"
);
$query->bindValue(':valor', $identificador_activo, PDO::PARAM_STR);
$query->execute();
?>
<button class="btn btn-danger hidden-print" title="Volver" onclick="volver_vista_translado();">Volver</button>
<div class="hidden-print" style="height: 40px;"></div>
<table class="table table-responsive table-striped table-condensed table-hover">
    <tbody>
        <?php if (!$query->rowCount() == 0) {
            while ($row = $query->fetch()) { ?>
                <tr>
                    <td>
                        <span><b>Identificador único: </b><span><?= $row['id_elementofk'] ?></span></span><br>
                        <span><b>Tipo de salida: </b><span><?= $row['tipo_salida'] ?></span></span><br>
                        <span><b>Fecha de salida: </b><span><?= $row['fecha_salida'] ?></span></span><br>
                        <span><b>Hora de salida: </b><span><?= $row['hora_salida'] ?></span></span><br>
                        <span><b>Fecha de entrada: </b><span><?= $row['fecha_entrada'] ?></span></span><br>
                        <span><b>Hora de entrada: </b><span><?= $row['hora_entrada'] ?></span></span><br>
                    </td>
                    <td>
                        <span><b>Codigo inventario actual: </b><span><?= $row['codigo_actual_elemento'] ?></span></span><br>
                        <span><b>Fecha expedición: </b><span><?= $row['tipo_salida'] ?></span></span><br>
                        <span><b>Hora expedición: </b><span><?= $row['fecha_salida'] ?></span></span><br>
                        <span><b>Responsable (Solicitante): </b><span><?= $row['solicitante'] ?></span></span><br>
                        <span><b>Area del solicitante: </b><span><?= $row['area_solicitante'] ?></span></span><br>
                        <span><b>Motivo: </b><span><?= $row['motivo'] ?></span></span>
                    </td>
                </tr>
                <tr>
                    <td colspan="100%">
                        <span><b>Descripción del activo: </b><span><?= $row['descripcion_activo'] ?></span></span><br>
                        <span><b>Observaciones: </b><span><?= $row['observaciones'] ?></span></span>
                    </td>
                </tr>
            <?php }
        } else { ?>
            <tr>
                <td colspan="100%" class="text-center">No hay registros guardados</td>
            </tr>
        <?php } ?>
    </tbody>
</table>