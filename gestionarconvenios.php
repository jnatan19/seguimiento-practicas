<div class="content-wrapper">
    <div class="col-xs-12">
        <div class="box">
            <div class="row">
                <div class="col-md-11">
                    <div class="box-header">
                        <h1 class="box-title"><B>Gestionar Covenios:</B></h1>
                    </div>
                </div>
            </div>
            <div class="box-body">
                <div style="display: flex; justify-content: space-between; margin-bottom: 18px; padding: 12px 24px;">
                    <div class="input-group input-group-sm hidden-xs" style="width: 250px;">
                    </div>
                    <button type="button" class="btn btn-primary" data-toggle="modal" onclick="ModalRegistrarConvenios();">
                        Nuevo Registro
                    </button>
                </div>
            </div>

            <div class="box-body table-responsive">
                <table class="table table-hover table-striped table-condesed" id="tbl_convenio" width="100%">
                    <thead class="titulo">
                        <tr>
                            <th>No.</th>
                            <th>Código</th>
                            <th>Descripción</th>
                            <th>Descuento %</th>
                            <th>Fecha Creación</th>
                            <th>Estado</th>
                            <th style="width: 8%">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
            <!-- /.box-body -->
        </div>
        <!-- /.box -->
    </div>
    <!-- /.content -->
</div>

<div class="modal fade" id="editar-convenios">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><B>Editar Convenios</B></h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <form id="Editar-Convenios" method="POST">
                        <input class="form-control" type="hidden" id="id_convenio" name="id_convenio">
                        <div class="input-item col-xs-4">
                            <label>Código: <span class="required">*</span></label>
                            <input class="form-control text-uppercase" type="text" id="Ecodigo" name="Ecodigo" disabled="" data-toggle="tooltip" title="Código del convenio" />
                        </div>
                        
                        <div class="input-item col-xs-8">
                            <label>Valor % Descuento: <span class="required">*</span></label>
                            <input class="form-control" placeholder="No uses coma, usa punto si no es entero" type="text" maxlength="4" id="Eporcentajedescuento" name="Eporcentajedescuento" autocomplete="off" oninput="if(this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" />
                        </div>
                        
                        <div class="input-item col-xs-12">
                            <label>Descripción: <span class="required">*</span></label>
                            <input class="form-control text-uppercase" type="text" id="Edescripcion" name="Edescripcion" autocomplete="off" data-toggle="tooltip" title="Ingrese descripción" />
                        </div>
                        
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger pull-left" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="ActualizarConvenios();">Actualizar Información</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="registrar-convenios">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><B>Nuevo Convenio</B></h4>
            </div>

            <div class="modal-body">
                <div class="row">
                    <form id="Registrar-Convenios" method="POST">

                        <div class="input-item col-xs-4">
                            <label>Código:<span class="required">*</span></label>
                            <input class="form-control text-uppercase" type="text" id="Rcodigo" name="Rcodigo" autocomplete="off" data-toggle="tooltip" title="Ingrese Código" />
                        </div>
                        <div class="input-item col-xs-8">
                            <label>Valor % Descuento: <span class="required">*</span></label>
                            <input class="form-control" placeholder="No uses coma, usa punto si no es entero" type="text" maxlength="4" id="Rvalordescuento" name="Rvalordescuento" autocomplete="off" oninput="if(this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" />
                        </div>

                        <div class="input-item col-xs-12">
                            <label>Descripción:<span class="required">*</span></label>
                            <input class="form-control" type="text" id="Rdescripcion" name="Rdescripcion" maxlength="100" autocomplete="off" data-toggle="tooltip" title="Ingrese descripción" />
                        </div>
                    </form>
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger pull-left" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="RegistrarConvenios();">Guardar</button>
            </div>
        </div>
    </div>
</div>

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
                        <p class="mensajeconfirm" style="text-align:center"><B>¿Está seguro de deshabilitar este convenio?</B></p>
                    </section>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger pull-left" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="confirmar-ok" onclick="acceptConfirm()">OK</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
</div>
<!--fin modal para editar el estado de la inscripción del estudiante -->
<script src="javascripts/gestionarconvenios.js"></script>