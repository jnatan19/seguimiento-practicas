$(document).ready(function() {
    //$("#btn-guardar").attr('disabled',true);
    ConsultarCursosAgrupados();
    $('[data-toggle="tooltip"]').tooltip();
    $("#resultado_buscar_curso").hide();
    $("#opcion_op1").click(function() {
        $("#resultado").hide();

        $('#curso').val('');
        $('#programa').val('');
        $('#horario').val('');
        $('#periodoinicio').val('');
        $("#sede").val('');
        $("#resultadocargaacademica").hide();
        $("#moverestudiantesnuevo").hide();
        $("#moverestudiantescurso").hide();
        $('#txtselectperiodocarga').val('');
    });

    $("#opcion_op2").click(function() {
        $("#resultado").hide();
        $("#resultadocurso").show();
        $("#moverestudiantes").hide();
        $("#resultadocargaacademica").hide();
        $("#moverestudiantescurso").hide();
        $("#moverestudiantesnuevo").hide();
        $('#txtselectperiodocarga').val('');

    });

    $("#opcion_op3").click(function() {
        $("#resultado").hide();
        $("#moverestudiantes").hide();
        $("#resultadocargaacademica").hide();
        $("#moverestudiantesnuevo").hide();
        $("#moverestudiantescurso").hide();
    });

    $("#opcion_op4").click(function() {
        $("#resultado").hide();
        $("#moverestudiantes").hide();
        $("#resultadocargaacademica").hide();
        $("#moverestudiantesnuevo").hide();
        $("#moverestudiantescurso").hide();
    });
    $("#opcion_op5").click(function() {
        $("#resultado").hide();
        $("#resultadocurso").hide();
        $("#moverestudiantes").hide();
        $("#resultadocargaacademica").hide();
        $("#moverestudiantescurso").hide();
        $("#moverestudiantesnuevo").hide();
        $("#resultado_estudiante_cruzado").show();

    });

    $("#opcion_op6").click(function() {
        $("#resultado").hide();
        $("#resultadocurso").hide();
        $("#moverestudiantes").hide();
        $("#resultadocargaacademica").hide();
        $("#moverestudiantescurso").hide();
        $("#moverestudiantesnuevo").hide();
        $("#resultado_estudiantes_nuevos").show();

    });

    $("#Fcondicion").change(function() {
        $("#resultado_buscar_curso").hide();
        var Fidperiodo = $("#Fidperiodo").val();
        combobox('Fperiodoinicio', 'GranPa/Amdcurso/CargarPeriodoMoverEstudiantes?periodos=' + Fidperiodo, 'Seleccione..');
    });

    // funcion para la carga de los curso para mover estudiantes de curso
    $("#Fperiodoinicio").change(function() {
        $(".desactivarC").fadeIn(500);
        $("#resultado_buscar_curso").hide();
        var Fcurso = $("#Fcurso").val();
        var Fidprograma = $("#Fidprograma").val();
        var Fidhorario = $("#Fidhorario").val();
        var Fperiodoinicio = $("#Fperiodoinicio").val();
        var Fcondicion = $("#Fcondicion").val();
        //var Fcantidad = $("#Fcantidad").val();
        $(".desactivarC").fadeOut(500)

        if (Fcondicion == 1) {
            combobox('Fcursobuscar', 'GranPa/Amdcurso/CargarCursosMoverEstudiantesIgualHorario?Fperiodoinicio=' + Fperiodoinicio + '&Fcurso=' + Fcurso + '&Fidprograma=' + Fidprograma + '&Fidhorario=' + Fidhorario, 'Seleccione..');

        } else if (Fcondicion == 2) {
            combobox('Fcursobuscar', 'GranPa/Amdcurso/CargarCursosMoverEstudiantesDiferenteHorario?Fperiodoinicio=' + Fperiodoinicio + '&Fcurso=' + Fcurso + '&Fidprograma=' + Fidprograma, 'Seleccione..');

        } else if (Fcondicion == 3) {
            combobox('Fcursobuscar', 'GranPa/Amdcurso/CargarCursosMoverEstudiantesDiferenteProgramaIgualHorario?Fperiodoinicio=' + Fperiodoinicio + '&Fcurso=' + Fcurso + '&Fidprograma=' + Fidprograma + '&Fidhorario=' + Fidhorario, 'Seleccione..');

        } else if (Fcondicion == 4) {
            combobox('Fcursobuscar', 'GranPa/Amdcurso/CargarCursosMoverEstudiantesDiferenteProgramaDiferenteHorario?Fperiodoinicio=' + Fperiodoinicio + '&Fcurso=' + Fcurso + '&Fidprograma=' + Fidprograma + '&Fidhorario=' + Fidhorario, 'Seleccione..');
        }

    });

    $("#Fcursobuscar").change(function() {
        $(".desactivarC").fadeIn(500);
        $("#Fcoincidencias").val('');
        ListarBuscarEstudiantesMover();
        ListarBuscarEstudiantesMoverOK();
        ListarEstudiantesMoverCurso();
        BuscarUltimoModuloProgramado();
        BuscarSedePrograma();
        CargarPensumBuscar();
        $(".mover").attr("disabled", "disabled");
        $("#resultado_buscar_curso").show();
        $(".desactivarC").fadeOut(500);
        $("#tbl_pensum_buscar").focus();

    });

    //buscador sencillo de cursos por ofertar
    $('#filtrarcurso').keyup(function() {
        var rex = new RegExp($(this).val(), 'i');
        $('.buscar tr').hide();
        $('.buscar tr').filter(function() {
            return rex.test($(this).text());
        }).show();

    });

    //buscardor para el filtro de los estudaintes nuevos 
    $('#filtrarestudiantesnuevos').keyup(function() {
        var rex = new RegExp($(this).val(), 'i');

        $('.buscar tr').hide();
        $('.buscar tr').filter(function() {
            return rex.test($(this).text());
        }).show();

    });

    //buscardor para el filtro de los activos
    $('#filtrarestudiantesactivos').keyup(function() {
        var rex = new RegExp($(this).val(), 'i');
        $('.buscar tr').hide();
        $('.buscar tr').filter(function() {
            return rex.test($(this).text());
        }).show();

    });

    $("#btn_plan").click(function() {
        $(".desactivarC").fadeIn(500);
        CompararModulos();
        ListarBuscarEstudiantesMover();
        ListarBuscarEstudiantesMoverOK();
        ListarEstudiantesMoverCurso();
        var Fcoincidencia = $("#Fcoincidencias").val();
        var lonfilas = $("#tbl_ultimo_modulo").find('tbody tr').length; //tabla de modulos programados
        var curso = $('select[name="Fcursobuscar"] option:selected').text()
        if (lonfilas == 1) { lonfilas = 0 } else { lonfilas = lonfilas - 1 }

        $('.tab-pane a[href="#Fopcion2"]').tab('show');
        $('.tab-pane a[href="#Mopcion3"]').tab('show');
        if (Fcoincidencia == 0) {
            mensaje("Información", "No se encontraron módulos coincidentes en el plan de estudio, selecione otro curso", "warning");

        } else if (lonfilas = 0) {

            mensaje("Información", "Hemos econtradoss " + Fcoincidencia + " coincidencia y " + lonfilas + " módulos programados en el curso destino " + " " + "(" + curso + ")" + " " + " al compar el plan de estudio recuerde programar cualquiera de los módulos coincidentes en el curso " + " " + "(" + curso + ")" + " " + " para asi  evitar módulos cruzados", "warning");

        } else {
            var lonfilas = $("#tbl_ultimo_modulo").find('tbody tr').length;
            if (lonfilas == 1) { lonfilas = 0 } else { lonfilas = lonfilas - 1 }
            mensaje("Información", "Hemos encontrado " + Fcoincidencia + " coincidencia y " + lonfilas + " módulos programados en el curso destinos" + " " + "(" + curso + ")" + " " + "al mover el estudiante al curso validaremos si los módulos programados se cruzan con el recoord de modulos del estudiante que desea mover", "warning");

        }

        $(".desactivarC").fadeOut(500);

    })

});

