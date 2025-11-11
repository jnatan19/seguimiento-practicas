<div class="content-wrapper">
    <section class="content">
        <div class="row">
            <div class="col-xs-12">
                <div class="box">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="box-header">
                                <h1 class="box-title"><B>Gestionar conceptos de pago</B></h1>
                            </div>
                        </div>
                        <div class="box-body">
                            <div class="col-md-12" style="display: flex; justify-content: end;">
                                <button type="button" class="btn btn-primary" onclick="CRUDconcepto();">Nuevo concepto</button>
                            </div>

                            <div class="col-md-12">
                                <br>
                                <br>
                                <table class="table" id="tbl_conceptos" style="width: 100%;">
                                    <thead>
                                        <tr class="titulo">
                                            <th style="width: 50px;">#</th>
                                            <th style="width: 30%;">Concepto</th>
                                            <th style="width: 30%;">Descripcion</th>
                                            <th>Valor</th>
                                            <th>Estado</th> 
                                            <th>Acciones</th>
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
    </section>
</div>

<div class="modal fade" id="modal_general" data-keyboard="false">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><B id="titulo_modal_general"></B></h4>
            </div>
            <form>
                <input type="hidden" id="id_concepto">
                <input type="hidden" id="accion">

                <div class="modal-body" id="cuerpo_modal_general_eliminar">
                    <div class="row">
                        <div class="col-md-12">
                            <label id="mensaje_delete">¿Esta seguro de eliminar este concepto?</label>
                        </div>
                    </div>
                </div>
                <div class="modal-body" id="cuerpo_modal_general">

                    <div class="row">
                        <div class="col-md-12">
                            <label>Nombre del concepto</label>
                            <input type="text" class="form-control" id="nombre_concepto">
                        </div>
                        <div class="col-md-12">
                            <label>Descripción</label>
                            <textarea id="descripcion_concepto" class="form-control" rows="7" style="resize: vertical;"></textarea>
                        </div>
                        <div class="col-md-12">
                            <label>Valor</label>
                            <input type="text" class="form-control" id="valor_concepto">
                        </div>
                        <!-- <div class="col-md-12">
                            <label>Tipo de concepto</label> -->
                            <input type="hidden" id="tipo_concepto" value="0">
                            <!-- <select  class="form-control">
                                <option value="">Selecciona una opción</option>
                                <option value="1">Interno</option>
                                <option>Externo</option>
                            </select>
                        </div> -->
                        <div class="col-md-12">
                            <span id="tipo_concepto_explicacion" style="color: green;"></span>
                        </div>
                        <div class="col-md-12">
                            <label>Estado</label>
                            <select id="estado_concepto" class="form-control">
                                <option value="">Selecciona una opción</option>
                                <option value="1">Habilitado</option>
                                <option value="0">Deshabilitado</option>
                            </select>
                        </div>
                    </div>
                </div>
            </form>
            <div class="modal-footer ">
                <button type="button" class="btn btn-info pull-left" data-dismiss="modal">Cancelar</button>
                <button type="button" id="btn_general" onclick="confirmar_CRUDconcepto();">Guardar</button>
            </div>
        </div>
    </div>
</div>
<script src="javascripts/funciones_rapidas.js"></script>
<script src="javascripts/conceptoscartera.js"></script>
