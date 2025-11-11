<?php
  require('../phpmailer/class.phpmailer.php'); 
  require('../phpmailer/class.smtp.php');
 $mail = new PHPMailer();
 $mail->IsSMTP();
 $mail->SMTPAuth = true;
 $mail->SMTPKeepAlive = true; 
 $mail->SMTPSecure = 'tls';
 $mail->SMTPDebug  = 0;
 $mail->Host = 'mail.siiga.com.co';
 $mail->Port = '587';
 $mail->Username = 'info@siiga.com.co';
 $mail->Password = 'info@2020..';
 $mail->Charset='utf-8';
?>