$(document).ready(function() {
   $('[data-toggle="tooltip"]').tooltip();

       //funcion para la busqueda de la informacion de estudiantes matriculados para la encuensta
      $("#txtRegistroIdentificacion").blur(function() {
           var txtRegistroIdentificacion = $("#txtRegistroIdentificacion").val();
          
        if (txtRegistroIdentificacion.length>0) {
           $.ajax({
            url: "DonBarriga/Alternancia/BuscarAlternancia",
            type: "POST",
            data: {'txtRegistroIdentificacion':txtRegistroIdentificacion},           
                dataType: "JSON",
                success: function(json) {
                if (json.success == true) {
                    $("#txtRegistroPrograma").removeAttr('disabled');
                    $("#txtRegistroNombreEstudiante").val(json.nombre_estudiante);
                    $("#txtRegistroCelular").val(json.celular);
                    $("#txtRegistroTelefono").val(json.telefono);
                    $("#txtRegistroEdad").val(json.edad);
                    $("#txtRegistroCodigo").val(json.curso);
                    $("#txtRegistroPrograma").val(json.programa_academico);
                    $("#txtRegistroHorario").val(json.horario);
                    $("#txtRegistroModulo").val(json.modulo);      
                    $("#txtRegistroTelefono").focus();                    
                  } else {
              
                        mensaje("Información",json.mensaje,"warning");
                         $("#txtRegistroIdentificacion").focus();   
                         $("#txtRegistroIdentificacion").val(''); 

    
                }
            }

});
}
});



$('#txtRegistroIdentificacion').keyup(function (){
        this.value = (this.value + '').replace(/[^0-9]/g, '');
});


$('#txtidentidad').keyup(function (){
        this.value = (this.value + '').replace(/[^0-9]/g, '');
});


$('#txtcelular').keyup(function (){
        this.value = (this.value + '').replace(/[^0-9]/g, '');
});


$('#txtRegistroEdad').keyup(function (){
        this.value = (this.value + '').replace(/[^0-9]/g, '');
});



$('#txtRegistroCelular').keyup(function (){
        this.value = (this.value + '').replace(/[^0-9]/g, '');
});


$('#txtRegistroTelefono').keyup(function (){
        this.value = (this.value + '').replace(/[^0-9]/g, '');
});


$('#txtRegistroNombreEstudiante').keyup(function (){
        this.value = (this.value + '').replace(/[^A-Z,a-z]/g,'');
});

      $("#txtidentidad").change(function() {
           var txtidentidad = $("#txtidentidad").val();
          
        if (txtidentidad.length>0) {
           $.ajax({
            url: "DonBarriga/Alternancia/BuscarIdentidad",
            type: "POST",
            data: {'txtidentidad':txtidentidad},           
                dataType: "JSON",
                success: function(json) {
                if (json.success == true) {
                    mensaje("Información",json.mensaje,"warning");
                    $("#txtidentidad").val(''); 
                   $("#txtidentidad").focus(); 
                  } else {
                        $("#txtnombre").focus();   
                      
    
                }
            }

});
}
});


});
/*$("#txtRegistroIdentificacion").keypress(function(e) {
       if(e.which == 13) {
          // Acciones a realizar, por ej: enviar formulario.
          $('#txtRegistroNombreEstudiante').focus();
       }
    });

});*/

//funcion para editar versiones
function GuardarEncuesta() {
   var txtidentidad         = $("#txtRegistroIdentificacion").val();
   var txtnombre            = $("#txtRegistroNombreEstudiante").val();
   var txtcelular           = $("#txtRegistroCelular").val();
   var txttelefono          = $("#txtRegistroTelefono").val();
   var txtrespuesta         = $("#txtRespuesta").val();
   var txtRegistroEdad      =$("#txtRegistroEdad").val();
   var txtRegistroPrograma  =$("#txtRegistroPrograma").val();
     
  
   if ($.trim(txtidentidad) == '') {
      toastr.error("Número de indentidad es obligatorio");
      $("#txtidentidad").focus();

   } else if($.trim(txtcelular)=='') {
       toastr.error("Teléfono celular es obligatorio ");
        $("#txtcelular").focus();

         } else if($.trim(txtRegistroEdad)=='') {
       toastr.error("Edad  es obligatorio ");
        $("#txtRegistroEdad").focus();
 
 
   } else if($.trim(txtrespuesta)=='') {
       toastr.error("Seleccione su respuesta ");
        $("#txtrespuesta").focus();

   
      }else{
   
        $.ajax({
            url: "DonBarriga/Alternancia/ActalizarEncuesta",
            type: "POST",
            data: {
                'txtidentidad'          :txtidentidad,
                'txtnombre'             :txtnombre,
                'txtcelular'            :txtcelular,  
                'txttelefono'           :txttelefono,
                'txtrespuesta'          :txtrespuesta,
                'txtRegistroEdad'       :txtRegistroEdad,
                'txtRegistroPrograma'   :txtRegistroPrograma          
            },
            dataType: "JSON",
            success: function(json) {
                if (json.success == true) {
                     mensaje("Información",json.mensaje,"success");
                     $("#Registrar-alternancia")[0].reset();
                     $("#txtRegistroPrograma").prop("disabled", true);
                } else {
                    toastr.error(json.mensaje);
                    $("#Registrar-alternancia")[0].reset();
                }

            }
        })
    }
}
//fin funcion para la actualizacion de sedes


//funcion para editar versiones
function GuardarRegistro() {
   var txtidentidad         = $("#txtidentidad").val();
   var txtnombre            = $("#txtnombre").val();
   var txtcelular           = $("#txtcelular").val();
   var txtcurso             = $("#txtcurso").val();
   var txtprograma          = $("#txtprograma").val();
   var txthorario           = $("#txthorario").val();
   var txtmodulo            = $("#txtmodulo").val();
     
  
   if ($.trim(txtidentidad) == '') {
      toastr.error("Número de indentidad es obligatorio");
      $("#txtidentidad").focus();

   } else if($.trim(txtnombre)=='') {
       toastr.error("Nombre es obligatorio ");
        $("#txtnombre").focus();

   } else if($.trim(txtcelular)=='') {
       toastr.error("Celular  es obligatorio ");
        $("#txtcelular").focus();
 
  } else if($.trim(txtcurso)=='') {
       toastr.error("Curso es obligatorio ");
        $("#txtcurso").focus();


  } else if($.trim(txtprograma)=='') {
       toastr.error("Programa es obligatorio ");
        $("#txtprograma").focus();

  } else if($.trim(txthorario)=='') {
       toastr.error("Horario es obligatorio ");
        $("#txthorario").focus();

 } else if($.trim(txtmodulo)=='') {
       toastr.error("Módulo es obligatorio ");
        $("#txtmodulo").focus();

 }else{
  
        $.ajax({
            url: "DonBarriga/Alternancia/GuardarRegistro",
            type: "POST",
            data: {
                'txtidentidad'          :txtidentidad,
                'txtnombre'             :txtnombre,
                'txtcelular'            :txtcelular,  
                'txtcurso'              :txtcurso,
                'txtprograma'           :txtprograma,
                'txthorario'            :txthorario,
                'txtmodulo'             :txtmodulo          
            },
            dataType: "JSON",
            success: function(json) {
                if (json.success == true) {
                     mensaje("Información",json.mensaje,"success");
                     $("#Registrar-alternancia")[0].reset();
                } else {
                    toastr.error(json.mensaje);
                    $("#Registrar-alternancia")[0].reset();
                }

            }
        })
    }
}
//fin funcion para la actualizacion de sedes