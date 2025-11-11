$(document).ready(function () {
    var docente = $("#Dadocente").val();
    combobox('Daperiodo', 'Botija/Cargadocente/CargarPeriodoCarga?docentes=' + docente, 'Seleccione Periodo...');

    $("#resultado").hide();

});

$("#Daperiodo").change(function () {
    var docentes = $("#Dadocente").val();
    var periodos = $("#Daperiodo").val();
    combobox('Dacurso', 'Botija/Cargadocente/CargarCursosNotas?docentes=' + docentes + '&periodos=' + periodos, 'Seleccione Grupo...');
    //combobox('Damodulo', '', 'Seleccione Modulo...');
    combobox('Dacurso', '', 'Seleccione ...');
    $("#resultado").hide();
});

$("#Dacurso").change(function () {
    $("#resultado").hide();
    var Daperiodo = $("#Daperiodo").val();
    var Dacurso = $("#Dacurso").val();
    // estamos aqui
    if (Daperiodo != '' && Dacurso != '') {
        Encabezado();
        verificar_nuevos_para_la_fecha();
        $("#resultado").show();
    } else {
        toastr.error("Seleccione los parametros");
    }
});


/* $("#Damodulo").change(() => {
    $("#resultado").hide();
    var Dadocente = $("#Dadocente").val();
    var Daperiodo = $("#Daperiodo").val();
    var Dacurso = $("#Dacurso").val();
    var Damodulo = $("#Damodulo").val();
    // estamos aqui
    if (Daperiodo != '' && Dacurso != '' && Damodulo != '') {
        Encabezado();
        verificar_nuevos_para_la_fecha();
        $("#resultado").show();
    } else {
        toastr.error("Seleccione los parametros");
    }
}); */


//funcion para listar los estudiantes para el registro de notas

//funcion cargar el contador
function ContarRegistros() {
    var Dadocente = $("#Dadocente").val();
    var Daperiodo = $("#Daperiodo").val();
    var Dacurso = $("#Dacurso").val();
    var Damodulo = $("#Damodulo").val();
    var Dafecha = $("#Dafecha").val();
    if (Damodulo > 0 && Daperiodo > 0 && Dacurso > 0 && Damodulo > 0 && Dafecha > 0) {
        $.ajax({
            url: "Botija/Cargadocente/ContadorRegistroAsistencia",
            type: "POST",
            data: {
                'Dadocente': Dadocente,
                'Daperiodo': Daperiodo,
                'Dacurso': Dacurso,
                'Damodulo': Damodulo,
                'Dafecha': Dafecha,
            },
            dataType: "JSON",
            success: function (json) {
                if (json.success == true) {
                    $("#Sacantidad").val(json.cantidad);
                }
            }
        });
    }
}

function Encabezado() {
    var Dadocente = $("#Dadocente").val();
    var Daperiodo = $("#Daperiodo").val();
    var Dacurso = $("#Dacurso").val();
    if (Daperiodo > 0 && Dacurso > 0) {

        $('.desactivarC').fadeIn(500);
        $("#resultado").show();

        $.ajax({
            url: "Botija/Cargadocente/CargarEncabezadoAsistencia",
            type: "POST",
            data: {
                'Dadocente': Dadocente,
                'Daperiodo': Daperiodo,
                'Dacurso': Dacurso
            },
            dataType: "JSON",

            success: function (json) {
                $('.desactivarC').fadeOut(500);

                if (json.success == true) {
                    horario = '<span style="color:#5A5857; font-size:10px;">' + json.nombre_sede + '/' + json.nombre_horario + '/ ' + json.dia_horario + '</span>';
                    fecha = '<span style="color:#5A5857; font-size:10px;">' + json.fechainicio + '/' + json.fechafin + '</span>';
                    modulo = '<span style="color:#5A5857; font-size:10px;">' + json.nombre_modulo + '</span>';

                    $(".Acurso").html(json.codigo_curso);
                    $(".Aperiodo").html(json.periodo);
                    $(".Aprograma").html(json.nombre_programa);
                    $(".Adocente").html(json.nombre_docente + ' ' + json.apellido_docente);
                    $(".Ahasta").html('<span>' + json.fechainicio + '</span><span>' + json.fechafin + '</span>');
                    $(".Amodulo").html(json.nombre_modulo);

                }
            }
        });
    }

}

