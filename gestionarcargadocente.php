<?php session_start(); ?>
<div class="content-wrapper">
    <section class="content">

        <div class="row">
            <div class="col-xs-12">
                <div class="box">

                    <div class="row">
                        <div class="col-md-11">

                            <div class="box-header">
                                <h3 class="box-title"><B>Carga Académica:</B></h3>
                            </div>
                        </div>

                    </div>
                    <!-- /.box-header -->
                    <div class="box-body">
                        <div>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="input-item col-xs-12">
                                        <label for="CDperiodo">Périodo académico:
                                            <span class="required">*</span>
                                        </label>
                                    </div>
                                    <input type="hidden" name="docente" id="docente"
                                        value='<?php echo $_SESSION['IN_codigo_usuCA']?>'>
                                    <select class="form-control" id="periodo" name="periodo"></select>
                                </div>
                                <div class="col-md-8">
                                    <div class="input-item col-xs-12" style="margin-top: 25px;">
                                        <p class="help-block">
                                            Seleccione el périodo académico para visualizar la carga académica en los
                                            curso programados.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>



                    </div>
                </div>
            </div>
        </div>
        <div class="row">
           <div class="col-md-12" id="resultadoCarga" style="display:none">
                <div class="box">
                <ul class="nav nav-tabs">
                <li class="active"><a data-toggle="tab" href="#menu1"><i class="fa fa-calendar-check-o" style="font-size:24px"></i> Cargar Académica</a></li>
                <li><a data-toggle="tab" href="#menu2"> <i class="fa fa-handshake-o" style="font-size:24px"></i> Mi adenda</a></li>
            </ul>
          
                 <div class="tab-content">
                <div id="menu1" class="tab-pane fade in active">
                <table class="table table-hover table-striped table-condesed table-sm" id="tbl_cargadocente"
                        width="100%">
                        <thead class="titulo">
                            <tr>
                                <th>No</th>
                                <th>Curso</th>
                                <th>Salón</th>
                                <th>Sede</th>
                                <th>Programa</th>
                                <th>Horario</th>
                                <th>Dia</th>
                                <th>Módulo</th>


                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>

                </div>
                <div id="menu2" class="tab-pane fade">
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
    
            </div>

                </div>
            </div>
        </div>
    </section>

</div>
<script src="javascripts/gestionarcargadocente.js"></script>