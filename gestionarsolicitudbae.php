<?php session_start() ?>
<div class="content-wrapper">
    <div class="col-xs-12">
        <div class="box">
            <div class="row">
                <div class="col-md-11">
                    <div class="box-header">
                        <h1 class="box-title"><B>Gestionar Solicitud:</B></h1>
                    </div>
                </div>

               </div>
            <div class="box-body">
            <input type="hidden" name="SesionEstudianteSolicitud" id="SesionEstudianteSolicitud" value='<?php echo $_SESSION['IN_codigo_usuCA'] ?>'>
                        

                <div style="display: flex; justify-content: space-between; margin-bottom: 18px; padding: 12px 24px;">
                    <div class="input-group input-group-sm hidden-xs" style="width: 250px;">
                    </div>
                    <button type="button" class="btn btn-primary" data-toggle="modal" onclick="ModalRegistrarSolicitud();">
                        Nueva Solicitud
                    </button>
                </div>
            </div>
            <!-- /.box-header -->
            <div class="box-body table-responsive ">

                <table class="table table-hover table-striped table-condesed table-sm" width="100%" id="tbl_solicitud">

                    <thead class="titulo">
                        <tr>
                            <th>No.</th>
                            <th>Tipo solicitud</th>
                            <th>Motivo solicitud</th>
                            <th>Estado</th>
                            <th>Fecha Solicitud</th>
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

<div class="modal fade" id="editar-solicitud">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><B>Editar Area</B></h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <form id="Editar-Solicitud" method="POST">
                        <input class="form-control" type="hidden" id="txtid_solicitud" name="txtid_solicitud">
                    
                        <div class="input-item col-xs-12">
                            <label for="lbltipo">Tipo:
                                <span class="required">*</span>
                            </label>
                        </div>
                        <div class="input-item col-xs-12">
                        <select class="form-control" id="txttipo_solicitud" name="txttipo_solicitud" data-toggle="tooltip" title="tipo de solicitud" >
                                <option value="">Seleccione  </option>
                                <option value="ORIENTACION PSICOLOGICA">ORIENTACION PSICOLOGICA</option>
                                <option value="ORIENTACION PROFESIONAL">ORIENTACION PROFESIONAL</option>
                                <option value="ORIENTACION VOCACIONAL">ORIENTACION VOCACIONAL</option>
                            </select>
                          </div>

   
                        <div class="input-item col-xs-12">
                        <label for="lblmotivo">Tipo:
                                <span class="required">*</span>
                                <span class="text-muted">Mencione una breve descripción del motivo de la solicitud</span>
                        </label>
                        <textarea rows="5" name="txtmotivo_solicitud" id="txtmotivo_solicitud" class="form-control">
                        </textarea>                       
                        </div>
                    
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="EditarSolicitud();">Guardar</button>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="registrar-solicitud">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><B>Nueva Solicitud</B></h4>
            </div>
            <!-- modal registrar perfil-->
            <div class="modal-body">
                <div class="row">
                    <form id="Registrar-Solicitud" method="POST">
                  
                    <div class="input-item col-xs-12">
                            <label for="lbltipo">Tipo:
                                <span class="required">*</span>
                            </label>
                        </div>
                        <div class="input-item col-xs-12">
                        <select class="form-control" id="tipo_solicitud" name="tipo_solicitud" data-toggle="tooltip" title="tipo de solicitud" >
                                <option value="">Seleccione  </option>
                                <option value="ORIENTACION PSICOLOGICA">ORIENTACION PSICOLOGICA</option>
                                <option value="ORIENTACION PROFESIONAL">ORIENTACION PROFESIONAL</option>
                                <option value="ORIENTACION VOCACIONAL">ORIENTACION VOCACIONAL</option>
                            </select>
                          </div>

   
                        <div class="input-item col-xs-12">
                        <label for="lblmotivo">Tipo:
                                <span class="required">*</span>
                                <span class="text-muted">Mencione una breve descripción del motivo de la solicitud</span>
                        </label>
                        <textarea rows="5" name="motivo_solicitud" id="motivo_solicitud" class="form-control">
                        </textarea>                       
                        </div>
                       

                        
                      
                  </form>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger pull-left" data-dismiss="modal" >Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="GuardarSolicitud();">Guardar</button>
            </div>
        </div>
      </div>
</div>


<script src="javascripts/gestionarsolicitudbae.js"></script>