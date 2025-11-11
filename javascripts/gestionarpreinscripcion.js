$(document).ready(function() {
    //mascar de entrada para los telefonos
    //$('[data-mask]').inputmask();
    //$('[data-toggle="tooltip"]').tooltip();

    
    // validarCargaFormulario();// no usar por ahora
    // ListarPreinscripcion();// no usar por ahora
    //listarTiposIdentidad();
    //listarAreas();
});

function abrirModalInscripcion(id_pre, primer_nombre, segundo_nombre, primer_apellido, segundo_apellido, id_cole, area, tipoIdentificacion, identificacion, celular, telefono, email, curso, programa){
    $("#txtRegistroNombreEstudiante").val(primer_nombre);
    $("#RegistroNombreEstudiante_2").val(segundo_nombre);
    $("#txtRegistroApellidoEstudiante").val(primer_apellido);
    $("#txtRegistroApellidoEstudiante_2").val(segundo_apellido);
    $("#txtRegistroColegio").val(id_cole);
    $("#txtRegistroTipoIdentificacion").val(tipoIdentificacion);
    $("#txtRegistroIdentificacion").val(identificacion);
    $("#txtRegistroCelular").val(celular);
    $("#txtRegistroTelefono").val(telefono);
    $("#txtRegistroEmail").val(email);
    $("#txtRegistroConfirmarEmail").val(email);
    $("#txtRegistroNivel").val(curso);
    if(programa != "INDEFINIDO"){
        $("#programa_interes").html(`
            <div class="alert alert-warning input-item col-md-8 col-xs-12" role="alert">
                El estudiante tiene interes en ${programa}
            </div>
        `);
        $("#programa_interes").show();
    } else {
        $("#programa_interes").hide();
    }
    $(".select2").trigger("change");
    $("#txtRegistroEstadoCivil").val("SOLTERO(A)");
    $("#txtRegistroDiscapacidad").val("Ninguna");
    $("#txtRegistroMulticultura").val("Ninguno");
    $("#txtRegistroTipoSangre").val("RH O+");
    $("#txtRegistroHijos").val("0");
    $("#txtRegistroEstrato").val("1");
    $("#txtRegistroTransporte").val("Transporte Público");
    $("#txtRegistroZona").val("Urbana");
    $("#txtRegistroOcupacion").val("Desempleado");
    $("#txtRegistroTipoDocumento").val("Cedula Ciudadania");
    $("#txtRegistroGeneroAcudiente").val("Femenino");
    $("#txtRegistroParentescoAcudiente").val("Madre");
    $("#txtRegistroOrigen").trigger("change");
    $(".desactivarC").fadeIn(500);
    $("#NuevaInscripcion").show();
    $("#contenedor").hide();
    $(".desactivarC").fadeOut(500);
}

function eliminarPreinscripcion(sujeto){
    swal({
        title: '¿Estas seguro de eliminar este registro?',
        text: "La acción a realizar es irreversible. ¡Cuidado!",
        icon: 'warning',
        buttons: true,
        dangerMode: true,
        buttons: ["Cancelar", "Eliminar"],
    }).then((willDelete) => {
        if (willDelete) {
            $.ajax({
                url: "Oliver/Preinscripcion/eliminarPreinscripcion", 
                type: "POST",
                data: { 
                    'id_preinscripcion': sujeto 
                },
                dataType: "JSON",
                success: function(json) {
                    if(json.success){
                        swal(json.mensaje, {
                            icon: "success",
                        }).then(()=>{
                            let filtro = $("#tbl_preinscripcion_filter label input").val();
                            $("#colegios_pre").trigger("change");
                            setTimeout(()=>{
                                $("#tbl_preinscripcion_filter label input").val(filtro);
                                $("#tbl_preinscripcion").DataTable().search(filtro).draw();
                            },500);
                            //$("#tbl_preinscripcion_filter label input").val("jose");
                            //$("#tbl_preinscripcion").DataTable().search("jose").draw();
                        });
                    } else {
                        swal(json.mensaje, {
                            icon: "error",
                        });
                    }
                }
            });
            
        } else {
            swal("Cancelaste la acción, tu registro no se eliminó.");
        }
    });
}

