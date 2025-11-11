$(document).ready(function() {
    $('[data-toggle="tooltip"]').tooltip();

    //funcion para la busqueda de la informacion de estudiantes matriculados para la encuensta
    $("#txtidentidad").blur(function() {
        var txtidentidad = $("#txtidentidad").val();

        if (txtidentidad.length > 0) {
            $.ajax({
                url: "DonBarriga/AlternanciaAticulacion/BuscarAlternancia",
                type: "POST",
                data: { 'txtidentidad': txtidentidad },
                dataType: "JSON",
                success: function(json) {
                    if (json.success == true) {
                        $("#txtnombrecompleto").val(json.nombre_estudiante);
                        $("#txtcelular").val(json.celular);
                        $("#txtedad").val(json.edad);
                        $("#txtprograma").val(json.programa_academico);
                        $("#txthorario").val(json.horario);
                        $("#txtsede").val(json.sede);
                    } else {

                        mensaje("Información", json.mensaje, "warning");
                        $("#txtidentidad").focus();
                        $("#txtidentidad").val('');
                    }
                }

            });
        }
    });

    $('#txtidentidad').keyup(function() {
        this.value = (this.value + '').replace(/[^0-9]/g, '');
    });

    $('#txtcelular').keyup(function() {
        this.value = (this.value + '').replace(/[^0-9]/g, '');
    });

    $('#txtedad').keyup(function() {
        this.value = (this.value + '').replace(/[^0-9]/g, '');
    });

    $("#txtidentidad").change(function() {
        var txtidentidad = $("#txtidentidad").val();

        if (txtidentidad.length > 0) {
            $.ajax({
                url: "DonBarriga/Alternancia/BuscarIdentidad",
                type: "POST",
                data: { 'txtidentidad': txtidentidad },
                dataType: "JSON",
                success: function(json) {
                    if (json.success == true) {
                        mensaje("Información", json.mensaje, "warning");
                        $("#txtidentidad").val('');
                        $("#txtidentidad").focus();
                    } else {
                        $("#txtnombre").focus();

                    }
                }

            });
        }
    });

});

//funcion para editar versiones
function GuardarEncuesta() {
    var txtidentidad = $("#txtidentidad").val();
    var txtcelular = $("#txtcelular").val();
    var txtedad = $("#txtedad").val();

    if ($.trim(txtidentidad) == '') {
        toastr.error("Número de indentidad es obligatorio");
        $("#txtidentidad").focus();

    } else if ($.trim(txtcelular) == '') {
        toastr.error("Teléfono celular es obligatorio ");
        $("#txtcelular").focus();

    } else if ($.trim(txtedad) == '') {
        toastr.error("Edad  es obligatorio ");
        $("#txtedad").focus();

    } else if ($.trim(txtrespuesta) == '') {
        toastr.error("Seleccione su respuesta ");
        $("#txtrespuesta").focus();

    } else {

        $.ajax({
            url: "DonBarriga/Alternancia/ActalizarEncuesta",
            type: "POST",
            data: {
                'txtidentidad': txtidentidad,
                'txtcelular': txtcelular,
                'txtrespuesta': txtrespuesta,
                'txtedad': txtedad,
            },
            dataType: "JSON",
            success: function(json) {
                if (json.success == true) {
                    mensaje("Información", json.mensaje, "success");
                    $("#Registrar-alternancia")[0].reset();
                } else {
                    toastr.error(json.mensaje);
                    $("#Registrar-alternancia")[0].reset();
                }

            }
        })
    }
}
//fin funcion para la actualizacion de sedes