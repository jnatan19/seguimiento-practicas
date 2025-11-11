var modulos = [];
$(document).ready(function() {
    combobox('Rdocente', 'Krusty/AsignarModuloDocentes/CargarDocentes', 'Seleccione un docente...');
    CargarComboEdicion();
    CargarProgramasPorSedes();

    ListadoDocentes();
    $("#btn-guardar").attr('disabled', true);
    $("#btn-cancelar").attr('disabled', true);

    $("#Rprograma").change(function() {
        $('.desactivarC').fadeIn(500);
        modulos = [];
        if ($("#Rprograma").val() != '') {
            RelacionModuloDocentes();
        } else {
            $("#tbl_modulo_docentes_habilitados tbody").html('<tr><td colspan="3" class="center">Sin resultados</td></tr>');
            $("#tbl_modulo_docentes_asignados tbody").html('<tr><td colspan="3" class="center">Sin resultados</td></tr>');
            $("#btn-guardar").attr('disabled', true);
        }
        $('.desactivarC').fadeOut(500);
    });

    $("#Rdocente").change(function() {
        $('.desactivarC').fadeIn(500);
        modulos = [];

        $("#tbl_modulo_docentes_habilitados tbody").html('<tr><td colspan="3" class="center">Sin resultados</td></tr>');
        $("#tbl_modulo_docentes_asignados tbody").html('<tr><td colspan="3" class="center">Sin resultados</td></tr>');
        $("#btn-guardar").attr('disabled', true);
        combobox('Rsede', 'Krusty/AsignarModuloDocentes/CargarSedes', 'Seleccione una sede...');
        $('#Rprograma').val('');

        $('.desactivarC').fadeOut(500);
    });

    //funcion para filtrar los docentes con modulos habilitados
    $("#NombreDocente").on("keyup", function() {
        var value = $(this).val().toUpperCase();
        $("#tbl_listado_docentes tr").filter(function() {
            $(this).toggle($(this).text().toUpperCase().indexOf(value) > -1)
        });
    });

    //funcion para filtrar los modulos habilitados
    $("#NombreModulo").on("keyup", function() {
        var value = $(this).val().toUpperCase();
        $("#tbl_modulo_docentes tr").filter(function() {
            $(this).toggle($(this).text().toUpperCase().indexOf(value) > -1)
        });
    });

});

function CargarComboEdicion() {
    combobox('EidDocente', 'Krusty/AsignarModuloDocentes/CargarDocentes', 'Seleccione un docente...');
    combobox('Eprogramas', 'Krusty/AsignarModuloDocentes/CargarProgramas', 'Seleccione un programa...');
    combobox('Esedes', 'Krusty/AsignarModuloDocentes/CargarSedes', 'Seleccione una sede...');
    combobox('EidModulos', 'Krusty/AsignarModuloDocentes/CargarModulos', 'Seleccione un módulo...');
}

//funcion para ocultar la vista de listado de modulos asignados a docentes y mostrar la vista de asignar asignados a docentes
function opencontenido() {
    $('.desactivarC').fadeIn(500);
    $('#conte').hide();
    $('#volver').show();
    $('#contenido2').show();
    $('.desactivarC').fadeOut(500);

}

//fin funcion para ocultar la vista de listado de modulos asignados a docentes y mostrar la vista de asignar asignados a docentes

//funcion para ocultar la vista de asignar modulos a docentes  y mostrar la vista de listado de modulos asignados a docentes
function Volver() {
    $('.desactivarC').fadeIn(500);
    $('#contenido2').hide();
    $('#volver').hide();
    $('#conte').show();
    ListadoDocentes();
    $("#modulos")[0].reset();
    $('.desactivarC').fadeOut(500);
}

function Regresar() {
    $('.desactivarC').fadeIn(500);
    $('#conte').show();
    $('#contenido5').hide();
    ListadoDocentes();
    $('.desactivarC').fadeOut(500);

}
//fin funcion para ocultar la vista de asignar modulos a docentes  y mostrar la vista de listado de modulos asignados a docentes