//funcion listar notas

function verificar_nuevos_para_la_fecha() {

    var Dadocente = $("#Dadocente").val();
    var Daperiodo = $("#Daperiodo").val();
    var Dacurso = $("#Dacurso").val();
    var Damodulo = $("#Damodulo").val();
    var Dafecha = $("#Dafecha").val();

    $('.desactivarC').fadeIn(500);
    $("#resultado").show();
    $.ajax({
        url: "Botija/Cargadocente/verificar_nuevos_para_la_fecha",
        type: "POST",
        data: {
            'docente': Dadocente,
            'periodo': Daperiodo,
            'curso': Dacurso,
            'modulo': Damodulo,
            'fecha': Dafecha
        },

        dataType: "JSON",
        success: function (json) {
            if (json.success) {
                listarAsistencias();
                $('.desactivarC').fadeOut(500);
            } else {
                toastr.error("Error inesperado verificar_nuevos_para_la_fecha");
            }
        }

    });
}

function cambiarImpresion(parametro) {
    $("#btn_impresion_pdf").attr('onclick', `imprimirPdf(${parametro}, this)`);
}

function listarAsistencias() {
    var Dadocente = $("#Dadocente").val();
    var Daperiodo = $("#Daperiodo").val();
    var Dacurso = $("#Dacurso").val();
    var Damodulo = $("#Damodulo").val();
    var Dafecha = $("#Dafecha").val();

    $("#resultado").show();
    $.ajax({
        url: "Botija/Cargadocente/listarAsistencias",
        type: "POST",
        data: {
            'docente': Dadocente,
            'periodo': Daperiodo,
            'curso': Dacurso,
            'modulo': Damodulo,
            'fecha': Dafecha
        },

        dataType: "JSON",
        success: function (json) {
            if (json.success == true) {
                $("#tbl_listaestudiantes thead").html(json.cabecera_tabla_vista);
                $("#tbl_listaestudiantes tbody").html(json.cuerpo_tabla_vista);
                $(".t_e").html(json.total_estudiantes);
            } else {
                $("#tbl_listaestudiantes thead").html(`
                <tr><th class="text-center">#</th><th>P. APELLIDO</th><th>S. APELLIDO</th><th>P. NOMBRE</th><th>S. NOMBRE</th><th>COLEGIO</th><th>ASISTENCIAS</th></tr>
                `);
                $("#tbl_listaestudiantes tbody").html('<tr><td colspan="100%" style="text-align:center">¡No se encontró carga académica!</td></tr>');
            }
        },

    });
    setTimeout(() => {
        listarAsistenciasTOTAL();
    }, 1000);

}

function listarAsistenciasTOTAL() {
    var Dadocente = $("#Dadocente").val();
    var Daperiodo = $("#Daperiodo").val();
    var Dacurso = $("#Dacurso").val();
    var Damodulo = $("#Damodulo").val();

    $("#resultado").show();
    $.ajax({
        url: "Botija/Cargadocente/listarAsistenciasTOTAL",
        type: "POST",
        data: {
            'docente': Dadocente,
            'periodo': Daperiodo,
            'curso': Dacurso,
            'modulo': Damodulo
        },

        dataType: "JSON",
        success: function (json) {
            if (json.success == true) {

                $("#tbl_listaestudiantes_totalAsistencais tbody").html('<tr><td colspan="100%" class="center">Cargado...</td></tr>');
                listado = '';
                var i = 1;

                if (json.listado.length != 0) {
                    var t_asistencias = 0;
                    var t_inasistencias = 0;
                    $.each(json.listado, function (key, data) {
                        t_asistencias = t_asistencias + parseInt(data.asistencia);
                        t_inasistencias = t_inasistencias + parseInt(data.inasistencia);
                        listado += '<tr>';
                        listado += '<td>' + i + '</td>';
                        listado += '<td>' + data.identificacion + '</td>';
                        listado += '<td>' + data.apellido_estudiante + ' ' + data.apellido_dos_estudiante + ' ' + data.nombre_estudiante + ' ' + data.nombre_dos_estudiante + '</td>';
                        listado += '<td>' + data.abreviatura_colegio + '</td>';
                        listado += '<td>' + data.asistencia + '</td>';
                        listado += '<td>' + data.inasistencia + '</td>';
                        listado += '</tr>';
                        i++;
                    });
                    listado += `
                    <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td><b style="font-size:16px;">${t_asistencias}</b></td>
                    <td><b style="font-size:16px;">${t_inasistencias}</b></td>
                    </tr>
                    `;


                } else {
                    listado = '<tr><td colspan="100%" class="text-center">Sin resultados</td></tr>';
                }
                $("#tbl_listaestudiantes_totalAsistencais tbody").html(listado);

            } else {
                $("#tbl_listaestudiantes_totalAsistencais tbody").html('<tr><td colspan="100%" style="text-align:center">¡No se encontró carga académica!</td></tr>');
            }
        },

    });
}

