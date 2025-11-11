<?php
include '../Config/config.php';
include '../../class/fpdf/fpdf.php';
function InfoReporte($archivo){
$db = new PDO(connstring, user, pass);
$query=$db->prepare("SELECT id_reporte,
                    codigo_reporte,
                    nombre_reporte,
                    nombre_archivo,
                    id_version_reportefk,
                    nombre_version_reporte,
                    fecha_version_reporte,
                    id_plantelfk,
                    nombre_plantel
                    FROM reporte r
                    INNER JOIN version_reporte vr ON r.id_version_reportefk=vr.id_version_reporte
                    INNER JOIN plantel  p ON r.id_plantelfk=p.id_plantel
                    WHERE nombre_archivo =:nombre_archivo");
                    $query->bindValue(':nombre_archivo', $archivo, PDO::PARAM_STR);
 $query->execute();
 $sql = $query->fetch();
 return $sql;
}
?>