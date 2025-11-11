<?php
	session_start();
	if(isset($_SESSION["Siigacenter"])){
		
	}else{
		header("Location: ./login");
	}
?>
