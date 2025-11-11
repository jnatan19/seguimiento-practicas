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
    <title>StageX</title>
    <!-- <link rel="shortcut icon" type="image/png" href="assets/images/nuevoLogo-32x32.png" /> -->
    <!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <!-- Bootstrap 3.3.7 -->
    <!-- Font Awesome -->
    <link rel="stylesheet" href="bower_components/font-awesome/css/font-awesome.min.css">
    <!-- Ionicons -->
    <!-- Theme style -->
    <link rel="stylesheet" href="dist/css/AdminLTE.min.css">
    <link rel="stylesheet" href="assets/css/toastr.min.css">
    <!-- AdminLTE Skins. Choose a skin from the css/skins folder instead of downloading all of them to reduce the load. -->
    <link rel="stylesheet" href="dist/css/skins/_all-skins.min.css">
    <!--paginacion-->
    <link rel="stylesheet" href="bower_components/jvectormap/jquery-jvectormap.css">
    <!-- Date Picker -->
    <link rel="stylesheet" href="bower_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css">

    <!-- Daterange picker -->
    <link rel="stylesheet" href="bower_components/bootstrap-daterangepicker/daterangepicker.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="bower_components/bootstrap-datetimepicker/bootstrap-datetimepicker.min.css">
    <!-- Google Font -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
    <!--Icons-->

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link rel="stylesheet" href=" https://cdn.datatables.net/buttons/2.0.1/css/buttons.dataTables.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Bootstrap 5 -->
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"> -->

    <!-- Font Awesome 6 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <!--nuevos-->
    <!--cnd para el select2 buscador-->
    <link rel="stylesheet" href="assets/css/select2.min.css">


    <style>
        .select2-selection.select2-selection--single {
            height: 34px !important;
            width: 100% !important;
        }

        .derecha {
            vertical-align: middle !important;
            text-align: center !important;
        }

        .izquierda {
            vertical-align: middle !important;
            text-align: left !important;
        }

        .centro {
            vertical-align: middle !important;
            text-align: center !important;
        }

        .sidebar-toggle {
            text-decoration: none !important;
        }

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
            font-size: 85%;
        }

        .boton {
            cursor: pointer;
            transition: .3s ease;
        }

        .boton:hover {
            filter: brightness(1.3);
        }

        .swal-text {
            text-align: center;
            color: black;
            background-color: #FEFAE3;
            padding: 17px;
            border: 1px solid #F0E1A1;
            display: block;
            margin: 22px;
            text-align: center;
        }

        .swal-overlay {
            background-color: rgba(128, 128, 128, 0.90);
        }


        #contenido,
        .sidebar {
            height: calc(100vh - 50px) !important;
            overflow: auto !important;
            font-family: "lucida grande", tahoma, verdana, arial, sans-serif;
        }

        .sidebar::-webkit-scrollbar {
            width: 8px;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: #337ab7;
            border-radius: 4px;
        }

        .sidebar::-webkit-scrollbar-thumb:hover {
            background: #3498DB;
            box-shadow: 0 0 2px 1px rgba(0, 0, 0, 0.2);
        }

        .sidebar::-webkit-scrollbar-thumb:active {
            background: rgb(0, 196, 247);
            background: -moz-linear-gradient(180deg, rgba(0, 196, 247, 0.989233193277311) 84%, rgba(12, 0, 244, 1) 100%);
            background: -webkit-linear-gradient(180deg, rgba(0, 196, 247, 0.989233193277311) 84%, rgba(12, 0, 244, 1) 100%);
            background: linear-gradient(180deg, rgba(0, 196, 247, 0.989233193277311) 84%, rgba(12, 0, 244, 1) 100%);
            filter: progid:DXImageTransform.Microsoft.gradient(startColorstr="#00c4f7", endColorstr="#0c00f4", GradientType=1);
        }

        .sidebar {
            -ms-overflow-style: none !important;
        }

        .main-sidebar {
            border-right: 1px solid #337ab7;
        }

        .box {
            padding-bottom: 15px;
            padding-left: 10px;
            padding-right: 10px;
            padding-top: 15px;
            border-radius: 5px;
            box-shadow: none !important;
            border: 1px solid #E7E9EB;
        }

        .box-body {
            padding: 10px, 10px, 10px, 10px;
        }

        .small-box {
            border-radius: 5px;
        }

        .content-wrapper {
            padding-top: 10px;
            padding-left: 10px;
            padding-right: 10px;
            background-color: white !important;
        }

        .titulo {
            background-color: #337ab7;
            color: white;
        }

        .titulo tr th {
            background-color: #337ab7;
            color: white;
        }

        .titulo th {
            background-color: #337ab7;
            color: white;
        }

        .required {
            color: red;
        }

        .primary {
            background-color: #08298A;
        }

        input[type=number]::-webkit-inner-spin-button,
        input[type=number]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        input[type=number] {
            -moz-appearance: textfield;
        }

        .dataTables_filter input[type="search"] {
            width: '350px';
            display: 'inline-block';
        }

        /*********************************************/
    </style>
</head>

