<div class="content-wrapper">
  <div class="content">

  <div class="row">
        <div class="col-md-12 col-xs-12">
            <div class="box" style="padding-bottom:20px; padding-left: 10px; padding-right: 10px; padding-top: 10px;">
                <div class="row">
                    <div class="col-md-12 col-xs-12">
                        <div class="box-header">
                            <h1 class="box-title"><B>Administrar Estudiantes</B></h1>
                        </div>
                    </div>
                </div>
     <div class="row">
 <div class="col-md-12 col-xs-12">
     <ul class="nav nav-pills">
     <li class="active"><a data-toggle="tab" href="#home">Búscar Estudiantes</span> </a></li>
     <li><a data-toggle="tab"  id="op1" href="#menu1">Cursos Agrupados</a></li>
   </ul>

<div class="tab-content">
 <div id="home" class="tab-pane fade in active">
     <div class="row">
      <div class="col-md-12"><br>
        <label>Administrar Estudiantes</label>
          <p class="help-block">
           Digite identidad, nombre o apellido de estudiante a búscar
          </p>
        </div>
      </div>
      <div class="row">
      <div class="col-md-12">
      <input type="text" id="buscarMatricula" name="buscarMatricula" class="form-control" placeholder="Buscar Estudiantes...." autocomplete="off" autofocus="" data-toggle="tooltip" title="Ingrese información de búsqueda" onkeyup="BusquedaMatricula()";>
      </div>
  </div>


</div>
 <div id="menu1" class="tab-pane fade"> 
    <div class="row">
      <div class="col-md-12">
        <label>Búscar inscripciónes</label>
          <p class="help-block">
           Digite nombre del estudiante a búscar, esta lista contiene los últimos diéz estudiantes inscritos 
          </p>
      <div class="input-group">
      <input type="text" id="filtrar" name="filtrar" class="form-control" placeholder="Búscar Estudiantes...." autocomplete="off" autofocus="";>
       <div class="input-group-btn">
         <button type="button"  class="btn btn-primary"> <i class="fa fa-sharh aria-hidden=true" ></i></button>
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
<div class="row"> 
<div class="col-md-12 col-xs-12">
 <div  id="resultado" style="display: none;">
</div>
</div>
</div>


<div id="cambiarcurso" style="display: none;">
<div class="box" style="padding-bottom:20px; padding-left: 10px; padding-right: 10px; padding-top: 10px;">
<ul class="nav nav-pills">
  <li class="active"><a data-toggle="pill" href="#m1">Cambiar estudiante de curso <i class=" 	fa fa-repeat" style="font-size:24px"></i> </a></li>
  <li><a data-toggle="pill" href="#m2">Matricular módulos adicionales <i class="fa fa-clipboard" style="font-size:24px"></i></a></li>
  <li><a data-toggle="pill" href="#m2">Cambiar de programa    <i class="fa fa-address-card-o" style="font-size:24px"></i></a></li>

</ul>

