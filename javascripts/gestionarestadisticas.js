$(document).ready(function() {
    //$("#btn-guardar").attr('disabled',true);
    ListaMatriculaAgrupada();
    ListaInscripcionAgrupada();

    combobox('txtsede', 'Apu/Modulos/CargarSedes', 'Seleccione una sede...');
    combobox('txtsedeA', 'Apu/Modulos/CargarSedes', 'Seleccione una sede...');
    combobox('txtsedem', 'Apu/Modulos/CargarSedes', 'Seleccione una sede...');
    combobox('txtperiodoinscripcionagrupada', 'Popeye/Estadisticas/CargarTodoslosPeriodosEstadistica', 'Seleccione périodo...');
    combobox('txtperiodomariculaagrupada', 'Popeye/Estadisticas/CargarTodoslosPeriodosEstadistica', 'Seleccione périodo...');

    //cargar los asesores asociados a los periodos de inscripcion de estudiantes

    $("#txtsedeA").change(function() {
        var sede = $("#txtsedeA").val();
        combobox('txtperiodoA', 'Popeye/Estadisticas/CargarPeriodosEstadisticas?sedes=' + sede, 'Seleccione...');
        $("#txtperiodoA").val('');
        $("#txtasesor").val('');
        $("#resultadoAsesor").hide();

    });

    //Cargar las inscripciones agrupadas por peridos
    $("#txtperiodoinscripcionagrupada").change(function() {
        $(".desactivarC").fadeIn(500);

        ListaInscripcionAgrupadaPeriodo();
        $(".desactivarC").fadeOut(500);
    });

    //Cargar las matriculas agrupadas por periodos
    $("#txtperiodomariculaagrupada").change(function() {
        $(".desactivarC").fadeIn(500);
        ListaInscripcionAgrupadaPeriodo();
        $(".desactivarC").fadeOut(500);
    });

    $("#txtsedem").change(function() {
        var sede = $("#txtsedem").val();
        combobox('txtperiodom', 'Popeye/Estadisticas/CargarPeriodosEstadisticas?sedes=' + sede, 'Seleccione...');
        $("#txtperiodom").val('');
        $("#txtmedio").val('');
        $("#resultadoMedio").hide();

    });

    $("#txtperiodom").change(function() {
        var sedes = $("#txtsedem").val();
        var periodos = $("#txtperiodom").val();
        combobox('txtotromedio', 'Popeye/Estadisticas/CargarOtrosMediosEntrada?sedes=' + sedes + '&periodos=' + periodos, 'Seleccione un medio...');
        $("#txtmedio").val('');
        $("#resultadoMedio").hide();

    });

    $("#txtperiodoA").change(function() {
        var sedes = $("#txtsedeA").val();
        var periodos = $("#txtperiodoA").val();
        combobox('txtasesor', 'Popeye/Estadisticas/CargarAsesoresEstadistica?sedes=' + sedes + '&periodos=' + periodos, 'Seleccione opción...');
        $("#txtasesor").val('');
        $("#resultadoAsesor").hide();
    });

    $("#txtsede").change(function() {
        var sede = $("#txtsede").val();
        combobox('txtperiodo', 'Popeye/Estadisticas/CargarPeriodosEstadisticas?sedes=' + sede, 'Seleccione...');
        $("#txtperiodo").val('');
        $("#txtprograma").val('');
        $("#txthorariomatricula").val('');
        $("#resultado").hide();
    });

    $("#txtperiodo").change(function() {
        var sedes = $("#txtsede").val();
        var periodos = $("#txtperiodo").val();
        combobox('txthorariomatricula', 'Popeye/Estadisticas/CargarHorariosMatriculas?sedes=' + sedes + '&periodos=' + periodos, 'Seleccione un horario...');
        $("#sede").val('');
        $("#resultado").hide();
    });

    $("#txtprograma").change(function() {
        var sede = $("#txtsede").val();
        var periodo = $("#txtperiodo").val();
        var programa = $("#txtprograma").val();
        $("#resultado").hide();
        combobox('txthorario', 'Popeye/Estadisticas/CargarHorarioEstadisticas?sedes=' + sede + '&periodos=' + periodo + '&programas=' + programa, 'Seleccione...');
    });

});

