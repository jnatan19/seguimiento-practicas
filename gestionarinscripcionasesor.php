<?php session_start();?>
<div class="content-wrapper">
    <div class="col-xs-12 col-md-12">
        <div class="box">
            <div class="row">
                <div class="col-md-11">
                    <div class="box-header">
                        <h3 class="box-title"><B>Ingreso de Estudiantes:</B></h3>
                    </div>
                </div>
      
            </div>
           
              <div class="box-body">



 <ul class="nav nav-pills">
  <li class="active"><a data-toggle="tab" href="#c1">Consolidado General  <i class="fa fa-users" style="font-size:24px"></i></a></li>
  <li><a data-toggle="tab" href="#c2">Preinscripciones  <i class="fa fa-calendar-check-o" style="font-size:24px"></i> <span id="Cpre" class="badge"></span></a></li>
  <li><a data-toggle="tab" href="#c3">Inscripciones/Matriculas  <i class="fa fa-list-alt" style="font-size:24px"></i> <span id="Cinmat" class="badge"></span></a></li>
 </ul>
<div class="tab-content">
 <input type="hidden" name="idasesor" id="idasesor" value="<? echo $_SESSION['IN_codigo_usuCA']; ?>">    
   
  <div id="c1" class="tab-pane fade in active">
 
  <ul class="nav nav-pills">
                    <li class="active"><a data-toggle="tab" href="#op1">Matriculas <i class="fa fa-address-card" style="font-size:24px"></i> <span id="Cmata" class="badge"></span></a></li>
                    <li><a data-toggle="tab" href="#op2">Inscripciones  <i class="fa fa-calendar-check-o" style="font-size:24px"></i> <span id="Cina" class="badge"></span></a></li>
                </ul>           

            <div class="tab-content">
                  <div id="op1" class="tab-pane fade in active">
                  <br>
                  <table class="table table-hover table-striped table-condesed table-sm" id="tbl_ListaMatriculaAgrupada" width="100%">
                     <thead class="titulo">
                        <tr>
                                    <th>No</th>
                                    <th>Périodo</th>
                                    <th>Programa</th>
                                    <th>Sede</th>
                                    <th>Horario</th>
                                    <th>Total</th>
                                  
                        </tr>
                            </thead>
                            <tbody>
                            </tbody>
                            <tfoot>
                              <td colspan="5">Total Matriculas</td>
                              <td id="totalagrupadomatricula"></td>
                            </tfoot>
      
                  </table>
              </div>
              <div id="op2" class="tab-pane fade">
                <br>

                  <table class="table table-hover table-striped table-condesed table-sm" id="tbl_ListaInscripcionAgrupada" style="width: 100%">
                     <thead class="titulo">
                        <tr> 
                                    <th>No</th>
                                    <th>Périodo</th>
                                    <th>Programa</th>
                                    <th>Sede</th>
                                    <th>Horario</th>
                                    <th>Total</th>
                                  
                        </tr>
                            </thead>
                            <tbody>
                            </tbody>
                             <tfoot>
                              <td colspan="5">Total Inscripción</td>
                              <td id="totalagrupadoinscripcion"></td>
                            </tfoot>
                  </table>
              </div>
               </div>
  </div>

  

  <div id="c2" class="tab-pane fade">
        <div class="box-body">
         
        <div class="col-md-12 col-xs-12">
                <span class="text-red">Apreciado(a) asesor <b> <?php echo ($_SESSION['nombres']) ?> </b> usted debe contáctar a las registros en preinscripción, una vez conozca el programa de su interés suministre el link de inscripción y realice el seguimiento correspondiente hasta que se haga la matricula de manera existosa </span>
            </div>
            <br>

                    <div class="col-md-12 col-xs-12">
                        <div class="box">

                             <div class="row">
          
        
                     
                            <!-- /.box-header -->
                            <div class="box-body">
                                <table id="tbl_preinscripcion_asesor" class="table table-hover table-striped table-condesed table-sm" width="100%">
                                  <thead class="titulo">
                                  <th>No</th>
                                  <th>identidad</th>
                                  <th>Nombre completo</th>
                                  <th>No Celular</th>
                                  <th>No Teléfono</th>
                                  <th>Area de interés</th>
                                  <th>Asesor</th>
                                  <th>Fecha</th>
                                  <th>Estado</th>
                                  <th colspan="2">Acción</th>
                                  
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

              <!-- /.row -->

        </div>
     </div>
 </div>
      <div id="c3" class="tab-pane fade">
        <div class="box-body">
         
        <div class="col-md-12 col-xs-12">
                <span class="text-red">Apreciado(a) asesor <b> <?php echo ($_SESSION['nombres']) ?> </b> usted debe realizar gestión en los registros que se encuentren en estado de <b>INSCRITO</b>, para crear la matricula de manera efectiva, use los medios de comunicación pertinentes para entrar en contacto y realizar seguimiento continuo, recuerde que su pago es por matriculas efectivas </span>
            </div>
            <br>

                    <div class="col-md-12 col-xs-12">
                        <div class="box">

                             <div class="row">
          
        
                     
                            <!-- /.box-header -->
                            <div class="box-body">
                                <table id="tbl_inscripciones_asesor" class="table table-hover table-striped table-condesed table-sm" width="100%">
                                  <thead class="titulo">
                                  <th>No</th>
                                  <th>identidad</th>
                                  <th>Apellidos</th>
                                  <th>Nombre</th>
                                  <th>No Celular</th>
                                  <th>Programa</th>
                                  <th>Sede</th>
                                  <th>Horario</th>
                                  <th>Périodo</th>
                                  <th>Estado</th>
                                  <th>Asesor</th>
             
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

              <!-- /.row -->

        </div>
     </div>
 </div>
