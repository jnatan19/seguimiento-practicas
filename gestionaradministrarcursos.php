<div class="content-wrapper">
   <div class="col-md-12">
      <br>
        <div class="row">
            <div class="col-md-12">
                <h4>Gestionar Administración de cursos</h4>
            </div>
        </div>
        <div id="DivResultadoBusqueda">
            <ul class="nav nav-tabs">
                <li class="active"><a data-toggle="tab" href="#c1">Cursos</a></li>
                <li><a data-toggle="tab" href="#c2">Carga Académica</a></li>
                <li><a data-toggle="tab" href="#c3">Estudiantes Matriculado en Curso</a></li>
                <li><a data-toggle="tab" href="#c4">Estudiantes por Matricular</a></li>
            </ul>

         <div class="tab-content">
             <div id="c1" class="tab-pane fade in active">
                <div class="box-body">
                    <div class="well well-sm">
                        <div class="row">
                            <div class="col-md-12">
                                <label><b>Gestionar Cursos</b></label>
                                  <p class="help-block">
                                    Dígite cualquiera de la siguiente información, código del curso, nombre del programa, nombre de la sede 
                                </p>
                            </div>
                         </div>
                        <div class="row">
                            <div class="col-md-12">
                  
                                    <input type="text" id="buscar" name="buscar" class="form-control" autofocus="" 
                                        placeholder="Buscar cursos...." autocomplete="OFF" onkeyup="BusquedaCursos()" ;>
                                 
                  
                            </div>
                          
                        </div>
                     </div>
                    </div>
              <div class="col-md-12" id="resultadocurso">
              </div>
             </div>
                <div id="c2" class="tab-pane fade">
                    <div class="box-body">
                       <div class="well well-sm">
                        <div class="row">
                            <div class="col-md-12">
                                <label><b>Búscar Curso</b></label>
                                 <p class="help-block">
                                    Digite cualquiera de la siguiente información de búsqueda, código del curso, nombre del programa, nombre del módulo, nombre del docente
                                </p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="input-group">
                                    <input type="text" id="buscarCarga" name="buscarCarga" class="form-control"
                                        placeholder="Buscar cursos...." autocomplete="OFF" autofocus="" 
                                        onkeyup="BusquedaCargaAcademica()" ;>
                                    <div class="input-group-btn">
                                        <button class="btn btn-primary">
                                            <i class="glyphicon glyphicon-search"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                </div>
            </div>
                    <div class="col-md-12" id="resultadocarga">



                    </div>
                </div>


                <div id="c3" class="tab-pane fade">
                    <div class="box-body">
                    <div class="well well-sm">
                        <div class="row">
                            <div class="col-md-12">
                                <label><b>Búscar Estudiantes</b></label>
                                    <p class="help-block">
                                    Dígite cualquiera de la siguiente información de búsqueda, nombre, apellidos, número de identidad
                                </p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="input-group">
                                    <input type="text" id="buscarMatriculadosCurso" name="buscarMatriculadosCurso" class="form-control"
                                        placeholder="Buscar estudiantes en cursos..." autocomplete="OFF"
                                        onkeyup="BusquedaMatriculadosCurso()" ;>
                                    <div class="input-group-btn">
                                        <button class="btn btn-primary">
                                            <i class="glyphicon glyphicon-search"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                </div>
            </div>
                    <div class="col-md-12" id="resultadoMatriculadocurso">
                    </div>
                </div>



             <div id="c4" class="tab-pane fade">
              <div id="DivEstudiantePorMatricular"> 
               <div class="well well-sm">
                <div class="box-body table-responsive ">
                     <div class="row">
                            <div class="col-md-12">
                              <p class="help-block">
                                La siguiente consulta visualiza los estudiantes que se encuentra  disponibles para ser matriculados  a un curso con modulo y docente asignado 
                               </p>
                            </div>
                        </div>
                <div class="row">
                <div class="col-md-12">
                    <label>Filtrar Nombres</label>
                    <input type="text" name="fitrarPorMatricular" id="fitrarPorMatricular" placeholder="Filtrar..." class="form-control">
                </div>

            </div>
              <br>
                <table class="table table-hover table-striped table-condesed" id="tbl_estudiantes_por_matricular_curso">
                    <thead class="titulo">
                        <tr>
                            <th>No.</th>
                            <th>Identidad</th>
                            <th>Nombre Completo</th>
                            <th>Programa</th>
                            <th>Horario</th>
                            <th>Sede</th>
                            <th>Estado</th>
                            <th>Acción</th>
                         </tr>
                    </thead>
                    <tbody class="buscar">
                    </tbody>
                  </table>
                 </div>
               </div>
           </div>
         
           <!--div ventana carga la informacion del estudiante a matricular en un nuevo curso segunda forma -->
            <div id="DivVentanaEstudiantePorMatricularV2" style="display: none">
            <input type="hidden" name="Id_NombreCompleto"        id="Id_NombreCompleto">
            <input type="hidden" name="Id_programaV2"            id="Id_programaV2">
            <input type="hidden" name="Id_horarioV2"             id="Id_horarioV2">
            <input type="hidden" name="Id_sedeV2"                id="Id_sedeV2">
            <input type="hidden" name="TId_matriculaV2"          id="TId_matriculaV2">
            <input type="hidden" name="TId_inscripcionV2"        id="TId_inscripcionV2">
            <input type="hidden" name="TCodigoCurso"             id="TCodigoCurso">
           
            
            
            
            <br>
            <div class="well well-sm">
                <div class="row">
                <div class="col-md-3">
                    <label>Nombre Estudiante:</label>
                    <div id="TnombreV2"></div>
                </div>
                <div class="col-md-2">
                    <label>Horario:</label>
                    <div id="ThorarioV2"></div>
                </div>
                <div class="col-md-2">
                    <label>Sede:</label>
                    <div id="TsedeV2"></div>
                </div>
                <div class="col-md-3">
                    <label>Programa Académico:</label>
                    <div id="TprogramaV2"></div>
                </div>
                <div class="col-md-2">
                    <button style="height:50px;" id="btn-atras" class="btn btn-block btn-sm btn-primary pull-center"
                        title="Regresar listado de cursos" onclick="VolverEstudiantesPorMatricular();">
                        <i class="glyphicon glyphicon-arrow-left"></i> Regresar
                    </button>
                </div>
            </div>
            </div>

            <div class="well well-sm">
             <div class="row">
                 <div class="col-md-12">
                   <div id="tbl_cursos_v2">
                     <table class="table table-hover table-striped table-condesed" id="tbl_listado_curso_disponibhle">
                        <thead class="titulo">
                            <tr>
                                <th>No</th>
                                <th>Curso</th>
                                <th>Horario</th>
                                <th>Sede</th>
                                <th style="width: 100px;">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="buscar">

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
    <div class="col-md-12">
        <div id="DivEstudianteMatriculados" style="display:none">
            <input type="hidden" name="IdCursoMatricula" id="IdCursoMatricula">
            <input type="hidden" name="IdprogramaMatricula" id="IdprogramaMatricula">
            <input type="hidden" name="IdHorario" id="IdHorario">
            <input type="hidden" name="IdSede" id="IdSede">
            <div class="row">
                <div class="col-md-12">
                    <div class="well well-sm text-center">Matricular estudiantes en el curso <strong><span
                                id="Mcurso"></span></strong> del programa <strong> <span id="Mprograma"></span></strong>
                        verifique si el estudiante se encuentra matriculado en el curso</div>

                </div>
            </div>
            <div class="well well-sm">
                <div class="row">
                <div class="col-md-2">
                    <label>Curso:</label>
                    <div id="Tcurso"></div>
                </div>
                <div class="col-md-2">
                    <label>Horario:</label>
                    <div id="Thorario"></div>
                </div>
                <div class="col-md-2">
                    <label>Sede:</label>
                    <div id="Tsede"></div>
                </div>
                <div class="col-md-4">
                    <label>Programa Académico:</label>
                    <div id="Tprograma"></div>
                </div>
                <div class="col-md-2" >
                    <button style="height: 50px;" id="btn-atras" class="btn btn-block btn-sm btn-info pull-center"
                        title="Regresar listado de cursos" onclick="Volver();">
                        <i class="glyphicon glyphicon-arrow-left"></i> Regresar
                    </button>
                </div>
            </div>
        </div>
            <div class="row">
                <div class="col-md-12">
                    <label>Filtrar Nombres</label>
                    <input type="text" name="fitrarNombres" id="filtrarNombres" placeholder="Filtrar..." class="form-control">
                </div>
            </div>
            <br>
            <div class="row">
                <div class="col-md-12">
                    <table class="table table-hover table-striped table-condesed" id="tbl_ConsultaMatriculado">
                        <thead class="titulo">
                            <tr>
                                <th>Identidad</th>
                                <th>Programa</th>
                                <th>Horario</th>
                                <th>Sede</th>
                                <th>Nombre Completo</th>
                                <th>Registro</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="buscar">

                        </tbody>

                    </table>

                </div>
            </div>
        </div>
    </div>


    <div class="col-md-12">
        <!-- Madal ver modulo programados del estudiantes seleccionado estudiantes matriculados -->
