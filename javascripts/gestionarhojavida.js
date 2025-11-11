$(document).ready(function() {

    combobox('Hherramienta', 'Aquiles/Hojavida/CargarHerramienta', 'Seleccione');

    var SesionEstudiante = $("#SesionEstudiante").val();
    var SesionIdentidad = $("#SesionIdentidad").val();


    $("#Eprograma").change(function() {

        var SesionEstudiante = $("#SesionEstudiante").val();
        if ($("#Eprograma").val() != '') {
            $.ajax({
                url: "Aquiles/Hojavida/InfoHojavida",
                type: "POST",
                data: {
                    'SesionEstudiante': SesionEstudiante,
                },
                dataType: "JSON",

                success: function(json) {
                    if (json.success == true) {

                        $("#Hidentidad").val(json.identidad);
                        $("#Hapellido").val(json.apellido);
                        $("#Hnombre").val(json.nombres);
                        $("#Hemail").val(json.email);
                        $("#Hcelular").val(json.celular);
                        $("#Hfecha").val(json.fecha_nacimiento);
                        $("#Hdireccion").val(json.direccion);
                        $("#Hbarrio").val(json.barrio);
                        $("#Hciudad").val(json.ciudad);
                        $("#Hcelular").val(json.celular);
                        $("#Htelefono").val(json.telefono);
                        $("#Hperfil").html(json.perfil);
                        $("#Hestadocivil").val(json.estado_civil);
                        $("#Hlugarnacimiento").val(json.lugar_nacimiento);
                        $("#Hcorreo").val(json.email);
                        $("#Harea").val(json.area);
                        CargarInfoAcademica();
                        CargarInfoIdioma();
                        CargarinfoHerramienta();
                        CargarInfoComplementaria();
                        CargarInfoLaboral();
                        CargarInfoReferencia();
                        CargarObservacion();

                    }
                }
            });
        }


    });


});

//funcion para la carga del modal agregar idioma
function ModalIdioma() {
    $("#ModalIdioma").modal("show");
}

//funcion para cargar modal conocimiento herramienta sisftware
function Modalherramienta() {
    $("#ModalHerramienta").modal("show");
}

//funcion para cargar modal conocimiento herramienta sisftware
function ModalCursos() {
    $("#ModalCursos").modal("show");
}

//funcion para cargar modal estudios
function ModalEstudios() {
    $("#ModalAcademica").modal("show");
}

//funcion para cargar modal experiencia laboral
function ModalLaboral() {
    $("#ModalLaboral").modal("show");
}


//funcion para cargar modal experiencia laboral

function ModalReferencia() {
    $("#ModalReferencia").modal("show");
}

//funcion para actualizar datos
function ActualizarDatos() {
    var SesionEstudiante = $("#SesionEstudiante").val();
    var Hnombre = $("#Hnombre").val();
    var Hapellido = $("#Hapellido").val();
    var Hlugarnacimiento = $("#Hlugarnacimiento").val();
    var Hfecha = $("#Hfecha").val();
    var Hidentidad = $("#Hidentidad").val();
    var Hciudad = $("#Hciudad").val();
    var Hdireccion = $("#Hdireccion").val();
    var Hbarrio = $("#Hbarrio").val();
    var Hestadocivil = $("#Hestadocivil").val();
    var Hcorreo = $("#Hcorreo").val();
    var Htelefono = $("#Htelefono").val();
    var Hcelular = $("#Hcelular").val();

    if ($.trim(Hnombre) == '') {
        toastr.error("Ingrese nombre");
        $("#Hnombre").focus();

    } else if ($.trim(Hapellido) == '') {
        toastr.error("Ingrese apellidos");
        $("#Hapellido").focus();

    } else if ($.trim(Hlugarnacimiento) == '') {
        toastr.error("Ingrese lugar de nacimiento");
        $("#Hlugarnacimiento").focus();

    } else if ($.trim(Hfecha) == '') {
        toastr.error("Seleccione fecha nacimiento");
        $("#Hfecha").focus();

    } else if ($.trim(Hidentidad) == '') {
        toastr.error("Ingrese identidad");
        $("#Hidentidad").focus();

    } else if ($.trim(Hciudad) == '') {
        toastr.error("Ingrese ciudad");
        $("#Hciudad").focus();

    } else if ($.trim(Hdireccion) == '') {
        toastr.error("Ingrese direcciòn");
        $("#Hdireccion").focus();

    } else if ($.trim(Hbarrio) == '') {
        toastr.error("Ingrese barrio");
        $("#Hbarrio").focus();

    } else if ($.trim(Hestadocivil) == '') {
        toastr.error("Seleccione estado civil");
        $("#Hestadocivil").focus();

    } else if ($.trim(Hcorreo) == '') {
        toastr.error("Ingrese correo electrònico");
        $("#Hcorreo").focus();

    } else if ($.trim(Htelefono) == '') {
        toastr.error("Ingrese telèfono");
        $("#Htelefono").focus();

    } else if ($.trim(Hcelular) == '') {
        toastr.error("Ingrese celular");
        $("#Hcelular").focus();

    } else {
        $(".desactivarC").fadeIn(500);
        $.ajax({
            url: "Aquiles/Hojavida/ActualizarDatos",
            type: "POST",
            data: {
                'SesionEstudiante': SesionEstudiante,
                'Hnombre': Hnombre,
                'Hapellido': Hapellido,
                'Hlugarnacimiento': Hlugarnacimiento,
                'Hfecha': Hfecha,
                'Hidentidad': Hidentidad,
                'Hciudad': Hciudad,
                'Hdireccion': Hdireccion,
                'Hbarrio': Hbarrio,
                'Hestadocivil': Hestadocivil,
                'Hcorreo': Hcorreo,
                'Htelefono': Htelefono,
                'Hcelular': Hcelular,

            },
            dataType: "JSON",
            success: function(json) {

                if (json.success == true) {
                    //     toastr.success("Información actualizada");
                    GuargarHojaVida();
                } else {
                    mensaje("¡Advertencia!", json.mensaje, "warning");
                }
                $(".desactivarC").fadeOut(500);
            }
        });
    }
}

