$(document).ready(function() {
    combobox('txtperiodo', 'Jirafales/Amdadenda/CargarPeriodo', 'Seleccione périodo...');
    combobox('txtperiodoseguimiento', 'Jirafales/Amdadenda/CargarPeriodo', 'Seleccione périodo...');
    combobox('txtperiodocomportamiento', 'Jirafales/Amdadenda/CargarPeriodo', 'Seleccione périodo...');
    ListarSolicitudesEstudiantes();
    ListarSolicitudDocente();
    ListarAusencias();

    $('[data-toggle="tooltip"]').tooltip();

    //cargar las fechas de asistencas
    $("#txtdesdefecha").change(function() {
        var Ddesde = $('#txtdesdefecha').val();
        var Didperiodo = $('#Didperiodo').val();
        var Didcurso = $('#Didcurso').val();
        combobox('txthastafecha', 'Yupi/Bienestar/CargarHastaAsistencia?Didcurso=' + Didcurso + '&Didperiodo=' + Didperiodo + '&Ddesde=' + Ddesde, 'Seleccione semana..');
    });



    //buscar estudiantes
    $('#buscarestudiantes').keyup(function() {
        var consulta = $.trim($('#buscarestudiantes').val());
        $("#buscarestudiantes").focus();
        $("buscarestudiantes").val('');
        if (consulta != '') {
            $.ajax({
                url: "Yupi/Bienestar/BuscarEstudiantes",
                data: {
                    'valor': consulta
                },
                type: "POST",
                dataType: "JSON",
                success: function(json) {
                    if (json.success == true) {
                        $("#tbl_poblacion_estudiantes").show();
                        var j = 1;
                        var array = json.tabla;
                        var filas;
                        var coincidencia = '<span style="background-color:yellow">' + consulta.toUpperCase() + '</span>';
                        recordModulo = '';
                        estado = '';
                        estado_matricula = '';
                        accion = '';

                        if (json.tabla.length != 0) {

                            for (let i = 0; i < array.length; i++) {
                                //   recordModulo = '<button id="MyRecordModulo" data-toggle="popover" data-popover-content="#a1" data-placement="top" title="Click Record Módulo"  class="btn btn-default btn-xs"   onclick="ModalRecordModulo(' + array[i].id_matricula_inscripcionfk + ');">' + array[i].id_matricula_inscripcionfk + '</button>';
                                if (array[i].valor_registro == '2') {
                                    estado = '<span class="label label-success">' + array[i].estado_registro + '</span>';
                                } else if (array[i].valor_registro == '3') {
                                    estado = '<span class="label label-warning">' + array[i].estado_registro + '</span>';
                                } else if (array[i].valor_registro == '4') {
                                    estado = '<span class="label label-danger">' + array[i].estado_registro + '</span>';
                                }



                                if (array[i].matricula_activa == '1') {
                                    estado_matricula = '<span class="label label-danger">INACTIVA</span>';
                                } else {
                                    estado_matricula = '<span class="label label-warning">ACTIVA</span>';
                                }

                                convenio = '<span style="font-size:10px;color:red;">' + array[i].descripcion_convenio + '</span>';
                                sede = '<span style="font-size:10px;color:red;">' + array[i].nombre_sede + '</span>';
                                horario = '<span style="font-size:10px;color:red;">' + array[i].nombre_horario + '</span>';
                                dia = '<span style="font-size:10px;color:red;">' + array[i].dia_horario + '</span>';

                                accion = '<button title="Retirar/aplazar" class="btn btn-primary 	fa fa-gavel" Onclick="ModalAplazamiento(' + array[i].id_estudiante_matricula_detallefk + ',' + "'" + array[i].identificacion + "'" + ',' + "'" + array[i].nombre_estudiante + "'" + ',' + "'" + array[i].apellido_estudiante + "'" + ')"> </button>';

                                filas += '<tr>';
                                filas += '<td>' + array[i].id_estudiante_matricula_detallefk + '</td>';
                                filas += '<td>' + array[i].identificacion.replace(consulta, coincidencia) + '</td>';
                                filas += '<td>' + array[i].apellido_estudiante.replace(consulta, coincidencia) + ' ' + array[i].nombre_estudiante.replace(consulta, coincidencia) + '<br>' + convenio + '</td>';
                                filas += '<td>' + array[i].codigo_curso + '</td>';
                                filas += '<td>' + array[i].nombre_programa + '<br>' + sede + '/' + horario + '/' + dia + '</td>';
                                filas += '<td>' + estado + '</td>';
                                filas += '<td>' + estado_matricula + '</td>';
                                filas += '<td>' + accion + '</td>';
                                filas += '</tr>';
                                j++;
                            }

                        } else {
                            $("#tbl_poblacion_estudiantes tbody").html('');
                            $("#tbl_poblacion_estudiantes tbody").html('<tr><td colspan="9" style="text-align:center">¡No se encontró resultados!</td></tr>');

                        }
                        $("#tbl_poblacion_estudiantes tbody").html(filas);

                    } else {
                        $("#tbl_poblacion_estudiantes tbody").html('<tr><td colspan="9" style="text-align:center">¡No hay registros!</td></tr>');

                    }
                },
            });

        } else {
            $("#resultado_poblacion_estudiante").show();
            $("#tbl_poblacion_estudiantes tbody").html('');
            $("#tbl_poblacion_estudiantes tbody").html('<tr><td colspan="9" style="text-align:center">¡No se encontró resultados!</td></tr>');

        }
    })


});

// datatable para listar las solicitudes
function ListarSolicitudesEstudiantes() {

    $('#tbl_solicitud_estudiante').dataTable({
        ajax: "Yupi/Bienestar/ListarSolicitudesEstudiantes",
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


        "searching": true,
        "paging": false,
        "aaSorting": [
            [0, 'asc']
        ],
        "aLengthMenu": [
            [5, 10, 15, 20, -1],
            [5, 10, 15, 20, "Todos"] // change per page values here
        ],
        "columns": [ //agregar configuraciones a cada una de las columnas de las tablas
            {}, //column 1
            { "class": "center", "orderable": true }, //column 2
            { "class": "center", "orderable": true }, //column 3
            { "class": "center", "orderable": true }, //column 4
            { "class": "center", "orderable": true }, //column 5
            { "class": "center", "orderable": true }, //column 6
            { "class": "center", "orderable": true }, //column 7

        ],
        initComplete: function(oSettings, json) {
            // $('[data-rel="tooltip"]').tooltip(); 
        },
        "iDisplayLength": 5

    });

}


