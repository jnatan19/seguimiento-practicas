

<?php
session_start();
?>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>System Center - Solicitud información</title>
    <style>
        input[type=number]::-webkit-inner-spin-button,
        input[type=number]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        input[type=number] {
            -moz-appearance: none;
        }

        /* Firefox */
        input[type=number] {
            -moz-appearance: none;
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

        #titulo {
            background: #fff;
            color: #000;
            width: 100%;
            padding-left: 20px;
            padding-right: 20px;
            padding-top: 5px;
            padding-bottom: 5px;
            margin-top: 5px;
            margin-bottom: 5px;
            border-bottom: 5px solid #337ab7;

        }


        body {
            margin: 0;
            font-family: Lato, sans-serif;
            background: -webkit-linear-gradient(to right, #2B32B2, #1488CC);
            background: linear-gradient(to right, #2B32B2, #1488CC);

        }

        #contenedor {
            margin-top: 2%;
            margin-left: 15%;
            margin-right: 15%;
            width: auto;
            margin-bottom: 1%;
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

        .swal-text {
            text-align: center;
        }

        .swal-overlay {
            background-color: rgba(69, 67, 68, 0.65);
        }

        .camelCase {
            text-transform: capitalize;
        }
    </style>
    <link rel="shortcut icon" type="image/png" href="assets/images/logo-system-08.png" />
    <link rel="stylesheet" href="bower_components/font-awesome/css/font-awesome.min.css">
    <!-- Ionicons -->
    <link rel="stylesheet" href="dist/css/AdminLTE.min.css">
    <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <!-- AdminLTE Skins. Choose a skin from the css/skins
       folder instead of downloading all of them to reduce the load. -->
    <!-- jvectormap -->
    <!-- <link rel="stylesheet" href="build/bootstrap-less/mixins/pagination.less">-->
    <!--paginacion-->
    <!-- bootstrap wysihtml5 - text editor -->
    <link rel="stylesheet" href="plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.min.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="bower_components/bootstrap-datetimepicker/bootstrap-datetimepicker.min.css">
    <!-- Google Font -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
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
        <div class="container-fluid">
            <div class="modal-content">
                <div class="modal-header bg-blue" class="col-xs-12 col-md-12">
                    <div class="col-md-12">
                        <center> <img src="assets/images/siiga-academico.png" width="400px" class="img-responsive" alt="Promoción" /></center>
                    </div>
                </div>
                <div class="modal-body">
                    <form id="Registrar-Inscripcion" method="POST">
                        <div class="row">
                            <div class="col-md-12" id="titulo">
                                <strong> SOLICITUD DE INFORMACION - PROGRAMAS TÉCNICOS</strong>
                                <span class="required" style="color:red"> * Campos obligatorio</span>
                            </div>
                            <!-- Colegio -->
                            <input type="hidden" name="origenEstudiante" id="origenEstudiante" value="<?php
                                                                                                        if (isset($_POST['id_colegio'])) {
                                                                                                            echo $_POST['id_colegio'];
                                                                                                        } else {
                                                                                                            echo $_SESSION['colegioUltimate'];
                                                                                                        }
                                                                                                        ?>">
                            <!-- Persona -->
                            <input type="hidden" name="txtRegistroAsesor" id="txtRegistroAsesor" value="<?php
                                                                                                        if (isset($_POST['id_medio'])) {
                                                                                                            echo $_POST['id_medio'];
                                                                                                        } else {
                                                                                                            echo $_SESSION['medioUltimate'];
                                                                                                        }
                                                                                                        ?>">
                            <script>
                                let colegio = $("#origenEstudiante").val();
                                let asesor = $("#txtRegistroAsesor").val();
                                if (colegio == "" || asesor == "") {
                                    alert("Ocurrió un error por favor pide el link");
                                    window.location.href = "https://500.siiga.com.co";
                                }
                            </script>
                            <div class="col-md-6">
                                <label>Tipo de identificación:
                                    <span class="required" style="color:red">*</span>
                                </label>
                                <select class="form-control" id="RegistroTipoIdentificacion" name="RegistroTipoIdentificacion" data-toggle="tooltip" title="Seleccione tipo de identificación">
                                    <option value="">Seleccione tipo de identificación</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label>Identificación:
                                    <span class="required" style="color:red">*</span>
                                </label>
                                <input class="form-control input-smtext-uppercase" placeholder="Numero de identidad" type="text" id="txtRegistroIdentificacion" maxlength="29" oninput="if(this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" name="txtRegistroIdentificacion" autocomplete="off" data-toggle="tooltip" title="Ingrese número documento" />
                            </div>
                            <div class="col-md-3">
                                <label>Primer nombre:
                                    <span class="required" style="color:red">*</span>
                                </label>
                                <input class="form-control input-sm text-uppercase" placeholder="Primer nombre" type="text" id="txtRegistroNombreEstudiante_1" name="txtRegistroNombreEstudiante_1" autocomplete="off" data-toggle="tooltip" title="Ingrese primer y segundo nombre" />
                            </div>
                            <div class="col-md-3">
                                <label>Segundo nombre:</label>
                                <input class="form-control input-sm text-uppercase" placeholder="Segundo nombre" type="text" id="txtRegistroNombreEstudiante_2" name="txtRegistroNombreEstudiante_2" autocomplete="off" data-toggle="tooltip" title="Ingrese primer y segundo nombre" />
                            </div>
                            <div class="col-md-3">
                                <label>Primer apellido:
                                    <span class="required" style="color:red">*</span>
                                </label>
                                <input class="form-control input-sm text-uppercase" type="text" placeholder="Primer apellido" id="txtRegistroNombreEstudiante_3" name="txtRegistroNombreEstudiante_3" autocomplete="off" data-toggle="tooltip" title="Ingrese primer y segundo nombre" />
                            </div>
                            <div class="col-md-3">
                                <label>Segundo apellido:</label>
                                <input class="form-control input-sm text-uppercase" type="text" id="txtRegistroNombreEstudiante_4" placeholder="Segundo apellido" name="txtRegistroNombreEstudiante_4" autocomplete="off" data-toggle="tooltip" title="Ingrese primer y segundo nombre" />
                            </div>
                            <div class="col-md-3">
                                <label>Celular de contacto:</label>
                                <input class="form-control input-sm text-uppercase" placeholder="Celular" type="text" id="txtRegistroCelular" name="txtRegistroCelular" autocomplete="off" data-inputmask="'mask': ['999-999-99-99']" data-mask data-toggle="tooltip" title="ingrese númeo celular" />
                            </div>
                            <div class="col-md-3">
                                <label>Teléfono de contacto:</label>
                                <input class="form-control input-sm text-uppercase" placeholder="Teléfono" type="text" id="txtRegistroTelefono" name="txtRegistroTelefono" autocomplete="off" data-inputmask="'mask': ['999-99-99']" data-mask data-toggle="tooltip" title="Ingrese número teléfono" />
                            </div>
                            <div class="col-md-6">
                                <label>Email:</label>
                                <input class="form-control input-sm text-uppercase" placeholder="Email" type="email" id="txtRegistroEmail" name="txtRegistroEmail" autocomplete="off" data-toggle="tooltip" title="Ingrese email valido" />
                            </div>
                            <div class="col-md-12">
                                <hr>
                                <label>Seleccione el programa de interés
                                    <span class="required" style="color:red">*</span>
                                </label>
                            </div>
                            <div class="col-md-12" id="areasEstudio"></div>
                        </div>
                    </form>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary" id="Btnenviar" onclick="Enviardatos();">Enviar</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="ModalImagen" class="modal fade" role="dialog">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary">
                    <button type="button" class="close" data-dismiss="modal">×</button>
                    <h4 class="modal-title">¡Registra tus datos Ya!</h4>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <img src="assets/img/scvpromo.jpg" class="img-responsive" alt="Promoción" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>

</html>
<script src="javascripts/gestionarpreinscripcion.js?v=0.00"></script>
<script src="javascripts/mensaje.js"></script>
<script>
    let navegador = navigator.userAgent;
    window.addEventListener("load", reportWindowSize);

    function reportWindowSize() {
        if (navigator.userAgent.match(/Android/i) || navigator.userAgent.match(/webOS/i) || navigator.userAgent.match(/iPhone/i) || navigator.userAgent.match(/iPad/i) || navigator.userAgent.match(/iPod/i) || navigator.userAgent.match(/BlackBerry/i) || navigator.userAgent.match(/Windows Phone/i)) {
            //console.log("Estás usando un dispositivo móvil!!");
            $(".input-item").attr('class', '.input-item .col-md-12');
            $("#contenedor").attr('style', 'margin-top: 2%; margin-left: 2%; margin-right: 2%; width: auto; margin-bottom: 1%;');
        } else {
            //console.log("No estás usando un móvil");
            //history.go(0);
        }
    }
    listarTiposIdentidad();
    listarAreas();
    $('[data-mask]').inputmask();
    $('[data-toggle="tooltip"]').tooltip();
</script>