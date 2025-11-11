<style>
    #titulo {
        background: #fff;
        color: #000;
        width: 100%;
        padding-left: 20px;
        padding-right: 20px;
        ;
        padding-top: 5px;
        padding-bottom: 5px;
        margin-top: 5px;
        margin-bottom: 5px;
        border-bottom: 5px solid #337ab7;
    }

    .select2-container .select2-selection--single {
        height: 30px !important;
    }

    .select2-selection__arrow {
        height: 30px !important;
    }

    .select2-selection__arrow {
        height: 30px !important;
    }

    .contenedor-canvas {
        width: 230px;
        height: 300px;
        overflow: hidden;
        margin: 10px;
        position: relative;
    }

    .contenedor-canvas>.recortar-canvas {
        position: absolute;
        left: -100%;
        right: -100%;
        top: -100%;
        bottom: -100%;
        margin: auto;
        min-height: 100%;
        min-width: 100%;
    }

    .contenedor-canvas>.recortar-video {
        position: absolute;
        left: -100%;
        right: -100%;
        top: -100%;
        bottom: -100%;
        margin: auto;
        min-height: 100%;
        min-width: 100%;
    }

    .span {
        background: silver;
        border-color: silver;
    }
</style>
<div class="content-wrapper">
    <div class="content">

        <div id="NuevaInscripcion" style="display: none;">
            <div class="content">
                <div class="modal-content">
                    <div class="modal-header bg-primary">
                        <h4 class="modal-title"><B>Nueva Inscripción Estudiante</B></h4>
                    </div>
                    <div class="modal-body">
                        <form id="Registrar-Inscripcion" method="POST">
                            <div class="row">
                                <div class="col-xs-12" id="titulo">
                                    <strong> INFORMACION DE CONTACTO </strong>
                                </div>

                                <div class="input-item col-md-3 col-xs-12">
                                    <label for="RegistroIdentificacion">Identificación:
                                        <span class="required">*</span><span style="font-size:10px">Solo números</span>
                                    </label>
                                    <input type="hidden" name="txtRegistroPerfil" id="txtRegistroPerfil">
                                    <input class="form-control input-sm" type="number" id="txtRegistroIdentificacion" name="txtRegistroIdentificacion" autocomplete="off" maxlength="10" oninput="if(this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" data-toggle="tooltip" title="Ingrese número de identidad sin singos puntos o comas" autofocus="" />
                                    <input type="hidden" name="swemail" id="swemail" value="">
                                </div>

                                <div class="input-item col-md-3 col-xs-12">
                                    <label for="RegistroTipoIdentificacion">Tipo Identificación:
                                        <span class="required">*</span>
                                    </label>
                                    <select class="select form-control input-sm" id="txtRegistroTipoIdentificacion" name="txtRegistroTipoIdentificacion" data-toggle="tooltip" title="Seleccione tipo de identidad" />
                                    </select>
                                </div>


                                <div class="input-item col-md-3 col-xs-12">
                                    <label for="RegistroNombreEstudiante">Nombre:
                                        <span class="required">*</span>
                                    </label>
                                    <input class="form-control input-sm text-uppercase" type="text" id="txtRegistroNombreEstudiante" name="txtRegistroNombreEstudiante" autocomplete="off" data-toggle="tooltip" title="Ingrese nombre" />
                                </div>

                                <div class="input-item col-md-3 col-xs-12">
                                    <label for="RegistroApellidoEstudiante">Apellido:
                                        <span class="required">*</span>
                                    </label>
                                    <input class="form-control input-sm text-uppercase" type="text" id="txtRegistroApellidoEstudiante" name="txtRegistroApellidoEstudiante" autocomplete="off" data-toggle="tooltip" title="Ingrese apellidos" />
                                </div>



                                <div class="input-item col-md-3 col-xs-12">
                                    <label for="RegistroEmailEstudiante">Email:
                                        <span class="required">*</span>
                                    </label>
                                    <input class="form-control input-sm input-sm text-uppercase" type="email" id="txtRegistroEmail" name="txtRegistroEmail" autocomplete="off" data-toggle="tooltip" title="ingrese email valido, recibirás notificaciones por este medio">
                                </div>

                                <div class="input-item col-md-3 col-xs-12">
                                    <label for="RegistroEmailEstudiante">Confirmar Email:
                                        <span class="required">*</span>
                                    </label>
                                    <input class="form-control input-sm input-sm text-uppercase" type="email" id="txtRegistroConfirmarEmail" name="txtRegistroConfirmarEmail" autocomplete="off" data-toggle="tooltip" title="Confirmar email valido, recibirás notificaciones por este medio">
                                </div>

                                <div class="input-item col-md-3  col-xs-12">
                                    <label for="RegistroCelular">Celular:
                                    </label>
                                    <input class="form-control input-sm input-sm text-uppercase" type="text" id="txtRegistroCelular" name="txtRegistroCelular" autocomplete="off" data-inputmask="'mask': ['999-999-99-99']" data-mask data-toggle="tooltip" title="Ingrese número de celular" />
                                </div>


                                <div class="input-item col-md-3 col-xs-12">
                                    <label for="RegistroTelefono">Teléfono
                                    </label>
                                    <input class="form-control input-sm" type="text" id="txtRegistroTelefono" name="txtRegistroTelefono" autocomplete="off" data-inputmask="'mask': ['999-99-99']" data-mask data-toggle="tooltip" title="Ingrese teléfono fijo" />
                                </div>

                                <div class="input-item  col-md-3 col-xs-12">
                                    <label for="RegistroFechaNacimiento">Fecha de Nacimiento:
                                        <span class="required">*</span>
                                    </label>
                                    <input class="form-control input-sm" type="date" id="txtRegistroFechaNacimiento" name="txtRegistroFechaNacimiento" max="<?php $a = date("Y");
                                                                                                                                                            $m = date("m");
                                                                                                                                                            echo $a . '-' . $m . '-' . '01'; ?>" data-toggle="tooltip" title="Seleccione la fecha de nacimiento" />
                                </div>

                                <div class="input-item col-md-3 col-xs-12">
                                    <label for="RegistroBarrio">Barrio:
                                        <span class="required">*</span>
                                    </label>
                                    <input class="form-control input-sm text-uppercase" type="text " id="txtRegistroBarrio" name="txtRegistroBarrio" autocomplete="off" data-toggle="tooltip" title="Ingrese nombre del barrio donde reside" />
                                </div>

                                <div class="input-item col-md-3 col-xs-12">
                                    <label for="RegistroDireccion">Dirección:
                                        <span class="required">*</span>
                                    </label>
                                    <input class="form-control input-sm text-uppercase" type="text" id="txtRegistroDireccion" name="txtRegistroDireccion" autocomplete="off" data-toggle="tooltip" title="Ingrese direccíon de residencia">
                                </div>

                                <div class="input-item col-md-3 col-xs-12">
                                    <label for="RegistroCiudad">Ciudad/municipio:
                                        <span class="required">*</span>
                                    </label>
                                    <input class="form-control input-sm text-uppercase" type="text" id="txtRegistroCiudad" name="txtRegistroCiudad" autocomplete="off" data-toggle="tooltip" title="Ingrese ciudad o municipio donde reside actualmente">
                                </div>

                                <div class="col-xs-12" id="titulo">
                                    <strong> INFORMACION ACADEMICA </strong>
                                </div>
                                <div class="input-item col-md-8 col-xs-12">
                                    <label for="RegistroInstucion">Institución de procedencia
                                        <span class="required">*</span>
                                        <a href="#" data-toggle="modal" data-target="#ModalColegio" title="Clic agregar colegio">..</a><br>

                                    </label>
                                    <select class="select2 form-control input-sm" id="txtRegistroColegio" name="txtRegistroColegio" style="width:100%" data-toggle="tooltip" title="Seleccione colegio de procedencia del estudiante" />
                                    </select>
                                </div>

                                <div class="input-item col-md-4 col-xs-12">
                                    <label for="RegistroNivel">Nivel académico
                                        <span class="required">*</span>
                                    </label>
                                    <input type="text" name="txtRegistroNivel" id="txtRegistroNivel" class="form-control input-sm text-uppercase" data-toggle="tooltip" title="ingrese el nivel académico" />
                                </div>

                                <div class="input-item col-md-4 col-xs-12">
                                    <label for="RegistroGrado">Graduado
                                        <span class="required">*</span>
                                    </label>
                                    <select class="form-control input-sm" id="txtRegistroGraduado" name="txtRegistroGraduado" style="width:100%" data-toggle="tooltip" title="Seleccione Si/No">
                                        <option value="">Seleccione</option>
                                        <option value="SI">SI</option>
                                        <option value="NO">NO</option>
                                    </select>
                                </div>
                                <div class="input-item col-md-4 col-xs-12">
                                    <label for="RegistroUltimoA">Último año
                                        <span class="required">*</span>
                                    </label>
                                    <input class="form-control input-sm" type="number" id="txtRegistroUltimoA" name="txtRegistroUltimoA" autocomplete="off" maxlength="4" oninput="if(this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" data-toggle="tooltip" title="Ingrese ultimo año de estudio" />
                                </div>

                                <div class="input-item col-md-4 col-xs-12">
                                    <label for="RegistroNivelAprobado">Último nivel aprobado
                                        <span class="required">*</span>
                                    </label>

                                    <input class="form-control input-sm text-uppercase" type="text" id="txtRegistroUltimoNivel" name="txtRegistroUltimoNivel" autocomplete="off" class="form-control input-sm input-sm" data-toggle="tooltip" title="Ingrese último nivel académico" />
                                </div>



                                <div class="input-item col-md-12 col-xs-12" id="titulo">
                                    <strong> INFORMACION SIET </strong>
                                </div>
                                <div class="input-item col-md-2 col-xs-12">
                                    <label for="RegistroEstado">Estado Civil:
                                        <span class="required">*</span>
                                    </label>
                                    <select class="form-control input-sm" id="txtRegistroEstadoCivil" name="txtRegistroEstadoCivil" data-toggle="tooltip" title="Seleccione estado civil">
                                        <option value="">Seleccione..</option>
                                        <option value="SOLTERO(A)">SOLTERO(A)</option>
                                        <option value="CASADO(A)">CASADO(A)</option>
                                        <option value="UNION LIBRE+">UNION LIBRE</option>
                                        <option value="SEPARADO(A)">SEPARADO(A)</option>
                                        <option value="VIUDO(A)">VIUDO(A)</option>
                                    </select>
                                </div>

                                <div class="input-item col-md-4 col-xs-12">
                                    <label for="RegistroDiscapacidad">¿Discapacidad?:
                                        <span class="required">*</span>
                                    </label>
                                    <select class="form-control input-sm" id="txtRegistroDiscapacidad" name="txtRegistroDiscapacidad" style="width: 100%" data-toggle="tooltip" title="Seleccione discapacidad">
                                        <option value="">Seleccione..</option>
                                        <option value="Ninguna">Ninguna</option>
                                        <option value="Sordera Profunda">Sordera Profunda</option>
                                        <option value="Hipoacusia">Hipoacusia</option>
                                        <option value="Ceguera">Ceguera</option>
                                        <option value="Baja Visión">Baja Visión</option>
                                        <option value="Sordoceguera">Sordoceguera</option>
                                        <option value="Intelectual">Intelectua</option>
                                        <option value="Psicosocial">Psicosocial</option>
                                        <option value="Múltiple">Múltiple</option>
                                        <option value="Física o Motora">Física o Motora</option>
                                        <option value="Parálisis Cerebral">Parálisis Cerebral</option>
                                        <option value="Lesión Neuromuscular">Lesión Neuromuscular</option>
                                        <option value="Deficiencia Cognitiva(Retardo En El Desarrollo)">Deficiencia
                                            Cognitiva(Retardo En El Desarrollo)</option>
                                    </select>
                                </div>
                                <div class="input-item col-md-2 col-xs-12">
                                    <label for="RegistroMulticultura">Pertenece multicultura?:
                                        <span class="required">*</span>
                                    </label>
                                    <select class="form-control input-sm" id="txtRegistroMulticultura" name="txtRegistroMulticultura" data-toggle="tooltip" title="Seleccione multicultura" style="width: 100%">
                                        <option value="">Seleccione..</option>
                                        <option value="Ninguno">Ninguno</option>
                                        <option value="Afrodescendiente">Afrodescendiente</option>
                                        <option value="Población de frontera">Población de frontera</option>
                                        <option value="Cabeza de familia">Cabeza de familia</option>
                                        <option value="Reinsertado">Reinsertado</option>
                                        <option value="Población rom">Población rom</option>


                                    </select>
                                </div>

                                <div class="input-item col-md-2 col-xs-12">
                                    <label for="RegistroTipoSangre">Tipo Sangre:
                                        <span class="required">*</span>
                                    </label>
                                    <select class="form-control input-sm" id="txtRegistroTipoSangre" name="txtRegistroTipoSangre" data-toggle="tooltip" title="Seleccione tipo de sangre" style="width: 100%">
                                        <option value="">Seleccione..</option>
                                        <option value="RH O+">RH O+</option>
                                        <option value="RH O-">RH O-</option>
                                        <option value="RH A+">RH A+</option>
                                        <option value="RH A-">RH A-</option>
                                        <option value="RH B+">RH B+</option>
                                        <option value="RH B-">RH B-</option>
                                        <option value="RH AB+">RH AB+</option>
                                        <option value="RH AB-">RH AB-</option>
                                    </select>
                                </div>

                                <div class="input-item col-md-2 col-xs-12">
                                    <label for="RegistroHijos">Número de hijos:
                                        <span class="required">*</span>
                                    </label>
                                    <select class="form-control input-sm" id="txtRegistroHijos" name="txtRegistroHijos" data-toggle="tooltip" title="Seleccione número de hijos" style="width:100%">
                                        <option value="">Seleccione..</option>
                                        <option value="0">0</option>
                                        <option value="1">1</option>
                                        <option value="2">2</option>
                                        <option value="3">3</option>
                                        <option value="4">4</option>
                                        <option value="5">5</option>
                                        <option value="MAS de 5">MAS de 5</option>
                                    </select>
                                </div>

                                <div class="input-item col-md-2 col-xs-12">
                                    <label for="RegistroEstrato">Estrato:
                                        <span class="required">*</span>
                                    </label>
                                    <select class="form-control input-sm" id="txtRegistroEstrato" name="txtRegistroEstrato" data-toggle="tooltip" title="Seleccione estrato" style="width:100%">
                                        <option value="">Seleccione..</option>
                                        <option value="1">1</option>
                                        <option value="2">2</option>
                                        <option value="3">3</option>
                                        <option value="4">4</option>
                                        <option value="5">5</option>
                                        <option value="6">6</option>

                                    </select>
                                </div>

                                <div class="input-item col-md-2 col-xs-12">
                                    <label for="RegistroTransporte">Medio de transporte:
                                        <span class="required">*</span>
                                    </label>
                                    <select class="form-control input-sm" id="txtRegistroTransporte" name="txtRegistroTransporte" data-toggle="tooltip" title="Seleccione medio de transporte" style="width:100%">
                                        <option value="">Seleccione..</option>
                                        <option value="Transporte Público">Transporte Público</option>
                                        <option value="Transporte Másivo">Transporte Másivo</option>
                                        <option value="Motocicleta">Motocicleta</option>
                                        <option value="Bicicleta">Bicicleta</option>
                                        <option value="Taxy">Taxy</option>
                                        <option value="Automivil">Automovil</option>

                                    </select>
                                </div>

                                <div class="input-item col-md-2 col-xs-12">
                                    <label for="RegistroZona">Zona:
                                        <span class="required">*</span>
                                    </label>
                                    <select class="form-control input-sm" id="txtRegistroZona" name="txtRegistroZona" data-toggle="tooltip" title="Seleccione zona" style="width:100%">
                                        <option value="">Seleccione..</option>
                                        <option value="Urbana">Urbana</option>
                                        <option value="Rural">Rural</option>
                                        <option value="Rural-Urbana">Rural-Urbana</option>
                                    </select>
                                </div>

                                <div class="input-item col-md-2 col-xs-12">
                                    <label for="RegistroOcupacion">Ocupación:
                                        <span class="required">*</span>
                                    </label>
                                    <select class="form-control input-sm" id="txtRegistroOcupacion" name="txtRegistroOcupacion" data-toggle="tooltip" title="Seleccione ocupación" style="width:100%">
                                        <option value="">Seleccione..</option>
                                        <option value="Empleado">Empleado</option>
                                        <option value="Desempleado">Desempleado</option>
                                        <option value="Independiente">Independiente</option>
                                    </select>
                                </div>

                                <div class="input-item col-md-4 col-xs-12">
                                    <label for="RegistroEps">Eps:</label>
                                    <a href="#" data-toggle="modal" data-target="#ModalEps" title="Clic agregar Eps">..</a><br>

                                    <select class="select2 form-control input-sm" id="txtRegistroEps" name="txtRegistroEps" data-toggle="tooltip" title="Seleccione eps" style="width:100%">
                                        <option value="">Seleccione..</option>
                                    </select>

                                </div>

                                <div class="input-item col-xs-12" id="titulo">
                                    <strong> INFORMACION DE INSCRIPCION </strong>
                                    <br>
                                    <span class="text-muted">Observación: !Tenga en cuenta que al momento de realizar la
                                        inscripición el estudiante entra en un horario ofertado en el programa acádemico
                                        seleccionado, si no se observa el horario solicite crear la oferta!</span>

                                </div>

                                <div class="input-item col-md-3 col-xs-12">
                                    <label for="RegistroSede">Sede:
                                        <span class="required">*</span>
                                    </label>
                                    <select class="form-control input-sm" name="txtRegistroSede" id="txtRegistroSede" data-toggle="tooltip" title="Seleccione sede" style="width:100%">
                                    </select>
                                </div>

                                <div class="input-item col-md-2 col-xs-12">
                                    <label for="RegistroPeriodo">Périodo de inicio:
                                        <span class="required">*</span>
                                    </label>
                                    <select class="form-control input-sm" name="txtRegistroPeriodo" id="txtRegistroPeriodo" data-toggle="tooltip" title="Seleccione périodo de inicio" style="width:100%">
                                    </select>
                                </div>

                                <div class="input-item col-md-4 col-xs-12">
                                    <label for="RegistroPrograma">Programa Académico:
                                        <span class="required">*</span>
                                    </label>
                                    <select class="form-control input-sm" name="txtRegistroPrograma" id="txtRegistroPrograma" data-toggle="tooltip" title="Seleccione programa académico" style="width:100%">
                                    </select>


                                </div>


                                <div class="input-item col-md-3 col-xs-12">
                                    <label for="RegistroHorario">Horario:
                                        <span class="required">*</span>
                                    </label>
                                    <select class="form-control input-sm" name="txtRegistroHorario" id="txtRegistroHorario" data-toggle="tooltip" title="Seleccione horario" style="width:100%">
                                    </select>
                                </div>


                                <div class="input-item col-md-3 col-xs-12">
                                    <label for="RegistroConvenio">Convenio:<span class="required">*</span></label>
                                    <select class="form-control input-sm" id="txtRegistroConvenio" name="txtRegistroConvenio" data-toggle="tooltip" title="Seleccione convenio" style="width:100%">
                                    </select>
                                </div>

                                <div class="input-item col-md-2 col-xs-12">
                                    <label for="Rorigen">Origen Entrada:
                                        <span class="required">*</span>
                                    </label>
                                    <select class="form-control input-sm" name="txtRegistroOrigen" id="txtRegistroOrigen" data-toggle="tooltip" title="Seleccione origen de entrada" style="width:100%">
                                        <option value="">Seleccione..</option>
                                        <option value="INTERNO">INTERNO</option>
                                        <option value="ASESOR">ASESOR</option>
                                    </select>
                                </div>


                                <div class="input-item col-md-7 col-xs-12">
                                    <label for="RegistroMedio">¿Cómo se enteró de nuestra oferta educativa?
                                        <span class="required">*</span>
                                    </label>
                                    <select class="form-control input-sm" name="txtRegistroMedio" id="txtRegistroMedio" data-toggle="tooltip" title="Seleccione ¿cómo conoció la oferta educativa?" style="width:100%">
                                    </select>
                                </div>
                                <div class="input-item col-xs-12" id="titulo">
                                    <strong> INFORMACION ACUDIENTE </strong>
                                </div>

                                <div class="input-item col-md-3 col-xs-12">
                                    <label for="RegistroAcudiente">Nombre acudiente
                                        <span class="required">*</span>
                                    </label>
                                    <input type="text" name="txtRegistroAcudiente" class="form-control input-sm text-uppercase" id="txtRegistroAcudiente" data-toggle="tooltip" title="Ingrse nombre acudiente">
                                </div>

                                <div class="input-item col-md-3 col-xs-12">
                                    <label for="RegistroTipoDocumento">Tipo de Documento:
                                        <span class="required">*</span>
                                    </label>
                                    <select class="form-control input-sm" id="txtRegistroTipoDocumento" name="txtRegistroTipoDocumento" data-toggle="tooltip" title="Seleccione tipo de indetidad?" style="width:100%">
                                        <option value="">Seleccione..</option>
                                        <option value="Cedula Ciudadania">Cedula Ciudadania</option>
                                        <option value="Cédula Extranjería">Cédula Extranjería</option>
                                        <option value="Pasaporte">Pasaporte</option>
                                        <option value="Libreta Militar">Libreta Militar</option>
                                        <option value="Licencia de Condución">Licencia de Condución</option>
                                    </select>
                                </div>

                                <div class="input-item col-md-3 col-xs-12">
                                    <label for="RegistroDocumentoAcudiente">No Documento:
                                        <span class="required">*</span><span style="font-size:10px">Solo números</span>
                                    </label>
                                    <input type="number" name="txtRegistroDocumentoAcudiente" class="form-control input-sm" id="txtRegistroDocumentoAcudiente" maxlength="10" oninput="if(this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" data-toggle="tooltip" title="Ingrese número de documento" />
                                </div>

                                <div class="input-item col-md-3 col-xs-12">
                                    <label for="RegistroNacimientoAcudiente">Fecha Nacimiento:
                                        <span class="required">*</span>
                                    </label>
                                    <input class="form-control input-sm" type="date" name="txtRegistroNacimientoAcudiente" id="txtRegistroNacimientoAcudiente" max="<?php $a = date("Y");
                                                                                                                                                                    $m = date("m");
                                                                                                                                                                    echo $a . '-' . $m . '-' . '01'; ?>" data-toggle="tooltip" title="Seleccione fecha de nacimiento">
                                </div>


                                <div class="input-item col-md-3 col-xs-12">
                                    <label for="RegistroGeneroAcudiente">Genero:
                                        <span class="required">*</span>
                                    </label>
                                    <select class="form-control input-sm" id="txtRegistroGeneroAcudiente" name="txtRegistroGeneroAcudiente" data-toggle="tooltip" title="Seleccione género" style="width:100%">
                                        <option value="">Seleccione..</option>
                                        <option value="Masculino">Masculino</option>
                                        <option value="Femenino">Femenino</option>
                                    </select>
                                </div>

                                <div class="input-item col-md-3 col-xs-12">
                                    <label for="RegistroCelularAcudiente">Celular:
                                        <span class="required">*</span>
                                    </label>
                                    <input class="form-control input-sm" type="text" id="txtRegistroCelularAcudiente" name="txtRegistroCelularAcudiente" autocomplete="off" data-inputmask="'mask': ['999-999-99-99']" data-mask data-toggle="tooltip" title="ingrese número de celular">
                                </div>

                                <div class="input-item col-md-6 col-xs-12">
                                    <label for="RegistroParentescoAcudiente">Parentésco:
                                        <span class="required">*</span>
                                    </label>
                                    <select class="form-control input-sm" id="txtRegistroParentescoAcudiente" name="txtRegistroGeneroAcudiente" data-toggle="tooltip" title="Seleccione parentesco" style="width:100%">
                                        <option value="">Seleccione..</option>
                                        <option value="Abuelo(a)">Abuelo(a)</option>
                                        <option value="Padre">Padre</option>
                                        <option value="Madre">Madre</option>
                                        <option value="Tío(a)">Tío(a)</option>
                                        <option value="Primo(a)">Primo(a)</option>
                                        <option value="Sobrino(a)">Sobrino(a)</option>
                                        <option value="Hermano(a)">Hermano(a)</option>
                                        <option value="Esposo(a)">Esposo(a)</option>
                                        <option value="Hijo(a)">Hijo(a)</option>
                                    </select>
                                </div>



                            </div>
                        </form>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" onclick="CancelarInscripcion();">Cancelar</button>
                            <button type="button" class="btn btn-primary" onclick="InscribirEstudiantes();">Guardar</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>






        <!-- modal editar inscripcion de estudiantes-->
        <div id="EditarInscripcion" style="display: none">
            <div class="content">
                <div class="modal-content">
                    <div class="modal-header bg-primary">
                        <h4 class="modal-title">Editar Inscripción Estudiante</h4>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <form id="Editar-Inscripcion" method="POST">
                                <div class="col-xs-12" id="titulo">
                                    <strong> INFORMACION DE CONTACTO </strong>
                                </div>

                                <div class="input-item col-md-2 col-xs-12">
                                    <label for="txtEegistroIdentificacion">Identificación:
                                        <span class="required">*</span>
                                    </label>
                                    <input type="hidden" name="Eid_inscripcion" id="Eid_inscripcion">
                                    <input class="form-control input-sm" type="number" id="txtEidentificacion" name="txtEidentificacion" autocomplete="off" readonly="">
                                </div>

                                <div class="input-item col-md-2 col-xs-12">
                                    <label for="txtEregistroTipoIdentificacion">Tipo Identificación:
                                        <span class="required">*</span>
                                    </label>
                                    <select class="form-control input-sm" id="txtEtipoidentificacion" name="txtEtipoidentificacion">
                                    </select>
                                </div>


                                <div class="input-item col-md-2 col-xs-12">
                                    <label for="txtRegistroNombreEstudiante">Nombre:
                                        <span class="required">*</span>
                                    </label>
                                    <input class="form-control input-sm" type="text" id="txtEnombre" name="txtEnombre" autocomplete="off">
                                </div>


                                <div class="input-item col-md-2 col-xs-12">
                                    <label for="txtRegistroApellidoEstudiante">Apellido:
                                        <span class="required">*</span>
                                    </label>
                                    <input class="form-control input-sm" type="text" id="txtEapellido" name="txtEapellido" autocomplete="off">
                                </div>

                                <div class="input-item col-md-2 col-xs-12">
                                    <label for="txtRegistroEmailEstudiante">Email:
                                        <span class="required">*</span>
                                    </label>
                                    <input class="form-control input-sm" type="text" id="txtEemail" name="txtEemail" autocomplete="off" readonly>
                                </div>



                                <div class="input-item col-md-2 col-xs-12">
                                    <label for="txtRegistroCelular">Celular:
                                        <span class="required">*</span>
                                    </label>
                                    <input class="form-control input-sm" type="text" id="txtEcelular" name="txtEcelular" autocomplete="off" data-inputmask="'mask': ['999-999-99-99']" data-mask>
                                </div>



                                <div class="input-item col-md-2 col-xs-12">
                                    <label for="txtRegistroTelefono">Teléfono
                                        <span class="required">*</span>
                                    </label>
                                    <input class="form-control input-sm" type="text" id="txtEtelefono" name="txtEtelefono" autocomplete="off" data-inputmask="'mask': ['999-99-99']" data-mask>
                                </div>

                                <div class="input-item col-md-2 col-xs-12">
                                    <label for="RegistroFechaNacimiento">Fecha de Nacimiento:
                                        <span class="required">*</span>
                                    </label>
                                    <input class="form-control input-sm" type="date" id="txtEfechanacimiento" name="txtEfechanacimiento">
                                </div>

                                <div class="input-item col-md-2 col-xs-12">
                                    <label for="RegistroBarrio">Barrio:
                                        <span class="required">*</span>
                                    </label>
                                    <input class="form-control input-sm" type="text" id="txtEbarrio" name="txtEbarrio" autocomplete="off">
                                </div>

                                <div class="input-item col-md-4 col-xs-12">
                                    <label for="RegistroDireccion">Dirección:
                                        <span class="required">*</span>
                                    </label>
                                    <input class="form-control input-sm" type="text" id="txtEdireccion" name="txtEdireccion" autocomplete="off">
                                </div>

                                <div class="input-item col-md-2 col-xs-12">
                                    <label for="RegistroCiudad">Ciudad/municipio:
                                        <span class="required">*</span>
                                    </label>
                                    <input class="form-control input-sm" type="text" id="txtEciudad" name="txtEciudad" autocomplete="off">
                                </div>

                                <div class="col-xs-12" id="titulo">
                                    <strong> INFORMACION ACADEMICA </strong>
                                </div>

                                <div class="input-item col-xs-12 col-md-4">
                                    <label for="RegistroInstucion">Institución de procedencia
                                        <span class="required">*</span>
                                        <span class="text-muted" style="font-size: 10px;"> Click aquí agregar nuevo colegio</span>
                                        <a href="#" data-toggle="modal" data-target="#ModalColegio" title="Clic agregar colegio si no esta en la lista de opciones" data-toggle="tooltip">..</a><br>

                                    </label>

                                    <select class="form-control input-xs" id="txtEcolegio" name="txtEcolegio" data-toggle="tooltip" title="Seleccione colegio de procedencia del estudiante">
                                    </select>
                                </div>

                                <div class="input-item col-md-2 col-xs-12">
                                    <label for="RegistroNivel">Nivel académico
                                        <span class="required">*</span>
                                    </label>
                                    <input type="text" name="txtEnivel" id="txtEnivel" class="form-control input-sm text-uppercase">
                                </div>

                                <div class="input-item col-md-2 col-xs-12">
                                    <label for="RegistroGrado">Graduado
                                        <span class="required">*</span>
                                    </label>
                                    <select class="form-control input-sm" id="txtEgraduado" name="txtEgraduado" style="width:100%">
                                        <option value="SI">SI</option>
                                        <option value="NO">NO</option>
                                    </select>
                                </div>
                                <div class="input-item col-md-2 col-xs-12">

                                    <label for="RegistroUltimoA">Último año
                                        <span class="required">*</span>
                                    </label>
                                    <input class="form-control input-sm" type="number" id="txtEultimoA" name="txtEultimoA" autocomplete="off" maxlength="4" oninput="if(this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" />
                                </div>

                                <div class="input-item col-md-2 col-xs-12">
                                    <label for="RegistroNivelAprobado">Último nivel aprobado
                                        <span class="required">*</span>
                                    </label>
                                    <input type="text" name="txtEultimoNivel" id="txtEultimoNivel" class="form-control input-sm text-uppercase">
                                </div>

                                <div class="col-xs-12" id="titulo">
                                    <strong> INFORMACION SIET </strong>
                                </div>


                                <div class="input-item col-md-2 col-xs-12">
                                    <label for="RegistroEstado">Estado Civil:
                                        <span class="required">*</span>
                                    </label>
                                    <select class="form-control input-sm" id="txtEestadocivil" name="txtEestadocivil" style="width: 100%;">
                                        <option value="SOLTERO(A)">SOLTERO(A)</option>
                                        <option value="CASADO(A)">CASADO(A)</option>
                                        <option value="UNION LIBRE+">UNION LIBRE</option>
                                        <option value="SEPARADO(A)">SEPARADO(A)</option>
                                        <option value="VIUDO(A)">VIUDO(A)</option>
                                    </select>
                                </div>

                                <div class="input-item col-md-4 col-xs-12">
                                    <label for="RegistroDiscapacidad">¿Discapacidad?:
                                        <span class="required">*</span>
                                    </label>
                                    <select class="form-control input-sm" id="txtEdiscapacidad" name="txtEdiscapacidad" style="width: 100%">
                                        <option value="Ninguna">Ninguna</option>
                                        <option value="Sordera Profunda">Sordera Profunda</option>
                                        <option value="Hipoacusia">Hipoacusia</option>
                                        <option value="Ceguera">Ceguera</option>
                                        <option value="Baja Visión">Baja Visión</option>
                                        <option value="Sordoceguera">Sordoceguera</option>
                                        <option value="Intelectual">Intelectua</option>
                                        <option value="Psicosocial">Psicosocial</option>
                                        <option value="Múltiple">Múltiple</option>
                                        <option value="Física o Motora">Física o Motora</option>
                                        <option value="Parálisis Cerebral">Parálisis Cerebral</option>
                                        <option value="Lesión Neuromuscular">Lesión Neuromuscular</option>
                                        <option value="Deficiencia Cognitiva(Retardo En El Desarrollo)">Deficiencia
                                            Cognitiva(Retardo En El Desarrollo)</option>
                                    </select>
                                </div>
                                <div class="input-item col-md-2 col-xs-12">
                                    <label for="RegistroMulticultura">¿multicultura?:
                                        <span class="required">*</span>
                                    </label>
                                    <select class="form-control input-sm" id="txtEmulticultura" name="txtEmulticultura" style="width: 100%">
                                        <option value="Ninguno">Ninguno</option>
                                        <option value="Afrodescendiente">Afrodescendiente</option>
                                        <option value="Población de frontera">Población de frontera</option>
                                        <option value="Cabeza de familia">Cabeza de familia</option>
                                        <option value="Reinsertado">Reinsertado</option>
                                        <option value="Población rom">Población rom</option>


                                    </select>
                                </div>

                                <div class="input-item col-md-2 col-xs-12">
                                    <label for="RegistroTipoSangre">Tipo Sangre:
                                        <span class="required">*</span>
                                    </label>
                                    <select class="form-control input-sm" id="txtEtiposangre" name="txtEtiposangre" style="width: 100%">
                                        <option value="RH O+">RH O+</option>
                                        <option value="RH O-">RH O-</option>
                                        <option value="RH A+">RH A+</option>
                                        <option value="RH A-">RH A-</option>
                                        <option value="RH B+">RH B+</option>
                                        <option value="RH B-">RH B-</option>
                                        <option value="RH AB+">RH AB+</option>
                                        <option value="RH AB-">RH AB-</option>
                                    </select>
                                </div>

                                <div class="input-item col-md-2 col-xs-12">
                                    <label for="RegistroHijos">No de hijos:
                                        <span class="required">*</span>
                                    </label>
                                    <select class="form-control input-sm" id="txtEhijos" name="txtEhijos" style="width:100%">
                                        <option value="0">0</option>
                                        <option value="1">1</option>
                                        <option value="2">2</option>
                                        <option value="3">3</option>
                                        <option value="4">4</option>
                                        <option value="5">5</option>
                                        <option value="MAS de 5">MAS de 5</option>
                                    </select>
                                </div>

                                <div class="input-item col-md-2 col-xs-12">
                                    <label for="RegistroEstrato">Estrato:
                                        <span class="required">*</span>
                                    </label>
                                    <select class="form-control input-sm" id="txtEestrato" name="txtEestrato" style="width:100%">
                                        <option value="1">1</option>
                                        <option value="2">2</option>
                                        <option value="3">3</option>
                                        <option value="4">4</option>
                                        <option value="5">5</option>
                                        <option value="6">6</option>

                                    </select>
                                </div>

                                <div class="input-item col-md-2 col-xs-12">
                                    <label for="RegistroTransporte">Medio de transporte:
                                        <span class="required">*</span>
                                    </label>
                                    <select class="form-control input-sm" id="txtEtransporte" name="txtEtransporte" style="width:100%">
                                        <option value="Transporte Público">Transporte Público</option>
                                        <option value="Transporte Másivo">Transporte Másivo</option>
                                        <option value="Motocicleta">Motocicleta</option>
                                        <option value="Bicicleta">Bicicleta</option>
                                        <option value="Taxy">Taxy</option>
                                        <option value="Automivil">Automovil</option>

                                    </select>
                                </div>

                                <div class="input-item col-md-2 col-xs-12">
                                    <label for="RegistroZona">Zona:
                                        <span class="required">*</span>
                                    </label>
                                    <select class="form-control input-sm" id="txtEzona" name="txtEzona" style="width:100%">
                                        <option value="Urbana">Urbana</option>
                                        <option value="Rural">Rural</option>
                                        <option value="Rural-Urbana">Rural-Urbana</option>
                                    </select>
                                </div>

                                <div class="input-item col-md-2 col-xs-12">
                                    <label for="RegistroOcupacion">Ocupación:
                                        <span class="required">*</span>
                                    </label>
                                    <select class="form-control input-sm" id="txtEocupacion" name="txtEocupacion" style="width:100%">
                                        <option value="Empleado">Empleado</option>
                                        <option value="Desempleado">Desempleado</option>
                                        <option value="Independiente">Independiente</option>
                                    </select>
                                </div>

                                <div class="input-item col-md-4 col-xs-12">
                                    <label for="RegistroEps">Eps:</label>
                                    <span class="text-muted" style="font-size: 10px;"> Click aquí agregar nuevo Eps</span>
                                    <a href="#" data-toggle="modal" data-target="#ModalEps" title="Clic agregar Eps">..</a><br>

                                    <select class="form-control input-sm" id="txtEeps" name="txtEeps" style="width:100%">
                                    </select>

                                </div>

                                <div class="col-xs-12" id="titulo">
                                    <strong> INFORMACION ACUDIENTE </strong>
                                </div>


                                <div class="input-item col-md-3 col-xs-12">
                                    <label for="RegistroAcudiente">Acudiente
                                        <span class="required">*</span>
                                    </label>
                                    <input type="text" name="txtEnombreacudiente" class="form-control input-sm" id="txtEnombreacudiente" autocomplete="off">
                                </div>

                                <div class="input-item col-md-3 col-xs-12">
                                    <label for="RegistroTipoDocumento">Tipo de Documento:
                                        <span class="required">*</span>
                                    </label>
                                    <select class="form-control input-sm" id="txtEtipodocumento" name="txtEtipodocumento">
                                        <option value="Cedula Ciudadania">Cedula Ciudadania</option>
                                        <option value="Cédula Extranjería">Cédula Extranjería</option>
                                        <option value="Pasaporte">Pasaporte</option>
                                        <option value="Libreta Militar">Libreta Militar</option>
                                        <option value="Licencia de Condución">Licencia de Condución</option>
                                    </select>
                                </div>

                                <div class="input-item col-md-3 col-xs-12">
                                    <label for="RegistroDocumentoAcudiente">No Documento:
                                        <span class="required">*</span><span style="font-size:10px">Solo números</span>
                                    </label>
                                    <input type="number" name="txtEdocumentoacudiente" class="form-control input-sm" id="txtEdocumentoacudiente" autocomplete="off" maxlength="10" oninput="if(this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" />
                                </div>
                                <div class="input-item col-md-3 col-xs-12">
                                    <label for="RegistroNacimientoAcudiente">Fecha Nacimiento:
                                        <span class="required">*</span>
                                    </label>
                                    <input type="date" name="txtEnacimientoacudiente" class="form-control input-sm" id="txtEnacimientoacudiente">
                                </div>


                                <div class="input-item col-md-3 col-xs-12">
                                    <label for="RegistroGeneroAcudiente">Genero:
                                        <span class="required">*</span>
                                    </label>
                                    <select class="form-control input-sm" id="txtEgeneroacudiente" name="txtEgeneroacudiente">
                                        <option value="Masculino">Masculino</option>
                                        <option value="Femenino">Femenino</option>
                                    </select>
                                </div>

                                <div class="input-item col-md-3 col-xs-12">
                                    <label for="RegistroCelularAcudiente">Celular:
                                        <span class="required">*</span>
                                    </label>
                                    <input class="form-control input-sm" type="text" id="txtEcelularacudiente" name="txtEcelularacudiente" autocomplete="off" data-inputmask="'mask': ['999-999-99-99']" data-mask>
                                </div>

                                <div class="input-item col-md-6 col-xs-12">
                                    <label for="RegistroParentescoAcudiente">Parentésco:
                                        <span class="required">*</span>
                                    </label>
                                    <select class="form-control input-sm" id="txtEparentesco" name="txtEparentesco">
                                        <option value="Abuelo(a)">Abuelo(a)</option>
                                        <option value="Padre">Padre</option>
                                        <option value="Madre">Madre</option>
                                        <option value="Tío(a)">Tío(a)</option>
                                        <option value="Primo(a)">Primo(a)</option>
                                        <option value="Sobrino(a)">Sobrino(a)</option>
                                        <option value="Hermano(a)">Hermano(a)</option>
                                        <option value="Esposo(a)">Esposo(a)</option>
                                        <option value="Hijo(a)">Hijo(a)</option>
                                    </select>
                                </div>



                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" onclick="CancelarEdicion();">Cancelar</button>
                            <button type="button" class="btn btn-primary" onclick="EditarInscripcion();">Guardar</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>




        <div id="contenedor">
            <ul class="nav nav-pills">
                <li class="active"><a data-toggle="tab" href="#home">Buscar Estudiantes <i class="fa fa-group" style="font-size:24px"></i> <span class="badge" id="Cmatricula"></span> </a></li>
                <li><a data-toggle="tab" id="op1" href="#menu1">Listado de Inscritos <i class="fa fa-handshake-o" style="font-size:24px"></i><span class="badge" id="Cinscrito"></span></a></li>
                <li><a data-toggle="tab" id="op2" href="#menu2">Inscripciones Eliminadas <i class="fa fa-trash-o" style="font-size:24px"></i> <span class="badge" id="Celiminado"></span></a></li>
                <li><a data-toggle="tab" id="op3" href="#menu3">Documentos pendientes <i class="fa fa-vcard-o" style="font-size:24px"></i> <span class="badge" id="Cdocumento"></span></a></li>
                <li><a data-toggle="tab" id="op4" href="#menu4">Listado Presinscripciones <i class="fa fa-thumbs-o-up" style="font-size:24px"></i> <span class="badge" id="Cpre"></span></a></li>
            </ul>

            <div class="tab-content">
                <div id="home" class="tab-pane fade in active">
                    <div class="box" style="padding-bottom:20px; padding-left: 15px; padding-right: 10px; padding-top: 10px;">
                        <div class="row">
                            <div class="col-md-12">
                                <label>Gestionar Inscripción Estudiantes</label>
                                <p class="help-block">
                                    Digite cualquiera de la siguiente información de búsqueda, nombre, apellidos, número
                                    de celular, número de teléfono, número de identidad
                                </p>
                                <div class="input-group">
                                    <input type="text" id="buscar" name="buscar" class="form-control" placeholder="Buscar Estudiantes...." autocomplete="off" autofocus="" data-toggle="tooltip" title="Ingrese información de búsqueda" onkeyup="BusquedaEstudiantes()" ;>
                                    <div class="input-group-btn">
                                        <button type="button" class="btn btn-primary" data-toggle="tooltip" title="Clic nueva inscripción" onclick="ModalRegistrarInscripcion();"><i class="fa fa-plus aria-hidden=true"></i>
                                            Nuevo Registro
                                        </button>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>


                    <div class="col-md-12 col-xs-12" id="resultado">

                    </div>


                </div>
                <div id="menu1" class="tab-pane fade">


                    <div class="col-md-12">
                        <div class="row">
                            <div class="box">

                                <table class="table table-hover table-striped table-condesed table-sm" id="tbl_inscritos" width="100%">
                                    <thead class="titulo">
                                        <tr>
                                            <th>No.</th>
                                            <th>Identidad</th>
                                            <th>Nombres</th>
                                            <th>Apellidos</th>
                                            <th>Périodo</th>
                                            <th>Sede</th>
                                            <th>Programa</th>
                                            <th>Convenio</th>
                                            <th colspan="3" style="width:10%; text-align:center;">Acción</th>
                                        </tr>
                                    </thead>
                                    <tbody class="buscar">
                                    </tbody>
                                </table>

                            </div>
                        </div>
                    </div>

                </div>


                <div id="menu2" class="tab-pane fade">

                    <div class="col-md-12">
                        <div class="row">
                            <div class="box" style="padding-bottom:20px; padding-left: 15px; padding-right: 10px; padding-top: 10px;">
                                <table class="table table-hover table-striped table-condesed" id="tbl_eliminados" width="100%">
                                    <thead class="titulo">
                                        <tr>
                                            <th>No.</th>
                                            <th>Identidad</th>
                                            <th>Nombres</th>
                                            <th>Apellidos</th>
                                            <th>Périodo</th>
                                            <th>Sede</th>
                                            <th>Programa</th>
                                            <th>Convenio</th>
                                            <th>Estado</th>
                                            <th colspan="4" style="width:10%; text-align:center;">Acción</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>


                <div id="menu3" class="tab-pane fade">

                    <div class="col-md-12">
                        <div class="row">
                            <div class="box">

                                <table class="table table-hover table-striped table-condesed  table-xs" id="tbl_pendientes" width="100%">
                                    <thead class="titulo">

                                        <tr>
                                            <th>No.</th>
                                            <th>Identidad</th>
                                            <th>Nombres</th>
                                            <th>Apellidos</th>
                                            <th>Celular</th>
                                            <th>Email</th>
                                            <th title="Diploma">Diploma</th>
                                            <th title="Documento identidad">Identidad</th>
                                            <th title="Acta de grado">Acta</th>
                                            <th tyitle="Certificado de estudio">Certificado</th>
                                            <th>Acción</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>

                <div id="menu4" class="tab-pane fade">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="box">

                                <span class="text-red">Apreciado(a) Usuario <b> </b> Cada asesor es responsable de la
                                    gestión de los registros en estado de <b> INTERESADO </b> hasta que se llegue a
                                    cumplir la matricula de manera existosa, puede usar la opción enviar email, esto
                                    enviará una notificación de recordatorio al asesor responsable de la gestión </span>

                            </div>

                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="row">
                            <div class="box">
                                <table class="table table-hover table-striped" id="tbl_preinscripcion" width="100%">
                                    <thead class="titulo">

                                        <th>No.</th>
                                        <th>Identidad</th>
                                        <th>Nombres</th>
                                        <th>No Celular</th>
                                        <th>No Teléfono</th>
                                        <th>Area de interés</th>
                                        <th>Asesor</th>
                                        <th>Fecha</th>
                                        <th>Estado</th>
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
        </div>
    </div>


