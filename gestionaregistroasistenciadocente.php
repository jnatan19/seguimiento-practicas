<?php session_start() ?>
<style>
    .space-betwen {
        display: flex;
        justify-content: space-between;
    }

    #tbl_listaestudiantes tbody tr td,
    #tbl_listaestudiantes thead tr th {
        vertical-align: middle;
        padding-top: 1px;
        padding-bottom: 1px;
    }

    #tbl_listaestudiantes tbody tr td input {
        border: 0;
        border-color: transparent;
        width: 200px !important;
        padding: 1px 2px 1px 2px !important;
    }

    #tbl_listaestudiantes tbody tr td select {
        border: 0;
        border-color: transparent;
        width: 42px !important;
        padding: 1px 2px 1px 2px !important;
    }


    #tbl_listaestudiantes_totalAsistencais tbody tr td,
    #tbl_listaestudiantes_totalAsistencais thead tr th {
        vertical-align: middle;
        padding-top: 1px;
        padding-bottom: 1px;
    }

    #tbl_listaestudiantes_totalAsistencais tbody tr td input {
        border: 0;
        border-color: transparent;
        width: 190px !important;
    }

    #tbl_listaestudiantes_totalAsistencais tbody tr td select {
        border: 0;
        border-color: transparent;
        width: 110px !important;
    }


    .estilo-tabla-asistencia tbody tr td,
    .estilo-tabla-asistencia thead tr th {
        vertical-align: middle;
    }

    .marcar_seguimiento {
        color: orange;
    }

    .cuadroicono .fa.fa-times {
        color: #C0392B;
    }

    .cuadroicono .fa.fa-check {
        color: #58D68D;
    }

    .cuadroicono .fa.fa-pulse {
        color: #D35400;
    }

    .elementos-check {
        cursor: pointer;
    }

    .cuadroicono {
        display: grid;
        grid-template-columns: 1fr 1fr;
        grid-template-rows: 1fr;
        gap: 4px;
        font-size: 18px;
        font-weight: bold;
        justify-items: center;
        align-items: center;
    }
</style>
<div class="content-wrapper">
    <section class="content">
        <div class="row">
            <div class="col-xs-12">
                <div class="box">
                    <div class="row">
                        <div class="col-md-11">
                            <div class="box-header">
                                <h3 class="box-title"><B>Registro de asistencia:</B></h3>
                            </div>
                        </div>
                    </div>
                    <div class="box-body">
                        <div class="row">
                            <div class="col-md-3">
                                <label for="CDperiodo">Periodo<span class="required">*</span></label>
                                <input type="hidden" name="Dadocente" id="Dadocente" value='<?php echo $_SESSION['IN_codigo_usuCA'] ?>'>
                                <select class="form-control" id="Daperiodo" name="Daperiodo">
                                    <option value="">Seleccione Periodo...</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="CDcurso">Grupo<span class="required">*</span></label>
                                <select class="form-control" id="Dacurso" name="Dacurso">
                                    <option value="">Seleccione Grupo...</option>
                                </select>
                            </div>
                            <!-- <div class="col-md-5">
                                <label for="CDmodulo">Modulo<span class="required">*</span></label>
                                <select class="form-control" id="Damodulo" name="Damodulo">
                                    <option value="">Seleccione Modulo...</option>
                                </select>
                            </div> -->
                        </div>
                        <br>
                        <div id="resultado" style="display:none">
                            <div class="btn btn-danger" title="Guardar PDF" onclick="imprimirPdf(home, this)" id="btn_impresion_pdf">PDF</div><br><br>
                            <div class="row">
                                <input type="hidden" name="Sacantidad" id="Sacantidad">
                            </div>
                            <br>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <ul class="nav nav-tabs">
                                                <li onclick="cambiarImpresion('home')" class="active"><a data-toggle="tab" href="#home"> Registro de asistencia</a></li>
                                                <li onclick="cambiarImpresion('op_c1')" class=""><a data-toggle="tab" href="#op_c1"> Registro general por periodo</a></li>
                                            </ul>
                                            <div class="tab-content">
                                                <div id="home" class="tab-pane fade in active">
                                                    <div class="row">
                                                        <div class="col-md-4">
                                                            <label for="programa">Programa académico:</label><br>
                                                            <span class="Aprograma"></span>
                                                        </div>

                                                        <div class="col-md-4">
                                                            <label for="docente">Docente:</label><br>
                                                            <span class="Adocente"></span>
                                                        </div>

                                                        <div class="col-md-4">
                                                            <label class="space-betwen"><span>Inicia</span><span>Finaliza</span></label>
                                                            <span id="" class="space-betwen Ahasta" style="margin-top: 0;"></span>
                                                        </div><br><br><br>
                                                        <div class="col-md-12">
                                                            <label for="docente">Módulos de formación:</label><br>
                                                            <span class="Amodulo"></span>
                                                        </div><br><br><br>
                                                        <div class="col-md-6">
                                                            <div class="row">
                                                                <div class="col-md-6"><label class="label label-default">T. Estudiantes: </label></div>
                                                                <div class="col-md-6"><label id="" class="label label-default t_e"></label></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <br>
                                                    <table class="table table-hover table-bordered table-condesed table-sm estilo-tabla-asistencia" id="tbl_listaestudiantes" width="100%">
                                                        <thead class="bg-primary"></thead>
                                                        <tbody></tbody>
                                                    </table>
                                                </div>
                                                <div id="op_c1" class="tab-pane">
                                                    <div class="row">
                                                        <div class="col-md-4">
                                                            <label for="programa">Programa académico:</label><br>
                                                            <span class="Aprograma"></span>
                                                        </div>

                                                        <div class="col-md-4">
                                                            <label for="docente">Docente:</label><br>
                                                            <span class="Adocente"></span>
                                                        </div>

                                                        <div class="col-md-4">
                                                            <label class="space-betwen"><span>Inicia</span><span>Finaliza</span></label>
                                                            <span id="" class="space-betwen Ahasta" style="margin-top: 0;"></span>
                                                        </div><br><br><br>
                                                        <div class="col-md-12">
                                                            <label for="docente">Módulos de formación:</label><br>
                                                            <span class="Amodulo"></span>
                                                        </div>
                                                    </div>
                                                    <br>
                                                    <table class="table table-hover  table-condesed table-sm" id="tbl_listaestudiantes_totalAsistencais" width="100%">
                                                        <thead class="bg-primary">
                                                            <tr>
                                                                <th>No</th>
                                                                <th>Identidad</th>
                                                                <th>Apellidos Nombres</th>
                                                                <th>Colegio</th>
                                                                <th>Asistencias</th>
                                                                <th>Inasistencias</th>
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
            </div>


            <div class="modal fade" id="modalobservacion">
                <div class="modal-dialog" style="width:38vw">
                    <div class="modal-content  modal-md">
                        <div class="modal-header bg-primary">
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span></button>
                            <h4 class="modal-title"><B>Observación <span id="el_dia_comentar"></span></B></h4>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <section>
                                    <input type="hidden" name="Rasistencia" id="Rasistencia">
                                    <div class="col-md-12">
                                        <strong><span class="label label-default" id="Nombre"></span></strong>
                                    </div>
                                    <div class="col-md-12">
                                        <label></label>
                                        <textarea maxlength="145" style="resize: vertical;" class="form-control" rows="5" name="Robservacion" id="Robservacion"></textarea>
                                    </div>
                                </section>
                            </div>

                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                            <button type="button" class="btn btn-primary" onclick="guardarComentario();">Aceptar</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>




<script src="javascripts/gestionaregistroasistenciadocente.js?v=hola"></script>