<div class="content-wrapper">
    <div class="col-xs-12">
    <div id="opciones">
        <div class="box">       
            <div class="row">
                <div class="col-md-11">
                    <div class="box-header">
                        <h1 class="box-title">
                            <B>Reportes infraestructura:</B>
                        </h1>
                    </div>
                </div>

            </div>
           
            <div class="box-body">
                <section>
                    <div class="row">
                        <div class="col-md-6">
                            <button class="btn btn-block btn-primary text-left"   onclick="ModalReporteInventarioAmbiente();">
                                <i class="fa fa-file-text-o"></i> Reporte inventario por Ambientes
                                
                            </button>
                        </div>
                        <div class="col-md-6">
                            <button class="btn btn-block btn-primary text-left" onclick="ModalReporteInventarioSede();">
                            <i class="fa fa-file-text-o"></i>  Reporte inventario por Sedes
                            </button>
                        </div>
                    </div>
                </section>
            </div>
      
      

        </div>
    </div>
    </div>

     



 <div id="FormReporteInventarioSede" style="display:none"> 
 <div class="col-xs-12">
    <div class="box">
    <div class="row">
                <div class="col-md-12">
                    <div class="box-header bg-default">
                        <h2 class="box-title">
                            <B>Reporte Inventario por Sede</B>
                        </h2>
                    </div>
                </div>

            </div>
              <form id="ReporteInventarioSede" method="POST"  action="developer/ReportPdf/ReporteInventarioSede.php"> 
                 <div class="modal-body">
                    <div class="row">
   
                      
                        <div class="col-md-6">
                           <label for="sede">Sede:</label>
                            <select id="sedeinventario" name="sedeinventario" class="form-control"  required="" title="Seleccione sede">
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


 <div id="FormReporteInventarioAmbiente" style="display:none"> 
 <div class="col-xs-12">
    <div class="box">
    <div class="row">
                <div class="col-md-12">
                    <div class="box-header bg-default">
                        <h2 class="box-title">
                            <B>Reporte Inventario por Ambientes</B>
                        </h2>
                    </div>
                </div>

            </div>
              <form id="ReporteInventarioAmbiente" method="POST"  action="developer/ReportPdf/ReporteInventarioAmbiente.php"> 
                 <div class="modal-body">
                    <div class="row">
   
                      
                        <div class="col-md-3">
                           <label for="sedeambiente">Sede:</label>
                            <select id="sedeambiente" name="sedeambiente" class="form-control"  required="" title="Seleccione sede">
                            </select>
                        </div>

                        <div class="col-md-3">
                           <label for="ambiente">Ambiente:</label>
                            <select id="ambiente" name="ambiente" class="form-control"  required="" title="Seleccione sede">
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
    <script src="javascripts/gestionar-reporte-infraestructura.js"></script>