
$(document).ready(function () {
    combobox("elemento_inventario", "Inventarios/Inventario/CargarTodosElementos", "Seleccione elemento...");
    combobox("elemento_inventario2", "Inventarios/Inventario/CargarTodosElementos", "Seleccione elemento...");
    combobox("busqueda_sede", "Inventarios/Inventario/ListarSede", "Seleccione Sede...");
    combobox("sede_ambiente", "Inventarios/Inventario/ListarSede", "Seleccione Sede...");
    combobox("marca_inventario", "Inventarios/Inventario/ListarMarca", "Seleccione Marca...");
    combobox("sede_ambiente2", "Inventarios/Inventario/ListarSede", "Seleccione Sede...");
    combobox("busqueda_sede_agrupado", "Inventarios/Inventario/ListarSede", "Seleccione Sede...");

    combobox("marca_inventario2", "Inventarios/Inventario/ListarMarca", "Seleccione Marca...");
    combobox("tipo_ambiente2", "Inventarios/Inventario/ListarTipoAmbiente", "Seleccione un tipo de ambientes...");
    combobox('ambiente_inventario2', 'Inventarios/Inventario/ListarAmbiente', 'Seleccione un ambiente');
    CargarTipoAmbientes();
    CargarTipoAmbientes2();
    CargarAmbientes();
    CargarAmbientes2();
    NoAplica();
    NoAplicaSerial();
    CargarAmbienteSede();
});

//en proceso
function imprSelec(nombre) {
    $(".desactivarC").fadeIn(500);
    $(".desactivarC").fadeOut(500);
    var ficha = document.getElementById(nombre);
    var ventimp = window.open(' ', 'popimpr');
    ventimp.document.write(ficha.innerHTML);
    setTimeout(() => {
        ventimp.document.close();
        ventimp.print();
        ventimp.close();
    }, 300);

}


