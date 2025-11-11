$(document).ready(function() {

    $("#periodo").change(function() {
        var periodo = $('#periodo').val();
        $.ajax({
            url: "GranPa/Amdcurso/HallarFechasPeriodo?periodos=" + periodo,
            type: "GET",
            dataType: "JSON",
            success: function(json) {
                if (json.success == true) {
                    $('#Pfechainicio').val(json.fechainicio);
                    $('#Pfechafin').val(json.fechafin);
                }
            }
        });
    });

    $("#horario").change(function() {
        var horario = $('#horario').val();
        $.ajax({
            url: "GranPa/Amdcurso/HallarDiasHorario?horarios=" + horario,
            type: "GET",
            dataType: "JSON",
            success: function(json) {
                if (json.success == true) {
                    $('#dia_horario').val(json.dia_horario);
                }
            }
        });
    });

    $("#btnGuardarCarga").click(function() {
        var fecha1 = $("#Pfechainicio").val();
        var fecha2 = $("#Pfechafin").val();
        var diahorario = $("#dia_horario").val();
        var fechaInicio = new Date(fecha1);
        var fechaFin = new Date(fecha2);
        var asistencia = new Date('MM/DD/YYYY');
        var periodo = $("#periodo").val();
        var modulo = $("#idmodulo").val();
        var curso = $("#idcurso").val();
        var docente = $("#docente").val();

        var tbHtml = '';

        //0=DOM, 1=LUN, 2=MAR, 3=MIER, 4=JUEV, 5=VIER, 6=SAB

        switch (diahorario) {

            case 'LU':

                while (fechaFin.getTime() >= fechaInicio.getTime()) {
                    fechaInicio.setDate(fechaInicio.getDate() + 1);
                    if (fechaInicio.getDay() == 1) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';

                    }

                }

                break;

            case 'MA':
                while (fechaFin.getTime() >= fechaInicio.getTime()) {
                    fechaInicio.setDate(fechaInicio.getDate() + 1);
                    if (fechaInicio.getDay() == 2) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                }

                break;

            case 'MI':
                while (fechaFin.getTime() >= fechaInicio.getTime()) {
                    fechaInicio.setDate(fechaInicio.getDate() + 1);
                    if (fechaInicio.getDay() == 3) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                }

                break;

            case 'JU':
                while (fechaFin.getTime() >= fechaInicio.getTime()) {
                    fechaInicio.setDate(fechaInicio.getDate() + 1);
                    if (fechaInicio.getDay() == 4) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                }
                break;

            case 'VI':
                while (fechaFin.getTime() >= fechaInicio.getTime()) {
                    fechaInicio.setDate(fechaInicio.getDate() + 1);
                    if (fechaInicio.getDay() == 5) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                }
                break;

            case "SAB":

                while (fechaFin.getTime() >= fechaInicio.getTime()) {
                    fechaInicio.setDate(fechaInicio.getDate() + 1);
                    if (fechaInicio.getDay() == 6) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }

                }
                break;

            case "DOM":
                while (fechaFin.getTime() >= fechaInicio.getTime()) {
                    fechaInicio.setDate(fechaInicio.getDate() + 1);
                    if (fechaInicio.getDay() == 0) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                }
                break;

            case "LU,MA":

                while (fechaFin.getTime() >= fechaInicio.getTime()) {
                    fechaInicio.setDate(fechaInicio.getDate() + 1);
                    if (fechaInicio.getDay() == 1) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }

                    if (fechaInicio.getDay() == 2) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                }
                break;

            case "LU,MI":

                while (fechaFin.getTime() >= fechaInicio.getTime()) {
                    fechaInicio.setDate(fechaInicio.getDate() + 1);
                    if (fechaInicio.getDay() == 1) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }

                    if (fechaInicio.getDay() == 3) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                }
                break;
                // caso si el horario es lunes y jueves
            case "LU,JU":

                while (fechaFin.getTime() >= fechaInicio.getTime()) {
                    fechaInicio.setDate(fechaInicio.getDate() + 1);
                    if (fechaInicio.getDay() == 1) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }

                    if (fechaInicio.getDay() == 4) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                }
                break;

                // aso si el horario es lunes y viernes
            case "LU,VI":

                while (fechaFin.getTime() >= fechaInicio.getTime()) {
                    fechaInicio.setDate(fechaInicio.getDate() + 1);
                    if (fechaInicio.getDay() == 1) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }

                    if (fechaInicio.getDay() == 5) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                }
                break;

                //caso si el horario es lunes y sabado
            case "LU,SAB":

                while (fechaFin.getTime() >= fechaInicio.getTime()) {
                    fechaInicio.setDate(fechaInicio.getDate() + 1);
                    if (fechaInicio.getDay() == 1) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }

                    if (fechaInicio.getDay() == 6) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                }
                break;
                // caso si el horario es lunes y domingo
            case "LU,DOM":
                while (fechaFin.getTime() >= fechaInicio.getTime()) {
                    fechaInicio.setDate(fechaInicio.getDate() + 1);
                    if (fechaInicio.getDay() == 1) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                    if (fechaInicio.getDay() == 0) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                }

                break;

            case "MA,MI":
                while (fechaFin.getTime() >= fechaInicio.getTime()) {
                    fechaInicio.setDate(fechaInicio.getDate() + 1);
                    if (fechaInicio.getDay() == 2) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }

                    if (fechaInicio.getDay() == 3) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                }
                break;

            case "MA,JU":
                while (fechaFin.getTime() >= fechaInicio.getTime()) {
                    fechaInicio.setDate(fechaInicio.getDate() + 1);
                    if (fechaInicio.getDay() == 2) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }

                    if (fechaInicio.getDay() == 4) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                }
                break;

            case "MA,VI":
                while (fechaFin.getTime() >= fechaInicio.getTime()) {
                    fechaInicio.setDate(fechaInicio.getDate() + 1);
                    if (fechaInicio.getDay() == 2) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                    if (fechaInicio.getDay() == 5) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                }
                break;

            case "MA,SAB":
                while (fechaFin.getTime() >= fechaInicio.getTime()) {
                    fechaInicio.setDate(fechaInicio.getDate() + 1);

                    if (fechaInicio.getDay() == 2) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                    if (fechaInicio.getDay() == 6) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                }
                break;

            case "MA,DOM":
                while (fechaFin.getTime() >= fechaInicio.getTime()) {
                    fechaInicio.setDate(fechaInicio.getDate() + 1);
                    if (fechaInicio.getDay() == 2) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                    if (fechaInicio.getDay() == 0) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                }
                break;

            case "MI,JU":
                while (fechaFin.getTime() >= fechaInicio.getTime()) {
                    fechaInicio.setDate(fechaInicio.getDate() + 1);
                    if (fechaInicio.getDay() == 3) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                    if (fechaInicio.getDay() == 4) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                }
                break;

            case "MI,VI":
                while (fechaFin.getTime() >= fechaInicio.getTime()) {
                    fechaInicio.setDate(fechaInicio.getDate() + 1);
                    if (fechaInicio.getDay() == 3) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                    if (fechaInicio.getDay() == 5) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }

                }
                break;

            case "MI,SAB":
                while (fechaFin.getTime() >= fechaInicio.getTime()) {
                    fechaInicio.setDate(fechaInicio.getDate() + 1);
                    if (fechaInicio.getDay() == 3) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                    if (fechaInicio.getDay() == 6) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }

                }
                break;

            case "MI,DOM":
                while (fechaFin.getTime() >= fechaInicio.getTime()) {
                    fechaInicio.setDate(fechaInicio.getDate() + 1);
                    if (fechaInicio.getDay() == 3) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                    if (fechaInicio.getDay() == 0) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }

                }
                break;

            case "JU,VI":
                while (fechaFin.getTime() >= fechaInicio.getTime()) {
                    fechaInicio.setDate(fechaInicio.getDate() + 1);
                    if (fechaInicio.getDay() == 4) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                    if (fechaInicio.getDay() == 5) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }

                }
                break;

            case "JU,SAB":
                while (fechaFin.getTime() >= fechaInicio.getTime()) {
                    fechaInicio.setDate(fechaInicio.getDate() + 1);
                    if (fechaInicio.getDay() == 4) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                    if (fechaInicio.getDay() == 6) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }

                }
                break;

            case "JU,DOM":
                while (fechaFin.getTime() >= fechaInicio.getTime()) {
                    fechaInicio.setDate(fechaInicio.getDate() + 1);
                    if (fechaInicio.getDay() == 4) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                    if (fechaInicio.getDay() == 0) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }

                }
                break;

            case "VI,SAB":
                while (fechaFin.getTime() >= fechaInicio.getTime()) {
                    fechaInicio.setDate(fechaInicio.getDate() + 1);
                    if (fechaInicio.getDay() == 5) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                    if (fechaInicio.getDay() == 6) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }

                }
                break;

            case "VI,DOM":
                while (fechaFin.getTime() >= fechaInicio.getTime()) {
                    fechaInicio.setDate(fechaInicio.getDate() + 1);
                    if (fechaInicio.getDay() == 5) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                    if (fechaInicio.getDay() == 0) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }

                }
                break;

            case "SAB,DOM":
                while (fechaFin.getTime() >= fechaInicio.getTime()) {
                    fechaInicio.setDate(fechaInicio.getDate() + 1);
                    if (fechaInicio.getDay() == 6) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                    if (fechaInicio.getDay() == 0) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }

                }
                break;

            case "LU,MA,MI":
                while (fechaFin.getTime() >= fechaInicio.getTime()) {
                    fechaInicio.setDate(fechaInicio.getDate() + 1);
                    if (fechaInicio.getDay() == 1) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                    if (fechaInicio.getDay() == 2) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                    if (fechaInicio.getDay() == 3) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }

                }
                break;

            case "LU,MA,JU":
                while (fechaFin.getTime() >= fechaInicio.getTime()) {
                    fechaInicio.setDate(fechaInicio.getDate() + 1);
                    if (fechaInicio.getDay() == 1) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                    if (fechaInicio.getDay() == 2) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                    if (fechaInicio.getDay() == 4) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }

                }
                break;

            case "LU,MA,VI":
                while (fechaFin.getTime() >= fechaInicio.getTime()) {
                    fechaInicio.setDate(fechaInicio.getDate() + 1);
                    if (fechaInicio.getDay() == 1) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                    if (fechaInicio.getDay() == 2) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                    if (fechaInicio.getDay() == 5) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }

                }
                break;

            case "LU,MA,SAB":
                while (fechaFin.getTime() >= fechaInicio.getTime()) {
                    fechaInicio.setDate(fechaInicio.getDate() + 1);
                    if (fechaInicio.getDay() == 1) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                    if (fechaInicio.getDay() == 2) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                    if (fechaInicio.getDay() == 6) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }

                }
                break;

            case "LU,MA,DOM":
                while (fechaFin.getTime() >= fechaInicio.getTime()) {
                    fechaInicio.setDate(fechaInicio.getDate() + 1);
                    if (fechaInicio.getDay() == 1) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                    if (fechaInicio.getDay() == 2) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                    if (fechaInicio.getDay() == 0) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }

                }
                break;

            case "MA,MI,JU":
                while (fechaFin.getTime() >= fechaInicio.getTime()) {
                    fechaInicio.setDate(fechaInicio.getDate() + 1);
                    if (fechaInicio.getDay() == 2) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                    if (fechaInicio.getDay() == 3) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                    if (fechaInicio.getDay() == 4) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }

                }
                break;

            case "MA,MI,VI":
                while (fechaFin.getTime() >= fechaInicio.getTime()) {
                    fechaInicio.setDate(fechaInicio.getDate() + 1);
                    if (fechaInicio.getDay() == 2) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                    if (fechaInicio.getDay() == 3) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                    if (fechaInicio.getDay() == 5) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }

                }
                break;

            case "MA,MI,SAB":
                while (fechaFin.getTime() >= fechaInicio.getTime()) {
                    fechaInicio.setDate(fechaInicio.getDate() + 1);
                    if (fechaInicio.getDay() == 2) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                    if (fechaInicio.getDay() == 3) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                    if (fechaInicio.getDay() == 6) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }

                }
                break;
                // HORARIO MARTES, MIERCOLES Y DOMINGO
            case "MA,MI,DOM":
                while (fechaFin.getTime() >= fechaInicio.getTime()) {
                    fechaInicio.setDate(fechaInicio.getDate() + 1);
                    if (fechaInicio.getDay() == 2) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                    if (fechaInicio.getDay() == 3) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                    if (fechaInicio.getDay() == 0) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                }
                break;
                //HORARIO MIERCOLES, JUEVES, VIERNES
            case "MI,JU,VI":
                while (fechaFin.getTime() >= fechaInicio.getTime()) {
                    fechaInicio.setDate(fechaInicio.getDate() + 1);
                    if (fechaInicio.getDay() == 3) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                    if (fechaInicio.getDay() == 4) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                    if (fechaInicio.getDay() == 5) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                }
                break;
                // MIERCOLES, JUEVES, SABADO
            case "MI,JU,SAB":
                while (fechaFin.getTime() >= fechaInicio.getTime()) {
                    fechaInicio.setDate(fechaInicio.getDate() + 1);
                    if (fechaInicio.getDay() == 3) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                    if (fechaInicio.getDay() == 4) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                    if (fechaInicio.getDay() == 6) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                }
                break;

            case "MI,JU,DOM":
                while (fechaFin.getTime() >= fechaInicio.getTime()) {
                    fechaInicio.setDate(fechaInicio.getDate() + 1);
                    if (fechaInicio.getDay() == 3) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                    if (fechaInicio.getDay() == 4) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                    if (fechaInicio.getDay() == 0) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }

                }
                break;

            case "JU,VI,SAB":
                while (fechaFin.getTime() >= fechaInicio.getTime()) {
                    fechaInicio.setDate(fechaInicio.getDate() + 1);
                    if (fechaInicio.getDay() == 4) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                    if (fechaInicio.getDay() == 5) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                    if (fechaInicio.getDay() == 6) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }

                }
                break;

            case "JU,VI,DOM":
                while (fechaFin.getTime() >= fechaInicio.getTime()) {
                    fechaInicio.setDate(fechaInicio.getDate() + 1);
                    if (fechaInicio.getDay() == 4) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                    if (fechaInicio.getDay() == 5) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                    if (fechaInicio.getDay() == 0) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }

                }
                break;

            case "LU,MA,MI,JU":
                while (fechaFin.getTime() >= fechaInicio.getTime()) {
                    fechaInicio.setDate(fechaInicio.getDate() + 1);
                    if (fechaInicio.getDay() == 1) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                    if (fechaInicio.getDay() == 2) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                    if (fechaInicio.getDay() == 3) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }

                    if (fechaInicio.getDay() == 4) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }

                }
                break;

            case "LU,MA,MI,VI":
                while (fechaFin.getTime() >= fechaInicio.getTime()) {
                    fechaInicio.setDate(fechaInicio.getDate() + 1);
                    if (fechaInicio.getDay() == 1) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                    if (fechaInicio.getDay() == 2) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                    if (fechaInicio.getDay() == 3) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }

                    if (fechaInicio.getDay() == 5) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }

                }
                break;

            case "LU,MA,MI,SAB":
                while (fechaFin.getTime() >= fechaInicio.getTime()) {
                    fechaInicio.setDate(fechaInicio.getDate() + 1);
                    if (fechaInicio.getDay() == 1) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                    if (fechaInicio.getDay() == 2) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                    if (fechaInicio.getDay() == 3) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }

                    if (fechaInicio.getDay() == 6) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }

                }
                break;

            case "LU,MA,MI,DOM":
                while (fechaFin.getTime() >= fechaInicio.getTime()) {
                    fechaInicio.setDate(fechaInicio.getDate() + 1);
                    if (fechaInicio.getDay() == 1) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                    if (fechaInicio.getDay() == 2) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                    if (fechaInicio.getDay() == 3) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }

                    if (fechaInicio.getDay() == 0) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }

                }
                break;

            case "MA,MI,JU,VI":
                while (fechaFin.getTime() >= fechaInicio.getTime()) {
                    fechaInicio.setDate(fechaInicio.getDate() + 1);
                    if (fechaInicio.getDay() == 2) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                    if (fechaInicio.getDay() == 3) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                    if (fechaInicio.getDay() == 4) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }

                    if (fechaInicio.getDay() == 5) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }

                }
                break;

            case "MA,MI,JU,SAB":
                while (fechaFin.getTime() >= fechaInicio.getTime()) {
                    fechaInicio.setDate(fechaInicio.getDate() + 1);
                    if (fechaInicio.getDay() == 2) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                    if (fechaInicio.getDay() == 3) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                    if (fechaInicio.getDay() == 4) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }

                    if (fechaInicio.getDay() == 6) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }

                }
                break;

            case "MA,MI,JU,DOM":
                while (fechaFin.getTime() >= fechaInicio.getTime()) {
                    fechaInicio.setDate(fechaInicio.getDate() + 1);
                    if (fechaInicio.getDay() == 2) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                    if (fechaInicio.getDay() == 3) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                    if (fechaInicio.getDay() == 4) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }

                    if (fechaInicio.getDay() == 0) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }

                }
                break;

            case "MI,JU,VI,SAB":
                while (fechaFin.getTime() >= fechaInicio.getTime()) {
                    fechaInicio.setDate(fechaInicio.getDate() + 1);
                    if (fechaInicio.getDay() == 3) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                    if (fechaInicio.getDay() == 4) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                    if (fechaInicio.getDay() == 5) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }

                    if (fechaInicio.getDay() == 6) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }

                }
                break;

            case "MI,JU,VI,DOM":
                while (fechaFin.getTime() >= fechaInicio.getTime()) {
                    fechaInicio.setDate(fechaInicio.getDate() + 1);
                    if (fechaInicio.getDay() == 3) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                    if (fechaInicio.getDay() == 4) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                    if (fechaInicio.getDay() == 5) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }

                    if (fechaInicio.getDay() == 0) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }

                }
                break;

            case "JU,VI,SAB,DOM":
                while (fechaFin.getTime() >= fechaInicio.getTime()) {
                    fechaInicio.setDate(fechaInicio.getDate() + 1);
                    if (fechaInicio.getDay() == 4) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                    if (fechaInicio.getDay() == 5) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                    if (fechaInicio.getDay() == 6) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }

                    if (fechaInicio.getDay() == 0) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                }
                break;

            case "VI,SAB,DOM":
                while (fechaFin.getTime() >= fechaInicio.getTime()) {
                    fechaInicio.setDate(fechaInicio.getDate() + 1);
                    if (fechaInicio.getDay() == 5) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                    if (fechaInicio.getDay() == 6) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                    if (fechaInicio.getDay() == 0) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';

                    }
                }
                break;
            case "SAB,DOM":
                while (fechaFin.getTime() >= fechaInicio.getTime()) {
                    fechaInicio.setDate(fechaInicio.getDate() + 1);
                    if (fechaInicio.getDay() == 6) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                    if (fechaInicio.getDay() == 0) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';

                    }
                }
                break;
            case "LU,MA,MI,JU,VI":
                while (fechaFin.getTime() >= fechaInicio.getTime()) {
                    fechaInicio.setDate(fechaInicio.getDate() + 1);
                    if (fechaInicio.getDay() == 1) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                    if (fechaInicio.getDay() == 2) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';

                    }

                    if (fechaInicio.getDay() == 3) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';

                    }

                    if (fechaInicio.getDay() == 4) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';

                    }
                    if (fechaInicio.getDay() == 5) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';

                    }

                }
                break;

            case "MA,MI,JU,VI,SAB":
                while (fechaFin.getTime() >= fechaInicio.getTime()) {
                    fechaInicio.setDate(fechaInicio.getDate() + 1);
                    if (fechaInicio.getDay() == 2) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                    if (fechaInicio.getDay() == 3) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';

                    }

                    if (fechaInicio.getDay() == 4) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';

                    }

                    if (fechaInicio.getDay() == 5) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';

                    }
                    if (fechaInicio.getDay() == 6) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';

                    }

                }
                break;

            case "MA,MI,JU,VI,DOM":
                while (fechaFin.getTime() >= fechaInicio.getTime()) {
                    fechaInicio.setDate(fechaInicio.getDate() + 1);
                    if (fechaInicio.getDay() == 2) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                    if (fechaInicio.getDay() == 3) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';

                    }

                    if (fechaInicio.getDay() == 4) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';

                    }

                    if (fechaInicio.getDay() == 5) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';

                    }

                    if (fechaInicio.getDay() == 0) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';

                    }
                }
                break;

            case "LU,MI,VI":
                while (fechaFin.getTime() >= fechaInicio.getTime()) {
                    fechaInicio.setDate(fechaInicio.getDate() + 1);
                    if (fechaInicio.getDay() == 1) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                    if (fechaInicio.getDay() == 3) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';

                    }

                    if (fechaInicio.getDay() == 5) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';

                    }

                }
                break;

            case "LU,MI,JU":
                while (fechaFin.getTime() >= fechaInicio.getTime()) {
                    fechaInicio.setDate(fechaInicio.getDate() + 1);
                    if (fechaInicio.getDay() == 1) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';
                    }
                    if (fechaInicio.getDay() == 3) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';

                    }

                    if (fechaInicio.getDay() == 4) {
                        asistencia = (fechaInicio.getFullYear() + '/' + (fechaInicio.getMonth() + 1) + '/' + fechaInicio.getDate());
                        tbHtml += '<tr>';
                        tbHtml += '<td>' + asistencia + '</td>';
                        tbHtml += '<td>' + periodo + '</td>';
                        tbHtml += '<td>' + curso + '</td>';
                        tbHtml += '<td>' + modulo + '</td>';
                        tbHtml += '<td>' + docente + '</td>';

                    }

                }
        }

        tbHtml += '</tr>';
        $("#tbl_asistencia tbody").html(tbHtml);
        guardar_tabla();

    });
});

function guardar_tabla() {
    var filas = [];

    $('#tbl_asistencia tbody tr').each(function() {
        var asistencia = $(this).find('td').eq(0).text();
        var periodo = $(this).find('td').eq(1).text();
        var curso = $(this).find('td').eq(2).text();
        var modulo = $(this).find('td').eq(3).text();
        var docente = $(this).find('td').eq(4).text();

        var fila = { asistencia, periodo, curso, modulo, docente };
        filas.push(fila);
    });
    console.log(filas);

    $.ajax({
        type: "POST",
        url: "GranPa/Amdcurso/CrearAsistencia",
        data: { 'valores': JSON.stringify(filas) },
        success: function(data) {
            console.log(data);
        }
    });

}