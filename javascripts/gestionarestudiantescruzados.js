$(document).ready(function() {
    ListarEstudiantesCruzados();

    $("#btn_plan_mover").click(function() {
        $(".desactivarC").fadeIn(500);
        CompararModulosCruzados();
        $("#btn_mover_estudiante").attr("disabled", "disabled");

        var Fmcoincidencia = $("#Fmcoincidencias").val();
        var Fmlonfilas = $("#tbl_ultimo_modulo_buscar_cruzado").find('tbody tr').length; //tabla de modulos programados
        var Fmnombrecurso = $('select[name="Fmcursobuscar"] option:selected').text()
            //   if (Fmlonfilas == 1) { Fmlonfilas = 0 } else { Fmlonfilas = Fmlonfilas - 1 }

        $('.tab-pane a[href="#FMopcion3"]').tab('show');
        $('.tab-pane a[href="#Fmopcion1"]').tab('show');

        if (Fmcoincidencia == 0) {
            mensaje("Información", "No se encontraron módulos coincidentes en el plan de estudio, selecione otro curso", "warning");
            $("#btn_mover_estudiante").attr("disabled", "disabled");

        } else if (Fmlonfilas == 0) {

            mensaje("Información", "Hemos econtrados " + Fmcoincidencia + " coincidencia y " + Fmlonfilas + " módulos programados en el curso destino " + " " + "(" + Fmnombrecurso + ")" + " " + " al comparar el plan de estudio recuerde programar cualquiera de los módulos coincidentes en el curso " + " " + "(" + Fmnombrecurso + ")" + " " + " para asi  evitar módulos cruzados", "warning");
            $("#btn_mover_estudiante").removeAttr("disabled");

        } else {
            //    var Fmlonfilas = $("#tbl_ultimo_modulo_buscar_cruzado").find('tbody tr').length;
            //   if (Fmlonfilas == 1) { Fmlonfilas = 0 } else { Fmlonfilas = Fmlonfilas }
            mensaje("Información", "Hemos encontrado " + Fmcoincidencia + " coincidencia y " + Fmlonfilas + " módulos programados en el curso destinos" + " " + "(" + Fmnombrecurso + ")" + " " + "al mover el estudiante al curso validaremos si los módulos programados se cruzan con el recoord de modulos del estudiante que desea mover", "warning");
            $("#btn_mover_estudiante").removeAttr("disabled");

        }

        $(".desactivarC").fadeOut(500);

    })

    // funcion para la carga de los curso para mover estudiantes de curso
    $("#Fmperiodoinicio").change(function() {
        $(".desactivarC").fadeIn(500);
        $("#resultado_buscar_curso_mover").hide();
        var Fmperiodoinicio = $("#Fmperiodoinicio").val();
        var Fmcurso = $("#Fmcurso").val();
        $(".desactivarC").fadeOut(500)

        combobox('Fmcursobuscar', 'Sonico/OtrasOpciones/CargarCursosMoverCruzados?Fmperiodoinicio=' + Fmperiodoinicio + '&Fmcurso=' + Fmcurso, 'Seleccione');
    });

    $("#Fmcursobuscar").change(function() {
        $(".desactivarC").fadeIn(500);
        $("#Fmcoincidencias").val('');
        $("#btn_mover_estudiante").attr("disabled", "disabled");
        BuscarSedeProgramaCruzados();
        ListarEstudianteCursoMover();
        BuscarUltimoModuloProgramadoCursoMover();
        //   CargarPensumCursoMover();
        $("#resultado_buscar_curso_mover").show();
        var Fmcursocambio = $("#Fmcursobuscar").val();
        $("#Fmcursocambio").val(Fmcursocambio);
        $(".desactivarC").fadeOut(500);

    });

});

//funcion para la carga de modal abrir grupo
function ModalMoverEstudianteCruzado(idestudiante, curso, sede, programa, horario, periodo, codigocurso, apellido, nombre, nombreprograma, nombresede, nombrehorario, diahorario, id_curso_cambio, periodocruce) {
    $(".desactivarC").fadeIn(500);
    $("#Fmidestudiante").val(idestudiante);
    $("#Fmcurso").val(curso);
    $("#Fmidsede").val(sede);
    $("#Fmidprograma").val(programa);
    $("#Fmidhorario").val(horario);
    $("#Fmidperiodo").val(periodo);
    $("#FmCodigoCurso").val(codigocurso);
    $("#Fmnombre").val(apellido + ' ' + nombre);
    $("#Fmprograma").val(nombreprograma);
    $("#Fmhorario").val(nombresede + '/' + nombrehorario + '/' + diahorario);
    $("#Fmcursocambio").val(id_curso_cambio);
    $("#Fmperiodocruce").val(periodocruce);
    $("#moverestudiantescurso").show();
    $("#moverestudiantes").hide();
    $("#resultado_buscar_curso").hide();
    $("#resultado_estudiante_cruzado").hide();
    CargarPensumMoverCruzados();
    CargarRecordModulosEstudianteCruzados();
    CargarUltimoPeriodoProgramado();
    combobox('Fmperiodoinicio', 'Sonico/OtrasOpciones/CargarPeriodoMoverEstudiantesCruzado', 'Seleccione..');

    $("#btn_mover_estudiante").attr("disabled", "disabled");
    $("#BotonesFiltro").hide();
    $(".desactivarC").fadeOut(500);

}

