$(document).ready(function () {
    combobox('periodo', 'Marge/Inscripcion/CargarPeriodo', 'Seleccione periodo...');
    $(".select2").select2({});
    $("#resultado").hide();
    combobox('programa_general', 'Articula/Colegio/cargarProgramas', 'Seleccione programa...');
    combobox('programa_general_notas', 'Articula/Colegio/cargarProgramas', 'Seleccione programa...');
    combobox('colegio_general', 'Marge/Inscripcion/CargarColegio', 'Seleccione colegio...');
    combobox('colegio_general_varios', 'Marge/Inscripcion/CargarColegio', 'Seleccione colegio...');
    combobox('grupo_general', 'Articula/Colegio/CargarTodosCursosAMD', 'Seleccione un grupo...');
    combobox('campo_docente', 'Articula/Colegio/CargarDocentes', 'Seleccione un docente...');
    combobox('docente_notas', 'Articula/Colegio/CargarDocentes', 'Seleccione un docente...');
    $("#listarPorProgramaPeriodo").hide();
});

function listarNotasPorPrograma() {
    var Dnperiodo = $("#periodo_programa_general_notas").val();
    var programa = $("#programa_general_notas").val();

    $('.desactivarC').fadeIn(500);

    $.ajax({
        url: "Articula/Colegio/listarNotasPorPrograma",
        type: "POST",
        data: {
            'periodo': Dnperiodo,
            'programa': programa
        },

        dataType: "JSON",
        success: function (json) {

            if (json.success == true) {
                $("#tbl_notas_programa tbody").html('<tr><td colspan="13" class="center">Cargado...</td></tr>');
                listado = '';
                var i = 1;
                var min = $("#SNotaMinima").val();
                var max = $("#SNotaMaxima").val();

                if (json.listado.length != 0) {
                    $.each(json.listado, function (key, data) {
                        var falla = data.falla;
                        var desempeno = data.desempeno;
                        var producto = data.producto;
                        var conocimiento = data.conocimiento;
                        var definitiva = data.definitiva;

                        if (desempeno >= 0) { desempeno = data.desempeno; } else { desempeno = ''; };
                        if (producto >= 0) { producto = data.producto; } else { producto = ''; };
                        if (conocimiento >= 0) { conocimiento = data.conocimiento; } else { conocimiento = ''; };
                        if (definitiva >= 0) { definitiva = data.definitiva; } else { definitiva = ''; };

                        listado += '<tr>';
                        listado += '<td>' + i + '</td>';
                        listado += '<td>' + data.identificacion + '</td>';
                        listado += '<td>' + data.apellido_estudiante + ' ' + data.apellido_dos_estudiante + ' ' + data.nombre_estudiante + ' ' + data.nombre_dos_estudiante + '</td>';
                        listado += '<td>' + data.modulo + '</td>';
                        listado += '<td style="text-align:center">' + conocimiento + '<div id="rescon' + i + '"></div></td>';
                        listado += '<td style="text-align:center">' + desempeno + '</div></td>';
                        listado += '<td style="text-align:center">' + producto + '</di></td>';
                        if (definitiva >= min) {
                            listado += '<td  name="def' + i + '"   id="def' + i + '" style="color:black; font-size:15px; text-align: center;" >' + definitiva + '<div id="resdef' + i + '"></di></td>';
                        } else {
                            listado += '<td  name="def' + i + '"   id="def' + i + '" style="color:red; font-size:15px; text-align: center;" >' + definitiva + '<div id="resdef' + i + '"></di></td>';
                        }
                        listado += '</tr>';
                        i++;
                    });
                    var pro = document.getElementById("programa_general_notas");
                    var selected_pro = pro.options[pro.selectedIndex].text;
                    var per = document.getElementById("periodo_programa_general_notas");
                    var selected_per = per.options[per.selectedIndex].text;
                    $(".info_curso_notas_programa").html(selected_pro + '/' + selected_per);
                } else {
                    listado = '<tr><td colspan="100%" class="text-center">!No se encontraron notas registradas!</td></tr>';
                }
                $("#tbl_notas_programa tbody").html(listado);
            } else {
                $("#tbl_notas_programa tbody").html('<tr><td colspan="100%" style="text-align:center">!No se encontraron notas registradas!</td></tr>');
            }
        },

    }).done(function (data) {
        $('.desactivarC').fadeOut(500);
    });
}