</div>


<!--modal para editar el estado de la inscripción del estudiante -->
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
                    <input type="hidden" name="codUsuario" id="codUsuario">
                    <input type="hidden" name="estado" id="estado">

                    <section>
                        <p class="mensajeconfirm" style="text-align:center"><B>¿Está seguro de deshabilitar
                                esta
                                Sede?</B></p>
                    </section>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="confirmar-ok" onclick="acceptConfirm()">OK</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
</div>
<!--fin modal para editar el estado de la inscripción del estudiante -->


<div class="modal fade" id="inscripcion-programa-academico" data-keyboard="false">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><B>Nueva Matricula</B></h4>
            </div>
            <form id="Inscripcion-Estudiante-Programa">
                <div class="modal-body">
                    <input type="hidden" name="Rid_inscripcion" id="Rid_inscripcion">

                    <div class="row">
                        <input type="hidden" name="Cperiodo" id="Cperiodo">
                        <input type="hidden" name="Csede" id="Csede">
                        <input type="hidden" name="Cprograma" id="Cprograma">
                        <input type="hidden" name="Chorario" id="Chorario">


                        <div class="col-md-3">
                            <label for="Lblidentidad">No Folio:</label>
                            <input type="number" name="Rfolio" id="Rfolio" class="form-control input-sm" readonly="readonly">
                        </div>


                        <div class="col-md-2">
                            <label for="Rseguro">Vlor Seguro:</label>
                            <input type="text" name="Rseguro" id="Rseguro" class="form-control input-sm" readonly="readonly">
                        </div>

                        <div class="col-md-2">
                            <label for="Rdescuento">% Descuento:</label>
                            <input type="text" name="Rdescuento" id="Rdescuento" class="form-control input-sm" readonly="readonly">
                        </div>

                        <div class="col-md-2">
                            <label for="RValor">Vlor Programa: </label>
                            <input type="number" name="RvalorPrograma" id="RvalorPrograma" class="form-control input-sm" readonly="">
                        </div>


                        <div class="col-md-3">
                            <label for="RValorPension">Vlor Pensión:</label>
                            <input type="number" name="RvalorPension" id="RvalorPension" class="form-control input-sm" readonly="">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-3">
                            <label for="nombre_estudiante">Nombre:</label>
                            <input type="text" name="Cnombre" id="Cnombre" class="form-control input-sm sm" readonly="">
                        </div>
                        <div class="col-md-3">
                            <label for="apellido_estudiante">Apellido: </label>
                            <input type="text" name="Capellido" id="Capellido" class="form-control input-sm sm" readonly="">
                        </div>
                        <div class="col-md-3">
                            <label for="Email_estudiante">Email:</label>
                            <input type="text" name="Cemail" id="Cemail" class="form-control input-sm sm" readonly="">
                        </div>
                        <div class="col-md-3">
                            <label for="telefono_estudiante">Télefono:</label>
                            <input type="text" name="Ctelefono" id="Ctelefono" class="form-control input-sm sm" readonly="">
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-12">
                            <span class="text-muted">Observación: <br> El estudiante ingresa a un curso ofertado el cual
                                puede cambiar según la programación académica respetando el horario y programa académico
                                matriculado</span>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-3">
                            <label for="RmodoPago">Modo Pago:</label>
                            <select class="form-control input-sm" id="RmodoPago" name="RmodoPago">
                                <option value=""> Seleccione ...</option>
                                <option value="FINANCIADO">FINANCIADO</option>
                                <option value="DIRECTO">DIRECTO</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="RmodoPago">Entidad:</label>
                            <select class="form-control input-sm" id="RentidadFinanciacion" name="RentidadFinanciacion">
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label for="Rcurso">Curso:</label>
                            <select name="Rcurso" id="Rcurso" class="form-control input-sm">
                                <option option="">Curso..</option>
                            </select>
                        </div>
                    </div>
                    <hr>
                    <label class="helper text-muted">Resultados aplicando el descuento del convenio.:</label>
                    <div class="row">

                        <div class="col-md-4">
                            <label for="Rdescripcion">Descripción Convenio:</label>
                            <input type="text" name="Rdescripcion" id="Rdescripcion" class="form-control input-sm" readonly="">
                        </div>


                        <div class="col-md-2">
                            <label for="RValorPension">Vlor Programa:</label>
                            <input type="number" name="RvalorProgramaDes" id="RvalorProgramaDes" class="form-control input-sm" readonly="">
                        </div>

                        <div class="col-md-2">
                            <label for="RValorPension">Vlor Pensión:</label>
                            <input type="number" name="RvalorPensionDes" id="RvalorPensionDes" class="form-control input-sm" readonly="">
                        </div>

                        <div class="col-md-2">
                            <label for="Rnticket">Tikect: <span class="required">*</span></label>
                            <input type="number" name="Rnticket" id="Rnticket" class="form-control input-sm" autocomplete="off">
                        </div>

                        <div class="col-md-2">
                            <label for="RValorticket">Valor Tikect: <span class="required">*</span></label>
                            <input type="number" name="Rvalorticket" id="Rvalorticket" class="form-control input-sm" autocomplete="off">
                        </div>
                    </div>

                    <hr>
                    <label class="helper text-muted">Información de la inscripción.:</label>
                    <div class="row">

                        <div class="col-md-2">
                            <label for="periodo">Periodo: <span class="required">*</span></label>
                            <input type="text" name="Rperiodo" id="Rperiodo" class="form-control input-sm sm" readonly="">
                        </div>

                        <div class="col-md-4">
                            <label for="sede">Sede: <span class="required">*</span></label>
                            <input type="text" name="Rsede" id="Rsede" class="form-control input-sm" readonly="">
                        </div>

                        <div class="col-md-6">
                            <label for="programa">Programa: <span class="required">*</span></label>
                            <input type="text" name="Rprograma" id="Rprograma" class="form-control input-sm" readonly="">
                        </div>

                    </div>


                    <div class="row">
                        <div class="col-md-12">
                            <label for="Rdocumento">Relación de documentos: <span class="required">*</span></label>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" id="Rcc" name="Rcc" value="ok">
                                <label class="form-check-label" for="inlineCheckbox1">Documento de identidad</label>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" id="Rdiploma" name="Rdiploma" value="ok">
                                <label class="form-check-label" for="inlineCheckbox1">Diploma Grado</label>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" id="Racta" name="Racta" value="ok">
                                <label class="form-check-label" for="inlineCheckbox1">Acta de Grado</label>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" id="Rcertificado" name="Rcertificado" value="ok">
                                <label class="form-check-label" for="inlineCheckbox1">Certficado de Estduios</label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <label for="Robservacion">Observación: <span class="required">*</span></label>
                            <textarea name="Robs" id="Robs" class="form-control input-sm"></textarea>
                        </div>
                    </div>
                </div>
            </form>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="InscripcionPrograma();">Registrar
                    Matricula</button>
            </div>
        </div>
    </div>
