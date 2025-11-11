$(document).ready(function() {
    combobox("id_sectorfk", "Sectores/Empresa/ListarSectores", "Seleccione un sector...");
    combobox("departamentoe", "Sectores/Empresa/ListarDepartamentos", "Seleccione un Departamento...");
    combobox("ciudad_empresa", "Sectores/Empresa/ListarTodosMunicipios", "Seleccione un municipio...");
    CargarMunicipios();
    VerEmpresasPorRegistrar();
    ListarDocumento();
    EmpresaActual();
});

function CargarMunicipios() {

    $("#departamentoe").change(function() {
        var departamento = $("#departamentoe").val();
        combobox('ciudad_empresa', 'Sectores/Empresa/ListarMunicipios?departamento=' + departamento, 'Seleccione municipio...');
    });

}
//funcion para la actualizacion de empresas
function ModificarEmpresa() {
    var verificador = $("#hola").val();
    var nombre_empresa = $("#nombre_empresa").val();
    var nit_empresa = $("#nit_empresa").val();
    var correo_empresa = $("#correo_empresa").val();
    var telefono_empresa = $("#telefono_empresa").val();
    var ciudad_empresa = $("#ciudad_empresa").val();
    var representante_empresa = $("#representante_empresa").val();
    var tipovia = $("#tipo_via").val();
    var num1 = $("#numero_dir1").val();
    var num2 = $("#numero_dir2").val();
    var num3 = $("#numero_dir3").val();
    var id_sectorfk = $("#id_sectorfk").val();
    var direccion = $("#direccion_final").val();
    var personacontacto = $("#personacontacto").val();
    var telefono_persona = $("#telefono_persona").val();
    var sw = 0;
    if (($.trim(direccion)) != ($.trim(verificador))) {
        sw = 1;
    }

    if ($.trim(nombre_empresa) == "") {
        toastr.error("Por favor, ingrese el nombre de la empresa.");
        $("#nombre_empresa").focus();
    } else if ($.trim(nit_empresa) == "") {
        toastr.error("Por favor, ingrese el nit de la empresa.");
        $("#nit_empresa").focus();
    } else if ($.trim(correo_empresa) == "") {
        toastr.error("Por favor, ingrese el correo de la empresa.");
        $("#correo_empresa").focus();
    } else if ($.trim(telefono_empresa) == "") {
        toastr.error("Por favor, ingrese el telefono de la empresa.");
        $("#telefono_empresa").focus();
    } else if ($.trim(ciudad_empresa) == "") {
        toastr.error("Por favor, ingrese la ciudad donde se encuentra la empresa.");
        $("#ciudad_empresa").focus();
    } else if ($.trim(representante_empresa) == "") {
        toastr.error("Por favor, ingrese el nombre del representante de la empresa.");
        $("#representante_empresa").focus();
    } else if ($.trim(personacontacto) == "") {
        toastr.error("Ingrese el nombre de la persona de contacto");
        $("#personacontacto").focus();
    } else if ($.trim(telefono_persona) == "") {
        toastr.error("Ingrese el telefono/celular de la persona de contacto");
        $("#telefono_persona").focus();
    } else if (($.trim(tipovia) == "") && (sw == 1)) {
        toastr.error("Ingrese una direccion valida");
        $("#tipo_via").focus();
    } else if (($.trim(num1) == "") && (sw == 1)) {
        toastr.error("Ingrese una direccion valida");
        $("#numero_dir1").focus();
    } else if (($.trim(num2) == "") && (sw == 1)) {
        toastr.error("Ingrese una direccion valida");
        $("#numero_dir2").focus();
    } else if (($.trim(num3) == "") && (sw == 1)) {
        toastr.error("Ingrese una direccion valida");
        $("#numero_dir3").focus();
    } else if ($.trim(id_sectorfk) == "") {
        toastr.error("Por favor, selecciones el sector.");
        $("#id_sectorfk").focus();
    } else {
        $(".desactivarC").fadeIn(500);
        $.ajax({

            url: "Sectores/Empresa/ModificarEmpresa",
            type: "POST",
            data: {
                'nombre_empresa': nombre_empresa,
                'nit_empresa': nit_empresa,
                'correo_empresa': correo_empresa,
                'telefono_empresa': telefono_empresa,
                'ciudad_empresa': ciudad_empresa,
                'representante_empresa': representante_empresa,
                'direccion': direccion,
                'id_sectorfk': id_sectorfk,
                'personacontacto': personacontacto,
                'telefono_persona': telefono_persona
            },
            dataType: "JSON",
            success: function(empresas) {
                $(".desactivarC").fadeOut(500);
                if (empresas.success == true) {
                    toastr.success("Información actualizada correctamente.");
                } else {
                    toastr.error(empresas.mensaje);
                }

            }
        });
    }
}
//fin funcion para la actualizacion de empresas
// función para el registro de empresa
function RegistrarEmpresa() {
    var regnombre_empresa = $("#regnombre_empresa").val();
    var regnit_empresa = $("#regnit_empresa").val();
    var regcorreo_empresa = $("#regcorreo_empresa").val();
    var regtelefono_empresa = $("#regtelefono_empresa").val();
    var tipovia = $("#regtipo_via").val();
    var num1 = $("#regnumero_dir1").val();
    var num2 = $("#regnumero_dir2").val();
    var num3 = $("#regnumero_dir3").val();
    var txtfecha = $("#txtfecha").val();
    var direccion = $("#regdireccion_final").val();

    if ($.trim(regnit_empresa) == "") {
        toastr.error("Por favor, Ingrese Nit de la empresa.");
        $("#regnit_empresa").focus();

    } else if ($.trim(regnombre_empresa) == "") {
        toastr.error("Por favor, Ingrese Nombre de la empresa.");
        $("#regnombre_empresa").focus();

    } else if ($.trim(regcorreo_empresa) == "") {
        toastr.error("Por favor, Ingrese Correo de la empresa");
        $("#regcorreo_empresa").focus();

    } else if ($.trim(regtelefono_empresa) == "") {
        toastr.error("Por favor, ingrese el telefono de la empresa.");
        $("#regtelefono_empresa").focus();

    } else if ($.trim(tipovia) == "") {
        toastr.error("Ingrese una direccion valida");
        $("#regtipo_via").focus();

    } else if ($.trim(num1) == "") {
        toastr.error("Ingrese una direccion valida");
        $("#regnumero_dir1").focus();

    } else if ($.trim(num2) == "") {
        toastr.error("Ingrese una direccion valida");
        $("#regnumero_dir2").focus();

    } else if ($.trim(num3) == "") {
        toastr.error("Ingrese una direccion valida");
        $("#regnumero_dir3").focus();

    } else {
        $.ajax({
            url: "Lisa/Usuarios/InsertarUsuarios",
            type: "POST",
            data: {
                'txtid': regnit_empresa,
                'txtemail': regcorreo_empresa,
                'txtnombre': regnombre_empresa,
                'txttelefono': regtelefono_empresa,
                'txtdir': direccion,
                'txtfecha': txtfecha,
                'txtperfil': 11,
                'txtestado': 'on',
            },
            dataType: "JSON",
            success: function(json) {
                if (json.success == true) {
                    var regnombre_empresa = $("#regnombre_empresa").val();
                    var regnit_empresa = $("#regnit_empresa").val();
                    var regcorreo_empresa = $("#regcorreo_empresa").val();
                    var regtelefono_empresa = $("#regtelefono_empresa").val();
                    var regdireccion_final = $("#regdireccion_final").val();
                    var txtfecha = $("#txtfecha").val();
                    $.ajax({
                        url: "Sectores/Empresa/RegistrarEmpresa",
                        type: "POST",
                        data: {
                            'regnit_empresa': regnit_empresa,
                            'regcorreo_empresa': regcorreo_empresa,
                            'regnombre_empresa': regnombre_empresa,
                            'regtelefono_empresa': regtelefono_empresa,
                            'regdireccion_final': regdireccion_final,
                            'txtfecha': txtfecha,
                        },
                        dataType: "JSON",
                        success: function(json) {
                            if (json.success == true) {
                                $("#CrearEmpresa")[0].reset();
                                mensaje("!Felicidades¡", json.mensaje, "success");
                            } else {
                                toastr.error(json.mensaje);
                            }
                        }
                    });

                } else {
                    toastr.error(json.mensaje);
                }
            }
        });
    }
}
// fin de función para registrar empresa