//funcion para la carga de los cursos agrupados
function ConsultarCursosAgrupados() {
    $("#tbl_cursos_carga_academica tbody").html('');
    //   $(".desactivarC").fadeIn(500);
    $.ajax({
        url: "GranPa/Amdcurso/ConsultarCursosAgrupados",
        dataType: "JSON",
        success: function(json) {
            if (json.success == true) {

                $("#tbl_cursos_agrupados tbody").html('<tr><td colspan="8" class="center">Cargado...</td></tr>');
                listacurso = '';
                disabled = 'disabled';
                //   accion = '';
                abrir = '';
                cantidad = '';
                var i = 1;
                valor = '';

                if (json.length != 0) {
                    $.each(json.listacurso, function(key, data) {
                        cantidad = '<span class="label label-success">' + data.cantidad + '</span > ';

                        abrir = '<button class="btn btn-sm btn-success fa fa-plus-circle"  data-toggle="modal" title="Organizar curso"  onClick = "ModalAbrirGrupo(' + data.id_cursofk + ')"></button>';
                        abiertos = '<button class="btn btn-sm btn-default"  data-toggle="modal" title="Ver estudiantes"  onClick = "ModalVerestudiantesGrupoAbiertos(' + data.id_cursofk + ')">' + data.codigo_curso + '</button>';
                        ofertados = '<button class="btn btn-sm btn-default"  data-toggle="modal" title="Ver estudiantes"  onClick = "ModalVerestudiantesGrupoOfertados(' + data.id_cursofk + ')">' + data.codigo_curso + '</button>';

                        if (data.valor_registro == 'OFERTADO') {
                            valor = '<span class="label label-danger">' + data.valor_registro + '</span>';
                        } else {
                            valor = '<span class="label label-success">' + data.valor_registro + '</span>';
                        }

                        listacurso += '<tr>';
                        listacurso += '<td>' + i + '</td>';
                        listacurso += '<td>' + data.codigo_curso + '</td>';
                        listacurso += '<td>' + data.periodo + '</td>';
                        listacurso += '<td>' + data.nombre_programa + '</td>';
                        listacurso += '<td>' + cantidad + '</td>';
                        listacurso += '<td>' + data.nombre_sede + '/' + data.nombre_horario + '/' + data.dia_horario + '</td>';
                        listacurso += '<td>' + abrir + '</td>';
                        listacurso += '</tr>';
                        i++;
                    });

                } else {
                    listacurso = '<tr><td colspan="8" class="center">Sin resultados</td></tr>';
                }

                $("#tbl_cursos_agrupados tbody").html(listacurso);
                //         $(".desactivarC").fadeOut(500);

            } else {

                $("#tbl_cursos_agrupados tbody").html('<tr><td colspan="8" style="text-align:center">¡No se encontraron cursos disponibles!</td></tr>');

            }
        },
    });
}

