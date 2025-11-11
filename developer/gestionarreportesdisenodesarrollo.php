<div class="content-wrapper">
    <div class="col-xs-12">
    <div id="opciones">
        <div class="box">       
            <div class="row">
                <div class="col-md-11">
                    <div class="box-header">
                        <h1 class="box-title">
                            <B>Reportes Diseño y Desarrollo:</B>
                        </h1>
                    </div>
                </div>

            </div>
           
            <div class="box-body">
                <section>
                    <div class="row">
                        <div class="col-md-6">
                            <button class="btn btn-block btn-primary text-left"   onclick="ModalReportePrograma();">
                                <i class="fa fa-file-text-o"></i> Reporte Programas Académicos
                                
                            </button>
                        </div>
                        <div class="col-md-6">
                            <button class="btn btn-block btn-primary text-left" onclick="ModalReportePlanEstudio();">
                            <i class="fa fa-file-text-o"></i>  Reporte Plan de Estudio
                            </button>
                        </div>
                    </div>
                </section>
            </div>
           
           </div>
    </div>
    </div>

     



 <div id="ReportePrograma" style="display:none"> 
 <div class="col-xs-12">
    <div class="box">
    <div class="row">
                <div class="col-md-12">
                    <div class="box-header bg-default">
                        <h2 class="box-title">
                            <B>Reporte Programas Académicos</B>
                        </h2>
                    </div>
                </div>

            </div>
              <form id="FormReportePrograma" method="POST"  action="developer/ReportPdf/ReportePrograma.php"> 
                 <div class="modal-body">
                    <div class="row">
   
                      
                        <div class="col-md-3">
                           <label for="sede">Sede:</label>
                            <select id="sedep" name="sedep" class="form-control"  required="" title="Seleccione sede">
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


 <div id="ReportePlanEstudio" style="display:none"> 
 <div class="col-xs-12">
    <div class="box">
    <div class="row">
                <div class="col-md-12">
                    <div class="box-header bg-default">
                        <h2 class="box-title">
                            <B>Reporte Plan de Estudio</B>
                        </h2>
                    </div>
                </div>

            </div>
              <form id="FormReportePlanEstudio" method="POST"  action="developer/ReportPdf/ReportePlanEstudio.php"> 
                 <div class="modal-body">
                    <div class="row">
   
                      
                        <div class="col-md-3">
                           <label for="sede">Sede:</label>
                            <select id="sedepe" name="sedepe" class="form-control"  required="" title="Seleccione sede">
                            </select>
                        </div>

                        <div class="col-md-6">
                           <label for="sede">Programa:</label>
                            <select id="programape" name="programape" class="form-control"  required="" title="Seleccione programa">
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

</div>

  <script src="https://raw.githack.com/eKoopmans/html2pdf/master/dist/html2pdf.bundle.js"></script>
    <script src="javascripts/gestionar-reporte-desarrollo.js"></script>