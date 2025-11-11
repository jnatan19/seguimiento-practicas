$(document).ready(function () {
    combobox("mostrar_sector", "Sectores/Empresa/ListarSectores", "Seleccione un sector...");
    combobox("mostrar_departamento", "Sectores/Empresa/ListarDepartamentos", "Seleccione un Departamento...");
    combobox("mostrar_municipio", "Sectores/Empresa/ListarTodosMunicipios", "Seleccione un municipio...");
    VerSolicitudes();
    CargarMunicipios();
    ListarEmpresas();
    VerSolicitudesCanceladas();
    VerSolicitudesProcesadas();
    VerSolicitudesAsignadas();
});

function CargarMunicipios() {
    $("#mostrar_departamento").change(function () {
        var departamento = $("#mostrar_departamento").val();
        combobox('mostrar_municipio', 'Sectores/Empresa/ListarMunicipios?departamento=' + departamento, 'Seleccione municipio...');
    });
}

function VerSolicitudes() {
    $.ajax({
        url: "Enlace/EnlaceEmpre/VerSolicitudes",
        type: "POST",
        dataType: "JSON",
        success: function (json) {
            if (json.success == true) {

                $("#tbl_solicitudes tbody").html('<tr><td colspan="8" class="center">Cargado...</td></tr>');
                registros = '';
                detalles = '';
                cambiar_estado = '';
                estado = '';
                var i = 1;
                var pad = "00000";

                if (json.registros.length != 0) {
                    $.each(json.registros, function (key, data) {

                        if ((data.valor_solicitud == '1') || (data.valor_solicitud == '2')) {
                            cancelar = '<button  class="btn btn-danger btn-sm" title="cancelar solicitud" onclick="CargarCancelarSolicitud(' + data.id_solicitudp + ',' + "'" + data.nombre_programa + "'" + ',' + data.npracticante_solicitudp + ')"><i class="fa fa-close"></i></button>';
                        } else {
                            cancelar = '<button  disabled  class="btn btn-danger btn-sm" title="cancelar solicitud" onclick="CargarCancelarSolicitud(' + data.id_solicitudp + ',' + "'" + data.nombre_programa + "'" + ',' + data.npracticante_solicitudp + ')"><i class="fa fa-close"></i></button>';
                        }

                        detalles = '<button  class="btn btn-success btn-sm" title="Detalles solicitud" onclick="CargarDetalleSolcitud(' + data.id_solicitudp + ',' + "'" + data.nombre_programa + "'" + ',' + data.npracticante_solicitudp + ',' + "'" + data.nombre_municipio + "'" + ',' + "'" + data.fecha_solicitudp + "'" + ',' + "'" + data.descripcion_solicitudp + "'" + ',' + "'" + data.requisitos_solicitudp + "'" + ',' + "'" + data.nombre_empresa + "'" + ')"><i class = "fa fa-edit"></i></button>';

                        if (data.valor_solicitud == '1') {
                            estado = "<span class='label label-default'>" + data.estado_solicitud + "</span>";
                        } else if (data.valor_solicitud == '2') {
                            estado = "<span class='label label-primary'>" + data.estado_solicitud + "</span>";
                        } else if (data.valor_solicitud == '3') {
                            estado = "<span class='label label-success'>" + data.estado_solicitud + "</span>";
                        } else { estado = "<span class='label label-danger'>" + data.estado_solicitud + "</span>"; }

                        //   detalles = '<button class="btn btn-success btn-sm" title="Ver detalles solicitud" onclick="Detalles(' + data.id_solicitudp + ');"><i class="fa fa-eye"></i></button>';
                        procesar = '<button  class="btn btn-primary btn-sm" title="Procesar solicitud" onclick="CargarProcesarSolicitud(' + data.id_solicitudp + ',' + "'" + data.nombre_programa + "'" + ',' + data.npracticante_solicitudp + ')"><i class="fa fa-check-square-o"></i></button>';

                        var result = (pad + data.id_solicitudp).slice(-pad.length);
                        registros += '<tr>';
                        registros += '<td>' + i + '</td>';
                        registros += '<td style="color:red">' + result + '</td>';
                        registros += '<td>' + data.nombre_empresa + '</td>';
                        registros += '<td>' + data.nombre_programa + '</td>';
                        registros += '<td>' + data.npracticante_solicitudp + '</td>';
                        registros += '<td style="color:red">' + data.fecha_solicitudp + '</td>';
                        registros += '<td>' + estado + '</td>';
                        registros += '<td>' + detalles + ' ' + procesar + ' ' + cancelar + '</td>';
                        registros += '</tr>';
                        i++;
                    });
                    $("#Nsolactiva").html(i - 1);

                } else {
                    registros = '<tr><td colspan="8" class="center">Sin resultados</td></tr>';
                }
                $("#tbl_solicitudes tbody").html(registros);
            } else {
                $("#tbl_solicitudes tbody").html('<tr><td colspan="8" style="text-align:center">¡No hay Solicitudes!</td></tr>');
            }
        },
    });
}