</div>
</div>
</div>


<div id="ModalObservacion" class="modal fade" role="dialog">
  <div class="modal-dialog">
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header bg-primary">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Observación</h4>
        <input type="hidden" name="id_pre" id="id_pre" value="">
      </div>

      <div class="row">
        <div class="col-md-12">
        <table class="table table-hover" id="tbl_observacion">
          <thead>
            <th>No</th>
            <th>Observación</th>
            <th>Fecha</th>
            <th>Asesor</th>            
          </thead>
        <tbody style="font-size:small"></tbody>
        </table>
      </div>
</div>
<div class="modal-footer">
       <button type="button" class="btn btn-danger" data-dismiss="modal" >Cerrar</button>
       </div>
</div>
</div>
</div>


<div id="ModalSeguimiento" class="modal fade" role="dialog">
  <div class="modal-dialog">
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header bg-primary">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Crear seguimiento</h4>
      </div>
  
      <form id="Registrar-Seguimiento" method="POST">  
      <input type="hidden" name="pre_id" id="pre_id" value="">
     
      <div class="modal-body">
        <div class="row">
          <div class="col-md-6 col-xs-12">
           <label for="identidad">Identidad:</label>
           <span id="pre_identidad" class="form-control"></span>
          </div>
          <div class="col-md-6 col-xs-12">
           <label for="Nombre">Nombre:</label> 
           <span id="pre_nombre" class="form-control"></span>
          </div>

          <div class="col-md-6 col-xs-12">
           <label for="Telefono">Teléfono:</label> 
           <span id="pre_telefono" class="form-control"></span>
          </div>

          <div class="col-md-6 col-xs-12">
           <label for="Celular">Celular:</label> 
           <span id="pre_celular" class="form-control"></span>
          </div>

          <div class="col-md-6 col-xs-12">
           <label for="Area">Area de interés:</label> 
           <span id="pre_area" class="form-control"></span>
          </div>

          <div class="col-md-6 col-xs-12">
           <label for="fecha">fecha Preinscripción:</label> 
           <span id="pre_fecha" class="form-control"></span>
          </div>

          <div class="col-md-12 col-xs-12">
           <label for="estado_inicial">Estado Inicial:</label> 
           <span id="pre_estado_inicial" class="form-control"></span>
          </div>

          <div class="col-md-12 col-xs-12">
          <label for="estado">Estado seguimiento:</label> <span style="color:red">*</span> 
           <select name="pre_estado" id="pre_estado" class="form-control">
           <option value="">Seleccione estado para la el seguimiento</option>
             <option value="2">NO INTERSADO</option>
             <option value="3">CONTACTADO</option>
             <option value="4">NO CONTACTADO</option>
             <option value="5">IMPOSIBLE CONTACTAR</option>
         </select>
         </div>  
         
         <div class="col-md-12 col-xs-12">
          <label for="estado">Observación:</label>
          <spn class="help-text">Ingrese aquí las observaciónes relacionadas al seguimiento</span><span style="color:red">*</span> 
           <textarea name="pre_obs" id="pre_obs" class="form-control" cols="4" rows="3" >
           </textarea>
            </div> 
        
      </div>
      <div class="modal-footer">
       <button type="button" class="btn btn-danger" data-dismiss="modal" >Cancelar</button>
       <button type="button" class="btn btn-primary" onclick="GuardarSeguimiento();">Guardar</button>
      </div>
    </div>
</form>
</div>
</div>




    <script src="javascripts/gestionarinscripcionesasesor.js"></script>