$("#periodo_programa_general_notas").change(() => {
    var periodo_programa_general_notas = $("#periodo_programa_general_notas").val();
    if (periodo_programa_general_notas != '') {
        listarNotasPorPrograma();
        $("#div_tbl_notas_programa").show();
    } else {
        $("#div_tbl_notas_programa").hide();
    }
});

$("#programa_general_notas").change(() => {
    var programa_general_notas = $("#programa_general_notas").val();
    if (programa_general_notas != '') {
        combobox('periodo_programa_general_notas', 'Articula/Colegio/listarPeriodosPorPrograma?programa=' + programa_general_notas, 'Seleccione un periodo...');
    } else {
        $("#periodo_programa_general_notas").html(`
            <option value="">Seleccione un periodo...</option>
        `);
    }
    $("#div_tbl_notas_programa").hide();
});

$("#docente_notas").change(() => {
    var docente_notas = $("#docente_notas").val();
    if (docente_notas != "") {
        combobox('docente_periodo_notas', 'Botija/Cargadocente/CargarPeriodoCarga?docentes=' + docente_notas, 'Seleccione un periodo...');
    } else {
        $("#docente_periodo_notas").html(`
            <option value="">Seleccione un periodo...</option>
        `);
    }
    $("#div_tbl_notas_curso").hide();
    $("#docente_curso_notas").html(`
        <option value="">Seleccione un grupo...</option>
    `);
    $("#docente_modulo_notas").html(`
        <option value="">Seleccione un Modulo...</option>
    `);
});

$("#docente_periodo_notas").change(() => {
    var docente_notas = $("#docente_notas").val();
    var docente_periodo_notas = $("#docente_periodo_notas").val();
    if (docente_periodo_notas != "") {
        combobox('docente_curso_notas', 'Botija/Cargadocente/CargarCursosNotas?docentes=' + docente_notas + '&periodos=' + docente_periodo_notas, 'Seleccione un grupo...');
    } else {
        $("#docente_curso_notas").html(`
            <option value="">Seleccione un grupo...</option>
        `);
    }
    $("#div_tbl_notas_curso").hide();
    $("#docente_modulo_notas").html(`
        <option value="">Seleccione un Modulo...</option>
    `);
});

$("#docente_curso_notas").change(() => {
    var docente_curso_notas = $("#docente_curso_notas").val();
    if (docente_curso_notas != "") {
        $.ajax({
            url: "Botija/Cargadocente/listarModulos",
            type: "GET",
            data: {
                'curso': docente_curso_notas
            },
            dataType: "JSON",
            success: function (json) {
                if (json.success == true) {
                    $("#docente_modulo_notas").html(json.datos);
                } else {
                    alert(json.mensaje);
                }
            }
        });
    } else {
        $("#docente_modulo_notas").html(`
            <option value="">Seleccione un Modulo...</option>
        `);
    }
    $("#div_tbl_notas_curso").hide();
});

$("#docente_modulo_notas").change(() => {
    var docente_modulo_notas = $("#docente_modulo_notas").val();
    if (docente_modulo_notas != '') {
        ListarNotas();
        $("#div_tbl_notas_curso").show();
    } else {
        $("#div_tbl_notas_curso").hide();
    }
});

