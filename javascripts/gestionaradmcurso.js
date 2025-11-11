$(document).ready(function () {
    EstudianteSinCurso();
    $(".select2").select2({});
    combobox('programa_asignado', 'GranPa/Amdcurso/cargarProgramas', 'Seleccione programa');
    combobox('programa_copiar', 'GranPa/Amdcurso/cargarProgramas', 'Seleccione programa');
    combobox('todosCursos', 'GranPa/Amdcurso/CargarTodosCursosAMD', 'Seleccione programa');
    $('[data-toggle="tooltip"]').tooltip();
    listarTodosLosEstudiantesEnCurso();
});

function cancelarcopiapromocionestudiante() {
    $(".desactivarC").fadeIn(500);
    var txtid_curso = $("#txtid_curso").val();
    ListarEstudiantesGrupo(txtid_curso);
    $("#regreso").show();
    $("#copiador").hide();
    $(".desactivarC").fadeOut(500);
}

function confirmarCopias(params, fin) {
    $(".desactivarC").fadeIn(500);
    var listo = 0;
    var error = 0;
    params.forEach(element => {
        $.ajax({
            url: "GranPa/Amdcurso/RealizarCopiaDelEstudiante",
            type: "POST",
            data: element,
            dataType: "JSON",
            success: function (curso) {
                if (curso.success == true) {
                    listo = listo + 1;
                } else {
                    error = error + 1;
                }
            }
        });
        if (element == fin) {
            setTimeout(() => {
                $(".desactivarC").fadeOut(500);
                mensaje("¡Advertencia!", "Copias realizadas: " + listo + " / Copias erradas: " + error, "info");
                cancelarcopiapromocionestudiante();
            }, 1000);
        }
    });

}

function hacercopiapromocionestudiantes() {
    var arreglo = [];
    var obj = document.getElementsByClassName("input_checkbox_curso");
    var txtid_curso = $("#todosCursos").val();

    if (obj.length > 0) {
        cont = 0;
        $.each(obj, function (key, data_check) {
            if (data_check.checked) {
                cont++;
            }
        });
        if (cont == 0) {
            toastr.error("No ha seleccionado ningun estudiante")
        } else {
            if (txtid_curso != "") {
                $.each(obj, function (key, data_check) {
                    if (data_check.checked) {
                        var data = {
                            'id_curso': txtid_curso,
                            'id_inscripcion': ''
                        };
                        var campo = data_check.id.split('_')[1];
                        data.id_inscripcion = campo;
                        arreglo.push(data);
                    }

                });
                setTimeout(() => {
                    //console.log(arreglo);
                    confirmarCopias(arreglo, arreglo[arreglo.length - 1])
                }, 1000);
            } else {
                toastr.error("Seleccione el grupo al cual copiara a los estudiantes");
            }
        }

    } else {
        toastr.error("No hay estudiantes");
    }


}

function todos_los_estudiantes() {
    $(".desactivarC").fadeIn(500);
    var todos = document.getElementsByClassName("input_checkbox_curso");
    if ($("#todos_los_estudiantes").is(':checked')) {
        for (let i = 0; i < todos.length; i++) {
            var element = todos[i];
            element.checked = true;
        }
    } else {
        for (let i = 0; i < todos.length; i++) {
            var element = todos[i];
            element.checked = false;
        }
    }
    setTimeout(() => {
        $(".desactivarC").fadeOut(500);
    }, 1500);
}

function verificarselecciontodo() {
    var sw = 0;
    var todos = document.getElementsByClassName("input_checkbox_curso");
    for (let i = 0; i < todos.length; i++) {
        var element = todos[i];
        if (element.checked) {
            //console.log(sw);
        } else {
            sw++;
        }
    }
    setTimeout(() => {
        if (sw == 0) {
            document.getElementById('todos_los_estudiantes').checked = true;
        } else {
            document.getElementById('todos_los_estudiantes').checked = false;
        }
    }, 300);
}