<div class="tab-content">
  <div id="m1" class="tab-pane fade in active">
  <div class="row">
  <div class="col-xs-12 col-md-12">
      <div class="row"><br>
      <div class="col-xs-12 col-md-8">
         <div class="box">
            <div class="box-body">
               <div class="modal-header bg-primary">
                    <h4 class="modal-title"><B>Cambiar  Curso</B></h4>
                    </div>
                    <div class="modal-body">
                     <div class="row"> 
                  
                      <input type="hidden" name="txtidinscripcion"      id="txtidinscripcion">
                      <input type="hidden" name="txtcursocambio"        id="txtcursocambio">
                      <input type="hidden" name="txtperiodocambio"      id="txtperiodocambio">
                      <input type="hidden" name="txtsedecambio"         id="txtsedecambio">
                       <input type="hidden" name="txtprogramacambio"    id="txtprogramacambio">
                       <input type="hidden" name="txthorariocambio"     id="txthorariocambio">
              
                      <div class="input-item col-md-4 col-xs-12">
                      <label for="identidad">Identidad:</label>
                      <span  class="form-control input-sm" id="txtidentidad" style="background-color: #ffcc;" ></span>                         
                      </div>

                      <div class="input-item col-md-8 col-xs-12">
                      <label for="nombre">Nombre estudiante:</label>
                      <span  class="form-control input-sm" id="txtnombre" style="background-color: #ffcc;" ></span>                         
                      </div>

                      <div class="input-item col-md-4 col-xs-12">
                      <label for="horario">Sede/Horario/Dia:</label>
                      <span  class="form-control input-sm" id="txthorario" style="background-color: #ffcc;" ></span>                         
                      </div>

                      <div class="input-item col-md-8 col-xs-12">
                      <label for="programa">Programa:</label>
                      <span  class="form-control input-sm" id="txtprograma" style="background-color: #ffcc;" ></span>                         
                      </div>

                      <div class="input-item col-md-4 col-xs-12">
                      <label for="convenio">Convenio:</label>
                      <span  class="form-control input-sm" id="txtconvenio" style="background-color: #ffcc;" ></span>                         
                      </div>

                      <div class="input-item col-md-4 col-xs-12">
                      <label for="curso">Curso actual:</label>
                      <span  class="form-control input-sm" id="txtcurso" style="background-color: #ffcc;" ></span>                         
                      </div>
                      <div class="input-item col-md-4 col-xs-12">
                      <label for="periodo">Périodo de inicio del curso:</label>
                      <span  class="form-control input-sm" id="txtperiodo" style="background-color: #ffcc;" ></span>                         
                      </div>

                      <div class="input-item col-md-4 col-xs-12">
                      <label for="periodo">Périodo del cambio de horario:</label>
                      <select name="Selectperiodocambio"  id="Selectperiodocambio" class="form-control">
                      </select>
                      </div>

                      <div class="input-item col-md-4 col-xs-12" style="margin-top:25px;">
                          <button class="btn btn-primary" onclick="Vercursos()"> <i class="fa fa-check-square-o"> </i> Ver Cursos</button>
                      </div>
                      <div class="input-item col-md-12 col-xs-12">
                                          
                    <div id="tabla_cursos" style="display: none;">
                      <div class="input-item col-md-12 col-xs-12">
                      <label for="curso">Seleccione el curso :</label>
                      </div>

                    <ul class="nav nav-tabs">
                      <li class="active"><a data-toggle="tab" href="#vista1">Cursos en otros horarios</a></li>
                      <li><a data-toggle="tab" href="#vista2">Cursos en el mismo horario</a></li>
                    </ul>

                    <div class="tab-content">
                      <div id="vista1" class="tab-pane fade in active">
                    
                      <table class="table table-hover table-striped table-condesed table-xs" id="tblcursos_otros_horario">
                              <thead class="bg-primary">
                                <td>No</td>
                                <td>Curso</td>
                                <td>Periodo</td>
                                <td>Módulo</td>
                                <td>Sede/Horario</td>
                                <td>Accion</td>
                              
                                </tr>
                             </thead>   
                                <tbody>
                                </tbody>                               
                              </table>
                      </div>
                      <div id="vista2" class="tab-pane fade">
                      <table class="table table-hover table-striped table-condesed table-xs" id="tblcursos_mismo_horario">
                              <thead class="bg-primary">
                                <td>No</td>
                                <td>Curso</td>
                                <td>Periodo</td>
                                <td>Módulo</td>
                                <td>Sede/Horario</td>
                                <td>Accion</td>
                              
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
                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary" data-dismiss="modal" onclick="Regresar()">Regresar</button>
                    </div>
                </div>
      </div>
  </div>
