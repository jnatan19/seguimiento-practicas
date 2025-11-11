<?php session_start() ?>
<style>
    .ancho {
        vertical-align: middle !important;

    }
</style>
<div class="content-wrapper">
    <div class="col-xs-12">
        <div class="box">
            <div class="row">
                <div class="col-md-11">
                    <div class="box-header">
                        <h1 class="box-title"><B>Seguimiento inasistencias:</B></h1>
                    </div>
                </div>

            </div>
            <div class="box-body">
                <input type="hidden" name="usuario_sesion" id="usuario_sesion" value="<?= $_SESSION['nombres']; ?>">

                <ul class="nav nav-tabs">
                    <li class="active"><a data-toggle="tab" href="#S1">Gestionar Seguimientos</a></li>
                    <li><a data-toggle="tab" href="#S2">Resultado Seguimiento</a></li>
                    <li><a data-toggle="tab" href="#S3">Comportamientos de Grupos</a></li>
                </ul>

                <div class="tab-content">
                    <div id="S1" class="tab-pane fade in active">
                        <div class="row">
                            <div id="cabezaconsulta">
                                <div class="col-md-4 col-xs-4">
                                    <label for="periodo">Seleccione périodo:</label>
                                    <select name="txtperiodo" id="txtperiodo" class="form-control">
                                    </select>
                                </div>

                                <div class="col-md-2 col-xs-2" style="margin-top:25px;">
                                    <button class="btn btn-primary btn-block" onclick="ConsultaCargaAcademicaDocente();">Consultar</button>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <br>

                            <div id="resultadocargaacademica" style="display: none;">
                                <div class="box">
                                    <table id="tbl_cursos_carga_academica" class="table table-hover table-striped table-condesed" width="100%">
                                        <thead class="titulo">
                                            <th>No</th>
                                            <th>Périodo</th>
                                            <th>Curso</th>
                                            <th>Cantidad</th>
                                            <th>Salón</th>
                                            <th>Módulo/Sede/Horario</th>
                                            <th style="width: 25%;">Docente</th>
                                            <th style="width:10px">Acción</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                        <tfoot>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>

                        </div>

                        <div id="infogrupo" style="display: none;">
                            <input type="hidden" name="Didcurso" id="Didcurso">
                            <input type="hidden" name="Didperiodo" id="Didperiodo">
                            <div class="row">
                                <div class="col-md-2">
                                    <labelm for="lblperiodo">Périodo:</label>
                                        <span id="Tperiodo" class="form-control"></span>
                                </div>
                                <div class="col-md-2">
                                    <labelm for="lblcurso">Curso:</label>
                                        <span id="Tcurso" class="form-control"></span>
                                </div>
                                <div class="col-md-1">
                                    <labelm for="lblsalon">Salón:</label>
                                        <span id="Tsalon" class="form-control"></span>
                                </div>
                                <div class="col-md-1">
                                    <labelm for="lblnestudiante">No estudiante:</label>
                                        <span id="Testudiante" class="form-control"></span>
                                </div>
                                <div class="col-md-6">
                                    <labelm for="lblmodulo">Módulo:</label>
                                        <span id="Tmodulo" class="form-control"></span>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <labelm for="lblsede">Sede/Horario:</label>
                                        <span id="Tsede" class="form-control"></span>
                                </div>
                                <div class="col-md-4">
                                    <labelm for="lbldcente">Docente</label>
                                        <span id="Tdocente" class="form-control"></span>
                                </div>
                                <div class="col-md-2">
                                    <labelm for="lbldfecha">Fecha inicio/fin</label>
                                        <span id="Tfecha" class="form-control"></span>
                                </div>
                                <div class="col-md-2 col-xs-2" style="margin-top:20px;">
                                    <button class="btn btn-success btn-block" onclick="RegresarSeguimientoCurso();"><i class="fa fa-mail-reply"></i> Regresar</button>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4 col-xs-2">
                                    <label for="fechasemana">Desde la fecha:</label>
                                    <select name="txtdesdefecha" id="txtdesdefecha" class="form-control">
                                    </select>
                                </div>
                                <div class="col-md-4 col-xs-2">
                                    <label for="fechasemana">Hasta la fecha:</label>
                                    <select name="txthastafecha" id="txthastafecha" class="form-control">
                                    </select>
                                </div>
                                <div class="col-md-2 col-xs-2" style="margin-top:20px;">
                                    <button class="btn btn-primary btn-block" onclick="IndicadorInasistencia();">Consultar</button>
                                </div>
                            </div>
                            <br>
                            <div class="row">
                                <div id="InfoInasistencia" style="display:none;">

                                    <ul class="nav nav-tabs">
                                        <li class="active"><a data-toggle="tab" href="#A1">Indicador</a></li>
                                        <li><a data-toggle="tab" href="#A2">Inasistencias</a></li>
                                    </ul>
                                    <br>
                                    <div class="tab-content">
                                        <div id="A1" class="tab-pane fade in active">
                                            <div class="box">
                                                <table id="tbl_indicador" class="table table-hover table-striped table-condesed" width="100%">
                                                    <thead class="titulo">
                                                        <th>No</th>
                                                        <th>Total Inasistencias</th>
                                                        <th>% Asistencia</th>
                                                        <th>% Inasistencia</th>
                                                        <th>Indicador</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                    </tbody>
                                                    <tfoot>
                                                    </tfoot>
                                                </table>
                                            </div>
                                        </div>
                                        <div id="A2" class="tab-pane fade">
                                            <div class="box">
                                                <table id="tbl_inasistencia" class="table table-hover table-striped table-condesed" width="100%">
                                                    <thead class="titulo">
                                                        <th>Id</th>
                                                        <th>Nombre</th>
                                                        <th>Email</th>
                                                        <th>Teléfono</th>
                                                        <th>Celular</th>
                                                        <th>Concepto</th>
                                                        <th>¿Seguimiento?</th>
                                                        <th>Fecha inasistencia</th>
                                                        <th>Acción</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                    </tbody>
                                                    <tfoot>
                                                    </tfoot>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div id="S2" class="tab-pane fade">
                        <div class="row">
                            <div class="col-md-4 col-xs-4">
                                <label for="periodo">Seleccione périodo:</label>
                                <select name="txtperiodoseguimiento" id="txtperiodoseguimiento" class="form-control">
                                </select>
                            </div>
                            <div class="col-md-2 col-xs-2" style="margin-top:25px;">
                                <button class="btn btn-primary btn-block" onclick="ResultadoSeguimiento();">Consultar</button>
                            </div>
                        </div>
                        <br>
                        <div id="resultadoseguimiento" style="display: none;">
                            <div class="box">
                                <table id="tbl_seguimiento" class="table table-hover table-striped table-condesed" width="100%">
                                    <thead class="titulo">
                                        <th>No</th>
                                        <th>Périodo</th>
                                        <th>Identidad/Nombre</th>
                                        <th>Motivo ausencia/Observación</th>
                                        <th>Fecha Ausencia</th>
                                        <th style="width: 20%;">Usuario</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                    <tfoot>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div id="S3" class="tab-pane fade">
                        <div class="row">
                            <div class="col-md-4 col-xs-4">
                                <label for="periodo">Seleccione périodo:</label>
                                <select name="txtperiodocomportamiento" id="txtperiodocomportamiento" class="form-control">
                                </select>
                            </div>
                            <div class="col-md-2 col-xs-2" style="margin-top:25px;">
                                <button class="btn btn-primary btn-block" onclick="ComportamientoInasistencia();">Consultar</button>
                            </div>
                        </div>
                        <br>
                        <div id="resultadocomportamiento" style="display: none;">
                            <ul class="nav nav-tabs">
                                <li class="active"><a data-toggle="tab" href="#G1">Grupo con registro de asistencia</a></li>
                                <li><a data-toggle="tab" href="#G2">Grupo sin registro de asistencia</a></li>
                             </ul>
                            <div class="tab-content">
                                <div id="G1" class="tab-pane fade in active">
                                <div class="box">
                                <table id="tbl_comportamiento" class="table table-hover table-striped table-condesed" width="100%">
                                    <thead class="titulo">
                                        <th>No</th>
                                        <th>Périodo</th>
                                        <th>Curso</th>
                                        <th>Cantidad</th>
                                        <th>Programa</th>
                                        <th>Sede</th>
                                        <th>Horario</th>
                                        <th>Asistencias</th>
                                        <th>Inasistencias</th>
                                        <th>%Inasistencia</th>
                                        <th>Indicador</th>
                                        </tr>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                    <tfoot>
                                    </tfoot>
                                </table>
                                </div>
                                </div>
                                <div id="G2" class="tab-pane fade">
                          
                                <div class="box">
                                <table id="tbl_noasistencia" class="table table-hover table-striped table-condesed" width="100%">
                                    <thead class="titulo">
                                        <th>No</th>
                                        <th>Périodo</th>
                                        <th>Curso</th>
                                        <th>Sede/Horario</th>
                                        <th>Docente</th>
                                        <th>Email</th>
                                        <th colspan="2">Acción</th>
                                        </tr>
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
    </div>
    <!-- /.box-header -->

</div>
</div>
</div>


<!-- modal para cancelar solicitud del docente-->
<div class="modal fade" id="ModalSeguimientoInasistencia">
    <div class="modal-dialog" style="width:38vw">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Seguimiento inasistencia</h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <form id="Registrar-Seguimiento">

                        <input type="hidden" name="id_asistencia" id="id_asistencia">
                        <div class="input-item col-xs-12">
                            <label for="lblonservacion">Motivo ausencia:
                                <span class="required">*</span>
                            </label>
                            <select name="txtausencia" id="txtausencia" class="form-control">

                            </select>
                        </div>
                        <div class="input-item col-xs-12">
                            <label for="lblonservacion">Escriba breve observación maximo 50 caracteres:
                                <span class="required">*</span>
                            </label>
                            <textarea style="resize: none;" rows="2" id="txtobservacion_ausencia" name="txtobservacion_ausencia" class="form-control">
                        </textarea>
                        </div>
                        </section>
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="RegistrarSeguimiento();">Aceptar</button>
            </div>
        </div>
    </div>
</div>


<script src="javascripts/gestionarbienestar.js"></script>