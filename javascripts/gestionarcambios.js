$(document).ready(function() {
    $('[data-toggle="tooltip"]').tooltip();
    combobox('txtperiodo', 'Jirafales/Amdadenda/CargarPeriodo', 'Seleccione périodo...');

    $("#txtperiodo").change(function() {
        var periodo = $("#txtperiodo").val();
        combobox('txtselectcurso', 'Jirafales/GestionCambio/SelectCursosPeriodos?selectperiodo=' + periodo, 'Seleccione curso...');
    });

});

//funcion para la consulta de la carga academica por docente y periodo
function CargaAcademicaEliminar() {
    var txtselectcurso = $("#txtselectcurso").val();
    var txtperiodo = $("#txtperiodo").val();
    if ($.trim(txtselectcurso) == "") {
        toastr.error("Seleccione el curso");
        $("#txtselectcurso").focus();
    } else {
        $(".desactivarC").fadeIn(500);
        $("#resultado").show();
        $.ajax({
            url: "Jirafales/GestionCambio/CargaAcademicaEliminar",
            type: "POST",
            data: {
                'txtselectcurso': txtselectcurso,
                'txtperiodo': txtperiodo,
            },
            dataType: "JSON",
            success: function(json) {
                if (json.success === true) {

                    $("#tbl_carga_academica tbody").html('<tr><td colspan="8" class="center">Cargado...</td></tr>');
                    listacurso = '';
                    var j = 1;
                    icono = '<i class="fa fa-trash-o" aria-hidden="true" title="Eliminar"></i>';
                    if (json.listacurso.length !== 0) {
                        $.each(json.listacurso, function(key, data) {

                            listacurso += '<tr>';
                            listacurso += '<td>' + j + '</td>';
                            listacurso += '<td>' + data.codigo_curso + '</td>';
                            listacurso += '<td>' + data.nombre_modulo + '</td>';
                            listacurso += '<td>' + data.periodo + '</td>';
                            listacurso += '<td>' + data.nombre_sede + '/' + data.nombre_horario + '/' + data.dia_horario + '</td>';
                            listacurso += '<td>' + data.nombre_docente + ' ' + data.apellido_docente + '</td>';
                            listacurso += '<td>' + data.fecha_carga + '</td>';
                            listacurso += '<td><button data-toggle="tooltip" title="Click eliminar carga "     class="btn btn-danger btn-sm" id="btnDocente" data-toggle="modal"  data-target="ModalEditEliminarCarga"    onclick="ModalEliminarCarga(' + data.id_carga + ',' + data.id_modulo_cargafk + ',' + data.id_curso_cargafk + ',' + data.id_periodo_cargafk + ',' + "'" + data.nombre_modulo + "'" + ',' + "'" + data.codigo_curso + "'" + ',' + "'" + data.periodo + "'" + ')">' + icono + '</td>';
                            listacurso += '</tr>';
                            j++;

                        });

                    } else {
                        listacurso = '<tr><td colspan="8" class="center">Sin resultados</td></tr>';
                        $("#tbl_carga_academica tbody").html('');

                    }
                    $("#tbl_carga_academica tbody").html(listacurso);

                } else {
                    $("#tbl_carga_academica tbody").html('<tr><td colspan="8" style="text-align:center">¡No se encontró cargas académicas, verifique si el módulo se encuenra cerrado!</td></tr>');
                }
                $(".desactivarC").fadeOut(500);
            },
        });
    }
}