//funcion para actualizar datos
function GuargarHojaVida() {
    var SesionEstudiante = $("#SesionEstudiante").val();

    $.ajax({
        url: "Aquiles/Hojavida/GuardarHojaVida",
        type: "POST",
        data: { 'SesionEstudiante': SesionEstudiante, },
        dataType: "JSON",
        success: function(json) {
            if (json.success == true) {
                toastr.success("Información actualizada");
            } else {
                toastr.success("Información actualizada");
            }
        }
    });
}


//funcion para guardar la informacion academica de la hoja de vica
function GuardarInfoAcademica() {
    var SesionEstudiante = $("#SesionEstudiante").val();
    var Hnivel = $("#Hnivel").val();
    var Hinstitucion = $("#Hinstitucion").val();
    var Htitulo = $("#Htitulo").val();
    var Hciudad = $("#Hciudad").val();
    var Hanio = $("#Hanio").val();


    if ($.trim(Hnivel) == '') {
        toastr.error("Seleccione nivel");
        $("#Hnivel").focus();

    } else if ($.trim(Hinstitucion) == '') {
        toastr.error("Ingrese nombre institución");
        $("#Hinstitucion").focus();

    } else if ($.trim(Htitulo) == '') {
        toastr.error("Ingrese título");
        $("#Htitulo").focus();

    } else if ($.trim(Hciudad) == '') {
        toastr.error("Ingrese ciudad");
        $("#Hciudad").focus();

    } else if ($.trim(Hanio) == '') {
        toastr.error("Ingrese año");
        $("#Hanio").focus();

    } else if ($.trim(Hciudad) == '') {
        toastr.error("Ingrese ciudad");
        $("#Hciudad").focus();

    } else {
        $(".desactivarC").fadeIn(500);
        $.ajax({
            url: "Aquiles/Hojavida/GuardarInfoAcademica",
            type: "POST",
            data: {
                'SesionEstudiante': SesionEstudiante,
                'Hnivel': Hnivel,
                'Hinstitucion': Hinstitucion,
                'Htitulo': Hciudad,
                'Hciudad': Hciudad,
                'Hanio': Hanio,

            },
            dataType: "JSON",
            success: function(json) {

                if (json.success == true) {
                    toastr.success("Información registrada");
                    $("#info-academica")[0].reset();
                    $("#ModalAcademica").modal("hide");
                    CargarInfoAcademica();
                } else {
                    mensaje("¡Advertencia!", json.mensaje, "warning");
                }
                $(".desactivarC").fadeOut(500);
            }
        });
    }
}
//ccargar la informacion academica del estudiante en la hoja de vida
function CargarInfoAcademica() {
    var SesionEstudiante = $("#SesionEstudiante").val();

    $("#tbl_estudios tbody").html('');
    $.ajax({
        url: "Aquiles/Hojavida/CargarInfoAcademica",
        type: "POST",
        data: { 'SesionEstudiante': SesionEstudiante },
        dataType: "JSON",
        success: function(json) {
            if (json.success === true) {

                $("#tbl_estudios tbody").html('<tr><td colspan="7" class="center">Cargado...</td></tr>');
                lista = '';
                var j = 1;

                if (json.lista.length !== 0) {
                    $.each(json.lista, function(key, data) {
                        eliminar = '<button data-toggle="tooltip" title="Click eliminar"  class="btn btn-danger btn-xs 	fa fa-times-circle"   onclick="ModalEliminarInfoAcademica(' + data.hvid_academica + ');"></button>';


                        lista += '<tr>';
                        lista += '<td>' + j + '</td>';
                        lista += '<td>' + data.hv_nivel_academico + '</td>';
                        lista += '<td>' + data.hv_institucion + '</td>';
                        lista += '<td>' + data.hv_titulo + '</td>';
                        lista += '<td>' + data.hv_ciudad + '</td>';
                        lista += '<td>' + data.hv_anio + '</td>';
                        lista += '<td>' + eliminar + '</td>';
                        lista += '</tr>';
                        j++;
                    });

                } else {
                    lista = '<tr><td colspan="8" class="center">Sin resultados</td></tr>';
                    $("#tbl_estudios tbody").html('');

                }
                $("#tbl_estudios tbody").html(lista);

            } else {
                $("#tbl_estudios tbody").html('<tr><td colspan="7" style="text-align:center">¡No se encontró información!</td></tr>');

            }
        },
    });
}

