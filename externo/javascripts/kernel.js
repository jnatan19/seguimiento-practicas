///////////////////////////////////////////////////////////////////////
var individuo = {}
$('#entrada').change(function () {
    //reglas del juego para entrar
    var valor = $.trim($('#entrada').val());
    valor.replace('-', '');
    valor.replace(',', '');
    valor.replace('.', '');
    valor.replace('+', '');
    $('#entrada').val(valor)
    //reglas del juego para entrar
    var entrada = $.trim($('#entrada').val());
    if (entrada != '') {
        $.ajax({
            url: "hello/mundo/buscarindividuo",
            data: {
                'valor': entrada
            },
            type: "POST",
            dataType: "JSON",
            success: function (json) {
                if (json.success == true) {
                    individuo = json.objeto;
                }
            },
        });
    } else {
        toastr.warning('Ingrese su numero de documento', '¡ADVERTENCIA!');//mensaje, titulo
        $('#entrada').focus();
    }
})

function isObjEmpty(obj) {
    return Object.keys(obj).length === 0;
}


function mostrarEncuesta() {//hecho
    var entrada = $.trim($('#entrada').val());
    setTimeout(() => {
        if (entrada != '') {
            if (!isObjEmpty(individuo)) {//
                if (individuo.estado == '0') {
                    document.getElementById('txtnombres').innerHTML = individuo.nombre;
                    document.getElementById('identidad').innerHTML = individuo.documento;
                    document.getElementById('programa').innerHTML = individuo.programa;
                    document.getElementById('modal_consulta').style.display = 'none';
                    document.getElementById('contenido_encuesta').style.display = 'block';
                    toastr.success('Puede realizar la encuesta', '¡HECHO!');//mensaje, titulo
                } else if (individuo.estado == '1') {
                    toastr.info('Usted ya realizó la encuesta', '¡INFORMACIÓN!');//mensaje, titulo
                } else {
                    toastr.error('Error inesperado contacta con soporte', '¡PELIGRO!');//mensaje, titulo
                }
            } else {
                toastr.error('Su documento no esta registrado', '¡PELIGRO!');//mensaje, titulo
            }
        } else {
            toastr.error('Ingrese su numero de documento', '¡PELIGRO!');//mensaje, titulo
        }
    }, 200);
}
///////////////////////////////////////////////////////////////////////29456679

function validarEncuesta() {
    var salida = false;
    var certificacion = $('input:radio[name=certificacion]:checked').val();
    var txttelefono = $.trim($("#txttelefono").val());
    var txtedad = $.trim($("#txtedad").val());

    if (!($('input:radio[name=certificacion]:checked').is(':checked'))) {
        toastr.error('Por favor elija como quiere recibir su diploma', '¡PELIGRO!');
    } else if (txttelefono == '') {
        toastr.error('Por favor digite su teléfono', '¡PELIGRO!');
    } else if (txtedad == '') {
        toastr.error('Por favor digite su edad', '¡PELIGRO!');
    } else {
        individuo.tipo_certificacion = certificacion;
        individuo.telefono_celular = txttelefono;
        individuo.edad = txtedad;
        salida = true;
    }
    return salida;
}
function guardarEncuesta(elemento) {//hecho
    var txtAutorizacionDatos = $('input:checkbox[name=txtAutorizacionDatos]:checked').val();

    if (validarEncuesta()) {
        if ($('input:checkbox[name=txtAutorizacionDatos]:checked').is(':checked')) {
            if (txtAutorizacionDatos == "SI") {
                elemento.disabled = true;
                $.ajax({
                    url: "hello/mundo/update",
                    type: "POST",
                    data: {
                        'id_sujeto': individuo.id,
                        'txttipoCertificacion': individuo.tipo_certificacion,
                        'txtcelular': individuo.telefono_celular,
                        'txtEdad': individuo.edad
                    },
                    dataType: "JSON",
                    success: function (data) {
                        if (data.success == true) {
                            toastr.success(data.mensaje, '¡HECHO!');
                            setTimeout(() => {
                                history.go(0);
                                elemento.disabled = false;
                            }, 5000);
                        } else {
                            toastr.error(data.mensaje, '¡ERROR!');
                        }
                    }
                });
            } else {
                console.log('dijo que no');
            }
        } else {
            toastr.error('Autoriza el tratamiento de tus datos', '¡PELIGRO!');
        }
    }
}