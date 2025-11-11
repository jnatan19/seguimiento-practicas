<div class="content-wrapper">
    <div class="content">

        <div class="row">
            <div class="col-md-12 col-xs-12">
                <div class="box" style="padding-bottom:20px; padding-left: 15px; padding-right: 10px; padding-top: 10px;">
                    <div class="row">
                        <div class="col-md-12 col-xs-12">
                            <div class="box-header">
                                <h1 class="box-title"><B>Adenda Docentes/Carga académica</B></h1>
                            </div>
                        </div>
                    </div>
                    <div class="row" style="padding-left: 10px;">
                        <ul class="nav nav-tabs nav nav-pills">
                            <li class="active"><a data-toggle="tab" href="#op1" id="opcion_adenda"> <i class="fa fa-calendar-check-o" style="font-size:24px"></i> Consulta Adenda</a></li>
                            <li><a data-toggle="tab" href="#op2" id="opcion_carga"> <i class="fa fa-history" style="font-size:24px"></i> Consulta Carga académica</a></li>
                        </ul>
                        <hr>
                        <div class="tab-content">
                            <div id="op1" class="tab-pane fade in active">
                                <div class="col-md-6 col-xs-12">
                                    <label for="docente">Seleccione docente:</label>
                                    <select name="txtselectdocente" id="txtselectdocente" class="form-control">
                                    </select>
                                </div>
                                <div class="col-md-3 col-xs-12" style="margin-top: 25px;">
                                    <button class="btn btn-primary btn-block" onclick="CargarConsulta();">Consultar</button>
                                </div>

                            </div>
                            <div id="op2" class="tab-pane fade">
                                <div class="col-md-4 col-xs-12">
                                    <label for="docente">Seleccione docente:</label>
                                    <select name="txtselectdocentecarga" id="txtselectdocentecarga" class="form-control">
                                    </select>
                                </div>
                                <div class="col-md-4 col-xs-12">
                                    <label for="periodo">Seleccione périodo:</label>
                                    <select name="txtselectperiodocarga" id="txtselectperiodocarga" class="form-control">
                                    </select>
                                </div>
                                <div class="col-md-4 col-xs-12" style="margin-top: 25px;">
                                    <button class="btn btn-primary btn-block" onclick="CargarConsultaCargaAcademica();">Consultar</button>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            <div class="col-md-12 col-xs-12">
        <div id="resultado_adenda" class="box" style=" display:none">
            <table id="tbl_adenda" class="table table-hover table-striped table-condesed" width="100%">
                <thead class="titulo">
                    <tr>
                        <th>No</th>
                        <th>Docente</th>
                        <th>Módulo</th>
                        <th>Programa académido</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
        <div id="resultado_carga" class="box" style="display:none">
            <table id="tbl_carga" class="table table-hover table-striped table-condesed" width="100%">
                <thead class="titulo">
                    <tr>
                        <th>No</th>
                        <th>Curso</th>
                        <th>Módulo</th>
                        <th>Périodo</th>
                        <th>Sede/Horario</th>
                        <th>Horas</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
                <tfoot>
                    <th colspan="5">Total Horas:</th>
                    <th id="Thoras"></th>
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

<script src="javascripts/gestionaramdadenda.js"></script>