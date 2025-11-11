$(document).ready(function() {
    combobox('Selectperiodocambio', 'Luna/Amdestudiante/CargarPeriodoCambioCurso', 'Seleccione périodo');
    combobox('Selectperiodomatricula', 'Luna/Amdestudiante/CargarPeriodoCambioCurso', 'Seleccione périodo');

    $('#Selectperiodocambio').val('');
    $('[data-toggle="tooltip"]').tooltip();
    $('[data-mask]').inputmask();

    //funcion para cargar los programas desde el combo horarios   
    $("#Selectperiodocambio").change(function() {
        $("#tabla_cursos").hide();
    });

});

//funcion para los cursos validados por sede, programa y periodo
function CargaCursosValidados() {
    var txtsedecambio = $("#txtsedecambio").val();
    var txtprogramacambio = $("#txtprogramacambio").val();
    var Selectperiodocambio = $("#Selectperiodocambio").val();
    var txtcursocambio = $("#txtcursocambio").val();
    var txtcurso = $("#txtcursocambio").val();
    var txtidinscripcion = $("#txtidinscripcion").val();

    $.ajax({
        url: "Luna/Amdestudiante/CargaCursosValidados",
        type: "POST",
        data: {
            'txtsedecambio': txtsedecambio,
            'txtprogramacambio': txtprogramacambio,
            'Selectperiodocambio': Selectperiodocambio,
            'txtcursocambio': txtcursocambio,

        },
        dataType: "JSON",
        success: function(json) {
            if (json.success === true) {

                $("#tblcursos_mismo_horario tbody").html('<tr><td colspan="6" class="center">Cargado...</td></tr>');
                listacurso = '';
                var j = 1;

                if (json.listacurso.length !== 0) {
                    $.each(json.listacurso, function(key, data) {

                        listacurso += '<tr>';
                        listacurso += '<td>' + j + '</td>';
                        listacurso += '<td>' + data.codigo_curso + '</td>';
                        listacurso += '<td>' + data.periodo + '</td>';
                        listacurso += '<td>' + data.nombre_modulo + '</td>';
                        listacurso += '<td>' + data.nombre_sede + '/' + data.nombre_horario + '/' + data.dia_horario + '</td>';
                        listacurso += '<td><button data-toggle="tooltip" title="Validar Curso" class="btn btn-success btn-sm" data-toggle="modal"  data-target="ModalCamabiarHorario"  onclick="ModalValidarModulo(' + txtidinscripcion + ',' + data.id_curso_cargafk + ',' + data.id_modulo_cargafk + ')"><i class="fa fa-check-square-o" aria-hidden="true"></i></td>';

                        listacurso += '</tr>';
                        j++;

                    });

                } else {
                    listacurso = '<tr><td colspan="6" class="center">Sin resultados</td></tr>';
                    $("#tblcursos_mismo_horario tbody").html('');

                }
                $("#tblcursos_mismo_horario tbody").html(listacurso);

            } else {
                $("#tblcursos_mismo_horario tbody").html('<tr><td colspan="6" style="text-align:center">¡No se encontró cursos disponibles!</td></tr>');
            }
        },
    });
}