// función ajax para visualizar los docentes habilitados
function ModalModulosDocente(codigo, nombre_docente) {
    $('.desactivarC').fadeIn(500);
    $("#id_docente").val(codigo);
    $("#Mdocente").html(nombre_docente);
    ListarModuloDocentes(codigo);
    $('#contenido5').show();
    $('#conte').hide();

    // var url = "Krusty/AsignarModuloDocentes/ListarModuloDocentes?codigo=" + codigo;
    // var cb = function() { $('.tooltips').tooltip() };
    // $('#tbl_modulo_docentes').DataTable().ajax.url(url).load(cb);
    $('.desactivarC').fadeOut(500);
}
//fin función ajax para visualizar los docentes habilitados

//función ajax para cargar los programas correspondientes a una sede
function CargarProgramasPorSedes() {

    $("#Rsede").change(function() {
        var ESedeProgramaModulo = $("#Rsede").val();
        combobox('Rprograma', 'Krusty/AsignarModuloDocentes/CargarProgramasPorSedes?ESedeProgramaModulo=' + ESedeProgramaModulo, 'Seleccione un programa...');
        $('.desactivarC').fadeIn(500);
        modulos = [];
        $("#tbl_modulo_docentes_habilitados tbody").html('<tr><td colspan="3" class="center">Sin resultados</td></tr>');
        $("#tbl_modulo_docentes_asignados tbody").html('<tr><td colspan="3" class="center">Sin resultados</td></tr>');
        $("#btn-guardar").attr('disabled', true);
        $('.desactivarC').fadeOut(500);
    });

    $("#Esedes").change(function() {
        var ESedeProgramaModulo = $("#Esedes").val();
        combobox('Eprogramas', 'Krusty/AsignarModuloDocentes/CargarProgramasPorSedes?ESedeProgramaModulo=' + ESedeProgramaModulo, 'Seleccione un programa...');
    });

    $("#Eprogramas").change(function() {
        var EPrograma = $("#Eprogramas").val();
        combobox('EidModulos', 'Krusty/AsignarModuloDocentes/BuscarModulos?EPrograma=' + EPrograma, 'Seleccione un módulo...');
    });
}
//fin función ajax para cargar los programas correspondientes a una sede

