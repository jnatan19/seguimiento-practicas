//funciones de añadir con su respectivo blanqueado de campos
$(document).ready(function () {
    BuscarDocente();
    combobox("txtdepartamento_facademica", "Sectores/Empresa/ListarDepartamentos", "Seleccione departamento...");
    combobox("txtdepartamento_fpedagogica", "Sectores/Empresa/ListarDepartamentos", "Seleccione departamento...");
});
/*
printexperiencia_laboral_area, printformacion_academica_del_docente, printformacion_pedagogica_del_docente,
printactualizaciones_del_docente, printexperiencia_laboral_como_docente
*/

function listarFormacionAcademica(id_docente) {//hecho
    $("#formacion_academica_del_docente").html('');
    $.ajax({
        url: 'Moe/Docentes/listarFormacionAcademica',
        type: "POST",
        data: {
            'id_docente': id_docente
        },
        dataType: "JSON",
        success: function (json) {
            $("·desactivarC").fadeOut(500);
            var fra = '';
            var print = '';
            $.each(json.registros, function (key, data) {
                var fecha = '';
                if (data.fecha_finaliza == '0000-00-00') {
                    fecha = '<span>desde ' + data.fecha_inicio + '</span>';
                } else {
                    fecha = '<span>desde ' + data.fecha_inicio + ' hasta ' + data.fecha_finaliza + '</span>';
                }
                print += '<tr>';
                print += '<td class="col-md-6">';
                print += '<span>' + data.entidad_certificadora + '</span>';
                print += '</td>';
                print += '<td class="col-md-6">';
                print += '<span>' + data.tipo_formacion + '</span><br>';
                print += '<span>' + data.titulo_obtenido + '</span><br>';
                print += '<span>' + data.direccion + '</span><br>';
                print += '<span class="let">' + (data.municipio).toLowerCase() + '</span> - <span class="let">' + (data.departamento.toLowerCase()) + '</span><br>';
                print += fecha;
                print += '</td>';
                print += '</tr>';
            });
            $.each(json.registros, function (key, data) {
                var fecha = '';
                if (data.fecha_finaliza == '0000-00-00') {
                    fecha = '<span>desde ' + data.fecha_inicio + '</span>';
                } else {
                    fecha = '<span>desde ' + data.fecha_inicio + ' hasta ' + data.fecha_finaliza + '</span>';
                }
                fra += '<tr>';
                fra += '<td class="col-md-6">';
                fra += '<span>' + data.entidad_certificadora + '</span>';
                fra += ' <a style="cursor: pointer;" title="EDITAR" class="btn btn-sm btn-default btn-warning fa fa-pencil-square-o" data-toggle="modal" data-target="#FAcademica" onclick="aniadir_editar_formacion_academica(\'e\',\'' + data.id + '\',\'' + data.tipo_formacion + '\',\'' + data.titulo_obtenido + '\',\'' + data.entidad_certificadora + '\',\'' + data.termino_estudios + '\',\'' + data.fecha_inicio + '\',\'' + data.fecha_finaliza + '\',\'' + data.departamentofk + '\',\'' + data.municipiofk + '\',\'' + data.direccion + '\')"></a>';//<!--accion, id, nivel, titulo, entidad, termino, inicio, fin, departamento, municipio, direccion -- >
                fra += ' <a style="cursor: pointer;" title="BORRAR" class="btn btn-sm btn-default btn-danger fa fa-minus-square-o" data-toggle="modal" data-target="#modal_eliminar" onclick="eliminar_elemento(\'FA\',\'' + data.id + '\',\'Eliminar formación académica\',\'Esta seguro de eliminar este registro de formación académica\')"></a>';//<!--tipo_elemento, id_elemento, titulo_modal, mensaje_modal-- >
                fra += '</td>';
                fra += '<td class="col-md-6">';
                fra += '<span>' + data.tipo_formacion + '</span><br>';
                fra += '<span>' + data.titulo_obtenido + '</span><br>';
                fra += '<span>' + data.direccion + '</span><br>';
                fra += '<span class="let">' + (data.municipio).toLowerCase() + '</span> - <span class="let">' + (data.departamento.toLowerCase()) + '</span><br>';
                fra += fecha;
                fra += '</td>';
                fra += '</tr>';
            });
            $("#printformacion_academica_del_docente").html(print);
            $("#formacion_academica_del_docente").html(fra);
        }
    });
}

function aniadir_editar_formacion_academica(accion, id, nivel, titulo, entidad, termino, inicio, fin, departamento, municipio, direccion) {//hecho
    //accion, id, nivel, titulo, entidad, termino, inicio, fin, departamento, municipio, direccion
    borrar_formulario_aniadir_editar_formacion_academica();
    $("#accion_global").val(accion);
    if (accion == 'a') {
        $("#FAcademicaTITULO").html('Añadir formación académica');
    } else if (accion == 'e') {
        $("#FAcademicaTITULO").html('Editar formación académica');
        $("#txtid_facademica").val(id);
        $("#txtnivel_facademica").val(nivel);
        $("#txttitulo_facademica").val(titulo);
        $("#txtentidad_facademica").val(entidad);
        $("#terminoSIoNO").val(termino);
        $("#txtdepartamento_facademica").val(departamento);
        verCiudades(departamento, 'txtciudad_facademica');
        setTimeout(() => {
            $("#txtciudad_facademica").val(municipio);
        }, 500);
        $("#txtdireccion_facademica").val(direccion);
        var solo_div = document.getElementById('solo_div');
        var inicio_ = document.getElementById('txtinicio_facamedica');
        var fin_ = document.getElementById('txtfinalizo_facademica');
        var spanFin = document.getElementById('txtfinalizo_facademicaSPAN');
        if (termino == 'SI') {
            solo_div.setAttribute('style', 'display:block');
            inicio_.setAttribute('style', 'display:block;');
            fin_.setAttribute('style', 'display:block;');
            spanFin.setAttribute('style', 'display:block;');
        }
        if (termino == 'NO') {
            solo_div.setAttribute('style', 'display:block');
            inicio_.setAttribute('style', 'display:block;');
            fin_.setAttribute('style', 'display:none;');
            spanFin.setAttribute('style', 'display:none;');
            $("#txtfinalizo_facademica").val('');
        }
        $("#txtinicio_facamedica").val(inicio);
        $("#txtfinalizo_facademica").val(fin);
    } else {
        setTimeout(() => {
            $("#FAcademica").modal('hide');
        }, 200);
    }
}

