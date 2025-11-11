<?php
require_once('../Config/PDOconn.php');

class Plantel extends db{
 
  public function RegistrarPlantel($nit_plantel,
                                    $nombre_plantel,
                                    $nombre_corto,
                                    $direccion_plantel,
                                    $ciudad_plantel,
                                    $telefono_plantel1,
                                    $telefono_plantel2,
                                    $correo_plantel,
                                    $rector_plantel,
                                    $coordinador_plantel,
                                    $secretario_plantel){
        
          $insert = "INSERT INTO plantel (nit_plantel,
                                          nombre_plantel,
                                          nombre_corto,
                                          direccion_plantel,
                                          ciudad_plantel,
                                          telefono_plantel1,
                                          telefono_plantel2,
                                          correo_plantel,
                                          rector_plantel,
                                          coordinador_plantel,
                                          secretario_plantel)
                    VALUES (:nit_plantel,
                            :nombre_plantel,
                            :nombre_corto,
                            :direccion_plantel,
                            :ciudad_plantel,
                            :telefono_plantel1,
                            :telefono_plantel2,
                            :correo_plantel,
                            :rector_plantel,
                            :coordinador_plantel,
                            :secretario_plantel)";

      $parametros = array( ':nit_plantel'=> $nit_plantel,
                           ':nombre_plantel' =>$nombre_plantel,
                           ':nombre_corto' =>$nombre_corto,
                           ':direccion_plantel'=> $direccion_plantel,
                           ':ciudad_plantel' => $ciudad_plantel,
                           ':telefono_plantel1' => $telefono_plantel1,
                           ':telefono_plantel2'=> $telefono_plantel2,
                           ':correo_plantel'=> $correo_plantel,
                           ':rector_plantel'=> $rector_plantel,
                           ':coordinador_plantel'=> $coordinador_plantel,
                           ':secretario_plantel'=> $secretario_plantel);

     $resultado = $this->query($insert, $parametros);
     return $resultado;

  }
 //fin funcion

//funcion para listar informacion del plantel
   public function ListarPlantel(){
        $select = "SELECT id_plantel,
                          nit_plantel,  
                          nombre_plantel,
                          nombre_corto,
                          direccion_plantel,
                          ciudad_plantel,
                          telefono_plantel1,
                          telefono_plantel2,
                          correo_plantel,
                          rector_plantel,
                          coordinador_plantel,
                          secretario_plantel,
                          plantel_nota_aprobada,
                          plantel_nota_maxima,
                          porcentaje_aprobado,
                          concepto_des,
                          porcentaje_des, 
                          concepto_con,
                          porcentaje_con,
                          concepto_pro,
                          porcentaje_pro,
                          pordesequi,
                          notadesequi,
                          porconequi,
                          notaconequi,
                          porproequi,
                          notaproequi

                          FROM plantel";
        $resultado = $this->row($select);
        return $resultado;
    }




//Funcion para validar el NIT del plantel

public function ValidarNit($id_plantel){
$select = "SELECT id_plantel FROM  plantel WHERE id_plantel = :id_plantel ";
$params = array(':id_plantel' => $id_plantel);
$resultado = $this->row($select, $params);
return $resultado;
}


//funcion para validar el concepto
public function ValidarConcepto($concepto)
{
 $select = "SELECT concepto, porcentaje, pordisponible FROM  par_nota WHERE concepto = :concepto";
 $params = array(':concepto' => $concepto);
 $resultado = $this->row($select, $params);
return $resultado;   
}



//funcion para contar los registos


//funcion buscar porcwntajes
public function ContarRegistros(){
    $select ="SELECT count(*) AS total FROM  par_nota";
    $resultado = $this->row($select);
    return $resultado;  
}


//funcion buscar porcwntajes
public function BuscarPorcentaje(){
    $select ="SELECT 100 - SUM(porcentaje) AS suma_por FROM  par_nota";
    $resultado = $this->row($select);
    return $resultado;  
}