//función para cargar modal editar solicituds
function ModalAceptarSolicitud(id, tipo, motivo) {
    $("#txtid_solicitud").val(id);
    $("#txttiposolicitud").html(tipo);
    $("#txtmotivosolicitud").val(motivo);
    $("#AceptarSolicitud").modal("show");
}

//funcion para la actualizacion la solicitud
function RegistrarAceptarSolicitud() {
    var txtid_solicitud = $("#txtid_solicitud").val();
    var txtfecha_acepta = $("#txtfecha_acepta").val();
    var txtobservacion_acepta = $("#txtobservacion_acepta").val();
    var usuario_sesion = $("#usuario_sesion").val();

    if ($.trim(txtfecha_acepta) == '') {
        toastr.error("Seleccione fecha cita");
        $("#txtfecha_acepta").focus();

    } else if ($.trim(txtobservacion_acepta) == '') {
        toastr.error("ingrese observación aceptación");
        $("#txtobservacion_acepta").focus();

    } else {
        $(".desactivarC").fadeIn(500);
        $.ajax({
            url: "Yupi/Bienestar/RegistrarAceptarSolicitud",
            type: "POST",
            data: {
                'txtid_solicitud': txtid_solicitud,
                'txtfecha_acepta': txtfecha_acepta,
                'txtobservacion_acepta': txtobservacion_acepta,
                'usuario_sesion': usuario_sesion,
            },
            dataType: "JSON",
            success: function(json) {
                $(".desactivarC").fadeOut(500);
                if (json.success == true) {
                    mensaje("Información!", json.mensaje, "success");

                    $("#AceptarSolicitud").modal("hide");
                    $('#tbl_solicitud_estudiante').DataTable().ajax.reload();
                    $("#Aceptar-Solicitud")[0].reset();
                } else {
                    mensaje("¡Advertencia!", json.mensaje, "warning");
                }
            }
        })
    }
}


// función para cargar el modal de registro de solicitud
function ModalRegistrarSolicitud() {
    $("#registrar-solicitud").modal("show");
}


//funcion modal para el activar el formulario de proceso de la solicitud
function ModalProcesarSolicitud(idsolicitud, motivo, tipo, estado, fecha_sol, identificacion, nombre, apellido, telefono, email, celular, programa, fecha_acepta) {
    $(".desactivarC").fadeIn(500);
    $("#idsolicitud").val(idsolicitud);
    $("#Snumero").html(idsolicitud);
    $("#Smotivo").html(motivo);
    $("#Sestado").html(estado);
    $("#Stipo").html(tipo);
    $("#Sfechasolicitud").html(fecha_sol);
    $("#Sidentificacion").html(identificacion);
    $("#Snombre").html(apellido + ' ' + nombre);
    $("#Stelefono").html(telefono);
    $("#Semail").html(email);
    $("#Scelular").html(celular);
    $("#Sprograma").html(programa);
    $("#Sfechaacepta").html(fecha_acepta);
    $("#sol_estudiante").hide();
    $("#pro_solestudiante").show();
    CargarHistorialSeguimiento();
    $(".desactivarC").fadeOut(500);
}


//funcion para regresar a las listas de solicitudes
function RegresarSolicitudEstudiante() {
    $(".desactivarC").fadeIn(500);
    $("#sol_estudiante").show();
    $("#pro_solestudiante").hide();
    $(".desactivarC").fadeOut(500);
}

// función para el registro de sedes
function GuardarSolicitud() {
    var tipo_solicitud = $("#tipo_solicitud").val();
    var motivo_solicitud = $("#motivo_solicitud").val();
    var SesionEstudianteSolicitud = $("#SesionEstudianteSolicitud").val();
    var usuario_sesion = $("#usuario_sesion").val();

    if ($.trim(tipo_solicitud) == '') {
        toastr.error("Seleccione tipo.");
        $("#tipo_solicitud").focus();

    } else if ($.trim(motivo_solicitud) == '') {
        toastr.error("Ingrese el motivo");
        $("#motivo_solicitud").focus();

    } else {
        $(".desactivarC").fadeIn(500);

        $.ajax({
            url: "Roco/Solicitudbae/GuardarSolicitud",
            type: "POST",
            data: {
                'tipo_solicitud': tipo_solicitud,
                'motivo_solicitud': motivo_solicitud,
                'SesionEstudianteSolicitud': SesionEstudianteSolicitud,
                'usuario_sesion': usuario_sesion

            },
            dataType: "JSON",
            success: function(json) {
                $(".desactivarC").fadeOut(500);
                if (json.success == true) {
                    mensaje("Informacion!", json.mensaje, "success");
                    $("#registrar-solicitud").modal("hide");
                    $('#tbl_solicitud_estudiante').DataTable().ajax.reload();
                    $("#Registrar-Solicitud")[0].reset();

                } else {
                    mensaje("¡Advertencia!", json.mensaje, "error");

                }
            }
        });

    }
}

//funcion para guardar el seguimiento de las solicitudes
function RegistrasSeguimientoSolicitud() {
    var idsolicitud = $("#idsolicitud").val();
    var Sseguimiento = $("#Sseguimiento").val();
    var usuario_sesion = $("#usuario_sesion").val();

    if ($.trim(Sseguimiento) == '') {
        toastr.error("Ingrese información de seguimiento.");
        $("#Sseguimiento").focus();

    } else {
        $(".desactivarC").fadeIn(500);

        $.ajax({
            url: "Yupi/Bienestar/RegistrasSeguimientoSolicitud",
            type: "POST",
            data: {
                'idsolicitud': idsolicitud,
                'Sseguimiento': Sseguimiento,
                'usuario_sesion': usuario_sesion,

            },
            dataType: "JSON",
            success: function(json) {
                $(".desactivarC").fadeOut(500);
                if (json.success == true) {
                    CargarHistorialSeguimiento();
                    $("#Sseguimiento").val('');
                    mensaje("Informacion!", json.mensaje, "success");
                } else {
                    mensaje("¡Advertencia!", json.mensaje, "error");
                }
            }
        });

    }
}


