$(document).ready(function() {
    var docente = $("#docente").val();
    combobox('periodo', 'Botija/Cargadocente/CargarPeriodoCarga?docentes=' + docente, 'Seleccione Periodo...');

    //funcion para listar la carga academica de docente en sesion
    $("#periodo").change(function() {
        Myadenda();
        CargarAcademica();

    });

});

function Myadenda() {
    var docente = $("#docente").val();
    $("#tbl_carga tbody").html('');

    $.ajax({
        url: "Botija/Cargadocente/Myadenda",
        type: "POST",
        data: {
            'docente': docente

        },
        dataType: "JSON",
        success: function(json) {
            if (json.success === true) {

                $("#tbl_adenda tbody").html('<tr><td colspan="4" class="center">Cargado...</td></tr>');
                listacurso = '';
                var j = 1;

                if (json.listacurso.length !== 0) {
                    $.each(json.listacurso, function(key, data) {
                        sede = '<span style=color:#5A5857;font-size:10px;">' + 'SEDE' + '/' + data.nombre_sede + '</span>';
                        if (data.tipo_modulo == 1) {
                            modulo = '<span style=color:#5A5857;font-size:10px;">' + 'MODULO' + '/' + 'ESPEFIFICO' + '</span>';

                        } else {
                            modulo = '<span style=color:#5A5857;font-size:10px;">' + 'MODULO' + '/' + 'TRANSVERSAL' + '</span>';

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

//funcion para la lista de la carga academica del docente en sesion

function CargarAcademica() {
    var docente = $("#docente").val();
    var periodo = $("#periodo").val();

    if ($.trim(periodo) == '') {
        toastr.error("Debe seleccionar el périodo.");
        $("#periodo").focus();

    } else {
        $('.desactivarC').fadeIn(500);
        $("#resultadoCarga").show();
        $.ajax({
            url: "Botija/Cargadocente/listarCarga",
            type: "POST",
            data: { 'docente': docente, 'periodo': periodo },

            dataType: "JSON",
            success: function(json) {
                if (json.success == true) {

                    $('.desactivarC').fadeOut(500);

                    $("#tbl_cargadocente tbody").html('<tr><td colspan="9" class="center">Cargado...</td></tr>');
                    listado = '';
                    var i = 1;

                    if (json.listado.length != 0) {
                        $.each(json.listado, function(key, data) {
                            listado += '<tr>';
                            listado += '<td>' + i + '</td>';
                            listado += '<td>' + data.codigo_curso + '</td>';
                            listado += '<td>' + data.nombre_ambiente + '</td>';
                            listado += '<td>' + data.nombre_sede + '</td>';
                            listado += '<td>' + data.nombre_programa + '</td>';
                            listado += '<td>' + data.nombre_horario + '</td>';
                            listado += '<td>' + data.dia_horario + '</td>';
                            listado += '<td>' + data.nombre_modulo + '</td>';
                            listado += '</tr>';
                            // pensum.push(data.id_modulo);
                            i++;

                        });

                    } else {
                        listado = '<tr><td colspan="9" class="center">Sin resultados</td></tr>';
                    }
                    $("#tbl_cargadocente tbody").html(listado);
                } else {
                    $("#tbl_cargadocente tbody").html('<tr><td colspan="9" style="text-align:center">¡No se encontró carga académica!</td></tr>');
                }
            },
        });
    }
}