function VolverListaCruzados() {
    $(".desactivarC").fadeIn(500);
    $("#moverestudiantescurso").hide();
    $("#Fmperiodoinicio").val('');
    $("#Fmcursobuscar").val('');
    $("#resultado_estudiante_cruzado").show();
    $("#resultado_buscar_curso_mover").hide();
    $("#btn_mover_estudiante").attr("disabled", "disabled");
    $(".desactivarC").fadeOut(500);

}

//funcion hallar el ide de sede y prograna

function BuscarSedeProgramaCruzados() {

    var Fmcursobuscar = $("#Fmcursobuscar").val();

    $(".desactivarC").fadeIn(500);
    $.ajax({
        url: "Sonico/OtrasOpciones/BuscarSedeProgramaCruzados",
        type: "POST",
        data: { 'Fmcursobuscar': Fmcursobuscar },

        dataType: "JSON",
        success: function(response) {
            if (response.success == true) {

                var nombre_sede = response.nombre_sede;
                var nombre_programa = response.nombre_programa;
                var horario = response.horario;
                var dia = response.dia;

                $("#Fmsedecurso").val(response.sede);
                $("#Fmprogramacurso").val(response.programa);
                $("#Fmsedejornada").html(nombre_sede + ' / ' + horario + '/' + dia);
                $("#Fmsedeprograma").html(nombre_programa);

                var Fmsedecurso = $("#Fmsedecurso").val();
                var Fmprogramacurso = $("#Fmprogramacurso").val();

                $.ajax({
                    url: "Sonico/OtrasOpciones/CargarPensumCursoMover",
                    type: "POST",
                    data: {
                        'Fmsedecurso': Fmsedecurso,
                        'Fmprogramacurso': Fmprogramacurso,
                    },
                    dataType: "JSON",
                    success: function(json) {
                        if (json.success == true) {

                            $("#tbl_plan_buscar_cruzados tbody").html('<tr><td colspan="3" class="center">Cargado...</td></tr>');
                            pensum = '';
                            var i = 1;

                            if (json.pensum.length != 0) {
                                $.each(json.pensum, function(key, data) {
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
                            $("#tbl_plan_buscar_cruzados tbody").html(pensum);
                        } else {
                            $("#tbl_plan_buscar_cruzados tbody").html('<tr><td colspan="4" style="text-align:center">' + json.mensaje + '</td></tr>');
                        }
                    },
                });
                $(".desactivarC").fadeOut(500);
            }
        }
    });
}

//funcion cargar pensum estudiantes cruzados
//funcion para cargar los modulos del plan de estudio del grupo seleccionado
function CargarPensumMoverCruzados() {
    var Fmidsede = $("#Fmidsede").val();
    var Fmidprograma = $("#Fmidprograma").val();
    $.ajax({
        url: "Sonico/OtrasOpciones/CargarPensumMoverCruzados",
        type: "POST",
        data: {
            'Fmidsede': Fmidsede,
            'Fmidprograma': Fmidprograma,
        },
        dataType: "JSON",
        success: function(json) {
            if (json.success == true) {

                $("#tbl_plan_estudio_cruzados tbody").html('<tr><td colspan="3" class="center">Cargado...</td></tr>');
                pensum = '';

                if (json.pensum.length != 0) {
                    $.each(json.pensum, function(key, data) {
                        pensum += '<tr>';
                        pensum += '<td>' + data.id_pensum_modulofk + '</td>';
                        pensum += '<td>' + data.nombre_modulo + '</td>';
                        pensum += '<td>' + data.int_horas_pensum + '</td>';
                        pensum += '</tr>';
                    });

                } else {
                    pensum = '<tr><td colspan="3" class="center">Sin resultados</td></tr>';
                }
                $("#tbl_plan_estudio_cruzados tbody").html(pensum);
            } else {
                $("#tbl_plan_estudio_cruzados tbody").html('<tr><td colspan="3" style="text-align:center">' + json.mensaje + '</td></tr>');
            }
        },
    });

}

//funcion para la carga de modulos de estudiantes cruzados
function CargarRecordModulosEstudianteCruzados() {
    var Fmidestudiante = $("#Fmidestudiante").val();
    var Fmidprograma = $("#Fmidprograma").val();
    $("#tbl_record_modulo_estudiante_cruzados tbody").html('');
    $.ajax({
        url: "Sonico/OtrasOpciones/CargarRecordModulosEstudianteCruzados",
        type: "POST",
        data: {
            'Fmidestudiante': Fmidestudiante,
            'Fmidprograma': Fmidprograma,
        },
        dataType: "JSON",
        success: function(json) {
            if (json.success == true) {
                $("#tbl_record_modulo_estudiante_cruzados tbody").html('<tr><td colspan="4" class="center">Cargado...</td></tr>');

                lista = '';
                var j = 0;
                if (json.lista.length != 0) {
                    $.each(json.lista, function(key, data) {

                        lista += '<tr>';
                        lista += '<td>' + data.id_modulo_cargafk + '</td>';
                        lista += '<td>' + data.nombre_modulo + '</td>';
                        lista += '<td>' + data.periodo + '</td>';
                        lista += '<td>' + data.codigo_curso + '</td>';
                        lista += '</tr>';
                        j++;
                    });
                    $("#RecordVisto").val(j);

                } else {
                    lista = '<tr><td colspan="4" class="center">Sin resultados</td></tr>';
                }
                $("#tbl_record_modulo_estudiante_cruzados tbody").html(lista);
            } else {
                //    $("#tbl_record_modulo_estudiante_cruzados tbody").html('<tr><td colspan="4" style="text-align:center">' + json.mensaje + '</td></tr>');
                $("#RecordVisto").val('0');
            }
        },
    });
}
//funcion para lista los estudiantes del curso buscado

function ListarEstudianteCursoMover() {
    var Fmcursobuscar = $("#Fmcursobuscar").val();

    $("#tbl_estudiantes_buscar_cruzado tbody").html('');
    $.ajax({
        url: "Sonico/OtrasOpciones/ListarEstudianteCursoMover",
        type: "POST",
        data: { 'Fmcursobuscar': Fmcursobuscar, },
        dataType: "JSON",
        success: function(json) {
            if (json.success === true) {

                $("#tbl_estudiantes_buscar_cruzado tbody").html('<tr><td colspan="5" class="center">Cargado...</td></tr>');
                lista = '';
                var j = 1;

                if (json.lista.length !== 0) {
                    $.each(json.lista, function(key, data) {
                        lista += '<tr>';
                        lista += '<td>' + j + '</td>';
                        lista += '<td>' + data.identificacion + '</td>';
                        lista += '<td>' + data.apellido_estudiante + ' ' + data.nombre_estudiante + '</td>';
                        lista += '<td>' + data.periodo + '</td>';
                        lista += '</tr>';
                        j++;
                        $("#Fidhorariobuscar").val(data.id_horario_inscripcionfk);
                    });

                } else {
                    lista = '<tr><td colspan="5" class="center">Sin resultados</td></tr>';
                    $("#tbl_estudiantes_buscar_cruzado tbody").html('');

                }
                $("#tbl_estudiantes_buscar_cruzado tbody").html(lista);

            } else {
                $("#tbl_estudiantes_buscar_cruzado tbody").html('<tr><td colspan="5" style="text-align:center">¡No se encontraron estudiantes matriculados en el curso !</td></tr>');

            }
        },
    });
}

//funcion para cargar los ultimos módulos programados 
function BuscarUltimoModuloProgramadoCursoMover() {
    var Fmcursobuscar = $("#Fmcursobuscar").val();
    $("#tbl_ultimo_modulo_buscar_cruzado tbody").html('');
    $.ajax({
        url: "Sonico/OtrasOpciones/BuscarUltimoModuloProgramadoCursoMover",
        type: "POST",
        data: {
            'Fmcursobuscar': Fmcursobuscar,

        },
        dataType: "JSON",
        success: function(json) {
            if (json.success == true) {

                $("#tbl_ultimo_modulo_buscar_cruzado tbody").html('<tr><td colspan="3" class="center">Cargado...</td></tr>');
                lista = '';
                var j = 0
                if (json.lista.length != 0) {
                    $.each(json.lista, function(key, data) {
                        lista += '<tr>';
                        lista += '<td>' + data.id_modulo + '</td>';
                        lista += '<td>' + data.nombre_modulo + '</td>';
                        lista += '<td>' + data.periodo + '</td>';
                        lista += '</tr>';
                        j++;
                    });
                    $("#RecordProgramado").val(j);
                } else {
                    lista = '<tr><td colspan="3" class="center">Sin resultados</td></tr>';

                }
                $("#tbl_ultimo_modulo_buscar_cruzado tbody").html(lista);
            } else {
                //  $("#tbl_ultimo_modulo_buscar_cruzado tbody").html('<tr><td colspan="4" style="text-align:center">' + json.mensaje + '</td></tr>');
                $("#RecordProgramado").val('0');
            }
        },
    });
}

//funcion para cargar plan de estudio de curso mover curzado
/*function CargarPensumCursoMover() {
    $("#tbl_plan_buscar_cruzados tbody").html('');

    var Fmsedecurso = $("#Fmsedecurso").val();
    var Fmprogramacurso = $("#Fmprogramacurso").val();

    $.ajax({
        url: "GranPa/Amdcurso/CargarPensumCursoMover",
        type: "POST",
        data: {
            'Fmsedecurso': Fmsedecurso,
            'Fmprogramacurso': Fmprogramacurso,

        },
        dataType: "JSON",
        success: function(json) {
            if (json.success == true) {

                $("#tbl_plan_buscar_cruzados tbody").html('<tr><td colspan="3" class="center">Cargado...</td></tr>');
                pensum = '';
                var i = 1;

                if (json.pensum.length != 0) {
                    $.each(json.pensum, function(key, data) {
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
                $("#tbl_plan_buscar_cruzados tbody").html(pensum);
            } else {
                $("#tbl_plan_buscar_cruzados tbody").html('<tr><td colspan="4" style="text-align:center">' + json.mensaje + '</td></tr>');
            }
        },
    });
}*/

//funcion para comparar los modulos del los estudiantes cruzados
function CompararModulosCruzados() {
    arrayexterno.splice(0, arrayexterno.length);
    var Fmcoincidencias_modulos = 0;

    $('#tbl_plan_estudio_cruzados tbody tr').each(function() {
        var idp = $(this).find('td').eq(0).text();

        $('#tbl_plan_buscar_cruzados tbody tr').each(function() {
            if (idp == $(this).find('td').eq(0).text()) {
                $(this).css({ "background-color": "#7FB3D5" });
                Fmcoincidencias_modulos++;
            }

        });

    });

    $('#tbl_plan_buscar_cruzados tbody tr').each(function() {
        var idm = $(this).find('td').eq(0).text();

        $('#tbl_plan_estudio_cruzados tbody tr').each(function() {
            if (idm == $(this).find('td').eq(0).text())
                $(this).css({ "background-color": "#7FB3D5" });

            arrayexterno.push({ 'id': ($(this).find('td').eq(0).text()), 'modulo': ($(this).find('td').eq(1).text()) });
        });

    });
    $("#Fmcoincidencias").val(Fmcoincidencias_modulos);

}

//funcion para la mover el estudiante al curso validado
function MoverEstudianteCruzado() {
    CompararModulosVistosCruzado();
    ValidarMavimientoEstudianteCruzado();
}

//funcion para la comparacion de modulos vistos cruzados
var arrayinterno = [];
var arrayexterno = [];
//funcion para comparar los modulos vistos del estudiante con los programados
function CompararModulosVistosCruzado() {
    arrayinterno.splice(0, arrayinterno.length);
    var coincidencias_vistos = 0; //contador para conocer la cantidad de los modulos vistos vs el plan de estudio
    var recormoduloestudiante = 0;
    var coincidencias_programados = 0; // contado para conocer la cantidad de modulos vistos vs lo programado
    var filasp = $("#RecordProgramado").val();
    var filasv = $("#RecordVisto").val();
    var filasmodulosvisto = 0;
    var filasmodulosprogramados = 0;

    //***************************************** */
    if (filasp > 0) { filasmodulosprogramados = filasp; } else { filasmodulosprogramados = 0; }
    if (filasv > 0) { filasmodulosvisto = filasv; } else { filasmodulosvisto = 0; }

    $('#tbl_plan_estudio_cruzados tbody tr').each(function() { //tabla de modulos pensum estudiante a mover
        var idp = $(this).find('td').eq(0).text();

        $('#tbl_ultimo_modulo_buscar_cruzado tbody tr').each(function() { //tabla de modulos visto por el estudiante
            if (idp == $(this).find('td').eq(0).text()) {
                $(this).css({ "background-color": "#7FB3D5" });
                coincidencias_programados++;
            }
        });
    });

    $('#tbl_plan_buscar_cruzados tbody tr').each(function() { //tabla de modulos pensum estudiante a mover
        var idbuscar = $(this).find('td').eq(0).text();

        $('#tbl_record_modulo_estudiante_cruzados tbody tr').each(function() { //tabla de modulos visto por el estudiante
            if (idbuscar == $(this).find('td').eq(0).text()) {
                $(this).css({ "background-color": "#7FB3D5" });
                recormoduloestudiante++;
            }
        });
    });

    if (filasmodulosvisto > filasmodulosprogramados) {

        $('#tbl_record_modulo_estudiante_cruzados tbody tr').each(function() { //tabla de modulos programados
            var idp = $(this).find('td').eq(0).text();
            $('#tbl_ultimo_modulo_buscar_cruzado tbody tr').each(function() { //tabla de modulos visto por el estudiante
                if (idp == $(this).find('td').eq(0).text()) {
                    $(this).css({ "background-color": "#7FB3D5" });
                    coincidencias_vistos++;
                    arrayinterno.push({ 'id': ($(this).find('td').eq(0).text()), 'modulo': ($(this).find('td').eq(1).text()) });
                }
            });
        });

    } else {

        $('#tbl_ultimo_modulo_buscar_cruzado tbody tr').each(function() { //tabla de modulos programados
            var idp = $(this).find('td').eq(0).text();
            $('#tbl_record_modulo_estudiante_cruzados tbody tr').each(function() { //tabla de modulos visto por el estudiante
                if (idp == $(this).find('td').eq(0).text()) {
                    $(this).css({ "background-color": "#7FB3D5" });
                    coincidencias_vistos++;
                }
            });
        });

    }

    var coincidencia_pensum_estudiante = $("#Fmcoincidencias").val();

    if (coincidencia_pensum_estudiante == coincidencias_vistos) {
        //validación numero 1 si los modulos que coinciden con el plan de estudio ya los vio el estudiante
        mensaje("Información", "No es posible mover el estudiante al curso seleccionado, los módulos que el estudiante puede ver se encuentran en el record del curso, debe seleccionar un curso diferente", "warning");
        $("#btn_mover_estudiante").attr("disabled", "disabled");

    } else if (coincidencia_pensum_estudiante < coincidencias_vistos) {
        //validación numero 2, las modulos coinciden con el plan de estudio del estuidiante son menores que los que ha visto
        mensaje("Información", "No es posible mover el estudiante al curso seleccionado, los módulos que el estudiante puede ver se encuentran en el record del curso, debe seleccionar un curso diferente", "warning");;

    } else if (coincidencia_pensum_estudiante < coincidencias_vistos) {
        //validación numero 3
        mensaje("Información", "No es posible mover el estudiante al curso seleccionado, los módulos que el estudiante puede ver se encuentran en el record del curso, debe seleccionar un curso diferente", "warning");;

    } else if (coincidencia_pensum_estudiante < coincidencias_vistos && coincidencias_programados == coincidencias_vistos) {
        //validación numero 4
        mensaje("Información", "No es posible mover el estudiante al curso seleccionado, los módulos que el estudiante puede ver se encuentran en el record del curso, debe seleccionar un curso diferente", "warning");;

    } else {
        CargarModalMoverCruzado();
    }
}

//funcion para guardar movimiento de estudiantes cruzado
function GuardarMoverEstudianteCruzado() {
    ///variables para la validación de un módulo 
    var Fmidestudiante = $("#Fmidestudiante").val();
    var Fmcursocambio = $("#Fmcursocambio").val();
    var Fmprogramacurso = $("#Fmprogramacurso").val();
    var Fmidsede = $("#Fmidsede").val();
    var moduloprogramado = $("#moduloprogramado").val();
    var Fmperiodocruce = $("#Fmperiodocruce").val();
    var FMdocente = $("#FMdocente").val();
    var FMcarga = $("#FMcarga").val();

    if ($.trim(moduloprogramado) == '') {
        toastr.error("¡Seleccione módulo!");
        $('#moduloprogramado').focus();
    } else {
        $(".desactivarC").fadeIn(500);

        $.ajax({
            url: "Sonico/OtrasOpciones/GuardarMoverEstudianteCruzado",
            type: "POST",
            data: {
                'Fmidestudiante': Fmidestudiante,
                'Fmcursocambio': Fmcursocambio,
                'Fmprogramacurso': Fmprogramacurso,
                'Fmidsede': Fmidsede,
                'moduloprogramado': moduloprogramado,
                'Fmperiodocruce': Fmperiodocruce,
                'FMdocente': FMdocente,
                'FMcarga': FMcarga,

            },
            dataType: "JSON",
            success: function(json) {
                if (json.success == true) {

                    $("#ModalMoverEstudianteCruzado").modal("hide");
                    mensaje("Información", json.mensaje, "success");
                    $("#moverestudiantescurso").hide();
                    $("#resultado_estudiante_cruzado").show();
                    ListarEstudiantesCruzados();
                    $(".desactivarC").fadeOut(500);
                    LimpiarVariables();

                } else {
                    mensaje("Información", json.mensaje, "warning");
                    $(".desactivarC").fadeOut(500);
                }
            },
        });

    }
}

//funcion para cargar el modalestudiante curzado
function CargarModalMoverCruzado() {
    ValidarMavimientoEstudianteCruzado();

}

///funcion para validar el movimiento de estudiante cruzado
//funcion validar activar matricula
function ValidarMavimientoEstudianteCruzado() {
    var Fmperiodocruce = $("#Fmperiodocruce").val();
    var Fmcursocambio = $("#Fmcursocambio").val();

    $.ajax({
        url: "Sonico/OtrasOpciones/ValidarMoverEstudianteCruzado",
        type: "POST",
        data: {
            'periodo': Fmperiodocruce,
            'curso': Fmcursocambio,
        },
        dataType: "JSON",
        success: function(json) {

            if (json.success == true) {

                $("#FMcarga").val(json.carga);
                $("#FMdocente").val(json.docente);
                $("#FMmodulo").val(json.modulo);
                $("#FMencontrado").val(json.encontrado);
                $("#FMnombreModulo").val(json.nombre_modulo);
                $("#FMperiodo").val(json.periodo);

                //  creando variables para validar el modulo programado
                var FMmodulo = $("#FMmodulo").val();
                var Fmidprograma = $("#Fmidprograma").val();
                var Fmidsede = $("#Fmidsede").val();
                var FMencontrado = $("#FMencontrado").val();

                if (FMencontrado == 1) {
                    $.ajax({
                        url: "Sonico/OtrasOpciones/ValidarModuloValidoMoverEstudianteCruzado",
                        type: "POST",
                        data: {
                            'FMmodulo': FMmodulo,
                            'Fmidsede': Fmidsede,
                            'Fmidprograma': Fmidprograma,
                        },
                        dataType: "JSON",
                        success: function(response) {
                            if (response.success == true) {
                                var cursomodulo = $("#Fmcursocambio").val();
                                combobox('moduloprogramado', 'Sonico/OtrasOpciones/CargarModulosProgramadosCursoDestino?fcursos=' + cursomodulo + '&fperiodos=' + Fmperiodocruce, 'Seleccione..');
                                var codigocurso = $("#FmCodigoCurso").val();
                                var nombre = $("#Fmnombre").val();
                                var cursobuscar = $('select[name="Fmcursobuscar"] option:selected').text();
                                $("#MensajeMovercruzado").html("Hemos encontrado un módulo programado en el curso destino <br> ¿Desea mover  al estudiante <b><br>" + " " + nombre + " " + "</b> <br> Del curso " + "<b>" + codigocurso + "</b>" + " " + "Al curso <b>" + cursobuscar + '</b> ?')
                                $("#btn_mover_estudiante").removeAttr("disabled");
                                $('.tab-pane a[href="#FMopcion3"]').tab('show');
                                $('.tab-pane a[href="#Fmopcion2"]').tab('show');
                                $("#ModalMoverEstudianteCruzado").modal("show");
                            } else {
                                mensaje("¡Advertencia!", response.mensaje, "warning");
                                $('.tab-pane a[href="#FMopcion2"]').tab('show');
                                $('.tab-pane a[href="#Fmopcion1"]').tab('show');
                                $("#btn_mover_estudiante").attr("disabled", "disabled");

                            }

                        }
                    });

                } else {
                    mensaje("¡Advertencia!", "Curso destino no presenta módulo programado en el périodo reciente, verifique el record de módulo, seleccione un curso diferente", "warning");
                    $("#btn_mover_estudiante").attr("disabled", "disabled");
                    $('.tab-pane a[href="#FMopcion2"]').tab('show');
                    $('.tab-pane a[href="#Fmopcion2"]').tab('show');
                }

            } else {
                $("#FMencontrado").val(json.encontrado);
                mensaje("¡Advertencia!", "Curso destino no presenta módulo programado en el périodo reciente, verifique el record de módulo, seleccione un curso diferente", "warning");
                $("#btn_mover_estudiante").attr("disabled", "disabled");
                $('.tab-pane a[href="#FMopcion2"]').tab('show');
                $('.tab-pane a[href="#Fmopcion2"]').tab('show');
            }

        }
    });
}

//funcion para limpiar las variables
function LimpiarVariables() {
    $("#Fmidestudiante").val('');
    $("#Fmcursobuscar").val('');
    $("#Fmprogramacurso").val('');
    $("#Fmcursocambio").val();
    ///variables para la validación de un módulo 
    $("#Fmidprograma").val('');
    $("#Fmidsede").val('');
    $("#FMmodulo").val('');
    $("#FMencontrado").val('');
    $("#FMperiodo").val('');
    $("#FMdocente").val('');
    $("#FMcarga").val('');
    $("#moverestudiantescurso").hide();

}

//funcion par la carga de estudiantes cruzados
function ListarEstudiantesCruzados() {
    $("#tbl_lista_estudiantes_cruzados tbody").html('');
    $.ajax({
        url: "Sonico/OtrasOpciones/ListarEstudiantesCruzados",
        dataType: "JSON",
        success: function(json) {
            if (json.success == true) {

                $("#tbl_lista_estudiantes_cruzados tbody").html('<tr><td colspan="7" class="center">Cargado...</td></tr>');
                lista = '';
                recordModulo = '';
                moverestudiante = '';
                var i = 1;

                if (json.length != 0) {
                    $.each(json.lista, function(key, data) {
                        moverestudiante = '<button data-toggle="tooltip" title="Click Mover estudiante"  class="btn btn-primary btn-sm"   onclick="ModalMoverEstudianteCruzado(' + data.id_estudiante_matricula_detallefk + ',' + data.id_cursofk + ',' + data.id_sede_inscripcionfk + ',' + data.id_programa_inscripcionfk + ',' + data.id_horario_inscripcionfk + ',' + data.id_periodo_inscripcionfk + ',' + "'" + data.codigo_curso + "'" + ',' + "'" + data.apellido_estudiante + "'" + ',' + "'" + data.nombre_estudiante + "'" + ',' + "'" + data.nombre_programa + "'" + ',' + "'" + data.nombre_sede + "'" + ',' + "'" + data.nombre_horario + "'" + ',' + "'" + data.dia_horario + "'" + ',' + data.id_cursofk + ',' + (parseInt(data.periodo_cruce) + 1) + ');"><i class="fa fa-gavel"></i></button>';

                        horario = '<span style="font-size:10px;color:red;">' + data.nombre_horario + '</span>';
                        dia = '<span style="font-size:10px;color:red;">' + data.dia_horario + '</span>';
                        sede = '<span style="font-size:10px;color:red;">' + data.nombre_sede + '</span>';
                        lista += '<tr>';
                        lista += '<td>' + data.identificacion + '</td>';
                        lista += '<td>' + data.apellido_estudiante + ' ' + data.nombre_estudiante + '</td>';
                        lista += '<td>' + data.descripcion_convenio + '</td>';
                        lista += '<td >' + data.nombre_programa + '<br>' + sede + '/' + horario + '/' + dia + ' </td>';
                        lista += '<td>' + data.codigo_curso + '</td>';
                        lista += '<td>' + data.periodo + '</td>';
                        lista += '<td>' + moverestudiante + '</td>';
                        lista += '</tr>';
                        i++;
                    });

                } else {
                    lista = '<tr><td colspan="7" class="center">Sin resultados</td></tr>';
                }

                $("#tbl_lista_estudiantes_cruzados tbody").html(lista);
                $("#Ccruzados").html(i - 1);

            } else {

                $("#tbl_lista_estudiantes_cruzados tbody").html('<tr><td colspan="7" style="text-align:center">¡No se encontraron resultados!</td></tr>');

            }
        },
    });
}

//funcion para la carga de modulos vistos por el estudiante
function CargarRecordModulosEstudiante() {
    $("#tbl_record_modulo_estudiante tbody").html('');

    $.ajax({
        url: "Sonico/OtrasOpciones/CargarRecordModulosEstudianteCruzados",
        type: "POST",
        data: {
            'Restudiante': $("#Restudiante").val(),
            'Rprograma': $("#Rprograma").val(),

        },
        dataType: "JSON",
        success: function(json) {
            if (json.success == true) {
                $("#tbl_record_modulo_estudiante tbody").html('<tr><td colspan="4" class="center">Cargado...</td></tr>');
                style = '';
                lista = '';
                var i = 1;
                var modulo = $("#idmodulo").val();
                if (json.lista.length != 0) {
                    $.each(json.lista, function(key, data) {
                        if (modulo == data.id_modulo_cargafk) {
                            style = "color:red";
                        } else {
                            style = "color:black";
                        }
                        lista += '<tr>';
                        lista += '<td style="' + style + '">' + data.id_modulo_cargafk + '</td>';
                        lista += '<td style="' + style + '">' + data.nombre_modulo + '</td>';
                        lista += '<td style="' + style + '">' + data.periodo + '</td>';
                        lista += '<td style="' + style + '">' + data.codigo_curso + '</td>';
                        lista += '</tr>';
                        i++;
                    });

                } else {
                    lista = '<tr><td colspan="4" class="center">Sin resultados</td></tr>';
                }
                $("#tbl_record_modulo_estudiante tbody").html(lista);
                $("#BotonesFiltro").show();
            } else {
                $("#tbl_record_modulo_estudiante tbody").html('<tr><td colspan="4" style="text-align:center">' + json.mensaje + '</td></tr>');

            }
        },
    });
}

//funcion para la carga de el ultimo modulo programdo en los curso

function CargarUltimoPeriodoProgramado() {
    var Fmperiodocruce = $("#Fmperiodocruce").val();
    $("#tbl_cursos_sugeridos tbody").html('');
    $(".desactivarC").fadeIn(500);
    $.ajax({
        url: "Sonico/OtrasOpciones/CargarUltimoPeriodoProgramado",
        type: "POST",
        data: {
            'Fmperiodocruce': Fmperiodocruce,

        },
        dataType: "JSON",
        success: function(json) {
            if (json.success == true) {
                $("#tbl_cursos_sugeridos tbody").html('<tr><td colspan="4" class="center">Cargado...</td></tr>');
                lista = '';
                if (json.lista.length != 0) {
                    $.each(json.lista, function(key, data) {

                        horario = '<span style="font-size:10px;color:red;">' + data.nombre_horario + '</span>';
                        dia = '<span style="font-size:10px;color:red">' + data.dia_horario + '</span>';
                        sede = '<span style="font-size:10px;color:red;">' + data.nombre_sede + '</span>';
                        if (data.tipo_modulo == 1) {
                            tipo_modulo = '<span style="font-size:10px;color:red;">Especifíco</span>';
                        } else {
                            tipo_modulo = '<span style="font-size:10px;color:red;">Transversal</span>';

                        }
                        lista += '<tr>';
                        lista += '<td >' + data.codigo_curso + '</td>';
                        lista += '<td >' + data.nombre_modulo + '<br>' + tipo_modulo + '</td>';
                        lista += '<td >' + data.nombre_programa + '<br>' + sede + '/' + horario + '/' + dia + ' </td>';

                        lista += '<td >' + data.periodo + '</td>';
                        lista += '</tr>';
                    });

                } else {
                    lista = '<tr><td colspan="4" class="center">Sin resultados</td></tr>';
                }
                $("#tbl_cursos_sugeridos tbody").html(lista);
                $(".desactivarC").fadeOut(500);
                $("#BotonesFiltro").show();
            } else {
                $("#tbl_cursos_sugeridos tbody").html('<tr><td colspan="4" style="text-align:center">' + json.mensaje + '</td></tr>');

            }
        },
    });
}

//funcion para la carga de modulos Trsnversales
function CargarModulosProgramadosTransversales() {
    var Fmperiodocruce = $("#Fmperiodocruce").val();
    $("#tbl_cursos_sugeridos tbody").html('');
    $(".desactivarC").fadeIn(500);
    $.ajax({
        url: "Sonico/OtrasOpciones/CargarModulosProgramadosTransversales",
        type: "POST",
        data: {
            'Fmperiodocruce': Fmperiodocruce,

        },
        dataType: "JSON",
        success: function(json) {
            if (json.success == true) {
                $("#tbl_cursos_sugeridos tbody").html('<tr><td colspan="4" class="center">Cargado...</td></tr>');
                lista = '';
                if (json.lista.length != 0) {
                    $.each(json.lista, function(key, data) {

                        horario = '<span style="font-size:10px;color:red;">' + data.nombre_horario + '</span>';
                        dia = '<span style="font-size:10px;color:red">' + data.dia_horario + '</span>';
                        sede = '<span style="font-size:10px;color:red;">' + data.nombre_sede + '</span>';

                        if (data.tipo_modulo == 1) {
                            tipo_modulo = '<span style="font-size:10px;color:red;">Especifíco</span>';
                        } else {
                            tipo_modulo = '<span style="font-size:10px;color:red;">Transversal</span>';

                        }
                        lista += '<tr>';
                        lista += '<td >' + data.codigo_curso + '</td>';
                        lista += '<td >' + data.nombre_modulo + '<br>' + tipo_modulo + '</td>';
                        lista += '<td >' + data.nombre_programa + '<br>' + sede + '/' + horario + '/' + dia + ' </td>';

                        lista += '<td >' + data.periodo + '</td>';
                        lista += '</tr>';
                    });

                } else {
                    lista = '<tr><td colspan="4" class="center">Sin resultados</td></tr>';
                }
                $("#tbl_cursos_sugeridos tbody").html(lista);
                $("#BotonesFiltro").show();
                $(".desactivarC").fadeOut(500);
            } else {
                $("#tbl_cursos_sugeridos tbody").html('<tr><td colspan="4" style="text-align:center">' + json.mensaje + '</td></tr>');

            }
        },
    });
}

//funcion para la carga de modulos espeficios
function CargarModulosProgramadosEspecificos() {
    var Fmperiodocruce = $("#Fmperiodocruce").val();
    $("#tbl_cursos_sugeridos tbody").html('');
    $(".desactivarC").fadeIn(500);
    $.ajax({
        url: "Sonico/OtrasOpciones/CargarModulosProgramadosEspecificos",
        type: "POST",
        data: {
            'Fmperiodocruce': Fmperiodocruce,

        },
        dataType: "JSON",
        success: function(json) {
            if (json.success == true) {
                $("#tbl_cursos_sugeridos tbody").html('<tr><td colspan="4" class="center">Cargado...</td></tr>');
                lista = '';
                if (json.lista.length != 0) {
                    $.each(json.lista, function(key, data) {

                        horario = '<span style="font-size:10px;color:red;">' + data.nombre_horario + '</span>';
                        dia = '<span style="font-size:10px;color:red">' + data.dia_horario + '</span>';
                        sede = '<span style="font-size:10px;color:red;">' + data.nombre_sede + '</span>';

                        if (data.tipo_modulo == 1) {
                            tipo_modulo = '<span style="font-size:10px;color:red;">Especifíco</span>';
                        } else {
                            tipo_modulo = '<span style="font-size:10px;color:red;">Transversal</span>';

                        }
                        lista += '<tr>';
                        lista += '<td >' + data.codigo_curso + '</td>';
                        lista += '<td >' + data.nombre_modulo + '<br>' + tipo_modulo + '</td>';
                        lista += '<td >' + data.nombre_programa + '<br>' + sede + '/' + horario + '/' + dia + ' </td>';

                        lista += '<td >' + data.periodo + '</td>';
                        lista += '</tr>';
                    });

                } else {
                    lista = '<tr><td colspan="4" class="center">Sin resultados</td></tr>';
                    $(".desactivarC").fadeOut(500);

                }
                $(".desactivarC").fadeOut(500);
                $("#BotonesFiltro").show();
                $("#tbl_cursos_sugeridos tbody").html(lista);
            } else {
                $("#tbl_cursos_sugeridos tbody").html('<tr><td colspan="4" style="text-align:center">' + json.mensaje + '</td></tr>');

            }
        },
    });

}

//funcion para la carga de modulos igual horario
function CargarModulosProgramadosIgualHorario() {
    var Fmperiodocruce = $("#Fmperiodocruce").val();
    var Fmidhorario = $("#Fmidhorario").val();

    $("#tbl_cursos_sugeridos tbody").html('');
    $.ajax({
        url: "Sonico/OtrasOpciones/CargarModulosProgramadosIgualHorario",
        type: "POST",
        data: {
            'Fmperiodocruce': Fmperiodocruce,
            'Fmidhorario': Fmidhorario,

        },
        dataType: "JSON",
        success: function(json) {
            if (json.success == true) {
                $("#tbl_cursos_sugeridos tbody").html('<tr><td colspan="4" class="center">Cargado...</td></tr>');
                lista = '';
                if (json.lista.length != 0) {
                    $.each(json.lista, function(key, data) {

                        horario = '<span style="font-size:10px;color:red;">' + data.nombre_horario + '</span>';
                        dia = '<span style="font-size:10px;color:red">' + data.dia_horario + '</span>';
                        sede = '<span style="font-size:10px;color:red;">' + data.nombre_sede + '</span>';

                        if (data.tipo_modulo == 1) {
                            tipo_modulo = '<span style="font-size:10px;color:red;">Especifíco</span>';
                        } else {
                            tipo_modulo = '<span style="font-size:10px;color:red;">Transversal</span>';

                        }
                        lista += '<tr>';
                        lista += '<td >' + data.codigo_curso + '</td>';
                        lista += '<td >' + data.nombre_modulo + '<br>' + tipo_modulo + '</td>';
                        lista += '<td >' + data.nombre_programa + '<br>' + sede + '/' + horario + '/' + dia + ' </td>';

                        lista += '<td >' + data.periodo + '</td>';
                        lista += '</tr>';
                    });

                } else {
                    lista = '<tr><td colspan="4" class="center">Sin resultados</td></tr>';
                }
                $("#tbl_cursos_sugeridos tbody").html(lista);
            } else {
                $("#tbl_cursos_sugeridos tbody").html('<tr><td colspan="4" style="text-align:center">' + json.mensaje + '</td></tr>');

            }
        },
    });
}