//funcion para la carga de historial de seguimientos
function CargarHistorialSeguimiento() {
    var idsolicitud = $("#idsolicitud").val();

    $("#tbl_historial_estudiante tbody").html('');
    $.ajax({
        url: "Yupi/Bienestar/CargarHistorialSeguimiento",
        type: "POST",
        data: { 'idsolicitud': idsolicitud },
        dataType: "JSON",
        success: function(json) {
            if (json.success === true) {

                $("#tbl_historial_estudiante tbody").html('<tr><td colspan="5" class="center">Cargado...</td></tr>');
                lista = '';
                var j = 1;

                if (json.lista.length !== 0) {
                    $.each(json.lista, function(key, data) {
                        eliminar = '<button data-toggle="tooltip" title="Click eliminar"  class="btn btn-danger btn-sm 	fa fa-times-circle"   onclick="ModalEliminarSeguimientoEstudiante(' + data.bs_seguimiento + ');"></button>';

                        lista += '<tr>';
                        lista += '<td>' + j + '</td>';
                        lista += '<td style="width:50%">' + data.bs_observacion + '</td>';
                        lista += '<td>' + data.bs_fecha_seguimiento + '</td>';
                        lista += '<td>' + data.bs_usuario_seguimiento + '</td>';
                        lista += '<td>' + eliminar + '</td>';
                        lista += '</tr>';
                        j++;
                    });

                } else {
                    lista = '<tr><td colspan="5" class="center">Sin resultados</td></tr>';
                    $("#tbl_historial_estudiante tbody").html('');

                }
                $("#tbl_historial_estudiante tbody").html(lista);
                $("#NitemR2").html(j - 1);

            } else {
                $("#tbl_historial_estudiante tbody").html('<tr><td colspan="5" style="text-align:center">¡No se encontró información!</td></tr>');
                $("#NitemR2").html('');
            }
        },
    });
}


//funcion para la carga modal para eliminar item seguimiento de solicitud
function ModalEliminarSeguimientoEstudiante(id) {
    $("#bs_seguimiento").val(id);
    $("#ModalEliminarSeguimientoEstudiante").modal("show");
}

//funcion para eliminar el item de seguimiento de la solicitud
function EliminarItemSeguimientoEstudiante() {
    var bs_seguimiento = $("#bs_seguimiento").val();
    $(".desactivarC").fadeIn(500);

    $.ajax({
        url: "Yupi/Bienestar/EliminarItemSeguimientoEstudiante",
        type: "POST",
        data: { 'bs_seguimiento': bs_seguimiento, },
        dataType: "JSON",
        success: function(json) {
            $(".desactivarC").fadeOut(500);
            if (json.success == true) {
                toastr.success(json.mensaje);
                $("#ModalEliminarSeguimientoEstudiante").modal("hide");
                CargarHistorialSeguimiento();

            } else {
                toastr.error(json.mensaje);
            }
        }
    });
}

//funcion para cancelar la solicitud del estudiante por incumplimiento de cita
function ModalCancelarSolicitudEstudiante(id) {
    $("#Cid_solicitud").val(id);
    $("#ModalCancelarSolicitudEstudiante").modal("show");
}



//funcion para la cancelacion de las solicitudes del estusdainte

function CancelarSolicitudEstudiante() {
    var bae_obscancela = $("#bae_obscancela").val();
    var Cid_solicitud = $("#Cid_solicitud").val();
    var usuario_sesion = $("#usuario_sesion").val();

    if ($.trim(bae_obscancela) == '') {
        toastr.error("Ingrese observación cancelación.");
        $("#bae_obscancela").focus();

    } else {

        $(".desactivarC").fadeIn(500);

        $.ajax({
            url: "Yupi/Bienestar/CancelarSolicitudEstudiante",
            type: "POST",
            data: {
                'Cid_solicitud': Cid_solicitud,
                'bae_obscancela': bae_obscancela,
                'usuario_sesion': usuario_sesion,
            },
            dataType: "JSON",
            success: function(json) {
                $(".desactivarC").fadeOut(500);
                if (json.success == true) {
                    mensaje("Informacion!", json.mensaje, "success");
                    $('#tbl_solicitud_estudiante').DataTable().ajax.reload();
                    $("#ModalCancelarSolicitudEstudiante").modal("hide");


                } else {
                    toastr.error(json.mensaje);
                }
            }
        });
    }
}


//funcion para cerrar la solicitud del estudainte
function ModalCerrarSolicitudEstudiante(id) {
    $("#Ceid_solicitud").val(id);
    $("#ModalCerrarSolicitudEstudiante").modal("show");
}


//funcion para realziar el cierre de la solicitud
function CerrarSolicitudEstudiante() {
    var Ceid_solicitud = $("#Ceid_solicitud").val();
    var usuario_sesion = $("#usuario_sesion").val();

    $(".desactivarC").fadeIn(500);
    $.ajax({
        url: "Yupi/Bienestar/CerrarSolicitudEstudiante",
        type: "POST",
        data: {
            'Ceid_solicitud': Ceid_solicitud,
            'usuario_sesion': usuario_sesion,
        },
        dataType: "JSON",
        success: function(json) {
            $(".desactivarC").fadeOut(500);
            if (json.success == true) {
                toastr.success(json.mensaje);
                $('#tbl_solicitud_estudiante').DataTable().ajax.reload();
                $("#ModalCerrarSolicitudEstudiante").modal("hide");

            } else {
                toastr.error(json.mensaje);
            }
        }
    });

}

//listar las solicitudes del docente
function ListarSolicitudDocente() {

    $('#tbl_solicitud_docente').dataTable({
        ajax: "Yupi/Bienestar/ListarSolicitudDocente",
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


        "searching": true,
        "paging": false,
        "aaSorting": [
            [0, 'asc']
        ],
        "aLengthMenu": [
            [5, 10, 15, 20, -1],
            [5, 10, 15, 20, "Todos"] // change per page values here
        ],
        "columns": [ //agregar configuraciones a cada una de las columnas de las tablas
            {}, //column 1
            { "class": "center", "orderable": true }, //column 2
            { "class": "center", "orderable": true }, //column 3
            { "class": "center", "orderable": true }, //column 4
            { "class": "center", "orderable": true }, //column 5
            { "class": "center", "orderable": true }, //column 6

        ],
        initComplete: function(oSettings, json) {
            // $('[data-rel="tooltip"]').tooltip(); 
        },
        "iDisplayLength": 5

    });

}


//función para cargar modal aceptar solicitud docente
function ModalAceptarSolicitudDocente(id, tipo, motivo) {
    $("#txtid_solicitud_docente").val(id);
    $("#txttiposolicitud_docente").html(tipo);
    $("#txtmotivosolicitud_docente").val(motivo);
    $("#AceptarSolicitudDocente").modal("show");
}


