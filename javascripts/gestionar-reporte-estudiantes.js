$(document).ready(function() {
    combobox('entidadF', 'Marge/Inscripcion/CargarEntidadFinanciacion', 'Seleccione entidad de financiancion...');
    combobox('periodo', 'Edna/ReporteEstudiante/CargarPeriodos', 'Seleccione Periodo...');
    combobox('periodoA', 'Edna/ReporteEstudiante/CargarPeriodos', 'Seleccione Periodo...');
    combobox('periodoAM', 'Edna/ReporteEstudiante/CargarPeriodos', 'Seleccione Periodo...');
    combobox('periodosedeA', 'Edna/ReporteEstudiante/CargarPeriodos', 'Seleccione Periodo...');
    combobox('periodoasesorA', 'Edna/ReporteEstudiante/CargarPeriodos', 'Seleccione Periodo...');
    combobox('periodo_documento', 'Edna/ReporteEstudiante/CargarPeriodos', 'Seleccione Periodo...');


    combobox('periodoEntidadAgrupado', 'Edna/ReporteEstudiante/CargarPeriodos', 'Seleccione Periodo...');

    combobox('medio', 'Edna/ReporteEstudiante/CargarMedio', 'Seleccione medio de conocimiento...');
    combobox('periodom', 'Edna/ReporteEstudiante/CargarPeriodos', 'Seleccione Periodo...');

    combobox('sede', 'Edna/ReporteEstudiante/CargarSedes', 'Seleccione sede...');
    combobox('sedeconvenio', 'Edna/ReporteEstudiante/CargarSedes', 'Seleccione sede...');
    combobox('periodosede', 'Edna/ReporteEstudiante/CargarPeriodos', 'Seleccione Periodo...');

    combobox('periodoi', 'Edna/ReporteEstudiante/CargarPeriodos', 'Seleccione Periodo...');
    combobox('periodoia', 'Edna/ReporteEstudiante/CargarPeriodos', 'Seleccione Periodo...');
    combobox('periodof', 'Edna/ReporteEstudiante/CargarPeriodos', 'Seleccione Periodo...');
    combobox('periodofa', 'Edna/ReporteEstudiante/CargarPeriodos', 'Seleccione Periodo...');
    combobox('periodoconvenio', 'Edna/ReporteEstudiante/CargarPeriodos', 'Seleccione Periodo...');


    combobox('periodoasesor', 'Edna/ReporteEstudiante/CargarPeriodos', 'Seleccione Periodo...');

    combobox('programasede', 'Edna/ReporteEstudiante/CargarSedes', 'Seleccione sede...');

    combobox('medio', 'Edna/ReporteEstudiante/CargarActividad', 'Seleccione medio de conocimiento...');

    $("#periodom").change(function() {
        var periodo = $('#periodom').val();
        if (periodo.length > 0) {
            document.getElementById('ChkMagrupado').disabled = false;
        } else {
            document.getElementById('ChkMagrupado').disabled = true;
            document.getElementById('ChkMagrupado').checked = false;
        }
    });



    $("#periodoasesor").change(function() {
        var periodoasesor = $('#periodoasesor').val();
        combobox('asesor', 'Edna/ReporteEstudiante/ListarAsesor?periodoasesor=' + periodoasesor, 'Seleccione asesor...');
    });

    $("#sedeconvenio").change(function() {
        var sede = $('#sedeconvenio').val();
        combobox('convenio', 'Edna/ReporteEstudiante/CargarConvenios?sede=' + sede, 'Seleccione convenio...');
    });


    $("#periodop").change(function() {
        var periodo = $('#periodop').val();
        if (periodo.length > 0) {
            document.getElementById('ChkPagrupado').disabled = false;
        } else {
            document.getElementById('ChkPagrupado').disabled = true;
            document.getElementById('ChkPagrupado').checked = false;

        }
    });


    $("#ChkMagrupado").click(function() {

        if ($("input[type='checkbox']").is(':checked') === true) {
            document.getElementById('medio').readOnly = false;
            document.getElementById('periodom').readOnly = false;
        } else {
            document.getElementById('medio').readOnly = true;
            document.getElementById('periodom').readOnly = true;
        }



    });


    //HabilitarComboEntidades();

    //validar reporte por medio de entrada
    $("#periodo").change(function() {
        var periodo = $('#periodo').val();
        var entidadF = $("#entidadF").val();

        $.ajax({
            url: "Edna/ReporteEstudiante/ValidarReporteEntidadFinanciacion",
            type: "POST",
            data: { 'periodo': periodo, 'entidadF': entidadF, },
            dataType: "JSON",
            success: function(json) {
                if (json.success == true) {
                    document.getElementById('BtnReporteEntidad').disabled = false;
                    document.getElementById('ChkEagrupado').disabled = false;
                    document.getElementById('ChkEagrupado').checked = false;

                } else {
                    toastr.error('No se encontro informacion');
                    document.getElementById('BtnReporteEntidad').disabled = true;
                    document.getElementById('ChkEagrupado').disabled = true;
                    document.getElementById('ChkEagrupado').checked = false;
                }
            },
        });
    });

    //validar reporte por matricula
    $("#programa").change(function() {
        var sede = $('#programasede').val();
        var programa = $("#programa").val();
        combobox('periodop', 'Edna/ReporteEstudiante/CargarPeriodoMatriculaPrograma?programap=' + programa + "&sedep=" + sede, 'Seleccione periodo..');
        document.getElementById('ChkPagrupado').disabled = true;
        document.getElementById('ChkPagrupado').checked = false;
    });

    //cargar programas por sedes
    $("#programasede").change(function() {
        var programasede = $('#programasede').val();
        $('#programa').val('');
        $('#periodop').val('');
        combobox('programa', 'Edna/ReporteEstudiante/CargarProgramaSede?programasede=' + programasede, 'Seleccione programa academico...');
        combobox('periodop', '', 'Seleccione periodo..');
        document.getElementById('ChkPagrupado').disabled = true;
        document.getElementById('ChkPagrupado').checked = false;
    });

    //funcion para la carga de periodos segun el medio seleccionado

    $("#medio").change(function() {
        var medio = $('#medio').val();
        combobox('periodom', 'Edna/ReporteEstudiante/CargarPeriodoPorActividad?medio=' + medio, 'Seleccione periodo..');
        document.getElementById('ChkMagrupado').disabled = true;
    });

});
//función para cargar el modal crera reportes estudiantes matriculados con medios de financiacion
function ModalReporteFinanciacion() {
    $(".desactivarC").slideDown();
    $("#entidadF").val('');
    $("#periodo").val('');
    $("#opciones").hide();
    $("#ReporteEntidad").show();
    $(".desactivarC").fadeOut(500);
}

