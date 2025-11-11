<div class="content-wrapper">
    <div class="col-xs-12">
    <div id="opciones">
        <div class="box">       
            <div class="row">
                <div class="col-md-11">
                    <div class="box-header">
                        <h1 class="box-title">
                            <B>Reportes Coordinación:</B>
                        </h1>
                    </div>
                </div>

            </div>
           
            <div class="box-body">
                <section>
                    <div class="row">
                        <div class="col-md-6">
                            <button class="btn btn-block btn-primary text-left"   onclick="ModalReporteFinanciacion();">
                                <i class="fa fa-file-text-o"></i> Reporte Consolidado de Notas
                                
                            </button>
                        </div>
                        <div class="col-md-6">
                            <button class="btn btn-block btn-primary text-left" onclick="ModalReporteMatriculadoMes();">
                            <i class="fa fa-file-text-o"></i> Reporte Académico
                            </button>
                        </div>
                    </div>
                </section>
            </div>
            <div class="box-body">
                <section>
                    <div class="row">
                        <div class="col-md-6">
                            <button class="btn btn-block btn-primary text-left"  onclick="ModalReportePensum();">
                            <i class="fa fa-file-text-o"></i> Reporte Consolidado de Pensúm                             
                            </button>
                        </div>
                        <div class="col-md-6">
                            <button class="btn btn-block btn-primary text-left" onclick="ModalReporteAsignacion();">
                            <i class="fa fa-file-text-o"></i> Reporte Asignación Académica
                            </button>
                        </div>
                    </div>
                </section>
            </div>
            <div class="box-body">
                <section>
                    <div class="row">
                        <div class="col-md-6">
                            <button class="btn btn-block btn-primary text-left" onclick="ModalReporteMedioConocimiento();">
                            <i class="fa fa-file-text-o"></i> Reporte Homológaciones
                            </button>
                        </div>
                        <div class="col-md-6">
                            <a class="btn btn-block btn-primary text-left" onclick="ModalReporteCursos();">
                            <i class="fa fa-file-text-o"></i> Reporte de Cursos
                            </a>
                        </div>
                    </div>
                </section>
            </div>
            <div class="box-body">
                <section>
                    <div class="row">
                        <div class="col-md-6">
                            <button class="btn btn-block btn-primary text-left" onclick="ModalReporteMatriculaConvenio();">
                            <i class="fa fa-file-text-o"></i> Reporte Cancelados y Desertores
                            </button>
                        </div>
                        <div class="col-md-6">
                            <a class="btn btn-block btn-primary text-left" onclick="ModalReporteCargaAcademica();">
                            <i class="fa fa-file-text-o"></i> Carga Académica Docentes
                            </a>
                        </div>
                    </div>
                </section>
            </div>
            <div class="box-body">
                <section>
                    <div class="row">
                        <div class="col-md-6">
                            <button class="btn btn-block btn-primary text-left" onclick="ModalReporteMatriculaConvenio();">
                            <i class="fa fa-file-text-o"></i> Reporte Planilla Estudiante
                            </button>
                        </div>
                        <div class="col-md-6">
                            <a class="btn btn-block btn-primary text-left" onclick="ModalReporteCargaAcademica();">
                            <i class="fa fa-file-text-o"></i> Reporte Resultados Académicos por Convenios
                            </a>
                        </div>
                    </div>
                </section>
            </div>
            <div class="box-body">
                <section>
                    <div class="row">
                        <div class="col-md-6">
                            <button class="btn btn-block btn-primary text-left" onclick="ModalReporteMatriculaConvenio();">
                            <i class="fa fa-file-text-o"></i> Reporte Estudiantes por Cursos
                            </button>
                        </div>
                        <div class="col-md-6">
                            <a class="btn btn-block btn-primary text-left" onclick="">
                            <i class="fa fa-file-text-o"></i> Reporte Oferta Académica por Périodo
                            </a>
                        </div>
                    </div>
                </section>
            </div>

            <div class="box-body">
                <section>
                    <div class="row">
                        <div class="col-md-6">
                            <button class="btn btn-block btn-primary text-left" onclick="">
                            <i class="fa fa-file-text-o"></i> Reporte Comportamiento Oferta Académica
                            </button>
                        </div>
                        <div class="col-md-6">
                            <a class="btn btn-block btn-primary text-left" onclick="">
                            <i class="fa fa-file-text-o"></i> Reporte de Módulos Programados
                            </a>
                        </div>
                    </div>
                </section>
            </div>

        </div>
    </div>
    </div>

     



 <div id="FormReportePensum" style="display:none"> 
 <div class="col-xs-12">
    <div class="box">
    <div class="row">
                <div class="col-md-12">
                    <div class="box-header bg-default">
                        <h2 class="box-title">
                            <B>Reporte Consolidado Pensúm</B>
                        </h2>
                    </div>
                </div>

            </div>
              <form id="FormReporte" method="POST"  action="developer/ReportPdf/ReporteConsolidadoPensum.php"> 
                 <div class="modal-body">
                    <div class="row">
   
                      
                        <div class="col-md-3">
                           <label for="sede">Sede:</label>
                            <select id="sedep" name="sedep" class="form-control"  required="" title="Seleccione sede">
                            </select>
                        </div>

                        <div class="col-md-6">
                           <label for="programa">Programa Académico:</label>
                            <select id="programap" name="programap" class="form-control"  required="" title="Seleccione programa">
                            </select>
                        </div>

                  
                  
                        <div class="col-md-3" style="top: 25px;">
                        <button type="button" class="btn btn-danger" onclick="VolverAtras();">Regresar</button>
                        <input type="submit"  value="Reporte PDF" class="btn btn-primary">
                        </div>
                    </div>
                </div>
        </form>
    </div>
 </div>
 </div>


 <div id="FormReporteAsignacionAcademica" style="display:none"> 
 <div class="col-xs-12">
    <div class="box">
    <div class="row">
                <div class="col-md-12">
                    <div class="box-header bg-default">
                        <h2 class="box-title">
                            <B>Reporte Asignación Académica</B>
                        </h2>
                    </div>
                </div>

            </div>
              <form id="FormReporteAsignacion" method="POST"  action="developer/ReportPdf/ReporteAsignacionAcademica.php"> 
                 <div class="modal-body">
                    <div class="row">
   
                      
                        <div class="col-md-6">
                           <label for="periodo">Périodo:</label>
                            <select id="periodoasignacion" name="periodoasignacion" class="form-control"  required="" title="Seleccione sede">
                            </select>
                        </div>

                                      
                  
                        <div class="col-md-4" style="top: 25px;">
                        <button type="button" class="btn btn-danger" onclick="VolverAtras();">Regresar</button>
                        <input type="submit"  value="Reporte PDF" class="btn btn-primary">
                        </div>
                    </div>
                </div>
        </form>
    </div>
 </div>
 </div>


