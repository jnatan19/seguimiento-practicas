$(document).ready(function() {
    paginacionIncritos();
});

function paginacionIncritos() {

    $.ajax({
        url: "Petula/Paginacion/paginacionIncritos",
        dataType: "JSON",
        success: function(json) {
            if (json.success == true) {
                var paginacion = json.paginacion;
                var filas = json.filas;
                var paginas = parseInt(json.paginas);
                var li = document.createElement('li');
                var i = 0;
                var span = "<span>";
                for (i = 0; i < paginas; i++) {
                    li += '< li id = ' + i + ' > '.html();
                    li += "</li>";
                }
            } else {

            }

        },

    });
}