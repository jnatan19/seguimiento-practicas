$(document).ready(function() {

    //funcion para cargar la informacion del plantel educativo
    //funcion para listar la informacion del plantel
    var SesionEstudiante = $("#SesionEstudiante").val();
    var SesionIdentidad = $("#SesionIdentidad").val();
    combobox('Eprograma', 'Chompira/Consultacalificaciones/SelectProgramaInscripcion?SesionIdentidad=' + SesionIdentidad, 'Seleccione Programa');

    $.ajax({
        url: "Nikki/Plantel/ListarPlantel",
        success: function(json) {
            $("#PorDesempeno").html(json.porcentaje_des + '%');
            $("#PorConocimiento").html(json.porcentaje_con + '%');
            $("#PorProducto").html(json.porcentaje_pro + '%');
            $("#SNotaMinima").val(json.plantel_nota_aprobada);
            $("#SNotaMaxima").val(json.plantel_nota_maxima);
            $("#ParDes").html(json.concepto_des);
            $("#ParCon").html(json.concepto_con);
            $("#ParPro").html(json.concepto_pro);
            $("#ObsNotaMinima").html(json.plantel_nota_aprobada);

        }
    });
    InfoInscripcion();

    $("#Eprograma").change(function() {
        var programa = $("#Eprograma").val();
        if (programa.length > 0) {

            $('.desactivarC').fadeIn(500);
            InfoMatricula();
            setTimeout(() => {
                InfoEstudiante();
            }, 500);
            setTimeout(() => {
                InfoCalificaciones();
            }, 700);
            setTimeout(() => {
                InfoPracticas();
            }, 900);
            setTimeout(() => {
                Myplanestudio();
            }, 1100);
        } else {
            $('.desactivarC').fadeIn(500);
            $("#Divinfoestudiante").hide();
            $("#infoNotas").hide();
            $('.desactivarC').fadeOut(500);
        }
    });

});


//informacion de la matricula
function InfoMatricula() {

    var SesionIdentidad = $("#SesionIdentidad").val();
    var Eprograma = $("#Eprograma").val();

    if ($("#Eprograma").val() != '') {


        $.ajax({
            url: "Chompira/Consultacalificaciones/InfoMatricula",
            type: "POST",
            data: {
                'SesionIdentidad': SesionIdentidad,
                'Eprograma': Eprograma,
            },
            dataType: "JSON",

            success: function(json) {


                if (json.success == true) {

                    $("#Eperiodo").html(json.periodo);
                    $("#Ecurso").html(json.curso);
                    $("#Esede").html(json.sede);
                    $("#Ehorario").html(json.horario);
                    $("#Edia").html(json.dia);
                    $("#Sidsede").val(json.idsede);
                    $("#Sidinscripcion").val(json.id_inscripcion);
                    $("#Ematricula").html(json.fmatricula);

                }
            }
        });
    } else {
        toastr.error("¡Seleccione programa!");
    }
}


//funcion para listar los estudiantes para el registro de notas

//funcion cargar encabezado
function InfoEstudiante() {
    var Sidinscripcion = $("#Sidinscripcion").val();
    if ($("#Eprograma").val() != '') {
        $("#Divinfoestudiante").show();
        //$('.desactivarC').fadeIn(500);
        $.ajax({
            url: "Chompira/Consultacalificaciones/InfoEstudiante",
            type: "POST",
            data: {
                'Sidinscripcion': Sidinscripcion,
            },
            dataType: "JSON",

            success: function(json) {
                if (json.success == true) {

                    var foto = json.foto;
                    //console.log(foto);
                    $("#Eidentidad").html(json.identidad);
                    $("#Eapellido").html(json.apellido);
                    $("#Enombre").html(json.nombres);
                    $("#Eemail").html(json.email);
                    $("#Econvenio").html(json.convenio);
                    $("#Efecha").html(json.fecha_inscripcion);
                    document.getElementById('Efoto').src = foto;
                    //$('.desactivarC').fadeOut(500);

                }
            }
        });
    } else {
        $("#Divinfoestudiante").hide();
    }
}

