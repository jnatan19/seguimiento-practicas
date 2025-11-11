/* test_letras("id_elemento");
test_numerico_tamaño("id_elemento", 10);
test_numerico("id_elemento");
test_correo("id_elemento");
test_numerico_porcentual("elemento");
comboboxCasero('#tipo_transaccion', 'Pasando/Cuchilla/listarTipoTransaccion', 'Selecciona tipo de pago...'); */

var ESTUDIANTE;

$(document).ready(function () {
    $("#resultados_individuales").hide();
    //comboboxCasero('#tipo_transaccion', 'Pasando/Cuchilla/listarTipoTransaccion', 'Selecciona tipo de pago...');
});


$('#entrada_busqueda').keypress((e) => {
    var keycode = (e.keyCode ? e.keyCode : e.which);
    if (keycode == '13') {
        buscar_pagos("entrada_busqueda");
        return false;
    }
});

$("#btn_universal").click(() => {//hecho
    buscar_pagos("entrada_busqueda");
});

function buscar_pagos(id_elemento) { // en uso
    var texto_input_busqueda = $.trim($("#" + id_elemento).val());
    if (texto_input_busqueda != '') {
        $.ajax({
            url: "Pasando/Cuchilla/ListarEstudiantesMatriculados",
            type: "POST",
            data: {
                'campo_busqueda': texto_input_busqueda
            },
            dataType: "JSON",
            success: function (json) {
                var codehtml = '';
                if (json.success == true) {
                    toastr.success(json.mensaje);
                    var array = json.estudiantes;
                    for (let i = 0; i < array.length; i++) {
                        var clasebg = 'bs-callout bs-callout-info';
                        if (i % 2 == 0) clasebg = 'bs-callout bs-callout-danger';
                        codehtml += '<div class="' + clasebg + '" title="' + $.trim(array[i]['nombres_estudiante']) + ' ' + $.trim(array[i]['apellidos_estudiante']) + '" onclick="seleccionarEstudiante(\'' + array[i]['id_inscripcion'] + '\',\'' + array[i]['id_programa'] + '\',\'' + $.trim(array[i]['nombres_estudiante']) + ' ' + $.trim(array[i]['apellidos_estudiante']) + '\',\'' + $.trim(array[i]['documento']) + '\',\'' + $.trim(array[i]['nombre_programa']) + '\',\'' + array[i]['valor_programa'] + '\',\'' + array[i]['valor_pension'] + '\',\'' + array[i]['valor_descuento_programa'] + '\',\'' + array[i]['valor_descuento_pension'] + '\',\'' + array[i]['valor_seguro'] + '\',\'' + array[i]['area_programa'] + '\',\'' + array[i]['id_periodo'] + '\', \'' + array[i]['nombre_periodo'] + '\', \'' + array[i]['valor_pago_matricula'] + '\', \'' + array[i]['entidad_financiera'] + '\', \'' + array[i]['ticket_numero'] + '\', \'' + array[i]['observacion_matricula'] + '\', \'' + array[i]['usuario_registra_matricula'] + '\', \'' + array[i]['fecha_registra_matricula'] + '\'' + ');">';//apertura del div del registro
                        codehtml += '<div>';
                        codehtml += '<label>' + $.trim(array[i]['documento']) + '</label>';
                        codehtml += '<label>' + $.trim(array[i]['nombres_estudiante']) + ' ' + $.trim(array[i]['apellidos_estudiante']) + '</label><br>';
                        codehtml += '<span><b>' + $.trim(array[i]['nombre_programa']) + '</b></span>';
                        codehtml += '</div>';
                        codehtml += '</div>';
                    }
                } else {
                    toastr.error(json.mensaje);
                    codehtml = '<div>No hay resultados</div>'
                }
                $("#coincidencias_buscador").html('');
                $(".desactivarC").fadeIn(500);
                $(".desactivarC").fadeOut(1000);
                $("#coincidencias_buscador").html(codehtml);
            }
        });
    } else {
        toastr.error('No se admite este campo vacio o llenado de espacios');
        $("#" + id_elemento).focus();
    }
}

$("#RmodoPago").change(() => {
    escalera_1();
    escalera_2();
    escalera_3();
    escalera_4();
    escalera_5();
});

function escalera_1() {//en uso
    comboboxCasero('#RentidadFinanciacion', "Marge/Inscripcion/CargarEntidadPorModoPago?RmodoPago=" + $("#RmodoPago").val(), 'Seleccione entidad financiacion...');
    $("#RentidadFinanciacion").val("");
    $("#direccion_concepto").val("");
    $("#concepto_transaccion").val("");
    $("#tipo_transaccion").val("");
    $("#referencia_transaccion").val("");
    document.getElementById('referencia_transaccion').disabled = true;
    document.getElementById('direccion_concepto').disabled = true;
    document.getElementById('concepto_transaccion').disabled = true;
    document.getElementById('tipo_transaccion').disabled = true;
    document.getElementById('periodo_pago').disabled = true;
    document.getElementById('monto_transaccion').disabled = true;
    document.getElementById('btn-confirmar').disabled = true;
    ($.trim($("#RmodoPago").val()) == "") ? (document.getElementById('RentidadFinanciacion').disabled = true) : (document.getElementById('RentidadFinanciacion').disabled = false);
}

$("#RentidadFinanciacion").change(() => {
    escalera_2();
    escalera_3();
    escalera_4();
    escalera_5();
});

function escalera_2() {// en uso
    $("#direccion_concepto").val("");
    $("#concepto_transaccion").val("");
    $("#tipo_transaccion").val("");
    $("#referencia_transaccion").val("");
    document.getElementById('referencia_transaccion').disabled = true;
    document.getElementById('periodo_pago').disabled = true;
    document.getElementById('concepto_transaccion').disabled = true;
    document.getElementById('tipo_transaccion').disabled = true;
    document.getElementById('monto_transaccion').disabled = true;
    document.getElementById('btn-confirmar').disabled = true;
    ($.trim($("#RentidadFinanciacion").val()) == "") ? (document.getElementById('direccion_concepto').disabled = true) : (document.getElementById('direccion_concepto').disabled = false);
}

$("#direccion_concepto").change(() => {//hecho
    escalera_3();
    escalera_4();
    escalera_5();
});