//listas las solicitudes canceladas
function VerSolicitudesCanceladas() {
    $.ajax({
        url: "Enlace/EnlaceEmpre/VerSolicitudesCanceladas",
        type: "POST",
        dataType: "JSON",
        success: function (json) {
            if (json.success == true) {

                $("#tbl_solicitudes_canceladas tbody").html('<tr><td colspan="9" class="center">Cargado...</td></tr>');
                registros = '';
                detalles = '';
                cambiar_estado = '';
                estado = '';
                var i = 1;
                var pad = "00000";
                if (json.registros.length != 0) {
                    $.each(json.registros, function (key, data) {

                        if (data.valor_solicitud == '4') {
                            estado = "<span class='label label-danger'>" + data.estado_solicitud + "</span>";
                        }

                        var result = (pad + data.id_solicitudp).slice(-pad.length);
                        registros += '<tr>';
                        registros += '<td>' + i + '</td>';
                        registros += '<td style="color:red">' + result + '</td>';
                        registros += '<td>' + data.nombre_empresa + '</td>';
                        registros += '<td>' + data.nombre_programa + '</td>';
                        registros += '<td>' + data.npracticante_solicitudp + '</td>';
                        registros += '<td>' + data.fecha_solicitudp + '</td>';
                        registros += '<td style="color:red">' + data.fecha_cancelacion_solicitud + '</td>';
                        registros += '<td style="font-size:12px">' + data.motivo_cancelacion + '</td>';
                        registros += '<td>' + estado + '</td>';
                        registros += '</tr>';
                        i++;
                    });
                    $("#Nsolinactiva").html(i - 1);
                } else {
                    registros = '<tr><td colspan="9" class="center">Sin resultados</td></tr>';
                }
                $("#tbl_solicitudes_canceladas tbody").html(registros);
            } else {
                $("#tbl_solicitudes_canceladas tbody").html('<tr><td colspan="9" style="text-align:center">¡No hay Solicitudes canceladas!</td></tr>');
            }
        },
    });
}

