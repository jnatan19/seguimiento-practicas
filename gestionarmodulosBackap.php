<div class="content-wrapper">
    <div class="col-xs-12">
        <div class="box">
            <div class="row">
                <div class="col-md-11">
                    <div class="box-header">
                        <h3 class="box-title"><B>Gestionar Módulos:</B></h3>
                    </div>
                </div>
      
            </div>


            <ul class="nav nav-tabs">
                 <li class="active"><a data-toggle="tab" href="#op1">Registro de Módulos</a></li>
                 <li><a data-toggle="tab" href="#op2">Planes de estudio</a></li>
                 <li><a data-toggle="tab" href="#clonarmodul">Clonar módulos</a></li>
            </ul>
            <div class="tab-content">
                <div id="op1" class="tab-pane fade in active">
                    <div class="box-body">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 18px; padding: 12px 24px;">
                            <button type="button" class="btn btn-primary" data-toggle="modal" onclick="ModalRegistrarModulos();">Nuevo Módulo</button>
                        </div>
                    </div>
            <!-- /.box-header -->
            <div class="box-body table-responsive ">
                <table class="table table-hover table-striped table-condesed" id="tbl_modulos" width="100%">
                    <thead class="titulo">
                        <tr>
                            <th>No.</th>
                             <th>Módulo</th>
                            <th>Versión </th>
                            <th>I.H</th>
                            <th>Programa </th>
                            <th>Sede</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
           </div>
            <div id="op2" class="tab-pane fade">
                <div class="box-body">
                    <div class="row">
                        <div class="col-md-3" >
                            <label for="txtRSede">Sede:<span class="required">*</span></label>
                                <select class="form-control" name="sede" id="sede"></select>
                        </div>
                        <div class="col-md-7" >
                            <label for="blp2" id="lbl2">Programa:<span class="required">*</span></label>
                            <select class="form-control" name="porgrama" id="programa"></select>
                        </div>
                        <div class="col-md-2" style="top:25px;" >
                            <button type="button" id="btnConsultar" class="btn btn-block btn-primary">Consultar</button>
                        </div>
                    </div>
                    <div class="row" id="resultado" style="display: none">   
                        <div class="col-xs-12">
                            <div class="box-body">
                                <table id="tbl_modulo" class="table table-hover table-striped table-condesed" width="100%">
                                    <thead class="titulo">
                                        <th>No</th>
                                        <th>Módulo</th>
                                        <th>Versión</th>
                                        <th>int</th>
                                    </thead> 
                                    <tbody>
                                    </tbody>
                                    <tfoot>
                                        <td colspan="3">Total Horas</td>
                                        <td id="total"></td>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                        <!-- /.col -->
                        <!-- /.row -->
                    </div>
                </div>
            </div>
                        <div id="clonarmodul" class="tab-pane fade">
                            <div class="box-body">
                                <form id="ClonarModulosProg" method="POST">
                                    <div class="row">
                                        <div class="col-md-4" >
                                            <label for="sedeorimod">Sede origen:<span class="required">*</span></label>
                                                <select class="form-control" name="sedeorimod" id="sedeorimod"></select>
                                        </div>
                                        <div class="col-md-4" >
                                            <label for="programamod" >Programa origen:<span class="required">*</span></label>
                                            <select class="form-control" name="programamod" id="programamod"></select>
                                        </div>
                                        <div class="col-md-4" >
                                            <label for="sededestmod" >Sede destino:<span class="required">*</span></label>
                                            <select class="form-control" name="sededestmod" id="sededestmod"></select>
                                        </div>
                                        <div class="col-md-2"><br>
                                            <button type="button" id="clonmod" class="btn btn-block btn-primary" onclick="ClonarPrograma();">Clonar</button>
                                        </div>
                                    </div>
                                </form>
                                <div  style="display: flex; justify-content: space-between; margin-bottom: 18px; padding: 12px 24px;">
                                    <div class="input-group input-group-sm hidden-xs" style="width: 250px;"></div>
                                </div>
                                    <div id="losclonesmodul" style="display: none">
                                        <table id="tbl_clonesmodul" class="table table-hover table-striped table-condesed" width="100%">
                                            <thead class="titulo">
                                                <th>N°</th>
                                                <th>Módulo</th>
                                                <th>Versión</th>
                                                <th>IH</th>
                                                <th>Programa</th>
                                                <th>Sede</th>
                                            </thead> 
                                            <tbody>
                                            </tbody>
                                        </table>
                                    </div>    
                            </div>    
                        </div> 
        </div>
        <!-- /.content -->
    </div>
    <!--modal editar modulos-->
    <div class="modal fade" id="editar-modulos">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title"><B>Editar Módulos</B></h4>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <form id="Editar-Modulos" method="POST">
                            <input class="form-control" type="hidden" id="EIdModulo">
                          <div class="input-item col-xs-12">
                                <label for="EnombreModulo">Nombre Módulo
                                    <span class="required">*</span>
                                </label>
                            </div>
                            <div class="input-item col-xs-12">
                                <input class="form-control" type="text" id="EnombreModulo" name="EnombreModulo">
                            </div>
                            <div class="input-item col-xs-12">
                                <label for="EacronimoModulo">Versión Pensúm
                                    <span class="required">*</span>
                                </label>
                            </div>
                            <div class="input-item col-xs-12">
                                <select class="form-control" id="Eversion" name="Eversion">
                                </select>
                            </div>
                            <div class="input-item col-xs-12">
                                <label for="EintenHoras">Intensidad de Horas
                                    <span class="required">*</span>
                                </label>
                            </div>
                            <div class="input-item col-xs-12">
                                <input class="form-control" type="text" id="EintenHoras" name="EintenHoras">
                            </div>
                            <div class="input-item col-xs-12">
                                <label for="ESedeProgramaModulo">Sede Módulo
                                    <span class="required">*</span>
                                </label>
                            </div>
                            <div class="input-item col-xs-12">
                                <select class="form-control" id="ESedeProgramaModulo" name="ESedeProgramaModulo">
                                </select>
                            </div>
                            <div class="input-item col-xs-12">
                                <label for="EProgramaModulo" id="leibel">Programa
                                    <span class="required">*</span>
                                </label>
                            </div>
                            <div class="input-item col-xs-12">
                                <select class="form-control" id="EProgramaModulo" name="EProgramaModulo">
                                </select>
                            </div>
                            <div class="input-item col-xs-12">
                                <label for="EestadoModulo">Estado
                                    <span class="required">*</span>
                                </label>
                            </div>
                            <div class="input-item col-xs-12">
                                <select class="form-control" id="EestadoModulo" name="EestadoModulo">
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
                    <button type="button" class="btn btn-primary" onclick="ActualizarInfoModulos();">Actualizar
                        Información</button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
    </div>
    <div class="modal fade" id="registrar-modulos">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title"><B>Nuevo Módulo</B></h4>
                </div>
                <!-- modal registrar modulos-->
                <div class="modal-body">
                    <div class="row">
                        <form id="Registrar-Modulos" method="POST">
                     
                            <div class="input-item col-xs-12">
                                <label for="RnombreModulo">Nombre Módulo
                                    <span class="required">*</span>
                                </label>
                            </div>
                            <div class="input-item col-xs-12">
                                <input class="form-control" type="text" id="RnombreModulo" name="RnombreModulo">
                            </div>
                            <div class="input-item col-xs-12">
                                <label for="Rversion">Versión Pensúm
                                    <span class="required">*</span>
                                </label>
                            </div>
                            <div class="input-item col-xs-12">
                                <select class="form-control" id="Rversion" name="Rversion">
                                </select>
                            </div>
                            <div class="input-item col-xs-12">
                                <label for="RintenModulo">Intensidad de Horas
                                    <span class="required">*</span>
                                </label>
                            </div>
                            <div class="input-item col-xs-12">
                                <input class="form-control" type="text" id="RintenModulo" name="RintenModulo">
                            </div>
                            <div class="input-item col-xs-12">
                                <label for="RSedeProgramaModulo">Sede Módulo
                                    <span class="required">*</span>
                                </label>
                            </div>
                            <div class="input-item col-xs-12">
                                <select class="form-control" id="RSedeProgramaModulo" name="RSedeProgramaModulo">
                                </select>
                            </div>
                            <br>
                            <div class="input-item col-xs-12">
                                <label for="ProgramaModulo">Programa:
                                    <span class="required">*</span>
                                </label>
                            </div>
                            <div class="input-item col-xs-12">
                                <select class="form-control" id="ProgramaModulo"  name="ProgramaModulo">
                                </select>
                            </div>
                            <div class="input-item col-xs-12">
                                <label for="RestadoModulo">Estado
                                    <span class="required">*</span>
                                </label>
                            </div>
                            <div class="input-item col-xs-12">
                                <select class="form-control" id="RestadoModulo" name="RestadoModulo">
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
                    <button type="button" class="btn btn-primary" onclick="RegistrarInfoModulos();">Guardar</button>
                </div>
            </div>
            <!--fin modal registrar modulos-->
        </div>
        <!-- /.modal-dialog -->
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
                            <p class="mensajeconfirm" style="text-align:center"><B>¿Está seguro de Deshabilitar
                                    este
                                    Módulo?</B></p>
                        </section>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger pull-left" data-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-primary" id="confirmar-ok"
                        onclick="acceptConfirm()">OK</button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
    </div>
    <!--fin modal para editar el estado de la inscripción del estudiante -->
  

