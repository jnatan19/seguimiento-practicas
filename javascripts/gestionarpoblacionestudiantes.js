$(document).ready(function() {
    $('#buscarestudiantes').keyup(function() {
        var consulta = $.trim($('#buscarestudiantes').val());
        $("#buscarestudiantes").focus();
        $("buscarestudiantes").val('');
        if (consulta != '') {
            $.ajax({
                url: "GranPa/Amdcurso/BuscarPoblacionEstudiantes",
                data: {
                    'valor': consulta
                },
                type: "POST",
                dataType: "JSON",
                success: function(json) {
                    if (json.success == true) {
                        $("#resultado_poblacion_estudiante").show();
                        var j = 1;
                        var array = json.tabla;
                        var filas;
                        var coincidencia = '<span style="background-color:yellow">' + consulta.toUpperCase() + '</span>';
                        recordModulo = '';
                        estado = '';
                        estado_matricula = '';

                        if (json.tabla.length != 0) {

                            for (let i = 0; i < array.length; i++) {
                                recordModulo = '<button id="MyRecordModulo" data-toggle="popover" data-popover-content="#a1" data-placement="top" title="Click Record Módulo"  class="btn btn-default btn-xs"   onclick="ModalRecordModulo(' + array[i].id_matricula_inscripcionfk + ');">' + array[i].id_matricula_inscripcionfk + '</button>';
                                estado = '<span class="label label-success">' + array[i].estado_registro + '</span>';
                                if (array[i].matricula_activa == '1') {
                                    estado_matricula = '<span class="label label-danger">INACTIVA</span>';
                                } else {
                                    estado_matricula = '<span class="label label-warning">ACTIVA</span>';
                                }

                                convenio = '<span style="font-size:10px;color:red;">' + array[i].descripcion_convenio + '</span>';
                                sede = '<span style="font-size:10px;color:red;">' + array[i].nombre_sede + '</span>';
                                horario = '<span style="font-size:10px;color:red;">' + array[i].nombre_horario + '</span>';
                                dia = '<span style="font-size:10px;color:red;">' + array[i].dia_horario + '</span>';

                                filas += '<tr>';
                                filas += '<td>' + recordModulo + '</td>';
                                filas += '<td>' + array[i].identificacion.replace(consulta, coincidencia) + '</td>';
                                filas += '<td>' + array[i].apellido_estudiante.replace(consulta, coincidencia) + ' ' + array[i].nombre_estudiante.replace(consulta, coincidencia) + '<br>' + convenio + '</td>';
                                filas += '<td>' + array[i].codigo_curso + '</td>';
                                filas += '<td>' + array[i].nombre_programa + '<br>' + sede + '/' + horario + '/' + dia + '</td>';
                                filas += '<td>' + array[i].periodo + '</td>';
                                filas += '<td>' + estado + '</td>';
                                filas += '<td>' + estado_matricula + '</td>';
                                filas += '</tr>';
                                j++;
                            }

                        } else {
                            $("#tbl_poblacion_estudiantes tbody").html('');
                            $("#tbl_poblacion_estudiantes tbody").html('<tr><td colspan="9" style="text-align:center">¡No se encontró resultados!</td></tr>');

                        }
                        $("#tbl_poblacion_estudiantes tbody").html(filas);

                    } else {
                        $("#tbl_poblacion_estudiantes tbody").html('<tr><td colspan="9" style="text-align:center">¡No hay registros!</td></tr>');

                    }
                },
            });

        } else {
            $("#resultado_poblacion_estudiante").show();
            $("#tbl_poblacion_estudiantes tbody").html('');
            $("#tbl_poblacion_estudiantes tbody").html('<tr><td colspan="9" style="text-align:center">¡No se encontró resultados!</td></tr>');

        }
    })
})