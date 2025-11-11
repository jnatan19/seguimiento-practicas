$(document).ready(function () {
    EstudianteSinCurso();
    combobox('Fnperiodoinicio', 'GranPa/Amdcurso/CargarPeriodoMoverEstudiantes', 'Seleccione..');

    $("#btn_plan_nuevo").click(function () {
        $(".desactivarC").fadeIn(500);
        CompararModulosNuevos();
        $('.tab-pane a[href="#FMop3"]').tab('show');
        $('.tab-pane a[href="#Fnop1"]').tab('show');

        var Fmcoincidencia = $("#Fncoincidencias").val();
        var Fmlonfilas = $("#tbl_ultimo_modulo_buscar_nuevo").find('tbody tr').length; //tabla de modulos programados
        var Fmnombrecurso = $('select[name="Fncursobuscar"] option:selected').text()
        if (Fmlonfilas == 1) { Fmlonfilas = 0 } else { Fmlonfilas = Fmlonfilas - 1 }

        if (Fmcoincidencia == 0) {
            mensaje("Información", "No se encontraron módulos coincidentes en el plan de estudio, selecione otro curso", "warning");
            $("#btn_mover_estudiante_nuevo").attr("disabled", "disabled");
        } else if (Fmlonfilas = 0) {
            mensaje("Información", "Hemos econtradoss " + Fmcoincidencia + " coincidencia y " + Fmlonfilas + " módulos programados en el curso destino " + " " + "(" + Fmnombrecurso + ")" + " " + " al compar el plan de estudio recuerde programar cualquiera de los módulos coincidentes en el curso " + " " + "(" + Fmnombrecurso + ")" + " " + " para asi  evitar módulos cruzados", "warning");
            $("#btn_mover_estudiante_nuevo").removeAttr("disabled");

        } else {
            var Fmlonfilas = $("#tbl_ultimo_modulo_buscar_nuevo").find('tbody tr').length;
            if (Fmlonfilas == 1) { Fmlonfilas = 0 } else { Fmlonfilas = Fmlonfilas }
            mensaje("Información", "Hemos encontrado " + Fmcoincidencia + " coincidencia y " + Fmlonfilas + " módulos programados en el curso destinos" + " " + "(" + Fmnombrecurso + ")" + " " + "al mover el estudiante al curso validaremos si los módulos programados se cruzan con el recoord de modulos del estudiante que desea mover", "warning");
            $("#btn_mover_estudiante_nuevo").removeAttr("disabled");
        }

        $(".desactivarC").fadeOut(500);

    })

    // funcion para la carga de los curso para mover estudiantes de curso
    $("#Fnperiodoinicio").change(function () {
        $(".desactivarC").fadeIn(500);
        $("#resultado_buscar_curso_nuevo").hide();
        var Fnperiodoinicio = $("#Fnperiodoinicio").val();

        $(".desactivarC").fadeOut(500)
        combobox('Fncursobuscar', 'GranPa/Amdcurso/CargarCursosMoverEstudiantes?Fperiodoinicio=' + Fnperiodoinicio, 'Seleccione..');
        $(".desactivarC").fadeOut(500);
    });

    $("#Fncursobuscar").change(function () {
        $("#Fncoincidencias").val('');
        BuscarSedeProgramaNuevos();
        ListarEstudianteCursoNuevos();
        BuscarRecordCursoBuscarNuevos();

        $("#resultado_buscar_curso_nuevo").show();
        var Fncursocambio = $("#Fncursobuscar").val();
        $("#Fncursocambio").val(Fncursocambio);
        $("#btn_mover_estudiante_nuevo").attr("disabled", "disabled");

    });

});

