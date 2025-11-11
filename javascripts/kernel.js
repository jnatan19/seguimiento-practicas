const wrapper = document.querySelector('.wrapper');
$(document).ready(function () {
    wrapper.classList.add('active-popup');
});

/*  */

function iniciarSesion(event, element) {
    event.preventDefault();
    element.disabled = true;
    var usuario = $("#txtUsuario").val();
    var password = $("#txtPassword").val();
    if ((usuario).trim() == '') {
        toastr.error('Por favor, ingrese Usuario.');
        $("#txtUsuario").focus();
    } else if ($.trim(password) == '') {
        toastr.error('Por favor, ingrese Contraseña.');
        $("#txtPassword").focus();
    } else {
        $.ajax({
            url: "Lopersa/Login/iniciarsesion",
            type: "POST",
            data: {
                'usuario': usuario,
                'password': password
            },
            dataType: "JSON",
            success: function (json) {
                if (json.success == true) {
                    toastr.success(json.mensaje);
                    wrapper.classList.remove('active-popup');
                    setTimeout(() => {
                        window.location = 'misperfiles';
                    }, 1000);
                } else {
                    swal({
                        title: "¡Error!",
                        text: json.mensaje,
                        icon: "error"
                    }).then((value) => {
                        element.disabled = false;
                    });
                }
            }
        });
    }
    //window.location = 'misperfiles';
}