<div id="Hoja" style="display: none;">
    <link rel="stylesheet" href="externo/estilos/impresion.css">
    <div class="content-wrapper">
        <div class="box">
            <table class="table hello">
                <thead></thead>
                <tbody>
                    <tr>
                        <td colspan="2">
                            <center>
                                <h3><strong>DATOS BÁSICOS</strong></h3>
                            </center>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <center>
                                <img id="printimagen" src="" alt="" class="thumbnail" style="width:3cm;height:4cm;cursor:pointer">
                            </center>
                            <br><br><br><br>
                        </td>
                    </tr>
                    <tr>
                        <td style="vertical-align: middle !important;" class="col-md-6">
                            <span>Nombres:</span>
                        </td>
                        <td class="col-md-6">
                            <span id="printNombres">Hola</span>
                        </td>
                    </tr>
                    <tr>
                        <td style="vertical-align: middle !important;" class="col-md-6">
                            <span>Apellidos:</span>
                        </td>
                        <td class="col-md-6">
                            <span id="printApellidos">Hola</span>
                        </td>
                    </tr>
                    <tr>
                        <td style="vertical-align: middle !important;" class="col-md-6">
                            <span>Documento:</span>
                            <!-- <div class="col-md-2">
                                <select name="editTipoDocumento" id="editTipoDocumento" class="form-control">
                                    <option value="" disabled selected>Seleccionar</option>
                                    <option value="CC">Cedula</option>
                                    <option value="CE">Cedula de extrajería</option>
                                    <option value="V">Visa</option>
                                    <option value="P">Pasaporte</option>
                                </select>
                            </div> -->
                        </td>
                        <td class="col-md-6">
                            <span id="printDocumento"></span>
                        </td>
                    </tr>
                    <tr>
                        <td class="col-md-6" style="vertical-align: middle !important;">
                            <span>Género:</span>
                        </td>
                        <td class="col-md-6">
                            <span id="printGenero"></span>
                        </td>
                    </tr>
                    <tr>
                        <td class="col-md-6" style="vertical-align: middle !important;">
                            <span>Fecha de nacimiento:</span>
                        </td>
                        <td class="col-md-6">
                            <span id="printFechaNacimiento"></span>
                        </td>
                    </tr>
                    <tr>
                        <td class="col-md-6" style="vertical-align: middle !important;">
                            <span>Teléfono principal:</span>
                        </td>
                        <td class="col-md-6">
                            <span id="printTelefono1"></span>
                        </td>
                    </tr>
                    <tr>
                        <td class="col-md-6" style="vertical-align: middle !important;">
                            <span>Teléfono secundario:</span>
                        </td>
                        <td class="col-md-6">
                            <span id="printTelefono2"></span>
                        </td>
                    </tr>
                    <tr>
                        <td class="col-md-6" style="vertical-align: middle !important;">
                            <span>Correo personal:</span>
                        </td>
                        <td class="col-md-6">
                            <span id="printCorreoPersonal"></span>
                        </td>
                    </tr>
                    <tr>
                        <td class="col-md-6" style="vertical-align: middle !important;">
                            <span>Correo institucional:</span>
                        </td>
                        <td class="col-md-6">
                            <span id="printCorreoInstitucional"></span>
                        </td>
                    </tr>
                    <tr>
                        <td class="col-md-6" style="vertical-align: middle !important;">
                            <span>Tipo de contrato:</span>
                        </td>
                        <td class="col-md-6">
                            <span id="printTipoContrato"></span>
                        </td>
                    </tr>
                </tbody>
            </table>

            <hr style="color:transparent;border:0px">




            <table class="table hello">
                <thead></thead>
                <tbody>
                    <tr>
                        <td colspan="2">
                            <center>
                                <h3><strong>PERFIL DOCENTE</strong></h3>
                            </center>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <h4><strong>Formación académica</strong></h4>
                        </td>
                    </tr>
                </tbody>
            </table>
            <table class="table hello">
                <thead></thead>
                <tbody id="printformacion_academica_del_docente"></tbody>
            </table>





            <table class="table hello">
                <tbody>
                    <tr>
                        <td colspan="2">
                            <h4><strong>Formación pedagógica</strong></h4>
                        </td>
                    </tr>
                </tbody>
            </table>
            <table class="table hello">
                <tbody id="printformacion_pedagogica_del_docente"></tbody>
            </table>




            <table class="table hello">
                <tbody>
                    <tr>
                        <td colspan="2">
                            <h4><strong>Actualizaciones</strong></h4>
                        </td>
                    </tr>
                </tbody>
            </table>
            <table class="table hello">
                <tbody id="printactualizaciones_del_docente"></tbody>
            </table>




            <table class="table hello">
                <tbody>
                    <tr>
                        <td colspan="2">
                            <h4><strong>Experiencia docente</strong></h4>
                        </td>
                    </tr>
                </tbody>
            </table>
            <table class="table hello">
                <tbody id="printexperiencia_laboral_como_docente"></tbody>
            </table>




            <table class="table hello">
                <tbody>
                    <tr>
                        <td colspan="2">
                            <h4><strong>Experiencia laboral en el area</strong></h4>
                        </td>
                    </tr>
                </tbody>
            </table>
            <table class="table hello">
                <tbody id="printexperiencia_laboral_area"></tbody>
            </table>





        </div>
    </div>