</div>


<!-- Modal para la actualziaciones de las eps-->

<div id="ModalEps" class="modal fade" role="dialog">
    <div class="modal-dialog">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Adicionar Eps</h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <label for="colegio">Nombre Eps:</label>
                        <input type="text" name="neps" id="neps" class="form-control text-uppercase" autofocus="">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="GuardarEps();">Guardar</button>
            </div>
        </div>

    </div>
</div>


<!-- Modal para la actualziaciones de colegio-->

<div id="ModalColegio" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Adicionar Colegio</h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <label for="colegio">Nombre institución educativa:</label>
                        <input type="text" name="ncolegio" id="ncolegio" class="form-control text-uppercase" autofocus="">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="GuardarColegio();">Guardar</button>

            </div>
        </div>

    </div>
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
                        <p class="mensajeconfirm" style="text-align:center"><B>¿Está seguro de deshabilitar
                                este
                                Estudiante?</B></p>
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
</div>






<!-- Modal para la actualziaciones de colegio-->

<div id="ModalCamara" class="modal fade" role="dialog">
    <div class="modal-dialog modal-sm">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Tomar Foto</h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <input type="hidden" name="Fid_inscripcion" id="Fid_inscripcion">
                    <input type="hidden" name="Foto" id="Foto">
                    <center>
                        <button class="btn btn-primary" id="abrir-camara" onclick="abrirsectionFoto()">Activar
                            Camara</button>
                    </center>
                    <section id="section-foto" style="display:none">
                        <!--Aquí el video embebido de la webcam -->
                        <center>

                            <div class="contenedor-canvas ">
                                <video class="recortar-video panel-body" id="video" playsinline autoplay width="230" height="300"></video>
                                <span id="errorMsg"></span>
                                <canvas class="recortar-canvas panel-body" id="canvas" width="230" height="300"></canvas>
                            </div>

                        </center>
                        <!--El elemento canvas -->
                        <center>
                            <div class="row">
                                <div class="col-md-12">
                                    <div id="snap">
                                        <button class="btn btn-primary" id="" onclick="tomarFoto()">Capturar</button>
                                    </div>
                                    <div id="tomarotra-confirmar" style="display: none;">
                                        <button class="btn btn-danger" onclick="tomarOtraFoto()">Cancelar</button>
                                        <button class="btn btn-success" onclick="FotoOk()">Guardar</button>
                                    </div>
                                </div>
                            </div>
                        </center>
                        <!--Botón de captura -->
                    </section>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal para la editar la información de inscripción -->
