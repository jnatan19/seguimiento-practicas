
<?php
include '../conexion/conexion.php';
// connect to database
$search = strip_tags(trim($_GET['q'])); 
// Do Prepared Query
$query = mysqli_query($con, "SELECT idinscripcion, apellidos, nombres, foto  FROM inscripcion WHERE apellidos LIKE '%$search%' ORDER BY apellidos LIMIT 40");
// Do a quick fetchall on the results
$list = array();
while ($list=mysqli_fetch_array($query)){
	$data[] = array('id' => $list['idinscripcion'], 'text' => ucwords(strtolower($list['apellidos'].$list['nombres'])) );
}
// return the result in json
echo json_encode($data);
?>