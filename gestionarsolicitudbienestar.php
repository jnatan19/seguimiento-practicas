<?php session_start() ?>
<div class="content-wrapper">
    <div class="col-xs-12">
        <div class="box">
            <div class="row">
                <div class="col-md-11">
                    <div class="box-header">
                        <h1 class="box-title"><B>Administrar Solicitudes:</B></h1>
                    </div>
                </div>

            </div>
            <input type="hidden" name="usuario_sesion" id="usuario_sesion" value="<?=  $_SESSION['nombres']; ?>">
            <ul class="nav  nav-pills">
                <li class="active"><a data-toggle="tab" href="#op1">Estudiantes / Egresados <i class="fa fa-child" style="font-size:24px"></i> </a> </li>
                <li><a data-toggle="tab" href="#op2">Docentes <i class="fa fa-group" style="font-size:24px"></i></a></li>
             </ul>



            <!-- /.box-header -->
            <div class="box-body table-responsive ">
                <div class="tab-content">
                    <div id="op1" class="tab-pane fade in active">
                        <div id="sol_estudiante">
                            <table class="display" width="100%" id="tbl_solicitud_estudiante">
                                <thead class="bg-primary">
                                    <tr>
                                        <th>No.</th>
                                        <th>Nombre estudiante</th>
                                        <th>Tipo solicitud</th>
                                        <th>Motivo solicitud</th>
                                        <th>Estado</th>
                                        <th>Fecha Solicitud</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>

                        <div id="pro_solestudiante" style="display:none">
                            <div class="box">
                                <div class="modal-header bg-primary">
                                    <h4 class="modal-title">Procesar Solicitud</h4>
                                </div>
                                <div class="modal-body">
                                    <div class="row">
                                             <input class="form-control" type="hidden" id="idsolicitud" name="idsolicitud">
                                            <div class="row">
                                                <div class="col-md-1">
                                                    <label for="lblNumero">Número:</label>
                                                    <span class="form-control input-sm" id="Snumero"></span>
                                                </div>
                                                <div class="col-md-2">
                                                    <label for="lblfecha">Fecha solicitud:</label>
                                                    <span class="form-control input-sm" id="Sfechasolicitud"></span>
                                                </div>

                                                <div class="col-md-2">
                                                    <label for="lblestado">Estado solicitud:</label>
                                                    <span class="form-control input-sm" id="Sestado"></span>
                                                </div>

                                                <div class="col-md-2">
                                                    <label for="lblfechaacepta">Fecha Aceptación:</label>
                                                    <span class="form-control input-sm" id="Sfechaacepta"></span>
                                                </div>

                                                <div class="col-md-2">
                                                    <label for="Lblidentificacion">identificación:</label>
                                                    <span class="form-control input-sm" id="Sidentificacion"></span>
                                                </div>

                                                <div class="col-md-2" style="top:20px;">
                                                    <button type="button" id="regresar" class="btn btn-block btn-danger" title="Regresar" onclick="RegresarSolicitudEstudiante();"><i class="fa fa-mail-reply"></i> Regresar
                                                </div>

                                            </div>
                                            <div class="row">
                                                <div class="col-md-3">
                                                    <label for="lblNombre">Nombre:</label>
                                                    <span class="form-control input-sm" id="Snombre"></span>
                                                </div>
                                                <div class="col-md-2">
                                                    <label for="lblcelular">Celular:</label>
                                                    <span class="form-control input-sm" id="Scelular"></span>
                                                </div>
                                                <div class="col-md-2">
                                                    <label for="lbltelefono">Teléfono:</label>
                                                    <span class="form-control input-sm" id="Stelefono"></span>
                                                </div>
                                                <div class="col-md-2">
                                                    <label for="lblemail">Email:</label>
                                                    <span class="form-control input-sm" id="Semail"></span>
                                                </div>
                                                <div class="col-md-3">
                                                    <label for="lbltipo">Tipos solicitud:</label>
                                                    <span class="form-control input-sm" id="Stipo"></span>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-5">
                                                    <label for="lblPrograma">Programa académico:</label>
                                                    <span class="form-control input-sm" id="Sprograma"></span>
                                                </div>
                                                <div class="col-md-7">
                                                    <label for="lblNombre">Descripción de la solicitud:</label>
                                                    <span class="form-control input-sm" id="Smotivo"></span>
                                                </div>

                                            </div>
                                            <br>
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <ul class="nav nav-tabs">
                                                        <li class="active"><a data-toggle="tab" href="#R1">Registro de seguimiento</a></li>
                                                        <li><a data-toggle="tab" href="#R2">Historial seguimiento <span class="badge" id="NitemR2"></span> </a></li>
                                                    </ul>

                                                    <div class="tab-content">
                                                        <div id="R1" class="tab-pane fade in active">
                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <label for="lblsegumineto">Observaciones de seguimiento:</label>
                                                                    <textarea rows="5" name="Sseguimiento" id="Sseguimiento" class="form-control"></textarea>
                                                                </div>

                                                            </div>
                                                        </div>
                                                        <div id="R2" class="tab-pane fade">
                                                            <table class="table table-hover table-striped table-condesed table-sm" width="100%" id="tbl_historial_estudiante">
                                                                <thead class="titulo">
                                                                    <tr>
                                                                        <th>No.</th>
                                                                        <th>Observaciones</th>
                                                                        <th>Fecha</th>
                                                                        <th>Usuario</th>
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
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-primary" onclick="RegistrasSeguimientoSolicitud();">Guardar</button>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div id="op2" class="tab-pane fade">
                    <div id="sol_docente">
                            <table class="display" width="100%" id="tbl_solicitud_docente">
                                <thead class="bg-primary">
                                    <tr>
                                        <th>No.</th>
                                        <th>Nombre docente</th>
                                        <th>Tipo solicitud</th>
                                        <th>Estado</th>
                                        <th>Fecha Solicitud</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>

                     
                        <div id="pro_soldocente" style="display:none">
                            <div class="box">
                                <div class="modal-header bg-primary">
                                    <h4 class="modal-title">Procesar Solicitud</h4>
                                </div>
                                <div class="modal-body">
                                    <div class="row">
                                             <input class="form-control" type="hidden" id="idsolicitud_docente" name="idsolicitud_docente">
                                            <div class="row">
                                                <div class="col-md-1">
                                                    <label for="lblNumero">Número:</label>
                                                    <span disabled class="form-control input-sm" id="SnumeroDocente"></span>
                                                </div>
                                                <div class="col-md-2">
                                                    <label for="lblfecha">Fecha solicitud:</label>
                                                    <span disabled class="form-control input-sm" id="SfechasolicitudDocente"></span>
                                                </div>

                                                <div class="col-md-2">
                                                    <label for="lblestado">Estado solicitud:</label>
                                                    <span disabled class="form-control input-sm" id="SestadoDocente"></span>
                                                </div>

                                                <div class="col-md-2">
                                                    <label for="lblfechaacepta">Fecha Aceptación:</label>
                                                    <span disabled class="form-control input-sm" id="SfechaaceptaDocente"></span>
                                                </div>

                                                <div class="col-md-2">
                                                    <label for="Lblidentificacion">identificación:</label>
                                                    <span disabled class="form-control input-sm" id="SidentificacionDocente"></span>
                                                </div>

                                                <div class="col-md-2" style="top:20px;">
                                                    <button type="button" id="regresar" class="btn btn-block btn-danger" title="Regresar" onclick="RegresarSolicitudDocente();"><i class="fa fa-mail-reply"></i> Regresar
                                                </div>

                                            </div>
                                            <div class="row">
                                                <div class="col-md-3">
                                                    <label for="lblNombre">Nombre:</label>
                                                    <span disabled class="form-control input-sm" id="SnombreDocente"></span>
                                                </div>
                                                <div class="col-md-2">
                                                    <label for="lblcelular">Telefono 1:</label>
                                                    <span disabled class="form-control input-sm" id="ScelularDocente"></span>
                                                </div>
                                                <div class="col-md-2">
                                                    <label for="lbltelefono">Teléfono 2:</label>
                                                    <span disabled class="form-control input-sm" id="StelefonoDocente"></span>
                                                </div>
                                                <div class="col-md-2">
                                                    <label for="lblemail">Email:</label>
                                                    <span  disabled class="form-control input-sm" id="SemailDocente"></span>
                                                </div>
                                                <div class="col-md-3">
                                                    <label for="lbltipo">Tipos solicitud:</label>
                                                    <span disabled class="form-control input-sm" id="StipoDocente"></span>
                                                </div>
                                            </div>
                                            <div class="row">
                                                 <div class="col-md-12">
                                                    <label for="lblNombre">Descripción de la solicitud:</label>
                                                    <span disabled class="form-control input-sm" id="SmotivoDocente"></span>
                                                </div>

                                            </div>
                                            <br>
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <ul class="nav nav-tabs">
                                                        <li class="active"><a data-toggle="tab" href="#RD1">Registro de seguimiento</a></li>
                                                        <li><a data-toggle="tab" href="#RD2">Historial seguimiento <span class="badge" id="NitemRD2"></span> </a></li>
                                                    </ul>

                                                    <div class="tab-content">
                                                        <div id="RD1" class="tab-pane fade in active">
                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <label for="lblsegumineto">Observaciones de seguimiento:</label>
                                                                    <textarea rows="5" name="Sseguimiento_docente" id="Sseguimiento_docente" class="form-control"></textarea>
                                                                </div>

                                                            </div>
                                                        </div>
                                                        <div id="RD2" class="tab-pane fade">
                                                            <table class="table table-hover table-striped table-condesed table-sm" width="100%" id="tbl_historial_docente">
                                                                <thead class="titulo">
                                                                    <tr>
                                                                        <th>No.</th>
                                                                        <th>Observaciones</th>
                                                                        <th>Fecha</th>
                                                                        <th>Usuario</th>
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
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-primary" onclick="RegistrasSeguimientoSolicitudDocente();">Guardar</button>
                                </div>

                            </div>
                        </div>   
                    </div>
              
                </div>


            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="AceptarSolicitud">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Aceptar Solicitud</h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <form id="Aceptar-Solicitud" method="POST">
                        <input class="form-control" type="hidden" id="txtid_solicitud" name="txtid_solicitud">
                        <div class="input-item col-xs-12">
                            <label for="lbltipo">Tipo:
                                <span class="required">*</span>
                            </label>
                            <span class="form-control" id="txttiposolicitud" name="txttiposolicitud"></span>
                        </div>
                        <div class="input-item col-xs-12">
                            <label for="lbldescripcion">Descripción solicitud:
                                <span class="required">*</span>
                            </label>
                            <textarea rows="3" disabled id="txtmotivosolicitud" name="txtmotivosolicitud" class="form-control">
                        </textarea>
                        </div>

                        <div class="input-item col-xs-12">
                            <label for="lblfecha">Fecha cita atención:
                                <span class="required">*</span>
                            </label>
                            <input type="date" name="txtfecha_acepta" id="txtfecha_acepta" class="form-control" autofocus>
                        </div>

                        <div class="input-item col-xs-12">
                            <label for="lblonservacion">Escriba observación:
                                <span class="required">*</span>
                            </label>
                            <textarea rows="3" id="txtobservacion_acepta" name="txtobservacion_acepta" class="form-control">
                        </textarea>
                        </div>

                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="RegistrarAceptarSolicitud();">Guardar</button>
            </div>
        </div>
    </div>