function borrar_formulario_aniadir_editar_formacion_academica() {//hecho
    //aqui norrar todos los campos
    var solo_div = document.getElementById('solo_div');
    solo_div.setAttribute('style', 'display:none');
    $("#txtid_facademica").val('');
    $("#txtnivel_facademica").val('');
    $("#txttitulo_facademica").val('');
    $("#txtentidad_facademica").val('');
    $("#terminoSIoNO").val('');
    $("#txtinicio_facamedica").val('');
    $("#txtfinalizo_facademica").val('');
    $("#txtdireccion_facademica").val('');
    $("#txtdepartamento_facademica").val('');
    $("#txtciudad_facademica").html('<option value="">Seleccione ciudad...</option>');
}

function verificarFormacionAcademica() {//hecho
    var txtnivel_facademica = $.trim($("#txtnivel_facademica").val());//
    var txttitulo_facademica = $.trim($("#txttitulo_facademica").val());
    var txtentidad_facademica = $.trim($("#txtentidad_facademica").val());
    var txtdepartamento_facademica = $.trim($("#txtdepartamento_facademica").val());
    var txtciudad_facademica = $.trim($("#txtciudad_facademica").val());
    var txtdireccion_facademica = $.trim($("#txtdireccion_facademica").val());
    var terminoSIoNO = $.trim($("#terminoSIoNO").val());
    var txtinicio_facamedica = $.trim($("#txtinicio_facamedica").val());
    var txtfinalizo_facademica = $.trim($("#txtfinalizo_facademica").val());
    var inicio = new Date(txtinicio_facamedica);
    var final = new Date(txtfinalizo_facademica);
    var retorno = true;
    if (txtnivel_facademica == '' || txttitulo_facademica == '' || txtentidad_facademica == '' || txtdepartamento_facademica == '' || txtciudad_facademica == '' || txtdireccion_facademica == '' || terminoSIoNO == '') {
        toastr.error('Faltan campos por llenar');
        retorno = false;
    } else if (terminoSIoNO == 'SI') {
        if (txtinicio_facamedica == '' || txtfinalizo_facademica == '') {
            toastr.error('Faltan campos por llenar');
            retorno = false;
        } else {
            if (inicio > final) {
                toastr.error('Fechas erradas');
                retorno = false;
            }
        }
    } else if (terminoSIoNO == 'NO') {
        if (txtinicio_facamedica == '') {
            toastr.error('Faltan campos por llenar');
            retorno = false;
        }
    }
    return retorno;
}

function confirmar_aniadir_editar_formacion_academica() {//hecho
    var accion = $("#accion_global").val();
    var txtid_facademica = $.trim($("#txtid_facademica").val());//solo para el editar
    var id_docente = $("#id_docente").val();
    var txtnivel_facademica = $.trim($("#txtnivel_facademica").val());//
    var txttitulo_facademica = $.trim($("#txttitulo_facademica").val());
    var txtentidad_facademica = $.trim($("#txtentidad_facademica").val());
    var txtdepartamento_facademica = $.trim($("#txtdepartamento_facademica").val());
    var txtciudad_facademica = $.trim($("#txtciudad_facademica").val());
    var txtdireccion_facademica = $.trim($("#txtdireccion_facademica").val());
    var terminoSIoNO = $.trim($("#terminoSIoNO").val());
    var txtinicio_facamedica = $.trim($("#txtinicio_facamedica").val());
    var txtfinalizo_facademica = $.trim($("#txtfinalizo_facademica").val());
    if (accion == 'a') {//añadir formacion academica, hecho
        if (verificarFormacionAcademica()) {
            $.ajax({
                url: 'Moe/Docentes/aniadirFormacionAcademica',
                type: "POST",
                data: {
                    'id_docente': id_docente,
                    'txtnivel_facademica': txtnivel_facademica,
                    'txttitulo_facademica': txttitulo_facademica,
                    'txtentidad_facademica': txtentidad_facademica,
                    'txtdepartamento_facademica': txtdepartamento_facademica,
                    'txtciudad_facademica': txtciudad_facademica,
                    'txtdireccion_facademica': txtdireccion_facademica,
                    'terminoSIoNO': terminoSIoNO,
                    'txtinicio_facamedica': txtinicio_facamedica,
                    'txtfinalizo_facademica': txtfinalizo_facademica
                },
                dataType: "JSON",
                success: function (json) {
                    $("·desactivarC").fadeOut(500);
                    if (json.success == true) {
                        toastr.success(json.mensaje);
                        BuscarDocente();
                        $("#FAcademica").modal('hide');
                    } else {
                        toastr.error(json.mensaje);
                    }
                }
            });
        }
    } else if (accion == 'e') {//editar formacion academica, hecho
        if (verificarFormacionAcademica()) {
            $.ajax({
                url: 'Moe/Docentes/editarFormacionAcademica',
                type: "POST",
                data: {
                    'txtid_facademica': txtid_facademica,
                    'txtnivel_facademica': txtnivel_facademica,
                    'txttitulo_facademica': txttitulo_facademica,
                    'txtentidad_facademica': txtentidad_facademica,
                    'txtdepartamento_facademica': txtdepartamento_facademica,
                    'txtciudad_facademica': txtciudad_facademica,
                    'txtdireccion_facademica': txtdireccion_facademica,
                    'terminoSIoNO': terminoSIoNO,
                    'txtinicio_facamedica': txtinicio_facamedica,
                    'txtfinalizo_facademica': txtfinalizo_facademica
                },
                dataType: "JSON",
                success: function (json) {
                    $("·desactivarC").fadeOut(500);
                    if (json.success == true) {
                        toastr.success(json.mensaje);
                        BuscarDocente();
                        $("#FAcademica").modal('hide');
                    } else {
                        toastr.error(json.mensaje);
                    }
                }
            });
        }
    } else {
        alert('no has definido esta accion')
    }
}