<div id="DivInfoAcademicaEstudiante" style="display: none">
           <div class="row">
                <div class="col-md-12">
                    <div class="well well-sm text-center"><strong>INFORMACION ACADEMICA</strong></div>
            </div>
        </div>
            <div class="well well-sm">
                <div class="row">
                <div class="col-md-2">
                    <label>Identidad:</label>
                    <div id="InfoIdentidad"></div>
                </div>
                <div class="col-md-3">
                    <label>Nombre:</label>
                    <div id="InfoNombre"></div>
                </div>
                <div class="col-md-2">
                    <label>Sede:</label>
                    <div id="InfoSede"></div>
                </div>
                <div class="col-md-2">
                    <label>Programa Académico:</label>
                    <div id="InfoPrograma"></div>
                </div>

                <div class="col-md-1">
                    <label>Curso:</label>
                    <div id="InfoCurso"></div>
                </div>

                <div class="col-md-2" style="padding: 10px,10px,10px,10px;">
                    <button style="height: 50px;" id="btn-atras" class="btn btn-block btn-sm btn-primary pull-center"
                        title="Regresar listado de cursos" onclick="VolverInfoAcademica();">
                        <i class="glyphicon glyphicon-arrow-left"></i> 
                        Regresar
                    </button>
                </div>
            </div>
        </div>


      <input type="hidden" name="id_matricula_curso" id="id_matricula_curso" value="">
      <input type="hidden" name="id_programa_curso" id="id_programa_curso" value="">
                          
      

         <ul class="nav nav-tabs">
             <li class="active"><a data-toggle="tab" href="#info1">Evaluados</a></li>
             <li><a data-toggle="tab" href="#Info2">Pensúm</a></li>
        </ul>
            <div class="tab-content">
                <div id="info1" class="tab-pane fade in active">
                 <br>
                   <table class="table table-hover" id="tbl_Modulo_Programados">
                    <thead class="titulo">
                        <tr>
                            <th>Modulo</th>
                            <th>Periodo</th>
                            <th>Docente</th>
                            <th>Fecha Inicio</th>
                            <th>Fecha Fin</th> 
                            <th>Calificación</th>                              
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                 </table>
              </div>
              <div id="Info2" class="tab-pane fade">
          
                  <table class="table table-hover" id="tbl_carga_pensum_estudiante">
                    <thead class="titulo">
                        <tr>
                            <th>No</th>
                            <th>Modulo</th>
                                                
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                 </table>

            </div>
          </div>    
      </div>
     </div>
