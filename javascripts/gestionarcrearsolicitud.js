$(document).ready(function() {
    combobox('txtsolicitud', 'Lucas/Crearsolicitud/CargarSolicitudes', 'Seleccione solicitud...');
    ListarSolicitud();
    $('[data-toggle="tooltip"]').tooltip();

});

function ListarSolicitud() {
    var txtid = $("#txtid").val();
    $("#tbl_solicitud tbody").html('');

    $.ajax({
        url: "Lucas/Crearsolicitud/ListarSolicitud",
        type: "POST",
        data: { 'txtid': $("#txtid").val() },
        dataType: "JSON",
        success: function(json) {
            if (json.success === true) {

                $("#tbl_solicitud tbody").html('<tr><td colspan="4" class="center">Cargado...</td></tr>');
                lista = '';
                var j = 1;
                if (json.lista.length !== 0) {
                    $.each(json.lista, function(key, data) {

                        lista += '<tr>';
                        lista += '<td>' + j + '</td>';
                        lista += '<td>' + data.nombre_estudiante + ' ' + data.apellido_estudiante + '</td>';
                        lista += '<td>' + data.item_nombre + '</td>';
                        lista += '<td>' + data.motivo_solicitud + '</td>';
                        lista += '<td>' + data.fecha_solicitud + '</td>';
                        lista += '<td>' + data.estado_solicitud + '</td>';
                        lista += '</tr>';
                        j++;
                    });

                } else {
                    lista = '<tr><td colspan="4" class="center">Sin resultados</td></tr>';
                    $("#tbl_solicitud tbody").html('');

                }
                $("#tbl_solicitud tbody").html(lista);

            } else {
                $("#tbl_solicitud tbody").html('<tr><td colspan="5" style="text-align:center">¡No se encontró información!</td></tr>');
            }
        },
    });
} // función para cargar el modal de registro
function ModalRegistrarSolicitudes() {
    $("#registrar-solicitud").modal("show");
}
//fin función 

// función para el registro de solicitudes
function Registrarsolicitud() {
    var txtid = $("#txtid").val();
    var txtsolicitud = $("#txtsolicitud").val();
    var txtmotivo = $("#txtmotivo").val();

    if ($.trim(txtsolicitud) == '') {
        toastr.error("Debe seleccionar el tipo de solicitud.");
        $("#txtsolicitud").focus();

    } else if ($.trim(txtmotivo) == '') {

        toastr.error("Ingrese el motivo de la solicitud");
        $("#txtmotivo").focus();

    } else {
        $(".desactivarC").fadeIn(500);

        $.ajax({
            url: "Lucas/Crearsolicitud/Registrarsolicitud",
            type: "POST",
            data: {
                'txtid': txtid,
                'txtsolicitud': txtsolicitud,
                'txtmotivo': txtmotivo
            },
            dataType: "JSON",
            success: function(json) {
                $(".desactivarC").fadeOut(500);
                if (json.success == true) {
                    toastr.success(json.mensaje);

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
//fin función