//Función para guardar los documentos 
function SubirArchivo() {
    var parametros = new FormData($("#formulario_documento")[0]);
    var documento = $("#documento").val();
    var doc = $("#doc").val();

    if (documento.length == 0) {
        toastr.error("Debe seleccionar el nombre del documento");
        $("#documento").focus();
    } else {
        if (doc.length == 0) {
            toastr.error("Debe seleccionar el archivo a subir");
            $("#doc").focus();
        } else {
            $.ajax(

                {
                    type: "POST",
                    url: "Sectores/Empresa/SubirArchivo",
                    data: parametros,
                    contentType: false,
                    processData: false,

                    success: function() {
                        ListarDocumento();
                        toastr.success("Registro exitoso");
                        $("#formulario_documento")[0].reset();

                    },

                    error: function() {
                        toastr.success("error no se puede subir el archivo");
                        $("#formulario_documento")[0].reset();
                    }
                });

        }
    }

}
//Fin Función para guardar los documentos

//
function ListarDocumento() {
    $.ajax({
        url: "Sectores/Empresa/ListarDocumento",
        type: "POST",
        dataType: "JSON",
        success: function(json) {
            if (json.success == true) {

                $("#tabladocument tbody").html('<tr><td colspan="3" class="center">Cargado...</td></tr>');
                registros = '';
                var i = 1;

                if (json.registros.length != 0) {
                    $.each(json.registros, function(key, data) {
                        registros += '<tr>';
                        registros += '<tr id="' + data.id_documento + '" name="' + data.id_documento + '">';
                        registros += '<td>' + i + '</td>';
                        registros += '<td>' + data.nombre_documento + '</td>';
                        registros += '<td><div class="btn btn-sm btn-danger fa fa-trash-o"  data-toggle="modal" data-target="modalconfirmar" onClick="ModalEliminarArchivos(' + data.id_documento + ')"></div></td>';
                        registros += '</tr>';
                        i++;
                    });

                } else {
                    registros = '<tr><td colspan="4" style="text-align:center">No sse han subido documentos</td></tr>';
                }
                $("#tabladocument tbody").html(registros);
            } else {
                $("#tabladocument tbody").html('<tr><td colspan="3" style="text-align:center">¡No se encontraron documentos!</td></tr>');
            }
        },
    });
}
//
function ModalEliminarArchivos(codigo) {
    var Mensaje;
    Mensaje = "¿Está seguro de Eliminar este archivo?";

    $('.mensajeconfirm').html(Mensaje);
    document.formulario_documento.codi.value = codigo;
    $("#confirmar-ok").attr("onclick", "corfirmar()");
    $('#modalconfirmar').modal("show");

}
//
//
function corfirmar() {
    var codi = $("#codi").val();
    if ($.trim(codi) == "") {
        toastr.error("Por favor, ingrese el nombre de la empresa.");
        $("#codi").focus();
    }
    $('.desactivarC').fadeIn(500);
    $.ajax({
            url: "Sectores/Empresa/EliminarArchivos",
            type: "POST",
            data: {
                codi: codi,
            }
        })
        //fin funcion para confirmar estado
        .done(function(json) {
            $('.desactivarC').fadeOut(500);
            if (json.success == true) {
                ListarDocumento();
                toastr.success("Acción realizada exitosamente");
            } else {
                //toastr.success("Acción realizada exitosamente", "Señor de Usuarios");
                toastr.error("Request failed: " + json.mensaje);
            }
        })
        .fail(function(jqXHR, textStatus) {
            $('.desactivarC').fadeOut(500);
            toastr.error("Request failed: " + jqXHR.responseText);
        });
    $('#modalconfirmar').modal("hide");
}