//informacion inscripcion del estudiante
function InfoInscripcion() {
    var SesionEstudiante = $("#SesionEstudiante").val();
    $.ajax({
        url: "Chompira/Consultacalificaciones/InfoInscripcion",
        type: "POST",
        data: {
            'SesionEstudiante': SesionEstudiante,
        },
        dataType: "JSON",

        success: function(json) {
            if (json.success == true) {

                var foto = json.foto;
                //console.log(foto);
                $("#Eidentidad").html(json.identidad);
                $("#Eapellido").html(json.apellido);
                $("#Enombre").html(json.nombres);
                $("#Eemail").html(json.email);
                $("#Econvenio").html(json.convenio);
                $("#Efecha").html(json.fecha_inscripcion);
                document.getElementById('Efoto').src = foto;

            }
        }
    });
}

//funcion listar notas

function InfoCalificaciones() {
    var Sidinscripcion = $("#Sidinscripcion").val();
    var Eprograma = $("#Eprograma").val();
    if ($("#Eprograma").val() != '') {
        $("#infoNotas").show();
        //$('.desactivarC').fadeIn(500);

        $.ajax({
            url: "Chompira/Consultacalificaciones/InfoCalificaciones",
            type: "POST",
            data: {
                'Sidinscripcion': Sidinscripcion,
                'Eprograma': Eprograma
            },

            dataType: "JSON",
            success: function(json) {

                if (json.success == true) {

                    //$('.desactivarC').fadeOut(500);

                    $("#tbl_calificaciones tbody").html('<tr><td colspan="9" style="text-align:center">Cargado...</td></tr>');
                    listado = '';
                    var i = 0;
                    var min = $("#SNotaMinima").val();
                    var acumulador = 0;
                    var promedio = 0;
                    concepto = '';

                    if (json.listado.length != 0) {

                        $.each(json.listado, function(key, data) {
                            i++;
                            var desempeno = data.desempeno;
                            var producto = data.producto;
                            var conocimiento = data.conocimiento;
                            var definitiva = data.definitiva;

                            if (desempeno == null) { desempeno = 0.00 } else { desempeno = data.desempeno };
                            if (producto == null) { producto = 0.00 } else { producto = data.producto };
                            if (conocimiento == null) { conocimiento = 0.00 } else { conocimiento = data.conocimiento };
                            if (definitiva == null) { definitiva = 0.00 } else { definitiva = data.definitiva };

                            listado += '<tr>';
                            listado += '<td>' + i + '</td>';
                            listado += '<td>' + data.codigo_curso + '</td>';
                            listado += '<td>' + data.apellido_docente + ' ' + data.nombre_docente + '</td>';
                            listado += '<td>' + data.periodo + '</td>';
                            listado += '<td>' + data.nombre_modulo + '</td>';
                            listado += '<td><center>' + conocimiento + '</center></td>';
                            listado += '<td><center>' + desempeno + '</center></td>';
                            listado += '<td><center>' + producto + '</center></td>';

                            if (definitiva >= min) {
                                listado += '<td style="color:black; font-size:15px"><center>' + definitiva + '<br>' + '<span style="font-size:9px;">Aprobado</span>' + '</center></td>';

                            } else {

                                listado += '<td style="color:red; font-size:15px"><center>' + definitiva + '<br>' + '<span style="font-size:9px;">Reprobado</span>' + '</center></td>';

                            }

                            acumulador = acumulador + parseFloat(definitiva);
                            listado += '</tr>';

                            //  pensum.push(data.id_modulo);

                        });

                        promedio = acumulador / i;
                        if (promedio >= min) {
                            $("#promedio").attr('style', 'color:black', 'font-size:14px');
                            $("#Promedio").html(promedio.toFixed(2));
                        } else {
                            $("#promedio").attr('style', 'color:red', 'font-size:14px');
                            $("#Promedio").html(promedio.toFixed(2));
                        }


                        $("#Nmoduloevaluados").html(i);

                    } else {
                        listado = '<tr><td colspan="9" class="text-center">¡No se encontraron notas registradas!</td></tr>';
                    }
                    $("#tbl_calificaciones tbody").html(listado);


                    ///informacion del programa academica

                } else {
                    $("#tbl_calificaciones tbody").html('<tr><td colspan="9" style="text-align:center">¡No se encontraron notas registradas!</td></tr>');
                }

                /* InfoPracticas();
                Myplanestudio(); */
            },

        });



    } else {
        $("#infoNotas").hide();
    }

}
//funcion para cargar el plan de estudio del estudiante

