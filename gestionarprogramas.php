<div class="content-wrapper">
    <section class="content">
        <div class="row">
            <div class="col-xs-12">
                <div class="box">
                    <div class="row">
                        <div class="col-md-11">
                            <div class="box-header">
                                <h1 class="box-title"><B>Gestionar Programas</B></h1>
                            </div>
                        </div>
                    </div>
                    <!-- /.box-header -->
                    <div id="regisprog" class="tab-pane fade in active">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 18px; padding: 12px 24px;">
                            <div class="input-group input-group-sm hidden-xs" style="width: 250px;">
                            </div>
                            <button type="button" class="btn btn-primary" data-toggle="modal" onclick="ModalRegistroProgramas();">Nuevo Programa</button>
                        </div>
                        <div class="box-body">
                            <table class="table table-hover table-striped table-condesed table-sm" id="tbl_programas" width="100%">
                                <thead class="titulo">
                                    <tr>
                                        <th>No.</th>
                                        <th>Programa</th>
                                        <th>Valor</th>
                                        <th>Pensión</th>
                                        <th>Seguro</th>
                                        <th>¿Prácticas?</th>
                                        <th>¿Diplomado?</th>
                                        <th>Estado</th>
                                        <th style="width: 8%">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!-- /.box-body -->
                    <!-- /.box -->
                    <!-- /.box -->
                </div>
                <!-- /.col -->
            </div>
            <!-- /.row -->
    </section>
    <!-- /.content -->
</div>





<div class="modal fade" id="modal-programas">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><B>Editar Programa</B></h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <form id="Modal-Programas" method="POST">
                        <input type="hidden" name="txtIdPrograma" id="txtIdPrograma" value="">
                        <div class="input-item col-xs-12">
                            <label for="txtnombrePrograma">Nombre Programa <span class="required">*</span></label>
                            <input class="form-control" type="text" id="txtnombrePrograma" placeholder="Nombre programa" name="txtnombrePrograma">
                        </div>

                        <div class="input-item col-xs-4">
                            <label for="txtcodigoPrograma">Código Programa <span class="required">*</span></label>
                            <input class="form-control" type="text" id="txtcodigoPrograma" placeholder="Código programa" name="RcodigoPrograma" autocomplete="off">
                        </div>


                        <div class="input-item col-xs-4">
                            <label for="RresolucionPrograma">Resolución Programa <span class="required">*</span></label>
                            <input class="form-control" type="text" id="txtresolucionPrograma" placeholder="Resolución programa" name="txtresolucionPrograma" autocomplete="off">
                        </div>


                        <div class="input-item col-xs-4">
                            <label for="txtSelectAreaPrograma">Area académica <span class="required">*</span></label>
                            <select class="form-control" id="txtSelectAreaPrograma" name="txtSelectAreaPrograma"></select>
                        </div>

                        <div class="input-item col-xs-3">
                            <label for="txtValorPrograma">Valor de Programa <span class="required">*</span></label>
                            <input class="form-control" type="number" maxlength="10" id="txtValorPrograma" placeholder="Valor programa" name="txtValorPrograma" autocomplete="off" oninput="if(this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" />
                        </div>

                        <div class="input-item col-xs-3">
                            <label for="RValorPension">Valor Pensión <span class="required">*</span></label>
                            <input class="form-control" type="number" maxlength="10" id="txtValorPension" placeholder="Valor pensión" name="txtValorPension" autocomplete="off" oninput="if(this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" />
                        </div>

                        <div class="input-item col-xs-3">
                            <label for="RValorSeguro">Valor Seguro <span class="required">*</span></label>
                            <input class="form-control" type="number" maxlength="10" id="txtValorSeguro" placeholder="Valor seguro" name="txtValorSeguro" autocomplete="off" oninput="if(this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" />
                        </div>


                        <div class="input-item col-xs-3">
                            <label for="txtRealizapractica">¿Realiza práctica <span class="required">*</span></label>
                            <select class="form-control" id="txtRealizapractica" name="txtRealizapractica">
                                <option value="" disabled selected>Seleccione</option>
                                <option value="si">Si</option>
                                <option value="no">No</option>
                            </select>
                        </div>

                        <div class="input-item col-xs-3">
                            <label for="txtpractica">Módulos para práctica <span class="required">*</span></label>
                            <input class="form-control" type="number" maxlength="2" id="txtPractica" placeholder="Modulos para práctica" name="txtPractica" autocomplete="off" oninput="if(this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" data-toggle="tooltip" title="No módulos aprobados para prática" />
                        </div>


                        <div class="input-item col-xs-3">
                            <label for="txtseminarios">Número seminarios <span class="required">*</span></label>
                            <input class="form-control" type="number" maxlength="2" id="txtSeminario" placeholder="Número seminarios" name="txtSeminario" autocomplete="off" oninput="if(this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" data-toggle="tooltip" title="No seminarios para prática" />
                        </div>

                        <div class="input-item col-xs-3">
                            <label for="RestadoPractica">¿Realiza Diplomado? <span class="required">*</span></label>
                            <select class="form-control" id="txtdiplomado" name="txtdiplomado">
                                <option value="">Seleccione </option>
                                <option value="si">Si</option>
                                <option value="no">No</option>
                            </select>
                        </div>

                        <div class="input-item col-xs-3">
                            <label for="txtRNmodulos">Módulos para diplomado <span class="required">*</span></label>
                            <input class="form-control" type="number" maxlength="2" id="txtmodulodiplomado" placeholder="Modulos para diplomado" name="txtmodulodiplomado" autocomplete="off" oninput="if(this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" data-toggle="tooltip" title="No módulos para diplomado" />
                        </div>

                        <div class="input-item col-xs-12">
                            <label for="txtRNperfil">Pérfil ocupacional <span class="required">*</span></label>
                            <textarea rows="5" name="txtperfil" id="txtperfil" style="resize: vertical;" class="form-control"></textarea>
                        </div>
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger pull-left" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="btn-modal" onclick="ActualizarInfoProgramas();">Guardar</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>



<!-- fin  Modal crear pensum o planes de estudios por programas academicos en sedes -->
<script src="javascripts/gestionarprogramas.js"></script>