function promoverEstudiantes() {
    var txtid_curso = $("#txtid_curso").val();
    $("#regreso").hide();
    $("#copiador").show();
    $.ajax({
        url: "GranPa/Amdcurso/ListarEstudiantesGrupo",
        type: "POST",
        data: {
            'id_curso': txtid_curso
        },
        dataType: "JSON",
        success: function (json) {
            if (json.success == true) {
                $("#tbl_estudiante tbody").html('<tr><td colspan="100%" class="center">Cargado...</td></tr>');
                style = '';
                lista = '';
                var i = 1;
                $("#tbl_estudiante thead").html(`
                    <th>
                        <label style="margin: 0px 9px; cursor: pointer;"><input onchange="todos_los_estudiantes()" title="Seleccionar todos" style="cursor: pointer;" type="checkbox" id="todos_los_estudiantes"></label>
                    </th>
                    <th style="pading: 0px 9px;">D. de Identidad</th>
                    <th style="pading: 0px 9px;">Nombre</th>
                    <th style="pading: 0px 9px;">Colegio</th>
                `);
                if (json.lista.length != 0) {
                    $.each(json.lista, function (key, data) {
                        if (i == 1) {
                            combobox('grupo_cambio', 'GranPa/Amdcurso/listarCursosPorPrograma?programa=' + data.id_programa, 'Seleccione curso');
                        }
                        lista += '<tr>';
                        lista += '<td style="pading: 0px 9px;">' + `
                        <label><input type="checkbox" onchange="verificarselecciontodo()" id="estudiante_${data.id_inscripcion}" value="${data.id_inscripcion}" style="cursor: pointer;" class="input_checkbox_curso"></label>
                        ` + '</td>';
                        lista += '<td style="pading: 0px 9px;">' + data.identificacion + '</td>';
                        lista += '<td style="pading: 0px 9px;">' + data.apellido_uno + ' ' + data.apellido_dos + ' ' + data.nombre_uno + ' ' + data.nombre_dos + '</td>';
                        lista += '<td style="pading: 0px 9px;">' + data.abreviatura_colegio + '</td>';
                        lista += '</tr>';
                        i++;
                    });

                } else {
                    lista = '<tr><td colspan="100%" class="center">Sin resultados</td></tr>';
                }
                $("#tbl_estudiante tbody").html(lista);
            } else {
                $("#tbl_estudiante tbody").html('<tr><td colspan="100%" style="text-align:center">' + json.mensaje + '</td></tr>');

            }
        },
    });
}

$("#grupo_copiar").change(() => {
    var grupo_copiar = $.trim($("#grupo_copiar").val());
    $("#divPeriodosCopiar").hide();
    if (grupo_copiar != '') {
        $.ajax({
            url: "GranPa/Amdcurso/buscarPeriodosCurso",
            type: "POST",
            data: {
                'codigo_curso': grupo_copiar
            },
            dataType: "JSON",
            success: function (response) {
                if (response.success) {
                    setTimeout(() => {
                        $("#divPeriodosCopiar").html(response.datos);
                        $("#divPeriodosCopiar").show();
                    }, 500);
                } else {
                    toastr.error(response.mensaje);
                }
            }
        });
    }
});

function RealizarCopiaDelEstudiante() {
    var programa_copiar = ($("#programa_copiar").val()).trim();
    var grupo_copiar = ($("#grupo_copiar").val()).trim();
    var inscipcion_copiar = ($("#inscipcion_copiar").val()).trim();
    var txtid_curso = $("#txtid_curso").val();
    var cosa = document.getElementsByName("cosa");
    var sw = false, index = 0;
    if (cosa !== null) {
        while (cosa[index] && !sw) {
            var element = cosa[index];
            if (element.checked == true) {
                sw = true;
            } else {
                index++;
            }
        }
    }
    setTimeout(() => {
        if (programa_copiar == '') {
            toastr.error("Elija un programa");
        } else if (grupo_copiar == '') {
            toastr.error("Elija un grupo");
        } else if (!sw) {
            toastr.error("Elija un periodo al menos");
        } else {
            $(".desactivarC").fadeIn(500);
            index = 0;
            while (cosa[index]) {
                var element = cosa[index];
                if (element.checked == true) {
                    $.ajax({
                        url: "GranPa/Amdcurso/RealizarCopiaDelEstudiante",
                        type: "POST",
                        data: {
                            'id_curso': element.id,
                            'id_inscripcion': inscipcion_copiar
                        },
                        dataType: "JSON",
                        success: function (response) {
                            if (response.success) {
                                toastr.success(response.mensaje);
                            } else {
                                toastr.error(response.mensaje);
                            }
                        }
                    });
                }
                index++;
            }
            setTimeout(() => {
                $("#confirmar_sacar").modal("hide");
                if (txtid_curso != '') {
                    ListarEstudiantesGrupo(txtid_curso);
                }
                $("#agregarGrupoPeriodo").modal("hide");
                $('#tbl_lista_estudiantes_nuevo').DataTable().ajax.reload();
                $('#tbl_lista_estudiantes_en_curso').DataTable().ajax.reload();
                $("#divPeriodosCopiar").html("");
                $("#divPeriodosCopiar").hide();
                $(".desactivarC").fadeOut(500);
            }, 1000);
        }
    }, 1000);
}