//funcion para aceprtar la solicitud del docente
function RegistrarAceptarSolicitudDocente() {
    var txtid_solicitud_docente = $("#txtid_solicitud_docente").val();
    var txtfecha_acepta_docente = $("#txtfecha_acepta_docente").val();
    var txtobservacion_acepta_docente = $("#txtobservacion_acepta_docente").val();
    var usuario_sesion = $("#usuario_sesion").val();

    if ($.trim(txtfecha_acepta_docente) == '') {
        toastr.error("Seleccione fecha cita");
        $("#txtfecha_acepta_docente").focus();

    } else if ($.trim(txtobservacion_acepta_docente) == '') {
        toastr.error("ingrese observación aceptación");
        $("#txtobservacion_acepta_docente").focus();

    } else {
        $(".desactivarC").fadeIn(500);
        $.ajax({
            url: "Yupi/Bienestar/RegistrarAceptarSolicitudDocente",
            type: "POST",
            data: {
                'txtid_solicitud_docente': txtid_solicitud_docente,
                'txtfecha_acepta_docente': txtfecha_acepta_docente,
                'txtobservacion_acepta_docente': txtobservacion_acepta_docente,
                'usuario_sesion': usuario_sesion,
            },
            dataType: "JSON",
            success: function(json) {
                $(".desactivarC").fadeOut(500);
                if (json.success == true) {
                    mensaje("Información!", json.mensaje, "success");

                    $("#AceptarSolicitudDocente").modal("hide");
                    $('#tbl_solicitud_docente').DataTable().ajax.reload();
                    $("#Aceptar-Solicitud-Docente")[0].reset();
                } else {
                    mensaje("¡Advertencia!", json.mensaje, "warning");
                }
            }
        })
    }
}

//funcion modal para el activar el formulario de proceso de la solicitud
function ModalProcesarSolicitudDocente(idsolicitud, motivo, tipo, estado, fecha_sol, identificacion, nombre, apellido, telefono, email, telefono2, fecha_acepta) {
    $(".desactivarC").fadeIn(500);
    $("#idsolicitud_docente").val(idsolicitud);
    $("#SnumeroDocente").html(idsolicitud);
    $("#SmotivoDocente").html(motivo);
    $("#SestadoDocente").html(estado);
    $("#StipoDocente").html(tipo);
    $("#SfechasolicitudDocente").html(fecha_sol);
    $("#SidentificacionDocente").html(identificacion);
    $("#SnombreDocente").html(apellido + ' ' + nombre);
    $("#StelefonoDocente").html(telefono);
    $("#SemailDocente").html(email);
    $("#ScelularDocente").html(telefono2);
    $("#SfechaaceptaDocente").html(fecha_acepta);
    $("#sol_docente").hide();
    $("#pro_soldocente").show();
    $("#SseguimientoDocente").focus();
    CargarHistorialSeguimientoDocente();
    $(".desactivarC").fadeOut(500);


}


//funcion para regresar a las listas de solicitudes
function RegresarSolicitudDocente() {
    $(".desactivarC").fadeIn(500);
    $("#sol_docente").show();
    $("#pro_soldocente").hide();
    $(".desactivarC").fadeOut(500);
}

//funcion para el registro de seguimiento de solicitud del docente

//funcion para guardar el seguimiento de las solicitudes
function RegistrasSeguimientoSolicitudDocente() {
    var idsolicitud_docente = $("#idsolicitud_docente").val();
    var Sseguimiento_docente = $("#Sseguimiento_docente").val();
    var usuario_sesion = $("#usuario_sesion").val();

    if ($.trim(Sseguimiento_docente) == '') {
        toastr.error("Ingrese información de seguimiento.");
        $("#Sseguimiento_docente").focus();

    } else {
        $(".desactivarC").fadeIn(500);

        $.ajax({
            url: "Yupi/Bienestar/RegistrasSeguimientoSolicitudDocente",
            type: "POST",
            data: {
                'idsolicitud_docente': idsolicitud_docente,
                'Sseguimiento_docente': Sseguimiento_docente,
                'usuario_sesion': usuario_sesion,

            },
            dataType: "JSON",
            success: function(json) {
                $(".desactivarC").fadeOut(500);
                if (json.success == true) {
                    CargarHistorialSeguimientoDocente();
                    $("#SseguimientoDocente").val('');
                    mensaje("Informacion!", json.mensaje, "success");
                } else {
                    mensaje("¡Advertencia!", json.mensaje, "error");
                }
            }
        });

    }
}


//funcion para la carga del seguimiento de docente
function CargarHistorialSeguimientoDocente() {
    var idsolicitud_docente = $("#idsolicitud_docente").val();

    $("#tbl_historial_docente tbody").html('');
    $.ajax({
        url: "Yupi/Bienestar/CargarHistorialSeguimientoDocente",
        type: "POST",
        data: { 'idsolicitud_docente': idsolicitud_docente },
        dataType: "JSON",
        success: function(json) {
            if (json.success === true) {


                $("#tbl_historial_docente tbody").html('<tr><td colspan="4" class="center">Cargado...</td></tr>');
                lista = '';
                var j = 1;

                if (json.lista.length !== 0) {
                    $.each(json.lista, function(key, data) {
                        eliminar = '<button data-toggle="tooltip" title="Click eliminar"  class="btn btn-danger btn-sm 	fa fa-times-circle"   onclick="ModalEliminarSeguimientoDocente(' + data.bsd_seguimiento + ');"></button>';

                        lista += '<tr>';
                        lista += '<td>' + j + '</td>';
                        lista += '<td style="width:50%">' + data.bsd_observacion + '</td>';
                        lista += '<td>' + data.bsd_fecha_seguimiento + '</td>';
                        lista += '<td>' + data.bsd_usuario_seguimiento + '</td>';
                        lista += '<td>' + eliminar + '</td>';
                        lista += '</tr>';
                        j++;
                    });

                } else {
                    lista = '<tr><td colspan="4" class="center">Sin resultados</td></tr>';
                    $("#tbl_historial_docente tbody").html('');

                }
                $("#tbl_historial_docente tbody").html(lista);
                $("#NitemRD2").html(j - 1);

            } else {
                $("#tbl_historial_docente tbody").html('<tr><td colspan="4" style="text-align:center">¡No se encontró información!</td></tr>');
                $("#NitemRD2").html('');
            }
        },
    });
}

//funcion para eliminar items de seguimiento docente

function ModalEliminarSeguimientoDocente(id) {
    $("#bs_seguimiento_docente").val(id);
    $("#ModalEliminarSeguimientoDocente").modal("show");
}

//funcion para eliminar el item de seguimiento de la solicitud
function EliminarItemSeguimientoDocente() {
    var bs_seguimiento_docente = $("#bs_seguimiento_docente").val();

    $(".desactivarC").fadeIn(500);

    $.ajax({
        url: "Yupi/Bienestar/EliminarItemSeguimientoDocente",
        type: "POST",
        data: { 'bs_seguimiento_docente': bs_seguimiento_docente, },
        dataType: "JSON",
        success: function(json) {
            $(".desactivarC").fadeOut(500);
            if (json.success == true) {
                toastr.success(json.mensaje);
                $("#ModalEliminarSeguimientoDocente").modal("hide");
                CargarHistorialSeguimiento();

            } else {
                toastr.error(json.mensaje);
            }
        }
    });
}


