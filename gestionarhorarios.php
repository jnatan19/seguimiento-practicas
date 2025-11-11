<div class="content-wrapper">
    <section class="content">
        <div class="row">
            <div class="col-xs-12">
                <div class="box">
                    <div class="row">
                        <div class="col-md-11">
                            <div class="box-header">
                                <h1 class="box-title"><B>Gestionar Horarios</B></h1>
                            </div>
                        </div>
               
                    </div>
                    <div class="box-tools">
                        <div
                            style="display: flex; justify-content: space-between; margin-bottom: 18px; padding: 12px 24px;">
                            <div class="input-group input-group-sm hidden-xs" style="width: 250px;">
                            </div>
                            <button type="button" class="btn btn-primary" data-toggle="modal"
                                onclick="ModalRegistroHorario();">
                                Nuevo Registro
                            </button>
                        </div>
                        <div class="box-body">
                            <table class="table table-hover table-striped table-condesed" id="tbl_horario" width="100%">
                                <thead class="titulo">
                                    <tr>
                                        <th>No.</th>
                                        <th>Horario</th>
                                        <th>Dias</th>
                                        <th>Estado</th>
                                        <th style="width: 110px;">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                      </div>
                  </div>
             </div>
    </section>
</div>

<div class="modal fade" id="registrar-horarios">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><B>Nuevo Horario</B></h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <form id="Registrar-Horarios" method="POST">
                    
                        <div class="input-item col-xs-12">
                            <label for="RnombreHorario">Nombre Horario:
                                <span class="required">*</span>
                            </label>
                        </div>
                        <div class="input-item col-xs-12">
                            <input style="text-transform:uppercase;" name="RnombreHorario" type="text" class="form-control" id="RnombreHorario" required="" autocomplete="off" data-inputmask="'mask': ['99:99aa-99:99aa']" data-mask>
                        </div>
                        <div id="dias"> 
                        <div class="input-item col-xs-12">
                            <label for="RdiaHorario">Dias: 
                                <span class="required">*</span>
                        </label>
                        </div>
                         <div class="input-item col-xs-12">
                           <div class="form-check form-check-inline">
                           <input class="form-check-input" type="checkbox" id="Rlunes" name="Rlunes" value="">
                           <label class="form-check-label" for="inlineCheckbox1">Lunes</label>
                        </div>
                        </div>


                         <div class="input-item col-xs-12">
                          <div class="form-check form-check-inline">
                          <input class="form-check-input" type="checkbox" id="Rmartes" name="Rmartes" value="">
                          <label class="form-check-label" for="inlineCheckbox1">Martes</label>
                          </div>
                        </div>

                        <div class="input-item col-xs-12">
                          <div class="form-check form-check-inline">
                          <input class="form-check-input" type="checkbox" id="Rmiercoles" name="Rmiercoles" value="">
                          <label class="form-check-label" for="inlineCheckbox1">Miercoles</label>
                          </div>
                        </div>

                        <div class="input-item col-xs-12">
                          <div class="form-check form-check-inline">
                          <input class="form-check-input" type="checkbox" id="Rjueves" name="Rjueves" value="">
                          <label class="form-check-label" for="inlineCheckbox1">Jueves</label>
                          </div>
                        </div>

                        <div class="input-item col-xs-12">
                          <div class="form-check form-check-inline">
                          <input class="form-check-input" type="checkbox" id="Rviernes" name="Rviernes" value="">
                          <label class="form-check-label" for="inlineCheckbox1">Viernes</label>
                          </div>
                        </div>

                        <div class="input-item col-xs-12">
                          <div class="form-check form-check-inline">
                          <input class="form-check-input" type="checkbox" id="Rsabado" name="Rsabado" value="">
                          <label class="form-check-label" for="inlineCheckbox1">Sabado</label>
                          </div>
                        </div>

                         <div class="input-item col-xs-12">
                          <div class="form-check form-check-inline">
                          <input class="form-check-input" type="checkbox" id="Rdomingo" name="Rdomingo" value="">
                          <label class="form-check-label" for="inlineCheckbox1">Domingo</label>
                          </div>
                        </div>
                    </div>
                     
                      

                        <div class="input-item col-xs-12">
                            <label for="RnombreEstado">Estado Horario:
                                <span class="required">*</span>
                            </label>
                        </div>
                        <div class="input-item col-xs-12">
                            <select class="form-control" id="RestadoHorario" name="RestadoHorario">
                                <option value="" disabled selected>Seleccione
                                </option>
                                <option value="on">Habilitado</option>
                                <option value="off">Deshabilitado</option>
                            </select>
                        </div>
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger pull-left" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="GuardarHorariosJs();">Guardar</button>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="editar-horarios">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><B>Editar Horario</B></h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <form id="Editar-Horarios" method="POST">
                        <input type="hidden" name="txtIdHorario" id="txtIdHorario" value="">
                        <div class="input-item col-xs-12">
                            <label for="txtnombreHorario">Nombre Horario:
                                <span class="required">*</span>
                            </label>
                        </div>
                        <div class="input-item col-xs-12">
                            <input style="text-transform:uppercase;" class="form-control" type="text" id="txtnombreHorario" name="txtnombreHorario"data-inputmask="'mask': ['99:99aa-99:99aa']" data-mask>
                        </div>
                                <div id="dias"> 
                        <div class="input-item col-xs-12">
                            <label for="RdiaHorario">Dias: 
                                <span class="required">*</span>
                        </label>
                        </div>
                         <div class="input-item col-xs-12">
                           <div class="form-check form-check-inline">
                           <input class="form-check-input" type="checkbox" id="txtlunes" name="txtlunes" value="">
                           <label class="form-check-label" for="inlineCheckbox1">Lunes</label>
                        </div>
                        </div>


                         <div class="input-item col-xs-12">
                          <div class="form-check form-check-inline">
                          <input class="form-check-input" type="checkbox" id="txtmartes" name="txtmartes" value="">
                          <label class="form-check-label" for="inlineCheckbox1">Martes</label>
                          </div>
                        </div>

                        <div class="input-item col-xs-12">
                          <div class="form-check form-check-inline">
                          <input class="form-check-input" type="checkbox" id="txtmiercoles" name="txtmiercoles" value="">
                          <label class="form-check-label" for="inlineCheckbox1">Miercoles</label>
                          </div>
                        </div>

                        <div class="input-item col-xs-12">
                          <div class="form-check form-check-inline">
                          <input class="form-check-input" type="checkbox" id="txtjueves" name="txtjueves" value="">
                          <label class="form-check-label" for="inlineCheckbox1">Jueves</label>
                          </div>
                        </div>

                        <div class="input-item col-xs-12">
                          <div class="form-check form-check-inline">
                          <input class="form-check-input" type="checkbox" id="txtviernes" name="txtviernes" value="">
                          <label class="form-check-label" for="inlineCheckbox1">Viernes</label>
                          </div>
                        </div>

                        <div class="input-item col-xs-12">
                          <div class="form-check form-check-inline">
                          <input class="form-check-input" type="checkbox" id="txtsabado" name="txtsabado" value="">
                          <label class="form-check-label" for="inlineCheckbox1">Sabado</label>
                          </div>
                        </div>

                         <div class="input-item col-xs-12">
                          <div class="form-check form-check-inline">
                          <input class="form-check-input" type="checkbox" id="txtdomingo" name="txtdomingo" value="">
                          <label class="form-check-label" for="inlineCheckbox1">Domingo</label>
                          </div>
                        </div>
                    </div>
                          <div class="input-item col-xs-12">
                            <label for="RnombreEstado">Estado Horario:
                                <span class="required">*</span>
                            </label>
                        </div>
                        <div class="input-item col-xs-12">
                            <select class="form-control" id="txtEstadoHorario" name="txtEstadoHorario">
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
                <button type="button" class="btn btn-primary" onclick="ActualizarHorarios();">Guardar</button>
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
                <h4 class="modal-title"><B>Cambiar estado</B></h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <section>
                        <p class="mensajeconfirm" style="text-align:center;">
                            ¿Está seguro de Inhabilitar este Horario?</p>
                    </section>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Cancelar</button>
                <button type="button" id="btn-confirm-ok" class="btn btn-primary" onclick="corfirmar();">OK</button>
            </div>
        </div>
    </div>
</div>
<script src="javascripts/gestionarhorarios.js"></script>