function ListarNotas() {
    var Dndocente = $("#docente_notas").val();
    var Dnperiodo = $("#docente_periodo_notas").val();
    var Dncurso = $("#docente_curso_notas").val();
    var modulo = $("#docente_modulo_notas").val();

    $('.desactivarC').fadeIn(500);

    $.ajax({
        url: "Botija/Cargadocente/listarNotas",
        type: "POST",
        data: {
            'curso': Dncurso,
            'periodo': Dnperiodo,
            'docente': Dndocente,
            'modulo': modulo
        },

        dataType: "JSON",
        success: function (json) {

            if (json.success == true) {
                $("#tbl_notas_curso tbody").html('<tr><td colspan="13" class="center">Cargado...</td></tr>');
                listado = '';
                var i = 1;
                var min = $("#SNotaMinima").val();
                var max = $("#SNotaMaxima").val();

                if (json.listado.length != 0) {
                    $.each(json.listado, function (key, data) {
                        var falla = data.falla;
                        var desempeno = data.desempeno;
                        var producto = data.producto;
                        var conocimiento = data.conocimiento;
                        var definitiva = data.definitiva;

                        if (desempeno >= 0) { desempeno = data.desempeno; } else { desempeno = ''; };
                        if (producto >= 0) { producto = data.producto; } else { producto = ''; };
                        if (conocimiento >= 0) { conocimiento = data.conocimiento; } else { conocimiento = ''; };
                        if (definitiva >= 0) { definitiva = data.definitiva; } else { definitiva = ''; };

                        listado += '<tr>';
                        listado += '<td>' + i + '</td>';
                        listado += '<td>' + data.identificacion + '</td>';
                        listado += '<td>' + data.apellido_estudiante + ' ' + data.apellido_dos_estudiante + ' ' + data.nombre_estudiante + ' ' + data.nombre_dos_estudiante + '<input type="hidden" name="notamin' + i + '" id="notamin' + i + '" value="' + min + '" ><input type="hidden" name="idmatricula' + i + '"  id="idmatricula' + i + '" value="' + data.idmatricula + '" >' + '</td>';
                        listado += '<td style="text-align:center">' + conocimiento + '<div id="rescon' + i + '"></div></td>';
                        listado += '<td style="text-align:center">' + desempeno + '</div></td>';
                        listado += '<td style="text-align:center">' + producto + '</di></td>';
                        if (definitiva >= min) {
                            listado += '<td  name="def' + i + '"   id="def' + i + '" style="color:black; font-size:15px; text-align: center;" >' + definitiva + '<div id="resdef' + i + '"></di></td>';
                        } else {
                            listado += '<td  name="def' + i + '"   id="def' + i + '" style="color:red; font-size:15px; text-align: center;" >' + definitiva + '<div id="resdef' + i + '"></di></td>';
                        }
                        listado += '</tr>';
                        i++;
                    });
                    var doc = document.getElementById("docente_notas");
                    var selected_doc = doc.options[doc.selectedIndex].text;
                    var grup = document.getElementById("docente_curso_notas");
                    var selected_grup = grup.options[grup.selectedIndex].text;
                    var mod = document.getElementById("docente_modulo_notas");
                    var selected_mod = mod.options[mod.selectedIndex].text;
                    var per = document.getElementById("docente_periodo_notas");
                    var selected_per = per.options[per.selectedIndex].text;
                    $(".info_curso_notas").html(selected_doc + '/' + selected_grup + '/' + selected_mod + '/' + selected_per);
                } else {
                    listado = '<tr><td colspan="100%" class="text-center">!No se encontraron notas registradas!</td></tr>';
                }
                $("#tbl_notas_curso tbody").html(listado);
            } else {
                $("#tbl_notas_curso tbody").html('<tr><td colspan="100%" style="text-align:center">!No se encontraron notas registradas!</td></tr>');
            }
        },

    }).done(function (data) {
        $('.desactivarC').fadeOut(500);
    });
}

$("#campo_docente").change(() => {
    var campo = $("#campo_docente").val();
    if (campo != '') {
        combobox('periodo_docente', 'Botija/Cargadocente/CargarPeriodoCarga?docentes=' + campo, 'Seleccione un periodo...');
    } else {
        $("#periodo_docente").html(`
            <option value="">Seleccione un periodo...</option>
        `);
    }
    $("#curso_docente").html(`
        <option value="">Seleccione un grupo...</option>
    `);
    $("#listarPorDocentePeriodo").hide();
});

$("#periodo_docente").change(() => {
    var campo = $("#periodo_docente").val();
    var doc = $("#campo_docente").val();
    if (campo != '') {
        combobox('curso_docente', 'Botija/Cargadocente/CargarCursosNotas?docentes=' + doc + '&periodos=' + campo, 'Seleccione un grupo...');
    } else {
        $("#curso_docente").html(`<option value="">Seleccione un grupo...</option>`);
    }
    $("#listarPorDocentePeriodo").hide();
});

$("#curso_docente").change(() => {
    var curso = $("#curso_docente").val();
    if (curso != '') {
        $('.desactivarC').fadeIn(500);
        $.ajax({
            url: "Articula/Colegio/listarPorCursoGeneral",
            type: "GET",
            data: {
                'curso': curso
            },
            dataType: "JSON",
            success: function (json) {
                if (json.success == true) {
                    $("#listarPorDocentePeriodo").show();
                    $("#tabla_oculta_curso_periodo_general tbody").html('<tr><td colspan="100%" class="center">Cargado...</td></tr>');
                    listacurso = '';
                    var j = 1;
                    if (json.cuerpo_tabla_vista.length !== 0) {
                        $("#asistencia-docente-curso thead").html(json.cabecera_tabla_vista);
                        $("#asistencia-docente-curso tbody").html(json.cuerpo_tabla_vista);

                        $("#tabla_oculta_docente_curso_periodo thead").html(json.cabecera_tabla_oculta);
                        $("#tabla_oculta_docente_curso_periodo tbody").html(json.cuerpo_tabla_oculta);

                    } else {
                        $("#tabla_oculta_docente_curso_periodo tbody").html('');
                        listacurso = '<tr><td colspan="100%" class="center">Sin resultados</td></tr>';
                    }

                } else {
                    alert(json.mensaje);
                }
            }
        }).done(function (data) {
            $('.desactivarC').fadeOut(500);
        });

    } else {
        $("#listarPorDocentePeriodo").hide();
    }
});

