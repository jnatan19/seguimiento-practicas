$(document).ready(function() {
    ListarOferta();
    combobox('filtroperiodo', 'Oferta/OfertaPrograma/CargarFiltroPeriodo', 'Seleccione périodo');
    combobox('filtroperiodoclonacion', 'Oferta/OfertaPrograma/CargarFiltroPeriodo', 'Seleccione périodo');
    combobox('filtroperiodocomportamiento', 'Rocky/Dashadmision/CargarPeriodoMatricula', 'Seleccione périodo');
    ListarOfertaDes();
    CargarCursosPorOfertar();
    //boton deshabilitar clonar oferta

    $('[data-toggle="tooltip"]').tooltip();
    //funcion cargar los programas desde el combo sede
    $('.select2').select2();

    $("#btn_todas_las_ofertas").click(function() {
        $(".desactivarC").fadeIn(500);
        $("#filtroperiodo").val('');
        $("#filtrobuscar").val('');
        ListarOferta();
        $(".desactivarC").fadeOut(500);

    });

    $("#sede").change(function() {
        var sede = $("#sede").val();
        var periodo = $("#periodo").val();
        $("#horario").val("");
        $("#curso").val("");
        combobox('programa', 'Oferta/OfertaPrograma/CargarProgramasCurso?periodos=' + periodo + '&sedes=' + sede, 'Seleccione un programa...');
    });

    //funcion cargar programas academicos desde el combo programas
    $("#programa").change(function() {
        var sede = $("#sede").val();
        var periodo = $("#periodo").val();
        var programa = $("#programa").val();
        combobox('horario', 'Oferta/OfertaPrograma/CargarHorariosCurso?periodos=' + periodo + '&sedes=' + sede + '&programas=' + programa, 'Seleccione un horario...');
        $("#curso").val("");
    });

    //funcion para cargar los programas desde el combo horarios   
    $("#horario").change(function() {
        var periodo = $("#periodo").val();
        var programa = $("#programa").val();
        var horario = $("#horario").val();
        var sede = $("#sede").val();
        combobox('curso', 'Oferta/OfertaPrograma/CargarCursos?periodos=' + periodo + '&sedes=' + sede + '&programas=' + programa + '&horarios=' + horario, 'Seleccione curso');
    });

    $("#periodo").change(function() {
        $("#sede").val("");
        $("#programa").val("");
        $("#horario").val("");
        combobox('sede', 'Marge/Inscripcion/CargarSedes', 'Seleccione una sede...');

    });

    $("#desde").change(function() {
        var desde = $('#desde').val();
        $('#hasta').val(desde);
        $('#periodo').val("");
        $('#sede').val("");
        $('#programa').val("");
        $('#horario').val("");
        $('#curso').val("");

    });

    //validacion de la fecha final de periodo
    $("#hasta").change(function() {
        var desde = $('#desde').val();
        var hasta = $('#hasta').val();

        var fechasel = new Date(hasta);
        var anio = hasta.substring(2, 4);
        var mesel = fechasel.getMonth() + 2;

        if (mesel < 10) {
            var mes = '0' + mesel;

        } else {

            var mes = mesel;
        }

        if (mesel > 12) {

            var nmes = mesel - 12;
            var mes = '0' + nmes;
            var nyear = fechasel.getFullYear() + 1;
            var anio = (nyear.toString().substr(2, 2));

        } else if (mesel < 10) {
            var mes = '0' + mesel;
        } else {

            var mes = mesel;
        }
        var mesperiodo = anio + '-' + mes;

        if (hasta < desde) {
            swal("¡Advertencia!", "La fecha final de creación de la oferta académica  no puede ser menor a la fecha inicial Verifique la fecha final seleccionada", "error");
            $("#hasta").val("");
            $("#hasta").focus();

        } else {
            combobox('periodo', 'Oferta/OfertaPrograma/CargarPeriodo?periodos=' + mesperiodo, 'Seleccione Periodo...');
        }
    });

    //buscador sencillo de cursos por ofertar
    $('#filtrar').keyup(function() {
        var rex = new RegExp($(this).val(), 'i');
        $('.buscar tr').hide();
        $('.buscar tr').filter(function() {
            return rex.test($(this).text());
        }).show();

    });

    //buscador sencillo de cursos por ofertar
    $('#filtrobuscar').keyup(function() {
        var rex = new RegExp($(this).val(), 'i');
        $('.buscar tr').hide();
        $('.buscar tr').filter(function() {
            return rex.test($(this).text());
        }).show();

    });

    //buscador sencillo de cursos por ofertar
    $("#filtroperiodo").change(function() {
        $(".desactivarC").fadeIn(500);
        ListarOfertaPorPeriodos();
        $(".desactivarC").fadeOut(500);
    });

    //select para listar la consulta de las ofertas a clonar en masicvo
    $("#filtroperiodoclonacion").change(function() {
        $(".desactivarC").fadeIn(500);
        $("#fechadesdeclonacion").val('');
        $("#fechahastaclonacion").val('');
        $("#periodoclonacion").val('');
        ListarOfertaPorPeriodosClonacionMasivo();
        $(".desactivarC").fadeOut(500);
    });

    //validacion de la fecha inicial de periodo
    $("#Cdesde").change(function() {
        var Cdesde = $("#Cdesde").val();
        var Chasta = $("#Chasta").val();
        $("#Chasta").val(Cdesde);
        $("#Cperiodo").val("");

    });

    //validacion de fecha final de clonacion de la oferta educativa
    $("#Chasta").change(function() {
        var Cdesde = $("#Cdesde").val();
        var Chasta = $("#Chasta").val();

        var fechasel = new Date(Chasta);
        var anio = Chasta.substring(2, 4);
        var mesel = fechasel.getMonth() + 2;

        if (mesel < 10) {
            var mes = '0' + mesel;

        } else {

            var mes = mesel;
        }

        if (mesel > 12) {

            var nmes = mesel - 12;
            var mes = '0' + nmes;
            var nyear = fechasel.getFullYear() + 1;
            var anio = (nyear.toString().substr(2, 2));

        } else if (mesel < 10) {
            var mes = '0' + mesel;
        } else {

            var mes = mesel;
        }
        var mesperiodo = anio + '-' + mes;
        $("#periodoFecha").val(mesperiodo);
        var periodos = $("#periodoFecha").val();

        if (Chasta < Cdesde) {
            swal("¡Advertencia!", "La fecha final de clonación de la oferta académica  no puede ser menor a la fecha inicial Verifique la fecha final seleccionada", "error");
            $("#Chasta").val("");
            $("#Cdesde").val("");
            $("#Cdesde").focus();

        } else {
            combobox('Cperiodo', 'Oferta/OfertaPrograma/CargarPeriodoClonar?periodos=' + periodos, 'Seleccione Periodo...');
        }
    });
    //validacion clonacion en masivo validacion de la fecha inicial
    $("#fechadesdeclonacion").change(function() {
        var Cdesde = $("#fechadesdeclonacion").val();
        var Chasta = $("#fechahastaclonacion").val();
        $("#fechahastaclonacion").val(Cdesde);
        $("#periodoclonacion").val("");

    });

    //validacion de fecha final de clonacion en masico de la oferta educativa
    $("#fechahastaclonacion").change(function() {
        var Cdesde = $("#fechadesdeclonacion").val();
        var Chasta = $("#fechahastaclonacion").val();

        var fechasel = new Date(Chasta);
        var anio = Chasta.substring(2, 4);
        var mesel = fechasel.getMonth() + 2;

        if (mesel < 10) {
            var mes = '0' + mesel;

        } else {

            var mes = mesel;
        }

        if (mesel > 12) {

            var nmes = mesel - 12;
            var mes = '0' + nmes;
            var nyear = fechasel.getFullYear() + 1;
            var anio = (nyear.toString().substr(2, 2));

        } else if (mesel < 10) {
            var mes = '0' + mesel;
        } else {

            var mes = mesel;
        }

        var mesperiodo = anio + '-' + mes;

        $("#periodofechaclonacion").val(mesperiodo);
        var periodosclonar = $("#periodofechaclonacion").val();

        if (Chasta < Cdesde) {
            swal("¡Advertencia!", "La fecha final de clonación de la oferta académica  no puede ser menor a la fecha inicial Verifique la fecha final seleccionada", "error");
            $("#fechahastaclonacion").val("");
            $("#fechadesdeclonacion").val("");
            $("#fechadesdeclonacion").focus();

        } else {
            combobox('periodoclonacion', 'Oferta/OfertaPrograma/CargarPeriodoClonarMasivo?periodosclonar=' + periodosclonar, 'Seleccione Periodo...');
        }
    });
    //funcion para la validación de los periodo a clonación

    $("#periodoclonacion").change(function() {

        var periodoclonacion = $("#periodoclonacion").val();
        $.ajax({
            url: "Oferta/OfertaPrograma/Validarclonaroferta",
            type: "POST",
            data: { 'periodoclonacion': periodoclonacion },
            dataType: "JSON",
            success: function(json) {
                if (json.success == true) {
                    mensaje("¡Advertencia!", json.mensaje, "warning");
                    $("#periodoclonacion").val('');
                    $("#fechadesdeclonacion").val('');
                    $("#fechahastaclonacion").val('');

                }
            }
        });

    });

})

