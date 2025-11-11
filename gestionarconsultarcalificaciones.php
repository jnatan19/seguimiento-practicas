<?php session_start() ?>

<div class="content-wrapper">
    <section class="content">
        <div class="row">
            <div class="col-xs-12">
                <div class="box">
                    <div class="box-body">
                        <div class="row">
                            <input type="hidden" name="SesionEstudiante" id="SesionEstudiante" value='<?php echo $_SESSION['IN_codigo_usuCA'] ?>'>
                            <input type="hidden" name="SesionIdentidad" id="SesionIdentidad" value='<?php echo $_SESSION['IN_identidad'] ?>'>


                            <input type="hidden" name="SNotaMaxima" id="SNotaMaxima">
                            <input type="hidden" name="SNotaMinima" id="SNotaMinima">

                            <div class="col-md-2" style="padding-right: 5px;">
                                <img id="Efoto" class="img img-thumbnail img-responsive" width="120" height="120" src="">
                            </div>
                            <div class="col-md-10">
                                <table class="table table-responsive">
                                    <thead>
                                        <th>Identidad</th>
                                        <th>Apellido</th>
                                        <th>Nombre</th>
                                        <th>Email</th>
                                        <th>Programa Académico</th>
                                    </thead>

                                    <tbody>
                                        <tr>
                                            <td><span id="Eidentidad"></span></td>
                                            <td><span id="Eapellido"></span></td>
                                            <td><span id="Enombre"></span></td>
                                            <td><span id="Eemail"></span></td>
                                            <td>
                                                <select id="Eprograma" name="Eprograma" class="form-control input-sm">
                                                    <option>Seleccione programa..</option>
                                                </select>
                                            </td>
                                    </tbody>
                                </table>
                                <input type="hidden" name="Sidsede" id="Sidsede">
                                <input type="hidden" name="Sidinscripcion" id="Sidinscripcion">
                                <input type="hidden" name="Harea" id="Harea">
                                <div id="Divinfoestudiante" style="display:none">
                                    <table class="table table-responsive">
                                        <thead>
                                            <th>Périodo inicio</th>
                                            <th>Curso</th>
                                            <th>Sede</th>
                                            <th>Horario</th>
                                            <th>Días</th>
                                            <th>Fecha Matricula</th>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td><span id="Eperiodo"></span></td>
                                                <td><span id="Ecurso"></span></td>
                                                <td><span id="Esede"></span></td>
                                                <td><span id="Ehorario"></span></td>
                                                <td><span id="Edia"></span></td>
                                                <td><span id="Ematricula"></span></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                            </div>

                        </div>


                        <div id="infoNotas" style="display:none">
                            <ul class="nav nav-tabs">
                                <li class="active"><a data-toggle="tab" href="#op1"> <i class="fa fa-check-square-o" style="font-size:24px"></i> </i> Notas Registradas</a></li>
                                <li><a data-toggle="tab" href="#op2"><i class="fa fa-calendar-plus-o" style="font-size:24px"></i> Más Información </a></li>
                                <li><a data-toggle="tab" href="#op3" onclick="ValidarHojaVida();"> <i class="fa fa-drivers-license" style="font-size:24px"></i> Mi hoja de vida</a></li>
                            </ul>

                            <div class="tab-content">
                                <div id="op1" class="tab-pane fade in active">

                                    <div class="row">
                                        <div class="col-md-12 col-xs-12">

                                            <table class="table table-responsive table-striped table-hover" id="tbl_calificaciones">
                                                <thead class="">
                                                    <th>Observación:</th>
                                                    <th colspan="3" class="text-muted">Nota minima requerida para
                                                        aprobar el módulo:</th>
                                                    <th style="text-align:left; font-size: 14px; color: black;" id="ObsNotaMinima"></th>
                                                    <th class="bg-primary" style="text-align:center" id="PorConocimiento"></th>
                                                    <th class="bg-primary" style="text-align:center" id="PorDesempeno">
                                                    </th>
                                                    <th class="bg-primary" style="text-align:center" id="PorProducto">
                                                    </th>
                                                    <th class="bg-primary" style="text-align:center">100%</th>
                                                    <tr class="bg-primary">
                                                        <th rowspan="2">No</th>
                                                        <th rowspan="2">Curso</th>
                                                        <th rowspan="2">Docente</th>
                                                        <th rowspan="2">Périodo</th>
                                                        <th rowspan="2">Módulo</th>
                                                        <th style="text-align:center" id="ParCon"></th>
                                                        <th style="text-align:center" id="ParDes"></th>
                                                        <th style="text-align:center" id="ParPro"></th>
                                                        <th style="text-align:center">DEFINITIVA</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr></tr>
                                                </tbody>
                                                <tfoot>
                                                    <td colspan="8"><strong>Promedio:</strong></td>
                                                    <td id="Promedio" style="text-align:center; font-size:18px;"></td>
                                                </tfoot>
                                            </table>

                                        </div>
                                    </div>

                                </div>
                                <div id="op2" class="tab-pane fade">
                                    <br>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="box">

                                                        <label>Plan de estudio </label><br> <span style="font-size:12px">las filas resaltadas corresponden a los módulo evaluados en cada périodo académico</span>
                                                        <table class="table table-responsive table-striped table-hover" id="Myplanestudio">
                                                            <thead>
                                                                <th>Módulo</th>
                                                                <th>Horas</th>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                </tr>
                                                            </tbody>
                                                        </table>

                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="box">
                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <div class="row">
                                                                    <div class="col-md-12">
                                                                        <label>Información del programa</label>
                                                                    </div>
                                                                </div>
                                                                <table class="table table-responsive table-striped table-hover">
                                                                    <thead>
                                                                        <th>No Meses</th>
                                                                        <th>¿Realiza Prácticas?</th>
                                                                        <th>No seminarios</th>
                                                                        <th>¿Realiza diplomados?</th>
                                                                    </thead>
                                                                    <tbody>
                                                                        <td><span id="Pmeses" class="text-uppercase" style="text-align: center;"></span></td>
                                                                        <td><span id="Practica" class="text-uppercase" style="text-align: center;"></span></td>
                                                                        <td><span id="Pseminario" class="text-uppercase" style="text-align: center;"></span></td>
                                                                        <td style="text-align: center;"><span id="Pdiplomado" class="text-uppercase"></span></td>
                                                                    </tbody>
                                                                </table>

                                                                <div class="row">
                                                                    <div class="col-md-12">
                                                                        <label>Progreso académico</label>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-md-12">
                                                                        <ul class="list-group">
                                                                            <li class="list-group-item list-group-item-warning">
                                                                                <span class="badge" id="Nmoduloevaluados"></span>
                                                                                Módulos evaluados en el plan de estudio
                                                                            </li>
                                                                            <li class="list-group-item list-group-item-warning">
                                                                                <span class="badge" id="Nmoduloporevaluar"></span>
                                                                                Módulos por evaluar en el plan de estudio
                                                                            </li>
                                                                            <ul>
                                                                    </div>
                                                                </div>
                                                                <div class="row" id="Rpractica">
                                                                    <div class="col-md-12">
                                                                        <label>Requisitos para iniciar proceso de prácticas</label>
                                                                        <ul class="list-group">
                                                                            <li class="list-group-item list-group-item-success">
                                                                                <span class="badge" id="Nmodulodiplomado"></span>
                                                                                Módulos necesarios para proceso de diplomado
                                                                            </li>
                                                                            <li class="list-group-item list-group-item-success">
                                                                                <span class="badge" id="Nmoduloevaluardiplomado"></span>
                                                                                Módulos evaluado para inicio proceso de diplomado
                                                                            </li>

                                                                            <li class="list-group-item list-group-item-info">
                                                                                <span class="badge" id="Nmodulopractica"></span>
                                                                                Módulos necesarios para proceso de prácticas
                                                                            </li>
                                                                            <li class="list-group-item list-group-item-info">
                                                                                <span class="badge" id="Nmoduloevaluadopractica"></span>
                                                                                Módulos evaluados para inicio proceso de prácticas
                                                                            </li>



                                                                        </ul>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>

                                <div id="op3" class="tab-pane fade">

                                <div class="row" id="HojaVida" style="display:none">
                                    <ul class="nav nav-tabs">
                                        <li class="active"><a data-toggle="tab" href="#h1">1. Información Personal</a></li>
                                        <li><a data-toggle="tab" id="opcion2" href="#h2">2. Pérfil ocupacional</a></li>
                                        <li><a data-toggle="tab" id="opcion3" href="#h3">3. Información académica</a></li>
                                        <li><a data-toggle="tab" id="opcion4" href="#h4">4. Formación complementaria</a></li>
                                        <li><a data-toggle="tab" id="opcion5" href="#h5">5. Experiencia laboral</a></li>
                                        <li><a data-toggle="tab" id="opcion6" href="#h6">6. Referencias personales</a></li>
                                        <li><a data-toggle="tab" id="opcion7" href="#h7">7. Observaciones</a></li>
                                        <li><a data-toggle="tab" id="opcion7" href="#h8">8. Subir documentos</a></li>
                                    </ul>
                                    <div class="tab-content">

                                        <div id="h1" class="tab-pane fade in active">
                                            <br>
                                            <div class="box">
                                                <div class="row">
                                                    <div class="col-md-3">
                                                        <label for="lblnombre">Nombres:</label>
                                                        <input type="text" class="form-control text-uppercase" name="Hnombre" id="Hnombre">
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label for="lblnombre">Apellidos:</label>
                                                        <input class="form-control text-uppercase" name="Hapellido" id="Hapellido">

                                                    </div>
                                                    <div class="col-md-3">
                                                        <label for="lbllugar">Lugar de Nacimiento:</label>
                                                        <input type="text" class="form-control" name="Hlugarnacimiento" id="Hlugarnacimiento">

                                                    </div>
                                                    <div class="col-md-3">
                                                        <label for="lblfecha">Fecha Nacimiento:</label>
                                                        <input type="date" class="form-control" name="Hfecha" id="Hfecha">
                                                    </div>

                                                </div>
                                                <div class="row">
                                                    <div class="col-md-3">
                                                        <label for="lblidentidad">No Identidad:</label>
                                                        <input type="text" class="form-control" name="Hidentidad" id="Hidentidad">

                                                    </div>

                                                    <div class="col-md-3">
                                                        <label for="lblciudad">Ciudad:</label>
                                                        <input type="text" class="form-control text-uppercase" name="Hciudad" id="Hciudad">
                                                    </div>

                                                    <div class="col-md-3">
                                                        <label for="lbldireccion">Dirección:</label>
                                                        <input type="text" class="form-control text-uppercase" name="Hdireccion" id="Hdireccion">
                                                    </div>

                                                    <div class="col-md-3">
                                                        <label for="lblbarrio">Barrio:</label>
                                                        <input type="text" class="form-control text-uppercase" name="Hbarrio" id="Hbarrio">
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-3">
                                                        <label for="lblestado">Estado civil:</label>
                                                        <select name="Hestadocivil" id="Hestadocivil" class="form-control">
                                                            <option value="CASADO(A)">CASADO(A)</option>
                                                            <option value="DIVORCIADO(A)">DIVORCIADO(A)</option>
                                                            <option value="SOLTERO(A)">SOLTERO(A)</option>
                                                            <option value="SEPARADO(A)">SEPARADO(A)</option>
                                                            <option value="UNION LIBRE">UNION LIBRE</option>
                                                            <option value="VIUDO(A)">VIUDO(A)</option>
                                                        </select>
                                                    </div>

                                                    <div class="col-md-3">
                                                        <label for="lblcorreo">Correo electrónico:</label>
                                                        <input type="text" class="form-control text-uppercase" name="Hcorreo" id="Hcorreo">
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label for="lbltelefono">Télefono:</label>
                                                        <input type="text" class="form-control" name="Htelefono" id="Htelefono">
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label for="lblcelular">Celular:</label>
                                                        <input type="text" class="form-control" name="Hcelular" id="Hcelular">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-primary" onclick="ActualizarDatos();">Guardar</button>
                                            </div>
                                        </div>
                                        <div id="h2" class="tab-pane fade">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <label for="lblperfil">Competencias y habilidades:</label>
                                                    <div class="form-control" id="Hperfil" style="width:100%; height:auto"></div>
                                                </div>

                                            </div>
                                        </div>
                                        <div id="h3" class="tab-pane fade">
                                            <br>
                                            <div class="box">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <span class="text-muted">Registre aquí información académica desde los estudios secundarios, adiciónal el estudio técnico cursando actualmente y otros estudios técnicos, profesionales cursados en otra entidad educativa </span>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-2">
                                                        <button title="Adicionar información" id="btn_estudios" onclick="ModalEstudios();" class="btn-success btn btn-sm fa fa-plus-square"></button>
                                                    </div>
                                                </div>
                                                <br>
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <table class="table table-hover" id="tbl_estudios">
                                                            <thead class="bg-primary">
                                                                <th>No</th>
                                                                <th>Estudios</th>
                                                                <th>Institución</th>
                                                                <th>Título</th>
                                                                <th>Ciudad</th>
                                                                <th>Año</th>
                                                                <th>Acción</th>
                                                            </thead>
                                                            <tbody>
                                                                <tr></tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div id="h4" class="tab-pane fade">
                                            <br>
                                            <div class="box">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <span class="text-muted">Indique su conocimiento en idiomas extranjeros de acuerdo a los siguientes parámetros: 1-Excelente, 2-Bueno, 3-Regular y 4-No </span>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-2">
                                                        <button title="Adicionar información" id="btn_idioma" onclick="ModalIdioma();" class="btn-success btn btn-sm fa fa-plus-square"></button>
                                                    </div>
                                                </div>
                                                <br>
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <table class="table table-hover" id="tbl_idioma">
                                                            <thead class="bg-primary">
                                                                <th>No</th>
                                                                <th>Idioma</th>
                                                                <th>Lee</th>
                                                                <th>Habla</th>
                                                                <th>Escribe</th>
                                                                <th>Acción</th>
                                                            </thead>
                                                            <tbody>
                                                                <tr></tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            <br>
                                            <div class="box">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <span class="text-muted">Indique su conocimiento en el uso de herramientas informáticas, teniendo en cuenta los parámetros: 1-Excelente, 2-Bueno, 3-Regular y 4-No </span>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-2">
                                                        <button title="Adicionar información" id="btn_herramienta" onclick="Modalherramienta();" class="btn-success btn btn-sm fa fa-plus-square"></button>
                                                    </div>
                                                </div>
                                                <br>
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <table class="table table-hover" id="tbl_herramienta">
                                                            <thead class="bg-primary">

                                                                <th>No</th>
                                                                <th>Sofwatre</th>
                                                                <th>Valoración</th>
                                                                <th>Acción</th>
                                                            </thead>
                                                            <tbody>
                                                                <tr></tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            <br>
                                            <div class="box">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <span class="text-muted">Indique aquí informacíon complementaria CURSO, SEMINARIOS, TALLERES realizado indicando el lugar, ciudad y duración en horas </span>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-2">
                                                        <button title="Adicionar información" id="btn_curso" onclick="ModalCursos();" class="btn-success btn btn-sm fa fa-plus-square"></button>
                                                    </div>
                                                </div>
                                                <br>
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <table class="table table-hover" id="tbl_cursos">
                                                            <thead class="bg-primary">
                                                                <th>No </th>
                                                                <th>Nombre </th>
                                                                <th>Institucíon</th>
                                                                <th>Duración</th>
                                                                <th>Fecha</th>
                                                                <th>Acción</th>
                                                            </thead>
                                                            <tbody>
                                                                <tr></tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div id="h5" class="tab-pane fade">
                                            <div class="box">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <span class="text-muted">Indique los últimos tres cargos empezando por el más reciente </span>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-2">
                                                        <button id="btn_laboral" title="Adicionar información"  class="btn-success btn btn-sm fa fa-plus-square" onclick="ModalLaboral();"></button>
                                                    </div>
                                                </div>
                                                <br>
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <table class="table table-hover" id="tbl_laboral">
                                                            <thead class="bg-primary">
                                                                <th>No </th>
                                                                <th>Empresa </th>
                                                                <th>Cargo</th>
                                                                <th>Tiempo en meses</th>
                                                                <th>Fecha</th>
                                                                <th>Acción</th>
                                                            </thead>
                                                            <tbody>
                                                                <tr></tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div id="h6" class="tab-pane fade">
                                            <div class="box">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <span class="text-muted">Indique información para las referencias personales </span>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-2">
                                                        <button title="Adicionar información" id="btn_personal" class="btn-success btn btn-sm fa fa-plus-square" onclick="ModalReferencia();"></button>
                                                    </div>
                                                </div>
                                                <br>
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <table class="table table-hover" id="tbl_referencia">
                                                            <thead class="bg-primary">
                                                                <th>No </th>
                                                                <th>Nombres y apellidos </th>
                                                                <th>Cargo</th>
                                                                <th>Empresa</th>
                                                                <th>Parentesco</th>
                                                                <th>Teléfono</th>
                                                                <th>Acción</th>
                                                            </thead>
                                                            <tbody>
                                                                <tr></tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div id="h7" class="tab-pane fade">
                                            <div class="box">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <label for="lblobservacion">Relacione cualquier otro conocimiento habilidad o competencia que usted considere útil para la empresa</label>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <textarea class="form-control" row="3" id="Hobservacion" name="Hobservacion"></textarea>

                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-12">
                                                      
                                                    <div class="form-check">
                                                            <input class="form-check-input" type="checkbox" id="check1" name="option1" value="something" checked disabled>
                                                            <label class="form-check-label">Nota:</label><br>
                                                            <span>
                                                                Declaro que toda la información consignada en esta Hoja de Vida es veraz y corresponde en un todo con mis datos personales, de formación y complementación académica, experiencia y referencias. Así mismo, autorizo a la parte interesada para verificar tal información dentro del proceso de aplicación para una posición o cargo determinado
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-primary" onclick="RegistrarObservacion();">Guardar</button>
                                                </div>
                                            </div>
                                        </div>

                                        
                                        <div id="h8" class="tab-pane fade">
                                        <div class="box">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <span class="text-muted">Suba los documentos que se le indican a continuación presione click para inciar la subida </span>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-2">
                                                        <button title="Subir información" id="btn_subir" class="btn-success btn btn-sm fa fa-plus-square" onclick="ModalSubirDocumentos();"></button>
                                                    </div>
                                                </div>
                                                <br>
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <table class="table table-hover" id="tbl_documento">
                                                            <thead class="bg-primary">
                                                                <th>No </th>
                                                                <th>Documento </th>
                                                                <th>Url</th>
                                                                <th>Acción</th>
                                                            </thead>
                                                            <tbody>
                                                                <tr></tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row" id="Anuncio" style="display:none">
                               
                                </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
