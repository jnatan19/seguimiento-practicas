$(document).ready(function() {
    ListarTarifas();
    //cargarnado las sedes 
     combobox('Rsede',     'Marge/Inscripcion/CargarSedes', 'Seleccione una sede...');
     combobox('Esede',     'Marge/Inscripcion/CargarSedes', 'Seleccione una sede...');
     $('[data-mask]').inputmask();
    //cargando los programas por las sedes
    $("#Rsede").change(function() {
        var sede = $("#Rsede").val();
        combobox('Rprograma', 'Marge/Inscripcion/CargarProgramas?sedes=' + sede, 'Seleccione un programa...');
      });

  // cargar los convenios por los programas y sedes academicas
      $("#Rprograma").change(function() {
        var sede     = $("#Rsede").val();
        var programa = $("#Rprograma").val();
        combobox('Rconvenio', 'Marge/Inscripcion/CargarConvenios?sedesConvenio='+ sede +'&programasConvenio=' + programa,  'Seleccione...');
      });
  

///cargas de listas para edicion de informacion 

     $("#Esede").change(function() {
        var sede = $("#Esede").val();
        combobox('Eprograma', 'Marge/Inscripcion/CargarProgramas?sedes=' + sede, 'Seleccione un programa...');
      });

      $("#Eprograma").change(function() {
        var sede     = $("#Esede").val();
        var programa = $("#Eprograma").val();
        combobox('Econvenio', 'Marge/Inscripcion/CargarConvenios?sedesConvenio='+ sede +'&programasConvenio=' + programa,  'Seleccione...');
      });

//cargar todos los programas
  //  combobox('Eprograma', 'Marge/Inscripcion/CargarTodosProgramas',  'Seleccione...');
    


});


// datatable para listar todas las tarifas
function ListarTarifas() {
    $('#tbl_tarifas').dataTable({
        ajax: "Brutus/Tarifas/ListarTarifas",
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
       

        "columns": [ //agregar configuraciones a cada una de las columnas de las tablas
            {}, //column 1
            { "class": "center", "orderable": true }, //column 2
            { "class": "center", "orderable": true }, //column 3
            { "class": "center", "orderable": true }, //column 4
            { "class": "center", "orderable": true }, //column 5
            { "class": "center", "orderable": true }, //column 6
            { "class": "center", "orderable": true }, //column 7  
            { "class": "center", "orderable": true }, //column 8
            { "class": "center", "orderable": true }, //column 9
            { "class": "center", "orderable": true }, //column 10

         ],
        initComplete: function(oSettings, json) {
            // $('[data-rel="tooltip"]').tooltip(); 
        },
        "iDisplayLength": 5
    });
}


/// funcion para cargar el modal de editar el estado de las tarifas
function EditarEstadoTarifas(codigo, est) {
    var Mensaje;
    if (est == 'off') {
        Mensaje = "¿Está seguro de Deshabilitar esta tárifa?";
    } else {
        Mensaje = "¿Está seguro de Habilitar este tárifa?";
    }
    $('.mensajeconfirm').html(Mensaje);
    $("#btn-confirm-ok").attr("onclick", "corfirmar(" + codigo + ",'" + est + "')");
    $("#modalconfirmar").modal("show");
}