</div>


<!-- modal para eliminar informacion del seguimiento -->
<div class="modal fade" id="ModalEliminarSeguimientoEstudiante">
    <div class="modal-dialog" style="width:38vw">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Eliminar item seguimiento</h4>
            </div>
            <div class="modal-body">
                <div class="row">
                 <input type="hidden" name="bs_seguimiento" id="bs_seguimiento">
                        <section>
                        <p style="text-align: center;"> ¿Desea eliminar la información seleccionada?</p>
                        </section>
               
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="EliminarItemSeguimientoEstudiante();">Aceptar</button>
            </div>
        </div>
    </div>
</div>

<!-- modal para cancelar el seguimiento -->
<div class="modal fade" id="ModalCancelarSolicitudEstudiante">
    <div class="modal-dialog" style="width:38vw">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Cancelar Solicitud</h4>
            </div>
            <div class="modal-body">
                <div class="row">
                 <input type="hidden" name="Cid_solicitud" id="Cid_solicitud">
                        <section>
                        <div class="input-item col-xs-12">
                         <label for="lblonservacion">Escriba observación por movito de cancelación solicitud:
                                <span class="required">*</span>
                            </label>
                            <textarea rows="3" id="bae_obscancela" name="bae_obscancela" class="form-control">
                        </textarea>
                        </div>
                        </section>
               
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="CancelarSolicitudEstudiante();">Aceptar</button>
            </div>
        </div>
    </div>