//funcion para la carga de la fusion de grupos
function ModalFusionarGrupo(curso, codigo_curso, sede, horario, dia, idsede, idprogranma, idhorario, cantidad, programa, idperiodo, cantidad) {
    $("#Fcurso").val(curso);
    $("#FCodigoCurso").val(codigo_curso);
    $("#Fhorario").val(sede + '/' + horario + '/' + dia);
    $("#Fidsede").val(idsede);
    $("#Fidprograma").val(idprogranma);
    $("#Fidhorario").val(idhorario);
    $("#Fcantidad").val(cantidad);
    $("#Fprograma").val(programa);
    $("#Fcursomover").html(codigo_curso);
    $("#Fobservacion").html(codigo_curso);
    $("#Fidperiodo").val(idperiodo);
    $("#Fcantidad").val(cantidad);
    $(".desactivarC").fadeIn(500);
    ListarEstudiantesMoverCurso();
    CargarPensumBuscar();
    $("#Fcondicion").val('');
    $("#Fperiodoinicio").val('');
    $("#Fcursobuscar").val('');
    $("#resultadocurso").hide();
    $("#moverestudiantes").show();
    $("#resultado_buscar_curso").hide();
    $(".desactivarC").fadeOut(500);
}

//funcion para la carga de modal abrir grupo
function ModalAbrirGrupo(curso) {
    $("#Acurso").val(curso);
    $("#ModalConfirmarAbrirGrupo").modal('show');

}

