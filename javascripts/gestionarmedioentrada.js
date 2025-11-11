$(document).ready(function() {
    //  ListarMedio();
    combobox('proceso', 'Maggi/Entrada/CargarProcesos', 'Seleccione ...');
    combobox('asesor', 'Maggi/Entrada/CargarAsesor', 'Seleccione ...');
    combobox('actividad', 'Maggi/Entrada/CargarActvidades', 'Seleccione ...');

    ListarMedioEntradaInterno();
    ListarMedioEntradaAsesor();

    $("#divinterno").hide();
    $("#divlider").hide();

    //funcion para la carga dinamica de asesores o internos
    $("#origenmedio").change(function() {
        var origenmedio = $("#origenmedio").val();

        if ($.trim(origenmedio) == 'ASESOR') {
            combobox('asesor', 'Maggi/Entrada/CargarAsesor', 'Seleccione ...');
            $("#divasesor").show();
            $("#divlider").show();
            $("#divinterno").hide();
        } else if ($.trim(origenmedio) == 'INTERNO') {
            combobox('actividad', 'Maggi/Entrada/CargarActvidades', 'Seleccione ...');

            $("#divasesor").hide();
            $("#divlider").hide();
            $("#divinterno").show();
        }

    });


    //cargar lideres de procesos segun el procesos seleccionado
    $("#proceso").change(function() {
        var proceso = $("#proceso").val();
        $.ajax({
            url: "Maggi/Entrada/BuscarIdMedio",
            dataType: "JSON",
            success: function(response) {
                if (response.success == true) {
                    var id_medio = response.id_medio;
                    var medio = parseInt(id_medio) + parseInt(1);;
                    $("#idmediomax").val(medio);
                    combobox('lider', 'Maggi/Entrada/CargarLideres?procesos=' + proceso, 'Seleccione ...');
                }
            }
        });

    });


    $("#asesor").change(function() {
        var asesor = $("#asesor").val();
        var url = location.host;
        var protocolo = location.protocol;
        var link = protocolo + '//' + url + '/' + 'inscribete';
        var pre_link = protocolo + '//' + url + '/' + 'preinscripcion';
        $("#link").val(link);
        $("#pre_link").val(pre_link);
    });

    //validar la entrada de asesores en la base de datos
    /*$("#asesor").change(function() {
             var asesor = $("#asesor").val();
            $.ajax({
                url: "Maggi/Entrada/ValidarEntradaAsesor",
                type: "POST",
                data: {'asesor':asesor},
                dataType: "JSON",
                success: function(json) {
                    if (json.success == true) {
                           toastr.success(json.mensaje);          
                        } else {
                           swal("Advertencia",json.mensaje,"warning");
                        $("#asesor").val("");
                     
                    }
                }
            })
        });

    //validar la entrada de asesores en la base de datos
    $("#actividad").change(function() {
             var actividad = $("#actividad").val();
            $.ajax({
                url: "Maggi/Entrada/ValidarEntradaInterna",
                type: "POST",
                data: {'actividad':actividad},
                dataType: "JSON",
                success: function(json) {
                    if (json.success == true) {
                        swal("Advertencia",json.mensaje,"warning");
                        $("#asesor").val("");
                    }else{
                    toastr.success("Actividad es valida.");
                }
               }
            })
        });*/


});


function ListarMedioEntradaInterno() {
    $('#tbl_entrada_interna').dataTable().fnDestroy();

    $('#tbl_entrada_interna').dataTable({
        ajax: "Maggi/Entrada/ListarMedioEntradaInterno",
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

        ],
        initComplete: function(oSettings, json) {
            // $('[data-rel="tooltip"]').tooltip(); 
        },
        "iDisplayLength": 10
    });
}



function ListarMedioEntradaAsesor() {
    $('#tbl_entrada_asesor').dataTable().fnDestroy();

    $('#tbl_entrada_asesor').dataTable({
        ajax: "Maggi/Entrada/ListarMedioEntradaAsesor",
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

        ],
        initComplete: function(oSettings, json) {
            // $('[data-rel="tooltip"]').tooltip(); 
        },
        "iDisplayLength": 10
    });
}



//función para cargar el modal de editar
function ModalEditarMedio(idmedio, eorigenmedio, enombremedio, eestadomedio) {
    $("#idmedio").val(idmedio);
    $("#eorigenmedio").val(eorigenmedio);
    $("#enombremedio").val(enombremedio);
    $("#eestadomedio").val(eestadomedio);
    $("#editar-medio").modal("show");
}
//función para cargar el modal de editar

