$(document).ready(function () {
    ListarCursos();
    combobox('periodo', 'Marge/Inscripcion/CargarPeriodo', 'Seleccione Periodo...');
    combobox('txtEperiodo', 'Marge/Inscripcion/CargarPeriodo', 'Seleccione Periodo...');
    combobox('sede', 'Marge/Inscripcion/CargarSedes', 'Seleccione una sede...');
    combobox('txtEsede', 'Marge/Inscripcion/CargarSedes', 'Seleccione una sede...');
    combobox('programa', 'Marge/Inscripcion/CargarTodosProgramas', 'Seleccione programa');
    combobox('horario', 'Marge/Inscripcion/listarHorarios', 'Seleccione horario');
    combobox('txtEhorario', 'Marge/Inscripcion/listarHorarios', 'Seleccione horario');
    combobox('txtEidprograma', 'Marge/Inscripcion/CargarTodosProgramas', 'Seleccione un programa...');
    combobox('docente', 'Krusty/AsignarModuloDocentes/CargarDocentes', 'Seleccione un docente...');
    combobox('modulo', 'NedFlanders/Cursos/listarModulos', 'Seleccione un modulo...');
    combobox('txtEmodulo', 'NedFlanders/Cursos/listarModulos', 'Seleccione un modulo...');
    combobox('txtEdocente', 'Krusty/AsignarModuloDocentes/CargarDocentes', 'Seleccione un docente...');
    $('.select2').select2({});

});


/*  */




var arrDatos = new Array();
var arrString = new Array();

function addDeleteModulo(x) {
    var txtInput = document.getElementById('node');
    var valor = x.value;
    var strValor = x.options[x.selectedIndex].text;
    arrDatos.pushIfNotExist(valor, function (e) {
        return e === valor;
    });

    arrString.pushIfNotExist(strValor, function (e) {
        return e === strValor;
    });
    var html = '';
    arrString.forEach(element => {
        html += `<span class="label label-danger">${element}</span><br>`
    });
    txtInput.innerHTML = html;
    x.value = "";
}

Array.prototype.inArray = function (comparer) {
    for (var i = 0; i < this.length; i++) {
        if (comparer(this[i])) return true;
    }
    return false;
};

Array.prototype.pushIfNotExist = function (element, comparer) {
    if (!this.inArray(comparer)) {
        this.push(element);
    } else {
        var pos = this.indexOf(element);
        this.splice(pos, 1);
    }
};


/*  */

function hacerCopiaCursos() {
    var arreglo = [];
    var obj = document.getElementsByClassName("carta_curso_copia");
    $.each(obj, function (key, data_div) {
        var control = $("#" + data_div.id + " .form-control")
        var data = {
            'curso': '',
            'periodo': '',
            'programa': '',
            'sede': '',
            'link': '',
            'horario': '',
            'docente': '',
            'modulo': ''
        };
        $.each(control, function (key, data_form) {
            var campo = data_form.id.split('_')[0];
            if (campo == 'curso') {
                data.curso = data_form.value;
            }
            if (campo == 'linkW') {
                data.link = data_form.value;
            }
            if (campo == 'docente') {
                data.docente = data_form.value;
            }
            if (campo == 'programa') {
                data.programa = data_form.value;
            }
            if (campo == 'modulo') {
                data.modulo = data_form.value;
            }
            if (campo == 'horario') {
                data.horario = data_form.value
            }
            if (campo == 'sede') {
                data.sede = data_form.value;
            }
            if (campo == 'periodo') {
                data.periodo = data_form.value;
            }
        });
        arreglo.push(data);
    });
    setTimeout(() => {
        confirmarCopias(arreglo, arreglo[arreglo.length - 1])
    }, 1000);
}

function confirmarCopias(params, fin) {
    $(".desactivarC").fadeIn(500);
    var listo = 0;
    var error = 0;
    params.forEach(element => {
        $.ajax({
            url: "NedFlanders/Cursos/GuardarCurso",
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
                $('#tbl_curso').DataTable().ajax.reload();
                mensaje("¡Advertencia!", "Copias realizadas: " + listo + " / Copias erradas: " + error, "info");
                cancelarCopia_ultimoPaso();
            }, 1000);
        }
    });

}

function verInfoCopiarGrupos() {
    $("#verInfoCopiarGrupos").modal("show");
}