//funcion consulta agrupada de matriculas 
$("#filtroperiodocomportamiento").change(function() {

    var filtroperiodocomportamiento = $("#filtroperiodocomportamiento").val();
    $(".desactivarC").fadeIn(500);

    $.ajax({
        url: "Oferta/OfertaPrograma/MatriculasAgrupadaSedePeriodo",
        type: "POST",
        data: {
            'filtroperiodocomportamiento': filtroperiodocomportamiento,
        },
        dataType: "JSON",
        success: function(json) {
            if (json.success == true) {

                $("#tbl_comportamiento_oferta tbody").html('<tr><td colspan="6" class="center">Cargado...</td></tr>');
                lista = '';
                var i = 1,
                    tot = 0;
                estado = '';
                if (json.length != 0) {
                    $.each(json.lista, function(key, data) {
                        if (data.estado_registro == '1') {
                            estado = '<span class="label label-success">' + data.valor_registro + '</span>';
                        } else {
                            estado = '<span class="label label-primary">' + data.valor_registro + '</span>';
                        }

                        lista += '<tr>';
                        lista += '<td>' + i + '</td>';
                        lista += '<td>' + data.codigo_curso + '</td>';
                        lista += '<td>' + data.periodo + '</td>';
                        lista += '<td>' + data.nombre_programa + '</td>';
                        lista += '<td>' + data.nombre_sede + '/' + data.nombre_horario + '/' + data.dia_horario + '</td>';
                        lista += '<td>' + estado + '</td>';
                        lista += '<td>' + data.total + '</td>';
                        lista += '</tr>';
                        //  pensum.push(data.id_modulo);
                        i++;
                        tot += parseInt(data.total);
                    });

                } else {
                    lista = '<tr><td colspan="6" class="center">Sin resultados</td></tr>';
                }

                $("#tbl_comportamiento_oferta tbody").html(lista);
                $("#TotalMatriculas").html(tot);

            } else {

                $("#tbl_comportamiento_oferta tbody").html('<tr><td colspan="6" style="text-align:center">¡No se encontraron estudiantes matriculados!</td></tr>');

            }
            $(".desactivarC").fadeOut(500);
        },
    });

});;