function RelacionModuloDocentes() {
    var Rprograma = $("#Rprograma").val();
    var Rdocente = $("#Rdocente").val();
    var Rsede = $("#Rsede").val();

    $("#tbl_modulo_docentes_habilitados tbody").html('<tr><td colspan="3" class="center">Cargado...</td></tr>');
    $("#tbl_modulo_docentes_asignados tbody").html('<tr><td colspan="3" class="center">Cargado...</td></tr>');
    $(".desactivarC").fadeIn(500);
    $.ajax({
        url: "Krusty/AsignarModuloDocentes/RelacionModuloDocentes",
        type: "POST",
        data: {
            'Rprograma': Rprograma,
            'Rdocente': Rdocente,
            'Rsede': Rsede,
        },
        dataType: "JSON",
        success: function(json) {
            if (json.success == true) {
                asignados = '';
                var i = 0;

                if (json.asignados.length != 0) {
                    $.each(json.asignados, function(key, data) {
                        asignados += '<tr id="' + data.id_modulo + '" name="' + data.id_modulo + '">';
                        asignados += '<td>' + data.id_modulo + '</td>';
                        asignados += '<td>' + data.nombre_modulo + '</td>';
                        asignados += '<td style="width:50px;" align="center">';
                        asignados += '<input name="moduloss" value="' + data.id_modulo + '" type="checkbox" checked >';
                        asignados += '</td>';
                        asignados += '</tr>';
                        modulos.push(data.id_modulo);
                        i++;

                    });
                } else {
                    $("#tbl_modulo_docentes_asignados tbody").html('<tr><td colspan="3" style="text-align:center">¡No se encontraron módulos!</td></tr>');

                }
                $("#tbl_modulo_docentes_asignados tbody").html(asignados);

                noasignados = '';
                var j = 0;
                if (json.noasignados.length != 0) {
                    $.each(json.noasignados, function(key, data) {
                        noasignados += '<tr id="' + data.id_modulo + '" name="' + data.id_modulo + '">';
                        noasignados += '<td>' + data.id_modulo + '</td>';
                        noasignados += '<td>' + data.nombre_modulo + '</td>';
                        noasignados += '<td style="width:50px;" align="center">';
                        noasignados += '    <input name="modulos" value="' + data.id_modulo + '" type="checkbox">';
                        noasignados += '</td>';
                        noasignados += '</tr>';

                        j++;

                    });
                } else {

                    $("#tbl_modulo_docentes_habilitados tbody").html('<tr><td colspan="3" style="text-align:center">¡No se encontraron módulos!</td></tr>');

                }
                $("#tbl_modulo_docentes_habilitados tbody").html(noasignados);
            }
        },
        complete: function() {

            $('input[name=modulos]').click(function() {
                if ($(this).is(":checked")) {
                    var tr = $(this).parents("tr").appendTo("#tbl_modulo_docentes_asignados tbody");
                    modulos.push($(this).val());
                    $("#btn-guardar").attr('disabled', false);
                } else {
                    var index = modulos.indexOf($(this).val());
                    modulos.splice(index, 1);
                    var tr = $(this).parents("tr").appendTo("#tbl_modulo_docentes_habilitados tbody");

                }
                $("#btn-cancelar").attr('disabled', false);
            });

        }
    });
    $(".desactivarC").fadeOut(500);
}

//funcion ajax para registrar los módulos asignados a los docentes
function GuardarInformacion() {

    var Rdocente = $("#Rdocente").val();
    var Rsede = $("#Rsede").val();
    var Rprograma = $("#Rprograma").val();

    if ($.trim(Rdocente) == '') {
        toastr.error("Por favor, seleccione el docente a el que le va a asignar el módulo.");
        $("#Rdocente").focus();

    } else if ($.trim(Rsede) == '') {
        toastr.error("Por favor, seleccione la sede en donde desea asignar al docente.");
        $("#Rsede").focus();

    } else if ($.trim(Rprograma) == '') {
        toastr.error("Por favor, seleccione el programa a el que corresponde el módulo seleccionado.");
        $("#Rprograma").focus();
    } else {
        $(".desactivarC").fadeIn(500);
        $.ajax({
            url: "Krusty/AsignarModuloDocentes/RegistroAsignarModuloDocentes",
            type: "POST",
            data: "docentes=" + Rdocente + "&sede=" + Rsede + "&programa=" + Rprograma + "&modulo=" + modulos + "&",
            dataType: "JSON",
            success: function(json) {
                if (json.success == true) {
                    modulos = [];
                    $("#btn-guardar").attr('disabled', true);
                    toastr.success("Información guardada  correctamente");
                    RelacionModuloDocentes();
                    ListadoDocentes
                    reloadmenu();

                } else {

                    toastr.error(json.mensaje);
                }

            }

        });
        $(".desactivarC").fadeOut(500);

    }

}

//función ajax para actualizar la info de los modulos asignados a los docentes
function ModalActualizarInfoModulosDocentes(id_docentemodulo, id_docentefk, Esedes, Eprogramas, id_modulofk, estado_md) {
    $("#EcodigoModuloDocente").val(id_docentemodulo);
    $("#EidDocente").val(id_docentefk);
    $("#Esedes").val(Esedes);
    $("#EestadoModuloDocentes").val(estado_md);
    $("#Eprogramas").val(Eprogramas);
    $("#EidModulos").val(id_modulofk);

    $("#editar-modulos").modal("show");
}
//fin función ajax para actualizar la info de los modulos asignados a los docentes

