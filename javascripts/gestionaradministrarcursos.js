$(document).ready(function() {

    //funcion cargar salones segun la sede selecionada
    $("#RselectSedes").on("change", function() {
        var sedeId = $(this).val()
        console.log("cambiando")
        combobox('RselectSalones', 'NedFlanders/Cursos/CargarSalones?RselectSedes=' + sedeId, 'Seleccione una salon...');
    });
    //fin funcion

    //funcion cargar modulos segun la version y curso del programa creado
    $("#Eversion").on("change", function() {
        var EversionId = $(this).val();
        var Eidprograma = $("#Eidprograma").val();
        combobox('EselectModulo', 'Nedflanders/Cursos/CargarModulosCursoEditar?Eversion=' + EversionId + '&Eidprograma=' + Eidprograma, 'Seleccione un modulo...');
    });
    //fin funcion

    //cargar informaion en los combobox
    combobox('selectDocente', 'NedFlanders/Cursos/ListarDocentes', 'Seleccione un docente...')
    combobox('RselectSedes', 'NedFlanders/Cursos/CargarSedes', 'Seleccione una sede...');
    combobox('Eversion', 'Apu/Modulos/CargarVersion', 'Seleccione version...');
    combobox('selectPeriodo', 'GranPa/AdministrarCursos/CargarPeriodos', 'Seleccione un Periodo...');
    combobox('selectDocente', 'GranPa/AdministrarCursos/CargarDocentes', 'Seleccione un docente...');
    combobox('EselectSedes', 'NedFlanders/Cursos/CargarSedes', 'Seleccione una sede...');
    combobox('EselectHorario', 'NedFlanders/Cursos/CargarHorarios', 'Seleccione un horario...');

    //CargarCursos();
    ProgramasPorsedes();
    ProgramasPorsedesEditar();
    // ListarEstudiantePorMatricularEnCurso();
    // ProgramasPorsedesEditar();
    //GuardarHorario();

    //funcion cargar los docentes segun el modulo seleccionadp
    $("#selectModulo").change(function(event) {
            var id_modulo = event.target.value
            $.post("GranPa/AdministrarCursos/ListarDocentes", {
                    id_modulo: id_modulo
                })
                .then(function(response) {
                    var data = JSON.parse(response)
                    localStorage.setItem("id_modulo", id_modulo)
                    var html = '<option value="">Seleccione un docente...</option>'
                    data.forEach(function(docente) {
                        html += `<option value="${docente.id_docente}">${docente.nombre_docente} ${docente.apellido_docente}</option>`
                    })
                    $("#selectDocente").html(html)
                })
                .catch(function(error) {
                    console.log(error)
                })
        })
        //fin funcion

    //funciom cargar los dcentes segun el modulo seleccionado para el cambio del modulo y docente

    $("#EselectModulo").change(function(event) {
        var Eid_modulo = event.target.value
        $.post("NedFlanders/Cursos/ListarDocentesEditar", {
                Eid_modulo: Eid_modulo
            })
            .then(function(response) {
                var data = JSON.parse(response)
                localStorage.setItem("Eid_modulo", Eid_modulo)
                var html = '<option value="">Seleccione un docente...</option>'
                data.forEach(function(docente) {
                    html += `<option value="${docente.id_docente}">${docente.nombre_docente} ${docente.apellido_docente}</option>`
                })
                $("#EselectDocente").html(html)
            })
            .catch(function(error) {
                console.log(error)
            })
    })

    //fin funcion

    //funcion cargar los periodos
    $("#selectPeriodos").change(function(event) {
            var id_periodo = event.target.value
            $.post("NedFlanders/Cursos/CargarPeriodos", {
                    id_periodo: id_periodo
                })
                .then(function(response) {
                    var data = JSON.parse(response)
                    localStorage.setItem("id_periodo", id_periodo)
                    var html = '<option value="">Seleccione un periodo...</option>'
                    data.forEach(function(periodo) {
                        html += `<option value="${periodo.id_periodo}"> ${periodo.nombre}</option>`

                    })

                })

        })
        //funcion 

    //funcion filtrar los modulo de la carga academica
    $('#filtrarNombres').keyup(function() {
        var rex = new RegExp($(this).val(), 'i');
        $('.buscar tr').hide();
        $('.buscar tr').filter(function() {
            return rex.test($(this).text());
        }).show();
    })

    $('#fitrarPorMatricular').keyup(function() {
        var rex = new RegExp($(this).val(), 'i');
        $('.buscar tr').hide();
        $('.buscar tr').filter(function() {
            return rex.test($(this).text());
        }).show();
    })
});
//fin funcion

//funcion cargar modal editar curso
function editarCurso(id_cursodetalle, selectSedes, selectProgramas, selectHorario, selectSalones, selectEstado) {
    $("#ModalEditarcurso").modal("show");
    $("#NidHorario").val(codigocurso)
    $("#e-codigocurso").val(id_cursodetalle.toString())
    $("#id_cursodetalle").val(id_cursodetalle);
    $("#selectSedes").val(selectSedes);
    $("#selectProgramas").val(selectProgramas);
    $("#selectHorario").val(selectHorario);
    $("#selectSalones").val(selectSalones);
    $("#selectEstado").val(selectEstado);
    console.log("Editando", id_cursodetalle)
} //fin funcion