//funcion cargar toda las ogertas
function ListarOferta() {
    $("#tbl_oferta tbody").html("");
    $.ajax({
        url: "Oferta/OfertaPrograma/ListarOferta",
        dataType: "JSON",
        success: function(json) {
            if (json.success == true) {

                $("#tbl_oferta tbody").html('<tr><td colspan="8" class="center">Cargado...</td></tr>');
                lista = '', borrar = '', restore = '', clonar = '', off = 'off', on = 'on';
                var i = 1;

                if (json.lista.length != 0) {
                    $.each(json.lista, function(key, data) {

                        if (data.estado_oferta == 'on') {
                            estado = 'Habilitado';
                        } else if (data['estado_oferta'] == 'off') {
                            estado = 'Deshabilitado';
                        } else {
                            estado = 'Error';
                        }

                        borrar = '<button class="btn btn-sm btn-danger fa fa-trash-o"  data-toggle="modal"  onClick = "ModalEstadoOferta(' + data.id_oferta + ',' + "'" + off + "'" + ')"></button>';

                        restore = '<button class="btn btn-sm btn-success fa fa-check"  data-toggle="modal"  onClick = "ModalEstadoOferta(' + data.id_oferta + ',' + "'" + on + "'"
                        ')"></button>';

                        clonar = '<button class="btn btn-sm btn-primary fa fa-legal"  data-toggle="modal"  onClick = "ModalClonarOferta(' + data.id_oferta + ',' + data.curso_ofertafk + ',' + data.sede_ofertafk + ',' + data.programa_ofertafk + ',' + data.horario_ofertafk + ',' + data.periodo_ofertafk + ',' +
                            "'" + data.codigo_curso + "'" + ',' + "'" + data.nombre_sede + "'" + ',' + "'" + data.nombre_programa + "'" + ',' + "'" + data.nombre_horario + "'" + ')"></button>';

                        if (data.estado_oferta == 'on') {
                            opcion = borrar;
                        } else {
                            opcion = restore;
                        }

                        lista += '<tr>';
                        lista += '<td>' + i + '</td>';
                        lista += '<td>' + data.desde + '</td>';
                        lista += '<td>' + data.hasta + '</td>';
                        lista += '<td>' + data.codigo_curso + ' ' + '<span class="label label-danger">' + ' ' + data.periodo + '</span></td>';
                        lista += '<td>' + data.nombre_programa + '</td>';
                        lista += '<td>' + data.nombre_sede + '/' + data.nombre_horario + '/' + data.dia_horario + '</td>';
                        lista += '<td>' + estado + '</td>';
                        lista += '<td>' + opcion + '</td>';
                        lista += '<td>' + clonar + '</td>';
                        lista += '</tr>';
                        i++;

                    });
                    $("#CantidadOfertas").html(i - 1);

                } else {
                    lista = '<tr><td colspan="8" class="center">Sin resultados</td></tr>';
                }
                $("#tbl_oferta tbody").html(lista);
            } else {
                $("#tbl_oferta tbody").html('<tr><td colspan="8" style="text-align:center">¡No se encontraron cursos por ofertar!</td></tr>');
            }
        },
    });
}
//funcion cargar toda las ofertas deshabilitadas
function ListarOfertaDes() {
    $("#tbl_ofertaDes tbody").html("");
    $.ajax({
        url: "Oferta/OfertaPrograma/ListarOfertaDes",
        dataType: "JSON",
        success: function(json) {
            if (json.success == true) {

                $("#tbl_ofertaDes tbody").html('<tr><td colspan="8" class="center">Cargado...</td></tr>');
                lista = '', restore = '', off = 'off', on = 'on';
                var i = 1;

                if (json.lista.length != 0) {
                    $.each(json.lista, function(key, data) {

                        if (data.estado_oferta == 'on') {
                            estado = 'Habilitado';
                        } else if (data['estado_oferta'] == 'off') {
                            estado = 'Deshabilitado';
                        } else {
                            estado = 'Error';
                        }

                        restore = '<button class="btn btn-sm btn-success	fa fa-check-square"  data-toggle="modal" title="Habilitar" onClick = "ModalEstadoOferta(' + data.id_oferta + ',' + "'" + on + "'" + ')"></button>';

                        lista += '<tr>';
                        lista += '<td>' + i + '</td>';
                        lista += '<td>' + data.desde + '</td>';
                        lista += '<td>' + data.hasta + '</td>';
                        lista += '<td>' + data.codigo_curso + ' ' + '<span class="label label-danger">' + ' ' + data.periodo + '</span></td>';
                        lista += '<td>' + data.nombre_programa + '</td>';
                        lista += '<td>' + data.nombre_sede + '/' + data.nombre_horario + '/' + data.dia_horario + '</td>';
                        lista += '<td>' + estado + '</td>';
                        lista += '<td>' + restore + '</td>';
                        lista += '</tr>';
                        i++;

                    });
                    $("#CantidadOfertaDeshabilitadas").html(i - 1);

                } else {
                    lista = '<tr><td colspan="8" class="center">Sin resultados</td></tr>';
                }
                $("#tbl_ofertaDes tbody").html(lista);
            } else {
                $("#tbl_ofertaDes tbody").html('<tr><td colspan="8" style="text-align:center">¡No se encontraron cursos por ofertar!</td></tr>');
            }
        },
    });
}

