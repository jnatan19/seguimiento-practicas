$(document).ready(function() {

    //$("#EProgramaModulo").disabled =true;

    $("#btnConsultar").click(function() {
        var programa = $("#programa").val();
        var sede = $("#sede").val();
        $("#tbl_modulo tbody").html('');
        $("desactivarC").fadeIn(500);
        $("#resultado").show();
        $.ajax({
            url: "GranPa/Amdcurso/CargarPensum",
            type: "POST",
            data: {
                'sede': $("#sede").val(),
                'programa': $("#programa").val(),
            },
            dataType: "JSON",
            success: function(json) {
                if (json.success == true) {

                    $("#tbl_modulo tbody").html('<tr><td colspan="3" class="center">Cargado...</td></tr>');
                    pensum = '';
                    var i = 1,
                        tot = 0;

                    if (json.pensum.length != 0) {
                        $.each(json.pensum, function(key, data) {
                            pensum += '<tr>';
                            pensum += '<tr id="' + data.id_modulo + '" name="' + data.id_modulo + '">';
                            pensum += '<td>' + i + '</td>';
                            pensum += '<td>' + data.nombre_modulo + '</td>';
                            pensum += '<td>' + data.nombre_version + '</td>';
                            pensum += '<td>' + data.intensidad_horas + '</td>';
                            pensum += '</tr>';
                            i++;
                            tot = parseInt(tot) + parseInt(data.intensidad_horas);
                        });

                    } else {
                        pensum = '<tr><td colspan="3" class="center">Sin resultados</td></tr>';
                    }
                    $("desactivarC").fadeOut(500);
                    $("#tbl_modulo tbody").html(pensum);
                    $("#total").html(tot);
                } else {
                    $("#tbl_modulo tbody").html('<tr><td colspan="3" style="text-align:center">¡No se encontraron módulos, Debe alimentar en el plan de estudio!</td></tr>');
                }
            },
        });
    });
});

//funcion para busqueda de modulos 
function BuscarModulos() {
    var consulta = $("#buscar").val();
    $("#buscar").focus();

    if (consulta.length == 0) {
        $("#resultado_buscar").empty();
    } else {
        $.ajax({
            type: "POST",
            url: 'developer/Models/BuscarModulos.php',
            data: "b=" + consulta,
            dataType: "html",

            error: function() { alert("error petición ajax"); },
            success: function(data) {
                $("#resultado_buscar").show();
                $("#resultado_buscar").empty();
                $("#resultado_buscar").append(data).fadeIn(5000);

            }

        });
    }
}

// función para cargar el modal de editar el estado de los programas
function ModalEditEstadoModulos(codigo, est) {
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
            url: "Apu/Modulos/EditarEstadoModulos",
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
                BuscarModulos();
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
    var RnombreModulo = $("#RnombreModulo").val();
    var RestadoModulo = $("#RestadoModulo").val();
    var RtipoModulo = $("#RtipoModulo").val();
    var num = /^[0-9]*$/;
    if ($.trim(RnombreModulo) == '') {
        toastr.error("Ingrese nombre del módulo.");
        $("#RnombreModulo").focus();

    } else if ($.trim(RtipoModulo) == '') {
        toastr.error("Seleccione tipo.");
        $("#RtipoModulo").focus();

    } else if ($.trim(RestadoModulo) == '') {
        toastr.error("Seleccione estado");
        $("#RestadoModulo").focus();

    } else {
        $("desactivarC").fadeIn(500);
        $.ajax({
            url: "Apu/Modulos/RegistrarInfoModulos",
            type: "POST",
            data: {
                'RnombreModulo': RnombreModulo,
                'RestadoModulo': RestadoModulo,
                'RtipoModulo': RtipoModulo,

            },
            dataType: "JSON",
            success: function(json) {
                $(".desactivarC").fadeOut(500);
                if (json.success == true) {
                    toastr.success("Información registrada exitosamente.");
                    $("desactivarC").fadeOut(500);
                    $("#registrar-modulos").modal("hide");
                    $("#Registrar-Modulos")[0].reset();
                    BuscarModulos();
                } else {
                    mensaje("¡Advertencia!", json.mensaje, "warning");
                }
            }
        })
    }
}
//fin función ajax para registrar módulos