function agregarGrupoPeriodo(inscripcion) {
    $("#agregarGrupoPeriodo").modal("show");
    $("#agregarGrupoPeriodo form")[0].reset();
    $("#inscipcion_copiar").val(inscripcion);

    $("#programa_copiar").trigger("change");
    $.ajax({
        url: "GranPa/Amdcurso/verPeriodosAsignados",
        type: "POST",
        data: {
            'id_inscripcion': inscripcion
        },
        dataType: "JSON",
        success: function (response) {
            if (response.success) {
                $("#tbl_asignaciones tbody").html(response.cuerpo);
                $("#tbl_asignaciones thead").html(response.cabecera);
            } else {
                toastr.error(response.mensaje);
            }
            $(".desactivarC").fadeOut(500);
        }
    });
}

$("#programa_copiar").change(() => {
    var programa_copiar = $("#programa_copiar").val();
    if (programa_copiar != "") {
        combobox('grupo_copiar', 'GranPa/Amdcurso/listarCursosPorPrograma?programa=' + programa_copiar, 'Seleccione curso');
    } else {
        $("#grupo_copiar").html(`
            <option value="">Seleccione curso</option>
        `);
    }
});

function listarTodosLosEstudiantesEnCurso() {
    $(".desactivarC").fadeIn(500);
    $('#tbl_lista_estudiantes_en_curso').dataTable({
        ajax: "GranPa/Amdcurso/listarTodosLosEstudiantesEnCurso",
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
            { "class": "center", "orderable": true }, //column 3
            { "class": "center", "orderable": true }, //column 4
            { "class": "center", "orderable": true }, //column 5
            { "class": "center", "orderable": true }, //column 6
            { "class": "center", "orderable": true }, //column 7
            { "class": "center", "orderable": true }, //column 8
            { "class": "center", "orderable": true }, //column 9
            //{ "class": "center", "orderable": true }, //column 10
            //{ "class": "center", "orderable": true }, //column 11
            { "class": "center", "orderable": false }, //column 12

        ],
        initComplete: function (oSettings, json) {
            // $('[data-rel="tooltip"]').tooltip(); 
            $(".desactivarC").fadeOut(500);
        },
        "iDisplayLength": 20
    });
}

$("#filter_tbl_estudiante").on("keyup", function () {
    var value = $.trim($(this).val().toLowerCase());
    $("#tbl_estudiante tr").filter(function () {
        $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
    });
});

function sacarDelGrupo(idpersona, curso, nombre_persona) {
    $("#span_nombre_persona").html(nombre_persona);
    //$("#txtid_curso").val(curso);
    $("#txtid_estudiante").val(idpersona);
    combobox('grupoEliminar', 'GranPa/Amdcurso/listarGruposCarga?id_inscripcion=' + idpersona, 'Seleccionar grupo');
    $("#confirmar_sacar").modal("show");
}