</div>
      <div class="col-xs-12 col-md-4">
        <div class="box">
      
             <div class="box-body">
               <ul class="nav nav-tabs">
                    <li class="active"><a data-toggle="tab" href="#p1">Módulos Vistos</a></li>
                    <li><a data-toggle="tab" href="#p2">Módulos por ver</a></li>
                    <li><a data-toggle="tab" href="#p3">Plan de estudio</a></li>
               </ul>

                    <div class="tab-content">
                
                      <div id="p1" class="tab-pane fade in active">
                           <table class="table table-hover table-striped table-condesed table-xs" id="tbl_modulos_vistos" >
                              <thead>
                                <th class="bg-primary" colspan="4" style="text-align:center" id="Hmodulo_visto"></th>
                                <tr>
                                <td>No</td>
                                <td>Périodo</td>
                                <td>Módulo</td>
                                 </tr> 
                                </thead>     
                                <tbody style="font-size: 12px;">
                                </tbody>                               
                              </table>
                      </div>
                      <div id="p2" class="tab-pane fade">
                           <table class="table table-hover table-striped table-condesed table-xs" id="tbl_modulos_por_ver" >
                              <thead>
                              <th class="bg-primary" colspan="4" style="text-align:center" id="Hmodulo_por_ver"></th>
                                <tr>
                                <td>No</td>
                                <td>Módulo</td>
                                <td>Horas</td>
                                </tr> 
                                </thead>     
                                <tbody style="font-size: 12px;">
                                </tbody>  
                                <tfoot>
                                  <td colspan="2">Total</td>
                                  <td id="totalhver"></td>
                                </tfoot>                              
                              </table>
                      </div>
                      <div id="p3" class="tab-pane fade">
                           <table class="table table-hover table-striped table-condesed table-xs" id="tbl_plan_estudio" >
                              <thead>
                                <th class="bg-primary" colspan="4" style="text-align:center" id="Hmodulo_plan"></th>
                                <tr>
                                <td>No</td>
                                <td>Módulo</td>
                                <td>Horas</td>
                                 </tr> 
                                </thead>     
                                <tbody style="font-size: 12px;">
                                </tbody>    
                                <tfoot>
                                  <td colspan="2">Total</td>
                                  <td id="totalhplan"></td>
                                </tfoot>                           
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
<div id="m2" class="tab-pane fade">
<div class="row">
  <div class="col-xs-12 col-md-12">
      <div class="row"><br>
      <div class="col-xs-12 col-md-8">
         <div class="box">
            <div class="box-body">
               <div class="modal-header">
                    <h4 class="modal-title"><B>Matricular Módulo Adicional</B></h4>
                    </div>
                    <div class="modal-body">
                     <div class="row"> 
                  
                      <input type="hidden" name="idinscripcion"      id="idinscripcion">
                      <input type="hidden" name="idprograma"         id="idprograma">
                      <input type="hidden" name="idcurso"            id="idcurso">
                      <input type="hidden" name="idhorario"          id="idhorario">
                     
              
                      <div class="input-item col-md-4 col-xs-12">
                      <label for="identidad">Identidad:</label>
                      <span  class="form-control input-sm" id="midentidad" style="background-color: #ffcc;" ></span>                         
                      </div>

                      <div class="input-item col-md-8 col-xs-12">
                      <label for="nombre">Nombre estudiante:</label>
                      <span  class="form-control input-sm" id="mnombre" style="background-color: #ffcc;" ></span>                         
                      </div>

                      <div class="input-item col-md-4 col-xs-12">
                      <label for="horario">Sede/Horario/Dia:</label>
                      <span  class="form-control input-sm" id="mhorario" style="background-color: #ffcc;" ></span>                         
                      </div>

                      <div class="input-item col-md-8 col-xs-12">
                      <label for="programa">Programa:</label>
                      <span  class="form-control input-sm" id="mprograma" style="background-color: #ffcc;" ></span>                         
                      </div>

                      <div class="input-item col-md-4 col-xs-12">
                      <label for="convenio">Convenio:</label>
                      <span  class="form-control input-sm" id="mconvenio" style="background-color: #ffcc;" ></span>                         
                      </div>

                      <div class="input-item col-md-4 col-xs-12">
                      <label for="curso">Curso actual:</label>
                      <span  class="form-control input-sm" id="mcurso" style="background-color: #ffcc;" ></span>                         
                      </div>
                      <div class="input-item col-md-4 col-xs-12">
                      <label for="periodo">Périodo de inicio del curso:</label>
                      <span  class="form-control input-sm" id="mperiodo" style="background-color: #ffcc;" ></span>                         
                      </div>

                      <div class="input-item col-md-4 col-xs-12">
                      <label for="periodo">Périodo matricula de módulo:</label>
                      <select name="Selectperiodomatricula"  id="Selectperiodomatricula" class="form-control">
                      </select>
                      </div>

                      <div class="input-item col-md-4 col-xs-12" style="margin-top:25px;">
                          <button class="btn btn-primary" onclick="Vercursos()"> <i class="fa fa-files-o"> </i> Buscar módulos</button>
                      </div>
                      <div class="input-item col-md-12 col-xs-12">
                                          
                    <div id="tabla_cursos" style="display: none;">
                      <div class="input-item col-md-12 col-xs-12">
                      <label for="curso">Seleccione el curso :</label>
                      </div>

                    <ul class="nav nav-tabs">
                      <li class="active"><a data-toggle="tab" href="#vista1">Cursos en otros horarios</a></li>
                      <li><a data-toggle="tab" href="#vista2">Cursos en el mismo horario</a></li>
                    </ul>

                    <div class="tab-content">
                      <div id="vista1" class="tab-pane fade in active">
                    
                      <table class="table table-hover table-striped table-condesed table-xs" id="tblcursos_otros_horario">
                              <thead class="bg-primary">
                                <td>No</td>
                                <td>Curso</td>
                                <td>Periodo</td>
                                <td>Módulo</td>
                                <td>Sede/Horario</td>
                                <td>Accion</td>
                              
                                </tr>
                             </thead>   
                                <tbody>
                                </tbody>                               
                              </table>
                      </div>
                      <div id="vista2" class="tab-pane fade">
                      <table class="table table-hover table-striped table-condesed table-xs" id="tblcursos_mismo_horario">
                              <thead class="bg-primary">
                                <td>No</td>
                                <td>Curso</td>
                                <td>Periodo</td>
                                <td>Módulo</td>
                                <td>Sede/Horario</td>
                                <td>Accion</td>
                              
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
                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary" data-dismiss="modal" onclick="Regresar()">Regresar</button>
                    </div>
                </div>
      </div>
  </div>
