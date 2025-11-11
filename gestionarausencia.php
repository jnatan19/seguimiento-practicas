<div class="content-wrapper">
    <div class="col-xs-12">
        <div class="box">
            <div class="row">
                <div class="col-md-11">
                    <div class="box-header">
                        <h1 class="box-title"><B>Gestionar conceptos de ausencias:</B></h1>
                    </div>
                </div>

               </div>
            <div class="box-body">

                <div style="display: flex; justify-content: space-between; margin-bottom: 18px; padding: 12px 24px;">
                    <div class="input-group input-group-sm hidden-xs" style="width: 250px;">
                    </div>
                    <button type="button" class="btn btn-primary" data-toggle="modal" onclick="ModalRegistrarAusencia();">
                        Nuevo
                    </button>
                </div>
            </div>
            <!-- /.box-header -->
            <div class="box-body table-responsive ">

                <table class="table table-hover table-striped table-condesed table-sm" width="100%" id="tbl_ausencias">

                    <thead class="titulo">
                        <tr>
                            <th>No.</th>
                            <th>Concepto</th>
                            <th>Estado</th>
                            <th style="width: 10%">Acciones</th> 
                          </tr>  
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<!--modal editar concepto-->
<div class="modal fade" id="editar-concepto">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><B>Editar Concepto</B></h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <form id="Editar-Concepto" method="POST">
                        <input class="form-control" type="hidden" id="id_concepto" name="id_concepto">
                    
                        <div class="input-item col-xs-12">
                            <label for="txtconcepto">Concepto
                                <span class="required">*</span>
                            </label>
                        </div>
                        <div class="input-item col-xs-12">
                            <input class="form-control text-uppecase" autocomplete="OFF" type="text" id="txtnombre_concepto" name="txtnombre_concepto" data-toggle="tooltip" title="Ingrese nombre del área" />
                        </div>

                             <div class="input-item col-xs-12">
                            <label for="RestadoConcepto">Estado:
                                <span class="required">*</span>
                            </label>
                        </div>
                        <div class="input-item col-xs-12">
                            <select class="form-control" id="txtestado_concepto" name="txtestado_concepto" data-toggle="tooltip" title="Seleccione estado" >
                                <option value="">Seleccione  </option>
                                <option value="on">Habilitado</option>
                                <option value="off">Deshabilitado</option>
                            </select>
                        </div>
                    
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="EditarConcepto();">Guardar</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
</div>
<!--fin modal editar coonceptop de ausencia -->
<div class="modal fade" id="registrar-concepto">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><B>Nuevo Concepto</B></h4>
            </div>
            <!-- modal r coonceptop de ausencia-->
            <div class="modal-body">
                <div class="row">
                    <form id="Registrar-Concepto" method="POST">
                  
                        <div class="input-item col-xs-12">
                            <label for="txtRegistraConcepto">Cocnepto:
                                <span class="required">*</span>
                            </label>
                        </div>
                        <div class="input-item col-xs-12">
                            <input class="form-control text-uppecase" autocomplete="OFF" type="text" id="Rconcepto" name="Rconcepto" data-toggle="tooltip" title="Ingrese concepto" />
                        </div>

                        <div class="input-item col-xs-12">
                            <label for="RestadoConcepto">Estado:
                                <span class="required">*</span>
                            </label>
                        </div>
                        <div class="input-item col-xs-12">
                            <select class="form-control" id="Restado_concepto" name="Restado_concepto" data-toggle="tooltip" title="Seleccione estado">
                                <option value="" disabled selected>Seleccione  </option>
                                <option value="on">Habilitado</option>
                                <option value="off">Deshabilitado</option>
                            </select>
                        </div>
                  </form>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal" >Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="RegistrarConcepto();">Guardar</button>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="modalconfirmar">
    <div class="modal-dialog" style="width:38vw">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><B>Confirmar</B></h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <section>
                        <p class="mensajeconfirm" style="text-align:center"><B>¿Está seguro de deshabilitar
                                el registro?</B></p>
                    </section>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="confirmar-ok" onclick="acceptConfirm()">Aceptar</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
</div>
<!--fin modal para editar el estado de la inscripción del estudiante -->

<script src="javascripts/gestionarbienestar.js"></script>