function escalera_3() {// en uso
    comboboxCasero('#concepto_transaccion', 'Pasando/Cuchilla/ListarConceptosSelect?direccion_concepto=' + $.trim($("#direccion_concepto").val()), 'Selecciona concepto de pago...');
    document.getElementById('tipo_transaccion').disabled = true;
    document.getElementById('monto_transaccion').disabled = true;
    document.getElementById('referencia_transaccion').disabled = true;
    document.getElementById('periodo_pago').disabled = true;
    document.getElementById('btn-confirmar').disabled = true;
    $("#tipo_transaccion").val("");
    $("#referencia_transaccion").val("");
    $("#concepto_transaccion").val("");
    ($.trim($("#direccion_concepto").val()) == "1") ? ($("#div_periodo_pago").show()) : ($("#div_periodo_pago").hide());
    ($.trim($("#direccion_concepto").val()) == "") ? (document.getElementById('concepto_transaccion').disabled = true) : (document.getElementById('concepto_transaccion').disabled = false);
}

$("#concepto_transaccion").change(() => {
    escalera_4();
    escalera_5();
});

function escalera_4() {//en uso
    document.getElementById('monto_transaccion').disabled = true;
    document.getElementById('referencia_transaccion').disabled = true;
    document.getElementById('periodo_pago').disabled = true;
    document.getElementById('btn-confirmar').disabled = true;
    $("#tipo_transaccion").val("");
    $("#referencia_transaccion").val("");
    $("#info_periodo").hide();

    if ($.trim($("#concepto_transaccion").val()) == "") {
        document.getElementById('tipo_transaccion').disabled = true;
    } else {
        if ($.trim($("#concepto_transaccion").val()) == "1") {
            $("#div_periodo_pago").show();
            $("#div_tipo_pago").show();
        } else if ($.trim($("#concepto_transaccion").val()) == "2") {
            $("#div_periodo_pago").hide();
            $("#div_tipo_pago").hide();
            setTimeout(() => {
                document.getElementById('monto_transaccion').disabled = false;
                document.getElementById('referencia_transaccion').disabled = false;
            }, 500);

        } else {
            traerValorOtros();
            $("#info_periodo").show();
            $("#info_periodo").html('');
            setTimeout(() => {
                document.getElementById('monto_transaccion').disabled = false;
                document.getElementById('referencia_transaccion').disabled = false;
                $("#info_periodo").html('<span class="big-letters">Para este concepto tiene un saldo pendiente de <strong><a href="#" class="alert-link">$' + agregarComasSeparaMiles(parseInt(valor_otros_conceptos.valor_tope, 10) - parseInt(valor_otros_conceptos.total_pagado, 10)) + '</a></strong></span>')
            }, 500);
        }
        document.getElementById('tipo_transaccion').disabled = false;
    }
}


$("#tipo_transaccion").change(() => {//hecho
    escalera_5();
});

function escalera_5() {// en uso
    $("#periodo_pago").val("");
    $("#referencia_transaccion").val("");
    document.getElementById('btn-confirmar').disabled = true;
    ($.trim($("#tipo_transaccion").val()) == "") ? ((document.getElementById('monto_transaccion').disabled = true), (document.getElementById('referencia_transaccion').disabled = true), (document.getElementById('periodo_pago').disabled = true)) : (document.getElementById('monto_transaccion').disabled = false), (document.getElementById('referencia_transaccion').disabled = false), ($("#direccion_concepto").val() == "1") ? (document.getElementById('periodo_pago').disabled = false) : (document.getElementById('periodo_pago').disabled = true);
}


$("#monto_transaccion").keyup(() => {//hecho
    test_numerico("monto_transaccion");
});

function validacion_pago_rangos_() {//no esta en uso aun
    var pase = true;
    var monto_transaccion = $.trim($("#monto_transaccion").val());
    if (direccion_concepto == "1") {
        if (concepto_transaccion == "1") {
            if (periodo_pago == "") {
                toastr.error("Elija el periodo al cual va el pago");
                $("#periodo_pago").focus();
                pase = false;
            } else {
                //validar los montos en proceso
            }
        } else if (concepto_transaccion == "2") {
            //validar los montos en proceso
        }
    }
}

var valor_otros_conceptos;
var tope_librepago;
var periodo_elegido;
var pagar_porPeriodo;

function verificarReferenciaPago(entidad, referencia) {//hecho
    var ok = true;
    var btn = document.getElementById('btn-confirmar');
    $.ajax({
        url: "Pasando/Cuchilla/verificarReferenciaPago",
        type: "POST",
        data: {
            'entidad_financiera': entidad,
            'referencia_transaccion': referencia
        },
        dataType: "JSON",
        success: function (json) {
            if (json.success == true) {
                btn.disabled = true;
                $("#referencia_transaccion").val('');
                toastr.error("Se ha detectado que la referencia o numero de aprobación de pago existe, es posible que esten tratando de hacer fraude");
            } else {
                btn.disabled = false;
            }
        }
    });
}

