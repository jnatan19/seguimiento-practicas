$(document).ready(function () {
    CargarProgramaSedes();
    ListarConvenios();
    $('[data-mask]').inputmask();
    $('[data-toggle="tooltip"]').tooltip();
    $('.dataTables_filter input[type="search"]').css({ 'width': '350px', 'display': 'inline-block' });
});

$("#Rvalordescuento").change(function () {
    var Rvalordescuento = $("#Rvalordescuento").val();
    var num = /^[0-9.]*$/;
    if(Rvalordescuento.match(num)){
        if (parseInt(Rvalordescuento) > 100 || parseInt(Rvalordescuento) < 0) {
            toastr.error("Valor de descuento no puede ser mayor a 100 0 menor a 0");
            $("#Rvalordescuento").val('');
            $("#Rvalordescuento").focus();
        }
    } else {
        toastr.error("No es un dato valido");
        $("#Rvalordescuento").val('');
        $("#Rvalordescuento").focus();
    }
});

$("#Eporcentajedescuento").change(function () {
    var Rvalordescuento = $("#Eporcentajedescuento").val();
    var num = /^[0-9.]*$/;
    if(Rvalordescuento.match(num)){
        if (parseInt(Rvalordescuento) > 100 || parseInt(Rvalordescuento) < 0) {
            toastr.error("Valor de descuento no puede ser mayor a 100 0 menor a 0");
            $("#Eporcentajedescuento").val('');
            $("#Eporcentajedescuento").focus();
        }
    } else {
        toastr.error("No es un dato valido");
        $("#Eporcentajedescuento").val('');
        $("#Eporcentajedescuento").focus();
    }
});

// datatable para listar los programas
function ListarConvenios() {
    $('#tbl_convenio').dataTable({
        ajax: "Oliva/Convenios/ListarConvenios",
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

        /*rowCallback: function(row, data) {
            if (data[7] == 'Deshabilitado') {
                $($(row).find("td")[0]).css("color", "#359909");
                $($(row).find("td")[1]).css("color", "#359909");
                $($(row).find("td")[2]).css("color", "#359909");
                $($(row).find("td")[3]).css("color", "#359909");
                $($(row).find("td")[4]).css("color", "#359909");
                $($(row).find("td")[5]).css("color", "#359909");
                $($(row).find("td")[6]).css("color", "#359909");
                $($(row).find("td")[7]).css("color", "#359909");

            }
        },*/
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
            { "class": "center", "orderable": true }, //column 3
            { "class": "center", "orderable": true }, //column 4
            //{ "class": "center", "orderable": true }, //column 5
            //{ "class": "center", "orderable": true }, //column 6
            { "class": "center", "orderable": true }, //column 7
            { "class": "center", "orderable": true }, //column 7
            { "class": "center", "orderable": false }, //column 7

        ],
        initComplete: function (oSettings, json) {
            // $('[data-rel="tooltip"]').tooltip(); 
        },
        "iDisplayLength": 10
    });
}

//función para cargar el modal editar convenios
function ModalEditarConvenios(id_convenio, codigo, descripcion, descuento) {
    $("#id_convenio").val(id_convenio);//
    $("#Ecodigo").val(codigo);//
    $("#Edescripcion").val(descripcion);//
    $("#Eporcentajedescuento").val(descuento);//
    $("#editar-convenios").modal("show");
}

//función ajax para actualizar convenios
function ActualizarConvenios() {
    var id_convenio = $("#id_convenio").val();
    var Edescripcion = $("#Edescripcion").val();
    var Ecodigo = $("#Ecodigo").val();
    var Eporcentajedescuento = $("#Eporcentajedescuento").val();

    if ($.trim(Edescripcion) == '') {
        toastr.error("Ingrese descripción convenio");
        $("#Edescripcion").focus();
    } else if ($.trim(Evalordescuentoconvenio) == '') {
        toastr.error("Ingrese descuento convenio");
        $("#Evalordescuentoconvenio").focus();
    } else {
        $(".desactivarC").fadeIn(500);
        $.ajax({
            url: "Oliva/Convenios/ActualizarConvenios",
            type: "POST",
            data: {
                'id_convenio': id_convenio,
                'Edescripcion': Edescripcion,
                'Eporcentajedescuento': Eporcentajedescuento,
            },
            dataType: "JSON",
            success: function (json) {
                $(".desactivarC").fadeOut(500);
                if (json.success == true) {
                    toastr.success("Información actualizada correctamente");
                    $('#tbl_convenio').DataTable().ajax.reload();
                    $("#editar-convenios").modal("hide");
                    $("#Editar-Convenios")[0].reset();
                } else {
                    toastr.error(json.mensaje);
                }
            }
        });
    }
}
//fin función 

