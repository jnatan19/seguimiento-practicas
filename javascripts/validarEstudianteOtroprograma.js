//funcion para hallar  si hay estudiantes de otros programas

function HallarEstudiantesOtrosPrograma() {
    var curso = $("#curso").val();
    $('#tbl_otros_programa tbody').html('');

    $.ajax({
        url: "GranPa/Amdcurso/HallarEstudiantesOtrosPrograma",
        type: "POST",
        data: {
            'curso': curso
        },
        dataType: "JSON",
        success: function(json) {
            if (json.success == true) {
                $("#tbl_otros_programas").show();

                $("#tbl_otros_programas tbody").html('<tr><td colspan="3" class="center">Cargado...</td></tr>');
                var lista = '';
                var id_curso_cambio = 0;
                var vermodulo = '';
                var reiniciar = ''

                // identitificar que modulos estan programados en periodo anteriores

                if (json.lista.length != 0) {

                    $.each(json.lista, function(key, data) {

                        vermodulo = '<button title = "Click para ver mòdulos en comùn"  class = "btn btn-sm btn-primary fa fa-check" data - toggle = "modal"  onClick = "TraerPensumOtroPrograma(' + data.id_programa_inscripcionfk + ')"></button>';

                        lista += '<tr>';
                        lista += '<td>' + data.id_programa_inscripcionfk + '</td>';
                        lista += '<td>' + data.nombre_programa + '</td>';
                        lista += '<td>' + vermodulo + '</td>';

                        lista += '</tr>';
                    });
                    $("#NovedadesCurso").html('Tenga en cuenta si el curso contiene estudiantes de otros programas acadèmicos asignar un mòdulo en comùn para evitar cruces en las asignaciones, consulte los mòdulos en comùn del curso con otros programas')
                    $("#OtroPrograma").val(1);
                    $("#btnActivarModulos").hide();

                } else {
                    lista = '<tr><td colspan="3" class="center">!No se encontro!</td></tr>';

                }
                $("#tbl_otros_programas tbody").html(lista);

            } else {
                $("#tbl_otros_programas tbody").html('<tr><td colspan="3" style="text-align:center">' + json.mensaje + '</td></tr>');
                $("#campocomun").val("0");
                $("#NovedadesCurso").html('¡No se encontraron novedades en el curso¡, presione clic sobre el botòn activar asignaciòn de mòdulos para iniciar.');
                $("#tbl_otros_programas").hide();
                $("#OtroPrograma").val(0);
                $("#btnActivarModulos").show();

            }
        },
    });
}

function TraerPensumOtroPrograma(programas, sedes) {
    var programa = programas
    var sede = sedes
    CargarModulosPorProgramar();
    $(".desactivarC").fadeIn(500);
    $('#tbl_pensum_otro_programa tbody').html('');
    $.ajax({
        url: "GranPa/Amdcurso/VerPensumOtroPrograma?programa=" + programa,
        type: "GET",
        data: {},
        dataType: "JSON",
        success: function(json) {
            if (json.success == true) {

                $("#tbl_pensum_otro_programa tbody").html('<tr><td colspan="2" class="center">Cargado...</td></tr>');
                var lista = '';

                if (json.lista.length != 0) {

                    $.each(json.lista, function(key, data) {

                        lista += '<tr>';
                        lista += '<td>' + data.id_pensum_modulofk + '</td>';
                        lista += '<td>' + data.nombre_modulo + '</td>';
                        lista += '</tr>';
                    });

                } else {
                    lista = '<tr><td colspan="2" class="center">!No se encontro!</td></tr>';

                }
                $("#tbl_pensum_otro_programa tbody").html(lista);

                $('#tbl_pensum_otro_programa tbody tr').each(function() {
                    var idp = $(this).find('td').eq(0).text();

                    $('#tbl_modulos_por_programar tbody tr').each(function() {
                        if (idp == $(this).find('td').eq(0).text()) {
                            $(this).css({ "background-color": "#7FB3D5" });

                        }

                    });

                });

                let j = 1;
                $('#tbl_modulos_por_programar tbody tr').each(function() {
                    var color = $(this).css('background-color');
                    //var boton = $(this).find('button').eq(6);
                    if (color == 'rgb(127, 179, 213)') {
                        $('#btncarga' + j).removeAttr('disabled');
                    }
                    j++;
                });

                $(".desactivarC").fadeOut(500);
            } else {
                $("#tbl_pensum_otro_programa tbody").html('<tr><td colspan="2" style="text-align:center">' + json.mensaje + '</td></tr>');
            }
        },
    });

}

//funcion para comprobar so existe un modulo en comun en  caso sei el curso tiene estudiantes en otros curso
function validarModuloComun(modulo) {

    var OtroPrograma = $("#OtroPrograma").val();

    if (OtroPrograma == 1) {

        $('#tbl_otros_programas tbody tr').each(function() {
            var programa = $(this).find('td').eq(0).text();

            $.ajax({
                type: "GET",
                url: "GranPa/Amdcurso/ValidarModuloComun?Omodulo=" + modulo + '&Oprograma=' + programa,

                dataType: "JSON",
                success: function(json) {
                    if (json.success == true) {
                        $("#ModuloComunEncontrado").val('1'); //pase verdadero
                    }
                    if (json.success == false) {
                        $("#ModuloComunEncontrado").val('2'); //pase falso
                    }

                }
            });

        });
    }

}