//funcion para guardar la informacion academica de la hoja de vica
function GuardarInfoIdioma() {
    var SesionEstudiante = $("#SesionEstudiante").val();
    var Hidioma = $("#Hidioma").val();
    var Hlee = $("#Hlee").val();
    var Hhabla = $("#Hhabla").val();
    var Hescribe = $("#Hescribe").val();

    if ($.trim(Hidioma) == '') {
        toastr.error("Seleccione idioma");
        $("#Hidioma").focus();

    } else if ($.trim(Hlee) == '') {
        toastr.error("Seleccione opción");
        $("#Hlee").focus();

    } else if ($.trim(Hhabla) == '') {
        toastr.error("Seleccione opción");
        $("#Hhabla").focus();


    } else if ($.trim(Hescribe) == '') {
        toastr.error("Seleccione opción");
        $("#Hescribe").focus();

    } else {
        $(".desactivarC").fadeIn(500);
        $.ajax({
            url: "Aquiles/Hojavida/GuardarInfoIdioma",
            type: "POST",
            data: {
                'SesionEstudiante': SesionEstudiante,
                'Hidioma': Hidioma,
                'Hlee': Hlee,
                'Hhabla': Hhabla,
                'Hescribe': Hescribe,

            },
            dataType: "JSON",
            success: function(json) {
                if (json.success == true) {
                    toastr.success("Información registrada");
                    $("#info-idioma")[0].reset();
                    $("#ModalIdioma").modal("hide");
                    CargarInfoIdioma();
                } else {
                    mensaje("¡Advertencia!", json.mensaje, "warning");
                }
                $(".desactivarC").fadeOut(500);

            }
        });
    }
}


//cargar informacion de idioma

function CargarInfoIdioma() {
    var SesionEstudiante = $("#SesionEstudiante").val();

    $("#tbl_idioma tbody").html('');
    $.ajax({
        url: "Aquiles/Hojavida/CargarInfoIdioma",
        type: "POST",
        data: { 'SesionEstudiante': SesionEstudiante },
        dataType: "JSON",
        success: function(json) {
            if (json.success === true) {

                $("#tbl_idioma tbody").html('<tr><td colspan="6" class="center">Cargado...</td></tr>');
                lista = '';
                var j = 1;

                if (json.lista.length !== 0) {
                    $.each(json.lista, function(key, data) {
                        eliminar = '<button data-toggle="tooltip" title="Click eliminar"  class="btn btn-danger btn-xs 	fa fa-times-circle"   onclick="ModalEliminarInfoIdioma(' + data.id_hvidioma + ');"></button>';


                        lista += '<tr>';
                        lista += '<td>' + j + '</td>';
                        lista += '<td>' + data.hv_nombre_idioma + '</td>';
                        lista += '<td>' + data.hv_lee + '</td>';
                        lista += '<td>' + data.hv_habla + '</td>';
                        lista += '<td>' + data.hv_escribe + '</td>';
                        lista += '<td>' + eliminar + '</td>';
                        lista += '</tr>';
                        j++;
                    });

                } else {
                    lista = '<tr><td colspan="6" class="center">Sin resultados</td></tr>';
                    $("#tbl_idioma tbody").html('');

                }
                $("#tbl_idioma tbody").html(lista);

            } else {
                $("#tbl_idioma tbody").html('<tr><td colspan="6" style="text-align:center">¡No se encontró información!</td></tr>');

            }
        },
    });
}

