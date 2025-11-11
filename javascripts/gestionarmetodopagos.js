$(document).ready(function() {
    ListarInfoMetodoPagos();

//    combobox('RSelectSedeModulos', 'Willie/Programas/CargarSedesModulos', 'Seleccione una opción.');
});
// datatable para listar los programas
function ListarInfoMetodoPagos() {
    $('#tbl_metodo_pagos').dataTable({
        ajax: "Metodos/Metodos/ListarInfoMetodoPagos",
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
        "aLengthMenu": [
            [5, 10, 15, 20, -1],
            [5, 10, 15, 20, "Todos"] // change per page values here
        ],
        
          responsive:true,
                dom: 'lBfrtip',
                buttons:  [
                {
                        extend:'excelHtml5',
                        text:   '<i class="fa fa-file-excel-o"></i>',
                        titleAttr: 'Exportar Excel',
                        className: 'btn btn-success',      
                },
                {
                        extend:'csvHtml5',
                        text:   '<i class="fa fa-file-o"></i>',
                        titleAttr: 'Exportar csv',
                        className: 'btn btn-info',      
                }
               ],

        "columns": [ //agregar configuraciones a cada una de las columnas de las tablas
            {}, //column 1
            { "class": "center", "orderable": false }, //column 2
            { "class": "center", "orderable": false }, //column 9
            { "class": "center", "orderable": false }, //column 9
           ],
        initComplete: function(oSettings, json) {
            // $('[data-rel="tooltip"]').tooltip(); 
        },
        "iDisplayLength": 5
    });
}


/// funcion para cargar el modal de editar el estado de los programas
function EditarEstadoMetodos(codigo, est) {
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
            url: "Metodos/Metodos/EditarEstadoMetodo",
            type: "POST",
            data: {
                'codUsuario': codigo,
                'estado': est
            }
        })
        //fin funcion para confirmar estado de los salones
        .done(function(json) {
            $('#tbl_metodo_pagos').DataTable().ajax.reload();
            $('.desactivarC').fadeOut(500);
            if (json.success == true) {
                toastr.success("Acción realizada exitosamente", "Señor de Usuarios");
                $('#tbl_metodo_pagos').DataTable().ajax.reload();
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
function ModalEditarMetodos(id_metodo, nombre_metodo) {
    $("#txtIdMetodo").val(id_metodo);
    $("#txtnombreMetodo").val(nombre_metodo);
    $("#editar-metodos").modal("show");
}
//fin función para cargar el modal de editar programas
//función ajax para actualizar los programas
function ActualizarInfoMetodos() {
    var txtIdMetodo         = $("#txtIdMetodo").val();
    var txtnombreMetodo     = $("#txtnombreMetodo").val();
      var num = /^[0-9.]*$/;
    if ($.trim(txtnombreMetodo) == '') {
        toastr.error("Nombre metodo de pago.");
        $("#txtnombreMetodo").focus();
 
    } else {
        $(".desactivarC").fadeIn(500);
        $.ajax({
            url: "Metodos/Metodos/ActualizarInfoMetodos",
            type: "POST",
            data: {
                'txtIdMetodo': txtIdMetodo,
                'txtnombreMetodo': txtnombreMetodo,
             },
            dataType: "JSON",
            success: function(json) {
                $(".desactivarC").fadeOut(500);
                if (json.success == true) {
                    toastr.success("Información actualizada correctamente");
                    $("#editar-metodos").modal("hide");
                    $("#Editar-Metodos")[0].reset();
                    $('#tbl_metodo_pagos').DataTable().ajax.reload();
                } else {
                    toastr.error(json.mensaje);
                }
            }
        });
    }
}
//fin función ajax para actualizar los programas
//función para cargar el modal de registrar programas
function ModalRegistroMetodos() {
    $("#registrar-metodo").modal("show");
}
//fin función para cargar el modal de registrar programas
//función ajax para registrar los programas
function RegistrarInfoMetodos() {
    var RnombreMetodo        = $("#RnombreMetodo").val();
    var RestadoMetodo        = $("#RestadoMetodo").val();
    var num = /^[0-9.]*$/;
  
   if ($.trim(RnombreMetodo) == '') {
        toastr.error("Ingrese nombre metodo.");
        $("#RnombreMetodo").focus();
     } else if ($.trim(RestadoMetodo) == '') {
        toastr.error("Seleccione el estado");
        $("#RestadoMetodo").focus();
    } else {
        $(".desactivarC").fadeIn(500);
        $.ajax({
            url: "Metodos/Metodos/RegistrarInfoMetodos",
            type: "POST",
            data: {
                'RnombreMetodo': RnombreMetodo,
                'RestadoMetodo': RestadoMetodo,
            },
            dataType: "JSON",
            success: function(json) {
              $(".desactivarC").fadeOut(500);
                if (json.success == true) {
                    toastr.success("Información registrada exitosamente.");
                    $("#registrar-metodo").modal("hide");
                    $("#Registrar-Metodos")[0].reset();
                    $('#tbl_metodo_pagos').DataTable().ajax.reload();
                } else {
                    toastr.error(json.mensaje);
                }
            }
        });
    }
}
