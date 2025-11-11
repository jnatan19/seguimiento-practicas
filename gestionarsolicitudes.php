<div class="content-wrapper">
    <section class="content">
        <!-- Main content -->
        <div class="row">
            <div class="col-xs-12">
                <div class="box">
                    <div class="row">
                        <div class="col-md-11">
                            <div class="box-header">
                                <h1 class="box-title"><B>Gestión de Usuarios:</B></h1>
                            </div>
                        </div>

                        <div class="col-md-1">
                            <h1 style="margin-bottom: 0;"><a onclick="infoGrupos();"
                                    style="cursor: pointer;" data-toggle="tooltip" title="Información.Guia del usuario."><i
                                        class="fa fa-info-circle" style="cursor: pointer;"></i></a></h1>
                        </div>
                    </div>
                    <!-- /.box-header -->
                    <div class="box-body table-responsive ">

                        <div
                            style="display: flex; justify-content: space-between; margin-bottom: 18px; padding: 12px 24px;">
                            <div class="input-group input-group-sm hidden-xs" style="width: 250px;">
                            </div>
                            <button type="button" class="btn btn-primary" data-toggle="modal"
                                onclick=" fModalNuevoUsuario();">
                                <B>Nuevo Usuario</B>
                            </button>
                        </div>

                        <table class="table table-hover" id="tbl_usuarios" width="100%">
                            <thead class="titulo">
                                <tr>
                                    <th>No.</th>
                                    <th>Identificación</th>
                                    <th>Nombre Completo</th>
                                    <th>Email</th>
                                    <th>Telefono</th>
                                    <th>Dirección</th>
                                    <th>Fecha de Nacimiento</th>
                                    <th>Estado</th>
                                    <th style="width: 110px;">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>

                        <!-- /.box-body -->
                    </div>
                    <!-- /.box -->
                </div>
                <!-- /.content -->
            </div>
        </div>
    </section>
</div>
<!-- ./wrapper -->
<!--modal Registro-->
<div class="modal fade" id="registrar-usuario">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><B>Nuevo Usuario</B></h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <form id="frmNuevo" method="POST">

                      <div class="col-md-6">
                      <div class="input-item col-xs-12">
                            <label for="txtId">Identificación<span style="color:red">*</span>
                            </label>
                            <input class="form-control" type="text" id="txtId" name="txtId" maxlength="11">
                        </div>
                      </div>
                       
                        <div class="col-md-6">
                            <div class="input-item col-xs-12">
                                <label for="TxtEmail">E-mail
                                    <span style="color:red">*</span>
                                </label>
                            </div>
                            <input class="form-control" type="text" id="TxtEmail" name="TxtEmail">
                        </div>

                        <div class="col-md-6">
                            <div class="input-item col-xs-12">
                                <label for="txtnombre">Nombre
                                    <span style="color:red">*</span>
                                </label>
                                <input class="form-control" type="text" id="txtnombre" name="txtnombre">
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="input-item col-xs-12">
                                    <label for="txtPerfil">Perfil
                                        <span style="color:red">*</span>
                                    </label>
                            </div>
                            <select class="form-control" id="txtPerfil" name="txtPerfil">
                            </select>
                        </div>
                        

                        <div class="col-md-6">
                            <div class="input-item col-xs-12">
                                <label for="txtelefono">Telefono
                                    <span style="color:red">*</span>
                                </label>
                                <input class="form-control" type="text" id="txtelefono" name="txtelefono" maxlength="10">
                            </div>
                        </div>
                       
                        <div class="col-md-6">
                            <div class="input-item col-xs-12">
                                <label for="txtdir">Direccion:
                                    <span style="color:red">*</span>
                                </label>
                            </div>
                            <input class="form-control" type="text" id="txtdir" name="txtdir">
                        </div>
                        
                        <div class="col-md-6">
                            <div class="input-item col-xs-12">
                                <label for="txtfecha">Fecha de nacimiento
                                    <span style="color:red">*</span>
                                </label>
                                <input class="form-control" type="date" id="txtfecha" name="txtfecha">
                            </div>
                        </div>
                     
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Cancelarr</button>
                <button type="button" class="btn btn-primary" onclick="RegistrarUsuarios();">Registar
                    Información</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-Refistro -->
</div>

<!--Modal editar-->
<div class="modal fade" id="editar-usuario">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><B>Editar usuario</B></h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <form id="frmEditar" method="POST">
                        <input type="hidden" id="txtCodigo" name="txtCodigo">

                        <div class="col-md-6">
                            <div class="input-item col-xs-12">
                                <label for="txtIdentificacion">Identificación
                                    <span style="color:red">*</span>
                                </label>
                            </div>
                            <input class="form-control" type="text" id="txtIdentificacion" name="txtIdentificacion" disabled>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="input-item col-xs-12">
                                <label for="txtemail">E-mail
                                    <span style="color:red">*</span>
                                </label>
                            </div>
                            <input class="form-control" type="text" id="txtemail" name="txtemail" disabled>
                        </div>
                         <br>
                        <div class="col-md-6">
                            <div class="input-item col-xs-12">
                                <label for="txtNombre">Nombre
                                    <span style="color:red">*</span>
                                </label>
                            </div>
                            <input class="form-control" type="text" id="txtNombre" name="txtNombre">
                        </div>
                       
                        <div class="col-md-6">
                            <div class="input-item col-xs-12">
                                <label for="txtTelefono">Telefono
                                    <span style="color:red">*</span>
                                </label>
                            </div>
                            <input class="form-control" type="text" id="txtTelefono" name="txtTelefono" maxlength="10">
                        </div>
                        <br>
                        <div class="col-md-6">
                            <div class="input-item col-xs-12">
                                <label for="txtDir">Direccion:
                                    <span style="color:red">*</span>
                                </label>
                            </div>
                            <input class="form-control" type="text" id="txtDir" name="txtDir">
                        </div>
                        
                       <div class="col-md-6">
                            <div class="input-item col-xs-10">
                                <label for="txtFecha">Fecha nacimiento
                                    <span style="color:red">*</span>
                                </label>
                            </div>
                            <input class="form-control" type="date" id="txtFecha" name="txtFecha">
                       </div>
                       
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="EditarUsuario();">Actualizar
                    Información</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!--Fin Modal editar-->
<!--Modal paara editar estado-->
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
                        <p class="mensajeconfirm" style="text-align:center;"><B>¿Está seguro
                                deshabilitar
                                este
                                Usuario?</B></p>
                    </section>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Cerrar</button>
                <button type="button" class="btn btn-primary" id="confirmar-ok" onclick="acceptConfirm();">OK</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
</div>
<!--Fin modal editar estado-->


<script src="javascripts/gestionarusuarios.js"></script>