<div id="ModalCambiarConvenio" class="modal fade" role="dialog">
    <div class="modal-dialog modal-lg">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Editar programa inscripción</h4>
            </div>
            <div class="modal-body">

                <form id="Actualizar-Inscripcion" method="POST">
                    <div class="row">
                        <input type="hidden" name="txtEidperiodo" id="txtEidperiodo">
                        <input type="hidden" name="txtEidinscripcion" id="txtEidinscripcion">


                        <div class="input-item col-md-3 col-xs-12">
                            <label for="RegistroConvenio">Identidad:</label>
                            <span class="form-control input-sm" id="txtCEidentidad" style="background-color: #ffcc;"></span>
                        </div>

                        <div class="input-item col-md-4 col-xs-12">
                            <label for="RegistroConvenio">Nombre:</label>
                            <span class="form-control input-sm" id="txtCEnombres" style="background-color: #ffcc;"></span>
                        </div>

                        <div class="input-item col-md-2 col-xs-12">
                            <label for="RegistroConvenio">Périodo Inicio:</label>
                            <span class="form-control input-sm" id="txtCEperiodo" style="background-color: #ffcc;"></span>
                        </div>

                        <div class="input-item col-md-3 col-xs-12">
                            <label for="RegistroConvenio">Sede:</label>
                            <span class="form-control input-sm" id="txtCEsede" style="background-color: #ffcc;"></span>
                        </div>

                        <div class="input-item col-md-3 col-xs-12">
                            <label for="RegistroConvenio">Horario:</label>
                            <span class="form-control input-sm" id="txtCEhorario" style="background-color: #ffcc;"></span>
                        </div>

                        <div class="input-item col-md-6 col-xs-12">
                            <label for="RegistroConvenio">Programa:</label>
                            <span class="form-control input-sm" id="txtCEprograma" style="background-color: #ffcc;"></span>
                        </div>

                        <div class="input-item col-md-3 col-xs-12">
                            <label for="RegistroConvenio">Convenio:</label>
                            <span class="form-control input-sm" id="txtCEconvenio" style="background-color: #ffcc;"></span>
                        </div>

                        <div class="col-xs-12" id="titulo">
                            <strong> CAMBIOS DE INFORMACIÓN - périodo de inicio, sede, programa, horario, convenio </strong>
                        </div>


                        <div class="input-item col-md-3 col-xs-12">
                            <label for="RegistroConvenio">Sede:<span class="required">*</span></label>
                            <select class="form-control input-sm" id="txtERegistroSede" name="txtERegistroSede" data-toggle="tooltip" title="Seleccione sede" style="width:100%">
                            </select>
                        </div>

                        <div class="input-item col-md-3 col-xs-12">
                            <label for="RegistroPeriodo">Périodo de inicio:<span class="required">*</span></label>
                            <select class="form-control input-sm" id="txtERegistroPeriodo" name="txtERegistroPeriodo" data-toggle="tooltip" title="Seleccione périodo" style="width:100%">
                            </select>
                        </div>

                        <div class="input-item col-md-6 col-xs-6">
                            <label for="RegistroConvenio">Programa:<span class="required">*</span></label>
                            <select class="form-control input-sm" id="txtERegistroPrograma" name="txtERegistroPrograma" data-toggle="tooltip" title="Seleccione sede" style="width:100%">
                            </select>
                        </div>

                        <div class="input-item col-md-6 col-xs-6">
                            <label for="RegistroConvenio">Horario:<span class="required">*</span></label>
                            <select class="form-control input-sm" id="txtERegistroHorario" name="txtERegistroHorario" data-toggle="tooltip" title="Seleccione sede" style="width:100%">
                            </select>
                        </div>

                        <div class="input-item col-md-6 col-xs-12">
                            <label for="RegistroConvenio">Convenio:<span class="required">*</span></label>
                            <select class="form-control input-sm" id="txtERegistroConvenio" name="txtERegistroConvenio" data-toggle="tooltip" title="Seleccione convenio" style="width:100%">
                            </select>
                        </div>


                    </div>

            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="ActualizarInscripcion();">Guardar</button>
            </div>


        </div>
    </div>