function confirmar_sacar() {
    $(".desactivarC").fadeIn(500);
    var grupoEliminar = $("#grupoEliminar").val();
    var txtid_estudiante = $("#txtid_estudiante").val();
    if (grupoEliminar == '') {
        toastr.error("Elija el grupo para confirmar");
    } else {
        $.ajax({
            url: "GranPa/Amdcurso/sacarDelGrupo",
            type: "POST",
            data: {
                'id_curso': grupoEliminar,
                'id_inscripcion': txtid_estudiante
            },
            dataType: "JSON",
            success: function (response) {
                if (response.success) {
                    toastr.success(response.mensaje);
                    $("#confirmar_sacar").modal("hide");
                    setTimeout(() => {
                        if (txtid_curso != '') {
                            ListarEstudiantesGrupo(txtid_curso);
                        }
                        $('#tbl_lista_estudiantes_nuevo').DataTable().ajax.reload();
                        $('#tbl_lista_estudiantes_en_curso').DataTable().ajax.reload();
                    }, 1000);
                } else {
                    toastr.error(response.mensaje);
                }
                $(".desactivarC").fadeOut(500);
            }
        });
    }
}
function recargar_pestana_uno() {
    $(".desactivarC").fadeIn(500);
    $('#tbl_lista_estudiantes_nuevo').DataTable().ajax.reload();
    $(".desactivarC").fadeOut(5000);
}

function recargar_pestana_tres() {
    $(".desactivarC").fadeIn(500);
    $('#tbl_lista_estudiantes_en_curso').DataTable().ajax.reload();
    $(".desactivarC").fadeOut(5000);
}

function cambiarDeGrupo(idpersona, curso, id_programa) {
    $("#grupo_cambio").val(curso);
    $("#txtid_curso").val(curso);
    $("#txtid_estudiante").val(idpersona);
    $("#select2").trigger("change");
    if (id_programa != "" || id_programa != undefined || id_programa != null) {
        combobox('grupo_cambio', 'GranPa/Amdcurso/listarCursosPorPrograma?programa=' + id_programa, 'Seleccione curso');
    }
    $("#cambiarGrupo").modal("show");
}

function confirmar_cambiar() {
    var id_curso_destino = $("#grupo_cambio").val();
    var id_curso_origen = $("#txtid_estudiante").val();
    var id_inscripcion = $("#txtid_estudiante").val();
    if (id_curso_destino != "") {
        $.ajax({
            url: "GranPa/Amdcurso/cambiarDeGrupo",
            type: "POST",
            data: {
                'id_curso_destino': id_curso_destino,
                'id_curso_origen': id_curso_origen,
                'id_inscripcion': id_inscripcion
            },
            dataType: "JSON",
            success: function (response) {
                if (response.success) {
                    toastr.success(response.mensaje);
                    $("#cambiarGrupo").modal("hide");
                    ListarEstudiantesGrupo(id_curso_origen);
                    $('#tbl_lista_estudiantes_en_curso').DataTable().ajax.reload();
                    $('#tbl_lista_estudiantes_nuevo').DataTable().ajax.reload();
                } else {
                    toastr.error(response.mensaje);
                }
                $(".desactivarC").fadeOut(500);
            }
        });
    } else {
        toastr.error("Elija el grupo donde moverá al estudiante");
    }

}

$("#curso_destino").change(() => {
    var curso_destino = $("#curso_destino").val();
    if (curso_destino != '') {
        $.ajax({
            url: "GranPa/Amdcurso/buscarPeriodosCurso",
            type: "POST",
            data: {
                'codigo_curso': curso_destino
            },
            dataType: "JSON",
            success: function (response) {
                if (response.success) {
                    if (response.hgdsad.length > 0) {
                        var html = '';
                        response.hgdsad.forEach(element => {
                            html += `<div><label style="cursor: pointer;"><input style="cursor: pointer;" type="checkbox" name="dsgfsadsad" id="${element.id_curso}"> ${element.nombre_periodo} :: ${element.nombre_sede} :: ${element.nombre_docente}</label></div>`;
                        });
                        $("#periodo_curso").html(html);
                    } else {
                        $("#periodo_curso").html("Hay un error inesperado aquí en esta parte.");
                    }
                    $("#div_info").show();
                }
            }
        });
    } else {
        $("#div_info").hide();
    }
});

