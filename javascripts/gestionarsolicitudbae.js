$(document).ready(function() {

    ListarSolicitud();
    $('[data-toggle="tooltip"]').tooltip();

});

// datatable para listar las solicitudes
function ListarSolicitud() {
    var SesionEstudiante = $("#SesionEstudianteSolicitud").val();

    $('#tbl_solicitud').dataTable({
        ajax: "Roco/Solicitudbae/ListarSolicitud?SesionEstudianteSolicitud=" + SesionEstudiante,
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


//función para cargar modal editar solicituds
function ModalEditarSolicitud(id, tipo, motivo) {
    $("#txtid_solicitud").val(id);
    $("#txttipo_solicitud").val(tipo);
    $("#txtmotivo_solicitud").val(motivo);
    $("#editar-solicitud").modal("show");
}


//funcion para la actualizacion la solicitud
function EditarSolicitud() {
    var txtid_solicitud = $("#txtid_solicitud").val();
    var txttipo_solicitud = $("#txttipo_solicitud").val();
    var txtmotivo_solicitud = $("#txtmotivo_solicitud").val();

    if ($.trim(txttipo_solicitud) == '') {
        toastr.error("Seleccioen tipo");
        $("#txttipo_solicitud").focus();

    } else if ($.trim(txtmotivo_solicitud) == '') {
        toastr.error("Ingrese motivo.");
        $("#txtmotivo_solicitud").focus();
    } else {
        $(".desactivarC").fadeIn(500);

        $.ajax({
            url: "Roco/Solicitudbae/EditarSolicitud",
            type: "POST",
            data: {
                'txtid_solicitud': txtid_solicitud,
                'txttipo_solicitud': txttipo_solicitud,
                'txtmotivo_solicitud': txtmotivo_solicitud
            },
            dataType: "JSON",
            success: function(json) {
                $(".desactivarC").fadeOut(500);
                if (json.success == true) {
                    toastr.success(json.mensaje);

                    $("#editar-solicitud").modal("hide");
                    $('#tbl_solicitud').DataTable().ajax.reload();
                    $("#Editar-Solicitud")[0].reset();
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


// función para el registro de sedes
function GuardarSolicitud() {
    var tipo_solicitud = $("#tipo_solicitud").val();
    var motivo_solicitud = $("#motivo_solicitud").val();
    var SesionEstudianteSolicitud = $("#SesionEstudianteSolicitud").val();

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

            },
            dataType: "JSON",
            success: function(json) {
                $(".desactivarC").fadeOut(500);
                if (json.success == true) {
                    mensaje("Informacion!", json.mensaje, "success");
                    $("#registrar-solicitud").modal("hide");
                    $('#tbl_solicitud').DataTable().ajax.reload();
                    $("#Registrar-Solicitud")[0].reset();

                } else {
                    mensaje("¡Advertencia!", json.mensaje, "error");

                }
            }
        });

    }
}