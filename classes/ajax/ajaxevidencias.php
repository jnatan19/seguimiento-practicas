<?php
include('../conexion/conexion.php');

$input = filter_input_array(INPUT_POST);

$tipo = mysqli_real_escape_string($con, $input["tipo"]);
$tecnica = mysqli_real_escape_string($con, $input["tecnica"]);
$instrumento = mysqli_real_escape_string($con, $input["instrumento"]);
$descripcion = mysqli_real_escape_string($con, $input["descripcion"]);

if($input["action"] === 'edit')
{
 $query=$con->query(" UPDATE evidenciaguia  SET tipo = '".$tipo."', tecnica='".$tecnica."', instrumento='".$instrumento."', descripcion='".$descripcion."'  WHERE id = '".$input["id"]."'");

}
if($input["action"] === 'delete')
{
 $query=$con->query("DELETE FROM criterioguia WHERE id = '".$input["id"]."'");
 }

echo json_encode($input);

?>