</div>
</div>

</section>
</div>


<!-- modal para agregar idioma -->

<div class="modal fade" id="ModalIdioma">
    <div class="modal-dialog" style="width:38vw">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><B>Idioma</B></h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <section>
                        <form id="info-idioma">
                            <div class="col-md-12">
                                <label for="lbltipo">Idioma</label>
                                <select name="Hidioma" id="Hidioma" class="form-control">
                                    <option value="">Seleccione..</option>


                                    <option value="ALEMÁN">ALEMÁN</option>
                                    <option value="ARABE">ARABE</option>
                                    <option value="COREANO">COREANO</option>
                                    <option value="CHINO">CHINO</option>
                                    <option value="FRANCÉS">FRANCÉS</option>
                                    <option value="INGLÉS">INGLÉS</option>
                                    <option value="JAPONÉS">JAPONÉS</option>
                                    <option value="PORTUGUÉS">PORTUGUÉS</option>
                                    <option value="RURSO">RUSO</option>
                                    <option value="TURCO">TURCO</option>
                                </select>
                            </div>

                            <div class="col-md-12">
                                <label for="lbllee">Lee</label>
                                <select name="Hlee" id="Hlee" class="form-control">
                                    <option value="">Seleccione..</option>
                                    <option value="1-EXCELENTE">1-EXCELENTE</option>
                                    <option value="2-BUENO">2-BUENO</option>
                                    <option value="3-REGULAR">3-REGULAR</option>
                                    <option value="4-NO">4-NO</option>
                                </select>
                            </div>

                            <div class="col-md-12">
                                <label for="lblhabla">Habla</label>
                                <select name="Hhabla" id="Hhabla" class="form-control">
                                    <option value="">Seleccione..</option>
                                    <option value="1-EXCELENTE">1-EXCELENTE</option>
                                    <option value="2-BUENO">2-BUENO</option>
                                    <option value="3-REGULAR">3-REGULAR</option>
                                    <option value="4-NO">4-NO</option>
                                </select>
                            </div>

                            <div class="col-md-12">
                                <label for="lblescribe">Escribe</label>
                                <select name="Hescribe" id="Hescribe" class="form-control">
                                    <option value="">Seleccione..</option>
                                    <option value="1-EXCELENTE">1-EXCELENTE</option>
                                    <option value="2-BUENO">2-BUENO</option>
                                    <option value="3-REGULAR">3-REGULAR</option>
                                    <option value="4-NO">4-NO</option>

                                </select>
                            </div>
                        </form>
                    </section>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="GuardarInfoIdioma();">Guardar</button>
            </div>
        </div>
    </div>