$("#colegio_general_varios").change(() => {
    var colegio_general_varios = $("#colegio_general_varios").val();
    if (colegio_general_varios != "") {
        $.ajax({
            url: "Articula/Colegio/listarPeriodosColegio",
            type: "GET",
            data: {
                'colegio': colegio_general_varios
            },
            dataType: "JSON",
            success: function (json) {
                if (json != '') {
                    var i = 1;
                    var html = '';
                    $.each(json, function (key, data) {
                        html += `<label><input type="checkbox" onclick="check();" class="listado_check" name="check_periodo" id="check_periodo_${i}" value="${data.cod}"> ${data.nombre}</label>`;
                        i++;
                    });
                    $(".periodo_general_colegio_varios").html(html);
                    $("#div_periodo_general_colegio_varios").show();
                } else {
                    $(".periodo_general_colegio_varios").html("");
                    $("#div_periodo_general_colegio_varios").hide();
                }
                $(".listar_periodo_general_colegio_varios").hide();
                $("#excel_consultar_periodo_general_colegio_varios").hide();
            }
        });
    } else {
        $(".periodo_general_colegio_varios").html("");
        $("#div_periodo_general_colegio_varios").hide();
        $(".listar_periodo_general_colegio_varios").hide();
    }
});

function check() {
    document.getElementById("btn_consultar_periodo_general_colegio_varios").disabled = true;
    var array = document.getElementsByName("check_periodo");
    var arreglo = [];
    for (let i = 0; i < array.length; i++) {
        const element = array[i];
        if (element.checked) {
            arreglo.push((element.value).toString());
        }
    }
    setTimeout(() => {
        $("#variable_periodo_general_colegio_varios").val(arreglo.toString());
        document.getElementById("btn_consultar_periodo_general_colegio_varios").disabled = false;
        if (arreglo.length < 1) {
            document.getElementById("btn_consultar_periodo_general_colegio_varios").disabled = true;
            $("#variable_periodo_general_colegio_varios").val("");
        }
        $(".listar_periodo_general_colegio_varios").hide();
        $("#excel_consultar_periodo_general_colegio_varios").hide();
    }, 500);
}

function consultar_periodo_general_colegio_varios() {
    var colegio_general_varios = $("#colegio_general_varios").val();
    var lista = $("#variable_periodo_general_colegio_varios").val();
    if (colegio_general_varios == "") {
        toastr.error("Seleccione colegio a consultar");
        $("#colegio_general_varios").focus();
    } else if (lista == "") {
        toastr.error("Seleccione periodos a consultar");
    } else {
        $(".desactivarC").fadeIn(500);
        $.ajax({
            url: "Articula/Colegio/listarPorColegioGeneralVariosPeriodos",
            type: "POST",
            data: {
                'colegio': colegio_general_varios,
                'periodo': lista
            },
            dataType: "JSON",
            success: function (json) {
                if (json.success == true) {
                    $("#tabla_periodo_general_colegio_varios thead").html(json.cabecera);
                    $("#tabla_periodo_general_colegio_varios tbody").html(json.cuerpo);
                    $(".listar_periodo_general_colegio_varios").show();
                    $("#excel_consultar_periodo_general_colegio_varios").show();
                    document.getElementById("btn_consultar_periodo_general_colegio_varios").disabled = true;
                } else {
                    swal("¡Error inesperado!", json.mensaje, "error");
                    $("#excel_consultar_periodo_general_colegio_varios").hide();
                }
                $(".desactivarC").fadeOut(500);
            }
        });
    }
}

function guardarCelular(elemento, id) {
    var valor = (elemento.value).trim();
    if (valor != '') {
        $.ajax({
            url: "Articula/Colegio/guardarCelular",
            type: "POST",
            data: {
                'celular': valor,
                'id_inscripcion': id
            },
            dataType: "JSON",
            success: function (json) {
                if (json.success == true) {
                    toastr.success(json.mensaje);
                } else {
                    swal("¡Error inesperado!", json.mensaje, "error");
                }
            }
        });
    }
}