//funcion actualizar el curso
function EditarCurso() {
    var id_cursodetalle = $("#id_cursodetalle").val();
    var selectSedes = $("#selectSedes").val();
    var selectProgramas = $("#selectProgramas").val();
    var selectHorario = $("#selectHorario").val();
    var selectSalones = $("#selectSalones").val();
    var selectEstado = $("#selectEstado").val();

    if ($.trim(id_cursodetalle) == '') {
        toastr.error("Por favor, asígnele un código al curso.");
        $("#id_cursodetalle").focus();

    } else if ($.trim(selectSedes) == '') {
        toastr.error("Por favor, asignele una sede al curso.");
        $("#selectSedes").focus();

    } else if ($.trim(selectProgramas) == '') {
        toastr.error("Por favor, asignele un programa al curso.");
        $("#selectProgramas").focus();

    } else if ($.trim(selectHorario) == '') {
        toastr.error("Por favor, asignele un horario al curso.");
        $("#selectProgramas").focus();

    } else if ($.trim(selectSalones) == '') {
        toastr.error("Por favor, asignele un salon al curso.");
        $("#selectProgramas").focus();

    } else if ($.trim(selectEstado) == '') {
        toastr.error("Por favor, asignele un estado al curso.");
        $("#selectEstado").focus();
    } else {
        $("desactivarC").fadeIn(500);

        $.ajax({
            url: "Nedflanders/Modulos/ActualizarInfoModulos",
            type: "POST",
            data: {
                'selectSedes': selectSedes,
                'SelectProgramas': SelectProgramas,
                'selectHorario': selectHorario,
                'selectSalones': selectSalones,
                'selectEstado': selectEstado,
            },
            dataType: "JSON",
            success: function(jsoncursos) {
                if (jsoncursos.success == true) {
                    toastr.success("Información actualizada correctamente.");

                    $("#ModalEditarcurso").modal("hide");
                    $("#ModalEditarcurso")[0].reset();
                    $('#tbl_cursos').DataTable().ajax.reload();
                } else {
                    toastr.error(jsoncursos.mensaje);
                }
            }
        });

    }

} //fin funcion

//funcion actualizar la carga academica

//funcion cargar modal editar curso
function editarCurso(id_cursodetalle, selectSedes, selectProgramas, selectHorario, selectSalones, selectEstado) {
    $("#ModalEditarcurso").modal("show");
    $("#NidHorario").val(codigocurso)
    $("#e-codigocurso").val(id_cursodetalle.toString())
    $("#id_cursodetalle").val(id_cursodetalle);
    $("#selectSedes").val(selectSedes);
    $("#selectProgramas").val(selectProgramas);
    $("#selectHorario").val(selectHorario);
    $("#selectSalones").val(selectSalones);
    $("#selectEstado").val(selectEstado);
    console.log("Editando", id_cursodetalle)
} //fin funcion

//funcion actualizar la carga academica
function ActualizarCargaAcademica() {
    var Eidcarga = $("#Eidcarga").val();
    var Eidperiodo = $("#Eidperiodo").val();
    var Eidprograma = $("#Eidprograma").val();
    var EselectModulo = $("#EselectModulo").val();
    var EselectDocente = $("#EselectDocente").val();
    var Eidhorario = $("#Eidhorario").val();
    var Eversion = $("#Eversion").val();
    var Eidcurso = $("#Eidcurso").val();

    if ($.trim(Eversion) == '') {
        toastr.error("Seleccione la versión del pensúm académico.");
        $("#Eversion").focus();

    } else if ($.trim(EselectModulo) == '') {
        toastr.error("Por favor, el  modulo para actualizar.");
        $("#EselectModulo").focus();

    } else if ($.trim(EselectDocente) == '') {
        toastr.error("Por favor, seleccion el docente.");
        $("#EselectDocente").focus();
    } else {
        $("desactivarC").fadeIn(500);

        $.ajax({
            url: "GranPa/AdministrarCursos/ActualizarCargaAcademica",
            type: "POST",
            data: {
                'Eidcarga': Eidcarga,
                'Eidperiodo': Eidperiodo,
                'Eidprograma': Eidprograma,
                'EselectModulo': EselectModulo,
                'EselectDocente': EselectDocente,
                'Eidcurso': Eidcurso,
                'Eidhorario': Eidhorario,
            },
            dataType: "JSON",
            success: function(jsoncursos) {
                if (jsoncursos.success == true) {
                    toastr.success("Información actualizada correctamente.");
                    $("#ModalEditarCargaAcademica").modal("hide");
                    $("#ModalEditarCargaAcademica")[0].reset();
                    BusquedaCargaAcademica();
                } else {
                    toastr.error(jsoncursos.mensaje);
                }
            }
        });

    }

} //fin funcion

//funcion cargar modal crear carga academica
function CargarAgregarCarga(id_cursodetalle, codigocurso, nombre_horario, nombre_programa, nombre_sede, id_horario, id_periodo, id_programa) {
    $('#IdCursoDetalle').val(id_cursodetalle);
    $('#NidCurso').val(codigocurso);
    $('#NidHorario').val(nombre_horario);
    $('#NidPrograma').val(nombre_programa + ' ' + '(SEDE)' + ' ' + nombre_sede);
    $('#IdHorario').val(id_horario);
    $('#IdPeriodo').val(id_periodo);
    $('#IdPrograma').val(id_programa);
    $('#ModalCargaAcademica').modal("show");
    ListarEstudiantesRelacionados();
} //fin funcion

//funcion cargar modal las opciones de edicion para la carga academica del curso
function CargarOpcionesEdicion(id_cursodetalle) {
    $('#OpcionesEdicion').modal("show");

} //fin funcion