</div>


<!-- modal para agregar conocimiento herramienta informatica -->
<div class="modal fade" id="ModalHerramienta">
    <div class="modal-dialog" style="width:38vw">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><B>Herramientas informáticas</B></h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <form id="Info-herramienta">
                        <section>
                            <div class="col-md-12">
                                <label for="lbltipo">Herramienta informática</label>
                                <select name="Hherramienta" id="Hherramienta" class="form-control">
                                    <option value="">Seleccione..</option>
                                    <select>
                            </div>
                            <div class="col-md-12">
                                <label for="lbltipo">Valoración</label>
                                <select name="Hvaloracion" id="Hvaloracion" class="form-control">
                                    <option value="">Seleccione..</option>
                                    <option value="EXCELENTE">EXCELENTE</option>
                                    <option value="BUENO">BUENO</option>
                                    <option value="REGULAR">REGULAR</option>
                                </select>
                            </div>
                        </section>
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="GuardarInfoHerramienta();">Guardar</button>
            </div>
        </div>
    </div>
</div>

<!-- modal para agregar cursos, seminarios, talleres -->
<div class="modal fade" id="ModalCursos">
    <div class="modal-dialog" style="width:38vw">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><B>Formación complemetaria</B></h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <form id="Info-cursos">
                        <section>
                            <div class="col-md-12">
                                <label for="lbltipo">Nombre Curso/Seminario/Taller</label>
                                <input type="text" name="Hcurso" id="Hcurso" class="form-control" autocomplete="OFF">
                            </div>
                            <div class="col-md-12">
                                <label for="lblinstitucion">Entidad donde se cursó:</label>
                                <input type="text" name="Hentidad" id="Hentidad" class="form-control" autocomplete="OFF">
                            </div>
                            <div class="col-md-12">
                                <label for="lblduracion">Duración en horas:</label>
                                <input type="text" name="Hhoras" id="Hhoras" class="form-control" autocomplete="OFF">
                            </div>
                            <div class="col-md-12">
                                <label for="lblfecha">Fecha terminado:</label>
                                <input type="date" name="Hfechaterminado" id="Hfechaterminado" class="form-control">
                            </div>
                        </section>
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="GuardarInfoComplementaria();">Guardar</button>
            </div>
        </div>
    </div>
