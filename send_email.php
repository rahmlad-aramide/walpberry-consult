<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

$mail = new PHPMailer(true);

try {
    // SMTP configuration
    $mail->isSMTP();
    $mail->Host = 'smtp.wcsltd.com.ng'; // Replace with your SMTP server
    $mail->SMTPAuth = true;
    $mail->Username = 'enquiry@wcsltd.com.ng'; // SMTP username
    $mail->Password = 'S9hVxEuCtqP8NrwknYrN'; // SMTP password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    // Sender and recipient settings
    $mail->setFrom($_POST['email'], $_POST['name']);
    $mail->addAddress('enquiry@wcsltd.com.ng'); // Add the recipient email

    // Email content
    $mail->isHTML(true);
    $mail->Subject = 'New Message from Website Contact Form';
    $mail->Body    = sprintf(
        'Name: %s<br>Email: %s<br>Message: %s',
        htmlspecialchars($_POST['name']),
        htmlspecialchars($_POST['email']),
        nl2br(htmlspecialchars($_POST['message']))
    );

    // Send email
    $mail->send();
    echo 'Message has been sent';
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
?>