//funcion listar oferta por periodo
function ListarOfertaPorPeriodos() {
    var filtroperiodo = $("#filtroperiodo").val();
    $("#tbl_oferta tbody").html("");
    $.ajax({
        url: "Oferta/OfertaPrograma/ListarOfertaPorPeriodos",
        type: "POST",
        data: {
            'filtroperiodo': filtroperiodo,
        },
        dataType: "JSON",
        success: function(json) {
            if (json.success == true) {

                $("#tbl_oferta tbody").html('<tr><td colspan="8" class="center">Cargado...</td></tr>');
                lista = '', borrar = '', restore = '', clonar = '', off = 'off', on = 'on';
                var i = 1;

                if (json.lista.length != 0) {
                    $.each(json.lista, function(key, data) {

                        if (data.estado_oferta == 'on') {
                            estado = 'Habilitado';
                        } else if (data['estado_oferta'] == 'off') {
                            estado = 'Deshabilitado';
                        } else {
                            estado = 'Error';
                        }

                        borrar = '<button class="btn btn-sm btn-danger fa fa-trash-o"  data-toggle="modal"  onClick = "ModalEstadoOferta(' + data.id_oferta + ',' + "'" + off + "'" + ')"></button>';

                        restore = '<button class="btn btn-sm btn-success fa fa-check"  data-toggle="modal"  onClick = "ModalEstadoOferta(' + data.id_oferta + ',' + "'" + on + "'"
                        ')"></button>';

                        clonar = '<button class="btn btn-sm btn-primary fa fa-legal"  data-toggle="modal"  onClick = "ModalClonarOferta(' + data.id_oferta + ',' + data.curso_ofertafk + ',' + data.sede_ofertafk + ',' + data.programa_ofertafk + ',' + data.horario_ofertafk + ',' + data.periodo_ofertafk + ',' +
                            "'" + data.codigo_curso + "'" + ',' + "'" + data.nombre_sede + "'" + ',' + "'" + data.nombre_programa + "'" + ',' + "'" + data.nombre_horario + "'" + ')"></button>';

                        if (data.estado_oferta == 'on') {
                            opcion = borrar;
                        } else {
                            opcion = restore;
                        }
                        lista += '<tr>';
                        lista += '<td>' + i + '</td>';
                        lista += '<td>' + data.desde + '</td>';
                        lista += '<td>' + data.hasta + '</td>';
                        lista += '<td>' + data.codigo_curso + ' ' + '<span class="label label-danger">' + ' ' + data.periodo + '</span></td>';
                        lista += '<td>' + data.nombre_programa + '</td>';
                        lista += '<td>' + data.nombre_sede + '/' + data.nombre_horario + '/' + data.dia_horario + '</td>';
                        lista += '<td>' + estado + '</td>';
                        lista += '<td>' + opcion + '</td>';
                        lista += '<td>' + clonar + '</td>';
                        lista += '</tr>';
                        i++;

                    });
                    $("#CantidadOfertas").html(i - 1);

                } else {
                    lista = '<tr><td colspan="8" class="center">Sin resultados</td></tr>';
                }
                $("#tbl_oferta tbody").html(lista);
            } else {
                $("#tbl_oferta tbody").html('<tr><td colspan="8" style="text-align:center">¡No se encontraron cursos por ofertar!</td></tr>');
            }
        },
    });
}

