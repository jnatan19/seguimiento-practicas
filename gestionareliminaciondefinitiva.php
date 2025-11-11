<style>
    .sombra:hover {
        background: #f4f4f4;
    }

    #resultado_busqueda {
        height: 500px;
        overflow-y: auto;
        padding-right: 8px;
        padding-left: 8px;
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
                                <h3 class="box-title"><B>Eliminar estudiante de la plataforma: </B></h3>
                            </div>
                        </div>
                    </div>
                    <div class="box-body">
                        <div class="col-md-12">
                            <p class="help-block">Digite cualquiera de la siguiente información de búsqueda nombres, apellidos, número de celular, número de teléfono, número de identidad ó correo</p>
                            <input type="text" class="form-control input-sm" id="buscadorEstudiante">
                            <br>
                            <div id="resultado_busqueda"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<div class="modal fade" id="buscar_coincidencias_preinscripcion">
    <div class="modal-dialog" style="width:38vw">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><B>Otros registros</B></h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12" id="coincidencias"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger pull-left" data-dismiss="modal">OK</button>
            </div>
        </div>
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

<script src="javascripts/gestionarEliminacionDefinitiva.js?v=ifhdsijfnskjnfksjfhgskjfhfsjgbdsfdfsfdhfdhkjfdfdsfssbkjdsahdsfjbdsjkbgjdhfhddhsbgjsbjbjgjshbgj"></script>