//funcion para listar los estudiantes del curso al mover estudaintesw
function ListarEstudiantesMoverCurso() {
    var Fcurso = $("#Fcurso").val();
    $("#tbl_estudiantes_curso tbody").html('');
    $.ajax({
        url: "GranPa/Amdcurso/ListarEstudiantesMoverCurso",
        type: "POST",
        data: { 'Fcurso': Fcurso, },
        dataType: "JSON",
        success: function(json) {
            if (json.success === true) {

                $("#tbl_estudiantes_curso tbody").html('<tr><td colspan="5" class="center">Cargado...</td></tr>');
                lista = '';
                var Fcoincidencia = $("#Fcoincidencias").val();
                btndes = '';
                btnhab = '';
                boton = '';
                var j = 1;

                if (json.lista.length !== 0) {
                    $.each(json.lista, function(key, data) {
                        btndes = '<button disabled="disabled" data-toggle="tooltip" title="Click mover" class="mover btn btn-success btn-sm"  data-toggle="modal"  data-target="modalconfirmar-mover-estudiante"   onclick="ModalMoverEstudiante(' + data.id_estudiante_matricula_detallefk + ',' + Fcurso + ');"> Mover </button>';
                        btnhab = '<button  data-toggle="tooltip" title="Click mover" class="mover btn btn-success btn-sm"  data-toggle="modal"  data-target="modalconfirmar-mover-estudiante"   onclick="ModalMoverEstudiante(' + data.id_estudiante_matricula_detallefk + ',' + Fcurso + ');"> Mover </button>';

                        if (Fcoincidencia == 0) {
                            boton = btndes;
                        } else {
                            boton = btnhab;
                        }

                        lista += '<tr>';
                        lista += '<td>' + j + '</td>';
                        lista += '<td>' + data.identificacion + '</td>';
                        lista += '<td>' + data.apellido_estudiante + ' ' + data.nombre_estudiante + '</td>';
                        lista += '<td>' + data.periodo + '</td>';
                        lista += '<td>' + boton + '</td>';

                        lista += '</tr>';
                        j++;
                        $("#Fidperiodo").val(data.id_periodo_inscripcionfk);

                    });
                    Fcoincidencia = 0;

                } else {
                    lista = '<tr><td colspan="5" class="center">Sin resultados</td></tr>';
                    $("#tbl_estudiantes_curso tbody").html('');

                }
                $("#tbl_estudiantes_curso tbody").html(lista);

            } else {
                $("#tbl_estudiantes_curso tbody").html('<tr><td colspan="5" style="text-align:center">¡No se encontraron estudiantes matriculados en el curso !</td></tr>');

            }
        },
    });
}