//listado de solicitudes proceadas
function VerSolicitudesProcesadas() {
    $.ajax({
        url: "Enlace/EnlaceEmpre/VerSolicitudesProcesadas",
        type: "POST",
        dataType: "JSON",
        success: function (json) {
            if (json.success == true) {

                $("#tbl_solicitudes_procesadas tbody").html('<tr><td colspan="10" class="center">Cargado...</td></tr>');
                registros = '';
                estado = '';
                var i = 1;
                var pad = "00000";

                if (json.registros.length != 0) {
                    $.each(json.registros, function (key, data) {

                        if (data.valor_solicitud == '2') {
                            estado = "<span class='label label-warning'>" + data.estado_solicitud + "</span>";
                        }
                        var result = (pad + data.id_solicitudp).slice(-pad.length);

                        asignar = '<button   class="btn btn-primary btn-sm" title="Asignar" onclick="CargarAsignarSolicitud(' + data.id_solicitudp + ',' + "'" + data.nombre_programa + "'" + ',' + data.npracticante_solicitudp + ')"><i class="fa fa-gavel"></i></button>';

                        registros += '<tr>';
                        registros += '<td>' + i + '</td>';
                        registros += '<td style="color:red">' + result + '</td>';
                        registros += '<td>' + data.nombre_empresa + '</td>';
                        registros += '<td>' + data.nombre_programa + '</td>';
                        registros += '<td>' + data.npracticante_solicitudp + '</td>';
                        registros += '<td>' + data.fecha_solicitudp + '</td>';
                        registros += '<td style="color:red">' + data.fecha_proceso_solicitud + '</td>';
                        registros += '<td>' + data.observacion_proceso + '</td>';
                        registros += '<td>' + estado + '</td>';
                        registros += '<td>' + asignar + '</td>';
                        registros += '</tr>';
                        i++;
                    });
                    $("#Nsolproceso").html(i - 1);
                } else {
                    registros = '<tr><td colspan="10" class="center">Sin resultados</td></tr>';
                }
                $("#tbl_solicitudes_procesadas tbody").html(registros);
            } else {
                $("#tbl_solicitudes_procesadas tbody").html('<tr><td colspan="10" style="text-align:center">¡No hay Solicitudes en proceso!</td></tr>');
            }
        },
    });
}

//listado de solicitudes asignadas
function VerSolicitudesAsignadas() {
    $.ajax({
        url: "Enlace/EnlaceEmpre/VerSolicitudesAsignadas",
        type: "POST",
        dataType: "JSON",
        success: function (json) {
            if (json.success == true) {

                $("#tbl_solicitudes_asignadas tbody").html('<tr><td colspan="8" class="center">Cargado...</td></tr>');
                registros = '';
                estado = '';
                var i = 1;
                var pad = "00000";

                if (json.registros.length != 0) {
                    $.each(json.registros, function (key, data) {
                        var observacion = '';
                        var fecha = '';
                        if (data.valor_solicitud == '3') {
                            estado = "<span class='label label-success'>" + data.estado_solicitud + "</span>";
                            observacion = data.observacion_asignacion;
                            fecha = data.fecha_asignacion_solicitud;
                        }else if (data.valor_solicitud == '5') {//observacion_cierre
                            estado = "<span class='label label-warning'>CERRADO</span>";
                            observacion = data.observacion_cierre;
                            fecha = data.fecha_cierre_solicitud;
                        }
                        var result = (pad + data.id_solicitudp).slice(-pad.length);

                        registros += '<tr>';
                        registros += '<td>' + i + '</td>';
                        registros += '<td style="color:red">' + result + '</td>';
                        registros += '<td>' + data.nombre_empresa + '</td>';
                        registros += '<td>' + data.nombre_programa + '</td>';
                        registros += '<td>' + data.npracticante_solicitudp + '</td>';
                        registros += '<td>' + data.fecha_solicitudp + '</td>';
                        registros += '<td style="color:red">' + fecha + '</td>';
                        registros += '<td>' + observacion + '</td>';
                        registros += '<td>' + estado + '</td>';
                        registros += '</tr>';
                        i++;
                    });
                    $("#Nsolasignada").html(i - 1);
                } else {
                    registros = '<tr><td colspan="9" class="center">Sin resultados</td></tr>';
                }
                $("#tbl_solicitudes_asignadas tbody").html(registros);
            } else {
                $("#tbl_solicitudes_asignadas tbody").html('<tr><td colspan="9" style="text-align:center">¡No hay Solicitudes asignadas!</td></tr>');
            }
        },
    });
}