<!-- fin modal ver la carga academica de un curso seleccionado-->
    </div>




     <div class="col-md-12">
        <div id="DivCargaAcademicaCurso" style="display:none">
            <div class="row">
                <div class="col-md-12">
                    <div class="well well-sm text-center"><strong>PLAN DE ESTUDIO</strong></div>

                </div>
            </div>
            <div class="well well-sm">
                <div class="row">
                <div class="col-md-2">
                    <label>Curso:</label>
                    <div id="Pcurso"></div>
                </div>
                <div class="col-md-2">
                    <label>Horario:</label>
                    <div id="Phorario"></div>
                </div>
                <div class="col-md-2">
                    <label>Sede:</label>
                    <div id="Psede"></div>
                </div>
                <div class="col-md-4">
                    <label>Programa Académico:</label>
                    <div id="Pprograma"></div>
                </div>
                <div class="col-md-2">
                    <button style="height: 50px;" id="btn-atras" class="btn btn-block btn-sm btn-warning pull-center"
                        title="Regresar listado de cursos" onclick="VolverModuloProgramado();">
                        <i class="glyphicon glyphicon-arrow-left"></i> Regresar
                    </button>
                </div>
            </div>
        </div>
      
            <br>


           
 <ul class="nav nav-tabs">
  <input type="hidden" name="IdCursoCarga"     id="IdCursoCarga" value="">
  <input type="hidden" name="IdProgramaCarga"  id="IdProgramaCarga" value="">
  <li class="active"><a data-toggle="tab" href="#p1">Modulos Programados</a></li>
  <li><a data-toggle="tab" href="#p2">Modulos por Programar</a></li>
  <li><a data-toggle="tab" href="#p3">Plan de Estudio</a></li>