function VerEmpresasPorRegistrar() {

    $.ajax({
        url: "Sectores/Empresa/VerEmpresasPorRegistrar",
        type: "POST",
        dataType: "JSON",
        success: function(json) {
            if (json.success == true) {

                $("#tbl_empresaregistro tbody").html('<tr><td colspan="3" class="center">Cargado...</td></tr>');
                registros = '';
                var i = 1;
                if (json.registros.length != 0) {
                    $.each(json.registros, function(key, data) {
                        registros += '<tr>';
                        registros += '<tr id="' + data.id_empresa + '" name="' + data.id_empresa + '">';
                        registros += '<td>' + i + '</td>';
                        registros += '<td>' + data.nit_empresa + '</td>';
                        registros += '<td>' + data.nombre_empresa + '</td>';
                        registros += '<td>' + data.correo_empresa + '</td>';
                        registros += '<td>' + data.telefono_empresa + '</td>';
                        registros += '<td>' + data.direccion_empresa + '</td>';
                        registros += '<td>' + data.fecha_creacion + '</td>';
                        registros += '<td><div class="btn btn-success btn-sm fa fa-plus" onClick="ModalCrearEmpresa(' + data.id_empresa + ')"></div> <div class="btn btn-sm btn-danger fa fa-trash-o" onClick="ModalEliminarEmpresa(' + data.id_empresa + ')"></div></td>';
                        registros += '</tr>';
                        i++;
                    });

                } else {
                    registros = '<tr><td colspan="8" style="text-align:center" class="center">Sin resultados</td></tr>';
                }
                $("#tbl_empresaregistro tbody").html(registros);
            } else {
                $("#tbl_empresaregistro tbody").html('<tr><td colspan="8" style="text-align:center">¡No hay elementos por registrar!</td></tr>');
            }
        },
    });
}

