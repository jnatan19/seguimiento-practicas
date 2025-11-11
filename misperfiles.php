<?php
include 'developer/security.php';
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta http-equiv='cache-control' content='no-cache'>
    <meta http-equiv='expires' content='0'>
    <meta http-equiv='pragma' content='no-cache'>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Siiga | Sistema Gestión Académica</title>
    <link rel="shortcut icon" type="image/png" href="assets/images/nuevoLogo-32x32.png" />
    <!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <!-- Bootstrap 3.3.7 -->

    <!-- Font Awesome -->
    <link rel="stylesheet" href="bower_components/font-awesome/css/font-awesome.min.css">
    <!-- Ionicons -->

    <!-- Theme style -->
    <link rel="stylesheet" href="dist/css/AdminLTE.min.css">
    <link rel="stylesheet" href="assets/css/toastr.min.css">
    <!-- AdminLTE Skins. Choose a skin from the css/skins
       folder instead of downloading all of them to reduce the load. -->
    <link rel="stylesheet" href="dist/css/skins/_all-skins.min.css">
    <!-- jvectormap -->
    <!-- <link rel="stylesheet" href="build/bootstrap-less/mixins/pagination.less">-->
    <!--paginacion-->
    <link rel="stylesheet" href="bower_components/jvectormap/jquery-jvectormap.css">
    <!-- Date Picker -->
    <link rel="stylesheet" href="bower_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css">

    <!-- Daterange picker -->
    <link rel="stylesheet" href="bower_components/bootstrap-daterangepicker/daterangepicker.css">
    <!-- bootstrap wysihtml5 - text editor -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="bower_components/bootstrap-datetimepicker/bootstrap-datetimepicker.min.css">
    <!-- Google Font -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
    <!--Icons-->

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">

    <!--nuevos-->
    <!--cnd para el select2 buscador-->
    <link rel="stylesheet" href="assets/css/select2.min.css">

    <style>
        /*  */
        .parpadea {
            background: #EDBB99 !important;
            animation-name: parpadeo;
            animation-duration: 1s;
            animation-timing-function: linear;
            animation-iteration-count: infinite;

            -webkit-animation-name: parpadeo;
            -webkit-animation-duration: 1s;
            -webkit-animation-timing-function: linear;
            -webkit-animation-iteration-count: infinite;
        }

        @-moz-keyframes parpadeo {
            0% {
                opacity: 1.0;
            }

            50% {
                opacity: 0.0;
            }

            100% {
                opacity: 1.0;
            }
        }

        @-webkit-keyframes parpadeo {
            0% {
                opacity: 1.0;
            }

            50% {
                opacity: 0.0;
            }

            100% {
                opacity: 1.0;
            }
        }

        @keyframes parpadeo {
            0% {
                opacity: 1.0;
            }

            50% {
                opacity: 0.0;
            }

            100% {
                opacity: 1.0;
            }
        }

        /*  */

        table {
            font-size: 90%;
        }

        .boton {
            cursor: pointer;
            transition: .3s ease;
        }

        .boton:hover {
            filter: brightness(1.3);
        }



        /*********************************************/

        #contenido {
            margin-top: 10rem;
        }

        .list-group .list-group-item {
            margin-top: 10px;
            margin-bottom: 10px;
            cursor: pointer;
            text-align: center;
        }

        .list-group .list-group-item:first-child {
            margin-top: 0;
        }

        .list-group .list-group-item:last-child {
            margin-bottom: 0;
        }

        .list-group .list-group-item:hover {
            background-color: #337ab7 !important;
            color: white;
        }
    </style>


</head>