//funcion para guardar informacion de herramienta
function GuardarInfoHerramienta() {
    var SesionEstudiante = $("#SesionEstudiante").val();
    var Hherramienta = $("#Hherramienta").val();
    var Hvaloracion = $("#Hvaloracion").val();


    if ($.trim(Hherramienta) == '') {
        toastr.error("Seleccione opción");
        $("#Hherramienta").focus();

    } else if ($.trim(Hvaloracion) == '') {
        toastr.error("Seleccione opción");
        $("#Hvaloracion").focus();

    } else {
        $(".desactivarC").fadeIn(500);
        $.ajax({
            url: "Aquiles/Hojavida/GuardarInfoHerramienta",
            type: "POST",
            data: {
                'SesionEstudiante': SesionEstudiante,
                'Hherramienta': Hherramienta,
                'Hvaloracion': Hvaloracion,


            },
            dataType: "JSON",
            success: function(json) {
                $(".desactivarC").fadeOut(500);
                if (json.success == true) {
                    toastr.success("Información registrada");
                    $("#Info-herramienta")[0].reset();
                    $("#ModalHerramienta").modal("hide");
                    CargarinfoHerramienta();

                } else {
                    mensaje("¡Advertencia!", json.mensaje, "warning");
                }
            }
        });
    }
}

//funcion para la carga de las herramienta informaticas
function CargarinfoHerramienta() {
    var SesionEstudiante = $("#SesionEstudiante").val();

    $("#tbl_herramienta tbody").html('');
    $.ajax({
        url: "Aquiles/Hojavida/CargarinfoHerramienta",
        type: "POST",
        data: { 'SesionEstudiante': SesionEstudiante },
        dataType: "JSON",
        success: function(json) {
            if (json.success === true) {

                $("#tbl_herramienta tbody").html('<tr><td colspan="4" class="center">Cargado...</td></tr>');
                lista = '';
                var j = 1;

                if (json.lista.length !== 0) {
                    $.each(json.lista, function(key, data) {
                        eliminar = '<button data-toggle="tooltip" title="Click eliminar"  class="btn btn-danger btn-xs 	fa fa-times-circle"   onclick="ModalEliminarInfoHerramienta(' + data.hv_informatica + ');"></button>';



                        lista += '<tr>';
                        lista += '<td>' + j + '</td>';
                        lista += '<td>' + data.nombre_herramienta + '</td>';
                        lista += '<td>' + data.hv_infocalifica + '</td>';
                        lista += '<td>' + eliminar + '</td>';
                        lista += '</tr>';
                        j++;
                    });

                } else {
                    lista = '<tr><td colspan="4" class="center">Sin resultados</td></tr>';
                    $("#tbl_herramienta tbody").html('');

                }
                $("#tbl_herramienta tbody").html(lista);

            } else {
                $("#tbl_herramienta tbody").html('<tr><td colspan="4" style="text-align:center">¡No se encontró información!</td></tr>');

            }
        },
    });
}


//funcion para guardar informacion de herramienta
function GuardarInfoComplementaria() {
    var SesionEstudiante = $("#SesionEstudiante").val();
    var Hcurso = $("#Hcurso").val();
    var Hentidad = $("#Hentidad").val();
    var Hhoras = $("#Hhoras").val();
    var Hfechaterminado = $("#Hfechaterminado").val();



    if ($.trim(Hcurso) == '') {
        toastr.error("Ingrese información");
        $("#Hcurso").focus();

    } else if ($.trim(Hentidad) == '') {
        toastr.error("Ingrese entidad");
        $("#Hentidad").focus();

    } else if ($.trim(Hhoras) == '') {
        toastr.error("Ingrese duración");
        $("#Hhoras").focus();

    } else if ($.trim(Hfechaterminado) == '') {
        toastr.error("Ingrese fecha terminado");
        $("#Hfechaterminado").focus();

    } else {
        $(".desactivarC").fadeIn(500);
        $.ajax({
            url: "Aquiles/Hojavida/GuardarInfoComplementaria",
            type: "POST",
            data: {
                'SesionEstudiante': SesionEstudiante,
                'Hcurso': Hcurso,
                'Hentidad': Hentidad,
                'Hhoras': Hhoras,
                'Hfechaterminado': Hfechaterminado
            },
            dataType: "JSON",
            success: function(json) {
                if (json.success == true) {
                    toastr.success("Información registrada");
                    $("#Info-cursos")[0].reset();
                    $("#ModalCursos").modal("hide");
                    CargarInfoComplementaria();

                } else {
                    mensaje("¡Advertencia!", json.mensaje, "warning");
                }
                $(".desactivarC").fadeOut(500);

            }
        });
    }
}

//funcion para la carga de informacion complementaras