function VerDocumentos(id) {
    $.ajax({
        url: "Enlace/EnlaceEmpre/VerDocumentos",
        type: "POST",
        dataType: "JSON",
        data: {
            'empresa': id,
        },
        success: function (json) {
            if (json.success == true) {

                $("#enlacedocumento tbody").html('<tr><td colspan="3" class="center">Cargado...</td></tr>');
                registros = '';
                var i = 1;

                if (json.registros.length != 0) {
                    $.each(json.registros, function (key, data) {
                        registros += '<tr>';
                        registros += '<tr id="' + data.id_documento + '" name="' + data.id_documento + '">';
                        registros += '<td>' + i + '</td>';
                        registros += '<td>' + data.nombre_documento + '</td>';
                        var url = data.url_documento;
                        var descarga = url.replace(/^....../, "");
                        registros += '<td><a class="fa fa-download fa-lg" href="' + descarga + '" download="' + data.nombre_documento + ' ' + data.nombre_empresa.toUpperCase() + '.pdf"></a></td>';
                        registros += '</tr>';
                        i++;
                    });

                } else {
                    registros = '<tr><td colspan="4" style="text-align:center">Sin resultados</td></tr>';
                }
                $("#enlacedocumento tbody").html(registros);
            } else {
                $("#enlacedocumento tbody").html('<tr><td colspan="3" style="text-align:center">¡No se encontraron documentos!</td></tr>');
            }
        },
    });
}

function ActualizarEmpresa() {
    var nit_empresa = $("#mostrar_nit").val();
    var nombre_empresa = $("#mostrar_empresa").val();
    var sector_empresa = $("#mostrar_sector").val();
    var correo_empresa = $("#mostrar_correo").val();
    var telefono_empresa = $("#mostrar_telefono").val();
    var departamento_empresa = $("#mostrar_departamento").val();
    var ciudad_empresa = $("#mostrar_municipio").val();
    var representante_empresa = $("#mostrar_representante").val();
    var direccion = $("#mostrar_direccion").val();
    var personacontacto = $("#personadecontacto").val();
    var telefono_persona = $("#celularcontacto").val();

    if ($.trim(nombre_empresa) == "") {
        toastr.error("Por favor, ingrese el nombre de la empresa.");
        $("#mostrar_empresa").focus();
    } else if ($.trim(sector_empresa) == "") {
        toastr.error("Por favor, ingrese el sector al que pertenece la empresa.");
        $("#mostrar_sector").focus();
    } else if ($.trim(correo_empresa) == "") {
        toastr.error("Por favor, ingrese el correo de la empresa.");
        $("#mostrar_correo").focus();
    } else if ($.trim(telefono_empresa) == "") {
        toastr.error("Por favor, ingrese el telefono de la empresa.");
        $("#mostrar_telefono").focus();
    } else if ($.trim(representante_empresa) == "") {
        toastr.error("Por favor, ingrese el nombre del representante de la empresa.");
        $("#mostrar_representante").focus();
    } else if ($.trim(personacontacto) == "") {
        toastr.error("Por favor,ingrese el nombre de la persona de contacto.");
        $("#personadecontacto").focus();
    } else if ($.trim(telefono_persona) == "") {
        toastr.error("Por favor, ingrese el numero de contacto.");
        $("#celularcontacto").focus();
    } else if ($.trim(departamento_empresa) == "") {
        toastr.error("Por favor, seleccione el departamento donde se encuentra la empresa.");
        $("#mostrar_departamento").focus();
    } else if ($.trim(ciudad_empresa) == "") {
        toastr.error("Por favor, seleccione el municipio donde se encuentra la empresa.");
        $("#mostrar_municipio").focus();
    } else if ($.trim(direccion) == "") {
        toastr.error("Por favor, ingrese la direccion de la empresa.");
        $("#mostrar_direccion").focus();
    } else {
        $(".desactivarC").fadeIn(500);
        $.ajax({
            url: "Sectores/Empresa/ModificarEmpresa",
            type: "POST",
            data: {
                'nombre_empresa': nombre_empresa,
                'correo_empresa': correo_empresa,
                'nit_empresa': nit_empresa,
                'telefono_empresa': telefono_empresa,
                'ciudad_empresa': ciudad_empresa,
                'representante_empresa': representante_empresa,
                'direccion': direccion,
                'id_sectorfk': sector_empresa,
                'personacontacto': personacontacto,
                'telefono_persona': telefono_persona
            },
            dataType: "JSON",
            success: function (empresas) {
                $(".desactivarC").fadeOut(500);
                if (empresas.success == true) {
                    mensaje("¡Hecho!", "Información actualizada correctamente.", "success");
                    $('#detalleempresa').modal("hide");
                    ListarEmpresas();
                } else {
                    mensaje("Error!", empresas.mensaje, "error");
                }

            }
        });
    }
}