$("#colegios_pre").change(()=>{
    $(".desactivarC").fadeIn(500);
    let colegios_pre = $("#colegios_pre").val();
    setTimeout(() => {
        if(colegios_pre == ''){
            let url__ = "Oliver/Preinscripcion/ListarPreinscripcion";
            $('#tbl_preinscripcion').DataTable().ajax.url(url__).load();
            $(".desactivarC").fadeOut(6000);
        } else {
            let url__ = "Oliver/Preinscripcion/ListarPreinscripcionEspecifico?cole=" + colegios_pre;
            $('#tbl_preinscripcion').DataTable().ajax.url(url__).load();
            $(".desactivarC").fadeOut(2000);
        }
    }, 100);
    
});

function listarAreas(){
    $.ajax({
        url: "Oliver/Preinscripcion/listarAreas", 
        type: "POST",
        //data: { 'hi':'hola' },
        dataType: "JSON",
        success: function(json) {
            var areas = '';
            for (var i = 0; i < json.length; i++) {
                let element = json[i];
                areas += '<div class="input-item col-xs-12 col-md-6">';
                areas += '<label class="camelCase">';
                areas += '<input type="radio" name="txtRegistroArea" id="txtRegistroArea" value="' + element.id_area + '">';
                areas += ' ' + element.nombre_area;
                areas += '</label>';
                areas += '</div>';
            }
            areas += '<div class="input-item col-xs-12 col-md-12">'
            areas += '<hr>'
            areas += '<span class="help-block text-justify">'
            areas += 'Con los datos suministrados, autorizo brindar información del <b>instituto Centro de Sistemas SAS</b>, quien se encuentra legitimada para administrar y tratar la información correspondiente a mis datos; según la política de tratmiento de información y protección de datos personales <b>(Ley 1581 de 2012 y el decreto 1377 de 2013)</b>. Autorizo el uso de mi voz. imágenes y testimonios para la divulgación y promoción de la oferta académica.'
            areas += '</span>'
            areas += '</div>'
            document.getElementById("areasEstudio").innerHTML = areas;
            //$("#RegistroTipoIdentificacion").html(options);
        }
    });
}

function listarTiposIdentidad(){
    $.ajax({
        url: "Oliver/Preinscripcion/listarTiposIdentidad", 
        type: "POST",
        //data: { 'hi':'hola' },
        dataType: "JSON",
        success: function(json) {
            var options = '<option value="">Seleccione tipo de identificación</option>';
            for (var i = 0; i < json.length; i++) {
                let element = json[i];
                options += '<option value="' + element.cod +'">' + element.nombre + '</option>';
            }
            document.getElementById("RegistroTipoIdentificacion").innerHTML = options;
            //$("#RegistroTipoIdentificacion").html(options);
        }
    });
}

//validar entrada de identidad solo numeros
$('#txtRegistroIdentificacion').keyup(function() {
    //this.value = (this.value + '').replace(/[^0-9]/g, '');
});

/**/$("#txtRegistroIdentificacion").blur(function() {
    var txtRegistroAsesor = $("#txtRegistroAsesor").val();
    $.ajax({
        url: "Oliver/Preinscripcion/BusquedaAsesorPreinscripcion",
        type: "POST",
        data: { 'txtRegistroAsesor': txtRegistroAsesor },
        dataType: "JSON",
        success: function(json) {
            if (json.success == true) {
                $("#txtEmailAsesor").val(json.email_asesor);
                $("#txtNombreAsesor").val(json.nombreAsesor);
                $("#txtEstado").val(json.estado);
            }
        }
    })
});
    
