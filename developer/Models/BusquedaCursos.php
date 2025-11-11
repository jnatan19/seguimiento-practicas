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
$query = $db->prepare("SELECT id_curso,
CONCAT(codigo_curso,codigo_programa) AS codigo_curso,
id_periodo_cursofk,
periodo,
id_sede_cursofk,
nombre_sede,
id_programa_cursofk,
codigo_programa,
nombre_programa,  
id_horario_cursofk,
nombre_horario,
dia_horario
  FROM curso c
    INNER JOIN periodo  pe ON c.id_periodo_cursofk=pe.id_periodo
    INNER JOIN sede  	s ON c.id_sede_cursofk=s.id_sede
    INNER JOIN programa 	p ON c.id_programa_cursofk=p.id_programa
    INNER JOIN horario      h ON c.id_horario_cursofk=h.id_horario
                                    WHERE ( CONCAT(codigo_curso,codigo_programa) LIKE :valor OR codigo_curso LIKE :valor  OR nombre_programa LIKE :valor OR nombre_sede LIKE :valor )");

$query->bindValue(':valor', '%' . $valor . '%', PDO::PARAM_STR);
$query->execute();

////consulta de estudiantes matriculados en un programa ////
?>
<div class="box" style="padding-bottom:20px; padding-left: 10px; padding-right: 10px; padding-top: 10px;">
  <div class="row">
    <div class="col-md-12">
      <?php
      if (!$query->rowCount() == 0) { ?>
        <table class="table table-hover table-striped table-condesed">
          <thead>
            <tr class="bg-primary">
              <th>Curso</th>
              <th>Périodo</th>
              <th>Programa</th>
              <th>Sede/Horario</th>
              <th style="text-align:center ">Acciones</th>
            </tr>
          </thead>
          <?php
          ?>
          <?php while ($row = $query->fetch()) { ?>
            <tbody class="buscar">
              <tr>
                <td><?= resaltar($row['codigo_curso'], $valor); ?></td>
                <td><?= $row['periodo'] ?></td>
                <td><?= resaltar($row['nombre_programa'], $valor); ?></td>
                <td><?= $row['nombre_sede'] . '/' . $row['nombre_horario'] . '/' . $row['dia_horario'] ?></td>
                <td style="text-align: center;">
                  <button class="btn btn-primary btn-sm" title="Revisar listado" onclick="AbrirFormularioCarga(<?= $row['id_curso'] . ',
                      ' . "'" . $row['codigo_curso'] . "'" . ',
                      ' . "'" . $row['nombre_horario'] . "'" . ',
                      ' . "'" . $row['dia_horario'] . "'" . ',
                      ' . "'" . $row['nombre_programa'] . "'" . ',
                      ' . "'" . $row['nombre_sede'] . "'" . ',
                      ' . "'" . $row['periodo'] . "'" . ',
                      ' . $row['id_horario_cursofk'] . ',
                      ' . $row['id_periodo_cursofk'] . ',
                      ' . $row['id_sede_cursofk'] . ',
                      ' . $row['id_programa_cursofk']
                                                                                                                ?>)">
                    <i class="glyphicon glyphicon-plus"></i>
                  </button>
                </td>
              </tr>
            </tbody>
        <?php    }
        } else {
          //  echo '<div style="top:150px" class="col-md-12 text-center">¡No hay resultados!</div>';
        }
        ?>
        </table>
    </div>
  </div>
</div>
</div>