function GenerarInformacionEstudiante() {
    $('.desactivarC').fadeIn(500);
    $.post("Enlace/EnlaceEmpre/GenerarInformacionEstudiante")
        .then(function (html) {
            var div = document.createElement("div")
            div.innerHTML = html.trim()
            var element = div.firstChild
            html2pdf()
                .from(element)
                .save();
            mensaje("¡Hecho!", "Reporte Generado exitosamente.", "success");
            $(".desactivarC").fadeOut(500);
        })
        .catch(function (error) {
            console.error(error)
        })
}

function ListarEmpresas() {
    $.ajax({
        type: "POST",
        url: "developer/Models/ListarEmpresas.php",
        dataType: "html",
        error: function () { alert("error petición ajax"); },
        success: function (data) {

            $("#ListadoDeEmpresas").empty();
            $("#ListadoDeEmpresas").append(data).fadeIn(5000);
        }

    });
}
$(function () {
    $('[data-toggle="tooltip"]').tooltip()
})

function ocultar(div) {
    document.getElementById(div).style.display = "none"
}

function mostrar(div) {
    document.getElementById(div).style.display = "block"
}

function EliminarEmpresa(id, nit) {
    var Mensaje = "¿Está seguro de Eliminar esta empresa? </br> Recuerde que al realizar esta acción toda la información y documentos suministrados por esta entidad seran eliminados";
    $('.mensajeconfirm').html(Mensaje);
    $("#idempresaeli").val(id);
    $("#nitempresaeli").val(nit);
    $("#eliminarempresa").modal("show");

}
//funcion para confirmar estado de los salones
function EliminacionConfirmada() {
    var id = $("#idempresaeli").val();
    var nit_empresa = $("#nitempresaeli").val();
    $.ajax({
        url: "Enlace/EnlaceEmpre/EliminarEmpresa",
        type: "POST",
        data: {
            'nit_empresa': nit_empresa
        }
    })
        //fin funcion para confirmar estado de los salones
        .done(function (json) {
            if (json.success == true) {
                EliminarArchivos(id);
                mensaje("¡Hecho!", "Empresa eliminada exitosamente.", "success");
                $("#eliminarempresa").modal("hide");
                ListarEmpresas();
            } else {
                mensaje("Error!", json.mensaje, "error");
            }
        })
        .fail(function (jqXHR, textStatus) { });
}

function EliminarArchivos(id) {
    $.ajax({
        url: "Enlace/EnlaceEmpre/EliminarArchivos",
        type: "POST",
        data: {
            'id_empresa': id
        }
    })
        .done(function (json) {
            if (json.success == true) {
                console.log('Documentos eliminados');
                ListarEmpresas();
            }
        });
}

//funcion para la carga del l modal cancelar solicitudes
function CargarCancelarSolicitud(id, programa, practicante) {
    $("#txtCidsolicitud").val(id);
    $("#Nprograma").html(programa);
    $("#Npracticante").html(practicante);
    $('#cancelar-solicitud').modal({ backdrop: 'static', keyboard: false });
    $("#cancelar-solicitud").modal('show');
}

