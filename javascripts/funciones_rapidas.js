function test_numerico_tamaño(id_elemento, tamaño) {
    // test_numerico_tamaño("elemento", 10);
    var num = /^[0-9]*$/;
    var elemento = $.trim($("#" + id_elemento).val());
    var salida;
    if (!elemento == "") {
        if (!num.test(elemento)) {
            salida = false;
            toastr.error("Hay caracteres errados, este campo solo admite numeros");
            $("#" + id_elemento).focus();
            $("#" + id_elemento).val("");
        } else if (elemento.length != tamaño) {
            salida = false;
            toastr.error("Este campo debe contener " + tamaño + " digitos");
            $("#" + id_elemento).focus();
        } else {
            salida = true;
        }
    } else {
        salida = false;
        toastr.error("Este campo no puede estar vacio");
        $("#" + id_elemento).focus();
    }
    return salida;
}

function test_numerico(id_elemento) {
    // test_numerico("elemento");
    var num = /^[0-9]*$/;
    var elemento = $.trim($("#" + id_elemento).val());
    var salida = true;
    if (!elemento == "") {
        if (!num.test(elemento)) {
            salida = false;
            toastr.error("Hay caracteres errados, este campo solo admite numeros positivos");
            $("#" + id_elemento).focus();
            $("#" + id_elemento).val("");
        }
    } else {
        salida = false;
        toastr.error("Este campo no puede estar vacio");
        $("#" + id_elemento).focus();
        $("#" + id_elemento).val("");
    }
    return salida;
}