//funcion cargar ver carga academica
function VerCargaAcademica(IdCursoCarga, curso, programa, horario, sede, id_programa) {

    $("#IdCursoCarga").val(IdCursoCarga);
    $("#Pcurso").html(curso);
    $("#Pprograma").html(programa);
    $("#Phorario").html(horario);
    $("#Psede").html(sede);
    $("#IdProgramaCarga").val(id_programa);
    $("#RVersion").val('');
    $("#selectModulo").val('');
    $("#selectDocente").val('');
    $("#selectPeriodo").val('');
    $("#selectEstado").val('');
    $('.desactivarC').fadeIn(500);
    $("#DivCargaAcademicaCurso").show();
    $("#DivResultadoBusqueda").hide();
    $('.desactivarC').fadeOut(500);
    //    CargaAcademica(IdCursoCarga);
    VerPensumCurso();
    //    VerModulosPorProgramar();
}
//funcion cargar modal editar carga academica de un curso seleccionado en un periodo

//funcion ver estudiantres matriculados
function CargarEstudiantesMatriculados(IdprogramaMatricula, IdHorario, IdSede, IdCursoMatricula, Nombre_programa, Codigocurso, Nombre_horario, Nombre_sede) {

    $("#IdprogramaMatricula").val(IdprogramaMatricula);
    $("#IdHorario").val(IdHorario);
    $("#IdSede").val(IdSede);
    $("#IdCursoMatricula").val(IdCursoMatricula);
    $("#Mprograma").html(Nombre_programa);
    $("#Mcurso").html(Codigocurso);
    $("#Tcurso").html(Codigocurso);
    $("#Tsede").html(Nombre_sede);
    $("#Thorario").html(Nombre_horario);
    $("#Tprograma").html(Nombre_programa);
    $('.desactivarC').fadeIn(500);
    $("#DivEstudianteMatriculados").show();
    $("#DivResultadoBusqueda").hide();
    $('.desactivarC').fadeOut(500);
    ConsultaEstudiantes(IdprogramaMatricula, IdHorario, IdSede);
}
// fin funcion

//funcion volver al los cursos
function Volver() {
    $('.desactivarC').fadeIn(500);
    $("#DivEstudianteMatriculados").hide();
    $("#DivResultadoBusqueda").show();
    $('.desactivarC').fadeOut(500);
}
//fin funcion

//funcion volver al los cursos
function VolverModuloProgramado() {
    $('.desactivarC').fadeIn(500);
    $("#DivCargaAcademicaCurso").hide();
    $("#DivResultadoBusqueda").show();
    $('.desactivarC').fadeOut(500);
}
//fin funcion

//funcion volver al los cursos
function VolverInfoAcademica() {
    $('.desactivarC').fadeIn(500);
    $("#DivInfoAcademicaEstudiante").hide();
    $("#DivResultadoBusqueda").show();
    $('.desactivarC').fadeOut(500);
}
//fin funcion

//funcion cargar modal editar carga academica
function CargarEditarCargaAcademica(id_curso, id_carga, id_periodo, id_modulo, id_version, curso, periodo, horario, id_programa, modulo, id_horario) {
    $("#Ecodigocurso").val(curso);
    $("#Eperiodo").val(periodo);
    $("#Ehorario").val(horario);
    $("#Eidcarga").val(id_carga);
    $("#Eidperiodo").val(id_periodo);
    $("#Eidprograma").val(id_programa);
    $("#EnombreModulo").val(modulo);
    $("#Eidhorario").val(id_horario);
    $("#Eidcurso").val(id_curso);

    $("#ModalEditarCargaAcademica").modal("show");

} // fin funcion

/*//funcion generar la carga academica
function CargaAcademica(id_cursodetalle) {
    $.post("GranPa/AdministrarCursos/CargaAcademica", {
            id_cursodetalle: id_cursodetalle
        })
        .then(function(response) {
            var data = JSON.parse(response)
            var tabla = $("#tbl_carga")
            tabla.find("tbody").html("")
            var html = ""
            var estado = ""
            var valor = ""
            var clase = ""
            var titulo = ""
            var num=1
            if (Object.keys(data).length==0){
                toastr.error("No hay modulos programados."); 
                VolverModuloProgramado();                             
               }else{
               data.forEach(function(element, index) {
                if (element.estado_carga == 'on') {
                    estado = 'off';
                    valor = 'Abierto';
                    clase = "btn btn-sm btn-danger fa fa-trash-o";
                    titulo = "Cerrar Modulo"
                } else {
                    estado = 'on';
                    valor = 'Cerrado';
                    clase = "btn btn-sm btn-success glyphicon glyphicon-check";
                    titulo = "Abrir Modulo"
                }

                html += '<tr>'
                html += '<td>' + num + '</td>'
                html += '<td>' + element.codigocurso + '</td>'
                html += '<td>' + element.nombre_docente + ' ' + element.apellido_docente + '</td>'
                html += '<td>' + element.nombre_modulo + '</td>'
                html += '<td>' + element.fecha_carga_academica + '</td>'
                html += '<td>' + element.periodo + '</td>'
                html += '<td>' + valor + '</td>'

                html += '<td>'
                html += '<button class="' + clase + '" title="' + titulo + '" onclick="CambiarEstadoCarga(' + element.id_carga_academica + ',' + "'" + estado + "'" + ' )"> </button>'
                html += '</td>'
                html += '</tr>'
                num++;
            })
            tabla.find("tbody").append(html)
        }})
        .catch(function(ex) { console.error(ex); })

}
//fin funcion*/