function Myplanestudio() {
    var Eprograma = $("#Eprograma").val();
    var Sidsede = $("#Sidsede").val();

    $.ajax({
        url: "Chompira/Consultacalificaciones/Myplanestudio",
        type: "POST",
        data: {
            'Eprograma': Eprograma,
            'Sidsede': Sidsede,
        },
        dataType: "JSON",
        success: function(json) {
            if (json.success == true) {

                $("#Myplanestudio tbody").html('<tr><td colspan="3" class="center">Cargado...</td></tr>');
                var i = 1;
                lista = '';

                if (json.lista.length != 0) {
                    $.each(json.lista, function(key, data) {
                        lista += '<tr style="font-size:12px;">';
                        lista += '<td>' + data.nombre_modulo + '</td>';
                        lista += '<td>' + data.int_horas_pensum + '</td>';
                        lista += '</tr>';
                    });

                } else {
                    lista = '<tr><td colspan="3" class="text-center">No hay módulos</td></tr>';
                }
                $("#Myplanestudio tbody").html(lista);
                $('.desactivarC').fadeOut(500);
                CompararModulos();
            } else {
                $("#Myplanestudio tbody").html('<tr><td colspan="3" style="text-align:center">¡No se encontró módulos!</td></tr>');
            }
        },

    });

}
//funcion para comparar plan de estudio
function CompararModulos() {

    $('#tbl_calificaciones tbody tr').each(function() {
        var id = $(this).find('td').eq(4).text();
        $('#Myplanestudio tbody tr').each(function() {
            var idas = $(this).find('td').eq(0).text();
            if (id == idas) {
                $(this).css({ "background-color": "#7FB3D5" });

            }

        });

    });

}

//funcion para la informacion de practicas()
function InfoPracticas() {
    var Eprograma = $("#Eprograma").val();
    var Sidsede = $("#Sidsede").val();

    $.ajax({
        url: "Chompira/Consultacalificaciones/InfoPrograma?Infoprograma=" + Eprograma + "&Infosede=" + Sidsede,
        type: "GET",
        data: {},
        dataType: "JSON",

        success: function(json) {

            if (json.success == true) {

                $("#Pmeses").html(json.numero_meses);
                $("#Practica").html(json.realiza_practica);
                $("#Pseminario").html(json.cantidad_seminario);
                $("#Pdiplomado").html(json.realiza_diplomado);
                $("#Pdiplomado").html(json.realiza_diplomado);

                ///informacion para practicas ////
                var moduloevaluados = parseInt($("#Nmoduloevaluados").html());
                var Practica = $("#Practica").html();
                var meses = parseInt($("#Pmeses").html());
                var modulosporevaluar = 0;
                var Nmoduloporevaluarpractica = 0;
                var Nmoduloporevaluardiplomado = 0;

                modulosporevaluar = meses - moduloevaluados;
                $("#Nmoduloporevaluar").html(modulosporevaluar);
                $("#Nmodulopractica").html(json.cantidad_practica);

                if (Practica == 'si') {
                    $("#Rpractica").show();
                    $("#Nmoduloevaluadopractica").html(moduloevaluados);
                    var Nmodulopractica = parseInt($("#Nmodulopractica").html());
                    Nmoduloporevaluarpractica = Nmodulopractica - moduloevaluados;
                    $("#Nmoduloporevaluarpractica").html(Nmoduloporevaluarpractica);
                    $("#Nmodulodiplomado").html(json.cantidad_diplomado);
                    $("#Nmoduloevaluardiplomado").html(moduloevaluados);
                    var Nmodulodiplomado = parseInt($("#Nmodulodiplomado").html());
                    Nmoduloporevaluardiplomado = Nmodulodiplomado - moduloevaluados;
                    $("#Nmoduloporevaluardipolmado").html(Nmoduloporevaluardiplomado);

                } else {
                    $("#Rpractica").hide();
                }

            }
        }
    });


}