'use strict';
var style_camera = document.getElementById('style_camera');
var takeAPicture = '';
var video = document.getElementById(config_takeAPicture.VIDEO);
var canvas = document.getElementById(config_takeAPicture.CANVAS);
var errorMsgElement = document.querySelector('span#' + config_takeAPicture.SPAN_ERROR);
var constraints = {
    audio: false,
    video: {
        width: config_takeAPicture.DIMENSIONES.WIDTH,
        height: config_takeAPicture.DIMENSIONES.HEIGHT //cambia el tamaño del video
    }
};
style_camera.innerHTML = "/*.rota-horizontal {transform: scaleX(-1);}*/.contenedor-canvas {width: 230px;height: 300px;overflow: hidden;margin: 10px;position: relative;}.contenedor-canvas>.recortar-canvas {position: absolute;left: -100%;right: -100%;top: -100%;bottom: -100%;margin: auto;min-height: 118px;min-width: 119.5px;}.contenedor-canvas>.recortar-video {position: absolute;left: -100%;right: -100%;top: -100%;bottom: -100%;margin: auto;min-height: 118px;min-width: 119.5px;}.contenedor-canvas:hover {cursor: none}";

//
/*var config_takeAPicture = {
    CANVAS: 'canvas',
    VIDEO: 'video',
    SPAN_ERROR: 'errorMsg',
    DIMENSIONES: {
        WIDTH: 230,
        HEIGHT: 300
    },
    BTN_ABRIR_CAMARA: 'abrir-camara',
    DIV_ABRIR_CAMARA: 'section-foto',
    BTN_CAPTURAR: 'snap',
    BTN_CANCELAR: 'snap_cancelar',
    BTN_CAPTURAR_OTRA: 'tomarotra',
    BTN_OK: 'confirmar',
    MINIATURA:'miniatura_imagen',
    DIV_MINIATURA: 'div_miniatura_imagen',
    INPUT_IMAGE: 'file_image'
}*/

// Acceso a la webcam
async function init() {
    try {
        const stream = await navigator.mediaDevices.getUserMedia(constraints);
        handleSuccess(stream);
    } catch (e) {
        document.getElementById(config_takeAPicture.VIDEO).style.display = 'none';
        document.getElementById(config_takeAPicture.CANVAS).style.display = 'none';
        errorMsgElement.innerHTML = e.toString();
    }
}
// Correcto!
function handleSuccess(stream) {
    window.stream = stream;
    video.srcObject = stream;
}

function openSectionTakeAPicture() { //abrir camara web
    // Load init
    if (getBase64CaptureFinal() == "") {
        init();
    }
    ocultar_miniatura();
    document.getElementById(config_takeAPicture.BTN_ABRIR_CAMARA).style.display = "none";
    document.getElementById(config_takeAPicture.DIV_ABRIR_CAMARA).style.display = "block";
}
// Dibuja la imagen
function tomarFoto() { //antepone el objeto canvas sobre la videocamara para mostrar la imagen 
    var context = canvas.getContext('2d');
    var snap = document.getElementById(config_takeAPicture.BTN_CAPTURAR);
    var snap_CANCEL = document.getElementById(config_takeAPicture.BTN_CANCELAR);
    var tomarotra = document.getElementById(config_takeAPicture.BTN_CAPTURAR_OTRA);
    var confirmar = document.getElementById(config_takeAPicture.BTN_OK);
    snap.style.display = "none";
    snap_CANCEL.style.display = "none";
    tomarotra.style.display = "block";
    confirmar.style.display = "block";
    //context.translate(0, 2 * config_takeAPicture.DIMENSIONES.HEIGHT);
    //context.scale(1, -1);
    context.drawImage(video, 0, 0, config_takeAPicture.DIMENSIONES.WIDTH, config_takeAPicture.DIMENSIONES.HEIGHT); //el tamaño de imagen
    video.srcObject.getTracks()[0].stop();
}

function tomarOtraFoto() { //limpia el canvas y podras ver la videocamara
    deleteBase64Capture();
    var snap = document.getElementById(config_takeAPicture.BTN_CAPTURAR);
    var snap_CANCEL = document.getElementById(config_takeAPicture.BTN_CANCELAR);
    var tomarotra = document.getElementById(config_takeAPicture.BTN_CAPTURAR_OTRA);
    var confirmar = document.getElementById(config_takeAPicture.BTN_OK);
    snap.style.display = "block";
    snap_CANCEL.style.display = "block";
    tomarotra.style.display = "none";
    confirmar.style.display = "none";
    canvas.width = canvas.width;
    init();
}

