<div class="content-wrapper">
    <section class="content">
        <div class="row">
        </div>
        <div class="row">
            <div class="col-xs-12">
                <div class="box">
                    <div class="row">
                        <div class="col-md-11">
                            <div class="box-header">
                                <h1 class="box-title"><B>Gestionar Ambientes</B></h1>
                            </div>
                        </div>

                    </div>
                    <!-- /.box-header -->
                    <div class="box-body">
                        <table id="tbl_salones" class="table table-hover table-striped table-condesed">
                            <div
                                style="display: flex; justify-content: space-between; margin-bottom: 18px; padding: 12px 24px;">
                                <div class="input-group input-group-sm hidden-xs" style="width: 250px;">

                                </div>
                                <button type="button" class="btn btn-primary" data-toggle="modal"
                                    onclick="ModalRegistrarSalones();">
                                    <B>Nuevo Ambiente</B>
                                </button>
                            </div>
                            <!--modal registrar salones-->
                            <div class="modal fade" id="resistrar-salones">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header bg-primary">
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                            <h4 class="modal-title"><B>Registrar Ambientes</B></h4>
                                        </div>
                                        <div class="modal-body">
                                            <div class="row">
                                                <form id="Registrar-Salon">

                                                    <div class="input-item col-xs-12" style="text-align: left;">
                                                        <label for="Rsede">Sedes
                                                            <span class="required">*</span>
                                                        </label>
                                                    </div>
                                                    <div class="input-item col-xs-12">
                                                        <select class="form-control" id="Rsede" name="Rsede">
                                                        </select>
                                                    </div>
                                                    <div class="input-item col-xs-12" style="text-align: left;">
                                                        <label for="TipoArea">Ambiente
                                                            <span class="required">*</span>
                                                        </label>
                                                    </div>
                                                    <div class="input-item col-xs-12">
                                                        <select class="form-control" id="TipoArea" name="TipoArea">
                                                        </select>
                                                    </div>

                                                    <div class="input-item col-xs-12" style="text-align: left;">
                                                        <label for="RcodigoSalon">Código del ambiente
                                                            <span class="required">*</span>
                                                        </label>
                                                    </div>
                                                    <div class="input-item col-xs-12">
                                                        <input class="form-control" type="text" id="RcodigoSalon"
                                                            name="RcodigoSalon" autocomplete="off">
                                                    </div>

                                                    <div class="input-item col-xs-12" style="text-align: left;">
                                                        <label for="RnombreSalon">Nombre del ambiente
                                                            <span class="required">*</span>
                                                        </label>
                                                    </div>
                                                    <div class="input-item col-xs-12">
                                                        <input class="form-control" type="text" id="RnombreSalon"
                                                            name="RnombreSalon" autocomplete="off">
                                                    </div>


                                                    <div class="input-item col-xs-12" style="text-align: left;">
                                                        <label for="RCapacidadSalon">Capacidad
                                                            <span class="required">*</span>
                                                        </label>
                                                    </div>
                                                    <div class="input-item col-xs-12">
                                                        <input class="form-control" type="text" id="RCapacidadSalon"
                                                            name="RCapacidadSalon" autocomplete="off">
                                                    </div>
                                                    <div class="input-item col-xs-12" style="text-align: left;">
                                                        <label for="REstadoSalon">Estado:
                                                            <span class="required">*</span>
                                                        </label>
                                                    </div>
                                                    <div class="input-item col-xs-12">
                                                        <select class="form-control" id="REstadoSalon"
                                                            name="REstadoSalon">
                                                            <option value="" disabled selected>Seleccione</option>
                                                            <option value="on">Habilitado</option>
                                                            <option value="off">Deshabilitado</option>
                                                        </select>
                                                    </div>
                                                </form>
                                            </div>

                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-danger pull-left"
                                                data-dismiss="modal">Cancelar</button>
                                            <button type="button" class="btn btn-primary"
                                                onclick="RegistrarSalones();">Registrar
                                                Información</button>
                                        </div>
                                    </div>
                                    <!-- /.modal-content -->
                                </div>
                                <!-- /.modal-dialog -->
                            </div>
                            <!--fin modal registar salones-->
                            <thead class="titulo">
                                <tr>
                                    <th>No.</th>
                                    <th>Sede</th>
                                    <th>Código Ambiente</th>
                                    <th>Nombre Ambiente</th>
                                    <th>Capacidad</th>
                                    <th>Estado</th>
                                    <th style="width:8%">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
             
                        </table>
                    </div>
                    <!-- /.box-body -->
                </div>
                <!-- /.box -->
                <!-- /.box -->
            </div>
            <!-- /.col -->
        </div>
        <!-- /.row -->
    </section>

    <!--modal para editar el estado de la inscripción del estudiante -->
    <div class="modal fade" id="modalconfirmar">
        <div class="modal-dialog" style="width:38vw">
            <div class="modal-content">
                <div class="modal-header bg-primary">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title"><B>Confirmar</B></h4>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <section>
                            <p class="mensajeconfirm" style="text-align:center"><B>¿Está seguro de deshabilitar
                                    este
                                    Salon?</B></p>
                        </section>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger pull-left" data-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-primary" id="confirmar-ok"
                        onclick="acceptConfirm()">OK</button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!--fin modal para editar el estado de la inscripción del estudiante -->
    </div>
    <!--modal editar salones-->
    <div class="modal fade" id="editar-salones">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <h4 class="modal-title"><B>Editar Salon</B></h4>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <form id="Editar-Salon">

                            <input class="form-control" type="hidden" id="txtIdSalon">

                            <div class="input-item col-xs-12" style="text-align: left;">
                                <label for="txtEsede">Sedes
                                    <span class="required">*</span>
                                </label>
                            </div>
                            <div class="input-item col-xs-12">
                                <select class="form-control" id="txtEsede" name="txtEsede">
                                </select>
                            </div>
                            <div class="input-item col-xs-12" style="text-align: left;">
                                     <label for="TipoAreaEdit">Ambiente
                                        <span class="required">*</span>
                                     </label>
                            </div>
                            <div class="input-item col-xs-12">
                                    <select class="form-control" id="TipoAreaEdit" name="TipoAreaEdit">
                                    </select>
                            </div>
                            <div class="input-item col-xs-12" style="text-align: left;">
                                <label for="txtEcodigoSalon">Código del salon
                                    <span class="required">*</span>
                                </label>
                            </div>
                            <div class="input-item col-xs-12">
                                <input class="form-control" type="text" id="txtEcodigoSalon" name="txtEcodigoSalon" autocomplete="off">
                            </div>

                            <div class="input-item col-xs-12" style="text-align: left;">
                                <label for="txtnombreSalon">Nombre salon
                                    <span class="required">*</span>
                                </label>
                            </div>
                            <div class="input-item col-xs-12">
                                <input class="form-control" type="text" id="txtnombreSalon" name="txtnombreSalon" autocomplete="off">
                            </div>


                            <div class="input-item col-xs-12" style="text-align: left;">
                                <label for="txtCapacidadSalon">Capacidad
                                    <span class="required">*</span>
                                </label>
                            </div>
                            <div class="input-item col-xs-12">
                                <input class="form-control" type="text" id="txtCapacidadSalon" name="txtCapacidadSalon" autocomplete="off">
                            </div>
                            <div class="input-item col-xs-12" style="text-align: left;">
                                <label for="txtEstadoSalon">Estado:
                                    <span class="required">*</span>
                                </label>
                            </div>
                            <div class="input-item col-xs-12">
                                <select class="form-control" id="txtEstadoSalon" name="txtEstadoSalon">
                                    <option value="" disabled selected>Seleccione</option>
                                    <option value="on">Habilitado</option>
                                    <option value="off">Deshabilitado</option>
                                </select>
                            </div>
                        </form>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger pull-left" data-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" onclick="ActualizarInfoSalones();">Actualizar
                        Información</button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    <!--fin modal editar salones-->

  

    <script src="javascripts/gestionarsalones.js"></script>