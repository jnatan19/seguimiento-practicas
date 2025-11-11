<?php
  session_start();
  date_default_timezone_set("America/Bogota");
  header('content-type: application/json; charset=utf-8');
  require('../Models/Paginacion.php');
  


 $pag = new Paginacion();

 if(isset($_GET['case'])){        $case = $_GET['case']; }

switch($case){

    case 'paginacionIncritos':
       $paginacion=5;   
       $inscritos = $pag->paginacionIncritos();   
       $filas=count($inscritos);
       $paginas= $filas/$paginacion;
       $paginas=ceil($paginas);
       
    if($inscritos){
         $json = json_encode(array("success"=>true,"paginacion"=>$paginacion,"filas"=>$filas,"paginas"=>$paginas));
    }else{
        $json = json_encode(array("success"=>false,"paginacion"=>$paginacion,"filas"=>$filas,"paginas"=>$paginas));
    }
    break;
}
echo $json;
?>
