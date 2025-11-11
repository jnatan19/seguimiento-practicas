<?php
require_once('../Config/PDOconn.php');

class HojaVida extends db {

    public function InfoHojavida($SesionEstudiante){
        $select="SELECT id_inscripcion, 
        identificacion,
        nombre_estudiante,
        apellido_estudiante,
        email_estudiante,
        id_programa_inscripcionfk,
        nombre_programa,
        id_convenio_inscripcionfk,
        id_sede_inscripcionfk,
        descripcion_convenio,
        foto_estudiante,
        estado_registro,
        fecha_nacimiento,
        estado_civil,
        barrio_estudiante,
        ciudad_estudiante,
        email_estudiante,
        fecha_inscripcion,
        celular_estudiante,
        direccion_estudiante,
        telefono_estudiante,
        perfil_ocupacional,
        lugar_nacimiento
                          FROM inscripcion i
                          INNER JOIN convenio c ON i.id_convenio_inscripcionfk=c.id_convenio
                          INNER JOIN programa p ON i.id_programa_inscripcionfk=p.id_programa
                          WHERE estado_registro=2 AND id_inscripcion=:id_inscripcion";
                         $parametros= array(':id_inscripcion'=>$SesionEstudiante );          
      $resultado=$this->row($select, $parametros);
      return $resultado;
      }

   //funcion para la carga de las herramientas de progarmas informaticos
      public function CargarHerramienta(){
          $select="SELECT id_herramienta AS cod,
                          nombre_herramienta as nombre 
                          FROM hv_informatica";
         $resultado=$this->table($select);
         return $resultado;
      }

 //funcion validar id del estudiante en la lal hoja de vida
 public function ValidarHojaVida($SesionEstudiante){
     $select="SELECT id_hvinscripcionfk
                     FROM hvestudiante
                     WHERE  id_hvinscripcionfk=:idestudiante";
    $parametros= array(':idestudiante'=>$SesionEstudiante );         
    $resultado=$this->row($select, $parametros);
    return $resultado;
 } 
 
 //funcion para guardar informacion de la hoja de vida 
 function GuardarHojaVida($SesionEstudiante){
     $sql="INSERT INTO hvestudiante(id_hvinscripcionfk,
                                    fecha_registro_hv)
                                    values(:id_isncripcion,
                                           :fecha_registro)";
     $parametros=array(':id_isncripcion'=>$SesionEstudiante,
                       ':fecha_registro'=>$this->datetimeNow());
     $respuesta=$this->query($sql, $parametros);
     return $respuesta;
 }

 //funcion para actualizar info estudiante

 function UpdateInfoEstudiante($identificacion, $nombre, $apellido, $lugar, $fecha, $telefono, $celular, $direccion, $ciudad, $barrio, $estado_civil, $email, $SesionEstudiante){
     $sql="UPDATE inscripcion SET identificacion=:identificacion,
                                   nombre_estudiante=:nombre,
                                   apellido_estudiante=:apellido,
                                   lugar_nacimiento=:lugar_nacimiento,
                                   fecha_nacimiento=:fecha_nacimiento,
                                   telefono_estudiante=:telefono,
                                   celular_estudiante=:celular,
                                   direccion_estudiante=:direccion,
                                   ciudad_estudiante=:ciudad,
                                   barrio_estudiante=:barrio,
                                   estado_civil=:estado_civil,
                                   email_estudiante=:email,
                                   WHERE id_inscripcion=:id_inscripcion";
      $parametros =array(':identificacion'=>$identificacion,
                          ':nombre'=>$nombre,
                          ':apellido'=>$apellido, 
                          ':lugar_nacimiento'=>$lugar,
                          ':fecha_nacimiento'=>$fecha, 
                          ':telefono'=>$telefono,
                          ':celular'=>$celular,
                          ':direccion'=>$direccion,
                          ':ciudad'=>$ciudad, 
                          ':barrio'=>$barrio,
                          ':estado_civil'=>$estado_civil,
                          ':email'=>$email,
                          ':id_isncripcion'=>$SesionEstudiante);
               $respuesta =$this->query($sql, $parametros);
                return $respuesta;
 }

//funcion para guardar la informacion academica
public function GuardarInfoAcademica($hvnivel, $hvinstitucion, $hvtitulo, $hvciudad,$hvanio,$idhoja){
    $sql="INSERT INTO hvacademica(hv_nivel_academico,
                                   hv_institucion,
                                   hv_titulo,
                                   hv_ciudad,
                                   hv_anio,
                                   hv_idhojavidafk)
                    values(:nivel,
                           :instituto,
                           :titulo,
                           :ciudad,
                           :anio,
                           :idhoja)";