</div>

<!-- modal para cerrar solicitud estudainte -->
<div class="modal fade" id="ModalCerrarSolicitudEstudiante">
    <div class="modal-dialog" style="width:38vw">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Cerrar solicitud</h4>
            </div>
            <div class="modal-body">
                <div class="row">
                <input type="hidden" name="Ceid_solicitud" id="Ceid_solicitud">
                        <section>
                        <p style="text-align: center;"> ¿Desea cerrar la solicitud seleccionada?</p>
                        </section>
               
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="CerrarSolicitudEstudiante();">Aceptar</button>
            </div>
        </div>
    </div>
</div>

<!-- modal para aceptar la solicitud del codente -->
<div class="modal fade" id="AceptarSolicitudDocente">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Aceptar Solicitud</h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <form id="Aceptar-Solicitud-Docente" method="POST">
                        <input class="form-control" type="hidden" id="txtid_solicitud_docente" name="txtid_solicitud_docente">
                        <div class="input-item col-xs-12">
                            <label for="lbltipo">Tipo:
                                <span class="required">*</span>
                            </label>
                            <span class="form-control" id="txttiposolicitud_docente" name="txttiposolicitud_docente"></span>
                        </div>
                        <div class="input-item col-xs-12">
                            <label for="lbldescripcion">Descripción solicitud:
                                <span class="required">*</span>
                            </label>
                            <textarea rows="3" disabled id="txtmotivosolicitud_docente" name="txtmotivosolicitud_docente" class="form-control">
                        </textarea>
                        </div>

                        <div class="input-item col-xs-12">
                            <label for="lblfecha">Fecha cita atención:
                                <span class="required">*</span>
                            </label>
                            <input type="date" name="txtfecha_acepta_docente" id="txtfecha_acepta_docente" class="form-control" autofocus>
                        </div>

                        <div class="input-item col-xs-12">
                            <label for="lblonservacion">Escriba observación:
                                <span class="required">*</span>
                            </label>
                            <textarea rows="3" id="txtobservacion_acepta_docente" name="txtobservacion_acepta_docente" class="form-control">
                        </textarea>
                        </div>

                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="RegistrarAceptarSolicitudDocente();">Guardar</button>
            </div>
        </div>
    </div>
