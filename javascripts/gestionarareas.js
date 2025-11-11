$(document).ready(function() {
    ListarAreas();
    $('[data-toggle="tooltip"]').tooltip();

});

// datatable para listar areas academicas
function ListarAreas() {
    $('#tbl_areas').dataTable({
        ajax: "Areas/Areas/ListarAreas",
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
//fin datatable para listar las sedes

//función para cargar el modal de editar
function ModalEditarAreas(id_area, nombre_area, estado_area) {
    $("#id_area").val(id_area);
    $("#nombre_area").val(nombre_area);
    $("#estado_area").val(estado_area);
    $("#editar-areas").modal("show");
}
//función para cargar el modal de editar

//funcion para la actualizacion de sedes
function EditarAreas() {
    var id_area = $("#id_area").val();
    var nombre_area = $("#nombre_area").val();
    var estado_area = $("#estado_area").val();

    if ($.trim(nombre_area) == '') {
        toastr.error("Ingrese nombre area.");
        $("#nombre_area").focus();

    } else if ($.trim(estado_area) == '') {
        toastr.error("Seleccuione estado Area.");
        $("#estado_area").focus();
    } else {
        $(".desactivarC").fadeIn(500);

        $.ajax({
            url: "Areas/Areas/EditarAreas",
            type: "POST",
            data: {
                'id_area': id_area,
                'nombre_area': nombre_area,
                'estado_area': estado_area
            },
            dataType: "JSON",
            success: function(json) {
                $(".desactivarC").fadeOut(500);
                if (json.success == true) {
                    toastr.success("Información actualizada.");

                    $("#editar-areas").modal("hide");

                    $('#tbl_areas').DataTable().ajax.reload();
                    $("#Editar-Areas")[0].reset();
                } else {
                    mensaje("¡Advertencia!", json.mensaje, "warning");
                }

            }
        })
    }
}
//fin funcion para la actualizacion de sedes

// función para cargar el modal de registro de sedes
function ModalRegistrarAreas() {
    $("#registrar-area").modal("show");
}
//fin función para cargar el modal de registro de sedes

// función para el registro de sedes
function RegistrarAreas() {
    var Rnombre_area = $("#Rnombre_area").val();
    var Restado_area = $("#Restado_area").val();

    if ($.trim(Rnombre_area) == '') {
        toastr.error("Ingrese nombre del area.");
        $("#Rnombre_area").focus();

    } else if ($.trim(Restado_area) == '') {

        toastr.error("Seleccione estado");
        $("#Restado_area").focus();

    } else {
        $(".desactivarC").fadeIn(500);

        $.ajax({
            url: "Areas/Areas/RegistrarAreas",
            type: "POST",
            data: {
                'Rnombre_area': Rnombre_area,
                'Restado_area': Restado_area

            },
            dataType: "JSON",
            success: function(json) {
                $(".desactivarC").fadeOut(500);
                if (json.success == true) {
                    toastr.success("Area Registrada.");

                    $("#registrar-area").modal("hide");

                    $('#tbl_areas').DataTable().ajax.reload();
                    $("#Registrar-Areas")[0].reset();

                } else {
                    mensaje("¡Advertencia!", json.mensaje, "error");

                }
            }
        });

    }
}
//fin función para el registro de sedes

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
            url: "Areas/Areas/EditarEstadoAreas",
            type: "POST",
            data: {
                codUsuario: codigo,
                estado: est
            }
        })
        //fin funcion para confirmar estado

    .done(function(json) {
            $('#tbl_areas').DataTable().ajax.reload();
            $('.desactivarC').fadeOut(500);
            if (json.success == true) {
                toastr.success("Información actualizada");
                $('#modalconfirmar').modal("hide");
                $('#tbl_areas').DataTable().ajax.reload();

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