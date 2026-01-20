<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get values from AJAX / Form
    $php_name    = trim($_POST['ajax_name'] ?? '');
    $php_email   = trim($_POST['ajax_email'] ?? '');
    $php_message = trim($_POST['ajax_message'] ?? '');
    $php_phone   = trim($_POST['ajax_phone'] ?? '');

    // Your email (RECEIVER)
    $php_emailto = "krishnamandal400@gmail.com";

    // Sanitize
    $php_email = filter_var($php_email, FILTER_SANITIZE_EMAIL);

    // Validate sender email
    if (!filter_var($php_email, FILTER_VALIDATE_EMAIL)) {
        echo "<span class='contact_error'>* Invalid sender email *</span>";
        exit;
    }

    // Subject
    $php_subject = "New Message from Website Contact Form";

    // Headers
    $php_headers  = "MIME-Version: 1.0\r\n";
    $php_headers .= "Content-type: text/html; charset=UTF-8\r\n";
    $php_headers .= "From: Website Contact <no-reply@yourdomain.com>\r\n";
    $php_headers .= "Reply-To: {$php_email}\r\n";

    // Email body
    $php_message_body = "
    <html>
    <body style='font-family: Arial, sans-serif; background:#f5f5f5; padding:20px;'>
        <div style='background:#ffffff; padding:20px; border-radius:6px;'>
            <h2 style='color:#333;'>New Contact Form Submission</h2>
            <p><strong>Name:</strong> {$php_name}</p>
            <p><strong>Email:</strong> {$php_email}</p>
            <p><strong>Phone:</strong> {$php_phone}</p>
            <p><strong>Message:</strong><br>{$php_message}</p>
        </div>
    </body>
    </html>
    ";

    // Send mail
    if (mail($php_emailto, $php_subject, $php_message_body, $php_headers)) {
        echo "<span style='color:green;'>Message sent successfully!</span>";
    } else {
        echo "<span class='contact_error'>* Mail sending failed. Please try again later *</span>";
    }

} else {
    echo "<span class='contact_error'>* Invalid request *</span>";
}
?>