//funcion para la carga de detalle de la solicitud
function ModalEditarEmpresa(id_empresa, nombre_empresa, nit_empresa, correo_empresa, representante_empresa, telefono_empresa, direccion_empresa, persona_contacto, telefono_persona, id_departamentofk, ciudad_empresa, id_sectorfk) {
    $("#mostrar_nit").val(nit_empresa);
    $("#mostrar_empresa").val(nombre_empresa);
    $("#mostrar_sector").val(id_sectorfk);
    $("#mostrar_correo").val(correo_empresa);
    $("#mostrar_telefono").val(telefono_empresa);
    $("#mostrar_representante").val(representante_empresa);
    $("#mostrar_municipio").val(ciudad_empresa);
    $("#mostrar_departamento").val(id_departamentofk);
    $("#mostrar_direccion").val(direccion_empresa);
    $("#personadecontacto").val(persona_contacto);
    $("#celularcontacto").val(telefono_persona);
    VerDocumentos(id_empresa);
    $('#detalleempresa').modal("show");
}

//funcion para la carga modal detalle solicitudes
function CargarDetalleSolcitud(id_solicitd, programa, practicante, municipio, fecha, descripcion, requisitos, nombre_empresa) {
    $("#id_detallesol").val(id_solicitd);
    $("#progra").val(programa);
    $("#numprac").val(practicante);
    $("#munici").val(municipio);
    $("#fechalte").val(fecha);
    $("#descri").val(descripcion);
    $("#requisi").val(requisitos);
    $("#nomemp").val(nombre_empresa);
    $('#DetalleSolicitud').modal("show");
}

//funcion para cancelar las solicitudes

//cancelar solicitud
function CancelarSolcitudes() {
    var txtCidsolicitud = $("#txtCidsolicitud").val();
    var txtmotivo = $("#txtmotivo").val();

    if ($.trim(txtmotivo) == "") {
        toastr.error("Por favor, ingrese el motivo de la cancelación.");
        $("#txtmotivo").focus();
    } else {
        $(".desactivarC").fadeIn(500);
        $.ajax({
            url: "Enlace/EnlaceEmpre/CancelarSolicitud",
            type: "POST",
            data: {
                'txtCidsolicitud': txtCidsolicitud,
                'txtmotivo': txtmotivo
            },
            dataType: "JSON",
            success: function (json) {
                $(".desactivarC").fadeOut(500);
                if (json.success == true) {
                    mensaje("¡Información!", json.mensaje, "success");
                    $("#Cancelar-Solicitud")[0].reset();
                    $("#cancelar-solicitud").modal('hide');
                    VerSolicitudes();
                    VerSolicitudesCanceladas();
                } else {
                    toastr.error(json.mensaje);
                }
            }
        });

        $.ajax({
            url: "Enlace/EnlaceEmpre/EnviarEmailCancelarSolicitud",
            type: "POST",
            data: {
                'txtCidsolicitud': txtCidsolicitud
            },
            dataType: "JSON",
            success: function (json) {
                $(".desactivarC").fadeOut(500);
                if (json.success == true) {
                    mensaje("¡Información!", json.mensaje, "success");
                    $("#Cancelar-Solicitud")[0].reset();
                    $("#cancelar-solicitud").modal('hide');
                    VerSolicitudes();
                    VerSolicitudesCanceladas();
                } else {
                    toastr.error(json.mensaje);
                }
            }
        });

    }
}

//funcion para la carga del modal de proceso de solicitudes
function CargarProcesarSolicitud(id, programa, practicante) {
    $("#txtPidsolicitud").val(id);
    $("#Pprograma").html(programa);
    $("#Ppracticante").html(practicante);
    $('#procesar-solicitud').modal({ backdrop: 'static', keyboard: false });
    $("#procesar-solicitud").modal('show');
}