function hacerTranslado(id, codigo) {
    $(".desactivarC").fadeIn(500);
    $(".desactivarC").fadeOut(500);
    var navegadores = document.getElementById('navegadores');
    var encabezado_buscador = document.getElementById('encabezado_buscador');
    var resultado = document.getElementById('resultado');
    var modal_translado = document.getElementById('modal_translado');
    navegadores.style.display = "none";//
    resultado.style.display = "none";//
    encabezado_buscador.style.display = "none";//
    modal_translado.style.display = "block";
    $.ajax({
        url: 'developer/Models/modal_translado.php',
        dataType: "html",
        error: function () { alert("error petición ajax"); },
        success: function (data) {
            $("#modal_translado").empty();
            $("#modal_translado").append(data).fadeIn(500);
        }
    });
    $("#Informacion_modal_translado").modal('show');
    setTimeout(() => {
        $("#identificador_activo").val(id);
        $("#codigo_activo").val(codigo);
        $("#fecha_expedicion_translado").val(fecha());
        $("#hora_expedicion_translado").val(hora());
    }, 500);

}
function fecha() {// DD/MM/AAAA
    var fecha = new Date(), dia, mes, anio = fecha.getFullYear();
    fecha.getDate() < 10 ? dia = '0' + fecha.getDate() : dia = fecha.getDate();
    fecha.getMonth() + 1 < 10 ? mes = '0' + fecha.getMonth() + 1 : mes = fecha.getMonth() + 1;
    return dia + '/' + mes + '/' + anio;
}
function hora() {// HH:mm
    var tiempo = new Date(), hora, minutos;
    tiempo.getHours() < 10 ? hora = '0' + tiempo.getHours() : hora = tiempo.getHours();
    tiempo.getMinutes() < 10 ? minutos = '0' + tiempo.getMinutes() : minutos = tiempo.getMinutes();
    return hora + ':' + minutos;
}
function cancelarTranslado() {
    $(".desactivarC").fadeIn(500);
    $(".desactivarC").fadeOut(500);
    setTimeout(() => {
        var navegadores = document.getElementById('navegadores');
        var modal_translado = document.getElementById('modal_translado');
        var encabezado_buscador = document.getElementById('encabezado_buscador');
        var resultado = document.getElementById('resultado');
        navegadores.style.display = "block";//
        resultado.style.display = "block";//
        encabezado_buscador.style.display = "block";//
        modal_translado.style.display = "none";
        
    }, 500);

}
function valorRadio(radio) {//hecho
    var radioV = document.getElementsByName(radio);
    var retorno = '';
    for (var i = 0; i < radioV.length; i++) {
        if (radioV[i].checked) {
            retorno = radioV[i].getAttribute('value');
            break;
        }
    }
    return retorno;
}
function guardar_mantenimiento() {//hecho
    $(".desactivarC").fadeIn(500);
    $(".desactivarC").fadeOut(500);
    var identificador_activo = $("#identificador_activo").val();
    var codigo_activo = $("#codigo_activo").val();
    var fecha_expedicion_translado = $("#fecha_expedicion_translado").val();
    var hora_expedicion_translado = $("#hora_expedicion_translado").val();

    var radio_mantenimiento = valorRadio('radio_mantenimiento');
    var radio_repuesto = valorRadio('radio_repuesto');
    var fecha_mantenimiento = $.trim($("#fecha_mantenimiento").val());
    var descripcion_repuesto = $.trim($("#descripcion_repuesto").val());
    var descripcion_falla = $.trim($("#descripcion_falla").val());
    var descripcion_trabajo = $.trim($("#descripcion_trabajo").val());
    if (radio_mantenimiento == '') {
        toastr.error("Elija el tipo de mantenimiento");
    } else if (radio_repuesto == '') {
        toastr.error("Responda si hubo o no cambio de repuestos")
    } else if (fecha_mantenimiento == '') {
        toastr.error('Elija o escriba la fecha')
    } else if (descripcion_repuesto == '') {
        toastr.error('Indique o describa el o los repuestos');
    } else if (descripcion_falla == '') {
        toastr.error('Indique o describa las fallas');
    } else if (descripcion_trabajo == '') {
        toastr.error('Falta observaciones sobre el trabajo');
    } else {
        $.ajax({
            url: "Inventarios/Inventario/guardar_mantenimiento",
            type: "POST",
            data: {
                'radio_mantenimiento': radio_mantenimiento,
                'radio_repuesto': radio_repuesto,
                'fecha_mantenimiento': fecha_mantenimiento,
                'descripcion_repuesto': descripcion_repuesto,
                'descripcion_falla': descripcion_falla,
                'descripcion_trabajo': descripcion_trabajo,
                'identificador_activo': identificador_activo,
                'codigo_activo': codigo_activo,
                'fecha_expedicion_translado': fecha_expedicion_translado,
                'hora_expedicion_translado': hora_expedicion_translado
            },
            dataType: "JSON",
            success: function (resp) {
                
                if (resp.success == true) {
                    toastr.success(resp.mensaje);
                    ir_mantenimiento_elemento();
                } else {
                    toastr.error(resp.mensaje);
                }
            }
        });
    }
}
function registrar_mantenimiento(id, codigo) {
    $(".desactivarC").fadeIn(500);
    $(".desactivarC").fadeOut(500);
    $.ajax({
        url: 'developer/Models/modal_hoja_vida.php',
        dataType: "html",
        error: function () { alert("error petición ajax"); },
        success: function (data) {
            $("#mis_reparaciones").empty();
            $("#mis_reparaciones").append(data).fadeIn(500);
        }
    });
    setTimeout(() => {
        $("#identificador_activo").val(id);
        $("#codigo_activo").val(codigo);
        $("#fecha_expedicion_translado").val(fecha());
        $("#hora_expedicion_translado").val(hora());
        
    }, 500);
    ir_elemento_mantenimiento();
}
function ir_mantenimiento_elemento() {//hecho
    $(".desactivarC").fadeIn(500);
    $(".desactivarC").fadeOut(500);
    var navegadores = document.getElementById('navegadores');
    var encabezado_buscador = document.getElementById('encabezado_buscador');
    var resultado = document.getElementById('resultado');
    var mis_reparaciones = document.getElementById('mis_reparaciones');
    navegadores.style.display = "block";//
    resultado.style.display = "block";//
    encabezado_buscador.style.display = "block";//
    mis_reparaciones.style.display = "none";
}
function ir_elemento_mantenimiento() {//hecho
    var navegadores = document.getElementById('navegadores');
    var encabezado_buscador = document.getElementById('encabezado_buscador');
    var resultado = document.getElementById('resultado');
    var mis_reparaciones = document.getElementById('mis_reparaciones');
    navegadores.style.display = "none";//
    resultado.style.display = "none";//
    encabezado_buscador.style.display = "none";//
    mis_reparaciones.style.display = "block";
}
function confirmarTranslado() {//hecho
    $(".desactivarC").fadeIn(500);
    $(".desactivarC").fadeOut(500);
    var identificador_activo = $("#identificador_activo").val();
    var codigo_activo = $("#codigo_activo").val();
    var fecha_expedicion_translado = $("#fecha_expedicion_translado").val();
    var hora_expedicion_translado = $("#hora_expedicion_translado").val();

    var radio_translado = valorRadio('radio_translado');
    var fecha_salida = $("#fecha_salida").val();
    var fecha_entrada = $("#fecha_entrada").val();
    var hora_salida = $("#hora_salida").val();
    var hora_entrada = $("#hora_entrada").val();
    var responsable_activo_translado = $.trim($("#responsable_activo_translado").val());
    var area_solicitante_activo_translado = $.trim($("#area_solicitante_activo_translado").val());
    var motivo_activo_translado = $.trim($("#motivo_activo_translado").val());
    var descripcion_activo_translado = $.trim($("#descripcion_activo_translado").val());
    var observaciones_activo_translado = $.trim($("#observaciones_activo_translado").val());

    if (radio_translado == '') {
        toastr.error('Elija el tipo de salida');
    } else if (fecha_salida == '') {
        toastr.error('Elija fecha de salida');
        $("#fecha_salida").focus();
    } else if (fecha_entrada == '') {
        toastr.error('Elija fecha de entrada');
        $("#fecha_entrada").focus();
    } else if (hora_salida == '') {
        toastr.error('Elija la hora de salida');
        $("#hora_salida").focus();
    } else if (hora_entrada == '') {
        toastr.error('Elija la hora de entrada');
        $("#hora_entrada").focus();
    } else if (responsable_activo_translado == '') {
        toastr.error('Escriba el nombre del responsable');
        $("#responsable_activo_translado").focus();
    } else if (area_solicitante_activo_translado == '') {
        toastr.error('Escriba el area del solicitante');
        $("#area_solicitante_activo_translado").focus();
    } else if (motivo_activo_translado == '') {
        toastr.error('Escriba el motivo del translado');
        $("#motivo_activo_translado").focus();
    } else if (descripcion_activo_translado == '') {
        toastr.error('Haga una breve descripción del activo');
        $("#descripcion_activo_translado").focus();
    } else if (observaciones_activo_translado == '') {
        toastr.error('Agrega una observación para el control de etiquetas');
        $("#observaciones_activo_translado").focus();
    } else {
        var f_s = new Date(fecha_salida + ' ' + hora_salida)
        var f_e = new Date(fecha_entrada + ' ' + hora_entrada)

        if (f_s > f_e) {
            toastr.error('Fechas erradas por favor intenta con valores validos');
        } else {
            $.ajax({
                url: "Inventarios/Inventario/guardarTranslado",
                type: "POST",
                data: {
                    'fecha_salida': fecha_salida,
                    'fecha_entrada': fecha_entrada,
                    'hora_salida': hora_salida,
                    'hora_entrada': hora_entrada,
                    'responsable_activo_translado': responsable_activo_translado,
                    'area_solicitante_activo_translado': area_solicitante_activo_translado,
                    'motivo_activo_translado': motivo_activo_translado,
                    'descripcion_activo_translado': descripcion_activo_translado,
                    'observaciones_activo_translado': observaciones_activo_translado,
                    'identificador_activo': identificador_activo,
                    'codigo_activo': codigo_activo,
                    'fecha_expedicion_translado': fecha_expedicion_translado,
                    'hora_expedicion_translado': hora_expedicion_translado,
                    'radio_translado': radio_translado
                },
                dataType: "JSON",
                success: function (resp) {
                    
                    if (resp.success == true) {
                        toastr.success(resp.mensaje);
                        cancelarTranslado();
                    } else {
                        toastr.error(resp.mensaje);
                    }
                }
            });
        }
    }
}
function volver_vista_translado() {
    $(".desactivarC").fadeIn(500);
    var modal_translado = document.getElementById('modal_translado');
    var mi_historial_translados = document.getElementById('mi_historial_translados');
    modal_translado.style.display = 'block';
    mi_historial_translados.style.display = 'none';
    $(".desactivarC").fadeOut(500);
}
function historial_mantenimiento() {
    $(".desactivarC").fadeIn(500);
    $(".desactivarC").fadeOut(500);
    var mis_reparaciones = document.getElementById('mis_reparaciones');
    var mis_reparaciones_historial = document.getElementById('mis_reparaciones_historial');
    mis_reparaciones.style.display = 'none';
    mis_reparaciones_historial.style.display = 'block';

    var identificador_activo = $("#identificador_activo").val();
    $.ajax({
        url: "developer/Models/mis_reparaciones_historial.php",
        type: "POST",
        data: {
            'identificador_activo': identificador_activo
        },
        dataType: "html",
        error: function () { alert("error petición ajax"); },
        success: function (data) {
            
            $("#mis_reparaciones_historial").empty();
            $("#mis_reparaciones_historial").append(data).fadeIn(5000);
        }
    });
}
function volver_vista_mantenimiento() {
    $(".desactivarC").fadeIn(500);
    var mis_reparaciones = document.getElementById('mis_reparaciones');
    var mis_reparaciones_historial = document.getElementById('mis_reparaciones_historial');
    mis_reparaciones.style.display = 'block';
    mis_reparaciones_historial.style.display = 'none';
    $(".desactivarC").fadeOut(500);
}
function historial_translados() {
    $(".desactivarC").fadeIn(500);
    $(".desactivarC").fadeOut(500);
    var modal_translado = document.getElementById('modal_translado');
    var mi_historial_translados = document.getElementById('mi_historial_translados');
    modal_translado.style.display = 'none';
    mi_historial_translados.style.display = 'block';

    var identificador_activo = $("#identificador_activo").val();
    $.ajax({
        url: "developer/Models/historial_translados.php",
        type: "POST",
        data: {
            'identificador_activo': identificador_activo
        },
        dataType: "html",
        error: function () { alert("error petición ajax"); },
        success: function (data) {
            
            $("#mi_historial_translados").empty();
            $("#mi_historial_translados").append(data).fadeIn(5000);
        }
    });
}
//en proceso