</div>

<!-- modal para eliminar informacion del seguimiento docente -->
<div class="modal fade" id="ModalEliminarSeguimientoDocente">
    <div class="modal-dialog" style="width:38vw">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Eliminar item seguimiento</h4>
            </div>
            <div class="modal-body">
                <div class="row">
                 <input type="hidden" name="bs_seguimiento_docente" id="bs_seguimiento_docente">
                        <section>
                        <p style="text-align: center;"> ¿Desea eliminar la información seleccionada?</p>
                        </section>
               
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="EliminarItemSeguimientoDocente();">Aceptar</button>
            </div>
        </div>
    </div>
</div>


<!-- modal para cancelar solicitud del docente-->
<div class="modal fade" id="ModalCancelarSolicitudDocente">
    <div class="modal-dialog" style="width:38vw">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Cancelar Solicitud</h4>
            </div>
            <div class="modal-body">
                <div class="row">
                 <input type="hidden" name="Cid_solicitud_docente" id="Cid_solicitud_docente">
                        <section>
                        <div class="input-item col-xs-12">
                         <label for="lblonservacion">Escriba observación por movito de cancelación solicitud:
                                <span class="required">*</span>
                            </label>
                            <textarea rows="3" id="bad_obscancela_docente" name="bad_obscancela_docente" class="form-control">
                        </textarea>
                        </div>
                        </section>
               
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="CancelarSolicitudDocente();">Aceptar</button>
            </div>
        </div>
    </div>
</div>

<!-- modal para cerrar solicitud docente -->
<div class="modal fade" id="ModalCerrarSolicitudDocente">
    <div class="modal-dialog" style="width:38vw">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Cerrar solicitud</h4>
            </div>
            <div class="modal-body">
                <div class="row">
                <input type="hidden" name="Ceid_solicitud_docente" id="Ceid_solicitud_docente">
                        <section>
                        <p style="text-align: center;"> ¿Desea cerrar la solicitud seleccionada?</p>
                        </section>
               
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="CerrarSolicitudDocente();">Aceptar</button>
            </div>
        </div>
    </div>
</div>


<script src="javascripts/gestionarbienestar.js"></script>