$(document).ready(function() {
    combobox('txtRegistroTipoIdentificacion', 'Marge/Inscripcion/CargarIdentidad', 'Seleccione Tipo..');
    combobox('txtRegistroSede', 'Apu/Modulos/CargarSedes', 'Seleccione una sede...');
    combobox('txtRegistroEps', 'Marge/Inscripcion/CargarEps', 'Seleccione Eps..');
    combobox('txtEeps', 'Marge/Inscripcion/CargarEps', );
    combobox('txtRegistroColegio', 'Marge/Inscripcion/CargarColegio', 'Seleccione Colegio...');
    combobox('txtEcolegio', 'Marge/Inscripcion/CargarColegio', 'Seleccione Colegio...');
    combobox('txtEtipoidentificacion', 'Marge/Inscripcion/CargarTipoIdentificacion', 'Seleccione Tipo..');
    combobox('txtREtipoidentificacion', 'Marge/Inscripcion/CargarTipoIdentificacion', 'Seleccione Tipo..');
    combobox('txtERegistroSede', 'Apu/Modulos/CargarSedes', 'Seleccione una sede...');
    combobox('txtREcolegio', 'Marge/Inscripcion/CargarColegio', 'Seleccione Colegio...');
    combobox('txtREeps', 'Marge/Inscripcion/CargarEps', );
    combobox('txtREsede', 'Apu/Modulos/CargarSedes', 'Seleccione una sede...');
    combobox('txtREperiodo', 'Marge/Inscripcion/CargarPeriodo', 'Seleccione...');
    combobox('txtREprograma', 'Marge/Inscripcion/CargarTodosProgramas', 'Seleccione...');
    combobox('txtREhorario', 'Marge/Inscripcion/CargarHorario', 'Seleccione...');
    combobox('txtnuevotipoidentidad', 'Marge/Inscripcion/CargarTipoIdentificacion', 'Seleccione Tipo..');





    ContarRegistros();
    ///buscar el perfil de estudiantes
    $.ajax({
        url: "LibiaBrito/Perfiles/CargarPerfilEstudiante",
        success: function(json) {
            $("·desactivarC").fadeOut(500);
            if (json.success == true) {
                $("#txtRegistroPerfil").val(json.CodigoPerfil);

            }
        }
    });

    //cargar lista de estudiantes

    ListarInscritos();
    ListarEliminados();
    listarDocumentosPendientes();

    $('[data-toggle="tooltip"]').tooltip();

    //compos de los modales para agregar eps y colegios

    $("#neps").val("");
    $("#ncolegio").val();

    //mascar de entrada para los telefonos
    $('[data-mask]').inputmask();

    $('.select2').select2();
    // select2 para las listas desplegables

    // funcion para seleccionar el modo de pago en la vista de inscripcion
    $("#RmodoPago").change(function() {
        var RmodoPago = $("#RmodoPago").val();
        combobox('RentidadFinanciacion', 'Marge/Inscripcion/CargarEntidadPorModoPago?RmodoPago=' + RmodoPago, 'Seleccione entidad financiacion...');
    });

    //funcion para seleccionar la entidad de finaciacion en la vista de inscripcion
    $("#RentidadFinanciacion").change(function() {
        var periodo = $("#Cperiodo").val();
        var sede = $("#Csede").val();
        var programa = $("#Cprograma").val();
        var horario = $("#Chorario").val();
        combobox('Rcurso', 'Marge/Inscripcion/CargarCursosInscripcion?periodos=' + periodo + '&sedes=' + sede + '&programas=' + programa + '&horarios=' + horario, 'Seleccione curso');
    });

    //funcion para seleccionar la induccion 
    $("#Rcurso").change(function() {
        var periodos = $("#Cperiodo").val();
        combobox('Rinduccion', 'Marge/Inscripcion/CargarInduccion?periodosmatricula=' + periodos, 'seleccione...');
    });

    //funcion para cargar los periodos academicos en la vista de inscripcion
    $("#txtRegistroPeriodo").change(function() {
        var sedes = $("#txtRegistroSede").val();
        var periodos = $("#txtRegistroPeriodo").val();
        combobox('txtRegistroPrograma', 'Marge/Inscripcion/CargarProgramasOferta?sedes=' + sedes + '&periodos=' + periodos, 'Seleccione un programa...');
    });

    //funcion para cargar los periodos en la ediciond e la informacion de inscripcion

    //funcion para cargar los programas en la vista de inscripcion
    $("#txtRegistroPrograma").change(function() {
        var sede = $("#txtRegistroSede").val();
        var periodo = $("#txtRegistroPeriodo").val();
        var programa = $("#txtRegistroPrograma").val();
        var identificacion = $("#txtRegistroIdentificacion").val();

        $.ajax({
            url: "Marge/Inscripcion/ValidarInscripcionPrograma",
            type: "POST",
            data: { 'txtRegistroIdentificacion': identificacion, 'txtRegistroPrograma': programa },
            dataType: "JSON",
            success: function(json) {
                if (json.success == true) {
                    mensaje("¡Advertencia!", json.mensaje, "warning");
                    $("#txtRegistroPrograma").val('');
                    $("#txtRegistroPrograma").focus();

                } else {
                    combobox('txtRegistroHorario', 'Marge/Inscripcion/CargarHorariosOferta?sedes=' + sede + '&periodos=' + periodo + '&programas=' + programa, 'Seleccione...');
                }
            }
        });

    });

    //funcion para cargar los origenes de entrada en la vista de einscripcion
    $("#txtRegistroOrigen").change(function() {
        var origen = $("#txtRegistroOrigen").val();
        if ($.trim(origen) == 'ASESOR') {
            combobox('txtRegistroMedio', 'Marge/Inscripcion/CargarMedioEntradaAsesor', 'Seleccione un medio entrada...');
        } else if ($.trim(origen) == 'INTERNO') {
            combobox('txtRegistroMedio', 'Marge/Inscripcion/CargarMedioEntradaInterno', 'Seleccione un medio entrada...');
        }
    });

    //funcion para cargar los horarios en la vista de inscripcion
    $("#txtRegistroHorario").change(function() {
        var sedeConvenio = $("#txtRegistroSede").val();
        var programaConvenio = $("#txtRegistroPrograma").val();
        combobox('txtRegistroConvenio', 'Marge/Inscripcion/CargarConvenios?sedesConvenio=' + sedeConvenio + '&programasConvenio=' + programaConvenio, 'Seleccione...');
    });

    $("#op1").click(function() {
        ListarInscritos();
    });

    //buscador sencillo
    $('#filtrar').keyup(function() {
        var rex = new RegExp($(this).val(), 'i');
        $('.buscar tr').hide();
        $('.buscar tr').filter(function() {
            return rex.test($(this).text());
        }).show();

    });

    $('#filtrarE').keyup(function() {
        var rex = new RegExp($(this).val(), 'i');
        $('.buscar tr').hide();
        $('.buscar tr').filter(function() {
            return rex.test($(this).text());
        }).show();
    });

    $('#filtrarP').keyup(function() {
        var rex = new RegExp($(this).val(), 'i');
        $('.buscar tr').hide();
        $('.buscar tr').filter(function() {
            return rex.test($(this).text());
        }).show();
    });

    //cargar peridos academicos segun la fecha actual para la inscripcion del estudainte
    $("#txtRegistroSede").change(function() {
        var sede = $("#txtRegistroSede").val();
        var fecha = new Date();
        var anio = fecha.getFullYear();
        var mesel = fecha.getMonth() + 2;
        year = anio.toString().substr(-2);

        if (mesel < 10) {
            var mes = '0' + mesel;
        } else {
            var mes = mesel;
        }

        var mesperiodo = year + '-' + mes;
        combobox('txtRegistroPeriodo', 'Marge/Inscripcion/CargarPeriodosOferta?sedes=' + sede + '&periodos=' + mesperiodo, 'Seleccione...');
    });

    //***************************************************************************************************

    //funcion para validar si un estudainte ya se encuentra registrado en la base de datos
    $("#txtRegistroIdentificacion").change(function() {
        var txtRegistroIdentificacion = $("#txtRegistroIdentificacion").val();
        var swemail = $("#swemail").val();
        if (txtRegistroIdentificacion.length > 0) {
            $.ajax({
                url: "Marge/Inscripcion/BuscarInfoEstudiantes",
                type: "POST",
                data: { 'txtRegistroIdentificacion': txtRegistroIdentificacion },
                dataType: "JSON",
                success: function(json) {
                    if (json.success == true) {

                        swal({
                            title: "Información",
                            text: "Estudiante" + " " + json.nombre_estudiante + " " + json.apellido_estudiante + " " + ", se encuentra registrado(a) en nuestra base de datos, ¿Desea realizar una nueva Inscripcion?",
                            icon: "success",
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
                                $("#swemail").val('1') //1 valor estaudiante antiguo
                                $("#txtRegistroNombreEstudiante").val(json.nombre_estudiante);
                                $("#txtRegistroApellidoEstudiante").val(json.apellido_estudiante);
                                $("#txtRegistroEmail").val(json.email_estudiante);
                                $("#txtRegistroConfirmarEmail").val(json.email_estudiante);
                                $("#txtRegistroTipoIdentificacion").val(json.tipo_identidad);
                                $("#txtRegistroCelular").val(json.celular_estudiante);
                                $("#txtRegistroTelefono").val(json.telefono_estudiante);
                                $("#txtRegistroBarrio").val(json.barrio_estudiante);
                                $("#txtRegistroFechaNacimiento").val(json.fechanacimiento);
                                $("#txtRegistroDireccion").val(json.direccion_estudiante);
                                $("#txtRegistroCiudad").val(json.ciudad_estudiante);
                                $("#txtRegistroColegio").val(json.id_colegiofk);
                                $("#txtRegistroEmail").val(json.email_estudiante);
                                $("#txtRegistroConfirmarEmail").val(json.email_estudiante);
                                $("#txtRegistroNivel").val(json.nivel_academico);
                                $("#txtRegistroGraduado").val(json.graduado);
                                $("#txtRegistroUltimoA").val(json.ultimoanio);
                                $("#txtRegistroUltimoNivel").val(json.ultimo_nivel_aprobado);
                                $("#txtRegistroEstadoCivil").val(json.estado_civil);
                                $("#txtRegistroDiscapacidad").val(json.discapacidad);
                                $("#txtRegistroMulticultura").val(json.multicultura);
                                $("#txtRegistroTipoSangre").val(json.tipo_sangre);
                                $("#txtRegistroHijos").val(json.numero_hijo);
                                $("#txtRegistroEstrato").val(json.estrato);
                                $("#txtRegistroTransporte").val(json.transporte);
                                $("#txtregistroZona").val(json.zona);
                                $("#txtRegistroOcupacion").val(json.ocupacion);
                                $("#txtRegistroEps").val(json.eps);
                            } else {
                                $("#Registrar-Inscripcion")[0].reset();
                                $("#txtRegistroIdentificacion").focus();
                            }
                        });

                    } else {
                        $("#swemail").val('2') //1 valor estudiante nuevo
                        toastr.success(json.mensaje);
                    }
                }
            });
        }
    });

    /***** confirmar email ****************/

    $("#txtRegistroConfirmarEmail").blur(function() {
        var email1 = $("#txtRegistroEmail").val();
        var email2 = $("#txtRegistroConfirmarEmail").val();
        var mail = /^(([^<>()[\]\.,;:\s@\"]+(\.[^<>()[\]\.,;:\s@\"]+)*)|(\".+\"))@(([^<>()[\]\.,;:\s@\"]+\.)+[^<>()[\]\.,;:\s@\"]{2,})$/i;

        if (email1.length != 0 && email2.length != 0) {

            if (!mail.test($.trim(email1))) {
                toastr.error("Ingrese un correo electrónico valido");
                $("#txtRegistroEmail").focus();
            } else if (!mail.test($.trim(email2))) {
                toastr.error("Ingrese un correo electrónico valido");
                $("#txtRegistroConfirmarEmail").focus();

            } else if ($.trim(email1) == $.trim(email2)) {
                toastr.success("¡Confirmación es validad!");
                $("#txtRegistroCelular").focus();
            } else {
                mensaje("¡Advertencia!", "¡La confirmación del email no es correcta!", "warning");
                $("#txtRegistroConfirmarEmail").val('');
                $("#txtRegistroConfirmarEmail").focus();
            }
        }
    });

    ////**************validar email único en las inscripciones **********///

    $("#txtRegistroEmail").blur(function() {
        var mail = /^(([^<>()[\]\.,;:\s@\"]+(\.[^<>()[\]\.,;:\s@\"]+)*)|(\".+\"))@(([^<>()[\]\.,;:\s@\"]+\.)+[^<>()[\]\.,;:\s@\"]{2,})$/i;
        var txtRegistroEmail = $("#txtRegistroEmail").val();

        if (txtRegistroEmail.length != 0) {
            if (!mail.test($.trim(txtRegistroEmail))) {
                toastr.error("Ingrese un correo electrónico valido");
                $("#txtRegistroEmail").focus();

            } else {

                $.ajax({
                    url: "Marge/Inscripcion/ValidarEmailEstudiante",
                    type: "POST",
                    data: { 'txtRegistroEmail': txtRegistroEmail },
                    dataType: "JSON",
                    success: function(json) {
                        if (json.success == true) {
                            mensaje("¡Advertencia!", json.mensaje, "warning");
                            $("#txtRegistroEmail").val('');
                            $("#txtRegistroEmail").focus();

                        } else {

                            toastr.success(json.mensaje);
                            $("#txtRegistroConfirmarEmail").focus();
                        }
                    }
                });
            }
        }
    });



    //funcion cargar programas para edición de insrcipciones 
    $("#txtERegistroPeriodo").change(function() {
        var sedes = $("#txtERegistroSede").val();
        var periodos = $("#txtERegistroPeriodo").val();

        combobox('txtERegistroPrograma', 'Marge/Inscripcion/CargarProgramasOferta?sedes=' + sedes + '&periodos=' + periodos, 'Seleccione un programa...');
        $("#txtERegistroHorario").val('');
        $("#txtERegistroPrograma").val('');
        $("#txtERegistroConvenio").val('');
    });


    ///funcion parca cargar periodo oferta para realizar cambios

    $("#txtERegistroSede").change(function() {
        var sede = $("#txtERegistroSede").val();
        combobox('txtERegistroPeriodo', 'Marge/Inscripcion/CargarPeriodosOferta?sedes=' + sede, 'Seleccione...');
        $("#txtERegistroPrograma").val('');
        $("#txtERegistroHorario").val('');
        $("#txtERegistroConvenio").val('');

    });


    //funcion para cargar los horarios para edicion de inscripciones
    $("#txtERegistroPrograma").change(function() {
        var sede = $("#txtERegistroSede").val();
        var periodo = $("#txtERegistroPeriodo").val();
        var programa = $("#txtERegistroPrograma").val();
        combobox('txtERegistroHorario', 'Marge/Inscripcion/CargarHorariosOferta?sedes=' + sede + '&periodos=' + periodo + '&programas=' + programa, 'Seleccione...');
    });


    //funcion para cargar los horarios para edicion de inscripciones
    $("#txtERegistroHorario").change(function() {
        var sede = $("#txtERegistroSede").val();
        var programa = $("#txtERegistroPrograma").val();
        combobox('txtERegistroConvenio', 'Marge/Inscripcion/CargarConvenios?sedes=' + sede + '&programas=' + programa, 'Seleccione...');

    });




}); // cierre del document

//funcion para listar los estudiantes inscritos
function ListarInscritos() {
    $('#tbl_inscritos').dataTable().fnDestroy();
    $('#tbl_inscritos').dataTable({
        ajax: "Marge/Inscripcion/ListarInscritos",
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

        responsive: true,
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
            { "class": "center", "orderable": false }, //column 3
            { "class": "center", "orderable": false }, //column 4
            { "class": "center", "orderable": false }, //column 5
            { "class": "center", "orderable": false }, //column 6
            { "class": "center", "orderable": false }, //column 7
            { "class": "center", "orderable": false }, //column 8
            { "class": "center", "orderable": false }, //column 9
            //    { "class": "center", "orderable": false }, //column 10

        ],
        initComplete: function(oSettings, json) {
            // $('[data-rel="tooltip"]').tooltip(); 
        },
        "iDisplayLength": 10,
    });
}


//funcion para listar los estudiantes inscritos
function ListarEliminados() {
    $('#tbl_eliminados').dataTable().fnDestroy();
    $('#tbl_eliminados').dataTable({
        ajax: "Marge/Inscripcion/ListarEliminados",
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

        responsive: true,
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
            { "class": "center", "orderable": false }, //column 3
            { "class": "center", "orderable": false }, //column 4
            { "class": "center", "orderable": false }, //column 5
            { "class": "center", "orderable": false }, //column 6
            { "class": "center", "orderable": false }, //column 7
            { "class": "center", "orderable": false }, //column 8
            { "class": "center", "orderable": false }, //column 9
            { "class": "center", "orderable": false }, //column 10

        ],
        initComplete: function(oSettings, json) {
            // $('[data-rel="tooltip"]').tooltip(); 
        },
        "iDisplayLength": 10,
    });
}

//listar documentos pendientes
function listarDocumentosPendientes() {
    $('#tbl_pendientes').dataTable().fnDestroy();
    $('#tbl_pendientes').dataTable({
        ajax: "Marge/Inscripcion/listarDocumentosPendientes",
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

        responsive: true,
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
            { "class": "center", "orderable": false }, //column 3
            { "class": "center", "orderable": false }, //column 4
            { "class": "center", "orderable": false }, //column 5
            { "class": "center", "orderable": false }, //column 6
            { "class": "center", "orderable": false }, //column 7
            { "class": "center", "orderable": false }, //column 8
            { "class": "center", "orderable": false }, //column 9
            { "class": "center", "orderable": false }, //column 10
            { "class": "center", "orderable": false }, //column 11


        ],
        initComplete: function(oSettings, json) {
            // $('[data-rel="tooltip"]').tooltip(); 
        },
        "iDisplayLength": 10,
    });
}



//funcion cargar modal de convenios
function CargarCambiarConvenio(id_inscripcion, identidad, nombre, apellido, periodo, sede, horario, programa, id_programa, id_sede, id_periodo, descripcion_convenio, des_convenio) {
    $("#txtEidinscripcion").val(id_inscripcion);
    $("#txtEidentidad").html(identidad);
    $("#txtEnombres").html(nombre + ' ' + apellido);
    $("#txtEperiodo").html(periodo);
    $("#txtEsede").html(sede);
    $("#txtEhorario").html(horario);
    $("#txtEprograma").html(programa);
    $("#txtCEidentidad").html(identidad);
    $("#txtCEnombres").html(nombre + ' ' + apellido);
    $("#txtCEperiodo").html(periodo);
    $("#txtCEsede").html(sede);
    $("#txtCEhorario").html(horario);
    $("#txtCEprograma").html(programa);
    $("#txtEidperiodo").val(id_periodo);
    $("#txtCEconvenio").html(descripcion_convenio + ' ' + des_convenio + '%');
    $('#ModalCambiarConvenio').modal("show");
}


//funcion cargar modal de convenios
function CargarEditarInformacionPersanal(id_inscripcion, txttipoidentidad, txtidentididad, txtnombre, txtapellido, txtemail, txtcelular, txttelefono, txtfechanaciemto, txtbarrio, txtdireccion, txtciudad, txtcolegio, txtnivel, txtgraduado, txtultimoanio, txtultinonivel, txtestadocivil, txtdiscapacidad, txtmulticultura, txttiposangre, txtnumhijo, txtestrato, txtmedio, txtzona, txtocupacion, txteps, txttipoidentidad, txtcudiente, txttipoidentidadacudiente, txtnumero_documento_acudiente, txtfecha_nacimiento_acudiente, txtgenero_acudiente, txtcelular_acudiente, txtparentesco, txtsede, txtperiodo) {
    $("#txtREidinscripcion").val(id_inscripcion);
    $("#txtREidentificacion").val(txtidentididad);
    $("#txtREtipoidentificacion").val(txttipoidentidad);
    $("#txtREnombre").val(txtnombre);
    $("#txtREapellido").val(txtapellido);
    $("#txtREemail").val(txtemail);
    $("#txtREcelular").val(txtcelular);
    $("#txtREtelefono").val(txttelefono);
    $("#txtREfechanacimiento").val(txtfechanaciemto);
    $("#txtREbarrio").val(txtbarrio);
    $("#txtREdireccion").val(txtdireccion);
    $("#txtREciudad").val(txtciudad);
    $("#txtREcolegio").val(txtcolegio);
    $("#txtREnivel").val(txtnivel);
    $("#txtREgraduado").val(txtgraduado);
    $("#txtREultimoA").val(txtultimoanio);
    $("#txtREultimoNivel").val(txtultinonivel);
    $("#txtREestadocivil").val(txtestadocivil);
    $("#txtREdiscapacidad").val(txtdiscapacidad);
    $("#txtREmulticultura").val(txtmulticultura);
    $("#txtREtiposangre").val(txttiposangre);
    $("#txtREhijos").val(txtnumhijo);
    $("#txtREestrato").val(txtestrato);
    $("#txtREtransporte").val(txtmedio);
    $("#txtREzona").val(txtzona);
    $("#txtREocupacion").val(txtocupacion);
    $("#txtREeps").val(txteps);
    $("#txtERtipoidentificacion").val(txttipoidentidad);
    $("#txtREnombreacudiente").val(txtcudiente);
    $("#txtREtipodocumento").val(txttipoidentidadacudiente);
    $("#txtREdocumentoacudiente").val(txtnumero_documento_acudiente);
    $("#txtREnacimientoacudiente").val(txtfecha_nacimiento_acudiente);
    $("#txtREgeneroacudiente").val(txtgenero_acudiente);
    $("#txtREcelularacudiente").val(txtcelular_acudiente);
    $("#txtREparentesco").val(txtparentesco);
    $("#txtREsede").val(txtsede);
    $("#txtREperiodo").val(txtperiodo);
    $('#ModalEditarInformacionPersonal').modal("show");
}


//funcion parar actualizar la inscripicon del estudiantes
function ActualizarInformacionInscripcion() {
    var mail = /^(([^<>()[\]\.,;:\s@\"]+(\.[^<>()[\]\.,;:\s@\"]+)*)|(\".+\"))@(([^<>()[\]\.,;:\s@\"]+\.)+[^<>()[\]\.,;:\s@\"]{2,})$/i;
    var txtREidinscripcion = $("#txtREidinscripcion").val();
    var txtREidentificacion = $("#txtREidentificacion").val();
    var txtREtipoidentificacion = $("#txtREtipoidentificacion").val();
    var txtREnombre = $("#txtREnombre").val();
    var txtREapellido = $("#txtREapellido").val();
    var txtREemail = $("#txtREemail").val();
    var txtREcelular = $("#txtREcelular").val();
    var txtREtelefono = $("#txtREtelefono").val();
    var txtREfechanacimiento = $("#txtREfechanacimiento").val();
    var txtREbarrio = $("#txtREbarrio").val();
    var txtREdireccion = $("#txtREdireccion").val();
    var txtREciudad = $("#txtREciudad").val();
    var txtREcolegio = $("#txtREcolegio").val();
    var txtREnivel = $("#txtREnivel").val();
    var txtREgraduado = $("#txtREgraduado").val();
    var txtREultimoA = $("#txtREultimoA").val();
    var txtREultimoNivel = $("#txtREultimoNivel").val();
    var txtREestadocivil = $("#txtREestadocivil").val();
    var txtREdiscapacidad = $("#txtREdiscapacidad").val();
    var txtREmulticultura = $("#txtREmulticultura").val();
    var txtREtiposangre = $("#txtREtiposangre").val();
    var txtREhijos = $("#txtREhijos").val();
    var txtREestrato = $("#txtREestrato").val();
    var txtREtransporte = $("#txtREtransporte").val();
    var txtREzona = $("#txtREzona").val();
    var txtREocupacion = $("#txtREocupacion").val();
    var txtREeps = $("#txtREeps").val();
    var txtERtipoidentificacion = $("#txtERtipoidentificacion").val();
    var txtREnombreacudiente = $("#txtREnombreacudiente").val();
    var txtREtipodocumento = $("#txtREtipodocumento").val();
    var txtREdocumentoacudiente = $("#txtREdocumentoacudiente").val();
    var txtEgeneroacudiente = $("#txtEgeneroacudiente").val();
    var txtREnacimientoacudiente = $("#txtREnacimientoacudiente").val();
    var txtREgeneroacudiente = $("#txtREgeneroacudiente").val();
    var txtREcelularacudiente = $("#txtREcelularacudiente").val();
    var txtREparentesco = $("#txtREparentesco").val();

    if ($.trim(txtREidentificacion) == '') {
        toastr.error("Ingrese identificación.");
        $("#txtREidentificacion").focus();

    } else if ($.trim(txtREtipoidentificacion) == '') {
        toastr.error("Seleccione el tipo de identificación.");
        $("#txtREtipoidentificacion").focus();

    } else if ($.trim(txtREnombre) == '') {
        toastr.error("Ingrese Nombre.");
        $("#txtREnombre").focus();

    } else if ($.trim(txtREapellido) == '') {
        toastr.error("Ingrese apellido.");
        $("#txtREapellido").focus();

    } else if ($.trim(txtREemail) == '') {
        toastr.error("Ingrese email estudiante.");
        $("#txtREemail").focus();

    } else if (!mail.test($.trim(txtREemail))) {
        toastr.error("Ingrese un correo electrónico valido");
        $("#txtREemail").focus();

    } else if ($.trim(txtREcelular) == '') {
        toastr.error("Ingrese número celular.");
        $("#txtREcelular").focus();

    } else if ($.trim(txtREfechanacimiento) == '') {
        toastr.error("Seleccione fecha de naimiento.");
        $("#txtREfechanacimiento").focus();

    } else if ($.trim(txtREbarrio) == '') {
        toastr.error("Ingrese barrio de residencia.");
        $("#txtREbarrio").focus();

    } else if ($.trim(txtREdireccion) == '') {
        toastr.error("Ingrese dirección .");
        $("#txtREdireccion").focus();

    } else if ($.trim(txtREciudad) == '') {
        toastr.error("Seleccione ciudad");
        $("#txtREciudad").focus();

    } else if ($.trim(txtREcolegio) == '') {
        toastr.error("Seleccione colegio .");
        $("#txtREcolegio").focus();

    } else if ($.trim(txtREnivel) == '') {
        toastr.error("Nivel academico .");
        $("#txtREnivel").focus();

    } else if ($.trim(txtREgraduado) == '') {
        toastr.error("Seleccione graduado .");
        $("#txtREgraduado").focus();

    } else if ($.trim(txtREultimoA) == '') {
        toastr.error("Ingrese último año.");
        $("#txtREultimoA").focus();

    } else if ($.trim(txtREultimoNivel) == '') {
        toastr.error("Ingrese último nivel aprobado.");
        $("#txtREultimoNivel").focus();

    } else if ($.trim(txtREestadocivil) == '') {
        toastr.error("Seleccione estado civil .");
        $("#txtREestadocivil").focus();

    } else if ($.trim(txtREdiscapacidad) == '') {
        toastr.error("Seleccione discapacidad .");
        $("#txtREdiscapacidad").focus();

    } else if ($.trim(txtREmulticultura) == '') {
        toastr.error("Seleccione multicultura .");
        $("#txtREmulticultura").focus();

    } else if ($.trim(txtREtiposangre) == '') {
        toastr.error("Seleccione tipo de sangre .");
        $("#txtREtiposangre").focus();

    } else if ($.trim(txtREhijos) == '') {
        toastr.error("Seleccione Número hijos .");
        $("#txtREhijos").focus();

    } else if ($.trim(txtREestrato) == '') {
        toastr.error("Seleccione estrato .");
        $("#txtREestrato").focus();

    } else if ($.trim(txtREtransporte) == '') {
        toastr.error("Seleccione transporte .");
        $("#txtREtransporte").focus();

    } else if ($.trim(txtREzona) == '') {
        toastr.error("Seleccione zona .");
        $("#txtREzona").focus();

    } else if ($.trim(txtREocupacion) == '') {
        toastr.error("Seleccione ocupación .");
        $("#txtREocupacion").focus();

    } else if ($.trim(txtREeps) == '') {
        toastr.error("Ingrese Eps .");
        $("#txtREeps").focus();

    } else if ($.trim(txtREnombreacudiente) == '') {
        toastr.error("Ingrese nombre del acudiente.");
        $("#txtREnombreacudiente").focus();

    } else if ($.trim(txtREtipodocumento) == '') {
        toastr.error("Seleccione tipo documento.");
        $("#txtREtipodocumento").focus();

    } else if ($.trim(txtREgeneroacudiente) == '') {
        toastr.error("Seleccione genero.");
        $("#txtREgeneroacudiente").focus();

    } else if ($.trim(txtREcelularacudiente) == '') {
        toastr.error("Ingrese número de celular.");
        $("#txtREcelularacudiente").focus();

    } else if ($.trim(txtREparentesco) == '') {
        toastr.error("seleccione parentesco.");
        $("#txtREparentesco").focus();

    } else {
        $(".desactivarC").fadeIn(500);
        $.ajax({
            url: "Marge/Inscripcion/ActualizarInformacionInscripcion",
            type: "POST",
            data: {
                'txtREidinscripcion': txtREidinscripcion,
                'txtREidentificacion': txtREidentificacion,
                'txtREtipoidentificacion': txtREtipoidentificacion,
                'txtREnombre': txtREnombre,
                'txtREapellido': txtREapellido,
                'txtREemail': txtREemail,
                'txtREcelular': txtREcelular,
                'txtREtelefono': txtREtelefono,
                'txtREfechanacimiento': txtREfechanacimiento,
                'txtREbarrio': txtREbarrio,
                'txtREdireccion': txtREdireccion,
                'txtREciudad': txtREciudad,
                'txtREcolegio': txtREcolegio,
                'txtREnivel': txtREnivel,
                'txtREgraduado': txtREgraduado,
                'txtREultimoA': txtREultimoA,
                'txtREultimoNivel': txtREultimoNivel,
                'txtREestadocivil': txtREestadocivil,
                'txtREdiscapacidad': txtREdiscapacidad,
                'txtREmulticultura': txtREmulticultura,
                'txtREtiposangre': txtREtiposangre,
                'txtREhijos': txtREhijos,
                'txtREtransporte': txtREtransporte,
                'txtREzona': txtREzona,
                'txtREocupacion': txtREocupacion,
                'txtREestrato': txtREestrato,
                'txtREeps': txtREeps,
                'txtREnombreacudiente': txtREnombreacudiente,
                'txtREtipodocumento': txtREtipodocumento,
                'txtREdocumentoacudiente': txtREdocumentoacudiente,
                'txtREnacimientoacudiente': txtREnacimientoacudiente,
                'txtREgeneroacudiente': txtREgeneroacudiente,
                'txtREcelularacudiente': txtREcelularacudiente,
                'txtREparentesco': txtREparentesco
            },
            dataType: "JSON",
            success: function(json) {
                if (json.success == true) {
                    //   $("#Actualizar-Informacion")[0].reset();


                    $("#ModalEditarInformacionPersonal").hide();
                    $('#tbl_inscritos').DataTable().ajax.reload();
                    toastr.success(json.mensaje);
                    $(".desactivarC").fadeOut(500);

                } else {
                    mensaje("¡Advertencia!", json.mensaje, "warning");

                }
            }
        });
    }
}







function CargarActualizarDocumento(id_matricula, identidad, nombre, apellido, diploma, cedula, acta, certificado) {
    $("#txtEidmatricula").val(id_matricula);
    $("#txtEDidentidad").html(identidad);
    $("#txtEDnombres").html(nombre + ' ' + apellido);
    if (diploma == 'true') { $("#Ediploma").prop('checked', true); } else { $("#Ediploma").prop('checked', false) }
    if (cedula == 'true') { $("#Ecc").prop('checked', true); } else { $("#Ecc").prop('checked', false) }
    // if (ti == 'true') { $("#Eti").prop('checked', true); } else { $("#Eti").prop('checked', false) }
    if (acta == 'true') { $("#Eacta").prop('checked', true); } else { $("#Eacta").prop('checked', false) }
    if (certificado == 'true') { $("#Ecertificado").prop('checked', true); } else { $("#Ecertificado").prop('checked', false) }
    $('#ModalActualizarDocumento').modal("show");
}

//funcion modal para envio de email documentos faltantes
function CargarModalEnviarEmailDocumento(id_matricula) {
    $("#txtidmatricula").val(id_matricula);
    $('#ModalEnviarEmailDocumento').modal("show");
}

//función para cargar el modal de registro de estudiantes
function ModalRegistrarInscripcion() {
    if ($("#txtRegistroPerfil").length == 0) {
        swal("¡Advertencia!", "Antes de crear los registros de inscripciones de estudiantes, es necesario crear el perdil de ESTUDIANTE y los ROLES correspondinte, consulte con el administrador del sistema", "warning");

    } else {
        $('.desactivarC').fadeIn(500);
        $("#contenedor").hide();
        $("#Registrar-Inscripcion")[0].reset();
        $("#NuevaInscripcion").show();
        $('.desactivarC').fadeOut(500);
    }
}
//fin función para cargar el modal de registro de estudiantes

function CargarModalColegio() {
    $('#modalNuevoColegio').modal("show");
    $("#contenedor").show();
}

//funcion para cancelar el registro de inscripcion, regresa a la busqueda de inscripciones
function CancelarInscripcion() {
    $('.desactivarC').fadeIn(500);
    $("#contenedor").show();
    $("#NuevaInscripcion").hide();
    $("#Registrar-Inscripcion")[0].reset();
    $('.desactivarC').fadeOut(500);
}

//funcion para cancelar la edicion del registro, regresa a la busqueda de inscripcions
function CancelarEdicion() {
    $("#contenedor").show();
    $("#EditarInscripcion").hide();
    $("#Editar-Inscripcion")[0].reset();
}

//función cargar modal matricular estudiante programa
function ModalInscripcionPrograma() {
    $('#inscripcion-programa').modal("show");
}

//fin funcion cargar panel  incripcion de estudiante a un programa academico
function CargarIncripcionPrograma(Rid_inscripcion, identidad, valor_programa, valor_pension, seguro, descuento, valor_descuento_convenio, valor_pension_convenio, convenio, periodo, sede, programa, horario, idperiodo, idsede, idprograma, idhorario, nombre, apellido, email, telefono) {
    parseInt($("#Rid_inscripcion").val(Rid_inscripcion));
    $("#Rfolio").val(identidad);
    $("#RvalorPrograma").val(valor_programa);
    $("#RvalorPension").val(valor_pension);
    $("#Rseguro").val(seguro);
    $("#Rdescuento").val(descuento);
    $("#Rdescripcion").val(convenio + ' ' + '[' + descuento + '%' + ']');
    // var des = $("#Rdescuento").val();
    // var vpro = $("#RvalorPrograma").val();
    // var vpen = $("#RvalorPension").val();
    // nuevopension = parseInt(vpen) - (parseInt(vpen) * parseInt(des) / 100);
    // nuevoprogama = parseInt(vpro) - (parseInt(vpro) * parseInt(des) / 100);

    $("#RvalorProgramaDes").val(valor_programa - ((valor_programa * descuento) / 100).toFixed(0));
    $("#RvalorPensionDes").val(valor_pension_convenio);
    $("#Rperiodo").val(periodo);
    $("#Rsede").val(sede);
    $("#Rprograma").val(programa + ' ' + horario);
    $("#Cperiodo").val(idperiodo);
    $("#Csede").val(idsede);
    $("#Cprograma").val(idprograma);
    $("#Chorario").val(idhorario);
    $("#Cnombre").val(nombre);
    $("#Capellido").val(apellido);
    $("#Cemail").val(email);
    $("#Ctelefono").val(telefono);
    $("#Rfolio").focus();
    $("#RmodoPago").val("");
    $("#RentidadFinanciacion").val("");
    $("#Rcurso").val("");
    $("#Rnticket").val("");
    $("#Rvalorticket").val("");
    $("#Robs").val("");
    $("#Rcc :checkbox").attr('checked', false);
    $("#Rti :checkbox").attr('checked', false);
    $("#Rdiploma :checkbox").attr('checked', false);
    $("#Racta :checkbox").attr('checked', false);
    $("#Rcertificado :checkbox").attr('checked', false);
    $('#inscripcion-programa-academico').modal("show");
}
//fin funcion 

function CargarEditarRegistro(idinscripcion, identificacion, tipo_identificacion, nombre, apellido, email, celular, telefono_estudiante, fecha_nacimiento, barrio_estudiante, direccion_estudiante, ciudad_estudiante, idcolegiofk, nivel, graduado, ultimoanio, ultimonivel, estado_civil, discapacidad, multicultura, tipo_sangre, numero_hijo, estrato, transporte, zona, ocupacion, id_epsfk, nombre_acudiente, tipo_identidad_acudiente, numero_documento_acudiente, fecha_nacimiento_acudiente, genero_acudiente, celular_acudiente, parentesco) {
    $("#Editar-Inscripcion")[0].reset();
    $("#Eid_inscripcion").val(idinscripcion);
    $("#txtEidentificacion").val(identificacion);
    $("#txtEtipoidentificacion").val(tipo_identificacion);
    $("#txtEnombre").val(nombre);
    $("#txtEapellido").val(apellido);
    $("#txtEemail").val(email);
    $("#txtEcelular").val(celular);
    $("#txtEtelefono").val(telefono_estudiante);
    $("#txtEfechanacimiento").val(fecha_nacimiento);
    $("#txtEbarrio").val(barrio_estudiante);
    $("#txtEdireccion").val(direccion_estudiante);
    $("#txtEciudad").val(ciudad_estudiante);
    $("#txtEcolegio").val(idcolegiofk);
    $("#txtEnivel").val(nivel);
    $("#txtEgraduado").val(graduado);
    $("#txtEultimoA").val(ultimoanio);
    $("#txtEultimoNivel").val(ultimonivel);
    $("#txtEestadocivil").val(estado_civil);
    $("#txtEdiscapacidad").val(discapacidad);
    $("#txtEmulticultura").val(multicultura);
    $("#txtEtiposangre").val(tipo_sangre);
    $("#txtEhijos").val(numero_hijo);
    $("#txtEestrato").val(estrato);
    $("#txtEtransporte").val(transporte);
    $("#txtEzona").val(zona);
    $("#txtEocupacion").val(ocupacion);
    $("#txtEeps").val(id_epsfk);
    $("#txtEnombreacudiente").val(nombre_acudiente);
    $("#txtEtipodocumento").val(tipo_identidad_acudiente);
    $("#txtEdocumentoacudiente").val(numero_documento_acudiente);
    $("#txtEnacimientoacudiente").val(fecha_nacimiento_acudiente);
    $("#txtEgeneroacudiente").val(genero_acudiente);
    $("#txtEcelularacudiente").val(celular_acudiente);
    $("#txtEparentesco").val(parentesco);
    $('.desactivarC').fadeIn(500);
    $("#contenedor").hide();
    $("#EditarInscripcion").show();
    $('.desactivarC').fadeOut(500);
}
//fin funcion 

//funcion para cargar los programas academicos por sedes 
function CargarProgramasOferta() {
    $("#txtRegistroPeriodo").change(function() {
        var sedes = $("#txtRegistroSede").val();
        var periodos = $("#txtRegistroPeriodo").val();
        combobox('txtRegistroPrograma', 'Marge/Inscripcion/CargarProgramasOferta?sedes=' + sedes + '&periodos=' + periodos, 'Seleccione un programa...');
    });

    $("#txtEsedes").change(function() {
        var sede = $("#Esede").val();
        combobox('txtEprogramas', 'Marge/Inscripcion/CargarProgramas?sedes=' + sede, 'Seleccione un programa...');
    });

}





//fin funcion 
function CargarPeriodosOferta() {
    $("#txtRegistroSede").change(function() {
        var sede = $("#txtRegistroSede").val();
        combobox('txtRegistroPeriodo', 'Marge/Inscripcion/CargarPeriodosOferta?sedes=' + sede, 'Seleccione...');
        $("#txtRegistroPrograma").val('');
        $("#txtRegistroHorario").val('');
        $("#txtRegistroOrigen").val('');
        $("#txtRegistroMedio").val('');
    });
}



//funcion cargar horarios de la oferta academica
function CargarHorariosOferta() {
    $("#txtRegistroPrograma").change(function() {
        var sede = $("#txtRegistroSede").val();
        var periodo = $("#txtRegistroPeriodo").val();
        var programa = $("#txtRegistroPrograma").val();
        combobox('txtRegistroHorario', 'Marge/Inscripcion/CargarHorariosOferta?sedes=' + sede + '&periodos=' + periodo + '&programas=' + programa, 'Seleccione...');
    });

}

//funcion para cargar los convenios para inscripciones
function CargarConvenios() {
    $("#txtRegistroHorario").change(function() {
        var sede = $("#txtRegistroSede").val();
        var programa = $("#txtRegistroPrograma").val();
        combobox('txtRegistroConvenio', 'Marge/Inscripcion/CargarConvenios?sedes=' + sede + '&programas=' + programa, 'Seleccione...');
    });

}
//fun funcion

//funcion para cargar los programas academicos por sedes 
function CargarMedioEntrada() {
    $("#txtRegistroOrigen").change(function() {
        var origen = $("#txtRegistroOrigen").val();
        if ($.trim(origen) == 'ASESOR') {
            combobox('txtRegistroMedio', 'Marge/Inscripcion/CargarMedioEntradaAsesor', 'Seleccione un medio entrada...');
        } else if ($.trim(origen) == 'INTERNO') {
            combobox('txtRegistroMedio', 'Marge/Inscripcion/CargarMedioEntradaInterno', 'Seleccione un medio entrada...');
        }
    });

    $("#txtEorigen").change(function() {
        var origen = $("#txtEorigen").val();

        if ($.trim(origen) == 'ASESOR') {
            combobox('txtEorigen', 'Marge/Inscripcion/CargarMedioEntradaAsesor', 'Seleccione un medio entrada...');
        } else if ($.trim(origen) == 'INTERNO') {
            combobox('txtEorigen', 'Marge/Inscripcion/CargarMedioEntradaInterno', 'Seleccione un medio entrada...');
        }
    });
}

//fin funcion 

//función para ajax para cargar las entidades de financiacion por modo de pago
function CargarEntidadPorModoPago() {
    $("#RmodoPago").change(function() {
        var RmodoPago = $("#RmodoPago").val();
        combobox('RentidadFinanciacion', 'Marge/Inscripcion/CargarEntidadPorModoPago?RmodoPago=' + RmodoPago, 'Seleccione entidad financiacion...');
    });

    $("#EmodoPago").change(function() {
        var RmodoPago = $("#EmodoPago").val();
        combobox('EentidadFinanciacion', 'Marge/Inscripcion/CargarEntidadPorModoPago?EmodoPago=' + RmodoPago, 'Seleccione entidad financiacion...');
    });

}

//FUNCION INSCRIPCION ESTUDIANTE A PROGRAMA ACADEMICO
function InscripcionPrograma() {
    var RmodoPago = $("#RmodoPago").val();
    var RentidadFinanciacion = $("#RentidadFinanciacion").val();
    var RvalorPrograma = $("#RvalorPrograma").val();
    var RvalorPension = $("#RvalorPension").val();
    var RvalorProgramaDes = $("#RvalorProgramaDes").val();
    var RvalorPensionDes = $("#RvalorPensionDes").val();
    var Rfolio = $("#Rfolio").val();
    var Rnticket = $("#Rnticket").val();
    var Rvalorticket = $("#Rvalorticket").val();
    var Rcc = $('#Rcc').is(":checked");
    var Rdiploma = $('#Rdiploma').is(":checked");
    var Racta = $('#Racta').is(":checked");
    var Rcertificado = $('#Rcertificado').is(":checked");
    var Robs = $("#Robs").val();
    var Rcurso = $("#Rcurso").val();
    var Cperiodo = $("#Cperiodo").val();
    var Rid_inscripcion = $("#Rid_inscripcion").val();
    var Cemail = $("#Cemail").val();
    var Cnombre = $("#Cnombre").val();
    var Capellido = $("#Capellido").val();
    var Cprograma = $("#Cprograma").val();

    if ($.trim(Rfolio) == '') {
        toastr.error("Ingrese número de folio");
        $("#Rfolio").focus();

    } else if ($.trim(RmodoPago) == '') {
        toastr.error("Seleccione el modo de pago");
        $("#RmodoPago").focus();

    } else if ($.trim(RentidadFinanciacion) == '') {
        toastr.error("Seleccione la entidad");
        $("#RentidadFinanciacion").focus();

    } else if ($.trim(Rnticket) == '') {
        toastr.error("Número de ticekt de pago");
        $("#Rnticket").focus();
    } else if ($.trim(Rvalorticket) == '') {
        toastr.error("Ingrese valor del ticekt");
        $("#Rvalorticket").focus();

    } else if (Rvalorticket != RvalorPensionDes) {
        mensaje("¡Advertencia!", "Verifique el valor del ticket ingreado, para evitar error\n Debe ser igual al valor de la pensión." + '$' + RvalorPensionDes, "error");
        $("#Rvalorticket").focus();

    } else if ($.trim(Rcurso) == '') {
        toastr.error("Seleccione Curso");
        $("#Rvalorticket").focus();

    } else if ($.trim(Robs) == '') {
        toastr.error("Ingrese observación. ");
        $("#Robs").focus();

    } else {

        $(".desactivarC").fadeIn(500);
        $.ajax({
            url: "Marge/Inscripcion/InscripcionPrograma",
            type: "POST",
            data: {
                Rid_inscripcion: Rid_inscripcion,
                Rfolio: Rfolio,
                RentidadFinanciacion: RentidadFinanciacion,
                RvalorPrograma: RvalorPrograma,
                RvalorPension: RvalorPension,
                RvalorProgramaDes: RvalorProgramaDes,
                RvalorPensionDes: RvalorPensionDes,
                Rnticket: Rnticket,
                Rvalorticket: Rvalorticket,
                Rdiploma: Rdiploma,
                Rcc: Rcc,
                Racta: Racta,
                Rcertificado: Rcertificado,
                Robs: Robs,
                Rcurso: Rcurso,
                Cprograma: Cprograma,
            },
            dataType: "JSON",
            success: function(json) {
                $(".desactivarC").fadeOut(500);
                if (json.success == true) {
                    toastr.success("Información guardada exitosamente.");
                    $("#Inscripcion-Estudiante-Programa")[0].reset();
                    $("#inscripcion-programa-academico").modal("hide");
                    $('#tbl_inscritos').DataTable().ajax.reload();
                    BusquedaEstudiantes();
                    ContarRegistros();


                } else {
                    mensaje("¡Advertencia!", json.mensaje, "error");

                }
            }
        });
    }
}

// fin funcion

//funcion para estudiantes inscritos 
function BusquedaEstudiantes() {
    var consulta;
    $("#buscar").focus();
    $("buscarMatricula").val('');
    consulta = $("#buscar").val();

    if (consulta.length == 0) {
        $("#resultado").empty();
    } else {
        $.ajax({
            type: "POST",
            url: 'developer/Models/BusquedaEstudiantes.php',
            data: "b=" + consulta,
            dataType: "html",

            error: function() { alert("error petición ajax"); },
            success: function(data) {
                $("#resultado").show();
                $("#NuevaInscripcion").hide();
                $("#resultado").empty();
                $("#resultado").append(data).fadeIn(5000);
                $('#EditarInscripcion').hide();

            }

        });
    }
}
//fin funcion

//funcion para la busqueda de estudiantes matriculados en el periodo y curso
//en la carga academcia para el envio de email de notificacion
/*function BusquedaCargaAcademica() {
         var Rcurso             = $("#Rcurso").val();
         var Cperiodo           = $("#Cperiodo").val();
         var Rid_inscripcion    = $("#Rid_inscripcion").val();
         var Cemail             = $("#Cemail").val();
         var Cnombre            = $("#Cnombre").val();
         var Capellido          = $("#Capellido").val();

   $.ajax({
            url:  "Marge/Inscripcion/BusquedaCargaAcademica",
            type: "POST",
            data: {Rcurso:Rcurso,
                   Cperiodo:Cperiodo,
                   Rid_inscripcion: Rid_inscripcion,
                   Cemail:Cemail,                
                   Cnombre:Cnombre,
                   Capellido:Capellido},
            dataType: "JSON",
            success: function(json) {
                if (json.success == true) {
                    toastr.success("Email enviando.");
                    } else {
                      swal("¡Advertencia!", json.mensaje, "error");
           
                }
            }
    });
  }*/

//fin funcion

//funcion para busqueda de matricula 
function BusquedaMatricula() {
    var consulta;
    $("#buscarMatricula").focus();
    $("buscar").val('');
    consulta = $("#buscarMatricula").val();
    if (consulta.length == 0) {
        $("#resultadoMatricula").empty();
    } else {
        $.ajax({
            type: "POST",
            url: 'developer/Models/BusquedaMatriculas.php',
            data: "b=" + consulta,
            dataType: "html",

            error: function() { alert("error petición ajax"); },
            success: function(data) {

                $("#resultadoMatricula").empty();
                $("#resultadoMatricula").append('<b>' + data + '</b>').fadeIn(5000);
                // $('#EditarInscripcion').hide();         

            }

        });
    }
}
//fin funcion

//función para la actualizacion de la informacion del estudiante
function InscribirEstudiantes() {
    var mail = /^(([^<>()[\]\.,;:\s@\"]+(\.[^<>()[\]\.,;:\s@\"]+)*)|(\".+\"))@(([^<>()[\]\.,;:\s@\"]+\.)+[^<>()[\]\.,;:\s@\"]{2,})$/i;
    var txtRegistroIdentificacion = $("#txtRegistroIdentificacion").val();
    var txtRegistroTipoIdentificacion = $("#txtRegistroTipoIdentificacion").val();
    var txtRegistroNombreEstudiante = $("#txtRegistroNombreEstudiante").val();
    var txtRegistroApellidoEstudiante = $("#txtRegistroApellidoEstudiante").val();
    var txtRegistroEmail = $("#txtRegistroEmail").val();
    var txtRegistroCelular = $("#txtRegistroCelular").val();
    var txtRegistroTelefono = $("#txtRegistroTelefono").val();
    var txtRegistroFechaNacimiento = $("#txtRegistroFechaNacimiento").val();
    var txtRegistroBarrio = $("#txtRegistroBarrio").val();
    var txtRegistroDireccion = $("#txtRegistroDireccion").val();
    var txtRegistroCiudad = $("#txtRegistroCiudad").val();
    var txtRegistroColegio = $("#txtRegistroColegio").val();
    var txtRegistroNivel = $("#txtRegistroNivel").val();
    var txtRegistroGraduado = $("#txtRegistroGraduado").val();
    var txtRegistroUltimoA = $("#txtRegistroUltimoA").val();
    var txtRegistroUltimoNivel = $("#txtRegistroUltimoNivel").val();
    var txtRegistroEstadoCivil = $("#txtRegistroEstadoCivil").val();
    var txtRegistroDiscapacidad = $("#txtRegistroDiscapacidad").val();
    var txtRegistroMulticultura = $("#txtRegistroMulticultura").val();
    var txtRegistroTipoSangre = $("#txtRegistroTipoSangre").val();
    var txtRegistroHijos = $("#txtRegistroHijos").val();
    var txtRegistroEstrato = $("#txtRegistroEstrato").val();
    var txtRegistroTransporte = $("#txtRegistroTransporte").val();
    var txtRegistroZona = $("#txtRegistroZona").val();
    var txtRegistroOcupacion = $("#txtRegistroOcupacion").val();
    var txtRegistroEps = $("#txtRegistroEps").val();
    var txtRegistroSede = $("#txtRegistroSede").val();
    var txtRegistroPeriodo = $("#txtRegistroPeriodo").val();
    var txtRegistroPrograma = $("#txtRegistroPrograma").val();
    var txtRegistroHorario = $("#txtRegistroHorario").val();
    var txtRegistroOrigen = $("#txtRegistroOrigen").val();
    var txtRegistroMedio = $("#txtRegistroMedio").val();
    var txtRegistroConvenio = $("#txtRegistroConvenio").val();
    var txtRegistroAcudiente = $("#txtRegistroAcudiente").val();
    var txtRegistroTipoDocumento = $("#txtRegistroTipoDocumento").val();
    var txtRegistroDocumentoAcudiente = $("#txtRegistroDocumentoAcudiente").val();
    var txtRegistroNacimientoAcudiente = $("#txtRegistroNacimientoAcudiente").val();
    var txtRegistroGeneroAcudiente = $("#txtRegistroGeneroAcudiente").val();
    var txtRegistroCelularAcudiente = $("#txtRegistroCelularAcudiente").val();
    var txtRegistroParentescoAcudiente = $("#txtRegistroParentescoAcudiente").val();
    var txtRegistroPerfil = $("#txtRegistroPerfil").val();

    if ($.trim(txtRegistroIdentificacion) == '') {
        toastr.error("Ingrese identificación.");
        $("#txtRegistroIdentificacion").focus();

    } else if ($.trim(txtRegistroTipoIdentificacion) == '') {
        toastr.error("Seleccione el tipo de identificación.");
        $("#txtRegistroTipoIdentificacion").focus();

    } else if ($.trim(txtRegistroNombreEstudiante) == '') {
        toastr.error("Ingrese Nombre.");
        $("#txtRegistroNombreEstudiante").focus();

    } else if ($.trim(txtRegistroApellidoEstudiante) == '') {
        toastr.error("Ingrese apellido.");
        $("#txtRegistroApellidoEstudiante").focus();

    } else if ($.trim(txtRegistroEmail) == '') {
        toastr.error("Ingrese email estudiante.");
        $("#txtRegistroEmail").focus();

    } else if (!mail.test($.trim(txtRegistroEmail))) {
        toastr.error("Ingrese un correo electrónico valido");
        $("#txtRegistroEmail").focus();

    } else if ($.trim(txtRegistroCelular) == '') {
        toastr.error("Ingrese número celular.");
        $("#txtRegistroCelular").focus();

    } else if ($.trim(txtRegistroFechaNacimiento) == '') {
        toastr.error("Seleccione fecha de naimiento.");
        $("#txtRegistroFechaNacimiento").focus();

    } else if ($.trim(txtRegistroBarrio) == '') {
        toastr.error("Ingrese barrio de residencia.");
        $("#txtRegistroBarrio").focus();

    } else if ($.trim(txtRegistroDireccion) == '') {
        toastr.error("Ingrese dirección .");
        $("#txtRegistroDireccion").focus();

    } else if ($.trim(txtRegistroCiudad) == '') {
        toastr.error("Ingrese ciudad .");
        $("#txtRegistroCiduad").focus();

    } else if ($.trim(txtRegistroColegio) == '') {
        toastr.error("Seleccione colegio .");
        $("#txtRegistroColegio").focus();

    } else if ($.trim(txtRegistroNivel) == '') {
        toastr.error("Seleccione nivel académico .");
        $("#txtRegistroNivel").focus();

    } else if ($.trim(txtRegistroGraduado) == '') {
        toastr.error("Seleccione graduado .");
        $("#txtRegistroGraduado").focus();

    } else if ($.trim(txtRegistroUltimoA) == '') {
        toastr.error("Seleccione último año .");
        $("#txtRegistroUltimoA").focus();

    } else if ($.trim(txtRegistroUltimoNivel) == '') {
        toastr.error("Seleccione último nivel .");
        $("#txtRegistroUltimoNivel").focus();

    } else if ($.trim(txtRegistroEstadoCivil) == '') {
        toastr.error("Seleccione estado civil .");
        $("#txtRegistroEstadoCivil").focus();

    } else if ($.trim(txtRegistroDiscapacidad) == '') {
        toastr.error("Seleccione discapacidad .");
        $("#txtRegistroDiscapacidad").focus();

    } else if ($.trim(txtRegistroMulticultura) == '') {
        toastr.error("Seleccione discapacidad .");
        $("#txtRegistroMulticultura").focus();

    } else if ($.trim(txtRegistroTipoSangre) == '') {
        toastr.error("Seleccione tipo de sangre .");
        $("#txtRegistroTipoSangre").focus();

    } else if ($.trim(txtRegistroHijos) == '') {
        toastr.error("Seleccione Número hijos .");
        $("#txtRegistroHijos").focus();

    } else if ($.trim(txtRegistroEstrato) == '') {
        toastr.error("Seleccione estrato social .");
        $("#txtRegistroEstrato").focus();

    } else if ($.trim(txtRegistroTransporte) == '') {
        toastr.error("Ingrese medio de transporte .");
        $("#txtRegistroTransporte").focus();

    } else if ($.trim(txtRegistroZona) == '') {
        toastr.error("Seleccione zona.");
        $("#txtRegistroZona").focus();

    } else if ($.trim(txtRegistroOcupacion) == '') {
        toastr.error("seleccione ocupación.");
        $("#txtRegistroOcupacion").focus();

    } else if ($.trim(txtRegistroEps) == '') {
        toastr.error("Ingrese Eps .");
        $("#txtRegistroEps").focus();

    } else if ($.trim(txtRegistroSede) == '') {
        toastr.error("Seleccione sede");
        $("#txtRegistroSede").focus();

    } else if ($.trim(txtRegistroPeriodo) == '') {
        toastr.error("Seleccione periodo");
        $("#txtRegistroPeriodo").focus();

    } else if ($.trim(txtRegistroPrograma) == '') {
        toastr.error("Seleccione programa.");
        $("#txtRegistroPrograma").focus();

    } else if ($.trim(txtRegistroHorario) == '') {
        toastr.error("Seleccione horario.");
        $("#txtRegistroHorario").focus();

    } else if ($.trim(txtRegistroConvenio) == '') {
        toastr.error("Seleccione Convenio.");
        $("#txtRegistroConvenio").focus();

    } else if ($.trim(txtRegistroOrigen) == '') {
        toastr.error("Seleccione origen entrada.");
        $("#txtRegistroOrigen").focus();

    } else if ($.trim(txtRegistroMedio) == '') {
        toastr.error("Seleccione conocimiento de la oferta .");
        $("#txtRegistroMedio").focus();

    } else if ($.trim(txtRegistroAcudiente) == '') {
        toastr.error("Ingrese nombre del acudiente.");
        $("#txtRegistroAcudiente").focus();

    } else if ($.trim(txtRegistroTipoDocumento) == '') {
        toastr.error("Seleccione tipo documento.");
        $("#txtRegistroTipoDocumento").focus();

    } else if ($.trim(txtRegistroGeneroAcudiente) == '') {
        toastr.error("Seleccione genero.");
        $("#txtRegistroGeneroAcudiente").focus();

    } else if ($.trim(txtRegistroCelularAcudiente) == '') {
        toastr.error("Ingrese número de celular.");
        $("#txtRegistroCelularAcudiente").focus();

    } else if ($.trim(txtRegistroParentescoAcudiente) == '') {
        toastr.error("seleccione parentesco.");
        $("#txtRegistroParentescoAcudiente").focus();

    } else {
        $(".desactivarC").fadeIn(500);
        $.ajax({
            url: "Marge/Inscripcion/InscribirEstudiantes",
            type: "POST",
            data: {
                'txtRegistroIdentificacion': txtRegistroIdentificacion,
                'txtRegistroTipoIdentificacion': txtRegistroTipoIdentificacion,
                'txtRegistroNombreEstudiante': txtRegistroNombreEstudiante,
                'txtRegistroApellidoEstudiante': txtRegistroApellidoEstudiante,
                'txtRegistroEmail': txtRegistroEmail,
                'txtRegistroCelular': txtRegistroCelular,
                'txtRegistroTelefono': txtRegistroTelefono,
                'txtRegistroFechaNacimiento': txtRegistroFechaNacimiento,
                'txtRegistroBarrio': txtRegistroBarrio,
                'txtRegistroDireccion': txtRegistroDireccion,
                'txtRegistroCiudad': txtRegistroCiudad,
                'txtRegistroColegio': txtRegistroColegio,
                'txtRegistroNivel': txtRegistroNivel,
                'txtRegistroGraduado': txtRegistroGraduado,
                'txtRegistroUltimoA': txtRegistroUltimoA,
                'txtRegistroUltimoNivel': txtRegistroUltimoNivel,
                'txtRegistroEstadoCivil': txtRegistroEstadoCivil,
                'txtRegistroDiscapacidad': txtRegistroDiscapacidad,
                'txtRegistroMulticultura': txtRegistroMulticultura,
                'txtRegistroTipoSangre': txtRegistroTipoSangre,
                'txtRegistroHijos': txtRegistroHijos,
                'txtRegistroEstrato': txtRegistroEstrato,
                'txtRegistroTransporte': txtRegistroTransporte,
                'txtRegistroZona': txtRegistroZona,
                'txtRegistroOcupacion': txtRegistroOcupacion,
                'txtRegistroEps': txtRegistroEps,
                'txtRegistroSede': txtRegistroSede,
                'txtRegistroPeriodo': txtRegistroPeriodo,
                'txtRegistroPrograma': txtRegistroPrograma,
                'txtRegistroHorario': txtRegistroHorario,
                'txtRegistroOrigen': txtRegistroOrigen,
                'txtRegistroConvenio': txtRegistroConvenio,
                'txtRegistroMedio': txtRegistroMedio,
                'txtRegistroAcudiente': txtRegistroAcudiente,
                'txtRegistroTipoDocumento': txtRegistroTipoDocumento,
                'txtRegistroDocumentoAcudiente': txtRegistroDocumentoAcudiente,
                'txtRegistroNacimientoAcudiente': txtRegistroNacimientoAcudiente,
                'txtRegistroGeneroAcudiente': txtRegistroGeneroAcudiente,
                'txtRegistroCelularAcudiente': txtRegistroCelularAcudiente,
                'txtRegistroParentescoAcudiente': txtRegistroParentescoAcudiente,
                'txtRegistroPerfil': txtRegistroPerfil
            },
            dataType: "JSON",
            success: function(json) {
                $(".desactivarC").fadeOut(500);

                if (json.success == true) {
                    toastr.success("Información registrada exitosamente.");
                    $('.desactivarC').fadeIn(500);
                    $("#contenedor").show();
                    $("#NuevaInscripcion").hide();
                    $("#Registrar-Inscripcion")[0].reset();
                    $('.desactivarC').fadeOut(500);
                    ListarInscritos();
                    ContarRegistros();
                } else {
                    mensaje("¡Advertencia!", json.mensaje, "warning");

                }
            }
        });
    }
}
//fin //función para la actualizacion de la informacion del estudiante
// funcion editar inscripcion de estdiantes

function EditarInscripcion() {
    var mail = /^(([^<>()[\]\.,;:\s@\"]+(\.[^<>()[\]\.,;:\s@\"]+)*)|(\".+\"))@(([^<>()[\]\.,;:\s@\"]+\.)+[^<>()[\]\.,;:\s@\"]{2,})$/i;

    var Eid_inscripcion = $("#Eid_inscripcion").val();
    var txtEidentificacion = $("#txtEidentificacion").val();
    var txtEtipoidentificacion = $("#txtEtipoidentificacion").val();
    var txtEnombre = $("#txtEnombre").val();
    var txtEapellido = $("#txtEapellido").val();
    var txtEemail = $("#txtEemail").val();
    var txtEcelular = $("#txtEcelular").val();
    var txtEtelefono = $("#txtEtelefono").val();
    var txtEfechanacimiento = $("#txtEfechanacimiento").val();
    var txtEbarrio = $("#txtEbarrio").val();
    var txtEdireccion = $("#txtEdireccion").val();
    var txtEciudad = $("#txtEciudad").val();
    var txtEcolegio = $("#txtEcolegio").val();
    var txtEnivel = $("#txtEnivel").val();
    var txtEgraduado = $("#txtEgraduado").val();
    var txtEultimoA = $("#txtEultimoA").val();
    var txtEultimoNivel = $("#txtEultimoNivel").val();
    var txtEestadocivil = $("#txtEestadocivil").val();
    var txtEdiscapacidad = $("#txtEdiscapacidad").val();
    var txtEmulticultura = $("#txtEmulticultura").val();
    var txtEtiposangre = $("#txtEtiposangre").val();
    var txtEhijos = $("#txtEhijos").val();
    var txtEestrato = $("#txtEestrato").val();
    var txtEtransporte = $("#txtEtransporte").val();
    var txtEzona = $("#txtEzona").val();
    var txtEocupacion = $("#txtEocupacion").val();
    var txtEeps = $("#txtEeps").val();
    var txtEnombreacudiente = $("#txtEnombreacudiente").val();
    var txtEtipodocumento = $("#txtEtipodocumento").val();
    var txtEdocumentoacudiente = $("#txtEdocumentoacudiente").val();
    var txtEnacimientoacudiente = $("#txtEnacimientoacudiente").val();
    var txtEgeneroacudiente = $("#txtEgeneroacudiente").val();
    var txtEcelularacudiente = $("#txtEcelularacudiente").val();
    var txtEparentesco = $("#txtEparentesco").val();

    if ($.trim(txtEidentificacion) == '') {
        toastr.error("Ingrese identificación.");
        $("#txtEidentificacion").focus();

    } else if ($.trim(txtEtipoidentificacion) == '') {
        toastr.error("Seleccione el tipo de identificación.");
        $("#txtEtipoidentificacion").focus();

    } else if ($.trim(txtEnombre) == '') {
        toastr.error("Ingrese Nombre.");
        $("#txtEnombre").focus();

    } else if ($.trim(txtEapellido) == '') {
        toastr.error("Ingrese apellido.");
        $("#txtEapellido").focus();

    } else if ($.trim(txtEemail) == '') {
        toastr.error("Ingrese email estudiante.");
        $("#txtEemail").focus();

    } else if (!mail.test($.trim(txtEemail))) {
        toastr.error("Ingrese un correo electrónico valido");
        $("#txtEemail").focus();

    } else if ($.trim(txtEcelular) == '') {
        toastr.error("Ingrese número celular.");
        $("#txtEcelular").focus();

    } else if ($.trim(txtEfechanacimiento) == '') {
        toastr.error("Seleccione fecha de naimiento.");
        $("#txtEfechanacimiento").focus();

    } else if ($.trim(txtEbarrio) == '') {
        toastr.error("Ingrese barrio de residencia.");
        $("#txtEbarrio").focus();

    } else if ($.trim(txtEdireccion) == '') {
        toastr.error("Ingrese dirección .");
        $("#txtEdireccion").focus();

    } else if ($.trim(txtEcolegio) == '') {
        toastr.error("Seleccione colegio .");
        $("#txtEcolegio").focus();

    } else if ($.trim(txtEnivel) == '') {
        toastr.error("Seleccione nivel .");
        $("#txtEnivel").focus();

    } else if ($.trim(txtEgraduado) == '') {
        toastr.error("Seleccione graduado .");
        $("#txtEgraduado").focus();

    } else if ($.trim(txtEultimoA) == '') {
        toastr.error("Ultim año .");
        $("#txtEultimoA").focus();

    } else if ($.trim(txtEultimoNivel) == '') {
        toastr.error("Seleccione último nivel.");
        $("#txtEultimoNivel").focus();

    } else if ($.trim(txtEciudad) == '') {
        toastr.error("Ingrese ciudad .");
        $("#txtEciudad").focus();

    } else if ($.trim(txtEestadocivil) == '') {
        toastr.error("Seleccione estado civil .");
        $("#txtEestadocivil").focus();

    } else if ($.trim(txtEdiscapacidad) == '') {
        toastr.error("Seleccione discapacidad .");
        $("#txtEdiscapacidad").focus();

    } else if ($.trim(txtEmulticultura) == '') {
        toastr.error("Seleccione discapacidad .");
        $("#txtEmulticultura").focus();

    } else if ($.trim(txtEtiposangre) == '') {
        toastr.error("Seleccione tipo de sangre .");
        $("#txtEtiposangre").focus();

    } else if ($.trim(txtEhijos) == '') {
        toastr.error("Seleccione Número hijos .");
        $("#txtEhijos").focus();

    } else if ($.trim(txtEestrato) == '') {
        toastr.error("Seleccione estrato .");
        $("#txtEestrato").focus();

    } else if ($.trim(txtEtransporte) == '') {
        toastr.error("Seleccione transporte .");
        $("#txtEtransporte").focus();

    } else if ($.trim(txtEzona) == '') {
        toastr.error("Seleccione zona .");
        $("#txtEzona").focus();

    } else if ($.trim(txtEocupacion) == '') {
        toastr.error("Seleccione ocupación .");
        $("#txtEocupacion").focus();

    } else if ($.trim(txtEeps) == '') {
        toastr.error("Ingrese Eps .");
        $("#txtEeps").focus();

    } else if ($.trim(txtEnombreacudiente) == '') {
        toastr.error("Ingrese nombre del acudiente.");
        $("#txtEnombreacudiente").focus();

    } else if ($.trim(txtEtipodocumento) == '') {
        toastr.error("Seleccione tipo documento.");
        $("#txtEtipodocumento").focus();

    } else if ($.trim(txtEgeneroacudiente) == '') {
        toastr.error("Seleccione genero.");
        $("#txtEgeneroacudiente").focus();

    } else if ($.trim(txtEcelularacudiente) == '') {
        toastr.error("Ingrese número de celular.");
        $("#txtEcelularacudiente").focus();

    } else if ($.trim(txtEparentesco) == '') {
        toastr.error("seleccione parentesco.");
        $("#txtEparentesco").focus();

    } else {
        $(".desactivarC").fadeIn(500);
        $.ajax({
            url: "Marge/Inscripcion/EditarInscripcion",
            type: "POST",
            data: {
                'Eid_inscripcion': Eid_inscripcion,
                'txtEidentificacion': txtEidentificacion,
                'txtEtipoidentificacion': txtEtipoidentificacion,
                'txtEnombre': txtEnombre,
                'txtEapellido': txtEapellido,
                'txtEemail': txtEemail,
                'txtEcelular': txtEcelular,
                'txtEtelefono': txtEtelefono,
                'txtEfechanacimiento': txtEfechanacimiento,
                'txtEbarrio': txtEbarrio,
                'txtEdireccion': txtEdireccion,
                'txtEciudad': txtEciudad,
                'txtEcolegio': txtEcolegio,
                'txtEnivel': txtEnivel,
                'txtEgraduado': txtEgraduado,
                'txtEultimoA': txtEultimoA,
                'txtEultimoNivel': txtEultimoNivel,
                'txtEestadocivil': txtEestadocivil,
                'txtEdiscapacidad': txtEdiscapacidad,
                'txtEmulticultura': txtEmulticultura,
                'txtEtiposangre': txtEtiposangre,
                'txtEhijos': txtEhijos,
                'txtEtransporte': txtEtransporte,
                'txtEzona': txtEzona,
                'txtEocupacion': txtEocupacion,
                'txtEestrato': txtEestrato,
                'txtEeps': txtEeps,
                'txtEnombreacudiente': txtEnombreacudiente,
                'txtEtipodocumento': txtEtipodocumento,
                'txtEdocumentoacudiente': txtEdocumentoacudiente,
                'txtEnacimientoacudiente': txtEnacimientoacudiente,
                'txtEgeneroacudiente': txtEgeneroacudiente,
                'txtEcelularacudiente': txtEcelularacudiente,
                'txtEparentesco': txtEparentesco,
            },
            dataType: "JSON",
            success: function(editar) {
                $(".desactivarC").fadeOut(500);

                if (editar.success == true) {
                    toastr.success("Información actulizada exitosamente.");

                    $("#contenedor").show();
                    $("#EditarInscripcion").hide();
                    $("#Editar-Inscripcion")[0].reset();
                    BusquedaEstudiantes();


                } else {
                    mensaje("¡Advertencia!", editar.mensaje, "warning");

                }
            }
        });
    }
}
// funcion inscripion en linea de estudidante

function GuardarInscripcion() {
    var mail = /^(([^<>()[\]\.,;:\s@\"]+(\.[^<>()[\]\.,;:\s@\"]+)*)|(\".+\"))@(([^<>()[\]\.,;:\s@\"]+\.)+[^<>()[\]\.,;:\s@\"]{2,})$/i;
    var txtRegistroIdentificacion = $("#txtRegistroIdentificacion").val();
    var txtRegistroTipoIdentificacion = $("#txtRegistroTipoIdentificacion").val();
    var txtRegistroNombreEstudiante = $("#txtRegistroNombreEstudiante").val();
    var txtRegistroApellidoEstudiante = $("#txtRegistroApellidoEstudiante").val();
    var txtRegistroEmail = $("#txtRegistroEmail").val();
    var txtRegistroCelular = $("#txtRegistroCelular").val();
    var txtRegistroTelefono = $("#txtRegistroTelefono").val();
    var txtRegistroFechaNacimiento = $("#txtRegistroFechaNacimiento").val();
    var txtRegistroBarrio = $("#txtRegistroBarrio").val();
    var txtRegistroDireccion = $("#txtRegistroDireccion").val();
    var txtRegistroCiudad = $("#txtRegistroCiudad").val();
    var txtRegistroEstadoCivil = $("#txtRegistroEstadoCivil").val();
    var txtRegistroDiscapacidad = $("#txtRegistroDiscapacidad").val();
    var txtRegistroMulticultura = $("#txtRegistroMulticultura").val();
    var txtRegistroTipoSangre = $("#txtRegistroTipoSangre").val();
    var txtRegistroHijos = $("#txtRegistroHijos").val();
    var txtRegistroEstrato = $("#txtRegistroEstrato").val();
    var txtRegistroTransporte = $("#txtRegistroTransporte").val();
    var txtRegistroZona = $("#txtRegistroZona").val();
    var txtRegistroOcupacion = $("#txtRegistroOcupacion").val();
    var txtRegistroEps = $("#txtRegistroEps").val();
    var txtRegistroSede = $("#txtRegistroSede").val();
    var txtRegistroPeriodo = $("#txtRegistroPeriodo").val();
    var txtRegistroPrograma = $("#txtRegistroPrograma").val();
    var txtRegistroHorario = $("#txtRegistroHorario").val();
    var txtRegistroOrigen = $("#txtRegistroOrigen").val();
    var txtRegistroMedio = $("#txtRegistroMedio").val();
    var txtRegistroConvenio = $("#txtRegistroConvenio").val();
    var txtRegistroAcudiente = $("#txtRegistroAcudiente").val();
    var txtRegistroTipoDocumento = $("#txtRegistroTipoDocumento").val();
    var txtRegistroDocumentoAcudiente = $("#txtRegistroDocumentoAcudiente").val();
    var txtRegistroNacimientoAcudiente = $("#txtRegistroNacimientoAcudiente").val();
    var txtRegistroGeneroAcudiente = $("#txtRegistroGeneroAcudiente").val();
    var txtRegistroCelularAcudiente = $("#txtRegistroCelularAcudiente").val();
    var txtRegistroParentescoAcudiente = $("#txtRegistroParentescoAcudiente").val();

    if ($.trim(txtRegistroIdentificacion) == '') {
        toastr.error("Ingrese identificación.");
        $("#txtRegistroIdentificacion").focus();

    } else if ($.trim(txtRegistroTipoIdentificacion) == '') {
        toastr.error("Seleccione el tipo de identificación.");
        $("#txtRegistroTipoIdentificacion").focus();

    } else if ($.trim(txtRegistroNombreEstudiante) == '') {
        toastr.error("Ingrese Nombre.");
        $("#txtRegistroNombreEstudiante").focus();

    } else if ($.trim(txtRegistroApellidoEstudiante) == '') {
        toastr.error("Ingrese apellido.");
        $("#txtRegistroApellidoEstudiante").focus();

    } else if ($.trim(txtRegistroEmail) == '') {
        toastr.error("Ingrese email estudiante.");
        $("#txtRegistroEmail").focus();

    } else if (!mail.test($.trim(txtRegistroEmail))) {
        toastr.error("Ingrese un correo electrónico valido");
        $("#txtRegistroEmail").focus();

    } else if ($.trim(txtRegistroCelular) == '') {
        toastr.error("Ingrese número celular.");
        $("#txtRegistroCelular").focus();

    } else if ($.trim(txtRegistroTelefono) == '') {
        toastr.error("Ingrese número de teléfono.");
        $("#txtRegistroTelefono").focus();

    } else if ($.trim(txtRegistroFechaNacimiento) == '') {
        toastr.error("Seleccione fecha de naimiento.");
        $("#txtRegistroFechaNacimiento").focus();

    } else if ($.trim(txtRegistroBarrio) == '') {
        toastr.error("Ingrese barrio de residencia.");
        $("#txtRegistroBarrio").focus();

    } else if ($.trim(txtRegistroDireccion) == '') {
        toastr.error("Ingrese dirección .");
        $("#txtRegistroDireccion").focus();

    } else if ($.trim(txtRegistroCiudad) == '') {
        toastr.error("Ingrese ciudad .");
        $("#txtRegistroCiduad").focus();

    } else if ($.trim(txtRegistroEstadoCivil) == '') {
        toastr.error("Seleccione estado civil .");
        $("#txtRegistroEstadoCivil").focus();

    } else if ($.trim(txtRegistroDiscapacidad) == '') {
        toastr.error("Seleccione discapacidad .");
        $("#txtRegistroDiscapacidad").focus();

    } else if ($.trim(txtRegistroMulticultura) == '') {
        toastr.error("Seleccione discapacidad .");
        $("#txtRegistroMulticultura").focus();

    } else if ($.trim(txtRegistroTipoSangre) == '') {
        toastr.error("Seleccione tipo de sangre .");
        $("#txtRegistroTipoSangre").focus();

    } else if ($.trim(txtRegistroHijos) == '') {
        toastr.error("Seleccione Número hijos .");
        $("#txtRegistroHijos").focus();

    } else if ($.trim(txtRegistroEstrato) == '') {
        toastr.error("Seleccione estrato social .");
        $("#txtRegistroEstrato").focus();

    } else if ($.trim(txtRegistroTransporte) == '') {
        toastr.error("Ingrese medio de transporte .");
        $("#txtRegistroTransporte").focus();

    } else if ($.trim(txtRegistroZona) == '') {
        toastr.error("Seleccione zona.");
        $("#txtRegistroZona").focus();

    } else if ($.trim(txtRegistroOcupacion) == '') {
        toastr.error("seleccione ocupación.");
        $("#txtRegistroOcupacion").focus();

    } else if ($.trim(txtRegistroEps) == '') {
        toastr.error("Ingrese Eps .");
        $("#txtRegistroEps").focus();

    } else if ($.trim(txtRegistroSede) == '') {
        toastr.error("Seleccione sede");
        $("#txtRegistroSede").focus();

    } else if ($.trim(txtRegistroPeriodo) == '') {
        toastr.error("Seleccione periodo");
        $("#txtRegistroPeriodo").focus();

    } else if ($.trim(txtRegistroPrograma) == '') {
        toastr.error("Seleccione programa.");
        $("#txtRegistroPrograma").focus();

    } else if ($.trim(txtRegistroHorario) == '') {
        toastr.error("Seleccione horario.");
        $("#txtRegistroHorario").focus();

    } else if ($.trim(txtRegistroConvenio) == '') {
        toastr.error("Seleccione Convenio.");
        $("#txtRegistroConvenio").focus();

    } else if ($.trim(txtRegistroOrigen) == '') {
        toastr.error("Seleccione origen entrada.");
        $("#txtRegistroOrigen").focus();

    } else if ($.trim(txtRegistroMedio) == '') {
        toastr.error("Seleccione conocimiento de la oferta .");
        $("#txtRegistroMedio").focus();

    } else if ($.trim(txtRegistroAcudiente) == '') {
        toastr.error("Ingrese nombre del acudiente.");
        $("#txtRegistroAcudiente").focus();

    } else if ($.trim(txtRegistroTipoDocumento) == '') {
        toastr.error("Seleccione tipo documento.");
        $("#txtRegistroTipoDocumento").focus();

    } else if ($.trim(txtRegistroDocumentoAcudiente) == '') {
        toastr.error("Seleccione tipo documento.");
        $("#txtRegistroDocumentoAcudiente").focus();

    } else if ($.trim(txtRegistroNacimientoAcudiente) == '') {
        toastr.error("Seleccione fecha de nacimiento.");
        $("#txtRegistroNacimientoAcudiente").focus();

    } else if ($.trim(txtRegistroGeneroAcudiente) == '') {
        toastr.error("Seleccione genero.");
        $("#txtRegistroGeneroAcudiente").focus();

    } else if ($.trim(txtRegistroCelularAcudiente) == '') {
        toastr.error("Ingrese número de celular.");
        $("#txtRegistroCelularAcudiente").focus();

    } else if ($.trim(txtRegistroParentescoAcudiente) == '') {
        toastr.error("seleccione parentesco.");
        $("#txtRegistroParentescoAcudiente").focus();

    } else {
        $.ajax({
            url: "Marge/Inscripcion/GuardarInscripcion",
            type: "POST",
            data: {
                'txtRegistroIdentificacion': txtRegistroIdentificacion,
                'txtRegistroTipoIdentificacion': txtRegistroTipoIdentificacion,
                'txtRegistroNombreEstudiante': txtRegistroNombreEstudiante,
                'txtRegistroApellidoEstudiante': txtRegistroApellidoEstudiante,
                'txtRegistroEmail': txtRegistroEmail,
                'txtRegistroCelular': txtRegistroCelular,
                'txtRegistroTelefono': txtRegistroTelefono,
                'txtRegistroFechaNacimiento': txtRegistroFechaNacimiento,
                'txtRegistroBarrio': txtRegistroBarrio,
                'txtRegistroDireccion': txtRegistroDireccion,
                'txtRegistroCiudad': txtRegistroCiudad,
                'txtRegistroEstadoCivil': txtRegistroEstadoCivil,
                'txtRegistroDiscapacidad': txtRegistroDiscapacidad,
                'txtRegistroMulticultura': txtRegistroMulticultura,
                'txtRegistroTipoSangre': txtRegistroTipoSangre,
                'txtRegistroHijos': txtRegistroHijos,
                'txtRegistroEstrato': txtRegistroEstrato,
                'txtRegistroTransporte': txtRegistroTransporte,
                'txtRegistroZona': txtRegistroZona,
                'txtRegistroOcupacion': txtRegistroOcupacion,
                'txtRegistroEps': txtRegistroEps,
                'txtRegistroSede': txtRegistroSede,
                'txtRegistroPeriodo': txtRegistroPeriodo,
                'txtRegistroPrograma': txtRegistroPrograma,
                'txtRegistroHorario': txtRegistroHorario,
                'txtRegistroOrigen': txtRegistroOrigen,
                'txtRegistroConvenio': txtRegistroConvenio,
                'txtRegistroMedio': txtRegistroMedio,
                'txtRegistroAcudiente': txtRegistroAcudiente,
                'txtRegistroTipoDocumento': txtRegistroTipoDocumento,
                'txtRegistroDocumentoAcudiente': txtRegistroDocumentoAcudiente,
                'txtRegistroNacimientoAcudiente': txtRegistroNacimientoAcudiente,
                'txtRegistroGeneroAcudiente': txtRegistroGeneroAcudiente,
                'txtRegistroCelularAcudiente': txtRegistroCelularAcudiente,
                'txtRegistroParentescoAcudiente': txtRegistroParentescoAcudiente
            },
            dataType: "JSON",
            success: function(json) {

                if (json.success == true) {
                    mensaje("¡Felicidades!", "Tu inscripción ha sido exitosa hemos enviado un email a tu cuenta de correo eléctronico registrada, en la brevedad posible serás contactado por unos de nuestros funcionarios del departamento de admisión para proceder a realizar la matricula", "warning");
                    $("#Registrar-Inscripcion")[0].reset();
                    ContarRegistros();
                } else {
                    mensaje("¡Advertencia!", json.mensaje, "warning");

                }
            }
        });
    }
}

//funcion para cambiar el estado de las inscripciones
function FeEditEstado(codigo, estado) {
    var Mensaje;

    if (estado == 'off') {
        Mensaje = "¿Está seguro de realizar este proceso?";
    } else {
        Mensaje = "¿Está seguro de realizar este proceso?";
    }
    $('.mensajeconfirm').html(Mensaje);

    $("#confirmar-ok").attr("onclick", "confirmar(" + codigo + ",'" + estado + "')");
    $("#modalconfirmar").modal("show");
}

//funcion para confirmar estado
function confirmar(codigo, estado) {
    $('.desactivarC').fadeIn(500);
    $.ajax({
            url: "Marge/Inscripcion/CambiarEstadoInscripcion",
            type: "POST",
            data: { codUsuario: codigo, estado: estado }
        })
        //fin funcion para confirmar estado

    .done(function(json) {
            $('.desactivarC').fadeOut(500);
            if (json.success == true) {
                toastr.success("Información actualizada");
                $('#modalconfirmar').modal("hide");
                $('#tbl_inscritos').DataTable().ajax.reload();
                $('#tbl_eliminados').DataTable().ajax.reload();
                ListarEliminados();
                $("#buscar").val('');
                $("#filtrar").val('');
                $("#filtrarE").val('');
                ContarRegistros();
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

//fin función para agregar nueva eps
function GuardarEps() {
    var neps = $("#neps").val();

    if ($.trim(neps) == '') {
        toastr.error("Ingrese nombre eps.");
        $("#neps").focus();

    } else {
        $.ajax({
            url: "Marge/Inscripcion/GuardarEps",
            type: "POST",
            data: { 'neps': neps },
            dataType: "JSON",
            success: function(json) {
                if (json.success == true) {
                    toastr.success("Guardado exitosamente.");
                    $("#neps").val("");
                    $("#ModalEps").modal("hide");
                    combobox('txtRegistroEps', 'Marge/Inscripcion/CargarEps', 'Seleccione Eps..');

                } else {
                    mensaje("¡Advertencia!", json.mensaje, "warning");
                }
            }
        });
    }
}

//funcion para agregar un nuevo colegio
function GuardarColegio() {
    var ncolegio = $("#ncolegio").val();

    if ($.trim(ncolegio) == '') {
        toastr.error("Ingrese nombre colegio.");
        $("#ncolegio").focus();

    } else {
        $.ajax({
            url: "Marge/Inscripcion/GuardarColegio",
            type: "POST",
            data: { 'ncolegio': ncolegio },
            dataType: "JSON",
            success: function(json) {
                if (json.success == true) {
                    toastr.success("Guardado exitosamente.");
                    $("#ncolegio").val("");
                    $("#ModalColegio").modal("hide");
                    combobox('txtRegistroColegio', 'Marge/Inscripcion/CargarColegio', 'Seleccione Colegio...');

                } else {
                    mensaje("¡Advertencia!", json.mensaje, "warning");
                }
            }
        });
    }
}

//funcion para cargar la camara del navegador
function CargarCamara(id_inscripcion) {
    $("#Fid_inscripcion").val(id_inscripcion);
    $("#ModalCamara").modal("show");
}

//funcion para contar los registros inscritos, matriculados, eliminados
function ContarRegistros() {
    $.ajax({
        url: "Marge/Inscripcion/ContarMatriculados",
        dataType: "JSON",
        success: function(json) {
            if (json.success == true) {
                $("#Cmatricula").html(json.cantidad);
            }
        }
    });

    $.ajax({
        url: "Marge/Inscripcion/ContarInscritos",
        dataType: "JSON",
        success: function(json) {
            if (json.success == true) {
                $("#Cinscrito").html(json.cantidad);
            }
        }
    });

    $.ajax({
        url: "Marge/Inscripcion/ContarEliminados",
        dataType: "JSON",
        success: function(json) {
            if (json.success == true) {
                $("#Celiminado").html(json.cantidad);
            }
        }
    });

    $.ajax({
        url: "Marge/Inscripcion/ContarDocumentosPendientes",
        dataType: "JSON",
        success: function(json) {
            if (json.success == true) {
                $("#Cdocumento").html(json.cantidad);
            }
        }
    });

}

//funcion para actualizar documentos en los estudiantes matriculados
function ActualizarDocumentosMatricula() {
    var txtEidmatricula = $("#txtEidmatricula").val();
    var Ecc = $('#Ecc').is(":checked");
    var Ediploma = $('#Ediploma').is(":checked");
    var Eacta = $('#Eacta').is(":checked");
    var Ecertificado = $('#Ecertificado').is(":checked");

    $(".desactivarC").fadeIn(500);
    $.ajax({
        url: "Marge/Inscripcion/ActualizarDocumentosMatricula",
        type: "POST",
        data: {
            txtEidmatricula: txtEidmatricula,
            Ediploma: Ediploma,
            Ecc: Ecc,
            Eacta: Eacta,
            Ecertificado: Ecertificado
        },
        dataType: "JSON",
        success: function(json) {
            $(".desactivarC").fadeOut(500);
            if (json.success == true) {
                toastr.success("Información guardada exitosamente.");
                $("#ModalActualizarDocumento").modal("hide");
                $("#Editar-Documento")[0].reset();
                $('#tbl_pendientes').DataTable().ajax.reload();
                ContarRegistros();
                $(".desactivarC").fadeOut();
            } else {
                mensaje("¡Advertencia!", json.mensaje, "error");

            }
        }
    });
}

//funcion para el envio de email documentos faltantes
function EnviarEmailDocumentosFaltantes() {
    var txtidmatricula = $("#txtidmatricula").val();
    $(".desactivarC").fadeIn(500);
    $.ajax({
        url: "Marge/Inscripcion/EnviarEmailDocumentosFaltantes",
        type: "POST",
        data: { txtidmatricula: txtidmatricula },
        dataType: "JSON",
        success: function(json) {
            if (json.success == true) {
                toastr.success("Email enviado");
                $("#ModalEnviarEmailDocumento").modal("hide");
                $('#tbl_pendientes').DataTable().ajax.reload();
                $(".desactivarC").fadeOut();

            } else {
                mensaje("¡Advertencia!", json.mensaje, "error");

            }
        }
    });
}

//funcion actualizar inscripcion
function ActualizarInscripcion() {
    var txtEidinscripcion = $("#txtEidinscripcion").val();
    var txtERegistroPeriodo = $("#txtERegistroPeriodo").val();
    var txtERegistroSede = $("#txtERegistroSede").val();
    var txtERegistroPrograma = $("#txtERegistroPrograma").val();
    var txtERegistroHorario = $("#txtERegistroHorario").val();
    var txtERegistroConvenio = $("#txtERegistroConvenio").val();

    if ($.trim(txtERegistroSede) == '') {
        toastr.error("Seleccione sede.");
        $("#txtERegistroSede").focus();

    } else if ($.trim(txtERegistroPeriodo) == '') {
        toastr.error("Seleccione périodo.");
        $("#txtERegistroPeriodo").focus();

    } else if ($.trim(txtERegistroPrograma) == '') {
        toastr.error("Seleccione programa.");
        $("#txtERegistroPrograma").focus();

    } else if ($.trim(txtERegistroHorario) == '') {
        toastr.error("Seleccione horario.");
        $("#txtERegistroHorario").focus();

    } else if ($.trim(txtERegistroConvenio) == '') {
        toastr.error("Seleccione convenio.");
        $("#txtERegistroConvenio").focus();

    } else {
        $(".desactivarC").fadeIn(500);
        $.ajax({
            url: "Marge/Inscripcion/ActualizarInscripcion",
            type: "POST",
            data: {
                'txtEidinscripcion': txtEidinscripcion,
                'txtERegistroPeriodo': txtERegistroPeriodo,
                'txtERegistroSede': txtERegistroSede,
                'txtERegistroPrograma': txtERegistroPrograma,
                'txtERegistroHorario': txtERegistroHorario,
                'txtERegistroConvenio': txtERegistroConvenio
            },
            dataType: "JSON",
            success: function(json) {
                if (json.success == true) {
                    toastr.success(json.mensaje);
                    $("#ModalCambiarConvenio").modal("hide");
                    $(".desactivarC").fadeOut(500);
                    $("#Actualizar-Inscripcion")[0].reset();
                    $('#tbl_inscritos').DataTable().ajax.reload();
                    BusquedaEstudiantes();


                } else {
                    mensaje("¡Advertencia!", json.mensaje, "warning");
                }
            }
        });
    }
}
//funcion para la cargar del modal para el cambio del email del estudiante
function CargarCambiarEmail(id_inscripcion, email) {

    $("#id_email").val(id_inscripcion);
    $("#txtemailactual").val(email);
    $("#txtnemail").focus();
    $('#ModalCambiarEmail').modal("show");
}

//funcion para actualizar el email del estudiante
function Cambiaremail() {
    var id_email = $("#id_email").val();
    var txtnemail = $("#txtnemail").val();
    var mail = /^(([^<>()[\]\.,;:\s@\"]+(\.[^<>()[\]\.,;:\s@\"]+)*)|(\".+\"))@(([^<>()[\]\.,;:\s@\"]+\.)+[^<>()[\]\.,;:\s@\"]{2,})$/i;

    if ($.trim(txtnemail) == '') {
        toastr.error("Ingrese email estudiante.");
        $("#txtnemail").focus();

    } else if (!mail.test($.trim(txtnemail))) {
        toastr.error("Ingrese un correo electrónico valido");
        $("#txtnemail").focus();

    } else {
        $(".desactivarC").fadeIn(500);
        $.ajax({
            url: "Marge/Inscripcion/CambiarEmail",
            type: "POST",
            data: {
                'id_email': id_email,
                'txtnemail': txtnemail
            },
            dataType: "JSON",
            success: function(json) {
                if (json.success == true) {
                    toastr.success(json.mensaje);
                    $("#ModalCambiarEmail").modal("hide");
                    $("#Cambiar-Email")[0].reset();
                    BusquedaEstudiantes();
                } else {
                    mensaje("¡Advertencia!", json.mensaje, "warning");
                    $("#txtnemail").focus();
                }
                $(".desactivarC").fadeOut(500);
            }
        });
    }
}

//funcion para la carga del modal para el cambio de identidad

function CargarCambiarIdentidad(id_inscripcion, identidad, nombre_identidad) {

    $("#id_identidad").val(id_inscripcion);
    $("#txtidentidadactual").val(identidad);
    $("#txttipoidentidadactual").val(nombre_identidad);
    $('#ModalCambiarIdentidad').modal("show");
}

//funcion para el cambio de identidad

function CambiarIdentidad() {
    var id_identidad = $("#id_identidad").val();
    var txtnuevaidentidad = $("#txtnuevaidentidad").val();
    var txtnuevotipoidentidad = $("#txtnuevotipoidentidad").val();

    if ($.trim(txtnuevaidentidad) == '') {
        toastr.error("Ingrese la nueva identidad.");
        $("#txtnuevaidentidad").focus();
    } else if ($.trim(txtnuevotipoidentidad) == '') {
        toastr.error("Seleccion tipo identidad.");
        $("#txtnuevotipoidentidad").focus();

    } else {
        $(".desactivarC").fadeIn(500);
        $.ajax({
            url: "Marge/Inscripcion/CambiarIdentidad",
            type: "POST",
            data: {
                'id_identidad': id_identidad,
                'txtnuevaidentidad': txtnuevaidentidad,
                'txtnuevotipoidentidad': txtnuevotipoidentidad,
            },
            dataType: "JSON",
            success: function(json) {
                if (json.success == true) {
                    toastr.success(json.mensaje);
                    $("#ModalCambiarIdentidad").modal("hide");
                    $("#Cambiar-Identidad")[0].reset();
                    BusquedaEstudiantes();
                } else {
                    mensaje("¡Advertencia!", json.mensaje, "warning");
                    $("#txtnuevaidentidad").focus();
                }
                $(".desactivarC").fadeOut(500);
            }

        });
    }
}