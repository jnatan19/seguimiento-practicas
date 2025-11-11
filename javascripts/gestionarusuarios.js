$(document).ready(function () {
    combobox('txtperfil', 'Lisa/Usuarios/cargarperfiles', 'Seleccione un Perfil...');
    //combobox('perfil', 'Lisa/Usuarios/cargarperfiles', 'Seleccione un Perfil...');
    ListarUsuarios();

});




// funciónn para cargar el modal de editar usuarios, con sus respectivos valores
function ModalEditarUsuarios(cod, id, email, nombre, perfil, telefono, direccion, fecha, estado) {
    $("#codigo").val(cod);
    $("#identificacion").val(id);
    $("#email").val(email);
    $("#nombre").val(nombre);
    $("#perfil").val(perfil);
    $("#telefono").val(telefono);
    $("#direccion").val(direccion);
    $("#fecha").val(fecha);
    $("#estado").val(estado);
    $("#editar-usuario").modal("show");
    setTimeout(() => {
        listarPerfilesUsuario()
    }, 500);
}

/* CRUD para los perfiles de un usuario */

function addPerfil() {
    var id_usuario = $("#codigo").val();
    var divPadre = document.getElementById("perfilesTodos");
    var select = document.createElement("select");
    select.style.marginTop = "5px";
    select.setAttribute("onclick", "listarPerfilesSelectNuevo(this)");
    select.className = "form-control perfil";
    select.innerHTML = `<option value="">Seleccione un Perfil...</option>`;
    var cantidad = $("#perfilesTodos .form-control.perfil").length;
    select.id = `selectPerfil${cantidad + 1}`;
    divPadre.append(select);
    $("#btnCancelarPerfil").show();
    $("#btnCancelarPerfil").attr("onclick", `listarPerfilesUsuario()`);
    $("#btnDeletePerfil").hide();
}

function deletePerfil() {
    toastr.warning("¡Cuidado!", "Seleccione el perfil a borrar");
    $("#perfilesTodos .form-control.perfil").attr("onclick", "confirmarEliminarPerfil(this)");
    $("#btnCancelarPerfil").show();
    $("#btnCancelarPerfil").attr("onclick", `cancelarEliminar()`);
    $("#btnDeletePerfil").hide();
    $("#btnAddPerfil").hide();
}

function confirmarEliminarPerfil(element) {
    $('.desactivarC').fadeIn(500);
    var cantidad = $("#perfilesTodos .form-control.perfil").length;
    console.log(cantidad);
    if (cantidad < 2) {
        toastr.error("¡Peligro!", "No puedes borrar todos los perfiles del usuario");
    } else {
        element.innerHTML = "";
        element.remove();
    }
    $('.desactivarC').fadeOut(500);
}

function cancelarEliminar() {
    $("#btnCancelarPerfil").hide();
    $("#btnCancelarPerfil").attr("onclick", ``);
    $("#btnAddPerfil").show();
    listarPerfilesUsuario();
    $("#perfilesTodos .form-control.perfil").attr("onclick", "");
}

function listarPerfilesUsuario() {
    $('.desactivarC').fadeIn(500);
    $("#perfilesTodos").html("");
    var perfiles = ($("#perfil").val()).split(',');

    perfiles.forEach(element => {
        var divPadre = document.getElementById("perfilesTodos");
        var select = document.createElement("select");
        select.style.marginTop = "5px";
        select.setAttribute("onclick", "");
        select.className = "form-control perfil";
        select.innerHTML = `<option value="">Seleccione un Perfil...</option>`;
        var cantidad = $("#perfilesTodos .form-control.perfil").length;
        select.id = `selectPerfil${cantidad + 1}`;
        divPadre.append(select);
        setTimeout(() => {
            combobox(select.id, 'Lisa/Usuarios/cargarperfiles', 'Seleccione un Perfil...');
            setTimeout(() => {
                select.value = element;
            }, 200);
        }, 500);
    });

    $("#btnCancelarPerfil").hide();
    $("#btnCancelarPerfil").attr("onclick", ``);
    $("#btnDeletePerfil").show();
    $("#btnAddPerfil").show();
    $('.desactivarC').fadeOut(500);
}

function verificarPerfilesUsuarioLlenos() {
    let perfiles = document.getElementsByClassName("perfil");
    let array = [];
    for (let i = 0; i < perfiles.length; i++) {
        var element = perfiles[i];
        if (element.value === "") {
            element.classList.add("parpadea");
            setTimeout(() => {
                element.focus();
                element.classList.remove("parpadea");
                toastr.error("Elige perfil");
            }, 1000);
            array = false;
            break;
        } else {
            array.push(element.value);
        }
    }
    return array;
}

