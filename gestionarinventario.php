<style>
    .garden {
        display: grid;
        grid-template-columns: 1fr 1fr;
        grid-template-rows: 1fr;
    }

    .plant {
        display: flex;
        justify-content: center;
    }

    .hola-nuevo {
        display: flex;
        justify-content: space-between;
    }

    .grilla-cuatro {
        display: grid;
        grid-template-columns: 50% 50%;
        grid-template-rows: 50% 50%;

    }

    .grilla-cuatro div {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .opaco {
        /* or whatever, position according to taste */
        opacity: 0.5;
        /* Firefox, Chrome, Safari, Opera, IE >= 9 (preview) */
        filter: alpha(opacity=50);
        /* for <= IE 8 */
    }

    .hola-nuevo label:hover {
        background-color: #f4f4f4;
        cursor: pointer;
        border-radius: 12px;
    }

    .hola-nuevo label {
        margin-left: 2px;
        margin-right: 2px;
        padding-left: 2px;
        padding-right: 2px;
    }

    textarea {
        resize: none;
    }

    .input-text-customizado-tabla {
        width: 100%;
        height: 100%;
        border: transparent;
    }

    .input-text-customizado-tabla :active,
    .input-text-customizado-tabla :hover {
        border: solid transparent 0px;
    }
</style>

<div class="content-wrapper">
    <div class="content">

        <ul class="nav nav-tabs hidden-print" id="navegadores">
            <li class="active"><a data-toggle="tab" href="#op1">Gestionar Inventario</a></li>
            <li><a data-toggle="tab" href="#op2">Consulta por Ambientes</a></li>
            <li><a data-toggle="tab" href="#op4">Consulta Agrupada por sede</a></li>
        </ul>
        <div class="tab-content">
            <div id="op1" class="tab-pane fade in active">
                <div class="well well-sm hidden-print" id="encabezado_buscador">
                    <div class="row">

                        <div class="col-md-10 col-sm-8">
                            <label>Gestionar Inventario de elementos de la infraestructura</label>
                            <p class="help-block">Digite cualquiera de la siguiente información de búsqueda, código, marca, elemento, serial, caracteristicas operacionales, alguna observación</p>
                            <div class="input-group">
                                <input type="text" id="buscarelemento" name="buscarelemento" class="form-control" placeholder="Buscar Elementos...." autocomplete="off" autofocus="" onkeyup="BuscarElementos()" ;>
                                <div class="input-group-btn">
                                    <button type="button" class="btn btn-primary" onclick="ModalRegistrarInventario();"><i class="fa fa-plus aria-hidden=true"></i>Nuevo Registro</button>
                                </div>
                            </div>

                        </div>
                        <div class="col-md-2">
                            <button type="button" class="btn btn-primary" onclick="ModalRegistrarElemento();"><i class="fa fa-plus aria-hidden=true"></i> Nuevo Elemento/Marca</button>
                        </div>
                    </div>
                </div>
                <div class="row" id="resultado"></div>
                <div class="row" id="modal_translado" style="display:none"></div>
                <div class="row" id="mi_historial_translados" style="display:none"></div>
                <div class="row" id="mis_reparaciones" style="display:none"></div>
                <div class="row" id="mis_reparaciones_historial" style="display:none"></div>
            </div>
            <div id="op2" class="tab-pane fade">
                <form method="POST">
                    <div class="well">
                        <div class="row">
                            <div class="col-md-12"><label>Busqueda de elementos por sede</label></div>

                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <label for="busqueda_sede">Sede</label>
                                <select name="busqueda_sede" id="busqueda_sede" class="form-control">
                                    <option value="">Seleccione Sede...</option>
                                </Select>
                            </div>
                            <div class="col-md-4">
                                <label>Ambiente</label>
                                <select name="busqueda_area" id="busqueda_area" class="form-control">
                                    <option value="">Seleccione un Area...</option>
                                </Select>
                            </div>
                            <div class="col-md-4"><br>
                                <button type="button" class="btn btn-primary" onclick="BusquedaAmbiente();">Buscar</button>
                            </div>
                        </div>
                </form>
                <div class="row" style="margin-top: 2cm;">
                    <div class="col-md-12">
                        <table id="tbl_modulo" class="table table-hover table-striped table-condesed" width="100%">
                            <thead class="titulo">
                                <th>N°</th>
                                <th>Nombre Elemento</th>
                                <th>Cantidad</th>
                                <th>Codigo</th>
                                <th>Serial</th>
                                <th>Observaciones</th>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>

        </div>
     
        <div id="op4" class="tab-pane fade">
            <div class="well well-sm">
                <div class="row">
                    <div class="col-md-12">
                        <label>Busqueda de elementos por sede</label>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="input-group">
                            <select name="busqueda_sede_agrupado" id="busqueda_sede_agrupado" class="form-control">
                                <option value="">Seleccione Sede...</option>
                            </Select>
                            <div class="input-group-btn">
                                <button type="button" class="btn btn-primary" onclick="BusquedaAgrupadaPorSede();">Consultar</button>
                            </div>
                        </div>
                    </div>
                </div><br>
                <div class="row">
                    <div class="col-md-12">
                        <table id="tbl_sede" class="table table-hover table-striped table-condesed" width="100%">
                            <thead class="titulo">
                                <th>N°</th>
                                <th>Nombre Elemento</th>
                                <th>Ambiente</th>
                                <th>Sede</th>
                                <th>Cantidad</th>
                            </thead>
                            <tbody>
                            </tbody>
                            <tfoot>
                                <td >Total</td>
                                <td colspan="3" ></td>
                                <td id="TotalElemento"></td>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>


    </div>
</div>
<!---->
</div>


<div class="modal fade" id="editar_elemento" data-keyboard="false">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><B>Actualizacion de inventario</B></h4>
            </div>
            <div class="modal-body">

                <ul class="nav nav-tabs hidden-print" id="navegadores">
                    <li class="active"><a data-toggle="tab" href="#campos1">Página 1</a></li>
                    <li><a data-toggle="tab" href="#campos2">Página 2</a></li>
                </ul>
                <div class="tab-content">
                    <!-- <form id="Editar-Inventario" method="POST"></form> -->
                    <div id="campos1" class="tab-pane fade in active">
                        <div class="row">
                            <input type="hidden" name="Rid_inventario" id="Rid_inventario">
                            <div class="col-md-6">
                                <div class="input-item col-xs-12">
                                    <label for="cod_inventario2">Codigo:<span class="required">*</span></label>
                                    <input type="text" name="cod_inventario2" id="cod_inventario2" class="form-control" value="">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="input-item col-xs-12">
                                    <label>Cantidad:<span class="required">*</span></label>
                                    <input type="number" name="cant_inventario2" id="cant_inventario2" class="form-control" value="">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="input-item col-xs-12">
                                    <label>Sede:<span class="required">*</span></label>
                                    <select name="sede_ambiente2" id="sede_ambiente2" class="form-control"></select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="input-item col-xs-12">
                                    <label>Tipo ambiente:<span class="required">*</span></label>
                                    <select name="tipo_ambiente2" id="tipo_ambiente2" class="form-control"></select>
                                </div>
                            </div>


                            <div class="col-md-6">
                                <div class="input-item col-xs-12">
                                    <label>Ambiente:<span class="required">*</span></label>
                                    <select name="ambiente_inventario2" id="ambiente_inventario2" class="form-control"></select>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="input-item col-xs-12">
                                    <label>Tipo de recurso:<span class="required">*</span></label>
                                    <select name="tipo_recurso2" id="tipo_recurso2" class="form-control">
                                        <option value="">Seleccione el tipo de recurso...</option>
                                        <option value="Didáctico">Didáctico</option>
                                        <option value="Físico">Físico</option>
                                        <option value="Tecnológico">Tecnológico</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="input-item col-xs-12">
                                    <label>Elemento:<span class="required">*</span></label>
                                    <select name="elemento_inventario2" id="elemento_inventario2" class="form-control"></select>
                                </div>
                            </div>


                            <div class="col-md-6">
                                <div class="input-item col-xs-12">
                                    <label>Marca:<span class="required">*</span></label>
                                    <select name="marca_inventario2" id="marca_inventario2" class="form-control"></select>

                                </div>
                            </div>


                            <div class="col-md-6">
                                <div class="input-item col-xs-12">
                                    <label>Serial:<span class="required">*</span></label>
                                    <input type="text" name="serie_inventario2" id="serie_inventario2" class="form-control" value="">
                                    </select>

                                </div>
                            </div>


                            <div class="col-md-6">
                                <div class="input-item col-xs-12">
                                    <label>Fecha de compra:<span class="required">*</span></label>
                                    <input type="date" name="fecha_entrada2" id="fecha_entrada2" class="form-control">

                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="input-item col-xs-12">
                                    <label>Caracteristicas operacionales:<span class="required">*</span></label><br>
                                    <label>Funcionales</label><br>
                                    <input type="radio" id="bueno2" name="funcionales2" value="Bueno">
                                    <label for="male">Bueno</label><br>
                                    <input type="radio" id="deficiente2" name="funcionales2" value="Deficiente">
                                    <label for="male">Deficiente</label>

                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="input-item col-xs-12"><br>
                                    <label>Fisicas</label><br>
                                    <input type="radio" id="optimo2" name="fisicas2" value="Optimo">
                                    <label for="male">Optimo</label><br>
                                    <input type="radio" id="regular2" name="fisicas2" value="Regular">
                                    <label for="male">Regular</label>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="input-item col-xs-12">
                                    <label>Observaciones</label>
                                    <textarea name="observaciones2" id="observaciones2" class="form-control" placeholder="Ingrese observaciones..." style="height: 100px; resize:none"></textarea>
                                </div>
                            </div>
                            <!---->
                            <div class="col-md-6">
                                <div class="input-item col-xs-12">
                                    <label class="garden">
                                        <span>Garantía</span>
                                        <span>no aplica
                                            <input style="cursor: pointer;" type="checkbox" id="check_garantia_edit" name="check_garantia_edit">
                                        </span>
                                    </label>
                                    <input type="text" class="form-control" id="garantia_edit">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="input-item col-xs-12">
                                    <label class="garden">
                                        <span>Modelo</span>
                                        <span>no aplica
                                            <input style="cursor: pointer;" type="checkbox" id="check_modelo_edit" name="check_modelo_edit">
                                        </span>
                                    </label>
                                    <input type="text" class="form-control" id="modelo_edit">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id="campos2" class="tab-pane fade">
                        <div class="row">

                            <div class="col-md-6">
                                <div class="input-item col-xs-12">
                                    <label class="garden">
                                        <span>Capacidad (Solo aires)</span>
                                        <span>no aplica
                                            <input style="cursor: pointer;" type="checkbox" id="check_capacidad_edit" name="check_capacidad_edit">
                                        </span>
                                    </label>
                                    <input type="text" class="form-control" id="capacidad_edit">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="input-item col-xs-12">
                                    <label>Frecuencia mantenimiento</label>
                                    <input type="text" class="form-control" id="frecuencia_mantenimiento_edit">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="input-item col-xs-12">
                                    <label>Fecha de instalación</label>
                                    <input type="date" class="form-control" id="fecha_instalacion_edit">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="input-item col-xs-12">
                                    <label>Responsable del area</label>
                                    <input type="text" class="form-control" id="responsable_area_edit">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="input-item col-xs-12">
                                    <label>Cargo del responsable</label>
                                    <input type="text" class="form-control" id="cargo_responsable_area_edit">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="input-item col-xs-12">
                                    <label>Especificaciones tecnicas del activo</label>
                                    <textarea class="form-control" name="especificaciones_activo" id="especificaciones_activo" cols="30" rows="10" style="resize: none;"></textarea>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-danger pull-left" data-dismiss="modal">Cancelar</button>
                                    <button type="button" class="btn btn-primary" onclick="EditarInventario();">Actualizar</button>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="registro-elemento" data-keyboard="false">
    <div class="modal-dialog modal-dialog-centered md" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><B>Crear Item Elemento/Marca</B></h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-8">
                        <form id="Registrar-elemento" method="POST">
                            <div class="col-md-12">
                                <div class="row">
                                    <label>¿Que desea registrar?<span class="required">*</span></label><br>
                                    <input type="radio" id="marcanew" name="marcaelem" value="marca">
                                    <label for="male">Marca</label><br>
                                    <input type="radio" id="elementonew" name="marcaelem" value="elemento">
                                    <label for="male">Elemento</label>
                                </div>
                            </div>
                            <label>Nombre del item:<span class="required">*</span></label>
                            <input type="text" name="Relemento" id="Relemento" class="form-control " value="">
                        </form>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger pull-left" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="RegistrarElemento();">Guardar</button>
            </div>
        </div>
    </div>
</div>
<!-- fin modal ver estudiante inscrito en programa academico -->

<div class="modal fade" id="registro-inventario" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><B>Ingresando elemento al inventario</B></h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <form id="Registrar-Inventario" method="POST">
                        <div class="col-md-6">
                            <div class="input-item col-xs-8">
                                <label for="cod_inventario">Codigo:<span class="required">*</span></label><br>
                                <input type="text" name="cod_inventario" id="cod_inventario" class="form-control" value="">
                            </div>
                            <div class="input-item col-xs-4">
                                <input type="radio" id="na" name="noaplica" value="NO APLICA"> Sin Codigo
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="input-item col-xs-12">
                                <label>Cantidad:<span class="required">*</span></label>
                                <input type="number" name="cant_inventario" id="cant_inventario" class="form-control" value="">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="input-item col-xs-12">
                                <label>Sede:<span class="required">*</span></label>
                                <select name="sede_ambiente" id="sede_ambiente" class="form-control">
                                    <option value="">Seleccione Sede...</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="input-item col-xs-12">
                                <label>Tipo ambiente:<span class="required">*</span></label>
                                <select name="tipo_ambiente" id="tipo_ambiente" class="form-control">
                                    <option value="">Seleccione un tipo de ambientes...</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="input-item col-xs-12">
                                <label>Ambiente:<span class="required">*</span></label>
                                <select name="ambiente_inventario" id="ambiente_inventario" class="form-control">
                                    <option value="">Seleccione un ambiente...</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="input-item col-xs-12">
                                <label>Tipo de recurso:<span class="required">*</span></label>
                                <select name="tipo_recurso" id="tipo_recurso" class="form-control">
                                    <option value="">Seleccione el tipo de recurso...</option>
                                    <option value="Didáctico">Didáctico</option>
                                    <option value="Físico">Físico</option>
                                    <option value="Tecnológico">Tecnológico</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="input-item col-xs-12">
                                <label>Elemento:<span class="required">*</span></label>
                                <select name="elemento_inventario" id="elemento_inventario" class="form-control"></select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="input-item col-xs-12">
                                <label>Marca:<span class="required">*</span></label>
                                <select name="marca_inventario" id="marca_inventario" class="form-control"></select>

                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="input-item col-xs-8">
                                <label>Serial:<span class="required">*</span></label>
                                <input type="text" name="serie_inventario" id="serie_inventario" class="form-control" value="">
                                </select>
                            </div>
                            <div class="input-item col-xs-4">
                                <input type="radio" id="naserie" name="noaplicaserie" value="NO APLICA"> Sin Serial
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="input-item col-xs-12">
                                <label>Fecha de compra:<span class="required">*</span></label>
                                <input type="date" name="fecha_entrada" id="fecha_entrada" class="form-control">

                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="input-item col-xs-12">
                                <label>Caracteristicas operacionales:<span class="required">*</span></label><br>
                                <label>Funcionales</label><br>
                                <input type="radio" id="bueno" name="funcionales" value="Bueno">
                                <label for="male">Bueno</label><br>
                                <input type="radio" id="deficiente" name="funcionales" value="Deficiente">
                                <label for="male">Deficiente</label>

                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="input-item col-xs-12"><br>
                                <label>Fisicas</label><br>
                                <input type="radio" id="optimo" name="fisicas" value="Optimo">
                                <label for="male">Optimo</label><br>
                                <input type="radio" id="regular" name="fisicas" value="Regular">
                                <label for="male">Regular</label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="input-item col-xs-12">
                                <label>Observaciones</label>
                                <textarea name="observaciones" id="observaciones" class="form-control" placeholder="Ingrese observaciones..." style="resize:none;height: 100px;"></textarea>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger pull-left" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="RegistrarInventario();">Guardar</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="ModalEliminar">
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
                        <input type="hidden" id="IdInventario">
                        <p class="mensaje2" style="text-align:left"></p>
                        <p class="mensajeconfirmeliminar" style="text-align:center"></p>
                    </section>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="confirmar-ok" onclick="EliminarConfirmado()">OK</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="Informacion_modal_translado">
    <div class="modal-dialog" style="width:38vw">
        <div class="modal-content">
            <div class="modal-header bg-info">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><B>Información</B></h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12 text-center">
                        <p>Llene todos los datos requiridos e imprima antes de guardar el translado</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-info" data-dismiss="modal">OK</button>
            </div>
        </div>
    </div>
</div>


<script src="javascripts/gestionarinventario.js"></script>