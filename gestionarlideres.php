<div class="content-wrapper">
    <div class="col-xs-12">
        <div class="box">
            <div class="row">
                <div class="col-md-11">
                    <div class="box-header">
                        <h1 class="box-title"><B>Gestionar Líder Proceso:</B></h1>
                    </div>
                </div>

               </div>
            <div class="box-body">

                <div style="display: flex; justify-content: space-between; margin-bottom: 18px; padding: 12px 24px;">
                    <div class="input-group input-group-sm hidden-xs" style="width: 250px;">
                    </div>
                    <button type="button" class="btn btn-primary" data-toggle="modal" onclick="ModalRegistrarLider();">
                     Nuevo Líder
                    </button>
                </div>
            </div>
            <!-- /.box-header -->
            <div class="box-body table-responsive ">

                <table class="table table-hover table-striped table-condesed" width="100%" id="tbl_lider">

                    <thead class="titulo">
                        <tr>
                            <th>No.</th>
                            <th>Líder</th>
                            <th>Proceso</th>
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
<!-- /.control-sidebar -->
<!-- Add the sidebar's background. This div must be placed
        immediately after the control sidebar -->
<!-- ./wrapper -->
<!--modal editar perfil-->
<div class="modal fade" id="editar-lider">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><B>Editar Líder</B></h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <form id="Editar-Lider" method="POST">
                        <input class="form-control" type="hidden" id="Eidlider" name="Eidlider">
                                           
                        <div class="input-item col-xs-12">
                            <label for="proceso">Pertenece al proceso:
                                <span class="required">*</span>
                            </label>
                        </div>
                        <div class="input-item col-xs-12">
                            <select class="form-control" id="Eproceso" name="Eproceso">
                             </select>
                        </div>
                                          
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger pull-left" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="EditarLider();">Guardar</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
</div>
<!--fin modal editar perfil -->
<div class="modal fade" id="registrar-lider">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><B>Nuevo Líder</B></h4>
            </div>
            <!-- modal registrar perfil-->
            <div class="modal-body">
                <div class="row">
                    <form id="Registrar-Lider" method="POST">                  
                        <div class="input-item col-xs-12">
                            <label for="txtRegistraProceso">Seleccione usuario:
                                <span class="required">*</span>
                            </label>
                        </div>
                         <div class="input-item col-xs-12">
                            <select class="form-control" id="Rusuario" name="Rusuario">
                            <option value="">Seleccione...</option>
                            </select>
                        </div>
                        <div class="input-item col-xs-12">
                            <label for="Rproceso">Pertenece al proceso:
                                <span class="required">*</span>
                            </label>
                        </div>
                        <div class="input-item col-xs-12">
                            <select class="form-control" id="Rproceso" name="Rproceso">
                            <option value="">Seleccione...</option>
                            </select>
                        </div>

                        <div class="input-item col-xs-12">
                            <label for="RestadoProceso">Estado:
                                <span class="required">*</span>
                            </label>
                        </div>
                        <div class="input-item col-xs-12">
                            <select class="form-control" id="Restado" name="Restado">
                                <option value="" disabled selected>Seleccione  </option>
                                <option value="on">Habilitado</option>
                                <option value="off">Deshabilitado</option>
                            </select>
                        </div>
                  </form>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger pull-left" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="RegistrarLider();">Guardar</button>
            </div>
        </div>
        <!--fin modal registrar perfil-->
    </div>
    <!-- /.modal-dialog -->
</div>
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
                                el registro?</B></p>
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

<script src="javascripts/gestionarlider.js"></script>