function modoElegidoCargarModulos(element) {
    var id = element.id;
    var value = element.value;
    combobox(id, 'NedFlanders/Cursos/listarModulos', 'Seleccione un modulo...');
    setTimeout(() => {
        element.value = value;
        element.setAttribute('onclick', '');
        element.firstChild.disabled = true;
    }, 200);
}

function modoElegidoCargarDocente(element) {
    var id = element.id;
    var value = element.value;
    combobox(id, 'Krusty/AsignarModuloDocentes/CargarDocentes', 'Seleccione un docente...');
    setTimeout(() => {
        element.value = value;
        element.setAttribute('onclick', '');
        element.firstChild.disabled = true;
    }, 200);
}

function modoElegidoCargarHorarios(element) {
    var id = element.id;
    var value = element.value;
    combobox(id, 'Marge/Inscripcion/listarHorarios', 'Seleccione horario');
    setTimeout(() => {
        element.value = value;
        element.setAttribute('onclick', '');
        element.firstChild.disabled = true;
    }, 200);
}

function modoElegidoCargarProgramas(element) {
    var id = element.id;
    var value = element.value;
    combobox(id, 'Marge/Inscripcion/CargarTodosProgramas', 'Seleccione programa');
    setTimeout(() => {
        element.value = value;
        element.setAttribute('onclick', '');
        element.firstChild.disabled = true;
    }, 200);
}

function modoElegidoCargarSedes(element) {
    var id = element.id;
    var value = element.value;
    combobox(id, 'Marge/Inscripcion/CargarSedes', 'Seleccione una sede...');
    setTimeout(() => {
        element.value = value;
        element.setAttribute('onclick', '');
        element.firstChild.disabled = true;
    }, 200);
}

function modoElegidoCargarPeriodos(element) {
    var id = element.id;
    var value = element.value;
    combobox(id, 'Marge/Inscripcion/CargarPeriodo', 'Seleccione Periodo...');
    setTimeout(() => {
        element.value = value;
        element.setAttribute('onclick', '');
        element.firstChild.disabled = true;
    }, 200);
}

function cancelarCopia_ultimoPaso() {
    $(".desactivarC").fadeIn(500);
    $("#tabla_uno").show();
    $("#accion_iniciar_copia").show();
    $("#tabla_dos").hide();
    $("#elegidos").hide();
    $("#tbl_multiple tbody").html("");
    $("#elegidos").html("");
    $("#accion_proceso_copia").hide();
    $("#accion_proceso_final_copia").hide();
    $(".desactivarC").fadeOut(500);
    document.getElementById('check-todos').checked = false;
}

function listarCursosParaCopiar() {
    $(".desactivarC").fadeIn(500);
    $.ajax({
        url: "NedFlanders/Cursos/listarCursosParaCopiar",
        type: "POST",
        dataType: "JSON",
        success: function (json) {
            $(".desactivarC").fadeOut(500);
            if (json.data.length > 0) {
                $("#tabla_uno").hide();
                $("#accion_iniciar_copia").hide();
                $("#tabla_dos").show();
                $("#accion_proceso_copia").show();
                var lista = '';
                $.each(json.data, function (key, data) {
                    lista += '<tr>';
                    lista += '<td>' + data + '</td>';
                    lista += '</tr>';
                });
                $("#tbl_multiple tbody").html(lista);
            } else {
                console.error("No hay conexion o datos");
            }
        }
    });
}

function cancelarCopia() {
    $(".desactivarC").fadeIn(500);
    $("#tabla_uno").show();
    $("#accion_iniciar_copia").show();
    $("#tabla_dos").hide();
    $("#tbl_multiple tbody").html("");
    $("#accion_proceso_copia").hide();
    $(".desactivarC").fadeOut(500);
}

function eleccionGrupos() {
    let valoresCheck = [];
    $('.input-curso-check:checked').each(function () {
        valoresCheck.push(this.value);
    });
    setTimeout(() => {
        if (valoresCheck.length > 0) {
            $(".desactivarC").fadeIn(500);
            $("#elegidos").html("");
            $("#tabla_dos").hide();
            $("#accion_proceso_copia").hide();
            $("#elegidos").show();
            $("#accion_proceso_final_copia").show();
            $.each(valoresCheck, function (indice, elemento) {
                $.ajax({
                    url: "NedFlanders/Cursos/cargarCamposCurso",
                    type: "POST",
                    data: {
                        'id_curso': elemento
                    },
                    dataType: "JSON",
                    success: function (curso) {
                        if (curso.success == true) {
                            $("#elegidos").append(curso.dato);
                        } else {
                            console.log(curso.mensaje);
                        }
                    }
                });
            });
            setTimeout(() => {
                $(".desactivarC").fadeOut(500);
            }, 2000);
        } else {
            toastr.error("Ningun grupo elegido");
        }
    }, 200);
}

