<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data from POST request
    $name    = isset($_POST['name']) ? htmlspecialchars(trim($_POST['name'])) : '';
    $email   = isset($_POST['email']) ? htmlspecialchars(trim($_POST['email'])) : '';
    $message = isset($_POST['message']) ? htmlspecialchars(trim($_POST['message'])) : '';

    // Validate input
    if (empty($name) || empty($email) || empty($message)) {
        http_response_code(400);
        echo "Please fill in all fields.";
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo "Invalid email address.";
        exit;
    }

    // Email settings
    $to      = "jaishankar.t@gmail.com"; // Replace with your actual email address
    $subject = "New message from contact form";
    $body    = "You have received a new message:\n\n";
    $body   .= "Name: $name\n";
    $body   .= "Email: $email\n\n";
    $body   .= "Message:\n$message\n";

    $headers = "From: $email\r\n";
    $headers .= "Reply-To: $email\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

    // Try to send the email
    if (mail($to, $subject, $body, $headers)) {
        http_response_code(200);
        echo "Message sent successfully.";
    } else {
        http_response_code(500);
        echo "Failed to send message.";
    }
} else {
    http_response_code(405); // Method Not Allowed
    echo "Invalid request method.";
}
?>