</div>
</div>
</div>



<!-- Modal para modificar los datos personales de inscripcoón -->

<div id="ModalEditarInformacionPersonal" class="modal fade" role="dialog">
    <div class="modal-dialog modal-lg">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Editar Información inscripción </h4>
            </div>
            <div class="modal-body">

                <form id="Actualizar-Informacion" method="POST">
                    <div class="row">
                        <input type="hidden" name="txtREidinscripcion" id="txtREidinscripcion">


                        <div class="col-xs-12" id="titulo">
                            <strong> INFORMACION DE CONTACTO </strong>
                        </div>

                        <div class="input-item col-xs-3">
                            <label for="txtEegistroIdentificacion">Identificación:
                                <span class="required">*</span>
                            </label>
                            <input class="form-control input-sm" type="number" id="txtREidentificacion" name="txtREidentificacion" autocomplete="off" readonly="">
                        </div>

                        <div class="input-item col-xs-3">
                            <label for="txtREregistroTipoIdentificacion">Tipo Identificación:
                                <span class="required">*</span>
                            </label>
                            <select class="form-control input-sm" id="txtREtipoidentificacion" name="txtREtipoidentificacion">
                            </select>
                        </div>


                        <div class="input-item col-xs-3">
                            <label for="txtRegistroNombreEstudiante">Nombre:
                                <span class="required">*</span>
                            </label>
                            <input class="form-control input-sm" type="text" id="txtREnombre" name="txtREnombre" autocomplete="off">
                        </div>


                        <div class="input-item col-xs-3">
                            <label for="txtRegistroApellidoEstudiante">Apellido:
                                <span class="required">*</span>
                            </label>
                            <input class="form-control input-sm" type="text" id="txtREapellido" name="txtREapellido" autocomplete="off">
                        </div>

                        <div class="input-item col-xs-6">
                            <label for="txtRegistroEmailEstudiante">Email:
                                <span class="required">*</span>
                            </label>
                            <input class="form-control input-sm" type="text" id="txtREemail" name="txtREemail" autocomplete="off">
                        </div>



                        <div class="input-item col-xs-3">
                            <label for="txtRegistroCelular">Celular:
                                <span class="required">*</span>
                            </label>
                            <input class="form-control input-sm" type="text" id="txtREcelular" name="txtREcelular" autocomplete="off" data-inputmask="'mask': ['999-999-99-99']" data-mask>
                        </div>



                        <div class="input-item col-xs-3">
                            <label for="txtRegistroTelefono">Teléfono
                                <span class="required">*</span>
                            </label>
                            <input class="form-control input-sm" type="text" id="txtREtelefono" name="txtREtelefono" autocomplete="off" data-inputmask="'mask': ['999-99-99']" data-mask>
                        </div>

                        <div class="input-item col-xs-3">
                            <label for="RegistroFechaNacimiento">Fecha de Nacimiento:
                                <span class="required">*</span>
                            </label>
                            <input class="form-control input-sm" type="date" id="txtREfechanacimiento" name="txtREfechanacimiento">
                        </div>

                        <div class="input-item col-xs-3">
                            <label for="RegistroBarrio">Barrio:
                                <span class="required">*</span>
                            </label>
                            <input class="form-control input-sm" type="text" id="txtREbarrio" name="txtREbarrio" autocomplete="off">
                        </div>

                        <div class="input-item col-xs-3">
                            <label for="RegistroDireccion">Dirección:
                                <span class="required">*</span>
                            </label>
                            <input class="form-control input-sm" type="text" id="txtREdireccion" name="txtREdireccion" autocomplete="off">
                        </div>

                        <div class="input-item col-xs-3">
                            <label for="RegistroCiudad">Ciudad/municipio:
                                <span class="required">*</span>
                            </label>
                            <input class="form-control input-sm" type="text" id="txtREciudad" name="txtREciudad" autocomplete="off">
                        </div>

                        <div class="col-xs-12" id="titulo">
                            <strong> INFORMACION ACADEMICA </strong>
                        </div>
                        <div class="input-item col-xs-12">
                            <label for="RegistroInstucion">Institución de procedencia
                                <span class="required">*</span>
                            </label>
                            <select class="form-control input-sm" id="txtREcolegio" name="txtREcolegio" style="width:100%">
                            </select>
                        </div>

                        <div class="input-item col-xs-3">
                            <label for="RegistroNivel">Nivel académico
                                <span class="required">*</span>
                            </label>
                            <input type="text" name="txtREnivel" id="txtREnivel" class="form-control input-sm text-uppercase">
                        </div>

                        <div class="input-item col-xs-3">
                            <label for="RegistroGrado">Graduado
                                <span class="required">*</span>
                            </label>
                            <select class="form-control input-sm" id="txtREgraduado" name="txtREgraduado" style="width:100%">
                                <option value="SI">SI</option>
                                <option value="NO">NO</option>
                            </select>
                        </div>
                        <div class="input-item col-xs-3">

                            <label for="RegistroUltimoA">Último año
                                <span class="required">*</span>
                            </label>
                            <input class="form-control input-sm" type="number" id="txtREultimoA" name="txtREultimoA" autocomplete="off" maxlength="4" oninput="if(this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" />
                        </div>

                        <div class="input-item col-xs-3">
                            <label for="RegistroNivelAprobado">Último nivel aprobado
                                <span class="required">*</span>
                            </label>
                            <input type="text" name="txtREultimoNivel" id="txtREultimoNivel" class="form-control input-sm text-uppercase">
                        </div>

                        <div class="col-xs-12" id="titulo">
                            <strong> INFORMACION SIET </strong>
                        </div>


                        <div class="input-item col-xs-3">
                            <label for="RegistroEstado">Estado Civil:
                                <span class="required">*</span>
                            </label>
                            <select class="form-control input-sm" id="txtREestadocivil" name="txtREestadocivil" style="width: 100%;">
                                <option value="SOLTERO(A)">SOLTERO(A)</option>
                                <option value="CASADO(A)">CASADO(A)</option>
                                <option value="UNION LIBRE+">UNION LIBRE</option>
                                <option value="SEPARADO(A)">SEPARADO(A)</option>
                                <option value="VIUDO(A)">VIUDO(A)</option>
                            </select>
                        </div>

                        <div class="input-item col-xs-3">
                            <label for="RegistroDiscapacidad">¿Discapacidad?:
                                <span class="required">*</span>
                            </label>
                            <select class="form-control input-sm" id="txtREdiscapacidad" name="txtREdiscapacidad" style="width: 100%">
                                <option value="Ninguna">Ninguna</option>
                                <option value="Sordera Profunda">Sordera Profunda</option>
                                <option value="Hipoacusia">Hipoacusia</option>
                                <option value="Ceguera">Ceguera</option>
                                <option value="Baja Visión">Baja Visión</option>
                                <option value="Sordoceguera">Sordoceguera</option>
                                <option value="Intelectual">Intelectua</option>
                                <option value="Psicosocial">Psicosocial</option>
                                <option value="Múltiple">Múltiple</option>
                                <option value="Física o Motora">Física o Motora</option>
                                <option value="Parálisis Cerebral">Parálisis Cerebral</option>
                                <option value="Lesión Neuromuscular">Lesión Neuromuscular</option>
                                <option value="Deficiencia Cognitiva(Retardo En El Desarrollo)">Deficiencia
                                    Cognitiva(Retardo En El Desarrollo)</option>
                            </select>
                        </div>
                        <div class="input-item col-xs-3">
                            <label for="RegistroMulticultura">Pertenece multicultura?:
                                <span class="required">*</span>
                            </label>
                            <select class="form-control input-sm" id="txtREmulticultura" name="txtREmulticultura" style="width: 100%">
                                <option value="Ninguno">Ninguno</option>
                                <option value="Afrodescendiente">Afrodescendiente</option>
                                <option value="Población de frontera">Población de frontera</option>
                                <option value="Cabeza de familia">Cabeza de familia</option>
                                <option value="Reinsertado">Reinsertado</option>
                                <option value="Población rom">Población rom</option>


                            </select>
                        </div>

                        <div class="input-item col-xs-3">
                            <label for="RegistroTipoSangre">Tipo Sangre:
                                <span class="required">*</span>
                            </label>
                            <select class="form-control input-sm" id="txtREtiposangre" name="txtREtiposangre" style="width: 100%">
                                <option value="RH O+">RH O+</option>
                                <option value="RH O-">RH O-</option>
                                <option value="RH A+">RH A+</option>
                                <option value="RH A-">RH A-</option>
                                <option value="RH B+">RH B+</option>
                                <option value="RH B-">RH B-</option>
                                <option value="RH AB+">RH AB+</option>
                                <option value="RH AB-">RH AB-</option>
                            </select>
                        </div>

                        <div class="input-item col-xs-3">
                            <label for="RegistroHijos">Número de hijos:
                                <span class="required">*</span>
                            </label>
                            <select class="form-control input-sm" id="txtREhijos" name="txtREhijos" style="width:100%">
                                <option value="0">0</option>
                                <option value="1">1</option>
                                <option value="2">2</option>
                                <option value="3">3</option>
                                <option value="4">4</option>
                                <option value="5">5</option>
                                <option value="MAS de 5">MAS de 5</option>
                            </select>
                        </div>

                        <div class="input-item col-xs-3">
                            <label for="RegistroEstrato">Estrato:
                                <span class="required">*</span>
                            </label>
                            <select class="form-control input-sm" id="txtREestrato" name="txtREestrato" style="width:100%">
                                <option value="1">1</option>
                                <option value="2">2</option>
                                <option value="3">3</option>
                                <option value="4">4</option>
                                <option value="5">5</option>
                                <option value="6">6</option>

                            </select>
                        </div>

                        <div class="input-item col-xs-3">
                            <label for="RegistroTransporte">Medio de transporte:
                                <span class="required">*</span>
                            </label>
                            <select class="form-control input-sm" id="txtREtransporte" name="txtREtransporte" style="width:100%">
                                <option value="Transporte Público">Transporte Público</option>
                                <option value="Transporte Másivo">Transporte Másivo</option>
                                <option value="Motocicleta">Motocicleta</option>
                                <option value="Bicicleta">Bicicleta</option>
                                <option value="Taxy">Taxy</option>
                                <option value="Automivil">Automovil</option>

                            </select>
                        </div>

                        <div class="input-item col-xs-3">
                            <label for="RegistroZona">Zona:
                                <span class="required">*</span>
                            </label>
                            <select class="form-control input-sm" id="txtREzona" name="txtREzona" style="width:100%">
                                <option value="Urbana">Urbana</option>
                                <option value="Rural">Rural</option>
                                <option value="Rural-Urbana">Rural-Urbana</option>
                            </select>
                        </div>

                        <div class="input-item col-xs-3">
                            <label for="RegistroOcupacion">Ocupación:
                                <span class="required">*</span>
                            </label>
                            <select class="form-control input-sm" id="txtREocupacion" name="txtREocupacion" style="width:100%">
                                <option value="Empleado">Empleado</option>
                                <option value="Desempleado">Desempleado</option>
                                <option value="Independiente">Independiente</option>
                            </select>
                        </div>

                        <div class="input-item col-xs-9">
                            <label for="RegistroEps">Eps: </label><br>

                            <select class="form-control input-sm" id="txtREeps" name="txtREeps" style="width:100%">
                            </select>

                        </div>

                        <div class="col-xs-12" id="titulo">
                            <strong> INFORMACION ACUDIENTE </strong>
                        </div>


                        <div class="input-item col-xs-3">
                            <label for="RegistroAcudiente">Acudiente
                                <span class="required">*</span>
                            </label>
                            <input type="text" name="txtREnombreacudiente" class="form-control input-sm" id="txtREnombreacudiente" autocomplete="off">
                        </div>

                        <div class="input-item col-xs-3">
                            <label for="RegistroTipoDocumento">Tipo de Documento:
                                <span class="required">*</span>
                            </label>
                            <select class="form-control input-sm" id="txtREtipodocumento" name="txtREtipodocumento">
                                <option value="Cedula Ciudadania">Cedula Ciudadania</option>
                                <option value="Cédula Extranjería">Cédula Extranjería</option>
                                <option value="Pasaporte">Pasaporte</option>
                                <option value="Libreta Militar">Libreta Militar</option>
                                <option value="Licencia de Condución">Licencia de Condución</option>
                            </select>
                        </div>

                        <div class="input-item col-xs-3">
                            <label for="RegistroDocumentoAcudiente">No Documento:
                                <span class="required">*</span><span style="font-size:10px">Solo números</span>
                            </label>
                            <input type="number" name="txtREdocumentoacudiente" class="form-control input-sm" id="txtREdocumentoacudiente" autocomplete="off" maxlength="10" oninput="if(this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" />
                        </div>
                        <div class="input-item col-xs-3">
                            <label for="RegistroNacimientoAcudiente">Fecha Nacimiento:
                                <span class="required">*</span>
                            </label>
                            <input type="date" name="txtREnacimientoacudiente" class="form-control input-sm" id="txtREnacimientoacudiente">
                        </div>


                        <div class="input-item col-xs-3">
                            <label for="RegistroGeneroAcudiente">Genero:
                                <span class="required">*</span>
                            </label>
                            <select class="form-control input-sm" id="txtREgeneroacudiente" name="txtREgeneroacudiente">
                                <option value="Masculino">Masculino</option>
                                <option value="Femenino">Femenino</option>
                            </select>
                        </div>

                        <div class="input-item col-xs-3">
                            <label for="RegistroCelularAcudiente">Celular:
                                <span class="required">*</span>
                            </label>
                            <input class="form-control input-sm" type="text" id="txtREcelularacudiente" name="txtREcelularacudiente" autocomplete="off" data-inputmask="'mask': ['999-999-99-99']" data-mask>
                        </div>

                        <div class="input-item col-xs-6">
                            <label for="RegistroParentescoAcudiente">Parentésco:
                                <span class="required">*</span>
                            </label>
                            <select class="form-control input-sm" id="txtREparentesco" name="txtREparentesco">
                                <option value="Abuelo(a)">Abuelo(a)</option>
                                <option value="Padre">Padre</option>
                                <option value="Madre">Madre</option>
                                <option value="Tío(a)">Tío(a)</option>
                                <option value="Primo(a)">Primo(a)</option>
                                <option value="Sobrino(a)">Sobrino(a)</option>
                                <option value="Hermano(a)">Hermano(a)</option>
                                <option value="Esposo(a)">Esposo(a)</option>
                                <option value="Hijo(a)">Hijo(a)</option>
                            </select>
                        </div>





                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                        <button type="button" class="btn btn-primary" data-dismiss="modal" data-backdrop="false" onclick="ActualizarInformacionInscripcion();">Guardar</button>
                    </div>


            </div>
        </div>

    </div>
