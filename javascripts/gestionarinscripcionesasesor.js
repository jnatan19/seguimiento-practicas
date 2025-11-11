$(document).ready(function() {
    //$("#btn-guardar").attr('disabled',true);
    ListaMatriculaAgrupada();
    ListaInscripcionAgrupada();
    ListarInscritos();
    CargarPreinscripcion();

    combobox('txtsede', 'Apu/Modulos/CargarSedes', 'Seleccione una sede...');
    combobox('txtsedeA', 'Apu/Modulos/CargarSedes', 'Seleccione una sede...');

});

//funcion consulta agrupada de matriculas 
function ListaMatriculaAgrupada() {
    $("#tbl_ListaMatriculaAgrupada tbody").html('');
    $.ajax({
        url: "Roblox/InscripcionesAsesor/ListaMatriculaAgrupada",
        dataType: "JSON",
        success: function(json) {
            if (json.success == true) {

                $("#tbl_ListaMatriculaAgrupada tbody").html('<tr><td colspan="6" class="center">Cargado...</td></tr>');
                agrupado = '';
                var i = 1,
                    tot = 0;

                if (json.length != 0) {
                    $.each(json.agrupado, function(key, data) {
                        agrupado += '<tr>';
                        agrupado += '<td>' + i + '</td>';
                        agrupado += '<td>' + data.periodo + '</td>';
                        agrupado += '<td>' + data.nombre_programa + '</td>';
                        agrupado += '<td>' + data.nombre_sede + '</td>';
                        agrupado += '<td>' + data.nombre_horario + '</td>';
                        agrupado += '<td>' + data.totalhorario + '</td>';
                        agrupado += '</tr>';
                        //  pensum.push(data.id_modulo);
                        i++;
                        tot = parseInt(tot) + parseInt(data.totalhorario);
                    });
                    $("#Cmata").html(i - 1);

                } else {
                    agrupado = '<tr><td colspan="10" class="center">Sin resultados</td></tr>';
                }

                $("#tbl_ListaMatriculaAgrupada tbody").html(agrupado);
                $("#totalagrupadomatricula").html(tot);

            } else {

                $("#tbl_ListaMatriculaAgrupada tbody").html('<tr><td colspan="10" style="text-align:center">¡No se encontraron registros!</td></tr>');

            }
        },
    });
}
//funcion inscripciones agrupadas

function ListaInscripcionAgrupada() {
    $("#tbl_ListaInscripcionAgrupada tbody").html('');

    $.ajax({
        url: "Roblox/InscripcionesAsesor/ListaInscripcionAgrupada",
        dataType: "JSON",
        success: function(json) {
            if (json.success == true) {

                $("#tbl_ListaInscripcionAgrupada tbody").html('<tr><td colspan="6" class="center">Cargado...</td></tr>');
                agrupado = '';
                var i = 1,
                    tot = 0;

                if (json.length != 0) {
                    $.each(json.agrupado, function(key, data) {
                        agrupado += '<tr>';
                        agrupado += '<td>' + i + '</td>';
                        agrupado += '<td>' + data.periodo + '</td>';
                        agrupado += '<td>' + data.nombre_programa + '</td>';
                        agrupado += '<td>' + data.nombre_sede + '</td>';
                        agrupado += '<td>' + data.nombre_horario + '</td>';
                        agrupado += '<td>' + data.totalhorario + '</td>';
                        agrupado += '</tr>';
                        //  pensum.push(data.id_modulo);
                        i++;
                        tot = parseInt(tot) + parseInt(data.totalhorario);
                    });
                    $("#Cina").html(i - 1);

                } else {
                    agrupado = '<tr><td colspan="10" class="center">Sin resultados</td></tr>';
                }

                $("#tbl_ListaInscripcionAgrupada tbody").html(agrupado);
                $("#totalagrupadoinscripcion").html(tot);

            } else {

                $("#tbl_ListaInscripcionAgrupada tbody").html('<tr><td colspan="10" style="text-align:center">¡No se encontraron nuevas inscripciones!</td></tr>');
            }
        },
    });
}

///******listas de inscripciones por medio de asesores ******////