$("#check-todos").change(() => {
    $(".desactivarC").fadeIn(500);
    var todos = document.getElementsByClassName("input-curso-check");
    if ($("#check-todos").is(':checked')) {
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
});

function verificarselecciontodo() {
    var sw = 0;
    var todos = document.getElementsByClassName("input-curso-check");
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
            document.getElementById('check-todos').checked = true;
        } else {
            document.getElementById('check-todos').checked = false;
        }
    }, 300);
}

$("#txtEsede").change(function () {
    var sede = $("#txtEsede").val();
    //combobox('txtEidprograma', 'Marge/Inscripcion/CargarProgramas?sedes=' + sede, 'Seleccione un programa...');
});


$("#sede").change(function () {
    var sede = $("#sede").val();
    // combobox('programa', 'Marge/Inscripcion/CargarProgramas?sedes=' + sede, 'Seleccione un programa...');

});

$("#horario").change(function () {
    var sede = $("#sede").val();
    //  combobox('programa', 'Marge/Inscripcion/CargarProgramas?sedes=' + sede, 'Seleccione un programa...');

});

//fin cargar programa por sedes
function GuardarCurso() {
    var periodo = $('#periodo').val();
    var sede = $('#sede').val();
    var programa = $('#programa').val();
    var horario = $('#horario').val();
    var curso = $('#curso').val();
    var link = $('#link').val();
    var docente = $('#docente').val();
    var modulo = $('#modulo').val();

    if ($.trim(periodo) == '') {
        toastr.error("¡Seleccione periodo!");
        $('#periodo').focus();

    } else if ($.trim(sede) == '') {
        toastr.error("¡Seleccione sede!");
        $('#sede').focus();

    } else if ($.trim(programa) == '') {
        toastr.error("¡Seleccione programa!");
        $('#programa').focus();

    } else if ($.trim(horario) == '') {
        toastr.error("¡Seleccione horario!");
        $('#horario').focus();

    } else if ($.trim(curso) == '') {
        toastr.error("¡Ingrese código del curso!");
        $('#curso').focus();
    } else if ($.trim(docente) == '') {
        toastr.error("¡Elija el docente!");
        $('#docente').focus();
    } else if ($.trim(modulo) == '') {
        toastr.error("¡Elija el modulo!");
        $('#modulo').focus();
    } else {
        $(".desactivarC").fadeIn(500);
        $.ajax({
            url: "NedFlanders/Cursos/GuardarCurso",
            type: "POST",
            data: {
                'periodo': periodo,
                'sede': sede,
                'programa': programa,
                'link': link,
                'horario': horario,
                'curso': curso,
                'modulo': modulo,
                'docente': docente
            },
            dataType: "JSON",
            success: function (curso) {
                $(".desactivarC").fadeOut(500);
                if (curso.success == true) {
                    toastr.success("Curso registrado exitosamente.");
                    $('#tbl_curso').DataTable().ajax.reload();
                    $('#curso').val('');
                    $('#link').val('');
                } else {
                    mensaje("¡Advertencia!", curso.mensaje, "error");
                    $('#curso').val('');
                    $('#curso').focus();
                }
            }
        });
    }
}

///modal carga modal para cambiar estado de la oferta programda
function ModalEstadoCurso(codigo, est) {
    var Mensaje;

    if (est == 'off') {
        Mensaje = "¿Está seguro de Deshabilitar el curso seleccionado?";
    } else {
        Mensaje = "¿Está seguro de Habilitar el curso seleccionado?";
    }

    $('.mensajeconfirm').html(Mensaje);
    $("#confirmar-ok").attr("onclick", "corfirmar(" + codigo + ",'" + est + "')");
    $("#ModalEstadoCurso").modal("show");

}
//fin funcion