//procesar solicitudes
function ProcesarSolicitud() {
    var txtPidsolicitud = $("#txtPidsolicitud").val();
    var txtPobservacion = $("#txtPobservacion").val();

    if ($.trim(txtPobservacion) == "") {
        toastr.error("Por favor, ingrese obseración del proceso.");
        $("#txtPobservacion").focus();
    } else {
        $(".desactivarC").fadeIn(500);
        $.ajax({
            url: "Enlace/EnlaceEmpre/ProcesarSolicitud",
            type: "POST",
            data: {
                'txtPidsolicitud': txtPidsolicitud,
                'txtPobservacion': txtPobservacion
            },
            dataType: "JSON",
            success: function (json) {
                $(".desactivarC").fadeOut(500);
                if (json.success == true) {
                    mensaje("¡Información!", json.mensaje, "success");
                    $("#Procesar-Solicitud")[0].reset();
                    $("#procesar-solicitud").modal('hide');
                    VerSolicitudes();
                    VerSolicitudesProcesadas();
                } else {
                    toastr.error(json.mensaje);
                }
            }
        });
        $.ajax({
            url: "Enlace/EnlaceEmpre/EnviarEmailProcesarSolicitud",
            type: "POST",
            data: {
                'txtPidsolicitud': txtPidsolicitud,
            },
            dataType: "JSON",
            success: function (json) {
                $(".desactivarC").fadeOut(500);
                if (json.success == true) {
                    mensaje("¡Información!", json.mensaje, "success");
                    $("#Procesar-Solicitud")[0].reset();
                    $("#procesar-solicitud").modal('hide');
                    VerSolicitudes();
                    VerSolicitudesProcesadas();
                } else {
                    toastr.error(json.mensaje);
                }
            }
        });

    }
}
//funcion del modal para la cargar Asignar solicitud

function CargarAsignarSolicitud(id, programa, practicante) {
    $("#txtAidsolicitud").val(id);
    $("#Aprograma").html(programa);
    $("#Apracticante").html(practicante);
    $('#asignar-solicitud').modal({ backdrop: 'static', keyboard: false });
    $("#asignar-solicitud").modal('show');
}
//funcion actualizar las solicitudes asignadas