function FotoOk() { //se usa para guardar la foto
    var imagen = canvas.toDataURL();
    document.getElementById(config_takeAPicture.BTN_ABRIR_CAMARA).style.display = "block";
    document.getElementById(config_takeAPicture.DIV_ABRIR_CAMARA).style.display = "none";
    document.getElementById('imagen_temporal').setAttribute('src', imagen);
    takeAPicture = imagen;
    mostrar_miniatura();
    video.srcObject.getTracks()[0].stop();
}

function cancelarFoto() {
    video.srcObject.getTracks()[0].stop();
    document.getElementById(config_takeAPicture.BTN_ABRIR_CAMARA).style.display = "block";
    document.getElementById(config_takeAPicture.DIV_ABRIR_CAMARA).style.display = "none";
}

function getBase64CaptureFinal() {
    if (takeAPicture.length < 20) {
        takeAPicture = "";
    }
    return takeAPicture;
}

function deleteBase64Capture() {
    document.getElementById(config_takeAPicture.MINIATURA).setAttribute('src', '');

    var snap = document.getElementById(config_takeAPicture.BTN_CAPTURAR);
    var snap_CANCEL = document.getElementById(config_takeAPicture.BTN_CANCELAR);
    var tomarotra = document.getElementById(config_takeAPicture.BTN_CAPTURAR_OTRA);
    var confirmar = document.getElementById(config_takeAPicture.BTN_OK);
    snap.style.display = "block";
    snap_CANCEL.style.display = "block";
    tomarotra.style.display = "none";
    confirmar.style.display = "none";
    canvas.width = canvas.width;
    document.getElementById('imagen_temporal').setAttribute('src', '');
    ocultar_miniatura();
    takeAPicture = '';
}

function mostrar_miniatura() {
    if (getBase64CaptureFinal() != '') {
        document.getElementById(config_takeAPicture.DIV_MINIATURA).style.display = 'block';
        document.getElementById(config_takeAPicture.MINIATURA).setAttribute('width', config_takeAPicture.DIMENSIONES.WIDTH);
        document.getElementById(config_takeAPicture.MINIATURA).setAttribute('height', config_takeAPicture.DIMENSIONES.HEIGHT);
        document.getElementById(config_takeAPicture.MINIATURA).setAttribute('src', getBase64CaptureFinal());
    } else {
        document.getElementById(config_takeAPicture.DIV_MINIATURA).style.display = 'none';
        document.getElementById(config_takeAPicture.MINIATURA).setAttribute('width', '0px');
        document.getElementById(config_takeAPicture.MINIATURA).setAttribute('height', '0px');
    }
}

function ocultar_miniatura() {
    document.getElementById(config_takeAPicture.DIV_MINIATURA).style.display = 'none';
}

function getBase64Image() {
    var retorno = '';
    // Los archivos seleccionados, pueden ser muchos o uno
    var archivos = myElementInput_image.files;
    // Si no hay archivos salimos de la función y quitamos la imagen
    if (!archivos || !archivos.length) {
        retorno = "";
    } else {
        // Ahora tomamos el primer archivo, el cual vamos a previsualizar
        var primerArchivo = archivos[0];
        //console.log(archivos[0]);
        // Lo convertimos a un objeto de tipo objectURL
        var objectURL = URL.createObjectURL(primerArchivo);
        // Y a la fuente de la imagen le ponemos el objectURL
        retorno = objectURL;
    }
    return retorno;
}

var myElementInput_image = document.getElementById(config_takeAPicture.INPUT_IMAGE);

myElementInput_image.addEventListener('change', (event) => {
    if (event) {
        if (getBase64Image() != 'data:,') {
            document.getElementById('imagen_temporal').setAttribute('src', getBase64Image());
            takeAPicture = getBase64Image();
            mostrar_miniatura();
        } else {
            document.getElementById('imagen_temporal').setAttribute('src', '');
        }
    }
});

function openFile() {
    document.getElementById(config_takeAPicture.INPUT_IMAGE).click();
}

document.getElementById('miniatura_imagen').addEventListener('load', (evento) => {
    var un_canvas = document.getElementById('canvas_prueba');
    var imagina = document.getElementById('imagen_temporal');
    un_canvas.width = imagina.width;
    un_canvas.height = imagina.height;
    var contexto_canvas = un_canvas.getContext('2d');
    contexto_canvas.drawImage(imagina, 0, 0, imagina.width, imagina.height);
    document.getElementById('imagen_temporal').setAttribute('src', un_canvas.toDataURL());
    document.getElementById(config_takeAPicture.MINIATURA).setAttribute('src', un_canvas.toDataURL());
    takeAPicture = un_canvas.toDataURL();
})