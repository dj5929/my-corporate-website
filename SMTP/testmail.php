<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Load PHPMailer classes
require 'PHPMailer-master/src/Exception.php';
require 'PHPMailer-master/src/PHPMailer.php';
require 'PHPMailer-master/src/SMTP.php';

// Create a new PHPMailer instance
$mail = new PHPMailer(true);

try {
    // Server settings
    $mail->isSMTP();                                      // Use SMTP
    $mail->Host       = 'mail.datasource.org.in';               // SMTP server
    $mail->SMTPAuth   = true;                             // Enable authentication
    $mail->Username   = 'hosting@datasource.org.in';         // SMTP username
    $mail->Password   = 'V-anLH&WzVeq';                  // SMTP password
    $mail->SMTPSecure = 'tls';                            // Encryption: 'ssl' or 'tls'
    $mail->Port       = 587;                              // SMTP port

    // Sender and recipient settings
    $mail->setFrom('hosting@datasource.org.in', 'Your Name');
    $mail->addAddress('jaishankar.t@gmail.com', 'Recipient Name');

    // Email content
    $mail->isHTML(true);                                  // Set email format to HTML
    $mail->Subject = 'PHPMailer Test';
    $mail->Body    = 'This is a test email sent using <b>PHPMailer</b>!';
    $mail->AltBody = 'This is a test email sent using PHPMailer!';

    $mail->send();
    echo 'Message has been sent successfully.';
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
