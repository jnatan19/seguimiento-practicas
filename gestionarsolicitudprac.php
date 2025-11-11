<?php session_start(); ?>
<div class="content-wrapper">
    <div class="col-xs-12">
        <div class="box">
            <div class="row">
                <div class="col-md-12">
                    <div class="box-header">
                        <h1 class="box-title"><B>Realizar Solicitudes de practicantes</B></h1>
                        <input type="hidden" id="codempresa" name="codempresa" value="<?php echo $_SESSION['IN_usuario'] ?>">
                    </div>
                    <!--Fin div box-header-->
                </div>
                <!--Fin div col-md-11 -->
            </div>
            <!--Fin div row-->
            <div class="box-body">

                <ul class="nav nav-tabs">
                    <li class="active"><a data-toggle="tab" href="#op1">Crear Solicitud <i class="fa fa-address-card" style="font-size:24px"></i></a></li>
                    <li><a data-toggle="tab" href="#op2"> Mis solicitudes <i class="fa fa-calendar-check-o" style="font-size:24px"></i> <span class="badge" id="Nsol"></span> </a> </li>
                </ul>

                <div class="tab-content">
                    <div id="op1" class="tab-pane fade in active">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="box-body">
                                    <form method="POST" id="formulario_solicitudp">
                                        <input type="hidden" id="nitempr" name="nitempr" value="<?php $_SESSION['IN_usuario'] ?>">
                                        <input type="hidden" id="nomempr" value="<?php echo ucwords(strtolower($_SESSION['nombres'])) ?>">
                                        <input type="hidden" id="corrempr" value="<?php echo ucwords(strtolower($_SESSION['IN_nombre'])) ?>">
                                        <input type="hidden" id="telempr" value="">
                                        <input type="hidden" id="nomcont" value="">
                                        <input type="hidden" id="telcont" value="">

                                        <div class="row">
                                            <div class="col-md-8">
                                                <label for="titulocargo">Programa</label>
                                                <select name="programa_practicante" id="programa_practicante" class="form-control"></Select>
                                            </div>
                                            <!--Fin div col-md-8 -->
                                        </div>
                                        <!--Fin div row-->
                                        <div class="row">
                                            <div class="col-md-4">
                                                <label>Vacantes disponibles</label>
                                                <input type="number" name="npracticantes" id="npracticantes" class="form-control">
                                            </div>
                                            <!--Fin div col-md-4 -->
                                            <div class="col-md-4">
                                                <label>Fecha limite</label>
                                                <input type="date" name="fechalt" id="fechalt" class="form-control">
                                            </div>
                                            <!--Fin div col-md-4 -->
                                        </div>
                                        <!--Fin div row-->
                                        <div class="row">
                                            <div class="col-md-4">
                                                <label>Departamento</label>
                                                <select name="departamento_oferta" id="departamento_oferta" class="form-control"></Select>
                                            </div>
                                            <!--Fin div col-md-4-->
                                            <div class="col-md-4">
                                                <label>Municipio</label>
                                                <select name="municipio_oferta" id="municipio_oferta" class="form-control"></Select>
                                            </div>
                                            <!--col-md-4-->
                                        </div>
                                        <!--Fin div row-->
                                        <div class="row">
                                            <div class="col-md-12">
                                                <label>La ARL sera realizado por:</label>
                                            </div>
                                            <!--Fin div col-md-12-->
                                            <div class="input-item col-md-12">
                                                <label style="cursor:pointer"><input style="cursor:pointer" type="radio" id="empresa" name="empresa_institu" value="1">
                                                    Empresa</label><br>
                                                <label style="cursor:pointer"><input style="cursor:pointer" type="radio" id="institucion" name="empresa_institu" value="2">
                                                    Institución</label>
                                            </div>
                                            <!--Fin div col-md-12-->
                                        </div>
                                        <!--Fin div row-->
                                        <div class="row">
                                            <div class="col-md-8">
                                                <label>Descripción de funciones a realizar</label>
                                                <textarea name="descripcion" id="descripcion" class="form-control" placeholder="Describa la oferta..." style="height: 100px;resize:none;"></textarea>
                                            </div>
                                            <!--Fin div col-md-8-->
                                        </div>
                                        <!--Fin div row-->
                                        <div class="row">
                                            <div class="col-md-8">
                                                <label>Requisitos</label>
                                                <textarea name="requisitos" id="requisitos" class="form-control" placeholder="Ingrese los requisitos..." style="height: 100px;resize:none;"></textarea>
                                            </div>
                                            <!--Fin div col-md-8-->
                                        </div>
                                        <!--Fin div row-->
                                        <div class="row">
                                            <div class="panel-heading">
                                                <button type="button" class="btn btn-primary" id="BotonEnviar" name="BotonEnviar" onclick="SolicitarPracticante();">Enviar Solicitud</button>
                                            </div>
                                            <!--Fin div panel-heading-->
                                        </div>
                                        <!--row-->
                                    </form>
                                </div>
                                <!--Fin div col-md-8-->
                            </div>

                        </div>
                        <!--Fin div row-->
                    </div>
                    <div id="op2" class="tab-pane fade">
                        <div class="row">
                            <div class="col-md-12">

                                <table id="tbl_solicitudes" class="table table-hover table-striped table-condesed" width="100%">
                                    <thead class="titulo">
                                        <th>No</th>
                                        <th>Fecha solicitud</th>
                                        <th>Empresa</th>
                                        <th>Programa</th>
                                        <th>Vacantes</th>
                                        <th>Fecha limite</th>
                                        <th>Estado </th>
                                        <th style="width: 10%;">Acciones </th>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>

                            </div>
                        </div>
                    </div>

                </div>


            </div>
            <!--Fin div box-body-->
        </div>
        <!--Fin div box-->
    </div>
    <!--Fin div col-xs-12-->