</div>


<!-- modal para agregar estudios -->
<div class="modal fade" id="ModalLaboral">
    <div class="modal-dialog" style="width:38vw">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><B>Experiencia laboral</B></h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <form id="Info-laboral">
                        <section>
                            <div class="col-md-12">
                                <label for="lblempresa">Empresa:</label>
                                <input type="text" name="Hempresa" id="Hempresa" class="form-control" autocomplete="OFF">
                            </div>
                            <div class="col-md-12">
                                <label for="lblcargo">Cargo:</label>
                                <input type="text" name="Hcargo" id="Hcargo" class="form-control" autocomplete="OFF">
                            </div>
                            <div class="col-md-12">
                                <label for="lbltitulo">Tiempo en meses:</label>
                                <input type="text" name="Htiempo" id="Htiempo" class="form-control" autocomplete="OFF">
                            </div>
                            <div class="col-md-12">
                                <label for="lbl">Fecha:</label>
                                <input type="date" name="Hfechafinal" id="Hfechafinal" class="form-control">
                            </div>
                        </section>
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="GuardarInfoLaboral();">Guardar</button>
            </div>
        </div>
    </div>
</div>


<!-- modal para agregar referencias personales -->
<div class="modal fade" id="ModalReferencia">
    <div class="modal-dialog" style="width:38vw">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><B>Referencias personales</B></h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <form id="Info-referencia">
                        <section>
                            <div class="col-md-12">
                                <label for="Lblnombrereferencia">Nombres y apellidos:</label>
                                <input type="text" name="Hnombreapellidoreferencia" id="Hnombreapellidoreferencia" class="form-control">
                            </div>
                            <div class="col-md-12">
                                <label for="lblcargo">Cargo:</label>
                                <input type="text" name="Hcargoreferencia" id="Hcargoreferencia" class="form-control">
                            </div>
                            <div class="col-md-12">
                                <label for="lbltitulo">Empresa donde labora:</label>
                                <input type="text" name="Hempresalaborareferencia" id="Hempresalaborareferencia" class="form-control">
                            </div>
                            <div class="col-md-12">
                                <label for="lblparentesco">Perentesco:</label>
                                <input type="text" name="Hparentescoreferencia" id="Hparentescoreferencia" class="form-control">
                            </div>
                            <div class="col-md-12">
                                <label for="lbltelelefono">Teléfono:</label>
                                <input type="text" name="Htelefonoreferecia" id="Htelefonoreferecia" class="form-control">
                            </div>
                        </section>
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="GuardarInfoReferencia();">Guardar</button>
            </div>
        </div>
    </div>
