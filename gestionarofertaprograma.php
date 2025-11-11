<div class="content-wrapper">
     <section class="content">
     <div class="row">
        <div class="col-md-12 col-xs-12">
            <div class="box" style="padding-bottom:20px; padding-left: 10px; padding-right: 10px; padding-top: 10px;">

                <div class="row">
                    <div class="col-md-12 col-xs-12">
                        <div class="box-header">
                            <h1 class="box-title"><B>Crear Oferta de Programas Mensual</B></h1>
                        </div>
                        <div class="row">
                          <div class="col-md-12 col-xs-12">
                          <p class="help-block">
                          <b>Observación:</b> Para la programación de la oferta académica en los programas a seleccionar debe tener en cuenta con anterioridad crear los curso para el programa específico en el périodo que se va a  ofertar
                          </p>
                         </div>
                        </div>
                    </div>
                </div>
                <br>
             <div class="row">
             
                  <div class="col-md-2 col-xs-12">
                    <label for="lblDesde">Desde la fecha: <span class="required">*</span></label>
                    <input type="date" name="desde" id="desde" class="form-control" data-toggle="tooltip" title="Desde la fecha"/>
                    </div>

                    <div class="col-md-2 col-xs-12">
                    <label for="lblhasta">Hasta la fecha: <span class="required">*</span></label>
                    <input type="date" name="hasta" id="hasta" class="form-control" data-toggle="tooltip" title="Hasta la fecha"/>
                    </div>
                     <div class="col-md-2 col-xs-12">
                    <label for="lblperiodo">Asociado al périodo: <span class="required">*</span></label>
                    <select name="periodo" id="periodo" class="form-control" data-toggle="tooltip" title="Asocciado al périodo">
                    <option  value="">Seleccione..</option>
                    </select>
                    </div>
                     <div class="col-md-4 col-xs-12">
                    <label for="lblsede">Sede: <span class="required">*</span></label>
                    <select name="sede" id="sede" class="form-control" data-toggle="tooltip" title="Seleccioen sede">
                    <option  value="">Seleccione..</option>
                    </select>
                    </div>
                    <div class="col-md-2 col-xs-12" style="top: 25px;">
                     <button class="btn btn-block btn-primary" id="btn-guardar" data-toggle="tooltip" title="Click guardar" onclick="GuardarOferta();">Guardar</button>
                    </div>

                </div>     
                
                <div class="row">               
                   <div class="col-md-6 col-xs-12">
                    <label for="lblprograma">Programa: <span class="required">*</span></label>
                    <select name="programa" id="programa" class="form-control">
                    <option  value="">Seleccione..</option>
                    </select>
                    </div>
                    
                    <div class="col-md-4 col-xs-12">
                    <label for="lblhorario">Horario: <span class="required">*</span></label>
                    <select name="horario" id="horario" class="form-control">
                    <option  value="">Seleccione..</option>
                    </select>
                    </div>

                    <div class="col-md-2 col-xs-12">
                    <label for="lblcurso">Curso: <span class="required">*</span></label>
                    <select name="curso" id="curso" class="form-control" data-toggle="tooltip" title="Seleccione curso">
                    <option  value="">Seleccione..</option>
                    </select>
                    </div>
                   
   
            </div>
             </div>
        </div>
    </div>

 
            <div class="col-xs-12 col-md-12">
            <div class="box" style="padding-bottom:20px; padding-left: 20px; padding-right: 20px; padding-top: 10px;">
              <div class="box-header">
                        <h3 class="box-title"><strong>Listado de Ofertas Programadas</strong></h3>
                  

                    </div>
        
            <ul class="nav nav-tabs nav nav-pills">
                    <li class="active"><a data-toggle="tab" href="#op1">Ofertas Habilitadas  <i class="fa fa-bullhorn" style="font-size:24px"></i> <span class="badge" id="CantidadOfertas"></span></li></a> 
                    <li><a data-toggle="tab" href="#op2">Ofertas Deshabilitadas <i class="fa fa-close" style="font-size:24px"></i> <span class="badge" id="CantidadOfertaDeshabilitadas"></span></li></a> 
                    <li><a data-toggle="tab" href="#op3">Cursos por ofertar <i class="fa fa-edit" style="font-size:24px"></i> <span class="badge" id="CantidadPorOfertar"></span></li></a>
                    <li><a data-toggle="tab" href="#op4">Clonar ofertas en másivo <i class="fa fa-paste" style="font-size:24px"></i>  <span class="badge" id="CantidadOfertarClonar"></span></li></a>
                    <li><a data-toggle="tab" href="#op5">Comportamiento oferta <i class="fa fa-check-square" style="font-size:24px"></i> </li></a>
                </ul>           
           <div class="tab-content">
                  <div id="op1" class="tab-pane fade in active"><br>
                  <div class="row">

                  <div class="col-md-6 col-xs-12">
                    <label for="lblfiltrobuscar">Ingrese información de búsqueda <span class="required">*</span></label>
                   <input type="text" name="filtrobuscar" id="filtrobuscar" class="form-control  text-uppercase" data-toggle="tooltip" title="Ingrese información de busqueda">
                   </div>

                  <div class="col-md-4 col-xs-12">
                    <label for="lblfiltro">Filtrar ofertas del périodo: <span class="required">*</span></label>
                    <select name="filtroperiodo" id="filtroperiodo" class="form-control" data-toggle="tooltip" title="Seleccione periodo">
                    <option  value="">Seleccione..</option>
                    </select>
                    </div>

                    <div class="col-md-2 col-xs-12">
                        <div style="margin-top: 25px;">
                        <button id="btn_todas_las_ofertas" class="btn btn-primary btn-block">Ver todas las ofertas</button>                 
                    </div>
                    </div>
                  </div>
                  <br>

                  <table class="table table-responsive table-striped table-condesed table-sm" id="tbl_oferta" style="width:100%">

                  <thead class="titulo">
                        <tr>
                                    <th>No</th>
                                    <th>Desde</th>
                                    <th>Hasta</th>
                                    <th>Curso/Périodo</th>
                                    <th>Programa Académico</th>
                                    <th>Sede/Horario</th>
                                    <th>Estado</th>
                                    <th colspan="2">Acción</th>
                        </tr>
                    </thead>
                    <tbody class="buscar">
                    </tbody>
                  </table>



              </div>
             <div id="op2" class="tab-pane fade">
                <br>
                  <table class="table table-responsive table-striped table-condesed table-sm" id="tbl_ofertaDes" style="width:100%">
                        <thead class="titulo">
                        <tr>
                                    <th>No</th>
                                    <th>Desde</th>
                                    <th>Hasta</th>
                                    <th>Curso/Périodo</th>
                                    <th>Programa académico</th>
                                    <th>Sede/Horaio</th>
                                    <th>Estado</th>
                                    <th style="width: 10%;">Acción</th>
                        </tr>
                          </thead>
                          <tbody>
                          </tbody>
                  </table>
              </div>

                 <div id="op3" class="tab-pane fade">
                <div class="row">
                 <div class="col-md-12">
               
                 <input type="text" id="filtrar" name="filtrar" class="form-control" placeholder="Búscar curso  por ofertar...." autocomplete="off" autofocus="";>
                 </div>
                </div>
                 <table class="table table-responsive table-striped table-condesed table-sm" id="tbl_curso_por_ofertar">
                        <thead class="titulo">
                        <tr>
                                    <th>No</th>
                                    <th>Curso</th>
                                    <th>Périodo</th>
                                    <th>Programa</th>
                                    <th>Sede/Horario</th>
                                    <th>Link grupo WhatSaap</th>
                        </tr>
                          </thead>
                          <tbody class="buscar">
                          </tbody>
                  </table>
              </div>

              <div id="op4" class="tab-pane fade">
               <br>
               <div class="row">
                <div class="col-md-3 col-xs-12">
                    <label for="lblfiltro">Filtrar ofertas del périodo: <span class="required">*</span></label>
                    <select name="filtroperiodoclonacion" id="filtroperiodoclonacion" class="form-control" data-toggle="tooltip" title="Seleccione periodo">
                    <option  value="">Seleccione..</option>
                    </select>
                </div>
             
                <div class="col-md-2 col-xs-12">
                     <label for="lbldesdeclonacion">Desde la fecha:</label>
                     <input type="date" name="fechadesdeclonacion" id="fechadesdeclonacion" class="form-control" min="<?php $a=date("Y"); $m=date("m"); echo $a.'-'.$m.'-'.'01'; ?>" data-toggle="tooltip" title="Desde la fecha" >
                     </div>

                <div class="col-md-2 col-xs-12">
                     <input type="hidden" name="periodoFecha" id="periodoFecha">
                     <label for="lblhastaclonacion">Hasta la fecha:</label>
                     <input type="date" name="fechahastaclonacion" id="fechahastaclonacion" class="form-control"  min="<?php $a=date("Y"); $m=date("m"); echo $a.'-'.$m.'-'.'01'; ?>" data-toggle="tooltip" title="Hasta la fecha">
                </div>
              <input type="hidden" name="periodofechaclonacion" id="periodofechaclonacion">
                 <div class="col-md-2 col-xs-12">
                     <label for="lblperiodoclonacion">Clonar al périodo:</label>
                     <select name="periodoclonacion" id="periodoclonacion" class="form-control" data-toggle="tooltip" title="Périodo de inicio">
                      <option  value="">Seleccione..</option>
                     </select>
                </div>

                <div class="col-md-3 col-xs-12">
                <div style="margin-top: 25px;">
                        <button id="btn_clonar_masivo" class="btn btn-primary btn-block" onclick="ClonarOfertaMasiva();">Crear Clonación</button>                 
                    </div>
                
                </div>
      
               </div> 
                    <br>
                  <table class="table table-responsive table-striped table-condesed table-sm" id="tbl_oferta_clonacion" style="width:100%">
                        <thead class="titulo">
                        <tr>
                                    <th>No</th>
                                    <th>Desde</th>
                                    <th>Hasta</th>
                                    <th>Curso/Périodo</th>
                                    <th>Programa académico</th>
                                    <th>Sede/Horaio</th>
                                    <th colspan="5">Acción</th>
                        </tr>
                          </thead>
                          <tbody>
                          </tbody>
                  </table>
              </div>

              <div id="op5" class="tab-pane fade">
               <br>
               <div class="row">
                <div class="col-md-3 col-xs-12">
                    <label for="lblfiltro">Filtrar comportamiento ofertas del périodo: <span class="required">*</span></label>
                    <select name="filtroperiodocomportamiento" id="filtroperiodocomportamiento" class="form-control" data-toggle="tooltip" title="Seleccione periodo">
                    <option  value="">Seleccione..</option>
                    </select>
                </div>
       

                <div class="col-md-3 col-xs-12">
                <div >
                    <label for="totmatricula">Total Matriculas:</label><br>
                    <span id="TotalMatriculas" style="font-size:20px;color:red"></span>
                </div>
                
                </div>
      
               </div> 
                    <br>
                  <table class="table table-responsive table-striped table-condesed table-sm" id="tbl_comportamiento_oferta" style="width:100%">
                        <thead class="titulo">
                        <tr>
                                    <th>No</th>
                                    <th>Curso</th>
                                    <th>Périodo</th>
                                    <th>Programa académico</th>
                                    <th>Sede/Horario</th>
                                    <th>Estado/Curso</th>
                                    <th>No Matriculas</th>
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



           <div class="modal fade" id="modalconfirmar-estado-oferta">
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
                                <p class="mensajeconfirm" style="text-align:center"><B>¿Está seguro de cambiar el estado de la oferta?</B>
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
                <!-- /.modal-content -->
            </div>
        </div>


         <div class="modal fade" id="ModalClonarOferta">
            <div class="modal-dialog" style="width:38vw">
                <div class="modal-content">
                    <div class="modal-header bg-primary">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span></button>
                        <h4 class="modal-title"><B>Clonar Oferta</B></h4>
                    </div>
                    <div class="modal-body">
                      <input type="hidden"     name="Ccurso"      id="Ccurso">
                      <input type="hidden"     name="Csede"       id="Csede">
                      <input type="hidden"     name="Cprograma"   id="Cprograma">
                      <input type="hidden"     name="Chorario"    id="Chorario">
                      <input type="hidden"     name="Cidperiodo"  id="Cidperiodo">

                      <div class="row">
                        <div class="col-md-6">
                        <label for="lblcurso">Curso:</label>
                        <input type="text" name="CodigoCurso" id="CodigoCurso" class="form-control" readonly="" data-toggle="tooltip" title="Curso">
                      </div>
                      <div class="col-md-6">
                      <label for="lbHorario">Horario:</label>
                      <input type="text" name="Nhorario" id="Nhorario" class="form-control" readonly="" data-toggle="tooltip" title="Horario">
                      </div>
                      </div>

                      <div class="row">
                      <div class="col-md-12">
                      <label for="lblSede">Sede:</label>
                      <input type="text" name="Nsede" id="Nsede" class="form-control" readonly="" data-toggle="tooltip" title="Sede">
                      </div>
                      </div>

                      <div class="row">
                      <div class="col-md-12">
                      <label for="lblPrograma">Programa:</label>
                      <input type="text" name="Nprograma" id="Nprograma" class="form-control" readonly="" data-toggle="tooltip" title="Programa academico">
                      </div>
                      </div>

 
                     <div class="row">
                     <div class="col-md-6">
                     <label for="lblCDesde">Desde la fecha:</label>
                     <input type="date" name="Cdesde" id="Cdesde" class="form-control" min="<?php $a=date("Y"); $m=date("m"); echo $a.'-'.$m.'-'.'01'; ?>" data-toggle="tooltip" title="Desde la fecha" >
                     </div>

                     <div class="col-md-6">
                     <input type="hidden" name="periodoFecha" id="periodoFecha">
                     <label for="lblChasta">Hasta la fecha:</label>
                     <input type="date" name="Chasta" id="Chasta" class="form-control"  min="<?php $a=date("Y"); $m=date("m"); echo $a.'-'.$m.'-'.'01'; ?>" data-toggle="tooltip" title="Hasta la fecha">
                     </div>
                    </div>

                     <div class="row">
                     <div class="col-md-12">
                     <label for="lblCperiodo">Périodo de Inicio:</label>
                     <select name="Cperiodo" id="Cperiodo" class="form-control" data-toggle="tooltip" title="Périodo de inicio">
                      <option  value="">Seleccione..</option>
                     </select>
                     </div>
                    </div>
                    <div class="row" style="height:300px; overflow: scroll;">
                    <div class="col-md-12">
                    <label for="lblChistoria">Historial ofertas clonadas:</label>
                    <table class="table table-responsive table-striped table-condesed table-sm" id="tbl_oferta_por_curso">
                        <thead class="titulo">
                        <tr>
                                    <th>No</th>
                                    <th>Périodo</th>
                                    <th>Curso</th>
                                    <th>Programa</th>
                                    <th>Estado</th>
                                 
                        </tr>
                          </thead>
                          <tbody >
                          </tbody>
                  </table>

                    </div>
                    </div>


                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Cancelar</button>
                        <button type="button" id="confirmar-ok" class="btn btn-primary" onclick="ClonarOferta();">Guardar</button>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
        </div>


 
    </section>
</div>

<!-- Modal para el manual de asignar menu>perfiles-->

<!--<script type="text/javascript">
$("#desde").datetimepicker({
    format: 'YYYY-MM-DD',
    autoclose: true,
});
</script>

<script type="text/javascript">
$("#hasta").datetimepicker({
    format: 'YYYY-MM-DD',
    autoclose: true,
});
</script>

<script type="text/javascript">
   $(function () {
       $('#desde').datetimepicker();
       $('#hasta').datetimepicker({
           useCurrent: false, //Important! See issue #1075
         
   });
       $("#desde").on("dp.change", function (e) {
           $('#hasta').data("DateTimePicker").minDate(e.date);
       });
       $("#desde").on("dp.change", function (e) {
           $('#hasta').data("DateTimePicker").maxDate(e.date);
       });
   });
</script>-->

 
<script src="javascripts/gestionarofertaprograma.js"></script>