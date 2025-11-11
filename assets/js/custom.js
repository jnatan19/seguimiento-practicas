$(document).ready(function () {
    var perfiles = (document.getElementById('perfiles').value).split(",");
    listarPerfiles(perfiles);
});

function listarPerfiles(arrayPerfiles) {
    if (arrayPerfiles.length > 1) {
        arrayPerfiles.forEach(element => {
            $.ajax({
                url: "LibiaBrito/Perfiles/buscarPerfil",
                type: "POST",
                data: {
                    'perfil': element
                },
                dataType: "JSON",
                success: function (json) {
                    if (json.success == true) {
                        $("#listadoPerfiles").append(`<li onclick="elegirPerfil(${json.dato.codigo_perfil}, 'mostrar')" class="list-group-item" id="${json.dato.codigo_perfil}">${json.dato.nombre_perfil}</li>`);
                    } else {
                        console.log(json.mensaje);
                    }
                },
                error: function (error, message) {

                }
            });
        });
    } else {
        elegirPerfil(arrayPerfiles[0], 'ocultar');
    }
}

function elegirPerfil(perfil, filtro) {
    $.ajax({
        url: "LibiaBrito/Perfiles/elegirPerfil",
        type: "POST",
        data: {
            'perfil': perfil,
            'filtroCambio': filtro
        },
        dataType: "JSON",
        success: function (json) {
            if (json.success == true) {
                toastr.success(json.mensaje);
                setTimeout(() => {
                    window.location = 'dashboard';
                }, 300);
            } else {
                toastr.error(json.mensaje);
            }
        },
        error: function (error, message) {

        }
    });
}


toastr.options.positionClass = 'toast-top-center';
toastr.options.progressBar = 'true';
toastr.options.preventDuplicates = 'true';

$('[data-toggle="tooltip"]').tooltip();