function ListarEstudiantesRelacionados() {
    var IdCursoDetalle = $("#IdCursoDetalle").val();
    $.get("GranPa/AdministrarCursos/ListarEstudiantesRelacionados?IdCursoDetalle=" + IdCursoDetalle)
        .then(function(response) {
            var data = JSON.parse(response)
            var tabla = $("#tbl_estudiantes_relacionados")
            tabla.find("tbody").html("")
            var html = ""
            var valor = ""
            var j = 1;

            data.forEach(function(element, index) {
                html += '<tr>'
                html += '<td>' + j + '</td>'
                html += '<td>' + element.identificacion_estudiante + '</td>'
                html += '<td>' + element.codigocurso + '</td>'
                html += '<td>' + element.nombre_estudiante + '</td>'
                html += '<td>' + element.apellido_estudiante + '</td>'
                html += '<td>' + element.fecha_matricula_curso + '</td>'
                html += '</tr>'
                j++;
            })
            tabla.find("tbody").append(html)
        })
        .catch(function(ex) { console.error(ex); })

}
//fin funcion

//funcion consulta el pensum plan de estudio de un curso seleccionado
function VerPensumCurso() {
    var id_programa = $("#IdProgramaCarga").val();
    $.get("GranPa/AdministrarCursos/PensumCurso?id_programa=" + id_programa)
        .then(function(response) {
            var data = JSON.parse(response)
            var tabla = $("#tbl_carga_pensum_academico")
            tabla.find("tbody").html("")
            var html = ""
            var valor = ""
            var j = 1;

            data.forEach(function(element, index) {
                if (element.estado_modulo == 'on') {
                    valor = 'Habilitado';
                } else {
                    valor = 'Deshabilitado';
                }
                html += '<tr>'
                html += '<td>' + j + '</td>'
                html += '<td>' + element.nombre_modulo + '</td>'
                html += '<td>' + element.intensidad_horas + '</td>'
                html += '<td>' + valor + '</td>'
                html += '</tr>'
                j++;
            })
            tabla.find("tbody").append(html)
        })
        .catch(function(ex) { console.error(ex); })

}
//fin funcion

//funcion consulta el pensum del estudiantes seleccionado matriculado en un curso
function VerPensumEstudiante() {
    var id_programa = $("#id_programa_curso").val();

    $.get("GranPa/Cursos/PensumCurso?id_programa=" + id_programa)
        .then(function(response) {
            var data = JSON.parse(response)
            var tabla = $("#tbl_carga_pensum_estudiante")
            tabla.find("tbody").html("")
            var html = ""
            var valor = ""
            var j = 1;

            data.forEach(function(element, index) {
                if (element.estado_modulo == 'on') {
                    valor = 'Habilitado';
                } else {
                    valor = 'Deshabilitado';
                }
                html += '<tr>'
                html += '<td>' + j + '</td>'
                html += '<td>' + element.nombre_modulo + '</td>'
                html += '</tr>'
                j++;
            })
            tabla.find("tbody").append(html)
        })
        .catch(function(ex) { console.error(ex); })

}
//fin funcion

//funcion consulta los modulos por programar en un curso seleccionado
function VerModulosPorProgramar() {
    var id_programa = $("#IdProgramaCarga").val();
    var id_curso = $("#IdCursoCarga").val();

    $.get("GranPa/AdministrarCursos/ModulosPorProgramar?id_curso=" + id_curso + "&id_programa=" + id_programa)
        .then(function(response) {
            var data = JSON.parse(response)
            var tabla = $("#tbl_carga_modulo_por_programar")
            tabla.find("tbody").html("")
            var html = ""
            var valor = ""
            var j = 1;

            data.forEach(function(element, index) {
                if (element.estado_modulo == 'on') {
                    valor = 'Habilitado';
                } else {
                    valor = 'Deshabilitado';
                }
                html += '<tr>'
                html += '<td>' + j + '</td>'
                html += '<td>' + element.nombre_modulo + '</td>'
                html += '<td>' + element.intensidad_horas + '</td>'
                html += '<td>' + valor + '</td>'
                html += '</tr>'
                j++;
            })
            tabla.find("tbody").append(html)
        })
        .catch(function(ex) { console.error(ex); })

}
//fin funcion

//funcion consultar estudiantes matriculados en un programa academico
function ConsultaEstudiantes(IdprogramaMatricula, IdHorario, IdSede) {
    $.post("GranPa/AdministrarCursos/ConsultaEstudiantes", {
            IdprogramaMatricula: IdprogramaMatricula,
            IdHorario: IdHorario,
            IdSede: IdSede,

        })
        .then(function(response) {
            var data = JSON.parse(response)
            var tabla = $("#tbl_ConsultaMatriculado")
            tabla.find("tbody").html("")
            var html = ""
            var estado = ""
            var valor = ""
            var clase = ""
            var titulo = ""
            var disabled = ""
            var codigocurso = $("#Mcurso").text();
            var idcurso = $("#IdCursoMatricula").val();

            if (Object.keys(data).length == 0) {
                alert("No se encontraron estudiantes pendiente para matricular en el curso")
            } else {
                data.forEach(function(element, index) {
                    if (element.estado_inscripcion == 'on') { valor = 'Habilitado'; } else { valor = 'Deshabilitado'; }
                    if (element.valor_estado == '4') {
                        titulo = "Matriculado en el curso" + ' ' + codigocurso;
                        disabled = "disabled";
                    } else {
                        disabled = "";
                        titulo = "Click Matricular en el curso" + ' ' + codigocurso;
                    }

                    html += '<tr>'
                    html += '<td>' + element.identificacion_estudiante + '</td>'
                    html += '<td>' + element.nombre_programa + '</td>'
                    html += '<td>' + element.nombre_horario + '</td>'
                    html += '<td>' + element.nombre_sede + '</td>'
                    html += '<td>' + element.nombre_estudiante + '' + element.apellido_estudiante + '</td>'
                    html += '<td>' + element.estado_estudiante + '</td>'
                    html += '<td>' + valor + '</td>'
                    html += '<td>'
                    html += '<button  class="btn btn-sm btn-success glyphicon glyphicon-briefcase"' + disabled + ' id="btn-matricula-curso" title="' + titulo + ' " onclick="CargarModalMatriculaCurso(' + element.id_inscripcionfk + ',' + idcurso + ',' + element.id_matricula + ',' + "'" + codigocurso + "'" + ',' + "'" + element.nombre_estudiante + "'" + ',' + "'" + element.apellido_estudiante + "'" + ')"> </button>'
                    html += '</td>'
                    html += '</tr>'
                })
                tabla.find("tbody").append(html)
            }
        })
        .catch(function(ex) { console.error(ex); })

}
//fin funcion