//funcion para validar si un estudainte ya se encuentra registrado en la base de datos
$("#txtRegistroIdentificacion").change(function() {
    var txtRegistroIdentificacion = $("#txtRegistroIdentificacion").val();
    if (txtRegistroIdentificacion.length > 0) {
        $.ajax({
            url: "Oliver/Preinscripcion/BuscarPreinscripcionMedioAsesor",
            type: "POST",
            data: { 'txtRegistroIdentificacion': txtRegistroIdentificacion },
            dataType: "JSON",
            success: function(json) {
                if (json.success == true) {
                    swal({
                        title: "Información",
                        text: "No de identificación corresponde a" + " " + json.nombre_estudiante + " " + ", se encuentra registrado(a) en nuestra base de datos" + " " + "Conoció la información de interés por medio del asesor" + " " + json.nombre_actividad, // + "¿Esta insteresado(a) en ser contactado para recibir información en un nuevo programa?",
                        icon: "warning",
                        closeOnClickOutside: false,
                        closeOnEsc: false,
                        allowOutsideClick: false,
                        //buttons: ['No', 'Si'],
                        //button: ['OK'],
                        dangerMode: true,
                    }).then(function(isConfirm) {
                        $("#txtRegistroIdentificacion").val("");
                        $("#RegistroTipoIdentificacion").val("");
                        $("#RegistroTipoIdentificacion").focus();
                        /*if (isConfirm) {
                            $("#txtRegistroTipoIdentificacion").focus();
                        } else {
                            $("#Registrar-Inscripcion")[0].reset();
                            $("#txtRegistroIdentificacion").focus();
                        }*/
                    });
                } else {
                    $.ajax({
                        url: "Oliver/Preinscripcion/BuscarPreinscripcionMedioInterno",
                        type: "POST",
                        data: { 'txtRegistroIdentificacion': txtRegistroIdentificacion },
                        dataType: "JSON",
                        success: function(json) {
                            if (json.success == true) {
                                swal({
                                    title: "Información",
                                    text: "No de identificación corresponde a" + " " + json.nombre_estudiante + " " + ", se encuentra registrado(a) en nuestra base de datos" + " " + "Conoció la información de interés por medio de entrada" + " " + json.nombre_actividad + "¿Esta insteresado(a) en ser contactado para recibir información en un nuevo programa?",
                                    icon: "warning",
                                    closeOnClickOutside: false,
                                    closeOnEsc: false,
                                    allowOutsideClick: false,
                                    dangerMode: true,
                                    buttons: ['No', 'Si'],
                                }).then(function(isConfirm) {
                                    if (isConfirm) {
                                        $("#txtRegistroTipoIdentificacion").focus();
                                    } else {
                                        $("#Registrar-Inscripcion")[0].reset();
                                        $("#txtRegistroIdentificacion").focus();
                                    }
                                });
                            } else {
                                toastr.success(json.mensaje);
                            }
                        }
                    });
                }
            }
        })
    }
})

//funcion validar asesor al cargar el formulario
function validarCargaFormulario() {
    var txtRegistroAsesor = $("#txtRegistroAsesor").val();
    $.ajax({
        url: "Maggi/Entrada/BuscarAsesor",
        type: "POST",
        data: { 'txtRegistroAsesor': txtRegistroAsesor },
        dataType: "JSON",
        success: function(json) {
            if (json.success == true) {
                var estado = json.estado_medio;
                if (estado === 'off') {
                    $('div *').prop('disabled', true);
                    swal({
                        title: "Error!",
                        text: "Hemos detectado que el link al cual intentas realizar la inscripción se encuentra deshabilitado, debes comunicarte con el asesor para proporsionarle un nuevo link de inscripción, por lo pronto serás dirigido a nuestra pagina principal para conocer más sobre nuestras ofertas educativas",
                        type: "Error",
                        timer: 10000,
                        showConfirmButton: false,
                        closeOnClickOutside: false,
                        closeOnEsc: false,
                        allowOutsideClick: false,
                        dangerMode: true,
                    }, function() {
                        window.location = "https://www.scv.edu.co";
                    });
                } else {
                    CargarImagen();
                }
            }
        }
    })
}

function CargarImagen() {
    $("#ModalImagen").modal("show");
}