//funcion para la carga del moda
function ModalEliminarCarga(carga, modulo, curso, periodo, nombre_modulo, codigo_curso, nombre_periodo) {
    $("#txtidcarga").val(carga);
    $("#txtidmodulo").val(modulo);
    $("#txtidcurso").val(curso);
    $("#txtidperiodo").val(periodo);
    $("#mensajeconfirmacion").html('¿Desea eliminar el módulo <br> <b>' + ' ' + nombre_modulo + ' </b> <br> ' + 'Del curso <b>' + ' ' + codigo_curso + '</b><br>' + 'Programado en el périodo <b>' + ' ' + nombre_periodo + '</b>?');
    $("#ModalEliminarCarga").modal("show");
}
//funcion para la eliminación de la carga academica
function EliminarCargarAcademica() {
    var txtidcarga = $("#txtidcarga").val();
    var txtidmodulo = $("#txtidmodulo").val();
    var txtidcurso = $("#txtidcurso").val();
    var txtidperiodo = $("#txtidperiodo").val();

    $(".desactivarC").fadeIn(500);
    $.ajax({
        url: "Jirafales/GestionCambio/EliminarCargarAcademica",
        type: "POST",
        data: {
            'txtidcarga': txtidcarga,
            'txtidmodulo': txtidmodulo,
            'txtidcurso': txtidcurso,
            'txtidperiodo': txtidperiodo
        },
        dataType: "JSON",
        success: function(json) {
            if (json.success == true) {
                $("#ModalEliminarCarga").modal("hide");
                mensaje("!Información¡", json.mensaje, "warning");
                CargaAcademicaEliminar();
                $(".desactivarC").fadeOut();

            } else {
                mensaje("!Información¡", json.mensaje, "warning");
                $("#ModalEliminarCarga").modal("hide");
            }
        }
    });
}

//funcion para la busqueda de estudiantes para eliminar
function BuscarEstudiantes() {
    var txtidentidad = $("#txtidentidad").val();
    if ($.trim(txtidentidad) == "") {
        toastr.error("Ingrese identidad");
        $("#txtidentidad").focus();
    } else {
        $(".desactivarC").fadeIn(500);
        $("#resultado_estudiantes").show();
        $.ajax({
            url: "Jirafales/GestionCambio/ListarEstudiantes",
            type: "POST",
            data: {
                'txtidentidad': txtidentidad,
            },
            dataType: "JSON",
            success: function(json) {
                if (json.success === true) {

                    $("#tbl_estudiantes tbody").html('<tr><td colspan="9" class="center">Cargado...</td></tr>');
                    lista = '';
                    var j = 1;
                    icono = '<i class="fa fa-trash-o" aria-hidden="true" title="Eliminar"></i>';
                    if (json.lista.length !== 0) {
                        $.each(json.lista, function(key, data) {

                            lista += '<tr>';
                            lista += '<td>' + j + '</td>';
                            lista += '<td>' + data.identificacion + '</td>';
                            lista += '<td>' + data.apellido_estudiante + ' ' + data.nombre_estudiante + '</td>';
                            lista += '<td>' + data.nombre_sede + '/' + data.nombre_horario + '/' + data.dia_horario + '</td>';
                            lista += '<td>' + data.nombre_programa + '</td>';
                            lista += '<td>' + data.fecha_inscripcion + '</td>';
                            lista += '<td>' + data.periodo + '</td>';
                            lista += '<td>' + data.estado_registro + '</td>';
                            lista += '<td><button data-toggle="tooltip" title="Click eliminar carga "     class="btn btn-danger btn-sm" id="btnDocente" data-toggle="modal"  data-target="ModalEliminarInscripcion"    onclick="ModalEliminarInscripcion(' + data.id_inscripcion + ',' + "'" + data.apellido_estudiante + "'" + ',' + "'" + data.nombre_estudiante + "'" + ')">' + icono + '</td>';
                            lista += '</tr>';
                            j++;

                        });

                    } else {
                        lista = '<tr><td colspan="9" class="center">Sin resultados</td></tr>';
                        $("#tbl_estudiantes tbody").html('');

                    }
                    $("#tbl_estudiantes tbody").html(lista);

                } else {
                    $("#tbl_estudiantes tbody").html('<tr><td colspan="9" style="text-align:center">¡No se encontraron resultados!</td></tr>');
                }
                $(".desactivarC").fadeOut(500);
            },
        });
    }

}

//funcion para la carga de modal eliminar inscripciones de estudiantes}

function ModalEliminarInscripcion(id, nombre, apellido) {
    $("#txtidestudiante").val(id);
    $("#menestudiante").html('¿Desea eleminar el estudiante <b> ' + '' + apellido + ' ' + nombre + '</b> <br> de la base de datos de inscripciones?');
    $("#ModalEliminarInscripcion").modal("show");
}