//funcion para cancelar la solicitud del docente por incumplimiento de cita
function ModalCancelarSolicitudDocente(id) {
    $("#Cid_solicitud_docente").val(id);
    $("#bad_obscancela_docente").focus();
    $("#ModalCancelarSolicitudDocente").modal("show");
}


//funcion para la cancelacion de las solicitudes del docente
function CancelarSolicitudDocente() {
    var bad_obscancela_docente = $("#bad_obscancela_docente").val();
    var Cid_solicitud_docente = $("#Cid_solicitud_docente").val();
    var usuario_sesion = $("#usuario_sesion").val();

    if ($.trim(bad_obscancela_docente) == '') {
        toastr.error("Ingrese observación cancelación.");
        $("#bad_obscancela_docente").focus();

    } else {

        $(".desactivarC").fadeIn(500);

        $.ajax({
            url: "Yupi/Bienestar/CancelarSolicitudDocente",
            type: "POST",
            data: {
                'Cid_solicitud_docente': Cid_solicitud_docente,
                'bad_obscancela_docente': bad_obscancela_docente,
                'usuario_sesion': usuario_sesion,
            },
            dataType: "JSON",
            success: function(json) {
                $(".desactivarC").fadeOut(500);
                if (json.success == true) {
                    mensaje("Informacion!", json.mensaje, "success");
                    $('#tbl_solicitud_docentte').DataTable().ajax.reload();
                    $("#ModalCancelarSolicitudDocente").modal("hide");


                } else {
                    toastr.error(json.mensaje);
                }
            }
        });
    }
}

//funcion para cerrar la solicitud del docente
function ModalCerrarSolicitudDocente(id) {
    $("#Ceid_solicitud_docente").val(id);
    $("#ModalCerrarSolicitudDocente").modal("show");
}

//funcion para el cierre de solicitud de docente
function CerrarSolicitudDocente() {
    var Ceid_solicitud_docente = $("#Ceid_solicitud_docente").val();
    var usuario_sesion = $("#usuario_sesion").val();

    $(".desactivarC").fadeIn(500);
    $.ajax({
        url: "Yupi/Bienestar/CerrarSolicitudDocente",
        type: "POST",
        data: {
            'Ceid_solicitud_docente': Ceid_solicitud_docente,
            'usuario_sesion': usuario_sesion,
        },
        dataType: "JSON",
        success: function(json) {
            $(".desactivarC").fadeOut(500);
            if (json.success == true) {
                toastr.success(json.mensaje);
                $('#tbl_solicitud_docente').DataTable().ajax.reload();
                $("#ModalCerrarSolicitudDocente").modal("hide");
            } else {
                toastr.error(json.mensaje);
            }
        }
    });
}

//funcion para la carga academica docente
function ConsultaCargaAcademicaDocente() {
    var txtperiodo = $("#txtperiodo").val();

    if ($.trim(txtperiodo) == '') {
        toastr.error("¡Seleccione périodo!");
        $('#txtperiodo').focus();
    } else {
        $(".desactivarC").fadeIn(500);
        $("#resultadocargaacademica").show();
        $("#pro_solestudiante").hide();

        $('#tbl_cursos_carga_academica').dataTable().fnDestroy();
        setTimeout(() => {
            $('#tbl_cursos_carga_academica').dataTable({

                ajax: "Yupi/Bienestar/ConsultaCargaAcademicaDocente?periodo=" + txtperiodo,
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
                "searching": true,
                "paging": false,
                "aaSorting": [
                    [0, 'asc']
                ],
                "aLengthMenu": [
                    [5, 10, 15, 20, -1],
                    [5, 10, 15, 20, "Todos"] // change per page values here
                ],
                "columns": [ //agregar configuraciones a cada una de las columnas de las tablas
                    { "class": "center ancho", "orderable": true }, //column 1
                    { "class": "center ancho", "orderable": true }, //column 2
                    { "class": "center ancho", "orderable": true }, //column 3
                    { "class": "center ancho", "orderable": true }, //column 4
                    { "class": "center ancho", "orderable": true }, //column 5
                    { "class": "center ancho", "orderable": true }, //column 6
                    { "class": "center ancho", "orderable": true }, //column 7
                    { "class": "center ancho", "orderable": true }, //column 8

                ],
                initComplete: function(oSettings, json) {
                    // $('[data-rel="tooltip"]').tooltip(); 
                },
                "iDisplayLength": 5
            });
        }, 500);
        $(".desactivarC").fadeOut(500);


    }
}

//funcion para cargar la captura del informaccion del grupo
function InfoGrupo(idcurso, idperiodo, periodo, codigo_curso, cantidad, ambiente, modulo, sede, horario, dia, apellido_docente, nombre_docente, fechainicio, fechafin) {
    $(".desactivarC").fadeIn(500);
    $("#resultadocargaacademica").hide();
    $("#cabezaconsulta").hide();
    $("#infogrupo").show();
    $("#Didcurso").val(idcurso);
    $("#Didperiodo").val(idperiodo);
    $("#Tperiodo").html(periodo);
    $("#Tcurso").html(codigo_curso);
    $("#Testudiante").html(cantidad);
    $("#Tsalon").html(ambiente);
    $("#Tmodulo").html(modulo);
    $("#Tsede").html(sede + '/' + horario + '/' + dia);
    $("#Tdocente").html(apellido_docente + ' ' + nombre_docente);
    $("#Tfecha").html(fechainicio + '/' + fechafin);
    combobox('txtdesdefecha', 'Yupi/Bienestar/CargarDesdeAsistencia?Fcurso=' + idcurso + '&Fperiodo=' + idperiodo, 'Seleccione semana..');
    $(".desactivarC").fadeOut(500);
}

//funcion para la carga informacion de inasistencias