function NoAplica() {
    $("#na").click(function () {
        if (document.getElementById('cod_inventario').disabled) {
            cod_inventario.disabled = false;
            $("#na").prop("checked", false);

        } else {
            cod_inventario.disabled = true;
            $("#cod_inventario").val("");
        }
    });

}
function NoAplicaSerial() {
    $("#naserie").click(function () {
        if (document.getElementById('serie_inventario').disabled) {
            serie_inventario.disabled = false;
            $("#naserie").prop("checked", false);

        } else {
            serie_inventario.disabled = true;
            $("#serie_inventario").val("");
        }
    });

}
function CargarTipoAmbientes() {
    $("#sede_ambiente").change(function () {
        var Sede = " ";
        var TpAmbiente = " ";
        combobox("tipo_ambiente", "Inventarios/Inventario/ListarTipoAmbiente", "Seleccione un tipo de ambientes...");
        combobox('ambiente_inventario', 'Inventarios/Inventario/CargarTodosAmbiente?sede_ambiente=' + Sede + '&tipo_ambiente=' + TpAmbiente, 'Seleccione un ambiente...');
    });
}

function CargarTipoAmbientes2() {

    $("#sede_ambiente2").change(function () {
        var Sede = " ";
        var TpAmbiente = " ";
        combobox("tipo_ambiente2", "Inventarios/Inventario/ListarTipoAmbiente", "Seleccione un tipo de ambientes...");
        combobox('ambiente_inventario', 'Inventarios/Inventario/CargarTodosAmbiente?sede_ambiente=' + Sede + '&tipo_ambiente=' + TpAmbiente, 'Seleccione un ambiente...');
    });
}
function CargarAmbientes() {

    $("#tipo_ambiente").change(function () {

        var TpAmbiente = $("#tipo_ambiente").val();
        var Sede = $("#sede_ambiente").val();
        combobox('ambiente_inventario', 'Inventarios/Inventario/CargarTodosAmbiente?sede_ambiente=' + Sede + '&tipo_ambiente=' + TpAmbiente, 'Seleccione un ambiente...');
    });

}
function CargarAmbientes2() {
    $("#tipo_ambiente2").change(function () {
        var TpAmbiente = $("#tipo_ambiente2").val();
        var Sede = $("#sede_ambiente2").val();
        combobox('ambiente_inventario2', 'Inventarios/Inventario/CargarTodosAmbiente?sede_ambiente=' + Sede + '&tipo_ambiente=' + TpAmbiente, 'Seleccione un ambiente...');
    });
}