//funcion para confirmar estados de las tarifas
function corfirmar(codigo, est) {
    $('.desactivarC').fadeIn(500);
    $.ajax({
            url: "Brutus/Tarifas/EditarEstadoTarifas",
            type: "POST",
            data: {
                'codUsuario': codigo,
                'estado': est
            }
        })

     //fin funcion para confirmar estado de las tarifas
        .done(function(json) {
            $('#tbl_tarifas').DataTable().ajax.reload();
            $('.desactivarC').fadeOut(500);
            if (json.success == true) {
                toastr.success("Acción realizada exitosamente");
                $('#tbl_tarifas').DataTable().ajax.reload();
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
//fin editar 

//función para cargar el modal de editar tarifas
function ModalEditarTarifas(id_tarifa, sede, programa, convenio,  provision, liquidacion,estado) {
            $("#Editar-Tarifas")[0].reset();
            combobox('Eprograma', 'Marge/Inscripcion/CargarProgramas?sedes=' + sede, 'Seleccione un programa...');
            $("#Eprograma").val(programa);
            $("#idtarifa").val(id_tarifa);
            $("#Esede").val(sede);
            $("#Econvenio").val(convenio);
            $("#Eprovision").val(provision);
            $("#Eliquidacion").val(liquidacion);
            $("#Eestado").val(estado);
            $("#editar-tarifas").modal("show");
}
//fin función 


//función ajax para actualizar las tarifas
function ActualizarTarifas() {
    var idtarifa        = $("#idtarifa").val();
    var Esede           = $("#Esede").val();
    var Eprograma       = $("#Eprograma").val();
    var Econvenio       = $("#Econvenio").val();
    var Eliquidacion    = $("#Eliquidacion").val();
    var Eprovision      = $("#Eprovision").val();
    var Eestado         = $("#Eestado").val();
      if ($.trim(Esede) == '') {
        toastr.error("Seleccione sede");
        $("#Esede").focus();
   
     } else if ($.trim(Eprograma) == '') {
        toastr.error("Seleccione programa.");
        $("#Eprograma").focus();
     
     } else if ($.trim(Econvenio) == '') {
        toastr.error("Seleccione convenio.");
        $("#Econvenio").focus();

     } else if ($.trim(Eprovision) == '') {
        toastr.error("ingrese % de provisión.");
        $("#Eprovision").focus();
    
    } else if ($.trim(Eliquidacion) == '') {
        toastr.error("Ingrese % de liquidación.");
        $("#Eliquidacion").focus();

    } else if ($.trim(Eestado) == '') {
        toastr.error("Seleccione el estado");
        $("#Eestado").focus();

    } else {
        $(".desactivarC").fadeIn(500);
        $.ajax({
            url: "Brutus/Tarifas/ActualizarTarifas",
            type: "POST",
            data: {
                    'idtarifa'          :idtarifa,
                    'Esede'             :Esede,
                    'Eprograma'         :Eprograma,
                    'Econvenio'         :Econvenio, 
                    'Eliquidacion'      :Eliquidacion,
                    'Eprovision'        :Eprovision,
                    'Eestado'           :Eestado,
               },
            dataType: "JSON",
            success: function(json) {
                $(".desactivarC").fadeOut(500);
                if (json.success == true) {
                    toastr.success("Información actualizada");
                    $("#editar-tarifas").modal("hide");
                    $("#Editar-Tarifas")[0].reset();
                    $('#tbl_tarifas').DataTable().ajax.reload();
                } else {
                  mensaje("¡Advertencia!", json.mensaje, "error");
                }
            }
        });
    }
}
//fin función 

//función para cargar el modal de registrar tarifas
function ModalRegistrarTarifas() {
    $("#registrar-tarifas").modal("show");
}
//fin función 

//función ajax para registrar las tarifas
function RegistrarTarifas() {
    var Rsede         = $("#Rsede").val();
    var Rprograma     = $("#Rprograma").val();
    var Rconvenio     = $("#Rconvenio").val();
    var Rprovision    = $("#Rprovision").val();
    var Rliquidacion  = $("#Rliquidacion").val();
    var Restado       = $("#Restado").val();

  if ($.trim(Rsede) == '') {
        toastr.error("Seleccione sede.");
        $("#Rsede").focus();
   
   } else if ($.trim(Rprograma) == '') {
        toastr.error("Seleccione programa.");
        $("#Rprograma").focus();

    } else if ($.trim(Rprovision) == '') {
        toastr.error("Ingrese % provisión.");
        $("#Rprovision").focus();

   } else if ($.trim(Rliquidacion) == '') {
        toastr.error("Ingrese % liquidacion.");
        $("#Rliquidacion").focus();

    } else if ($.trim(Restado) == '') {
        toastr.error("Seleccione el estado");
        $("#Restado").focus();
    } else {
        $(".desactivarC").fadeIn(500);
        $.ajax({
            url: "Brutus/tarifas/RegistrarTarifas",
            type: "POST",
            data: {
                'Rsede'         : Rsede,
                'Rprograma'     : Rprograma,
                'Rconvenio'     : Rconvenio,
                'Rprovision'    : Rprovision,
                'Rliquidacion'  : Rliquidacion,
                'Restado'       : Restado,
               },
            dataType: "JSON",
            success: function(json) {
                $(".desactivarC").fadeOut(500);
                if (json.success == true) {
                    toastr.success("Información registrada exitosamente.");
                    $("#registrar-tarifas").modal("hide");
                    $("#Registrar-Tarifas")[0].reset();
                    $('#tbl_tarifas').DataTable().ajax.reload();
                } else {
                   mensaje("¡Advertencia!",json.mensaje, "error");
                }
            }
        });
    }
}
