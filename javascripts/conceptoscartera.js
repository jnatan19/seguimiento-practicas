$(document).ready(function() {
    listarConceptos();
});

function cambioEnunciadoTipo(tipo_concepto) {//hecho
    
    if (tipo_concepto == "1") {
        $("#tipo_concepto_explicacion").html("Corresponde a un pago que será asignado al capital del programa<br><br>");
    } else if (tipo_concepto == "0") {
        $("#tipo_concepto_explicacion").html("Corresponde a un pago que será asignado como pago externo al programa<br><br>");
    } else if (tipo_concepto == "") {
        $("#tipo_concepto_explicacion").html("");
    }
}

$("#tipo_concepto").change(function(){//hecho
    var tipo_concepto = $("#tipo_concepto").val();
    cambioEnunciadoTipo(tipo_concepto);
});

$("#valor_concepto").change(function(){//hecho
    test_numerico("valor_concepto");
});

function CRUDconcepto(id, nombre, descripcion, valor, estado, tipo_concepto, accion) {//hecho
    vaciarCampos();
    $("#modal_general").modal("show")
    $("#accion").val(accion);
    $("#id_concepto").val(id);
    setTimeout(() => {
        if (id != undefined) {
            if (accion == "update") {
                $("#btn_general").html("Editar");
                document.getElementById("btn_general").setAttribute("class", "btn btn-warning pull-right");
                $("#cuerpo_modal_general").show();
                $("#cuerpo_modal_general_eliminar").hide();
                $("#titulo_modal_general").html("Editar concepto");
                $("#nombre_concepto").val(nombre);
                $("#descripcion_concepto").val(descripcion);
                $("#valor_concepto").val(valor);
                $("#estado_concepto").val(estado);
                $("#tipo_concepto").val(tipo_concepto);
                cambioEnunciadoTipo(tipo_concepto);
            } else if (accion == "delete") {
                document.getElementById("btn_general").setAttribute("class", "btn btn-danger pull-right");
                $("#btn_general").html("Eliminar");
                $("#cuerpo_modal_general").hide();
                $("#cuerpo_modal_general_eliminar").show();
                $("#titulo_modal_general").html("Eliminar concepto");
            }
        } else {
            $("#btn_general").html("Guardar");
            document.getElementById("btn_general").setAttribute("class", "btn btn-primary pull-right");
            $("#cuerpo_modal_general").show();
            $("#cuerpo_modal_general_eliminar").hide();
            $("#titulo_modal_general").html("Crear concepto");
            $("#accion").val("create");
        }
    }, 100);
}

function confirmar_CRUDconcepto() {
    var accion = $("#accion").val();
    var id = $("#id_concepto").val();
    var nombre_concepto = ($.trim($("#nombre_concepto").val())).toUpperCase();
    var descripcion_concepto = ($.trim($("#descripcion_concepto").val())).toUpperCase();
    var valor_concepto = $("#valor_concepto").val();
    var estado_concepto = $("#estado_concepto").val();
    var tipo_concepto = $("#tipo_concepto").val();
    if (accion == "update") {//listo
        if (verificarLlenado()) {
            $.ajax({
                url: "Pasando/Cuchilla/editarConcepto",
                type: "POST",
                data: {
                    "id_concepto": id,
                    "nombre_concepto": nombre_concepto,
                    "descripcion_concepto": descripcion_concepto,
                    "valor_concepto": valor_concepto,
                    "estado_concepto": estado_concepto,
                    "tipo_concepto": tipo_concepto
                },
                dataType: "JSON",
                success: function (json) {
                    if (json.success === true) {
                        toastr.success(json.mensaje);
                        $("#modal_general").modal("hide");
                        $('#tbl_conceptos').DataTable().ajax.reload();
                    } else {
                        toastr.error(json.mensaje);
                    }
                },
            });
        }
    } else if (accion == "delete") {
        /*  */
        $.ajax({
            url: "Pasando/Cuchilla/eliminarConcepto",
            type: "POST",
            data: {
                "id_concepto": id
            },
            dataType: "JSON",
            success: function (json) {
                if (json.success === true) {
                    toast8r.success(json.mensaje);
                    $("#modal_general").modal("hide");
                    $('#tbl_conceptos').DataTable().ajax.reload();
                } else {
                    toastr.error(json.mensaje);
                }
            },
        });
        /*  */
    } else if (accion == "create") {//listo
        if (verificarLlenado()) {
            $.ajax({
                url: "Pasando/Cuchilla/agregarConcepto",
                type: "POST",
                data: {
                    "nombre_concepto": nombre_concepto,
                    "descripcion_concepto": descripcion_concepto,
                    "valor_concepto": valor_concepto,
                    "estado_concepto": estado_concepto,
                    "tipo_concepto": tipo_concepto
                },
                dataType: "JSON",
                success: function (json) {
                    if (json.success === true) {
                        toastr.success(json.mensaje);
                        $("#modal_general").modal("hide");
                        $('#tbl_conceptos').DataTable().ajax.reload();
                    } else {
                        toastr.error(json.mensaje);
                    }
                },
            });
        }
    }
}

function verificarLlenado() {
    var aval = true;
    var nombre_concepto = $.trim($("#nombre_concepto").val());
    var descripcion_concepto = $.trim($("#descripcion_concepto").val());
    var estado_concepto = $("#estado_concepto").val();
    var tipo_concepto = $("#tipo_concepto").val();
    var valor = $("#valor_concepto").val();
    if (nombre_concepto == "") {
        $("#nombre_concepto").focus();
        toastr.error("Escriba un nombre para el concepto");
        aval = false;
    } else if (descripcion_concepto == "") {
        $("#descripcion_concepto").focus();
        toastr.error("Escriba una descripción para el concepto");
        aval = false;
    } else if (valor == "") {
        $("#valor_concepto").focus();
        toastr.error("Escriba un valor para el concepto");
        aval = false;
    } else if (tipo_concepto == "") {
        $("#tipo_concepto").focus();
        toastr.error("Elija el tipo de concepto");
        aval = false;
    } else if (estado_concepto == "") {
        $("#estado_concepto").focus();
        toastr.error("Elija un estado para el concepto");
        aval = false;
    }
    return aval;
}

function vaciarCampos() {
    $("#id_concepto").val("");
    $("#nombre_concepto").val("");
    $("#descripcion_concepto").val("");
    $("#estado_concepto").val("");
    $("#valor_concepto").val("");
    //$("#tipo_concepto").val("");
    $("#tipo_concepto_explicacion").html("");
}
 
function listarConceptos() {
    $("#tbl_conceptos").DataTable({
        ajax: "Pasando/Cuchilla/ListarConceptos",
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
        "searching": true,
        "aaSorting": [
            [0, 'asc']
        ],
        "aLengthMenu": [
            [10, 15, 20, -1],
            [10, 15, 20, "Todos"]
        ],
        "columns": [
            { "orderable": true, "class": "text-center" },
            { "orderable": true },
            { "orderable": true },
            { "orderable": true },
            { "orderable": true },
            { "orderable": false, "class": "text-center" },
        ],
        "iDisplayLength": 10

    });
}