function IndicadorInasistencia() {
    var Didcurso = $("#Didcurso").val();
    var Didperiodo = $("#Didperiodo").val();
    var txtdesdefecha = $("#txtdesdefecha").val();
    var txthastafecha = $("#txthastafecha").val();
    $(".desactivarC").fadeIn(500);
    $("#tbl_indicador tbody").html('');
    $("#tbl_inasistencia tbody").html('');

    $("#InfoInasistencia").show();
    $.ajax({
        url: "Yupi/Bienestar/IndicadorInasistencia",
        type: "POST",
        data: {
            'Didcurso': Didcurso,
            'Didperiodo': Didperiodo,
            'txtdesdefecha': txtdesdefecha,
            'txthastafecha': txthastafecha
        },
        dataType: "JSON",
        success: function(json) {
            if (json.success === true) {


                $("#tbl_indicador tbody").html('<tr><td colspan="3" class="center">Cargado...</td></tr>');
                lista = '';
                var j = 1;
                var porasistencia = 0;
                var porinasistencia = 0;
                var dias = parseInt(txthastafecha) - parseInt(txtdesdefecha) + 1;
                var totestudiante = parseInt($("#Testudiante").html());
                var proyeccion = dias * totestudiante;
                var indicador = '';



                if (json.lista.length !== 0) {
                    $.each(json.lista, function(key, data) {
                        if (data.total_inasistencias > 0) {
                            //    diferencia = proyeccion - data.total_inasistencias;
                            porinasistencia = (data.total_inasistencias * 100) / proyeccion;
                            porasistencia = 100 - porinasistencia;

                        } else {
                            porcentaje = 0;
                            porinasistencia = 100;
                        }

                        if (porinasistencia <= 30) {
                            indicador = '<span style = "color:green;font-weight: bold;"> CUMPLE </span>';
                        } else {
                            indicador = '<span style = "color:red;font-weight: bold;">NO CUMPLE </span>';

                        }


                        lista += '<tr>';
                        lista += '<td>' + j + '</td>';
                        lista += '<td>' + data.total_inasistencias + '</td>';
                        lista += '<td>' + porasistencia.toFixed(1) + '%' + '</td>';
                        lista += '<td>' + porinasistencia.toFixed(1) + '%' + '</td>';
                        lista += '<td>' + indicador + '</td>';
                        lista += '</tr>';
                        j++;
                    });

                } else {
                    lista = '<tr><td colspan="3" class="center">Sin resultados</td></tr>';
                    $("#tbl_indicador tbody").html('');

                }
                $("#tbl_indicador tbody").html(lista);
                $(".desactivarC").fadeOut(500);

            } else {
                $("#tbl_indicador tbody").html('<tr><td colspan="3" style="text-align:center">¡No se encontró registro de asistencia!</td></tr>');

            }
        },
    });

    //lista de estudiantes
    $.ajax({
        url: "Yupi/Bienestar/ListarInasistencia",
        type: "POST",
        data: {
            'Didcurso': Didcurso,
            'Didperiodo': Didperiodo,
            'txtdesdefecha': txtdesdefecha,
            'txthastafecha': txthastafecha
        },
        dataType: "JSON",
        success: function(json) {
            if (json.success === true) {


                $("#tbl_inasistencia tbody").html('<tr><td colspan="9" class="center">Cargado...</td></tr>');
                lista = '';
                var asistencia = '';
                var estado_seguimiento = '';

                if (json.lista.length !== 0) {
                    $.each(json.lista, function(key, data) {

                        if (data.concepto_asistencia == '2') {
                            asistencia = '<span style="color:red;font-weight:bold;">NO ASISTIÓ</span>';
                        }

                        if (data.estado_seguimiento == '2') {
                            estado_seguimiento = '<span style="color:green;font-weight:bold;">CONTACTADO</span>';
                        } else {
                            estado_seguimiento = '<span style="color:red;font-weight:bold;">POR CONTACTAR</span>';
                        }

                        seguimiento = '<button data-toggle="tooltip" title="Hacer seguimiento"  class="btn btn-danger btn-sm fa fa-group"   onclick="ModalCrearSeguimiento(' + data.id_asistencia + ');"></button>';

                        lista += '<tr>';
                        lista += '<td>' + data.id_asistencia_matriculacursofk + '</td>';
                        lista += '<td>' + data.apellido_estudiante + ' ' + data.nombre_estudiante + '</td>';
                        lista += '<td>' + data.email_estudiante + '</td>';
                        lista += '<td>' + data.telefono_estudiante + '</td>';
                        lista += '<td>' + data.celular_estudiante + '</td>';
                        lista += '<td>' + asistencia + '</td>';
                        lista += '<td>' + estado_seguimiento + '</td>';
                        lista += '<td>' + data.fecha_asistencia + '</td>';
                        lista += '<td>' + seguimiento + '</td>';
                        lista += '</tr>';
                    });

                } else {
                    lista = '<tr><td colspan="9" class="center">Sin resultados</td></tr>';
                    $("#tbl_inasistencia tbody").html('');

                }
                $("#tbl_inasistencia tbody").html(lista);
                $(".desactivarC").fadeOut(500);

            } else {
                $("#tbl_inasistencia tbody").html('<tr><td colspan="9" style="text-align:center">¡No se encontró registro de asistencia!</td></tr>');

            }
        },
    });

}

//funcion para volver al seguimiento de cursos

function RegresarSeguimientoCurso() {
    $(".desactivarC").fadeIn(500);
    $("#resultadocargaacademica").show();
    $("#cabezaconsulta").show();
    $("#InfoInasistencia").hide();
    $("#infogrupo").hide();
    $(".desactivarC").fadeOut(500);;
}
//funcion para la carga del datatable de asusencias
// datatable para listar areas academicas
function ListarAusencias() {
    $('#tbl_ausencias').dataTable({
        ajax: "Yupi/Bienestar/ListarAusencias",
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

        rowCallback: function(row, data) {
            if (data[2] == 'Deshabilitado') {
                $($(row).find("td")[0]).css("color", "#359909");
                $($(row).find("td")[1]).css("color", "#359909");
                $($(row).find("td")[2]).css("color", "#359909");

            }
        },

        "searching": true,
        "paging": true,
        "aaSorting": [
            [0, 'asc']
        ],
        "aLengthMenu": [
            [5, 10, 15, 20, -1],
            [5, 10, 15, 20, "Todos"] // change per page values here
        ],
        "columns": [ //agregar configuraciones a cada una de las columnas de las tablas
            {}, //column 1
            { "class": "center", "orderable": true }, //column 2
            { "class": "center", "orderable": true }, //column 9
            { "class": "center", "orderable": true }, //column 9

        ],
        initComplete: function(oSettings, json) {
            // $('[data-rel="tooltip"]').tooltip(); 
        },
        "iDisplayLength": 5

    });

}

//funcion para la carga del modal para el registro de las ausencia
function ModalRegistrarAusencia() {
    $("#registrar-concepto").modal("show");
}


