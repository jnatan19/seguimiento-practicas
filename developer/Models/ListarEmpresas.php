<?php 
    include '../Config/config.php';
    $db= new PDO(connstring,user,pass);

    ///consulta de actividades ////
    $query = $db->prepare("SELECT id_empresa, 
                                  nombre_empresa, 
                                  nit_empresa, 
                                  correo_empresa, 
                                  representante_empresa,
                                  telefono_empresa,
                                  persona_contacto,
                                  telefono_persona,
                                  ciudad_empresa,
                                  id_departamentofk,  
                                  direccion_empresa, 
                                  id_sectorfk  
    FROM empresa emp
    LEFT JOIN   municipio       mun  ON emp.ciudad_empresa=mun.id_municipio
    ORDER BY nombre_empresa ASC");
    $query->execute();
?>
    <div class="col-md-12">
        <table class="table table-hover" id="tbl_empresas">
            <thead class="titulo">
                <tr>
                    <th>N°.</th>
                    <th>NIT</th>
                    <th>NOMBRE</th>
                    <th>EMAIL</th>
                    <th>TELEFONO</th>
                    <th>DIRECCIÓN</th>
                    <th>REPRESENTANTE</th>
                    <th style="width: 110px;">ACCIONES</th>
                </tr>
            </thead>
            <tbody>
            <?php
            if (!$query->rowCount() == 0){
                $i=1; 
                while ($row = $query->fetch()){
                    $edit = '<div class="btn btn-sm btn-warning fa fa-pencil-square-o"
                              onclick="ModalEditarEmpresa('.$row['id_empresa'].',
                                                            \''.$row['nombre_empresa'].'\',
                                                            '.$row['nit_empresa'].',
                                                            \''.$row['correo_empresa'].'\',
                                                            \''.$row['representante_empresa'].'\',
                                                            \''.$row['telefono_empresa'].'\',
                                                            \''.$row['direccion_empresa'].'\',
                                                            \''.$row['persona_contacto'].'\',
                                                            \''.$row['telefono_persona'].'\',
                                                            \''.$row['id_departamentofk'].'\',
                                                            \''.$row['ciudad_empresa'].'\',
                                                            
                                                            \''.$row['id_sectorfk'].'\')"></div>';
                  
                              // modal eliminar registros/
                              $delete = '<div class="btn btn-sm btn-danger fa fa-trash-o" onClick="EliminarEmpresa('.$row["id_empresa"].','.$row["nit_empresa"].')"></div>';
                    $opciones = $edit.' '.$delete;
                    ?>
                    <tr>
                        <td><?=$i?></td>
                        <td><?=$row['nit_empresa']?></td>
                        <td><?=$row['nombre_empresa']?></td>
                        <td><?=$row['correo_empresa']?></td>
                        <td><?=$row['telefono_empresa']?></td>
                        <td><?=$row['direccion_empresa']?></td>
                        <td><?=$row['representante_empresa']?></td>
                        <td><?=$opciones?></td>
                    </tr>

                    <?php $i++;}
            }else{
                echo "No hay nada.";
            }
            ?>
            </tbody>
        </table>
    </div>
    <script>
     $('#tbl_empresas').dataTable({
        "oLanguage": {
            "sLengthMenu": "Mostrar _MENU_ registros",
            "sZeroRecords": "No se encontraron resultados",
            "sEmptyTable": "No hay Datos registrados en el sistema",
            "sInfo": "Mostrando registros del _START_ al _END_ de un total de _END_ registros",
            "sInfoEmpty": "Mostrando registros del 0 al 0 de un total de 0 registros",
            "sInfoFiltered": "(filtrado de un total de _MAX_ registros)",
            "sLoadingRecords": "Cargando Datos...",
            "sSearch": "Buscar",
            "oPaginate": {
                "sFirst": "Primero",
                "sLast": "Último",
                "sNext": "Siguiente",
                "sPrevious": "Anterior"
            },
        },
        "searching": true,
        "aaSorting": [
            [0, 'asc']
        ],
        "aLengthMenu": [
            [5, 10, 15, 20, -1],
            [5, 10, 15, 20, "Todos"] // change per page values here
        ],
        "columns": [ //agregar configuraciones a cada una de las columnas de las tablas
            {}, //column 1
            { "class": "center","orderable": false }, //column 1
            { "class": "center","orderable": true }, //column 2
            { "class": "center","orderable": false }, //column 3
            { "class": "center","orderable": false }, //column 4
            { "class": "center","orderable": false }, //column 5
            { "class": "center", "orderable": false }, //column 6
            { "class": "center", "orderable": false }

        ],
        initComplete: function(oSettings, json) {

        },
        "iDisplayLength": 5
    });
    </script>

            