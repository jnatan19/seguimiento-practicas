$(document).ready(function() {
    combobox('Rsede', 'Apu/Modulos/CargarSedes', 'Seleccione una sede...');
    combobox('Rversion', 'Apu/Modulos/CargarVersion', 'Seleccione version...');
    combobox('Eversion', 'Apu/Modulos/CargarVersion', 'Seleccione version...');

    $("#Rsede").change(function() {
        var sedes = $("#Rsede").val();
        $("#resultado").hide();
        combobox('Rprograma', 'Apu/Modulos/CargarProgramas?sedes=' + sedes, 'Seleccione un programa...');
    });

    $("#Rprograma").change(function() {
        $(".desactivarC").fadeIn(500);
        ListarPensum();
        $(".desactivarC").fadeOut(500);
    });

});

//funcion para busqueda de modulos 
function BuscarModulosPensum() {
    var consulta = $("#buscar_modulo").val();
    $("#buscar_modulo").focus();

    if (consulta.length == 0) {
        $("#resultado_buscar_modulos").empty();
    } else {
        $.ajax({
            type: "POST",
            url: 'developer/Models/BuscarModulosPensum.php',
            data: "b=" + consulta,
            dataType: "html",

            error: function() { alert("error petición ajax"); },
            success: function(data) {
                $("#resultado_buscar_modulos").show();
                $("#resultado_buscar_modulos").empty();
                $("#resultado_buscar_modulos").append(data).fadeIn(5000);

            }

        });
    }
}

// función para cargar el modal de editar el estado de los programas
function FeEditEstadoModuloPensum(codigo, est) {
    var Mensaje;
    if (est == 'off') {
        Mensaje = "¿Está seguro de Deshabilitar este módulo?";
    } else {
        Mensaje = "¿Está seguro de Habilitar este módulo?";
    }
    $('.mensajeconfirm').html(Mensaje);
    $("#confirmar-ok").attr("onclick", "corfirmar(" + codigo + ",'" + est + "')");
    $('#modalconfirmar').modal("show");
}
///fin función para cargar el modal de editar el estado de los programas
//función para confirmar estado del programa
function corfirmar(codigo, est) {
    $('.desactivarC').fadeIn(500);
    $.ajax({
            url: "Petaka/Pensum/EditarEstadoModuloPensum",
            type: "POST",
            data: {
                codUsuario: codigo,
                estado: est
            }
        })
        //fin funcion para confirmar estado
        .done(function(json) {
            $('.desactivarC').fadeOut(500);
            if (json.success == true) {
                toastr.success("Acción realizada exitosamente");
                ListarPensum();
            } else {
                //toastr.success("Acción realizada exitosamente", "Señor de Usuarios");
                toastr.error("Request failed: " + json.mensaje);
            }
        })
        .fail(function(jqXHR, textStatus) {
            $('.desactivarC').fadeOut(500);
            toastr.error("Request failed: " + jqXHR.responseText);
        });
    $('#modalconfirmar').modal("hide");
}
//fin función para confirmar estado de los programas
//función para cargar el modal de registrar modulos
function ModalRegistrarModulos() {
    $("#Registrar-Modulos")[0].reset();
    $("#registrar-modulos").modal("show");
}
//fin función para cargar el modal de registrar modulos

//función ajax para registrar módulos
function RegistrarInfoModulos() {
    var RidModulo = $("#RidModulo").val();
    var RintenModulo = $("#RintenModulo").val();
    var Rversion = $("#Rversion").val();
    var RestadoModulo = $("#RestadoModulo").val();
    var Rsede = $("#Rsede").val();
    var Rprograma = $("#Rprograma").val();
    var Robservacion = $("#Robservacion").val();
    var num = /^[0-9]*$/;

    if ($.trim(Rversion) == '') {
        toastr.error("Seleccione versión.");
        $("#Rversion").focus();
    } else if ($.trim(RintenModulo) == '') {
        toastr.error("Ingrese la intensidad en horas, de la duración del modulo.");
        $("#RintenModulo").focus();
    } else if (!num.test($.trim(RintenModulo))) {
        toastr.error("Ingrese intensidad de horas, solo numeros");
        $("#RintenModulo").focus();
    } else if ($.trim(RestadoModulo) == '') {
        toastr.error("Seleccione estado");
        $("#RestadoModulo").focus();
    } else {
        $("desactivarC").fadeIn(500);
        $.ajax({
            url: "Petaka/Pensum/RegistrarInfoModulos",
            type: "POST",
            data: {
                'RidModulo': RidModulo,
                'RintenModulo': RintenModulo,
                'RestadoModulo': RestadoModulo,
                'Rversion': Rversion,
                'Rsede': Rsede,
                'Rprograma': Rprograma,
                'Robservacion':Robservacion,

            },
            dataType: "JSON",
            success: function(json) {
                $(".desactivarC").fadeOut(500);
                if (json.success == true) {
                    toastr.success("Módulo agregado.");
                    $("desactivarC").fadeOut(500);
                    $("#registrar-modulos").modal("hide");
                    $("#Registrar-Modulos")[0].reset();
                    $("#buscar_modulo").val('');
                    ListarPensum();
                    BuscarModulosPensum();

                } else {
                    mensaje("¡Advertencia!", json.mensaje, "warning");
                }
            }
        })
    }
}
//fin función ajax para registrar módulos

