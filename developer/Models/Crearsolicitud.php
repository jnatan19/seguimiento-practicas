<?php
require_once('../Config/PDOconn.php');

class Crearsolicitud extends db {

//funcion para cargar las listas de tipos de solicitudes
public function CargarSolicitudes(){
    $sql="SELECT id_item AS cod, item_nombre AS nombre FROM itemsolicitud ORDER BY item_nombre ASC";
    $res =$this->table($sql);
    return $res;
}

  

//funcion para la consulta de lista de solicitudes
public function ListarSolicitud($txtid){
    $sql ="SELECT id_sol,
                  id_itemfk,
                  item_nombre,
                  id_inscripcion_solfk,
                  nombre_estudiante,
                  apellido_estudiante,
                  fecha_solicitud,
                  motivo_solicitud,
                  estado_solicitud AS valor_solicitud,
                    CASE  
                        WHEN estado_solicitud='1' THEN 'CREADA' 
                        WHEN estado_solicitud='2' THEN 'RECIBIDA'    
                        WHEN estado_solicitud='3' THEN 'RECHAZADA'   
                        WHEN estado_solicitud='4' THEN 'ACEPTADA'                                         
                    END AS estado_solicitud      
                    FROM solicitud_interna sol 
                    INNER JOIN itemsolicitud it ON sol.id_itemfk = it.id_item
                    INNER JOIN inscripcion   i  ON sol.id_inscripcion_solfk =  i.id_inscripcion
                    WHERE id_inscripcion_solfk=:id_inscripcion
                    ORDER BY fecha_solicitud ASC"; 
         $params=array(':id_inscripcion'=>$txtid);        
        $respuesta =$this->table($sql, $params);
   
    return $respuesta;
    }
//fin funcion 


//funcion para la c reacion de la solicitud de parte del estudiante
public function Registrarsolicitud($txtsolicitud,$txtid,$txtmotivo){
    $insert="INSERT INTO solicitud_interna(id_itemfk,
                                           id_inscripcion_solfk,
                                           motivo_solicitud,
                                           estado_solicitud,
                                           fecha_solicitud
                                           )VALUES(:tipo,
                                                   :id_inscripcion,
                                                   :motivo,
                                                   :estado,
                                                   :fecha )";
    $params=array(':tipo'=>$txtsolicitud,
                  ':id_inscripcion'=>$txtid,
                  ':motivo'=>$txtmotivo,
                  ':estado'=>'1',
                  ':fecha'=> $this->datetimeNow());        
    $respuesta =$this->query($insert, $params);
    return $respuesta;
}


}
?>