/// consultar cantidad de dias
/// consntruir cabecera
/// agregar las asistencias 
/// listar asistencias en orden por fecha
/// diseñar cuadro de asistencias
///     -------------------------
///     | \ / | comentario...   |
///     | / \ | seguimiento...  |
///     -------------------------
/// añadir evento onclick para el icono de la asistencia, comentario y seguimeinto, los dos ultimos abriran un modal para añadir un comentario sobre esa asistencia 
/// en el caso docente tiene habilitado asitencia y comentario. dejo oculto el seguimiento para el docente mas adelante se mostrará si asi lo piden
/// en el caso auxiliar de articulacion tendra habilitado seguimiento, pero no podra editar la asitencia

function modal_comentarios_docente(id_asistencia, comentario_docente) {
    $("#modal_comentarios_docente").modal("show");
    $("#comentarios_docente").val(comentario_docente);
}

function modal_seguimiento(id_asistencia, comentario, index) {
    $("#modal_seguimiento").modal("show");
    $("#comentarios_seguimiento").val(comentario);
    $("#id_seguimiento").val(id_asistencia);
    $("#btn-guardar-seguimiento").attr("onclick", "guardarSeguimiento(" + index.id + ")");
}

function guardarSeguimiento(params) {
    //guardar seguimiento
    //si se guarda añadir clase para pintar el icono y cambiar parametro comentario del onclick, de lo contrario lo contrario
    var comentarios_seguimiento = $("#comentarios_seguimiento").val().trim();
    var id_seguimiento = $("#id_seguimiento").val().trim();
    $.ajax({
        url: "Articula/Colegio/guardarSeguimiento",
        type: "POST",
        data: {
            "comentario": comentarios_seguimiento,
            "id_seguimiento": id_seguimiento
        },
        dataType: "JSON",
        success: function (json) {
            if (json.success == true) {
                console.log(json);
                if (comentarios_seguimiento != "") {
                    if (params.classList.contains('marcar_seguimiento')) {
                        console.log("Hola");
                    } else {
                        params.classList.add('marcar_seguimiento');
                    }
                } else {
                    params.classList.remove('marcar_seguimiento');
                }
                $("#" + params.id).attr("onclick", `modal_seguimiento(${id_seguimiento}, '${comentarios_seguimiento}', this)`);
                $("#modal_seguimiento").modal("hide");
                toastr.success(json.mensaje);
                $('#curso_general').trigger('change');
            } else {
                console.error(json);
                swal("¡Error inesperado!", json.mensaje, "error");
            }
            $(".desactivarC").fadeOut(500);
        }
    });
}

function realizarAsistencia(id_asistencia, estado_asistencia, elemento, espera) {
    /* espera.style.display = "block";
    elemento.style.display = "none";
    setTimeout(() => {
        if (elemento.classList.contains('fa-times')) {
            elemento.classList.remove('fa-times');
            elemento.classList.add('fa-check');
            toastr.success("Asistencia marcada");
        } else {
            elemento.classList.add('fa-times');
            elemento.classList.remove('fa-check');
            toastr.warning("Asistencia removida");
        }
        espera.style.display = "none";
        elemento.style.display = "block";
    }, 1000); */
}

function verificar_nuevos_para_la_fecha() {
    var curso = $("#curso_general").val();
    if (curso != '') {
        $(".desactivarC").fadeIn(500);
        $.ajax({
            url: "Articula/Colegio/verificar_nuevos_para_la_fecha",
            type: "POST",
            data: {
                "curso": curso
            },
            dataType: "JSON",
            success: function (json) {
                if (json.success == true) {
                    console.log(json);
                } else {
                    console.error(json);
                }
            }
        });
    } else {
        toastr.error("Seleccione los parametros de busqueda");
        $("#listarPorCursoGeneral").hide();
    }
}

$("#grupo_general").change(() => {
    var grupo_general = $("#grupo_general").val().trim();
    $("#listarPorCursoGeneral").hide();
    if (grupo_general != "") {
        combobox("curso_general", "Articula/Colegio/CargarTodosPeriodosCursosAMD?curso=" + grupo_general, "Selecione periodo...");
    } else {
        $("#curso_general").html(`
            <option value="">Selecione periodo...</option>
        `);
    }
});

