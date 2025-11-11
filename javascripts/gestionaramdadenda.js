$(document).ready(function() {
    combobox('txtselectdocente', 'Jirafales/Amdadenda/CargarDocente', 'Seleccione docente...');
    combobox('txtselectdocentecarga', 'Jirafales/Amdadenda/CargarDocente', 'Seleccione docente...');

    $('[data-toggle="tooltip"]').tooltip();

    //funcion para cargar los programas desde el combo horarios   
    $("#txtselectdocente").change(function() {
        $(".desactivarC").fadeIn(500);
        $("#tbl_carga tbody").html('');
        $("#resultado_adenda").hide();
        $(".desactivarC").fadeOut(500);

    });

    $("#txtselectdocentecarga").change(function() {
        $(".desactivarC").fadeIn(500);
        $("#tbl_carga tbody").html('');
        $("#resultado_carga").hide();
        var docente = $("#txtselectdocentecarga").val();
        combobox('txtselectperiodocarga', 'Jirafales/Amdadenda/CargarPeriodoCargaAcademica?docente=' + docente, 'Seleccione périodo...');
        $(".desactivarC").fadeOut(500);

    });

    $("#opcion_adenda").click(function() {
        $("#tbl_adenda tbody").html('');
        $("#resultado_carga").hide();

    });

    $("#opcion_carga").click(function() {

        $("#tbl_carga tbody").html('');
        $("#resultado_adenda").hide();

    });

});

//funcion para los cursos validados por sede, programa y periodo
function CargarAdenda() {
    var txtselectdocente = $("#txtselectdocente").val();
    $("#tbl_carga tbody").html('');
    $("#resultado_adenda").show();
    $("#resultado_carga").hide();

    $.ajax({
        url: "Jirafales/Amdadenda/CargarAdenda",
        type: "POST",
        data: {
            'txtselectdocente': txtselectdocente

        },
        dataType: "JSON",
        success: function(json) {
            if (json.success === true) {

                $("#tbl_adenda tbody").html('<tr><td colspan="4" class="center">Cargado...</td></tr>');
                listacurso = '';
                var j = 1;

                if (json.listacurso.length !== 0) {
                    $.each(json.listacurso, function(key, data) {
                        sede = '<span style=color:red;font-size:10px;">' + 'SEDE' + '/' + data.nombre_sede + '</span>';
                        if (data.tipo_modulo == 1) {
                            modulo = '<span style=color:red;font-size:10px;">' + 'MODULO' + '/' + 'ESPEFIFICO' + '</span>';

                        } else {
                            modulo = '<span style=color:red;font-size:10px;">' + 'MODULO' + '/' + 'TRANSVERSAL' + '</span>';

                        }

                        listacurso += '<tr>';
                        listacurso += '<td>' + j + '</td>';
                        listacurso += '<td>' + data.nombre_docente + ' ' + data.apellido_docente + '</td>';
                        listacurso += '<td>' + data.nombre_modulo + '<br>' + modulo + '</td>';
                        listacurso += '<td>' + data.nombre_programa + '<br>' + sede + '</td>';
                        listacurso += '</tr>';
                        j++;

                    });

                } else {
                    listacurso = '<tr><td colspan="4" class="center">Sin resultados</td></tr>';
                    $("#tbl_adenda tbody").html('');

                }
                $("#tbl_adenda tbody").html(listacurso);

            } else {
                $("#tbl_adenda tbody").html('<tr><td colspan="4" style="text-align:center">¡No se encontró módulos disponibles!</td></tr>');
            }
        },
    });
}

//funcion para la consulta de la carga academica por docente y periodo
function CargaAdemicaDocente() {
    var txtselectdocentecarga = $("#txtselectdocentecarga").val();
    var txtselectperiodocarga = $("#txtselectperiodocarga").val();

    $("#tbl_carga tbody").html('');
    $("#resultado_carga").show();
    $("#resultado_adenda").hide();

    $.ajax({
        url: "Jirafales/Amdadenda/CargaAdemicaDocente",
        type: "POST",
        data: {
            'txtselectdocentecarga': txtselectdocentecarga,
            'txtselectperiodocarga': txtselectperiodocarga,

        },
        dataType: "JSON",
        success: function(json) {
            if (json.success === true) {

                $("#tbl_carga tbody").html('<tr><td colspan="6" class="center">Cargado...</td></tr>');
                listacurso = '';
                var j = 1;
                var suma = 0;

                if (json.listacurso.length !== 0) {
                    $.each(json.listacurso, function(key, data) {

                        programa = '<span style="color:red;font-size:10px">' + data.nombre_programa + '</span>';
                        listacurso += '<tr>';
                        listacurso += '<td>' + j + '</td>';
                        listacurso += '<td>' + data.codigo_curso + '</td>';
                        listacurso += '<td>' + data.nombre_modulo + '<br>' + programa + '</td>';
                        listacurso += '<td>' + data.periodo + '</td>';
                        listacurso += '<td>' + data.nombre_sede + '/' + data.nombre_horario + '/' + data.dia_horario + '</td>';
                        listacurso += '<td>' + data.int_horas_pensum + '</td>';
                        listacurso += '</tr>';
                        j++;
                        suma += parseInt(data.int_horas_pensum);

                    });
                    $("#Thoras").html(suma);

                } else {
                    listacurso = '<tr><td colspan="6" class="center">Sin resultados</td></tr>';
                    $("#tbl_carga tbody").html('');

                }
                $("#tbl_carga tbody").html(listacurso);

            } else {
                $("#tbl_carga tbody").html('<tr><td colspan="6" style="text-align:center">¡No se encontró módulos disponibles!</td></tr>');
            }
        },
    });
}

//funcion para mostrar la consulta de la adenda
function CargarConsulta() {
    var txtselectdocente = $("#txtselectdocente").val();

    if ($.trim(txtselectdocente) == '') {
        toastr.error("Seleccione docente.");
        $("#txtselectdocente").focus();
    } else {
        $(".desactivarC").fadeIn(500);
        $("#resultado").show();
        $("#tbl_adenda").show();
        $("#tbl_carga").hide();

        CargarAdenda();
        $(".desactivarC").fadeOut(500);

    }
}

//funcion para mostrar la consulta de la carga academica

function CargarConsultaCargaAcademica() {
    var txtselectdocentecarga = $("#txtselectdocentecarga").val();
    var txtselectperiodocarga = $("#txtselectperiodocarga").val();

    if ($.trim(txtselectdocentecarga) == '') {
        toastr.error("Seleccione docente.");
        $("#txtselectdocentecarga").focus();

    } else if ($.trim(txtselectperiodocarga) == '') {
        toastr.error("Seleccione périodo.");
        $("#txtselectperiodocarga").focus();

    } else {

        $(".desactivarC").fadeIn(500);
        $("#resultado").show();
        $("#tbl_adenda").hide();
        $("#tbl_carga").show();
        CargaAdemicaDocente();
        $(".desactivarC").fadeOut(500);

    }
}