//funcion para confirmar estado
function corfirmar(codigo, est) {
    $('.desactivarC').fadeIn(500);
    $.ajax({
        url: "NedFlanders/Cursos/EditarEstadoCurso",
        type: "POST",
        data: {
            codUsuario: codigo,
            estado: est
        }
    })
        //fin funcion para confirmar estado

        .done(function (json) {
            $('#tbl_curso').DataTable().ajax.reload();
            $('.desactivarC').fadeOut(500);
            if (json.success == true) {
                toastr.success("Acción realizada exitosamente", "Información");
                $("#ModalEstadoCurso").modal("hide")
                $('#tbl_curso').DataTable().ajax.reload();

            } else {
                //toastr.success("Acción realizada exitosamente", "Señor de Usuarios");
                toastr.error("Request failed: " + json.mensaje);
            }
        })
        .fail(function (jqXHR, textStatus) {
            $('.desactivarC').fadeOut(500);
            toastr.error("Request failed: " + jqXHR.responseText);
        });
    $("#ModalEstadoCurso").modal("hide");

}

//funcion editar curso

function CargarEditarCurso(idcurso, codigo, link, sede, idprograma, periodo, nhorario, id_modulo, docente) {
    $("#Eidcurso").val(idcurso);
    $("#txtEcodigo").val(codigo);
    $("#txtElink").val(link);
    $("#txtEsede").val(sede);
    $("#txtEidprograma").val(idprograma);
    $("#txtEhorario").val(nhorario);
    $("#txtEperiodo").val(periodo);
    $("#txtEdocente").val(docente);
    $("#txtEmodulo").val();//id_modulo
    arrDatos = [];
    arrString = [];
    $(".select2").trigger("change");
    verificarModulos(id_modulo);
    $(".ygaisifsg").trigger("change");
    $("#ModalEditarCurso").modal("show");
}

function verificarModulos(modulos) {
    var arrayMod = modulos.split(",");
    var txtInput = document.getElementById('node');
    if (arrayMod.length > 1) {
        arrayMod.forEach(element => {
            var modulo = element;
            $.ajax({
                url: "NedFlanders/Cursos/buscarModulo",
                type: "post",
                data: {
                    'modulo': modulo
                },
                dataType: "JSON",
                success: function (response) {
                    if (response.success == true) {
                        var valor = response.id_modulo;
                        var strValor = response.nombre_modulo;
                        var html = '';
                        arrDatos.pushIfNotExist(valor, function (e) {
                            return e === valor;
                        });

                        arrString.pushIfNotExist(strValor, function (e) {
                            return e === strValor;
                        });
                        arrString.forEach(element => {
                            html += `<span class="label label-danger">${element}</span><br>`
                        });
                        txtInput.innerHTML = html;
                    } else {
                        console.error(response.mensaje);
                    }
                }
            });
        });
    } else {
        var modulo = arrayMod[0];
        $.ajax({
            url: "NedFlanders/Cursos/buscarModulo",
            type: "post",
            data: {
                'modulo': modulo
            },
            dataType: "JSON",
            success: function (response) {
                if (response.success == true) {
                    var valor = response.id_modulo;
                    var strValor = response.nombre_modulo;
                    var html = '';
                    arrDatos.pushIfNotExist(valor, function (e) {
                        return e === valor;
                    });

                    arrString.pushIfNotExist(strValor, function (e) {
                        return e === strValor;
                    });
                    arrString.forEach(element => {
                        html += `<span class="label label-danger">${element}</span><br>`
                    });
                    txtInput.innerHTML = html;
                } else {
                    console.error(response.mensaje);
                }
            }
        });
    }
}

//modal para abriir curso
function ModalAbrirCurso($idcurso) {
    $("#Aidcurso").val($idcurso);
    $("#ModalAbrirCurso").modal("show");
}