$("#curso_general").change(() => {
    verificar_nuevos_para_la_fecha();
    setTimeout(() => {
        var curso = $("#curso_general").val();
        if (curso != '') {
            $.ajax({
                url: "Articula/Colegio/listarPorCursoGeneral",
                type: "POST",
                data: {
                    "curso": curso
                },
                dataType: "JSON",
                success: function (json) {
                    if (json.success == true) {
                        $("#listarPorCursoGeneral").show();
                        $("#tabla_oculta_curso_periodo_general tbody").html('<tr><td colspan="100%" class="center">Cargado...</td></tr>');
                        listacurso = '';
                        var j = 1;
                        if (json.cuerpo_tabla_vista.length !== 0) {
                            $("#asistencia-curso thead").html(json.cabecera_tabla_vista);
                            $("#asistencia-curso tbody").html(json.cuerpo_tabla_vista);

                            $("#tabla_oculta_curso_periodo_general thead").html(json.cabecera_tabla_oculta);
                            $("#tabla_oculta_curso_periodo_general tbody").html(json.cuerpo_tabla_oculta);

                        } else {
                            $("#tabla_oculta_curso_periodo_general tbody").html('');
                            listacurso = '<tr><td colspan="100%" class="center">Sin resultados</td></tr>';
                        }

                    } else {
                        alert(json.mensaje);
                    }
                }
            }).done(function (data) {
                $('.desactivarC').fadeOut(500);
            });
        } else {
            toastr.error("Seleccione los parametros de busqueda");
            $("#listarPorCursoGeneral").hide();
        }
    }, 500);
});


$("#colegio_general").change(() => {
    var colegio = $("#colegio_general").val();
    $("#listarPorColegioGeneral").hide();
    if (colegio != '') {
        combobox('periodo_general_colegio', 'Articula/Colegio/listarPeriodosColegio?colegio=' + colegio, 'Seleccione periodo...');
    } else {
        $("#periodo_general_colegio").html(`
            <option value="">Seleccione periodo...</option>
        `);
    }
});

$("#periodo_general_colegio").change(() => {
    var colegio = $("#colegio_general").val();
    var periodo = $("#periodo_general_colegio").val();
    if (programa == "" || periodo == "") {
        toastr.error("Seleccione los parametros de busqueda");
        $("#listarPorColegioGeneral").hide();
    } else {
        $(".desactivarC").fadeIn(500);
        $.ajax({
            url: "Articula/Colegio/listarPorColegioGeneral",
            type: "POST",
            data: {
                "colegio": colegio,
                "periodo": periodo
            },
            dataType: "JSON",
            success: function (json) {
                if (json.success == true) {
                    $("#listarPorColegioGeneral").show();
                    $("#tabla_oculta_colegio_periodogeneral tbody").html('<tr><td colspan="100%" class="center">Cargado...</td></tr>');
                    listacurso = '';
                    var j = 1;
                    if (json.datos.length !== 0) {
                        $.each(json.datos, function (key, data) {

                            listacurso += '<tr>';
                            listacurso += '<td>' + data.identificacion + '</td>';
                            listacurso += '<td>' + data.apellido_uno + '</td>';
                            listacurso += '<td>' + data.apellido_dos + '</td>';
                            listacurso += '<td>' + data.nombre_uno + '</td>';
                            listacurso += '<td>' + data.nombre_dos + '</td>';
                            listacurso += '<td>' + data.nombre_programa + '</td>';
                            listacurso += '<td>' + data.nombre_modulo + '</td>';
                            listacurso += '<td>' + data.nombre_curso + '</td>';
                            listacurso += '<td>' + data.nombre_docente + '</td>';
                            listacurso += data.dias_asistencia;
                            listacurso += '</tr>';
                            j++;

                            //mostrando informacion en lo span
                            $(".span_colegio_c_g").html(data.nombre_institucion);
                            $(".span_periodo_c_g").html(data.nombre_periodo);
                            $(".span_inicio_c_g").html(data.fecha_inicio);
                            $(".span_fin_c_g").html(data.fecha_fin);
                        });
                        $("#columna_final_c_g").attr("colspan", (5 + json.cantidad_dias).toString());//3+data.cantidad_dias
                        $("#tabla_oculta_colegio_periodogeneral .cabecera_principal").html(json.numero_semanas);
                    } else {
                        $("#tabla_oculta_colegio_periodogeneral tbody").html('');
                        listacurso = '<tr><td colspan="100%" class="center">Sin resultados</td></tr>';

                    }
                    $("#tabla_oculta_colegio_periodogeneral tbody").html(listacurso);

                } else {
                    alert(json.mensaje);
                }
                $(".desactivarC").fadeOut(500);
            }
        });
    }
});