function CargarObservacion(id) {
    $("#id_pre").val(id);
    ConsultaObservacion(id);
    $("#ModalObservacion").modal("show");
}

function CargarModalEnviarEmail(id) {
    $("#txtidpreinscripcion").val(id);
    $("#ModalEnviarEmailAsesor").modal("show");
}

//función para la actualizacion de la informacion del estudiante
function Enviardatos() {
    // origenEstudiante
    // txtRegistroAsesor
    var RegistroTipoIdentificacion = $("#RegistroTipoIdentificacion").val();
    var txtRegistroIdentificacion = $.trim($("#txtRegistroIdentificacion").val());
    var primer_nombre = $.trim($("#txtRegistroNombreEstudiante_1").val());
    var segundo_nombre = $.trim($("#txtRegistroNombreEstudiante_2").val());
    var primer_apellido = $.trim($("#txtRegistroNombreEstudiante_3").val());
    var segundo_apellido = $.trim($("#txtRegistroNombreEstudiante_4").val());
    var txtRegistroCelular = $.trim($("#txtRegistroCelular").val());
    var txtRegistroTelefono = $.trim($("#txtRegistroTelefono").val());
    var txtRegistroArea = $('input:radio[name=txtRegistroArea]:checked').val();
    var colegio_estudiante = $("#origenEstudiante").val();
    var encargado_visita = $("#txtRegistroAsesor").val();
    var txtRegistroEmail =$.trim($("#txtRegistroEmail").val());
    
    if (RegistroTipoIdentificacion == '') {
        toastr.error("Indique su tipo identificación.");
        $("#RegistroTipoIdentificacion").focus();

    } else if (txtRegistroIdentificacion == '') {
        toastr.error("Ingrese identificación.");
        $("#txtRegistroIdentificacion").focus();

    } else if (primer_nombre == '') {
        toastr.error("Ingrese primer nombre.");
        $("#txtRegistroNombreEstudiante_1").focus();

    } else if (primer_apellido == '') {
        toastr.error("Ingrese primer apellido.");
        $("#txtRegistroNombreEstudiante_3").focus();
        
    } else {
        if(txtRegistroArea == undefined){
            txtRegistroArea = '5';
        }
        if(txtRegistroCelular == ''){
            txtRegistroCelular = '0000000000';
        }
        if(txtRegistroTelefono == ''){
            txtRegistroTelefono = '0000000';
        }
        let data= {
                'RegistroTipoIdentificacion': RegistroTipoIdentificacion,
                'txtRegistroIdentificacion': txtRegistroIdentificacion,
                'primer_nombre': primer_nombre,
                'segundo_nombre': segundo_nombre,
                'primer_apellido': primer_apellido,
                'segundo_apellido': segundo_apellido,
                'txtRegistroCelular': txtRegistroCelular,
                'txtRegistroTelefono': txtRegistroTelefono,
                'colegio_estudiante': colegio_estudiante,
                'txtRegistroEmail':txtRegistroEmail,
                'txtRegistroArea': txtRegistroArea,
                'encargado_visita': encargado_visita
            }
            console.log(data);
        /*
        $.ajax({
            url: "Oliver/Preinscripcion/Enviardatos",
            type: "POST",
            data: {
                'RegistroTipoIdentificacion': RegistroTipoIdentificacion,
                'txtRegistroIdentificacion': txtRegistroIdentificacion,
                'primer_nombre': primer_nombre,
                'segundo_nombre': segundo_nombre,
                'primer_apellido': primer_apellido,
                'segundo_apellido': segundo_apellido,
                'txtRegistroCelular': txtRegistroCelular,
                'txtRegistroTelefono': txtRegistroTelefono,
                'txtRegistroMedio': txtRegistroMedio,
                'txtRegistroEmail':txtRegistroEmail,
                'txtRegistroArea': txtRegistroArea
            },
            dataType: "JSON",
            success: function(json) {
                $('#Btnenviar').attr('disabled', 'disabled');
                if (json.success == true) {
                    mensaje("Información", json.mensaje, "success");
                    $("#Registrar-Inscripcion")[0].reset();
                    $('#Btnenviar').removeAttr('disabled');
                } else {
                    mensaje("¡Advertencia!", json.mensaje, "warning");
                }
            }
        });
        */
    }
}