function CargarAmbienteSede() {

    $("#busqueda_sede").change(function () {
        var Sede = $("#busqueda_sede").val();
        combobox('busqueda_area', 'Inventarios/Inventario/CargarAmbienteSede?sede_ambienteR=' + Sede, 'Seleccione un Area...');
    });

}

// función para el registro de inventario
function RegistrarInventario() {

    var NoAplica = $('input:radio[name=noaplica]:checked').val();
    var NoAplicaSerial = $('input:radio[name=noaplicaserie]:checked').val();
    var cod_inventario = $("#cod_inventario").val();
    var cant_inventario = $("#cant_inventario").val();
    var tipo_ambiente = $("#tipo_ambiente").val();
    var ambiente_inventario = $("#ambiente_inventario").val();
    var tipo_recurso = $("#tipo_recurso").val();
    var sede_ambiente = $("#sede_ambiente").val();
    var elemento_inventario = $("#elemento_inventario").val();
    var marca_inventario = $("#marca_inventario").val();
    var serie_inventario = $("#serie_inventario").val();
    var fecha_entrada = $("#fecha_entrada").val();
    var funcionales = $('input:radio[name=funcionales]:checked').val();
    var fisicas = $('input:radio[name=fisicas]:checked').val();
    var observaciones = $("#observaciones").val();

    if (($.trim(cod_inventario) == "") && ($.trim(NoAplica) == "")) {
        toastr.error("Por favor, ingrese el codigo.");
        $("#cod_inventario").focus();
    } else if ($.trim(cant_inventario) == "") {
        toastr.error("Por favor, ingrese la cantidad.");
        $("#cant_inventario").focus();
    } else if ($.trim(tipo_ambiente) == "") {
        toastr.error("Por favor, Seleccione el tipo de ambiente.");
        $("#tipo_ambiente").focus();
    } else
        if ($.trim(ambiente_inventario) == "") {
            toastr.error("Por favor, Seleccione el ambiente.");
            $("#ambiente_inventario").focus();
        } else if ($.trim(tipo_recurso) == "") {
            toastr.error("Por favor, Seleccione el tipo de recurso.");
            $("#tipo_recurso").focus();
        } else if ($.trim(sede_ambiente) == "") {
            toastr.error("Por favor, Seleccione la sede del elemento.");
            $("#sede_ambiente").focus();
        } else if ($.trim(elemento_inventario) == "") {
            toastr.error("Por favor, digite el nombre del elemento.");
            $("#elemento_inventario").focus();
        } else if ($.trim(marca_inventario) == "") {
            toastr.error("Por favor, Seleccione la marca del elemento.");
            $("#marca_inventario").focus();
        } else if (($.trim(serie_inventario) == "") && ($.trim(NoAplicaSerial) == "")) {
            toastr.error("Por favor, Digite el serial de elemento.");
            $("#serie_inventario").focus();
        } else if ($.trim(fecha_entrada) == "") {
            toastr.error("Por favor, Seleccione la fecha de entrada.");
            $("#fecha_entrada").focus();
        } else if ($.trim(funcionales) == "") {
            toastr.error("Por favor, Seleccione la caracteristica funcional.");
            $("#funcionales").focus();
        } else if ($.trim(fisicas) == "") {
            toastr.error("Por favor, Seleccione la caracteristica fisica.");
            $("#fisicas").focus();
        } else {
            $(".desactivarC").fadeIn(500);
            $.ajax({
                url: "Inventarios/Inventario/RegistrarInventario",
                type: "POST",
                data: {
                    'noaplicaserial': NoAplicaSerial,
                    'noaplica': NoAplica,
                    'cod_inventario': cod_inventario,
                    'cant_inventario': cant_inventario,
                    'tipo_ambiente': tipo_ambiente,
                    'ambiente_inventario': ambiente_inventario,
                    'tipo_recurso': tipo_recurso,
                    'sede_ambiente': sede_ambiente,
                    'elemento_inventario': elemento_inventario,
                    'marca_inventario': marca_inventario,
                    'serie_inventario': serie_inventario,
                    'funcionales': funcionales,
                    'fisicas': fisicas,
                    'fecha_entrada': fecha_entrada,
                    'observaciones': observaciones
                },
                dataType: "JSON",
                success: function (inventarionuevo) {
                    $(".desactivarC").fadeOut(500);
                    if (inventarionuevo.success == true) {
                        toastr.success("Accion exitosa.");
                        $("#Registrar-Inventario")[0].reset();
                        $('#registro-inventario').modal("hide");
                    } else {
                        toastr.error(inventarionuevo.mensaje);
                    }
                }
            });

        }
}
// fin de función para registrar inventario
//
function ModalRegistrarInventario() {
    $('#registro-inventario').modal("show");
}
//
function ModalRegistrarElemento() {
    $('#registro-elemento').modal("show");
}
//
function BuscarElementos() {
    var consulta;
    $("#buscarelemento").focus();
    consulta = $("#buscarelemento").val();
    if (consulta.length == 0) {
        $("#resultado").empty();
    } else {
        $.ajax({
            type: "POST",
            url: 'developer/Models/BuscarElemento.php',
            data: "b=" + consulta,
            dataType: "html",

            error: function () { alert("error petición ajax"); },
            success: function (data) {

                $("#resultado").empty();
                $("#resultado").append(data).fadeIn(5000);
            }

        });
    }
}
//fin funcion
//



