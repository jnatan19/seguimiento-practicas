$(document).ready(function() {
   combobox('Rproceso',    'Chapatin/Lider/CargarProceso','Seleccione opcion');
   combobox('Rusuario',    'Chapatin/Lider/CargarUsuario','Seleccione opcion');
   combobox('Eproceso',    'Chapatin/Lider/CargarProceso','Seleccione opcion');
   
   ListarLider();
});

// datatable para listar areas academicas
function ListarLider() {
    $('#tbl_lider').dataTable({
        ajax: "Chapatin/Lider/ListarLider",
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
            { "class": "center", "orderable": true }, //column 1
            { "class": "center", "orderable": true }, //column 2
            { "class": "center", "orderable": true }, //column 3
            { "class": "center", "orderable": true }, //column 4
        ],
        initComplete: function(oSettings, json) {
            // $('[data-rel="tooltip"]').tooltip(); 
        },
        "iDisplayLength": 5
    });
}

//función para cargar el modal de editar
function ModalEditarLider(id_lider, id_proceso, estado_lider) {
    $("#Eidlider").val(id_lider);
    $("#Eproceso").val(id_proceso);
    $("#Eestado").val(estado_lider);
    $("#editar-lider").modal("show");
}

//funcion para la actualizacion de lideres de proceso
function EditarLider() {
    var Eidlider        = $("#Eidlider").val();
    var Eproceso       = $("#Eproceso").val();
  
    if ($.trim(Eproceso) == '') {
         toastr.error("Seleccione proceso.");
        $("#Eproceso").focus();
 
     } else {
        $(".desactivarC").fadeIn(500);
        $.ajax({
            url: "Chapatin/Lider/EditarLider",
            type: "POST",
            data: {
                'Eidlider'      : Eidlider,
                'Eproceso'      : Eproceso
            },
            dataType: "JSON",
            success: function(json) {
                $(".desactivarC").fadeOut(500);
                if (json.success == true) {
                    toastr.success("Información actualizada.");

                    $("#editar-lider").modal("hide");
                    $('#tbl_lider').DataTable().ajax.reload();
                    $("#Editar-Lider")[0].reset();
                } 

            }
        })
    }
}
//fin funcion para la actualizacion de lideres

// función para cargar el modal de registro de lideres
function ModalRegistrarLider() {
    $("#Registrar-Lider")[0].reset();
    $("#registrar-lider").modal("show");
}

// función para el registro de sedes
function RegistrarLider() {
    var Rusuario                   = $("#Rusuario").val();
    var Rproceso                   = $("#Rproceso").val();
    var Restado                    = $("#Restado").val();
 

    if ($.trim(Rusuario) == '') {
        toastr.error("Seleccione usuario.");
        $("#Rusuario").focus();

   }else if ($.trim(Rproceso) == '') {
        toastr.error("Seleccione el proceso.");
        $("#Rproceso").focus();
  
   } else if ($.trim(Restado) == '') {
        toastr.error("Seleccione estado");
        $("#Restado").focus();

    
    }else{
        $(".desactivarC").fadeIn(500);

        $.ajax({
            url: "Chapatin/Lider/RegistrarLider",
            type: "POST",
            data: {
                'Rusuario':Rusuario,
                'Rproceso':Rproceso,
                'Restado':Restado
            },
            dataType: "JSON",
            success: function(json) {
                $(".desactivarC").fadeOut(500);
                if (json.success == true) {
                    toastr.success("Líder registrado.");

                    $("#registrar-lider").modal("hide");
                    $('#tbl_lider').DataTable().ajax.reload();
                    $("#Registrar-Lider")[0].reset();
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
        Mensaje = "¿Está seguro de Deshabilitar el líder de proceso?";
    } else {
        Mensaje = "¿Está seguro de Habilitar el líder de proceso?";
    }
    $('.mensajeconfirm').html(Mensaje);

    $("#confirmar-ok").attr("onclick", "confirmar(" + codigo + ",'" + est + "')");
    $("#modalconfirmar").modal("show");
}

//funcion para confirmar estado
function confirmar(codigo, est) {
    $('.desactivarC').fadeIn(500);
    $.ajax({
            url: "Chapatin/Lider/EditarEstadoLider",
            type: "POST",
            data: {
                codUsuario: codigo,
                estado: est
            }
        })
        //fin funcion para confirmar estado

    .done(function(json) {
            $('#tbl_lider').DataTable().ajax.reload();
            $('.desactivarC').fadeOut(500);
            if (json.success == true) {
                toastr.success("Información actualizada");
                $('#modalconfirmar').modal("hide");
                $('#tbl_lider').DataTable().ajax.reload();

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