//funcion para la carga de las herramienta informaticas
function CargarInfoComplementaria() {
    var SesionEstudiante = $("#SesionEstudiante").val();

    $("#tbl_cursos tbody").html('');
    $.ajax({
        url: "Aquiles/Hojavida/CargarInfoComplementaria",
        type: "POST",
        data: { 'SesionEstudiante': SesionEstudiante },
        dataType: "JSON",
        success: function(json) {
            if (json.success === true) {

                $("#tbl_cursos tbody").html('<tr><td colspan="6" class="center">Cargado...</td></tr>');
                lista = '';
                var j = 1;

                if (json.lista.length !== 0) {
                    $.each(json.lista, function(key, data) {
                        eliminar = '<button data-toggle="tooltip" title="Click eliminar"  class="btn btn-danger btn-xs 	fa fa-times-circle"   onclick="ModalEliminarCurso(' + data.id_hvcurso + ');"></button>';


                        lista += '<tr>';
                        lista += '<td>' + j + '</td>';
                        lista += '<td>' + data.hv_nombre_curso + '</td>';
                        lista += '<td>' + data.hv_duracion_curso + '</td>';
                        lista += '<td>' + data.hv_entidad + '</td>';
                        lista += '<td>' + data.hv_fecha_terminado + '</td>';
                        lista += '<td>' + eliminar + '</td>';
                        lista += '</tr>';
                        j++;
                    });

                } else {
                    lista = '<tr><td colspan="6" class="center">Sin resultados</td></tr>';
                    $("#tbl_cursos tbody").html('');

                }
                $("#tbl_cursos tbody").html(lista);

            } else {
                $("#tbl_cursos tbody").html('<tr><td colspan="6" style="text-align:center">¡No se encontró información!</td></tr>');

            }
        },
    });
}

//funcion para guardar la informacion laboral de la hoja de vida

function GuardarInfoLaboral() {
    var SesionEstudiante = $("#SesionEstudiante").val();
    var Hempresa = $("#Hempresa").val();
    var Hcargo = $("#Hcargo").val();
    var Htiempo = $("#Htiempo").val();
    var Hfechafinal = $("#Hfechafinal").val();

    if ($.trim(Hempresa) == '') {
        toastr.error("Ingrese nombre empresa");
        $("#Hempresa").focus();

    } else if ($.trim(Hcargo) == '') {
        toastr.error("Ingrese cargo");
        $("#Hcargo").focus();

    } else if ($.trim(Htiempo) == '') {
        toastr.error("Ingrese tiempo meses");
        $("#Htiempo").focus();

    } else if ($.trim(Hfechafinal) == '') {
        toastr.error("Ingrese fecha");
        $("#Hfechafinal").focus();

    } else {
        $(".desactivarC").fadeIn(500);
        $.ajax({
            url: "Aquiles/Hojavida/GuardarInfoLaboral",
            type: "POST",
            data: {
                'SesionEstudiante': SesionEstudiante,
                'Hempresa': Hempresa,
                'Hcargo': Hcargo,
                'Htiempo': Htiempo,
                'Hfechafinal': Hfechafinal
            },
            dataType: "JSON",
            success: function(json) {
                if (json.success == true) {
                    toastr.success("Información registrada");
                    $("#Info-laboral")[0].reset();
                    $("#ModalLaboral").modal("hide");
                    CargarInfoLaboral();

                } else {
                    mensaje("¡Advertencia!", json.mensaje, "warning");
                }
                $(".desactivarC").fadeOut(500);

            }
        });
    }
}

//funcion para la carga de la experiencia laboral
function CargarInfoLaboral() {
    var SesionEstudiante = $("#SesionEstudiante").val();

    $("#tbl_laboral tbody").html('');
    $.ajax({
        url: "Aquiles/Hojavida/CargarInfoLaboral",
        type: "POST",
        data: { 'SesionEstudiante': SesionEstudiante },
        dataType: "JSON",
        success: function(json) {
            if (json.success === true) {

                $("#tbl_laboral tbody").html('<tr><td colspan="6" class="center">Cargado...</td></tr>');
                lista = '';
                var j = 1;

                if (json.lista.length !== 0) {
                    $.each(json.lista, function(key, data) {
                        eliminar = '<button data-toggle="tooltip" title="Click eliminar"  class="btn btn-danger btn-xs 	fa fa-times-circle"   onclick="ModalEliminarInfoLaboral(' + data.id_hvlaboral + ');"></button>';


                        lista += '<tr>';
                        lista += '<td>' + j + '</td>';
                        lista += '<td>' + data.hv_laboral_empresa + '</td>';
                        lista += '<td>' + data.hv_laboral_cargo + '</td>';
                        lista += '<td>' + data.hv_laboral_duracion + '</td>';
                        lista += '<td>' + data.hv_laboral_fecha + '</td>';
                        lista += '<td>' + eliminar + '</td>';
                        lista += '</tr>';
                        j++;
                    });

                } else {
                    lista = '<tr><td colspan="6" class="center">Sin resultados</td></tr>';
                    $("#tbl_laboral tbody").html('');

                }
                $("#tbl_laboral tbody").html(lista);

            } else {
                $("#tbl_laboral tbody").html('<tr><td colspan="6" style="text-align:center">¡No se encontró información!</td></tr>');

            }
        },
    });
}