function EditarElemento(id, codigo, cantidad, elemento, tipo, ambiente, sede, recurso, fechac, marca, serie, cfuncional, cfisica, observaciones, garantia, modelo, capacidad, frecuencia_manto, fecha_instalacion, responsable, cargo_responsable, especificaciones_tecnicas) {

    parseInt($("#Rid_inventario").val(id));
    if (codigo === 'N/A') {
        document.getElementById('cod_inventario2').disabled = true;
    } else {
        document.getElementById('cod_inventario2').disabled = false;
    }
    if (serie === 'N/A') {
        document.getElementById('serie_inventario2').disabled = true;
    } else {
        document.getElementById('serie_inventario2').disabled = false;
    }
    $("#cod_inventario2").val(codigo);
    $("#cant_inventario2").val(cantidad);
    $("#sede_ambiente2").val(sede);
    $("#tipo_ambiente2").val(tipo);
    $("#tipo_recurso2").val(recurso);
    $("#elemento_inventario2").val(elemento);
    $("#marca_inventario2").val(marca);
    $("#serie_inventario2").val(serie);
    $("#fecha_entrada2").val(fechac);
    document.querySelector('[value=' + cfuncional + ']').checked = true;
    document.querySelector('[value=' + cfisica + ']').checked = true;
    $('#editar_elemento').modal("show");
    $("#ambiente_inventario2").val(ambiente);
    $("#observaciones2").val(observaciones);
    
    if (garantia == 'N/A') {
        document.getElementById('garantia_edit').disabled = true;
        document.getElementById('check_garantia_edit').checked = true;
    }else{
        document.getElementById('garantia_edit').disabled = false;
        document.getElementById('check_garantia_edit').checked = false;
    }
    $("#garantia_edit").val(garantia);
    if (modelo == 'N/A') {
        document.getElementById('modelo_edit').disabled = true;
        document.getElementById('check_modelo_edit').checked = true;
    }else{
        document.getElementById('modelo_edit').disabled = false;
        document.getElementById('check_modelo_edit').checked = false;
    }
    $("#modelo_edit").val(modelo);
    if (capacidad == 'N/A') {
        document.getElementById('capacidad_edit').disabled = true;
        document.getElementById('check_capacidad_edit').checked = true;
    }else{
        document.getElementById('capacidad_edit').disabled = false;
        document.getElementById('check_capacidad_edit').checked = false;
    }
    $("#capacidad_edit").val(capacidad);
    $("#frecuencia_mantenimiento_edit").val(frecuencia_manto);
    $("#fecha_instalacion_edit").val(fecha_instalacion);
    $("#responsable_area_edit").val(responsable);
    $("#cargo_responsable_area_edit").val(cargo_responsable);
    $("#especificaciones_activo").val(especificaciones_tecnicas);
}
//
// función para el registro de inventario
function EditarInventario() {
    //garantia_edit,modelo_edit,capacidad_edit,frecuencia_mantenimiento_edit,fecha_instalacion_edit,responsable_area_edit,cargo_responsable_area_edit
    var Rid_inventario = $.trim($("#Rid_inventario").val());
    var cod_inventario = $.trim($("#cod_inventario2").val());
    var cant_inventario = $.trim($("#cant_inventario2").val());
    var tipo_ambiente = $.trim($("#tipo_ambiente2").val());
    var ambiente_inventario = $.trim($("#ambiente_inventario2").val());
    var tipo_recurso = $.trim($("#tipo_recurso2").val());
    var sede_ambiente = $.trim($("#sede_ambiente2").val());
    var elemento_inventario = $.trim($("#elemento_inventario2").val());
    var marca_inventario = $.trim($("#marca_inventario2").val());
    var serie_inventario = $.trim($("#serie_inventario2").val());
    var fecha_entrada = $.trim($("#fecha_entrada2").val());
    var funcionales = $.trim($('input:radio[name=funcionales2]:checked').val());
    var fisicas = $.trim($('input:radio[name=fisicas2]:checked').val());
    var observaciones = $.trim($("#observaciones2").val());

    var especificaciones_activo = $.trim($("#especificaciones_activo").val());
    var garantia_edit = $.trim($("#garantia_edit").val());
    var modelo_edit = $.trim($("#modelo_edit").val());
    var capacidad_edit = $.trim($("#capacidad_edit").val());
    var frecuencia_mantenimiento_edit = $.trim($("#frecuencia_mantenimiento_edit").val());
    var fecha_instalacion_edit = $.trim($("#fecha_instalacion_edit").val());
    var responsable_area_edit = $.trim($("#responsable_area_edit").val());
    var cargo_responsable_area_edit = $.trim($("#cargo_responsable_area_edit").val());

    if (cod_inventario == "") {
        toastr.error("Por favor, ingrese el codigo.");
        $("#cod_inventario2").focus();
    } else if (cant_inventario == "") {
        toastr.error("Por favor, ingrese la cantidad.");
        $("#cant_inventario2").focus();
    } else if (tipo_ambiente == "") {
        toastr.error("Por favor, Seleccione el tipo de ambiente.");
        $("#tipo_ambiente2").focus();
    } else if (ambiente_inventario == "") {
        toastr.error("Por favor, Seleccione el ambiente.");
        $("#ambiente_inventario2").focus();
    } else if (tipo_recurso == "") {
        toastr.error("Por favor, Seleccione el tipo de recurso.");
        $("#tipo_recurso2").focus();
    } else if (sede_ambiente == "") {
        toastr.error("Por favor, Seleccione la sede del elemento.");
        $("#sede_ambiente2").focus();
    } else if (elemento_inventario == "") {
        toastr.error("Por favor, digite el nombre del elemento.");
        $("#elemento_inventario2").focus();
    } else if (marca_inventario == "") {
        toastr.error("Por favor, Seleccione la marca del elemento.");
        $("#marca_inventario2").focus();
    } else if (serie_inventario == "") {
        toastr.error("Por favor, Seleccione el tipo de recurso.");
        $("#serie_inventario2").focus();
    } else if (fecha_entrada == "") {
        toastr.error("Por favor, Seleccione la fecha de entrada.");
        $("#fecha_entrada2").focus();
    } else if (funcionales == "") {
        toastr.error("Por favor, Seleccione la caracteristica funcional.");
        $("#funcionales2").focus();
    } else if (fisicas == "") {
        toastr.error("Por favor, Seleccione la caracteristica fisica.");
        $("#fisicas2").focus();
    } else if (garantia_edit == "") {
        toastr.error("Por favor, Escriba el tiempo de garantia del activo");
        $("#garantia_edit").focus();
    } else if (modelo_edit == "") {
        toastr.error("Por favor, Escriba el modelo del activo");
        $("#modelo_edit").focus();
    } else if (capacidad_edit == "") {
        toastr.error("Por favor, Escriba la capacidad del activo");
        $("#capacidad_edit").focus();
    } else if (frecuencia_mantenimiento_edit == "") {
        toastr.error("Por favor, Escriba la frecuencia de mantenimiento del activo");
        $("#frecuencia_mantenimiento_edit").focus();
    } else if (fecha_instalacion_edit == "") {
        toastr.error("Por favor, Elija la fecha de instalación del activo");
        $("#fecha_instalacion_edit").focus();
    } else if (responsable_area_edit == "") {
        toastr.error("Por favor, Escriba quien es el responsable del area del activo");
        $("#responsable_area_edit").focus();
    } else if (cargo_responsable_area_edit == "") {
        toastr.error("Por favor, Escriba el cargo del responsable");
        $("#cargo_responsable_area_edit").focus();
    } else if (especificaciones_activo == "") {
        toastr.error("Por favor, Escriba las especificaciones del activo");
        $("#especificaciones_activo").focus();
    } else {
        $(".desactivarC").fadeIn(500);
        $.ajax({
            url: "Inventarios/Inventario/EditarInventario",
            type: "POST",
            data: {
                'Rid_inventario': Rid_inventario,
                'cod_inventario': cod_inventario,
                'cant_inventario': cant_inventario,
                'tipo_ambiente': tipo_ambiente,
                'ambiente_inventario': ambiente_inventario,
                'tipo_recurso': tipo_recurso,
                'sede_ambiente': sede_ambiente,
                'elemento_inventario': elemento_inventario,
                'marca_inventario': marca_inventario,
                'serie_inventario': serie_inventario,
                'funcionales': funcionales,
                'fisicas': fisicas,
                'fecha_entrada': fecha_entrada,
                'observaciones': observaciones,
                'garantia_edit': garantia_edit,
                'modelo_edit': modelo_edit,
                'capacidad_edit': capacidad_edit,
                'frecuencia_mantenimiento_edit': frecuencia_mantenimiento_edit,
                'fecha_instalacion_edit': fecha_instalacion_edit,
                'responsable_area_edit': responsable_area_edit,
                'cargo_responsable_area_edit': cargo_responsable_area_edit,
                'especificaciones_activo': especificaciones_activo
            },
            dataType: "JSON",
            success: function (inventarionuevo) {
                $(".desactivarC").fadeOut(500);
                if (inventarionuevo.success == true) {
                    toastr.success("Accion exitosa.");
                    BuscarElementos();
                    
                    $('#editar_elemento').modal("hide");

                } else {
                    toastr.error(inventarionuevo.mensaje);
                }
            }
        });

    }
}

