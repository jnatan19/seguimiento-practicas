$(document).ready(function() {
    ListarHorarios();
    $('[data-mask]').inputmask();

    $("#RdiaHorario").change(function() {
        //esto es para incluir en el metodo de guardado
        var separador = "/";
        var RdiaHorario = $("#RdiaHorario").val();
        //ver en consola
        //console.log("Dias: "+RdiaHorario);
    });

    //    combobox('RSelectSedeModulos', 'Willie/Programas/CargarSedesModulos', 'Seleccione una opción.');
});
// datatable para listar los programas
// datatable para listar areas academicas
function ListarHorarios() {
    $('#tbl_horario').dataTable({
        ajax: "Horarios/Horarios/ListarHorarios",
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
            [10, 20, 30, 40, -1],
            [10, 20, 30, 40, "Todos"] // change per page values here
        ],
        "columns": [ //agregar configuraciones a cada una de las columnas de las tablas
            {}, //column 1
            { "class": "center", "orderable": false }, //column 1
            { "class": "center", "orderable": false }, //column 2
            { "class": "center", "orderable": false }, //column 3
            { "class": "center", "orderable": false }, //column 4

        ],
        initComplete: function(oSettings, json) {
            // $('[data-rel="tooltip"]').tooltip(); 
        },
        "iDisplayLength": 10
    });
}
/// funcion para cargar el modal de editar el estado de los programas
function EditarEstadoHorario(codigo, est) {
    var Mensaje;
    if (est == 'off') {
        Mensaje = "¿Está seguro de Deshabilitar este registro?";
    } else {
        Mensaje = "¿Está seguro de Habilitar este registro?";
    }
    $('.mensajeconfirm').html(Mensaje);
    $("#btn-confirm-ok").attr("onclick", "corfirmar(" + codigo + ",'" + est + "')");
    $("#modalconfirmar").modal("show");
}
//funcion para confirmar estado de los salones
function corfirmar(codigo, est) {
    $('.desactivarC').fadeIn(500);
    $.ajax({
            url: "Horarios/Horarios/EditarEstadoHorarios",
            type: "POST",
            data: {
                'codUsuario': codigo,
                'estado': est
            }
        })
        //fin funcion para confirmar estado de los salones
        .done(function(json) {
            $('#tbl_horario').DataTable().ajax.reload();
            $('.desactivarC').fadeOut(500);
            if (json.success == true) {
                toastr.success("Acción realizada exitosamente");
                $('#tbl_horario').DataTable().ajax.reload();
            } else {
                toastr.error("Request failed: " + json.mensaje);
            }
        })
        .fail(function(jqXHR, textStatus) {
            $('.desactivarC').fadeOut(500);
            toastr.error("Request failed: " + jqXHR.responseText);
        });
    $("#modalconfirmar").modal("hide");
}
//fin editar estado de los salones
//fin para confirmar estado de los programas
//función para cargar el modal de editar programas
function ModalEditarHorario(id_horario, nombre_horario, lunes, martes, miercoles, jueves, viernes, sabado, domingo, estado) {
    $("#txtIdHorario").val(id_horario);
    $("#txtnombreHorario").val(nombre_horario);
    if (lunes == 'true') { $("#txtlunes").prop("checked", true); } else { $("#txtlunes").prop("checked", false) }
    if (martes == 'true') { $("#txtmartes").prop("checked", true); } else { $("#txtmartes").prop("checked", false) }
    if (miercoles == 'true') { $("#txtmiercoles").prop("checked", true); } else { $("#txtmiercoles").prop("checked", false) }
    if (jueves == 'true') { $("#txtjueves").prop("checked", true); } else { $("#txtjueves").prop("checked", false) }
    if (viernes == 'true') { $("#txtviernes").prop("checked", true); } else { $("#txtviernes").prop("checked", false) }
    if (sabado == 'true') { $("#txtsabado").prop("checked", true); } else { $("#txtsabado").prop("checked", false) }
    if (domingo == 'true') { $("#txtdomingo").prop("checked", true); } else { $("#txtdomingo").prop("checked", false) }
    $("#txtEstadoHorario").val(estado);
    $("#editar-horarios").modal("show");

}
//fin función para cargar el modal de editar programas
//función ajax para actualizar los programas
function ActualizarHorarios() {
    var txtIdHorario = $("#txtIdHorario").val();
    var txtnombreHorario = $("#txtnombreHorario").val();
    var txtDiaHorario = $("#txtDiaHorario").val();
    var txtEstadoHorario = $("#txtEstadoHorario").val();
    var txtlunes = $('#txtlunes').is(":checked");
    var txtmartes = $('#txtmartes').is(":checked");
    var txtmiercoles = $('#txtmiercoles').is(":checked");
    var txtjueves = $('#txtjueves').is(":checked");
    var txtviernes = $('#txtviernes').is(":checked");
    var txtsabado = $('#txtsabado').is(":checked");
    var txtdomingo = $('#txtdomingo').is(":checked");
    let Rdia = $('input[type=checkbox]:checked');

    if ($.trim(txtnombreHorario) == '') {
        toastr.error("Ingrese nombre horario.");
        $("#txtnombreHorario").focus();

    } else if (Rdia.length == 0) {
        toastr.error("Debe seleccionar un dia.");
        $("#Rlunes").focus();

    } else if ($.trim(txtEstadoHorario) == '') {
        toastr.error("Seleccione estado horario.");
        $("#txtEstadoHorario").focus();

    } else {
        $(".desactivarC").fadeIn(500);
        $.ajax({
            url: "Horarios/Horarios/ActualizarHorarios",
            type: "POST",
            data: {
                'txtIdHorario': txtIdHorario,
                'txtnombreHorario': txtnombreHorario,
                'txtlunes': txtlunes,
                'txtmartes': txtmartes,
                'txtmiercoles': txtmiercoles,
                'txtjueves': txtjueves,
                'txtviernes': txtviernes,
                'txtsabado': txtsabado,
                'txtdomingo': txtdomingo,
                'txtEstadoHorario': txtEstadoHorario,
            },
            dataType: "JSON",
            success: function(json) {
                $(".desactivarC").fadeOut(500);
                if (json.success == true) {
                    toastr.success("Información actualizada");
                    $('#tbl_horario').DataTable().ajax.reload();
                    $("#editar-horarios").modal("hide");
                    $("#Editar-horarios")[0].reset();
                } else {
                    mensaje("¡Advertencia!", json.mensaje, "warning");
                }
            }
        });
    }
}
//fin función ajax para actualizar los programas
//función para cargar el modal de registrar programas
function ModalRegistroHorario() {
    $("#registrar-horarios").modal("show");
    $("#Registrar-Horarios")[0].reset();
}
//fin función para cargar el modal de registrar programas