</ul>

<div class="tab-content">
  <div id="p1" class="tab-pane fade in active">
       <div class="row">
               <div class="col-md-12">
                <table class="table table-hover" id="tbl_carga">
                    <thead class="titulo">
                        <tr>
                            <th>No</th>
                            <th>Curso</th>
                            <th>Docente</th>
                            <th>Modulo</th>
                            <th>Fecha Programado</th>
                            <th>Periodo</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="buscar">
                    </tbody>
                 </table>
                </div>
            </div>
  </div>
  <div id="p2" class="tab-pane fade">
              <div class="col-md-12">
                 <table class="table table-hover" id="tbl_carga_modulo_por_programar">
                    <thead class="titulo">
                        <tr>
                            <th>No</th>
                            <th>Modulo</th>
                            <th>Intensidad</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody class="buscar">
                    </tbody>
                 </table>
                </div>

  </div>
  <div id="p3" class="tab-pane fade">
                <div class="col-md-12">
                 <table class="table table-hover" id="tbl_carga_pensum_academico">
                    <thead class="titulo">
                        <tr>
                            <th>Id</th>
                            <th>Modulo</th>
                            <th>Intensidad</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody class="buscar">
                    </tbody>
                 </table>
                </div>
  </div>
</div>
</div>
</div>
</div>
</div>


<!-- Modal crear carga academica al curso en un periodo-->
<div class="modal fade" id="ModalCargaAcademica">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span></button>
                <h4 class="modal-title"><B>Asignar Carga Académica</B></h4>
            </div>
            <div class="modal-body">


<ul class="nav nav-tabs">
  <li class="active"><a data-toggle="tab" href="#op1">Carga Académica</a></li>
  <li><a data-toggle="tab" href="#op2" id="Opcion2">Estudiantes Matriculados</a></li>
</ul>