// editar curso
function EditarCurso() {
    var Eidcurso = $("#Eidcurso").val();
    var txtElink = $("#txtElink").val();
    var txtEidprograma = $("#txtEidprograma").val();
    var txtEsede = $("#txtEsede").val();
    var txtEhorario = $("#txtEhorario").val();
    var txtEcodigo = $("#txtEcodigo").val();
    var txtEperiodo = $("#txtEperiodo").val();
    var txtEdocente = $("#txtEdocente").val();
    var txtEmodulo = $("#txtEmodulo").val();

    if ($.trim(txtEcodigo) == '') {
        toastr.error("¡Seleccione código!");
        $('#txtEcodigo').focus();

    } else if ($.trim(txtEsede) == '') {
        toastr.error("¡Seleccione sede!");
        $('#txtEsede').focus();

    } else if ($.trim(txtEdocente) == '') {
        toastr.error("¡Seleccione docente!");
        $('#txtEdocente').focus();

    } else if ($.trim(txtEidprograma) == '') {
        toastr.error("¡Seleccione programa!");
        $('#txtEidprograma').focus();

    } else if ($.trim(txtEhorario) == '') {
        toastr.error("¡Seleccione horario!");
        $('#txtEhorario').focus();

    } else if ($.trim(txtEperiodo) == '') {
        toastr.error("¡Seleccione periodo!");
        $('#txtEperiodo').focus();

    } else if (arrDatos.length < 1) {
        toastr.error("Seleccione al menos un modulo");
        $("#txtEmodulo").focus();

    } else {
        //console.log(arrDatos.toString());
        $.ajax({
            url: "NedFlanders/Cursos/EditarCurso",
            type: "post",
            data: {
                'id_curso': Eidcurso,
                'curso': txtEcodigo,
                'sede': txtEsede,
                'programa': txtEidprograma,
                'horario': txtEhorario,
                'link': txtElink,
                'periodo': txtEperiodo,
                'modulo': arrDatos.toString(),
                'docente': txtEdocente
            },
            dataType: "JSON",
            success: function (response) {
                if (response.success == true) {
                    toastr.success("Registro actualizado.");
                    $('#tbl_curso').DataTable().ajax.reload();
                    $("#ModalEditarCurso").modal("hide");
                } else {
                    mensaje("¡Advertencia!", response.mensaje, "error");
                }
            }
        });
    }
}

//listar cursos
function ListarCursos() {
    $(".desactivarC").fadeIn(500);
    $('#tbl_curso').dataTable({
        ajax: "NedFlanders/Cursos/ListarCursos",
        "paging": true,
        "ordering": true,
        "searching": true,
        "filter": true,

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

        rowCallback: function (row, data) {
            if (data[0] <= 2) {
                $($(row).find("td")[0]).css("color", "#E60026");
                $($(row).find("td")[1]).css("color", "#E60026");
                $($(row).find("td")[2]).css("color", "#E60026");
                $($(row).find("td")[3]).css("color", "#E60026");
                $($(row).find("td")[4]).css("color", "#E60026");
                $($(row).find("td")[5]).css("color", "#E60026");

            }

            if (data[7] == 'Deshabilitado') {
                $($(row).find("td")[0]).css("color", "#359909");
                $($(row).find("td")[1]).css("color", "#359909");
                $($(row).find("td")[2]).css("color", "#359909");
                $($(row).find("td")[3]).css("color", "#359909");
                $($(row).find("td")[4]).css("color", "#359909");
                $($(row).find("td")[5]).css("color", "#359909");

            }
        },

        "aLengthMenu": [
            [10, 20, 30, 40, -1],
            [10, 20, 30, 40, "Todos"] // change per page values here
        ],

        "columns": [ //agregar configuraciones a cada una de las columnas de las tablas
            { "class": "centro" }, //column 1
            { "class": "centro", "orderable": true }, //column 2
            { "class": "centro", "orderable": true }, //column 3
            { "class": "izquierda", "orderable": true }, //column 4
            { "class": "izquierda", "orderable": true }, //column 4
            { "class": "izquierda", "orderable": true }, //column 5
            { "class": "centro", "orderable": true }, //column 6
            { "class": "centro", "orderable": true }, //column 7
            { "class": "derecha", "orderable": true }, //column 8
        ],

        initComplete: function (oSettings, json) {
            // $('[data-rel="tooltip"]').tooltip(); 
            $(".desactivarC").fadeOut(500);
        },
        "iDisplayLength": 20
    });
}

//funcion para abrir curso
function AbrirCurso() {
    var Aidcurso = $("#Aidcurso").val();

    $(".desactivarC").fadeIn(500);
    $.ajax({
        url: "NedFlanders/Cursos/AbrirCurso",
        type: "POST",
        data: {
            'Aidcurso': Aidcurso,

        },

        dataType: "JSON",
        success: function (response) {
            $(".desactivarC").fadeOut(500);
            if (response.success == true) {
                toastr.success(response.mensaje);
                $('#tbl_curso').DataTable().ajax.reload();
                $("#ModalAbrirCurso").modal("hide");

            } else {

                mensaje("¡Advertencia!", response.mensaje, "error");
            }
        }
    });

}