////funcion para los cursos validados por sede, programa y periodo
function CargaCursosValidadosMismoHorario() {
    var txtsedecambio = $("#txtsedecambio").val();
    var txtprogramacambio = $("#txtprogramacambio").val();
    var Selectperiodocambio = $("#Selectperiodocambio").val();
    var txthorariocambio = $("#txthorariocambio").val();
    var txtcursocambio = $("#txtcursocambio").val();
    var txtidinscripcion = $("#txtidinscripcion").val();
    $("#tblcursos_otros_horario tbody").html('');

    $.ajax({
        url: "Luna/Amdestudiante/CargaCursosValidadosMismoHorario",
        type: "POST",
        data: {
            'txtsedecambio': txtsedecambio,
            'txtprogramacambio': txtprogramacambio,
            'Selectperiodocambio': Selectperiodocambio,
            'txthorariocambio': txthorariocambio,
            'txtcursocambio': txtcursocambio,

        },
        dataType: "JSON",
        success: function(json) {
            if (json.success === true) {

                $("#tblcursos_otros_horario tbody").html('<tr><td colspan="6" class="center">Cargado...</td></tr>');
                listacurso = '';
                var j = 1;

                if (json.listacurso.length !== 0) {
                    $.each(json.listacurso, function(key, data) {

                        listacurso += '<tr>';
                        listacurso += '<td>' + j + '</td>';
                        listacurso += '<td>' + data.codigo_curso + '</td>';
                        listacurso += '<td>' + data.periodo + '</td>';
                        listacurso += '<td>' + data.nombre_modulo + '</td>';
                        listacurso += '<td>' + data.nombre_sede + '/' + data.nombre_horario + '/' + data.dia_horario + '</td>';
                        listacurso += '<td><button data-toggle="tooltip" title="Validar Curso" class="btn btn-success btn-sm" data-toggle="modal"  data-target="ModalCamabiarHorario"  onclick="ModalValidarModulo(' + txtidinscripcion + ',' + data.id_curso_cargafk + ',' + data.id_modulo_cargafk + ')"><i class="fa fa-check-square-o" aria-hidden="true"></i></td>';
                        listacurso += '</tr>';
                        j++;

                    });

                } else {
                    listacurso = '<tr><td colspan="6" class="center">Sin resultados</td></tr>';
                    $("#tblcursos_otros_horario tbody").html('');

                }
                $("#tblcursos_otros_horario tbody").html(listacurso);

            } else {
                $("#tblcursos_otros_horario tbody").html('<tr><td colspan="6" style="text-align:center">¡No se encontró cursos disponibles!</td></tr>');
            }

        },
    });
}

////funcion para la carga de los modulos vistos 
function CargarModulosVistos() {
    var txtidinscripcion = $("#txtidinscripcion").val();

    $("#tbl_modulos_vistos tbody").html('');

    $.ajax({
        url: "Luna/Amdestudiante/CargarModulosVistos",
        type: "POST",
        data: {
            'txtidinscripcion': txtidinscripcion
        },
        dataType: "JSON",
        success: function(json) {
            if (json.success === true) {

                $("#tbl_modulos_vistos tbody").html('<tr><td colspan="3" class="center">Cargado...</td></tr>');
                listacurso = '';
                var j = 1;

                if (json.listacurso.length !== 0) {
                    $.each(json.listacurso, function(key, data) {

                        listacurso += '<tr>';
                        listacurso += '<td>' + j + '</td>';
                        listacurso += '<td>' + data.periodo + '</td>';
                        listacurso += '<td>' + data.nombre_modulo + '</td>';
                        listacurso += '</tr>';
                        j++;

                    });

                } else {
                    listacurso = '<tr><td colspan="3" class="center">Sin resultados</td></tr>';
                    $("#tbl_modulos_vistos tbody").html('');

                }
                $("#tbl_modulos_vistos tbody").html(listacurso);

            } else {
                $("#tbl_modulos_vistos tbody").html('<tr><td colspan="6" style="text-align:center">¡No se encontró módulos vistos!</td></tr>');
            }

        },
    });
}

//funcion para la carga del plan de estudio
function CargarPlanEstudio() {
    var txtprogramacambio = $("#txtprogramacambio").val();

    $("#tbl_plan_estudio tbody").html('');

    $.ajax({
        url: "Luna/Amdestudiante/CargarPlanEstudio",
        type: "POST",
        data: {
            'txtprogramacambio': txtprogramacambio
        },
        dataType: "JSON",
        success: function(json) {
            if (json.success === true) {

                $("#tbl_plan_estudio tbody").html('<tr><td colspan="3" class="center">Cargado...</td></tr>');
                listacurso = '';
                var j = 1;
                var suma = 0;

                if (json.listacurso.length !== 0) {
                    $.each(json.listacurso, function(key, data) {

                        listacurso += '<tr>';
                        listacurso += '<td>' + j + '</td>';
                        listacurso += '<td>' + data.nombre_modulo + '</td>';
                        listacurso += '<td>' + data.intensidad_horas + '</td>';
                        listacurso += '</tr>';
                        j++;
                        suma += parseInt(data.intensidad_horas);

                    });
                    $("#totalhplan").html(suma);
                } else {
                    listacurso = '<tr><td colspan="3" class="center">Sin resultados</td></tr>';
                    $("#tbl_plan_estudio tbody").html('');

                }
                $("#tbl_plan_estudio tbody").html(listacurso);

            } else {
                $("#tbl_plan_estudio tbody").html('<tr><td colspan="6" style="text-align:center">¡No se encontró módulos!</td></tr>');
            }

        },
    });
}