$(document).on('click', '.borrar', function(event) {
    event.preventDefault();
    $(this).closest('tr').remove();
    $(".desactivarC").fadeIn(500);
    $(".desactivarC").fadeOut(500);

});

function ListarOfertaPorPeriodosClonacionMasivo() {
    var filtroperiodoclonacion = $("#filtroperiodoclonacion").val();
    $("#tbl_oferta_clonacion tbody").html("");
    $.ajax({
        url: "Oferta/OfertaPrograma/ListarOfertaPorPeriodosClonacionMasivo",
        type: "POST",
        data: {
            'filtroperiodoclonacion': filtroperiodoclonacion,
        },
        dataType: "JSON",
        success: function(json) {
            if (json.success == true) {

                $("#tbl_oferta_clonacion tbody").html('<tr><td colspan="8" class="center">Cargado...</td></tr>');
                lista = '';
                sede = '';
                programa = '';
                horario = '';
                check = '';
                var i = 1;

                if (json.lista.length != 0) {
                    $.each(json.lista, function(key, data) {

                        borrar = '<button class="borrar btn btn-sm btn-danger fa fa-trash-o"></button>';
                        lista += '<tr>';
                        lista += '<td>' + i + '</td>';
                        lista += '<td>' + data.desde + '</td>';
                        lista += '<td>' + data.hasta + '</td>';
                        lista += '<td>' + data.codigo_curso + ' ' + '<span class="label label-danger">' + ' ' + data.periodo + '</span></td>';
                        lista += '<td>' + data.nombre_programa + '</td>';
                        lista += '<td>' + data.nombre_sede + '/' + data.nombre_horario + '/' + data.dia_horario + '</td>';
                        lista += '<td>' + borrar + '</td>';
                        lista += '<td  style="display:none">' + data.curso_ofertafk + '</td>';
                        lista += '<td  style="display:none">' + data.sede_ofertafk + '</td>';
                        lista += '<td  style="display:none">' + data.programa_ofertafk + '</td>';
                        lista += '<td  style="display:none">' + data.horario_ofertafk + '</td>';
                        lista += '</tr>';
                        i++;

                    });

                    //    $("#CantidadOfertarClonar").html(i - 1);

                } else {
                    lista = '<tr><td colspan="8" class="center">Sin resultados</td></tr>';
                }
                $("#tbl_oferta_clonacion tbody").html(lista);
            } else {
                $("#tbl_oferta_clonacion tbody").html('<tr><td colspan="8" style="text-align:center">¡No se encontraron cursos por ofertar!</td></tr>');
            }
        },
    });
}

