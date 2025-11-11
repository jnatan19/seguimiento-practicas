<?php
include '../phpmailer/class.phpmailer.php';
include '../phpmailer/class.smtp.php';

$empresa=$_POST['empresa_solicitud'];
$nit=$_POST['nit_solicitud'];
$fecha=$_POST['fechalt'];
$requisitos=$_POST['requisitos'];
$programa=$_POST['programa_practicante'];
$descripcion=$_POST['descripcion'];
$npracticantes=$_POST['npracticantes'];
$correo=$_POST['correo'];
$telefono_empresa=$_POST['telefono_empresa'];
$nombre_contacto=$_POST['nombre_contacto'];
$telefono_contacto=$_POST['telefono_contacto'];


$mail = new PHPMailer();
$mail->IsSMTP();
$mail->SMTPAuth = true;
$mail->SMTPKeepAlive = true; 
$mail->SMTPSecure = "tls";
$mail->SMTPDebug  = 0;
$mail->Host = "smtp.gmail.com";
$mail->Port = 587;
$mail->Username = "info@scv.edu.co";
$mail->Password = "info2021*";
$mail->SetFrom('info@scv.edu.co', utf8_decode('System Center ¡Solicitud de prácticante!'));
$mail->Subject = utf8_decode($empresa.' '.'Solicitud practicante');
$mail->AltBody = "";



$html = "<!DOCTYPE html>";
$html .= "<html>";
$html .= "<head>";
$html .= "<title>Nueva solicitud de practicante</title>";
$html .= "<meta charset='UTF-8'>";
$html .="</head>";
$html .="<body>";
$html .= '<img src="../../assets/img/imgEnlace.png" alt="" style="height: 75px" /><br>';                      
$html .="<b>Señores: System Center | INSTITUTO CENTRO DE SISTEMAS</b><br>";
$html .="La empresa".' '.$empresa.'<br>'."identificada con el NIT:".' '.$nit.' '."ha realizado una   solicitud de practicantes, por favor revise en la opción <strong>solcitudes de practicantes </strong> sesión de usuario de la aplicación SIIGA";
$html .="<hr>";
$html .="<ol>";
$html .="<li>Fecha limite de la solicitud:".''.$fecha."<br>";
$html .="<li>Cantidad de practicantes:".''.$npracticantes."<br>";
$html .="<li>Programa académico:".' '.$programa."<br>";
$html .="<li>Descripción de la solicitud:".''.$descripcion."<br>";
$html .="<li>Requisitos:".' '.$requisitos."<br>";
$html .="<li>Télefono empresa:".''.$telefono_empresa."<br>";
$html .="<li>Correo:".''.$correo."<br>";
$html .="<li>Nombre contacto:".''.$nombre_contacto."<br>";
$html .="<li>Télefono contacto:".''.$telefono_contacto."<br>";
$html .="</ol>";
$html .="</hr>";
$html .= "</body>";
$html .= "</html>";


$mail->MsgHTML($html);
$mail->addAddress($correo);  
$mail->addCC('enlace.empresarial@scv.edu.co');  
$mail->IsHTML(true);
$mail->smtpConnect( array("ssl" => array("verify_peer" => false,
                                        "verify_peer_name" => false,
                                        "allow_self_signed" => true)));

if ($mail->Send()) {
    $json = json_encode(array("success" => true, "Correo enviado satisfactoriamente"));     
   }else{
   $json=json_encode(array("success"=>false,"mensaje"=>$correo->ErrorInfo));
}


?>