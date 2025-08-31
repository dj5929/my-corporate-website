<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name    = isset($_POST['name']) ? htmlspecialchars(trim($_POST['name'])) : '';
    $email   = isset($_POST['email']) ? htmlspecialchars(trim($_POST['email'])) : '';
    $message = isset($_POST['message']) ? htmlspecialchars(trim($_POST['message'])) : '';

$from = "support@hostingeraja.in"; // sender email
//$from = "jaishankar.t@gmail.com"; // sender email
$to = "jsksystem99@gmail.com";      // recipient email
$subject = "Mail sending from files";
$body = $name . " post with call from javascript. " . $email;

$headers = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=iso-8859-1" . "\r\n";
$headers .= "From: $from\r\n";
$headers .= "Reply-To: $from\r\n";
$headers .= "X-Mailer: PHP/" . phpversion();

    if (mail($to, $subject, $body, $headers)) {
        echo "Mail sent successfully.";
    } else {
        echo "Mail not sent.";
    }
}
else
{
    echo "direct call to Email will not work ";
}
?>