//funcion hallar el ide de sede y prograna
function BuscarSedeProgramaNuevos() {

    var Fncursobuscar = $("#Fncursobuscar").val();

    $(".desactivarC").fadeIn(500);
    $.ajax({
        url: "GranPa/Amdcurso/BuscarSedeProgramaNuevos",
        type: "POST",
        data: { 'Fncursobuscar': Fncursobuscar },

        dataType: "JSON",
        success: function (response) {
            if (response.success == true) {

                var nombre_sede = response.nombre_sede;
                var nombre_programa = response.nombre_programa;
                var horario = response.horario;
                var dia = response.dia;

                $("#Fnsedecurso").val(response.sede);
                $("#Fnprogramacurso").val(response.programa);
                $("#Fnsedejornada").html(nombre_sede + ' / ' + horario + '/' + dia);
                $("#Fnsedeprograma").html(nombre_programa);

                var Fnsedecurso = $("#Fnsedecurso").val();
                var Fnprogramacurso = $("#Fnprogramacurso").val();

                $.ajax({
                    url: "GranPa/Amdcurso/CargarPensumNuevosEstudiantesBuscar",
                    type: "POST",
                    data: {
                        'Fnsedecurso': Fnsedecurso,
                        'Fnprogramacurso': Fnprogramacurso,
                    },
                    dataType: "JSON",
                    success: function (json) {
                        if (json.success == true) {

                            $("#tbl_plan_buscar_estudiantes_nuevos tbody").html('<tr><td colspan="3" class="center">Cargado...</td></tr>');
                            pensum = '';
                            var i = 1;

                            if (json.pensum.length != 0) {
                                $.each(json.pensum, function (key, data) {
                                    pensum += '<tr>';
                                    pensum += '<td>' + data.id_modulo + '</td>';
                                    pensum += '<td>' + data.nombre_modulo + '</td>';
                                    pensum += '<td>' + data.int_horas_pensum + '</td>';
                                    pensum += '</tr>';
                                    i++;
                                });

                            } else {
                                pensum = '<tr><td colspan="3" class="center">Sin resultados</td></tr>';
                            }
                            $("#tbl_plan_buscar_estudiantes_nuevos tbody").html(pensum);
                        } else {
                            $("#tbl_plan_buscar_estudiantes_nuevos tbody").html('<tr><td colspan="4" style="text-align:center">' + json.mensaje + '</td></tr>');
                        }
                    },
                });
                $(".desactivarC").fadeOut(500);
            }
        }
    });
}

//funcion para cargar los modulos del plan de estudio del grupo seleccionado
function CargarPensumNuevosEstudiantes() {
    var Fnidsede = $("#Fnidsede").val();
    var Fnidprograma = $("#Fnidprograma").val();
    $.ajax({
        url: "GranPa/Amdcurso/CargarPensumNuevosEstudiantes",
        type: "POST",
        data: {
            'Fnidsede': Fnidsede,
            'Fnidprograma': Fnidprograma,
        },
        dataType: "JSON",
        success: function (json) {
            if (json.success == true) {

                $("#tbl_plan_estudio_estudiante_nuevo tbody").html('<tr><td colspan="3" class="center">Cargado...</td></tr>');
                pensum = '';

                if (json.pensum.length != 0) {
                    $.each(json.pensum, function (key, data) {
                        pensum += '<tr>';
                        pensum += '<td>' + data.id_pensum_modulofk + '</td>';
                        pensum += '<td>' + data.nombre_modulo + '</td>';
                        pensum += '<td>' + data.int_horas_pensum + '</td>';
                        pensum += '</tr>';
                    });

                } else {
                    pensum = '<tr><td colspan="3" class="center">Sin resultados</td></tr>';
                }
                $("#tbl_plan_estudio_estudiante_nuevo tbody").html(pensum);
            } else {
                $("#tbl_plan_estudio_estudiante_nuevo tbody").html('<tr><td colspan="3" style="text-align:center">' + json.mensaje + '</td></tr>');
            }
        },
    });

}