$("#programa_general").change(() => {
    var programa = $("#programa_general").val();
    $("#listarPorProgramaPeriodo").hide();
    if (programa != '') {
        combobox('periodo_general', 'Articula/Colegio/listarPeriodosProgramas?programa=' + programa, 'Seleccione periodo...');
    } else {
        $("#periodo_general").html(`
            <option value="">Seleccione periodo...</option>
        `);
    }
});

$("#periodo_general").change(() => {
    var programa = $("#programa_general").val();
    var periodo_general = $("#periodo_general").val();
    if (programa == "" || periodo_general == "") {
        toastr.error("Seleccione los parametros de busqueda");
        $("#listarPorProgramaPeriodo").hide();
    } else {
        $(".desactivarC").fadeIn(500);
        $.ajax({
            url: "Articula/Colegio/listarPorProgramaPeriodo",
            type: "POST",
            data: {
                "programa": programa,
                "periodo": periodo_general
            },
            dataType: "JSON",
            success: function (json) {
                if (json.success == true) {
                    $("#listarPorProgramaPeriodo").show();
                    $("#tabla_oculta_programa_periodo_general tbody").html('<tr><td colspan="100%" class="center">Cargado...</td></tr>');
                    listacurso = '';
                    var j = 1;
                    if (json.datos.length !== 0) {
                        $.each(json.datos, function (key, data) {

                            listacurso += '<tr>';
                            listacurso += '<td>' + data.identificacion + '</td>';
                            listacurso += '<td>' + data.apellido_uno + '</td>';
                            listacurso += '<td>' + data.apellido_dos + '</td>';
                            listacurso += '<td>' + data.nombre_uno + '</td>';
                            listacurso += '<td>' + data.nombre_dos + '</td>';
                            listacurso += '<td>' + data.nombre_modulo + '</td>';
                            listacurso += '<td>' + data.nombre_curso + '</td>';
                            listacurso += '<td>' + data.nombre_docente + '</td>';
                            listacurso += '<td>' + data.nombre_institucion + '</td>';
                            listacurso += '<td>' + data.asistencias + '</td>';
                            listacurso += '<td>' + data.inasistencias + '</td>';
                            listacurso += '<td>' + data.totalSemanasRegistradas + '</td>';
                            listacurso += '</tr>';
                            j++;

                            //mostrando informacion en lo span
                            $(".span_programa_p_g").html(data.nombre_programa);
                            $(".span_periodo_p_g").html(data.nombre_periodo);
                            $(".span_inicio_p_g").html(data.fecha_inicio);
                            $(".span_fin_p_g").html(data.fecha_fin);
                        });
                        $(".t_total_asistencias_p_g").html(json.totalSI);
                        $(".t_total_inasistencias_p_g").html(json.totalNO);
                        $(".t_total_p_g").html(json.totalSI + json.totalNO);

                        $(".p_total_asistencias_p_g").html(`${((json.totalSI / (json.totalSI + json.totalNO)) * 100).toFixed(2)}%`);
                        $(".p_total_inasistencias_p_g").html(`${((json.totalNO / (json.totalSI + json.totalNO)) * 100).toFixed(2)}%`);

                    } else {
                        $("#tabla_oculta_programa_periodo_general tbody").html('');
                        listacurso = '<tr><td colspan="100%" class="center">Sin resultados</td></tr>';

                    }
                    $("#tabla_oculta_programa_periodo_general tbody").html(listacurso);

                } else {
                    alert(json.mensaje);
                }
                $(".desactivarC").fadeOut(500);
            }
        });
    }
});

$("#periodo").change(() => {
    var periodo = $("#periodo").val();
    $("#resultado").hide();
    if (periodo != '') {
        combobox('programa', 'Articula/Colegio/listarProgramas?periodo=' + periodo, 'Seleccione programa...');
    } else {
        $("#curso").html(`
            <option value="">Seleccione curso...</option>
        `);
        $("#programa").html(`
            <option value="">Seleccione programa...</option>
        `);
    }
});

$("#programa").change(() => {
    var programa = $("#programa").val();
    var periodo = $("#periodo").val();
    $("#resultado").hide();
    if (programa != '') {
        combobox('curso', 'Articula/Colegio/listarCursos?programa=' + programa + '&periodo=' + periodo, 'Seleccione curso...');
    } else {
        $("#curso").html(`
            <option value="">Seleccione curso...</option>
        `);
    }
});