<body class="hold-transition skin-blue">
    <?php include 'component/header.php' ?>
    <?php include 'component/menu2.php' ?>
    <!-- <div class="desactivarC" style="height: 100%;width: 100%;position: fixed;top: 0;left: 0;background: rgba(0,0,0,0.5); z-index: 100;display:none;">
        <img src="assets/images/loading.gif" style="margin-left:50%; margin-top:300px;width: 250px;">
    </div> -->
    <div id="contenido">
        <!--  <center>
            <div class="col-xs-12 col-md-12">
                <img class=" img-responsive" src="assets/images/nuevoLogo-400x82.png" style="margin-top: 20%; width: 400px; height: 82px;">
            </div>
        </center> -->
    </div>
</body>

<script src="bower_components/jquery/dist/jquery.min.js?v=<?php echo time(); ?>"></script>
<script src="javascripts/miperfil.js?v=<?php echo time(); ?>"></script>
<!-- jQuery UI 1.11.4 -->
<script src="https://code.jquery.com/jquery-3.5.1.js?v=<?php echo time(); ?>"></script>
<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->

<!-- <script>
    $.widget.bridge('uibutton', $.ui.button);
</script> -->
<!-- Bootstrap 3.3.7 -->
<script src="bower_components/bootstrap/dist/js/bootstrap.min.js?v=<?php echo time(); ?>"></script>
<!-- Sparkline -->
<script src="bower_components/jquery-sparkline/dist/jquery.sparkline.min.js?v=<?php echo time(); ?>"></script>
<!-- jQuery Knob Chart -->
<script src="bower_components/jquery-knob/dist/jquery.knob.min.js?v=<?php echo time(); ?>"></script>
<!-- daterangepicker -->
<script src="bower_components/moment/min/moment.min.js?v=<?php echo time(); ?>"></script>
<script src="bower_components/bootstrap-daterangepicker/daterangepicker.js?v=<?php echo time(); ?>"></script>
<!-- datepicker -->
<script src="bower_components/transition/transition.min.js?v=<?php echo time(); ?>"></script>
<!-- Slimscroll -->
<script src="bower_components/jquery-slimscroll/jquery.slimscroll.min.js?v=<?php echo time(); ?>"></script>
<!-- FastClick -->
<script src="bower_components/fastclick/lib/fastclick.js?v=<?php echo time(); ?>"></script>
<script src="https://cdn.datatables.net/buttons/2.0.1/js/dataTables.buttons.min.js?v=<?php echo time(); ?>"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js?v=<?php echo time(); ?>"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js?v=<?php echo time(); ?>"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js?v=<?php echo time(); ?>"></script>
<script src="https://cdn.datatables.net/buttons/2.0.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.0.1/js/buttons.print.min.js"></script>
<!-- https://ekoopmans.github.io/html2pdf.js/ -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js?v=<?php echo time(); ?>" integrity="sha512-GsLlZN/3F2ErC5ifS5QtgpiJtWd43JWSuIgh7mbzZ8zBps+dvLusV+eNQATqgA/HdeKFVgA5v3S/cIrLF7QnIg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<!-- sheetjs use version 0.19.3 https://docs.sheetjs.com/docs/getting-started/example/ -->
<script lang="javascript" src="https://cdn.sheetjs.com/xlsx-0.19.3/package/dist/xlsx.full.min.js?v=<?php echo time(); ?>"></script>


<!-- AdminLTE App -->
<script src="dist/js/adminlte.min.js?v=<?php echo time(); ?>"></script>
<script src="assets/js/toastr.min.js?v=<?php echo time(); ?>"></script>
<script src="assets/js/jquery.inputmask.js?v=<?php echo time(); ?>"></script>
<script src="assets/js/bootstrap-tooltip.js?v=<?php echo time(); ?>"></script>
<script src="assets/js/custom-scripts.js?v=<?php echo time(); ?>"></script>
<script src="assets/js/select2.min.js?v=<?php echo time(); ?>"></script>
<script src="assets/js/dataTables.bootstrap.min.js?v=<?php echo time(); ?>"></script>
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js?v=<?php echo time(); ?>"></script>
<script src="javascripts/mensaje.js?v=<?php echo time(); ?>"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.js?v=<?php echo time(); ?>"> </script>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/dt/dt-1.10.23/datatables.min.css" />
<script type="text/javascript" src="https://cdn.datatables.net/v/dt/dt-1.10.23/datatables.min.js?v=<?php echo time(); ?>"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.js?v=<?php echo time(); ?>"></script>
<link rel="stylesheet" href="assets/css/bootstrap.min.css">


<script>
    $(document).ready(function() {
        cargarMenuDelUsuario()
        //bloquear el clic derecho del navegador
        /* $(document).bind("contextmenu",function(e){
            return false;
        });
        loadpag(localStorage.pagina); */
    })
</script>

<script type="text/javascript">
    toastr.options.positionClass = 'toast-top-center';
    toastr.options.progressBar = 'true';
    toastr.options.preventDuplicates = 'true';
</script>

<script type="text/javascript">
    $('[data-toggle="tooltip"]').tooltip();
</script>

</html>