function listarFormacionPedagogica(id_docente) {//en edicion
    $("#formacion_pedagogica_del_docente").html('');
    $.ajax({
        url: 'Moe/Docentes/listarFormacionPedagogica',
        type: "POST",
        data: {
            'id_docente': id_docente
        },
        dataType: "JSON",
        success: function (json) {
            $("·desactivarC").fadeOut(500);
            var fra = '';
            var print = '';
            $.each(json.registros, function (key, data) {
                print += '<tr>';
                print += '<td class="col-md-6">';
                print += '<span>' + data.entidad_certificadora + '</span>';
                print += '</td>';
                print += '<td class="col-md-6">';
                print += '<span>' + data.titulo_obtenido + '</span><br>';
                print += '<span>' + data.direccion + '</span><br>';
                print += '<span class="let">' + (data.municipio).toLowerCase() + '</span> - <span class="let">' + (data.departamento).toLowerCase() + '</span><br>';
                print += '<span>' + data.fecha + '</span>';
                print += '</td>';
                print += '</tr>';
            });
            $.each(json.registros, function (key, data) {
                fra += '<tr>';
                fra += '<td class="col-md-6">';
                fra += '<span>' + data.entidad_certificadora + '</span>';
                fra += ' <a style="cursor: pointer;" title="EDITAR" class="btn btn-sm btn-default btn-warning fa fa-pencil-square-o" data-toggle="modal" data-target="#FPedagogica" onclick="aniadir_editar_formacion_pedagogica(\'e\', \'' + data.id + '\', \'' + data.titulo_obtenido + '\', \'' + data.entidad_certificadora + '\', \'' + data.fecha + '\', \'' + data.departamentofk + '\', \'' + data.ciudadfk + '\', \'' + data.direccion + '\')"></a>';//<!--que_hacer, id, titulo, entidad, fecha, departamento, ciudad, direccion -- >
                fra += ' <a style="cursor: pointer;" title="BORRAR" class="btn btn-sm btn-default btn-danger fa fa-minus-square-o" data-toggle="modal" data-target="#modal_eliminar" onclick="eliminar_elemento(\'FP\',\'' + data.id + '\',\'Eliminar formación pedagógica\',\'Esta seguro de eliminar este registro de formación pedagógica\')"></a>';//<!--tipo_elemento, id_elemento, titulo_modal, mensaje_modal-- >
                fra += '</td>';
                fra += '<td class="col-md-6">';
                fra += '<span>' + data.titulo_obtenido + '</span><br>';
                fra += '<span>' + data.direccion + '</span><br>';
                fra += '<span class="let">' + (data.municipio).toLowerCase() + '</span> - <span class="let">' + (data.departamento).toLowerCase() + '</span><br>';
                fra += '<span>' + data.fecha + '</span>';
                fra += '</td>';
                fra += '</tr>';
            });
            $("#printformacion_pedagogica_del_docente").html(print);
            $("#formacion_pedagogica_del_docente").html(fra);
        }
    });
}

function aniadir_editar_formacion_pedagogica(accion, id, titulo, entidad, fecha, departamento, ciudad, direccion) {//hecho
    borrar_formulario_aniadir_editar_formacion_pedagogica();
    $("#accion_global").val(accion);
    if (accion == 'a') {
        $("#FPedagogica_TITULO").html('Añadir formación pedagógica');
    } else if (accion == 'e') {
        $("#FPedagogica_TITULO").html('Editar formación pedagógica');
        $("#id_fpedagogica").val(id);
        $("#txttitulo_fpedagogica").val(titulo);
        $("#txtentidad_fpedagogica").val(entidad);
        $("#txtfecha_fpedagogica").val(fecha);
        $("#txtdepartamento_fpedagogica").val(departamento);
        verCiudades(departamento, 'txtciudad_fpedagogica')
        setTimeout(() => {
            $("#txtciudad_fpedagogica").val(ciudad);
        }, 500);
        $("#txtdireccion_fpedagogica").val(direccion);
    } else {
        setTimeout(() => {
            $("#FPedagogica").modal('hide');
        }, 200);
    }
}

function verificarFormacionPedagogica() {//hecho
    var retorno = true;
    var txttitulo_fpedagogica = $.trim($("#txttitulo_fpedagogica").val());
    var txtentidad_fpedagogica = $.trim($("#txtentidad_fpedagogica").val());
    var txtfecha_fpedagogica = $.trim($("#txtfecha_fpedagogica").val());
    var txtdepartamento_fpedagogica = $.trim($("#txtdepartamento_fpedagogica").val());
    var txtciudad_fpedagogica = $.trim($("#txtciudad_fpedagogica").val());
    var txtdireccion_fpedagogica = $.trim($("#txtdireccion_fpedagogica").val());
    if (txttitulo_fpedagogica == '' || txtentidad_fpedagogica == '' || txtfecha_fpedagogica == '' || txtdepartamento_fpedagogica == '' || txtciudad_fpedagogica == '' || txtdireccion_fpedagogica == '') {
        toastr.error('Llene los campos vacios');
        retorno = false;
    }
    return retorno;
}

function confirmar_aniadir_editar_formacion_pedagogica() {//hecho
    var accion = $("#accion_global").val();
    var id_docente = $("#id_docente").val();
    var id_fpedagogica = $("#id_fpedagogica").val();

    var txttitulo_fpedagogica = $.trim($("#txttitulo_fpedagogica").val());
    var txtentidad_fpedagogica = $.trim($("#txtentidad_fpedagogica").val());
    var txtfecha_fpedagogica = $.trim($("#txtfecha_fpedagogica").val());
    var txtdepartamento_fpedagogica = $.trim($("#txtdepartamento_fpedagogica").val());
    var txtciudad_fpedagogica = $.trim($("#txtciudad_fpedagogica").val());
    var txtdireccion_fpedagogica = $.trim($("#txtdireccion_fpedagogica").val());
    if (accion == 'a') {//añadir formacion pedagogica
        if (verificarFormacionPedagogica()) {
            $.ajax({
                url: 'Moe/Docentes/aniadirFormacionPedagogica',
                type: "POST",
                data: {
                    'id_docente': id_docente,
                    'txttitulo_fpedagogica': txttitulo_fpedagogica,
                    'txtentidad_fpedagogica': txtentidad_fpedagogica,
                    'txtfecha_fpedagogica': txtfecha_fpedagogica,
                    'txtdepartamento_fpedagogica': txtdepartamento_fpedagogica,
                    'txtciudad_fpedagogica': txtciudad_fpedagogica,
                    'txtdireccion_fpedagogica': txtdireccion_fpedagogica
                },
                dataType: "JSON",
                success: function (json) {
                    $("·desactivarC").fadeOut(500);
                    if (json.success == true) {
                        toastr.success(json.mensaje);
                        BuscarDocente();
                        $("#FPedagogica").modal('hide');
                    } else {
                        toastr.error(json.mensaje);
                    }
                }
            });
        }
    } else if (accion == 'e') {//editar formacion pedagogica
        if (verificarFormacionPedagogica()) {
            $.ajax({
                url: 'Moe/Docentes/editarFormacionPedagogica',
                type: "POST",
                data: {
                    'id_fpedagogica': id_fpedagogica,
                    'txttitulo_fpedagogica': txttitulo_fpedagogica,
                    'txtentidad_fpedagogica': txtentidad_fpedagogica,
                    'txtfecha_fpedagogica': txtfecha_fpedagogica,
                    'txtdepartamento_fpedagogica': txtdepartamento_fpedagogica,
                    'txtciudad_fpedagogica': txtciudad_fpedagogica,
                    'txtdireccion_fpedagogica': txtdireccion_fpedagogica
                },
                dataType: "JSON",
                success: function (json) {
                    $("·desactivarC").fadeOut(500);
                    if (json.success == true) {
                        toastr.success(json.mensaje);
                        BuscarDocente();
                        $("#FPedagogica").modal('hide');
                    } else {
                        toastr.error(json.mensaje);
                    }
                }
            });
        }
    } else {
        $("#FPedagogica").modal('hide');
    }
}

