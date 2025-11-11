<div class="content-wrapper">
    <style>
        /*  */
        .input-group-sm>.btn.btn-info,
        .input-group-sm>.textarea-madeHome {
            height: 30px;
            padding: 5px 10px;
            font-size: 12px;
            line-height: 1.5;
            border-radius: 3px;
        }

        .input-group-sm>.btn.btn-info,
        .input-group-sm.textarea-madeHome {
            height: 30px;
            padding: 5px 10px;
            font-size: 12px;
            line-height: 1.5;
            border-radius: 3px;
        }

        /*  */
        /*  */
        .alert-danger .alert-link {
            color: #fff !important;
        }

        .classes,
        .classes_1,
        .enlazado {
            color: blue;
            text-decoration: underline solid blue;
            cursor: pointer;
        }

        .warning-1 {
            color: white;
            margin: 3px;
            padding: 3px;
            border-radius: 3px;
            background-color: #F3AB2C;
        }

        .danger-1 {
            color: white;
            margin: 3px;
            padding: 3px;
            border-radius: 3px;
            background-color: #F32C2C;
        }

        .reduce-ir-derecha {
            width: 10px;
        }

        .success-1 {
            color: white;
            margin: 3px;
            padding: 3px;
            border-radius: 3px;
            background-color: #57CD4F;
        }

        .es-btn {
            cursor: pointer;
        }

        .es-btn:hover {
            filter: brightness(130%);
        }

        .classes:hover,
        .classes_1:hover,
        .enlazado:hover {
            color: #337ab7;
            text-decoration: underline solid #337ab7;
        }

        .big-letters {
            font-size: medium;
        }

        .content-textarea-madeHome {
            min-width: 100px;
            max-width: 100%;
            display: inline-block;
            padding-right: 15px;
            padding-left: 15px;
            margin: auto;
        }

        .textarea-madeHome {
            border: 1px solid #ccc;
            border-radius: 4px;
            background-color: #fff;
            width: 100%;
            padding: 6px 12px;
            color: #555;
            -webkit-box-shadow: inset 0 1px 1px rgb(0 0 0 / 8%);
            box-shadow: inset 0 1px 1px rgb(0 0 0 / 8%);
            -webkit-transition: border-color ease-in-out .15s, -webkit-box-shadow ease-in-out .15s;
            -o-transition: border-color ease-in-out .15s, box-shadow ease-in-out .15s;
            transition: border-color ease-in-out .15s, box-shadow ease-in-out .15s;
        }

        /*  */

        .agregar-pago {
            font-size: large;
            display: block;
            padding: 10px;
            margin: 10px 0px;
            color: #ffffff;
            background-color: #337ab7;
            font-weight: bold;
            border-radius: 5px;
        }

        .span-required {
            color: red;
        }

        .span-success {
            color: green;
        }

        .bs-callout {
            /* display: grid; */
            /* grid-template-columns: 10% repeat(3, 1fr) 10%; */
            /* grid-template-columns: 80% 20%;
            grid-template-rows: 100%;
            align-items: center;
            padding: 10px; */
            margin: 10px 0;
            border: 1px solid #eee;
            border-left-width: 5px;
            border-radius: 3px;
            cursor: pointer;
        }

        .bs-callout:hover {
            background-color: #ccc;
        }

        .bs-callout div {
            padding: 7px;
        }

        .bs-callout-info {
            border-left-color: #1b809e;
        }

        .bs-callout-danger {
            border-left-color: #ce4844;
        }

        .bs-callout-warning {
            border-left-color: #aa6708;
        }

        .bs-callout-info h4 {
            color: #1b809e;
        }

        .bs-callout-danger h4 {
            color: #ce4844;
        }

        .bs-callout-warning h4 {
            color: #aa6708;
        }

        .bs-callout-info label {
            color: #1b809e;
            font-size: medium;
            width: 100%;
            cursor: pointer;
        }

        .bs-callout-danger label {
            color: #ce4844;
            font-size: medium;
            width: 100%;
            cursor: pointer;
        }

        .bs-callout-warning label {
            color: #aa6708;
            font-size: medium;
            width: 100%;
            cursor: pointer;
        }

        .resaltado-letras {
            background-color: #F5CBA7;
        }

        /*  */
        .table-scroll {
            height: 200px;
            overflow: auto;
            scrollbar-width: none;
        }

        .table-scroll::-webkit-scrollbar {
            display: none;
        }

        /* Set header to stick to the top of the container. */
        .table-scroll thead th {
            position: sticky;
            top: 0;
        }

        .table-scroll table {
            border-collapse: collapse;
        }

        .table-scroll th {
            background: #337ab7;
        }

        /*  */
    </style>
    <section class="content" style="padding-bottom: 0%">
        <div class="row">
            <div class="col-xs-12">
                <div class="box">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="box-header">
                                <h1 class="box-title"><B>Gestionar pagos</B></h1>
                                <!-- <select name="unComboDePrueba" id="unComboDePrueba"></select> -->
                            </div>
                            <!-- <a href="DocumentosSiiga/7bca648f7f6eca9fbdff752437d773b1.pdf" download="logo.pdf">Download Text</a> -->
                        </div>
                        <div class="box-body">
                            <div class="col-md-12" id="contenido_menu">
                                <ul class="nav nav-pills btn-sm">
                                    <li class="active"><a data-toggle="tab" href="#home">Buscar Estudiante <i class="fa fa-user" style="font-size:16px"></i> </a></li>
                                    <li><a data-toggle="tab" id="op1" href="#menu1">Reportes globales <i class="fa fa-bars" style="font-size: 16px;"></i><span class="badge" id="Cinscrito"></span></a></li>
                                </ul>
                                <div class="tab-content">
                                    <!-- Pestaña 1 -->
                                    <div id="home" class="tab-pane fade in active">
                                        <!-- Cabecera -->
                                        <div class="row">
                                            <div class="col-md-12">
                                                <p class="help-block">Digite cualquiera de la siguiente información de búsqueda: nombres, apellidos, número de identidad</p>
                                                <p class="help-block">Presiona enter para buscar</p>
                                                <div class="input-group input-group-sm">
                                                    <input type="text" class="form-control" id="entrada_busqueda" autocomplete="off">
                                                    <div class="input-group-btn">
                                                        <button type="button" class="btn btn-primary" id="btn_universal">Buscar</button><!-- Modo agregar pago -->
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Cabecera -->
                                        <!-- Coincidencias -->

                                        <div id="coincidencias_buscador"></div>
                                        <!-- Coincidencias -->
                                    </div>
                                    <!-- Pestaña 1 -->
                                    <!-- Pestaña 2 -->
                                    <div id="menu1" class="tab-pane fade">

                                    </div>
                                    <!-- Pestaña 2 -->
                                </div>
                            </div>
                            <!-- <div class="col-md-12" id="vista_historial_pagos_estudiante" style="display:none">
                                <button id="btn_volver_1" class="btn btn-primary">Volver</button>
                                
                                <div id="">

                                </div>
                                
                            </div> -->
                            <div class="col-md-12" id="vista_agregar_pagos_estudiante" style="display:none">
                                <div class="row">
                                    <div class="col-md-12">
                                        <button id="btn_volver_2" class="btn btn-primary btn-sm pull-right">Volver</button>
                                    </div>
                                </div>
                                <!-- Campos -->
                                <div class="row">
                                    <div class="col-md-12">
                                        <h4 style="margin: 12px 0px !important;"><B id="titulo_modal_aggPago" style="font-weight: 900;"></B></h4>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 input-group-sm">
                                        <label>Programa:</label>
                                        <div id="programa_estudiante" class="resaltado-letras"></div>
                                    </div>
                                    <div class="col-md-2 input-group-sm">
                                        <label>Valor del programa:</label>
                                        <div id="valor_programa" class="resaltado-letras"></div>
                                    </div>
                                    <div class="col-md-2 input-group-sm">
                                        <label>Valor de la pension:</label>
                                        <div id="valor_pension" class="resaltado-letras"></div>
                                    </div>
                                    <div class="col-md-2 input-group-sm">
                                        <label>Programa con descuento:</label>
                                        <div id="valor_programa_descuento"></div>
                                    </div>
                                    <div class="col-md-2 input-group-sm">
                                        <label>Pension con descuento:</label>
                                        <div id="valor_pension_descuento"></div>
                                    </div>
                                    <div class="col-md-2 input-group-sm">
                                        <label>Valor del seguro:</label>
                                        <div id="valor_seguro"></div>
                                    </div>
                                    <div class="col-md-2 input-group-sm">
                                        <label>Saldo pendiente total:</label>
                                        <div id="saldo_pendiente" class="resaltado-letras"></div>
                                    </div>
                                </div>
                                <div class="row" style="cursor: not-allowed;">
                                    <div class="col-md-12 text-center">
                                        <h4 style="padding: 5px 0px !important; background-color: #1b809e; color: #ffffff; font-weight: 900;">
                                            SECCIÓN AGREGAR PAGOS
                                        </h4>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-2 input-group-sm">
                                        <label>Modo Pago: <span class="span-required">*</span></label>
                                        <select class="form-control" id="RmodoPago" name="RmodoPago">
                                            <option value=""> Seleccione ...</option>
                                            <option value="FINANCIADO">FINANCIADO</option>
                                            <option value="DIRECTO">DIRECTO</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3 input-group-sm">
                                        <label>Entidad: <span class="span-required">*</span></label>
                                        <select class="form-control" id="RentidadFinanciacion" name="RentidadFinanciacion" disabled>
                                            <option value="">Seleccione entidad financiacion...</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2 input-group-sm">
                                        <label>Dirección de pago <span class="span-required">*</span></label>
                                        <select name="direccion_concepto" id="direccion_concepto" class="form-control" disabled>
                                            <option value="">Seleccione una opción...</option>
                                            <option value="1">Pago programa</option>
                                            <option value="0">Otros pagos</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2 input-group-sm">
                                        <Label>Concepto <span class="span-required">*</span></Label>
                                        <select name="concepto_transaccion" id="concepto_transaccion" class="form-control" disabled>
                                            <option value="">Selecciona concepto de pago...</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3 input-group-sm" id="div_tipo_pago">
                                        <Label>Tipo de pago <span class="span-required">*</span></Label>
                                        <select name="tipo_transaccion" id="tipo_transaccion" class="form-control" disabled>
                                            <option value="">Selecciona tipo de pago...</option>
                                            <option value="1">ABONO</option>
                                            <option value="2">PAGO COMPLETO</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2 input-group-sm" id="div_periodo_pago" style="display: none;">
                                        <label>Periodo <span class="span-required">*</span></label>
                                        <select name="periodo_pago" id="periodo_pago" class="form-control" disabled>
                                            <option value="">Selecciona periodo...</option>
                                            <option value="1">Opción 1 ...</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2 input-group-sm">
                                        <Label>Monto o valor a cargar <span class="span-required">*</span></Label>
                                        <input type="text" name="monto_transaccion" id="monto_transaccion" class="form-control" autocomplete="false" disabled>
                                    </div>
                                    <div class="col-md-2 input-group-sm">
                                        <Label>Referencia de pago <span class="span-required">*</span></Label>
                                        <input type="text" name="referencia_transaccion" id="referencia_transaccion" class="form-control" autocomplete="false" disabled>
                                    </div>
                                    <div class="col-md-2 input-group-sm">
                                        <Label>Imagen/Soporte <small><small><span class="span-success">Opcional</span></small></small></Label><br>
                                        <div class="btn btn-info" style="width: 100%;" onclick="modalImagen();">Subir soporte</div>
                                    </div>
                                    <div class="col-md-4 input-group-sm content-textarea-madeHome">
                                        <label>Comentarios <small><small><span class="span-success">Opcional</span></small></small></label><br>
                                        <div class="input-group">
                                            <div title="b, u, i" id="comentarios_pago" contenteditable="true" class="textarea-madeHome"></div>
                                            <div class="input-group-btn">
                                                <button onclick="borrar__contenidoHTML(comentarios_pago, this);" title="Borrar comentarios" class="btn btn-small btn-danger fa fa-trash"></button>
                                            </div>
                                            <!-- <textarea name="comentarios_pago" id="comentarios_pago" rows="3" class="form-control" style="resize: vertical;"></textarea> -->
                                        </div>
                                    </div>
                                </div><br>
                                <div class="row">
                                    <div class="col-md-5">
                                        <div id="info_periodo" class="alert alert-danger"></div>
                                    </div>
                                </div>


                                <div class="row">
                                    <div class="col-md-12">
                                        <button id="btn-confirmar" type="button" class="btn btn-primary btn-sm pull-rigth altura-maxima" onclick="confirmarAgregarPago();" disabled>Guardar</button>
                                    </div>
                                </div>
                                <!-- Campos -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="content" id="resultados_individuales" style="margin-top: 0%; padding-top: 0%;padding-bottom: 0%;">
        <div class="row">
            <div class="col-xs-12">
                <div class="box">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="box-header">
                                <h1 class="box-title"><B>Historial</B></h1>
                            </div>
                        </div>
                        <div class="box-body">
                            <div class="col-md-12" id="contenido_historial">
                                <ul class="nav nav-pills btn-sm">
                                    <li class="active"><a data-toggle="tab" href="#general_periodo">Periodos</a></li>
                                    <li><a data-toggle="tab" href="#detalles_periodo">Detalles periodos</a></li>
                                    <li><a data-toggle="tab" href="#general_otros">Otros pagos</a></li>
                                    <li><a data-toggle="tab" href="#detalles_otros">Detalles otros pagos</a></li>
                                </ul>
                                <div class="tab-content">
                                    <!-- Pestaña 1 -->
                                    <div id="general_periodo" class="tab-pane fade in active">
                                        <div class="row">
                                            <div class="col-md-12 table-scroll">
                                                <table class="table table-responsive table-condensed">
                                                    <thead class="titulo">
                                                        <th>#</th>
                                                        <!-- <th>REFERENCIA</th> -->
                                                        <th>PERIODO</th>
                                                        <th>PAGADO</th>
                                                        <!-- <th>COMENTARIO</th>
                                                        <th>FECHA</th> -->
                                                        <th>ESTADO</th>
                                                        <th class="reduce-ir-izquierda">ACCION</th>
                                                    </thead>
                                                    <tbody id="general_periodo_tabla"></tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="detalles_periodo" class="tab-pane fade">
                                        <div class="row">
                                            <div class="col-md-12 table-scroll">
                                                <table class="table table-responsive table-condensed">
                                                    <thead class="titulo">
                                                        <th>#</th>
                                                        <th>REF</th>
                                                        <th>PERIODO</th>
                                                        <th>PAGADO</th>
                                                        <th>COMENTARIO</th>
                                                        <th>FECHA</th>
                                                        <th>ESTADO</th>
                                                        <th class="reduce-ir-izquierda">ACCION</th>
                                                    </thead>
                                                    <tbody id="detalles_periodo_tabla"></tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="general_otros" class="tab-pane fade">
                                        <div class="row">
                                            <div class="col-md-12 table-scroll">
                                                <table class="table table-responsive table-condensed">
                                                    <thead class="titulo">
                                                        <th>#</th>
                                                        <th>CONCEPTO</th>
                                                        <th>PAGADO</th>
                                                        <th>ESTADO</th>
                                                        <th class="reduce-ir-izquierda">ACCION</th>
                                                    </thead>
                                                    <tbody id="general_otros_tabla"></tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="detalles_otros" class="tab-pane fade">
                                        <div class="row">
                                            <div class="col-md-12 table-scroll">
                                                <table class="table table-responsive table-condensed">
                                                    <thead class="titulo">
                                                        <th>#</th>
                                                        <th>REF</th>
                                                        <th>CONCEPTO</th>
                                                        <th>PAGADO</th>
                                                        <th>COMENTARIO</th>
                                                        <th>FECHA</th>
                                                        <th>ESTADO</th>
                                                        <th class="reduce-ir-izquierda">ACCION</th>
                                                    </thead>
                                                    <tbody id="detalles_otros_tabla"></tbody>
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



    <div class="modal fade" id="modal_el_comentario" data-keyboard="false">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-body" id="cuerpo_modal_el_comentario">
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modal_informacion" data-keyboard="false">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title"><B id="titulo_modal_informacion"></B></h4>
                </div>
                <form>
                    <div class="modal-body" id="cuerpo_modal_informacion">

                    </div>
                </form>
                <div class="modal-footer">
                    <button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>
                    <!-- <button type="button" class="btn btn-primary" onclick="">Guardar</button> -->
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modal_aggPago" data-keyboard="false">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="modal-agregar-pago">
                    <div class="modal-body" id="cuerpo_modal_aggPago"></div>
                </form>
                <div class="modal-footer">
                    <button type="button" class="btn btn-info pull-left" data-dismiss="modal">Cerrar</button>

                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="edit_estado_periodo" data-keyboard="false">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-header bg-primary">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title"><B id="titulo_edit_estado_periodo"></B></h4>
                </div>
                <form>
                    <input type="hidden" id="id_periodo_edit_del">
                    <div class="modal-body" id="cuerpo_edit_estado_periodo">
                        <select name="" id="select_estado_periodo_edit" class="form-control">
                            <option value="">Selecione opción...</option>
                            <option value="1">EN CAJA</option>
                            <option value="2">VALOR DEVUELTO</option>
                            <option value="3">CONGELAR</option>
                        </select>
                    </div>
                    <div class="modal-body" id="cuerpo_eliminar_periodo">
                        <label>¿Seguro de que quiere eliminar este pago?</label>
                    </div>
                </form>
                <div class="modal-footer">
                    <button type="button" class="btn btn-info pull-left" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modal_detalle_periodo" data-keyboard="false">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-header bg-primary">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title"><B id="titulo_detalle_periodo"></B></h4>
                </div>
                <form id="">
                    <div class="modal-body" id="cuerpo_detalle_periodo">

                    </div>
                    <div class="modal-body" id="cuerpo_eliminar_detalle_periodo">
                        <label>¿Seguro de que quiere eliminar este pago?</label>
                    </div>
                </form>
                <div class="modal-footer">
                    <button type="button" class="btn btn-info pull-left" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modal_imagen" data-keyboard="false">
        <style id="style_camera"></style>
        <script>
            var config_takeAPicture = {
                CANVAS: 'canvas',
                VIDEO: 'video',
                SPAN_ERROR: 'errorMsg',
                DIMENSIONES: {
                    WIDTH: 230,
                    HEIGHT: 300
                },
                BTN_ABRIR_CAMARA: 'abrir-camara',
                DIV_ABRIR_CAMARA: 'section-foto',
                BTN_CAPTURAR: 'snap',
                BTN_CANCELAR: 'snap_cancelar',
                BTN_CAPTURAR_OTRA: 'tomarotra',
                BTN_OK: 'confirmar',
                MINIATURA: 'miniatura_imagen',
                DIV_MINIATURA: 'div_miniatura_imagen',
                INPUT_IMAGE: 'file_image'
            }
        </script>
        <script src="javascripts/takeAPicture.js"></script>
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title"><B id="titulo_modal_imagen">Subir soporte</B></h4>
                </div>
                <form>
                    <div class="modal-body" id="cuerpo_modal_imagen">
                        <input type="file" class="form-control hide" accept="image/png, image/jpeg" id="file_image">
                        <div class="row">
                            <div class="col-md-12 contenedor-canvas" id="div_miniatura_imagen" style="display: none;">
                                <canvas id="canvas_prueba" width="auto" height="auto" style="display: none"></canvas>
                                <img src="" alt="" id="imagen_temporal" style="display: none">
                                <img src="" alt="" class="img-responsive recortar-canvas rota-horizontal" width="" height="auto" id="miniatura_imagen">
                            </div>
                        </div><br><br>
                        <div class="row" id="abrir-camara">
                            <div class="col-md-12">
                                <div class="btn btn-primary btn-sm fa fa-camera" onclick="openSectionTakeAPicture();" title="Tomar foto" id="btn_hacer_imagen"></div>
                                <div class="btn btn-success btn-sm fa fa-upload" onclick="openFile();" title="Cargar imagen" id="btn_cargar_imagen"></div>
                                <div class="btn btn-danger btn-sm fa fa-trash hide" onclick="accionesModalImagen('delete');" title="Eliminar imagen" id="btn_eliminar_imagen"></div>
                            </div>
                        </div>
                        <div class="row" id="section-foto" style="display:none">
                            <div class="col-md-12">
                                <!--Aquí el video embebido de la webcam -->
                                <center>
                                    <div class="contenedor-canvas">
                                        <video class="recortar-video rota-horizontal" id="video" playsinline autoplay width="230" height="300"></video>
                                        <span id="errorMsg"></span>
                                        <canvas class="recortar-canvas rota-horizontal" id="canvas" width="230" height="300"></canvas>
                                    </div>
                                </center>
                                <!--El elemento canvas -->
                                <center>
                                    <div>
                                        <div id="snap" class="btn btn-primary" style="width:30%; margin:4px; display:block" onclick="tomarFoto()">Capturar</div>
                                        <div id="snap_cancelar" class="btn btn-danger" style="width:30%; margin:4px; display:block" onclick="cancelarFoto()">Cancelar</div>
                                        <div id="tomarotra" class="btn btn-danger" style="width:30%; margin:4px; display:none" onclick="tomarOtraFoto()">Tomar otra</div>
                                        <div id="confirmar" class="btn btn-success" style="width:30%; margin:4px; display:none" onclick="FotoOk()">Ok</div>
                                    </div>
                                </center>
                                <!--Botón de captura -->
                            </div>
                        </div>
                    </div>
                </form>
                <div class="modal-footer">
                    <button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>
                    <!-- <button type="button" class="btn btn-primary" onclick="">Guardar</button> -->
                </div>
            </div>
        </div>
    </div>

    <script src="javascripts/gestionarpagoscartera.js"></script>
    <script src="javascripts/funciones_rapidas.js"></script>


    <!-- No necesito ser medico para saber mi propio cuerpo produce sus anticuerpos según el patógeno que intenta dañar mi organismo, si bien ya se  ha pasado por varias ''olas'' para que mas dosis o es que están intentando diezmar a la población, he conocido casos de personas que están bien y mas adelante tienen síntomas trombóticos por ejemplo mi mama, ella no tenia problemas de coagulación y ahora tiene que tener cuidado de no hacerse alguna herida y en el peor de los casos estar pendiente que no se le tapen las arterias con los coágulos que puedan surgir en cualquier parte del cuerpo incluyendo el cerebro, literal es una sentencia de muerte por los riesgo que conllevan, mi pregunta es cuantas dosis sacaran para jodernos -->