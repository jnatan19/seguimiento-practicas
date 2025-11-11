$(document).ready(function() {
    ListarEntidad();
});

// datatable para listar las sedes
function ListarEntidad() {
    $('#tbl_entidad').dataTable({
        ajax: "Maggi/Entidad/ListarEntidad",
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

        "paging": false,
        "searching": true,
        "aaSorting": [
            [0, 'asc']
        ],
        "aLengthMenu": [
            [10, 15, 20, 25, -1],
            [10, 15, 20, 25, "Todos"] // change per page values here
        ],

        "paging": true,
        "ordering": true,
        "info": true,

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

        "columns": [ //agregar configuraciones a cada una de las columnas de las tablas
            {}, //column 1
            { "class": "center", "orderable": true }, //column 
            { "class": "center", "orderable": true }, //column 9
            { "class": "center", "orderable": true },
            { "class": "center", "orderable": true },
        ],

        initComplete: function(oSettings, json) {
            // $('[data-rel="tooltip"]').tooltip(); 
        },
        "iDisplayLength": 5
    });
}
//fin datatable para listar las entidades de financiacion

//función para cargar el modal de editar
function ModalEditarEntidad(cod, nombre, modo_pago) {
    $("#id_financia").val(cod);
    $("#enombre_financia").val(nombre);
    $("#emodo_pago").val(modo_pago);
    $("#editar-entidad").modal("show");
}
//función para cargar el modal de editar

//funcion para la actualizacion de entidades de financiacion
function EditarEntidad() {
    var id_financia = $("#id_financia").val();
    var enombre_financia = $("#enombre_financia").val();
    var emodo_pago = $("#emodo_pago").val();

    if ($.trim(enombre_financia) == '') {
        toastr.error("Por favor, ingrese el nombre de la entidad financiera.");
        $("#enombre_financia").focus();
    } else if ($.trim(emodo_pago) == '') {
        toastr.error("Por favor, seleccione el modo pago.");
        $("#emodo_pago").focus();

    } else {

        $(".desactivarC").fadeIn(500);

        $.ajax({
            url: "Maggi/Entidad/EditarEntidad",
            type: "POST",
            data: {
                'id_financia': id_financia,
                'enombre_financia': enombre_financia,
                'emodo_pago': emodo_pago,
            },
            dataType: "JSON",
            success: function(json) {
                $(".desactivarC").fadeOut(500);
                if (json.success == true) {

                    $('#tbl_entidad').DataTable().ajax.reload();
                    toastr.success("Información actualizada.");
                    $("#editar-entidad").modal("hide");
                    $("#Editar-entidad")[0].reset();
                } else {
                    toastr.error(json.mensaje);
                }
            }
        })
    }
}
//fin funcion para la actualizacion de entidad de financiacion

// función para cargar el modal de registro de las entidad
function ModalRegistrarEntidad() {
    $("#Registrar-Entidad")[0].reset();
    $("#registrar-entidad").modal("show");
}
//fin función para cargar el modal de registro de sedes

// función para el registro de sedes
function RegistrarEntidad() {
    var nombre_financia = $("#nombre_financia").val();
    var estado_financia = $("#estado_financia").val();
    var modo_pago = $("#modo_pago").val();

    if ($.trim(nombre_financia) == '') {
        toastr.error("Por favor, ingrese el nombre de la Nueva Entidad de financiacion .");
        $("#nombre_financia").focus();

    } else if ($.trim(modo_pago) == '') {
        toastr.error("Por favor, seleccione el modo pago .");
        $("#nombre_financia").focus();

    } else if ($.trim(estado_financia) == '') {
        toastr.error("Por favor, selecione el estado de la Nueva Entidad");
        $("#estado_financia").focus();

    } else {
        $(".desactivarC").fadeIn(500);
        $.ajax({
            url: "Maggi/Entidad/RegistrarEntidad",
            type: "POST",
            data: {
                'nombre_financia': nombre_financia,
                'modo_pago': modo_pago,
                'estado_financia': estado_financia,

            },
            dataType: "JSON",
            success: function(json) {

                if (json.success == true) {
                    $(".desactivarC").fadeOut(500);
                    $('#tbl_entidad').DataTable().ajax.reload();
                    toastr.success("Información Almacenada.");
                    $("#registrar-entidad").modal("hide");

                    $("#Registrar-Entidad")[0].reset();
                } else {
                    mensaje("¡Advertencia!", json.mensaje, "error");
                    $(".desactivarC").fadeOut(500);
                }
            }
        });

    }
}
//fin función para el registro de sedes

/// funcion para editar el estado de las sedes
function FeEditEstado(codigo, estado) {
    var Mensaje;

    if (estado == 'off') {
        Mensaje = "¿Está seguro de Inhabilitar este registro?";
    } else {
        Mensaje = "¿Está seguro de Habilitar este registro?";
    }
    $('.mensajeconfirm').html(Mensaje);

    $("#confirmar-ok").attr("onclick", "confirmar(" + codigo + ",'" + estado + "')");
    $("#modalconfirmar").modal("show");
}

//funcion para confirmar estado
function confirmar(codigo, estado) {
    $('.desactivarC').fadeIn(500);
    $.ajax({
            url: "Maggi/Entidad/EditarEstadoEntidad",
            type: "POST",
            data: {
                codUsuario: codigo,
                estado: estado
            }
        })
        //fin funcion para confirmar estado

    .done(function(json) {
            $('#tbl_Entidad').DataTable().ajax.reload();
            $('.desactivarC').fadeOut(500);
            if (json.success == true) {
                toastr.success("Acción realizada exitosamente");
                $('#modalconfirmar').modal("hide");
                $('#tbl_entidad').DataTable().ajax.reload();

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
//fin editar estado de las entidades financiera

//funcion para mostrar el modal del manual de gestión de entidades financieras
function infoGrupos() {
    $("#modalInformacion").modal("show");
}
//funcion para mostrar el modal del manual de gestión de entidades financieras