</div>

<!-- modal para agregar informacion academica -->
<div class="modal fade" id="ModalAcademica">
    <div class="modal-dialog" style="width:38vw">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><B>Información Académica</B></h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <form id="info-academica">
                        <section>
                            <div class="col-md-12">
                                <label for="Lblnivel">Nivel académico:</label>
                                <select name="Hnivel" id="Hnivel" class="form-control">
                                    <option value="">Seleccione..</option>
                                    <option value="SECUNDARIA">SECUNDARIA</option>
                                    <option value="TÉCNICO POR COMPETENCIAS LABORALES">TÉCNICO POR COMPETENCIAS LABORALES</option>
                                    <option value="TÉCNICO PROFESIONAL">TÉCNICO PROFESIONAL</option>
                                    <option value="TECNOLOGO PROFESIONAL">TECNOLOGO PROFESIONAL</option>
                                    <option value="PROFESIONAL">PROFESIONAL</option>
                                </select>
                            </div>
                            <div class="col-md-12">
                                <label for="lblinstitucion">Institución:</label>
                                <input type="text" name="Hinstitucion" id="Hinstitucion" class="form-control">
                            </div>
                            <div class="col-md-12">
                                <label for="lbltitulo">Título:</label>
                                <input type="text" name="Htitulo" id="Htitulo" class="form-control">
                            </div>
                            <div class="col-md-12">
                                <label for="lbltitulo">Ciudad:</label>
                                <input type="text" name="Hciudad" id="Hciudad" class="form-control">
                            </div>
                            <div class="col-md-12">
                                <label for="lblano">Año:</label>
                                <input type="text" name="Hanio" id="Hanio" class="form-control">
                            </div>
                        </section>
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="GuardarInfoAcademica();">Guardar</button>
            </div>
        </div>
    </div>
