<div class="content-wrapper">
<div class="col-xs-12 col-md-12">
<div class="box" style="padding-bottom:20px; padding-left: 15px; padding-right: 10px; padding-top: 10px;">
            <div class="row">
                <div class="col-md-11">
                    <div class="box-header">
                        <h3 class="box-title"><B>Gestionar Módulos:</B></h3>
                    </div>
                </div>
      
            </div>

            <div class="row">
      <div class="col-md-12">
        <label>Gestionar módulos</label>
          <p class="help-block">
           Dígite información de búsqueda del módulo
          </p>
      <div class="input-group">
      <input type="text" id="buscar" name="buscar" class="form-control" placeholder="Buscar módulos...." autocomplete="off" autofocus="" data-toggle="tooltip" title="Ingrese información de búsqueda" onkeyup="BuscarModulos()";>
       <div class="input-group-btn">
         <button type="button"  class="btn btn-primary" data-toggle="tooltip" title="Clic nueva inscripción"
                onclick="ModalRegistrarModulos();"><i class="fa fa-plus aria-hidden=true" ></i>
                    Nuevo Múdulo
       </button>
    </div>
  </div>
</div>
</div>
</div>




<div class="col-md-12" id="resultado_buscar" style="width:100%">

</div>

    <div class="modal fade" id="editar-modulos">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title"><B>Editar Módulos</B></h4>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <form id="Editar-Modulos" method="POST">
                            <input class="form-control" type="hidden" id="EIdModulo" name="EIdModulo">
                          <div class="input-item col-xs-12">
                                <label for="EnombreModulo">Nombre Módulo
                                    <span class="required">*</span>
                                </label>
                            </div>
                            <div class="input-item col-xs-12">
                                <input class="form-control" type="text" id="EnombreModulo" name="EnombreModulo">
                            </div>
                                        
                            <div class="input-item col-xs-12">
                                <label for="Etipo">Tipo Módulo
                                    <span class="required">*</span>
                                </label>
                            </div>
                            <div class="input-item col-xs-12">
                                <select class="form-control" id="EtipoModulo" name="EtipoModulo">
                                    <option value="" disabled selected>Seleccione</option>
                                    <option value="1">ESPECIFICO</option>
                                    <option value="2">TRANSVERSAL</option>
                                </select>
                            </div>

                          <div class="input-item col-xs-12">
                                <label for="Eestado">Estado
                                    <span class="required">*</span>
                                </label>
                            </div>

                            <div class="input-item col-xs-12">
                                <select class="form-control" id="EestadoModulo" name="EestadoModulo">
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
                    <button type="button" class="btn btn-primary" onclick="ActualizarInfoModulos();">Actualizar
                        Información</button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
    </div>
    <div class="modal fade" id="registrar-modulos">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title"><B>Nuevo Módulo</B></h4>
                </div>
                <!-- modal registrar modulos-->
                <div class="modal-body">
                    <div class="row">
                        <form id="Registrar-Modulos" method="POST">
                     
                            <div class="input-item col-xs-12">
                                <label for="RnombreModulo">Nombre Módulo
                                    <span class="required">*</span>
                                </label>
                            </div>
                            <div class="input-item col-xs-12">
                                <input class="form-control" type="text" id="RnombreModulo" name="RnombreModulo">
                            </div>
                          <div class="input-item col-xs-12">
                                <label for="tipo">Tipo Módulo
                                    <span class="required">*</span>
                                </label>
                            </div>
                            <div class="input-item col-xs-12">
                                <select class="form-control" id="RtipoModulo" name="RtipoModulo">
                                    <option value="" disabled selected>Seleccione</option>
                                    <option value="1">ESPECIFICO</option>
                                    <option value="2">TRANSVERSAL</option>
                                </select>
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
                                    este
                                    Módulo?</B></p>
                        </section>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger pull-left" data-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-primary" id="confirmar-ok"
                        onclick="acceptConfirm()">OK</button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
    </div>


 
</div>



    <script src="javascripts/gestionarmodulos.js"></script>