//función ajax para actualizar la info de los módulos asignados a los docentes 
function ActualizarInfoModulosDocentes() {
    var EcodigoModuloDocente = $("#EcodigoModuloDocente").val();
    var EidDocente = $("#EidDocente").val();
    var Esedes = $("#Esedes").val();
    var Eprogramas = $("#Eprogramas").val();
    var EidModulo = $("#EidModulos").val();
    var EestadoModuloDocentes = $("#EestadoModuloDocentes").val();

    if ($.trim(EidDocente) == '') {
        toastr.error("Por favor, seleccione un docente.");
        $("#EidModulos").focus();

    } else if ($.trim(EidModulo) == '') {
        toastr.error("Por favor, seleccione el módulo a actualizar.");
        $("#EidModulos").focus();

    } else if ($.trim(EestadoModuloDocentes) == '') {
        toastr.error("Por favor, seleccione el estado.");
        $("#EestadoModuloDocentes").focus();
    } else {

        $('.desactivarC').fadeIn(500);
        $.ajax({
            url: "Krusty/AsignarModuloDocentes/ActualizarInfoModulosDocentes",
            type: "POST",
            data: {
                'EcodigoModuloDocente': EcodigoModuloDocente,
                'EidDocente': EidDocente,
                'Eprogramas': Eprogramas,
                'Esedes': Esedes,
                'EidModulo': EidModulo,
                'EestadoModuloDocentes': EestadoModuloDocentes,

            },
            dataType: "JSON",
            success: function(json) {
                $('.desactivarC').fadeOut(500);
                if (json.success == true) {
                    toastr.success("Información actualizada correctamente");
                    $("#editar-modulos").modal("hide");
                    ListarModuloDocentes(EidDocente);

                } else {
                    toastr.error(json.mensaje);
                }
            }
        })
    }
}
//fin función ajax para actualizar la info de los módulos asignados a los docentes 

/// funcion para editar el estado de los modulos asignados a los docentes
function FeEditEstadoModuloDocentes(cod, est) {
    var palabreo;

    if (est == 'off') {
        palabreo = "¿Está seguro de Deshabilitar este Módulo para este docente?";
    } else {
        palabreo = "¿Está seguro de Habilitar Módulo para este docente?";
    }
    $('.mensajeconfirm').html(palabreo);

    $("#confirmar-ok").attr("onclick", "acceptConfirm(" + cod + ",'" + est + "')");

    $('#modalconfirmar').modal("show");

}

function acceptConfirm(cod, est) {
    $('.desactivarC').fadeIn(500);
    $.ajax({
            url: "Krusty/AsignarModuloDocentes/EditarEstadoModuloDocentes",
            type: "POST",
            data: {
                'codusuario': cod,
                'estado': est
            }
        })
        .done(function(data) {
            $('.desactivarC').fadeOut(500);
            if (data.success == true) {
                toastr.success("Acción realizada exitosamente");
                $('#modalconfirmar').modal("hide");
                ListarModuloDocentes();

            } else {
                //toastr.error("Request failed: " + data.mensaje);
                toastr.success("Acción realizada exitosamente");
                ListarModuloDocentes();
            }
        })
        .fail(function(jqXHR, textStatus) {
            $('.desactivarC').fadeOut(500);
            toastr.error("Request failed: " + jqXHR.responseText);

        });
    $('#modalconfirmar').modal("hide");
}
///fin funcion para editar el estado de los modulos asignados a los docentes

