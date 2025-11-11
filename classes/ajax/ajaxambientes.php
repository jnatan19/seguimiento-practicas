<?php
	include('../conexion/conexion.php');

$input = filter_input_array(INPUT_POST);

$ambiente = mysqli_real_escape_string($con, $input["des_ambiente"]);


if($input["action"] === 'edit')
{
 $query=$con->query(" UPDATE ambientes  SET des_ambiente = '".$ambiente."' WHERE id = '".$input["id"]."'");

}
if($input["action"] === 'delete')
{
 $query=$con->query("DELETE FROM ambientes WHERE id = '".$input["id"]."'");
 }

echo json_encode($input);

?>
