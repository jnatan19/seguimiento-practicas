$(document).ready(function() {

    combobox('sedep', 'Edna/ReporteEstudiante/CargarSedes', 'Seleccione sede...');
    combobox('sedepe', 'Edna/ReporteEstudiante/CargarSedes', 'Seleccione sede...');

    //cargar programas por sedes
    $("#sedepe").change(function() {
        $(".desactivarC").fadeIn(500);
        var sede = $('#sedepe').val();
        $('#programape').val('');
        combobox('programape', 'Papaya/ReporteAplicacion/CargarProgramaSede?sede=' + sede, 'Seleccione programa academico...');
        $(".desactivarC").fadeOut(500);

    });



});
//función para cargar el modal modal de coordinacion
function ModalReportePrograma() {
    $(".desactivarC").slideDown();
    $("#programap").val('');
    $("#periodop").val('');
    $("#opciones").hide();
    $("#ReportePrograma").show();
    $("#FormReportePrograma")[0].reset();
    $(".desactivarC").fadeOut(500);
}

function ModalReportePlanEstudio() {
    $(".desactivarC").slideDown();
    $("#periodoasignacion").val('');
    $("#opciones").hide();
    $("#ReportePlanEstudio").show();
    $("#FormReportePlanEstudio")[0].reset();
    $(".desactivarC").fadeOut(500);
}



function VolverAtras() {
    $(".desactivarC").slideDown();
    if ($("#ReportePrograma").filter(":visible").length > 0) {
        $("#opciones").show();
        $("#ReportePrograma").hide();
        $("#FormReportePrograma")[0].reset();
    }
    if ($("#ReportePlanEstudio").filter(":visible").length > 0) {
        $("#opciones").show();
        $("#ReportePlanEstudio").hide();
        $("#FormReportePlanEstudio")[0].reset();
    }

    $(".desactivarC").fadeOut(500);
}












//funcion para mostrar el modal del manual de gestión de programas
//funcion para mostrar el modal del manual de gestión de programas