//funcion listar los docentes 
function ListadoDocentes() {
    $("#tbl_listado_docentes tbody").html('');
    $.ajax({
        url: "Krusty/AsignarModuloDocentes/ListarDocentes",
        dataType: "JSON",
        success: function(json) {
            if (json.success == true) {

                $("#tbl_listado_docentes tbody").html('<tr><td colspan="6" class="center">Cargado...</td></tr>');
                lista = '';
                var i = 1;
                var estado = '';
                var nombre_docente = "";

                if (json.lista.length != 0) {
                    $.each(json.lista, function(key, data) {
                        nombre_docente = data.nombre_docente + ' ' + data.apellido_docente;

                        if (data.lista == 'on') { estado = 'Habilitado' } else { estado = 'Deshabilitado' }
                        lista += '<tr>';
                        lista += '<td>' + i + '</td>';
                        lista += '<td>' + data.cedula_docente + '</td>';
                        lista += '<td>' + data.nombre_docente + ' ' + data.apellido_docente + '</td>';
                        lista += '<td>' + data.email_docente + '</td>';
                        lista += '<td>' + data.telefono_docente + '</td>';
                        //lista += '<td><button type="button" class="btn btn-success btn-sm  fa fa-files-o" title="Ver modulos habilitados"   data-toggle="modal"  data-target="tooltip"  onclick="ModalModulosDocente(' + data.id_docente_mdfk + ',' + "'" + nombre_docente + "'" + ');"></button></td>';
                        lista += '</tr>';
                        i++;

                    });

                } else {
                    lista = '<tr><td colspan="6" class="center">Sin resultados</td></tr>';
                }
                $("#tbl_listado_docentes tbody").html(lista);
            } else {
                $("#tbl_listado_docentes tbody").html('<tr><td colspan="6" style="text-align:center">¡No se encontraron docentes habiltados!</td></tr>');
            }
        },
    });
}

//funcion listar los docentes con modulos habiltados
function ListarModuloDocentes() {
    var id_docente = $("#id_docente").val();
    $("#tbl_modulo_docentes tbody").html('');
    $.ajax({
        url: "Krusty/AsignarModuloDocentes/ListarModuloDocentes",
        type: "POST",
        data: {
            'id_docente': id_docente,

        },
        dataType: "JSON",
        success: function(json) {
            if (json.success == true) {

                $("#tbl_modulo_docentes tbody").html('<tr><td colspan="7" class="center">Cargado...</td></tr>');
                lista = '';
                var i = 1;
                var estado = '';
                var edit = '';
                var borrar = '';
                var restore = '';
                var opcion = '';
                var on = 'on';
                var off = 'off'

                if (json.lista.length != 0) {
                    $.each(json.lista, function(key, data) {

                        edit = '<button class="btn btn-sm btn-warning fa fa-pencil-square-o" onclick="ModalActualizarInfoModulosDocentes(' + data.id_docentemodulo + ',' + data.id_docente_mdfk + ',' + data.id_sede_mdfk + ',' + data.id_programa_mdfk + ',' + data.id_modulo_mdfk + ',' + "'" + data.estado_md + "'" + ')"></button>';
                        borrar = '<button class="btn btn-sm btn-danger fa fa-trash-o" onclick="FeEditEstadoModuloDocentes(' + data.id_docentemodulo + ',' + "'" + off + "'" + ')"></button>';
                        restore = '<button class="btn btn-sm btn-success fa fa-check" onclick="FeEditEstadoModuloDocentes(' + data.id_docentemodulo + ',' + "'" + on + "'" + ')"></button>';

                        if (data.estado_md == 'on') { estado = 'Habilitado', opcion = edit + ' ' + borrar; } else {
                            estado = 'Deshabilitado';
                            opcion = restore;
                        }

                        lista += '<tr>';
                        lista += '<td>' + i + '</td>';
                        lista += '<td>' + data.nombre_sede + '/' + data.nombre_programa + '</td>';
                        lista += '<td>' + data.nombre_modulo + '</td>';
                        lista += '<td>' + estado + '</td>';
                        lista += '<td>' + opcion + '</td>';

                        lista += '</tr>';
                        i++;

                    });

                } else {
                    lista = '<tr><td colspan="7" class="center">Sin resultados</td></tr>';
                }
                $("#tbl_modulo_docentes tbody").html(lista);
            } else {
                $("#tbl_modulo_docentes tbody").html('<tr><td colspan="7" style="text-align:center">¡No se encontraron docentes habiltados!</td></tr>');
            }
        },
    });
}