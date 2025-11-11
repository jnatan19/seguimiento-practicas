<?php session_start() ?>
<style>
    table tbody tr td,
    table thead tr th {
        vertical-align: middle !important;
        padding: 1px 4px 1px 4px !important;
    }

    table tbody tr td input {
        width: 35px !important;
        border: none;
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
                                <h3 class="box-title"><B>Registro de notas:</B></h3>
                            </div>
                        </div>

                    </div>
                    <div class="box-body">
                        <div class="row">
                            <div class="col-md-3">
                                <label for="CDperiodo">Periodo <span class="required">*</span></label>
                                <input type="hidden" name="Dndocente" id="Dndocente" value='<?php echo $_SESSION['IN_codigo_usuCA'] ?>'>
                                <select class="form-control" id="Dnperiodo" name="Dnperiodo">
                                    <option value="">Seleccione périodo...</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="CDcurso">Curso <span class="required">*</span></label>
                                <select class="form-control" id="Dncurso" name="Dncurso">
                                    <option value="">Seleccione grupo...</option>
                                </select>
                            </div>
                            <div class="col-md-5">
                                <label for="CDmodulo">Modulo<span class="required">*</span></label>
                                <select class="form-control" id="Dnmodulo" name="Dnmodulo">
                                    <option value="">Seleccione Modulo...</option>
                                </select>
                            </div>
                        </div>
                        <br>
                        <div id="resultado" style="display:none">
                            <div class="btn btn-danger" id="btn_imprimir" onclick="imprimirPdf(impresion, btn_imprimir)">PDF</div><br><br>
                            <div class="" id="impresion">
                                <div class="row">
                                    <div class="col-md-6">
                                        <label for="programa">Programa: <span id="Sprograma"></span></label>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="periodo">Périodo: <span id="Speriodo"></span></label>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="curso">Grupo: <span id="Scurso"></span></label>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="docente">Docente: <span id="Sdocente"></span></label>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="docente">Modulo: <span id="Smodulo"></span></label>
                                    </div>
                                </div>
                                <div class="row">
                                    <input type="hidden" name="SNotaMaxima" id="SNotaMaxima">
                                    <input type="hidden" name="SNotaMinima" id="SNotaMinima">
                                    <input type="hidden" name="Scantidad" id="Scantidad">
                                </div>
                                <div class="row">
                                    <div class="col-md-12 col-xs-12">
                                        <table class="table table-striped table-sm" id="tbl_listaestudiantes" width="100%">
                                            <thead>
                                                <tr>
                                                    <th></th>
                                                    <th></th>
                                                    <th></th>
                                                    <th style="text-align:center" id="PorConocimiento"></th>
                                                    <th style="text-align:center" id="PorDesempeno"></th>
                                                    <th style="text-align:center" id="PorProducto"></th>
                                                    <th colspan="2" style="text-align:center">100%</th>
                                                </tr>
                                                <tr>
                                                    <th style="vertical-align: middle; width: 5px; text-align: left;">No</th>
                                                    <th style="vertical-align: middle; width: 10px;">IDENTIDAD</th>
                                                    <th style="vertical-align: middle; width: 320px;">APELLIDOS - NOMBRES</th>
                                                    <th style="vertical-align: middle; text-align: center; width: 50px !important;" id="ParCon"></th>
                                                    <th style="vertical-align: middle; text-align: center; width: 50px !important;" id="ParDes"></th>
                                                    <th style="vertical-align: middle; text-align: center; width: 50px !important;" id="ParPro"></th>
                                                    <th style="vertical-align: middle; width: 50px; text-align: center" style="text-align: center;"> DEF.</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </section>
</div>
<script src="javascripts/gestionaregistronotasdocente.js?v=hola"></script>