$(document).ready(function() {
  combobox('Eperiodo',  'Marge/Inscripcion/CargarPeriodo', 'Seleccione Horario...');
  ListarInduccion();
    
     $('[data-mask]').inputmask();
    
    // SumarMes();

    //validacion de la fecha final de periodo
     $("#Rfecha").change(function() {
        var fecha              = $('#Rfecha').val();
        var fechasel           = new Date(fecha);
        var anio               = fecha.substring(2,4);
        var mesel = fechasel.getMonth()+1;

   if (mesel<10){
      var mes = '0'+mesel;
   }else{
   var mes = mesel;
   }

   var mesperiodo =anio+'-'+mes; 
   combobox('Rperiodo',  'Oferta/OfertaPrograma/CargarPeriodo?periodos='+mesperiodo, 'Seleccione Periodo...');
 
  });


    //validacion de la fecha final de periodo
$("#Efecha").change(function() {
        var fecha              = $('#Efecha').val();
        var fechasel           = new Date(fecha);
        var anio               = fecha.substring(2,4);
        var mesel = fechasel.getMonth()+1;

   if (mesel<10){
      var mes = '0'+mesel;
   }else{
   var mes = mesel;
   }
   
    var mesperiodo =anio+'-'+mes; 
   combobox('Eperiodo',  'Oferta/OfertaPrograma/CargarPeriodo?periodos='+mesperiodo, 'Seleccione Periodo...');
 
  });


 //validacion si existen programación en el periodo seleccionado

  $("#Rperiodo").change(function() {
        var Rperiodo   = $('#Rperiodo').val();
       
        $.ajax({
            url: "Kiko/Induccion/ValidarPeriodo",
            type: "POST",
            data: {'Rperiodo':Rperiodo},
            dataType: "JSON",
            success: function(json) {
                if (json.success == true) {
                    $("#Rcupo").val('100');

                   } else {
                      mensaje("¡Advertencia!", json.mensaje, "warning");
                      combobox('Rperiodo',  'Oferta/OfertaPrograma/CargarPeriodo?periodos='+'', 'Seleccione Periodo...');
 
                      $("#Rfecha").val('');
                      $("#Rcupo").val('');
                      $("#Rperiodo").focus();
                }
              }
        });
  
  });


 //validacion si existe el codigo desdel el campo codigo

  $("#Rcodigo").blur(function() {
        var Rcodigo   = $('#Rcodigo').val();
       
        $.ajax({
            url: "Kiko/Induccion/ValidarInduccion",
            type: "POST",
            data: {'Rcodigo':Rcodigo},
            dataType: "JSON",
            success: function(json) {
                if (json.success == true) {
                   mensaje("¡Advertencia!", json.mensaje, "warning");
                   $("#Rcodigo").val('');
                   $("#Rcodigo").focus();
                   return false;
                      
                }
              }
        });
  
  });


});



// datatable para listar registros de inducciones
function ListarInduccion() {
    $('#tbl_induccion').dataTable({
        ajax: "Kiko/Induccion/ListarInduccion",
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



    /*    rowCallback:function(row,data){
        if(data[0] <= 2){
          $($(row).find("td")[0]).css("color","#E60026");
          $($(row).find("td")[1]).css("color","#E60026");
          $($(row).find("td")[2]).css("color","#E60026");
          $($(row).find("td")[3]).css("color","#E60026");
          $($(row).find("td")[4]).css("color","#E60026");
          $($(row).find("td")[5]).css("color","#E60026");
          $($(row).find("td")[6]).css("color","#E60026");
          $($(row).find("td")[7]).css("color","#E60026");
          $($(row).find("td")[8]).css("color","#E60026");
     
       }
       },*/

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
            { "class": "center", "orderable": false }, //column 1
            { "class": "center", "orderable": false }, //column 2
            { "class": "center", "orderable": false }, //column 3
            { "class": "center", "orderable": false }, //column 4
            { "class": "center", "orderable": false }, //column 5
            { "class": "center", "orderable": false }, //column 6
            { "class": "center", "orderable": false }, //column 7
            { "class": "center", "orderable": false }, //column 8
            { "class": "center", "orderable": false }, //column 9
      
        ],
        initComplete: function(oSettings, json) {
            //  $('[data-rel="tooltip"]').tooltip();
        },
        "iDisplayLength": 6
    });
}
//fin datatable para listar de induccion


