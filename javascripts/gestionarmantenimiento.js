$(document).ready(function() {
    $('[data-toggle="tooltip"]').tooltip();
    combobox('txtperiodo', 'Jirafales/Amdadenda/CargarPeriodo', 'Seleccione périodo...');

    $("#txtperiodo").change(function() {
        var periodo = $("#txtperiodo").val();
        combobox('txtselectcurso', 'Troya/Opcionmantenimiento/SelectCursosPeriodos?selectperiodo=' + periodo, 'Seleccione curso...');
    });

});

//funcion para la consulta de la carga academica por docente y periodo
function BuscarCargarAcademica() {
    var txtselectcurso = $("#txtselectcurso").val();
    var txtperiodo = $("#txtperiodo").val();
    $("#procesar").hide();
    if ($.trim(txtselectcurso) == "") {
        toastr.error("Seleccione el curso");
        $("#txtselectcurso").focus();
    } else {
        $(".desactivarC").fadeIn(500);
        $("#resultado").show();
        $.ajax({
            url: "Troya/Opcionmantenimiento/BuscarCargarAcademica",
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
                    icono = '<i class="fa fa-legal" aria-hidden="true" title="Procesar"></i>';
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
                            listacurso += '<td><button data-toggle="tooltip" title="Click procesar "     class="btn btn-danger btn-sm" id="btnDocente" data-toggle="modal"  data-target="ModalProcesar"    onclick="ModalProcesar(' + data.id_carga + ',' + data.id_modulo_cargafk + ',' + data.id_curso_cargafk + ',' + data.id_periodo_cargafk + ',' + "'" + data.nombre_modulo + "'" + ',' + "'" + data.codigo_curso + "'" + ',' + "'" + data.periodo + "'" + ')">' + icono + '</td>';
                            listacurso += '</tr>';
                            j++;

                            //mostrando informacion en lo span
                            $("#Mcurso").html(data.codigo_curso);
                            $("#Mmodulo").html(data.nombre_modulo);
                            $("#Mperiodo").html(data.periodo);
                            $("#Msede").html(data.nombre_sede + '/' + data.nombre_horario + '/' + data.dia_horario);
                            $("#Mdocente").html(data.nombre_docente + ' ' + data.apellido_docente);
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
function EliminarModuloDuplicado(id) {
    $("#txtidcarga").val(id);
    $("#ModalEliminarModulo").modal("show");
}

//funcion para procesar la busaqueda de mantenimiento
function ModalProcesar(carga, modulo, curso, periodo, nombre_modulo, codigo_curso, nombre_periodo) {
    $(".desactivarC").fadeIn(500);
    $("#idmodulo").val(modulo);
    $("#idcurso").val(curso);
    $("#resultado").hide();
    $("#procesar").show();
    $("#resultado_estudiante").hide();
    $("#resultado_buscar_estudiante").hide();
    $("#BtnMatricula").attr("disabled", "disabled");
    $("#Bidentidad").focus();
    $(".desactivarC").fadeOut(500);
}

//funcion para cancelar la busqueda de modulos 
function CancelarBusqueda() {
    $(".desactivarC").fadeIn(500);
    BuscarCargarAcademica();
    $("#procesar").hide();
    $("#resultado").show();
    $("#resultado_estudiante").hide();
    $("#resultado_buscar_estudiante").hide();
    $("#BtnMatricula").attr("disabled", "disabled");
    $(".desactivarC").fadeOut(500);
}

//funcion para la busqueda de estudiante matriculado

//funcion para la consulta de la carga academica por docente y periodo
function ValidarEstudianteMatriculado() {
    var Bidentidad = $("#Bidentidad").val();
    var txtselectcurso = $("#txtselectcurso").val();
    var idmodulo = $("#idmodulo").val();
    // $("#Btnvalidar").attr("disabled", "disabled");

    if ($.trim(Bidentidad) == "") {
        toastr.error("ingrese identidad");
    } else {
        $(".desactivarC").fadeIn(500);
        $.ajax({
            url: "Troya/Opcionmantenimiento/ValidarEstudianteMatriculado",
            type: "POST",
            data: {
                'Bidentidad': Bidentidad,
                'txtselectcurso': txtselectcurso,
                'idmodulo': idmodulo,
            },
            dataType: "JSON",
            success: function(json) {
                if (json.success === true) {
                    $("#resultado_estudiante").show();
                    $("#Eidentidad").html(json.identidad);
                    $("#Enombre").html(json.nombre_estudiante + ' ' + json.apellido_estudiante);
                    $("#Eprograma").html(json.nombre_programa);
                    $("#Esede").html(json.nombre_sede + '/' + json.nombre_horario + '/' + json.dia_horario);
                    $("#idestudiante").val(json.id_inscripcion);
                    $("#idprograma").val(json.id_programa_inscripcionfk);
                    $("#idsede").val(json.id_sede_inscripcionfk);
                    ValidarModuloEstudiante();
                    $("#Btnmatricular").removeAttr("disabled");

                } else {
                    $("#resultado_estudiante").hide();
                    $("#resultado_buscar_estudiante").hide();
                    mensaje("!Información¡", json.mensaje, "warning");
                    //       $("#Btnvalidar").removeAttr("disabled");
                }
                $(".desactivarC").fadeOut(500);

            },
        });
    }
}

//validar modulos matriculados
function ValidarModuloEstudiante() {
    var idcurso = $("#idcurso").val();
    var idestudiante = $("#idestudiante").val();

    $("#resultado_buscar_estudiante").show();
    $.ajax({
        url: "Troya/Opcionmantenimiento/ValidarModuloEstudiante",
        type: "POST",
        data: {
            'idcurso': idcurso,
            'idestudiante': idestudiante,
        },
        dataType: "JSON",
        success: function(json) {
            if (json.success === true) {

                $("#tbl_modulo_matriculados tbody").html('<tr><td colspan="9" class="center">Cargado...</td></tr>');
                lista = '';
                var j = 1;
                icono = '<i class="fa fa-trash-o" aria-hidden="true" title="Eliminar"></i>';
                if (json.lista.length !== 0) {
                    $.each(json.lista, function(key, data) {

                        lista += '<tr>';
                        lista += '<td>' + j + '</td>';
                        lista += '<td>' + data.periodo + '</td>';
                        lista += '<td>' + data.codigo_curso + '</td>';
                        lista += '<td>' + data.nombre_modulo + '</td>';
                        lista += '<td><button data-toggle="tooltip" title="Click eliminar carga "     class="btn btn-danger btn-sm" id="btnDocente" data-toggle="modal"  data-target="ModalEliminarInscripcion"    onclick="ModalEliminarInscripcion(' + data.id_inscripcion + ',' + "'" + data.apellido_estudiante + "'" + ',' + "'" + data.nombre_estudiante + "'" + ')">' + icono + '</td>';
                        lista += '</tr>';
                        j++;

                    });

                } else {
                    lista = '<tr><td colspan="9" class="center">Sin resultados</td></tr>';
                    $("#tbl_modulo_matriculados tbody").html('');

                }
                $("#tbl_modulo_matriculados tbody").html(lista);

            } else {
                $("#tbl_modulo_matriculados tbody").html('<tr><td colspan="9" style="text-align:center">¡No se encontraron resultados!</td></tr>');
            }

        },
    });
}

//funcion para la validacion de modulo cursado en un curso diferente
function ValidarModuloOtroCurso() {
    var idmodulo = $("#idmodulo").val();
    var Bidentidad = $("#Bidentidad").val();

    $(".desactivarC").fadeIn(500);
    $.ajax({
        url: "Troya/Opcionmantenimiento/ValidarModuloOtroCurso",
        type: "POST",
        data: {
            'idmodulo': idmodulo,
            'Bidentidad': Bidentidad
        },
        dataType: "JSON",
        success: function(json) {
            if (json.success == true) {
                mensaje("!Información¡", json.mensaje, "warning");
                $(".desactivarC").fadeOut();
            } else {
                TraerInfoEstudiante();
                mensaje("!Información¡", json.mensaje, "warning");

            }
            $(".desactivarC").fadeOut(500);
        }

    });
}

//funcion para la traer la informacion del estudiante
function TraerInfoEstudiante() {
    var Bidentidad = $("#Bidentidad").val();
    // $("#Btnvalidar").attr("disabled", "disabled");

    $.ajax({
        url: "Troya/Opcionmantenimiento/TraerInfoEstudiante",
        type: "POST",
        data: { 'Bidentidad': Bidentidad },
        dataType: "JSON",
        success: function(json) {
            if (json.success == true) {
                $("#resultado_estudiante").show();
                $("#Eidentidad").html(json.identidad);
                $("#Enombre").html(json.nombre_estudiante + ' ' + json.apellido_estudiante);
                $("#Eprograma").html(json.nombre_programa);
                $("#Esede").html(json.nombre_sede + '/' + json.nombre_horario + '/' + json.dia_horario);
                $("#idestudiante").val(json.id_inscripcion);
                $("#Vidsede").val(json.id_sede_inscripcionfk);
                $("#Vidprograma").val(json.id_programa_inscripcionfk);

            } else {
                mensaje("!Información¡", json.mensaje, "warning");
            }
        }

    });
}

//funcion para validar el modulo en el programa

function ValidarModuloPrograma() {
    var idmodulo = $("#idmodulo").val();
    var idsede = $("#idsede").val();
    var idprograma = $("#idprograma").val();

    $.ajax({
        url: "Troya/Opcionmantenimiento/ValidarModuloPrograma",
        type: "POST",
        data: {
            'idmodulo': idmodulo,
            'idsede': idsede,
            'idprograma': idprograma,
        },

        dataType: "JSON",
        success: function(json) {
            if (json.success == true) {

                HallarInfocarga();
                $("#ModalGuardarModulo").modal("show");


            } else {
                mensaje("!Información¡", json.mensaje, "warning");
            }
        }
    });
}

//funcion para hallar las claves foraneas de las cargas
function HallarInfocarga() {

    var idmodulo = $("#idmodulo").val();
    var txtperiodo = $("#txtperiodo").val();
    var txtselectcurso = $("#txtselectcurso").val();

    $.ajax({
        url: "Troya/Opcionmantenimiento/HallarInfocarga",
        type: "POST",
        data: {
            'idmodulo': idmodulo,
            'txtperiodo': txtperiodo,
            'txtselectcurso': txtselectcurso,
        },

        dataType: "JSON",
        success: function(json) {
            if (json.success == true) {
                $("#iddocente").val(json.docente);
                $("#idcarga").val(json.carga);


            } else {
                mensaje("!Información¡", json.mensaje, "warning");
            }
        }
    });
}

//funcion para guardar modulo a estudiante seleccionado

function GuardarCargarModulo() {

    var idmodulo = $("#idmodulo").val();
    var txtperiodo = $("#txtperiodo").val();
    var txtselectcurso = $("#txtselectcurso").val();
    var idcarga = $("#idcarga").val();
    var iddocente = $("#iddocente").val();
    var idestudiante = $("#idestudiante").val();

    $.ajax({
        url: "Troya/Opcionmantenimiento/GuardarCargarModulo",
        type: "POST",
        data: {
            'idmodulo': idmodulo,
            'txtperiodo': txtperiodo,
            'txtselectcurso': txtselectcurso,
            'idcarga': idcarga,
            'iddocente': iddocente,
            'idestudiante': idestudiante,
        },

        dataType: "JSON",
        success: function(json) {
            if (json.success == true) {
                toastr.success(json.mensaje);
                $("#ModalGuardarModulo").modal("hide");
                $("#resultado_estudiante").hide();
                $("#resultado_buscar_estudiante").hide();


            } else {
                toastr.error(json.mensaje);

            }
        }
    });
}

//funcion para la busqueda de modulo duplicados
//validar modulos matriculados
function BuscarModulosDuplicados() {
    var Didentidad = $("#Didentidad").val();

    if ($.trim(Didentidad) == "") {
        toastr.error("Ingrese identidad");
        $("#Didentidad").focus();
    } else {
        $("#info_estudiante").show();
        $("#info_tbl_modulo").show();
        $(".desactivarC").fadeIn(500);
        $.ajax({
            url: "Troya/Opcionmantenimiento/BuscarModulosDuplicados",
            type: "POST",
            data: {
                'Didentidad': Didentidad
            },
            dataType: "JSON",
            success: function(json) {
                if (json.success === true) {

                    $("#tbl_modulo_duplicado tbody").html('<tr><td colspan="8" class="center">Cargado...</td></tr>');
                    lista = '';
                    var j = 1;
                    icono = '<i class="fa fa-trash-o" aria-hidden="true" title="Eliminar"></i>';
                    if (json.lista.length !== 0) {
                        $.each(json.lista, function(key, data) {

                            lista += '<tr>';
                            lista += '<td>' + j + '</td>';
                            lista += '<td>' + data.codigo_curso + '</td>';
                            lista += '<td>' + data.nombre_modulo + '</td>';
                            lista += '<td>' + data.periodo + '</td>';
                            lista += '<td>' + data.nombre_sede + '/' + data.nombre_horario + '/' + data.dia_horario + '</td>';
                            lista += '<td>' + data.nombre_docente + ' ' + data.apellido_docente + '</td>';
                            lista += '<td>' + data.fecha_detalle_carga + '</td>';
                            lista += '<td><button data-toggle="tooltip" title="Click eliminar modulo"  class="btn btn-danger btn-sm" data-toggle="modal"  data-target="EliminarModuloDuplicado"    onclick="EliminarModuloDuplicado(' + data.id_detalle + ')">' + icono + '</td>';
                            lista += '</tr>';
                            j++;

                        });



                    } else {
                        lista = '<tr><td colspan="9" class="center">Sin resultados</td></tr>';
                        $("#tbl_modulo_duplicado tbody").html('');

                    }
                    $("#tbl_modulo_duplicado tbody").html(lista);


                } else {
                    $("#tbl_modulo_duplicado tbody").html('<tr><td colspan="9" style="text-align:center">¡No se encontraron resultados!</td></tr>');
                }
                $(".desactivarC").fadeOut(500);

            },
        });
    }
}
//informacion del estudiante
function InfoEstudiante() {
    var Didentidad = $("#Didentidad").val();
    $.ajax({
        url: "Troya/Opcionmantenimiento/InfoEstudiante",
        type: "POST",
        data: { 'Didentidad': Didentidad },
        dataType: "JSON",
        success: function(json) {
            if (json.success == true) {
                $("#Dnombre").html(json.nombre_estudiante + ' ' + json.apellido_estudiante);
                $("#Dprograma").html(json.nombre_programa);
                $("#Dsede").html(json.nombre_sede + '/' + json.nombre_horario + '/' + json.dia_horario);

            }
        }

    });
}
//funcion para eliminar el modulo duplicado
function EliminarModulo() {
    var txtidcarga = $("#txtidcarga").val();

    $(".desactivarC").fadeIn(500);
    $.ajax({
        url: "Troya/Opcionmantenimiento/EliminarModuloDuplicado",
        type: "POST",
        data: {
            'txtidcarga': txtidcarga,
        },
        dataType: "JSON",
        success: function(json) {
            if (json.success == true) {
                $("#ModalEliminarModulo").modal("hide");
                mensaje("!Información¡", json.mensaje, "warning");
                BuscarModulosDuplicados();
            } else {
                mensaje("!Información¡", json.mensaje, "warning");
                $("#ModalEliminarModulo").modal("hide");
            }
            $(".desactivarC").fadeOut();

        }
    });
}