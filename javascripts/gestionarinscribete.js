$(document).ready(function() {
    combobox('txtRegistroTipoIdentificacion', 'Marge/Inscripcion/CargarIdentidad', 'Seleccione Tipo..');
    combobox('txtRegistroSede', 'Apu/Modulos/CargarSedes', 'Seleccione una sede...');
    combobox('txtRegistroEps', 'Marge/Inscripcion/CargarEps', 'Seleccione Eps..');
    combobox('txtEeps', 'Marge/Inscripcion/CargarEps',);
    combobox('txtRegistroColegio', 'Marge/Inscripcion/CargarColegio', 'Seleccione Colegio...');
    combobox('txtRegistroCiudad', 'Marge/Inscripcion/CargarCiudad', 'Seleccione ciudad..');

      ///buscar el perfil de estudiantes
    $.ajax({
            url: "LibiaBrito/Perfiles/CargarPerfilEstudiante",
             success: function(json) {
                if (json.success == true) { 
                    $("#txtRegistroPerfil").val(json.CodigoPerfil);   

                    if ($("#txtRegistroPerfil").length==0){
                          mensaje("¡Advertencia!","Antes de crear los registros de inscripciones de estudiantes, es necesario crear el perdil de ESTUDIANTE y los ROLES correspondinte, consulte con el administrador del sistema","warning");                     
                          var url = location.host;
                          var protocolo = location.protocol;
                          var link = protocolo + '//'+url+'/SiigaCenter/'+'login'; 
                          var delay = 5000; 
                          setTimeout(function(){ window.location = link; }, delay);
                        }else{
                            CargarImagen(); 
                        }
   
                } 
            }
        });


   
    validarCargaFormulario();

     //mascar de entrada para los telefonos
     $('[data-mask]').inputmask();
     $('[data-toggle="tooltip"]').tooltip();
     $('.select2').select2();
      // select2 para las listas desplegables

//bloquear el clic derecho del navegador

/*$(document).bind("contextmenu",function(e){
      return false;
   });*/


//validar entrada de identidad solo numeros
$('#txtRegistroIdentificacion').keyup(function (){
              this.value = (this.value + '').replace(/[^0-9]/g, '');
  });




//validar entrada de ultimo año solo numeros
$('#txtRegistroUltimoA').keyup(function (){
              this.value = (this.value + '').replace(/[^0-9]/g, '');
  });
 

//validar entrada de identidad acudiente solo numeros
$('#txtRegistroDocumentoAcudiente').keyup(function (){
              this.value = (this.value + '').replace(/[^0-9]/g, '');
  });

 


  //funcion para validar si un estudainte ya se encuentra registrado en la base de datos
 $("#txtRegistroIdentificacion").blur(function() {
     var txtRegistroIdentificacion  = $("#txtRegistroIdentificacion").val();
       if (txtRegistroIdentificacion.length>0){
          $.ajax({
            url: "Marge/Inscripcion/BuscarInscritoMedioAsesor",
            type: "POST",
            data: {'txtRegistroIdentificacion':txtRegistroIdentificacion},            
            dataType: "JSON",
            success: function(json) {
             if (json.success == true) {
                 swal({
                 title: "Información",
                 text: "Estudiante"+" "+ json.nombre_estudiante +" "+ json.apellido_estudiante +" "+", se encuentra registrado(a) en nuestra base de datos"+" "+"Conoció la oferta educativa por medio del asesor"+" "+json.nombre_actividad +"¿Desea realizar una nueva Inscripcion en un programa diferente?",
                 icon: "warning", 
                 closeOnClickOutside: false,
                 closeOnEsc: false,
                 allowOutsideClick: false,
                 buttons: ['No','Si' ],
                        dangerMode: true,
                        }).then(function(isConfirm){
                        if (isConfirm) {
                           $("#txtRegistroTipoIdentificacion").focus();              
                        } else {
                              $("#Registrar-Inscripcion")[0].reset();
                              $("#txtRegistroIdentificacion").focus();
                        }
                        });

                 }else{

              $.ajax({
            url: "Marge/Inscripcion/BuscarInscritoMedioInterno",
            type: "POST",
            data: {'txtRegistroIdentificacion':txtRegistroIdentificacion},            
            dataType: "JSON",
            success: function(json) {
             if (json.success == true) {
                 swal({
                 title: "Información",
                 text: "Estudiante"+" "+ json.nombre_estudiante +" "+ json.apellido_estudiante +" "+", se encuentra registrado(a) en nuestra base de datos"+" "+"Conoció la oferta educativa por medio de entrada"+" "+json.nombre_actividad +"¿Desea realizar una nueva Inscripcion en un programa diferente?",
                 icon: "warning", 
                 closeOnClickOutside: false,
                 closeOnEsc: false,
                 allowOutsideClick: false,
                 dangerMode: true,
                 buttons: ['No', 'Si'],
                        }).then(function(isConfirm) {
                        if (isConfirm) {
                           $("#txtRegistroTipoIdentificacion").focus();              
                        } else {
                              $("#Registrar-Inscripcion")[0].reset();
                              $("#txtRegistroIdentificacion").focus();
                        }
                        });
                  }else{
                     toastr.success(json.mensaje);

                  }
           
                }
   
              });

           }
          
          }
  
        });

       }
    
  });
    
    


////////////////// CONFIRMACION DE EMAIL ////////////////
 $("#txtRegistroConfirmarEmail").blur(function() {
        var mail = /^(([^<>()[\]\.,;:\s@\"]+(\.[^<>()[\]\.,;:\s@\"]+)*)|(\".+\"))@(([^<>()[\]\.,;:\s@\"]+\.)+[^<>()[\]\.,;:\s@\"]{2,})$/i;
        var email1        = $("#txtRegistroEmail").val();
        var email2        = $("#txtRegistroConfirmarEmail").val();

        if (email1.length!=0 && email2.length!=0){
              if (!mail.test($.trim(email2))) {
                 toastr.error("¡Ingresa un email valido!");
                 $("#txtRegistroConfirmarEmail").val('');
                 $("#txtRegistroConfirmarEmail").focus(); }


            else if ($.trim(email1)===$.trim(email2)){
                    toastr.success("¡Confirmación es validad!");
                    $("#txtRegistroCelular").focus(); 
               
                   }else{
                  mensaje("¡Advertencia!","¡La confirmación del email no es correcta!","warning");
                   $("#txtRegistroConfirmarEmail").val('');
                   $("#txtRegistroConfirmarEmail").focus();
        }
       }
   });


//////////// FUNCION PARA VALIDAR SI EL EMAIL SE ENCUENTRA REGISTRADO EN LAS INSCRIPCIONES///////


 $("#txtRegistroEmail").blur(function() {
        var txtRegistroEmail        = $("#txtRegistroEmail").val();
        var mail = /^(([^<>()[\]\.,;:\s@\"]+(\.[^<>()[\]\.,;:\s@\"]+)*)|(\".+\"))@(([^<>()[\]\.,;:\s@\"]+\.)+[^<>()[\]\.,;:\s@\"]{2,})$/i;
            
           if (txtRegistroEmail.length!=0 ){
              if (!mail.test($.trim(txtRegistroEmail))) {
                  toastr.error("¡Ingresa un email valido!");
                   $("#txtRegistroEmail").val('');
                   $("#txtRegistroEmail").focus();
            }else{
            $.ajax({
            url: "Marge/Inscripcion/ValidarEmailEstudiante",
            type: "POST",
            data: {'txtRegistroEmail':txtRegistroEmail},            
            dataType: "JSON",
            success: function(json) {
             if (json.success == true) {
                mensaje("¡Advertencia!",json.mensaje,"warning");
                   $("#txtRegistroEmail").val('');
                   $("#txtRegistroEmail").focus();
             
             }else{

               toastr.success(json.mensaje);
               $("#txtRegistroConfirmarEmail").focus();
         }
        }
    });
   }
  }
 });






//funcion para cargar los periodos academicos en la vista de inscripcion
 $("#txtRegistroPeriodo").change(function() {
        var sedes        = $("#txtRegistroSede").val();
        var periodos     = $("#txtRegistroPeriodo").val();
        combobox('txtRegistroPrograma', 'Marge/Inscripcion/CargarProgramasOferta?sedes=' + sedes+'&periodos='+periodos, 'Seleccione un programa...');
    });


 
   //funcion para cargar los horarios en la vista de inscripcion
   $("#txtRegistroHorario").change(function() {
        var sedeConvenio = $("#txtRegistroSede").val();
        var programaConvenio = $("#txtRegistroPrograma").val();
        combobox('txtRegistroConvenio', 'Marge/Inscripcion/CargarConvenios?sedesConvenio='+ sedeConvenio +'&programasConvenio=' + programaConvenio,  'Seleccione...');
   });


//cargar peridos academicos segun la fecha actual
 $("#txtRegistroSede").change(function() {
   var sede = $("#txtRegistroSede").val();
   var fecha = new Date();
   var anio  = fecha.getFullYear();
   var mesel  = fecha.getMonth()+2;
   year = anio.toString().substr(-2);

   if (mesel<10){
      var mes = '0'+mesel;
   }else{
   var mes = mesel;
   }

   var mesperiodo =year+'-'+mes; 
   combobox('txtRegistroPeriodo', 'Marge/Inscripcion/CargarPeriodosOferta?sedes=' + sede + '&periodos='+mesperiodo, 'Seleccione...');
  });




//funcion para cargar los programas academicos por sedes 
function CargarProgramasOferta() {
   $("#txtRegistroPeriodo").change(function() {
      var sedes        = $("#txtRegistroSede").val();
      var periodos     = $("#txtRegistroPeriodo").val();
       combobox('txtRegistroPrograma', 'Marge/Inscripcion/CargarProgramasOferta?sedes=' + sedes+'&periodos='+periodos, 'Seleccione un programa...');
   });
}



//funcion cargar los hroarios en oferta academica
/*$("#txtRegistroPrograma").change(function() {
        var sede = $("#txtRegistroSede").val();
        var periodo = $("#txtRegistroPeriodo").val();
        var programa = $("#txtRegistroPrograma").val();
        combobox('txtRegistroHorario', 'Marge/Inscripcion/CargarHorariosOferta?sedes=' + sede+'&periodos='+ periodo +'&programas=' + programa,  'Seleccione...');
    });*/



//validar inscripción al programa academico
 $("#txtRegistroPrograma").change(function() {
   var txtRegistroIdentificacion = $("#txtRegistroIdentificacion").val();
   var sede = $("#txtRegistroSede").val();
   var periodo = $("#txtRegistroPeriodo").val();
   var txtRegistroPrograma = $("#txtRegistroPrograma").val();
   if (txtRegistroIdentificacion.length==0){
      mensaje("¡Advertencia!","Upss, debe ingresar el número de identidad", "warning");
       $("#txtRegistroPrograma").val('');
   }else{  
         $.ajax({
            url: "Marge/Inscripcion/ValidarInscripcionPrograma",
            type: "POST",
            data: {
                 'txtRegistroIdentificacion':txtRegistroIdentificacion,     
                 'txtRegistroPrograma':txtRegistroPrograma},
            
            dataType: "JSON",
            success: function(json) {

             if (json.success == true) {
                     mensaje("¡Advertencia!",json.mensaje,"warning");
                     $("#txtRegistroPrograma").val('');
                  //toastr.success(json.mensaje);
                 }else{
               combobox('txtRegistroHorario', 'Marge/Inscripcion/CargarHorariosOferta?sedes=' + sede+'&periodos='+ periodo +'&programas=' + txtRegistroPrograma,  'Seleccione...');
             }
           }
        });
   }
  });
});


//funcion validar asesor al cargar el formulario

function validarCargaFormulario(){
var txtRegistroAsesor = $("#txtRegistroAsesor").val();

  $.ajax({
             url: "Maggi/Entrada/BuscarAsesor",           
            type: "POST",
            data: {'txtRegistroAsesor':txtRegistroAsesor},
                  dataType: "JSON",
                  success: function(json) {
             if (json.success == true) {
                  var estado  = json.estado_medio;
                  if (estado === 'off'){
                      $('div *').prop('disabled',true);

                        swal({
                         title: "Error!",
                         text: "Hemos detectado que el link al cual intentas realizar la inscripción se encuentra deshabilitado, debes comunicarte con el asesor para proporsionarle un nuevo link de inscripción, por lo pronto serás dirigido a nuestra pagina principal para conocer más sobre nuestras ofertas educativas",
                         type: "Error",
                         timer: 10000,
                         showConfirmButton: false,
                         closeOnClickOutside: false,
                         closeOnEsc: false,
                         allowOutsideClick: false,
                         dangerMode: true,
                        }, function(){
                         window.location = "https://www.scv.edu.co";
                        });
                
                  } else{
                    CargarImagen();
                   }
                                 
           }
       }
   })
}


  

//fin funcion 
function CargarPeriodosOferta() {
    $("#txtRegistroSede").change(function() {
        var sede = $("#txtRegistroSede").val();
        combobox('txtRegistroPeriodo', 'Marge/Inscripcion/CargarPeriodosOferta?sedes=' + sede, 'Seleccione...');
        $("#txtRegistroPrograma").val('');
        $("#txtRegistroHorario").val('');
        $("#txtRegistroOrigen").val('');
        $("#txtRegistroMedio").val('');
    });
}

//funcion cargar horarios de la oferta academica
function CargarHorariosOferta() {
 $("#txtRegistroPrograma").change(function() {
        var sede = $("#txtRegistroSede").val();
        var periodo = $("#txtRegistroPeriodo").val();
        var programa = $("#txtRegistroPrograma").val();
        combobox('txtRegistroHorario', 'Marge/Inscripcion/CargarHorariosOferta?sedes=' + sede+'&periodos='+ periodo +'&programas=' + programa,  'Seleccione...');
  });
}

//funcion para cargar los convenios para inscripciones
function CargarConvenios(){
        $("#txtRegistroHorario").change(function() {
        var sede = $("#txtRegistroSede").val();
        var programa = $("#txtRegistroPrograma").val();
        combobox('txtRegistroConvenio', 'Marge/Inscripcion/CargarConvenios?sedes='+ sede +'&programas=' + programa,  'Seleccione...');
  });
}

function CargarImagen(){
    $("#ModalImagen").modal("show");
}


//función para la actualizacion de la informacion del estudiante
function GuardarInscripcion(elemento_btn) {
    
    var mail = /^(([^<>()[\]\.,;:\s@\"]+(\.[^<>()[\]\.,;:\s@\"]+)*)|(\".+\"))@(([^<>()[\]\.,;:\s@\"]+\.)+[^<>()[\]\.,;:\s@\"]{2,})$/i;
    var txtRegistroPerfil               = $("#txtRegistroPerfil").val();
    var txtRegistroIdentificacion       = $("#txtRegistroIdentificacion").val();
    var txtRegistroTipoIdentificacion   = $("#txtRegistroTipoIdentificacion").val();
    var txtRegistroNombreEstudiante     = $("#txtRegistroNombreEstudiante").val();
    var txtRegistroApellidoEstudiante   = $("#txtRegistroApellidoEstudiante").val();
    var txtRegistroEmail                = $("#txtRegistroEmail").val();
    var txtRegistroConfirmarEmail       = $("#txtRegistroConfirmarEmail").val();    
    var txtRegistroCelular              = $("#txtRegistroCelular").val();
    var txtRegistroTelefono             = $("#txtRegistroTelefono").val();
    var txtRegistroFechaNacimiento      = $("#txtRegistroFechaNacimiento").val();
    var txtRegistroBarrio               = $("#txtRegistroBarrio").val();
    var txtRegistroDireccion            = $("#txtRegistroDireccion").val();
    var txtRegistroCiudad               = $("#txtRegistroCiudad").val();
    var txtRegistroColegio              = $("#txtRegistroColegio").val();
    var txtRegistroNivel                = $("#txtRegistroNivel").val();
    var txtRegistroGraduado             = $("#txtRegistroGraduado").val();
    var txtRegistroUltimoA              = $("#txtRegistroUltimoA").val();
    var txtRegistroUltimoNivel          = $("#txtRegistroUltimoNivel").val();
    var txtRegistroEstadoCivil          = $("#txtRegistroEstadoCivil").val();
    var txtRegistroDiscapacidad         = $("#txtRegistroDiscapacidad").val();
    var txtRegistroMulticultura         = $("#txtRegistroMulticultura").val();        
    var txtRegistroTipoSangre           = $("#txtRegistroTipoSangre").val();
    var txtRegistroHijos                = $("#txtRegistroHijos").val();
    var txtRegistroEstrato              = $("#txtRegistroEstrato").val();
    var txtRegistroTransporte           = $("#txtRegistroTransporte").val();
    var txtRegistroZona                 = $("#txtRegistroZona").val();
    var txtRegistroOcupacion            = $("#txtRegistroOcupacion").val();
    var txtRegistroEps                  = $("#txtRegistroEps").val();
    var txtRegistroSede                 = $("#txtRegistroSede").val();
    var txtRegistroPeriodo              = $("#txtRegistroPeriodo").val();
    var txtRegistroPrograma             = $("#txtRegistroPrograma").val();
    var txtRegistroHorario              = $("#txtRegistroHorario").val();
    var txtRegistroConvenio             = $("#txtRegistroConvenio").val();
    var txtRegistroAcudiente            = $("#txtRegistroAcudiente").val();
    var txtRegistroOrigen               = $("#txtRegistroOrigen").val();
    var txtRegistroMedio                = $("#txtRegistroMedio").val();
    var txtRegistroAcudiente            = $("#txtRegistroAcudiente").val();
    var txtRegistroTipoDocumento        = $("#txtRegistroTipoDocumento").val();
    var txtRegistroDocumentoAcudiente   = $("#txtRegistroDocumentoAcudiente").val();
    var txtRegistroNacimientoAcudiente  = $("#txtRegistroNacimientoAcudiente").val();
    var txtRegistroGeneroAcudiente      = $("#txtRegistroGeneroAcudiente").val();
    var txtRegistroCelularAcudiente     = $("#txtRegistroCelularAcudiente").val();
    var txtRegistroParentescoAcudiente  = $("#txtRegistroParentescoAcudiente").val();
    var txtRegistroAsesorEncryp         = $("#txtRegistroAsesorEncryp").val();
    var txtRegistroAsesor               = $("#txtRegistroAsesor").val();

   if ($.trim(txtRegistroIdentificacion) == '') {
        toastr.error("Ingrese identificación.");
        $("#txtRegistroIdentificacion").focus();

    } else if ($.trim(txtRegistroTipoIdentificacion) == '') {
        toastr.error("Seleccione el tipo de identificación.");
        $("#txtRegistroTipoIdentificacion").focus();

    } else if ($.trim(txtRegistroNombreEstudiante) == '') {
        toastr.error("Ingrese Nombre.");
        $("#txtRegistroNombreEstudiante").focus();

    } else if ($.trim(txtRegistroApellidoEstudiante) == '') {
        toastr.error("Ingrese apellido.");
        $("#txtRegistroApellidoEstudiante").focus();

    } else if ($.trim(txtRegistroEmail) == '') {
        toastr.error("Ingrese email estudiante.");
        $("#txtRegistroEmail").focus();  
    
    } else if (!mail.test($.trim(txtRegistroEmail))) {
        toastr.error("Ingrese un correo electrónico valido");
        $("#txtRegistroEmail").focus();
    
    } else if ($.trim(txtRegistroConfirmarEmail) == '') {
        toastr.error("Debe confirmar el email.");
        $("#txtRegistroConfirmarEmail").focus();  
    
    } else if (!mail.test($.trim(txtRegistroConfirmarEmail))) {
        toastr.error("Ingrese un correo electrónico valido");
        $("#txtRegistroConfirmarEmail").focus();

    } else if ($.trim(txtRegistroCelular) == '') {
        toastr.error("Ingrese número celular.");
        $("#txtRegistroCelular").focus();

   
    } else if ($.trim(txtRegistroFechaNacimiento) == '') {
        toastr.error("Seleccione fecha de naimiento.");
        $("#txtRegistroFechaNacimiento").focus();

    } else if ($.trim(txtRegistroBarrio) == '') {
        toastr.error("Ingrese barrio de residencia.");
        $("#txtRegistroBarrio").focus();

    } else if ($.trim(txtRegistroDireccion) == '') {
        toastr.error("Ingrese dirección .");
        $("#txtRegistroDireccion").focus();

    } else if ($.trim(txtRegistroCiudad) == '') {
        toastr.error("Ingrese ciudad .");
        $("#txtRegistroCiduad").focus();


    } else if ($.trim(txtRegistroColegio) == '') {
        toastr.error("Seleccione colegio .");
        $("#txtRegistroColegio").focus();

     } else if ($.trim(txtRegistroNivel) == '') {
        toastr.error("Seleccione nivel académico .");
        $("#txtRegistroNivel").focus();

    } else if ($.trim(txtRegistroGraduado) == '') {
        toastr.error("Seleccione graduado .");
        $("#txtRegistroGraduado").focus();


    } else if ($.trim(txtRegistroUltimoA) == '') {
        toastr.error("Seleccione último año .");
        $("#txtRegistroUltimoA").focus();

     } else if ($.trim(txtRegistroUltimoNivel) == '') {
        toastr.error("Seleccione último nivel .");
        $("#txtRegistroUltimoNivel").focus();

    } else if ($.trim(txtRegistroEstadoCivil) == '') {
        toastr.error("Seleccione estado civil .");
        $("#txtRegistroEstadoCivil").focus();
    
    } else if ($.trim(txtRegistroDiscapacidad) == '') {
        toastr.error("Seleccione discapacidad .");
        $("#txtRegistroDiscapacidad").focus();

    } else if ($.trim(txtRegistroMulticultura) == '') {
        toastr.error("Seleccione discapacidad .");
        $("#txtRegistroMulticultura").focus();


    } else if ($.trim(txtRegistroTipoSangre) == '') {
        toastr.error("Seleccione tipo de sangre .");
        $("#txtRegistroTipoSangre").focus();


    } else if ($.trim(txtRegistroHijos) == '') {
        toastr.error("Seleccione Número hijos .");
        $("#txtRegistroHijos").focus();

     } else if ($.trim(txtRegistroEstrato) == '') {
        toastr.error("Seleccione estrato social .");
        $("#txtRegistroEstrato").focus();

     } else if ($.trim(txtRegistroTransporte) == '') {
        toastr.error("Ingrese medio de transporte .");
        $("#txtRegistroTransporte").focus();

    
    } else if ($.trim(txtRegistroZona) == '') {
        toastr.error("Seleccione zona.");
        $("#txtRegistroZona").focus(); 
    
    } else if ($.trim(txtRegistroOcupacion) == '') {
        toastr.error("seleccione ocupación.");
        $("#txtRegistroOcupacion").focus(); 


    } else if ($.trim(txtRegistroEps) == '') {
        toastr.error("Ingrese Eps .");
        $("#txtRegistroEps").focus();

    } else if ($.trim(txtRegistroSede) == '') {
        toastr.error("Seleccione sede");
        $("#txtRegistroSede").focus();

    } else if ($.trim(txtRegistroPeriodo) == '') {
        toastr.error("Seleccione periodo");
        $("#txtRegistroPeriodo").focus();

    } else if ($.trim(txtRegistroPrograma) == '') {
        toastr.error("Seleccione programa.");
        $("#txtRegistroPrograma").focus();

    } else if ($.trim(txtRegistroHorario) == '') {
        toastr.error("Seleccione horario.");
        $("#txtRegistroHorario").focus();

    } else if ($.trim(txtRegistroConvenio) == '') {
        toastr.error("Seleccione Convenio.");
        $("#txtRegistroConvenio").focus();
   
   
    } else if ($.trim(txtRegistroAcudiente) == '') {
        toastr.error("Ingrese nombre del acudiente.");
        $("#txtRegistroAcudiente").focus();
   

   } else if ($.trim(txtRegistroTipoDocumento) == '') {
        toastr.error("Seleccione tipo documento.");
        $("#txtRegistroTipoDocumento").focus();

      
   } else if ($.trim(txtRegistroGeneroAcudiente) == '') {
        toastr.error("Seleccione genero.");
        $("#txtRegistroGeneroAcudiente").focus();

 } else if ($.trim(txtRegistroCelularAcudiente) == '') {
        toastr.error("Ingrese número de celular.");
        $("#txtRegistroCelularAcudiente").focus();


 } else if ($.trim(txtRegistroParentescoAcudiente) == '') {
        toastr.error("seleccione parentesco.");
        $("#txtRegistroParentescoAcudiente").focus();

    } else {
        elemento_btn.disabled=true;
        $.ajax({
            url:  "DonRamon/Inscribete/InscribirEstudiantes",
            type: "POST",
            data: {
                 'txtRegistroIdentificacion'        :txtRegistroIdentificacion,     
                 'txtRegistroTipoIdentificacion'    :txtRegistroTipoIdentificacion,
                 'txtRegistroNombreEstudiante'      :txtRegistroNombreEstudiante,  
                 'txtRegistroApellidoEstudiante'    :txtRegistroApellidoEstudiante,
                 'txtRegistroEmail'                 :txtRegistroEmail,
                 'txtRegistroCelular'               :txtRegistroCelular,          
                 'txtRegistroTelefono'              :txtRegistroTelefono,  
                 'txtRegistroFechaNacimiento'       :txtRegistroFechaNacimiento,
                 'txtRegistroBarrio'                :txtRegistroBarrio,
                 'txtRegistroDireccion'             :txtRegistroDireccion,
                 'txtRegistroCiudad'                :txtRegistroCiudad,
                 'txtRegistroColegio'               :txtRegistroColegio,
                 'txtRegistroNivel'                 :txtRegistroNivel,
                 'txtRegistroGraduado'              :txtRegistroGraduado,
                 'txtRegistroUltimoA'               :txtRegistroUltimoA,
                 'txtRegistroUltimoNivel'           :txtRegistroUltimoNivel,
                 'txtRegistroEstadoCivil'           :txtRegistroEstadoCivil,    
                 'txtRegistroDiscapacidad'          :txtRegistroDiscapacidad,
                 'txtRegistroMulticultura'          :txtRegistroMulticultura,
                 'txtRegistroTipoSangre'            :txtRegistroTipoSangre,    
                 'txtRegistroHijos'                 :txtRegistroHijos,
                 'txtRegistroEstrato'               :txtRegistroEstrato,
                 'txtRegistroTransporte'            :txtRegistroTransporte,
                 'txtRegistroZona'                  :txtRegistroZona,
                 'txtRegistroOcupacion'             :txtRegistroOcupacion,
                 'txtRegistroEps'                   :txtRegistroEps,
                 'txtRegistroSede'                  :txtRegistroSede,     
                 'txtRegistroPeriodo'               :txtRegistroPeriodo,       
                 'txtRegistroPrograma'              :txtRegistroPrograma,  
                 'txtRegistroHorario'               :txtRegistroHorario, 
                 'txtRegistroOrigen'                :txtRegistroOrigen,
                 'txtRegistroConvenio'              :txtRegistroConvenio,           
                 'txtRegistroMedio'                 :txtRegistroMedio,   
                 'txtRegistroAcudiente'             :txtRegistroAcudiente,
                 'txtRegistroTipoDocumento'         :txtRegistroTipoDocumento,
                 'txtRegistroDocumentoAcudiente'    :txtRegistroDocumentoAcudiente,
                 'txtRegistroNacimientoAcudiente'   :txtRegistroNacimientoAcudiente,
                 'txtRegistroGeneroAcudiente'       :txtRegistroGeneroAcudiente,
                 'txtRegistroCelularAcudiente'      :txtRegistroCelularAcudiente,
                 'txtRegistroParentescoAcudiente'   :txtRegistroParentescoAcudiente,
                 'txtRegistroNombreEstudiante'      :txtRegistroNombreEstudiante,
                 'txtRegistroAsesorEncryp'          :txtRegistroAsesorEncryp,
                 'txtRegistroAsesor'                :txtRegistroAsesor,
                 'txtRegistroPerfil'                :txtRegistroPerfil
             },
            dataType: "JSON",
            success: function(json) {
           
                if (json.success == true) {
                   mensaje("Información",json.mensaje,"success");
                   $("#Registrar-Inscripcion")[0].reset();
                   $("#BtnInscripcion").attr("disabled");
                   elemento_btn.disabled=false;
                } else {
                  mensaje("¡Advertencia!",json.mensaje, "warning");
                  elemento_btn.disabled=false;
      
                }
            }
        });
    }
}

//funcion para el registro de colegios desde la inscripcion de link
function GuardarColegio() {
    var ncolegio = $("#ncolegio").val();   
    if ($.trim(ncolegio) == '') {
        toastr.error("Ingrese nombre del colegio.");
        $("#ncolegio").focus();

    } else {
     
        $.ajax({
            url: "DonRamon/Inscribete/GuardarColegio",
            type: "POST",
            data: {'ncolegio': ncolegio,},
            dataType: "JSON",
            success: function(json) {
                if (json.success == true) {
                    mensaje("¡Información!", json.mensaje, "success");
                    $("#ModalColegio").modal("hide");
                    $("#ncolegio").val("");
                    combobox('txtRegistroColegio', 'Marge/Inscripcion/CargarColegio', 'Seleccione Colegio...');
                } else {
                    swal("¡Advertencia!", json.mensaje, "warning");
                }

            }
        });
  

    }
}

//funcion para el registro de las EPS
function GuardarNuevaEps() {
    var neps = $("#neps").val();

    if ($.trim(neps) == '') {
        toastr.error("Ingrese nombre eps.");
        $("#neps").focus();

    } else {
        $.ajax({
            url: "DonRamon/Inscribete/GuardarNuevaEps",
            type: "POST",
            data: { 'neps': neps },
            dataType: "JSON",
            success: function(json) {
                if (json.success == true) {
                    mensaje("¡Información!", json.mensaje, "success");
                    $("#neps").val("");
                    $("#ModalEps").modal("hide");
                    combobox('txtRegistroEps', 'Marge/Inscripcion/CargarEps', 'Seleccione Eps..');

                } else {
                    mensaje("¡Advertencia!", json.mensaje, "warning");
                }
            }
        });
    }
}