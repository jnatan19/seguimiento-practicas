$(document).ready(function() {
    combobox('txtRegistroTipoIdentificacion', 'Marge/Inscripcion/CargarIdentidad', 'Seleccione Tipo..');
    combobox('txtRegistroSede', 'Apu/Modulos/CargarSedes', 'Seleccione una sede...');
    combobox('txtRegistroEps', 'Marge/Inscripcion/CargarEps', 'Seleccione Eps..');
    combobox('txtEeps', 'Marge/Inscripcion/CargarEps', );
    combobox('txtRegistroColegio', 'Marge/Inscripcion/CargarColegio', 'Seleccione Colegio...');
    combobox('txtEcolegio', 'Marge/Inscripcion/CargarColegio', 'Seleccione Colegio...');
    combobox('txtEtipoidentificacion', 'Marge/Inscripcion/CargarTipoIdentificacion', 'Seleccione Tipo..');

    $('[data-toggle="tooltip"]').tooltip();


});



//funcion para busqueda de matricula 
function BuscarMatriculados() {
    var consulta;
    $("#buscar").focus();
    $("buscar").val('');
    consulta = $("#buscar").val();
    if (consulta.length == 0) {
        $("#resultado_buscar").empty();
    } else {
        $.ajax({
            type: "POST",
            url: 'developer/Models/BusquedaMatriculas.php',
            data: "b=" + consulta,
            dataType: "html",

            error: function() { alert("error petición ajax"); },
            success: function(data) {

                $("#resultado_buscar").empty();
                $("#resultado_buscar").append('<b>' + data + '</b>').fadeIn(5000);
                // $('#EditarInscripcion').hide();         

            }

        });
    }
}
//fin funcion