//funcion para la carga de modulos de estudiantes cruzados
function CargarRecordModulosEstudianteNuevos() {
    var Fnidestudiante = $("#Fnidestudiante").val();
    var Fnidprograma = $("#Fnidprograma").val();
    $("#tbl_record_modulo_estudiante_nuevos tbody").html('');
    $.ajax({
        url: "GranPa/Amdcurso/CargarRecordModulosEstudianteNuevos",
        type: "POST",
        data: {
            'Fnidestudiante': Fnidestudiante,
            'Fnidprograma': Fnidprograma,

        },
        dataType: "JSON",
        success: function (json) {
            if (json.success == true) {
                $("#tbl_record_modulo_estudiante_nuevos tbody").html('<tr><td colspan="4" class="center">Cargado...</td></tr>');

                lista = '';
                if (json.lista.length != 0) {
                    $.each(json.lista, function (key, data) {

                        lista += '<tr>';
                        lista += '<td>' + data.id_modulo_cargafk + '</td>';
                        lista += '<td>' + data.nombre_modulo + '</td>';
                        lista += '<td>' + data.periodo + '</td>';
                        lista += '<td>' + data.codigo_curso + '</td>';
                        lista += '</tr>';
                    });

                } else {
                    lista = '<tr><td colspan="4" class="center">Sin resultados</td></tr>';
                }
                $("#tbl_record_modulo_estudiante_nuevos tbody").html(lista);
            } else {
                $("#tbl_record_modulo_estudiante_nuevos tbody").html('<tr><td colspan="4" style="text-align:center">' + json.mensaje + '</td></tr>');

            }
        },
    });
}
//funcion para lista los estudiantes del curso buscado

function ListarEstudianteCursoNuevos() {
    var Fncursobuscar = $("#Fncursobuscar").val();

    $("#tbl_estudiantes_buscar_nuevos tbody").html('');
    $.ajax({
        url: "GranPa/Amdcurso/ListarEstudianteCursoNuevos",
        type: "POST",
        data: { 'Fncursobuscar': Fncursobuscar, },
        dataType: "JSON",
        success: function (json) {
            if (json.success === true) {

                $("#tbl_estudiantes_buscar_nuevos tbody").html('<tr><td colspan="5" class="center">Cargado...</td></tr>');
                lista = '';
                var j = 1;

                if (json.lista.length !== 0) {
                    $.each(json.lista, function (key, data) {
                        lista += '<tr>';
                        lista += '<td>' + j + '</td>';
                        lista += '<td>' + data.identificacion + '</td>';
                        lista += '<td>' + data.apellido_estudiante + ' ' + data.nombre_estudiante + '</td>';
                        lista += '<td>' + data.periodo + '</td>';
                        lista += '</tr>';
                        j++;
                        $("#Fnidhorariobuscar").val(data.id_horario_inscripcionfk);
                    });

                } else {
                    lista = '<tr><td colspan="5" class="center">Sin resultados</td></tr>';
                    $("#tbl_estudiantes_buscar_nuevos tbody").html('');

                }
                $("#tbl_estudiantes_buscar_nuevos tbody").html(lista);

            } else {
                $("#tbl_estudiantes_buscar_nuevos tbody").html('<tr><td colspan="5" style="text-align:center">¡No se encontraron estudiantes matriculados en el curso !</td></tr>');

            }
        },
    });
}

//funcion para cargar los ultimos módulos programados 
function BuscarRecordCursoBuscarNuevos() {
    var Fncursobuscar = $("#Fncursobuscar").val();
    $("#tbl_ultimo_modulo_buscar_nuevo tbody").html('');
    $.ajax({
        url: "GranPa/Amdcurso/BuscarRecordCursoBuscarNuevos",
        type: "POST",
        data: {
            'Fncursobuscar': Fncursobuscar,

        },
        dataType: "JSON",
        success: function (json) {
            if (json.success == true) {

                $("#tbl_ultimo_modulo_buscar_nuevo tbody").html('<tr><td colspan="3" class="center">Cargado...</td></tr>');
                lista = '';
                if (json.lista.length != 0) {
                    $.each(json.lista, function (key, data) {
                        lista += '<tr>';
                        lista += '<td>' + data.id_modulo + '</td>';
                        lista += '<td>' + data.nombre_modulo + '</td>';
                        lista += '<td>' + data.periodo + '</td>';
                        lista += '</tr>';

                    });

                } else {
                    lista = '<tr><td colspan="3" class="center">Sin resultados</td></tr>';
                }
                $("#tbl_ultimo_modulo_buscar_nuevo tbody").html(lista);
            } else {
                $("#tbl_ultimo_modulo_buscar_nuevo tbody").html('<tr><td colspan="4" style="text-align:center">' + json.mensaje + '</td></tr>');
            }
        },
    });
}