//función para cargar modal de editar modulos
function ModalEditarModulos(cod, nombre, tipo, estado) {
    $("#EIdModulo").val(cod);
    $("#EnombreModulo").val(nombre);
    $("#EtipoModulo").val(tipo);
    $("#EestadoModulo").val(estado);
    $("#editar-modulos").modal("show");
}
//FIN función para cargar modal de editar modulos

//función ajax para editar módulos
function ActualizarInfoModulos() {
    var EIdModulo = $("#EIdModulo").val();
    var EnombreModulo = $("#EnombreModulo").val();
    var EestadoModulo = $("#EestadoModulo").val();
    var EtipoModulo = $("#EtipoModulo").val();
    var num = /^[0-9]*$/;

    if ($.trim(EnombreModulo) == '') {
        toastr.error("Ingrese el nombre del modulo");
        $("#EnombreModulo").focus();

    } else if ($.trim(EtipoModulo) == '') {
        toastr.error("Seleccione un programa académico.");
        $("#EtipoModulo").focus();

    } else if ($.trim(EestadoModulo) == '') {
        toastr.error("Seleccione estado.");
        $("#EestadoModulo").focus();

    } else {
        $("desactivarC").fadeIn(500);
        $.ajax({
            url: "Apu/Modulos/ActualizarInfoModulos",
            type: "POST",
            data: {
                'EIdModulo': EIdModulo,
                'EnombreModulo': EnombreModulo,
                'EestadoModulo': EestadoModulo,
                'EtipoModulo': EtipoModulo,
            },
            dataType: "JSON",
            success: function(jsonmodulos) {
                if (jsonmodulos.success == true) {
                    toastr.success("Información actualizada correctamente.");
                    $("#editar-modulos").modal("hide");
                    $("#Editar-Modulos")[0].reset();
                    BuscarModulos();
                } else {
                    toastr.error(jsonmodulos.mensaje);
                }
            }
        });
    }
}

function ListarModulosPorPrograma() {
    var programamod = $("#programamod").val();
    $.ajax({
        url: "Apu/Modulos/ListarModulosPorPrograma",
        type: "POST",
        data: {
            'programamod': programamod
        },
        dataType: "JSON",
        success: function(json) {
            document.getElementById("losclonesmodul").style.display = "block";
            if (json.success == true) {

                $("#tbl_clonesmodul tbody").html('<tr><td colspan="3" class="center">Cargado...</td></tr>');
                registros = '';
                var i = 1;

                if (json.registros.length != 0) {
                    $.each(json.registros, function(key, data) {
                        registros += '<tr>';
                        registros += '<tr">';
                        registros += '<td>' + i + '</td>';
                        registros += '<td>' + data.nombre_modulo + '</td>';
                        registros += '<td>' + data.nombre_version + '</td>';
                        registros += '<td>' + data.intensidad_horas + '</td>';
                        registros += '<td>' + data.nombre_programa + '</td>';
                        registros += '<td>' + data.nombre_sede + '</td>';
                        registros += '<td><input type="checkbox" id="check' + i + '" name="check' + i + '" value="' + data.id_modulo + '" checked></td>';

                        registros += '</tr>';
                        i++;
                    });

                } else {
                    registros = '<tr><td colspan="6" style="text-align:center">Sin resultados</td></tr>';
                }
                $("#tbl_clonesmodul tbody").html(registros);
            } else {
                $("#tbl_clonesmodul tbody").html('<tr><td colspan="6" style="text-align:center">¡No se encontraron elementos!</td></tr>');
            }
        },
    });
}