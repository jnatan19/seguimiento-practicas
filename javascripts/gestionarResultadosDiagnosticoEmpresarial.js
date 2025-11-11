$(document).ready(() => {
    comboboxCasero('#selector_empresa', 'revision/periodica/listarEmpresas', 'Selecciona empresa...');
    //buscarDatos();
});


$("#dos_").click(() => {
    buscarDatos();
});

function buscarDatos() {
    $.ajax({
        url: "revision/periodica/buscarDatos",
        dataType: "JSON",
        success: function (response) {
            if (response.success == true) {
                hacerGrafica(response.datos)
            }else{
                swal({
                    text: "No hay registros para generar resultados",
                    title: "¡Advertencia!"
                })
            }
            
        }
    });
}

function hacerGrafica(array) {
    $("#aqui-entrada").html("");
    for (let s = 0; s < array.length; s++) {
        //console.log(array[s].SI);
        var new_canvas = document.createElement('canvas');
        var new_div = document.createElement('div');
        new_div.className = "col-md-4";
        new_div.setAttribute("name", "prueba");
        document.getElementById('aqui-entrada').appendChild(new_div);
        new_div.appendChild(new_canvas);
        var canvas = new_canvas.getContext("2d");
        var data = {
            labels: ['SI', 'NO', 'EN TRAMITE', 'LE GUSTARIA IMPLEMENTAR'],
            datasets: [
                {
                    label: '',
                    data: [array[s].SI, array[s].NO, array[s].TRAMITE, array[s].IMPLEMENTAR],
                    backgroundColor: [pintar(), pintar(), pintar(), pintar()],
                }
            ]
        };
        var config = {
            type: 'pie',
            data: data,
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        labels: {
                            font: {
                                size: 11
                            }
                        },
                        position: 'top',//left, right, bottom, top
                    },
                    title: {
                        display: true,
                        text: array[s].PREGUNTA
                    }
                }
            },
        };
        var grafica = new Chart(canvas, config);
    }
}



$("#selector_empresa").change(() => {
    var selector_empresa = $.trim($("#selector_empresa").val());
    buscarEmpresa(selector_empresa);
});



$("#buscador_empresa").keyup(() => {
    var buscador_empresa = $.trim($("#buscador_empresa").val());
    buscarPorCoincidencia(buscador_empresa);
});

function buscarPorCoincidencia(buscador_empresa) {
    $("#enlaces_coincidencias").html("");
    if (buscador_empresa != "") {
        $.ajax({
            url: "revision/periodica/buscarPorCoincidencia",
            type: "POST",
            data: {
                'buscador_empresa': buscador_empresa
            },
            dataType: "JSON",
            success: function (response) {
                var string = "";
                if (response.success == true) {
                    for (let indice = 0; indice < response.datos.length; indice++) {
                        var elemento = response.datos[indice];
                        string += '<a class="boton-propio" onclick="duplicarResultado(' + elemento.codigo_usu + ');buscarEmpresa(' + elemento.codigo_usu + ');">' + elemento.nombres_usuario + '</a><br>';
                    }
                }
                $("#enlaces_coincidencias").html(string);
            }
        });
    }
}

function duplicarResultado(id) {
    $("#selector_empresa").val(id);
}

function buscarEmpresa(selector_empresa) {
    if (selector_empresa != "") {
        $.ajax({
            url: "revision/periodica/buscarPreguntasHechas",
            type: "POST",
            data: {
                'selector_empresa': selector_empresa
            },
            dataType: "JSON",
            success: function (response) {
                if (response.success == true) {
                    llenarLoRespondido(response.datos);
                    document.getElementById("pagina").setAttribute("class", "col-md-12");
                } else {
                    toastr.error("No hay resultados");
                    document.getElementById("pagina").setAttribute("class", "col-md-12 hide");
                }
            }
        });
    } else {
        document.getElementById("pagina").setAttribute("class", "col-md-12 hide");
    }
}

function llenarLoRespondido(array) {
    for (var puntero = 0; puntero < array.length; puntero++) {
        var elemento = document.getElementsByName(array[puntero].input_name);
        var respuesta = array[puntero].respuesta;
        elemento[0].innerHTML = respuesta;
    }
}


function pintar() {
    var COLORS = [
        "#4B0082", "#DC143C", "#8B0000", "#C71585", "#FFA07A", "#FF4500", "#FFA500",
        "#F0E68C", "#FF00FF", "#BA55D3", "#800080", "#00FF00", "#00FA9A", "#006400",
        "#556B2F", "#008B8B", "#00FFFF", "#4682B4", "#0000FF", "#000000", "#2F4F4F", "RED"
        /* "aliceblue", "antiquewhite", "aqua", "aquamarine", "azure",
        "beige", "bisque", "black", "blanchedalmond", "blue", "blueviolet",
        "brown", "burlywood", "cadetblue", "chartreuse", "chocolate", "coral", "cornflowerblue",
        "cornsilk", "crimson", "cyan", "darkblue", "darkcyan", "darkgoldenrod",
        "darkgray", "darkgreen", "darkgrey", "darkkhaki", "darkmagenta", "darkolivegreen",
        "darkorange", "darkorchid", "darkred", "darksalmon", "darkseagreen",
        "darkslateblue", "darkslategray", "darkslategrey", "darkturquoise", "darkviolet",
        "deeppink", "deepskyblue", "dimgray", "dimgrey", "dodgerblue", "firebrick",
        "floralwhite", "forestgreen", "fuchsia", "gainsboro", "ghostwhite",
        "gold", "goldenrod", "gray", "green", "greenyellow", "grey",
        "honeydew", "hotpink", "indianred", "indigo", "ivory", "khaki",
        "lavender", "lavenderblush", "lawngreen", "lemonchiffon", "lightblue",
        "lightcoral", "lightcyan", "lightgoldenrodyellow", "lightgray",
        "lightgreen", "lightgrey", "lightpink", "lightsalmon", "lightseagreen", "lightskyblue",
        "lightslategray", "lightslategrey", "lightsteelblue", "lightyellow", "lime", "limegreen",
        "linen", "magenta", "maroon", "mediumaquamarine", "mediumblue", "mediumorchid", "mediumpurple", "mediumseagreen",
        "mediumslateblue", "mediumspringgreen", "mediumturquoise", "mediumvioletred", "midnightblue",
        "mintcream", "mistyrose", "moccasin", "navajowhite", "navy", "oldlace", "olive", "olivedrab",
        "orange", "orangered", "orchid", "palegoldenrod", "palegreen", "paleturquoise", "palevioletred",
        "papayawhip", "peachpuff", "peru", "pink", "plum", "powderblue", "purple",
        "red", "rosybrown", "royalblue", "saddlebrown", "salmon", "sandybrown", "seagreen",
        "seashell", "sienna", "silver", "skyblue", "slateblue", "slategray", "slategrey", "snow",
        "springgreen", "steelblue", "tan", "teal", "thistle", "tomato", "turquoise", "violet",
        "wheat", "white", "whitesmoke", "yellow", "yellowgreen" */
    ];
    var rand = Math.floor(Math.random() * COLORS.length);
    var rValue = COLORS[rand];
    return rValue;
}