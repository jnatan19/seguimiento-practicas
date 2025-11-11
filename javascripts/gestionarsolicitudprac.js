$(document).ready(function () {
    combobox("departamento_oferta", "Sectores/Empresa/ListarDepartamentos", "Seleccione un Departamento...");
    combobox("programa_practicante", 'Practicantes/Practicas/CargarProgramasPractica', 'Seleccione una programa...');
    combobox("txtprograma", 'Practicantes/Practicas/CargarProgramasPractica', 'Seleccione una programa...');
    combobox("txtmunicipio", "Practicantes/Practicas/CargarMunicipio", "Seleccione un municipio");
    combobox("txtdepartamento", "Practicantes/Practicas/CargarTodosDepartamento", "Seleccione un departamento");
    //combobox("programaprac", 'Oferta/OfertaPrograma/CargarTodosProgramas', 'Seleccione una programa...');

    CargarMunicipios();
    BuscarContactos();
    VerSolicitudes();
    CargarMunicipiosEdicion();

    $("#BotonEnviar").click(function () {
        var nombreempresa = $("#nomempr").val();
        var codempresa = $("#codempresa").val();
        var programa_practicante = $('select[name="programa_practicante"] option:selected').text();
        var descripcion = $("#descripcion").val();
        var requisitos = $("#requisitos").val();
        var fechalt = $("#fechalt").val();
        var npracticantes = $("#npracticantes").val();
        var correo = $("#corrempr").val();
        var telefono_empresa = $("#telempr").val();
        var nombre_contacto = $("#nomcont").val();
        var telefono_contacto = $("#telcont").val();

        $.ajax({
            url: "developer/Models/emailsolicitudprac.php",
            data: {
                'empresa_solicitud': nombreempresa,
                'nit_solicitud': codempresa,
                'programa_practicante': programa_practicante,
                'descripcion': descripcion,
                'requisitos': requisitos,
                'fechalt': fechalt,
                'npracticantes': npracticantes,
                'correo': correo,
                'telefono_empresa': telefono_empresa,
                'nombre_contacto': nombre_contacto,
                'telefono_contacto': telefono_contacto
            },
            type: "POST",

            success: function (json) {
                if (json.success == true) {
                    toastr.success("Correo enviado");
                }
            }
        });
    });

});

// funcion para la consultas de las solicitudes de la empresa

