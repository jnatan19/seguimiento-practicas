<div class="content-wrapper">
    <div class="col-xs-12">
        <div class="box">
            <div class="row">
                <div class="col-md-11">
                    <div class="box-header">
                        <h1 class="box-title"><B>Empresas a registrar</B></h1>
                    </div><!--Fin div box-header-->
                </div><!--Fin div col-md-11 -->
            </div><!--Fin div row-->
            <div class="box-body">
                        <div class="well well-sm">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="well well-sm">
                                        <table id="tbl_empresaregistro" class="table table-hover table-striped table-condesed" width="100%">
                                            <thead class="titulo">
                                            <th>N°</th>
                                            <th>Nit</th>
                                            <th>Nombre</th>
                                            <th>Correo</th>
                                            <th>Telefono</th>
                                            <th>Direccion</th>
                                            <th>Fecha de Creacion</th>
                                            <th>Acciones</th>
                                            </thead> 
                                            <tbody>
                                            </tbody>
                                        </table>    
                                    </div>
                                </div>
                            </div>    
                        </div> 
            </div><!--Fin div box-body-->
        </div><!--Fin div box-->
    </div><!--Fin div col-xs-12-->
</div><!--content-wrapper-->
<!--modal Registro-->
<div class="modal fade" id="registrar-empresa">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><B>Nuevo usuario empresa</B></h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <form id="FormuRegEmp" method="POST">
                        <input type="hidden" id="id_creacuenta" name="id_creacuenta" value=""></input>
                        <div class="col-md-12">
                            <div class="input-item col-xs-12">
                                <label for="nit_creacuenta">Nit:<span class="required">*</span></label>
                                <input type="number" name="nit_creacuenta" id="nit_creacuenta" class="form-control" value="" disabled>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="input-item col-xs-12">
                                <label>Nombre:<span class="required">*</span></label>
                                 <input type="text" name="nombre_creacuenta" id="nombre_creacuenta" class="form-control" value="" disabled> 
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="input-item col-xs-12">
                                <label for="correo_creacuenta">Correo:<span class="required">*</span></label>
                                <input type="email" name="correo_creacuenta" id="correo_creacuenta" class="form-control" value="" disabled>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="input-item col-xs-12">
                                <label>Telefono:<span class="required">*</span></label>
                                 <input type="number" name="telefono_creacuenta" id="telefono_creacuenta" class="form-control" value="" disabled> 
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="input-item col-xs-12">
                                <label for="direccion_creacuenta">Direccion:<span class="required">*</span></label>
                                <input type="text" name="direccion_creacuenta" id="direccion_creacuenta" class="form-control" value="" disabled>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="input-item col-xs-12">
                                <label>Fecha de creacion:<span class="required">*</span></label>
                                 <input type="text" name="fecha_creacuenta" id="fecha_creacuenta" class="form-control" value="" disabled> 
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="RegitrarUsuarioEmpresa();">Crear Usuario</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-Refistro -->
</div>

</div>
<div class="modal fade" id="modaleliminaremp">
        <div class="modal-dialog" style="width:38vw">
            <div class="modal-content">
                <div class="modal-header bg-primary">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title"><B>Confirmar</B></h4>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <input type="hidden" id="ideliminar" value="">
                        <section>
                            <p style="text-align:center"><B>¿Está seguro de eliminar este registro?</B></p>
                        </section>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger pull-left" data-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-primary" onclick="eliminar()">OK</button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!--fin modal para editar el estado de la inscripción del estudiante -->
    </div>
    <script src="javascripts/gestionarempresa.js"></script>