//función para cargar modal de editar modulos
function ModalAgregarModulos(cod, nombre) {
    $("#RidModulo").val(cod);
    $("#RnombreModulo").val(nombre);
    $("#registrar-modulos").modal("show");
}
//FIN función para cargar modal de editar modulos

//funcion para la carga del plan de estudio
function CargarNuevoPlanEstudio() {
    $(".desactivarC").fadeIn(500);
    $("#resutado_nuevo_plan").show();
    $(".desactivarC").fadeOut(500);
}

//funcion para listar el pensum
function ListarPensum() {
    $("#tbl_pensum tbody").html('');
    $.ajax({
        url: "Petaka/Pensum/ListarPensum",
        type: "POST",
        data: {
            'Rsede': $("#Rsede").val(),
            'Rprograma': $("#Rprograma").val(),

        },
        dataType: "JSON",
        success: function(json) {

            var edit = '';
            var borrar = '';
            var restore = '';
            var opcion = '';
            var on = 'on';
            var off = 'off'

            if (json.success == true) {

                $("#tbl_pensum tbody").html('<tr><td colspan="5" class="center">Cargado...</td></tr>');
                pensum = '';
                var i = 1;

                if (json.pensum.length != 0) {
                    $.each(json.pensum, function(key, data) {

                        borrar = '<button class="btn btn-xs btn-danger fa fa-trash-o" title="Deshabilitar" onclick="FeEditEstadoModuloPensum(' + data.id_pensum + ',' + "'" + off + "'" + ')"></button>';
                        restore = '<button class="btn btn-xs btn-success fa fa-check" title="Habilitar" onclick="FeEditEstadoModuloPensum(' + data.id_pensum + ',' + "'" + on + "'" + ')"></button>';
                        edit = '<button class="btn btn-xs btn-primary fa fa-edit"  title="Editar"  data-toggle="modal"  onClick = "ModalEditarModuloPensum(' + data.id_pensum + ',' + "'" + data.nombre_modulo + "'" + ',' + data.id_pensum_versionfk + ',' + data.int_horas_pensum + ',' + "'" + data.pensum_observacion + "'" + ')"></button>';

                        if (data.estado_pensum == 'on') { opcion = edit + ' ' + borrar; } else {
                            opcion = restore;
                        }

                        pensum += '<tr>';
                        pensum += '<td>' + i + '</td>';
                        pensum += '<td>' + data.nombre_modulo + '</td>';
                        pensum += '<td>' + data.nombre_version + '</td>';
                        pensum += '<td>' + data.int_horas_pensum + '</td>';
                        pensum += '<td>' + opcion + '</td>';

                        pensum += '</tr>';
                        i++;
                    });

                } else {
                    pensum = '<tr><td colspan="5" class="center">Sin resultados</td></tr>';
                }
                $("#tbl_pensum tbody").html(pensum);
            } else {
                $("#tbl_pensum tbody").html('<tr><td colspan="5" style="text-align:center">' + json.mensaje + '</td></tr>');
            }
        },
    });
}

//funcion para la carga de edición de modulo del pemsum

//funcion editar plan de estudio
function ModalEditarModuloPensum(id_pensum, nombre_modulo, version, horas, observacion) {
    $("#Epensum").val(id_pensum);
    $("#Enombremodulo").val(nombre_modulo);
    $("#Eversion").val(version);
    $("#EintenHoras").val(horas);
    $("#Eobservacion").val(observacion);  
    $("#editar-modulos").modal("show");

}

//funcion para editar la información modulo del plan de estudion
//función ajax para registrar módulos
function EditarModuloPensum() {
    var Epensum = $("#Epensum").val();
    var Eversion = $("#Eversion").val();
    var EintenHoras = $("#EintenHoras").val();
    var Eobservacion = $("#Eobservacion").val();
    var num = /^[0-9]*$/;

    if ($.trim(Eversion) == '') {
        toastr.error("Seleccione versión.");
        $("#Eversion").focus();
    } else if ($.trim(EintenHoras) == '') {
        toastr.error("Ingrese la intensidad en horas, de la duración del modulo.");
        $("#EintenHoras").focus();
    } else if (!num.test($.trim(EintenHoras))) {
        toastr.error("Ingrese intensidad de horas, solo numeros");
        $("#RintenModulo").focus();
    } else {
        $("desactivarC").fadeIn(500);
        $.ajax({
            url: "Petaka/Pensum/EditarModuloPensum",
            type: "POST",
            data: {
                'Epensum': Epensum,
                'Eversion': Eversion,
               'EintenHoras': EintenHoras,
               'Eobservacion':Eobservacion,
            },
            dataType: "JSON",
            success: function(json) {
               if (json.success == true) {
                    toastr.success("Módulo actualizado.");
                    ListarPensum();
                    $("desactivarC").fadeOut(500);
                    $("#editar-modulos").modal("hide");
                    $("#editar-modulos")[0].reset();

                } else {
                    mensaje("¡Advertencia!", json.mensaje, "warning");
                }
            }
        })
    }
}