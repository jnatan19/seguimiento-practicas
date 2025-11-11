<div class="content-wrapper">
    <div class="col-xs-12">
        <div class="box">
            <div class="row">
                <div class="col-md-11">
                    <div class="box-header">
                        <h1 class="box-title"><B>Gestionar medio entrada:</B></h1>
                    </div>
                </div>

            </div>
       
              <div class="box-body">

                <div style="display: flex; justify-content: space-between; margin-bottom: 10px; padding: 12px 24px;">
                    <div class="input-group input-group-sm hidden-xs" style="width: 250px;">
                    </div>
                    <button type="button" class="btn btn-primary" data-toggle="modal" onclick="ModalRegistrarMedio();">
                        Nuevo Medio
                    </button>
                </div>
            </div>


            <ul class="nav nav-tabs nav nav-pills">
                  <li class="active"><a data-toggle="tab" href="#op1">Medios Internos <i class="fa fa-handshake-o" style="font-size:24px"></i></a></li>
                  <li><a data-toggle="tab" href="#op2">Asesores <i class="fa fa-address-card" style="font-size:24px"></i></a></li>
            </ul>
                    <div class="tab-content">
            <div id="op1" class="tab-pane fade in active">
               <div class="box-body">
                <table class="table table-hover table-striped table-condesed table-responsive" id="tbl_entrada_interna" width="100%">
                       <thead class="titulo">
                        <tr>
                            <th>No.</th>
                            <th>Origen </th>
                            <th>Actividad Interna</th>
                            <th>Proceso</th>
                            <th>Fecha de Registro</th>
                            <th>Estado</th>
                            <th style="width:5%">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
           </div>
            <div id="op2" class="tab-pane fade">
                  <div class="box-body">
                  <table class="table table-hover table-striped table-condesed table-responsive" id="tbl_entrada_asesor" width="100%">
                       <thead class="titulo">
                        <tr>
                            <th>No.</th>
                            <th>Asesor</th>
                            <th>Link Inscripción</th>
                            <th>Link Preinscripción</th>
                            <th>Estado</th>
                            <th style="width:100%">Acciones</th>
                                                
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
                 </div>
           </div>
        </div>
        </div>
    </div>
</div>
<div class="modal fade" id="editar-medio">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
            <h4 class="modal-title"><B>Editar Medio Entrada</B></h4>
            </div>
            <div class="modal-body">
               <div class="row">
                  <form id="Editar-Medio" method="POST">
                    <div class="input-item col-xs-12">
                        <label for="txttipomedio">Origen  Medio:</label>
                           <select class="form-control" id="eorigenmedio" name="eorigenmedio">
                              <option value="" disabled selected>Seleccione</option>
                              <option value="ASESOR">ASESOR</option>
                              <option value="INTERNO">INTERNO</option>
                           </select>
                    </div>  

                     <input class="form-control" type="hidden" id="idmedio" name="idmedio">
                       <div class="input-item col-xs-12">
                         <label for="txtnombremedio">Nombre Medio
                               <span class="required">*</span>
                         </label>
                  </div>

                  <div class="input-item col-xs-12">
                        <input class="form-control" type="text" id="enombremedio" name="enombremedio">
                  </div>
                      <div class="input-item col-xs-12">
                             <label for="txtnombremedio">Estado:</label>
                            <select class="form-control" id="eestadomedio" name="eestadomedio">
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
               <button type="button" class="btn btn-primary" onclick="EditarMedio();">Guardar</button>
           </div>
        </div>
        <!-- /.modal-content -->
    </div>
</div>
<!--fin modal editar perfil -->
<div class="modal fade" id="registrar-medio">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><B>Nuevo medio de entrada</B></h4>
            </div>
            <!-- modal registrar perfil-->
            <div class="modal-body">
                <div class="row">
                    <form id="Registrar-Medio" method="POST">
                        <div class="input-item col-xs-12">
                             <label for="txttipomedio">Origen Medio:</label>
                            <select class="form-control" id="origenmedio" name="origenmedio">
                             <option value="">Seleccione..</option>
                             <option value="ASESOR">ASESOR</option>
                             <option value="INTERNO">INTERNO</option>
                                 
                            </select>
                        </div>  


                        <div class="input-item col-xs-12">
                             <label for="txttiproceso">Proceso:</label>
                            <select class="form-control" id="proceso" name="proceso">
                            </select>
                        </div> 
                             
                         <div class="input-item col-xs-12" id="divlider">
                             <label for="txtlider">Líder del proceso:</label>
                            <select class="form-control" id="lider" name="lider">
                            </select>
                        </div> 

                        <input type="hidden" name="idmediomax" id="idmediomax">  
                      
                        <div class="input-item col-xs-12" id="divasesor">
                             <label for="txtasesor">Asesor:</label>
                             <input type="hidden" name="link" id="link">
                             <input type="hidden" name="pre_link" id="pre_link">
                            <select class="form-control" id="asesor" name="asesor">
                            </select>
                        </div> 

                      
                        <div class="input-item col-xs-12" id="divinterno">
                            <label for="txtactividad">Actividad Relaciónada:</label>
                            <select class="form-control" id="actividad" name="actividad">
                            </select>
                        </div>  
               
                        <div class="input-item col-xs-12">
                             <label for="txtnombremedio">Estado:</label>
                            <select class="form-control" id="estadomedio" name="estadomedio">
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
                <button type="button" class="btn btn-primary" onclick="RegistrarMedio();">Guardar</button>
            </div>
        </div>
        <!--fin modal registrar perfil-->
    </div>
    <!-- /.modal-dialog -->
</div>




<!--modal para editar el estado de los medios de entradas de estudiantes -->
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
                        <p class="mensajeconfirm" style="text-align:center"><B>¿Está seguro de realizar esta operación?</B></p>
                </section>
              </div>
          </div>
          <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="confirmar-ok">Aceptar</button>
           </div>
        </div>
        <!-- /.modal-content -->
    </div>
</div>


<!--modal para editar el estado de los link de asesores-->
<div class="modal fade" id="modalconfirmarLink">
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
                        <p class="mensajeconfirm" style="text-align:center"><B>¿Está seguro de realizar esta operación?</B></p>
                </section>
              </div>
          </div>
          <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-danger" id="confirmarlink">Aceptar</button>
           </div>
        </div>
        <!-- /.modal-content -->
    </div>
</div>




<!-- Modal para el manual de gestion de medios-->
<script src="javascripts/gestionarmedioentrada.js"></script>