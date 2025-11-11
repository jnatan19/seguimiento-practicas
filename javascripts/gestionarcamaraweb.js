
 'use strict';
  const video = document.getElementById('video');
  const canvas = document.getElementById('canvas');
  const errorMsgElement = document.querySelector('span#errorMsg');
  const constraints = { audio: false,
               video: { width: 230, height:300}};//cambia el tamaño del video

                        
   function abrirsectionFoto() {//abrir camara web
    // Acceso a la webcam
    async function init() {
      try{
        const stream = await navigator.mediaDevices.getUserMedia(constraints);
        handleSuccess(stream);
      } catch (e) {
        errorMsgElement.innerHTML = e.toString();
      }
    }
    // Correcto!
  
   

    function handleSuccess(stream) {
      window.stream = stream;
      video.srcObject = stream;
    }
    // Load init
    init();
    document.getElementById('abrir-camara').style.display="none";
    document.getElementById('section-foto').style.display="block";
  }
  // Dibuja la imagen
  

  function tomarFoto() {//antepone el objeto canvas sobre la videocamara para mostrar la imagen 
    var context = canvas.getContext('2d');
    var snap = document.getElementById("snap");
    var tomarotra = document.getElementById("tomarotra-confirmar");
    var imagen    = canvas.toDataURL();

    snap.style.display="none";
    tomarotra.style="display:block";
    context.drawImage(video, 0, 0, 230, 300);//el tamaño de imagen
  }


  function tomarOtraFoto() {//limpia el canvas y podras ver la videocamara
    var snap = document.getElementById("snap");
    var tomarotra = document.getElementById("tomarotra-confirmar");
    snap.style.display="block";
    tomarotra.style="display:none";
    canvas.width=canvas.width;
  }
  
  
/*  function FotoOk() {//se usa para guardar la foto
    var imagen = canvas.toDataURL();
    console.log(imagen);//esta es la imagen que se guarda
    video.srcObject.getTracks()[0].stop();//apagar camara
    document.getElementById('abrir-camara').style.display="block";
    document.getElementById('section-foto').style.display="none";
   


  }*/


// función para el registro de sedes
function FotoOk() {
    var imagen               = canvas.toDataURL();
    //var Foto                 =$("#Foto").val(imagen);
    var Fid_inscripcion      =$("#Fid_inscripcion").val();
  
       //   console.log(imagen);//esta es la imagen que se guarda
    video.srcObject.getTracks()[0].stop();//apagar camara
    document.getElementById('abrir-camara').style.display="block";
    document.getElementById('section-foto').style.display="none";

    $.ajax({
            url: "Marge/Inscripcion/GuardarFoto",
            type: "POST",
            data: {
                'Foto':imagen,
                'Fid_inscripcion':Fid_inscripcion             
               },

            dataType: "JSON",
            success: function(json) {
                if (json.success == true) {
                    toastr.success("¡Imagen registrada!");
                    $("#ModalCamara").modal("hide");
                    BusquedaEstudiantes();
                } else {
              swal("¡Advertencia!", json.mensaje, "error");
         
          }
        }
     });
  }
  function BusquedaEstudiantes() {
    var consulta;
    $("#buscar").focus();
     $("buscarMatricula").val('');
    consulta = $("#buscar").val();

    if (consulta.length == 0) {
        $("#resultado").empty();
    } else {
        $.ajax({
            type: "POST",
            url: 'developer/Models/BusquedaEstudiantes.php',
            data: "b=" + consulta,
            dataType: "html",

            error: function() { alert("error petición ajax"); },
            success: function(data) {
                $("#resultado").show();
                $("#NuevaInscripcion").hide();
                $("#resultado").empty();
                $("#resultado").append(data).fadeIn(5000);
                $('#EditarInscripcion').hide();
                       

              }

        });
    }
}