//funcion para eliminar inscripciones de estudiantes

function EliminarnInscripcion() {
    var txtidestudiante = $("#txtidestudiante").val();

    $(".desactivarC").fadeIn(500);
    $.ajax({
        url: "Jirafales/GestionCambio/EliminarInscripcion",
        type: "POST",
        data: {
            'txtidestudiante': txtidestudiante,
        },
        dataType: "JSON",
        success: function(json) {
            if (json.success == true) {
                $("#ModalEliminarInscripcion").modal("hide");
                mensaje("!Información¡", json.mensaje, "warning");
                $("#txtidestudiante").val('');
                BuscarEstudiantes();
                $(".desactivarC").fadeOut();

            } else {
                mensaje("!Información¡", json.mensaje, "warning");
                $("#ModalEliminarInscripcion").modal("hide");
            }
        }
    });
}

//funcion para listar los estudiantes matriculados por la cedula

function ListarMatriculas() {
    var txtidentidadfolio = $("#txtidentidadfolio").val();
    if ($.trim(txtidentidadfolio) == "") {
        toastr.error("Ingrese identidad");
        $("#txtidentidadfolio").focus();
    } else {
        $(".desactivarC").fadeIn(500);
        $("#resultado_estudiantes_matriculados").show();
        $.ajax({
            url: "Jirafales/GestionCambio/ListarMatriculas",
            type: "POST",
            data: {
                'txtidentidadfolio': txtidentidadfolio,
            },
            dataType: "JSON",
            success: function(json) {
                if (json.success === true) {

                    $("#tbl_estudiantes_matriculados tbody").html('<tr><td colspan="9" class="center">Cargado...</td></tr>');
                    lista = '';
                    var j = 1;
                    icono = '<i class="fa fa-trash-o" aria-hidden="true" title="Eliminar"></i>';
                    if (json.lista.length !== 0) {
                        $.each(json.lista, function(key, data) {

                            lista += '<tr>';
                            lista += '<td>' + j + '</td>';
                            lista += '<td>' + data.identificacion + '</td>';
                            lista += '<td>' + data.apellido_estudiante + ' ' + data.nombre_estudiante + '</td>';
                            lista += '<td>' + data.nombre_sede + '/' + data.nombre_horario + '/' + data.dia_horario + '</td>';
                            lista += '<td>' + data.nombre_programa + '</td>';
                            lista += '<td>' + data.fecha_inscripcion + '</td>';
                            lista += '<td>' + data.periodo + '</td>';
                            lista += '<td>' + data.estado_registro + '</td>';
                            lista += '<td><button data-toggle="tooltip" title="Click eliminar carga "     class="btn btn-danger btn-sm" id="btnDocente" data-toggle="modal"  data-target="ModalEliminarInscripcion"    onclick="ModalEliminarMatricula(' + data.id_matricula_inscripcionfk + ',' + "'" + data.apellido_estudiante + "'" + ',' + "'" + data.nombre_estudiante + "'" + ')">' + icono + '</td>';
                            lista += '</tr>';
                            j++;

                        });

                    } else {
                        lista = '<tr><td colspan="9" class="center">Sin resultados</td></tr>';
                        $("#tbl_estudiantes_matriculados tbody").html('');

                    }
                    $("#tbl_estudiantes_matriculados tbody").html(lista);

                } else {
                    $("#tbl_estudiantes_matriculados tbody").html('<tr><td colspan="9" style="text-align:center">¡No se encontraron resultados!</td></tr>');
                }
                $(".desactivarC").fadeOut(500);
            },
        });
    }

}

//funcion cargar modal eliminar matricula
function ModalEliminarMatricula(id, nombre, apellido) {
    $("#txtidestudiante").val(id);
    $("#menmatricula").html('¿Desea eleminar el estudiante <b> ' + '' + apellido + ' ' + nombre + '</b> <br> de la base de datos de matriculas?');
    $("#ModalEliminarMattricula").modal("show");
}