</div>
      <div class="col-xs-12 col-md-4">
        <div class="box">
      
             <div class="box-body">
               <ul class="nav nav-tabs">
                    <li class="active"><a data-toggle="tab" href="#opt1">Módulos Vistos</a></li>
                    <li><a data-toggle="tab" href="#opt2">Módulos por ver</a></li>
                    <li><a data-toggle="tab" href="#opt3">Plan de estudio</a></li>
               </ul>

                    <div class="tab-content">
                
                      <div id="opt1" class="tab-pane fade in active">
                           <table class="table table-hover table-striped table-condesed table-xs" id="tbl_modulos_vistos_matricula" >
                              <thead>
                                <th class="bg-primary" colspan="4" style="text-align:center" id="Hmodulo_vistom"></th>
                                <tr>
                                <td>No</td>
                                <td>Périodo</td>
                                <td>Módulo</td>
                                 </tr> 
                                </thead>     
                                <tbody style="font-size: 12px;">
                                </tbody>                               
                              </table>
                      </div>
                      <div id="opt2" class="tab-pane fade">
                           <table class="table table-hover table-striped table-condesed table-xs" id="tbl_modulos_por_ver_matricula" >
                              <thead>
                              <th class="bg-primary" colspan="4" style="text-align:center" id="Hmodulo_por_verm"></th>
                                <tr>
                                <td>No</td>
                                <td>Módulo</td>
                                <td>Horas</td>
                                </tr> 
                                </thead>     
                                <tbody style="font-size: 12px;">
                                </tbody>  
                                <tfoot>
                                  <td colspan="2">Total</td>
                                  <td id="totalhverm"></td>
                                </tfoot>                              
                              </table>
                      </div>
                      <div id="opt3" class="tab-pane fade">
                           <table class="table table-hover table-striped table-condesed table-xs" id="tbl_plan_estudio_matricula" >
                              <thead>
                                <th class="bg-primary" colspan="4" style="text-align:center" id="Hmodulo_planm"></th>
                                <tr>
                                <td>No</td>
                                <td>Módulo</td>
                                <td>Horas</td>
                                 </tr> 
                                </thead>     
                                <tbody style="font-size: 12px;">
                                </tbody>    
                                <tfoot>
                                  <td colspan="2">Total</td>
                                  <td id="totalhplanm"></td>
                                </tfoot>                           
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
 </div>
</div>
 <!--modal para editar el estado de la inscripción del estudiante -->
<div class="modal fade" id="ModalCambiarHorario">
    <div class="modal-dialog" style="width:38vw">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><B>Cambiar de Curso</B></h4>
            </div>
            <div class="modal-body">
            <form id="Cambiar-Horario" method="POST">
                <div class="row">
                  <input type="hidden" name="txtestudiante"   id="txtestudiante">
                  <input type="hidden" name="txtcodigocurso"  id="txtcodigocurso">
                  <input type="hidden" name="txtmodulo"       id="txtmodulo">
                  
                    <section>
                        <p class="mensajeconfirm" style="text-align:center"><B>¿Desea realizar el cambio de curso?</B></p>
                    </section>
                </div>
        
            </div>    
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary"  onclick="CambiarCurso();">Aceptar</button>
            </div>
            </form>   
        </div>
        <!-- /.modal-content -->
    </div>
</div>
</div>



<script src="javascripts/gestionaramdestudiantes.js"></script>

<!--<script src="https://raw.githack.com/eKoopmans/html2pdf/master/dist/html2pdf.bundle.js"></script>-->
