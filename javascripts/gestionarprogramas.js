$(document).ready(function () {
    ListarInfoProgramas();
    combobox('RSelectAreaPrograma', 'Willie/Programas/CargarAreas', 'Seleccione una opción.');
    combobox('txtSelectAreaPrograma', 'Willie/Programas/CargarAreas', 'Seleccione una opción.');

    $('.dataTables_filter input[type="search"]').css({ 'width': '350px', 'display': 'inline-block' });

    $('[data-toggle="tooltip"]').tooltip();
    // $('#Rperfil').summernote();
    //  $('#txtperfil').summernote();


    $("#Rdiplomado").change(function () {
        var Rdiplomado = $("#Rdiplomado").val();
        if (Rdiplomado == 'si') {
            $("#Rmodulodiplomado").removeAttr('disabled');
            $("#Rmodulodiplomado").val('');
            $("#Rmodulodiplomado").focus();
        } else {
            $("#Rmodulodiplomado").attr('disabled', 'disabled');
            $("#Rmodulodiplomado").val(0);

        }

    });

    $("#Rrealizapractica").change(function () {
        var Rrealizapractica = $("#Rrealizapractica").val();
        if (Rrealizapractica == 'si') {
            $("#Rpractica").removeAttr('disabled');
            $("#Rpractica").val('');
            $("#Rpractica").focus();
        } else {
            $("#Rpractica").attr('disabled', 'disabled');
            $("#Rpractica").val(0);

        }

    });

    $("#txtRealizapractica").change(function () {
        var txtRealizapractica = $("#txtRealizapractica").val();
        if (txtRealizapractica == 'si') {
            $("#txtPractica").removeAttr('disabled');
            $("#txtPractica").val('');
            $("#txtPractica").focus();
        } else {
            $("#txtPractica").attr('disabled', 'disabled');
            $("#txtPractica").val(0);

        }

    });

    $("#txtdiplomado").change(function () {
        var txtdiplomado = $("#txtdiplomado").val();
        if (txtdiplomado == 'si') {
            $("#txtmodulodiplomado").removeAttr('disabled');
            $("#txtmodulodiplomado").val('');
            $("#txtmodulodiplomado").focus();
        } else {
            $("#txtmodulodiplomado").attr('disabled', 'disabled');
            $("#txtmodulodiplomado").val(0);

        }

    });

});

// datatable para listar los programas
function ListarInfoProgramas() {
    $('#tbl_programas').dataTable({
        ajax: "Willie/Programas/ListarProgramas",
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
            { "class": "center", "orderable": true }, //column 8
            { "class": "center", "orderable": false }, //column 9
        ],
        initComplete: function (oSettings, json) {
            // $('[data-rel="tooltip"]').tooltip(); 
        },
        "iDisplayLength": 20
    });
}


//funcion para confirmar estado de los salones
function corfirmar(codigo, est) {
    $('.desactivarC').fadeIn(500);
    $.ajax({
        url: "Willie/Programas/EditarEstadoProgramas",
        type: "POST",
        data: {
            'codUsuario': codigo,
            'estado': est
        }
    }).done(function (json) {
        $('#tbl_programas').DataTable().ajax.reload();
        $('.desactivarC').fadeOut(500);
        if (json.success == true) {
            toastr.success("Acción realizada exitosamente");
            $('#tbl_programas').DataTable().ajax.reload();
        } else {
            toastr.error("Request failed: " + json.mensaje);
        }
    }).fail(function (jqXHR, textStatus) {
        $('.desactivarC').fadeOut(500);
        toastr.error("Request failed: " + jqXHR.responseText);
    });
}

//función para cargar el modal de editar programas
function ModalEditarProgramas(id_programa, codigo_programa, nombre_programa, resolucion, valor_programa, valor_pension, valor_seguro, area, realizapractica, realizadiplomado, practica, seminario, diplomado, perfil) {
    $("#txtIdPrograma").val(id_programa);
    $("#txtcodigoPrograma").val(codigo_programa);
    $("#txtnombrePrograma").val(nombre_programa);
    $("#txtresolucionPrograma").val(resolucion);
    $("#txtValorPrograma").val(valor_programa);
    $("#txtValorPension").val(valor_pension);
    $("#txtValorSeguro").val(valor_seguro);
    $("#txtSelectAreaPrograma").val(area);
    $("#txtRealizapractica").val(realizapractica);
    $("#txtdiplomado").val(realizadiplomado);
    $("#txtPractica").val(practica);
    $("#txtSeminario").val(seminario);
    $("#txtmodulodiplomado").val(diplomado);
    $("#txtperfil").val(perfil);
    $("#modal-programas").modal("show");
    $("#btn-modal").attr("onclick", "ActualizarInfoProgramas();");
}