function RegistrarConcepto() {
    var Rconcepto = $("#Rconcepto").val();
    var Restado_concepto = $("#Restado_concepto").val();

    if ($.trim(Rconcepto) == '') {
        toastr.error("¡Ingrese concepto!");
        $('#Rconcepto').focus();
    } else if ($.trim(Restado_concepto) == '') {
        toastr.error("¡Seleccione estado!");
        $('#Restado_concepto').focus();
    } else {
        $(".desactivarC").fadeIn(500);
        $.ajax({
            url: "Yupi/Bienestar/RegistrarConcepto",
            type: "POST",
            data: {
                'Rconcepto': Rconcepto,
                'Restado_concepto': Restado_concepto,
            },
            dataType: "JSON",
            success: function(json) {
                $(".desactivarC").fadeOut(500);
                if (json.success == true) {
                    toastr.success(json.mensaje);
                    $('#tbl_ausencias').DataTable().ajax.reload();
                    $("#registrar-concepto").modal("hide");
                    $("#Registrar-Concepto")[0].reset();
                } else {
                    toastr.error(json.mensaje);
                }
            }
        });
    }
}

//funcion modal para editar las ausencias
function ModalEditarAusencia(id, descripcion, estado) {
    $("#id_concepto").val(id);
    $("#txtnombre_concepto").val(descripcion);
    $("#txtestado_concepto").val(estado);
    $("#editar-concepto").modal("show");
}

//funcion para editar concepto

function EditarConcepto() {
    var txtnombre_concepto = $("#txtnombre_concepto").val();
    var txtestado_concepto = $("#txtestado_concepto").val();
    var id_concepto = $("#id_concepto").val();

    if ($.trim(txtnombre_concepto) == '') {
        toastr.error("¡Ingrese concepto!");
        $('#txtnombre_concepto').focus();
    } else if ($.trim(txtestado_concepto) == '') {
        toastr.error("¡Seleccione estado!");
        $('#txtestado_concepto').focus();
    } else {
        $(".desactivarC").fadeIn(500);
        $.ajax({
            url: "Yupi/Bienestar/EditarConcepto",
            type: "POST",
            data: {
                'id_concepto': id_concepto,
                'txtnombre_concepto': txtnombre_concepto,
                'txtestado_concepto': txtestado_concepto,
            },
            dataType: "JSON",
            success: function(json) {
                $(".desactivarC").fadeOut(500);
                if (json.success == true) {
                    toastr.success(json.mensaje);
                    $('#tbl_ausencias').DataTable().ajax.reload();
                    $("#editar-concepto").modal("hide");
                    $("#Editar-Concepto")[0].reset();
                } else {
                    toastr.error(json.mensaje);
                }
            }
        });
    }
}

/// funcion para editar el estado de las sedes
function FeEditEstado(codigo, est) {
    var Mensaje;

    if (est == 'off') {
        Mensaje = "¿Está seguro de Deshabilitar esta sede?";
    } else {
        Mensaje = "¿Está seguro de Habilitar esta sede?";
    }
    $('.mensajeconfirm').html(Mensaje);

    $("#confirmar-ok").attr("onclick", "confirmar(" + codigo + ",'" + est + "')");
    $("#modalconfirmar").modal("show");
}