//funcion para listar las ofertas por cursos
function ListarOfertaPorCursos() {
    var Ccurso = $("#Ccurso").val();
    $("#tbl_oferta_por_curso tbody").html("");
    $.ajax({
        url: "Oferta/OfertaPrograma/ListarOfertaPorCursos",
        type: "POST",
        data: {
            'Ccurso': Ccurso,
        },
        dataType: "JSON",
        success: function(json) {
            if (json.success == true) {

                $("#tbl_oferta_por_curso tbody").html('<tr><td colspan="5" class="center">Cargado...</td></tr>');
                lista = '';
                var i = 1;
                estado = '';

                if (json.lista.length != 0) {
                    $.each(json.lista, function(key, data) {

                        if (data.estado_oferta == 'on') { estado = 'Habilitado'; } else { estado = 'Deshabilitado'; }

                        lista += '<tr>';
                        lista += '<td>' + i + '</td>';
                        lista += '<td>' + data.periodo + '</td>';
                        lista += '<td>' + data.codigo_curso + '</span></td>';
                        lista += '<td>' + data.nombre_programa + '</td>';
                        lista += '<td>' + estado + '</td>';
                        lista += '</tr>';
                        i++;

                    });

                } else {
                    lista = '<tr><td colspan="5" class="center">Sin resultados</td></tr>';
                }
                $("#tbl_oferta_por_curso tbody").html(lista);
            } else {
                $("#tbl_oferta_por_curso tbody").html('<tr><td colspan="5" style="text-align:center">¡No se encontraron cursos por ofertar!</td></tr>');
            }
        },
    });
}

//funcion cargar cursos por ofertar
function CargarCursosPorOfertar() {
    $("#tbl_curso_por_ofertar tbody").html("");
    $.ajax({
        url: "Oferta/OfertaPrograma/CargarCursosPorOfertar",
        dataType: "JSON",
        success: function(json) {
            if (json.success == true) {

                $("#tbl_curso_por_ofertar tbody").html('<tr><td colspan="8" class="center">Cargado...</td></tr>');
                lista = '';
                var i = 1;

                if (json.lista.length != 0) {
                    $.each(json.lista, function(key, data) {
                        lista += '<tr>';
                        lista += '<td>' + i + '</td>';
                        lista += '<td>' + data.codigo_curso + '</td>';
                        lista += '<td>' + data.periodo + '</td>';
                        lista += '<td>' + data.nombre_programa + '<span class="label label-default">' + ' ' + data.codigo_programa + '</span></td>';
                        lista += '<td>' + data.nombre_sede + '/' + data.nombre_horario + '/' + data.dia_horario + '</td>';
                        lista += '<td>' + data.link_whatsaap_curso + '</td>';
                        lista += '</tr>';
                        //  pensum.push(data.id_modulo);
                        i++;

                    });

                } else {
                    lista = '<tr><td colspan="8" class="center">Sin resultados</td></tr>';
                }
                $("#tbl_curso_por_ofertar tbody").html(lista);
            } else {
                $("#tbl_curso_por_ofertar tbody").html('<tr><td colspan="8" style="text-align:center">¡No se encontraron cursos por ofertar!</td></tr>');
            }
        },
    });
}