<!--Modal clonar modulos -->
   <div class="modal fade" id="clonar-modulos">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title"><B>Clonar  Módulos</B></h4>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <form id="Clonar-Modulos" method="POST">
                            <input class="form-control" type="hidden" id="CdModulo">
                            <input class="form-control" type="hidden" id="CPrograma">
                          <div class="input-item col-xs-12">
                                <label for="EnombreModulo">Nombre Módulo
                                    <span class="required">*</span>
                                </label>
                            </div>
                            <div class="input-item col-xs-12">
                                <input class="form-control" type="text" id="CnombreModulo" name="CnombreModulo">
                            </div>
                            <div class="input-item col-xs-12">
                                <label for="EacronimoModulo">Versión Pensúm
                                    <span class="required">*</span>
                                </label>
                            </div>
                            <div class="input-item col-xs-12">
                                <select class="form-control" id="Cversion" name="Cversion">
                                </select>
                            </div>
                            <div class="input-item col-xs-12">
                                <label for="EintenHoras">Intensidad de Horas
                                    <span class="required">*</span>
                                </label>
                            </div>
                            <div class="input-item col-xs-12">
                                <input class="form-control" type="text" id="CintenHoras" name="CintenHoras">
                            </div>
                            <div class="input-item col-xs-12">
                                <label for="ESedeProgramaModulo">Sede Módulo
                                    <span class="required">*</span>
                                </label>
                            </div>
                            <div class="input-item col-xs-12">
                                <select class="form-control" id="CSedeProgramaModulo" name="CSedeProgramaModulo">
                                </select>
                            </div>
                            <div class="input-item col-xs-12">
                                <label for="EProgramaModulo" id="leibel">Programa
                                    <span class="required">*</span>
                                </label>
                            </div>
                            <div class="input-item col-xs-12">
                                <select class="form-control" id="CProgramaModulo" name="CProgramaModulo">
                                </select>
                            </div>
                            <div class="input-item col-xs-12">
                                <label for="CestadoModulo">Estado
                                    <span class="required">*</span>
                                </label>
                            </div>
                            <div class="input-item col-xs-12">
                                <select class="form-control" id="CestadoModulo" name="CestadoModulo">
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
                    <button type="button" class="btn btn-primary" onclick="ClonarModudulo();">Actualizar
                        Información</button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
    </div>





    <script src="javascripts/gestionarmodulos.js"></script>