//funcion para la actualizacion de los medios de entrada
function EditarMedio() {
    var idmedio = $("#idmedio").val();
    var enombremedio = $("#enombremedio").val();
    var eorigenmedio = $("#eorigenmedio").val();
    var eestadomedio = $("#eestadomedio").val();

    if ($.trim(eorigenmedio) == '') {
        toastr.error("Por favor, origen de entrada.");
        $("#eorigenmedio").focus();

    } else if ($.trim(enombremedio) == '') {
        toastr.error("Por favor, ingrese el nombre del medio de entrada.");
        $("#enombremedio").focus();

    } else if ($.trim(eestadomedio) == '') {
        toastr.error("Por favor, seleccione estado.");
        $("#eestadomedio").focus();

    } else {
        $(".desactivarC").fadeIn(500);

        $.ajax({
            url: "Maggi/Entrada/EditarMedio",
            type: "POST",
            data: {
                'idmedio': idmedio,
                'eorigenmedio': eorigenmedio,
                'enombremedio': enombremedio,
                'eestadomedio': eestadomedio,
            },
            dataType: "JSON",
            success: function(medio) {
                $(".desactivarC").fadeOut(500);
                if (medio.success == true) {
                    toastr.success("Información actualizada correctamente.");
                    $("#editar-medio").modal("hide");
                    $('#tbl_medioEntrada').DataTable().ajax.reload();
                    $("#Editar-Medio")[0].reset();
                } else {
                    toastr.error(medio.mensaje);
                }

            }
        })
    }
}
//fin funcion para la actualizacion de sedes

// función para cargar el modal de registro de sedes
function ModalRegistrarMedio() {
    $("#registrar-medio").modal("show");
    $("#Registrar-Medio")[0].reset();
}
//fin función para cargar el modal de registro de sedes

// función para el llamdo de las funciones de tipos de registros de medios de netrada de estudiantes
function RegistrarMedio() {
    var origenmedio = $("#origenmedio").val();
    if ($.trim(origenmedio) == '') {
        toastr.error("Seleccione origen.");
        $("#origenmedio").focus();
    } else {
        if ($.trim(origenmedio) == 'ASESOR') {
            RegistrarMedioA();
        } else if ($.trim(origenmedio) == 'INTERNO') {
            RegistrarMedioI();
        }
    }
}
//fin función




function RegistrarMedioI() {
    var origenmedio = $("#origenmedio").val();
    var proceso = $("#proceso").val();
    var actividad = $("#actividad").val();
    var estadomedio = $("#estadomedio").val();
    var idmediomax = $("#idmediomax").val();

    if ($.trim(origenmedio) == '') {
        toastr.error("Seleccione origen.");
        $("#origenmedio").focus();

    } else if ($.trim(proceso) == '') {
        toastr.error("Seleccione proceso.");
        $("#proceso").focus();

    } else if ($.trim(actividad) == '') {
        toastr.error("Seleccione actividad.");
        $("#actividad").focus();

    } else if ($.trim(estadomedio) == '') {
        toastr.error("Seleccione estado.");
        $("#estadomedio").focus();

    } else {
        $(".desactivarC").fadeIn(500);

        $.ajax({
            url: "Maggi/Entrada/RegistrarMedioI",
            type: "POST",
            data: {
                'origenmedio': origenmedio,
                'proceso': proceso,
                'estadomedio': estadomedio,
            },
            dataType: "JSON",
            success: function(json) {
                $(".desactivarC").fadeOut(500);
                if (json.success == true) {
                    $.ajax({
                        url: "Maggi/Entrada/RegistrarEntradaInterna",
                        type: "POST",
                        data: {
                            'idmediomax': idmediomax,
                            'actividad': actividad
                        },
                        dataType: "JSON",
                        success: function(json) {
                            $(".desactivarC").fadeOut(500);
                            if (json.success == true) {
                                toastr.success("Información registrada exitosamente.");
                                $("#registrar-medio").modal("hide");
                                $("#Registrar-Medio")[0].reset();
                                $('#tbl_entrada_interna').DataTable().ajax.reload();
                            }
                        }
                    });
                } else {
                    mensaje("Advertencia", json.mensaje, "warning");

                }
            }
        });
    }
}
//fin función



