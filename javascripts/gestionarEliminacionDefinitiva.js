//Rectificar/Estudiante
$(document).ready(function () {
    //////
});

function eliminarEstudiante(id_inscripcion) {
    swal({
        title: "¡Advertencia!",
        text: "Al eliminar al estudiante borrará todos los datos relacionados a este y no habra manera de recuperarlo.",
        icon: "warning",
        closeOnClickOutside: false,
        closeOnEsc: false,
        allowOutsideClick: false,
        dangerMode: true,
        buttons: [
            'No',
            'Si'
        ],
        dangerMode: true,
    }).then(function(isConfirm) {
        if (isConfirm) {
            $.ajax({
                url: "Rectificar/Estudiante/eliminarEstudiante",
                type: "POST",
                data: {
                    'valor': id_inscripcion
                },
                dataType: "JSON",
                success: function (json) {
                    if (json.success === true) {
                        toastr.success("Proceso completado");
                        buscarEstudiante($.trim($("#buscadorEstudiante").val()));
                    } else {
                        toastr.error("Proceso interrumpido");
                    }
                },
            });
        } else {
            console.log('No');
        }
    });
}
function buscarEstudiante(element) {
    $.ajax({
        url: "Rectificar/Estudiante/buscarEstudiante",
        type: "POST",
        data: {
            'valor': element
        },
        dataType: "JSON",
        success: function (json) {
            if (json.success === true) {
                $("#resultado_busqueda").html(json.resultado);
            } else {
                $("#resultado_busqueda").html(
                    `<div class="panel panel-primary">
                        <div class="panel-body text-center">
                            <span><b>No hay datos</b></span>
                        </div>
                    </div>`
                );
            }
        },
    });
}

$("#buscadorEstudiante").keyup(() => {
    var element = $.trim($("#buscadorEstudiante").val());
    if (element != '' && element.length >= 4) {
        buscarEstudiante(element);
    }
});