// fin de función para registrar inventario
function BusquedaAmbiente() {
    var busqueda_area = $.trim($("#busqueda_area").val());
    var busqueda_sede = $.trim($("#busqueda_sede").val());
    if (busqueda_sede == "") {
        toastr.error("Por favor, Seleccione la sede y el area.");
        $("#busqueda_sede").focus();
    } else if (busqueda_area == "") {
        toastr.error("Por favor, Seleccione el area.");
        $("#busqueda_area").focus();
    } else {
        $.ajax({
            url: "Inventarios/Inventario/CargarElementos",
            type: "POST",
            data: {
                'busqueda_area': busqueda_area,
                'busqueda_sede': busqueda_sede
            },
            dataType: "JSON",
            success: function (json) {
                if (json.success == true) {

                    $("#tbl_modulo tbody").html('<tr><td colspan="3" class="center">Cargado...</td></tr>');
                    registros = '';
                    var i = 1;

                    if (json.registros.length != 0) {
                        $.each(json.registros, function (key, data) {
                            registros += '<tr>';
                            registros += '<tr id="' + data.infra_id_inventario + '" name="' + data.infra_id_inventario + '">';
                            registros += '<td>' + i + '</td>';
                            registros += '<td>' + data.infra_elemento_inventario + '</td>';
                            registros += '<td>' + data.infra_cantidad + '</td>';
                            registros += '<td>' + data.infra_codigo + '</td>';
                            registros += '<td>' + data.infra_serie + '</td>';
                            registros += '<td>' + data.infra_observaciones + '</td>';
                            registros += '</tr>';
                            i++;
                        });

                    } else {
                        registros = '<tr><td colspan="3" class="center">Sin resultados</td></tr>';
                    }
                    $("#tbl_modulo tbody").html(registros);
                } else {
                    $("#tbl_modulo tbody").html('<tr><td colspan="3" style="text-align:center">¡No se encontraron elementos!</td></tr>');
                }
            },
        });

    }
}