//fin cargar programa por sedes
function GuardarOferta() {
    var desde = $("#desde").val();
    var hasta = $("#hasta").val();
    var periodo = $("#periodo").val();
    var sede = $("#sede").val();
    var programa = $("#programa").val();
    var horario = $("#horario").val();
    var curso = $("#curso").val();

    if ($.trim(desde) == '') {
        toastr.error("¡Seleccione fecha de inicio!");
        $('#desde').focus();
    } else if ($.trim(hasta) == '') {
        toastr.error("¡Seleccione fecha final!");
        $('#hasta').focus();
    } else if ($.trim(periodo) == '') {
        toastr.error("¡Seleccione periodo!");
        $('#periodo').focus();
    } else if ($.trim(sede) == '') {
        toastr.error("¡Seleccione sede!");
        $('#sede').focus();
    } else if ($.trim(programa) == '') {
        toastr.error("¡Seleccione programa!");
        $('#programa').focus();
    } else if ($.trim(horario) == '') {
        toastr.error("¡Seleccione horario!");
        $('#horario').focus();
    } else if ($.trim(curso) == '') {
        toastr.error("¡Seleccione curso!");
        $('#curso').focus();
    } else {
        $(".desactivarC").fadeIn(500);
        $.ajax({
            url: "Oferta/OfertaPrograma/GuardarOferta",
            type: "POST",
            data: {
                'desde': desde,
                'hasta': hasta,
                'periodo': periodo,
                'sede': sede,
                'programa': programa,
                'horario': horario,
                'curso': curso
            },
            dataType: "JSON",
            success: function(oferta) {
                $(".desactivarC").fadeOut(500);
                if (oferta.success == true) {
                    toastr.success("Programación registrada exitosamente.");
                    ListarOferta();

                } else {
                    mensaje("¡Advertencia!", oferta.mensaje, "error");

                }
            }

        });
    }
}

//funcion para guardar la clonacion de la oferta de programa
function ClonarOferta() {
    var Cdesde = $("#Cdesde").val();
    var Chasta = $("#Chasta").val();
    var Cperiodo = $("#Cperiodo").val();
    var Csede = $("#Csede").val();
    var Cprograma = $("#Cprograma").val();
    var Chorario = $("#Chorario").val();
    var Ccurso = $("#Ccurso").val();

    if ($.trim(Cdesde) == '') {
        toastr.error("¡Seleccione fecha de inicio!");
        $('#Cdesde').focus();
    } else if ($.trim(Chasta) == '') {
        toastr.error("¡Seleccione fecha final!");
        $('#Chasta').focus();
    } else if ($.trim(Cperiodo) == '') {
        toastr.error("¡Seleccione periodo!");
        $('#Cperiodo').focus();

    } else {
        $(".desactivarC").fadeIn(500);
        $.ajax({
            url: "Oferta/OfertaPrograma/ClonarOferta",
            type: "POST",
            data: {
                'Cdesde': Cdesde,
                'Chasta': Chasta,
                'Cperiodo': Cperiodo,
                'Csede': Csede,
                'Cprograma': Cprograma,
                'Chorario': Chorario,
                'Ccurso': Ccurso
            },
            dataType: "JSON",
            success: function(oferta) {
                $(".desactivarC").fadeOut(500);
                if (oferta.success == true) {
                    toastr.success("Clonación registrada.");
                    ListarOferta();

                    //limpinado campos del formulario

                } else {
                    mensaje("¡Advertencia!", oferta.mensaje, "error");
                }
                $("#Cdesde").val("");
                $("#Chasta").val("");
                $("#Cperiodo").val("");
                $("#ModalClonarOferta").modal("hide");
            }

        });
    }
}