//función ajax para actualizar los programas
function ActualizarInfoProgramas() {
    var txtIdPrograma = $("#txtIdPrograma").val();
    var txtcodigoPrograma = $("#txtcodigoPrograma").val();
    var txtnombrePrograma = $("#txtnombrePrograma").val();
    var txtcodigoPrograma = $("#txtcodigoPrograma").val();
    var txtresolucionPrograma = $("#txtresolucionPrograma").val();
    var txtValorPrograma = $("#txtValorPrograma").val();
    var txtValorPension = $("#txtValorPension").val();
    var txtValorSeguro = $("#txtValorSeguro").val();
    var txtSelectAreaPrograma = $("#txtSelectAreaPrograma").val();
    var txtPractica = $("#txtPractica").val();
    var txtSeminario = $("#txtSeminario").val();
    var txtRealizapractica = $("#txtRealizapractica").val();
    var txtdiplomado = $("#txtdiplomado").val();
    var txtmodulodiplomado = $("#txtmodulodiplomado").val();
    var txtperfil = $("#txtperfil").val();
    var num = /^[0-9.]*$/;

    if ($.trim(txtnombrePrograma) == '') {
        toastr.error("Ingrese nombre del programa.");
        $("#txtnombrePrograma").focus();

    } else if ($.trim(txtcodigoPrograma) == '') {
        toastr.error("Ingrese código del programa.");
        $("#txtcodigoPrograma").focus();

    } else if ($.trim(txtresolucionPrograma) == '') {
        toastr.error("Ingrese resolcuion programa.");
        $("#txtresolucionPrograma").focus();

    } else if ($.trim(txtValorPrograma) == '') {
        toastr.error("Ingrese el valor del programa.");
        $("#txtValorPrograma").focus();
    } else if (!num.test($.trim(txtValorPrograma))) {
        toastr.error("ingrese solo números.");
        $("#txtValorPrograma").focus();

    } else if ($.trim(txtValorPension) == '') {
        toastr.error("Ingrese el valor pensión.");
        $("#txtValorPension").focus();
    } else if (!num.test($.trim(txtValorPension))) {
        toastr.error("ingrese solo números.");
        $("#txtValorPension").focus();

    } else if ($.trim(txtValorSeguro) == '') {
        toastr.error("Ingrese el valor seguro.");
        $("#txtValorSeguro").focus();
    } else if (!num.test($.trim(txtValorSeguro))) {
        toastr.error("ingrese solo números.");
        $("#txtValorSeguro").focus();

    } else if ($.trim(txtSelectAreaPrograma) == '') {
        toastr.error("Seleccione Area");
        $("#txtSelectAreaPrograma").focus();

    } else if ($.trim(txtRealizapractica) == '') {
        toastr.error("Seleccione ¿Realiza práctica?");
        $("#txtSeminario").focus();

    } else if ($.trim(txtPractica) == '') {
        toastr.error("Ingrese cantidad de módulos apto prática");
        $("#txtPractica").focus();

    } else if ($.trim(txtSeminario) == '') {
        toastr.error("Ingrese cantidad de seminarios");
        $("#txtSeminario").focus();

    } else if ($.trim(txtdiplomado) == '') {
        toastr.error("Seleccione ¿Realiza diplomado?");
        $("#txtdiplomado").focus();

    } else if ($.trim(txtmodulodiplomado) == '') {
        toastr.error("Ingrese cantidad de módulos para diplomado");
        $("#txtmodulodiplomado").focus();


    } else if ($.trim(txtperfil) == '') {
        toastr.error("Ingrese pérfil ocupacional");
        $("#txtperfil").focus();

    } else {
        $(".desactivarC").fadeIn(500);
        $.ajax({
            url: "Willie/Programas/ActualizarInfoProgramas",
            type: "POST",
            data: {
                'txtIdPrograma': txtIdPrograma,
                'txtnombrePrograma': txtnombrePrograma,
                'txtcodigoPrograma': txtcodigoPrograma,
                'txtresolucionPrograma': txtresolucionPrograma,
                'txtValorPrograma': txtValorPrograma,
                'txtValorPension': txtValorPension,
                'txtValorSeguro': txtValorSeguro,
                'txtSelectAreaPrograma': txtSelectAreaPrograma,
                'txtPractica': txtPractica,
                'txtSeminario': txtSeminario,
                'txtRealizapractica': txtRealizapractica,
                'txtdiplomado': txtdiplomado,
                'txtmodulodiplomado': txtmodulodiplomado,
                'txtperfil': txtperfil,
            },
            dataType: "JSON",
            success: function (json) {
                $(".desactivarC").fadeOut(500);
                if (json.success == true) {
                    toastr.success("Información actualizada");
                    $("#modal-programas").modal("hide");
                    $("#Modal-Programas")[0].reset();
                    $('#tbl_programas').DataTable().ajax.reload();
                } else {
                    mensaje("¡Advertencia!", json.mensaje, "error");
                }
            }
        });
    }
}


//función para cargar el modal de registrar programas
function ModalRegistroProgramas() {
    $("#Modal-Programas")[0].reset();
    $("#modal-programas").modal("show");
    $("#btn-modal").attr("onclick", "RegistrarInfoProgramas();");
    $("#modal-programas .modal-title").html("Agregar programa");
}