function test_correo(id_elemento) {
    // test_correo("elemento");
    var mail = /^(([^<>()[\]\.,;:\s@\"]+(\.[^<>()[\]\.,;:\s@\"]+)*)|(\".+\"))@(([^<>()[\]\.,;:\s@\"]+\.)+[^<>()[\]\.,;:\s@\"]{2,})$/i;
    var elemento = $.trim($("#" + id_elemento).val());
    var salida;
    if (!elemento == "") {
        if (!mail.test(elemento)) {
            salida = false;
            toastr.error("Correo invalido");
            $("#" + id_elemento).focus();
            $("#" + id_elemento).val("");
        } else {
            salida = true;
        }
    } else {
        salida = false;
        toastr.error("Este campo no puede estar vacio");
        $("#" + id_elemento).focus();
    }
    return salida;
}

function test_letras(id_elemento) {
    // test_letras("elemento");
    var chart = /^[a-zA-Z ]*$/;
    var elemento = $.trim($("#" + id_elemento).val());
    var salida;
    if (!elemento == "") {
        if (!chart.test(elemento)) {
            salida = false;
            toastr.error("Hay caracteres errados, este campo solo admite letras");
            $("#" + id_elemento).focus();
            $("#" + id_elemento).val("");
        } else {
            salida = true;

        }
    } else {
        salida = false;
        toastr.error("Este campo no puede estar vacio");
        $("#" + id_elemento).focus();
    }
    return salida;
}

function test_numerico_porcentual(id_elemento) {
    // test_numerico_porcentual("elemento");
    var num = /^[0-9]*$/;
    var elemento = $.trim($("#" + id_elemento).val());
    var salida;
    if (!elemento == "") {
        if (!num.test(elemento)) {
            salida = false;
            toastr.error("Hay caracteres errados, este campo solo admite numeros positivos");
            $("#" + id_elemento).focus();
            $("#" + id_elemento).val("");
        } else if (elemento < 0 || elemento > 100) {
            salida = false;
            toastr.error("El rango efectivo esta entre 0 y 100");
            $("#" + id_elemento).focus();
        } else {
            salida = true;
        }
    } else {
        salida = false;
        toastr.error("Este campo no puede estar vacio");
        $("#" + id_elemento).focus();
    }
    return salida;
}

function comboboxCasero(elemento_select, url_controler, primer_option) {
    //comboboxCasero('#periodo', 'Matrix/Peticion/ListarPeriodo', 'Selecciona periodo...');
    if (elemento_select == '' || elemento_select == null) {
        console.error('Error no esta definido el o los elementos');
    } else if (url_controler == '' || url_controler == null) {
        console.error('Error no esta definida la url de la peticion');
    } else {
        var opciones = '';
        if (primer_option == '' || primer_option == null) {
            opciones = '<option value="">Seleccione una opción</option>';
        } else {
            opciones = '<option value="">' + primer_option + '</option>';
        }
        $.ajax({
            url: url_controler,
            dataType: "JSON",
            success: function (arr) {
                var key1 = "", key2 = "";
                $.each(arr, (key, data) => {
                    var i = 0;
                    $.each(data, function (k, v) {
                        if (i <= 1) {
                            if (i == 0) {
                                key1 = k;
                            }
                            if (i == 1) {
                                key2 = k;
                            }
                        }
                        i++;
                    });
                });
                for (let index = 0; index < arr.length; index++) {
                    if (key2 != '') {
                        opciones += '<option value="' + arr[index][key1] + '">' + arr[index][key2] + '</option>';
                    } else {
                        opciones += '<option value="' + arr[index][key1] + '">' + arr[index][key1] + '</option>';
                    }
                }
                $(elemento_select).html(opciones)
            }
        });
    }
}

function verificarDuplicidadConId(valor, url_controlador, id) {
    //el valor y el id tienen que venir sin espacios laterales
    //el id se usa para que en la consulta sql se ignore el valor propio frente a los demas encontrados
    //por ejemplo:  "SELECT id, nombre, descripcion, estado FROM tipo_transaccion WHERE nombre = :valor AND id <> :id"
    var retorno = null;
    if (valor == '' || valor == null) {
        console.error('Error no esta definido el elemento o valor a buscar');
    } else if (url_controlador == '' || url_controlador == null) {
        console.error('Error no esta definida la url de la peticion');
    } else if (id == '' || id == null) {
        console.error('Error no esta definido el valor del identificador');
    } else {
        $.ajax({
            url: url_controlador,
            type: "POST",
            data: {
                "datoDuplicado": valor,
                "datoDuplicadoId": id
            },
            dataType: "JSON",
            success: function (json) {
                //devuelve verdadero cuando hay duplicidad y falso cuando no la hay
                retorno = json.success;
            }
        });
    }
    return retorno;
}

function verificarDuplicidad(valor, url_controlador) {
    //el valor tiene que venir sin espacios laterales
    var retorno;
    if (valor == '' || valor == null) {
        console.error('Error no esta definido el elemento o valor a buscar');
    } else if (url_controlador == '' || url_controlador == null) {
        console.error('Error no esta definida la url de la peticion');
    } else {
        $.ajax({
            url: url_controlador,
            type: "POST",
            data: {
                "datoDuplicado": valor
            },
            dataType: "JSON",
            success: function (json) {
                //devuelve verdadero cuando hay duplicidad y falso cuando no la hay
                retorno = json.success;
            }
        });
    }
    return retorno;
}

function isObjEmpty(obj) {//verificar si un objeto esta vacio
    return Object.keys(obj).length === 0;
}

function copiar_texto(elemento, lugar) {//copiar texto de un elemento
    /* var elemento = document.getElementById('buscar');
    copiar(elemento, "value"); */
    var temporal = document.createElement("input");
    document.getElementsByTagName("body")[0].appendChild(temporal);
    var texto;
    var comparar = (lugar.toUpperCase()).trim();
    if (comparar === "VALUE") {
        texto = elemento.value;
    } else if (comparar === "INNERHTML") {
        texto = elemento.innerHTML;
    } else if (comparar === "HREF") {
        texto = elemento.href;
    } else if (comparar === "TITLE") {
        texto = elemento.title;
    } else if (comparar === "NAME") {
        texto = elemento.name;
    } else if (comparar === "ID") {
        texto = elemento.id;
    } else if (comparar === "TYPE") {
        texto = elemento.type;
    }
    temporal.value = texto;
    temporal.select();
    document.execCommand("copy");
    document.body.removeChild(temporal);
}

function agregarComasSeparaMiles(nStr) {
    //separa cada tres digitos o caracteres con una coma
    //recibe una cadena de texto ó tambien un numero
    nStr += '';
    var x = nStr.split('.');
    var x1 = x[0];
    var x2 = x.length > 1 ? '.' + x[1] : '';
    var rgx = /(\d+)(\d{3})/;
    while (rgx.test(x1)) {
        x1 = x1.replace(rgx, '$1' + ',' + '$2');
    }
    return x1 + x2;
}

function borrar__contenidoHTML(contenedor, disparador) {
    //onclick="borrar__contenidoHTML(comentarios_pago, this);"//forma en html
    //borrar__contenidoHTML(document.getElementById('comentarios_pago'), document.getElementById('this'));"//forma en javascrip
    contenedor.innerHTML = "";
    disparador.disabled = true;
    setTimeout(() => {
        disparador.disabled = false;
    }, 1000);
}

function simulateKeyPress(character) { 
    jQuery.event.trigger({ type : 'keypress', which : character.charCodeAt(0) }); 
}

function getAA_MM() { 
    //rutina para conseguir los dos ultimos digitos del año y los dos digitos del mes devuelve el string AA-MM
    //esta rutina tiene como objetivo ubicarse en el periodo actual en caso de que la accion dependa de hacer un marcador
    var fecha = new Date();
    var mes = (fecha.getMonth() + 1 < 10) ? '0' + (fecha.getMonth() + 1).toString() : (fecha.getMonth() + 1).toString();
    var anio = ((fecha.getFullYear()).toString())[2] + ((fecha.getFullYear()).toString())[3];
    return anio + '-' + mes;;
}