</style> 
   <div class="content-wrapper">
         <!--div para asignar modulos  a docentes-->
<section class="content">
   <div class="row">
        <div class="col-md-12 col-xs-12">
            <div class="box" style="padding-bottom:10px; padding-left: 10px; padding-right: 10px; padding-top: 10px;">

                <div class="row">
                    <div class="col-md-12 col-xs-12">
                        <div class="box-header">
                            <h1 class="box-title"><B>Administrar Cursos</B></h1>
                        </div>
                    </div>
                </div>

                <ul class="nav nav-tabs nav nav-pills">
                <li class="active"><a data-toggle="tab" href="#opt_c1" id="opcion_op1">Curso/Asignación módulos <i class="fa fa-files-o" style="font-size:24px"></i></a></li>
                <li><a data-toggle="tab" href="#opt_c2" id="opcion_op2">Cursos agrupados <i class="fa fa-address-card-o" style="font-size:24px"></i></a></li>
                <li><a data-toggle="tab" href="#opt_c3" id="opcion_op3">Périodos/Carga académica <i class="fa fa-calendar" style="font-size:24px"></i> </a></li>
                </ul>

              <div class="tab-content">
                <div id="opt_c1" class="tab-pane fade in active">
                <div clas="row">
               <div class="col-md-12 col-xs-12" style=" margin-top: 20px;">
                        
                           <span  class="help-block text-danger"> Para la gestión de carga académica, seleccione los parámetros para visualizar la consulta del plan de estudio asociado al curso que desea cargar modulos en los périodos correspondientes.
                         </span>
              </div>
              </div>
             <div class="row">
               <div class="col-md-2 col-xs-12">
                   <label for="lblsede">Sede: <span class="required">*</span></label>
                   <select name="sede" id="sede" class="form-control">
                   </select>
              </div>
             
                 <div class="col-md-4 col-xs-12">
                    <label for="lblprograma">Programa: <span class="required">*</span></label>
                    <select name="programa" id="programa" class="form-control" data-toggle="tooltip" title="Seleccione programa académico"></select>
                </div>
                
                <div class="col-md-2 col-xs-12">
                    <label for="lblprograma">Horario: <span class="required">*</span></label>
                    <select name="horario" id="horario" class="form-control" data-toggle="tooltip" title="Seleccione horario"></select>
                </div> 

                <div class="col-md-2 col-xs-12">
                    <label for="lblhorario">Curso: <span class="required">*</span></label>
                    <select name="curso" id="curso" class="form-control" data-toggle="tooltip" title="Seleccione curso">
                    </select>
                </div>

                <div class="col-md-2 col-xs-12">
                    <label for="lblhorario">Périodo inicio curso: <span class="required">*</span></label>
                    <select name="periodoinicio" id="periodoinicio" class="form-control" data-toggle="tooltip" title="Seleccione périodo">
                    </select>
                </div> 

            </div>
          
              <div class="row">
                        <input type="hidden" name="Pfechainicio" id="Pfechainicio">
                        <input type="hidden" name="Pfechafin"    id="Pfechafin">
                        <input type="hidden" name="dia_horario"  id="dia_horario">
              </div>
              <br>
              <div id="resultado" style="display:none;">
              <hr>
              <ul class="nav nav-tabs  nav-pills">
                <li class="active" data-toggle="tooltip" title="Plane de estudio"><a data-toggle="tab" href="#op1" id="opt_pensum">Plan de estudio <span class="badge" id="CantidadModulos"></span> </a> </li>
                <li data-toggle="tooltip" title="Lista de estudiantes"><a data-toggle="tab" href="#op3" id="opt_estudiantes">Estudiantes del Curso <span class="badge" id="CantidadEstudiantes"></span> </a></li>
                <li data-toggle="tooltip" title="Módulos programados en el curso"><a data-toggle="tab" href="#op2" id="opt_programados">Módulos Programados <span class="badge" id="CantidadProgramados"></span> </a></li>
                <li data-toggle="tooltip" title="Módulos por programar en el curso"><a data-toggle="tab" href="#op4" id="opt_porprogramar">Módulos por Programar <span class="badge" id="CantidadPorProgramar"></span></a></li>
              </ul>
              <br>
          <div class="tab-content">
            <div id="op1" class="tab-pane fade in active">
            <div class="row" id="res_pensum" style="display: none; overflow:scroll; height:600px;">   
                
              <div class="row">
                <div class="col-xs-12 col-md-12">
                  <div class="row">
                    <div class="col-xs-12 col-md-8">
                    <div class="box">
                                  <div class="box-body">
                                            <table id="tbl_modulo" class="table table-hover table-striped table-condesed" width="100%">
                                              <thead class="titulo">
                                              <th colspan="4"><center>PLAN DE ESTUDIO</center></th>
                                              <tr>
                                              <th>No</th>
                                              <th>Módulo</th>
                                              <th>Horas</th>
                                              <th>Versión</th>
                                              </tr>
                                              </thead> 
                                              <tbody>
                                            </tbody>
                                          </table>
                                    
                                          </div>
                                          <!-- /.box-body -->
                                      </div>

                    </div>
                    <div class="col-xs-12 col-md-4">
                    <div class="box">  
                    <div class="box-body">
                    <table class="table table-hover" id="matriculados_por_periodo">
                        <thead class="bg-primary">
                        <th colspan="4"><center>Matriculado por périodos</center></th>  
                        <tr>
                        <th>No</th>
                        <th>Périodo</th>
                        <th>Curso</th>
                        <th>Cantidad</th>
                      </tr>
                    </thead>
                    <tbody></tbody>
                
                    </table>
                    </div>
                    </div>
                    </div>
                  </div>
                </div>
              </div>
              </div>
              </div>

 <div id="op3" class="tab-pane fade">
     <div class="row" id="res_estudiantes" style="display: none; overflow:scroll; height:600px;">   

                    <div class="col-xs-12 col-md-12">
                        <div class="box">
                                                      <!-- /.box-header -->
                            <div class="box-body">
                                <table id="tbl_estudiante" class="table table-hover table-striped table-condesed" width="100%">
                                  <thead class="titulo">
                                  <th colspan="8"><center>ESTUDIANTES MATRICULADOS</center></th>
                                 <tr>
                                    <th>No</th>
                                    <th>Identidad</th>
                                    <th>Convenio</th>
                                    <th>Apellidos</th>
                                    <th>Nombre</th>
                                    <th>Email</th>
                                    <th>Curso</th>
                                    <th>Périodo Inicio</th>
                                    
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
        



        </div>
  </div>
  <div id="op2" class="tab-pane fade">
         <div class="row" id="res_programados" style="display: none; overflow:scroll; height:600px;">   

                    <div class="col-xs-12 col-md-12">
                        <div class="box">
                                                      <!-- /.box-header -->
                            <div class="box-body">
                                <table id="tbl_programados" class="table table-hover table-striped table-condesed" width="100%">
                                  <thead class="titulo">
                                  <th colspan="15"><center>MODULOS PROGRAMADOS</center></th>
                                 <tr>
                                    <th>No</th>
                                    <th>Périodo</th>
                                    <th>Curso</th>
                                    <th>Sede/Horario</th>
                                    <th>Módulo</th>
                                    <th>Docente</th>
                                    <th>Fecha Asignación</th>
                                    <th>Creado Por</th>
                                    <th>Estado</th>
                                    <th colspan="4" style="text-align:center; padding: 2px, 2px, 2px, 2px;">Opciones</th>
                                    
                                 </tr>
                                </thead> 
                                <tbody>
                              </tbody>
                    
                            </table>
                            </div>
                          </div>
                    </div>
         </div>
