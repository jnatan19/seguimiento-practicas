var array_global;
var indice;
$(document).ready(() => {
    buscarPreguntasHechas();
});
function verificar() {
    var array = [];
    var control_externo = true;

    for (var i = 0; i < 147; i++) {
        var primer_barrido = document.getElementsByName('l' + [i]);
        if (primer_barrido.length > 1) {
            var segundo_barrido = primer_barrido; //Es porque hay mas elementos
            var chuleado = false; //variable control
            for (var j = 0; j < segundo_barrido.length; j++) {
                var elemento_interno = segundo_barrido[j];
                if (elemento_interno.checked) {
                    array.push({
                        name_element: elemento_interno.getAttribute('name'),
                        data_title: elemento_interno.getAttribute('data-title'),
                        value: elemento_interno.value
                    });
                    chuleado = true;
                }
            }
            if (!chuleado) {
                var texto = "No elegiste una respuesta para la pregunta: " + elemento_interno.getAttribute('data-title');
                swal({
                    text: texto
                })
                control_externo = false;
                break;
            }
        } else if (primer_barrido.length == 1) {
            if (((primer_barrido[0].value).trim() == "") && ((i >= 2 && i <= 14) || (i >= 143 && i <= 145))) {
                var texto = "No escribiste una respuesta para la pregunta: " + primer_barrido[0].getAttribute('data-title');
                swal({
                    text: texto
                });
                control_externo = false;
                primer_barrido[0].focus = true;
                break;
            } else {
                //solo hay un elemento
                array.push({
                    name_element: primer_barrido[0].getAttribute('name'),
                    data_title: primer_barrido[0].getAttribute('data-title'),
                    value: primer_barrido[0].value
                });
            }
        }
    }

    if (control_externo) {
        array_global = array;
        swal({
            text: "Ha contestado todas las preguntas"
        }).then((value) => {
            toastr.success("Espere mientras se estan guardando las respuestas, sea paciente");
            $(".desactivarC").fadeIn(500);
            indice = 0;
            iniciar_recorrido();
            document.getElementById("toast-container2").setAttribute("class", "toast-top-center visible");
        });
    }
}

function iniciar_recorrido() {
    if (array_global[indice] != null) {
        $("#toast-message").html("guardando " + ((indice / 146) * 100).toFixed(1) + "%");
        setTimeout(() => {
            $.ajax({
                url: "revision/periodica/guardarRespuestas",
                type: "POST",
                data: {
                    'name_elemento': array_global[indice].name_element,
                    'respuesta': array_global[indice].value,
                    'pregunta': array_global[indice].data_title
                },
                dataType: "JSON",
                success: function (response) {
                    if (response.success == true) {
                        indice++;
                        iniciar_recorrido();
                    } else {
                        history.go(0);
                    }
                }
            });
        }, 150);
    } else {
        toastr.success("Se han guardado exitosamente todas las respuestas");
        $(".desactivarC").fadeOut(500);
        document.getElementById("toast-container2").setAttribute("class", "toast-top-center invisible");
    }
}

function buscarPreguntasHechas() {
    $.ajax({
        url: "revision/periodica/buscarPreguntasHechas",
        dataType: "JSON",
        success: function (response) {
            if (response.success == true) {
                llenarLoRespondido(response.datos);
            }
        }
    });
}

function llenarLoRespondido(array) {
    for (var indice = 0; indice < array.length; indice++) {
        var elemento = document.getElementsByName(array[indice].input_name);
        var respuesta = array[indice].respuesta;
        if (elemento.length > 1) {
            for (var indice2 = 0; indice2 < elemento.length; indice2++) {
                var elemento_interno = elemento[indice2];
                if (elemento_interno.getAttribute("value") == respuesta) {
                    elemento_interno.checked = true;
                    break;
                }
            }
        } else {
            if (elemento[0].type != "file") {
                elemento[0].value = respuesta;
            }
        }
    }
}