function RegistrarNotas(valor) {
    var i = valor;
    //  var id_nota            =$("#id_nota"+i).val();
    var idmatricula = $("#idmatricula" + i).val();
    var con = $("#con" + i).val();
    var des = $("#des" + i).val();
    var pro = $("#pro" + i).val();
    var def = $("#def" + i).html();
    var falla = $("#falla" + i).val();

    var notamin = $("#SNotaMinima").val();
    var notamax = $("#SNotaMaxima").val();

    var pardes = $("#PorDesempeno").html();
    var parcon = $("#PorConocimiento").html();
    var parpro = $("#PorProducto").html();

    var Dnperiodo = $("#Dnperiodo").val();
    var Dncurso = $("#Dncurso").val();
    var Dnmodulo = $("#Dnmodulo").val();
    var Dndocente = $("#Dndocente").val();

    if (con > parseFloat(notamax)) {
        toastr.error("!Nota no es valida¡");
        $("#con" + i).select();
        $("#con" + i).focus();

    } else if (des > parseFloat(notamax)) {
        toastr.error("!Nota no es valida¡");
        $("#des" + i).focus();

    } else if (pro > parseFloat(notamax)) {
        toastr.error("!Nota no es valida¡");
        $("#pro" + i).focus();

    } else {

        var porcon, pordes, porpro;
        porcon = con * parseFloat(parcon / 100);
        pordes = des * parseFloat(pardes / 100);
        porpro = pro * parseFloat(parpro / 100);

        def = porcon + pordes + porpro
        var ndef = def.toFixed(2);

        if (def >= parseFloat(notamin)) {
            $("#def" + i).attr('style', 'color:black', 'font-size:14px');
            $("#def" + i).css("font-size", "20px");

        } else {

            $("#def" + i).attr('style', 'color:#817F7E', 'font-size:14px');
            $("#def" + i).css("font-size", "20px");
        }

        $("#def" + i).html(ndef);

        $.ajax({
            url: "Botija/Cargadocente/GuardarNotas",
            data: {
                'idmatricula': idmatricula,
                'falla': falla,
                'con': con,
                'des': des,
                'pro': pro,
                'def': def,
                'idmatricula': idmatricula,
                'Dnperiodo': Dnperiodo,
                'Dncurso': Dncurso,
                'Dnmodulo': Dnmodulo,
                'Dndocente': Dndocente
            },
            type: "POST",

            success: function (datos) {
                if (datos.success == true) {
                    toastr.success(datos.mensaje);

                } else {
                    toastr.error(datos.mensaje);
                }

            }

        });

    }
}