//funcion guardar curso
function GuardarCurso() {
    var RselectSedes = $("#RselectSedes").val();
    var Rcodigocurso = $("#Rcodigocurso").val();
    var RselectProgramas = $("#RselectProgramas").val();
    var RselectSalones = $("#RselectSalones").val();
    var RselectHorario = $("#RselectHorario").val();
    var RselectEstado = $("#RselectEstado").val();

    if ($.trim(RselectSedes) == '') {
        toastr.error("Porfavor, seleccione una sede");
        $("#RselectSedes").focus();

    } else if ($.trim(Rcodigocurso) == '') {
        toastr.error("Porfavor, ingrese un codigo");
        $("Rcodigocurso").focus();
    } else if ($.trim(RselectProgramas) == '') {
        toastr.error("Porfavor, seleccione un programa");
        $("#RselectPrograma").focus();

    } else if ($.trim(RselectSalones) == '') {
        toastr.error("Porfavor, seleccione un salon");
        $("#RselectSalones").focus();

    } else if ($.trim(RselectHorario) == '') {
        toastr.error("porvaor seleccione un Horario");
        $("#RselectHorario").focus();

    } else if ($.trim(RselectEstado) == '') {
        toastr.error("Profavor ingrese horario");
        $("#RselectEstado").focus();
    } else {
        $('.desactivarC').fadeIn(500);
        $.ajax({
            url: "NedFlanders/Cursos/GuardarCurso",
            type: "POST",
            data: {
                'RselectSedes': RselectSedes,
                'Rcodigocurso': Rcodigocurso,
                'RselectProgramas': RselectProgramas,
                'RselectSalones': RselectSalones,
                'RselectHorario': RselectHorario,
                'RselectEstado': RselectEstado,
            },
            dataType: "JSON",
            success: function(response) {
                $(".desactivarC").fadeOut(500);
                if (response.success == true) {
                    toastr.success("Información registrada exitosamente.");
                    $("#ModalRegistrarcurso").modal("hide");
                    $("#modalregistrarcurso")[0].reset();
                    BusquedaCursos();
                } else {
                    toastr.error(response.mensaje);
                }
            }
        });
    }
} // fin funcion

//funcion listar docentes
function ListarDocentes() {
    $("#selectDocente").change(function() {
        var selectDocente = $("#selectDocente").val();
        $("#selectDocente").show();
        combobox('selectDocente', 'NedFlanders/Cursos/ListarDocentes', 'Seleccione un programa...');
    });

}
//fin funcion

//funcion ver horario de clases
function verHorario(id_horario, nombre) {
    localStorage.setItem("id_horario", id_horario)
    $("#horario_info").fadeIn(250)
    $("#horario_seleccionado").html(nombre)
    cargarSalones(id_horario)
    obtenerHorario(id_horario)
}
//fin funcion

//funcion cambiar estado de la carga academica
function CambiarEstadoCarga(id_carga_academica, estado_carga) {

    $.post("GranPa/AdministrarCursos/CambiarEstadoCarga", {
            id_carga_academica: id_carga_academica,
            estado_carga: estado_carga
        })
        .then(function(response) {
            toastr.success("Cambios de estado con éxito")
            VolverModuloProgramado();

        })
        .catch(function(error) {
            toastr.error(error)
        })
}
//fin funcion

//funcion cambiar estado de la carga academica
function CambiarEstadoModulo(id_carga_academica, estado_carga) {

    $.post("GranPa/AdministrarCursos/CambiarEstadoCarga", {
            id_carga_academica: id_carga_academica,
            estado_carga: estado_carga
        })
        .then(function(response) {
            toastr.success("Cambios de estado con éxito")
            BusquedaCargaAcademica();

        })
        .catch(function(error) {
            toastr.error(error)
        })
}
//fin funcion

//funcion cambiar estado del curso de clases
function CambiarEstadoCurso(id_cursodetalle, estado_curso) {

    $.post("GranPa/AdministrarCursos/CambiarEstadoCurso", {
            id_cursodetalle: id_cursodetalle,
            estado_curso: estado_curso
        })
        .then(function(response) {
            toastr.success("Estado cambiado con éxito")
            BusquedaCursos();

        })
        .catch(function(error) {
            toastr.error(error)
        })

} //fin funcion