//funcion para la gardar de informacion referencias personales

function GuardarInfoReferencia() {
    var SesionEstudiante = $("#SesionEstudiante").val();
    var Hnombreapellidoreferencia = $("#Hnombreapellidoreferencia").val();
    var Hcargoreferencia = $("#Hcargoreferencia").val();
    var Hempresalaborareferencia = $("#Hempresalaborareferencia").val();
    var Hparentescoreferencia = $("#Hparentescoreferencia").val();
    var Htelefonoreferecia = $("#Htelefonoreferecia").val();

    if ($.trim(Hnombreapellidoreferencia) == '') {
        toastr.error("Ingrese nombre referencia");
        $("#Hnombreapellidoreferencia").focus();

    } else if ($.trim(Hcargoreferencia) == '') {
        toastr.error("Ingrese cargo");
        $("#Hcargoreferencia").focus();

    } else if ($.trim(Hempresalaborareferencia) == '') {
        toastr.error("Ingrese empresa donde laboral");
        $("#Hempresalaborareferencia").focus();

    } else if ($.trim(Hparentescoreferencia) == '') {
        toastr.error("Ingrese parentesco");
        $("#Hparentescoreferencia").focus();

    } else if ($.trim(Htelefonoreferecia) == '') {
        toastr.error("Ingrese teléfono");
        $("#Htelefonoreferecia").focus();

    } else {
        $(".desactivarC").fadeIn(500);
        $.ajax({
            url: "Aquiles/Hojavida/GuardarInfoReferencia",
            type: "POST",
            data: {
                'SesionEstudiante': SesionEstudiante,
                'Hnombreapellidoreferencia': Hnombreapellidoreferencia,
                'Hcargoreferencia': Hcargoreferencia,
                'Hempresalaborareferencia': Hempresalaborareferencia,
                'Hparentescoreferencia': Hparentescoreferencia,
                'Htelefonoreferecia': Htelefonoreferecia
            },
            dataType: "JSON",
            success: function(json) {
                if (json.success == true) {
                    toastr.success("Información registrada");
                    $("#Info-referencia")[0].reset();
                    $("#ModalReferencia").modal("hide");
                    CargarInfoReferencia();

                } else {
                    mensaje("¡Advertencia!", json.mensaje, "warning");
                }
                $(".desactivarC").fadeOut(500);

            }
        });
    }
}


//funcion para cargar la consulta de la informacion referencias personales o laborales en la hoja de vida

function CargarInfoReferencia() {
    var SesionEstudiante = $("#SesionEstudiante").val();

    $("#tbl_referencia tbody").html('');
    $.ajax({
        url: "Aquiles/Hojavida/CargarInfoReferencia",
        type: "POST",
        data: { 'SesionEstudiante': SesionEstudiante },
        dataType: "JSON",
        success: function(json) {
            if (json.success === true) {

                $("#tbl_referencia tbody").html('<tr><td colspan="7" class="center">Cargado...</td></tr>');
                lista = '';
                var j = 1;

                if (json.lista.length !== 0) {
                    $.each(json.lista, function(key, data) {
                        eliminar = '<button data-toggle="tooltip" title="Click eliminar"  class="btn btn-danger btn-xs 	fa fa-times-circle"   onclick="ModalEliminarInfoReferencia(' + data.hv_idreferencia + ');"></button>';


                        lista += '<tr>';
                        lista += '<td>' + j + '</td>';
                        lista += '<td>' + data.hv_nombre_referencia + '</td>';
                        lista += '<td>' + data.hv_empresa_referencia + '</td>';
                        lista += '<td>' + data.hv_cargo_referencia + '</td>';
                        lista += '<td>' + data.hv_parentesco_referencia + '</td>';
                        lista += '<td>' + data.hv_telefono_referencia + '</td>';
                        lista += '<td>' + eliminar + '</td>';
                        lista += '</tr>';
                        j++;
                    });

                } else {
                    lista = '<tr><td colspan="7" class="center">Sin resultados</td></tr>';
                    $("#tbl_referencia tbody").html('');

                }
                $("#tbl_referencia tbody").html(lista);

            } else {
                $("#tbl_referencia tbody").html('<tr><td colspan="7" style="text-align:center">¡No se encontró información!</td></tr>');

            }
        },
    });
}

//funcion para guardar las observaciones adicionales para el hoja de vida del estduiante