<div id="FormReporteCursos" style="display:none"> 
 <div class="col-xs-12">
    <div class="box">
    <div class="row">
                <div class="col-md-12">
                    <div class="box-header bg-default">
                        <h2 class="box-title">
                            <B>Reporte Cursos</B>
                        </h2>
                    </div>
                </div>

            </div>
              <form id="FormReporteCurso" method="POST"  action="developer/ReportPdf/ReporteCursos.php"> 
                 <div class="modal-body">
                    <div class="row">
   
                      
                        <div class="col-md-6">
                           <label for="periodo">Périodo:</label>
                            <select id="periodocurso" name="periodocurso" class="form-control"  required="" title="Seleccione sede">
                            </select>
                        </div>

                                      
                  
                        <div class="col-md-4" style="top: 25px;">
                        <button type="button" class="btn btn-danger" onclick="VolverAtras();">Regresar</button>
                        <input type="submit"  value="Reporte PDF" class="btn btn-primary">
                        </div>
                    </div>
                </div>
        </form>
    </div>
 </div>
 </div>


 <div id="ReporteCargaAcademica" style="display:none"> 
 <div class="col-xs-12">
    <div class="box">
    <div class="row">
                <div class="col-md-12">
                    <div class="box-header bg-default">
                        <h2 class="box-title">
                            <B>Reporte Carga Académica Docente</B>
                        </h2>
                    </div>
                </div>

            </div>
              <form id="FormReporteCargaAcademica" method="POST"  action="developer/ReportPdf/ReporteCargaAcademicaDocente.php"> 
                 <div class="modal-body">
                    <div class="row">
   
                      
                        <div class="col-md-4">
                           <label for="periodo">Périodo:</label>
                            <select id="periodocarga" name="periodocarga" class="form-control"  required="" title="Seleccione sede">
                            </select>
                        </div>

                        <div class="col-md-4">
                           <label for="docente">Docente:</label>
                            <select id="docentecarga" name="docentecarga" class="form-control"  required="" title="Seleccione sede">
                            </select>
                        </div>          
                  
                        <div class="col-md-4" style="top: 25px;">
                        <button type="button" class="btn btn-danger" onclick="VolverAtras();">Regresar</button>
                        <input type="submit"  value="Reporte PDF" class="btn btn-primary">
                        </div>
                    </div>
                </div>
        </form>
    </div>
 </div>
 </div>
</div>




    <!-- Fin modal estudiantes  matriculados por programas academicos-->



    <script src="https://raw.githack.com/eKoopmans/html2pdf/master/dist/html2pdf.bundle.js"></script>
    <script src="javascripts/gestionar-reporte-coordinacion.js"></script>