</div>


<div class="modal fade" id="editar-solicitud">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><B>Editar Solicitud</B></h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <form id="Editar-Solicitud" method="POST">
                        <input type="hidden" name="txtid_solicitud" id="txtid_solicitud" value="">
                        <input type="hidden" name="txtid_departamento" id="txtid_departamento" value="">
                        <input type="hidden" name="txtempresa" id="txtempresa" value="">
                        <div class="input-item col-md-12 col-xs-12">
                            <label for="txtnombrePrograma">Programa:
                                <span class="required">*</span>
                            </label>
                            <select class="form-control" id="txtprograma" name="txtprograma">
                            </select>
                        </div>

                        <div class="input-item col-md-6 col-xs-12">
                            <label for="txtcantidad">Vacantes disponibles:
                                <span class="required">*</span>
                            </label>
                            <input class="form-control" type="text" id="txtvacante" name="txtvacante" autocomplete="off">
                        </div>

                        <div class="input-item col-md-6 col-xs-12">
                            <label for="txtfecha">Fecha limite:
                                <span class="required">*</span>
                            </label>
                            <input class="form-control" type="date" id="txtfecha" name="txtfecha" autocomplete="off">
                        </div>
                        <div class="input-item col-md-6 col-xs-12">
                            <label for="txtdepartamento">Departamento:
                                <span class="required">*</span>
                            </label>
                            <select class="form-control" id="txtdepartamento" name="txtdepartamento">
                            </select>
                        </div>

                        <div class="input-item col-md-6  col-xs-12">
                            <label for="txtmunicipio">Municipio:
                                <span class="required">*</span>
                            </label>
                            <select class="form-control" id="txtmunicipio" name="txtmunicipio">
                            </select>
                        </div>
                        <div class="input-item col-md-12  col-xs-12">
                            <label>La ARL sera realizado por:</label>
                            <div class="input-item col-md-12">
                                <input type="radio" id="txtempresa" name="txtempresa_institu" value="1">
                                <label for="ente">Empresa</label><br>
                                <input type="radio" id="txtinstitucion" name="txtempresa_institu" value="2">
                                <label for="ente">Institución</label>
                            </div>
                            <!--Fin div col-md-12-->
                        </div>
                        <!--Fin div row-->


                        <div class="input-item col-md-12  col-xs-12">
                            <label>Descripción de funciones a realizar</label>
                            <textarea name="txtdescripcion" id="txtdescripcion" class="form-control" placeholder="Describa la oferta..." style="height: 100px;resize:none;"></textarea>
                        </div>
                        <!--Fin div col-md-8-->

                        <div class="col-md-12 col-xs-12">
                            <label>Requisitos</label>
                            <textarea name="txtrequisitos" id="txtrequisitos" class="form-control" placeholder="Ingrese los requisitos..." style="height: 100px;resize:none;"></textarea>
                        </div>
                        <!--Fin div row-->

                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger pull-left" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="ActualizarSolicitud();">Guardar</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

