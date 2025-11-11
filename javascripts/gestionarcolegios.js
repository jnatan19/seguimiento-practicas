$(document).ready(function() {
    ListarColegio();
    $('[data-mask]').inputmask();
});
// datatable para listar los colegios
function ListarColegio() {
    $('#tbl_colegios').dataTable({
        ajax: "Guayaba/Colegios/ListarColegio",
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
            { "class": "center", "orderable": true }, //column 1
            { "class": "center", "orderable": false }, //column 2
            { "class": "center", "orderable": false } //column 3
        ],
        initComplete: function(oSettings, json) {
            //  $('[data-rel="tooltip"]').tooltip();
        },
        "iDisplayLength": 10
    });
}

// función ajax para registrar info de colegios
function RegistrarColegio() {
    var RnombreColegio = $("#RnombreColegio").val();
    var abreviatura_colegio = $("#Rabreviatura_colegio").val();


    if ($.trim(RnombreColegio) == '') {
        toastr.error("Ingrese nombre del colegio.");
        $("#RnombreColegio").focus();

    } else {
        $(".desactivarC").fadeIn(500);
        $.ajax({
            url: "Guayaba/Colegios/RegistrarColegio",
            type: "POST",
            data: {
                'RnombreColegio': RnombreColegio,
                'abreviatura_colegio': abreviatura_colegio
            },
            dataType: "JSON",
            success: function(json) {
                if (json.success == true) {
                    toastr.success("Información registrada exitosamente.");
                    $('#tbl_colegios').DataTable().ajax.reload();
                    $("#registrar-colegios").modal("hide");
                    $("#Registrar-Colegios")[0].reset();
                } else {
                    swal("¡Advertencia!", json.mensaje, "warning");
                }

            }
        });
        $(".desactivarC").fadeOut();

    }
}


//funcion para confirmar estado
function confirmar(codigo, est) {
    $('.desactivarC').fadeIn(500);
    $.ajax({
            url: "Guayaba/Colegios/EditarEstadoColegio",
            type: "POST",
            data: {
                codUsuario: codigo,
                estado: est
            }
        })
        //fin funcion para confirmar estado
        .done(function(json) {
            if (json.success == true) {
                toastr.success("Acción realizada exitosamente");
                $('#tbl_colegios').DataTable().ajax.reload();
                $('.desactivarC').fadeOut(500);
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


//función para cargar el modal de editar colegios
function ModalEditarColegio(id, nombre, abreviatura) {

    $("#idcolegio").val(id);
    $("#Enombrecolegio").val(nombre);
    $("#Eabreviatura_colegio").val(abreviatura);
    $("#editar-colegios").modal("show");
}


// función ajax para actualizar info de colegios
function ActualizarColegio() {
    var idcolegio = $("#idcolegio").val();
    var Enombrecolegio = $("#Enombrecolegio").val();
    var abreviatura_colegio = $("#Eabreviatura_colegio").val();

    if ($.trim(Enombrecolegio) == '') {
        toastr.error("Por favor,asínele un periodo correspondiente al módulo seleccionado.");
        $("#Enombrecolegio").focus();

    } else {
        $(".desactivarC").fadeIn(500);

        $.ajax({
            url: "Guayaba/Colegios/ActualizarColegio",
            type: "POST",
            data: {
                'idcolegio': idcolegio,
                'Enombrecolegio': Enombrecolegio,
                'abreviatura_colegio': abreviatura_colegio
            },
            dataType: "JSON",
            success: function(json) {
                $(".desactivarC").fadeOut();
                if (json.success == true) {
                    toastr.success("Información actualizada correctamente.");
                    $("#editar-colegios").modal("hide");
                    $('.desactivarC').fadeOut(500);
                    $('#tbl_colegios').DataTable().ajax.reload();
                } else {
                    toastr.error(json.mensaje);
                }
            }
        });
        $("#editar-colegios").modal("hide");
        $(".desactivarC").fadeOut();
        $('#tbl_colegios').DataTable().ajax.reload();
    }
}

//función para cargar el modal de resgistrar colegios
function ModalRegistrarColegio() {
    $("#RnombreColegio").val('');
    $("#Rabreviatura_colegio").val('');
    $("#registrar-colegios").modal("show");
}