function Busquedacursos() {

    $("#resultado").hide();
    $("#res_asignar_carga").hide();
    $("#div_modulos_vistos").hide();

    var consulta;
    $("#buscarcursos").focus();
    consulta = $("#buscarcursos").val();
    if (consulta.length == 0) {
        $("#resultado_cursos").empty();
        $("#resultado_cursos").hide();
        $("#tbl_modulos_por_programar tbody").html('');
        $("#tbl_modulos_vistos tbody").html('');
    } else {
        $.ajax({
            type: "POST",
            url: 'developer/Models/BusquedaCursos.php',
            data: "b=" + consulta,
            dataType: "html",
            error: function () { alert("error petición ajax"); },
            success: function (data) {
                $("#resultado_cursos").show();
                $("#resultado_cursos").empty();
                $("#resultado_cursos").append(data).fadeIn(5000);
            }
        });
    }
}

function RegresarBuscarCurso() {
    $(".desactivarC").fadeIn(500);
    $("#divbuscarcurso").show();
    $("#resultado_cursos").show();
    $("#resultado").hide();
    $("#tbl_modulos_vistos tbody").html('');
    $("#resultado").hide();
    $(".desactivarC").fadeOut(500);
    Busquedacursos();
}

function ListarEstudiantesGrupo(params) {
    $.ajax({
        url: "GranPa/Amdcurso/ListarEstudiantesGrupo",
        type: "POST",
        data: {
            'id_curso': params
        },
        dataType: "JSON",
        success: function (json) {
            if (json.success == true) {
                $("#tbl_estudiante tbody").html('<tr><td colspan="100%" class="center">Cargado...</td></tr>');
                style = '';
                lista = '';
                var i = 1;
                $("#tbl_estudiante thead").html(`
                    <th>#</th>
                    <th>D. de Identidad</th>
                    <th>Nombre</th>
                    <th>Colegio</th>
                    <th style="width: 135px;">Acción</th>
                `);
                if (json.lista.length != 0) {
                    $.each(json.lista, function (key, data) {
                        if (i == 1) {
                            combobox('grupo_cambio', 'GranPa/Amdcurso/listarCursosPorPrograma?programa=' + data.id_programa, 'Seleccione curso');
                        }
                        lista += '<tr>';
                        lista += '<td>' + i + '</td>';
                        lista += '<td>' + data.identificacion + '</td>';
                        lista += '<td>' + data.apellido_uno + ' ' + data.apellido_dos + ' ' + data.nombre_uno + ' ' + data.nombre_dos + '</td>';
                        lista += '<td>' + data.abreviatura_colegio + '</td>';
                        lista += '<td>' + `
                            
                            <div class="btn btn-danger fa fa-ban btn-sm" title="SACAR DEL GRUPO" onclick="sacarDelGrupo(${data.id_inscripcion},${data.id_curso},'${data.apellido_uno + ' ' + data.apellido_dos + ' ' + data.nombre_uno + ' ' + data.nombre_dos}');"></div>
                            <div class="btn btn-info fa fa-plus btn-sm" title="DUPLICAR ESTUDIANTE EN OTRO PERIODO" onclick="agregarGrupoPeriodo(${data.id_inscripcion});"></div>
                        ` + '</td>';
                        //<div class="btn btn-warning fa fa-refresh btn-sm" title="CAMBIAR DE GRUPO" onclick="cambiarDeGrupo(${data.id_inscripcion},${data.id_curso});"></div>
                        lista += '</tr>';
                        i++;
                    });

                } else {
                    lista = '<tr><td colspan="100%" class="center">Sin resultados</td></tr>';
                }
                $("#tbl_estudiante tbody").html(lista);
            } else {
                $("#tbl_estudiante tbody").html('<tr><td colspan="100%" style="text-align:center">' + json.mensaje + '</td></tr>');

            }
        },
    });
}

//funcion para la abrir el formulario de carga academica
function AbrirFormularioCarga(id_curso, codigo_curso, nombre_horario, dia_horario, nombre_programa, nombre_sede, nombre_periodo, idhorario, idperiodo, idsede, idprograma) {
    $(".desactivarC").fadeIn(500);
    $("#curso").val(id_curso);
    $("#txtid_curso").val(id_curso);
    $("#codigo_curso").val(codigo_curso);
    $("#nombre_horario").val(nombre_horario);
    $("#dia_horario").val(dia_horario);
    $("#nombre_programa").val(nombre_programa);
    $("#nombre_sede").val(nombre_sede);
    $("#sede").val(idsede);
    $("#horario").val(idhorario);
    $("#periodoinicio").val(idperiodo);
    $("#programa").val(idprograma);
    $("#Scurso").html(codigo_curso);
    $("#Sprograma").html(nombre_programa);
    $("#Shorario").html(nombre_sede + '/' + nombre_horario + '/' + dia_horario);
    $("#Speriodo").html(nombre_periodo);
    $("#buscarcursos").val('');
    ListarEstudiantesGrupo(id_curso);
    $("#resultado").show();
    $("#divbuscarcurso").hide();
    $(".desactivarC").fadeOut(500);
}