//funcion para la carga de modulos por ver
function CargarModulosPorVer() {
    var txtprogramacambio = $("#txtprogramacambio").val();
    var txtidinscripcion = $("#txtidinscripcion").val();

    $("#tbl_modulos_por_ver tbody").html('');

    $.ajax({
        url: "Luna/Amdestudiante/CargarModulosPorVer",
        type: "POST",
        data: {
            'txtprogramacambio': txtprogramacambio,
            'txtidinscripcion': txtidinscripcion
        },
        dataType: "JSON",
        success: function(json) {
            if (json.success === true) {

                $("#tbl_modulos_por_ver tbody").html('<tr><td colspan="3" class="center">Cargado...</td></tr>');
                listacurso = '';
                var j = 1;
                var suma = 0;

                if (json.listacurso.length !== 0) {
                    $.each(json.listacurso, function(key, data) {

                        listacurso += '<tr style="color:red">';
                        listacurso += '<td>' + j + '</td>';
                        listacurso += '<td>' + data.nombre_modulo + '</td>';
                        listacurso += '<td>' + data.intensidad_horas + '</td>';
                        listacurso += '</tr>';
                        j++;
                        suma += parseInt(data.intensidad_horas);

                    });
                    $("#totalhver").html(suma);
                } else {
                    listacurso = '<tr><td colspan="3" class="center">Sin resultados</td></tr>';
                    $("#tbl_modulos_por_ver tbody").html('');

                }
                $("#tbl_modulos_por_ver tbody").html(listacurso);

            } else {
                $("#tbl_modulos_por_ver tbody").html('<tr><td colspan="6" style="text-align:center">¡No se encontró módulos!</td></tr>');
            }

        },
    });
}

function Vercursos() {
    if ($.trim(Selectperiodocambio) == '') {
        toastr.error("Seleccione périodo.");
        $("#Selectperiodocambio").focus();

    } else {
        $(".desactivarC").fadeIn(500);
        $("#tabla_cursos").show();
        CargaCursosValidadosMismoHorario();
        CargaCursosValidados();
        $(".desactivarC").fadeOut(500);
    }

}

//funcion para la busqueda de estudaintes matriculados
function BusquedaMatricula() {
    var consulta;
    $("#buscarMatricula").focus();
    $("buscar").val('');
    consulta = $("#buscarMatricula").val();
    if (consulta.length == 0) {
        $("#resultado").empty();
        $("#resultado").hide();
        $("#tabla_cursos").hide();

    } else {
        $.ajax({
            type: "POST",
            url: 'developer/Models/BusquedaMatriculas.php',
            data: "b=" + consulta,
            dataType: "html",

            error: function() { alert("error petición ajax"); },
            success: function(data) {
                $("#cambiarcurso").hide();
                $("#resultado").show();
                $("#resultado").empty();
                $("#resultado").append(data).fadeIn(5000);

            }

        });
    }
}
//funcion cargar cambios de curso
function CargarCambiarCurso(id_inscripcion, sede, horario, curso, programa, periodo, identidad, nombre, apellido, nombre_programa, nom_sede, nom_horario, dia_horario, nomcurso, convenio, nomperiodo) {
    $(".desactivarC").fadeIn(500);
    $("#Hmodulo_visto").html(nombre + ' ' + apellido);
    $("#Hmodulo_por_ver").html(nombre + ' ' + apellido);
    $("#Hmodulo_plan").html(nombre + ' ' + apellido);
    $("#Hmodulo_vistom").html(nombre + ' ' + apellido);
    $("#Hmodulo_por_verm").html(nombre + ' ' + apellido);
    $("#Hmodulo_planm").html(nombre + ' ' + apellido);
    $("#txtidinscripcion").val(id_inscripcion);
    $("#txtsedecambio").val(sede);
    $("#txthorariocambio").val(horario);
    $("#txtcursocambio").val(curso);
    $("#txtprogramacambio").val(programa);
    $("#txtperiodocambio").val(periodo);
    $("#txtidentidad").html(identidad);
    $("#txtnombre").html(nombre + ' ' + apellido);
    $("#txtprograma").html(nombre_programa);
    $("#txthorario").html(nom_sede + '/' + nom_horario + '/ ' + dia_horario);
    $("#txtcurso").html(nomcurso);
    $("#txtconvenio").html(convenio);
    $("#txtperiodo").html(nomperiodo);
    CargarModulosVistos();
    CargarPlanEstudio();
    CargarModulosPorVer();
    $("#tblcursos_otros_horario tbody").html('');
    $("#tbl_modulos_vistos tbody").html('');
    //campos para el formulario de matricula de módulo adicional
    $("#idinscripcion").val(id_inscripcion);
    $("#idprograma").val(programa);
    $("#idcurso").val(curso);
    $("#idcurso").val(horario);
    $("#msede").val(sede);
    $("#midentidad").html(identidad);
    $("#mnombre").html(nombre + ' ' + apellido);
    $("#mprograma").html(nombre_programa);
    $("#mhorario").html(nom_sede + '/' + nom_horario + '/ ' + dia_horario);
    $("#mcurso").html(nomcurso);
    $("#mconvenio").html(convenio);
    $("#mperiodo").html(nomperiodo);
    $("#resultado").hide();
    $('#Selectperiodomatricula').val('');
    CargarPlanEstudioMatricula();
    CargarModulosVistosMatricula();
    CargarModulosPorVerMatricula();

    $(".desactivarC").fadeOut(500);

    $('#cambiarcurso').show();
}

