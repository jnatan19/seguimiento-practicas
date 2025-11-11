<style>
    .caja-seleccion {
        display: block;
        cursor: pointer;
    }

    #tbl_multiple {
        margin: 0;
        padding: 0;
    }

    #tbl_multiple thead,
    #tbl_multiple tbody {
        display: block;
    }

    #tbl_multiple tr {
        width: 100%;
    }

    #tbl_multiple tbody {
        height: 300px;
        overflow-y: auto;
        overflow-x: hidden;
    }
</style>
<div class="content-wrapper">
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box" style="padding-bottom:20px; padding-left: 10px; padding-right: 10px; padding-top: 10px;">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="box-header">
                                <h1 class="box-title"><B>Crear Cursos</B></h1>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <p class="help-block">Para la creación de los cursos tenga en cuenta con anterioridad la creación de los periodos, sedes, programas, horarios, docecentes y modulos, para asignar de una los grupos, tambien se le aconseja crear grupos con moderación ya que el registro indiscriminado e innecesario genera basura.
                            </p>
                        </div>

                        <div class="col-md-2">
                            <label for="lblsede">Período: <span class="required">*</span></label>
                            <select name="periodo" id="periodo" class=" form-control select2"></select>
                        </div>

                        <div class="col-md-2">
                            <label>Sede: <span class="required">*</span></label>
                            <select name="sede" id="sede" class=" form-control"></select>
                        </div>

                        <div class="col-md-4">
                            <label>Programa: <span class="required">*</span></label>
                            <select name="programa" id="programa" class="form-control select2"></select>
                        </div>

                        <div class="col-md-4">
                            <label>Link WhatsApp: <span class="required"></span></label>
                            <input type="text" name="link" id="link" class="form-control" autocomplete="off" placeholder="Opcional">
                        </div>

                        <div class="col-md-2">
                            <label>Horario: <span class="required">*</span></label>
                            <select name="horario" id="horario" class="form-control select2"></select>
                        </div>

                        <div class="col-md-2">
                            <label>Cód. Grupo/Curso: <span class="required">*</span></label>
                            <input type="text" name="curso" id="curso" class="form-control text-uppercase" autocomplete="off">
                        </div>

                        <div class="col-md-3">
                            <label>Docente: <span class="required">*</span></label>
                            <select style="width: 100%;" name="docente" id="docente" class="form-control select2">
                                <option value="">Seleccione docente</option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label>Modulo: <span class="required">*</span></label><!-- select2 -->
                            <select style="width: 100%;" name="modulo" id="modulo" class="form-control ">
                                <option value="">Seleccione modulo</option>
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label style="color:transparent">Hola</label>
                            <button class="btn btn-block btn-primary" id="btn-guardar" onclick="GuardarCurso();">Guardar</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--  -->
        <div class="row">
            <div class="col-md-12">
                <div class="box" style="padding-bottom:20px; padding-left: 10px; padding-right: 10px; padding-top: 10px;">
                    <div id="accion_iniciar_copia">
                        <div class="btn btn-warning" title="Copiar grupos" onclick="listarCursosParaCopiar()">Copiar grupos</div> <i style="cursor: pointer;" class="fa fa-info-circle text-primary" onclick="verInfoCopiarGrupos()"></i>
                    </div>
                    <div id="accion_proceso_copia" style="display: none;">
                        <div class="btn btn-success" onclick="eleccionGrupos()">Continuar</div>
                        <div class="btn btn-danger" onclick="cancelarCopia()">Cancelar</div>
                    </div>
                    <div id="accion_proceso_final_copia" style="display: none;">
                        <div class="btn btn-warning" onclick="hacerCopiaCursos()">Hacer copia</div>
                        <div class="btn btn-danger" onclick="cancelarCopia_ultimoPaso()">Cancelar</div>
                    </div>
                    <br>
                    <div id="tabla_uno">
                        <table class="table table-hover table-striped table-condesed table-responsive" id="tbl_curso" style="width:100%; font-size: 80% !important">
                            <thead class="titulo">
                                <tr>
                                    <th>No</th>
                                    <th>Curso</th>
                                    <th>Periodo</th>
                                    <th>Programa</th>
                                    <th>Modulo</th>
                                    <th>Docente</th>
                                    <th>Sede/Horario</th>
                                    <th>Estado/Registro</th>
                                    <th>Acción</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                    <div id="tabla_dos" style="display: none;">
                        <table class="table table-hover table-condenced table-striped table-scroll" id="tbl_multiple">
                            <thead>
                                <tr>
                                    <td><label><input type="checkbox" name="check-todos" id="check-todos"> ELIGE LOS GRUPOS O CURSOS A COPIAR, DESPUES DE VERIFICAR QUE NO FALTA ALGUNO DALE AL BOTON DE CONTINUAR</label></td>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                    <div id="elegidos" style="display: none;"></div>
                </div>
            </div>
        </div>
    </section>