//funcion para confirmar estado
function confirmar(codigo, est) {
    $('.desactivarC').fadeIn(500);
    $.ajax({
            url: "Yupi/Bienestar/EditarEstadoConcepto",
            type: "POST",
            data: {
                codUsuario: codigo,
                estado: est
            }
        })
        //fin funcion para confirmar estado

    .done(function(json) {
            $('#tbl_ausencias').DataTable().ajax.reload();
            $('.desactivarC').fadeOut(500);
            if (json.success == true) {
                toastr.success("Acción realizada");
                $('#modalconfirmar').modal("hide");
                $('#tbl_ausencias').DataTable().ajax.reload();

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
//fin editar estado de las sedes
function ModalCrearSeguimiento(id_asistencia, id_estudiante) {
    $("#id_asistencia").val(id_asistencia);
    $("#id_estudiante").val(id_estudiante);
    combobox('txtausencia', 'Yupi/Bienestar/CargarAusencias', 'Seleccione ausencia...');
    $("#ModalSeguimientoInasistencia").modal("show");
}


function RegistrarSeguimiento() {

    var id_asistencia = $("#id_asistencia").val();
    var txtausencia = $("#txtausencia").val();
    var txtobservacion_ausencia = $("#txtobservacion_ausencia").val();
    var usuario_sesion = $("#usuario_sesion").val();

    if ($.trim(txtausencia) == '') {
        toastr.error("seleccione motivo");
        $('#txtausencia').focus();
    } else if ($.trim(txtobservacion_ausencia) == '') {
        toastr.error("Ingrese observación");
        $('#txtobservacion_ausencia').focus();
    } else {
        $(".desactivarC").fadeIn(500);
        $.ajax({
            url: "Yupi/Bienestar/RegistrarSeguimiento",
            type: "POST",
            data: {
                'id_asistencia': id_asistencia,
                'txtausencia': txtausencia,
                'txtobservacion_ausencia': txtobservacion_ausencia,
                'usuario_sesion': usuario_sesion,
            },
            dataType: "JSON",
            success: function(json) {
                $(".desactivarC").fadeOut(500);
                if (json.success == true) {
                    mensaje("Informacion!", json.mensaje, "success");
                    $("#ModalSeguimientoInasistencia").modal('hide');
                    $("#Registrar-Seguimiento")[0].reset();
                    IndicadorInasistencia();

                } else {
                    toastr.error(json.mensaje);
                }
            }
        });
    }
}


//funcion para la consulta de resultado de seguimientos
function ResultadoSeguimiento() {
    var txtperiodoseguimiento = $("#txtperiodoseguimiento").val();

    if ($.trim(txtperiodoseguimiento) == '') {
        toastr.error("¡Seleccione périodo!");
        $('#txtperiodoseguimiento').focus();
    } else {
        $(".desactivarC").fadeIn(500);
        $("#resultadoseguimiento").show();

        $('#tbl_seguimiento').dataTable().fnDestroy();
        setTimeout(() => {
            $('#tbl_seguimiento').dataTable({

                ajax: "Yupi/Bienestar/ResultadoSeguimiento?periodoseguimiento=" + txtperiodoseguimiento,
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
                "searching": true,
                "paging": false,
                "aaSorting": [
                    [0, 'asc']
                ],
                "aLengthMenu": [
                    [5, 10, 15, 20, -1],
                    [5, 10, 15, 20, "Todos"] // change per page values here
                ],
                "columns": [ //agregar configuraciones a cada una de las columnas de las tablas
                    { "class": "center ancho", "orderable": true }, //column 1
                    { "class": "center ancho", "orderable": true }, //column 2
                    { "class": "center ancho", "orderable": true }, //column 3
                    { "class": "center ancho", "orderable": true }, //column 4
                    { "class": "center ancho", "orderable": true }, //column 5
                    { "class": "center ancho", "orderable": true }, //column 6

                ],
                initComplete: function(oSettings, json) {
                    // $('[data-rel="tooltip"]').tooltip(); 
                },
                "iDisplayLength": 5
            });
        }, 500);
        $(".desactivarC").fadeOut(500);
    }
}

//funcion para hallar el comportamiento de la inasistencia por periodo

function ComportamientoInasistencia() {
    var txtperiodocomportamiento = $("#txtperiodocomportamiento").val();
    $("#resultadocomportamiento").show();
    $("#tbl_comportamiento tbody").html('');
    $(".desactivarC").fadeIn(500);
    $.ajax({
        url: "Yupi/Bienestar/ComportamientoInasistencia?periodocomportamiento=" + txtperiodocomportamiento,
        type: "GET",
        dataType: "JSON",
        success: function(json) {
            if (json.success === true) {

                $("#tbl_comportamiento tbody").html('<tr><td colspan="11" class="center">Cargado...</td></tr>');
                lista = '';
                var j = 1;
                indicador = '';

                if (json.lista.length !== 0) {
                    $.each(json.lista, function(key, data) {

                        if (data.porinasistencia >= 30) {
                            indicador = '<span style="color:red;">NO CUMPLE</span>';
                        } else {
                            indicador = '<span style="color:green;">CUMPLE</span>';
                        }

                        lista += '<tr>';
                        lista += '<td>' + j + '</td>';
                        lista += '<td>' + data.periodo + '</td>';
                        lista += '<td>' + data.codigo_curso + '</td>';
                        lista += '<td>' + data.cantidad + '</td>';
                        lista += '<td>' + data.nombre_programa + '</td>';
                        lista += '<td>' + data.nombre_sede + '</td>';
                        lista += '<td>' + data.nombre_horario + '</td>';
                        lista += '<td>' + data.asistencias + '</td>';
                        lista += '<td>' + data.inasistencias + '</td>';
                        lista += '<td>' + data.porinasistencia + '%' + '</td>';
                        lista += '<td>' + indicador + '</td>';
                        lista += '</tr>';
                        j++;
                    });

                } else {
                    lista = '<tr><td colspan="11" class="center">Sin resultados</td></tr>';
                    $("#tbl_comportamiento tbody").html('');

                }
                $("#tbl_comportamiento tbody").html(lista);

            } else {
                $("#tbl_comportamiento tbody").html('<tr><td colspan="11" style="text-align:center">¡No se encontró registro de asistencia!</td></tr>');
            }
            $(".desactivarC").fadeOut(500);
        },
    });

    $.ajax({
        url: "Yupi/Bienestar/GrupoSinAsistencia?periodocomportamiento=" + txtperiodocomportamiento,
        type: "GET",
        dataType: "JSON",
        success: function(json) {
            if (json.success === true) {

                $("#tbl_noasistencia tbody").html('<tr><td colspan="7" class="center">Cargado...</td></tr>');
                listado = '';
                var i = 1;
                div = '';
                if (json.listado.length !== 0) {
                    $.each(json.listado, function(key, data) {
                        div = '<div id="resemail' + i + '" > </div>';
                        email = '<button class="btn btn-primary btn-xs" Onclick="EnviarEmailRecordatorio(' + i + ',' + data.id_asistencia_modulo + ',' + data.id_periodo_asistenciafk + ')">Email</button>';

                        listado += '<tr>';
                        listado += '<td>' + i + '</td>';
                        listado += '<td>' + data.periodo + '</td>';
                        listado += '<td>' + data.codigo_curso + '</td>';
                        listado += '<td>' + data.nombre_sede + '/' + data.nombre_horario + '/' + data.dia_horario + '</td>';
                        listado += '<td>' + data.nombre_docente + '' + data.apellido_docente + '</td>';
                        listado += '<td>' + data.email_docente + '</td>';
                        listado += '<td >' + div + '</td>';
                        listado += '<td>' + email + '</td>';
                        listado += '</tr>';
                        i++;
                    });

                } else {
                    listado = '<tr><td colspan="7" class="center">Sin resultados</td></tr>';
                    $("#tbl_noasistencia tbody").html('');

                }
                $("#tbl_noasistencia tbody").html(listado);

            } else {
                $("#tbl_noasistencia tbody").html('<tr><td colspan="7" style="text-align:center">¡No se encontró registro de asistencia!</td></tr>');
            }
            $(".desactivarC").fadeOut(500);
        },
    });

}

//funcion enviar email recordatorio
function EnviarEmailRecordatorio(valor, id, periodo) {
    var email = email;
    var id = id;
    var i = valor;
    $.ajax({
        url: "Yupi/Bienestar/EnviarEmailRecordatorio?asistencia=" + id + "&periodoAsistencia=" + periodo,
        type: "GET",
        data: {},
        dataType: "JSON",

        beforeSend: function() {
            $("#resemail" + i).html("<center><img src=assets/img/loading2.gif></center>").fadeIn(500);
        },

        success: function(json) {
            if (json.success == true) {
                $("#resemail" + i).html("<center><img src=assets/img/ok.png></center>");
                toastr.success(json.mensaje);
            } else {
                $("#resemail" + i).html("<center><img src=assets/img/no.png></center>");
            }

        }

    });
}

//funcion modal para aplazamiento de estudiantes
function ModalAplazamiento(id, identidad, nombre, apellido) {
    $("#id_estudiante").val(id);
    $("#txtidentificacion").html(identidad);
    $("#txtnombre").html(apellido + ' ' + nombre);
    $("#ModalAplazamiento").modal("show");
}

//funcion para el registro de retiro o aplazamiento
function RegistrarRetiro() {

    var txtestado = $("#txtestado").val();
    var txtobservacion = $("#txtobservacion").val();
    var id_estudiante = $("#id_estudiante").val();
    var usuario_sesion = $("#usuario_sesion").val();

    if ($.trim(txtestado) == '') {
        toastr.error("seleccione estado");
        $('#txtestado').focus();
    } else if ($.trim(txtobservacion) == '') {
        toastr.error("Ingrese observación");
        $('#txtobservacion').focus();
    } else {
        $(".desactivarC").fadeIn(500);
        $.ajax({
            url: "Yupi/Bienestar/RegistrarRetiro",
            type: "POST",
            data: {
                'txtestado': txtestado,
                'txtobservacion': txtobservacion,
                'id_estudiante': id_estudiante,
                'usuario_sesion': usuario_sesion,
            },
            dataType: "JSON",
            success: function(json) {
                $(".desactivarC").fadeOut(500);
                if (json.success == true) {
                    mensaje("Informacion!", json.mensaje, "success");
                    $("#ModalAplazamiento").modal('hide');
                    $("#Retiro-aplazamiento")[0].reset();
                } else {
                    toastr.error(json.mensaje);
                }
            }
        });
    }
}