function borrar_formulario_aniadir_editar_formacion_pedagogica() {//hecho
    //aqui borrar todos los campos
    $("#id_fpedagogica").val('');
    $("#txttitulo_fpedagogica").val('');
    $("#txtentidad_fpedagogica").val('');
    $("#txtfecha_fpedagogica").val('');
    $("#txtdepartamento_fpedagogica").val('');
    $("#txtciudad_fpedagogica").html('<option value="">Seleccione ciudad...</option>');//
    $("#txtdireccion_fpedagogica").val('');
}

function listar_actualizaciones(id_docente) {//hecho
    $("#actualizaciones_del_docente").html('');
    $.ajax({
        url: 'Moe/Docentes/listar_actualizaciones',
        type: "POST",
        data: {
            'id_docente': id_docente
        },
        dataType: "JSON",
        success: function (json) {
            $("·desactivarC").fadeOut(500);
            var fra = '';
            var print = '';
            $.each(json.registros, function (key, data) {
                print += '<tr>';
                print += '<td class="col-md-6">';
                print += '<span>' + data.entidad_certificadora + '</span>';
                print += '</td>';
                print += '<td class="col-md-6">';
                print += '<span>' + data.nombre_curso + '</span><br>';
                print += '<span>' + data.intensidad_horaria + ' horas de intensidad</span><br>';
                print += '<span>' + data.fecha + '</span>';
                print += '</td>';
                print += '</tr>';
            });
            $.each(json.registros, function (key, data) {
                fra += '<tr>';
                fra += '<td class="col-md-6">';
                fra += '<span>' + data.entidad_certificadora + '</span>';
                fra += ' <a style="cursor: pointer;" title="EDITAR" class="btn btn-sm btn-default btn-warning fa fa-pencil-square-o" data-toggle="modal" data-target="#Modal_actualizacion" onclick="aniadir_editar_actualizaciones(\'e\', \'' + data.id + '\', \'' + data.nombre_curso + '\', \'' + data.intensidad_horaria + '\', \'' + data.entidad_certificadora + '\', \'' + data.fecha + '\')"></a>';//<!-- accion, id, nombre, intensidad, entidad, fecha -- >
                fra += ' <a style="cursor: pointer;" title="BORRAR" class="btn btn-sm btn-default btn-danger fa fa-minus-square-o" data-toggle="modal" data-target="#modal_eliminar" onclick="eliminar_elemento(\'RA\',\'' + data.id + '\',\'Eliminar actualización\',\'Esta seguro de eliminar este registro de actualización\')"></a>';//<!--tipo_elemento, id_elemento, titulo_modal, mensaje_modal-- >
                fra += '</td>';
                fra += '<td class="col-md-6">';
                fra += '<span>' + data.nombre_curso + '</span><br>';
                fra += '<span>' + data.intensidad_horaria + ' horas de intensidad</span><br>';
                fra += '<span>' + data.fecha + '</span>';
                fra += '</td>';
                fra += '</tr>';
            });
            $("#printactualizaciones_del_docente").html(print);
            $("#actualizaciones_del_docente").html(fra);
        }
    });
}

function aniadir_editar_actualizaciones(accion, id, nombre, intensidad, entidad, fecha) {//hecho
    borrar_aniadir_editar_actualizaciones();
    $("#accion_global").val(accion);
    if (accion == 'a') {//añadir actualizacion
        $("#Modal_actualizacionTITULO").html('Añadir actualización');
    } else if (accion == 'e') {//editar actualizacion
        $("#Modal_actualizacionTITULO").html('Editar actualización');
        $("#id_actualizacion").val(id);
        $("#txtnombre_curso_actualizacion").val(nombre);
        $("#txtintencidad_horaria_actualizacion").val(intensidad);
        $("#txtentidad_actualizacion").val(entidad);
        $("#txtfecha_actualizacion").val(fecha);
    } else {
        setTimeout(() => {
            $("#Modal_actualizacion").modal('hide');
        }, 200);
    }
}

function borrar_aniadir_editar_actualizaciones() {//hecho
    //borrar todos los campos del modal
    $("#txtnombre_curso_actualizacion").val('');
    $("#txtintencidad_horaria_actualizacion").val('');
    $("#txtentidad_actualizacion").val('');
    $("#txtfecha_actualizacion").val('');
    $("#id_actualizacion").val('');
}

function verificar_aniadir_editar_actualizaciones() {//hecho
    //verificar el llenado de los campos del modal
    var retorno = true;
    var txtnombre_curso_actualizacion = $.trim($("#txtnombre_curso_actualizacion").val());
    var txtintencidad_horaria_actualizacion = $.trim($("#txtintencidad_horaria_actualizacion").val());
    var txtentidad_actualizacion = $.trim($("#txtentidad_actualizacion").val());
    var txtfecha_actualizacion = $.trim($("#txtfecha_actualizacion").val());
    if (txtnombre_curso_actualizacion == '' || txtintencidad_horaria_actualizacion == '' || txtentidad_actualizacion == '' || txtfecha_actualizacion == '') {
        toastr.error('Llene los campos requeridos');
        retorno = false;
    }
    return retorno;
}

function confirmar_aniadir_editar_actualizaciones() {//hecho
    //confirmar las acciones de los modales
    var txtnombre_curso_actualizacion = $.trim($("#txtnombre_curso_actualizacion").val());
    var txtintencidad_horaria_actualizacion = $.trim($("#txtintencidad_horaria_actualizacion").val());
    var txtentidad_actualizacion = $.trim($("#txtentidad_actualizacion").val());
    var txtfecha_actualizacion = $.trim($("#txtfecha_actualizacion").val());
    var id_actualizacion = $("#id_actualizacion").val();
    var id_docente = $("#id_docente").val();
    var accion = $("#accion_global").val();
    if (accion == 'a') {
        if (verificar_aniadir_editar_actualizaciones()) {
            $.ajax({
                url: 'Moe/Docentes/anadirActualizacion',
                type: "POST",
                data: {
                    'id_docente': id_docente,
                    'txtnombre_curso_actualizacion': txtnombre_curso_actualizacion,
                    'txtintencidad_horaria_actualizacion': txtintencidad_horaria_actualizacion,
                    'txtentidad_actualizacion': txtentidad_actualizacion,
                    'txtfecha_actualizacion': txtfecha_actualizacion
                },
                dataType: "JSON",
                success: function (json) {
                    $("·desactivarC").fadeOut(500);
                    if (json.success == true) {
                        toastr.success(json.mensaje);
                        BuscarDocente();
                        $("#Modal_actualizacion").modal('hide');
                    } else {
                        toastr.error(json.mensaje);
                    }
                }
            });
        }
    } else if (accion == 'e') {
        if (verificar_aniadir_editar_actualizaciones()) {
            $.ajax({
                url: 'Moe/Docentes/editarActualizacion',
                type: "POST",
                data: {
                    'id_actualizacion': id_actualizacion,
                    'txtnombre_curso_actualizacion': txtnombre_curso_actualizacion,
                    'txtintencidad_horaria_actualizacion': txtintencidad_horaria_actualizacion,
                    'txtentidad_actualizacion': txtentidad_actualizacion,
                    'txtfecha_actualizacion': txtfecha_actualizacion
                },
                dataType: "JSON",
                success: function (json) {
                    $("·desactivarC").fadeOut(500);
                    if (json.success == true) {
                        toastr.success(json.mensaje);
                        BuscarDocente();
                        $("#Modal_actualizacion").modal('hide');
                    } else {
                        toastr.error(json.mensaje);
                    }
                }
            });
        }
    } else {
        setTimeout(() => {
            $("#Modal_actualizacion").modal('hide');
        }, 200);
    }
}