<br>
 <div class="row" id="res_carga_programada" style="display: none;">  
 <div class="container-fluid">
   <div class="row">
    <div class="col-md-12">
    <div class="row">
      <div class="col-md-7 col-xs-7">
       <div class="box">
        <div class="box-body">
     
                    <div class="modal-header bg-primary">
                      <h4 class="modal-title"><B>Opciones de Edición</B></h4>
                    </div>
                  


  <ul class="nav nav-tabs">
  <li class="active"><a data-toggle="tab" href="#opt1">Cambiar Docente</a></li>
  <li><a data-toggle="tab" href="#opt2">Cambiar Modulo</a></li>
</ul>

<div class="tab-content">

                        <div id="opt1" class="tab-pane fade in active">
                         <div class="modal-body">
                        <form id="CambiarDocente">
                            <div class="row">
                             <div class="col-md-12 col-xs-12">
                             <input type="hidden" name="Ddocente"           id="Ddocente">
                             <input type="hidden" name="Dcurso"             id="Dcurso">
                             <input type="hidden" name="Dprograma"          id="Dprograma">
                             <input type="hidden" name="Dmodulo"            id="Dmodulo">
                             <input type="hidden" name="Dperiodo"           id="Dperiodo">
                             <input type="hidden" name="Dcarga"             id="Dcarga">
                             <input type="hidden" name="Dperiodoversion"    id="Dperiodoversion">
                           </div>
                          </div>

                         <div class="row">
                         <div class="col-md-8 col-xs-12">
                         <label>Docente Programado:</label>
                         <input type="text" name="Dnombre_docente" id="Dnombre_docente" readonly="" class="form-control" data-toggle="tooltip" title="Docente programado">
                         </div>
                         <div class="col-md-4">
                         <label>Périodo:</label>
                         <input type="text" name="Dnombre_periodo" id="Dnombre_periodo" readonly="" class="form-control" data-toggle="tooltip" title="Périodo">
                         </div>
                         </div> 


                         <div class="row">
                         <div class="col-md-12 col-xs-12">
                         <label>Módulo Programado:</label>
                         <input type="text" name="Dnombre_modulo" id="Dnombre_modulo" readonly="" class="form-control" data-toggle="tooltip" title="Módulo Programado">
                         </div>
                         </div> 

                         <div class="row">
                         <div class="col-md-12 col-xs-12">
                         <label>Docente habilitados para el módulo:</label>
                         <select id="Cdocente" name="Cdocente" class="form-control" data-toggle="tooltip" title="Seleccione dcoente">
                           <option >Seleccione docente..</option>
                         </select>
                         </div>

                         </div> 

                        </form>
                    <div class="modal-footer">
                         <button type="button" class="btn btn-danger" onclick="CancelarCambiarCargar()">Cancelar</button>
                        <button type="button" class="btn btn-primary" id="btnCambiarDocente" onclick="CambiarDocente()">Guardar</button>
                    </div>
                </div>
               </div> 
             <!-- opcion cambiar modulo-->
         
            <div id="opt2" class="tab-pane fade">

                         <div class="modal-body">
                        <form id="CambiarModulo">
                            <div class="row">
                             <div class="col-md-12">
                             <input type="hidden" name="Mdocente"           id="Mdocente">
                             <input type="hidden" name="Mcurso"             id="Mcurso">
                             <input type="hidden" name="Msede"              id="Msede">
                             <input type="hidden" name="Mprograma"          id="Mprograma">
                             <input type="hidden" name="Mmodulo"            id="Mmodulo">
                             <input type="hidden" name="Mperiodo"           id="Mperiodo">
                             <input type="hidden" name="Mcarga"             id="Mcarga">
                             <input type="hidden" name="Mperiodoversion"    id="Mperiodoversion">
                           </div>
                          </div>

                         <div class="row">
                         <div class="col-md-8 col-xs-12">
                         <label>Docente Programado:</label>
                         <input type="text" name="Mnombre_docente" id="Mnombre_docente" readonly="" class="form-control" data-toggle="tooltip" title="Docente programado">
                         </div>
                         <div class="col-md-4 col-xs-12">
                         <label>Périodo:</label>
                         <input type="text" name="Mnombre_periodo" id="Mnombre_periodo" readonly="" class="form-control"data-toggle="tooltip" title="Périodo">
                         </div>
                         </div> 

                         <div class="row">
                         <div class="col-md-12 col-xs-12">
                         <label>Módulo Programado:</label>
                         <input type="text" name="Mnombre_modulo" id="Mnombre_modulo" readonly="" class="form-control" data-toggle="tooltip" title="Módulo programado">
                         </div>
                         </div> 

                         <div class="row">
                         <div class="col-md-12 col-xs-12">
                         <label>Módulo a cambiar :</label>
                         <select id="Cmodulo" name="Cmodulo" class="form-control" data-toggle="tooltip" title="Seleccione módulo">
                           <option value="">Seleccione docente..</option>
                         </select>
                         </div>

                         </div> 

                        </form>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" onclick="CancelarCambiarCargar()">Cancelar</button>
                        <button type="button" class="btn btn-primary" id="btnCambiarModulo" onclick="CambiarModulo()">Guardar</button>
                    </div>
                </div>
     
           </div>

             
            </div>
        </div>
    </div>
      </div>
      <div class="col-md-5 col-xs-5">
        <div class="box">
        <div class="box-body">
         <table class="table table-hover table-striped table-condesed" id="tbl_info_curso_edicion">
                              <thead>
                                <th class="bg-primary" colspan="3" style="text-align:center">Información del curso</th>
                                <tr>
                                <td>No Estudiantes</td>
                                <td>Fecha Creación</td>
                                <td>Périodo Inicio</td>
                                </tr>
                              </thead>      
                                <tbody>
                                </tbody>                               
                              </table>

      </div>


            <br> 
             <div class="box-body">
               <ul class="nav nav-tabs">
                    <li class="active"><a data-toggle="tab" href="#M1">Módulos programados</a></li>
                    <li><a data-toggle="tab" href="#M2">Módulos Habilitados</a></li>
                    <li><a data-toggle="tab" href="#M3">Docentes Habilitados</a></li>
                </ul>

                    <div class="tab-content">
                      <div id="M1" class="tab-pane fade in active">
                           <table class="table table-hover table-striped table-condesed table-xs" id="tbl_modulo_programado" >
                              <thead>
                                <th class="bg-primary" colspan="4" style="text-align:center">Historial carga académica</th>
                                <tr>
                                <td>No</td>
                                <td>Périodo</td>
                                <td>Curso</td>
                                <td>Módulo</td>
                                </tr> 
                                </thead>     
                                <tbody style="font-size: 10px;">
                                </tbody>                               
                              </table>
                      </div>
                      <div id="M2" class="tab-pane fade">
                           <table class="table table-hover table-striped table-condesed table-xs" id="tbl_modulo_habilitado" >
                              <thead>
                                <th class="bg-primary" colspan="3" style="text-align:center">Módulos Habilitados</th>
                                <tr>
                                <td>No</td>
                                <td>Modulo</td>
                                <td>Docente</td>
                                </tr> 
                                </thead>     
                                <tbody style="font-size: 10px;">
                                </tbody>                               
                              </table>
                      </div>

                      <div id="M3" class="tab-pane fade">
                           <table class="table table-hover table-striped table-condesed table-xs" id="tbl_docente_habilitado"  >
                              <thead>
                                <th class="bg-primary" colspan="3" style="text-align:center">Docentes Habilitados</th>
                                <tr>
                                <td>No</td>
                                <td>Modulo</td>
                                <td>Docente</td>
                                </tr> 
                                </thead>     
                                <tbody style="font-size: 10px;">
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

  <div id="op4" class="tab-pane fade">
               
 <div class="row" id="res_programar" style="overflow:scroll; height:600px;">   
  <div class="col-xs-12 col-md-12">
    <div class="row">
      <div class="col-xs-12 col-md-6">
      <div class="box">
                    <div class="box-body">
                    <div class="row">
                        <div class="col-md-12 col-xs-12">
                        <label>¿Qué módulos se han programados desde el périodo?</label>                     
                        <select name="periodoversion" id="periodoversion" class="form-control" data-toggle="tooltip" title="Seleccione périodo">
                        </select>
                        </div>
                     
                      </div><br>
                      <div class="row" id="div_modulos_vistos" style="display: none;">
                              <div class="col-md-12">
                              <table id="tbl_modulos_vistos" class="table table-hover table-striped table-condesed" width="100%">
                                 <thead class="titulo">
                                 <th colspan="4"><center>Módulos Programados</center></th>
                                 <tr>
                                 <th>No</th>
                                 <th>Modulo</th>
                                 <th>Horas</th>
                                 <th>Versión</th>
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
      <div class="col-xs-12 col-md-6">
      <div class="row" id="div_modulos_por_programar" style="display: none;">
      <div class="box">  
      <div class="box-body">
      <div class="col-md-12">
      <table id="tbl_modulos_por_programar" class="table table-hover table-striped table-condesed" width="100%">
      <thead class="bg-primary">
          <th colspan="5"><center>Módulos disponibles para asignar</center></th>  
          <tr>
          <th>No</th>
          <th>Módulo</th>
          <th>Versión</th>
          <th>Horas</th>
          <th>Acción</th>
         </tr>
      </thead>
      <tbody></tbody>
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

     
 
  <div class="container-fluid">
    <div class="row" id="res_asignar_carga" style="display:none">   
  
 <div class="row">
  <div class="col-xs-12 col-md-12">
      <div class="row"><br>
      <div class="col-xs-12 col-md-7">
         <div class="box">
            <div class="box-body">
               <div class="modal-header bg-primary">
                    <h4 class="modal-title"><B>Asignar Módulo a Docente</B></h4>
                    </div>
                    <div class="modal-body">
                        <form id="AsignarCarga">
                            <div class="row">
                             <div class="col-md-12">
                             <input type="hidden" name="idmodulo"     id="idmodulo">
                             <input type="hidden" name="idsede"       id="idsede">
                             <input type="hidden" name="idprograma"   id="idprograma">
                             <input type="hidden" name="idhorario"    id="idhorario">
                             <input type="hidden" name="idcurso"      id="idcurso">
                             <input type="hidden" name="idperiodo"    id="idperiodo">
           
                             <table class="table table-hover table-striped table-condesed">
                              <thead>
                                <th>Sede</th>
                                <th>Programa</th>
                                <th>Horario</th>
                                <th>Curso</th>
                              </thead>     
                                <tbody>
                                <td id="Nsede"      name="Nsede">Sede</td>
                                <td id="Nprograma"  name="Nprograma">Programa</td>
                                <td id="Nhorario"   name="Nhorario">Horario</td>
                                <td id="Ncurso"     name="Ncurso">Curso</td>
                                </tbody>                               
                              </table> 
                            </div>
                         </div>
                         <div class="row">
                         <div class="col-md-12 col-xs-12">
                         <label>Link grupo WhatSaap:</label>
                        <input type="text" name="link" id="link" readonly="" class="form-control" data-toggle="tooltip" title="Link WhatSaap">
                         </div>
                         </div>

                         <div class="row">
                         <div class="col-md-12 col-xs-12">
                         <label>Módulo a programar:</label>
                         <input type="text" name="nombre_modulo" id="nombre_modulo" readonly="" class="form-control" data-toggle="tooltip" title="Programa académico">
                         </div>
                         </div> 

                         <div class="row">
                         <div class="col-md-5 col-xs-12">
                         <label>Docente habilitados para el módulo:</label>
                         <select id="docente" name="docente" class="form-control" data-toggle="tooltip" title="Seleccione docente">
                           <option >Seleccione docente..</option>
                         </select>
                         </div>
                          <input type="hidden" name="idcarga"      id="idcarga">
                         <div class="col-md-2 col-xs-12">
                         <label>Périodo:</label>
                         <select id="periodo" name="periodo" class="form-control" data-toggle="tooltip" title="Seleccione périodo">
                           <option value="">seleccione.</option>
                         </select>
                         </div>

                         <div class="col-md-5 col-xs-12">
                         <label>Ambiente/Salón:</label>
                         <select id="ambiente" name="ambiente" class="form-control" data-toggle="tooltip" title="Seleccione ambiente">
                           <option value="">Seleccione tipo ambiente</option>
                         </select>
                         </div>
                       </div> 
                      </form>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-dismiss="modal" onclick="CancelarAsignarCargar()">Cancelar</button>
                        <button type="button" class="btn btn-primary" id="btnGuardarCarga" onclick="GuardarCarga()">Guardar</button>
                    </div>
                </div>
      </div>
  </div>
