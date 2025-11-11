<div class="content-wrapper">
    <div class="col-xs-12">
        <div class="box">
            <div class="row">
                <div class="col-md-11">
                    <div class="box-header">
                        <h3 class="box-title"><B>Gestionar Colegios:</B></h3>
                    </div>
                </div>

            </div>
            <div class="box-body">
                <div style="display: flex; justify-content: space-between; margin-bottom: 18px; padding: 12px 24px;">
                    <div class="input-group input-group-sm hidden-xs" style="width: 250px;">
                    </div>
                    <button type="button" class="btn btn-primary" data-toggle="modal" onclick="ModalRegistrarColegio();">Nuevo Colegio</button>
                </div>
            </div>
            <!-- /.box-header -->
            <div class="box-body table-responsive">
                <table class="table table-hover table-striped table-condesed" id="tbl_colegios" width="100%">
                    <!--fin modal para editar el estado de los periodos -->
                    <thead class="titulo">
                        <tr>
                            <th>No.</th>
                            <th>Nombre Colegio</th>
                            <th>Abreviatura</th>
                            <th>Estado</th>
                            <th style="width: 10%">Acciones</th>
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
<div class="modal fade" id="registrar-colegios">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><B>Nuevo Colegio</B></h4>
            </div>
            <!-- modal registrar periodos-->
            <div class="modal-body">
                <div class="row">
                    <form id="Registrar-Colegio" method="POST">
                        <div class="input-item col-xs-12">
                            <label for="RnombreColegio">Colegio <span class="required">*</span></label>
                            <input class="form-control" placeholder="Ingrese nombre del colegio" type="text" id="RnombreColegio" name="RnombreColegio" autocomplete="off">
                        </div>
                        <div class="input-item col-xs-12">
                            <label for="Rabreviatura_colegio">Abreviatura <span class="required">*</span></label>
                            <input type="text" id="Rabreviatura_colegio" class="form-control">
                        </div>
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="RegistrarColegio();">Guardar</button>
            </div>
        </div>
        <!--fin modal registrar periodos-->
    </div>
    <!-- /.modal-dialog -->
</div>
<!--modal editar periodos-->
<div class="modal fade" id="editar-colegios">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><B>Editar Colegios</B></h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <form id="Editar-Periodos" method="POST">
                        <input class="form-control" type="hidden" id="idcolegio" autocomplete="OFF">
                        <div class="input-item col-xs-12">
                            <label for="EnombreColegio">Colegio
                                <span class="required">*</span>
                            </label>
                            <input class="form-control" type="text" id="Enombrecolegio" name="Enombrecolegio">
                        </div>
                        <div class="input-item col-xs-12">
                            <label for="Eabreviatura_colegio">Abreviatura
                                <span class="required">*</span>
                            </label>
                            <input type="text" id="Eabreviatura_colegio" class="form-control">
                        </div>
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="ActualizarColegio();">Guardar</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
</div>
<!--fin modal editar periodos -->
<!--modal para editar el estado de los periodos -->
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
                        <p class="mensajeconfirm" style="text-align:center"><B>¿Está seguro de Deshabilitar
                                este registro?</B></p>
                    </section>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="confirmar-ok" onclick="acceptConfirm()">OK</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
</div>
<!-- Modal para el manual de gestion de periodos-->

<script src="javascripts/gestionarcolegios.js"></script>