//funcion cargar los programas academicos por sedes
function ProgramasPorsedes() {
    $("#RselectSedes").change(function() {
        var selectSedes = $("#RselectSedes").val();
        $("#RselectProgramas").show();
        $("#label2").show();
        combobox('RselectProgramas', 'NedFlanders/Cursos/CargarProgramas?RselectSedes=' + selectSedes, 'Seleccione un programa...');
    });

}
//fin funcion 

//fucion cargar los programas por sedes para editar
function ProgramasPorsedesEditar() {
    $("#EselectSedes").change(function() {
        var EselectSedes = $("#EselectSedes").val();
        $("#EselectProgramas").show();
        $("#label2").show();
        combobox('EselectProgramas', 'NedFlanders/Cursos/CargarProgramasEditar?EselectSedes=' + EselectSedes, 'Seleccione un programa...');
    });

} //fin funcion

//funcion cargar los salones por sedes de clases
function SalonesPorsedes() {
    $("#selectSedes").change(function() {
        var selectSedes = $("#selectSedes").val();
        $("#selectSalones").show();
        $("#selectSalones").show();
        combobox('selectSalones', 'NedFlanders/Cursos/CargarSalones?selectSedes=' + selectSedes, 'Seleccione un salon...');
    })
}
//fin funcion

//funcion modal cargar modal para registra los cursos
function ModalRegistrarcurso() {
    $('#ModalRegistrarcurso').modal("show");
} // fin funcion

//funcioon cargar los cursos 
function CargarCursos() {
    $.get("GranPa/AdministrarCursos/ListarCursos")
        .then(function(response) {
            var data = JSON.parse(response)
            var tabla = $("#tbl_cursos")
            tabla.find("tbody").html("")
            var html = ""
            data.forEach(function(element, index) {
                html += `
                 <tr>
                   <td>${element.id_cursodetalle}</td>
                   <td>${element.codigocurso}</td>
                   <td>${element.nombre_programa}</td>
                   <td>${element.nombre_sede}</td>
                   <td>${element.nombre_salon}</td>
                   <td>${element.nombre_horario}</td>
 
                   <td>
                     <button class="btn btn-warning fa fa-pencil-square-o" onclick="editarCurso(${element.id_cursodetalle})"> </button>
                     <button class="btn btn-danger fa fa-trash-o" onclick="eliminarCurso(${element.id_cursodetalle})"> </button>
                     <button class="btn btn-primary glyphicon glyphicon-plus" onclick="AgregarCarga(${element.id_cursodetalle})"></button>
                   </td>
                 </tr>
               `
            })

            tabla.find("tbody").append(html)

        })
        .catch(function(ex) {
            console.error(ex);
        })
}
//fin funcion

//funcion guadar hoarios de clase
function GuardarHorario() {
    var IdHorario = $("#IdHorario").val()
    var IdCursoDetalle = $("#IdCursoDetalle").val()
    var selectDocente = $("#selectDocente").val()
    var selectPeriodo = $("#selectPeriodo").val()
    var selectModulo = $("#selectModulo").val()
    var selectEstado = $("#selectEstado").val()

    if ($.trim(NidHorario) == '') {
        toastr.error("Porfavor, seleccione un horario");
        $("#NidHorario").focus();

    } else if ($.trim(selectDocente) == '') {
        toastr.error("Porfavor, seleccione un docente");
        $("#selectDocente").focus();

    } else if ($.trim(selectPeriodo) == '') {
        toastr.error("Porfavor, seleccione un periodo");
        $("#selectPeriodo").focus();

    } else if ($.trim(selectModulo) == '') {
        toastr.error("Porfavor, seleccione un modulo");
        $("#selectModulo").focus();

    } else if ($.trim(selectEstado) == '') {
        toastr.error("Porfavor, seleccione un estado");
        $("#selectEstado").focus();

    } else {
        $('.desactivarC').fadeIn(500);
        $.ajax({
            url: "GranPa/AdministrarCursos/newHorario",
            type: "POST",
            data: {
                'IdHorario': IdHorario,
                'IdCursoDetalle': IdCursoDetalle,
                'selectDocente': selectDocente,
                'selectPeriodo': selectPeriodo,
                'selectModulo': selectModulo,
                'selectEstado': selectEstado,
            },
            dataType: "JSON",
            success: function(response) {
                $(".desactivarC").fadeOut(500);
                if (response.success == true) {
                    toastr.success("Modulo registrado exitosamente.");
                    $("#ModalCargaAcademica").modal("hide");
                    $("#Carga-academica")[0].reset();
                    BusquedaCursos();
                } else {
                    toastr.error(response.mensaje);
                }
            }
        });

    }
}

//fin funcion

//buscar cursos creados  
function BusquedaCursos() {
    var consulta;
    $("#buscar").focus();
    consulta = $("#buscar").val();
    if (consulta.length == 0) {
        $("#resultadocurso").empty();
    } else {
        $.ajax({
            type: "POST",
            url: 'developer/Models/BusquedaCursos.php',
            data: "b=" + consulta,
            dataType: "html",

            error: function() { alert("error petición ajax"); },
            success: function(data) {
                $("#resultadocurso").empty();
                $("#resultadocurso").append(data);
                $("#resultadocarga").hide();
                $("#resultadocurso").show();

            }

        });
    }
}
//fin funcion

//buscar cursos creados  
function BusquedaCargaAcademica() {
    var consulta;
    $("#buscarCarga").focus();
    consulta = $("#buscarCarga").val();
    if (consulta.length == 0) {
        $("#resultadocarga").empty();
    } else {
        $.ajax({
            type: "POST",
            url: 'developer/Models/BusquedaCargaAcademica.php',
            data: "b=" + consulta,
            dataType: "html",

            error: function() { alert("error petición ajax"); },
            success: function(data) {
                $("#resultadocarga").empty();
                $("#resultadocarga").append(data);
                $("#resultadocurso").hide();
                $("#resultadocarga").show();

            }

        });
    }
}
//fin funcion