function listar_experiencia_como_docente(id_docente) {
    $("#experiencia_laboral_como_docente").html('');
    $.ajax({
        url: 'Moe/Docentes/listar_experiencia_como_docente',
        type: "POST",
        data: {
            'id_docente': id_docente
        },
        dataType: "JSON",
        success: function (json) {
            $("·desactivarC").fadeOut(500);
            var fra = '';//
            var print = '';
            $.each(json.registros, function (key, data) {
                print += '<tr>';
                print += '<td class="col-md-6">';
                print += '<span>' + data.empresa + '</span>';
                print += '</td>';
                print += '<td class="col-md-6">';
                print += '<span>' + data.cargo + '</span><br>';
                print += '<span>' + data.descripcion_funciones + ' horas de intensidad</span><br>';
                print += '<span>Desde ' + data.inicio + ' hasta ' + data.fin + '</span>';
                print += '</td>';
                print += '</tr>';
            });
            $.each(json.registros, function (key, data) {
                fra += '<tr>';
                fra += '<td class="col-md-6">';
                fra += '<span>' + data.empresa + '</span>';
                fra += ' <a style="cursor: pointer;" title="EDITAR" class="btn btn-sm btn-default btn-warning fa fa-pencil-square-o" data-toggle="modal" data-target="#Experiencia_docente" onclick="aniadir_editar_experiencia_docente(\'eCd\', \'' + data.id + '\', \'' + data.cargo + '\', \'' + data.empresa + '\', \'' + data.inicio + '\', \'' + data.fin + '\', \'' + data.descripcion_funciones + '\')"></a>';//<!-- accion, id, nombre, intensidad, entidad, fecha -- >
                fra += ' <a style="cursor: pointer;" title="BORRAR" class="btn btn-sm btn-default btn-danger fa fa-minus-square-o" data-toggle="modal" data-target="#modal_eliminar" onclick="eliminar_elemento(\'ED\',\'' + data.id + '\',\'Eliminar experiencia docente\',\'Esta seguro de eliminar este registro de experiencia docente\')"></a>';
                fra += '</td>';
                fra += '<td class="col-md-6">';
                fra += '<span>' + data.cargo + '</span><br>';
                fra += '<span>' + data.descripcion_funciones + ' horas de intensidad</span><br>';
                fra += '<span>Desde ' + data.inicio + ' hasta ' + data.fin + '</span>';
                fra += '</td>';
                fra += '</tr>';
            });
            $("#printexperiencia_laboral_como_docente").html(print);
            $("#experiencia_laboral_como_docente").html(fra);
        }
    });
}

function listar_experiencia_area(id_docente) {//en edicion
    $("#experiencia_laboral_area").html('');
    $.ajax({
        url: 'Moe/Docentes/listar_experiencia_area',
        type: "POST",
        data: {
            'id_docente': id_docente
        },
        dataType: "JSON",
        success: function (json) {
            $("·desactivarC").fadeOut(500);
            var fra = '';//
            var print = '';
            $.each(json.registros, function (key, data) {
                print += '<tr>';
                print += '<td class="col-md-6">';
                print += '<span>' + data.empresa + '</span>';
                print += '</td>';
                print += '<td class="col-md-6">';
                print += '<span>' + data.cargo + '</span><br>';
                print += '<span>' + data.descripcion_funciones + ' horas de intensidad</span><br>';
                print += '<span>Desde ' + data.inicio + ' hasta ' + data.fin + '</span>';
                print += '</td>';
                print += '</tr>';
            });
            $.each(json.registros, function (key, data) {
                fra += '<tr>';
                fra += '<td class="col-md-6">';
                fra += '<span>' + data.empresa + '</span>';
                fra += ' <a style="cursor: pointer;" title="EDITAR" class="btn btn-sm btn-default btn-warning fa fa-pencil-square-o" data-toggle="modal" data-target="#Experiencia_docente" onclick="aniadir_editar_experiencia_docente(\'eCa\', \'' + data.id + '\', \'' + data.cargo + '\', \'' + data.empresa + '\', \'' + data.inicio + '\', \'' + data.fin + '\', \'' + data.descripcion_funciones + '\')"></a>';//<!-- accion, id, nombre, intensidad, entidad, fecha -- >
                fra += ' <a style="cursor: pointer;" title="BORRAR" class="btn btn-sm btn-default btn-danger fa fa-minus-square-o" data-toggle="modal" data-target="#modal_eliminar" onclick="eliminar_elemento(\'EA\',\'' + data.id + '\',\'Eliminar experiencia laboral\',\'Esta seguro de eliminar este registro de experiencia laboral\')"></a>';
                fra += '</td>';
                fra += '<td class="col-md-6">';
                fra += '<span>' + data.cargo + '</span><br>';
                fra += '<span>' + data.descripcion_funciones + ' horas de intensidad</span><br>';
                fra += '<span>Desde ' + data.inicio + ' hasta ' + data.fin + '</span>';
                fra += '</td>';
                fra += '</tr>';
            });
            $("#printexperiencia_laboral_area").html(print);
            $("#experiencia_laboral_area").html(fra);
        }
    });
}

