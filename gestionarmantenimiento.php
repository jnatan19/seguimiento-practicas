<div class="content-wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-12 col-xs-12">
                <div class="box" style="padding-bottom:20px; padding-left: 15px; padding-right: 10px; padding-top: 10px;">
                    <div class="row">
                        <div class="col-md-12 col-xs-12">
                            <div class="box-header">
                                <h1 class="box-title"><B>Corrección de módulos asignados</B></h1>
                            </div>
                        </div>
                    </div>


                    <ul class="nav nav-tabs">
                        <li class="active"><a data-toggle="tab" href="#op1">Adicionar módulo</a></li>
                        <li><a data-toggle="tab" href="#op2">Eliminar dúplicados</a></li>
                    </ul>

                    <div class="tab-content">
                        <div id="op1" class="tab-pane fade in active">
                            <div class="row" style="padding-left: 10px;">
                                <div class="col-md-5 col-xs-12">
                                    <label for="periodo">Seleccione periodo:</label>
                                    <select name="txtperiodo" id="txtperiodo" class="form-control">
                                    </select>
                                </div>

                                <div class="col-md-5 col-xs-12">
                                    <label for="curso">Seleccione curso:</label>
                                    <select name="txtselectcurso" id="txtselectcurso" class="form-control">
                                    </select>
                                </div>
                                <div class="col-md-2 col-xs-12" style="margin-top: 25px;">
                                    <button class="btn btn-primary btn-block" onclick="BuscarCargarAcademica();">Buscar</button>
                                </div>

                                <br>

                                <div class="col-md-12 col-xs-12">
                                    <div class="row">
                                        <div id="resultado" style="padding-bottom:20px; padding-left: 10px; padding-right: 10px; padding-top: 10px; display:none">
                                            <table id="tbl_carga_academica" class="table table-hover table-striped table-condesed" width="100%">
                                                <thead class="titulo">
                                                    <tr>
                                                        <th>No</th>
                                                        <th>Curso</th>
                                                        <th>Módulo</th>
                                                        <th>Périodo</th>
                                                        <th>Sede/Horario</th>
                                                        <th>Docente</th>
                                                        <th>Fecha carga</th>
                                                        <th>Acción</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                    <div class="col-md-12 col-xs-12">
                                        <div class="row">
                                            <div id="procesar" style="display:none">
                                                <hr>

                                                <div class="row">
                                                    <div class="col-md-1">
                                                        <label for="curso">Curso:</label>
                                                        <span class="form-control" id="Mcurso"></span>
                                                    </div>
                                                    <div class="col-md-1">
                                                        <label for="periodo">Périodo:</label>
                                                        <span class="form-control" id="Mperiodo"></span>
                                                    </div>
                                                    <div class="col-md-10" style="top:30px;">
                                                        <span class="text-muted">Información del módulo seleccionado, ingrese la identidad del estudiante a buscar</span>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <label for="modulo">Módulo:</label>
                                                        <span class="form-control" id="Mmodulo"></span>
                                                    </div>

                                                    <div class="col-md-3">
                                                        <label for="sede">sede/Horario:</label>
                                                        <span class="form-control" id="Msede"></span>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label for="docente">Docente:</label>
                                                        <span class="form-control" id="Mdocente"></span>
                                                    </div>
                                                </div>

                                                <div class="row">

                                                    <div class="col-md-4">
                                                        <label for="identidad">Identidad Estudiante:</label>
                                                        <input type="text" name="Bidentidad" id="Bidentidad" class="form-control">
                                                    </div>

                                                    <div class="col-md-2 col-xs-12" style="margin-top: 25px;">
                                                        <button class="btn btn-primary btn-block" onclick="ValidarEstudianteMatriculado();">Buscar</button>
                                                    </div>
                                                    <div class="col-md-2 col-xs-12" style="margin-top: 25px;">
                                                        <button class="btn btn-danger btn-block" onclick="CancelarBusqueda();">Cancelar</button>
                                                    </div>
                                                    <div class="col-md-2 col-xs-12" style="margin-top: 25px;">
                                                        <button disabled class="btn btn-success btn-block" id="Btnmatricular" onclick="ValidarModuloPrograma();">Maricular Módulo</button>
                                                    </div>
                                                </div>
                                                <div id="resultado_estudiante" style="display:none">
                                                    <hr>
                                                    <div class="row">
                                                        <div class="col-md-2">
                                                            <label for="identidad">Identidad:</label>
                                                            <span disabled class="form-control" id="Eidentidad"></span>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label for="Nombre">Nombre:</label>
                                                            <span disabled class="form-control" id="Enombre"></span>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <label for="Programa">Programa:</label>
                                                            <span disabled class="form-control" id="Eprograma"></span>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label for="Horario">Horario/Sede:</label>
                                                            <span disabled class="form-control" id="Esede"></span>
                                                        </div>

                                                    </div>
                                                </div>
                                                <input type="hidden" name="idestudiante" id="idestudiante">
                                                <input type="hidden" name="idcurso" id="idcurso">
                                                <input type="hidden" name="idsede" id="idsede">
                                                <input type="hidden" name="idprograma" id="idprograma">
                                                <input type="hidden" name="idmodulo" id="idmodulo">
                                                <input type="hidden" name="iddocente" id="iddocente">
                                                <input type="hidden" name="idcarga" id="idcarga">


                                                <div class="row">
                                                    <div id="resultado_buscar_estudiante" style="padding-bottom:20px; padding-left: 10px; padding-right: 10px; padding-top: 10px; display:none">
                                                        <table id="tbl_modulo_matriculados" class="table table-hover table-striped table-condesed" width="100%">
                                                            <thead class="titulo">
                                                                <tr>
                                                                    <th>No</th>
                                                                    <th>Périodo</th>
                                                                    <th>Curso</th>
                                                                    <th>Modulo</th>
                                                                    <th>Acción</th>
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
                            </div>

                        </div>
                        <div id="op2" class="tab-pane fade">
                            <div class="row">
                                <div class="col-md-4">
                                    <label for="identidad">Identidad Estudiante:</label>
                                    <input type="text" name="Didentidad" id="Didentidad" class="form-control">
                                </div>
                                <div class="col-md-2 col-xs-12" style="margin-top: 25px;">
                                    <button class="btn btn-primary btn-block" onclick="BuscarModulosDuplicados();InfoEstudiante();">Buscar</button>
                                </div>
                            </div>
                            <div id="info_estudiante" style="display:none">
                        
                            <div class="row">
                                     <div class="col-md-4">
                                        <label for="Nombre">Nombre:</label>
                                        <span disabled class="form-control" id="Dnombre"></span>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="Programa">Programa:</label>
                                        <span disabled class="form-control" id="Dprograma"></span>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="Horario">Horario/Sede:</label>
                                        <span disabled class="form-control" id="Dsede"></span>
                                    </div>
                                    </div>
                            </div>
                            <hr>
                            <div id="info_tbl_modulo" style="display:none">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <table id="tbl_modulo_duplicado" class="table table-hover table-striped table-condesed" width="100%">
                                                <thead class="titulo">
                                                    <tr>
                                                        <th>No</th>
                                                        <th>Curso</th>
                                                        <th>Módulo</th>
                                                        <th>Périodo</th>
                                                        <th>Sede/Horario</th>
                                                        <th>Docente</th>
                                                        <th>Fecha carga</th>
                                                        <th>Acción</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                </tbody>
                                            </table>
                                            <div>
                                            </div>
                                        </div>
                                    </div>
                            </div>
                            


                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!--modal para editar el estado de la inscripción del estudiante -->
    <div class="modal fade" id="ModalEliminarModulo">
        <div class="modal-dialog" style="width:38vw">
            <div class="modal-content">
                <div class="modal-header bg-primary">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title"><B>Eliminar módulo</B></h4>
                </div>
                <div class="modal-body">
                    <form id="Cambiar-Horario" method="POST">
                        <div class="row">
                            <input type="hidden" id="txtidcarga" name="txtidcarga">
                           <section>
                                <p class="mensajeconfirm"  style="text-align:center">¿Desea elimiar el módulo selecionado?</p>
                            </section>
                        </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" onclick="EliminarModulo();">Aceptar</button>
                </div>
                </form>
            </div>
            <!-- /.modal-content -->
        </div>
    </div>



    <!--Modal eliminar matricula !-->
    <div class="modal fade" id="ModalGuardarModulo">
        <div class="modal-dialog" style="width:38vw">
            <div class="modal-content">
                <div class="modal-header bg-primary">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title"><B>Guardar Modulo</B></h4>
                </div>
                <div class="modal-body">
                    <form id="GuardarModulo" method="POST">
                        <div class="row">

                            <section>
                                <p class="mensajeconfirm" style="text-align:center">
                                    ¿Desea guardar el módulo al estudiante seleccionado?</p>
                            </section>
                        </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" onclick="GuardarCargarModulo();">Aceptar</button>
                </div>
                </form>
            </div>
            <!-- /.modal-content -->
        </div>
    </div>

    <script src="javascripts/gestionarmantenimiento.js"></script>