<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar cadenas de texto-Capturar fotos con la webcam</title>
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet"/>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet"/>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
    <style>
    body{
        margin: 2px;
        padding: 2px;
        max-width: 12000px;
        min-width: 200px;
        max-height: 12000px;
        min-height: 500px;
    }
    </style>
</head>
<body>
    <br><br>
    <button id="abrir-camara" onclick="abrirsectionFoto()">Usar camara</button>
    <section id="section-foto" style="display:none">
      <!--Aquí el video embebido de la webcam -->
      <center>
        <div class="contenedor-canvas">
          <video class="recortar-video" id="video" playsinline autoplay width="230" height="300"></video>
          <span id="errorMsg"></span>
          <canvas class="recortar-canvas" id="canvas" width="230" height="300"></canvas>
        </div>
      </center>
      <!--El elemento canvas -->
      <center>
        <div class="controller">
          <button id="snap" style="background:blue;color:white" onclick="tomarFoto()">Capturar</button>
          <button id="tomarotra" style="display:none" onclick="tomarOtraFoto()">Tomar otra</button>
          <button id="confirmar" style="display:none" onclick="FotoOk()">Ok</button>
        </div>
      </center>
      <!--Botón de captura -->
    </section>
    <style>
      .contenedor-canvas {
        width: 230px;
        height: 300px;
        overflow: hidden;
        margin: 10px;
        position: relative;
      }
      .contenedor-canvas > .recortar-canvas {
        position:absolute;
        left: -100%;
        right: -100%;
        top: -100%;
        bottom: -100%;
        margin: auto;
        min-height: 100%;
        min-width: 100%;
      }
      .contenedor-canvas > .recortar-video {
        position:absolute;
        left: -100%;
        right: -100%;
        top: -100%;
        bottom: -100%;
        margin: auto;
        min-height: 100%;
        min-width: 100%;
      }
    </style>
</body>

<script>
  'use strict';
  const video = document.getElementById('video');
  const canvas = document.getElementById('canvas');
  const errorMsgElement = document.querySelector('span#errorMsg');
  const constraints = {
    audio: false,
    video: {
      width: 230, height: 300//cambia el tamaño del video
    }
  };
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
    var tomarotra = document.getElementById("tomarotra");
    var confirmar = document.getElementById("confirmar");
    snap.style.display="none";
    tomarotra.style="background:red;color:white;display:block";
    confirmar.style="background:green;color:white;display:block";
    context.drawImage(video, 0, 0, 230, 300);//el tamaño de imagen
  }
  function tomarOtraFoto() {//limpia el canvas y podras ver la videocamara
    var snap = document.getElementById("snap");
    var tomarotra = document.getElementById("tomarotra");
    var confirmar = document.getElementById("confirmar");
    snap.style.display="block";
    tomarotra.style="display:none";
    confirmar.style="display:none";
    canvas.width=canvas.width;
  }
  
  function FotoOk() {//se usa para guardar la foto
    var imagen = canvas.toDataURL();
    console.log(imagen);//esta es la imagen que se guarda
    video.srcObject.getTracks()[0].stop();//apagar camara
    document.getElementById('abrir-camara').style.display="block";
    document.getElementById('section-foto').style.display="none";
  }
</script>
</html>