//funcion para listar los estudiantes inscritos
function ListarPreinscripcion() {
    $('#tbl_preinscripcion').dataTable({
        ajax: "Oliver/Preinscripcion/ListarPreinscripcion",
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
        "aLengthMenu": [
            [10, 20, 30, 40, -1],
            [10, 20, 30, 40, "Todos"] // change per page values here
        ],
        //responsive: true,
        dom: 'lBfrtip',
        buttons: [{
                extend: 'excelHtml5',
                text: '<i class="fa fa-file-excel-o"></i>',
                titleAttr: 'Exportar Excel',
                className: 'btn btn-success',
            },
            {
                extend: 'csvHtml5',
                text: '<i class="fa fa-file-o"></i>',
                titleAttr: 'Exportar csv',
                className: 'btn btn-info',
            }
        ],
        "columns": [ //agregar configuraciones a cada una de las columnas de las tablas
            {}, //column 1
            { "class": "center", "orderable": true }, //column 2
            { "class": "center", "orderable": true }, //column 3
            { "class": "center", "orderable": true }, //column 4
            { "class": "center", "orderable": true }, //column 5
            { "class": "center", "orderable": true }, //column 6
            { "class": "center", "orderable": true }, //column 7
            { "class": "center", "orderable": false }, //column 8
            { "class": "center", "orderable": true }, //column 9
            { "class": "center", "orderable": true }, //column 10
            { "class": "center", "orderable": true }, //column 11
            { "class": "center", "orderable": true }, //column 12
            { "class": "center", "orderable": false }, //column 13
        ],
        initComplete: function(oSettings, json) {
            // $('[data-rel="tooltip"]').tooltip(); 
        },
        "iDisplayLength": 10,
    });
}

//funcion para consultar las observaciones del asesores
function ConsultaObservacion(id) {
    var id_pre = $("#id_pre").val();
    var id = id_pre;
    $.ajax({
        url: "Roblox/InscripcionesAsesor/ConsultaObservacion",
        type: "POST",
        data: { 'id_pre': id_pre, },
        dataType: "JSON",
        success: function(json) {
            if (json.success == true) {
                $("#tbl_observacion tbody").html('<tr><td colspan="4" class="center">Cargado...</td></tr>');
                lista = '';
                estado = '';
                var i = 1;

                if (json.lista.length != 0) {
                    $.each(json.lista, function(key, data) {
                        lista += '<tr>';
                        lista += '<td>' + i + '</td>';
                        lista += '<td>' + data.observacion + '</td>';
                        lista += '<td>' + data.fecha_obs + '</td>';
                        lista += '<td>' + data.nombres_usuario + '</td>';
                        lista += '</tr>';
                        i++;
                    });
                } else {
                    lista = '<tr><td colspan="4" class="center">Sin resultados</td></tr>';
                }
                $("#tbl_observacion tbody").html(lista);
            } else {
                $("#tbl_observacion tbody").html('<tr><td colspan="4" style="text-align:center">¡No se encontraron registros!</td></tr>');
            }
        },
    });
}

//funcion para el envio de recordatorio de seguimiento para el intersado
function EnviarEmailAsesor() {
    var txtidpreinscripcion = $("#txtidpreinscripcion").val();
    $(".desactivarC").fadeIn(500);
    $.ajax({
        url: "Oliver/Preinscripcion/EnviarEmailAsesor",
        type: "POST",
        data: { 
            txtidpreinscripcion: txtidpreinscripcion
        },
        dataType: "JSON",
        success: function(json) {
            if (json.success == true) {
                toastr.success(json.mensaje);
                $("#ModalEnviarEmailAsesor").modal("hide");
            } else {
                mensaje("¡Advertencia!", json.mensaje, "error");
            }
            $(".desactivarC").fadeOut(500);
        }
    });
}