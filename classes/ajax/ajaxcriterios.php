<?php
include('../conexion/conexion.php');

$input = filter_input_array(INPUT_POST);

$criterio = mysqli_real_escape_string($con, $input["criterio"]);

if($input["action"] === 'edit')
{
 $query=$con->query(" UPDATE criterioguia  SET criterio = '".$criterio."'  WHERE id = '".$input["id"]."'");

}
if($input["action"] === 'delete')
{
 $query=$con->query("DELETE FROM criterioguia WHERE id = '".$input["id"]."'");
 }

echo json_encode($input);

?>