function ModalReporteAgrupadoFinanciacion() {
    $(".desactivarC").slideDown();
    $("#opciones").hide();
    $("#periodoEntidadAgrupado").val('');
    $("#ReporteAgrupadoEntidad").show();
    $(".desactivarC").fadeOut(500);
}

function ModalReporteProgramaAgrupado() {
    $(".desactivarC").slideDown();
    $("#opciones").hide();
    $("#periodoA").val('');
    $("#ReporteMatriculaAgrupadoPrograma").show();
    $(".desactivarC").fadeOut(500);
}


function ReporteMatriculaAgrupadoMedioConocimiento() {
    $(".desactivarC").slideDown();
    $("#opciones").hide();
    $("#periodoA").val('');
    $("#ReporteMatriculaAgrupadoMedioConocimiento").show();
    $(".desactivarC").fadeOut(500);
}



function ModalReporteMatriculadoMes() {
    $(".desactivarC").slideDown();
    $("#periodoi").val('');
    $("#periodof").val('');
    $("#opciones").hide();
    $("#ReporteMatriculadoMes").show();
    $(".desactivarC").fadeOut(500);
}

function ModalReporteMatriculadaAgrupadoMes() {
    $(".desactivarC").slideDown();
    $("#periodoia").val('');
    $("#periodofa").val('');
    $("#opciones").hide();
    $("#ReporteMatriculadaAgrupadoMes").show();
    $(".desactivarC").fadeOut(500);
}