$parametros=array(':nivel'=>$hvnivel,
                  ':instituto'=>$hvinstitucion,
                  ':titulo'=>$hvtitulo,
                  ':ciudad'=>$hvciudad,
                  ':anio'=>$hvanio,
                  ':idhoja'=>$idhoja );
$respuesta=$this->query($sql, $parametros);
return $respuesta;
}

//funcion para guardar la informacion academica
public function GuardarInfoIdioma($hvidioma, $hvhabla, $hvlee, $hvescribe, $idhoja){
    $sql="INSERT INTO hvidioma(hv_nombre_idioma,
                               hv_habla,
                               hv_lee,
                               hv_escribe,
                               hv_idhojafk)
                    values(:idioma,
                           :habla,
                           :lee,
                           :escribe,
                           :idhoja)";
$parametros=array(':idioma'=>$hvidioma,
                  ':habla'=>$hvhabla,
                  ':lee'=>$hvlee,
                  ':escribe'=>$hvescribe,
                  ':idhoja'=>$idhoja );
$respuesta=$this->query($sql, $parametros);
return $respuesta;
}

//funcion para guardar la conocimiento herramientas informaticas
public function GuardarInfoHerramienta($hherramienta, $hvaloracion,$idhoja){
    $sql="INSERT INTO hvinformatica(hv_infoherramientafk,
                               hv_infocalifica,
                               hv_idhojafk)
                    values(:hv_herramienta,
                           :hv_infocalifica,
                           :hv_idhojafk)";
$parametros=array(':hv_herramienta'=>$hherramienta,
                  ':hv_infocalifica'=>$hvaloracion,
                  ':hv_idhojafk'=>$idhoja);
$respuesta=$this->query($sql, $parametros);
return $respuesta;
}

//funcion para guardar la inforamacion complementaria
public function GuardarInfoComplementaria($hvcurso, $hvduracion, $hventidad, $hvfecha, $hvhoja){
    $sql="INSERT INTO hvcurso(hv_nombre_curso,
                               hv_duracion_curso,
                               hv_entidad,
                               hv_fecha_terminado,
                               hv_idhojafk)
                    values(:curso,
                           :duracion,
                           :entidad,
                           :fecha,
                           :hv_idhoja)";
$parametros=array(':curso'=>$hvcurso,
                  ':duracion'=>$hvduracion,
                  ':entidad'=>$hventidad,
                  ':fecha'=>$hvfecha,
                  ':hv_idhoja'=>$hvhoja
                );
$respuesta=$this->query($sql, $parametros);
return $respuesta;
}


//funcion para guardar informacion laboral
public function GuardarInfoLaboral($hvempresa, $hvcargo, $hvduracion, $hvfecha, $hvhoja){
    $sql="INSERT INTO hvlaboral(hv_laboral_empresa,
                               hv_laboral_cargo,
                               hv_laboral_duracion,
                               hv_laboral_fecha,
                               hv_idhojafk)
                    values(:empresa,
                           :cargo,
                           :duracion,
                           :fecha,
                           :hv_idhoja)";
$parametros=array(':empresa'=>$hvempresa,
                  ':cargo'=>$hvcargo,
                  ':duracion'=>$hvduracion,
                  ':fecha'=>$hvfecha,
                  ':hv_idhoja'=>$hvhoja
                );
$respuesta=$this->query($sql, $parametros);
return $respuesta;
}


//funcion para guardar informacion de referencias personales
public function GuardarInfoReferencia($hvnombre, $hvempresa, $hvcargo, $hvparentesco, $hvtelefono, $hvidhoja){
    $sql="INSERT INTO hvreferencia(hv_nombre_referencia,
                               hv_empresa_referencia,
                               hv_cargo_referencia,
                               hv_parentesco_referencia,
                               hv_telefono_referencia,
                               hv_idhojafk)
                    values(:nombre,
                           :empresa,
                           :cargo,
                           :parentesco,
                           :telefono,
                           :hv_idhoja)";
$parametros=array(':nombre'=>$hvnombre,
                  ':empresa'=>$hvempresa,
                  ':cargo'=>$hvcargo,
                  ':parentesco'=>$hvparentesco,
                  ':telefono'=>$hvtelefono,
                  ':hv_idhoja'=>$hvidhoja
                );
$respuesta=$this->query($sql, $parametros);
return $respuesta;
}

//funci0n para halle el id de la hoja de vida

public function HallarHoja($SesionEstudiante){
  $sql="SELECT id_hojavida,
               id_hvinscripcionfk       
               FROM hvestudiante
               WHERE id_hvinscripcionfk=:id_estudiante";
        $parametros=array(':id_estudiante'=>$SesionEstudiante);
        $respuesta=$this->row($sql, $parametros);
        return $respuesta;    
}