function ConsultarAsistenciaEstudiante(estudiante, curso, periodo, modulo, docente) {

    $.ajax({
        url: "Botija/Cargadocente/ConsultaAsistenciaEstudiante?Estudiante=" + estudiante + "&Curso=" + curso + "&Periodo=" + periodo + "&Modulo=" + modulo + "&Docente=" + docente,
        type: "GET",
        data: {},
        dataType: "JSON",
        success: function (json) {
            if (json.success == true) {

                $("#tbl_concepto tbody").html('<tr><td colspan="3" class="center">Cargado...</td></tr>');
                asistencia = '';
                obervacion = ''
                var i = 1;

                if (json.asistencia.length != 0) {
                    $.each(json.asistencia, function (key, data) {
                        observacion = '<span style="color:#5A5857; font-size:10px;">' + data.obervacion + '<span>';
                        asistencia += '<tr style="font-size:12px;">';
                        asistencia += '<td>' + i + '</td>';
                        asistencia += '<td>' + data.fecha_asistencia + '</td>';
                        asistencia += '<td>' + data.detalle_concepto + '<br>' + data.detalle_observacion + '</td>';
                        asistencia += '</tr>';

                        i++;

                    });

                } else {
                    asistencia = '<tr><td colspan="3" class="text-center">Sin Asistencias</td></tr>';
                }
                $("#tbl_concepto tbody").html(asistencia);
            } else {
                $("#tbl_concepto tbody").html('<tr><td colspan="3" style="text-align:center">¡No se encontró asistencia!</td></tr>');
            }
            CompararTomaAistencia();
        },

    });

}
//funcion para la carga modal tomar asistencia delestudiante

function ModalObservacion(idasistencia, observacion, nombre_estudiante, dia) {
    $('.desactivarC').fadeIn(500);
    $("#modalobservacion").modal("show");
    $("#Rasistencia").val(idasistencia);
    $("#Robservacion").val(observacion);
    $("#Nombre").html(nombre_estudiante);
    $("#el_dia_comentar").html(dia);
    $('.desactivarC').fadeOut(500);
}

//funcion resaltar fila
//funcion para marcar los modulos programados en el curso
function marcarfila(i) {
    var btn = i;
    $('#tbl_listaestudiantes tbody tr').each(function () {

        if (btn == $(this).find('td').eq(0).text()) {
            $(this).css({ "background-color": "#7FB3D5" });
        }
    });
}

// función para el registro de sedes
function RegistrarAsistencia(valor, id_matricula, id_periodo, id_curso, id_docente, id_modulo, elemento) {
    var Rmatricula = id_matricula;
    var Rperiodo = id_periodo;
    var Rcurso = id_curso;
    var Rdocente = id_docente;
    var Rmodulo = id_modulo;
    var Rconcepto = elemento.value;
    var i = valor;
    $.ajax({
        url: "Botija/Cargadocente/RegistrarAsistencia?Rmatricula=" + Rmatricula + "&Rperiodo=" + Rperiodo + "&Rcurso=" + Rcurso + "&Rdocente=" + Rdocente + "&Rmodulo=" + Rmodulo + "&Rconcepto=" + Rconcepto,
        type: "GET",
        data: {},
        dataType: "JSON",

        beforeSend: function () {
            $("#resasistencia" + i).html("<center><img src=assets/img/loading2.gif></center>").fadeIn(500);
        },

        success: function (datos) {
            if (datos.success == true) {
                $("#resasistencia" + i).html("<center><img src=assets/img/ok.png></center>");
            } else {
                $("#resasistencia" + i).html("<center><img src=assets/img/no.png></center>");
            }

        }

    });

}
//funcion para actualizar los valores de la asistencia

function imprimirPdf(element, btn) {
    btn.disabled = true;
    $(".desactivarC").fadeIn(500);
    html2pdf().set(
        {
            margin: [0.5, 0.5, 0.5, 0.5],//[top, left, bottom, right]
            filename: 'asistencia.pdf',
            image: {
                type: 'jpeg',
                quality: 0.98
            },
            html2canvas: {
                scale: 7,
                letterRendering: true
            },
            jsPDF: {
                unit: 'in',
                format: 'A4',/* A3, A4, A5, Letter, Legal */
                orientation: 'portrait'/* landscape, portrait */
            },
            pagebreak: { mode: 'avoid-all', before: '#page2el' }
        }
    ).from(element).save().catch(
        (err) => {
            console.log(err)
        }
    ).finally().then(
        () => {
            console.log("Guardado!");
            $(".desactivarC").fadeOut(500);
            btn.disabled = false;
        }
    );
}


