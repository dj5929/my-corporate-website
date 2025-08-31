<?php 
ini_set('display_errors', '1');
error_reporting(E_ERROR);
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

//require 'PHPMailer/Exception.php';
//require 'PHPMailer/PHPMailer.php';
//require 'PHPMailer/SMTP.php';

// Load PHPMailer classes
require 'PHPMailer-master/src/Exception.php';
require 'PHPMailer-master/src/PHPMailer.php';
require 'PHPMailer-master/src/SMTP.php';



if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name    = isset($_POST['name']) ? htmlspecialchars(trim($_POST['name'])) : '';
    $mobileno  = isset($_POST['subject']) ? htmlspecialchars(trim($_POST['subject'])) : '';
    $email   = isset($_POST['email']) ? htmlspecialchars(trim($_POST['email'])) : '';
    $message = isset($_POST['message']) ? htmlspecialchars(trim($_POST['message'])) : '';

    // Validate input
    if (empty($name) || empty($email) || empty($message) || empty($mobileno)) {
        http_response_code(400);
        echo "Please fill in all fields.";
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo "Invalid email address.";
        exit;
    }

	$list_of_email="";
	// Import PHPMailer classes into the global namespace 


    $mail = new PHPMailer(true); 
    try {
    
    $mail->SMTPDebug = 3; 
// Set email format to HTML 
    $mail->isHTML(true);
    
    $mail->isSMTP();                      // Set mailer to use SMTP 
    $mail->SMTPAuth = true;               // Enable SMTP authentication 
    $mail->Host = 'mail.datasource.org.in';       // Specify main and backup SMTP servers 
    $mail->Username = 'hosting@datasource.org.in';   // SMTP username 
    $mail->Password = 'V-anLH&WzVeq';   // SMTP password 
    $mail->SMTPSecure = 'tls';            // Enable TLS encryption, `ssl` also accepted   TLS
    $mail->Port = 587;                    // TCP port to connect to    587  , 465
    $mail->SMTPOptions = array(
        'ssl' => array(
            'verify_peer' => false,
            'verify_peer_name' => false,
            'allow_self_signed' => true
        )
    );
// Sender info 
//    $mail->setFrom($fromemailid);
//    $mail->addReplyTo($fromemailid); 

    $mail->setFrom($mail->Username);
//    $mail->addReplyTo($mail->Username); 

 
// Add a recipient 
$toemailid =["datasource.tn@gmail.com"];
//$toemailid =["jsksystem99@gmail.com"];
//    $mail->addAddress($toemailid); 
//        $toemailid = [$email];
        foreach ($toemailid as $emailtoid) 
        {
            $mail->addAddress($emailtoid);
            $list_of_email = $list_of_email . "," . $emailtoid;
        }


//$mail->SMTPKeepAlive=true; 
//$mail->addCC('cc@example.com'); 
//$mail->addBCC('bcc@example.com'); 
 
 
// Mail subject 
    $mail->Subject = "New message from contact form"; 
 
	    // Mail body content 
	    $bodyContent = '<h1>' . "You have received a New Contact message from Website visit:\n\n" . '</h1>';
	    $bodyContent .= '<p>' . "Name  : $name\n" . '</p>';
	    $bodyContent .= '<p>' . "Mobile: $mobileno\n" . '</p>';
	    $bodyContent .= '<p>' . "Email : $email\n\n" . '</p>';
	    $bodyContent .= '<p>' . "Message:\n$message\n" . '</p>';
	    $mail->Body = $bodyContent;
    
		//    if ($emailfilename=="")
		//     {
		//     }
		//    else
		//    {
		//      $mail->addAttachment($emailfilename); 
		//    }
    
	    //if ($emailfilename == "") 
	    //{
	    //} else 
	    //{
	    //    //$mail->addAttachment($emailfilename);
	    //    foreach ($emailfilename as $filename) 
	    //    {
	    //        $mail->AddAttachment($filename);
            //    }
	    //}
    
    
	// Send email 
            if ($mail->send()) 
            {
	        http_response_code(200);
	        echo "Message sent successfully. $toemailid ";
            } else {
                http_response_code(500);
                echo "Failed to send message.";
            }

     } catch (phpmailerException $e) {

                http_response_code(500);
                echo "Mailer code Error.";

    }

} else {
    http_response_code(405); // Method Not Allowed
    echo "Invalid request method.";
}


?>