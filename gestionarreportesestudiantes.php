<div class="content-wrapper">
    <div class="col-xs-12">
    <div id="opciones">
        <div class="box">       
            <div class="row">
                <div class="col-md-11">
                    <div class="box-header">
                        <h1 class="box-title">
                            <B>Reportes Estudiantes Matriculados:</B>
                        </h1>
                    </div>
                </div>

            </div>
           
            <div class="box-body">
                <section>
                    <div class="row">
                        <div class="col-md-6">
                            <button class="btn btn-block btn-primary text-left"   onclick="ModalReporteFinanciacion();">
                                <i class="fa fa-print"></i> Reporte Matriculados con Financiación
                                
                            </button>
                        </div>
                        <div class="col-md-6">
                            <button class="btn btn-block btn-primary text-left" onclick="ModalReporteMatriculadoMes();">
                               <i class="fa fa-print"></i> Reporte Matriculados por Mes
                            </button>
                        </div>
                    </div>
                </section>
            </div>
            <div class="box-body">
                <section>
                    <div class="row">
                        <div class="col-md-6">
                            <button class="btn btn-block btn-primary text-left"  onclick="ModalReporteProgramaAcademico();">
                                <i class="fa fa-print"></i> Reporte Matriculados con Programa Académico                               
                            </button>
                        </div>
                        <div class="col-md-6">
                            <button class="btn btn-block btn-primary text-left" onclick="ModalReporteMatriculadoSede();">
                               <i class="fa fa-print"></i> Reporte Matriculados por Sede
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
                               <i class="fa fa-print"></i> Reporte Matriculados por Medio de Conocimiento
                            </button>
                        </div>
                        <div class="col-md-6">
                            <a class="btn btn-block btn-primary text-left" onclick="ModalReporteMatriculadoAsesor();">
                                <i class="fa fa-print"></i> Reporte Matriculados por asesor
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
                               <i class="fa fa-print"></i> Reporte Matriculados por convenios
                            </button>
                        </div>
                        <div class="col-md-6">
                            <a class="btn btn-block btn-primary text-left" onclick="ModalReporteMatriculadoDocumentos();">
                                <i class="fa fa-print"></i> Reporte Matriculados con Documentos Faltantes
                            </a>
                        </div>
                    </div>
                </section>
            </div>
        </div>

        <div class="box">       
            <div class="row">
                <div class="col-md-11">
                    <div class="box-header">
                        <h1 class="box-title">
                            <B>Reportes Agrupados de Matriculas:</B>
                        </h1>
                    </div>
                </div>

            </div>
           
            <div class="box-body">
                <section>
                    <div class="row">
                        <div class="col-md-6">
                            <button class="btn btn-block btn-primary text-left"   onclick="ModalReporteAgrupadoFinanciacion();">
                                <i class="fa fa-print"></i> Reporte Agrupados Matriculas con Financiación
                                
                            </button>
                        </div>
                        <div class="col-md-6">
                            <button class="btn btn-block btn-primary text-left" onclick="ModalReporteMatriculadaAgrupadoMes();">
                               <i class="fa fa-print"></i> Reporte Agrupados Matriculas por Périodo
                            </button>
                        </div>
                    </div>
                </section>
            </div>
            <div class="box-body">
                <section>
                    <div class="row">
                        <div class="col-md-6">
                            <button class="btn btn-block btn-primary text-left"  onclick="ModalReporteProgramaAgrupado();">
                                <i class="fa fa-print"></i> Reporte Agrupado Matriculas Por Programa Académico                               
                            </button>
                        </div>
                        <div class="col-md-6">
                            <button class="btn btn-block btn-primary text-left" onclick="ModalReporteAgrupadoMatriculaSede();">
                               <i class="fa fa-print"></i> Reporte Agrupados Matriculas por Sede
                            </button>
                        </div>
                    </div>
                </section>
            </div>
            <div class="box-body">
                <section>
                    <div class="row">
                        <div class="col-md-6">
                            <button class="btn btn-block btn-primary text-left" onclick="ReporteMatriculaAgrupadoMedioConocimiento();">
                               <i class="fa fa-print"></i> Reporte Agrupados Matriculas por Medio de Conocimiento
                            </button>
                        </div>
                        <div class="col-md-6">
                            <a class="btn btn-block btn-primary text-left" onclick="ModalReporteMatriculaAgrupadoAsesor();">
                                <i class="fa fa-print"></i> Reporte Agrupados  Matriculas por asesor
                            </a>
                        </div>
                    </div>
                </section>
            </div>
        </div>
        </div>
    </div>
    <div class="box-body">
        <div id="resultado">
            <div class="box-body table-responsive " style="overflow: hidden; overflow-y: auto; height:auto; max-height:600px;">
            </div>
        </div>
        <!-- /.box -->
    </div>

 <div id="ReporteEntidad" style="display:none"> 
 <div class="col-xs-12">
    <div class="box">
    <div class="row">
                <div class="col-md-12">
                    <div class="box-header bg-default">
                        <h2 class="box-title">
                            <B>Reporte Matricula Entidad Financiación</B>
                        </h2>
                    </div>
                </div>

            </div>
              <form method="POST"  action="developer/ReportPdf/ReporteEstudianteFinanciacion.php"> 
                 <div class="modal-body">
                    <div class="row">
                        <div class="col-md-4">
                            <label for="Entidad">Entidad Financiación:</label>
                            <select id="entidadF" name="entidadF" class="form-control" required>
                            </select>
                        </div>
                
                        <div class="col-md-2">
                            <label for="periodo">Périodo:</label>
                            <select id="periodo" name="periodo" class="form-control" required>
                            </select>
                        </div>

                        <div class="col-md-2"  style="top:30px;">
                                <label class="checkbox-inline" ><input type="checkbox" value="1" name="ChkEagrupado" id="ChkEagrupado" disabled >Reporte Agrupado</label>      
                        </div>
                   
                        <div class="col-md-3" style="top: 25px;">
                        <button type="button" class="btn btn-danger" onclick="VolverAtras();">Regresar</button>
                        <input type="submit" id="BtnReporteEntidad" value="Generar Reporte PDF" class="btn btn-primary">
                        </div>
                    </div>
                </div>
        </form>
    </div>
 </div>
 </div>

 <div id="ReporteMatriculadoPrograma" style="display:none"> 
 <div class="col-xs-12">
    <div class="box">
    <div class="row">
                <div class="col-md-12">
                    <div class="box-header bg-default">
                        <h2 class="box-title">
                            <B>Reporte Matricula Programa Académico</B>
                        </h2>
                    </div>
                </div>

            </div>
              <form method="POST"  action="developer/ReportPdf/ReporteMatriculaPrograma.php"> 
                 <div class="modal-body">
                    <div class="row">
   
                        <div class="col-md-2">
                           <label for="programasede">Sede:</label>
                            <select id="programasede" name="programasede" class="form-control" required="" title="Seleccione sede">
                            </select>
                        </div>

                        <div class="col-md-4">
                           <label for="programa">Programa Académico:</label>
                            <select id="programa" name="programa" class="form-control"  required="" title="Seleccione programa">
                            </select>
                        </div>

                        <div class="col-md-2">
                          <label for="fecha">Périodo :</label>
                            <select id="periodop" name="periodop" class="form-control" required="" title="Periodo">
                            </select>
                         </div>

                             
                        <div class="col-md-4" style="top: 25px;">
                        <button type="button" class="btn btn-danger" onclick="VolverAtras();">Regresar</button>
                        <input type="submit" id="BtnReporteProgama" value="Reporte PDF" class="btn btn-primary">
                        </div>
                    </div>
                </div>
        </form>
    </div>
 </div>
 </div>


 <div id="ReporteMatriculaMedioConocimiento" style="display:none"> 
 <div class="col-xs-12">
    <div class="box">
    <div class="row">
                <div class="col-md-12">
                    <div class="box-header bg-default">
                        <h2 class="box-title">
                            <B>Reporte Matricula Medio de Conocimiento</B>
                        </h2>
                    </div>
                </div>

            </div>
              <form method="POST"  action="developer/ReportPdf/ReporteMatriculaMedioConocimiento.php"> 
                 <div class="modal-body">
                    <div class="row">
   
                        <div class="col-md-6">
                           <label for="medio">Medio de conocimiento:</label>
                            <select id="medio" name="medio" class="form-control" required="" title="Seleccione medio">
                            </select>
                        </div>

                        <div class="col-md-2">
                           <label for="periodom">Périodo:</label>
                            <select id="periodom" name="periodom" class="form-control"  required="" title="Seleccione periodo">
                            </select>
                        </div>

                    
                        <div class="col-md-4" style="top: 25px;">
                        <button type="button" class="btn btn-danger" onclick="VolverAtras();">Regresar</button>
                        <input type="submit" id="BtnReporteMedio" value="Reporte PDF" class="btn btn-primary">
                        </div>
                    </div>
                </div>
        </form>
    </div>
 </div>
 </div>


 <div id="ReporteMatriculadoMes" style="display:none"> 
 <div class="col-xs-12">
    <div class="box">
    <div class="row">
                <div class="col-md-12">
                    <div class="box-header bg-default">
                        <h2 class="box-title">
                            <B>Reporte Matricula Por Mes</B>
                        </h2>
                    </div>
                </div>

            </div>
              <form method="POST"  action="developer/ReportPdf/ReporteMatriculaPorMes.php"> 
                 <div class="modal-body">
                    <div class="row">
   
                      
                        <div class="col-md-4">
                           <label for="periodoi">Périodo Inicial:</label>
                            <select id="periodoi" name="periodoi" class="form-control"  required="" title="Seleccione periodo">
                            </select>
                        </div>

                        <div class="col-md-4">
                           <label for="periodof">Périodo Final:</label>
                            <select id="periodof" name="periodof" class="form-control"  required="" title="Seleccione periodo">
                            </select>
                        </div>

                  
                  
                        <div class="col-md-4" style="top: 25px;">
                        <button type="button" class="btn btn-danger" onclick="VolverAtras();">Regresar</button>
                        <input type="submit" id="BtnReporteMedio" value="Reporte PDF" class="btn btn-primary">
                        </div>
                    </div>
                </div>
        </form>
    </div>
 </div>
 </div>



 <div id="ReporteMatriculadoSede" style="display:none"> 
 <div class="col-xs-12">
    <div class="box">
    <div class="row">
                <div class="col-md-12">
                    <div class="box-header bg-default">
                        <h2 class="box-title">
                            <B>Reporte Matricula Por Sede</B>
                        </h2>
                    </div>
                </div>

            </div>
              <form method="POST"  action="developer/ReportPdf/ReporteMatriculaPorSede.php"> 
                 <div class="modal-body">
                    <div class="row">
   
                      
                        <div class="col-md-4">
                           <label for="sede">Sede:</label>
                            <select id="sede" name="sede" class="form-control"  required="" title="Seleccione sede">
                            </select>
                        </div>

                        <div class="col-md-4">
                           <label for="periodosede">Périodo:</label>
                            <select id="periodosede" name="periodosede" class="form-control"  required="" title="Seleccione périodo">
                            </select>
                        </div>

                  
                  
                        <div class="col-md-4" style="top: 25px;">
                        <button type="button" class="btn btn-danger" onclick="VolverAtras();">Regresar</button>
                        <input type="submit" id="BtnReporteMedio" value="Reporte PDF" class="btn btn-primary">
                        </div>
                    </div>
                </div>
        </form>
    </div>
 </div>
 </div>


 <div id="ReporteMatriculadoAsesor" style="display:none"> 
 <div class="col-xs-12">
    <div class="box">
    <div class="row">
                <div class="col-md-12">
                    <div class="box-header bg-default">
                        <h2 class="box-title">
                            <B>Reporte Matricula Por Asesor</B>
                        </h2>
                    </div>
                </div>

            </div>
              <form method="POST"  action="developer/ReportPdf/ReporteMatriculaPorAsesor.php"> 
                 <div class="modal-body">
                    <div class="row">
   
                      
                        <div class="col-md-4">
                           <label for="periodoasesor">Périodo:</label>
                            <select id="periodoasesor" name="periodoasesor" class="form-control"  required="" title="Seleccione asesor">
                            </select>
                        </div>

                        <div class="col-md-4">
                           <label for="asesor">Asesor:</label>
                            <select id="asesor" name="asesor" class="form-control"  required="" title="Seleccione asesor">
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

 <div id="ReporteMatriculadoPorConvenio" style="display:none"> 
 <div class="col-xs-12">
    <div class="box">
    <div class="row">
                <div class="col-md-12">
                    <div class="box-header bg-default">
                        <h2 class="box-title">
                            <B>Reporte Matricula Por Convenios</B>
                        </h2>
                    </div>
                </div>

            </div>
              <form method="POST"  action="developer/ReportPdf/ReporteMatriculaPorConvenios.php"> 
                 <div class="modal-body">
                    <div class="row">
   
                    <div class="col-md-2">
                           <label for="periodo">Périodo:</label>
                            <select id="periodoconvenio" name="periodoconvenio" class="form-control"  required="" title="Seleccione périodo">
                            </select>
                        </div>
                 
                        <div class="col-md-2">
                           <label for="sedeconvenio">Sede:</label>
                            <select id="sedeconvenio" name="sedeconvenio" class="form-control"  required="" title="Seleccione sede">
                            </select>
                        </div>

                        <div class="col-md-4">
                           <label for="Convenio">Convenio:</label>
                            <select id="convenio" name="convenio" class="form-control"  required="" title="Seleccione convenio">
                            </select>
                        </div>
                   
                        <div class="col-md-4" style="top: 25px;">
                        <button type="button" class="btn btn-danger" onclick="VolverAtras();">Regresar</button>
                        <input type="submit"  class="btn btn-primary" value="Generar PDF">
                     </div>
                    </div>
                </div>
        </form>
    </div>
 </div>
 </div>


 
 <div id="ReporteMatriculadoDocumentos" style="display:none"> 
 <div class="col-xs-12">
    <div class="box">
    <div class="row">
                <div class="col-md-12">
                    <div class="box-header bg-default">
                        <h2 class="box-title">
                            <B>Reporte Matricula Por Convenios</B>
                        </h2>
                    </div>
                </div>

            </div>
              <form method="POST"  action="developer/ReportPdf/ReporteMatriculaDocumentosFaltantes.php"> 
                 <div class="modal-body">
                    <div class="row">
   
                    <div class="col-md-6">
                           <label for="periodo">Périodo:</label>
                            <select id="periodo_documento" name="periodo_documento" class="form-control"  required="" title="Seleccione périodo">
                            </select>
                        </div>
                 

                        <div class="col-md-4" style="top: 25px;">
                        <button type="button" class="btn btn-danger" onclick="VolverAtras();">Regresar</button>
                        <input type="submit"  class="btn btn-primary" value="Generar PDF">
                     </div>
                    </div>
                </div>
        </form>
    </div>
 </div>
 </div>


 <div id="ReporteAgrupadoEntidad" style="display:none"> 
 <div class="col-xs-12">
    <div class="box">
    <div class="row">
                <div class="col-md-12">
                    <div class="box-header bg-default">
                        <h2 class="box-title">
                            <B>Reporte Agrupado Matricula Entidad Financiación</B>
                        </h2>
                    </div>
                </div>

            </div>
              <form method="POST"  action="developer/ReportPdf/ReporteMatriculaAgrupadoFinanciacion.php"> 
                 <div class="modal-body">
                    <div class="row">
                     
                
                        <div class="col-md-6">
                            <label for="periodo">Périodo:</label>
                            <select id="periodoEntidadAgrupado" name="periodoEntidadAgrupado" class="form-control" required>
                            </select>
                        </div>
                   
                        <div class="col-md-4" style="top: 25px;">
                        <button type="button" class="btn btn-danger" onclick="VolverAtras();">Regresar</button>
                        <input type="submit"  value="Generar Reporte PDF" class="btn btn-primary">
                        </div>
                    </div>
                </div>
        </form>
    </div>
 </div>
 </div>

 <div id="ReporteMatriculaAgrupadoPrograma" style="display:none"> 
 <div class="col-xs-12">
    <div class="box">
    <div class="row">
                <div class="col-md-12">
                    <div class="box-header bg-default">
                        <h2 class="box-title">
                            <B>Reporte Matricula Agrupados Programa Académico</B>
                        </h2>
                    </div>
                </div>

            </div>
              <form method="POST"  action="developer/ReportPdf/ReporteAgrupadoMatriculaPrograma.php"> 
                 <div class="modal-body">
                    <div class="row">
   
                       

                        <div class="col-md-4">
                          <label for="periodo">Périodo :</label>
                            <select id="periodoA" name="periodoA" class="form-control" required="" title="Periodo">
                            </select>
                         </div>

                   
                        <div class="col-md-4" style="top: 25px;">
                        <button type="button" class="btn btn-danger" onclick="VolverAtras();">Regresar</button>
                        <input type="submit" id="BtnReporteProgama" value="Reporte PDF" class="btn btn-primary">
                        </div>
                    </div>
                </div>
        </form>
    </div>
 </div>
 </div>

 <div id="ReporteMatriculaAgrupadoMedioConocimiento" style="display:none"> 
 <div class="col-xs-12">
    <div class="box">
    <div class="row">
                <div class="col-md-12">
                    <div class="box-header bg-default">
                        <h2 class="box-title">
                            <B>Reporte Matricula Agrupados Por Medio de Conocimiento</B>
                        </h2>
                    </div>
                </div>

            </div>
              <form method="POST"  action="developer/ReportPdf/ReporteMatriculaAgrupadoMedioConocimiento.php"> 
                 <div class="modal-body">
                    <div class="row">
   
                       

                        <div class="col-md-4">
                          <label for="periodo">Périodo :</label>
                            <select id="periodoAM" name="periodoAM" class="form-control" required="" title="Periodo">
                            </select>
                         </div>

                   
                        <div class="col-md-4" style="top: 25px;">
                        <button type="button" class="btn btn-danger" onclick="VolverAtras();">Regresar</button>
                        <input type="submit" value="Reporte PDF" class="btn btn-primary">
                        </div>
                    </div>
                </div>
        </form>
    </div>
 </div>
 </div>


 <div id="ReporteMatriculadaAgrupadoMes" style="display:none"> 
 <div class="col-xs-12">
    <div class="box">
    <div class="row">
                <div class="col-md-12">
                    <div class="box-header bg-default">
                        <h2 class="box-title">
                            <B>Reporte Agrupados Matricula Por Mes</B>
                        </h2>
                    </div>
                </div>

            </div>
              <form method="POST"  action="developer/ReportPdf/ReporteMatriculaAgrupadoPorMes.php"> 
                 <div class="modal-body">
                    <div class="row">
   
                      
                        <div class="col-md-4">
                           <label for="periodoi">Périodo Inicial:</label>
                            <select id="periodoia" name="periodoia" class="form-control"  required="" title="Seleccione périodo">
                            </select>
                        </div>

                        <div class="col-md-4">
                           <label for="periodof">Périodo Final:</label>
                            <select id="periodofa" name="periodofa" class="form-control"  required="" title="Seleccione périodo">
                            </select>
                        </div>

                  
                  
                        <div class="col-md-4" style="top: 25px;">
                        <button type="button" class="btn btn-danger" onclick="VolverAtras();">Regresar</button>
                        <input type="submit" id="BtnReporteMedio" value="Reporte PDF" class="btn btn-primary">
                        </div>
                    </div>
                </div>
        </form>
    </div>
 </div>
 </div>

 <div id="ReporteAgrupadoMatriculaSede" style="display:none"> 
 <div class="col-xs-12">
    <div class="box">
    <div class="row">
                <div class="col-md-12">
                    <div class="box-header bg-default">
                        <h2 class="box-title">
                            <B>Reporte Agrupados Matricula Por Sede</B>
                        </h2>
                    </div>
                </div>

            </div>
              <form method="POST"  action="developer/ReportPdf/ReporteMatriculaAgrupadoPorSede.php"> 
                 <div class="modal-body">
                    <div class="row">
   
                      
                        <div class="col-md-6">
                           <label for="periodosede">Périodo:</label>
                            <select id="periodosedeA" name="periodosedeA" class="form-control"  required="" title="Seleccione périodo">
                            </select>
                        </div>

                     
                  
                  
                        <div class="col-md-4" style="top: 25px;">
                        <button type="button" class="btn btn-danger" onclick="VolverAtras();">Regresar</button>
                        <input type="submit" value="Reporte PDF" class="btn btn-primary">
                        </div>
                    </div>
                </div>
        </form>
    </div>
 </div>
 </div>

 <div id="ReporteMatriculaAgrupadoAsesor" style="display:none"> 
 <div class="col-xs-12">
    <div class="box">
    <div class="row">
                <div class="col-md-12">
                    <div class="box-header bg-default">
                        <h2 class="box-title">
                            <B>Reporte Matricula Agrupados Por Asesor</B>
                        </h2>
                    </div>
                </div>

            </div>
              <form method="POST"  action="developer/ReportPdf/ReporteMatriculaAgrupadaPorAsesor.php"> 
                 <div class="modal-body">
                    <div class="row">
   
                      
                        <div class="col-md-6">
                           <label for="periodoasesorA">Périodo:</label>
                            <select id="periodoasesorA" name="periodoasesorA" class="form-control"  required="" title="Seleccione asesor">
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


    <!-- Fin modal estudiantes  matriculados por programas academicos-->



    <script src="https://raw.githack.com/eKoopmans/html2pdf/master/dist/html2pdf.bundle.js"></script>
    <script src="javascripts/gestionar-reporte-estudiantes.js"></script>