//funcion para comparar los modulos del los estudiantes cruzados
function CompararModulosNuevos() {
    arrayexterno.splice(0, arrayexterno.length);
    var Fmcoincidencias_modulos = 0;
    $('#tbl_plan_estudio_estudiante_nuevo tbody tr').each(function () {
        var idp = $(this).find('td').eq(0).text();

        $('#tbl_plan_buscar_estudiantes_nuevos tbody tr').each(function () {
            if (idp == $(this).find('td').eq(0).text()) {
                $(this).css({ "background-color": "#7FB3D5" });
                Fmcoincidencias_modulos++;
            }

        });

    });
    $('#tbl_plan_buscar_estudiantes_nuevos tbody tr').each(function () {
        var idm = $(this).find('td').eq(0).text();

        $('#tbl_plan_estudio_estudiante_nuevo tbody tr').each(function () {
            if (idm == $(this).find('td').eq(0).text())
                $(this).css({ "background-color": "#7FB3D5" });

            arrayexterno.push({ 'id': ($(this).find('td').eq(0).text()), 'modulo': ($(this).find('td').eq(1).text()) });
        });

    });
    $("#Fncoincidencias").val(Fmcoincidencias_modulos);

}

//funcion para la mover el estudiante al curso validado
function MoverEstudianteNuevo() {
    //valida si el curso tiene un modulo programado en el periodo de inicio del estudainte
    ValidarMavimientoEstudiante();
    CompararModulosVistosNuevos(); // comapara los planes de estudios hallando los modulos comun

}