//función ajax para registrar los programas
function RegistrarInfoProgramas() {
    var RnombrePrograma = $.trim($("#txtnombrePrograma").val());
    var RcodigoPrograma = $.trim($("#txtcodigoPrograma").val());
    var RresolucionPrograma = $.trim($("#txtresolucionPrograma").val());
    var RSelectAreaPrograma = $.trim($("#txtSelectAreaPrograma").val());
    var RValorPrograma = $.trim($("#txtValorPrograma").val());
    var RValorPension = $.trim($("#txtValorPension").val());
    var RValorSeguro = $.trim($("#txtValorSeguro").val());
    var Rrealizapractica = $.trim($("#txtRealizapractica").val());
    var Rpractica = $.trim($("#txtPractica").val());
    var Rseminario = $.trim($("#txtSeminario").val());
    var Rdiplomado = $.trim($("#txtdiplomado").val());
    var Rmodulodiplomado = $.trim($("#txtmodulodiplomado").val());
    var Rperfil = $.trim($("#txtperfil").val());
    var num = /^[0-9.]*$/;

    if ($.trim(RnombrePrograma) == '') {
        toastr.error("Ingrese nombre del programa.");
        $("#txtnombrePrograma").focus();
    } else if ($.trim(RcodigoPrograma) == '') {
        toastr.error("Ingrese código del programa.");
        $("#txtcodigoPrograma").focus();

    } else if ($.trim(RresolucionPrograma) == '') {
        toastr.error("Ingrese resolcuion programa.");
        $("#txtresolucionPrograma").focus();

    } else if ($.trim(RValorPrograma) == '') {
        toastr.error("Ingrese el valor del programa.");
        $("#txtValorPrograma").focus();
    } else if (!num.test($.trim(RValorPrograma))) {
        toastr.error("ingrese solo números.");
        $("#txtValorPrograma").focus();

    } else if ($.trim(RValorPension) == '') {
        toastr.error("Ingrese el valor pensión.");
        $("#txtValorPension").focus();
    } else if (!num.test($.trim(RValorPension))) {
        toastr.error("ingrese solo números.");
        $("#txtValorPension").focus();

    } else if ($.trim(RValorSeguro) == '') {
        toastr.error("Ingrese el valor seguro.");
        $("#txtValorSeguro").focus();
    } else if (!num.test($.trim(RValorSeguro))) {
        toastr.error("ingrese solo números.");
        $("#txtValorSeguro").focus();

    } else if ($.trim(RSelectAreaPrograma) == '') {
        toastr.error("Seleccione Area");
        $("#txtSelectAreaPrograma").focus();

    } else if ($.trim(Rrealizapractica) == '') {
        toastr.error("Seleccione ¿Realiza práctica?.");
        $("#txtRealizapractica").focus();

    } else if ($.trim(Rpractica) == '') {
        toastr.error("Ingrese cantidad de módulos aptos para prática.");
        $("#txtPractica").focus();

    } else if ($.trim(Rseminario) == '') {
        toastr.error("Ingrese cantidad de seminarios para prática.");
        $("#txtSeminario").focus();

    } else if ($.trim(Rdiplomado) == '') {
        toastr.error("Seleccione ¿Realiza diplomado?.");
        $("#txtdiplomado").focus();

    } else if ($.trim(Rmodulodiplomado) == '') {
        toastr.error("Ingrese cantidad módulo para diplomado.");
        $("#txtmodulodiplomado").focus();

    } else if ($.trim(Rperfil) == '') {
        toastr.error("Ingrese el pérfil ocupacional.");
        $("#txtperfil").focus();

    } else {
        $(".desactivarC").fadeIn(500);
        $.ajax({
            url: "Willie/Programas/RegistrarInfoProgramas",
            type: "POST",
            data: {
                'RnombrePrograma': RnombrePrograma,
                'RcodigoPrograma': RcodigoPrograma,
                'RresolucionPrograma': RresolucionPrograma,
                'RValorPrograma': RValorPrograma,
                'RValorPension': RValorPension,
                'RValorSeguro': RValorSeguro,
                'RSelectAreaPrograma': RSelectAreaPrograma,
                'Rrealizapractica': Rrealizapractica,
                'Rdiplomado': Rdiplomado,
                'Rmodulodiplomado': Rmodulodiplomado,
                'Rpractica': Rpractica,
                'Rseminario': Rseminario,
                'Rperfil': Rperfil
            },
            dataType: "JSON",
            success: function (json) {
                $(".desactivarC").fadeOut(500);
                if (json.success == true) {
                    toastr.success("Información registrada");
                    $("#modal-programas").modal("hide");
                    $("#Modal-Programas")[0].reset();
                    $('#tbl_programas').DataTable().ajax.reload();
                } else {
                    mensaje("¡Advertencia!", json.mensaje, "error");

                }
            }
        });
    }
}

//fin función ajax para actualizar los programas
function abrirNuevoModulo() {
    $("#nueva").fadeIn(500);
}