    <div class="content-wrapper">
        <div class="col-xs-12">
            <div class="box">
                <div class="row">
                    <div class="col-md-11">
                        <div class="box-header">
                            <h1 class="box-title"><B>Empresas</B></h1>
                        </div>
                    </div>
                </div>
                <div class="box-body">
                    <ul class="nav nav-pills">
                        <li class="active"><a data-toggle="tab" href="#auto">Empresas Registradas <i class="fa fa-briefcase" style="font-size:24px"></i></a></li>
                        <li class=""><a data-toggle="tab" href="#solicitar">Solicitudes Activas <i class="fa fa-calendar-check-o" style="font-size:24px"></i> <span class="badge" id="Nsolactiva"></span></a></li>
                        <li class=""><a data-toggle="tab" href="#tbl_canceladas">Solicitudes Canceladas <i class="fa fa-calendar-times-o" style="font-size:24px"></i> <span class="badge" id="Nsolinactiva"></span></a></li>
                        <li class=""><a data-toggle="tab" href="#tbl_proceso">Solicitudes en Proceso <i class="fa fa-calendar-plus-o" style="font-size:24px"></i> <span class="badge" id="Nsolproceso"></span></a></li>
                        <li class=""><a data-toggle="tab" href="#tbl_asignadas">Solicitudes Asignadas <i class="fa fa-check-square-o" style="font-size:24px"></i> <span class="badge" id="Nsolasignada"></span></a></li>

                        <!-- <li class=""><a data-toggle="tab" href="#informe">Informes</a></li>-->
                    </ul>

                    <div class="tab-content">
                        <br>
                        <div id="solicitar" class="tab-pane fade">
                            <div class="row">
                                <div class="col-md-12">
                                    <table id="tbl_solicitudes" class="table table-hover table-striped table-condesed" width="100%">
                                        <thead class="titulo">
                                            <th>N°</th>
                                            <th>No Solicitud</th>
                                            <th>Empresa</th>
                                            <th>Programa</th>
                                            <th>Vacantes</th>
                                            <th>Fecha limite</th>
                                            <th>Estado </th>
                                            <th colspan="3" style="width:20%;">Acción</th>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>

                                </div>
                            </div>
                        </div>
                        <div id="auto" class="tab-pane fade in active">
                            <div class="row">
                                <div class="box-body table-responsive ">

                                    <div class="box-body">
                                        <div id="ListadoDeEmpresas"></div>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <div id="tbl_canceladas" class="tab-pane fade">
                            <div class="row">
                                <div class="col-md-12">

                                    <table id="tbl_solicitudes_canceladas" class="table table-hover table-striped table-condesed" width="100%">
                                        <thead class="titulo">
                                            <th>N°</th>
                                            <th>No Solicitud</th>
                                            <th>Empresa</th>
                                            <th>Programa</th>
                                            <th>Vacantes</th>
                                            <th>Fecha solicitud</th>
                                            <th>Fecha cancelación</th>
                                            <th>Motivo cancelación</th>
                                            <th>Estado </th>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div id="tbl_proceso" class="tab-pane fade">
                            <div class="row">
                                <div class="col-md-12">

                                    <table id="tbl_solicitudes_procesadas" class="table table-hover table-striped table-condesed" width="100%">
                                        <thead class="titulo">
                                            <th>N°</th>
                                            <th>No Solicitud</th>
                                            <th>Empresa</th>
                                            <th>Programa</th>
                                            <th>Vacantes</th>
                                            <th>Fecha solicitud</th>
                                            <th>Fecha Proceso</th>
                                            <th>Observaciones del proceso</th>
                                            <th>Estado </th>
                                            <th>Acción </th>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div id="tbl_asignadas" class="tab-pane fade">
                            <div class="row">
                                <div class="col-md-12">

                                    <table id="tbl_solicitudes_asignadas" class="table table-hover table-striped table-condesed" width="100%">
                                        <thead class="titulo">
                                            <th>N°</th>
                                            <th>No Solicitud</th>
                                            <th>Empresa</th>
                                            <th>Programa</th>
                                            <th>Vacantes</th>
                                            <th>Fecha solicitud</th>
                                            <th>Fecha Asignación</th>
                                            <th>Observaciones</th>
                                            <th>Estado </th>
                                            <th>Acción </th>
                                        </thead>
                                        <tbody>
                                        </tbody>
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


    <div class="modal fade" id="DetalleSolicitud">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title"><B>Detalle solicitud</B></h4>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12 col-xs-12">
                            <section>
                                <div class="row">
                                    <div class="col-md-12 col-xs-12">
                                        <label for="progra">Empresa:</label>
                                        <input type="hidden" id="id_detallesol" name="id_detallesol">
                                        <input type="text" id="nomemp" data-toggle="tooltip" title="Nombre empresa" class="form-control" value="" disabled>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 col-xs-12">
                                        <label for="progra">Programa:</label>
                                        <input type="text" name="progra" data-toggle="tooltip" title="Programa relacionado con la vacante" id="progra" class="form-control" value="" disabled>
                                    </div>
                                    <div class="col-md-6 col-xs-12">
                                        <label for="numprac">N° Practicantes:</label>
                                        <input type="number" name="numprac" data-toggle="tooltip" title="Número de practicantes solicitados" id="numprac" class="form-control" value="" disabled>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 col-xs-12">
                                        <label for="munici">municipio:</label>
                                        <input type="text" name="munici" id="munici" data-toggle="tooltip" title="Municipio donde se encuentran ubicados" class="form-control" value="" disabled>
                                    </div>
                                    <div class="col-md-6 col-xs-12">
                                        <label for="fechalte">Fecha limite:</label>
                                        <input type="text" name="fechalte" id="fechalte" data-toggle="tooltip" title="Fecha limite para la asignación del practicante" class="form-control" value="" disabled>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12 col-xs-12">
                                        <label for="descri">Descripción:</label>
                                        <textarea name="descri" id="descri" class="form-control" data-toggle="tooltip" title="Descripción de las funciones a realizar por el practicante" placeholder="Ingrese observaciones..." style="height: 100px;resize:none;" disabled></textarea>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12 col-xs-12">
                                        <label for="requisi">Requisitos:</label>
                                        <textarea name="requisi" id="requisi" data-toggle="tooltip" title="Requisitos que se deben cumplir" class="form-control" placeholder="Ingrese observaciones..." style="height: 100px;resize:none;" disabled></textarea>
                                    </div>
                                </div>
                            </section>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-dismiss="modal">Cerrar</button>

                </div>
            </div>
        </div>
    </div>



    <div class="modal fade" id="eliminarempresa">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title"><B>Confirmar</B></h4>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <section>
                            <p class="mensajeconfirm" style="text-align:center;"></p>
                            <input type="hidden" name="idempresaeli" id="idempresaeli">
                            <input type="hidden" name="nitempresaeli" id="nitempresaeli">
                        </section>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-primary" onclick="EliminacionConfirmada();">OK</button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
    </div>





    <div id="detalleempresa" class="modal fade" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title"><B>Información empresa</B></h4>
                </div>



                <ul class="nav nav-tabs">
                    <li class="active"><a data-toggle="tab" href="#op1">Información Empresa</a></li>
                    <li><a data-toggle="tab" href="#op2">Documentos</a></li>

                </ul>

                <div class="tab-content">
                    <div id="op1" class="tab-pane fade in active">
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <section>
                                        <div class="row">
                                            <form id="Mostrar-Empresa" method="POST">
                                                <div class="input-item col-md-6 col-xs-12">
                                                    <label for="mostrar_nit">Nit
                                                        <span class="required">*</span>
                                                    </label>
                                                    <input type="number" name="mostrar_nit" data-toggle="tooltip" title="Nit de la empresa" id="mostrar_nit" class="form-control" value="" disabled>
                                                </div>
                                                <div class="input-item col-md-6 col-xs-12">
                                                    <label for="mostrar_empresa">Nombre empresa
                                                        <span class="required">*</span>
                                                    </label>
                                                    <input type="text" name="mostrar_empresa" data-toggle="tooltip" title="Nombre de la empresa" id="mostrar_empresa" class="form-control" value="" disabled>
                                                </div>
                                                <div class="input-item col-md-6 col-xs-12">
                                                    <label for="mostrar_sector">Sector empresarial:
                                                        <span class="required">*</span>
                                                    </label>
                                                    <select name="mostrar_sector" id="mostrar_sector" data-toggle="tooltip" title="Sector empresarial al que pertenece" class="form-control"></select>
                                                </div>
                                                <div class="input-item col-md-6 col-xs-12">
                                                    <label for="mostrar_correo">Email
                                                        <span class="required">*</span>
                                                    </label>
                                                    <input type="email" name="mostrar_correo" id="mostrar_correo" data-toggle="tooltip" title="Email de la empresa" class="form-control" value="" disabled>
                                                </div>
                                                <div class="input-item col-md-6 col-xs-12">
                                                    <label for="mostrar_telefono">Teléfono:
                                                        <span class="required">*</span>
                                                    </label>
                                                    <input type="number" name="mostrar_telefono" id="mostrar_telefono" data-toggle="tooltip" title="Teléfono de la empresa" class="form-control" maxlength="10" oninput="if(this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" value="">
                                                </div>
                                                <div class="input-item col-md-6 col-xs-12">
                                                    <label for="mostrar_representante">Representante legal:
                                                        <span class="required">*</span>
                                                    </label>
                                                    <input type="text" name="mostrar_representante" id="mostrar_representante" data-toggle="tooltip" title="Nombre del representante legal" class="form-control" value="">
                                                </div>
                                                <div class="input-item col-md-6 col-xs-12">
                                                    <label for="personadecontacto">Persona de Contacto:
                                                        <span class="required">*</span>
                                                    </label>
                                                    <input type="text" name="personadecontacto" id="personadecontacto" data-toggle="tooltip" title="Nombre de la persona a contactar en la empresa" class="form-control" value="">
                                                </div>
                                                <div class="input-item col-md-6 col-xs-12">
                                                    <label for="celularcontacto">Telefono/celular:
                                                        <span class="required">*</span>
                                                    </label>
                                                    <input type="number" name="celularcontacto" id="celularcontacto" data-toggle="tooltip" title="Teléfono de la persona de contacto" class="form-control" class="form-control" value="" maxlength="10" oninput="if(this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);">
                                                </div>
                                                <div class="input-item col-md-6 col-xs-12">
                                                    <label for="mostrar_departamento">Departamento:
                                                        <span class="required">*</span>
                                                    </label>
                                                    <select name="mostrar_departamento" id="mostrar_departamento" data-toggle="tooltip" title="Departamento en el que se encuentran ubicados" class="form-control"></select>
                                                </div>
                                                <div class="input-item col-md-6 col-xs-12">
                                                    <label for="mostrar_municipio">Municipio:
                                                        <span class="required">*</span>
                                                    </label>
                                                    <select name="mostrar_municipio" data-toggle="tooltip" title="Municipio en el que se encuentran ubicados" id="mostrar_municipio" class="form-control"></select>
                                                </div>
                                                <div class="input-item col-md-12 col-xs-12">
                                                    <label for="mostrar_direccion">Dirección:
                                                        <span class="required">*</span>
                                                    </label>
                                                    <input type="text" name="mostrar_direccion" id="mostrar_direccion" data-toggle="tooltip" title="Dirección de la empresa" class="form-control" value="">
                                                </div>
                                            </form>
                                        </div>
                                    </section>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger pull-left" data-dismiss="modal">Cancelar</button>
                            <button id="btn-confirmar-Agregar" type="button" class="btn btn-primary" onclick="ActualizarEmpresa();">Guardar cambios</button>
                        </div>
                    </div>
                    <div id="op2" class="tab-pane fade">
                        <div class="modal-body">
                            <div class="row">
                                <div class="input-item col-md-12 col-xs-12">
                                    <table id="enlacedocumento" class="table table-hover table-striped table-condesed" width="100%">
                                        <thead class="titulo">
                                            <th>N°</th>
                                            <th>Documento</th>
                                            <th>Descarga</th>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>


            </div>
        </div>
    </div>


    <div class="modal fade" id="Neyla">
        <div class="modal-dialog">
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
                    <button type="button" class="btn btn-danger pull-left" data-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" id="confirmar-ok" onclick="acceptConfirm()">OK</button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
    </div>



    <!-- modal procesar  las solicitues de practicantes -->
    <div class="modal fade" id="procesar-solicitud">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title"><B>Procesar Solicitud</B></h4>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <form id="Procesar-Solicitud" method="POST">
                            <input type="hidden" name="txtPidsolicitud" id="txtPidsolicitud" value="">

                            <div class="input-item col-md-12 col-xs-12">
                                <label>Programa académico:</label>
                                <span class="form-control" id="Pprograma"></span>
                            </div>


                            <div class="input-item col-md-12 col-xs-12">
                                <label>Número de vacante:</label>
                                <span class="form-control" id="Ppracticante"></span>
                            </div>
                            <div class="input-item col-md-12 col-xs-12">
                                <label>Obsevaciónes:</label>
                                <textarea name="txtPobservacion" id="txtPobservacion" class="form-control" placeholder="Ingrese los motivos..." style="resize:none">
                            </textarea>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger pull-left" data-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" onclick="ProcesarSolicitud();">Guardar</button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>


    <!-- modal asignar  las solicitues de practicantes -->
    <div class="modal fade" id="asignar-solicitud">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title"><B>Asignar Solicitud</B></h4>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <form id="Asignar-Solicitud" method="POST">
                            <input type="hidden" name="txtAidsolicitud" id="txtAidsolicitud" value="">

                            <div class="input-item col-md-12 col-xs-12">
                                <label>Programa académico:</label>
                                <span class="form-control" id="Aprograma"></span>
                            </div>


                            <div class="input-item col-md-12 col-xs-12">
                                <label>Número de vacante:</label>
                                <span class="form-control" id="Apracticante"></span>
                                <label>Estado para el proceso</label>
                                <select name="opcion_en_proceso" id="opcion_en_proceso" class="form-control">
                                    <option value="" disabled selected>Seleccionar estado</option>
                                    <option value="2">Seguir en proceso</option>
                                    <option value="3">Cambiar a asignado</option>
                                    <option value="4">Cancelar solicitud</option>
                                </select>
                            </div>
                            <div class="input-item col-md-12 col-xs-12">
                                <label>Obsevaciónes:</label>
                                <textarea name="txtAobservacion" id="txtAobservacion" class="form-control" placeholder="Ingrese los motivos..." style="height: 200px;resize:none;"></textarea>

                            </div>

                        </form>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger pull-left" data-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" onclick="AsignarSolicitud();">Guardar</button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>

    <!-- modal cancelar las solicitues de practicantes -->
    <div class="modal fade" id="cancelar-solicitud">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title"><B>Cancelar Solicitud</B></h4>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <form id="Cancelar-Solicitud" method="POST">
                            <input type="hidden" name="txtCidsolicitud" id="txtCidsolicitud" value="">

                            <div class="input-item col-md-12 col-xs-12">
                                <label>Programa académico:</label>
                                <span class="form-control" id="Nprograma"></span>
                            </div>


                            <div class="input-item col-md-12 col-xs-12">
                                <label>Número de vacante:</label>
                                <span class="form-control" id="Npracticante"></span>
                            </div>


                            <div class="input-item col-md-12 col-xs-12">
                                <label>Explique los motivos de cancelación:</label>
                                <textarea name="txtmotivo" id="txtmotivo" class="form-control" placeholder="Ingrese los motivos...">
                            </textarea>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger pull-left" data-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" onclick="CancelarSolcitudes();">Guardar</button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>




    <script src="https://raw.githack.com/eKoopmans/html2pdf/master/dist/html2pdf.bundle.js"></script>
    <script src="javascripts/gestionarenlaceemp.js"></script>