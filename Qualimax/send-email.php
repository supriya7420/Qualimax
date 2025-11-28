<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect form data safely
    $name = htmlspecialchars($_POST['name']);
    $phone = htmlspecialchars($_POST['phone']);
    $email = htmlspecialchars($_POST['email']);
    $subject = htmlspecialchars($_POST['subject']);
    $service = htmlspecialchars($_POST['service']);
    $msg = htmlspecialchars($_POST['msg']);

    // Recipient email
    $to = "info@qualimaxconsultants.com"; // change to your email
    $subjectLine = "New Contact Form Message: " . $subject;

    // Email body
    $body = "
    <h2>New Contact Form Submission</h2>
    <p><strong>name:</strong> $name</p>
    <p><strong>Phone:</strong> $phone</p>
    <p><strong>Email:</strong> $email</p>
    <p><strong>subject:</strong> $subject</p>
    <p><strong>Service:</strong> $service</p>
    <p><strong>Message:</strong><br>$msg</p>
    ";

    // Email headers
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
   $headers .= "From: $name  <$email>" . "\r\n";


    // Send mail
    if (mail($to, $subjectLine, $body, $headers)) {
        echo "<script>alert('Message sent successfully! We Will Contact You Soon'); window.history.back();</script>";
    } else {
        echo "<script>alert('Message sending failed. Please try again.'); window.history.back();</script>";
    }
} else {
    echo "Invalid Request.";
}
?>
