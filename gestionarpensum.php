<div class="content-wrapper">
<div class="col-xs-12 col-md-12">
<div class="box" style="padding-bottom:20px; padding-left: 15px; padding-right: 10px; padding-top: 10px;">
            <div class="row">
                <div class="col-md-11">
                    <div class="box-header">
                        <h3 class="box-title"><B>Gestionar plan de estudio:</B></h3>
                    </div>
                </div>
      
            </div>
<div class="row">
  <div class="col-md-12">
     <div class="row">
     <div class="col-md-6">
        <div class="box">
        <div class="modal-header bg-primary">
                     <h4 class="modal-title"><B>Seleccione sede/programa</B></h4>
                </div>
                <div class="modal-body">
                <div class="row">
 
                <div class="col-md-12">
                  <label for="lblsede">Sede:</label>
                  <select name="Rsede" id="Rsede" class="form-control">
                  <option value="">Selecione...</option> 
              
                  </select> 
                </div> 
                </div>
                <div class="row">
                <div class="col-md-12">
                  <label for="lblprograma">Programa:</label>
                  <select name="Rprograma" id="Rprograma" class="form-control">
                  <option value="">Selecione...</option>
              
                  </select> 
                </div>  
                          
                       
                </div>
                <div class="row">
                <div class="col-md-12">
                <label for="lblmodulo">Buscar módulos:</label>
                <input type="text" id="buscar_modulo" name="buscar_modulo" class="form-control" placeholder="Buscar módulos...." autocomplete="off" autofocus="" data-toggle="tooltip" title="Ingrese información de búsqueda" onkeyup="BuscarModulosPensum()";>
                </div>
                </div>
                <br>
                <div class="row">
                <div class="col-md-12">
                <div id="resultado_buscar_modulos" style="display: none; width:auto; height: 400px; overflow-y: scroll; overflow-x: hidden;">
                </div>
                </div>
             
                </div>
                </div>
        </div>
      </div>
      <div class="col-md-6">
      <div class="box">
                <div class="modal-header bg-primary">
                     <h4 class="modal-title"><B>Plan de estudio</B></h4>
                </div>
                    <div class="modal-body">
                     <div class="row">
                         <div class="col-md-12">
                         <table id="tbl_pensum" class="table  table-striped table-condesed table-responsive">
                                 <thead class="titulo">                                
                                 <th>No</th>
                                 <th>Módulo</th>
                                 <th>Versión</th>
                                 <th>Horas</th>
                                 <th style="width:15%;">Acción</th>
                                 </tr>
                                </thead> 
                                <tbody >
                              </tbody>
                            </table>
                         </div>
                      </div>
                    </div>
              </div>
           </div>
      
    </div>
  </div>
</div>
 

    <div class="modal fade" id="registrar-modulos">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title"><B>Agregar módulo</B></h4>
                </div>
                <!-- modal registrar modulos-->
                <div class="modal-body">
                    <div class="row">
                        <form id="Registrar-Modulos" method="POST">
                           <input type="hidden" id="RidModulo" name="RidModulo">
                            <div class="input-item col-xs-12">
                                <label for="RnombreModulo">Nombre Módulo
                                    <span class="required">*</span>
                                </label>
                            </div>
                            <div class="input-item col-xs-12">
                                <input class="form-control" type="text" id="RnombreModulo" name="RnombreModulo" disabled="disabled">
                            </div>
                            <div class="input-item col-xs-12">
                                <label for="RintenModulo">Intensidad de Horas
                                    <span class="required">*</span>
                                </label>
                            </div>
                            <div class="input-item col-xs-12">
                                <input class="form-control" type="text" id="RintenModulo" name="RintenModulo">
                            </div>
                            <div class="input-item col-xs-12">
                                <label for="Rversion">Versión Pensúm
                                    <span class="required">*</span>
                                </label>
                            </div>
                            <div class="input-item col-xs-12">
                                <select class="form-control" id="Rversion" name="Rversion">
                                </select>
                            </div>
                            <div class="input-item col-xs-12">
                            <label for="Robse">Observaciòn
                                </label>
                            </div>
                            <div class="input-item col-xs-12">
                                 <textarea class="form-control" name="Robservacion" id="Robservacion">
                            </textarea>
                            </div>

                          <div class="input-item col-xs-12">
                                <label for="RestadoModulo">Estado
                                    <span class="required">*</span>
                                </label>
                            </div>
                            <div class="input-item col-xs-12">
                                <select class="form-control" id="RestadoModulo" name="RestadoModulo">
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
                    <button type="button" class="btn btn-primary" onclick="RegistrarInfoModulos();">Guardar</button>
                </div>
            </div>
            <!--fin modal registrar modulos-->
        </div>
        <!-- /.modal-dialog -->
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
                            <p class="mensajeconfirm" style="text-align:center"><B>¿Está seguro de Deshabilitar
                                    este  Módulo del plan de estudio?</B></p>
                        </section>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-primary" id="confirmar-ok"
                        onclick="corfirmar()">OK</button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
    </div>

    <!--Modal clonar modulos -->
   <div class="modal fade" id="editar-modulos">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title"><B>Editar Módulo</B></h4>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <form id="Editar-Modulos" method="POST">
                            <input type="hidden" id="Epensum" name="Epensum">
                          <div class="input-item col-xs-12">
                                <label for="EnombreModulo">Nombre Módulo
                                    <span class="required">*</span>
                                </label>
                            </div>
                            <div class="input-item col-xs-12">
                                <input class="form-control" type="text" id="Enombremodulo" name="Enombremodulo" readonly>
                            </div>
                            <div class="input-item col-xs-12">
                                <label for="EacronimoModulo">Versión Pensúm
                                    <span class="required">*</span>
                                </label>
                            </div>
                            <div class="input-item col-xs-12">
                                <select class="form-control" id="Eversion" name="Eversion">
                                </select>
                            </div>
                            <div class="input-item col-xs-12">
                            <label for="Eobs">Observaciòn
                                </label>
                            </div>
                            <div class="input-item col-xs-12" >
                                 <textarea class="form-control" id="Eobservacion" name="Eobservacion">
                            </textarea>
                            </div>
                            <div class="input-item col-xs-12">
                                <label for="EintenHoras">Intensidad de Horas
                                    <span class="required">*</span>
                                </label>
                            </div>
                            <div class="input-item col-xs-12">
                                <input class="form-control" type="text" id="EintenHoras" name="EintenHoras">
                            </div>
                    
                        </form>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger " data-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" onclick="EditarModuloPensum();">Guardar</button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
    </div>

</div>

 
</div>



    <script src="javascripts/gestionarpensum.js"></script>