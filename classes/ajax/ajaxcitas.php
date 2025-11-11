<?php
include('../conexion/conexion.php');

$input = filter_input_array(INPUT_POST);

$bibliografia = mysqli_real_escape_string($con, $input["bibliografia"]);

if($input["action"] === 'edit')
{
 $query=$con->query(" UPDATE bibliografia  SET bibliografia = '".$bibliografia."'  WHERE id = '".$input["id"]."'");

}
if($input["action"] === 'delete')
{
 $query=$con->query("DELETE FROM bibliografia WHERE id = '".$input["id"]."'");
 }

echo json_encode($input);

?>