function ListarInscritos() {
    $.ajax({
        url: "Roblox/InscripcionesAsesor/ListarInscritosPorAsesor",
        type: "POST",
        dataType: "JSON",
        success: function(json) {
            if (json.success == true) {

                $("#tbl_inscripciones_asesor tbody").html('<tr><td colspan="10" class="center">Cargado...</td></tr>');
                matricula = '';
                estado = '';
                var i = 1;

                if (json.matricula.length != 0) {
                    $.each(json.matricula, function(key, data) {
                        if (data.valor_registro == 1) { estado = '<span class="label label-danger">' + 'INSCRITO' + '</span>' } else { estado = '<span class="label label-success">' + 'MATRICULADO' + '</span>' }
                        matricula += '<tr>';
                        matricula += '<td>' + i + '</td>';
                        matricula += '<td>' + data.identificacion + '</td>';
                        matricula += '<td>' + data.apellido_estudiante + '</td>';
                        matricula += '<td>' + data.nombre_estudiante + '</td>';
                        matricula += '<td>' + data.celular_estudiante + '</td>';
                        matricula += '<td>' + data.nombre_programa + '</td>';
                        matricula += '<td>' + data.nombre_sede + '</td>';
                        matricula += '<td>' + data.nombre_horario + '</td>';
                        matricula += '<td>' + data.periodo + '</td>';
                        matricula += '<td>' + estado + '</td>';
                        matricula += '<td>' + data.nombres_usuario + '</td>';
                        matricula += '</tr>';
                        //  pensum.push(data.id_modulo);
                        i++;

                    });

                    $("#Cinmat").html(i - 1);

                } else {
                    matricula = '<tr><td colspan="10" class="center">Sin resultados</td></tr>';
                }
                $("#tbl_inscripciones_asesor tbody").html(matricula);
                $("#totalestudiante").html(i - 1);
            } else {
                $("#tbl_inscripciones_asesor tbody").html('<tr><td colspan="10" style="text-align:center">¡No se encontraron estudiantes matriculados!</td></tr>');
            }
        },
    });
}

function CargarPreinscripcion() {
    $.ajax({
        url: "Roblox/InscripcionesAsesor/CargarPreinscripcion",
        type: "POST",
        dataType: "JSON",
        success: function(json) {
            if (json.success == true) {

                $("#tbl_preinscripcion_asesor tbody").html('<tr><td colspan="8" class="center">Cargado...</td></tr>');
                lista = '';
                estado = '';
                var i = 1;

                if (json.lista.length != 0) {
                    $.each(json.lista, function(key, data) {

                        seguimiento = '<button type="button" class="btn btn-success btn-sm  fa fa-legal" title="Gestionar seguimiento" data-toggle="modal"  data-target="tooltip"  onclick="CargarSeguimiento(' + data.id_preinscripcion + ',' + "'" + data.pre_identidad + "'" + ',' + "'" + data.pre_nombre + "'" + ',' + "'" + data.pre_celular + "'" + ',' + "'" + data.pre_telefono + "'" + ',' + "'" + data.pre_area + "'" + ',' + "'" + data.pre_fecha + "'" + ',' + "'" + data.pre_estado + "'" + ');"></button>';
                        observacion = '<button type="button" class="btn btn-primary btn-sm  fa fa-pencil" title="Observaciones"  data-toggle="modal"    data-target="tooltip"   onclick="CargarObservacion(' + data.id_preinscripcion + ');"></button>';

                        if (data.valor_estado == '1') {
                            estado = "<span class='label label-default'>" + data.pre_estado + "</span>";
                        } else if (data.valor_estado == '2') {
                            estado = "<span class='label label-primary'>" + data.pre_estado + "</span>";
                        } else if (data.valor_estado == '3') {
                            estado = "<span class='label label-success'>" + data.pre_estado + "</span>";
                        } else if (data.valor_estado == '4') {
                            estado = "<span class='label label-info'>" + data.pre_estado + "</span>";
                        } else { estado = "<span class='label label-danger'>" + data.pre_estado + "</span>"; }

                        lista += '<tr>';
                        lista += '<td>' + i + '</td>';
                        lista += '<td>' + data.pre_identidad + '</td>';
                        lista += '<td>' + data.pre_nombre + '</td>';
                        lista += '<td>' + data.pre_celular + '</td>';
                        lista += '<td>' + data.pre_telefono + '</td>';
                        lista += '<td>' + data.pre_area + '</td>';
                        lista += '<td>' + data.pre_asesor + '</td>';
                        lista += '<td>' + data.pre_fecha + '</td>';
                        lista += '<td>' + estado + '</td>';
                        lista += '<td>' + seguimiento + ' ' + observacion + '</td>';

                        lista += '</tr>';
                        //  pensum.push(data.id_modulo);
                        i++;

                    });

                    $("#Cpre").html(i - 1);

                } else {
                    lista = '<tr><td colspan="8" class="center">Sin resultados</td></tr>';
                }
                $("#tbl_preinscripcion_asesor tbody").html(lista);

            } else {
                $("#tbl_preinscripcion_asesor tbody").html('<tr><td colspan="8" style="text-align:center">¡No se encontraron registros!</td></tr>');
            }
        },
    });
}