function ModalCrearEmpresa(datos) {
    $.ajax({
        url: "Sectores/Empresa/VerEmpresasPorRegistrar",
        type: "POST",
        dataType: "JSON",
        success: function(json) {
            if (json.success == true) {
                registros = '';
                if (json.registros.length != 0) {
                    $.each(json.registros, function(key, data) {
                        if (datos == data.id_empresa) {
                            $("#id_creacuenta").val(data.id_empresa);
                            $("#nit_creacuenta").val(data.nit_empresa);
                            $("#nombre_creacuenta").val(data.nombre_empresa);
                            $("#correo_creacuenta").val(data.correo_empresa);
                            $("#telefono_creacuenta").val(data.telefono_empresa);
                            $("#fecha_creacuenta").val(data.fecha_creacion);
                            $("#direccion_creacuenta").val(data.direccion_empresa);
                            $('#registrar-empresa').modal("show");
                        }

                    });

                }
            }
        },

    });

}

// function RegitrarUsuarioEmpresa() {
//     var regnombre_empresa = $("#regnombre_empresa").val();
//     var regnit_empresa = $("#regnit_empresa").val();
//     var regcorreo_empresa = $("#regcorreo_empresa").val();
//     var regtelefono_empresa = $("#regtelefono_empresa").val();
//     var tipovia = $("#regtipo_via").val();
//     var num1 = $("#regnumero_dir1").val();
//     var num2 = $("#regnumero_dir2").val();
//     var num3 = $("#regnumero_dir3").val();
//     var txtfecha = $("#txtfecha").val();
//     var direccion = $("#regdireccion_final").val();

//     $.ajax({
//         url: "Sectores/Empresa/RegistrarEmpresa",
//         type: "POST",
//         data: {
//             'regnit_empresa': regnit_empresa,
//             'regcorreo_empresa': regcorreo_empresa,
//             'regnombre_empresa': regnombre_empresa,
//             'regtelefono_empresa': regtelefono_empresa,
//             'regdireccion': direccion,
//             'txtfecha': txtfecha,
//         },
//         dataType: "JSON",
//         success: function(json) {
//             $(".desactivarC").fadeOut(500);
//             if (json.success == true) {
//                 $("#CrearEmpresa")[0].reset();
//                 toastr.success(json.mensaje);

//             } else {
//                 toastr.error(json.mensaje);
//             }
//         }
//     });
// }