// //funcion consulta agrupada de matriculas 
function ListaMatriculaAgrupada() {

    $("#tbl_ListaMatriculaAgrupada tbody").html('');
    $.ajax({
        url: "Popeye/Estadisticas/ListaMatriculaAgrupada",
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
                        agrupado += '<td>' + data.nombre_sede + '/' + data.nombre_horario + '/' + data.dia_horario + '</td>';
                        agrupado += '<td>' + data.totalhorario + '</td>';
                        agrupado += '</tr>';
                        //  pensum.push(data.id_modulo);
                        i++;
                        tot = parseInt(tot) + parseInt(data.totalhorario);
                    });

                } else {
                    agrupado = '<tr><td colspan="10" class="center">Sin resultados</td></tr>';
                }

                $("#tbl_ListaMatriculaAgrupada tbody").html(agrupado);
                $("#totalagrupadomatricula").html(tot);

            } else {

                $("#tbl_ListaMatriculaAgrupada tbody").html('<tr><td colspan="10" style="text-align:center">¡No se encontraron estudiantes matriculados!</td></tr>');

            }
        },
    });

}
//funcion inscripciones agrupadas

function ListaInscripcionAgrupada() {
    $("#tbl_ListaInscripcionAgrupada tbody").html('');

    $.ajax({
        url: "Popeye/Estadisticas/ListaInscripcionAgrupada",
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
                        agrupado += '<td>' + data.nombre_sede + '/' + data.nombre_horario + '/' + data.dia_horario + '</td>';
                        agrupado += '<td>' + data.totalhorario + '</td>';
                        agrupado += '</tr>';
                        //  pensum.push(data.id_modulo);
                        i++;
                        tot = parseInt(tot) + parseInt(data.totalhorario);
                    });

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

//funcion para listar inscripcion agrupadas por periosos

function ListaInscripcionAgrupadaPeriodo() {
    var txtperiodoinscripcionagrupada = $("#txtperiodoinscripcionagrupada").val();
    $("#tbl_ListaInscripcionAgrupada tbody").html('');
    $.ajax({

        url: "Popeye/Estadisticas/ListaInscripcionAgrupadaPeriodo",
        type: "POST",
        data: {
            'txtperiodoinscripcionagrupada': txtperiodoinscripcionagrupada,
        },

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
                        agrupado += '<td>' + data.nombre_sede + '/' + data.nombre_horario + '/' + data.dia_horario + '</td>';
                        agrupado += '<td>' + data.totalhorario + '</td>';
                        agrupado += '</tr>';
                        //  pensum.push(data.id_modulo);
                        i++;
                        tot = parseInt(tot) + parseInt(data.totalhorario);
                    });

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

//lista de matriculas personalizadas
function listarmatriculados() {
    var txtsede = $("#txtsede").val();
    var txtperiodo = $("#txtperiodo").val();
    var txthorariomatricula = $("#txthorariomatricula").val();

    if ($.trim(txtsede) == '') {
        toastr.error("Debe seleccionar la sede.");
        $("#txtsede").focus();

    } else if ($.trim(txtperiodo) == '') {
        toastr.error("Seelccione périodo.");
        $("#txtperiodo").focus();

    } else if ($.trim(txthorariomatricula) == '') {
        toastr.error("Seleccione horario.");
        $("#txthorariomatricula").focus();

    } else {
        $(".desactivarC").fadeIn(500);
        $("#resultado").show();
        $.ajax({
            url: "Popeye/Estadisticas/ConsultaMatriculas",
            type: "POST",
            data: {
                'txtsede': $("#txtsede").val(),
                'txtperiodo': $("#txtperiodo").val(),
                'txthorariomatricula': $("#txthorariomatricula").val(),
            },
            dataType: "JSON",
            success: function(json) {
                if (json.success == true) {

                    $("#tbl_matricula tbody").html('<tr><td colspan="7" class="center">Cargado...</td></tr>');
                    matricula = '';
                    var i = 1;

                    if (json.matricula.length != 0) {
                        $.each(json.matricula, function(key, data) {
                            matricula += '<tr>';
                            matricula += '<td>' + i + '</td>';
                            matricula += '<td>' + data.identificacion + '</td>';
                            matricula += '<td>' + data.apellido_estudiante + '' + data.nombre_estudiante + '</td>';
                            matricula += '<td>' + data.nombre_programa + '</td>';
                            matricula += '<td>' + data.nombre_sede + '/' + data.nombre_horario + '/' + data.dia_horario + '</td > ';
                            matricula += '<td>' + data.periodo + '</td>';
                            matricula += '</tr>';
                            //  pensum.push(data.id_modulo);
                            i++;

                        });

                    } else {
                        matricula = '<tr><td colspan="8" class="center">Sin resultados</td></tr>';
                    }
                    $("#tbl_matricula tbody").html(matricula);
                    $("#totalestudiante").html(i - 1);
                } else {
                    $("#tbl_matricula tbody").html('<tr><td colspan="8" style="text-align:center">¡No se encontraron estudiantes matriculados!</td></tr>');
                }
                $(".desactivarC").fadeOut(500);
            },
        });
    }
}

//lista de matriculas agrupadas por el periodo

//******LISTA DE INSCRIPCIONES POR OTROS MEDIOS DE NETRADA *****************

function listarInscripcionesOtros() {
    var txtsedem = $("#txtsedem").val();
    var txtperiodom = $("#txtperiodom").val();
    var txtotromedio = $("#txtotromedio").val();

    if ($.trim(txtsedem) == '') {
        toastr.error("Debe seleccionar la sede.");
        $("#txtsedem").focus();

    } else if ($.trim(txtperiodom) == '') {
        toastr.error("Seelccione périodo.");
        $("#txtperiodom").focus();

    } else if ($.trim(txtotromedio) == '') {
        toastr.error("Seleccione medio entrada.");
        $("#txtotromedio").focus();

    } else {
        $(".desactivarC").fadeIn(500);
        $("#resultadoMedio").show();
        $.ajax({
            url: "Popeye/Estadisticas/ListarInscritosPorOtrosMedios",
            type: "POST",
            data: {
                'txtsedem': $("#txtsedem").val(),
                'txtperiodom': $("#txtperiodom").val(),
                'txtotromedio': $("#txtotromedio").val()
            },
            dataType: "JSON",
            success: function(json) {
                if (json.success == true) {

                    $("#tbl_inscripciones_otros tbody").html('<tr><td colspan="7" class="center">Cargado...</td></tr>');
                    matricula = '';
                    estado = '';
                    var i = 1;

                    if (json.matricula.length != 0) {
                        $.each(json.matricula, function(key, data) {

                            if (data.valor_registro == '1') {

                            } else {

                            }
                            matricula += '<tr>';
                            matricula += '<td>' + i + '</td>';
                            matricula += '<td>' + data.identificacion + '</td>';
                            matricula += '<td>' + data.apellido_estudiante + ' ' + data.nombre_estudiante + '</td>';
                            matricula += '<td>' + data.nombre_programa + '</td>';
                            matricula += '<td>' + data.nombre_sede + '/' + data.nombre_horario + '/' + data.dia_horario + '</td>';
                            matricula += '<td>' + data.periodo + '</td>';
                            matricula += '<td>' + data.estado_registro + '</td>';
                            matricula += '<td>' + data.nombre_actividad + '</td>';
                            matricula += '</tr>';
                            //  pensum.push(data.id_modulo);
                            i++;

                        });

                    } else {
                        matricula = '<tr><td colspan="10" class="center">Sin resultados</td></tr>';
                    }
                    $("#tbl_inscripciones_otros tbody").html(matricula);
                    $("#totalestudiante").html(i - 1);
                } else {
                    $("#tbl_inscripciones_otros tbody").html('<tr><td colspan="10" style="text-align:center">¡No se encontraron estudiantes matriculados!</td></tr>');
                }
                $(".desactivarC").fadeOut(500);
            },
        });
    }
}

///******listas de inscripciones por medio de asesores ******////

function ListarInscritosPorAsesor() {
    var txtsedeA = $("#txtsedeA").val();
    var txtperiodoA = $("#txtperiodoA").val();

    if ($.trim(txtsedeA) == '') {
        toastr.error("Debe seleccionar la sede.");
        $("#txtsedeA").focus();

    } else if ($.trim(txtperiodoA) == '') {
        toastr.error("Seelccione périodo.");
        $("#txtperiodoA").focus();

    } else {
        $(".desactivarC").fadeIn(500);
        $("#resultadoAsesor").show();
        $.ajax({
            url: "Popeye/Estadisticas/ListarInscritosPorAsesor",
            type: "POST",
            data: {
                'txtsedeA': $("#txtsedeA").val(),
                'txtperiodoA': $("#txtperiodoA").val(),
                'txtasesor': $("#txtasesor").val(),
            },
            dataType: "JSON",
            success: function(json) {
                if (json.success == true) {

                    $("#tbl_inscripciones_asesor tbody").html('<tr><td colspan="10" class="center">Cargado...</td></tr>');
                    matricula = '';
                    var i = 1;

                    if (json.matricula.length != 0) {
                        $.each(json.matricula, function(key, data) {
                            matricula += '<tr>';
                            matricula += '<td>' + i + '</td>';
                            matricula += '<td>' + data.identificacion + '</td>';
                            matricula += '<td>' + data.apellido_estudiante + ' ' + data.nombre_estudiante + '</td>';
                            matricula += '<td>' + data.nombre_programa + '</td>';
                            matricula += '<td>' + data.nombre_sede + '/' + data.nombre_horario + '/' + data.dia_horario + '</td>';
                            matricula += '<td>' + data.periodo + '</td>';
                            matricula += '<td>' + data.estado_registro + '</td>';
                            matricula += '<td>' + data.nombres_usuario + '</td>';
                            matricula += '</tr>';
                            //  pensum.push(data.id_modulo);
                            i++;

                        });

                    } else {
                        matricula = '<tr><td colspan="10" class="center">Sin resultados</td></tr>';
                    }
                    $("#tbl_inscripciones_asesor tbody").html(matricula);
                    $("#totalestudiante").html(i - 1);
                } else {
                    $("#tbl_inscripciones_asesor tbody").html('<tr><td colspan="10" style="text-align:center">¡No se encontraron estudiantes registrados!</td></tr>');
                }
                $(".desactivarC").fadeOut(500);
            },
        });
    }
}

/* //***fcuncion para listar las matriculas */
/* function ListaMatriculaAgrupada() {
    var sum = 0;
    $('#tbl_ListaMatriculaAgrupada').dataTable({
        ajax: "Popeye/Estadisticas/ListaMatriculaAgrupada",
        "aoColumnDefs": [{
            "aTargets": [0]
        }],
        responsive: true,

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

        responsive: true,

        "searching": true,
        "paging": true,
        "aaSorting": [
            [0, 'asc']
        ],
        "aLengthMenu": [
            [20, 25, 30, 35, -1],
            [20, 25, 30, 35, "Todos"] // change per page values here
        ],
        "columns": [ //agregar configuraciones a cada una de las columnas de las tablas
            {}, //column 1
            { "class": "center", "orderable": false }, //column 1
            { "class": "center", "orderable": false }, //column 2
            { "class": "center", "orderable": false }, //column 3
            { "class": "center", "orderable": false }, //column 4

        ],
        initComplete: function(oSettings, json) {
            // $('[data-rel="tooltip"]').tooltip(); 
        },
        "iDisplayLength": 20,

    });

} */