function AsignarSolicitud() {
    var txtAidsolicitud = $("#txtAidsolicitud").val();
    var txtAobservacion = $.trim($("#txtAobservacion").val());
    var opcion_en_proceso = $.trim($("#opcion_en_proceso").val());
    if (opcion_en_proceso != '') {
        if (opcion_en_proceso == '2') {//seguir en proceso
            if (txtAobservacion == "") {
                toastr.error("Por favor, ingrese observación sobre el proceso.");
                $("#txtAobservacion").focus();
            } else {
                $(".desactivarC").fadeIn(500);
                $.ajax({
                    url: "Enlace/EnlaceEmpre/ProcesarSolicitud",
                    type: "POST",
                    data: {
                        'txtPidsolicitud': txtAidsolicitud,
                        'txtPobservacion': txtAobservacion
                    },
                    dataType: "JSON",
                    success: function (json) {
                        $(".desactivarC").fadeOut(500);
                        if (json.success == true) {
                            mensaje("¡Información!", json.mensaje, "success");
                            $("#Asignar-Solicitud")[0].reset();
                            $("#asignar-solicitud").modal('hide');
                            VerSolicitudes();
                            VerSolicitudesProcesadas();
                            VerSolicitudesAsignadas();
                        } else {
                            toastr.error(json.mensaje);
                        }
                    }
                });

                $.ajax({
                    url: "Enlace/EnlaceEmpre/EnviarEmailProcesarSolicitud",
                    type: "POST",
                    data: {
                        'txtPidsolicitud': txtAidsolicitud,
                    },
                    dataType: "JSON",
                    success: function (json) {
                        $(".desactivarC").fadeOut(500);
                        if (json.success == true) {
                            mensaje("¡Información!", json.mensaje, "success");
                            $("#Asignar-Solicitud")[0].reset();
                            $("#asignar-solicitud").modal('hide');
                            VerSolicitudes();
                            VerSolicitudesProcesadas();
                        } else {
                            toastr.error(json.mensaje);
                        }
                    }
                });

            }
        } else if (opcion_en_proceso == '3') {//asignar solicitud
            if ($.trim(txtAobservacion) == "") {
                toastr.error("Por favor, ingrese observación sobre la asinación.");
                $("#txtAobservacion").focus();
            } else {
                $(".desactivarC").fadeIn(500);
                $.ajax({
                    url: "Enlace/EnlaceEmpre/AsignarSolicitud",
                    type: "POST",
                    data: {
                        'txtAidsolicitud': txtAidsolicitud,
                        'txtAobservacion': txtAobservacion
                    },
                    dataType: "JSON",
                    success: function (json) {
                        $(".desactivarC").fadeOut(500);
                        if (json.success == true) {
                            mensaje("¡Información!", json.mensaje, "success");
                            $("#Asignar-Solicitud")[0].reset();
                            $("#asignar-solicitud").modal('hide');
                            VerSolicitudes();
                            VerSolicitudesProcesadas();
                            VerSolicitudesAsignadas();
                        } else {
                            toastr.error(json.mensaje);
                        }
                    }
                });

                $.ajax({
                    url: "Enlace/EnlaceEmpre/EnviarEmailAsignarSolicitud",
                    type: "POST",
                    data: {
                        'txtAidsolicitud': txtAidsolicitud,
                    },
                    dataType: "JSON",
                    success: function (json) {
                        $(".desactivarC").fadeOut(500);
                        if (json.success == true) {
                            mensaje("¡Información!", json.mensaje, "success");
                            $("#Asignar-Solicitud")[0].reset();
                            $("#asignar-solicitud").modal('hide');
                            VerSolicitudes();
                            VerSolicitudesProcesadas();
                            VerSolicitudesAsignadas();
                        } else {
                            toastr.error(json.mensaje);
                        }
                    }
                });

            }
        } else if (opcion_en_proceso == '4') {//cancelar solicitud
            if (txtAobservacion == "") {
                toastr.error("Por favor, ingrese observación sobre la cancelación.");
                $("#txtAobservacion").focus();
            } else {
                $(".desactivarC").fadeIn(500);
                $.ajax({
                    url: "Enlace/EnlaceEmpre/CancelarSolicitud",
                    type: "POST",
                    data: {
                        'txtCidsolicitud': txtAidsolicitud,
                        'txtmotivo': txtAobservacion
                    },
                    dataType: "JSON",
                    success: function (json) {
                        $(".desactivarC").fadeOut(500);
                        if (json.success == true) {
                            mensaje("¡Información!", json.mensaje, "success");
                            $("#Asignar-Solicitud")[0].reset();
                            $("#asignar-solicitud").modal('hide');
                            VerSolicitudes();
                            VerSolicitudesProcesadas();
                            VerSolicitudesAsignadas();
                        } else {
                            toastr.error(json.mensaje);
                        }
                    }
                });

                $.ajax({
                    url: "Enlace/EnlaceEmpre/EnviarEmailCancelarSolicitud",
                    type: "POST",
                    data: {
                        'txtCidsolicitud': txtAidsolicitud
                    },
                    dataType: "JSON",
                    success: function (json) {
                        $(".desactivarC").fadeOut(500);
                        if (json.success == true) {
                            mensaje("¡Información!", json.mensaje, "success");
                            $("#Asignar-Solicitud")[0].reset();//
                            $("#asignar-solicitud").modal('hide');//
                            VerSolicitudes();
                            VerSolicitudesCanceladas();
                        } else {
                            toastr.error(json.mensaje);
                        }
                    }
                });

            }
        }

    } else {
        mensaje("¡Información!", 'Por favor diga que quiere hacer con la petición', "warning");
    }

}

//funcion ceros iniciales