function ModalEliminarEmpresa(id) {
    $("#ideliminar").val(id);
    console.log("Hola" + id);
    $("#modaleliminaremp").modal("show");
}

function eliminar() {
    var id_empresa = $("#ideliminar").val();
    $('.desactivarC').fadeIn(500);
    $.ajax({
            url: "Sectores/Empresa/EliminarEmp",
            type: "POST",
            data: {
                'idEmpresa': id_empresa
            }
        })
        //fin funcion para confirmar estado de los salones

    .done(function(json) {
            $('.desactivarC').fadeOut(500);
            if (json.success == true) {
                toastr.success("Acción realizada exitosamente", "Señor de Usuarios");

                VerEmpresasPorRegistrar();
            } else {
                toastr.error("Request failed: " + json.mensaje);
            }
        })
        .fail(function(jqXHR, textStatus) {
            $('.desactivarC').fadeOut(500);
            toastr.error("Request failed: " + jqXHR.responseText);
        });
    $("#modaleliminaremp").modal("hide");
}

function cambiarestado() {
    var id_empresa = $("#ideliminar").val();
    $('.desactivarC').fadeIn(500);
    $.ajax({
            url: "Sectores/Empresa/Cambiar",
            type: "POST",
            data: {
                'idEmpresa': id_empresa
            }
        })
        //fin funcion para confirmar estado de los salones

    .done(function(json) {
            $('.desactivarC').fadeOut(500);
            if (json.success == true) {
                toastr.success("Acción realizada exitosamente", "Señor de Usuarios");
                VerEmpresasPorRegistrar();
            } else {
                toastr.error("Request failed: " + json.mensaje);
            }
        })
        .fail(function(jqXHR, textStatus) {
            $('.desactivarC').fadeOut(500);
            toastr.error("Request failed: " + jqXHR.responseText);
        });
    $("#modaleliminaremp").modal("hide");
}

function DireccionEmpresa() {
    var tipovia = $("#tipo_via").val();
    var num1 = $("#numero_dir1").val();
    var let1 = $("#letra_dir1").val();
    var zona1 = $("#zona_dir1").val();
    var num2 = " # " + $("#numero_dir2").val();
    var let2 = $("#letra_dir2").val();
    var zona2 = $("#zona_dir2").val();
    var num3 = "-" + $("#numero_dir3").val();
    $("#direccion_final").val(tipovia + " " + num1 + let1 + " " + zona1 + num2 + let2 + zona2 + num3);
}

function DireccionEmpresa2() {
    var tipovia = $("#regtipo_via").val();
    var num1 = $("#regnumero_dir1").val();
    var let1 = $("#regletra_dir1").val();
    var zona1 = $("#regzona_dir1").val();
    var num2 = " # " + $("#regnumero_dir2").val();
    var let2 = $("#regletra_dir2").val();
    var zona2 = $("#regzona_dir2").val();
    var num3 = "-" + $("#regnumero_dir3").val();
    $("#regdireccion_final").val(tipovia + " " + num1 + let1 + " " + zona1 + num2 + let2 + zona2 + num3);
}

function EmpresaActual() {

    var nit_empresa = $("#nit_empresa").val();
    $.ajax({
        url: "Sectores/Empresa/EmpresaActual",
        type: "POST",
        dataType: "JSON",
        data: {
            'nit_empresabd': nit_empresa,
        },
        success: function(json) {
            if (json.success == true) {
                registros = Array;
                if (json.registros.length != 0) {
                    $.each(json.registros, function(key, data) {
                        $("#hola").val(data.direccion_empresa);
                        $("#id_sectorfk").val(data.sector_empresa);
                        $("#telefono_empresa").val(data.telefono_empresa);
                        $("#representante_empresa").val(data.representante_empresa);
                        $("#ciudad_empresa").val(data.municipio_empresa);
                        $("#departamentoe").val(data.departamento_empresa);
                        $("#direccion_final").val(data.direccion_empresa);
                        $("#personacontacto").val(data.persona_contacto);
                        $("#telefono_persona").val(data.telefono_persona);

                    });

                }
            }
        },
    });
    VerDocumentos(id);
}