// función para el registros de medios de entrada tipo asesor
function RegistrarMedioA() {
    var origenmedio = $("#origenmedio").val()
    var proceso = $("#proceso").val()
    var asesor = $("#asesor").val()
    var estadomedio = $("#estadomedio").val();
    var idmediomax = $("#idmediomax").val();
    var link = $("#link").val();
    var pre_link = $("#pre_link").val();
    var lider = $("#lider").val();

    if ($.trim(origenmedio) == '') {
        toastr.error("Seleccione origen.");
        $("#origenmedio").focus();

    } else if ($.trim(proceso) == '') {
        toastr.error("Seleccione proceso.");
        $("#proceso").focus();
    } else if ($.trim(asesor) == '') {
        toastr.error("Seleccione asesor.");
        $("#asesor").focus();

    } else if ($.trim(lider) == '') {
        toastr.error("Seleccione lider de proceso.");
        $("#lider").focus();

    } else if ($.trim(estadomedio) == '') {
        toastr.error("Seleccione estado.");
        $("#estadomedio").focus();

    } else {
        $(".desactivarC").fadeIn(500);

        $.ajax({
            url: "Maggi/Entrada/RegistrarMedioA",
            type: "POST",
            data: {
                'origenmedio': origenmedio,
                'proceso': proceso,
                'estadomedio': estadomedio,
            },
            dataType: "JSON",
            success: function(json) {
                $(".desactivarC").fadeOut(500);
                if (json.success == true) {
                    $.ajax({
                        url: "Maggi/Entrada/RegistrarEntradaAsesor",
                        type: "POST",
                        data: {
                            'idmediomax': idmediomax,
                            'asesor': asesor,
                            'lider': lider,
                            'link': link,
                            'pre_link': pre_link
                        },
                        dataType: "JSON",
                        success: function(json) {
                            $(".desactivarC").fadeOut(500);
                            if (json.success == true) {
                                toastr.success("Información registrada exitosamente.");
                                $("#Registrar-Medio")[0].reset();
                                $("#registrar-medio").modal("hide");
                                ListarMedioEntradaAsesor();
                            }
                        }
                    });
                } else {
                    mensaje("Advertencia", json.mensaje, "warning");

                }
            }
        });
    }
}
//fin función para el registro de medios de entrada


function FeEditEstado(codigo, estado) {

    var Mensaje;

    if (estado == 'on') {
        Mensaje = "¿Está seguro de Habilitar este registro?";

    } else {
        Mensaje = "¿Está seguro de Deshabilitar este registro?";
    }
    $('.mensajeconfirm').html(Mensaje);

    $("#confirmar-ok").attr("onclick", "confirmarInterno(" + codigo + ",'" + estado + "')");
    $("#modalconfirmar").modal("show");
}



/// funcion para editar el estado de lo smedio de entrada

//funcion para confirmar estado

function confirmarInterno(codigo, estado) {

    $('.desactivarC').fadeIn(500);
    $.ajax({
        url: "Maggi/Entrada/EditarEstadoMedioInterno",
        type: "POST",
        data: {
            codigo: codigo,
            estado: estado,
        },

        dataType: "JSON",
        success: function(json) {
            $(".desactivarC").fadeOut(500);
            if (json.success == true) {
                toastr.success(json.mensaje);
                $('#modalconfirmar').modal("hide");
                $('#tbl_entrada_interna').DataTable().ajax.reload();
            } else {
                mensaje("Advertencia", json.mensaje, "warning");

            }
        }


    });
}

//funcion para el cambio de estado de los link de asesorewas
function FeEditEstadoLink(codigo, estado) {

    var Mensaje;

    if (estado == 'on') {
        Mensaje = "¿Está seguro de Habilitar este registro?";

    } else {
        Mensaje = "¿Está seguro de Deshabilitar este registro?";
    }
    $('.mensajeconfirm').html(Mensaje);

    $("#confirmarlink").attr("onclick", "confirmarLink(" + codigo + ",'" + estado + "')");
    $("#modalconfirmarLink").modal("show");
}

//funcion para confirmar estado
function confirmarLink(codigo, estado) {
    $('.desactivarC').fadeIn(500);
    $.ajax({
        url: "Maggi/Entrada/EditarEstadoMedioAsesor",
        type: "POST",
        data: {
            codigo: codigo,
            estado: estado,
        },

        dataType: "JSON",
        success: function(json) {
            $(".desactivarC").fadeOut(500);
            if (json.success == true) {
                toastr.success(json.mensaje);
                $('#modalconfirmarLink').modal("hide");
                $('#tbl_entrada_asesor').DataTable().ajax.reload();
            } else {
                mensaje("Advertencia", json.mensaje, "warning");

            }
        }


    });
}

//funcion para envio de email al asesor 
function EnviarEmailAsesor(asesor) {
    $('.desactivarC').fadeIn(500);
    $.ajax({
        url: "Maggi/Entrada/EnviarEmailAsesor?Rasesor=" + asesor,
        type: "GET",
        dataType: "JSON",
        success: function(json) {

            if (json.success == true) {
                toastr.success(json.mensaje);
                $('#tbl_entrada_asesor').DataTable().ajax.reload();
            } else {
                mensaje("Advertencia", json.mensaje, "warning");
            }
            $(".desactivarC").fadeOut(500);
        }
    });
}