function aniadir_editar_experiencia_docente(accion, id, puesto, empresa, inicio, fin, descripcion) {
    $("#accion_global").val(accion);
    borrar_aniadir_editar_experiencia_docente();
    if (accion == 'aCd') {
        $("#Experiencia_docenteTITULO").html("Añadir experiencia docente");
    } else if (accion == 'eCd') {
        $("#Experiencia_docenteTITULO").html("Editar experiencia docente");
        $("#id_experiencia").val(id);
        $("#txtNombre_puesto").val(puesto);
        $("#txtnombre_empresa").val(empresa);
        $("#txtinicio_labor").val(inicio);
        $("#txtfin_labor").val(fin);
        $("#txtdescripcion_funciones").val(descripcion);
    } else if (accion == 'aCa') {
        $("#Experiencia_docenteTITULO").html("Añadir experiencia laboral en el area");
    } else if (accion == 'eCa') {
        $("#Experiencia_docenteTITULO").html("Editar experiencia laboral en el area");
        $("#id_experiencia").val(id);
        $("#txtNombre_puesto").val(puesto);
        $("#txtnombre_empresa").val(empresa);
        $("#txtinicio_labor").val(inicio);
        $("#txtfin_labor").val(fin);
        $("#txtdescripcion_funciones").val(descripcion);
    } else {
        setTimeout(() => {
            $("#Experiencia_docente").modal('hide');
        }, 200);
    }
}
function borrar_aniadir_editar_experiencia_docente() {//hecho
    //aqui borrar todos los campos
    $("#id_experiencia").val('');
    $("#txtNombre_puesto").val('');
    $("#txtnombre_empresa").val('');
    $("#txtinicio_labor").val('');
    $("#txtfin_labor").val('');
    $("#txtdescripcion_funciones").val('');
}

function verificar_llenado_aniadir_editar_experiencia_docente() {//hecho
    var retorno = true;
    var txtNombre_puesto = $.trim($("#txtNombre_puesto").val());
    var txtnombre_empresa = $.trim($("#txtnombre_empresa").val());
    var txtinicio_labor = $.trim($("#txtinicio_labor").val());
    var txtfin_labor = $.trim($("#txtfin_labor").val());
    var txtdescripcion_funciones = $.trim($("#txtdescripcion_funciones").val());
    if (txtNombre_puesto == '' || txtnombre_empresa == '' || txtinicio_labor == '' || txtfin_labor == '' || txtdescripcion_funciones == '') {
        toastr.error('Llene todos los campos requeridos');
        retorno = false;
    }
    return retorno;
}

function confirmar_aniadir_editar_experiencia_docente() {
    var txtNombre_puesto = $.trim($("#txtNombre_puesto").val());
    var txtnombre_empresa = $.trim($("#txtnombre_empresa").val());
    var txtinicio_labor = $.trim($("#txtinicio_labor").val());
    var txtfin_labor = $.trim($("#txtfin_labor").val());
    var txtdescripcion_funciones = $.trim($("#txtdescripcion_funciones").val());
    var id_docente = $("#id_docente").val();
    var id_experiencia = $("#id_experiencia").val();
    var accion = $("#accion_global").val();

    if (accion == 'aCd') {//añadir experiencia como docente
        if (verificar_llenado_aniadir_editar_experiencia_docente()) {
            $.ajax({
                url: 'Moe/Docentes/aniadirExperienciaDocente',
                type: "POST",
                data: {
                    'id_docente': id_docente,
                    'txtNombre_puesto': txtNombre_puesto,
                    'txtnombre_empresa': txtnombre_empresa,
                    'txtinicio_labor': txtinicio_labor,
                    'txtfin_labor': txtfin_labor,
                    'txtdescripcion_funciones': txtdescripcion_funciones
                },
                dataType: "JSON",
                success: function (json) {
                    $("·desactivarC").fadeOut(500);
                    if (json.success == true) {
                        toastr.success(json.mensaje);
                        BuscarDocente();
                        $("#Experiencia_docente").modal('hide');
                    } else {
                        toastr.error(json.mensaje);
                    }
                }
            });
        }
    } else if (accion == 'eCd') {//editar experiencia como docente
        if (verificar_llenado_aniadir_editar_experiencia_docente()) {
            $.ajax({
                url: 'Moe/Docentes/editarExperienciaDocente',
                type: "POST",
                data: {
                    'id_experiencia': id_experiencia,
                    'txtNombre_puesto': txtNombre_puesto,
                    'txtnombre_empresa': txtnombre_empresa,
                    'txtinicio_labor': txtinicio_labor,
                    'txtfin_labor': txtfin_labor,
                    'txtdescripcion_funciones': txtdescripcion_funciones
                },
                dataType: "JSON",
                success: function (json) {
                    $("·desactivarC").fadeOut(500);
                    if (json.success == true) {
                        toastr.success(json.mensaje);
                        BuscarDocente();
                        $("#Experiencia_docente").modal('hide');
                    } else {
                        toastr.error(json.mensaje);
                    }
                }
            });
        }
    } else if (accion == 'aCa') {//añadir experiencia en el area
        if (verificar_llenado_aniadir_editar_experiencia_docente()) {
            $.ajax({
                url: 'Moe/Docentes/aniadirExperienciaArea',
                type: "POST",
                data: {
                    'id_docente': id_docente,
                    'txtNombre_puesto': txtNombre_puesto,
                    'txtnombre_empresa': txtnombre_empresa,
                    'txtinicio_labor': txtinicio_labor,
                    'txtfin_labor': txtfin_labor,
                    'txtdescripcion_funciones': txtdescripcion_funciones
                },
                dataType: "JSON",
                success: function (json) {
                    $("·desactivarC").fadeOut(500);
                    if (json.success == true) {
                        toastr.success(json.mensaje);
                        BuscarDocente();
                        $("#Experiencia_docente").modal('hide');
                    } else {
                        toastr.error(json.mensaje);
                    }
                }
            });
        }
    } else if (accion == 'eCa') {//editar experiencia en el area
        if (verificar_llenado_aniadir_editar_experiencia_docente()) {
            $.ajax({
                url: 'Moe/Docentes/editarExperienciaArea',
                type: "POST",
                data: {
                    'id_experiencia': id_experiencia,
                    'txtNombre_puesto': txtNombre_puesto,
                    'txtnombre_empresa': txtnombre_empresa,
                    'txtinicio_labor': txtinicio_labor,
                    'txtfin_labor': txtfin_labor,
                    'txtdescripcion_funciones': txtdescripcion_funciones
                },
                dataType: "JSON",
                success: function (json) {
                    $("·desactivarC").fadeOut(500);
                    if (json.success == true) {
                        toastr.success(json.mensaje);
                        BuscarDocente();
                        $("#Experiencia_docente").modal('hide');
                    } else {
                        toastr.error(json.mensaje);
                    }
                }
            });
        }
    } else {
        setTimeout(() => {
            $("#Experiencia_docente").modal('hide');
        }, 200);
    }
}

//funciones de añadir con su respectivo blanqueado de campos

//funciones condicionales