//funcion para la comparacion de modulos vistos cruzados
var arrayinterno = [];
var arrayexterno = [];
//funcion para comparar los modulos vistos del estudiante con los programados
function CompararModulosVistosNuevos() {

    arrayinterno.splice(0, arrayinterno.length);
    var coincidencias_vistos = 0; //contador para conocer la cantidad de los modulos vistos vs el plan de estudio
    var recormoduloestudiante = 0;
    var coincidencias_programados = 0; // contado para conocer la cantidad de modulos vistos vs lo programado
    var filasp = $("#tbl_ultimo_modulo_buscar_nuevo").find('tbody tr').length;
    var filasv = $("#tbl_record_modulo_estudiante_nuevos").find('tbody tr').length;
    var filasmodulosvisto = 0;
    var filasmodulosprogramados = 0;
    if (filasp == 1) { filasmodulosprogramados = 0 } else { filasmodulosprogramados = filasp }
    if (filasv == 1) { filasmodulosvisto = 0 } else { filasmodulosvisto = filasv }

    $('#tbl_plan_estudio_estudiante_nuevo tbody tr').each(function () { //tabla de modulos pensum estudiante a mover
        var idp = $(this).find('td').eq(0).text();

        $('#tbl_ultimo_modulo_buscar_nuevo tbody tr').each(function () { //tabla de modulos visto por el estudiante
            if (idp == $(this).find('td').eq(0).text()) {
                $(this).css({ "background-color": "#7FB3D5" });
                coincidencias_programados++;
            }
        });
    });

    $('#tbl_plan_buscar_estudiantes_nuevos tbody tr').each(function () { //tabla de modulos pensum estudiante a mover
        var idbuscar = $(this).find('td').eq(0).text();

        $('#tbl_record_modulo_estudiante_nuevos tbody tr').each(function () { //tabla de modulos visto por el estudiante
            if (idbuscar == $(this).find('td').eq(0).text()) {
                $(this).css({ "background-color": "#7FB3D5" });
                recormoduloestudiante++;
            }
        });
    });

    if (filasmodulosvisto > filasmodulosprogramados) {

        $('#tbl_record_modulo_estudiante_nuevos tbody tr').each(function () { //tabla de modulos programados
            var idp = $(this).find('td').eq(0).text();
            $('#tbl_record_modulo_estudiante_nuevos tbody tr').each(function () { //tabla de modulos visto por el estudiante
                if (idp == $(this).find('td').eq(0).text()) {
                    $(this).css({ "background-color": "#7FB3D5" });
                    coincidencias_vistos++;
                    arrayinterno.push({ 'id': ($(this).find('td').eq(0).text()), 'modulo': ($(this).find('td').eq(1).text()) });
                }
            });
        });

    } else {

        $('#tbl_ultimo_modulo_buscar_nuevo tbody tr').each(function () { //tabla de modulos programados
            var idp = $(this).find('td').eq(0).text();
            $('#tbl_record_modulo_estudiante_nuevos tbody tr').each(function () { //tabla de modulos visto por el estudiante
                if (idp == $(this).find('td').eq(0).text()) {
                    $(this).css({ "background-color": "#7FB3D5" });
                    coincidencias_vistos++;
                }
            });
        });

    }

    var coincidencia_pensum_estudiante = $("#Fncoincidencias").val();

    if (coincidencias_programados == coincidencia_pensum_estudiante) {
        mensaje("Información", "No es posible mover el estudiante al curso seleccionado, los módulos que el estudiante puede ver se encuentran en el record del curso, debe seleccionar un curso diferente", "warning");
        $("#btn_mover_estudiante_nuevo").attr("disabled", "disabled");
    } else if (coincidencias_vistos == coincidencias_programados && coincidencias_vistos != 0) {
        mensaje("Información", "No es posible mover el estudiante al curso seleccionado, el estudiantes presenta en su record de módulos vistos en las coincidncias en contradas en el record de módulo del curso al comprar el plan de estudio", "warning");
        $("#btn_mover_estudiante_nuevo").attr("disabled", "disabled");
    } else if (recormoduloestudiante == coincidencia_pensum_estudiante) {
        mensaje("Información", "No es posible mover el estudiante al curso seleccionado, el estudiantes presenta en su record de módulos vistos en las coincidencias encontradas al comparar el plan de estudio", "warning");
        $("#btn_mover_estudiante_nuevo").attr("disabled", "disabled");
    } else {

        $('.tab-pane a[href="#FMop3"]').tab('show');
        $('.tab-pane a[href="#Fnop2"]').tab('show');

        var idestudiante = $("#Fnidestudiante").val();
        var idcurso = $("#Fncursobuscar").val();
        var idprograma = $("#Fnprogramacurso").val();
        //enviar variables al modal
        $("#Fnestudiantemover").val(idestudiante);
        $("#Fncursomover").val(idcurso);
        $("#Fnprogramamover").val(idprograma);

        $("#MensajeConfirmacionMover").html('¿Desea Mover el estudiante al curso seleccionado?');
        $("#ModalMoverEstudianteNuevo").modal("show");
    }

}



