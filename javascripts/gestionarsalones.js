$(document).ready(function(){
    combobox('Rsede','Milhouse/Salones/CargarSedes', 'Seleccione una sede...');
    combobox('txtEsede','Milhouse/Salones/CargarSedes', 'Seleccione una sede...');
    combobox('TipoArea','Milhouse/Salones/CargarTipos', 'Seleccione un tipo...');
    combobox('TipoAreaEdit','Milhouse/Salones/CargarTipos', 'Seleccione un tipo...');
    $("#txtIdSalon").attr('disabled',true);
    ListarSalones();
  });
  
  // datatable para listar los salones
    function ListarSalones(){
      $('#tbl_salones').dataTable({
          ajax : "Milhouse/Salones/ListarSalones",
          "aoColumnDefs" : [{
              "aTargets" : [0]
          }],
          "oLanguage" : {
              "sLengthMenu" : "Mostrar _MENU_ registros",
              "sZeroRecords":    "No se encontraron resultados",
              "sEmptyTable":     "No hay Datos registrados en el sistema",
              "sInfo":           "Mostrando registros del _START_ al _END_ de un total de _END_ registros",
              "sInfoEmpty":      "Mostrando registros del 0 al 0 de un total de 0 registros",
              "sInfoFiltered":   "(filtrado de un total de _MAX_ registros)",
              "sLoadingRecords": "Cargando Datos...",
              "sSearch" : "Buscar",
              "oPaginate": {
                  "sFirst":    "Primero",
                  "sLast":     "Último",
                  "sNext":     "Siguiente",
                  "sPrevious": "Anterior"
              },
          },
     
          "searching": true,
          "aaSorting" : [[0, 'asc']],
          "aLengthMenu" : [
              [5,10, 15, 20, -1], 
              [5,10, 15, 20, "Todos"] // change per page values here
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
                
        "searching": true,
        "aaSorting": [
            [0, 'asc']
        ],

          "columns": [ //agregar configuraciones a cada una de las columnas de las tablas
              {},//column 1
              { "class": "center", "orderable": false },//column 2
              { "class": "center", "orderable": false },//column 9
              { "class": "center", "orderable": false },//column 9
              { "class": "center", "orderable": false },//column 9
              { "class": "center", "orderable": false },//column 9
              { "class": "center", "orderable": false },//column 9
          ],
          initComplete: function(oSettings, json) {
              // $('[data-rel="tooltip"]').tooltip(); 
          },
          "iDisplayLength" : 5
      });
    }
  //fin datatable para listar los salones

  
 function hola(){
    $("#txtIdSalon").attr('disabled',true);
  };
  
  /// funcion para editar el estado de las sedes
  function ActualizarEstadoSalones(codigo,est){
      var Mensaje;
  
      if(est == 'off'){
          Mensaje = "¿Está seguro de Deshabilitar este salon?";
      }else{
          Mensaje = "¿Está seguro de Habilitar este salon sede?";   
      }
      $('.mensajeconfirm').html(Mensaje);
  
      $("#confirmar-ok").attr("onclick", "corfirmar("+codigo+",'"+est+"')");
      $("#modalconfirmar").modal("show");
  }
  
  
    //funcion para confirmar estado de los salones
          function corfirmar(codigo,est){
                $('.desactivarC').fadeIn(500);
                $.ajax({
                    url: "Milhouse/Salones/EditarEstadoSalones",
                    type: "POST",
                    data: {
                    'codUsuario' : codigo, 
                    'estado' : est
                    }
                })
    //fin funcion para confirmar estado de los salones
      
          .done(function(json) {
              $('#tbl_salones').DataTable().ajax.reload();
                  $('.desactivarC').fadeOut(500);
              if(json.success == true){
                  toastr.success("Acción realizada exitosamente", "Señor de Usuarios");
                  $('#tbl_salones').DataTable().ajax.reload();
                  
              }else{
                  toastr.error( "Request failed: " + json.mensaje); 
              }
          })
          .fail(function( jqXHR, textStatus ) {
              $('.desactivarC').fadeOut(500);
              toastr.error( "Request failed: " + jqXHR.responseText);
          });
          $("#modalconfirmar").modal("hide");
      }
  //fin editar estado de los salones
  
  //función para cargar el modal de actualizar la información de los salones
      function ModalActualizarSalon(cod,sede,codigo, nombre,capacidad,estado,tipo){
  
          $("#txtIdSalon").val(cod);
          $("#txtEsede").val(sede);
          $("#txtEcodigoSalon").val(codigo);
          $("#txtnombreSalon").val(nombre);
          $("#txtCapacidadSalon").val(capacidad);
          $("#txtEstadoSalon").val(estado);
          $("#TipoAreaEdit").val(tipo);
          $("#editar-salones").modal("show");
         
      }
  //fin función para cargar el modal de actualizar la información de los salones
  
  //función ajax para actualizar la información de los salones
    function ActualizarInfoSalones(){
        
        var txtIdSalon= $("#txtIdSalon").val();
        var txtEsede = $("#txtEsede").val();
        var txtEcodigoSalon= $("#txtEcodigoSalon").val();
        var txtnombreSalon= $("#txtnombreSalon").val();
        var txtCapacidadSalon= $("#txtCapacidadSalon").val();
        var txtEstadoSalon= $("#txtEstadoSalon").val();
        var TipoAreaEdit= $("#TipoAreaEdit").val();
        
  
        if($.trim(txtEsede)==''){
            toastr.error("Por favor, seleccione una sede.");
            $("#txtEsede").focus();
        }else if($.trim(TipoAreaEdit)==''){
            toastr.error("Por favor, Seleccione un ambiente.");
            $("#TipoAreaEdit").focus();
          }
        else if($.trim(txtEcodigoSalon)==''){
            toastr.error("Por favor, ingrese el código del salon.");
            $("#txtEcodigoSalon").focus();
  
        }else if($.trim(txtnombreSalon)==''){
            toastr.error("Por favor, ingrese el nombre del salon.");
            $("#txtnombreSalon").focus();
  
        }else if($.trim(txtCapacidadSalon)==''){
            toastr.error("Por favor, ingrese la capacidad del salon.");
            $("#txtCapacidadSalon").focus();
  
        }else if($.trim(txtEstadoSalon)==''){
          toastr.error("Por favor, seleccione elm estado del salon.");
          $("#txtEstadoSalon").focus();
        
       }else{
           $(".desactivarC").fadeIn(500);
  
           $.ajax({
               url:"Milhouse/Salones/ActualizarInfoSalones",
               type:"POST",
               data:{
                   'txtIdSalon':txtIdSalon,
                   'txtEsede':txtEsede,
                   'txtEcodigoSalon':txtEcodigoSalon,
                   'txtnombreSalon':txtnombreSalon,
                   'txtCapacidadSalon': txtCapacidadSalon,
                   'txtEstadoSalon':txtEstadoSalon,
                   'TipoAreaEdit':TipoAreaEdit
               },
               dataType:"JSON",
               success: function(salones){
                   $(".desactivarC").fadeOut(500);
                   if(salones.success==true){
                       toastr.success("Información actualizada correctamente");
  
                       $("#editar-salones").modal("hide");
                       $("#Editar-Salon")[0].reset();
                       $('#tbl_salones').DataTable().ajax.reload();
  
                   }else{
  
                      toastr.error(salones.mensaje);
                   }
               }
           })
  
       }
        
    }
  //fin función ajax para actualizar la información de los salones
  
  //función para registrar salones
    function ModalRegistrarSalones(){
        $("#resistrar-salones").modal("show");
  
    }
  //fin función para registrar salones
  
  //función ajax para registrar salones
    function RegistrarSalones(){
        
        var Rsede = $("#Rsede").val();
        var RcodigoSalon= $("#RcodigoSalon").val();
        var RnombreSalon= $("#RnombreSalon").val();
        var RCapacidadSalon= $("#RCapacidadSalon").val();
        var REstadoSalon= $("#REstadoSalon").val();
        var TipoArea= $("#TipoArea").val();
        
  
        if($.trim(Rsede)==''){
             toastr.error("Por favor, seleccione la sede a la que va pertenecer el salon.");

        }else if($.trim(RcodigoSalon)==''){
            toastr.error("Por favor, asignele un código al salon.");
            $("#RcodigoSalon").focus();
  
        }else if($.trim(RnombreSalon)==''){
          toastr.error("Por favor, asignele un nombre al salon.");
          $("#RnombreSalon").focus();
  
        }else if($.trim(RCapacidadSalon)==''){
          toastr.error("Por favor, ingrese la capacidad del salon.");
          $("#RCapacidadSalon").focus();
  
        }else if ($.trim(REstadoSalon)==''){
          toastr.error("Por favor, seleccione un estado para el salon.");
          $("#REstadoSalon").focus();
  
        }else if ($.trim(TipoArea)==''){
            toastr.error("Por favor, seleccione un ambiente.");
            $("#TipoArea").focus();
    
          }else{
            $(".desactivarC").fadeIn(500);
  
            $.ajax({
                url:"Milhouse/Salones/RegistrarInfoSalones",
                type:"POST",
                data:{
                    'Rsede':Rsede,
                    'RcodigoSalon':RcodigoSalon,
                    'RnombreSalon':RnombreSalon,
                    'RCapacidadSalon':RCapacidadSalon,
                    'REstadoSalon':REstadoSalon,
                    'TipoArea':TipoArea,
                },
                dataType:"JSON",
                 success: function(jsonsalones){
                     $(".desactivarC").fadeOut(500);
                     if(jsonsalones.success==true){
                         toastr.success("Información registrada exitosamente.");
                         
                        $("#Rsede").val('');
                        $("#RcodigoSalon").val('');
                        $("#RnombreSalon").val('');
                        $("#RCapacidadSalon").val('');
                        $("#REstadoSalon").val('');
                        $("#resistrar-salones").modal("hide");
                         
                        
                         $('#tbl_salones').DataTable().ajax.reload();
  
                     }else{
                         toastr.error(jsonsalones.mensaje);
                         $("#Rsede").val('');
                         $("#RcodigoSalon").val('');
                         $("#RnombreSalon").val('');
                         $("#RCapacidadSalon").val('');
                         $("#REstadoSalon").val('');
                     }
                 }
            });
        }
        
    }
  //fin función ajax para registrar salones

  