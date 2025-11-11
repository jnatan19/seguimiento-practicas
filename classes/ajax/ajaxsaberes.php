<?php
	include('../conexion/conexion.php');

$input = filter_input_array(INPUT_POST);

$saber = mysqli_real_escape_string($con, $input["des_saber"]);
$actividad = mysqli_real_escape_string($con, $input["des_actividad"]);

if($input["action"] === 'edit')
{
 $query=$con->query(" UPDATE actividadguia  SET des_saber = '".$saber."',  des_actividad = '".$actividad."'  WHERE id = '".$input["id"]."'");

}
if($input["action"] === 'delete')
{
 $query=$con->query("DELETE FROM actividadguia WHERE id = '".$input["id"]."'");
 }

echo json_encode($input);

?>