//funcion para guardar el movimiento del estudiaante nuavo a un curso diferente
function GuardarMoverEstudianteNuevo() {
    var Fnestudiantemover = $("#Fnestudiantemover").val();
    var Fncursomover = $("#Fncursomover").val();
    var Fnprogramamover = $("#Fnprogramamover").val();
    var Fnencontrado = $("#Fnencontrado").val();
    var Fnidcarga = $("#Fnidcarga").val();
    var Fniddocente = $("#Fniddocente").val();
    var Fniddocente = $("#Fniddocente").val();
    var Fnidmodulo = $("#Fnidmodulo").val();
    var Fnidperiodo = $("#Fnidperiodo").val();
    var Fnidprograma = $("#Fnidprograma").val();
    var Fnidsede = $("#Fnidsede").val();

    $(".desactivarC").fadeIn(500);
    if (Fnencontrado == 1) {
        $.ajax({
            url: "GranPa/Amdcurso/GuardarMoverEstudianteNuevo",
            type: "POST",
            data: {
                'Fnestudiantemover': Fnestudiantemover,
                'Fncursomover': Fncursomover,
                'Fnprogramamover': Fnprogramamover,
                'Fnidcarga': Fnidcarga,
                'Fniddocente': Fniddocente,
                'Fnidmodulo': Fnidmodulo,
                'Fnidperiodo': Fnidperiodo,
                'Fnidprograma': Fnidprograma,
                'Fnidsede': Fnidsede,
                'Fnencontrado': Fnencontrado,

            },
            dataType: "JSON",
            success: function (response) {
                if (response.success == true) {
                    $("#ModalMoverEstudianteNuevo").modal("hide");
                    $("#resultado_estudiantes_nuevos").show();
                    toastr.success(response.mensaje);
                } else {
                    mensaje("¡Advertencia!", response.mensaje, "warning");
                }
                $(".desactivarC").fadeOut(500);
            }
        });
    } else {
        $.ajax({
            url: "GranPa/Amdcurso/GuardarMoverEstudianteNuevo",
            type: "POST",
            data: {
                'Fnestudiantemover': Fnestudiantemover,
                'Fncursomover': Fncursomover,
                'Fnprogramamover': Fnprogramamover,
                'Fnencontrado': Fnencontrado,

            },
            dataType: "JSON",
            success: function (response) {
                if (response.success == true) {
                    $("#ModalMoverEstudianteNuevo").modal("hide");
                    $("#resultado_estudiantes_nuevos").show();
                    toastr.success(response.mensaje);
                } else {
                    mensaje("¡Advertencia!", response.mensaje, "warning");
                }
                $(".desactivarC").fadeOut(500);
            }
        });

    }
    EstudianteSinCurso();

}



//funcion para activar la venta para mover estudaintes nuevos
function ModalMoverEstudianteNuevo(idestudiante, programa) {
    $("#Fnidestudiante").val(idestudiante);
    combobox('curso_destino', 'GranPa/Amdcurso/listarCursosPorPrograma?programa=' + programa, 'Seleccione curso');
    $("#modalAsignarCursoAEstudiante").modal("show");
    $("#div_info").hide();
}

$("#curso_destino").change(() => {
    var curso_destino = $("#curso_destino").val();
    if (curso_destino != '') {
        $.ajax({
            url: "GranPa/Amdcurso/verInfoCurso",
            type: "POST",
            data: {
                'curso_destino': curso_destino
            },
            dataType: "JSON",
            success: function (response) {
                if (response.success) {
                    $("#periodo_curso").html(response.datos.periodo);
                    $("#horario_curso").html(response.datos.nombre_horario + ' - ' + response.datos.dia_horario + ' (' + response.datos.nombre_sede + ')');
                    $("#docente_curso").html(response.datos.nombre_docente + ' ' + response.datos.apellido_docente);
                    $("#div_info").show();
                }
            }
        });
    } else {
        $("#div_info").hide();
    }

})

//funcion para volver a la lista de estudiantes nuevos
function VolverListaEstudiantesNuevos() {
    $(".desactivarC").fadeIn(500);
    $("#resultado_estudiantes_nuevos").show();
    $(".desactivarC").fadeOut(500);

}

