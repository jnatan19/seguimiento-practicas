<?php
session_start();
if (isset($_SESSION["Siigacenter"])) {
    header('Location:./misperfiles');
}
?>
<!DOCTYPE html>
<html lang="es-ES">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión | StageX</title>
    <link rel="stylesheet" href="assets/css/kernel.css">
    <link rel="shortcut icon" href="assets/images/inicio_session.png" />
    <link rel="stylesheet" href="assets/css/toastr.min.css">
    <style>
        .swal-modal {
            background: transparent !important;
            border: 2px solid rgba(255, 255, 255, .5) !important;
            border-radius: 20px !important;
            backdrop-filter: blur(20px) !important;
            box-shadow: 0 0 30px rgb(0 0 0 / 50%) !important;
        }

        .swal-text {
            font-weight: bold !important;
            text-align: center !important;
        }

        #blanco {
            z-index: 2;
            margin-top: 8px;
            width: 300px;
            height: 150px;
            margin-left: 10px;
            background-color: white;
        }

        #boton_iniciar {
            background-color: rgb(104, 68, 249);
            width: 90%;
            margin-left: 20px;
            margin-left: 95px;
            border-radius: 100px;
        }

        .marca_cai {
            width: 350px;
            margin-top: -10px;
            background-color: rgb(104, 68, 249);
            margin-left: 35%;
        }

        #center {
            z-index: 1;
            margin-top: 30px;
            margin-left: 30%;
            width: 300px;
        }

        #img_logo {
            z-index: -1;
            margin-top: -20px;
            margin-left: 10%;
            width: 380px;
        }

        #frmLogin {
            margin-top: -20px;
        }

        .wrapper {
            display: grid;
            grid-template-rows: 1fr 1fr;
            grid-template-columns: 1fr;
            margin-top: -10px;

        }

        .login {
            margin-right: 800px;
            margin-top: -20PX;
            background-color: #ab962aff;
            border-radius: 50% 50%;
        }
    </style>
</head>

<body>
    <div class="wrapper">
        <div class="form-box login">
            <div id="center">
                <img class="logo img-responsive" style="height: auto;" id="img_logo" src="assets/images/inicio_session.png">
                <br><br>
                <form id="frmLogin">
                    <div class="input-box" style="margin-top: 15px;">
                        <span class="icon">
                            <ion-icon name="mail"></ion-icon>
                        </span>
                        <input type="email" id="txtUsuario" name="txtUsuario" required>
                        <label>Usuario</label>
                    </div>
                    <div class="input-box">
                        <span class="icon">
                            <ion-icon name="lock"></ion-icon>
                        </span>
                        <input type="password" id="txtPassword" name="txtPassword" required>
                        <label>Clave</label>
                    </div>
                    <button type="submit" class="btn" id="boton_iniciar" onclick="iniciarSesion(event, this)">Ingresar</button>
                </form>
            </div>
        </div>
        <!---<div class="marca_cai"><img class="logo img-responsive" style="height: 100px;" id="marca" src="assets/images/imagen_marca.png"> </div>-->
    </div>

</body>
<script src="https://unpkg.com/ionicons@4.5.10-0/dist/ionicons.js"></script>
<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
<script src="assets/node_modules/jquery/jquery.min.js"></script>
<script src="assets/js/toastr.min.js"></script>
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
<script src="javascripts/kernel.js"></script>

</html>