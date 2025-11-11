
    <div id="vista_principal">
        <div class="content-wrapper">
            <section class="content">
            
                <div class="row">
                    <div class="col-xs-12">
                        <div class="box">

                            <div class="row">
                                <div class="col-md-11">

                                    <div class="box-header">
                                        <h3 class="box-title"><B>Gestión de Docentes:</B></h3>
                                    </div>
                                </div>

                            </div>
                            <!-- /.box-header -->
                            <div class="box-body">

                                <div style="display: flex; justify-content: space-between; margin-bottom: 18px; padding: 12px 24px;">
                                    <div class="input-group input-group-sm hidden-xs" style="width: 250px;">
                                    </div>
                                    <button type="button" class="btn btn-primary" data-toggle="modal" onclick="ModalRegistrarDocentes();">
                                        <B>Nuevo docente</B>
                                    </button>
                                </div>
                                <!--modal-->
                                <table id="tbl_docentes" class="table table-hover table-striped table-condesed" width="100%">
                                    <thead class="titulo">
                                        <tr>
                                            <th>No.</th>
                                            <th>Identificación</th>
                                            <th>Nombre Completo</th>
                                            <th>Email</th>
                                            <th>Telefono</th>
                                            <th>Estado</th>
                                            <th style="width: 10%">Acciones</th>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                            </div>
                            <!-- /.box-body -->
                        </div>
                        <!-- /.box -->
                        <!-- /.box -->
                    </div>
                    <!-- /.col -->
                </div>
                <!-- /.row -->
            </section>
        </div>
        <!--modal editar-->
        <aside>
            <div class="modal fade" id="editar-docentes">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header bg-primary">
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span></button>
                            <h4 class="modal-title"><B>Editar Docentes</B></h4>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <form id="Editar-Docentes">
                                    <div class="input-item col-xs-12">
                                        <input class="form-control" type="hidden" id="txtIdDocente">
                                        <label for="txtIdentificacion">Identificación
                                            <span class="required">*</span>
                                        </label>
                                    </div>

                                    <div class="input-item col-xs-12">
                                        <input class="form-control text-uppercase" type="text" id="txtIdentificacion" name="txtIdentificacion" maxlength="11" oninput="if(this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" disabled>
                                    </div>

                                    <div class="input-item col-xs-12">
                                        <label for="txtEmailDocente">Email:
                                            <span class="required">*</span>
                                        </label>
                                    </div>
                                    <div class="input-item col-xs-12">
                                        <input type="text" class="form-control text-uppercase" id="txtEmailDocente" name="txtEmailDocente" disabled>
                                    </div>

                                    <div class="input-item col-xs-12">
                                        <label for="txtgenero">Género
                                            <span class="required">*</span>
                                        </label>
                                    </div>

                                    <div class="input-item col-xs-12">
                                        <select class="form-control" id="txtgenero" name="txtgenero">
                                            <option value="" selected disabled>Seleccione una opción</option>
                                            <option value="Masculino">Masculino</option>
                                            <option value="Femenino">Femenino</option>
                                        </select>
                                    </div>
                                    <div class="input-item col-xs-12">
                                        <label for="txtnombreDocente">Nombres
                                            <span class="required">*</span>
                                        </label>
                                    </div>
                                    <div class="input-item col-xs-12">
                                        <input class="form-control text-uppercase" type="text" id="txtnombreDocente" name="txtnombreDocente">
                                    </div>

                                    <div class="input-item col-xs-12">
                                        <label for="txtApellidoDocente">Apellido
                                            <span class="required">*</span>
                                        </label>
                                    </div>
                                    <div class="input-item col-xs-12">

                                        <input class="form-control text-uppercase" type="text" id="txtApellidoDocente" name="txtApellidoDocente">
                                    </div>

                                    <div class="input-item col-xs-12">
                                        <label for="txtTelefonoDocente">Telefono
                                            <span class="required">*</span>
                                        </label>
                                    </div>

                                    <div class="input-item col-xs-12">
                                        <input class="form-control text-uppercase" type="text" id="txtTelefonoDocente" name="txtTelefonoDocente" maxlength="10" oninput="if(this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);">
                                    </div>


                                    <div class="input-item col-xs-12">
                                        <label for="txtEstado">Estado:
                                            <span class="required">*</span>
                                        </label>
                                    </div>
                                    <div class="input-item col-xs-12">
                                        <select class="form-control" id="txtEstadoDocente" name="txtEstadoDocente">
                                            <option value="" disabled selected>Seleccione
                                            </option>
                                            <option value="on">Habilitado</option>
                                            <option value="off">Deshabilitado</option>
                                        </select>
                                    </div>

                                </form>
                            </div>

                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger pull-left" data-dismiss="modal">Cancelar</button>
                            <button type="button" class="btn btn-primary" onclick="ActualizarInfoDocente();">Guardar</button>
                        </div>
                    </div>
                    <!-- /.modal-content -->
                </div>
            </div>
        </aside>
        <aside>
            <div class="modal fade" id="ModalRegistrar-Docentes">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header bg-primary">
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span></button>
                            <h4 class="modal-title"><B>Nuevo Docente</B></h4>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <form id="Nuevo-Docente">
                                    <input type="hidden" name="Rid_perfil" id="Rid_perfil">
                                    <div class="input-item col-xs-12">
                                        <label for="REmailDocente">Email:
                                            <span class="required">*</span>
                                        </label>
                                    </div>

                                    <div class="input-item col-xs-12">
                                        <input class="form-control text-lowercase" id="REmailDocente" type="email" name="REmailDocente">
                                    </div>

                                    <div class="input-item col-xs-12">
                                        <label for="RIdentificacion">Identificacion
                                            <span class="required">*</span>
                                        </label>
                                    </div>
                                    <div class="input-item col-xs-12">
                                        <input class="form-control" type="text" id="RIdentificacion" name="RIdentificacion" maxlength="11" oninput="if(this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);">
                                    </div>

                                    <div class="input-item col-xs-12">
                                        <label for="RGenero">Género
                                            <span class="required">*</span>
                                        </label>
                                    </div>

                                    <div class="input-item col-xs-12">
                                        <select class="form-control" id="RGenero" name="RGenero">
                                            <option value="" selected disabled>Seleccione una opción</option>
                                            <option value="Masculino">Masculino</option>
                                            <option value="Femenino">Femenino</option>
                                        </select>
                                    </div>

                                    <div class="input-item col-xs-12">
                                        <label for="RnombreDocente">Nombre
                                            <span class="required">*</span>
                                        </label>
                                    </div>
                                    <div class="input-item col-xs-12">
                                        <input class="form-control" type="text" id="RnombreDocente" name="RnombreDocente">
                                    </div>

                                    <div class="input-item col-xs-12">
                                        <label for="RApellidoDocente">Apellido
                                            <span class="required">*</span>
                                        </label>
                                    </div>

                                    <div class="input-item col-xs-12">
                                        <input class="form-control" type="text" id="RApellidoDocente" name="RApellidoDocente">
                                    </div>

                                    <div class="input-item col-xs-12">
                                        <label for="RTelefonoDocente">Telefono
                                            <span class="required">*</span>
                                        </label>
                                    </div>
                                    <div class="input-item col-xs-12">
                                        <input class="form-control" type="text" id="RTelefonoDocente" name="RTelefonoDocente" maxlength="10" oninput="if(this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);">
                                    </div>

                                    <div class="input-item col-xs-12">
                                        <label for="">Estado:
                                            <span class="required">*</span>
                                        </label>
                                    </div>

                                    <div class="input-item col-xs-12">
                                        <select class="form-control" id="REstadoDocente" name="REstadoDocente">
                                            <option value="" disabled selected>Seleccione</option>
                                            <option value="on">Habilitado</option>
                                            <option value="off">Deshabilitado</option>
                                        </select>
                                    </div>


                                </form>
                            </div>

                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger pull-left" data-dismiss="modal">Cancelar</button>
                            <button type="button" class="btn btn-primary" onclick="RegistrarInfoDocente();">Guardar</button>
                        </div>
                    </div>
                    <!-- /.modal-content -->
                </div>
                <!-- /.modal-dialog -->
            </div>
        </aside>
        <aside>
            <div class="modal fade" id="modalconfirmar-estado-docente">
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
                                    <p class="mensajeconfirm" style="text-align:center"><B>¿Está seguro de deshabilitar este
                                            Docente?</B>
                                    </p>
                                </section>
                            </div>

                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Cancelar</button>
                            <button type="button" id="confirmar-ok" class="btn btn-primary" onclick="corfirmar();">OK</button>
                        </div>
                    </div>
                    <!-- /.modal-content -->
                </div>
            </div>
        </aside>
    </div>
    <input type="hidden" id=id_docente>
    
    <div id="vista_secundaria"></div>
    <script src="javascripts/gestionardocentes.js"></script>