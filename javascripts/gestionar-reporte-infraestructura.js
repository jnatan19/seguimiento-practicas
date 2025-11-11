$(document).ready(function() {

    combobox('sedeinventario', 'Edna/ReporteEstudiante/CargarSedes', 'Seleccione sede...');
    combobox('sedeambiente', 'Edna/ReporteEstudiante/CargarSedes', 'Seleccione sede...');

    //cargar programas por sedes
    $("#sedeambiente").change(function() {
        $(".desactivarC").fadeIn(500);
        var sede = $('#sedeambiente').val();
        $('#ambiente').val('');
        combobox('ambiente', 'Papaya/ReporteAplicacion/CargarAmbienteSede?sede=' + sede, 'Seleccione ambiente...');
        $(".desactivarC").fadeOut(500);

    });



});
//función para cargar el modal modal de coordinacion
function ModalReporteInventarioSede() {
    $(".desactivarC").slideDown();
    $("#sede").val('');
    $("#opciones").hide();
    $("#FormReporteInventarioSede").show();
    $("#ReporteInventarioSede")[0].reset();
    $(".desactivarC").fadeOut(500);
}

function ModalReporteInventarioAmbiente() {
    $(".desactivarC").slideDown();
    $("#sedeambiente").val('');
    $("#ambiente").val('');
    $("#opciones").hide();
    $("#FormReporteInventarioAmbiente").show();
    $("#ReporteInventarioAmbiente")[0].reset();
    $(".desactivarC").fadeOut(500);
}



function VolverAtras() {
    $(".desactivarC").slideDown();
    if ($("#FormReporteInventarioSede").filter(":visible").length > 0) {
        $("#opciones").show();
        $("#FormReporteInventarioSede").hide();
        $("#ReporteInventarioSede")[0].reset();
    }
    if ($("#FormReporteInventarioAmbiente").filter(":visible").length > 0) {
        $("#opciones").show();
        $("#FormReporteInventarioAmbiente").hide();
        $("#ReporteInventarioAmbiente")[0].reset();
    }

    $(".desactivarC").fadeOut(500);
}