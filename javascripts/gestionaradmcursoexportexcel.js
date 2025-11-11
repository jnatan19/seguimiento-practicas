$(document).ready(function() {

});

//funcion para la carga de las consulta de la vista
function ExportarExcelCargaCademicaDocente() {
    ConsultaCargaAdemicaDocenteExportarExcel();
}

//funcion para la consulta de la carga academica por docente y periodo
function ConsultaCargaAdemicaDocenteExportarExcel() {
    var txtselectperiodocarga = $("#txtselectperiodocarga").val();
    if ($.trim(txtselectperiodocarga) == '') {
        toastr.error("¡Seleccione périodo!");
        $('#txtselectperiodocarga').focus();
    } else {
        $(".desactivarC").fadeIn(500);
        $.ajax({
            url: "developer/Models/ExportExcel/ExportExcelCargarAcademicaDocente.php",
            type: "POST",
            data: {
                'txtselectperiodocarga': txtselectperiodocarga,

            },
            dataType: "JSON",
            success: function(json) {

            },
        });
    }
}