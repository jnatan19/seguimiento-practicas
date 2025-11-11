$(document).ready(function() {
    ListarPeriodos();
    $('[data-mask]').inputmask();
});
// datatable para listar los periodos
function ListarPeriodos() {
    $('#tbl_periodos').dataTable({
        ajax: "Nelson/Periodos/ListarPeriodos",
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
            [10, 20, 30, 40, -1],
            [10, 20, 30, 40, "Todos"] // change per page values here
        ],
        "columns": [ //agregar configuraciones a cada una de las columnas de las tablas
            {}, //column 1
            { "class": "center", "orderable": true }, //column 1
            { "class": "center", "orderable": true }, //column 2
            { "class": "center", "orderable": true }, //column 3
            { "class": "center", "orderable": true }, //column 4
            { "class": "center", "orderable": false }, //column 5
        ],
        initComplete: function(oSettings, json) {
            //  $('[data-rel="tooltip"]').tooltip();
        },
        "iDisplayLength": 10
    });
}
//fin datatable para listar los periodos
// función ajax para registrar info de periodos
function RegistrarPeriodos() {
    var RnombrePeriodos = $("#RnombrePeriodos").val();
    var RestadoPeriodos = $("#RestadoPeriodos").val();
    var RFechaInicio = $("#RFechaInicio").val();
    var RFechaFin = $("#RFechaFin").val();

    if ($.trim(RnombrePeriodos) == '') {
        toastr.error("Ingrese nombre del périodo.");
        $("#RnombrePeriodos").focus();

    } else if ($.trim(RFechaInicio) == '') {
        toastr.error("Seleccione fecha de inicio.");
        $("#RFechaInicio").focus();

    } else if ($.trim(RFechaFin) == '') {
        toastr.error("Seleccione fecha final.");
        $("#RFechaFin").focus();

    } else {
        $(".desactivarC").fadeIn(500);
        $.ajax({
            url: "Nelson/Periodos/RegistrarPeriodos",
            type: "POST",
            data: {
                'RnombrePeriodos': RnombrePeriodos,
                'RFechaInicio': RFechaInicio,
                'RFechaFin': RFechaFin,
            },
            dataType: "JSON",
            success: function(json) {
                if (json.success == true) {
                    toastr.success("Información registrada exitosamente.");
                    $("#registrar-periodos").modal("hide");
                    $("#Registrar-Periodos")[0].reset();
                    $('#tbl_periodos').DataTable().ajax.reload();
                } else {
                    swal("¡Advertencia!", json.mensaje, "warning");
                    $(".desactivarC").fadeOut(500);
                }
            }
        });
        $("#registrar-periodos").modal("hide");
        $(".desactivarC").fadeOut();
    }
}


//funcion para confirmar estado
function corfirmar(codigo, est) {
    $('.desactivarC').fadeIn(500);
    $.ajax({
            url: "Nelson/Periodos/EditarEstadoPeriodos",
            type: "POST",
            data: {
                codUsuario: codigo,
                estado: est
            }
        })
        //fin funcion para confirmar estado
        .done(function(json) {
            $('#tbl_periodos').DataTable().ajax.reload();
            $('.desactivarC').fadeOut(500);
            if (json.success == true) {
                toastr.success("Acción realizada exitosamente");
                $('#tbl_periodos').DataTable().ajax.reload();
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
//fin editar estado de las periodos
//función para cargar el modal de editar periodos
function ModalEditarPeriodos(cod, periodo, fechaI, fechaF, estadop) {
    $("#EIdPeriodo").val(cod);
    $("#EnombrePeriodos").val(periodo);
    $("#EFechaInicio").val(fechaI);
    $("#EFechaFin").val(fechaF);
    $("#EestadoPeriodos").val(estadop);
    $("#editar-periodos").modal("show");
}
//fin función para cargar el modal de editar periodos
// función ajax para actualizar info de periodos
function ActualizarInfoPeriodos() {
    var txtIdPeriodo = $("#EIdPeriodo").val();
    var EnombrePeriodos = $("#EnombrePeriodos").val();
    var EFechaInicio = $("#EFechaInicio").val();
    var EFechaFin = $("#EFechaFin").val();
    if ($.trim(EnombrePeriodos) == '') {
        toastr.error("Por favor,asínele un periodo correspondiente al módulo seleccionado.");
        $("#EnombrePeriodos").focus();
    } else if ($.trim(EFechaInicio) == '') {
        toastr.error("Por favor seleccione, la fecha de inicio del periodo.");
        $("#RFechaInicio").focus();
    } else if ($.trim(EFechaFin) == '') {
        toastr.error("Por favor seleccione, la fecha de final del periodo.");
        $("#RFechaFin").focus();
    } else {
        $(".desactivarC").fadeIn(500);

        $.ajax({
            url: "Nelson/Periodos/ActualizarInfoPeriodos",
            type: "POST",
            data: {
                'txtIdPeriodo': txtIdPeriodo,
                'EnombrePeriodos': EnombrePeriodos,
                'EFechaInicio': EFechaInicio,
                'EFechaFin': EFechaFin,
            },
            dataType: "JSON",
            success: function(jsonperiodos) {
                $(".desactivarC").fadeOut();
                if (jsonperiodos.success == true) {
                    toastr.success("Información actualizada correctamente.");
                    $("#editar-periodos").modal("hide");
                    $('.desactivarC').fadeOut(500);
                    $('#tbl_periodos').DataTable().ajax.reload();
                } else {
                    toastr.error(jsonperiodos.mensaje);
                }
            }
        });
        $("#editar-periodos").modal("hide");
        $(".desactivarC").fadeOut();
        $('#tbl_periodos').DataTable().ajax.reload();
    }
}
//fin función ajax para actualizar info de periodos
//función para cargar el modal de resgistrar periodos
function ModalRegistrarPeriodos() {
    $("#registrar-periodos").modal("show");
}
// fin función cargar modal para registrar periodos
//funcion para mostrar el modal del manual de gestión de periodos
function infoGrupos() {
    $("#modalInformacion").modal("show");
}
//funcion para mostrar el modal del manual de gestión de periodos