function cambiarPrograma() {
    var id_inscripcion = $("#txtid_estudiante").val();
    var programa_asignado = $("#programa_asignado").val();
    if (programa_asignado == '') {
        toastr.error("Seleccione un programa.");
    } else {
        $(".desactivarC").fadeIn(500);
        $.ajax({
            url: "GranPa/Amdcurso/cambiarPrograma",
            type: "POST",
            data: {
                'id_inscripcion': id_inscripcion,
                'id_programa': programa_asignado
            },
            dataType: "JSON",
            success: function (json) {
                if (json.success === true) {
                    toastr.success(json.mensaje);
                    $('#tbl_lista_estudiantes_nuevo').DataTable().ajax.reload();
                    $('#tbl_lista_estudiantes_en_curso').DataTable().ajax.reload();
                    $("#modal_cambiar_programa").modal("hide");
                } else {
                    toastr.error(json.mensaje);
                }
                $(".desactivarC").fadeOut(500);
            },
        });
    }
}

function ModalCambiarPrograma(id_inscripcion, id_programa) {
    $("#modal_cambiar_programa").modal("show");
    $("#programa_asignado").val(id_programa);
    $("#txtid_estudiante").val(id_inscripcion);
    $(".select2").trigger("change");
}

function asignarCurso() {

    var curso_destino = $("#curso_destino").val();
    var id_inscripcion = $("#txtid_estudiante").val();
    var periodosSeleccionados = document.getElementsByName('dsgfsadsad');
    var sw = false, index = 0;
    if (periodosSeleccionados !== null) {
        while (periodosSeleccionados[index] && !sw) {
            var element = periodosSeleccionados[index];
            if (element.checked == true) {
                sw = true;
            } else {
                index++;
            }
        }
    }
    setTimeout(() => {
        if (curso_destino == '') {
            toastr.error("Selecciona el grupo destino, al cual el estudiante estará.");
            $("#curso_destino").focus();
        } else if (!sw) {
            toastr.error("Elija un periodo al menos");
        } else {
            $(".desactivarC").fadeIn(500);
            index = 0;
            while (periodosSeleccionados[index]) {
                var element = periodosSeleccionados[index];
                if (element.checked == true) {
                    $.ajax({
                        url: "GranPa/Amdcurso/realizarAsignacionDeCursoAlEstudianteSinCurso",
                        type: "POST",
                        data: {
                            'id_inscripcion': id_inscripcion,
                            'id_curso': element.id
                        },
                        dataType: "JSON",
                        success: function (json) {
                            if (json.success === true) {
                                toastr.success(json.mensaje);
                            } else {
                                toastr.error(json.mensaje);
                            }
                        },
                    });
                }
                index++;
            }
            setTimeout(() => {
                $('#tbl_lista_estudiantes_nuevo').DataTable().ajax.reload();
                $('#tbl_lista_estudiantes_en_curso').DataTable().ajax.reload();
                $("#modalAsignarCursoAEstudiante").modal("hide");
                $(".desactivarC").fadeOut(500);
            }, 500);
        }
    }, 500);
}

function ModalMoverEstudianteNuevo(idestudiante, programa) {
    $("#txtid_estudiante").val(idestudiante);
    combobox('curso_destino', 'GranPa/Amdcurso/listarCursosPorPrograma?programa=' + programa, 'Seleccione curso');
    $("#modalAsignarCursoAEstudiante").modal("show");
    $("#div_info").hide();
}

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
            { "class": "center", "orderable": false }, //column 6

        ],
        initComplete: function (oSettings, json) {
            // $('[data-rel="tooltip"]').tooltip(); 
        },
        "iDisplayLength": 20
    });
}