public function ActualizarDatos($identificacion,$nombre, $apellido, $lugar_nacimiento, $fecha_nacimiento, $ciudad, $direccion, $barrio, $estado, $correo, $telefono, $celular, $SesionEstudiante){
$sql="UPDATE inscripcion SET identificacion=:identificacion,
                            nombre_estudiante=:nombre,
                            apellido_estudiante=:apellido,
                            lugar_nacimiento=:lugar_nacimiento,
                            fecha_nacimiento=:fecha_nacimiento,
                            ciudad_estudiante=:ciudad_estudiante,
                            direccion_estudiante=:direccion_estudiante,
                            barrio_estudiante=:barrio_estudiante,
                            estado_civil=:estado_civil,
                            email_estudiante=:email_estudiante,
                            telefono_estudiante=:telefono_estudiante,
                            celular_estudiante=:celular_estudiante
                            WHERE id_inscripcion=:id_inscripcion";
$parametros=array(':identificacion'=>$identificacion,
                  ':nombre'=>$nombre,
                  ':apellido'=>$apellido,
                  ':lugar_nacimiento'=>$lugar_nacimiento,
                  ':fecha_nacimiento'=>$fecha_nacimiento,
                  ':ciudad_estudiante'=>$ciudad,
                  ':direccion_estudiante'=>$direccion,
                  ':barrio_estudiante'=>$barrio,
                  ':estado_civil'=>$estado,
                  ':email_estudiante'=>$correo,
                  ':telefono_estudiante'=>$telefono,
                  ':celular_estudiante'=>$celular,
                  ':id_inscripcion'=>$SesionEstudiante);
$respuesta=$this->query($sql, $parametros);
return $respuesta;               
}

//funcion para cargar la informacion academica en la hoja de vida del estuidiante
public function CargarInfoAcademica($SesionEstudiante){
$sql="SELECT hvid_academica,
                hv_nivel_academico,
                hv_institucion,
                hv_titulo,
                hv_ciudad,
                hv_anio,
                hv_idhojavidafk,
                id_hojavida,
                id_hvinscripcionfk
                FROM hvacademica ia 
                INNER JOIN hvestudiante hv ON  ia.hv_idhojavidafk=hv.id_hojavida
                WHERE id_hvinscripcionfk=:id_estudiante";
    $parametros=array(':id_estudiante'=>$SesionEstudiante);
    $respuesta=$this->table($sql, $parametros);
    return $respuesta;   
}

//funcion para cargar la informacion del idiomas

public function CargarInfoIdioma($SesionEstudiante){
    $sql="SELECT id_hvidioma,
                hv_nombre_idioma,
                hv_lee,
                hv_habla,
                hv_escribe,
                hv_idhojafk,
                id_hojavida,
                id_hvinscripcionfk
                FROM hvidioma id 
                INNER JOIN hvestudiante hv ON  id.hv_idhojafk=hv.id_hojavida
                    WHERE id_hvinscripcionfk=:id_estudiante";
        $parametros=array(':id_estudiante'=>$SesionEstudiante);
        $respuesta=$this->table($sql, $parametros);
        return $respuesta;    
    
    }

    //funcion para la carga de informacion de herramientas oficamticas
public function CargarinfoHerramienta($SesionEstudiante){
    $sql="SELECT    hv_informatica,
                    hv_infoherramientafk,
                    nombre_herramienta,
                    hv_infocalifica,
                    hv_idhojafk,
                    id_hvinscripcionfk
                    FROM hvinformatica info 
                    INNER JOIN hv_informatica h ON info.hv_infoherramientafk=h.id_herramienta
                    INNER JOIN hvestudiante   e  ON  info.hv_idhojafk=e.id_hojavida
                    WHERE id_hvinscripcionfk=:id_inscripcion";
    $parametros=array(':id_inscripcion'=>$SesionEstudiante);
    $respuesta=$this->table($sql, $parametros);
    return $respuesta;  

}

//funcion para la carga de cursos informacion complemenmtaria
public function CargarInfoComplementaria($SesionEstudiante){
    $sql="SELECT id_hvcurso,
                    hv_nombre_curso,
                    hv_duracion_curso,
                    hv_entidad,
                    hv_fecha_terminado,
                    hv_idhojafk,
                    id_hvinscripcionfk
                    FROM hvcurso c 
                    INNER JOIN hvestudiante e 
                    ON c.hv_idhojafk=e.id_hojavida
                    WHERE id_hvinscripcionfk=:id_inscripcion";
                     $parametros=array(':id_inscripcion'=>$SesionEstudiante);
                     $respuesta=$this->table($sql, $parametros);
                return $respuesta;                   

}

