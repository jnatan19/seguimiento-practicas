$(document).ready(function() {
   
$('[data-toggle="tooltip"]').tooltip();


  $.ajax({
            url: "LibiaBrito/Perfiles/CargarPerfilEstudiante",
             success: function(json) {
                $("·desactivarC").fadeOut(500);
                if (json.success == true) { 
                    $("#txtRegistroPerfil").val(json.CodigoPerfil);    
         
                       
                } 
            }
        });


$("#home").click(function(){
      $("#estudiante").val('');
       $("#resultado_usuarios").empty();
      $("#resultado_docentes").empty();
    });

$("#op1").click(function(){
      $("#txtusuario").val('');
      $("#resultado_estudiantes").empty();
      $("#resultado_usuarios").empty();
    });


$("#op2").click(function(){
      $("#txtdocente").val('');
      $("#resultado_estudiantes").empty();
      $("#resultado_docentes").empty();
    });

});





//funcion para estudiantes inscritos 
function BusquedapassEstudiantes() {
  var consulta;
  $("#estudiante").focus();
   consulta = $("#estudiante").val();
  
   if (consulta.length == 0) {
      $("#resultado_estudiantes").empty();
  
        } else {
  
        $.ajax({
  
          type: "POST",
          url: 'developer/Models/BusquedapassEstudiantes.php',
          data: "b=" + consulta,
          dataType: "html",

          error: function() { alert("error petición ajax"); },
  
          success: function(data) {
                $("#resultado_estudiantes").show();
                $("#resultado_estudiantes").empty();
                $("#resultado_estudiantes").append(data).fadeIn(5000);
              }
         });
     }
 }



//funcion busqueda de password usuarios

function BusquedaUsuarios() {
  var consulta;
  $("#txtusuario").focus();
   consulta = $("#txtusuario").val();
  
   if (consulta.length == 0) {
      $("#resultado_usuarios").empty();
  
        } else {
  
        $.ajax({
  
          type: "POST",
          url: 'developer/Models/BusquedaUsuarios.php',
          data: "b=" + consulta,
          dataType: "html",

          error: function() { alert("error petición ajax"); },
  
          success: function(data) {
                $("#resultado_usuarios").show();
                $("#resultado_usuarios").empty();
                $("#resultado_usuarios").append(data).fadeIn(5000);
              }
         });
     }
 }



//funcion busqueda de password docentes

function BusquedaDocentes() {
  var consulta;
  $("#txtdocente").focus();
   consulta = $("#txtdocente").val();
  
   if (consulta.length == 0) {
      $("#resultado_docentes").empty();
  
        } else {
  
        $.ajax({
  
          type: "POST",
          url: 'developer/Models/BusquedaDocentes.php',
          data: "b=" + consulta,
          dataType: "html",

          error: function() { alert("error petición ajax"); },
  
          success: function(data) {
                $("#resultado_docentes").show();
                $("#resultado_docentes").empty();
                $("#resultado_docentes").append(data).fadeIn(5000);
              }
         });
     }
 }





 ///cargar modal para restaurar password de estudiantes

 function Cargarinfopass(id_inscripcion,identidad, nombres, apellidos, email, password) {
    $("#txtRidinscripcion").val(id_inscripcion);
    $("#txtRegistroIdentidad").val(identidad);
    $("#txtRegistroNombre").val(nombres);
    $("#txtRegistroApellido").val(apellidos);
    $("#txtRegistroEmail").val(email);
    $("#txtRegistroPassword").val(password); 
    $("#resultado_estudiantes").show();
    $('#ModalRestaurarPassword').modal("show"); 
}



///Funcion cargar modal para restaurar password de usuarios

function CargarinfoUsuario(codigo,usuario, nombres, email, perfil, password) {
    $("#txtRcodigo").val(codigo);
    $("#txtRidentidad").val(usuario);
    $("#txtRnombre").val(nombres);
    $("#txtRemail").val(email);
    $("#txtRperfil").val(perfil);
    $("#txtRpassword").val(password);     
    $("#resultado_usuarios").show();
    $("#Modalusuario").modal("show");

  }





//Funcion cargar modal para restaurar password de docentes

function CargarinfoDocente(id_docente,identidad, nombres, apellidos, email, perfil, password) {
    $("#txtDcodigo").val(id_docente);
    $("#txtDidentidad").val(identidad);
    $("#txtDnombre").val(nombres);
    $("#txtDapellido").val(apellidos );
    $("#txtDemail").val(email);
    $("#txtDperfil").val(perfil);
    $("#txtDpassword").val("");  
    $("#resultado_docentes").show();   
    $("#Modaldocente").modal("show");
  }



//funcion para restaurar el passsword a la manera predeterminada

function RestaurarpassEstudiante() {
     var txtRidinscripcion      = $("#txtRidinscripcion").val();
     var txtRegistroPerfil      = $("#txtRegistroPerfil").val(); 
     var txtRegistroIdentidad   = $("#txtRegistroIdentidad").val(); 

      $(".desactivarC").fadeIn(500);

        $.ajax({
            url: "Malinda/Restaurarpass/RestaurarpassEstudiante",
            type: "POST",
            data: {
                'txtRidinscripcion'     :txtRidinscripcion,
                'txtRegistroPerfil'     :txtRegistroPerfil,
                'txtRegistroIdentidad'  :txtRegistroIdentidad
            },
            dataType: "JSON",
            success: function(json) {
                $(".desactivarC").fadeOut(500);
                if (json.success == true) {
                    toastr.success("Password Resturado.");
                     $('#ModalRestaurarPassword').modal("hide");
                    BusquedapassEstudiantes();
                } else {
              mensaje("¡Advertencia!", json.mensaje, "error");
         
          }
        }
     });
 }


//funcion para restaurar password docentes


//funcion para restaurar el passsword docente a la manera predeterminada
function RestaurarpassDocente() {
     var txtDcodigo           = $("#txtDcodigo").val();
     var txtDidentidad        = $("#txtDidentidad").val();
     var txtDpassword = $("#txtDpassword").val();

      $(".desactivarC").fadeIn(500);

        $.ajax({
            url: "Malinda/Restaurarpass/RestaurarpassDocente",
            type: "POST",
            data: {
                'txtDcodigo'     :txtDcodigo,
                'txtDidentidad'  :txtDidentidad,
                'txtDpassword'  :txtDpassword
            },
            dataType: "JSON",
            success: function(json) {
                $(".desactivarC").fadeOut(500);
                if (json.success == true) {
                    toastr.success("Password Restaurado.");
                     $('#Modaldocente').modal("hide");
                     BusquedaDocentes();
                } else {
              mensaje("¡Advertencia!", json.mensaje, "error");
         
          }
        }
     });
 }


 //funcion resturar password usuarios

function RestaurarpassUsuario() {
     var txtRcodigo           = $("#txtRcodigo").val();
     var txtRidentidad        = $("#txtRidentidad").val(); 
   

      $(".desactivarC").fadeIn(500);

        $.ajax({
            url: "Malinda/Restaurarpass/RestaurarpassUsuario",
            type: "POST",
            data: { 'txtRcodigo'     :txtRcodigo,
                    'txtRidentidad'  :txtRidentidad},

            dataType: "JSON",
            success: function(json) {
                $(".desactivarC").fadeOut(500);
                if (json.success == true) {
                    toastr.success("Password Restaurado.");
                     $('#Modalusuario').modal("hide");
                      BusquedaUsuario();
                } else {
              mensaje("¡Advertencia!", json.mensaje, "error");
         
          }
        }
     });
 }