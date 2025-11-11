/*
javascript de links para los colegios
*/







$(document).ready(function() {
    $(".desactivarC").fadeIn(500);
    combobox('colegio', 'VuelaLaPaloma/DeSuPalomar/cargarColegios', 'Seleccione un colegio');
    combobox('persona', 'VuelaLaPaloma/DeSuPalomar/cargarEncargadosArticulacion', 'Selecione persona');
    let copiarTextArea = document.getElementById("copiarTextArea");
    copiarTextArea.style="";
    copiarTextArea.style.position = "absolute";
    copiarTextArea.style.left = "-9999px";
    $('.select2').select2();
    listarProgramasPreinscripcion();
    $(".desactivarC").fadeOut(500);
});

function modalEditarPrograma(id, nombre){
    $("#modalPrograma .modal-title").html("Editar programa");
    $("#id_programa").val(id);
    $("#txtnombreprograma").val(nombre);
    $("#modalPrograma").modal("show");
}

function editarEstadoPrograma(id, estado){
    // alert('Editar visibilidad');
    // realizar el ajax sin modal
    $(".desactivarC").fadeIn(500);
    $.ajax({
        url: "VuelaLaPaloma/DeSuPalomar/editarEstadoPrograma", 
        type: "POST",
        data: { 
            'id_programa': id,
            'estado_programa': estado
        },
        dataType: "JSON",
        success: function(json) {
            if(json.success){
                toastr.success(json.mensaje);
            } else {
                toastr.error(json.mensaje);
            }
            $('#tbl_programas_mostrar').DataTable().ajax.reload();
            $(".desactivarC").fadeOut(500);
        },
        error: function(error, request) {
            console.log(error, request);
            $(".desactivarC").fadeOut(500);
        }
    });
}

function crearProgramaPreinscripcion(){
    $("#modalPrograma .modal-title").html("Crear programa");
    $("#id_programa").val("");
    $("#txtnombreprograma").val("");
    $("#modalPrograma").modal("show");
}

function confirmarOperacionPrograma(){
    $(".desactivarC").fadeIn(500);
    // para editar y agregar
    var id_programa = $("#id_programa").val();
    var txtnombreprograma = ($("#txtnombreprograma").val()).trim();
    if(id_programa == ""){ // agregar
        $.ajax({
            url: "VuelaLaPaloma/DeSuPalomar/agregarProgramaPreinscripcion", 
            type: "POST",
            data: { 
                'nombre_programa': txtnombreprograma 
            },
            dataType: "JSON",
            success: function(json) {
                if(json.success){
                    toastr.success(json.mensaje);
                    $("#modalPrograma").modal("hide");
                } else {
                    toastr.error(json.mensaje);
                }
                $('#tbl_programas_mostrar').DataTable().ajax.reload();
                $(".desactivarC").fadeOut(500);
            },
            error: function(error, request) {
                toastr.error(error, request);
                $(".desactivarC").fadeOut(500);
            }
        });
    } else { // editar
        $.ajax({
            url: "VuelaLaPaloma/DeSuPalomar/editarProgramaPreinscripcion", 
            type: "POST",
            data: { 
                'id_programa': id_programa,
                'nombre_programa': txtnombreprograma
            },
            dataType: "JSON",
            success: function(json) {
                if(json.success){
                    toastr.success(json.mensaje);
                    $("#modalPrograma").modal("hide");
                } else {
                    toastr.error(json.mensaje);
                }
                $('#tbl_programas_mostrar').DataTable().ajax.reload();
                $(".desactivarC").fadeOut(500);
            },
            error: function(error, request) {
                toastr.error(error, request);
                $(".desactivarC").fadeOut(500);
            }
        });
    }
}

function listarProgramasPreinscripcion() {
    $('#tbl_programas_mostrar').dataTable({
        ajax: "VuelaLaPaloma/DeSuPalomar/listarProgramasPreinscripcion",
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
        "searching": true,
        "aaSorting": [
            [0, 'asc']
        ],
        "aLengthMenu": [
            [10, 20, 30, 40, -1],
            [10, 20, 30, 40, "Todos"] // change per page values here
        ],
        "columns": [ //agregar configuraciones a cada una de las columnas de las tablas
            { "orderable": true }, //column 1
            { "orderable": true }, //column 2
            { "class": "right", "orderable": false }, //column 3
            { "class": "right", "orderable": false }, //column 4
        ],
        initComplete: function(oSettings, json) {
            //  $('[data-rel="tooltip"]').tooltip();
        },
        "iDisplayLength": 10
    });
}

function copiarEnlace(){
    let persona = $.trim($("#persona").val());
    let colegio = $.trim($("#colegio").val());
    if(persona == '' || colegio == ''){
        toastr.error("Debes elegir el colegio y la persona para poder copiar el enlace");
    } else if($("#copiarTextArea").val() == ''){
        toastr.error("Dale click al boton de generar enlace");
    } else {
        let copiarTextArea = document.getElementById("copiarTextArea")
        copiarTextArea.setAttribute("readonly", "");
        copiarTextArea.select();
        document.execCommand("copy");
        toastr.success("Enlace copiado");
    }
}

function generarEnlace(){
    let copiarTextArea = document.getElementById("copiarTextArea");
    let copiar = document.getElementById("copiar");
    let persona = $.trim($("#persona").val());
    let colegio = $.trim($("#colegio").val());
    if(colegio == ''){
        toastr.error("Elige el colegio a visitar");
    } else if(persona == ''){
        toastr.error("Elige a la persona a cargo de la visita");
    } else {
        copiar.innerHTML="https://articulacion.siiga.com.co/lanzarpreinscripcion?colegio=" + colegio + "&medio=" + persona;
        copiarTextArea.value = "https://articulacion.siiga.com.co/lanzarpreinscripcion?colegio=" + colegio + "&medio=" + persona;
    }
}

$("#colegio").change(() => {
    $("#persona").val('');
    $("#copiar").html('');
    $("#copiarTextArea").val('');
    $("#persona").trigger("change");
});

$("#persona").change(() => {
    $("#copiar").html('');
    $("#copiarTextArea").val('');
});