function ModalReporteAgrupadoMatriculaSede() {
    $(".desactivarC").slideDown();
    $("#periodosedeA").val('');
    $("#opciones").hide();
    $("#ReporteAgrupadoMatriculaSede").show();
    $(".desactivarC").fadeOut(500);
}

function ModalReporteMatriculaAgrupadoAsesor() {
    $(".desactivarC").slideDown();
    $("#periodoasesorA").val('');
    $("#opciones").hide();
    $("#ReporteMatriculaAgrupadoAsesor").show();
    $(".desactivarC").fadeOut(500);
}

function ModalReporteMatriculaConvenio() {
    $(".desactivarC").slideDown();
    $("#periodoasesorA").val('');
    $("#opciones").hide();
    $("#ReporteMatriculadoPorConvenio").show();
    $(".desactivarC").fadeOut(500);
}

function ModalReporteMatriculadoDocumentos() {
    $(".desactivarC").slideDown();
    $("#periodo_documento").val('');
    $("#opciones").hide();
    $("#ReporteMatriculadoDocumentos").show();
    $(".desactivarC").fadeOut(500);
}


function VolverAtras() {
    $(".desactivarC").slideDown();
    if ($("#ReporteEntidad").filter(":visible").length > 0) {
        $("#opciones").show();
        $("#ReporteEntidad").hide();
    }
    if ($("#ReporteMatriculadoPrograma").filter(":visible").length > 0) {
        $("#opciones").show();
        $("#ReporteMatriculadoPrograma").hide();
    }

    if ($("#ReporteMatriculaMedioConocimiento").filter(":visible").length > 0) {
        $("#opciones").show();
        $("#ReporteMatriculaMedioConocimiento").hide();
    }

    if ($("#ReporteMatriculadoMes").filter(":visible").length > 0) {
        $("#opciones").show();
        $("#ReporteMatriculadoMes").hide();
    }

    if ($("#ReporteMatriculadoSede").filter(":visible").length > 0) {
        $("#opciones").show();
        $("#ReporteMatriculadoSede").hide();
    }

    if ($("#ReporteMatriculadoAsesor").filter(":visible").length > 0) {
        $("#opciones").show();
        $("#ReporteMatriculadoAsesor").hide();
    }

    if ($("#ReporteAgrupadoEntidad").filter(":visible").length > 0) {
        $("#ReporteAgrupadoEntidad").hide();
        $("#opciones").show();
    }
    if ($("#ReporteMatriculaAgrupadoPrograma").filter(":visible").length > 0) {
        $("#opciones").show();
        $("#ReporteMatriculaAgrupadoPrograma").hide();
    }

    if ($("#ReporteMatriculaAgrupadoMedioConocimiento").filter(":visible").length > 0) {
        $("#opciones").show();
        $("#ReporteMatriculaAgrupadoMedioConocimiento").hide();
    }

    if ($("#ReporteMatriculadaAgrupadoMes").filter(":visible").length > 0) {
        $("#opciones").show();
        $("#ReporteMatriculadaAgrupadoMes").hide();
    }

    if ($("#ReporteAgrupadoMatriculaSede").filter(":visible").length > 0) {
        $("#opciones").show();
        $("#ReporteAgrupadoMatriculaSede").hide();
    }

    if ($("#ReporteMatriculaAgrupadoAsesor").filter(":visible").length > 0) {
        $("#opciones").show();
        $("#ReporteMatriculaAgrupadoAsesor").hide();
    }

    if ($("#ReporteMatriculadoPorConvenio").filter(":visible").length > 0) {
        $("#opciones").show();
        $("#periodoconvenio").val('');
        $("#sedeconvenio").val('');
        $("#convenio").val('');
        $("#ReporteMatriculadoPorConvenio").hide();
    }

    if ($("#ReporteMatriculadoDocumentos").filter(":visible").length > 0) {
        $("#opciones").show();
        $("#periodo_documento").val('');
        $("#ReporteMatriculadoDocumentos").hide();
    }

    $(".desactivarC").fadeOut(500);
}