function GuardarInfoObservacion() {
    var SesionEstudiante = $("#SesionEstudiante").val();
    var Hobservacion = $("#Hobservacion").val();


    if ($.trim(Hobservacion) == '') {
        toastr.error("Ingrese observación ");
        $("#Hobservacion").focus();


    } else {
        $(".desactivarC").fadeIn(500);
        $.ajax({
            url: "Aquiles/Hojavida/GuardarInfoObservacion",
            type: "POST",
            data: {
                'SesionEstudiante': SesionEstudiante,
                'Hobservacion': Hobservacion

            },
            dataType: "JSON",
            success: function(json) {
                if (json.success == true) {
                    toastr.success("Información registrada");
                } else {
                    mensaje("¡Advertencia!", json.mensaje, "warning");
                }
                $(".desactivarC").fadeOut(500);

            }
        });
    }
}

//funcion para cargar observacion
function CargarObservacion() {
    var SesionEstudiante = $("#SesionEstudiante").val();

    $.ajax({
        url: "Aquiles/Hojavida/CargarObservacion",
        type: "POST",
        data: {
            'SesionEstudiante': SesionEstudiante,

        },
        dataType: "JSON",
        success: function(json) {
            if (json.success == true) {
                $("#Hobservacion").val(json.observacion);
            } else {
                $("#Hobservacion").val(json.observacion);

            }

        }
    });
}

function UpdateObservacion() {
    var SesionEstudiante = $("#SesionEstudiante").val();
    var Hobservacion = $("#Hobservacion").val();


    if ($.trim(Hobservacion) == '') {
        toastr.error("Ingrese observación ");
        $("#Hobservacion").focus();


    } else {
        $(".desactivarC").fadeIn(500);
        $.ajax({
            url: "Aquiles/Hojavida/GuardarInfoObservacion",
            type: "POST",
            data: {
                'SesionEstudiante': SesionEstudiante,
                'Hobservacion': Hobservacion

            },
            dataType: "JSON",
            success: function(json) {
                if (json.success == true) {
                    toastr.success("Información actualizada");
                } else {
                    mensaje("¡Advertencia!", json.mensaje, "warning");
                }
                $(".desactivarC").fadeOut(500);

            }
        });
    }
}

function RegistrarObservacion() {
    var SesionEstudiante = $("#SesionEstudiante").val();

    $.ajax({
        url: "Aquiles/Hojavida/CargarObservacion",
        type: "POST",
        data: {
            'SesionEstudiante': SesionEstudiante,

        },
        dataType: "JSON",
        success: function(json) {
            if (json.success == true) {
                UpdateObservacion();
            } else {
                GuardarInfoObservacion();

            }

        }
    });
}

//funcion para cargar modal eliminar informacion academica
function ModalEliminarInfoAcademica(id) {
    $("#Idacademica").val(id);
    $("#ModalEliminarInfoAcademica").modal("show");
}

//funcion para eliminar informacion academica
function EliminarInfoAcademica() {
    var Idacademica = $("#Idacademica").val();
    $(".desactivarC").fadeIn(500);
    $.ajax({
        url: "Aquiles/Hojavida/EliminarInfoAcademica",
        type: "POST",
        data: {
            'Idacademica': Idacademica,

        },
        dataType: "JSON",
        success: function(json) {
            if (json.success == true) {
                toastr.success(json.mensaje);
                $("#ModalEliminarInfoAcademica").modal("hide");
                CargarInfoAcademica();

            } else {
                toastr.error(json.mensaje);
            }
            $(".desactivarC").fadeOut(500);

        }
    });
}


//funcion para cargar modal eliminar informacion de idioma
function ModalEliminarInfoIdioma(id) {
    $("#Ididioma").val(id);
    $("#ModalEliminarInfoIdioma").modal("show");
}

//funcion para eliminar informacion idioma
function EliminarInfoIdioma() {
    var Ididioma = $("#Ididioma").val();
    $(".desactivarC").fadeIn(500);
    $.ajax({
        url: "Aquiles/Hojavida/EliminarInfoIdioma",
        type: "POST",
        data: {
            'Ididioma': Ididioma,

        },
        dataType: "JSON",
        success: function(json) {
            if (json.success == true) {
                toastr.success(json.mensaje);
                $("#ModalEliminarInfoIdioma").modal("hide");
                CargarInfoIdioma();

            } else {
                toastr.error(json.mensaje);
            }
            $(".desactivarC").fadeOut(500);

        }
    });
}

//funcion para cargar modal eliminar informacion de herramienta informatica
function ModalEliminarInfoHerramienta(id) {
    $("#Idherramienta").val(id);
    $("#ModalEliminarInfoHerramienta").modal("show");
}