//funcion para regresar al buscador

function Regresar() {
    $(".desactivarC").fadeIn(500);
    $('#cambiarcurso').hide();
    $("#tabla_cursos").hide();

    $("#tblcursos_otros_horario tbody").html('');
    $("#tbl_modulos_vistos tbody").html('');

    $('#resultado').show();
    $(".desactivarC").fadeOut(500);

}

//funcion modal cambiar de horario
function ModalValidarModulo(estudiante, curso, modulo) {
    $("#txtcodigocurso").val(curso);
    $("#txtestudiante").val(estudiante);
    $("#txtmodulo").val(modulo);
    ValidarCurso();

}

//funcion para la cambiar  del curso, si el modulo ya se encuentra visto por el estudainte

function CambiarCurso() {
    var txtestudiante = $("#txtestudiante").val();
    var txtcodigocurso = $("#txtcodigocurso").val();

    $(".desactivarC").fadeIn(500);
    $.ajax({
        url: "Luna/Amdestudiante/CambiarCurso",
        type: "POST",
        data: {
            'txtestudiante': txtestudiante,
            'txtcodigocurso': txtcodigocurso,
        },
        dataType: "JSON",
        success: function(json) {

            if (json.success == true) {

                $("#ModalCambiarHorario").modal("hide");
                BusquedaMatricula();
                CargaCursosValidadosMismoHorario();
                CargaCursosValidados();
                $(".desactivarC").fadeOut(500);
                mensaje("¡Informacion!", json.mensaje, "success");
            } else {
                mensaje("¡Advertencia!", json.mensaje, "error");

            }
        }
    });

}
//funcion para la validacion  del curso, si el modulo ya se encuentra visto por el estudainte
function ValidarCurso() {
    var txtestudiante = $("#txtestudiante").val();
    var txtcodigocurso = $("#txtcodigocurso").val();
    var txtmodulo = $("#txtmodulo").val();

    $(".desactivarC").fadeIn(500);
    $("#ModalCambiarHorario").modal("hide");
    $.ajax({
        url: "Luna/Amdestudiante/ValidarCurso",
        type: "POST",
        data: {
            'txtestudiante': txtestudiante,
            'txtcodigocurso': txtcodigocurso,
            'txtmodulo': txtmodulo
        },
        dataType: "JSON",
        success: function(json) {
            if (json.success === true) {

                mensaje('¡Advertencia!', json.mensaje, 'error', );
                $(".desactivarC").fadeOut(500);

            } else {
                $("#ModalCambiarHorario").modal("show");
                $(".desactivarC").fadeOut(500);
            }

        },
    });

}
//funcion para la carga de plan de estudio en los estudiantes para la matricula de modulo adiciona