</div>
      <div class="col-xs-12 col-md-5">
        <div class="box">
            <div class="box-body">
            <ul class="nav nav-tabs">
                    <li class="active"><a data-toggle="tab" href="#opcion1">Estudiantes que han visto el modulo</a></li>
                    <li><a data-toggle="tab" href="#opcion2">Información del curso</a></li>
               </ul>

               <div class="tab-content">   
               <div id="opcion1" class="tab-pane fade in active">
               
                 <table class="table table-hover table-striped table-condesed" id="tbl_estudiante_cruzados">
                 <thead>
                 <th id="Vmodulo" class="bg-primary" colspan="3" style="text-align:center"></th>
                 <tr>
                   <th>Id</th>
                   <th>Identidad</th>
                   <th>Nombre</th>
               
                 </tr>
                 </thead>
                 <tbody>
                 </tbody>
                 <thead>
                   <td colspan="2">Total:</td>
                   <td id="totalcruzados"></td>
                 </thead>

                 </table>
               </div>
               <div id="opcion2" class="tab-pane fade in"> 
                             <table class="table table-hover table-striped table-condesed" id="tbl_info_curso">
                              <thead>
                                <th class="bg-primary" colspan="3" style="text-align:center">Información del curso</th>
                                <tr>
                                <td>No Estudiantes</td>
                                <td>Fecha Creación</td>
                                <td>Périodo Inicio</td>
                                </tr>
                             </thead>   
                                <tbody>
                                </tbody>                               
                              </table>
        
        

            <div class="box-body">
             
                             <table class="table table-hover table-striped table-condesed" id="tbl_info_analisis">
                              <thead>
                                <th class="bg bg-primary" colspan="3" style="text-align:center">Información del módulo</th>
                                <tr>
                                <td>No Estudiantes del curso:</td>
                                <td><span id="cantidad_analisis" ></span></td>
                                </tr>
                                <tr>
                                <td>No de estudiantes que <b>SI</b> han visto este módulo</td>
                                <td><span class="label label-danger" id="cantidad_visto"></span></td>
                                </tr>
                                <tr>
                                <td>No de estudiantes que <b>NO</b> han visto este módulo</td>
                                <td><span class="label label-success" id="cantidad_ver"></span></td>
                                </tr>
                             </thead>   
                                <tbody>
                                </tbody>                               
                              </table>
        
            </div>  
               <br> 
             <div class="box-body">
               <ul class="nav nav-tabs">
                    <li class="active"><a data-toggle="tab" href="#p1">Périodo Actual</a></li>
                    <li><a data-toggle="tab" href="#p3">Ambiente</a></li>
               </ul>

                    <div class="tab-content">
                      <div id="p1" class="tab-pane fade in active">
                           <table class="table table-hover table-striped table-condesed table-xs" id="tbl_carga_academica" >
                              <thead>
                                <th class="bg-primary" colspan="4" style="text-align:center">Historial carga académica</th>
                                <tr>
                                <td>No</td>
                                <td>Périodo</td>
                                <td>Horario</td>
                                <td>Curso</td>
                                </tr> 
                                </thead>     
                                <tbody style="font-size: 12px;">
                                </tbody>                               
                              </table>
                      </div>
                     <div id="p3" class="tab-pane fade">
                           <table class="table table-hover table-striped table-condesed table-xs" id="tbl_carga_ambientes" >
                              <thead>
                                <th class="bg-primary" colspan="5" style="text-align:center">Historial ambiente/salón</th>
                                <tr>
                                <td>No</td>
                                <td>Périodo</td>
                                <td>Salón</td>
                                <td>Curso</td>
                                <td>Horario</td>
                                
                                </tr> 
                                </thead>     
                                <tbody style="font-size: 12px;">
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
    </div>
 </div>     
 </div> 
 </div>



                </div>
                <div id="opt_c2" class="tab-pane fade">
                <div id="resultadocurso" style="display: none;">
                <table id="tbl_cursos_agrupados" class="table table-hover table-striped table-condesed" width="100%">
                                 <thead class="titulo">
                                
                                 <th>No</th>
                                 <th>Curso</th>
                                 <th>Programa</th>
                                 <th>Cantidad</th>
                                 <th>Sede/horario</th>
                                 </tr>
                                </thead> 
                                <tbody>
                              </tbody>
                            </table>
                 
              </div>
                 
                </div>
                <div id="opt_c3" class="tab-pane fade">
               <div class="row">

                <div class="col-md-4 col-xs-12">
                       <label for="periodo">Seleccione périodo:</label>
                         <select name="txtselectperiodocarga" id="txtselectperiodocarga" class="form-control">
                        </select>
                    </div>

                    <div class="col-md-2 col-xs-12" style="margin-top: 25px;">
                    <button class="btn btn-primary btn-block" onclick="ConsultaCargaAdemicaDocente();">Consultar</button>
                    </div>
               </div>

                <br>
                <div id="resultadocargaacademica" style="display: none;">
                <table id="tbl_cursos_carga_academica" class="table table-hover table-striped table-condesed" width="100%">
                                 <thead class="titulo">
                                
                                 <th>No</th>
                                 <th>Périodo</th>
                                 <th>Curso</th>
                                 <th>Módulo</th>                                
                                 <th>Sede/horario</th>
                                 <th>Docente</th>
                                 <th>Fecha asignación</th>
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
    </div>
 
 <br>
   <div class="col-md-12 >
            <table id="tbl_asistencia" class="table" style="display: none;">
                <thead>
                   <tr>
                      <th>Fecha</th>
                      <th>Periodo</th>   
                      <th>Curso</th>
                      <th>Modulo</th>
                       <th>Docente</th>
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