// función ajax para registrar info de inducciones
function RegistrarInduccion() {
    var Rcodigo    = $("#Rcodigo").val();
    var Rperiodo   = $("#Rperiodo").val();
    var Rfecha     = $("#Rfecha").val();
    var Rhora      = $("#Rhora").val();
    var Rcupo      = $("#Rcupo").val();
    var Rlink      = $("#Rlink").val();
    var Restado    = $("#Restado").val();
    
    if ($.trim(Rcodigo) == '') {
        toastr.error("Ingrese código de la inducción.");
        $("#Rcodigo").focus();
    
    } else if ($.trim(Rfecha) == '') {
        toastr.error("Seleccione fecha.");
        $("#Rfechahora").focus();

    } else if ($.trim(Rperiodo) == '') {
        toastr.error("Seleccione periodo.");
        $("#Rperiodo").focus();

      } else if ($.trim(Rhora) == '') {
        toastr.error("Ingrese hora.");
        $("#Rhora").focus();

  
    } else if ($.trim(Rcupo) == '') {
        toastr.error("Ingrese cupo");
        $("#Rcupo").focus();

  

    } else if ($.trim(Rlink) == '') {
        toastr.error("Ingrese Link");
        $("#Rlink").focus();
    
     } else if ($.trim(Restado) == '') {
        toastr.error("Seleccione estado");
        $("#Restado").focus();

    } else {
        $(".desactivarC").fadeIn(500);
        $.ajax({
            url: "Kiko/Induccion/RegistrarInduccion",
            type: "POST",
            data: {
                'Rcodigo'       :Rcodigo,
                'Rperiodo'      :Rperiodo,
                'Rfecha'        :Rfecha,
                'Rhora'         :Rhora,                
                'Rcupo'         :Rcupo,
                'Rlink'         :Rlink,
                'Restado'       :Restado
            },
            dataType: "JSON",
            success: function(json) {
                if (json.success == true) {
                    toastr.success("Inducción registrada exitosamente.");
                    $("#registrar-induccion").modal("hide");
                    $("#Registrar-Induccion")[0].reset();
                    $('#tbl_induccion').DataTable().ajax.reload();
                    $('.desactivarC').fadeOut(500);
          
                } else {
                  mensaje("¡Advertencia!", json.mensaje, "warning");
                   $(".desactivarC").fadeOut(500);
                   $("#Registrar-Induccion")[0].reset();
                }
              }
        });
      
    }
}
//fin función

/// funcion para editar el estado de las inducciones
function ModalEditEstadoInduccion(codigo, est) {
    
    var Mensaje;
    if (est == 'off') {
        Mensaje = "¿Está seguro de Deshabilitar esta inducción?";
    } else {
        Mensaje = "¿Está seguro de Habilitar esta inducción?";
    }
    $('.mensajeconfirm').html(Mensaje);
    $("#confirmar-ok").attr("onclick", "corfirmar(" + codigo + ",'" + est + "')");
    $('#modalconfirmar').modal("show");
}
//funcion para confirmar estado
function corfirmar(codigo, est) {
    $('.desactivarC').fadeIn(500);
    $.ajax({
            url: "Kiko/Induccion/EditarEstadoInduccion",
            type: "POST",
            data: {
                codUsuario: codigo,
                estado: est
            }
        })
        //fin funcion para confirmar estado
        .done(function(json) {
            $('#tbl_induccion').DataTable().ajax.reload();
            $('.desactivarC').fadeOut(500);
            if (json.success == true) {
                toastr.success("Acción realizada exitosamente");
                $('#tbl_induccion').DataTable().ajax.reload();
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
//fin 

//función para cargar el modal 
function ModalEditarInduccion(idinduccion, codigo, periodo, fecha, hora, cupo, matricula, link) {
    $("#EidInduccion").val(idinduccion);
    $("#Ecodigo").val(codigo);
    $("#Eperiodo").val(periodo);
    $("#Efecha").val(fecha);
    $("#Ehora").val(hora);
    $("#Ecupo").val(cupo);
    $("#Ematricula").val(matricula);
    $("#Elink").val(link);
    $("#editar-induccion").modal("show");
}
//fin función p

// función ajax para actualizar induccion
function ActualizarInduccion() {
   var EidInduccion     = $("#EidInduccion").val();
   var Ecodigo          = $("#Ecodigo").val();
   var Eperiodo         = $("#Eperiodo").val();
   var Efecha           = $("#Efecha").val();
   var Ehora            = $("#Ehora").val();
  // var Ecupo            = $("#Ecupo").val();
  // var Ematricula       = $("#Ematricula").val();
   var Elink            = $("#Elink").val();
  
   if ($.trim(Efecha) == '') {
        toastr.error("Fecha es un campo obligatorio.");
        $("#Efecha").focus();

    } else if ($.trim(Eperiodo) == '') {
        toastr.error("Périodoe s un campo obligatorio.");
        $("#Eperiodo").focus();

    } else if ($.trim(Ehora) == '') {
        toastr.error("Hora es un campo obligatorio.");
        $("#Ehora").focus();

    } else if ($.trim(Elink) == '') {
        toastr.error("Link es un campo obligatorio.");
        $("#Elink").focus();

    } else {
        $(".desactivarC").fadeIn(500);
   
        $.ajax({
            url: "Kiko/Induccion/EditarInduccion",
            type: "POST",
            data: {
                'EidInduccion'  : EidInduccion,
                'Eperiodo'      : Eperiodo,
                'Efecha'        : Efecha,
                'Ehora'         : Ehora,
                'Elink'         : Elink,
            },
            dataType: "JSON",
            success: function(json) {
                $(".desactivarC").fadeOut();
                if (json.success == true) {
                    toastr.success("Información actualizada.");
                   
                    $("#editar-induccion").modal("hide");
                    $("#Editar-Induccion")[0].reset();
                    $('#tbl_induccion').DataTable().ajax.reload();
                    $('.desactivarC').fadeOut(500);
                } else {
                    toastr.error(json.mensaje);
                }
            }
        });
    }
}
//fin función ajax para actualizar info de induccion

//función para cargar el modal de induccion
function ModalRegistrarInduccion() {
    $("#registrar-induccion").modal("show");
}
// fin función 
