$(document).ready(function() {

    $("#btn-cancelar").click(function() {
        $('#tbl_estudiante_No_cruzados tbody').html('');
        $('#tbl_estudiante_cruzados tbody').html('');
        $('#totalnocruzados').html('');
        $('#totalcruzados').html('');

    });

})

//variables 

$('#btnValidarModulo').on('click', function(e) {
    $('#tbl_otros_programa tbody').html('');
    $(".desactivarC").fadeIn(500);

    estudiantes = [];
    cruzados = [];
    nocruzados = [];
    copia = [];
    var i = 0;
    var j = 0;
    var sw = true;

    $('#tbl_estudiante_No_cruzados tbody').html('');
    $('#tbl_estudiante_cruzados tbody tr').each(function() {
        var id = $(this).find('td').eq(0).text();
        var nombre = $(this).find('td').eq(1).text();
        var curso = $(this).find('td').eq(2).text();
        var filases = { 'id': id, 'nombre': nombre, 'curso': curso };
        cruzados.push(filases);
    });
    console.log(cruzados);

    $('#tbl_estudiante tbody tr').each(function() {
        var id = $(this).find('td').eq(0).text();
        var nombre = $(this).find('td').eq(1).text();
        var curso = $(this).find('td').eq(2).text();
        var filascruce = { 'id': id, 'nombre': nombre, 'curso': curso };
        estudiantes.push(filascruce);
        console.log(estudiantes);

    });

    var a2 = [];
    var a1 = [];
    /* if (estudiantes.length < cruzados.length) {
         console.log(estudiantes.length, cruzados.length);

         a2 = estudiantes;
         a1 = cruzados;
         console.log('vector uno es mas pequeño');
     }*/
    a1 = estudiantes;
    a2 = cruzados;
    /* if (estudiantes.length > cruzados.length) {

        console.log('vector dos es mas pequeño');

    }*/
    var p1 = 0;
    var p2 = 0;
    while (p1 < a1.length) {
        while (p2 < a2.length) {
            if (a1[p1].id == a2[p2].id) {
                copia.push(a1[p1]);
                a1.splice(p1, 1);
            }
            p2++
        }
        p1++;
        p2 = 0;
    }
    var pval = '';
    for (i = 0; i < a1.length; i++) {
        pval += "<tr>";
        pval += "<td>" + a1[i].id + "</td>"
        pval += "<td>" + a1[i].nombre + "</td>"
        pval += "<td>" + a1[i].curso + "</td>"
        pval += "</tr>"
    }
    $('#tbl_estudiante_No_cruzados tbody').html(pval);

    $('#totalnocruzados').html(i);
    console.log(a1, 'Resultado');
    console.log(copia, 'copia');
    $(".desactivarC").fadeOut(500);
    var cantidadestudiantes = parseInt($("#CantidadEstudiantes").html());
    var totalcruzados = parseInt($("#totalcruzados").html());
    var totalnocruzados = parseInt($("#totalnocruzados").html());
    var modulocomun = parseInt($("#modulocomun").val());

    $("#cruzado").val(totalcruzados);
    $("#totalcurso").val(cantidadestudiantes);
    $("#nocruzado").val(totalnocruzados);

    /*  if (cantidadestudiantes == totalnocruzados) {
        mensaje("Informacion", "¡Hemos validados que existe  " + " " + "(" + totalnocruzados + ")" + "Estudiantes cruzados " + "de" + " " + "(" + cantidadestudiantes + ")" + " " + "No es posible asignar el módulo seleccionado, retiredel curso los estudaintes CRUZADOS o seleccione un módulo diferente!", "warning");
        $('.tab-pane a[href="#tab1"]').tab('show');
    } else if (totalcruzados < totalnocruzados && totalcruzados != '') {
        mensaje("¡Advertencia!", "Hemos validado que existe " + " " + "(" + totalcruzados + ")" + " " + "Cruzados " + "de" + " " + "(" + cantidadestudiantes + ")" + " " + "Estudiantes del curso, no es posible asignar el módulo por la cantidad de estudiantes CRUZADOS, seleccione un mòdulo diferente que se nuevo para todos los estudiantes del curso o retire del curso los estudiantes cruzados", "warning");
        $('.tab-pane a[href="#tab2"]').tab('show');

    } else if (totalcruzados > totalnocruzados && totalcruzados != '') {
        mensaje("¡Advertencia!", "Hemos validado que existe " + " " + "(" + totalcruzados + ")" + " " + "Cruzados " + "de" + " " + "(" + cantidadestudiantes + ")" + " " + "Estudiantes han visto el módulo seleccionado, deberá retirar los estudiantes CRUZADOS del curso para realizar la asignación del módulo,ión correspodiente", "warning");
        $("#periodo").removeAttr('disabled');
        $("#docente").removeAttr('disabled');
        $("#ambiente").removeAttr('disabled');
        $('.tab-pane a[href="#tab1"]').tab('show');
    } else if (totalnocruzados == 0) {

        mensaje("¡Advertencia!", "Hemos validado que existe " + " " + "(" + totalcruzados + ")" + " " + "Cruzados " + "de" + " " + "(" + cantidadestudiantes + ")" + " " + "Estudiantes han visto el módulo seleccionado, al procesar la  asignación, los estudiantes que han visto el módulo pasarán a estado MODULO CRUZADO, esto indica que deben ser ubicado en otro curso para continuidad de su plan de estudio, seleccione docente, périodo y ambiente de aprendizaje para la asignación correspodiente", "warning");
        $("#periodo").removeAttr('disabled');
        $("#docente").removeAttr('disabled');
        $("#ambiente").removeAttr('disabled');
        $('.tab-pane a[href="#tab1"]').tab('show');
    } else if (totalcruzados == totalnocruzados) {

        mensaje("Informacion", "Hemos validado que existe " + " " + "(" + totalnocruzados + ")" + " " + "No es posible asignar el módulo por la cantidad de estudiantes cruzados, ubique estos estudiantes en un curso en donde no se halla visto el módulo que desea programar o cree un curso nuevo", "warning");
        $('.tab-pane a[href="#tab1"]').tab('show');
    }
 */
    if (cantidadestudiantes == totalnocruzados && totalnocruzados != '') {
        mensaje("¡Información!", "El módulo es valido, seleccione docente, périodo y ambiente para realizar la asignación del módulo", "warning");

        $("#periodo").removeAttr('disabled');
        $("#docente").removeAttr('disabled');
        $("#ambiente").removeAttr('disabled');
        $('.tab-pane a[href="#tab1"]').tab('show');
    } else if (totalnocruzados == 0 && totalnocruzados == '') {
        mensaje("¡Información!", "No se encontraron estudiantes en el curso, el curso quedará con el módulo programado  para asignar estudiantes, seleccione docente, périodo y ambiente para realizar la asignación del módulo", "warning");
        $("#periodo").removeAttr('disabled');
        $("#docente").removeAttr('disabled');
        $("#ambiente").removeAttr('disabled');
        $('.tab-pane a[href="#tab1"]').tab('show');
    } else {
        mensaje("¡Advertencia!", "!No es posible la asignación del módulo hemos encontrado estudiantes cruzados en la validación, retire del curso los estudiantes cruzados o seleccione un módulo diferente¡", "warning");
        $("#docente").focus();
        $('#tbl_otros_programa tbody').html('');

    }

});