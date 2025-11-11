-<!--
vista de gestionar enlaces colegios
-->
<style>
    .right {
        text-align: right;
    }
    .center{
        text-align: center;
    }
</style>






<div class="content-wrapper">
    <div class="content">
        <div id="contenedor">
            <ul class="nav nav-pills">
                <li class="active">
                    <a data-toggle="tab" href="#op1">Asignar visita <i class="fa fa-link" style="font-size:24px"></i></a>
                </li>
                <li>
                    <a data-toggle="tab" href="#op2">Asignar programas <i class="fa fa-book" style="font-size:24px"></i></a>
                </li>
            </ul>
            <div class="tab-content">
                <div id="op1" class="tab-pane fade in active">
                    <div class="box">
                        <div class="row">
                            <div class="col-md-11">
                                <div class="box-header">
                                    <h1 class="box-title"><B>Gestionar enlaces:</B></h1>
                                </div>
                            </div>
                        </div>
                        <div class="box-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <p class="help-block">
                                        Por favor elige el colegio a visitar y la persona encargada, en caso de ser varias personas debes generar varias veces el enlace para los implicados. Si por alguna razón pierdes el enlace puedes volver a generarlo cuando quieras.
                                    </p>
                                </div>
                                <div class="col-md-5">
                                    <select id="colegio" name="colegio" class="form-control select2 input-sm">
                                        <option value="">Seleccione un colegio</option>
                                    </select>
                                </div>
                                <div class="col-md-5">
                                    <select id="persona" name="persona" class="form-control select2 input-sm">
                                        <option value="">Selecione persona</option>
                                    </select>
                                </div>
                                <div class="col-md-2" style="text-align:center;">
                                    <div class="btn btn-primary btn-sm" onclick="generarEnlace();" style="margin:0px auto;" title="Generar enlace">Generar enlace</div>
                                </div>
                                <div class="col-md-10" style="margin-top:20px">
                                    <textarea id="copiarTextArea"></textarea>
                                    <div id="copiar" style="cursor:pointer;" title="Copiar enlace" class="form-control input-sm" onclick="copiarEnlace();"></div>
                                </div>
                                <div class="col-md-2" style="text-align:center; margin-top:20px">
                                    <div class="btn btn-sm btn-success fa fa-link" style="margin:0px auto;" title="Copiar enlace" onclick="copiarEnlace();"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="op2" class="tab-pane fade">
                    <div id="op1" class="tab-pane fade in active">
                        <div class="box">
                            <div class="row">
                                <div class="col-md-11">
                                    <div class="box-header">
                                        <h1 class="box-title"><B>Gestionar oferta de programas:</B></h1>
                                    </div>
                                </div>
                            </div>
                            <div class="box-body">
                                <div class="row">
                                    <div class="col-md-12">
                                        <p class="help-block">
                                            De este lado puedes crear y editar los programas que se ofreceran en el enlace de preinscripción.
                                        </p>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="btn btn-primary btn-sm" onclick="crearProgramaPreinscripcion();">Crear programa</div><br><br>
                                        <table class="table table-rendered table-striped" id="tbl_programas_mostrar" style="width: 100%;">
                                            <thead class="titulo">
                                                <tr>
                                                    <th>N°</th>
                                                    <th>Nombre</th>
                                                    <th>Estado</th>
                                                    <th style="width: 95px !important;">Acciones</th>
                                                </tr>
                                            </thead>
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


<!-- Secciones para modal -->
<div class="modal fade" id="modalPrograma">
    <div class="modal-dialog" style="width:38vw">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"></h4>
            </div>
            <form id="Cambiar-Identidad" method="POST">
                <div class="modal-body">
                    <div class="row">
                        <input type="hidden" name="id_programa" id="id_programa" value="">
                        <div class="col-md-12">
                            <label>Nombre del programa: <span class="required">*</span></label>
                            <input class="form-control" type="text" id="txtnombreprograma">
                        </div>
                    </div>
                </div>
            </form>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="confirmar-ok" onclick="confirmarOperacionPrograma()">Aceptar</button>
            </div>
        </div>
    </div>
</div>
<script src="javascripts/gestionlinkenlacecolegios.js?v=0.00000"></script>