</div>
</div>




<!-- Modal para actualizar los documentos en la matricula -->
<div id="ModalActualizarDocumento" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Actualización de Documentos</h4>
            </div>
            <form id="Editar-Documento" method="POST">
                <div class="modal-body">
                    <div class="row">
                        <input type="hidden" name="txtEidmatricula" id="txtEidmatricula">
                        <div class="input-item col-md-6 col-xs-12">
                            <label for="Identidad">Identidad:</label>
                            <span class="form-control input-sm" id="txtEDidentidad" style="background-color:#ffcc;"></span>
                        </div>

                        <div class="input-item col-md-6 col-xs-12">
                            <label for="Nombre">Nombre:</label>
                            <span class="form-control input-sm" id="txtEDnombres" style="background-color: #ffcc;"></span>
                        </div>


                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <label for="Rdocumento">Relación de documentos: <span class="required">*</span></label>
                        </div>
                    </div>

                    <div class="row">
                        <div class="input-item col-md-6 col-xs-12">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" id="Ecc" name="Ecc" value="ok">
                                <label class="form-check-label" for="inlineCheckbox1">Copia documento identidad:</label>
                            </div>
                        </div>


                        <div class="input-item col-md-6 col-xs-12">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" id="Ediploma" name="Ediploma" value="ok">
                                <label class="form-check-label" for="inlineCheckbox1">Diploma:</label>
                            </div>
                        </div>

                        <div class="input-item col-md-6 col-xs-12">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" id="Eacta" name="Eacta" value="ok">
                                <label class="form-check-label" for="inlineCheckbox1">Acta de grado:</label>
                            </div>
                        </div>

                        <div class="input-item col-md-6 col-xs-12">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" id="Ecertificado" name="Ecertificado" value="ok">
                                <label class="form-check-label" for="inlineCheckbox1">Certficado de estudio:</label>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="ActualizarDocumentosMatricula();">Guardar</button>

            </div>
        </div>
    </div>