function listarPerfilesSelectNuevo(element) {
    combobox(element.id, 'Lisa/Usuarios/cargarperfiles', 'Seleccione un Perfil...');
    element.setAttribute("onclick", "");
    $("#perfilesTodos .form-control.perfil").attr("onchange", "verificarDemasPerfiles(this)");
}

function verificarDemasPerfiles(element) {
    var value_elemento = element.value;
    var id_elemento = element.id;
    var perfiles = document.getElementsByClassName("perfil");
    for (let i = 0; i < perfiles.length; i++) {
        var perfil = perfiles[i];
        if (perfil.id != id_elemento && perfil.value == value_elemento) {
            toastr.error("Elija otro perfil, ya este no esta disponible");
            element.value = "";
            break;
        }
    }
}

/* CRUD para los perfiles de un usuario */








// Datatable para el listado de usuarios
function ListarUsuarios() {
    $('#tbl_usuarios').dataTable({
        ajax: "Lisa/Usuarios/ListarUsuarios", //ruta del httacess
        "aoColumnDefs": [{
            "aTargets": [0]
        }],
        "oLanguage": {
            "sLengthMenu": "Mostrar _MENU_ registros",
            "sZeroRecords": "No se encontraron resultados",
            "sEmptyTable": "No hay Datos registrados en el sistema",
            "sInfo": "Mostrando registros del _START_ al _END_ de un total de _END_ registros",
            "sInfoEmpty": "Mostrando registros del 0 al 0 de un total de 0 registros",
            "sInfoFiltered": "(filtrado de un total de _MAX_ registros)",
            "sLoadingRecords": "Cargando Datos...",
            "sSearch": "Buscar",
            "oPaginate": {
                "sFirst": "Primero",
                "sLast": "Último",
                "sNext": "Siguiente",
                "sPrevious": "Anterior"
            },
        },
        "paging": true,
        "searching": true,
        "aaSorting": [
            [0, 'asc']
        ],
        "aLengthMenu": [
            [10, 20, 30, 40, -1],
            [10, 20, 30, 40, "Todos"] // change per page values here
        ],
        "columns": [ //agregar configuraciones a cada una de las columnas de las tablas
            {}, //column 1
            { "class": "center", "orderable": true }, //column 2
            { "class": "center", "orderable": true }, //column 3
            { "class": "center", "orderable": true }, //column 4
            { "class": "center", "orderable": true }, //column 5
            { "class": "center", "orderable": true }, //column 6
            { "class": "center", "orderable": true }, //column 7
            { "class": "center", "orderable": true }, //column 7

        ],
        initComplete: function (oSettings, json) {

        },
        "iDisplayLength": 10
    });
}
// fin listado de usuarios

/// funcion para editar el estado del usuario
function FeEditEstado(cod, est) {
    acceptConfirm(cod, est)
}

function acceptConfirm(cod, est) {
    $('.desactivarC').fadeIn(500);
    $.ajax({
        url: "Lisa/Usuarios/EditarEstadoUsuario",
        type: "POST",
        data: {
            'codusuario': cod,
            'estado': est
        }
    })
        .done(function (data) {
            $('.desactivarC').fadeOut(500);
            if (data.success == true) {
                toastr.success("Acción realizada exitosamente", "Maestro de Usuarios");
                $('#modalconfirmar').modal("hide");

                $('#tbl_usuarios').DataTable().ajax.reload();

            } else {
                //toastr.error("Request failed: " + data.mensaje);
                toastr.success("Acción realizada exitosamente", "Maestro de Usuarios");
                $('#tbl_usuarios').DataTable().ajax.reload();
            }
        })
        .fail(function (jqXHR, textStatus) {
            $('.desactivarC').fadeOut(500);
            toastr.error("Request failed: " + jqXHR.responseText);

        });
}
//fin editar estado del usuarios


//fin función para cargar el modal de editar usuarios, con sus respectivos valores

//función Editar datos del usuario