// función para el registro de inventario
function RegistrarElemento() {
    var Relemento = $.trim(($("#Relemento").val()).toUpperCase());
    var marcaelem = $.trim($('input:radio[name=marcaelem]:checked').val());

    if (Relemento == "") {
        toastr.error("Por favor, Ingrese nombre del elemento.");
        $("#Relemento").focus();
    } else
        if (marcaelem == "") {
            toastr.error("Por favor, Seleccione el tipo de Item registrar.");
        } else {
            $(".desactivarC").fadeIn(500);

            $.ajax({
                url: "Inventarios/Inventario/RegistrarElemento",
                type: "POST",
                data: {
                    'marcaelem': marcaelem,
                    'Relemento': Relemento
                },
                dataType: "JSON",
                success: function (inventarionuevo) {
                    $(".desactivarC").fadeOut(500);
                    if (inventarionuevo.success == true) {
                        toastr.success("Accion exitosa.");
                        $("#Registrar-elemento")[0].reset();
                        $('#registro-elemento').modal("hide");
                        combobox("marca_inventario", "Inventarios/Inventario/ListarMarca", "Seleccione Marca...");
                        combobox("marca_inventario2", "Inventarios/Inventario/ListarMarca", "Seleccione Marca...");
                        combobox("elemento_inventario", "Inventarios/Inventario/CargarTodosElementos", "Seleccione elemento...");
                        combobox("elemento_inventario2", "Inventarios/Inventario/CargarTodosElementos", "Seleccione elemento...");
                    } else {
                        toastr.error(inventarionuevo.mensaje);
                    }
                }
            });

        }
}

