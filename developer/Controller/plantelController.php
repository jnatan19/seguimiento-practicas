<?php
session_start();
date_default_timezone_set("America/Bogota");
header('content-type: application/json; charset=utf-8');
require('../Models/Plantel.php');
$p = new Plantel ();
if(isset($_GET['case'])){ $case = $_GET['case']; }


//variables para registrar la info del plantel
if(isset($_POST['nit_plantel'])){           $nit_plantel            =   $_POST['nit_plantel'];}
if(isset($_POST['nombre_plantel'])){        $nombre_plantel         =   $_POST['nombre_plantel'];}
if(isset($_POST['direccion_plantel'])){     $direccion_plantel      =   $_POST['direccion_plantel'];}
if(isset($_POST['ciudad_plantel'])){        $ciudad_plantel         =   $_POST['ciudad_plantel'];}
if(isset($_POST['telefono_plantel1'])){     $telefono_plantel1      =   $_POST['telefono_plantel1'];}
if(isset($_POST['telefono_plantel2'])){     $telefono_plantel2      =   $_POST['telefono_plantel2'];}
if(isset($_POST['correo_plantel'])){        $correo_plantel         =   $_POST['correo_plantel'];}
if(isset($_POST['rector_plantel'])){        $rector_plantel         =   $_POST['rector_plantel'];}
if(isset($_POST['coordinador_plantel'])){   $coordinador_plantel    =   $_POST['coordinador_plantel'];}
if(isset($_POST['secretario_plantel'])){    $secretario_plantel     =   $_POST['secretario_plantel'];}
if(isset($_POST['id_plantel'])){            $id_plantel             =   $_POST['id_plantel'];}
if(isset($_POST['nombre_corto'])){          $nombre_corto           =   $_POST['nombre_corto'];}
if(isset($_POST['cantidad_minima'])){       $cantidad_minima        =  $_POST['cantidad_minima'];}

//variables de inserccion de parametros de evaluacion 
if(isset($_POST['plantel_nota_maxima'])){   $plantel_nota_maxima    =   $_POST['plantel_nota_maxima'];}
if(isset($_POST['plantel_nota_aprobada'])){ $plantel_nota_aprobada  =   $_POST['plantel_nota_aprobada'];}
if(isset($_POST['porcentaje_aprobado'])){   $porcentaje_aprobado    =   $_POST['porcentaje_aprobado'];}

if(isset($_POST['Desempeno'])){            $Desempeno               =  trim($_POST['Desempeno']);}
if(isset($_POST['Conocimiento'])){         $Conocimiento            =  trim($_POST['Conocimiento']);}
if(isset($_POST['Producto'])){             $Producto                 =  trim($_POST['Producto']);}

if(isset($_POST['Dnota'])){                 $Notadesequi            =   $_POST['Dnota'];}
if(isset($_POST['Pdes'])){                  $Pdes                   =   $_POST['Pdes'];}
if(isset($_POST['Pdese'])){                 $Pordesequi             =   $_POST['Pdese'];}

if(isset($_POST['Ppro'])){                  $Ppro                   =  $_POST['Ppro'];}
if(isset($_POST['Pproe'])){                 $Porproequi             =  $_POST['Pproe'];}
if(isset($_POST['Pnota'])){                 $Notaproequi            =  $_POST['Pnota'];}

if(isset($_POST['Pcon'])){                  $Pcon                   =  $_POST['Pcon'];}
if(isset($_POST['Pcone'])){                 $Porconequi             =  $_POST['Pcone'];}
if(isset($_POST['Cnota'])){                 $Notaconequi            =  $_POST['Cnota'];}



switch($case){

//case para actualizar la info de los planteles
  case 'ListarPlantel':
  $listar=$p->ListarPlantel();
  $response=json_encode($listar);
  break;


  case'RegistrarPlantel':

   $Plantel =$p->ValidarNit($nit_plantel);
   $id = $Plantel['id_plantel'];
       
       if($id_plantel == $id){
        
      
         $query = $p->RegistrarPlantel($nit_plantel, $nombre_plantel, $nombre_corto, $direccion_plantel,$ciudad_plantel,$telefono_plantel1,$telefono_plantel2,$correo_plantel, $rector_plantel, $coordinador_plantel, $secretario_plantel);
           
            if($query){

            $response = json_encode(array("success" => true ,"Información registrada satisfactoriamente"));
            
            }else{
            
            $response = json_encode(array("success" =>false, "mensaje" => "No se ha podido actualizar la información."));
            }
       
       }else{
     
            $query = $p->ActualizarPlantel($id_plantel,$nit_plantel,$nombre_plantel, $nombre_corto, $direccion_plantel,$ciudad_plantel,$telefono_plantel1,$telefono_plantel2,$correo_plantel,$rector_plantel,$coordinador_plantel,$secretario_plantel);
              
               if($query){
              
                $response = json_encode(array("success" => true, "Información actualizada satisfactoriamente"));
              
                }else{
              
                $response = json_encode(array("success" =>false, "mensaje" => "No se ha podido actualizar la información."));
              
             }

       }

  break;
// fin case 

case "BuscarPorcentaje":
$buscapor=$p->BuscarPorcentaje();
$response=json_encode($buscapor);
break;


case "ContarRegistros":
$contar=$p->ContarRegistros();
$response=json_encode($contar);
break;


case'RegistrarParametros':

    $query = $p->RegistrarParametros($id_plantel,
                                        $plantel_nota_maxima,
                                        $plantel_nota_aprobada,
                                        $porcentaje_aprobado,
                                        $cantidad_minima,
                                        $Desempeno,
                                        $Pdes,
                                        $Conocimiento,
                                        $Pcon,
                                        $Producto,
                                        $Ppro,
                                        $Pordesequi,
                                        $Notadesequi,
                                        $Porconequi,
                                        $Notaconequi,
                                        $Porproequi,
                                        $Notaproequi);

          
   if($query){

        $response = json_encode(array("success" => true ,"Información registrada satisfactoriamente"));
            
       }else{
            
       $response = json_encode(array("success" =>false, "mensaje" => "No se ha podido actualizar la información."));
     }  



break;            

case 'ListarConceptos':
$concepto=$p->ListarConceptos();

       $lista = array();
        foreach($concepto as $data){
            array_push($lista,
                  array('id_par'=>$data['id_par'],
                         'concepto'=>$data['concepto'],
                         'porcentaje'=>$data['porcentaje'],
                         'nota_equivalente'=>$data['nota_equivalente']));
            }

           if(count($lista) != 0){
              $response = json_encode(array("success"=>true, 'lista'=>$lista));
          
            }else{
               $response = json_encode(array("success"=>false, 'mensaje'=>"No se encontraron estudiantes registrados"));
            }

       break;

}
echo $response;
?>

  