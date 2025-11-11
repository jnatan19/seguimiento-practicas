$(document).ready(function() {
    listarLink();
});


function listarLink() {
    $('#tbl_link').dataTable({
        ajax: "WhatsAap/WhatsAap/listarLink",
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
            { "class": "center", "orderable": true }, //column 3
            { "class": "center", "orderable": true }, //column 4      
            { "class": "center", "orderable": true }, //column 5
               ],
        initComplete: function(oSettings, json) {
            //  $('[data-rel="tooltip"]').tooltip();
        },
        "iDisplayLength": 6
    });
}



/// funcion para cargar el modal de editar el estado de los docentes
  function FeEditEstado(codigo, est){
        var Mensaje;
        if (est == 'off') {
            Mensaje = "¿Está seguro de Deshabilitar este Link?";
        } else {
            Mensaje = "¿Está seguro de Habilitar este Link?";
        }
        $('.mensajeconfirm').html(Mensaje);
        $("#confirmar-ok").attr("onclick", "corfirmar(" + codigo + ",'" + est + "')");
        $("#modalconfirmar-estado-link").modal("show");
  }
///fin funcion para cargar el modal de editar el estado de los docentes

//funcion para confirmar estado
    function corfirmar(codigo, est) {
        $('.desactivarC').fadeIn(500);
        $.ajax({
                url: "WhatsAap/WhatsAap/EditarEstadoLink",
                type: "POST",
                data: {
                    codUsuario: codigo,
                    estado: est
                }
            })
            //fin funcion para confirmar estado
        .done(function(json) {
                $('#tbl_Link').DataTable().ajax.reload();
                $('.desactivarC').fadeOut(500);
                if (json.success == true) {
                    toastr.success("Acción realizada exitosamente", "Señor de Usuarios");
                    $("#modalconfirmar-estado-link").modal("hide")
                    $('#tbl_Link').DataTable().ajax.reload();

                } else {
                    //toastr.success("Acción realizada exitosamente", "Señor de Usuarios");
                    toastr.error("Request failed: " + json.mensaje);
                }
            })
            .fail(function(jqXHR, textStatus) {
                $('.desactivarC').fadeOut(500);
                toastr.error("Request failed: " + jqXHR.responseText);
            });
        $("#modalconfirmar-estado-link").modal("hide");

    }
//fin editar estado de los docentes

//función para cargar el modal de editar docentes
    function ModalEditarLink(id, descricipcion,link,estado) {
        $("#txtEidlink").val(id);
        $("#txtEdescripcion").val(descricipcion);
        $("#txtElink").val(link);
        $("#txtEestado").val(estado);
        $("#editar-link").modal("show")

    }
//fin función para cargar el modal de editar docentes

//función ajax para actualizar la informacion del docente
function ActualizarLink() {
    var txtEidlink       = $("#txtEidlink").val();
    var txtEdescripcion = $("#txtEdescripcion").val();
    var txtElink        = $("#txtElink").val();
    var txtEestado      = $("#txtEestado").val();
   
    if ($.trim(txtEdescripcion) == '') {
        toastr.error("Ingrese la descricipcion.");
        $("#txtEdescripcion").focus();
   
    } else if ($.trim(txtElink) == '') {
        toastr.error("Ingrese el link de WhatsAap.");
        $("#txtElink").focus();

    } else if ($.trim(txtEestado) == '') {
        toastr.error("Seleccione estado");
        $("#txtEestado").focus();

    } else {
        $("·desactivarC").fadeIn(500);

        $.ajax({
            url: "WhatsAap/WhatsAap/ActualizarLink",
            type: "POST",
            data: {
                'txtEidlink': txtEidlink,
                'txtEdescripcion':txtEdescripcion,
                'txtElink': txtElink,
                'txtEestado': txtEestado,
               },
            dataType: "JSON",
            success: function(link) {
                $("·desactivarC").fadeOut(500);
                if (link.success == true) {
                    toastr.success("Información actualizada.");
                    $("#editar-link").modal("hide");
                    $('#tbl_Link').DataTable().ajax.reload();
                } else {
                    toastr.error(link.mensaje);
                }
            }
        });
    }

}
//fin función ajax para actualizar la informacion del docente

//función para cargar el modal de registro de docentes
function ModalRegistrarLink() {
    $('#ModalRegistrar-Link').modal("show");
}
//fin función para cargar el modal de registro de docentes 

//función ajax para registrar docentes
function RegistrarLink(){
    var txtRdescripcion = $("#txtRdescripcion").val();
    var txtRlink        = $("#txtRlink").val();
    var txtRestado      = $("#txtRestado").val();

    if ($.trim(txtRdescripcion) == '') {
        toastr.error("Ingrese descricipción del Link");
        $("#txtRdescripcion").focus();

    }else if ($.trim(txtRlink) == '') {
        toastr.error("Ingrese link WhatsAap.");
        $("#txtRlink").focus();

    } else if ($.trim(txtRestado) == '') {
        toastr.error("Seleccione estado.");
        $("#txtRestado").focus();

    } else {
        $(".desactivarC").fadeIn(500);

        $.ajax({
            url: "WhatsAap/WhatsAap/RegistrarLink",
            type: "POST",
            data: {
                'txtRdescripcion': txtRdescripcion,
                'txtRlink':txtRlink,
                'txtRestado':txtRestado,
                  },
            dataType: "JSON",
            success: function(link) {
                $(".desactivarC").fadeOut(500);
                if (link.success == true) {

                    toastr.success("Información registrada exitosamente.");
                    $("#ModalRegistrar-Link").modal("hide")

                    $("#Registrar-Link")[0].reset();
                    //$('#tbl_docentes').Datatable().ajax.reload();
                    $('#tbl_Link').DataTable().ajax.reload();
                } else {
                    toastr.error(link.mensaje);
                }
            }
        })
    }

}
//fin función ajax para registrar docentes