//función ajax para registrar los programas
function GuardarHorariosJs() {
    var RnombreHorario = $("#RnombreHorario").val();
    var RestadoHorario = $("#RestadoHorario").val();
    var Rlunes = $('#Rlunes').is(":checked");
    var Rmartes = $('#Rmartes').is(":checked");
    var Rmiercoles = $('#Rmiercoles').is(":checked");
    var Rjueves = $('#Rjueves').is(":checked");
    var Rviernes = $('#Rviernes').is(":checked");
    var Rsabado = $('#Rsabado').is(":checked");
    var Rdomingo = $('#Rdomingo').is(":checked");
    let Rdia = $('input[type=checkbox]:checked');

    if ($.trim(RnombreHorario) == '') {
        toastr.error("Ingrese nombre horario.");
        $("#RnombreHorario").focus();

    } else if (Rdia.length == 0) {
        toastr.error("Debe seleccionar un dia.");
        $("#Rlunes").focus();

    } else if ($.trim(RestadoHorario) == '') {
        toastr.error("Seleccione estado horario");
        $("#RestadoHorario").focus();

    } else {

        $(".desactivarC").fadeIn(500);
        $.ajax({
            url: "Horarios/Horarios/GuardarHorarios",
            type: "POST",
            data: {
                'RnombreHorario': RnombreHorario,
                'Rlunes': Rlunes,
                'Rmartes': Rmartes,
                'Rmiercoles': Rmiercoles,
                'Rjueves': Rjueves,
                'Rviernes': Rviernes,
                'Rsabado': Rsabado,
                'Rdomingo': Rdomingo,
                'RestadoHorario': RestadoHorario
            },
            dataType: "JSON",
            success: function(json) {
                $(".desactivarC").fadeOut(500);
                if (json.success == true) {
                    toastr.success("Información exitosamente.");
                    $('#tbl_horario').DataTable().ajax.reload();
                    $("#registrar-horarios").modal("hide");
                    $("#Registrar-Horarios")[0].reset();
                } else {
                    mensaje("¡Advertencia!", json.mensaje, "warning");
                    $(".desactivarC").fadeOut(500);
                }
            }
        });
    }
}