//funcion cargar modal matricula estudiante en  curso
function CargarModalMatriculaCurso(idinscripcion, idcurso, idmatricula, codigocurso, nombre, apellido) {
    $("#Mcidinscripcion").val(idinscripcion);
    $("#Mcidcurso").val(idcurso);
    $("#Mcidmatricula").val(idmatricula);
    $("#McodigoCurso").html(codigocurso);
    $("#MnombreApellido").html(nombre + ' ' + apellido);
    $("#ModalMatriculaEstudianteCurso").modal("show");
}
//fin fucion

//funcion guardar  matricula curso

function GuardarMatriculaCurso() {
    var Mcidcurso = $("#Mcidcurso").val();
    var Mcidmatricula = $("#Mcidmatricula").val();
    var Mcidinscripcion = $("#Mcidinscripcion").val();

    //variables para parametros de actualizacion de div estudiantes matriculados

    var IdprogramaMatricula = $("#IdprogramaMatricula").val();
    var IdHorario = $("#IdHorario").val();
    var IdSede = $("#IdSede").val();

    $('.desactivarC').fadeIn(500);
    $.ajax({
        url: "GranPa/AdministrarCursos/MatriculaCurso",
        type: "POST",
        data: {
            'Mcidcurso': Mcidcurso,
            'Mcidmatricula': Mcidmatricula,
            'Mcidinscripcion': Mcidinscripcion,
        },
        dataType: "JSON",
        success: function(response) {
            $(".desactivarC").fadeOut(500);
            if (response.success == true) {
                toastr.success("Matricula registrada exitosamente.");
                $("#ModalMatriculaEstudianteCurso").modal("hide");
                ConsultaEstudiantes(IdprogramaMatricula, IdHorario, IdSede);

            } else {
                toastr.error(response.mensaje);
            }
        }
    });
}

//funcion buscar estudiantes matriculados en cursos 

function BusquedaMatriculadosCurso() {
    var consulta;
    $("#buscarMatriculadosCurso").focus();
    consulta = $("#buscarMatriculadosCurso").val();
    if (consulta.length == 0) {
        $("#resultadoMatriculadocurso").empty();
    } else {
        $.ajax({
            type: "POST",
            url: 'developer/Models/BusquedaMatriculadoCurso.php',
            data: "b=" + consulta,
            dataType: "html",

            error: function() { alert("error petición ajax"); },
            success: function(data) {
                $("#resultadoMatriculadocurso").empty();
                $("#resultadoMatriculadocurso").append(data);

            }

        });
    }
}
//fin funcion

/*
//funcion cargar modal modulos programados
function VerInfoAcademica(id_matricula_curso,identidad,nombre,apellido,sede,curso,programa,id_programa){
   $("#id_matricula_curso").val(id_matricula_curso);
   $("#id_programa_curso").val(id_programa);
   $("#InfoIdentidad").html(identidad);
   $("#InfoNombre").html(nombre + '' + apellido);
   $("#InfoSede").html(sede);
   $("#InfoCurso").html(curso);
   $("#InfoPrograma").html(programa);
   $("#DivInfoAcademicaEstudiante").show()
   $("#DivResultadoBusqueda").hide();
    VerModulosProgramados(id_matricula_curso);
    VerPensumEstudiante()
    
}*/
//fin funcion

//funcion mostrar los modulos programados al estudiantes 
function VerModulosProgramados(id_matricula_curso) {

    $.post("GranPa/AdministrarCursos/VerModulosProgramados", { id_matricula_curso: id_matricula_curso })
        .then(function(response) {
            var data = JSON.parse(response)
            var tabla = $("#tbl_Modulo_Programados")
            tabla.find("tbody").html("")
            var html = ""

            if (Object.keys(data).length == 0) {
                toastr.error("No hay modulo programados.");
                $("#ModalVerModulosProgramados").modal("hide");

            } else {
                data.forEach(function(element, index) {
                    html += '<tr>'
                    html += '<td>' + element.nombre_modulo + '</td>'
                    html += '<td>' + element.periodo + '</td>'
                    html += '<td>' + element.nombre_docente + element.apellido_docente + '</td>'
                    html += '<td>' + element.fechainicio + '</td>'
                    html += '<td>' + element.fechafin + '</td>'
                    html += '<td></td>'
                    html += '</tr>'
                })
                tabla.find("tbody").append(html)
            }
        })
        .catch(function(ex) { console.error(ex); })

}
//fin funcion

