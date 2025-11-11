$(document).ready(function() {

    combobox('periodo', 'Edna/ReporteEstudiante/CargarPeriodos', 'Seleccione Periodo...');
    combobox('sedep', 'Edna/ReporteEstudiante/CargarSedes', 'Seleccione sede...');
    combobox('periodoasignacion', 'Edna/ReporteEstudiante/CargarPeriodos', 'Seleccione Periodo...');
    combobox('periodocurso', 'Edna/ReporteEstudiante/CargarPeriodos', 'Seleccione Periodo...');
    combobox('periodocarga', 'Edna/ReporteEstudiante/CargarPeriodos', 'Seleccione Periodo...');



    //cargar programas por sedes
    $("#sedep").change(function() {
        var sede = $('#sedep').val();
        $('#programap').val('');
        $('#periodop').val('');
        combobox('programap', 'Papaya/ReporteAplicacion/CargarProgramaSede?sede=' + sede, 'Seleccione programa academico...');

    });
    $("#periodocarga").change(function() {
        var periodo = $('#periodocarga').val();
        $(".desactivarC").fadeIn(500);
        $('#docentecarga').val('');
        combobox('docentecarga', 'Papaya/ReporteAplicacion/ListarDocenteCargaAcademica?periodocarga=' + periodo, 'Seleccione docente...');
        $(".desactivarC").fadeOut(500);
    });


});
//función para cargar el modal modal de coordinacion
function ModalReportePensum() {
    $(".desactivarC").slideDown();
    $("#programap").val('');
    $("#periodop").val('');
    $("#opciones").hide();
    $("#FormReportePensum").show();
    $("#FormReporte")[0].reset();
    $(".desactivarC").fadeOut(500);
}

function ModalReporteAsignacion() {
    $(".desactivarC").slideDown();
    $("#periodoasignacion").val('');
    $("#opciones").hide();
    $("#FormReporteAsignacionAcademica").show();
    $("#FormReporte")[0].reset();
    $(".desactivarC").fadeOut(500);
}

function ModalReporteCursos() {
    $(".desactivarC").slideDown();
    $("#periodocurso").val('');
    $("#opciones").hide();
    $("#FormReporteCursos").show();
    $("#FormReporteCurso")[0].reset();
    $(".desactivarC").fadeOut(500);
}

function ModalReporteCargaAcademica() {
    $(".desactivarC").slideDown();
    $("#periodocurso").val('');
    $("#opciones").hide();
    $("#ReporteCargaAcademica").show();
    $("#FormReporteCargaAcademica")[0].reset();
    $(".desactivarC").fadeOut(500);
}

function VolverAtras() {
    $(".desactivarC").slideDown();
    if ($("#FormReportePensum").filter(":visible").length > 0) {
        $("#opciones").show();
        $("#FormReportePensum").hide();
        $("#FormReporte")[0].reset();
    }
    if ($("#FormReporteAsignacionAcademica").filter(":visible").length > 0) {
        $("#opciones").show();
        $("#FormReporteAsignacionAcademica").hide();
        $("#FormReporteAsignacion")[0].reset();
    }

    if ($("#FormReporteCursos").filter(":visible").length > 0) {
        $("#opciones").show();
        $("#FormReporteCursos").hide();
        $("#FormReporteCurso")[0].reset();
    }
    if ($("#ReporteCargaAcademica").filter(":visible").length > 0) {
        $("#opciones").show();
        $("#ReporteCargaAcademica").hide();
        $("#FormReporteCargaAcademica")[0].reset();
    }



    $(".desactivarC").fadeOut(500);
}












//funcion para mostrar el modal del manual de gestión de programas
//funcion para mostrar el modal del manual de gestión de programas