</div>


<!-- modal para eliminar la informacion academica -->
<div class="modal fade" id="ModalEliminarInfoAcademica">
    <div class="modal-dialog" style="width:38vw">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><B>Eliminar información</B></h4>
            </div>
            <div class="modal-body">
                <div class="row">
                 <input type="hidden" name="Idacademica" id="Idacademica">
                        <section>
                        <p style="text-align: center;"> ¿Desea eliminar la información seleccionada?</p>
                        </section>
               
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="EliminarInfoAcademica();">Aceptar</button>
            </div>
        </div>
    </div>
</div>


<!-- modal para eliminar la informacion idioma -->
<div class="modal fade" id="ModalEliminarInfoIdioma">
    <div class="modal-dialog" style="width:38vw">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><B>Eliminar información</B></h4>
            </div>
            <div class="modal-body">
                <div class="row">
                 <input type="hidden" name="Ididioma" id="Ididioma">
                        <section>
                        <p style="text-align: center;"> ¿Desea eliminar la información seleccionada?</p>
                        </section>
               
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="EliminarInfoIdioma();">Aceptar</button>
            </div>
        </div>
    </div>
</div>


<!-- modal para eliminar la informacion idioma -->
<div class="modal fade" id="ModalEliminarInfoHerramienta">
    <div class="modal-dialog" style="width:38vw">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><B>Eliminar información</B></h4>
            </div>
            <div class="modal-body">
                <div class="row">
                 <input type="hidden" name="Idherramienta" id="Idherramienta">
                        <section>
                        <p style="text-align: center;"> ¿Desea eliminar la información seleccionada?</p>
                        </section>
               
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="EliminarInfoHerramienta();">Aceptar</button>
            </div>
        </div>
    </div>
