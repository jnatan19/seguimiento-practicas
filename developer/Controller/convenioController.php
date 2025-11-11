<?php
session_start();
date_default_timezone_set("America/Bogota");
header('content-type: application/json; charset=utf-8');
require('../Models/Convenios.php');
 $convenios = new Convenios(); 
 
 if(isset($_GET['case'])){ $case = $_GET['case']; }

 //variables editar convenios
 if(isset($_POST['codUsuario'])){ $codigo = $_POST['codUsuario'];  }
 if(isset($_POST['estado'])){     $estado = $_POST['estado'];}

//fin variables 

//variables para actualizar convenios
    if(isset($_POST['id_convenio'])){              $Eid                        =$_POST['id_convenio'];}
    if(isset($_POST['Ecodigo'])){                  $Ecodigo                    =strtoupper($_POST['Ecodigo']);}
    if(isset($_POST['Esede'])){                    $Esede                      =strtoupper($_POST['Esede']);}
    if(isset($_POST['Eprograma'])){                $Eprograma                  =strtoupper($_POST['Eprograma']);}
    if(isset($_POST['Eidprograma'])){              $Eidprograma                =$_POST['Eidprograma'];}
    if(isset($_POST['Edescripcion'])){             $Edescripcion               =strtoupper($_POST['Edescripcion']);}  
    if(isset($_POST['Evalordescuentoconvenio'])){  $Evalordescuentoconvenio    =$_POST['Evalordescuentoconvenio'];}
    if(isset($_POST['Eporcentajedescuento'])){     $Eporcentajedescuento       =$_POST['Eporcentajedescuento'];}
    if(isset($_POST['Evalorpensionconvenio'])){    $Evalorpensionconvenio      =$_POST['Evalorpensionconvenio'];}
    

    
    if(isset($_POST['Eestado'])){                 $Eestado                    =$_POST['Eestado'];} 
  //fin variables 
 

  //variables para registrar convenios
    if(isset($_POST['Rcodigo'])){                 $Rcodigo                =strtoupper($_POST['Rcodigo']);}
    if(isset($_POST['Rdescripcion'])){            $Rdescripcion           =strtoupper($_POST['Rdescripcion']);}  
    if(isset($_POST['Rvalordescuento'])){         $Rvalordescuento        =$_POST['Rvalordescuento'];}
    if(isset($_POST['Rpordescuento'])){           $Rpordescuento          =$_POST['Rpordescuento'];}
    if(isset($_POST['Rvalorpensiondescuento'])){  $Rvalorpensiondescuento =$_POST['Rvalorpensiondescuento'];}
    if(isset($_POST['Rsede'])){                   $Rsede                  =$_POST['Rsede'];}
    if(isset($_POST['Rprograma'])){               $Rprograma              =$_POST['Rprograma'];}
    if(isset($_POST['Restado'])){                 $Restado                =$_POST['Restado'];}   
     
  //fin variables para registrar la información de los mmetodos
  
    $createtable = array( 'data'=>array());
 switch($case){
//case para listar los programas
   case'ListarConvenios':
       $table = $convenios->ListarConvenios();
       $j=1;
       foreach($table as $datarow => $info){
         if($info['estado_convenio']=='on'){
              $estado = '<span class="label label-success boton" title="¿Deshabilitar?" onclick="confirmar('.$info["id_convenio"].',\'off\')">Habilitado</span>';
            }else if($info['estado_convenio']=='off'){
                $estado = '<span class="label label-danger boton" title="¿Habilitar?" onclick="confirmar('.$info["id_convenio"].', \'on\')">Deshabilitado</span>';
            }else{
                $estado = '<span class="label label-danger boton" title="¿Reparar?" onclick="confirmar('.$info["id_convenio"].', \'on\')">Error</span>';
            }
            // modal editar metodo ////
            $edit = '<div class="label label-warning boton" onclick="ModalEditarConvenios('.$info['id_convenio'].',\''.$info['codigo_convenio'].'\',\''.$info['descripcion_convenio'].'\',\''.$info['des_convenio'].'\')">Editar</div>';

        $opcion = $edit;
        array_push($createtable['data'], array($j,  
                                          $info['codigo_convenio'],
                                          $info['descripcion_convenio'],
                                          $info['des_convenio'],
                                          $info['fecha_creado'],
                                          $estado,
                                          $opcion));
       $j++;
       }
       $response = json_encode($createtable);
    break;
//case para listar los convenios

// case para editar el estado de convenios
  case'EditarEstadoConvenios':
        $query = $convenios->EditarEstadoConvenios($codigo, $estado);
        if($query){
        
            $response = json_encode(array("success"=>true));
        
        }else{
        
            $response = json_encode(array("success" => false,"mensaje" => "No se ha podido actualizar la información. Por favor intentelo de nuevo"));
        }
  break;
//fin case para editar el estado convenios


//case para actualizar la info de convenios
  case'ActualizarConvenios':
   $query=$convenios->ActualizarConvenios($Eid, $Edescripcion, $Eporcentajedescuento, $Evalordescuentoconvenio, $Evalorpensionconvenio,  $Eestado);
     if($query){
        $response = json_encode(array("success"=>true));
     }else {
        $response = json_encode(array("success"=>false, "mensaje" =>"No se ha podido actualizar la información.Intentelo de nuevo."));
     }
  break;
//fin 

//case traer informacion de los programas

case 'Infoprograma':

  $info=$convenios->Infoprograma($Rprograma);
  $valorPrograma=$info['valor_programa'];
  $valorPension=$info['valor_pension'];
  $valorSeguro=$info['valor_seguro'];
  if ($info !=''){
               $response = json_encode(array("success"=>true,"valor_programa"=>$valorPrograma,
                                                             "valor_pension"=>$valorPension,
                                                             "valor_seguro"=>$valorSeguro));
          }else{
          $response = json_encode(array("success"=>false,"mensaje"=>""));
   }
  break;

//Case para cargar los programas por sedes 
case'Buscarprogramas':
$info=$convenios->Buscarprogramas($Eidprograma);
$valor_programa=$info['valor_programa'];
$valor_seguro=$info['valor_seguro'];
$valor_pension=$info['valor_pension'];
if ($info!=''){
  $response = json_encode(array("success"=>true,"valor_programa"=>$valor_programa,
                                                 "valor_pension"=>$valor_pension,
                                                 "valor_seguro"=>$valor_seguro));
}else{
  $response = json_encode(array("success"=>false));
}

break;  


//case para registrar convenios
  case'RegistrarConvenios':
        $codigo=trim($Rcodigo);
        $validar=$convenios->ValidarConvenio($codigo);

        if($validar ==''){
        $query=$convenios->RegistrarConvenios($Rcodigo, $Rdescripcion, $Rsede, $Rprograma, $Rpordescuento, $Rvalordescuento, $Rvalorpensiondescuento, $Restado);
             if($query){
                $response = json_encode(array("success"=>true));
              }else{
                $response = json_encode(array("success"=>false, "mensaje" => "No se pudo registrar la información. Intentelo de nuevo"));
              }
              }else{
              $response = json_encode(array("success"=>false, "mensaje" => "Código del convenio"." ".$codigo." "."se encuentra registrado en nuestra base de datos, verifique por favor"));
            }
 break;

}
 echo $response;
?>