</div>
<div id="nav_vis_secun" style="padding: 10px;padding-left:90%">
    <a title="Volver" class="btn btn-primary fa fa-reply" onclick="btn_cerrar_vista_secundaria()"></a>
    <!--  -->
    <a title="Imprimir" class="btn btn-success fa fa-print" onclick="imprSelec('Hoja');"></a>
</div>
<!--  -->
<script>
    function imprSelec(nombre) {
        var ficha = document.getElementById(nombre);
        var ventimp = window.open(' ', 'popimpr');
        ventimp.document.write(ficha.innerHTML);
        setTimeout(() => {
            ventimp.document.close();
            ventimp.print();
            ventimp.close();
        }, 300);

    }
</script>
<style>
    .hello thead>tr>th,
    .hello tbody>tr>td {
        border: 0px !important;
    }

    .espacio {
        white-space: normal;
    }

    .let {
        text-transform: capitalize !important;
    }
</style>
<div id="contenido_vista_secundaria">
    <!--  -->

    <div class="content-wrapper">
        <div class="box">
            <table class="table hello">
                <thead></thead>
                <tbody>
                    <tr>
                        <td colspan="2">
                            <center>
                                <h3><strong>DATOS BÁSICOS</strong></h3>
                            </center>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <center>
                                <img title="Editar imagen" id="editimagen" src="" alt="" class="thumbnail" style="width:3cm;height:4cm;cursor:pointer">
                            </center>
                            <br><br><br><br>
                        </td>
                    </tr>
                    <tr>
                        <td style="vertical-align: middle !important;" class="col-md-6">
                            <span>Nombres:</span>
                        </td>
                        <td class="col-md-6">
                            <input type="text" name="editNombres" id="editNombres" class="form-control" placeholder="Nombres">
                        </td>
                    </tr>
                    <tr>
                        <td style="vertical-align: middle !important;">
                            <span>Apellidos:</span>
                        </td>
                        <td>
                            <input type="text" name="editApellidos" id="editApellidos" class="form-control" placeholder="Apellidos">
                        </td>
                    </tr>
                    <tr>
                        <td style="vertical-align: middle !important;">
                            <span>Documento:</span>
                            <!-- <div class="col-md-2">
                                    <select name="editTipoDocumento" id="editTipoDocumento" class="form-control">
                                        <option value="" disabled selected>Seleccionar</option>
                                        <option value="CC">Cedula</option>
                                        <option value="CE">Cedula de extrajería</option>
                                        <option value="V">Visa</option>
                                        <option value="P">Pasaporte</option>
                                    </select>
                                </div> -->
                        </td>
                        <td>
                            <input type="number" name="editDocumento" id="editDocumento" class="form-control" placeholder="Documento">
                        </td>
                    </tr>
                    <tr>
                        <td style="vertical-align: middle !important;">
                            <span>Género:</span>
                        </td>
                        <td>
                            <select name="editGenero" id="editGenero" class="form-control">
                                <option value="" disabled selected>Seleccionar</option>
                                <option value="Masculino">Masculino</option>
                                <option value="Femenino">Femenino</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td style="vertical-align: middle !important;">
                            <span>Fecha de nacimiento:</span>
                        </td>
                        <td>
                            <input type="date" name="editFechaNacimiento" id="editFechaNacimiento" class="form-control">
                        </td>
                    </tr>
                    <tr>
                        <td style="vertical-align: middle !important;">
                            <span>Teléfono principal:</span>
                        </td>
                        <td>
                            <input placeholder="Teléfono principal" type="number" name="editTelefono1" id="editTelefono1" class="form-control" maxlength="10" oninput="if(this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);">
                        </td>
                    </tr>
                    <tr>
                        <td style="vertical-align: middle !important;">
                            <span>Teléfono secundario:</span>
                        </td>
                        <td>
                            <input placeholder="Teléfono secundario" type="number" name="editTelefono2" id="editTelefono2" class="form-control" maxlength="10" oninput="if(this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);">
                        </td>
                    </tr>
                    <tr>
                        <td style="vertical-align: middle !important;">
                            <span>Correo personal:</span>
                        </td>
                        <td>
                            <input type="text" name="editCorreoPersonal" id="editCorreoPersonal" class="form-control" placeholder="Correo personal">
                        </td>
                    </tr>
                    <tr>
                        <td style="vertical-align: middle !important;">
                            <span>Correo institucional:</span>
                        </td>
                        <td>
                            <input type="text" name="editCorreoInstitucional" id="editCorreoInstitucional" class="form-control" placeholder="Correo institucional">
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <span>Tipo de contrato:</span>
                        </td>
                        <td>
                            <select name="editTipoContrato" id="editTipoContrato" class="form-control">
                                <option value="" disabled selected>Seleccionar</option>
                                <option value="Contrato a termino fijo">Contrato a termino fijo</option>
                                <option value="Contrato por prestación de servicios">Contrato por prestación de servicios</option>
                                <option value="Contrato indefinido">Contrato indefinido</option>
                            </select>
                        </td>
                    </tr>
                </tbody>
            </table>

            <hr style="color:transparent;border:0px">




            <table class="table hello">
                <thead></thead>
                <tbody>
                    <tr>
                        <td colspan="2">
                            <center>
                                <h3><strong>PERFIL DOCENTE</strong></h3>
                            </center>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <h4><strong>Formación académica</strong></h4>
                        </td>
                    </tr>
                </tbody>
            </table>
            <table class="table hello">
                <thead></thead>
                <tbody id="formacion_academica_del_docente"></tbody>
            </table>
            <table class="table hello">
                <thead></thead>
                <tbody>
                    <tr>
                        <td colspan="2">
                            <div title="Añadir formación académica" class="btn btn-info fa fa-plus" id="btn-formacion_academica" data-toggle="modal" data-target="#FAcademica" onclick="aniadir_editar_formacion_academica('a');"></div><!-- accion, id, nivel, titulo, entidad, termino, inicio, fin -->
                        </td>
                    </tr>
                </tbody>
            </table>





            <hr>
            <table class="table hello">
                <tbody>
                    <tr>
                        <td colspan="2">
                            <h4><strong>Formación pedagógica</strong></h4>
                        </td>
                    </tr>
                </tbody>
            </table>
            <table class="table hello">
                <tbody id="formacion_pedagogica_del_docente"></tbody>
            </table>
            <table class="table hello">
                <tbody>
                    <tr>
                        <td colspan="2">
                            <div title="Añadir formación pedagógica" class="btn btn-info fa fa-plus" data-toggle="modal" data-target="#FPedagogica" onclick="aniadir_editar_formacion_pedagogica('a');"></div>
                        </td>
                    </tr>
                </tbody>
            </table>




            <hr>
            <table class="table hello">
                <tbody>
                    <tr>
                        <td colspan="2">
                            <h4><strong>Actualizaciones</strong></h4>
                        </td>
                    </tr>
                </tbody>
            </table>
            <table class="table hello">
                <tbody id="actualizaciones_del_docente"></tbody>
            </table>
            <table class="table hello">
                <tbody>
                    <tr>
                        <td colspan="2">
                            <div title="Añadir actualización" class="btn btn-info fa fa-plus" data-toggle="modal" data-target="#Modal_actualizacion" onclick="aniadir_editar_actualizaciones('a')"></div>
                        </td>
                    </tr>
                </tbody>
            </table>




            <hr>
            <table class="table hello">
                <tbody>
                    <tr>
                        <td colspan="2">
                            <h4><strong>Experiencia docente</strong></h4>
                        </td>
                    </tr>
                </tbody>
            </table>
            <table class="table hello">
                <tbody id="experiencia_laboral_como_docente"></tbody>
            </table>
            <table class="table hello">
                <tbody>
                    <tr>
                        <td colspan="2">
                            <div class="btn btn-info fa fa-plus" title="Agregar experiencia" data-toggle="modal" data-target="#Experiencia_docente" onclick="aniadir_editar_experiencia_docente('aCd');"></div>
                        </td>
                    </tr>
                </tbody>
            </table>




            <hr>
            <table class="table hello">
                <tbody>
                    <tr>
                        <td colspan="2">
                            <h4><strong>Experiencia laboral en el area</strong></h4>
                        </td>
                    </tr>
                </tbody>
            </table>
            <table class="table hello">
                <tbody id="experiencia_laboral_area"></tbody>
            </table>
            <table class="table hello">
                <tbody>
                    <tr>
                        <td colspan="2">
                            <div class="btn btn-info fa fa-plus" title="Agregar experiencia" data-toggle="modal" data-target="#Experiencia_docente" onclick="aniadir_editar_experiencia_docente('aCa')"></div>
                        </td>
                    </tr>
                </tbody>
            </table>





        </div>
    </div>










































    <input type="hidden" id="accion_global">
    <!-- Los modales hacen al hombre -->
    <div class="modal fade" id="FAcademica">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary">

                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span>&times;</span>
                    </button>
                    <h4 class="modal-title" id="FAcademicaTITULO"></h4>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="txtid_facademica">
                    <span><strong>Nivel de formación</strong></span>
                    <select name="txtnivel_facademica" id="txtnivel_facademica" class="form-control">
                        <option value="" disabled selected>Seleccionar</option>
                        <option value="Primaria">Primaria</option>
                        <option value="Bachiller">Bachiller</option>
                        <option value="Técnico">Técnico</option>
                        <option value="Tecnólogo">Tecnólogo</option>
                        <option value="Profesional">Profesional</option>
                    </select>
                    <span><strong>Título adquirido</strong></span>
                    <input id="txttitulo_facademica" type="text" class="form-control" placeholder="Título adquirido">
                    <span><strong>Entidad certificadora</strong></span>
                    <input id="txtentidad_facademica" type="text" id="" class="form-control" placeholder="Entidad certificadora">
                    <span><strong>Departamento</strong></span>
                    <select name="txtdepartamento_facademica" id="txtdepartamento_facademica" class="form-control"></select>
                    <span><strong>Ciudad</strong></span>
                    <select name="txtciudad_facademica" id="txtciudad_facademica" class="form-control">
                        <option value="">Seleccione ciudad...</option>
                    </select>
                    <span><strong>Dirección</strong></span>
                    <input type="text" name="txtdireccion_facademica" id="txtdireccion_facademica" class="form-control" placeholder="Dirección">
                    <span><strong>¿Terminó estudios?</strong></span>
                    <select name="terminoSIoNO" id="terminoSIoNO" class="form-control">
                        <option value="">Seleccionar</option>
                        <option value="SI">Si</option>
                        <option value="NO">No</option>
                    </select>
                    <div style="display: none;" id="solo_div">
                        <span><strong>Inició</strong></span>
                        <input type="date" name="txtinicio_facamedica" id="txtinicio_facamedica" class="form-control">
                        <span id="txtfinalizo_facademicaSPAN"><strong>Finalizó</strong></span>
                        <input type="date" name="txtfinalizo_facademica" id="txtfinalizo_facademica" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" onclick="confirmar_aniadir_editar_formacion_academica();">Guardar</button>
                </div>
            </div>
        </div>
    </div>
    <!---->
    <div class="modal fade" id="FPedagogica">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span>&times;</span>
                    </button>
                    <h4 class="modal-title" id="FPedagogica_TITULO"></h4>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="id_fpedagogica">
                    <span><strong>Título adquirido</strong></span>
                    <input type="text" name="txttitulo_fpedagogica" id="txttitulo_fpedagogica" class="form-control" placeholder="Título adquirido">
                    <span><strong>Entidad certificadora</strong></span>
                    <input type="text" name="txtentidad_fpedagogica" id="txtentidad_fpedagogica" class="form-control" placeholder="Entidad certificadora">
                    <span><strong>Departamento</strong></span>
                    <select name="txtdepartamento_fpedagogica" id="txtdepartamento_fpedagogica" class="form-control">
                        <option value="">Seleccione departamento...</option>
                    </select>
                    <span><strong>Ciudad</strong></span>
                    <select name="txtciudad_fpedagogica" id="txtciudad_fpedagogica" class="form-control">
                        <option value="">Seleccione ciudad...</option>
                    </select>
                    <span><strong>Dirección</strong></span>
                    <input type="text" name="txtdireccion_fpedagogica" id="txtdireccion_fpedagogica" class="form-control" placeholder="Dirección">
                    <span><strong>Fecha</strong></span>
                    <input type="date" name="txtfecha_fpedagogica" id="txtfecha_fpedagogica" class="form-control">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" onclick="confirmar_aniadir_editar_formacion_pedagogica();">Guardar</button>
                </div>
            </div>
        </div>
    </div>
    <!---->
    <div class="modal fade" id="Modal_actualizacion">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary">

                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span>&times;</span>
                    </button>
                    <h4 class="modal-title" id="Modal_actualizacionTITULO"></h4>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="id_actualizacion">
                    <span><strong>Nombre del curso</strong></span>
                    <input type="text" class="form-control" placeholder="Nombre del curso" id="txtnombre_curso_actualizacion">
                    <span><strong>Intensidad horaria</strong></span>
                    <input type="number" id="txtintencidad_horaria_actualizacion" class="form-control" placeholder="Intensidad horaria" maxlength="3" max="120" min="1" oninput="if(this.value.length > this.maxLength) {this.value = this.value.slice(0, this.maxLength);}">
                    <span><strong>Entidad certificadora</strong></span>
                    <input type="text" id="txtentidad_actualizacion" class="form-control" placeholder="Entidad certificadora">
                    <span><strong>Fecha</strong></span>
                    <input type="date" id="txtfecha_actualizacion" class="form-control">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" onclick="confirmar_aniadir_editar_actualizaciones();">Guardar</button>
                </div>
            </div>
        </div>
    </div>
    <!---->
    <div class="modal fade" id="Experiencia_docente">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary">

                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span>&times;</span>
                    </button>
                    <h4 class="modal-title" id="Experiencia_docenteTITULO">Añadir experiencia docente</h4>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="id_experiencia">
                    <span><strong>Nombre del puesto</strong></span>
                    <input type="text" class="form-control" placeholder="Nombre del puesto" id="txtNombre_puesto">
                    <span><strong>Nombre de la empresa o entidad</strong></span>
                    <input type="text" id="txtnombre_empresa" class="form-control" placeholder="Nombre de la empresa o entidad">
                    <span><strong>Periodo laborado</strong></span><br>
                    <span>Inició</span>
                    <input type="date" id="txtinicio_labor" class="form-control">
                    <span>Finalizó</span>
                    <input type="date" id="txtfin_labor" class="form-control">
                    <span><strong>Breve descripción de funciones</strong></span>
                    <textarea id="txtdescripcion_funciones" class="form-control" placeholder="Breve descripción de funciones" style="resize: none;"></textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" onclick="confirmar_aniadir_editar_experiencia_docente();">Guardar</button>
                </div>
            </div>
        </div>
    </div>
    <!---->
    <div class="modal fade" id="modal_eliminar">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary">

                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span>&times;</span>
                    </button>
                    <h4 class="modal-title" id="modal_eliminarTITULO"></h4>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="tipo_elemento_modal_eliminar">
                    <input type="hidden" id="id_modal_eliminar">
                    <span id="modal_eliminarMENSAJE"><strong></strong></span>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-danger" onclick="confirmar_eliminar_elemento();">Eliminar</button>
                </div>
            </div>
        </div>
    </div>
    <!---->
    <div class="modal fade" id="modal_editar_imagen">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary">

                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span>&times;</span>
                    </button>
                    <h4 class="modal-title" id="modal_editar_imagenTITULO">Editar imagen</h4>
                </div>
                <div class="modal-body">
                    <input type="file" name="foto_perfil_docente" id="foto_perfil_docente" class="form-control-file" accept="image/png, image/jpeg">

                    <center>
                        <div class="row">
                            <div class="col-md-12">
                                <img src="" alt="" id="visualizacion_perfil" class="thumbnail">
                            </div>
                        </div>
                    </center>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-warning" onclick="guardar_foto_perfil();">Editar</button>
                </div>
            </div>
        </div>
    </div>
    <!---->
    <script>
        toastr.options = {
            "closeButton": true,
            "debug": false,
            "newestOnTop": false,
            "progressBar": true,
            "rtl": false,
            "positionClass": "toast-top-center",
            "preventDuplicates": false,
            "onclick": null,
            "showDuration": 300,
            "hideDuration": 1000,
            "timeOut": 5000,
            "extendedTimeOut": 1000,
            "showEasing": "swing",
            "hideEasing": "linear",
            "showMethod": "fadeIn",
            "hideMethod": "fadeOut"
        }
    </script>
    <script src="externo/javascripts/bloque.js"></script>
</div>