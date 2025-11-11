<?php
session_start();
?>
<style>
    #impresionPDF {
        font-size: 12px;
    }

    #impresionPDF td,
    .campos th {
        padding-top: 2px !important;
        padding-bottom: 2px !important;
    }

    #impresionPDF tbody tr td,
    #impresionPDF thead tr th {
        border-bottom: 0.5px solid #D8D8D8;
        border-top: 0.5px solid #D8D8D8;
        border-left: 0.5px solid #D8D8D8;
        border-right: 0.5px solid #D8D8D8;
        padding-left: 4px;
        padding-right: 4px;
    }

    #impresionPDF tbody tr:first-child {
        border-top: 0;
    }

    #impresionPDF thead th {
        border-left: 0.5px solid #D8D8D8;
        border-right: 0.5px solid #D8D8D8;
    }

    .casilla-asistencia {
        border: .5px solid #D8D8D8;
        width: 10px;
        color: #D8D8D8;
    }

    tr .casilla-asistencia:first-child {
        width: 50px;
    }



    .tabla-corrector-pegas {
        display: block;
        width: max-content;
        height: 380px;
        overflow-y: auto;
        padding: 10px;
        right: 0;
        left: 0;
    }

    .tabla-corrector-pegas thead tr,
    .tabla-corrector-pegas tbody tr {
        width: 100% !important;
    }

    .grilla {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr 1fr 1fr 1fr 1fr;
        grid-template-rows: auto;
        gap: 10px;
    }