//funcion para eliminar informacion herramintas informatica
function EliminarInfoHerramienta() {
    var Idherramienta = $("#Idherramienta").val();
    $(".desactivarC").fadeIn(500);
    $.ajax({
        url: "Aquiles/Hojavida/EliminarInfoHerramienta",
        type: "POST",
        data: {
            'Idherramienta': Idherramienta,

        },
        dataType: "JSON",
        success: function(json) {
            if (json.success == true) {
                toastr.success(json.mensaje);
                $("#ModalEliminarInfoHerramienta").modal("hide");
                CargarinfoHerramienta();

            } else {
                toastr.error(json.mensaje);
            }
            $(".desactivarC").fadeOut(500);

        }
    });
}


//funcion para cargar modal eliminar informacion de cursos realizadoss
function ModalEliminarCurso(id) {
    $("#Idcurso").val(id);
    $("#ModalEliminarCurso").modal("show");
}

//funcion para eliminar informacion complementaria
function EliminarCurso() {
    var Idcurso = $("#Idcurso").val();
    $(".desactivarC").fadeIn(500);
    $.ajax({
        url: "Aquiles/Hojavida/EliminarInfoCurso",
        type: "POST",
        data: {
            'Idcurso': Idcurso,

        },
        dataType: "JSON",
        success: function(json) {
            if (json.success == true) {
                toastr.success(json.mensaje);
                $("#ModalEliminarCurso").modal("hide");
                CargarInfoComplementaria();

            } else {
                toastr.error(json.mensaje);
            }
            $(".desactivarC").fadeOut(500);

        }
    });
}


//funcion para cargar modal eliminar informacion laboral
function ModalEliminarInfoLaboral(id) {
    $("#Idlaboral").val(id);
    $("#ModalEliminarLaboral").modal("show");
}


//funcion para eliminar informacion complementaria
function EliminarInfoLaboral() {
    var Idlaboral = $("#Idlaboral").val();
    $(".desactivarC").fadeIn(500);
    $.ajax({
        url: "Aquiles/Hojavida/EliminarInfoLaboral",
        type: "POST",
        data: {
            'Idlaboral': Idlaboral,

        },
        dataType: "JSON",
        success: function(json) {
            if (json.success == true) {
                toastr.success(json.mensaje);
                $("#ModalEliminarLaboral").modal("hide");
                CargarInfoLaboral();

            } else {
                toastr.error(json.mensaje);
            }
            $(".desactivarC").fadeOut(500);

        }
    });
}


//funcion para cargar modal eliminar informacion referencia laboral
function ModalEliminarInfoReferencia(id) {
    $("#Idreferencia").val(id);
    $("#ModalEliminarReferencia").modal("show");
}


//funcion para eliminar informacion referencias
function EliminarInfoReferencia() {
    var Idreferencia = $("#Idreferencia").val();
    $(".desactivarC").fadeIn(500);
    $.ajax({
        url: "Aquiles/Hojavida/EliminarInfoReferencia",
        type: "POST",
        data: {
            'Idreferencia': Idreferencia,

        },
        dataType: "JSON",
        success: function(json) {
            if (json.success == true) {
                toastr.success(json.mensaje);
                $("#ModalEliminarReferencia").modal("hide");
                CargarInfoReferencia();

            } else {
                toastr.error(json.mensaje);
            }
            $(".desactivarC").fadeOut(500);

        }
    });
}

//funcion para cargar modal estudios
function ModalSubirDocumentos() {
    var Darea = $("#Harea").val();
    combobox('Hdocumento', 'Aquiles/Hojavida/CargarDocumentos?Darea=' + Darea, 'Seleccione');
    $("#ModalSubirDocumentos").modal("show");
}

//funcion para validar la hoja de vidal del estudiantes

function ValidarHojaVida() {
    var moduloevaluados = parseInt($("#Nmoduloevaluados").html());
    var Nmodulopractica = parseInt($("#Nmodulopractica").html());

    if (moduloevaluados == Nmodulopractica) {

        $("#HojaVida").show();

    } else {
        var text = "";
        text = "<br><div class='container'>";
        text += "<div class='jumbotron'>";
        text += "<h2>¡Información!</h2>";
        text += "<p>Estimado estudiante para el registro de hoja de vida debes cumplir con " + " " + "(" + Nmodulopractica + ")" + " " + "Módulos evaluados y aprobados al momento tienes" + " " + "(" + moduloevaluados + ")" + " " + "módulo evaluado.";
        text += "<p>Cuando cumplá con este requisito podrás iniciar el proceso de registro de tú hoja de vida y ser contactádo con el departamento de enlace empresarial para inicio de prácticas empresariales.";
        text += "<p>!Adelante falta poco!.";
        text += "</div>";
        text += "</div>";
        $("#Anuncio").html(text);
        $("#Anuncio").show();
    }



}

//funcion para subir archivos anexos a la hoja del vida del estudiante