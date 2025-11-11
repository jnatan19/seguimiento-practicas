$(document).ready(function() {

    //funcion para guardar en la tabla detalle los modulos asiganos 
    $("#btnGuardarCarga").click(function() {
   
        //variables para detalle carga
        var cruzado = $("#cruzado").val();
        var nocruce = $("#nocruzado").val();
        var totalcurso =$("#totalcurso").val();
        var filas = [];
        
     
      
        $('#tbl_estudiante tbody tr').each(function() {
            var id = $(this).find('td').eq(0).text();

            var fila = { id };
            filas.push(fila);
        });
        console.log(filas);

        $.ajax({
            type: "POST",
            url: "GranPa/Amdcurso/GuardarDetalleCarga",
            data: { estudiantes: JSON.stringify(filas) },
            success: function(data) {
                console.log(data);
            }
        });

        //variable para cambiar estado del estudiante cruzado   
        var filascruzado = []; //vector almacena los cruzados    
        if (cruzado>nocruce){
        mensaje("Informaciòn", "No es posible asignar el modulo por la cantidad de estudiantes cruzados, ubique estos estudiantes en un curso en donde NO hallan visto el modulo que desea programar o cree un curso nuevo con el periodo de inicio al que desea programar el modulo","warning");
        }else if(cruzado<nocruce){

        $('#tbl_estudiante_cruzados tbody tr').each(function() {
            var id = $(this).find('td').eq(0).text();
            var fila = { id };
            filascruzado.push(fila);
        });

        if (filascruzado.length > 0) {
            $.ajax({
                type: "POST",
                url: "GranPa/Amdcurso/GuardarEstudianteCruzado",
                data: { cruzados: JSON.stringify(filascruzado) },
                success: function(data) {
                    console.log(data);
                }
            });
        }

    }else{

        mensaje("Informaciòn", "No es posible asignar el modulo por la cantidad de estudiantes cruzados, ubique estos estudiantes en un curso en donde NO hallan visto el modulo que desea programar o cree un curso nuevo con el periodo de inicio al que desea programar el modulo","warning");
    
     }


    });

});