</div>

<div class="modal fade" id="ModalEstadoCurso">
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
                        <p class="mensajeconfirm" style="text-align:center"><B>¿Está seguro de cambiar el estado del curso?</B>
                        </p>
                    </section>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Cancelar</button>
                <button type="button" id="confirmar-ok" class="btn btn-primary" onclick="corfirmar();">OK</button>
            </div>
        </div>
    </div>
</div>



<div class="modal fade" id="ModalAbrirCurso">
    <div class="modal-dialog" style="width:38vw">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><B>Abrir Curso</B></h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <section>
                        <input type="hidden" name="Aidcurso" id="Aidcurso">
                        <p class="mensajeconfirm" style="text-align:center"><B>¿Está seguro de abrir el curso seleccionado?</B>
                        </p>
                    </section>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="AbrirCurso();">Aceptar</button>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="ModalEditarCurso">
    <div class="modal-dialog" style="width:50vw">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><B>Editar</B></h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <form id="Editar-Curso" method="POST">
                        <input type="hidden" name="Eidcurso" id="Eidcurso">

                        <div class="input-item col-md-6">
                            <label for="txtEcodigo">Código: <span class="required">*</span></label>
                            <input type="text" name="txtEcodigo" id="txtEcodigo" class="form-control" placeholder="Código grupo/Curso">
                        </div>

                        <div class="input-item col-md-6">
                            <label>Sede del curso: <span class="required">*</span></label>
                            <select name="txtEsede" id="txtEsede" class="form-control">
                                <option value="">Seleccionar sede para el curso</option>
                            </select>
                        </div>
                        <div class="input-item col-md-6">
                            <label>Docente: <span class="required">*</span></label>
                            <select style="width: 100%;" name="txtEdocente" id="txtEdocente" class="form-control ygaisifsg select2">
                                <option value="">Seleccionar docente para el curso</option>
                            </select>
                        </div>
                        <div class="input-item col-md-6">
                            <label>Modulo: <span class="required">*</span></label><!-- select2 -->
                            <select style="width: 100%;" name="txtEmodulo" id="txtEmodulo" class="form-control " onchange="addDeleteModulo(this);">
                                <option value="">Seleccionar el modulo</option>
                            </select>
                        </div>
                        <div class="col-md-12 bg-success" id="node" style="padding-top: 8px; padding-bottom: 8px; margin-top: 3px; margin-bottom: 3px;"></div>
                        <div class="input-item col-md-6">
                            <label>Programa: <span class="required">*</span></label>
                            <select style="width: 100%;" name="txtEidprograma" id="txtEidprograma" class="form-control select2">
                                <option value="">Seleccionar programa</option>
                            </select>
                        </div>
                        <div class="input-item col-md-6">
                            <label for="txtEhorario">Horario del curso: <span class="required">*</span></label>
                            <select name="txtEhorario" id="txtEhorario" style="width: 100%;" class="form-control select2">
                                <option value="">Seleccionar horario</option>
                            </select>
                        </div>
                        <div class="input-item col-md-4">
                            <label>Periodo: <span class="required">*</span></label>
                            <select name="txtEperiodo" id="txtEperiodo" class="form-control">
                                <option value="">Seleccionar periodo</option>
                            </select>
                        </div>
                        <div class="input-item col-md-8">
                            <label>Link de whatsaap:</label>
                            <input type="text" name="txtElink" id="txtElink" class="form-control">
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger pull-left" data-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" onclick="EditarCurso();">Guardar</button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="verInfoCopiarGrupos">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><B>Copiar grupos</B></h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <p class="text-justify"><b>Esta funcion esta para asignar principalmente otro periodo al grupo, tambien podras hacer una reasignación de otros parametros como docente, sede, programa, horario y modulo. Lo recomendable es que el programa no sea cambiado en la medida de lo posible para que tenga un orden lineal.</b></p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-success pull-rigth" data-dismiss="modal">OK</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="javascripts/gestionarcurso.js?hgfchg=hahds876udugdtgr38sdfsffafsyfdg6rt7gdsudhfshfksdgfsdgfsghgfsjgfjhdsgjgfswf7g7t437r2r7uyw7ytd76ydsyg73gr6"></script>