function CargarPlanEstudioMatricula() {
    var idprograma = $("#idprograma").val();

    $("#tbl_plan_estudio_matricula tbody").html('');

    $.ajax({
        url: "Luna/Amdestudiante/CargarPlanEstudioMatricula",
        type: "POST",
        data: {
            'idprograma': idprograma
        },
        dataType: "JSON",
        success: function(json) {
            if (json.success === true) {

                $("#tbl_plan_estudio_matricula tbody").html('<tr><td colspan="3" class="center">Cargado...</td></tr>');
                listacurso = '';
                var j = 1;
                var suma = 0;

                if (json.listacurso.length !== 0) {
                    $.each(json.listacurso, function(key, data) {

                        listacurso += '<tr>';
                        listacurso += '<td>' + j + '</td>';
                        listacurso += '<td>' + data.nombre_modulo + '</td>';
                        listacurso += '<td>' + data.intensidad_horas + '</td>';
                        listacurso += '</tr>';
                        j++;
                        suma += parseInt(data.intensidad_horas);

                    });
                    $("#totalhplanm").html(suma);
                } else {
                    listacurso = '<tr><td colspan="3" class="center">Sin resultados</td></tr>';
                    $("#tbl_plan_estudio_matricula tbody").html('');

                }
                $("#tbl_plan_estudio_matricula tbody").html(listacurso);

            } else {
                $("#tbl_plan_estudio_matricula tbody").html('<tr><td colspan="6" style="text-align:center">¡No se encontró módulos!</td></tr>');
            }

        },
    });
}

//funcion para la carga de los modulos vistos para la matrocula de moduslos adicionales
function CargarModulosVistosMatricula() {
    var idinscripcion = $("#idinscripcion").val();

    $("#tbl_modulos_vistos_matricula tbody").html('');

    $.ajax({
        url: "Luna/Amdestudiante/CargarModulosVistosMatricula",
        type: "POST",
        data: {
            'idinscripcion': idinscripcion
        },
        dataType: "JSON",
        success: function(json) {
            if (json.success === true) {

                $("#tbl_modulos_vistos_matricula tbody").html('<tr><td colspan="3" class="center">Cargado...</td></tr>');
                listacurso = '';
                var j = 1;

                if (json.listacurso.length !== 0) {
                    $.each(json.listacurso, function(key, data) {

                        listacurso += '<tr>';
                        listacurso += '<td>' + j + '</td>';
                        listacurso += '<td>' + data.periodo + '</td>';
                        listacurso += '<td>' + data.nombre_modulo + '</td>';
                        listacurso += '</tr>';
                        j++;

                    });

                } else {
                    listacurso = '<tr><td colspan="3" class="center">Sin resultados</td></tr>';
                    $("#tbl_modulos_vistos_matricula tbody").html('');

                }
                $("#tbl_modulos_vistos_matricula tbody").html(listacurso);

            } else {
                $("#tbl_modulos_vistos_matricula tbody").html('<tr><td colspan="3" style="text-align:center">¡No se encontró módulos vistos!</td></tr>');
            }

        },
    });
}

//funcion para la carga de los modulo por ver en la matricula de modulos adicionales
function CargarModulosPorVerMatricula() {
    var idprograma = $("#idprograma").val();
    var idinscripcion = $("#idinscripcion").val();

    $("#tbl_modulos_por_ver_matricula tbody").html('');

    $.ajax({
        url: "Luna/Amdestudiante/CargarModulosPorVerMatricula",
        type: "POST",
        data: {
            'idprograma': idprograma,
            'idinscripcion': idinscripcion
        },
        dataType: "JSON",
        success: function(json) {
            if (json.success === true) {

                $("#tbl_modulos_por_ver_matricula tbody").html('<tr><td colspan="3" class="center">Cargado...</td></tr>');
                listacurso = '';
                var j = 1;
                var suma = 0;

                if (json.listacurso.length !== 0) {
                    $.each(json.listacurso, function(key, data) {

                        listacurso += '<tr style="color:red">';
                        listacurso += '<td>' + j + '</td>';
                        listacurso += '<td>' + data.nombre_modulo + '</td>';
                        listacurso += '<td>' + data.intensidad_horas + '</td>';
                        listacurso += '</tr>';
                        j++;
                        suma += parseInt(data.intensidad_horas);

                    });
                    $("#totalhverm").html(suma);
                } else {
                    listacurso = '<tr><td colspan="3" class="center">Sin resultados</td></tr>';
                    $("#tbl_modulos_por_ver_matricula tbody").html('');

                }
                $("#tbl_modulos_por_ver_matricula tbody").html(listacurso);

            } else {
                $("#tbl_modulos_por_ver_matricula tbody").html('<tr><td colspan="6" style="text-align:center">¡No se encontró módulos!</td></tr>');
            }

        },
    });
}