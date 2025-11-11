<?php
require_once('../Config/PDOconn.php');
$db = new PDO(connstring, user, pass);
$valor = strtoupper($_POST['b']);

function resaltar($string, $frase, $taga = '<span style="background-color:#ffcc00">', $tagb = '</span>')
{
    return ($string !== '' && $frase !== '')
        ? preg_replace('/(' . preg_quote($frase, '/') . ')/i' . ('true' ? 'u' : ''), $taga . '\\1' . $tagb, $string)
        : $string;
}

///consulta de estudiantes inscripiciones ////
$query = $db->prepare("SELECT id_inscripcion, 
                              identificacion,
                              tipo_identificacionfk,
                              nombre_identidad,
                              nombre_estudiante,
                              nombre_dos_estudiante,
                              apellido_estudiante,
                              apellido_dos_estudiante,
                              telefono_estudiante,
                              email_estudiante,
                              celular_estudiante,
                              fecha_nacimiento,
                              barrio_estudiante,
                              direccion_estudiante,
                              ciudad_estudiantefk,
                              nombre_ciudad,
                              sede_colegio,
                              id_colegiofk,
                              nombre_colegio,
                              nivel_academico,
                              estado_civil,
                              discapacidad,
                              tipo_sangre,
                              id_epsfk,
                              nombre_eps,
                              nombre_acudiente,
                              celular_acudiente,
                              parentesco,
                              programa_matriculado,
                              id_sede_inscripcionfk,
                              nombre_sede,
                              id_periodo_inscripcionfk,
                              periodo,
                              id_programa_inscripcionfk,
                              id_programa_inscripcion_dosfk,
                              id_convenio_inscripcionfk,
                              descripcion_convenio,
                              des_convenio,
                              estrato,
                              fecha_inscripcion,
                              usuario_registra_inscripcion,
                              estado_inscripcion,
                              tipo_inscripcion,
                              foto_estudiante,
                              estado_registro AS valor_registro,
                              CASE  
                                 WHEN estado_registro='1' THEN 'INSCRITO' 
                                 WHEN estado_registro='2' THEN 'MATRICULADO'                                    
                           END AS estado_registro      
       FROM inscripcion i
       INNER JOIN tipo_identidad          ti    ON i.tipo_identificacionfk=ti.id_tipo
       INNER JOIN sede                    s     ON i.id_sede_inscripcionfk=s.id_sede
       INNER JOIN periodo                 p     ON i.id_periodo_inscripcionfk=p.id_periodo
       #INNER JOIN programa                pt    ON i.id_programa_inscripcionfk=pt.id_programa
       INNER JOIN convenio                c     ON i.id_convenio_inscripcionfk=c.id_convenio
       INNER JOIN eps                     e     ON i.id_epsfk=e.id_eps
       INNER JOIN colegio                 co    ON i.id_colegiofk=co.id_colegio
       INNER JOIN ciudad                  cc    ON i.ciudad_estudiantefk=cc.id_ciudad 
       WHERE 
       (estado_inscripcion='on') AND 
       (nombre_estudiante LIKE :valor OR 
       nombre_dos_estudiante LIKE :valor  OR 
       apellido_estudiante LIKE :valor OR 
       apellido_dos_estudiante LIKE :valor OR 
       identificacion  LIKE :valor OR 
       celular_estudiante LIKE :valor  OR 
       telefono_estudiante LIKE :valor OR 
       CONCAT(nombre_estudiante,\" \",nombre_dos_estudiante,\" \",apellido_estudiante,\" \",apellido_dos_estudiante) LIKE :valor OR 
       CONCAT(nombre_estudiante,\" \",apellido_estudiante,\" \",apellido_dos_estudiante) LIKE :valor OR 
       CONCAT(apellido_estudiante,\" \",apellido_dos_estudiante,\" \",nombre_estudiante) LIKE :valor OR 
       CONCAT(nombre_estudiante,\" \",apellido_estudiante) LIKE :valor OR 
       CONCAT(nombre_estudiante,\" \",nombre_dos_estudiante) LIKE :valor OR 
       CONCAT(apellido_estudiante,\" \",apellido_dos_estudiante) LIKE :valor OR 
       nombre_acudiente LIKE :valor)  limit 10 ");
$query->bindValue(':valor', '%' . $valor . '%', PDO::PARAM_STR);
$query->execute();
////consulta de estudiantes matriculados en un programa ////
?>

<div class="row">
    <div class="col-md-12">
        <?php
        $i = 1;
        $x = 1;
        $y = 1;
        $z = 1;
        $editar = '';
        if (!$query->rowCount() == 0) { ?>
            <?php while ($row = $query->fetch()) {
                if ($row['valor_registro'] == '1') {
                    $matricular = '<button  class="btn btn-danger" title="Legalizar Matricular"  onclick="CargarIncripcionPrograma(' . $row['id_inscripcion'] . ',' . "'" . $row['identificacion'] . "'" . ',' . "'" . $row['des_convenio'] . "'" . ',' . "'" . $row['descripcion_convenio'] . "'" . ',' . "'" . $row['periodo'] . "'" . ',' . "'" . $row['nombre_sede'] . "'" . ',' . "'" . $row['id_periodo_inscripcionfk'] . "'" . ',' . "'" . $row['id_sede_inscripcionfk'] . "'" . ',' . "'" . $row['id_programa_inscripcionfk'] . "'" . ',' . "'" . $row['nombre_estudiante'] . "'" . ',' . "'" . $row['apellido_estudiante'] . "'" . ',' . "'" . $row['email_estudiante'] . "'" . ',' . "'" . $row['celular_estudiante'] . "'" . ')">Matricular <i class="fa fa-drivers-license"></i></button>';
                    $programa = '<button class="btn btn-default"  title="Editar programa, sede" onclick="CargarCambiarConvenio(' 
                    . $row['id_inscripcion'] . ',\'' //
                    . $row['identificacion'] . '\',\''//
                    . $row['nombre_estudiante'] . ' ' . $row['nombre_dos_estudiante'] . '\',\'' //
                    . $row['apellido_estudiante'] . ' ' . $row['apellido_dos_estudiante'] . '\',\'' //
                    . $row['periodo'] . '\',\'' //
                    . $row['nombre_sede'] . '\',\''
                    . $row['nombre_sede'] . '\',\''
                    . $row['id_programa_inscripcionfk'] . '\',\''
                    . $row['id_sede_inscripcionfk'] . '\',\''
                    . $row['id_periodo_inscripcionfk'] . '\',\''
                    . $row['descripcion_convenio'] . '\',\''
                    . $row['des_convenio'] . "'" . ')"> Cambiar programa <i class="fa fa-bank"></i></button>';
                    $editar = '<button  class="btn btn-success" title="Editar datos inscripción"  onclick="CargarEditarRegistro('
                    . $row['id_inscripcion'] . ',\''
                    . $row['identificacion'] . '\','
                    . $row['tipo_identificacionfk'] . ',\''
                    . $row['nombre_estudiante'] . '\',\''
                    . $row['nombre_dos_estudiante'] . '\',\''
                    . $row['apellido_estudiante'] . '\',\''
                    . $row['apellido_dos_estudiante'] . '\',\''
                    . $row['email_estudiante'] . '\',\''
                    . $row['celular_estudiante'] . '\',\''
                    . $row['telefono_estudiante'] . '\',\''
                    . $row['fecha_nacimiento'] . '\',\''
                    . $row['barrio_estudiante'] . '\',\''
                    . $row['direccion_estudiante'] . '\','
                    . $row['ciudad_estudiantefk'] . ','
                    . $row['id_colegiofk'] . ',\''
                    . $row['nivel_academico'] . '\',\''
                    . $row['estado_civil'] . '\',\''
                    . $row['discapacidad'] . '\',\''
                    . $row['tipo_sangre'] . '\',\''
                    . $row['estrato'] . '\','
                    . $row['id_epsfk'] . ',\''
                    . $row['nombre_acudiente'] . '\',\''
                    . $row['celular_acudiente'] . '\',\''
                    . $row['parentesco'] . '\''
                    . ')">Datos personales <i class="fa fa-edit"></i></button>';
                } else if ($row['valor_registro'] == '2') {
                    $editar = '<button  class="btn btn-success" title="Editar datos inscripción"  onclick="CargarEditarRegistro('
                    . $row['id_inscripcion'] . ',\''
                    . $row['identificacion'] . '\','
                    . $row['tipo_identificacionfk'] . ',\''
                    . $row['nombre_estudiante'] . '\',\''
                    . $row['nombre_dos_estudiante'] . '\',\''
                    . $row['apellido_estudiante'] . '\',\''
                    . $row['apellido_dos_estudiante'] . '\',\''
                    . $row['email_estudiante'] . '\',\''
                    . $row['celular_estudiante'] . '\',\''
                    . $row['telefono_estudiante'] . '\',\''
                    . $row['fecha_nacimiento'] . '\',\''
                    . $row['barrio_estudiante'] . '\',\''
                    . $row['direccion_estudiante'] . '\','
                    . $row['ciudad_estudiantefk'] . ','
                    . $row['id_colegiofk'] . ',\''
                    . $row['nivel_academico'] . '\',\''
                    . $row['estado_civil'] . '\',\''
                    . $row['discapacidad'] . '\',\''
                    . $row['tipo_sangre'] . '\',\''
                    . $row['estrato'] . '\','
                    . $row['id_epsfk'] . ',\''
                    . $row['nombre_acudiente'] . '\',\''
                    . $row['celular_acudiente'] . '\',\''
                    . $row['parentesco'] . '\''
                    . ')">Datos personales <i class="fa fa-edit"></i></button>';
                    $programa = '';
                    $matricular = '';
                }
                $email = '<button  class="btn btn-default" title="Corregir email"  onclick="CargarCambiarEmail(' . $row['id_inscripcion'] . ',' . "'" . $row['email_estudiante'] . "'" . ')"> Email <i class="fa fa-envelope""></i></button>';
                $identidad = '<button  class="btn btn-default" title="Corregir identidad"  onclick="CargarCambiarIdentidad(' . $row['id_inscripcion'] . ',' . "'" . $row['identificacion'] . "'" . ',' . "'" . $row['nombre_identidad'] . "'" . ')"> No Identidad <i class="fa fa-vcard-o"></i></button>';
                $opciones = $editar . ' ' . $matricular . ' ' . $programa . ' ' . $email . ' ' . $identidad;
            ?>
                <div class="tab-pane fade in">
                    <div class="panel panel-primary">
                        <div class="panel-body">
                            <ul class="nav nav-pills">
                                <li class="active"><a data-toggle="tab" href="#<?= $row['id_inscripcion'] ?>">Información de Contácto <i class="fa  fa fa-street-view" style="font-size:24px"></i> </a></li>
                                <li><a data-toggle="tab" href="#ide<?= $row['identificacion'] ?>">Información SIET <i class="fa fa-bullhorn" style="font-size:24px"></i> </a></li>
                                <li><a data-toggle="tab" href="#i<?= $i ?>">Información Inscripción <i class="fa fa-vcard" style="font-size:24px"></i> </a></li>
                                <li><a data-toggle="tab" href="#x<?= $x ?>">Información Acudiente <i class="fa fa-users" style="font-size:24px"></i> </a></li>
                                <li><a data-toggle="tab" href="#y<?= $y ?>">Información Académica <i class="fa fa-mortar-board" style="font-size:24px"></i></i></a></li>
                            </ul>
                            <div class="tab-content">
                                <!-- Pestaña 1 -->
                                <div id="<?= $row['id_inscripcion'] ?>" class="tab-pane fade in active">
                                    <div class="panel">
                                        <div class="panel-body">
                                            <div class="row">
                                                <div class="col-md-2">
                                                    <label for="Nombre">Nombre 1:</label><br>
                                                    <span title="tipo"><?= strtoupper(strtolower(resaltar($row['nombre_estudiante'], $valor))) ?></span>
                                                </div>
                                                <div class="col-md-2">
                                                    <label for="Nombre">Nombre 2:</label><br>
                                                    <span title="tipo"><?= strtoupper(strtolower(resaltar($row['nombre_dos_estudiante'], $valor))) ?></span>
                                                </div>
                                                <div class="col-md-2">
                                                    <label for="apellido">Apellido 1:</label><br>
                                                    <span title="Apellidos"><?= strtoupper(strtolower(resaltar($row['apellido_estudiante'], $valor))) ?></span>
                                                </div>
                                                <div class="col-md-2">
                                                    <label for="apellido">Apellido 2:</label><br>
                                                    <span title="Apellidos"><?= strtoupper(strtolower(resaltar($row['apellido_dos_estudiante'], $valor))) ?></span>
                                                </div>
                                                <div class="col-md-2">
                                                    <label for="Identidad">No Identidad:</label><br>
                                                    <span title="Identidad"><?= resaltar($row['identificacion'], $valor) ?></span>
                                                </div>
                                                <div class="col-md-2">
                                                    <label for="tipo_sangre">Tipo Identidad:</label><br>
                                                    <span title="tipo"><?= strtoupper(strtolower($row['nombre_identidad'])) ?></span>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <hr>
                                                <div class="col-md-2">
                                                    <span title="foto" title="Capturar foto" onclick="CargarCamara(<?= $row['id_inscripcion'] ?>)">
                                                        <a href="#">
                                                            <img class="img img-thumbnail img-round img-responsive" src="<?= $row['foto_estudiante'] ?>" width="100" height="100">
                                                        </a>
                                                    </span>
                                                </div>
                                                <div class="col-md-2">
                                                    <label for="email">Email:</label><br>
                                                    <span title="Email">
                                                        <?php if ($row['email_estudiante'] == '') {
                                                            echo 'NO TIENE';
                                                        } else {
                                                            echo strtolower($row['email_estudiante']);
                                                        } ?>
                                                    </span>
                                                </div>
                                                <div class="col-md-1">
                                                    <label for="celular">Celular:</label><br>
                                                    <span title="celular">
                                                        <?php if ($row['celular_estudiante'] == '') {
                                                            echo 'DESCONOCIDO';
                                                        } else {
                                                            echo resaltar($row['celular_estudiante'], $valor);
                                                        }  ?>
                                                    </span>
                                                </div>
                                                <div class="col-md-1">
                                                    <label for="telefono">Télefono:</label><br>
                                                    <span title="telefono">
                                                        <?php if ($row['telefono_estudiante'] == '') {
                                                            echo 'DESCONOCIDO';
                                                        } else {
                                                            echo resaltar($row['telefono_estudiante'], $valor);
                                                        } ?>
                                                    </span>
                                                </div>
                                                <div class="col-md-2">
                                                    <label for="nacimiento">Fecha nacimiento:</label><br>
                                                    <span title="Fecha Nacimiento">
                                                        <?php if ($row['fecha_nacimiento'] == '0000-00-00') {
                                                            echo 'DESCONOCIDA';
                                                        } else {
                                                            echo $row['fecha_nacimiento'];
                                                        } ?>
                                                    </span>
                                                </div>
                                                <div class="col-md-2">
                                                    <label for="ciudad">Ciudad:</label><br>
                                                    <span title="Ciudad"><?= strtoupper(strtolower($row['nombre_ciudad'])) ?></span>
                                                </div>
                                                <div class="col-md-2">
                                                    <label for="Direccion">Dirección:</label><br>
                                                    <span title="Dirección">
                                                        <?php if ($row['direccion_estudiante'] == '') {
                                                            echo 'DESCONOCIDA';
                                                        } else {
                                                            echo strtoupper(strtolower($row['direccion_estudiante']));
                                                        }  ?>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Pestaña 2 -->
                                <div id="ide<?= $row['identificacion'] ?>" class="tab-pane fade">
                                    <div class="panel">
                                        <div class="panel-body">
                                            <div class="row">
                                                <div class="col-md-2">
                                                    <label for="estado_civil">Estado civil:</label><br>
                                                    <span title="estado civil"><?= strtoupper(($row['estado_civil'])) ?></span>
                                                </div>
                                                <div class="col-md-2">
                                                    <label for="discapacidad">Discapacidad:</label><br>
                                                    <span title="discapacidad"><?= strtoupper($row['discapacidad']) ?></span>
                                                </div>
                                                <div class="col-md-1">
                                                    <label for="tipo_sangre">Rh:</label><br>
                                                    <span title="Tipo de sangre"><?= strtoupper($row['tipo_sangre']) ?></span>
                                                </div>
                                                <div class="col-md-1">
                                                    <label for="estrato">Estrato:</label><br>
                                                    <span title="Estrato"><?= strtoupper($row['estrato']) ?></span>
                                                </div>
                                                <div class="col-md-4">
                                                    <label for="eps">Nombre Eps:</label><br>
                                                    <span title="eps"><?= strtoupper($row['nombre_eps']) ?></span>
                                                </div>
                                                <div class="col-md-2">
                                                    <label for="estado">Estado actual:</label><br>
                                                    <span title="estado actual"><?= strtoupper($row['estado_registro']) ?></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Pestaña 3 -->
                                <div id="i<?= $i ?>" class="tab-pane fade">
                                    <div class="panel">
                                        <div class="panel-body">
                                            <div class="row">
                                                <div class="col-md-2">
                                                    <label for="sede">Sede:</label><br>
                                                    <span title="Sede"><?= strtoupper($row['nombre_sede']) ?></span>
                                                </div>
                                                <div class="col-md-2">
                                                    <label for="periodo">Périodo Inicio:</label><br>
                                                    <span title="Périodo"><?= $row['periodo'] ?></span>
                                                </div>
                                                <?php if ($row['estado_registro'] == 'INSCRITO') {  ?>
                                                    <div class="col-md-4">
                                                        <label for="Programa">Opción 1:</label><br>
                                                        <span title="Programa">
                                                            <?php
                                                            $consulta_uno = new PDO(connstring, user, pass);
                                                            $programa_uno = $consulta_uno->prepare("SELECT pt.nombre_programa AS nombre_programa FROM inscripcion i INNER JOIN programa pt ON i.id_programa_inscripcionfk=pt.id_programa WHERE pt.id_programa=:valor");
                                                            $programa_uno->bindValue(':valor', $row['id_programa_inscripcionfk'], PDO::PARAM_STR);
                                                            $programa_uno->execute();
                                                            if (!$programa_uno->rowCount() == 0) {
                                                                while ($row1 = $programa_uno->fetch()) {
                                                                    echo strtoupper($row1['nombre_programa']);
                                                                    break;
                                                                }
                                                            } else {
                                                                echo 'PROGRAMA NO ELEGIDO';
                                                            }
                                                            ?>
                                                        </span>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label for="Programa">Opción 2:</label><br>
                                                        <span title="Programa">
                                                            <?php
                                                            $consulta_dos = new PDO(connstring, user, pass);
                                                            $programa_dos = $consulta_dos->prepare("SELECT pt.nombre_programa AS nombre_programa FROM inscripcion i INNER JOIN programa pt ON i.id_programa_inscripcionfk=pt.id_programa WHERE pt.id_programa=:valor");
                                                            $programa_dos->bindValue(':valor', $row['id_programa_inscripcion_dosfk'], PDO::PARAM_STR);
                                                            $programa_dos->execute();
                                                            if (!$programa_dos->rowCount() == 0) {
                                                                while ($row2 = $programa_dos->fetch()) {
                                                                    echo strtoupper($row2['nombre_programa']);
                                                                    break;
                                                                }
                                                            } else {
                                                                echo 'PROGRAMA NO ELEGIDO';
                                                            }
                                                            ?>
                                                        </span>
                                                    </div>
                                                <?php } else if ($row['estado_registro'] == 'MATRICULADO') { ?>
                                                    <div class="col-md-4">
                                                        <label for="Programa">Programa matriculado:</label><br>
                                                        <span title="Programa">
                                                            <?php
                                                            $consulta_tres = new PDO(connstring, user, pass);
                                                            $programa_matriculado = $consulta_tres->prepare("SELECT pt.nombre_programa AS nombre_programa FROM inscripcion i INNER JOIN programa pt ON i.id_programa_inscripcionfk=pt.id_programa WHERE pt.id_programa=:valor");
                                                            $programa_matriculado->bindValue(':valor', $row['programa_matriculado'], PDO::PARAM_STR);
                                                            $programa_matriculado->execute();
                                                            if (!$programa_matriculado->rowCount() == 0) {
                                                                while ($row3 = $programa_matriculado->fetch()) {
                                                                    echo strtoupper($row3['nombre_programa']);
                                                                    break;
                                                                }
                                                            } else {
                                                                echo 'ERROR INESPERADO VERIFIQUE CON SOPORTE';
                                                            }
                                                            ?>
                                                        </span>
                                                    </div>
                                                <?php } ?>
                                            </div>
                                            <div class="row">
                                                <hr>
                                                <div class="col-md-2">
                                                    <label for="convenio">Convenio</label><br>
                                                    <span title="convenio"><?= strtoupper($row['descripcion_convenio']) ?></span>
                                                </div>
                                                <div class="col-md-2">
                                                    <label for="descuento">Descuento:</label><br>
                                                    <span title="descuento"><?= $row['des_convenio'] . '%' ?></span>
                                                </div>
                                                <div class="col-md-2">
                                                    <label for="fecha_inscripcion">Fecha Inscripción</label><br>
                                                    <span title="Fecha inscripción"><?= $row['fecha_inscripcion'] ?></span>
                                                </div>
                                                <div class="col-md-2">
                                                    <label for="Usuario">Usuario quién registra</label><br>
                                                    <span title="Usuario"><?= strtoupper($row['usuario_registra_inscripcion']) ?></span>
                                                </div>
                                                <div class="col-md-2">
                                                    <label for="tipo_inscripcion">Tipo Inscripción</label><br>
                                                    <span title="Tipo Inscripción"><?= $row['tipo_inscripcion'] ?></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Pestaña 4 -->
                                <div id="x<?= $x ?>" class="tab-pane fade">
                                    <div class="panel">
                                        <div class="panel-body">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <label for="nombre_acudiente">Nombre Acudiente</label><br>
                                                    <span title="Nombre acudiente"><?php echo strtoupper(resaltar($row['nombre_acudiente'], $valor)); ?></span>
                                                </div>
                                                <div class="col-md-4">
                                                    <label for="celular_acudiente">No celular</label><br>
                                                    <span title="Celular acudiente"><?= $row['celular_acudiente'] ?></span>
                                                </div>
                                                <div class="col-md-4">
                                                    <label for="parentesco">Parentesco</label><br>
                                                    <span title="parentesco"><?= strtoupper($row['parentesco']) ?></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Pestaña 5 -->
                                <div id="y<?= $y ?>" class="tab-pane fade">
                                    <div class="panel">
                                        <div class="panel-body">
                                            <div class="row">
                                                <div class="col-md-5">
                                                    <label for="colegio">Colegio procedencia:</label><br>
                                                    <span title="colegio"><?= strtoupper($row['nombre_colegio']) ?></span>
                                                </div>
                                                <?php
                                                    $sede_colegio='';
                                                    if ($row['sede_colegio'] != '') {
                                                        $sede_colegio = $row['sede_colegio'];
                                                    } else {
                                                        $sede_colegio = "No definido";
                                                    }
                                                ?>
                                                
                                                <div class="col-md-2">
                                                    <label>Sede colegio:</label><br>
                                                    <span><?= strtoupper($sede_colegio) ?></span>
                                                </div>

                                                <div class="col-md-5">
                                                    <label for="nivel_academico">Nivel académico:</label><br>
                                                    <span title="Nivel Académica"><?= strtoupper($row['nivel_academico']) ?></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Opciones -->
                                <div class="row">
                                    <div class="col-md-12">
                                        <?php echo $opciones; ?>
                                        <!-- <button class="btn btn-default" title="Imprimir Hoja de inscripción">Imprimir inscripción <i class="	fa fa-file-text"></i></button><button class="btn btn-default" title="Imprimir Hoja de Matricula">Imprimir matricula <i class="fa fa-file-text-o"></i></button><button class="btn btn-default" title="Historial"> Historial <i class="	fa fa-th-list"></i></button> -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
        <?php
                $i++;
                $x++;
                $y++;
                $z++;
            }
        } else {
            echo '<div style="top:150px" class="col-md-12 text-center">¡No hay resultados!</div>';
        }
        ?>
    </div>
</div>