$("#terminoSIoNO").change(() => {//hecho
    var terminoSIoNO = $("#terminoSIoNO").val();
    var solo_div = document.getElementById('solo_div');
    var inicio = document.getElementById('txtinicio_facamedica');
    var fin = document.getElementById('txtfinalizo_facademica');
    var spanFin = document.getElementById('txtfinalizo_facademicaSPAN');
    if (terminoSIoNO == '') {
        solo_div.setAttribute('style', 'display:none');
        $("#txtinicio_facamedica").val('');
        $("#txtfinalizo_facademica").val('');
    } else if (terminoSIoNO == 'SI') {
        solo_div.setAttribute('style', 'display:block');
        inicio.setAttribute('style', 'display:block;');
        fin.setAttribute('style', 'display:block;');
        spanFin.setAttribute('style', 'display:block;');
    } else if (terminoSIoNO == 'NO') {
        solo_div.setAttribute('style', 'display:block');
        inicio.setAttribute('style', 'display:block;');
        fin.setAttribute('style', 'display:none;');
        spanFin.setAttribute('style', 'display:none;');
        $("#txtfinalizo_facademica").val('');
    }
});

$("#editDocumento").keyup(() => {//hecho
    var mmm = $.trim($("#editDocumento").val());
    mmm.replace('-', '');
    mmm.replace('.', '');
    mmm.replace(',', '');
    mmm.replace('e', '');
    mmm.replace('E', '');
    mmm.replace('+', '');
    $("#editDocumento").val(mmm)
});

$("#editTelefono1").keyup(() => {//hecho
    var mmm = $.trim($("#editTelefono1").val());
    mmm.replace('-', '');
    mmm.replace('.', '');
    mmm.replace(',', '');
    mmm.replace('e', '');
    mmm.replace('E', '');
    mmm.replace('+', '');
    $("#editTelefono1").val(mmm)
});

$("#editTelefono2").keyup(() => {//hecho
    var mmm = $.trim($("#editTelefono2").val());
    mmm.replace('-', '');
    mmm.replace('.', '');
    mmm.replace(',', '');
    mmm.replace('e', '');
    mmm.replace('E', '');
    mmm.replace('+', '');
    $("#editTelefono2").val(mmm)
});

//funciones condicionales

//funciones de escucha

$("#editNombres").change(() => {//hecho
    guardarBasicos_adicionales();
});

$("#editApellidos").change(() => {//hecho
    guardarBasicos_adicionales();
});

$("#editDocumento").change(() => {//hecho
    guardarBasicos_adicionales();
});

$("#editGenero").change(() => {//hecho
    guardarBasicos_adicionales();
});

$("#editFechaNacimiento").change(() => {//hecho
    guardarBasicos_adicionales();
});

$("#editTelefono1").change(() => {//hecho
    guardarBasicos_adicionales();
});

$("#editTelefono2").change(() => {//hecho
    guardarBasicos_adicionales();
});

$("#editCorreoPersonal").change(() => {//hecho
    guardarBasicos_adicionales();
});

$("#editCorreoInstitucional").change(() => {//hecho
    guardarBasicos_adicionales();
});

$("#editTipoContrato").change(() => {//hecho
    guardarBasicos_adicionales();
});

//funciones de escucha

function guardarBasicos_adicionales() {//hecho
    var editNombres = $.trim($("#editNombres").val());
    var editApellidos = $.trim($("#editApellidos").val());
    var editDocumento = $.trim($("#editDocumento").val());
    var editGenero = $.trim($("#editGenero").val());
    var editFechaNacimiento = $.trim($("#editFechaNacimiento").val());
    var editTelefono1 = $.trim($("#editTelefono1").val());
    var editTelefono2 = $.trim($("#editTelefono2").val());
    var editCorreoPersonal = $.trim($("#editCorreoPersonal").val());
    var editCorreoInstitucional = $.trim($("#editCorreoInstitucional").val());
    var editTipoContrato = $.trim($("#editTipoContrato").val());
    var id_docente = $("#id_docente").val();
    var URL = 'Moe/Docentes/guardarDatosBasicosDocente';
    $.ajax({
        url: URL,
        type: "POST",
        data: {
            'id_docente': id_docente,
            'txtnombreDocente': editNombres,
            'txtApellidoDocente': editApellidos,
            'txtIdentificacion': editDocumento,
            'txtGenero': editGenero,
            'txtFecha_nacimiento_docente': editFechaNacimiento,
            'txtTelefonoDocente': editTelefono1,
            'txtTelefono2Docente': editTelefono2,
            'txtEmailDocente_personal': editCorreoPersonal,
            'txtEmailDocente': editCorreoInstitucional,
            'txttipo_contrato': editTipoContrato
        },
        dataType: "JSON",
        success: function (json) {
            $("·desactivarC").fadeOut(500);
            if (json.success == true) {
                toastr.success(json.mensaje);
                BuscarDocente();
            } else {
                toastr.success(json.mensaje)
            }
        }
    });
}

function eliminar_elemento(tipo_elemento, id_elemento, titulo_modal, mensaje_modal) {//en edicion
    $("#tipo_elemento_modal_eliminar").val(tipo_elemento);
    $("#id_modal_eliminar").val(id_elemento);
    $("#modal_eliminarTITULO").html(titulo_modal);
    $("#modal_eliminarMENSAJE").html(mensaje_modal);
}

function confirmar_eliminar_elemento() {//en edicion
    var tipo_elemento = $("#tipo_elemento_modal_eliminar").val();
    var id_modal_eliminar = $("#id_modal_eliminar").val();
    if (tipo_elemento == 'FA') {//eliminar formacion academica
        $.ajax({
            url: 'Moe/Docentes/eliminarFormacionAcademica',
            type: "POST",
            data: {
                'id_modal_eliminar': id_modal_eliminar
            },
            dataType: "JSON",
            success: function (json) {
                $("·desactivarC").fadeOut(500);
                if (json.success == true) {
                    toastr.success(json.mensaje);
                    BuscarDocente();
                    $("#modal_eliminar").modal('hide');
                } else {
                    toastr.error(json.mensaje);
                }
            }
        });
    } else if (tipo_elemento == 'FP') {//eliminar formacion pedagogica
        $.ajax({
            url: 'Moe/Docentes/eliminarFormacionPedagogica',
            type: "POST",
            data: {
                'id_modal_eliminar': id_modal_eliminar
            },
            dataType: "JSON",
            success: function (json) {
                $("·desactivarC").fadeOut(500);
                if (json.success == true) {
                    toastr.success(json.mensaje);
                    BuscarDocente();
                    $("#modal_eliminar").modal('hide');
                } else {
                    toastr.error(json.mensaje);
                }
            }
        });
    } else if (tipo_elemento == 'ED' || tipo_elemento == 'EA') {//eliminar experiencia docente y eliminar experiencia laboral en el area
        $.ajax({
            url: 'Moe/Docentes/eliminarExperienciaDocente',
            type: "POST",
            data: {
                'id_modal_eliminar': id_modal_eliminar
            },
            dataType: "JSON",
            success: function (json) {
                $("·desactivarC").fadeOut(500);
                if (json.success == true) {
                    toastr.success(json.mensaje);
                    BuscarDocente();
                    $("#modal_eliminar").modal('hide');
                } else {
                    toastr.error(json.mensaje);
                }
            }
        });
    } else if (tipo_elemento == 'RA') {//eliminar registro actualizacion
        $.ajax({
            url: 'Moe/Docentes/eliminarRegistroActualizacion',
            type: "POST",
            data: {
                'id_modal_eliminar': id_modal_eliminar
            },
            dataType: "JSON",
            success: function (json) {
                $("·desactivarC").fadeOut(500);
                if (json.success == true) {
                    toastr.success(json.mensaje);
                    BuscarDocente();
                    $("#modal_eliminar").modal('hide');
                } else {
                    toastr.error(json.mensaje);
                }
            }
        });
    } else {
        toastr.error('Eliminar no definido');
    }
}