//función para cargar el modal crera reportes estudiantes matriculados con medios de financiacion
function ModalReporteProgramaAcademico() {
    $(".desactivarC").slideDown();
    $("#opciones").hide();
    $("#ReporteMatriculadoPrograma").show();
    $("#programasede").val('');
    $("#programa").val('');
    $("#periodo").val('');
    $(".desactivarC").fadeOut(500);
}

function ModalReporteMatriculadoSede() {
    $(".desactivarC").slideDown();
    $("#opciones").hide();
    $("#ReporteMatriculadoSede").show();
    $("#periodosede").val('');
    $("#sede").val('');
    $(".desactivarC").fadeOut(500);
}
//función para cargar el modal crera reportes estudiantes matriculados con medios de conocimiento
function ModalReporteMedioConocimiento() {
    $(".desactivarC").slideDown();
    $("#opciones").hide();
    $("#ReporteMatriculaMedioConocimiento").show();
    $("#medio").val('');
    $("#periodom").val('');
    $("#ChkMagrupado :checkbox").attr('checked', false);
    $(".desactivarC").fadeOut(500);
}

function ModalReporteMatriculadoAsesor() {
    $(".desactivarC").slideDown();
    $("#opciones").hide();
    $("#ReporteMatriculadoAsesor").show();
    $("#periodoasesor").val('');
    $("#asesor").val('');
    $(".desactivarC").fadeOut(500);
}



//función para cargar el modal crera reportes estudiantes matriculados con medios de conocimiento

/* function ReporteFinanciacion() {
    var entidadF = $("#entidadF").val();
    var periodo = $("#periodo").val();
    if (entidadF.length == 0) {
        alert("Debe seleccionar una entidad de financiación valida");
        $("#entidadF").focus();
    } else if (periodo.length == 0) {
        alert("Debe seleccionar una fecha valida");
        $("#periodo").focus();
    } else {
        $(".desactivarC").fadeIn(500);
        $.post("Edna/ReporteEstudiante/ReporteFinanciacion", { entidadF, periodo })
            .then(function(html) {
                if (html.length > 0) {
                    var div = document.createElement("div")
                    div.innerHTML = html.trim()
                    var element = div.firstChild
                    var options = {
                        filename: 'ReporteDeFinanciacion.pdf',
                        html2canvas: { scale: 2 },
                        jsPDF: { unit: 'in', format: 'letter', orientation: 'p' }
                    };
                    var exporter = new html2pdf(element, options);
                    toastr.success("Reporte Generado exitosamente.");
                    $(".desactivarC").fadeOut(500);
                    $("#matriculado-financiacion").val('');
                } else {
                    toastr['info']("Reporte no arrojó resultados.");
                    $(".desactivarC").fadeOut(500);
                }

            })
            .catch(function(error) {
                console.error(error)
            })
    }
}
 */


function ReportePrograma() { // este archivo 
    var programa = $("#programa").val();
    var periodop = $("#periodop").val();

    if (programa.toString().trim() == "") {
        alert("Debe seleccionar un programa valido");
        $("#programa").focus();
    } else if (periodop.toString().trim() == "") {
        alert("Debe seleccionar una fecha valido");
        $("#periodop").focus();
    } else {
        $(".desactivarC").fadeIn(500);
        $.post("Edna/ReporteEstudiante/ReportePrograma", { programa, periodop })
            .then(function(html) {
                var div = document.createElement("div")
                div.innerHTML = html.trim()

                var element = div.firstChild
                html2pdf()
                    .from(element)
                    .save();

                toastr.success("Reporte Generado exitosamente.");
                $(".desactivarC").fadeOut(500);
                $("#matriculado-financiacion").modal("hide");

            })

        .catch(function(error) {
            console.error(error)
        })

    }
}

