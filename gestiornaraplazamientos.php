<?php session_start() ?>
<div class="content-wrapper">
<div class="col-xs-12 col-md-12">
<div class="box" style="padding-bottom:20px; padding-left: 15px; padding-right: 10px; padding-top: 10px;">
            <div class="row">
                <div class="col-md-11">
                    <div class="box-header">
                        <h3 class="box-title"><B>Aplazamientos Retiros de estudiantes:</B></h3>
                    </div>
                </div>
      
            </div>

            <div class="row">
      <div class="col-md-12">
        <label>Buscar estudiantes</label>
        <br>
       <span class="text-muted">Ingrese criterio de búsqueda de información, identidad, nombre, apellidos</span> 
       <input type="text" id="buscarestudiantes" name="buscarestudiantes" class="form-control" placeholder="Buscar estudiantes...." autocomplete="off" autofocus="" data-toggle="tooltip" title="Ingrese información de búsqueda";>
     </div>
    </div>
    <input type="hidden" name="usuario_sesion" id="usuario_sesion" value="<?= $_SESSION['nombres']; ?>">

<div id="resultado_poblacion_estudiante" style="display: none;">
                                 <div class="row">
                                     <div class="col-md-12"><br>
                                         <table id="tbl_poblacion_estudiantes" class="table table-hover table-striped table-condesed" width="100%">
                                             <thead class="titulo">
                                                 <th>Id</th>
                                                 <th>Identidad</th>
                                                 <th>Apellidos/Nombre</th>
                                                 <th>Curso</th>
                                                 <th>Programa académico matriculado</th>
                                                 <th>Estado</th>
                                                 <th>¿Matricula?</th>
                                                 <th>Acción</th>
                                             </thead>
                                             <tbody>
                                             </tbody>
                                         </table>

                                     </div>
                                 </div>
</div>
</div>
</div>

<div class="modal fade" id="ModalAplazamiento">
    <div class="modal-dialog" style="width:38vw">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Retiro/Aplazamiento</h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <form id="Retiro-aplazamiento">
                       <input type="hidden" name="id_estudiante" id="id_estudiante">
                        <div class="input-item col-xs-4">
                            <label for="lblidentificacion">Identificacion:
                            </label>
                            <span id="txtidentificacion" class="form-control"></span>
                        </div>
                        <div class="input-item col-xs-8">
                            <label for="lblnombre">Nombre:
                            </label>
                            <span id="txtnombre" class="form-control"></span>
                        </div>
                        <div class="input-item col-xs-12">
                            <label for="lblestado">Estado:
                                <span class="required">*</span>
                            </label>
                            <select name="txtestado" id="txtestado" class="form-control">
                                <option value="">seleccione..</option>
                                <option value="3">APLAZADO</option>
                                <option value="4">RETIRADO</option>
                            </select>
                        </div>
                        <div class="input-item col-xs-12">
                            <label for="lblonservacion">Observación:
                                <span class="required">*</span>
                            </label>
                            <textarea style="resize: none;" rows="2" id="txtobservacion" name="txtobservacion" class="form-control">
                        </textarea>
                        </div>
                        </section>
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="RegistrarRetiro();">Aceptar</button>
            </div>
        </div>
    </div>
</div>

    <script src="javascripts/gestionarbienestar.js"></script>