$("#txtdepartamento_facademica").change(function () {//hecho
    var departamento = $("#txtdepartamento_facademica").val();
    verCiudades(departamento, 'txtciudad_facademica')
});

$("#txtdepartamento_fpedagogica").change(function () {//hecho
    var departamento = $("#txtdepartamento_fpedagogica").val();
    verCiudades(departamento, 'txtciudad_fpedagogica')
});

function verCiudades(departamento, que_select_ciudad) {
    combobox(que_select_ciudad, 'Sectores/Empresa/ListarMunicipios?departamento=' + departamento, 'Seleccione ciudad...');
}

$("#foto_perfil_docente").change(function () {//hecho
    var archivo = document.getElementById("foto_perfil_docente").files[0];
    var visualizacion = document.getElementById("visualizacion_perfil");
    var reader = new FileReader();
    console.log(archivo);
    if (archivo) {
        reader.readAsDataURL(archivo);
        reader.onloadend = function () {
            visualizacion.src = reader.result;
            visualizacion.style = 'width:3cm !important;height:4cm !important;';
            visualizacion.setAttribute('class', 'img-thumbnail');
        }
    } else {
        visualizacion.src = '';
        visualizacion.style = '';
        visualizacion.setAttribute('class', '');
    }
});

function guardar_foto_perfil() {//hecho
    var archivo = document.getElementById("foto_perfil_docente").files[0];
    var reader = new FileReader();
    var resultado = '';
    var id_docente = $("#id_docente").val();
    var direccion = 'Moe/Docentes/guardarFotoDocente';
    if (archivo != '') {
        reader.readAsDataURL(archivo);
        reader.onloadend = function () {
            resultado = reader.result;
        }
        setTimeout(() => {
            $.ajax({
                url: direccion,
                type: "POST",
                data: {
                    'img_docente': resultado,
                    'id_docente': id_docente
                },
                dataType: "JSON",
                success: function (json) {
                    $("·desactivarC").fadeOut(500);
                    if (json.success == true) {
                        BuscarDocente();
                        toastr.success(json.mensaje);
                        $("#modal_editar_imagen").modal('hide');
                    } else {
                        toastr.error(json.mensaje);
                    }
                }
            });
        }, 500);
    } else {
        toastr.error('No ha seleccionado ningun archivo', 'Peligro');
    }
}

function BuscarDocente() {//hecho
    var id_docente = $("#id_docente").val();
    var direccion = 'Moe/Docentes/BuscarDocente';
    $.ajax({
        url: direccion,
        type: "POST",
        data: {
            'id_docente': id_docente
        },
        dataType: "JSON",
        success: function (json) {
            $("·desactivarC").fadeOut(500);
            if (json.success == true) {
                ///
                $("#editNombres").val(json.consulta['nombre_docente']);
                $("#editApellidos").val(json.consulta['apellido_docente']);
                $("#editDocumento").val(json.consulta['cedula_docente']);
                $("#editGenero").val(json.consulta['genero_docente']);
                $("#editFechaNacimiento").val(json.consulta['fecha_nacimiento_doc']);
                $("#editTelefono1").val(json.consulta['telefono_docente']);
                $("#editTelefono2").val(json.consulta['telefono2_docente']);
                $("#editCorreoPersonal").val(json.consulta['email_personal_docente']);
                $("#editCorreoInstitucional").val(json.consulta['email_docente']);
                $("#editTipoContrato").val(json.consulta['tipo_contrato_docente']);
                ///
                $("#printNombres").html(json.consulta['nombre_docente']);
                $("#printApellidos").html(json.consulta['apellido_docente']);
                $("#printDocumento").html(json.consulta['cedula_docente']);
                $("#printGenero").html(json.consulta['genero_docente']);
                $("#printFechaNacimiento").html(json.consulta['fecha_nacimiento_doc']);
                $("#printTelefono1").html(json.consulta['telefono_docente']);
                $("#printTelefono2").html(json.consulta['telefono2_docente']);
                $("#printCorreoPersonal").html(json.consulta['email_personal_docente']);
                $("#printCorreoInstitucional").html(json.consulta['email_docente']);
                $("#printTipoContrato").html(json.consulta['tipo_contrato_docente']);
                ///
                if (json.consulta['foto_docente'] == '') {
                    if (json.consulta['genero_docente'] == 'Femenino') {
                        document.getElementById('editimagen').src = 'externo/estilos/Imagenes/ellaAvatar.jpg';
                        document.getElementById('printimagen').src = 'externo/estilos/Imagenes/ellaAvatar.jpg';
                    } else if (json.consulta['genero_docente'] == 'Masculino') {
                        document.getElementById('editimagen').src = 'externo/estilos/Imagenes/elAvatar.jpg';
                        document.getElementById('printimagen').src = 'externo/estilos/Imagenes/elAvatar.jpg';
                    }
                } else {
                    document.getElementById('editimagen').src = json.consulta['foto_docente'];
                    document.getElementById('printimagen').src = json.consulta['foto_docente'];
                }
            } else {
                btn_cerrar_vista_secundaria();
            }
        }
    });
    listarFormacionAcademica(id_docente);
    listarFormacionPedagogica(id_docente);
    listar_actualizaciones(id_docente);
    listar_experiencia_como_docente(id_docente);
    listar_experiencia_area(id_docente);
}

$("#editimagen").click(() => {//hecho
    $("#modal_editar_imagen").modal('show');
    var visualizacion = document.getElementById("visualizacion_perfil");
    visualizacion.src = '';
    visualizacion.style = '';
    visualizacion.setAttribute('class', '');
    $("#foto_perfil_docente").val('');
});