//funcion para la consula de las observaciones 
function ConsultaObservacion(id) {
    var id_pre = $("#id_pre").val();
    var id = id_pre;
    $.ajax({
        url: "Roblox/InscripcionesAsesor/ConsultaObservacion",
        type: "POST",
        data: { 'id_pre': id_pre, },
        dataType: "JSON",
        success: function(json) {
            if (json.success == true) {
                $("#tbl_observacion tbody").html('<tr><td colspan="4" class="center">Cargado...</td></tr>');
                lista = '';
                estado = '';
                var i = 1;

                if (json.lista.length != 0) {
                    $.each(json.lista, function(key, data) {

                        lista += '<tr>';
                        lista += '<td>' + i + '</td>';
                        lista += '<td>' + data.observacion + '</td>';
                        lista += '<td>' + data.fecha_obs + '</td>';
                        lista += '<td>' + data.nombres_usuario + '</td>';
                        lista += '</tr>';
                        i++;

                    });

                } else {
                    lista = '<tr><td colspan="4" class="center">Sin resultados</td></tr>';
                }
                $("#tbl_observacion tbody").html(lista);

            } else {
                $("#tbl_observacion tbody").html('<tr><td colspan="4" style="text-align:center">¡No se encontraron registros!</td></tr>');
            }
        },
    });
}

function CargarSeguimiento(id, identidad, nombre, celular, telefono, area, fecha, estado) {
    $("#Registrar-Seguimiento")[0].reset();
    $("#pre_id").val(id);
    $("#pre_identidad").html(identidad);
    $("#pre_nombre").html(nombre);
    $("#pre_celular").html(celular);
    $("#pre_telefono").html(telefono);
    $("#pre_area").html(area);
    $("#pre_fecha").html(fecha);
    $("#pre_estado_inicial").html(estado);
    $("#ModalSeguimiento").modal("show");
}

function CargarObservacion(id) {
    $("#id_pre").val(id);
    ConsultaObservacion(id);
    $("#ModalObservacion").modal("show");
}

function GuardarSeguimiento() {
    var pre_id = $("#pre_id").val();
    var pre_estado = $('#pre_estado').val();
    var pre_obs = $('#pre_obs').val();

    if ($.trim(pre_estado) == '') {
        toastr.error("Seleccione estado.");
        $("#pre_estado").focus();

    } else if ($.trim(pre_obs) == '') {
        toastr.error("ingrese observación");
        $("#pre_obs").focus();

    } else {

        $.ajax({
            url: "Roblox/InscripcionesAsesor/ActalizarEstado",
            type: "POST",
            data: {
                'pre_id': pre_id,
                'pre_estado': pre_estado,
                'pre_obs': pre_obs,
            },
            dataType: "JSON",
            success: function(json) {

                if (json.success == true) {
                    toastr.success("seguimiento actualizado.");
                    CargarPreinscripcion();
                    $("#ModalSeguimiento").modal("hide");
                    $("#Registrar-Seguiguimiento")[0].reset();

                } else {
                    mensaje("¡Advertencia!", json.mensaje, "error");

                }
            }
        });
    }
}