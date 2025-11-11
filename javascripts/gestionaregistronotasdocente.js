$(document).ready(function () {
    $.ajax({
        url: "Nikki/Plantel/ListarPlantel",
        success: function (json) {
            $("#PorConocimiento").html(json.porcentaje_con + '%');
            $("#PorDesempeno").html(json.porcentaje_des + '%');
            $("#PorProducto").html(json.porcentaje_pro + '%');
            $("#SNotaMinima").val(json.plantel_nota_aprobada);
            $("#SNotaMaxima").val(json.plantel_nota_maxima);
            $("#ParCon").html(json.concepto_con);
            $("#ParDes").html(json.concepto_des);
            $("#ParPro").html(json.concepto_pro);

        }
    });

    var docente = $("#Dndocente").val();
    combobox('Dnperiodo', 'Botija/Cargadocente/CargarPeriodoCarga?docentes=' + docente, 'Seleccione Periodo...');
    $("#resultado").hide();
    $("#divpro").hide();
    $('[data-mask]').inputmask();
});

$("#Dnperiodo").change(function () {
    var docentes = $("#Dndocente").val();
    var periodos = $("#Dnperiodo").val();
    if (periodos.length > 0) {
        combobox('Dncurso', ' ', 'Seleccione ...');
        $("#divpro").hide();
        combobox('Dncurso', 'Botija/Cargadocente/CargarCursosNotas?docentes=' + docentes + '&periodos=' + periodos, 'Seleccione grupo...');
        $("#resultado").hide();
    } else {
        combobox('Dncurso', ' ', 'Seleccione ...');
        $("#divpro").hide();
    }
});

$("#Dncurso").change(function () {// estamos aqui
    /* 
    $("#resultado").show();
    Encabezado();
    actualizarLista(cursos);
    ResumenNotas(); */
    $("#resultado").hide();
    var cursos = $("#Dncurso").val();
    listarModulos(cursos);
});

$("#Dnmodulo").change(function () {// estamos aqui
    var cursos = $("#Dncurso").val();
    var modulo = $("#Dnmodulo").val();
    $("#resultado").hide();
    if (modulo != '') {
        $("#resultado").show();
        Encabezado();
        actualizarLista(cursos, modulo);
        ResumenNotas();
    }
});

function listarModulos(params) {
    $("#Dnmodulo").html(`<option value="">Seleccione Modulo...</option>`);
    $.ajax({
        url: "Botija/Cargadocente/listarModulos",
        type: "POST",
        data: {
            'curso': params
        },
        dataType: "JSON",
        success: function (json) {
            if (json.success) {
                $("#Dnmodulo").html(json.datos);
            } else {
                $("#Dnmodulo").html(`<option value="">Seleccione Modulo...</option>`);
            }
        }
    });
}

function actualizarLista(id_curso, modulo) {
    $.ajax({
        url: "Botija/Cargadocente/actualizarLista",
        type: "POST",
        data: {
            'curso': id_curso,
            'modulo': modulo,
        },
        dataType: "JSON",
        success: function (json) {
            ListarNotas();
        }
    });
}

function Encabezado() {
    var Dndocente = $("#Dndocente").val();
    var Dnperiodo = $("#Dnperiodo").val();
    var Dncurso = $("#Dncurso").val();
    var modulo = $("#Dnmodulo").val();

    if (Dndocente > 0 && Dnperiodo > 0 && Dncurso > 0) {

        $('.desactivarC').fadeIn(500);
        $("#resultado").show();

        $.ajax({
            url: "Botija/Cargadocente/CargarEncabezado",
            type: "POST",
            data: {
                'Dndocente': Dndocente,
                'Dnperiodo': Dnperiodo,
                'Dncurso': Dncurso,
                'modulo': modulo,
            },
            dataType: "JSON",
            success: function (json) {
                $('.desactivarC').fadeOut(500);

                if (json.success == true) {
                    horario = '<span style="color:#5A5857;font-size:10px">' + json.nombre_sede + '/' + json.nombre_horario + '/' + json.dia_horario + '</span>'
                    fecha = '<span style="color:#5A5857;font-size:10px">' + json.fechainicio + '/' + json.fechafin + '</span>'

                    $("#Scurso").html(json.codigo_curso);
                    $("#Speriodo").html(json.periodo + '<br>' + fecha);
                    $("#Sprograma").html(json.nombre_programa + '<br>' + horario);
                    $("#Sdocente").html(json.nombre_docente + ' ' + json.apellido_docente);
                    $("#Smodulo").html(json.nombre_modulo);

                }
            }
        });
    }

}

