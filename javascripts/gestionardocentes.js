var docente = {
    id:''
}
function aniadirMasDatos(id_docente) {
    $("#vista_principal").hide();
    docente.id = id_docente;
    $("#id_docente").val(id_docente);
    $("#nav_vis_secun").show();
    $.ajax({
        url: 'externo/bloque.php',
        dataType: "html",
        error: function() { alert("error petición ajax"); },
        success: function(data) {
            $("#vista_secundaria").show();
            $("#vista_secundaria").empty();
            $("#vista_secundaria").append(data).fadeIn(5000);
        }
    });
}
function btn_cerrar_vista_secundaria() {
    $("#vista_secundaria").hide();
    $("#vista_principal").show();
    $("#id_docente").val('');
}

$(document).ready(function() {
    ListarDocentes();
    $.ajax({
        url: "LibiaBrito/Perfiles/CargarPerfilDocente",
        type: "POST",
        data: {},
        dataType: "JSON",
        success: function(json) {
            $("·desactivarC").fadeOut(500);
            if (json.success == true) {
                $("#Rid_perfil").val(json.CodigoPerfil);

            }
        }
    });

    //////ESTA FUNCION ES PARA VALIDAR SI EL DOCENTE SE ENCUENTRA REGISTRADO EN LA BASE DE DATOS

    $("#REmailDocente").blur(function() {
        var REmailDocente = $("#REmailDocente").val();
        var mail = /^(([^<>()[\]\.,;:\s@\"]+(\.[^<>()[\]\.,;:\s@\"]+)*)|(\".+\"))@(([^<>()[\]\.,;:\s@\"]+\.)+[^<>()[\]\.,;:\s@\"]{2,})$/i;

        if (REmailDocente.length != 0) {
            if (!mail.test($.trim(REmailDocente))) {
                toastr.error("¡Ingresa un email valido!");
                $("#REmailDocente").val('');
                $("#REmailDocente").focus();
            } else {
                $.ajax({
                    url: "Moe/Docentes/ValidarCorreo",
                    type: "POST",
                    data: { 'REmailDocente': REmailDocente },
                    dataType: "JSON",
                    success: function(json) {
                        if (json.success == true) {
                            swal("¡Advertencia!", json.mensaje, "warning");
                            $("#REmailDocente").val('');
                            $("#REmailDocente").focus();

                        } else {

                            toastr.success(json.mensaje);
                            $("#RIdentificacion").focus();
                        }
                    }
                });
            }
        }
    });

});

//función del datatable, para listar todos los docentes
function ListarDocentes() {
    $('#tbl_docentes').dataTable({
        ajax: "Moe/Docentes/ListarDocentes",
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
        "searching": true,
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
//fin función del datatable, para listar todos los docentes

/// funcion para cargar el modal de editar el estado de los docentes
function ModaltEstadoDocente(codigo, est) {
    var Mensaje;

    if (est == 'off') {
        Mensaje = "¿Está seguro de Deshabilitar este docente?";
    } else {
        Mensaje = "¿Está seguro de Habilitar este docente?";
    }
    $('.mensajeconfirm').html(Mensaje);

    $("#confirmar-ok").attr("onclick", "corfirmar(" + codigo + ",'" + est + "')");

    $("#modalconfirmar-estado-docente").modal("show");

}

///fin funcion para cargar el modal de editar el estado de los docentes

//funcion para confirmar estado
function corfirmar(codigo, est) {
    $('.desactivarC').fadeIn(500);
    $.ajax({
            url: "Moe/Docentes/EditarEstadoDocentes",
            type: "POST",
            data: {
                codUsuario: codigo,
                estado: est
            }
        })
        //fin funcion para confirmar estado

    .done(function(json) {
            $('#tbl_docentes').DataTable().ajax.reload();
            $('.desactivarC').fadeOut(500);
            if (json.success == true) {
                toastr.success("Acción realizada exitosamente", "Señor de Usuarios");
                $("#modalconfirmar-estado-docente").modal("hide")
                $('#tbl_docentes').DataTable().ajax.reload();

            } else {
                //toastr.success("Acción realizada exitosamente", "Señor de Usuarios");
                toastr.error("Request failed: " + json.mensaje);
            }
        })
        .fail(function(jqXHR, textStatus) {
            $('.desactivarC').fadeOut(500);
            toastr.error("Request failed: " + jqXHR.responseText);
        });
    $("#modalconfirmar-estado-docente").modal("hide");

}
//fin editar estado de los docentes

//función para cargar el modal de editar docentes
function ModalEditarDocentes(cod, cedula, genero, nombre, apellido, email, telf, estado) {
    $("#txtIdDocente").val(cod);
    $("#txtIdentificacion").val(cedula);
    $("#txtgenero").val(genero);
    $("#txtnombreDocente").val(nombre);
    $("#txtApellidoDocente").val(apellido);
    $("#txtEmailDocente").val(email);
    $("#txtTelefonoDocente").val(telf);
    $("#txtEstadoDocente").val(estado);
    $("#editar-docentes").modal("show")

}
//fin función para cargar el modal de editar docentes

//función ajax para actualizar la informacion del docente
function ActualizarInfoDocente() {
    var num = /^[0-9]*$/;
    var email = /^(([^<>()[\]\.,;:\s@\"]+(\.[^<>()[\]\.,;:\s@\"]+)*)|(\".+\"))@(([^<>()[\]\.,;:\s@\"]+\.)+[^<>()[\]\.,;:\s@\"]{2,})$/i;
    var txtIdDocente = $("#txtIdDocente").val();
    var txtIdentificacion = $("#txtIdentificacion").val();
    var txtGenero = $("#txtgenero").val();
    var txtnombreDocente = $("#txtnombreDocente").val();
    var txtApellidoDocente = $("#txtApellidoDocente").val();
    var txtEmailDocente = $("#txtEmailDocente").val();
    var txtTelefonoDocente = $("#txtTelefonoDocente").val();
    var txtEstadoDocente = $("#txtEstadoDocente").val();

    if ($.trim(txtIdentificacion) == '') {
        toastr.error("Ingrese la identificación.");
        $("#txtIdentificacion").focus();

    } else if (!num.test($.trim($("#txtIdentificacion").val()))) {

        toastr.error("Ingrese solo números campo identififcación.");
        $("#txtIdentificacion").focus();

    } else if ($.trim(txtGenero) == '') {
        toastr.error("Seleccione el género.");
        $("#txtGenero").focus();

    } else if ($.trim(txtnombreDocente) == '') {
        toastr.error("Ingrese el nombre.");
        $("#txtnombreDocente").focus();

    } else if ($.trim(txtApellidoDocente) == '') {
        toastr.error("Ingrese el apellidos.");
        $("#txtApellidoDocente").focus();

    } else if ($.trim(txtEmailDocente) == '') {
        toastr.error("Ingrese el correo electrónico.");
        $("#txtEmailDocente").focus();

    } else if (!email.test($.trim(txtEmailDocente))) {
        toastr.error("Correo electrónico Invalido.");
        $("#txtEmailDocente").focus();

    } else if ($.trim(txtTelefonoDocente) == '') {
        toastr.error("Ingrese el número de telefono.");
        $("#txtTelefonoDocente").focus();

    } else if (!num.test($.trim(txtTelefonoDocente))) {

        toastr.error("Ingrese solo números campo teléfono ");
        $("#txtTelefonoDocente").focus();

    } else if ($.trim(txtEstadoDocente) == '') {
        toastr.error("Seleccione el estado del docente.");
        $("#txtEstadoDocente").focus();

    } else {
        $("·desactivarC").fadeIn(500);

        $.ajax({
            url: "Moe/Docentes/ActualizarDocentes",
            type: "POST",
            data: {
                'txtIdDocente': txtIdDocente,
                'txtGenero': txtGenero,
                'txtIdentificacion': txtIdentificacion,
                'txtnombreDocente': txtnombreDocente,
                'txtApellidoDocente': txtApellidoDocente,
                'txtEmailDocente': txtEmailDocente,
                'txtTelefonoDocente': txtTelefonoDocente,
                'txtEstadoDocente': txtEstadoDocente,
            },
            dataType: "JSON",
            success: function(json) {
                $("·desactivarC").fadeOut(500);
                if (json.success == true) {
                    toastr.success("Información actualizada correctamente.");
                    $("#editar-docentes").modal("hide");
                    $('#tbl_docentes').DataTable().ajax.reload();

                } else {

                    mensaje("Error", json.mensaje, "error");
                }
            }
        });
    }

}
//fin función ajax para actualizar la informacion del docente

//función para cargar el modal de registro de docentes
function ModalRegistrarDocentes() {
    if ($("#Rid_perfil").length == 0) {
        swal("¡Advertencia!", "Antes de crear los registros de docentes, es necesario crear el perdil de DOCENTE y los ROLES correspondinte, consulte con el administrador del sistema", "warning");

    } else {
        $('#ModalRegistrar-Docentes').modal("show");
    }

}
//fin función para cargar el modal de registro de docentes 

//función ajax para registrar docentes
function RegistrarInfoDocente() {
    var num = /^[0-9]*$/;
    var email = /^(([^<>()[\]\.,;:\s@\"]+(\.[^<>()[\]\.,;:\s@\"]+)*)|(\".+\"))@(([^<>()[\]\.,;:\s@\"]+\.)+[^<>()[\]\.,;:\s@\"]{2,})$/i;
    var RIdentificacion = $("#RIdentificacion").val();
    var RGenero = $("#RGenero").val();
    var RnombreDocente = $("#RnombreDocente").val();
    var RApellidoDocente = $("#RApellidoDocente").val();
    var REmailDocente = $("#REmailDocente").val();
    var RTelefonoDocente = $("#RTelefonoDocente").val();
    var REstadoDocente = $("#REstadoDocente").val();
    var Rid_perfil = $("#Rid_perfil").val();

    if ($.trim(REmailDocente) == '') {
        toastr.error("Ingrese el correo electrónico.");
        $("#REmailDocente").focus();

    } else if (!email.test($.trim(REmailDocente))) {
        toastr.error("Correo electrónico Invalido.");
        $("#REmailDocente").focus();

    } else if ($.trim(RIdentificacion) == '') {
        toastr.error("Ingrese la identificación.");
        $("#RIdentificacion").focus();

    } else if (!num.test($.trim($("#RIdentificacion").val()))) {

        toastr.error("Ingrese solo números campo identififcación.");
        $("#RIdentificacion").focus();

    } else if ($.trim(RGenero) == '') {
        toastr.error("Seleccione el género.");
        $("#RGenero").focus();

    } else if ($.trim(RnombreDocente) == '') {
        toastr.error("Ingrese el nombre.");
        $("#RnombreDocente").focus();

    } else if ($.trim(RApellidoDocente) == '') {
        toastr.error("Ingrese apellidos");
        $("#RApellidoDocente").focus();

    } else if ($.trim(RTelefonoDocente) == '') {
        toastr.error("Ingrese el número teléfono.");
        $("#RTelefonoDocente").focus();

    } else if (!num.test($.trim(RTelefonoDocente))) {

        toastr.error("Ingrese solo números.");
        $("#RTelefonoDocente").focus();

    } else if ($.trim(REstadoDocente) == '') {
        toastr.error("Seleccione el estado.");
        $("#REstadoDocente").focus();

    } else {
        $(".desactivarC").fadeIn(500);

        $.ajax({
            url: "Moe/Docentes/RegistrarInfoDocentes",
            type: "POST",
            data: {
                'RIdentificacion': RIdentificacion,
                'RnombreDocente': RnombreDocente,
                'RApellidoDocente': RApellidoDocente,
                'REmailDocente': REmailDocente,
                'RTelefonoDocente': RTelefonoDocente,
                'REstadoDocente': REstadoDocente,
                'Rid_perfil': Rid_perfil,
                'RGenero': RGenero,

            },
            dataType: "JSON",
            success: function(json) {
                $(".desactivarC").fadeOut(500);
                if (json.success == true) {

                    toastr.success("Información registrada exitosamente.");
                    $("#ModalRegistrar-Docentes").modal("hide")

                    $("#Nuevo-Docente")[0].reset();
                    $('#tbl_docentes').DataTable().ajax.reload();
                } else {
                    mensaje("¡Advertencia!", json.mensaje, "error");
                }
            }
        })
    }

}
//fin función ajax para registrar docentes