function VerSolicitudes() {

    var codempresa = $("#codempresa").val();

    $.ajax({
        url: "Practicantes/Practicas/VerSolicitudes",
        data: {
            'codempresa': codempresa
        },
        type: "POST",
        dataType: "JSON",
        success: function (json) {
            if (json.success == true) {
                $("#tbl_solicitudes tbody").html('<tr><td colspan="8" class="center">Cargado...</td></tr>');
                var registros = '';
                var i = 1;
                var pad = "00000";
                obs = '';
                if (json.registros.length != 0) {
                    $.each(json.registros, function (key, data) {
                        var cerrar = '';
                        var vercerrar = '';
                        var editar = '';
                        var cancelar = '';
                        var motivo = '';
                        var estado = '';
                        if ((data.valor_solicitud === '1')) {
                            estado = "<span class='label label-default'>" + data.estado_solicitud + "</span>";
                            cancelar = '<button class="btn btn-danger btn-sm" title="Cancelar solicitud" onclick="CargarCancelarSolicitud(' + data.id_solicitudp + ',' + "'" + data.nombre_programa + "'" + ',' + data.npracticante_solicitudp + ')"><i class="fa fa-close"></i></button>';
                            editar = '<button class="btn btn-success btn-sm" title="Editar solicitud" onclick="CargarEditarSolicitud(' + data.id_solicitudp + ',' + data.programafk + ',' + data.npracticante_solicitudp + ',' + "'" + data.fecha_solicitudp + "'" + ',' + data.municipiofk_solicitudp + ',' + data.encargado_arl + ',' + "'" + data.descripcion_solicitudp + "'" + ',' + "'" + data.requisitos_solicitudp + "'" + ',' + data.id_empresafk + ')"><i class = "fa fa-edit"></i></button>';
                        } else if ((data.valor_solicitud === '2')) {
                            estado = "<span class='label label-primary'>" + data.estado_solicitud + "</span>";
                            cancelar = '<button class="btn btn-danger btn-sm" title="Cancelar solicitud" onclick="CargarCancelarSolicitud(' + data.id_solicitudp + ',' + "'" + data.nombre_programa + "'" + ',' + data.npracticante_solicitudp + ')"><i class="fa fa-close"></i></button>';
                            editar = '<button class="btn btn-success btn-sm" title="Editar solicitud" onclick="CargarEditarSolicitud(' + data.id_solicitudp + ',' + data.programafk + ',' + data.npracticante_solicitudp + ',' + "'" + data.fecha_solicitudp + "'" + ',' + data.municipiofk_solicitudp + ',' + data.encargado_arl + ',' + "'" + data.descripcion_solicitudp + "'" + ',' + "'" + data.requisitos_solicitudp + "'" + ',' + data.id_empresafk + ')"><i class = "fa fa-edit"></i></button>';
                        } else if ((data.valor_solicitud === '3')) {
                            estado = "<span class='label label-success'>" + data.estado_solicitud + "</span>";
                            editar = '<button disabled class="btn btn-success btn-sm" title="Editar solicitud"><i class = "fa fa-edit"></i></button>';//onclick="CargarEditarSolicitud(' + data.id_solicitudp + ',' + data.programafk + ',' + data.npracticante_solicitudp + ',' + "'" + data.fecha_solicitudp + "'" + ',' + data.municipiofk_solicitudp + ',' + data.encargado_arl + ',' + "'" + data.descripcion_solicitudp + "'" + ',' + "'" + data.requisitos_solicitudp + "'" + ',' + data.id_empresafk + ')"
                            cancelar = '<button disabled class="btn btn-danger btn-sm" title="Cancelar solicitud"><i class="fa fa-close"></i></button>';//onclick="CargarCancelarSolicitud(' + data.id_solicitudp + ',' + "'" + data.nombre_programa + "'" + ',' + data.npracticante_solicitudp + ')"
                            cerrar = '<button class="btn btn-warning btn-sm" title="Cerrar solicitud" onclick="cerrarSolicitud(' + data.id_solicitudp + ',' + "'" + data.nombre_programa + "'" + ',' + data.npracticante_solicitudp + ')"><i class="fa fa-key" aria-hidden="true"></i></button>';
                        } else if ((data.valor_solicitud === '4')) {
                            estado = "<span class='label label-info'>" + data.estado_solicitud + "</span>";
                            editar = '<button disabled class="btn btn-success btn-sm" title="Editar solicitud"><i class = "fa fa-edit"></i></button>';//onclick="CargarEditarSolicitud(' + data.id_solicitudp + ',' + data.programafk + ',' + data.npracticante_solicitudp + ',' + "'" + data.fecha_solicitudp + "'" + ',' + data.municipiofk_solicitudp + ',' + data.encargado_arl + ',' + "'" + data.descripcion_solicitudp + "'" + ',' + "'" + data.requisitos_solicitudp + "'" + ',' + data.id_empresafk + ')"
                            cancelar = '<button disabled class="btn btn-danger btn-sm" title="Cancelar solicitud"><i class="fa fa-close"></i></button>';//onclick="CargarCancelarSolicitud(' + data.id_solicitudp + ',' + "'" + data.nombre_programa + "'" + ',' + data.npracticante_solicitudp + ')"
                            motivo = '<button class="btn btn-info btn-sm" title="Motivo cancelación" onclick="CargarMotivoCancelacion(' + data.id_solicitudp + ',' + "'" + data.nombre_programa + "'" + ',' + data.npracticante_solicitudp + ',' + data.motivo_cancelacion + ')"><i class="fa fa-info"></i></button>';
                        } else if ((data.valor_solicitud === '5')) {
                            estado = "<span class='label label-warning'>CERRADO</span>";
                            editar = '<button disabled class="btn btn-success btn-sm" title="Editar solicitud"><i class = "fa fa-edit"></i></button>';//onclick="CargarEditarSolicitud(' + data.id_solicitudp + ',' + data.programafk + ',' + data.npracticante_solicitudp + ',' + "'" + data.fecha_solicitudp + "'" + ',' + data.municipiofk_solicitudp + ',' + data.encargado_arl + ',' + "'" + data.descripcion_solicitudp + "'" + ',' + "'" + data.requisitos_solicitudp + "'" + ',' + data.id_empresafk + ')"
                            cancelar = '<button disabled class="btn btn-danger btn-sm" title="Cancelar solicitud"><i class="fa fa-close"></i></button>';//onclick="CargarCancelarSolicitud(' + data.id_solicitudp + ',' + "'" + data.nombre_programa + "'" + ',' + data.npracticante_solicitudp + ')"
                            vercerrar = '<button class="btn btn-info btn-sm" title="Ver cierre" onclick="cargarCierre(' + "'" + data.nombre_programa + "'" + ',' + data.npracticante_solicitudp + ',\'' + data.observacion_cierre + '\')"><i class="fa fa-info"></i></button>';
                        } else {
                            estado = "<span class='label label-danger'>ERROR</span>";
                        }
                        obs = '<button  class="btn btn-warning btn-sm" title="observacione solicitud" onclick="CargarObservacionSolicitud(' + data.id_solicitudp + ')"><i class="fa fa-commenting-o"></i></button>';
                        var numero = (pad + data.id_solicitudp).slice(-pad.length);
                        registros += '<tr>';
                        registros += '<td style="color:red">' + numero + '</td>';
                        registros += '<td>' + data.fecha_creacion_solicitud + '</td>';
                        registros += '<td>' + data.nombre_empresa + '</td>';
                        registros += '<td>' + data.nombre_programa + '</td>';
                        registros += '<td>' + data.npracticante_solicitudp + '</td>';
                        registros += '<td>' + data.fecha_solicitudp + '</td>';
                        registros += '<td>' + estado + '</td>';
                        registros += '<td>' + editar + ' ' + cancelar + ' ' + motivo + ' ' + cerrar + ' ' + vercerrar + '</td>';
                        registros += '</tr>';
                        i++;
                    });
                    $("#Nsol").html(i - 1);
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

function cerrarSolicitud(id, programa, numeroPracticantes) {
    //Cprograma,Cpracticante,Cid_individuo,txtCmotivo,cerrar_solicitud;
    $('#Cid_individuo').val(id);
    $('#Cprograma').html(programa);
    $('#Cpracticante').html(numeroPracticantes);
    $('#txtCmotivo').val('');
    $('#cerrar_solicitud').modal('show');

}
function cerrarLaSolicitud() {//hacer ajax y validaciones
    var txtCmotivo = $.trim($('#txtCmotivo').val());
    var Cid_individuo = $.trim($('#Cid_individuo').val());
    if (txtCmotivo == '') {
        toastr.error("Por favor, Deje las observaciones al respecto");
        $('#txtCmotivo').focus();
    } else {
        $.ajax({
            url: "Practicantes/Practicas/cerrarLaSolicitud",
            type: "POST",
            data: {
                'Cid_individuo': Cid_individuo,
                'txtCmotivo': txtCmotivo,
            },
            dataType: "JSON",
            success: function (json) {
                if (json.success == true) {
                    toastr.success(json.mensaje,'¡Hecho!');
                    $("#cerrar-solicitud")[0].reset();
                    $("#cerrar_solicitud").modal('hide');
                    VerSolicitudes();
                }else{
                    toastr.error(json.mensaje,'¡Error!');
                }
            }
        });
    }

}
function cargarCierre(programa, numeroPracticantes, objCierre) {
    $('#ver_cierre').modal('show');
    $("#VCprograma").html(programa);
    $("#VCpracticante").html(numeroPracticantes);
    $("#txtVCmotivo").html(objCierre);
}

function CargarMunicipios() {
    $("#departamento_oferta").change(function () {
        var departamento = $("#departamento_oferta").val();
        combobox('municipio_oferta', 'Sectores/Empresa/ListarMunicipios?departamento=' + departamento, 'Seleccione municipio...');
    });

}

function CargarMunicipiosEdicion() {
    $("#txtdepartamento").change(function () {
        var departamento = $("#txtdepartamento").val();
        combobox('txtmunicipio', 'Sectores/Empresa/ListarMunicipios?departamento=' + departamento, 'Seleccione municipio...');
    });

} //funcion para la carga de municipios en el formulario de edicion de solicitudes
function BuscarIDdepartamento(txtmunicipio) {

    $.ajax({
        url: "Practicantes/Practicas/BuscarIDdepartamento",
        type: "POST",
        data: {
            'txtmunicipio': txtmunicipio,
        },
        dataType: "JSON",
        success: function (json) {
            if (json.success == true) {
                $("#txtdepartamento").val(json.departamento);
            }
        }
    });

}

//funcion para la carga del modal edición de solicitudes

function CargarEditarSolicitud(id_solicitud, programa, npracticante, fechasolicitud, municipio, arl, descripcion, requisitos, empresa) {
    $("#txtid_solicitud").val(id_solicitud);
    $("#txtprograma").val(programa);
    $("#txtvacante").val(npracticante);
    $("#txtfecha").val(fechasolicitud);
    $("#txtmunicipio").val(municipio);
    if (arl == '1') {
        $("#txtempresa").prop("checked", true);
    } else {
        $("#txtinstitu").prop("checked", true);
    }
    BuscarIDdepartamento(municipio);
    var departamento = $("#txtid_departamento").val();
    $("#txtdepartamento").val(departamento);

    $("#txtdescripcion").val(descripcion);
    $("#txtrequisitos").val(requisitos);
    $("#txtempresa").val(empresa);

    $('#editar-solicitud').modal({ backdrop: 'static', keyboard: false });
    $("#editar-solicitud").modal('show');
}

//funcion para la carga del l modal cancelar solicitudes
function CargarCancelarSolicitud(id, programa, practicante) {
    $("#txtCidsolicitud").val(id);
    $("#Nprograma").html(programa);
    $("#Npracticante").html(practicante);
    $('#cancelar-solicitud').modal({ backdrop: 'static', keyboard: false });
    $("#cancelar-solicitud").modal('show');
}

//funcion para la carga del modal ver motivos de cancelacion de la solicitud
function CargarMotivoCancelacion(id_solicitud, programa, practicante, motivo) {
    $("#Oprograma").html(programa);
    $("#Opracticante").html(practicante);
    $("#txtOmotivo").val(motivo);
    $('#observacion_cancelacion').modal({ backdrop: 'static', keyboard: false });
    $("#observacion_cancelacion").modal('show');
}

function SolicitarPracticante() {
    var programa_practicante = $("#programa_practicante").val();
    var npracticantes = $("#npracticantes").val();
    var fechalt = $("#fechalt").val();
    var departamento_oferta = $("#departamento_oferta").val();
    var municipio_oferta = $("#municipio_oferta").val();
    var descripcion = $("#descripcion").val();
    var requisitos = $("#requisitos").val();
    var empresa_institu = $('input:radio[name=empresa_institu]:checked').val();

    if ($.trim(programa_practicante) == "") {
        toastr.error("Por favor, Seleccione programa.");
        $("#programa_practicante").focus();
    } else if ($.trim(npracticantes) == "") {
        toastr.error("Por favor, ingrese numero de practicantes.");
        $("#npracticantes").focus();
    } else if ($.trim(fechalt) == "") {
        toastr.error("Por favor, Seleccione la fecha limite");
        $("#fechalt").focus();
    } else if ($.trim(departamento_oferta) == "") {
        toastr.error("Por favor, Seleccione departamento.");
        $("#departamento_oferta").focus();
    } else if ($.trim(municipio_oferta) == "") {
        toastr.error("Por favor, Seleccione municipio.");
        $("#municipio_oferta").focus();
    } else if ($.trim(descripcion) == "") {
        toastr.error("Por favor, Ingrese la descripcion de la oferta.");
        $("#descripcion").focus();
    } else if ($.trim(requisitos) == "") {
        toastr.error("Por favor, Ingrese los requisitos.");
        $("#requisitos").focus();
    } else if ($.trim(empresa_institu) == "") {
        toastr.error("Por favor, Seleccione el encargado de realizar la ARL.");
        $("#empresa_institu").focus();
    } else {
        $(".desactivarC").fadeIn(500);

        $.ajax({
            url: "Practicantes/Practicas/SolicitarPracticante",
            type: "POST",
            data: {
                'programa_practicante': programa_practicante,
                'npracticantes': npracticantes,
                'fechalt': fechalt,
                'departamento_oferta': departamento_oferta,
                'municipio_oferta': municipio_oferta,
                'descripcion': descripcion,
                'requisitos': requisitos,
                'empresa_institu': empresa_institu,
            },
            dataType: "JSON",
            success: function (json) {
                $(".desactivarC").fadeOut(500);
                if (json.success == true) {
                    mensaje("¡Información!", json.mensaje, "success");
                    $("#formulario_solicitudp")[0].reset();
                    VerSolicitudes();
                } else {
                    toastr.error(json.mensaje);
                }
            }
        });

    }
}

//funcion para la edicion de la solicitud
function ActualizarSolicitud() {
    var txtid_solicitud = $("#txtid_solicitud").val();
    var txtprograma = $("#txtprograma").val();
    var txtvacante = $("#txtvacante").val();
    var txtfecha = $("#txtfecha").val();
    var txtdepartamento = $("#txtdepartamento").val();
    var txtmunicipio = $("#txtmunicipio").val();
    var txtrequisitos = $("#txtrequisitos").val();
    var txtdescripcion = $("#txtdescripcion").val();
    var txtempresa_institu = $('input:radio[name=txtempresa_institu]:checked').val();

    if ($.trim(txtprograma) == "") {
        toastr.error("Por favor, Seleccione programa.");
        $("#txtprograma").focus();
    } else
        if ($.trim(txtvacante) == "") {
            toastr.error("Por favor, ingrese numero de practicantes.");
            $("#txtvacante").focus();
        } else if ($.trim(txtfecha) == "") {
            toastr.error("Por favor, Seleccione la fecha limite");
            $("#txtfecha").focus();
        } else if ($.trim(txtdepartamento) == "") {
            toastr.error("Por favor, Seleccione departamento.");
            $("#txtdepartamento").focus();
        } else if ($.trim(txtmunicipio) == "") {
            toastr.error("Por favor, Seleccione municipio.");
            $("#txtmunicipio").focus();
        } else if ($.trim(txtdescripcion) == "") {
            toastr.error("Por favor, Ingrese la descripcion de la oferta.");
            $("#txtdescripcion").focus();
        } else if ($.trim(txtrequisitos) == "") {
            toastr.error("Por favor, Ingrese los requisitos.");
            $("#txtrequisitos").focus();
        } else if ($.trim(txtempresa_institu) == "") {
            toastr.error("Por favor, Seleccione el encargado de realizar la ARL.");
            $("#txtempresa_institu").focus();
        } else {
            $(".desactivarC").fadeIn(500);

            $.ajax({
                url: "Practicantes/Practicas/EditarSolicitud",
                type: "POST",
                data: {
                    'txtid_solicitud': txtid_solicitud,
                    'txtprograma': txtprograma,
                    'txtvacante': txtvacante,
                    'txtfecha': txtfecha,
                    'txtdepartamento': txtdepartamento,
                    'txtmunicipio': txtmunicipio,
                    'txtdescripcion': txtdescripcion,
                    'txtrequisitos': txtrequisitos,
                    'txtempresa_institu': txtempresa_institu
                },
                dataType: "JSON",
                success: function (json) {
                    $(".desactivarC").fadeOut(500);
                    if (json.success == true) {
                        mensaje("¡Información!", json.mensaje, "success");
                        $("#Editar-Solicitud")[0].reset();
                        $("#editar-solicitud").modal('hide');
                        VerSolicitudes();
                    } else {
                        toastr.error(json.mensaje);
                    }
                }
            });

        }
}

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
            url: "Practicantes/Practicas/CancelarSolicitud",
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
                } else {
                    toastr.error(json.mensaje);
                }
            }
        });

    }
}

function BuscarContactos() {
    var codempresa = $("#codempresa").val();
    $.ajax({
        url: "Sectores/Empresa/EmpresaActual",
        type: "POST",
        dataType: "JSON",
        data: {
            'nit_empresabd': codempresa,
        },
        success: function (json) {
            if (json.success == true) {
                registros = Array;
                if (json.registros.length != 0) {
                    $.each(json.registros, function (key, data) {
                        $("#telempr").val(data.telefono_empresa);
                        $("#nomcont").val(data.persona_contacto);
                        $("#telcont").val(data.telefono_persona);
                    });

                }
            }
        },
    });
}

//funcion para la carga del l modal cancelar solicitudes
function CargarObservacionSolicitud(id) {
    $("#txtObsolicitud").val(id);
    $("#observacion-solicitud").modal('show');
}