function EliminarElemento(id, codigo, serie, nombre) {
    var Mensaje;
    Mensaje = "<B>¿Está seguro de eliminar este registro?</B>";
    var Mensaje2;
    Mensaje2 = "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<B>ELEMENTO: </B> " + nombre + "<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<B>CODIGO: </B>" + codigo + "<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<B>SERIAL: </B>" + serie
    $('.mensajeconfirmeliminar').html(Mensaje);
    $('.mensaje2').html(Mensaje2);
    $("#IdInventario").val(id);
    $('#ModalEliminar').modal("show");

}


function BusquedaAgrupadaPorSede() {
    var busqueda_sede_agrupado = $.trim($("#busqueda_sede_agrupado").val());
    if (busqueda_sede_agrupado == "") {
        toastr.error("Por favor, Seleccione la sede");
        $("#busqueda_sede_agrupado").focus();
    } else {
        $.ajax({
            url: "Inventarios/Inventario/ConsultaElementoporSede",
            type: "POST",
            data: {
                'busqueda_sede_agrupado': busqueda_sede_agrupado
            },
            dataType: "JSON",
            success: function(json) {
                if (json.success == true) {
                    $(".desactivarC").fadeIn(500);
                    lista = '';
                    var i = 1;
                    var suma = 0;
                    if (json.lista.length != 0) {
                        $.each(json.lista, function(key, data) {
                            lista += '<tr>';
                            lista += '<td>' + i + '</td>';
                            lista += '<td>' + data.nombre_elemento + '</td>';
                            lista += '<td>' + data.nombre_ambiente + '</td>';
                            lista += '<td>' + data.nombre_sede + '</td>';
                            lista += '<td>' + data.cantidad + '</td>';
                            lista += '</tr>';
                            i++;
                            suma += parseInt(data.cantidad);
                        });

                    } else {
                        lista = '<tr><td colspan="100%" class="center">Sin resultados</td></tr>';
                    }
                    $("#tbl_sede tbody").html(lista);
                    $("#TotalElemento").html(suma);
                } else {
                    $("#tbl_sede tbody").html('<tr><td colspan="100%" style="text-align:center">¡No se encontraron elementos!</td></tr>');
                    $("#TotalElemento").html('');
                }
                $(".desactivarC").fadeOut(500);

            },
        });

    }
}




function EliminarConfirmado() {
    var IdInventario = $("#IdInventario").val();
    $('.desactivarC').fadeIn(500);
    $.ajax({
        url: "Inventarios/Inventario/EliminarElemento",
        type: "POST",
        data: {
            'IdInventario': IdInventario
        }
    })
        //fin funcion para confirmar estado de los salones

        .done(function (json) {
            $('.desactivarC').fadeOut(500);
            if (json.success == true) {
                BuscarElementos();
                toastr.success("Registro eliminado");
            } else {
                toastr.error("Request failed: " + json.mensaje);
            }
        })
        .fail(function (jqXHR, textStatus) {
            $('.desactivarC').fadeOut(500);
            toastr.error("Request failed: " + jqXHR.responseText);
        });
    $("#ModalEliminar").modal("hide");
}
$("#check_modelo_edit").change(() => {
    var check_modelo_edit = document.getElementById('check_modelo_edit'), modelo_edit = document.getElementById('modelo_edit');
    (check_modelo_edit.checked) ? ($("#modelo_edit").val('N/A'), modelo_edit.disabled = true) : ($("#modelo_edit").val(''), modelo_edit.disabled = false);
});
$("#check_garantia_edit").change(() => {
    var check_garantia_edit = document.getElementById('check_garantia_edit'), garantia_edit = document.getElementById('garantia_edit');
    (check_garantia_edit.checked) ? ($("#garantia_edit").val('N/A'), garantia_edit.disabled = true) : ($("#garantia_edit").val(''), garantia_edit.disabled = false);
});
$("#check_capacidad_edit").change(() => {
    var check_capacidad_edit = document.getElementById('check_capacidad_edit'), capacidad_edit = document.getElementById('capacidad_edit');
    (check_capacidad_edit.checked) ? ($("#capacidad_edit").val('N/A'), capacidad_edit.disabled = true) : ($("#capacidad_edit").val(''), capacidad_edit.disabled = false);
});