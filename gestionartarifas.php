<div class="content-wrapper">
    <section class="content">
        <div class="row">
            <div class="col-xs-12">
                <div class="box">
                    <div class="row">
                        <div class="col-md-11">
                            <div class="box-header">
                                <h1 class="box-title"><B>Gestionar base liquidación</B></h1>
                            </div>
                        </div>
               
                    </div>
                    <!-- /.box-header -->
                    <div class="box-tools">
                        <div
                            style="display: flex; justify-content: space-between; margin-bottom: 18px; padding: 12px 24px;">
                            <div class="input-group input-group-sm hidden-xs" style="width: 250px;">
                            </div>
                            <button type="button" class="btn btn-primary" data-toggle="modal"
                                onclick="ModalRegistrarTarifas();">
                                Nueva base liquidación
                            </button>
                        </div>
                        <div class="box-body table-responsive">
                                <table class="table table-striped table-hover table-borderless table-sm" id="tbl_tarifas" width="100%">
                                 <thead class="titulo">
                                    <tr>
                                        <th>No.</th>
                                        <th>Sede</th>
                                        <th>Programa</th>
                                        <th>Convenio</th>
                                        <th>Provisión</th>
                                        <th>Liquidación</th>
                                        <th>Fecha creación</th>
                                        <th>Creado por</th>                                        
                                        <th>Estado</th>
                                        <th style="width: 110px;">Acciones</th>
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
    <!-- /.content -->
</div>
<div class="modal fade" id="registrar-tarifas">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><B>Nueva Base Liquidación</B></h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <form id="Registrar-Tarifas" method="POST">
              
                       <div class="input-item col-xs-12">
                            <label for="RsedeTarifa">Sede:
                                <span class="required">*</span>
                            </label>
                            <select class="form-control" id="Rsede" name="Rsede" >
                            </select>
                        </div>

                        <div class="input-item col-xs-12">
                            <label for="Rprograma">Programa académico:
                                <span class="required">*</span><span id="Tprograma"></span>
                            </label>
                           <select class="form-control" id="Rprograma" name="Rprograma">
                           </select>
                        </div>
       
                        <div class="input-item col-xs-12">
                            <label for="Rconvenio">Covenio:
                                <span class="required">*</span><span id="Tconvenio"></span>
                            </label>
                           <select class="form-control" id="Rconvenio" name="Rconvenio">
                           </select>
                        </div>

                        <div class="input-item col-xs-4">
                            <label for="Rprovision">
                                Provisión %:
                                <span class="required">*</span>
                            </label>
                          <input class="form-control" type="number" maxlength="2" id="Rprovision" name="Rprovision" autocomplete="off"   oninput="if(this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" />
                        </div>

                         <div class="input-item col-xs-4">
                            <label for="Rliquidación">
                               Liquidación %:
                                <span class="required">*</span>
                            </label>
                    
                          <input class="form-control" type="number" maxlength="2" id="Rliquidacion" name="Rliquidacion" autocomplete="off"   oninput="if(this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" />
 
                        </div>
                     
                       <div class="input-item col-xs-4">
                            <label for="Restado">Estado:
                                <span class="required">*</span>
                            </label>
                          <select class="form-control" id="Restado" name="Restado">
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
                <button type="button" class="btn btn-primary" onclick="RegistrarTarifas();">Guardar</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<div class="modal fade" id="editar-tarifas">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><B>Editar Base Liquidación</B></h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <form id="Editar-Tarifas" method="POST">
                   
                    <input type="hidden" name="idtarifa" id="idtarifa" value="">
                        <div class="input-item col-xs-12">
                            
                            <label for="EsedeTarifa">Sede: 
                                <span class="required">*</span>
                            </label>
                            <select class="form-control" id="Esede" name="Esede" >
                            </select>
                        </div>

                        <div class="input-item col-xs-12" id="Vprograma" >
                            <label for="Eprograma">Programa académico:
                                <span class="required">*</span>
                            </label>
                           <select class="form-control" id="Eprograma" name="Eprograma">
                            </select>
                        </div>

                        <div class="input-item col-xs-12" id="Vconvenio">
                            <label for="Econvenio">Covenio:
                                <span class="required">*</span>
                            </label>
                           <select class="form-control" id="Econvenio" name="Econvenio">
                           </select>
                        </div>

                      

                        <div class="input-item col-xs-4">
                            <label for="Eprovision">
                                Provisión %:
                                <span class="required">*</span>
                            </label>
                         </label>
                         <input class="form-control" type="number" maxlength="2" id="Eprovision" name="Eprovision" autocomplete="off"   oninput="if(this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" />
                        </div>

                         <div class="input-item col-xs-4">
                            <label for="Eliquidación">
                               Laiquidación %:
                                <span class="required">*</span>
                            </label>
                         <input class="form-control" type="number" maxlength="2" id="Eliquidacion" name="Eliquidacion" autocomplete="off"   oninput="if(this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" />
                        </div>
                     
                       <div class="input-item col-xs-4">
                            <label for="Eestado">Estado:
                                <span class="required">*</span>
                            </label>
                          <select class="form-control" id="Eestado" name="Eestado">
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
                <button type="button" class="btn btn-primary" onclick="ActualizarTarifas();">Guardar</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- Modal editar estado programas-->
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
                        <p class="mensajeconfirm" style="text-align:center;">
                            ¿Está seguro de Inhabilitar esta tárifa?</p>
                    </section>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Cancelar</button>
                <button type="button" id="btn-confirm-ok" class="btn btn-primary" onclick="corfirmar();">OK</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
</div>
<!--Fin Modal editar estado programas -->

<script src="javascripts/gestionartarifas.js"></script>