function EditarUsuario() {
    var mail = /^(([^<>()[\]\.,;:\s@\"]+(\.[^<>()[\]\.,;:\s@\"]+)*)|(\".+\"))@(([^<>()[\]\.,;:\s@\"]+\.)+[^<>()[\]\.,;:\s@\"]{2,})$/i;
    var numeros = /^[0-9]*$/;
    var codigo = $("#codigo").val();
    var nombre = $("#nombre").val();
    var telefono = $("#telefono").val();
    var direccion = $("#direccion").val();
    var perfil = verificarPerfilesUsuarioLlenos();
    var fecha = $("#fecha").val();

    if ($.trim(nombre) == '') {
        toastr.error("Ingrese nombre.");
        $("#nombre").focus();

    } else if ($.trim(telefono) == '') {
        toastr.error("Ingrese teléfono");
        $("#telefono").focus();

    } else if (!numeros.test($.trim($("#telefono").val()))) {
        toastr.error("Ingrese solo números");
        $("#telefono").focus();

    } else if ($.trim(direccion) == '') {
        toastr.error("Ingrese dirección.");
        $("#direccion").focus();

    } else if (!perfil) {
        return false;
    } else if ($.trim(fecha) == '') {
        toastr.error("Seleccione fecha de nacimiento");
        $("#fecha").focus();

    } else {
        $('.desactivarC').fadeIn(500);
        console.log("'" + perfil.toString() + "'");

        $.ajax({
            url: "Lisa/Usuarios/EditarUsuarios",
            type: "POST",
            data: {
                'codigo': codigo,
                'nombre': nombre,
                'telefono': telefono,
                'direccion': direccion,
                'perfil': perfil.toString(),
                'fecha': fecha,

            },
            dataType: "JSON",

            success: function (json) {
                $('.desactivarC').fadeOut(500);

                if (json.success == true) {

                    toastr.success("Datos actualizados correctamente.");
                    $("#frmEditar")[0].reset();
                    $("#editar-usuario").modal("hide");
                    $('#tbl_usuarios').DataTable().ajax.reload();

                } else {

                    mensaje("¡Advertencia!", json.mensaje, "error");
                }
            }

        });

    }

}
//fin función Editar datos del usuario

//funcion para el modal de crar un nuevo usuario
function fModalNuevoUsuario() {
    $('#registrar-usuario').modal("show");
}
//fin funcion para el modal de crar un nuevo usuario

//funcion para registrar a un nuevo usuario
function RegistrarUsuarios() {
    var mail = /^(([^<>()[\]\.,;:\s@\"]+(\.[^<>()[\]\.,;:\s@\"]+)*)|(\".+\"))@(([^<>()[\]\.,;:\s@\"]+\.)+[^<>()[\]\.,;:\s@\"]{2,})$/i;
    var num = /^[0-9]*$/;
    var txtid = $("#txtid").val();
    var txtemail = $("#txtemail").val();
    var txtnombre = $("#txtnombre").val();
    var txtperfil = $("#txtperfil").val();
    var txttelefono = $("#txttelefono").val();
    var txtdir = $("#txtdir").val();
    var txtfecha = $("#txtfecha").val();

    if ($.trim(txtid) == '') {
        toastr.error("Por favor ingrese la Identificación.");
        $("#txtid").focus();

    } else if (!num.test($.trim($("#txtid").val()))) {
        toastr.error("Ingrese solo números en el campo (Identificación.)");
        $("#txtid").focus();

    } else if ($.trim(txtemail) == '') {
        toastr.error("Por favor Ingrese el Email.");
        $("#txtemail").focus();

    } else if (!mail.test($.trim(txtemail))) {
        toastr.error("Email-Invalido");
        $("#txtemail").focus();

    } else if ($.trim(txtnombre) == '') {
        toastr.error("Por favor. ingrese el nombre del Usuario.");
        $("#txtnombre").focus();

    } else if ($.trim(txtperfil) == '') {
        toastr.error("Por favor, seleccione un Perfil.");
        $("#txtPerfil").focus();

    } else if ($.trim(txttelefono) == '') {
        toastr.error("Por favor. ingrese el telefono del Usuario.");
        $("#txttelefono").focus();

    } else if (!num.test($.trim(txttelefono))) {
        toastr.error("Ingrese solo números en el campo (Telefono.)");
        $("#txttelefono").focus();

    } else if ($.trim(txtdir) == '') {
        toastr.error("Por favor. ingrese la dirección del Usuario.");
        $("#txtdir").focus();

    } else if ($.trim(txtfecha) == '') {
        toastr.error("Por favor, ingrese la fecha de nacimiento del Usuario");
        $("#txtfecha").focus();

    } else {
        $('.desactivarC').fadeIn(900);
        $.ajax({
            url: "Lisa/Usuarios/InsertarUsuarios",
            type: "POST",
            data: {
                'txtid': txtid,
                'txtemail': txtemail,
                'txtnombre': txtnombre,
                'txtperfil': txtperfil,
                'txttelefono': txttelefono,
                'txtdir': txtdir,
                'txtfecha': txtfecha
            },
            dataType: "JSON",
            success: function (data) {
                $('.desactivarC').fadeOut(500);
                if (data.success == true) {
                    mensaje("¡Información!", "Usuario creado exitosamente.Se le ha enviado un correo de confirmación al usuario creado, para la confirmación de su correo.", "success");
                    $("#frmNuevo")[0].reset();
                    $("#registrar-usuario").modal("hide")
                    $('#tbl_usuarios').DataTable().ajax.reload();
                } else {
                    mensaje("¡Advertencia!", data.mensaje, "error");
                }
            }
        });

    }
}
//fin funcion para registrar a un nuevo usuario