//funcion para la carga de la experiencia laboral en la hoja de vida
public function CargarInfoLaboral($SesionEstudiante){
    $sql="SELECT id_hvlaboral,
                hv_laboral_empresa,
                hv_laboral_cargo,
                hv_laboral_duracion,
                hv_laboral_fecha,
                hv_idhojafk,
                id_hvinscripcionfk
                FROM hvlaboral l 
                INNER JOIN hvestudiante e ON l.hv_idhojafk=e.id_hojavida
                WHERE id_hvinscripcionfk=:id_inscripcion";
    $parametros=array(':id_inscripcion'=>$SesionEstudiante);
    $respuesta=$this->table($sql, $parametros);
    return $respuesta; 

}
//funcion para la carga de referencias personales de la hoja de vida

public function CargarInfoReferencia($SesionEstudiante){
    $sql="SELECT hv_idreferencia,
                hv_nombre_referencia,
                hv_empresa_referencia,
                hv_cargo_referencia,
                hv_parentesco_referencia,
                hv_telefono_referencia,
                hv_idhojafk,
                id_hvinscripcionfk
                FROM hvreferencia r
                INNER JOIN hvestudiante e ON r.hv_idhojafk=e.id_hojavida
                WHERE id_hvinscripcionfk=:id_inscripcion";
    $parametros=array(':id_inscripcion'=>$SesionEstudiante);
    $respuesta=$this->table($sql, $parametros);
    return $respuesta; 
}

//funcion para guardar las observaciones adicionales de la hoja de vida
public function GuardarInfoObservacion($hvobservacion,$hvidhoja){
    $sql="INSERT INTO hvobservacion(hv_observacion,idhojafk)
                    values(:observacion,
                           :idhoja)";
$parametros=array(':observacion'=>$hvobservacion,
                  ':idhoja'=>$hvidhoja
                );
$respuesta=$this->query($sql, $parametros);
return $respuesta;
}

//funcion para cargar observacion
public function CargarObservacion($SesionEstudiante){
    $sql="SELECT hv_obs,
                 hv_observacion,
                 idhojafk,
                 id_hvinscripcionfk
     FROM hvobservacion o 
     INNER JOIN hvestudiante e ON o.idhojafk=e.id_hojavida
     WHERE id_hvinscripcionfk=:id_inscripcion";
     $parametros=array(':id_inscripcion'=>$SesionEstudiante);
     $respuesta=$this->row($sql, $parametros);
return $respuesta;
}
//funcion para actualizar las observaciones

public function UpdateInfoObservacion($hvobservacion,$hvidhoja){
    $sql="UPDATE  hvobservacion SET hv_observacion=:observacion WHERE idhojafk=:idhoja";                
$parametros=array(':observacion'=>$hvobservacion,
                  ':idhoja'=>$hvidhoja
                );
$respuesta=$this->query($sql, $parametros);
return $respuesta;
}

//funcion para eliminar la informacion academica de la hoja de vida del estudiante
public function EliminarInfoAcademica($idacademica){
    $sql="DELETE FROM hvacademica WHERE hvid_academica=:id";                
$parametros=array(':id'=>$idacademica);
$respuesta=$this->query($sql, $parametros);
return $respuesta;
}

//funcion para eliminar informacion de los idiomas

public function EliminarInfoIdioma($ididioma){
    $sql="DELETE FROM hvidioma WHERE id_hvidioma=:id";                
$parametros=array(':id'=>$ididioma);
$respuesta=$this->query($sql, $parametros);
return $respuesta;
}

//funcion para eliminar informacion de manejo de herramientas informaticas
public function EliminarInfoHerramienta($idherramienta){
    $sql="DELETE FROM hvinformatica WHERE hv_informatica=:id";                
    $parametros=array(':id'=>$idherramienta);
    $respuesta=$this->query($sql, $parametros);
    return $respuesta;
}


//funcion para eliminar informacion complementaria de cursos realizados
public function EliminarInfoCurso($idcurso){
    $sql="DELETE FROM hvcurso WHERE id_hvcurso=:id";                
    $parametros=array(':id'=>$idcurso);
    $respuesta=$this->query($sql, $parametros);
    return $respuesta;
}

//funcion para eliminar informacion laboral
public function EliminarInfoLaboral($idlaboral){
    $sql="DELETE FROM hvlaboral WHERE id_hvlaboral=:id";                
    $parametros=array(':id'=>$idlaboral);
    $respuesta=$this->query($sql, $parametros);
    return $respuesta;
}

//funcion para eliminar informacion referencia de la hoja de vida
public function EliminarInfoReferencia($idreferencia){
    $sql="DELETE FROM hvreferencia WHERE hv_idreferencia=:id";                
    $parametros=array(':id'=>$idreferencia);
    $respuesta=$this->query($sql, $parametros);
    return $respuesta;
}



}

?>
