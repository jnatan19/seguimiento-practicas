<div class="content-wrapper">
    <div class="col-xs-12">
        <div class="box">
            <div class="row">
                <div class="col-md-11">
                    <div class="box-header">
                        <h1 class="box-title"><B>Gestionar Financiacion:</B></h1>
                    </div>
                </div>

                <div class="col-md-1">
                    <h1 style="margin-bottom: 0;"><a onclick="infoGrupos();" style="cursor: pointer;"
                            data-toggle="tooltip" title="Información.Guia del usuario"><i style="cursor: pointer;" class="fa fa-info-circle"></i></a></h1>
                </div>
            </div>
            <div class="box-body">

                <div style="display: flex; justify-content: space-between; margin-bottom: 18px; padding: 12px 24px;">
                    <div class="input-group input-group-sm hidden-xs" style="width: 250px;">
                    </div>
                    <button type="button" class="btn btn-primary" data-toggle="modal" onclick="ModalRegistrarEntidad();">
                        Nuevo Registro
                    </button>
                </div>
            </div>
            <!-- /.box-header -->
            <div class="box-body table-responsive">

                <table class="table table-hover table-striped table-condesed" id="tbl_entidad" width="100%">

                    <thead class="titulo">
                        <tr>
                            <th>No.</th>
                            <th>Nombre Entidad</th>
                            <th>Modo Pago</th> 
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
<!-- /.control-sidebar -->
<!-- Add the sidebar's background. This div must be placed
        immediately after the control sidebar -->
<!-- ./wrapper -->

<!--modal editar perfil-->
<div class="modal fade" id="editar-entidad">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><B>Editar Entidad Financiación</B></h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <form id="Editar-Entidad" method="POST">
                        <input class="form-control" type="hidden" id="id_financia"  name="id_financia">
                  
                        <div class="input-item col-xs-12">
                            <label for="txtnombreeEntidad">Nombre Entidad
                                <span class="required">*</span>
                            </label>
                        </div>

                   

                        <div class="input-item col-xs-12">
                            <input class="form-control" type="text" id="enombre_financia" name="enombre_financia">
                        </div>

                              <div class="input-item col-xs-12">
                          <label for="txtregistrarEstado">Modo Pago
                                <span class="required">*</span>
                          </label>
                        </div>
                        
                        <div class="input-item col-xs-12">
                            <select class="form-control" id="emodo_pago" name="emodo_pago">
                                <option value="" >Seleccione</option>
                                <option value="DIRECTO">DIRECTO</option>
                                <option value="FINANCIADO">FINANCIADO</option>
                            </select>
                        </div>
              
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger pull-left" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="EditarEntidad();">Actualizar Información</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
</div>
<!--fin modal editar perfil -->
<div class="modal fade" id="registrar-entidad">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><B>Nueva Entidad Financiación</B></h4>
            </div>
            <!-- modal registrar perfil-->
            <div class="modal-body">
                <div class="row">
                    <form id="Registrar-Entidad" method="POST">                
                        <div class="input-item col-xs-12">
                            <label for="txtregistrarentidad">Nombre Entidad
                                <span class="required">*</span>
                            </label>
                        </div>
                        <div class="input-item col-xs-12">
                            <input class="form-control" type="text" id="nombre_financia" name="nombre_finanica">
                        </div>

                         <div class="input-item col-xs-12">
                            <label for="txtregistrarEstado">Modo Pago
                                <span class="required">*</span>
                           </label>
                        </div>
                        
                        <div class="input-item col-xs-12">
                            <select class="form-control" id="modo_pago" name="modo_pago">
                                <option value="" >Seleccione</option>
                                <option value="DIRECTO">DIRECTO</option>
                                <option value="FINANCIADO">FINANCIADO</option>
                            </select>
                            </select>
                        </div>

                        <div class="input-item col-xs-12">
                            <label for="txtregistrarEstado">Estado
                                <span class="required">*</span>
                            </label>
                        </div>
                        <div class="input-item col-xs-12">
                            <select class="form-control" id="estado_financia" name="estado_financia">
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
                <button type="button" class="btn btn-primary" onclick="RegistrarEntidad();">Registrar Información</button>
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
                                esta
                                entidad de finnanciació?</B></p>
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

<script src="javascripts/gestionarentidad.js"></script>