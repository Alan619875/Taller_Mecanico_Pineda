<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

function enviarCorreo($correo, $asunto, $mensajeHTML) {

    $mail = new PHPMailer(true);

    try {

        // Configurar SMTP
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';  // o tu hosting
        $mail->SMTPAuth = true;

        // DATOS DE TU CORREO
        $mail->Username = 'tallermecanicopineda001@gmail.com';
        $mail->Password = 'cszzinxpfloqbyda';

        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        // Remitente
        $mail->setFrom('tallermecanicopineda001@gmail.com', 'Taller Mecánico EL TAJO GARAGE');

        // Destinatario
        $mail->addAddress($correo);

        // Contenido del correo
        $mail->isHTML(true);
        $mail->CharSet = 'UTF-8';
        $mail->Encoding = 'base64';
        $mail->Subject = $asunto;
        $mail->Body    = $mensajeHTML;

        $mail->send();
        return true;

    } catch (Exception $e) {
        return "Error: {$mail->ErrorInfo}";
    }
}
?>