function imprimirPdf(element, btn) {
    btn.disabled = true;
    $(".desactivarC").fadeIn(500);
    html2pdf().set(
        {
            margin: [0.5, 0.5, 0.5, 0.5],//[top, left, bottom, right]
            filename: 'notas.pdf',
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

//funcion listar notas

function Validarfalla(valor) {
    var i = valor;
    var falla = $("#falla" + i).val();
    falla = (falla + '').replace(/[^0-9]/g, '');
    $("#falla" + i).val(falla);
}

function Validarnotacon(valor) {
    var i = valor;
    var con = $("#con" + i).val();
    var max = $("#SNotaMaxima").val();

    var lon = con.length;

    switch (lon) {

        case 1:

            con = (con + '').replace(',', '',);
            //  con = (con + '').replace('.','',);
            con = (con + '').replace(/[abcdefghjklmnopqrstuvwxyz.]/g, '',);
            con = (con + '').replace(/[ABCDEFGHIJKLMNÑOPQRSTUVWXYZ]/g, '',);
            con = (con + '').replace(/[!"#$%&&/()=?\/'?¡¿:;[{}}`°|@*+^]/g, '',);
            con = (con + '').replace('-', '',);
            con = (con + '').replace(']', '',);

            $("#con" + i).val(con);

            if (con > max) {
                $("#rescon" + i).fadeIn(500);
                $("#rescon" + i).html('¡Error!');
                $("#rescon" + i).attr('style', 'color:red', 'font-size:2px');
                $("#rescon" + i).fadeOut(500);
                $("#con" + i).val('');
            }
            break;

        case 2:
            con = (con + '').replace(',', '.',);
            con = (con + '').replace(/[abcdefghjklmnopqrstuvwxyz]/g, '.',);
            con = (con + '').replace(/[ABCDEFGHIJKLMNÑOPQRSTUVWXYZ]/g, '.',);
            con = (con + '').replace(/[!"#$%&&/()=?\/'?¡¿:;[{}}`°|@*+^,]/g, '.',);
            con = (con + '').replace('-', '.',);
            con = (con + '').replace(']', '.',);
            x1 = con.substr(1, 1);

            if (x1 != ".") {
                con = (con + '').replace(x1, '',);
            }

            $("#con" + i).val(con);

            if (con > max) {
                $("#rescon" + i).fadeIn(500);
                $("#rescon" + i).html('¡Error!');
                $("#rescon" + i).attr('style', 'color:red', 'font-size:2px');
                $("#rescon" + i).fadeOut(500);
                $("#con" + i).val('');
            }
            break;

        case 3:
            con = (con + '').replace(',', '',);
            con = (con + '').replace(/[abcdefghjklmnopqrstuvwxyz]/g, '');
            con = (con + '').replace(/[ABCDEFGHIJKLMNÑOPQRSTUVWXYZ]/g, '');
            con = (con + '').replace(/[!"#$%&&/()=?\/'?¡¿:;[{}}`°|@*+^]/g, '');
            con = (con + '').replace('-', '',);
            con = (con + '').replace(']', '',);

            x1 = con.substr(2, 1);
            if (x1 == ".") {
                con = (con + '').replace(x1, '',);
            }
            $("#con" + i).val(con);

            if (con > max) {
                $("#rescon" + i).fadeIn(500);
                $("#rescon" + i).html('¡Error!');
                $("#rescon" + i).attr('style', 'color:red', 'font-size:2px');
                $("#rescon" + i).fadeOut(500);
                $("#con" + i).val('');
            }
            break;

    }
}

//funcion validar la nota desempeño
function Validarnotades(valor) {
    var i = valor;
    var des = $("#des" + i).val();
    var max = $("#SNotaMaxima").val();

    var lon = des.length;

    switch (lon) {

        case 1:

            des = (des + '').replace(',', '',);
            des = (des + '').replace(/[abcdefghjklmnopqrstuvwxyz.]/g, '',);
            des = (des + '').replace(/[ABCDEFGHIJKLMNÑOPQRSTUVWXYZ]/g, '',);
            des = (des + '').replace(/[!"#$%&&/()=?\/'?¡¿:;[{}}`°|@*+^]/g, '',);
            des = (des + '').replace('-', '',);
            des = (des + '').replace(']', '',);

            $("#des" + i).val(des);

            if (des > max) {
                $("#resdes" + i).fadeIn(500);
                $("#resdes" + i).html('¡Error!');
                $("#resdes" + i).attr('style', 'color:red', 'font-size:2px');
                $("#resdes" + i).fadeOut(500);
                $("#des" + i).val('');
            }
            break;

        case 2:
            des = (des + '').replace(',', '.',);
            des = (des + '').replace(/[abcdefghjklmnopqrstuvwxyz]/g, '.',);
            des = (des + '').replace(/[ABCDEFGHIJKLMNÑOPQRSTUVWXYZ]/g, '.',);
            des = (des + '').replace(/[!"#$%&&/()=?\/'?¡¿:;[{}}`°|@*+^,]/g, '.',);
            des = (des + '').replace('-', '.',);
            des = (des + '').replace(']', '.',);
            x1 = des.substr(1, 1);

            if (x1 != ".") {
                des = (des + '').replace(x1, '',);
            }

            $("#des" + i).val(des);

            if (des > max) {
                $("#resdes" + i).fadeIn(500);
                $("#resdes" + i).html('¡Error!');
                $("#resdes" + i).attr('style', 'color:red', 'font-size:2px');
                $("#resdes" + i).fadeOut(500);
                $("#des" + i).val('');
            }
            break;

        case 3:
            des = (des + '').replace(',', '',);
            des = (des + '').replace(/[abcdefghjklmnopqrstuvwxyz]/g, '');
            des = (des + '').replace(/[ABCDEFGHIJKLMNÑOPQRSTUVWXYZ]/g, '');
            des = (des + '').replace(/[!"#$%&&/()=?\/'?¡¿:;[{}}`°|@*+^]/g, '');
            des = (des + '').replace('-', '',);
            des = (des + '').replace(']', '',);

            x1 = des.substr(2, 1);
            if (x1 == ".") {
                des = (des + '').replace(x1, '',);
            }
            $("#des" + i).val(des);

            if (des > max) {
                $("#resdes" + i).fadeIn(500);
                $("#resdes" + i).html('¡Error!');
                $("#resdes" + i).attr('style', 'color:red', 'font-size:2px');
                $("#resdes" + i).fadeOut(500);
                $("#des" + i).val('');
            }
            break;

    }
}

//funcion validar la nota producto
function Validarnotapro(valor) {

    var i = valor;
    var pro = $("#pro" + i).val();
    var max = $("#SNotaMaxima").val();

    var lon = pro.length;

    switch (lon) {

        case 1:
            pro = (pro + '').replace(',', '',);
            pro = (pro + '').replace(/[abcdefghjklmnopqrstuvwxyz.]/g, '',);
            pro = (pro + '').replace(/[ABCDEFGHIJKLMNÑOPQRSTUVWXYZ]/g, '',);
            pro = (pro + '').replace(/[!"#$%&&/()=?\/'?¡¿:;[{}}`°|@*+^]/g, '',);
            pro = (pro + '').replace('-', '',);
            pro = (pro + '').replace(']', '',);

            $("#pro" + i).val(pro);

            if (pro > max) {
                $("#respro" + i).fadeIn(500);
                $("#respro" + i).html('¡Error!');
                $("#respro" + i).attr('style', 'color:red', 'font-size:2px');
                $("#respro" + i).fadeOut(500);
                $("#pro" + i).val('');
            }
            break;

        case 2:
            pro = (pro + '').replace(',', '.',);
            pro = (pro + '').replace(/[abcdefghjklmnopqrstuvwxyz]/g, '.',);
            pro = (pro + '').replace(/[ABCDEFGHIJKLMNÑOPQRSTUVWXYZ]/g, '.',);
            pro = (pro + '').replace(/[!"#$%&&/()=?\/'?¡¿:;[{}}`°|@*+^,]/g, '.',);
            pro = (pro + '').replace('-', '.',);
            pro = (pro + '').replace(']', '.',);
            x1 = pro.substr(1, 1);

            if (x1 != ".") {
                pro = (pro + '').replace(x1, '',);
            }

            $("#pro" + i).val(pro);

            if (pro > max) {
                pro
                $("#respro" + i).fadeIn(500);
                $("#respro" + i).html('¡Error!');
                $("#respro" + i).attr('style', 'color:red', 'font-size:2px');
                $("#respro" + i).fadeOut(500);
                $("#pro" + i).val('');
            }
            break;

        case 3:
            pro = (pro + '').replace(',', '',);
            pro = (pro + '').replace(/[abcdefghjklmnopqrstuvwxyz]/g, '');
            pro = (pro + '').replace(/[ABCDEFGHIJKLMNÑOPQRSTUVWXYZ]/g, '');
            pro = (pro + '').replace(/[!"#$%&&/()=?\/'?¡¿:;[{}}`°|@*+^]/g, '');
            pro = (pro + '').replace('-', '',);
            pro = (pro + '').replace(']', '',);

            x1 = pro.substr(2, 1);
            if (x1 == ".") {
                pro = (pro + '').replace(x1, '',);
            }
            $("#pro" + i).val(pro);

            if (pro > max) {
                $("#respro" + i).fadeIn(500);
                $("#respro" + i).html('¡Error!');
                $("#respro" + i).attr('style', 'color:red', 'font-size:2px');
                $("#respro" + i).fadeOut(500);
                $("#pro" + i).val('');

            }
            break;

    }
}

function ListarNotas() {
    var Dndocente = $("#Dndocente").val();
    var Dnperiodo = $("#Dnperiodo").val();
    var Dncurso = $("#Dncurso").val();
    var Dncontador = $("#Scantidad").val();
    var modulo = $("#Dnmodulo").val();

    $('.desactivarC').fadeIn(500);
    $("#resultado").show();

    $.ajax({
        url: "Botija/Cargadocente/listarNotas",
        type: "POST",
        data: {
            'curso': Dncurso,
            'periodo': Dnperiodo,
            'docente': Dndocente,
            'modulo': modulo
        },

        dataType: "JSON",
        success: function (json) {

            if (json.success == true) {



                $("#tbl_listaestudiantes tbody").html('<tr><td colspan="13" class="center">Cargado...</td></tr>');
                listado = '';
                var i = 1;
                var min = $("#SNotaMinima").val();
                var max = $("#SNotaMaxima").val();

                if (json.listado.length != 0) {
                    $.each(json.listado, function (key, data) {
                        var falla = data.falla;
                        var desempeno = data.desempeno;
                        var producto = data.producto;
                        var conocimiento = data.conocimiento;
                        var definitiva = data.definitiva;

                        if (desempeno >= 0) { desempeno = data.desempeno; } else { desempeno = ''; };
                        if (producto >= 0) { producto = data.producto; } else { producto = ''; };
                        if (conocimiento >= 0) { conocimiento = data.conocimiento; } else { conocimiento = ''; };
                        if (definitiva >= 0) { definitiva = data.definitiva; } else { definitiva = ''; };

                        listado += '<tr>';
                        listado += '<td>' + i + '</td>';
                        listado += '<td>' + data.identificacion + '</td>';
                        listado += '<td>' + data.apellido_estudiante + ' ' + data.apellido_dos_estudiante + ' ' + data.nombre_estudiante + ' ' + data.nombre_dos_estudiante + '<input type="hidden" name="notamin' + i + '" id="notamin' + i + '" value="' + min + '" ><input type="hidden" name="idmatricula' + i + '"  id="idmatricula' + i + '" value="' + data.idmatricula + '" >' + '</td>';
                        listado += '<td style="text-align:center"><input type="text" name="con' + i + '"   value="' + conocimiento + '" id="con' + i + '" maxlength="3" required=""  onkeyup="Validarnotacon(' + i + ');" Onchange="RegistrarNotas(' + i + ')"><div id="rescon' + i + '"></div></td>';
                        listado += '<td style="text-align:center"><input type="text" name="des' + i + '"   value="' + desempeno + '" id="des' + i + '" maxlength="3" required=""  onkeyup="Validarnotades(' + i + ');"  Onchange="RegistrarNotas(' + i + ')"><div id="resdes' + i + '"></div></td>';
                        listado += '<td style="text-align:center"><input type="text" name="pro' + i + '"   value="' + producto + '" id="pro' + i + '" maxlength="3" required=""  onkeyup="Validarnotapro(' + i + ');"  Onchange="RegistrarNotas(' + i + ')"><div id="respro' + i + '"></di></td>';
                        if (definitiva >= min) {
                            listado += '<td  name="def' + i + '"   id="def' + i + '" style="color:black; font-size:15px; text-align: center;" >' + definitiva + '<div id="resdef' + i + '"></di></td>';
                        } else {
                            listado += '<td  name="def' + i + '"   id="def' + i + '" style="color:red; font-size:15px; text-align: center;" >' + definitiva + '<div id="resdef' + i + '"></di></td>';
                        }
                        listado += '</tr>';
                        i++;
                    });
                } else {
                    listado = '<tr><td colspan="100%" class="text-center">!No se encontraron notas registradas!</td></tr>';
                }
                $("#tbl_listaestudiantes tbody").html(listado);
            } else {
                $("#tbl_listaestudiantes tbody").html('<tr><td colspan="100%" style="text-align:center">¡No se encontró estudiantes en el curso!</td></tr>');
            }
            $('.desactivarC').fadeOut(500);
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

    var notamin = $("#SNotaMinima").val();
    var notamax = $("#SNotaMaxima").val();

    var pardes = $("#PorDesempeno").html();
    var parcon = $("#PorConocimiento").html();
    var parpro = $("#PorProducto").html();

    var Dnperiodo = $("#Dnperiodo").val();
    var Dncurso = $("#Dncurso").val();
    var modulo = $("#Dnmodulo").val();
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

        if (isNaN(con)) { con = con.parseFloat(con); }

        if (isNaN(des)) { des = des.parseFloat(des); }

        if (isNaN(pro)) { pro = pro.parseFloat(pro); }

        porcon = con * (parseFloat(parcon) / 100);
        pordes = des * (parseFloat(pardes) / 100);
        porpro = pro * (parseFloat(parpro) / 100);

        def = porcon + pordes + porpro;

        var ndef = def.toFixed(2);

        if (def >= parseFloat(notamin)) {
            $("#def" + i).attr('style', 'color:black', 'font-size:14px');
            $("#def" + i).css("font-size", "20px");

        } else {

            $("#def" + i).attr('style', 'color:red', 'font-size:14px');
            $("#def" + i).css("font-size", "20px");
        }

        $("#def" + i).html(parseFloat(ndef));

        $.ajax({
            url: "Botija/Cargadocente/GuardarNotas",
            data: {
                'idmatricula': idmatricula,
                'con': con,
                'des': des,
                'pro': pro,
                'def': def,
                'idmatricula': idmatricula,
                'Dnperiodo': Dnperiodo,
                'Dncurso': Dncurso,
                'Dndocente': Dndocente,
                'modulo': modulo
            },
            type: "POST",

            beforeSend: function () {
                $("#resdef" + i).html("<center><img src=assets/img/loading2.gif></center>");
            },

            success: function (datos) {
                if (datos.success == true) {
                    //toastr.success(datos.mensaje);
                    $("#resdef" + i).html("<center><img src=assets/img/ok.png></center>");
                    ResumenNotas();

                } else {
                    $("#resdef" + i).html("<center><img src=assets/img/no.png></center>");
                }

            }

        });

    }
}

//funcion para el resumen de las notas

function ResumenNotas() {
    var Dndocente = $("#Dndocente").val();
    var Dnperiodo = $("#Dnperiodo").val();
    var Dncurso = $("#Dncurso").val();
    var Dnmodulo = $("#Dnmodulo").val();

    if (Dnmodulo > 0 && Dnperiodo > 0 && Dncurso > 0 && Dnmodulo > 0) {

        $.ajax({
            url: "Botija/Cargadocente/ResumenNotas",
            type: "POST",
            data: {
                'Dndocente': Dndocente,
                'Dnperiodo': Dnperiodo,
                'Dncurso': Dncurso,
                'Dnmodulo': Dnmodulo
            },
            dataType: "JSON",
            success: function (json) {
                if (json.success == true) {
                    var curso = '';
                    var modulo = '';
                    var promedio = 0;
                    var suma = 0;
                    var i = 0;
                    var aprobados = 0;
                    var reprobados = 0;
                    var notaminima = parseFloat($("#SNotaMinima").val());

                    if (json.listado.length != 0) {
                        $.each(json.listado, function (key, data) {

                            suma = parseFloat(suma) + parseFloat(data.definitiva);
                            curso = data.codigo_curso;
                            modulo = data.nombre_modulo;
                            if (data.definitiva >= notaminima) {
                                aprobados++;
                            } else {
                                reprobados++;
                            }
                            i++;
                        });
                        promedio = suma / i;
                        $("#txtncurso").html(curso);
                        $("#txtnmodulo").html(modulo);
                        $("#txtnpromedio").html(promedio.toFixed(2));
                        $("#txtnaprobado").html(aprobados);
                        $("#txtnreprobado").html(reprobados);

                    } else {
                        $("#txtncurso").html(curso);
                        $("#txtnmodulo").html(modulo);
                        $("#txtnpromedio").html(0);
                        $("#txtnaprobado").html(0);
                        $("#txtnreprobado").html(0);

                    }

                    //crear grafico para el resumend e las notas
                    var totaprobados = 0;
                    var totreprobados = 0;
                    totaprobados = parseInt($("#txtnaprobado").html());
                    totreprobados = parseInt($("#txtnreprobado").html());
                    var grafica1 = document.getElementById("graficaResumenNotas").getContext('2d');
                    var grafuno = new Chart(grafica1, {
                        type: 'pie',
                        data: {
                            datasets: [{
                                data: [totaprobados, totreprobados],
                                backgroundColor: ['#0B688B', '#EB0606'],
                                borderColor: ['#0B688B', '#EB0606'],
                                borderWidth: 1
                            }],
                            labels: ['Aprobados', 'Reprobados']
                        }
                    });

                }
            }
        });
    }

}