</div>


<!-- modal para el envio de email de recordatorios de documentos faltantes -->

<div class="modal fade" id="ModalEnviarEmailDocumento">
    <div class="modal-dialog" style="width:38vw">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><B>Confirmar</B></h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <input type="hidden" name="txtidmatricula" id="txtidmatricula">

                    <section>
                        <p class="mensajeconfirm" style="text-align:center">¿Desea enviar email de recordatorio de
                            documentos faltantes?</p>
                    </section>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="confirmar-ok" onclick="EnviarEmailDocumentosFaltantes()">OK</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
</div>


<!-- Modal para la vista de observaciones de seguimiento de registro de preinscripciones -->
<div id="ModalObservacion" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Observación</h4>
                <input type="hidden" name="id_pre" id="id_pre" value="">
            </div>

            <div class="row">
                <div class="col-md-12">
                    <table class="table table-hover" id="tbl_observacion">
                        <thead>
                            <th>No</th>
                            <th>Observación</th>
                            <th>Fecha</th>
                            <th>Asesor</th>
                        </thead>
                        <tbody style="font-size:small"></tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<!--modal cambiar email del estudianmte -->

<div class="modal fade" id="ModalEnviarEmailAsesor">
    <div class="modal-dialog" style="width:38vw">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><B>Confirmar</B></h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <input type="hidden" name="txtidpreinscripcion" id="txtidpreinscripcion">
                    <input type="hidden" name="txtidasesor" id="txtidasesor">

                    <section>
                        <p class="mensajeconfirm" style="text-align:center">¿Desea enviar email de recordatorio al
                            asesor sobre la gestión y seguimiento?</p>
                    </section>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="confirmar-ok" onclick="EnviarEmailAsesor()">OK</button>
            </div>
        </div>
    </div>