<!-- modal analisis del modulo seleccionado -->


<!-- /.eliminar carga academicas -->
<div class="modal fade" id="ModalEliminarCarga">
    <div class="modal-dialog" style="width:38vw">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><B>Eliminar carga académica</B></h4>
            </div>
            <div class="modal-body">
              <input type="hidden" name="Eidcarga"        id="Eidcarga">
              <input type="hidden" name="Enombre_periodo" id="Enombre_periodo">
              <input type="hidden" name="Eestado"         id="Eestado">
                <div class="row">
                    <section>
                        <p class="mensajeconfirma" style="text-align:center;">
                            ¿Está seguro de eliminar la carga académica?</p>
                    </section>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Cancelar</button>
                <button type="button" id="btn-confirm-ok" class="btn btn-primary" onclick="EliminarCarga();">OK</button>
            </div>
        </div>
    </div>
</div>

<!-- /.cerrar modulo-->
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
                            <p class="mensajeconfirm" style="text-align:center"><B>¿Está seguro de habilitar este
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

<!-- modal de record de modulos del curso-->
<div id="ModalRecordModulosCurso" class="modal fade" role="dialog">
  <div class="modal-dialog">
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header bg-primary">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Record de módulos</h4>
        <input type="hidden" name="Rcurso" id="Rcurso" value="">
      </div>

      <div class="row">
        <div class="col-md-12">
        <table class="table table-hover" id="tbl_record_modulo_curso">
          <thead>
            <th>No</th>
            <th>Indetidad</th>
            <th>Nombre Estudiante</th>
            <th>Périodo</th>            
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



  </section>
   <!-- <script src="javascripts/asignarmodulodocentes.js"></script> -->
   <script src="javascripts/gestionaradmcurso.js"></script>
  <script src="javascripts/gestionarasistencias.js"></script>