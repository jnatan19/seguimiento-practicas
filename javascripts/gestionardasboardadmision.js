$(document).ready(function () {
    combobox('filtroperiodo', 'Rocky/Dashadmision/CargarPeriodoMatricula', 'Seleccione périodo');
    ContarInscritosHoy();
    ContarMatriculasHoy();
    Totalinscrito();
    Totalmatricula();
    MatriculasAgrupadaSede();
    PoblacionSede();

    //funcion consulta agrupada de matriculas 
    $("#filtroperiodo").change(function () {
        var filtroperiodo = $("#filtroperiodo").val();
        if (filtroperiodo != "") {
            $(".desactivarC").fadeIn(500);
            $.ajax({
                url: "Rocky/Dashadmision/MatriculasAgrupadaSedePeriodo",
                type: "POST",
                data: {
                    'filtroperiodo': filtroperiodo,
                },
                dataType: "JSON",
                success: function (json) {
                    if (json.success == true) {

                        $("#tbl_matricula_agrupadas tbody").html('<tr><td colspan="4" class="center">Cargado...</td></tr>');
                        agrupado = '';
                        var i = 1,
                            tot = 0;

                        if (json.length != 0) {
                            hacerGraficaPeriodo(json.agrupado, "1");
                            $.each(json.agrupado, function (key, data) {
                                agrupado += '<tr>';
                                agrupado += '<td>' + i + '</td>';
                                agrupado += '<td>' + data.nombre_sede + '</td>';
                                agrupado += '<td>' + data.nombre_programa + '</td>';
                                agrupado += '<td>' + data.periodo + '</td>';
                                agrupado += '<td>' + data.totalprograma + '</td>';
                                agrupado += '</tr>';
                                //  pensum.push(data.id_modulo);
                                i++;
                                tot += parseInt(data.totalprograma);
                            });

                        } else {
                            agrupado = '<tr><td colspan="4" class="center">Sin resultados</td></tr>';
                        }

                        $("#tbl_matricula_agrupadas tbody").html(agrupado);
                        $("#tot").html(tot);

                        $(".desactivarC").fadeOut(500);

                    } else {

                        $("#tbl_matricula_agrupadas tbody").html('<tr><td colspan="4" style="text-align:center">¡No se encontraron estudiantes matriculados!</td></tr>');

                    }
                },
            });
        } else {
            MatriculasAgrupadaSede();

        }


    });

});

function hacerGraficaPeriodo(Array, cant) {
    $("#aqui-entrada2").html("");
    var new_canvas = document.createElement('canvas');
    document.getElementById('aqui-entrada2').appendChild(new_canvas);
    var canvas = new_canvas.getContext("2d");
    var array_labels = [];
    var array_data = [];
    var array_color = [];
    var periodo = "";
    for (var i = 0; i < Array.length; i++) {
        var element = Array[i];
        array_labels.push(element.codigo_programa);
        array_data.push(element.totalprograma);
        array_color.push(pintar());
        if (cant == "-1") {
            periodo = "todos los periodos"
        }
        if (cant == "1") {
            periodo = "total por periodo " + element.periodo;
        }
    }
    var data = {
        labels: array_labels,
        datasets: [
            {
                label: '',
                data: array_data,
                backgroundColor: array_color,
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
                    text: "Grafico de programas " + periodo
                }
            }
        },
    };
    var grafica = new Chart(canvas, config);
}

function hacerGrafica(Array) {

    $("#aqui-entrada").html("");
    var new_canvas = document.createElement('canvas');
    document.getElementById('aqui-entrada').appendChild(new_canvas);
    var canvas = new_canvas.getContext("2d");
    var array_labels = [];
    var array_data = [];
    var array_color = [];
    for (var i = 0; i < Array.length; i++) {
        var element = Array[i];
        array_labels.push(element.nombre_sede);
        array_data.push(element.totalprograma)
        array_color.push(pintar())
    }
    var data = {
        labels: array_labels,
        datasets: [
            {
                label: '',
                data: array_data,
                backgroundColor: array_color,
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
                    text: "Grafico total por sede"
                }
            }
        },
    };
    var grafica = new Chart(canvas, config);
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

// función para contar las inscripciones hoy
function ContarInscritosHoy() {
    var fecha = $("#fecha").val();

    $.ajax({
        url: "Rocky/Dashadmision/ContarInscritosHoy",
        type: "POST",
        data: {
            'fecha': fecha,
        },
        dataType: "JSON",
        success: function (json) {
            if (json.success == true) {
                var l = json.total;

                $("#Totalinscritos").html(json.total);

            }
        }
    });

}

function ContarMatriculasHoy() {
    var fecha = $("#fecha").val();

    $.ajax({
        url: "Rocky/Dashadmision/ContarMatriculasHoy",
        type: "POST",
        data: {
            'fecha': fecha,
        },
        dataType: "JSON",
        success: function (json) {
            if (json.success == true) {
                $("#Totalmatricula").html(json.total);

            }
        }
    });
}