</div>

<!--modal cambiar identidad  -->

<div class="modal fade" id="ModalCambiarEmail">
    <div class="modal-dialog" style="width:38vw">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Corregir email</h4>
            </div>
            <form id="Cambiar-Email" method="POST">
            <div class="modal-body">
                <div class="row">
                    <input type="hidden" name="id_email" id="id_email" value="">
                    <div class="input-item col-xs-12">
                        <label for="txtRegistroEmailEstudiante">Email actual:
                            <span class="required">*</span>
                        </label>
                        <input class="form-control input-sm" type="text" id="txtemailactual" readonly>
                       </div>
                    <div class="input-item col-xs-12">
                        <label for="txtRegistroEmailEstudiante">Nuevo Email:
                            <span class="required">*</span>
                        </label>
                        <input class="form-control input-sm" type="email" id="txtnemail" name="txtnemail" autofocus()>

                    </div>
                </div>
            </div>
            </form>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="confirmar-ok" onclick="Cambiaremail()">Aceptar</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
</div>


<div class="modal fade" id="ModalCambiarIdentidad">
    <div class="modal-dialog" style="width:38vw">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Corregir Identidad</h4>
            </div>
            <form id="Cambiar-Identidad" method="POST">
            <div class="modal-body">
                <div class="row">
                    <input type="hidden" name="id_identidad" id="id_identidad" value="">
                    <div class="input-item col-xs-6">
                        <label for="txtregistro_identidad">Identidad Actual:
                            <span class="required">*</span>
                        </label>
                        <input class="form-control input-sm" type="text" id="txtidentidadactual" readonly>
                       </div>
                    <div class="input-item col-xs-6">
                        <label for="txtregistro_identidad">Tipo de identidad:
                            <span class="required">*</span>
                        </label>
                        <input class="form-control input-sm" type="text" id="txttipoidentidadactual" readonly>

                    </div>

                    <div class="input-item col-xs-6">
                        <label for="txtregistro_identidad">Nueva Identidad:
                            <span class="required">*</span>
                        </label>
                        <input class="form-control input-sm" type="text" id="txtnuevaidentidad">
                    </div>

                    <div class="input-item col-xs-6">
                        <label for="txtregistro_identidad">Tipo de identidad:
                            <span class="required">*</span>
                        </label>
                        <select name="txtnuevotipoidentidad" id="txtnuevotipoidentidad" class="form-control">
                        
                        </select>

                    </div>


                </div>
            </div>
            </form>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="confirmar-ok" onclick="CambiarIdentidad()">Aceptar</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
</div>

<script src="javascripts/gestionarinscripcion.js"></script>
<script src="javascripts/gestionarcamaraweb.js"></script>
<script src="javascripts/gestionarpreinscripcion.js"></script>

<!--<script src="https://raw.githack.com/eKoopmans/html2pdf/master/dist/html2pdf.bundle.js"></script>-->