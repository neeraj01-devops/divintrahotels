<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$mail = new PHPMailer(true);

try {
    // Server settings
    $mail->isSMTP();
    $mail->Host       = 'smtp.hostinger.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'noreply@aruhihealthcare.com'; // 🔴 Your Gmail
    $mail->Password   = 'dGR5Fq&&0';   // 🔴 Gmail App Password
    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;

    // Form Data
    $name    = $_POST['name'];
    $phone   = $_POST['number'];
    $email   = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    // Sender & Receiver
    $mail->setFrom('noreply@aruhihealthcare.com', 'Website Contact');
    $mail->addAddress('officialwavezing@gmail.com');

    // Content
    $mail->isHTML(true);
    $mail->Subject = "New Message: $subject";

    $mail->Body = "
        <h3>New Contact Form Submission</h3>
        <b>Name:</b> $name <br>
        <b>Phone:</b> $phone <br>
        <b>Email:</b> $email <br><br>
        <b>Message:</b><br> $message
    ";

    $mail->send();
    echo "success";

} catch (Exception $e) {
    echo "error: {$mail->ErrorInfo}";
}
?>