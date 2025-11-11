$(document).ready(function() {
    ListarProceso();
 
});

// datatable para listar areas academicas
function ListarProceso() {
    $('#tbl_proceso').dataTable({
        ajax: "Chavito/Proceso/ListarProceso",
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
function ModalEditarProceso(id_proceso, nombre_proceso, estado_proceso) {
    $("#id_proceso").val(id_proceso);
    $("#nombre_proceso").val(nombre_proceso);
    $("#estado_proceso").val(estado_proceso);
    $("#editar-proceso").modal("show");
}
//función para cargar el modal de editar

//funcion para la actualizacion de sedes
function EditarProceso() {
    var id_proceso         = $("#id_proceso").val();
    var nombre_proceso     = $("#nombre_proceso").val();
    var estado_proceso     = $("#estado_proceso").val();
 
    if ($.trim(nombre_proceso) == '') {
         toastr.error("Ingrese nombre proceso.");
        $("#nombre_proceso").focus();
    } else if ($.trim(estado_proceso) == '') {
        toastr.error("Seleccione estado proceso.");
        $("#estado_proceso").focus();

    } else {
        $(".desactivarC").fadeIn(500);
        $.ajax({
            url: "Chavito/Proceso/EditarProceso",
            type: "POST",
            data: {
                'id_proceso': id_proceso,
                'nombre_proceso': nombre_proceso,
                'estado_proceso': estado_proceso
            },
            dataType: "JSON",
            success: function(json) {
                $(".desactivarC").fadeOut(500);
                if (json.success == true) {
                    toastr.success("Información actualizada.");

                    $("#editar-proceso").modal("hide");

                    $('#tbl_proceso').DataTable().ajax.reload();
                    $("#Editar-Proceso")[0].reset();
                } else {
                    mensaje("¡Advertencia!", json.mensaje, "warning");
                }

            }
        })
    }
}
//fin funcion para la actualizacion de sedes

// función para cargar el modal de registro de sedes
function ModalRegistrarProceso() {
    $("#registrar-proceso").modal("show");
}
//fin función para cargar el modal de registro de sedes

// función para el registro de sedes
function RegistrarProceso() {
    var Rnombre_proceso            = $("#Rnombre_proceso").val();
    var Restado_proceso             = $("#Restado_proceso").val();
   
    if ($.trim(Rnombre_proceso) == '') {
        toastr.error("Ingrese nombre del proceso.");
        $("#Rnombre_proceso").focus();

    } else if ($.trim(Restado_proceso) == '') {

        toastr.error("Seleccione estado");
        $("#Restado_proceso").focus();

    
    }else{
        $(".desactivarC").fadeIn(500);

        $.ajax({
            url: "Chavito/Proceso/RegistrarProceso",
            type: "POST",
            data: {
                'Rnombre_proceso':Rnombre_proceso,
                'Restado_proceso':Restado_proceso
            },
            dataType: "JSON",
            success: function(json) {
                $(".desactivarC").fadeOut(500);
                if (json.success == true) {
                    toastr.success("Proceso registrado.");

                    $("#registrar-proceso").modal("hide");

                    $('#tbl_proceso').DataTable().ajax.reload();
                    $("#Registrar-Proceso")[0].reset();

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
            url: "Chavito/Proceso/EditarEstadoProceso",
            type: "POST",
            data: {
                codUsuario: codigo,
                estado: est
            }
        })
        //fin funcion para confirmar estado

    .done(function(json) {
            $('#tbl_proceso').DataTable().ajax.reload();
            $('.desactivarC').fadeOut(500);
            if (json.success == true) {
                toastr.success("Información actualizada");
                $('#modalconfirmar').modal("hide");
                $('#tbl_proceso').DataTable().ajax.reload();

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

