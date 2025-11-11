<div class="content-wrapper">
    <div class="col-xs-12">
        <div class="box">
            <div class="row">
                <div class="col-md-11">
                    <div class="box-header">
                        <h3 class="box-title"><B>Gestionar Périodos:</B></h3>
                    </div>
                </div>
    
            </div>
            <div class="box-body">
                <div style="display: flex; justify-content: space-between; margin-bottom: 18px; padding: 12px 24px;">
                    <div class="input-group input-group-sm hidden-xs" style="width: 250px;">
                    </div>
                    <button type="button" class="btn btn-primary" data-toggle="modal"
                        onclick="ModalRegistrarPeriodos();">
                        Nuevo Periodo
                    </button>
                </div>
            </div>
            <!-- /.box-header -->
            <div class="box-body table-responsive">
                <table class="table table-hover table-striped table-condesed" id="tbl_periodos" width="100%">
                    <!--fin modal para editar el estado de los periodos -->
                    <thead class="titulo">
                        <tr>
                            <th>No.</th>
                            <th>Periodo</th>
                            <th>Fecha de Inicio</th>
                            <th>Fecha Final</th>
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
<div class="modal fade" id="registrar-periodos">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><B>Nuevo Periodo</B></h4>
            </div>
            <!-- modal registrar periodos-->
            <div class="modal-body">
                <div class="row">
                    <form id="Registrar-Periodos" method="POST">
                        <div class="input-item col-xs-12">
                            <label for="RnombrePeriodos">Periodo <span class="required">*</span></label>
                            <input class="form-control" placeholder="Ingrese periodo ejemplo 20-01" type="text" id="RnombrePeriodos" name="RnombrePeriodos" maxlength="6" autocomplete="off">
                            <!-- <input class="form-control" placeholder="Ingrese periodo ejemplo 20-01, " type="text" id="RnombrePeriodos" name="RnombrePeriodos" maxlength="5" autocomplete="off" data-inputmask="'mask': ['99-99']" data-mask> -->
                        </div>
                        <div class="input-item col-xs-12">
                            <label for="RFechaInicio">Fecha de Inicio <span class="required">*</span></label>
                            <input class="form-control" type="date" id="RFechaInicio" name="RFechaInicio">
                        </div>
                        <div class="input-item col-xs-12">
                            <label for="RFechaFin">Fecha fin <span class="required">*</span></label>
                            <input class="form-control" type="date" id="RFechaFin" name="RFechaFin">
                        </div>
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger pull-left" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="RegistrarPeriodos();">Guardar</button>
            </div>
        </div>
        <!--fin modal registrar periodos-->
    </div>
    <!-- /.modal-dialog -->
</div>
<!--modal editar periodos-->
<div class="modal fade" id="editar-periodos">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><B>Editar Periodos</B></h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <form id="Editar-Periodos" method="POST">
                        <input class="form-control" type="hidden" id="EIdPeriodo">
                        <div class="input-item col-xs-12">
                            <label for="EnombrePeriodos">Periodo <span class="required">*</span></label>
                            <input class="form-control" type="text" id="EnombrePeriodos" name="EnombrePeriodos" maxlength="5" readonly="">
                        </div>
                        <div class="input-item col-xs-12">
                            <label for="EFechaInicio">Fecha de Inicio <span class="required">*</span></label>
                            <input class="form-control" type="date" id="EFechaInicio" name="EFechaInicio">
                        </div>
                        <div class="input-item col-xs-12">
                            <label for="EFechaFin">Fecha Final <span class="required">*</span></label>
                            <input class="form-control" type="date" id="EFechaFin" name="EFechaFin">
                        </div>
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger pull-left" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="ActualizarInfoPeriodos();">Guardar</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
</div>
<!--fin modal editar periodos -->

<script src="javascripts/gestionarperiodos.js?v=jabfkjahbkfa"></script>