<div class="tab-content">
 <div id="op1" class="tab-pane fade in active"> 
                   
                    <form id="Carga-academica" method="POST">
                        <div class="content">
                            <div class="row">
                                    <input type="hidden" name="IdCursoDetalle" id="IdCursoDetalle" value="">
                                    <input type="hidden" name="IdHorario" id="IdHorario" value="">
                                    <input type="hidden" name="IdPrograma" id="IdPrograma" value="">
                                    <input type="hidden" name="IdPeriodo" id="IdPeriodo" value="">
                                <div class="col-md-2">
                                    <label for="NidCurso">Curso:</label>  
                                    <input class="form-control" type="text" name="NidCurso" id="NidCurso" disabled>
                                </div>
                                 <div class="col-md-7">
                                    <label for="NidPrograma">Programa:</label>
                                    <input class="form-control" type="text" name="NidPrograma" id="NidPrograma" disabled>
                                </div>

                                <div class="col-md-3">
                                    <label for="NidHorario">Horario:</label>
                                    <input class="form-control" type="text" name="NidHorario" id="NidHorario" disabled>
                                </div>

                            </div>

                             

                            <div class="row">
                             <div class="col-md-2">
                                    <labeL> Périodo:</labeL>
                                    <select class="form-control" type="text" name="selectPeriodo" id="selectPeriodo">
                                    </select>
                                </div>

                                <div class="col-md-10">
                                    <labeL> Modulo:</labeL>
                                    <select class="form-control" type="text" name="selectModulo" id="selectModulo">
                                    </select>
                                </div>
                            </div>

                            <div class="row">
                               <div class="col-md-2">
                                  <labeL> Ambiente:</labeL>
                                  <select class="form-control" type="text" name="selectAmbiente" id="selectAmbiente">
                                  </select>
                               </div>

                               <div class="col-md-10">
                                    <labeL>Docente:</labeL>
                                    <select class="form-control" type="text" name="selectDocente" id="selectDocente">
                                    </select>
                               </div>
                            </div>

                            <div class="row">
                          
                           
                               
                           
                                <div class="col-md-3">
                                    <labeL> Estado:</labeL>
                                    <select class="form-control" type="text" name="selectEstado" id="selectEstado">
                                        <option value="on">Habilitado</option>
                                        <option value="off">Deshabilitado</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                    </form>
             
            
            <div class="modal-footer">
                <button type="button" class="btn btn-danger pull-left" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="GuardarHorario();">Guardar Curso</button>
            </div>
            </div>
  <div id="op2" class="tab-pane fade">
         <div class="content">
          <table class="table table-hover" id="tbl_estudiantes_relacionados">
                    <thead class="titulo">
                        <tr>
                           <th>No</th>
                            <th>Identidad</th>
                            <th>Curso</th>
                            <th>Nombre</th>
                            <th>Apellidos</th>
                            <th>Fecha Matricula</th>
                    
                        </tr>
                    </thead>
                    <tbody class="buscar">

                    </tbody>
                </table>
            </div>
    
  </div>
</div>
</div>
    </div>
</div>
</div>
<!-- fin modal crear carga academica al curso en un periodo-->

<!-- Modal ver la carga academica de un curso seleccionado-->
<div class="modal fade" id="DivCargaAcademicaCurso">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span></button>
                <h4 class="modal-title"><B>Carga Académica </B></h4>
            </div>
            <div class="modal-body">

                <input type="hidden" name="IdCursoCarga" id="IdCursoCarga" value="">
                <table class="table table-hover" id="tbl_carga">
                    <thead class="titulo">
                        <tr>
                            <th>ID</th>
                            <th>Curso</th>
                            <th>Docente</th>
                            <th>Programa</th>
                            <th>Periodo</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="buscar">

                    </tbody>
                </table>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- fin modal ver la carga academica de un curso seleccionado-->