</div>

<!-- modal para eliminar la informacion complementaria -->
<div class="modal fade" id="ModalEliminarCurso">
    <div class="modal-dialog" style="width:38vw">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><B>Eliminar información</B></h4>
            </div>
            <div class="modal-body">
                <div class="row">
                 <input type="hidden" name="Idcurso" id="Idcurso">
                        <section>
                        <p style="text-align: center;"> ¿Desea eliminar la información seleccionada?</p>
                        </section>
               
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="EliminarCurso();">Aceptar</button>
            </div>
        </div>
    </div>
</div>


<!-- modal para eliminar la informacion experiencias laboral -->
<div class="modal fade" id="ModalEliminarLaboral">
    <div class="modal-dialog" style="width:38vw">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><B>Eliminar información</B></h4>
            </div>
            <div class="modal-body">
                <div class="row">
                 <input type="hidden" name="Idlaboral" id="Idlaboral">
                        <section>
                        <p style="text-align: center;"> ¿Desea eliminar la información seleccionada?</p>
                        </section>
               
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="EliminarInfoLaboral();">Aceptar</button>
            </div>
        </div>
    </div>
</div>


<!-- modal para eliminar la informacion referencias personales -->
<div class="modal fade" id="ModalEliminarReferencia">
    <div class="modal-dialog" style="width:38vw">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><B>Eliminar información</B></h4>
            </div>
            <div class="modal-body">
                <div class="row">
                 <input type="hidden" name="Idreferencia" id="Idreferencia">
                        <section>
                        <p style="text-align: center;"> ¿Desea eliminar la información seleccionada?</p>
                        </section>
               
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="EliminarInfoReferencia();">Aceptar</button>
            </div>
        </div>
    </div>
</div>


<!-- modal para subir documentos-->
<div class="modal fade" id="ModalSubirDocumentos">
    <div class="modal-dialog" style="width:38vw">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><B>Subir documentos</B></h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <form id="Info-subir">
                        <section>
                            <div class="col-md-12">
                                <label for="Lbl">Documento:</label>
                               <select name="Hdocumento" id="Hdocumento" class="form-control" autofocus>

                               </select>
                            </div>
                            
                            <div class="col-md-12">
                                <label for="Lbl">Seleccione Archivo:</label>
                                <span class="text-muted">Seleccione documentos en formato PDF</span>
                                <input type="file" name="Harchivo" id="Harchivo" class="form-control" accept="application/pdf">
                            </div>
                         
                          
                       
                        </section>
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="SubirDocumento();">Guardar</button>
            </div>
        </div>
    </div>
</div>


<script src="javascripts/gestionarconsultacalificaciones.js"></script>
<script src="javascripts/gestionarhojavida.js"></script>