</style>
<div class="content-wrapper">
    <input type="hidden" name="SNotaMinima" id="SNotaMinima" value="3.2">
    <input type="hidden" name="SNotaMaxima" id="SNotaMaxima" value="5.0">
    <section class="content">
        <div class="row">
            <div class="col-xs-12">
                <ul class="nav nav-tabs">
                    <li class="active"><a data-toggle="tab" href="#opcion1"> Registro de asistencia</a></li>
                    <li class=""><a data-toggle="tab" href="#opcion2"> Registro de notas</a></li>
                </ul>
                <div class="tab-content">
                    <div id="opcion1" class="tab-pane fade in active">
                        <div class="box">
                            <!-- <div class="box-header">
                                <div class="row">
                                    <div class="col-md-12">
                                        <h3 class="box-title"><B>Registro de asistencia </B></h3>
                                    </div>
                                </div>
                            </div> -->
                            <div class="box-body">
                                <div class="col-md-12">
                                    <ul class="nav nav-tabs">
                                        <li class="active"><a data-toggle="tab" href="#opcion3"> Planilla asistencia docente</a></li>
                                        <li class=""><a data-toggle="tab" href="#opcion4"> Reporte por programa</a></li>
                                        <li class=""><a data-toggle="tab" href="#opcion5"> Reporte por colegio</a></li><!-- <?php if ($_SESSION['IN_codperfil'] != "22") { ?> --><!-- <?php } ?> -->
                                        <li class=""><a data-toggle="tab" href="#opcion6"> Reporte por grupo</a></li>
                                        <li class=""><a data-toggle="tab" href="#opcion7"> Reporte por docente</a></li>
                                    </ul>
                                    <div class="tab-content">
                                        <div id="opcion3" class="tab-pane fade in active">
                                            <br>
                                            <p class="help-block">Seleccione los parametros corespondientes a la asignacion que quiere ver</p>
                                            <div class="row">
                                                <div class="col-md-3">
                                                    <label>Periodo <span class="required">*</span></label>
                                                    <select style="width: 100%;" class="form-control select2" id="periodo" name="periodo">
                                                        <option value="">Seleccione périodo...</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-6">
                                                    <label>Programa <span class="required">*</span></label>
                                                    <select class="form-control select2" style="width: 100%;" id="programa" name="programa">
                                                        <option value="">Seleccione programa...</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-3">
                                                    <label>Grupo <span class="required">*</span></label>
                                                    <select class="form-control select2" id="curso" name="curso" style="width: 100%;">
                                                        <option value="">Seleccione curso...</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <br>
                                            <div id="resultado">
                                                <div class="col-md-12">
                                                    <br>
                                                    <button class="btn btn-danger" id="btn_imprimir_pdf" onclick="imprimirPdf(impresionPDF, this)">PDF</button>
                                                    <button class="btn btn-success" id="btn_imprimir_pdf" onclick="guardarExcel(tabla_oculta, this)">EXCEL</button>
                                                    <br><br>
                                                </div>
                                                <div id="impresionPDF" class="tabla-corrector-pegas" style="width: 100%;">
                                                    <table class="table table-hover table-condesed table-sm tablas__ " id="tbl_listaestudiantes" style="width:100% !important">
                                                        <thead>
                                                            <tr>
                                                                <th colspan="3" class="text-center" style="vertical-align: middle; padding-top: 2px; padding-bottom: 2px;"><img src="assets/images/soy_barranquilla.png" alt="soy_barranquilla.png" width="80px"></th>
                                                                <th colspan="10" class="text-center" style="vertical-align: middle; padding-top: 2px; padding-bottom: 2px;">INSTITUTO CENTRO DE SISTEMAS S. A. S.<br>PLANILLA DE ASISTENCIA</th>
                                                                <th colspan="1" class="text-center" style="vertical-align: middle; padding-top: 2px; padding-bottom: 2px;"><img src="assets/images/logoNuevo.png" alt="logoNuevo.png" width="80px"></th>
                                                            </tr>
                                                            <tr>
                                                                <th colspan="5" style="padding-top: 2px; padding-bottom: 2px;">PROGRAMA: <span class="span_programa">Nombre del programa</span></th>
                                                                <th colspan="2" rowspan="2" style="vertical-align: top; padding-top: 2px; padding-bottom: 2px;"><span>MODULO: <span class="span_modulo"></span></span></th>
                                                                <th colspan="5" style="padding-top: 2px; padding-bottom: 2px;">PERIODO: <span class="span_periodo"></span></th>
                                                                <th colspan="4" style="padding-top: 2px; padding-bottom: 2px;">FECHA INICIO: <span class="span_inicio"></span></th>
                                                            </tr>
                                                            <tr>
                                                                <th colspan="5" style="padding-top: 2px; padding-bottom: 2px;">DOCENTE: <span class="span_docente">Nombre del docente</span></th>
                                                                <th colspan="5" style="padding-top: 2px; padding-bottom: 2px;">CÓDIGO: <span class="span_curso"></span></th>
                                                                <th colspan="4" style="padding-top: 2px; padding-bottom: 2px;">FECHA FIN: <span class="span_fin"></span></th>
                                                            </tr>
                                                            <tr style="background-color: gray; padding-top: 2px; padding-bottom: 2px;" class="campos">
                                                                <th style="width: 10px; padding-top: 2px; padding-bottom: 2px;" class="text-center">#</th>
                                                                <th style="width: 10px; padding-top: 2px; padding-bottom: 2px;" class="text-center">IDENTIDAD</th>
                                                                <th style="width: 100px; padding-top: 2px; padding-bottom: 2px;" class="text-center">P<sup>er</sup> APELLIDO</th>
                                                                <th style="width: 100px; padding-top: 2px; padding-bottom: 2px;" class="text-center">S<sup>do</sup> APELLIDO</th>
                                                                <th style="width: 100px; padding-top: 2px; padding-bottom: 2px;" class="text-center">P<sup>er</sup> NOMBRE</th>
                                                                <th style="width: 100px; padding-top: 2px; padding-bottom: 2px;" class="text-center">S<sup>do</sup> NOMBRE</th>
                                                                <th style="width: 180px; padding-top: 2px; padding-bottom: 2px;" class="text-center">COLEGIO</th>
                                                                <th style="width: 130px; padding-top: 2px; padding-bottom: 2px;" class="text-center">TELÉFONO</th>
                                                                <th style="width: 10px; padding-top: 2px; padding-bottom: 2px;" class="text-center">S1</th>
                                                                <th style="width: 10px; padding-top: 2px; padding-bottom: 2px;" class="text-center">S2</th>
                                                                <th style="width: 10px; padding-top: 2px; padding-bottom: 2px;" class="text-center">S3</th>
                                                                <th style="width: 10px; padding-top: 2px; padding-bottom: 2px;" class="text-center">S4</th>
                                                                <th colspan="2" class="text-center" style="padding-top: 2px; padding-bottom: 2px;">OBSERVACIÓN</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                        </tbody>
                                                    </table>
                                                    <table class="tablas__" id="tabla_oculta" style="display: none;">
                                                        <thead>
                                                            <tr>
                                                                <th colspan="14">INSTITUTO CENTRO DE SISTEMAS S. A. S.</th>
                                                            </tr>
                                                            <tr>
                                                                <th colspan="14">PLANILLA DE ASISTENCIA</th>
                                                            </tr>
                                                            <tr>
                                                                <th colspan="5">PROGRAMA: <span class="span_programa">Nombre del programa</span></th>
                                                                <th colspan="2" rowspan="2"><span>MODULO: <span class="span_modulo"></span></span></th>
                                                                <th colspan="5">PERIODO: <span class="span_periodo"></span></th>
                                                                <th colspan="2">FECHA INICIO: <span class="span_inicio"></span></th>
                                                            </tr>
                                                            <tr>
                                                                <th colspan="5">DOCENTE: <span class="span_docente">Nombre del docente</span></th>
                                                                <th colspan="5">CÓDIGO: <span class="span_curso"></span></th>
                                                                <th colspan="2">FECHA FIN: <span class="span_fin"></span></th>
                                                            </tr>
                                                            <tr>
                                                                <th>#</th>
                                                                <th>IDENTIDAD</th>
                                                                <th>PRIMER APELLIDO</th>
                                                                <th>SEGUNDO APELLIDO</th>
                                                                <th>PRIMER NOMBRE</th>
                                                                <th>SEGUNDO NOMBRE</th>
                                                                <th>COLEGIO</th>
                                                                <th>TELÉFONO</th>
                                                                <th>S1</th>
                                                                <th>S2</th>
                                                                <th>S3</th>
                                                                <th>S4</th>
                                                                <th colspan="2">OBSERVACIÓN</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="tab-pane" id="opcion4">
                                            <br>
                                            <div class="row">
                                                <div class="col-md-3">
                                                    <label>Programa: <span class="required">*</span></label>
                                                    <select style="width: 100%;" name="programa_general" id="programa_general" class="form-control select2">
                                                        <option value="">Seleccione un programa...</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-3">
                                                    <label>Periodo: <span class="required">*</span></label>
                                                    <select style="width: 100%;" name="periodo_general" id="periodo_general" class="form-control select2">
                                                        <option value="">Seleccione un periodo...</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <br>
                                            <div id="listarPorProgramaPeriodo">
                                                <div class="col-md-12">
                                                    <br>
                                                    <button class="btn btn-success" onclick="guardarExcel(tabla_oculta_programa_periodo_general, this)">EXCEL</button>
                                                    <br><br>
                                                </div>
                                                <div id="impresionPDF_listarPorProgramaPeriodo" class="tabla-corrector-pegas" style="width: 100%;">
                                                    <table class="table table-condensed" id="tabla_oculta_programa_periodo_general"><!--  style="display: none;" -->
                                                        <thead>
                                                            <tr>
                                                                <th colspan="100%">INSTITUTO CENTRO DE SISTEMAS S. A. S.</th>
                                                            </tr>
                                                            <tr>
                                                                <th colspan="100%">REPORTE DE ASISTENCIAS POR PROGRAMA Y PERIODO</th>
                                                            </tr>
                                                            <tr>
                                                                <th colspan="3">PROGRAMA: <span class="span_programa_p_g"></span></th>
                                                                <th colspan="3">PERIODO: <span class="span_periodo_p_g"></span></th>
                                                                <th colspan="3">FECHA INICIO: <span class="span_inicio_p_g"></span></th>
                                                                <th colspan="3">FECHA FIN: <span class="span_fin_p_g"></span></th>
                                                            </tr>
                                                            <tr>
                                                                <th>IDENTIDAD</th>
                                                                <th>PRIMER APELLIDO</th>
                                                                <th>SEGUNDO APELLIDO</th>
                                                                <th>PRIMER NOMBRE</th>
                                                                <th>SEGUNDO NOMBRE</th>
                                                                <th>MODULO</th>
                                                                <th>GRUPO</th>
                                                                <th>DOCENTE</th>
                                                                <th>COLEGIO</th>
                                                                <th>TOTAL ASISTENCIAS</th>
                                                                <th>TOTAL INASISTENCIAS</th>
                                                                <th>TOTAL CLASES REPORTADAS POR EL DOCENTE EN EL PERIODO</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                        </tbody>
                                                        <tfoot>
                                                            <tr>
                                                                <td colspan="9">Total:</td>
                                                                <td><span class="t_total_asistencias_p_g"></span></td>
                                                                <td><span class="t_total_inasistencias_p_g"></span></td>
                                                                <td><span class="t_total_p_g"></span></td>
                                                            </tr>
                                                            <tr>
                                                                <td colspan="9">Porcentaje:</td>
                                                                <td><span class="p_total_asistencias_p_g"></span></td>
                                                                <td><span class="p_total_inasistencias_p_g"></span></td>
                                                                <td></td>
                                                            </tr>
                                                        </tfoot>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="tab-pane" id="opcion5"><!-- <?php if ($_SESSION['IN_codperfil'] != "22") { ?> --><!-- <?php } ?> -->
                                            <br>
                                            <ul class="nav nav-tabs">
                                                <li class="active"><a data-toggle="tab" href="#principal"> Reporte individual</a></li>
                                                <li class=""><a data-toggle="tab" href="#secundario"> Reporte varios</a></li>
                                            </ul>
                                            <div class="tab-content">
                                                <div id="principal" class="tab-pane fade in active">
                                                    <br>
                                                    <div class="row">
                                                        <div class="col-md-3">
                                                            <label>Colegio: <span class="required">*</span></label>
                                                            <select style="width: 100%;" name="colegio_general" id="colegio_general" class="form-control select2">
                                                                <option value="">Seleccione un programa...</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label>Periodo: <span class="required">*</span></label>
                                                            <select style="width: 100%;" name="periodo_general_colegio" id="periodo_general_colegio" class="form-control select2">
                                                                <option value="">Seleccione un periodo...</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <br>
                                                    <div id="listarPorColegioGeneral" style="display: none;">
                                                        <div class="col-md-12">
                                                            <br>
                                                            <button class="btn btn-success" onclick="guardarExcel(tabla_oculta_colegio_periodogeneral, this)">EXCEL</button>
                                                            <br><br>
                                                        </div>
                                                        <div id="impresionPDF_listarPorColegioGeneral" class="tabla-corrector-pegas" style="width: 100%;">
                                                            <table class="table table-bordered" id="tabla_oculta_colegio_periodogeneral"><!--  style="display: none;" -->
                                                                <thead>
                                                                    <tr>
                                                                        <th colspan="100%">INSTITUTO CENTRO DE SISTEMAS S. A. S.</th>
                                                                    </tr>
                                                                    <tr>
                                                                        <th colspan="100%">REPORTE DE ASISTENCIAS POR COLEGIO Y PERIODO</th>
                                                                    </tr>
                                                                    <tr>
                                                                        <th colspan="3">PERIODO: <span class="span_periodo_c_g"></span></th>
                                                                        <th colspan="3">FECHA INICIO: <span class="span_inicio_c_g"></span></th>
                                                                        <th id="columna_final_c_g" colspan="3">FECHA FIN: <span class="span_fin_c_g"></span></th>
                                                                    </tr>
                                                                    <tr class="cabecera_principal">
                                                                        <th>IDENTIDAD</th>
                                                                        <th>TELÉFONO</th>
                                                                        <th>PRIMER APELLIDO</th>
                                                                        <th>SEGUNDO APELLIDO</th>
                                                                        <th>PRIMER NOMBRE</th>
                                                                        <th>SEGUNDO NOMBRE</th>
                                                                        <th>ACUDIENTE</th>
                                                                        <th>TELÉFONO DEL ACUDIENTE</th>
                                                                        <th>PROGRAMA</th>
                                                                        <th>MÓDULO</th>
                                                                        <th>GRUPO</th>
                                                                        <th>DOCENTE</th>
                                                                        <th>TOTAL ASISTENCIAS</th>
                                                                        <th>TOTAL INASISTENCIAS</th>
                                                                        <th>TOTAL CLASES REPORTADAS POR EL DOCENTE EN EL PERIODO</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="tab-pane" id="secundario">
                                                    <br>
                                                    <div class="row">
                                                        <div class="col-md-4">
                                                            <label>Colegio:</label>
                                                            <select style="width: 100%;" name="colegio_general_varios" id="colegio_general_varios" class="form-control select2">
                                                                <option value="">Seleccione un programa...</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <label style="color: transparent;">Colegio:</label><br>
                                                            <button class="btn btn-primary" id="btn_consultar_periodo_general_colegio_varios" onclick="consultar_periodo_general_colegio_varios()" disabled>Consultar</button>
                                                            <button style="display: none;" id="excel_consultar_periodo_general_colegio_varios" class="btn btn-success" onclick="guardarExcel(tabla_periodo_general_colegio_varios, this)">EXCEL</button>
                                                        </div>
                                                        <input type="hidden" id="variable_periodo_general_colegio_varios">
                                                        <div class="col-md-12" id="div_periodo_general_colegio_varios" style="display: none;">
                                                            <label>Elija los periodos a listar</label><br>
                                                            <div class="col-md-12 grilla periodo_general_colegio_varios"></div>
                                                        </div>
                                                        <div class="listar_periodo_general_colegio_varios" style="display: none;">
                                                            <table id="tabla_periodo_general_colegio_varios" class="table table-bordered tabla-corrector-pegas">
                                                                <thead></thead>
                                                                <tbody></tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                    <br>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="tab-pane" id="opcion6">
                                            <br>
                                            <div class="row">
                                                <div class="col-md-3">
                                                    <label>Grupo: <span class="required">*</span></label>
                                                    <select style="width: 100%;" name="grupo_general" id="grupo_general" class="form-control select2">
                                                        <option value="">Seleccione un grupo...</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-6">
                                                    <label>Periodo: <span class="required">*</span></label>
                                                    <select style="width: 100%;" name="curso_general" id="curso_general" class="form-control select2">
                                                        <option value="">Seleccione un periodo...</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <style>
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
                                                    grid-template-columns: 1fr 1fr 1fr;
                                                    grid-template-rows: 1fr;
                                                    gap: 4px;
                                                    font-size: 18px;
                                                    font-weight: bold;
                                                    justify-items: center;
                                                    align-items: center;
                                                }
                                            </style>
                                            <div id="listarPorCursoGeneral" style="display: none;">
                                                <div class="row">
                                                    <br>
                                                    <div class="col-md-12">
                                                        <button class="btn btn-success" id="btn_excel_curso_general" onclick="guardarExcel(tabla_oculta_curso_periodo_general, this)">EXCEL</button>
                                                    </div>
                                                    <br><br>
                                                </div>
                                                <div class="tabla-corrector-pegas" style="width: 100%;">
                                                    <table class="table table-bordered table-hover estilo-tabla-asistencia" id="asistencia-curso">
                                                        <thead class="titulo"></thead>
                                                        <tbody></tbody>
                                                    </table>
                                                </div>
                                                <div id="impresionPDF_listarPorCursoGeneral">
                                                    <table id="tabla_oculta_curso_periodo_general" style="display: none;">
                                                        <thead></thead>
                                                        <tbody></tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="tab-pane" id="opcion7">
                                            <br>
                                            <ul class="nav nav-tabs">
                                                <li class="active"><a data-toggle="tab" href="#opcion8"> Por grupo</a></li>
                                                <li class=""><a data-toggle="tab" href="#opcion9"> General</a></li>
                                            </ul>
                                            <div class="tab-content">
                                                <div class="tab-pane fade in active" id="opcion8">
                                                    <br>
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <label>Docente: <span class="required">*</span></label>
                                                            <select style="width: 100%;" name="campo_docente" id="campo_docente" class="form-control select2">
                                                                <option value="">Seleccione un docente...</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label>Período: <span class="required">*</span></label>
                                                            <select style="width: 100%;" name="periodo_docente" id="periodo_docente" class="form-control select2">
                                                                <option value="">Seleccione un periodo...</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label>Grupo: <span class="required">*</span></label>
                                                            <select style="width: 100%;" name="curso_docente" id="curso_docente" class="form-control select2">
                                                                <option value="">Seleccione un grupo...</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div id="listarPorDocentePeriodo" style="display: none;">
                                                        <div class="row">
                                                            <br>
                                                            <div class="col-md-12">
                                                                <button class="btn btn-success" id="btn_excel_curso_general" onclick="guardarExcel(tabla_oculta_docente_curso_periodo, this)">EXCEL</button>
                                                            </div>
                                                            <br><br>
                                                        </div>
                                                        <div class="tabla-corrector-pegas" style="width: 100%;">
                                                            <table class="table table-bordered table-hover estilo-tabla-asistencia" id="asistencia-docente-curso">
                                                                <thead class="titulo"></thead>
                                                                <tbody></tbody>
                                                            </table>
                                                        </div>
                                                        <div id="impresionPDF_listarPorDocenteCursoPeriodo" style="display: none;">
                                                            <table id="tabla_oculta_docente_curso_periodo">
                                                                <thead></thead>
                                                                <tbody></tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="tab-pane fade" id="opcion9">
                                                    <br>
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <label>Docente: <span class="required">*</span></label>
                                                            <select style="width: 100%;" name="docente_general" id="docente_general" class="form-control select2">
                                                                <option value="">Seleccione un docente...</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label>Período: <span class="required">*</span></label>
                                                            <select style="width: 100%;" name="periodo_docente_general" id="periodo_docente_general" class="form-control select2">
                                                                <option value="">Seleccione un periodo...</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <br>
                                                    <div class="bg-red">
                                                        Muy pronto estara disponible ten paciencia
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id="opcion2" class="tab-pane">
                        <div class="box">
                            <!-- <div class="box-header">
                                <div class="row">
                                    <div class="col-md-12">
                                        <h3 class="box-title"><B>Registro de notas </B></h3>
                                    </div>
                                </div>
                            </div> -->
                            <div class="box-body">
                                <ul class="nav nav-tabs">
                                    <li class="active"><a data-toggle="tab" href="#opcion10"> Reporte por grupo</a></li>
                                    <!-- <li class=""><a data-toggle="tab" href="#opcion11"> Por docente</a></li> -->
                                    <li class=""><a data-toggle="tab" href="#opcion12"> Reporte por programa</a></li>
                                </ul>
                                <div class="tab-content">
                                    <div class="tab-pane fade in active" id="opcion10">
                                        <br>
                                        <div class="row">
                                            <div class="col-md-3">
                                                <label>Docente: <span class="required">*</span></label>
                                                <select style="width: 100%;" name="docente_notas" id="docente_notas" class="form-control select2">
                                                    <option value="">Seleccione un docente...</option>
                                                </select>
                                            </div>
                                            <div class="col-md-3">
                                                <label>Período: <span class="required">*</span></label>
                                                <select style="width: 100%;" name="docente_periodo_notas" id="docente_periodo_notas" class="form-control select2">
                                                    <option value="">Seleccione un periodo...</option>
                                                </select>
                                            </div>
                                            <div class="col-md-3">
                                                <label>Grupo: <span class="required">*</span></label>
                                                <select style="width: 100%;" name="docente_curso_notas" id="docente_curso_notas" class="form-control select2">
                                                    <option value="">Seleccione un grupo...</option>
                                                </select>
                                            </div>
                                            <div class="col-md-3">
                                                <label>Modulo: <span class="required">*</span></label>
                                                <select style="width: 100%;" name="docente_modulo_notas" id="docente_modulo_notas" class="form-control select2">
                                                    <option value="">Seleccione un Modulo...</option>
                                                </select>
                                            </div>

                                        </div>
                                        <div class="row" id="div_tbl_notas_curso" style="display: none;">
                                            <br>
                                            <button class="btn btn-success" onclick="guardarExcel(tbl_notas_curso, this);" style="margin-left: 10px;">EXCEL</button>
                                            <br>
                                            <br>
                                            <div class="tabla-corrector-pegas" style="width: 100%;">
                                                <table id="tbl_notas_curso" class="table table-bordered">
                                                    <thead>
                                                        <tr>
                                                            <th colspan="3">
                                                                <div class="info_curso_notas"></div>
                                                            </th>
                                                            <th style="text-align:center">20_%</th>
                                                            <th style="text-align:center">40_%</th>
                                                            <th style="text-align:center">40_%</th>
                                                            <th style="text-align:center">100_%</th>
                                                        </tr>
                                                        <tr>
                                                            <th>#</th>
                                                            <th>IDENTIDAD</th>
                                                            <th>APELLIDOS - NOMBRES</th>
                                                            <th style="text-align:center">CONOCIMIENTO</th>
                                                            <th style="text-align:center">DESEMPEÑO</th>
                                                            <th style="text-align:center">PRODUCTO</th>
                                                            <th style="text-align:center">DEF.</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody></tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- <div class="tab-pane" id="opcion11">
                                        <br>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label>Docente: <span class="required">*</span></label>
                                                <select style="width: 100%;" name="docente_general_notas" id="docente_general_notas" class="form-control select2">
                                                    <option value="">Seleccione un docente...</option>
                                                </select>
                                            </div>
                                            <div class="col-md-3">
                                                <label>Período: <span class="required">*</span></label>
                                                <select style="width: 100%;" name="periodo_docente_general_notas" id="periodo_docente_general_notas" class="form-control select2">
                                                    <option value="">Seleccione un periodo...</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div> -->
                                    <div class="tab-pane" id="opcion12">
                                        <br>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label>Programa: <span class="required">*</span></label>
                                                <select style="width: 100%;" name="programa_general_notas" id="programa_general_notas" class="form-control select2">
                                                    <option value="">Seleccione un docente...</option>
                                                </select>
                                            </div>
                                            <div class="col-md-3">
                                                <label>Período: <span class="required">*</span></label>
                                                <select style="width: 100%;" name="periodo_programa_general_notas" id="periodo_programa_general_notas" class="form-control select2">
                                                    <option value="">Seleccione un periodo...</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="row" id="div_tbl_notas_programa" style="display: none;">
                                            <br>
                                            <button class="btn btn-success" onclick="guardarExcel(tbl_notas_programa, this);" style="margin-left: 10px;">EXCEL</button>
                                            <br>
                                            <br>
                                            <div class="tabla-corrector-pegas" style="width: 100%;">
                                                <table id="tbl_notas_programa" class="table table-bordered">
                                                    <thead>
                                                        <tr>
                                                            <th colspan="4">
                                                                <div class="info_curso_notas_programa"></div>
                                                            </th>
                                                            <th style="text-align:center">20_%</th>
                                                            <th style="text-align:center">40_%</th>
                                                            <th style="text-align:center">40_%</th>
                                                            <th style="text-align:center">100_%</th>
                                                        </tr>
                                                        <tr>
                                                            <th>#</th>
                                                            <th>IDENTIDAD</th>
                                                            <th>APELLIDOS - NOMBRES</th>
                                                            <th>MODULO</th>
                                                            <th style="text-align:center">CONOCIMIENTO</th>
                                                            <th style="text-align:center">DESEMPEÑO</th>
                                                            <th style="text-align:center">PRODUCTO</th>
                                                            <th style="text-align:center">DEF.</th>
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
    </section>
</div>

<div class="modal fade" id="modal_comentarios_docente">
    <div class="modal-dialog" style="width:38vw">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><B>Comentarios del docente</B></h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <textarea style="resize: vertical;" name="comentarios_docente" id="comentarios_docente" class="form-control"></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger pull-left" data-dismiss="modal">OK</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
</div>

<div class="modal fade" id="modal_seguimiento">
    <div class="modal-dialog" style="width:38vw">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><B>Seguimiento</B></h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <input type="hidden" id="id_seguimiento">
                        <textarea style="resize: vertical;" name="comentarios_seguimiento" id="comentarios_seguimiento" class="form-control"></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger pull-left" data-dismiss="modal">CERRAR</button>
                <button type="button" class="btn btn-success pull-rigth" id="btn-guardar-seguimiento" onclick="guardarSeguimiento()">GUARDAR</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
</div>

<script src="javascripts/gestionarlistadoscursos.js?v=<?php echo time(); ?>"></script>