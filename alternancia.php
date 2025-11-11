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
  input[type=number] { -moz-appearance: textfield;}


  #titulo{
     background:#fff;
     color:#000;
     width: 100%;
     padding-left: 10px;
     padding-right: 10px;;
     padding-top: 5px;
     padding-bottom: 5px;
     margin-top: 5px;
     margin-bottom: 5px;
     border-bottom: 5px solid #337ab7;
 }


body {
  margin: 2;
  font-family: tahoma, sans-serif;
  background: -webkit-linear-gradient(to right, #2B32B2, #1488CC); 
  background: linear-gradient(to right, #2B32B2, #1488CC);  
 
}

#contenedor{
margin-top: 5%;
margin-left: 15%;
margin-right:15%;
}

.select2-selection__rendered {
    line-height: 31px !important;
}
.select2-container .select2-selection--single {
    height: 34px !important;
}
.select2-selection__arrow {
    height: 34px !important;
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
                <h4 class="modal-title"><B>REGISTRO DE PRESENCIALIDAD CON ALTERNANCIA</B></h4>
               <center> <img src="https://scv.edu.co/portal/wp-content/uploads/2020/11/logo-hotizontal.png" width="400px" class="img-responsive"  alt="Promoción"/></center> 
         </div> 
        </div>

        <div class="modal-body">
                   <form id="Registrar-alternancia" method="POST">
                    <div class="row">
                       <div class="col-xs-12" id="titulo">
                                    <strong> INFORMACION DE REGISTRO</strong>
                                </div>

                          <div class="input-item col-md-6 col-xs-12">
                                <label for="RegistroIdentificacion">Número de dentificación:
                                    <span class="required" style="color:red">*</span><span style="font-size:10px">Solo números</span>
                                </label>
                                <input class="form-control input-sm" type="number" id="txtRegistroIdentificacion"
                                    name="txtRegistroIdentificacion" autocomplete="off" maxlength="10" oninput="if(this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" autofocus="" data-toggle="tooltip" title="Ingrese número de identidad">
                          </div>
                  
                           <div class="input-item col-md-6 col-xs-12">
                                <label for="RegistroNombreEstudiante">Nombre completo:
                                    <span class="required" style="color:red">*</span>
                                </label>
                                <input class="form-control input-sm" type="text" id="txtRegistroNombreEstudiante"
                                    name="txtRegistroNombreEstudiante" autocomplete="off" data-toggle="tooltip" title="Nombre completo">
                            </div>
             
                            <div class="input-item col-md-6 col-xs-12">
                                <label for="RegistroCelular">Teléfono celular:
                                    <span class="required" style="color:red">*</span>
                                </label>
                                <input class="form-control input-sm" type="text" id="txtRegistroCelular"
                                    name="txtRegistroCelular" data-toggle="tooltip" title="Teléfono celular"  autocomplete="off"  data-inputmask="'mask': ['999-999-99-99']" data-mask>
                            </div>
                    

                            <div class="input-item col-md-3 col-xs-12">
                                <label for="RegistroTelefono">Teléfono fijo
                                    <span class="required" style="color:red">*</span>
                                </label>
                                <input class="form-control input-sm" type="text" id="txtRegistroTelefono"
                                    name="txtRegistroTelefono" data-toggle="tooltip" title="Teléfono fijo" autocomplete="off" data-inputmask="'mask': ['999-99-99']" data-mask>
                            </div>

                             <div class="input-item col-md-3 col-xs-12">
                                <label for="RegistroEdad">Edad
                                    <span class="required" style="color:red">*</span>
                                </label>
                                   <input class="form-control input-sm" type="text" id="txtRegistroEdad" maxlength="2" 
                                    name="txtRegistroEdad" autocomplete="off" maxlength="10" oninput="if(this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" autofocus="" data-toggle="tooltip" title="Ingrese ">
                          </div>

                            <div class="input-item  col-md-6  col-xs-12">
                                <label for="Registrocurso">Código curso:
                                    <span class="required" style="color:red">*</span>
                                </label>
                                <input class="form-control input-sm" type="text" id="txtRegistroCodigo"
                                    name="txtRegistroCodigo" autocomplete="off" data-toggle="tooltip" title="Código del curso" disabled="">
                            </div>


                            <div class="input-item col-md-6 col-xs-12">
                                <label for="Registroprograma">Programa académico
                                    <span class="required" style="color:red; font-size:10px;">(Verifique el programa académico matriculado)</span>
                                </label>
                                 <select name="txtRegistroPrograma" id="txtRegistroPrograma" data-toggle="tooltip" title="Programa académico matriculado" class="form-control" disabled="">
                                <option value="">seleccione...</option>
                               
                                <option value="(ICBF) ATENCION A LA PRIMERA INFANCIA">(ICBF) ATENCION A LA PRIMERA INFANCIA</option>
                                    <option value="(PTO) ATENCION INTERGRAL A LA PRIMERA INFANCIA">(PTO) ATENCION INTERGRAL A LA PRIMERA INFANCIA</option>
                                    <option value="(PTO)AUXILIAR ADMINISTRATIVO">(PTO) AUXILIAR ADMINISTRATIVO </option>
                                    <option value="(PTO)AUXILIAR CONTABLE">(PTO)AUXILIAR CONTABLE</option>
                                    <option value="(S/L)BACHILLERATO CICLO III">(S/L)BACHILLERATO CICLO III</option>
                                    <option value="(S/L)BACHILLERATO CICLO IV">(S/L)BACHILLERATO CICLO IV</option>
                                    <option value="(S/L)(S/L)BACHILLERATO CICLO V">(S/L)(S/L)BACHILLERATO CICLO V</option>
                                    <option value="(S/L)BACHILLERATO CICLO VI">(S/L)BACHILLERATO CICLO VI</option>
                                    <option value="(SN) ATENCION A LA PRIMERA INFANCIA">(SN) ATENCION A LA PRIMERA INFANCIA</option>
                                    <option value="(SN) AUXILIAR ADMINISTRATIVO">(SN) AUXILIAR ADMINISTRATIVO</option>
                                    <option value="(SN) AUXILIAR CONTABLE ">(SN) AUXILIAR CONTABLE</option>
                                    <option value="(SN) AUXILIAR DE ADUANAS">(SN) AUXILIAR DE ADUANAS</option>
                                    <option value="(SN) AUXILIAR DE JUZGADOS Y TRIBUNALES">(SN) AUXILIAR DE JUZGADOS Y TRIBUNALES</option>
                                    <option value="(SN) AUXILIAR DE LOGÍSTICA EN CENTROS DE DISTRIBUCIÓN">(SN) AUXILIAR DE LOGÍSTICA EN CENTROS DE DISTRIBUCIÓN</option>
                                    <option value="(SOL) AUXILIAR ADMINISTRATIVO">(SOL) AUXILIAR ADMINISTRATIVO</option>
                                    <option value="(SOL) AUXILIAR CONTABLE Y FINANCIERO">(SOL) AUXILIAR CONTABLE Y FINANCIERO</option>
                                    <option value="(SOL) AUXILIAR DE EDUCACIÓN PARA LA PRIMERA INFANCIA">(SOL) AUXILIAR DE EDUCACIÓN PARA LA PRIMERA INFANCIA</option>
                                    <option value="(SOL) AUXILIAR EN COMERCIO EXTERIOR">"(SOL) AUXILIAR EN COMERCIO EXTERIOR</option>
                                    <option value="(SOL) AUXILIAR EN DISEÑO GRAFICO">(SOL) AUXILIAR EN DISEÑO GRAFICO</option>
                                    <option value="(SOL) AUXILIAR EN LOGÍSTICA">(SOL) AUXILIAR EN LOGÍSTICA</option>
                                    <option value="(SOL) AUXILIAR EN OPERACIONES PORTUARIAS">(SOL) AUXILIAR EN OPERACIONES PORTUARIAS</option>
                                    <option value="(SOL) AUXILIAR EN SISTEMAS INFORMATICOS">(SOL) AUXILIAR EN SISTEMAS INFORMATICOS</option>
                                    <option value="(SOL) ENSAMBLE Y MANTENIMIENTO DE COMPUTADORES(SOD)">(SOL) ENSAMBLE Y MANTENIMIENTO DE COMPUTADORES(SOD)</option>
                                    <option value="(SOL) INSTALADOR DE REDES Y TELECOMUNICACIONES">(SOL) INSTALADOR DE REDES Y TELECOMUNICACIONES</option>
                                    <option value="(SOL)BACHILLERATO CICLO III">(SOL)BACHILLERATO CICLO III</option>
                                    <option value="(SOL)BACHILLERATO CICLO IV">(SOL)BACHILLERATO CICLO IV</option>
                                    <option value="(SOL)BACHILLERATO CICLO V">(SOL)BACHILLERATO CICLO V</option>
                                    <option value="(SOL)BACHILLERATO CICLO VI">(SOL)BACHILLERATO CICLO VI</option>
                                    <option value="AGENTE DE VIAJES">AGENTE DE VIAJES</option>
                                    <option value="ATENCION A LA PRIMERA INFANCIA">ATENCION A LA PRIMERA INFANCIA</option>
                                    <option value="AUXILIAR ADMINISTRATIVO">AUXILIAR ADMINISTRATIVO</option>
                                    <option value="AUXILIAR ADMINISTRATIVO EN SALUD">AUXILIAR ADMINISTRATIVO EN SALUD</option>
                                    <option value="AUXILIAR CONTABLE">AUXILIAR CONTABLE</option>
                                    <option value="AUXILIAR DE ADUANAS">AUXILIAR DE ADUANAS</option>
                                    <option value="AUXILIAR DE COCINA">AUXILIAR DE COCINA</option>
                                    <option value="AUXILIAR DE JUZGADOS Y TRIBUNALES">AUXILIAR DE JUZGADOS Y TRIBUNALES</option>
                                    <option value="AUXILIAR DE LOGÍSTICA EN CENTROS DE DISTRIBUCIÓN">AUXILIAR DE LOGÍSTICA EN CENTROS DE DISTRIBUCIÓN</option>
                                    <option value="AUXILIAR DE RECURSOS HUMANOS">AUXILIAR DE RECURSOS HUMANOS</option>
                                    <option value="AUXILIAR DE SISTEMAS INFORMATICOS">AUXILIAR DE SISTEMAS INFORMATICOS</option>
                                    <option value="AUXILIAR EN BANCA, SEGUROS Y OTROS SERVICIOS FINANCIEROS">AUXILIAR EN BANCA, SEGUROS Y OTROS SERVICIOS FINANCIEROS</option>
                                    <option value="AUXILIAR EN DISEÑO Y ARTES GRÁFICAS">AUXILIAR EN DISEÑO Y ARTES GRÁFICAS</option>
                                    <option value="AUXILIAR EN ENFERMERÍA">AUXILIAR EN ENFERMERÍA</option>
                                    <option value="AUXILIAR EN LOGISTICA">AUXILIAR EN LOGISTICA</option>
                                    <option value="AUXILIAR EN SALUD ORAL">AUXILIAR EN SALUD ORAL</option>
                                    <option value="AUXILIAR EN SEGURIDAD LABORAL">AUXILIAR EN SEGURIDAD LABORAL</option>
                                    <option value="AUXILIAR EN SERVICIOS FARMACEUTICOS">AUXILIAR EN SERVICIOS FARMACEUTICOS</option>
                                    <option value="AUXILIAR EN TRANSACCIONES NACIONALES E INTERNACIONALES">AUXILIAR EN TRANSACCIONES NACIONALES E INTERNACIONALES</option>
                                    <option value="BACHILLERATO CICLO III">BACHILLERATO CICLO III</option>
                                    <option value="BACHILLERATO CICLO IV">BACHILLERATO CICLO IV</option>
                                    <option value="BACHILLERATO CICLO V">BACHILLERATO CICLO V</option>
                                    <option value="BACHILLERATO CICLO VI">BACHILLERATO CICLO VI</option>
                                    <option value="BACHILLERATO POR CICLOS">BACHILLERATO POR CICLOS</option>
                                    <option value="ENSAMBLE Y MANTENIMIENTO DE COMPUTADORES">ENSAMBLE Y MANTENIMIENTO DE COMPUTADORE</option>
                                    <option value="GESTIÓN DE REDES DE TELECOMUNICACIONES">GESTIÓN DE REDES DE TELECOMUNICACIONES</option>
                                    <option value="INGLES">INGLES</option>
                                    <option value="MANTENIMIENTO DE EQUIPOS ELECTRÓNICOS">MANTENIMIENTO DE EQUIPOS ELECTRÓNICOS</option>
                                    <option value="MANTENIMIENTO Y REPARACIÓN DE DISPOSITIVOS MÓVILES">MANTENIMIENTO Y REPARACIÓN DE DISPOSITIVOS MÓVILES</option>
                                    <option value="MERCADEO Y VENTAS">MERCADEO Y VENTAS</option>
                                    <option value="PERSONALIZADO">PERSONALIZADO</option>
                                    <option value="SEMINARIOS 2021">SEMINARIOS 2021</option>
                                    <option value="SOPORTE DE APLICACIONES INFORMÁTICAS">SOPORTE DE APLICACIONES INFORMÁTICAS</option>
                            </select>

                            </div>


                            <div class="input-item col-md-6 col-xs-12">
                                <label for="Registrohorario">Horario de clases:
                                    <span class="required" style="color:red">*</span>
                                </label>
                                <input class="form-control input-sm" type="text" id="txtRegistroHorario"
                                    name="txtRegistroHorario" autocomplete="off" data-toggle="tooltip" title="Horario de clases" disabled="">
                            </div>

                            <div class="input-item col-md-6 col-xs-12">
                                <label for="Registromodulo">Nombre del Módulo:
                                    <span class="required" style="color:red">*</span>
                                </label>
                                <input class="form-control input-sm" type="text" id="txtRegistroModulo"
                                    name="txtRegistroModulo" autocomplete="off" data-toggle="tooltip" title="Nombre del módulo" disabled="">
                            </div>


                            <div class="input-item col-xs-12">
                                <label for="RegistroRespuesta">¿Desea realizar actividades presenciales con alternancia?:
                                    <span class="required" style="color:red">*</span>
                                </label>
                                <select name="txtRespuesta" id="txtRespuesta" class="form-control" data-toggle="tooltip" title="Seleccione respuesta">
                                    <option value="">Seleccione opción..</option>
                                    <option value="SI">Si, asistiré a clases presenciales con alternancia </option>
                                    <option value="NO">No, prefiero recibir las clases virtuales desde casa</option>
                                    
                                </select>
                            </div>


                             </div>
               

                       
                        </div>
                    </form>
           
              <div class="modal-footer">
                <button type="button" class="btn btn-primary" id="BtnInscripcion" onclick="GuardarEncuesta();">Guardar Encuesta
            </div>
        </div>
      </div>
</div>   
</body>
</html>
<script src="javascripts/gestionaralternancia.js"></script>