<!-- modal para ver observaciones del proceso -->
<div class="modal fade" id="observacion-solicitud">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><B>Observaciones solicitud</B></h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <form id="Cancelar-Solicitud" method="POST">
                        <input type="hidden" name="txtObsolicitud" id="txtObsolicitud" value="">
                        <div class="col-md-12">

                            <table id="tbl_observacion_solicitud" class="table table-hover table-striped table-condesed" width="100%">
                                <thead class="titulo">
                                    <th>N°</th>
                                    <th>Observaciones</th>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>




                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger pull-left" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="CancelarSolcitudes();">Guardar</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

<div class="modal fade" id="cancelar-solicitud">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><B>Cancelar Solicitud</B></h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <form id="Cancelar-Solicitud" method="POST">
                        <input type="hidden" name="txtCidsolicitud" id="txtCidsolicitud" value="">

                        <div class="input-item col-md-12 col-xs-12">
                            <label>Programa académico:</label>
                            <span class="form-control" id="Nprograma"></span>
                        </div>


                        <div class="input-item col-md-12 col-xs-12">
                            <label>Número de vacante:</label>
                            <span class="form-control" id="Npracticante"></span>
                        </div>


                        <div class="input-item col-md-12 col-xs-12">
                            <label>Explique los motivos de cancelación:</label>
                            <textarea name="txtmotivo" id="txtmotivo" class="form-control" placeholder="Ingrese los motivos..." style="height: 100px;resize:none;"></textarea>
                        </div>
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger pull-left" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="CancelarSolcitudes();">Guardar</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>



<div class="modal fade" id="observacion_cancelacion">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><B>Motivo cancelación</B></h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <form id="observacion-cancelacion" method="POST">

                        <div class="input-item col-md-12 col-xs-12">
                            <label>Programa académico:</label>
                            <span class="form-control" id="Oprograma"></span>
                        </div>


                        <div class="input-item col-md-12 col-xs-12">
                            <label>Número de vacante:</label>
                            <span class="form-control" id="Opracticante"></span>
                        </div>


                        <div class="input-item col-md-12 col-xs-12">
                            <label>Motivos de cancelación:</label>
                            <textarea disabled name="txtOmotivo" id="txtOmotivo" class="form-control" placeholder="Ingrese los motivos..." style="resize: none;">
                            </textarea>
                        </div>
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>


<div class="modal fade" id="cerrar_solicitud">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><B>Cerrar solicitud</B></h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <form id="cerrar-solicitud" method="POST">
                        <input type="hidden" id="Cid_individuo">
                        <div class="input-item col-md-12 col-xs-12">
                            <label>Programa académico:</label>
                            <span class="form-control" id="Cprograma"></span>
                        </div>


                        <div class="input-item col-md-12 col-xs-12">
                            <label>Número de vacante:</label>
                            <span class="form-control" id="Cpracticante"></span>
                        </div>


                        <div class="input-item col-md-12 col-xs-12">
                            <label>Observaciones de cierre:</label>
                            <textarea id="txtCmotivo" class="form-control" placeholder="Escriba algunas observaciones..." style="resize: none;">
                            </textarea>
                        </div>
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger pull-left" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary pull-rigth" onclick="cerrarLaSolicitud();">Guardar</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>



<div class="modal fade" id="ver_cierre">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><B>Ver cierre</B></h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <form id="ver-cierre" method="POST">

                        <div class="input-item col-md-12 col-xs-12">
                            <label>Programa académico:</label>
                            <span class="form-control" id="VCprograma"></span>
                        </div>


                        <div class="input-item col-md-12 col-xs-12">
                            <label>Número de vacante:</label>
                            <span class="form-control" id="VCpracticante"></span>
                        </div>


                        <div class="input-item col-md-12 col-xs-12">
                            <label>Observaciones de cierre:</label>
                            <textarea disabled name="txtVCmotivo" id="txtVCmotivo" class="form-control" style="resize: none;">
                            </textarea>
                        </div>
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>



<script src="javascripts/gestionarsolicitudprac.js"></script>