function ReporteMedio() {
    var medio = $("#medio").val();
    var periodom = $("#periodom").val();
    if (medio.length == 0) {
        alert("Debe seleccionar un programa valido");
        $("#medio").focus();
    } else if (periodom.length == 0) {
        alert("Debe seleccionar una fecha valido");
        $("#periodom").focus();
    } else {
        $(".desactivarC").fadeIn(500);
        $.post("Edna/ReporteEstudiante/ReporteMedio", { medio, periodom })
            .then(function(html) {
                var div = document.createElement("div")
                div.innerHTML = html.trim()

                var element = div.firstChild
                html2pdf()
                    .from(element)
                    .save();

                toastr.success("Reporte Generado exitosamente.");
                $(".desactivarC").fadeOut(500);
                $("#matriculado-medio-conocimiento").modal("hide");
            })

        .catch(function(error) {
            console.error(error)
        })
    }
}

function ReportePeriodo(params) {
    var periodoi = $("#periodoi").val();
    var periodof = $("#periodof").val();
    if (periodoi.toString().trim() == "") {
        alert("Debe seleccionar un periodo valido");
        $("#periodoi").focus();
    } else if (periodof.toString().trim() == "") {
        alert("Debe seleccionar una periodo valido");
        $("#periodof").focus();
    } else {
        $(".desactivarC").fadeIn(500);
        $.post("Edna/ReporteEstudiante/ReportePeriodo", { periodoi, periodof })
            .then(function(html) {
                var div = document.createElement("div")
                div.innerHTML = html.trim()

                var element = div.firstChild
                html2pdf()
                    .from(element)
                    .save();

                toastr.success("Reporte Generado exitosamente.");
                $(".desactivarC").fadeOut(500);
                $("#matriculado-mes").modal("hide");


            })
    }
}

function ReporteSede(params) {
    var sede = $("#sede").val();
    var periodose = $("#periodose").val();

    if (periodose.length == 0) {
        alert("Debe seleccionar una fecha  valida");
        $("#periodose").focus();
    } else if (sede.length == 0) {
        alert("Debe seleccionar una fecha valido");
        $("#sede").focus();
    } else {
        $(".desactivarC").fadeIn(500);
        $.post("Edna/ReporteEstudiante/ReporteSede", { sede, periodose })
            .then(function(html) {
                var div = document.createElement("div")
                div.innerHTML = html.trim()

                var element = div.firstChild
                html2pdf()
                    .from(element)
                    .save();

                toastr.success("Reporte Generado exitosamente.");
                $(".desactivarC").fadeOut(500);
                $("#matriculado-sede").modal("hide");


            })
    }
}


function ReporteAsesor(params) {
    var asesor = $("#asesor").val();
    var periodoa = $("#periodoa").val();

    if (periodoa && periodoa.val() == "") {
        alert("Debe seleccionar una fecha  valida");
        $("#periodoa").focus();
    } else if (asesor && asesor.val() == "") {
        alert("Debe seleccionar una fecha valido");
        $("#asesor").focus();
    } else {
        $(".desactivarC").fadeIn(500);
        $.post("Edna/ReporteEstudiante/ReporteAsesor", { asesor, periodoa })
            .then(function(html) {
                var div = document.createElement("div")
                div.innerHTML = html.trim()

                var element = div.firstChild
                html2pdf()
                    .from(element)
                    .save();

                toastr.success("Reporte Generado exitosamente.");
                $(".desactivarC").fadeOut(500);
                $("#matriculado-asesor").modal("hide");


            })
    }
}

//funcion para mostrar el modal del manual de gestión de programas
//funcion para mostrar el modal del manual de gestión de programas