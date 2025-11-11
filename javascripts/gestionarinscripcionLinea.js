$(document).ready(function() {
    combobox('txtRegistroTipoIdentificacion', 'Marge/Inscripcion/CargarIdentidad', 'Seleccione Tipo..');
    combobox('txtRegistroSede', 'Apu/Modulos/CargarSedes', 'Seleccione una sede...');
    combobox('txtRegistroEps', 'Marge/Inscripcion/CargarEps', 'Seleccione Eps..');
    combobox('txtEeps', 'Marge/Inscripcion/CargarEps',);
    combobox('txtRegistroColegio', 'Marge/Inscripcion/CargarColegio', 'Seleccione Colegio...');
    combobox('txtEcolegio', 'Marge/Inscripcion/CargarColegio', 'Seleccione Colegio...');
    combobox('txtEtipoidentificacion', 'Marge/Inscripcion/CargarTipoIdentificacion','Seleccione Tipo..');
   

   ///buscar el perfil de estudiantes
    $.ajax({
            url: "LibiaBrito/Perfiles/CargarPerfilEstudiante",
             success: function(json) {
                if (json.success == true) { 
                    $("#txtRegistroPerfil").val(json.CodigoPerfil);   

                    if ($("#txtRegistroPerfil").length==0){
                          mensaje("¡Advertencia!","Antes de crear los registros de inscripciones de estudiantes, es necesario crear el perfil de ESTUDIANTE y los ROLES correspondinte, consulte con el administrador del sistema","warning");                     
                          var url = location.host;
                          var protocolo = location.protocol;
                          var link = protocolo + '//'+url+'/'+'login'; 
                          var delay = 5000; 
                          setTimeout(function(){ window.location = link; }, delay);
                        }else{
                            CargarImagen(); 
                        }
   
                } 
            }
        });

   
     $('[data-toggle="tooltip"]').tooltip();

    //compos de los modales para agregar eps y colegios


     //mascar de entrada para los telefonos
     $('[data-mask]').inputmask();
      

      
      // funcion para seleccionar el modo de pago en la vista de inscripcion
     $("#RmodoPago").change(function() {
        var RmodoPago = $("#RmodoPago").val();
         combobox('RentidadFinanciacion', 'Marge/Inscripcion/CargarEntidadPorModoPago?RmodoPago=' + RmodoPago, 'Seleccione entidad financiacion...');
     });

    //funcion para seleccionar la entidad de finaciacion en la vista de inscripcion
    $("#RentidadFinanciacion").change(function() {
       var periodo      = $("#Cperiodo").val();
       var sede         = $("#Csede").val();
       var programa     = $("#Cprograma").val();
       var horario      = $("#Chorario").val();
       combobox('Rcurso', 'Marge/Inscripcion/CargarCursosInscripcion?periodos=' + periodo + '&sedes='+ sede + '&programas='+ programa + '&horarios='+ horario,  'Seleccione curso');
    });

  //funcion para seleccionar la induccion 
   $("#Rcurso").change(function() {
       var periodos      = $("#Cperiodo").val();
       combobox('Rinduccion', 'Marge/Inscripcion/CargarInduccion?periodosmatricula=' + periodos, 'seleccione...');
    });


   //funcion para cargar los periodos academicos en la vista de inscripcion
    $("#txtRegistroPeriodo").change(function() {
        var sedes        = $("#txtRegistroSede").val();
        var periodos     = $("#txtRegistroPeriodo").val();
        combobox('txtRegistroPrograma', 'Marge/Inscripcion/CargarProgramasOferta?sedes=' + sedes+'&periodos='+periodos, 'Seleccione un programa...');
    });

   //funcion para cargar los programas en la vista de inscripcion
   $("#txtRegistroPrograma").change(function() {
        var sede = $("#txtRegistroSede").val();
        var periodo = $("#txtRegistroPeriodo").val();
        var programa = $("#txtRegistroPrograma").val();
        combobox('txtRegistroHorario', 'Marge/Inscripcion/CargarHorariosOferta?sedes=' + sede+'&periodos='+ periodo +'&programas=' + programa,  'Seleccione...');
    });

   //funcion para cargar los origenes de entrada en la vista de einscripcion
   $("#txtRegistroOrigen").change(function() {
   var origen = $("#txtRegistroOrigen").val();
      if ($.trim(origen) == 'ASESOR') {
      combobox('txtRegistroMedio', 'Marge/Inscripcion/CargarMedioEntradaAsesor', 'Seleccione un medio entrada...');
        }else if($.trim(origen) == 'INTERNO'){
      combobox('txtRegistroMedio', 'Marge/Inscripcion/CargarMedioEntradaInterno', 'Seleccione un medio entrada...');
     }   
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


//***************************************************************************************************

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
    
 

 /***** confirmar email ****************/

  $("#txtRegistroConfirmarEmail").blur(function() {
        var email1        = $("#txtRegistroEmail").val();
        var email2        = $("#txtRegistroConfirmarEmail").val();
        var mail = /^(([^<>()[\]\.,;:\s@\"]+(\.[^<>()[\]\.,;:\s@\"]+)*)|(\".+\"))@(([^<>()[\]\.,;:\s@\"]+\.)+[^<>()[\]\.,;:\s@\"]{2,})$/i;
 
 
        if (email1.length!=0 && email2.length!=0){
          
          if (!mail.test($.trim(email1))) {
                 toastr.error("Ingrese un correo electrónico valido");
                $("#txtRegistroEmail").focus();
        }else if (!mail.test($.trim(email2))){
                toastr.error("Ingrese un correo electrónico valido");
                $("#txtRegistroConfirmarEmail").focus();

        }else if ($.trim(email1) == $.trim(email2)){
                   toastr.success("¡Confirmación es validad!");
                    $("#txtRegistroCelular").focus();
         }else{
                   mensaje("¡Advertencia!","¡La confirmación del email no es correcta!","warning");
                   $("#txtRegistroConfirmarEmail").val('');
                   $("#txtRegistroConfirmarEmail").focus();
        }
       }
   });


////**************validar email único en las inscripciones **********///

 $("#txtRegistroEmail").blur(function() {
         var mail = /^(([^<>()[\]\.,;:\s@\"]+(\.[^<>()[\]\.,;:\s@\"]+)*)|(\".+\"))@(([^<>()[\]\.,;:\s@\"]+\.)+[^<>()[\]\.,;:\s@\"]{2,})$/i;
         var txtRegistroEmail        = $("#txtRegistroEmail").val();
       
         if (txtRegistroEmail.length!=0){
          if (!mail.test($.trim(txtRegistroEmail))) {
             toastr.error("Ingrese un correo electrónico valido");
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


//funcion para cargar los programas en la vista de inscripcion
   $("#txtRegistroPrograma").change(function() {
        var sede = $("#txtRegistroSede").val();
        var periodo = $("#txtRegistroPeriodo").val();
        var programa = $("#txtRegistroPrograma").val();
        var identificacion = $("#txtRegistroIdentificacion").val();

       $.ajax({
            url: "Marge/Inscripcion/ValidarInscripcionPrograma",
            type: "POST",
            data: {'txtRegistroIdentificacion':identificacion,'txtRegistroPrograma':programa},            
            dataType: "JSON",
            success: function(json) {
             if (json.success == true) {
                   mensaje("¡Advertencia!",json.mensaje,"warning");
                   $("#txtRegistroPrograma").val('');
                   $("#txtRegistroPrograma").focus();
             
             }else{
                combobox('txtRegistroHorario', 'Marge/Inscripcion/CargarHorariosOferta?sedes=' + sede+'&periodos='+ periodo +'&programas=' + programa,  'Seleccione...');
         }
        }
    });


  });
});// cierre del document


//funcion para cargar los programas academicos por sedes 
function CargarProgramasOferta() {
   $("#txtRegistroPeriodo").change(function() {
      var sedes        = $("#txtRegistroSede").val();
      var periodos     = $("#txtRegistroPeriodo").val();
      combobox('txtRegistroPrograma', 'Marge/Inscripcion/CargarProgramasOferta?sedes=' + sedes+'&periodos='+periodos, 'Seleccione un programa...');
   });

   $("#txtEsedes").change(function() {
        var sede = $("#Esede").val();
        combobox('txtEprogramas', 'Marge/Inscripcion/CargarProgramas?sedes=' + sede, 'Seleccione un programa...');
   });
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


//funcion para cargar los convenios para inscripciones
function CargarConvenios(){
        $("#txtRegistroHorario").change(function() {
        var sede = $("#txtRegistroSede").val();
        var programa = $("#txtRegistroPrograma").val();
        combobox('txtRegistroConvenio', 'Marge/Inscripcion/CargarConvenios?sedes='+ sede +'&programas=' + programa,  'Seleccione...');
  });
}
//fun funcion

//funcion para cargar los programas academicos por sedes 
function CargarMedioEntrada() {
   $("#txtRegistroOrigen").change(function() {
       var origen = $("#txtRegistroOrigen").val();
      if ($.trim(origen) == 'ASESOR') {
      combobox('txtRegistroMedio', 'Marge/Inscripcion/CargarMedioEntradaAsesor', 'Seleccione un medio entrada...');
        }else if($.trim(origen) == 'INTERNO'){
      combobox('txtRegistroMedio', 'Marge/Inscripcion/CargarMedioEntradaInterno', 'Seleccione un medio entrada...');
     }
  });

  $("#txtEorigen").change(function() {
      var origen = $("#txtEorigen").val();

  if ($.trim(origen) == 'ASESOR') {
      combobox('txtEorigen', 'Marge/Inscripcion/CargarMedioEntradaAsesor', 'Seleccione un medio entrada...');
        }else if($.trim(origen) == 'INTERNO'){
      combobox('txtEorigen', 'Marge/Inscripcion/CargarMedioEntradaInterno', 'Seleccione un medio entrada...');
     }
   });
}

//fin funcion 
function CargarImagen(){
    $("#ModalImagen").modal("show");
}


//función para la actualizacion de la informacion del estudiante
//función para la actualizacion de la informacion del estudiante
function GuardarInscripcion() {
    var mail = /^(([^<>()[\]\.,;:\s@\"]+(\.[^<>()[\]\.,;:\s@\"]+)*)|(\".+\"))@(([^<>()[\]\.,;:\s@\"]+\.)+[^<>()[\]\.,;:\s@\"]{2,})$/i;
    var txtRegistroIdentificacion       = $("#txtRegistroIdentificacion").val();
    var txtRegistroTipoIdentificacion   = $("#txtRegistroTipoIdentificacion").val();
    var txtRegistroNombreEstudiante     = $("#txtRegistroNombreEstudiante").val();
    var txtRegistroApellidoEstudiante   = $("#txtRegistroApellidoEstudiante").val();
    var txtRegistroEmail                = $("#txtRegistroEmail").val();
    var txtRegistroCelular              = $("#txtRegistroCelular").val();
    var txtRegistroTelefono             = $("#txtRegistroTelefono").val();
    var txtRegistroFechaNacimiento      = $("#txtRegistroFechaNacimiento").val();
    var txtRegistroBarrio               = $("#txtRegistroBarrio").val();
    var txtRegistroDireccion            = $("#txtRegistroDireccion").val();
    var txtRegistroCiudad               = $("#txtRegistroCiudad").val();
    var txtRegistroColegio              = $("#txtRegistroColegio").val();
    var txtRegistroNivel                = $("#txtRegistroNivel").val();
    var txtRegistroUltimoA              = $("#txtRegistroUltimoA").val();
    var txtRegistroUltimoNivel          = $("#txtRegistroUltimoNivel").val();
    var txtRegistroGraduado             = $("#txtRegistroGraduado").val();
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
    var txtRegistroOrigen               = $("#txtRegistroOrigen").val();
    var txtRegistroMedio                = $("#txtRegistroMedio").val();
    var txtRegistroConvenio             = $("#txtRegistroConvenio").val();
    var txtRegistroAcudiente            = $("#txtRegistroAcudiente").val();
    var txtRegistroTipoDocumento        = $("#txtRegistroTipoDocumento").val();
    var txtRegistroDocumentoAcudiente   = $("#txtRegistroDocumentoAcudiente").val();
    var txtRegistroNacimientoAcudiente  = $("#txtRegistroNacimientoAcudiente").val();
    var txtRegistroGeneroAcudiente      = $("#txtRegistroGeneroAcudiente").val();
    var txtRegistroCelularAcudiente     = $("#txtRegistroCelularAcudiente").val();
    var txtRegistroParentescoAcudiente  = $("#txtRegistroParentescoAcudiente").val();
    var txtRegistroPerfil               = $("#txtRegistroPerfil").val();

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

    } else if ($.trim(txtRegistroCelular) == '') {
        toastr.error("Ingrese número celular.");
        $("#txtRegistroCelular").focus();

    } else if ($.trim(txtRegistroTelefono) == '') {
        toastr.error("Ingrese número de teléfono.");
        $("#txtRegistroTelefono").focus();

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
        toastr.error("Ingrese nivel académico .");
        $("#txtRegistroNivel").focus();

   
    } else if ($.trim(txtRegistroGraduado) == '') {
        toastr.error("Seleccione graduado");
        $("#txtRegistroGraduado").focus();


    } else if ($.trim(txtRegistroUltimoA) == '') {
        toastr.error("Ingrese ultimo año aprobado");
        $("#txtRegistroUltimoA").focus();
    
    } else if ($.trim(txtRegistroUltimoNivel) == '') {
        toastr.error("Ingrese ultimo nivel aprobado");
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
   
   } else if ($.trim(txtRegistroOrigen) == '') {
        toastr.error("Seleccione origen entrada.");
        $("#txtRegistroOrigen").focus();

   } else if ($.trim(txtRegistroMedio) == '') {
        toastr.error("Seleccione conocimiento de la oferta .");
        $("#txtRegistroMedio").focus();

   } else if ($.trim(txtRegistroAcudiente) == '') {
        toastr.error("Ingrese nombre del acudiente.");
        $("#txtRegistroAcudiente").focus();
   

   } else if ($.trim(txtRegistroTipoDocumento) == '') {
        toastr.error("Seleccione tipo documento.");
        $("#txtRegistroTipoDocumento").focus();

    } else if ($.trim(txtRegistroDocumentoAcudiente) == '') {
        toastr.error("Seleccione tipo documento.");
        $("#txtRegistroDocumentoAcudiente").focus();

   
   } else if ($.trim(txtRegistroNacimientoAcudiente) == '') {
        toastr.error("Seleccione fecha de nacimiento.");
        $("#txtRegistroNacimientoAcudiente").focus();
      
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
        $.ajax({
            url: "Memin/InscripcionLinea/GuardarInscripcion",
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
                 'txtRegistroUltimoA'               :txtRegistroUltimoA,
                 'txtRegistroUltimoNivel'           :txtRegistroUltimoNivel,   
                 'txtRegistroGraduado'              :txtRegistroGraduado,     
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
                 'txtRegistroPerfil'                :txtRegistroPerfil},
            dataType: "JSON",
            success: function(json) {
   
                if (json.success == true) {
                   mensaje("¡Felicidades!","Tu inscripción ha sido exitosa hemos enviado un email a tu cuenta de correo eléctronica registrada, en la brevedad posible serás contactado por unos de nuestros funcionarios del departamento de admisión para proceder a realizar la matricula", "warning");
                  $("#Registrar-Inscripcion")[0].reset();
                  } else {
                  mensaje("¡Advertencia!", json.mensaje, "warning");
      
                }
            }
        });
    }
}
//fin //función para la actualizacion de la informacion del estudiante


