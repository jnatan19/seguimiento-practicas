<div class="content-wrapper">
    <div class="col-md-12 col-xs-12">
        <div class="box">
            <div class="row">
                <div class="col-md-11">
                    <div class="box-header">
                        <h3 class="box-title"><B>Gestionar Inducción:</B></h3>
                    </div>
                </div>
    
            </div>
            <div class="box-body">
                <div style="display: flex; justify-content: space-between; margin-bottom: 18px; padding: 12px 24px;">
                    <div class="input-group input-group-sm hidden-xs" style="width: 250px;">
                    </div>
                    <button type="button" class="btn btn-primary" data-toggle="modal"
                        onclick="ModalRegistrarInduccion();">
                        Nueva Inducción
                    </button>
                </div>
            </div>
            <!-- /.box-header -->
            <div class="box-body table-responsive">
                <table class="table table-hover table-striped table-condesed" id="tbl_induccion" width="100%">
                    <!--fin modal para editar el estado de los periodos -->
                    <thead class="titulo">
                        <tr>
                            <th>No.</th>
                            <th>Código</th>
                            <th>Périodo</th>
                            <th>Fecha inducción</th>
                            <th>Hora</th>
                            <th>Cupo</th>
                            <th>Matriculado</th>
                            <th>Link</th>
                            <th>Estado</th>
                            <th colspan="2" style="width: 10%">Acciones</th>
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
<div class="modal fade" id="registrar-induccion">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><B>Nueva inducción</B></h4>
            </div>
            <!-- modal registrar periodos-->
            <div class="modal-body">
                <div class="row">
                    <form id="Registrar-Induccion" method="POST">
                        <div class="input-item col-xs-12">
                            <label for="RnombrePeriodos">Código
                                <span class="required">*</span>
                            </label>
                        </div>
                      
                        <div class="input-item col-xs-12">
                            <input class="form-control" placeholder="Ingrese código, " type="text"
                                id="Rcodigo" name="Rcodigo" maxlength="10" autocomplete="off"  >
                        </div>
                        <div class="input-item col-xs-12">
                            <label for="RFecha">Fecha inducción
                                <span class="required">*</span>
                            </label>
                        </div>
                     
                        <div class="input-item col-xs-12">
                            <input class="form-control" type="date" id="Rfecha" name="Rfecha">
                        </div>

                          <div class="input-item col-xs-12">
                            <label for="Rperiodo">Périodo
                                <span class="required">*</span>
                            </label>
                        </div>
                        <div class="input-item col-xs-12">
                             <select class="form-control" id="Rperiodo" name="Rperiodo">
                                <option value="">Seleccione</option>
                            </select>
                        </div>

                        <div class="input-item col-xs-12">
                            <label for="Rhora">Hora
                                <span class="required">*</span>
                            </label>
                        </div>
                         <div class="input-item col-xs-12">
                            <input class="form-control" type="time" id="Rhora" name="Rhora">
                        </div>
                      
                
                        <div class="input-item col-xs-12">
                             <input class="form-control" type="hidden" id="Rcupo" name="Rcupo" max="100" min="1" maxlength="3"readonly>
                             <input class="form-control" type="hidden" id="RMatricula" name="Rmatricula" max="100" min="1" maxlength="3" value="0" readonly>
                        
                        </div>
                        <div class="input-item col-xs-12">
                            <label for="Rlink">Link video conferencia
                                <span class="required">*</span>
                            </label>
                        </div>
                        <div class="input-item col-xs-12">
                             <input class="form-control" type="text" id="Rlink" name="Rlink">
                        </div>

                        <div class="input-item col-xs-12">
                            <label for="Restado">Estado
                                <span class="required">*</span>
                            </label>
                        </div>
                        <div class="input-item col-xs-12">
                            <select class="form-control" id="Restado" name="Restado">
                                <option value="" disabled selected>Seleccione</option>
                                <option value="on">Habilitado</option>
                                <option value="off">Deshabilitado</option>
                            </select>
                        </div>
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="RegistrarInduccion();">Guardar</button>
            </div>
        </div>
        <!--fin modal registrar periodos-->
    </div>
    <!-- /.modal-dialog -->
</div>
<!--modal editar periodos-->
<div class="modal fade" id="editar-induccion">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><B>Editar inducción</B></h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <form id="Editar-Induccion" method="POST">
                        <input class="form-control" type="hidden" id="EidInduccion" name="EidInduccion">
                        <div class="input-item col-xs-12">
                            <label for="Ecodigo">Código
                                <span class="required">*</span>
                            </label>
                        </div>
                         <div class="input-item col-xs-12">
                            <input class="form-control" placeholder="Ingrese código, " type="text"
                                id="Ecodigo" name="Ecodigo" maxlength="10" autocomplete="off" disabled=""  >
                        </div>

                           <div class="input-item col-xs-12">
                            <label for="RFecha">Fecha inducción
                                <span class="required">*</span>
                            </label>
                        </div>
                     
                        <div class="input-item col-xs-12">
                            <input class="form-control" type="date" id="Efecha" name="Efecha">
                        </div>

                          <div class="input-item col-xs-12">
                            <label for="Rperiodo">Périodo
                                <span class="required">*</span>
                            </label>
                        </div>
                        <div class="input-item col-xs-12">
                             <select class="form-control" id="Eperiodo" name="Eperiodo">
                                <option value="">Seleccione</option>
                            </select>
                        </div>

                        <div class="input-item col-xs-12">
                            <label for="Rhora">Hora
                                <span class="required">*</span>
                            </label>
                        </div>
                         <div class="input-item col-xs-12">
                            <input class="form-control" type="time" id="Ehora" name="Ehora">
                        </div>
                      
                
                        <div class="input-item col-xs-12">
                             <input class="form-control" type="hidden" id="Ecupo" name="Ecupo" max="100" min="1" maxlength="3"readonly>
                             <input class="form-control" type="hidden" id="EMatricula" name="Ematricula" max="100" min="1" maxlength="3" value="0" readonly>
                        
                        </div>
                        <div class="input-item col-xs-12">
                            <label for="Rlink">Link video conferencia
                                <span class="required">*</span>
                            </label>
                        </div>
                        <div class="input-item col-xs-12">
                             <input class="form-control" type="text" id="Elink" name="Elink">
                        </div>

                                      
              
                      
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="ActualizarInduccion();">Guardar</button>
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
                                este
                              Periodo?</B></p>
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

<script src="javascripts/gestionarinduccion.js"></script>