<body class="hold-transition skin-blue">
    <!--header-->
    <header class="main-header">
        <!-- Logo -->
        <a href="#" class="logo">
            <!-- mini logo for sidebar mini 50x50 pixels -->
            <span class="logo-mini">
                <img src="assets/images/nuevoLogo-32x32.png">
            </span>
            <!-- logo for regular state and mobile devices -->
            <!-- <span class="logo-lg">
                <img src="assets/images/logoNuevo-negativo.png">
            </span> -->
        </a>
        <!-- Header Navbar: style can be found in header.less -->
        <nav class="navbar navbar-static-top">
            <!-- Sidebar toggle button-->
            <a href="#" class="" data-toggle="push-menu" role="button">
                <span class="sr-only">Toggle navigation</span>
            </a>

            <div class="navbar-custom-menu">
                <ul class="nav navbar-nav">


                    <!-- User Account: style can be found in dropdown.less -->
                    <li class="dropdown user user-menu">
                        <?php
                        if (isset($_SESSION['foto'])) {
                            echo $_SESSION['foto'];
                        } else {
                            echo '';
                        }
                        ?>
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                            <img src="assets/images/fotoperfil/user.png" class="user-image" alt="User Image" id="imagen">
                            <span class="hidden-xs"><?php echo ucwords(strtolower($_SESSION['nombres'])) ?></span>
                        </a>
                        <ul class="dropdown-menu">
                            <li class="user-header">

                                <div class="row">
                                    <img src="assets/images/fotoperfil/user.png" class="img-circle btn btn-primary" alt="User Image" style="width: 90px !important; height:80 !important;" data-toggle="modal" style="cursor:pointer" title="Subir una foto de perfil." data-target="#editar-perfil" onclick="EditarFoto()">
                                    <p id="nombre-usuario" style="padding-top: 7px;"><?php echo ucwords(strtolower($_SESSION['nombres'])) ?></p>
                                </div>
                            </li>
                            <!-- Menu Body -->
                            <!-- Menu Footer-->
                            <li class="user-footer">
                                <div class="pull-right">
                                    <a href="developer/logout.php" class="btn btn-danger btn-flat">Cerrar sesion</a>
                                </div>
                            </li>
                        </ul>
                    </li>
                    <!-- Control Sidebar Toggle Button -->

                </ul>
            </div>
        </nav>
    </header>
    <input type="hidden" id="perfiles" value="<?= $_SESSION['perfiles'] ?>">
    <div id="contenido">
        <div class="col-md-4"></div>
        <div class="col-md-4">
            <ul class="list-group" id="listadoPerfiles"></ul>
        </div>
        <div class="col-md-4"></div>
    </div>
</body>

<script src="bower_components/jquery/dist/jquery.min.js"></script>
<script src="javascripts/miperfil.js"></script>
<!-- jQuery UI 1.11.4 -->
<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->

<script>
    //$.widget.bridge('uibutton', $.ui.button);
</script>
<!-- Bootstrap 3.3.7 -->
<script src="bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
<!-- <script src="bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css"></script> -->
<!-- Sparkline -->
<script src="bower_components/jquery-sparkline/dist/jquery.sparkline.min.js"></script>
<!-- jQuery Knob Chart -->
<script src="bower_components/jquery-knob/dist/jquery.knob.min.js"></script>
<!-- daterangepicker -->
<script src="bower_components/moment/min/moment.min.js"></script>
<script src="bower_components/bootstrap-daterangepicker/daterangepicker.js"></script>
<!-- datepicker -->
<script src="bower_components/transition/transition.min.js"></script>
<!-- Slimscroll -->
<script src="bower_components/jquery-slimscroll/jquery.slimscroll.min.js"></script>
<!-- FastClick -->
<script src="bower_components/fastclick/lib/fastclick.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>



<!-- AdminLTE App -->
<script src="dist/js/adminlte.min.js"></script>
<script src="assets/js/toastr.min.js"></script>
<script src="assets/js/jquery.inputmask.js"></script>
<script src="assets/js/bootstrap-tooltip.js"></script>
<script src="assets/js/select2.min.js"></script>
<!--<script src="assets/js/sweetalert.min.js"></script>-->
<!--<script src="assets/js/jquery.dataTables.min.js"></script>-->
<!-- <script src="assets/js/dataTables.bootstrap.min.js"></script> -->
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
<script src="javascripts/mensaje.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.js"> </script>


<!--<script src="assets/js/dataTables/dataTables.bootstrap.js"></script>
<script src="assets/js/bootstrap-datetimepicker.min.js"></script> -->

<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/dt/dt-1.10.23/datatables.min.css" />
<script type="text/javascript" src="https://cdn.datatables.net/v/dt/dt-1.10.23/datatables.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.js"></script>

<!--<link rel="stylesheet" href="assets/css/dataTables.bootstrap.min.css">-->
<link rel="stylesheet" href="assets/css/bootstrap.min.css">
<!--<link rel="stylesheet" href="assets/css/sweetalert.min.css">-->
<script src="assets/js/custom.js"></script>


</html>