$("#curso").change(() => {
    var periodo = $("#periodo").val();
    var curso = $("#curso").val();
    var programa = $("#programa").val();
    if (periodo != '' && curso != '' && programa != '') {
        $(".desactivarC").fadeIn(500);
        $.ajax({
            url: "Articula/Colegio/listarEstudiantes",
            type: "GET",
            data: {
                'periodo': periodo,
                'curso': curso,
                'programa': programa
            },
            dataType: "JSON",
            success: function (json) {
                if (json.success === true) {
                    $("#resultado").show();
                    $(".tablas__ tbody").html('<tr><td colspan="8" class="center">Cargado...</td></tr>');
                    listacurso = '';
                    var j = 1;
                    icono = '<i class="fa fa-legal" aria-hidden="true" title="Procesar"></i>';
                    if (json.datos.length !== 0) {
                        $.each(json.datos, function (key, data) {

                            listacurso += '<tr>';
                            listacurso += '<td>' + j + '</td>';
                            listacurso += '<td>' + data.identificacion + '</td>';
                            listacurso += '<td>' + data.apellido_uno + '</td>';
                            listacurso += '<td>' + data.apellido_dos + '</td>';
                            listacurso += '<td>' + data.nombre_uno + '</td>';
                            listacurso += '<td>' + data.nombre_dos + '</td>';
                            listacurso += '<td>' + data.nombre_institucion + '</td>';
                            listacurso += '<td class="casilla-asistencia"></td>';//
                            listacurso += '<td class="casilla-asistencia"><img src="assets/images/s1.png" alt="s1.png" width="8px"></td>';
                            listacurso += '<td class="casilla-asistencia"><img src="assets/images/s2.png" alt="s2.png" width="8px"></td>';
                            listacurso += '<td class="casilla-asistencia"><img src="assets/images/s3.png" alt="s3.png" width="8px"></td>';
                            listacurso += '<td class="casilla-asistencia"><img src="assets/images/s4.png" alt="s4.png" width="8px"></td>';
                            listacurso += '<td style="width: auto;" colspan="2"></td>';
                            listacurso += '</tr>';
                            j++;

                            //mostrando informacion en lo span
                            $(".span_programa").html(data.nombre_programa);
                            $(".span_curso").html(data.nombre_curso);
                            $(".span_docente").html(data.nombre_docente);
                            $(".span_modulo").html('');
                            $(".span_institucion").html(data.nombre_institucion);
                            $(".span_periodo").html(data.nombre_periodo);
                            $(".span_inicio").html(data.fecha_inicio);
                            $(".span_fin").html(data.fecha_fin);
                        });

                    } else {
                        listacurso = '<tr><td colspan="8" class="center">Sin resultados</td></tr>';
                        $(".tablas__ tbody").html('');

                    }
                    $(".tablas__ tbody").html(listacurso);

                } else {
                    $(".tablas__ tbody").html('<tr><td colspan="8" style="text-align:center">¡No se encontró cargas académicas, verifique si el módulo se encuenra cerrado!</td></tr>');
                }
                $(".desactivarC").fadeOut(500);
            },
        });
    } else {
        toastr.error("Selecione los parametros de busqueda");
        $("#resultado").hide();
    }
});

function imprimirPdf(element, btn) {
    btn.disabled = true;
    $(".desactivarC").fadeIn(500);
    html2pdf().set(
        {
            margin: [1, 1, 1, 1],//[top, left, bottom, right]
            filename: 'listado.pdf',
            image: {
                type: 'jpeg',
                quality: 0.98
            },
            html2canvas: {
                scale: 7,
                letterRendering: true
            },
            jsPDF: {
                unit: 'in',
                format: 'Legal',/* A3, A4, A5, Letter, Legal */
                orientation: 'landscape'/* portrait */
            },
            pagebreak: { mode: 'avoid-all', before: '#page2el' }
        }
    ).from(element).save().catch(
        (err) => {
            console.log(err)
        }
    ).finally().then(
        () => {
            console.log("Guardado!");
            $(".desactivarC").fadeOut(500);
            btn.disabled = false;
        }
    );
}

function guardarExcel(element, btn) {
    $(".desactivarC").fadeIn(500);
    $("#tabla_oculta").show();
    btn.disabled = true;
    setTimeout(() => {
        var wb = XLSX.utils.table_to_book(element);
        XLSX.writeFile(wb, 'listado.xlsx', { compression: true });
    }, 200);
    setTimeout(() => {
        btn.disabled = false;
        $("#tabla_oculta").hide();
        $(".desactivarC").fadeOut(500);
    }, 1000);
}