//funcion validar activar matricula
function ValidarActivarMatricula() {
    var Activarperiodo = $("#Activarperiodo").val();
    var Activarcurso = $("#Activarcurso").val();

    $.ajax({
        url: "GranPa/Amdcurso/ValidarActivarMatricula",
        type: "POST",
        data: {
            'Activarperiodo': Activarperiodo,
            'Activarcurso': Activarcurso,
        },
        dataType: "JSON",
        success: function (response) {

            if (response.success == true) {

                $("#Aidcarga").val(response.carga);
                $("#Aiddocente").val(response.docente);
                $("#Aidmodulo").val(response.modulo);
                $("#Aencontrado").val(response.encontrado);
            } else {
                $("#Aencontrado").val(response.encontrado);
            }

        }
    });
}

///funcion para validar movimiento estudiante a un curso diferenete

//funcion validar activar matricula
function ValidarMavimientoEstudiante() {
    var Fnidperiodo = $("#Fnidperiodo").val();
    var Fncursobuscar = $("#Fncursobuscar").val();

    $.ajax({
        url: "GranPa/Amdcurso/ValidarMavimientoEstudiante",
        type: "POST",
        data: {
            'Fnidperiodo': Fnidperiodo,
            'Fncursobuscar': Fncursobuscar,
        },
        dataType: "JSON",
        success: function (response) {

            if (response.success == true) {

                $("#Fnidcarga").val(response.carga);
                $("#Fiddocente").val(response.docente);
                $("#Fnidmodulo").val(response.modulo);
                $("#Fniddocente").val(response.docente);
                $("#Fnencontrado").val(response.encontrado);

                //  creando variables para validar el modulo programado
                var Fnidmodulo = $("#Fnidmodulo").val();
                var Fnidprograma = $("#Fnidprograma").val();
                var Fnidsede = $("#Fnidsede").val();
                var Fnencontrado = $("#Fnencontrado").val();

                if (Fnencontrado == 1) {
                    $.ajax({
                        url: "GranPa/Amdcurso/ValidarModuloValidoMoverEstudiante",
                        type: "POST",
                        data: {
                            'Fnidmodulo': Fnidmodulo,
                            'Fnidprograma': Fnidprograma,
                            'Fnidsede': Fnidsede,
                        },
                        dataType: "JSON",
                        success: function (response) {

                            if (response.success == true) {
                                toastr.success(response.mensaje);

                            } else {
                                $("#ModalMoverEstudianteNuevo").modal("hide");
                                mensaje("¡Advertencia!", response.mensaje, "warning");
                            }

                        }
                    });

                }

            } else {
                $("#Fnencontrado").val(response.encontrado);
            }

        }
    });
}

//funcion para listar estudiantes nuevos datatable
function EstudianteSinCurso() {
    $('#tbl_lista_estudiantes_nuevo').dataTable().fnDestroy();

    $('#tbl_lista_estudiantes_nuevo').dataTable({
        ajax: "GranPa/Amdcurso/EstudianteSinCurso",
        "aoColumnDefs": [{
            "aTargets": [0]
        }],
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

        "paging": true,
        "aLengthMenu": [
            [10, 20, 30, 40, -1],
            [10, 20, 30, 40, "Todos"] // change per page values here
        ],

        responsive: true,
        dom: 'lBfrtip',
        buttons: [{
            extend: 'excelHtml5',
            text: '<i class="fa fa-file-excel-o"></i>',
            titleAttr: 'Exportar Excel',
            className: 'btn btn-success',
        },
        {
            extend: 'csvHtml5',
            text: '<i class="fa fa-file-o"></i>',
            titleAttr: 'Exportar csv',
            className: 'btn btn-info',
        }
        ],

        "columns": [ //agregar configuraciones a cada una de las columnas de las tablas
            {}, //column 1
            { "class": "center", "orderable": true }, //column 2
            { "class": "center", "orderable": false }, //column 3
            { "class": "center", "orderable": false }, //column 4
            { "class": "center", "orderable": false }, //column 5
            { "class": "center", "orderable": false }, //column 6

        ],
        initComplete: function (oSettings, json) {
            // $('[data-rel="tooltip"]').tooltip(); 
        },
        "iDisplayLength": 20
    });
}