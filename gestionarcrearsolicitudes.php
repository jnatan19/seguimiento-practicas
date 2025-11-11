<?php session_start() ?>
<div class="content-wrapper">
    <div class="col-xs-12">
        <div class="box">
            <div class="row">
                <div class="col-md-11">
                    <div class="box-header">
                        <h1 class="box-title"><B>Crear solicitudes :</B></h1>
                    </div>
                </div>

               </div>
            <div class="box-body">
            <input type="hidden" id="txtid" name="txtid" value='<?php echo $_SESSION['IN_codigo_usuCA']?>'>
                <div style="display: flex; justify-content: space-between; margin-bottom: 18px; padding: 12px 24px;">
               
                    <button type="button" class="btn btn-primary" data-toggle="modal" onclick="ModalRegistrarSolicitudes();">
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
                            <th>Nombre Estudiante</th>
                            <th>Nombre solicitud</th>
                            <th>Motivo de la solicitud</th>
                            <th>Fecha solicitud</th>
                            <th>Estado</th>
                         </tr>  
                    </thead>
                    <tbody>
                    </tbody>
                </table>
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
    
            <div class="modal-body">
                <div class="row">
                    <form id="Registrar-Solicitud" method="POST">
           
                  
                        <div class="input-item col-xs-12 col-md-12">
                            <label for="txtsolicitud">Tipo de Solicitud:
                                <span class="required">*</span>
                            </label>
                        </div>
                        <div class="input-item col-xs-12 col-md-12">
                            <select name="txtsolicitud" id="txtsolicitud" class="form-control"> 
                                <option value="">Seleccione...</option>
                            </select>
                          </div>
                          <div class="input-item col-xs-12 col-md-12">
                            <label for="txtmotivo">Motivo de la solicitud:
                                <span class="required">*</span>
                            </label>
                        </div>
                        <div class="input-item col-xs-12 col-md-12">
                         <textarea col="3" row="3" name="txtmotivo" id="txtmotivo" class="form-control">
                         </textarea>
                          </div>
                   

                  </form>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger pull-left" data-dismiss="modal" >Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="Registrarsolicitud();">Guardar</button>
            </div>
        </div>
        <!--fin modal registrar perfil-->
    </div>
    <!-- /.modal-dialog -->
</div>

<script src="javascripts/gestionarcrearsolicitud.js"></script>