///modal carga modal para cambiar estado de la oferta programda
function ModalEstadoOferta(codigo, est) {
    var Mensaje;

    if (est == 'off') {
        Mensaje = "¿Está seguro de Deshabilitar la oferta seleccionada?";
    } else {
        Mensaje = "¿Está seguro de Habilitar la oferta seleccionada?";
    }

    $('.mensajeconfirm').html(Mensaje);
    $("#confirmar-ok").attr("onclick", "corfirmar(" + codigo + ",'" + est + "')");
    $("#modalconfirmar-estado-oferta").modal("show");

}
//fin funcion

///modal carga modal para cambiar estado de la oferta programda
function ModalClonarOferta(id_oferta, id_curso, id_sede, id_programa, id_horario, id_periodo, curso, sede, programa, horario) {
    $("#Coferta").val(id_oferta);
    $("#Ccurso").val(id_curso);
    $("#Csede").val(id_sede);
    $("#Cprograma").val(id_programa);
    $("#Chorario").val(id_horario);
    $("#Cidperiodo").val(id_periodo);
    $("#CodigoCurso").val(curso);
    $("#Nsede").val(sede);
    $("#Nprograma").val(programa);
    $("#Nhorario").val(horario);
    $("#Cdesde").val("");
    $("#Chasta").val("");
    $("#Cperiodo").val("");
    ListarOfertaPorCursos(id_curso);
    $("#ModalClonarOferta").modal("show");

}
//fin funcion

//funcion para confirmar estado
function corfirmar(codigo, est) {
    $('.desactivarC').fadeIn(500);
    $.ajax({
            url: "Oferta/OfertaPrograma/EditarEstadoOferta",
            type: "POST",
            data: {
                codUsuario: codigo,
                estado: est
            }
        })
        //fin funcion para confirmar estado

    .done(function(json) {
            ListarOferta();
            ListarOfertaDes();
            $('.desactivarC').fadeOut(500);
            if (json.success == true) {
                toastr.success("Acción realizada exitosamente", "Información");
                $("#modalconfirmar-estado-oferta").modal("hide")
                ListarOferta();
                ListarOfertaDes();
                $('.desactivarC').fadeOut(500);

            } else {
                //toastr.success("Acción realizada exitosamente", "Señor de Usuarios");
                toastr.error("Request failed: " + json.mensaje);
            }
        })
        .fail(function(jqXHR, textStatus) {
            $('.desactivarC').fadeOut(500);
            toastr.error("Request failed: " + jqXHR.responseText);
        });
    $("#modalconfirmar-estado-oferta").modal("hide");

}

//funcion para clonar la oferta educativa de maera masiva
function ClonarOfertaMasiva() {
    var periodo = $("#periodoclonacion").val();
    var fitro = $("#filtroperiodoclonacion").val();
    var desde = $("#fechadesdeclonacion").val();
    var hasta = $("#fechahastaclonacion").val();
    var filas = [];

    if ($.trim(fitro) == '') {
        toastr.error("Seleccione périodo de filtro.");
        $("#filtroperiodoclonacion").focus();

    } else if ($.trim(desde) == '') {
        toastr.error("Seleccione fecha de incio.");
        $("#fechadesdeclonacion").focus();

    } else if ($.trim(hasta) == '') {
        toastr.error("Seleccione fecha final.");
        $("#fechahastaclonacion").focus();

    } else if ($.trim(periodo) == '') {
        toastr.error("Seleccione périodo a clonar.");
        $("#periodo").focus();

    } else {
        $(".desactivarC").fadeIn(500);

        $('#tbl_oferta_clonacion tbody tr').each(function() {

            var curso = $(this).find('td').eq(7).text();
            var sede = $(this).find('td').eq(8).text();
            var programa = $(this).find('td').eq(9).text();
            var horario = $(this).find('td').eq(10).text();

            var fila = { periodo, desde, hasta, curso, sede, programa, horario };
            filas.push(fila);
        });
        console.log(filas);

        $.ajax({
            type: "POST",
            url: "Oferta/OfertaPrograma/ClonarOfertaMasiva",
            data: { valores: JSON.stringify(filas) },
            success: function(data) {
                console.log(data);
                $(".desactivarC").fadeOut(500);
                mensaje("¡Información!", "Oferta clonada satisfactoriamente..!", "success");
                ListarOferta();

            }
        });

    }
}