function Totalinscrito() {
    var fecha = $("#fecha").val();

    $.ajax({
        url: "Rocky/Dashadmision/Totalinscrito",
        type: "POST",
        data: {
            'fecha': fecha,
        },
        dataType: "JSON",
        success: function (json) {
            if (json.success == true) {

                $("#TotalI").html(json.total);
            } else {

                $("#TotalI").html(json.total);
            }

        }
    });

}

function Totalmatricula() {
    var fecha = $("#fecha").val();

    $.ajax({
        url: "Rocky/Dashadmision/Totalmatricula",
        type: "POST",
        data: {
            'fecha': fecha,
        },
        dataType: "JSON",
        success: function (json) {
            if (json.success == true) {
                $("#TotalM").html(json.totales);

            } else {

                $("#TotalM").html(json.totales);
            }

        }
    });
}

//funcion consulta agrupada de matriculas 
function MatriculasAgrupadaSede() {
    $("#filtroperiodo").val('');
    $("#tbl_matricula_agrupadas tbody").html('');
    $(".desactivarC").fadeIn(500);
    $.ajax({
        url: "Rocky/Dashadmision/MatriculasAgrupadaSede",
        dataType: "JSON",
        success: function (json) {
            if (json.success == true) {

                $("#tbl_matricula_agrupadas tbody").html('<tr><td colspan="4" class="center">Cargado...</td></tr>');
                agrupado = '';
                var i = 1,
                    tot = 0;

                if (json.length != 0) {
                    hacerGraficaPeriodo(json.agrupado, "-1");
                    $.each(json.agrupado, function (key, data) {
                        agrupado += '<tr>';
                        agrupado += '<td>' + i + '</td>';
                        agrupado += '<td>' + data.nombre_sede + '</td>';
                        agrupado += '<td>' + data.nombre_programa + '</td>';
                        agrupado += '<td>' + data.periodo + '</td>';
                        agrupado += '<td>' + data.totalprograma + '</td>';
                        agrupado += '</tr>';
                        //  pensum.push(data.id_modulo);
                        i++;
                        tot += parseInt(data.totalprograma);
                    });

                } else {
                    agrupado = '<tr><td colspan="4" class="center">Sin resultados</td></tr>';
                }

                $("#tbl_matricula_agrupadas tbody").html(agrupado);
                $("#tot").html(tot);
                $(".desactivarC").fadeOut(500);

            } else {

                $("#tbl_matricula_agrupadas tbody").html('<tr><td colspan="4" style="text-align:center">¡No se encontraron estudiantes matriculados!</td></tr>');

            }
        },
    });
}
//funcion para la poblacion de las sedes

function PoblacionSede() {
    $("#tbl_poblacion_sede tbody").html('');

    $.ajax({
        url: "Rocky/Dashadmision/PoblacionSede",
        dataType: "JSON",
        success: function (json) {
            if (json.success == true) {

                $("#tbl_poblacion_sede tbody").html('<tr><td colspan="3" class="center">Cargado...</td></tr>');
                agrupado = '';
                var i = 1,
                    tot = 0;

                if (json.length != 0) {
                    hacerGrafica(json.agrupado);
                    $.each(json.agrupado, function (key, data) {
                        agrupado += '<tr>';
                        agrupado += '<td>' + i + '</td>';
                        agrupado += '<td>' + data.nombre_sede + '</td>';
                        agrupado += '<td>' + data.totalprograma + '</td>';
                        agrupado += '</tr>';
                        //  pensum.push(data.id_modulo);
                        i++;
                        tot += parseInt(data.totalprograma);
                    });

                } else {
                    agrupado = '<tr><td colspan="3" class="center">Sin resultados</td></tr>';
                }

                $("#tbl_poblacion_sede tbody").html(agrupado);
                $("#totsede").html(tot);

            } else {

                $("#tbl_poblacion_sede tbody").html('<tr><td colspan="3" style="text-align:center">¡No se encontraron estudiantes matriculados!</td></tr>');

            }
        },
    });
}

function getRandomColor() {
    var letters = "0123456789ABCDEF".split("");
    var color = "#";
    for (var i = 0; i < 6; i++) {
        color += letters[Math.floor(Math.random() * 16)];
    }
    return color;
}

function grafico() {

    var ctx = document.getElementById('GraficoMatricula').getContext('2d');
    var myChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Red', 'Blue', 'Yellow', 'Green', 'Purple', 'Orange'],
            datasets: [{
                label: '# of Votes',
                data: [12, 19, 3, 5, 2, 3],

                backgroundColor: [
                    getRandomColor(), getRandomColor(), getRandomColor(), getRandomColor()
                ],

            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

}