function confirmarAgregarPago() {//Hecho
    var aval = true;
    var RentidadFinanciacion = $.trim($("#RentidadFinanciacion").val());
    var direccion_concepto = $.trim($("#direccion_concepto").val());
    var concepto_transaccion = $.trim($("#concepto_transaccion").val());
    var tipo_transaccion = $.trim($("#tipo_transaccion").val());
    var periodo_pago = $.trim($("#periodo_pago").val());
    var monto_transaccion = parseInt($.trim($("#monto_transaccion").val()), 10);
    var referencia_transaccion = $.trim($("#referencia_transaccion").val());
    var imagen = (getBase64CaptureFinal().length > 20) ? getBase64CaptureFinal() : '';
    var comentarios_pago = $("#comentarios_pago").html();

    if (verificarLlenadoAgregarPago()) {
        if (direccion_concepto == "1") {
            if (concepto_transaccion == "1") {
                if (periodo_pago == "") {
                    toastr.error("Elija el periodo al cual va el pago");
                    $("#periodo_pago").focus();
                    aval = false;
                } else {
                    if (tipo_transaccion == "") {
                        toastr.error("Elija que tipo de transacción realiza");
                        aval = false;
                    } else if (tipo_transaccion == "1") {
                        if (monto_transaccion == "") {
                            toastr.error("Escribe el valor a pagar");
                            $("#monto_transaccion").focus();
                            aval = false;
                        } else {
                            if (referencia_transaccion == "") {
                                toastr.error("Escribe la referencia de pago");
                                $("#referencia_transaccion").focus();
                                aval = false;
                            } else {
                                if (monto_transaccion > pagar_porPeriodo) {
                                    toastr.error("El monto a pagar que desea ingresar excede el limite correspondiente");
                                    aval = false;
                                } else if (monto_transaccion <= pagar_porPeriodo) {
                                    if (monto_transaccion < pagar_porPeriodo) {
                                    } else {
                                        if (monto_transaccion == periodo_elegido.valor_tope) {
                                            toastr.error("Se ha detectado que el pago no es tipo abono, sino completo");
                                            aval = false;
                                        } else {
                                            if (monto_transaccion == pagar_porPeriodo) {
                                                aval = true;
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    } else if (tipo_transaccion == "2") {
                        if (monto_transaccion == "") {
                            toastr.error("Escribe el valor a pagar");
                            $("#monto_transaccion").focus();
                            aval = false;
                        } else {
                            if (referencia_transaccion == "") {
                                toastr.error("Escribe la referencia de pago");
                                $("#referencia_transaccion").focus();
                                aval = false;
                            } else {
                                if (periodo_elegido.valor_tope == pagar_porPeriodo) {
                                    if (monto_transaccion == pagar_porPeriodo) {
                                        aval = true;
                                    } else {
                                        toastr.error("Debes ingresar el monto completo de lo contrario no se guardará");
                                        aval = false;
                                    }
                                } else {
                                    toastr.error("El tipo de pago no puede ser pago completo, ya que el saldo pendiente para el periodo es menor a la mensualidad");
                                    aval = false;
                                }
                            }
                        }
                    }
                }
                setTimeout(() => {
                    if (aval == true) {
                        $.ajax({
                            url: "Pasando/Cuchilla/confirmarAgregarPago",
                            type: "POST",
                            data: {
                                'id': ESTUDIANTE.ID,
                                'entidad_financiera': RentidadFinanciacion,
                                'direccion_concepto': direccion_concepto,
                                'id_concepto': concepto_transaccion,
                                'tipo_pago': tipo_transaccion,
                                'periodo_pago': periodo_pago,
                                'valor_pago': monto_transaccion,
                                'referencia_transaccion': referencia_transaccion,
                                'imagen': imagen,
                                'descripcion': comentarios_pago
                            },
                            dataType: "JSON",
                            success: function (json) {
                                if (json.success == true) {
                                    vaciar_campos_agregar_pago();
                                    consultarSaldoPendiente(ESTUDIANTE.ID);
                                    montar_historial(ESTUDIANTE.ID);
                                    relacion_por_periodo(ESTUDIANTE.ID, ESTUDIANTE.PENSION);
                                    toastr.success(json.mensaje);
                                    $(".desactivarC").fadeIn(500);
                                    $(".desactivarC").fadeOut(1000);
                                } else {
                                    toastr.error(json.mensaje);
                                }
                            }
                        });
                    } else {
                        console('Verifica lo que estas haciendo');
                    }
                }, 500);
            } else if (concepto_transaccion == "2") {
                if (monto_transaccion > tope_librepago) {
                    aval = false;
                    swal("¡Información!", 'Revise que tenga suficientes periodos para asignar los pagos El estudiante paga un monto igual o menor a: $ ' + agregarComasSeparaMiles(tope_librepago), "warning");
                } else {
                    k = 0;
                    auto_asignado_pagos_libres();
                }
            }
        } else if (direccion_concepto == "0") {
            var pases = true;
            var un_tipo;
            var valor_ingresado = parseInt(monto_transaccion, 10);
            var pendiente_otros_conceptos = parseInt(valor_otros_conceptos.valor_tope, 10) - parseInt(valor_otros_conceptos.total_pagado, 10);
            if (tipo_transaccion == "") {
                toastr.error("Elige el tipo de pago que realizaras");
                $("#tipo_transaccion").focus();
                pases = false;
            } else {
                if (monto_transaccion == '') {
                    toastr.error("Escribe el valor a pagar");
                    $("#monto_transaccion").focus();
                    pases = false;
                } else {
                    if (referencia_transaccion == '') {
                        toastr.error("Escribe la referencia de pago");
                        $("#referencia_transaccion").focus();
                        pases = false;
                    } else {
                        if (valor_ingresado > pendiente_otros_conceptos) {
                            toastr.error("El valor ingresado es mayor al saldo pendiente");
                            pases = false;
                        } else {
                            if (valor_ingresado == parseInt(valor_otros_conceptos.total_pagado, 10)) {
                                toastr.success("Hiciste un pago completo al concepto elegido");
                                un_tipo = "2";
                                pases = true;
                            } else {
                                toastr.warning("Hiciste un abono al concepto elegido");
                                un_tipo = "1";
                                pases = true;
                            }
                        }
                    }
                }
            }
            setTimeout(() => {
                if (pases == true) {
                    $.ajax({
                        url: "Pasando/Cuchilla/confirmarAgregarPago",
                        type: "POST",
                        data: {
                            'id': ESTUDIANTE.ID,
                            'entidad_financiera': RentidadFinanciacion,
                            'direccion_concepto': direccion_concepto,
                            'id_concepto': concepto_transaccion,
                            'tipo_pago': un_tipo,
                            'periodo_pago': "NA",
                            'valor_pago': monto_transaccion,
                            'referencia_transaccion': referencia_transaccion,
                            'imagen': imagen,
                            'descripcion': comentarios_pago
                        },
                        dataType: "JSON",
                        success: function (json) {
                            if (json.success == true) {
                                vaciar_campos_agregar_pago();
                                consultarSaldoPendiente(ESTUDIANTE.ID);
                                montar_historial(ESTUDIANTE.ID);
                                relacion_por_periodo(ESTUDIANTE.ID, ESTUDIANTE.PENSION);
                                $(".desactivarC").fadeIn(500);
                                $(".desactivarC").fadeOut(1000);
                            } else {
                                toastr.error(json.mensaje);
                            }
                        }
                    });
                } else {
                    console('Verifica lo que estas haciendo');
                }
            }, 500);
        }
    }
}

var k;
function auto_asignado_pagos_libres() {//hecho
    setTimeout(() => {
        var RentidadFinanciacion = $.trim($("#RentidadFinanciacion").val());
        var direccion_concepto = $.trim($("#direccion_concepto").val());
        var concepto_transaccion = $.trim($("#concepto_transaccion").val());
        var referencia_transaccion = $.trim($("#referencia_transaccion").val());
        var tipo_pago = "";

        var imagen = (getBase64CaptureFinal().length > 20) ? getBase64CaptureFinal() : '';
        var comentarios_pago = $("#comentarios_pago").html();
        if (arrayCompleto[k] != undefined || arrayCompleto[k] != null) {
            var element = arrayCompleto[k];
            var pendiente = element.valor_tope - element.saldo_pagado;
            var topetope = element.valor_tope;
            var monto_transaccion = parseInt($("#monto_transaccion").val(), 10);
            var pago_guardar;
            if (monto_transaccion > 0) {
                if (pendiente == topetope) {
                    if (monto_transaccion >= pendiente) {
                        toastr.success("Pagando periodo " + element.nombre_periodo + ", se detectó que paga completo este periodo");
                        pago_guardar = pendiente;
                        tipo_pago = "2";
                    }
                    if (monto_transaccion < pendiente) {
                        toastr.warning("Pagando periodo " + element.nombre_periodo + ", se detectó que paga parcialmente este periodo");
                        pago_guardar = monto_transaccion;
                        tipo_pago = "1";
                    }
                } else if (pendiente < topetope) {
                    if (monto_transaccion >= pendiente) {
                        toastr.info("Pagando periodo " + element.nombre_periodo + ", se detectó que paga el saldo pendiente de este periodo");
                        pago_guardar = pendiente;
                        tipo_pago = "1";
                    }
                    if (monto_transaccion < pendiente) {
                        toastr.warning("Pagando periodo " + element.nombre_periodo + ", se detectó que paga parcialmente este periodo");
                        pago_guardar = monto_transaccion;
                        tipo_pago = "1";
                    }
                }
                $.ajax({
                    url: "Pasando/Cuchilla/confirmarAgregarPago",
                    type: "POST",
                    data: {
                        'id': ESTUDIANTE.ID,
                        'entidad_financiera': RentidadFinanciacion,
                        'direccion_concepto': direccion_concepto,
                        'id_concepto': concepto_transaccion,
                        'tipo_pago': tipo_pago,
                        'periodo_pago': element.id_periodo,
                        'valor_pago': pago_guardar,
                        'referencia_transaccion': referencia_transaccion,
                        'imagen': imagen,
                        'descripcion': comentarios_pago
                    },
                    dataType: "JSON",
                    success: function (json) {
                        if (json.success == true) {
                            console.log(json.mensaje);
                        } else {
                            console.error(json.mensaje);
                        }
                    }
                });
                console.log("Pagar: " + pago_guardar);
                $("#monto_transaccion").val(monto_transaccion - pago_guardar);
                k++;
            } else {
                k = -1;
            }
            auto_asignado_pagos_libres();
        } else {
            vaciar_campos_agregar_pago();
            consultarSaldoPendiente(ESTUDIANTE.ID);
            montar_historial(ESTUDIANTE.ID);
            relacion_por_periodo(ESTUDIANTE.ID, ESTUDIANTE.PENSION);
            $(".desactivarC").fadeOut(500);
        }
    }, 1500);

}

function traerValorOtros() {//hecho
    valor_otros_conceptos = "";
    var concepto_transaccion = $("#concepto_transaccion").val();
    $.ajax({
        url: "Pasando/Cuchilla/traerValorOtros",
        type: "POST",
        data: {
            'id_concepto': concepto_transaccion,
            'codUsuario': ESTUDIANTE.ID
        },
        dataType: "JSON",
        success: function (json) {
            if (json.success == true) {
                console.log(json.mensaje);
                if ((parseInt(json.dato.valor_tope, 10) - parseInt(json.dato.total_pagado, 10)) == 0) {
                    toastr.info("Para este concepto no se debe nada");
                    $("#concepto_transaccion").val('');
                    $("#concepto_transaccion").focus();
                }
            } else {
                console.error(json.mensaje);
            }
            valor_otros_conceptos = json.dato;
        }
    });
}

$("#monto_transaccion").change(() => {//hecho
    if (ESTUDIANTE.SALDO_PENDIENTE <= limite()) {
        tope_librepago = ESTUDIANTE.SALDO_PENDIENTE;
    }
    if (ESTUDIANTE.SALDO_PENDIENTE >= limite()) {
        tope_librepago = limite();
    }
    setTimeout(() => {
        if ($.trim($("#concepto_transaccion").val()) == "2") {
            var monto = parseInt($("#monto_transaccion").val(), 10);
            if (monto > tope_librepago) {
                $("#monto_transaccion").val("")
                swal("¡Información!", 'Revise que tenga suficientes periodos para asignar los pagos El estudiante paga un monto igual o menor a: $ ' + agregarComasSeparaMiles(tope_librepago), "warning");
            }
        }
    }, 300);
    if ($.trim($("#periodo_pago").val()) != "") {
        periodo_elegido = buscarperiodoeleigido($.trim($("#periodo_pago").val()));
        pagar_porPeriodo = periodo_elegido.valor_tope - periodo_elegido.saldo_pagado;
    }

});

function limite() {
    var suma = 0;
    for (let i = 0; i < arrayCompleto.length; i++) {
        var element = arrayCompleto[i];
        suma += (element.valor_tope - element.saldo_pagado);
    }
    return suma;
}

function buscarperiodoeleigido(periodo_pago) {//hecho
    var periodo_elegido;
    for (let i = 0; i < arrayCompleto.length; i++) {
        var element = arrayCompleto[i];
        if (periodo_pago == element.id_periodo) {
            periodo_elegido = element;
            break;
        }
    }
    return periodo_elegido;
}

function vaciar_campos_agregar_pago() {//hecho
    $("#RmodoPago").val("");
    escalera_1();
    escalera_2();
    escalera_3();
    escalera_4();
    escalera_5();
    borrar__contenidoHTML(document.getElementById('comentarios_pago'), document.getElementById('comentarios_pago'));
    $("#monto_transaccion").val("");
    $("#referencia_transaccion").val("");
    deleteBase64Capture();
}

$("#referencia_transaccion").change(() => {//hecho
    var RentidadFinanciacion = $.trim($("#RentidadFinanciacion").val());
    var referencia_transaccion = $.trim($("#referencia_transaccion").val());
    var btn = document.getElementById('btn-confirmar');
    if (referencia_transaccion.length > 4) {
        verificarReferenciaPago(RentidadFinanciacion, referencia_transaccion);
    } else if (referencia_transaccion.length < 5) {
        btn.disabled = true;
    }
});

function verificarLlenadoAgregarPago() {//hecho
    var pase = true;
    var RmodoPago = $.trim($("#RmodoPago").val());
    var RentidadFinanciacion = $.trim($("#RentidadFinanciacion").val());
    var direccion_concepto = $.trim($("#direccion_concepto").val());
    var concepto_transaccion = $.trim($("#concepto_transaccion").val());
    var monto_transaccion = $.trim($("#monto_transaccion").val());
    var referencia_transaccion = $.trim($("#referencia_transaccion").val());

    if (RmodoPago == "") {
        toastr.error("Seleccione un modo de pago");
        $("#RmodoPago").focus();
        pase = false;
    } else if (RentidadFinanciacion == "") {
        toastr.error("Seleccione una entidad financiera");
        $("#RentidadFinanciacion").focus();
        pase = false;
    } else if (direccion_concepto == "") {
        toastr.error("Elija donde va dirigido el pago");
        $("#direccion_concepto").focus();
        pase = false;
    } else if (concepto_transaccion == "") {
        toastr.error("Elija el concepto de pago");
        $("#concepto_transaccion").focus();
        pase = false;
    } else if (monto_transaccion == "") {
        toastr.error("Escriba el valor o monto pagado");
        $("#monto_transaccion").focus();
        pase = false;
    } else if (referencia_transaccion == "") {
        toastr.error("Escriba una referencia que identifique el movimiento realizado");
        $("#referencia_transaccion").focus();
        pase = false;
    }
    return pase;
}

function modalImagen() {//revisar
    $("#modal_imagen").modal("show");
    //mostrar_miniatura();
}

function accionesModalImagen(accion) {//revisar
    if (accion == "capture") {
    } else if (accion == "delete") {
        //console.log(accion);
    } else if (accion == "file") {
        $("#file_image").click();
    }
}

function consultarSaldoPendiente(id_inscripcion) {//hecho
    setTimeout(() => {
        $.ajax({
            url: "Pasando/Cuchilla/verSaldoPendiente",
            type: "POST",
            data: {
                'codUsuario': id_inscripcion
            },
            dataType: "JSON",
            success: function (json) {
                if (json.success == true) {
                    console.log(json.mensaje);
                    ESTUDIANTE.SALDO_PENDIENTE = parseInt(ESTUDIANTE.VALOR_PROGRAMA) - parseInt(json.dato);
                    $("#saldo_pendiente").html('$' + agregarComasSeparaMiles(ESTUDIANTE.SALDO_PENDIENTE));
                } else {
                    console.error(json.mensaje);
                }
            }
        });
    }, 500);
}

function hay_copia_matricula(inscripcion, entidad, valor_pagado_matricula, id_periodo, ticket_matricula, observacion_matricula, quien_matricula, cuando_matricula, pension_real_valor) {//hecho
    var unidad = 1;
    var tipoPago;
    if (valor_pagado_matricula < pension_real_valor) {
        tipoPago = 1;
    } else if (valor_pagado_matricula = pension_real_valor) {
        tipoPago = 2;
    }
    $.ajax({
        url: "Pasando/Cuchilla/hayCopiaMatricula",
        type: "POST",
        data: {
            'id': inscripcion,
            'periodo_pago': id_periodo,
            'entidad_financiera': entidad,
            'valor_pago': valor_pagado_matricula,
            'descripcion': 'Primer pago, que corresponde a la matricula, ' + observacion_matricula,
            'direccion_concepto': unidad,
            'id_concepto': unidad,
            'tipo_concepto': tipoPago,
            'estado': unidad,
            'fecha': cuando_matricula,
            'quien': quien_matricula,
            'referencia_transaccion': ticket_matricula
        },
        dataType: "JSON",
        success: function (json) {
            if (json.success == true) {
                console.log(json.mensaje);
            } else {
                console.error(json.mensaje);
            }
        }
    });
}

$("#periodo_pago").change(() => {//hecho
    var periodo_pago = $("#periodo_pago").val();
    if (periodo_pago != "") {
        $("#info_periodo").show();
        $("#info_periodo").html("");
        setTimeout(() => {
            for (let i = 0; i < arrayCompleto.length; i++) {
                var element = arrayCompleto[i];
                if (periodo_pago == element.id_periodo) {
                    $("#info_periodo").html("<span class=\"big-letters\">Para este periodo tiene un saldo pendiente de <strong><a href=\"#\" class=\"alert-link\">$" + agregarComasSeparaMiles(element.valor_tope - element.saldo_pagado) + "</a></strong></span>");
                    $("#info_periodo").show();
                    break;
                }
            }
        }, 500);
    } else {
        $("#info_periodo").hide();
    }
});

var arrayCompleto = [];

function relacion_por_periodo(id_personaje, pension_valor) {//hecho
    var un_periodo;
    var para_select_periodos = "<option value=\"\">Seleccionar periodo</option>";
    arrayCompleto = [];
    setTimeout(() => {
        $.ajax({
            url: "Pasando/Cuchilla/getAllPeriodos",
            type: "POST",
            data: {
                'codUsuario': id_personaje
            },
            dataType: "JSON",
            success: function (json) {
                if (json.success == true) {
                    console.log(json.mensaje);
                    for (var indice = 0; indice < json.datos.length; indice++) {
                        var element = json.datos[indice];
                        if (parseInt(element.total_periodo, 10) < parseInt(pension_valor, 10)) {
                            para_select_periodos += '<option value="' + element.id_periodofk + '">' + element.nombre_periodo + '</option>';
                            arrayCompleto.push({
                                id_periodo: element.id_periodofk,
                                nombre_periodo: element.nombre_periodo,
                                saldo_pagado: parseInt(element.total_periodo, 10),
                                valor_tope: parseInt(pension_valor, 10)
                            });
                        }
                    }
                    un_periodo = json.datos[0].id_periodofk
                } else {
                    console.error(json.mensaje);
                }
            }
        });
    }, 200);
    setTimeout(() => {
        $.ajax({
            url: "Pasando/Cuchilla/proximos_periodos",
            type: "POST",
            data: {
                'id_periodo': un_periodo
            },
            dataType: "JSON",
            success: function (json) {
                if (json.success == true) {
                    console.log(json.mensaje);
                    for (var indice = 0; indice < json.datos.length; indice++) {
                        var element = json.datos[indice];
                        para_select_periodos += '<option value="' + element.id_periodo + '">' + element.periodo + '</option>';
                        arrayCompleto.push({
                            id_periodo: element.id_periodo,
                            nombre_periodo: element.periodo,
                            saldo_pagado: 0,
                            valor_tope: parseInt(pension_valor, 10)
                        });
                    }
                } else {
                    console.error(json.mensaje);
                }
            }
        });

    }, 600);
    setTimeout(() => {
        $("#periodo_pago").html(para_select_periodos);
    }, 800);
}

function abrir_modal_edit_estado_periodo(modo, id_periodo, estado) {//revisar
    $("#id_periodo_edit_del").val(id_periodo);
    if (modo == "EDIT") {
        $("#titulo_edit_estado_periodo").html("Editar estado del periodo");
        $("#select_estado_periodo_edit").val(estado);
        $("#cuerpo_eliminar_periodo").hide();//
        $("#cuerpo_edit_estado_periodo").show();
    } else if (modo == "DEL") {
        $("#titulo_edit_estado_periodo").html("Eliminar definitivamente");
        $("#cuerpo_eliminar_periodo").show();
        $("#cuerpo_edit_estado_periodo").hide();
    }

    $("#edit_estado_periodo").modal("show");
}

function abrir_modal_detalle_periodo(modo, id_periodo) {//revisar
    $("#id_periodo_edit_del").val(id_periodo);
    if (modo == "EDIT") {
        $("#titulo_detalle_periodo").html("Editar estado del periodo");
        $("#cuerpo_eliminar_detalle_periodo").hide();
        $("#cuerpo_detalle_periodo").show();
    } else if (modo == "DEL") {
        $("#titulo_detalle_periodo").html("Eliminar definitivamente");
        $("#cuerpo_eliminar_detalle_periodo").show();
        $("#cuerpo_detalle_periodo").hide();
    }
    $("#modal_detalle_periodo").modal("show");
}

function montar_historial(inscripcion) {//revisar
    $.ajax({
        url: "Pasando/Cuchilla/montar_historial_pagos_estudiante",
        type: "POST",
        data: {
            'codUsuario': inscripcion
        },
        dataType: "JSON",
        success: function (json) {
            if (json.success == true) {
                if ((json.consulta_periodos_global).length > 0) {
                    $("#general_periodo_tabla").html("");
                    var arreglo = json.consulta_periodos_global;
                    var el_html = "";
                    for (var i = 0; i < arreglo.length; i++) {
                        el_html += "<tr>";//apertura tr
                        el_html += "<td>";//apertura
                        el_html += arreglo.length - i;
                        el_html += "</td>";//cierre
                        el_html += "<td>";//apertura
                        el_html += arreglo[i].periodo;
                        el_html += "</td>";//cierre
                        el_html += "<td>";//apertura
                        el_html += "$ " + agregarComasSeparaMiles(arreglo[i].valor);
                        el_html += "</td>";//cierre
                        el_html += "<td>";//apertura
                        el_html += (arreglo[i].estado == "1") ? ('EN CAJA') : ((arreglo[i].estado == "2") ? ('DEVUELTO') : ((arreglo[i].estado == "3") ? ('CONGELADO') : ("ERROR")));
                        el_html += "</td>";//cierre
                        el_html += '<td class="reduce-ir-derecha">';
                        el_html += '<div title="Editar" class="fa fa-edit warning-1 es-btn" onclick="abrir_modal_edit_estado_periodo(\'EDIT\', ' + arreglo[i].id_periodo_fk + ', ' + arreglo[i].estado + ')"></div>';
                        el_html += '<div title="Eliminar" class="fa fa-trash-o danger-1 es-btn" onclick="abrir_modal_edit_estado_periodo(\'DEL\', ' + arreglo[i].id_periodo_fk + ', ' + arreglo[i].estado + ')"></div>';
                        el_html += "</td>";//cierre
                        el_html += "</tr>";//cierre tr
                    }
                    $("#general_periodo_tabla").html(el_html);
                } else {
                    $("#general_periodo_tabla").html('<tr><td colspan="100%">No hay resultados</td></tr>');
                }
                if ((json.consulta_periodos_detalle).length > 0) {
                    $("#detalles_periodo_tabla").html("");
                    var detalles_periodo_tabla = json.consulta_periodos_detalle;
                    var el_html_1 = "";
                    for (var j = 0; j < detalles_periodo_tabla.length; j++) {
                        // detalles_periodo_tabla[j];
                        el_html_1 += "<tr>";//apertura tr
                        el_html_1 += '<td>';//apertura
                        el_html_1 += detalles_periodo_tabla.length - j;
                        el_html_1 += '</td>';//cierre
                        el_html_1 += "<td>";//apertura
                        el_html_1 += detalles_periodo_tabla[j].referencia_pago;
                        el_html_1 += "</td>";//cierre
                        el_html_1 += "<td>";//apertura
                        el_html_1 += detalles_periodo_tabla[j].periodo;
                        el_html_1 += "</td>";//cierre
                        el_html_1 += "<td>";//apertura
                        el_html_1 += "$ " + agregarComasSeparaMiles(detalles_periodo_tabla[j].valor);
                        el_html_1 += "</td>";//cierre
                        el_html_1 += "<td>";//apertura
                        var imagen = ((detalles_periodo_tabla[j].imagen_transaccion).length > 4) ? ('<br><img src="' + detalles_periodo_tabla[j].imagen_transaccion + '" width="100%" height="auto" alt="imagen">') : ('');
                        el_html_1 += '<div class="classes">Ver comentario <div class="contenido_comentario" style="display:none;">' + detalles_periodo_tabla[j].comentarios + imagen + '</div></div>';
                        //el_html_1 += '<button class="btn btn-sm btn-primary" onclick="comentarios(\''+ detalles_periodo_tabla[j].comentarios +'\')">Ver comentario</button>';
                        el_html_1 += "</td>";//cierre
                        el_html_1 += "<td>";//apertura
                        el_html_1 += detalles_periodo_tabla[j].fecha;
                        el_html_1 += "</td>";//cierre
                        el_html_1 += "<td>";//apertura
                        el_html_1 += (detalles_periodo_tabla[j].estado == "1") ? ('EN CAJA') : ((detalles_periodo_tabla[j].estado == "2") ? ('DEVUELTO') : ((detalles_periodo_tabla[j].estado == "3") ? ('CONGELADO') : ("ERROR")));
                        el_html_1 += "</td>";//cierre
                        el_html_1 += '<td class="reduce-ir-derecha">';//apertura
                        el_html_1 += '<div title="Editar" class="fa fa-edit warning-1 es-btn" onclick="abrir_modal_detalle_periodo(\'EDIT\', ' + detalles_periodo_tabla[j].id_periodo_fk + ', ' + detalles_periodo_tabla[j].estado + ')"></div>';
                        el_html_1 += '<div title="Eliminar" class="fa fa-trash-o danger-1 es-btn" onclick="abrir_modal_detalle_periodo(\'DEL\', ' + detalles_periodo_tabla[j].id_periodo_fk + ', ' + detalles_periodo_tabla[j].estado + ')"></div>';
                        el_html_1 += "</td>";//cierre
                        el_html_1 += "</tr>";//cierre tr
                    }
                    $("#detalles_periodo_tabla").html(el_html_1);
                    addEvenlisternerClasses();
                } else {
                    $("#detalles_periodo_tabla").html('<tr><td colspan="100%">No hay resultados</td></tr>');
                }
                if ((json.consulta_otros_global).length > 0) {
                    $("#general_otros_tabla").html("");
                    var otros_global = json.consulta_otros_global;
                    var el_html_2 = '';
                    for (let k = 0; k < otros_global.length; k++) {
                        el_html_2 += '<tr>';//apertura tr
                        el_html_2 += '<td>';//apertura
                        el_html_2 += otros_global.length - k;
                        el_html_2 += '</td>';//cierre
                        el_html_2 += '<td>';//apertura
                        el_html_2 += otros_global[k].nombre_concepto;
                        el_html_2 += '</td>';//cierre
                        el_html_2 += '<td>';//apertura
                        el_html_2 += '$ ' + agregarComasSeparaMiles(otros_global[k].valor_transaccion);
                        el_html_2 += '</td>';//cierre
                        el_html_2 += "<td>";//apertura
                        el_html_2 += (otros_global[k].estado_transaccion == "1") ? ('EN CAJA') : ((otros_global[k].estado_transaccion == "2") ? ('DEVUELTO') : ((otros_global[k].estado_transaccion == "3") ? ('CONGELADO') : ("ERROR")));
                        el_html_2 += "</td>";//cierre
                        el_html_2 += '<td class="reduce-ir-derecha">';//apertura
                        el_html_2 += '<div title="Editar" class="fa fa-edit warning-1 es-btn" onclick="abrir_modal_concepto_global(\'EDIT\', ' + 'hola' + ', ' + 'hola' + ')"></div>';
                        el_html_2 += '<div title="Eliminar" class="fa fa-trash-o danger-1 es-btn" onclick="abrir_modal_concepto_global(\'DEL\', ' + 'hola' + ', ' + 'hola' + ')"></div>';
                        el_html_2 += "</td>";//cierre
                        el_html_2 += '</tr>';//cierre tr
                        //otros_global[k];
                    }
                    $("#general_otros_tabla").html(el_html_2);
                } else {
                    $("#general_otros_tabla").html('<tr><td colspan="100%">No hay resultados</td></tr>');
                }
                if ((json.consulta_otros_detalle).length > 0) {
                    $("#detalles_otros_tabla").html("");
                    var detalles_otros = json.consulta_otros_detalle;
                    var el_html_3 = "";
                    for (let l = 0; l < detalles_otros.length; l++) {
                        el_html_3 += "<tr>";//apertura tr
                        el_html_3 += '<td>';//apertura
                        el_html_3 += detalles_otros.length - l;
                        el_html_3 += '</td>';//cierre
                        el_html_3 += '<td>';//apertura
                        el_html_3 += detalles_otros[l].referencia_pago;
                        el_html_3 += '</td>';//cierre
                        el_html_3 += '<td>';//apertura
                        el_html_3 += detalles_otros[l].nombre_concepto;
                        el_html_3 += '</td>';//cierre
                        el_html_3 += '<td>';//apertura
                        el_html_3 += '$ ' + agregarComasSeparaMiles(detalles_otros[l].valor_transaccion);
                        el_html_3 += '</td>';//cierre
                        el_html_3 += "<td>";//apertura
                        var imagen = ((detalles_otros[l].imagen_transaccion).length > 4) ? ('<br><img src="' + detalles_otros[l].imagen_transaccion + '" width="100%" height="auto" alt="imagen">') : ('');
                        el_html_3 += '<div class="classes_1">Ver comentario <div class="contenido_comentario_1" style="display:none;">' + detalles_otros[l].comentarios + imagen + '</div></div>';
                        //el_html_3 += '<button class="btn btn-sm btn-primary" onclick="comentarios(\''+ detalles_periodo_tabla[j].comentarios +'\')">Ver comentario</button>';
                        el_html_3 += "</td>";//cierre
                        el_html_3 += '<td>';//apertura
                        el_html_3 += detalles_otros[l].fecha_transaccion;
                        el_html_3 += '</td>';//cierre
                        el_html_3 += "<td>";//apertura
                        el_html_3 += (detalles_otros[l].estado_transaccion == "1") ? ('EN CAJA') : ((detalles_otros[l].estado_transaccion == "2") ? ('DEVUELTO') : ((detalles_otros[l].estado_transaccion == "3") ? ('CONGELADO') : ("ERROR")));
                        el_html_3 += "</td>";//cierre
                        el_html_3 += '<td class="reduce-ir-derecha">';//apertura
                        el_html_3 += '<div title="Editar" class="fa fa-edit warning-1 es-btn" onclick="abrir_modal_concepto_global(\'EDIT\', ' + 'hola' + ', ' + 'hola' + ')"></div>';
                        el_html_3 += '<div title="Eliminar" class="fa fa-trash-o danger-1 es-btn" onclick="abrir_modal_concepto_global(\'DEL\', ' + 'hola' + ', ' + 'hola' + ')"></div>';
                        el_html_3 += "</td>";//cierre
                        el_html_3 += "</tr>";//cierre tr

                    }
                    $("#detalles_otros_tabla").html(el_html_3);
                    addEvenlisternerClasses_1();
                } else {
                    $("#detalles_otros_tabla").html('<tr><td colspan="100%">No hay resultados</td></tr>');
                }
            } else {
                toastr.error("montar_historial");
            }
        }
    });
}

function addEvenlisternerClasses() {//revisar
    var classes = document.getElementsByClassName("classes");
    for (let e = 0; e < classes.length; e++) {
        classes[e].addEventListener('click', (evento) => {
            comentarios(e);
        });
    }
}

function comentarios(e) {//revisar
    var contenido = document.getElementsByClassName("contenido_comentario");
    var html = contenido[e].innerHTML;
    $("#modal_el_comentario").modal("show");
    $("#cuerpo_modal_el_comentario").html(html);
}

function addEvenlisternerClasses_1() {//revisar
    var classes = document.getElementsByClassName("classes_1");
    for (let e = 0; e < classes.length; e++) {
        classes[e].addEventListener('click', (evento) => {
            comentarios_1(e);
        });
    }
}

function comentarios_1(e) {//revisar
    var contenido = document.getElementsByClassName("contenido_comentario_1");
    var html = contenido[e].innerHTML;
    $("#modal_el_comentario").modal("show");
    $("#cuerpo_modal_el_comentario").html(html);
}

function seleccionarEstudiante(inscripcion, programa_id, nombreEstudiante, identificacion, programa_nombre, programa_valor, pension_valor, descuento_programa, descuento_pension, seguro, area_programa, id_periodo, periodo, valor_pagado_matricula, entidad, ticket_matricula, observacion_matricula, quien_matricula, cuando_matricula) {//hecho
    $("#info_periodo").hide();
    $("#resultados_individuales").show();
    hay_copia_matricula(inscripcion, entidad, valor_pagado_matricula, id_periodo, ticket_matricula, observacion_matricula, quien_matricula, cuando_matricula, pension_valor);
    relacion_por_periodo(inscripcion, pension_valor);
    setTimeout(() => {
        consultarSaldoPendiente(inscripcion);
        montar_historial(inscripcion);
    }, 1500);
    $(".desactivarC").fadeIn(500);
    var texto_boton = $("#btn_universal").html();
    if (texto_boton == 'Buscar') {
        $("#contenido_menu").hide();
        $("#vista_agregar_pagos_estudiante").show();
        $("#titulo_modal_aggPago").html(nombreEstudiante + ' - ' + identificacion);
        $("#programa_estudiante").html(programa_nombre);
        $("#valor_programa").html('$' + agregarComasSeparaMiles(programa_valor));
        $("#valor_pension").html('$' + agregarComasSeparaMiles(pension_valor));
        $("#valor_programa_descuento").html('$' + agregarComasSeparaMiles(descuento_programa));
        $("#valor_pension_descuento").html('$' + agregarComasSeparaMiles(descuento_pension));
        $("#valor_seguro").html('$' + agregarComasSeparaMiles(seguro));
        vaciar_campos_agregar_pago();
    } else {
        $("#contenido_menu").hide();
    }
    $(".desactivarC").fadeOut(1000);
    ESTUDIANTE = { ID: inscripcion, ID_PROGRAMA: programa_id, NOMBRE_ESTUDIANTE: nombreEstudiante, NUMERO_DOCUMENTO: identificacion, NOMBRE_PROGRAMA: programa_nombre, VALOR_PROGRAMA: programa_valor, DESCUENTO_PROGRAMA: descuento_programa, DESCUENTO_PENSION: descuento_pension, SEGURO: seguro, AREA_PROGRAMA: area_programa, ID_PERIODO_MATRICULA: id_periodo, PERIODO: periodo, SALDO_PENDIENTE: 0, PENSION: parseInt(pension_valor, 10) };
}

function sondeoPagos(id_inscripcion, id_periodo) { // no se esta usando aun
    $.ajax({
        url: "Pasando/Cuchilla/sondeoPagos",
        type: "POST",
        data: {
            'codUsuario': id_inscripcion,
            'id_periodo': id_periodo
        },
        dataType: "JSON",
        success: function (json) {
            if (json.success == true) {
                var valor_pagado_matricula = json.valor_pagado_matricula;
            } else {
                toastr.error(json.mensaje);
            }
        }
    });
}

$("#btn_volver_2").click(() => {//hecho
    $(".desactivarC").fadeIn(500);
    $("#contenido_menu").show();
    $("#vista_agregar_pagos_estudiante").hide();
    $("#resultados_individuales").hide();
    $(".desactivarC").fadeOut(1000);
});

$("#btn_volver_1").click(() => {//hecho
    $(".desactivarC").fadeIn(500);
    $("#contenido_menu").show();
    $("#vista_historial_pagos_estudiante").hide();
    $(".desactivarC").fadeOut(1000);
});

function buscar_estudiantes(id_elemento) {//hecho
    var texto_input_busqueda = $.trim($("#" + id_elemento).val());
    $.ajax({
        url: "Pasando/Cuchilla/ListarEstudiantes",
        type: "POST",
        data: {
            'campo_busqueda': texto_input_busqueda
        },
        dataType: "JSON",
        success: function (json) {
            if (json.success == true) {
                toastr.success(json.mensaje);
            } else {
                toastr.error(json.mensaje);
            }
        }
    });
}

document.getElementById('comentarios_pago').addEventListener('paste', (e) => {// hecho
    //pegar sin formato, usar solo texto
    e.preventDefault();
    var text = '';
    if (e.clipboardData || e.originalEvent.clipboardData) {
        text = (e.originalEvent || e).clipboardData.getData('text/plain');
    } else if (window.clipboardData) {
        text = window.clipboardData.getData('Text');
    }
    if (document.queryCommandSupported('insertText')) {
        document.execCommand('insertText', false, text);
    } else {
        document.execCommand('paste', false, text);
    }
});