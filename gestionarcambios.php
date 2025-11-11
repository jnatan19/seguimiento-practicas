<div class="content-wrapper">
  <div class="content">
  <div class="row">
        <div class="col-md-12 col-xs-12">
            <div class="box" style="padding-bottom:20px; padding-left: 15px; padding-right: 10px; padding-top: 10px;">
                <div class="row">
                    <div class="col-md-12 col-xs-12">
                        <div class="box-header">
                            <h1 class="box-title"><B>Opciones de eliminación</B></h1>
                        </div>
                    </div>
                </div>
             <div class="row" style="padding-left: 10px;">


             <ul class="nav nav-tabs">
                <li class="active"><a data-toggle="tab" href="#op1">Módulo programado</a></li>
                <li><a data-toggle="tab" href="#op2">Inscripciones</a></li>
                <li><a data-toggle="tab" href="#op3">Matriculas</a></li>
              </ul>

             <div class="tab-content">
                <div id="op1" class="tab-pane fade in active">
                <div class="col-md-4 col-xs-12">
                    <label for="periodo">Seleccione periodo:</label>
                      <select name="txtperiodo" id="txtperiodo" class="form-control">
                      </select>
              </div>

             <div class="col-md-4 col-xs-12">
                    <label for="curso">Seleccione curso:</label>
                      <select name="txtselectcurso" id="txtselectcurso" class="form-control">
                      </select>
              </div>
                <div class="col-md-2 col-xs-12" style="margin-top: 25px;">
                <button class="btn btn-primary btn-block" onclick="CargaAcademicaEliminar();">Buscar</button>
                </div>

                <div class="col-md-12 col-xs-12">
  <div class="row">  
  <div id="resultado"  style="padding-bottom:20px; padding-left: 10px; padding-right: 10px; padding-top: 10px; display:none">
   <table id="tbl_carga_academica" class="table table-hover table-striped table-condesed" width="100%">
                                 <thead class="titulo">
                                 <tr>
                                 <th>No</th>
                                 <th>Curso</th>
                                 <th>Módulo</th>
                                 <th>Périodo</th>
                                 <th>Sede/Horario</th>  
                                 <th>Docente</th>    
                                 <th>Fecha carga</th>  
                                 <th>Acción</th>                                
                                 </tr>
                                </thead> 
                                <tbody>
                              </tbody>                           
                            </table>

</div>
</div>
</div>

                </div>
                <div id="op2" class="tab-pane fade">
               <div class="row">
               <div class="col-md-4 col-xs-12">
                    <label for="identidad">Identidad:</label>
                    <input type="text" name="txtidentidad" id="txtidentidad" class="form-control"> 
               </div>
               <div class="col-md-2 col-xs-12" style="margin-top: 25px;">
                <button class="btn btn-primary btn-block" onclick="BuscarEstudiantes();">Búscar</button>
                </div>
               </div>
               <div class="row">
                   <div class="col-md-12">
                   <div id="resultado_estudiantes" style="display:none">
                     <table id="tbl_estudiantes" class="table table-hover table-striped table-condesed" width="100%">
                           <thead>
                              <th>No</th>   
                              <th>Identidad</th>
                              <th>Nombre</th>
                              <th>Sede/Horario</th>
                              <th>Programa</th>
                              <th>Fecha Inscripcion</th>
                              <th>Périodo</th>
                              <th>Estado</th>
                              <th>Acción</th>
                           </thead>
                           <tbody>
                               
                           </tbody>
                       </table>
                   </div>
                   </div>
               </div>  
             

                </div>
                <div id="op3" class="tab-pane fade">
                <div class="row">
               <div class="col-md-4 col-xs-12">
                    <label for="identidad">Identidad:</label>
                    <input type="text" name="txtidentidadfolio" id="txtidentidadfolio" class="form-control"> 
               </div>
               <div class="col-md-2 col-xs-12" style="margin-top: 25px;">
                <button class="btn btn-primary btn-block" onclick="ListarMatriculas();">Búscar</button>
                </div>
               </div>
               <div class="row">
                   <div class="col-md-12">
                   <div id="resultado_estudiantes_matriculados" style="display:none">
                     <table id="tbl_estudiantes_matriculados" class="table table-hover table-striped table-condesed" width="100%">
                           <thead>
                              <th>No</th>   
                              <th>Identidad</th>
                              <th>Nombre</th>
                              <th>Sede/Horario</th>
                              <th>Programa</th>
                              <th>Fecha Inscripcion</th>
                              <th>Périodo</th>
                              <th>Estado</th>
                              <th>Acción</th>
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
  
  </div>
  </div>
  </div>


</div>
</div>

 <!--modal para editar el estado de la inscripción del estudiante -->
 <div class="modal fade" id="ModalEliminarCarga">
    <div class="modal-dialog" style="width:38vw">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><B>Eliminar Carga</B></h4>
            </div>
            <div class="modal-body">
            <form id="Cambiar-Horario" method="POST">
                <div class="row">
                    <input type="hidden" id="txtidcarga"    name="txtidcarga">     
                    <input type="hidden" id="txtidmodulo"   name="txtidmodulo">   
                    <input type="hidden" id="txtidcurso"    name="txtidcurso">   
                    <input type="hidden" id="txtidperiodo"  name="txtidperiodo">  
          
                    <section>
                        <p class="mensajeconfirm" id="mensajeconfirmacion" style="text-align:center"></p>
                    </section>
                </div>
        
            </div>    
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary"  onclick="EliminarCargarAcademica();">Aceptar</button>
            </div>
            </form>   
        </div>
        <!-- /.modal-content -->
    </div>
</div>
<!---Modal para eliminar estudiantes --->

<div class="modal fade" id="ModalEliminarInscripcion">
    <div class="modal-dialog" style="width:38vw">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><B>Eliminar Inscripción</B></h4>
            </div>
            <div class="modal-body">
            <form id="Eliminar-inscripcion" method="POST">
                <div class="row">
                    <input type="hidden" id="txtidestudiante"    name="txtidestudiante">     
               
                    <section>
                        <p class="mensajeconfirm" id="menestudiante" style="text-align:center"></p>
                    </section>
                </div>
        
            </div>    
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary"  onclick="EliminarnInscripcion();">Aceptar</button>
            </div>
            </form>   
        </div>
        <!-- /.modal-content -->
    </div>
</div>


<!--Modal eliminar matricula !-->
<div class="modal fade" id="ModalEliminarMattricula">
    <div class="modal-dialog" style="width:38vw">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><B>Eliminar Matricula</B></h4>
            </div>
            <div class="modal-body">
            <form id="Eliminar-matricula" method="POST">
                <div class="row">
                    <input type="hidden" id="txtid_inscripcion_matricula"    name="txtid_inscripcion_matricula">     
               
                    <section>
                        <p class="mensajeconfirm" id="menmatricula" style="text-align:center"></p>
                    </section>
                </div>
        
            </div>    
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary"  onclick="EliminarMatricula();">Aceptar</button>
            </div>
            </form>   
        </div>
        <!-- /.modal-content -->
    </div>
</div>

<script src="javascripts/gestionarcambios.js"></script>