<!-- Modal crear carga academica al curso en un periodo-->
<div class="modal fade" id="ModalEditarCargaAcademica">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span></button>
                <h4 class="modal-title"><B>Editar carga académica</B></h4>
            </div>
            <div class="modal-body">
                <input type="hidden" name="Eidprograma"     id="Eidprograma" value="">
                <input type="hidden" name="Eidperiodo"      id="Eidperiodo" value="">
                <input type="hidden" name="Eidcarga"        id="Eidcarga" value="">
                <input type="hidden" name="Eidhorario"      id="Eidhorario" value="">
                <input type="hidden" name="Eidcurso"        id="Eidcurso" value="">

                <div class="row">
                    <div class="col-md-4">
                        <label>Curso:</label>
                        <input type="text" name="Ecodigocurso" id="Ecodigocurso" class="form-control" disabled="">
                    </div>
                    <div class="col-md-4">
                        <label>Periodo:</label>
                        <input type="text" name="Eperiodo" id="Eperiodo" class="form-control" disabled="">
                    </div>
                    <div class="col-md-4">
                        <label>Horario:</label>
                        <input type="text" name="Ehorario" id="Ehorario" class="form-control" disabled="">
                    </div>

                </div>
                <div class="row">
                    <div class="col-md-12">
                        <labeL>Modulo programado en el periodo:</labeL>
                        <input type="text" name="EnombreModulo" id="EnombreModulo" class="form-control" disabled="">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <labeL> Versión Pensúm:</labeL>
                        <select class="form-control" type="text" name="Eversion" id="Eversion">
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <labeL> Modulo:</labeL>
                        <select class="form-control" type="text" name="EselectModulo" id="EselectModulo">
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <labeL>Docente:</labeL>
                        <select class="form-control" type="text" name="EselectDocente" id="EselectDocente">
                        </select>
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-danger pull-left" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="ActualizarCargaAcademica();">Guardar Curso
                    </button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
</div>
<!-- fin modal crear carga academica al curso en un periodo-->


<!-- modal matricular estudiante en curso -->
<div class="modal fade" id="ModalMatriculaEstudianteCurso">
        <div class="modal-dialog" style="width:38vw">
            <div class="modal-content">
                <div class="modal-header bg-primary">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title"><B>Confirmar Matricula</B></h4>
                </div>
                <div class="modal-body">
                    <div class="row">
                <section>
                <input type="hidden" name="Mcidcurso"       id="Mcidcurso"         value="">
                <input type="hidden" name="Mcidmatricula"   id="Mcidmatricula"     value="">
                <input type="hidden" name="Mcidinscripcion" id="Mcidinscripcion"   value="">
                
                <p class="mensajeconfirm" style="text-align:center">
                   ¿Desea matricular el estudiante? <br>
                   <b><span id="MnombreApellido"></span></b> <br>
                    en curso <br> <b><span id="McodigoCurso"></span></b></p>
                </section>
                </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger pull-left" data-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-primary" id="confirmar-ok"
                        onclick="GuardarMatriculaCurso()">OK</button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
    </div>


<div class="modal fade" id="ModalMatriculaEstudianteCursoV2">
        <div class="modal-dialog" style="width:38vw">
            <div class="modal-content">
                <div class="modal-header bg-primary">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title"><B>Confirmar Matricula</B></h4>
                </div>
                <div class="modal-body">
                    <div class="row">
                <section>
                <input type="hidden" name="V2id_curso"       id="V2id_curso"         value="">
                <input type="hidden" name="V2id_matricula"   id="V2id_matricula"     value="">
                <input type="hidden" name="V2id_inscripcion" id="V2id_inscripcion"   value="">
                
                <p class="mensajeconfirm" style="text-align:center">
                   ¿Desea matricular el estudiante? <br>
                   <b><span id="v2NombreApellido"></span></b> <br>
                    en curso <br> <b><span id="V2codigoCurso"></span></b></p>
                </section>
                </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger pull-left" data-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-primary" id="confirmar-ok"
                        onclick="GuardarMatriculaCursoV2()">OK</button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
    </div>

<!--fin confirmar matricula -->


<!-- =====DIV carga academica ===== -->







<script src="javascripts/gestionaradministrarcursos.js"></script>