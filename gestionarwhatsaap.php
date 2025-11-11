    <div class="content-wrapper">
        <section class="content">
            <div class="row">
                <div class="col-xs-12">
                    <div class="box">
                        <div class="row">
                            <div class="col-md-11">                            
                                <div class="box-header">
                                    <h3 class="box-title"><B>Gestión de link de whatsAap:</B></h3>
                                </div>
                            </div>
                        </div>
                        <!-- /.box-header -->
                        <div class="box-body">
                            <div
                                style="display: flex; justify-content: space-between; margin-bottom: 18px; padding: 12px 24px;">
                                <div class="input-group input-group-sm hidden-xs" style="width: 250px;">
                                </div>
                                <button type="button" class="btn btn-primary" data-toggle="modal"
                                    onclick="ModalRegistrarLink();">
                                    <B>Nuevo Link</B>
                                </button>
                            </div>
                            <!--modal-->
                            <table id="tbl_link" class="table table-hover table-striped table-condesed" width="100%">
                                <thead class="titulo">
                                    <tr>
                                        <th>No.</th>
                                        <th>Link</th>
                                        <th>Descripción</th>
                                        <th>Estado</th>
                                        <th style="width: 10%">Acciones</th>       
                                </thead>
                                <tbody>
                                </tbody>
                          </table>
                    </div>
                    </div>
               </div>
           </div>

          <div class="modal fade" id="editar-link">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header bg-primary">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span></button>
                        <h4 class="modal-title"><B>Editar Link</B></h4>
                    </div>
                    <div class="modal-body">
                      <div class="row">
                         <form id="Editar-Link">
                          <input type="hidden" name="txtEidlink" id="txtEidlink">
                              <div class="input-item col-xs-12">
                            <label for="txtdescripcion">Descripción
                                <span class="required">*</span>
                            </label>
                          </div>
                          <div class="input-item col-xs-12">
                             <input class="form-control text-uppecase" type="text" id="txtEdescripcion" name="txtEdescripcion" autocomplete="off">
                          </div>

                          <div class="input-item col-xs-12">
                            <label for="txtElink">Link de WhatSaap
                                <span class="required">*</span>
                            </label>
                          </div>
                          <div class="input-item col-xs-12">
                             <input class="form-control text-uppecase" type="text" id="txtElink" name="txtElink" autocomplete="off">
                          </div>

                        <div class="input-item col-xs-12">
                            <label for="Elink">Estado:
                                <span class="required">*</span>
                            </label>
                        </div>
                        <div class="input-item col-xs-12">
                            <select class="form-control" id="txtEestado" name="txtEestado">
                                <option value="">Seleccione  </option>
                                <option value="on">Habilitado</option>
                                <option value="off">Deshabilitado</option>
                            </select>
                        </div>
                          </form>
                       </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger pull-left" data-dismiss="modal">Cancelar</button>
                        <button type="button" class="btn btn-primary" onclick="ActualizarLink();">Guardar</button>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
        </div>


        <div class="modal fade" id="ModalRegistrar-Link">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header bg-primary">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span></button>
                        <h4 class="modal-title"><B>Nuevo Link de WhatsAap</B></h4>
                    </div>
                  <div class="modal-body">
                      <div class="row">
                        <form id="Registrar-Link">
                          <div class="input-item col-xs-12">
                            <label for="txtnombrearea">Descripción
                                <span class="required">*</span>
                            </label>
                          </div>
                          <div class="input-item col-xs-12">
                             <input class="form-control text-uppecase" type="text" id="txtRdescripcion" name="txtRdescripcion" autocomplete="off">
                          </div>

                          <div class="input-item col-xs-12">
                            <label for="txtRlink">Link de WhatSaap
                                <span class="required">*</span>
                            </label>
                          </div>
                          <div class="input-item col-xs-12">
                             <input class="form-control text-uppecase" type="text" id="txtRlink" name="txtRlink" autocomplete="off">
                          </div>

                        <div class="input-item col-xs-12">
                            <label for="Rlink">Estado:
                                <span class="required">*</span>
                            </label>
                        </div>
                        <div class="input-item col-xs-12">
                            <select class="form-control" id="txtRestado" name="txtRestado">
                                <option value="">Seleccione  </option>
                                <option value="on">Habilitado</option>
                                <option value="off">Deshabilitado</option>
                            </select>
                        </div>
                    </form>
                    </div>
                  </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger pull-left" data-dismiss="modal">Cancelar</button>
                        <button type="button" class="btn btn-primary" onclick="RegistrarLink();">Guardar</button>
                    </div>
                </div>
            </div>
     </div>

 
    <div class="modal fade" id="modalconfirmar-estado-link">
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
                                <p class="mensajeconfirm" style="text-align:center"><B>¿Está seguro de deshabilitar este
                                        Docente?</B>
                                </p>
                            </section>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Cancelar</button>
                        <button type="button" id="confirmar-ok" class="btn btn-primary"
                            onclick="corfirmar();">OK</button>
                    </div>
              </div>
           </div>
      </div>
   </section>
</div>
<script src="javascripts/gestionarwhatsapp.js"></script>