//funcion para listar los estudiantes del curso al mover 
function ListarBuscarEstudiantesMover() {
    var Fcursobuscar = $("#Fcursobuscar").val();
    var Fcurso = $("#Fcurso").val();
    $("#tbl_estudiantes_buscar tbody").html('');
    $.ajax({
        url: "GranPa/Amdcurso/ListarBuscarEstudiantesMover",
        type: "POST",
        data: { 'Fcursobuscar': Fcursobuscar, },
        dataType: "JSON",
        success: function(json) {
            if (json.success === true) {

                $("#tbl_estudiantes_buscar tbody").html('<tr><td colspan="5" class="center">Cargado...</td></tr>');
                lista = '';
                var j = 1;

                if (json.lista.length !== 0) {
                    $.each(json.lista, function(key, data) {
                        $("#Fsedejornada").html(data.nombre_sede + '/' + data.nombre_horario + '/' + data.dia_horario);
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
                    $("#tbl_estudiantes_buscar tbody").html('');

                }
                $("#tbl_estudiantes_buscar tbody").html(lista);

            } else {
                $("#tbl_estudiantes_buscar tbody").html('<tr><td colspan="5" style="text-align:center">¡No se encontraron estudiantes matriculados en el curso !</td></tr>');

            }
        },
    });
}

//funcion para listar LOS ESTUDIANTES MOVIDOS OK
function ListarBuscarEstudiantesMoverOK() {
    var Fcursobuscar = $("#Fcursobuscar").val();
    $("#tbl_estudiantes_buscar tbody").html('');
    $.ajax({
        url: "GranPa/Amdcurso/ListarBuscarEstudiantesMoverOK",
        type: "POST",
        data: { 'Fcursobuscar': Fcursobuscar, },
        dataType: "JSON",
        success: function(json) {
            if (json.success === true) {

                $("#tbl_estudiantes_buscar tbody").html('<tr><td colspan="5" class="center">Cargado...</td></tr>');
                lista = '';
                var j = 1;

                if (json.lista.length !== 0) {
                    $.each(json.lista, function(key, data) {
                        $("#Fsedejornada").html(data.nombre_sede + '/' + data.nombre_horario + '/' + data.dia_horario);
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
                    $("#tbl_estudiantes_buscar tbody").html('');

                }
                $("#tbl_estudiantes_buscar tbody").html(lista);

            } else {
                $("#tbl_estudiantes_buscar tbody").html('<tr><td colspan="5" style="text-align:center">¡No se encontraron estudiantes matriculados en el curso !</td></tr>');

            }
        },
    });
}
//funcion para guardar el cambio de movimiento para el estudiantef
function MoverEstudianteCurso() {
    var Mestudiante = $("#Mestudiante").val();
    var Fcursobuscar = $("#Fcursobuscar").val();
    var Fidhorariobuscar = $("#Fidhorariobuscar").val();
    var Fcurso = $("#Fcurso").val();
    var Fidhorario = $("#Fidhorario").val();
    var Fprogramacurso = $("#Fprogramacurso").val();

    $(".desactivarC").fadeIn(500);
    $.ajax({
        url: "GranPa/Amdcurso/MoverEstudianteCurso",
        type: "POST",
        data: {
            'Mestudiante': Mestudiante,
            'Fcursobuscar': Fcursobuscar,
            'Fidhorariobuscar': Fidhorariobuscar,
            'Fcurso': Fcurso,
            'Fidhorario': Fidhorario,
            'Fprogramacurso': Fprogramacurso
        },
        dataType: "JSON",
        success: function(response) {
            if (response.success == true) {
                $("#modalconfirmar-mover-estudiante").modal("hide");
                toastr.success(response.mensaje);

            } else {
                mensaje("¡Advertencia!", response.mensaje, "warning");

            }

            $(".desactivarC").fadeOut(500);

            ListarBuscarEstudiantesMover();
            ListarEstudiantesMoverCurso();
            ConsultarCursosAgrupados();
            ListarBuscarEstudiantesMoverOK();
            CompararModulos();

        }
    });
}

//funcion para cargar el modal para mover el estudiante de curso
function ModalMoverEstudiante(estudiante, curso) {
    CompararModulosVistos();
    $("#Mestudiante").val(estudiante);
    $("#Mcursomover").val(curso)
    CargarModulosVistosEstudianteMover();
    //    console.log(arrayinterno, 'Array interno');
    //    console.log(arrayexterno, 'Array externo');

}

//funcion para regresar a la lista de curso agrupados
function VolverListaAgrupada() {
    $(".desactivarC").fadeIn(500);
    $("#resultado_buscar_curso").hide();
    combobox('Fcursobuscar', '', 'Seleccione Curso');
    $("#resultadocurso").show();
    $("#moverestudiantes").hide();
    $(".desactivarC").fadeOut(500);
    ConsultarCursosAgrupados();
}
//funcion para la carga de planes de estudio de los curso seleccionados para la fusion//funcion para cargar los modulos del plan de estudio del grupo seleccionado
function CargarPensumBuscar() {
    $("#tbl_pensum_buscar tbody").html('');

    $.ajax({
        url: "GranPa/Amdcurso/CargarPensum",
        type: "POST",
        data: {
            'sede': $("#Fidsede").val(),
            'programa': $("#Fidprograma").val(),

        },
        dataType: "JSON",
        success: function(json) {
            if (json.success == true) {

                $("#tbl_pensum_buscar tbody").html('<tr><td colspan="3" class="center">Cargado...</td></tr>');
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
                $("#tbl_pensum_buscar tbody").html(pensum);
            } else {
                $("#tbl_pensum_buscar tbody").html('<tr><td colspan="4" style="text-align:center">' + json.mensaje + '</td></tr>');
            }
        },
    });
}

//cargar ultimo modulo programado

//funcion para la carga de planes de estudio de los curso seleccionados para la fusion//funcion para cargar los modulos del plan de estudio del grupo seleccionado
function BuscarUltimoModuloProgramado() {
    var Fcursobuscar = $("#Fcursobuscar").val();
    $("#tbl_ultimo_modulo tbody").html('');
    $.ajax({
        url: "GranPa/Amdcurso/BuscarUltimoModuloProgramado",
        type: "POST",
        data: {
            'Fcursobuscar': Fcursobuscar,

        },
        dataType: "JSON",
        success: function(json) {
            if (json.success == true) {

                $("#tbl_ultimo_modulo tbody").html('<tr><td colspan="3" class="center">Cargado...</td></tr>');
                lista = '';
                var i = 1;
                if (json.lista.length != 0) {
                    $.each(json.lista, function(key, data) {
                        lista += '<tr>';
                        lista += '<td>' + data.id_modulo + '</td>';
                        lista += '<td>' + data.nombre_modulo + '</td>';
                        lista += '<td>' + data.tipo + '</td>';
                        lista += '<td>' + data.periodo + '</td>';
                        lista += '</tr>';
                        i++;
                    });

                } else {
                    lista = '<tr><td colspan="3" class="center">Sin resultados</td></tr>';
                }
                $("#tbl_ultimo_modulo tbody").html(lista);
            } else {
                $("#tbl_ultimo_modulo tbody").html('<tr><td colspan="4" style="text-align:center">' + json.mensaje + '</td></tr>');
            }
        },
    });
}

//funcion comparar modulos
function CompararModulos() {
    arrayexterno.splice(0, arrayexterno.length);
    var coincidencias_modulos = 0;
    $('#tbl_pensum_buscar tbody tr').each(function() {
        var idp = $(this).find('td').eq(0).text();

        $('#tbl_plan_mover tbody tr').each(function() {
            if (idp == $(this).find('td').eq(0).text()) {
                $(this).css({ "background-color": "#7FB3D5" });
                coincidencias_modulos++;
            }

        });

    });
    $('#tbl_plan_mover tbody tr').each(function() {
        var idm = $(this).find('td').eq(0).text();

        $('#tbl_pensum_buscar tbody tr').each(function() {
            if (idm == $(this).find('td').eq(0).text())
                $(this).css({ "background-color": "#7FB3D5" });

            arrayexterno.push({ 'id': ($(this).find('td').eq(0).text()), 'modulo': ($(this).find('td').eq(1).text()) });
        });

    });
    $("#Fcoincidencias").val(coincidencias_modulos);

}

//funcion hallar el ide de sede y prograna

function BuscarSedePrograma() {
    var Fcursobuscar = $("#Fcursobuscar").val();
    $.ajax({
        url: "GranPa/Amdcurso/BuscarSedePrograma",
        type: "POST",
        data: { 'Fcursobuscar': Fcursobuscar },

        dataType: "JSON",
        success: function(response) {
            if (response.success == true) {
                var sede = response.sede;
                var programa = response.programa;
                $("#Fsedecurso").val(sede);
                $("#Fprogramacurso").val(programa);

                var Fsedecurso = $("#Fsedecurso").val();
                var Fprogramacurso = $("#Fprogramacurso").val();

                $.ajax({
                    url: "GranPa/Amdcurso/CargarPensumMover",
                    type: "POST",
                    data: {
                        'Fsedecurso': Fsedecurso,
                        'Fprogramacurso': Fprogramacurso,

                    },
                    dataType: "JSON",
                    success: function(json) {
                        if (json.success == true) {

                            $("#tbl_plan_mover tbody").html('<tr><td colspan="3" class="center">Cargado...</td></tr>');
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
                            $("#tbl_plan_mover tbody").html(pensum);
                        } else {
                            $("#tbl_plan_mover tbody").html('<tr><td colspan="4" style="text-align:center">' + json.mensaje + '</td></tr>');
                        }
                    },
                });

            }
        }
    });
}

//funcion para la busquedad de modulos vistos para el estudiantes que se  desea mover al curso

function CargarModulosVistosEstudianteMover() {
    $("#tbl_modulos_visto_buscar tbody").html('');
    $("#tbl_modulos_visto_estudiante tbody").html('');

    $.ajax({
        url: "GranPa/Amdcurso/CargarModulosVistosEstudianteMover",
        type: "POST",
        data: {
            'Mestudiante': $("#Mestudiante").val(),

        },
        dataType: "JSON",
        success: function(json) {
            if (json.success == true) {
                $("#tbl_modulos_visto_estudiante tbody").html('<tr><td colspan="3" class="center">Cargado...</td></tr>');
                $("#tbl_modulos_visto_buscar tbody").html('<tr><td colspan="3" class="center">Cargado...</td></tr>');
                lista = '';
                var i = 1;

                if (json.lista.length != 0) {
                    $.each(json.lista, function(key, data) {
                        lista += '<tr>';
                        lista += '<td>' + data.id_modulo_cargafk + '</td>';
                        lista += '<td>' + data.nombre_modulo + '</td>';
                        lista += '<td>' + data.periodo + '</td>';
                        lista += '</tr>';
                        i++;
                    });

                } else {
                    lista = '<tr><td colspan="3" class="center">Sin resultados</td></tr>';
                }
                $("#tbl_modulos_visto_buscar tbody").html(lista);
                $("#tbl_modulos_visto_estudiante tbody").html(lista);
            } else {
                $("#tbl_modulos_visto_buscar tbody").html('<tr><td colspan="3" style="text-align:center">' + json.mensaje + '</td></tr>');
                $("#tbl_modulos_visto_estudiante tbody").html('<tr><td colspan="3" style="text-align:center">' + json.mensaje + '</td></tr>');

            }
        },
    });
}

//funcion para abrir grupo cambiar de estado ofertado a abierto

function AbrirGrupo() {
    var Acurso = $("#Acurso").val();
    $(".desactivarC").fadeIn(500);
    $.ajax({
        url: "GranPa/Amdcurso/AbrirGrupo",
        type: "POST",
        data: {
            'Acurso': Acurso
        },
        dataType: "JSON",
        success: function(response) {
            if (response.success == true) {
                $("#ModalConfirmarAbrirGrupo").modal("hide");
                toastr.success(response.mensaje);

            } else {
                mensaje("¡Advertencia!", response.mensaje, "warning");

            }

            $(".desactivarC").fadeOut(500);
            ConsultarCursosAgrupados();

        }
    });
}

var arrayinterno = [];
var arrayexterno = [];
//funcion para comparar los modulos vistos del estudiante con los programados
function CompararModulosVistos() {
    arrayinterno.splice(0, arrayinterno.length);
    var coincidencias_vistos = 0; //contador para conocer la cantidad de los modulos vistos vs el plan de estudio
    var coincidencias_programados = 0; // contado para conocer la cantidad de modulos vistos vs lo programado
    var filasp = $("#tbl_ultimo_modulo").find('tbody tr').length;
    var filasv = $("#tbl_modulos_visto_estudiante").find('tbody tr').length;
    var filasmodulosvisto = 0;
    var filasmodulosprogramados = 0;
    if (filasp == 1) { filasmodulosprogramados = 0 } else { filasmodulosprogramados = filasp }
    if (filasv == 1) { filasmodulosvisto = 0 } else { filasmodulosvisto = filasv }

    $('#tbl_pensum_buscar tbody tr').each(function() { //tabla de modulos programados
        var idp = $(this).find('td').eq(0).text();

        $('#tbl_ultimo_modulo tbody tr').each(function() { //tabla de modulos visto por el estudiante
            if (idp == $(this).find('td').eq(0).text()) {
                $(this).css({ "background-color": "#7FB3D5" });
                coincidencias_programados++;
            }
        });
    });

    if (filasmodulosvisto > filasmodulosprogramados) {

        $('#tbl_modulos_visto_estudiante tbody tr').each(function() { //tabla de modulos programados
            var idp = $(this).find('td').eq(0).text();
            $('#tbl_ultimo_modulo tbody tr').each(function() { //tabla de modulos visto por el estudiante
                if (idp == $(this).find('td').eq(0).text()) {
                    $(this).css({ "background-color": "#7FB3D5" });
                    coincidencias_vistos++;
                    arrayinterno.push({ 'id': ($(this).find('td').eq(0).text()), 'modulo': ($(this).find('td').eq(1).text()) });
                }
            });
        });

    } else {

        $('#tbl_ultimo_modulo tbody tr').each(function() { //tabla de modulos programados
            var idp = $(this).find('td').eq(0).text();
            $('#tbl_modulos_visto_estudiante tbody tr').each(function() { //tabla de modulos visto por el estudiante
                if (idp == $(this).find('td').eq(0).text()) {
                    $(this).css({ "background-color": "#7FB3D5" });
                    coincidencias_vistos++;
                }
            });
        });

    }

    var coincidencia_pensum_estudiante = $("#Fcoincidencias").val();
    if (coincidencias_programados == coincidencia_pensum_estudiante) {
        mensaje("Información", "No es posible mover el estudiante al curso seleccionado, los módulos que el estudiante puede ver se encuentran programados, debe seleccionar un curso diferente", "warning");
    } else if (coincidencias_vistos == coincidencias_programados && coincidencias_vistos != 0) {
        mensaje("Información", "No es posible mover el estudiante al curso seleccionado, el estudiantes presenta los módulo programados en su record de módulos vistos", "warning");
    } else {
        $("#modalconfirmar-mover-estudiante").modal("show");
        $('.tab-pane a[href="#Mopcion2"]').tab('show');
        $('.tab-pane a[href="#Fopcion2"]').tab('show');
    }

}

//funcion para cargar el modal de estudiantes por curso abiertos
function VerEstudiantesporGrupoAbierto(curso) {
    //funcion para cargar los estudiantes relacionados al curso
    $("#tbl_ver_estudiantes_por_grupo tbody").html('');
    $.ajax({
        url: "GranPa/Amdcurso/CargarEstudiantesRelacionados",
        type: "POST",
        data: { 'curso': curso },
        dataType: "JSON",
        success: function(json) {
            if (json.success === true) {

                $("#tbl_ver_estudiantes_por_grupo tbody").html('<tr><td colspan="4" class="center">Cargado...</td></tr>');
                lista = '';
                var j = 1;
                if (json.lista.length !== 0) {
                    $.each(json.lista, function(key, data) {
                        lista += '<tr>';
                        lista += '<td>' + j + '</td>';
                        lista += '<td>' + data.identificacion + '</td>';
                        lista += '<td>' + data.apellido_estudiante + ' ' + data.nombre_estudiante + '</td>';
                        lista += '<td>' + data.codigo_curso + '</td>';
                        lista += '</tr>';
                        j++;
                    });

                } else {
                    lista = '<tr><td colspan="4" class="center">Sin resultados</td></tr>';
                    $("#tbl_ver_estudiantes_por_grupo tbody").html('');

                }
                $("#tbl_ver_estudiantes_por_grupo tbody").html(lista);

            } else {
                $("#tbl_ver_estudiantes_por_grupo tbody").html('<tr><td colspan="4" style="text-align:center">¡No se encontraron estudiantes!</td></tr>');

            }
        },
    });
}

//funcion para cargar el modal de estudiantes por curso ofertados
function VerEstudiantesporGrupoOfertado(curso) {
    //funcion para cargar los estudiantes relacionados al curso
    $("#tbl_ver_estudiantes_por_grupo tbody").html('');
    $.ajax({
        url: "GranPa/Amdcurso/CargarEstudiantesPorCurso",
        type: "POST",
        data: { 'curso': curso },
        dataType: "JSON",
        success: function(json) {
            if (json.success === true) {

                $("#tbl_ver_estudiantes_por_grupo tbody").html('<tr><td colspan="4" class="center">Cargado...</td></tr>');
                lista = '';
                var j = 1;
                if (json.lista.length !== 0) {
                    $.each(json.lista, function(key, data) {
                        lista += '<tr>';
                        lista += '<td>' + j + '</td>';
                        lista += '<td>' + data.identificacion + '</td>';
                        lista += '<td>' + data.apellido_estudiante + ' ' + data.nombre_estudiante + '</td>';
                        lista += '<td>' + data.codigo_curso + '</td>';
                        lista += '</tr>';
                        j++;
                    });

                } else {
                    lista = '<tr><td colspan="4" class="center">Sin resultados</td></tr>';
                    $("#tbl_ver_estudiantes_por_grupo tbody").html('');

                }
                $("#tbl_ver_estudiantes_por_grupo tbody").html(lista);

            } else {
                $("#tbl_ver_estudiantes_por_grupo tbody").html('<tr><td colspan="4" style="text-align:center">¡No se encontraron estudiantes!</td></tr>');

            }
        },
    });
}

//funcion para cargar el modal para ver estusdiantes por grupos
function ModalVerestudiantesGrupoAbiertos(curso) {
    var id = curso;
    VerEstudiantesporGrupoAbierto(id);
    $("#ModalVerEstudiantesGrupo").modal('show');
}

function ModalVerestudiantesGrupoOfertados(curso) {
    var id = curso;
    VerEstudiantesporGrupoOfertado(id);
    $("#ModalVerEstudiantesGrupo").modal('show');
}