/*
function ListarEstudiantePorMatricularEnCurso() {

    $.post("GranPa/AdministrarCursos/ListarEstudiantePorMatricularEnCurso",)
        .then(function(response) {
            var j=1;
            var data = JSON.parse(response)
            var tabla = $("#tbl_estudiantes_por_matricular_curso")
            tabla.find("tbody").html("")
            var html = ""
          
            if (Object.keys(data).length==0){
               alert("No hay estudiantes por matricular");
            }else{
               data.forEach(function(element, index) {
                html += '<tr>'
                html += '<td>' + j + '</td>'
                html += '<td>' + element.identificacion_estudiante + '</td>'
                html += '<td>' + element.apellido_estudiante +' '+ element.nombre_estudiante + '</td>'
                html += '<td>' + element.nombre_programa + '</td>'
                html += '<td>' + element.nombre_horario + '</td>'
                html += '<td>' + element.nombre_sede + '</td>'
                html += '<td>' + element.estado_estudiante + '</td>'
                html += '<td><button class=" btn btn-sm btn-success" title="Buscar curso" onclick="ModalMatriculaEstudianteCursoV2('+element.id_programafk+','+"'"+element.nombre_estudiante+"'"+','+"'"+ element.apellido_estudiante+"'"+','+"'"+element.nombre_horario+"'"+','+"'"+element.nombre_programa+"'"+','+"'"+ element.nombre_sede +"'"+','+element.id_matricula+','+element.id_inscripcionfk+','+element.id_horariofk+')"><i class="fa fa-search"></i></button></td>'
                html += '</tr>'
                j++;
            })
            tabla.find("tbody").append(html)
        }})
        .catch(function(ex) { console.error(ex); })

}*/
//fin funcion

//funcion cargar modal matricula de estudiantes en un programa version 2
function ModalMatriculaEstudianteCursoV2(id_programa, nombre_estudiante, apellido_estudiante, nombre_horario, nombre_programa, nombre_sede, id_matricula, id_inscripcionfk, id_horario) {
    $("#Id_programaV2").val(id_programa);
    $("#TnombreV2").html(nombre_estudiante + ' ' + apellido_estudiante);
    $("#ThorarioV2").html(nombre_horario);
    $("#Id_horarioV2").val(id_horario);
    $("#TsedeV2").html(nombre_sede);
    $("#TprogramaV2").html(nombre_programa);
    $("#TId_matriculaV2").val(id_matricula);
    $("#TId_inscripcionV2").val(id_inscripcionfk);
    ListadoCursoDisponible();
}
//fin funcion

function CargarModalmatriculaCursoV2(id_curso, id_matricula, idinscripcion, nombre_estudiante, codigocurso) {
    $("#V2id_curso").val(id_curso);
    $("#V2id_matricula").val(id_matricula);
    $("#V2id_inscripcion").val(idinscripcion);
    $("#v2NombreApellido").html(nombre_estudiante);
    $("#V2codigoCurso").html(codigocurso);
    $("#ModalMatriculaEstudianteCursoV2").modal("show");

}

///lista de cursos disponibles segun el estudiante seleccionado en la tabla de estudiantes por matricular
function ListadoCursoDisponible() {
    var id_programa = $("#Id_programaV2").val();
    var id_matricula = $("#TId_matriculaV2").val();
    var id_inscripcion = $("#TId_inscripcionV2").val();
    var nombre_estudiante = $("#TnombreV2").html();
    var id_horario = $("#Id_horarioV2").val();

    $.get("GranPa/AdministrarCursos/ListadoCursoDisponible?id_programa=" + id_programa + "&id_horario=" + id_horario)
        .then(function(response) {
            var j = 1;
            var data = JSON.parse(response)
            var tabla = $("#tbl_listado_curso_disponibhle")
            tabla.find("tbody").html("")
            var html = ""

            if (Object.keys(data).length == 0) {
                toastr.error("No hay curso disponible para la selección.");

            } else {
                $("#DivEstudiantePorMatricular").hide();
                $("#DivVentanaEstudiantePorMatricularV2").show();

                data.forEach(function(element, index) {
                    html += '<tr>'
                    html += '<td>' + j + '</td>'
                    html += '<td>' + element.codigocurso + '</td>'
                    html += '<td>' + element.nombre_horario + '</td>'
                    html += '<td>' + element.nombre_sede + '</td>'
                    html += '<td><button class=" btn btn-sm btn-success" title="Matricular en este curso" onclick="CargarModalmatriculaCursoV2(' + element.id_cursodetalle + ',' + id_matricula + ',' + id_inscripcion + ',' + "'" + nombre_estudiante + "'" + ',' + "'" + element.codigocurso + "'" + ')"><i class="fa fa-check"></i></button></td>'
                    html += '</tr>'
                    j++;
                })
                tabla.find("tbody").append(html)
            }
        })
        .catch(function(ex) { console.error(ex); })

}
//fin

//funcion volver a la lista de los estudiante por matricular
function VolverEstudiantesPorMatricular() {
    $('.desactivarC').fadeIn(500);
    $("#DivVentanaEstudiantePorMatricularV2").hide();
    $("#DivEstudiantePorMatricular").show();
    $('.desactivarC').fadeOut(500);

}
//fin funcion

//funcion guardar  matricula curso estudiantes disponibles

function GuardarMatriculaCursoV2() {
    var V2id_curso = $("#V2id_curso").val();
    var V2id_matricula = $("#V2id_matricula").val();
    var V2id_inscripcion = $("#V2id_inscripcion").val();

    $('.desactivarC').fadeIn(500);
    $.ajax({
        url: "GranPa/AdministrarCursos/MatriculaCursoV2",
        type: "POST",
        data: {
            'V2id_curso': V2id_curso,
            'V2id_matricula': V2id_matricula,
            'V2id_inscripcion': V2id_inscripcion,
        },
        dataType: "JSON",
        success: function(response) {
            $(".desactivarC").fadeOut(500);
            if (response.success == true) {
                toastr.success("Matricula registrada exitosamente.");
                $("#ModalMatriculaEstudianteCursoV2").modal("hide");
                VolverEstudiantesPorMatricular();
                ListarEstudiantePorMatricularEnCurso();

            } else {
                toastr.error(response.mensaje);
            }
        }
    });
}

//funcion buscar estudiantes matriculados en cursos