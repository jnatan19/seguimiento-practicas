<style>
    table td {
        vertical-align: middle !important;
    }
</style>
<div class="content-wrapper">
    <section class="content">
        <div class="box" style="padding-bottom:10px; padding-left: 10px; padding-right: 10px; padding-top: 10px;">
            <div class="row">
                <div class="col-md-12 col-xs-12">
                    <div class="box-header">
                        <h1 class="box-title"><B>Administrar Cursos</B></h1>
                    </div>
                </div>
            </div>
            <ul class="nav nav-tabs nav nav-pills">
                <li><a class="active" data-toggle="tab" href="#opt_c1">Estudiantes sin grupo <i class="fa fa-user-plus" style="font-size:24px"></i> <span id="Cnuevos" class="badge badge-danger"></span> </a></li>
                <li><a data-toggle="tab" href="#opt_c2">Listados <i class="fa fa-folder-open-o" style="font-size:24px"></i></a></li>
                <li><a data-toggle="tab" href="#opt_c3">Buscar estudiantes <i class="fa fa-folder-open-o" style="font-size:24px"></i></a></li>
            </ul>
            <div class="tab-content">
                <div id="opt_c1" class="tab-pane fade in active"><br>
                    <div id="resultado_estudiantes_nuevos">
                        <div class="row">
                            <div class="col-md-12">
                                <button class="btn btn-info" onclick="recargar_pestana_uno()">Recargar tabla</button><br><br>
                                <table id="tbl_lista_estudiantes_nuevo" class="table table-hover table-striped table-condesed" width="100%" style="font-size: small;">
                                    <thead class="titulo">
                                        <tr>
                                            <th>Id</th>
                                            <th>Identidad</th>
                                            <th>Apellidos/Nombre</th>
                                            <th>Programa Académico</th>
                                            <th style="width: 135px;">Acción</th>
                                        </tr>
                                    </thead>
                                    <tbody class="buscar">
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="opt_c2" class="tab-pane"><br>
                    <div class="row" id="divbuscarcurso">
                        <div class="col-md-12">
                            <label style="padding-left: 15px;">Asignación de módulos a cursos</label>
                            <div class="col-md-12 col-xs-12">
                                <input type="text" id="buscarcursos" name="buscarcursos" class="form-control" placeholder="ingrese información del curso a buscar, código del curso, sede, programa...." autocomplete="off" autofocus="" data-toggle="tooltip" title="Ingrese información de búsqueda" onkeyup="Busquedacursos()" ;>
                                <div id="resultado_cursos"></div>
                            </div>
                        </div>
                    </div>
                    <input type="hidden" name="txtid_estudiante" id="txtid_estudiante">
                    <input type="hidden" name="txtid_curso" id="txtid_curso">
                    <input type="hidden" name="dia_horario" id="dia_horario">
                    <input type="hidden" name="periodoinicio" id="periodoinicio">
                    <input type="hidden" name="sede" id="sede">
                    <input type="hidden" name="programa" id="programa">
                    <input type="hidden" name="curso" id="curso">
                    <input type="hidden" name="horario" id="horario">
                    <input type="hidden" name="codigo_curso" id="codigo_curso">
                    <input type="hidden" name="nombre_programa" id="nombre_programa">
                    <input type="hidden" name="nombre_sede" id="nombre_sede">
                    <input type="hidden" name="nombre_horario" id="nombre_horario">
                    <div id="resultado" style="display:none;">
                        <div class="col-md-12">
                            <div id="regreso">
                                <button class="btn btn-danger btn-sm" onclick="RegresarBuscarCurso()"> <i class="fa fa-mail-reply"></i> Regresar</button>
                                <button title="Promover o copiar a otro periodo y/o grupo" class="btn btn-warning btn-sm" onclick="promoverEstudiantes()">Promover o copiar</button><br><br>
                            </div>
                            <div id="copiador" style="display: none;">
                                <div class="btn btn-success btn-sm" onclick="hacercopiapromocionestudiantes()">Realizar Copia</div>
                                <div class="btn btn-danger btn-sm" onclick="cancelarcopiapromocionestudiante()">Cancelar Copia</div>
                                <select style="width: 20%;" id="todosCursos" class="form-control select2">
                                    <option value="">Seleccionar curso</option>
                                </select><br><br>
                            </div>

                            <table class="table table-hover table-striped table-condesed">
                                <thead class="bg-primary">
                                    <th>Curso</th>
                                    <th>Programa académico</th>
                                    <th>Sede/Horario</th>
                                    <th>Périodo inicio</th>
                                </thead>
                                <tbody>
                                    <td id="Scurso"></td>
                                    <td id="Sprograma"></td>
                                    <td id="Shorario"></td>
                                    <td id="Speriodo"></td>
                                </tbody>
                            </table>
                        </div>
                        <div class="content">
                            <h4>Estudiantes del Curso</h4>
                            <div class="row" style="height:350px; overflow-y:scroll;">
                                <div class="col-xs-12 col-md-12">
                                    <div class="box">
                                        <div class="box-body">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <span style="color:red">*</span>
                                                    <span class="text-muted">OBSERVACION: Recuerde desmatricular al estudiante en caso de querer cambiarlo a un grupo con otro programa asignado</span>
                                                </div>
                                            </div>
                                            <br>
                                            <input type="text" class="form-control" id="filter_tbl_estudiante"><br>
                                            <table id="tbl_estudiante" class="table table-hover table-striped table-condesed" width="100%">
                                                <thead class="titulo">
                                                    <th>#</th>
                                                    <th>D. de Identidad</th>
                                                    <th>Nombre</th>
                                                    <th>Colegio</th>
                                                    <th style="width: 135px;">Acción</th>
                                                </thead>
                                                <tbody>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="opt_c3" class="tab-pane"><br>
                    <div id="resultado_estudiantes_nuevos">
                        <div class="row">
                            <div class="col-md-12">
                                <button class="btn btn-info" onclick="recargar_pestana_tres()">Recargar tabla</button><br><br>
                                <table id="tbl_lista_estudiantes_en_curso" class="table table-hover table-striped table-condesed" style="font-size: 10px;" width="100%">
                                    <thead class="titulo">
                                        <tr>
                                            <th>Id</th>
                                            <th>Identidad</th>
                                            <th>1<sup>er</sup> Apellido</th>
                                            <th>2<sup>o</sup> Apellido</th>
                                            <th>1<sup>er</sup> Nombre</th>
                                            <th>2<sup>o</sup> Nombre</th>
                                            <th>Colegio</th>
                                            <th>Programa Académico</th>
                                            <th>Grupo asignado</th>
                                            <!-- <th>Periodo</th>
                                            <th>Horario</th> -->
                                            <th style="width: 135px !important;">Acción</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<div class="modal fade" id="cambiarGrupo">
    <div class="modal-dialog modal-sm" style="width:38vw">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><B>Cambiar grupo Estudiante</B></h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <label>Curso o Grupo <span class="required">*</span></label>
                        <select name="grupo_cambio" id="grupo_cambio" class="form-control select2" style="width: 100%;">
                            <option value="">Seleccione curso</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="confirmar_cambiar();">Aceptar</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="confirmar_sacar">
    <div class="modal-dialog modal-sm" style="width:38vw">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><B>Retirar Estudiante</B></h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <label>Elige el grupo: <span class="required">*</span></label>
                        <select name="grupoEliminar" id="grupoEliminar" class="form-control select2" style="width: 100%;"></select>
                        <br><br>
                    </div>
                    <div class="col-md-12">
                        <p class="text-center"><b>¿Está seguro de sacar a esta persona del grupo?</b></p>
                        <p class="text-center"><b id="span_nombre_persona"></b></p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-danger" onclick="confirmar_sacar();">Aceptar</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalAsignarCursoAEstudiante">
    <div class="modal-dialog modal-sm" style="width:38vw">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><B>Asignar grupo al estudiante</B></h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <select style="width: 100%;" name="curso_destino" id="curso_destino" class="form-control select2">Seleccione curso</select>
                        <div id="div_info">
                            <br><br>
                            <label>Periodo / Lugar / Docente:</label> <span id="periodo_curso"></span><br>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Cancelar</button>
                <button type="button" id="btn-confirm-ok" class="btn btn-primary" onclick="asignarCurso();">Aceptar</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal_cambiar_programa">
    <div class="modal-dialog modal-sm" style="width:38vw">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><B>Cambiar programa al estudiante</B></h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <label>Programa: <span class="required">*</span></label>
                        <select style="width: 100%;" name="programa_asignado" id="programa_asignado" class="form-control select2">Seleccione programa</select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Cancelar</button>
                <button type="button" id="btn-confirm-ok" class="btn btn-primary" onclick="cambiarPrograma();">Aceptar</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="agregarGrupoPeriodo">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><B>Copiar estudiante en otro grupo</B></h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <form>
                        <input type="hidden" id="inscipcion_copiar">
                        <input type="hidden" id="curso_copiar">
                        <div class="col-md-12">
                            <p>A continuación selecciona el grupo donde pertenecerá, ya sea en un periodo siguiente con el mismo grupo o en otro.</p>
                        </div>
                        <div class="col-md-6">
                            <label>Programa: <span class="required">*</span></label>
                            <select style="width: 100%;" name="programa_copiar" id="programa_copiar" class="form-control select2">
                                <option value="">Seleccionar programa</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label>Grupo: <span class="required">*</span></label>
                            <select style="width: 100%;" name="grupo_copiar" id="grupo_copiar" class="form-control select2">
                                <option value="">Seleccionar curso</option>
                            </select>
                        </div>
                        <div id="divPeriodosCopiar" class="col-md-12 grilla" style="padding-top: 8px; padding-bottom: 8px; border: 1px solid #f4f4f4 !important; margin-top: 8px; margin-bottom: 8px; display: none;"></div>
                        <div class="col-md-12">
                            <p><b>ASIGNACIONES</b></p>
                        </div>
                        <div class="col-md-12 tabla-corrector-pegas">
                            <table class="table table-bordered table-condensed table-hover table-striped" id="tbl_asignaciones">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Periodo</th>
                                        <th>Modulo</th>
                                        <th>Docente</th>
                                        <th>Horario</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Cancelar</button>
                <button type="button" id="btn-confirm-ok" class="btn btn-primary" onclick="RealizarCopiaDelEstudiante();">Aceptar</button>
            </div>
        </div>
    </div>
</div>

<script src="javascripts/gestionaradmcurso.js?v=<?php echo time(); ?>"></script>