function UpdateAsistencia(valor, id_asistencia, elemento) {
    var Rasistencia = id_asistencia
    var Rconcepto = elemento.value;
    var i = valor;
    $.ajax({
        url: "Botija/Cargadocente/UpdateAsistencia?Rasistencia=" + Rasistencia + "&Rconcepto=" + Rconcepto,
        type: "GET",
        data: {},
        dataType: "JSON",
        beforeSend: function () {
            $("#resasistencia" + i).html("<center><img src=assets/img/loading2.gif></center>").fadeIn(500);
        },

        success: function (datos) {
            if (datos.success == true) {
                $("#resasistencia" + i).html("<center><img src=assets/img/ok.png></center>");
            } else {
                $("#resasistencia" + i).html("<center><img src=assets/img/no.png></center>");
            }

        }
    });
}

//   //guardar asistencia cuando al campoconcepto asistencia viene null
function GuardarAsistencia(id_asistencia, concepto, elemento, espera) {
    var Rasistencia = id_asistencia
    var guardar;
    var clase_asignar;
    if (concepto == 1) {
        guardar = 2;
        clase_asignar = "fa-times";
    } else {
        guardar = 1;
        clase_asignar = "fa-check";
    }
    var Rconcepto = guardar;
    $.ajax({
        url: "Botija/Cargadocente/GuardarAsistencia?Rasistencia=" + Rasistencia + "&Rconcepto=" + Rconcepto,
        type: "GET",
        data: {},
        dataType: "JSON",
        beforeSend: function () {
            $("#" + espera.id).show();
            //$("#" + elemento.id).hide();
            elemento.style.display = "none";
        },
        success: function (datos) {
            if (datos.success == true) {
                if (elemento.classList.contains('fa-times')) {
                    elemento.classList.remove('fa-times');
                    elemento.classList.add('fa-check');
                    //toastr.success("Asistencia marcada");
                } else {
                    elemento.classList.remove('fa-check');
                    elemento.classList.add('fa-times');
                    //toastr.warning("Asistencia removida");
                }
                elemento.setAttribute('onclick', "GuardarAsistencia(" + id_asistencia + ", " + guardar + ", this, " + espera.id + ")");
            } else {
                swal("¡Error!", datos.mensaje, "error");
            }
            setTimeout(() => {
                $("#" + espera.id).hide();
                elemento.style.display = "block";
            }, 500);
            listarAsistenciasTOTAL();
        },
        error: function (error, text) {
            setTimeout(() => {
                $("#" + espera.id).hide();
                elemento.style.display = "block";
                swal("¡Error!", "No se pudo Registrar, verifique su conexion a internet", "error");
            }, 500);
        }
    });
}

function guardarComentario() {
    var Robservacion = $("#Robservacion").val().trim();
    var id = $("#Rasistencia").val();
    if (Robservacion == '') {
        toastr.error("Debe ingresar observación");
        $("#Robservacion").focus();
    } else {
        $.ajax({
            url: "Botija/Cargadocente/UpdateObservacion",
            type: "POST",
            data: {
                'id_asistencia': id,
                'observacion': Robservacion,
            },
            dataType: "JSON",
            success: function (datos) {
                if (datos.success == true) {
                    Encabezado();
                    verificar_nuevos_para_la_fecha();
                    $("#modalobservacion").modal("hide");
                } else {
                    toastr.error(datos.mensaje);
                }
            }
        });
    }
}
//marca las filas de las fechas con asistencia registradas

function CompararTomaAistencia() {

    $('#tbl_concepto tbody tr').each(function () {
        var id = $(this).find('td').eq(0).text();
        $('#tbl_asistencia tbody tr').each(function () {
            var idas = $(this).find('td').eq(0).text();
            if (id == idas) {
                $(this).css({ "background-color": "#7FB3D5" });

            }

        });

    });

}

