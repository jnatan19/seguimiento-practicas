<?php
$fechaEntera = time();
   $anio = date("y", $fechaEntera);
   $mes = date("m", $fechaEntera);
   $periodo = $anio.'-'.$mes;
   echo $periodo;
?>