//función cargar modal ingresar conmvenios
function ModalRegistrarConvenios() {
    $("#Registrar-Convenios")[0].reset();
    $("#registrar-convenios").modal("show");
}
//fin función para cargar el modal de registrar programas
//función ajax para registrar los programas
function RegistrarConvenios() {
    var Rcodigo = $("#Rcodigo").val();
    var Rdescripcion = $("#Rdescripcion").val();
    var Rsede = $("#Rsede").val();
    var Rprograma = $("#Rprograma").val();
    var Rvalordescuento = $("#Rvalordescuento").val();
    var Rpordescuento = $("#Rpordescuento").val();
    var Rvalorpensiondescuento = $("#Rvalorpensiondescuento").val();
    var Restado = $("#Restado").val();

    var num = /^[0-9.]*$/;

    if ($.trim(Rcodigo) == '') {
        toastr.error("Ingrese código convenio.");
        $("#Rcodigo").focus();

    } else if ($.trim(Rdescripcion) == '') {
        toastr.error("Ingrese descripción convenio");
        $("#Rdescripcion").focus();

    } else if ($.trim(Rsede) == '') {
        toastr.error("seleccione sede convenio");
        $("#Rsede").focus();

    } else if ($.trim(Rprograma) == '') {
        toastr.error("seleccione sede convenio");
        $("#Rprograma").focus();

    } else if ($.trim(Rvalordescuento) == '') {
        toastr.error("Ingrese valor del descuento");
        $("#Rvalordescuento").focus();

    } else if ($.trim(Restado) == '') {
        toastr.error("selecciones Estado");
        $("#Restado").focus();

    } else {
        $(".desactivarC").fadeIn(500);
        $.ajax({
            url: "Oliva/Convenios/RegistrarConvenios",
            type: "POST",
            data: {
                'Rcodigo': Rcodigo,
                'Rdescripcion': Rdescripcion,
                'Rsede': Rsede,
                'Rprograma': Rprograma,
                'Rvalordescuento': Rvalordescuento,
                'Rpordescuento': Rpordescuento,
                'Rvalorpensiondescuento': Rvalorpensiondescuento,
                'Restado': Restado,

            },
            dataType: "JSON",
            success: function (json) {
                $(".desactivarC").fadeOut(500);
                if (json.success == true) {
                    toastr.success("Información registrada exitosamente.");
                    $('#tbl_convenio').DataTable().ajax.reload();
                    $("#registrar-convenios").modal("hide");
                    $("#Registrar-Convenios")[0].reset();
                } else {
                    mensaje("¡Advertencia!", json.mensaje, "warning");
                    $(".desactivarC").fadeOut(500);

                }
            }
        });
    }
}


//funcion para confirmar estado
function confirmar(codigo, est) {
    $('.desactivarC').fadeIn(500);
    $.ajax({
        url: "Oliva/Convenios/EditarEstadoConvenios",
        type: "POST",
        data: { 
            codUsuario: codigo, 
            estado: est 
        }
    }).done(function (json) {
        $('#tbl_convenio').DataTable().ajax.reload();
        $('.desactivarC').fadeOut(500);
        if (json.success == true) {
            toastr.success("Acción realizada exitosamente", "Señor de Usuarios");
            $('#tbl_sedes').DataTable().ajax.reload();

        } else {
            //toastr.success("Acción realizada exitosamente", "Señor de Usuarios");
            toastr.error("Request failed: " + json.mensaje);

        }
    }).fail(function (jqXHR, textStatus) {
        $('.desactivarC').fadeOut(500);
        toastr.error("Request failed: " + jqXHR.responseText);
    });
}
//fin editar estado de las convenios

//funcion cargar los programas por convenios 
function CargarProgramaSedes() {
    $("#Rsede").change(function () {
        var sede = $("#Rsede").val();
        combobox('Rprograma', 'Marge/Inscripcion/CargarProgramas?sedes=' + sede, 'Seleccione un programa...');
    });

}