// funcion actualizar informacion del plantel 
  public function  ActualizarPlantel($id_plantel,
                                     $nit_plantel,
                                     $nombre_plantel,
                                     $nombre_corto,
                                     $direccion_plantel,
                                     $ciudad_plantel,
                                     $telefono_plantel1,
                                     $telefono_plantel2,
                                     $correo_plantel,
                                     $rector_plantel,
                                     $coordinador_plantel,
                                     $secretario_plantel){

            $update = "UPDATE plantel SET nit_plantel           =:nit_plantel,
                                          nombre_plantel        =:nombre_plantel,
                                          nombre_corto          =:nombre_corto,
                                          direccion_plantel     =:direccion_plantel,
                                          ciudad_plantel        =:ciudad_plantel,
                                          telefono_plantel1     =:telefono_plantel1,
                                          telefono_plantel2     =:telefono_plantel2,
                                          correo_plantel        =:correo_plantel,
                                          rector_plantel        =:rector_plantel,
                                          coordinador_plantel   =:coordinador_plantel,
                                          secretario_plantel    =:secretario_plantel
                                         WHERE id_plantel       = :id_plantel";
                                
                             $params = array(':id_plantel'              =>$id_plantel,
                                             ':nit_plantel'             =>$nit_plantel,
                                             ':nombre_plantel'          =>$nombre_plantel,
                                             ':nombre_corto'            =>$nombre_corto,
                                             ':direccion_plantel'       =>$direccion_plantel,
                                             ':ciudad_plantel'          =>$ciudad_plantel,
                                             ':telefono_plantel1'       =>$telefono_plantel1,
                                             ':telefono_plantel2'       =>$telefono_plantel2,
                                             ':correo_plantel'          =>$correo_plantel,
                                             ':rector_plantel'          =>$rector_plantel,
                                             ':coordinador_plantel'     =>$coordinador_plantel,
                                             ':secretario_plantel'      =>$secretario_plantel);

                    $resultado = $this->query($update, $params);
                    return $resultado;
     }
//fin función 

         




//funcion para guardar los conceptos de evaluacion
public function RegistrarParametros($id_plantel,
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
                                    $Notaproequi)
                                   {
        
            $update = "UPDATE plantel SET plantel_nota_maxima     =:plantel_nota_maxima,
                                          plantel_nota_aprobada   =:plantel_nota_aprobada,
                                          porcentaje_aprobado     =:porcentaje_aprobado,
                                          concepto_des            =:concepto_des,
                                          porcentaje_des          =:porcentaje_des,
                                          concepto_con            =:concepto_con,
                                          porcentaje_con          =:porcentaje_con,
                                          concepto_pro            =:concepto_pro,
                                          porcentaje_pro          =:porcentaje_pro,
                                          pordesequi              =:pordesequi,
                                          notadesequi             =:notadesequi,
                                          porconequi              =:porconequi,
                                          notaconequi             =:notaconequi,
                                          porproequi              =:porproequi,
                                          notaproequi             =:notaproequi,
                                          cantidad_minima         =:cantidad_minima
                                         
                                          WHERE id_plantel         =:id_plantel";
                                
                             $params = array(':id_plantel'            =>$id_plantel,
                                             ':plantel_nota_maxima'   =>$plantel_nota_maxima,
                                             ':plantel_nota_aprobada' =>$plantel_nota_aprobada,
                                             ':porcentaje_aprobado'   =>$porcentaje_aprobado,
                                             ':concepto_des'          =>$Desempeno,
                                             ':porcentaje_des'        =>$Pdes,
                                             ':concepto_con'          =>$Conocimiento,
                                             ':porcentaje_con'        =>$Pcon,
                                             ':concepto_pro'          =>$Producto,
                                             ':porcentaje_pro'        =>$Ppro,
                                             ':pordesequi'            =>$Pordesequi,  
                                             ':notadesequi'           =>$Notadesequi, 
                                             ':porconequi'            =>$Porconequi,
                                             ':notaconequi'           =>$Notaconequi,
                                             ':porproequi'            =>$Porproequi,
                                             ':notaproequi'           =>$Notaproequi,
                                             ':cantidad_minima'       =>$cantidad_minima
                                            );

                    $resultado = $this->query($update, $params);
                    return $resultado;

  }


//funcion para listar los conceptos

public function  ListarConceptos(){
   $select="SELECT id_par,
                   concepto, 
                   porcentaje,
                   pordisponible,
                   id_plantel,
                   nombre_plantel,
                   (plantel_nota_maxima*porcentaje)/100 as nota_equivalente,

            FROM par_nota par 
            INNER JOIN plantel p ON par.id_plantelfk=p.id_plantel ORDER BY id_par ASC";
            $resultado = $this->table($select);
           return $resultado;
}

}

?>