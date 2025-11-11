<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<title>System Center - Inscripción en línea</title>  
<style>

  input[type=number]::-webkit-inner-spin-button, 
  input[type=number]::-webkit-outer-spin-button { 
     -webkit-appearance: none; 
      margin: 0; 
     }
  input[type=number] { -moz-appearance:textfield; }
    /* Firefox */
input[type=number] {
  -moz-appearance: textfield;
}


   .swal-text {
        text-align: center;
        color: black;
     }

     .swal-overlay {
    background-color: rgba(128, 128, 128, 0.90);  
    }

    .swal-text {
        background-color: #FEFAE3;
        padding: 17px;
        border: 1px solid #F0E1A1;
        display: block;
        margin: 22px;
        text-align: center;
    }
    
  #titulo{
     background:#fff;
     color:#000;
     width: 100%;
     padding-left: 20px;
     padding-right: 20px;;
     padding-top: 5px;
     padding-bottom: 5px;
     margin-top: 5px;
     margin-bottom: 5px;
     border-bottom: 5px solid #337ab7;

 }


body {
  margin: 2;
  font-family: Lato, sans-serif;
  background: -webkit-linear-gradient(to right, #2B32B2, #1488CC); 
  background: linear-gradient(to right, #2B32B2, #1488CC);  
 
}

#contenedor{
 top: 5%;
margin-left: 10%;
margin-right: 10%;
}

.select2-selection__rendered {
    line-height: 30px !important;
}
.select2-container .select2-selection--single {
    height: 30px !important;
}
.select2-selection__arrow {
    height: 30px !important;
}

.swal-text {
        text-align: center;
     }

.swal-overlay {
  background-color: rgba(69, 67, 68, 0.65);
}

</style>
    <link rel="shortcut icon" type="image/png" href="assets\images\logo-system-08.png" />
    <link rel="stylesheet" href="bower_components/font-awesome/css/font-awesome.min.css">
    <!-- Ionicons -->
    <link rel="stylesheet" href="dist/css/AdminLTE.min.css">
    <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <!-- AdminLTE Skins. Choose a skin from the css/skins
       folder instead of downloading all of them to reduce the load. -->
    <!-- jvectormap -->
   <!-- <link rel="stylesheet" href="build\bootstrap-less\mixins\pagination.less">-->
    <!--paginacion-->
    <!-- bootstrap wysihtml5 - text editor -->
    <link rel="stylesheet" href="plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.min.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="bower_components/bootstrap-datetimepicker/bootstrap-datetimepicker.min.css">
    <!-- Google Font -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
        <!--Icons-->

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    
    <!--nuevos-->
    <!--cnd para el select2 buscador-->
    <link rel="stylesheet" href="assets/css/select2.min.css">
    

</head>

<script src="bower_components/jquery/dist/jquery.min.js"></script>
<script src="bower_components/jquery-ui/jquery-ui.min.js"></script>
<script src="bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
<script src="bower_components/moment/min/moment.min.js"></script>
<!-- datepicker -->

<script src="bower_components/transition/transition.min.js"></script>
<!-- Bootstrap WYSIHTML5 -->
<script src="plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.min.js"></script>
<!-- Slimscroll -->
<script src="bower_components/jquery-slimscroll/jquery.slimscroll.min.js"></script>
<!-- FastClick -->
<script src="bower_components/fastclick/lib/fastclick.js"></script>
<!-- AdminLTE App -->
<script src="dist/js/adminlte.min.js"></script>
<script src="assets/js/toastr.min.js"></script>
<script src="assets/js/jquery.inputmask.js"></script>
<script src="assets/js/bootstrap-tooltip.js"></script>
<script src="assets/js/custom-scripts.js"></script>
<script src="assets/js/bootstrap-datetimepicker.min.js"></script>
<script src="assets/js/select2.min.js"></script>
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
</head>

<body>  
  <div id="contenedor">
         <div class="modal-content">
            <div class="modal-header bg-primary" class="col-xs-12 col-md-12">
                 <div class="col-md-12">
               <center> <img src="https://scv.edu.co/portal/wp-content/uploads/2020/11/logo-hotizontal.png" width="400px" class="img-responsive"  alt="Promoción"/></center> 
         </div> 
        </div>
        <div class="modal-body">
                   <form id="Registrar-Inscripcion" method="POST">
                    <div class="row">
                       <div class="col-xs-12" id="titulo">
                             <strong> INFORMACION DE CONTACTO </strong>
                              </div>
                            <input type="hidden" name="txtRegistroAsesorEncryp" id="txtRegistroAsesorEncryp"   value="<?= $_GET['as']?>">
                            <input type="hidden" name="txtRegistroOrigen"       id="txtRegistroOrigen"         value="ASESOR">
                            <input type="hidden" name="txtRegistroMedio"        id="txtRegistroMedio"          value="<?= $_GET['idmedio']?>">
                            <input type="hidden" name="txtRegistroAsesor"       id="txtRegistroAsesor"         value="<?= $_GET['id']?>">
                            <input type="hidden" name="txtEstado"               id="txtEstado"                 value="">
                            <input type="hidden" name="txtRegistroPerfil" id="txtRegistroPerfil">
                             
                          <div class="input-item col-xs-12 col-md-3">
                                <label for="RegistroIdentificacion">Identificación:
                                    <span class="required"  style="color:red">*</span><span style="font-size:10px">Solo números</span>
                                </label>
                                <input class="form-control input-sm" type="number" id="txtRegistroIdentificacion"
                                    name="txtRegistroIdentificacion" autocomplete="off" maxlength="10" oninput="if(this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" data-toggle="tooltip" title="Ingrese número documento" />
                          </div>
                  
                          <div class="input-item col-xs-12 col-md-3">
                                <label for="RegistroTipoIdentificacion">Tipo Identificación:
                                    <span class="required"  style="color:red">*</span>
                                </label>
                                <select class="select form-control input-sm" id="txtRegistroTipoIdentificacion"  name="txtRegistroTipoIdentificacion" data-toggle="tooltip" title="seleccione tipo documento"/>
                                </select>
                            </div>
                        

                            <div class="input-item col-xs-12 col-md-3">
                                <label for="RegistroNombreEstudiante">Nombre:
                                    <span class="required"  style="color:red">*</span>
                                </label>
                                <input class="form-control input-sm" type="text" id="txtRegistroNombreEstudiante"
                                    name="txtRegistroNombreEstudiante" autocomplete="off" data-toggle="tooltip" title="Ingrese primer y segundo nombre"/>
                            </div>
                 
                            <div class="input-item col-xs-12 col-md-3">
                                <label for="RegistroApellidoEstudiante">Apellido:
                                    <span class="required"  style="color:red">*</span>
                                </label>
                                <input class="form-control input-sm" type="text" id="txtRegistroApellidoEstudiante"
                                    name="txtRegistroApellidoEstudiante" autocomplete="off" data-toggle="tooltip" title="Ingrese primer y segundo apellido"/>
                            </div>
                     


                            <div class="input-item col-xs-12 col-md-3">
                                <label for="RegistroEmailEstudiante">Email:
                                    <span class="required" style="color:red">*</span>
                                </label>
                                <input class="form-control input-sm" type="email" id="txtRegistroEmail"
                                    name="txtRegistroEmail" autocomplete="off" data-toggle="tooltip" title="Ingrese email valido" autocomplete="off" />
                            </div>
                       
                            <div class="input-item col-xs-12 col-md-3">
                                <label for="RegistroEmailEstudiante"> Confirmar Email:
                                    <span class="required"  style="color:red">*</span>
                                </label>
                                <input class="form-control input-sm" type="email" id="txtRegistroConfirmarEmail"
                                    name="txtRegistroConfirmarEmail" autocomplete="off" data-toggle="tooltip" title="confirme el email" autocomplete="off" />
                            </div>
                       

                            <div class="input-item col-xs-12 col-md-3">
                                <label for="RegistroCelular">Celular:
                                    <span class="required"  style="color:red">*</span>
                                </label>
                                <input class="form-control input-sm" type="text" id="txtRegistroCelular"
                                    name="txtRegistroCelular"  autocomplete="off"  data-inputmask="'mask': ['999-999-99-99']" data-mask data-toggle="tooltip" title="ingrese númeo celular"/>
                            </div>
                    

                            <div class="input-item col-xs-12 col-md-3">
                                <label for="RegistroTelefono">Teléfono
                                    <span class="required"  style="color:red">*</span>
                                </label>
                                <input class="form-control input-sm" type="text" id="txtRegistroTelefono"
                                    name="txtRegistroTelefono" autocomplete="off" data-inputmask="'mask': ['999-99-99']" data-mask data-toggle="tooltip" title="Ingrese número teléfono"/>
                            </div>

                            <div class="input-item col-xs-12 col-md-3">
                                <label for="RegistroFechaNacimiento">Fecha de Nacimiento:
                                    <span class="required"  style="color:red">*</span>
                                </label>
                                <input class="form-control input-sm" type="date" id="txtRegistroFechaNacimiento"
                                    name="txtRegistroFechaNacimiento" data-toggle="tooltip" title="Seleccione fecha de Nacimiento">
                            </div>
                   
                             <div class="input-item col-xs-12 col-md-3">
                                <label for="RegistroBarrio">Barrio:
                                    <span class="required"  style="color:red">*</span>
                                </label>
                                <input class="form-control input-sm" type="text" id="txtRegistroBarrio"
                                    name="txtRegistroBarrio" autocomplete="off" data-toggle="tooltip" title="Ingrese barrio residencia">
                            </div>

                            <div class="input-item col-xs-12 col-md-3">
                                <label for="RegistroDireccion">Dirección:
                                    <span class="required"  style="color:red">*</span>
                                </label>
                                <input class="form-control input-sm" type="text" id="txtRegistroDireccion"
                                    name="txtRegistroDireccion" autocomplete="off" data-toggle="tooltip" title="Ingrese dirección de residencia">
                            </div>

                             <div class="input-item col-xs-12 col-md-3">
                                <label for="RegistroCiudad">Ciudad/Múnicipio:
                                    <span class="required"  style="color:red">*</span>
                                </label>
                              <select class="select form-control input-sm select2" id="txtRegistroCiudad" name="txtRegistroCiudad" data-toggle="tooltip" title="Selecione ciudad">
                              </select>
                            </div>

                               <div class="col-xs-12" id="titulo">
                                    <strong> INFORMACION ACADEMICA </strong> <span class="text-muted" style="font-size: 12px;"> Si el colegio de procedencia no se encentra en la lista presione click en el botón agregar nuevo colegio</span>
                                </div>
                          <div class="input-item col-xs-12 col-md-4">
                               <label for="RegistroInstucion">Institución de procedencia
                                        <span class="required">*</span>
                                        <span class="text-muted" style="font-size: 10px;"> Click aquí agregar nuevo colegio</span>
                                        <a href="#" data-toggle="modal" data-target="#ModalColegio"
                                            title="Clic agregar colegio si no esta en la lista de opciones" data-toggle="tooltip">..</a><br>

                                    </label>
                   
                                <select class="select2 form-control input-xs" id="txtRegistroColegio"
                                        name="txtRegistroColegio" style="width:100%" data-toggle="tooltip"
                                        title="Seleccione colegio de procedencia del estudiante" />
                                    </select>
                         </div>



                           <div class="input-item col-xs-12 col-md-2">
                                <label for="RegistroNivel">Nivel académico
                                    <span class="required"  style="color:red">*</span>
                                </label>
                           <input type="text" name="txtRegistroNivel" id="txtRegistroNivel" class="form-control text-uppercase input-sm" data-toggle="tooltip" title="Ingrese nivel académico">     
                          </div> 
                      
                          <div class="input-item col-xs-12 col-md-2">
                                <label for="RegistroGrado">Graduado
                                    <span class="required">*</span>
                                </label>
                           <select class="form-control input-sm" id="txtRegistroGraduado" name="txtRegistroGraduado" data-toggle="tooltip" title="Seleccione graduado">
                              <option value="">Seleccione...</option>
                              <option value="SI">SI</option>
                              <option value="NO">NO</option>
                          </select>
                         </div>

                          <div class="input-item col-xs-12 col-md-2">
                         
                                <label for="RegistroUltimoA">Último año
                                    <span class="required"  style="color:red">*</span>
                                </label>
                     <input class="form-control input-sm" type="number" id="txtRegistroUltimoA"
                                    name="txtRegistroUltimoA" autocomplete="off" maxlength="4" oninput="if(this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" data-toggle="tooltip" title="Ingrese último año">    
                                      </div>

                         <div class="input-item col-xs-12 col-md-2">
                                <label for="RegistroNivelAprobado">Ultimo nivel aprobado
                                    <span class="required"  style="color:red">*</span>
                                </label>
                           <input type="text" name="txtRegistroUltimoNivel" id="txtRegistroUltimoNivel" class="form-control text-uppercase input-sm" data-toggle="tooltip" title="Ingrese último nivel aprobado">     
                           </div> 


                                 <div class="input-item col-xs-12" id="titulo">
                                    <strong> INFORMACION SIET </strong>
                                </div>
                              <div class="input-item col-xs-12 col-md-2">
                                <label for="RegistroEstado">Estado Civil:
                                    <span class="required"  style="color:red">*</span>
                                </label>
                                    <select class="select form-control input-sm" id="txtRegistroEstadoCivil"  name="txtRegistroEstadoCivil" data-toggle="tooltip" title="Seleccione estado civil">
                                    <option value="">Seleccione..</option>
                                    <option value="SOLTERO(A)">SOLTERO(A)</option>
                                    <option value="CASADO(A)">CASADO(A)</option>
                                    <option value="UNION LIBRE+">UNION LIBRE</option>
                                    <option value="SEPARADO(A)">SEPARADO(A)</option>
                                    <option value="VIUDO(A)">VIUDO(A)</option>
                                    </select>
                             </div>

                               <div class="input-item col-xs-12 col-md-4">
                                <label for="RegistroDiscapacidad">¿Discapacidad?:
                                    <span class="required"  style="color:red">*</span>
                                </label>
                                    <select class="select form-control input-sm" id="txtRegistroDiscapacidad" name="txtRegistroDiscapacidad" data-toggle="tooltip" title="Selecione discapacidad">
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
                                    <option value="Deficiencia Cognitiva(Retardo En El Desarrollo)">Deficiencia Cognitiva(Retardo En El Desarrollo)</option>
                                </select>
                             </div>
                               <div class="input-item col-md-2 col-xs-12">
                                <label for="RegistroMulticultura">¿Multicultura?:
                                    <span class="required"  style="color:red">*</span>
                                </label>
                                    <select class="select form-control input-sm" id="txtRegistroMulticultura" name="txtRegistroMulticultura" data-toggle="tooltip" title="Seleccione multicultura">
                                    <option value="">Seleccione..</option>
                                    <option value="Ninguno">Ninguno</option>
                                    <option value="Afrodescendiente">Afrodescendiente</option>
                                    <option value="Población de frontera">Población de frontera</option>
                                    <option value="Cabeza de familia">Cabeza de familia</option>
                                    <option value="Reinsertado">Reinsertado</option>
                                    <option value="Población rom">Población rom</option>
                                    
                                    
                                </select>
                             </div>

                                 <div class="input-item col-xs-12 col-md-2">
                                <label for="RegistroTipoSangre">Tipo Sangre:
                                    <span class="required"  style="color:red">*</span>
                                </label>
                                    <select class="select form-control input-sm" id="txtRegistroTipoSangre"  name="txtRegistroTipoSangre" data-toggle="tooltip" title="Seleccione tipo de sangre">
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

                               <div class="input-item col-xs-12 col-md-2">
                                <label for="RegistroHijos">No Hijos:
                                    <span class="required"  style="color:red">*</span>
                                </label>
                                   <select class="select form-control input-sm" id="txtRegistroHijos"  name="txtRegistroHijos" data-toggle="tooltip" title="Seleccione número hijos">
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

                            <div class="input-item col-xs-12 col-md-2">
                                <label for="RegistroEstrato">Estrato:
                                    <span class="required"  style="color:red">*</span>
                                </label>
                               <select class="select form-control input-sm" id="txtRegistroEstrato" name="txtRegistroEstrato" data-toggle="tooltip" title="Seleccione estado">
                                    <option value="">Seleccione..</option>
                                    <option value="1">1</option>
                                    <option value="2">2</option>
                                    <option value="3">3</option>
                                    <option value="4">4</option>
                                    <option value="5">5</option>
                                    <option value="6">6</option>
                         
                                 </select>
                            </div>

                             <div class="input-item col-xs-12 col-md-2">
                                <label for="RegistroTransporte">Transporte:
                                    <span class="required"  style="color:red">*</span>
                                </label>
                                 <select class="select form-control input-sm" id="txtRegistroTransporte" name="txtRegistroTransporte" data-toggle="tooltip" title="Seleecione transporte">
                                    <option value="">Seleccione..</option>
                                    <option value="Transporte Público">Transporte Público</option>
                                    <option value="Transporte Másivo">Transporte Másivo</option>
                                    <option value="Motocicleta">Motocicleta</option>
                                    <option value="Bicicleta">Bicicleta</option>
                                    <option value="Taxy">Taxy</option>
                                    <option value="Automivil">Automovil</option>
                         
                                 </select>
                            </div>

                            <div class="input-item col-xs-12 col-md-2">
                                <label for="RegistroZona">Zona:
                                    <span class="required"  style="color:red">*</span>
                                </label>
                               <select class="select form-control input-sm" id="txtRegistroZona"  name="txtRegistroZona" data-toggle="tooltip" title="Seleccione zona">
                                    <option value="">Seleccione..</option>
                                    <option value="Urbana">Urbana</option>
                                    <option value="Rural">Rural</option>
                                    <option value="Rural-Urbana">Rural-Urbana</option>
                                 </select>
                            </div>

                            <div class="input-item col-xs-12 col-md-2">
                                <label for="RegistroOcupacion">Ocupación:
                                    <span class="required"  style="color:red">*</span>
                                </label>
                               <select class="select form-control input-sm" id="txtRegistroOcupacion" name="txtRegistroOcupacion" data-toggle="tooltip" title="Seleccione cupación">
                                    <option value="">Seleccione..</option>
                                    <option value="Empleado">Empleado</option>
                                    <option value="Desempleado">Desempleado</option>
                                    <option value="Independiente">Independiente</option>
                                 </select>
                            </div>

                           

                              <div class="input-item col-md-4 col-xs-12">
                                    <label for="RegistroEps">Eps:</label>
                                    <span class="text-muted" style="font-size: 10px;"> Click aquí agregar nueva Eps</span>
                                     <a href="#" data-toggle="modal" data-target="#ModalEps"
                                        title="Clic agregar Eps">..</a><br>

                                    <select class="select2 form-control input-sm" id="txtRegistroEps"
                                        name="txtRegistroEps" data-toggle="tooltip" title="Seleccione eps"
                                        style="width:100%">
                                        <option value="">Seleccione..</option>
                                    </select>

                                </div>
                     
                            <div class="input-item col-xs-12" id="titulo">
                                 <strong> INFORMACION DE INSCRIPCION </strong>
                                </div>
                             <div class="input-item col-xs-12 col-md-2">
                                <label for="RegistroSede">Sede:
                                               <span class="required"  style="color:red">*</span>
                                </label>
                                  <select class="select form-control input-sm" name="txtRegistroSede" id="txtRegistroSede" data-toggle="tooltip" title="Seleccioen sede" >
                            </select>                  
                            </div>

                            <div class="input-item col-xs-12 col-md-2">
                                <label for="RegistroPeriodo">Periodo de inicio:
                                               <span class="required"  style="color:red">*</span>
                                </label>
                                <select class="select form-control input-sm" name="txtRegistroPeriodo" id="txtRegistroPeriodo" data-toggle="tooltip" title="Seleccione périodo">
                            </select>                   
                            </div>
                        
                            <div class="input-item col-xs-12 col-md-4">
                                <label for="RegistroPrograma">Programa Académico:
                                                 <span class="required"  style="color:red">*</span>
                                </label>
                                  <select class="select form-control input-sm" name="txtRegistroPrograma" id="txtRegistroPrograma" data-toggle="tooltip" title="Seleccione programa académica">
                            </select>
                   
                   
                        </div>


                      <div class="input-item col-md-2 col-xs-12">
                                <label for="RegistroHorario">Horario:
                                 <span class="required"  style="color:red">*</span>
                                </label>
                                  <select class="select form-control input-sm" name="txtRegistroHorario" id="txtRegistroHorario" data-toggle="tooltip" title="Seleccione horario">
                            </select>                   
                       </div>
                  
    
                      <div class="input-item col-xs-12 col-md-2">
                      <label for="RegistroConvenio">Convenio:
                            <span class="required"  style="color:red">*</span>
                      </label>
                      <select class="select form-control input-sm"  id="txtRegistroConvenio" name="txtRegistroConvenio" data-toggle="tooltip" title="Seleccione convenio" >
                      </select>
                      </div>
                  
                       <div class="input-item col-xs-12 " id="titulo">
                       <strong> INFORMACION ACUDIENTE </strong>
                      </div>
                    
                      <div class="input-item col-xs-12 col-md-3">
                                <label for="RegistroAcudiente">Acudiente
                                              <span class="required"  style="color:red">*</span>
                                </label>
                                  <input type="text" name="txtRegistroAcudiente" class="form-control input-sm" id="txtRegistroAcudiente" data-toggle="tooltip" title="Ingrese nombre acudiente">
                        </div>
                        
                        <div class="input-item col-xs-12 col-md-3">
                                <label for="RegistroTipoDocumento">Tipo de Documento:
                                    <span class="required"  style="color:red">*</span>
                                </label>
                                    <select class="form-control input-sm" id="txtRegistroTipoDocumento"  name="txtRegistroTipoDocumento" data-toggle="tooltip" title="Seleccione tipo de documento">
                                    <option value="">Seleccione..</option>
                                    <option value="Cedula Ciudadania">Cedula Ciudadania</option>
                                    <option value="Cédula Extranjería">Cédula Extranjería</option>
                                    <option value="Pasaporte">Pasaporte</option>
                                    <option value="Libreta Militar">Libreta Militar</option>
                                    <option value="Licencia de Condución">Licencia de Condución</option>
                                 </select>
                             </div>

                       <div class="input-item col-xs-12 col-md-3">
                                <label for="RegistroDocumentoAcudiente">No Documento:
                                       <span class="required"  style="color:red">*</span>
                                    <span style="font-size:10px">Solo números</span>
                                </label>
                                  <input type="number" name="txtRegistroDocumentoAcudiente" class="form-control input-sm"
                                    id="txtRegistroDocumentoAcudiente" maxlength="10" oninput="if(this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" data-toggle="tooltip" title="Ingrese número documento solo números">
                        </div>

                        <div class="input-item col-xs-12 col-md-3">
                                <label for="RegistroNacimientoAcudiente">Fecha Nacimiento:
                                   <span class="required"  style="color:red">*</span>
                                </label>
                                  <input class="form-control input-sm" type="date" name="txtRegistroNacimientoAcudiente"  id="txtRegistroNacimientoAcudiente" data-toggle="tooltip" title="Seleccione fecha de Nacimiento">
                        </div> 
                  
                     
                        <div class="input-item col-xs-12 col-md-3">
                                <label for="RegistroGeneroAcudiente">Genero:
                                 <span class="required"  style="color:red">*</span>
                                </label>
                           <select class="form-control input-sm" id="txtRegistroGeneroAcudiente"  name="txtRegistroGeneroAcudiente" data-toggle="tooltip" title="Seleccioen género">
                                    <option value="">Seleccione..</option>
                                    <option value="Masculino">Masculino</option>
                                    <option value="Femenino">Femenino</option>
                            </select>
                        </div>

                         <div class="input-item col-xs-12 col-md-3">
                                <label for="RegistroCelularAcudiente">Celular:
                                      <span class="required"  style="color:red">*</span>
                                </label>
                                <input class="form-control input-sm" type="text" id="txtRegistroCelularAcudiente"
                                    name="txtRegistroCelularAcudiente"  autocomplete="off"  data-inputmask="'mask': ['999-999-99-99']" data-mask data-toggle="tooltip" title="Ingrese número celular">
                            </div>

                          <div class="input-item col-xs-12 col-md-6">
                                <label for="RegistroParentescoAcudiente">Parentésco:
                                      <span class="required"  style="color:red">*</span>
                                </label>
                           <select class="form-control input-sm" id="txtRegistroParentescoAcudiente" name="txtRegistroGeneroAcudiente" data-toggle="tooltip" title="Seleccione parentésco">
                                    <option value="">Seleccione..</option>
                                    <option value="Abuelo(a)">Abuelo(a)</option>
                                    <option value="Padre">Padre</option>
                                    <option value="Madre">Madre</option>
                                    <option value="Tío(a)">Tío(a)</option>
                                    <option value="Primo(a)">Primo(a)</option>
                                    <option value="Sobrino(a)">Sobrino(a)</option>
                                    <option value="Hermano(a)">Hermano(a)</option>
                                    <option value="Hijo(a)">Hijo(a)</option>
                                    <option value="Esposo(a)">Esposo(a)</option>
                            </select>
                        </div>
                        </div>
                    </form>
           
              <div class="modal-footer">
                <button type="button" class="btn btn-primary" id="BtnInscripcion" onclick="GuardarInscripcion(this);">Guardar Inscripción</button>
            </div>
        </div>
      </div>
</div>  


<!-- Modal para la actualziaciones de las colegios-->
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
                <button type="button" class="btn btn-primary" onclick="GuardarNuevaEps();">Guardar</button>
            </div>
        </div>

    </div>
</div>


<div id="ModalImagen" class="modal fade" role="dialog">  
<div class="modal-dialog  modal-lg">
    <div class="modal-content">      
        <div class="modal-header bg-primary">        
            <button type="button" class="close" data-dismiss="modal">×</button>        
            <h4 class="modal-title">¡Inscribete Ya!</h4>      </div>      
        <div class="modal-body">
          <div class="row">  

         <div class="col-md-12">
           <img src="assets/img/scvpromo.jpg" class="img-responsive" alt="Promoción"/>
        </div> 
        </div>
        </div>     
     </div>  
</div>
</div>


</body>
</html>
<script src="javascripts/gestionarinscribete.js"></script>
<script src="javascripts/mensaje.js"></script>